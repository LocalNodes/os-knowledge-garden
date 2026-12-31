<?php

declare(strict_types=1);

namespace Drupal\localnodes_app_sign_in;

use Drupal\Component\Datetime\TimeInterface;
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
 * Simple OAuth puts the way back in the sign-in page's address. A new member
 * leaves that page to confirm an email and choose a name, and loses it. So the
 * session keeps it too.
 */
final class WayBack implements EventSubscriberInterface {

  private const KEY = 'localnodes_app_sign_in.way_back';

  /**
   * How long joining may take, in seconds.
   */
  private const KEEP = 3600;

  public function __construct(
    private readonly AccountInterface $currentUser,
    private readonly RouteMatchInterface $routeMatch,
    private readonly TimeInterface $time,
  ) {}

  /**
   * {@inheritdoc}
   */
  public static function getSubscribedEvents(): array {
    // After routing (32).
    return [KernelEvents::REQUEST => ['remember', 30]];
  }

  /**
   * Keeps the app's request while the person signs in.
   */
  public function remember(RequestEvent $event): void {
    $request = $event->getRequest();
    if ($this->routeMatch->getRouteName() !== 'oauth2_token.authorize'
      || !$this->currentUser->isAnonymous()
      || ($request->query->all()['client_id'] ?? NULL) !== PhoneApp::CLIENT_ID
      || !$request->hasSession()) {
      return;
    }
    $request->getSession()->set(self::KEY, [
      'address' => Url::fromRoute('oauth2_token.authorize', [], ['query' => $request->query->all()])->toString(),
      'time' => $this->time->getRequestTime(),
    ]);
  }

  /**
   * After a sign-in: goes back to the app's request, unless the address says.
   */
  public function afterSignIn(Request $request): void {
    $kept = $request->hasSession() ? $request->getSession()->remove(self::KEY) : NULL;
    if (is_array($kept)
      && $this->time->getRequestTime() - $kept['time'] <= self::KEEP
      && in_array($this->routeMatch->getRouteName(), InviteLanding::ADDRESS_ROUTES, TRUE)
      && !$request->query->has('destination')) {
      $request->query->set('destination', $kept['address']);
    }
  }

}
