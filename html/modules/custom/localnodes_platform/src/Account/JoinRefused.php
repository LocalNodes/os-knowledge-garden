<?php

declare(strict_types=1);

namespace Drupal\localnodes_platform\Account;

/**
 * A new account was not made: the site is Invite only, with no invitation.
 */
final class JoinRefused extends \RuntimeException {

  /**
   * Finds this refusal in an exception or in what caused it.
   *
   * Entity storage wraps what a presave hook throws in its own exception.
   */
  public static function in(?\Throwable $error): ?self {
    for (; $error !== NULL; $error = $error->getPrevious()) {
      if ($error instanceof self) {
        return $error;
      }
    }
    return NULL;
  }

}
