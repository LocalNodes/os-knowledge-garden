<?php

declare(strict_types=1);

namespace Drupal\Tests\group_agreements\Functional;

use Drupal\group\Entity\GroupInterface;
use Drupal\Tests\BrowserTestBase;
use Drupal\Tests\localnodes_platform\Traits\RecipeSiteTrait;
use Drupal\user\UserInterface;

/**
 * Joining an open group from its own join page, then landing on its rules.
 *
 * The site is built the way the entrypoint builds a meetup site, then a fresh
 * verified person joins through the stock join form:
 *  - a group with published rules sends them to its rules page, with the
 *    sentence that says they joined and the unticked box;
 *  - a group with no rules keeps the stock landing and no accept step;
 *  - opening the join page again, as a member, creates no second membership
 *    and ends on a group page that opens.
 *
 * @group group_agreements
 * @group phase22_functional
 */
final class JoinRedirectTest extends BrowserTestBase {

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
   * A group with rules: joining lands on the rules, and joining again is fine.
   */
  public function testJoiningGroupWithRulesLandsOnItsRules(): void {
    $organiser = $this->createVerifiedMember('join_organiser');
    $group = $this->openGroup('Shared care circle', $organiser);
    $this->container->get('group_agreements.repository')->publish(
      $group,
      $organiser,
      'Shared care — first',
      "Give everyone time to speak.\n\nAsk before sharing another person's words outside the group.",
      'Agreed at a meetup.',
    );
    $joiner = $this->createVerifiedMember('join_newcomer');
    $session = $this->assertSession();
    $rules_path = '/group/' . $group->id() . '/rules';

    $this->drupalLogin($joiner);
    $this->drupalGet('/group/' . $group->id() . '/join');
    $session->statusCodeEquals(200);
    $this->submitForm([], 'Join');

    // Stock's own join message, if it printed one, stays beside ours.
    $session->statusCodeEquals(200);
    $session->addressEquals($rules_path);
    $session->pageTextContains("You've joined Shared care circle. Please read and accept the group rules.");
    // The line is an information message, not the green success box.
    $session->elementExists('xpath', '//div[contains(concat(" ", normalize-space(@class), " "), " alert-info ")][contains(normalize-space(.), "You\'ve joined Shared care circle. Please read and accept the group rules.")]');
    $session->elementNotExists('xpath', '//div[contains(concat(" ", normalize-space(@class), " "), " alert-success ")][contains(normalize-space(.), "You\'ve joined")]');
    $session->pageTextContains('Shared care — first');
    $session->checkboxNotChecked('I agree to the group rules');
    $session->buttonExists('Accept rules');
    $this->assertSame(1, $this->membershipCount($group, $joiner), 'Exactly one membership exists.');

    // The member opens the join page again: the stock group answers by sending
    // a member to the About page, which sends a member on to the group's
    // stream. There is no error page and no second membership.
    $this->drupalGet('/group/' . $group->id() . '/join');
    $session->statusCodeEquals(200);
    $session->addressEquals('/group/' . $group->id() . '/stream');
    $session->pageTextNotContains('Access denied');
    $session->elementNotExists('xpath', '//h1[contains(normalize-space(.), "Access denied")]');
    $this->assertSame(1, $this->membershipCount($group, $joiner), 'Joining again creates no second membership.');
  }

  /**
   * A group with no rules: the stock landing, and no accept step.
   */
  public function testJoiningGroupWithNoRulesLandsOnTheGroup(): void {
    $organiser = $this->createVerifiedMember('join_other_organiser');
    $group = $this->openGroup('Garden helpers', $organiser);
    $joiner = $this->createVerifiedMember('join_second_newcomer');
    $session = $this->assertSession();

    $this->drupalLogin($joiner);
    $this->drupalGet('/group/' . $group->id() . '/join');
    $this->submitForm([], 'Join');

    $session->statusCodeEquals(200);
    // The stock landing: the group's page, which for a member is its stream.
    $session->addressEquals('/group/' . $group->id() . '/stream');
    $session->pageTextNotContains('Please read and accept the group rules.');
    $session->pageTextNotContains("You've joined");
    $session->buttonNotExists('Accept rules');
    $this->assertSame(1, $this->membershipCount($group, $joiner), 'Exactly one membership exists.');
  }

  /**
   * An open group a person can join straight away.
   */
  private function openGroup(string $label, UserInterface $organiser): GroupInterface {
    $other = $this->createVerifiedMember('join_member_' . strtolower(preg_replace('/\W+/', '_', $label)));
    $group = $this->createPublicGroup($label, $organiser, $other);
    $group->set('field_group_allowed_join_method', 'direct');
    $group->save();
    return $group;
  }

  /**
   * How many membership rows the account has in the group.
   */
  private function membershipCount(GroupInterface $group, UserInterface $account): int {
    return count($group->getRelationshipsByEntity($account, 'group_membership'));
  }

}
