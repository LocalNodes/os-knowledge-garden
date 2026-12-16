<?php

/**
 * @file
 * The acting leg's seed, for a local throwaway site (tests/walk/local.sh with
 * WALK_ACTING=1).
 *
 * Run with: drush php:script tests/walk/seed-jobs.php
 *
 * It looks nothing up from a demo module's content: every person, group, item
 * and report is found or made by its own name, so it runs the same on a site
 * made from a content pack. Running it again puts the state back as it was
 * before the acting leg: an item the leg removed is made again, a report the
 * leg closed is open again, the blocked person is active again, the site page
 * has its first title again, and the reports the leg makes through the
 * dialog are taken away.
 *
 * Makes:
 * - people: an organizer (Rosa Vale) of both groups; in the open group Kit
 *   Moreno (writes), Sam Lee (reports), Priya Nair (reported once) and Ola
 *   Reed (the person the site manager blocks); in the members-only group Wren
 *   Hale (writes), Tess Ford (reports) and a site manager who is a plain
 *   member there (Eli Park); a site manager in no group (Dana Wells); an administrator in no group (Alex
 *   Hart), who opens the report settings.
 * - "Maple Street Neighbors", a group anyone can read, and "Garden
 *   Committee", a members-only group; in each, posts, a topic and an event
 *   with a reply each.
 * - a site page written by the organizer.
 * - reports: one on a post in the open group and one on a post in the
 *   members-only group. The leg makes one more of each through the dialog.
 *
 * Every name and word is made up. Prints one line, JOBS_JSON={json}.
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
    $account = reset($found);
  }
  else {
    $account = User::create(['name' => $name, 'mail' => "$name@example.invalid", 'status' => 1, 'roles' => $roles, 'pass' => bin2hex(random_bytes(12))]);
    $account->save();
  }
  foreach ($roles as $role) {
    if (!$account->hasRole($role)) {
      $account->addRole($role);
    }
  }
  // A person the leg blocked is active again.
  $account->activate()->save();
  $profiles = $entities->getStorage('profile')->loadByProperties(['uid' => $account->id(), 'type' => 'profile']);
  if ($profile = reset($profiles)) {
    [$first, $last] = explode(' ', $shown, 2);
    $profile->set('field_profile_first_name', $first)->set('field_profile_last_name', $last)->save();
  }
  return $account;
};

$rosa = $person('jobs-organizer', 'Rosa Vale');
$kit = $person('jobs-kit', 'Kit Moreno');
$sam = $person('jobs-sam', 'Sam Lee');
$priya = $person('jobs-priya', 'Priya Nair');
$ola = $person('jobs-ola', 'Ola Reed');
$wren = $person('jobs-wren', 'Wren Hale');
$tess = $person('jobs-tess', 'Tess Ford');
$eli = $person('jobs-eli', 'Eli Park', ['verified', 'sitemanager']);
$dana = $person('jobs-dana', 'Dana Wells', ['verified', 'sitemanager']);
$admin = $person('jobs-admin', 'Alex Hart', ['verified', 'administrator']);

$group = static function (string $label, string $visibility, array $members) use ($entities, $rosa) {
  $found = $entities->getStorage('group')->loadByProperties(['type' => 'flexible_group', 'label' => $label]);
  if ($found) {
    $made = reset($found);
  }
  else {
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
  }
  if (!$made->getMember($rosa)) {
    $made->addMember($rosa, ['group_roles' => ['flexible_group-group_manager']]);
  }
  foreach ($members as $member) {
    if (!$made->getMember($member)) {
      $made->addMember($member);
    }
  }
  return $made;
};
$open = $group('Maple Street Neighbors', 'public', [$kit, $sam, $priya, $ola]);
$closed = $group('Garden Committee', 'members', [$wren, $tess, $eli]);

$reasons = [];
foreach ($entities->getStorage('taxonomy_term')->loadByProperties(['vid' => 'report_reasons']) as $term) {
  $reasons[$term->label()] = $term->id();
}
if (!isset($reasons['Spam'], $reasons['Other'])) {
  throw new \RuntimeException('The report reasons are missing: reporting is not on.');
}

/** A post by name: found by its words and writer, or made. */
$post = static function (string $words, $author, $in, bool $inside) use ($entities) {
  foreach ($entities->getStorage('post')->loadByProperties(['user_id' => $author->id()]) as $found) {
    if ((string) $found->get('field_post')->value === $words) {
      $found->set('status', 1)->save();
      return $found;
    }
  }
  $made = Post::create([
    'type' => 'post', 'user_id' => $author->id(), 'status' => 1,
    'field_post' => ['value' => $words, 'format' => 'plain_text'],
    'field_visibility' => $inside ? '3' : '0',
    'field_recipient_group' => $in->id(),
  ]);
  $made->save();
  return $made;
};

/** A topic or event in a group, found by its title and writer, or made. */
$page = static function (string $type, string $title, $author, $in, bool $inside) use ($entities) {
  foreach ($entities->getStorage('node')->loadByProperties(['type' => $type, 'title' => $title, 'uid' => $author->id()]) as $found) {
    return $found;
  }
  $values = [
    'type' => $type, 'title' => $title, 'uid' => $author->id(), 'status' => 1,
    'body' => ['value' => "Notes for the $title.", 'format' => 'basic_html'],
    'field_content_visibility' => $inside ? 'group' : 'public',
  ];
  if ($type === 'event') {
    $values += ['field_event_date' => '2027-03-11T01:00:00', 'field_event_date_end' => '2027-03-11T03:00:00'];
  }
  $node = Node::create($values);
  $node->save();
  $in->addRelationship($node, "group_node:$type");
  return $node;
};

/** A reply on a topic or event, found by its words and writer, or made. */
$reply = static function ($node, string $words, $author) use ($entities) {
  foreach ($entities->getStorage('comment')->loadByProperties(['entity_id' => $node->id(), 'uid' => $author->id()]) as $found) {
    return $found;
  }
  $made = Comment::create([
    'entity_type' => 'node', 'entity_id' => $node->id(),
    'field_name' => $node->bundle() === 'event' ? 'field_event_comments' : 'field_topic_comments', 'comment_type' => 'comment',
    'field_comment_body' => ['value' => $words, 'format' => 'plain_text'],
    'uid' => $author->id(), 'status' => 1,
  ]);
  $made->save();
  return $made;
};

/** The reports one person made on one item, whatever their state. */
$reports_of = static function ($item, $reporter) use ($entities) {
  return $entities->getStorage('flagging')->loadByProperties([
    'flag_id' => 'report_' . $item->getEntityTypeId(), 'entity_type' => $item->getEntityTypeId(),
    'entity_id' => $item->id(), 'uid' => $reporter->id(),
  ]);
};

/** A report that stands open from the start. */
$report = static function ($item, $reporter, string $reason, string $words, int $age) use ($reasons, $reports_of) {
  foreach ($reports_of($item, $reporter) as $found) {
    $found->set('field_status', 1)->save();
    return $found;
  }
  $made = Flagging::create([
    'uid' => $reporter->id(),
    'flag_id' => 'report_' . $item->getEntityTypeId(),
    'entity_type' => $item->getEntityTypeId(),
    'entity_id' => $item->id(),
    'global' => 0,
    'field_reason' => $reasons[$reason],
    'field_other_reason' => $words,
    'field_status' => 1,
    'created' => \Drupal::time()->getRequestTime() - $age,
  ]);
  $made->save();
  return $made;
};

/** A report the leg makes itself through the dialog: none stands at the start. */
$no_report = static function ($item, $reporter) use ($reports_of) {
  foreach ($reports_of($item, $reporter) as $found) {
    $found->delete();
  }
};

// The open group.
$o1 = $post('Which evening suits everyone for the seed swap?', $kit, $open, FALSE);
$o2 = $post('The watering rota is a joke and so are the people who wrote it.', $kit, $open, FALSE);
$o_topic = $page('topic', 'Spring planting plan', $kit, $open, FALSE);
$o_event = $page('event', 'Tool shed clear-out', $kit, $open, FALSE);
$o_topic_reply = $reply($o_topic, 'Counting me in for the first Saturday.', $sam);
$o_event_reply = $reply($o_event, 'I can bring a wheelbarrow.', $priya);
$no_report($o1, $sam);
$o2_report = $report($o2, $priya, 'Other', 'This is unkind to the people who made the rota.', 90000);

// The members-only group: words, names and a place that appear nowhere else.
$c1 = $post('Quince cuttings are free to anyone on the committee this week.', $wren, $closed, TRUE);
$c2 = $post('The shed padlock code is 4821, please keep it between us.', $wren, $closed, TRUE);
$c_topic = $page('topic', 'Compost corner rota', $wren, $closed, TRUE);
$c_event = $page('event', 'Committee supper', $wren, $closed, TRUE);
$c_topic_reply = $reply($c_topic, 'Rota looks fine to me.', $tess);
$c_event_reply = $reply($c_event, 'Count me in for the supper.', $eli);
$no_report($c2, $tess);
$c1_report = $report($c1, $tess, 'Other', 'Hidden reason words about the quince post.', 7200);

// The site page, written by the organizer, as it was at the start.
$title = 'How this site is run';
$pages = $entities->getStorage('node')->loadByProperties(['type' => 'page', 'uid' => $rosa->id()]);
$site_page = NULL;
foreach ($pages as $found) {
  if (str_starts_with($found->label(), $title)) {
    $site_page = $found;
    break;
  }
}
if (!$site_page) {
  $site_page = Node::create([
    'type' => 'page', 'title' => $title, 'uid' => $rosa->id(), 'status' => 1,
    'body' => ['value' => 'Who looks after this site and how to reach them.', 'format' => 'basic_html'],
    'field_content_visibility' => 'public',
  ]);
}
$site_page->set('title', $title)->save();

$id = static fn ($entity) => (int) $entity->id();
print 'JOBS_JSON=' . json_encode([
  'open' => ['group' => $id($open), 'label' => $open->label(), 'post_to_report' => $id($o1), 'post_reported' => $id($o2), 'report' => $id($o2_report), 'topic' => $id($o_topic), 'topic_reply' => $id($o_topic_reply), 'event' => $id($o_event), 'event_reply' => $id($o_event_reply)],
  'closed' => ['group' => $id($closed), 'label' => $closed->label(), 'post_to_report' => $id($c2), 'post_reported' => $id($c1), 'report' => $id($c1_report), 'topic' => $id($c_topic), 'topic_reply' => $id($c_topic_reply), 'event' => $id($c_event), 'event_reply' => $id($c_event_reply)],
  'site_page' => ['id' => $id($site_page), 'title' => $title],
  'people' => [
    'organizer' => $rosa->getAccountName(), 'author_open' => $kit->getAccountName(), 'reporter_open' => $sam->getAccountName(),
    'reporter_seeded' => $priya->getAccountName(), 'blockable' => $ola->getAccountName(), 'author_closed' => $wren->getAccountName(),
    'reporter_closed' => $tess->getAccountName(), 'sitemanager_member' => $eli->getAccountName(), 'sitemanager' => $dana->getAccountName(),
    'administrator' => $admin->getAccountName(),
  ],
  'shown' => [
    'author_open' => 'Kit Moreno', 'reporter_open' => 'Sam Lee', 'reporter_seeded' => 'Priya Nair', 'blockable' => 'Ola Reed',
    'author_closed' => 'Wren Hale', 'reporter_closed' => 'Tess Ford', 'sitemanager_member' => 'Eli Park', 'sitemanager' => 'Dana Wells', 'organizer' => 'Rosa Vale',
  ],
]) . "\n";
