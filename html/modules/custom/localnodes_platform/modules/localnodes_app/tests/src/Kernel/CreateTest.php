<?php

declare(strict_types=1);

namespace Drupal\Tests\localnodes_app\Kernel;

use Drupal\Core\Session\AccountInterface;
use Drupal\Core\Session\AnonymousUserSession;
use Drupal\group\Entity\Group;
use Drupal\group\Entity\GroupInterface;
use Drupal\node\Entity\Node;
use Drupal\taxonomy\Entity\Term;

/**
 * Starting groups, and adding events and topics.
 *
 * @group localnodes_app
 * @group house_privacy
 */
final class CreateTest extends AppKernelTestBase {

  protected static $modules = ['activity_creator', 'dynamic_entity_reference', 'message'];

  private Term $type;

  protected function setUp(): void {
    parent::setUp();
    $this->installEntitySchema('activity');
    $this->installEntitySchema('message');
    $this->installConfig(['activity_creator']);
    foreach (['field_group_allowed_join_method', 'field_group_allowed_visibility'] as $name) {
      $this->installShippedConfig('social_group_flexible_group', ["field.storage.group.$name", "field.field.group.flexible_group.$name"]);
    }
    $this->installShippedConfig('social_group', ['field.storage.group.field_group_description', 'social_group.settings']);
    $this->installShippedConfig('social_group_flexible_group', ['field.field.group.flexible_group.field_group_description']);
    user_role_grant_permissions('verified', ['create flexible_group group', 'create topic content', 'create event content', 'access content']);
    $this->type = Term::create(['vid' => 'topic_types', 'name' => 'News']);
    $this->type->save();
  }

  public function testAGroupStartsWithItsMakerAsOrganizerAndOnlyOnce(): void {
    $new = $this->newGroup(['visibility' => 'members', 'join' => 'closed']);
    $made = $this->send($this->member, 'createGroup', $new, 201);
    $this->assertSame([$new['id'], 'Seed Swap', 'members', 'closed', 'member', 1], [$made['id'], $made['title'], $made['visibility'], $made['join'], $made['membership'], $made['memberCount']]);
    $this->assertSame("Bring <b>seeds</b>.\nAnd tea.\n\nAll welcome.", $made['about']);
    $this->assertSame($made, $this->send($this->member, 'createGroup', ['title' => 'Second try'] + $new, 201));

    $group = $this->groupOf($new['id']);
    $this->assertTrue($group->hasPermission('administer members', $this->member));
    $this->assertSame(['group'], array_column($group->get('field_group_allowed_visibility')->getValue(), 'value'));

    // Someone else's id says nothing about what is behind it.
    $this->assertSame(['error' => 'conflict'], $this->send($this->outsider, 'createGroup', $new, 409));
    $this->ask($this->outsider, 'group', $new['id'], 404);
  }

  public function testATopicAndAnEventGoWhereTheyWereSent(): void {
    $secret = $this->placeWith('Evening Hosts', 'members', ['group']);
    $topic = $this->newTopic(['groupId' => $secret->uuid(), 'visibility' => 'members']);
    $made = $this->send($this->member, 'createTopic', $topic, 201);
    $this->assertSame(['Evening Hosts', 'News', 'member', 'Two <script>'], [$made['group']['title'], $made['type'], $made['author']['name'], $made['body']]);
    $this->assertSame($made, $this->send($this->member, 'createTopic', $topic, 201));
    $this->assertCount(1, $secret->getRelationships('group_node:topic'));

    $event = $this->newEvent(['groupId' => $secret->uuid(), 'visibility' => 'members']);
    $made = $this->send($this->member, 'createEvent', $event, 201);
    $this->assertSame(['Evening Hosts', 'Barn', 'open'], [$made['group']['title'], $made['location'], $made['signup']['state']]);
    $this->assertSame('2090-07-01T16:00:00', $this->nodeOf($event['id'])->get('field_event_date')->value);

    $this->ask($this->outsider, 'topic', $topic['id'], 404);
    $this->ask($this->outsider, 'event', $event['id'], 404);
    $this->send($this->outsider, 'createTopic', $topic, 409);
    // An id names one kind of thing.
    $this->send($this->member, 'createEvent', ['id' => $topic['id']] + $event, 409);
  }

  public function testNobodyAddsToAGroupTheyAreNotInOrMoreOpenlyThanItAllows(): void {
    $secret = $this->placeWith('Evening Hosts', 'members', ['group']);
    $open = $this->placeWith('Hillside Builders', 'public', ['public', 'community', 'group']);
    $this->assertSame([NULL, 'Evening Hosts', 'Hillside Builders'], array_map(static fn (array $place): ?string => $place['group']['title'] ?? NULL, $this->ask($this->member, 'createOptions')['places']));
    $theirs = $this->ask($this->outsider, 'createOptions');
    $this->assertSame([['group' => NULL, 'events' => ['public', 'community'], 'topics' => ['public', 'community'], 'posts' => []]], $theirs['places']);

    $refused = fn (AccountInterface $who, array $values): array => array_slice($this->send($who, 'createTopic', $this->newTopic($values), 422), 1);
    $hidden = $refused($this->outsider, ['groupId' => $secret->uuid(), 'visibility' => 'members']);
    $this->assertSame('groupId', $hidden['field']);
    $this->assertSame($hidden, $refused($this->outsider, ['groupId' => $this->uuid()]), 'A hidden group is refused like one that is not there.');
    $this->assertSame($hidden, $refused($this->outsider, ['groupId' => $open->uuid()]));
    $this->assertSame('visibility', $refused($this->member, ['groupId' => $secret->uuid(), 'visibility' => 'public'])['field']);
    $this->assertSame('visibility', $refused($this->member, ['groupId' => NULL, 'visibility' => 'members'])['field']);
    $this->assertSame(0, $this->made('node'));
  }

  public function testWhoMayNotCreateIsToldSoAndRefused(): void {
    user_role_revoke_permissions('verified', ['create flexible_group group', 'create topic content']);
    $may = $this->ask($this->member, 'createOptions');
    $this->assertNull($may['group']);
    $this->assertSame([[]], array_column($may['places'], 'topics'));
    $this->send($this->member, 'createGroup', $this->newGroup(), 409);
    $this->send($this->member, 'createTopic', $this->newTopic(), 409);
    foreach (['createGroup' => $this->newGroup(), 'createTopic' => $this->newTopic(), 'createEvent' => $this->newEvent()] as $call => $new) {
      $this->send(new AnonymousUserSession(), $call, $new, 401);
    }
    $this->assertSame([0, 0], [$this->made('node'), $this->made('group')]);
  }

  public function testWhatCannotBeUsedIsNamedAndNothingIsMade(): void {
    $wrong = [
      'createGroup' => [['id' => 'x'], ['title' => ' '], ['title' => str_repeat('x', 256)], ['about' => ''], ['visibility' => 'secret'], ['join' => NULL]],
      'createTopic' => [['title' => ['x']], ['body' => 5], ['typeId' => $this->uuid()]],
      'createEvent' => [['startsAt' => 'soon'], ['startsAt' => '2090-02-31T10:00:00Z'], ['endsAt' => '2089-01-01T10:00:00Z'], ['allDay' => 'no'], ['location' => ['x']]],
    ];
    foreach ($wrong as $call => $cases) {
      foreach ($cases as $case) {
        $new = match ($call) {
          'createGroup' => $this->newGroup($case),
          'createTopic' => $this->newTopic($case),
          'createEvent' => $this->newEvent($case),
        };
        $answer = $this->send($this->member, $call, $new, 422);
        $this->assertSame(array_key_first($case), $answer['field'], $call . ' ' . json_encode($case));
        $this->assertNotSame('', $answer['message']);
      }
    }
    $this->assertSame([0, 0], [$this->made('node'), $this->made('group')]);
  }

  public function testAnAllDayEventIsTheSameDayEverywhere(): void {
    $new = $this->newEvent(['allDay' => TRUE, 'startsAt' => '2090-07-01T00:00:00-06:00', 'endsAt' => '2090-07-02T23:59:00-06:00']);
    foreach (['America/Denver' => '-06:00', 'Asia/Tokyo' => '+09:00'] as $zone => $offset) {
      date_default_timezone_set($zone);
      $made = $this->send($this->member, 'createEvent', $new, 201);
      $this->assertSame(["2090-07-01T00:00:00$offset", "2090-07-02T00:00:00$offset"], [$made['startsAt'], $made['endsAt']]);
    }
  }

  public function testATimeWithoutAnOffsetIsInThePersonsOwnZone(): void {
    date_default_timezone_set('America/Denver');
    $made = $this->send($this->member, 'createEvent', $this->newEvent(['startsAt' => '2090-07-01T10:00', 'endsAt' => '2090-07-01T12:00']), 201);
    $this->assertSame(['2090-07-01T10:00:00-06:00', '2090-07-01T12:00:00-06:00'], [$made['startsAt'], $made['endsAt']]);
  }

  private function newGroup(array $values = []): array {
    return $values + ['id' => $this->uuid(), 'title' => 'Seed Swap', 'about' => "Bring <b>seeds</b>.\nAnd tea.\n\nAll welcome.", 'visibility' => 'community', 'join' => 'open'];
  }

  private function newTopic(array $values = []): array {
    return $values + ['id' => $this->uuid(), 'title' => 'Which seeds', 'body' => 'Two <script>', 'typeId' => $this->type->uuid(), 'groupId' => NULL, 'visibility' => 'community'];
  }

  private function newEvent(array $values = []): array {
    return $values + [
      'id' => $this->uuid(), 'title' => 'Swap day', 'description' => 'Come by', 'startsAt' => '2090-07-01T10:00:00-06:00', 'endsAt' => '2090-07-01T12:00:00-06:00',
      'allDay' => FALSE, 'location' => 'Barn', 'groupId' => NULL, 'visibility' => 'community',
    ];
  }

  private function placeWith(string $title, string $visibility, array $content): GroupInterface {
    $group = $this->group($title, $visibility);
    $group->set('field_group_allowed_visibility', $content)->save();
    return $group;
  }

  private function uuid(): string {
    return $this->container->get('uuid')->generate();
  }

  private function groupOf(string $uuid): GroupInterface {
    return Group::load(current($this->container->get('entity_type.manager')->getStorage('group')->getQuery()->accessCheck(FALSE)->condition('uuid', $uuid)->execute()));
  }

  private function nodeOf(string $uuid): Node {
    return Node::load(current($this->container->get('entity_type.manager')->getStorage('node')->getQuery()->accessCheck(FALSE)->condition('uuid', $uuid)->execute()));
  }

  private function made(string $type): int {
    return (int) $this->container->get('entity_type.manager')->getStorage($type)->getQuery()->accessCheck(FALSE)->count()->execute();
  }

  private function send(AccountInterface $who, string $call, array $new, int $status): array {
    return $this->ask($who, $call, NULL, $status, [], $new);
  }

}
