<?php

declare(strict_types=1);

namespace Drupal\Tests\localnodes_group_seeds\Kernel;

use Drupal\Core\Logger\RfcLoggerTrait;
use Drupal\Core\Session\AccountInterface;
use Drupal\group\Entity\Group;
use Drupal\group\Entity\GroupInterface;
use Drupal\localnodes_group_seeds\GroupSeedInterface;
use Drupal\localnodes_platform\SharedLibrary;
use Drupal\node\Entity\Node;
use Drupal\node\NodeInterface;
use Drupal\social_group_flexible_group\FlexibleGroupContentVisibilityUpdate;
use Drupal\Tests\social_ai_indexing\Kernel\GroupAccessKernelTestBase;
use Psr\Log\LoggerInterface;

/**
 * Every new group starts with one welcome discussion.
 *
 * The welcome is added when the group is first saved, however it was made
 * (form, demo content, code). It is added once, it is the group's first topic,
 * it is credited only to the group's real owner, and in a members-only group
 * it can be seen by members only.
 *
 * @group localnodes_group_seeds
 */
final class WelcomeSeedTest extends GroupAccessKernelTestBase {

  /**
   * Words the welcome must never contain (whole words, any case).
   */
  private const BANNED_WORDS = [
    'streak',
    'points',
    'reward',
    'leaderboard',
    'rank',
    'wallet',
    'token',
    'chain',
    'blockchain',
    'safe',
    'crypto',
    'localnodes',
    'open social',
    'recipe',
    'seed',
    'template',
    'phase',
    'plan',
    'missing out',
    "don't miss",
    'hurry',
    'last chance',
  ];

  /**
   * {@inheritdoc}
   */
  protected static $modules = [
    'localnodes_group_seeds',
  ];

  /**
   * Log entries written while the test runs, as [channel, message, context].
   *
   * @var array<int, array{string, string, array}>
   */
  private array $logged = [];

  /**
   * {@inheritdoc}
   */
  protected function setUp(): void {
    parent::setUp();

    // A real flexible group has the allowed-visibility field and the site has
    // its default visibility setting; the base class installs neither.
    $this->installShippedConfig('social_group_flexible_group', [
      'field.storage.group.field_group_allowed_visibility',
      'field.field.group.flexible_group.field_group_allowed_visibility',
    ]);
    $this->installShippedConfig('entity_access_by_field', ['entity_access_by_field.settings']);

    // The node permission a fresh install gives members to edit their own
    // topics; the base class grants only the permissions for viewing.
    user_role_grant_permissions('verified', ['edit own topic content']);

    foreach (['News', 'Blog'] as $name) {
      $this->container->get('entity_type.manager')->getStorage('taxonomy_term')
        ->create(['vid' => 'topic_types', 'name' => $name])->save();
    }

    $this->container->get('logger.factory')->addLogger($this->collectingLogger());
  }

  /**
   * A logger that keeps what it is given, tagged with its channel.
   */
  private function collectingLogger(): LoggerInterface {
    $test = $this;
    return new class($test) implements LoggerInterface {

      use RfcLoggerTrait;

      /**
       * Constructs the logger.
       */
      public function __construct(private readonly WelcomeSeedTest $test) {}

      /**
       * {@inheritdoc}
       */
      public function log($level, string|\Stringable $message, array $context = []): void {
        $this->test->record((string) ($context['channel'] ?? ''), (string) $message, $context);
      }

    };
  }

  /**
   * Keeps one log entry (called by the collecting logger).
   */
  public function record(string $channel, string $message, array $context): void {
    $this->logged[] = [$channel, $message, $context];
  }

  /**
   * Makes a flexible group owned by the given account.
   *
   * @param \Drupal\Core\Session\AccountInterface $owner
   *   The group's owner.
   * @param string $label
   *   The group's name.
   * @param string $visibility
   *   The group's own visibility: public, community or members.
   * @param string[]|null $allowed
   *   The content visibility options the group allows, or NULL for the field's
   *   default (all three).
   */
  private function createGroupFor(AccountInterface $owner, string $label, string $visibility, ?array $allowed = NULL): GroupInterface {
    $values = [
      'type' => 'flexible_group',
      'label' => $label,
      'uid' => $owner->id(),
      'field_flexible_group_visibility' => $visibility,
    ];
    if ($allowed !== NULL) {
      $values['field_group_allowed_visibility'] = array_map(static fn(string $option): array => ['value' => $option], $allowed);
    }
    $group = Group::create($values);
    $group->save();
    return $group;
  }

  /**
   * The group's topics, oldest relationship first.
   *
   * @return \Drupal\node\NodeInterface[]
   *   The topics.
   */
  private function topicsOf(GroupInterface $group): array {
    $relationships = $group->getRelationships('group_node:topic');
    uasort($relationships, static fn($a, $b): int => (int) $a->id() <=> (int) $b->id());
    // Topics are loaded by id: asking a relationship for its entity keeps that
    // entity on the relationship, and deleting it later then trips Group's
    // own re-save of a removed entity. That is a quirk of reading, not of the
    // welcome.
    return array_values(array_map(static fn($relationship) => Node::load($relationship->getEntityId()), $relationships));
  }

  /**
   * The welcome of a group that has exactly one topic.
   */
  private function onlyWelcome(GroupInterface $group): NodeInterface {
    $topics = $this->topicsOf($group);
    $this->assertCount(1, $topics, 'The group has exactly one topic.');
    return $topics[0];
  }

  /**
   * Whether a text holds any banned word, as a whole word in any case.
   */
  private function bannedWordIn(string $text): ?string {
    foreach (self::BANNED_WORDS as $word) {
      if (preg_match('/(?<![\p{L}\p{N}_])' . preg_quote($word, '/') . '(?![\p{L}\p{N}_])/iu', $text) === 1) {
        return $word;
      }
    }
    return NULL;
  }

  /**
   * A new group gets one published welcome, credited to its owner.
   */
  public function testNewGroupGetsOneWelcomeFromItsOwner(): void {
    $owner = $this->createPersona('fictional_owner');
    $group = $this->createGroupFor($owner, 'Fictional Garden Circle', 'public');

    $welcome = $this->onlyWelcome($group);
    $this->assertSame('Say Hello', $welcome->label());
    $this->assertTrue($welcome->isPublished());
    $this->assertSame('topic', $welcome->bundle());
    $this->assertSame((int) $owner->id(), (int) $welcome->getOwnerId(), 'The group owner is the welcome author.');
    $this->assertTrue($welcome->access('update', $owner), 'The group owner can edit the welcome.');
  }

  /**
   * The library a community shares from starts empty: nobody chose a welcome.
   */
  public function testSharedLibraryGetsNoWelcome(): void {
    $owner = $this->createPersona('fictional_owner');
    $group = Group::create([
      'type' => 'flexible_group',
      'uuid' => SharedLibrary::GROUP_UUID,
      'label' => 'Shared library',
      'uid' => $owner->id(),
      'field_flexible_group_visibility' => 'public',
    ]);
    $group->save();
    $group->save();
    $this->assertSame([], $this->topicsOf($group));
  }

  /**
   * Asking again, or saving the group again, adds nothing.
   */
  public function testSeedingAgainAndResavingAddNothing(): void {
    $owner = $this->createPersona('fictional_owner');
    $group = $this->createGroupFor($owner, 'Fictional Garden Circle', 'public');
    $this->assertCount(1, $this->topicsOf($group));

    $seeder = $this->container->get('localnodes_group_seeds.seeder');
    $seeder->seedGroup($group);
    $seeder->seedGroup($group);
    $group->set('label', 'Fictional Garden Circle, renamed');
    $group->save();

    $this->assertCount(1, $this->topicsOf($group), 'Still one welcome after a second call and a re-save.');
  }

  /**
   * Two groups made one after the other each get their own welcome.
   */
  public function testTwoGroupsEachGetTheirOwnWelcome(): void {
    $owner = $this->createPersona('fictional_owner');
    $first = $this->createGroupFor($owner, 'Fictional Garden Circle', 'public');
    $second = $this->createGroupFor($owner, 'Fictional Choir Circle', 'community');

    $welcome_one = $this->onlyWelcome($first);
    $welcome_two = $this->onlyWelcome($second);
    $this->assertNotSame($welcome_one->id(), $welcome_two->id());
  }

  /**
   * A welcome the organiser deleted does not come back.
   */
  public function testDeletedWelcomeIsNotMadeAgain(): void {
    $owner = $this->createPersona('fictional_owner');
    $group = $this->createGroupFor($owner, 'Fictional Garden Circle', 'public');
    $welcome_id = $this->onlyWelcome($group)->id();
    Node::load($welcome_id)->delete();
    $this->assertCount(0, $this->topicsOf($group));

    $this->container->get('localnodes_group_seeds.seeder')->seedGroup($group);

    $this->assertCount(0, $this->topicsOf($group), 'The deleted welcome was not added again.');
  }

  /**
   * With no real owner (the site owner, account 1), the author is account 0.
   */
  public function testGroupOwnedByTheSiteOwnerGetsAnAuthorlessWelcome(): void {
    $group = $this->createFlexibleGroup('Fictional Garden Circle', 'public');
    $this->assertSame(1, (int) $this->siteOwner->id(), 'The fixture owner is account 1.');

    $welcome = $this->onlyWelcome($group);
    $this->assertSame(0, (int) $welcome->getOwnerId(), 'The welcome is not credited to account 1.');

    $member = $this->createPersona('fictional_member');
    $this->addMember($group, $member);
    $this->assertTrue($welcome->access('view', $member), 'A member can open a welcome that names no author.');
  }

  /**
   * The welcome is the first topic of the group.
   */
  public function testWelcomeIsTheFirstTopic(): void {
    $owner = $this->createPersona('fictional_owner');
    $group = $this->createGroupFor($owner, 'Fictional Garden Circle', 'public');
    $this->createGroupTopic($group, 'Fictional later topic', 'Written after the welcome.', 'community');
    $this->createGroupTopic($group, 'Fictional another topic', 'Written after that.', 'community');

    $topics = $this->topicsOf($group);
    $this->assertCount(3, $topics);
    $this->assertSame('Say Hello', $topics[0]->label(), 'The lowest relationship belongs to the welcome.');
  }

  /**
   * A members-only group keeps its welcome inside the group.
   */
  public function testMembersOnlyGroupWelcomeIsVisibleToMembersOnly(): void {
    $owner = $this->createPersona('fictional_owner');
    $group = $this->createGroupFor($owner, 'Fictional Secret Circle', 'members');
    $welcome = $this->onlyWelcome($group);
    $this->assertSame('group', $welcome->get('field_content_visibility')->value);

    $member = $this->createPersona('fictional_member');
    $this->addMember($group, $member);
    $outsider = $this->createPersona('fictional_outsider');
    $this->assertTrue($welcome->access('view', $member), 'A member can view the welcome.');
    $this->assertFalse($welcome->access('view', $outsider), 'A signed-in non-member cannot view the welcome.');
    $this->assertFalse($welcome->access('view', $this->anonymous()), 'A visitor cannot view the welcome.');
  }

  /**
   * Members-only wins even when the group allows public and community.
   */
  public function testMembersOnlyGroupThatAllowsOpenOptionsStillKeepsItsWelcomeInside(): void {
    $owner = $this->createPersona('fictional_owner');
    $group = $this->createGroupFor($owner, 'Fictional Secret Circle', 'members', ['public', 'community']);
    $welcome = $this->onlyWelcome($group);
    $this->assertSame('group', $welcome->get('field_content_visibility')->value);

    $outsider = $this->createPersona('fictional_outsider');
    $this->assertFalse($welcome->access('view', $outsider), 'A signed-in non-member cannot view the welcome.');
  }

  /**
   * A group that allows no visibility option gets a group-only welcome.
   */
  public function testGroupWithNoAllowedVisibilityKeepsItsWelcomeInside(): void {
    $owner = $this->createPersona('fictional_owner');
    $group = $this->createGroupFor($owner, 'Fictional Open Circle', 'public', []);
    $this->assertTrue($group->get('field_group_allowed_visibility')->isEmpty(), 'The group allows no option.');

    $welcome = $this->onlyWelcome($group);
    $this->assertSame('group', $welcome->get('field_content_visibility')->value);
    $outsider = $this->createPersona('fictional_outsider');
    $this->assertFalse($welcome->access('view', $outsider), 'A signed-in non-member cannot view the welcome.');
  }

  /**
   * A public group follows the stock rule from the site default.
   */
  public function testPublicGroupWelcomeFollowsTheStockVisibilityRule(): void {
    $owner = $this->createPersona('fictional_owner');
    $group = $this->createGroupFor($owner, 'Fictional Open Circle', 'public', ['public', 'community', 'group']);

    $default = (string) $this->config('entity_access_by_field.settings')->get('default_visibility');
    $this->assertSame('community', $default, 'The site default is the shipped one.');
    $expected = FlexibleGroupContentVisibilityUpdate::calculateVisibility($default, [
      ['value' => 'public'],
      ['value' => 'community'],
      ['value' => 'group'],
    ]);
    $this->assertSame('community', $expected);
    $this->assertSame($expected, $this->onlyWelcome($group)->get('field_content_visibility')->value);
  }

  /**
   * Without a page type the group is still saved and one line is logged.
   *
   * A later call can then add the welcome.
   */
  public function testFailureLeavesTheGroupSavedLogsOnceAndCanBeRetried(): void {
    $storage = $this->container->get('entity_type.manager')->getStorage('taxonomy_term');
    $terms = $storage->loadByProperties(['vid' => 'topic_types']);
    $storage->delete($terms);

    $owner = $this->createPersona('fictional_owner');
    $group = $this->createGroupFor($owner, 'Fictional Garden Circle', 'public');

    $this->assertNotNull(Group::load($group->id()), 'The group was saved.');
    $this->assertCount(0, $this->topicsOf($group), 'No welcome was made.');

    $store = $this->container->get('keyvalue')->get('localnodes_group_seeds');
    $this->assertFalse($store->has('done:' . $group->id() . ':welcome'), 'No done marker was set.');

    $lines = array_values(array_filter($this->logged, static fn(array $entry): bool => $entry[0] === 'localnodes_group_seeds'));
    $this->assertCount(1, $lines, 'One line was logged.');
    $this->assertSame('A seed (@seed) could not be added to group @gid.', $lines[0][1]);
    $this->assertSame(['@seed', '@gid'], array_values(array_filter(array_keys($lines[0][2]), static fn($key): bool => str_starts_with((string) $key, '@'))));

    $this->container->get('entity_type.manager')->getStorage('taxonomy_term')
      ->create(['vid' => 'topic_types', 'name' => 'News'])->save();
    $this->container->get('localnodes_group_seeds.seeder')->seedGroup($group);
    $this->assertCount(1, $this->topicsOf($group), 'A later call added the welcome.');
  }

  /**
   * Each seed runs once per group, and a seed that failed is tried again.
   */
  public function testSeederRunsEachSeedOncePerGroupAndRetriesFailure(): void {
    $owner = $this->createPersona('fictional_owner');
    $group = $this->createGroupFor($owner, 'Fictional Garden Circle', 'public');

    $counting = new class() implements GroupSeedInterface {

      /**
       * How many times the seed ran.
       */
      public int $runs = 0;

      /**
       * {@inheritdoc}
       */
      public function id(): string {
        return 'counting';
      }

      /**
       * {@inheritdoc}
       */
      public function seed(GroupInterface $group): void {
        $this->runs++;
      }

    };
    $failing = new class() implements GroupSeedInterface {

      /**
       * How many times the seed ran.
       */
      public int $runs = 0;

      /**
       * {@inheritdoc}
       */
      public function id(): string {
        return 'failing';
      }

      /**
       * {@inheritdoc}
       */
      public function seed(GroupInterface $group): void {
        $this->runs++;
        throw new \RuntimeException('Content that must not reach the log.');
      }

    };
    $seeder = $this->container->get('localnodes_group_seeds.seeder');
    $seeder->addSeed($counting);
    $seeder->addSeed($failing);

    $seeder->seedGroup($group);
    $seeder->seedGroup($group);

    $this->assertSame(1, $counting->runs, 'A finished seed runs once.');
    $this->assertSame(2, $failing->runs, 'A failed seed is tried again on the next call.');
    foreach ($this->logged as $entry) {
      $this->assertStringNotContainsString('Content that must not reach the log.', $entry[1] . json_encode($entry[2]));
    }
  }

  /**
   * Removes every topic type, so the welcome cannot be made.
   */
  private function removeTopicTypes(): void {
    $storage = $this->container->get('entity_type.manager')->getStorage('taxonomy_term');
    $storage->delete($storage->loadByProperties(['vid' => 'topic_types']));
  }

  /**
   * Puts a topic type back, so the welcome can be made.
   */
  private function restoreTopicType(): void {
    $this->container->get('entity_type.manager')->getStorage('taxonomy_term')
      ->create(['vid' => 'topic_types', 'name' => 'News'])->save();
  }

  /**
   * Starts a new request as far as the seeder can tell, then saves the group.
   *
   * The group is loaded afresh and saved with no change, as a site does when
   * someone edits it later.
   */
  private function saveGroupInNewRequest(GroupInterface $group): void {
    drupal_static_reset('localnodes_group_seeds_failed');
    $fresh = Group::load($group->id());
    $fresh->save();
  }

  /**
   * The lines the seeds wrote to the log.
   *
   * @return array<int, array{string, string, array}>
   *   The entries.
   */
  private function seedLogLines(): array {
    return array_values(array_filter($this->logged, static fn(array $entry): bool => $entry[0] === 'localnodes_group_seeds'));
  }

  /**
   * A welcome that failed at creation comes back on the next group save.
   */
  public function testLaterGroupSaveAddsTheWelcomeThatFailedAtCreation(): void {
    $this->removeTopicTypes();
    $owner = $this->createPersona('fictional_owner');
    $group = $this->createGroupFor($owner, 'Fictional Garden Circle', 'public');
    $gid = $group->id();

    $store = $this->container->get('keyvalue')->get('localnodes_group_seeds');
    $this->assertCount(0, $this->topicsOf($group), 'No welcome at creation.');
    $this->assertTrue($store->has('failed:' . $gid . ':welcome'), 'The failure was written down.');
    $this->assertCount(1, $this->seedLogLines(), 'One line was logged at creation.');

    $this->restoreTopicType();
    $this->saveGroupInNewRequest($group);

    $this->assertCount(1, $this->topicsOf($group), 'The later save added exactly one welcome.');
    $this->assertTrue($store->has('done:' . $gid . ':welcome'), 'The welcome was written down as done.');
    $this->assertFalse($store->has('failed:' . $gid . ':welcome'), 'The failure marker is gone.');
    $this->assertCount(1, $this->seedLogLines(), 'The retry that worked logged nothing.');

    $this->saveGroupInNewRequest($group);
    $this->saveGroupInNewRequest($group);
    $this->assertCount(1, $this->topicsOf($group), 'Saving again adds nothing.');
    $this->assertCount(1, $this->seedLogLines(), 'Saving again logs nothing.');
  }

  /**
   * A welcome that keeps failing is tried three more times and then left.
   */
  public function testLaterGroupSavesTryThreeTimesAtMost(): void {
    $this->removeTopicTypes();
    $owner = $this->createPersona('fictional_owner');
    $group = $this->createGroupFor($owner, 'Fictional Garden Circle', 'public');
    $store = $this->container->get('keyvalue')->get('localnodes_group_seeds');
    $this->assertCount(1, $this->seedLogLines(), 'One line at creation.');

    foreach ([2, 3, 4] as $expected_lines) {
      $this->saveGroupInNewRequest($group);
      $this->assertCount($expected_lines, $this->seedLogLines(), 'Each later save that tries logs one line.');
    }
    $this->assertSame(3, $store->get('failed:' . $group->id() . ':welcome'), 'Three retries were counted.');

    $this->saveGroupInNewRequest($group);
    $this->saveGroupInNewRequest($group);
    $this->assertCount(4, $this->seedLogLines(), 'A fourth and fifth later save run nothing and log nothing.');

    $this->restoreTopicType();
    $this->saveGroupInNewRequest($group);
    $this->assertCount(0, $this->topicsOf($group), 'After the third retry nothing is tried, even once the types are back.');

    foreach ($this->seedLogLines() as $entry) {
      $this->assertSame('A seed (@seed) could not be added to group @gid.', $entry[1]);
      $this->assertSame(['@seed', '@gid'], array_values(array_filter(array_keys($entry[2]), static fn($key): bool => str_starts_with((string) $key, '@'))));
    }
  }

  /**
   * A group saved again inside the request that failed tries nothing.
   */
  public function testGroupSaveInTheFailingRequestDoesNotTryAgain(): void {
    $this->removeTopicTypes();
    $owner = $this->createPersona('fictional_owner');
    $group = $this->createGroupFor($owner, 'Fictional Garden Circle', 'public');
    $store = $this->container->get('keyvalue')->get('localnodes_group_seeds');

    $this->restoreTopicType();
    $group->set('label', 'Fictional Garden Circle, renamed');
    $group->save();
    $group->save();

    $this->assertCount(0, $this->topicsOf($group), 'No retry in the failing request.');
    $this->assertCount(1, $this->seedLogLines(), 'Nothing more was logged in the failing request.');
    $this->assertSame(0, $store->get('failed:' . $group->id() . ':welcome'), 'No retry was counted.');

    $this->saveGroupInNewRequest($group);
    $this->assertCount(1, $this->topicsOf($group), 'The next request adds the welcome.');
  }

  /**
   * A group whose welcome was never attempted gets none from being saved.
   */
  public function testNeverAttemptedGroupGetsNoWelcomeFromSaving(): void {
    $owner = $this->createPersona('fictional_owner');
    $group = $this->createGroupFor($owner, 'Fictional Garden Circle', 'public');
    $gid = $group->id();
    Node::load($this->onlyWelcome($group)->id())->delete();

    $store = $this->container->get('keyvalue')->get('localnodes_group_seeds');
    $store->delete('done:' . $gid . ':welcome');
    $store->delete('pending:' . $gid . ':welcome');
    $store->delete('failed:' . $gid . ':welcome');
    $this->assertCount(0, $this->topicsOf($group));

    $this->saveGroupInNewRequest($group);
    $this->saveGroupInNewRequest($group);

    $this->assertCount(0, $this->topicsOf($group), 'A save does not seed a group that has no failure marker.');
    $this->assertCount(0, $this->seedLogLines(), 'Nothing was logged.');
    $this->assertFalse($store->has('done:' . $gid . ':welcome'));
  }

  /**
   * A welcome an organiser deleted stays deleted when the group is saved.
   */
  public function testDeletedWelcomeStaysDeletedAfterLaterGroupSaves(): void {
    $owner = $this->createPersona('fictional_owner');
    $group = $this->createGroupFor($owner, 'Fictional Garden Circle', 'public');
    Node::load($this->onlyWelcome($group)->id())->delete();

    $this->saveGroupInNewRequest($group);
    $this->saveGroupInNewRequest($group);

    $this->assertCount(0, $this->topicsOf($group), 'The deleted welcome was not made again by a save.');
    $this->assertCount(0, $this->seedLogLines(), 'Nothing was logged.');
  }

  /**
   * The group's welcome is found while it is in the group, and not after.
   */
  public function testWelcomeForFindsTheWelcomeOnlyWhileItIsInTheGroup(): void {
    $welcome_seed = $this->container->get('localnodes_group_seeds.welcome');
    $owner = $this->createPersona('fictional_owner');
    $group = $this->createGroupFor($owner, 'Fictional Garden Circle', 'public');
    $other = $this->createGroupFor($owner, 'Fictional Choir Circle', 'public');

    $found = $welcome_seed->welcomeFor($group);
    $this->assertInstanceOf(NodeInterface::class, $found);
    $this->assertSame('Say Hello', $found->label());
    $this->assertSame((int) $this->onlyWelcome($group)->id(), (int) $found->id());
    $this->assertNotSame((int) $found->id(), (int) $welcome_seed->welcomeFor($other)->id(), 'Each group finds its own welcome.');

    // Taking the welcome out of the group, without deleting it, finds nothing.
    foreach ($group->getRelationshipsByEntity($found, 'group_node:topic') as $relationship) {
      $relationship->delete();
    }
    $this->assertNull($welcome_seed->welcomeFor($group), 'A welcome no longer in the group is not found.');
    $this->assertNotNull($welcome_seed->welcomeFor($other), 'The other group still finds its own.');

    // Deleting the other group's welcome finds nothing there either.
    Node::load($welcome_seed->welcomeFor($other)->id())->delete();
    $this->assertNull($welcome_seed->welcomeFor($other), 'A deleted welcome is not found.');
  }

  /**
   * A group that never had a welcome finds none.
   */
  public function testWelcomeForFindsNothingWhenGroupHasNoWelcome(): void {
    $this->removeTopicTypes();
    $owner = $this->createPersona('fictional_owner');
    $group = $this->createGroupFor($owner, 'Fictional Garden Circle', 'public');
    $this->assertNull($this->container->get('localnodes_group_seeds.welcome')->welcomeFor($group));
  }

  /**
   * Someone who joins later can open the welcome in each kind of group.
   *
   * @dataProvider visibilityProvider
   */
  public function testNewMemberCanOpenTheWelcome(string $visibility): void {
    $owner = $this->createPersona('fictional_owner');
    $group = $this->createGroupFor($owner, 'Fictional Garden Circle', $visibility);

    $member = $this->createPersona('fictional_member');
    $this->addMember($group, $member);

    $welcome = $this->container->get('localnodes_group_seeds.welcome')->welcomeFor($group);
    $this->assertInstanceOf(NodeInterface::class, $welcome, 'The welcome is found.');
    $this->assertTrue($welcome->access('view', $member), 'A new member can open the welcome in a ' . $visibility . ' group.');
  }

  /**
   * The kinds of group a new member can join.
   *
   * @return array<string, array{string}>
   *   The group's own visibility, by name.
   */
  public static function visibilityProvider(): array {
    return [
      'open group' => ['public'],
      'community group' => ['community'],
      'members-only group' => ['members'],
    ];
  }

  /**
   * Someone outside a members-only group cannot open its welcome.
   */
  public function testNonMemberCannotOpenMembersOnlyWelcome(): void {
    $owner = $this->createPersona('fictional_owner');
    $group = $this->createGroupFor($owner, 'Fictional Secret Circle', 'members');
    $member = $this->createPersona('fictional_member');
    $this->addMember($group, $member);
    $outsider = $this->createPersona('fictional_outsider');

    $welcome = $this->container->get('localnodes_group_seeds.welcome')->welcomeFor($group);
    $this->assertInstanceOf(NodeInterface::class, $welcome);
    $this->assertTrue($welcome->access('view', $member), 'A member can open it.');
    $this->assertFalse($welcome->access('view', $outsider), 'A signed-in non-member cannot open it.');
    $this->assertFalse($welcome->access('view', $this->anonymous()), 'A visitor cannot open it.');
  }

  /**
   * The welcome's words are plain, and the wording check can fail.
   */
  public function testWelcomeWordsArePlainAndFreeOfBannedWords(): void {
    $this->assertSame('points', $this->bannedWordIn('Earn points today'), 'The word check catches a banned word.');
    $this->assertSame('missing out', $this->bannedWordIn('Do not keep Missing Out on this'), 'The word check catches a phrase in any case.');
    $this->assertNull($this->bannedWordIn('Welcome to the group.'), 'The word check leaves plain text alone.');

    $owner = $this->createPersona('fictional_owner');
    $group = $this->createGroupFor($owner, 'Fictional Garden Circle', 'public');
    $welcome = $this->onlyWelcome($group);

    $title = (string) $welcome->label();
    $body = (string) $welcome->get('body')->value;
    $this->assertNotSame('', $body);
    $this->assertSame('plain_text', $welcome->get('body')->format);
    $this->assertSame($body, strip_tags($body), 'The body holds no markup.');
    $this->assertNull($this->bannedWordIn($title), 'The title holds no banned word.');
    $this->assertNull($this->bannedWordIn($body), 'The body holds no banned word.');
    $this->assertDoesNotMatchRegularExpression('/[!]|\b(now|today|hurry|quick|limited)\b/i', $title . ' ' . $body, 'No urgency.');
  }

}
