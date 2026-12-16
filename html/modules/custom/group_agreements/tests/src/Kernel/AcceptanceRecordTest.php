<?php

declare(strict_types=1);

namespace Drupal\Tests\group_agreements\Kernel;

use Drupal\group\Entity\Group;
use Drupal\group\Entity\GroupInterface;
use Drupal\group_agreements\Entity\GroupRules;
use Drupal\group_agreements\RulesRepository;
use Drupal\Tests\social_ai_indexing\Kernel\GroupAccessKernelTestBase;
use Drupal\user\UserInterface;

/**
 * The acceptance record: who it is made for, what it keeps and who reads it.
 *
 * An acceptance is made only for the account the member's own submit passes,
 * only for a current member, only for the current revision, once per member
 * and revision, and an earlier one stays when a later one is made. The list
 * is newest first and names current members only, while the stored rows of a
 * member who left stay. An organiser reads any acceptance of their own group,
 * a member reads their own, and nobody else reads any: another member, an
 * organiser of another group, a signed-out visitor, a site manager outside
 * the group and account 1 included.
 *
 * @group group_agreements
 */
final class AcceptanceRecordTest extends GroupAccessKernelTestBase {

  /**
   * {@inheritdoc}
   */
  protected static $modules = ['block', 'localnodes_platform', 'group_agreements'];

  /**
   * The organiser of the open and the members-only group.
   */
  private UserInterface $organiser;

  /**
   * The organiser of a different group.
   */
  private UserInterface $rival;

  /**
   * An ordinary member of the open and the members-only group.
   */
  private UserInterface $member;

  /**
   * A second ordinary member of both groups.
   */
  private UserInterface $otherMember;

  /**
   * A signed-in account in neither group.
   */
  private UserInterface $outsider;

  /**
   * An open group.
   */
  private GroupInterface $open;

  /**
   * A members-only group.
   */
  private GroupInterface $closed;

  /**
   * The different group, with only its own organiser in it.
   */
  private GroupInterface $elsewhere;

  /**
   * {@inheritdoc}
   */
  protected function setUp(): void {
    parent::setUp();
    $this->installEntitySchema('group_agreements_rules');
    $this->installEntitySchema('group_agreements_acceptance');
    foreach (['sitemanager', 'contentmanager'] as $role) {
      user_role_grant_permissions($role, [
        'bypass node access', 'administer nodes', 'manage all groups',
        'view public flexible_group group', 'view community flexible_group group',
        'view members flexible_group group',
      ]);
    }
    $handler = $this->container->get('module_handler');
    $handler->loadInclude('localnodes_platform', 'install');
    if (function_exists('_localnodes_platform_protect_private_groups')) {
      _localnodes_platform_protect_private_groups();
    }
    $handler->loadInclude('group_agreements', 'install');
    group_agreements_install(FALSE);

    $this->organiser = $this->createUser([], 'record_organiser', FALSE, ['roles' => ['verified']]);
    $this->rival = $this->createUser([], 'record_rival_organiser', FALSE, ['roles' => ['verified']]);
    $this->member = $this->createUser([], 'record_member', FALSE, ['roles' => ['verified']]);
    $this->otherMember = $this->createUser([], 'record_other_member', FALSE, ['roles' => ['verified']]);
    $this->outsider = $this->createUser([], 'record_outsider', FALSE, ['roles' => ['verified']]);
    $this->open = $this->makeGroup('Shared care circle', 'public', $this->organiser);
    $this->closed = $this->makeGroup('Closed care circle', 'members', $this->organiser);
    $this->elsewhere = $this->makeGroup('Other care circle', 'public', $this->rival, FALSE);
  }

  /**
   * A group owned by an organiser, with ordinary members in it.
   *
   * The fixture owner (account 1) is never made the group's owner, so it is
   * not a member either.
   */
  private function makeGroup(string $label, string $visibility, UserInterface $organiser, bool $withMembers = TRUE): GroupInterface {
    $group = Group::create([
      'type' => 'flexible_group',
      'label' => $label,
      'uid' => $organiser->id(),
      'field_flexible_group_visibility' => $visibility,
    ]);
    $group->save();
    if ($group->getMember($organiser) === FALSE) {
      $group->addMember($organiser, ['group_roles' => ['flexible_group-group_manager']]);
    }
    if ($withMembers) {
      $group->addMember($this->member);
      $group->addMember($this->otherMember);
    }
    return $group;
  }

  /**
   * The repository under test.
   */
  private function repository(): RulesRepository {
    return $this->container->get('group_agreements.repository');
  }

  /**
   * Publishes a group's first revision as the organiser.
   */
  private function publishFirst(GroupInterface $group, string $name = 'Shared care — first'): GroupRules {
    return $this->repository()->publish($group, $this->organiser, $name, "Give everyone time to speak.\n\nAsk before sharing.", 'Agreed at the first meetup.');
  }

  /**
   * Publishes a later revision, which needs a change line.
   */
  private function publishLater(GroupInterface $group, string $name = 'Shared care — second'): GroupRules {
    return $this->repository()->publish($group, $this->organiser, $name, 'Newer words.', 'Agreed at the second meetup.', 'Added a line about sharing.');
  }

  /**
   * Forgets every cached access answer, as a new request would.
   */
  private function resetAccessCaches(): void {
    $entities = $this->container->get('entity_type.manager');
    foreach (['group', 'group_content', 'group_agreements_rules', 'group_agreements_acceptance'] as $type) {
      $entities->getAccessControlHandler($type)->resetCache();
      $entities->getStorage($type)->resetCache();
    }
    drupal_static_reset();
  }

  /**
   * The saved acceptances of a group, whoever they are.
   *
   * @return \Drupal\group_agreements\Entity\RulesAcceptance[]
   *   The acceptances.
   */
  private function storedRows(GroupInterface $group): array {
    return $this->container->get('entity_type.manager')
      ->getStorage('group_agreements_acceptance')
      ->loadByProperties(['gid' => $group->id()]);
  }

  /**
   * An acceptance holds the account it was made for, and refuses everyone else.
   */
  public function testAcceptanceIsMadeForTheGivenMemberOnly(): void {
    $rules = $this->publishFirst($this->open);
    $row = $this->repository()->accept($rules, $this->member);

    $this->assertSame((int) $this->member->id(), (int) $row->getOwnerId(), 'The row holds the account it was made for.');
    $this->assertSame((int) $this->open->id(), $row->getGroupId());
    $this->assertSame((int) $rules->id(), $row->getRulesId());
    $this->assertGreaterThan(0, $row->getCreatedTime());
    $this->assertNull($this->repository()->acceptanceOf($rules, $this->otherMember), 'Another member of the group has no row.');
    $this->assertNull($this->repository()->acceptanceOf($rules, $this->organiser), 'The organiser has no row either.');
    $this->assertCount(1, $this->storedRows($this->open));

    $refused = [
      'a signed-in non-member' => $this->outsider,
      'account 1' => $this->siteOwner,
      'a visitor' => $this->anonymous(),
      'an organiser of another group' => $this->rival,
    ];
    foreach ($refused as $who => $account) {
      try {
        $this->repository()->accept($rules, $account);
        $this->fail("$who cannot accept for this group.");
      }
      catch (\InvalidArgumentException) {
        $this->assertCount(1, $this->storedRows($this->open), "$who left nothing behind.");
      }
    }
  }

  /**
   * A revision that is no longer current cannot be accepted.
   */
  public function testOnlyTheCurrentRevisionCanBeAccepted(): void {
    $first = $this->publishFirst($this->open);
    $second = $this->publishLater($this->open);

    try {
      $this->repository()->accept($first, $this->member);
      $this->fail('An earlier revision cannot be accepted once a later one is current.');
    }
    catch (\InvalidArgumentException) {
      $this->assertSame([], $this->storedRows($this->open));
    }
    $this->repository()->accept($second, $this->member);
    $this->assertCount(1, $this->storedRows($this->open));
  }

  /**
   * Accepting later rules adds a row and keeps the earlier one.
   */
  public function testLaterAcceptanceKeepsTheEarlierRow(): void {
    $first = $this->publishFirst($this->open);
    $early = $this->repository()->accept($first, $this->member);
    $this->assertSame((int) $early->id(), (int) $this->repository()->latestAcceptance($this->open, $this->member)->id());

    $second = $this->publishLater($this->open);
    $this->assertSame(
      (int) $early->id(),
      (int) $this->repository()->latestAcceptance($this->open, $this->member)->id(),
      'Until the member accepts the new rules their latest acceptance is the earlier one.',
    );
    $this->assertNull($this->repository()->acceptanceOf($second, $this->member));

    $late = $this->repository()->accept($second, $this->member);
    $again = $this->repository()->accept($second, $this->member);
    $this->assertSame((int) $late->id(), (int) $again->id(), 'Accepting the same revision twice adds nothing.');
    $this->assertCount(2, $this->storedRows($this->open), 'One row per member and revision.');
    $this->assertSame((int) $early->id(), (int) $this->repository()->acceptanceOf($first, $this->member)->id(), 'The earlier row is still there.');
    $this->assertSame((int) $late->id(), (int) $this->repository()->latestAcceptance($this->open, $this->member)->id());
    $this->assertNull($this->repository()->latestAcceptance($this->open, $this->otherMember), 'Another member has no latest acceptance.');
  }

  /**
   * The list is newest first and names current members of this group only.
   */
  public function testListIsNewestFirstForCurrentMembersOnly(): void {
    $first = $this->publishFirst($this->open);
    $one = $this->repository()->accept($first, $this->member);
    $two = $this->repository()->accept($first, $this->otherMember);
    $second = $this->publishLater($this->open);
    $three = $this->repository()->accept($second, $this->member);
    $other = $this->publishFirst($this->elsewhere, 'Other care — first');
    $this->repository()->accept($other, $this->rival);

    $ids = fn (): array => array_map(static fn ($row): int => (int) $row->id(), $this->repository()->acceptances($this->open));
    $this->assertSame([(int) $three->id(), (int) $two->id(), (int) $one->id()], $ids(), 'Newest first, this group only, earlier rows kept.');
    $this->assertSame([], $this->repository()->acceptances($this->closed), 'Another group lists nothing of this one.');

    // A member who leaves is left out of the list; the stored rows stay.
    $this->open->removeMember($this->otherMember);
    $this->resetAccessCaches();
    $open = Group::load($this->open->id());
    $listed = array_map(static fn ($row): int => (int) $row->id(), $this->repository()->acceptances($open));
    $this->assertSame([(int) $three->id(), (int) $one->id()], $listed, 'A member who left is not listed.');
    $this->assertCount(3, $this->storedRows($open), 'Their stored row stays.');
  }

  /**
   * Who may read one acceptance and who may open the list.
   */
  public function testReadersOfAnAcceptance(): void {
    foreach ([$this->open, $this->closed] as $group) {
      $rules = $this->publishFirst($group);
      $mine = $this->repository()->accept($rules, $this->member);
      $staff = $this->createUser([], 'record_staff_' . $group->id(), FALSE, ['roles' => ['verified', 'sitemanager']]);
      $this->assertFalse($group->getMember($this->siteOwner), 'Account 1 is not a member.');
      $this->resetAccessCaches();
      $scope = $this->container->get('group_agreements.scope');

      $readers = [
        'the organiser of the group' => [$this->organiser, TRUE],
        'the member who accepted' => [$this->member, TRUE],
        'another member' => [$this->otherMember, FALSE],
        'an organiser of another group' => [$this->rival, FALSE],
        'a signed-in non-member' => [$this->outsider, FALSE],
        'a signed-out visitor' => [$this->anonymous(), FALSE],
        'a site manager outside the group' => [$staff, FALSE],
        'account 1' => [$this->siteOwner, FALSE],
      ];
      foreach ($readers as $who => [$account, $expected]) {
        $this->assertSame($expected, $mine->access('view', $account), "$who and the acceptance in {$group->label()}.");
      }

      // Only the organiser may open the list; the member's own record is not
      // the list.
      $listers = [
        'the organiser of the group' => [$this->organiser, TRUE],
        'the member who accepted' => [$this->member, FALSE],
        'another member' => [$this->otherMember, FALSE],
        'an organiser of another group' => [$this->rival, FALSE],
        'a signed-in non-member' => [$this->outsider, FALSE],
        'a signed-out visitor' => [$this->anonymous(), FALSE],
        'a site manager outside the group' => [$staff, FALSE],
        'account 1' => [$this->siteOwner, FALSE],
      ];
      foreach ($listers as $who => [$account, $expected]) {
        $this->assertSame($expected, $scope->listAccess($group, $account)->isAllowed(), "$who and the list for {$group->label()}.");
      }
    }
  }

  /**
   * Being an organiser of another group opens nothing here.
   */
  public function testNobodyElseGainsAnythingFromBeingAnOrganiserElsewhere(): void {
    $rules = $this->publishFirst($this->open);
    $mine = $this->repository()->accept($rules, $this->member);
    $this->resetAccessCaches();

    // The rival is an organiser, but of a group this record does not belong to.
    $this->assertTrue($this->elsewhere->hasPermission('view group rules acceptances', $this->rival));
    $this->assertFalse($this->open->hasPermission('view group rules acceptances', $this->rival));
    $this->assertFalse($mine->access('view', $this->rival));
    $this->assertTrue($mine->access('view', $this->organiser));
  }

}
