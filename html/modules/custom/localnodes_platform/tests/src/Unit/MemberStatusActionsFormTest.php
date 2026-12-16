<?php

declare(strict_types=1);

namespace Drupal\Tests\localnodes_platform\Unit;

use Drupal\Core\DependencyInjection\ContainerBuilder;
use Drupal\Core\Form\FormState;
use Drupal\Core\Session\AccountInterface;
use Drupal\Tests\UnitTestCase;
use Drupal\views\ViewExecutable;
use Drupal\views_bulk_operations\Plugin\views\field\ViewsBulkOperationsBulkForm;

/**
 * The people list's actions for an organizer, on the form VBO really builds.
 *
 * The people view (social_user's views.view.user_admin_people) puts its bulk
 * form under the VBO field's id, views_bulk_operations_bulk_form, and keys the
 * action select by index into the field's selected_actions, not by action id.
 *
 * @group localnodes_platform
 */
final class MemberStatusActionsFormTest extends UnitTestCase {

  /**
   * The VBO field id, which is also the form's header key.
   */
  private const FIELD = 'views_bulk_operations_bulk_form';

  /**
   * The people view's seven selected_actions, in the view's order.
   *
   * The seventh is added to the view by social_group's install.
   */
  private const SELECTED_ACTIONS = [
    ['action_id' => 'social_user_send_email'],
    ['action_id' => 'user_unblock_user_action', 'preconfiguration' => ['label_override' => '']],
    ['action_id' => 'user_block_user_action', 'preconfiguration' => ['label_override' => '']],
    ['action_id' => 'user_remove_role_action', 'preconfiguration' => ['label_override' => '']],
    ['action_id' => 'user_add_role_action', 'preconfiguration' => ['label_override' => '']],
    ['action_id' => 'vbo_cancel_user_action', 'preconfiguration' => ['label_override' => '']],
    ['action_id' => 'social_group_add_members_to_group_action'],
  ];

  /**
   * The select's options as VBO builds them: '' first, then index => label.
   */
  private const OPTIONS = [
    '' => '-- Select action --',
    0 => 'Send email',
    1 => 'Unblock the selected user(s)',
    2 => 'Block the selected user(s)',
    3 => 'Remove a role from the selected user(s)',
    4 => 'Add a role to the selected user(s)',
    5 => 'Cancel user account',
    6 => 'Add members to group',
  ];

  protected function setUp(): void {
    parent::setUp();
    require_once dirname(__DIR__, 3) . '/localnodes_platform.module';
  }

  protected function tearDown(): void {
    \Drupal::unsetContainer();
    parent::tearDown();
  }

  public function testOrganizerKeepsSendEmailBlockAndUnblockUnderTheirVboKeys(): void {
    $this->actor(['block users']);
    [$form, $state] = $this->peopleForm();

    localnodes_platform_form_views_form_user_admin_people_page_1_alter($form, $state, 'views_form_user_admin_people_page_1');
    $this->assertNotEmpty($form['#after_build'] ?? []);
    foreach ($form['#after_build'] as $callback) {
      $form = $callback($form, $state);
    }

    $select = $form['header'][self::FIELD]['action'];
    // Keys stay VBO's indexes, so its submit still resolves the chosen action
    // through selected_actions; labels and order stay as VBO made them.
    $this->assertSame([
      '' => '-- Select action --',
      0 => 'Send email',
      1 => 'Unblock the selected user(s)',
      2 => 'Block the selected user(s)',
    ], $select['#options']);
    $this->assertSame('select', $select['#type']);
    $this->assertSame('Action', $select['#title']);
  }

  /**
   * The filter finds the select where the admin theme moved it.
   *
   * /admin/people is an admin route. Claro's hook_form_alter moves the bulk
   * form from the header to $form['bulk_actions_container'] before any
   * after-build runs, so on the real page the header is empty by then.
   */
  public function testOrganizerFilterFindsTheSelectWhereTheAdminThemeMovedIt(): void {
    $this->actor(['block users']);
    [$form, $state] = $this->peopleForm();

    localnodes_platform_form_views_form_user_admin_people_page_1_alter($form, $state, 'views_form_user_admin_people_page_1');
    // What claro_form_alter() does to a views form with a header.
    $form['bulk_actions_container'] = $form['header'][self::FIELD];
    unset($form['header'][self::FIELD]);
    foreach ($form['#after_build'] as $callback) {
      $form = $callback($form, $state);
    }

    $this->assertSame([
      '' => '-- Select action --',
      0 => 'Send email',
      1 => 'Unblock the selected user(s)',
      2 => 'Block the selected user(s)',
    ], $form['bulk_actions_container']['action']['#options']);
  }

  /**
   * The administrator keeps every action but setting roles.
   *
   * Roles are set from the people list only by account 1 or a role holding
   * 'administer permissions'.
   */
  public function testAdministratorKeepsEveryActionButSettingRoles(): void {
    $this->actor(['block users', 'administer users']);
    [$form, $state] = $this->peopleForm();

    localnodes_platform_form_views_form_user_admin_people_page_1_alter($form, $state, 'views_form_user_admin_people_page_1');
    $this->assertNotEmpty($form['#after_build'] ?? []);
    foreach ($form['#after_build'] as $callback) {
      $form = $callback($form, $state);
    }

    $expected = self::OPTIONS;
    unset($expected[3], $expected[4]);
    $this->assertSame($expected, $form['header'][self::FIELD]['action']['#options']);
  }

  public function testWhoeverSetsRolesGetsNoAfterBuild(): void {
    $this->actor(['block users', 'administer users', 'administer permissions']);
    [$form, $state] = $this->peopleForm();

    localnodes_platform_form_views_form_user_admin_people_page_1_alter($form, $state, 'views_form_user_admin_people_page_1');

    $this->assertArrayNotHasKey('#after_build', $form);
    $this->assertSame(self::OPTIONS, $form['header'][self::FIELD]['action']['#options']);
  }

  /**
   * Puts an account holding exactly the given permissions in the container.
   */
  private function actor(array $permissions): void {
    $actor = $this->createMock(AccountInterface::class);
    $actor->method('hasPermission')->willReturnCallback(static fn ($permission) => in_array($permission, $permissions, TRUE));
    $container = new ContainerBuilder();
    $container->set('current_user', $actor);
    \Drupal::setContainer($container);
  }

  /**
   * Builds the people view's bulk form and a form state carrying its view.
   *
   * @return array{0: array, 1: \Drupal\Core\Form\FormState}
   */
  private function peopleForm(): array {
    $field = $this->createMock(ViewsBulkOperationsBulkForm::class);
    $field->options = [
      'id' => self::FIELD,
      'action_title' => 'Action',
      'selected_actions' => self::SELECTED_ACTIONS,
    ];
    $view = $this->createMock(ViewExecutable::class);
    $view->field = ['name' => new \stdClass(), self::FIELD => $field];
    $state = new FormState();
    $state->addBuildInfo('args', [$view]);
    $form = ['header' => [self::FIELD => [
      '#type' => 'container',
      'action' => [
        '#type' => 'select',
        '#title' => 'Action',
        '#options' => self::OPTIONS,
      ],
    ]]];
    return [$form, $state];
  }

}
