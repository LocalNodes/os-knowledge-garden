<?php

declare(strict_types=1);

namespace Drupal\group_agreements\Form;

use Drupal\Core\Security\TrustedCallbackInterface;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\group\Entity\GroupInterface;

/**
 * After the stock join form, lands a new member on the group's rules.
 *
 * Joining stays stock and completes first. Open Social adds its own submit
 * handler to the join button, and that handler sends the member to the group's
 * page. Module order puts this module's form alter before Open Social's, so a
 * plain form alter would lose. The #after_build step runs after every alter
 * and adds a last submit handler, which changes the redirect only when the
 * group has published rules. A group with no rules keeps the stock landing.
 *
 * This is a convenience on the stock join form alone: a member who joins any
 * other way is asked by the group rules prompt instead.
 */
final class JoinRedirect implements TrustedCallbackInterface {

  /**
   * The submit handler Open Social puts on the join and leave buttons.
   */
  private const STOCK_HANDLER = '_social_group_action_form_submit';

  /**
   * Form #after_build: puts the redirect handler last on the join button.
   *
   * The triggering element is a copy taken while the buttons were built, and
   * the form reads its submit handlers from that copy once the whole form is
   * built, so the copy is changed as well as the button.
   */
  public static function afterBuild(array $form, FormStateInterface $form_state): array {
    $handler = [static::class, 'submit'];
    if (isset($form['actions']['submit']['#submit']) && !in_array($handler, $form['actions']['submit']['#submit'], TRUE)) {
      $form['actions']['submit']['#submit'][] = $handler;
    }
    $triggering = &$form_state->getTriggeringElement();
    $submit = is_array($triggering) ? ($triggering['#submit'] ?? []) : [];
    if (in_array(self::STOCK_HANDLER, $submit, TRUE) && !in_array($handler, $submit, TRUE)) {
      $triggering['#submit'][] = $handler;
    }
    return $form;
  }

  /**
   * Button #submit, last: sends the new member to the group rules.
   *
   * Only the group's own id goes into the address; nothing is read from the
   * request.
   */
  public static function submit(array &$form, FormStateInterface $form_state): void {
    $group = \Drupal::service('social_group.current_group_provider')->getCurrentGroup();
    if (!$group instanceof GroupInterface) {
      return;
    }
    if (\Drupal::service('group_agreements.repository')->current($group) === NULL) {
      return;
    }
    $form_state->setRedirect('group_agreements.rules', ['group' => $group->id()]);
    // Open Social prints the information type as its blue message box.
    \Drupal::messenger()->addMessage(new TranslatableMarkup("You've joined @group. Please read and accept the group rules.", [
      '@group' => $group->label(),
    ]), 'info');
  }

  /**
   * {@inheritdoc}
   */
  public static function trustedCallbacks(): array {
    return ['afterBuild'];
  }

}
