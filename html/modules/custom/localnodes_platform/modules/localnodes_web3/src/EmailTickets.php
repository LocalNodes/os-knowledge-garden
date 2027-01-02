<?php

declare(strict_types=1);

namespace Drupal\localnodes_web3;

use Drupal\Component\Utility\Crypt;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\KeyValueStore\KeyValueExpirableFactoryInterface;
use Drupal\Core\Lock\LockBackendInterface;
use Drupal\user\UserInterface;

/**
 * Ties the wallet's email to the sign-in that asked for it.
 *
 * Only a signature gets a ticket, on the site and in the phone app. So the
 * address can't land on another account that signed in meanwhile, and whoever
 * holds a stolen session or app token can't set one: it is a way back in.
 */
final class EmailTickets {

  private const STORE = 'localnodes_web3.email_ticket';

  private const TTL = 600;

  public function __construct(
    private readonly KeyValueExpirableFactoryInterface $store,
    private readonly LockBackendInterface $lock,
    private readonly EntityTypeManagerInterface $entityTypeManager,
  ) {}

  public function give(UserInterface $account): string {
    $ticket = Crypt::randomBytesBase64(32);
    $this->store->get(self::STORE)->setWithExpire(hash('sha256', $ticket), ['uid' => (int) $account->id(), 'wallet' => $this->wallet($account)], self::TTL);
    return $ticket;
  }

  /**
   * Takes a ticket back. It works once, while the wallet is the account's.
   */
  public function take(string $ticket): ?UserInterface {
    $key = hash('sha256', $ticket);
    if (!$this->lock->acquire(self::STORE . ':' . $key)) {
      return NULL;
    }
    try {
      $kept = $this->store->get(self::STORE)->get($key);
      $this->store->get(self::STORE)->delete($key);
    }
    finally {
      $this->lock->release(self::STORE . ':' . $key);
    }
    $account = is_array($kept) ? $this->entityTypeManager->getStorage('user')->loadUnchanged($kept['uid']) : NULL;
    return $account instanceof UserInterface && $account->isActive() && hash_equals($kept['wallet'], $this->wallet($account)) ? $account : NULL;
  }

  private function wallet(UserInterface $account): string {
    return strtolower((string) $account->get('field_ethereum_address')->value);
  }

}
