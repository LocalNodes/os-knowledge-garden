<?php

declare(strict_types=1);

namespace Drupal\Tests\localnodes_platform\Unit;

use Composer\Semver\Semver;
use Drupal\Component\Serialization\Yaml;
use Drupal\Tests\UnitTestCase;

/**
 * Every module and theme of ours allows the Drupal core the site runs on.
 *
 * Drupal refuses to turn on an extension whose info file does not allow the
 * installed core, and a module that is off by default would only show that
 * when somebody turns it on.
 *
 * @group localnodes_platform
 */
final class CoreVersionAllowedTest extends UnitTestCase {

  public function testOurExtensionsAllowTheInstalledCore(): void {
    $checked = 0;
    $refused = [];
    foreach (['modules/custom', 'themes/custom'] as $folder) {
      if (!is_dir($this->root . '/' . $folder)) {
        continue;
      }
      $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($this->root . '/' . $folder, \FilesystemIterator::SKIP_DOTS));
      foreach ($files as $file) {
        if (!str_ends_with($file->getFilename(), '.info.yml')) {
          continue;
        }
        $checked++;
        $info = Yaml::decode((string) file_get_contents($file->getPathname()));
        $allowed = $info['core_version_requirement'] ?? '';
        if ($allowed === '' || !Semver::satisfies(\Drupal::VERSION, (string) $allowed)) {
          $refused[] = substr($file->getPathname(), strlen($this->root) + 1) . ': ' . ($allowed ?: 'no core_version_requirement');
        }
      }
    }
    $this->assertGreaterThan(20, $checked, 'The info files were found.');
    $this->assertSame([], $refused, 'These do not allow Drupal ' . \Drupal::VERSION . '.');
  }

}
