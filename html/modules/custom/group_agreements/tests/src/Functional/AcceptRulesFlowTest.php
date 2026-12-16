<?php

declare(strict_types=1);

namespace Drupal\Tests\group_agreements\Functional;

use Drupal\group\Entity\GroupInterface;
use Drupal\Tests\BrowserTestBase;
use Drupal\Tests\localnodes_platform\Traits\RecipeSiteTrait;

/**
 * An organiser publishes named rules and a member accepts them with a tick.
 *
 * The site is built the way the entrypoint builds a meetup site, then the
 * checks go through the module's own pages:
 *  - with no rules, the rules page says so and offers no accept button;
 *  - an organiser publishes a named revision at the publish page;
 *  - the member reads the revision and sees the unticked box; an unticked
 *    submit saves nothing and a ticked one saves exactly one record for the
 *    member's own account, this group and this revision;
 *  - once accepted, the form is gone;
 *  - a signed-out visitor reads an open group's rules with no form, a member
 *    who opens the publish page is sent to the group's own page and adds
 *    nothing, and markup typed into the rules shows as text.
 *
 * @group group_agreements
 * @group phase22_functional
 */
final class AcceptRulesFlowTest extends BrowserTestBase {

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
   * Publish, refuse an unticked submit, accept, and leave exactly one record.
   */
  public function testOrganiserPublishesAndMemberAccepts(): void {
    [$organiser, $member, $group] = $this->makeGroup();
    $rules_path = '/group/' . $group->id() . '/rules';

    // No rules yet: a plain line and no accept button.
    $this->drupalLogin($member);
    $this->drupalGet($rules_path);
    $this->assertSession()->statusCodeEquals(200);
    $this->assertSession()->pageTextContains('This group has no written rules yet.');
    $this->assertSession()->buttonNotExists('Accept rules');

    // The organiser publishes a named revision.
    $name = 'Shared care — first';
    $this->drupalLogin($organiser);
    $this->drupalGet($rules_path . '/publish');
    $this->assertSession()->statusCodeEquals(200);
    $this->submitForm([
      'name' => $name,
      'body' => "Give everyone time to speak.\n\nAsk before sharing another person's words outside the group.",
      'agreement_note' => 'Agreed at the first meetup.',
    ], 'Publish rules');
    $this->assertSession()->addressEquals($rules_path);
    $this->assertCount(1, $this->rulesRows($group), 'The publish form saved one revision.');

    // The member reads it: name, paragraphs, date, unticked box, button.
    $this->drupalLogin($member);
    $this->drupalGet($rules_path);
    $this->assertSession()->statusCodeEquals(200);
    $this->assertSession()->pageTextContains($name);
    $this->assertSession()->elementExists('xpath', '//p[contains(., "Give everyone time to speak.")]');
    $this->assertSession()->elementExists('xpath', '//p[contains(., "Ask before sharing another person")]');
    $this->assertSession()->pageTextContains('Published ');
    $box = $this->assertSession()->fieldExists('I agree to the group rules');
    $this->assertFalse($box->isChecked(), 'The agreement box starts unticked.');
    $this->assertSession()->pageTextContains("You're agreeing to $name.");
    $this->assertSession()->buttonExists('Accept rules');
    $this->assertSame([], $this->acceptanceRows($group), 'Reading the page records nothing.');

    // Unticked submit: the plain error, and nothing saved.
    $this->submitForm([], 'Accept rules');
    $this->assertSession()->pageTextContains('Agree to the group rules to save your acceptance.');
    $this->assertSame([], $this->acceptanceRows($group), 'An unticked submit saves nothing.');

    // Ticked submit: the plain confirmation, and exactly one record.
    $this->submitForm(['I agree to the group rules' => TRUE], 'Accept rules');
    $this->assertSession()->pageTextContains("You accepted $name.");
    $rows = $this->acceptanceRows($group);
    $this->assertCount(1, $rows, 'A ticked submit saves one record.');
    $row = reset($rows);
    $revisions = $this->rulesRows($group);
    $rules = reset($revisions);
    $this->assertSame((int) $group->id(), (int) $row->get('gid')->target_id, 'The record holds this group.');
    $this->assertSame((int) $member->id(), (int) $row->get('uid')->target_id, 'The record holds the member\'s own account.');
    $this->assertSame((int) $rules->id(), (int) $row->get('rules')->target_id, 'The record holds this revision.');
    $this->assertGreaterThan(0, (int) $row->get('created')->value, 'The record holds the time.');

    // Next visit: no form, still one record.
    $this->drupalGet($rules_path);
    $this->assertSession()->statusCodeEquals(200);
    $this->assertSession()->buttonNotExists('Accept rules');
    $this->assertSession()->pageTextContains($name);
    $this->assertCount(1, $this->acceptanceRows($group), 'Visiting again records nothing more.');
  }

  /**
   * Visitors read without a form; a member cannot publish; markup is text.
   */
  public function testVisitorsMembersAndMarkup(): void {
    [$organiser, $member, $group] = $this->makeGroup();
    $rules_path = '/group/' . $group->id() . '/rules';

    $typed = '<b>loud words</b> and <script>alert("x")</script>';
    $this->container->get('group_agreements.repository')->publish(
      $group,
      $organiser,
      'Shared care — typed',
      $typed,
      'Agreed at the neighbours\' corner house & garden.',
    );
    $this->assertCount(1, $this->rulesRows($group));

    // A signed-out visitor reads an open group's rules and has no form.
    $this->drupalGet($rules_path);
    $this->assertSession()->statusCodeEquals(200);
    $this->assertSession()->pageTextContains('Shared care — typed');
    $this->assertSession()->elementTextEquals('xpath', '//dl/dt[normalize-space(.)="How the group agreed"]/following-sibling::dd[1]', "Agreed at the neighbours' corner house & garden.");
    $this->assertSession()->buttonNotExists('Accept rules');
    $this->assertSession()->fieldNotExists('I agree to the group rules');

    // Markup typed into the rules shows as text, never as markup.
    $this->drupalLogin($member);
    $this->drupalGet($rules_path);
    $this->assertSession()->statusCodeEquals(200);
    $this->assertSession()->pageTextContains($typed);
    $this->assertSession()->responseNotContains('<b>loud words</b>');
    $this->assertSession()->responseNotContains('<script>alert("x")</script>');

    // A member who opens the publish page stays on its address and reads the
    // site's own refusal page: no form, and nothing is saved.
    $this->drupalGet($rules_path . '/publish');
    $this->assertSession()->statusCodeEquals(403);
    $this->assertSession()->addressEquals($rules_path . '/publish');
    $this->assertSession()->elementExists('xpath', '//h1[normalize-space(.)="Access denied"]');
    $this->assertSession()->pageTextContains('You are not authorized to access this page.');
    $this->assertSession()->buttonNotExists('Publish rules');
    $this->assertCount(1, $this->rulesRows($group), 'The member\'s visit adds no revision.');
  }

  /**
   * A member finds the group's rules from the group's own tabs.
   */
  public function testMemberFindsTheRulesTabOnTheGroupPage(): void {
    [, $member, $group] = $this->makeGroup();
    $rules_path = '/group/' . $group->id() . '/rules';

    $this->drupalLogin($member);
    $this->drupalGet('/group/' . $group->id() . '/about');
    $this->assertSession()->statusCodeEquals(200);
    $tab = $this->assertSession()->elementExists('xpath', '//a[@href="' . $rules_path . '"][normalize-space(.)="Rules"]');
    $tab->click();
    $this->assertSession()->statusCodeEquals(200);
    $this->assertSession()->addressEquals($rules_path);
    // The group's own header now shows above the page, with its own heading,
    // so the page's title is found among the headings, not as the first.
    $this->assertSession()->elementExists('xpath', '//h1[normalize-space(.)="Group Rules"]');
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
