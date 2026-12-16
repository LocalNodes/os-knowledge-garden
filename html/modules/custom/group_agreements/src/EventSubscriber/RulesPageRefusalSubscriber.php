<?php

declare(strict_types=1);

namespace Drupal\group_agreements\EventSubscriber;

use Drupal\Core\Routing\RouteMatchInterface;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\KernelEvents;

/**
 * A refused rules page stays on its own address as the site's refusal page.
 *
 * Open Social moves a refused member to the group's own front page, and does so
 * only for the access-denied exception class. On this module's own pages the
 * refusal is replaced by a plain 403 of another class, so that move does not
 * match and the person reads the site's own "Access denied" page on the
 * address they asked for. The members-only "not found" subscriber runs first,
 * at a higher priority, and has already changed the answer for anyone outside
 * such a group. A signed-out visitor is then sent to sign in by the site's own
 * sign-in redirect, which answers any 403 by its status. Pages of other
 * modules keep Open Social's move.
 */
final class RulesPageRefusalSubscriber implements EventSubscriberInterface {

  /**
   * Constructs the subscriber.
   */
  public function __construct(
    private readonly RouteMatchInterface $routeMatch,
  ) {}

  /**
   * {@inheritdoc}
   */
  public static function getSubscribedEvents(): array {
    return [KernelEvents::EXCEPTION => ['onException', 120]];
  }

  /**
   * Replaces a refusal on this module's routes with a plain 403.
   */
  public function onException(ExceptionEvent $event): void {
    $throwable = $event->getThrowable();
    if (!$throwable instanceof AccessDeniedHttpException) {
      return;
    }
    $route = $this->routeMatch->getRouteName();
    if (!is_string($route) || !str_starts_with($route, 'group_agreements.')) {
      return;
    }
    $event->setThrowable(new HttpException(403, $throwable->getMessage(), $throwable));
  }

}
