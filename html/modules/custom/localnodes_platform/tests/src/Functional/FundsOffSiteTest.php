<?php

declare(strict_types=1);

namespace Drupal\Tests\localnodes_platform\Functional;

use Drupal\group\Entity\Group;
use Drupal\node\Entity\Node;
use Drupal\node\NodeInterface;
use Drupal\Tests\BrowserTestBase;
use Drupal\Tests\localnodes_platform\Traits\RecipeSiteTrait;
use Drupal\user\UserInterface;

/**
 * A site where practice funds are not turned on offers no funds anywhere.
 *
 * Built from the meetup recipe and nothing else (no practice-fund recipe):
 *  - localnodes_web3 and the eight modules it brings are all off;
 *  - a member, and separately the group's organiser, see no link to a fund,
 *    wallet, payment or treasury and no such word on a link or button, on
 *    the home page, the group page and their own profile. The test makes its
 *    own content, so a hit anywhere on those pages fails too.
 *
 * The fire section turns localnodes_web3 on and shows the module check
 * reports it, then shows the page check reports a fund link on the group page
 * for the organiser. This test reads the money stack and changes nothing in
 * it; the image-built funds-off site checks the deployed entrypoint path.
 *
 * Functional, because the pages come from Open Social's profile and the
 * recipe is applied to that site.
 *
 * @group localnodes_platform
 * @group phase22_functional
 */
final class FundsOffSiteTest extends BrowserTestBase {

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
   * The money stack: localnodes_web3 and the eight modules it brings.
   */
  private const MONEY_MODULES = [
    'localnodes_web3',
    'siwe_login',
    'siwe_login_waap',
    'safe_smart_accounts',
    'safe_governance',
    'safe_governance_group',
    'gas_sponsor',
    'group_treasury',
    'social_group_treasury',
  ];

  /**
   * A link address that points at a fund, wallet, payment or treasury.
   */
  private const HREF_PATTERN = '/treasury|wallet|safe|siwe|payment|fund/i';

  /**
   * A word on a link or button that names money, whole words, any case.
   */
  private const WORD_PATTERN = '/(?<![\p{L}\p{N}])(fund|funds|wallet|payment|payments|treasury)(?![\p{L}\p{N}])/iu';

  private UserInterface $member;

  private UserInterface $organiser;

  private int $groupId;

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

    $this->organiser = $this->createVerifiedMember('garden_organiser');
    $this->member = $this->createVerifiedMember('garden_member');
    $group = $this->createPublicGroup('Garden helpers', $this->organiser, $this->member);
    $this->groupId = (int) $group->id();
    $this->createGroupEvent('Seedling swap', $this->organiser, $group);
  }

  /**
   * A funds-off site offers no funds, and the checks fire once they are on.
   */
  public function testFundsOffSiteOffersNoFunds(): void {
    $this->assertSame([], $this->moneyModulesOn(), 'The money stack is off after the meetup recipe.');
    $this->assertFalse($this->container->get('module_handler')->moduleExists('social_group_treasury'), 'The group fund tab module is off.');

    $findings = $this->pageFindings();
    $this->assertSame([], $findings, "A fund, wallet or payment link or word shows on a funds-off site:\n" . implode("\n", $findings));

    // The fire section. The organiser signs in first: once the stack is on,
    // the sign-in form changes, and the session carries on regardless.
    $this->drupalLogin($this->organiser);
    // Turning the stack on makes the module check report every one of the
    // nine modules.
    $this->container->get('module_installer')->install(['localnodes_web3']);
    $this->rebuildAll();
    $on = $this->moneyModulesOn();
    foreach (self::MONEY_MODULES as $module) {
      $this->assertContains(sprintf('module %s is on', $module), $on, "The module check did not report $module once localnodes_web3 is on. It reported:\n" . (implode("\n", $on) ?: '(nothing)'));
    }

    // The page check reports a fund link on the group page for the
    // organiser: from the stock group fund tab when one shows without a fund
    // set up, otherwise from a topic in the group that links to the group's
    // treasury page.
    $via = 'the stock group fund tab';
    $findings = $this->pageFindings(['/group/' . $this->groupId], FALSE);
    if (!$this->hasFundFinding($findings, $this->groupId)) {
      $via = 'a topic in the group linking to its treasury page';
      $topic = Node::create([
        'type' => 'topic',
        'title' => 'About the pot',
        'body' => ['value' => '<p><a href="/group/' . $this->groupId . '/treasury">Group fund</a></p>', 'format' => 'basic_html'],
        'field_content_visibility' => 'group',
        'uid' => $this->organiser->id(),
        'status' => NodeInterface::PUBLISHED,
      ]);
      $topic->save();
      $group = Group::load($this->groupId);
      $group->addRelationship($topic, 'group_node:topic');
      $findings = $this->pageFindings(['/group/' . $this->groupId], FALSE);
    }
    $this->assertTrue($this->hasFundFinding($findings, $this->groupId), "The page check did not report a fund link on the group page once the stack is on (tried $via). It reported:\n" . (implode("\n", $findings) ?: '(nothing)'));
  }

  /**
   * Which of the money modules are on.
   *
   * @return string[]
   *   One finding per module that is on.
   */
  private function moneyModulesOn(): array {
    $handler = $this->container->get('module_handler');
    $findings = [];
    foreach (self::MONEY_MODULES as $module) {
      if ($handler->moduleExists($module)) {
        $findings[] = sprintf('module %s is on', $module);
      }
    }
    return $findings;
  }

  /**
   * Whether a finding names a link on the organiser's view of the group page.
   *
   * @param string[] $findings
   *   Findings from pageFindings().
   */
  private function hasFundFinding(array $findings, int $group_id): bool {
    foreach ($findings as $finding) {
      if (str_starts_with($finding, sprintf('/group/%d as organiser:', $group_id))) {
        return TRUE;
      }
    }
    return FALSE;
  }

  /**
   * Fund, wallet and payment links and words on the pages, per account.
   *
   * @param string[]|null $only
   *   Paths to visit instead of all three, for the fire section.
   * @param bool $sign_in
   *   FALSE to read only as the organiser, already signed in.
   *
   * @return string[]
   *   One finding per link or button, as "/path as who: href (text)".
   */
  private function pageFindings(?array $only = NULL, bool $sign_in = TRUE): array {
    $findings = [];
    $accounts = $sign_in ? ['member' => $this->member, 'organiser' => $this->organiser] : ['organiser' => $this->organiser];
    foreach ($accounts as $who => $account) {
      if ($sign_in) {
        $this->drupalLogin($account);
      }
      $paths = $only ?? ['/', '/group/' . $this->groupId, '/user/' . $account->id()];
      foreach ($paths as $path) {
        $this->drupalGet($path === '/' ? '<front>' : $path);
        $this->assertSession()->statusCodeEquals(200);
        $this->assertSession()->linkByHrefExists('/user/logout');
        $page = $this->getSession()->getPage();
        $this->assertNotSame([], $page->findAll('css', 'a[href]'), "The page $path has links to read.");
        foreach ($page->findAll('css', 'a[href]') as $link) {
          $href = (string) $link->getAttribute('href');
          $text = trim((string) preg_replace('/\s+/u', ' ', $link->getText() . ' ' . (string) $link->getAttribute('title') . ' ' . (string) $link->getAttribute('aria-label')));
          if (preg_match(self::HREF_PATTERN, $href) || preg_match(self::WORD_PATTERN, $text)) {
            $findings[] = sprintf('%s as %s: %s (%s)', $path, $who, $href, $text);
          }
        }
        foreach ($page->findAll('css', 'button, input[type=submit], input[type=button]') as $button) {
          $label = trim((string) preg_replace('/\s+/u', ' ', $button->getText() . ' ' . (string) $button->getAttribute('value') . ' ' . (string) $button->getAttribute('aria-label')));
          if (preg_match(self::WORD_PATTERN, $label)) {
            $findings[] = sprintf('%s as %s: button (%s)', $path, $who, $label);
          }
        }
      }
    }
    return array_values(array_unique($findings));
  }

}
