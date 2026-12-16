<?php

declare(strict_types=1);

namespace Drupal\localnodes_platform\Plugin\Action;

use Drupal\Core\Access\AccessResult;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Session\AccountInterface;
use Drupal\Core\Url;
use Drupal\localnodes_platform\Newsletter\NewsletterMailer;
use Drupal\social_user\Plugin\Action\SocialSendEmail;
use Drupal\views_bulk_operations\ViewsBulkOperationsBatch;
use Drupal\user\UserInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * The people list's "Send email", sent as the organizers' newsletter (22.2-27).
 *
 * Swapped in for Open Social's social_user_send_email by
 * localnodes_platform_action_info_alter(), as BlockMember is. The form, the
 * guard rail and the queue storage entity stay Open Social's; the queue items
 * go to our own localnodes_newsletter queue, whose worker sends each mail with
 * the footer and the one-click stop headers (newsletter D7, D12).
 */
class NewsletterSendEmail extends SocialSendEmail {

  /**
   * The newsletter mail service.
   */
  protected NewsletterMailer $newsletterMailer;

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container, array $configuration, $plugin_id, $plugin_definition) {
    $instance = parent::create($container, $configuration, $plugin_id, $plugin_definition);
    $instance->newsletterMailer = $container->get('localnodes_platform.newsletter_mailer');
    return $instance;
  }

  /**
   * {@inheritdoc}
   *
   * Names the check Open Social's VBO processor decorator runs on each member
   * before the queue is built, and seeds the skipped count it adds to, as
   * the group send does. The parent sets the batch size.
   *
   * The left-out line is one sentence for every cause, count first, with no
   * reason per member: an address that cannot receive mail covers no
   * address, a made-up sign-in address and a reserved demo address.
   */
  public function setContext(array &$context): void {
    $context['validate_email_subscriptions_callback'] = 'isSubscribedForNewsletter';
    if (!isset($context['results']['removed_selections']['count'])) {
      $context['results']['removed_selections'] = [
        'count' => 0,
        'message' => [
          'singular' => '1 member was left out: they turned newsletters off, their account is blocked, or their address cannot receive mail.',
          'plural' => '@count members were left out: they turned newsletters off, their account is blocked, or their address cannot receive mail.',
        ],
      ];
    }
    parent::setContext($context);
  }

  /**
   * {@inheritdoc}
   *
   * A batch page with no one left on it queues nothing and checks nothing.
   * VBO runs one page per batch call until every listed member was counted,
   * and the opt-out decorator's removals are never counted, so a send that
   * skips anyone runs on to pages with no rows. On such a page VBO returns
   * before it gives the action its batch context, and Open Social's guard
   * rail, finding no recipient count, blocks the send and deletes the queued
   * email, so the members already queued would get nothing. Found by
   * NewsletterSendTest.
   *
   * The recipient check always runs: a skip_guard_rail the action was handed
   * anyway is set back first (see buildConfigurationForm()).
   */
  public function executeMultiple(array $objects) {
    $this->configuration['skip_guard_rail'] = FALSE;
    if ($objects === []) {
      return [];
    }
    return parent::executeMultiple($objects);
  }

  /**
   * The people-list send's batch finished callback (P7).
   *
   * Set by localnodes_platform_batch_alter() on the processing batch only.
   * A prepopulate result (a select-all list) still goes to VBO's saveList,
   * as social_group's finish callback does. Otherwise VBO's own finished
   * callback for this action runs, then the organizer reads how many
   * members were left out.
   *
   * @return \Symfony\Component\HttpFoundation\RedirectResponse|null
   *   What VBO's finished callback returns, or NULL after saveList.
   */
  public static function batchFinished($success, array $results, array $operations) {
    if (!empty($results['view_id']) && !empty($results['display_id'])) {
      ViewsBulkOperationsBatch::saveList($success, $results, $operations);
      return NULL;
    }
    $response = static::finished($success, $results, $operations);
    $removed = $results['removed_selections'] ?? [];
    if (($removed['count'] ?? 0) > 0) {
      \Drupal::messenger()->addWarning(\Drupal::translation()->formatPlural(
        $removed['count'],
        $removed['message']['singular'] ?? '',
        $removed['message']['plural'] ?? '',
      ));
    }
    return $response;
  }

  /**
   * Whether a member on the list gets the newsletter (newsletter D8, D9).
   *
   * Called by social_email_broadcast's VBO processor decorator, by name.
   */
  public function isSubscribedForNewsletter(mixed $entity): bool {
    return $entity instanceof UserInterface && $this->newsletterMailer->mayReceive($entity);
  }

  /**
   * {@inheritdoc}
   *
   * Every item goes to the newsletter queue, whatever name the parent passes,
   * and asks for the footer.
   */
  public function createQueueItem($name, array $data) {
    $this->queue->get(NewsletterMailer::QUEUE)->createItem($data + ['bulk_mail_footer' => TRUE]);
  }

  /**
   * {@inheritdoc}
   *
   * Open Social's form, with one line under its recipient warning: the
   * newsletter goes to everyone and can be forwarded, so nothing from a
   * private group belongs in it; and a link to the help page, which opens in
   * a new tab so the written message stays (newsletter D2, D11).
   *
   * The message hint says each mail already starts with "Hi" and the
   * member's name, in place of Open Social's hint inviting the name token
   * for a greeting, which gave the mail two greetings.
   *
   * Without Open Social's "Skip recipient validation" toggle: it turns off
   * the check that the send reaches as many members as the organizer saw,
   * and an organizer cannot tell what it does to a newsletter. A value
   * posted for it anyway is ignored: Form API keeps no value for a field the
   * form does not have, and submitConfigurationForm() and executeMultiple()
   * set it back.
   */
  public function buildConfigurationForm(array $form, FormStateInterface $form_state) {
    $form = parent::buildConfigurationForm($form, $form_state);
    unset($form['skip_guard_rail']);
    // The mail wrapper already greets the member by name, so the form does
    // not invite a greeting of the organizer's own (Open Social's hint
    // offers the name token "for a personalized salutation").
    $form['message']['#description'] = $this->t('Each email already starts with "Hi" and the member\'s name, so you do not need to add a greeting.');
    $form['localnodes_newsletter_note'] = [
      '#type' => 'container',
      '#weight' => -99,
      'line' => [
        '#markup' => $this->t('Everyone on the list gets this, and it can be forwarded. Do not paste anything from a private group.'),
        '#prefix' => '<p>',
        '#suffix' => '</p>',
      ],
      'guide' => [
        '#type' => 'link',
        '#title' => $this->t('How to send a newsletter (opens in a new tab)'),
        '#url' => Url::fromRoute('localnodes_platform.newsletter_guide'),
        '#attributes' => ['target' => '_blank', 'rel' => 'noopener'],
        '#prefix' => '<p>',
        '#suffix' => '</p>',
      ],
    ];
    return $form;
  }

  /**
   * {@inheritdoc}
   *
   * The recipient check is never skipped (see buildConfigurationForm()).
   */
  public function submitConfigurationForm(array &$form, FormStateInterface $form_state): void {
    parent::submitConfigurationForm($form, $form_state);
    $this->configuration['skip_guard_rail'] = FALSE;
  }

  /**
   * {@inheritdoc}
   *
   * Only someone who may see the people list may send to it.
   */
  public function access($object, ?AccountInterface $account = NULL, $return_as_object = FALSE) {
    $result = AccessResult::allowedIfHasPermission($account ?? \Drupal::currentUser(), 'view users');
    return $return_as_object ? $result : $result->isAllowed();
  }

}
