<?php

declare(strict_types=1);

namespace Drupal\group_agreements\Access;

use Drupal\Core\Access\AccessResult;
use Drupal\Core\Access\AccessResultInterface;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Session\AccountInterface;
use Drupal\group\Entity\GroupInterface;
use Drupal\localnodes_platform\Access\MembersOnlyScope;

/**
 * Who may read a group's rules and who may publish them.
 *
 * Every check asks for membership first and then the group permission. The
 * site-manager group roles ship with every permission until the platform
 * empties them, and a site role never stands in for membership, so there is
 * no role-wide shortcut here: no exception for account 1, the administrator
 * role or any other site role. A members-only group's rules are for its
 * members only.
 */
final class GroupRulesScope {

  public function __construct(
    private readonly EntityTypeManagerInterface $entityTypeManager,
  ) {}

  /**
   * Whether the account is a member of the group.
   */
  public function isMember(GroupInterface $group, AccountInterface $account): bool {
    return $account->isAuthenticated() && $group->getMember($account) !== FALSE;
  }

  /**
   * Whether the account may read the group's rules.
   *
   * In a members-only group that is a member and nobody else. In an open or
   * community group it is anyone who can read the group itself.
   */
  public function canRead(GroupInterface $group, AccountInterface $account): bool {
    if (MembersOnlyScope::groupIsMembersOnly($group)) {
      return $this->isMember($group, $account);
    }
    return $group->access('view', $account);
  }

  /**
   * Route access: reading the rules page.
   */
  public function readAccess(GroupInterface $group, AccountInterface $account): AccessResultInterface {
    return $this->result($this->canRead($group, $account), $group);
  }

  /**
   * Route access: publishing a new revision.
   */
  public function publishAccess(GroupInterface $group, AccountInterface $account): AccessResultInterface {
    $allowed = $this->isMember($group, $account)
      && $group->hasPermission('publish group rules', $account);
    return $this->result($allowed, $group);
  }

  /**
   * Whether the account may read the group's list of acceptances.
   *
   * Membership first, then the group permission held by the organiser role.
   * No site role or account number stands in for either.
   */
  public function canListAcceptances(GroupInterface $group, AccountInterface $account): bool {
    return $this->isMember($group, $account)
      && $group->hasPermission('view group rules acceptances', $account);
  }

  /**
   * Route access: the organiser's list of acceptances.
   */
  public function listAccess(GroupInterface $group, AccountInterface $account): AccessResultInterface {
    return $this->result($this->canListAcceptances($group, $account), $group);
  }

  /**
   * Builds the cacheable result.
   */
  private function result(bool $allowed, GroupInterface $group): AccessResultInterface {
    $result = $allowed ? AccessResult::allowed() : AccessResult::forbidden();
    return $result
      ->addCacheContexts(['user'])
      ->addCacheableDependency($group)
      ->addCacheTags(['group_content_list']);
  }

}
