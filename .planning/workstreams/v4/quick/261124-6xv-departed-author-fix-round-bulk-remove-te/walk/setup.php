<?php

/**
 * Walk set-up for the departed-author card (run with drush php:script).
 *
 * A private house with an organizer, an author who will be removed, another
 * member, and a site manager who never joined. Prints the ids as JSON.
 */

use Drupal\group\Entity\Group;
use Drupal\node\Entity\Node;
use Drupal\comment\Entity\Comment;
use Drupal\user\Entity\User;

$make_user = function (string $name, array $roles = []) {
  $existing = user_load_by_name($name);
  if ($existing) {
    $existing->delete();
  }
  $u = User::create(['name' => $name, 'mail' => $name . '@example.test', 'status' => 1, 'pass' => 'walk-' . $name]);
  foreach ($roles as $r) {
    $u->addRole($r);
  }
  $u->save();
  return $u;
};

$organizer = $make_user('walk_organizer');
$author = $make_user('walk_author');
$other = $make_user('walk_other');
$staff = $make_user('walk_sitemanager', ['sitemanager']);

$group = Group::create([
  'type' => 'flexible_group',
  'label' => getenv('WALK_HOUSE') ?: 'Walk private house',
  'uid' => $organizer->id(),
  'field_flexible_group_visibility' => 'members',
]);
$group->save();
$group->addMember($organizer, ['group_roles' => ['flexible_group-group_manager']]);
$group->addMember($author);
$group->addMember($other);

$topic = function ($owner, string $title) use ($group) {
  $n = Node::create([
    'type' => 'topic',
    'title' => $title,
    'body' => ['value' => $title . ' body text.', 'format' => 'plain_text'],
    'field_content_visibility' => 'group',
    'uid' => $owner->id(),
    'status' => 1,
  ]);
  $n->save();
  $group->addRelationship($n, 'group_node:topic');
  return $n;
};

$own = $topic($author, 'Walk author own page');
$others = $topic($other, 'Walk someone else page');
$commented = $topic($other, 'Walk page the author only commented on');

$reply = Comment::create([
  'entity_type' => 'node', 'entity_id' => $own->id(), 'field_name' => 'field_topic_comments',
  'comment_type' => 'comment', 'uid' => $other->id(), 'status' => 1,
  'field_comment_body' => ['value' => 'Walk reply by someone else under the author page', 'format' => 'plain_text'],
]);
$reply->save();
$authors_comment = Comment::create([
  'entity_type' => 'node', 'entity_id' => $commented->id(), 'field_name' => 'field_topic_comments',
  'comment_type' => 'comment', 'uid' => $author->id(), 'status' => 1,
  'field_comment_body' => ['value' => 'Walk comment by the author on another page', 'format' => 'plain_text'],
]);
$authors_comment->save();

// The organizer removes the author (not a self-leave), as the remove form does.
\Drupal::currentUser()->setAccount($organizer);
$group->removeMember($author);

print json_encode([
  'group' => (int) $group->id(),
  'organizer' => (int) $organizer->id(),
  'author' => (int) $author->id(),
  'other' => (int) $other->id(),
  'staff' => (int) $staff->id(),
  'own' => (int) $own->id(),
  'others' => (int) $others->id(),
  'commented' => (int) $commented->id(),
  'reply' => (int) $reply->id(),
  'authors_comment' => (int) $authors_comment->id(),
]) . "\n";
