<?php

declare(strict_types=1);

namespace Drupal\localnodes_platform\Access;

use Drupal\comment\CommentInterface;
use Drupal\Core\Database\Connection;
use Drupal\Core\Database\Query\ConditionInterface;
use Drupal\Core\Entity\EntityInterface;
use Drupal\Core\Entity\FieldableEntityInterface;
use Drupal\group\Entity\GroupInterface;

/**
 * The one rule for "inside a members-only group".
 *
 * An item is members-only when any of its groups is a closed or secret group,
 * or a flexible group whose visibility is "members"; or when the item itself
 * is for group members only (a node with visibility "group", a post with
 * visibility 3). A reply follows its parent.
 *
 * _localnodes_platform_private_house_access() asks this class. It only
 * answers the question: it grants and refuses nothing.
 * A plain class built at call time, not a service, so a module that calls it
 * adds no container wiring.
 */
final class MembersOnlyScope {

  /** Whether an item lies inside a members-only scope. */
  public static function isMembersOnly(EntityInterface $entity): bool {
    if ($entity instanceof CommentInterface) {
      $parent = $entity->getCommentedEntity();
      return $parent !== NULL && self::isMembersOnly($parent);
    }
    if (!$entity instanceof FieldableEntityInterface) {
      return FALSE;
    }
    if ($entity->getEntityTypeId() === 'post') {
      if ($entity->hasField('field_visibility') && (string) $entity->get('field_visibility')->value === '3') {
        return TRUE;
      }
    }
    elseif ($entity->getEntityTypeId() === 'node') {
      if ($entity->hasField('field_content_visibility') && $entity->get('field_content_visibility')->value === 'group') {
        return TRUE;
      }
    }
    else {
      return FALSE;
    }
    foreach (self::groupsOf($entity) as $group) {
      if (self::groupIsMembersOnly($group)) {
        return TRUE;
      }
    }
    return FALSE;
  }

  /** Whether a group is members-only. */
  public static function groupIsMembersOnly(GroupInterface $group): bool {
    return in_array($group->bundle(), ['closed_group', 'secret_group'], TRUE)
      || ($group->hasField('field_flexible_group_visibility') && $group->get('field_flexible_group_visibility')->value === 'members');
  }

  /**
   * The groups an item belongs to (a post: its recipient group).
   *
   * @return \Drupal\group\Entity\GroupInterface[]
   */
  public static function groupsOf(EntityInterface $entity): array {
    if ($entity->isNew()) {
      return [];
    }
    $entities = \Drupal::entityTypeManager();
    $groups = [];
    if ($entity->getEntityTypeId() === 'post' && $entity instanceof FieldableEntityInterface) {
      $gid = $entity->hasField('field_recipient_group') ? $entity->get('field_recipient_group')->target_id : NULL;
      if ($gid && $entities->hasDefinition('group_content')) {
        $group = $entities->getStorage('group')->load($gid);
        if ($group instanceof GroupInterface) {
          $groups[] = $group;
        }
      }
    }
    elseif ($entity->getEntityTypeId() === 'node' && $entities->hasDefinition('group_content')) {
      foreach ($entities->getStorage('group_content')->loadByEntity($entity) as $relationship) {
        if ($group = $relationship->getGroup()) {
          $groups[] = $group;
        }
      }
    }
    return $groups;
  }


  /**
   * The same rule as a database condition, for lists that cannot load items.
   *
   * Returns a condition that is true for a row naming a members-only item,
   * where $type and $id are the row's columns holding the item's entity type
   * ('node', 'post' or 'comment') and its id. A table or field the site does
   * not have is left out, as isMembersOnly() leaves out a missing field.
   *
   * @param string $type
   *   A column expression, for example "f.entity_type".
   * @param string $id
   *   A column expression, for example "f.entity_id".
   */
  public static function sqlCondition(Connection $database, string $type, string $id): ConditionInterface {
    $entities = \Drupal::entityTypeManager();
    $any = $database->condition('OR');
    foreach (['node', 'post'] as $kind) {
      if (!$entities->hasDefinition($kind)) {
        continue;
      }
      $inside = self::sqlInside($database, $kind, $id, 'direct');
      if ($inside->count() > 0) {
        $any->condition($database->condition('AND')->where("$type = '$kind'")->condition($inside));
      }
    }
    if ($entities->hasDefinition('comment') && ($comments = $entities->getDefinition('comment')->getDataTable()) && $database->schema()->tableExists($comments)) {
      foreach (['node', 'post'] as $kind) {
        if (!$entities->hasDefinition($kind)) {
          continue;
        }
        $inside = self::sqlInside($database, $kind, 'members_only_reply.entity_id', 'reply');
        if ($inside->count() === 0) {
          continue;
        }
        $reply = $database->select($comments, 'members_only_reply');
        $reply->addExpression('1');
        $reply->where("members_only_reply.cid = $id");
        $reply->condition('members_only_reply.entity_type', $kind);
        $reply->condition($inside);
        $any->condition($database->condition('AND')->where("$type = 'comment'")->exists($reply));
      }
    }
    if ($any->count() === 0) {
      // Nothing on this site can be members-only.
      $any->where('1 = 0');
    }
    return $any;
  }

  /** True for a node or post id that is members-only. */
  private static function sqlInside(Connection $database, string $kind, string $id, string $suffix): ConditionInterface {
    $entities = \Drupal::entityTypeManager();
    $schema = $database->schema();
    $inside = $database->condition('OR');
    $alias = "members_only_{$kind}_{$suffix}";
    // The item's own visibility.
    [$table, $column, $value] = $kind === 'node'
      ? ['node__field_content_visibility', 'field_content_visibility_value', 'group']
      : ['post__field_visibility', 'field_visibility_value', '3'];
    if ($schema->tableExists($table)) {
      $own = $database->select($table, "{$alias}_own");
      $own->addExpression('1');
      $own->where("{$alias}_own.entity_id = $id");
      $own->condition("{$alias}_own.deleted", 0);
      $own->condition("{$alias}_own.$column", $value);
      $inside->exists($own);
    }
    // One of its groups.
    if (!$entities->hasDefinition('group') || !($groups = $entities->getDefinition('group')->getDataTable()) || !$schema->tableExists($groups)) {
      return $inside;
    }
    $in_group = NULL;
    if ($kind === 'node' && $entities->hasDefinition('group_content')
      && ($relationships = $entities->getDefinition('group_content')->getDataTable()) && $schema->tableExists($relationships)) {
      $in_group = $database->select($relationships, "{$alias}_in");
      $in_group->where("{$alias}_in.entity_id = $id");
      $in_group->condition("{$alias}_in.plugin_id", $database->escapeLike('group_node:') . '%', 'LIKE');
      $in_group->innerJoin($groups, "{$alias}_group", "{$alias}_group.id = {$alias}_in.gid");
    }
    elseif ($kind === 'post' && $schema->tableExists('post__field_recipient_group')) {
      $in_group = $database->select('post__field_recipient_group', "{$alias}_in");
      $in_group->where("{$alias}_in.entity_id = $id");
      $in_group->condition("{$alias}_in.deleted", 0);
      $in_group->innerJoin($groups, "{$alias}_group", "{$alias}_group.id = {$alias}_in.field_recipient_group_target_id");
    }
    if ($in_group === NULL) {
      return $inside;
    }
    $in_group->addExpression('1');
    $closed = $database->condition('OR')->condition("{$alias}_group.type", ['closed_group', 'secret_group'], 'IN');
    if ($schema->tableExists('group__field_flexible_group_visibility')) {
      $in_group->leftJoin('group__field_flexible_group_visibility', "{$alias}_visibility", "{$alias}_visibility.entity_id = {$alias}_group.id AND {$alias}_visibility.deleted = 0");
      $closed->condition("{$alias}_visibility.field_flexible_group_visibility_value", 'members');
    }
    $in_group->condition($closed);
    $inside->exists($in_group);
    return $inside;
  }

}
