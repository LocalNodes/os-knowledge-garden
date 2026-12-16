<?php

declare(strict_types=1);

namespace Drupal\Tests\localnodes_platform\Functional;

use Drupal\search_api\Entity\Server;
use Drupal\social_email_broadcast\SocialEmailBroadcast;
use Drupal\symfony_mailer_test\MailerTestServiceInterface;
use Drupal\Tests\BrowserTestBase;
use Drupal\user\UserInterface;
use Drupal\views\Entity\View;
use Drupal\views\Views;
use Psr\Http\Message\ResponseInterface;
use Symfony\Component\DomCrawler\Field\InputFormField;

/**
 * An organizer's newsletter from the people list, end to end (22.2-27).
 *
 * A site manager picks members on the people list (/admin/people; the
 * view's admin/people/list path is its default tab), chooses Send email,
 * writes the newsletter and sends it. The send goes through our own queue,
 * localnodes_newsletter (never Open Social's user_email_queue or an Advanced
 * Queue job), and each mail carries the footer line with a Stop newsletters
 * link plus the List-Unsubscribe and List-Unsubscribe-Post headers (RFC 8058).
 * An anonymous one-click POST to that link answers 200 with no redirect and
 * no cookie and turns off the member's newsletters.
 *
 * The community: a reader, a member who turned off only group managers'
 * mail, a member who turned newsletters off on their own settings page, a
 * blocked account and a demo address. The organizer first ticks two rows and
 * reads the singular left-out line, then selects all results across pages
 * and reads the plural line, whose count the test derives from the people
 * list's own rows; each mail names its own member where the organizer wrote
 * [social_user:recipient]. A second newsletter skips the member who stopped,
 * and the browser stop and a multipart one-click POST work too. Every stop
 * changes the member's newsletter setting and no other stored mail setting.
 *
 * Why Functional: the people list's bulk form, VBO's configure form and its
 * batch only run on the full social profile, and the no-cookie check carries
 * weight only on a real web server. The test installs localnodes_platform
 * after the profile, with Open Social's Solr server pointed at a host that
 * doesn't resolve, and symfony_mailer_test, which keeps sent mail in state
 * behind a null transport. No real mail leaves.
 *
 * @group localnodes_platform
 * @group phase22_functional
 */
final class NewsletterSendTest extends BrowserTestBase {

  /**
   * {@inheritdoc}
   */
  protected $profile = 'social';

  /**
   * {@inheritdoc}
   */
  protected $defaultTheme = 'socialblue';

  /**
   * {@inheritdoc}
   */
  protected $strictConfigSchema = FALSE;

  /**
   * The community's name.
   */
  private const SITE_NAME = 'Riverside Neighbors';

  /**
   * The member who gets the newsletter: fictional, on a domain the filter passes.
   */
  private const READER_EMAIL = 'news.reader@mail.localnodes.xyz';

  /**
   * The send form's line (newsletter D2).
   */
  private const SEND_FORM_LINE = 'Everyone on the list gets this, and it can be forwarded. Do not paste anything from a private group.';

  /**
   * The AI assistant box's block, placed on every page (localnodes_platform).
   */
  private const ASSISTANT_BLOCK = '#block-socialblue-aideepchatchatbot';

  /**
   * A class and settings key every rendering of the assistant box carries.
   */
  private const ASSISTANT_MARK = 'ai-deepchat';

  /**
   * The newsletter setting's select on a member's settings page.
   */
  private const NEWSLETTER_FIELD = 'email_notifications[community_updates][localnodes_newsletter]';

  /**
   * {@inheritdoc}
   *
   * One member per VBO page, and the stop links built on this test site's own
   * address. The site is http, so the test-only http override is on; a real
   * site never sets it.
   */
  protected function prepareSettings() {
    parent::prepareSettings();
    $this->writeSettings([
      'settings' => [
        'social_mail_batch_size' => (object) ['value' => 1, 'required' => TRUE],
        'localnodes_site_url' => (object) ['value' => $this->baseUrl, 'required' => TRUE],
        'localnodes_newsletter_allow_http' => (object) ['value' => TRUE, 'required' => TRUE],
      ],
    ]);
  }

  /**
   * {@inheritdoc}
   */
  protected function setUp(): void {
    // The install's final cron run can reach search_api_solr_cron(), whose
    // request to the DDEV Solr prints its response (as in ActivateRouteTest).
    ob_start();
    try {
      parent::setUp();
    }
    finally {
      ob_end_clean();
    }

    // Keep the fixture out of the lane's one Solr core.
    $solr = Server::load('social_solr');
    if ($solr !== NULL) {
      $backend_config = $solr->getBackendConfig();
      $backend_config['connector_config']['host'] = 'solr.invalid';
      $solr->setBackendConfig($backend_config)->save();
    }

    $this->container->get('module_installer')->install(['localnodes_platform', 'symfony_mailer_test']);
    $this->rebuildAll();
    $this->config('system.site')->set('name', self::SITE_NAME)->save();
  }

  /**
   * The organizer sends a newsletter to the whole community; the right members get it, each with a way out.
   */
  public function testOrganizerSendsTheNewsletter(): void {
    // The organizer is on the list too; a reserved address keeps their own
    // copy out of the count of mails below.
    $organizer = $this->account('news_organizer', 'news.organizer@localnodes.example', ['verified', 'sitemanager']);
    $reader = $this->account('news_reader', self::READER_EMAIL, ['verified']);
    $group_quiet = $this->account('group_quiet', 'group.quiet@mail.localnodes.xyz', ['verified']);
    $this->container->get(SocialEmailBroadcast::class)->setBulkEmailUserSettings($group_quiet, ['flexible_group_bulk_mailing' => 'none']);
    // Other mail settings, stored as explicit Never and explicit Always so a
    // stop that changed or deleted one shows up (review H4): Open Social's
    // bulk mail settings and its activity mail settings.
    $this->container->get(SocialEmailBroadcast::class)->setBulkEmailUserSettings($reader, [
      'flexible_group_bulk_mailing' => 'immediately',
      'event_enrollees' => 'none',
    ]);
    $this->container->get(SocialEmailBroadcast::class)->setBulkEmailUserSettings($group_quiet, [
      'event_enrollees' => 'immediately',
      'course_bulk_mailing' => 'none',
    ]);
    $this->seedActivityMailSettings($reader, ['create_event_gc' => 'weekly', 'create_topic_gc' => 'none']);
    $this->seedActivityMailSettings($group_quiet, ['create_event_gc' => 'daily']);
    $no_news = $this->account('no_news', 'no.news@mail.localnodes.xyz', ['verified']);
    $blocked = $this->account('blocked_member', 'blocked.member@mail.localnodes.xyz', ['verified']);
    $blocked->block()->save();
    $demo = $this->account('demo_member', 'demo.member@localnodes.example', ['verified']);

    // A member turns newsletters off on their own settings page.
    $this->drupalLogin($no_news);
    $this->drupalGet('/user/' . $no_news->id() . '/edit');
    $this->assertSession()->statusCodeEquals(200);
    $this->assertSession()->pageTextContains('Newsletters from the site organizers');
    $this->assertSession()->fieldValueEquals(self::NEWSLETTER_FIELD, 'immediately');
    $this->submitForm([self::NEWSLETTER_FIELD => 'none'], 'Save');
    $this->assertSame('none', $this->setting($no_news, 'localnodes_newsletter'));
    $this->drupalLogout();
    $this->sentMails();

    $this->drupalLogin($organizer);
    $this->drupalGet('/admin/people');
    $this->assertSession()->statusCodeEquals(200);
    $page = $this->getSession()->getPage();

    // D10 on the real page: the organizer is offered Send email, Block and
    // Unblock only, never a role change or an account cancel.
    $offered = [];
    foreach ($page->findAll('xpath', '//select[@name="action"]/option[@value!=""]') as $option) {
      $offered[] = trim($option->getText());
    }
    $this->assertCount(3, $offered, 'Three actions for the organizer: ' . implode(' | ', $offered));
    foreach ($offered as $label) {
      $this->assertDoesNotMatchRegularExpression('/role|cancel/i', $label, 'No role or cancel action.');
    }

    // First, rows ticked directly: the reader and the member who turned
    // newsletters off. One member is left out, and the line says so.
    foreach (['news_reader', 'no_news'] as $name) {
      $row_box = $page->find('xpath', '//tr[contains(., "' . $name . '")]//input[@type="checkbox" and starts-with(@name, "views_bulk_operations_bulk_form")]');
      $this->assertNotNull($row_box, "The row of $name has a checkbox.");
      $row_box->check();
    }
    $this->chooseSendEmail();

    // The send form warns that a newsletter can be forwarded and links the
    // help page, which opens in a new tab (newsletter D2, D11).
    $this->assertSession()->pageTextContains(self::SEND_FORM_LINE);
    $guide_link = $this->getSession()->getPage()->find('xpath', '//a[contains(@href, "/guide/newsletter")]');
    $this->assertNotNull($guide_link, 'The send form links the newsletter help page.');
    $this->assertSame('How to send a newsletter (opens in a new tab)', trim((string) preg_replace('/\s+/', ' ', $guide_link->getText())));
    $this->assertSame('_blank', $guide_link->getAttribute('target'));
    // The message hint says the mail already greets the member, in place of
    // Open Social's invitation to add a greeting with the name token.
    $this->assertSession()->pageTextContains('Each email already starts with "Hi" and the member\'s name, so you do not need to add a greeting.');
    $this->assertSession()->pageTextNotContains('for a personalized salutation');
    // Open Social's "Skip recipient validation" toggle is not on the
    // newsletter form.
    $this->assertSession()->fieldNotExists('skip_guard_rail');
    $this->assertSession()->pageTextNotContains('Skip recipient validation');

    $this->submitForm([
      'subject' => 'Two rows ticked',
      'message[value]' => '<p>Only two rows were ticked.</p>',
    ], 'Send email');
    $this->assertSession()->statusCodeEquals(200);
    $this->assertSession()->pageTextNotContains('Email sending blocked');
    $this->assertSession()->pageTextContains('1 member was left out: they turned newsletters off, their account is blocked, or their address cannot receive mail.');
    $this->assertSame([(int) $reader->id()], $this->queuedUids(), 'The one item names the reader only.');
    $this->assertSame(0, $this->queueCount('user_email_queue'), "Nothing in Open Social's user_email_queue.");
    $this->container->get('queue')->get('localnodes_newsletter')->deleteQueue();

    // Then everyone: three people a page, so the list has several pages and
    // Select / deselect all results shows.
    $view = View::load('user_admin_people');
    foreach (['default', 'page_1'] as $display_id) {
      $display = &$view->getDisplay($display_id);
      if (isset($display['display_options']['pager'])) {
        $display['display_options']['pager']['options']['items_per_page'] = 3;
      }
      unset($display);
    }
    $view->save();

    $this->drupalGet('/admin/people');
    $page = $this->getSession()->getPage();
    $select_all = $page->find('xpath', '//input[@type="checkbox" and @name="select_all"]');
    $this->assertNotNull($select_all, 'Select / deselect all results shows on a list of several pages.');
    $select_all->check();
    // Without JavaScript the rows on this page are ticked by hand, as the
    // select-all box does in a browser; an unticked row would count as left
    // out of the selection.
    foreach ($page->findAll('xpath', '//input[@type="checkbox" and starts-with(@name, "views_bulk_operations_bulk_form")]') as $row_box) {
      $row_box->check();
    }
    $this->chooseSendEmail();
    // An organizer who types [social_user:recipient] (Open Social's form
    // offered it) gets each member's own name in its place (review M2). The post also carries Open Social's
    // skip_guard_rail set, as a hand-made request could: the send ignores
    // it, so the recipient check still runs and the members below who must
    // not get the newsletter still get nothing.
    $this->assertSession()->fieldNotExists('skip_guard_rail');
    $this->submitFormWithExtraValue([
      'subject' => 'Spring news for [social_user:recipient]',
      'message[value]' => '<p>Hello [social_user:recipient], the repair café opens again on Saturday.</p>',
    ], 'Send email', 'skip_guard_rail', '1');
    $this->assertSession()->statusCodeEquals(200);
    $skip_logged = (int) $this->container->get('database')->select('watchdog', 'w')
      ->condition('message', '%' . $this->container->get('database')->escapeLike('skip_guard_rail') . '%', 'LIKE')
      ->countQuery()->execute()->fetchField();
    $this->assertSame(0, $skip_logged, 'The send did not run without the recipient check.');

    // The count comes from the people list's own rows, by the rule written
    // out here (review K2).
    $left_out = $this->leftOutOfPeopleList($organizer);
    $this->assertGreaterThanOrEqual(2, count($left_out));
    $this->assertContains((int) $no_news->id(), $left_out);
    $this->assertContains((int) $blocked->id(), $left_out);
    $this->assertContains((int) $demo->id(), $left_out, 'A reserved demo address is counted as left out (review M1).');
    $this->assertContains((int) $organizer->id(), $left_out);
    $this->assertSession()->pageTextNotContains('Email sending blocked');
    $this->assertSession()->pageTextContains(count($left_out) . ' members were left out: they turned newsletters off, their account is blocked, or their address cannot receive mail.');

    $queued = $this->queuedUids();
    $this->assertSame(array_values(array_unique($queued)), $queued, 'Each member is queued once.');
    $this->assertNotContains((int) $no_news->id(), $queued);
    $this->assertNotContains((int) $blocked->id(), $queued);
    $this->assertNotContains((int) $demo->id(), $queued, 'A reserved demo address is not queued (review M1).');
    $this->assertNotContains((int) $organizer->id(), $queued);
    $this->assertContains((int) $reader->id(), $queued);
    $this->assertContains((int) $group_quiet->id(), $queued);
    $this->assertSame(0, $this->queueCount('user_email_queue'), "Nothing in Open Social's user_email_queue.");
    $database = $this->container->get('database');
    if ($database->schema()->tableExists('advancedqueue')) {
      $jobs = (int) $database->select('advancedqueue', 'a')->condition('queue_id', 'user_email_queue')->countQuery()->execute()->fetchField();
      $this->assertSame(0, $jobs, 'No Advanced Queue job for user_email_queue.');
    }

    // Two mails go out: the reader and the member who turned off only group
    // mail. Reserved and placeholder addresses get none.
    $this->drainNewsletterQueue();
    $storage = $this->container->get('entity_type.manager')->getStorage('user');
    $storage->resetCache();
    $names = [
      self::READER_EMAIL => $storage->load($reader->id())->getDisplayName(),
      'group.quiet@mail.localnodes.xyz' => $storage->load($group_quiet->id())->getDisplayName(),
    ];
    $this->assertNotSame('', $names[self::READER_EMAIL]);
    $this->assertNotSame($names[self::READER_EMAIL], $names['group.quiet@mail.localnodes.xyz'], 'The two members have different names.');
    $links = [];
    foreach ($this->newsletters() as $email) {
      $to = array_map(fn ($address) => $address->getEmail(), $email->getTo());
      $this->assertCount(1, $to);
      $this->assertArrayHasKey($to[0], $names, "A newsletter to $to[0].");
      $html = (string) $email->getHtmlBody();
      $this->assertSame('Spring news for ' . $names[$to[0]], (string) $email->getSubject(), "The subject names its own member ($to[0]).");
      $body_text = trim((string) preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags($html), ENT_QUOTES)));
      $this->assertStringContainsString('Hello ' . $names[$to[0]] . ', the repair café opens again on Saturday.', $body_text, "The body names its own member ($to[0]).");
      // One greeting, from the mail wrapper; the plain-text part keeps the
      // name in normal case (html2text writes a <strong> in capitals).
      $this->assertStringContainsString('Hi ' . $names[$to[0]] . ',', $body_text, "The HTML part greets its own member ($to[0]).");
      $this->assertStringContainsString('Hi ' . $names[$to[0]] . ',', (string) $email->getTextBody(), "The text part greets its own member in normal case ($to[0]).");
      $this->assertStringNotContainsString(mb_strtoupper($names[$to[0]]), (string) $email->getTextBody(), "The text part does not write the name in capitals ($to[0]).");
      foreach (['subject' => (string) $email->getSubject(), 'HTML body' => $html, 'text body' => (string) $email->getTextBody()] as $part => $content) {
        $this->assertStringNotContainsString('[social_user:recipient]', $content, "No literal token in the $part ($to[0]).");
      }
      $this->assertSame(1, preg_match('#<a\b[^>]*href="([^"]+)"[^>]*>\s*Stop newsletters\s*</a>#', $html, $match), 'The footer has a Stop newsletters link.');
      $link = html_entity_decode($match[1], ENT_QUOTES);
      $text = trim((string) preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags($html), ENT_QUOTES)));
      $this->assertStringContainsString('You get this newsletter because you are a member of ' . self::SITE_NAME . '. Stop newsletters with one click, or choose which emails you get in your email settings.', $text);
      $this->assertSame('<' . $link . '>', $this->header($email, 'List-Unsubscribe'), "Its header matches its own link ($to[0]).");
      $this->assertSame('List-Unsubscribe=One-Click', $this->header($email, 'List-Unsubscribe-Post'));
      $this->assertArrayNotHasKey($to[0], $links, "One mail per member ($to[0]).");
      $links[$to[0]] = $link;
    }
    ksort($links);
    $this->assertSame(['group.quiet@mail.localnodes.xyz', self::READER_EMAIL], array_keys($links), 'Exactly two mails: the reader and the member who turned off group mail.');
    $this->assertStringStartsWith($this->baseUrl . '/newsletters/stop/' . $reader->id() . '/', $links[self::READER_EMAIL]);
    $this->assertStringStartsWith($this->baseUrl . '/newsletters/stop/' . $group_quiet->id() . '/', $links['group.quiet@mail.localnodes.xyz']);

    // The help page opens for the organizer, its "people list" links the
    // people list.
    $this->drupalGet('/guide/newsletter');
    $this->assertSession()->statusCodeEquals(200);
    $this->assertSession()->pageTextContains('How to send a newsletter');
    $people_link = $this->getSession()->getPage()->find('xpath', '//a[normalize-space(.)="people list"]');
    $this->assertNotNull($people_link, 'The help page links the people list.');
    $this->assertMatchesRegularExpression('#/admin/people$#', (string) $people_link->getAttribute('href'));
    $this->drupalLogout();

    // The reader's mail client posts the one-click stop: no cookies, no
    // sign-in, redirects off. Only the newsletter setting changes.
    $before = $this->storedMailSettings();
    $this->assertSame('none', $before['user_email_send'][$reader->id() . '|event_enrollees'], "The reader's seeded event setting is stored.");
    $this->assertSame('none', $before['user_email_send'][$group_quiet->id() . '|flexible_group_bulk_mailing'], "group_quiet's own opt-out is stored.");
    foreach ([1, 2] as $round) {
      $response = $this->rawPost($links[self::READER_EMAIL], [
        'headers' => ['Content-Type' => 'application/x-www-form-urlencoded'],
        'body' => 'List-Unsubscribe=One-Click',
      ]);
      $this->assertSame(200, $response->getStatusCode(), "POST $round answers 200.");
      $this->assertSame([], $response->getHeader('Location'), "No redirect (RFC 8058), POST $round.");
      $this->assertSame([], $response->getHeader('Set-Cookie'), "No cookie, POST $round.");
      $this->assertStringContainsString('Done. You will not get newsletters from ' . self::SITE_NAME . ' any more.', (string) $response->getBody());
      $this->assertStringNotContainsString(self::ASSISTANT_MARK, (string) $response->getBody(), "No assistant box on the done page, POST $round.");
    }
    $this->assertSame('none', $this->setting($reader, 'localnodes_newsletter'));
    $this->assertOnlyNewsletterStopped($before, $reader, 'the reader\'s one-click stop');

    // The next newsletter reaches only the member who did not stop it.
    $second = $this->container->get('entity_type.manager')->getStorage('queue_storage_entity')->create([
      'name' => 'user_email_queue',
      'type' => 'email',
      'finished' => FALSE,
      'field_subject' => 'Summer news',
      'field_message' => '<p>The garden opens in June.</p>',
    ]);
    $second->save();
    $this->container->get('queue')->get('localnodes_newsletter')->createItem([
      'mail' => $second->id(),
      'users' => [(int) $reader->id(), (int) $group_quiet->id()],
      'bulk_mail_footer' => TRUE,
    ]);
    $this->drainNewsletterQueue();
    $to = [];
    $seen = [];
    foreach ($this->newsletters() as $email) {
      $addresses = array_map(fn ($address) => $address->getEmail(), $email->getTo());
      $to = array_merge($to, $addresses);
      $seen[] = implode(',', $addresses) . ': ' . $email->getSubject();
    }
    $this->assertSame(['group.quiet@mail.localnodes.xyz'], $to, 'The second newsletter reaches only the member who did not stop it. Sent: ' . implode(' | ', $seen));

    // That member opens the link signed out: the question page names the
    // site, not them; the button stops it.
    $this->drupalGet($links['group.quiet@mail.localnodes.xyz']);
    $this->assertSession()->statusCodeEquals(200);
    $this->assertSession()->pageTextContains('Stop getting newsletters from the organizers of ' . self::SITE_NAME . '?');
    $this->assertSession()->pageTextNotContains('group_quiet');
    $this->assertSession()->pageTextNotContains('group.quiet@mail.localnodes.xyz');
    $this->assertSession()->elementNotExists('css', self::ASSISTANT_BLOCK);
    $this->assertSession()->responseNotContains(self::ASSISTANT_MARK);
    $this->assertSame('immediately', $this->setting($group_quiet, 'localnodes_newsletter'), 'Opening the link changes nothing.');
    $before = $this->storedMailSettings();
    $this->getSession()->getPage()->pressButton('Stop newsletters');
    $this->assertSession()->statusCodeEquals(200);
    $this->assertSession()->pageTextContains('Done. You will not get newsletters from ' . self::SITE_NAME . ' any more.');
    $this->assertSession()->elementNotExists('css', self::ASSISTANT_BLOCK);
    $this->assertSession()->responseNotContains(self::ASSISTANT_MARK);
    $this->assertSame('none', $this->setting($group_quiet, 'localnodes_newsletter'));
    $this->assertOnlyNewsletterStopped($before, $group_quiet, "group_quiet's browser stop");

    // A multipart one-click POST to the same link acts the same (review H5):
    // newsletters are on again first, so the POST has something to stop.
    $this->container->get(SocialEmailBroadcast::class)->setBulkEmailUserSettings($group_quiet, ['localnodes_newsletter' => 'immediately']);
    $this->assertSame('immediately', $this->setting($group_quiet, 'localnodes_newsletter'), 'Newsletters are on again before the multipart POST.');
    $before = $this->storedMailSettings();
    $response = $this->rawPost($links['group.quiet@mail.localnodes.xyz'], [
      'multipart' => [['name' => 'List-Unsubscribe', 'contents' => 'One-Click']],
    ]);
    $this->assertSame(200, $response->getStatusCode());
    $this->assertSame([], $response->getHeader('Location'), 'No redirect (RFC 8058), multipart POST.');
    $this->assertSame([], $response->getHeader('Set-Cookie'), 'No cookie, multipart POST.');
    $body = (string) $response->getBody();
    $this->assertStringContainsString('Done. You will not get newsletters from ' . self::SITE_NAME . ' any more.', $body, 'The multipart POST answers Done.');
    $this->assertStringNotContainsString('Stop getting newsletters from the organizers of', $body, 'The multipart POST does not answer with the question.');
    $this->assertStringNotContainsString(self::ASSISTANT_MARK, $body, 'No assistant box on the done page, multipart POST.');
    $this->assertSame('none', $this->setting($group_quiet, 'localnodes_newsletter'), 'The multipart POST turned newsletters off.');
    $this->assertOnlyNewsletterStopped($before, $group_quiet, 'the multipart POST');

    // The help page is for signed-in people only. Open Social answers a
    // visitor's access denied with its sign-in page (status 200), so the
    // check is that the visitor gets the sign-in form and not the page.
    $this->drupalGet('/guide/newsletter');
    $this->assertSession()->elementExists('css', 'form[id$="user-login-form"]');
    $this->assertSession()->pageTextNotContains('A newsletter is an email from you to every member of the community.');

    // The assistant box is hidden on the stop pages only: a visitor still
    // has it on the sign-in page.
    $this->drupalGet('/user/login');
    $this->assertSession()->statusCodeEquals(200);
    $this->assertSession()->elementExists('css', self::ASSISTANT_BLOCK);
    $this->assertSession()->responseContains(self::ASSISTANT_MARK);
  }

  /**
   * Picks Send email on the people list and applies it.
   */
  private function chooseSendEmail(): void {
    $page = $this->getSession()->getPage();
    $send = $page->find('xpath', '//select[@name="action"]/option[normalize-space(.)="Send email"]');
    $this->assertNotNull($send, 'Send email is offered to the organizer.');
    $page->selectFieldOption('action', $send->getAttribute('value'));
    $page->pressButton('Apply to selected items');
    $this->assertSession()->statusCodeEquals(200);
  }

  /**
   * Submits the form, adding a value the form has no field for.
   *
   * submitForm() fails on a field the page does not show, so the field is
   * added to the browser's copy of the form, as a hand-made request would
   * post it. Batch pages are followed as submitForm() follows them.
   */
  private function submitFormWithExtraValue(array $edit, string $button, string $name, string $value): void {
    $client = $this->getSession()->getDriver()->getClient();
    $form = $client->getCrawler()->selectButton($button)->form();
    $document = new \DOMDocument();
    $input = $document->createElement('input');
    $input->setAttribute('type', 'text');
    $input->setAttribute('name', $name);
    $input->setAttribute('value', $value);
    $document->appendChild($input);
    $form->set(new InputFormField($input));
    $form->setValues($edit);
    $this->assertSame($value, $form->getPhpValues()[$name] ?? NULL, "The request carries $name.");
    $client->submit($form);
    $this->checkForMetaRefresh();
  }

  /**
   * The members the people list shows who will not get a newsletter.
   *
   * Runs the people view as the organizer, every page at once, and applies
   * the rule here rather than through mayReceive(): blocked, newsletters
   * turned off, no address, a made-up @ethereum.local address, or a
   * reserved demo address (.example, .test, .invalid, .localhost, or
   * example.com, .net, .org).
   *
   * @return int[]
   *   Their user ids.
   */
  private function leftOutOfPeopleList(UserInterface $organizer): array {
    $switcher = $this->container->get('account_switcher');
    $switcher->switchTo($organizer);
    try {
      $view = Views::getView('user_admin_people');
      $view->setDisplay('page_1');
      $view->setItemsPerPage(0);
      $view->execute();
      $uids = [];
      foreach ($view->result as $row) {
        $uids[] = (int) $row->_entity->id();
      }
    }
    finally {
      $switcher->switchBack();
    }
    $this->assertNotEmpty($uids, 'The people list lists members.');
    $storage = $this->container->get('entity_type.manager')->getStorage('user');
    $storage->resetCache();
    $left_out = [];
    foreach ($storage->loadMultiple(array_unique($uids)) as $account) {
      $mail = (string) $account->getEmail();
      if (!$account->isActive() || $mail === '' || str_ends_with(strtolower($mail), '@ethereum.local') || $this->isReservedDomain($mail) || $this->setting($account, 'localnodes_newsletter') === 'none') {
        $left_out[] = (int) $account->id();
      }
    }
    return $left_out;
  }

  /**
   * The user ids the localnodes_newsletter items name.
   *
   * @return int[]
   *   The ids, sorted.
   */
  private function queuedUids(): array {
    $uids = [];
    $rows = $this->container->get('database')->select('queue', 'q')
      ->fields('q', ['data'])
      ->condition('name', 'localnodes_newsletter')
      ->execute()
      ->fetchCol();
    foreach ($rows as $data) {
      foreach (unserialize($data, ['allowed_classes' => FALSE])['users'] ?? [] as $uid) {
        $uids[] = (int) $uid;
      }
    }
    sort($uids);
    return $uids;
  }

  /**
   * The newsletters sent since the last call.
   *
   * @return \Drupal\symfony_mailer\EmailInterface[]
   *   Mails of the social_email_broadcast type.
   */
  private function newsletters(): array {
    return array_values(array_filter($this->sentMails(), fn ($email) => $email->getType() === 'social_email_broadcast'));
  }

  /**
   * A cookie-less POST to a stop link, as a mail client sends it.
   */
  private function rawPost(string $link, array $options): ResponseInterface {
    return $this->getHttpClient()->request('POST', $link, $options + [
      'http_errors' => FALSE,
      'allow_redirects' => FALSE,
    ]);
  }

  /**
   * An account on a real-looking domain, with a password of the test's own.
   */
  private function account(string $name, string $mail, array $roles): UserInterface {
    $account = $this->drupalCreateUser([], $name, FALSE, ['mail' => $mail]);
    $this->assertInstanceOf(UserInterface::class, $account);
    foreach ($roles as $role) {
      $account->addRole($role);
    }
    $account->save();
    return $account;
  }

  /**
   * How many items a core queue holds.
   */
  private function queueCount(string $name): int {
    return (int) $this->container->get('queue')->get($name)->numberOfItems();
  }

  /**
   * Works through localnodes_newsletter the way cron does.
   */
  private function drainNewsletterQueue(): void {
    $queue = $this->container->get('queue')->get('localnodes_newsletter');
    $worker = $this->container->get('plugin.manager.queue_worker')->createInstance('localnodes_newsletter');
    $rounds = 0;
    while ($item = $queue->claimItem()) {
      $worker->processItem($item->data);
      $queue->deleteItem($item);
      $this->assertLessThan(100, ++$rounds, 'The newsletter queue empties.');
    }
  }

  /**
   * The mail sent so far, as captured by the mailer's test module; clears it.
   *
   * Mail the web server sent is in state. Mail this test process sent (the
   * queue drains) is also kept in the test process's own capture service,
   * which writes its whole list back to state on its next send; it is
   * emptied too, so no mail is counted twice.
   *
   * @return \Drupal\symfony_mailer\EmailInterface[]
   *   The sent mails.
   */
  private function sentMails(): array {
    $state = $this->container->get('state');
    $state->resetCache();
    $mails = $state->get(MailerTestServiceInterface::STATE_KEY, []);
    $state->delete(MailerTestServiceInterface::STATE_KEY);
    if ($this->container->has('symfony_mailer.test')) {
      $this->container->get('symfony_mailer.test')->getEmails();
    }
    return $mails;
  }

  /**
   * One header of a sent mail, as text.
   */
  private function header($email, string $name): ?string {
    $header = $email->getHeaders()->get($name);
    return $header?->getBodyAsString();
  }

  /**
   * Whether an address is on a reserved demo domain (RFC 2606, RFC 6761).
   *
   * Written out here rather than through ReservedRecipientFilter.
   */
  private function isReservedDomain(string $mail): bool {
    $domain = rtrim(strtolower(substr($mail, (int) strrpos($mail, '@') + 1)), '.');
    return (bool) preg_match('/(^|\.)(example\.(com|net|org))$|\.(example|test|invalid|localhost)$|^(example|test|invalid|localhost)$/', $domain);
  }

  /**
   * Stores Open Social activity mail settings for a member.
   *
   * @param array<string, string> $frequencies
   *   Frequencies keyed by message template.
   */
  private function seedActivityMailSettings(UserInterface $member, array $frequencies): void {
    foreach ($frequencies as $template => $frequency) {
      $this->container->get('database')->merge('user_activity_send')
        ->keys(['uid' => $member->id(), 'destination' => 'email', 'message_template' => $template])
        ->fields(['frequency' => $frequency])
        ->execute();
    }
  }

  /**
   * Every stored mail setting, for every account, as rows.
   *
   * @return array<string, array<string, string>>
   *   Per table, "uid|name" keys to values, sorted.
   */
  private function storedMailSettings(): array {
    $database = $this->container->get('database');
    $tables = [
      'user_email_send' => ['uid', 'name', 'frequency'],
      'user_activity_send' => ['uid', 'destination', 'message_template', 'frequency'],
      'users_data' => ['uid', 'module', 'name', 'value'],
    ];
    $stored = [];
    foreach ($tables as $table => $fields) {
      $this->assertTrue($database->schema()->tableExists($table), "The $table table exists.");
      $stored[$table] = [];
      foreach ($database->select($table, 't')->fields('t', $fields)->execute()->fetchAll(\PDO::FETCH_NUM) as $row) {
        $value = (string) array_pop($row);
        $stored[$table][implode('|', $row)] = $value;
      }
      ksort($stored[$table]);
    }
    return $stored;
  }

  /**
   * Fails unless the stop changed only the member's newsletter setting.
   */
  private function assertOnlyNewsletterStopped(array $before, UserInterface $member, string $label): void {
    $expected = $before;
    $expected['user_email_send'][$member->id() . '|localnodes_newsletter'] = 'none';
    ksort($expected['user_email_send']);
    $this->assertSame($expected, $this->storedMailSettings(), "After $label only that member's newsletter setting changed; every other stored mail setting, theirs and everyone else's, is as it was.");
  }

  /**
   * One of the member's bulk mail settings, read fresh.
   */
  private function setting(UserInterface $member, string $name): string {
    return $this->container->get(SocialEmailBroadcast::class)->getBulkEmailUserSetting($member, $name);
  }

}
