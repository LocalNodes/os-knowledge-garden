<?php

declare(strict_types=1);

namespace Drupal\localnodes_web3;

use Drupal\Component\Utility\EmailValidatorInterface;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Lock\LockBackendInterface;
use Drupal\localnodes_platform\Mail\ReservedRecipientFilter;
use Drupal\siwe_login\Exception\AddressLockUnavailableException;
use Drupal\siwe_login\Exception\EmailInUseException;
use Drupal\siwe_login\Exception\EmailLockUnavailableException;
use Drupal\siwe_login\Service\EthereumUserManager;
use Drupal\symfony_mailer\Address;
use Drupal\symfony_mailer\EmailInterface;
use Drupal\user\UserDataInterface;
use Drupal\user\UserInterface;
use Psr\Log\LoggerInterface;

/**
 * The email a member shared from their wallet, when they signed in with it.
 *
 * WaaP checked the address and the member said yes to sharing it, so nobody
 * types it or confirms it again. But it reaches the site through the member's
 * own device with no proof, so a changed script could name anyone's address.
 * That is why it is kept beside the account and not as the account's email,
 * which other code takes for proven: it matches no account and claims no
 * invitation. It does two things:
 * - the site's mail to the account goes there;
 * - a sign-in link can be sent there (EmailLink). Opening one shows that the
 *   inbox is the member's, and the address becomes the account's email.
 *
 * Two accounts may name the same address; whoever opens a link keeps it. An
 * address that is already an account's email belongs to that account alone.
 */
final class SharedEmail {

  private const SHARED = 'shared_email';

  private const ASKED = 'shared_email_asked';

  public function __construct(
    private readonly UserDataInterface $userData,
    private readonly EntityTypeManagerInterface $entityTypeManager,
    private readonly EmailValidatorInterface $validator,
    private readonly EthereumUserManager $wallets,
    private readonly EmailTickets $tickets,
    private readonly LockBackendInterface $lock,
    private readonly LoggerInterface $logger,
  ) {}

  /**
   * A ticket for the wallet's email, if it is still to be asked for.
   *
   * To be called only when that wallet just signed the member in.
   */
  public function ask(UserInterface $account): ?string {
    if (!SignInEmail::mayAdd($account) || $this->of($account) !== NULL || $this->userData->get('localnodes_web3', (int) $account->id(), self::ASKED)) {
      return NULL;
    }
    return $this->tickets->give($account);
  }

  /**
   * Takes the wallet's answer: an address, or '' for a no or none.
   *
   * The wallet is not asked again after either.
   *
   * @return \Drupal\user\UserInterface|null
   *   Whose answer it was, or NULL for a ticket that no longer counts.
   */
  public function answer(string $ticket, string $email): ?UserInterface {
    $account = $this->tickets->take($ticket);
    if ($account) {
      $this->userData->set('localnodes_web3', (int) $account->id(), self::ASKED, 1);
      $this->share($account, $email);
    }
    return $account;
  }

  /**
   * Keeps an address for an account that has none.
   *
   * Says nothing about an address it does not keep.
   */
  private function share(UserInterface $account, string $email): void {
    $email = trim($email);
    $lock = 'localnodes_web3.shared_email:' . $account->id();
    if (strlen($email) > 254 || !$this->validator->isValid($email) || ReservedRecipientFilter::isReserved($email) || !$this->lock->acquire($lock)) {
      return;
    }
    try {
      if (SignInEmail::mayAdd($account) && $this->of($account) === NULL && !EmailLink::accountsWithMail($email)) {
        $this->userData->set('localnodes_web3', (int) $account->id(), self::SHARED, $email);
      }
    }
    finally {
      $this->lock->release($lock);
    }
  }

  /**
   * The address shared for this account, while it has none of its own.
   *
   * Not once the address became another account's email.
   */
  public function of(UserInterface $account): ?string {
    $email = EmailLink::canReceive($account) ? NULL : $this->userData->get('localnodes_web3', (int) $account->id(), self::SHARED);
    return is_string($email) && !EmailLink::accountsWithMail($email) ? $email : NULL;
  }

  /**
   * The switched-on accounts this address was shared for.
   *
   * @return \Drupal\user\UserInterface[]
   *   The accounts that signed in last come first.
   */
  public function accountsFor(string $email): array {
    $uids = $this->uidsFor($email);
    $accounts = $uids ? $this->entityTypeManager->getStorage('user')->loadMultiple($uids) : [];
    $accounts = array_filter($accounts, fn ($account): bool => $account instanceof UserInterface && $account->isActive() && $this->of($account) !== NULL);
    usort($accounts, static fn (UserInterface $a, UserInterface $b): int => $b->getLastLoginTime() <=> $a->getLastLoginTime());
    return $accounts;
  }

  private function uidsFor(string $email): array {
    $email = mb_strtolower(trim($email));
    return array_keys(array_filter((array) $this->userData->get('localnodes_web3', NULL, self::SHARED), static fn ($kept): bool => is_string($kept) && mb_strtolower($kept) === $email));
  }

  /**
   * Makes the shared address the account's email: its inbox was just opened.
   */
  public function prove(UserInterface $account): void {
    $email = $this->of($account);
    if ($email === NULL) {
      return;
    }
    try {
      // siwe_login's own way to save a confirmed address, with its locks.
      $this->wallets->findOrCreateUserWithEmail((string) $account->get('field_ethereum_address')->value, ['email' => $email, 'ensName' => NULL]);
    }
    catch (AddressLockUnavailableException | EmailLockUnavailableException | EmailInUseException $e) {
      // It stays as it was; the next link tries again.
      $this->logger->notice('The shared email of uid @uid was not confirmed: @reason', ['@uid' => $account->id(), '@reason' => $e->getMessage()]);
    }
  }

  /**
   * Forgets what was shared, once this account has an email of its own.
   *
   * Every account lets go of that address for good, so it does not come back
   * to them when this account changes its email later.
   */
  public function forget(UserInterface $account): void {
    $this->userData->delete('localnodes_web3', array_merge([(int) $account->id()], $this->uidsFor((string) $account->getEmail())), self::SHARED);
  }

  /**
   * Sends mail for a made-up address to the one its member shared.
   */
  public function redirect(EmailInterface $email): void {
    $changed = FALSE;
    $to = [];
    foreach ($email->getTo() as $address) {
      $accounts = str_ends_with(strtolower((string) $address->getEmail()), '@ethereum.local') ? EmailLink::accountsWithMail((string) $address->getEmail()) : [];
      $account = $accounts ? reset($accounts) : NULL;
      $shared = $account && $account->isActive() ? $this->of($account) : NULL;
      $changed = $changed || $shared !== NULL;
      $to[] = $shared === NULL ? $address : new Address($shared, $address->getDisplayName(), $address->getLangcode(), $address->getAccount());
    }
    if ($changed) {
      $email->setAddress('to', $to, TRUE);
    }
  }

}
