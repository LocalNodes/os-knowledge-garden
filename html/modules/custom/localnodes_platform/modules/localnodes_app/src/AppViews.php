<?php

declare(strict_types=1);

namespace Drupal\localnodes_app;

use Drupal\comment\CommentInterface;
use Drupal\Component\Datetime\TimeInterface;
use Drupal\Component\Utility\Html;
use Drupal\Component\Utility\Unicode;
use Drupal\Core\Datetime\DrupalDateTime;
use Drupal\Core\Entity\ContentEntityInterface;
use Drupal\Core\Entity\EntityInterface;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Entity\FieldableEntityInterface;
use Drupal\Core\Session\AccountInterface;
use Drupal\datetime\Plugin\Field\FieldType\DateTimeItemInterface;
use Drupal\group\Entity\GroupInterface;
use Drupal\group\Entity\GroupMembership;
use Drupal\group\Entity\GroupRelationship;
use Drupal\localnodes_app\Event\EventSignup;
use Drupal\node\NodeInterface;
use Drupal\social_ai_indexing\Citation\RetrievedSource;
use Drupal\social_event\Entity\Node\EventInterface;
use Drupal\social_post\Entity\PostInterface;

/**
 * What the apps may know about groups, events, topics and posts, as plain arrays.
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

  /**
   * The most events the first screen gets.
   */
  private const MAX_MY_EVENTS = 20;

  public const BUNDLE = 'flexible_group';

  public function __construct(
    private readonly EntityTypeManagerInterface $entities,
    private readonly EventSignup $signup,
    private readonly TimeInterface $time,
    private readonly Membership $membership,
    private readonly Comments $comments,
  ) {}

  /**
   * The groups the person belongs to, by name.
   */
  public function myGroups(AccountInterface $account): array {
    $groups = array_map($this->groupSummary(...), $this->groupsOf($account));
    usort($groups, static fn (array $a, array $b): int => strnatcasecmp($a['title'], $b['title']));
    return $groups;
  }

  /**
   * The next events of the person's groups, and any others they signed up for.
   */
  public function myEvents(AccountInterface $account): array {
    $ids = array_merge(
      $this->contentIds(array_keys($this->groupsOf($account)), 'event'),
      $this->signup->eventIds($account),
    );
    return $this->upcoming($ids, $account, self::MAX_MY_EVENTS);
  }

  public function findGroup(string $uuid, AccountInterface $account): ?GroupInterface {
    $group = $this->find('group', $uuid);
    return $group instanceof GroupInterface && $this->mayView($group, $account) ? $group : NULL;
  }

  public function findEvent(string $uuid, AccountInterface $account): ?EventInterface {
    $event = $this->find('node', $uuid);
    return $event instanceof EventInterface && $event->access('view', $account) ? $event : NULL;
  }

  public function findTopic(string $uuid, AccountInterface $account): ?NodeInterface {
    $topic = $this->find('node', $uuid);
    return $topic instanceof NodeInterface && $topic->bundle() === 'topic' && $topic->access('view', $account) ? $topic : NULL;
  }

  public function findPost(string $uuid, AccountInterface $account): ?PostInterface {
    $post = $this->hasPosts() ? $this->find('post', $uuid) : NULL;
    return $post instanceof PostInterface && $this->mayViewPost($post, $account) ? $post : NULL;
  }

  /**
   * Whether the apps show the person this post.
   *
   * One in a group they may not see would name that group. One on someone's
   * profile makes no sense away from it.
   */
  public function mayViewPost(PostInterface $post, AccountInterface $account): bool {
    $recipient = $post->get('field_recipient_group');
    $group = $recipient->entity;
    return $post->isPublished() && $post->get('field_recipient_user')->isEmpty() && $post->access('view', $account)
      && ($recipient->isEmpty() || ($group instanceof GroupInterface && $this->mayView($group, $account)));
  }

  public function group(GroupInterface $group, AccountInterface $account): array {
    return $this->groupSummary($group) + [
      'about' => $this->text($group, 'field_group_description'),
      'membership' => $group->getMember($account) ? 'member' : 'none',
      'join' => $this->membership->way($group, $account),
      'canLeave' => $this->membership->canLeave($group, $account),
      'page' => $group->toUrl()->toString(),
    ];
  }

  /**
   * The group's events that are not over, soonest first.
   */
  public function groupEvents(GroupInterface $group, AccountInterface $account): array {
    return $this->upcoming($this->contentIds([$group->id()], 'event'), $account, self::MAX_EVENTS);
  }

  public function event(EventInterface $event, AccountInterface $account): array {
    return $this->eventSummary($event, $account) + [
      'description' => $this->text($event, 'body'),
      'commentCount' => $this->comments->count($event, $account),
      'canComment' => $this->comments->mayAdd($event, $account),
      'page' => $event->toUrl()->toString(),
    ];
  }

  public function topic(NodeInterface $topic, AccountInterface $account): array {
    return $this->topicSummary($topic, $account) + [
      'body' => $this->text($topic, 'body'),
      'canComment' => $this->comments->mayAdd($topic, $account),
      'page' => $topic->toUrl()->toString(),
    ];
  }

  public function topicSummary(NodeInterface $topic, AccountInterface $account): array {
    $type = $topic->hasField('field_topic_type') ? $topic->get('field_topic_type')->entity : NULL;
    return [
      'id' => $topic->uuid(),
      'title' => (string) $topic->label(),
      'type' => $type ? (string) $type->label() : NULL,
      'summary' => $this->summary($topic, 'body'),
      'author' => $this->author($topic),
      'postedAt' => $this->moment((int) $topic->getCreatedTime()),
      'group' => $this->groupOf($topic, $account),
      'commentCount' => $this->comments->count($topic, $account),
    ];
  }

  /**
   * Whether this site has Open Social's short posts.
   */
  public function hasPosts(): bool {
    return $this->entities->hasDefinition('post');
  }

  /**
   * A short post. The caller has asked mayViewPost().
   */
  public function post(PostInterface $post, AccountInterface $account): array {
    $group = $post->get('field_recipient_group')->entity;
    return [
      'id' => $post->uuid(),
      'author' => $this->author($post),
      'text' => $this->text($post, 'field_post'),
      'postedAt' => $this->moment((int) $post->get('created')->value),
      'group' => $group instanceof GroupInterface && $this->mayView($group, $account) ? ['id' => $group->uuid(), 'title' => (string) $group->label()] : NULL,
      'commentCount' => $this->comments->count($post, $account),
      'canComment' => $this->comments->mayAdd($post, $account),
      'page' => $post->toUrl()->toString(),
    ];
  }

  public function comment(CommentInterface $comment): array {
    $answered = $comment->getParentComment();
    return [
      'id' => $comment->uuid(),
      'text' => $this->text($comment, 'field_comment_body'),
      'author' => $this->author($comment),
      'postedAt' => $this->moment((int) $comment->getCreatedTime()),
      'replyTo' => $answered?->isPublished() ? $answered->uuid() : NULL,
    ];
  }

  public function commentsOn(FieldableEntityInterface $item, AccountInterface $account, ?string $after): array {
    return $this->comments->page($item, $account, $after, $this->comment(...));
  }

  /**
   * A moment in the person's own time zone, with its offset.
   */
  public function moment(int $time): string {
    return date('c', $time);
  }

  /**
   * Who wrote it, or NULL when their account is gone or switched off, or the
   * person may not see who it was. The same rule as the site's search.
   */
  private function author(EntityInterface $entity): ?array {
    $name = $entity instanceof ContentEntityInterface ? RetrievedSource::authorName($entity) : '';
    return $name === '' ? NULL : ['id' => $entity->getOwner()->uuid(), 'name' => $name];
  }

  /**
   * The groups the person belongs to and may see, by id.
   *
   * @return \Drupal\group\Entity\GroupInterface[]
   */
  public function groupsOf(AccountInterface $account): array {
    $groups = [];
    foreach (GroupMembership::loadByUser($account) as $membership) {
      $group = $membership->getGroup();
      if ($group && $this->mayView($group, $account)) {
        $groups[$group->id()] = $group;
      }
    }
    return $groups;
  }

  /**
   * The ids of every event or topic in these groups, whoever may see them.
   */
  public function contentIds(array $group_ids, string $type): array {
    if (!$group_ids) {
      return [];
    }
    $rows = $this->entities->getStorage('group_content')->getAggregateQuery()
      // Callers check each one.
      ->accessCheck(FALSE)
      ->condition('gid', $group_ids, 'IN')
      ->condition('type', self::BUNDLE . '-group_node-' . $type)
      ->groupBy('entity_id')
      ->execute();
    return array_column($rows, 'entity_id');
  }

  /**
   * Those of the events that the person may see and that are not over.
   */
  private function upcoming(array $ids, AccountInterface $account, int $limit): array {
    if (!$ids) {
      return [];
    }
    $storage = $this->entities->getStorage('node');
    $query = $storage->getQuery()->accessCheck(FALSE);
    // An all-day event lasts until its day ends where the person is.
    $recent = gmdate(DateTimeItemInterface::DATETIME_STORAGE_FORMAT, $this->time->getRequestTime() - 2 * 86400);
    $found = $query
      ->condition('type', 'event')
      ->condition('status', 1)
      ->condition('nid', array_unique($ids), 'IN')
      ->condition($query->orConditionGroup()
        ->condition('field_event_date', $recent, '>=')
        ->condition('field_event_date_end', $recent, '>='))
      ->sort('field_event_date')
      ->sort('nid')
      ->execute();
    $events = [];
    foreach (array_chunk($found, $limit) as $some) {
      foreach ($storage->loadMultiple($some) as $event) {
        if ($event instanceof EventInterface && !$event->isEnded() && $event->access('view', $account)) {
          $events[] = $this->eventSummary($event, $account);
          if (count($events) === $limit) {
            return $events;
          }
        }
      }
    }
    return $events;
  }

  public function groupSummary(GroupInterface $group): array {
    $visibility = $group->get('field_flexible_group_visibility')->value;
    return [
      'id' => $group->uuid(),
      'title' => (string) $group->label(),
      'summary' => $this->summary($group, 'field_group_description'),
      'memberCount' => count($group->getMembers()),
      // Anything unexpected is described as the most private.
      'visibility' => in_array($visibility, ['public', 'community'], TRUE) ? $visibility : 'members',
    ];
  }

  public function eventSummary(EventInterface $event, AccountInterface $account): array {
    return [
      'id' => $event->uuid(),
      'title' => (string) $event->label(),
      'startsAt' => $this->localTime($event, 'field_event_date'),
      'endsAt' => $this->localTime($event, 'field_event_date_end'),
      'allDay' => (bool) $event->get('field_event_all_day')->value,
      'location' => $this->location($event),
      'group' => $this->groupOf($event, $account),
      'attendeeCount' => $event->showEnrollments() ? $this->signup->attendees($event) : NULL,
      'spotsLeft' => $this->signup->spotsLeft($event),
      'signup' => [
        'state' => $this->signup->state($event, $account),
        'canCancel' => $this->signup->canCancel($event, $account),
      ],
    ];
  }

  /**
   * The group an event or topic is in, if the person may see that group.
   */
  private function groupOf(NodeInterface $node, AccountInterface $account): ?array {
    foreach (GroupRelationship::loadByEntity($node) as $relationship) {
      $group = $relationship->getGroup();
      if ($group && $this->mayView($group, $account)) {
        return ['id' => $group->uuid(), 'title' => (string) $group->label()];
      }
    }
    return NULL;
  }

  public function mayView(GroupInterface $group, AccountInterface $account): bool {
    return $group->bundle() === self::BUNDLE && $group->isPublished() && $group->access('view', $account);
  }

  private function find(string $type, string $uuid): ?FieldableEntityInterface {
    $found = $this->entities->getStorage($type)->loadByProperties(['uuid' => $uuid]);
    $entity = reset($found);
    return $entity instanceof FieldableEntityInterface ? $entity : NULL;
  }

  /**
   * A date field in the person's own time zone, with its offset.
   *
   * An all-day event is kept as a bare date in UTC and is that same date
   * everywhere, so it isn't moved.
   */
  private function localTime(EventInterface $event, string $field): ?string {
    $date = $event->get($field)->isEmpty() ? NULL : $event->get($field)->date;
    if (!$date instanceof DrupalDateTime) {
      return NULL;
    }
    $zone = new \DateTimeZone(date_default_timezone_get());
    return $event->get('field_event_all_day')->value
      ? (new \DateTimeImmutable(substr($event->get($field)->value, 0, 10), $zone))->format('c')
      : $date->setTimezone($zone)->format('c');
  }

  private function location(EventInterface $event): ?string {
    $parts = [(string) $event->get('field_event_location')->value];
    if ($address = $event->get('field_event_address')->first()?->getValue()) {
      array_push($parts, $address['address_line1'] ?? '', $address['locality'] ?? '');
    }
    return implode(', ', array_filter(array_map('trim', $parts))) ?: NULL;
  }

  /**
   * One or two lines of a formatted text field, for a list.
   */
  private function summary(FieldableEntityInterface $entity, string $field): string {
    return Unicode::truncate(trim((string) preg_replace('/\s+/', ' ', $this->text($entity, $field))), 160, TRUE, TRUE);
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
