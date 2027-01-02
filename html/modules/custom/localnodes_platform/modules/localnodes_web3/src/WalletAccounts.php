<?php

declare(strict_types=1);

namespace Drupal\localnodes_web3;

use Drupal\siwe_login\Service\SiweAuthService;
use Drupal\user\UserInterface;

/**
 * Who is asked for an email address before they get in.
 *
 * Signing with a wallet is enough to get in. An address is asked for only
 * where the person is already known here by one, and would otherwise start a
 * second, empty account (giving the address adds the sign-in to the account
 * that has it, see SignInEmail):
 *
 * - They came by a page that says so (see KnownHere): "I already have an
 *   account here", which the organizer's welcome mail and the guide lead to,
 *   or the page an emailed invitation opens, as the invitation belongs to
 *   that address.
 * - The first wallet sign-in on a new site whose organizer has never signed
 *   in, whichever page it starts from.
 */
final class WalletAccounts extends SiweAuthService {

  /**
   * {@inheritdoc}
   */
  public function isEmailVerificationRequired(): bool {
    return parent::isEmailVerificationRequired() || \Drupal::service('localnodes_web3.known_here')->expected(\Drupal::request()) || $this->organizerIsExpected();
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
