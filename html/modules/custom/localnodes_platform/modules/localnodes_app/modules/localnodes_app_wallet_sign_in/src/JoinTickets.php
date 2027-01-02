<?php

declare(strict_types=1);

namespace Drupal\localnodes_app_wallet_sign_in;

use Drupal\Component\Datetime\TimeInterface;
use Drupal\Component\Utility\Crypt;
use Drupal\Core\KeyValueStore\KeyValueExpirableFactoryInterface;
use Drupal\Core\Lock\LockBackendInterface;
use Drupal\siwe_login\Siwe\SiweMessageParser;
use Drupal\siwe_login\Siwe\VerifiedSiweLogin;

/**
 * Keeps a new person's checked signature while the app asks if they join.
 *
 * Without the question, picking the wrong email in the wallet would quietly
 * start a second account.
 */
final class JoinTickets {

  private const STORE = 'localnodes_app_wallet_sign_in.join';

  private const TTL = 600;

  public function __construct(
    private readonly KeyValueExpirableFactoryInterface $store,
    private readonly LockBackendInterface $lock,
    private readonly TimeInterface $time,
    private readonly SiweMessageParser $parser,
  ) {}

  public function give(VerifiedSiweLogin $login, string $challenge): string {
    $ticket = Crypt::randomBytesBase64(32);
    $this->store->get(self::STORE)->setWithExpire(hash('sha256', $ticket), [
      'message' => $login->rawMessage,
      'ensName' => $login->ensName,
      'challenge' => $challenge,
      'expires' => $this->time->getCurrentTime() + self::TTL,
    ], self::TTL);
    return $ticket;
  }

  /**
   * Takes a ticket back. It works once.
   *
   * @return array{0: \Drupal\siwe_login\Siwe\VerifiedSiweLogin, 1: string}|null
   *   The checked sign-in and its challenge, or NULL.
   */
  public function take(string $ticket): ?array {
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
    if (!is_array($kept) || $this->time->getCurrentTime() >= $kept['expires']) {
      return NULL;
    }
    $message = $this->parser->parse($kept['message']);
    return [new VerifiedSiweLogin($message->address, $message, $kept['message'], $kept['ensName']), $kept['challenge']];
  }

}
