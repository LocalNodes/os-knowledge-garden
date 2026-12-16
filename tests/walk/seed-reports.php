<?php

/**
 * @file
 * The report screens' seed, for a local throwaway site.
 *
 * Run with: drush php:script tests/walk/seed-reports.php
 *
 * Makes, by name and only where missing:
 * - five people: an organizer (Rosa Vale), three members (Kit Moreno, Sam Lee,
 *   Priya Nair) and a site manager in no group (Dana Wells);
 * - "Garden Committee", a members-only group, and "Maple Street Neighbors",
 *   a group anyone can read; the organizer and the members in both;
 * - in each group two posts by Kit Moreno, a topic and an event with a reply
 *   each; a site page by another account;
 * - reports: two on the posts of each group, one on a reply outside.
 *
 * Every name and word is made up. Prints one line, REPORTS_JSON={json}, with
 * the group ids, the item ids and the user names.
 */

use Drupal\comment\Entity\Comment;
use Drupal\flag\Entity\Flagging;
use Drupal\group\Entity\Group;
use Drupal\node\Entity\Node;
use Drupal\social_post\Entity\Post;
use Drupal\user\Entity\User;

$entities = \Drupal::entityTypeManager();

$person = static function (string $name, string $shown, array $roles = ['verified']) use ($entities) {
  $found = $entities->getStorage('user')->loadByProperties(['name' => $name]);
  if ($found) {
    return reset($found);
  }
  $account = User::create(['name' => $name, 'mail' => "$name@example.invalid", 'status' => 1, 'roles' => $roles, 'pass' => bin2hex(random_bytes(12))]);
  $account->save();
  $profiles = $entities->getStorage('profile')->loadByProperties(['uid' => $account->id(), 'type' => 'profile']);
  if ($profile = reset($profiles)) {
    [$first, $last] = explode(' ', $shown, 2);
    $profile->set('field_profile_first_name', $first)->set('field_profile_last_name', $last)->save();
  }
  return $account;
};

$rosa = $person('reports-organizer', 'Rosa Vale');
$kit = $person('reports-kit', 'Kit Moreno');
$sam = $person('reports-sam', 'Sam Lee');
$priya = $person('reports-priya', 'Priya Nair');
$dana = $person('reports-sitemanager', 'Dana Wells', ['verified', 'sitemanager']);

$group = static function (string $label, string $visibility) use ($entities, $rosa, $kit, $sam, $priya) {
  $found = $entities->getStorage('group')->loadByProperties(['type' => 'flexible_group', 'label' => $label]);
  if ($found) {
    return [reset($found), FALSE];
  }
  $made = Group::create([
    'type' => 'flexible_group',
    'label' => $label,
    'uid' => $rosa->id(),
    'field_group_description' => ['value' => $visibility === 'members' ? 'The committee that runs the shared garden.' : 'Neighbors on and around Maple Street.', 'format' => 'basic_html'],
    'field_flexible_group_visibility' => $visibility,
    'field_group_allowed_visibility' => $visibility === 'members' ? ['group'] : ['public', 'community', 'group'],
    'field_group_allowed_join_method' => 'added',
  ]);
  $made->save();
  if (!$made->getMember($rosa)) {
    $made->addMember($rosa, ['group_roles' => ['flexible_group-group_manager']]);
  }
  foreach ([$kit, $sam, $priya] as $member) {
    $made->addMember($member);
  }
  return [$made, TRUE];
};

$report = static function ($item, $reporter, string $reason, string $words, int $age) use ($entities) {
  $terms = $entities->getStorage('taxonomy_term')->loadByProperties(['vid' => 'report_reasons', 'name' => $reason]);
  $made = Flagging::create([
    'uid' => $reporter->id(),
    'flag_id' => 'report_' . $item->getEntityTypeId(),
    'entity_type' => $item->getEntityTypeId(),
    'entity_id' => $item->id(),
    'global' => 0,
    'field_reason' => reset($terms)->id(),
    'field_other_reason' => $words,
    'field_status' => 1,
    'created' => \Drupal::time()->getRequestTime() - $age,
  ]);
  $made->save();
  return $made;
};

$out = ['people' => ['organizer' => $rosa->getAccountName(), 'member' => $sam->getAccountName(), 'author' => $kit->getAccountName(), 'sitemanager' => $dana->getAccountName()]];
foreach (['closed' => ['Garden Committee', 'members'], 'open' => ['Maple Street Neighbors', 'public']] as $key => [$label, $visibility]) {
  [$g, $new] = $group($label, $visibility);
  $out[$key] = ['group' => (int) $g->id()];
  if (!$new) {
    continue;
  }
  $inside = $visibility === 'members';
  $posts = [];
  foreach (['Free seeds for anyone who clicks this link first!!!', 'The watering rota is a joke and so are the people who wrote it.'] as $words) {
    $post = Post::create([
      'type' => 'post', 'user_id' => $kit->id(), 'status' => 1,
      'field_post' => ['value' => $words, 'format' => 'plain_text'],
      'field_visibility' => $inside ? '3' : '0',
      'field_recipient_group' => $g->id(),
    ]);
    $post->save();
    $posts[] = $post;
  }
  $out[$key]['posts'] = array_map(static fn ($p) => (int) $p->id(), $posts);
  foreach (['topic' => 'Spring planting plan', 'event' => 'Tool shed clear-out'] as $type => $title) {
    $values = [
      'type' => $type, 'title' => $title, 'uid' => $kit->id(), 'status' => 1,
      'body' => ['value' => "Notes for the $title.", 'format' => 'basic_html'],
      'field_content_visibility' => $inside ? 'group' : 'public',
    ];
    if ($type === 'event') {
      $values += ['field_event_date' => '2027-03-11T01:00:00', 'field_event_date_end' => '2027-03-11T03:00:00'];
    }
    $node = Node::create($values);
    $node->save();
    $g->addRelationship($node, "group_node:$type");
    $reply = Comment::create([
      'entity_type' => 'node', 'entity_id' => $node->id(),
      'field_name' => $type === 'event' ? 'field_event_comments' : 'field_topic_comments', 'comment_type' => 'comment',
      'field_comment_body' => ['value' => 'Nobody asked you.', 'format' => 'plain_text'],
      'uid' => $kit->id(), 'status' => 1,
    ]);
    $reply->save();
    $out[$key][$type] = (int) $node->id();
    $out[$key][$type . '_reply'] = (int) $reply->id();
    if (!$inside && $type === 'topic') {
      $report($reply, $priya, 'Abuse', '', 7200);
    }
  }
  $report($posts[0], $sam, 'Spam', 'Looks like a scam link.', 10800);
  $report($posts[1], $priya, 'Other', 'This is unkind to the people who made the rota.', 90000);
}

$pages = $entities->getStorage('node')->loadByProperties(['type' => 'page', 'title' => 'How this site is run']);
if (!$pages) {
  $page = Node::create([
    'type' => 'page', 'title' => 'How this site is run', 'uid' => $rosa->id(), 'status' => 1,
    'body' => ['value' => 'Who looks after this site and how to reach them.', 'format' => 'basic_html'],
    'field_content_visibility' => 'public',
  ]);
  $page->save();
  $pages = [$page];
}
$out['site_page'] = (int) reset($pages)->id();

print 'REPORTS_JSON=' . json_encode($out) . "\n";
