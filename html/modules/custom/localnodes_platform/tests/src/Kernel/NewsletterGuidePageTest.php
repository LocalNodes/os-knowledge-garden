<?php

declare(strict_types=1);

namespace Drupal\Tests\localnodes_platform\Kernel;

use Drupal\Core\Form\FormState;
use Drupal\KernelTests\KernelTestBase;
use Drupal\localnodes_platform\Controller\NewsletterGuideController;
use Drupal\localnodes_platform\Plugin\Action\NewsletterSendEmail;
use Drupal\user\Entity\Role;
use Drupal\user\Entity\User;
use Symfony\Component\HttpFoundation\Request;

/**
 * The newsletter help page at /guide/newsletter and the send form's line (22.2-27).
 *
 * Proves the page is signed-in only, that its words are the working words of
 * the plan (newsletter D2, D11), word for word, that "people list" is plain
 * text when the people list's route is missing, that no line says a place
 * word or a crypto word, and that the people list's Send email form carries
 * the forwarding line and a link to this page. /guide and GuidePageTest stay
 * as they are (P6).
 *
 * @group localnodes_platform
 */
final class NewsletterGuidePageTest extends KernelTestBase {

  /**
   * {@inheritdoc}
   */
  protected static $modules = ['system', 'user', 'filter', 'field', 'localnodes_platform'];

  /**
   * {@inheritdoc}
   */
  protected $strictConfigSchema = FALSE;

  /**
   * The intro line.
   */
  private const INTRO = 'A newsletter is an email from you to every member of the community.';

  /**
   * The four section headings, in order.
   */
  private const HEADINGS = ['Send it', 'Who gets it', 'What not to put in it', 'How members stop newsletters'];

  /**
   * The numbered steps under "Send it".
   */
  private const STEPS = [
    'Open the people list.',
    'Select every member on the list. If it has more than one page, also tick Select / deselect all results.',
    'Under Action, choose Send email, then choose Apply to selected items.',
    'Write a subject and your message, then choose Send email. The emails go out in the background over the next few minutes.',
  ];

  /**
   * The body of each section after the first.
   */
  private const BODIES = [
    'Who gets it' => 'Every member who has not turned off newsletters in their email settings. Blocked accounts never get it. After you send, the page tells you how many members were left out.',
    'What not to put in it' => "Everyone on the list gets this, and it can be forwarded. Do not paste anything from a private group: its posts, events, polls, files or member names. Do not include anyone's email address.",
    'How members stop newsletters' => 'Each newsletter ends with a Stop newsletters link. One click stops newsletters for that member and changes none of their other emails. They can turn newsletters back on in their email settings.',
  ];

  /**
   * The send form's line.
   */
  private const SEND_FORM_LINE = 'Everyone on the list gets this, and it can be forwarded. Do not paste anything from a private group.';

  /**
   * {@inheritdoc}
   */
  protected function setUp(): void {
    parent::setUp();
    $this->installConfig(['system', 'user', 'filter']);
    $this->installEntitySchema('user');
    $this->container->get('theme_installer')->install(['localnodes_stock_email_test']);
    $this->config('system.theme')->set('default', 'localnodes_stock_email_test')->save();
    // Anonymous (uid 0) and a reserved uid 1 so later users are plain.
    User::create(['uid' => 1, 'name' => 'root-reserved', 'status' => 1])->save();
    $this->container->get('router.builder')->rebuild();
  }

  /**
   * An anonymous visitor is denied, even where visitors may see content.
   */
  public function testAnonymousVisitorIsDenied(): void {
    Role::load('anonymous')->grantPermission('access content')->save();
    $anonymous = $this->container->get('current_user');
    $this->assertTrue($anonymous->isAnonymous());
    $result = $this->container->get('access_manager')->checkNamedRoute('localnodes_platform.newsletter_guide', [], $anonymous, TRUE);
    $this->assertFalse($result->isAllowed());
  }

  /**
   * A signed-in member with "access content" may open it.
   */
  public function testSignedInMemberGetsAccess(): void {
    $result = $this->container->get('access_manager')->checkNamedRoute('localnodes_platform.newsletter_guide', [], $this->member(), TRUE);
    $this->assertTrue($result->isAllowed());
  }

  /**
   * A signed-in member without "access content" is denied.
   */
  public function testSignedInMemberWithoutAccessContentIsDenied(): void {
    $user = User::create(['name' => 'no-content', 'mail' => 'no-content@example.invalid', 'status' => 1]);
    $user->save();
    $result = $this->container->get('access_manager')->checkNamedRoute('localnodes_platform.newsletter_guide', [], $user, TRUE);
    $this->assertFalse($result->isAllowed());
  }

  /**
   * A real request answers 200 under the page's title.
   */
  public function testRequestAnswers200WithItsTitle(): void {
    $this->container->get('current_user')->setAccount($this->member());
    $request = Request::create('/guide/newsletter');
    $response = $this->container->get('http_kernel')->handle($request);
    $this->assertSame(200, $response->getStatusCode());
    $this->assertStringContainsString(self::INTRO, (string) $response->getContent());
    $route = $this->container->get('router.route_provider')->getRouteByName('localnodes_platform.newsletter_guide');
    $this->assertSame('How to send a newsletter', (string) $this->container->get('title_resolver')->getTitle($request, $route));
  }

  /**
   * The intro, the four sections and the numbered steps, word for word.
   */
  public function testWordsAndSections(): void {
    $html = $this->renderGuide();
    $xpath = $this->xpathOf($html);

    $this->assertSame(0, $xpath->query('//h1')->length, 'The page title is the only h1.');
    $headings = [];
    foreach ($xpath->query('//h2') as $h2) {
      $headings[] = $this->fold($h2->textContent);
    }
    $this->assertSame(self::HEADINGS, $headings);

    $paragraphs = [];
    foreach ($xpath->query('//p') as $p) {
      $paragraphs[] = $this->fold($p->textContent);
    }
    $this->assertSame(self::INTRO, $paragraphs[0] ?? NULL, 'The intro comes first.');
    foreach (self::BODIES as $heading => $body) {
      $following = $xpath->query('//h2[normalize-space(.)="' . $heading . '"]/following-sibling::p[1]');
      $this->assertSame(1, $following->length, "$heading has a paragraph.");
      $this->assertSame($body, $this->fold($following->item(0)->textContent));
    }

    $this->assertSame(1, $xpath->query('//ol')->length, 'One numbered list.');
    $this->assertSame(1, $xpath->query('//h2[normalize-space(.)="Send it"]/following-sibling::ol[1]')->length, 'The list is under Send it.');
    $steps = [];
    foreach ($xpath->query('//ol/li') as $li) {
      $steps[] = $this->fold($li->textContent);
    }
    $this->assertSame(self::STEPS, $steps);
  }

  /**
   * Without the people list's route, "people list" is plain text.
   */
  public function testPeopleListIsPlainTextWithoutItsRoute(): void {
    $html = $this->renderGuide();
    $this->assertStringContainsString('Open the people list.', $this->fold(strip_tags($html)));
    $this->assertSame(0, $this->xpathOf($html)->query('//a')->length, 'No link on the page.');
  }

  /**
   * No line of the page says a place word or a crypto word (GuidePageTest's lists).
   */
  public function testNoPlaceWordsAndNoCryptoWords(): void {
    $text = $this->fold(strip_tags($this->renderGuide()));
    $this->assertSame(0, preg_match('/\b(your town|your area|local residents|near you|neighbou?rs)\b/i', $text), 'No place word.');
    $this->assertSame(0, preg_match('/\b(wallet|token|gas|chain|crypto)/i', $text), 'No crypto word.');
  }

  /**
   * The people list's Send email form says the newsletter can be forwarded and links this page.
   */
  public function testSendFormCarriesTheLineAndTheHelpLink(): void {
    $action = NewsletterSendEmail::create($this->container, [], 'social_user_send_email', [
      'id' => 'social_user_send_email',
      'label' => 'Send email',
      'type' => 'user',
      'provider' => 'social_user',
    ]);
    $context = ['selected_count' => 3];
    $action->setContext($context);
    $form_state = new FormState();
    $form_state->set('views_bulk_operations', ['list' => [[2], [3], [4]], 'exclude_mode' => FALSE, 'total_results' => 3]);
    $form = $action->buildConfigurationForm([], $form_state);

    $notes = array_filter($form, fn ($element) => is_array($element) && ($element['#weight'] ?? NULL) === -99);
    $this->assertCount(1, $notes, 'One element at weight -99.');
    $note = reset($notes);
    $html = (string) $this->container->get('renderer')->renderRoot($note);
    $text = $this->fold(html_entity_decode(strip_tags($html), ENT_QUOTES));
    $this->assertStringStartsWith(self::SEND_FORM_LINE, $text);
    $links = $this->xpathOf($html)->query('//a');
    $this->assertSame(1, $links->length, 'One link.');
    $link = $links->item(0);
    $this->assertSame('How to send a newsletter (opens in a new tab)', $this->fold($link->textContent));
    $this->assertMatchesRegularExpression('#/guide/newsletter$#', $link->getAttribute('href'));
    $this->assertSame('_blank', $link->getAttribute('target'));
    $this->assertSame('noopener', $link->getAttribute('rel'));
    $paragraphs = [];
    foreach ($this->xpathOf($html)->query('//p') as $p) {
      $paragraphs[] = $this->fold($p->textContent);
    }
    $this->assertSame([self::SEND_FORM_LINE, 'How to send a newsletter (opens in a new tab)'], $paragraphs, 'The line, then the link, and nothing else.');
  }

  /**
   * A member with "access content".
   */
  private function member(): User {
    Role::load('authenticated')->grantPermission('access content')->save();
    $user = User::create(['name' => 'guide-member', 'mail' => 'guide-member@example.invalid', 'status' => 1]);
    $user->save();
    return $user;
  }

  /**
   * Renders the controller's page and returns its HTML.
   */
  private function renderGuide(): string {
    $build = NewsletterGuideController::create($this->container)->page();
    return (string) $this->container->get('renderer')->renderRoot($build);
  }

  /**
   * An XPath over a fragment of HTML.
   */
  private function xpathOf(string $html): \DOMXPath {
    $dom = new \DOMDocument();
    @$dom->loadHTML('<?xml encoding="utf-8"?><body>' . $html . '</body>');
    return new \DOMXPath($dom);
  }

  /**
   * Folds whitespace so a copy line compares equal to rendered text.
   */
  private function fold(string $text): string {
    return trim((string) preg_replace('/\s+/', ' ', $text));
  }

}
