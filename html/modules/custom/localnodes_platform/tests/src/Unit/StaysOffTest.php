<?php

declare(strict_types=1);

namespace Drupal\Tests\localnodes_platform\Unit;

use Drupal\Component\Serialization\Yaml;
use Drupal\Tests\UnitTestCase;

/**
 * Our code never switches on the Open Social 13.1 features that stay off.
 *
 * Phase 22.2 criterion 3. Open Social 13.1 ships five things we keep off on
 * purpose: BigBlueButton meetings, user segments, the event stream /
 * webhooks, the GraphQL 5 API and Open Social's own AI ("Gaia"). The reasons
 * are in the phase notes (22.2-NOTES.md, "Stays off (criterion 3)"). None is
 * on after a fresh install today; plan 22.2-05 checks that on the lane with
 * drush pm:list. This test stops a later change in our code from turning
 * one on: no custom module may depend on them, and docker/entrypoint.sh may
 * not enable them. GraphQL with graphql_oauth would also open an
 * unauthenticated API surface (threat T-22.2-07).
 *
 * No custom .install or .module file calls the module installer today, so
 * install hooks are covered by the dependency scan plus that fact (recorded
 * in the 22.2-03 summary).
 *
 * @group phase222
 * @group localnodes_platform
 */
final class StaysOffTest extends UnitTestCase {

  /**
   * Machine names that stay off.
   */
  private const OFF_MODULES = [
    'meeting_api_bbb',
    'meeting_api_bbb_recordings',
    'meeting_api_scheduler',
    'social_eda',
    'social_graphql',
    'graphql',
    'graphql_oauth',
    'user_segments',
    'gaia_vector_index',
  ];

  /**
   * The fewest custom .info.yml files the scan must read to count.
   */
  private const MIN_INFO_FILES = 5;

  /**
   * The fewest recipe files the recipe scan must read to count.
   */
  private const MIN_RECIPE_FILES = 2;

  /**
   * No custom module (or test module) depends on a stays-off module.
   */
  public function testNoCustomModuleDependsOnThem(): void {
    $root = $this->root . '/modules/custom';
    $this->assertDirectoryExists($root);

    $iterator = new \RecursiveIteratorIterator(
      new \RecursiveDirectoryIterator($root, \FilesystemIterator::SKIP_DOTS),
    );
    $read = 0;
    $violations = [];
    foreach ($iterator as $file) {
      $path = $file->getPathname();
      if (!str_ends_with($path, '.info.yml')) {
        continue;
      }
      $info = Yaml::decode((string) file_get_contents($path));
      $read++;
      foreach ((array) ($info['dependencies'] ?? []) as $dependency) {
        $name = $this->machineName((string) $dependency);
        if (in_array($name, self::OFF_MODULES, TRUE)) {
          $violations[] = sprintf('%s depends on %s', $this->relative($path), $dependency);
        }
      }
    }

    $this->assertGreaterThanOrEqual(self::MIN_INFO_FILES, $read, sprintf('Only %d .info.yml files were read under %s; the scan found too little to count.', $read, $root));
    $this->assertSame([], $violations, implode("\n", $violations));
  }

  /**
   * docker/entrypoint.sh never enables a stays-off module.
   */
  public function testEntrypointNeverEnablesThem(): void {
    $path = dirname($this->root) . '/docker/entrypoint.sh';
    $this->assertFileExists($path, sprintf('The entrypoint was not found at %s.', $path));

    $enable_lines = 0;
    $violations = [];
    foreach (file($path) ?: [] as $number => $line) {
      // Comments can't enable anything.
      if (preg_match('/^\s*#/', $line)) {
        continue;
      }
      // A drush call ($DRUSH, ${DRUSH} or drush) that enables modules.
      if (!preg_match('/(?:\$\{?DRUSH\}?|\bdrush)\b.*?\s(?:en|pm:install|pm-install|pm:enable|pm-enable)\s+(.*)$/', $line, $matches)) {
        continue;
      }
      $enable_lines++;
      foreach (self::OFF_MODULES as $module) {
        if (preg_match('/(?<![\w-])' . preg_quote($module, '/') . '(?![\w-])/', $matches[1])) {
          $violations[] = sprintf('docker/entrypoint.sh line %d enables %s: %s', $number + 1, $module, trim($line));
        }
      }
    }

    $this->assertGreaterThan(0, $enable_lines, 'No drush en / pm:install line was found in docker/entrypoint.sh; the scan found nothing to check.');
    $this->assertSame([], $violations, implode("\n", $violations));
  }

  /**
   * No recipe's install list names a stays-off module.
   *
   * The entrypoint scan above cannot see a recipe's install list, because the
   * helper enables a recipe's modules from the file, so this reads every
   * recipes/<name>/recipe.yml.
   */
  public function testRecipesNeverInstallThem(): void {
    $directory = dirname($this->root) . '/recipes';
    $this->assertDirectoryExists($directory, sprintf('The recipes folder was not found at %s.', $directory));

    $read = 0;
    $violations = $this->recipeViolations($directory, $read);

    $this->assertGreaterThanOrEqual(self::MIN_RECIPE_FILES, $read, sprintf('Only %d recipe files were read under %s; the scan found too little to count.', $read, $directory));
    $this->assertSame([], $violations, implode("\n", $violations));
  }

  /**
   * The recipe scan fires on a stays-off module planted in a temporary copy.
   *
   * Permanent: the tracked recipe files are never edited to plant anything.
   */
  public function testRecipeScanFires(): void {
    $source = dirname($this->root) . '/recipes';
    $copy = sys_get_temp_dir() . '/recipes_staysoff_' . bin2hex(random_bytes(4));
    try {
      foreach (glob($source . '/*/recipe.yml') ?: [] as $file) {
        $target = $copy . '/' . basename(dirname($file));
        mkdir($target, 0777, TRUE);
        copy($file, $target . '/recipe.yml');
      }
      $meetup = $copy . '/localnodes_meetup/recipe.yml';
      $this->assertFileExists($meetup, 'The copy holds no meetup recipe to plant a violation in.');
      $recipe = (array) Yaml::decode((string) file_get_contents($meetup));
      $recipe['install'][] = 'social_eda';
      file_put_contents($meetup, Yaml::encode($recipe));

      $read = 0;
      $violations = $this->recipeViolations($copy, $read);
      $this->assertContains('recipes/localnodes_meetup/recipe.yml installs social_eda', $violations, "The recipe scan did not report social_eda planted in the meetup install list. It reported:\n" . (implode("\n", $violations) ?: '(nothing)'));
    }
    finally {
      foreach (glob($copy . '/*/recipe.yml') ?: [] as $file) {
        unlink($file);
        rmdir(dirname($file));
      }
      if (is_dir($copy)) {
        rmdir($copy);
      }
    }
  }

  /**
   * The stays-off modules named in the install lists under a recipes folder.
   *
   * @param string $directory
   *   A folder holding recipes/<name>/recipe.yml files.
   * @param int $read
   *   Set to the number of recipe files read.
   *
   * @return string[]
   *   One line per violation, naming the file and the module.
   */
  private function recipeViolations(string $directory, int &$read): array {
    $violations = [];
    $files = glob($directory . '/*/recipe.yml') ?: [];
    sort($files);
    foreach ($files as $file) {
      $recipe = (array) Yaml::decode((string) file_get_contents($file));
      $read++;
      foreach ((array) ($recipe['install'] ?? []) as $module) {
        if (in_array($this->machineName((string) $module), self::OFF_MODULES, TRUE)) {
          $violations[] = sprintf('recipes/%s/recipe.yml installs %s', basename(dirname($file)), $module);
        }
      }
    }
    return $violations;
  }

  /**
   * The module machine name in a dependencies entry.
   *
   * "drupal:graphql", "graphql:graphql_oauth" and "social_graphql (>=1.0)"
   * all reduce to the part after the last colon, without a version
   * constraint. The comparison is exact, so social_graphql is not graphql.
   */
  private function machineName(string $dependency): string {
    $name = trim(preg_replace('/\(.*\)/', '', $dependency) ?? $dependency);
    $colon = strrpos($name, ':');
    return $colon === FALSE ? $name : substr($name, $colon + 1);
  }

  /**
   * A path relative to the Drupal root, for failure messages.
   */
  private function relative(string $path): string {
    return str_starts_with($path, $this->root . '/') ? substr($path, strlen($this->root) + 1) : $path;
  }

}
