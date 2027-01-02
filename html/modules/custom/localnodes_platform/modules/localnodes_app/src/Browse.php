<?php

declare(strict_types=1);

namespace Drupal\localnodes_app;

use Drupal\Component\Datetime\TimeInterface;
use Drupal\Core\Entity\EntityInterface;
use Drupal\Core\Entity\Query\QueryInterface;
use Drupal\Core\Session\AccountInterface;
use Drupal\datetime\Plugin\Field\FieldType\DateTimeItemInterface;
use Drupal\group\Entity\GroupInterface;
use Drupal\group\Entity\GroupMembership;
use Drupal\node\NodeInterface;
use Drupal\social_event\Entity\Node\EventInterface;
use Drupal\social_post\Entity\PostInterface;

/**
 * The feed, and finding groups, events and topics.
 */
final class Browse {

  /**
   * The values of a post's field_visibility (social_post).
   */
  private const POST_PUBLIC = '1';

  private const POST_COMMUNITY = '2';

  private const POST_RECIPIENT = '0';

  private const POST_GROUP = '3';

  public function __construct(
    private readonly Pages $pages,
    private readonly AppViews $views,
    private readonly TimeInterface $time,
  ) {}

  /**
   * What is new: topics, posts, and events that are not over. Newest first.
   */
  public function feed(AccountInterface $account, ?string $after): array {
    $streams = [
      'event' => ['query' => fn (QueryInterface $query) => $this->notOver($query)] + $this->events($account),
      'topic' => $this->topics($account),
    ];
    if ($this->views->hasPosts()) {
      $streams['post'] = $this->posts($account);
    }
    foreach (['event', 'topic'] as $kind) {
      $streams[$kind]['sort'] = 'created';
    }
    return $this->pages->page($streams, 'DESC', $after, fn (string $kind, EntityInterface $entity): array => [
      'kind' => $kind,
      'at' => $this->views->moment((int) $entity->get('created')->value),
      $kind => match ($kind) {
        'event' => $this->views->eventSummary($entity, $account),
        'topic' => $this->views->topicSummary($entity, $account),
        'post' => $this->views->post($entity, $account),
      },
    ]);
  }

  /**
   * Every group the person may see, by name.
   */
  public function groups(AccountInterface $account, ?string $words, ?string $after): array {
    return $this->pages->page(['group' => [
      'type' => 'group',
      'sort' => 'label',
      'id' => 'id',
      'query' => fn (QueryInterface $query) => $this->named($query->condition('type', AppViews::BUNDLE)->condition('status', 1), 'label', $words),
      'keep' => fn (EntityInterface $group): bool => $group instanceof GroupInterface && $this->views->mayView($group, $account),
    ]], 'ASC', $after, fn (string $kind, GroupInterface $group): array => $this->views->groupSummary($group));
  }

  /**
   * Every event that is not over and the person may see, soonest first.
   */
  public function findEvents(AccountInterface $account, ?string $words, ?string $after): array {
    $stream = ['query' => fn (QueryInterface $query) => $this->named($this->notOver($query), 'title', $words)] + $this->events($account);
    return $this->pages->page(['event' => $stream], 'ASC', $after, fn (string $kind, EventInterface $event): array => $this->views->eventSummary($event, $account));
  }

  /**
   * Every topic the person may see, newest first; or those of one group.
   */
  public function findTopics(AccountInterface $account, ?string $words, ?string $after, ?GroupInterface $group = NULL): array {
    $ids = $group ? $this->views->contentIds([$group->id()], 'topic') : NULL;
    if ($ids === []) {
      return ['items' => [], 'next' => NULL];
    }
    $stream = $this->topics($account);
    $all = $stream['query'];
    $stream['query'] = function (QueryInterface $query) use ($all, $ids, $words): void {
      $all($query);
      $this->named($query, 'title', $words);
      if ($ids) {
        $query->condition('nid', $ids, 'IN');
      }
    };
    return $this->pages->page(['topic' => $stream], 'DESC', $after, fn (string $kind, NodeInterface $topic): array => $this->views->topicSummary($topic, $account));
  }

  /**
   * A group's posts that the person may see, newest first.
   */
  public function groupPosts(AccountInterface $account, ?string $after, GroupInterface $group): array {
    if (!$this->views->hasPosts()) {
      return ['items' => [], 'next' => NULL];
    }
    $stream = ['query' => static fn (QueryInterface $query) => $query->condition('status', 1)->condition('field_recipient_group', $group->id())] + $this->posts($account);
    return $this->pages->page(['post' => $stream], 'DESC', $after, fn (string $kind, PostInterface $post): array => $this->views->post($post, $account));
  }

  private function events(AccountInterface $account): array {
    return [
      'type' => 'node',
      'sort' => 'field_event_date',
      'id' => 'nid',
      'keep' => static fn (EntityInterface $event): bool => $event instanceof EventInterface && !$event->isEnded() && $event->access('view', $account),
    ];
  }

  private function topics(AccountInterface $account): array {
    return [
      'type' => 'node',
      'sort' => 'created',
      'id' => 'nid',
      'query' => static fn (QueryInterface $query) => $query->condition('type', 'topic')->condition('status', 1),
      'keep' => static fn (EntityInterface $topic): bool => $topic->access('view', $account),
    ];
  }

  /**
   * Posts to the whole community and to groups the person may see.
   *
   * Post queries know nothing of access, so this asks only for those the
   * person can expect to see, and each one is still checked.
   */
  private function posts(AccountInterface $account): array {
    $mine = array_map(static fn (GroupMembership $membership): int => (int) $membership->getGroupId(), GroupMembership::loadByUser($account)) ?: [0];
    // A visitor would otherwise wait while every members' post is refused.
    $open = $account->hasPermission('view community posts') ? [self::POST_PUBLIC, self::POST_COMMUNITY] : [self::POST_PUBLIC];
    return [
      'type' => 'post',
      'sort' => 'created',
      'id' => 'id',
      'checked' => FALSE,
      'query' => static function (QueryInterface $query) use ($mine, $open): void {
        $query->condition('status', 1)->notExists('field_recipient_user')
          ->condition($query->orConditionGroup()
            ->condition('field_visibility', $open, 'IN')
            ->condition($query->andConditionGroup()
              ->condition('field_visibility', self::POST_RECIPIENT)
              ->notExists('field_recipient_group'))
            ->condition($query->andConditionGroup()
              ->condition('field_visibility', [self::POST_RECIPIENT, self::POST_GROUP], 'IN')
              ->condition('field_recipient_group', $mine, 'IN')));
      },
      'keep' => fn (EntityInterface $post): bool => $post instanceof PostInterface && $this->views->mayViewPost($post, $account),
    ];
  }

  /**
   * Events whose end may still be ahead; the caller checks each with isEnded().
   */
  private function notOver(QueryInterface $query): QueryInterface {
    // An all-day event lasts until its day ends where the person is.
    $recent = gmdate(DateTimeItemInterface::DATETIME_STORAGE_FORMAT, $this->time->getRequestTime() - 2 * 86400);
    return $query->condition('type', 'event')->condition('status', 1)
      ->condition($query->orConditionGroup()
        ->condition('field_event_date', $recent, '>=')
        ->condition('field_event_date_end', $recent, '>='));
  }

  /**
   * Keeps to items with every one of the words in their name.
   */
  private function named(QueryInterface $query, string $field, ?string $words): QueryInterface {
    foreach (array_slice(preg_split('/\s+/u', trim((string) $words), -1, PREG_SPLIT_NO_EMPTY) ?: [], 0, 8) as $word) {
      $query->condition($field, $word, 'CONTAINS');
    }
    return $query;
  }

}
