<?php

declare(strict_types=1);

namespace Drupal\localnodes_app_wallet_sign_in\Controller;

use Drupal\Component\Serialization\Json;
use Drupal\Core\Controller\ControllerBase;
use Drupal\localnodes_app_sign_in\PhoneApp;
use Drupal\localnodes_app_wallet_sign_in\EmailTickets;
use Drupal\localnodes_app_wallet_sign_in\JoinTickets;
use Drupal\localnodes_app_wallet_sign_in\PhoneNonces;
use Drupal\localnodes_platform\FirstLanding;
use Drupal\localnodes_web3\EmailLink;
use Drupal\localnodes_web3\SharedEmail;
use Drupal\simple_oauth\Entities\UserEntity;
use Drupal\simple_oauth\Server\AuthorizationServerFactoryInterface;
use Drupal\siwe_login\Exception\InvalidSiweMessageException;
use Drupal\siwe_login\Service\SiweAuthService;
use Drupal\siwe_login\Service\SiweFloodControl;
use Drupal\siwe_login\Service\SiweMessageValidator;
use Drupal\siwe_login\Siwe\ChainIds;
use Drupal\siwe_login\Siwe\SiweMessage;
use Drupal\siwe_login\Siwe\SiweMessageParser;
use Drupal\siwe_login\Siwe\VerifiedSiweLogin;
use Drupal\user\UserInterface;
use GuzzleHttp\Psr7\Response as PsrResponse;
use GuzzleHttp\Psr7\ServerRequest;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;

/**
 * Signs a person in to the phone app with the wallet inside the app.
 *
 * The signed sentence is the consent that the "Continue as" page asks for on
 * the browser's way in. That page guards against another app picking up the
 * code from a browser that is already signed in. Here no browser session is
 * used, the code goes only to whoever sent the signature, and only the phone
 * that started can swap it.
 */
final class WalletSignIn extends ControllerBase {

  /**
   * What the person signs, word for word.
   */
  public const STATEMENT = 'Sign in to the LocalNodes app. It can show your groups and act for you there. Votes and payments always ask your wallet again.';

  public function __construct(
    private readonly PhoneNonces $nonces,
    private readonly JoinTickets $tickets,
    private readonly SiweMessageValidator $validator,
    private readonly SiweMessageParser $parser,
    private readonly SiweAuthService $wallets,
    private readonly SiweFloodControl $floodControl,
    private readonly AuthorizationServerFactoryInterface $servers,
    private readonly FirstLanding $firstLanding,
    private readonly EmailTickets $emailTickets,
    private readonly SharedEmail $sharedEmail,
  ) {}

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container): self {
    return new self(
      $container->get('localnodes_app_wallet_sign_in.nonces'),
      $container->get('localnodes_app_wallet_sign_in.tickets'),
      $container->get('localnodes_app_wallet_sign_in.validator'),
      $container->get('siwe_login.message_parser'),
      $container->get('siwe_login.auth_service'),
      $container->get('siwe_login.flood_control'),
      $container->get('simple_oauth.server.authorization_server.factory'),
      $container->get('localnodes_platform.first_landing'),
      $container->get('localnodes_app_wallet_sign_in.email_tickets'),
      $container->get('localnodes_web3.shared_email'),
    );
  }

  /**
   * Tells the app that it can sign people in here, and where "here" is.
   */
  public function offered(): JsonResponse {
    return $this->json(['wallet' => TRUE, 'name' => (string) $this->config('system.site')->get('name')]);
  }

  /**
   * Gives a wallet what it has to sign.
   */
  public function start(Request $request): JsonResponse {
    $ip = (string) $request->getClientIp();
    if ($this->floodControl->nonceBlockedFor($ip) !== NULL) {
      return $this->refuse('busy', 429);
    }
    $this->floodControl->registerNonce($ip);

    $body = Json::decode($request->getContent());
    $address = is_array($body) ? ($body['address'] ?? NULL) : NULL;
    $challenge = is_array($body) ? ($body['challenge'] ?? NULL) : NULL;
    if (!is_string($address) || !preg_match('/^0x[0-9a-fA-F]{40}$/D', $address)
      || !is_string($challenge) || !preg_match('/^[A-Za-z0-9_-]{43}$/D', $challenge)
      || !$this->currentUser()->isAnonymous()) {
      return $this->json(['error' => 'bad-request'], 400);
    }
    $nonce = $this->nonces->issueTo($address, $challenge);
    return $this->json([
      'nonce' => $nonce['nonce'],
      'address' => SiweMessageParser::toChecksumAddress($address),
      'chainId' => ChainIds::fromConfig($this->config('siwe_login.settings'))[0],
      'issuedAt' => gmdate('Y-m-d\TH:i:s\Z', $nonce['issued']),
      'expirationTime' => gmdate('Y-m-d\TH:i:s\Z', $nonce['expires']),
    ]);
  }

  /**
   * Takes the signed message and answers with a code for /oauth/token.
   */
  public function finish(Request $request): JsonResponse {
    $body = Json::decode($request->getContent());
    $message = is_array($body) ? ($body['message'] ?? NULL) : NULL;
    $signature = is_array($body) ? ($body['signature'] ?? NULL) : NULL;
    if (!is_string($message) || !is_string($signature) || !$this->currentUser()->isAnonymous()) {
      return $this->json(['error' => 'bad-request'], 400);
    }
    $signed = $this->read($message);
    $ip = (string) $request->getClientIp();
    if ($this->floodControl->verifyBlockedFor($ip, $signed?->address) !== NULL) {
      return $this->refuse('busy', 429);
    }
    if ($signed && !$this->nonces->waits($signed->nonce)) {
      $this->floodControl->registerVerifyFailure($ip, NULL);
      return $this->refuse('expired');
    }
    try {
      if (!$signed || !$this->isOurs($signed)) {
        throw new InvalidSiweMessageException('Not the phone app\'s message');
      }
      $login = $this->validator->validateMessage($message, $signature, PhoneNonces::PURPOSE);
    }
    catch (\Exception $e) {
      $this->getLogger('localnodes_app_wallet_sign_in')->notice('Phone sign-in refused: @reason', ['@reason' => $e->getMessage()]);
      $this->floodControl->registerVerifyFailure($ip, $signed?->address);
      return $this->refuse('refused');
    }
    $this->floodControl->clearVerifyFailures($ip, $login->address);

    $user = $this->wallets->getUserManager()->findUserByAddress($login->address);
    if ($user) {
      return $this->enter($login, $this->nonces->challenge());
    }
    // Only said to someone who proved the wallet is theirs. Nothing is made.
    return $this->needsAPage(NULL)
      ? $this->refuse('email-needed')
      : $this->json(['error' => 'refused', 'reason' => 'new', 'ticket' => $this->tickets->give($login, $this->nonces->challenge())], 409);
  }

  /**
   * Makes the account, once the person said in the app that they join.
   */
  public function join(Request $request): JsonResponse {
    $body = Json::decode($request->getContent());
    $ticket = is_array($body) ? ($body['ticket'] ?? NULL) : NULL;
    if (!is_string($ticket) || !$this->currentUser()->isAnonymous()) {
      return $this->json(['error' => 'bad-request'], 400);
    }
    $ip = (string) $request->getClientIp();
    if ($this->floodControl->verifyBlockedFor($ip, NULL) !== NULL) {
      return $this->refuse('busy', 429);
    }
    $kept = $this->tickets->take($ticket);
    if (!$kept) {
      $this->floodControl->registerVerifyFailure($ip, NULL);
      return $this->refuse('expired');
    }
    return $this->enter(...$kept);
  }

  /**
   * Takes the email the wallet shared. Never says whether it was kept.
   */
  public function email(Request $request): JsonResponse {
    $body = Json::decode($request->getContent());
    $ticket = is_array($body) ? ($body['ticket'] ?? NULL) : NULL;
    $email = is_array($body) ? ($body['email'] ?? NULL) : NULL;
    if (!is_string($ticket) || !is_string($email) || !$this->currentUser()->isAnonymous()) {
      return $this->json(['error' => 'bad-request'], 400);
    }
    $ip = (string) $request->getClientIp();
    if ($this->floodControl->verifyBlockedFor($ip, NULL) !== NULL) {
      return $this->refuse('busy', 429);
    }
    $uid = $this->emailTickets->take($ticket);
    if ($uid === NULL) {
      $this->floodControl->registerVerifyFailure($ip, NULL);
      return $this->refuse('expired');
    }
    $user = $this->entityTypeManager()->getStorage('user')->loadUnchanged($uid);
    if ($user instanceof UserInterface && $user->isActive()) {
      $this->sharedEmail->share($user, $email);
    }
    return $this->json(['done' => TRUE]);
  }

  /**
   * Signs in the wallet's account, made now if there is none.
   */
  private function enter(VerifiedSiweLogin $login, string $challenge): JsonResponse {
    $user = $this->wallets->getUserManager()->findUserByAddress($login->address);
    if ($user && !$user->isActive()) {
      return $this->refuse('blocked');
    }
    if ($this->needsAPage($user)) {
      return $this->refuse('email-needed');
    }
    $user = $this->wallets->authenticate($login)['user'];
    // Read again: what runs at a new account's first save may give it roles.
    $user = $user ? $this->entityTypeManager()->getStorage('user')->loadUnchanged($user->id()) : NULL;
    if (!$user instanceof UserInterface || !$user->isActive()) {
      return $this->refuse('refused');
    }
    // The same permission the browser's way in asks for.
    if (!$user->hasPermission('grant simple_oauth codes')) {
      return $this->refuse('waiting');
    }
    $code = $this->code($user, $challenge);
    $this->signedIn($user);
    return $this->json(['code' => $code] + ($this->sharedEmail->ask($user) ? ['emailTicket' => $this->emailTickets->give((int) $user->id())] : []));
  }

  private function read(string $message): ?SiweMessage {
    try {
      return $this->parser->parse($message);
    }
    catch (InvalidSiweMessageException) {
      return NULL;
    }
  }

  /**
   * Whether it is exactly the message the app writes.
   *
   * Which domain, times and signer are right is the validator's to check.
   */
  private function isOurs(SiweMessage $signed): bool {
    return $signed->statement === self::STATEMENT
      && $signed->scheme === NULL
      && $signed->uri === 'https://' . $signed->domain
      && $signed->notBefore === NULL
      && $signed->requestId === NULL
      && $signed->resources === [];
  }

  /**
   * Whether this site first asks the person something on a page of its own.
   *
   * As siwe_login decides it for the browser.
   */
  private function needsAPage(?UserInterface $user): bool {
    return ($this->wallets->isEmailVerificationRequired() && (!$user || !EmailLink::canReceive($user)))
      || ($this->wallets->isEnsOrUsernameRequired() && (!$user || $this->wallets->getUserManager()->isGeneratedUsername($user->getAccountName())));
  }

  /**
   * An ordinary code, tied to the phone that started.
   */
  private function code(UserInterface $user, string $challenge): string {
    $clients = $this->entityTypeManager()->getStorage('consumer')->loadByProperties(['client_id' => PhoneApp::CLIENT_ID]);
    $server = $this->servers->get(reset($clients));
    $ask = $server->validateAuthorizationRequest((new ServerRequest('GET', '/oauth/authorize'))->withQueryParams([
      'response_type' => 'code',
      'client_id' => PhoneApp::CLIENT_ID,
      'redirect_uri' => PhoneApp::REDIRECT,
      'scope' => PhoneApp::SCOPE,
      'code_challenge' => $challenge,
      'code_challenge_method' => 'S256',
    ]));
    $person = new UserEntity();
    $person->setIdentifier($user->id());
    $ask->setUser($person);
    $ask->setAuthorizationApproved(TRUE);
    parse_str((string) parse_url($server->completeAuthorizationRequest($ask, new PsrResponse())->getHeaderLine('Location'), PHP_URL_QUERY), $back);
    return $back['code'];
  }

  /**
   * What a sign-in on the site does, without making a browser session.
   */
  private function signedIn(UserInterface $user): void {
    $user->setLastLoginTime(\Drupal::time()->getRequestTime());
    $this->entityTypeManager()->getStorage('user')->updateLastLoginTimestamp($user);
    // Joins the community-wide group, and spends the first landing, so a later
    // visit to the site is not taken for the first.
    $this->firstLanding->landOnce($user);
    $this->getLogger('localnodes_app_wallet_sign_in')->info('Phone sign-in by uid @uid.', ['@uid' => $user->id()]);
  }

  private function refuse(string $reason, int $status = 409): JsonResponse {
    return $this->json(['error' => 'refused', 'reason' => $reason], $status);
  }

  private function json(array $data, int $status = 200): JsonResponse {
    return new JsonResponse($data, $status, ['Cache-Control' => 'private, no-store']);
  }

}
