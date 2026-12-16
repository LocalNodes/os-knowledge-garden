<?php

declare(strict_types=1);

namespace Drupal\localnodes_events\Plugin\SocialAddToCalendar;

use Drupal\Core\Url;
use Drupal\node\NodeInterface;
use Drupal\social_event_addtocal\Plugin\SocialAddToCalendar\AddToICal;

/**
 * The "iCalendar" link points at the event's own calendar file.
 *
 * Set as the 'ical' plugin's class by localnodes_events; only the link
 * changes, not its words.
 */
class EventICal extends AddToICal {

  /**
   * {@inheritdoc}
   */
  public function generateUrl(NodeInterface $node): Url {
    return Url::fromRoute('localnodes_events.calendar', ['node' => $node->id()], [
      'attributes' => ['target' => '_blank'],
    ]);
  }

}
