<?php

declare(strict_types=1);

namespace Drupal\localnodes_app_sign_in;

use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\simple_oauth\Entity\Oauth2TokenInterface;

/**
 * What identifies the phone app's sign-ins.
 */
final class PhoneApp {

  public const CLIENT_ID = 'localnodes_app';

  public const SCOPE = 'localnodes_app';

  public const REDIRECT = 'localnodes://sign-in';

  /**
   * Closes the sheet. It says nothing about what happened there.
   */
  public const BACK = 'localnodes://back';

  /**
   * Whether a token belongs to the app.
   *
   * Any client may ask for any scope, so either sign is enough.
   */
  public static function owns(Oauth2TokenInterface $token): bool {
    return $token->get('client')->entity?->getClientId() === self::CLIENT_ID
      || in_array(self::SCOPE, array_column($token->get('scopes')->getValue(), 'scope_id'), TRUE);
  }

  /**
   * What the person agrees to, in words that stay true as the app grows.
   *
   * The same as the scope's own description in config/install.
   */
  public static function asks(): TranslatableMarkup {
    return new TranslatableMarkup('The LocalNodes app will show your groups and events, and act for you there. Votes and payments always need your wallet too.');
  }

}
