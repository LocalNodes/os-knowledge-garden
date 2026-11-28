<?php

declare(strict_types=1);

namespace Drupal\Tests\localnodes_platform\Kernel;

use Drupal\activity_creator\Entity\Activity;
use Drupal\group\Entity\GroupInterface;
use Drupal\localnodes_platform\Mail\GroupNoticeCleanup;
use Drupal\message\Entity\Message;
use Drupal\message\Entity\MessageTemplate;
use Drupal\node\Entity\Node;
use Drupal\node\NodeInterface;
use Drupal\social_event\Entity\EventEnrollment;
use Drupal\Tests\social_ai_indexing\Kernel\GroupAccessKernelTestBase;
use Drupal\user\UserInterface;

/**
 * A notice about a sign-up reaches the event's current organizers.
 *
 * The notice is about the sign-up record, which only site administrators may
 * open by Open Social's permission; the right question for an organizer is
 * whether they still organize the event and may see it. Run without the
 * events module, so no other grant decides it.
 *
 * @group localnodes_platform
 */
final class OrganizerNoticeDeliveryTest extends GroupAccessKernelTestBase {

  protected static $modules = [
    'language', 'block', 'dropdown', 'profile', 'social_user', 'role_delegation',
    'social_core', 'message', 'dynamic_entity_reference', 'activity_creator',
    'social_event', 'social_event_managers', 'localnodes_platform',
  ];

  /** @var \Drupal\user\UserInterface[] */
  private array $people = [];

  protected function setUp(): void {
    parent::setUp();
    $this->installConfig(['language']);
    foreach (['profile', 'message', 'activity', 'event_enrollment'] as $type) {
      $this->installEntitySchema($type);
    }
    $this->installSchema('activity_creator', ['activity_notification_status']);
    foreach (['entity', 'message', 'recipient_user', 'recipient_group', 'destinations', 'status', 'output_text'] as $suffix) {
      $field = 'field_activity_' . $suffix;
      $this->installShippedConfig('activity_creator', ["field.storage.activity.$field", "field.field.activity.activity.$field"]);
    }
    $this->installShippedConfig('social_event', ['node.type.event', 'field.field.node.event.field_content_visibility']);
    foreach (['field_event_enroll', 'field_hide_enrollments', 'field_event_send_confirmation', 'field_enroll_method'] as $name) {
      $this->installShippedConfig('social_event', ["field.storage.node.$name", "field.field.node.event.$name"]);
    }
    $this->installShippedConfig('social_event_managers', ['field.storage.node.field_event_managers', 'field.field.node.event.field_event_managers']);
    foreach (['field_event', 'field_account', 'field_enrollment_status', 'field_request_or_invite_status', 'field_request_message'] as $name) {
      $this->installShippedConfig('social_event', ["field.storage.event_enrollment.$name", "field.field.event_enrollment.event_enrollment.$name"]);
    }
    $this->installShippedConfig('social_group_flexible_group', ['group.content_type.flexible_group-group_node-event']);
    user_role_grant_permissions('verified', [
      'view node.event.field_content_visibility:public content',
      'view node.event.field_content_visibility:community content',
    ]);
    $this->container->get('module_handler')->loadInclude('localnodes_platform', 'install');
    _localnodes_platform_protect_private_groups();
    foreach (['activity_on_events_im_organizing', 'request_event_enrollment', 'member_added_by_event_organiser'] as $template) {
      MessageTemplate::create(['template' => $template, 'label' => $template])->save();
    }
    foreach (['maker', 'cohost', 'river', 'member'] as $name) {
      $this->people[$name] = $this->createPersona($name);
    }
  }

  public static function organizerTemplates(): array {
    return [['activity_on_events_im_organizing'], ['request_event_enrollment']];
  }

  /**
   * The maker and a co-host get a sign-up notice; nobody else does.
   *
   * @dataProvider organizerTemplates
   */
  public function testTheEventsOrganizersGetTheNotice(string $template): void {
    $group = $this->house('Creek Walkers', 'public', ['maker', 'cohost', 'river', 'member']);
    $event = $this->event($group, 'community', ['cohost']);
    $activity = $this->notice($event, $template);

    $this->assertFalse($this->enrollmentOf($activity)->access('view', $this->people['maker']), 'The sign-up record itself stays closed to the maker.');
    foreach (['maker', 'cohost'] as $who) {
      $this->assertSame(GroupNoticeCleanup::FULL, $this->delivery($activity, $who), "$who is told.");
      $this->assertTrue($this->cleanup()->opens($activity, (int) $this->people[$who]->id()), "$who may open it.");
    }
    foreach (['member', 'river'] as $who) {
      $this->assertSame(GroupNoticeCleanup::DROP, $this->delivery($activity, $who), "$who, who may see the event, is not told.");
      $this->assertFalse($this->cleanup()->opens($activity, (int) $this->people[$who]->id()), "$who may not open it.");
    }
  }

  /** A co-host taken off the event no longer gets it, nor opens it. */
  public function testARemovedCohostIsNotTold(): void {
    $group = $this->house('Creek Walkers', 'public', ['maker', 'cohost', 'river']);
    $event = $this->event($group, 'community', ['cohost']);
    $activity = $this->notice($event, 'activity_on_events_im_organizing');
    $event->set('field_event_managers', [])->save();

    $this->assertSame(GroupNoticeCleanup::DROP, $this->delivery($activity, 'cohost'));
    $this->assertFalse($this->cleanup()->opens($activity, (int) $this->people['cohost']->id()));
    $this->assertSame(GroupNoticeCleanup::FULL, $this->delivery($activity, 'maker'));
  }

  /** In a members-only group, an organizer who left the group is not told. */
  public function testAnOrganizerWhoMayNoLongerSeeTheEventIsNotTold(): void {
    $group = $this->house('Evening Hosts', 'members', ['maker', 'cohost', 'river']);
    $event = $this->event($group, 'group', ['cohost']);
    $activity = $this->notice($event, 'activity_on_events_im_organizing');
    $this->assertSame(GroupNoticeCleanup::FULL, $this->delivery($activity, 'cohost'));

    $group->removeMember($this->people['cohost']);
    $this->assertSame(GroupNoticeCleanup::DROP, $this->delivery($activity, 'cohost'));
    $this->assertFalse($this->cleanup()->opens($activity, (int) $this->people['cohost']->id()));
  }

  /**
   * A co-host who may no longer see the event is not told, nor opens it.
   *
   * They stay a member of the group and a co-host; only the event is no
   * longer theirs to see.
   */
  public function testACohostWhoMayNotSeeTheEventIsNotTold(): void {
    $group = $this->house('Creek Walkers', 'public', ['maker', 'cohost', 'river']);
    $event = $this->event($group, 'community', ['cohost']);
    $activity = $this->notice($event, 'activity_on_events_im_organizing');
    $this->assertSame(GroupNoticeCleanup::FULL, $this->delivery($activity, 'cohost'));

    $event->setUnpublished()->save();
    $this->container->get('entity_type.manager')->getAccessControlHandler('node')->resetCache();
    $this->assertNotNull($group->getMember($this->people['cohost']), 'The co-host is still a member.');
    $this->assertFalse($event->access('view', $this->people['cohost']), 'The co-host may not see the unpublished event.');
    $this->assertSame(GroupNoticeCleanup::DROP, $this->delivery($activity, 'cohost'));
    $this->assertFalse($this->cleanup()->opens($activity, (int) $this->people['cohost']->id()));
  }

  /** "You were added to an event" goes to the person added, no one else. */
  public function testThePersonAddedIsTold(): void {
    $group = $this->house('Creek Walkers', 'public', ['maker', 'river', 'member']);
    $event = $this->event($group, 'community', []);
    $activity = $this->notice($event, 'member_added_by_event_organiser');

    $this->assertSame(GroupNoticeCleanup::FULL, $this->delivery($activity, 'river'));
    $this->assertSame(GroupNoticeCleanup::DROP, $this->delivery($activity, 'member'));
  }

  private function cleanup(): GroupNoticeCleanup {
    return $this->container->get('localnodes_platform.group_notice_cleanup');
  }

  private function delivery(Activity $activity, string $who): int {
    foreach (['node', 'group', 'event_enrollment'] as $type) {
      $this->container->get('entity_type.manager')->getAccessControlHandler($type)->resetCache();
    }
    return $this->cleanup()->delivery($activity, (int) $this->people[$who]->id());
  }

  private function house(string $label, string $visibility, array $members): GroupInterface {
    $group = $this->createFlexibleGroup($label, $visibility);
    foreach ($members as $name) {
      $this->addMember($group, $this->people[$name]);
    }
    return $group;
  }

  private function event(GroupInterface $group, string $visibility, array $cohosts): NodeInterface {
    $event = Node::create([
      'type' => 'event',
      'title' => 'Evening walk by the creek',
      'uid' => $this->people['maker']->id(),
      'status' => NodeInterface::PUBLISHED,
      'field_content_visibility' => $visibility,
      'field_event_managers' => array_map(fn (string $n) => ['target_id' => $this->people[$n]->id()], $cohosts),
    ]);
    $event->save();
    $group->addRelationship($event, 'group_node:event');
    return $event;
  }

  /** River signs up; the notice about it, as Open Social makes it. */
  private function notice(NodeInterface $event, string $template): Activity {
    $enrollment = EventEnrollment::create([
      'user_id' => $this->people['river']->id(),
      'status' => 1,
      'field_event' => $event->id(),
      'field_account' => $this->people['river']->id(),
      'field_enrollment_status' => 1,
    ]);
    $enrollment->save();
    $message = Message::create(['template' => $template, 'uid' => $this->people['river']->id()]);
    $message->save();
    $activity = Activity::create([
      'user_id' => $this->people['river']->id(),
      'status' => 1,
      'field_activity_entity' => ['target_type' => 'event_enrollment', 'target_id' => $enrollment->id()],
      'field_activity_message' => $message->id(),
      'field_activity_destinations' => [['value' => 'notifications'], ['value' => 'email']],
      'field_activity_status' => 1,
      'field_activity_output_text' => ['value' => 'river joined an event you manage.', 'format' => 'plain_text'],
    ]);
    $activity->save();
    return $activity;
  }

  private function enrollmentOf(Activity $activity): EventEnrollment {
    $enrollment = $activity->getRelatedEntity();
    $this->assertInstanceOf(EventEnrollment::class, $enrollment);
    return $enrollment;
  }

}
