<?php

declare(strict_types=1);

namespace Drupal\localnodes_hub;

use Drupal\localnodes_import\Fetch\FetchResult;
use Drupal\localnodes_import\Fetch\SafeFetcher;

/**
 * Fetches JSON from other sites, like any visitor.
 */
class HubClient {

  public function __construct(private readonly SafeFetcher $fetcher) {}

  /**
   * The data at an address.
   *
   * @return array|false|null
   *   The data; FALSE when the site says there is none (not found); NULL when
   *   there was no usable answer.
   */
  public function get(string $url): array|false|null {
    $result = $this->fetcher->get($url, 'json');
    if (!$result->ok) {
      return $result->reason === FetchResult::NOT_FOUND ? FALSE : NULL;
    }
    // An answer from another host is not this community's.
    if (strcasecmp((string) parse_url((string) $result->finalUrl, PHP_URL_HOST), (string) parse_url($url, PHP_URL_HOST)) !== 0) {
      return NULL;
    }
    $data = json_decode((string) $result->body, TRUE, 32);
    return is_array($data) ? $data : NULL;
  }

}
