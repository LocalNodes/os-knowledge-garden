<?php

declare(strict_types=1);

namespace Drupal\Tests\localnodes_app_sign_in\Kernel;

use Drupal\Component\Serialization\Json;
use Drupal\consumers\Entity\Consumer;
use Drupal\Core\DependencyInjection\ContainerBuilder;
use Drupal\Core\Form\FormState;
use Drupal\Core\PageCache\ResponsePolicyInterface;
use Drupal\Core\PathProcessor\InboundPathProcessorInterface;
use Drupal\Core\Routing\RouteObjectInterface;
use Drupal\Core\Routing\RouteSubscriberBase;
use Drupal\Core\Session\AnonymousUserSession;
use Drupal\localnodes_app_sign_in\PhoneApp;
use Drupal\localnodes_app_sign_in\WayBack;
use Drupal\localnodes_platform\InviteLanding;
use Drupal\simple_oauth\Entities\UserEntity;
use Drupal\simple_oauth\Entity\Oauth2Scope;
use Drupal\Tests\social_ai_indexing\Kernel\GroupAccessKernelTestBase;
use Drupal\user\UserInterface;
use GuzzleHttp\Psr7\Response as PsrResponse;
use GuzzleHttp\Psr7\ServerRequest;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Session\Session;
use Symfony\Component\HttpFoundation\Session\Storage\MockArraySessionStorage;
use Symfony\Component\Routing\Route;
use Symfony\Component\Routing\RouteCollection;

/**
 * A phone's sign-in opens the app's own data only, and signing out ends it.
 *
 * @group localnodes_app
 * @group house_privacy
 */
final class PhoneSignInTest extends GroupAccessKernelTestBase {

  protected static $modules = [
    'address', 'block', 'consumers', 'localnodes_app', 'localnodes_app_sign_in', 'localnodes_platform', 'profile',
    'role_delegation', 'serialization', 'simple_oauth', 'social_event', 'social_event_managers', 'social_user',
  ];

  private const VERIFIER = 'a-verifier-of-at-least-forty-three-characters-0123';

  private UserInterface $member;

  protected function setUp(): void {
    parent::setUp();
    $this->installEntitySchema('consumer');
    $this->installEntitySchema('oauth2_token');
    $this->installConfig(['simple_oauth', 'localnodes_app_sign_in']);
    $this->container->get('module_handler')->loadInclude('localnodes_app_sign_in', 'install');
    localnodes_app_sign_in_install(FALSE);
    $this->container->get('router.builder')->rebuild();
    $this->member = $this->createUser([], 'member', FALSE, ['roles' => ['verified']]);
    $this->container->get('current_user')->setAccount(new AnonymousUserSession());
  }

  /**
   * {@inheritdoc}
   *
   * Votes and payments need a chain, so pages of the same routes stand in.
   */
  public function register(ContainerBuilder $container): void {
    parent::register($container);
    $container->register('test.group_pages', GroupPagesForTest::class)->addTag('event_subscriber')->addTag('path_processor_inbound', ['priority' => 100]);
  }

  /**
   * {@inheritdoc}
   */
  protected function setUpFilesystem(): void {
    parent::setUpFilesystem();
    mkdir($this->siteDirectory . '/private');
    $this->setSetting('file_private_path', $this->siteDirectory . '/private');
  }

  public function testTheTokenOpensTheAppsDataAndNothingElse(): void {
    $phone = $this->signIn();
    $this->assertSame('member', Json::decode($this->get('/api/app/v1/me', $phone)->getContent())['name']);
    foreach (['/user/' . $this->member->id(), '/user', '/oauth/userinfo', '/oauth/authorize', '/no/such/page'] as $path) {
      $this->assertRefused($this->get($path, $phone), $path);
    }
    $this->assertRefused($this->send(Request::create('/user/' . $this->member->id(), 'POST'), $phone), 'POST');
  }

  public function testNoOtherClientOrScopeGetsAroundTheLimit(): void {
    $grant = ['status' => TRUE, 'description' => 'x'];
    Oauth2Scope::create(['name' => 'wide', 'description' => 'x', 'grant_types' => ['authorization_code' => $grant], 'umbrella' => FALSE, 'granularity_id' => 'role', 'granularity_configuration' => ['role' => 'verified']])->save();
    Consumer::create(['client_id' => 'other', 'label' => 'Other', 'grant_types' => ['authorization_code'], 'confidential' => FALSE, 'pkce' => TRUE, 'redirect' => [PhoneApp::REDIRECT]])->save();
    $page = '/user/' . $this->member->id();

    foreach ([[PhoneApp::CLIENT_ID, 'wide'], ['other', PhoneApp::SCOPE], ['other', 'wide ' . PhoneApp::SCOPE]] as [$client, $scope]) {
      $token = $this->signIn($client, $scope);
      $this->assertSame(200, $this->get('/api/app/v1/me', $token)->getStatusCode(), "$client, $scope");
      $this->assertRefused($this->get($page, $token), "$client, $scope");
    }
    // Another integration keeps its own pages and has no way into the app's.
    $token = $this->signIn('other', 'wide');
    $this->assertRefused($this->get('/api/app/v1/me', $token), 'other, wide');
    $this->assertSame(200, $this->get('/oauth/userinfo', $token)->getStatusCode());
  }

  public function testSigningOutEndsBothTokensOnThatPhoneOnly(): void {
    $phone = $this->signIn();
    $tablet = $this->signIn();
    $refreshed = $this->refresh($phone);
    $this->assertEnded($phone);

    $this->assertSame(204, $this->signOut($refreshed['refresh_token']));
    $this->assertEnded($refreshed);
    $this->assertNull($this->refresh($refreshed));
    $this->assertSame(204, $this->signOut($refreshed['refresh_token']));
    $this->assertSame(200, $this->get('/api/app/v1/me', $tablet)->getStatusCode());
    $this->assertNotNull($this->refresh($tablet));

    $this->assertSame(204, $this->signOut('not one of ours'));
    $this->assertSame(400, $this->signOut(NULL));
    $this->assertSame(400, $this->signOut(['x']));
  }

  public function testAnotherClientsRefreshTokenIsLeftAlone(): void {
    Consumer::create(['client_id' => 'other', 'label' => 'Other', 'grant_types' => ['authorization_code', 'refresh_token'], 'confidential' => FALSE, 'pkce' => TRUE, 'redirect' => [PhoneApp::REDIRECT]])->save();
    $token = $this->signIn('other');
    $this->assertSame(204, $this->signOut($token['refresh_token']));
    $this->assertNotNull($this->refresh($token, 'other'));
  }

  public function testANewPasswordOrABlockedAccountEndsThePhonesSignIn(): void {
    $phone = $this->signIn();
    $this->member->setLastAccessTime(5)->save();
    $phone = $this->refresh($phone);
    $this->assertNotNull($phone, 'An ordinary save keeps the phone signed in.');

    $this->member->setPassword('another one')->save();
    $this->assertEnded($phone);
    $this->assertNull($this->refresh($phone));

    $phone = $this->signIn();
    $this->member->block()->save();
    $this->assertNull($this->refresh($phone));
    $this->member->activate()->save();
    $this->assertNull($this->refresh($phone));
  }

  public function testThereIsNoWalletPageWithoutAWallet(): void {
    $this->assertSame([], $this->container->get('router.route_provider')->getRoutesByNames(['localnodes_app_sign_in.wallet_page']));
  }

  public function testTheClientIsStrict(): void {
    $client = $this->client(PhoneApp::CLIENT_ID);
    $this->assertSame(['localnodes://sign-in'], array_column($client->get('redirect')->getValue(), 'value'));
    foreach (['confidential' => '0', 'pkce' => '1', 'automatic_authorization' => '0', 'remember_approval' => '0', 'access_token_expiration' => '900', 'refresh_token_expiration' => '5184000'] as $field => $value) {
      $this->assertSame($value, (string) $client->get($field)->value, $field);
    }
    $this->assertTrue($client->get('user_id')->isEmpty());
    $this->assertSame(0600, fileperms($this->siteDirectory . '/private/phone-sign-in/private.key') & 0777);
  }

  /**
   * Joining takes a new member off the sign-in page and its address.
   */
  public function testSigningInGoesBackToTheApp(): void {
    $ask = $this->ask(...);
    $name_step = 'siwe_login.username_creation_form';

    $session = $this->browser($ask(PhoneApp::CLIENT_ID));
    $back = $this->landing($session, $name_step);
    parse_str((string) parse_url($back, PHP_URL_QUERY), $query);
    $this->assertStringStartsWith('/oauth/authorize?', $back);
    $this->assertSame(['x&y', PhoneApp::REDIRECT], [$query['state'], $query['redirect_uri']]);
    $this->assertNotSame($back, $this->landing($session, $name_step), 'It is used once.');

    // "I already have an account here" keeps the address it was opened with.
    $session = $this->browser($ask(PhoneApp::CLIENT_ID));
    $this->browser('/user/login?' . http_build_query(['account' => 1, 'destination' => $session->get('localnodes_app_sign_in.way_back')['address']]), $session);
    $this->assertSame($back, $this->landing($session, 'siwe_login.email_verification_confirm'));

    // The button's own answer, from a browser that sends no Referer.
    $this->assertSame($back, $this->landing($this->browser($ask(PhoneApp::CLIENT_ID)), 'siwe_login.verify'));
    $this->assertSame('/node/5', $this->landing($this->browser($ask(PhoneApp::CLIENT_ID)), 'siwe_login.verify', NULL, 'https://x.example/user/login?destination=/node/5'));

    // An address that already says where to go wins, and other sign-ins and
    // other clients are left alone.
    $this->assertSame('/node/5', $this->landing($this->browser($ask(PhoneApp::CLIENT_ID)), $name_step, '/node/5'));
    $this->assertStringNotContainsString('oauth', (string) $this->landing($this->browser($ask(PhoneApp::CLIENT_ID)), 'user.reset.login'));
    $this->assertStringNotContainsString('oauth', (string) $this->landing($this->browser($ask('other')), $name_step));

    $late = $this->browser($ask(PhoneApp::CLIENT_ID));
    $kept = $late->get('localnodes_app_sign_in.way_back');
    $late->set('localnodes_app_sign_in.way_back', ['time' => $kept['time'] - 3601] + $kept);
    $this->assertStringNotContainsString('oauth', (string) $this->landing($late, $name_step));
  }

  /**
   * However the person signed in, the app's question is asked.
   */
  public function testSigningInNeverAnswersTheAppsQuestion(): void {
    $ask = $this->ask(PhoneApp::CLIENT_ID);
    $login = 'http://localhost/user/login?' . http_build_query(['destination' => $ask]);
    foreach (['user.login', 'siwe_login.verify', 'siwe_login.username_creation_form', 'siwe_login.email_verification_confirm', 'user.reset.login'] as $route) {
      foreach ([NULL, $ask] as $destination) {
        $session = $this->browser($ask);
        $this->landing($session, $route, $destination, $login);
        $this->assertStringContainsString('Continue as member', $this->question($session, $ask), $route);
      }
    }
    $session = new Session(new MockArraySessionStorage());
    $this->question($session, $ask);
    $this->assertStringContainsString('act for you there', $this->question($session, $ask), 'Each time.');
  }

  /**
   * The app's pages show the sign-in and nothing around it.
   */
  public function testTheSheetIsOnlyForTheApp(): void {
    $app = $this->ask(PhoneApp::CLIENT_ID);
    $session = $this->browser($app);
    $sheet = fn (string $path, ?Session $in = NULL): bool => $this->sheet($path, $in ?? $session) === WayBack::FOR_APP;
    $this->assertTrue($sheet($app));
    $this->assertTrue($sheet('/user/login?' . http_build_query(['destination' => $app])));
    $this->assertTrue($sheet('/user/login?manager=1'));
    $this->assertFalse($sheet($this->ask('other')));
    $this->assertFalse($sheet('/user/login?destination=/node/5'));
    $this->assertTrue($sheet('/user/login?' . http_build_query(['destination' => $app]), new Session(new MockArraySessionStorage())));
    $this->assertFalse($sheet('/user/login?manager=1', new Session(new MockArraySessionStorage())));

    $this->browser('/user/login', $session);
    $this->assertFalse($sheet('/user/login?manager=1'), 'The plain sign-in page ends it.');
  }

  /**
   * A vote opened from the app stands alone, and signing in comes first.
   */
  public function testAVoteOpensInTheSheet(): void {
    $vote = '/group/12/votes/3?sheet=1';
    $this->assertSame($vote, $this->signInFirst($vote));
    $this->assertSame('/group/12/votes/3?sheet=1', $this->signInFirst('/group/12/votes/3?sheet=1&choice=for&destination=/user/1&client_id=' . PhoneApp::CLIENT_ID));
    $this->assertSame($vote, $this->signInFirst('/the-garden?sheet=1'), 'Another address of the same vote.');
    foreach (['/group/12/votes/3', '/group/12/votes/3?sheet=2', '/group/12/votes/3?sheet[]=1', '/user/1?sheet=1', '/group/12/votes/x?sheet=1'] as $other) {
      $this->assertNull($this->signInFirst($other), $other);
    }
    $this->assertNull($this->signInFirst($vote, 'POST'));

    $new = static fn (): Session => new Session(new MockArraySessionStorage());
    $sheet = fn (string $to): ?string => $this->sheet('/user/login?' . http_build_query(['destination' => $to]), $new());
    $this->assertSame(WayBack::FOR_VOTE, $sheet($vote));
    $this->assertSame(WayBack::FOR_VOTE, $sheet('/the-garden?sheet=1'));
    foreach (['https://evil.example/group/12/votes/3?sheet=1', '//group/12/votes/3?sheet=1', '/group/12/votes/3', '/group/12/votes/3?sheet=2', '/user/1?sheet=1', '/group/12/votes/3/../../x?sheet=1'] as $other) {
      $this->assertNull($sheet($other), $other);
    }
    foreach ([$vote => WayBack::FOR_VOTE, '/group/12/votes/3' => NULL, '/group/12/votes/3?sheet[]=1' => NULL] as $path => $expected) {
      $this->assertSame($expected, $this->sheet($path, $new()), $path);
    }

    // The page's way out of the sheet is gone there, and only there.
    $this->container->get('current_user')->setAccount($this->member);
    foreach ([$vote => FALSE, '/group/12/votes/3' => TRUE] as $path => $shown) {
      $html = (string) $this->container->get('http_kernel')->handle(Request::create($path))->getContent();
      $this->assertStringContainsString('What it does', $html);
      $this->assertSame($shown, str_contains($html, 'Back to the group'), $path);
      $this->assertSame($shown ? NULL : ['address' => "$vote", 'for' => 'vote'], $this->opened($html), $path);
    }
  }

  /**
   * A payment opens the same way, and only its own page does.
   */
  public function testAPaymentOpensInTheSheet(): void {
    $payment = '/group/12/treasury/transaction/7';
    $this->assertSame("$payment?sheet=1", $this->signInFirst("$payment?sheet=1&choice=approve&destination=/user/1"));
    foreach ([$payment, '/group/12/treasury/propose?sheet=1'] as $other) {
      $this->assertNull($this->signInFirst($other), $other);
    }
    $session = new Session(new MockArraySessionStorage());
    foreach (["$payment?sheet=1" => WayBack::FOR_PAYMENT, $payment => NULL] as $path => $expected) {
      $this->assertSame($expected, $this->sheet('/user/login?' . http_build_query(['destination' => $path]), $session), $path);
      $this->assertSame($expected, $this->sheet($path, $session), $path);
    }
    $this->container->get('current_user')->setAccount($this->member);
    foreach (["$payment?sheet=1" => FALSE, $payment => TRUE] as $path => $shown) {
      $html = (string) $this->container->get('http_kernel')->handle(Request::create($path))->getContent();
      $this->assertStringContainsString('What it does', $html);
      $this->assertSame($shown, str_contains($html, 'Back to the group'), $path);
      $this->assertSame($shown ? NULL : ['address' => "$payment?sheet=1", 'for' => 'payment'], $this->opened($html), $path);
    }
  }

  /**
   * Signing in to vote is not signing in to the app.
   */
  public function testSigningInToVoteIsNotSigningInToTheApp(): void {
    $ask = $this->ask(PhoneApp::CLIENT_ID);
    parse_str((string) parse_url($ask, PHP_URL_QUERY), $words);
    $vote = '/group/12/votes/3?' . http_build_query(['sheet' => '1'] + $words);
    $this->assertFalse($this->browser($vote)->has('localnodes_app_sign_in.way_back'), 'A vote leaves nothing behind.');

    // The two sign-in pages say different things, so neither stands in for
    // the other in a cache.
    $session = $this->browser($ask);
    foreach ([$ask => WayBack::FOR_APP, $vote => WayBack::FOR_VOTE, '/node/5' => NULL] as $to => $expected) {
      $this->assertSame($expected, $this->sheet('/user/login?' . http_build_query(['destination' => $to]), $session), $to);
    }
  }

  public function testRefreshingTheResultsStaysInTheSheet(): void {
    $form = [];
    $state = (new FormState())->setRedirect(WayBack::VOTE, ['group' => 12, 'governance_proposal' => 3], ['query' => ['refreshed' => '1']]);
    _localnodes_app_sign_in_stay_in_sheet($form, $state);
    $this->assertSame('/group/12/votes/3?sheet=1&refreshed=1', $state->getRedirect()->toString());
    $this->assertTrue($state->getIgnoreDestination());
  }

  public function testTurningItOffLeavesNoSignInBehind(): void {
    $this->signIn();
    localnodes_app_sign_in_uninstall(FALSE);
    $this->assertSame(0, (int) $this->container->get('entity_type.manager')->getStorage('oauth2_token')->getQuery()->accessCheck(FALSE)->condition('bundle', 'auth_code', '<>')->count()->execute());
    $this->assertNull(Oauth2Scope::load(PhoneApp::SCOPE));
  }

  /**
   * Signs the member in on a new phone, and answers with its tokens.
   */
  private function signIn(string $client = PhoneApp::CLIENT_ID, string $scope = PhoneApp::SCOPE): array {
    $server = $this->container->get('simple_oauth.server.authorization_server.factory')->get($this->client($client));
    $challenge = rtrim(strtr(base64_encode(hash('sha256', self::VERIFIER, TRUE)), '+/', '-_'), '=');
    $ask = $server->validateAuthorizationRequest((new ServerRequest('GET', '/oauth/authorize'))->withQueryParams([
      'response_type' => 'code',
      'client_id' => $client,
      'redirect_uri' => PhoneApp::REDIRECT,
      'scope' => $scope,
      'code_challenge' => $challenge,
      'code_challenge_method' => 'S256',
    ]));
    $user = new UserEntity();
    $user->setIdentifier($this->member->id());
    $ask->setUser($user);
    $ask->setAuthorizationApproved(TRUE);
    parse_str((string) parse_url($server->completeAuthorizationRequest($ask, new PsrResponse())->getHeaderLine('Location'), PHP_URL_QUERY), $back);
    $tokens = $this->token($client, ['grant_type' => 'authorization_code', 'redirect_uri' => PhoneApp::REDIRECT, 'code' => $back['code'], 'code_verifier' => self::VERIFIER]);
    $this->assertNotNull($tokens);
    return $tokens;
  }

  /**
   * The address the app opens.
   */
  private function ask(string $client, string $challenge = 'a'): string {
    return '/oauth/authorize?' . http_build_query([
      'response_type' => 'code',
      'client_id' => $client,
      'redirect_uri' => PhoneApp::REDIRECT,
      'scope' => PhoneApp::SCOPE,
      'state' => 'x&y',
      'code_challenge' => str_repeat($challenge, 43),
      'code_challenge_method' => 'S256',
    ]);
  }

  /**
   * Opens the app's address signed in: the page that asks.
   */
  private function question(Session $session, string $path): string {
    $request = Request::create($path);
    $request->setSession($session);
    $this->container->get('current_user')->setAccount($this->member);
    $response = $this->container->get('http_kernel')->handle($request);
    $this->container->get('current_user')->setAccount(new AnonymousUserSession());
    $this->assertSame(200, $response->getStatusCode());
    return (string) $response->getContent();
  }

  /**
   * What a page tells the browser tab to remember.
   */
  private function opened(string $html): ?array {
    preg_match('~data-drupal-selector="drupal-settings-json"[^>]*>(.*?)</script>~s', $html, $found);
    return Json::decode($found[1] ?? '{}')['localnodesAppOpened'] ?? NULL;
  }

  /**
   * Opens an address signed out: where signing in leads, or NULL without it.
   */
  private function signInFirst(string $path, string $method = 'GET'): ?string {
    $request = Request::create($path, $method);
    $request->setSession(new Session(new MockArraySessionStorage()));
    $location = $this->container->get('http_kernel')->handle($request)->headers->get('Location');
    parse_str((string) parse_url((string) $location, PHP_URL_QUERY), $query);
    if ($location) {
      $this->assertStringStartsWith('/user/login?', $location);
      $stored = $this->container->get('page_cache_kill_switch')->check(new Response(), $request);
      $this->assertSame(ResponsePolicyInterface::DENY, $stored, 'It is not kept for the next visitor.');
    }
    return $query['destination'] ?? NULL;
  }

  private function sheet(string $path, Session $session): ?string {
    $request = Request::create($path);
    $request->setSession($session);
    $request->attributes->add($this->container->get('router.no_access_checks')->matchRequest($request));
    $stack = $this->container->get('request_stack');
    $stack->push($request);
    $for = $this->container->get('localnodes_app_sign_in.way_back')->sheet($request);
    $this->assertSame($for ?? 'none', $this->container->get('cache_context.localnodes_app_sheet')->getContext());
    $stack->pop();
    return $for;
  }

  private function refresh(array $tokens, string $client = PhoneApp::CLIENT_ID): ?array {
    return $this->token($client, ['grant_type' => 'refresh_token', 'refresh_token' => $tokens['refresh_token']]);
  }

  private function token(string $client, array $body): ?array {
    $response = $this->send(Request::create('/oauth/token', 'POST', ['client_id' => $client] + $body));
    return $response->getStatusCode() === 200 ? Json::decode($response->getContent()) : NULL;
  }

  private function signOut(mixed $token): int {
    return $this->send(Request::create('/api/app/v1/sign-out', 'POST', content: Json::encode(['refreshToken' => $token])))->getStatusCode();
  }

  private function get(string $path, array $tokens): Response {
    return $this->send(Request::create($path), $tokens);
  }

  private function send(Request $request, ?array $tokens = NULL): Response {
    if ($tokens) {
      $request->headers->set('Authorization', 'Bearer ' . $tokens['access_token']);
    }
    $response = $this->container->get('http_kernel')->handle($request);
    $this->container->get('current_user')->setAccount(new AnonymousUserSession());
    return $response;
  }

  private function assertRefused(Response $response, string $what): void {
    $this->assertSame([403, '{"error":"not-allowed"}'], [$response->getStatusCode(), $response->getContent()], $what);
  }

  /**
   * Asks for JSON, because the HTML error page upsets the next request here.
   */
  private function assertEnded(array $tokens): void {
    $this->assertSame(401, $this->get('/api/app/v1/me?_format=json', $tokens)->getStatusCode());
  }

  /**
   * Opens a page signed out, and answers with that browser's session.
   */
  private function browser(string $path, ?Session $session = NULL): Session {
    $request = Request::create($path);
    $request->setSession($session ?? new Session(new MockArraySessionStorage()));
    // As a browser that comes back.
    $request->cookies->set($request->getSession()->getName(), 'x');
    $this->container->get('http_kernel')->handle($request);
    return $request->getSession();
  }

  /**
   * Signs the member in on a route, and answers where the site sends them.
   */
  private function landing(Session $session, string $route, ?string $destination = NULL, ?string $page = NULL): ?string {
    $request = Request::create('/sign-in', 'GET', $destination ? ['destination' => $destination] : []);
    $request->setSession($session);
    $request->headers->set('referer', $page);
    $request->attributes->set(RouteObjectInterface::ROUTE_NAME, $route);
    $request->attributes->set(RouteObjectInterface::ROUTE_OBJECT, new Route('/sign-in'));
    $stack = $this->container->get('request_stack');
    $stack->push($request);
    $from_app = $session->has('localnodes_app_sign_in.way_back');
    user_login_finalize($this->member);
    $went_back = $from_app && !$session->has('localnodes_app_sign_in.way_back');
    $this->assertSame($went_back, $request->attributes->has(InviteLanding::GO_ON));
    $button = $this->container->get('localnodes_platform.invite_landing')->walletRedirect($this->member, $request);
    $stack->pop();
    $this->container->get('current_user')->setAccount(new AnonymousUserSession());
    return $route === 'siwe_login.verify' ? $button : $request->query->get('destination');
  }

  private function client(string $id): Consumer {
    $found = $this->container->get('entity_type.manager')->getStorage('consumer')->loadByProperties(['client_id' => $id]);
    return reset($found);
  }

}

/**
 * A vote's and a payment's page for members. The vote has an alias too.
 */
final class GroupPagesForTest extends RouteSubscriberBase implements InboundPathProcessorInterface {

  protected function alterRoutes(RouteCollection $collection): void {
    $collection->add(WayBack::VOTE, new Route('/group/{group}/votes/{governance_proposal}', [
      '_controller' => self::class . '::page',
      '_title' => 'A vote',
    ], ['_user_is_logged_in' => 'TRUE', 'group' => '\d+', 'governance_proposal' => '\d+']));
    foreach ([WayBack::PAYMENT => '/{safe_transaction}', 'test.propose' => NULL] as $name => $end) {
      $collection->add($name, new Route('/group/{group}/treasury/' . ($end ? "transaction$end" : 'propose'), [
        '_controller' => self::class . '::page',
        '_title' => 'A payment',
      ], ['_user_is_logged_in' => 'TRUE']));
    }
  }

  public static function page(): array {
    return ['back' => ['#markup' => 'Back to the group'], 'what' => ['#markup' => 'What it does']];
  }

  public function processInbound($path, Request $request): string {
    return $path === '/the-garden' ? '/group/12/votes/3' : $path;
  }

}
