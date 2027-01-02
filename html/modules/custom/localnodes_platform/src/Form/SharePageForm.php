<?php

declare(strict_types=1);

namespace Drupal\localnodes_platform\Form;

use Drupal\Core\Access\AccessResultInterface;
use Drupal\Core\Form\ConfirmFormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Session\AccountInterface;
use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\Core\Url;
use Drupal\localnodes_platform\SharedLibrary;
use Drupal\node\NodeInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Asks before a copy of a members' page becomes readable by anyone.
 */
final class SharePageForm extends ConfirmFormBase {

  /**
   * The page to share.
   */
  private NodeInterface $node;

  public function __construct(private readonly SharedLibrary $library) {}

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container): self {
    return new self($container->get('localnodes_platform.shared_library'));
  }

  /**
   * Who may open the form.
   */
  public function access(NodeInterface $node, AccountInterface $account): AccessResultInterface {
    return $this->library->access($node, $account);
  }

  /**
   * {@inheritdoc}
   */
  public function getFormId(): string {
    return 'localnodes_platform_share_page';
  }

  /**
   * {@inheritdoc}
   */
  public function getQuestion(): TranslatableMarkup {
    return $this->library->copyOf($this->node)
      ? $this->t('Update the shared copy of “@title”?', ['@title' => $this->node->label()])
      : $this->t('Share “@title” with other communities?', ['@title' => $this->node->label()]);
  }

  /**
   * {@inheritdoc}
   */
  public function getDescription(): TranslatableMarkup {
    return $this->t('<strong>Anyone on the internet will be able to read this.</strong>');
  }

  /**
   * {@inheritdoc}
   */
  public function getConfirmText(): TranslatableMarkup {
    return $this->library->copyOf($this->node) ? $this->t('Update the copy') : $this->t('Share a copy');
  }

  /**
   * {@inheritdoc}
   */
  public function getCancelUrl(): Url {
    return $this->node->toUrl();
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state, ?NodeInterface $node = NULL): array {
    $this->node = $node;
    $form = parent::buildForm($form, $form_state);
    $files = $node->hasField('field_files') ? count($node->get('field_files')) : 0;
    $form['what'] = [
      '#theme' => 'item_list',
      '#weight' => 5,
      '#items' => array_filter([
        $this->t('A copy goes into the Shared library. This page stays as it is, for the same people as now.'),
        $files ? $this->formatPlural($files, 'The attached file is copied too.', 'The @count attached files are copied too.') : NULL,
        $this->t('Comments are not copied, and people mentioned in the text are left out. The copy shows your name on this site.'),
        $this->t('Later changes to this page reach the copy only when you share it again.'),
        $this->t('You can delete the copy at any time. Other communities may have read or kept it by then.'),
        $this->t('If somebody else wrote this, ask them first.'),
      ]),
    ];
    $form['actions']['#weight'] = 10;
    return $form;
  }

  /**
   * {@inheritdoc}
   */
  public function submitForm(array &$form, FormStateInterface $form_state): void {
    $copy = $this->library->share($this->node, $this->currentUser());
    $this->messenger()->addStatus($this->t('Shared. Anyone can read this copy.'));
    $form_state->setRedirectUrl($copy->toUrl());
  }

}
