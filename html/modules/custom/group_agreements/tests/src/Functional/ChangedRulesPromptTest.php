<?php

declare(strict_types=1);

namespace Drupal\Tests\group_agreements\Functional;

use Drupal\group\Entity\GroupInterface;
use Drupal\group_agreements\Entity\GroupRules;
use Drupal\node\Entity\Node;
use Drupal\node\NodeInterface;
use Drupal\Tests\BrowserTestBase;
use Drupal\Tests\localnodes_platform\Traits\RecipeSiteTrait;
use Drupal\user\UserInterface;

/**
 * The prompt a member sees in one group while the current rules are unaccepted.
 *
 * The site is built the way the entrypoint builds a meetup site, then the
 * checks go through the group's own pages:
 *  - a member whose last acceptance is of earlier rules is asked to read the
 *    new ones, on the group's pages only, also on pages opened before the new
 *    rules were published;
 *  - a member who joined after rules existed and never accepted is asked in
 *    words that stay true for them;
 *  - nobody else sees it: not a member of another group, not a visitor, not a
 *    signed-in person outside the group, and not on the site's home stream or
 *    a profile;
 *  - the rules page carries no prompt, and accepting removes it;
 *  - the member can still open the group's topic form and post, and nothing
 *    is queued as mail or as a notice.
 *
 * @group group_agreements
 * @group phase22_functional
 */
final class ChangedRulesPromptTest extends BrowserTestBase {

  use RecipeSiteTrait;

  /**
   * The prompt's block wrapper.
   */
  private const PROMPT = '[id="block-socialblue-group-agreements-prompt"]';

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
   * Earlier rules accepted, new rules published: asked in the group only.
   */
  public function testChangedRulesPromptShowsInTheGroupOnlyAndGoesOnceAccepted(): void {
    [$organiser, $member, $group] = $this->makeGroup();
    $session = $this->assertSession();
    $stream = '/group/' . $group->id() . '/stream';
    $rules_path = '/group/' . $group->id() . '/rules';
    $topic = $this->makeTopic($group, $organiser);

    $first = $this->publish($group, $organiser, 'Shared care — first');
    $this->container->get('group_agreements.repository')->accept($first, $member);

    // The member opens the group's pages before the new rules exist, so
    // every page below is already cached for them.
    $this->drupalLogin($member);
    $warm = [$stream, '/group/' . $group->id() . '/topics', '/node/' . $topic->id()];
    foreach ($warm as $path) {
      $this->drupalGet($path);
      $session->statusCodeEquals(200);
      $session->elementNotExists('css', self::PROMPT);
      $session->pageTextNotContains('The group rules have changed.');
    }

    $second = $this->publish($group, $organiser, 'Shared care — second', 'Added a line about sharing.');

    // The prompt shows on the group's stream and on a topic inside the group,
    // with its one control.
    foreach ([$stream, '/node/' . $topic->id()] as $path) {
      $this->drupalGet($path);
      $session->statusCodeEquals(200);
      $session->elementExists('css', self::PROMPT);
      $session->elementTextContains('css', self::PROMPT, 'The group rules have changed. Please read and accept Shared care — second.');
      $session->elementTextContains('css', self::PROMPT, 'Read the rules');
      $session->elementTextNotContains('css', self::PROMPT, 'You can keep posting while you read the new rules.');
    }

    // The group's topics page says posting stays open; the stream does not.
    $this->drupalGet('/group/' . $group->id() . '/topics');
    $session->elementTextContains('css', self::PROMPT, 'The group rules have changed. Please read and accept Shared care — second.');
    $session->elementTextContains('css', self::PROMPT, 'You can keep posting while you read the new rules.');
    $session->linkExists('Create Topic');

    // No countdown, no date and no count in the words.
    $this->drupalGet($stream);
    $text = $this->getSession()->getPage()->find('css', self::PROMPT)->getText();
    $this->assertDoesNotMatchRegularExpression('/\d/', $text, 'The prompt carries no number, date or count.');

    // The control opens the rules page, which carries no prompt of its own.
    $this->clickLink('Read the rules');
    $session->addressEquals($rules_path);
    $session->statusCodeEquals(200);
    $session->elementNotExists('css', self::PROMPT);
    $session->pageTextNotContains('The group rules have changed.');
    $session->pageTextContains('You accepted Shared care — first. Please read and accept Shared care — second.');

    // After accepting, the group's pages show no prompt.
    $this->submitForm(['I agree to the group rules' => TRUE], 'Accept rules');
    foreach (array_merge($warm, [$rules_path]) as $path) {
      $this->drupalGet($path);
      $session->statusCodeEquals(200);
      $session->elementNotExists('css', self::PROMPT);
      $session->pageTextNotContains('The group rules have changed.');
    }
    $this->assertNotNull($this->container->get('group_agreements.repository')->acceptanceOf($second, $member));

    // The organiser, who has accepted nothing, is asked in the plain words;
    // a member who accepted the current rules is not asked.
    $this->drupalLogin($organiser);
    $this->drupalGet($stream);
    $session->elementTextContains('css', self::PROMPT, 'Please read and accept Shared care — second.');
    $session->elementTextNotContains('css', self::PROMPT, 'The group rules have changed.');
  }

  /**
   * The prompt is an information message that holds its button.
   *
   * The sentence about posting is its own line after the message, not inside
   * it and not under the button.
   */
  public function testPromptIsAnInformationMessageWithItsButton(): void {
    [$organiser, $member, $group] = $this->makeGroup();
    $session = $this->assertSession();
    $first = $this->publish($group, $organiser, 'Shared care — first');
    $this->container->get('group_agreements.repository')->accept($first, $member);
    $this->publish($group, $organiser, 'Shared care — second', 'Added a line about sharing.');
    $rules_path = '/group/' . $group->id() . '/rules';
    $sentence = 'You can keep posting while you read the new rules.';
    $in_message = self::PROMPT . ' .alert.alert-info';

    $this->drupalLogin($member);
    foreach (['/group/' . $group->id() . '/topics', '/group/' . $group->id() . '/stream'] as $path) {
      $this->drupalGet($path);
      $session->statusCodeEquals(200);
      // An information message holds the words and the button; the green
      // success box is not used.
      $session->elementExists('css', $in_message);
      $session->elementNotExists('css', self::PROMPT . ' .alert-success');
      $session->elementTextContains('css', $in_message, 'The group rules have changed. Please read and accept Shared care — second.');
      $button = $this->getSession()->getPage()->find('css', $in_message . ' a.btn.btn-default');
      $this->assertNotNull($button, 'The Read the rules button is inside the information message and is a default button.');
      $this->assertSame('Read the rules', trim($button->getText()));
      $this->assertStringEndsWith($rules_path, (string) $button->getAttribute('href'));
      $session->elementNotExists('css', self::PROMPT . ' a.btn-primary');
      // The button sits in its own paragraph, under the words.
      $session->elementExists('css', $in_message . ' > p > a.btn.btn-default');
      // One button in the block, and it is the one inside the message.
      $this->assertCount(1, $this->getSession()->getPage()->findAll('css', self::PROMPT . ' a.btn'));
    }

    // The sentence is its own line after the message, on the topics page only.
    $this->drupalGet('/group/' . $group->id() . '/topics');
    $session->elementTextContains('css', self::PROMPT, $sentence);
    $session->elementTextNotContains('css', $in_message, $sentence);
    $xpath = '//*[@id="block-socialblue-group-agreements-prompt"]//*[contains(concat(" ", normalize-space(@class), " "), " alert-info ")]/following::p[normalize-space(.)="' . $sentence . '"]';
    $session->elementExists('xpath', $xpath);
    $this->drupalGet('/group/' . $group->id() . '/stream');
    $session->elementTextNotContains('css', self::PROMPT, $sentence);

    // The rules page carries no prompt.
    $this->drupalGet($rules_path);
    $session->elementNotExists('css', self::PROMPT);
  }

  /**
   * A member who never accepted is asked in words that stay true for them.
   */
  public function testMemberWhoNeverAcceptedIsAskedInPlainWords(): void {
    [$organiser, , $group] = $this->makeGroup();
    $session = $this->assertSession();
    $this->publish($group, $organiser, 'Shared care — first');

    // Joined after the rules existed.
    $late = $this->createVerifiedMember('rules_late_member');
    $group->addMember($late);
    $this->drupalLogin($late);
    $this->drupalGet('/group/' . $group->id() . '/stream');
    $session->statusCodeEquals(200);
    $session->elementExists('css', self::PROMPT);
    $session->elementTextContains('css', self::PROMPT, 'Please read and accept Shared care — first.');
    $session->elementTextNotContains('css', self::PROMPT, 'The group rules have changed.');
    $session->elementTextContains('css', self::PROMPT, 'Read the rules');
    $this->clickLink('Read the rules');
    $session->addressEquals('/group/' . $group->id() . '/rules');
    $session->elementNotExists('css', self::PROMPT);
  }

  /**
   * The prompt shows nowhere else and to nobody else.
   */
  public function testPromptIsForTheGroupAndItsMembersOnly(): void {
    [$organiser, $member, $group] = $this->makeGroup();
    $session = $this->assertSession();
    $stream = '/group/' . $group->id() . '/stream';
    $repository = $this->container->get('group_agreements.repository');

    // A second group the member belongs to, whose rules they have accepted.
    $other_organiser = $this->createVerifiedMember('rules_other_organiser');
    $other = $this->createPublicGroup('Garden helpers', $other_organiser, $member);
    $other_rules = $this->publish($other, $other_organiser, 'Garden rules — first');
    $repository->accept($other_rules, $member);

    $first = $this->publish($group, $organiser, 'Shared care — first');
    $repository->accept($first, $member);
    $this->publish($group, $organiser, 'Shared care — second', 'Added a line about sharing.');

    $this->drupalLogin($member);
    $this->drupalGet($stream);
    $session->elementExists('css', self::PROMPT);

    // Not in the other group, not on the home stream, not on a profile.
    foreach (['/group/' . $other->id() . '/stream', '/stream', '/user/' . $member->id()] as $path) {
      $this->drupalGet($path);
      $session->statusCodeEquals(200);
      $session->elementNotExists('css', self::PROMPT);
      $session->pageTextNotContains('The group rules have changed.');
      $session->pageTextNotContains('Please read and accept');
    }

    // Not for a signed-in person outside the group, nor a visitor.
    $outsider = $this->createVerifiedMember('rules_outsider');
    $this->drupalLogin($outsider);
    $this->drupalGet($stream);
    $session->statusCodeEquals(200);
    $session->elementNotExists('css', self::PROMPT);
    $session->pageTextNotContains('Please read and accept');
    $this->drupalLogout();
    $this->drupalGet($stream);
    $session->elementNotExists('css', self::PROMPT);
    $session->pageTextNotContains('Please read and accept');

    // The member sees it again once they are back: nothing was cached for
    // someone else.
    $this->drupalLogin($member);
    $this->drupalGet($stream);
    $session->elementExists('css', self::PROMPT);
  }

  /**
   * While the prompt shows, the member can still open the topic form and post.
   */
  public function testPostingStaysOpenWhileThePromptShows(): void {
    [$organiser, $member, $group] = $this->makeGroup();
    $session = $this->assertSession();
    $first = $this->publish($group, $organiser, 'Shared care — first');
    $this->container->get('group_agreements.repository')->accept($first, $member);
    $this->publish($group, $organiser, 'Shared care — second', 'Added a line about sharing.');

    $this->drupalLogin($member);
    $this->drupalGet('/group/' . $group->id() . '/topics');
    $session->elementExists('css', self::PROMPT);
    $this->clickLink('Create Topic');
    $session->statusCodeEquals(200);
    $session->fieldExists('Title');

    // The group and the visibility are already chosen by the form; the topic
    // needs a title and one type.
    $this->submitForm([
      'title[0][value]' => 'Who brings the kettle',
      'body[0][value]' => 'Say what you can bring.',
      'field_topic_type[1]' => TRUE,
    ], 'Create topic');
    $session->statusCodeEquals(200);

    $topics = $this->container->get('entity_type.manager')->getStorage('node')
      ->loadByProperties(['title' => 'Who brings the kettle']);
    $this->assertCount(1, $topics, 'The member saved a topic while the prompt showed.');
    $this->assertSame((int) $member->id(), (int) reset($topics)->getOwnerId());
  }

  /**
   * Publishing new rules, and showing the prompt, send no mail or notice.
   *
   * What a site sends it first queues: mail as jobs in the advanced queue,
   * notices as queue items, messages and activity records. Those are counted
   * before and after, and a control shows the count moves when a person joins
   * a group.
   */
  public function testPublishingSendsNoMailOrNotice(): void {
    [$organiser, $member, $group] = $this->makeGroup();

    // The control: something the site does send raises the count.
    $before_join = $this->outbox();
    $group->addMember($this->createVerifiedMember('rules_late_joiner'));
    $this->assertNotSame($before_join, $this->outbox(), 'Control: a person joining a group changes what the site has queued to send.');

    $before = $this->outbox();
    $first = $this->publish($group, $organiser, 'Shared care — first');
    $this->container->get('group_agreements.repository')->accept($first, $member);
    $this->publish($group, $organiser, 'Shared care — second', 'Added a line about sharing.');
    $this->drupalLogin($member);
    $this->drupalGet('/group/' . $group->id() . '/stream');
    $this->assertSession()->elementExists('css', self::PROMPT);
    $this->drupalGet('/group/' . $group->id() . '/rules');
    $this->assertSame($before, $this->outbox(), 'Publishing rules, accepting them and showing the prompt queue no mail, notice or activity.');
  }

  /**
   * What the site has queued to send, as counts.
   *
   * @return array<string, int>
   *   The row counts of the tables mail, notices and activity go through.
   */
  private function outbox(): array {
    $database = $this->container->get('database');
    $counts = [];
    foreach (['advancedqueue', 'queue', 'activity', 'message'] as $table) {
      if ($database->schema()->tableExists($table)) {
        $counts[$table] = (int) $database->select($table)->countQuery()->execute()->fetchField();
      }
    }
    return $counts;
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
   * A published topic inside the group.
   */
  private function makeTopic(GroupInterface $group, UserInterface $author): NodeInterface {
    $topic = Node::create([
      'type' => 'topic',
      'title' => 'Tea and talk',
      'body' => ['value' => 'Bring a cup.', 'format' => 'plain_text'],
      'field_content_visibility' => 'public',
      'uid' => $author->id(),
      'status' => NodeInterface::PUBLISHED,
    ]);
    $topic->save();
    $group->addRelationship($topic, 'group_node:topic');
    return $topic;
  }

}
