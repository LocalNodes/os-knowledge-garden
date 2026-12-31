<?php

declare(strict_types=1);

namespace Drupal\localnodes_app_sign_in;

use Drupal\Component\Datetime\TimeInterface;
use Drupal\Component\Utility\UrlHelper;
use Drupal\Core\Routing\LocalRedirectResponse;
use Drupal\Core\Routing\RouteMatchInterface;
use Drupal\Core\Session\AccountInterface;
use Drupal\Core\Url;
use Drupal\localnodes_platform\InviteLanding;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\KernelEvents;

/**
 * Takes someone who came from the app back to it once they have signed in.
 *
 * The way back is in the sign-in page's address. A new member leaves that page
 * to confirm an email and choose a name, and loses it. So the session keeps it
 * too.
 *
 * The app's sign-in page says what the person agrees to, so signing in there
 * is the agreement: the question is not asked again on a page of its own.
 * Someone who was signed in already is always asked, because any app can claim
 * the address that localnodes:// leads to.
 */
final class WayBack implements EventSubscriberInterface {

  public const AUTHORIZE = 'oauth2_token.authorize';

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

  public function __construct(
    private readonly AccountInterface $currentUser,
    private readonly RouteMatchInterface $routeMatch,
    private readonly TimeInterface $time,
  ) {}

  /**
   * {@inheritdoc}
   */
  public static function getSubscribedEvents(): array {
    // After routing (32), before the page cache (27).
    return [KernelEvents::REQUEST => ['onRequest', 30]];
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
      $address = Url::fromRoute(self::AUTHORIZE, [], ['query' => $request->query->all()])->toString();
      $request->getSession()->set(self::KEY, ['address' => $address, 'time' => $this->time->getRequestTime()]);
      $event->setResponse(new LocalRedirectResponse(Url::fromRoute('user.login', [], ['query' => ['destination' => $address]])->toString()));
    }
    // The plain sign-in page means they are no longer coming from the app.
    elseif ($route === 'user.login' && !$request->query->has('destination') && !$request->query->has('manager') && $request->hasPreviousSession()) {
      $request->getSession()->remove(self::KEY);
    }
  }

  /**
   * After a sign-in: goes back to the app's request, unless the address says.
   */
  public function afterSignIn(Request $request): void {
    $address = $this->address($request);
    if ($address === NULL) {
      return;
    }
    $request->getSession()->remove(self::KEY);
    $here = in_array($this->routeMatch->getRouteName(), InviteLanding::ADDRESS_ROUTES, TRUE);
    if ($here && !$request->query->has('destination')) {
      $request->query->set('destination', $address);
    }
    // The sign-in button posts from the page it is on.
    parse_str((string) parse_url((string) $request->headers->get('referer', ''), PHP_URL_QUERY), $page);
    $next = $here ? $request->query->get('destination') : ($page['destination'] ?? NULL);
    if (self::challenge($next) !== NULL && self::challenge($next) === self::challenge($address)) {
      $request->getSession()->set(self::AGREED, ['challenge' => self::challenge($address), 'time' => $this->time->getRequestTime()]);
    }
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
   * Whether this page is part of signing in to the app.
   */
  public function isUnderWay(Request $request): bool {
    $route = (string) $this->routeMatch->getRouteName();
    if ($route === self::AUTHORIZE) {
      return self::isFromApp($request->query->all());
    }
    if (!$this->currentUser->isAnonymous() || $this->address($request) === NULL) {
      return FALSE;
    }
    if ($route === 'user.login') {
      return $request->query->has('manager') || self::challenge($request->query->all()['destination'] ?? NULL) !== NULL;
    }
    return in_array($route, ['siwe_login.email_verification_form', 'siwe_login.username_creation_form'], TRUE);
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
   */
  private static function challenge(mixed $address): ?string {
    if (!is_string($address)) {
      return NULL;
    }
    $query = UrlHelper::parse($address)['query'];
    $challenge = $query['code_challenge'] ?? NULL;
    return self::isFromApp($query) && is_string($challenge) && $challenge !== '' ? $challenge : NULL;
  }

  private static function isFromApp(array $query): bool {
    return ($query['client_id'] ?? NULL) === PhoneApp::CLIENT_ID;
  }

}
