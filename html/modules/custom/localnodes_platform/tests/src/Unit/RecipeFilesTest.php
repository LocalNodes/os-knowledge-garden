<?php

declare(strict_types=1);

namespace Drupal\Tests\localnodes_platform\Unit;

use Drupal\Component\Serialization\Yaml;
use Drupal\Tests\UnitTestCase;

/**
 * The recipe files under recipes/ keep their agreed shape.
 *
 * The base recipe installs the platform and nothing else. No recipe ships a
 * config folder or a config import, because a recipe on its own does not carry
 * a module's config entities, so config comes from the modules themselves.
 * Every install name is a plain machine name. Only the practice-fund recipe
 * names the money stack. The meetup recipe sets daily email through simple
 * config updates and nothing else.
 *
 * Each check is a method over a recipes directory that returns its findings,
 * so a permanent fire test can plant one violation in a temporary copy of
 * the real files and see the check name it. The tracked recipe files are
 * never edited to plant anything.
 *
 * @group localnodes_platform
 */
final class RecipeFilesTest extends UnitTestCase {

  /**
   * The module the money stack hangs from, and the eight it brings.
   */
  private const MONEY_MODULES = [
    'localnodes_web3',
    'siwe_login',
    'siwe_login_waap',
    'safe_smart_accounts',
    'safe_governance',
    'safe_governance_group',
    'gas_sponsor',
    'group_treasury',
    'social_group_treasury',
  ];

  /**
   * The only recipe that may name the money stack.
   */
  private const PRACTICE_RECIPE = 'localnodes_practice_fund';

  /**
   * The fewest recipe files the scan must read to count.
   */
  private const MIN_RECIPE_FILES = 2;

  /**
   * The real recipe files keep their shape.
   */
  public function testRecipeFilesKeepTheirShape(): void {
    $findings = $this->recipeFindings($this->recipesDirectory());
    $this->assertSame([], $findings, implode("\n", $findings));
  }

  /**
   * Each shape rule fires on one planted violation, in a temporary copy.
   *
   * Permanent: if a rule stopped looking, its planted violation would go
   * unnoticed and this test would fail.
   */
  public function testEachShapeRuleFires(): void {
    $planted = [
      'a second install entry in the base recipe' => [
        'localnodes_base',
        static function (array $recipe): array {
          $recipe['install'][] = 'social_event_an_enroll';
          return $recipe;
        },
        'localnodes_base: install is [localnodes_platform, social_event_an_enroll]',
      ],
      'a config key in the base recipe' => [
        'localnodes_base',
        static function (array $recipe): array {
          $recipe['config'] = ['actions' => []];
          return $recipe;
        },
        'localnodes_base: has a config key',
      ],
      'localnodes_web3 in the meetup install list' => [
        'localnodes_meetup',
        static function (array $recipe): array {
          $recipe['install'][] = 'localnodes_web3';
          return $recipe;
        },
        'localnodes_meetup: installs localnodes_web3',
      ],
      'a money module in the meetup install list' => [
        'localnodes_meetup',
        static function (array $recipe): array {
          $recipe['install'][] = 'group_treasury';
          return $recipe;
        },
        'localnodes_meetup: installs group_treasury',
      ],
      'the practice recipe pulled in by the meetup recipe' => [
        'localnodes_meetup',
        static function (array $recipe): array {
          $recipe['recipes'][] = 'localnodes_practice_fund';
          return $recipe;
        },
        'localnodes_meetup: recipes is [localnodes_base, localnodes_practice_fund]',
      ],
      'a config import in the meetup recipe' => [
        'localnodes_meetup',
        static function (array $recipe): array {
          $recipe['config']['import'] = ['system' => ['*']];
          return $recipe;
        },
        'localnodes_meetup: has a config import',
      ],
      'an install name that is not a plain machine name' => [
        'localnodes_meetup',
        static function (array $recipe): array {
          $recipe['install'][] = 'drupal:social_eda';
          return $recipe;
        },
        'localnodes_meetup: install name drupal:social_eda is not a plain machine name',
      ],
      'a config action that is not a daily simple update' => [
        'localnodes_meetup',
        static function (array $recipe): array {
          $recipe['config']['actions']['social_swiftmail.settings']['simpleConfigUpdate']['template_frequencies.create_comment_reply'] = 'immediately';
          return $recipe;
        },
        'localnodes_meetup: config action social_swiftmail.settings simpleConfigUpdate template_frequencies.create_comment_reply is not daily',
      ],
      'a config action on another config object' => [
        'localnodes_meetup',
        static function (array $recipe): array {
          $recipe['config']['actions']['system.site']['simpleConfigUpdate']['name'] = 'x';
          return $recipe;
        },
        'localnodes_meetup: config action on system.site',
      ],
      'the practice recipe installing more than the money module' => [
        'localnodes_practice_fund',
        static function (array $recipe): array {
          $recipe['install'][] = 'social_event_an_enroll';
          return $recipe;
        },
        'localnodes_practice_fund: install is [localnodes_web3, social_event_an_enroll]',
      ],
    ];

    foreach ($planted as $label => [$recipe_name, $alter, $expected]) {
      $copy = $this->copyRecipes();
      try {
        $this->alterRecipe($copy, $recipe_name, $alter);
        $findings = $this->recipeFindings($copy);
        $this->assertContains($expected, $findings, sprintf("The shape check did not report %s. It reported:\n%s", $label, implode("\n", $findings) ?: '(nothing)'));
      }
      finally {
        $this->removeDirectory($copy);
      }
    }

    // A config folder inside one recipe.
    $copy = $this->copyRecipes();
    try {
      mkdir($copy . '/localnodes_meetup/config', 0777, TRUE);
      $findings = $this->recipeFindings($copy);
      $this->assertContains('localnodes_meetup: has a config folder', $findings, "The shape check did not report a config folder. It reported:\n" . (implode("\n", $findings) ?: '(nothing)'));
    }
    finally {
      $this->removeDirectory($copy);
    }

    // Too few files read: an empty folder cannot pass for a clean scan.
    $empty = sys_get_temp_dir() . '/recipes_empty_' . bin2hex(random_bytes(4));
    mkdir($empty);
    try {
      $findings = $this->recipeFindings($empty);
      $this->assertNotSame([], $findings, 'An empty recipes folder passed the shape check.');
    }
    finally {
      $this->removeDirectory($empty);
    }
  }

  /**
   * The findings for every recipe file under a recipes directory.
   *
   * @return string[]
   *   One line per violation, naming the recipe and the offending entry.
   */
  private function recipeFindings(string $directory): array {
    $findings = [];
    $files = glob($directory . '/*/recipe.yml') ?: [];
    sort($files);
    if (count($files) < self::MIN_RECIPE_FILES) {
      $findings[] = sprintf('Only %d recipe files were read under %s; the scan found too little to count.', count($files), $directory);
    }

    $recipes = [];
    foreach ($files as $file) {
      $name = basename(dirname($file));
      $recipes[$name] = (array) Yaml::decode((string) file_get_contents($file));
      if (is_dir(dirname($file) . '/config')) {
        $findings[] = sprintf('%s: has a config folder', $name);
      }
    }

    foreach (['localnodes_base', 'localnodes_meetup'] as $required) {
      if (!isset($recipes[$required])) {
        $findings[] = sprintf('%s: recipe.yml is missing', $required);
      }
    }

    foreach ($recipes as $name => $recipe) {
      if (isset($recipe['config']['import'])) {
        $findings[] = sprintf('%s: has a config import', $name);
      }
      $installs = array_map('strval', (array) ($recipe['install'] ?? []));
      foreach ($installs as $module) {
        if (!preg_match('/^[a-z0-9_]+$/', $module)) {
          $findings[] = sprintf('%s: install name %s is not a plain machine name', $name, $module);
        }
        if ($name !== self::PRACTICE_RECIPE && in_array($module, self::MONEY_MODULES, TRUE)) {
          $findings[] = sprintf('%s: installs %s', $name, $module);
        }
      }
      $included = array_map('strval', (array) ($recipe['recipes'] ?? []));
      if ($name !== self::PRACTICE_RECIPE && in_array(self::PRACTICE_RECIPE, $included, TRUE)) {
        // A recipe that pulls the practice recipe in installs the money stack.
        $findings[]= sprintf('%s: includes the %s recipe', $name, self::PRACTICE_RECIPE);
      }
    }

    if (isset($recipes['localnodes_base'])) {
      $base = $recipes['localnodes_base'];
      $installs = array_map('strval', (array) ($base['install'] ?? []));
      if ($installs !== ['localnodes_platform']) {
        $findings[] = sprintf('localnodes_base: install is [%s]', implode(', ', $installs));
      }
      if (array_key_exists('config', $base)) {
        $findings[] = 'localnodes_base: has a config key';
      }
    }

    if (isset($recipes['localnodes_meetup'])) {
      $meetup = $recipes['localnodes_meetup'];
      $included = array_map('strval', (array) ($meetup['recipes'] ?? []));
      if ($included !== ['localnodes_base']) {
        $findings[] = sprintf('localnodes_meetup: recipes is [%s]', implode(', ', $included));
      }
      foreach ((array) ($meetup['config']['actions'] ?? []) as $config_name => $actions) {
        if ($config_name !== 'social_swiftmail.settings') {
          $findings[] = sprintf('localnodes_meetup: config action on %s', $config_name);
          continue;
        }
        foreach ((array) $actions as $action => $changes) {
          if ($action !== 'simpleConfigUpdate') {
            $findings[] = sprintf('localnodes_meetup: config action %s %s is not simpleConfigUpdate', $config_name, $action);
            continue;
          }
          foreach ((array) $changes as $key => $value) {
            if (!preg_match('/^template_frequencies\.[a-z0-9_]+$/', (string) $key)) {
              $findings[] = sprintf('localnodes_meetup: config action %s %s key %s is not a template frequency', $config_name, $action, $key);
            }
            elseif ($value !== 'daily') {
              $findings[] = sprintf('localnodes_meetup: config action %s %s %s is not daily', $config_name, $action, $key);
            }
          }
        }
      }
    }

    if (isset($recipes[self::PRACTICE_RECIPE])) {
      $practice = $recipes[self::PRACTICE_RECIPE];
      $installs = array_map('strval', (array) ($practice['install'] ?? []));
      if ($installs !== ['localnodes_web3']) {
        $findings[] = sprintf('%s: install is [%s]', self::PRACTICE_RECIPE, implode(', ', $installs));
      }
      if (array_key_exists('config', $practice)) {
        $findings[] = sprintf('%s: has a config key', self::PRACTICE_RECIPE);
      }
    }

    return $findings;
  }

  /**
   * The real recipes directory, next to the docroot.
   */
  private function recipesDirectory(): string {
    $directory = dirname($this->root) . '/recipes';
    $this->assertDirectoryExists($directory, sprintf('The recipes folder was not found at %s.', $directory));
    return $directory;
  }

  /**
   * A temporary copy of the real recipe files.
   */
  private function copyRecipes(): string {
    $copy = sys_get_temp_dir() . '/recipes_fire_' . bin2hex(random_bytes(4));
    foreach (glob($this->recipesDirectory() . '/*/recipe.yml') ?: [] as $file) {
      $target = $copy . '/' . basename(dirname($file));
      mkdir($target, 0777, TRUE);
      copy($file, $target . '/recipe.yml');
    }
    return $copy;
  }

  /**
   * Rewrites one recipe file in a temporary copy.
   */
  private function alterRecipe(string $copy, string $name, callable $alter): void {
    $file = $copy . '/' . $name . '/recipe.yml';
    $this->assertFileExists($file, sprintf('The copy holds no %s recipe to plant a violation in.', $name));
    $recipe = (array) Yaml::decode((string) file_get_contents($file));
    file_put_contents($file, Yaml::encode($alter($recipe)));
  }

  /**
   * Removes a temporary directory tree.
   */
  private function removeDirectory(string $directory): void {
    if (!is_dir($directory) || !str_starts_with($directory, sys_get_temp_dir() . '/recipes_')) {
      return;
    }
    $iterator = new \RecursiveIteratorIterator(
      new \RecursiveDirectoryIterator($directory, \FilesystemIterator::SKIP_DOTS),
      \RecursiveIteratorIterator::CHILD_FIRST,
    );
    foreach ($iterator as $item) {
      $item->isDir() ? rmdir($item->getPathname()) : unlink($item->getPathname());
    }
    rmdir($directory);
  }

}
