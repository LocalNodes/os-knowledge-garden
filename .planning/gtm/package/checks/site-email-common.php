<?php
// Helpers for the throwaway scripts; this file alone performs no operation.
use Drupal\Core\Site\Settings;

function se27_require(bool $condition, string $message): void {
  if (!$condition) {
    throw new RuntimeException('INCOMPLETE: ' . $message);
  }
}

function se27_guard(): void {
  se27_require(Settings::get('site_email_checks') === TRUE, 'test settings flag missing');
  se27_require(getenv('WORKER_ENABLED') === 'false', 'recreate with WORKER_ENABLED=false');
  se27_require(\Drupal::moduleHandler()->moduleExists('site_email_checks'), 'test module missing');
  $profile = \Drupal::service('extension.list.profile')->getExtensionInfo('social');
  se27_require(($profile['version'] ?? '') === '13.1.0', 'this kit targets Social 13.1.0');
  $transport = \Drupal::entityTypeManager()->getStorage('mailer_transport')->load('smtp');
  se27_require($transport && $transport->getDsn() === 'smtp://mailpit:1025', 'SMTP override missing');
}

function se27_save(array $scene): void {
  \Drupal::state()->set('site_email_checks.current', $scene);
  $directory = '/tmp/site-email-check-state';
  if (!is_dir($directory)) {
    se27_require(mkdir($directory, 0700), 'cannot create manifest directory');
  }
  $json = json_encode($scene, JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR);
  se27_require(file_put_contents($directory . '/manifest.json', $json) !== FALSE, 'cannot save manifest');
}

function se27_load(): array {
  $scene = \Drupal::state()->get('site_email_checks.current', []);
  se27_require(isset($scene['run']), 'build the scene first');
  return $scene;
}

function se27_objects($entities): array {
  return array_map(fn($entity) => ['type' => $entity->getEntityTypeId(),
    'id' => (int) $entity->id()], $entities);
}

function se27_advanced_counts(): array {
  if (!\Drupal::moduleHandler()->moduleExists('social_advanced_queue')) {
    return [];
  }
  $queue = \Drupal::entityTypeManager()->getStorage('advancedqueue_queue')->load('default');
  se27_require((bool) $queue, 'Advanced Queue default configuration missing');
  return $queue->getBackend()->countJobs();
}
