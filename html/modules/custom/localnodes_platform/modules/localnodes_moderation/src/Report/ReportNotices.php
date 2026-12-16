<?php

declare(strict_types=1);

namespace Drupal\localnodes_moderation\Report;

use Drupal\comment\CommentInterface;
use Drupal\flag\FlaggingInterface;
use Drupal\user\Entity\User;

/**
 * Stored report notices follow a later change of who may read the item.
 *
 * A notice about a report is stored for each person it was sent to. When the
 * reported item becomes members-only (its group is made members-only, the
 * item is set for group members only, or it is added to a members-only
 * group), the stored copies of everyone who is not an organizer of the
 * item's group are removed: the list entry, the count and the waiting email.
 */
final class ReportNotices {

  /** Removes stored notices of members-only reports from non-organizers. */
  public static function sweep(): void {
    $entities = \Drupal::entityTypeManager();
    if (!$entities->hasDefinition('flagging') || !$entities->hasDefinition('activity')) {
      return;
    }
    $database = \Drupal::database();
    $schema = $database->schema();
    if (!$schema->tableExists('activity__field_activity_entity')) {
      return;
    }
    $reports = $entities->getStorage('flagging')->getQuery()->accessCheck(FALSE)->condition('flag_id', ReportScope::FLAGS, 'IN')->execute();
    if ($reports === []) {
      return;
    }
    $rows = $database->select('activity__field_activity_entity', 'e')
      ->fields('e', ['entity_id', 'field_activity_entity_target_id'])
      ->condition('e.deleted', 0)
      ->condition('e.field_activity_entity_target_type', 'flagging')
      ->condition('e.field_activity_entity_target_id', array_values($reports), 'IN')
      ->execute()->fetchAll();
    if ($rows === []) {
      return;
    }
    $storage = $entities->getStorage('flagging');
    $organizer = [];
    $changed = [];
    foreach ($rows as $row) {
      $report = $storage->load($row->field_activity_entity_target_id);
      if ($report === NULL) {
        continue;
      }
      self::forgetPlace($report);
      if (!ReportScope::isMembersOnly($report)) {
        continue;
      }
      $activity = (int) $row->entity_id;
      foreach (['activity_notification_status' => 'aid', 'user_activity_digest' => 'activity'] as $table => $column) {
        if (!$schema->tableExists($table)) {
          continue;
        }
        $uids = $database->select($table, 't')->fields('t', ['uid'])->condition("t.$column", $activity)->distinct()->execute()->fetchCol();
        foreach ($uids as $uid) {
          $uid = (int) $uid;
          $key = $report->id() . ':' . $uid;
          if (!isset($organizer[$key])) {
            $account = User::load($uid);
            $organizer[$key] = $account !== NULL && $account->isActive() && ReportScope::isOrganizerFor($report, $account);
          }
          if (!$organizer[$key]) {
            $database->delete($table)->condition('uid', $uid)->condition($column, $activity)->execute();
            $changed[$uid] = TRUE;
          }
        }
      }
    }
    if ($changed !== []) {
      $tags = ['activity_list'];
      foreach (array_keys($changed) as $uid) {
        $tags[] = 'user:' . $uid;
      }
      \Drupal::service('cache_tags.invalidator')->invalidateTags($tags);
    }
  }

  /**
   * Has a reported page's groups read as they are stored now.
   *
   * A link between a page and its group that was loaded earlier in the
   * request still holds the group as it was before the save that started
   * this sweep. The links of the reported page (for a reply, of its parent)
   * are dropped from memory, so the next read loads them and their groups
   * again. A post names its group by id and needs nothing.
   */
  private static function forgetPlace(FlaggingInterface $report): void {
    $entities = \Drupal::entityTypeManager();
    $item = $report->getFlaggable();
    if ($item instanceof CommentInterface) {
      $item = $item->getCommentedEntity();
    }
    if ($item === NULL || $item->getEntityTypeId() !== 'node' || !$entities->hasDefinition('group_content')) {
      return;
    }
    $links = $entities->getStorage('group_content');
    $ids = array_keys($links->loadByEntity($item));
    if ($ids !== []) {
      $links->resetCache($ids);
    }
  }

}
