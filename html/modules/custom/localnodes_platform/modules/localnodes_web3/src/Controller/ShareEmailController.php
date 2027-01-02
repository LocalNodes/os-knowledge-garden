<?php

declare(strict_types=1);

namespace Drupal\localnodes_web3\Controller;

use Drupal\Component\Serialization\Json;
use Drupal\Core\Controller\ControllerBase;
use Drupal\localnodes_platform\SignInMethod;
use Drupal\user\UserInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Takes the email the wallet shared, right after it signed the member in.
 *
 * Always answers the same, so it tells nothing about an address.
 */
final class ShareEmailController extends ControllerBase {

  /**
   * How long after the sign-in, in seconds.
   */
  private const WINDOW = 600;

  public function __invoke(Request $request): Response {
    $body = Json::decode($request->getContent());
    $email = is_array($body) ? ($body['email'] ?? NULL) : NULL;
    $account = $this->entityTypeManager()->getStorage('user')->loadUnchanged($this->currentUser()->id());
    if (is_string($email) && $account instanceof UserInterface) {
      $session = $request->getSession();
      $address = $account->hasField('field_ethereum_address') ? (string) $account->get('field_ethereum_address')->value : '';
      if (SignInMethod::signedInBySignature($session, (int) $account->id(), $address)
        && \Drupal::time()->getRequestTime() - SignInMethod::get($session)['at'] <= self::WINDOW) {
        \Drupal::service('localnodes_web3.shared_email')->share($account, $email);
      }
    }
    return new Response('', 204, ['Cache-Control' => 'private, no-store']);
  }

}
