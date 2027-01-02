<?php

declare(strict_types=1);

namespace Drupal\localnodes_app;

use Drupal\comment\CommentInterface;
use Drupal\comment\Plugin\Field\FieldType\CommentItemInterface;
use Drupal\Core\Database\Connection;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Entity\FieldableEntityInterface;
use Drupal\Core\Session\AccountInterface;
use Drupal\group\Entity\GroupInterface;
use Drupal\group\Entity\GroupRelationship;
use Drupal\localnodes_platform\Access\DepartedAuthorAccess;

/**
 * Who may read and add comments on a topic, an event or a post.
 *
 * Every method expects an item the person may view.
 */
final class Comments {

  private const FIELDS = ['topic' => 'field_topic_comments', 'event' => 'field_event_comments', 'post' => 'field_post_comments'];

  public function __construct(
    private readonly EntityTypeManagerInterface $entities,
    private readonly Connection $database,
    private readonly DepartedAuthorAccess $houses,
  ) {}

  /**
   * The name of the item's comment field, or NULL when it has none.
   */
  public function field(FieldableEntityInterface $item): ?string {
    $name = self::FIELDS[$item->getEntityTypeId() === 'post' ? 'post' : $item->bundle()] ?? NULL;
    return $name && $item->hasField($name) ? $name : NULL;
  }

  /**
   * How many comments the person can read.
   */
  public function count(FieldableEntityInterface $item, AccountInterface $account): int {
    $field = $this->field($item);
    $count = $field ? (int) $item->get($field)->comment_count : 0;
    // Published comments on one item are all open to someone, or none are.
    $one = $count ? $this->load($item, NULL, 1) : [];
    return $one && reset($one)->access('view', $account) ? $count : 0;
  }

  /**
   * Whether the site's own page would offer the person its comment form.
   */
  public function mayAdd(FieldableEntityInterface $item, AccountInterface $account): bool {
    $field = $this->field($item);
    if ($account->isAnonymous() || !$field || (int) $item->get($field)->status !== CommentItemInterface::OPEN
      || !$account->hasPermission('post comments') || $this->houses->deniesParticipation($item, $account)) {
      return FALSE;
    }
    if ($item->getEntityTypeId() === 'post') {
      $group = $item->get('field_recipient_group')->entity;
      return $item->get('field_recipient_group')->isEmpty()
        || ($group instanceof GroupInterface && $group->hasPermission('add post entities in group', $account));
    }
    $placed = GroupRelationship::loadByEntity($item);
    return !$placed || array_filter($placed, static fn (GroupRelationship $place): bool => (bool) $place->getGroup()?->hasPermission('post comments', $account));
  }

  /**
   * The comment a new one may answer, or NULL when there is no such comment.
   */
  public function answerable(FieldableEntityInterface $item, string $uuid, AccountInterface $account): ?CommentInterface {
    // Open Social refuses answers to comments on posts, and to answers.
    if ($item->getEntityTypeId() === 'post') {
      return NULL;
    }
    $found = $this->entities->getStorage('comment')->loadByProperties(['uuid' => $uuid]);
    $comment = reset($found);
    return $comment instanceof CommentInterface && $this->isOn($comment, $item) && !$comment->hasParentComment()
      && $comment->isPublished() && $comment->access('view', $account) ? $comment : NULL;
  }

  public function isOn(CommentInterface $comment, FieldableEntityInterface $item): bool {
    return $comment->getCommentedEntityTypeId() === $item->getEntityTypeId() && (string) $comment->getCommentedEntityId() === (string) $item->id();
  }

  /**
   * One part of the item's comments: oldest first, answers after their comment.
   */
  public function page(FieldableEntityInterface $item, AccountInterface $account, ?string $after, callable $view): array {
    // The cursor is the last comment's place in the thread.
    if ($after !== NULL && !preg_match('/^[0-9a-z]+(\.[0-9a-z]+)*$/', $after)) {
      throw new InvalidInput('after', 'Start again from the top of the list.');
    }
    $items = [];
    $last = NULL;
    do {
      $some = $this->load($item, $after, Pages::SIZE + 1);
      foreach ($some as $comment) {
        $after = rtrim((string) $comment->getThread(), '/');
        if (!$comment->access('view', $account)) {
          continue;
        }
        if (count($items) === Pages::SIZE) {
          return ['items' => $items, 'next' => $last];
        }
        $items[] = $view($comment);
        $last = $after;
      }
    } while (count($some) > Pages::SIZE);
    return ['items' => $items, 'next' => NULL];
  }

  /**
   * The item's published comments after a place in the thread.
   *
   * @return \Drupal\comment\CommentInterface[]
   */
  private function load(FieldableEntityInterface $item, ?string $after, int $limit): array {
    // The order core uses (CommentStorage::loadThread()).
    $place = 'SUBSTRING([c].[thread], 1, (LENGTH([c].[thread]) - 1))';
    $query = $this->database->select('comment_field_data', 'c')->fields('c', ['cid'])
      ->condition('c.entity_type', $item->getEntityTypeId())
      ->condition('c.entity_id', $item->id())
      ->condition('c.field_name', $this->field($item))
      ->condition('c.default_langcode', 1)
      ->condition('c.status', CommentInterface::PUBLISHED);
    $query->addExpression($place, 'place');
    if ($after !== NULL) {
      $query->where("$place > :after", [':after' => $after]);
    }
    $ids = $query->orderBy('place')->range(0, $limit)->execute()->fetchCol();
    return $this->entities->getStorage('comment')->loadMultiple($ids);
  }

}
