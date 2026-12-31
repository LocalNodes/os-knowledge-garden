<?php

declare(strict_types=1);

namespace Drupal\Tests\localnodes_app\Kernel;

use Drupal\Core\Session\AccountInterface;
use Drupal\Core\Session\AnonymousUserSession;
use Drupal\group\Entity\GroupInterface;
use Drupal\localnodes_app\Controller\AppController;
use Drupal\localnodes_app\Event\EventSignup;
use Drupal\node\Entity\Node;
use Drupal\social_event\Entity\EventEnrollment;
use Drupal\social_event\Entity\Node\EventInterface;
use Drupal\social_event\EventEnrollmentInterface;
use Drupal\Tests\social_ai_indexing\Kernel\GroupAccessKernelTestBase;

/**
 * What the website and the phone app are told, and what they may change.
 *
 * @group localnodes_app
 * @group house_privacy
 */
final class AppEndpointsTest extends GroupAccessKernelTestBase {

  protected static $modules = ['address', 'block', 'localnodes_platform', 'localnodes_app', 'role_delegation', 'social_event', 'social_event_managers', 'social_user', 'profile'];

  private AccountInterface $member;

  private AccountInterface $outsider;

  protected function setUp(): void {
    parent::setUp();
    $this->installEntitySchema('event_enrollment');
    $this->installEntitySchema('profile');
    $this->installConfig(['datetime']);
    $this->installShippedConfig('social_event', ['node.type.event', 'field.field.node.event.body', 'field.field.node.event.field_content_visibility', 'social_event.settings']);
    foreach (['field_event_enroll', 'field_hide_enrollments', 'field_enroll_method', 'field_event_date', 'field_event_date_end', 'field_event_all_day', 'field_event_location', 'field_event_address', 'field_event_enroll_outside_group'] as $name) {
      $this->installShippedConfig('social_event', ["field.storage.node.$name", "field.field.node.event.$name"]);
    }
    $this->installShippedConfig('social_event_managers', ['field.storage.node.field_event_managers', 'field.field.node.event.field_event_managers']);
    foreach (['field_event', 'field_account', 'field_enrollment_status', 'field_request_or_invite_status'] as $name) {
      $this->installShippedConfig('social_event', ["field.storage.event_enrollment.$name", "field.field.event_enrollment.event_enrollment.$name"]);
    }
    $this->installShippedConfig('social_group_flexible_group', ['taxonomy.vocabulary.group_type', 'group.content_type.flexible_group-group_node-event']);
    user_role_grant_permissions('verified', [
      'view public flexible_group group', 'view community flexible_group group', 'view members flexible_group group',
      'view node.event.field_content_visibility:public content', 'view node.event.field_content_visibility:community content',
    ]);
    $loader = $this->container->get('module_handler');
    $loader->loadInclude('social_group_flexible_group', 'install');
    social_group_flexible_group_install();
    $loader->loadInclude('localnodes_platform', 'install');
    _localnodes_platform_protect_private_groups();
    $this->member = $this->createUser([], 'member', FALSE, ['roles' => ['verified']]);
    $this->outsider = $this->createUser([], 'outsider', FALSE, ['roles' => ['verified']]);
  }

  public function testAMembersOnlyGroupIsNotThereForAnyoneElse(): void {
    $group = $this->group('Evening Hosts', 'members');
    $event = $this->event($group, ['field_content_visibility' => 'group']);

    $this->assertSame(['Evening Hosts'], array_column($this->ask($this->member, 'myGroups'), 'title'));
    $this->assertSame('member', $this->ask($this->member, 'group', $group->uuid())['membership']);
    $this->assertSame([$event->uuid()], array_column($this->ask($this->member, 'groupEvents', $group->uuid()), 'id'));
    $this->assertSame('open', $this->ask($this->member, 'event', $event->uuid())['signup']['state']);

    foreach ([[$this->outsider, 404], [new AnonymousUserSession(), 401]] as [$who, $status]) {
      foreach ([['group', $group], ['groupEvents', $group], ['event', $event], ['signUp', $event], ['cancelSignUp', $event]] as [$call, $item]) {
        $this->ask($who, $call, $item->uuid(), $status);
      }
    }
    $this->assertSame([], $this->ask($this->outsider, 'myGroups'));
    $this->assertSame([$event->uuid()], array_column($this->ask($this->member, 'myEvents'), 'id'));
    $this->assertSame([], $this->ask($this->outsider, 'myEvents'));
    $this->ask(new AnonymousUserSession(), 'myGroups', NULL, 401);
    $this->ask(new AnonymousUserSession(), 'myEvents', NULL, 401);
    $this->ask(new AnonymousUserSession(), 'me', NULL, 401);
    $this->assertSame(0, $this->enrollments($event));
  }

  public function testAMembersOnlyEventInAnOpenGroupIsLeftOutForNonMembers(): void {
    $group = $this->group('Hillside Builders', 'public');
    $open = $this->event($group);
    $private = $this->event($group, ['field_content_visibility' => 'group']);
    $this->assertCount(2, $this->ask($this->member, 'groupEvents', $group->uuid()));
    $this->assertSame([$open->uuid()], array_column($this->ask($this->outsider, 'groupEvents', $group->uuid()), 'id'));
    $this->ask($this->outsider, 'event', $private->uuid(), 404);
    $this->assertSame('none', $this->ask($this->outsider, 'group', $group->uuid())['membership']);
  }

  public function testSomeoneWhoLeftAMembersOnlyGroupLosesItsEvents(): void {
    $group = $this->group('Evening Hosts', 'members');
    $event = $this->event($group, ['field_content_visibility' => 'group']);
    $group->removeMember($this->member);
    $this->ask($this->member, 'group', $group->uuid(), 404);
    $this->ask($this->member, 'event', $event->uuid(), 404);
    $this->ask($this->member, 'signUp', $event->uuid(), 404);
    $this->assertSame([], $this->ask($this->member, 'myGroups'));
    $this->assertSame([], $this->ask($this->member, 'myEvents'));
  }

  public function testMyEventsAreTheNextOnesOfMyGroupsAndThoseISignedUpFor(): void {
    $mine = $this->group('Hillside Builders', 'public');
    $on = fn (string $day): array => ['title' => $day, 'field_event_date' => "{$day}T10:00:00", 'field_event_date_end' => "{$day}T12:00:00"];
    $this->event($mine, $on('2090-03-01'));
    $this->event($mine, $on('2090-01-01'));
    $this->event($mine, $on('2020-01-01'));
    $this->event($mine, ['status' => 0] + $on('2090-01-02'));
    $this->event($mine, ['field_event_date_end' => '2090-02-02T12:00:00'] + $on('2020-02-02'));
    $other = $this->createFlexibleGroup('Creek Walkers', 'public');
    $this->event($other, $on('2090-02-01'));
    $joined = $this->event($other, ['field_event_enroll_outside_group' => 1] + $on('2090-02-02'));
    $this->ask($this->member, 'signUp', $joined->uuid());

    $events = $this->ask($this->member, 'myEvents');
    $this->assertSame(['2020-02-02', '2090-01-01', '2090-02-02', '2090-03-01'], array_column($events, 'title'));
    $this->assertSame(['open', 'open', 'going', 'open'], array_column(array_column($events, 'signup'), 'state'));
    $this->assertSame('Creek Walkers', $events[2]['group']['title']);
    // A list and the event itself never disagree.
    $this->assertSame($events[2], array_intersect_key($this->ask($this->member, 'event', $joined->uuid()), $events[2]));

    $joined->set('field_content_visibility', 'group')->save();
    $this->assertNotContains('2090-02-02', array_column($this->ask($this->member, 'myEvents'), 'title'));
  }

  public function testMyEventsStopAtTwenty(): void {
    $group = $this->group('Hillside Builders', 'public');
    foreach (range(1, 22) as $day) {
      $this->event($group, ['title' => "Day $day", 'field_event_date' => sprintf('2090-01-%02dT10:00:00', $day)]);
    }
    $titles = array_column($this->ask($this->member, 'myEvents'), 'title');
    $this->assertCount(20, $titles);
    $this->assertSame(['Day 1', 'Day 20'], [$titles[0], $titles[19]]);
  }

  public function testSigningUpAndCancellingLeaveOneEnrollmentOrNone(): void {
    $event = $this->event($this->group('Hillside Builders', 'public'));
    foreach ([1, 2] as $time) {
      $answer = $this->ask($this->member, 'signUp', $event->uuid());
      $this->assertSame(['state' => 'going', 'canCancel' => TRUE], $answer['signup'], "Sign-up $time");
      $this->assertSame(1, $answer['attendeeCount']);
      $this->assertSame(1, $this->enrollments($event));
    }
    foreach ([1, 2] as $time) {
      $this->assertSame('open', $this->ask($this->member, 'cancelSignUp', $event->uuid())['signup']['state'], "Cancel $time");
      $this->assertSame(0, $this->enrollments($event));
    }
  }

  public function testAGroupEventIsForItsMembersUnlessItSaysOtherwise(): void {
    $group = $this->group('Hillside Builders', 'public');
    $event = $this->event($group);
    $this->assertSame(EventSignup::MEMBERS_ONLY, $this->ask($this->outsider, 'event', $event->uuid())['signup']['state']);
    $this->ask($this->outsider, 'signUp', $event->uuid(), 409);
    $welcome = $this->event($group, ['field_event_enroll_outside_group' => 1]);
    $this->assertSame('going', $this->ask($this->outsider, 'signUp', $welcome->uuid())['signup']['state']);
  }

  /** @dataProvider refusals */
  public function testSignUpIsRefusedWhereTheEventDoesNotTakeIt(array $values, string $state): void {
    $event = $this->event($this->group('Hillside Builders', 'public'), $values);
    $this->assertSame($state, $this->ask($this->member, 'event', $event->uuid())['signup']['state']);
    $this->ask($this->member, 'signUp', $event->uuid(), 409);
    $this->assertSame(0, $this->enrollments($event));
  }

  public static function refusals(): array {
    return [
      'over' => [['field_event_date' => '2020-01-01T10:00:00', 'field_event_date_end' => '2020-01-01T12:00:00'], 'closed'],
      'sign-up off' => [['field_event_enroll' => 0], 'closed'],
      'the organizer approves people' => [['field_enroll_method' => EventEnrollmentInterface::ENROLL_METHOD_REQUEST], 'request-only'],
      'invited people only' => [['field_enroll_method' => EventEnrollmentInterface::ENROLL_METHOD_INVITE], 'closed'],
    ];
  }

  public function testAnInvitedPersonCanSignUpToAnInviteOnlyEvent(): void {
    $event = $this->event($this->group('Hillside Builders', 'public'), ['field_enroll_method' => EventEnrollmentInterface::ENROLL_METHOD_INVITE]);
    $invitation = EventEnrollment::create([
      'user_id' => $this->siteOwner->id(), 'field_event' => $event->id(), 'field_account' => $this->member->id(),
      'field_enrollment_status' => 0, 'field_request_or_invite_status' => EventEnrollmentInterface::INVITE_PENDING_REPLY,
    ]);
    $invitation->save();
    $this->assertSame('going', $this->ask($this->member, 'signUp', $event->uuid())['signup']['state']);
    $this->assertSame(1, $this->enrollments($event));
    $this->assertEquals(EventEnrollmentInterface::INVITE_ACCEPTED_AND_JOINED, EventEnrollment::load($invitation->id())->get('field_request_or_invite_status')->value);
  }

  public function testNobodyCancelsAfterTheEvent(): void {
    $event = $this->event($this->group('Hillside Builders', 'public'));
    $this->ask($this->member, 'signUp', $event->uuid());
    $event->set('field_event_date', '2020-01-01T10:00:00')->set('field_event_date_end', '2020-01-01T12:00:00')->save();
    $this->assertSame(['state' => 'going', 'canCancel' => FALSE], $this->ask($this->member, 'event', $event->uuid())['signup']);
    $this->ask($this->member, 'cancelSignUp', $event->uuid(), 409);
    $this->assertSame(1, $this->enrollments($event));
  }

  public function testAFullEventTakesNobodyElse(): void {
    $this->enableModules(['social_event_max_enroll']);
    foreach (['field_event_max_enroll', 'field_event_max_enroll_num'] as $name) {
      $this->installShippedConfig('social_event_max_enroll', ["field.storage.node.$name", "field.field.node.event.$name"]);
    }
    $this->config('social_event_max_enroll.settings')->set('max_enroll', TRUE)->save();
    $group = $this->group('Hillside Builders', 'public');
    $second = $this->createUser([], 'second', FALSE, ['roles' => ['verified']]);
    $this->addMember($group, $second);
    $event = $this->event($group, ['field_event_max_enroll' => 1, 'field_event_max_enroll_num' => 1]);

    $this->assertSame(1, $this->ask($second, 'event', $event->uuid())['spotsLeft']);
    $this->assertSame(0, $this->ask($this->member, 'signUp', $event->uuid())['spotsLeft']);
    $this->assertSame('full', $this->ask($second, 'event', $event->uuid())['signup']['state']);
    $this->ask($second, 'signUp', $event->uuid(), 409);
    $this->ask($this->member, 'cancelSignUp', $event->uuid());
    $this->assertSame('going', $this->ask($second, 'signUp', $event->uuid())['signup']['state']);
  }

  public function testAHiddenAttendeeListHidesTheCountToo(): void {
    $event = $this->event($this->group('Hillside Builders', 'public'), ['field_hide_enrollments' => 1]);
    $this->assertNull($this->ask($this->member, 'signUp', $event->uuid())['attendeeCount']);
  }

  public function testTimesCarryTheOffsetPeopleReadThemIn(): void {
    $this->config('system.date')->set('timezone.default', 'America/Denver')->save();
    date_default_timezone_set('America/Denver');
    $event = $this->event($this->group('Hillside Builders', 'public'), ['field_event_date' => '2090-07-01T16:00:00', 'field_event_date_end' => NULL]);
    $answer = $this->ask($this->member, 'event', $event->uuid());
    $this->assertSame('2090-07-01T10:00:00-06:00', $answer['startsAt']);
    $this->assertNull($answer['endsAt']);
  }

  public function testNeitherWriteRouteWorksWithoutTheBrowsersToken(): void {
    $routes = $this->container->get('router.route_provider');
    foreach (['localnodes_app.sign_up' => ['PUT'], 'localnodes_app.cancel_sign_up' => ['DELETE']] as $name => $methods) {
      $this->assertSame($methods, $routes->getRouteByName($name)->getMethods());
      $this->assertSame('TRUE', $routes->getRouteByName($name)->getRequirement('_csrf_request_header_token'), $name);
    }
    foreach ($routes->getAllRoutes() as $name => $route) {
      if (str_starts_with($route->getPath(), '/api/app/') && $route->getMethods() !== ['GET']) {
        $this->assertSame('TRUE', $route->getRequirement('_csrf_request_header_token'), "$name changes something.");
      }
    }
  }

  private function ask(AccountInterface $who, string $call, ?string $uuid = NULL, int $status = 200): array {
    foreach (['node', 'group', 'event_enrollment'] as $type) {
      $this->container->get('entity_type.manager')->getAccessControlHandler($type)->resetCache();
    }
    $this->container->get('current_user')->setAccount($who);
    $controller = AppController::create($this->container);
    $response = $uuid === NULL ? $controller->$call() : $controller->$call($uuid);
    $this->assertSame($status, $response->getStatusCode(), $call . ': ' . $response->getContent());
    $this->assertStringContainsString('no-store', $response->headers->get('Cache-Control'));
    return json_decode($response->getContent(), TRUE);
  }

  private function group(string $title, string $visibility): GroupInterface {
    $group = $this->createFlexibleGroup($title, $visibility);
    $this->addMember($group, $this->member);
    return $group;
  }

  private function event(GroupInterface $group, array $values = []): EventInterface {
    $event = Node::create($values + [
      'type' => 'event', 'uid' => $this->siteOwner->id(), 'status' => 1, 'title' => 'Work day',
      'field_content_visibility' => 'public', 'field_event_enroll' => 1, 'field_hide_enrollments' => 0, 'field_enroll_method' => 1,
      'field_event_date' => '2090-01-01T10:00:00', 'field_event_date_end' => '2090-01-01T12:00:00',
    ]);
    $event->save();
    $group->addRelationship($event, 'group_node:event');
    return $event;
  }

  private function enrollments(EventInterface $event): int {
    return (int) $this->container->get('entity_type.manager')->getStorage('event_enrollment')->getQuery()
      ->accessCheck(FALSE)->condition('field_event', $event->id())->count()->execute();
  }

}
