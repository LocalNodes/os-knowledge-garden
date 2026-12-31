<?php

declare(strict_types=1);

namespace Drupal\localnodes_app_sign_in;

use Drupal\Component\Datetime\TimeInterface;
use Drupal\Component\Utility\UrlHelper;
use Drupal\Core\Path\PathValidatorInterface;
use Drupal\Core\Routing\LocalRedirectResponse;
use Drupal\Core\Routing\RouteMatchInterface;
use Drupal\Core\Session\AccountInterface;
use Drupal\Core\Url;
use Drupal\localnodes_platform\InviteLanding;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\Event\ViewEvent;
use Symfony\Component\HttpKernel\KernelEvents;

/**
 * Takes someone who came from the app back to it once they have signed in.
 *
 * The way back is in the sign-in page's address. A new member leaves that page
 * to confirm an email and choose a name, and loses it. So the session keeps it
 * too.
 *
 * The app's sign-in page says what the person agrees to, so signing in on that
 * very page is the agreement: the question is not asked again on a page of its
 * own. Everyone else is asked, because any app can claim the address that
 * localnodes:// leads to: someone who was signed in already, and someone who
 * finished signing in on another page, such as a new member's name step.
 */
final class WayBack implements EventSubscriberInterface {

  public const AUTHORIZE = 'oauth2_token.authorize';

  /**
   * A vote's own page, which the app opens for the wallet's approval.
   */
  public const VOTE = 'safe_governance_group.proposal';

  /**
   * What the sheet is open for.
   */
  public const FOR_APP = 'app';

  public const FOR_VOTE = 'vote';

  private const KEY = 'localnodes_app_sign_in.way_back';

  private const AGREED = 'localnodes_app_sign_in.agreed';

  /**
   * How long joining may take, in seconds.
   */
  private const KEEP = 3600;

  /**
   * How long after signing in the agreement holds, in seconds.
   */
  private const AGREED_KEEP = 300;

  /**
   * What Drupal finds at a path, for this request.
   *
   * @var array<string, \Drupal\Core\Url|false>
   */
  private array $votes = [];

  public function __construct(
    private readonly AccountInterface $currentUser,
    private readonly RouteMatchInterface $routeMatch,
    private readonly TimeInterface $time,
    private readonly PathValidatorInterface $paths,
  ) {}

  /**
   * {@inheritdoc}
   */
  public static function getSubscribedEvents(): array {
    // After routing (32), before the page cache (27).
    // Someone signed out must not be refused a vote first, so that is earlier.
    return [
      KernelEvents::REQUEST => [['toSignInForVote', 33], ['onRequest', 30]],
      // Before Drupal renders the page.
      KernelEvents::VIEW => ['onVotePage', 10],
    ];
  }

  /**
   * Sends the app's request to the sign-in page, and keeps it meanwhile.
   */
  public function onRequest(RequestEvent $event): void {
    $request = $event->getRequest();
    if (!$event->isMainRequest() || !$request->hasSession() || !$this->currentUser->isAnonymous()) {
      return;
    }
    $route = $this->routeMatch->getRouteName();
    if ($route === self::AUTHORIZE && self::isFromApp($request->query->all())) {
      $address = self::path(self::AUTHORIZE, [], $request->query->all());
      $request->getSession()->set(self::KEY, ['address' => $address, 'time' => $this->time->getRequestTime()]);
      $event->setResponse(new LocalRedirectResponse(Url::fromRoute('user.login', [], ['query' => ['destination' => $address]])->toString()));
    }
    // The plain sign-in page means they are no longer coming from the app.
    elseif ($route === 'user.login' && !$request->query->has('destination') && !$request->query->has('manager') && $request->hasPreviousSession()) {
      $request->getSession()->remove(self::KEY);
    }
  }

  /**
   * Has someone who opens a vote from the app sign in first, in the same sheet.
   */
  public function toSignInForVote(RequestEvent $event): void {
    $request = $event->getRequest();
    if (!$event->isMainRequest() || !$request->isMethodCacheable() || !$this->currentUser->isAnonymous()) {
      return;
    }
    $address = $this->voteAddress($request->getPathInfo(), $request->query->all());
    if ($address === NULL) {
      return;
    }
    // Drupal would send them to a destination in this address instead.
    $request->query->remove('destination');
    $event->setResponse(new LocalRedirectResponse(Url::fromRoute('user.login', [], ['query' => ['destination' => $address]])->toString()));
  }

  /**
   * Takes the page's way back to the group's list out of the app's sheet.
   */
  public function onVotePage(ViewEvent $event): void {
    $page = $event->getControllerResult();
    if (is_array($page) && isset($page['back']) && $this->routeMatch->getRouteName() === self::VOTE && $this->sheet($event->getRequest()) !== NULL) {
      $page['back']['#access'] = FALSE;
      $event->setControllerResult($page);
    }
  }

  /**
   * After a sign-in: goes back to the app's request, unless the address says.
   */
  public function afterSignIn(Request $request): void {
    $kept = $this->address($request);
    $agreed = $this->agreedOn($request);
    if ($request->hasSession()) {
      $request->getSession()->remove(self::KEY);
      $request->getSession()->remove(self::AGREED);
    }
    if ($agreed !== NULL) {
      $request->getSession()->set(self::AGREED, ['challenge' => $agreed, 'time' => $this->time->getRequestTime()]);
    }
    $here = in_array($this->routeMatch->getRouteName(), InviteLanding::ADDRESS_ROUTES, TRUE);
    if ($kept !== NULL && $here && !$request->query->has('destination')) {
      $request->query->set('destination', $kept);
    }
  }

  /**
   * The app's request that the page they signed in on asked about, or NULL.
   *
   * That page is known by its own address alone: the sign-in page leading to
   * the app's request always shows what the app may do (see sheet()), and no
   * other page counts, whatever else this browser has open.
   */
  private function agreedOn(Request $request): ?string {
    if (!$request->hasSession()) {
      return NULL;
    }
    if ($this->routeMatch->getRouteName() === 'user.login') {
      return self::challenge($request->query->all()['destination'] ?? NULL);
    }
    // The sign-in button posts from the page it is on.
    $page = (string) $request->headers->get('referer', '');
    $login = $request->getSchemeAndHttpHost() . self::path('user.login');
    if ($this->routeMatch->getRouteName() !== 'siwe_login.verify' || strtok($page, '?') !== $login) {
      return NULL;
    }
    return self::challenge(UrlHelper::parse($page)['query']['destination'] ?? NULL);
  }

  /**
   * Whether the person agreed to this very request by signing in. Once only.
   */
  public function agreed(Request $request): bool {
    $agreed = $request->hasSession() ? $request->getSession()->remove(self::AGREED) : NULL;
    return is_array($agreed)
      && $this->time->getRequestTime() - $agreed['time'] <= self::AGREED_KEEP
      && $agreed['challenge'] === ($request->query->all()['code_challenge'] ?? NULL);
  }

  /**
   * What the app's sheet is open for on this page, or NULL outside it.
   *
   * That only takes the rest of the site off the page. What a page allows, and
   * the proof it asks for, are the same in the sheet and outside it.
   *
   * @return self::FOR_APP|self::FOR_VOTE|null
   *   Signing in to the app, or a vote.
   */
  public function sheet(Request $request): ?string {
    $route = (string) $this->routeMatch->getRouteName();
    $query = $request->query->all();
    if ($route === self::VOTE) {
      return ($query['sheet'] ?? NULL) === '1' ? self::FOR_VOTE : NULL;
    }
    if ($route === self::AUTHORIZE) {
      return self::isFromApp($query) ? self::FOR_APP : NULL;
    }
    if (!$this->currentUser->isAnonymous()) {
      return NULL;
    }
    if ($route === 'user.login' && isset($query['destination'])) {
      if (self::challenge($query['destination']) !== NULL) {
        return self::FOR_APP;
      }
      return $this->isVote($request, $query['destination']) ? self::FOR_VOTE : NULL;
    }
    $step = ($route === 'user.login' && isset($query['manager']))
      || in_array($route, ['siwe_login.email_verification_form', 'siwe_login.username_creation_form'], TRUE);
    return $step && $this->address($request) !== NULL ? self::FOR_APP : NULL;
  }

  /**
   * Whether an address on this site is a vote opened from the app.
   */
  private function isVote(Request $request, mixed $address): bool {
    $base = $request->getBaseUrl() . '/';
    if (!is_string($address) || !str_starts_with($address, $base) || str_starts_with($address, '//')) {
      return FALSE;
    }
    $parts = UrlHelper::parse($address);
    return $this->voteAddress(substr($parts['path'], strlen($base) - 1), $parts['query']) !== NULL;
  }

  /**
   * The vote's address for the sheet, from known parts, or NULL if it is none.
   *
   * Drupal's own routing decides, so prefixes and aliases count. It doesn't
   * check access here: the vote's page does, after the sign-in.
   */
  private function voteAddress(string $path, array $query): ?string {
    if (($query['sheet'] ?? NULL) !== '1') {
      return NULL;
    }
    $this->votes[$path] ??= $this->paths->getUrlIfValidWithoutAccessCheck($path);
    $url = $this->votes[$path];
    if (!$url || !$url->isRouted() || $url->getRouteName() !== self::VOTE) {
      return NULL;
    }
    return self::path(self::VOTE, $url->getRouteParameters(), ['sheet' => '1']);
  }

  /**
   * The app's request this session came with, while it still counts.
   */
  private function address(Request $request): ?string {
    $kept = $request->hasSession() ? $request->getSession()->get(self::KEY) : NULL;
    return is_array($kept) && $this->time->getRequestTime() - $kept['time'] <= self::KEEP ? $kept['address'] : NULL;
  }

  /**
   * The mark that is new for each sign-in of the app, from its request.
   *
   * Another page's address may carry the same words, and is no such request.
   */
  private static function challenge(mixed $address): ?string {
    if (!is_string($address)) {
      return NULL;
    }
    $parts = UrlHelper::parse($address);
    $challenge = $parts['query']['code_challenge'] ?? NULL;
    return $parts['path'] === self::path(self::AUTHORIZE) && self::isFromApp($parts['query']) && is_string($challenge) && $challenge !== '' ? $challenge : NULL;
  }

  private static function path(string $route, array $parameters = [], array $query = []): string {
    return Url::fromRoute($route, $parameters, ['query' => $query])->toString(TRUE)->getGeneratedUrl();
  }

  private static function isFromApp(array $query): bool {
    return ($query['client_id'] ?? NULL) === PhoneApp::CLIENT_ID;
  }

}
