<?php

declare(strict_types=1);

namespace Drupal\Tests\localnodes_platform\Kernel;

use Drupal\Core\Session\AccountInterface;
use Drupal\group\Entity\GroupInterface;
use Drupal\group\Entity\GroupRelationship;
use Drupal\node\NodeInterface;
use Drupal\Tests\social_ai_indexing\Kernel\GroupAccessKernelTestBase;

/**
 * A group's item records follow the group and the item.
 *
 * @group localnodes_platform
 * @group house_privacy
 */
final class GroupItemRecordAccessTest extends GroupAccessKernelTestBase {

  protected static $modules = ['block', 'localnodes_platform'];

  protected function setUp(): void {
    parent::setUp();
    // What Open Social ships for people outside the group.
    foreach (['anonymous', 'outsider', 'verified', 'member'] as $id) {
      $role = $this->container->get('entity_type.manager')->getStorage('group_role')->load("flexible_group-$id");
      $role?->grantPermissions(['view group_node:topic relationship'])->save();
    }
  }

  public function testTheRecordFollowsTheGroupAndTheItem(): void {
    $member = $this->createPersona('member');
    $outsider = $this->createPersona('outsider');
    $cases = [
      // Group, item, then: visitor, community member, group member.
      ['open', 'public', TRUE, TRUE, TRUE],
      ['open', 'group', FALSE, FALSE, TRUE],
      ['members', 'group', FALSE, FALSE, TRUE],
    ];
    foreach ($cases as [$group_for, $item_for, $visitor_sees, $outsider_sees, $member_sees]) {
      $group = $this->createFlexibleGroup("For $group_for", $group_for);
      $this->addMember($group, $member);
      $item = $this->createGroupTopic($group, "For $item_for", '<p>Text.</p>', $item_for);
      $label = "$item_for item, $group_for group";
      $this->assertSame($visitor_sees, $this->sees($group, $item, $this->anonymous()), "$label: visitor");
      $this->assertSame($outsider_sees, $this->sees($group, $item, $outsider), "$label: not in the group");
      $this->assertSame($member_sees, $this->sees($group, $item, $member), "$label: in the group");
    }
  }

  public function testSomeoneWhoLeftIsRefused(): void {
    $person = $this->createPersona('person');
    $group = $this->createSecretGroup('House');
    $this->addMember($group, $person);
    $item = $this->createGroupTopic($group, 'Notes', '<p>Text.</p>', 'group');
    $this->assertTrue($this->sees($group, $item, $person));
    $group->removeMember($person);
    $this->assertFalse($this->sees($group, $item, $person));
  }

  private function sees(GroupInterface $group, NodeInterface $item, AccountInterface $who): bool {
    foreach (['group', 'node', 'group_content'] as $type) {
      $this->container->get('entity_type.manager')->getAccessControlHandler($type)->resetCache();
    }
    $records = GroupRelationship::loadByEntity($item);
    $this->assertCount(1, $records);
    return reset($records)->access('view', $who);
  }

}
