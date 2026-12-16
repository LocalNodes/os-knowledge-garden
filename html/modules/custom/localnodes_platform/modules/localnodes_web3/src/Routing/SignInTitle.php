<?php

declare(strict_types=1);

namespace Drupal\localnodes_web3\Routing;

use Drupal\Core\Routing\RouteSubscriberBase;
use Drupal\Core\Routing\RoutingEvents;
use Symfony\Component\Routing\RouteCollection;

/**
 * The log-in page is called "Sign in", the word its button uses.
 *
 * One word for one thing: the page title, the tab title, the top bar and
 * the button all say "Sign in". Runs after Open Social's social_user, which
 * sets "Log in".
 */
final class SignInTitle extends RouteSubscriberBase {

  /**
   * {@inheritdoc}
   */
  public static function getSubscribedEvents(): array {
    return [RoutingEvents::ALTER => ['onAlterRoutes', -200]];
  }

  /**
   * {@inheritdoc}
   */
  protected function alterRoutes(RouteCollection $collection): void {
    $collection->get('user.login')?->setDefault('_title', 'Sign in');
  }

}
