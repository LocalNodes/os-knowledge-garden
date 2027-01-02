<?php

declare(strict_types=1);

namespace Drupal\Tests\localnodes_web3\Functional;

use Drupal\Core\Database\Database;
use Drupal\safe_smart_accounts\Entity\SafeTransactionInterface;
use Drupal\Tests\BrowserTestBase;

/**
 * Two saves of one payment wait for each other.
 *
 * A second database connection stands in for the other request. This needs a
 * database that locks rows, so it isn't a kernel test: those run on SQLite.
 *
 * @group localnodes_web3
 * @group localnodes_platform
 */
final class PaymentSavesLockTest extends BrowserTestBase {

  private const ANA = '0x9f082e184259d2f7089df5ced36679bb88bfe123';

  private const BEN = '0x15d34aaf54267db7d7c367839aaf71a00a2c6a65';

  private const SENT = '0xabababababababababababababababababababababababababababababababab';

  protected static $modules = ['safe_smart_accounts'];

  protected $defaultTheme = 'stark';

  protected $strictConfigSchema = FALSE;

  public function testAnApprovalWaitsForTheOtherSave(): void {
    $entities = $this->container->get('entity_type.manager');
    $owner = $this->drupalCreateUser();
    $fund = $entities->getStorage('safe_account')->create(['user_id' => $owner->id(), 'network' => 'sepolia', 'threshold' => 2, 'status' => 'active']);
    $fund->save();
    $entities->getStorage('safe_configuration')->create(['id' => 'safe_' . $fund->id(), 'label' => 'Fund', 'safe_account_id' => (int) $fund->id(), 'signers' => [self::ANA, self::BEN], 'threshold' => 2, 'salt_nonce' => 0])->save();
    $storage = $entities->getStorage('safe_transaction');
    $payment = $storage->create(['safe_account' => $fund->id(), 'to_address' => self::ANA, 'value' => '5', 'data' => '0x', 'operation' => 0, 'nonce' => 3, 'status' => 'pending', 'created_by' => $owner->id()]);
    $payment->save();
    $approving = $storage->loadUnchanged($payment->id());
    $sending = clone $storage->loadUnchanged($payment->id());

    // The other request saved an approval and a send, and isn't done yet.
    Database::addConnectionInfo('other_request', 'default', Database::getConnectionInfo()['default']);
    $other = Database::getConnection('default', 'other_request');
    $unfinished = $other->startTransaction();
    $approval = ['signer' => self::BEN, 'signature' => '0x' . str_repeat('1', 128) . '1b', 'signed_at' => 1];
    $other->update('safe_transaction')->fields(['signatures' => json_encode([$approval]), 'blockchain_tx_hash' => self::SENT])->condition('id', $payment->id())->execute();

    \Drupal::database()->query('SET SESSION innodb_lock_wait_timeout = 1');
    $service = $this->container->get('safe_smart_accounts.transaction_service');
    $signature = '0x' . str_repeat('2', 128) . '1b';
    $this->assertFalse($service->addSignature($approving, $signature, self::ANA), 'It waits, here for a second at most.');
    try {
      $sending->setStatus('failed')->save();
      $this->fail('Saved while the other request was saving.');
    }
    catch (\Exception $waited) {
      $this->assertStringContainsString('Lock wait timeout', $waited->getMessage());
    }

    unset($unfinished);
    $this->assertSame([self::BEN], $this->approvers($payment));
    $this->assertTrue($service->addSignature($approving, $signature, self::ANA));
    $this->assertSame([self::BEN, self::ANA], $this->approvers($payment));
    $this->assertSame(self::SENT, $storage->loadUnchanged($payment->id())->get('blockchain_tx_hash')->value);
  }

  /**
   * From the database: the other connection leaves the entity cache as it is.
   */
  private function approvers(SafeTransactionInterface $payment): array {
    $stored = \Drupal::database()->query('SELECT signatures FROM {safe_transaction} WHERE id = :id', [':id' => $payment->id()])->fetchField();
    return array_column(json_decode($stored ?: '[]', TRUE), 'signer');
  }

}
