<?php

declare(strict_types=1);

namespace Drupal\localnodes_platform;

use Drupal\Core\Config\ConfigFactoryInterface;
use Drupal\Core\Logger\LoggerChannelFactoryInterface;
use GuzzleHttp\ClientInterface;
use Symfony\Component\HttpFoundation\RequestStack;

/**
 * Searches what other communities share, by asking the LocalNodes hub.
 *
 * Only when a member asks for it. The hub is sent the words they typed and
 * nothing else: not who they are, and nothing from this site. Like any web
 * server, it can see which server asked.
 */
final class OtherCommunities {

  public function __construct(
    private readonly ConfigFactoryInterface $configFactory,
    private readonly ClientInterface $httpClient,
    private readonly RequestStack $requestStack,
    private readonly LoggerChannelFactoryInterface $loggerFactory,
  ) {}

  /**
   * Whether this site has a hub to ask.
   */
  public function isAvailable(): bool {
    return $this->hub() !== '';
  }

  /**
   * The pages other communities share that fit the words.
   *
   * @return array<int, array{community: string, title: string, url: string, passage: string, credit: string|null}>|null
   *   Best first; NULL when the hub gave no usable answer.
   */
  public function search(string $words): ?array {
    try {
      $response = $this->httpClient->request('POST', $this->hub() . '/api/hub/v1/search', [
        'json' => ['q' => mb_substr($words, 0, 300)],
        'timeout' => 8,
        'connect_timeout' => 4,
        'allow_redirects' => FALSE,
      ]);
      $data = $response->getStatusCode() === 200 ? json_decode((string) $response->getBody(), TRUE) : NULL;
    }
    catch (\Throwable $e) {
      // The message can hold the words.
      $this->loggerFactory->get('localnodes_platform')->warning('The hub could not be searched: @class', ['@class' => $e::class]);
      return NULL;
    }
    if (!is_array($data['results'] ?? NULL)) {
      return NULL;
    }
    $own = (string) $this->requestStack->getCurrentRequest()?->getHost();
    $found = [];
    foreach ($data['results'] as $result) {
      foreach (['community', 'title', 'url', 'passage'] as $key) {
        if (!is_string($result[$key] ?? NULL)) {
          continue 2;
        }
      }
      if (!preg_match('~^https?://~i', $result['url']) || strcasecmp((string) parse_url($result['url'], PHP_URL_HOST), $own) === 0) {
        continue;
      }
      $credit = $result['source']['credit'] ?? NULL;
      $found[] = array_intersect_key($result, array_flip(['community', 'title', 'url', 'passage']))
        + ['credit' => is_string($credit) && $credit !== '' ? $credit : NULL];
    }
    return $found;
  }

  /**
   * The hub's address, without a slash at the end.
   */
  private function hub(): string {
    return rtrim((string) $this->configFactory->get('localnodes_platform.settings')->get('hub_url'), '/');
  }

}
