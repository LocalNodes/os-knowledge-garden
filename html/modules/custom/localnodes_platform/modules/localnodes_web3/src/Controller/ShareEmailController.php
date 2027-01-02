<?php

declare(strict_types=1);

namespace Drupal\localnodes_web3\Controller;

use Drupal\Component\Serialization\Json;
use Drupal\Core\Controller\ControllerBase;
use Drupal\localnodes_web3\SignInEmail;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Takes the wallet's email on the website, with the sign-in's ticket.
 *
 * Always answers the same, so it tells nothing about an address.
 */
final class ShareEmailController extends ControllerBase {

  public function __invoke(Request $request): Response {
    $body = Json::decode($request->getContent());
    $ticket = is_array($body) ? ($body['ticket'] ?? NULL) : NULL;
    $email = is_array($body) ? ($body['email'] ?? NULL) : NULL;
    if (is_string($ticket) && is_string($email)) {
      $shared = \Drupal::service('localnodes_web3.shared_email');
      $account = $shared->answer($ticket, $email);
      if ($account && (int) $account->id() === (int) $this->currentUser()->id() && $shared->of($account) !== NULL) {
        SignInEmail::withdrawOffer();
      }
    }
    return new Response('', 204, ['Cache-Control' => 'private, no-store']);
  }

}
