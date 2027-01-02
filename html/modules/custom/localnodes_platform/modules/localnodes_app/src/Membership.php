<?php

declare(strict_types=1);

namespace Drupal\localnodes_app;

use Drupal\Core\Access\AccessManagerInterface;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Session\AccountInterface;
use Drupal\group\Entity\GroupInterface;
use Drupal\group\Entity\Storage\GroupRelationshipStorageInterface;
use Drupal\localnodes_platform\FirstLanding;
use Drupal\localnodes_platform\Mail\GroupNoticeCleanup;

/**
 * Joining and leaving a group, by the rules of the site's own two pages.
 *
 * Whether the person may is asked of those pages' routes, so every rule the
 * site adds there counts here too. Callers check that the group may be viewed.
 */
final class Membership {

  public const OPEN = 'open';
  public const REQUEST_ONLY = 'request-only';
  public const CLOSED = 'closed';

  private const WAYS = 'field_group_allowed_join_method';

  public function __construct(
    private readonly EntityTypeManagerInterface $entities,
    private readonly AccessManagerInterface $access,
    private readonly GroupNoticeCleanup $departures,
  ) {}

  /**
   * How people get into the group: one of this class's ways.
   */
  public function way(GroupInterface $group, AccountInterface $account): string {
    if (FirstLanding::isOpenToJoin($group)) {
      // A visitor can, once they have signed in.
      return $account->isAnonymous() || $group->getMember($account) || $this->mayJoin($group, $account) ? self::OPEN : self::CLOSED;
    }
    $ways = $group->hasField(self::WAYS) ? array_column($group->get(self::WAYS)->getValue(), 'value') : [];
    return in_array('request', $ways, TRUE) ? self::REQUEST_ONLY : self::CLOSED;
  }

  /**
   * Whether the person may take themselves out.
   *
   * The site's page lets a group's only organizer go, which leaves a group
   * nobody runs. The apps don't.
   */
  public function canLeave(GroupInterface $group, AccountInterface $account): bool {
    return $this->allows('entity.group.leave', $group, $account) && !$this->isOnlyOrganizer($group, $account);
  }

  /**
   * Adds the person. Nothing changes for someone who is in already.
   *
   * @throws \Drupal\localnodes_app\Conflict
   */
  public function join(GroupInterface $group, AccountInterface $account): void {
    if ($group->getMember($account)) {
      return;
    }
    if (!$this->mayJoin($group, $account)) {
      throw new Conflict('The group does not let people join by themselves.');
    }
    $storage = $this->entities->getStorage('group_content');
    assert($storage instanceof GroupRelationshipStorageInterface);
    $membership = $storage->createForEntityInGroup($this->entities->getStorage('user')->load($account->id()), $group, 'group_membership');
    if (count($membership->validate())) {
      throw new Conflict('The site refused the membership.');
    }
    $membership->save();
  }

  /**
   * Takes the person out. Nothing changes for someone who is not in.
   *
   * @throws \Drupal\localnodes_app\Conflict
   */
  public function leave(GroupInterface $group, AccountInterface $account): void {
    $membership = $group->getMember($account);
    if (!$membership) {
      return;
    }
    if (!$this->canLeave($group, $account)) {
      throw new Conflict('The person may not leave by themselves.');
    }
    $membership->getGroupRelationship()->delete();
    // As the site's own page does: it ends the group's notices to the person.
    $this->departures->remove((int) $account->id(), (int) $group->id());
  }

  private function isOnlyOrganizer(GroupInterface $group, AccountInterface $account): bool {
    $organizers = [];
    foreach ($group->getMembers([$group->bundle() . '-group_manager']) as $membership) {
      $user = $membership->getUser();
      if ($user?->isActive()) {
        $organizers[] = (int) $user->id();
      }
    }
    return $organizers === [(int) $account->id()];
  }

  private function mayJoin(GroupInterface $group, AccountInterface $account): bool {
    return FirstLanding::isOpenToJoin($group) && $this->allows('entity.group.join', $group, $account);
  }

  private function allows(string $route, GroupInterface $group, AccountInterface $account): bool {
    return $this->access->checkNamedRoute($route, ['group' => $group->id()], $account);
  }

}
