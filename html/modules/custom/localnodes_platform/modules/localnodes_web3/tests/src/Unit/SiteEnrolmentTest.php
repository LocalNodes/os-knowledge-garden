<?php

declare(strict_types=1);

namespace Drupal\Tests\localnodes_web3\Unit;

use Drupal\Component\Datetime\TimeInterface;
use Drupal\Core\Cache\NullBackend;
use Drupal\Core\Config\ConfigFactoryInterface;
use Drupal\Core\Config\ImmutableConfig;
use Drupal\Core\DependencyInjection\ContainerBuilder;
use Drupal\Core\KeyValueStore\KeyValueMemoryFactory;
use Drupal\Core\Lock\NullLockBackend;
use Drupal\Core\Logger\LoggerChannelFactoryInterface;
use Drupal\Core\State\State;
use Drupal\Core\State\StateInterface;
use Drupal\gas_sponsor\Exception\SponsorConflictException;
use Drupal\gas_sponsor\Exception\SponsorNotConfiguredException;
use Drupal\gas_sponsor\Exception\SponsorRefusedException;
use Drupal\gas_sponsor\Exception\SponsorUnavailableException;
use Drupal\gas_sponsor\SelfHostedRelayer;
use Drupal\gas_sponsor\SiteEnrolmentInterface;
use Drupal\gas_sponsor\Value\SiteEnrolment as EnrolmentValue;
use Drupal\gas_sponsor_fixture\FixtureSiteEnrolment;
use Drupal\localnodes_web3\Sponsor\SiteEnrolment;
use Drupal\Tests\UnitTestCase;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\ExpectationFailedException;
use Psr\Log\AbstractLogger;

/**
 * The site enrols itself with its fee service, softly and in plain words.
 *
 * A unit test, not a kernel test: the Kernel harness can't boot
 * localnodes_web3 (see DefaultNetworksTest). The enrolment backend is the
 * real gas_sponsor_fixture one, driven by its scenarios, or a real
 * SelfHostedRelayer over a mock HTTP handler for the output sweep.
 *
 * @group localnodes_web3
 * @coversDefaultClass \Drupal\localnodes_web3\Sponsor\SiteEnrolment
 */
final class SiteEnrolmentTest extends UnitTestCase {

  /**
   * The site's own uuid, lower case.
   */
  private const SITE = '5b0e7c1e-2f43-4a8e-9d55-0c6f6a0e9b11';

  /**
   * The bearer token of the output sweep; it must never be shown anywhere.
   */
  private const SENTINEL = 'SENTINEL-TOKEN-5e1b9c0f7a2d';

  /**
   * The relayer address of the output sweep.
   */
  private const URL = 'http://relayer.invalid:8080';

  /**
   * Words a visitor must never read (lane rule 5, owner ruling F1).
   */
  private const FORBIDDEN_WORDS = [
    'wallet', 'transaction', 'gas', 'nonce', 'relayer', 'sponsor', 'signature',
    'blockchain', 'multisig', 'siwe', 'sepolia', 'mainnet', 'ethereum', 'token',
  ];

  /**
   * The log lines, in order, as "level: message".
   *
   * @var \ArrayObject<int, string>
   */
  private \ArrayObject $logs;

  /**
   * The state the enrolment keeps its last answer in.
   */
  private StateInterface $state;

  /**
   * The time the service reads, as a settable box.
   */
  private \ArrayObject $clock;

  /**
   * {@inheritdoc}
   */
  protected function setUp(): void {
    parent::setUp();
    $this->logs = new \ArrayObject();
    $this->state = self::memoryState();
    $this->clock = new \ArrayObject(['now' => 1_800_000_000]);
  }

  /**
   * Each fixture scenario gives its closed code.
   *
   * @param string $scenario
   *   The fixture scenario.
   * @param string $code
   *   The code expected from the first run.
   *
   * @dataProvider scenarios
   */
  public function testScenarioGivesItsCode(string $scenario, string $code): void {
    $fixture = $this->fixture($scenario);
    $this->assertSame($code, $this->enrolment($fixture)->run(TRUE), $scenario);
  }

  /**
   * The fixture scenarios and the code each one gives.
   *
   * @return array<string, array{string, string}>
   *   Scenario and code.
   */
  public static function scenarios(): array {
    return [
      'bound' => [FixtureSiteEnrolment::SCENARIO_SITE_BOUND, SiteEnrolment::BOUND],
      'other site' => [FixtureSiteEnrolment::SCENARIO_SITE_OTHER, SiteEnrolment::OTHER_SITE],
      'older service' => [FixtureSiteEnrolment::SCENARIO_SITE_OLD, SiteEnrolment::SERVICE_OLD],
      'creation off' => [FixtureSiteEnrolment::SCENARIO_SITE_CREATION_OFF, SiteEnrolment::CREATION_OFF],
      'not set up' => [FixtureSiteEnrolment::SCENARIO_SITE_NOT_SET_UP, SiteEnrolment::NOT_SET_UP],
      'refused token' => [FixtureSiteEnrolment::SCENARIO_SITE_UNAUTHORIZED, SiteEnrolment::NOT_SET_UP],
      'unreachable' => [FixtureSiteEnrolment::SCENARIO_SITE_UNREACHABLE, SiteEnrolment::UNREACHABLE],
    ];
  }

  /**
   * Only a plain not-found says "older version"; only site_mismatch is final.
   *
   * The answers are the ones the real gas_sponsor client throws: a 404 whose
   * body has no reason (an older fee service without the route) reads as ''
   * or its "not_found" error code; any other refusal or 409 is not that.
   *
   * @param \Throwable $exception
   *   What the backend throws.
   * @param string $code
   *   The code expected.
   * @param bool $final
   *   Whether the answer is final (cron never asks again).
   *
   * @dataProvider refusals
   */
  public function testOnlyTheRightAnswersAreOldOrFinal(\Throwable $exception, string $code, bool $final): void {
    $asked = new \ArrayObject();
    $service = $this->enrolment($this->throwing($exception, $asked));
    $this->assertSame($code, $service->run());
    $this->assertSame($code, $this->state->get(SiteEnrolment::STATE_KEY)['code']);
    // Cron comes back after the wait: a soft code is asked again, a final
    // one is not.
    $this->clock['now'] += 600;
    $this->assertSame($code, $service->run());
    $this->assertCount($final ? 1 : 2, $asked);
  }

  /**
   * Refusals and conflicts, the code each gives, and whether it is final.
   *
   * @return array<string, array{\Throwable, string, bool}>
   *   Exception, code, final.
   */
  public static function refusals(): array {
    return [
      'plain 404, no reason' => [new SponsorRefusedException('x', ''), SiteEnrolment::SERVICE_OLD, FALSE],
      '404 not_found' => [new SponsorRefusedException('x', 'not_found'), SiteEnrolment::SERVICE_OLD, FALSE],
      '404 with its own reason' => [new SponsorRefusedException('x', 'gone'), SiteEnrolment::UNREACHABLE, FALSE],
      '400 invalid_body' => [new SponsorRefusedException('x', 'invalid_body'), SiteEnrolment::UNREACHABLE, FALSE],
      '403 unexpected' => [new SponsorRefusedException('x', 'forbidden'), SiteEnrolment::UNREACHABLE, FALSE],
      '413 too large' => [new SponsorRefusedException('x', 'payload_too_large'), SiteEnrolment::UNREACHABLE, FALSE],
      'creation disabled' => [new SponsorRefusedException('x', 'creation_disabled'), SiteEnrolment::CREATION_OFF, FALSE],
      '409 site_mismatch' => [new SponsorConflictException('x', 'site_mismatch'), SiteEnrolment::OTHER_SITE, TRUE],
      '409 no reason' => [new SponsorConflictException('x', ''), SiteEnrolment::UNREACHABLE, FALSE],
      '409 another reason' => [new SponsorConflictException('x', 'something_else'), SiteEnrolment::UNREACHABLE, FALSE],
    ];
  }

  /**
   * The real client's answers, read through the real client.
   *
   * @param int $status
   *   The HTTP status.
   * @param array<string, mixed> $body
   *   The JSON body.
   * @param string $code
   *   The code expected.
   *
   * @dataProvider httpAnswers
   */
  public function testTheRealClientsAnswersMapToTheRightCode(int $status, array $body, string $code): void {
    $answer = new Response($status, ['Content-Type' => 'application/json'], json_encode($body, JSON_THROW_ON_ERROR));
    $relayer = new SelfHostedRelayer(
      new Client(['handler' => HandlerStack::create(new MockHandler([$answer]))]),
      $this->logger(),
      self::URL,
      self::SENTINEL,
    );
    $this->assertSame($code, $this->enrolment($relayer)->run(TRUE));
  }

  /**
   * HTTP answers and the code each gives.
   *
   * @return array<string, array{int, array<string, mixed>, string}>
   *   Status, body, code.
   */
  public static function httpAnswers(): array {
    return [
      'old service' => [404, ['error' => 'not_found'], SiteEnrolment::SERVICE_OLD],
      '404 with a reason' => [404, ['error' => 'not_found', 'reason' => 'send_not_found'], SiteEnrolment::UNREACHABLE],
      'invalid body' => [400, ['error' => 'bad_request', 'reason' => 'invalid_body'], SiteEnrolment::UNREACHABLE],
      'forbidden' => [403, ['error' => 'forbidden'], SiteEnrolment::UNREACHABLE],
      'too large' => [413, ['error' => 'payload_too_large'], SiteEnrolment::UNREACHABLE],
      'creation off' => [403, ['error' => 'forbidden', 'reason' => 'creation_disabled'], SiteEnrolment::CREATION_OFF],
      'other site' => [409, ['error' => 'conflict', 'reason' => 'site_mismatch'], SiteEnrolment::OTHER_SITE],
      'other conflict' => [409, ['error' => 'conflict', 'reason' => 'busy'], SiteEnrolment::UNREACHABLE],
      'conflict, no reason' => [409, ['error' => 'conflict'], SiteEnrolment::UNREACHABLE],
    ];
  }

  /**
   * The same site again is "already bound", not "bound" again.
   */
  public function testSecondRunIsAlreadyBound(): void {
    $fixture = $this->fixture(FixtureSiteEnrolment::SCENARIO_SITE_BOUND);
    $service = $this->enrolment($fixture);
    $this->assertSame(SiteEnrolment::BOUND, $service->run(TRUE));
    $this->assertSame(SiteEnrolment::ALREADY_BOUND, $service->run(TRUE));
  }

  /**
   * The call carries the site's own uuid, lower case, from the container.
   */
  public function testTheCallCarriesTheLowerCasedSiteUuid(): void {
    $fixture = $this->fixture(FixtureSiteEnrolment::SCENARIO_SITE_BOUND);
    $config = $this->createMock(ImmutableConfig::class);
    $config->method('get')->with('uuid')->willReturn(strtoupper(self::SITE));
    $factory = $this->createMock(ConfigFactoryInterface::class);
    $factory->method('get')->with('system.site')->willReturn($config);
    $time = $this->createMock(TimeInterface::class);
    $time->method('getCurrentTime')->willReturn(1_800_000_000);
    $channels = $this->createMock(LoggerChannelFactoryInterface::class);
    $channels->method('get')->with('localnodes_web3')->willReturn($this->logger());

    $container = new ContainerBuilder();
    $container->set('gas_sponsor.site_enrolment', $fixture);
    $container->set('state', $this->state);
    $container->set('datetime.time', $time);
    $container->set('config.factory', $factory);
    $container->set('logger.factory', $channels);

    $this->assertSame(SiteEnrolment::BOUND, SiteEnrolment::fromContainer($container)->run());
    $calls = FixtureSiteEnrolment::calls($this->fixtureState);
    $this->assertSame([['method' => 'enrolSite', 'uuid' => self::SITE]], $calls);
  }

  /**
   * Without the gas_sponsor service (an older gas_sponsor) it is not available.
   */
  public function testContainerWithoutTheServiceIsNotAvailable(): void {
    $time = $this->createMock(TimeInterface::class);
    $time->method('getCurrentTime')->willReturn(1_800_000_000);
    $config = $this->createMock(ImmutableConfig::class);
    $config->method('get')->willReturn(self::SITE);
    $factory = $this->createMock(ConfigFactoryInterface::class);
    $factory->method('get')->willReturn($config);
    $channels = $this->createMock(LoggerChannelFactoryInterface::class);
    $channels->method('get')->willReturn($this->logger());
    $container = new ContainerBuilder();
    $container->set('state', $this->state);
    $container->set('datetime.time', $time);
    $container->set('config.factory', $factory);
    $container->set('logger.factory', $channels);

    $this->assertFalse($container->has('gas_sponsor.site_enrolment'));
    $this->assertSame(SiteEnrolment::NOT_AVAILABLE, SiteEnrolment::fromContainer($container)->run(TRUE));
  }

  /**
   * A service that is not an enrolment backend is not available either.
   */
  public function testBackendOfTheWrongKindIsNotAvailable(): void {
    $service = new SiteEnrolment(
      static fn (): object => new \stdClass(),
      $this->state,
      fn (): int => $this->clock['now'],
      static fn (): string => self::SITE,
      $this->logger(),
    );
    $this->assertSame(SiteEnrolment::NOT_AVAILABLE, $service->run(TRUE));
    $service = $this->enrolment(NULL);
    $this->assertSame(SiteEnrolment::NOT_AVAILABLE, $service->run(TRUE));
  }

  /**
   * A backend that throws anything at all gives "unreachable"; run() is safe.
   */
  public function testAnyOtherThrowableIsUnreachable(): void {
    foreach ([
      new \RuntimeException('boom'),
      new \InvalidArgumentException('not a uuid'),
      new \Error('a fatal'),
      new \UnexpectedValueException('unreadable'),
    ] as $throwable) {
      $service = $this->enrolment($this->throwing($throwable));
      $this->assertSame(SiteEnrolment::UNREACHABLE, $service->run(TRUE), get_class($throwable));
    }
  }

  /**
   * The site uuid being unreadable does not make run() throw either.
   */
  public function testUnreadableSiteUuidIsUnreachable(): void {
    $service = new SiteEnrolment(
      fn (): object => $this->fixture(FixtureSiteEnrolment::SCENARIO_SITE_BOUND),
      $this->state,
      fn (): int => $this->clock['now'],
      static fn (): string => throw new \RuntimeException('no config'),
      $this->logger(),
    );
    $this->assertSame(SiteEnrolment::UNREACHABLE, $service->run(TRUE));
  }

  /**
   * Each run stores its code and time and logs exactly one line, its sentence.
   */
  public function testEachRunStoresAndLogsOneLine(): void {
    foreach (self::scenarios() as $name => [$scenario, $code]) {
      $this->state->delete(SiteEnrolment::STATE_KEY);
      $this->logs->exchangeArray([]);
      $this->clock['now'] += 10_000;
      $service = $this->enrolment($this->fixture($scenario));
      $this->assertSame($code, $service->run(TRUE), $name);
      $this->assertSame(['code' => $code, 'at' => $this->clock['now']], $this->state->get(SiteEnrolment::STATE_KEY), $name);
      $this->assertCount(1, $this->logs, $name);
      $level = in_array($code, [SiteEnrolment::BOUND, SiteEnrolment::ALREADY_BOUND], TRUE) ? 'info' : 'warning';
      $this->assertSame($level . ': ' . SiteEnrolment::SENTENCES[$code], $this->logs[0], $name);
    }
  }

  /**
   * After a soft failure, ask again only once ten minutes have passed.
   */
  public function testSoftFailureWaitsTenMinutes(): void {
    $fixture = $this->fixture(FixtureSiteEnrolment::SCENARIO_SITE_UNREACHABLE);
    $service = $this->enrolment($fixture);
    $this->assertSame(600, SiteEnrolment::RETRY_AFTER);

    $this->assertSame(SiteEnrolment::UNREACHABLE, $service->run());
    $this->assertCount(1, $this->calls());
    $this->assertCount(1, $this->logs);

    // A run at once and one a second short of the limit: no call, no line.
    $this->assertSame(SiteEnrolment::WAITING, $service->run());
    $this->clock['now'] += 599;
    $this->assertSame(SiteEnrolment::WAITING, $service->run());
    $this->assertCount(1, $this->calls());
    $this->assertCount(1, $this->logs, 'Waiting logs nothing.');
    $this->assertSame(['code' => SiteEnrolment::UNREACHABLE, 'at' => 1_800_000_000], $this->state->get(SiteEnrolment::STATE_KEY), 'Waiting stores nothing.');

    // On the limit it asks again.
    $this->clock['now'] += 1;
    $this->assertSame(SiteEnrolment::UNREACHABLE, $service->run());
    $this->assertCount(2, $this->calls());
    $this->assertCount(2, $this->logs);
  }

  /**
   * A stored time in the future (the clock went back) does not block asking.
   */
  public function testStoredTimeInTheFutureAsksAgain(): void {
    $fixture = $this->fixture(FixtureSiteEnrolment::SCENARIO_SITE_UNREACHABLE);
    $future = $this->clock['now'] + 5000;
    $this->state->set(SiteEnrolment::STATE_KEY, ['code' => SiteEnrolment::UNREACHABLE, 'at' => $future]);
    $this->assertSame(SiteEnrolment::UNREACHABLE, $this->enrolment($fixture)->run());
    $this->assertCount(1, $this->calls());
  }

  /**
   * Once bound, cron never asks again, however much time has passed.
   */
  public function testBoundNeverAsksAgain(): void {
    $service = $this->enrolment($this->fixture(FixtureSiteEnrolment::SCENARIO_SITE_BOUND));
    $this->assertSame(SiteEnrolment::BOUND, $service->run());
    foreach ([0, 600, 100_000] as $later) {
      $this->clock['now'] += $later;
      $this->assertSame(SiteEnrolment::BOUND, $service->run());
    }
    $this->assertCount(1, $this->calls());
    $this->assertCount(1, $this->logs);
  }

  /**
   * An already-bound answer is final too.
   */
  public function testAlreadyBoundNeverAsksAgain(): void {
    $fixture = $this->fixture(FixtureSiteEnrolment::SCENARIO_SITE_BOUND);
    $this->enrolment($fixture)->run(TRUE);
    $this->state->delete(SiteEnrolment::STATE_KEY);
    $service = $this->enrolment($fixture);
    $this->assertSame(SiteEnrolment::ALREADY_BOUND, $service->run());
    $this->clock['now'] += 100_000;
    $this->assertSame(SiteEnrolment::ALREADY_BOUND, $service->run());
    $this->assertCount(2, $this->calls());
  }

  /**
   * A relayer bound to another site is asked once, then left alone.
   */
  public function testOtherSiteNeverAsksAgain(): void {
    $service = $this->enrolment($this->fixture(FixtureSiteEnrolment::SCENARIO_SITE_OTHER));
    $this->assertSame(SiteEnrolment::OTHER_SITE, $service->run());
    $this->clock['now'] += 100_000;
    $this->assertSame(SiteEnrolment::OTHER_SITE, $service->run());
    $this->assertCount(1, $this->calls());
    $this->assertCount(1, $this->logs);
  }

  /**
   * Every other soft code is asked again, at most every ten minutes.
   *
   * @param string $scenario
   *   The fixture scenario.
   * @param string $code
   *   The code it gives.
   *
   * @dataProvider scenarios
   */
  public function testEverySoftCodeIsAskedAgainAfterTenMinutes(string $scenario, string $code): void {
    $final = [SiteEnrolment::BOUND, SiteEnrolment::OTHER_SITE];
    $service = $this->enrolment($this->fixture($scenario));
    $this->assertSame($code, $service->run());
    $this->clock['now'] += 600;
    $this->assertSame($code, $service->run(), $scenario);
    $expected = in_array($code, $final, TRUE) ? 1 : 2;
    $this->assertCount($expected, $this->calls(), $scenario);
  }

  /**
   * A forced run (the drush step) asks whatever is stored.
   */
  public function testForcedRunAsksEvenWhenFinal(): void {
    $fixture = $this->fixture(FixtureSiteEnrolment::SCENARIO_SITE_OTHER);
    $service = $this->enrolment($fixture);
    $service->run();
    $this->assertSame(SiteEnrolment::OTHER_SITE, $service->run(TRUE));
    $this->assertCount(2, $this->calls());
    // And it answers what is true now: the other site is gone.
    $this->fixtureState->set(FixtureSiteEnrolment::SCENARIO_KEY, FixtureSiteEnrolment::SCENARIO_SITE_BOUND);
    $this->assertSame(SiteEnrolment::BOUND, $service->run(TRUE));
  }

  /**
   * A stored value that is not the expected shape is as if nothing was stored.
   */
  public function testMalformedStoredValueIsIgnored(): void {
    $malformed = [
      'bound',
      7,
      ['code' => 'bound'],
      ['code' => 'nonsense', 'at' => 1_800_000_000],
      ['code' => 'bound', 'at' => 'x'],
      [],
    ];
    foreach ($malformed as $value) {
      $this->state->set(SiteEnrolment::STATE_KEY, $value);
      $fixture = $this->fixture(FixtureSiteEnrolment::SCENARIO_SITE_BOUND);
      $before = count($this->calls());
      $this->assertSame(SiteEnrolment::BOUND, $this->enrolment($fixture)->run(), json_encode($value));
      $this->assertCount($before + 1, $this->calls(), json_encode($value));
      $this->fixtureState->delete(FixtureSiteEnrolment::BOUND_KEY);
    }
  }

  /**
   * Every code has its fixed sentence, and the other-site one starts right.
   */
  public function testSentences(): void {
    $codes = [
      SiteEnrolment::BOUND, SiteEnrolment::ALREADY_BOUND, SiteEnrolment::OTHER_SITE,
      SiteEnrolment::SERVICE_OLD, SiteEnrolment::CREATION_OFF, SiteEnrolment::NOT_SET_UP,
      SiteEnrolment::UNREACHABLE, SiteEnrolment::NOT_AVAILABLE, SiteEnrolment::WAITING,
    ];
    $this->assertEqualsCanonicalizing($codes, array_keys(SiteEnrolment::SENTENCES));
    foreach ($codes as $code) {
      $this->assertIsString(SiteEnrolment::SENTENCES[$code]);
      $this->assertNotSame('', SiteEnrolment::SENTENCES[$code]);
    }
    $this->assertStringStartsWith('The fee service is set up for another site.', SiteEnrolment::SENTENCES[SiteEnrolment::OTHER_SITE]);
  }

  /**
   * F1: plain words only, and a way forward wherever funds cannot be set up.
   */
  public function testSentencesArePlainAndSayWhatMakesItPossible(): void {
    foreach (SiteEnrolment::SENTENCES as $code => $sentence) {
      foreach (self::FORBIDDEN_WORDS as $word) {
        $this->assertDoesNotMatchRegularExpression('/\b' . $word . '/i', $sentence, "$code must not say $word");
      }
      $this->assertDoesNotMatchRegularExpression('/0x[0-9a-f]|https?:|[0-9]{5}/i', $sentence, $code);
    }
    $ways = [
      SiteEnrolment::OTHER_SITE => '/deployed fresh|set up for this site/',
      SiteEnrolment::SERVICE_OLD => '/cron will try again/i',
      SiteEnrolment::CREATION_OFF => '/whoever runs the fee service/i',
      SiteEnrolment::NOT_SET_UP => '/whoever looks after this site/i',
      SiteEnrolment::UNREACHABLE => '/cron will try again/i',
      SiteEnrolment::NOT_AVAILABLE => '/update of the site/i',
      SiteEnrolment::WAITING => '/cron will try again/i',
    ];
    foreach ($ways as $code => $pattern) {
      $this->assertMatchesRegularExpression($pattern, SiteEnrolment::SENTENCES[$code], $code);
    }
  }

  /**
   * TM-286: no answer, however hostile, puts a secret into a sentence or log.
   *
   * A real SelfHostedRelayer on a mock HTTP handler, with a sentinel token,
   * replays every enrolment answer of the shared contract and some more
   * (some with the other site's uuid, a key-like string and the relayer's
   * address in their bodies); backends throwing exceptions that carry the
   * same things are replayed too. Nothing logged, stored or printed holds the
   * token, the relayer's address, the other site's uuid or a 0x string.
   */
  public function testNothingSecretIsEverShownOrLogged(): void {
    $contract = $this->contract();
    $other = $contract['otherSiteUuid'];
    $leak = ' ' . self::SENTINEL . ' ' . self::URL . ' ' . $other . ' 0x' . str_repeat('ab', 32);
    $runs = [];
    foreach ($contract['enrolResponses'] as $name => $answer) {
      $runs["contract $name"] = [new Response($answer['status'], ['Content-Type' => 'application/json'], json_encode($answer['body'], JSON_THROW_ON_ERROR))];
      // The same answer with the secrets in its body and a reason of its own.
      $hostile = $answer['body'] + ['siteUuid' => $other, 'detail' => $leak];
      $runs["hostile $name"] = [new Response($answer['status'], ['Content-Type' => 'application/json'], json_encode($hostile, JSON_THROW_ON_ERROR))];
    }
    $runs['server error'] = [new Response(500, [], 'upstream ' . $leak)];
    $runs['502 html'] = [new Response(502, ['Content-Type' => 'text/html'], '<html>' . $leak . '</html>')];
    $about_other = ['siteUuid' => $other, 'bound' => TRUE, 'created' => FALSE];
    $runs['bound to the other site'] = [new Response(200, ['Content-Type' => 'application/json'], json_encode($about_other, JSON_THROW_ON_ERROR))];
    $runs['not json'] = [new Response(200, [], $leak)];
    $runs['connection error'] = [new ConnectException('boom ' . $leak, new Request('POST', self::URL . '/site'), NULL, ['errno' => 7])];

    $seen = [];
    foreach ($runs as $name => $queue) {
      $name = (string) $name;
      $this->logs->exchangeArray([]);
      $this->state->delete(SiteEnrolment::STATE_KEY);
      $relayer = new SelfHostedRelayer(
        new Client(['handler' => HandlerStack::create(new MockHandler($queue))]),
        $this->logger(),
        self::URL,
        self::SENTINEL,
      );
      $code = $this->enrolment($relayer)->run(TRUE);
      $this->assertContains($code, array_keys(SiteEnrolment::SENTENCES), $name);
      $seen[$name] = $code;
      $this->assertNothingSecret($name, $code);
    }
    // The sweep reached every kind of answer it names.
    $this->assertSame(SiteEnrolment::BOUND, $seen['contract created']);
    $this->assertSame(SiteEnrolment::ALREADY_BOUND, $seen['contract same']);
    $this->assertSame(SiteEnrolment::OTHER_SITE, $seen['contract otherSite']);
    $this->assertSame(SiteEnrolment::OTHER_SITE, $seen['hostile otherSite']);
    $this->assertSame(SiteEnrolment::CREATION_OFF, $seen['contract creationOff']);
    $this->assertSame(SiteEnrolment::NOT_SET_UP, $seen['contract notConfigured']);
    $this->assertSame(SiteEnrolment::NOT_SET_UP, $seen['contract unauthorized']);
    $this->assertSame(SiteEnrolment::SERVICE_OLD, $seen['contract oldService']);
    $this->assertSame(SiteEnrolment::UNREACHABLE, $seen['server error']);
    $this->assertSame(SiteEnrolment::UNREACHABLE, $seen['connection error']);

    // Backends that throw messages carrying the secrets.
    $messages = [
      new SponsorConflictException('conflict' . $leak, 'site_mismatch'),
      new SponsorRefusedException('refused' . $leak, 'creation_disabled'),
      new SponsorRefusedException('refused' . $leak, 'not_found'),
      new SponsorNotConfiguredException('not set up' . $leak),
      new SponsorUnavailableException('down' . $leak, 'unauthorized'),
      new SponsorUnavailableException('down' . $leak),
      new \RuntimeException('anything' . $leak),
    ];
    foreach ($messages as $i => $exception) {
      $this->logs->exchangeArray([]);
      $this->state->delete(SiteEnrolment::STATE_KEY);
      $code = $this->enrolment($this->throwing($exception))->run(TRUE);
      $this->assertNothingSecret('exception ' . $i . ' ' . get_class($exception), $code);
    }
  }

  /**
   * A guard that can fire: the leak check below does see a planted secret.
   */
  public function testTheLeakCheckSeesPlantedSecret(): void {
    $this->logs->exchangeArray(['warning: down ' . self::SENTINEL]);
    $this->expectException(ExpectationFailedException::class);
    $this->assertNothingSecret('planted', SiteEnrolment::UNREACHABLE);
  }

  /**
   * Asserts that the lines of one run and its sentence hold nothing secret.
   */
  private function assertNothingSecret(string $name, string $code): void {
    $contract = $this->contract();
    $shown = array_merge(
      $this->logs->getArrayCopy(),
      [SiteEnrolment::SENTENCES[$code]],
      [json_encode($this->state->get(SiteEnrolment::STATE_KEY))],
    );
    $this->assertNotEmpty($shown, $name);
    foreach ($shown as $line) {
      $this->assertStringNotContainsString(self::SENTINEL, (string) $line, $name);
      $this->assertStringNotContainsString('relayer.invalid', (string) $line, $name);
      $this->assertStringNotContainsString($contract['otherSiteUuid'], (string) $line, $name);
      $this->assertDoesNotMatchRegularExpression('/0x[0-9a-fA-F]/', (string) $line, $name);
    }
  }

  /**
   * The shared enrolment contract, from gas_sponsor's tests.
   *
   * @return array<string, mixed>
   *   The decoded file.
   */
  private function contract(): array {
    $file = dirname(__DIR__, 7) . '/contrib/gas_sponsor/tests/fixtures/site-enrolment-contract.json';
    $this->assertFileExists($file);
    $contract = json_decode((string) file_get_contents($file), TRUE, 512, JSON_THROW_ON_ERROR);
    $this->assertIsArray($contract);
    return $contract;
  }

  /**
   * A State over memory.
   */
  private static function memoryState(): StateInterface {
    return new State(new KeyValueMemoryFactory(), new NullBackend('test'), new NullLockBackend());
  }

  /**
   * The state the fixture keeps its scenario and calls in.
   */
  private StateInterface $fixtureState;

  /**
   * A fixture backend in this scenario, with a state of its own.
   */
  private function fixture(string $scenario): FixtureSiteEnrolment {
    $this->fixtureState ??= self::memoryState();
    $this->fixtureState->set(FixtureSiteEnrolment::SCENARIO_KEY, $scenario);
    return new FixtureSiteEnrolment($this->fixtureState);
  }

  /**
   * The calls the fixture has recorded.
   *
   * @return array<int, array{method: string, uuid: string|null}>
   *   Oldest first.
   */
  private function calls(): array {
    return FixtureSiteEnrolment::calls($this->fixtureState);
  }

  /**
   * A backend whose enrolSite() throws this.
   */
  private function throwing(\Throwable $throwable, ?\ArrayObject $asked = NULL): SiteEnrolmentInterface {
    return new class($throwable, $asked ?? new \ArrayObject()) implements SiteEnrolmentInterface {

      /**
       * Constructs the backend.
       */
      public function __construct(private readonly \Throwable $throwable, private readonly \ArrayObject $asked) {}

      /**
       * {@inheritdoc}
       */
      public function enrolSite(string $site_uuid): EnrolmentValue {
        $this->asked[] = $site_uuid;
        throw $this->throwable;
      }

      /**
       * {@inheritdoc}
       */
      public function siteEnrolment(): EnrolmentValue {
        throw $this->throwable;
      }

    };
  }

  /**
   * The service under test over this backend (NULL: none on the site).
   */
  private function enrolment(?object $backend): SiteEnrolment {
    return new SiteEnrolment(
      static fn (): ?object => $backend,
      $this->state,
      fn (): int => $this->clock['now'],
      static fn (): string => self::SITE,
      $this->logger(),
    );
  }

  /**
   * A logger that collects "level: message" for every record.
   */
  private function logger(): AbstractLogger {
    return new class($this->logs) extends AbstractLogger {

      /**
       * Constructs the logger.
       *
       * @param \ArrayObject<int, string> $records
       *   Where records go.
       */
      public function __construct(private readonly \ArrayObject $records) {}

      /**
       * {@inheritdoc}
       */
      public function log($level, string|\Stringable $message, array $context = []): void {
        $this->records->append($level . ': ' . $message . ($context === [] ? '' : ' ' . json_encode($context)));
      }

    };
  }

}
