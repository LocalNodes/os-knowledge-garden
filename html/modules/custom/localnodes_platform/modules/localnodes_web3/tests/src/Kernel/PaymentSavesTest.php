<?php

declare(strict_types=1);

namespace Drupal\Tests\localnodes_web3\Kernel;

use Drupal\Core\Database\Database;
use Drupal\safe_smart_accounts\Entity\SafeTransactionInterface;
use Drupal\safe_smart_accounts\Service\SafeTransactionService;
use Drupal\Tests\safe_governance_group\Kernel\GovernanceGroupKernelTestBase;

/**
 * Two things that happen to a payment at once are both kept.
 *
 * Every request loads the payment, asks the chain, then saves it. Here each
 * request is its own copy of the payment, loaded before the other one saved.
 *
 * @group localnodes_web3
 * @group localnodes_platform
 */
final class PaymentSavesTest extends GovernanceGroupKernelTestBase {

  private const ANA = '0x9f082e184259d2f7089df5ced36679bb88bfe123';

  private const BEN = '0x15d34aaf54267db7d7c367839aaf71a00a2c6a65';

  private const CAM = '0x9965507d1a55bcc2695c58ba16fb37d819b0a4dc';

  private const SENT = '0xabababababababababababababababababababababababababababababababab';

  private const SENT_AGAIN = '0xcdcdcdcdcdcdcdcdcdcdcdcdcdcdcdcdcdcdcdcdcdcdcdcdcdcdcdcdcdcdcdcd';

  /**
   * A fund's stored approvers have no config schema (safe_smart_accounts).
   *
   * {@inheritdoc}
   */
  protected $strictConfigSchema = FALSE;

  protected function setUp(): void {
    parent::setUp();
    $this->createVotingGroup(['members' => []]);
    $this->entityTypeManager->getStorage('safe_configuration')->create([
      'id' => 'safe_' . $this->safe->id(),
      'label' => 'Fund',
      'safe_account_id' => (int) $this->safe->id(),
      'signers' => [self::ANA, self::BEN, self::CAM],
      'threshold' => 2,
      'salt_nonce' => 0,
    ])->save();
  }

  public function testApprovalsAtOnceAreAllKept(): void {
    $payment = $this->pay('draft', 0);
    $copies = array_map(fn (): SafeTransactionInterface => $this->copy($payment), [self::ANA => 0, self::BEN => 1]);
    foreach ($copies as $who => $copy) {
      $this->assertTrue($this->service()->addSignature($copy, $this->signature(), $who));
    }
    $this->assertSame([self::ANA, self::BEN], $this->approvers($payment));
    $this->assertSame([self::ANA, self::BEN], array_column($copies[self::BEN]->getSignatures(), 'signer'), 'The caller sees all of them.');
    $this->assertSame('pending', $this->copy($payment)->getStatus(), 'Together they are enough.');
    $this->assertTrue($this->service()->addSignature($copies[self::ANA], $this->signature(), self::ANA));
    $this->assertCount(2, $this->approvers($payment), 'Approving twice counts once.');
  }

  /**
   * A send is reported between an approval's reload and its save.
   */
  public function testAnApprovalNeverUndoesASend(): void {
    foreach (['pending', 'executed', 'failed'] as $status) {
      $payment = $this->approved();
      $approving = $this->copy($payment);
      $approving->setSignatures([...$approving->getSignatures(), $this->approvalOf(self::CAM)]);

      $sending = $this->copy($payment);
      $status === 'executed' ? $sending->markExecuted(self::SENT) : $sending->setStatus($status)->set('blockchain_tx_hash', self::SENT);
      $sending->save();
      $approving->save();

      $this->assertSame([$status, self::SENT], $this->place($payment));
      $this->assertSame([self::ANA, self::BEN, self::CAM], $this->approvers($payment));
      $this->assertSame($status === 'executed', $this->copy($payment)->get('executed_at')->value !== NULL);
      $this->assertSame([$status, self::SENT], [$approving->getStatus(), $approving->get('blockchain_tx_hash')->value]);
    }
  }

  public function testASendNeverUndoesAnApproval(): void {
    $payment = $this->approved();
    $sending = $this->copy($payment);
    $this->assertTrue($this->service()->addSignature($this->copy($payment), $this->signature(), self::CAM));
    $sending->markExecuted(self::SENT)->save();
    $this->assertSame(['executed', self::SENT], $this->place($payment));
    $this->assertSame([self::ANA, self::BEN, self::CAM], $this->approvers($payment));
  }

  public function testAConfirmedPaymentStaysConfirmed(): void {
    $payment = $this->approved();
    // Another send, a cancel, and a slower look at the same send.
    $resent = $this->copy($payment)->set('blockchain_tx_hash', self::SENT_AGAIN);
    $cancelled = $this->copy($payment)->setStatus('cancelled');
    $this->copy($payment)->set('blockchain_tx_hash', self::SENT)->save();
    $looked = $this->copy($payment)->setStatus('failed');
    $this->copy($payment)->markExecuted(self::SENT)->save();
    foreach ([$resent, $cancelled, $looked] as $late) {
      $late->save();
      $this->assertSame(['executed', self::SENT], $this->place($payment));
    }

    // And it is believed over whatever was stored meanwhile.
    $payment = $this->approved();
    $confirmed = $this->copy($payment)->markExecuted(self::SENT);
    $this->copy($payment)->set('blockchain_tx_hash', self::SENT_AGAIN)->setStatus('failed')->save();
    $confirmed->save();
    $this->assertSame(['executed', self::SENT], $this->place($payment));
  }

  public function testASentPaymentIsNotCancelledAndTheLastReportHolds(): void {
    $payment = $this->approved();
    $cancelled = $this->copy($payment)->setStatus('cancelled');
    $resent = $this->copy($payment)->set('blockchain_tx_hash', self::SENT_AGAIN);
    $this->copy($payment)->set('blockchain_tx_hash', self::SENT)->save();
    $cancelled->save();
    $this->assertSame(['pending', self::SENT], $this->place($payment));
    $resent->save();
    $this->assertSame(['pending', self::SENT_AGAIN], $this->place($payment));
  }

  public function testAChangedOrFinishedPaymentTakesNoApproval(): void {
    foreach ([['status' => 'cancelled'], ['status' => 'executed'], ['value' => '7'], ['nonce' => '9']] as $change) {
      $payment = $this->pay();
      $early = $this->copy($payment);
      $this->copy($payment)->set(key($change), current($change))->save();
      $this->assertFalse($this->service()->addSignature($early, $this->signature(), self::ANA), key($change));
      $this->assertSame([], $this->approvers($payment));
    }
    $payment = $this->pay();
    $early = $this->copy($payment);
    $payment->delete();
    $this->assertFalse($this->service()->addSignature($early, $this->signature(), self::ANA));
  }

  /**
   * One object saved again and again, as most code does, just saves.
   */
  public function testSavingTheSameObjectAgain(): void {
    $payment = $this->pay();
    $payment->setSignatures([$this->approvalOf(self::ANA)])->save();
    $payment->set('blockchain_tx_hash', self::SENT)->save();
    $payment->set('blockchain_tx_hash', NULL)->setSignatures([])->save();
    $this->assertSame(['pending', NULL], $this->place($payment));
    $this->assertSame([], $this->approvers($payment));
  }

  public function testTheRowIsLockedBeforeItIsRead(): void {
    $payment = $this->pay();
    $early = $this->copy($payment);
    Database::startLog('payment');
    $this->service()->addSignature($early, $this->signature(), self::ANA);
    $queries = array_column(Database::getLog('payment'), 'query');
    $touching = array_values(preg_grep('/\{?safe_transaction\}?["`]/', $queries));
    $this->assertStringContainsString('FOR UPDATE', $touching[0]);
  }

  private function service(): SafeTransactionService {
    return $this->container->get('safe_smart_accounts.transaction_service');
  }

  /**
   * The payment as another request would load it now.
   */
  private function copy(SafeTransactionInterface $payment): SafeTransactionInterface {
    return clone $this->entityTypeManager->getStorage('safe_transaction')->loadUnchanged($payment->id());
  }

  private function place(SafeTransactionInterface $payment): array {
    $now = $this->copy($payment);
    return [$now->getStatus(), $now->get('blockchain_tx_hash')->value];
  }

  private function approvers(SafeTransactionInterface $payment): array {
    return array_column($this->copy($payment)->getSignatures(), 'signer');
  }

  private function signature(): string {
    return '0x' . str_repeat('2', 128) . '1b';
  }

  private function approvalOf(string $who): array {
    return ['signer' => $who, 'signature' => $this->signature(), 'signed_at' => $this->now];
  }

  private function approved(): SafeTransactionInterface {
    $payment = $this->pay();
    $payment->setSignatures([$this->approvalOf(self::ANA), $this->approvalOf(self::BEN)])->save();
    return $payment;
  }

  private function pay(string $status = 'pending', int $nonce = 3): SafeTransactionInterface {
    $payment = $this->entityTypeManager->getStorage('safe_transaction')->create([
      'safe_account' => $this->safe->id(),
      'to_address' => self::CAM,
      'value' => '250000000000000000',
      'data' => '0x',
      'operation' => 0,
      'nonce' => $nonce,
      'status' => $status,
    ]);
    $payment->save();
    return $payment;
  }

}
