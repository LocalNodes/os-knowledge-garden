<?php

declare(strict_types=1);

namespace Drupal\Tests\localnodes_platform\Kernel;

use Drupal\Core\Form\FormState;
use Drupal\Core\Logger\RfcLoggerTrait;
use Drupal\Core\Session\AccountInterface;
use Drupal\localnodes_platform\Newsletter\NewsletterMailer;
use Drupal\localnodes_platform\Plugin\Action\NewsletterSendEmail;
use Drupal\social_email_broadcast\SocialEmailBroadcast;
use Drupal\user\Entity\User;
use Drupal\user\UserInterface;
use Psr\Log\LoggerInterface;

/**
 * Who gets the organizers' newsletter, and only with an https way out (22.2-27).
 *
 * - "Newsletters from the site organizers" is a new email setting, Always by
 *   default; a member who set only group managers' mail to Never still gets
 *   the newsletter (newsletter D8).
 * - A member who set newsletters to Never, a blocked account, an account
 *   without an address and a made-up @ethereum.local address never get it:
 *   Open Social's VBO decorator drops them when the queue is built (through
 *   setContext's callback), and send() checks again on a fresh load (D9).
 *   A reserved demo address is left out when the queue is built too, so the
 *   organizer's left-out count includes it; ReservedRecipientFilter still
 *   drops one at send time.
 * - The send's items go to localnodes_newsletter, never user_email_queue.
 * - A plain social_email_broadcast mail (a group or event send) carries no
 *   List-Unsubscribe header (D7).
 * - The stop link is built on the site address in localnodes_site_url, never
 *   on the request, and only when it is https; otherwise nothing is sent
 *   (D13, P4). Without the mail or broadcast service nothing is sent (P9).
 *
 * @group localnodes_platform
 */
final class NewsletterRecipientsTest extends LocalNodesEmailKernelTestBase {

  /**
   * {@inheritdoc}
   */
  protected static $modules = [
    'system', 'user', 'filter', 'field', 'symfony_mailer', 'symfony_mailer_test',
    'social_swiftmail', 'views', 'views_bulk_operations', 'social_email_broadcast',
    'localnodes_platform',
  ];

  /**
   * The site address the links are built on.
   */
  private const SITE_URL = 'https://community.example.org';

  /**
   * The errors logged on the localnodes_platform channel.
   *
   * @var string[]
   */
  private array $errors = [];

  /**
   * {@inheritdoc}
   */
  protected function setUp(): void {
    parent::setUp();
    $this->installSchema('social_email_broadcast', ['user_email_send']);
    $this->setSetting('localnodes_site_url', self::SITE_URL);
    $errors = &$this->errors;
    $this->container->get('logger.factory')->addLogger(new class($errors) implements LoggerInterface {
      use RfcLoggerTrait;

      public function __construct(private array &$errors) {}

      public function log($level, string|\Stringable $message, array $context = []): void {
        if ((int) $level <= 3 && ($context['channel'] ?? '') === 'localnodes_platform') {
          $this->errors[] = strtr((string) $message, array_map('strval', array_filter($context, 'is_scalar')));
        }
      }

    });
  }

  /**
   * The setting is on the member's email settings, Always by default.
   */
  public function testTheSettingIsAddedAndOnByDefault(): void {
    $items = [];
    $this->container->get('module_handler')->alter('social_email_broadcast_notifications', $items);
    $found = array_values(array_filter($items['community_updates']['bulk_mailing'] ?? [], fn ($item) => $item['name'] === 'localnodes_newsletter'));
    $this->assertCount(1, $found);
    $this->assertSame('Newsletters from the site organizers', (string) $found[0]['label']);
    $this->assertArrayNotHasKey('entity_type', $found[0], 'No group or event send reads it.');
    $this->assertSame('immediately', $this->broadcast()->getBulkEmailUserSetting($this->member('default'), 'localnodes_newsletter'));
  }

  /**
   * mayReceive(): who may get the newsletter.
   */
  public function testMayReceive(): void {
    $mailer = $this->mailer();
    $this->assertTrue($mailer->mayReceive($this->member('default')), 'An active member with the default setting.');
    $group_quiet = $this->member('group-quiet');
    $this->broadcast()->setBulkEmailUserSettings($group_quiet, ['flexible_group_bulk_mailing' => 'none']);
    $this->assertTrue($mailer->mayReceive($group_quiet), 'A member who turned off only group mail.');

    $no_news = $this->member('no-news');
    $this->broadcast()->setBulkEmailUserSettings($no_news, ['localnodes_newsletter' => 'none']);
    $this->assertFalse($mailer->mayReceive($no_news), 'Newsletters set to Never.');
    $this->assertFalse($mailer->mayReceive($this->member('blocked', ['status' => 0])), 'A blocked account.');
    $this->assertFalse($mailer->mayReceive($this->member('no-address', ['mail' => ''])), 'No address.');
    $this->assertFalse($mailer->mayReceive($this->member('wallet', ['mail' => '0xabc123@ethereum.local'])), 'A made-up @ethereum.local address.');
    // Reserved demo addresses never enter the queue, so the organizer's
    // left-out count includes them (review M1); send() drops them too.
    $this->assertFalse($mailer->mayReceive($this->member('demo', ['mail' => 'demo-member@localnodes.example'])), 'A reserved demo address (.example).');
    $this->assertFalse($mailer->mayReceive($this->member('demo-com', ['mail' => 'Demo.Member@Example.COM'])), 'A reserved demo address (example.com, any case).');
    $this->assertFalse($mailer->mayReceive($this->member('demo-test', ['mail' => 'demo@site.test'])), 'A reserved demo address (.test).');
    $this->assertTrue($mailer->mayReceive($this->member('lookalike', ['mail' => 'reader@example.community'])), 'A real domain that only starts like a reserved one.');
    $this->assertFalse($mailer->mayReceive(User::getAnonymousUser()), 'The anonymous account.');
  }

  /**
   * A batch page with no one left on it queues nothing and blocks nothing.
   *
   * VBO calls the action without its batch context on a page with no rows,
   * which a send that skips anyone reaches. Open Social's guard rail would
   * then block the send and delete its queued email (NewsletterSendTest).
   */
  public function testAnEmptyBatchPageQueuesNothingAndBlocksNothing(): void {
    $action = NewsletterSendEmail::create($this->container, ['queue_storage_id' => 99, 'expected_recipient_count' => 2], 'social_user_send_email', [
      'id' => 'social_user_send_email',
      'label' => 'Send email',
      'type' => 'user',
      'provider' => 'social_user',
    ]);
    $this->assertSame([], $action->executeMultiple([]));
    $this->assertSame([], $this->container->get('messenger')->messagesByType('error'), 'No send was blocked.');
    $this->assertSame(0, (int) $this->container->get('queue')->get(NewsletterMailer::QUEUE)->numberOfItems());
  }

  /**
   * The send never runs without Open Social's recipient check.
   *
   * Open Social's "Skip recipient validation" turns off the check that the
   * send reaches as many members as the organizer saw. The newsletter form
   * has no such toggle, and a skip_guard_rail value the action is handed
   * anyway is set back before the send runs.
   */
  public function testTheRecipientCheckCannotBeSkipped(): void {
    $form = $this->sendForm();
    $this->assertArrayNotHasKey('skip_guard_rail', $form, 'No Skip recipient validation toggle.');

    $action = NewsletterSendEmail::create($this->container, ['queue_storage_id' => 99, 'expected_recipient_count' => 2, 'skip_guard_rail' => TRUE], 'social_user_send_email', [
      'id' => 'social_user_send_email',
      'label' => 'Send email',
      'type' => 'user',
      'provider' => 'social_user',
    ]);
    $action->executeMultiple([]);
    $this->assertFalse($action->getConfiguration()['skip_guard_rail'], 'A skip_guard_rail handed to the action is set back.');
  }

  /**
   * setContext() names the callback and seeds the skipped count.
   */
  public function testSetContextNamesTheCallback(): void {
    $this->setSetting('social_mail_batch_size', 7);
    $context = [];
    $this->action()->setContext($context);
    $this->assertSame('isSubscribedForNewsletter', $context['validate_email_subscriptions_callback']);
    $this->assertSame([
      'count' => 0,
      'message' => [
        'singular' => '1 member was left out: they turned newsletters off, their account is blocked, or their address cannot receive mail.',
        'plural' => '@count members were left out: they turned newsletters off, their account is blocked, or their address cannot receive mail.',
      ],
    ], $context['results']['removed_selections']);
    $this->assertSame(7, $context['batch_size'], "The parent's batch size stays.");

    // A count already running is not reset.
    $context['results']['removed_selections']['count'] = 3;
    $this->action()->setContext($context);
    $this->assertSame(3, $context['results']['removed_selections']['count']);
  }

  /**
   * The decorator's callback: the same rule as mayReceive().
   */
  public function testIsSubscribedForNewsletter(): void {
    $action = $this->action();
    $this->assertTrue($action->isSubscribedForNewsletter($this->member('default')));
    $no_news = $this->member('no-news');
    $this->broadcast()->setBulkEmailUserSettings($no_news, ['localnodes_newsletter' => 'none']);
    $this->assertFalse($action->isSubscribedForNewsletter($no_news));
    $this->assertFalse($action->isSubscribedForNewsletter($this->member('blocked', ['status' => 0])));
    $this->assertFalse($action->isSubscribedForNewsletter($this->member('demo', ['mail' => 'demo-member@localnodes.example'])), 'A reserved demo address.');
    $this->assertFalse($action->isSubscribedForNewsletter(new \stdClass()), 'Not a user.');
  }

  /**
   * The items go to localnodes_newsletter, with the footer, never user_email_queue.
   */
  public function testQueueItemGoesToTheNewsletterQueue(): void {
    $member = $this->member('default');
    $this->action()->createQueueItem('user_email_queue', ['mail' => 7, 'users' => [(int) $member->id()]]);
    $queue = $this->container->get('queue');
    $this->assertSame(0, (int) $queue->get('user_email_queue')->numberOfItems());
    $newsletter = $queue->get('localnodes_newsletter');
    $this->assertSame(1, (int) $newsletter->numberOfItems());
    $item = $newsletter->claimItem();
    $this->assertSame(['mail' => 7, 'users' => [(int) $member->id()], 'bulk_mail_footer' => TRUE], $item->data);
  }

  /**
   * send() checks again on a fresh load; reserved addresses get nothing.
   */
  public function testSendChecksAgainAtSendTime(): void {
    $mailer = $this->mailer();

    // Blocked after the queue was built: the queued copy still says active.
    $blocked_later = $this->member('blocked-later');
    $this->container->get('database')->update('users_field_data')->fields(['status' => 0])->condition('uid', $blocked_later->id())->execute();
    $this->assertTrue($blocked_later->isActive(), 'The stale copy still says active.');
    $this->assertFalse($mailer->send($blocked_later, 'News', '<p>Hello</p>', NULL));
    $this->assertSame([], $this->mails(), 'No mail to an account blocked after queueing.');

    $opted_out_later = $this->member('opted-out-later');
    $this->broadcast()->setBulkEmailUserSettings($opted_out_later, ['localnodes_newsletter' => 'none']);
    $this->assertFalse($mailer->send($opted_out_later, 'News', '<p>Hello</p>', NULL));
    $this->assertSame([], $this->mails(), 'No mail to a member who opted out after queueing.');

    $demo = $this->member('demo', ['mail' => 'demo-member@localnodes.example']);
    $mailer->send($demo, 'News', '<p>Hello</p>', NULL);
    $this->assertSame([], $this->mails(), 'No mail to a reserved demo address.');

    $active = $this->member('active');
    $this->assertTrue($mailer->send($active, 'News', '<p>Hello</p>', NULL));
    $mails = $this->mails();
    $this->assertCount(1, $mails);
    $this->assertSame([(string) $active->getEmail()], array_map(fn ($address) => $address->getEmail(), $mails[0]->getTo()));
  }

  /**
   * Only someone who may see the people list may send to it.
   */
  public function testAccessNeedsViewUsers(): void {
    $target = $this->member('target');
    // social_user, which defines "view users", is not installed here, so the
    // two people are accounts that answer hasPermission() as a site would.
    $lister = $this->createMock(AccountInterface::class);
    $lister->method('hasPermission')->willReturnCallback(fn ($permission) => $permission === 'view users');
    $plain = $this->createMock(AccountInterface::class);
    $plain->method('hasPermission')->willReturn(FALSE);
    $this->assertTrue($this->action()->access($target, $lister));
    $this->assertTrue($this->action()->access($target, $lister, TRUE)->isAllowed());
    $this->assertFalse($this->action()->access($target, $plain));
    $this->assertFalse($this->action()->access($target, $plain, TRUE)->isAllowed());
  }

  /**
   * Our class wins whichever class the definition holds.
   */
  public function testActionInfoAlterSetsOurClass(): void {
    foreach (['Drupal\social_user\Plugin\Action\SocialSendEmail', 'Drupal\social_advanced_queue\Plugin\Action\SocialSendEmailAdvancedQueue'] as $class) {
      $definitions = ['social_user_send_email' => ['id' => 'social_user_send_email', 'class' => $class]];
      localnodes_platform_action_info_alter($definitions);
      $this->assertSame(NewsletterSendEmail::class, $definitions['social_user_send_email']['class'], "Over $class.");
    }
  }

  /**
   * A group or event send, as Open Social's worker sends it, has no header.
   */
  public function testPlainBroadcastMailHasNoUnsubscribeHeader(): void {
    $member = $this->member('group-member');
    $this->container->get('plugin.manager.mail')->mail('social_email_broadcast', 'social_email_broadcast', (string) $member->getEmail(), 'en', [
      'subject' => 'Group news',
      'body' => '<p>From the group managers.</p>',
    ]);
    $mails = $this->mails();
    $this->assertCount(1, $mails);
    $this->assertSame('social_email_broadcast', $mails[0]->getType());
    $this->assertFalse($mails[0]->getHeaders()->has('List-Unsubscribe'));
    $this->assertFalse($mails[0]->getHeaders()->has('List-Unsubscribe-Post'));
  }

  /**
   * Without a service it needs, nothing is sent (P9).
   */
  public function testFailsClosedWithoutAService(): void {
    $member = $this->member('default');
    $without_broadcast = $this->mailerWith(['broadcast' => NULL]);
    $this->assertFalse($without_broadcast->mayReceive($member), 'No broadcast service: no newsletter.');
    $this->assertFalse($without_broadcast->send($member, 'News', '<p>Hello</p>', NULL));
    $this->assertSame([], $this->mails());

    $without_factory = $this->mailerWith(['email_factory' => NULL]);
    $this->assertFalse($without_factory->send($member, 'News', '<p>Hello</p>', NULL));
    $this->assertSame([], $this->mails());
  }

  /**
   * The links use the configured https address, never the request's.
   */
  public function testStopLinksUseTheConfiguredHttpsAddress(): void {
    $member = $this->member('default');
    $this->assertStringStartsWith('http://localhost', \Drupal::request()->getSchemeAndHttpHost(), 'The request context stays http://localhost.');

    $this->assertTrue($this->mailer()->send($member, 'News', '<p>Hello</p>', NULL));
    $mails = $this->mails();
    $this->assertCount(1, $mails);
    $header = $mails[0]->getHeaders()->get('List-Unsubscribe')->getBodyAsString();
    $this->assertMatchesRegularExpression('#^<https://community\.example\.org/newsletters/stop/' . $member->id() . '/[A-Za-z0-9_-]+>$#', $header);
    $html = (string) $mails[0]->getHtmlBody();
    $this->assertSame(1, preg_match('#<a\b[^>]*href="([^"]+)"[^>]*>\s*Stop newsletters\s*</a>#', $html, $stop));
    $this->assertSame('<' . html_entity_decode($stop[1]) . '>', $header, 'The footer link is the header link.');
    $this->assertSame(1, preg_match('#<a\b[^>]*href="([^"]+)"[^>]*>\s*email settings\s*</a>#', $html, $settings));
    $this->assertStringStartsWith(self::SITE_URL . '/', html_entity_decode($settings[1]));

    foreach ([
      'an http address' => 'http://community.example.org',
      'no address' => NULL,
      'an address with a user' => 'https://user@community.example.org',
      'an address with a query' => 'https://community.example.org/?x=1',
    ] as $label => $value) {
      $this->setSetting('localnodes_site_url', $value);
      $this->errors = [];
      $this->assertFalse($this->mailer()->send($member, 'News', '<p>Hello</p>', NULL), "$label: not sent.");
      $this->assertSame([], $this->mails(), "$label: no mail.");
      $this->assertCount(1, $this->errors, "$label: one error.");
      $this->assertStringContainsString('localnodes_site_url', $this->errors[0], "$label: the error names the setting.");
    }

    // The test-only override lets an http address through.
    $this->setSetting('localnodes_site_url', 'http://community.example.org');
    $this->setSetting('localnodes_newsletter_allow_http', TRUE);
    $this->assertTrue($this->mailer()->send($member, 'News', '<p>Hello</p>', NULL));
    $mails = $this->mails();
    $this->assertCount(1, $mails);
    $this->assertStringStartsWith('<http://community.example.org/newsletters/stop/', $mails[0]->getHeaders()->get('List-Unsubscribe')->getBodyAsString());
  }

  /**
   * Only the recipient's name is filled in; any other token stays as typed.
   *
   * The send runs as whoever runs cron. The recipient-name token is the one
   * the send form offers, and it is filled in from the recipient; every
   * other token reaches the member exactly as the organizer typed it.
   *
   * @dataProvider providerOtherTokensStayAsTyped
   */
  public function testOtherTokensStayAsTyped(string $typed, string $must_not_appear): void {
    $this->config('system.site')->set('mail', 'site-sender-detail@localnodes.xyz')->save();
    $cron_runner = $this->member('cron-runner', ['name' => 'cron-runner-detail', 'mail' => 'cron-runner-detail@mail.localnodes.xyz']);
    $this->container->get('current_user')->setAccount($cron_runner);

    $member = $this->member('token-reader');
    $this->assertTrue($this->mailer()->send($member, 'News ' . $typed, '<p>Hello ' . $typed . '</p>', NULL));
    $mails = $this->mails();
    $this->assertCount(1, $mails);
    $subject = (string) $mails[0]->getSubject();
    $html = html_entity_decode((string) $mails[0]->getHtmlBody(), ENT_QUOTES);
    $text = (string) $mails[0]->getTextBody();

    $this->assertStringContainsString($typed, $subject, 'The subject keeps the token as typed.');
    $this->assertStringContainsString($typed, $html, 'The body keeps the token as typed.');
    foreach (['subject' => $subject, 'html body' => $html, 'text body' => $text] as $part => $value) {
      $this->assertStringNotContainsString($must_not_appear, $value, "The $part is not filled in from that token.");
    }
  }

  /**
   * Tokens other than the recipient's name, and what each would fill in.
   */
  public static function providerOtherTokensStayAsTyped(): array {
    return [
      'the cron account\'s address' => ['[current-user:mail]', 'cron-runner-detail@'],
      'a one-time sign-in link' => ['[current-user:one-time-login-url]', '/user/reset/'],
      'a site-level token' => ['[site:mail]', 'site-sender-detail@'],
    ];
  }

  /**
   * The recipient's own name fills the one offered token.
   */
  public function testTheRecipientNameIsFilledIn(): void {
    $member = $this->member('named', ['name' => 'Ada <Garden> & Co']);
    $this->assertTrue($this->mailer()->send($member, 'For [social_user:recipient]', '<p>Dear [social_user:recipient]</p>', NULL));
    $mails = $this->mails();
    $this->assertCount(1, $mails);
    $html = (string) $mails[0]->getHtmlBody();
    $this->assertStringContainsString('Dear Ada &lt;Garden&gt; &amp; Co', $html, 'The body carries the recipient\'s name, escaped.');
    $this->assertStringNotContainsString('<Garden>', $html, 'The name is never markup.');
    $this->assertStringNotContainsString('[social_user:recipient]', $html);
    $this->assertStringNotContainsString('[social_user:recipient]', (string) $mails[0]->getSubject());
  }

  /**
   * The mail greets the member once, in normal case in both parts.
   *
   * The mail wrapper opens with "Hi <name>,". The send form says so, in
   * place of Open Social's hint that invites the name token "for a
   * personalized salutation", which led to a second greeting. The plain-text
   * part, made from the HTML, keeps the name as written: html2text writes a
   * <strong> or <b> in capitals.
   */
  public function testOneGreetingInNormalCase(): void {
    $form = $this->sendForm();
    $this->assertSame('Each email already starts with "Hi" and the member\'s name, so you do not need to add a greeting.', (string) $form['message']['#description']);

    $member = $this->member('robin', ['name' => 'Robin Example']);
    $this->assertTrue($this->mailer()->send($member, 'Spring news', '<p>The repair café opens again on Saturday.</p>', NULL));
    $mails = $this->mails();
    $this->assertCount(1, $mails);
    $text = (string) $mails[0]->getTextBody();
    $this->assertStringContainsString('Hi Robin Example,', $text, 'The text part greets the member by name, in normal case.');
    $this->assertStringNotContainsString('ROBIN EXAMPLE', $text, 'The text part does not shout the name.');
    $html_text = trim((string) preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags((string) $mails[0]->getHtmlBody()), ENT_QUOTES)));
    $this->assertStringContainsString('Hi Robin Example,', $html_text, 'The HTML part greets the member by name.');
    $this->assertSame(1, substr_count($html_text, 'Robin Example'), 'The HTML part names the member once.');
  }

  /**
   * An account, active with a real address unless told otherwise.
   */
  private function member(string $name, array $values = []): UserInterface {
    $account = User::create($values + [
      'name' => 'recipient-' . $name,
      'mail' => 'recipient-' . $name . '@mail.localnodes.xyz',
      'status' => 1,
    ]);
    $account->save();
    return $account;
  }

  /**
   * The newsletter mail service.
   */
  private function mailer(): NewsletterMailer {
    return $this->container->get('localnodes_platform.newsletter_mailer');
  }

  /**
   * A mailer built by hand, with some services replaced.
   */
  private function mailerWith(array $replace): NewsletterMailer {
    $services = [
      'entity_type_manager' => $this->container->get('entity_type.manager'),
      'email_factory' => $this->container->get('email_factory'),
      'broadcast' => $this->broadcast(),
      'renderer' => $this->container->get('renderer'),
      'private_key' => $this->container->get('private_key'),
      'config_factory' => $this->container->get('config.factory'),
      'logger_factory' => $this->container->get('logger.factory'),
    ];
    return new NewsletterMailer(...array_values(array_replace($services, $replace)));
  }

  /**
   * The broadcast settings service.
   */
  private function broadcast(): SocialEmailBroadcast {
    return $this->container->get(SocialEmailBroadcast::class);
  }

  /**
   * The people list's Send email action, as VBO makes it.
   */
  private function action(): NewsletterSendEmail {
    return NewsletterSendEmail::create($this->container, [], 'social_user_send_email', [
      'id' => 'social_user_send_email',
      'label' => 'Send email',
      'type' => 'user',
      'provider' => 'social_user',
    ]);
  }

  /**
   * The send form, as VBO builds it for three selected members.
   */
  private function sendForm(): array {
    $action = $this->action();
    $context = ['selected_count' => 3];
    $action->setContext($context);
    return $action->buildConfigurationForm([], new FormState());
  }

  /**
   * The mail sent since the last call.
   *
   * @return \Drupal\symfony_mailer\EmailInterface[]
   *   The sent mails.
   */
  private function mails(): array {
    return $this->container->get('symfony_mailer.test')->getEmails();
  }

}
