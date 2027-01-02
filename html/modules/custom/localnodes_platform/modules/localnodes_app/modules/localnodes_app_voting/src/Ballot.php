<?php

declare(strict_types=1);

namespace Drupal\localnodes_app_voting;

use Drupal\Core\Flood\FloodInterface;
use Drupal\Core\Session\AccountInterface;
use Drupal\group\Entity\GroupInterface;
use Drupal\localnodes_app_votes\Votes;
use Drupal\safe_governance\Entity\GovernanceProposalInterface;
use Drupal\safe_governance_group\Access\GovernanceAccess;
use Drupal\safe_governance_group\Controller\VoteController;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;

/**
 * Hands the phone app a vote to sign, and takes it back signed.
 *
 * The site's own vote routes do the work (VoteController), after the access
 * check those routes ask for: the public-record notice, the person's linked
 * account, and that the signed vote is theirs and exactly what was given out.
 * The voting service checks the signature. Nothing here counts as a vote.
 */
final class Ballot {

  /**
   * Ballots and signed votes one person may send in an hour.
   */
  private const LIMIT = 60;

  private const REASONS = [
    'public_notice' => 'public-notice',
    'no_wallet' => 'no-wallet',
    'wrong_account' => 'wrong-account',
    'no_power' => 'no-power',
    'closed' => 'closed',
    'refused' => 'refused',
  ];

  public function __construct(
    private readonly GovernanceAccess $access,
    private readonly VoteController $site,
    private readonly FloodInterface $flood,
    private readonly AccountInterface $account,
  ) {}

  public static function create(ContainerInterface $container): self {
    return new self(
      GovernanceAccess::create($container),
      VoteController::create($container),
      $container->get('flood'),
      $container->get('current_user'),
    );
  }

  /**
   * The vote to sign, or NULL when the person may not see the group's votes.
   *
   * @param \Drupal\group\Entity\GroupInterface[] $groups
   *   The vote's groups that the person may see.
   * @param string $choice
   *   For, against or abstain, as in Votes::CHOICES.
   */
  public function give(array $groups, GovernanceProposalInterface $proposal, string $choice): ?array {
    $group = $this->votingGroup($groups);
    if (!$group) {
      return NULL;
    }
    $number = array_search($choice, Votes::CHOICES, TRUE);
    $given = $this->answer($this->site->message($group, $proposal, new Request(['choice' => (string) $number])));
    return [
      'group' => ['id' => $group->uuid(), 'title' => (string) $group->label()],
      'title' => (string) $proposal->label(),
      'choice' => Votes::CHOICES[$given['typedData']['message']['choice']],
      'address' => $given['typedData']['message']['from'],
      'chainId' => $given['chainId'],
      'typedData' => $given['typedData'],
    ];
  }

  /**
   * Passes on a signed vote, its body untouched.
   *
   * @param \Drupal\group\Entity\GroupInterface[] $groups
   *   The vote's groups that the person may see.
   *
   * @return array{group: \Drupal\group\Entity\GroupInterface, choice: string}|null
   *   NULL when the person may not see the group's votes.
   */
  public function take(array $groups, GovernanceProposalInterface $proposal, Request $signed): ?array {
    $group = $this->votingGroup($groups);
    return $group ? [
      'group' => $group,
      'choice' => Votes::CHOICES[$this->answer($this->site->vote($group, $proposal, $signed))['choice']],
    ] : NULL;
  }

  /**
   * The group the person votes in: more than one may share a fund.
   */
  private function votingGroup(array $groups): ?GroupInterface {
    $seen = array_filter($groups, fn (GroupInterface $group): bool => $this->access->accessView($group, $this->account)->isAllowed());
    if (!$seen) {
      return NULL;
    }
    foreach ($seen as $group) {
      if ($this->access->accessVote($group, $this->account)->isAllowed()) {
        $this->count();
        return $group;
      }
    }
    throw new Refused('members-only');
  }

  private function count(): void {
    $who = (string) $this->account->id();
    if (!$this->flood->isAllowed('localnodes_app_voting', self::LIMIT, 3600, $who)) {
      throw new Refused('busy', 429);
    }
    $this->flood->register('localnodes_app_voting', 3600, $who);
  }

  /**
   * What the site's route answered, or its refusal as the app's.
   */
  private function answer(JsonResponse $response): array {
    $body = json_decode((string) $response->getContent(), TRUE);
    $status = $response->getStatusCode();
    if ($status === 200) {
      return $body;
    }
    $reason = self::REASONS[$body['code'] ?? $body['error'] ?? ''] ?? NULL;
    throw match (TRUE) {
      $reason !== NULL => new Refused($reason),
      $status === 429 => new Refused('busy', 429),
      default => new Refused('unavailable', 502),
    };
  }

}
