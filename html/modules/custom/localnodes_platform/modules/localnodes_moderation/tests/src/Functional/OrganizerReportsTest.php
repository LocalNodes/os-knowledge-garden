<?php

declare(strict_types=1);

namespace Drupal\Tests\localnodes_moderation\Functional;

use Drupal\group\Entity\GroupRole;
use Drupal\localnodes_moderation\Controller\GroupReportsController;

/**
 * A group's organizers see, remove and close the reports in their group.
 *
 * The Reports tab is the organizers' alone: a plain member, the site manager
 * and the administrator, in the group or not, get no tab and are refused
 * the page.
 *
 * @group localnodes_moderation
 * @group phase22_functional
 */
final class OrganizerReportsTest extends ModerationBrowserTestBase {

  public function testTheOrganizersReportsTab(): void {
    $this->assertTrue(GroupRole::load('flexible_group-group_manager')->hasPermission('see and close reports in this group'));
    foreach (GroupRole::loadMultiple() as $role) {
      if ($role->getGlobalRoleId()) {
        $this->assertFalse($role->hasPermission('see and close reports in this group'), 'No role a site role brings reads a group\'s reports: ' . $role->id());
      }
    }
    $this->person('sm', ['verified', 'sitemanager']);
    $this->person('sm_in', ['verified', 'sitemanager']);
    $this->person('admin_in', ['verified', 'administrator']);
    $closed = $this->group('Garden Committee', 'members', 'rosa');
    $open = $this->group('Maple Street Neighbors', 'public', 'rosa');
    $other = $this->group('Book Circle', 'members', 'june');
    foreach ([$closed, $open] as $group) {
      $group->addMember($this->person('rosa'), ['group_roles' => ['flexible_group-group_manager']]);
      foreach (['kit', 'sam', 'priya'] as $name) {
        $group->addMember($this->person($name));
      }
    }
    foreach (['sm_in', 'admin_in'] as $name) {
      $closed->addMember($this->person($name));
    }
    $other->addMember($this->person('june'), ['group_roles' => ['flexible_group-group_manager']]);
    $other->addMember($this->person('kit'));
    $other->addMember($this->person('sam'));
    $gid = $closed->id();

    // Nothing reported yet.
    $this->drupalLogin($this->people['rosa']);
    $this->drupalGet("/group/$gid/reports");
    $this->assertSame(200, $this->getSession()->getStatusCode());
    $text = $this->getSession()->getPage()->getText();
    $this->assertStringContainsString('Reports in this group', $text);
    $this->assertStringContainsString("Reports from members about items in this group. Only the group's organizers see this page.", $text);
    $this->assertStringContainsString('No open reports.', $text);
    $this->drupalGet("/group/$gid/stream");
    $this->assertSession()->linkByHrefExists("/group/$gid/reports");
    $this->drupalLogout();

    $post = $this->post('Free seeds for anyone who clicks this link first!!!', 'kit', $closed, '3');
    $topic = $this->page('topic', 'The watering rota is a joke', 'kit', $closed);
    $event = $this->page('event', 'Committee supper', 'kit', $closed);
    $reply = $this->reply($topic, 'And so are the people who wrote it.', 'kit');
    $this->report($post, 'sam', 'Spam', 'Looks like a scam link.');
    $topic_report = $this->report($topic, 'priya', 'Other', 'This is unkind to the people who made the rota.');
    $this->report($event, 'sam', 'Abuse');
    $this->report($reply, 'priya', 'Other', 'Unkind again.');
    // Another group's report, and one in the organizer's open group.
    $elsewhere = $this->report($this->post('Book circle words.', 'kit', $other, '3'), 'sam', 'Spam', 'Elsewhere words.');
    $this->report($this->post('Open street words.', 'kit', $open, '1'), 'sam', 'Spam', 'Open group words.');

    $this->drupalLogin($this->people['rosa']);
    $this->drupalGet("/group/$gid/reports");
    $text = $this->getSession()->getPage()->getText();
    foreach ([
      'Reported item', 'Reported by', 'Reason', 'Their words', 'When',
      '“Free seeds for anyone who clicks this link first!!!”', 'Post by kit', 'sam', 'Spam', 'Looks like a scam link.',
      '“The watering rota is a joke”', 'Topic by kit', 'priya', 'Other', 'This is unkind to the people who made the rota.',
      '“Committee supper”', 'Event by kit', 'Abuse',
      '“And so are the people who wrote it.”', 'Reply by kit', 'Unkind again.',
      'View', 'Remove', 'Close report',
    ] as $words) {
      $this->assertStringContainsString($words, $text);
    }
    $this->assertStringNotContainsString('No open reports.', $text);
    $this->assertStringNotContainsString('Elsewhere words.', $text, 'Another group\'s report is not on this page.');
    $this->assertStringNotContainsString('Open group words.', $text);
    $this->assertCount(4, $this->getSession()->getPage()->findAll('css', '.card__block--table table tbody tr'), 'One row for each open report in this group.');

    // The group's own header and the tab, as on its other pages.
    $this->assertSession()->elementTextContains('css', 'h1', 'Garden Committee');
    $this->assertSame(1, substr_count($this->getSession()->getPage()->find('css', 'body')->getText(), 'Reports in this group'), 'The page has its heading once.');
    // Remove, then Cancel: back here, nothing removed, nothing said.
    $this->getSession()->getPage()->find('css', 'a[href*="/post/' . $post->id() . '/delete"]')->click();
    $this->assertSame(200, $this->getSession()->getStatusCode());
    $this->clickLink('Cancel');
    $this->assertStringContainsString("/group/$gid/reports", $this->getUrl());
    $this->assertTrue($this->exists($post), 'Cancel removes nothing.');
    $this->assertStringNotContainsString('is removed', $this->getSession()->getPage()->getText());
    // A made-up address says nothing either.
    foreach (['done=post', 'done=post&of=post-999999', 'done=closed', 'done=closed&of=report-' . $topic_report->id()] as $query) {
      $this->drupalGet("/group/$gid/reports?$query");
      $text = $this->getSession()->getPage()->getText();
      $this->assertStringNotContainsString('is closed', $text, $query);
      $this->assertStringNotContainsString('is removed', $text, $query);
    }
    $this->drupalGet("/group/$gid/reports");
    // Remove the post: its own delete form, then back here with our words.
    $this->getSession()->getPage()->find('css', 'a[href*="/post/' . $post->id() . '/delete"]')->click();
    $this->assertSame(200, $this->getSession()->getStatusCode());
    $this->pressFirstButton('/^Delete/i');
    $this->checkForMetaRefresh();
    $this->assertStringContainsString("/group/$gid/reports", $this->getUrl());
    $this->assertFalse($this->exists($post), 'The post is gone.');
    $text = $this->getSession()->getPage()->getText();
    $this->assertSame(1, substr_count($text, 'The post is removed, and its report with it.'));
    $this->assertStringNotContainsString('Looks like a scam link.', $text, 'Its report went with it.');
    $this->assertStringContainsString('This is unkind to the people who made the rota.', $text, 'The other reports stay.');

    // Close the topic's report: the topic stays, the report leaves the list.
    $this->drupalGet("/group/$gid/reports");
    $close = "/group/$gid/reports/" . $topic_report->id() . '/close';
    $link = $this->getSession()->getPage()->find('css', 'a[href*="' . $close . '?token="]');
    $this->assertNotNull($link, 'Each row has its own Close report link.');
    $this->assertSame('Close report', $link->getText());
    $this->assertStringEndsWith('?token=' . $this->tokenFor($close), (string) $link->getAttribute('href'), 'The link carries the visitor\'s own token (and the test makes the same one).');
    // Without the visitor's own token nothing is closed.
    $this->drupalGet($close);
    $this->assertSentToFirstPageOf($gid, 'A bare close address sends the organizer to the group\'s first page.');
    $this->assertTrue($this->isOpen($topic_report), 'A bare address closes nothing.');
    $this->assertStringNotContainsString('The report is closed.', $this->getSession()->getPage()->getText());
    $this->drupalGet("/group/$gid/reports");
    $this->getSession()->getPage()->find('css', 'a[href*="' . $close . '?token="]')->click();
    $this->assertFalse($this->isOpen($topic_report), 'The report is closed.');
    $this->assertTrue($this->exists($topic), 'Closing leaves the item.');
    $text = $this->getSession()->getPage()->getText();
    $this->assertSame(1, substr_count($text, 'The report is closed.'));
    $this->assertStringNotContainsString('This is unkind to the people who made the rota.', $text);

    // The organizer's open group shows its own reports too.
    $this->drupalGet('/group/' . $open->id() . '/reports');
    $this->assertStringContainsString('Open group words.', $this->getSession()->getPage()->getText());
    // Not another group's page, and not another group's report from here.
    $this->drupalGet('/group/' . $other->id() . '/reports');
    $this->assertSame(403, $this->getSession()->getStatusCode(), 'An organizer of one group is refused another group\'s Reports page.');
    // With the organizer's own token: another group's report is not closed
    // from this group's page, and not from the other group's.
    foreach ([$gid, $other->id()] as $from) {
      $this->getWithToken("/group/$from/reports/" . $elsewhere->id() . '/close');
      if ($from === $gid) {
        $this->assertSentToFirstPageOf($gid, 'From their own group\'s address the organizer is sent to that group\'s first page.');
      }
      else {
        $this->assertSame(403, $this->getSession()->getStatusCode(), 'From a group they are not in, the organizer is refused.');
      }
      $this->assertTrue($this->isOpen($elsewhere), 'A report of another group is not closed.');
      $text = $this->getSession()->getPage()->getText();
      $this->assertStringNotContainsString('The report is closed.', $text);
      $this->assertStringNotContainsString('Elsewhere words.', $text);
    }
    $this->assertFalse(GroupReportsController::closes($closed, $elsewhere, $this->people['rosa']), 'A report of another group is not closed from this page.');
    $this->assertFalse(GroupReportsController::closes($other, $elsewhere, $this->people['rosa']));
    $this->assertTrue(GroupReportsController::closes($other, $elsewhere, $this->people['june']));
    $this->drupalLogout();

    // Everyone else: no tab, no page.
    foreach (['sam', 'sm', 'sm_in', 'admin_in'] as $who) {
      $this->drupalLogin($this->people[$who]);
      $this->drupalGet("/group/$gid/reports");
      if ($who === 'sm') {
        // Not in the group: the refusal page, and nothing of the group.
        $this->assertSame(403, $this->getSession()->getStatusCode(), "$who is refused the Reports page.");
      }
      else {
        // In the group, and not its organizer: sent to its first page.
        $this->assertSentToFirstPageOf($gid, "$who is sent to the group's first page.");
      }
      $text = $this->getSession()->getPage()->getText();
      foreach (['Reports in this group', 'Unkind again.', 'Looks like a scam link.', 'Reported by', 'Close report'] as $words) {
        $this->assertStringNotContainsString($words, $text, "$who reads nothing of the Reports page ($words).");
      }
      if ($who !== 'sm') {
        $this->drupalGet("/group/$gid/stream");
        $this->assertSame(200, $this->getSession()->getStatusCode());
        $this->assertSession()->linkByHrefNotExists("/group/$gid/reports");
      }
      $this->drupalLogout();
    }
  }

}
