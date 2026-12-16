<?php

declare(strict_types=1);

namespace Drupal\Tests\localnodes_moderation\Functional;

use Drupal\views\Entity\View;

/**
 * The site's list of reports shows nothing of a members-only group.
 *
 * The site manager sees and closes reports on items outside members-only
 * groups. A report on an item inside one has no row, no count and no word
 * on the site's list, on a copy of that list or on another list that reaches
 * report rows; its close address refuses; its record cannot be opened. That
 * holds for the site manager and for the administrator alike, each outside
 * the group and as a plain member of it.
 *
 * @group localnodes_moderation
 * @group phase22_functional
 */
final class SiteReportsListTest extends ModerationBrowserTestBase {

  /** Words that must never reach a site role outside the group. */
  private const SECRET = ['Rota secret', 'Supper secret', 'Compost secret', 'Reply secret', 'Hidden reason', 'Garden Committee', 'Only for neighbours secret'];

  public function testTheSiteListLeavesOutMembersOnlyReports(): void {
    $this->person('sm', ['verified', 'sitemanager']);
    $this->person('sm_in', ['verified', 'sitemanager']);
    $this->person('site_admin', ['verified', 'administrator']);
    $this->person('admin_in', ['verified', 'administrator']);
    $open = $this->group('Maple Street Neighbors', 'public', 'rosa');
    $closed = $this->group('Garden Committee', 'members', 'rosa');
    foreach ([$open, $closed] as $group) {
      $group->addMember($this->person('rosa'), ['group_roles' => ['flexible_group-group_manager']]);
      foreach (['kit', 'sam', 'priya'] as $name) {
        $group->addMember($this->person($name));
      }
    }
    $closed->addMember($this->person('sm_in'));
    $closed->addMember($this->person('admin_in'));

    // Outside members-only groups.
    $shown = [];
    $topic = $this->page('topic', 'Street party notes', 'kit', $open, 'public');
    $shown[] = $this->report($this->post('Free seeds for anyone who clicks.', 'kit', $open, '1'), 'sam', 'Spam');
    $shown[] = $this->report($topic, 'sam', 'Other', 'Looks like a scam link.');
    $shown[] = $this->report($this->page('event', 'Street party', 'kit', $open, 'public'), 'priya', 'Abuse');
    $shown[] = $this->report($this->reply($topic, 'A rude reply to the notes.', 'kit'), 'priya', 'Other', 'This is unkind.');
    $shown[] = $this->report($this->post('Hello from outside any group.', 'kit'), 'sam', 'Spam');

    // Inside a members-only scope.
    $secret_topic = $this->page('topic', 'Rota secret', 'kit', $closed);
    $hidden = [
      $this->report($secret_topic, 'sam', 'Other', 'Hidden reason one'),
      $this->report($this->page('event', 'Supper secret', 'kit', $closed), 'sam', 'Other', 'Hidden reason two'),
      $this->report($this->post('Compost secret words.', 'kit', $closed, '3'), 'priya', 'Other', 'Hidden reason three'),
      $this->report($this->reply($secret_topic, 'Reply secret words.', 'kit'), 'priya', 'Other', 'Hidden reason four'),
      // An item for group members only, in a group anyone can read.
      $this->report($this->page('topic', 'Only for neighbours secret', 'kit', $open, 'group'), 'sam', 'Other', 'Hidden reason five'),
    ];

    // A copy of the list, a copy with one row a page, and a list of pages
    // that reaches report rows through a relationship; each with and
    // without the list's own access rewriting.
    $paths = ['/admin/content/reports'];
    foreach ([TRUE, FALSE] as $rewrite) {
      $suffix = $rewrite ? 'on' : 'off';
      $copy = View::load('report_overview')->createDuplicate();
      $copy->set('id', "report_copy_$suffix");
      $display = $copy->get('display');
      foreach ($display as $id => &$one) {
        if (isset($one['display_options']['path'])) {
          $one['display_options']['path'] = "admin/content/report-copy-$suffix";
        }
        if (isset($one['display_options']['menu'])) {
          unset($one['display_options']['menu']);
        }
      }
      unset($one);
      $display['default']['display_options']['query']['options']['disable_sql_rewrite'] = !$rewrite;
      $copy->set('display', $display)->save();
      $paths[] = "/admin/content/report-copy-$suffix";

      View::create([
        'id' => "reported_pages_$suffix", 'label' => 'Reported pages', 'base_table' => 'node_field_data', 'base_field' => 'nid',
        'display' => [
          'default' => ['id' => 'default', 'display_plugin' => 'default', 'position' => 0, 'display_options' => [
            'access' => ['type' => 'perm', 'options' => ['perm' => 'view inappropriate reports']],
            'query' => ['type' => 'views_query', 'options' => ['disable_sql_rewrite' => !$rewrite]],
            'pager' => ['type' => 'none', 'options' => ['offset' => 0]],
            'style' => ['type' => 'default'], 'row' => ['type' => 'fields'],
            'relationships' => ['flag_relationship' => [
              'id' => 'flag_relationship', 'table' => 'node_field_data', 'field' => 'flag_relationship',
              'relationship' => 'none', 'required' => TRUE, 'flag' => 'report_node', 'user_scope' => 'any',
              'entity_type' => 'node', 'plugin_id' => 'flag_relationship',
            ]],
            'fields' => ['title' => [
              'id' => 'title', 'table' => 'node_field_data', 'field' => 'title', 'entity_type' => 'node',
              'entity_field' => 'title', 'plugin_id' => 'field', 'label' => '',
            ]],
          ]],
          'page_1' => ['id' => 'page_1', 'display_plugin' => 'page', 'position' => 1, 'display_options' => ['path' => "admin/content/reported-pages-$suffix"]],
        ],
      ])->save();
      $paths[] = "/admin/content/reported-pages-$suffix";
    }
    // One row a page: two reports on pages exist, one of them members-only.
    $one = View::load('report_copy_off')->createDuplicate();
    $one->set('id', 'report_copy_one');
    $display = $one->get('display');
    foreach ($display as &$each) {
      if (isset($each['display_options']['path'])) {
        $each['display_options']['path'] = 'admin/content/report-copy-one';
      }
    }
    unset($each);
    $display['default']['display_options']['pager'] = ['type' => 'full', 'options' => ['items_per_page' => 1, 'offset' => 0]];
    $one->set('display', $display)->save();
    $this->container->get('router.builder')->rebuild();

    foreach (['sm', 'sm_in', 'site_admin', 'admin_in'] as $who) {
      $this->drupalLogin($this->people[$who]);
      foreach ($paths as $path) {
        $this->drupalGet($path);
        $this->assertSame(200, $this->getSession()->getStatusCode(), "$who opens $path");
        $source = $this->getSession()->getPage()->getContent();
        foreach (self::SECRET as $word) {
          $this->assertStringNotContainsString($word, $source, "$who on $path: nothing of a members-only report ($word).");
        }
        // A list of reports shows the reporter's words; a list of pages, the title.
        $this->assertStringContainsString(str_contains($path, 'reported-pages') ? 'Street party notes' : 'Looks like a scam link.', $source, "$who on $path: a report outside members-only groups is listed.");
      }
      if ($who === 'sm') {
        // The site's own list: each row's reporter, item, reason and words.
        $this->drupalGet('/admin/content/reports');
        $text = $this->getSession()->getPage()->getText();
        foreach (['sam', 'priya', 'kit', 'Spam', 'Abuse', 'Looks like a scam link.', 'This is unkind.'] as $word) {
          $this->assertStringContainsString($word, $text);
        }
        $this->assertCount(count($shown), $this->getSession()->getPage()->findAll('css', 'table tbody tr'), 'One row for each report outside members-only groups, and no other.');
        // Nothing to show (no report is closed yet): the sentence stands in
        // the admin theme's card, as the rows do.
        $this->drupalGet('/admin/content/reports', ['query' => ['field_status_value' => '0']]);
        $this->assertCount(0, $this->getSession()->getPage()->findAll('css', 'table tbody tr'));
        $card = $this->getSession()->getPage()->find('css', '.view-empty .gin-layer-wrapper');
        $this->assertNotNull($card, 'An empty list has its card.');
        $this->assertSame('No reports match these filters.', trim($card->getText()));
      }
      // One row a page over five listed reports: five pages, never ten.
      $this->drupalGet('/admin/content/report-copy-one');
      $this->assertCount(1, $this->getSession()->getPage()->findAll('css', 'table tbody tr'));
      $this->drupalGet('/admin/content/report-copy-one', ['query' => ['page' => count($shown) - 1]]);
      $this->assertCount(1, $this->getSession()->getPage()->findAll('css', 'table tbody tr'));
      $this->drupalGet('/admin/content/report-copy-one', ['query' => ['page' => count($shown)]]);
      $this->assertCount(0, $this->getSession()->getPage()->findAll('css', 'table tbody tr'), 'The count leaves out members-only reports.');
      foreach (self::SECRET as $word) {
        $this->assertStringNotContainsString($word, $this->getSession()->getPage()->getContent());
      }

      // The close address refuses a members-only report, also with the
      // visitor's own token.
      foreach ($hidden as $report) {
        $this->getWithToken('/content-report/' . $report->id() . '/close');
        $this->assertSame(403, $this->getSession()->getStatusCode(), "$who cannot close a members-only report.");
        $this->assertTrue($this->isOpen($report));
        $this->assertFalse($report->access('view', $this->people[$who]), "$who cannot open a members-only report's record.");
      }
      $this->drupalLogout();
    }

    // The site manager closes a report outside members-only groups: by its
    // row's own link, and by the same kind of address that was refused above.
    $this->drupalLogin($this->people['sm']);
    $this->drupalGet('/admin/content/reports');
    $link = $this->getSession()->getPage()->find('css', 'a[href*="/content-report/' . $shown[0]->id() . '/close?token="]');
    $this->assertNotNull($link, 'A listed report has its Close report link.');
    $link->click();
    $this->assertSame(200, $this->getSession()->getStatusCode());
    $this->assertStringContainsString('/admin/content/reports', $this->getUrl());
    $this->assertFalse($this->isOpen($shown[0]), 'The report is closed.');
    $this->assertCount(count($shown) - 1, $this->getSession()->getPage()->findAll('css', 'table tbody tr'), 'A closed report leaves the open list.');
    $this->getWithToken('/content-report/' . $shown[1]->id() . '/close');
    $this->assertSame(200, $this->getSession()->getStatusCode());
    $this->assertFalse($this->isOpen($shown[1]), 'The visitor\'s own token closes a report outside members-only groups.');
    // Without the token nothing is closed.
    $this->drupalGet('/content-report/' . $shown[2]->id() . '/close');
    $this->assertSame(403, $this->getSession()->getStatusCode());
    $this->assertTrue($this->isOpen($shown[2]));
    $this->drupalLogout();

    // A plain member opens neither the list nor the close address.
    $this->drupalLogin($this->people['sam']);
    $this->drupalGet('/admin/content/reports');
    $this->assertSame(403, $this->getSession()->getStatusCode());
    $this->drupalGet('/user/' . $this->people['sam']->id());
    $this->getWithToken('/content-report/' . $shown[2]->id() . '/close');
    $this->assertSame(403, $this->getSession()->getStatusCode());
    $this->assertTrue($this->isOpen($shown[2]));
  }

}
