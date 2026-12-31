<?php

declare(strict_types=1);

namespace Drupal\Tests\localnodes_app\Kernel;

use Drupal\comment\CommentInterface;
use Drupal\comment\Entity\Comment;
use Drupal\comment\Plugin\Field\FieldType\CommentItemInterface;
use Drupal\Core\Session\AccountInterface;
use Drupal\Core\Session\AnonymousUserSession;
use Drupal\group\Entity\GroupInterface;
use Drupal\localnodes_app\Pages;
use Drupal\node\Entity\Node;
use Drupal\node\NodeInterface;
use Drupal\social_post\Entity\Post;
use Drupal\social_post\Entity\PostInterface;

/**
 * Posting, and reading and adding comments.
 *
 * @group localnodes_app
 * @group house_privacy
 */
final class ConversationTest extends AppKernelTestBase {

  protected static $modules = ['activity_creator', 'dropdown', 'dynamic_entity_reference', 'group_core_comments', 'message', 'social_comment', 'social_post'];

  protected function setUp(): void {
    parent::setUp();
    foreach (['post', 'activity', 'message'] as $type) {
      $this->installEntitySchema($type);
    }
    $this->installConfig(['activity_creator']);
    // As installing the comment module does: keep the counts.
    $this->container->get('state')->set('comment.maintain_entity_statistics', TRUE);
    $this->installShippedConfig('social_post', ['social_post.post_type.post', 'comment.type.post_comment']);
    foreach (['field_post', 'field_visibility', 'field_recipient_group', 'field_recipient_user', 'field_post_comments'] as $name) {
      $this->installShippedConfig('social_post', ["field.storage.post.$name", "field.field.post.post.$name"]);
    }
    $this->installShippedConfig('social_comment', ['comment.type.comment', 'field.storage.comment.field_comment_body', 'field.field.comment.comment.field_comment_body']);
    $this->installShippedConfig('social_post', ['field.field.comment.post_comment.field_comment_body']);
    foreach (['topic', 'event'] as $kind) {
      $this->installShippedConfig("social_$kind", ["field.storage.node.field_{$kind}_comments", "field.field.node.$kind.field_{$kind}_comments"]);
    }
    foreach (['field_group_allowed_join_method', 'field_group_allowed_visibility'] as $name) {
      $this->installShippedConfig('social_group_flexible_group', ["field.storage.group.$name", "field.field.group.flexible_group.$name"]);
    }
    $this->installShippedConfig('social_group', ['social_group.settings']);
    user_role_grant_permissions('verified', [
      'access content', 'view community posts', 'view public posts', 'view published post entities', 'add post entities',
      'access comments', 'post comments', 'skip comment approval',
    ]);
  }

  public function testAPostGoesWhereItWasSentAndOnlyOnce(): void {
    $secret = $this->placeWith('Evening Hosts', 'members', ['group']);
    $new = $this->newPost(['groupId' => $secret->uuid(), 'visibility' => 'members']);
    $made = $this->ask($this->member, 'createPost', NULL, 201, [], $new);
    $this->assertSame([$new['id'], "Bring <b>tea</b>.\n\nAnd cups.", 'member', 'Evening Hosts', 0, TRUE], [$made['id'], $made['text'], $made['author']['name'], $made['group']['title'], $made['commentCount'], $made['canComment']]);
    $this->assertSame($made, $this->ask($this->member, 'createPost', NULL, 201, [], ['text' => 'Again'] + $new));
    $this->assertSame($made, $this->ask($this->member, 'post', $new['id']));
    $this->assertSame([$made], $this->ask($this->member, 'groupPosts', $secret->uuid())['items']);
    $this->assertSame('3', current(Post::loadMultiple())->get('field_visibility')->value);

    $this->ask($this->outsider, 'post', $new['id'], 404);
    $this->ask($this->outsider, 'groupPosts', $secret->uuid(), 404);
    $this->ask($this->outsider, 'createPost', NULL, 409, [], $new);
    $hidden = $this->ask($this->outsider, 'createPost', NULL, 422, [], $this->newPost(['groupId' => $secret->uuid(), 'visibility' => 'members']));
    $this->assertSame($hidden, $this->ask($this->outsider, 'createPost', NULL, 422, [], $this->newPost(['groupId' => $this->uuid()])));
    $this->assertSame('visibility', $this->ask($this->member, 'createPost', NULL, 422, [], ['visibility' => 'community'] + $this->newPost(['groupId' => $secret->uuid()]))['field']);
    $this->assertSame('text', $this->ask($this->member, 'createPost', NULL, 422, [], $this->newPost(['text' => ' ']))['field']);
    $this->ask(new AnonymousUserSession(), 'createPost', NULL, 401, [], $this->newPost());
    $this->assertCount(1, Post::loadMultiple());
  }

  public function testAGroupMayKeepPostsToItsOrganizers(): void {
    $group = $this->placeWith('Hillside Builders', 'public', ['public', 'community', 'group']);
    $posts = fn (AccountInterface $who): array => array_column($this->ask($who, 'createOptions')['places'], 'posts');
    $this->assertSame([['public', 'community'], ['public', 'community', 'members']], $posts($this->member));
    $this->assertSame([['public', 'community']], $posts($this->outsider));

    $this->installShippedConfig('social_group_flexible_group', ['field.storage.group.field_group_posts_enabled', 'field.field.group.flexible_group.field_group_posts_enabled']);
    $group = $this->container->get('entity_type.manager')->getStorage('group')->loadUnchanged($group->id());
    $group->set('field_group_posts_enabled', 0)->save();
    $this->assertSame([['public', 'community']], $posts($this->member));
    $this->ask($this->member, 'createPost', NULL, 409, [], $this->newPost(['groupId' => $group->uuid(), 'visibility' => 'community']));

    user_role_revoke_permissions('verified', ['add post entities']);
    $this->ask($this->member, 'createPost', NULL, 409, [], $this->newPost());
    $this->assertSame([], Post::loadMultiple());
  }

  public function testCommentsAreReadOldestFirstWithAnswersAfterTheirComment(): void {
    $topic = $this->topic($this->group('Hillside Builders', 'public'), 'public');
    $say = fn (string $text, ?string $to = NULL): array => $this->say($this->member, "topics/{$topic->uuid()}", ['text' => $text, 'replyTo' => $to]);
    $first = $say("One <b>\n\nTwo");
    $second = $say('Second');
    $answer = $say('Answer', $first['id']);
    $this->assertSame(["One <b>\n\nTwo", 'member', NULL, $first['id']], [$first['text'], $first['author']['name'], $first['replyTo'], $answer['replyTo']]);
    $this->assertSame(['items' => [$first, $answer, $second], 'next' => NULL], $this->ask($this->outsider, 'comments', "topics/{$topic->uuid()}"));
    $this->assertSame([3, 3], [$this->ask($this->outsider, 'topic', $topic->uuid())['commentCount'], $this->ask($this->outsider, 'findTopics')['items'][0]['commentCount']]);

    // An answer to an answer, and to a comment somewhere else.
    $other = $this->topic($this->group('Creek Walkers', 'public'), 'public');
    foreach ([[$topic, $answer['id']], [$other, $first['id']], [$topic, $this->uuid()], [$topic, 5]] as [$on, $to]) {
      $this->assertSame('replyTo', $this->say($this->member, "topics/{$on->uuid()}", ['replyTo' => $to], 422)['field']);
    }
    // One taken down is not there, and its answer doesn't point at it.
    $this->load($first['id'])->setUnpublished()->save();
    $left = $this->ask($this->outsider, 'comments', "topics/{$topic->uuid()}")['items'];
    $this->assertSame([['Answer', NULL], ['Second', NULL]], array_map(static fn (array $one): array => [$one['text'], $one['replyTo']], $left));
    $this->assertSame(2, $this->ask($this->outsider, 'topic', $topic->uuid())['commentCount']);
    $this->say($this->member, "topics/{$topic->uuid()}", ['replyTo' => $first['id']], 422);
  }

  public function testTheSameCommentSentTwiceIsOne(): void {
    $group = $this->group('Hillside Builders', 'public');
    $topic = $this->topic($group, 'public');
    $new = ['id' => $this->uuid(), 'text' => 'Hello'];
    $made = $this->say($this->member, "topics/{$topic->uuid()}", $new);
    $this->assertSame($made, $this->say($this->member, "topics/{$topic->uuid()}", $new));
    $this->say($this->member, "topics/{$this->topic($group, 'public')->uuid()}", $new, 409);
    $this->say($this->outsider, "topics/{$topic->uuid()}", $new, 409);
    $this->assertSame('text', $this->say($this->member, "topics/{$topic->uuid()}", ['text' => ''], 422)['field']);
    $this->assertCount(1, Comment::loadMultiple());
  }

  public function testNothingSaidInAMembersOnlyGroupShowsToAnyoneElse(): void {
    $secret = $this->group('Evening Hosts', 'members');
    $on = [
      'topics' => $this->topic($secret, 'group'),
      'events' => $this->event($secret, ['field_content_visibility' => 'group']),
      'posts' => $this->post('3', $secret),
      // This one's own page is open to the community, but names the group.
      'posts ' => $this->post('2', $secret),
    ];
    foreach ($on as $kind => $item) {
      $address = trim($kind) . "/{$item->uuid()}";
      $this->say($this->member, $address);
      $this->assertCount(1, $this->ask($this->member, 'comments', $address)['items']);
      $this->ask($this->outsider, 'comments', $address, 404);
      $this->say($this->outsider, $address, [], 404);
      $this->ask(new AnonymousUserSession(), 'comments', $address, 401);
      $this->say(new AnonymousUserSession(), $address, [], 401);
    }
    $this->assertCount(4, Comment::loadMultiple());
    // An item answers under its own kind only.
    $this->ask($this->member, 'comments', "events/{$on['topics']->uuid()}", 404);
    $this->ask($this->member, 'comments', "posts/{$on['topics']->uuid()}", 404);
  }

  public function testOnlyMembersCommentInAnOpenGroup(): void {
    $group = $this->group('Hillside Builders', 'public');
    foreach (['topic' => $this->topic($group, 'public'), 'event' => $this->event($group), 'post' => $this->post('1', $group)] as $kind => $item) {
      $this->assertSame([TRUE, FALSE], array_map(fn (AccountInterface $who): bool => $this->ask($who, $kind, $item->uuid())['canComment'], [$this->member, $this->outsider]), $kind);
      $this->say($this->member, "{$kind}s/{$item->uuid()}");
      $this->say($this->outsider, "{$kind}s/{$item->uuid()}", [], 409);
      $this->assertSame(1, $this->ask($this->outsider, $kind, $item->uuid())['commentCount']);
    }
    // Outside any group, everyone may.
    $post = $this->post('2');
    $this->assertTrue($this->ask($this->outsider, 'post', $post->uuid())['canComment']);
    $made = $this->say($this->outsider, "posts/{$post->uuid()}");
    $this->assertSame('replyTo', $this->say($this->member, "posts/{$post->uuid()}", ['replyTo' => $made['id']], 422)['field']);

    // Closed for new comments: what was said stays.
    $post->get('field_post_comments')->status = CommentItemInterface::CLOSED;
    $post->save();
    $closed = $this->ask($this->member, 'post', $post->uuid());
    $this->assertSame([1, FALSE], [$closed['commentCount'], $closed['canComment']]);
    $this->say($this->member, "posts/{$post->uuid()}", [], 409);
  }

  public function testWhoMayNotReadCommentsIsNotToldHowMany(): void {
    $topic = $this->topic($this->group('Hillside Builders', 'public'), 'public');
    $this->say($this->member, "topics/{$topic->uuid()}");
    foreach (['authenticated', 'verified'] as $role) {
      user_role_revoke_permissions($role, ['access comments']);
    }
    $this->assertSame(0, $this->ask($this->outsider, 'topic', $topic->uuid())['commentCount']);
    $this->assertSame(['items' => [], 'next' => NULL], $this->ask($this->outsider, 'comments', "topics/{$topic->uuid()}"));
  }

  public function testALongTalkComesInParts(): void {
    $post = $this->post('2');
    foreach (range(1, Pages::SIZE + 5) as $n) {
      Comment::create(['comment_type' => 'post_comment', 'entity_type' => 'post', 'entity_id' => $post->id(), 'field_name' => 'field_post_comments', 'uid' => $this->member->id(), 'status' => $n === 3 ? 0 : 1, 'field_comment_body' => "Said $n"])->save();
    }
    $first = $this->ask($this->outsider, 'comments', "posts/{$post->uuid()}");
    $rest = $this->ask($this->outsider, 'comments', "posts/{$post->uuid()}", 200, ['after' => $first['next']]);
    $this->assertSame([Pages::SIZE, 4, NULL], [count($first['items']), count($rest['items']), $rest['next']]);
    $said = array_column([...$first['items'], ...$rest['items']], 'text');
    $this->assertSame(array_map(static fn (int $n): string => "Said $n", array_values(array_diff(range(1, Pages::SIZE + 5), [3]))), $said);
    $this->assertSame('after', $this->ask($this->outsider, 'comments', "posts/{$post->uuid()}", 422, ['after' => "0' OR 1"])['field']);
  }

  private function say(AccountInterface $who, string $on, array $values = [], int $status = 201): array {
    return $this->ask($who, 'createComment', $on, $status, [], $values + ['id' => $this->uuid(), 'text' => 'Hello', 'replyTo' => NULL]);
  }

  private function newPost(array $values = []): array {
    return $values + ['id' => $this->uuid(), 'text' => "Bring <b>tea</b>.\n\nAnd cups.", 'groupId' => NULL, 'visibility' => 'community'];
  }

  private function placeWith(string $title, string $visibility, array $content): GroupInterface {
    $group = $this->group($title, $visibility);
    $group->set('field_group_allowed_visibility', $content)->save();
    return $group;
  }

  private function topic(GroupInterface $group, string $visibility): NodeInterface {
    $topic = Node::create(['type' => 'topic', 'uid' => $this->siteOwner->id(), 'status' => 1, 'title' => 'Which seeds', 'field_content_visibility' => $visibility]);
    $topic->save();
    $group->addRelationship($topic, 'group_node:topic');
    return $topic;
  }

  private function post(string $visibility, ?GroupInterface $group = NULL): PostInterface {
    $post = Post::create(['type' => 'post', 'user_id' => $this->siteOwner->id(), 'field_post' => 'Dinner', 'field_visibility' => $visibility, 'field_recipient_group' => $group?->id()]);
    $post->save();
    return $post;
  }

  private function load(string $uuid): CommentInterface {
    $found = $this->container->get('entity_type.manager')->getStorage('comment')->loadByProperties(['uuid' => $uuid]);
    return reset($found);
  }

  private function uuid(): string {
    return $this->container->get('uuid')->generate();
  }

}
