<?php

declare(strict_types=1);

namespace Drupal\localnodes_web3;

use Drupal\Core\DependencyInjection\ContainerBuilder;
use Drupal\Core\DependencyInjection\ServiceProviderBase;

/**
 * Lets a new site ask its first wallet sign-in for an email.
 */
final class LocalnodesWeb3ServiceProvider extends ServiceProviderBase {

  /**
   * {@inheritdoc}
   */
  public function alter(ContainerBuilder $container): void {
    if ($container->hasDefinition('siwe_login.auth_service')) {
      $container->getDefinition('siwe_login.auth_service')->setClass(WalletAccounts::class);
    }
  }

}
