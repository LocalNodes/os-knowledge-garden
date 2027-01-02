<?php

declare(strict_types=1);

namespace Drupal\localnodes_web3;

use Drupal\Component\Render\MarkupInterface;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Link;
use Drupal\Core\Url;
use Drupal\siwe_login\Service\SiweHandoffStore;
use Drupal\user\UserInterface;

/**
 * The email form, for a member with no address.
 *
 * Nobody has to give an email to get in. A member adds one later, from a
 * line after their first sign-in or from their account settings
 * (AddEmailController opens siwe_login's form for them). Someone already
 * known here by an address is asked before they get in (see WalletAccounts),
 * and so is everyone on a site that turned on siwe_login's
 * require_email_verification. The member opens the link mailed to the
 * address, in the same browser:
 * - an address no account uses becomes the member's own, on the same account
 *   when they already had one;
 * - an address an account already uses, such as the one an organizer's site
 *   was set up with, gets a mail asking to add this sign-in to that account.
 *   siwe_login sends it only to an account that is switched on and has no
 *   other sign-in of this kind; it never merges two accounts. So someone
 *   already signed in gets a note at that inbox instead of a link.
 *
 * This class words that form for members, and mails a plain note to the
 * inbox of an account that is not switched on yet, which siwe_login passes
 * over without a word. The visitor sees the same message either way.
 *
 * Every send from that form is limited: LIMIT tries per WINDOW for the
 * waiting sign-in, for the visitor's IP address, and for the address typed
 * in, however it is capitalised, whichever mail it would get. Past any of
 * them, the form says to try later and nothing is sent. The three are
 * checked and taken in one step (FloodAllowance), so tries sent at once
 * cannot share the last one.
 */
final class SignInEmail {

  /**
   * Tries allowed per waiting sign-in, IP address and typed address.
   */
  public const LIMIT = 5;

  /**
   * The window, in seconds.
   */
  public const WINDOW = 3600;

  private const FLOOD_PENDING = 'localnodes_web3.signin_email_pending';
  private const FLOOD_IP = 'localnodes_web3.signin_email_ip';
  private const FLOOD_RECIPIENT = 'localnodes_web3.signin_email_recipient';

  /**
   * Words siwe_login's email form for members.
   */
  public static function alterForm(array &$form): void {
    $form['#title'] = t('Your email address');
    if (isset($form['email'])) {
      $form['email']['#title'] = t('Email address');
      $form['email']['#description'] = t('Where should we send notices, and a sign-in link if signing in this way ever fails? We will email you a link to confirm it. Open it in this browser.');
      $form['email']['#attributes']['autocomplete'] = 'email';
    }
    if (isset($form['actions']['submit'])) {
      $form['actions']['submit']['#value'] = t('Send the link');
    }
    if (\Drupal::currentUser()->isAuthenticated()) {
      $form['#title'] = t('Add your email address');
      $form['#submit'] = [[self::class, 'submitSignedIn']];
    }
    else {
      $form['#submit'][] = [self::class, 'submitNotSwitchedOn'];
    }
    $form['#validate'] = $form['#validate'] ?? ['::validateForm'];
    $form['#validate'][] = [self::class, 'validateLimit'];
  }

  /**
   * Stops the form, and so every mail it sends, past the limit.
   *
   * A form error keeps siwe_login's submit handler, and ours, from running.
   */
  public static function validateLimit(array &$form, FormStateInterface $form_state): void {
    if ($form_state->getErrors()) {
      return;
    }
    $pending = \Drupal::service('siwe_login.handoff_store')->get('pending_siwe_data', SiweHandoffStore::STAGE_EMAIL);
    $address = is_array($pending) ? strtolower((string) ($pending['address'] ?? '')) : '';
    $email = trim((string) $form_state->getValue('email'));
    $limits = ['ip' => [self::FLOOD_IP, self::LIMIT, self::WINDOW]];
    if ($address !== '') {
      $limits['pending'] = [self::FLOOD_PENDING, self::LIMIT, self::WINDOW, $address];
    }
    if ($email !== '') {
      $limits['recipient'] = [self::FLOOD_RECIPIENT, self::LIMIT, self::WINDOW, FloodAllowance::recipient($email)];
    }
    $refused = \Drupal::service('localnodes_web3.flood_allowance')->reserve($limits);
    if ($refused === 'recipient') {
      $form_state->setErrorByName('email', t('Too many links were sent to that address. Please try again later.'));
    }
    elseif ($refused !== NULL) {
      $form_state->setErrorByName('email', t('Too many links were asked for here. Please try again later.'));
    }
  }

  /**
   * Mails the inbox of an account that is not switched on yet.
   *
   * Runs after siwe_login's own submit handler, and only while a sign-in is
   * waiting for its email in this browser.
   */
  public static function submitNotSwitchedOn(array &$form, FormStateInterface $form_state): void {
    $email = trim((string) $form_state->getValue('email'));
    if ($email === '' || \Drupal::currentUser()->isAuthenticated()) {
      return;
    }
    $pending = \Drupal::service('siwe_login.handoff_store')->get('pending_siwe_data', SiweHandoffStore::STAGE_EMAIL);
    if (!is_array($pending)) {
      return;
    }
    foreach (EmailLink::accountsWithMail($email) as $account) {
      if ($account instanceof UserInterface && !$account->isAnonymous() && !$account->isActive()) {
        \Drupal::service('plugin.manager.mail')->mail('localnodes_web3', 'not_switched_on', (string) $account->getEmail(), $account->getPreferredLangcode(), ['account' => $account]);
        \Drupal::logger('localnodes_web3')->notice('Sign-in not added to uid @uid: the account is not switched on yet; its inbox was told.', ['@uid' => $account->id()]);
        return;
      }
    }
  }

  /**
   * Sends the link to someone who is already signed in.
   *
   * An address of another account gets a note, as this member's wallet can't
   * be added to that account too. The page says the same either way.
   */
  public static function submitSignedIn(array &$form, FormStateInterface $form_state): void {
    $email = trim((string) $form_state->getValue('email'));
    $others = array_filter(EmailLink::accountsWithMail($email), static fn (UserInterface $account): bool => (int) $account->id() !== (int) \Drupal::currentUser()->id());
    if ($others) {
      $other = reset($others);
      \Drupal::service('plugin.manager.mail')->mail('localnodes_web3', 'address_taken', (string) $other->getEmail(), $other->getPreferredLangcode(), ['account' => $other]);
    }
    else {
      $form_state->getFormObject()->submitForm($form, $form_state);
    }
    \Drupal::messenger()->deleteByType('status');
    if (!\Drupal::messenger()->messagesByType('error')) {
      \Drupal::messenger()->addStatus(t('Check your inbox and open the link in this same browser to add your address.'));
    }
    $form_state->setRedirect('<front>');
  }

  /**
   * Offers, once, to add an address after a sign-in that asked for none.
   */
  public static function offerOnce(UserInterface $account): void {
    $data = \Drupal::service('user.data');
    if (self::address($account) !== NULL || $data->get('localnodes_web3', (int) $account->id(), 'email_offered')) {
      return;
    }
    $data->set('localnodes_web3', (int) $account->id(), 'email_offered', 1);
    \Drupal::messenger()->addStatus(self::offer());
  }

  /**
   * Takes that offer back, once the wallet shared an address.
   */
  public static function withdrawOffer(): void {
    $offer = (string) self::offer();
    foreach (\Drupal::messenger()->deleteByType('status') as $message) {
      if ((string) $message !== $offer) {
        \Drupal::messenger()->addStatus($message);
      }
    }
  }

  private static function offer(): MarkupInterface {
    return t('<a href=":url">Add your email address</a> to get notices, and a way back in if this sign-in ever fails.', [':url' => Url::fromRoute('localnodes_web3.add_email')->toString()]);
  }

  /**
   * Shows the way to add an address in place of the made-up one.
   */
  public static function alterAccountForm(array &$form, UserInterface $account): void {
    if ((int) $account->id() !== (int) \Drupal::currentUser()->id() || !isset($form['account']['mail']) || !self::mayAdd($account)) {
      return;
    }
    $form['account']['mail']['#access'] = FALSE;
    $shared = self::address($account);
    $form['account']['add_email'] = [
      '#type' => 'item',
      '#title' => t('Email address'),
      '#markup' => $shared === NULL
        ? Link::createFromRoute(t('Add your email address'), 'localnodes_web3.add_email')->toString()
        : t('@email, shared from your wallet. <a href=":url">Use another address</a>', ['@email' => $shared, ':url' => Url::fromRoute('localnodes_web3.add_email')->toString()]),
      '#weight' => $form['account']['mail']['#weight'] ?? -10,
    ];
  }

  /**
   * Where the site's mail to this account goes, or NULL.
   */
  public static function address(UserInterface $account): ?string {
    return EmailLink::canReceive($account) ? (string) $account->getEmail() : \Drupal::service('localnodes_web3.shared_email')->of($account);
  }

  /**
   * Whether this is a wallet's account with no address of its own.
   */
  public static function mayAdd(UserInterface $account): bool {
    return !EmailLink::canReceive($account) && $account->hasField('field_ethereum_address') && trim((string) $account->get('field_ethereum_address')->value) !== '';
  }

  /**
   * Gives the member the event invitations sent to their new address.
   *
   * What social_event_invite does for a new account, for an account whose
   * made-up address was just replaced with a real one.
   */
  public static function claimEventInvites(UserInterface $account): void {
    if (!\Drupal::moduleHandler()->moduleExists('social_event_invite') || !\Drupal::hasService('social_event.status_helper')) {
      return;
    }
    foreach (\Drupal::service('social_event.status_helper')->getAllUserEventEnrollments($account->getEmail()) as $enrollment) {
      $enrollment->set('field_email', '');
      $enrollment->set('field_account', $account->id());
      $enrollment->set('user_id', $account->id());
      $enrollment->save();
    }
  }

}
