<?php

declare(strict_types=1);

namespace Drupal\localnodes_app_votes;

use Drupal\Component\Datetime\TimeInterface;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Session\AccountInterface;
use Drupal\group\Access\GroupPermissionCheckerInterface;
use Drupal\group\Entity\GroupInterface;
use Drupal\localnodes_app\InvalidInput;
use Drupal\safe_governance\Entity\GovernanceProposalInterface;
use Drupal\safe_governance\Entity\SafeGovernanceInterface;
use Drupal\safe_governance\Service\PassRule;
use Drupal\safe_governance\Ui\GovernanceUi;
use Drupal\safe_governance_group\Access\GovernanceAccess;
use Drupal\safe_governance_group\MembershipQueue;
use Drupal\safe_governance_group\VotesList;
use Drupal\safe_smart_accounts\Network\NetworkRegistry;
use Drupal\safe_smart_accounts\Service\UserSignerResolver;

/**
 * What the apps may know about a group's votes, as plain arrays.
 *
 * It reads the site's own copy of the votes, by the rules of the site's
 * Votes pages. Callers check that the person may see the group; everything
 * else is checked here, and NULL means "not there, or not theirs to know".
 */
final class Votes {

  private const PER_PAGE = 20;

  /**
   * The most votes the first screen gets.
   */
  private const MAX_OPEN = 20;

  public const CHOICES = [1 => 'for', 2 => 'against', 3 => 'abstain'];

  /**
   * Whether the person has the voting role now, by group, for this request.
   *
   * @var array<string, bool|null>
   */
  private array $roles = [];

  public function __construct(
    private readonly EntityTypeManagerInterface $entities,
    private readonly GroupPermissionCheckerInterface $permissions,
    private readonly MembershipQueue $membership,
    private readonly VotesList $list,
    private readonly GovernanceUi $ui,
    private readonly UserSignerResolver $signers,
    private readonly NetworkRegistry $networks,
    private readonly TimeInterface $time,
  ) {}

  /**
   * The group's votes: open ones first, those ending soonest at the top.
   */
  public function ofGroup(GroupInterface $group, AccountInterface $account, ?string $after): ?array {
    if ($after !== NULL && preg_match('/^[1-9][0-9]{0,5}$/D', $after) !== 1) {
      throw new InvalidInput('after', 'This is not a place in the list.');
    }
    $record = $this->record($group, $account);
    if (!$record) {
      return NULL;
    }
    $all = $this->list->sorted($this->proposals($record));
    $start = (int) $after;
    $items = array_map(
      fn (GovernanceProposalInterface $proposal): array => $this->summary($group, $record, $proposal, $account),
      array_slice($all, $start, self::PER_PAGE),
    );
    $end = $start + self::PER_PAGE;
    return ['items' => $items, 'next' => $end < count($all) ? (string) $end : NULL];
  }

  /**
   * The open votes of these groups, ending soonest first.
   *
   * @param \Drupal\group\Entity\GroupInterface[] $groups
   *   Groups the person may see.
   */
  public function open(array $groups, AccountInterface $account): array {
    $open = [];
    foreach ($this->ownFirst($groups, $account) as $group) {
      $record = $this->record($group, $account);
      foreach ($record ? $this->proposals($record) : [] as $proposal) {
        if ($this->state($proposal) === 'open') {
          // Groups that share a fund share its votes; one is enough here.
          $open[$proposal->id()] ??= [$group, $record, $proposal];
        }
      }
    }
    usort($open, static fn (array $a, array $b): int => [$a[2]->getVotingEnd(), $a[2]->id()] <=> [$b[2]->getVotingEnd(), $b[2]->id()]);
    return array_map(fn (array $vote): array => $this->summary($vote[0], $vote[1], $vote[2], $account), array_slice($open, 0, self::MAX_OPEN));
  }

  /**
   * A vote and the groups it belongs to: more than one may share a fund.
   *
   * Those where the person may vote come first: elsewhere they are told less.
   *
   * @return array{0: \Drupal\group\Entity\GroupInterface[], 1: \Drupal\safe_governance\Entity\GovernanceProposalInterface}|null
   *   Not checked against the person yet.
   */
  public function find(string $uuid, AccountInterface $account): ?array {
    $found = $this->entities->getStorage('governance_proposal')->loadByProperties(['uuid' => $uuid]);
    $proposal = reset($found);
    if (!$proposal instanceof GovernanceProposalInterface || !self::isRead($proposal)) {
      return NULL;
    }
    $record = $this->entities->getStorage('safe_governance')->load($proposal->getGovernanceId());
    if (!$record instanceof SafeGovernanceInterface) {
      return NULL;
    }
    $links = $this->entities->getStorage('group_content')->loadByProperties([
      'plugin_id' => 'group_safe_account:safe_account',
      'entity_id' => $record->getSafeAccountId(),
    ]);
    $groups = [];
    foreach ($links as $link) {
      $group = $link->getGroup();
      if ($group && (int) $this->membership->readyRecord($group)?->id() === (int) $record->id()) {
        $groups[] = $group;
      }
    }
    return $groups ? [$this->ownFirst($groups, $account), $proposal] : NULL;
  }

  /**
   * Groups where the person may vote, then their other groups, then the rest.
   *
   * @param \Drupal\group\Entity\GroupInterface[] $groups
   *   Groups that may share a fund, and so its votes.
   *
   * @return \Drupal\group\Entity\GroupInterface[]
   *   The same groups.
   */
  private function ownFirst(array $groups, AccountInterface $account): array {
    $rank = fn (GroupInterface $group): int => $this->isVoter($group, $account) ? 0 : ($group->getMember($account) ? 1 : 2);
    usort($groups, static fn (GroupInterface $a, GroupInterface $b): int => $rank($a) <=> $rank($b));
    return $groups;
  }

  /**
   * One vote, or NULL when the person may not see the group's votes.
   */
  public function vote(GroupInterface $group, GovernanceProposalInterface $proposal, AccountInterface $account): ?array {
    $record = $this->record($group, $account);
    if (!$record || $proposal->getGovernanceId() !== (int) $record->id()) {
      return NULL;
    }
    $standing = $this->standing($group, $record, $proposal, $account);
    $note = $this->ui->paymentLine($proposal, $record) ?? $this->ui->beforeItPasses($proposal, $record);
    return $this->summary($group, $record, $proposal, $account) + [
      'description' => trim((string) $proposal->get('body')->value),
      'author' => GovernanceAccess::receivesPeopleDetails($group, $account) ? $this->author($proposal) : NULL,
      'standing' => $standing,
      // What a signed vote must name, so that the app can check what it signs.
      // Only for who can vote: it leads to who proposed it and who voted.
      'signing' => $standing === 'can' ? ['space' => trim((string) $record->get('space')->value), 'proposal' => $proposal->getHubId()] : NULL,
      'note' => $note === NULL ? NULL : (string) $note,
      'page' => VotesList::proposalUrl($group, $proposal)->toString(),
    ];
  }

  private function summary(GroupInterface $group, SafeGovernanceInterface $record, GovernanceProposalInterface $proposal, AccountInterface $account): array {
    $address = GovernanceAccess::linkedAddress($account);
    $own = $this->ui->ownChoice($proposal, $address);
    $state = $this->state($proposal);
    return [
      'id' => $proposal->uuid(),
      'title' => (string) $proposal->label(),
      'group' => ['id' => $group->uuid(), 'title' => (string) $group->label()],
      'kind' => $proposal->isPayment() ? 'payment' : 'decision',
      'state' => $state,
      'startsAt' => date('c', $proposal->getVotingStart()),
      'endsAt' => date('c', $proposal->getVotingEnd()),
      'yourVote' => $own === NULL ? NULL : self::CHOICES[$own],
      // The time in the signed vote, so that the app knows which one this is.
      'yourVoteAt' => $own === NULL ? NULL : $proposal->getVotes()[strtolower($address)]['created'] ?? NULL,
      'needsVote' => $state === 'open' && $own === NULL && $this->isVoter($group, $account) && $this->hasRole($record, $account) === TRUE,
      'results' => $this->results($proposal, $record),
      'payment' => $this->payment($group, $record, $proposal, $account),
    ];
  }

  private function state(GovernanceProposalInterface $proposal): string {
    $phase = $this->ui->phase($proposal);
    if ($phase === GovernanceUi::PHASE_FINAL) {
      return $this->ui->outcome($proposal) === PassRule::PASSED ? 'passed' : 'not-passed';
    }
    if ($phase === GovernanceUi::PHASE_COUNTING || $proposal->getHubState() === GovernanceProposalInterface::HUB_STATE_CLOSED) {
      return 'counting';
    }
    return $proposal->getVotingStart() > $this->time->getRequestTime() ? 'upcoming' : 'open';
  }

  /**
   * What a payment pays. Who gets it is for the group's members only.
   */
  private function payment(GroupInterface $group, SafeGovernanceInterface $record, GovernanceProposalInterface $proposal, AccountInterface $account): ?array {
    if (!$proposal->isPayment()) {
      return NULL;
    }
    $payment = $this->ui->payment($proposal, $record);
    $people = GovernanceAccess::receivesPeopleDetails($group, $account);
    return [
      'amount' => isset($payment['amount']) ? $payment['amount']->format() : NULL,
      'to' => $people && isset($payment['user']) ? (string) $payment['user']->getDisplayName() : NULL,
      'account' => $people ? $payment['recipient'] ?? NULL : NULL,
      'practice' => (bool) $this->networks->load($record->getNetworkId())?->isTestnet(),
      'progress' => $this->progress($proposal),
    ];
  }

  /**
   * How far a passed payment is, or NULL before it passes.
   */
  private function progress(GovernanceProposalInterface $proposal): ?string {
    if ($this->state($proposal) !== 'passed') {
      return NULL;
    }
    if ($this->ui->isOutsidePayment($proposal)) {
      return 'stopped';
    }
    return match ($proposal->getExecutionState()) {
      'carried_out' => 'paid',
      'sending' => 'sending',
      'on_hold', 'escalated', 'failed', 'not_passed' => 'stopped',
      default => 'waiting',
    };
  }

  /**
   * The count so far or the final one; NULL while the site has none to show.
   */
  private function results(GovernanceProposalInterface $proposal, SafeGovernanceInterface $record): ?array {
    $scores = $proposal->getScores();
    if ($scores === [] || $proposal->getReadAt() === NULL || $this->state($proposal) === 'counting') {
      return NULL;
    }
    return [
      'for' => (float) ($scores[0] ?? 0),
      'against' => (float) ($scores[1] ?? 0),
      'abstain' => (float) ($scores[2] ?? 0),
      'needed' => (int) $this->ui->needed($proposal, $record),
      'asOf' => date('c', $proposal->getReadAt()),
    ];
  }

  /**
   * Whether the person can vote, or change their vote, and if not, why.
   *
   * As "Your vote" on the site's page decides it (VoteRegion).
   */
  private function standing(GroupInterface $group, SafeGovernanceInterface $record, GovernanceProposalInterface $proposal, AccountInterface $account): string {
    if ($this->state($proposal) !== 'open') {
      return 'closed';
    }
    if (!$this->isVoter($group, $account)) {
      return 'members-only';
    }
    $address = GovernanceAccess::linkedAddress($account);
    if ($address === NULL) {
      return 'no-wallet';
    }
    if ($this->ui->ownChoice($proposal, $address) !== NULL) {
      return 'can';
    }
    $role = $this->hasRole($record, $account);
    if ($role !== TRUE) {
      return $role === NULL ? 'unknown' : 'not-approved';
    }
    // Who can vote was settled when the vote started.
    $block = $proposal->getSnapshotBlock();
    $then = preg_match('/^[0-9]{1,15}$/D', $block) === 1
      ? $this->membership->wears($record, $address, 'member_hat', '0x' . dechex((int) $block))
      : NULL;
    return $then === FALSE ? 'too-recent' : 'can';
  }

  /**
   * Whether the site lets the person vote in this group, wallet aside.
   */
  private function isVoter(GroupInterface $group, AccountInterface $account): bool {
    return $group->getMember($account) && $this->permissions->hasPermissionInGroup(GovernanceAccess::VOTE, $account, $group);
  }

  /**
   * Whether the person's wallet has the voting role; NULL when unreadable.
   */
  private function hasRole(SafeGovernanceInterface $record, AccountInterface $account): ?bool {
    $address = GovernanceAccess::linkedAddress($account);
    if ($address === NULL) {
      return FALSE;
    }
    $key = $record->id() . ':' . strtolower($address);
    if (!array_key_exists($key, $this->roles)) {
      $this->roles[$key] = $this->membership->wears($record, $address, 'member_hat');
    }
    return $this->roles[$key];
  }

  /**
   * Who proposed it, or NULL for someone without an account here.
   */
  private function author(GovernanceProposalInterface $proposal): ?array {
    $user = $this->signers->getUserByAddress(strtolower($proposal->getAuthor()));
    return $user ? ['id' => $user->uuid(), 'name' => (string) $user->getDisplayName()] : NULL;
  }

  /**
   * The group's votes, without any whose times the site hasn't read yet.
   *
   * @return \Drupal\safe_governance\Entity\GovernanceProposalInterface[]
   */
  private function proposals(SafeGovernanceInterface $record): array {
    return array_values(array_filter($this->list->proposals($record), self::isRead(...)));
  }

  private static function isRead(GovernanceProposalInterface $proposal): bool {
    return $proposal->getVotingStart() !== NULL && $proposal->getVotingEnd() !== NULL;
  }

  /**
   * The group's voting record, when it votes here and the person may look.
   */
  private function record(GroupInterface $group, AccountInterface $account): ?SafeGovernanceInterface {
    return $this->permissions->hasPermissionInGroup(GovernanceAccess::VIEW, $account, $group)
      ? $this->membership->readyRecord($group)
      : NULL;
  }

}
