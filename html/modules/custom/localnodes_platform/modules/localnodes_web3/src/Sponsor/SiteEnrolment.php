<?php

declare(strict_types=1);

namespace Drupal\localnodes_web3\Sponsor;

use Drupal\Core\State\StateInterface;
use Drupal\gas_sponsor\Exception\SponsorConflictException;
use Drupal\gas_sponsor\Exception\SponsorNotConfiguredException;
use Drupal\gas_sponsor\Exception\SponsorRefusedException;
use Drupal\gas_sponsor\Exception\SponsorUnavailableException;
use Drupal\gas_sponsor\SiteEnrolmentInterface;
use Psr\Log\LoggerInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * The site tells its fee service which site it is, once, after install.
 *
 * The fee service pays network fees for one site, and it learns which site
 * from the site itself. The site's id exists only after install, so this runs
 * after it: the drush step runs it on every start with the group-funds
 * features on, and cron catches up when the first try could not finish.
 *
 * Every outcome is soft. A fee service that is older, switched off for
 * enrolment, not set up, out of reach or bound to another site is one plain
 * line in the log and the site goes on working: run() never throws. Nothing
 * from an exception message is kept, shown or logged (a message could hold
 * an address or a credential), so only the fixed SENTENCES ever leave here.
 *
 * Cron asks again no sooner than RETRY_AFTER seconds after a soft failure,
 * and stops once the answer is final: enrolled (BOUND, ALREADY_BOUND) or set
 * up for another site (OTHER_SITE, which only whoever runs the fee service
 * or a fresh deploy can change). The last answer is kept in State under
 * STATE_KEY as ['code' => <code>, 'at' => <unix seconds>].
 *
 * The site's id is the lower-cased id of this site, the one the group fund
 * code already sends. This class writes no configuration.
 */
final class SiteEnrolment {

  /**
   * The State key holding the last answer.
   */
  public const STATE_KEY = 'localnodes_web3.site_enrolment';

  /**
   * Seconds to wait before asking again after a soft failure.
   */
  public const RETRY_AFTER = 600;

  /**
   * This call made the site's enrolment.
   */
  public const BOUND = 'bound';

  /**
   * The site was enrolled already.
   */
  public const ALREADY_BOUND = 'already_bound';

  /**
   * The fee service is set up for another site.
   */
  public const OTHER_SITE = 'other_site';

  /**
   * The fee service is an older version without enrolment.
   */
  public const SERVICE_OLD = 'service_old';

  /**
   * The operator of the fee service has not switched enrolment on.
   */
  public const CREATION_OFF = 'creation_off';

  /**
   * This site has no fee service set up, or it refused the site's key.
   */
  public const NOT_SET_UP = 'not_set_up';

  /**
   * The fee service could not be reached or answered something unreadable.
   */
  public const UNREACHABLE = 'unreachable';

  /**
   * This site's gas_sponsor cannot enrol yet (an older one).
   */
  public const NOT_AVAILABLE = 'not_available';

  /**
   * A try was made a few minutes ago; nothing was asked this time.
   */
  public const WAITING = 'waiting';

  /**
   * What each code says, in plain words (the only text this class shows).
   *
   * Where funds cannot be set up yet, the sentence says what makes it
   * possible. None of them offers or mentions paying a fee from a member's
   * own account (owner ruling: members never pay a fee).
   */
  public const SENTENCES = [
    self::BOUND => 'This site is now enrolled with the fee service.',
    self::ALREADY_BOUND => 'This site was already enrolled with the fee service.',
    self::OTHER_SITE => 'The fee service is set up for another site. This site keeps working; funds cannot be created through that fee service until this site is deployed fresh or the fee service is set up for this site.',
    self::SERVICE_OLD => 'The fee service is an older version and cannot enrol sites yet. Cron will try again.',
    self::CREATION_OFF => 'Fund creation is switched off on the fee service. Whoever runs the fee service can switch it on; cron will try again.',
    self::NOT_SET_UP => 'The fee service is not set up for this site. Whoever looks after this site can set it up; cron will try again.',
    self::UNREACHABLE => 'The fee service could not be reached. Cron will try again.',
    self::NOT_AVAILABLE => 'Enrolment is not available on this site yet. An update of the site makes it possible.',
    self::WAITING => 'Enrolment was tried a few minutes ago; cron will try again.',
  ];

  /**
   * Codes after which nobody asks again.
   */
  private const FINAL = [self::BOUND, self::ALREADY_BOUND, self::OTHER_SITE];

  /**
   * Constructs a SiteEnrolment.
   *
   * @param \Closure(): (object|null) $enrolment
   *   Returns the enrolment backend, or NULL when the site has none. A
   *   closure, so the backend is only built when it is there.
   * @param \Drupal\Core\State\StateInterface $state
   *   Where the last answer is kept.
   * @param \Closure(): int $time
   *   Returns the time now, in unix seconds.
   * @param \Closure(): string $siteUuid
   *   Returns this site's id, lower case.
   * @param \Psr\Log\LoggerInterface $logger
   *   Where the one line of each try goes.
   */
  public function __construct(
    private readonly \Closure $enrolment,
    private readonly StateInterface $state,
    private readonly \Closure $time,
    private readonly \Closure $siteUuid,
    private readonly LoggerInterface $logger,
  ) {}

  /**
   * Builds it from the container, without failing when gas_sponsor is older.
   */
  public static function fromContainer(ContainerInterface $container): self {
    return new self(
      static fn (): ?object => $container->has('gas_sponsor.site_enrolment') ? $container->get('gas_sponsor.site_enrolment') : NULL,
      $container->get('state'),
      static fn (): int => (int) $container->get('datetime.time')->getCurrentTime(),
      static fn (): string => strtolower((string) $container->get('config.factory')->get('system.site')->get('uuid')),
      $container->get('logger.factory')->get('localnodes_web3'),
    );
  }

  /**
   * Enrols the site, unless an answer is stored that makes asking pointless.
   *
   * @param bool $force
   *   TRUE to ask whatever is stored (the drush step).
   *
   * @return string
   *   One of the codes. Never throws.
   */
  public function run(bool $force = FALSE): string {
    $now = $this->now();
    if (!$force) {
      $last = $this->last();
      if ($last !== NULL) {
        if (in_array($last['code'], self::FINAL, TRUE)) {
          return $last['code'];
        }
        // A stored time in the future (the clock went back) asks again.
        if ($now !== NULL && $now >= $last['at'] && $now - $last['at'] < self::RETRY_AFTER) {
          return self::WAITING;
        }
      }
    }
    $code = $this->ask();
    try {
      $this->state->set(self::STATE_KEY, ['code' => $code, 'at' => $now ?? 0]);
      $line = self::SENTENCES[$code];
      if ($code === self::BOUND || $code === self::ALREADY_BOUND) {
        $this->logger->info($line);
      }
      else {
        $this->logger->warning($line);
      }
    }
    catch (\Throwable) {
      // A State or log that fails must not fail the site either.
    }
    return $code;
  }

  /**
   * Asks the backend and turns every answer into a code.
   */
  private function ask(): string {
    try {
      $backend = ($this->enrolment)();
      if (!$backend instanceof SiteEnrolmentInterface) {
        return self::NOT_AVAILABLE;
      }
      return $backend->enrolSite(($this->siteUuid)())->created ? self::BOUND : self::ALREADY_BOUND;
    }
    catch (SponsorConflictException $e) {
      // Only the fee service's own "bound to another site" answer is final.
      // Any other 409 (a gateway, a reason added later) is tried again.
      return $e->getReason() === 'site_mismatch' ? self::OTHER_SITE : self::UNREACHABLE;
    }
    catch (SponsorRefusedException $e) {
      // An older fee service answers 404 with no reason or "not_found" (D-11).
      // Any other refusal (400, 403, 413, a 404 with a reason of its own) is
      // not that, so it is an answer that cron tries again.
      return match ($e->getReason()) {
        'creation_disabled' => self::CREATION_OFF,
        '', 'not_found' => self::SERVICE_OLD,
        default => self::UNREACHABLE,
      };
    }
    catch (SponsorNotConfiguredException) {
      return self::NOT_SET_UP;
    }
    catch (SponsorUnavailableException $e) {
      return $e->getReason() === 'unauthorized' ? self::NOT_SET_UP : self::UNREACHABLE;
    }
    catch (\Throwable) {
      // Anything else is treated as out of reach. The message isn't kept, so
      // nothing it might hold is stored, logged or shown.
      return self::UNREACHABLE;
    }
  }

  /**
   * The time now, or NULL when it cannot be read.
   */
  private function now(): ?int {
    try {
      return (int) ($this->time)();
    }
    catch (\Throwable) {
      return NULL;
    }
  }

  /**
   * The stored answer, or NULL when none is stored or it is not readable.
   *
   * @return array{code: string, at: int}|null
   *   The stored code and time.
   */
  private function last(): ?array {
    try {
      $value = $this->state->get(self::STATE_KEY);
    }
    catch (\Throwable) {
      return NULL;
    }
    if (!is_array($value) || !is_string($value['code'] ?? NULL) || !is_int($value['at'] ?? NULL)) {
      return NULL;
    }
    if ($value['code'] === self::WAITING || !array_key_exists($value['code'], self::SENTENCES)) {
      return NULL;
    }
    return ['code' => $value['code'], 'at' => $value['at']];
  }

}
