<?php

declare(strict_types=1);

namespace Drupal\Tests\localnodes_moderation\Kernel;

use Drupal\comment\CommentInterface;
use Drupal\comment\Entity\Comment;
use Drupal\Core\Entity\EntityInterface;
use Drupal\Core\Session\AccountInterface;
use Drupal\group\Entity\GroupInterface;
use Drupal\node\Entity\Node;
use Drupal\node\NodeInterface;
use Drupal\social_post\Entity\Post;
use Drupal\Tests\social_ai_indexing\Kernel\GroupAccessKernelTestBase;

/**
 * Topics, events, posts, photo posts and replies in each kind of place.
 *
 * Places: outside any group, a public group, a community group, a
 * members-only group, and an item for group members only inside a public
 * group. Site roles are left as a fresh install leaves them: Open Social's
 * grants, then our module's install, then the platform's prune.
 */
abstract class ModerationKernelTestBase extends GroupAccessKernelTestBase {

  protected static $modules = [
    'block', 'dropdown', 'social_post', 'social_post_photo', 'social_event',
    'localnodes_platform', 'localnodes_moderation',
  ];

  /** The places an item can be in. */
  public const PLACES = ['none', 'public', 'community', 'members', 'group_only'];

  /** The kinds of item. */
  public const KINDS = ['topic', 'event', 'post', 'photo', 'topic_reply', 'post_reply'];

  /** @var \Drupal\group\Entity\GroupInterface[] */
  protected array $groups = [];

  protected function setUp(): void {
    parent::setUp();
    $this->installEntitySchema('post');
    $this->installShippedConfig('social_post', [
      'social_post.post_type.post', 'comment.type.post_comment',
      'field.storage.post.field_visibility', 'field.field.post.post.field_visibility',
      'field.storage.post.field_recipient_group', 'field.field.post.post.field_recipient_group',
      'field.storage.post.field_post', 'field.field.post.post.field_post',
      'field.storage.post.field_post_comments', 'field.field.post.post.field_post_comments',
      'field.field.comment.post_comment.field_comment_body',
    ]);
    $this->installShippedConfig('social_post_photo', [
      'social_post.post_type.photo', 'field.field.post.photo.field_post', 'field.field.post.photo.field_post_comments',
    ]);
    foreach (['field_visibility', 'field_recipient_group'] as $name) {
      $record = $this->config("field.field.post.post.$name")->getRawData();
      $record['bundle'] = 'photo';
      $record['id'] = "post.photo.$name";
      unset($record['uuid']);
      $this->container->get('entity_type.manager')->getStorage('field_config')->createFromStorageRecord($record)->save();
    }
    $this->installShippedConfig('social_event', [
      'node.type.event', 'field.field.node.event.body', 'field.field.node.event.field_content_visibility',
    ]);
    foreach (['field_event_enroll', 'field_enroll_method'] as $name) {
      $this->installShippedConfig('social_event', ["field.storage.node.$name", "field.field.node.event.$name"]);
    }
    $this->installShippedConfig('social_group_flexible_group', ['group.content_type.flexible_group-group_node-event']);

    user_role_grant_permissions('authenticated', ['view public posts', 'view published post entities']);
    user_role_grant_permissions('verified', [
      'view community posts', 'add post entities', 'edit own post entities', 'delete own post entities',
      'edit own comments', 'delete own comments',
      'create topic content', 'edit own topic content', 'delete own topic content',
      'create event content', 'edit own event content', 'delete own event content',
      'view node.event.field_content_visibility:public content',
      'view node.event.field_content_visibility:community content',
    ]);
    foreach (['sitemanager', 'contentmanager', 'administrator'] as $role) {
      // What Open Social's installers hand a site role, before our prune.
      user_role_grant_permissions($role, [
        'bypass node access', 'administer nodes', 'manage all groups',
        'view node.topic.field_content_visibility:group content',
        'view node.event.field_content_visibility:group content',
        'edit any topic content', 'delete any topic content',
        'edit any event content', 'delete any event content',
        'administer comments', 'edit any post entities', 'delete any post entities',
        'administer post entities', 'view community posts',
      ]);
    }
    $handler = $this->container->get('module_handler');
    $handler->loadInclude('localnodes_moderation', 'install');
    if (function_exists('localnodes_moderation_install')) {
      localnodes_moderation_install();
    }
    $handler->loadInclude('localnodes_platform', 'install');
    _localnodes_platform_protect_private_groups();
    $this->container->get('router.builder')->rebuild();

    $this->groups = [
      'public' => $this->createFlexibleGroup('Open street', 'public'),
      'community' => $this->createFlexibleGroup('Community street', 'community'),
      'members' => $this->createFlexibleGroup('Closed circle', 'members'),
    ];
  }

  /** The group an item of $place is in, if any. */
  protected function groupOf(string $place): ?GroupInterface {
    return match ($place) {
      'none' => NULL,
      'group_only' => $this->groups['public'],
      default => $this->groups[$place],
    };
  }

  /** Makes one item of $kind in $place, written by $author. */
  protected function item(string $kind, string $place, AccountInterface $author): EntityInterface {
    if ($kind === 'topic_reply') {
      return $this->reply($this->item('topic', $place, $this->siteOwner), $author);
    }
    if ($kind === 'post_reply') {
      return $this->reply($this->item('post', $place, $this->siteOwner), $author);
    }
    $group = $this->groupOf($place);
    if ($kind === 'post' || $kind === 'photo') {
      $visibility = match ($place) {
        'none', 'community' => '2',
        'public' => '1',
        default => '3',
      };
      $post = Post::create([
        'type' => $kind, 'user_id' => $author->id(), 'status' => 1,
        'field_post' => ['value' => "A $kind in $place.", 'format' => 'plain_text'],
        'field_visibility' => $visibility,
        'field_recipient_group' => $group?->id(),
      ]);
      $post->save();
      return $post;
    }
    $visibility = match ($place) {
      'none', 'community' => 'community',
      'public' => 'public',
      default => 'group',
    };
    $node = Node::create([
      'type' => $kind, 'title' => "A $kind in $place", 'uid' => $author->id(),
      'field_content_visibility' => $visibility, 'status' => NodeInterface::PUBLISHED,
    ]);
    $node->save();
    $group?->addRelationship($node, "group_node:$kind");
    return $node;
  }

  /** A reply on a topic or on a post. */
  protected function reply(EntityInterface $parent, AccountInterface $author): CommentInterface {
    $on_post = $parent->getEntityTypeId() === 'post';
    $reply = Comment::create([
      'entity_type' => $parent->getEntityTypeId(), 'entity_id' => $parent->id(),
      'field_name' => $on_post ? 'field_post_comments' : 'field_topic_comments',
      'comment_type' => $on_post ? 'post_comment' : 'comment',
      'field_comment_body' => ['value' => 'A reply.', 'format' => 'plain_text'],
      'uid' => $author->id(), 'status' => CommentInterface::PUBLISHED,
    ]);
    $reply->save();
    return $reply;
  }

  /** An account with a site role, in no group. */
  protected function staff(string $role, string $name): AccountInterface {
    return $this->createUser([], $name, FALSE, ['roles' => ['verified', $role]]);
  }

  /** Adds an account to a group as an organizer. */
  protected function addOrganizer(GroupInterface $group, AccountInterface $account): void {
    $group->addMember(\Drupal\user\Entity\User::load($account->id()), ['group_roles' => ['flexible_group-group_manager']]);
  }

  protected function resetAccess(): void {
    $entities = $this->container->get('entity_type.manager');
    foreach (['node', 'comment', 'post', 'group', 'group_content'] as $type) {
      $entities->getAccessControlHandler($type)->resetCache();
    }
  }

}
