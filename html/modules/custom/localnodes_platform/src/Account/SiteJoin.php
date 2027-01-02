<?php

declare(strict_types=1);

namespace Drupal\localnodes_platform\Account;

use Drupal\Core\Config\ConfigFactoryInterface;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Flood\FloodInterface;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Logger\LoggerChannelFactoryInterface;
use Drupal\Core\Messenger\MessengerInterface;
use Drupal\Core\Routing\RouteMatchInterface;
use Drupal\Core\Session\AccountInterface;
use Drupal\Core\Session\AnonymousUserSession;
use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\ginvite\GroupInvitationLoaderInterface;
use Drupal\symfony_mailer\EmailFactoryInterface;
use Drupal\user\UserInterface;
use Symfony\Component\HttpFoundation\RequestStack;

/**
 * How people join this site: Open Social's three join methods, site-wide.
 *
 * The setting is localnodes_platform.settings:join_method, with the values
 * and words Open Social uses for a group: direct (Open to join), request
 * (Request to join) and added (Invite only).
 *
 * It is enforced where an account is saved, not on one form, because there
 * are several ways to make one: the register form, a wallet sign-in, and the
 * same pages opened from the phone app. Wallet sign-in does not read core's
 * own registration setting.
 *
 * - Request: the account starts switched off, and the site managers get a
 *   mail. One of them unblocks it on the People page.
 * - Invite only: no account is made without an invitation waiting for that
 *   email address. An invitation to any group on the site counts.
 *
 * An invited person is let in by Request too. Accounts made by someone signed
 * in (Add user), or outside a page visit (drush, the install), are never
 * touched. Nobody gets in on a typed address alone: the register form mails
 * the sign-in link to it, and a wallet's address is confirmed first. A wallet
 * without one matches no invitation; the invitation page asks for it.
 */
final class SiteJoin {

  public const DIRECT = 'direct';
  public const REQUEST = 'request';
  public const ADDED = 'added';

  /**
   * Notice mails sent per window, whatever the number of requests.
   */
  private const NOTICES = 10;
  private const WINDOW = 3600;
  private const FLOOD = 'localnodes_platform.join_request_notice';

  /**
   * Constructs the service.
   *
   * @param \Drupal\symfony_mailer\EmailFactoryInterface|null $emailFactory
   *   The mailer; NULL only where symfony_mailer is off.
   * @param \Drupal\ginvite\GroupInvitationLoaderInterface|null $invitations
   *   The invitation loader; NULL on a site without group invitations.
   */
  public function __construct(
    private readonly ConfigFactoryInterface $configFactory,
    private readonly EntityTypeManagerInterface $entityTypeManager,
    private readonly RouteMatchInterface $routeMatch,
    private readonly FloodInterface $flood,
    private readonly MessengerInterface $messenger,
    private readonly RequestStack $requestStack,
    private readonly LoggerChannelFactoryInterface $loggerFactory,
    private readonly ?EmailFactoryInterface $emailFactory,
    private readonly ?GroupInvitationLoaderInterface $invitations,
  ) {}

  /**
   * The three methods, in Open Social's words.
   *
   * @return \Drupal\Core\StringTranslation\TranslatableMarkup[]
   *   The labels, keyed by stored value.
   */
  public static function labels(): array {
    return [
      self::DIRECT => new TranslatableMarkup('Open to join'),
      self::REQUEST => new TranslatableMarkup('Request to join'),
      self::ADDED => new TranslatableMarkup('Invite only'),
    ];
  }

  /**
   * How people join. A site with no value is open; a wrong one is closed.
   */
  public function method(): string {
    $value = $this->configFactory->get('localnodes_platform.settings')->get('join_method');
    if ($value === NULL || $value === '') {
      return self::DIRECT;
    }
    return is_string($value) && isset(self::labels()[$value]) ? $value : self::ADDED;
  }

  /**
   * Before an account is saved: refuses it, or switches it off to wait.
   *
   * @throws \Drupal\localnodes_platform\Account\JoinRefused
   *   When the site is Invite only and nobody invited this address.
   */
  public function presave(UserInterface $account, AccountInterface $actor): void {
    if (!$this->joining($account, $actor) || $this->method() === self::DIRECT || $this->invited((string) $account->getEmail())) {
      return;
    }
    if ($this->method() === self::ADDED) {
      throw new JoinRefused('This site is invite only, and nobody invited this address.');
    }
    $account->block();
    $account->localnodesAsksToJoin = TRUE;
  }

  /**
   * After an account is made: tells the site managers about a request.
   */
  public function inserted(UserInterface $account): void {
    if (empty($account->localnodesAsksToJoin)) {
      return;
    }
    $account->localnodesAsksToJoin = FALSE;
    // One count for the whole site, so that a script making accounts cannot
    // fill the managers' inboxes. The People page shows every request.
    if (!$this->flood->isAllowed(self::FLOOD, self::NOTICES, self::WINDOW, 'site')) {
      return;
    }
    $this->flood->register(self::FLOOD, self::WINDOW, 'site');
    $managers = $this->entityTypeManager->getStorage('user')->loadByProperties(['roles' => 'sitemanager', 'status' => 1]);
    foreach ($managers as $manager) {
      if ((string) $manager->getEmail() === '') {
        continue;
      }
      // The request is saved already: a mail that fails must not undo it.
      try {
        $this->emailFactory?->sendTypedEmail('localnodes_join', 'request', $manager, $account->getDisplayName());
      }
      catch (\Throwable $e) {
        $this->loggerFactory->get('localnodes_platform')->error('A site manager was not told about a request to join: @message', ['@message' => $e->getMessage()]);
      }
    }
  }

  /**
   * At a sign-in: whether the account is switched off, and so stays out.
   *
   * Wallet sign-in opens a session for the account it just made without
   * looking at its status. Core ignores such a session, but would honour it
   * the moment the account is switched on, so it is taken back here.
   */
  public function holdAtDoor(UserInterface $account, AccountInterface $current): bool {
    if ($account->isActive()) {
      return FALSE;
    }
    $request = $this->requestStack->getCurrentRequest();
    if ($request !== NULL && $request->hasSession()) {
      $request->getSession()->remove('uid');
      $request->getSession()->remove('check_logged_in');
    }
    if (method_exists($current, 'setAccount')) {
      $current->setAccount(new AnonymousUserSession());
    }
    $this->messenger->addStatus(new TranslatableMarkup("Your account isn't switched on yet. This community's organizers approve new members, and you can sign in once they have."));
    return TRUE;
  }

  /**
   * Says on the register form how people join, and checks it on submit.
   */
  public function alterRegisterForm(array &$form): void {
    $form['#cache']['tags'][] = 'config:localnodes_platform.settings';
    $line = match ($this->method()) {
      self::REQUEST => new TranslatableMarkup("This community's organizers approve new members. We'll email you when your account is ready."),
      self::ADDED => new TranslatableMarkup('This community is invite only. Use the email address your invitation was sent to.'),
      default => NULL,
    };
    if ($line !== NULL) {
      $form['account']['how_people_join'] = ['#type' => 'item', '#markup' => $line, '#weight' => -1000];
      $form['#after_build'][] = [self::class, 'afterBuild'];
    }
  }

  /**
   * Form #after_build: adds the check after Open Social's own validator.
   *
   * That validator can clear every error set before it.
   */
  public static function afterBuild(array $form, FormStateInterface $form_state): array {
    $form['#validate'][] = [self::class, 'validateInvitation'];
    return $form;
  }

  /**
   * Names the missing invitation on the form.
   */
  public static function validateInvitation(array &$form, FormStateInterface $form_state): void {
    $join = \Drupal::service('localnodes_platform.site_join');
    if (!$form_state->getErrors() && $join->method() === self::ADDED && !$join->invited((string) $form_state->getValue('mail'))) {
      $form_state->setErrorByName('mail', self::refusal());
    }
  }

  /**
   * What someone with no invitation reads.
   */
  public static function refusal(): TranslatableMarkup {
    return new TranslatableMarkup("This community is invite only, and we couldn't find an invitation for you. Open the link in your invitation email, or ask an organizer to invite you.");
  }

  /**
   * Whether an invitation to a group here waits for this address.
   */
  public function invited(string $mail): bool {
    return trim($mail) !== '' && $this->invitations !== NULL && $this->invitations->loadByProperties([
      'invitee_mail' => trim($mail),
      // GroupInvitation::INVITATION_PENDING; the module is optional here.
      'invitation_status' => 0,
    ]) !== [];
  }

  /**
   * Whether this is a visitor making their own account.
   */
  private function joining(UserInterface $account, AccountInterface $actor): bool {
    return $account->isNew() && $actor->isAnonymous() && $this->routeMatch->getRouteName() !== NULL;
  }

}
