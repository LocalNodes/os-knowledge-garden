<?php

declare(strict_types=1);

namespace Drupal\Tests\localnodes_moderation\Kernel;

use Drupal\activity_creator\Entity\Activity;
use Drupal\Core\Entity\EntityInterface;
use Drupal\Core\Mail\MailManagerInterface;
use Drupal\Core\Session\AccountInterface;
use Drupal\flag\Entity\Flagging;
use Drupal\flag\FlaggingInterface;
use Drupal\message\Entity\Message;
use Drupal\message\Entity\MessageTemplate;
use Drupal\user\Entity\User;

/**
 * Reports, the notices about them and the emails, with every mail caught.
 *
 * The notice is made as Open Social makes it (it points at the report), and
 * goes through the real recipient list, the real mail steps and the real
 * text renderer; only the last hand-over to the mail system is caught.
 */
abstract class ReportNoticeKernelTestBase extends ModerationKernelTestBase {

  protected static $modules = [
    'language', 'profile', 'social_user', 'role_delegation', 'social_core',
    'message', 'dynamic_entity_reference', 'activity_creator', 'activity_logger',
    'activity_send', 'activity_send_email', 'social_content_report',
  ];

  /** The words only the full notice carries. */
  protected const WORDS = 'REPORT_NOTICE_FULL_WORDS';

  /** The full notice as the daily email words it. */
  protected const DAILY = 'reported something for review';

  /** What a site reader gets when they may not read the item. */
  protected const GENERIC = 'A report was made on this site.';

  /** @var array<int, array{to: string, body: string, subject: string}> */
  protected array $delivered = [];

  protected function setUp(): void {
    parent::setUp();
    $this->installConfig(['language']);
    foreach (['profile', 'message', 'activity'] as $type) {
      $this->installEntitySchema($type);
    }
    $this->installSchema('flag', ['flag_counts']);
    $this->installSchema('activity_creator', ['activity_notification_status']);
    $this->installSchema('activity_send', ['user_activity_send']);
    $this->installSchema('activity_send_email', ['user_activity_digest']);
    foreach (['entity', 'message', 'recipient_user', 'recipient_group', 'destinations', 'status', 'output_text'] as $suffix) {
      $field = 'field_activity_' . $suffix;
      $this->installShippedConfig('activity_creator', ["field.storage.activity.$field", "field.field.activity.activity.$field"]);
    }
    $this->installShippedConfig('social_content_report', ['flag.flag.report_node', 'flag.flag.report_post', 'flag.flag.report_comment']);
    $this->config('activity_send.settings')->set('activity_send_offline_window', 0)->save();
    $this->config('social_user.settings')->set('do_not_send_emails_new_users', FALSE)->save();
    $this->config('system.site')->set('name', 'Notice test site')->set('mail', 'notice@example.invalid')->save();
    $this->container->get('theme_installer')->install(['stark']);
    $this->config('system.theme')->set('default', 'stark')->save();
    $language = $this->container->get('language_manager');
    $language->setConfigOverrideLanguage($language->getDefaultLanguage());
    $this->container->get('router.builder')->rebuild();

    $transport = $this->createMock(MailManagerInterface::class);
    $transport->method('mail')->willReturnCallback(function ($module, $key, $to, $langcode, $params): array {
      $this->delivered[] = ['to' => (string) $to, 'body' => (string) ($params['body'] ?? ''), 'subject' => (string) ($params['subject'] ?? '')];
      return ['result' => TRUE];
    });
    $this->container->set('plugin.manager.mail', $transport);
    MessageTemplate::create([
      'template' => 'content_reported', 'label' => 'Content reported',
      'text' => array_fill(0, 3, ['value' => self::WORDS, 'format' => 'plain_text']),
      'settings' => ['token options' => ['token replace' => TRUE]],
      'third_party_settings' => ['activity_logger' => ['email_subject' => 'Report notice subject']],
    ])->save();
  }

  /** A member's report on an item. */
  protected function report(EntityInterface $item, AccountInterface $reporter): FlaggingInterface {
    $report = Flagging::create([
      'uid' => $reporter->id(), 'flag_id' => 'report_' . $item->getEntityTypeId(),
      'entity_type' => $item->getEntityTypeId(), 'entity_id' => $item->id(), 'global' => 0,
    ]);
    $report->save();
    return $report;
  }

  /**
   * One person's notice about a report, as Open Social stores it.
   *
   * Each person told has a notice of their own; saving it also stores their
   * in-site notice.
   *
   * @return array{\Drupal\activity_creator\Entity\Activity, \Drupal\message\Entity\Message}
   */
  protected function notice(FlaggingInterface $report, AccountInterface $recipient): array {
    $message = Message::create(['template' => 'content_reported', 'uid' => $report->getOwnerId()]);
    $message->save();
    $activity = Activity::create([
      'user_id' => $report->getOwnerId(), 'status' => 1,
      'field_activity_entity' => ['target_type' => 'flagging', 'target_id' => $report->id()],
      'field_activity_message' => $message->id(),
      'field_activity_recipient_user' => ['target_id' => $recipient->id()],
      'field_activity_destinations' => [['value' => 'notifications'], ['value' => 'email']],
      'field_activity_status' => 1,
      'field_activity_output_text' => ['value' => self::WORDS, 'format' => 'plain_text'],
    ]);
    $activity->save();
    return [$activity, $message];
  }

  /** Who Open Social's notice maker would address for a report. */
  protected function recipients(FlaggingInterface $report): array {
    $plugin = $this->container->get('plugin.manager.activity_context.processor')->createInstance('content_report_activity_context');
    $found = $plugin->getRecipients(['related_object' => [['target_type' => 'flagging', 'target_id' => $report->id()]]], 0, 0);
    $ids = array_map('intval', array_column($found, 'target_id'));
    sort($ids);
    return $ids;
  }

  /** Stores one person's waiting daily email, and their in-site notice if it is gone. */
  protected function store(Activity $activity, AccountInterface $recipient): void {
    $database = $this->container->get('database');
    [$waiting, $shown] = $this->stored($activity, $recipient);
    if ($waiting === 0) {
      $database->insert('user_activity_digest')->fields([
        'uid' => $recipient->id(), 'activity' => $activity->id(), 'frequency' => 'daily', 'timestamp' => 1800000000,
      ])->execute();
    }
    if ($shown === 0) {
      $database->insert('activity_notification_status')->fields(['uid' => $recipient->id(), 'aid' => $activity->id(), 'status' => 1])->execute();
    }
  }

  /** How many stored copies one person has: [waiting emails, in-site notices]. */
  protected function stored(Activity $activity, AccountInterface $recipient): array {
    $database = $this->container->get('database');
    return [
      (int) $database->select('user_activity_digest', 'd')->condition('uid', $recipient->id())->condition('activity', $activity->id())->countQuery()->execute()->fetchField(),
      (int) $database->select('activity_notification_status', 'n')->condition('uid', $recipient->id())->condition('aid', $activity->id())->countQuery()->execute()->fetchField(),
    ];
  }

  /**
   * Sends one person's email by the given step and returns what went out.
   *
   * @param string $stage
   *   'immediately', 'daily' (stores the line of the daily email), 'none',
   *   or 'queued_digest' (the daily email itself).
   */
  protected function deliver(string $stage, Activity $activity, Message $message, AccountInterface $recipient): array {
    $this->delivered = [];
    $user = User::load($recipient->id());
    if ($stage === 'queued_digest') {
      $worker = $this->container->get('plugin.manager.queue_worker')->createInstance('activity_digest_worker');
      $worker->processItem(['uid' => $user->id(), 'frequency' => 'daily', 'activities' => [$activity->id()]]);
    }
    else {
      $this->container->get('plugin.manager.emailfrequency')->createInstance($stage)->processItem($activity, $message, $user, self::WORDS);
    }
    return $this->delivered;
  }

  /** The words the full notice carries when sent by the given step. */
  protected function full(string $stage): string {
    return $stage === 'queued_digest' ? self::DAILY : self::WORDS;
  }

  /** Whether the person may open the notice in the site. */
  protected function opens(Activity $activity, AccountInterface $account): bool {
    return $this->container->get('localnodes_platform.group_notice_cleanup')->opens($activity, (int) $account->id());
  }

  /** Forgets every loaded item and every access answer, as a new request does. */
  protected function newRequest(): void {
    $entities = $this->container->get('entity_type.manager');
    foreach (['node', 'comment', 'post', 'group', 'group_content', 'flagging', 'activity', 'user'] as $type) {
      $entities->getStorage($type)->resetCache();
      $entities->getAccessControlHandler($type)->resetCache();
    }
  }

}
