<?php

declare(strict_types=1);

namespace Drupal\localnodes_moderation\Report;

use Drupal\Core\Entity\EntityInterface;
use Drupal\Core\Session\AccountInterface;
use Drupal\flag\FlaggingInterface;
use Drupal\group\Entity\GroupInterface;
use Drupal\localnodes_platform\Access\MembersOnlyScope;

/**
 * Where a report belongs: the reported item, its groups, who reads it.
 *
 * A report on an item inside a members-only scope is read only by that
 * group's organizers. Any other report is read by the site's report readers,
 * and by the organizers of the item's group. Where the platform's
 * members-only rule is not available, or the item is gone, the report is
 * treated as members-only (nothing is shown).
 */
final class ReportScope {

  /** Open Social's report flags. */
  public const FLAGS = ['report_node', 'report_post', 'report_comment'];

  /** The group permission an organizer's role holds. */
  public const GROUP_PERMISSION = 'see and close reports in this group';

  /** Whether a flagging is a report. */
  public static function isReport(EntityInterface $flagging): bool {
    return $flagging instanceof FlaggingInterface && in_array($flagging->getFlagId(), self::FLAGS, TRUE);
  }

  /** Whether the reported item is inside a members-only scope now. */
  public static function isMembersOnly(FlaggingInterface $report): bool {
    $item = $report->getFlaggable();
    return !$item instanceof EntityInterface || !class_exists(MembersOnlyScope::class) || MembersOnlyScope::isMembersOnly($item);
  }

  /**
   * The groups the reported item is in (a reply: its parent's groups).
   *
   * @return \Drupal\group\Entity\GroupInterface[]
   */
  public static function groups(FlaggingInterface $report): array {
    $item = $report->getFlaggable();
    if ($item instanceof \Drupal\comment\CommentInterface) {
      $item = $item->getCommentedEntity();
    }
    return $item instanceof EntityInterface && class_exists(MembersOnlyScope::class) ? MembersOnlyScope::groupsOf($item) : [];
  }

  /** Whether the account's own membership role reads reports in the group. */
  public static function readsReportsIn(GroupInterface $group, AccountInterface $account): bool {
    if (!$account->isAuthenticated()) {
      return FALSE;
    }
    $membership = $group->getMember($account);
    if (!$membership) {
      return FALSE;
    }
    // The membership's own roles only: a role a site role brings does not count.
    foreach ($membership->getRoles(FALSE) as $role) {
      if ($role->hasPermission(self::GROUP_PERMISSION)) {
        return TRUE;
      }
    }
    return FALSE;
  }

  /** Whether the account is an organizer of one of the item's groups. */
  public static function isOrganizerFor(FlaggingInterface $report, AccountInterface $account): bool {
    foreach (self::groups($report) as $group) {
      if (self::readsReportsIn($group, $account)) {
        return TRUE;
      }
    }
    return FALSE;
  }

}
