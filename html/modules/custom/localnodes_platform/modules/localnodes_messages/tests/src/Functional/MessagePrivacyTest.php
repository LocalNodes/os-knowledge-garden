<?php

declare(strict_types=1);

namespace Drupal\Tests\localnodes_messages\Functional;

use Drupal\advancedqueue\Entity\Queue;
use Drupal\activity_creator\Entity\Activity;
use Drupal\Core\File\FileSystemInterface;
use Drupal\Core\Session\AccountInterface;
use Drupal\file\Entity\File;
use Drupal\localnodes_platform\Export\ConversationRows;
use Drupal\localnodes_platform\Export\SiteExporter;
use Drupal\message\Entity\Message;
use Drupal\views\Entity\View;
use Drupal\views\Views;
use Drupal\localnodes_platform\Mail\NoticeMailTemplates;
use Drupal\private_message\Entity\PrivateMessage;
use Drupal\private_message\Entity\PrivateMessageThreadInterface;
use Drupal\search_api\Entity\Server;
use Drupal\symfony_mailer_test\MailerTestServiceInterface;
use Drupal\Tests\BrowserTestBase;
use Drupal\user\UserInterface;
use Symfony\Component\Process\Process;

/**
 * Private messages are readable on the site only by the people in them.
 *
 * Functional, because private messages need Open Social's profile, editor
 * and activity stack, which does not boot in a Kernel test.
 */
final class MessagePrivacyTest extends BrowserTestBase {

  protected $profile = 'social';

  protected $defaultTheme = 'socialblue';

  protected $strictConfigSchema = FALSE;

  /**
   * Words that appear only in the message, so any copy of them is a leak.
   */
  private const CANARY = 'Quillfeather-Canary-7731';

  /**
   * A conversation subject that appears nowhere else.
   *
   * Open Social shows a conversation's subject on no page today, so the
   * check that refused pages leave it out guards a later change.
   */
  private const SUBJECT = 'Thistledown-Subject-4410';

  private UserInterface $writer;

  private UserInterface $reader;

  private UserInterface $outsider;

  protected function setUp(): void {
    // The install's final cron run can reach search_api_solr_cron(), whose
    // request to Solr prints its response; PHPUnit would fail the test for
    // unexpected output.
    ob_start();
    try {
      parent::setUp();
    }
    finally {
      ob_end_clean();
    }
    $solr = Server::load('social_solr');
    if ($solr !== NULL) {
      $backend_config = $solr->getBackendConfig();
      $backend_config['connector_config']['host'] = 'solr.invalid';
      $solr->setBackendConfig($backend_config)->save();
    }

    // Every site runs the platform module, so the test does too. The mailer's
    // test module swaps the transport for a null one and keeps every sent
    // mail in state, where the notice test reads it.
    $this->container->get('module_installer')->install(['localnodes_platform', 'localnodes_messages', 'symfony_mailer_test']);
    $this->rebuildContainer();
    $this->container->get('router.builder')->rebuild();
    $this->container->get('module_handler')->loadAll();
    // The platform module sets the notice mail's words when it is installed
    // after this one; do the same here.
    NoticeMailTemplates::configure();

    // The platform module blocks the first account when it is installed. The
    // tests below sign it in to prove the refusals hold for it too, so it is
    // turned back on here.
    $root = $this->container->get('entity_type.manager')->getStorage('user')->loadUnchanged(1);
    $this->assertTrue($root->isBlocked(), 'The platform module blocks the first account.');
    $root->activate()->save();

    $this->writer = $this->createAccount('pm_writer', ['verified']);
    $this->reader = $this->createAccount('pm_reader', ['verified']);
    // The platform module sends no mail to reserved addresses such as
    // example.com, where test accounts get theirs; the reader needs a normal
    // one to receive the notice. The mailer's test module still sends nothing.
    $this->reader->setEmail('pm_reader@localnodes-mailcheck.org')->save();
    $this->outsider = $this->createAccount('pm_outsider', ['verified']);
  }

  /**
   * Nobody outside a conversation opens it, whatever their role.
   */
  public function testOnlyThePeopleInAConversationReadIt(): void {
    [$thread, $message] = $this->send($this->writer, $this->reader, 'Garden keys are under the blue pot. ' . self::CANARY, self::SUBJECT);
    $paths = [
      '/private-messages/' . $thread->id(),
      '/private-messages/' . $thread->id() . '/delete',
      '/private-messages/' . $thread->id() . '/clear-personal-history',
      '/private-message/' . $message->id(),
      '/private-message/' . $message->id() . '/delete',
    ];

    foreach ([$this->writer, $this->reader] as $member) {
      $this->drupalLogin($member);
      $this->drupalGet($paths[0]);
      $this->assertSession()->statusCodeEquals(200);
      $this->assertSession()->pageTextContains(self::CANARY);
    }

    $others = [
      'a member outside it' => $this->outsider,
      'a content manager' => $this->createAccount('pm_content', ['verified', 'contentmanager']),
      'a site manager' => $this->createAccount('pm_site', ['verified', 'sitemanager']),
      'an administrator' => $this->createAccount('pm_admin', ['verified', 'administrator']),
      'the first account' => $this->rootUser,
    ];
    $types = $this->container->get('entity_type.manager');
    foreach ($others as $who => $account) {
      // The administrator role and the first account hold every permission,
      // 'administer private messages' included; the refusal still wins.
      foreach (['view', 'update', 'delete', 'clear_personal_history'] as $operation) {
        $this->assertFalse($types->getAccessControlHandler('private_message_thread')->access($thread, $operation, $account), "$who may not $operation the conversation.");
      }
      foreach (['view', 'update', 'delete'] as $operation) {
        $this->assertFalse($types->getAccessControlHandler('private_message')->access($message, $operation, $account), "$who may not $operation the message.");
      }
      $this->signIn($account);
      foreach ($paths as $path) {
        $this->drupalGet($path);
        $this->assertSession()->statusCodeEquals(403);
        $this->assertNothingOfTheConversation();
      }
      $this->drupalGet('/user/inbox');
      $this->assertSession()->pageTextNotContains(self::CANARY);
      // The module's "delete every conversation" pages are closed to all.
      foreach (['/admin/config/private-message/uninstall', '/admin/config/private-message/uninstall/confirm'] as $path) {
        $this->drupalGet($path);
        $this->assertSession()->statusCodeEquals(403);
      }
    }
    $this->assertNotNull($this->container->get('entity_type.manager')->getStorage('private_message_thread')->loadUnchanged($thread->id()), 'The conversation is still there.');

    $this->drupalLogout();
    foreach ($paths as $path) {
      $this->drupalGet($path);
      $this->assertSession()->pageTextNotContains(self::CANARY);
    }
  }

  /**
   * The public box on someone's profile does not look like a private message.
   */
  public function testProfileBoxSaysItIsPublic(): void {
    $this->drupalLogin($this->writer);
    $this->drupalGet('/user/' . $this->reader->id() . '/stream');
    $this->assertSession()->statusCodeEquals(200);
    $this->assertSession()->pageTextContains("Write on " . $this->reader->getDisplayName() . "'s profile, where others can read it");
    $this->assertSession()->pageTextNotContains('Leave a message to');
  }

  /**
   * A blocked person cannot send, by reply or by a new message.
   */
  public function testBlockingStopsTheSender(): void {
    [$thread] = $this->send($this->writer, $this->reader, 'First note.');
    $this->assertSame('active', $this->config('private_message.settings')->get('ban_mode'));

    // The reader blocks the writer through the module's own pages.
    $this->drupalLogin($this->reader);
    $this->drupalGet('/private-message/ban/' . $this->writer->id());
    $this->assertSession()->statusCodeEquals(200);
    $this->submitForm([], 'Confirm');
    $this->assertSame([(int) $this->writer->id()], array_map('intval', $this->container->get('private_message.ban_manager')->getBannedUsers((int) $this->reader->id())));

    $count = $this->countMessages();

    // The person who blocked cannot start a new message to the blocked one.
    $this->drupalGet('/private-message/create', ['query' => ['recipient' => $this->writer->id()]]);
    $this->submitForm(['message[0][value]' => 'Blocked way ' . self::CANARY], 'Send');
    $this->assertSession()->pageTextContains('You have blocked this person.');
    $this->assertSame($count, $this->countMessages(), 'No message was saved.');

    $this->drupalLogin($this->writer);
    $this->drupalGet('/private-messages/' . $thread->id());
    $this->assertSession()->pageTextContains('This person is not taking messages from you.');
    $this->assertSession()->fieldNotExists('message[0][value]');

    // A new message to the same person goes through the other form.
    $this->drupalGet('/private-message/create', ['query' => ['recipient' => $this->reader->id()]]);
    $this->assertSession()->statusCodeEquals(200);
    $this->submitForm(['message[0][value]' => 'Second note ' . self::CANARY], 'Send');
    $this->assertSession()->pageTextContains('This person is not taking messages from you.');
    $this->assertSame($count, $this->countMessages(), 'No message was saved.');

    // A member nobody blocked still writes to the reader.
    $this->drupalLogin($this->outsider);
    $this->drupalGet('/private-message/create', ['query' => ['recipient' => $this->reader->id()]]);
    // Members read plain words, not the modules' own labels.
    $this->assertStringStartsWith('Write a message |', $this->getSession()->getPage()->find('css', 'title')->getText());
    $this->assertSession()->pageTextContains('Who to write to.');
    $this->submitForm(['message[0][value]' => 'Hello from the outsider.'], 'Send');
    $this->assertSame($count + 1, $this->countMessages());
    // The new conversation holds both people, so the reader gets the message.
    $thread = $this->container->get('private_message.service')->getThreadForMembers([$this->outsider, $this->reader]);
    $this->assertNotNull($thread->id(), 'The new message started a conversation with the reader in it.');
    $this->assertEqualsCanonicalizing([(int) $this->outsider->id(), (int) $this->reader->id()], array_map('intval', $thread->getMembersId()));

    $this->drupalLogin($this->reader);
    $this->drupalGet('/user/inbox');
    $this->assertStringStartsWith('Messages |', $this->getSession()->getPage()->find('css', 'title')->getText());
    $this->assertSession()->pageTextContains('Hello from the outsider.');
  }

  /**
   * The notice names who wrote and carries none of the message's words.
   */
  public function testNoticeMailNamesOnlyTheSender(): void {
    $this->assertFalse((bool) $this->config('private_message.settings')->get('enable_notifications'), "The base module's own mail is off.");
    $this->assertFalse((bool) $this->config('message.template.private_message_notification')->get('status'), "The base module's mail template is off.");

    $this->send($this->writer, $this->reader, 'Meet at the orchard gate. ' . self::CANARY, 'Subject ' . self::CANARY);
    $this->runActivityQueues();

    $mails = $this->sentMails();
    $this->assertNotEmpty($mails, 'A notice was sent.');
    $to_reader = [];
    foreach ($mails as $mail) {
      $this->assertNotSame('private_message', $mail->getType(), "The base module's mail is not sent.");
      $text = $mail->getSubject() . "\n" . $mail->getHtmlBody() . "\n" . $mail->getTextBody();
      $this->assertStringNotContainsString(self::CANARY, $text, 'A notice carries none of the message.');
      foreach ($mail->getTo() as $address) {
        if ($address->getEmail() === $this->reader->getEmail()) {
          $to_reader[] = $text;
        }
      }
    }
    $this->assertCount(1, $to_reader, 'The reader gets one notice.');
    $this->assertStringContainsString('sent you a private message', $to_reader[0]);
    $this->assertStringContainsString($this->writer->getDisplayName(), $to_reader[0]);
  }

  /**
   * The mail sent so far, as captured by the mailer's test module; clears it.
   *
   * @return \Drupal\symfony_mailer\EmailInterface[]
   */
  private function sentMails(): array {
    $state = $this->container->get('state');
    $state->resetCache();
    $mails = $state->get(MailerTestServiceInterface::STATE_KEY, []);
    $state->delete(MailerTestServiceInterface::STATE_KEY);
    return $mails;
  }

  /**
   * The notice records of a message stay with the people in it.
   *
   * Open Social keeps a "message" entity and an activity for each notice,
   * naming the sender, the recipient and the conversation. Their admin pages
   * and every listing that checks access leave them out for anyone else.
   */
  public function testNoticeRecordsStayWithTheConversation(): void {
    [$thread] = $this->send($this->writer, $this->reader, 'Seed swap on Sunday. ' . self::CANARY, self::SUBJECT);
    $this->runActivityQueues();
    $this->sentMails();
    [$mids, $aids] = $this->conversationIds();
    $this->assertNotEmpty($mids, 'The message made a notice record.');
    $this->assertNotEmpty($aids, 'The message made an activity.');
    [$other_mid, $other_aid] = $this->otherNotice();

    $types = $this->container->get('entity_type.manager');
    $switcher = $this->container->get('account_switcher');

    // The people in the conversation still find its records.
    $switcher->switchTo($this->reader);
    try {
      $this->assertNotEmpty(array_intersect($aids, $this->visibleIds('activity')), 'The reader still lists the activity about their conversation.');
    }
    finally {
      $switcher->switchBack();
    }

    $others = [
      'a site manager' => $this->createAccount('pm_site2', ['verified', 'sitemanager']),
      'an administrator' => $this->createAccount('pm_admin2', ['verified', 'administrator']),
      'the first account' => $this->rootUser,
    ];
    foreach ($others as $who => $account) {
      foreach ($aids as $aid) {
        $activity = $types->getStorage('activity')->loadUnchanged($aid);
        foreach (['view', 'update', 'delete'] as $operation) {
          $this->assertFalse($activity->access($operation, $account), "$who may not $operation activity $aid.");
        }
      }
      foreach ($mids as $mid) {
        $message = $types->getStorage('message')->loadUnchanged($mid);
        foreach (['view', 'update', 'delete'] as $operation) {
          $this->assertFalse($message->access($operation, $account), "$who may not $operation notice record $mid.");
        }
      }
      $switcher->switchTo($account);
      try {
        $this->assertSame([], array_values(array_intersect($aids, $this->visibleIds('activity'))), "$who lists no activity about the conversation.");
        $this->assertSame([], array_values(array_intersect($mids, $this->visibleIds('message'))), "$who lists no notice record of it.");
        $this->assertContains($other_aid, $this->visibleIds('activity'), "$who still lists other activities.");
        $this->assertContains($other_mid, $this->visibleIds('message'), "$who still lists other notice records.");
      }
      finally {
        $switcher->switchBack();
      }

      $this->signIn($account);
      foreach ($aids as $aid) {
        foreach (['', '/edit', '/delete'] as $suffix) {
          $this->drupalGet("/admin/structure/activity/$aid$suffix");
          $this->assertSession()->statusCodeEquals(403);
          $this->assertSession()->pageTextNotContains('private-messages/' . $thread->id());
          $this->assertNothingOfTheConversation();
        }
      }
      $this->drupalGet('/admin/structure/activity');
      foreach ($aids as $aid) {
        $this->assertSession()->linkByHrefNotExists("/admin/structure/activity/$aid/edit");
      }
      $this->drupalGet('/admin/content/message');
      $this->assertSession()->pageTextNotContains(self::CANARY);
    }

    // The admin overview of notice records leaves them out too.
    $switcher->switchTo($others['an administrator']);
    try {
      $view = \Drupal\views\Views::getView('message');
      $this->assertNotNull($view);
      $view->setDisplay('page_1');
      $view->setItemsPerPage(0);
      $view->execute();
      $listed = array_map(fn ($row): int => (int) $row->_entity->id(), $view->result);
      $this->assertSame([], array_values(array_intersect($mids, $listed)), 'The message overview lists no notice record of the conversation.');
    }
    finally {
      $switcher->switchBack();
    }
  }

  /**
   * The organizer's export leaves messages out; the nightly backup keeps them.
   */
  public function testExportLeavesMessagesOutBackupKeepsThem(): void {
    $this->send($this->writer, $this->reader, 'The plot rota is in the shed. ' . self::CANARY, 'Subject ' . self::CANARY);
    $this->runActivityQueues();
    // The mailer's test module refuses to start while sent mail is unread.
    $this->sentMails();
    $this->assertStringContainsString(self::CANARY, $this->databaseText([]), 'The words are in the database to begin with.');

    // The reader opens the conversation, which records when they read it.
    $this->drupalLogin($this->reader);
    $this->drupalGet('/private-messages/' . $this->container->get('private_message.service')->getThreadForMembers([$this->writer, $this->reader])->id());
    $this->assertSession()->statusCodeEquals(200);
    [$other_mid, $other_aid] = $this->otherNotice();
    [, $aids] = $this->conversationIds();
    $this->assertNotEmpty($aids);
    // Pending jobs: one about the conversation, one about something else,
    // and a digest holding both.
    $queues = $this->container->get('queue');
    $queues->get('activity_send_email_worker')->createItem(['entity_id' => (string) $aids[0]]);
    $queues->get('activity_send_email_worker')->createItem(['entity_id' => (string) $other_aid]);
    $queues->get('activity_digest_worker')->createItem(['uid' => $this->reader->id(), 'frequency' => 'daily', 'activities' => [(string) $aids[0], (string) $other_aid]]);
    // A second message whose notice is still waiting in the queues.
    $this->send($this->reader, $this->writer, 'Second note. ' . self::CANARY);
    [$mids, $aids] = $this->conversationIds();
    $recipient = (int) $this->reader->id();
    $this->assertTrue($this->rowsNameConversation($this->databaseRows($this->databaseText([])), $mids, $aids), 'The database holds rows about the conversation to begin with.');

    $export = $this->archiveText(FALSE);
    $this->assertStringNotContainsString(self::CANARY, $export, "The organizer's export holds none of the message's words.");
    $this->assertStringContainsString('Private messages between members', $export, 'RESTORE.md says messages are not in the copy.');
    $rows = $this->databaseRows($export);
    $this->assertFalse($this->rowsNameConversation($rows, $mids, $aids), "The organizer's export holds no row that names the conversation, its messages or its notices.");
    foreach ($rows['users_data'] ?? [] as $row) {
      $this->assertNotSame('private_message', $row['module'], 'No "last read" time for a conversation.');
    }
    // What does not refer to the conversation is all still there.
    $this->assertContains($other_mid, array_map('intval', array_column($rows['message_field_data'] ?? [], 'mid')));
    $this->assertContains($other_aid, array_map('intval', array_column($rows['activity_field_data'] ?? [], 'id')));
    // Pending jobs come and go while the export runs, so the export leaves
    // every queued job out; the backup keeps them (checked below).
    $this->assertSame([], $rows['queue'] ?? [], 'No pending job is in the copy.');
    // The reader is named as a recipient on no activity now (the test made
    // none for them besides the conversation's).
    foreach ($rows['activity__field_activity_recipient_user'] ?? [] as $row) {
      $this->assertNotSame($recipient, (int) $row['field_activity_recipient_user_target_id']);
    }

    $backup = $this->archiveText(TRUE);
    $this->assertStringContainsString(self::CANARY, $backup, 'The backup keeps the messages, so a restore brings them back.');
    $this->assertStringNotContainsString('Private messages between members', $backup);
    $this->assertTrue($this->rowsNameConversation($this->databaseRows($backup), $mids, $aids), 'The backup keeps the notice records too.');
  }


  /**
   * Notices from the base module, activities made from them, and activity
   * views that show fields, are closed to people outside the conversation.
   */
  public function testBaseModuleNoticesAndActivityViews(): void {
    [$thread, $message] = $this->send($this->writer, $this->reader, 'Bring gloves. ' . self::CANARY);
    $this->runActivityQueues();
    $this->sentMails();
    [, $aids] = $this->conversationIds();
    $this->assertNotEmpty($aids);
    [$other_mid, $other_aid] = $this->otherNotice();

    // The base module's own notice fields: one notice names the
    // conversation, one names the message.
    $by_thread = Message::create(['template' => 'private_message_notification', 'uid' => $this->writer->id(), 'field_message_pm_thread' => $thread->id()]);
    $by_thread->save();
    $by_message = Message::create(['template' => 'private_message_notification', 'uid' => $this->writer->id(), 'field_message_private_message' => $message->id()]);
    $by_message->save();
    $notices = [(int) $by_thread->id(), (int) $by_message->id()];
    // An activity whose related entity is a person, made from such a notice.
    $from_notice = Activity::create([
      'user_id' => $this->writer->id(),
      'field_activity_entity' => ['target_type' => 'user', 'target_id' => $this->reader->id()],
      'field_activity_message' => $by_thread->id(),
      'field_activity_destinations' => [['value' => 'stream_profile']],
    ]);
    $from_notice->save();
    $all_aids = array_merge($aids, [(int) $from_notice->id()]);

    $admin = $this->createAccount('pm_admin4', ['verified', 'administrator']);
    $types = $this->container->get('entity_type.manager');
    foreach ($notices as $mid) {
      $this->assertFalse($types->getStorage('message')->loadUnchanged($mid)->access('view', $admin), "An administrator may not view notice $mid.");
    }
    $this->assertFalse($types->getStorage('activity')->loadUnchanged($from_notice->id())->access('view', $admin), 'An administrator may not view the activity made from it.');

    // A view of activities that shows fields, not rendered entities: entity
    // access never runs on its rows, so only the query decides.
    View::create([
      'id' => 'pm_test_activity_fields',
      'label' => 'Activity ids',
      'base_table' => 'activity_field_data',
      'base_field' => 'id',
      'display' => [
        'default' => [
          'id' => 'default',
          'display_title' => 'Default',
          'display_plugin' => 'default',
          'position' => 0,
          'display_options' => [
            'access' => ['type' => 'none', 'options' => []],
            'query' => ['type' => 'views_query', 'options' => []],
            'pager' => ['type' => 'none', 'options' => ['offset' => 0]],
            'style' => ['type' => 'default', 'options' => []],
            'row' => ['type' => 'fields', 'options' => []],
            'fields' => [
              'id' => ['id' => 'id', 'table' => 'activity_field_data', 'field' => 'id', 'entity_type' => 'activity', 'entity_field' => 'id', 'plugin_id' => 'field'],
            ],
          ],
        ],
      ],
    ])->save();
    $listed = function ($account): array {
      $switcher = $this->container->get('account_switcher');
      $switcher->switchTo($account);
      try {
        $view = Views::getView('pm_test_activity_fields');
        $view->setDisplay('default');
        $view->execute();
        $this->assertGreaterThan(0, count($view->result));
        return array_map(fn ($row): int => (int) $row->id, $view->result);
      }
      finally {
        $switcher->switchBack();
      }
    };
    $seen = $listed($admin);
    $this->assertSame([], array_values(array_intersect($all_aids, $seen)), 'An activity view lists no activity about the conversation to an administrator.');
    $this->assertContains($other_aid, $seen, 'It still lists other activities.');
    $this->assertContains($aids[0], $listed($this->reader), 'The reader still finds the activity about their conversation.');

    // Listings of notices and activities, through entity queries.
    $switcher = $this->container->get('account_switcher');
    $switcher->switchTo($admin);
    try {
      $this->assertSame([], array_values(array_intersect($notices, $this->visibleIds('message'))), 'No base-module notice is listed.');
      $this->assertContains($other_mid, $this->visibleIds('message'));
      $this->assertNotContains((int) $from_notice->id(), $this->visibleIds('activity'), 'The activity made from such a notice is not listed.');
      $this->assertContains($other_aid, $this->visibleIds('activity'));
    }
    finally {
      $switcher->switchBack();
    }
  }

  /**
   * Rows the export rewrites are checked for every encoded form of a
   * secret, not only the plain one, since their values are written as hex.
   */
  public function testRewrittenRowsAreCheckedForEncodedSecrets(): void {
    $secret = 'Made-up secret/9&Q=';
    $database = $this->container->get('database');
    // A "last read" row, so the table is one the export rewrites, and a kept
    // row holding the secret URL-encoded.
    $database->insert('users_data')->fields(['uid' => $this->reader->id(), 'module' => 'private_message', 'name' => 'last_read', 'value' => '1', 'serialized' => 0])->execute();
    $database->insert('users_data')->fields(['uid' => $this->reader->id(), 'module' => 'localnodes_test', 'name' => 'note', 'value' => rawurlencode($secret), 'serialized' => 0])->execute();
    $this->assertStringNotContainsString($secret, rawurlencode($secret));
    $handle = fopen('php://memory', 'w+b');
    try {
      $this->exporter()->writeConversationFreeRows($handle, new ConversationRows($database), ['users_data' => 'module'], ['made-up secret' => $secret]);
      $this->fail('A URL-encoded secret in a kept row must stop the export.');
    }
    catch (\RuntimeException $e) {
      $this->assertSame('Secret check failed: made-up secret (URL-encoded) is in table users_data. Nothing was written.', $e->getMessage());
    }
    finally {
      fclose($handle);
    }
  }

  /**
   * The whole copy, every table and every file, holds nothing that ties
   * anything to the conversation.
   *
   * The check does not list tables: any row in any table that names a
   * private-message entity type, any row in a table of a private-message
   * field, and any marker word anywhere in the copy fails it.
   */
  public function testWholeCopyHoldsNothingOfTheConversation(): void {
    $subject = 'Marrowlark-Subject-4410';
    $body = 'Thistledown-Body-5521';
    $file_word = 'Wrenwick-File-6632';
    $kept_word = 'Kestrelmoor-Kept-7743';
    $file_system = $this->container->get('file_system');
    $folder = 'private://inline-images';
    $file_system->prepareDirectory($folder, FileSystemInterface::CREATE_DIRECTORY);
    $files = [];
    foreach ([$file_word, $kept_word] as $word) {
      $uri = "$folder/$word.txt";
      file_put_contents($uri, "Contents $word\n");
      $file = File::create(['uri' => $uri, 'filename' => "$word.txt", 'uid' => $this->writer->id()]);
      $file->setPermanent();
      $file->save();
      $files[$word] = $file;
    }
    // The second file is used on the site as well as in the message.
    $this->container->get('file.usage')->add($files[$kept_word], 'localnodes_test', 'user', $this->outsider->id());
    // Text the assistant extracted from each file, stored as FileTextStore
    // stores it. The message-only file's text goes with the file; the shared
    // file's text stays.
    $text_word = 'Plumhollow-Text-8854';
    $kept_text_word = 'Fernbrook-Text-9965';
    $file_text = $this->container->get('keyvalue')->get(ConversationRows::FILE_TEXT_COLLECTION);
    $file_text->set((string) $files[$file_word]->id(), ['sha256' => str_repeat('a', 64), 'text' => "Extracted $text_word", 'extracted_at' => time()]);
    $file_text->set((string) $files[$kept_word]->id(), ['sha256' => str_repeat('b', 64), 'text' => "Extracted $kept_text_word", 'extracted_at' => time()]);
    $images = '';
    foreach ($files as $word => $file) {
      $images .= '<img data-entity-type="file" data-entity-uuid="' . $file->uuid() . '" src="/system/files/inline-images/' . $word . '.txt" alt="' . $word . '">';
    }
    [$thread, $message] = $this->send($this->writer, $this->reader, "<p>$body</p>$images", $subject);
    $this->runActivityQueues();
    $this->sentMails();
    // A base-module notice, a digest entry, and a digest job that names the
    // conversation's activity in a field besides "activities".
    Message::create(['template' => 'private_message_notification', 'uid' => $this->writer->id(), 'field_message_pm_thread' => $thread->id(), 'field_message_private_message' => $message->id()])->save();
    [$mids, $aids] = $this->conversationIds();
    $this->assertNotEmpty($aids);
    [, $other_aid] = $this->otherNotice();
    $database = $this->container->get('database');
    $database->insert('user_activity_digest')->fields(['uid' => $this->reader->id(), 'activity' => $aids[0], 'frequency' => 'daily', 'timestamp' => time()])->execute();
    $this->container->get('queue')->get('activity_digest_worker')->createItem(['uid' => $this->reader->id(), 'frequency' => 'daily', 'activities' => [(string) $other_aid], 'entity_id' => (string) $aids[0]]);
    // The reader opens the conversation, which records when they read it.
    $this->drupalLogin($this->reader);
    $this->drupalGet('/private-messages/' . $thread->id());
    $this->assertSession()->statusCodeEquals(200);

    $before = $this->databaseText([]);
    foreach ([$subject, $body, $file_word, $text_word, $kept_text_word] as $word) {
      $this->assertStringContainsString($word, $before, "$word is on the site to begin with.");
    }
    $usage = $database->select('file_usage', 'u')->fields('u')->condition('u.type', 'private_message')->execute()->fetchAll();
    $this->assertCount(2, $usage, 'Both files are recorded as used in the message.');
    $this->assertNotSame([], $this->privateTypeRows($this->databaseRows($before)), 'The scan finds the conversation in the database to begin with.');

    $export = $this->archiveText(FALSE);
    foreach ([$subject, $body, $file_word, $text_word] as $word) {
      $this->assertStringNotContainsString($word, $export, "$word is nowhere in the copy: no row, file name or file contents.");
    }
    $this->assertStringContainsString("Contents $kept_word", $export, 'A file also used elsewhere stays in the copy.');
    $rows = $this->databaseRows($export);
    // The rows the export writes itself are hex, so look at them decoded too.
    $decoded = json_encode($rows, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    foreach ([$subject, $body, $file_word, $text_word] as $word) {
      $this->assertStringNotContainsString($word, $decoded, "$word is in no row of the copy.");
    }
    $this->assertStringContainsString($kept_text_word, $decoded, 'The shared file keeps its extracted text.');
    $this->assertSame([], $this->privateTypeRows($rows), 'No row in any table ties anything to a private message or a conversation.');
    $this->assertNotEmpty($this->databaseRows($before)['private_message_thread__members'] ?? [], 'The conversation has a participant list on the site.');
    $this->assertSame([], $rows['private_message_thread__members'] ?? [], 'The copy holds no participant list.');
    $this->assertFalse($this->rowsNameConversation($rows, $mids, $aids), 'No row names the conversation\'s notices or activities by id.');
    $kept_usage = array_values(array_filter($rows['file_usage'] ?? [], fn (array $row): bool => (int) $row['fid'] === (int) $files[$kept_word]->id()));
    $this->assertCount(1, $kept_usage, 'The shared file keeps its other usage row only.');
    $this->assertSame('user', $kept_usage[0]['type']);
    $this->assertNotContains((int) $files[$file_word]->id(), array_map('intval', array_column($rows['file_managed'] ?? [], 'fid')), 'The message-only file has no file record in the copy.');
    $this->assertContains((int) $files[$kept_word]->id(), array_map('intval', array_column($rows['file_managed'] ?? [], 'fid')));

    $backup = $this->archiveText(TRUE);
    foreach ([$subject, $body, $file_word, $text_word] as $word) {
      $this->assertStringContainsString($word, $backup, "The backup keeps $word.");
    }
  }

  /**
   * Deleting a conversation deletes the files used only in it: their bytes,
   * their records and the text extracted from them. A file also used
   * elsewhere stays, with its extracted text.
   */
  public function testDeletedConversationLeavesNoAttachment(): void {
    $word = 'Gorsewick-Deleted-3318';
    $kept_word = 'Hollyfen-Shared-4429';
    $file_system = $this->container->get('file_system');
    $folder = 'private://inline-images';
    $file_system->prepareDirectory($folder, FileSystemInterface::CREATE_DIRECTORY);
    $files = [];
    $images = '';
    foreach ([$word, $kept_word] as $name) {
      $uri = "$folder/$name.txt";
      file_put_contents($uri, "Contents $name\n");
      $file = File::create(['uri' => $uri, 'filename' => "$name.txt", 'uid' => $this->writer->id()]);
      $file->setPermanent();
      $file->save();
      $files[$name] = $file;
      $images .= '<img data-entity-type="file" data-entity-uuid="' . $file->uuid() . '" src="/system/files/inline-images/' . $name . '.txt" alt="attachment">';
    }
    $this->container->get('file.usage')->add($files[$kept_word], 'localnodes_test', 'user', $this->outsider->id());
    // Text the assistant extracted from each file, stored as FileTextStore
    // stores it.
    $text_word = 'Brindlemoss-Text-5530';
    $kept_text_word = 'Cowlingford-Text-6641';
    $file_text = $this->container->get('keyvalue')->get(ConversationRows::FILE_TEXT_COLLECTION);
    $file_text->set((string) $files[$word]->id(), ['sha256' => str_repeat('c', 64), 'text' => "Extracted $text_word", 'extracted_at' => time()]);
    $file_text->set((string) $files[$kept_word]->id(), ['sha256' => str_repeat('d', 64), 'text' => "Extracted $kept_text_word", 'extracted_at' => time()]);
    [$thread] = $this->send($this->writer, $this->reader, "<p>See this.</p>$images", 'Plans');
    $this->runActivityQueues();
    $this->sentMails();
    $database = $this->container->get('database');
    $usage = fn (File $file): int => (int) $database->select('file_usage', 'u')->condition('u.fid', $file->id())->condition('u.type', 'private_message')->countQuery()->execute()->fetchField();
    $this->assertSame(1, $usage($files[$word]), 'The file is recorded as used in the message.');
    $this->assertSame(1, $usage($files[$kept_word]));

    $thread->delete();
    $file_storage = $this->container->get('entity_type.manager')->getStorage('file');
    $file_storage->resetCache();
    $this->assertNull($file_storage->load($files[$word]->id()), 'The message-only file record is gone.');
    $this->assertFileDoesNotExist("$folder/$word.txt", 'The message-only file is gone from the disk.');
    $this->assertNotNull($file_storage->load($files[$kept_word]->id()), 'The shared file stays.');
    $this->assertFileExists("$folder/$kept_word.txt");
    $this->assertSame(0, $usage($files[$kept_word]), 'The shared file keeps no usage record of the message.');
    $file_text = $this->container->get('keyvalue')->get(ConversationRows::FILE_TEXT_COLLECTION);
    $this->assertNull($file_text->get((string) $files[$word]->id()), 'The message-only file\'s extracted text is gone.');
    $this->assertNotNull($file_text->get((string) $files[$kept_word]->id()), 'The shared file keeps its extracted text.');

    $export = $this->archiveText(FALSE);
    $this->assertStringNotContainsString($word, $export, 'The deleted conversation\'s file is nowhere in the copy: no row, file name or file contents.');
    $this->assertStringContainsString("Contents $kept_word", $export, 'The shared file is in the copy.');
    $decoded = json_encode($this->databaseRows($export), JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    $this->assertStringNotContainsString($text_word, $export . $decoded, 'The deleted file\'s extracted text is nowhere in the copy.');
    $this->assertStringContainsString($kept_text_word, $export . $decoded, 'The shared file\'s extracted text is in the copy.');
  }

  /**
   * Rows that name a private-message entity type in any column, and rows of
   * a private-message field's table, as "table: row".
   *
   * Config, the stored module and entity definitions, the router and the
   * admin menu name the module as part of the site's set-up, so there only
   * a numbered reference (a message or conversation by id) counts.
   *
   * @param array<string, array<int, array<string, mixed>>> $rows
   *
   * @return string[]
   */
  private function privateTypeRows(array $rows): array {
    $found = [];
    $set_up = ['config', 'key_value', 'router', 'menu_tree'];
    foreach ($rows as $table => $table_rows) {
      $definitions = in_array($table, $set_up, TRUE) || str_starts_with($table, 'cache');
      foreach ($table_rows as $row) {
        $hit = str_contains($table, 'private_message') || str_contains($table, 'pm_thread');
        foreach ($row as $value) {
          if (!is_string($value)) {
            continue;
          }
          if (preg_match('#private_message(_thread)?[/:]\d#', $value)) {
            $hit = TRUE;
          }
          elseif (!$definitions && (in_array($value, ['private_message', 'private_message_thread'], TRUE) || preg_match('/["\']private_message(_thread)?["\']|entity:private_message/', $value))) {
            $hit = TRUE;
          }
        }
        if ($hit) {
          $found[] = $table . ': ' . json_encode($row, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
        }
      }
    }
    return $found;
  }

  /**
   * The site exporter, over this site's database, settings and modules.
   */
  private function exporter(): SiteExporter {
    return new SiteExporter(
      $this->container->get('database'),
      $this->container->get('config.factory'),
      $this->container->get('file_system'),
      $this->container->get('module_handler'),
      $this->container->get('extension.list.module'),
    );
  }

  /**
   * The notice records and activities that refer to a conversation.
   *
   * @return array{0: int[], 1: int[]}
   *   Message ids and activity ids.
   */
  private function conversationIds(): array {
    $database = $this->container->get('database');
    $mids = array_map('intval', $database->select('message__field_message_related_object', 'r')->fields('r', ['entity_id'])
      ->condition('r.field_message_related_object_target_type', ['private_message', 'private_message_thread'], 'IN')->execute()->fetchCol());
    $aids = array_map('intval', $database->select('activity__field_activity_entity', 'e')->fields('e', ['entity_id'])
      ->condition('e.field_activity_entity_target_type', ['private_message', 'private_message_thread'], 'IN')->execute()->fetchCol());
    sort($mids);
    sort($aids);
    return [$mids, $aids];
  }

  /**
   * A notice record and an activity about something else (a profile).
   *
   * @return array{0: int, 1: int}
   *   The message id and the activity id.
   */
  private function otherNotice(): array {
    $message = \Drupal\message\Entity\Message::create([
      'template' => 'create_post_profile',
      'uid' => $this->writer->id(),
      'field_message_related_object' => ['target_type' => 'user', 'target_id' => $this->outsider->id()],
    ]);
    $message->save();
    $activity = \Drupal\activity_creator\Entity\Activity::create([
      'user_id' => $this->writer->id(),
      'field_activity_entity' => ['target_type' => 'user', 'target_id' => $this->outsider->id()],
      'field_activity_message' => $message->id(),
      'field_activity_destinations' => [['value' => 'stream_profile']],
    ]);
    $activity->save();
    return [(int) $message->id(), (int) $activity->id()];
  }

  /**
   * The ids of an entity type the current user may list.
   *
   * @return int[]
   */
  private function visibleIds(string $type): array {
    return array_map('intval', array_values($this->container->get('entity_type.manager')->getStorage($type)->getQuery()->accessCheck(TRUE)->execute()));
  }

  /**
   * Whether any row names one of the conversation's notice records or
   * activities, by id or in a queued job.
   *
   * @param array<string, array<int, array<string, mixed>>> $rows
   */
  private function rowsNameConversation(array $rows, array $mids, array $aids): bool {
    foreach ($rows as $table => $table_rows) {
      foreach ($table_rows as $row) {
        $id = NULL;
        $ids = [];
        if (in_array($table, ['message', 'message_field_data'], TRUE)) {
          [$id, $ids] = [$row['mid'], $mids];
        }
        elseif (str_starts_with($table, 'message__') || str_starts_with($table, 'activity__')) {
          [$id, $ids] = [$row['entity_id'], str_starts_with($table, 'message') ? $mids : $aids];
        }
        elseif (in_array($table, ['activity', 'activity_field_data'], TRUE)) {
          [$id, $ids] = [$row['id'], $aids];
        }
        elseif ($table === 'user_activity_digest') {
          [$id, $ids] = [$row['activity'], $aids];
        }
        elseif ($table === 'activity_notification_status') {
          [$id, $ids] = [$row['aid'], $aids];
        }
        elseif ($table === 'users_data' && $row['module'] === 'private_message') {
          return TRUE;
        }
        elseif ($table === 'advancedqueue' && str_starts_with((string) $row['type'], 'activity')) {
          [$id, $ids] = [json_decode((string) $row['payload'], TRUE)['entity_id'] ?? NULL, $aids];
        }
        elseif ($table === 'queue' && str_starts_with((string) $row['name'], 'activity')) {
          $data = unserialize((string) $row['data'], ['allowed_classes' => FALSE]);
          if (isset($data['mid']) && in_array((int) $data['mid'], $mids, TRUE)) {
            return TRUE;
          }
          foreach ((array) ($data['related_object'] ?? []) as $related) {
            if (in_array($related['target_type'] ?? NULL, ['private_message', 'private_message_thread'], TRUE)) {
              return TRUE;
            }
          }
          if (array_intersect(array_map('intval', (array) ($data['activities'] ?? [])), $aids)) {
            return TRUE;
          }
          if ($row['name'] !== 'activity_logger_message' && isset($data['entity_id'])) {
            [$id, $ids] = [$data['entity_id'], $aids];
          }
        }
        if ($id !== NULL && in_array((int) $id, $ids, TRUE)) {
          return TRUE;
        }
      }
    }
    return FALSE;
  }

  /**
   * The table rows in a dump: the stand-in dumper's lines and the rows the
   * exporter writes itself (hex values), by unprefixed table name.
   *
   * @return array<string, array<int, array<string, mixed>>>
   */
  private function databaseRows(string $text): array {
    $prefix = $this->container->get('database')->getPrefix();
    $rows = [];
    foreach (explode("\n", $text) as $line) {
      if (preg_match('/^INSERT INTO `([^`]+)` (\{.*\})$/', $line, $m)) {
        $rows[$m[1]][] = json_decode($m[2], TRUE);
      }
      elseif (preg_match('/^INSERT INTO `([^`]+)` \((.*?)\) VALUES \((.*)\);$/', $line, $m)) {
        $table = str_starts_with($m[1], $prefix) ? substr($m[1], strlen($prefix)) : $m[1];
        $columns = array_map(fn (string $c): string => trim($c, ' `'), explode(',', $m[2]));
        preg_match_all("/NULL|''|CONVERT\\(0x([0-9a-f]+) USING utf8mb4\\)|0x([0-9a-f]+)/", $m[3], $values, PREG_SET_ORDER);
        $decoded = array_map(fn (array $v) => $v[0] === 'NULL' ? NULL : ($v[0] === "''" ? '' : hex2bin(($v[1] ?? '') !== '' ? $v[1] : $v[2])), $values);
        $this->assertCount(count($columns), $decoded, "Every value of a row in $table was read.");
        $rows[$table][] = array_combine($columns, $decoded);
      }
    }
    return $rows;
  }

  /**
   * Sends a message the way the message form does.
   *
   * @return array{0: \Drupal\private_message\Entity\PrivateMessageThreadInterface, 1: \Drupal\private_message\Entity\PrivateMessageInterface}
   */
  private function send(UserInterface $from, UserInterface $to, string $text, ?string $subject = NULL): array {
    $this->container->get('account_switcher')->switchTo($from);
    try {
      $message = PrivateMessage::create(['owner' => $from->id(), 'message' => ['value' => $text, 'format' => 'basic_html']]);
      $message->save();
      $thread = $this->container->get('private_message.service')->getThreadForMembers([$from, $to]);
      $this->assertInstanceOf(PrivateMessageThreadInterface::class, $thread);
      if ($subject !== NULL && $thread->hasField('subject')) {
        $thread->set('subject', $subject);
      }
      $this->container->get('private_message.thread_manager')->saveThread($message, $thread->getMembers(), $thread);
    }
    finally {
      $this->container->get('account_switcher')->switchBack();
    }
    return [$thread, $message];
  }

  /**
   * Works through Open Social's activity queues, which send the notices.
   *
   * The activity steps use core queues; the notice mail itself is a job in
   * the Advanced Queue "default" queue on this profile.
   */
  private function runActivityQueues(): void {
    $workers = $this->container->get('plugin.manager.queue_worker');
    $factory = $this->container->get('queue');
    $jobs = Queue::load('default');
    for ($round = 0; $round < 10; $round++) {
      $done = 0;
      foreach (array_keys($workers->getDefinitions()) as $name) {
        if (!str_starts_with($name, 'activity')) {
          continue;
        }
        $queue = $factory->get($name);
        $worker = $workers->createInstance($name);
        while ($item = $queue->claimItem()) {
          $worker->processItem($item->data);
          $queue->deleteItem($item);
          $done++;
        }
      }
      if ($jobs !== NULL) {
        $done += $this->container->get('advancedqueue.processor')->processQueue($jobs);
      }
      if ($done === 0) {
        return;
      }
    }
    $this->fail('The activity queues did not empty.');
  }

  /**
   * Makes an archive the way the export or the backup does; returns its text.
   */
  private function archiveText(bool $backup): string {
    $exporter = $this->exporter();
    $base = sys_get_temp_dir() . '/pm-export-' . bin2hex(random_bytes(4));
    mkdir($base, 0700);
    try {
      $result = $exporter->export($base, function (string $file, array $structure_only): void {
        file_put_contents($file, $this->databaseText($structure_only));
      }, NULL, NULL, NULL, $backup);
      $out = $base . '/unpacked';
      mkdir($out);
      (new Process(['tar', '-xf', $result['path'], '-C', $out]))->mustRun();
      $text = '';
      $iterator = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($out, \FilesystemIterator::SKIP_DOTS));
      foreach ($iterator as $file) {
        $path = (string) $file;
        if (str_ends_with($path, '.tar.gz')) {
          // The file names, then the contents.
          $text .= (new Process(['tar', '-tzf', $path]))->mustRun()->getOutput();
          $text .= (new Process(['tar', '-xzOf', $path]))->mustRun()->getOutput();
        }
        elseif (str_ends_with($path, '.gz')) {
          $text .= (string) gzdecode((string) file_get_contents($path));
        }
        else {
          $text .= (string) file_get_contents($path);
        }
      }
      return $text;
    }
    finally {
      (new Process(['rm', '-rf', $base]))->run();
    }
  }

  /**
   * Every row of this test site's tables, except the structure-only ones.
   *
   * Stands in for the dump tool: it honours the same structure-only list,
   * which is what decides whether a table's rows travel.
   *
   * @param string[] $structure_only
   *   Real table names, with the prefix.
   */
  private function databaseText(array $structure_only): string {
    $database = $this->container->get('database');
    $prefix = $database->getPrefix();
    $text = '';
    foreach ($database->schema()->findTables('%') as $table) {
      if (in_array($prefix . $table, $structure_only, TRUE)) {
        continue;
      }
      foreach ($database->select($table, 't')->fields('t')->execute()->fetchAll(\PDO::FETCH_ASSOC) as $row) {
        $text .= "INSERT INTO `$table` " . json_encode(array_map(fn ($v) => is_string($v) && !mb_check_encoding($v, 'UTF-8') ? base64_encode($v) : $v, $row), JSON_UNESCAPED_UNICODE) . "\n";
      }
    }
    return $text;
  }

  private function countMessages(): int {
    return (int) $this->container->get('entity_type.manager')->getStorage('private_message')
      ->getQuery()->accessCheck(FALSE)->count()->execute();
  }

  /**
   * Signs the account in and checks that the site now knows it as that account.
   */
  private function signIn(AccountInterface $account): void {
    $this->drupalLogin($account);
    $this->drupalGet('/user');
    $this->assertSession()->addressMatches('#^/user/' . $account->id() . '(/|$)#');
  }

  /**
   * The page holds none of the conversation: its words, subject or members.
   */
  private function assertNothingOfTheConversation(): void {
    foreach ([self::CANARY, self::SUBJECT, $this->writer->getDisplayName(), $this->reader->getDisplayName()] as $text) {
      $this->assertSession()->pageTextNotContains($text);
    }
  }

  /**
   * Creates an account with the given roles.
   */
  private function createAccount(string $name, array $roles): UserInterface {
    $account = $this->createUser([], $name, FALSE, ['roles' => $roles]);
    $this->assertInstanceOf(UserInterface::class, $account);
    return $account;
  }

}
