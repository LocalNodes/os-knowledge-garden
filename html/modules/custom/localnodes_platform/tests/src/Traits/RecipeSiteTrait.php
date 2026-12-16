<?php

declare(strict_types=1);

namespace Drupal\Tests\localnodes_platform\Traits;

use Drupal\Component\Serialization\Yaml;
use Drupal\FunctionalTests\Core\Recipe\RecipeTestTrait;
use Drupal\group\Entity\Group;
use Drupal\group\Entity\GroupInterface;
use Drupal\node\Entity\Node;
use Drupal\node\NodeInterface;
use Drupal\search_api\Entity\Server;
use Drupal\user\UserInterface;

/**
 * Builds a Functional test site the way the entrypoint builds a real one.
 *
 * The entrypoint runs site:install, then enables localnodes_platform, then
 * for a recipe enables the modules the recipe names with the normal installer
 * (a recipe on its own installs them without their config entities), reads
 * each one back, and only then applies the recipe. This trait does the same
 * steps inside a BrowserTestBase test.
 */
trait RecipeSiteTrait {

  use RecipeTestTrait;

  /**
   * Installs the platform onto the test site, as the entrypoint does.
   *
   * Call after parent::setUp() has run with ob_start() around it (the
   * install's final cron run can reach search_api_solr_cron(), whose request
   * to Solr prints its response).
   */
  protected function installPlatformAsTheEntrypointDoes(): void {
    $solr = Server::load('social_solr');
    if ($solr !== NULL) {
      $backend_config = $solr->getBackendConfig();
      $backend_config['connector_config']['host'] = 'solr.invalid';
      $solr->setBackendConfig($backend_config)->save();
    }
    $this->container->get('module_installer')->install(['localnodes_platform']);
    $this->rebuildAll();
  }

  /**
   * Applies a recipe from the repository's recipes folder.
   *
   * @param string $name
   *   The recipe folder name, for example localnodes_meetup.
   */
  protected function applyRecipeAsTheEntrypointDoes(string $name): void {
    $folder = dirname($this->getDrupalRoot()) . '/recipes/' . $name;
    $this->assertFileExists($folder . '/recipe.yml', sprintf('The recipe %s was not found at %s.', $name, $folder));

    $recipe = (array) Yaml::decode((string) file_get_contents($folder . '/recipe.yml'));
    $modules = array_map('strval', (array) ($recipe['install'] ?? []));
    $included = array_map('strval', (array) ($recipe['recipes'] ?? []));
    // A recipe that includes others (the meetup recipe includes the base one)
    // has their modules read the same way.
    foreach ($included as $other) {
      $other_file = dirname($folder) . '/' . $other . '/recipe.yml';
      $this->assertFileExists($other_file, sprintf('The recipe %s includes %s, which was not found.', $name, $other));
      $other_recipe = (array) Yaml::decode((string) file_get_contents($other_file));
      $modules = array_merge(array_map('strval', (array) ($other_recipe['install'] ?? [])), $modules);
    }
    $modules = array_values(array_unique($modules));

    if ($modules !== []) {
      $this->container->get('module_installer')->install($modules);
      $this->rebuildAll();
      $handler = $this->container->get('module_handler');
      foreach ($modules as $module) {
        $this->assertTrue($handler->moduleExists($module), sprintf('The module %s is on after the normal installer ran for the recipe %s.', $module, $name));
      }
    }

    $this->applyRecipe($folder);
    $this->rebuildAll();
  }

  /**
   * A verified member who can sign in.
   */
  protected function createVerifiedMember(string $name): UserInterface {
    $account = $this->drupalCreateUser([], $name);
    $account->addRole('verified');
    $account->save();
    return $account;
  }

  /**
   * A public group with the organiser as its manager and the member in it.
   */
  protected function createPublicGroup(string $label, UserInterface $organiser, UserInterface $member): GroupInterface {
    $group = Group::create([
      'type' => 'flexible_group',
      'label' => $label,
      'uid' => $organiser->id(),
      'field_flexible_group_visibility' => 'public',
    ]);
    $group->save();
    if ($group->getMember($organiser) === FALSE) {
      $group->addMember($organiser, ['group_roles' => ['flexible_group-group_manager']]);
    }
    $group->addMember($member);
    return Group::load($group->id());
  }

  /**
   * An upcoming event in a group, with its required fields filled.
   */
  protected function createGroupEvent(string $title, UserInterface $organiser, GroupInterface $group): NodeInterface {
    $start = new \DateTimeImmutable('+7 days', new \DateTimeZone('UTC'));
    $end = $start->modify('+2 hours');
    $event = Node::create([
      'type' => 'event',
      'title' => $title,
      'body' => ['value' => '<p>Bring a spade.</p>', 'format' => 'basic_html'],
      'field_content_visibility' => 'group',
      'field_enroll_method' => 1,
      'field_event_date' => $start->format('Y-m-d\TH:i:s'),
      'field_event_date_end' => $end->format('Y-m-d\TH:i:s'),
      'uid' => $organiser->id(),
      'status' => NodeInterface::PUBLISHED,
    ]);
    $event->save();
    $group->addRelationship($event, 'group_node:event');
    return $event;
  }

  /**
   * The text of the page as a person reads it.
   *
   * Scripts, styles and templates are left out: their contents are settings
   * and code, not words on the page.
   */
  protected function renderedPageText(): string {
    $html = (string) $this->getSession()->getPage()->getContent();
    $document = new \DOMDocument();
    $previous = libxml_use_internal_errors(TRUE);
    $document->loadHTML('<?xml encoding="UTF-8">' . $html);
    libxml_clear_errors();
    libxml_use_internal_errors($previous);
    $xpath = new \DOMXPath($document);
    $drop = [];
    foreach ($xpath->query('//script | //style | //template | //noscript') ?: [] as $node) {
      $drop[] = $node;
    }
    foreach ($drop as $node) {
      $node->parentNode?->removeChild($node);
    }
    $text = $document->documentElement?->textContent ?? '';
    $text = str_replace(["\u{2019}", "\u{2018}"], "'", $text);
    return trim((string) preg_replace('/\s+/u', ' ', $text));
  }

}
