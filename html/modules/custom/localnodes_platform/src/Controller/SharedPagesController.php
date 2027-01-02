<?php

declare(strict_types=1);

namespace Drupal\localnodes_platform\Controller;

use Drupal\Core\Cache\CacheableJsonResponse;
use Drupal\Core\Cache\CacheableMetadata;
use Drupal\Core\Controller\ControllerBase;
use Drupal\localnodes_platform\SharedPages;
use Drupal\localnodes_platform\SiteSharing;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\HttpFoundation\Request;

/**
 * What this community shares, for the LocalNodes hub to read.
 *
 * Everybody gets the same answer, signed in or not. A community that is not
 * listed answers "not found".
 */
final class SharedPagesController extends ControllerBase {

  public function __construct(
    private readonly SharedPages $pages,
    private readonly SiteSharing $sharing,
  ) {}

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container): self {
    return new self($container->get('localnodes_platform.shared_pages'), $container->get('localnodes_platform.site_sharing'));
  }

  /**
   * The community, and one batch of its shared pages.
   */
  public function list(Request $request): CacheableJsonResponse {
    $choices = $this->sharing->choices();
    if (!$choices['listed']) {
      return $this->answer(NULL);
    }
    $after = $request->query->all()['after'] ?? '0';
    $after = is_string($after) && preg_match('/^\d{1,10}$/', $after) ? (int) $after : 0;
    $site = $this->config('system.site');
    return $this->answer([
      'name' => (string) $site->get('name'),
      'about' => (string) $site->get('slogan'),
      'visibility' => $choices['visibility'],
      'join' => $choices['join'],
    ] + $this->pages->batch($after));
  }

  /**
   * One shared page with its text.
   */
  public function page(string $uuid): CacheableJsonResponse {
    return $this->answer($this->pages->page($uuid));
  }

  /**
   * The data as JSON, or "not found" without any.
   */
  private function answer(?array $data): CacheableJsonResponse {
    $response = new CacheableJsonResponse($data ?? ['error' => 'not_found'], $data === NULL ? 404 : 200);
    return $response->addCacheableDependency((new CacheableMetadata())
      ->setCacheTags(SharedPages::CACHE_TAGS)
      ->setCacheContexts(['url.query_args:after', 'url.site']));
  }

}
