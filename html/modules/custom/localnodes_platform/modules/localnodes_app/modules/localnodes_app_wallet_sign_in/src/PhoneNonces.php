<?php

declare(strict_types=1);

namespace Drupal\localnodes_app_wallet_sign_in;

use Drupal\Component\Datetime\TimeInterface;
use Drupal\Core\Config\ConfigFactoryInterface;
use Drupal\Core\KeyValueStore\KeyValueExpirableFactoryInterface;
use Drupal\Core\Lock\LockBackendInterface;
use Drupal\Core\TempStore\PrivateTempStoreFactory;
use Drupal\siwe_login\Exception\InvalidSiweMessageException;
use Drupal\siwe_login\Service\SiweNonceStore;
use Symfony\Component\HttpFoundation\RequestStack;

/**
 * The phone's sign-in nonces: used once, for one wallet and one phone.
 *
 * A phone has no browser session to bind a nonce to. It is bound to the PKCE
 * challenge instead, so the code it leads to is worth something only to the
 * phone that holds the verifier. These nonces live apart from siwe_login's:
 * neither kind of sign-in accepts the other's.
 */
final class PhoneNonces extends SiweNonceStore {

  public const PURPOSE = 'phone';

  public const TTL = 600;

  private const STORE = 'localnodes_app_wallet_sign_in';

  /**
   * The challenge of the nonce this request used up.
   */
  private ?string $challenge = NULL;

  public function __construct(
    private readonly KeyValueExpirableFactoryInterface $store,
    PrivateTempStoreFactory $temp_store_factory,
    LockBackendInterface $lock,
    TimeInterface $time,
    ConfigFactoryInterface $config_factory,
    RequestStack $request_stack,
  ) {
    parent::__construct($temp_store_factory, $lock, $time, $config_factory, $request_stack);
  }

  /**
   * @return array{nonce: string, issued: int, expires: int}
   *   A new nonce for this wallet and challenge.
   */
  public function issueTo(string $address, string $challenge): array {
    $message_ttl = (int) $this->configFactory->get('siwe_login.settings')->get('message_ttl');
    $ttl = $message_ttl > 0 ? min(self::TTL, $message_ttl) : self::TTL;
    $issued = $this->time->getCurrentTime();
    $record = ['nonce' => bin2hex(random_bytes(16)), 'issued' => $issued, 'expires' => $issued + $ttl];
    $this->store->get(self::STORE)->setWithExpire($record['nonce'], $record + ['address' => strtolower($address), 'challenge' => $challenge], $ttl);
    return $record;
  }

  /**
   * Whether the nonce can still be used.
   */
  public function waits(string $nonce): bool {
    $record = $this->store->get(self::STORE)->get($nonce);
    return is_array($record) && $this->time->getCurrentTime() < $record['expires'];
  }

  /**
   * The challenge of the nonce that consume() accepted in this request.
   */
  public function challenge(): string {
    return $this->challenge ?? throw new \LogicException('No nonce was used.');
  }

  /**
   * {@inheritdoc}
   */
  public function issue(string $address, string $purpose = self::PURPOSE_LOGIN, ?int $uid = NULL): array {
    throw new InvalidSiweMessageException('Could not issue a nonce');
  }

  /**
   * {@inheritdoc}
   */
  public function consume(string $nonce, string $address, string $purpose = self::PURPOSE_LOGIN, ?int $uid = NULL): void {
    $this->challenge = NULL;
    $lock = self::STORE . ':' . $nonce;
    if (!$this->acquireLock($lock)) {
      throw new InvalidSiweMessageException('Invalid or expired nonce');
    }
    try {
      $record = $this->store->get(self::STORE)->get($nonce);
      $this->store->get(self::STORE)->delete($nonce);
    }
    finally {
      $this->lock->release($lock);
    }
    if ($purpose !== self::PURPOSE || $uid !== NULL || !is_array($record)
      || $record['address'] !== strtolower($address)
      || $this->time->getCurrentTime() >= $record['expires']) {
      throw new InvalidSiweMessageException('Invalid or expired nonce');
    }
    $this->challenge = $record['challenge'];
  }

}
