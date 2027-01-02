<?php

declare(strict_types=1);

namespace Drupal\Tests\localnodes_app_approving\Kernel;

use Drupal\group_treasury\Service\PublicNotice;
use Drupal\localnodes_app_approving\Approval;
use Drupal\localnodes_app_payments\Payments;
use Drupal\localnodes_app_voting\Refused;
use Drupal\safe_smart_accounts\Abi\AbiEncoder;
use Drupal\safe_smart_accounts\Entity\SafeTransactionInterface;
use Drupal\safe_smart_accounts\Safe\Selectors;
use Drupal\safe_smart_accounts\Value\Address;
use Drupal\safe_smart_accounts_fund_voting_test\TestFundVoting;
use Drupal\Tests\safe_governance_group\Kernel\GovernanceGroupKernelTestBase;
use Drupal\user\UserInterface;
use GuzzleHttp\Psr7\Response;
use Psr\Http\Message\RequestInterface;

/**
 * The phone app approves only with the approver's own signature.
 *
 * @group localnodes_app
 * @group localnodes_platform
 */
final class ApprovalTest extends GovernanceGroupKernelTestBase {

  private const ANA = '0x9f082e184259d2f7089df5ced36679bb88bfe123';

  private const BEN = '0x15d34aaf54267db7d7c367839aaf71a00a2c6a65';

  private const SHOP = '0x9965507d1a55bcc2695c58ba16fb37d819b0a4dc';

  /**
   * {@inheritdoc}
   */
  protected static $modules = ['safe_smart_accounts_fund_voting_test'];

  /**
   * A fund's stored approvers have no config schema (safe_smart_accounts).
   *
   * {@inheritdoc}
   */
  protected $strictConfigSchema = FALSE;

  private UserInterface $ana;

  private UserInterface $ben;

  private UserInterface $member;

  private UserInterface $noWallet;

  private UserInterface $stranger;

  /**
   * Whose signature the chain finds, or NULL for a chain that is down.
   */
  private ?string $signedBy = self::BEN;

  /**
   * Whether the public record can't be read at all.
   */
  private bool $down = FALSE;

  /**
   * The version the fund's account answers.
   */
  private string $version = '1.4.1';

  /**
   * What the fund's account was asked to hash.
   */
  private array $hashed = [];

  protected function setUp(): void {
    parent::setUp();
    // The modules themselves need all of Open Social; these classes do not.
    $module = dirname(__DIR__, 3);
    $loader = $this->container->get('class_loader');
    foreach (['approving', 'payments', 'voting'] as $name) {
      $loader->addPsr4("Drupal\\localnodes_app_$name\\", dirname($module) . "/localnodes_app_$name/src");
    }
    $this->container->set('localnodes_app_payments.payments', new Payments(
      $this->entityTypeManager,
      $this->container->get('group_permission.checker'),
      $this->container->get('group_treasury.treasury_service'),
      $this->container->get('safe_smart_accounts.payment_view'),
      $this->container->get('safe_smart_accounts.payment_state'),
      $this->container->get('safe_smart_accounts.receipt_status_updater'),
      $this->container->get('safe_smart_accounts.direct_payment_rule'),
      $this->container->get('safe_smart_accounts.group_fund_access'),
      $this->container->get('safe_smart_accounts.configuration_service'),
      $this->container->get('safe_smart_accounts.user_signer_resolver'),
      $this->container->get('safe_smart_accounts.network_registry'),
      $this->container->get('safe_smart_accounts.asset_names'),
    ));

    $this->ana = $this->createSiteUser('Ana', self::ANA);
    $this->ben = $this->createSiteUser('Ben', self::BEN);
    $this->member = $this->createSiteUser('Mia', self::SHOP);
    $this->noWallet = $this->createSiteUser('Nora');
    $this->stranger = $this->createSiteUser('Olu');
    $this->createVotingGroup(['members' => [[$this->ana, TRUE], [$this->ben, FALSE], [$this->member, FALSE], [$this->noWallet, FALSE]]]);
    $this->entityTypeManager->getStorage('safe_configuration')->create([
      'id' => 'safe_' . $this->safe->id(),
      'label' => 'Fund',
      'safe_account_id' => (int) $this->safe->id(),
      'signers' => [self::ANA, self::BEN],
      'threshold' => 2,
      'salt_nonce' => 0,
    ])->save();
    $this->setSnapshot(['owners' => [self::ANA, self::BEN], 'threshold' => 2, 'nonce' => '3']);
    $this->fundOwners = [self::ANA, self::BEN];
    $this->fundThreshold = 2;
    $this->setCurrentUser($this->ben);
  }

  public function testAnApproverSignsThePaymentAndItIsKept(): void {
    $payment = $this->approvedBy($this->pay(), self::ANA);
    $given = $this->approval()->give([$this->group], $payment);
    $this->assertSame(
      [$this->group->uuid(), Address::checksum(self::BEN), 11155111, ['chainId' => 11155111, 'verifyingContract' => Address::checksum($this->safe->getSafeAddress())], 1, 2, TRUE],
      [$given['group']['id'], $given['address'], $given['chainId'], $given['domain'], $given['approvals'], $given['needed'], $given['last']],
    );
    $this->assertSame([Address::checksum(self::SHOP), '250000000000000001', '0x', 0, '3'], [
      $given['message']['to'], $given['message']['value'], $given['message']['data'], $given['message']['operation'], $given['message']['nonce'],
    ]);
    // The app compares these with the payment it showed.
    $shown = $this->container->get('localnodes_app_payments.payments')->payment($this->group, $payment, $this->ben);
    $this->assertSame([$shown['account'], $shown['value']], [$given['message']['to'], $given['message']['value']]);
    $this->assertSame($shown['transaction'], ['fund' => $given['domain']['verifyingContract'], 'chainId' => $given['domain']['chainId'], 'nonce' => $given['message']['nonce']]);
    $this->assertSame([], $this->hashed, 'Giving a payment to sign approves nothing.');
    $this->assertCount(1, $this->kept($payment));
    $this->assertStringNotContainsString(str_repeat('1', 128), json_encode($given), 'No stored approval is given out.');

    $taken = $this->approval()->take([$this->group], $payment, $this->signature());
    $this->assertSame($this->group->id(), $taken->id());
    $this->assertSame([self::ANA, self::BEN], array_column($this->kept($payment), 'signer'));
    // What was signed is what the fund's own account hashes, field by field.
    $types = ['address', 'uint256', 'bytes', 'uint8', 'uint256', 'uint256', 'uint256', 'address', 'address', 'uint256'];
    $this->assertSame([strtolower(AbiEncoder::callWith(Selectors::GET_TRANSACTION_HASH, $types, array_values($given['message'])))], $this->hashed);
    $this->assertRefused('already', fn () => $this->approval()->give([$this->group], $payment));
  }

  public function testOnlyTheApproversOwnSignatureIsKept(): void {
    $payment = $this->pay();
    $take = fn (string $signature) => fn () => $this->approval()->take([$this->group], $payment, $signature);
    foreach (['', 'not a signature', '0x' . str_repeat('c', 128), $this->signature() . "\n"] as $bad) {
      $this->assertRefused('refused', $take($bad));
    }
    $this->assertSame([], $this->hashed);

    // Someone else's signature, or one over another payment.
    $this->signedBy = self::ANA;
    $this->assertRefused('refused', $take($this->signature()));
    // The site still lists Ben, the fund's own account no longer does.
    $this->signedBy = self::BEN;
    $this->fundOwners = [self::ANA, self::SHOP];
    $this->assertRefused('refused', $take($this->signature()));
    $this->fundOwners = [self::ANA, self::BEN];
    $this->assertRefused('not-approver', $take($this->signature()));
    // The site took that over. Put Ben back.
    $this->container->get('safe_smart_accounts.snapshot_service')->refresh($this->safe, TRUE);
    $this->signedBy = NULL;
    $this->assertRefused('unavailable', $take($this->signature()), 502);
    $this->assertSame([], $this->kept($payment));
  }

  public function testNothingIsGivenOrTakenBeforeTheNoticeIsRead(): void {
    $payment = $this->pay();
    $this->config(PublicNotice::CONFIG)->set('text', 'Payments are public.')->save();
    $this->assertRefusedBothWays('public-notice', $payment);

    $this->assertSame($this->group->uuid(), $this->refusal(fn () => $this->approval()->give([$this->group], $payment))->group);

    $notice = $this->container->get('group_treasury.public_notice');
    $notice->acknowledge($this->ben, $this->group, $notice->currentHash());
    $this->assertNotNull($this->approval()->take([$this->group], $payment, $this->signature()));
  }

  public function testWhoMayNotApprove(): void {
    $payment = $this->pay();
    $this->setCurrentUser($this->noWallet);
    $this->assertRefusedBothWays('no-wallet', $payment);
    $this->setCurrentUser($this->member);
    $this->assertRefusedBothWays('not-approver', $payment);

    $this->setCurrentUser($this->stranger);
    $this->assertNull($this->approval()->give([$this->group], $payment), 'Not theirs to know about.');
    $this->assertNull($this->approval()->take([$this->group], $payment, $this->signature()));
    $this->setCurrentUser($this->ben);
    $this->assertNull($this->approval()->give([], $payment));
    $this->assertSame([], $this->kept($payment));
  }

  public function testWhatCannotBeApprovedHere(): void {
    foreach (['executed' => 'sent', 'failed' => 'sent', 'cancelled' => 'cancelled'] as $status => $reason) {
      $this->assertRefusedBothWays($reason, $this->pay(['status' => $status]));
    }
    $this->assertRefusedBothWays('sent', $this->pay(['blockchain_tx_hash' => '0x' . str_repeat('ab', 32)]));

    // changeThreshold(1), a call nobody can read, a delegate call, no place.
    $change = '0x694e80c3' . str_pad('1', 64, '0', STR_PAD_LEFT);
    $this->assertRefusedBothWays('on-page', $this->pay(['to_address' => $this->safe->getSafeAddress(), 'value' => '0', 'data' => $change]));
    $this->assertRefusedBothWays('on-page', $this->pay(['data' => '0x12345678']));
    $this->assertRefusedBothWays('on-page', $this->pay()->set('operation', 1));
    $this->assertRefusedBothWays('on-page', $this->pay(['nonce' => NULL]));

    $payment = $this->pay();
    $this->container->get('state')->set(TestFundVoting::FUNDS, [$this->safe->id()]);
    $this->assertRefusedBothWays('goes-by-vote', $payment);
    $this->assertSame([], $this->hashed);
  }

  /**
   * What the site remembers of the fund may be old.
   */
  public function testTheFundIsReadFromThePublicRecord(): void {
    $payment = $this->pay();
    $this->setSnapshot(['owners' => [self::ANA, self::BEN], 'threshold' => 2, 'nonce' => '3', 'read_at' => $this->now - 600]);
    $this->fundThreshold = 1;
    $given = $this->approval()->give([$this->group], $payment);
    $this->assertSame([1, TRUE], [$given['needed'], $given['last']]);
    $this->approval()->take([$this->group], $payment, $this->signature());
    $this->assertSame(1, $this->container->get('localnodes_app_payments.payments')->payment($this->group, $payment, $this->ben)['needed']);
  }

  public function testAnOldFundOrASilentRecord(): void {
    $payment = $this->pay();
    $old = ['owners' => [self::ANA, self::BEN], 'threshold' => 2, 'nonce' => '3', 'read_at' => $this->now - 600];
    $this->setSnapshot($old);
    $this->version = '1.2.0';
    $this->assertRefusedBothWays('on-page', $payment);
    $this->setSnapshot($old);
    $this->down = TRUE;
    $this->assertRefusedBothWays('unavailable', $payment, 502);
    $this->assertSame([], $this->hashed);
  }

  public function testOnePersonCannotKeepAsking(): void {
    $payment = $this->pay();
    for ($i = 0; $i < 60; $i++) {
      $this->approval()->give([$this->group], $payment);
    }
    $this->assertRefusedBothWays('busy', $payment, 429);
    $this->setCurrentUser($this->ana);
    $this->assertNotNull($this->approval()->give([$this->group], $payment));
  }

  /**
   * {@inheritdoc}
   */
  public function chainAnswer(RequestInterface $request): Response {
    $call = json_decode((string) $request->getBody(), TRUE);
    $data = strtolower((string) ($call['params'][0]['data'] ?? ''));
    $to = (string) ($call['params'][0]['to'] ?? '');
    $own = $to === strtolower($this->safe->getSafeAddress());
    $result = NULL;
    if (($call['method'] ?? '') === 'eth_getBalance') {
      $result = $this->down ? NULL : '0xde0b6b3a7640000';
    }
    elseif ($own && str_starts_with($data, Selectors::NONCE)) {
      $result = AbiEncoder::encode(['uint256'], ['3']);
    }
    elseif ($own && str_starts_with($data, Selectors::VERSION)) {
      $result = AbiEncoder::encode(['string'], [$this->version]);
    }
    elseif (str_starts_with($data, Selectors::GET_TRANSACTION_HASH)) {
      $this->hashed[] = $data;
      $result = '0x' . str_repeat('5a', 32);
    }
    elseif (preg_match('/^0x0{39}1$/', $to)) {
      if ($this->signedBy === NULL) {
        return new Response(503);
      }
      $result = AbiEncoder::encode(['address'], [$this->signedBy]);
    }
    if ($this->down) {
      return new Response(503);
    }
    return $result === NULL ? parent::chainAnswer($request) : new Response(200, ['Content-Type' => 'application/json'], json_encode(['jsonrpc' => '2.0', 'id' => $call['id'], 'result' => $result]));
  }

  private function assertRefusedBothWays(string $reason, SafeTransactionInterface $payment, int $status = 409): void {
    $this->assertRefused($reason, fn () => $this->approval()->give([$this->group], $payment), $status);
    $this->assertRefused($reason, fn () => $this->approval()->take([$this->group], $payment, $this->signature()), $status);
  }

  private function assertRefused(string $reason, callable $asked, int $status = 409): void {
    $refused = $this->refusal($asked);
    $this->assertSame([$reason, $status], [$refused?->reason, $refused?->status]);
  }

  private function refusal(callable $asked): ?Refused {
    try {
      $asked();
    }
    catch (Refused $refused) {
      return $refused;
    }
    return NULL;
  }

  private function approval(): Approval {
    return Approval::create($this->container);
  }

  private function signature(): string {
    return '0x' . str_repeat('2', 128) . '1b';
  }

  private function kept(SafeTransactionInterface $payment): array {
    return $this->entityTypeManager->getStorage('safe_transaction')->loadUnchanged($payment->id())->getSignatures();
  }

  private function pay(array $values = []): SafeTransactionInterface {
    $payment = $this->entityTypeManager->getStorage('safe_transaction')->create($values + [
      'safe_account' => $this->safe->id(),
      'to_address' => self::SHOP,
      'value' => '250000000000000001',
      'data' => '0x',
      'operation' => 0,
      'nonce' => 3,
      'status' => 'pending',
      'created_by' => $this->ana->id(),
    ]);
    $payment->save();
    return $payment;
  }

  private function approvedBy(SafeTransactionInterface $payment, string $who): SafeTransactionInterface {
    $payment->setSignatures([['signer' => $who, 'signature' => '0x' . str_repeat('1', 128) . '1b', 'signed_at' => $this->now]])->save();
    return $payment;
  }

}
