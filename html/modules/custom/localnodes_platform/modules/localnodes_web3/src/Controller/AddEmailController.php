<?php

declare(strict_types=1);

namespace Drupal\localnodes_web3\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\localnodes_web3\SignInEmail;
use Drupal\siwe_login\Service\SiweHandoffStore;
use Drupal\siwe_login\Service\SiweNonceStore;
use Drupal\user\UserInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\HttpFoundation\RedirectResponse;

/**
 * Opens siwe_login's email form for a signed-in member with no address.
 *
 * The form works on a wallet waiting in this browser session. Here that is
 * the member's own, from their account; nothing in the request names it.
 */
final class AddEmailController extends ControllerBase {

  public function __construct(
    private readonly SiweNonceStore $nonces,
    private readonly SiweHandoffStore $waiting,
  ) {}

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container): self {
    return new self($container->get('siwe_login.nonce_store'), $container->get('siwe_login.handoff_store'));
  }

  public function __invoke(): RedirectResponse {
    $account = $this->entityTypeManager()->getStorage('user')->loadUnchanged($this->currentUser()->id());
    if (!$account instanceof UserInterface || !SignInEmail::mayAdd($account)) {
      return $this->redirect('entity.user.edit_form', ['user' => $this->currentUser()->id()]);
    }
    $address = (string) $account->get('field_ethereum_address')->value;
    if ($this->nonces->currentBinding() === NULL) {
      // A nonce is what ties siwe_login's records to a browser session.
      $this->nonces->issue($address);
    }
    $this->waiting->set('pending_siwe_data', ['address' => $address, 'ensName' => NULL], SiweHandoffStore::STAGE_EMAIL);
    return $this->redirect('siwe_login.email_verification_form');
  }

}
