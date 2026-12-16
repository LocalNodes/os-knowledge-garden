<?php

declare(strict_types=1);

namespace Drupal\Tests\group_agreements\Functional;

use Drupal\group\Entity\GroupInterface;
use Drupal\group_agreements\Entity\GroupRules;
use Drupal\Tests\BrowserTestBase;
use Drupal\Tests\localnodes_platform\Traits\RecipeSiteTrait;
use Drupal\user\UserInterface;

/**
 * The organiser's publish form: one stock card, the drawn order and buttons.
 *
 * The site is built the way the entrypoint builds a meetup site, then the
 * checks go through the module's own pages:
 *  - the fields sit in one stock card headed "New rules", in the order how the
 *    group agreed, name, rules, and what changed (only for a later revision);
 *  - the sentence about acceptance comes after the fields, above the buttons;
 *  - the rules box sits in the wrapper that gives Open Social's taller box;
 *  - "Publish rules" is the main button, "Cancel" and "Back to rules" are
 *    plain bordered buttons that lead to the rules page;
 *  - a later revision still publishes, and still needs its "What changed".
 *
 * @group group_agreements
 * @group phase22_functional
 */
final class PublishFormLayoutTest extends BrowserTestBase {

  use RecipeSiteTrait;

  /**
   * The sentence the drawing puts after the fields.
   */
  private const SENTENCE = 'Publishing asks members to accept these rules. Earlier acceptances stay with the earlier rules.';

  /**
   * The one card of the form: a fieldset headed "New rules" by a card title.
   */
  private const FIELDSET = "//fieldset[contains(concat(' ', normalize-space(@class), ' '), ' card ')][legend[contains(concat(' ', normalize-space(@class), ' '), ' card__title ')]/span[normalize-space()='New rules']]";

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
   * The fields sit in the "New rules" card in the drawn order.
   */
  public function testNewRulesCardOrderAndSentence(): void {
    [$organiser, , $group] = $this->makeGroup();
    $this->publish($group, $organiser, 'Shared care — first');
    $this->drupalLogin($organiser);
    $this->drupalGet('/group/' . $group->id() . '/rules/publish');
    $session = $this->assertSession();
    $session->statusCodeEquals(200);

    $session->elementExists('xpath', self::FIELDSET);
    $cards = $this->xpath("//form//*[contains(concat(' ', normalize-space(@class), ' '), ' card ')]");
    $this->assertCount(1, $cards, 'The form holds one card and no card inside another.');
    $this->assertSame('fieldset', $cards[0]->getTagName(), 'The one card is the fieldset headed "New rules".');
    $this->assertSame(
      ['How the group agreed', 'Rules name', 'Rules', 'What changed'],
      $this->fieldLabels(),
      'The labels come in the drawn order inside the card.',
    );

    // The rules box carries the wrapper that gives Open Social's taller box.
    $session->elementExists('xpath', self::FIELDSET . "//*[contains(concat(' ', normalize-space(@class), ' '), ' field--widget-string-textarea ')]//textarea[@name='body']");

    // The sentence is outside the card's fieldset, after it and before the
    // main button.
    $session->elementNotExists('xpath', self::FIELDSET . "//p[contains(normalize-space(), 'Publishing asks members')]");
    $session->pageTextContains(self::SENTENCE);
    $html = $this->getSession()->getPage()->getContent();
    $fieldset_end = (int) strpos($html, '</fieldset>', (int) strpos($html, 'card__title'));
    $sentence = (int) strpos($html, self::SENTENCE);
    $button = (int) strpos($html, 'Publish rules', $sentence);
    $this->assertGreaterThan($fieldset_end, $sentence, 'The sentence comes after the fields.');
    $this->assertGreaterThan($sentence, $button, 'The main button comes after the sentence.');
  }

  /**
   * The first rules have no "What changed" in the card.
   */
  public function testFirstRulesHaveNoWhatChanged(): void {
    [$organiser, , $group] = $this->makeGroup();
    $this->drupalLogin($organiser);
    $this->drupalGet('/group/' . $group->id() . '/rules/publish');
    $session = $this->assertSession();
    $session->statusCodeEquals(200);
    $session->elementExists('xpath', self::FIELDSET);
    $this->assertSame(
      ['How the group agreed', 'Rules name', 'Rules'],
      $this->fieldLabels(),
      'With no rules yet the card has three fields.',
    );
    $session->fieldNotExists('What changed');
  }

  /**
   * A later revision still publishes with its line, and not without it.
   */
  public function testLaterRevisionStillPublishesAndNeedsWhatChanged(): void {
    [$organiser, , $group] = $this->makeGroup();
    $this->publish($group, $organiser, 'Shared care — first');
    $rules_path = '/group/' . $group->id() . '/rules';
    $this->drupalLogin($organiser);

    $this->drupalGet($rules_path . '/publish');
    $this->submitForm([
      'agreement_note' => 'Agreed at the second meetup.',
      'name' => 'Shared care — second',
      'body' => 'Give everyone time to speak, and keep it short.',
    ], 'Publish rules');
    $this->assertSession()->pageTextContains('Say what changed, so members can see it.');
    $this->assertCount(1, $this->rulesRows($group), 'Without the line nothing is saved.');

    $this->submitForm(['change_summary' => 'Kept it short.'], 'Publish rules');
    $this->assertSession()->addressEquals($rules_path);
    $this->assertCount(2, $this->rulesRows($group), 'With the line one new revision is saved.');
  }

  /**
   * "Publish rules" is the main button; "Cancel" is a bordered button.
   */
  public function testPublishAndCancelButtonKinds(): void {
    [$organiser, , $group] = $this->makeGroup();
    $this->publish($group, $organiser, 'Shared care — first');
    $this->drupalLogin($organiser);
    $rules_path = '/group/' . $group->id() . '/rules';
    $this->drupalGet($rules_path . '/publish');
    $session = $this->assertSession();
    $session->statusCodeEquals(200);

    $publish = $this->xpath("//form//*[(self::button or self::input) and (normalize-space(.)='Publish rules' or @value='Publish rules')]");
    $this->assertCount(1, $publish, 'One Publish rules button.');
    $this->assertStringContainsString('btn-primary', (string) $publish[0]->getAttribute('class'));

    $cancel = $this->xpath("//form//a[normalize-space()='Cancel']");
    $this->assertCount(1, $cancel, 'One Cancel link.');
    $classes = explode(' ', (string) $cancel[0]->getAttribute('class'));
    $this->assertContains('btn', $classes);
    $this->assertContains('btn-default', $classes);
    $this->assertSame($rules_path, (string) $cancel[0]->getAttribute('href'));
  }

  /**
   * "Back to rules" on the list is a bordered button to the rules page.
   */
  public function testBackToRulesIsABorderedButton(): void {
    [$organiser, , $group] = $this->makeGroup();
    $this->publish($group, $organiser, 'Shared care — first');
    $this->drupalLogin($organiser);
    $this->drupalGet('/group/' . $group->id() . '/rules/acceptances');
    $this->assertSession()->statusCodeEquals(200);

    $back = $this->xpath("//a[normalize-space()='Back to rules']");
    $this->assertCount(1, $back, 'One Back to rules link.');
    $classes = explode(' ', (string) $back[0]->getAttribute('class'));
    $this->assertContains('btn', $classes);
    $this->assertContains('btn-default', $classes);
    $this->assertSame('/group/' . $group->id() . '/rules', (string) $back[0]->getAttribute('href'));
  }

  /**
   * The labels of the card's fields, in page order, without the star.
   *
   * @return string[]
   *   The label texts.
   */
  private function fieldLabels(): array {
    $labels = [];
    foreach ($this->xpath(self::FIELDSET . '//label') as $label) {
      $labels[] = trim((string) preg_replace('/\s*\*\s*$/', '', trim($label->getText())));
    }
    return $labels;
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
   * The saved rules revisions of a group.
   *
   * @return \Drupal\group_agreements\Entity\GroupRules[]
   *   The revisions.
   */
  private function rulesRows(GroupInterface $group): array {
    return $this->container->get('entity_type.manager')
      ->getStorage('group_agreements_rules')
      ->loadByProperties(['gid' => $group->id()]);
  }

}
