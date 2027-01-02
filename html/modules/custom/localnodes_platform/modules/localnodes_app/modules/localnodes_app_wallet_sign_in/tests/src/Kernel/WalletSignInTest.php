<?php

declare(strict_types=1);

namespace Drupal\Tests\localnodes_app_wallet_sign_in\Kernel;

use Drupal\Component\Serialization\Json;
use Drupal\Core\Session\AnonymousUserSession;
use Drupal\field\Entity\FieldConfig;
use Drupal\field\Entity\FieldStorageConfig;
use Drupal\localnodes_app_sign_in\PhoneApp;
use Drupal\localnodes_app_wallet_sign_in\Controller\WalletSignIn;
use Drupal\Tests\siwe_login\Traits\SiweTestTrait;
use Drupal\Tests\social_ai_indexing\Kernel\GroupAccessKernelTestBase;
use Drupal\symfony_mailer\Address;
use Drupal\symfony_mailer\EmailInterface;
use Drupal\user\Entity\User;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Signing in with the wallet inside the phone app.
 *
 * @group localnodes_app
 * @group localnodes_web3
 */
final class WalletSignInTest extends GroupAccessKernelTestBase {

  use SiweTestTrait;

  protected static $modules = [
    'address', 'block', 'consumers', 'localnodes_app', 'localnodes_app_sign_in', 'localnodes_app_wallet_sign_in', 'localnodes_platform',
    'localnodes_web3', 'profile', 'role_delegation', 'serialization', 'simple_oauth', 'siwe_login', 'social_event', 'social_event_managers', 'social_user',
  ];

  private const VERIFIER = 'a-verifier-of-at-least-forty-three-characters-0123';

  private const DOMAIN = 'garden.example';

  protected function setUp(): void {
    parent::setUp();
    $this->installEntitySchema('consumer');
    $this->installEntitySchema('oauth2_token');
    $this->installEntitySchema('profile');
    $this->installConfig(['simple_oauth', 'localnodes_app_sign_in', 'siwe_login']);
    if (!FieldStorageConfig::loadByName('user', 'field_ethereum_address')) {
      FieldStorageConfig::create(['field_name' => 'field_ethereum_address', 'entity_type' => 'user', 'type' => 'string', 'settings' => ['max_length' => 42]])->save();
      FieldConfig::create(['field_name' => 'field_ethereum_address', 'entity_type' => 'user', 'bundle' => 'user'])->save();
    }
    $this->container->get('module_handler')->loadInclude('localnodes_app_sign_in', 'install');
    localnodes_app_sign_in_install(FALSE);
    // Open Social's own default: a new account is verified at once.
    $this->config('social_user.settings')->set('verified_immediately', TRUE)->save();
    $this->config('system.site')->set('name', 'The Garden')->save();
    $this->config('siwe_login.settings')->set('expected_domain', self::DOMAIN)->set('chain_ids', [11155111])->save();
    $this->container->get('router.builder')->rebuild();
    $this->container->get('current_user')->setAccount(new AnonymousUserSession());
  }

  /**
   * {@inheritdoc}
   */
  protected function setUpFilesystem(): void {
    parent::setUpFilesystem();
    mkdir($this->siteDirectory . '/private');
    $this->setSetting('file_private_path', $this->siteDirectory . '/private');
  }

  public function testAMemberSignsInWithOneSignature(): void {
    $this->assertSame([200, ['wallet' => TRUE, 'name' => 'The Garden']], $this->call('GET', ''));
    $member = $this->walletMember();
    $signed = $this->signed();
    $answer = $this->call('POST', '', $signed);
    $this->assertSame(200, $answer[0], Json::encode($answer));
    $this->assertSame(['code', 'emailTicket'], array_keys($answer[1]));
    $this->assertNull($this->token($answer[1]['code'], str_repeat('x', 50)), 'Only the phone that started can swap the code.');

    $token = $this->token($this->call('POST', '', $this->signed())[1]['code']);
    $me = Request::create('/api/app/v1/me');
    $me->headers->set('Authorization', 'Bearer ' . $token['access_token']);
    $this->assertSame($member->getAccountName(), Json::decode($this->send($me)->getContent())['name']);
    $this->assertGreaterThan(0, (int) User::load($member->id())->getLastLoginTime());
    $this->assertRefused('expired', $this->call('POST', '', $signed), 'A signature works once.');
  }

  public function testANewPersonIsAskedFirst(): void {
    $before = $this->accounts();
    $answer = $this->call('POST', '', $this->signed());
    $this->assertRefused('new', $answer);
    $this->assertSame($before, $this->accounts(), 'Nothing is made before they say yes.');

    $join = ['ticket' => $answer[1]['ticket']];
    $code = $this->call('POST', '/join', $join);
    $this->assertSame(200, $code[0], Json::encode($code));
    $this->assertNotNull($this->token($code[1]['code']));
    $this->assertSame($before + 1, $this->accounts());
    $this->assertRefused('expired', $this->call('POST', '/join', $join), 'A ticket works once.');
    $this->assertRefused('expired', $this->call('POST', '/join', ['ticket' => 'made up']));
    $this->assertSame(200, $this->call('POST', '', $this->signed())[0], 'From now on they are known.');
  }

  /**
   * Only the exact message the app writes, signed by its wallet, counts.
   */
  public function testAnyOtherMessageIsRefused(): void {
    $this->walletMember();
    // Few wrong tries are allowed; here it is about why each is wrong.
    $this->config('siwe_login.settings')->set('flood.verify_address_limit', 100)->save();
    $other = str_repeat('1', 64);
    foreach ([
      'statement' => 'Sign in',
      'domain' => 'evil.example',
      'uri' => 'https://' . self::DOMAIN . '/else',
      'scheme' => 'https',
      'requestId' => 'x',
      'resources' => ['https://x.example'],
      'notBefore' => gmdate('Y-m-d\TH:i:s\Z', time() - 60),
      'chainId' => 1,
      'address' => $this->testAddress($other),
    ] as $field => $value) {
      $this->assertRefused('refused', $this->call('POST', '', $this->signed([$field => $value])), $field);
    }
    $signed = $this->signed();
    $signed['signature'] = $this->signMessage($signed['message'], $other);
    $this->assertRefused('refused', $this->call('POST', '', $signed), 'another signer');
  }

  /**
   * The site's own sign-in and the phone's never accept each other's nonce.
   */
  public function testNoncesDoNotCross(): void {
    $start = $this->start();
    $site = $this->container->get('siwe_login.nonce_store');
    try {
      $site->consume($start['nonce'], $this->testAddress());
      $this->fail('The site took a phone nonce.');
    }
    catch (\Exception $e) {
      $this->assertStringContainsString('nonce', $e->getMessage());
    }
    $this->assertRefused('expired', $this->call('POST', '', $this->signed(['nonce' => str_repeat('a', 32)])));
  }

  public function testWhoIsTurnedAway(): void {
    $member = $this->walletMember();
    $member->block()->save();
    $this->assertRefused('blocked', $this->call('POST', '', $this->signed()));
    $member->activate()->save();

    $member->removeRole('verified')->save();
    $this->assertRefused('waiting', $this->call('POST', '', $this->signed()));
    $member->addRole('verified')->save();

    $this->config('siwe_login.settings')->set('require_email_verification', TRUE)->save();
    $this->container->set('siwe_login.auth_service', NULL);
    $this->assertRefused('email-needed', $this->call('POST', '', $this->signed()));
    $member->delete();
    $before = $this->accounts();
    $this->assertRefused('email-needed', $this->call('POST', '', $this->signed()));
    $this->assertSame($before, $this->accounts());
  }

  /**
   * The app's wallet opens on an empty page of this site.
   */
  public function testTheWalletsPage(): void {
    $page = $this->send(Request::create('/app-wallet'));
    $this->assertSame(200, $page->getStatusCode());
    $this->assertStringStartsWith('<!DOCTYPE html>', $page->getContent());
    $this->assertStringContainsString('<body></body>', $page->getContent());
    $this->assertStringContainsString('<meta name="app-wallet" content="1">', $page->getContent());
    $this->assertStringNotContainsString('<script', $page->getContent());
    $this->assertSame([], $page->headers->getCookies());
    $this->assertSame("default-src 'none'; frame-src https://waap.xyz; style-src 'unsafe-inline'; base-uri 'none'; form-action 'none'; frame-ancestors 'none'", $page->headers->get('Content-Security-Policy'));
    $this->assertTrue($page->headers->hasCacheControlDirective('no-store'));
    $this->assertSame('strict-origin', $page->headers->get('Referrer-Policy'));
    $this->assertSame('DENY', $page->headers->get('X-Frame-Options'));
    $this->assertFalse($page->headers->has('Permissions-Policy'));
  }

  /**
   * The wallet's email: asked for once, with a ticket only a signature gives.
   */
  public function testTheWalletsEmail(): void {
    $member = $this->walletMember();
    $member->setEmail('0xabc@ethereum.local')->save();
    $shared = $this->container->get('localnodes_web3.shared_email');
    $answer = $this->call('POST', '', $this->signed())[1];
    $this->assertSame(['code', 'emailTicket'], array_keys($answer));
    $this->assertRefused('expired', $this->call('POST', '/email', ['ticket' => $answer['code'], 'email' => 'ana@garden.org']));
    $give = ['ticket' => $answer['emailTicket'], 'email' => 'ana@garden.org'];
    $this->assertSame([200, ['done' => TRUE]], $this->call('POST', '/email', $give));
    $this->assertSame('ana@garden.org', $shared->of(User::load($member->id())));
    $this->assertSame('0xabc@ethereum.local', User::load($member->id())->getEmail(), 'It is not the account\'s own email.');
    $this->assertRefused('expired', $this->call('POST', '/email', $give), 'A ticket works once.');

    // Notifications to the made-up address go to the shared one. Core's
    // password mail does not: its link opens the account.
    $mail = $this->createMock(EmailInterface::class);
    $mail->method('getType')->willReturn('user');
    $mail->expects($this->never())->method('setAddress');
    $shared->redirect($mail);
    $mail = $this->createMock(EmailInterface::class);
    $mail->method('getType')->willReturn('activity_send_email');
    $mail->method('getTo')->willReturn([new Address('0xabc@ethereum.local', 'Ana'), new Address('bo@garden.org')]);
    $mail->expects($this->once())->method('setAddress')->with('to', $this->callback(static fn (array $to): bool => array_map(static fn ($address) => $address->getEmail(), $to) === ['ana@garden.org', 'bo@garden.org']), TRUE);
    $shared->redirect($mail);
    $this->assertSame(400, $this->call('POST', '/email', ['ticket' => 'x'])[0]);
    $this->assertSame(['code'], array_keys($this->call('POST', '', $this->signed())[1]), 'Asked once.');
  }

  public function testBadRequests(): void {
    $address = $this->testAddress();
    foreach ([[], ['address' => $address], ['address' => 'x', 'challenge' => $this->challenge()], ['address' => $address, 'challenge' => 'short'], ['address' => [$address], 'challenge' => $this->challenge()]] as $body) {
      $this->assertSame([400, ['error' => 'bad-request']], $this->call('POST', '/start', $body));
    }
    $this->assertSame(400, $this->call('POST', '', ['message' => 'x'])[0]);
    $this->assertSame(400, $this->call('POST', '/join', [])[0]);
  }

  public function testGuessingIsLimited(): void {
    for ($i = 0; $i < 5; $i++) {
      $this->assertRefused('refused', $this->call('POST', '', $this->signed(['statement' => 'x'])));
    }
    $this->assertSame([429, ['error' => 'refused', 'reason' => 'busy']], $this->call('POST', '', $this->signed()));
  }

  private function walletMember(): User {
    return $this->container->get('siwe_login.user_manager')->findOrCreateUser($this->testAddress());
  }

  private function accounts(): int {
    return count(User::loadMultiple());
  }

  private function challenge(): string {
    return rtrim(strtr(base64_encode(hash('sha256', self::VERIFIER, TRUE)), '+/', '-_'), '=');
  }

  private function start(): array {
    [$status, $start] = $this->call('POST', '/start', ['address' => strtolower($this->testAddress()), 'challenge' => $this->challenge()]);
    $this->assertSame(200, $status);
    $this->assertSame($this->testAddress(), $start['address']);
    return $start;
  }

  /**
   * What the app sends after the wallet signed.
   */
  private function signed(array $change = []): array {
    $start = $this->start();
    $message = $this->buildSiweMessage($change + $start + [
      'domain' => self::DOMAIN,
      'uri' => 'https://' . self::DOMAIN,
      'statement' => WalletSignIn::STATEMENT,
    ]);
    return ['message' => $message, 'signature' => $this->signMessage($message)];
  }

  private function assertRefused(string $reason, array $answer, string $why = ''): void {
    $this->assertSame([409, 'refused', $reason], [$answer[0], $answer[1]['error'] ?? NULL, $answer[1]['reason'] ?? NULL], $why);
  }

  private function token(string $code, string $verifier = self::VERIFIER): ?array {
    $response = $this->send(Request::create('/oauth/token', 'POST', [
      'client_id' => PhoneApp::CLIENT_ID,
      'grant_type' => 'authorization_code',
      'redirect_uri' => PhoneApp::REDIRECT,
      'code' => $code,
      'code_verifier' => $verifier,
    ]));
    return $response->getStatusCode() === 200 ? Json::decode($response->getContent()) : NULL;
  }

  /**
   * @return array{0: int, 1: array}
   *   The status and the answer.
   */
  private function call(string $method, string $path, array $body = []): array {
    $response = $this->send(Request::create('/api/app/v1/sign-in' . $path, $method, content: $method === 'POST' ? Json::encode($body) : NULL));
    $this->assertSame([], $response->headers->getCookies(), 'No browser session is made.');
    return [$response->getStatusCode(), Json::decode($response->getContent())];
  }

  private function send(Request $request): Response {
    $this->container->get('current_user')->setAccount(new AnonymousUserSession());
    return $this->container->get('http_kernel')->handle($request);
  }

}
