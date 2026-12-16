<?php

declare(strict_types=1);

namespace Drupal\localnodes_web3\Drush\Commands;

use Drupal\localnodes_web3\Sponsor\SiteEnrolment;
use Drush\Attributes as CLI;
use Drush\Commands\DrushCommands;

/**
 * Drush command the entrypoint runs on every start with group funds on.
 *
 * It enrols this site with its fee service (SiteEnrolment) and prints one
 * fixed sentence on stdout. It never prints the access token, a URL or a site
 * id, and nothing from an exception message.
 *
 * Every outcome exits 0: an older fee service, one that cannot be reached, a
 * missing setup and a fee service set up for another site are all things the
 * site lives with, so a manual run on an older image never looks like a
 * failure. Cron tries again where trying again can help.
 *
 * The command exists only while localnodes_web3 is enabled. This command does
 * not touch the readiness check (Web3CheckCommands), which has its own say
 * on whether a site is ready.
 */
final class Web3EnrolCommands extends DrushCommands {

  /**
   * Enrols this site with its fee service; prints one plain sentence.
   */
  #[CLI\Command(name: 'localnodes-web3:enrol')]
  #[CLI\Usage(name: 'localnodes-web3:enrol', description: 'Enrols this site with its fee service; prints one plain sentence')]
  public function enrol(): int {
    $code = SiteEnrolment::fromContainer(\Drupal::getContainer())->run(TRUE);
    $this->output()->writeln(SiteEnrolment::SENTENCES[$code]);
    return self::EXIT_SUCCESS;
  }

}
