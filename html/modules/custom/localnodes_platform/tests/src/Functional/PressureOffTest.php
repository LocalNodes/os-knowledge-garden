<?php

declare(strict_types=1);

namespace Drupal\Tests\localnodes_platform\Functional;

use Drupal\block\Entity\Block;
use Drupal\node\Entity\Node;
use Drupal\node\NodeInterface;
use Drupal\Tests\BrowserTestBase;
use Drupal\Tests\localnodes_platform\Traits\RecipeSiteTrait;
use Drupal\user\UserInterface;
use Drupal\views\Entity\View;

/**
 * A site built from the meetup recipe puts no pressure on its members.
 *
 * A member meets no ranking, streak, points count, random reward or
 * missing-out prompt. Four checks hold that:
 *  - none of the named pressure modules is on;
 *  - every placed block's plugin id is on the list read from a
 *    recipe-built site, so a stock block nobody foresaw cannot rank members
 *    unnoticed;
 *  - no placed views block sorts by a count or activity field;
 *  - a member sees none of the pressure phrases on the home page, a group,
 *    an event or their own profile.
 *
 * The second part of the test (the fire section) plants one violation at a
 * time and shows each check reports it, so the checks above would notice a
 * real one. The planted items are made in the test site's own database and
 * never in a tracked file.
 *
 * Functional, because the blocks and views come from Open Social's profile
 * and the platform's install, and the recipe is applied to that site.
 *
 * @group localnodes_platform
 * @group phase22_functional
 */
final class PressureOffTest extends BrowserTestBase {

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
   * Modules that would rank, score or reward members. All stay off.
   *
   * Every name here is a name to keep off, not a module this repository ships:
   * none of them exists under html/ today (the list was written from
   * memory), so the check is what notices one arriving.
   */
  private const PRESSURE_MODULES = [
    'userpoints',
    'gamify',
    'badges',
    'achievements',
    'leaderboard',
    'social_course_statistics',
  ];

  /**
   * The block plugin ids a recipe-built meetup site places.
   *
   * Read from a recipe-built site, plus one entry that site could not show:
   * system_menu_block:account. That site had the sign-in modules on, and
   * siwe_login's install switches Open Social's account menu block off when it
   * places its own. A site with funds
   * off keeps the stock block, which only an anonymous visitor sees (a login
   * menu, no ranking). The hero block's id carries the uuid of the block
   * content the platform installs.
   */
  private const ALLOWED_BLOCK_PLUGINS = [
    'account_header_block',
    'ai_deepchat_block',
    'block_content:8bb9d4bb-f182-4afc-b138-8a4b802824e4',
    'event_add_block',
    'event_recap_block',
    'event_requests_notification',
    'group_add_block',
    'group_add_event_block',
    'group_add_topic_block',
    'group_agreements_acceptance',
    'group_agreements_prompt',
    'group_hero_block',
    'group_statistic_block',
    'local_actions_block',
    'local_tasks_block',
    'localnodes_footer',
    'membership_invite_notification',
    'membership_requests_notification',
    'post_block',
    'post_group_block',
    'post_profile_block',
    'profile_hero_block',
    'profile_statistic_block',
    'search_content_block',
    'search_hero_block',
    'siwe_login_block',
    'social_ai_overview',
    'social_ai_related_content',
    'social_event_invite_block',
    'social_group_tags_block',
    'social_invite_actions_block',
    'social_page_title_block',
    'social_tags_block',
    'system_branding_block',
    'system_breadcrumb_block',
    'system_main_block',
    'system_menu_block:account',
    'system_menu_block:footer',
    'system_menu_block:main',
    'system_messages_block',
    'title_with_sorts_block',
    'topic_add_block',
    'views_block:activity_stream-block_stream_homepage',
    'views_block:activity_stream_group-block_stream_group',
    'views_block:activity_stream_profile-block_1',
    'views_block:event_enrollments-event_enrollments',
    'views_block:events-block_events_on_profile',
    'views_block:group_managers-block_list_managers',
    'views_block:group_members-block_newest_members',
    'views_block:groups-block_user_groups',
    'views_block:latest_topics-block_latest_topics',
    'views_block:latest_topics-group_topics_block',
    'views_block:managers-event_managers',
    'views_block:newest_groups-block_newest_groups',
    'views_block:newest_users-block_newest_users',
    'views_block:topics-block_user_topics',
    'views_block:upcoming_events-block_community_events',
    'views_block:upcoming_events-block_my_upcoming_events',
    'views_block:upcoming_events-upcoming_events_group',
    'views_exposed_filter_block:events-events_overview',
    'views_exposed_filter_block:following-following',
    'views_exposed_filter_block:group_events-page_group_events',
    'views_exposed_filter_block:group_members-page_group_members',
    'views_exposed_filter_block:group_topics-page_group_topics',
    'views_exposed_filter_block:groups-page_user_groups',
    'views_exposed_filter_block:latest_topics-page_latest_topics',
    'views_exposed_filter_block:newest_groups-page_all_groups',
    'views_exposed_filter_block:newest_users-page_newest_users',
    'views_exposed_filter_block:search_content-page',
    'views_exposed_filter_block:search_groups-page',
    'views_exposed_filter_block:search_users-page',
    'views_exposed_filter_block:topics-page_profile',
    'views_exposed_filter_block:upcoming_events-page_community_events',
  ];

  /**
   * A sort field or sort id that counts or ranks.
   */
  private const COUNT_SORT = '/count|total|activity|points|score|rank|streak/i';

  /**
   * Words and phrases a member never meets, whole words, any case.
   */
  private const PHRASES = [
    'streak',
    'points',
    'leaderboard',
    'top members',
    'most active',
    'missing out',
    "don't miss",
    'random reward',
  ];

  private UserInterface $member;

  private UserInterface $organiser;

  private int $groupId;

  private int $eventId;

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
    $this->eventId = (int) $this->createGroupEvent('Seedling swap', $this->organiser, $group)->id();
  }

  /**
   * The clean site passes every check, and each check fires on a plant.
   */
  public function testMeetupSiteHasNoPressureFeatures(): void {
    // The recipe wrote to this site: its own setting reads back, and its
    // modules are on.
    $this->assertSame('daily', $this->config('social_swiftmail.settings')->get('template_frequencies.create_comment_reply'), 'The recipe ran against this test site.');
    $handler = $this->container->get('module_handler');
    foreach (['social_event_an_enroll', 'social_event_max_enroll', 'social_content_report'] as $module) {
      $this->assertTrue($handler->moduleExists($module), "$module is on after the meetup recipe.");
    }

    // The clean site.
    $this->assertSame([], $this->pressureModulesOn(self::PRESSURE_MODULES), 'No pressure module is on.');

    $placed = $this->placedBlockPlugins();
    $this->assertGreaterThan(0, count($placed), 'The block check read the site\'s enabled blocks.');
    $this->assertSame([], $this->blockFindings(self::ALLOWED_BLOCK_PLUGINS), 'Every placed block is on the list.');

    $this->assertGreaterThan(0, count($this->placedViewsBlocks()), 'The sort check read the site\'s placed views blocks.');
    $this->assertSame([], $this->sortFindings(), 'No placed views block sorts by a count or an activity field.');

    $this->drupalLogin($this->member);
    $this->assertSame([], $this->phraseFindings(), 'The member meets no pressure phrase.');

    // The fire section: one planted violation at a time. A change that
    // makes the pages or the site fail to render shows up as the check
    // failing to find its plant.
    // 1. A phrase. A community-visible topic reaches the home page through
    // the latest-topics block.
    $streak = Node::create([
      'type' => 'topic',
      'title' => 'Keep your streak going',
      'body' => ['value' => '<p>A topic.</p>', 'format' => 'basic_html'],
      'field_content_visibility' => 'community',
      'uid' => $this->organiser->id(),
      'status' => NodeInterface::PUBLISHED,
    ]);
    $streak->save();
    $this->runActivityQueues();
    $this->drupalLogin($this->member);
    $findings = $this->phraseFindings();
    $this->assertContains('/ shows "streak"', $findings, "The phrase check did not find the streak topic on the home page. It found:\n" . (implode("\n", $findings) ?: '(nothing)'));
    $streak->delete();

    // 2. A block outside the list.
    $default = (string) $this->config('system.theme')->get('default');
    Block::create([
      'id' => 'pressure_fire_block',
      'theme' => $default,
      'region' => 'content',
      'plugin' => 'system_powered_by_block',
      'settings' => ['id' => 'system_powered_by_block', 'label' => 'Powered', 'label_display' => '0', 'provider' => 'system'],
      'status' => TRUE,
    ])->save();
    $findings = $this->blockFindings(self::ALLOWED_BLOCK_PLUGINS);
    $this->assertContains('block pressure_fire_block places system_powered_by_block', $findings, "The block check did not find the planted block. It found:\n" . (implode("\n", $findings) ?: '(nothing)'));
    Block::load('pressure_fire_block')->delete();
    $this->assertSame([], $this->blockFindings(self::ALLOWED_BLOCK_PLUGINS), 'The planted block is gone and the block check is clean again.');

    // 3. A count sort on one placed view's display.
    $view = View::load('latest_topics');
    $this->assertNotNull($view, 'The latest_topics view exists.');
    $original = $view->get('display');
    $displays = $original;
    $displays['block_latest_topics']['display_options']['defaults']['sorts'] = FALSE;
    $displays['block_latest_topics']['display_options']['sorts'] = [
      'comment_count' => [
        'id' => 'comment_count',
        'table' => 'comment_entity_statistics',
        'field' => 'comment_count',
        'relationship' => 'none',
        'group_type' => 'group',
        'admin_label' => '',
        'order' => 'DESC',
        'exposed' => FALSE,
        'expose' => ['label' => ''],
        'plugin_id' => 'standard',
      ],
    ];
    $view->set('display', $displays)->save();
    $findings = $this->sortFindings();
    $this->assertContains('view latest_topics display block_latest_topics sorts by comment_count', $findings, "The sort check did not find the planted count sort. It found:\n" . (implode("\n", $findings) ?: '(nothing)'));
    $view = View::load('latest_topics');
    $view->set('display', $original)->save();
    $this->assertSame([], $this->sortFindings(), 'The planted sort is gone and the sort check is clean again.');

    // 4. A pressure module on. The natural stand-in is
    // social_course_statistics, but no module of that name (or any other on
    // the list) exists under html/, so it cannot be installed. The check takes
    // its list as an argument, so it is given one module that does exist: a
    // module this site leaves off, switched on after the site was built.
    $this->assertSame([], $this->pressureModulesOn(['localnodes_messages']), 'The stand-in module is off to begin with.');
    $this->container->get('module_installer')->install(['localnodes_messages']);
    $this->rebuildAll();
    $this->assertSame(['module localnodes_messages is on'], $this->pressureModulesOn(['localnodes_messages']), 'The module check reports a module that is on.');
  }

  /**
   * Runs the queues that turn a new topic into a home-page stream item.
   *
   * Open Social builds activity through queues that cron works off; the test
   * works them off by hand, a few rounds because each stage queues the next.
   */
  private function runActivityQueues(): void {
    $queues = $this->container->get('queue');
    $workers = $this->container->get('plugin.manager.queue_worker');
    for ($round = 0; $round < 3; $round++) {
      foreach (['activity_logger_message', 'activity_creator_logger', 'activity_creator_activities'] as $name) {
        $queue = $queues->get($name);
        $worker = $workers->createInstance($name);
        while ($item = $queue->claimItem()) {
          $worker->processItem($item->data);
          $queue->deleteItem($item);
        }
      }
    }
  }

  /**
   * Which of these modules are on.
   *
   * @param string[] $names
   *   Module machine names.
   *
   * @return string[]
   *   One finding per module that is on.
   */
  private function pressureModulesOn(array $names): array {
    $handler = $this->container->get('module_handler');
    $findings = [];
    foreach ($names as $name) {
      if ($handler->moduleExists($name)) {
        $findings[] = sprintf('module %s is on', $name);
      }
    }
    return $findings;
  }

  /**
   * The enabled blocks in the default theme, as block id => plugin id.
   *
   * @return string[]
   *   The plugin id of each enabled block.
   */
  private function placedBlockPlugins(): array {
    $default = (string) $this->config('system.theme')->get('default');
    $plugins = [];
    foreach (Block::loadMultiple() as $id => $block) {
      if ($block->getTheme() === $default && $block->status()) {
        $plugins[(string) $id] = (string) $block->getPluginId();
      }
    }
    return $plugins;
  }

  /**
   * Placed blocks whose plugin id is outside the allowed list.
   *
   * @param string[] $allowed
   *   The allowed plugin ids.
   *
   * @return string[]
   *   One finding per block.
   */
  private function blockFindings(array $allowed): array {
    $findings = [];
    foreach ($this->placedBlockPlugins() as $id => $plugin) {
      if (!in_array($plugin, $allowed, TRUE)) {
        $findings[] = sprintf('block %s places %s', $id, $plugin);
      }
    }
    return $findings;
  }

  /**
   * The placed views blocks as plugin id => [view id, display id].
   *
   * @return array<string, array{0: string, 1: string}>
   *   The views blocks among the placed blocks.
   */
  private function placedViewsBlocks(): array {
    $views = [];
    foreach ($this->placedBlockPlugins() as $plugin) {
      if (str_starts_with($plugin, 'views_block:')) {
        [$view_id, $display_id] = explode('-', substr($plugin, strlen('views_block:')), 2) + [1 => ''];
        $views[$plugin] = [$view_id, $display_id];
      }
    }
    return $views;
  }

  /**
   * Placed views blocks that sort by a count or an activity field.
   *
   * The pattern is matched against each sort's field and id only. The table
   * is left out: the stream's clean sorts are on the activity table's
   * created column.
   *
   * @return string[]
   *   One finding per view, display and sort.
   */
  private function sortFindings(): array {
    $findings = [];
    foreach ($this->placedViewsBlocks() as [$view_id, $display_id]) {
      $view = View::load($view_id);
      if ($view === NULL) {
        $findings[] = sprintf('view %s is placed but does not exist', $view_id);
        continue;
      }
      $displays = $view->get('display');
      $display = $displays[$display_id] ?? NULL;
      if ($display === NULL) {
        $findings[] = sprintf('view %s has no display %s', $view_id, $display_id);
        continue;
      }
      $own = isset($display['display_options']['sorts'])
        && ($display['display_options']['defaults']['sorts'] ?? TRUE) === FALSE;
      $sorts = $own ? $display['display_options']['sorts'] : ($displays['default']['display_options']['sorts'] ?? []);
      foreach ((array) $sorts as $key => $sort) {
        $field = (string) ($sort['field'] ?? '');
        $id = (string) ($sort['id'] ?? $key);
        foreach ([$field, $id] as $name) {
          if (preg_match(self::COUNT_SORT, $name)) {
            $findings[] = sprintf('view %s display %s sorts by %s', $view_id, $display_id, $name);
            break;
          }
        }
      }
    }
    return array_values(array_unique($findings));
  }

  /**
   * Pressure phrases on the four pages, as the signed-in member reads them.
   *
   * Each page must be a real one (status 200 and its own title) before its
   * text counts: a refusal or a sign-in page has no phrases either.
   *
   * @return string[]
   *   One finding per page and phrase, as "/path shows "phrase"".
   */
  private function phraseFindings(): array {
    $pages = [
      '/' => NULL,
      '/group/' . $this->groupId => 'Garden helpers',
      '/node/' . $this->eventId => 'Seedling swap',
      '/user/' . $this->member->id() => 'garden_member',
    ];
    $findings = [];
    foreach ($pages as $path => $title) {
      $this->drupalGet($path === '/' ? '<front>' : $path);
      $this->assertSession()->statusCodeEquals(200);
      $text = $this->renderedPageText();
      if ($title === NULL) {
        $this->assertSession()->linkByHrefExists('/user/logout');
      }
      else {
        $this->assertStringContainsString($title, $text, "The page $path shows its own title.");
      }
      foreach (self::PHRASES as $phrase) {
        if (preg_match('/(?<![\p{L}\p{N}])' . preg_quote($phrase, '/') . '(?![\p{L}\p{N}])/iu', $text)) {
          $findings[] = sprintf('%s shows "%s"', $path, $phrase);
        }
      }
    }
    return $findings;
  }

}
