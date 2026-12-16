<?php

declare(strict_types=1);

namespace Drupal\Tests\group_agreements\Functional;

use Drupal\group\Entity\Group;
use Drupal\group\Entity\GroupInterface;
use Drupal\Tests\BrowserTestBase;
use Drupal\Tests\localnodes_platform\Traits\RecipeSiteTrait;
use Drupal\user\Entity\User;
use Drupal\user\UserInterface;

/**
 * A members-only group's rules pages answer "not found" to outsiders.
 *
 * The site is built the way the entrypoint builds a meetup site, so the
 * platform's install has run and the site roles are already emptied of their
 * group powers. Every outsider (a signed-out visitor, a signed-in non-member,
 * a site manager, an administrator and account 1, none of them in the group)
 * gets a real 404 on the rules page, the publish page and the list, and the
 * page names nothing of the group. A member reads the rules.
 *
 * @group group_agreements
 * @group phase22_functional
 */
final class HiddenGroupRulesTest extends BrowserTestBase {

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
   * Outsiders get 404 and no name; the member reads and is refused the rest.
   */
  public function testOutsidersGetNotFoundAndTheMemberReads(): void {
    $organiser = $this->createVerifiedMember('quiet_organiser');
    $member = $this->createVerifiedMember('quiet_member');
    $group = $this->createMembersOnlyGroup('Quiet Circle', $organiser, $member);
    $repository = $this->container->get('group_agreements.repository');
    $rules = $repository->publish($group, $organiser, 'Circle rules — first', "Speak kindly.\n\nListen first.", 'Agreed at the first meeting.');
    $repository->accept($rules, $member);
    $paths = $this->routePaths($group);

    $staff = $this->createVerifiedMember('quiet_site_manager');
    $staff->addRole('sitemanager');
    $staff->save();
    $admin = $this->createVerifiedMember('quiet_administrator');
    $admin->addRole('administrator');
    $admin->save();
    // The platform's install turns account 1's browser sign-in off; this test
    // turns it on again to ask what account 1 would be shown. Account 1 comes
    // last: nothing signs it out afterwards.
    $root = User::load(1);
    $root->activate()->save();
    $root->passRaw = $this->rootUser->passRaw;

    $session = $this->assertSession();
    // The member reads the rules. The pages that are for the organiser only
    // stay on their own address and show the site's refusal page.
    $this->drupalLogin($member);
    $this->drupalGet($paths['rules']);
    $session->statusCodeEquals(200);
    $session->pageTextContains('Circle rules — first');
    $session->pageTextContains('Speak kindly.');
    foreach (['publish', 'list'] as $name) {
      $this->drupalGet($paths[$name]);
      $session->statusCodeEquals(403);
      $this->assertSame($paths[$name], (string) parse_url($this->getSession()->getCurrentUrl(), PHP_URL_PATH), "A plain member stays on the $name address.");
      $session->elementExists('xpath', '//h1[normalize-space(.)="Access denied"]');
      $session->pageTextContains('You are not authorized to access this page.');
      $session->pageTextNotContains('Accepted on');
      $session->pageTextNotContains('Publish Group Rules');
    }
    $this->drupalLogout();

    $outsiders = [
      'a signed-out visitor' => NULL,
      'a signed-in non-member' => $this->createVerifiedMember('quiet_outsider'),
      'a site manager who is not a member' => $staff,
      'an administrator who is not a member' => $admin,
      'account 1 who is not a member' => $root,
    ];
    foreach ($outsiders as $who => $account) {
      if ($account !== NULL) {
        $this->drupalLogin($account);
      }
      foreach ($paths as $name => $path) {
        $this->drupalGet($path);
        $session->statusCodeEquals(404);
        $this->assertSame($path, (string) parse_url($this->getSession()->getCurrentUrl(), PHP_URL_PATH), "$who is not sent away from the $name address.");
        $session->pageTextNotContains('Quiet Circle');
        $session->pageTextNotContains('Circle rules');
        $session->pageTextNotContains('Speak kindly');
        $session->pageTextNotContains('quiet_member');
        $session->pageTextNotContains('Rules acceptance');
        $session->pageTextNotContains('Accepted on');
        $session->pageTextNotContains('Published');
        $session->elementNotExists('css', '.hero__group');
        $session->elementNotExists('css', '.card__counter');
      }
    }
    $this->assertCount(1, $this->rows('group_agreements_rules', $group), 'Nothing was published by any visit.');
    $this->assertCount(1, $this->rows('group_agreements_acceptance', $group), 'Nothing was accepted by any visit.');
  }

  /**
   * A members-only group with no rules: a member is told, outsiders get 404.
   */
  public function testMembersOnlyGroupWithNoRules(): void {
    $organiser = $this->createVerifiedMember('empty_organiser');
    $member = $this->createVerifiedMember('empty_member');
    $group = $this->createMembersOnlyGroup('Unwritten Circle', $organiser, $member);
    $paths = $this->routePaths($group);
    $session = $this->assertSession();

    $this->drupalLogin($member);
    $this->drupalGet($paths['rules']);
    $session->statusCodeEquals(200);
    $session->pageTextContains('This group has no written rules yet.');
    $session->pageTextNotContains('publish them here');

    $this->drupalLogout();
    $outsider = $this->createVerifiedMember('empty_outsider');
    foreach ([NULL, $outsider] as $account) {
      if ($account !== NULL) {
        $this->drupalLogin($account);
      }
      foreach ($paths as $path) {
        $this->drupalGet($path);
        $session->statusCodeEquals(404);
        $session->pageTextNotContains('Unwritten Circle');
        $session->pageTextNotContains('no written rules');
      }
    }
  }

  /**
   * The three module addresses of a group.
   *
   * @return array<string, string>
   *   The paths, by name.
   */
  private function routePaths(GroupInterface $group): array {
    $base = '/group/' . $group->id() . '/rules';
    return [
      'rules' => $base,
      'publish' => $base . '/publish',
      'list' => $base . '/acceptances',
    ];
  }

  /**
   * Makes a members-only group with an organiser and one member.
   */
  private function createMembersOnlyGroup(string $label, UserInterface $organiser, UserInterface $member): GroupInterface {
    $group = Group::create([
      'type' => 'flexible_group',
      'label' => $label,
      'uid' => $organiser->id(),
      'field_flexible_group_visibility' => 'members',
    ]);
    $group->save();
    if ($group->getMember($organiser) === FALSE) {
      $group->addMember($organiser, ['group_roles' => ['flexible_group-group_manager']]);
    }
    $group->addMember($member);
    return Group::load($group->id());
  }

  /**
   * The saved records of one kind in a group.
   *
   * @return \Drupal\Core\Entity\EntityInterface[]
   *   The records.
   */
  private function rows(string $type, GroupInterface $group): array {
    return $this->container->get('entity_type.manager')
      ->getStorage($type)
      ->loadByProperties(['gid' => $group->id()]);
  }

}
