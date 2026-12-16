<?php
// Separate Drush processes call: seal, remove, access, due, finish.
require_once __DIR__ . '/site-email-common.php';
se27_guard();
$scene = se27_load();
$action = getenv('SITE_EMAIL_ACTION');
$manager = \Drupal::entityTypeManager();
$users = [];
foreach ($scene['users'] as $role => $data) {
  $users[$role] = $manager->getStorage('user')->load($data['uid']);
}

if ($action === 'seal') {
  // Prove the authentic selection path selected both still-authorized targets.
  foreach ($scene['cases'] as $name => &$case) {
    if (!isset($case['template'])) {
      continue;
    }
    $case['receipts'] = [];
    foreach ($case['objects'] as $object) {
      $ids = $manager->getStorage('activity')->getQuery()->accessCheck(FALSE)
        ->condition('field_activity_entity.target_type', $object['type'])
        ->condition('field_activity_entity.target_id', $object['id'])->execute();
      foreach ($manager->getStorage('activity')->loadMultiple($ids) as $activity) {
        $message = $activity->get('field_activity_message')->entity;
        if (!$message || $message->bundle() !== $case['template']) {
          continue;
        }
        $destinations = array_column($activity->get('field_activity_destinations')->getValue(), 'value');
        if (!in_array('email', $destinations, TRUE)) {
          continue;
        }
        $recipients = array_map('intval', array_column(
          $activity->get('field_activity_recipient_user')->getValue(), 'target_id'));
        $case['receipts'][] = ['activity' => (int) $activity->id(),
          'template' => $message->bundle(), 'related' => $object, 'recipients' => $recipients];
      }
    }
    $selected = array_merge([], ...array_column($case['receipts'], 'recipients'));
    foreach (['member', 'removed'] as $role) {
      se27_require(in_array($scene['users'][$role]['uid'], $selected, TRUE), $name . ' did not select ' . $role);
    }
    se27_require(!in_array($scene['users']['nonmember']['uid'], $selected, TRUE), $name . ' selected nonmember');
  }
  unset($case);
  $scene['prepared'] = TRUE;
}
elseif ($action === 'remove') {
  se27_require($scene['prepared'] && $scene['revoke'], 'invalid removal stage');
  $group = $manager->getStorage('group')->load($scene['group']);
  $group->removeMember($users['removed']);
  $scene['removed'] = TRUE;
}
elseif ($action === 'access') {
  se27_require($scene['prepared'], 'selection receipts missing');
  if ($scene['revoke']) {
    se27_require(!empty($scene['removed']), 'removal has not happened');
  }
  // Fresh-process entity-access checks; this is not an HTTP/page-render test.
  foreach ($scene['pages'] as $object) {
    $page = $manager->getStorage($object['type'])->load($object['id']);
    se27_require((bool) $page, 'page disappeared');
    foreach (['member', 'nonmember', 'removed'] as $role) {
      $allowed = $page->access('view', $users[$role]);
      $expected = $role === 'member' || ($role === 'removed' && !$scene['revoke']);
      se27_require($allowed === $expected, 'page access does not match scene: ' . $role);
    }
  }
  $scene['access_checked'] = TRUE;
}
elseif ($action === 'due') {
  se27_require(!empty($scene['access_checked']), 'check access in a fresh process first');
  se27_require($scene['frequency'] !== 'immediately', 'immediate scene has no digest');
  $uids = array_column($scene['users'], 'uid');
  $rows = \Drupal::database()->select('user_activity_digest', 'd')->fields('d')
    ->condition('uid', $uids, 'IN')->execute()->fetchAll();
  $scene['digest_rows_before_delivery'] = count($rows);
  se27_require(count($rows) > 0, 'no digest storage; do not treat an empty capture as PASS');
  foreach ($scene['cases'] as $name => $case) {
    if (!isset($case['template'])) {
      continue;
    }
    $activity_ids = array_column($case['receipts'], 'activity');
    foreach (['member', 'removed'] as $role) {
      $found = array_filter($rows, fn($row) => (int) $row->uid === $scene['users'][$role]['uid']
        && in_array((int) $row->activity, $activity_ids, TRUE));
      se27_require((bool) $found, $name . ' lacks stored digest for ' . $role);
    }
  }
  \Drupal::state()->set('digest.' . $scene['frequency'] . '.last_run', 0);
  \Drupal::moduleHandler()->loadInclude('activity_send_email', 'module');
  // Run ONLY the mail scheduling cron hook; no search/AI cron side effects.
  \Drupal::moduleHandler()->invoke('activity_send_email', 'cron');
}
elseif ($action === 'finish') {
  se27_require(!empty($scene['access_checked']), 'access evidence missing');
  foreach (['activity_logger_message', 'activity_creator_logger', 'activity_creator_activities',
    'activity_send_email_worker', 'activity_digest_worker'] as $queue) {
    se27_require((int) \Drupal::queue($queue)->numberOfItems() === 0, 'queue not empty: ' . $queue);
  }
  foreach (se27_advanced_counts() as $state => $count) {
    se27_require($state === 'success' || !$count, 'Advanced Queue pending/failed jobs');
  }
  foreach (['member', 'nonmember', 'removed'] as $role) {
    $sent = \Drupal::service('plugin.manager.mail')->mail('social_swiftmail', 'test',
      $users[$role]->getEmail(), 'en', ['site_name' => $scene['control']]);
    se27_require(!empty($sent['result']), 'transport control failed: ' . $role);
  }
  $scene['delivered'] = TRUE;
}
else {
  throw new RuntimeException('Unknown SITE_EMAIL_ACTION');
}
se27_save($scene);
print strtoupper($action) . ' ' . $scene['run'] . "\n";
