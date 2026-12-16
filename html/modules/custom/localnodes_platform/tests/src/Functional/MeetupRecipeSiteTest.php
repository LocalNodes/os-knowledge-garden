<?php

declare(strict_types=1);

namespace Drupal\Tests\localnodes_platform\Functional;

use Drupal\activity_send_email\Plugin\ActivityDestination\EmailActivityDestination;
use Drupal\field\Entity\FieldConfig;
use Drupal\node\NodeInterface;
use Drupal\Tests\BrowserTestBase;
use Drupal\Tests\localnodes_platform\Traits\RecipeSiteTrait;
use Drupal\user\Entity\User;

/**
 * The defaults of a site built from the meetup recipe.
 *
 * The site is built the way the entrypoint builds one (platform first, then
 * the recipe's modules by the normal installer, then the recipe), and these
 * checks read what a fresh meetup site starts with:
 *  - the four modules, the report reasons and the module config files;
 *  - the two member export modules off, and no export action on the people
 *    list;
 *  - daily email for the kinds a member can change on their own form, with
 *    the mentions and the confirmations of the member's own act left
 *    immediate, and no email kind left undecided;
 *  - a member's own saved choice beating the site default;
 *  - profile email hidden, no private messages, iCal-only add to calendar and
 *    account-free sign-up off by default;
 *  - a group made through the group form getting its welcome.
 *
 * Which setting the email checks read: social_swiftmail.settings,
 * template_frequencies.<message template id>, the key Open Social's own
 * settings form writes and the key its mail sender falls back to when a
 * member has no row of their own. The email kinds are found this way: a
 * message template whose activity_logger destinations include email
 * (EmailActivityDestination::getSendEmailMessageTemplates()).
 *
 * @group localnodes_platform
 * @group phase22_functional
 */
final class MeetupRecipeSiteTest extends BrowserTestBase {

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
   * Email kinds the site default makes daily.
   *
   * Every one of these is on the member's own email form.
   */
  private const DAILY = [
    'create_post_profile',
    'create_comment_reply',
    'create_comment_post_profile',
    'create_like_node_or_post',
    'member_added_by_event_organiser',
    'create_comment_author_node_post',
    'join_to_group',
    'request_event_enrollment',
    'activity_on_events_im_organizing',
    'request_to_join_a_group',
    'create_comment_following_node',
    'create_content_in_joined_group',
  ];

  /**
   * Email kinds on the member's form that stay immediate.
   *
   * The mentions of the member, and the confirmations of the member's own
   * act: a group request approved, an event sign-up confirmed, a bulk action
   * finished.
   */
  private const STAYS_IMMEDIATE = [
    'create_mention_post',
    'create_mention_comment',
    'create_comment_reply_mention',
    'approve_request_join_group',
    'user_was_enrolled_to_event',
    'background_process_finished',
  ];

  /**
   * Email kinds a member cannot change on their own form.
   *
   * They keep stock's setting, immediate: content_reported is shown only to a
   * person who may view reports, and event_request_approved is not on the
   * form at all.
   */
  private const NOT_ON_FORM = [
    'content_reported',
    'event_request_approved',
  ];

  /**
   * The three community-update selects of the member's form.
   *
   * They are not message templates and offer only Always and Never; the site
   * keeps stock's Always for them, so the daily default does not
   * reach them.
   */
  private const COMMUNITY_UPDATES = [
    'localnodes_newsletter',
    'event_enrollees',
    'flexible_group_bulk_mailing',
  ];

  /**
   * The modules the meetup site turns on.
   */
  private const MEETUP_MODULES = [
    'social_event_an_enroll',
    'social_event_max_enroll',
    'social_content_report',
    'localnodes_group_seeds',
    'group_agreements',
  ];

  /**
   * The member export modules a meetup site leaves off.
   *
   * The event export module brings the people-list export with it, so both
   * stay off until the access rules for that export are in place.
   */
  private const EXPORT_MODULES_LEFT_OFF = [
    'social_event_enrolments_export',
    'social_user_export',
  ];

  /**
   * The modules a site without private messages leaves off.
   */
  private const MESSAGE_MODULES = ['private_message', 'social_private_message', 'localnodes_messages'];

  /**
   * The four module config files the report module adds.
   */
  private const REPORT_CONFIG_FILES = [
    'social_content_report.authenticated_taxonomy_permissions',
    'social_content_report.contentmanager_taxonomy_permissions',
    'social_content_report.sitemanager_taxonomy_permissions',
    'social_content_report.verified_taxonomy_permissions',
  ];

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
  }

  /**
   * The modules are on, the report reasons exist, the config files applied.
   */
  public function testModulesReasonsAndConfigFilesArePresent(): void {
    $handler = $this->container->get('module_handler');
    foreach (self::MEETUP_MODULES as $module) {
      $this->assertTrue($handler->moduleExists($module), "$module is on after the meetup recipe.");
    }

    $terms = $this->container->get('entity_type.manager')->getStorage('taxonomy_term')
      ->loadByProperties(['vid' => 'report_reasons']);
    $names = array_map(static fn($term): string => (string) $term->label(), array_values($terms));
    sort($names);
    $this->assertSame(['Abuse', 'Other', 'Spam'], $names, 'The report reasons are Abuse, Spam and Other.');

    $applied = (array) $this->config('config_modify.applied')->get('files');
    foreach (self::REPORT_CONFIG_FILES as $file) {
      $this->assertContains($file, $applied, "config_modify applied $file.");
    }
  }

  /**
   * Neither export module is on, and the people list offers no export.
   */
  public function testNoMemberExportIsOnAndThePeopleListOffersNone(): void {
    $handler = $this->container->get('module_handler');
    $installed = (array) $this->config('core.extension')->get('module');
    foreach (self::EXPORT_MODULES_LEFT_OFF as $module) {
      $this->assertFalse($handler->moduleExists($module), "$module is off after the meetup recipe.");
      $this->assertArrayNotHasKey($module, $installed, "$module is not in the installed module list.");
    }
    $this->assertFalse(
      $this->container->get('plugin.manager.action')->hasDefinition('social_user_export_user_action'),
      'The export action does not exist on the site.'
    );

    // Account 1 is offered every action the list has, so an export action
    // that existed would show here.
    $root = User::load(1);
    $root->activate()->setPassword('Account-one-pass-1')->save();
    $root->passRaw = 'Account-one-pass-1';
    $this->drupalLogin($root);
    $this->drupalGet('/admin/people');
    $this->assertSession()->statusCodeEquals(200);
    $options = $this->getSession()->getPage()->findAll('xpath', "//select[@name='action']/option[@value!='']");
    $this->assertNotEmpty($options, 'The people list offers bulk actions, so the check below reads something.');
    foreach ($options as $option) {
      $this->assertStringNotContainsStringIgnoringCase('export', $option->getText() . ' ' . $option->getValue(), 'The people list offers no export action.');
    }
  }

  /**
   * Every email kind has a decided default, and each daily one reads daily.
   */
  public function testEveryEmailKindIsDecidedAndTheDailyOnesAreDaily(): void {
    $kinds = array_keys(EmailActivityDestination::getSendEmailMessageTemplates());
    sort($kinds);
    $this->assertNotEmpty($kinds, 'The site has email message templates to classify.');

    $decided = array_merge(self::DAILY, self::STAYS_IMMEDIATE, self::NOT_ON_FORM);
    $this->assertSame([], array_values(array_diff($kinds, $decided)), 'Every email kind is in DAILY, STAYS_IMMEDIATE or NOT_ON_FORM (an unclassified kind is named here).');
    $this->assertSame([], array_values(array_diff($decided, $kinds)), 'Every classified email kind exists on the site (a kind that is gone is named here).');
    $this->assertSame($decided, array_values(array_unique($decided)), 'No email kind is in two lists.');

    $frequencies = (array) $this->config('social_swiftmail.settings')->get('template_frequencies');
    $not_daily = [];
    foreach (self::DAILY as $id) {
      if (($frequencies[$id] ?? NULL) !== 'daily') {
        $not_daily[] = $id . ' reads ' . var_export($frequencies[$id] ?? NULL, TRUE);
      }
    }
    $this->assertSame([], $not_daily, 'Every DAILY email kind reads daily in social_swiftmail.settings (the id is named here).');
  }

  /**
   * The kinds that stay immediate, and the ones off the form, keep stock's.
   */
  public function testMentionsConfirmationsAndHiddenKindsStayImmediate(): void {
    $frequencies = (array) $this->config('social_swiftmail.settings')->get('template_frequencies');
    $changed = [];
    foreach (array_merge(self::STAYS_IMMEDIATE, self::NOT_ON_FORM) as $id) {
      $value = $frequencies[$id] ?? 'immediately';
      if ($value !== 'immediately') {
        $changed[] = $id . ' reads ' . var_export($value, TRUE);
      }
    }
    $this->assertSame([], $changed, 'Mentions, confirmations of the member\'s own act and kinds off the form read immediately (the id is named here).');
  }

  /**
   * A member's own form shows each kind at its default, and their choice wins.
   */
  public function testMemberFormShowsDefaultsAndTheMembersOwnChoiceWins(): void {
    $member = $this->createVerifiedMember('mail_member');
    $this->drupalLogin($member);
    $this->drupalGet('/user/' . $member->id() . '/edit');
    $this->assertSession()->statusCodeEquals(200);

    // Every kind on the form is one of the classified ones, and each shows
    // its default.
    $on_form = $this->emailSelectsOnForm();
    $this->assertNotEmpty($on_form, 'The member\'s form has email selects.');
    $expected = array_merge(
      array_fill_keys(self::DAILY, 'daily'),
      array_fill_keys(self::STAYS_IMMEDIATE, 'immediately'),
    );
    $this->assertSame(array_keys($expected), array_keys(array_intersect_key($expected, $on_form)), 'Every DAILY and STAYS_IMMEDIATE kind is on the member\'s form.');
    $unclassified = array_values(array_diff(array_keys($on_form), array_keys($expected), self::NOT_ON_FORM, self::COMMUNITY_UPDATES));
    $this->assertSame([], $unclassified, 'No email kind on the member\'s form is unclassified (the id is named here).');
    $templates = array_keys(EmailActivityDestination::getSendEmailMessageTemplates());
    $this->assertSame([], array_values(array_intersect(self::COMMUNITY_UPDATES, $templates)), 'The community updates are not message templates, so the daily map does not reach them.');
    $shown = [];
    foreach ($expected as $id => $value) {
      if (($on_form[$id] ?? NULL) !== $value) {
        $shown[] = $id . ' shows ' . var_export($on_form[$id] ?? NULL, TRUE) . ' and should show ' . $value;
      }
    }
    $this->assertSame([], $shown, 'The form shows each kind at its default (the id is named here).');

    // The member picks Immediately for one daily kind and saves.
    $chosen = 'create_post_profile';
    $group = $this->emailFieldGroup($chosen);
    $this->submitForm(["email_notifications[$group][$chosen]" => 'immediately'], 'Save');
    $this->assertSession()->statusCodeEquals(200);

    $row = $this->container->get('database')->select('user_activity_send', 'uas')
      ->fields('uas', ['frequency'])
      ->condition('uas.uid', $member->id())
      ->condition('uas.destination', 'email')
      ->condition('uas.message_template', $chosen)
      ->execute()->fetchField();
    $this->assertSame('immediately', $row, 'The member\'s own choice is stored.');

    $this->drupalGet('/user/' . $member->id() . '/edit');
    $this->assertSame('immediately', $this->emailSelectsOnForm()[$chosen] ?? NULL, 'The form shows the member\'s own choice.');

    // The site default is untouched by the member's choice.
    $this->assertSame('daily', $this->config('social_swiftmail.settings')->get('template_frequencies.' . $chosen), 'The site default still reads daily.');
  }

  /**
   * Profile email is hidden, messages are off, calendar and sign-up defaults.
   */
  public function testProfileMessagesCalendarAndSignUpDefaults(): void {
    $this->assertFalse((bool) $this->config('social_profile.settings')->get('social_profile_show_email'), 'The profile email is hidden by default.');

    // No member sees another member's address, on the real page.
    $member = $this->createVerifiedMember('private_member');
    $other = $this->createVerifiedMember('curious_member');
    $this->drupalLogin($other);
    $this->drupalGet('/user/' . $member->id() . '/information');
    $this->assertSession()->statusCodeEquals(200);
    $this->assertStringNotContainsString((string) $member->getEmail(), $this->renderedPageText(), 'Another member\'s page does not show the address.');

    $handler = $this->container->get('module_handler');
    foreach (self::MESSAGE_MODULES as $module) {
      $this->assertFalse($handler->moduleExists($module), "$module is off.");
    }

    $calendar = $this->config('social_event_addtocal.settings');
    $this->assertTrue($calendar->get('enable_add_to_calendar'), 'Add to calendar is on.');
    $this->assertSame(['ical'], $calendar->get('allowed_calendars'), 'Add to calendar offers only iCal.');

    $field = FieldConfig::loadByName('node', 'event', 'field_event_an_enroll');
    $this->assertNotNull($field, 'Events carry the account-free sign-up field.');
    $default = $field->getDefaultValueLiteral();
    $this->assertSame(0, (int) ($default[0]['value'] ?? 0), 'Account-free sign-up defaults to off.');
  }

  /**
   * A group made through the group form gets one welcome from its creator.
   */
  public function testGroupMadeThroughTheFormGetsOneWelcome(): void {
    $creator = $this->createVerifiedMember('garden_founder');
    $this->drupalLogin($creator);
    $this->drupalGet('/group/add/flexible_group');
    $this->assertSession()->statusCodeEquals(200);
    $this->submitForm([
      'label[0][value]' => 'Seed swap friends',
      'field_flexible_group_visibility' => 'community',
      'field_group_allowed_visibility[community]' => TRUE,
      'field_group_allowed_visibility[group]' => TRUE,
      'field_group_allowed_join_method' => 'direct',
    ], 'Save');

    $storage = $this->container->get('entity_type.manager')->getStorage('group');
    $groups = $storage->loadByProperties(['label' => 'Seed swap friends']);
    $this->assertCount(1, $groups, 'The group form saved one group.');
    $group = reset($groups);

    $topics = [];
    foreach ($group->getRelationships('group_node:topic') as $relationship) {
      $topics[] = $relationship->getEntity();
    }
    $this->assertCount(1, $topics, 'The new group holds exactly one topic.');
    $welcome = $topics[0];
    $this->assertInstanceOf(NodeInterface::class, $welcome);
    $this->assertSame('Say Hello', $welcome->label(), 'The topic is the welcome.');
    $this->assertSame((int) $creator->id(), (int) $welcome->getOwnerId(), 'The welcome is authored by the account that made the group.');

    $this->drupalGet('/node/' . $welcome->id() . '/edit');
    $this->assertSession()->statusCodeEquals(200);
  }

  /**
   * The selects of the email notification section of the user form.
   *
   * @return array<string, string>
   *   The selected value by message template id.
   */
  private function emailSelectsOnForm(): array {
    $found = [];
    $selects = $this->getSession()->getPage()->findAll('css', 'select[name^="email_notifications["]');
    foreach ($selects as $select) {
      if (!preg_match('/^email_notifications\[[a-z_]+\]\[([a-z0-9_]+)\]$/', (string) $select->getAttribute('name'), $match)) {
        continue;
      }
      $found[$match[1]] = (string) $select->getValue();
    }
    return $found;
  }

  /**
   * The fieldset a message template sits under on the member's form.
   */
  private function emailFieldGroup(string $id): string {
    foreach ($this->getSession()->getPage()->findAll('css', 'select[name^="email_notifications["]') as $select) {
      if (preg_match('/^email_notifications\[([a-z_]+)\]\[' . preg_quote($id, '/') . '\]$/', (string) $select->getAttribute('name'), $match)) {
        return $match[1];
      }
    }
    $this->fail("The member's form has no select for $id.");
  }

}
