<?php

declare(strict_types=1);

namespace Drupal\group_agreements\Form;

use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Url;
use Drupal\group\Entity\GroupInterface;
use Drupal\group_agreements\RulesRepository;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Where an organiser publishes a new named revision of the group's rules.
 */
final class PublishRulesForm extends FormBase {

  /**
   * Builds the form.
   *
   * The properties are not read-only: the form's serialisation puts the
   * services back by id when the form is cached.
   */
  public function __construct(
    protected RulesRepository $repository,
    protected EntityTypeManagerInterface $entityTypeManager,
  ) {}

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container): static {
    return new static(
      $container->get('group_agreements.repository'),
      $container->get('entity_type.manager'),
    );
  }

  /**
   * {@inheritdoc}
   */
  public function getFormId(): string {
    return 'group_agreements_publish';
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state, ?GroupInterface $group = NULL): array {
    if ($group === NULL) {
      return [];
    }
    $form_state->set('group_id', (int) $group->id());

    $form['heading'] = [
      '#type' => 'page_title',
      '#title' => $this->t('Publish Group Rules'),
    ];
    // The fields sit in one stock fieldset: the theme draws every fieldset as
    // a card with its title in a card heading, so nothing else wraps it.
    $fields = &$form['new_rules'];
    $fields = [
      '#type' => 'fieldset',
      '#title' => $this->t('New rules'),
    ];
    $fields['agreement_note'] = [
      '#type' => 'textfield',
      '#title' => $this->t('How the group agreed'),
      '#description' => $this->t('For example: Agreed at the December meetup.'),
      '#required' => TRUE,
      '#maxlength' => 255,
    ];
    $fields['name'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Rules name'),
      '#description' => $this->t('Give these rules a new name so earlier acceptances stay clear.'),
      '#required' => TRUE,
      '#maxlength' => 255,
    ];
    // The wrapper class is Open Social's long-text box, which has a taller
    // minimum height than its plain text box.
    $fields['body'] = [
      '#type' => 'textarea',
      '#title' => $this->t('Rules'),
      '#required' => TRUE,
      '#rows' => 10,
      '#wrapper_attributes' => ['class' => ['field--widget-string-textarea']],
    ];
    // The first rules have nothing to compare with: every later revision says
    // what changed, and members read that line above the new rules.
    if ($this->repository->current($group) !== NULL) {
      $fields['change_summary'] = [
        '#type' => 'textfield',
        '#title' => $this->t('What changed'),
        '#description' => $this->t('Members see this above the new rules.'),
        '#required' => TRUE,
        '#required_error' => $this->t('Say what changed, so members can see it.'),
        '#maxlength' => 255,
      ];
    }
    unset($fields);
    $form['intro'] = [
      '#type' => 'html_tag',
      '#tag' => 'p',
      '#value' => $this->t('Publishing asks members to accept these rules. Earlier acceptances stay with the earlier rules.'),
    ];
    $form['actions'] = ['#type' => 'actions'];
    $form['actions']['submit'] = [
      '#type' => 'submit',
      '#value' => $this->t('Publish rules'),
      '#button_type' => 'primary',
    ];
    $form['actions']['cancel'] = [
      '#type' => 'link',
      '#title' => $this->t('Cancel'),
      '#url' => Url::fromRoute('group_agreements.rules', ['group' => $group->id()]),
      '#attributes' => ['class' => ['btn', 'btn-default']],
    ];
    return $form;
  }

  /**
   * {@inheritdoc}
   */
  public function validateForm(array &$form, FormStateInterface $form_state): void {
    $group = $this->group($form_state);
    $name = trim((string) $form_state->getValue('name'));
    if ($group !== NULL && $name !== '' && $this->repository->nameIsTaken($group, $name)) {
      $form_state->setErrorByName('name', $this->t('This group already has rules with that name. Give these rules a new name.'));
    }
    // Rules were published while this form was open: it was built without the
    // field, and the new revision needs the line.
    if ($group !== NULL && !isset($form['new_rules']['change_summary']) && $this->repository->current($group) !== NULL) {
      $form_state->setErrorByName('change_summary', $this->t('Say what changed, so members can see it.'));
    }
  }

  /**
   * {@inheritdoc}
   */
  public function submitForm(array &$form, FormStateInterface $form_state): void {
    $group = $this->group($form_state);
    if ($group === NULL) {
      return;
    }
    try {
      $rules = $this->repository->publish(
        $group,
        $this->currentUser(),
        (string) $form_state->getValue('name'),
        (string) $form_state->getValue('body'),
        (string) $form_state->getValue('agreement_note'),
        $form_state->hasValue('change_summary') ? (string) $form_state->getValue('change_summary') : NULL,
      );
    }
    catch (\InvalidArgumentException $e) {
      $this->messenger()->addError($this->t('The rules could not be published. Check the fields and try again.'));
      $form_state->setRebuild();
      return;
    }
    $this->messenger()->addStatus($this->t('You published @name.', ['@name' => $rules->getName()]));
    $form_state->setRedirectUrl(Url::fromRoute('group_agreements.rules', ['group' => $group->id()]));
  }

  /**
   * The group the form was built for.
   */
  private function group(FormStateInterface $form_state): ?GroupInterface {
    $group = $this->entityTypeManager->getStorage('group')->load((int) $form_state->get('group_id'));
    return $group instanceof GroupInterface ? $group : NULL;
  }

}
