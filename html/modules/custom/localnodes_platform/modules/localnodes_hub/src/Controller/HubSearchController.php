<?php

declare(strict_types=1);

namespace Drupal\localnodes_hub\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\Core\Flood\FloodInterface;
use Drupal\localnodes_hub\HubSearch;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;

/**
 * Answers a search sent by a community's site, or by anyone.
 *
 * The words are never logged or kept.
 */
final class HubSearchController extends ControllerBase {

  public const MAX_LENGTH = 300;

  /**
   * Searches an hour from one address. All of a site's members share one.
   */
  public const LIMIT = 600;

  public function __construct(
    private readonly HubSearch $search,
    private readonly FloodInterface $flood,
  ) {}

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container): self {
    return new self($container->get('localnodes_hub.search'), $container->get('flood'));
  }

  /**
   * The pages for {"q": "words"}.
   */
  public function search(Request $request): JsonResponse {
    $body = strlen($request->getContent()) <= 4096 ? json_decode($request->getContent(), TRUE) : NULL;
    $words = is_array($body) && is_string($body['q'] ?? NULL) ? trim($body['q']) : '';
    if (mb_strlen($words) < 2 || mb_strlen($words) > self::MAX_LENGTH) {
      return $this->answer(['error' => 'bad_request'], 400);
    }
    if (!$this->flood->isAllowed('localnodes_hub.search', self::LIMIT, 3600)) {
      return $this->answer(['error' => 'too_many'], 429, ['Retry-After' => '3600']);
    }
    $this->flood->register('localnodes_hub.search', 3600);
    try {
      return $this->answer(['results' => $this->search->search($words)]);
    }
    catch (\Throwable $e) {
      // The message of a search error can repeat the words.
      $this->getLogger('localnodes_hub')->error('Search failed: @class', ['@class' => $e::class]);
      return $this->answer(['error' => 'unavailable'], 503);
    }
  }

  /**
   * An answer nobody stores.
   */
  private function answer(array $data, int $status = 200, array $headers = []): JsonResponse {
    return new JsonResponse($data, $status, $headers + ['Cache-Control' => 'no-store']);
  }

}
