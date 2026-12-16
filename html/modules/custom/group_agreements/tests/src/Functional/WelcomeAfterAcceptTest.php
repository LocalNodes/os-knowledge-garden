<?php

declare(strict_types=1);

namespace Drupal\Tests\group_agreements\Functional;

use Drupal\group\Entity\Group;
use Drupal\group\Entity\GroupInterface;
use Drupal\Tests\BrowserTestBase;
use Drupal\Tests\localnodes_platform\Traits\RecipeSiteTrait;
use Drupal\user\UserInterface;

/**
 * The welcome discussion, offered after accepting and reachable without rules.
 *
 * The site is built the way the entrypoint builds a meetup site, so a group
 * made in code gets its welcome from the seed. The checks go through the
 * pages a member reads:
 *  - once a member has accepted the current rules, the rules page offers the
 *    group's welcome, in an open group and in a members-only group, and the
 *    link opens it;
 *  - a member who has not accepted sees no such card, and the card goes when
 *    the welcome is deleted;
 *  - a new member of a group with no rules finds the welcome among the
 *    group's topics and opens it.
 *
 * @group group_agreements
 * @group phase22_functional
 */
final class WelcomeAfterAcceptTest extends BrowserTestBase {

  use RecipeSiteTrait;

  /**
   * The welcome's own title.
   */
  private const WELCOME = 'Say Hello';

  /**
   * The line under the title.
   */
  private const LINE = "Tell us what you're curious about, or just say hello.";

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
   * After accepting, an open group's rules page offers its welcome.
   */
  public function testAcceptingOffersTheWelcomeInAnOpenGroup(): void {
    $organiser = $this->createVerifiedMember('welcome_organiser');
    $member = $this->createVerifiedMember('welcome_member');
    $group = $this->createPublicGroup('Shared care circle', $organiser, $member);
    $this->assertOffersWelcomeOnlyAfterAccepting($group, $organiser, $member);
  }

  /**
   * The same holds in a members-only group for its member.
   */
  public function testAcceptingOffersTheWelcomeInMembersOnlyGroup(): void {
    $organiser = $this->createVerifiedMember('welcome_closed_organiser');
    $member = $this->createVerifiedMember('welcome_closed_member');
    $group = Group::create([
      'type' => 'flexible_group',
      'label' => 'Closed care circle',
      'uid' => $organiser->id(),
      'field_flexible_group_visibility' => 'members',
    ]);
    $group->save();
    if ($group->getMember($organiser) === FALSE) {
      $group->addMember($organiser, ['group_roles' => ['flexible_group-group_manager']]);
    }
    $group->addMember($member);
    $this->assertOffersWelcomeOnlyAfterAccepting(Group::load($group->id()), $organiser, $member);
  }

  /**
   * A new member of a group with no rules finds the welcome in its topics.
   */
  public function testNewMemberOfGroupWithNoRulesFindsTheWelcomeInTheTopics(): void {
    $organiser = $this->createVerifiedMember('welcome_plain_organiser');
    $member = $this->createVerifiedMember('welcome_plain_member');
    $group = $this->createPublicGroup('Garden helpers', $organiser, $member);
    $newcomer = $this->createVerifiedMember('welcome_newcomer');
    $group->addMember($newcomer);
    $session = $this->assertSession();

    $this->drupalLogin($newcomer);
    $this->drupalGet('/group/' . $group->id() . '/topics');
    $session->statusCodeEquals(200);
    $session->linkExists(self::WELCOME);
    $this->clickLink(self::WELCOME);
    $session->statusCodeEquals(200);
    $session->elementExists('xpath', '//h1[contains(normalize-space(.), "' . self::WELCOME . '")]');
    $session->pageTextContains('Welcome to the group.');
  }

  /**
   * One group: no card before accepting, the card after, gone once deleted.
   */
  private function assertOffersWelcomeOnlyAfterAccepting(GroupInterface $group, UserInterface $organiser, UserInterface $member): void {
    $session = $this->assertSession();
    $rules_path = '/group/' . $group->id() . '/rules';
    $this->container->get('group_agreements.repository')->publish(
      $group,
      $organiser,
      'Shared care — first',
      "Give everyone time to speak.\n\nAsk before sharing another person's words outside the group.",
      'Agreed at a meetup.',
    );
    $welcome = $this->container->get('localnodes_group_seeds.welcome')->welcomeFor($group);
    $this->assertNotNull($welcome, 'The group got its welcome from the seed.');

    // Before accepting: the rules and the box, and no welcome card.
    $this->drupalLogin($member);
    $this->drupalGet($rules_path);
    $session->statusCodeEquals(200);
    $session->buttonExists('Accept rules');
    $session->pageTextNotContains('Open welcome discussion');
    $session->pageTextNotContains(self::LINE);

    // After accepting, the same page offers the welcome.
    $this->submitForm(['I agree to the group rules' => TRUE], 'Accept rules');
    $session->addressEquals($rules_path);
    $session->pageTextContains(self::WELCOME);
    $session->pageTextContains(self::LINE);
    $session->linkExists('Open welcome discussion');
    $session->linkByHrefExists('/node/' . $welcome->id());
    $this->clickLink('Open welcome discussion');
    $session->statusCodeEquals(200);
    $session->elementExists('xpath', '//h1[contains(normalize-space(.), "' . self::WELCOME . '")]');

    // The organiser, who has accepted nothing, is offered no card.
    $this->drupalLogin($organiser);
    $this->drupalGet($rules_path);
    $session->pageTextNotContains('Open welcome discussion');

    // Once the welcome is deleted, the member's card is gone.
    $this->drupalLogin($member);
    $this->drupalGet($rules_path);
    $session->linkExists('Open welcome discussion');
    $welcome->delete();
    $this->drupalGet($rules_path);
    $session->statusCodeEquals(200);
    $session->linkNotExists('Open welcome discussion');
    $session->pageTextNotContains(self::LINE);
  }

}
