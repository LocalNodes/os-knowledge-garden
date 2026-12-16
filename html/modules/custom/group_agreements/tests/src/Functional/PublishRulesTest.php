<?php

declare(strict_types=1);

namespace Drupal\Tests\group_agreements\Functional;

use Drupal\group\Entity\GroupInterface;
use Drupal\group_agreements\Entity\GroupRules;
use Drupal\Tests\BrowserTestBase;
use Drupal\Tests\localnodes_platform\Traits\RecipeSiteTrait;
use Drupal\user\Entity\User;
use Drupal\user\UserInterface;

/**
 * The publish form and every state of the rules page.
 *
 * The site is built the way the entrypoint builds a meetup site, then the
 * checks go through the module's own pages:
 *  - the first rules need a name, the text and how the group agreed; every
 *    later revision also needs a line saying what changed, which members read
 *    above the new rules, and markup typed into it shows as text;
 *  - with no rules the page tells an organiser how to publish and tells a
 *    member there are none yet;
 *  - an organiser's page carries the two buttons before the rules and a
 *    member's page carries neither;
 *  - a member whose last acceptance is an earlier revision is told so on the
 *    rules page, keeps the earlier record and can accept the current one.
 *
 * @group group_agreements
 * @group phase22_functional
 */
final class PublishRulesTest extends BrowserTestBase {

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
   * The first rules need no change line; a later revision does.
   */
  public function testLaterRevisionNeedsWhatChangedAndMembersReadItFirst(): void {
    [$organiser, $member, $group] = $this->makeGroup();
    $rules_path = '/group/' . $group->id() . '/rules';
    $this->drupalLogin($organiser);

    // The first publish has no "What changed" field.
    $this->drupalGet($rules_path . '/publish');
    $this->assertSession()->statusCodeEquals(200);
    $this->assertSession()->fieldNotExists('What changed');
    $this->submitForm([
      'name' => 'Shared care — first',
      'body' => 'Give everyone time to speak.',
      'agreement_note' => 'Agreed at the first meetup.',
    ], 'Publish rules');
    $this->assertSession()->addressEquals($rules_path);
    $this->assertCount(1, $this->rulesRows($group));

    // The second publish asks for it, and refuses to go on without it.
    $this->drupalGet($rules_path . '/publish');
    $this->assertSession()->fieldExists('What changed');
    $this->assertSession()->pageTextContains('Members see this above the new rules.');
    $this->submitForm([
      'name' => 'Shared care — second',
      'body' => 'Give everyone time to speak, and keep it short.',
      'agreement_note' => 'Agreed at the second meetup.',
    ], 'Publish rules');
    $this->assertSession()->pageTextContains('Say what changed, so members can see it.');
    $this->assertCount(1, $this->rulesRows($group), 'A later revision without a change line adds nothing.');

    // With the line it is published; typed markup stays text.
    $typed = '<b>louder</b> <script>alert("x")</script>';
    $this->submitForm(['change_summary' => $typed], 'Publish rules');
    $this->assertSession()->addressEquals($rules_path);
    $this->assertCount(2, $this->rulesRows($group));

    // A member reads "What changed" above the new rules, with the agreement
    // line, and the typed markup is text.
    $this->drupalLogin($member);
    $this->drupalGet($rules_path);
    $this->assertSession()->statusCodeEquals(200);
    $this->assertSession()->pageTextContains('Shared care — second');
    $this->assertSession()->pageTextContains('What changed');
    $this->assertSession()->pageTextContains($typed);
    $this->assertSession()->responseNotContains('<b>louder</b>');
    $this->assertSession()->responseNotContains('<script>alert("x")</script>');
    $this->assertSession()->elementTextEquals('xpath', '//dl/dt[normalize-space(.)="How the group agreed"]/following-sibling::dd[1]', 'Agreed at the second meetup.');
    $html = $this->getSession()->getPage()->getContent();
    $this->assertLessThan(
      (int) strpos($html, 'Give everyone time to speak, and keep it short.'),
      (int) strpos($html, 'What changed'),
      '"What changed" comes before the new rules text.',
    );
  }

  /**
   * Organiser and member see the states the drawing shows.
   */
  public function testRulesPageStatesForOrganiserAndMember(): void {
    [$organiser, $member, $group] = $this->makeGroup();
    $rules_path = '/group/' . $group->id() . '/rules';

    // No rules: an organiser is told how to publish; a member is told there
    // are none.
    $this->drupalLogin($organiser);
    $this->drupalGet($rules_path);
    $this->assertSession()->statusCodeEquals(200);
    $this->assertSession()->pageTextContains('This group has no written rules yet. When the group has agreed its rules, publish them here.');
    $this->assertSession()->linkExists('Publish rules');
    $this->assertSession()->linkNotExists('Rules acceptance');
    $this->drupalLogin($member);
    $this->drupalGet($rules_path);
    $this->assertSession()->pageTextContains('This group has no written rules yet.');
    $this->assertSession()->pageTextNotContains('publish them here');
    $this->assertSession()->linkNotExists('Publish rules');

    // With rules: the organiser's two buttons come before the rules; the
    // member has neither.
    $first = $this->publish($group, $organiser, 'Shared care — first');
    $this->drupalLogin($organiser);
    $this->drupalGet($rules_path);
    $this->assertSession()->linkExists('Publish rules');
    $this->assertSession()->linkExists('Rules acceptance');
    $html = $this->getSession()->getPage()->getContent();
    $name_at = (int) strpos($html, 'Shared care — first');
    $this->assertGreaterThan(0, $name_at);
    $this->assertLessThan($name_at, (int) strpos($html, 'Publish rules'), '"Publish rules" is before the rules.');
    $this->assertLessThan($name_at, (int) strpos($html, 'Rules acceptance'), '"Rules acceptance" is before the rules.');
    $this->drupalLogin($member);
    $this->drupalGet($rules_path);
    $this->assertSession()->pageTextContains('Shared care — first');
    $this->assertSession()->linkNotExists('Publish rules');
    $this->assertSession()->linkNotExists('Rules acceptance');
    $this->assertSession()->pageTextNotContains('Please read and accept');

    // A member who accepted the first revision is told so when a second one
    // is published, keeps the earlier record, and can accept the new one.
    $this->container->get('group_agreements.repository')->accept($first, $member);
    $second = $this->publish($group, $organiser, 'Shared care — second', 'Added a line about sharing.');
    $this->drupalGet($rules_path);
    $this->assertSession()->pageTextContains('You accepted Shared care — first. Please read and accept Shared care — second.');
    $this->assertSession()->pageTextContains('What changed');
    $this->assertSession()->pageTextContains('Added a line about sharing.');
    $this->assertSession()->buttonExists('Accept rules');
    $this->assertSession()->pageTextContains("You're agreeing to Shared care — second.");

    // The same message is not shown to the organiser, who has accepted nothing,
    // and not to a member who never accepted.
    $this->drupalLogin($organiser);
    $this->drupalGet($rules_path);
    $this->assertSession()->pageTextNotContains('Please read and accept');

    $this->drupalLogin($member);
    $this->drupalGet($rules_path);
    $this->submitForm(['I agree to the group rules' => TRUE], 'Accept rules');
    $this->assertSession()->pageTextContains('You accepted Shared care — second.');
    $this->assertSession()->responseContains('You accepted <strong>Shared care — second</strong>.');
    $this->assertSession()->pageTextNotContains('Please read and accept');
    $rows = $this->acceptanceRows($group);
    $this->assertCount(2, $rows, 'The earlier acceptance is kept beside the new one.');
    $accepted = array_map(static fn ($row): int => (int) $row->get('rules')->target_id, $rows);
    sort($accepted);
    $this->assertSame([(int) $first->id(), (int) $second->id()], $accepted);
  }

  /**
   * The member's own record sits beside the rules and nowhere else.
   */
  public function testYourAcceptancePanelStatesAndPlaces(): void {
    [$organiser, $member, $group] = $this->makeGroup();
    $other = $this->createVerifiedMember('rules_outsider');
    $rules_path = '/group/' . $group->id() . '/rules';
    $panel = '[id="block-socialblue-group-agreements-acceptance"]';
    $session = $this->assertSession();

    // Nothing is published: no panel for anyone.
    $this->drupalLogin($member);
    $this->drupalGet($rules_path);
    $session->elementNotExists('css', $panel);

    $first = $this->publish($group, $organiser, 'Shared care — first');

    // A member who has not accepted.
    $this->drupalGet($rules_path);
    $session->statusCodeEquals(200);
    $session->elementExists('css', $panel);
    $session->elementTextContains('css', $panel, 'Your acceptance');
    $session->elementTextContains('css', $panel, "You haven't accepted these rules.");

    // After accepting: the member's own name, the rules name and the time in
    // the viewer's zone, then the line about who can read it.
    $this->submitForm(['I agree to the group rules' => TRUE], 'Accept rules');
    $row = $this->container->get('group_agreements.repository')->acceptanceOf($first, $member);
    $this->assertNotNull($row);
    $time = $this->container->get('date.formatter')->format($row->getCreatedTime(), 'custom', 'F j, Y, g:i a T', $member->getTimeZone());
    $session->elementTextContains('css', $panel, 'Member');
    $session->elementTextContains('css', $panel, $member->getDisplayName());
    $session->elementTextContains('css', $panel, 'Rules');
    $session->elementTextContains('css', $panel, 'Shared care — first');
    $session->elementTextContains('css', $panel, 'Accepted on');
    $session->elementTextContains('css', $panel, $time);
    $session->elementTextContains('css', $panel, "You can read your acceptance here. Organisers can read the group's list.");
    $session->elementTextNotContains('css', $panel, "You haven't accepted");

    // Later rules: the earlier record stays and the panel says what is missing.
    $this->publish($group, $organiser, 'Shared care — second', 'Added a line about sharing.');
    $this->drupalGet($rules_path);
    $session->elementTextContains('css', $panel, 'Shared care — first');
    $session->elementTextContains('css', $panel, $time);
    $session->elementTextContains('css', $panel, "You haven't accepted Shared care — second.");
    $session->elementTextNotContains('css', $panel, "You haven't accepted these rules.");

    // Nobody who is not a member gets a panel: a visitor, a signed-in
    // non-member.
    $this->drupalLogout();
    $this->drupalGet($rules_path);
    $session->statusCodeEquals(200);
    $session->elementNotExists('css', $panel);
    $session->pageTextNotContains('Your acceptance');
    $this->drupalLogin($other);
    $this->drupalGet($rules_path);
    $session->statusCodeEquals(200);
    $session->elementNotExists('css', $panel);
    $session->pageTextNotContains('Your acceptance');

    // The panel is for the rules page only: not the group's About page, its
    // stream, the member's own page, nor the organiser's publish page.
    $this->drupalLogin($member);
    foreach (['/about', '/stream', '/rules/publish'] as $tail) {
      $this->drupalGet('/group/' . $group->id() . $tail);
      $session->elementNotExists('css', $panel);
    }
    $this->drupalGet('/user/' . $member->id());
    $session->elementNotExists('css', $panel);
    $this->drupalLogin($organiser);
    $this->drupalGet('/group/' . $group->id() . '/rules/publish');
    $session->statusCodeEquals(200);
    $session->elementNotExists('css', $panel);
  }

  /**
   * The group's header and side blocks show on the module's pages.
   */
  public function testGroupFrameShowsOnTheRulesPublishAndListPages(): void {
    [$organiser, , $group] = $this->makeGroup();
    $this->publish($group, $organiser, 'Shared care — first');
    $this->drupalLogin($organiser);
    // The header block draws the group's own name in the cover; the side
    // block draws its member, event and topic counts.
    $hero = '.hero__group';
    $statistics = '.card__counter';
    $session = $this->assertSession();

    // The control: the group's own About page carries both blocks.
    $this->drupalGet('/group/' . $group->id() . '/about');
    $session->elementExists('css', $hero);
    $session->elementExists('css', $statistics);

    foreach (['/rules', '/rules/publish', '/rules/acceptances'] as $tail) {
      $this->drupalGet('/group/' . $group->id() . $tail);
      $session->statusCodeEquals(200);
      $session->elementExists('css', $hero);
      $session->elementExists('css', $statistics);
      $session->elementTextContains('css', $hero, 'Shared care circle');
      $session->elementTextContains('css', $statistics, 'member');
    }
  }

  /**
   * The organiser reads the list; nobody else opens it.
   */
  public function testOrganiserReadsTheListAndNobodyElseDoes(): void {
    [$organiser, $member, $group] = $this->makeGroup();
    $list_path = '/group/' . $group->id() . '/rules/acceptances';
    $repository = $this->container->get('group_agreements.repository');
    $session = $this->assertSession();

    // Three acceptances, oldest first: the member accepts the first rules,
    // then the second rules, then the organiser accepts the second rules.
    $first = $this->publish($group, $organiser, 'Shared <b>care</b> — first');
    $repository->accept($first, $member);
    $second = $this->publish($group, $organiser, 'Shared care — second', 'Added a line about sharing.');
    $repository->accept($second, $member);
    $repository->accept($second, $organiser);

    // The organiser reads the list, newest first, with no address.
    $this->drupalLogin($organiser);
    $this->drupalGet($list_path);
    $session->statusCodeEquals(200);
    $session->elementExists('xpath', '//h1[normalize-space(.)="Rules Acceptance"]');
    $session->pageTextContains('Organisers can read this list. Members can read their own acceptance on the rules page.');
    $session->pageTextContains('Scroll sideways if needed to see rules and dates.');
    $scroll = $this->xpath("//p[normalize-space()='Scroll sideways if needed to see rules and dates.']");
    $this->assertCount(1, $scroll, 'One scroll line.');
    $this->assertContains('help-block', explode(' ', (string) $scroll[0]->getAttribute('class')), 'The scroll line is a stock hint.');
    $table = $this->xpath('//table');
    $this->assertCount(1, $table, 'One table.');
    $this->assertContains('text-nowrap', explode(' ', (string) $table[0]->getAttribute('class')), 'Each cell keeps to one line.');
    $this->assertContains('table-responsive', explode(' ', (string) $table[0]->getParent()->getAttribute('class')), 'The stock wrapper scrolls the table sideways.');
    $session->linkExists('Back to rules');
    $headers = array_map(static fn ($cell): string => trim($cell->getText()), $this->getSession()->getPage()->findAll('css', 'table thead th'));
    $this->assertSame(['Member', 'Rules', 'Accepted on'], $headers);
    $rows = [];
    foreach ($this->getSession()->getPage()->findAll('css', 'table tbody tr') as $tr) {
      $rows[] = array_map(static fn ($cell): string => trim($cell->getText()), $tr->findAll('css', 'td'));
    }
    $this->assertCount(3, $rows, 'Both people and both revisions are listed: three acceptances.');
    $this->assertSame(
      [
        [$organiser->getDisplayName(), 'Shared care — second'],
        [$member->getDisplayName(), 'Shared care — second'],
        [$member->getDisplayName(), 'Shared <b>care</b> — first'],
      ],
      array_map(static fn (array $row): array => [$row[0], $row[1]], $rows),
      'Newest first; the earlier acceptance stays beside the later one.',
    );
    $formatter = $this->container->get('date.formatter');
    $stored = $repository->acceptanceOf($second, $member);
    $this->assertSame($formatter->format($stored->getCreatedTime(), 'custom', 'F j, Y, g:i a T', $organiser->getTimeZone()), $rows[1][2], 'The time is in the viewer\'s zone.');
    $session->responseNotContains('<b>care</b>');
    $session->responseNotContains($member->getEmail());
    $session->pageTextNotContains('Nobody has accepted');

    // The organiser's own page links to the list and the list links back.
    $this->drupalGet('/group/' . $group->id() . '/rules');
    $this->clickLink('Rules acceptance');
    $session->addressEquals($list_path);
    $this->clickLink('Back to rules');
    $session->addressEquals('/group/' . $group->id() . '/rules');

    // Everyone else stays on the list's own address and sees the site's refusal
    // page, with no list: another member, an organiser of another group, a
    // signed-in non-member, a site manager who is not in the group and account
    // 1. A signed-out visitor is sent to sign in, with the list as the
    // destination.
    $rival = $this->createVerifiedMember('rules_rival');
    $this->createPublicGroup('Other care circle', $rival, $this->createVerifiedMember('rules_neighbour'));
    $staff = $this->createVerifiedMember('rules_staff');
    $staff->addRole('sitemanager');
    $staff->save();
    // The platform's install turns account 1's browser sign-in off, and a
    // blocked account is shown the sign-in page like a signed-out visitor; this
    // turns it on again so the refusal page is what account 1 is asked about.
    // Account 1 comes last: nothing signs it out afterwards.
    $root = User::load(1);
    $root->activate()->save();
    $root->passRaw = $this->rootUser->passRaw;
    $who = [
      'a signed-out visitor' => NULL,
      'a member' => $member,
      'an organiser of another group' => $rival,
      'a signed-in non-member' => $this->createVerifiedMember('rules_outsider'),
      'a site manager outside the group' => $staff,
      'account 1' => $root,
    ];
    foreach ($who as $label => $account) {
      if ($account === NULL) {
        $this->drupalLogout();
      }
      else {
        $this->drupalLogin($account);
      }
      $this->drupalGet($list_path);
      $url = (string) $this->getSession()->getCurrentUrl();
      $path = (string) parse_url($url, PHP_URL_PATH);
      if ($account === NULL) {
        $this->assertSame('/user/login', $path, "$label is sent to sign in.");
        parse_str((string) parse_url($url, PHP_URL_QUERY), $query);
        $this->assertArrayHasKey('destination', $query, "$label's sign-in page keeps the address asked for.");
        $this->assertStringEndsWith($list_path, '/' . ltrim((string) $query['destination'], '/'), "$label's destination is the list.");
      }
      else {
        $this->assertSame(403, $this->getSession()->getStatusCode(), "$label gets the refusal page (ended on $url).");
        $this->assertSame($list_path, $path, "$label stays on the list's address.");
        $session->elementExists('xpath', '//h1[normalize-space(.)="Access denied"]');
        $session->pageTextContains('You are not authorized to access this page.');
      }
      $session->pageTextNotContains('Organisers can read this list.');
      $session->pageTextNotContains('Accepted on');
    }
    $this->assertCount(3, $this->acceptanceRows($group), 'No visit added or changed a record.');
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
