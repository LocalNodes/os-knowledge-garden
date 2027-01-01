<?php

declare(strict_types=1);

namespace Drupal\localnodes_web3\EventSubscriber;

use Drupal\Component\Datetime\TimeInterface;
use Drupal\Core\PageCache\ResponsePolicy\KillSwitch;
use Drupal\Core\Routing\RouteMatchInterface;
use Drupal\Core\Session\AccountInterface;
use Drupal\localnodes_web3\SignIn;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\KernelEvents;

/**
 * Remembers that the person signing in is already known here by an address.
 *
 * Two ways in say so: "I already have an account here" on the sign-in page,
 * and the sign-in or sign-up page that an emailed invitation opens. The
 * browser's session keeps it for the sign-in button's answer, which then asks
 * for the address (see WalletAccounts). It decides nothing else: who the
 * person is follows from the link sent to that address.
 */
final class KnownHere implements EventSubscriberInterface {

  private const KEY = 'localnodes_web3.known_here';

  /**
   * How long it counts, in seconds.
   */
  private const KEEP = 3600;

  public function __construct(
    private readonly RouteMatchInterface $routeMatch,
    private readonly AccountInterface $currentUser,
    private readonly KillSwitch $pageCache,
    private readonly TimeInterface $time,
  ) {}

  /**
   * {@inheritdoc}
   */
  public static function getSubscribedEvents(): array {
    // After routing (32), before a stored copy of the page is served (27).
    return [KernelEvents::REQUEST => ['onRequest', 30]];
  }

  /**
   * Notes it on those pages; the plain sign-in page takes it back.
   */
  public function onRequest(RequestEvent $event): void {
    $request = $event->getRequest();
    $route = $this->routeMatch->getRouteName();
    if (!$event->isMainRequest() || !$request->hasSession() || !$request->isMethodCacheable() || !$this->currentUser->isAnonymous() || !in_array($route, ['user.login', 'user.register'], TRUE)) {
      return;
    }
    if (self::saysSo($request->query->all())) {
      $request->getSession()->set(self::KEY, $this->time->getRequestTime());
      // A stored copy of the page would not come by here.
      $this->pageCache->trigger();
    }
    elseif ($route === 'user.login' && $request->hasPreviousSession()) {
      $request->getSession()->remove(self::KEY);
    }
  }

  /**
   * Whether this browser came by one of those pages in the last hour.
   */
  public function expected(?Request $request): bool {
    $since = $request?->hasSession() ? $request->getSession()->get(self::KEY) : NULL;
    return is_int($since) && $this->time->getRequestTime() - $since < self::KEEP;
  }

  private static function saysSo(array $query): bool {
    return ($query[SignIn::ACCOUNT_QUERY] ?? NULL) === '1'
      || isset($query['invitee_mail'])
      || (is_string($query['destination'] ?? NULL) && str_contains($query['destination'], '/social-group-invite/'));
  }

}
