<?php

declare(strict_types=1);

namespace Drupal\Tests\group_agreements\Kernel;

use Drupal\group\Entity\Group;
use Drupal\group\Entity\GroupInterface;
use Drupal\group_agreements\Controller\RulesPageController;
use Drupal\group_agreements\Entity\GroupRules;
use Drupal\Tests\social_ai_indexing\Kernel\GroupAccessKernelTestBase;
use Drupal\user\UserInterface;

/**
 * Records go with a deleted account or group and stay when a member leaves.
 *
 * Two groups each hold rules and the acceptances of the same two members.
 * Deleting a member's account deletes their acceptances in every group and
 * nothing else. Deleting a group deletes its rules revisions and its
 * acceptances and no other group's. A member who is removed from a group
 * leaves their acceptances stored, so the record of who accepted what holds.
 * A revision published by an account that is later deleted stays, and the
 * rules page still shows it.
 *
 * @group group_agreements
 */
final class RulesCleanupTest extends GroupAccessKernelTestBase {

  /**
   * {@inheritdoc}
   */
  protected static $modules = ['block', 'localnodes_platform', 'group_agreements'];

  /**
   * The organiser of both groups, who published every revision.
   */
  private UserInterface $organiser;

  /**
   * An ordinary member of both groups.
   */
  private UserInterface $member;

  /**
   * A second ordinary member of both groups.
   */
  private UserInterface $otherMember;

  /**
   * The first group.
   */
  private GroupInterface $garden;

  /**
   * The second group.
   */
  private GroupInterface $reading;

  /**
   * {@inheritdoc}
   */
  protected function setUp(): void {
    parent::setUp();
    $this->installEntitySchema('group_agreements_rules');
    $this->installEntitySchema('group_agreements_acceptance');
    $handler = $this->container->get('module_handler');
    $handler->loadInclude('group_agreements', 'install');
    group_agreements_install(FALSE);

    $this->organiser = $this->createUser([], 'cleanup_organiser', FALSE, ['roles' => ['verified']]);
    $this->member = $this->createUser([], 'cleanup_member', FALSE, ['roles' => ['verified']]);
    $this->otherMember = $this->createUser([], 'cleanup_other_member', FALSE, ['roles' => ['verified']]);
    $repository = $this->container->get('group_agreements.repository');
    foreach (['garden' => 'Garden circle', 'reading' => 'Reading circle'] as $property => $label) {
      $group = Group::create([
        'type' => 'flexible_group',
        'label' => $label,
        'uid' => $this->organiser->id(),
        'field_flexible_group_visibility' => 'members',
      ]);
      $group->save();
      if ($group->getMember($this->organiser) === FALSE) {
        $group->addMember($this->organiser, ['group_roles' => ['flexible_group-group_manager']]);
      }
      $group->addMember($this->member);
      $group->addMember($this->otherMember);
      $rules = $repository->publish($group, $this->organiser, "$label rules", 'Take turns.', 'Agreed at the first meeting.');
      $repository->accept($rules, $this->member);
      $repository->accept($rules, $this->otherMember);
      $this->{$property} = $group;
    }
  }

  /**
   * How many records of a kind are stored, in one group or in all.
   */
  private function stored(string $type, ?GroupInterface $group = NULL, ?UserInterface $owner = NULL): int {
    $properties = [];
    if ($group !== NULL) {
      $properties['gid'] = $group->id();
    }
    if ($owner !== NULL) {
      $properties['uid'] = $owner->id();
    }
    $storage = $this->container->get('entity_type.manager')->getStorage($type);
    $storage->resetCache();
    return count($storage->loadByProperties($properties));
  }

  /**
   * Deleting an account deletes its acceptances in every group, and only those.
   */
  public function testDeletingAnAccountDeletesItsAcceptances(): void {
    $this->assertSame(4, $this->stored('group_agreements_acceptance'));
    $this->assertSame(2, $this->stored('group_agreements_acceptance', NULL, $this->member));

    $this->member->delete();

    $this->assertSame(0, $this->stored('group_agreements_acceptance', NULL, $this->member), 'Their acceptances are gone in every group.');
    $this->assertSame(1, $this->stored('group_agreements_acceptance', $this->garden), 'The other member\'s acceptance in the first group stays.');
    $this->assertSame(1, $this->stored('group_agreements_acceptance', $this->reading), 'The other member\'s acceptance in the second group stays.');
    $this->assertSame(2, $this->stored('group_agreements_acceptance', NULL, $this->otherMember), 'The other member keeps both of theirs.');
    $this->assertSame(2, $this->stored('group_agreements_rules'), 'No revision is deleted with a member.');
  }

  /**
   * Deleting a group deletes its revisions and acceptances, and no other's.
   */
  public function testDeletingGroupDeletesItsRecords(): void {
    $this->assertSame(2, $this->stored('group_agreements_acceptance', $this->garden));

    $this->garden->delete();

    $this->assertSame(0, $this->stored('group_agreements_rules', $this->garden), 'Its revisions are gone.');
    $this->assertSame(0, $this->stored('group_agreements_acceptance', $this->garden), 'Its acceptances are gone.');
    $this->assertSame(1, $this->stored('group_agreements_rules', $this->reading), 'The other group keeps its revision.');
    $this->assertSame(2, $this->stored('group_agreements_acceptance', $this->reading), 'The other group keeps its acceptances.');
    $this->assertSame(2, $this->stored('group_agreements_acceptance', NULL, $this->member) + $this->stored('group_agreements_acceptance', NULL, $this->otherMember));
  }

  /**
   * Leaving a group deletes nothing: the stored acceptances stay.
   */
  public function testLeavingGroupDeletesNothing(): void {
    $this->garden->removeMember($this->member);
    $this->assertFalse($this->garden->getMember($this->member), 'The member is no longer in the group.');

    $this->assertSame(1, $this->stored('group_agreements_rules', $this->garden));
    $this->assertSame(2, $this->stored('group_agreements_acceptance', $this->garden), 'Both acceptances are still stored.');
    $this->assertSame(2, $this->stored('group_agreements_acceptance', NULL, $this->member), 'Their acceptances in both groups are still stored.');
    $listed = $this->container->get('group_agreements.repository')->acceptances($this->garden);
    $this->assertCount(1, $listed, 'The list names current members only, though the row is stored.');
  }

  /**
   * Deleting a group's owner takes the group and so its records with it.
   *
   * Stock Group deletes every group an account owns when the account is
   * deleted; the group clean-up then removes the records of both groups the
   * organiser owns, and nothing of any other group.
   */
  public function testDeletingTheOwnerTakesTheGroupRecordsWithIt(): void {
    $this->organiser->delete();

    $this->assertSame(0, $this->stored('group_agreements_rules'), 'Both groups are gone, with their revisions.');
    $this->assertSame(0, $this->stored('group_agreements_acceptance'), 'And their acceptances.');
  }

  /**
   * A revision outlives the account that published it, and the page shows it.
   *
   * The publisher here is a second organiser, not the group's owner: stock
   * Group deletes the groups an account owns when the account is deleted, and
   * that case is the group clean-up above.
   */
  public function testRevisionOutlivesItsPublisher(): void {
    $publisher = $this->createUser([], 'cleanup_publisher', FALSE, ['roles' => ['verified']]);
    $this->garden->addMember($publisher, ['group_roles' => ['flexible_group-group_manager']]);
    $repository = $this->container->get('group_agreements.repository');
    $repository->publish($this->garden, $publisher, 'Garden circle rules — second', 'Take turns, and share the tools.', 'Agreed at the second meeting.', 'Added the tools.');
    $this->assertSame(2, $this->stored('group_agreements_rules', $this->garden));

    $publisher->delete();

    $this->assertSame(2, $this->stored('group_agreements_rules', $this->garden), 'Both revisions stay.');
    $this->assertSame(2, $this->stored('group_agreements_acceptance', $this->garden), 'The acceptances stay.');
    $current = $repository->current($this->garden);
    $this->assertInstanceOf(GroupRules::class, $current);
    $this->assertSame('Garden circle rules — second', $current->getName());

    $this->container->get('current_user')->setAccount($this->member);
    $page = $this->container->get('class_resolver')
      ->getInstanceFromDefinition(RulesPageController::class)
      ->view($this->garden);
    $this->assertSame('Garden circle rules — second', $page['rules']['name']['#value'], 'The rules page still shows the revision.');
  }

}
