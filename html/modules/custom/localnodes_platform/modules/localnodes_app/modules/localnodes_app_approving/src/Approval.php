<?php

declare(strict_types=1);

namespace Drupal\localnodes_app_approving;

use Drupal\Core\Flood\FloodInterface;
use Drupal\Core\Session\AccountInterface;
use Drupal\group\Entity\GroupInterface;
use Drupal\group_treasury\Service\GroupTreasuryService;
use Drupal\group_treasury\Service\PublicNotice;
use Drupal\localnodes_app_payments\Payments;
use Drupal\localnodes_app_voting\Refused;
use Drupal\safe_governance_group\Access\GovernanceAccess;
use Drupal\safe_smart_accounts\Controller\SafeTransactionController;
use Drupal\safe_smart_accounts\Entity\SafeTransactionInterface;
use Drupal\safe_smart_accounts\Network\NetworkRegistry;
use Drupal\safe_smart_accounts\Payment\DirectPaymentRule;
use Drupal\safe_smart_accounts\Service\GroupFundSendAccess;
use Drupal\safe_smart_accounts\Service\SafeSnapshotService;
use Drupal\safe_smart_accounts\Value\Address;
use Drupal\safe_smart_accounts\Value\SnapshotResult;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\HttpFoundation\Request;

/**
 * Hands the phone app a payment to approve, and takes the signed approval.
 *
 * The site's own approve route does the work (SafeTransactionController),
 * after the access check and the public-record notice that stand in front of
 * it: on the public record the person's linked account must be an approver,
 * and the signature must be that account's, over exactly this payment.
 * Nothing here counts as an approval, and no stored approval is given out.
 */
final class Approval {

  /**
   * Payments to sign and signed approvals one person may ask for in an hour.
   */
  private const LIMIT = 60;

  /**
   * Before this version a fund's account signs without the network's number.
   */
  private const OLDEST_VERSION = '1.3.0';

  private const NOBODY = '0x0000000000000000000000000000000000000000';

  public function __construct(
    private readonly Payments $payments,
    private readonly GroupTreasuryService $funds,
    private readonly PublicNotice $notice,
    private readonly GroupFundSendAccess $fundAccess,
    private readonly DirectPaymentRule $rule,
    private readonly NetworkRegistry $networks,
    private readonly SafeSnapshotService $snapshots,
    private readonly SafeTransactionController $site,
    private readonly FloodInterface $flood,
    private readonly AccountInterface $account,
  ) {}

  public static function create(ContainerInterface $container): self {
    return new self(
      $container->get('localnodes_app_payments.payments'),
      $container->get('group_treasury.treasury_service'),
      $container->get('group_treasury.public_notice'),
      $container->get('safe_smart_accounts.group_fund_access'),
      $container->get('safe_smart_accounts.direct_payment_rule'),
      $container->get('safe_smart_accounts.network_registry'),
      $container->get('safe_smart_accounts.snapshot_service'),
      SafeTransactionController::create($container),
      $container->get('flood'),
      $container->get('current_user'),
    );
  }

  /**
   * The payment to sign, or NULL when the person may not see the fund.
   *
   * @param \Drupal\group\Entity\GroupInterface[] $groups
   *   The groups with this payment's fund that the person may see.
   */
  public function give(array $groups, SafeTransactionInterface $payment): ?array {
    $found = $this->toApprove($groups, $payment);
    if (!$found) {
      return NULL;
    }
    [, $shown, $address] = $found;
    $fund = $payment->getSafeAccount();
    $chain = $this->networks->forAccount($fund)->getChainId();
    $fields = $payment->signingFields();
    return [
      'group' => $shown['group'],
      'title' => $shown['title'],
      'address' => Address::checksum($address),
      'chainId' => $chain,
      'domain' => ['chainId' => $chain, 'verifyingContract' => Address::checksum($fund->getSafeAddress())],
      // As SignatureVerifier::safeTxHash() has the fund's account hash it.
      'message' => [
        'to' => Address::checksum($fields['to']),
        'value' => $fields['value'],
        'data' => $fields['data'],
        'operation' => $fields['operation'],
        'safeTxGas' => '0',
        'baseGas' => '0',
        'gasPrice' => '0',
        'gasToken' => self::NOBODY,
        'refundReceiver' => self::NOBODY,
        'nonce' => (string) $fields['nonce'],
      ],
      'approvals' => $shown['approvals'],
      'needed' => $shown['needed'],
      'last' => $shown['approvals'] + 1 >= $shown['needed'],
    ];
  }

  /**
   * Passes a signature on to the site's own approve route.
   *
   * @param \Drupal\group\Entity\GroupInterface[] $groups
   *   The groups with this payment's fund that the person may see.
   *
   * @return \Drupal\group\Entity\GroupInterface|null
   *   The group it was approved in. NULL when the person may not see the
   *   fund.
   */
  public function take(array $groups, SafeTransactionInterface $payment, string $signature): ?GroupInterface {
    $found = $this->toApprove($groups, $payment, TRUE);
    if (!$found) {
      return NULL;
    }
    [$group, , $address] = $found;
    $fund = $payment->getSafeAccount();
    if (preg_match('/^0x[0-9a-fA-F]{130}$/D', $signature) !== 1 || !$this->site->transactionApiAccess($fund, $payment, $this->account)->isAllowed()) {
      throw new Refused('refused');
    }
    $request = Request::create('/', 'POST', content: json_encode(['signature' => $signature, 'signer' => $address], JSON_THROW_ON_ERROR));
    $status = $this->site->signTransaction($fund, $payment, $request)->getStatusCode();
    return match (TRUE) {
      $status === 200 => $group,
      $status >= 500 => throw new Refused('unavailable', 502),
      default => throw new Refused('refused'),
    };
  }

  /**
   * The payment as its page shows it, if the person can approve it here now.
   *
   * An approver's answer rests on the fund as the public record has it now:
   * who approves, how many are needed, and which version its account is.
   *
   * @param \Drupal\group\Entity\GroupInterface[] $groups
   *   The groups with this payment's fund that the person may see.
   * @param bool $now
   *   FALSE when a look at the public record a few seconds ago will do.
   *
   * @return array{0: \Drupal\group\Entity\GroupInterface, 1: array, 2: string}|null
   *   The group, the payment and the person's account.
   */
  private function toApprove(array $groups, SafeTransactionInterface $payment, bool $now = FALSE): ?array {
    $fund = $payment->getSafeAccount();
    if (!$fund || !$groups) {
      return NULL;
    }
    $this->count();
    // Before the payment is read: what it shows is worked out only once.
    $approves = $this->fundAccess->isApprover($fund, $this->account);
    $record = $approves ? $this->snapshots->refresh($fund, $now) : NULL;
    $shown = NULL;
    foreach ($groups as $group) {
      if ($shown = $this->payments->payment($group, $payment, $this->account)) {
        break;
      }
    }
    if (!$shown) {
      return NULL;
    }
    $address = GovernanceAccess::linkedAddress($this->account);
    $fields = $payment->signingFields();
    $reason = match (TRUE) {
      !$address => 'no-wallet',
      !$approves => 'not-approver',
      $shown['state'] === 'cancelled' => 'cancelled',
      in_array($shown['state'], ['sending', 'sent', 'failed', 'unconfirmed'], TRUE) => 'sent',
      $this->rule->checkTransaction($payment) !== NULL => 'goes-by-vote',
      $shown['youApproved'] => 'already',
      $record->state !== SnapshotResult::FRESH => 'unavailable',
      version_compare((string) $record->record['version'], self::OLDEST_VERSION, '<') => 'on-page',
      // Only a plain payment whose every signed field the app can show.
      $shown['value'] === NULL || $shown['transaction'] === NULL || $fields['data'] !== '0x' || $fields['operation'] !== 0
        || !Address::isValidFormat($fields['to']) => 'on-page',
      $shown['yourStep'] !== 'approve' => 'refused',
      default => NULL,
    };
    if ($reason !== NULL) {
      throw new Refused($reason, $reason === 'unavailable' ? 502 : 409);
    }
    $this->askForNotice($groups, $payment);
    return [$group, $shown, $address];
  }

  /**
   * As the site's PublicNoticeGate: in every group that has this fund.
   *
   * Names the group whose notice is left, if the person may see it.
   */
  private function askForNotice(array $groups, SafeTransactionInterface $payment): void {
    foreach ($this->funds->getGroupsForTreasury($payment->getSafeAccount()) as $group) {
      if (!$this->notice->isAcknowledged($this->account, $group)) {
        $seen = array_filter($groups, static fn (GroupInterface $one): bool => $one->id() === $group->id());
        throw new Refused('public-notice', 409, $seen ? $group->uuid() : NULL);
      }
    }
  }

  private function count(): void {
    $who = (string) $this->account->id();
    if (!$this->flood->isAllowed('localnodes_app_approving', self::LIMIT, 3600, $who)) {
      throw new Refused('busy', 429);
    }
    $this->flood->register('localnodes_app_approving', 3600, $who);
  }

}
