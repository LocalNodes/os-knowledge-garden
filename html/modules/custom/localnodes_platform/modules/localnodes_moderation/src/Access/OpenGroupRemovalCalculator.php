<?php

declare(strict_types=1);

namespace Drupal\localnodes_moderation\Access;

use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Session\AccountInterface;
use Drupal\flexible_permissions\CalculatedPermissionsItem;
use Drupal\flexible_permissions\PermissionCalculatorBase;
use Drupal\group\Entity\GroupInterface;
use Drupal\group\PermissionScopeInterface;
use Drupal\localnodes_platform\Access\MembersOnlyScope;

/**
 * Removing topics and events in groups that are not members-only.
 *
 * Group refuses a change to a grouped topic or event unless a group
 * permission allows it, whatever site permission the account holds. A holder
 * of "remove items outside members-only groups" gets, in every group that is
 * not members-only, the two group permissions that remove a topic and an
 * event, and nothing else. No item is made for a members-only group, so the
 * grant does not exist there. Without the platform's members-only rule the
 * calculator grants nothing.
 */
final class OpenGroupRemovalCalculator extends PermissionCalculatorBase {

  public const PERMISSION = 'remove items outside members-only groups';

  /** What the holder may do in a group that is not members-only. */
  public const GROUP_PERMISSIONS = ['delete any group_node:topic entity', 'delete any group_node:event entity'];

  public function __construct(private readonly EntityTypeManagerInterface $entities) {}

  /**
   * {@inheritdoc}
   */
  public function calculatePermissions(AccountInterface $account, $scope) {
    $calculated = parent::calculatePermissions($account, $scope);
    if ($scope !== PermissionScopeInterface::INDIVIDUAL_ID) {
      return $calculated;
    }
    // A new group, or a change to a group's visibility, changes the answer;
    // so does the account's own site permission, read below. Group's own
    // context for the account takes in the permission context, so a role
    // given or taken away reaches the answer through the account's own tag.
    $calculated->addCacheTags(['group_list', 'user:' . $account->id()]);
    $calculated->addCacheContexts(['user.permissions']);
    if (!$account->hasPermission(self::PERMISSION) || !class_exists(MembersOnlyScope::class)) {
      return $calculated;
    }
    foreach ($this->entities->getStorage('group')->loadMultiple() as $group) {
      if (!$group instanceof GroupInterface || MembersOnlyScope::groupIsMembersOnly($group)) {
        continue;
      }
      // Merged with what the account's own membership gives in that group.
      $calculated->addItem(new CalculatedPermissionsItem($scope, $group->id(), self::GROUP_PERMISSIONS, FALSE), FALSE);
    }
    return $calculated;
  }

  /**
   * {@inheritdoc}
   *
   * None: the result carries the site permission context itself. Declaring it
   * here made it a context every account's group permissions had to carry,
   * and a cached result without it was refused.
   */
  public function getPersistentCacheContexts($scope) {
    return [];
  }

}
