<?php

declare(strict_types=1);

namespace Drupal\localnodes_app_wallet_sign_in;

use Drupal\Component\Utility\Crypt;
use Drupal\Core\KeyValueStore\KeyValueExpirableFactoryInterface;
use Drupal\Core\Lock\LockBackendInterface;

/**
 * Lets the app pass on the wallet's email right after the wallet signed in.
 *
 * Only a signature gets one, never a token: the address is a way back in, so
 * whoever holds a stolen token must not be able to set it.
 */
final class EmailTickets {

  private const STORE = 'localnodes_app_wallet_sign_in.email';

  private const TTL = 600;

  public function __construct(
    private readonly KeyValueExpirableFactoryInterface $store,
    private readonly LockBackendInterface $lock,
  ) {}

  public function give(int $uid): string {
    $ticket = Crypt::randomBytesBase64(32);
    $this->store->get(self::STORE)->setWithExpire(hash('sha256', $ticket), $uid, self::TTL);
    return $ticket;
  }

  /**
   * Takes a ticket back. It works once.
   */
  public function take(string $ticket): ?int {
    $key = hash('sha256', $ticket);
    if (!$this->lock->acquire(self::STORE . ':' . $key)) {
      return NULL;
    }
    try {
      $uid = $this->store->get(self::STORE)->get($key);
      $this->store->get(self::STORE)->delete($key);
    }
    finally {
      $this->lock->release(self::STORE . ':' . $key);
    }
    return is_int($uid) ? $uid : NULL;
  }

}
