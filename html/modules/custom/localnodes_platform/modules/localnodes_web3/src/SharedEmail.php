<?php

declare(strict_types=1);

namespace Drupal\localnodes_web3;

use Drupal\Component\Utility\EmailValidatorInterface;
use Drupal\Core\Entity\EntityTypeManagerInterface;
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
    private readonly LoggerInterface $logger,
  ) {}

  /**
   * Whether to ask this member's wallet for their email now. Says yes once.
   */
  public function ask(UserInterface $account): bool {
    $uid = (int) $account->id();
    if (!SignInEmail::mayAdd($account) || $this->of($account) !== NULL || $this->userData->get('localnodes_web3', $uid, self::ASKED)) {
      return FALSE;
    }
    $this->userData->set('localnodes_web3', $uid, self::ASKED, 1);
    return TRUE;
  }

  /**
   * Keeps an address for an account that has none.
   *
   * The caller makes sure it comes right after the wallet signed in. Says
   * nothing about an address it does not keep.
   */
  public function share(UserInterface $account, string $email): void {
    $email = trim($email);
    if (!SignInEmail::mayAdd($account) || $this->of($account) !== NULL
      || strlen($email) > 254 || !$this->validator->isValid($email) || ReservedRecipientFilter::isReserved($email)
      || EmailLink::accountsWithMail($email)) {
      return;
    }
    $this->userData->set('localnodes_web3', (int) $account->id(), self::SHARED, $email);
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
    $email = mb_strtolower(trim($email));
    $shared = array_filter((array) $this->userData->get('localnodes_web3', NULL, self::SHARED), static fn ($kept): bool => is_string($kept) && mb_strtolower($kept) === $email);
    $accounts = $shared ? $this->entityTypeManager->getStorage('user')->loadMultiple(array_keys($shared)) : [];
    $accounts = array_filter($accounts, fn ($account): bool => $account instanceof UserInterface && $account->isActive() && $this->of($account) !== NULL);
    usort($accounts, static fn (UserInterface $a, UserInterface $b): int => $b->getLastLoginTime() <=> $a->getLastLoginTime());
    return $accounts;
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
   * Forgets the shared address, once the account has an email of its own.
   */
  public function forget(UserInterface $account): void {
    $this->userData->delete('localnodes_web3', (int) $account->id(), self::SHARED);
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
