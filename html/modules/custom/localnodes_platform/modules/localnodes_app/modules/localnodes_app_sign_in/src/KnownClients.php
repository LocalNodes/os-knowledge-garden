<?php

declare(strict_types=1);

namespace Drupal\localnodes_app_sign_in;

use Drupal\consumers\Entity\Consumer;
use Drupal\simple_oauth\KnownClientsRepositoryInterface;
use Symfony\Component\HttpFoundation\RequestStack;

/**
 * Skips the question for the app when signing in just answered it.
 */
final class KnownClients implements KnownClientsRepositoryInterface {

  public function __construct(
    private readonly KnownClientsRepositoryInterface $inner,
    private readonly WayBack $wayBack,
    private readonly RequestStack $requestStack,
  ) {}

  /**
   * {@inheritdoc}
   */
  public function isAuthorized(int $uid, Consumer $client, array $scopes): bool {
    if ($client->getClientId() !== PhoneApp::CLIENT_ID) {
      return $this->inner->isAuthorized($uid, $client, $scopes);
    }
    $request = $this->requestStack->getCurrentRequest();
    return $request !== NULL && $scopes === [PhoneApp::SCOPE] && $this->wayBack->agreed($request);
  }

  /**
   * {@inheritdoc}
   */
  public function rememberClient(int $uid, string $client_id, array $scopes) {
    $this->inner->rememberClient($uid, $client_id, $scopes);
  }

}
