<?php

declare(strict_types=1);

namespace Drupal\Tests\localnodes_web3\Kernel;

use Drupal\gas_sponsor\GasSponsorInterface;
use Drupal\gas_sponsor\StatusMemory;
use Drupal\gas_sponsor\Value\SponsorStatus;
use Drupal\Tests\safe_smart_accounts\Kernel\SafeKernelTestBase;
use GuzzleHttp\Client;
use GuzzleHttp\HandlerStack;

/**
 * A fund the fee service created reads as covered from the stored status.
 *
 * The payment page reads gas_sponsor's stored status, never the fee service
 * itself. A cron refresh stores the body as the fee service sent it, so the
 * list of funds the fee service created for this site is kept with it. A
 * created fund therefore reads as covered after the first refresh once its
 * creation is confirmed: one cron interval of lag, accepted (D-26).
 *
 * The payment page still reads only the registered groups, so a created fund
 * is not among them here; that switch belongs to the payment page's own work.
 *
 * localnodes_web3 can't be enabled in a kernel test (see
 * SponsoredExecutionDefaultTest), so its .module file is loaded and the cron
 * hook is called directly, with the sponsor service replaced by a stub.
 *
 * @group localnodes_web3
 */
final class CreatedFundStatusOnCronTest extends SafeKernelTestBase {

  private const CHAIN_ID = 11155111;
  private const FUND = '0x5aFE5aFe5aFE5afe5AFe5aFE5AfE5AFe5afe5Afe';

  /**
   * {@inheritdoc}
   */
  protected function setUp(): void {
    parent::setUp();
    $this->enableModules(['gas_sponsor']);
    $this->container->set('http_client', new Client(['handler' => HandlerStack::create($this->rpcMock)]));
    require_once dirname(__DIR__, 3) . '/localnodes_web3.module';
  }

  /**
   * A cron refresh keeps the created funds in the stored read.
   */
  public function testCronRefreshKeepsCreatedFunds(): void {
    $funds = [['chainId' => self::CHAIN_ID, 'safe' => self::FUND]];
    $this->sponsorAnswers($this->sponsorStatus($funds));

    localnodes_web3_cron();

    $stored = $this->container->get('state')->get(StatusMemory::KEY);
    $this->assertIsArray($stored);
    $this->assertSame($funds, $stored['status']['createdFunds']);
    $status = SponsorStatus::fromRelayer($stored['status']);
    $this->assertTrue($status->coversSafe(self::CHAIN_ID, strtolower(self::FUND)));
    $this->assertSame([], $status->groups(), 'The payment page reads groups() until it switches to coversSafe().');
    $last = $this->container->get('gas_sponsor.status_memory')->lastKnown()['status'];
    $this->assertInstanceOf(SponsorStatus::class, $last);
    $this->assertTrue($last->coversSafe(self::CHAIN_ID, self::FUND));
  }

  /**
   * A status from an older fee service covers no created fund.
   */
  public function testOldRelayerStatusCoversNoCreatedFund(): void {
    $this->sponsorAnswers($this->sponsorStatus(NULL));

    localnodes_web3_cron();

    $stored = $this->container->get('state')->get(StatusMemory::KEY);
    $this->assertIsArray($stored);
    $this->assertArrayNotHasKey('createdFunds', $stored['status']);
    $this->assertFalse(SponsorStatus::fromRelayer($stored['status'])->coversSafe(self::CHAIN_ID, self::FUND));
  }

  /**
   * Replaces the sponsor service with one answering this status.
   */
  private function sponsorAnswers(SponsorStatus $status): void {
    $sponsor = $this->createMock(GasSponsorInterface::class);
    $sponsor->method('status')->willReturn($status);
    $this->container->set('gas_sponsor.sponsor', $sponsor);
  }

  /**
   * A fee service status with no groups and these created funds.
   *
   * @param list<array{chainId: int, safe: string}>|null $created_funds
   *   The created funds, or NULL to leave the key out, as an older service.
   */
  private function sponsorStatus(?array $created_funds): SponsorStatus {
    $body = [
      'configured' => TRUE,
      'address' => '0xa0Ee7A142d267C1f36714E4a8F75612F20a79720',
      'chains' => [(string) self::CHAIN_ID => ['balanceWei' => '42000000000000000', 'pending' => 0, 'covered' => TRUE]],
      'cap' => [
        'dayWei' => '50000000000000000',
        'monthWei' => '500000000000000000',
        'spentDayWei' => '0',
        'spentMonthWei' => '0',
        'dayResetsAt' => '2026-11-09T21:30:00.000Z',
        'monthResetsAt' => '2026-12-01T00:00:00.000Z',
        'monthStartsAt' => '2026-11-01T00:00:00.000Z',
      ],
      'groups' => [],
    ];
    if ($created_funds !== NULL) {
      $body['createdFunds'] = $created_funds;
    }
    return SponsorStatus::fromRelayer($body);
  }

}
