<?php

/**
 * @file
 * Reports in the group the existing-site leg walks.
 *
 * Run by tests/walk/existing.sh (WALK_SEED_AFTER) after the start on the cut,
 * with WALK_GROUP, WALK_MEMBER and WALK_ORGANIZER in the environment.
 *
 * Makes, only where missing: a member of the walked group (Kit Moreno) with
 * two posts there, each reported by another member; and a post outside every
 * group, reported too, so the site's list of reports has a row whatever the
 * walked group is. Every name and word is made up.
 *
 * Also makes, only where missing, what the site manager's pages on a moved site
 * need: a site page written by the organizer, and a topic in a group anyone can
 * read and one in a members-only group (each group is made here, by name, with
 * the walked organizer running it).
 *
 * Prints REPORTS_JSON={json}: the group, whether it is members-only, the
 * post ids, how many open reports the group has, the site page, the two topics
 * and the post a member reports.
 */

use Drupal\flag\Entity\Flagging;
use Drupal\node\Entity\Node;
use Drupal\group\Entity\Group;
use Drupal\localnodes_platform\Access\MembersOnlyScope;
use Drupal\social_post\Entity\Post;
use Drupal\user\Entity\User;

$entities = \Drupal::entityTypeManager();
$group = Group::load((int) getenv('WALK_GROUP'));
$member = user_load_by_name((string) getenv('WALK_MEMBER'));
if (!$group || !$member) {
  throw new \RuntimeException('WALK_GROUP and WALK_MEMBER must name the walked group and its member.');
}

$person = static function (string $name) use ($entities) {
  $account = user_load_by_name($name) ?: User::create(['name' => $name, 'mail' => "$name@example.invalid", 'status' => 1, 'roles' => ['verified'], 'pass' => bin2hex(random_bytes(12))]);
  $account->save();
  return $account;
};
$kit = $person('walk-reports-author');
$priya = $person('walk-reports-second');
foreach ([$kit, $priya] as $account) {
  if (!$group->getMember($account)) {
    $group->addMember($account);
  }
}

$inside = MembersOnlyScope::groupIsMembersOnly($group);
$reasons = [];
foreach ($entities->getStorage('taxonomy_term')->loadByProperties(['vid' => 'report_reasons']) as $term) {
  $reasons[$term->label()] = $term->id();
}
$post = static function (string $words, $author, ?int $gid, string $visibility) use ($entities) {
  foreach ($entities->getStorage('post')->loadByProperties(['user_id' => $author->id()]) as $found) {
    if ((string) $found->get('field_post')->value === $words) {
      return $found;
    }
  }
  $made = Post::create([
    'type' => 'post', 'user_id' => $author->id(), 'status' => 1,
    'field_post' => ['value' => $words, 'format' => 'plain_text'],
    'field_visibility' => $visibility,
    'field_recipient_group' => $gid,
  ]);
  $made->save();
  return $made;
};
$report = static function ($item, $reporter, string $reason, string $words, int $age) use ($entities, $reasons) {
  if ($entities->getStorage('flagging')->loadByProperties(['flag_id' => 'report_post', 'entity_id' => $item->id(), 'uid' => $reporter->id()])) {
    return;
  }
  Flagging::create([
    'uid' => $reporter->id(), 'flag_id' => 'report_post', 'entity_type' => 'post', 'entity_id' => $item->id(),
    'global' => 0, 'field_reason' => $reasons[$reason], 'field_other_reason' => $words, 'field_status' => 1,
    'created' => \Drupal::time()->getRequestTime() - $age,
  ])->save();
};

$visibility = $inside ? '3' : '0';
$first = $post('Free seeds for anyone who clicks this link first!!!', $kit, (int) $group->id(), $visibility);
$second = $post('The watering rota is a joke and so are the people who wrote it.', $kit, (int) $group->id(), $visibility);
$report($first, $member, 'Spam', 'Looks like a scam link.', 10800);
$report($second, $priya, 'Other', 'This is unkind to the people who made the rota.', 90000);
$outside = $post('Selling my old bike, cheap. Message me on my other site for the link.', $kit, NULL, '2');
$report($outside, $priya, 'Spam', 'Shop advert, not a neighbourhood post.', 5400);

$open = 0;
foreach ($entities->getStorage('flagging')->loadByProperties(['flag_id' => 'report_post', 'entity_id' => [$first->id(), $second->id()]]) as $found) {
  $open += (int) (bool) $found->get('field_status')->value;
}

// A site page by the organizer, and a topic in a group anyone can read and in a
// members-only group.
$organizer = user_load_by_name((string) getenv('WALK_ORGANIZER'));
$pages = $entities->getStorage('node')->loadByProperties(['type' => 'page', 'title' => 'Walk: how this site is run']);
$site_page = $pages ? reset($pages) : Node::create([
  'type' => 'page', 'title' => 'Walk: how this site is run', 'uid' => $organizer->id(), 'status' => 1,
  'body' => ['value' => 'Who looks after this site and how to reach them.', 'format' => 'basic_html'],
  'field_content_visibility' => 'public',
]);
$site_page->save();
$extra_group = static function (string $label, string $visibility) use ($entities, $organizer) {
  $found = $entities->getStorage('group')->loadByProperties(['type' => 'flexible_group', 'label' => $label]);
  if ($found) {
    return reset($found);
  }
  $made = Group::create([
    'type' => 'flexible_group', 'label' => $label, 'uid' => $organizer->id(),
    'field_group_description' => ['value' => 'A group made for the walk.', 'format' => 'basic_html'],
    'field_flexible_group_visibility' => $visibility,
    'field_group_allowed_visibility' => $visibility === 'members' ? ['group'] : ['public', 'community', 'group'],
    'field_group_allowed_join_method' => 'added',
  ]);
  $made->save();
  $made->addMember($organizer, ['group_roles' => ['flexible_group-group_manager']]);
  return $made;
};
$topic_in = static function ($in, string $title, bool $members_only) use ($entities, $kit) {
  $found = $entities->getStorage('node')->loadByProperties(['type' => 'topic', 'title' => $title]);
  if ($found) {
    return reset($found);
  }
  $node = Node::create([
    'type' => 'topic', 'title' => $title, 'uid' => $kit->id(), 'status' => 1,
    'body' => ['value' => "Notes for the $title.", 'format' => 'basic_html'],
    'field_content_visibility' => $members_only ? 'group' : 'public',
  ]);
  $node->save();
  $in->addRelationship($node, 'group_node:topic');
  return $node;
};
$open_topic = $topic_in($extra_group('Walk open group', 'public'), 'Walk: seed swap plan', FALSE);
$closed_topic = $topic_in($extra_group('Walk members-only group', 'members'), 'Walk: committee rota', TRUE);

// What the start on the cut left, read back for the summary (one READBACK line each).
$handler = \Drupal::moduleHandler();
print 'READBACK modules: localnodes_moderation ' . ($handler->moduleExists('localnodes_moderation') ? 'on' : 'OFF') . ', social_content_report ' . ($handler->moduleExists('social_content_report') ? 'on' : 'OFF') . "\n";
$manager = \Drupal\user\Entity\Role::load('sitemanager');
$held = array_values(array_filter(['administer social_content_report settings', 'unflag report_node', 'unflag report_post', 'unflag report_comment', 'administer views', 'administer permissions'], static fn ($p) => $manager && $manager->hasPermission($p)));
print 'READBACK site manager holds none of the permissions that stay with the administrator or nobody: ' . ($held ? 'HOLDS ' . implode(', ', $held) : 'none held') . "\n";
$organizer_roles = [];
foreach ($entities->getStorage('group_role')->loadMultiple() as $role) {
  if (str_ends_with((string) $role->id(), '-group_manager') && !$role->getGlobalRoleId() && $role->getScope() === 'individual') {
    $organizer_roles[] = $role->id() . ($role->hasPermission('see and close reports in this group') ? ' holds' : ' DOES NOT HOLD');
  }
}
print 'READBACK organizer group roles and "see and close reports in this group": ' . implode('; ', $organizer_roles) . "\n";
print 'READBACK report reasons: ' . implode(', ', array_keys($reasons)) . "\n";
$administrator = \Drupal\user\Entity\Role::load('administrator');
print 'READBACK administrator role holds "administer views": ' . ($administrator && $administrator->hasPermission('administer views') ? 'yes' : 'no') . "\n";

print 'REPORTS_JSON=' . json_encode([
  'group' => (int) $group->id(), 'members_only' => $inside,
  'posts' => [(int) $first->id(), (int) $second->id()], 'outside_post' => (int) $outside->id(),
  'open_reports_in_group' => $open,
  'site_page' => (int) $site_page->id(), 'open_topic' => (int) $open_topic->id(), 'closed_topic' => (int) $closed_topic->id(),
  'member_post' => (int) $outside->id(),
]) . "\n";
