<?php

declare(strict_types=1);

namespace Drupal\Tests\localnodes_events\Functional;

use Drupal\activity_send_email\Plugin\ActivityDestination\EmailActivityDestination;
use Drupal\group\Entity\Group;
use Drupal\group\Entity\GroupInterface;
use Drupal\node\Entity\Node;
use Drupal\node\NodeInterface;
use Drupal\search_api\Entity\Server;
use Drupal\social_event\Entity\EventEnrollment;
use Drupal\symfony_mailer_test\MailerTestServiceInterface;
use Drupal\Tests\BrowserTestBase;
use Drupal\user\UserInterface;

/**
 * An event's organizers are told when someone signs up.
 *
 * A full site, because the notice passes through Open Social's message,
 * activity and mail queues; they are worked by cron, as the site's worker
 * runs it.
 *
 * @group localnodes_events
 * @group phase22_functional
 */
final class OrganizerNoticeTest extends BrowserTestBase {

  protected $profile = 'social';

  protected $defaultTheme = 'socialblue';

  protected $strictConfigSchema = FALSE;

  private const TEMPLATE = 'activity_on_events_im_organizing';

  /**
   * The subject of the sign-up notice's mail.
   *
   * The group's own notices (someone joined, new content) go to the same
   * people and are not counted.
   */
  private const SUBJECT = 'You have a new enrollment to your event';

  /** @var \Drupal\user\UserInterface[] */
  private array $people = [];

  protected function setUp(): void {
    ob_start();
    try {
      parent::setUp();
    }
    finally {
      ob_end_clean();
    }
    $solr = Server::load('social_solr');
    if ($solr !== NULL) {
      $backend_config = $solr->getBackendConfig();
      $backend_config['connector_config']['host'] = 'solr.invalid';
      $solr->setBackendConfig($backend_config)->save();
    }
    $this->container->get('module_installer')->install(['localnodes_platform', 'symfony_mailer_test']);
    $this->rebuildAll();
    $this->container->get('module_handler')->loadAll();
    foreach (['maker', 'cohost', 'river', 'mo_maker', 'mo_member', 'outsider'] as $name) {
      $this->people[$name] = $this->createUser([], $name, FALSE, ['roles' => ['verified']]);
      // Not a reserved test domain: the site drops mail to those on purpose.
      $this->people[$name]->setEmail($name . '@walk.internal')->save();
    }
  }

  /** Maker and co-host each get one notice and one mail at once; the attendee none. */
  public function testTheOrganizersAreToldAtOnce(): void {
    $group = $this->group('Creek Walkers', 'public', ['maker', 'cohost', 'river']);
    $event = $this->event('Evening walk by the creek', 'maker', 'public', ['cohost'], $group);
    $this->settle();
    $this->clearMails();

    $this->enroll($event, 'river');
    $this->settle();

    foreach (['maker', 'cohost'] as $who) {
      $this->assertSame(1, $this->notices($who), "$who has one notice of the sign-up.");
      $this->assertSame(1, $this->mailsTo($who), "$who is sent one mail at once.");
    }
    $this->assertSame(0, $this->notices('river'), 'The person who signed up is not told.');
    $this->assertSame(0, $this->mailsTo('river'));
  }

  /** On a daily summary, a co-host removed before it goes out gets nothing. */
  public function testADailySummaryGoesOnlyToCurrentOrganizers(): void {
    $group = $this->group('Creek Walkers', 'public', ['maker', 'cohost', 'river']);
    $event = $this->event('Evening walk by the creek', 'maker', 'public', ['cohost'], $group);
    foreach (['maker', 'cohost'] as $who) {
      EmailActivityDestination::setSendEmailUserSettings($this->people[$who], [self::TEMPLATE => 'daily']);
    }
    $this->settle();
    $this->clearMails();

    $this->enroll($event, 'river');
    // The notices are made and wait for the summary.
    $this->settle(FALSE);
    $this->assertSame(0, $this->mailsTo('maker'), 'Nothing at once on a daily summary.');
    $this->assertSame(1, $this->notices('cohost'));

    $event = Node::load($event->id());
    $event->set('field_event_managers', [])->save();
    $this->settle();

    $this->assertSame(1, $this->summariesTo('maker'), 'The maker gets the summary.');
    $this->assertSame(0, $this->summariesTo('cohost'), 'A removed co-host gets no summary.');
    $this->assertSame(0, $this->mailsTo('cohost'));
  }

  /** A members-only event: its organizer (a member) is told. */
  public function testAMembersOnlyEventsOrganizerIsTold(): void {
    $group = $this->group('Evening Hosts', 'members', ['mo_maker', 'mo_member']);
    $event = $this->event('Hosts planning chat', 'mo_maker', 'group', [], $group);
    $this->settle();
    $this->clearMails();

    $this->enroll($event, 'mo_member');
    $this->settle();

    $this->assertSame(1, $this->notices('mo_maker'));
    $this->assertSame(1, $this->mailsTo('mo_maker'));
    $this->assertSame(0, $this->notices('outsider'));
    $this->assertSame(0, $this->mailsTo('outsider'));
  }

  /**
   * Runs cron as the site's worker does, until nothing is left to do.
   *
   * @param bool $digest
   *   Whether a daily summary may go out in this run.
   */
  private function settle(bool $digest = TRUE): void {
    $state = $this->container->get('state');
    $database = $this->container->get('database');
    // Each step (message, activity, mail job, mail) is picked up by the next
    // cron run, as on the site where the worker runs cron every minute.
    for ($round = 0; $round < 12; $round++) {
      // A summary goes out when its interval has passed since the last one.
      $state->set('digest.daily.last_run', $digest ? 0 : \Drupal::time()->getRequestTime() + 86400 * 365);
      // Each pass stands for one minute of the worker: the site's cron jobs
      // run at most once a minute, so their last runs are moved a minute back.
      $database->update('ultimate_cron_log')
        ->expression('start_time', 'start_time - 60')
        ->expression('end_time', 'end_time - 60')
        ->execute();
      $this->container->get('cron')->run();
      $rows = array_merge(
        $database->query("SELECT name FROM {queue} WHERE name LIKE 'activity%'")->fetchCol(),
        $database->query("SELECT type FROM {advancedqueue} WHERE state = 'queued'")->fetchCol(),
      );
      $waiting = count($rows);
      if ($waiting === 0) {
        break;
      }
      // Open Social leaves a new item's message until it is five seconds old.
      usleep(1000000);
    }
    $this->assertSame(0, $waiting, 'The notice queues are empty; waiting: ' . implode(', ', $rows));
    $state->resetCache();
  }

  private function notices(string $who): int {
    $storage = $this->container->get('entity_type.manager')->getStorage('activity');
    $storage->resetCache();
    $ids = $storage->getQuery()->accessCheck(FALSE)
      ->condition('field_activity_recipient_user', $this->people[$who]->id())
      ->condition('field_activity_destinations', 'notifications')
      ->execute();
    $count = 0;
    foreach ($storage->loadMultiple($ids) as $activity) {
      $message = $activity->get('field_activity_message')->entity;
      if ($message && $message->bundle() === self::TEMPLATE) {
        $count++;
      }
    }
    return $count;
  }

  /** Forgets the mail sent so far (the group's own welcome notices). */
  private function clearMails(): void {
    $this->container->get('state')->delete(MailerTestServiceInterface::STATE_KEY);
  }

  /** Sign-up notice mails to a person so far (kept, not cleared). */
  private function mailsTo(string $who): int {
    $state = $this->container->get('state');
    $state->resetCache();
    $address = $this->people[$who]->getEmail();
    $count = 0;
    foreach ($state->get(MailerTestServiceInterface::STATE_KEY, []) as $mail) {
      if ($mail->getSubject() !== self::SUBJECT) {
        continue;
      }
      foreach ($mail->getTo() as $to) {
        if ($to->getEmail() === $address) {
          $count++;
        }
      }
    }
    return $count;
  }

  /**
   * Daily summary mails to a person that tell of a sign-up, so far.
   *
   * The summary carries the sign-up notice's mail text, which names the
   * person who signed up, not the event.
   */
  private function summariesTo(string $who): int {
    $state = $this->container->get('state');
    $state->resetCache();
    $address = $this->people[$who]->getEmail();
    $count = 0;
    foreach ($state->get(MailerTestServiceInterface::STATE_KEY, []) as $mail) {
      if (!str_starts_with((string) $mail->getSubject(), 'Notification from ')
        || !str_contains((string) $mail->getHtmlBody(), 'joined an event you manage')) {
        continue;
      }
      foreach ($mail->getTo() as $to) {
        if ($to->getEmail() === $address) {
          $count++;
        }
      }
    }
    return $count;
  }

  private function group(string $label, string $visibility, array $members): GroupInterface {
    $group = Group::create([
      'type' => 'flexible_group',
      'label' => $label,
      'uid' => $this->people[$members[0]]->id(),
      'field_flexible_group_visibility' => $visibility,
      'field_group_allowed_visibility' => $visibility === 'members' ? ['group'] : ['public', 'community', 'group'],
      'field_group_allowed_join_method' => 'added',
    ]);
    $group->save();
    foreach ($members as $name) {
      $group->addMember($this->people[$name]);
    }
    return $group;
  }

  private function event(string $title, string $maker, string $visibility, array $cohosts, GroupInterface $group): NodeInterface {
    $event = Node::create([
      'type' => 'event',
      'title' => $title,
      'uid' => $this->people[$maker]->id(),
      'status' => NodeInterface::PUBLISHED,
      'field_event_date' => '2027-03-11T01:00:00',
      'field_event_date_end' => '2027-03-11T03:00:00',
      'field_content_visibility' => $visibility,
      'field_event_enroll' => 1,
      'field_enroll_method' => 1,
      'field_event_managers' => array_map(fn (string $n) => ['target_id' => $this->people[$n]->id()], $cohosts),
    ]);
    $event->save();
    $group->addRelationship($event, 'group_node:event');
    return $event;
  }

  private function enroll(NodeInterface $event, string $who): void {
    // As the sign-up button does it: the person signing up is the current user.
    $this->container->get('account_switcher')->switchTo($this->people[$who]);
    try {
      EventEnrollment::create([
        'user_id' => $this->people[$who]->id(),
        'status' => 1,
        'field_event' => $event->id(),
        'field_account' => $this->people[$who]->id(),
        'field_enrollment_status' => 1,
      ])->save();
    }
    finally {
      $this->container->get('account_switcher')->switchBack();
    }
  }

}
