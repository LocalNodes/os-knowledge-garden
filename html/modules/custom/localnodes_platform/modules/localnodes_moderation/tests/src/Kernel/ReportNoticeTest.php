<?php

declare(strict_types=1);

namespace Drupal\Tests\localnodes_moderation\Kernel;

use Drupal\localnodes_platform\Mail\GroupNoticeCleanup;
use Drupal\user\Entity\User;

/**
 * Who is told about a report, in the site and by email.
 *
 * A report on an item outside members-only groups goes to the site's report
 * readers. A report on an item inside one goes to the organizers that group
 * has now, and to nobody else: not the site manager or the administrator, in
 * the group or not, and not a plain member; no full email and no general
 * alert. That stays so when the group is made members-only after the notice
 * was stored, and when an organizer stops being one.
 *
 * @group localnodes_moderation
 * @group house_privacy
 */
final class ReportNoticeTest extends ReportNoticeKernelTestBase {

  /** Sent at once, and sent with the daily email. */
  public static function stages(): array {
    return ['at once' => ['immediately'], 'in the daily email' => ['queued_digest']];
  }

  /** @return \Drupal\Core\Session\AccountInterface[] */
  private function people(): array {
    $people = [
      'reporter' => $this->createPersona('reporter'),
      'author' => $this->createPersona('author'),
      'member' => $this->createPersona('plain_member'),
      'organizer' => $this->createPersona('organizer'),
      'manager_out' => $this->staff('sitemanager', 'manager_outside'),
      'manager_in' => $this->staff('sitemanager', 'manager_member'),
      'admin_out' => $this->staff('administrator', 'admin_outside'),
      'admin_in' => $this->staff('administrator', 'admin_member'),
    ];
    foreach (['public', 'members'] as $place) {
      foreach (['reporter', 'author', 'member', 'manager_in', 'admin_in'] as $who) {
        $this->addMember($this->groups[$place], $people[$who]);
      }
      $this->addOrganizer($this->groups[$place], $people['organizer']);
    }
    return $people;
  }

  public function testWhoIsAddressed(): void {
    $p = $this->people();
    $told = $this->recipients($this->report($this->item('topic', 'public', $p['author']), $p['reporter']));
    foreach (['manager_out', 'manager_in'] as $who) {
      $this->assertContains((int) $p[$who]->id(), $told, "$who is told about a report outside members-only groups.");
    }
    foreach (['organizer', 'member', 'reporter'] as $who) {
      $this->assertNotContains((int) $p[$who]->id(), $told);
    }
    // The person who made the group is one of its organizers.
    $organizers = [(int) $this->siteOwner->id(), (int) $p['organizer']->id()];
    sort($organizers);
    foreach (['topic', 'event', 'post', 'photo', 'topic_reply', 'post_reply'] as $kind) {
      foreach (['members', 'group_only'] as $place) {
        $inside = $this->report($this->item($kind, $place, $p['author']), $p['reporter']);
        $this->assertSame($organizers, $this->recipients($inside), "Only the group's organizers are told about a reported $kind ($place).");
      }
    }
  }

  /** @dataProvider stages */
  public function testAReportOutsideMembersOnlyGroupsReachesTheSiteManager(string $stage): void {
    $p = $this->people();
    $report = $this->report($this->item('topic', 'public', $p['author']), $p['reporter']);
    [$activity, $message] = $this->notice($report, $p['manager_out']);
    $this->store($activity, $p['manager_out']);
    $mails = $this->deliver($stage, $activity, $message, $p['manager_out']);
    $this->assertCount(1, $mails);
    $this->assertSame(User::load($p['manager_out']->id())->getEmail(), $mails[0]['to']);
    $this->assertStringContainsString($this->full($stage), $mails[0]['body']);
    $this->assertTrue($this->opens($activity, $p['manager_out']));
  }

  /** @dataProvider stages */
  public function testAReportInsideAMembersOnlyGroupStaysWithItsOrganizers(string $stage): void {
    $p = $this->people();
    $report = $this->report($this->item('topic', 'members', $p['author']), $p['reporter']);
    [$activity, $message] = $this->notice($report, $p['organizer']);
    $this->store($activity, $p['organizer']);
    $mails = $this->deliver($stage, $activity, $message, $p['organizer']);
    $this->assertCount(1, $mails, 'The organizer gets the email.');
    $this->assertSame(User::load($p['organizer']->id())->getEmail(), $mails[0]['to']);
    $this->assertStringContainsString($this->full($stage), $mails[0]['body']);
    $this->assertStringNotContainsString(self::GENERIC, $mails[0]['body']);
    $this->assertTrue($this->opens($activity, $p['organizer']), 'The organizer opens the notice.');
    // As if each of the others had been addressed too.
    foreach (['manager_out', 'manager_in', 'admin_out', 'admin_in', 'member'] as $who) {
      [$theirs, $text] = $this->notice($report, $p[$who]);
      $this->store($theirs, $p[$who]);
      $this->assertSame([], $this->deliver($stage, $theirs, $text, $p[$who]), "$who gets no email, neither the notice nor a general alert.");
      $this->assertSame(0, $this->stored($theirs, $p[$who])[0], "The waiting email of $who is dropped.");
      $this->assertFalse($this->opens($theirs, $p[$who]), "$who opens no notice of it.");
    }
  }

  /** @dataProvider stages */
  public function testAGroupMadeMembersOnlyTakesItsReportsFromTheSiteReaders(string $stage): void {
    $p = $this->people();
    $report = $this->report($this->item('topic', 'public', $p['author']), $p['reporter']);
    $notices = [];
    foreach (['manager_out', 'manager_in', 'organizer'] as $who) {
      $notices[$who] = $this->notice($report, $p[$who]);
      $this->store($notices[$who][0], $p[$who]);
    }
    $guard = $this->container->get('localnodes_platform.group_notice_cleanup');
    $this->assertSame(GroupNoticeCleanup::FULL, $guard->delivery($notices['manager_in'][0], (int) $p['manager_in']->id()), 'While the group is open to read the report is the site manager\'s too.');

    $this->groups['public']->set('field_flexible_group_visibility', 'members')->save();
    $this->newRequest();
    foreach (['manager_out', 'manager_in'] as $who) {
      $this->assertSame([0, 0], $this->stored($notices[$who][0], $p[$who]), "The stored copies of $who go with the change.");
    }
    $this->assertSame([1, 1], $this->stored($notices['organizer'][0], $p['organizer']), 'The organizer keeps theirs.');
    // Nothing is sent later either, also for a copy that was still waiting.
    foreach (['manager_out', 'manager_in'] as $who) {
      [$activity, $message] = $notices[$who];
      $this->store($activity, $p[$who]);
      $this->assertSame([], $this->deliver($stage, $activity, $message, $p[$who]), "$who gets nothing after the change.");
      $this->assertSame(0, $this->stored($activity, $p[$who])[0]);
      $this->assertFalse($this->opens($activity, $p[$who]));
    }
    $this->assertCount(1, $this->deliver($stage, $notices['organizer'][0], $notices['organizer'][1], $p['organizer']));
  }

  /** @dataProvider stages */
  public function testAnOrganizerWhoStopsBeingOneIsToldNoMore(string $stage): void {
    $p = $this->people();
    $report = $this->report($this->item('topic', 'members', $p['author']), $p['reporter']);
    [$activity, $message] = $this->notice($report, $p['organizer']);
    $this->store($activity, $p['organizer']);
    $this->assertSame([1, 1], $this->stored($activity, $p['organizer']));

    $membership = $this->groups['members']->getMember(User::load($p['organizer']->id()))->getGroupRelationship();
    $membership->set('group_roles', [])->save();
    $this->newRequest();
    $this->assertSame([0, 0], $this->stored($activity, $p['organizer']), 'Their stored copies go when they stop being an organizer.');
    $this->store($activity, $p['organizer']);
    $this->assertSame([], $this->deliver($stage, $activity, $message, $p['organizer']), 'A plain member again: no email.');
    $this->assertSame(0, $this->stored($activity, $p['organizer'])[0]);
    $this->assertFalse($this->opens($activity, $p['organizer']));
  }

  public function testAnItemSetForMembersOnlyTakesItsReportNoticesToo(): void {
    $p = $this->people();
    $item = $this->item('topic', 'public', $p['author']);
    $report = $this->report($item, $p['reporter']);
    $notices = [];
    foreach (['manager_in', 'organizer'] as $who) {
      [$notices[$who]] = $this->notice($report, $p[$who]);
      $this->store($notices[$who], $p[$who]);
    }
    $item->set('field_content_visibility', 'group')->save();
    $this->newRequest();
    $this->assertSame([0, 0], $this->stored($notices['manager_in'], $p['manager_in']));
    $this->assertSame([1, 1], $this->stored($notices['organizer'], $p['organizer']));
  }

}
