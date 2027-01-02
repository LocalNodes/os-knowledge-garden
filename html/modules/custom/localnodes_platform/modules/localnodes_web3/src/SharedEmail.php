<?php

declare(strict_types=1);

namespace Drupal\localnodes_web3;

use Drupal\Component\Utility\EmailValidatorInterface;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\KeyValueStore\KeyValueFactoryInterface;
use Drupal\Core\KeyValueStore\KeyValueStoreInterface;
use Drupal\Core\Lock\LockBackendInterface;
use Drupal\localnodes_platform\Mail\ReservedRecipientFilter;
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
 * - the site's notifications to the account go there (NOTIFICATIONS), but no
 *   mail that gets anyone into the account, such as core's password mail;
 * - a sign-in link can be sent there (EmailLink). Opening one shows that the
 *   inbox is the member's, and the address becomes the account's email.
 *
 * Two accounts may name the same address; whoever opens a link keeps it. An
 * address that is already an account's email belongs to that account alone.
 * It goes when the account gets another wallet, or an email of its own.
 */
final class SharedEmail {

  private const ASKED = 'shared_email_asked';

  private const LOCK = 'localnodes_web3.shared_email';

  /**
   * The modules whose mail is forwarded.
   */
  private const NOTIFICATIONS = ['activity_send_email', 'group_treasury', 'localnodes_consensus', 'safe_governance_group'];

  private bool $locked = FALSE;

  public function __construct(
    private readonly KeyValueFactoryInterface $store,
    private readonly UserDataInterface $userData,
    private readonly EntityTypeManagerInterface $entityTypeManager,
    private readonly EmailValidatorInterface $validator,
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
   * Only the first answer counts, and the wallet is not asked again.
   *
   * @return \Drupal\user\UserInterface|null
   *   Whose answer it was, or NULL for a ticket that no longer counts.
   */
  public function answer(string $ticket, string $email): ?UserInterface {
    $account = $this->tickets->take($ticket);
    if ($account) {
      $this->alone(function () use ($account, $email): void {
        if (!$this->userData->get('localnodes_web3', (int) $account->id(), self::ASKED)) {
          $this->userData->set('localnodes_web3', (int) $account->id(), self::ASKED, 1);
          $this->share($account, $email);
        }
      });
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
    if (strlen($email) > 254 || !$this->validator->isValid($email) || ReservedRecipientFilter::isReserved($email)) {
      return;
    }
    if (!SignInEmail::mayAdd($account) || $this->of($account) !== NULL || EmailLink::accountsWithMail($email)) {
      return;
    }
    $uid = (int) $account->id();
    $this->accounts()->set((string) $uid, ['email' => $email, 'wallet' => $this->wallet($account)]);
    $this->emails()->set($this->key($email), array_values(array_unique([...$this->emails()->get($this->key($email), []), $uid])));
  }

  /**
   * The address shared for this account, while it has none of its own.
   *
   * Only as long as the account has the wallet it came from, and not once the
   * address became another account's email.
   */
  public function of(UserInterface $account): ?string {
    $kept = EmailLink::canReceive($account) ? NULL : $this->accounts()->get((string) $account->id());
    return is_array($kept) && $kept['wallet'] !== '' && $kept['wallet'] === $this->wallet($account) && !EmailLink::accountsWithMail($kept['email']) ? $kept['email'] : NULL;
  }

  /**
   * The switched-on accounts this address was shared for.
   *
   * @return \Drupal\user\UserInterface[]
   *   The accounts that signed in last come first.
   */
  public function accountsFor(string $email): array {
    $uids = $this->emails()->get($this->key($email), []);
    $accounts = $uids ? $this->entityTypeManager->getStorage('user')->loadMultiple($uids) : [];
    $accounts = array_filter($accounts, fn ($account): bool => $account instanceof UserInterface && $account->isActive() && $this->key((string) $this->of($account)) === $this->key($email));
    usort($accounts, static fn (UserInterface $a, UserInterface $b): int => $b->getLastLoginTime() <=> $a->getLastLoginTime());
    return $accounts;
  }

  /**
   * Makes the shared address the account's email: its inbox was just opened.
   *
   * Changes this account and no other, and only while it still has the wallet
   * and the address that the link was for. Otherwise, or when it is busy, the
   * account stays as it was.
   *
   * @return \Drupal\user\UserInterface
   *   The account as it is now.
   */
  public function prove(UserInterface $account): UserInterface {
    $email = $this->of($account);
    if ($email === NULL) {
      return $account;
    }
    $storage = $this->entityTypeManager->getStorage('user');
    // siwe_login takes the same two locks to link a wallet and to save an
    // email, in this order.
    $wallet = 'siwe_login_link:' . hash('sha256', $this->wallet($account));
    $this->alone(fn () => $this->holding($wallet, fn () => $this->holding('siwe_login_email:' . $this->key($email), function () use ($storage, $account, $email): void {
      $now = $storage->loadUnchanged($account->id());
      if ($now instanceof UserInterface && $now->isActive() && $this->wallet($now) === $this->wallet($account) && $this->of($now) === $email) {
        $now->setEmail($email)->save();
      }
    })));
    $now = $storage->loadUnchanged($account->id());
    return $now instanceof UserInterface ? $now : $account;
  }

  /**
   * Forgets what this account shared.
   */
  public function forget(UserInterface $account): void {
    $this->accounts()->delete((string) $account->id());
  }

  /**
   * Has every account let go of an address that is now an account's email.
   *
   * For good, so it does not come back to them when that account moves on.
   */
  public function claimed(string $email): void {
    $this->alone(function () use ($email): void {
      foreach ($this->emails()->get($this->key($email), []) as $uid) {
        if ($this->key($this->accounts()->get((string) $uid)['email'] ?? '') === $this->key($email)) {
          $this->accounts()->delete((string) $uid);
        }
      }
      $this->emails()->delete($this->key($email));
    });
  }

  /**
   * Sends notifications for a made-up address to the one its member shared.
   */
  public function redirect(EmailInterface $email): void {
    if (!in_array($email->getType(), self::NOTIFICATIONS, TRUE)) {
      return;
    }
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

  /**
   * Runs one change to the shared emails at a time.
   *
   * They are rare, so one lock for all of them will do. Saving an account
   * inside one (prove()) comes back here through claimed().
   */
  private function alone(callable $change): void {
    if ($this->locked) {
      $change();
      return;
    }
    $this->holding(self::LOCK, function () use ($change): void {
      $this->locked = TRUE;
      try {
        $change();
      }
      finally {
        $this->locked = FALSE;
      }
    });
  }

  /**
   * Runs a change under a lock, or not at all while someone else keeps it.
   */
  private function holding(string $name, callable $change): void {
    if (!$this->lock->acquire($name) && ($this->lock->wait($name, 5) || !$this->lock->acquire($name))) {
      $this->logger->notice('The shared emails were busy, and a change was left out.');
      return;
    }
    try {
      $change();
    }
    finally {
      $this->lock->release($name);
    }
  }

  /**
   * By account id: the address, and the wallet it came from.
   */
  private function accounts(): KeyValueStoreInterface {
    return $this->store->get('localnodes_web3.shared_email');
  }

  /**
   * By address: the ids of the accounts that shared it, some of them past.
   */
  private function emails(): KeyValueStoreInterface {
    return $this->store->get('localnodes_web3.shared_email_by_address');
  }

  private function key(string $email): string {
    return hash('sha256', mb_strtolower(trim($email)));
  }

  private function wallet(UserInterface $account): string {
    return $account->hasField('field_ethereum_address') ? strtolower(trim((string) $account->get('field_ethereum_address')->value)) : '';
  }

}
