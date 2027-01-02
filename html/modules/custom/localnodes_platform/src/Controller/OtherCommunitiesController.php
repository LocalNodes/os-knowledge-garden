<?php

declare(strict_types=1);

namespace Drupal\localnodes_platform\Controller;

use Drupal\Core\Access\AccessResult;
use Drupal\Core\Access\AccessResultInterface;
use Drupal\Core\Controller\ControllerBase;
use Drupal\Core\Flood\FloodInterface;
use Drupal\Core\Session\AccountInterface;
use Drupal\localnodes_platform\OtherCommunities;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * The search page's "Other communities" tab.
 */
final class OtherCommunitiesController extends ControllerBase {

  /**
   * Searches an hour for one member.
   */
  public const LIMIT = 60;

  public function __construct(
    private readonly OtherCommunities $others,
    private readonly FloodInterface $flood,
  ) {}

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container): self {
    return new self($container->get('localnodes_platform.other_communities'), $container->get('flood'));
  }

  /**
   * For members, on a site that has a hub to ask.
   */
  public function access(AccountInterface $account): AccessResultInterface {
    return AccessResult::allowedIf($account->isAuthenticated() && $this->others->isAvailable())
      ->addCacheContexts(['user.roles:authenticated'])
      ->addCacheTags(['config:localnodes_platform.settings']);
  }

  /**
   * What other communities share about the words.
   */
  public function page(string $keys = ''): array {
    $keys = trim($keys);
    $build = [
      '#theme' => 'localnodes_other_communities',
      '#state' => 'empty',
      '#results' => [],
      '#cache' => ['max-age' => 0],
    ];
    if (mb_strlen($keys) < 2) {
      return $build;
    }
    $member = (string) $this->currentUser()->id();
    if (!$this->flood->isAllowed('localnodes_platform.other_communities', self::LIMIT, 3600, $member)) {
      return ['#state' => 'later'] + $build;
    }
    $this->flood->register('localnodes_platform.other_communities', 3600, $member);
    $found = $this->others->search($keys);
    return ['#state' => match (TRUE) {
      $found === NULL => 'unavailable',
      $found === [] => 'nothing',
      default => 'found',
    }, '#results' => $found ?? []] + $build;
  }

}
