<?php

declare(strict_types=1);

namespace Drupal\localnodes_app_sign_in;

use League\OAuth2\Server\CryptTrait;

/**
 * Reads the refresh tokens this site issued.
 *
 * Simple OAuth stores no link between a refresh token and its access token.
 * The encrypted token itself names both.
 *
 * @see \Drupal\simple_oauth\Server\AuthorizationServerFactory::get()
 * @see \League\OAuth2\Server\ResponseTypes\BearerTokenResponse
 */
final class RefreshToken {

  use CryptTrait;

  public function __construct(string $salt) {
    $this->setEncryptionKey(substr($salt, 0, 32));
  }

  /**
   * @return array{client_id: string, refresh_token_id: string, access_token_id: string}|null
   *   The ids it names, or NULL when this site did not issue it.
   */
  public function read(string $token): ?array {
    try {
      $data = json_decode($this->decrypt($token), TRUE);
    }
    catch (\Exception) {
      return NULL;
    }
    // An authorization code is encrypted the same way but has no such ids.
    return isset($data['client_id'], $data['refresh_token_id'], $data['access_token_id']) ? $data : NULL;
  }

}
