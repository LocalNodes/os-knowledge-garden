<?php

declare(strict_types=1);

namespace Drupal\group_agreements\Form;

use Drupal\Component\Utility\Html;
use Drupal\Core\Access\CsrfTokenGenerator;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Url;
use Drupal\group\Entity\GroupInterface;
use Drupal\group_agreements\Entity\GroupRules;
use Drupal\group_agreements\RulesRepository;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * The member's own tick that accepts the rules they read.
 *
 * The form carries the revision the member read and accepts exactly that one,
 * only while it is still the group's current revision. The form also carries a
 * token made for the member's session, the group and the revision shown, and
 * the submit takes a revision only with its token, so a revision the member was
 * not shown is never accepted. The form has no account field: the acceptance is
 * made for the signed-in member who submits it and for nobody else.
 */
final class AcceptRulesForm extends FormBase {

  /**
   * Builds the form.
   *
   * The properties are not read-only: the form's serialisation puts the
   * services back by id when the form is cached.
   */
  public function __construct(
    protected RulesRepository $repository,
    protected EntityTypeManagerInterface $entityTypeManager,
    protected CsrfTokenGenerator $csrfToken,
  ) {}

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container): static {
    return new static(
      $container->get('group_agreements.repository'),
      $container->get('entity_type.manager'),
      $container->get('csrf_token'),
    );
  }

  /**
   * {@inheritdoc}
   */
  public function getFormId(): string {
    return 'group_agreements_accept';
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state, ?GroupInterface $group = NULL, ?GroupRules $rules = NULL): array {
    if ($group === NULL || $rules === NULL) {
      return [];
    }
    $form_state->set('group_id', (int) $group->id());
    // The revision this page shows. A refused form carries this one, never
    // newer rules the page does not show.
    $form_state->set('shown_rules_id', (int) $rules->id());

    // The revision the member read. The submit accepts exactly this one, and
    // only if it is still the current one.
    $form['rules_id'] = [
      '#type' => 'hidden',
      '#default_value' => (int) $rules->id(),
    ];
    // The token is made for this member's session, this group and this
    // revision. The submit takes the revision only with its token, so a
    // revision the member was not shown is never accepted.
    $form['rules_token'] = [
      '#type' => 'hidden',
      '#default_value' => $this->tokenFor((int) $group->id(), (int) $rules->id()),
    ];
    $form['agree'] = [
      '#type' => 'checkbox',
      '#title' => $this->t('I agree to the group rules'),
      '#required' => TRUE,
      '#required_error' => $this->t('Agree to the group rules to save your acceptance.'),
      // The refusal is shown by validateForm() as one top message and one
      // plain line under the box, so Inline Form Errors neither lists the box
      // in its summary nor prints its own bubble.
      '#error_no_message' => TRUE,
      '#attributes' => ['aria-describedby' => 'group-agreements-accept-hint'],
      '#weight' => 0,
    ];
    $form['hint'] = [
      '#type' => 'html_tag',
      '#tag' => 'p',
      '#value' => $this->t("You're agreeing to @name.", ['@name' => $rules->getName()]),
      '#attributes' => [
        'id' => 'group-agreements-accept-hint',
        'class' => ['help-block'],
      ],
      '#weight' => 2,
    ];
    $form['actions'] = [
      '#type' => 'actions',
      '#weight' => 10,
    ];
    $form['actions']['submit'] = [
      '#type' => 'submit',
      '#value' => $this->t('Accept rules'),
      '#button_type' => 'primary',
    ];
    return $form;
  }

  /**
   * {@inheritdoc}
   */
  public function validateForm(array &$form, FormStateInterface $form_state): void {
    $group = $this->group($form_state);
    $current = $group === NULL ? NULL : $this->repository->current($group);
    if ($current === NULL) {
      $form_state->setErrorByName('agree', $this->t('This group has no written rules yet.'));
    }
    elseif ((int) $form_state->getValue('rules_id') !== (int) $current->id()) {
      $form_state->setErrorByName('agree', $this->t('The rules changed while you were reading. Please read the new rules.'));
      // The refused form carries the revision its page shows, with that
      // revision's own token, never newer rules the page does not show.
      $form['rules_id']['#value'] = (int) $form_state->get('shown_rules_id');
      $form['rules_token']['#value'] = $this->tokenFor((int) $group->id(), (int) $form_state->get('shown_rules_id'));
    }

    // Every refusal on the box takes the same two-line shape: one top message
    // whose label links to the box, and one plain line directly under it.
    $error = $form_state->getErrors()['agree'] ?? NULL;
    if ($error !== NULL) {
      $words = (string) $error;
      $this->messenger()->addError($this->t('<a href=":box">@label</a>: @words', [
        ':box' => '#' . $form['agree']['#id'],
        '@label' => (string) $form['agree']['#title'],
        '@words' => $words,
      ]));
      // The line is added after the form was processed, so it carries the
      // parents the form error handler reads from every child.
      $form['agree_error'] = [
        '#type' => 'html_tag',
        '#parents' => ['agree_error'],
        '#array_parents' => ['agree_error'],
        '#tag' => 'p',
        '#value' => Html::escape($words),
        '#attributes' => [
          'id' => 'group-agreements-accept-error',
          'class' => ['help-block', 'text-danger'],
        ],
        '#weight' => 1,
      ];
      $form['agree']['#attributes']['aria-describedby'] = 'group-agreements-accept-error group-agreements-accept-hint';
      $form['agree']['#attributes']['aria-invalid'] = 'true';
    }
  }

  /**
   * {@inheritdoc}
   */
  public function submitForm(array &$form, FormStateInterface $form_state): void {
    $group = $this->group($form_state);
    if ($group === NULL || empty($form_state->getValue('agree'))) {
      return;
    }
    // The acceptance is for the revision the member read, and only while it is
    // still the current one. A revision without a token made for this member's
    // session, a revision of another group, or one that does not exist, is never
    // taken from the hidden value.
    $read = $this->carriedRules($form_state);
    if ($read === NULL || (int) $read->getGroupId() !== (int) $group->id()) {
      $this->messenger()->addError($this->t('Your acceptance could not be saved.'));
      return;
    }
    try {
      // The current user only, never an account from the request.
      $this->repository->accept($read, $this->currentUser());
    }
    catch (\InvalidArgumentException) {
      // The current revision is read only to choose the words: it is never what
      // is accepted.
      $current = $this->repository->current($group);
      if ($current !== NULL && (int) $current->id() !== (int) $read->id()) {
        $this->messenger()->addError($this->t('The rules changed while you were reading. Please read the new rules.'));
        $form_state->setRedirectUrl(Url::fromRoute('group_agreements.rules', ['group' => $group->id()]));
        return;
      }
      $this->messenger()->addError($this->t('Your acceptance could not be saved.'));
      return;
    }
    $this->messenger()->addStatus($this->t('You accepted <strong>@name</strong>.', ['@name' => $read->getName()]));
    $form_state->setRedirectUrl(Url::fromRoute('group_agreements.rules', ['group' => $group->id()]));
  }

  /**
   * The revision the form carries in its hidden value, if there is one.
   *
   * It is returned only when the posted token was made for this session, the
   * form's group and that revision.
   */
  private function carriedRules(FormStateInterface $form_state): ?GroupRules {
    // The token is read from what the browser posted. A missing hidden input
    // falls back to the element's default, which is a valid token for the
    // current revision, so the processed value cannot be trusted here.
    $posted = $form_state->getUserInput()['rules_token'] ?? NULL;
    $id = (int) $form_state->getValue('rules_id');
    $group_id = (int) $form_state->get('group_id');
    if (!$this->csrfToken->validate($posted, $this->tokenValue($group_id, $id))) {
      return NULL;
    }
    $rules = $this->entityTypeManager->getStorage('group_agreements_rules')->load($id);
    return $rules instanceof GroupRules ? $rules : NULL;
  }

  /**
   * The value a token is made for: one group and one revision.
   */
  private function tokenValue(int $group_id, int $rules_id): string {
    return 'group_agreements_accept:' . $group_id . ':' . $rules_id;
  }

  /**
   * A token for this member's session, a group and a revision.
   */
  private function tokenFor(int $group_id, int $rules_id): string {
    return $this->csrfToken->get($this->tokenValue($group_id, $rules_id));
  }

  /**
   * The group the form was built for.
   */
  private function group(FormStateInterface $form_state): ?GroupInterface {
    $group = $this->entityTypeManager->getStorage('group')->load((int) $form_state->get('group_id'));
    return $group instanceof GroupInterface ? $group : NULL;
  }

}
