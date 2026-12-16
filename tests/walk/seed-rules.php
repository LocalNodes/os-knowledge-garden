<?php

/**
 * @file
 * The existing-site leg's own seed for a group's rules, on a throwaway site.
 *
 * Run by tests/walk/existing.sh as WALK_SEED_AFTER, with
 * `drush php:script`, after the site is started on the cut. It reads the
 * walked group and its two people from the environment: WALK_GROUP,
 * WALK_MEMBER and WALK_ORGANIZER (a group id and two account names).
 *
 * A walk can only open pages, so the states the rules pages need are made
 * here, with invented names:
 * - in the walked group, 'Walk rules: first' published by the organizer and
 *   accepted by the member, then 'Walk rules: changed' published, so the
 *   member has accepted an earlier revision and not the current one;
 * - in the lowest-id members-only flexible group (the same rule
 *   existing.sh uses for {members_only_group}; one is made when there is
 *   none), the organizer as its group manager, the member as a member and
 *   'Walk circle rules: first' published, so the pages of rules a group keeps
 *   to itself have something to hide.
 *
 * When the rules module is off, nothing is made, changed or deleted. Run twice,
 * it makes nothing twice.
 *
 * Prints RULES_JSON={json} with the ids and one READBACK line with the counts.
 */

use Drupal\group\Entity\Group;
use Drupal\group\Entity\GroupInterface;

if (!\Drupal::moduleHandler()->moduleExists('group_agreements')) {
  print 'READBACK rules=module-off' . PHP_EOL;
  return;
}

$group_id = (string) getenv('WALK_GROUP');
$member_name = (string) getenv('WALK_MEMBER');
$organizer_name = (string) getenv('WALK_ORGANIZER');
if (!ctype_digit($group_id) || $member_name === '' || $organizer_name === '') {
  throw new \RuntimeException('seed-rules.php needs WALK_GROUP (a group id), WALK_MEMBER and WALK_ORGANIZER (account names).');
}
$group = Group::load((int) $group_id);
$member = user_load_by_name($member_name);
$organizer = user_load_by_name($organizer_name);
if (!$group instanceof GroupInterface || !$member || !$organizer) {
  throw new \RuntimeException('seed-rules.php did not find the walked group or one of its two people.');
}

$entity_types = \Drupal::entityTypeManager();
$repository = \Drupal::service('group_agreements.repository');

/**
 * The group's revision with this name, or NULL.
 */
function walk_rules_named(GroupInterface $group, string $name) {
  $storage = \Drupal::entityTypeManager()->getStorage('group_agreements_rules');
  $ids = $storage->getQuery()
    ->accessCheck(FALSE)
    ->condition('gid', $group->id())
    ->condition('name', $name)
    ->range(0, 1)
    ->execute();
  return $ids ? $storage->load((int) reset($ids)) : NULL;
}

// The walked group: two revisions, the first accepted by the member.
$first = walk_rules_named($group, 'Walk rules: first')
  ?? $repository->publish($group, $organizer, 'Walk rules: first', 'Be kind. Start on time. Share the tidying.', 'Agreed at the walk meeting.');
if ($repository->acceptanceOf($first, $member) === NULL) {
  $repository->accept($first, $member);
}
$changed = walk_rules_named($group, 'Walk rules: changed')
  ?? $repository->publish($group, $organizer, 'Walk rules: changed', 'Be kind. Start on time. Share the tidying. Bring your own cup.', 'Agreed at the walk meeting.', 'One rule was added.');

// The lowest-id members-only flexible group, as existing.sh reads it back.
$group_storage = $entity_types->getStorage('group');
$ids = $group_storage->getQuery()
  ->accessCheck(FALSE)
  ->condition('type', 'flexible_group')
  ->condition('field_flexible_group_visibility', 'members')
  ->sort('id')
  ->range(0, 1)
  ->execute();
$quiet = $ids ? Group::load((int) reset($ids)) : NULL;
if (!$quiet instanceof GroupInterface) {
  $quiet = Group::create([
    'type' => 'flexible_group',
    'label' => 'Walk Quiet Circle',
    'uid' => $organizer->id(),
    'field_flexible_group_visibility' => 'members',
    'field_group_allowed_visibility' => ['group'],
    'field_group_allowed_join_method' => ['added'],
  ]);
  $quiet->save();
}
$organizer_membership = $quiet->getMember($organizer);
if (!$organizer_membership) {
  $quiet->addMember($organizer, ['group_roles' => ['flexible_group-group_manager']]);
}
elseif (!array_key_exists('flexible_group-group_manager', $organizer_membership->getRoles(FALSE))) {
  $organizer_membership->addRole('flexible_group-group_manager');
}
if (!$quiet->getMember($member)) {
  $quiet->addMember($member);
}
$quiet_rules = walk_rules_named($quiet, 'Walk circle rules: first')
  ?? $repository->publish($quiet, $organizer, 'Walk circle rules: first', 'Come in through the side door. Keep what is said here here.', 'Agreed at the walk meeting.');

$count = count($entity_types->getStorage('group_agreements_rules')->getQuery()
  ->accessCheck(FALSE)
  ->condition('gid', $group->id())
  ->execute());
print 'RULES_JSON=' . json_encode([
  'group' => (int) $group->id(),
  'first' => (int) $first->id(),
  'changed' => (int) $changed->id(),
  'members_only_group' => (int) $quiet->id(),
  'members_only_rules' => (int) $quiet_rules->id(),
]) . PHP_EOL;
print 'READBACK rules=' . $count
  . ' accepted_first=' . ($repository->acceptanceOf($first, $member) !== NULL ? 1 : 0)
  . ' accepted_changed=' . ($repository->acceptanceOf($changed, $member) !== NULL ? 1 : 0)
  . ' members_only=' . (int) $quiet->id() . PHP_EOL;
