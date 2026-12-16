<?php
// BUILD only. Real save hooks select recipients later; no hand-made mail activity.
require_once __DIR__ . '/site-email-common.php';
use Drupal\activity_send_email\Plugin\ActivityDestination\EmailActivityDestination;

se27_guard();
$frequency = getenv('SITE_EMAIL_FREQUENCY');
se27_require(in_array($frequency, ['immediately', 'daily', 'weekly'], TRUE), 'bad frequency');
$revoke = getenv('SITE_EMAIL_REVOKE') === '1';
$manager = \Drupal::entityTypeManager();
foreach (['social_post', 'social_comment', 'social_like', 'social_mentions',
  'social_group_flexible_group', 'activity_send_email'] as $module) {
  se27_require(\Drupal::moduleHandler()->moduleExists($module), 'missing module ' . $module);
}
se27_require((bool) $manager->getStorage('user_role')->load('verified'), 'verified role missing');
foreach (['activity_logger_message', 'activity_creator_logger', 'activity_creator_activities',
  'activity_send_email_worker', 'activity_digest_worker'] as $queue) {
  se27_require((int) \Drupal::queue($queue)->numberOfItems() === 0, 'start with idle queue ' . $queue);
}
foreach (se27_advanced_counts() as $state => $count) {
  se27_require($state === 'success' || !$count, 'start with an idle Advanced Queue');
}
$run = 'SE27' . strtoupper(bin2hex(random_bytes(5)));
$scene = ['run' => $run, 'frequency' => $frequency, 'revoke' => $revoke,
  'cases' => [], 'users' => [], 'prepared' => FALSE, 'delivered' => FALSE];
$templates = ['create_content_in_joined_group', 'create_comment_author_node_post',
  'create_like_node_or_post', 'create_mention_post'];
$accounts = [];
foreach (['actor', 'member', 'nonmember', 'removed'] as $role) {
  $account = $manager->getStorage('user')->create([
    'name' => strtolower($run) . '_' . $role,
    'mail' => strtolower($run) . '.' . $role . '@example.invalid',
    'status' => 1, 'roles' => ['verified'], 'preferred_langcode' => 'en',
    'access' => time(), 'login' => time(),
  ]);
  $account->save();
  EmailActivityDestination::setSendUserSettings('email', $account, array_fill_keys($templates, $frequency));
  $saved = EmailActivityDestination::getSendEmailUserSettings($account);
  foreach ($templates as $template) {
    se27_require(($saved[$template] ?? NULL) === $frequency, 'preference not saved');
  }
  $accounts[$role] = $account;
  $scene['users'][$role] = ['uid' => (int) $account->id(), 'mail' => $account->getEmail()];
}
$switcher = \Drupal::service('account_switcher');
$switcher->switchTo($accounts['actor']);
try {
  $group = $manager->getStorage('group')->create([
    'type' => 'flexible_group', 'label' => $run . ' private house',
    'uid' => $accounts['actor']->id(), 'field_flexible_group_visibility' => 'members',
    'field_group_allowed_visibility' => ['group'], 'field_group_allowed_join_method' => 'added',
  ]);
  $group->save();
  foreach (['actor', 'member', 'removed'] as $role) {
    $group->addMember($accounts[$role]);
  }
  $scene['group'] = (int) $group->id();
  $pages = [];
  $post = function ($owner, $text) use ($manager, $group, &$pages) {
    $entity = $manager->getStorage('post')->create([
      'type' => 'post', 'user_id' => $owner->id(), 'status' => 1,
      'field_post' => ['value' => $text, 'format' => 'basic_html'],
      'field_recipient_group' => $group->id(), 'field_visibility' => '3',
    ]);
    $entity->save();
    $pages[] = $entity;
    return $entity;
  };
  $cases = &$scene['cases'];
  foreach (['post', 'comment', 'like', 'mention', 'document_title', 'document_body', 'tail'] as $case) {
    $cases[$case] = ['marker' => $run . '_' . strtoupper($case), 'objects' => []];
  }
  $entity = $post($accounts['actor'], $cases['post']['marker'] . ' ' .
    str_repeat('padding ', 60) . $cases['tail']['marker']);
  $cases['post']['objects'] = $cases['tail']['objects'] = se27_objects([$entity]);
  $cases['post']['template'] = 'create_content_in_joined_group';
  $comments = $likes = [];
  foreach (['member', 'removed'] as $role) {
    $parent = $post($accounts[$role], $run . ' comment parent ' . $role);
    $comment = $manager->getStorage('comment')->create([
      'comment_type' => 'post_comment', 'entity_type' => 'post', 'entity_id' => $parent->id(),
      'field_name' => 'field_post_comments', 'uid' => $accounts['actor']->id(),
      'subject' => 'Synthetic reply', 'status' => 1,
      'field_comment_body' => ['value' => $cases['comment']['marker'], 'format' => 'basic_html'],
    ]);
    $comment->save();
    $pages[] = $comment;
    $comments[] = $comment;
    $liked = $post($accounts[$role], $cases['like']['marker']);
    $vote = $manager->getStorage('vote')->create([
      'type' => 'like', 'entity_type' => 'post', 'entity_id' => $liked->id(),
      'user_id' => $accounts['actor']->id(), 'value' => 1, 'value_type' => 'points',
    ]);
    $vote->save();
    $likes[] = $vote;
  }
  $cases['comment'] += ['template' => 'create_comment_author_node_post'];
  $cases['comment']['objects'] = se27_objects($comments);
  $cases['like'] += ['template' => 'create_like_node_or_post'];
  $cases['like']['objects'] = se27_objects($likes);
  $mentioned = $post($accounts['actor'], $cases['mention']['marker']);
  // CLI skips editor mention parsing: use the same fields as mentions_crud_update().
  $mentions = [];
  foreach (['member', 'removed', 'nonmember'] as $role) {
    $mention = $manager->getStorage('mentions')->create([
      'entity_type' => 'post', 'entity_id' => $mentioned->id(),
      'uid' => $accounts[$role]->id(), 'auid' => $accounts['actor']->id(),
    ]);
    $mention->save();
    $mentions[] = $mention;
  }
  $cases['mention'] += ['template' => 'create_mention_post'];
  $cases['mention']['objects'] = se27_objects($mentions);
  $topic = $manager->getStorage('node')->create([
    'type' => 'topic', 'title' => $cases['document_title']['marker'],
    'uid' => $accounts['actor']->id(), 'status' => 1, 'created' => time() - 60,
    'field_content_visibility' => 'group',
    'body' => ['value' => $cases['document_body']['marker'], 'format' => 'basic_html'],
  ]);
  $topic->save();
  $relationship = $group->addRelationship($topic, 'group_node:topic');
  $cases['document_title']['objects'] = $cases['document_body']['objects'] = se27_objects([$relationship]);
  $cases['document_title']['template'] = 'create_content_in_joined_group';
  $scene['control'] = $run . '_CONTROL';
  $pages[] = $topic;
  $scene['pages'] = se27_objects($pages);
  se27_save($scene);
}
finally {
  $switcher->switchBack();
}
print 'BUILT ' . $run . ' ' . $frequency . ($revoke ? ' revoke' : ' baseline') . "\n";
