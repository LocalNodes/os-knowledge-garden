<?php

declare(strict_types=1);

namespace Drupal\Tests\localnodes_web3\Kernel;

use Drupal\Core\Entity\EntityStorageException;
use Drupal\safe_smart_accounts\Entity\SafeTransactionInterface;
use Drupal\safe_smart_accounts\Service\SafeTransactionService;
use Drupal\Tests\safe_governance_group\Kernel\GovernanceGroupKernelTestBase;

/**
 * Two things that happen to a payment at once are both kept.
 *
 * Every request loads the payment, asks the chain, then saves it. Here each
 * request is its own copy of the payment, loaded before the other one saved.
 * PaymentSavesLockTest has them really wait for each other.
 *
 * @group localnodes_web3
 * @group localnodes_platform
 */
final class PaymentSavesTest extends GovernanceGroupKernelTestBase {

  private const ANA = '0x9f082e184259d2f7089df5ced36679bb88bfe123';

  private const BEN = '0x15d34aaf54267db7d7c367839aaf71a00a2c6a65';

  private const CAM = '0x9965507d1a55bcc2695c58ba16fb37d819b0a4dc';

  private const SENT = '0xabababababababababababababababababababababababababababababababab';

  /**
   * A fund's stored approvers have no config schema (safe_smart_accounts).
   *
   * {@inheritdoc}
   */
  protected $strictConfigSchema = FALSE;

  protected function setUp(): void {
    parent::setUp();
    $this->createVotingGroup(['members' => []]);
    $this->safe->set('threshold', 2)->save();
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
    [$anas, $bens] = [$this->copy($payment), $this->copy($payment)];
    $this->assertTrue($this->service()->addSignature($anas, $this->signature(), self::ANA));
    $this->assertSame('draft', $this->copy($payment)->getStatus(), 'One is not enough.');
    $this->assertTrue($this->service()->addSignature($bens, $this->signature(), self::BEN));
    $this->assertSame('pending', $this->copy($payment)->getStatus(), 'Together they are.');
    $this->assertSame([self::ANA, self::BEN], $this->approvers($payment));
    $this->assertSame([[self::ANA, self::BEN], 'pending'], [array_column($bens->getSignatures(), 'signer'), $bens->getStatus()], 'The caller sees both.');

    $this->assertTrue($this->service()->addSignature($anas, $this->signature(), self::ANA));
    $this->assertSame([self::ANA, self::BEN], $this->approvers($payment), 'Approving twice counts once.');
  }

  /**
   * A send is reported while an approval is checked on the chain.
   */
  public function testAnApprovalNeverUndoesASend(): void {
    foreach (['pending', 'failed'] as $status) {
      $payment = $this->approved();
      $approving = $this->copy($payment);
      $this->copy($payment)->setStatus($status)->set('blockchain_tx_hash', self::SENT)->save();
      $this->assertTrue($this->service()->addSignature($approving, $this->signature(), self::CAM));
      $this->assertSame([$status, self::SENT], $this->place($payment));
      $this->assertSame([self::ANA, self::BEN, self::CAM], $this->approvers($payment));
      $this->assertSame(self::SENT, $approving->get('blockchain_tx_hash')->value, 'The caller sees the send.');
    }
  }

  public function testASendNeverUndoesAnApproval(): void {
    $payment = $this->approved();
    $sending = $this->copy($payment);
    $this->assertTrue($this->service()->addSignature($this->copy($payment), $this->signature(), self::CAM));
    $sending->markExecuted(self::SENT)->save();
    $this->assertSame(['executed', self::SENT], $this->place($payment));
    $this->assertSame([self::ANA, self::BEN, self::CAM], $this->approvers($payment));
    $this->assertSame([self::ANA, self::BEN, self::CAM], array_column($sending->getSignatures(), 'signer'));
  }

  public function testAChangedOrFinishedPaymentTakesNoApproval(): void {
    $other = $this->entityTypeManager->getStorage('safe_account')->create(['user_id' => $this->safe->getUser()?->id(), 'network' => $this->safe->getNetwork(), 'threshold' => 1, 'status' => 'pending']);
    $other->save();
    $changes = [['status' => 'cancelled'], ['status' => 'executed'], ['value' => '7'], ['to_address' => self::BEN], ['nonce' => '9'], ['safe_account' => $other->id()]];
    foreach ($changes as $change) {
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
   * An approval is for the payment as it was approved.
   */
  public function testAnApprovedPaymentIsNotChangedUnderItsApproval(): void {
    foreach ([['value' => '7'], ['signatures' => '[]']] as $change) {
      $payment = $this->approved();
      $editing = $this->copy($payment);
      $this->service()->addSignature($this->copy($payment), $this->signature(), self::CAM);
      try {
        $editing->set(key($change), current($change))->save();
        $this->fail('Saved over an approval.');
      }
      catch (EntityStorageException) {
      }
      $this->assertSame('250000000000000000', $this->copy($payment)->getValue());
      $this->assertSame([self::ANA, self::BEN, self::CAM], $this->approvers($payment));
    }
  }

  /**
   * One object saved again and again, as most code does, just saves.
   */
  public function testSavingTheSameObjectAgain(): void {
    $payment = $this->pay();
    $this->assertTrue($this->service()->addSignature($payment, $this->signature(), self::ANA));
    $payment->set('blockchain_tx_hash', self::SENT)->save();
    $this->assertSame([self::ANA], $this->approvers($payment));
    $payment->set('blockchain_tx_hash', NULL)->setSignatures([])->save();
    $this->assertSame(['pending', NULL], $this->place($payment));
    $this->assertSame([], $this->approvers($payment));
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
