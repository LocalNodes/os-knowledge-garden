<?php

declare(strict_types=1);

namespace Drupal\localnodes_app_sign_in;

use Drupal\simple_oauth\Entity\Oauth2TokenInterface;

/**
 * What identifies the phone app's sign-ins.
 */
final class PhoneApp {

  public const CLIENT_ID = 'localnodes_app';

  public const SCOPE = 'localnodes_app';

  public const REDIRECT = 'localnodes://sign-in';

  /**
   * Whether a token belongs to the app.
   *
   * Any client may ask for any scope, so either sign is enough.
   */
  public static function owns(Oauth2TokenInterface $token): bool {
    return $token->get('client')->entity?->getClientId() === self::CLIENT_ID
      || in_array(self::SCOPE, array_column($token->get('scopes')->getValue(), 'scope_id'), TRUE);
  }

}
