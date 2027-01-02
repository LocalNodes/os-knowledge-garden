<?php

declare(strict_types=1);

namespace Drupal\localnodes_platform\Form;

use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\localnodes_platform\Account\SiteJoin;
use Drupal\localnodes_platform\SharedLibrary;
use Drupal\localnodes_platform\SiteSharing;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Where a site manager chooses who can see the site and how people join.
 */
final class SiteSharingForm extends FormBase {

  public function __construct(
    private readonly SiteSharing $sharing,
    private readonly SharedLibrary $library,
  ) {}

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container): self {
    return new self($container->get('localnodes_platform.site_sharing'), $container->get('localnodes_platform.shared_library'));
  }

  /**
   * {@inheritdoc}
   */
  public function getFormId(): string {
    return 'localnodes_platform_site_sharing';
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state): array {
    $choices = $this->sharing->choices();
    $form['visibility'] = [
      '#type' => 'radios',
      '#title' => $this->t('Who can see it'),
      '#options' => ['public' => $this->t('Public'), 'community' => $this->t('Community')],
      '#default_value' => $choices['visibility'],
      '#required' => TRUE,
      '#description' => $this->t('This is the starting point for new pages and posts. Each one can still be set differently, and what is already here keeps its own setting.'),
      'public' => ['#description' => $this->t('Anyone can see it, also without signing in.')],
      'community' => ['#description' => $this->t('Only signed-in members can see it.')],
    ];
    $form['join'] = [
      '#type' => 'radios',
      '#title' => $this->t('How people join'),
      '#options' => SiteJoin::labels(),
      '#default_value' => $choices['join'],
      '#required' => TRUE,
      '#description' => $this->t('This is about the whole site. Each group keeps its own setting. People who already have an account keep it.'),
      SiteJoin::DIRECT => ['#description' => $this->t('People can join without approval.')],
      SiteJoin::REQUEST => ['#description' => $this->t('People ask, and a site manager lets them in with Unblock on the People page. Anyone invited to a group here gets in without asking.')],
      SiteJoin::ADDED => ['#description' => $this->t('People can only join if they were invited by email to a group here, or a site manager adds them.')],
    ];
    $form['listed'] = [
      '#type' => 'radios',
      '#title' => $this->t('Listed in the LocalNodes hub'),
      '#options' => [1 => $this->t('Yes'), 0 => $this->t('No')],
      '#default_value' => (int) $choices['listed'],
      '#required' => TRUE,
      '#description' => $this->t("The hub shows this community's name and description to anyone, so other communities can find it. Being listed does not open anything members keep to themselves. A Public community shares its public pages. A Community one gets a Shared library, a group anyone can read, and shares only the copies put there."),
    ];
    $form['actions'] = [
      '#type' => 'actions',
      'submit' => ['#type' => 'submit', '#value' => $this->t('Save'), '#button_type' => 'primary'],
    ];
    return $form;
  }

  /**
   * {@inheritdoc}
   */
  public function submitForm(array &$form, FormStateInterface $form_state): void {
    $this->sharing->save([
      'visibility' => (string) $form_state->getValue('visibility'),
      'join' => (string) $form_state->getValue('join'),
      'listed' => (string) $form_state->getValue('listed') === '1',
    ]);
    $this->library->ensure($this->currentUser());
    $this->messenger()->addStatus($this->t('Saved.'));
  }

}
