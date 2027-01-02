<?php

declare(strict_types=1);

namespace Drupal\localnodes_hub;

use Drupal\Component\Datetime\TimeInterface;
use Drupal\Core\Config\ConfigFactoryInterface;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Lock\LockBackendInterface;
use Drupal\Core\Queue\QueueFactory;
use Drupal\Core\State\StateInterface;
use Psr\Log\LoggerInterface;

/**
 * Keeps the hub's copies the same as what the communities list.
 *
 * The hub asks, as a visitor; no site sends it anything or trusts it with a
 * key. A page that left its community's list, and every page of a community
 * that is no longer in the list of communities or no longer shares, is deleted
 * here at the next reading.
 */
final class HubReader {

  public const QUEUE = 'localnodes_hub_page';

  /**
   * The most pages read from one community.
   */
  public const MAX_PAGES = 5000;

  /**
   * When each community last answered and was last asked, by host.
   */
  private const STATE = 'localnodes_hub.read';

  public function __construct(
    private readonly HubClient $client,
    private readonly EntityTypeManagerInterface $entityTypeManager,
    private readonly ConfigFactoryInterface $configFactory,
    private readonly StateInterface $state,
    private readonly QueueFactory $queue,
    private readonly TimeInterface $time,
    private readonly LockBackendInterface $lock,
    private readonly LoggerInterface $logger,
  ) {}

  /**
   * Reads the lists that are due, and queues the pages that are new.
   */
  public function read(): void {
    if (!$this->lock->acquire('localnodes_hub_read', 600)) {
      return;
    }
    try {
      $this->readAll();
    }
    finally {
      $this->lock->release('localnodes_hub_read');
    }
  }

  /**
   * Reads one page and keeps its text.
   *
   * @param array $item
   *   The site, the community's name, and the page as the list had it.
   */
  public function readPage(array $item): void {
    ['site' => $site, 'community' => $community, 'page' => $listed] = $item;
    // Taken off the list of communities since it was queued.
    if (!isset($this->state->get(self::STATE, [])[$site])) {
      return;
    }
    $page = $this->client->get("https://$site/api/shared/v1/pages/" . $listed['id']);
    $storage = $this->entityTypeManager->getStorage('localnodes_hub_page');
    $held = $storage->loadByProperties(['site' => $site, 'remote_id' => $listed['id']]);
    if ($page === FALSE) {
      $storage->delete($held);
      return;
    }
    if ($page === NULL || !self::isPage($page, $site) || $page['id'] !== $listed['id'] || !is_string($page['text'] ?? NULL)) {
      // Asked again at the next reading, because its version is not held.
      return;
    }
    $entity = $held ? reset($held) : $storage->create(['site' => $site, 'remote_id' => $page['id']]);
    $source = is_array($page['source'] ?? NULL) ? $page['source'] : [];
    $values = [
      'community' => $community,
      'version' => $page['version'],
      'title' => mb_substr($page['title'], 0, 255),
      'url' => $page['url'],
      'text' => mb_substr($page['text'], 0, 500000),
      'source_url' => self::isWebAddress($source['url'] ?? NULL) ? $source['url'] : NULL,
      'license' => is_string($source['license'] ?? NULL) ? mb_substr($source['license'], 0, 255) : NULL,
      'credit' => is_string($source['credit'] ?? NULL) ? mb_substr($source['credit'], 0, 255) : NULL,
    ];
    foreach ($values as $field => $value) {
      $entity->set($field, $value);
    }
    $entity->save();
  }

  /**
   * Reads the list of communities, then each community that is due.
   */
  private function readAll(): void {
    $settings = $this->configFactory->get('localnodes_hub.settings');
    $answer = $this->client->get((string) $settings->get('communities_url'));
    if (!is_array($answer['communities'] ?? NULL)) {
      $this->logger->warning('The list of communities could not be read.');
      return;
    }
    $communities = [];
    foreach ($answer['communities'] as $community) {
      $site = is_string($community['site'] ?? NULL) ? strtolower($community['site']) : '';
      if (preg_match('/^(?=.{1,253}$)[a-z0-9-]+(\.[a-z0-9-]+)+$/', $site) && is_string($community['name'] ?? NULL) && trim($community['name']) !== '') {
        $communities[$site] = mb_substr(trim($community['name']), 0, 255);
      }
    }

    $read = $this->state->get(self::STATE, []);
    foreach (array_diff_key($read, $communities) as $site => $times) {
      $this->forget((string) $site);
      unset($read[$site]);
    }
    $now = $this->time->getCurrentTime();
    foreach ($communities as $site => $name) {
      $times = $read[$site] ?? ['asked' => 0, 'answered' => $now];
      if ($now - $times['asked'] < (int) $settings->get('read_every')) {
        continue;
      }
      $times['asked'] = $now;
      $pages = $this->pagesOf($site);
      if ($pages !== NULL) {
        $times['answered'] = $now;
        $read[$site] = $times;
        $this->state->set(self::STATE, $read);
        $this->compare($site, $name, $pages);
      }
      elseif ($now - $times['answered'] > (int) $settings->get('keep_unreachable')) {
        $this->forget($site);
      }
      $read[$site] = $times;
      $this->state->set(self::STATE, $read);
    }
    $this->state->set(self::STATE, $read);
  }

  /**
   * Every page a community lists, by id; NULL without a whole answer.
   *
   * Half a list is no list: the pages missing from it would be deleted.
   */
  private function pagesOf(string $site): ?array {
    $pages = [];
    $after = 0;
    do {
      $answer = $this->client->get("https://$site/api/shared/v1/pages" . ($after ? "?after=$after" : ''));
      if ($answer === FALSE) {
        // It shares nothing, or not any more.
        return [];
      }
      if (!is_array($answer['pages'] ?? NULL)) {
        return NULL;
      }
      foreach ($answer['pages'] as $page) {
        if (self::isPage($page, $site) && count($pages) < self::MAX_PAGES) {
          $pages[$page['id']] = ['id' => $page['id'], 'version' => $page['version']];
        }
      }
      $next = $answer['next'] ?? NULL;
      // Only ever forward, so a wrong answer cannot keep the hub reading.
      $more = is_int($next) && $next > $after && count($pages) < self::MAX_PAGES;
      $after = $more ? $next : $after;
    } while ($more);
    return $pages;
  }

  /**
   * Deletes what is gone and queues what is new or changed.
   */
  private function compare(string $site, string $community, array $pages): void {
    $storage = $this->entityTypeManager->getStorage('localnodes_hub_page');
    foreach ($storage->loadByProperties(['site' => $site]) as $held) {
      $id = $held->get('remote_id')->value;
      if (!isset($pages[$id])) {
        $held->delete();
        continue;
      }
      if ($held->get('version')->value === $pages[$id]['version']) {
        unset($pages[$id]);
        if ($held->get('community')->value !== $community) {
          $held->set('community', $community)->save();
        }
      }
    }
    foreach ($pages as $page) {
      $this->queue->get(self::QUEUE)->createItem(['site' => $site, 'community' => $community, 'page' => $page]);
    }
  }

  /**
   * Deletes every copy from one community.
   */
  private function forget(string $site): void {
    $storage = $this->entityTypeManager->getStorage('localnodes_hub_page');
    $storage->delete($storage->loadByProperties(['site' => $site]));
  }

  /**
   * Whether this describes a page on that site.
   */
  private static function isPage(mixed $page, string $site): bool {
    return is_array($page)
      && is_string($page['id'] ?? NULL) && preg_match('/^[0-9a-f]{8}(-[0-9a-f]{4}){3}-[0-9a-f]{12}$/', $page['id'])
      && is_string($page['version'] ?? NULL) && $page['version'] !== '' && strlen($page['version']) <= 255
      && is_string($page['title'] ?? NULL) && trim($page['title']) !== ''
      && self::isWebAddress($page['url'] ?? NULL)
      && strcasecmp((string) parse_url($page['url'], PHP_URL_HOST), $site) === 0;
  }

  /**
   * Whether this is an ordinary web address.
   */
  private static function isWebAddress(mixed $url): bool {
    return is_string($url) && strlen($url) <= 2048 && preg_match('~^https?://[^\s<>"\']+$~i', $url);
  }

}
