<?php

declare(strict_types=1);

namespace Drupal\localnodes_events\Controller;

use Drupal\Core\Cache\CacheableMetadata;
use Drupal\Core\Cache\CacheableResponse;
use Drupal\localnodes_events\Calendar\EventCalendarFile;
use Drupal\node\NodeInterface;

/**
 * Serves one event's calendar file to whoever may see the event.
 */
final class EventCalendarController {

  /**
   * The file, in the zone of the person asking for it.
   */
  public function download(NodeInterface $node): CacheableResponse {
    // Drupal sets PHP's zone to the person's own (or the site's) per request.
    $response = new CacheableResponse(EventCalendarFile::build($node, date_default_timezone_get()), 200, [
      'Content-Type' => 'text/calendar; charset=utf-8',
      'Content-Disposition' => 'attachment; filename="event.ics"',
    ]);
    $response->addCacheableDependency($node);
    $response->addCacheableDependency((new CacheableMetadata())->setCacheContexts(['user.permissions', 'timezone']));
    return $response;
  }

}
