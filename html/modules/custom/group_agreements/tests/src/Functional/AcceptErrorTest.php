<?php

declare(strict_types=1);

namespace Drupal\Tests\group_agreements\Functional;

use Drupal\group\Entity\GroupInterface;
use Drupal\group_agreements\Entity\GroupRules;
use Drupal\Tests\BrowserTestBase;
use Drupal\Tests\localnodes_platform\Traits\RecipeSiteTrait;
use Drupal\user\UserInterface;

/**
 * How the accept form tells a member it did not save their acceptance.
 *
 * The site is built the way the entrypoint builds a meetup site, then the
 * checks go through the module's own rules page:
 *  - an unticked submit shows one top message, with the box's label as a link
 *    to the box, and one plain line directly under the box, above the "You're
 *    agreeing to ..." line and tied to the box for screen readers;
 *  - there is no "error has been found" summary and no bubble with a close
 *    mark;
 *  - the refusal for rules that changed while the member read takes the same
 *    two-line shape with its own words;
 *  - neither refusal saves anything;
 *  - "Accept rules" is the main button.
 *
 * @group group_agreements
 * @group phase22_functional
 */
final class AcceptErrorTest extends BrowserTestBase {

  use RecipeSiteTrait;

  /**
   * The id of the plain line under the box.
   */
  private const LINE_ID = 'group-agreements-accept-error';

  /**
   * The id of the "You're agreeing to ..." line.
   */
  private const HINT_ID = 'group-agreements-accept-hint';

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
   * An unticked accept shows one linked top message and one line under the box.
   */
  public function testUntickedAcceptShowsTheDrawnError(): void {
    [$organiser, $member, $group] = $this->makeGroup();
    $this->publish($group, $organiser, 'Shared care — first');
    $this->drupalLogin($member);
    $this->drupalGet('/group/' . $group->id() . '/rules');
    $this->submitForm([], 'Accept rules');

    $words = 'Agree to the group rules to save your acceptance.';
    $this->assertDrawnError($words);
    $this->assertSame([], $this->acceptanceRows($group), 'An unticked submit saves nothing.');
  }

  /**
   * Rules that changed while the member read take the same shape.
   */
  public function testRulesChangedWhileReadingTakesTheSameShape(): void {
    [$organiser, $member, $group] = $this->makeGroup();
    $this->publish($group, $organiser, 'Shared care — first');
    $this->drupalLogin($member);
    $this->drupalGet('/group/' . $group->id() . '/rules');
    $this->assertSession()->buttonExists('Accept rules');

    // The organiser publishes a second revision while the member reads.
    $this->publish($group, $organiser, 'Shared care — second', 'Added a line about sharing.');
    $this->submitForm(['I agree to the group rules' => TRUE], 'Accept rules');

    $words = 'The rules changed while you were reading. Please read the new rules.';
    $this->assertDrawnError($words);
    $this->assertSame([], $this->acceptanceRows($group), 'A refused submit saves nothing for either revision.');
  }

  /**
   * "Accept rules" is the main (filled) button.
   */
  public function testAcceptRulesIsTheMainButton(): void {
    [$organiser, $member, $group] = $this->makeGroup();
    $this->publish($group, $organiser, 'Shared care — first');
    $this->drupalLogin($member);
    $this->drupalGet('/group/' . $group->id() . '/rules');
    $button = $this->assertSession()->buttonExists('Accept rules');
    $this->assertStringContainsString('btn-primary', (string) $button->getAttribute('class'), 'Accept rules is the main button.');
  }

  /**
   * Checks the two lines of a refusal on the page the member got back.
   *
   * @param string $words
   *   The refusal's words.
   */
  private function assertDrawnError(string $words): void {
    $session = $this->assertSession();
    $page = $this->getSession()->getPage();

    // One top message: the box's label is a link to the box, then the words.
    $alerts = $page->findAll('css', '.alert-danger');
    $this->assertCount(1, $alerts, 'Exactly one element carries the error alert class.');
    $message = $alerts[0];
    $links = $message->findAll('css', 'a');
    $this->assertCount(1, $links, 'The top message holds one link.');
    $this->assertSame('I agree to the group rules', trim($links[0]->getText()));
    $this->assertSame('#edit-agree', $links[0]->getAttribute('href'), 'The link goes to the box.');
    // The stock status message carries its own close mark; the words are what
    // is left without it.
    $text = trim((string) preg_replace('/\s+/u', ' ', str_replace(['Error message', '×'], '', $message->getText())));
    $this->assertSame('I agree to the group rules: ' . $words, $text);
    $session->pageTextNotContains('error has been found');
    $session->pageTextNotContains('errors have been found');

    // One plain line under the box: its words, no button, no close mark, no
    // bubble from the form element.
    $session->elementsCount('css', '#' . self::LINE_ID, 1);
    $line = $session->elementExists('css', '#' . self::LINE_ID);
    $this->assertSame($words, trim($line->getText()));
    $this->assertNull($line->find('css', 'button'), 'The line has no button.');
    $this->assertNull($line->find('css', '.close'), 'The line has no close mark.');
    $session->elementNotExists('css', '.form-item--error-message');

    // The box points at both lines and is marked invalid.
    $box = $session->fieldExists('I agree to the group rules');
    $this->assertSame(self::LINE_ID . ' ' . self::HINT_ID, $box->getAttribute('aria-describedby'));
    $this->assertSame('true', $box->getAttribute('aria-invalid'));

    // Order in the page: the box, then the error line, then the hint line.
    $html = $page->getContent();
    $box_at = strpos($html, 'id="edit-agree"');
    $line_at = strpos($html, 'id="' . self::LINE_ID . '"');
    $hint_at = strpos($html, 'id="' . self::HINT_ID . '"');
    $this->assertNotFalse($box_at);
    $this->assertNotFalse($line_at);
    $this->assertNotFalse($hint_at);
    $this->assertLessThan($line_at, $box_at, 'The box comes before the error line.');
    $this->assertLessThan($hint_at, $line_at, 'The error line comes before the "You\'re agreeing to" line.');
    $session->elementsCount('css', '#' . self::HINT_ID, 1);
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
      'Agreed at a meetup.',
      $change,
    );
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
    $group = $this->createPublicGroup('Shared care circle', $organiser, $member);
    return [$organiser, $member, $group];
  }

  /**
   * The saved acceptances of a group.
   *
   * @return \Drupal\group_agreements\Entity\RulesAcceptance[]
   *   The acceptances.
   */
  private function acceptanceRows(GroupInterface $group): array {
    return $this->container->get('entity_type.manager')
      ->getStorage('group_agreements_acceptance')
      ->loadByProperties(['gid' => $group->id()]);
  }

}
