<?php

declare(strict_types=1);

namespace Drupal\localnodes_app_payments;

use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Session\AccountInterface;
use Drupal\Core\Url;
use Drupal\group\Access\GroupPermissionCheckerInterface;
use Drupal\group\Entity\GroupInterface;
use Drupal\group_treasury\Controller\GroupTreasuryController;
use Drupal\group_treasury\Service\GroupTreasuryService;
use Drupal\localnodes_app\InvalidInput;
use Drupal\safe_governance_group\Access\GovernanceAccess;
use Drupal\safe_smart_accounts\Entity\SafeAccountInterface;
use Drupal\safe_smart_accounts\Entity\SafeTransactionInterface;
use Drupal\safe_smart_accounts\Network\NetworkRegistry;
use Drupal\safe_smart_accounts\Payment\DirectPaymentRule;
use Drupal\safe_smart_accounts\Service\GroupFundSendAccess;
use Drupal\safe_smart_accounts\Service\PaymentState;
use Drupal\safe_smart_accounts\Service\ReceiptStatusUpdater;
use Drupal\safe_smart_accounts\Service\SafeConfigurationService;
use Drupal\safe_smart_accounts\Service\UserSignerResolver;
use Drupal\safe_smart_accounts\Ui\AssetNames;
use Drupal\safe_smart_accounts\Ui\CallKind;
use Drupal\safe_smart_accounts\Ui\PaymentView;
use Drupal\safe_smart_accounts\Value\Address;

/**
 * What the apps may know about a group fund's payments, as plain arrays.
 *
 * It follows the rules of the site's Group Fund pages. Callers check that the
 * person may see the group; everything else is checked here, and NULL means
 * "not there, or not theirs to know".
 */
final class Payments {

  private const VIEW = 'view group_treasury';

  private const PER_PAGE = 20;

  /**
   * The most payments the first screen gets.
   */
  private const MAX_WAITING = 20;

  public function __construct(
    private readonly EntityTypeManagerInterface $entities,
    private readonly GroupPermissionCheckerInterface $permissions,
    private readonly GroupTreasuryService $funds,
    private readonly PaymentView $view,
    private readonly PaymentState $states,
    private readonly ReceiptStatusUpdater $record,
    private readonly DirectPaymentRule $rule,
    private readonly GroupFundSendAccess $fundAccess,
    private readonly SafeConfigurationService $settings,
    private readonly UserSignerResolver $signers,
    private readonly NetworkRegistry $networks,
    private readonly AssetNames $names,
  ) {}

  /**
   * The group's payments: unsent in the order they go out, then the finished.
   */
  public function ofGroup(GroupInterface $group, AccountInterface $account, ?string $after): ?array {
    if ($after !== NULL && preg_match('/^[1-9][0-9]{0,5}$/D', $after) !== 1) {
      throw new InvalidInput('after', 'This is not a place in the list.');
    }
    $fund = $this->fund($group, $account);
    if (!$fund) {
      return NULL;
    }
    $all = $this->sorted($fund, $this->load($fund));
    $start = (int) $after;
    $items = array_map(
      fn (SafeTransactionInterface $payment): array => $this->summary($group, $fund, $payment, $account),
      array_slice($all, $start, self::PER_PAGE),
    );
    $end = $start + self::PER_PAGE;
    return ['items' => $items, 'next' => $end < count($all) ? (string) $end : NULL];
  }

  /**
   * Payments the person can approve or send now, oldest first.
   *
   * @param \Drupal\group\Entity\GroupInterface[] $groups
   *   Groups the person may see.
   */
  public function waitingFor(array $groups, AccountInterface $account): array {
    $waiting = [];
    foreach ($groups as $group) {
      $fund = $this->fund($group, $account);
      // Nobody else has a step, so the public record isn't asked for them.
      if (!$fund || !($this->fundAccess->isApprover($fund, $account) || $this->maySend($group, $account))) {
        continue;
      }
      foreach ($this->load($fund, ['pending']) as $payment) {
        $summary = $this->summary($group, $fund, $payment, $account);
        // Groups that share a fund share its payments. One is enough here,
        // from the group where the person has a step.
        if ($summary['yourStep'] !== NULL) {
          $waiting[$payment->id()] ??= $summary;
        }
      }
    }
    ksort($waiting);
    return array_slice(array_values($waiting), 0, self::MAX_WAITING);
  }

  /**
   * A payment and the groups whose fund it is from: more than one may share it.
   *
   * @return array{0: \Drupal\group\Entity\GroupInterface[], 1: \Drupal\safe_smart_accounts\Entity\SafeTransactionInterface}|null
   *   Not checked against the person yet.
   */
  public function find(string $uuid, AccountInterface $account): ?array {
    $found = $this->entities->getStorage('safe_transaction')->loadByProperties(['uuid' => $uuid]);
    $payment = reset($found);
    $fund = $payment instanceof SafeTransactionInterface ? $payment->getSafeAccount() : NULL;
    if (!$fund) {
      return NULL;
    }
    $links = $this->entities->getStorage('group_content')->loadByProperties([
      'plugin_id' => 'group_safe_account:safe_account',
      'entity_id' => $fund->id(),
    ]);
    $groups = array_values(array_filter(array_map(static fn ($link): ?GroupInterface => $link->getGroup(), $links)));
    // Elsewhere the person is offered less.
    $rank = fn (GroupInterface $group): int => $this->maySend($group, $account) ? 0 : ($group->getMember($account) ? 1 : 2);
    usort($groups, static fn (GroupInterface $a, GroupInterface $b): int => $rank($a) <=> $rank($b));
    return $groups ? [$groups, $payment] : NULL;
  }

  /**
   * One payment, or NULL when the person may not see the group's fund.
   */
  public function payment(GroupInterface $group, SafeTransactionInterface $payment, AccountInterface $account): ?array {
    $fund = $this->fund($group, $account);
    if (!$fund || (string) $payment->getSafeAccount()?->id() !== (string) $fund->id()) {
      return NULL;
    }
    // As the site's list does: a payment sent a while ago may be confirmed.
    if ($payment->getStatus() === 'pending') {
      $this->record->settleList($fund, [$payment]);
    }
    $people = $this->receivesDetails($group, $fund, $account);
    $author = $people ? $payment->getCreatedBy() : NULL;
    $refusal = $people && $payment->getStatus() === 'pending' ? $this->rule->checkTransaction($payment) : NULL;
    $summary = $this->summary($group, $fund, $payment, $account);
    // Most payments are named by what they are for. Once is enough.
    $for = $people ? trim((string) $payment->get('description')->value) : '';
    return $summary + [
      'description' => $for === $summary['title'] ? '' : $for,
      'author' => $author ? ['id' => $author->uuid(), 'name' => (string) $author->getDisplayName()] : NULL,
      'approvers' => $people ? $this->approvers($fund, $payment, $account) : NULL,
      'note' => $refusal ? trim(html_entity_decode(strip_tags((string) $refusal->toMarkup()), ENT_QUOTES | ENT_HTML5)) : NULL,
      'page' => Url::fromRoute('group_treasury.transaction_view', ['group' => $group->id(), 'safe_transaction' => $payment->id()])->toString(),
    ];
  }

  private function summary(GroupInterface $group, SafeAccountInterface $fund, SafeTransactionInterface $payment, AccountInterface $account): array {
    $people = $this->receivesDetails($group, $fund, $account);
    $state = $this->states->evaluate($payment, $fund, GovernanceAccess::linkedAddress($account));
    $key = $this->state($payment, $state);
    $call = $this->call($fund, $payment);
    $payee = $call->recipient ?? $call->target;
    $plain = $people && $call->kind === CallKind::TRANSFER;
    $pays = in_array($call->kind, [CallKind::TRANSFER, CallKind::TOKEN_TRANSFER], TRUE);
    return [
      'id' => $payment->uuid(),
      'title' => $people ? $this->view->name($payment) : NULL,
      'group' => ['id' => $group->uuid(), 'title' => (string) $group->label()],
      'kind' => $pays ? 'payment' : ($call->kind === CallKind::SETTINGS_CHANGE ? 'change' : 'other'),
      'amount' => $pays ? $this->amount($fund, $payment) : NULL,
      // What a wallet signs: exact, where the words above are rounded.
      'value' => $plain ? $payment->signingFields()['value'] : NULL,
      'coin' => $plain ? $this->coin($fund) : NULL,
      'transaction' => $plain ? $this->transaction($fund, $payment) : NULL,
      'to' => $people && $pays ? $this->signers->getUserByAddress(strtolower($payee))?->getDisplayName() : NULL,
      'account' => $people && $pays ? $payee : NULL,
      'state' => $key,
      'approvals' => $state['approvals'],
      'needed' => $state['needed'],
      'youApproved' => $state['viewer_approved'],
      'yourStep' => $this->yourStep($group, $payment, $state, $key, $account),
      'practice' => (bool) $this->networks->forAccount($fund)?->isTestnet(),
      'createdAt' => date('c', (int) $payment->get('created')->value),
    ];
  }

  /**
   * Where a payment is, as the site's own badge says it.
   */
  private function state(SafeTransactionInterface $payment, array $state): string {
    // A send nobody can find may still have paid. Only the fund's own count,
    // read now, says it can be sent again.
    if ($state['send_dropped'] && $this->record->placeInLine($payment) !== ReceiptStatusUpdater::PLACE_UNUSED) {
      return 'sending';
    }
    return match ($state['key']) {
      'needs_your_approval', 'waiting_for_approvals' => 'needs-approvals',
      'waiting_earlier' => 'waiting',
      'ready' => 'ready',
      'waiting_confirmation' => 'sending',
      'sent' => 'sent',
      'cancelled' => 'cancelled',
      'failed' => $state['execution_failed'] ? 'failed' : 'unconfirmed',
      default => 'unconfirmed',
    };
  }

  /**
   * What the payment's page offers the person: "approve", "send" or nothing.
   */
  private function yourStep(GroupInterface $group, SafeTransactionInterface $payment, array $state, string $key, AccountInterface $account): ?string {
    $step = match (TRUE) {
      $key === 'needs-approvals' && $state['key'] === 'needs_your_approval' => 'approve',
      $key === 'ready' && $this->maySend($group, $account) => 'send',
      default => NULL,
    };
    return $step !== NULL && $this->rule->checkTransaction($payment) === NULL ? $step : NULL;
  }

  /**
   * The amount in the words of the site's own list, or NULL if unreadable.
   */
  private function amount(SafeAccountInterface $fund, SafeTransactionInterface $payment): ?string {
    $row = $this->view->row($payment, $fund, ['audience' => 'group', 'payment_details' => FALSE, 'payment_url' => static fn (): Url => Url::fromRoute('<none>')]);
    $text = (string) ($row['data'][1]['data']['content']['#context']['text'] ?? '');
    return $text === '' ? NULL : $text;
  }

  /**
   * The network's own coin, named as in amount().
   *
   * @return array{name: string, decimals: int}
   */
  private function coin(SafeAccountInterface $fund): array {
    $network = $this->networks->forAccount($fund);
    $native = $network?->getNativeCurrency() ?? [];
    return [
      'name' => $this->names->plainName($network, 'native') ?? (string) ($native['symbol'] ?? ''),
      'decimals' => (int) ($native['decimals'] ?? 18),
    ];
  }

  /**
   * Which transaction of which fund this is, or NULL without a place in line.
   *
   * @return array{fund: string, chainId: int, nonce: string}|null
   */
  private function transaction(SafeAccountInterface $fund, SafeTransactionInterface $payment): ?array {
    $nonce = $payment->get('nonce')->value;
    return $nonce === NULL || $nonce === '' ? NULL : [
      'fund' => Address::checksum($fund->getSafeAddress()),
      'chainId' => $this->networks->forAccount($fund)->getChainId(),
      'nonce' => (string) (int) $nonce,
    ];
  }

  /**
   * Everyone who approves payments, and whether they approved this one.
   */
  private function approvers(SafeAccountInterface $fund, SafeTransactionInterface $payment, AccountInterface $account): array {
    $own = strtolower((string) GovernanceAccess::linkedAddress($account));
    $state = $this->states->evaluate($payment, $fund, $own ?: NULL);
    return array_map(function (string $address) use ($state, $own): array {
      $at = $state['approved_by'][$address] ?? NULL;
      return [
        'name' => $this->name($address),
        'you' => $address === $own,
        'approved' => array_key_exists($address, $state['approved_by']),
        'approvedAt' => $at === NULL ? NULL : date('c', $at),
      ];
    }, $state['approvers']);
  }

  /**
   * A person's name here, or their account in short.
   */
  private function name(string $address): string {
    $user = $this->signers->getUserByAddress(strtolower($address));
    return $user ? (string) $user->getDisplayName() : Address::short($address);
  }

  private function call(SafeAccountInterface $fund, SafeTransactionInterface $payment): CallKind {
    $fields = $payment->signingFields();
    return CallKind::classify(
      $fields['to'],
      $fields['value'],
      $fields['data'],
      $fields['operation'],
      $fund->getSafeAddress(),
      array_column($this->networks->forAccount($fund)?->getTokens() ?? [], 'address'),
      $this->settings->detectConfigurationChange($fields['data']),
    );
  }

  /**
   * In the site's order: by place in line, then the finished, newest first.
   *
   * @param \Drupal\safe_smart_accounts\Entity\SafeAccountInterface $fund
   *   The fund.
   * @param \Drupal\safe_smart_accounts\Entity\SafeTransactionInterface[] $payments
   *   Its payments.
   *
   * @return \Drupal\safe_smart_accounts\Entity\SafeTransactionInterface[]
   *   The same payments.
   */
  private function sorted(SafeAccountInterface $fund, array $payments): array {
    $this->record->settleList($fund, $payments);
    $place = function (SafeTransactionInterface $payment) use ($fund): array {
      $id = (int) $payment->id();
      if (in_array($this->states->evaluate($payment, $fund)['key'], GroupTreasuryController::FINISHED_KEYS, TRUE)) {
        return [2, -(int) ($payment->get('executed_at')->value ?: $payment->get('created')->value), -$id];
      }
      $nonce = $payment->get('nonce')->value;
      return $nonce === NULL ? [1, 0, $id] : [0, (int) $nonce, $id];
    };
    $places = array_map($place, $payments);
    uksort($payments, static fn ($a, $b): int => $places[$a] <=> $places[$b]);
    return array_values($payments);
  }

  /**
   * The fund's payments, by ID.
   *
   * @return \Drupal\safe_smart_accounts\Entity\SafeTransactionInterface[]
   */
  private function load(SafeAccountInterface $fund, array $statuses = []): array {
    return $this->entities->getStorage('safe_transaction')->loadByProperties(['safe_account' => $fund->id()] + ($statuses ? ['status' => $statuses] : []));
  }

  private function maySend(GroupInterface $group, AccountInterface $account): bool {
    return $this->permissions->hasPermissionInGroup(GroupFundSendAccess::SEND_PERMISSION, $account, $group);
  }

  /**
   * Whether the person is told who is paid, by whom and what for.
   */
  private function receivesDetails(GroupInterface $group, SafeAccountInterface $fund, AccountInterface $account): bool {
    return $group->getMember($account) || $this->fundAccess->isApprover($fund, $account);
  }

  /**
   * The group's fund, when it is in use and the person may look.
   */
  private function fund(GroupInterface $group, AccountInterface $account): ?SafeAccountInterface {
    if (!$this->permissions->hasPermissionInGroup(self::VIEW, $account, $group)) {
      return NULL;
    }
    $fund = $this->funds->getTreasury($group);
    return $fund && $fund->isActive() && $this->networks->forAccount($fund) ? $fund : NULL;
  }

}
