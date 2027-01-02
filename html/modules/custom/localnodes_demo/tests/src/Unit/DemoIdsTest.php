<?php

declare(strict_types=1);

namespace Drupal\Tests\localnodes_demo\Unit;

use Drupal\Component\Serialization\Yaml;
use Drupal\Component\Uuid\Uuid;
use Drupal\Tests\UnitTestCase;

/**
 * Every demo item has a real UUID, so a link or the app can open it.
 *
 * Drupal saves any text as a UUID, but a route that takes one answers 404 for
 * text that isn't.
 *
 * @group localnodes_demo
 */
final class DemoIdsTest extends UnitTestCase {

  /**
   * Checks the ids in every demo module's content.
   */
  public function testEveryIdIsAUuid(): void {
    $files = glob(dirname(__DIR__, 4) . '/*_demo/content/entity/*.yml');
    $this->assertNotEmpty($files);
    $owners = [];
    $wrong = [];
    foreach ($files as $file) {
      $module = basename(dirname($file, 3));
      $text = (string) file_get_contents($file);
      foreach (array_keys((array) Yaml::decode($text)) as $id) {
        $this->assertArrayNotHasKey("$module:$id", $owners, "$module uses $id twice.");
        $owners["$module:$id"] = $file;
        if (!Uuid::isValid((string) $id)) {
          $wrong[] = "$module/" . basename($file) . ": $id";
        }
      }
      // References too: anything in the text with the shape of an id.
      preg_match_all('/(?<![\w-])[0-9a-z]{6,12}(?:-[0-9a-z]{4}){3}-[0-9a-z]{8,14}(?![\w-])/', $text, $matches);
      foreach ($matches[0] as $id) {
        if (!Uuid::isValid($id)) {
          $wrong[] = "$module/" . basename($file) . " refers to $id";
        }
      }
    }
    $this->assertSame([], array_values(array_unique($wrong)));
  }

}
