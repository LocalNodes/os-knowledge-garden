<?php

declare(strict_types=1);

namespace Drupal\localnodes_app_sign_in\Controller;

use Drupal\Component\Serialization\Json;
use Drupal\Core\DependencyInjection\ContainerInjectionInterface;
use Drupal\Core\Site\Settings;
use Drupal\localnodes_app_sign_in\PhoneApp;
use Drupal\localnodes_app_sign_in\RefreshToken;
use League\OAuth2\Server\Repositories\AccessTokenRepositoryInterface;
use League\OAuth2\Server\Repositories\RefreshTokenRepositoryInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Ends one phone's sign-in: its refresh token and the access token with it.
 */
final class SignOut implements ContainerInjectionInterface {

  public function __construct(
    private readonly AccessTokenRepositoryInterface $accessTokens,
    private readonly RefreshTokenRepositoryInterface $refreshTokens,
  ) {}

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container): self {
    return new self($container->get('simple_oauth.repositories.access_token'), $container->get('simple_oauth.repositories.refresh_token'));
  }

  public function __invoke(Request $request): Response {
    $body = Json::decode($request->getContent());
    $token = is_array($body) ? ($body['refreshToken'] ?? NULL) : NULL;
    if (!is_string($token) || $token === '') {
      return new JsonResponse(['error' => 'bad-request'], 400);
    }
    $sign_in = (new RefreshToken(Settings::getHashSalt()))->read($token);
    // A token that is not ours has nothing to end, and the caller isn't told.
    if ($sign_in && $sign_in['client_id'] === PhoneApp::CLIENT_ID) {
      $this->refreshTokens->revokeRefreshToken($sign_in['refresh_token_id']);
      $this->accessTokens->revokeAccessToken($sign_in['access_token_id']);
    }
    return new Response('', 204, ['Cache-Control' => 'private, no-store']);
  }

}
