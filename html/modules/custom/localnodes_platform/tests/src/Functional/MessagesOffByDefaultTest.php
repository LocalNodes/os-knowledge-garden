<?php

declare(strict_types=1);

namespace Drupal\Tests\localnodes_platform\Functional;

use Drupal\localnodes_platform\Mail\NoticeMailTemplates;
use Drupal\search_api\Entity\Server;
use Drupal\Tests\BrowserTestBase;
use Drupal\user\UserInterface;

/**
 * A fresh platform install leaves direct messages off.
 *
 * localnodes_messages is an optional submodule: installing
 * localnodes_platform turns on neither it nor private_message or
 * social_private_message. So a signed-in member finds no message pages, no
 * inbox link in the header and no "Message" link on another member's
 * profile, and the site has no message notice template. The last part
 * enables localnodes_messages and checks that the same pages and links then
 * appear, so the checks above would notice messages being on.
 *
 * Functional, because private messages need Open Social's profile.
 *
 * @group localnodes_platform
 * @group phase22_functional
 */
final class MessagesOffByDefaultTest extends BrowserTestBase {

  /**
   * {@inheritdoc}
   */
  protected $profile = 'social';

  /**
   * {@inheritdoc}
   */
  protected $defaultTheme = 'socialblue';

  /**
   * {@inheritdoc}
   */
  protected $strictConfigSchema = FALSE;

  /**
   * The modules a fresh install must leave off.
   */
  private const MESSAGE_MODULES = ['private_message', 'social_private_message', 'localnodes_messages'];

  private UserInterface $member;

  private UserInterface $other;

  /**
   * {@inheritdoc}
   */
  protected function setUp(): void {
    // The install's final cron run can reach search_api_solr_cron(), whose
    // request to Solr prints its response.
    ob_start();
    try {
      parent::setUp();
    }
    finally {
      ob_end_clean();
    }
    $solr = Server::load('social_solr');
    if ($solr !== NULL) {
      $backend_config = $solr->getBackendConfig();
      $backend_config['connector_config']['host'] = 'solr.invalid';
      $solr->setBackendConfig($backend_config)->save();
    }
    // As the entrypoint does after site:install.
    $this->container->get('module_installer')->install(['localnodes_platform']);
    $this->rebuildAll();

    $this->member = $this->createMember('msg_member');
    $this->other = $this->createMember('msg_other');
  }

  /**
   * No message module, page, link or notice template after a fresh install.
   */
  public function testFreshInstallHasNoMessages(): void {
    $modules = $this->container->get('module_handler');
    foreach (self::MESSAGE_MODULES as $module) {
      $this->assertFalse($modules->moduleExists($module), "$module is off after a fresh install.");
    }
    $this->assertTrue(
      $this->config('message.template.create_private_message')->isNew(),
      'No message notice template.',
    );

    $this->drupalLogin($this->member);
    foreach (['/messages', '/user/inbox', '/private-messages', '/private-message/create'] as $path) {
      $this->drupalGet($path);
      $this->assertSession()->statusCodeEquals(404);
    }
    $this->assertNoMessageLinks();

    // The checks fire once messages are on: the submodule brings both
    // upstream modules, the inbox opens and the links appear.
    $this->container->get('module_installer')->install(['localnodes_messages']);
    $this->rebuildAll();
    $modules = $this->container->get('module_handler');
    foreach (self::MESSAGE_MODULES as $module) {
      $this->assertTrue($modules->moduleExists($module), "$module is on once localnodes_messages is enabled.");
    }
    $template = $this->config('message.template.create_private_message');
    $this->assertFalse($template->isNew(), 'The message notice template arrives with the submodule.');
    $this->assertSame(
      NoticeMailTemplates::replacements()['create_private_message']['body'],
      $template->get('text.2.value'),
      'The notice mail gets the platform\'s words when messages are enabled after the platform.',
    );
    $this->drupalGet('/user/inbox');
    $this->assertSession()->statusCodeEquals(200);
    $this->drupalGet('<front>');
    $this->assertSession()->linkByHrefExists('/user/inbox');
    $this->drupalGet('/user/' . $this->other->id());
    $this->assertSession()->responseContains('/private-message/create');
  }

  /**
   * Neither the header nor another member's profile links to messages.
   */
  private function assertNoMessageLinks(): void {
    $this->drupalGet('<front>');
    $this->assertSession()->statusCodeEquals(200);
    $this->assertSession()->linkByHrefNotExists('/user/inbox');
    $this->assertSession()->linkByHrefNotExists('/private-message');
    $this->drupalGet('/user/' . $this->other->id());
    $this->assertSession()->statusCodeEquals(200);
    $this->assertSession()->linkByHrefNotExists('/user/inbox');
    $this->assertSession()->responseNotContains('/private-message/create');
  }

  /**
   * A verified member who can sign in.
   */
  private function createMember(string $name): UserInterface {
    $account = $this->drupalCreateUser([], $name);
    $account->addRole('verified');
    $account->save();
    return $account;
  }

}
