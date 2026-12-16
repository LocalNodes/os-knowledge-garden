<?php

declare(strict_types=1);

namespace Drupal\Tests\group_agreements\Kernel;

use Drupal\Core\Form\FormState;
use Drupal\Core\Url;
use Drupal\group\Entity\Group;
use Drupal\group\Entity\GroupInterface;
use Drupal\group_agreements\Entity\GroupRules;
use Drupal\group_agreements\Form\AcceptRulesForm;
use Drupal\group_agreements\RulesRepository;
use Drupal\Tests\social_ai_indexing\Kernel\GroupAccessKernelTestBase;
use Drupal\user\UserInterface;

/**
 * Accepting the rules records the revision the member read, and only that.
 *
 * The form carries the revision it was built for. When the organiser publishes
 * a newer revision after the member's checks passed and before the submit
 * runs, nothing is saved, the member is told the rules changed and is sent to
 * the rules page. A revision of another group, or one that does not exist, is
 * never taken from the form's hidden value. The form also carries a token made
 * for the member's session, the group and the revision shown, so a revision the
 * member was not shown is never accepted.
 *
 * @group group_agreements
 */
final class AcceptReadRevisionTest extends GroupAccessKernelTestBase {

  /**
   * {@inheritdoc}
   */
  protected static $modules = ['block', 'localnodes_platform', 'group_agreements'];

  /**
   * The organiser of both groups.
   */
  private UserInterface $organiser;

  /**
   * An ordinary member of both groups.
   */
  private UserInterface $member;

  /**
   * The group the form is built for.
   */
  private GroupInterface $group;

  /**
   * A second group the member also belongs to.
   */
  private GroupInterface $otherGroup;

  /**
   * {@inheritdoc}
   */
  protected function setUp(): void {
    parent::setUp();
    $this->installEntitySchema('group_agreements_rules');
    $this->installEntitySchema('group_agreements_acceptance');
    foreach (['sitemanager', 'contentmanager'] as $role) {
      user_role_grant_permissions($role, [
        'bypass node access', 'administer nodes', 'manage all groups',
        'view public flexible_group group', 'view community flexible_group group',
        'view members flexible_group group',
      ]);
    }
    $handler = $this->container->get('module_handler');
    $handler->loadInclude('localnodes_platform', 'install');
    if (function_exists('_localnodes_platform_protect_private_groups')) {
      _localnodes_platform_protect_private_groups();
    }
    $handler->loadInclude('group_agreements', 'install');
    group_agreements_install(FALSE);

    $this->organiser = $this->createUser([], 'read_organiser', FALSE, ['roles' => ['verified']]);
    $this->member = $this->createUser([], 'read_member', FALSE, ['roles' => ['verified']]);
    $this->group = $this->makeGroup('Shared care circle');
    $this->otherGroup = $this->makeGroup('Second care circle');
  }

  /**
   * A public group with the organiser as its manager and the member in it.
   */
  private function makeGroup(string $label): GroupInterface {
    $group = Group::create([
      'type' => 'flexible_group',
      'label' => $label,
      'uid' => $this->organiser->id(),
      'field_flexible_group_visibility' => 'public',
    ]);
    $group->save();
    if ($group->getMember($this->organiser) === FALSE) {
      $group->addMember($this->organiser, ['group_roles' => ['flexible_group-group_manager']]);
    }
    $group->addMember($this->member);
    return $group;
  }

  /**
   * The repository.
   */
  private function repository(): RulesRepository {
    return $this->container->get('group_agreements.repository');
  }

  /**
   * Publishes a group's first revision as the organiser.
   */
  private function publishFirst(GroupInterface $group, string $name): GroupRules {
    return $this->repository()->publish($group, $this->organiser, $name, 'Give everyone time to speak.', 'Agreed at the first meetup.');
  }

  /**
   * Publishes a later revision, which needs a change line.
   */
  private function publishLater(GroupInterface $group, string $name): GroupRules {
    return $this->repository()->publish($group, $this->organiser, $name, 'Newer words.', 'Agreed at the second meetup.', 'Added a line about sharing.');
  }

  /**
   * Puts the values on the state as a browser post would.
   *
   * The values and the raw input both carry them, because a post's values come
   * from its raw input.
   *
   * @param \Drupal\Core\Form\FormState $state
   *   The state.
   * @param array $values
   *   The posted values.
   */
  private function posted(FormState $state, array $values): void {
    $state->setValues($values);
    $state->setUserInput($values);
  }

  /**
   * The token a built form carries, or an empty string when it has none.
   *
   * @param array $form
   *   The built form.
   */
  private function carriedToken(array $form): string {
    if (isset($form['rules_token']) && array_key_exists('#value', $form['rules_token'])) {
      return (string) $form['rules_token']['#value'];
    }
    if (isset($form['rules_token']) && array_key_exists('#default_value', $form['rules_token'])) {
      return (string) $form['rules_token']['#default_value'];
    }
    return '';
  }

  /**
   * Builds the form for a revision and ticks the box, as the member would.
   *
   * @return array{0: \Drupal\group_agreements\Form\AcceptRulesForm, 1: array, 2: \Drupal\Core\Form\FormState}
   *   The form object, the built form and its state.
   */
  private function checkedForm(GroupInterface $group, GroupRules $rules): array {
    $this->setCurrentUser($this->member);
    $object = AcceptRulesForm::create($this->container);
    $state = new FormState();
    $form = $object->buildForm([], $state, $group, $rules);
    $this->assertSame((int) $rules->id(), (int) $form['rules_id']['#default_value'], 'The form carries the revision the member read');
    $this->posted($state, [
      'rules_id' => (int) $rules->id(),
      'rules_token' => $this->carriedToken($form),
      'agree' => 1,
    ]);
    return [$object, $form, $state];
  }

  /**
   * Shows the form for a revision through the form builder, as a GET does.
   *
   * @return array
   *   The built form.
   */
  private function shownForm(GroupRules $rules): array {
    $this->setCurrentUser($this->member);
    $state = new FormState();
    $state->addBuildInfo('args', [$this->group, $rules]);
    $form = $this->container->get('form_builder')->buildForm(AcceptRulesForm::class, $state);
    $this->assertSame((int) $rules->id(), (int) $form['rules_id']['#value'], 'The shown form carries the revision it shows');
    return $form;
  }

  /**
   * Posts the form through the form builder, as a separate request.
   *
   * The rules page builds the form on a post with the current revision, so the
   * revision the form is built with is passed in. A key left out of the values
   * takes the element's default, so callers name every key they mean to send.
   *
   * @param \Drupal\group_agreements\Entity\GroupRules $builtWith
   *   The revision the page builds the form with.
   * @param array $values
   *   The posted values.
   */
  private function submitThroughFormBuilder(GroupRules $builtWith, array $values): FormState {
    $this->setCurrentUser($this->member);
    $state = new FormState();
    $state->setValues($values);
    $this->container->get('form_builder')->submitForm(AcceptRulesForm::class, $state, $this->group, $builtWith);
    return $state;
  }

  /**
   * Every acceptance row in the table, for anyone, as sorted plain strings.
   *
   * @return string[]
   *   One "owner:group:revision" string per row.
   */
  private function acceptanceTable(): array {
    $storage = $this->container->get('entity_type.manager')->getStorage('group_agreements_acceptance');
    $storage->resetCache();
    $rows = [];
    foreach ($storage->loadMultiple() as $row) {
      $rows[] = (int) $row->getOwnerId() . ':' . (int) $row->getGroupId() . ':' . (int) $row->getRulesId();
    }
    sort($rows);
    return $rows;
  }

  /**
   * The table string a row for the member and a revision would have.
   */
  private function row(UserInterface $member, GroupInterface $group, GroupRules $rules): string {
    return (int) $member->id() . ':' . (int) $group->id() . ':' . (int) $rules->id();
  }

  /**
   * The messages of one type, as plain strings.
   *
   * @return string[]
   *   The messages.
   */
  private function messages(string $type): array {
    return array_map('strval', $this->container->get('messenger')->messagesByType($type));
  }

  /**
   * Checks that the form sends the member to the group's rules page.
   */
  private function assertRedirectsToRulesPage(FormState $state): void {
    $redirect = $state->getRedirect();
    $this->assertInstanceOf(Url::class, $redirect, 'The member is sent on');
    $this->assertSame('group_agreements.rules', $redirect->getRouteName(), 'The member is sent to the rules page');
    $this->assertSame((int) $this->group->id(), (int) $redirect->getRouteParameters()['group'], 'The rules page is the form\'s own group');
  }

  /**
   * Rules published after the checks and before the submit record nothing.
   */
  public function testNewerRulesPublishedBeforeSubmitRecordNothing(): void {
    $first = $this->publishFirst($this->group, 'Shared care first');
    [$object, $form, $state] = $this->checkedForm($this->group, $first);
    $object->validateForm($form, $state);
    $this->assertSame([], $state->getErrors(), 'The form for the current revision passes its checks');
    $state->setValidationComplete();
    $this->container->get('messenger')->deleteAll();

    // The organiser publishes between the checks and the submit.
    $second = $this->publishLater($this->group, 'Shared care second');
    $object->submitForm($form, $state);

    $this->assertNotContains($this->row($this->member, $this->group, $second), $this->acceptanceTable(), 'Nothing is recorded for rules the member never read');
    $this->assertNotContains($this->row($this->member, $this->group, $first), $this->acceptanceTable(), 'Nothing is recorded for rules that are no longer current');
    $this->assertSame([], $this->acceptanceTable(), 'The acceptance table holds no row for anyone');
    $this->assertSame(['The rules changed while you were reading. Please read the new rules.'], $this->messages('error'), 'The member is told the rules changed while reading');
    $this->assertSame([], $this->messages('status'), 'No acceptance is announced');
    $this->assertRedirectsToRulesPage($state);
  }

  /**
   * With nothing published in between, the revision read is the one recorded.
   */
  public function testOrdinarySubmitRecordsTheRevisionRead(): void {
    $first = $this->publishFirst($this->group, 'Shared care first');
    [$object, $form, $state] = $this->checkedForm($this->group, $first);
    $object->validateForm($form, $state);
    $this->assertSame([], $state->getErrors(), 'The form for the current revision passes its checks');
    $state->setValidationComplete();
    $this->container->get('messenger')->deleteAll();

    $object->submitForm($form, $state);

    $this->assertSame([$this->row($this->member, $this->group, $first)], $this->acceptanceTable(), 'Exactly the revision read is recorded, and nothing else');
    $this->assertSame([], $this->messages('error'), 'No refusal is shown');
    $this->assertSame(['You accepted <strong>Shared care first</strong>.'], $this->messages('status'), 'The member is told which rules they accepted');
    $this->assertRedirectsToRulesPage($state);
  }

  /**
   * A revision of another group, or none at all, is never accepted.
   */
  public function testRevisionOfAnotherGroupIsRefused(): void {
    $first = $this->publishFirst($this->group, 'Shared care first');
    $foreign = $this->publishFirst($this->otherGroup, 'Second care first');
    [$object, $form, $state] = $this->checkedForm($this->group, $first);
    $carried = $this->carriedToken($form);

    // The checks already refuse this value, so the submit is called directly to
    // test its own guards, the token and the group.
    $this->posted($state, ['rules_id' => (int) $foreign->id(), 'rules_token' => $carried, 'agree' => 1]);
    $state->setValidationComplete();
    $this->container->get('messenger')->deleteAll();
    $object->submitForm($form, $state);

    $this->assertSame([], $this->acceptanceTable(), 'A revision of another group is never accepted through this form');
    $this->assertSame(['Your acceptance could not be saved.'], $this->messages('error'), 'The member is told the acceptance could not be saved');
    $this->assertSame([], $this->messages('status'), 'No acceptance is announced');

    $this->container->get('messenger')->deleteAll();
    $this->posted($state, ['rules_id' => max((int) $first->id(), (int) $foreign->id()) + 1000, 'rules_token' => $carried, 'agree' => 1]);
    $object->submitForm($form, $state);

    $this->assertSame([], $this->acceptanceTable(), 'A revision that does not exist is never accepted');
    $this->assertSame(['Your acceptance could not be saved.'], $this->messages('error'), 'The member is told the acceptance could not be saved');
    $this->assertSame([], $this->messages('status'), 'No acceptance is announced');

    // This token is valid for the foreign id under this form's group, so only
    // the group check can refuse it. The member also belongs to the other group
    // and its revision is current there, so with the group check switched off
    // a row would be saved. Every assertion below carries the same message.
    $this->container->get('messenger')->deleteAll();
    $foreignToken = $this->container->get('csrf_token')->get('group_agreements_accept:' . (int) $this->group->id() . ':' . (int) $foreign->id());
    $this->posted($state, ['rules_id' => (int) $foreign->id(), 'rules_token' => $foreignToken, 'agree' => 1]);
    $object->submitForm($form, $state);

    $this->assertSame([], $this->acceptanceTable(), 'A foreign revision is refused by the group check even with a token for it');
    $this->assertSame(['Your acceptance could not be saved.'], $this->messages('error'), 'A foreign revision is refused by the group check even with a token for it');
    $this->assertSame([], $this->messages('status'), 'A foreign revision is refused by the group check even with a token for it');
  }

  /**
   * A revision the member was not shown is never accepted.
   */
  public function testPostedRevisionTheMemberWasNotShownIsRefused(): void {
    $first = $this->publishFirst($this->group, 'Shared care first');
    $token = $this->carriedToken($this->shownForm($first));
    $second = $this->publishLater($this->group, 'Shared care second');
    $this->container->get('messenger')->deleteAll();

    $state = $this->submitThroughFormBuilder($second, [
      'rules_id' => (int) $second->id(),
      'rules_token' => $token,
      'agree' => 1,
    ]);
    $this->assertSame([], array_map('strval', $state->getErrors()), 'The posted revision is the current one, so the form\'s checks pass');
    $this->assertSame([], $this->acceptanceTable(), 'Nothing is recorded for a revision the member was not shown');
    $this->assertSame(['Your acceptance could not be saved.'], $this->messages('error'), 'The member is told the acceptance could not be saved');
    $this->assertSame([], $this->messages('status'), 'No acceptance is announced');

    // A post that leaves the token out gets nothing either, because the token is
    // read from what was posted and never from the form's own default.
    $this->container->get('messenger')->deleteAll();
    $bare = $this->submitThroughFormBuilder($second, [
      'rules_id' => (int) $second->id(),
      'agree' => 1,
    ]);
    $this->assertSame([], array_map('strval', $bare->getErrors()), 'The posted revision is the current one, so the form\'s checks pass');
    $this->assertSame([], $this->acceptanceTable(), 'Nothing is recorded when the post leaves the token out');
    $this->assertSame(['Your acceptance could not be saved.'], $this->messages('error'), 'The member is told the acceptance could not be saved');
    $this->assertSame([], $this->messages('status'), 'No acceptance is announced');
  }

  /**
   * An ordinary post through the form builder records the revision shown.
   */
  public function testOrdinarySubmitThroughTheFormBuilderRecordsTheRevisionShown(): void {
    $first = $this->publishFirst($this->group, 'Shared care first');
    $token = $this->carriedToken($this->shownForm($first));
    $this->container->get('messenger')->deleteAll();

    $state = $this->submitThroughFormBuilder($first, [
      'rules_id' => (int) $first->id(),
      'rules_token' => $token,
      'agree' => 1,
    ]);

    $this->assertSame([], array_map('strval', $state->getErrors()), 'The form for the revision shown passes its checks');
    $this->assertSame([$this->row($this->member, $this->group, $first)], $this->acceptanceTable(), 'The submit records exactly the revision shown, and nothing else');
    $this->assertSame([], $this->messages('error'), 'No refusal is shown');
    $this->assertSame(['You accepted <strong>Shared care first</strong>.'], $this->messages('status'), 'The member is told which rules they accepted');
  }

  /**
   * After the changed-rules refusal, the honest retry records the new rules.
   */
  public function testRetryAfterTheChangedRulesRefusalRecordsTheNewRules(): void {
    $first = $this->publishFirst($this->group, 'Shared care first');
    $token = $this->carriedToken($this->shownForm($first));
    $second = $this->publishLater($this->group, 'Shared care second');
    $this->container->get('messenger')->deleteAll();

    $refused = $this->submitThroughFormBuilder($second, [
      'rules_id' => (int) $first->id(),
      'rules_token' => $token,
      'agree' => 1,
    ]);
    $this->assertSame(['agree' => 'The rules changed while you were reading. Please read the new rules.'], array_map('strval', $refused->getErrors()), 'The post of the old rules is refused by the checks');
    $this->assertSame([], $this->acceptanceTable(), 'The refused post saves nothing');

    $shown = $refused->getCompleteForm();
    $this->assertSame((int) $second->id(), (int) $shown['rules_id']['#value'], 'The refused form shows the new rules');
    $this->container->get('messenger')->deleteAll();

    $retry = $this->submitThroughFormBuilder($second, [
      'rules_id' => (int) $shown['rules_id']['#value'],
      'rules_token' => $this->carriedToken($shown),
      'agree' => 1,
    ]);
    $this->assertSame([$this->row($this->member, $this->group, $second)], $this->acceptanceTable(), 'The honest retry records the new rules, and nothing else');
    $this->assertSame([], array_map('strval', $retry->getErrors()), 'The retry passes its checks');
    $this->assertSame([], $this->messages('error'), 'No refusal is shown');
    $this->assertSame(['You accepted <strong>Shared care second</strong>.'], $this->messages('status'), 'The member is told which rules they accepted');
  }

  /**
   * When the rules change twice, the refused form carries only the revision its page shows.
   */
  public function testRefusedFormCarriesOnlyTheRevisionItShows(): void {
    $first = $this->publishFirst($this->group, 'Shared care first');
    $token = $this->carriedToken($this->shownForm($first));
    $second = $this->publishLater($this->group, 'Shared care second');
    $third = $this->publishLater($this->group, 'Shared care third');

    // The page loaded the second rules, and the third were published before
    // the checks ran, so this response shows the second rules while the third
    // are current.
    $this->container->get('messenger')->deleteAll();
    $refused = $this->submitThroughFormBuilder($second, [
      'rules_id' => (int) $first->id(),
      'rules_token' => $token,
      'agree' => 1,
    ]);
    $this->assertSame(['agree' => 'The rules changed while you were reading. Please read the new rules.'], array_map('strval', $refused->getErrors()), 'The post of the old rules is refused by the checks');
    $this->assertSame([], $this->acceptanceTable(), 'The refused post saves nothing');

    $shown = $refused->getCompleteForm();
    $carried = $this->carriedToken($shown);
    $csrf = $this->container->get('csrf_token');
    $gid = (int) $this->group->id();
    $only = 'The refused form carries only the revision its page shows';
    $this->assertSame((int) $second->id(), (int) $shown['rules_id']['#value'], $only);
    $this->assertTrue($csrf->validate($carried, 'group_agreements_accept:' . $gid . ':' . (int) $second->id()), $only);
    $this->assertFalse($csrf->validate($carried, 'group_agreements_accept:' . $gid . ':' . (int) $third->id()), $only);

    // The member posts back exactly what the refused form carries, while newer
    // rules are current.
    $this->container->get('messenger')->deleteAll();
    $again = $this->submitThroughFormBuilder($third, [
      'rules_id' => (int) $shown['rules_id']['#value'],
      'rules_token' => $carried,
      'agree' => 1,
    ]);
    $this->assertSame([], $this->acceptanceTable(), 'Posting what the refused form carries records nothing for anyone');
    $this->assertSame(['agree' => 'The rules changed while you were reading. Please read the new rules.'], array_map('strval', $again->getErrors()), 'Posting what the refused form carries is refused because the rules changed');
    $this->assertSame([], $this->messages('status'), 'No acceptance is announced');
  }

}
