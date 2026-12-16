<?php
// Read-only: drush php:script /tmp/site-email-checks/site-email-r1.php
use Drupal\Core\Site\Settings;

$factory = \Drupal::configFactory();
$roles = [];
$site_mail = $factory->get('system.site')->get('mail');
$host_mail = Settings::get('localnodes_host_report_email', '');
foreach ([$site_mail => 'site mail', $host_mail => 'host'] as $address => $role) {
  if ($address !== '') {
    $roles[strtolower($address)] = $role;
  }
}
$users = \Drupal::entityTypeManager()->getStorage('user');
$ids = $users->getQuery()->accessCheck(FALSE)
  ->condition('roles', ['sitemanager', 'contentmanager', 'administrator'], 'IN')
  ->execute();
foreach ($users->loadMultiple($ids) as $user) {
  $roles[strtolower($user->getEmail())] ??= 'manager';
}
$clean = function ($value, $key = '') use (&$clean, $roles) {
  if (preg_match('/^(password|pass|secret|api_key|private_key|credential|access_key|secret_key|auth_token|token)$/i', $key)) {
    return '[secret omitted]';
  }
  if (is_array($value)) {
    $result = [];
    foreach ($value as $name => $child) {
      $safe_name = preg_replace('/[^\s<>"\x27]+@[^\s<>"\x27]+/', '[recipient]', (string) $name);
      $result[$safe_name] = $clean($child, (string) $name);
    }
    return $result;
  }
  if (!is_string($value)) {
    return $value;
  }
  if ($key === 'dsn') {
    $parts = parse_url($value);
    return $parts ? ['scheme' => $parts['scheme'] ?? '',
      'host' => $parts['host'] ?? '', 'port' => $parts['port'] ?? NULL]
      : '[transport details omitted]';
  }
  return preg_replace_callback('~[A-Z0-9.!#$%&\x27*+/=?^_`{|}\x7e-]+@[A-Z0-9.-]+~i',
    fn($match) => '[' . ($roles[strtolower(trim($match[0]))] ?? 'recipient') . ']', $value);
};
$names = ['system.site', 'user.settings', 'user.mail', 'activity_send.settings',
  'social_swiftmail.settings', 'social_event_invite.settings',
  'social_group_invite.settings', 'social_email_broadcast.settings',
  'private_message.settings', 'symfony_mailer.settings', 'automated_cron.settings'];
foreach (['message.template.', 'symfony_mailer.mailer_policy.',
  'symfony_mailer.mailer_transport.'] as $prefix) {
  $names = array_merge($names, $factory->listAll($prefix));
}
$profile = \Drupal::service('extension.list.profile')->getExtensionInfo('social');
$out = ['drupal_version' => \Drupal::VERSION, 'social_version' => $profile['version'] ?? 'UNVERIFIED',
  'modules' => array_keys($factory->get('core.extension')->get('module') ?? []),
  'host_report_recipient' => $host_mail === '' ? 'not configured' : '[host]',
  'test_bypass_enabled' => (bool) Settings::get('site_email_checks')];
foreach (array_unique($names) as $name) {
  $config = $factory->get($name);
  $out['config'][$name] = $config->isNew() ? 'ABSENT' : $clean($config->get());
}
print json_encode($out, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR) . "\n";
