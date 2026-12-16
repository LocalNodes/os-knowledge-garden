<?php

declare(strict_types=1);

namespace Drupal\Tests\group_agreements\Kernel;

use Drupal\Component\Datetime\TimeInterface;
use Drupal\Core\Database\IntegrityConstraintViolationException;
use Drupal\Core\Entity\EntityStorageException;
use Drupal\group\Entity\Group;
use Drupal\group\Entity\GroupInterface;
use Drupal\group\Entity\GroupRole;
use Drupal\group_agreements\Entity\GroupRules;
use Drupal\group_agreements\Entity\RulesAcceptance;
use Drupal\group_agreements\RulesRepository;
use Drupal\Tests\social_ai_indexing\Kernel\GroupAccessKernelTestBase;
use Drupal\user\UserInterface;

/**
 * The record of a group's rules holds under a race, a later save and a check.
 *
 * Two revisions never share a name inside one group, one member never has two
 * acceptances of one revision, a saved revision or acceptance never changes,
 * and each record can be viewed only by who may read the group's rules. The
 * module adds no site permission and only the group organiser role holds the
 * two group permissions it brings.
 *
 * @group group_agreements
 */
final class RulesRevisionTest extends GroupAccessKernelTestBase {

  /**
   * {@inheritdoc}
   */
  protected static $modules = ['block', 'localnodes_platform', 'group_agreements'];

  /**
   * The group organiser.
   */
  private UserInterface $organiser;

  /**
   * An ordinary member of both groups.
   */
  private UserInterface $member;

  /**
   * Another ordinary member.
   */
  private UserInterface $otherMember;

  /**
   * A signed-in user who is in neither group.
   */
  private UserInterface $outsider;

  /**
   * The public group.
   */
  private GroupInterface $open;

  /**
   * The members-only group.
   */
  private GroupInterface $closed;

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

    $this->organiser = $this->createUser([], 'rules_organiser', FALSE, ['roles' => ['verified']]);
    $this->member = $this->createUser([], 'rules_member', FALSE, ['roles' => ['verified']]);
    $this->otherMember = $this->createUser([], 'rules_other_member', FALSE, ['roles' => ['verified']]);
    $this->outsider = $this->createUser([], 'rules_outsider', FALSE, ['roles' => ['verified']]);
    $this->open = $this->makeGroup('Shared care circle', 'public');
    $this->closed = $this->makeGroup('Closed care circle', 'members');
  }

  /**
   * A group owned by the organiser, with two ordinary members in it.
   *
   * The fixture owner (account 1) is not made the group's owner, so it is not
   * a member either.
   */
  private function makeGroup(string $label, string $visibility): GroupInterface {
    $group = Group::create([
      'type' => 'flexible_group',
      'label' => $label,
      'uid' => $this->organiser->id(),
      'field_flexible_group_visibility' => $visibility,
    ]);
    $group->save();
    if ($group->getMember($this->organiser) === FALSE) {
      $group->addMember($this->organiser, ['group_roles' => ['flexible_group-group_manager']]);
    }
    $group->addMember($this->member);
    $group->addMember($this->otherMember);
    return $group;
  }

  /**
   * The rules repository service.
   */
  private function repository(): RulesRepository {
    return $this->container->get('group_agreements.repository');
  }

  /**
   * Publishes a first revision in the group as the organiser.
   */
  private function publishFirst(GroupInterface $group, string $name = 'Shared care — first'): GroupRules {
    return $this->repository()->publish($group, $this->organiser, $name, "Give everyone time to speak.\n\nAsk before sharing.", 'Agreed at the first meetup.');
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
   * Asserts that a save fails because the table refuses the row.
   */
  private function assertTableRefuses(callable $save, string $message): void {
    try {
      $save();
    }
    catch (EntityStorageException $e) {
      $this->assertInstanceOf(IntegrityConstraintViolationException::class, $e->getPrevious(), $message . ' (the table, not another check, refused it)');
      return;
    }
    $this->fail($message);
  }

  /**
   * Asserts that saving a changed record throws a LogicException.
   *
   * The storage wraps what a save throws in an entity storage exception, so
   * the logic exception is found as the cause.
   */
  private function assertChangeRefused(callable $save, string $message): void {
    try {
      $save();
    }
    catch (\Throwable $e) {
      $cause = $e;
      while ($cause !== NULL && !$cause instanceof \LogicException) {
        $cause = $cause->getPrevious();
      }
      $this->assertInstanceOf(\LogicException::class, $cause, $message . ' (threw ' . $e::class . ': ' . $e->getMessage() . ')');
      return;
    }
    $this->fail($message);
  }

  /**
   * A later published revision is the current one, group by group.
   */
  public function testLaterPublishedRevisionIsCurrent(): void {
    $this->assertNull($this->repository()->current($this->open), 'With nothing published there is no current revision.');
    $first = $this->publishFirst($this->open);
    $this->assertSame((int) $first->id(), (int) $this->repository()->current($this->open)->id());
    $second = $this->repository()->publish($this->open, $this->organiser, 'Shared care — second', 'Newer words.', 'Agreed at the second meetup.', 'Added a line about sharing.');
    $this->assertGreaterThan((int) $first->id(), (int) $second->id());
    $this->assertSame((int) $second->id(), (int) $this->repository()->current($this->open)->id(), 'The later revision is the current one.');
    $this->assertNull($this->repository()->current($this->closed), 'Another group has no current revision of its own.');
  }

  /**
   * A revision name is unique inside one group and may repeat in another.
   */
  public function testRevisionNameIsUniqueWithinOneGroupOnly(): void {
    $this->publishFirst($this->open);
    $this->assertTrue($this->repository()->nameIsTaken($this->open, 'Shared care — first'));
    $this->assertFalse($this->repository()->nameIsTaken($this->closed, 'Shared care — first'));

    try {
      $this->publishFirst($this->open);
      $this->fail('Publishing a name the group already has is refused.');
    }
    catch (\InvalidArgumentException) {
      $this->assertCount(1, $this->rulesOf($this->open), 'The refused name saved nothing.');
    }

    // The table is the backstop when two saves race past that check.
    $this->assertTableRefuses(
      fn () => GroupRules::create([
        'gid' => $this->open->id(),
        'name' => 'Shared care — first',
        'body' => 'Other words.',
        'agreement_note' => 'Agreed elsewhere.',
        'uid' => $this->organiser->id(),
      ])->save(),
      'A second revision with a taken name in the same group is refused by the table.',
    );
    $this->assertCount(1, $this->rulesOf($this->open));

    // The same name in another group is saved.
    $this->publishFirst($this->closed);
    $this->assertCount(1, $this->rulesOf($this->closed), 'The same name in another group is allowed.');
  }

  /**
   * Losing a race for a revision name is refused as an invalid publish.
   */
  public function testLosingTheNameRaceIsRefusedAsAnInvalidPublish(): void {
    $time = $this->timeThatRuns(function (): void {
      $this->publishFirst($this->open);
    });
    $repository = new RulesRepository($this->container->get('entity_type.manager'), $time);
    try {
      $repository->publish($this->open, $this->organiser, 'Shared care — first', 'Words.', 'Agreed at the first meetup.');
      $this->fail('A publish that loses the race to the same name is refused.');
    }
    catch (\InvalidArgumentException) {
      $this->assertCount(1, $this->rulesOf($this->open), 'Only the winning revision is stored.');
    }
  }

  /**
   * One member never has two acceptances of one revision.
   */
  public function testOneMemberNeverHasTwoAcceptancesOfOneRevision(): void {
    $rules = $this->publishFirst($this->open);
    $first = $this->repository()->accept($rules, $this->member);
    $again = $this->repository()->accept($rules, $this->member);
    $this->assertSame((int) $first->id(), (int) $again->id(), 'Accepting twice returns the stored row.');
    $this->assertCount(1, $this->acceptancesOf($this->open), 'Accepting twice leaves one row.');

    // Another member may accept the same revision.
    $this->repository()->accept($rules, $this->otherMember);
    $this->assertCount(2, $this->acceptancesOf($this->open));

    // The table refuses a second row for the same member and revision.
    $this->assertTableRefuses(
      fn () => RulesAcceptance::create([
        'gid' => $this->open->id(),
        'uid' => $this->member->id(),
        'rules' => $rules->id(),
      ])->save(),
      'A second acceptance of one revision by one member is refused by the table.',
    );
    $this->assertCount(2, $this->acceptancesOf($this->open));
    $this->assertSame((int) $first->id(), (int) $this->repository()->accept($rules, $this->member)->id(), 'accept() still returns the stored row after the clash.');
    $this->assertCount(2, $this->acceptancesOf($this->open));
  }

  /**
   * Losing a race to accept returns the row already stored.
   */
  public function testLosingTheAcceptanceRaceReturnsTheStoredRow(): void {
    $rules = $this->publishFirst($this->open);
    $competing = NULL;
    // The competing save lands between the repository's own existence check
    // and its save: the clock is read in exactly that gap.
    $time = $this->timeThatRuns(function () use ($rules, &$competing): void {
      $competing = RulesAcceptance::create([
        'gid' => $this->open->id(),
        'uid' => $this->member->id(),
        'rules' => $rules->id(),
        'created' => 1,
      ]);
      $competing->save();
    });
    $repository = new RulesRepository($this->container->get('entity_type.manager'), $time);

    $stored = $repository->accept($rules, $this->member);
    $this->assertNotNull($competing, 'The competing save ran inside accept().');
    $this->assertSame((int) $competing->id(), (int) $stored->id(), 'The row that lost the race returns the stored one.');
    $this->assertCount(1, $this->acceptancesOf($this->open), 'One row remains.');
  }

  /**
   * Nothing is saved for a revision that is not current or for a non-member.
   */
  public function testNothingIsSavedForLaterRevisionOrNonMember(): void {
    $first = $this->publishFirst($this->open);
    $second = $this->repository()->publish($this->open, $this->organiser, 'Shared care — second', 'Newer words.', 'Agreed at the second meetup.', 'Added a line.');

    try {
      $this->repository()->accept($first, $this->member);
      $this->fail('Accepting a revision that is no longer current is refused.');
    }
    catch (\InvalidArgumentException) {
    }
    try {
      $this->repository()->accept($second, $this->outsider);
      $this->fail('A non-member cannot accept.');
    }
    catch (\InvalidArgumentException) {
    }
    try {
      $this->repository()->accept($second, $this->anonymous());
      $this->fail('A signed-out visitor cannot accept.');
    }
    catch (\InvalidArgumentException) {
    }
    $this->assertSame([], $this->acceptancesOf($this->open), 'Refused acceptances save nothing.');
  }

  /**
   * A saved revision cannot be changed.
   */
  public function testSavedRevisionCannotBeChanged(): void {
    $rules = $this->publishFirst($this->open);
    $id = (int) $rules->id();
    $storage = $this->container->get('entity_type.manager')->getStorage('group_agreements_rules');

    // A save with nothing changed is harmless.
    $storage->resetCache();
    $storage->load($id)->save();

    $changes = [
      'gid' => (int) $this->closed->id(),
      'name' => 'Shared care — renamed',
      'body' => 'Changed words.',
      'agreement_note' => 'Agreed somewhere else.',
      'change_summary' => 'A quiet edit.',
      'uid' => (int) $this->member->id(),
      'created' => 12345,
    ];
    foreach ($changes as $field => $value) {
      $storage->resetCache();
      $loaded = $storage->load($id);
      $loaded->set($field, $value);
      $this->assertChangeRefused(fn () => $loaded->save(), "Changing $field of a saved revision is refused.");
    }

    $storage->resetCache();
    $stored = $storage->load($id);
    $this->assertSame('Shared care — first', $stored->getName());
    $this->assertSame("Give everyone time to speak.\n\nAsk before sharing.", $stored->getBody());
    $this->assertSame('Agreed at the first meetup.', $stored->getAgreementNote());
    $this->assertNull($stored->getChangeSummary());
    $this->assertSame((int) $this->open->id(), $stored->getGroupId());
    $this->assertSame((int) $this->organiser->id(), (int) $stored->getOwnerId());
    $this->assertSame((int) $rules->getCreatedTime(), $stored->getCreatedTime());
  }

  /**
   * A saved acceptance cannot be changed.
   */
  public function testSavedAcceptanceCannotBeChanged(): void {
    $rules = $this->publishFirst($this->open);
    $other = $this->repository()->publish($this->open, $this->organiser, 'Shared care — second', 'Newer words.', 'Agreed at the second meetup.', 'Added a line.');
    $acceptance = $this->repository()->accept($other, $this->member);
    $id = (int) $acceptance->id();
    $storage = $this->container->get('entity_type.manager')->getStorage('group_agreements_acceptance');

    $storage->resetCache();
    $storage->load($id)->save();

    $changes = [
      'gid' => (int) $this->closed->id(),
      'uid' => (int) $this->otherMember->id(),
      'rules' => (int) $rules->id(),
      'created' => 12345,
    ];
    foreach ($changes as $field => $value) {
      $storage->resetCache();
      $loaded = $storage->load($id);
      $loaded->set($field, $value);
      $this->assertChangeRefused(fn () => $loaded->save(), "Changing $field of a saved acceptance is refused.");
    }

    $storage->resetCache();
    $stored = $storage->load($id);
    $this->assertSame((int) $this->open->id(), $stored->getGroupId());
    $this->assertSame((int) $this->member->id(), (int) $stored->getOwnerId());
    $this->assertSame((int) $other->id(), $stored->getRulesId());
    $this->assertSame((int) $acceptance->getCreatedTime(), $stored->getCreatedTime());
  }

  /**
   * Nobody updates or deletes a record through entity access.
   */
  public function testNobodyUpdatesOrDeletesRecord(): void {
    $rules = $this->publishFirst($this->open);
    $acceptance = $this->repository()->accept($rules, $this->member);
    $this->resetAccessCaches();
    $everyone = [
      'an organiser' => $this->organiser,
      'the member who accepted' => $this->member,
      'account 1' => $this->siteOwner,
      'a visitor' => $this->anonymous(),
    ];
    foreach ($everyone as $who => $account) {
      foreach (['update', 'delete'] as $operation) {
        $this->assertFalse($rules->access($operation, $account), "$who cannot $operation a revision.");
        $this->assertFalse($acceptance->access($operation, $account), "$who cannot $operation an acceptance.");
      }
    }
  }

  /**
   * Who may view a revision follows who may read the group rules.
   */
  public function testViewOfRevisionFollowsReadAccess(): void {
    $openRules = $this->publishFirst($this->open);
    $closedRules = $this->publishFirst($this->closed);
    $scope = $this->container->get('group_agreements.scope');
    $this->assertFalse($this->closed->getMember($this->siteOwner), 'Account 1 is not a member of the members-only group.');
    $staff = $this->createUser([], 'rules_staff', FALSE, ['roles' => ['verified', 'sitemanager']]);
    $this->resetAccessCaches();

    $viewers = [
      'a member' => $this->member,
      'a signed-in non-member' => $this->outsider,
      'a signed-out visitor' => $this->anonymous(),
      'account 1' => $this->siteOwner,
      'a site manager outside the group' => $staff,
    ];
    $groups = [
      [$this->open, $openRules, 'open'],
      [$this->closed, $closedRules, 'members-only'],
    ];
    foreach ($groups as [$group, $rules, $kind]) {
      foreach ($viewers as $who => $account) {
        $this->assertSame(
          $scope->canRead($group, $account),
          $rules->access('view', $account),
          "View of a revision in the $kind group follows canRead() for $who.",
        );
      }
    }

    // The open group's rules are read by everyone who can read the group.
    $this->assertTrue($openRules->access('view', $this->member));
    $this->assertTrue($openRules->access('view', $this->outsider));
    $this->assertTrue($openRules->access('view', $this->anonymous()));
    // The members-only group's rules are for its members.
    $this->assertTrue($closedRules->access('view', $this->member));
    $this->assertFalse($closedRules->access('view', $this->outsider));
    $this->assertFalse($closedRules->access('view', $this->anonymous()));
    $this->assertFalse($closedRules->access('view', $this->siteOwner), 'Account 1 outside a members-only group cannot view its revision.');
    $this->assertFalse($closedRules->access('view', $staff), 'A site manager outside a members-only group cannot view its revision.');
  }

  /**
   * A member views only their own acceptance.
   */
  public function testMemberViewsOnlyTheirOwnAcceptance(): void {
    $openRules = $this->publishFirst($this->open);
    $closedRules = $this->publishFirst($this->closed);
    $mine = $this->repository()->accept($openRules, $this->member);
    $closedMine = $this->repository()->accept($closedRules, $this->member);
    $this->assertFalse($this->closed->getMember($this->siteOwner));
    $this->resetAccessCaches();

    $this->assertTrue($mine->access('view', $this->member), 'A member views their own acceptance.');
    $this->assertFalse($mine->access('view', $this->otherMember), 'A plain member cannot view another member\'s acceptance.');
    $this->assertFalse($mine->access('view', $this->outsider));
    $this->assertFalse($mine->access('view', $this->anonymous()));
    $this->assertFalse($mine->access('view', $this->siteOwner), 'Account 1 has no exception.');

    $this->assertTrue($closedMine->access('view', $this->member));
    $this->assertFalse($closedMine->access('view', $this->otherMember));
    $this->assertFalse($closedMine->access('view', $this->siteOwner), 'Account 1 outside a members-only group cannot view an acceptance in it.');
  }

  /**
   * Nobody creates a record through entity access.
   */
  public function testNobodyCreatesRecordThroughEntityAccess(): void {
    $entities = $this->container->get('entity_type.manager');
    $everyone = [
      'an organiser' => $this->organiser,
      'a member' => $this->member,
      'account 1' => $this->siteOwner,
      'a visitor' => $this->anonymous(),
    ];
    foreach (['group_agreements_rules', 'group_agreements_acceptance'] as $type) {
      $handler = $entities->getAccessControlHandler($type);
      foreach ($everyone as $who => $account) {
        $this->assertFalse($handler->createAccess(NULL, $account), "$who cannot create a $type record through entity access.");
      }
    }
  }

  /**
   * The module adds no site-wide permission.
   */
  public function testTheModuleAddsNoSitePermission(): void {
    $own = array_filter(
      $this->container->get('user.permissions')->getPermissions(),
      fn (array $permission): bool => ($permission['provider'] ?? '') === 'group_agreements',
    );
    $this->assertSame([], array_keys($own), 'No site permission has the provider group_agreements.');
    $entities = $this->container->get('entity_type.manager');
    foreach (['group_agreements_rules', 'group_agreements_acceptance'] as $type) {
      $this->assertEmpty($entities->getDefinition($type)->getAdminPermission(), "$type has no admin permission.");
    }
  }

  /**
   * Only the organiser role holds the two group permissions.
   */
  public function testOnlyTheOrganiserRoleHoldsTheGroupPermissions(): void {
    $permissions = ['publish group rules', 'view group rules acceptances'];
    $checked = 0;
    foreach (GroupRole::loadMultiple() as $id => $role) {
      if ($role->getGroupTypeId() !== 'flexible_group') {
        continue;
      }
      $checked++;
      foreach ($permissions as $permission) {
        $held = in_array($permission, $role->getPermissions(), TRUE);
        $this->assertSame($id === 'flexible_group-group_manager', $held, "$id and '$permission'.");
      }
    }
    $this->assertGreaterThan(1, $checked, 'More than the organiser role was looked at.');
    $this->assertTrue($this->open->hasPermission('publish group rules', $this->organiser));
    $this->assertFalse($this->open->hasPermission('publish group rules', $this->member));
    $this->assertFalse($this->open->hasPermission('view group rules acceptances', $this->member));
  }

  /**
   * A clock that runs a callback the first time the repository reads it.
   */
  private function timeThatRuns(callable $callback): TimeInterface {
    return new class($callback) implements TimeInterface {

      /**
       * Whether the callback has run.
       */
      private bool $ran = FALSE;

      public function __construct(private readonly \Closure|array|string $callback) {}

      /**
       * {@inheritdoc}
       */
      public function getRequestTime(): int {
        if (!$this->ran) {
          $this->ran = TRUE;
          ($this->callback)();
        }
        return 1700000000;
      }

      /**
       * {@inheritdoc}
       */
      public function getRequestMicroTime(): float {
        return 1700000000.0;
      }

      /**
       * {@inheritdoc}
       */
      public function getCurrentTime(): int {
        return 1700000000;
      }

      /**
       * {@inheritdoc}
       */
      public function getCurrentMicroTime(): float {
        return 1700000000.0;
      }

    };
  }

  /**
   * The saved revisions of a group.
   *
   * @return \Drupal\group_agreements\Entity\GroupRules[]
   *   The revisions.
   */
  private function rulesOf(GroupInterface $group): array {
    return $this->container->get('entity_type.manager')->getStorage('group_agreements_rules')->loadByProperties(['gid' => $group->id()]);
  }

  /**
   * The saved acceptances of a group.
   *
   * @return \Drupal\group_agreements\Entity\RulesAcceptance[]
   *   The acceptances.
   */
  private function acceptancesOf(GroupInterface $group): array {
    return $this->container->get('entity_type.manager')->getStorage('group_agreements_acceptance')->loadByProperties(['gid' => $group->id()]);
  }

}
