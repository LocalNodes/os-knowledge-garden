<?php

declare(strict_types=1);

namespace Drupal\Tests\localnodes_moderation\Kernel;

use Drupal\node\Entity\Node;
use Drupal\node\Entity\NodeType;
use Drupal\node\NodeInterface;
use Drupal\user\Entity\Role;

/**
 * Who may remove whose item, kind by kind and place by place.
 *
 * Outside members-only groups the site manager removes any topic, event,
 * post, photo and reply, and edits any site page; they edit nobody else's
 * topic, event, post or reply. Inside a members-only group, or on an item
 * for group members only, a site role gives nothing: only the item's owner
 * and the group's organizers edit or remove it.
 *
 * @group localnodes_moderation
 * @group house_privacy
 */
final class SiteManagerRemovalTest extends ModerationKernelTestBase {

  /** Every kind in every place. */
  public static function cells(): array {
    $cells = [];
    foreach (self::KINDS as $kind) {
      foreach (self::PLACES as $place) {
        $cells["$kind in $place"] = [$kind, $place];
      }
    }
    return $cells;
  }

  /** @dataProvider cells */
  public function testWhoRemoves(string $kind, string $place): void {
    $author = $this->createPersona('author');
    $member = $this->createPersona('plain_member');
    $manager_out = $this->staff('sitemanager', 'manager_outside');
    $manager_in = $this->staff('sitemanager', 'manager_member');
    $admin_out = $this->staff('administrator', 'admin_outside');
    $admin_in = $this->staff('administrator', 'admin_member');
    $organizer = $this->createPersona('organizer');
    $group = $this->groupOf($place);
    if ($group !== NULL) {
      foreach ([$author, $member, $manager_in, $admin_in] as $account) {
        $this->addMember($group, $account);
      }
      $this->addOrganizer($group, $organizer);
    }
    $item = $this->item($kind, $place, $author);
    $this->resetAccess();
    $inside = in_array($place, ['members', 'group_only'], TRUE);

    $this->assertTrue($item->access('delete', $author), 'The owner removes their own item.');
    $this->assertFalse($item->access('delete', $member), 'A plain member removes nobody else\'s item.');
    $this->assertFalse($item->access('update', $member), 'A plain member edits nobody else\'s item.');
    foreach (['The site manager in no group' => $manager_out, 'The site manager as a plain member' => $manager_in] as $who => $account) {
      $this->assertSame(!$inside, $item->access('delete', $account), "$who: remove a $kind, place $place.");
      $this->assertFalse($item->access('update', $account), "$who edits nobody else's $kind, place $place.");
    }
    foreach (['The administrator in no group' => $admin_out, 'The administrator as a plain member' => $admin_in] as $who => $account) {
      $this->assertSame(!$inside, $item->access('delete', $account), "$who: remove a $kind, place $place.");
      if ($inside) {
        $this->assertFalse($item->access('update', $account), "$who edits nobody else's $kind inside, place $place.");
      }
    }
    if ($inside) {
      $this->assertFalse($item->access('view', $manager_out), 'A site role outside the group does not read it.');
      $this->assertFalse($item->access('view', $admin_out));
    }
    if ($group !== NULL) {
      $this->assertTrue($item->access('delete', $organizer), "The group's organizer removes a $kind, place $place.");
    }
    $this->assertTrue($item->access('delete', $this->siteOwner), 'The recovery account is unchanged.');
  }

  /**
   * A site role given or taken away changes removals at once, with no cache
   * clear: the account's group permissions are worked out again.
   */
  public function testRemovalFollowsTheRole(): void {
    $author = $this->createPersona('author');
    $manager = $this->staff('sitemanager', 'manager_leaving');
    $member = $this->createPersona('plain_member');
    $item = $this->item('topic', 'public', $author);
    $this->resetAccess();
    $this->assertTrue($item->access('delete', $manager), 'The site manager removes an item in a public group.');
    $this->assertFalse($item->access('delete', $member), 'A plain member does not.');

    $leaving = \Drupal\user\Entity\User::load($manager->id());
    $leaving->removeRole('sitemanager');
    $leaving->save();
    $joining = \Drupal\user\Entity\User::load($member->id());
    $joining->addRole('sitemanager');
    $joining->save();
    $this->resetAccess();
    $this->assertFalse($item->access('delete', \Drupal\user\Entity\User::load($manager->id())), 'Once the role is gone, so is the removal.');
    $this->assertTrue($item->access('delete', \Drupal\user\Entity\User::load($member->id())), 'A new site manager removes it at once.');
  }

  /** A member keeps their own reply on someone else's members-only item. */
  public function testOwnReplyOnSomeoneElsesMembersOnlyItem(): void {
    $writer = $this->createPersona('reply_writer');
    $manager = $this->staff('sitemanager', 'reply_manager');
    $organizer = $this->createPersona('reply_organizer');
    foreach ([$writer, $manager] as $account) {
      $this->addMember($this->groups['members'], $account);
    }
    $this->addOrganizer($this->groups['members'], $organizer);
    foreach (['topic_reply', 'post_reply'] as $kind) {
      // The parent is the fixture owner's; the reply is the writer's.
      $reply = $this->item($kind, 'members', $writer);
      $this->resetAccess();
      $this->assertTrue($reply->access('update', $writer), "The writer edits their own $kind.");
      $this->assertTrue($reply->access('delete', $writer), "The writer removes their own $kind.");
      $this->assertFalse($reply->access('delete', $manager), "The site manager as a plain member does not remove it ($kind).");
      $this->assertFalse($reply->access('update', $manager));
      $this->assertTrue($reply->access('delete', $organizer), "The organizer removes it ($kind).");
      // A site manager's own reply there is theirs like anyone's.
      $own = $this->item($kind, 'members', $manager);
      $this->resetAccess();
      $this->assertTrue($own->access('delete', $manager), "A site manager removes their own $kind in their group.");
    }
  }

  /** The site manager edits any site page. */
  public function testSitePagesAreTheSiteManagersToEdit(): void {
    foreach (['page', 'landing_page'] as $type) {
      NodeType::create(['type' => $type, 'name' => $type])->save();
    }
    $this->container->get('module_handler')->loadInclude('localnodes_moderation', 'install');
    if (function_exists('localnodes_moderation_install')) {
      localnodes_moderation_install();
    }
    _localnodes_platform_protect_private_groups();
    $manager = $this->staff('sitemanager', 'page_manager');
    $member = $this->createPersona('page_member');
    foreach (['page', 'landing_page'] as $type) {
      $page = Node::create(['type' => $type, 'title' => "A $type", 'uid' => $this->siteOwner->id(), 'status' => NodeInterface::PUBLISHED]);
      $page->save();
      $this->assertTrue($page->access('update', $manager), "The site manager edits a $type written by another account.");
      $this->assertFalse($page->access('update', $member));
    }
  }

  /**
   * A site page put into a members-only group is not a site role's to edit.
   *
   * No install of ours has a way to put a site page into a group; the
   * placement is made here to show that the rule goes by where an item is,
   * whatever its kind.
   */
  public function testASitePageInsideAMembersOnlyGroupStaysWithItsGroup(): void {
    $entities = $this->container->get('entity_type.manager');
    foreach (['page', 'landing_page'] as $type) {
      NodeType::create(['type' => $type, 'name' => $type])->save();
    }
    $this->container->get('group_relation_type.manager')->clearCachedDefinitions();
    $group_type = $entities->getStorage('group_type')->load('flexible_group');
    foreach (['page', 'landing_page'] as $type) {
      $entities->getStorage('group_content_type')->createFromPlugin($group_type, "group_node:$type")->save();
    }
    $this->container->get('module_handler')->loadInclude('localnodes_moderation', 'install');
    localnodes_moderation_install();
    _localnodes_platform_protect_private_groups();
    $outside_group = [
      'The site manager in no group' => $this->staff('sitemanager', 'page_manager_outside'),
      'The administrator in no group' => $this->staff('administrator', 'page_admin_outside'),
    ];
    $members = [
      'The site manager as a plain member' => $this->staff('sitemanager', 'page_manager_member'),
      'The administrator as a plain member' => $this->staff('administrator', 'page_admin_member'),
    ];
    foreach ($members as $account) {
      $this->addMember($this->groups['members'], $account);
    }
    foreach (['page', 'landing_page'] as $type) {
      $free = Node::create(['type' => $type, 'title' => "A $type in no group", 'uid' => $this->siteOwner->id(), 'status' => NodeInterface::PUBLISHED]);
      $free->save();
      $placed = Node::create(['type' => $type, 'title' => "A $type in a members-only group", 'uid' => $this->siteOwner->id(), 'status' => NodeInterface::PUBLISHED]);
      $placed->save();
      $this->groups['members']->addRelationship($placed, "group_node:$type");
      $this->resetAccess();
      foreach ($outside_group + $members as $who => $account) {
        $this->assertTrue($free->access('update', $account), "$who edits a $type in no group.");
        $this->assertFalse($placed->access('update', $account), "$who does not edit a $type inside a members-only group.");
      }
      foreach ($outside_group as $who => $account) {
        $this->assertFalse($placed->access('view', $account), "$who does not read a $type inside a members-only group.");
      }
    }
  }

  /** What the site manager holds after an install and the prune. */
  public function testTheSiteManagersList(): void {
    $role = Role::load('sitemanager');
    foreach ([
      'delete any topic content', 'delete any event content', 'delete any post entities',
      'remove items outside members-only groups',
    ] as $permission) {
      $this->assertTrue($role->hasPermission($permission), "The site manager holds: $permission.");
    }
    foreach ([
      'delete all comments', 'administer comments', 'edit any topic content', 'edit any event content',
      'edit any post entities', 'bypass node access', 'administer post entities',
    ] as $permission) {
      $this->assertFalse($role->hasPermission($permission), "The site manager does not hold: $permission.");
    }
    foreach ($this->container->get('entity_type.manager')->getStorage('group_role')->loadMultiple() as $group_role) {
      if (in_array($group_role->getGlobalRoleId(), ['sitemanager', 'contentmanager', 'administrator'], TRUE)) {
        $this->assertSame([], $group_role->getPermissions(), 'A site role\'s group role stays empty: ' . $group_role->id());
      }
    }
  }

}
