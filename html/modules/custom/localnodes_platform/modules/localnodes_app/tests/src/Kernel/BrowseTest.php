<?php

declare(strict_types=1);

namespace Drupal\Tests\localnodes_app\Kernel;

use Drupal\Core\Session\AccountInterface;
use Drupal\Core\Session\AnonymousUserSession;
use Drupal\group\Entity\GroupInterface;
use Drupal\localnodes_app\Pages;
use Drupal\node\Entity\Node;
use Drupal\node\NodeInterface;
use Drupal\social_post\Entity\Post;
use Drupal\social_post\Entity\PostInterface;

/**
 * The feed, finding things, and joining and leaving a group.
 *
 * @group localnodes_app
 * @group house_privacy
 */
final class BrowseTest extends AppKernelTestBase {

  protected static $modules = ['dropdown', 'social_post'];

  protected function setUp(): void {
    parent::setUp();
    $this->installEntitySchema('post');
    $this->installShippedConfig('social_post', ['social_post.post_type.post']);
    foreach (['field_post', 'field_visibility', 'field_recipient_group', 'field_recipient_user'] as $name) {
      $this->installShippedConfig('social_post', ["field.storage.post.$name", "field.field.post.post.$name"]);
    }
    $this->installShippedConfig('social_group_flexible_group', ['field.storage.group.field_group_allowed_join_method', 'field.field.group.flexible_group.field_group_allowed_join_method']);
    // What Open Social gives visitors.
    user_role_grant_permissions('anonymous', ['access content', 'access comments', 'view public posts', 'view published post entities', 'view public flexible_group group', 'view node.event.field_content_visibility:public content', 'view node.topic.field_content_visibility:public content']);
    user_role_grant_permissions('verified', ['view community posts', 'view public posts', 'view published post entities']);
  }

  public function testNothingOfAMembersOnlyGroupShowsToAnyoneElse(): void {
    $secret = $this->group('Evening Hosts', 'members');
    $topic = $this->topic($secret, 'Who has the keys', 'group');
    $event = $this->event($secret, ['title' => 'Quiet dinner', 'field_content_visibility' => 'group']);
    $post = $this->post('Bring the blue door code', '3', $secret);
    // Even one marked for the whole community would name the group.
    $this->post('Dinner moved', '2', $secret);

    $this->assertEqualsCanonicalizing(['topic', 'event', 'post', 'post'], array_column($this->ask($this->member, 'feed')['items'], 'kind'));
    $this->assertSame([$secret->uuid()], $this->ids('findGroups', $this->member));
    $this->assertSame([$event->uuid()], $this->ids('findEvents', $this->member));
    $this->assertSame([$topic->uuid()], $this->ids('findTopics', $this->member));
    $this->assertSame([$topic->uuid()], array_column($this->ask($this->member, 'groupTopics', $secret->uuid())['items'], 'id'));
    $this->assertSame('Evening Hosts', $this->ask($this->member, 'topic', $topic->uuid())['group']['title']);

    $nothing = ['items' => [], 'next' => NULL];
    foreach (['feed', 'findGroups', 'findEvents', 'findTopics'] as $call) {
      $this->assertSame($nothing, $this->ask($this->outsider, $call), $call);
      $this->assertSame($nothing, $this->ask(new AnonymousUserSession(), $call), $call);
    }
    foreach ([['topic', $topic], ['groupTopics', $secret], ['join', $secret], ['leave', $secret], ['topic', $post], ['topic', $event]] as [$call, $item]) {
      $this->ask($this->outsider, $call, $item->uuid(), 404);
    }
    $this->assertFalse((bool) $secret->getMember($this->outsider));
  }

  public function testVisitorsSeeWhatTheSiteShowsThem(): void {
    $visitor = new AnonymousUserSession();
    $this->config('system.site')->set('name', 'Hillside')->save();
    user_role_grant_permissions('anonymous', ['access content']);
    $this->assertSame(['name' => 'Hillside', 'visitors' => TRUE], $this->ask($visitor, 'community'));
    user_role_revoke_permissions('anonymous', ['access content']);
    $this->assertFalse($this->ask($this->member, 'community')['visitors']);
    user_role_grant_permissions('anonymous', ['access content']);

    $open = $this->group('Hillside Builders', 'public');
    $open->set('field_group_allowed_join_method', 'direct')->save();
    $inside = $this->group('Neighbours', 'community');
    $seen = [
      'topic' => $this->topic($open, 'Tool list', 'public'),
      'event' => $this->event($open),
      'post' => $this->post('Hello all', '1', $open),
    ];
    foreach ([$open, $inside] as $group) {
      $this->topic($group, 'For people here', 'community');
      $this->event($group, ['field_content_visibility' => 'community']);
      $this->post('For people here', '2', $group);
    }
    // As on the site: open to all, but its group is not named.
    $loose = $this->topic($inside, 'Open to all', 'public', 1600000000);

    $this->assertEqualsCanonicalizing([...array_keys($seen), 'topic'], array_column($this->ask($visitor, 'feed')['items'], 'kind'));
    $this->assertSame([$open->uuid()], $this->ids('findGroups', $visitor));
    $this->assertSame([$seen['event']->uuid()], $this->ids('findEvents', $visitor));
    $this->assertSame([$seen['topic']->uuid(), $loose->uuid()], $this->ids('findTopics', $visitor));
    $this->assertNull($this->ask($visitor, 'topic', $loose->uuid())['group']);
    foreach (['groupTopics' => 'topic', 'groupPosts' => 'post'] as $call => $kind) {
      $this->assertSame([$seen[$kind]->uuid()], array_column($this->ask($visitor, $call, $open->uuid())['items'], 'id'));
    }
    $this->ask($visitor, 'group', $inside->uuid(), 404);
    $group = $this->ask($visitor, 'group', $open->uuid());
    $this->assertSame(['none', 'open', FALSE], [$group['membership'], $group['join'], $group['canLeave']]);
    $event = $this->ask($visitor, 'event', $seen['event']->uuid());
    $this->assertSame(['state' => 'sign-in', 'canCancel' => FALSE], $event['signup']);
    user_role_grant_permissions('anonymous', ['post comments']);
    foreach ($seen as $kind => $item) {
      $this->assertFalse($this->ask($visitor, $kind, $item->uuid())['canComment']);
      $this->ask($visitor, 'comments', "{$kind}s/{$item->uuid()}");
    }
    foreach (['join', 'leave'] as $call) {
      $this->ask($visitor, $call, $open->uuid(), 401);
    }
    $this->ask($visitor, 'createOptions', NULL, 401);

    $this->assertNotNull($this->ask($visitor, 'topic', $seen['topic']->uuid())['author']);
    $this->siteOwner->block()->save();
    $this->assertNull($this->ask($visitor, 'topic', $seen['topic']->uuid())['author'], 'A switched-off account is not named, as in the search.');
  }

  public function testWhatIsLeftOutShowsNowhereInTheParts(): void {
    $open = $this->group('Hillside Builders', 'public');
    $secret = $this->group('Evening Hosts', 'members');
    $seen = [];
    foreach (range(1, 45) as $n) {
      // Three things share each moment, so the parts end among equals.
      $at = 1700000000 + intdiv($n, 3);
      $this->topic($secret, "Hidden $n", 'group', $at);
      $seen[] = $n % 2 ? $this->topic($open, "Topic $n", 'public', $at)->uuid() : $this->post("Post $n", '2', NULL, $at)->uuid();
    }
    $found = [];
    $sizes = [];
    $after = NULL;
    do {
      $part = $this->ask($this->outsider, 'feed', NULL, 200, ['after' => $after]);
      $sizes[] = count($part['items']);
      array_push($found, ...$part['items']);
      $after = $part['next'];
    } while ($after);
    $this->assertSame([Pages::SIZE, Pages::SIZE, 5], $sizes);
    $this->assertEqualsCanonicalizing($seen, array_map(static fn (array $item): string => $item[$item['kind']]['id'], $found));
    $at = array_map('strtotime', array_column($found, 'at'));
    $sorted = $at;
    rsort($sorted);
    $this->assertSame($sorted, $at);
  }

  public function testAPartThatIsJustFullIsTheLast(): void {
    $group = $this->group('Hillside Builders', 'public');
    $secret = $this->group('Evening Hosts', 'members');
    foreach (range(1, Pages::SIZE) as $n) {
      $this->topic($group, "Topic $n", 'public', 1700000000 + $n);
    }
    $this->topic($secret, 'Older and hidden', 'group', 1600000000);
    $part = $this->ask($this->outsider, 'findTopics');
    $this->assertCount(Pages::SIZE, $part['items']);
    $this->assertNull($part['next']);
  }

  public function testFindingGoesByTheWordsInANameInAnyOrder(): void {
    foreach (['Creek Walkers', 'Creek 100% Clean', 'Hillside Builders'] as $title) {
      $this->createFlexibleGroup($title, 'public');
    }
    $find = fn (string $words): array => array_column($this->ask($this->outsider, 'findGroups', NULL, 200, ['q' => $words])['items'], 'title');
    $this->assertSame(['Creek 100% Clean', 'Creek Walkers', 'Hillside Builders'], $find(' '));
    $this->assertSame(['Creek Walkers'], $find('walk creek'));
    $this->assertSame(['Creek 100% Clean'], $find('%'));
    $this->assertSame([], $find('_reek'));
  }

  public function testEventsThatAreOverAndProfilePostsAreLeftOut(): void {
    $group = $this->group('Hillside Builders', 'public');
    $this->event($group, ['title' => 'Past', 'field_event_date' => '2020-01-01T10:00:00', 'field_event_date_end' => '2020-01-01T12:00:00']);
    $this->event($group, ['title' => 'Later', 'field_event_date' => '2090-05-01T10:00:00', 'field_event_date_end' => '2090-05-01T12:00:00']);
    $this->event($group, ['title' => 'Sooner', 'field_event_date' => '2090-04-01T10:00:00', 'field_event_date_end' => '2090-04-01T12:00:00']);
    $this->post('Happy birthday', '2')->set('field_recipient_user', $this->member->id())->save();
    $this->post('Draft', '2')->set('status', 0)->save();
    $this->assertSame(['Sooner', 'Later'], array_column($this->ask($this->outsider, 'findEvents')['items'], 'title'));
    $this->assertCount(2, $this->ask($this->outsider, 'feed')['items']);
  }

  public function testAMadeUpPlaceInAListIsRefused(): void {
    $place = static fn (mixed $value): string => base64_encode((string) json_encode($value));
    foreach (['x', ['a' => 'b'], $place(5), $place([1, 'node', 1]), $place([[1], 'topic', 1]), $place([1, 'topic', '1 OR 1'])] as $after) {
      $this->assertSame('after', $this->ask($this->member, 'feed', NULL, 422, ['after' => $after])['field']);
    }
  }

  public function testJoiningAndLeavingAnOpenGroup(): void {
    $group = $this->withWay($this->group('Hillside Builders', 'public'), 'direct');
    $this->assertSame(['open', FALSE], $this->membership($this->ask($this->outsider, 'group', $group->uuid())));
    foreach ([1, 2] as $time) {
      $joined = $this->ask($this->outsider, 'join', $group->uuid());
      $this->assertSame(['member', 'open', TRUE], [$joined['membership'], ...$this->membership($joined)], "Join $time");
      $this->assertCount(1, array_filter($group->getMembers(), fn ($member): bool => (int) $member->getUser()->id() === (int) $this->outsider->id()));
    }
    foreach ([1, 2] as $time) {
      $this->assertSame('none', $this->ask($this->outsider, 'leave', $group->uuid())['membership'], "Leave $time");
      $this->assertFalse((bool) $group->getMember($this->outsider));
    }
  }

  public function testNobodyJoinsAGroupThatDecidesWhoGetsIn(): void {
    foreach (['request' => 'request-only', 'added' => 'closed'] as $way => $told) {
      $group = $this->withWay($this->group("By $way", 'public'), $way);
      $this->assertSame($told, $this->ask($this->outsider, 'group', $group->uuid())['join']);
      $this->ask($this->outsider, 'join', $group->uuid(), 409);
      $this->assertFalse((bool) $group->getMember($this->outsider));
    }
  }

  public function testLeavingAGroupThatThenHidesItselfIsNotThereAnyMore(): void {
    $secret = $this->withWay($this->group('Evening Hosts', 'members'), 'added');
    $this->ask($this->member, 'leave', $secret->uuid(), 404);
    $this->assertFalse((bool) $secret->getMember($this->member));
    $this->assertSame([], $this->ids('findGroups', $this->member));
  }

  public function testTheOnlyOrganizerStays(): void {
    // Whoever makes a group is its first organizer.
    $group = $this->withWay($this->group('Hillside Builders', 'public'), 'direct');
    $this->assertTrue($this->ask($this->member, 'group', $group->uuid())['canLeave']);
    $this->assertFalse($this->ask($this->siteOwner, 'group', $group->uuid())['canLeave']);
    $this->ask($this->siteOwner, 'leave', $group->uuid(), 409);
    $this->assertTrue((bool) $group->getMember($this->siteOwner));

    $group->addMember($this->outsider, ['group_roles' => ['flexible_group-group_manager']]);
    $this->assertSame('none', $this->ask($this->siteOwner, 'leave', $group->uuid())['membership']);
    $this->assertFalse($this->ask($this->outsider, 'group', $group->uuid())['canLeave']);
  }

  private function membership(array $group): array {
    return [$group['join'], $group['canLeave']];
  }

  private function ids(string $call, AccountInterface $who): array {
    return array_column($this->ask($who, $call)['items'], 'id');
  }

  private function withWay(GroupInterface $group, string $way): GroupInterface {
    $group->set('field_group_allowed_join_method', $way)->save();
    return $group;
  }

  private function topic(GroupInterface $group, string $title, string $visibility, int $at = 1700000000): NodeInterface {
    $topic = Node::create(['type' => 'topic', 'uid' => $this->siteOwner->id(), 'status' => 1, 'title' => $title, 'created' => $at, 'field_content_visibility' => $visibility]);
    $topic->save();
    $group->addRelationship($topic, 'group_node:topic');
    return $topic;
  }

  private function post(string $text, string $visibility, ?GroupInterface $group = NULL, int $at = 1700000000): PostInterface {
    $post = Post::create(['type' => 'post', 'user_id' => $this->siteOwner->id(), 'status' => 1, 'created' => $at, 'field_post' => $text, 'field_visibility' => $visibility, 'field_recipient_group' => $group?->id()]);
    $post->save();
    return $post;
  }

}
