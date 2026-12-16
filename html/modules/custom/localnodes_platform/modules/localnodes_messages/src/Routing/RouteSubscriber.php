<?php

declare(strict_types=1);

namespace Drupal\localnodes_messages\Routing;

use Drupal\Core\Routing\RouteSubscriberBase;
use Symfony\Component\Routing\RouteCollection;

/**
 * Closes the private message module's "delete every conversation" pages.
 *
 * Those pages prepare the module for uninstalling by deleting every
 * conversation on the site in one batch, which skips the per-conversation
 * access checks. An administrator role holds every permission, so the
 * permission alone would let someone outside a conversation delete it.
 */
final class RouteSubscriber extends RouteSubscriberBase {

  /**
   * {@inheritdoc}
   */
  protected function alterRoutes(RouteCollection $collection): void {
    foreach (['private_message.admin_config.uninstall', 'private_message.admin_config.uninstall_confirm'] as $name) {
      $collection->get($name)?->setRequirements(['_access' => 'FALSE']);
    }
  }

}
