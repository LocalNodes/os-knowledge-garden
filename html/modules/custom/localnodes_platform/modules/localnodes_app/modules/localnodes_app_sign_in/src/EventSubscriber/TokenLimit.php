<?php

declare(strict_types=1);

namespace Drupal\localnodes_app_sign_in\EventSubscriber;

use Drupal\Core\Routing\RouteMatchInterface;
use Drupal\Core\Session\AccountProxyInterface;
use Drupal\localnodes_app_sign_in\PhoneApp;
use Drupal\simple_oauth\Authentication\TokenAuthUserInterface;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\KernelEvents;

/**
 * The app's tokens open the app's endpoints, and only they do.
 *
 * Simple OAuth accepts a token on every page. This runs for subrequests too, so
 * that an error page is not built for the token's owner either.
 */
final class TokenLimit implements EventSubscriberInterface {

  private const ROOT = '/api/app/v1/';

  public function __construct(
    private readonly AccountProxyInterface $currentUser,
    private readonly RouteMatchInterface $routeMatch,
  ) {}

  /**
   * {@inheritdoc}
   */
  public static function getSubscribedEvents(): array {
    // Right after routing (32), before the page caches (27) and the controller.
    return [KernelEvents::REQUEST => ['onRequest', 31]];
  }

  public function onRequest(RequestEvent $event): void {
    $account = $this->currentUser->getAccount();
    if (!$account instanceof TokenAuthUserInterface) {
      return;
    }
    // The matched route, not the address: an alias must not lead elsewhere.
    $path = $this->routeMatch->getRouteObject()?->getPath() ?? '';
    if (str_starts_with($path, self::ROOT) !== PhoneApp::owns($account->getToken())) {
      $event->setResponse(new JsonResponse(['error' => 'not-allowed'], 403, ['Cache-Control' => 'private, no-store']));
    }
  }

}
