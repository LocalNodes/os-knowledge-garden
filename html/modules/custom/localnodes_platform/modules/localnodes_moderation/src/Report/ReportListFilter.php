<?php

declare(strict_types=1);

namespace Drupal\localnodes_moderation\Report;

use Drupal\Core\Database\Query\AlterableInterface;
use Drupal\Core\Database\Query\SelectInterface;
use Drupal\flag\FlaggingInterface;
use Drupal\localnodes_platform\Access\MembersOnlyScope;
use Drupal\views\ViewExecutable;

/**
 * Lists of reports leave out reports on members-only items.
 *
 * Applies to every list query that reads report rows, whatever the list is
 * called: the site's own list, a copy of it, or a list that reaches report
 * rows through another table. The rows are left out of the result and of the
 * count. Account 1 is unchanged. A second check after the query drops any
 * row the item rule calls members-only.
 */
final class ReportListFilter {

  /** Adds the condition to a list query that reads the flagging table. */
  public static function alterQuery(AlterableInterface $query): void {
    if (!$query instanceof SelectInterface || (int) \Drupal::currentUser()->id() === 1) {
      return;
    }
    $database = \Drupal::database();
    $flags = $database->condition('AND');
    foreach ($query->getTables() as $alias => $table) {
      if (!is_string($table['table']) || $table['table'] !== 'flagging') {
        continue;
      }
      // Kept: a row with no report beside it (a left join), a flagging that
      // is not a report, and a report whose item is not members-only. Without
      // the platform's rule no report row is kept.
      $keep = $database->condition('OR')
        ->isNull("$alias.flag_id")
        ->condition("$alias.flag_id", ReportScope::FLAGS, 'NOT IN');
      if (class_exists(MembersOnlyScope::class)) {
        $inside = $database->select('flagging', "members_only_$alias");
        $inside->addExpression('1');
        $inside->where("members_only_$alias.id = $alias.id");
        $inside->condition(MembersOnlyScope::sqlCondition($database, "members_only_$alias.entity_type", "members_only_$alias.entity_id"));
        $keep->notExists($inside);
      }
      $flags->condition($keep);
    }
    if ($flags->count() > 0) {
      $query->condition($flags);
    }
  }

  /** Drops result rows whose report is on a members-only item. */
  public static function postExecute(ViewExecutable $view): void {
    if ((int) \Drupal::currentUser()->id() === 1 || empty($view->result)) {
      return;
    }
    $dropped = 0;
    foreach ($view->result as $index => $row) {
      $entities = array_merge([$row->_entity ?? NULL], $row->_relationship_entities ?? []);
      foreach ($entities as $entity) {
        if ($entity instanceof FlaggingInterface && ReportScope::isReport($entity) && ReportScope::isMembersOnly($entity)) {
          unset($view->result[$index]);
          $dropped++;
          break;
        }
      }
    }
    if ($dropped > 0) {
      $view->result = array_values($view->result);
      foreach ($view->result as $index => $row) {
        $row->index = $index;
      }
      // A count only: nothing of the item or the report is written down.
      \Drupal::logger('localnodes_moderation')->warning('@count report row(s) left out of a list after its query.', ['@count' => $dropped]);
    }
  }

}
