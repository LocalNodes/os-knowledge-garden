<?php

declare(strict_types=1);

namespace Drupal\Tests\localnodes_moderation\Functional;

use Drupal\user\Entity\Role;

/**
 * The site manager's removal and site-page jobs, as page requests.
 *
 * Outside members-only groups the site manager removes a topic, event, post,
 * photo and reply and edits a site page. Inside a members-only group every
 * such address is refused to the site manager and to the administrator, in
 * the group or not, and the refusal names nothing of the item. The group's
 * organizer removes each kind there, and an event's co-organizer who is a
 * plain member still edits their event.
 *
 * @group localnodes_moderation
 * @group phase22_functional
 */
final class SiteManagerDailyJobsTest extends ModerationBrowserTestBase {

  public function testRemovalAndSitePagesThroughThePages(): void {
    // What a real install leaves the roles with.
    $manager = Role::load('sitemanager');
    foreach (['delete any topic content', 'delete any event content', 'delete any post entities', 'edit any page content', 'remove items outside members-only groups', 'view inappropriate reports', 'close inappropriate reports'] as $permission) {
      $this->assertTrue($manager->hasPermission($permission), "The site manager holds: $permission");
    }
    foreach (['delete all comments', 'administer comments', 'edit any topic content', 'administer social_content_report settings', 'unflag report_post'] as $permission) {
      $this->assertFalse($manager->hasPermission($permission), "The site manager does not hold: $permission");
    }
    $this->assertTrue(\Drupal::moduleHandler()->moduleExists('social_content_report'));
    $this->assertTrue(\Drupal::moduleHandler()->moduleExists('localnodes_moderation'));
    // Reporting as a real install leaves it: the reasons, the settings, and
    // who holds what of it.
    $reasons = array_map(static fn ($term) => $term->label(), \Drupal::entityTypeManager()->getStorage('taxonomy_term')->loadByProperties(['vid' => 'report_reasons']));
    sort($reasons);
    $this->assertSame(['Abuse', 'Other', 'Spam'], $reasons);
    $settings = \Drupal::config('social_content_report.settings');
    $this->assertSame(0, (int) $settings->get('unpublish_threshold'), 'A reported item is not hidden by the report itself.');
    $this->assertSame(1, (int) $settings->get('mandatory_reason'));
    foreach (['flag report_node', 'flag report_post', 'flag report_comment'] as $permission) {
      $this->assertTrue($manager->hasPermission($permission), "The site manager holds: $permission");
      $this->assertTrue(Role::load('verified')->hasPermission($permission), "A member holds: $permission");
    }
    foreach (['create terms in report_reasons', 'edit terms in report_reasons', 'delete terms in report_reasons', 'unflag report_node', 'unflag report_comment', 'administer flaggings', 'administer flags', 'administer views'] as $permission) {
      $this->assertFalse($manager->hasPermission($permission), "The site manager does not hold: $permission");
    }
    $content = Role::load('contentmanager');
    foreach (['view inappropriate reports', 'close inappropriate reports', 'administer social_content_report settings', 'remove items outside members-only groups'] as $permission) {
      $this->assertFalse($content->hasPermission($permission), "The content manager does not hold: $permission");
    }

    $this->person('sm', ['verified', 'sitemanager']);
    $this->person('sm_in', ['verified', 'sitemanager']);
    $this->person('site_admin', ['verified', 'administrator']);
    $this->person('admin_in', ['verified', 'administrator']);
    $open = $this->group('Maple Street Neighbors', 'public', 'rosa');
    $closed = $this->group('Garden Committee', 'members', 'rosa');
    foreach ([$open, $closed] as $group) {
      $group->addMember($this->person('rosa'), ['group_roles' => ['flexible_group-group_manager']]);
      foreach (['kit', 'sam'] as $name) {
        $group->addMember($this->person($name));
      }
    }
    $closed->addMember($this->person('sm_in'));
    $closed->addMember($this->person('admin_in'));

    // Outside members-only groups: each is removed by the site manager.
    $topic = $this->page('topic', 'Street party notes', 'kit', $open, 'public');
    $removable = [
      'a topic in an open group' => $topic,
      'an event in an open group' => $this->page('event', 'Street party', 'kit', $open, 'public'),
      'a post in an open group' => $this->post('Free seeds for anyone.', 'kit', $open, '1'),
      'a photo in an open group' => $this->post('A photo of the seeds.', 'kit', $open, '1', 'photo'),
      'a post outside groups' => $this->post('Hello everyone.', 'kit'),
    ];
    $kept_topic = $this->page('topic', 'Bin day', 'kit', $open, 'public');
    $removable['a reply in an open group'] = $this->reply($kept_topic, 'A rude reply.', 'kit');
    $site_page = $this->page('page', 'About this site', 'rosa', NULL, 'public');

    $this->drupalLogin($this->people['sm']);
    foreach ($removable as $what => $item) {
      $this->drupalGet($this->deletePath($item));
      $this->assertSame(200, $this->getSession()->getStatusCode(), "The site manager opens the delete form of $what.");
      $this->pressFirstButton('/^Delete/i');
      $this->assertFalse($this->exists($item), "The site manager removed $what.");
    }
    // Editing a member's topic is not the site manager's.
    $this->drupalGet('/node/' . $kept_topic->id() . '/edit');
    $this->assertSame(403, $this->getSession()->getStatusCode());
    // A site page written by another account.
    $this->drupalGet('/node/' . $site_page->id() . '/edit');
    $this->assertSame(200, $this->getSession()->getStatusCode(), 'The site manager opens a site page\'s edit form.');
    $this->submitForm(['title[0][value]' => 'About Northside'], 'Save');
    \Drupal::entityTypeManager()->getStorage('node')->resetCache();
    $this->assertSame('About Northside', \Drupal::entityTypeManager()->getStorage('node')->load($site_page->id())->label());
    $this->drupalLogout();

    // Inside a members-only group: refused, in the group or not.
    $inside = [
      $this->page('topic', 'Watering rota secret', 'kit', $closed),
      $this->page('event', 'Committee supper secret', 'kit', $closed),
      $this->post('Committee words secret.', 'kit', $closed, '3'),
    ];
    $inside[] = $this->reply($inside[0], 'Committee reply secret.', 'kit');
    foreach (['sm', 'sm_in', 'site_admin', 'admin_in'] as $who) {
      $this->drupalLogin($this->people[$who]);
      foreach ($inside as $item) {
        $this->drupalGet($this->deletePath($item));
        $this->assertSame(403, $this->getSession()->getStatusCode(), "$who is refused " . $this->deletePath($item));
        if (in_array($who, ['sm', 'site_admin'], TRUE)) {
          $text = $this->getSession()->getPage()->getText();
          foreach (['secret', 'Garden Committee', 'kit'] as $word) {
            // Whole words: the administrator's own menu holds "Image toolkit".
            $this->assertDoesNotMatchRegularExpression('/\b' . preg_quote($word, '/') . '\b/i', $text, "The refusal names nothing of the item ($word).");
          }
        }
      }
      $this->drupalLogout();
    }
    foreach ($inside as $item) {
      $this->assertTrue($this->exists($item));
    }

    // An event's co-organizer who is a plain member edits their event there.
    $cohosted = $this->page('event', 'Seed swap', 'kit', $closed, 'group', ['field_event_managers' => [['target_id' => $this->people['sam']->id()]]]);
    $this->drupalLogin($this->people['sam']);
    $this->drupalGet('/node/' . $cohosted->id() . '/edit');
    $this->assertSame(200, $this->getSession()->getStatusCode(), 'A co-organizer who is a plain member edits their event in a members-only group.');
    $this->drupalLogout();

    // The organizer removes each kind in their members-only group.
    $this->drupalLogin($this->people['rosa']);
    foreach (array_reverse($inside) as $item) {
      $this->drupalGet($this->deletePath($item));
      $this->assertSame(200, $this->getSession()->getStatusCode(), 'The organizer opens ' . $this->deletePath($item));
      $this->pressFirstButton('/^Delete/i');
      $this->assertFalse($this->exists($item), 'The organizer removed ' . $this->deletePath($item));
    }
    $this->drupalLogout();

    // With the list builder turned on, making a list of one's own over
    // report rows stays with the site's first account: the administrator
    // role and the site manager are refused the builder, a list's edit page
    // and its preview.
    $this->assertFalse(Role::load('administrator')->hasPermission('administer views'), 'The administrator role does not build lists.');
    \Drupal::service('module_installer')->install(['views_ui']);
    $this->resetAll();
    foreach (['site_admin', 'sm'] as $who) {
      $this->drupalLogin($this->people[$who]);
      foreach (['/admin/structure/views', '/admin/structure/views/view/report_overview', '/admin/structure/views/view/report_overview/preview/default'] as $path) {
        $this->drupalGet($path);
        $this->assertSame(403, $this->getSession()->getStatusCode(), "$who is refused $path");
      }
      $this->drupalLogout();
    }
  }

}
