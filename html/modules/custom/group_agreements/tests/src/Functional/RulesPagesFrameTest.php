<?php

declare(strict_types=1);

namespace Drupal\Tests\group_agreements\Functional;

use Drupal\group\Entity\GroupInterface;
use Drupal\group_agreements\Entity\GroupRules;
use Drupal\Tests\BrowserTestBase;
use Drupal\Tests\localnodes_platform\Traits\RecipeSiteTrait;
use Drupal\user\UserInterface;

/**
 * The group's frame on the module's pages: the tab strip and the heading.
 *
 * The site is built the way the entrypoint builds a meetup site, then the
 * checks go through the module's own pages:
 *  - the publish page and the acceptance list show the group's tab strip with
 *    "Rules" active, as the rules page does;
 *  - each page prints its own heading in the page's main column, and the stock
 *    title region, which sits under the side column on a wide screen, prints
 *    none there;
 *  - every page outside the module's routes keeps the stock title.
 *
 * @group group_agreements
 * @group phase22_functional
 */
final class RulesPagesFrameTest extends BrowserTestBase {

  use RecipeSiteTrait;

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
   * The publish page has the group's strip with Rules active and its heading.
   */
  public function testPublishPageHasTheGroupFrame(): void {
    [$organiser, , $group] = $this->makeGroup();
    $this->drupalLogin($organiser);
    $this->drupalGet('/group/' . $group->id() . '/rules/publish');
    $this->assertSession()->statusCodeEquals(200);
    $this->assertActiveRulesTab($group);
    $this->assertHeadingInMainColumn('Publish Group Rules');
    $this->assertSession()->elementTextContains('css', '.hero__group', 'Shared care circle');
  }

  /**
   * The acceptance list has the group's strip with Rules active and its heading.
   */
  public function testAcceptanceListHasTheGroupFrame(): void {
    [$organiser, , $group] = $this->makeGroup();
    $this->publish($group, $organiser, 'Shared care — first');
    $this->drupalLogin($organiser);
    $this->drupalGet('/group/' . $group->id() . '/rules/acceptances');
    $this->assertSession()->statusCodeEquals(200);
    $this->assertActiveRulesTab($group);
    $this->assertHeadingInMainColumn('Rules Acceptance');
    $this->assertSession()->elementTextContains('css', '.hero__group', 'Shared care circle');
  }

  /**
   * The rules page prints its heading under the page's own earlier line.
   */
  public function testRulesPageHeadingSitsUnderItsOwnLine(): void {
    [$organiser, $member, $group] = $this->makeGroup();
    $rules_path = '/group/' . $group->id() . '/rules';

    // An organiser on a group with no rules still gets the heading and strip.
    $this->drupalLogin($organiser);
    $this->drupalGet($rules_path);
    $this->assertSession()->statusCodeEquals(200);
    $this->assertActiveRulesTab($group);
    $this->assertHeadingInMainColumn('Group Rules');

    // A member who accepted earlier rules reads the line first, then the
    // heading, then the current rules' name.
    $first = $this->publish($group, $organiser, 'Shared care — first');
    $this->container->get('group_agreements.repository')->accept($first, $member);
    $this->publish($group, $organiser, 'Shared care — second', 'Added a line about sharing.');
    $this->drupalLogin($member);
    $this->drupalGet($rules_path);
    $this->assertSession()->statusCodeEquals(200);
    $this->assertActiveRulesTab($group);
    $this->assertHeadingInMainColumn('Group Rules');
    $html = $this->getSession()->getPage()->getContent();
    $line_at = strpos($html, 'You accepted Shared care — first. Please read and accept <strong>Shared care — second</strong>.');
    $heading_at = strpos($html, 'Group Rules</h1>');
    $name_at = strpos($html, '<h2 class="card__title">Shared care — second</h2>');
    $this->assertNotFalse($line_at, 'The earlier-acceptance line is on the page.');
    $this->assertNotFalse($heading_at, 'The heading is on the page.');
    $this->assertNotFalse($name_at, 'The current rules name is on the page.');
    $this->assertLessThan($heading_at, $line_at, 'The earlier-acceptance line comes before the heading.');
    $this->assertLessThan($name_at, $heading_at, 'The heading comes before the current rules name.');
  }

  /**
   * An address no route answers keeps the stock title.
   */
  public function testOtherPagesKeepTheStockTitle(): void {
    [$organiser, , $group] = $this->makeGroup();
    $this->drupalLogin($organiser);
    $this->drupalGet('/group/' . $group->id() . '/rules/none');
    $this->assertSession()->statusCodeEquals(404);
    $stock = $this->getSession()->getPage()->findAll('xpath', '//*[contains(concat(" ", normalize-space(@class), " "), " region--title ")]//h1[normalize-space(.)="Page not found"]');
    $this->assertCount(1, $stock, 'The stock title block still prints its heading on an error page.');
  }

  /**
   * Exactly one active tab, "Rules", leading to the group's rules page.
   */
  private function assertActiveRulesTab(GroupInterface $group): void {
    $page = $this->getSession()->getPage();
    $strip = $page->find('css', '#block-socialblue-local-tasks');
    $this->assertNotNull($strip, 'The group tab strip is on the page.');
    $active = $strip->findAll('css', 'li.active a, a.is-active');
    $this->assertCount(1, $active, 'The strip has exactly one active tab.');
    $this->assertSame('Rules', trim($active[0]->getText()));
    $this->assertSame('/group/' . $group->id() . '/rules', parse_url((string) $active[0]->getAttribute('href'), PHP_URL_PATH));
  }

  /**
   * Exactly one heading of that name in the main column, none in the title.
   */
  private function assertHeadingInMainColumn(string $title): void {
    $page = $this->getSession()->getPage();
    $class = static fn (string $name): string => 'contains(concat(" ", normalize-space(@class), " "), " ' . $name . ' ")';
    $main = $page->findAll('xpath', '//*[' . $class('region--content') . ']//h1[normalize-space(.)="' . $title . '"]');
    $this->assertCount(1, $main, "One \"$title\" heading sits in the main column.");
    $stock = $page->findAll('xpath', '//*[' . $class('region--title') . ']//h1');
    $this->assertCount(0, $stock, 'The stock title region prints no heading.');
    $all = $page->findAll('xpath', '//h1[normalize-space(.)="' . $title . '"]');
    $this->assertCount(1, $all, "\"$title\" appears once on the page.");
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

}
