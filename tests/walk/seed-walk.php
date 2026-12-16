<?php

/**
 * @file
 * The cut walk's own seed, run after the a11y seeds on a throwaway site.
 *
 * Run with: drush php:script seed-walk.php (tests/walk/local.sh copies it into
 * the container and runs it after tests/a11y/seed.php and
 * tests/a11y/seed-governance.php, which it does not change).
 *
 * The walk goes through "A11y Votes" (seed-governance.php): a group with a
 * fund, voting set up and proposals in every state. This seed adds:
 * - "walk-outsider" (Jo Quinn), a signed-in person in no group. The a11y
 *   newcomer can't stand in: seed-governance.php makes them a member of
 *   "A11y Votes".
 * - two payments on that group's fund (safe_transactions proposed by the
 *   member): one waiting for approvals and one approved by both owners and
 *   ready to send (made-up signatures; nothing is signed or sent).
 *
 * Idempotent: it finds the person and the payment by name and description.
 * Every value is made up for a local throwaway site.
 *
 * - on a commit with the decisions module: the member on the group's roster
 *   and one decision record ("round") the member opened.
 *
 * Prints one line, WALK_JSON={json}: the group id, the payment id, the vote
 * ids, the decision record's id (or null, with why), the three walkers' user names and display names, and the display names
 * of the people in the group's payments and votes (the walk looks for these in
 * the pages a non-member opens).
 */

use Drupal\group\Entity\GroupInterface;
use Drupal\safe_smart_accounts\Entity\SafeAccountInterface;
use Drupal\user\Entity\User;
use Drupal\user\UserInterface;

/**
 * Loads a user by name, or stops.
 */
function walk_user(string $name): UserInterface {
  $found = \Drupal::entityTypeManager()->getStorage('user')->loadByProperties(['name' => $name]);
  $account = $found ? reset($found) : NULL;
  if (!$account instanceof UserInterface) {
    throw new \RuntimeException("Run the a11y seeds first: $name is missing.");
  }
  return $account;
}

$entity_types = \Drupal::entityTypeManager();

// The group with the fund, the payments and the votes.
$groups = $entity_types->getStorage('group')->loadByProperties(['type' => 'flexible_group', 'label' => 'A11y Votes']);
ksort($groups);
$group = $groups ? reset($groups) : NULL;
if (!$group instanceof GroupInterface) {
  throw new \RuntimeException('Run tests/a11y/seed-governance.php first: "A11y Votes" is missing.');
}
$fund = \Drupal::service('group_treasury.treasury_service')->getTreasury($group);
if (!$fund instanceof SafeAccountInterface) {
  throw new \RuntimeException('"A11y Votes" has no fund.');
}

// The signed-in person in no group.
$outsider = $entity_types->getStorage('user')->loadByProperties(['name' => 'walk-outsider']);
$outsider = $outsider ? reset($outsider) : NULL;
if (!$outsider instanceof UserInterface) {
  $outsider = User::create([
    'name' => 'walk-outsider',
    'mail' => 'walk-outsider@example.com',
    'pass' => \Drupal::service('password_generator')->generate(32),
    'status' => 1,
  ]);
  $outsider->save();
}
$profiles = $entity_types->getStorage('profile')->loadByProperties(['uid' => $outsider->id(), 'type' => 'profile']);
$profile = $profiles ? reset($profiles) : NULL;
if ($profile && $profile->hasField('field_profile_first_name') && $profile->get('field_profile_first_name')->value !== 'Jo') {
  $profile->set('field_profile_first_name', 'Jo');
  $profile->set('field_profile_last_name', 'Quinn');
  $profile->save();
}
if ($group->getMember($outsider)) {
  throw new \RuntimeException('walk-outsider must not be a member of "A11y Votes".');
}

// A site administrator in no group (the "administrator" site role). Only this
// site role reaches a group's fund from outside it: flexible_group's outsider
// role for administrators holds "view group_treasury"; the authenticated,
// verified and site manager ones do not. It is one of the five walkers.
$administrator = $entity_types->getStorage('user')->loadByProperties(['name' => 'walk-administrator']);
$administrator = $administrator ? reset($administrator) : NULL;
if (!$administrator instanceof UserInterface) {
  $administrator = User::create([
    'name' => 'walk-administrator',
    'mail' => 'walk-administrator@example.com',
    'pass' => \Drupal::service('password_generator')->generate(32),
    'status' => 1,
  ]);
}
if (!$administrator->hasRole('administrator')) {
  $administrator->addRole('administrator');
}
$administrator->save();
if ($group->getMember($administrator)) {
  throw new \RuntimeException('walk-administrator must not be a member of "A11y Votes".');
}

$member = walk_user('a11y-member');
$sitemanager = walk_user('a11y-sitemanager');
if ($group->getMember($sitemanager)) {
  throw new \RuntimeException('a11y-sitemanager must not be a member of "A11y Votes".');
}
if (!$group->getMember($member)) {
  throw new \RuntimeException('a11y-member must be a member of "A11y Votes".');
}
$recipient = walk_user('a11y-recipient');

// Two payments on the fund, proposed by the member. The RPC fixture answers
// every Safe read as its fixture Safe: owners 0x3dd5…b337 and 0xc3f4…5890,
// threshold 2, nonce 3 (tests/a11y/seed-treasury.php).
// - "ready": approved by both owners (made-up signatures) and next in line,
//   so the page shows where a payment that is ready to send stands.
// - "pending": no approvals yet, the nonce after it.
$transactions_storage = $entity_types->getStorage('safe_transaction');
$walk_payment = static function (string $description, int $nonce, array $signed_by) use ($transactions_storage, $fund, $recipient, $member): int {
  $ids = $transactions_storage->getQuery()->accessCheck(FALSE)
    ->condition('safe_account', $fund->id())
    ->condition('description', $description)
    ->sort('id')
    ->execute();
  if ($ids) {
    return (int) reset($ids);
  }
  $now = \Drupal::time()->getRequestTime();
  $signatures = [];
  foreach ($signed_by as $i => $signer) {
    $signatures[] = [
      'signer' => strtolower($signer),
      'signature' => '0x' . str_repeat(dechex(1 + $i), 128) . '1b',
      'signed_at' => $now - 1800,
    ];
  }
  $payment = $transactions_storage->create([
    'safe_account' => $fund->id(),
    'safe_tx_hash' => '0x' . hash('sha256', 'cut-walk-' . $description),
    'to_address' => strtolower((string) $recipient->get('field_ethereum_address')->value),
    'value' => '30000000000000000',
    'data' => '0x',
    'operation' => 0,
    'nonce' => $nonce,
    'status' => 'pending',
    'description' => $description,
    'created' => $now - 3600,
    'signatures' => json_encode($signatures),
    'created_by' => $member->id(),
  ]);
  $payment->save();
  return (int) $payment->id();
};
$ready_id = $walk_payment('Walk: rain barrel for the garden', 3, ['0x3dd578a97f758366e6932c0cd9a3e5478629b337', '0xc3f45c10610aa25534f38040cc2a5db2bfc65890']);
$payment_id = $walk_payment('Walk: seed packets for the spring swap', 4, []);

// The votes the walk opens: the open payment vote and the open decision.
$proposal = static function (string $title) use ($entity_types, $group): int {
  $found = $entity_types->getStorage('governance_proposal')->loadByProperties(['title' => $title]);
  foreach ($found as $item) {
    return (int) $item->id();
  }
  throw new \RuntimeException("Proposal \"$title\" is missing on \"{$group->label()}\".");
};

// A decision record, on a commit that has the decisions module (cut 1125f
// on): the member goes on the group's roster (approved by the organizer) and
// opens one everyday decision that only the group's members may read.
$decision_round = NULL;
$decision_note = 'no decisions module';
if (\Drupal::moduleHandler()->moduleExists('localnodes_consensus')) {
  $steward = walk_user('a11y-steward');
  $rounds = $entity_types->getStorage('localnodes_consensus_round')->loadByProperties(['gid' => $group->id(), 'proposer' => $member->id()]);
  if ($rounds) {
    $decision_round = (int) array_key_first($rounds);
    $decision_note = 'existing';
  }
  elseif (!\Drupal::service('localnodes_group_setup.group_scope')->isAllowedGroup($group)) {
    $decision_note = 'this group type cannot record decisions';
  }
  else {
    $roster = \Drupal::service('localnodes_consensus.roster');
    if ($roster->standing($group, (int) $member->id()) !== 'approved') {
      $roster->approve($group, $member, $steward, 'Walk: lives on the street');
    }
    $allowed = array_column($group->get('field_group_allowed_visibility')->getValue(), 'value');
    $options = in_array('group', $allowed, TRUE) ? ['visibility' => 'group'] : [];
    $round = \Drupal::service('localnodes_consensus.round_lifecycle')
      ->open($group, $member, 'everyday', 'Walk: keep the tool shed open on Sunday mornings.', $options);
    $decision_round = (int) $round->id();
    $decision_note = 'opened';
  }
  if ($decision_round !== NULL) {
    $loaded = $entity_types->getStorage('localnodes_consensus_round')->load($decision_round);
    $decision_note .= ', visibility ' . $loaded->get('visibility')->value;
  }
}

// A members-only group ("Group members only (secret)", the most closed of
// flexible_group's three visibilities: public, community, members): the
// organizer (group manager) and the member in it, and one topic in its stream
// visible to the group only. The walk opens its pages as the three people
// outside it.
$steward = $steward ?? walk_user('a11y-steward');
$closed = $entity_types->getStorage('group')->loadByProperties(['type' => 'flexible_group', 'label' => 'Walk Closed Circle']);
ksort($closed);
$closed = $closed ? reset($closed) : NULL;
if (!$closed instanceof GroupInterface) {
  $closed = \Drupal\group\Entity\Group::create([
    'type' => 'flexible_group',
    'label' => 'Walk Closed Circle',
    'uid' => $steward->id(),
    'field_flexible_group_visibility' => 'members',
    'field_group_allowed_visibility' => ['group'],
    'field_group_allowed_join_method' => ['added'],
  ]);
  $closed->save();
}
$steward_membership = $closed->getMember($steward);
if (!$steward_membership) {
  $closed->addMember($steward, ['group_roles' => ['flexible_group-group_manager']]);
}
elseif (!array_key_exists('flexible_group-group_manager', $steward_membership->getRoles(FALSE))) {
  $steward_membership->addRole('flexible_group-group_manager');
}
if (!$closed->getMember($member)) {
  $closed->addMember($member);
}
$closed_topic_title = 'Walk: closed circle meeting notes';
$topics = $entity_types->getStorage('node')->loadByProperties(['type' => 'topic', 'title' => $closed_topic_title]);
$topic = $topics ? reset($topics) : NULL;
if (!$topic) {
  $topic = \Drupal\node\Entity\Node::create([
    'type' => 'topic',
    'title' => $closed_topic_title,
    'uid' => $member->id(),
    'field_content_visibility' => 'group',
    'body' => ['value' => 'Only the circle reads this.', 'format' => 'basic_html'],
    'status' => 1,
  ]);
  $topic->save();
}
if (!$closed->getRelationshipsByEntity($topic)) {
  $closed->addRelationship($topic, 'group_node:topic');
}

// The members-only group's rules, when the rules module is on: the walk looks
// for their name in the pages the three people outside the group open. Made
// for this throwaway site only; no module or install step seeds rules.
$closed_rules = '';
if (\Drupal::moduleHandler()->moduleExists('group_agreements')) {
  $rules_repository = \Drupal::service('group_agreements.repository');
  $current_rules = $rules_repository->current($closed);
  if ($current_rules === NULL) {
    $current_rules = $rules_repository->publish($closed, $steward, 'Walk circle rules', 'Be kind. Start on time. Share the tidying.', 'Agreed at the circle meeting.');
  }
  $closed_rules = (string) $current_rules->getName();
}

// The people in the group's payments and votes: who proposes, votes, approves
// and receives (seed-governance.php's personas in this group).
$people = [];
foreach (['a11y-steward', 'a11y-member', 'a11y-voter', 'a11y-recipient', 'a11y-newcomer'] as $name) {
  $people[] = walk_user($name)->getDisplayName();
}

print 'WALK_JSON=' . json_encode([
  'group' => (int) $group->id(),
  'payment' => $payment_id,
  'ready_payment' => $ready_id,
  'vote' => $proposal('Tools for the shared garden'),
  'decision' => $proposal('Move the monthly meeting to Thursdays'),
  'round' => $decision_round,
  'round_note' => $decision_note,
  'walkers' => [
    'member' => ['user' => 'a11y-member', 'name' => $member->getDisplayName()],
    'outsider' => ['user' => 'walk-outsider', 'name' => $outsider->getDisplayName()],
    'sitemanager' => ['user' => 'a11y-sitemanager', 'name' => $sitemanager->getDisplayName()],
    'administrator' => ['user' => 'walk-administrator', 'name' => $administrator->getDisplayName()],
    'organizer' => ['user' => 'a11y-steward', 'name' => walk_user('a11y-steward')->getDisplayName()],
  ],
  'names' => array_values(array_unique($people)),
  // The group's managers, listed on its about page to anyone who may see the
  // group: reported, not failed, wherever they appear.
  'public_names' => [walk_user('a11y-steward')->getDisplayName()],
  'closed' => [
    'group' => (int) $closed->id(),
    'visibility' => (string) $closed->get('field_flexible_group_visibility')->value,
    'names' => [$steward->getDisplayName(), $member->getDisplayName()],
    'topic' => $closed_topic_title,
    'rules' => $closed_rules,
  ],
]) . PHP_EOL;
