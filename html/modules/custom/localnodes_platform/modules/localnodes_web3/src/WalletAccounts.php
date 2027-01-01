<?php

declare(strict_types=1);

namespace Drupal\localnodes_web3;

use Drupal\siwe_login\Service\SiweAuthService;
use Drupal\user\UserInterface;

/**
 * Who is asked for an email address before they get in: nobody but one.
 *
 * Signing with a wallet is enough to get in. The exception is the first
 * wallet sign-in on a new site whose organizer has never signed in. The
 * organizer's account was made from an email address, so that sign-in is
 * asked for one: giving the organizer's address adds the sign-in to that
 * account (see SignInEmail). Without it the organizer would start a second,
 * empty account.
 */
final class WalletAccounts extends SiweAuthService {

  /**
   * {@inheritdoc}
   */
  public function isEmailVerificationRequired(): bool {
    return parent::isEmailVerificationRequired() || $this->organizerIsExpected();
  }

  private function organizerIsExpected(): bool {
    $uid = (int) \Drupal::state()->get('localnodes.organizer_uid', 0);
    $storage = $this->entityTypeManager->getStorage('user');
    $organizer = $uid > 0 ? $storage->load($uid) : NULL;
    if (!$organizer instanceof UserInterface || (int) $organizer->getLastLoginTime() > 0 || !EmailLink::canReceive($organizer)) {
      return FALSE;
    }
    return !$storage->getQuery()->accessCheck(FALSE)->exists('field_ethereum_address')->range(0, 1)->execute();
  }

}
