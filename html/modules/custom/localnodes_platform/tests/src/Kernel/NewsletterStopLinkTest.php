<?php

declare(strict_types=1);

namespace Drupal\Tests\localnodes_platform\Kernel;

use Drupal\Component\Utility\Crypt;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Site\Settings;
use Drupal\localnodes_platform\Controller\NewsletterStopController;
use Drupal\localnodes_platform\Newsletter\NewsletterMailer;
use Drupal\social_email_broadcast\SocialEmailBroadcast;
use Drupal\user\Entity\User;
use Drupal\user\UserInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * The newsletter's one-click stop link (22.2-27, newsletter D6 and D13).
 *
 * The link in each newsletter stops newsletters for its one member, from any
 * mail client, without a sign-in:
 * - a POST carrying List-Unsubscribe=One-Click (RFC 8058) sets only the
 *   localnodes_newsletter setting to none and answers 200 with no redirect and
 *   no cookie; a second POST answers the same;
 * - a GET, or a POST without that field, only asks;
 * - the hash is checked in constant time before any account is loaded, and a
 *   wrong hash, an unknown account and a deleted account get the same 404;
 * - the pages name the site and never the member;
 * - without the broadcast service, stop() refuses instead of answering Done.
 *
 * Written before any of the stop code (P12): each guard has a method that
 * failed first. Requests go through the http kernel as an anonymous visitor.
 *
 * @group localnodes_platform
 */
final class NewsletterStopLinkTest extends LocalNodesEmailKernelTestBase {

  /**
   * {@inheritdoc}
   *
   * social_email_broadcast keeps the setting; its services decorate VBO's
   * processor, so views and views_bulk_operations come with it.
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
   * {@inheritdoc}
   */
  protected function setUp(): void {
    parent::setUp();
    $this->installSchema('social_email_broadcast', ['user_email_send']);
    // Deleting an account clears its users_data rows.
    $this->installSchema('user', ['users_data']);
    $this->setSetting('localnodes_site_url', self::SITE_URL);
  }

  /**
   * A one-click POST stops the newsletter, and nothing else.
   *
   * Every mail setting the site keeps is read before and after, as stored
   * rows: Open Social's bulk mail settings (user_email_send), its activity
   * mail settings (user_activity_send) and users_data, for every account.
   * The member and a second member each have a mix of explicit Never and
   * explicit Always on group, event-enrollee and course mail, so a stop that
   * also turned off another kind of mail, or deleted saved settings, shows up
   * as a changed or missing row (review H2).
   */
  public function testOneClickPostStopsOnlyTheNewsletter(): void {
    $this->createActivitySendTable();
    $member = $this->member('a');
    $other = $this->member('b');
    $this->broadcast()->setBulkEmailUserSettings($member, [
      'flexible_group_bulk_mailing' => SocialEmailBroadcast::FREQUENCY_NONE,
      'event_enrollees' => SocialEmailBroadcast::FREQUENCY_IMMEDIATELY,
      'course_bulk_mailing' => SocialEmailBroadcast::FREQUENCY_NONE,
    ]);
    $this->broadcast()->setBulkEmailUserSettings($other, [
      'flexible_group_bulk_mailing' => SocialEmailBroadcast::FREQUENCY_IMMEDIATELY,
      'event_enrollees' => SocialEmailBroadcast::FREQUENCY_NONE,
      'localnodes_newsletter' => SocialEmailBroadcast::FREQUENCY_IMMEDIATELY,
    ]);
    $database = $this->container->get('database');
    foreach ([[$member, 'create_event_gc', 'weekly'], [$member, 'create_topic_gc', 'none'], [$other, 'create_event_gc', 'daily']] as [$account, $template, $frequency]) {
      $database->insert('user_activity_send')->fields([
        'uid' => $account->id(),
        'destination' => 'email',
        'message_template' => $template,
        'frequency' => $frequency,
      ])->execute();
    }
    $user_data = $this->container->get('user.data');
    $user_data->set('localnodes_platform', (int) $member->id(), 'mail_test_preference', 'kept');
    $user_data->set('social_user', (int) $member->id(), 'mail_test_preference', 'kept too');
    $user_data->set('localnodes_platform', (int) $other->id(), 'mail_test_preference', 'theirs');
    $before = $this->storedMailSettings();
    $this->assertCount(6, $before['user_email_send'], 'The seeded bulk mail settings are stored.');
    $this->assertSame('none', $before['user_email_send'][$member->id() . '|flexible_group_bulk_mailing']);

    $response = $this->post($this->linkPath($member));

    $this->assertSame(200, $response->getStatusCode());
    $this->assertFalse($response->headers->has('Location'), 'No redirect (RFC 8058).');
    $this->assertSame([], $response->headers->getCookies(), 'No cookie.');
    $this->assertStringNotContainsString('public', (string) $response->headers->get('Cache-Control'));
    $this->assertSame('none', $this->setting($member, 'localnodes_newsletter'));
    $expected = $before;
    $expected['user_email_send'][$member->id() . '|localnodes_newsletter'] = 'none';
    ksort($expected['user_email_send']);
    $this->assertSame($expected, $this->storedMailSettings(), 'Only the member\'s newsletter setting changed; every other stored mail setting, theirs and the other member\'s, is as it was.');
  }

  /**
   * A multipart POST, as RFC 8058 recommends, acts the same.
   */
  public function testMultipartPostActsTheSame(): void {
    $member = $this->member('a');

    $response = $this->post($this->linkPath($member), ['List-Unsubscribe' => 'One-Click'], 'multipart/form-data; boundary=----localnodes');

    $this->assertSame(200, $response->getStatusCode());
    $this->assertFalse($response->headers->has('Location'));
    $this->assertSame('none', $this->setting($member, 'localnodes_newsletter'));
  }

  /**
   * A second POST answers exactly as the first.
   */
  public function testSecondPostAnswersTheSame(): void {
    $member = $this->member('a');
    $path = $this->linkPath($member);

    $first = $this->post($path);
    $second = $this->post($path);

    $this->assertSame(200, $first->getStatusCode());
    $this->assertSame($first->getStatusCode(), $second->getStatusCode());
    $this->assertSame((string) $first->getContent(), (string) $second->getContent());
    $this->assertSame('none', $this->setting($member, 'localnodes_newsletter'));
  }

  /**
   * A GET, or a POST without List-Unsubscribe=One-Click, only asks.
   */
  public function testGetAndPlainPostOnlyAsk(): void {
    $member = $this->member('a');
    $path = $this->linkPath($member);

    foreach (['GET' => $this->get($path), 'POST without the field' => $this->post($path, ['op' => 'Stop newsletters'])] as $label => $response) {
      $this->assertSame(200, $response->getStatusCode(), $label);
      $this->assertFalse($response->headers->has('Location'), $label);
      $xpath = $this->xpathOf((string) $response->getContent());
      $forms = $xpath->query('//form[@action="' . $path . '"]');
      $this->assertSame(1, $forms->length, "$label: one form posts to the link.");
      $form = $forms->item(0);
      $this->assertSame('post', strtolower((string) $form->getAttribute('method')), $label);
      $hidden = $xpath->query('.//input[@type="hidden" and @name="List-Unsubscribe" and @value="One-Click"]', $form);
      $this->assertSame(1, $hidden->length, "$label: the hidden one-click field.");
      $buttons = $xpath->query('.//button[normalize-space(.)="Stop newsletters"] | .//input[@type="submit" and @value="Stop newsletters"]', $form);
      $this->assertSame(1, $buttons->length, "$label: the Stop newsletters button.");
      $this->assertSame('immediately', $this->setting($member, 'localnodes_newsletter'), "$label changes nothing.");
    }
  }

  /**
   * A wrong hash, an unknown account and a deleted account: the same 404.
   */
  public function testBadLinksAnswerTheSame404(): void {
    $a = $this->member('a');
    $b = $this->member('b');
    $c = $this->member('c');

    // Positive control: a valid link acts, so the route exists and works.
    $control = $this->post($this->linkPath($c));
    $this->assertSame(200, $control->getStatusCode());
    $this->assertSame('none', $this->setting($c, 'localnodes_newsletter'));

    $deleted = $this->member('d');
    $deleted_path = $this->linkPath($deleted);
    $deleted_uid = (int) $deleted->id();
    $deleted->delete();
    $unknown_uid = 9999;

    $bad = [
      'wrong hash' => [(int) $a->id(), 'not-the-right-hash_0123456789abcdefghijklmn'],
      'unknown account' => [$unknown_uid, $this->mailer()->stopHash($unknown_uid)],
      'deleted account' => [$deleted_uid, basename($deleted_path)],
    ];
    $bodies = [];
    foreach ($bad as $label => [$uid, $hash]) {
      $path = '/newsletters/stop/' . $uid . '/' . $hash;
      $response = $this->post($path);
      $this->assertSame(404, $response->getStatusCode(), $label);
      $bodies[$label] = $this->withoutPath((string) $response->getContent(), $path);
    }
    $this->assertSame($bodies['wrong hash'], $bodies['unknown account'], 'A wrong hash and an unknown account answer the same.');
    $this->assertSame($bodies['wrong hash'], $bodies['deleted account'], 'A wrong hash and a deleted account answer the same.');
    $this->assertSame('immediately', $this->setting($a, 'localnodes_newsletter'), 'A is unchanged.');

    // Called directly, the controller throws the same exception for all three.
    $controller = NewsletterStopController::create($this->container);
    foreach ($bad as $label => [$uid, $hash]) {
      $request = Request::create('/newsletters/stop/' . $uid . '/' . $hash, 'POST', ['List-Unsubscribe' => 'One-Click']);
      try {
        $controller->page($request, $uid, $hash);
        $this->fail("$label: page() answered instead of throwing.");
      }
      catch (NotFoundHttpException) {
        // Expected.
      }
    }

    // A's hash on B's account.
    $borrowed = $this->post('/newsletters/stop/' . $b->id() . '/' . basename($this->linkPath($a)));
    $this->assertSame(404, $borrowed->getStatusCode(), "A's hash does not stop B.");
    $this->assertSame('immediately', $this->setting($b, 'localnodes_newsletter'));

    // The same key over another purpose.
    $key = Settings::getHashSalt() . $this->container->get('private_key')->get();
    $other = Crypt::hmacBase64('localnodes_platform.other_purpose:' . $a->id() . ':localnodes_newsletter', $key);
    $response = $this->post('/newsletters/stop/' . $a->id() . '/' . $other);
    $this->assertSame(404, $response->getStatusCode(), 'A hash made for another purpose does not act.');
    $this->assertSame('immediately', $this->setting($a, 'localnodes_newsletter'));
  }

  /**
   * The link's hash is the keyed HMAC the plan names, made here by hand.
   *
   * HMAC-SHA256 over "localnodes_platform.newsletter_stop:{uid}:
   * localnodes_newsletter", keyed with the hash salt followed by the site's
   * private key, base64url without padding. The test builds the link itself
   * and posts it; a plain hash of the same public data, or a key with only one
   * of the two secrets, gets the 404 and changes nothing (review H1).
   */
  public function testStopHashIsTheKeyedHmac(): void {
    $member = $this->member('a');
    $uid = (int) $member->id();
    $data = 'localnodes_platform.newsletter_stop:' . $uid . ':localnodes_newsletter';
    $salt = Settings::getHashSalt();
    $private_key = (string) $this->container->get('private_key')->get();
    $this->assertNotSame('', $salt);
    $this->assertNotSame('', $private_key);
    $base64url = fn (string $raw): string => rtrim(strtr(base64_encode($raw), '+/', '-_'), '=');
    $expected = $base64url(hash_hmac('sha256', $data, $salt . $private_key, TRUE));

    $this->assertSame('/newsletters/stop/' . $uid . '/' . $expected, $this->linkPath($member), 'The link carries the keyed HMAC.');

    $forged = [
      'a plain hash of the public data' => $base64url(hash('sha256', $data, TRUE)),
      'an HMAC keyed with the hash salt only' => $base64url(hash_hmac('sha256', $data, $salt, TRUE)),
      'an HMAC keyed with the private key only' => $base64url(hash_hmac('sha256', $data, $private_key, TRUE)),
      'an HMAC with an empty key' => $base64url(hash_hmac('sha256', $data, '', TRUE)),
    ];
    foreach ($forged as $label => $hash) {
      $this->assertNotSame($expected, $hash, $label);
      $response = $this->post('/newsletters/stop/' . $uid . '/' . $hash);
      $this->assertSame(404, $response->getStatusCode(), "$label is refused.");
      $this->assertSame('immediately', $this->setting($member, 'localnodes_newsletter'), "$label changes nothing.");
    }

    $response = $this->post('/newsletters/stop/' . $uid . '/' . $expected);
    $this->assertSame(200, $response->getStatusCode(), 'The hand-made link acts.');
    $this->assertSame('none', $this->setting($member, 'localnodes_newsletter'));
  }

  /**
   * The hash is checked before any account is loaded.
   */
  public function testHashIsCheckedBeforeAnyAccountLoad(): void {
    $member = $this->member('a');
    $uid = (int) $member->id();

    $never = $this->createMock(EntityTypeManagerInterface::class);
    $never->expects($this->never())->method('getStorage');
    $controller = new NewsletterStopController($this->mailer(), $never);
    $request = Request::create('/newsletters/stop/' . $uid . '/wrong', 'POST', ['List-Unsubscribe' => 'One-Click']);
    try {
      $controller->page($request, $uid, 'wrong-hash-for-this-member');
      $this->fail('A wrong hash was answered.');
    }
    catch (NotFoundHttpException) {
      // Expected, with no storage touched.
    }

    // Control: with the valid hash the account is loaded through the manager.
    $hash = $this->mailer()->stopHash($uid);
    $loads = $this->createMock(EntityTypeManagerInterface::class);
    $loads->expects($this->atLeastOnce())->method('getStorage')->with('user')
      ->willReturn($this->container->get('entity_type.manager')->getStorage('user'));
    $controller = new NewsletterStopController($this->mailer(), $loads);
    $request = Request::create('/newsletters/stop/' . $uid . '/' . $hash, 'POST', ['List-Unsubscribe' => 'One-Click']);
    $controller->page($request, $uid, $hash);
    $this->assertSame('none', $this->setting($member, 'localnodes_newsletter'));
  }

  /**
   * A password reset or a new address keeps the link working (P3).
   */
  public function testLinkSurvivesPasswordAndAddressChange(): void {
    $member = $this->member('a');
    $path = $this->linkPath($member);

    $member->setPassword('a-new-password-for-this-test-only');
    $member->setEmail('member-a-new@mail.localnodes.xyz');
    $member->save();

    $response = $this->post($path);
    $this->assertSame(200, $response->getStatusCode());
    $this->assertSame('none', $this->setting($member, 'localnodes_newsletter'));
  }

  /**
   * Both pages name the site, never the member, in plain words.
   */
  public function testPagesNameTheSiteNotTheMember(): void {
    $member = $this->member('a');
    $path = $this->linkPath($member);

    $ask = $this->get($path);
    $done = $this->post($path);
    $this->assertSame(200, $ask->getStatusCode());
    $this->assertSame(200, $done->getStatusCode());

    $pages = [
      'question page' => [$this->pageText($ask), [
        'Stop getting newsletters from the organizers of ' . self::SITE_NAME . '?',
        'Other emails from the site, such as replies and group updates, do not change.',
      ]],
      'done page' => [$this->pageText($done), [
        'Done. You will not get newsletters from ' . self::SITE_NAME . ' any more.',
        'Other emails from the site have not changed. To get newsletters again, sign in and choose Newsletters from the site organizers in your email settings.',
      ]],
    ];
    foreach ($pages as $label => [$text, $lines]) {
      foreach ($lines as $line) {
        $this->assertStringContainsString($line, $text, $label);
      }
      $this->assertStringNotContainsString($member->getAccountName(), $text, "$label: no member name.");
      $this->assertStringNotContainsString((string) $member->getEmail(), $text, "$label: no member address.");
      $this->assertNoPlaceOrCryptoWord($text, $label);
    }

    // The complete bodies, markup, attributes and scripts included, carry
    // nothing of the member's but the link's own path (review H3): not their
    // address in any form, not their name, not a link to their account. A
    // 404 for their account says no more. The question page differs from
    // another member's only by that path.
    $wrong = '/newsletters/stop/' . $member->id() . '/not-the-right-hash_0123456789abcdefghijklmn';
    $not_found = $this->post($wrong);
    $this->assertSame(404, $not_found->getStatusCode());
    $raw = [
      'question page' => $this->withoutPath((string) $ask->getContent(), $path),
      'done page' => $this->withoutPath((string) $done->getContent(), $path),
      '404 page' => $this->withoutPath((string) $not_found->getContent(), $wrong),
    ];
    $mail = (string) $member->getEmail();
    $details = [
      'address' => $mail,
      'address, url-encoded' => rawurlencode($mail),
      'address, escaped' => htmlspecialchars($mail, ENT_QUOTES),
      'address, @ as entity' => str_replace('@', '&#64;', $mail),
      'address, local part' => strstr($mail, '@', TRUE),
      'account name' => $member->getAccountName(),
      'display name' => $member->getDisplayName(),
      'account link' => '/user/' . $member->id(),
    ];
    foreach ($raw as $label => $body) {
      $this->assertNotSame('', $body, $label);
      foreach ($details as $what => $detail) {
        $this->assertStringNotContainsStringIgnoringCase($detail, $body, "$label (raw body): no member $what.");
      }
    }
    $other = $this->member('other');
    $other_path = $this->linkPath($other);
    $this->assertSame(
      $this->withoutPath((string) $this->get($other_path)->getContent(), $other_path),
      $raw['question page'],
      "The question page is the same for another member, but for the link's path.",
    );

    // The footer line of a newsletter says no such word either. It goes to a
    // second member: the first one has just stopped newsletters.
    $this->assertTrue($this->mailer()->send($this->member('b'), 'News', '<p>Hello</p>', NULL));
    $email = $this->readMail();
    $footer = $this->fold(html_entity_decode(strip_tags((string) $email->getHtmlBody()), ENT_QUOTES));
    $this->assertStringContainsString('You get this newsletter because you are a member of ' . self::SITE_NAME . '.', $footer);
    $this->assertNoPlaceOrCryptoWord($footer, 'footer line');
  }

  /**
   * Without the broadcast service, stop() refuses and writes nothing (P9).
   */
  public function testStopRefusesWithoutTheBroadcastService(): void {
    $member = $this->member('a');
    $mailer = new NewsletterMailer(
      $this->container->get('entity_type.manager'),
      $this->container->get('email_factory'),
      NULL,
      $this->container->get('renderer'),
      $this->container->get('private_key'),
      $this->container->get('config.factory'),
      $this->container->get('logger.factory'),
    );
    try {
      $mailer->stop($member);
      $this->fail('stop() answered without the broadcast service.');
    }
    catch (\LogicException) {
      // Expected.
    }
    $rows = (int) $this->container->get('database')->select('user_email_send')
      ->condition('uid', $member->id())->countQuery()->execute()->fetchField();
    $this->assertSame(0, $rows, 'No setting was written.');
  }

  /**
   * Open Social's activity mail settings table, from its own definition.
   *
   * activity_send is not enabled here (its dependencies are the whole
   * profile), so its table is made from activity_send_schema().
   */
  private function createActivitySendTable(): void {
    require_once $this->root . '/profiles/contrib/social/modules/custom/activity_send/activity_send.install';
    $this->container->get('database')->schema()->createTable('user_activity_send', activity_send_schema()['user_activity_send']);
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
      $stored[$table] = [];
      if (!$database->schema()->tableExists($table)) {
        continue;
      }
      foreach ($database->select($table, 't')->fields('t', $fields)->execute()->fetchAll(\PDO::FETCH_NUM) as $row) {
        $value = (string) array_pop($row);
        $stored[$table][implode('|', $row)] = $value;
      }
      ksort($stored[$table]);
    }
    return $stored;
  }

  /**
   * An active member with a real address.
   */
  private function member(string $suffix): UserInterface {
    $account = User::create([
      'name' => 'newsletter-member-' . $suffix,
      'mail' => 'newsletter-member-' . $suffix . '@mail.localnodes.xyz',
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
   * The broadcast settings service.
   */
  private function broadcast(): SocialEmailBroadcast {
    return $this->container->get(SocialEmailBroadcast::class);
  }

  /**
   * The member's stop link, path only.
   */
  private function linkPath(UserInterface $member): string {
    $url = (string) $this->mailer()->stopUrl((int) $member->id());
    $path = (string) parse_url($url, PHP_URL_PATH);
    $this->assertMatchesRegularExpression('#^/newsletters/stop/' . $member->id() . '/[A-Za-z0-9_-]+$#', $path);
    return $path;
  }

  /**
   * One of the member's settings, read fresh.
   */
  private function setting(UserInterface $member, string $name): string {
    return $this->broadcast()->getBulkEmailUserSetting($member, $name);
  }

  /**
   * An anonymous POST, by default the one-click body, urlencoded.
   */
  private function post(string $path, array $body = ['List-Unsubscribe' => 'One-Click'], string $type = 'application/x-www-form-urlencoded'): Response {
    $request = Request::create($path, 'POST', $body, [], [], ['CONTENT_TYPE' => $type]);
    return $this->container->get('http_kernel')->handle($request);
  }

  /**
   * An anonymous GET.
   */
  private function get(string $path): Response {
    return $this->container->get('http_kernel')->handle(Request::create($path));
  }

  /**
   * The page's text without scripts and styles, spaces folded.
   */
  private function pageText(Response $response): string {
    $html = preg_replace('#<(script|style)\b[^>]*>.*?</\1>#is', '', (string) $response->getContent());
    return $this->fold(html_entity_decode(strip_tags((string) $html), ENT_QUOTES));
  }

  /**
   * A 404 body with the requested path taken out, so bodies can be compared.
   */
  private function withoutPath(string $body, string $path): string {
    return str_replace([$path, ltrim($path, '/'), str_replace('/', '\/', $path), str_replace('/', '\/', ltrim($path, '/'))], '{path}', $body);
  }

  /**
   * Fails on a place word or a crypto word (GuidePageTest's two patterns).
   */
  private function assertNoPlaceOrCryptoWord(string $text, string $label): void {
    $place = '/\b(your town|your area|local residents|near you|neighbou?rs)\b/i';
    $crypto = '/\b(wallet|token|gas|chain|crypto)/i';
    $this->assertSame(0, preg_match($place, $text), "$label: no place word.");
    $this->assertSame(0, preg_match($crypto, $text), "$label: no crypto word.");
  }

  /**
   * Folds runs of white space into one space.
   */
  private function fold(string $text): string {
    return trim((string) preg_replace('/\s+/u', ' ', $text));
  }

  /**
   * An XPath over an HTML page.
   */
  private function xpathOf(string $html): \DOMXPath {
    $dom = new \DOMDocument();
    @$dom->loadHTML($html);
    return new \DOMXPath($dom);
  }

}
