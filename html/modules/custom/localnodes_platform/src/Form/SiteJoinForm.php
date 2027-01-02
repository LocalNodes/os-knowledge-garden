<?php

declare(strict_types=1);

namespace Drupal\localnodes_platform\Form;

use Drupal\Core\Form\ConfigFormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\localnodes_platform\Account\SiteJoin;

/**
 * Where a site manager chooses how people join the site.
 */
final class SiteJoinForm extends ConfigFormBase {

  /**
   * {@inheritdoc}
   */
  public function getFormId(): string {
    return 'localnodes_platform_site_join';
  }

  /**
   * {@inheritdoc}
   */
  protected function getEditableConfigNames(): array {
    return ['localnodes_platform.settings'];
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state): array {
    $form['join_method'] = [
      '#type' => 'radios',
      '#title' => $this->t('How people join'),
      '#options' => SiteJoin::labels(),
      '#default_value' => \Drupal::service('localnodes_platform.site_join')->method(),
      '#required' => TRUE,
      '#description' => $this->t('This is about the whole site. Each group keeps its own setting. People who already have an account keep it.'),
      SiteJoin::DIRECT => ['#description' => $this->t('People can join without approval.')],
      SiteJoin::REQUEST => ['#description' => $this->t('People ask, and a site manager lets them in with Unblock on the People page. Anyone invited to a group here gets in without asking.')],
      SiteJoin::ADDED => ['#description' => $this->t('People can only join if they were invited by email to a group here, or a site manager adds them.')],
    ];
    return parent::buildForm($form, $form_state);
  }

  /**
   * {@inheritdoc}
   */
  public function submitForm(array &$form, FormStateInterface $form_state): void {
    $this->config('localnodes_platform.settings')->set('join_method', $form_state->getValue('join_method'))->save();
    parent::submitForm($form, $form_state);
  }

}
