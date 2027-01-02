<?php

declare(strict_types=1);

namespace Drupal\Tests\localnodes_app_payments\Kernel;

use Drupal\group\PermissionScopeInterface;
use Drupal\localnodes_app\InvalidInput;
use Drupal\localnodes_app_payments\Payments;
use Drupal\safe_smart_accounts\Entity\SafeTransactionInterface;
use Drupal\safe_smart_accounts\Value\Address;
use Drupal\safe_smart_accounts_fund_voting_test\TestFundVoting;
use Drupal\Tests\safe_governance_group\Kernel\GovernanceGroupKernelTestBase;
use Drupal\user\UserInterface;

/**
 * What the apps are told about a fund's payments, and what they are not.
 *
 * @group localnodes_app
 * @group localnodes_platform
 */
final class PaymentsTest extends GovernanceGroupKernelTestBase {

  private const ANA = '0x9f082e184259d2f7089df5ced36679bb88bfe123';

  private const BEN = '0x00000000000000000000000000000000beef0002';

  private const AWAY = '0x00000000000000000000000000000000beef0009';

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

  /**
   * Organizer and approver.
   */
  private UserInterface $ana;

  /**
   * Approver only.
   */
  private UserInterface $ben;

  private UserInterface $member;

  private UserInterface $outsider;

  protected function setUp(): void {
    parent::setUp();
    // The module itself needs all of Open Social; its classes need only this.
    $module = dirname(__DIR__, 3);
    $loader = $this->container->get('class_loader');
    $loader->addPsr4('Drupal\\localnodes_app_payments\\', $module . '/src');
    $loader->addPsr4('Drupal\\localnodes_app\\', dirname($module, 2) . '/src');

    $this->ana = $this->createSiteUser('Ana', self::ANA);
    $this->ben = $this->createSiteUser('Ben', self::BEN);
    $this->member = $this->createSiteUser('Mia');
    $this->outsider = $this->createSiteUser('Olu');
    $this->createVotingGroup(['members' => [[$this->ana, TRUE], [$this->ben, FALSE], [$this->member, FALSE]]]);
    // As on a community's public groups: anyone signed in may look.
    $this->createGroupRole([
      'id' => self::GROUP_TYPE . '-outsider',
      'group_type' => self::GROUP_TYPE,
      'scope' => PermissionScopeInterface::OUTSIDER_ID,
      'global_role' => 'authenticated',
      'permissions' => ['view group', 'view group_treasury'],
    ]);
    $this->entityTypeManager->getStorage('safe_configuration')->create([
      'id' => 'safe_' . $this->safe->id(),
      'label' => 'Fund',
      'safe_account_id' => (int) $this->safe->id(),
      'signers' => [self::ANA, self::BEN],
      'threshold' => 2,
      'salt_nonce' => 0,
    ])->save();
    $this->setCurrentUser($this->ana);
    $this->setSnapshot(['owners' => [self::ANA, self::BEN], 'threshold' => 2, 'nonce' => '3']);
  }

  public function testThePersonsStepFollowsTheApprovals(): void {
    $payment = $this->pay(3);
    $steps = fn (): array => array_map(fn (UserInterface $who): ?string => $this->shown($payment, $who)['yourStep'], [$this->ana, $this->ben, $this->member, $this->outsider]);
    $this->assertSame(['approve', 'approve', NULL, NULL], $steps());

    $this->approve($payment, self::BEN);
    $this->assertSame(['approve', NULL, NULL, NULL], $steps());
    $shown = $this->shown($payment, $this->ben);
    $this->assertSame(['needs-approvals', 1, 2, TRUE], [$shown['state'], $shown['approvals'], $shown['needed'], $shown['youApproved']]);
    $this->assertFalse($this->shown($payment, $this->ana)['youApproved']);
    $this->assertSame([
      ['name' => 'Ana', 'you' => FALSE, 'approved' => FALSE, 'approvedAt' => NULL],
      ['name' => 'Ben', 'you' => TRUE, 'approved' => TRUE, 'approvedAt' => date('c', $this->now)],
    ], $shown['approvers']);

    // Only organizers send, and only the next one in line.
    $this->approve($payment, self::ANA);
    $this->assertSame(['send', NULL, NULL, NULL], $steps());
    $later = $this->approve($this->approve($this->pay(4), self::ANA), self::BEN);
    $this->assertSame(['waiting', NULL], [$this->shown($later, $this->ana)['state'], $this->shown($later, $this->ana)['yourStep']]);
  }

  public function testAPaymentNamesPeopleToMembersOnly(): void {
    $payment = $this->pay(3, ['to_address' => self::BEN, 'value' => '250000000000000000', 'description' => 'Seeds for spring']);
    $shown = $this->shown($payment, $this->member);
    $this->assertSame(
      ['payment', 'Seeds for spring', '0.25 ETH', 'Ben', TRUE, '', ['id' => $this->ana->uuid(), 'name' => 'Ana'], NULL],
      [$shown['kind'], $shown['title'], $shown['amount'], $shown['to'], $shown['practice'], $shown['description'], $shown['author'], $shown['note']],
    );
    $this->assertStringEndsWith('/group/' . $this->group->id() . '/treasury/transaction/' . $payment->id(), $shown['page']);

    $seen = $this->shown($payment, $this->outsider);
    $this->assertSame(['0.25 ETH', NULL, NULL, '', NULL, NULL], [$seen['amount'], $seen['title'], $seen['to'], $seen['description'], $seen['author'], $seen['approvers']]);
    $this->assertStringNotContainsString('Seeds', json_encode($seen));
    $this->assertStringNotContainsString('Ben', json_encode($seen));

    $this->assertSame([self::BEN, NULL], [strtolower($shown['account']), $seen['account']]);
    $this->assertSame(['250000000000000000', ['name' => 'ETH', 'decimals' => 18]], [$shown['value'], $shown['coin']]);
    $this->assertSame(['fund' => Address::checksum($this->safe->getSafeAddress()), 'chainId' => 11155111, 'nonce' => '3'], $shown['transaction']);
    $this->assertSame([NULL, NULL, NULL], [$seen['value'], $seen['coin'], $seen['transaction']]);
    $tiny = $this->shown($this->pay(5, ['value' => '1250500000000000000001']), $this->member);
    $this->assertSame(['1,250.5 ETH', '1250500000000000000001'], [$tiny['amount'], $tiny['value']], 'The words are rounded, the value is not.');

    $away = $this->shown($this->pay(4, ['to_address' => self::AWAY]), $this->member);
    $this->assertSame([NULL, self::AWAY], [$away['to'], strtolower($away['account'])]);
  }

  public function testACallThatIsNotAPaymentIsNotCalledOne(): void {
    // changeThreshold(1) on the fund itself, and the same call elsewhere.
    $data = '0x694e80c3' . str_pad('1', 64, '0', STR_PAD_LEFT);
    foreach (['change' => $this->safe->getSafeAddress(), 'other' => self::AWAY] as $kind => $to) {
      $shown = $this->shown($this->pay(3, ['to_address' => $to, 'value' => '0', 'data' => $data, 'description' => 'Lunch']), $this->member);
      $this->assertSame([$kind, NULL, NULL, NULL], [$shown['kind'], $shown['amount'], $shown['to'], $shown['account']]);
      $this->assertSame([NULL, NULL], [$shown['value'], $shown['transaction']]);
      $this->assertStringNotContainsString('Lunch', $shown['title']);
      $this->assertSame('Lunch', $shown['description']);
    }
  }

  public function testOnlyACertainFailureIsCalledFailed(): void {
    foreach (['executed' => 'sent', 'cancelled' => 'cancelled', 'failed' => 'unconfirmed'] as $status => $state) {
      $shown = $this->shown($this->pay(1, ['status' => $status]), $this->ana);
      $this->assertSame([$state, NULL], [$shown['state'], $shown['yourStep']], $status);
    }
    $sent = $this->pay(3, ['blockchain_tx_hash' => '0x' . str_repeat('ab', 32)]);
    $this->assertSame(['sending', NULL], [$this->shown($sent, $this->ana)['state'], $this->shown($sent, $this->ana)['yourStep']]);
  }

  public function testTheListIsInTheOrderPaymentsGoOut(): void {
    $this->pay(1, ['status' => 'executed', 'executed_at' => $this->now - 900, 'description' => 'Old']);
    $this->pay(2, ['status' => 'executed', 'executed_at' => $this->now - 60, 'description' => 'Newer']);
    $this->pay(4, ['description' => 'Second']);
    $this->pay(3, ['description' => 'First']);
    $list = $this->payments()->ofGroup($this->group, $this->member, NULL);
    $this->assertSame(['First', 'Second', 'Newer', 'Old'], array_column($list['items'], 'title'));
    $this->assertNull($list['next']);

    for ($i = 5; $i < 22; $i++) {
      $this->pay($i);
    }
    $first = $this->payments()->ofGroup($this->group, $this->member, NULL);
    $rest = $this->payments()->ofGroup($this->group, $this->member, $first['next']);
    $this->assertSame([20, 1, NULL], [count($first['items']), count($rest['items']), $rest['next']]);
    $this->expectException(InvalidInput::class);
    $this->payments()->ofGroup($this->group, $this->member, '-1');
  }

  public function testTheFirstScreenGetsOnlyWhatWaitsForThePerson(): void {
    $mine = $this->approve($this->pay(3), self::BEN);
    $this->approve($this->pay(4), self::ANA);
    $waiting = fn (UserInterface $who): array => array_column($this->payments()->waitingFor([$this->group], $who), 'id');
    $this->assertSame([$mine->uuid()], $waiting($this->ana));
    $this->assertCount(1, $waiting($this->ben));
    $this->assertSame([[], []], [$waiting($this->member), $waiting($this->outsider)]);
  }

  public function testAGroupThatVotesOnPaymentsOffersNoStep(): void {
    $payment = $this->pay(3);
    $this->container->get('state')->set(TestFundVoting::FUNDS, [$this->safe->id()]);
    $shown = $this->shown($payment, $this->ana);
    $this->assertNull($shown['yourStep']);
    $this->assertStringContainsString('vote', $shown['note']);
    $this->assertStringNotContainsString('<', $shown['note']);
    $this->assertNull($this->shown($payment, $this->outsider)['note']);
    $this->assertSame([], $this->payments()->waitingFor([$this->group], $this->ana));
  }

  public function testOnlySomeoneWhoMaySeeTheFundSeesItsPayments(): void {
    $payment = $this->pay(3);
    [$groups, $found] = $this->payments()->find($payment->uuid(), $this->ana);
    $this->assertSame([1, $payment->id()], [count($groups), $found->id()]);
    $this->assertNull($this->payments()->find('00000000-0000-4000-8000-000000000000', $this->ana));

    // Another group's fund doesn't open it.
    $other = $this->entityTypeManager->getStorage('group')->create(['type' => self::GROUP_TYPE, 'label' => 'Second', 'uid' => $this->ana->id()]);
    $other->save();
    $other->addMember($this->ana);
    $this->assertNull($this->payments()->payment($other, $payment, $this->ana));
    $this->assertNull($this->payments()->ofGroup($other, $this->ana, NULL));

    foreach ($this->entityTypeManager->getStorage('group_role')->loadMultiple() as $role) {
      $role->revokePermission('view group_treasury')->save();
    }
    $this->assertNull($this->payments()->payment($this->group, $payment, $this->ana));
    $this->assertNull($this->payments()->ofGroup($this->group, $this->ana, NULL));
    $this->assertSame([], $this->payments()->waitingFor([$this->group], $this->ana));
  }

  private function payments(): Payments {
    return new Payments(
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
    );
  }

  private function shown(SafeTransactionInterface $payment, UserInterface $who): array {
    return $this->payments()->payment($this->group, $payment, $who);
  }

  private function pay(int $nonce, array $values = []): SafeTransactionInterface {
    $payment = $this->entityTypeManager->getStorage('safe_transaction')->create($values + [
      'safe_account' => $this->safe->id(),
      'to_address' => self::BEN,
      'value' => '1000000000000000',
      'data' => '0x',
      'operation' => 0,
      'nonce' => $nonce,
      'status' => 'pending',
      'created_by' => $this->ana->id(),
    ]);
    $payment->save();
    return $payment;
  }

  private function approve(SafeTransactionInterface $payment, string $who): SafeTransactionInterface {
    $payment->setSignatures([...$payment->getSignatures(), ['signer' => $who, 'signature' => '0x' . str_repeat('1', 128) . '1b', 'signed_at' => $this->now]])->save();
    return $payment;
  }

}
