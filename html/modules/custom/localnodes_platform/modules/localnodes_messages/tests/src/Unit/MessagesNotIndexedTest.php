<?php

declare(strict_types=1);

namespace Drupal\Tests\localnodes_messages\Unit;

use Drupal\Component\Serialization\Yaml;
use Drupal\Tests\UnitTestCase;

/**
 * No search index, ordinary or the assistant's, reads private messages.
 *
 * Every index a site can get is shipped as config in our modules or in Open
 * Social, so reading those files covers what a fresh install builds.
 */
final class MessagesNotIndexedTest extends UnitTestCase {

  /**
   * The index files a site can install, keyed by path.
   *
   * @return array<string, array>
   */
  private function indexFiles(): array {
    $root = dirname(__DIR__, 8);
    $files = [];
    foreach (['modules/custom', 'profiles/contrib/social'] as $dir) {
      $iterator = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($root . '/' . $dir, \FilesystemIterator::SKIP_DOTS));
      foreach ($iterator as $file) {
        $name = $file->getFilename();
        $path = (string) $file;
        if (str_contains($path, '/tests/') || !preg_match('/^(search_api|ai_search)\.index\..+\.yml$/', $name)) {
          continue;
        }
        $files[$path] = Yaml::decode((string) file_get_contents($path)) ?? [];
      }
    }
    return $files;
  }

  /**
   * What an index reads, as datasource ids and entity types.
   */
  private static function sources(array $index): array {
    $sources = array_keys($index['datasource_settings'] ?? []);
    foreach ($index['datasource_settings'] ?? [] as $settings) {
      foreach (['bundles', 'entity_types'] as $key) {
        if (isset($settings[$key]['selected']) && is_array($settings[$key]['selected'])) {
          $sources = array_merge($sources, $settings[$key]['selected']);
        }
      }
    }
    foreach (['entity_types', 'datasources'] as $key) {
      if (isset($index[$key]) && is_array($index[$key])) {
        $sources = array_merge($sources, $index[$key]);
      }
    }
    return array_map('strval', $sources);
  }

  /**
   * Whether an index reads messages: the message entities or their notices.
   */
  private static function readsMessages(array $index): bool {
    foreach (self::sources($index) as $source) {
      if (preg_match('/(^|:)(private_message|private_message_thread|message|create_private_message)$/', $source)) {
        return TRUE;
      }
    }
    return FALSE;
  }

  public function testNoIndexReadsMessages(): void {
    $files = $this->indexFiles();
    $this->assertGreaterThanOrEqual(8, count($files), 'The index files were found.');
    foreach ($files as $path => $index) {
      $this->assertFalse(self::readsMessages($index), "$path reads private messages.");
    }
  }

  /**
   * The check fires on an index that would read them.
   */
  public function testTheCheckFires(): void {
    $this->assertTrue(self::readsMessages(['datasource_settings' => ['entity:private_message' => []]]));
    $this->assertTrue(self::readsMessages(['datasource_settings' => ['entity:message' => ['bundles' => ['selected' => ['create_private_message']]]]]));
    $this->assertFalse(self::readsMessages(['datasource_settings' => ['entity:node' => ['bundles' => ['selected' => ['topic']]]]]));
  }

}
