<?php

declare(strict_types=1);

namespace Drupal\localnodes_moderation\Routing;

use Drupal\Core\Routing\RouteSubscriberBase;
use Symfony\Component\Routing\RouteCollection;

/**
 * Adds our requirement to the reporting routes; theirs stay as they are.
 * The settings page takes our title.
 */
final class RouteSubscriber extends RouteSubscriberBase {

  /**
   * {@inheritdoc}
   */
  protected function alterRoutes(RouteCollection $collection): void {
    if ($route = $collection->get('social_content_report.close_report')) {
      $route->setRequirement('_localnodes_report', 'close');
    }
    if ($route = $collection->get('social_content_report.settings')) {
      $route->setDefault('_title', 'Report settings');
    }
    if ($route = $collection->get('flag.field_entry')) {
      $route->setRequirement('_localnodes_report', 'report');
    }
  }

}
