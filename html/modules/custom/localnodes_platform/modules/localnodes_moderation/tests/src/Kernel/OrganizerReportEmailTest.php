<?php

declare(strict_types=1);

namespace Drupal\Tests\localnodes_moderation\Kernel;

use Drupal\activity_send_email\Plugin\ActivityDestination\EmailActivityDestination;
use Drupal\message\Entity\MessageTemplate;
use Drupal\user\Entity\User;

/**
 * A group's organizer chooses how report emails reach them.
 *
 * The choice is offered to an organizer as it is to the site's report
 * readers, and to nobody else. Set to at once they get the email, set to
 * daily it waits for the daily email, set to off they get none.
 *
 * @group localnodes_moderation
 */
final class OrganizerReportEmailTest extends ReportNoticeKernelTestBase {

  public function testTheChoiceIsOfferedToOrganizersAndReportReaders(): void {
    $organizer = $this->createPersona('organizer');
    $member = $this->createPersona('plain_member');
    $manager = $this->staff('sitemanager', 'manager_outside');
    $this->addOrganizer($this->groups['members'], $organizer);
    $this->addMember($this->groups['members'], $member);
    $templates = ['content_reported' => MessageTemplate::load('content_reported')];
    foreach (['organizer' => [$organizer, 1], 'plain member' => [$member, 0], 'site manager' => [$manager, 1]] as $who => [$account, $times]) {
      $this->setCurrentUser($account);
      $items = ['message_to_me' => ['templates' => []]];
      $this->container->get('module_handler')->alter('activity_send_email_notifications', $items, $templates);
      $this->assertSame($times, count(array_keys($items['message_to_me']['templates'], 'content_reported', TRUE)), "The report email choice for the $who.");
    }
  }

  /** The choice, the emails sent at once, the lines waiting for the daily email. */
  public static function choices(): array {
    return ['at once' => ['immediately', 1, 0], 'daily' => ['daily', 0, 1], 'off' => ['none', 0, 0]];
  }

  /** @dataProvider choices */
  public function testAnOrganizersChoiceDecidesTheirEmail(string $choice, int $mails, int $waiting): void {
    $organizer = $this->createPersona('organizer');
    $author = $this->createPersona('author');
    $this->addOrganizer($this->groups['members'], $organizer);
    $this->addMember($this->groups['members'], $author);
    $report = $this->report($this->item('post', 'members', $author), $author);
    [$activity, $message] = $this->notice($report, $organizer);

    EmailActivityDestination::setSendEmailUserSettings(User::load($organizer->id()), ['content_reported' => $choice]);
    foreach (['immediately', 'daily', 'none'] as $frequency) {
      $chosen = array_map('intval', array_values(EmailActivityDestination::getSendEmailUsersIdsByFrequency([$organizer->id()], 'content_reported', $frequency)));
      $this->assertSame($frequency === $choice ? [(int) $organizer->id()] : [], $chosen, "The stored choice is sent as $choice only.");
    }
    $sent = $this->deliver($choice, $activity, $message, $organizer);
    $this->assertCount($mails, $sent);
    $this->assertSame($waiting, $this->stored($activity, $organizer)[0]);
    if ($mails === 1) {
      $this->assertSame(User::load($organizer->id())->getEmail(), $sent[0]['to']);
      $this->assertStringContainsString(self::WORDS, $sent[0]['body']);
    }
    if ($choice === 'daily') {
      $daily = $this->deliver('queued_digest', $activity, $message, $organizer);
      $this->assertCount(1, $daily, 'The daily email carries the report notice.');
      $this->assertStringContainsString(self::DAILY, $daily[0]['body']);
    }
  }

}
