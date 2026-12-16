<?php

declare(strict_types=1);

namespace Drupal\Tests\localnodes_web3\Functional;

use Drupal\localnodes_web3\EmailLink;
use Drupal\search_api\Entity\Server;
use Drupal\Tests\BrowserTestBase;

/**
 * Switching the emailed link on or off is seen on the next request.
 *
 * The page cache keeps pages for signed-out visitors, "not found" pages
 * included. The link's "not found" carries the setting's cache tag, so
 * saving the setting drops the kept copy. Checked on /user/email-link only:
 * the same check answers for every page under it.
 *
 * @group localnodes_web3
 * @group phase22_functional
 */
final class EmailLinkCachedNotFoundTest extends BrowserTestBase {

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
   *
   * Open Social's shipped config carries third-party settings from modules
   * this test doesn't enable (as in GroupVisibilityFormTest).
   */
  protected $strictConfigSchema = FALSE;

  /**
   * {@inheritdoc}
   */
  protected function setUp(): void {
    // The install's final cron run can reach search_api_solr_cron(), whose
    // request to Solr prints its response (as GroupVisibilityFormTest).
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
    // No chain read leaves the machine.
    $this->writeSettings([
      'settings' => [
        'safe_rpc_urls' => (object) [
          'value' => [
            'ethereum_sepolia' => ['http://rpc.invalid'],
            'base_sepolia' => ['http://rpc.invalid'],
          ],
          'required' => TRUE,
        ],
      ],
    ]);
    $this->container->get('module_installer')->install(['page_cache', 'localnodes_platform', 'localnodes_web3']);
    $this->rebuildContainer();
    $this->config('siwe_login.settings')->set('ethereum_provider_url', 'http://rpc.invalid')->save();
  }

  /**
   * Off, then on: the kept "not found" goes, and the page answers.
   */
  public function testSwitchOnIsSeenAtOnce(): void {
    $this->switchLink(FALSE);
    $this->visit();
    $this->assertSession()->statusCodeEquals(404);
    $this->visit();
    $this->assertSession()->statusCodeEquals(404);
    $this->assertSession()->responseHeaderEquals('X-Drupal-Cache', 'HIT');

    $this->switchLink(TRUE);
    $this->visit();
    $this->assertSession()->statusCodeEquals(200);
    $this->assertSession()->pageTextContains('Your email address');
  }

  /**
   * On, then off: the page is not found on the next request.
   */
  public function testSwitchOffIsSeenAtOnce(): void {
    $this->switchLink(TRUE);
    $this->visit();
    $this->assertSession()->statusCodeEquals(200);
    $this->switchLink(FALSE);
    $this->visit();
    $this->assertSession()->statusCodeEquals(404);
  }

  /**
   * Opens /user/email-link as a new signed-out visitor, with no cookie.
   *
   * A visitor whose browser holds a session is never served from the page
   * cache; a new one is.
   */
  private function visit(): void {
    $this->getSession()->reset();
    $this->drupalGet('/user/email-link');
  }

  /**
   * Switches the emailed link on or off.
   */
  private function switchLink(bool $on): void {
    $this->config(EmailLink::SETTINGS)->set('email_link', $on)->save();
  }

}
