<?php

declare(strict_types=1);

namespace Drupal\group_agreements\EventSubscriber;

use Drupal\Core\Routing\RouteMatchInterface;
use Drupal\Core\Session\AccountInterface;
use Drupal\group\Entity\GroupInterface;
use Drupal\group_agreements\Access\GroupRulesScope;
use Drupal\localnodes_platform\Access\MembersOnlyScope;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\KernelEvents;

/**
 * A members-only group's rules pages do not exist for anyone outside it.
 *
 * When a route of this module refuses someone who is not a member of a
 * members-only group, the answer becomes "not found" instead of "not allowed",
 * so the page does not even say that the group exists. Membership alone
 * decides: account 1 and every site role are treated like any other outsider.
 *
 * It runs ahead of Open Social's redirect to the group's About page (which
 * would otherwise answer a person who can see the group) and ahead of the
 * sign-in redirect for a signed-out visitor. It changes nothing but an
 * access-denied answer on this module's own routes.
 */
final class HiddenGroupNotFoundSubscriber implements EventSubscriberInterface {

  /**
   * Constructs the subscriber.
   */
  public function __construct(
    private readonly RouteMatchInterface $routeMatch,
    private readonly AccountInterface $currentUser,
    private readonly GroupRulesScope $scope,
  ) {}

  /**
   * {@inheritdoc}
   */
  public static function getSubscribedEvents(): array {
    return [KernelEvents::EXCEPTION => ['onException', 150]];
  }

  /**
   * Turns the refusal into "not found" when the group is members-only.
   */
  public function onException(ExceptionEvent $event): void {
    if (!$event->getThrowable() instanceof AccessDeniedHttpException) {
      return;
    }
    $route = $this->routeMatch->getRouteName();
    if (!is_string($route) || !str_starts_with($route, 'group_agreements.')) {
      return;
    }
    $group = $this->routeMatch->getParameter('group');
    if (!$group instanceof GroupInterface || !MembersOnlyScope::groupIsMembersOnly($group)) {
      return;
    }
    if ($this->scope->isMember($group, $this->currentUser)) {
      return;
    }
    $event->setThrowable(new NotFoundHttpException());
  }

}
