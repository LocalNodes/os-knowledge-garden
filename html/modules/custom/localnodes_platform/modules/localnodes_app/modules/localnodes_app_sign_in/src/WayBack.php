<?php

declare(strict_types=1);

namespace Drupal\localnodes_app_sign_in;

use Drupal\Component\Datetime\TimeInterface;
use Drupal\Component\Utility\UrlHelper;
use Drupal\Core\PageCache\ResponsePolicy\KillSwitch;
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
 * Signing in never answers the app's question. Any app can claim the address
 * that localnodes:// leads to, so the person is always asked.
 */
final class WayBack implements EventSubscriberInterface {

  public const AUTHORIZE = 'oauth2_token.authorize';

  /**
   * A vote's own page, which the app opens for the wallet's approval.
   */
  public const VOTE = 'safe_governance_group.proposal';

  /**
   * A payment's own page, which the app opens for the same.
   */
  public const PAYMENT = 'group_treasury.transaction_view';

  /**
   * What the sheet is open for.
   */
  public const FOR_APP = 'app';

  public const FOR_VOTE = 'vote';

  public const FOR_PAYMENT = 'payment';

  /**
   * The pages the app opens, and what each is for.
   */
  private const PAGES = [self::VOTE => self::FOR_VOTE, self::PAYMENT => self::FOR_PAYMENT];

  private const KEY = 'localnodes_app_sign_in.way_back';

  /**
   * How long joining may take, in seconds.
   */
  private const KEEP = 3600;

  /**
   * What Drupal finds at a path, for this request.
   *
   * @var array<string, \Drupal\Core\Url|false>
   */
  private array $found = [];

  public function __construct(
    private readonly AccountInterface $currentUser,
    private readonly RouteMatchInterface $routeMatch,
    private readonly TimeInterface $time,
    private readonly PathValidatorInterface $paths,
    private readonly KillSwitch $pageCache,
  ) {}

  /**
   * {@inheritdoc}
   */
  public static function getSubscribedEvents(): array {
    // After routing (32), before the page cache (27).
    // Someone signed out must not be refused the page first, so that is earlier.
    return [
      KernelEvents::REQUEST => [['toSignInForPage', 33], ['onRequest', 30]],
      // Before Drupal renders the page.
      KernelEvents::VIEW => ['onPage', 10],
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
   * Has someone who opens a page from the app sign in first, in the same sheet.
   */
  public function toSignInForPage(RequestEvent $event): void {
    $request = $event->getRequest();
    if (!$event->isMainRequest() || !$request->isMethodCacheable() || !$this->currentUser->isAnonymous()) {
      return;
    }
    $page = $this->page($request->getPathInfo(), $request->query->all());
    if ($page === NULL) {
      return;
    }
    // Drupal would send them to a destination in this address instead.
    $request->query->remove('destination');
    // Another page may have this address later.
    $this->pageCache->trigger();
    $event->setResponse(new LocalRedirectResponse(Url::fromRoute('user.login', [], ['query' => ['destination' => $page['address']]])->toString()));
  }

  /**
   * Takes the page's way back to the group's pages out of the app's sheet.
   */
  public function onPage(ViewEvent $event): void {
    $page = $event->getControllerResult();
    if (is_array($page) && isset($page['back']) && isset(self::PAGES[(string) $this->routeMatch->getRouteName()]) && $this->sheet($event->getRequest()) !== NULL) {
      $page['back']['#access'] = FALSE;
      $event->setControllerResult($page);
    }
  }

  /**
   * After a sign-in: goes back to the app's request, unless the address says.
   */
  public function afterSignIn(Request $request): void {
    $kept = $this->address($request);
    if ($kept === NULL) {
      return;
    }
    $request->getSession()->remove(self::KEY);
    // Other modules keep their own messages off the app's page.
    $request->attributes->set('localnodes_app_sign_in.from_app', TRUE);
    if (in_array($this->routeMatch->getRouteName(), InviteLanding::ADDRESS_ROUTES, TRUE) && !$request->query->has('destination')) {
      $request->query->set('destination', $kept);
    }
  }

  /**
   * What the app's sheet is open for on this page, or NULL outside it.
   *
   * That only takes the rest of the site off the page. What a page allows, and
   * the proof it asks for, are the same in the sheet and outside it.
   *
   * @return self::FOR_APP|self::FOR_VOTE|self::FOR_PAYMENT|null
   *   Signing in to the app, a vote, or a payment.
   */
  public function sheet(Request $request): ?string {
    $route = (string) $this->routeMatch->getRouteName();
    $query = $request->query->all();
    if (isset(self::PAGES[$route])) {
      return ($query['sheet'] ?? NULL) === '1' ? self::PAGES[$route] : NULL;
    }
    if ($route === self::AUTHORIZE) {
      return self::isFromApp($query) ? self::FOR_APP : NULL;
    }
    if (!$this->currentUser->isAnonymous()) {
      return NULL;
    }
    if ($route === 'user.login' && isset($query['destination'])) {
      if (self::isAppRequest($query['destination'])) {
        return self::FOR_APP;
      }
      return $this->asked($request, $query['destination'])['for'] ?? NULL;
    }
    $step = ($route === 'user.login' && isset($query['manager']))
      || in_array($route, ['siwe_login.email_verification_form', 'siwe_login.username_creation_form'], TRUE);
    return $step && $this->address($request) !== NULL ? self::FOR_APP : NULL;
  }

  /**
   * The vote or payment the app opened, from its page or the sign-in before it.
   *
   * @return string|null
   *   Its address in the sheet, or NULL if this is neither page.
   */
  public function opened(Request $request): ?string {
    if ($this->routeMatch->getRouteName() === 'user.login') {
      return $this->currentUser->isAnonymous() ? $this->asked($request, $request->query->all()['destination'] ?? NULL)['address'] ?? NULL : NULL;
    }
    return $this->page($request->getPathInfo(), $request->query->all())['address'] ?? NULL;
  }

  /**
   * The page a sign-in leads to, when the app opens it.
   *
   * @return array{address: string, for: string}|null
   *   As from page().
   */
  private function asked(Request $request, mixed $address): ?array {
    $base = $request->getBaseUrl() . '/';
    if (!is_string($address) || !str_starts_with($address, $base) || str_starts_with($address, '//')) {
      return NULL;
    }
    $parts = UrlHelper::parse($address);
    return $this->page(substr($parts['path'], strlen($base) - 1), $parts['query']);
  }

  /**
   * A page the app opens in the sheet, or NULL if it is none.
   *
   * Drupal's own routing decides, so prefixes and aliases count. It doesn't
   * check access here: the page does, after the sign-in.
   *
   * @return array{address: string, for: string}|null
   *   Its address, from known parts, and what it is for.
   */
  private function page(string $path, array $query): ?array {
    if (($query['sheet'] ?? NULL) !== '1') {
      return NULL;
    }
    $this->found[$path] ??= $this->paths->getUrlIfValidWithoutAccessCheck($path);
    $url = $this->found[$path];
    $route = $url && $url->isRouted() ? $url->getRouteName() : '';
    if (!isset(self::PAGES[$route])) {
      return NULL;
    }
    return ['address' => self::path($route, $url->getRouteParameters(), ['sheet' => '1']), 'for' => self::PAGES[$route]];
  }

  /**
   * The app's request this session came with, while it still counts.
   */
  private function address(Request $request): ?string {
    $kept = $request->hasSession() ? $request->getSession()->get(self::KEY) : NULL;
    return is_array($kept) && $this->time->getRequestTime() - $kept['time'] <= self::KEEP ? $kept['address'] : NULL;
  }

  /**
   * Whether an address is the app's own request to sign someone in.
   */
  private static function isAppRequest(mixed $address): bool {
    if (!is_string($address)) {
      return FALSE;
    }
    $parts = UrlHelper::parse($address);
    return $parts['path'] === self::path(self::AUTHORIZE) && self::isFromApp($parts['query']);
  }

  private static function path(string $route, array $parameters = [], array $query = []): string {
    return Url::fromRoute($route, $parameters, ['query' => $query])->toString(TRUE)->getGeneratedUrl();
  }

  private static function isFromApp(array $query): bool {
    return ($query['client_id'] ?? NULL) === PhoneApp::CLIENT_ID;
  }

}
