<?php

declare(strict_types=1);

namespace Drupal\Tests\group_agreements\Functional;

use Behat\Mink\Element\NodeElement;
use Drupal\group\Entity\GroupInterface;
use Drupal\group_agreements\Entity\GroupRules;
use Drupal\Tests\BrowserTestBase;
use Drupal\Tests\localnodes_platform\Traits\RecipeSiteTrait;
use Drupal\user\UserInterface;

/**
 * The rules page in stock cards, with its lead-in line.
 *
 * The site is built the way the entrypoint builds a meetup site, then the
 * checks go through the module's own pages:
 *  - the rules' name, the lead-in line, the rules text, the "Published" line
 *    and, while unaccepted, the accept form sit in one stock card, and the
 *    line names the group as plain text;
 *  - in the changed state "What changed" and the agreement line come before
 *    the lead-in;
 *  - after accepting, the welcome sits in a second card of its own, and with
 *    no welcome there is no empty card;
 *  - the rules' name and the welcome's title are stock card titles, the first
 *    child of their card; the "Published" line and the panel's accepted line
 *    are stock hints;
 *  - the rules' name is bold, and escaped, in the accepted message, the
 *    changed-rules line and the prompt;
 *  - the member's earlier-acceptance line is a stock information message;
 *  - the "Your acceptance" panel has the stock card block inside its block.
 *
 * @group group_agreements
 * @group phase22_functional
 */
final class RulesPageCardsTest extends BrowserTestBase {

  use RecipeSiteTrait;

  /**
   * A group name that would show as markup if it were not escaped.
   */
  private const GROUP = 'Corner & <b>garden</b>';

  /**
   * The organiser's note, with markup that must show as text.
   */
  private const NOTE = 'Agreed at a <b>meetup</b> & cake.';

  /**
   * The line under the welcome's title.
   */
  private const WELCOME_LINE = "Tell us what you're curious about, or just say hello.";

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
   * {@inheritdoc}
   */
  protected function setUp(): void {
    ob_start();
    try {
      parent::setUp();
    }
    finally {
      ob_end_clean();
    }
    $this->installPlatformAsTheEntrypointDoes();
    $this->applyRecipeAsTheEntrypointDoes('localnodes_meetup');
    $this->assertTrue($this->container->get('module_handler')->moduleExists('group_agreements'), 'group_agreements is on after the meetup recipe.');
  }

  /**
   * A new member reads the rules in one card, the lead-in under the name.
   */
  public function testRulesSitInOneCardWithTheLeadIn(): void {
    [$organiser, $member, $group] = $this->makeGroup();
    $this->publish($group, $organiser, 'Shared care — first');
    $this->drupalLogin($member);
    $this->drupalGet('/group/' . $group->id() . '/rules');
    $this->assertSession()->statusCodeEquals(200);

    $blocks = $this->cardBlocksInContent();
    $this->assertCount(1, $blocks, 'The main column holds one card block.');
    $cards = $this->cardsInContent();
    $this->assertCount(1, $cards, 'The main column holds one card.');
    $this->assertCardTitle($cards[0], 'h2', 'Shared care — first');
    $this->assertNull($blocks[0]->find('css', 'h2'), 'The name is the card title, not a heading inside the card block.');
    $text = $cards[0]->getText();
    $lead_in = 'These are the rules for taking part in ' . self::GROUP . '.';
    $name_at = strpos($text, 'Shared care — first');
    $lead_at = strpos($text, $lead_in);
    $body_at = strpos($text, 'Give everyone time to speak.');
    $published_at = strpos($text, 'Published');
    $agreed_at = strpos($text, 'How the group agreed');
    $box_at = strpos($text, 'I agree to the group rules');
    foreach (['name' => $name_at, 'Published date' => $published_at, 'agreement note' => $agreed_at, 'lead-in' => $lead_at, 'rules text' => $body_at, 'agree box' => $box_at] as $what => $at) {
      $this->assertNotFalse($at, "The card holds the $what.");
    }
    $this->assertLessThan($published_at, $name_at, 'The name comes before the Published date.');
    $this->assertLessThan($agreed_at, $published_at, 'The Published date comes before the agreement note.');
    $this->assertLessThan($lead_at, $agreed_at, 'The agreement note comes before the lead-in.');
    $this->assertLessThan($body_at, $lead_at, 'The lead-in comes before the rules text.');
    $this->assertLessThan($box_at, $body_at, 'The rules text comes before the agree box.');

    // The date and the note are one stock hint list, first in the card block:
    // each label is a term and the organiser's words its description.
    $meta = $this->getSession()->getPage()->findAll('xpath', '//*[' . $this->hasClass('card__block') . ']/*[1][self::dl]');
    $this->assertCount(1, $meta, 'The card block opens with one description list.');
    $this->assertStringContainsString('help-block', (string) $meta[0]->getAttribute('class'), 'The list is a stock hint.');
    $children = $meta[0]->findAll('xpath', './*');
    $this->assertSame(['dt', 'dd', 'dt', 'dd'], array_map(fn ($child) => $child->getTagName(), $children), 'The list holds exactly two labelled facts.');
    $this->assertSame('Published', trim($children[0]->getText()), 'The first label is Published.');
    $this->assertMatchesRegularExpression('/^[A-Z][a-z]+ \d{1,2}, \d{4}, /', trim($children[1]->getText()), 'The date reads as a date.');
    $this->assertSame('How the group agreed', trim($children[2]->getText()), 'The second label is how the group agreed.');
    // The note is the organiser's words alone, and markup typed into it is text.
    $this->assertSame(self::NOTE, trim($children[3]->getText()), 'The note is the organiser\'s words alone.');
    $this->assertSame([], $children[3]->findAll('xpath', './*'), 'The note holds no markup.');
    $this->assertStringNotContainsString('<b>meetup</b>', $this->getSession()->getPage()->getContent());
    $this->assertNull($this->getSession()->getPage()->find('xpath', '//*[' . $this->hasClass('card__block') . ']/p[starts-with(normalize-space(.), "Published") or starts-with(normalize-space(.), "How the group agreed")]'), 'No old Published or agreement line is left in the card.');

    // The name is plain text: no markup of the group's name in the response.
    $this->assertStringNotContainsString('<b>garden</b>', $this->getSession()->getPage()->getContent());
    $this->assertStringContainsString('Corner &amp; &lt;b&gt;garden&lt;/b&gt;.', $this->getSession()->getPage()->getContent());
  }

  /**
   * In the changed state the note sits under the name, then what changed.
   */
  public function testChangedRulesKeepTheLeadInUnderWhatChanged(): void {
    [$organiser, $member, $group] = $this->makeGroup();
    $first = $this->publish($group, $organiser, 'Shared care — first');
    $this->container->get('group_agreements.repository')->accept($first, $member);
    $this->publish($group, $organiser, 'Shared care — second', 'Added a line about sharing.');
    $this->drupalLogin($member);
    $this->drupalGet('/group/' . $group->id() . '/rules');
    $this->assertSession()->statusCodeEquals(200);

    $blocks = $this->cardBlocksInContent();
    $this->assertCount(1, $blocks, 'The main column holds one card block.');
    $cards = $this->cardsInContent();
    $this->assertCount(1, $cards, 'The main column holds one card.');
    $this->assertCardTitle($cards[0], 'h2', 'Shared care — second');
    $text = $cards[0]->getText();
    $positions = [];
    foreach ([
      'name' => 'Shared care — second',
      'what changed' => 'What changed',
      'change' => 'Added a line about sharing.',
      'agreement' => 'How the group agreed',
      'lead-in' => 'These are the rules for taking part in ' . self::GROUP . '.',
      'rules text' => 'Give everyone time to speak.',
    ] as $what => $needle) {
      $positions[$what] = strpos($text, $needle);
      $this->assertNotFalse($positions[$what], "The card holds the $what.");
    }
    // The facts list opens the card block, before "What changed".
    $first = $blocks[0]->findAll('xpath', './*');
    $this->assertSame('dl', $first[0]->getTagName(), 'The card block opens with the facts list.');
    $this->assertSame(['h3', 'p'], [$first[1]->getTagName(), $first[2]->getTagName()], 'What changed and its words follow the list.');
    $this->assertSame('What changed', trim($first[1]->getText()));
    $this->assertSame(['dt', 'dd', 'dt', 'dd'], array_map(fn ($child) => $child->getTagName(), $first[0]->findAll('xpath', './*')), 'The list holds exactly two labelled facts.');
    $this->assertLessThan($positions['agreement'], $positions['name'], 'The name comes before the agreement note.');
    $this->assertLessThan($positions['what changed'], $positions['agreement'], 'The agreement note comes before What changed.');
    $this->assertLessThan($positions['lead-in'], $positions['change'], 'What changed comes before the lead-in.');
    $this->assertLessThan($positions['rules text'], $positions['lead-in'], 'The lead-in comes before the rules text.');
  }

  /**
   * After accepting, the welcome has its own card below the rules card.
   */
  public function testWelcomeSitsInItsOwnCard(): void {
    [$organiser, $member, $group] = $this->makeGroup();
    $this->publish($group, $organiser, 'Shared care — first');
    $welcome = $this->container->get('localnodes_group_seeds.welcome')->welcomeFor($group);
    $this->assertNotNull($welcome, 'The group got its welcome from the seed.');
    $rules_path = '/group/' . $group->id() . '/rules';
    $session = $this->assertSession();

    // Before accepting: the rules card alone, the accept box inside it.
    $this->drupalLogin($member);
    $this->drupalGet($rules_path);
    $this->assertCount(1, $this->cardsInContent(), 'Before accepting there is one card.');
    $session->pageTextNotContains('Open welcome discussion');

    // After accepting: two cards, the welcome in the second.
    $this->submitForm(['I agree to the group rules' => TRUE], 'Accept rules');
    $session->addressEquals($rules_path);
    $cards = $this->cardsInContent();
    $this->assertCount(2, $cards, 'After accepting there are two cards.');
    $this->assertStringContainsString('Shared care — first', $cards[0]->getText());
    $this->assertStringNotContainsString('I agree to the group rules', $cards[0]->getText());
    $this->assertStringNotContainsString('Open welcome discussion', $cards[0]->getText());
    $second = $cards[1]->getText();
    $this->assertStringContainsString('Say Hello', $second);
    $this->assertStringContainsString(self::WELCOME_LINE, $second);
    $this->assertStringContainsString('Open welcome discussion', $second);
    $this->assertStringNotContainsString('Shared care — first', $second);
    $this->assertNotNull($cards[1]->find('css', '.card__block'), 'The welcome card holds a card block.');
    $this->assertCardTitle($cards[1], 'h3', 'Say Hello');

    // Once the welcome is deleted, no empty card is left.
    $welcome->delete();
    $this->drupalGet($rules_path);
    $this->assertCount(1, $this->cardsInContent(), 'With no welcome there is one card.');
    $session->linkNotExists('Open welcome discussion');
  }

  /**
   * The earlier-acceptance line is the stock information message.
   */
  public function testEarlierAcceptanceIsAnInformationMessage(): void {
    [$organiser, $member, $group] = $this->makeGroup();
    $first = $this->publish($group, $organiser, 'Shared care — first');
    $this->container->get('group_agreements.repository')->accept($first, $member);
    $this->publish($group, $organiser, 'Shared care — second', 'Added a line about sharing.');
    $this->drupalLogin($member);
    $this->drupalGet('/group/' . $group->id() . '/rules');
    $this->assertSession()->statusCodeEquals(200);

    $line = 'You accepted Shared care — first. Please read and accept Shared care — second.';
    $page = $this->getSession()->getPage();
    $info = $page->findAll('xpath', '//*[' . $this->hasClass('region--content') . ']//*[' . $this->hasClass('alert-info') . '][contains(normalize-space(.), "' . $line . '")]');
    $this->assertCount(1, $info, 'The line is inside one information message.');
    $success = $page->findAll('xpath', '//*[' . $this->hasClass('alert-success') . '][contains(normalize-space(.), "' . $line . '")]');
    $this->assertCount(0, $success, 'No success message holds the line.');
  }

  /**
   * The "Your acceptance" panel has the stock card block inside its block.
   */
  public function testYourAcceptanceHasTheCardBlock(): void {
    [$organiser, $member, $group] = $this->makeGroup();
    $first = $this->publish($group, $organiser, 'Shared care — first');
    $this->drupalLogin($member);
    $this->drupalGet('/group/' . $group->id() . '/rules');
    $session = $this->assertSession();
    $panel = '[id="block-socialblue-group-agreements-acceptance"]';

    // Not accepted yet: heading and the state line in the card block.
    $block = $session->elementExists('css', $panel . ' .card__block');
    $this->assertStringContainsString('Your acceptance', $block->getText());
    $this->assertStringContainsString("You haven't accepted these rules.", $block->getText());

    // Accepted: heading, the record and the state line in the card block.
    $this->container->get('group_agreements.repository')->accept($first, $member);
    $this->drupalGet('/group/' . $group->id() . '/rules');
    $block = $session->elementExists('css', $panel . ' .card__block');
    $text = $block->getText();
    $this->assertStringContainsString('Your acceptance', $text);
    $this->assertStringContainsString('Accepted on', $text);
    $this->assertStringContainsString("You can read your acceptance here. Organisers can read the group's list.", $text);
    $line = $block->findAll('xpath', "//p[starts-with(normalize-space(.), 'You can read your acceptance here.')]");
    $this->assertCount(1, $line, 'One accepted-state line.');
    $this->assertStringContainsString('help-block', (string) $line[0]->getAttribute('class'), 'The accepted-state line is a stock hint.');
  }

  /**
   * The rules' name is bold, and still escaped, in the three messages.
   */
  public function testTheRulesNameIsBoldAndEscapedInTheMessages(): void {
    [$organiser, $member, $group] = $this->makeGroup();
    $session = $this->assertSession();
    $stream = '/group/' . $group->id() . '/stream';
    $prompt = '[id="block-socialblue-group-agreements-prompt"]';
    $repository = $this->container->get('group_agreements.repository');

    // A member who never accepted: the prompt's first wording.
    $first = $this->publish($group, $organiser, 'Shared <b>care</b> — first');
    $this->drupalLogin($member);
    $this->drupalGet($stream);
    $session->statusCodeEquals(200);
    $html = $session->elementExists('css', $prompt)->getHtml();
    $this->assertStringContainsString('Please read and accept <strong>Shared &lt;b&gt;care&lt;/b&gt; — first</strong>.', $html);
    $this->assertStringNotContainsString('<b>care</b>', $html);

    // After accepting, the accepted message holds the name in bold.
    $this->drupalGet('/group/' . $group->id() . '/rules');
    $this->submitForm(['I agree to the group rules' => TRUE], 'Accept rules');
    $this->assertNotNull($repository->acceptanceOf($first, $member));
    $session->responseContains('You accepted <strong>Shared &lt;b&gt;care&lt;/b&gt; — first</strong>.');

    // New rules: the prompt's changed wording and the rules page's line.
    $this->publish($group, $organiser, 'Shared <i>care</i> — second', 'Added a line about sharing.');
    $this->drupalGet($stream);
    $html = $session->elementExists('css', $prompt)->getHtml();
    $this->assertStringContainsString('The group rules have changed. Please read and accept <strong>Shared &lt;i&gt;care&lt;/i&gt; — second</strong>.', $html);
    $this->assertStringNotContainsString('<i>care</i>', $html);
    $this->drupalGet('/group/' . $group->id() . '/rules');
    $session->responseContains('You accepted Shared &lt;b&gt;care&lt;/b&gt; — first. Please read and accept <strong>Shared &lt;i&gt;care&lt;/i&gt; — second</strong>.');
    $session->responseNotContains('<i>care</i>');
  }

  /**
   * A card's title is its first child, before the card block.
   *
   * @param \Behat\Mink\Element\NodeElement $card
   *   The card.
   * @param string $tag
   *   The heading element the title is.
   * @param string $text
   *   The title's text.
   */
  private function assertCardTitle(NodeElement $card, string $tag, string $text): void {
    $first = $card->find('xpath', './*[1]');
    $this->assertNotNull($first, 'The card has a first child.');
    $this->assertSame($tag, $first->getTagName(), 'The card starts with its title.');
    $this->assertContains('card__title', explode(' ', (string) $first->getAttribute('class')), 'The title carries the stock card-title class.');
    $this->assertSame($text, trim($first->getText()));
    $second = $card->find('xpath', './*[2]');
    $this->assertNotNull($second);
    $this->assertContains('card__block', explode(' ', (string) $second->getAttribute('class')), 'The card block follows the title.');
  }

  /**
   * The card blocks of the main column that sit inside a stock card.
   *
   * @return \Behat\Mink\Element\NodeElement[]
   *   The elements.
   */
  private function cardBlocksInContent(): array {
    return $this->getSession()->getPage()->findAll('xpath', '//*[' . $this->hasClass('region--content') . ']//*[' . $this->hasClass('card') . ']//*[' . $this->hasClass('card__block') . ']');
  }

  /**
   * The stock cards of the main column.
   *
   * @return \Behat\Mink\Element\NodeElement[]
   *   The elements, in page order.
   */
  private function cardsInContent(): array {
    return $this->getSession()->getPage()->findAll('xpath', '//*[' . $this->hasClass('region--content') . ']//*[' . $this->hasClass('card') . ']');
  }

  /**
   * An XPath test for one class of an element.
   */
  private function hasClass(string $name): string {
    return 'contains(concat(" ", normalize-space(@class), " "), " ' . $name . ' ")';
  }

  /**
   * An organiser, a member and an open group the member has joined.
   *
   * @return array{0: \Drupal\user\UserInterface, 1: \Drupal\user\UserInterface, 2: \Drupal\group\Entity\GroupInterface}
   *   The organiser, the member and the group.
   */
  private function makeGroup(): array {
    $organiser = $this->createVerifiedMember('rules_organiser');
    $member = $this->createVerifiedMember('rules_member');
    $group = $this->createPublicGroup(self::GROUP, $organiser, $member);
    return [$organiser, $member, $group];
  }

  /**
   * Publishes a revision through the repository as the organiser.
   */
  private function publish(GroupInterface $group, UserInterface $organiser, string $name, ?string $change = NULL): GroupRules {
    return $this->container->get('group_agreements.repository')->publish(
      $group,
      $organiser,
      $name,
      "Give everyone time to speak.\n\nAsk before sharing another person's words outside the group.",
      self::NOTE,
      $change,
    );
  }

}
