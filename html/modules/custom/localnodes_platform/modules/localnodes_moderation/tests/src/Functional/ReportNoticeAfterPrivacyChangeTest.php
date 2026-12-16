<?php

declare(strict_types=1);

namespace Drupal\Tests\localnodes_moderation\Functional;

use Drupal\flag\FlaggingInterface;

/**
 * A report notice leaves the site's managers when its group turns private.
 *
 * The notice is made by the site's own steps while the group is open to
 * read. The group is then made members-only. The site manager (in the group
 * or not) and the administrator then have no count on the bell, nothing in
 * its list, nothing on the notifications page and nothing in the page they
 * are sent. A report made after the change reaches the organizer alone, and
 * leaves her list when she stops being an organizer. A group opened to read
 * again and made members-only a second time takes the notice off the site
 * manager's list again, with no stored copy left to remove.
 *
 * @group localnodes_moderation
 * @group phase22_functional
 */
final class ReportNoticeAfterPrivacyChangeTest extends ModerationBrowserTestBase {

  private const NOTICE = 'as inappropriate';

  public function testTheNoticeLeavesWithTheChange(): void {
    $this->person('sm', ['verified', 'sitemanager']);
    $this->person('sm_in', ['verified', 'sitemanager']);
    $this->person('site_admin', ['verified', 'administrator']);
    $group = $this->group('Maple Street Neighbors', 'public', 'rosa');
    $group->addMember($this->person('rosa'), ['group_roles' => ['flexible_group-group_manager']]);
    foreach (['kit', 'sam', 'sm_in'] as $name) {
      $group->addMember($this->person($name));
    }
    $topic = $this->page('topic', 'Street party notes', 'kit', $group, 'public');
    $report = $this->report($topic, 'sam', 'Other', 'Looks like a scam link.');
    $this->runNoticeSteps();

    $notice = $this->noticesOf($report);
    $this->assertNotSame([], $notice, 'The site made a notice about the report.');
    foreach (['sm', 'sm_in'] as $who) {
      $this->assertSame(1, $this->unseen($notice, $who), "$who has the notice while the group is open to read.");
    }
    foreach (['rosa', 'kit', 'sam'] as $who) {
      $this->assertSame(0, $this->unseen($notice, $who), "$who was not told.");
    }
    // What each of the two holds, by what it is about. Outside the group the
    // report notice is the only one. A member of the group is also told, by
    // the group's own notice, that the group has a new topic.
    $told_of_report = 'content_reported about flagging ' . $report->id();
    $placed = \Drupal::entityTypeManager()->getStorage('group_content')->loadByEntity($topic);
    $told_of_topic = 'create_content_in_joined_group about group_content ' . key($placed);
    $this->assertSame([$told_of_report], $this->waiting('sm'), 'The site manager outside the group holds the report notice and nothing else.');
    $this->assertSame([$told_of_report, $told_of_topic], $this->waiting('sm_in'), 'The site manager in the group holds the report notice and the group\'s own notice of its new topic.');
    // The site manager sees it: counted on the bell, shown in the list.
    $this->drupalLogin($this->people['sm']);
    $this->drupalGet('<front>');
    $this->assertSame('1', $this->bell(), 'The bell counts the report notice.');
    $this->drupalLogout();
    $this->drupalLogin($this->people['sm_in']);
    $this->drupalGet('<front>');
    $this->assertSame('2', $this->bell(), 'The bell of the site manager in the group counts both.');
    // Opening this page marks everything on it as looked at.
    $this->drupalGet('/notifications');
    $this->assertStringContainsString(self::NOTICE, $this->getSession()->getPage()->getText(), 'The notifications page shows it.');
    $this->drupalLogout();

    // The group is made members-only.
    $group = \Drupal::entityTypeManager()->getStorage('group')->load($group->id());
    $group->set('field_flexible_group_visibility', 'members')->set('field_group_allowed_visibility', ['group'])->save();
    $this->runNoticeSteps();

    foreach (['sm', 'sm_in', 'site_admin'] as $who) {
      $this->assertSame(0, $this->held($notice, $who), "$who holds no stored copy after the change.");
      $this->drupalLogin($this->people[$who]);
      $this->drupalGet('<front>');
      $this->assertSame([], $this->waiting($who), "$who holds nothing they have not looked at.");
      $this->assertContains($this->bell(), ['', '0'], "The bell of $who counts nothing.");
      $this->assertStringNotContainsString(self::NOTICE, $this->getSession()->getPage()->getContent(), "Nothing of the notice in the page $who is sent.");
      $this->drupalGet('/notifications');
      $this->assertSame(200, $this->getSession()->getStatusCode());
      $this->assertStringNotContainsString(self::NOTICE, $this->getSession()->getPage()->getContent(), "The notifications page of $who shows nothing of it.");
      $this->drupalGet('/activities/streams/notifications');
      $this->assertStringNotContainsString(self::NOTICE, $this->getSession()->getPage()->getContent(), "The bell's list of $who shows nothing of it.");
      $this->drupalLogout();
    }

    // A report made now is the organizer's alone.
    $first = $notice;
    $later = $this->report($this->page('topic', 'Rota notes', 'kit', $group), 'sam', 'Spam');
    $this->runNoticeSteps();
    $notice = $this->noticesOf($later);
    $this->assertNotSame([], $notice);
    $this->assertSame(1, $this->unseen($notice, 'rosa'), 'The organizer is told.');
    foreach (['sm', 'sm_in', 'site_admin', 'kit'] as $who) {
      $this->assertSame(0, $this->held($notice, $who), "$who is not told about a report inside a members-only group.");
    }
    // The organizer holds it among the group's own notices (people who joined,
    // new topics), and the bell counts every one of them.
    $hers = $this->waiting('rosa');
    $this->assertContains('content_reported about flagging ' . $later->id(), $hers, 'The organizer holds the report notice.');
    $this->drupalLogin($this->people['rosa']);
    $this->drupalGet('<front>');
    $this->assertSame((string) count($hers), $this->bell(), 'The organizer\'s bell counts the report notice with the group\'s own: ' . implode('; ', $hers));
    $this->drupalGet('/notifications');
    $this->assertStringContainsString(self::NOTICE, $this->getSession()->getPage()->getText());
    $this->drupalLogout();

    // She stops being an organizer and stays a member. The notice she was
    // sent as an organizer leaves her count and both of her lists.
    $group->getMember($this->people['rosa'])->getGroupRelationship()->set('group_roles', [])->save();
    $this->runNoticeSteps();
    $this->assertSame(0, $this->held($notice, 'rosa'), 'A former organizer holds no stored copy.');
    $this->assertNotContains('content_reported about flagging ' . $later->id(), $this->waiting('rosa'), 'A former organizer is not waiting for it.');
    $this->nothingOfItFor('rosa', 'a former organizer');

    // The group is opened to read again, then made members-only again. The
    // stored copies went with the first change, so the second change finds
    // none to remove: the list itself has to leave the notice out, and a
    // page kept from the open days must not be shown again.
    $group = \Drupal::entityTypeManager()->getStorage('group')->load($group->id());
    $group->set('field_flexible_group_visibility', 'public')->set('field_group_allowed_visibility', ['public', 'community', 'group'])->save();
    $this->runNoticeSteps();
    $this->drupalLogin($this->people['sm']);
    $this->drupalGet('/notifications');
    $this->assertStringContainsString(self::NOTICE, $this->getSession()->getPage()->getText(), 'While the group is open to read the site manager reads its reports again and the list shows the first notice. The next step needs it shown first.');
    $this->drupalLogout();
    $group = \Drupal::entityTypeManager()->getStorage('group')->load($group->id());
    $group->set('field_flexible_group_visibility', 'members')->set('field_group_allowed_visibility', ['group'])->save();
    $this->runNoticeSteps();
    $this->assertSame(0, $this->held($first, 'sm'), 'No stored copy came back.');
    $this->nothingOfItFor('sm', 'the site manager, the second time');
  }

  /** Neither list a person is sent holds anything of a report notice. */
  private function nothingOfItFor(string $who, string $as): void {
    $this->drupalLogin($this->people[$who]);
    foreach (['/notifications' => 'The notifications page', '/activities/streams/notifications' => "The bell's list"] as $path => $list) {
      $this->drupalGet($path);
      $this->assertStringNotContainsString(self::NOTICE, $this->getSession()->getPage()->getContent(), "$list of $as shows nothing of it.");
    }
    $this->drupalLogout();
  }

  /** Runs the site's waiting notice steps, as its timed run does. */
  private function runNoticeSteps(): void {
    $workers = \Drupal::service('plugin.manager.queue_worker');
    $names = ['activity_logger_message', 'activity_creator_logger', 'activity_creator_activities', 'activity_send_email_worker'];
    for ($pass = 0; $pass < 4; $pass++) {
      foreach ($names as $name) {
        if (!$workers->hasDefinition($name)) {
          continue;
        }
        $queue = \Drupal::queue($name);
        while ($item = $queue->claimItem()) {
          try {
            $workers->createInstance($name)->processItem($item->data);
          }
          finally {
            $queue->deleteItem($item);
          }
        }
      }
    }
    foreach (['activity', 'flagging', 'group', 'node'] as $type) {
      \Drupal::entityTypeManager()->getStorage($type)->resetCache();
    }
  }

  /** The notices about a report. */
  private function noticesOf(FlaggingInterface $report): array {
    return array_map('intval', \Drupal::database()->select('activity__field_activity_entity', 'e')->fields('e', ['entity_id'])
      ->condition('e.field_activity_entity_target_type', 'flagging')
      ->condition('e.field_activity_entity_target_id', $report->id())->execute()->fetchCol());
  }

  /** How many of the notices a person holds and has not looked at. */
  private function unseen(array $notice, string $who): int {
    return (int) \Drupal::database()->select('activity_notification_status', 'n')->condition('n.aid', $notice, 'IN')
      ->condition('n.uid', $this->people[$who]->id())->condition('n.status', 1)->countQuery()->execute()->fetchField();
  }

  /** How many of the notices a person holds at all. */
  private function held(array $notice, string $who): int {
    return (int) \Drupal::database()->select('activity_notification_status', 'n')->condition('n.aid', $notice, 'IN')
      ->condition('n.uid', $this->people[$who]->id())->countQuery()->execute()->fetchField();
  }

  /**
   * The notices of any kind a person holds and has not looked at.
   *
   * @return string[]
   *   One line for each, sorted: the notice's kind and what it is about.
   */
  private function waiting(string $who): array {
    $ids = \Drupal::database()->select('activity_notification_status', 'n')->fields('n', ['aid'])
      ->condition('n.uid', $this->people[$who]->id())->condition('n.status', 1)->execute()->fetchCol();
    $about = [];
    foreach (\Drupal::entityTypeManager()->getStorage('activity')->loadMultiple($ids) as $activity) {
      $message = $activity->get('field_activity_message')->entity;
      $about[] = ($message ? $message->getTemplate()->id() : 'no kind') . ' about ' . $activity->get('field_activity_entity')->target_type . ' ' . $activity->get('field_activity_entity')->target_id;
    }
    sort($about);
    return $about;
  }

  /** The number the bell shows; '' when it shows none. */
  private function bell(): string {
    $badge = $this->getSession()->getPage()->find('css', '.notification-bell .badge');
    return $badge === NULL ? '' : trim($badge->getText());
  }

}
