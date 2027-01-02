<?php

declare(strict_types=1);

namespace Drupal\localnodes_app\Event;

use Drupal\Core\Cache\CacheTagsInvalidatorInterface;
use Drupal\Core\Config\ConfigFactoryInterface;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Lock\LockBackendInterface;
use Drupal\Core\Session\AccountInterface;
use Drupal\group\Entity\GroupInterface;
use Drupal\group\Entity\GroupRelationship;
use Drupal\localnodes_app\Conflict;
use Drupal\localnodes_platform\Access\DepartedAuthorAccess;
use Drupal\social_event\Entity\Node\EventInterface;
use Drupal\social_event\EventEnrollmentInterface;
use Drupal\social_event_max_enroll\Service\EventMaxEnrollServiceInterface;

/**
 * Signs a person up for an event, and says what they can do about it.
 *
 * Open Social keeps these rules inside its button's form (EnrollActionForm,
 * with the capacity check in social_event_max_enroll's form alter and the
 * members-only check in our EventParticipationFormGuard). This applies the
 * same rules without a form. Callers check that the person may view the event.
 */
final class EventSignup {

  public const OPEN = 'open';
  public const GOING = 'going';
  public const FULL = 'full';
  public const CLOSED = 'closed';
  public const REQUEST_ONLY = 'request-only';
  public const MEMBERS_ONLY = 'members-only';
  public const SIGN_IN = 'sign-in';

  /**
   * Invitations the person has not answered yet.
   */
  private const INVITED = [
    EventEnrollmentInterface::INVITE_INVITED,
    EventEnrollmentInterface::INVITE_PENDING_REPLY,
  ];

  public function __construct(
    private readonly EntityTypeManagerInterface $entities,
    private readonly ConfigFactoryInterface $config,
    private readonly LockBackendInterface $lock,
    private readonly CacheTagsInvalidatorInterface $cacheTags,
    private readonly DepartedAuthorAccess $houses,
    private readonly ?EventMaxEnrollServiceInterface $capacity = NULL,
  ) {}

  /**
   * What the person can do about the event: one of this class's states.
   */
  public function state(EventInterface $event, AccountInterface $account): string {
    $enrollment = $this->enrollment($event, $account);
    if ($enrollment?->isEnrolled()) {
      return self::GOING;
    }
    if (!$event->isEnrollmentEnabled() || $event->isEnded()) {
      return self::CLOSED;
    }
    if ($account->isAnonymous()) {
      return self::SIGN_IN;
    }
    if ($this->houses->deniesParticipation($event, $account)
      || (!$enrollment && !$this->groupsAllow($event, $account))) {
      return self::MEMBERS_ONLY;
    }
    if ((string) $event->getOwnerId() !== (string) $account->id()) {
      $method = (int) $event->get('field_enroll_method')->getString();
      if ($method === EventEnrollmentInterface::ENROLL_METHOD_REQUEST) {
        return self::REQUEST_ONLY;
      }
      if ($method === EventEnrollmentInterface::ENROLL_METHOD_INVITE && !$this->isInvited($enrollment)) {
        return self::CLOSED;
      }
    }
    if ($this->spotsLeft($event) === 0 && !$this->isOrganizer($event, $account)) {
      return self::FULL;
    }
    return self::OPEN;
  }

  /**
   * Whether a person who is going can still cancel.
   */
  public function canCancel(EventInterface $event, AccountInterface $account): bool {
    return $this->enrollment($event, $account)?->isEnrolled()
      && !$event->isEnded()
      && !$this->houses->deniesParticipation($event, $account);
  }

  /**
   * The ids of the events the person has signed up for.
   */
  public function eventIds(AccountInterface $account): array {
    if ($account->isAnonymous()) {
      return [];
    }
    $rows = $this->entities->getStorage('event_enrollment')->getAggregateQuery()
      // Always the person's own, which stock access hides from them too.
      ->accessCheck(FALSE)
      ->condition('field_account', $account->id())
      ->condition('field_enrollment_status', EventEnrollmentInterface::STATUS_ENROLLED)
      ->groupBy('field_event')
      ->execute();
    return array_column($rows, 'field_event_target_id');
  }

  /**
   * How many people are going.
   */
  public function attendees(EventInterface $event): int {
    return (int) $this->entities->getStorage('event_enrollment')->getQuery()
      // A count only: members may not read each other's enrollments.
      ->accessCheck(FALSE)
      ->condition('field_event', $event->id())
      ->condition('field_enrollment_status', EventEnrollmentInterface::STATUS_ENROLLED)
      ->count()
      ->execute();
  }

  /**
   * Places left, or NULL when the event has no limit.
   */
  public function spotsLeft(EventInterface $event): ?int {
    if (!$this->capacity?->isEnabled($event)) {
      return NULL;
    }
    // Not the service's own count, which skips enrollments the current person
    // may not read and so finds places in a full event.
    return max(0, (int) $event->get('field_event_max_enroll_num')->value - $this->attendees($event));
  }

  /**
   * Signs the person up. Does nothing when they already are.
   *
   * @throws \Drupal\localnodes_app\Conflict
   */
  public function signUp(EventInterface $event, AccountInterface $account): void {
    $this->exclusively($event, function () use ($event, $account): void {
      $state = $this->state($event, $account);
      if ($state === self::GOING) {
        return;
      }
      if ($state !== self::OPEN) {
        throw new Conflict($state);
      }
      $enrollment = $this->enrollment($event, $account);
      if ($enrollment) {
        if ($this->isInvited($enrollment)) {
          $enrollment->set('field_request_or_invite_status', EventEnrollmentInterface::INVITE_ACCEPTED_AND_JOINED);
        }
        $enrollment->set('field_enrollment_status', EventEnrollmentInterface::STATUS_ENROLLED);
      }
      else {
        $enrollment = $this->entities->getStorage('event_enrollment')->create([
          'user_id' => $account->id(),
          'field_event' => $event->id(),
          'field_enrollment_status' => EventEnrollmentInterface::STATUS_ENROLLED,
          'field_account' => $account->id(),
        ]);
      }
      $enrollment->save();
      $this->invalidate($event, $account);
    });
  }

  /**
   * Cancels the person's sign-up. Does nothing when they have none.
   *
   * @throws \Drupal\localnodes_app\Conflict
   */
  public function cancel(EventInterface $event, AccountInterface $account): void {
    $this->exclusively($event, function () use ($event, $account): void {
      $enrollment = $this->enrollment($event, $account);
      if (!$enrollment?->isEnrolled()) {
        return;
      }
      if (!$this->canCancel($event, $account)) {
        throw new Conflict(self::CLOSED);
      }
      $enrollment->delete();
      $this->invalidate($event, $account);
    });
  }

  /**
   * Runs one sign-up change per event at a time, so the last place goes once.
   */
  private function exclusively(EventInterface $event, callable $change): void {
    $name = 'localnodes_app_signup:' . $event->id();
    if (!$this->lock->acquire($name)) {
      $this->lock->wait($name, 5);
      if (!$this->lock->acquire($name)) {
        throw new Conflict('busy');
      }
    }
    try {
      $change();
    }
    finally {
      $this->lock->release($name);
    }
  }

  /**
   * The person's own enrollment, read from the database each time.
   */
  private function enrollment(EventInterface $event, AccountInterface $account): ?EventEnrollmentInterface {
    if ($account->isAnonymous()) {
      return NULL;
    }
    $storage = $this->entities->getStorage('event_enrollment');
    $ids = $storage->getQuery()
      // Always the person's own, which stock access hides from them too.
      ->accessCheck(FALSE)
      ->condition('field_account', $account->id())
      ->condition('field_event', $event->id())
      ->sort('id')
      ->execute();
    if (!$ids) {
      return NULL;
    }
    $storage->resetCache($ids);
    $enrollments = $storage->loadMultiple($ids);
    $enrollment = end($enrollments);
    return $enrollment instanceof EventEnrollmentInterface ? $enrollment : NULL;
  }

  private function isInvited(?EventEnrollmentInterface $enrollment): bool {
    return $enrollment !== NULL
      && !$enrollment->get('field_request_or_invite_status')->isEmpty()
      && in_array((int) $enrollment->get('field_request_or_invite_status')->getString(), self::INVITED, TRUE);
  }

  /**
   * An event in a group is for people the group lets enroll, unless it says so.
   */
  private function groupsAllow(EventInterface $event, AccountInterface $account): bool {
    $groups = array_filter(array_map(
      static fn (GroupRelationship $relationship): ?GroupInterface => $relationship->getGroup(),
      GroupRelationship::loadByEntity($event),
    ));
    if (!$groups || $event->get('field_event_enroll_outside_group')->getString() === '1' || $this->isOrganizer($event, $account)) {
      return TRUE;
    }
    $open_types = (array) $this->config->get('social_event.settings')->get('enroll');
    foreach ($groups as $group) {
      if ($group->hasPermission('enroll to events in groups', $account)
        || (in_array($group->bundle(), $open_types, TRUE) && $group->hasPermission('join group', $account))) {
        return TRUE;
      }
    }
    return FALSE;
  }

  private function isOrganizer(EventInterface $event, AccountInterface $account): bool {
    return $account->hasPermission('manage everything enrollments') || $event->isEventManager($account);
  }

  /**
   * The tags Open Social's own button clears.
   */
  private function invalidate(EventInterface $event, AccountInterface $account): void {
    $this->cacheTags->invalidateTags([
      'enrollment:' . $event->id() . '-' . $account->id(),
      'node:' . $event->id(),
    ]);
  }

}
