<?php

declare(strict_types=1);

namespace Drupal\Tests\localnodes_app\Kernel;

use Drupal\Core\Session\AccountInterface;
use Drupal\group\Entity\GroupInterface;
use Drupal\localnodes_app\Controller\AppController;
use Drupal\node\Entity\Node;
use Drupal\social_event\Entity\Node\EventInterface;
use Drupal\Tests\social_ai_indexing\Kernel\GroupAccessKernelTestBase;
use Symfony\Component\HttpFoundation\Request;

/**
 * A site with groups and events, a member, and someone in no group.
 */
abstract class AppKernelTestBase extends GroupAccessKernelTestBase {

  protected static $modules = ['address', 'block', 'localnodes_platform', 'localnodes_app', 'role_delegation', 'social_event', 'social_event_managers', 'social_user', 'profile'];

  protected AccountInterface $member;

  protected AccountInterface $outsider;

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

  protected function ask(AccountInterface $who, string $call, ?string $uuid = NULL, int $status = 200, array $query = [], ?array $body = NULL): array {
    foreach (array_filter(['node', 'group', 'event_enrollment', 'comment', 'post'], $this->container->get('entity_type.manager')->hasDefinition(...)) as $type) {
      $this->container->get('entity_type.manager')->getAccessControlHandler($type)->resetCache();
    }
    // Each call stands for a request of its own.
    $this->container->get('entity.memory_cache')->deleteAll();
    $this->container->get('current_user')->setAccount($who);
    $controller = AppController::create($this->container);
    $given = $uuid === NULL ? [] : explode('/', $uuid);
    foreach ((new \ReflectionMethod($controller, $call))->getParameters() as $parameter) {
      if ((string) $parameter->getType() === Request::class) {
        $given[] = Request::create('/', 'GET', array_filter($query, static fn (mixed $value): bool => $value !== NULL), content: $body === NULL ? NULL : json_encode($body));
      }
    }
    $response = $controller->$call(...$given);
    $this->assertSame($status, $response->getStatusCode(), $call . ': ' . $response->getContent());
    $this->assertStringContainsString('no-store', $response->headers->get('Cache-Control'));
    return json_decode($response->getContent(), TRUE);
  }

  protected function group(string $title, string $visibility): GroupInterface {
    $group = $this->createFlexibleGroup($title, $visibility);
    $this->addMember($group, $this->member);
    return $group;
  }

  protected function event(GroupInterface $group, array $values = []): EventInterface {
    $event = Node::create($values + [
      'type' => 'event', 'uid' => $this->siteOwner->id(), 'status' => 1, 'title' => 'Work day',
      'field_content_visibility' => 'public', 'field_event_enroll' => 1, 'field_hide_enrollments' => 0, 'field_enroll_method' => 1,
      'field_event_date' => '2090-01-01T10:00:00', 'field_event_date_end' => '2090-01-01T12:00:00',
    ]);
    $event->save();
    $group->addRelationship($event, 'group_node:event');
    return $event;
  }

}
