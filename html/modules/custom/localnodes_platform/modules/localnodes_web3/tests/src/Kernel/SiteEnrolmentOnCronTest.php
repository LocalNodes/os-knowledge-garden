<?php

declare(strict_types=1);

namespace Drupal\Tests\localnodes_web3\Kernel;

use Drupal\gas_sponsor\StatusMemory;
use Drupal\gas_sponsor_fixture\FixtureSiteEnrolment;
use Drupal\localnodes_web3\Sponsor\SiteEnrolment;
use Drupal\Tests\gas_sponsor\Kernel\FrozenClock;
use Drupal\Tests\safe_smart_accounts\Kernel\SafeKernelTestBase;

/**
 * Cron enrols the site until its fee service answers, then stops asking.
 *
 * The first try (the drush step on start-up) can fail softly: the fee
 * service may still be starting, or an older one. localnodes_web3's cron then
 * tries again, no sooner than ten minutes after the last soft failure, and
 * stops once the site is enrolled or the fee service is set up for another
 * site (SiteEnrolment).
 *
 * localnodes_web3 can't be enabled in a kernel test (see
 * SponsoredExecutionDefaultTest), so its .module file is loaded and the cron
 * hook is called directly. gas_sponsor's fixture answers enrolment from
 * canned scenarios and records every call.
 *
 * @group localnodes_web3
 */
final class SiteEnrolmentOnCronTest extends SafeKernelTestBase {

  /**
   * The site's id as the config holds it, upper case on purpose.
   */
  private const SITE_CONFIGURED = '5B0E7C1E-2F43-4A8E-9D55-0C6F6A0E9B11';

  /**
   * The id the fee service must be sent: lower case.
   */
  private const SITE_SENT = '5b0e7c1e-2f43-4a8e-9d55-0c6f6a0e9b11';

  /**
   * A settable clock, swapped in for datetime.time.
   */
  private FrozenClock $clock;

  /**
   * {@inheritdoc}
   */
  protected function setUp(): void {
    parent::setUp();
    $this->enableModules(['gas_sponsor', 'gas_sponsor_fixture']);
    $this->installConfig(['system']);
    $this->config('system.site')->set('uuid', self::SITE_CONFIGURED)->save();
    $this->clock = new FrozenClock(1_800_000_000);
    $this->container->set('datetime.time', $this->clock);
    require_once dirname(__DIR__, 3) . '/localnodes_web3.module';
  }

  /**
   * An unreachable fee service is asked again every ten minutes, no sooner.
   */
  public function testUnreachableIsAskedAgainEveryTenMinutes(): void {
    $this->scenario(FixtureSiteEnrolment::SCENARIO_SITE_UNREACHABLE);

    localnodes_web3_cron();
    $this->assertCount(1, $this->calls(), 'The first cron run asks once.');

    localnodes_web3_cron();
    $this->assertCount(1, $this->calls(), 'A second run at once asks nothing.');

    $this->clock->now += 599;
    localnodes_web3_cron();
    $this->assertCount(1, $this->calls(), 'A second short of ten minutes asks nothing.');

    $this->clock->now += 1;
    localnodes_web3_cron();
    $this->assertCount(2, $this->calls(), 'Ten minutes after the failure it asks once more.');

    localnodes_web3_cron();
    $this->assertCount(2, $this->calls());
  }

  /**
   * Once the fee service answers, cron enrols and never asks again.
   */
  public function testEnrolsOnceThenStops(): void {
    $this->scenario(FixtureSiteEnrolment::SCENARIO_SITE_UNREACHABLE);
    localnodes_web3_cron();
    $this->assertCount(1, $this->calls());

    // The fee service comes up; the next try after ten minutes enrols.
    $this->scenario(FixtureSiteEnrolment::SCENARIO_SITE_BOUND);
    $this->clock->now += 600;
    localnodes_web3_cron();
    $this->assertCount(2, $this->calls());
    $this->assertSame(
      ['code' => SiteEnrolment::BOUND, 'at' => $this->clock->now],
      $this->container->get('state')->get(SiteEnrolment::STATE_KEY),
    );

    foreach ([0, 600, 100_000] as $later) {
      $this->clock->now += $later;
      localnodes_web3_cron();
    }
    $this->assertCount(2, $this->calls(), 'Enrolled: no later run asks.');
  }

  /**
   * The call carries this site's own id, in lower case.
   */
  public function testTheCallCarriesTheLowerCasedSiteId(): void {
    $this->scenario(FixtureSiteEnrolment::SCENARIO_SITE_BOUND);
    localnodes_web3_cron();
    $this->assertSame([['method' => 'enrolSite', 'uuid' => self::SITE_SENT]], $this->calls());
  }

  /**
   * A fee service set up for another site is asked once, then left alone.
   */
  public function testOtherSiteIsAskedOnceThenStops(): void {
    $this->scenario(FixtureSiteEnrolment::SCENARIO_SITE_OTHER);
    localnodes_web3_cron();
    foreach ([0, 600, 100_000] as $later) {
      $this->clock->now += $later;
      localnodes_web3_cron();
    }
    $this->assertCount(1, $this->calls());
    $this->assertSame(SiteEnrolment::OTHER_SITE, $this->container->get('state')->get(SiteEnrolment::STATE_KEY)['code']);
  }

  /**
   * The fee status refresh still runs on the same cron call.
   */
  public function testFeeStatusRefreshStillRuns(): void {
    $this->scenario(FixtureSiteEnrolment::SCENARIO_SITE_BOUND);
    $this->assertNull($this->container->get('state')->get(StatusMemory::KEY));
    localnodes_web3_cron();
    $this->assertNotNull($this->container->get('state')->get(StatusMemory::KEY), 'The status read was stored.');
    $this->assertCount(1, $this->calls(), 'And the site was enrolled.');
  }

  /**
   * An older gas_sponsor without the enrolment service: cron doesn't fail.
   */
  public function testCronWithoutTheServiceDoesNotFail(): void {
    $this->disableModules(['gas_sponsor_fixture', 'gas_sponsor']);
    localnodes_web3_cron();
    $this->assertSame(
      SiteEnrolment::NOT_AVAILABLE,
      $this->container->get('state')->get(SiteEnrolment::STATE_KEY)['code'],
    );
  }

  /**
   * Sets the fixture's enrolment scenario.
   */
  private function scenario(string $scenario): void {
    $this->container->get('state')->set(FixtureSiteEnrolment::SCENARIO_KEY, $scenario);
  }

  /**
   * The enrolment calls the fixture has recorded.
   *
   * @return array<int, array{method: string, uuid: string|null}>
   *   Oldest first.
   */
  private function calls(): array {
    return FixtureSiteEnrolment::calls($this->container->get('state'));
  }

}
