<?php

declare(strict_types=1);

namespace Drupal\localnodes_app;

use Drupal\Component\Utility\Html;
use Drupal\Component\Utility\Unicode;
use Drupal\Core\Datetime\DrupalDateTime;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Entity\FieldableEntityInterface;
use Drupal\Core\Session\AccountInterface;
use Drupal\group\Entity\GroupInterface;
use Drupal\group\Entity\GroupMembership;
use Drupal\group\Entity\GroupRelationship;
use Drupal\localnodes_app\Event\EventSignup;
use Drupal\social_event\Entity\Node\EventInterface;

/**
 * What the apps may know about groups and events, as plain arrays.
 *
 * The shapes match frontend/shared/src/types.ts. Everything here is checked
 * against the person it is for: an item they may not view is left out, and a
 * lookup answers NULL, as it does for an item that does not exist.
 */
final class AppViews {

  /**
   * The most events one group page lists.
   */
  private const MAX_EVENTS = 50;

  private const BUNDLE = 'flexible_group';

  public function __construct(
    private readonly EntityTypeManagerInterface $entities,
    private readonly EventSignup $signup,
  ) {}

  /**
   * The groups the person belongs to, by name.
   */
  public function myGroups(AccountInterface $account): array {
    $groups = [];
    foreach (GroupMembership::loadByUser($account) as $membership) {
      $group = $membership->getGroup();
      if ($group && $this->mayView($group, $account)) {
        $groups[$group->id()] = $this->groupSummary($group);
      }
    }
    usort($groups, static fn (array $a, array $b): int => strnatcasecmp($a['title'], $b['title']));
    return $groups;
  }

  public function findGroup(string $uuid, AccountInterface $account): ?GroupInterface {
    $group = $this->find('group', $uuid);
    return $group instanceof GroupInterface && $this->mayView($group, $account) ? $group : NULL;
  }

  public function findEvent(string $uuid, AccountInterface $account): ?EventInterface {
    $event = $this->find('node', $uuid);
    return $event instanceof EventInterface && $event->access('view', $account) ? $event : NULL;
  }

  public function group(GroupInterface $group, AccountInterface $account): array {
    return $this->groupSummary($group) + [
      'about' => $this->text($group, 'field_group_description'),
      'membership' => $group->getMember($account) ? 'member' : 'none',
      'page' => $group->toUrl()->toString(),
    ];
  }

  /**
   * The group's events that are not over, soonest first.
   */
  public function groupEvents(GroupInterface $group, AccountInterface $account): array {
    $events = [];
    foreach ($group->getRelatedEntities('group_node:event') as $event) {
      if ($event instanceof EventInterface && $event->isPublished() && !$event->isEnded() && $event->access('view', $account)) {
        $events[] = $event;
      }
    }
    usort($events, static fn (EventInterface $a, EventInterface $b): int =>
      strcmp((string) $a->get('field_event_date')->value, (string) $b->get('field_event_date')->value));
    return array_map($this->eventSummary(...), array_slice($events, 0, self::MAX_EVENTS));
  }

  public function event(EventInterface $event, AccountInterface $account): array {
    return $this->eventSummary($event) + [
      'description' => $this->text($event, 'body'),
      'group' => $this->groupOf($event, $account),
      'attendeeCount' => $event->showEnrollments() ? $this->signup->attendees($event) : NULL,
      'spotsLeft' => $this->signup->spotsLeft($event),
      'signup' => [
        'state' => $this->signup->state($event, $account),
        'canCancel' => $this->signup->canCancel($event, $account),
      ],
      'page' => $event->toUrl()->toString(),
    ];
  }

  private function groupSummary(GroupInterface $group): array {
    $about = trim((string) preg_replace('/\s+/', ' ', $this->text($group, 'field_group_description')));
    $visibility = $group->get('field_flexible_group_visibility')->value;
    return [
      'id' => $group->uuid(),
      'title' => (string) $group->label(),
      'summary' => Unicode::truncate($about, 160, TRUE, TRUE),
      'memberCount' => count($group->getMembers()),
      // Anything unexpected is described as the most private.
      'visibility' => in_array($visibility, ['public', 'community'], TRUE) ? $visibility : 'members',
    ];
  }

  private function eventSummary(EventInterface $event): array {
    return [
      'id' => $event->uuid(),
      'title' => (string) $event->label(),
      'startsAt' => $this->time($event, 'field_event_date'),
      'endsAt' => $this->time($event, 'field_event_date_end'),
      'allDay' => (bool) $event->get('field_event_all_day')->value,
      'location' => $this->location($event),
    ];
  }

  /**
   * The group an event is in, if the person may see that group.
   */
  private function groupOf(EventInterface $event, AccountInterface $account): ?array {
    foreach (GroupRelationship::loadByEntity($event) as $relationship) {
      $group = $relationship->getGroup();
      if ($group && $this->mayView($group, $account)) {
        return ['id' => $group->uuid(), 'title' => (string) $group->label()];
      }
    }
    return NULL;
  }

  private function mayView(GroupInterface $group, AccountInterface $account): bool {
    return $group->bundle() === self::BUNDLE && $group->isPublished() && $group->access('view', $account);
  }

  private function find(string $type, string $uuid): ?FieldableEntityInterface {
    $found = $this->entities->getStorage($type)->loadByProperties(['uuid' => $uuid]);
    $entity = reset($found);
    return $entity instanceof FieldableEntityInterface ? $entity : NULL;
  }

  /**
   * A date field in the person's own time zone, with its offset.
   */
  private function time(EventInterface $event, string $field): ?string {
    $date = $event->get($field)->isEmpty() ? NULL : $event->get($field)->date;
    return $date instanceof DrupalDateTime
      ? $date->setTimezone(new \DateTimeZone(date_default_timezone_get()))->format('c')
      : NULL;
  }

  private function location(EventInterface $event): ?string {
    $parts = [(string) $event->get('field_event_location')->value];
    if ($address = $event->get('field_event_address')->first()?->getValue()) {
      array_push($parts, $address['address_line1'] ?? '', $address['locality'] ?? '');
    }
    return implode(', ', array_filter(array_map('trim', $parts))) ?: NULL;
  }

  /**
   * A formatted text field as plain text, a blank line between paragraphs.
   */
  private function text(FieldableEntityInterface $entity, string $field): string {
    if (!$entity->hasField($field) || $entity->get($field)->isEmpty()) {
      return '';
    }
    $html = (string) $entity->get($field)->processed;
    $html = (string) preg_replace('/\s+/', ' ', $html);
    $html = (string) preg_replace('#<br\s*/?>#i', "\n", $html);
    $html = (string) preg_replace('#</(?:p|div|h[1-6]|ul|ol|blockquote|pre|table)>#i', "\n\n", $html);
    $html = (string) preg_replace('#</(?:li|tr)>#i', "\n", $html);
    $lines = array_map('trim', explode("\n", Html::decodeEntities(strip_tags($html))));
    return trim((string) preg_replace('/\n{3,}/', "\n\n", implode("\n", $lines)));
  }

}
