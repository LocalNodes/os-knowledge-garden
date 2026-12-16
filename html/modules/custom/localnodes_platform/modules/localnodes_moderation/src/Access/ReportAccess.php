<?php

declare(strict_types=1);

namespace Drupal\localnodes_moderation\Access;

use Drupal\Core\Access\AccessResult;
use Drupal\Core\Access\AccessResultInterface;
use Drupal\Core\Entity\EntityInterface;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Routing\Access\AccessInterface;
use Drupal\Core\Routing\RouteMatchInterface;
use Drupal\Core\Session\AccountInterface;
use Drupal\flag\FlagInterface;
use Drupal\localnodes_moderation\Report\ReportScope;
use Symfony\Component\Routing\Route;

/**
 * Our own requirement on the reporting routes, beside Open Social's.
 *
 * - report: the report form. Only for an item the person may view.
 * - close: the site's close address. Never for a report on a members-only
 *   item (its group's organizers close it on their own page); account 1 is
 *   unchanged.
 */
final class ReportAccess implements AccessInterface {

  public function __construct(private readonly EntityTypeManagerInterface $entities) {}

  public function access(Route $route, RouteMatchInterface $match, AccountInterface $account): AccessResultInterface {
    $kind = (string) $route->getRequirement('_localnodes_report');
    if ($kind === 'close') {
      $report = $match->getParameter('flagging');
      if (!$report instanceof EntityInterface) {
        $report = $this->entities->getStorage('flagging')->load((int) $match->getRawParameter('flagging'));
      }
      if (!$report instanceof EntityInterface || !ReportScope::isReport($report)) {
        return AccessResult::allowed()->addCacheContexts(['route']);
      }
      $result = AccessResult::allowedIf((int) $account->id() === 1 || !ReportScope::isMembersOnly($report));
      return $result->addCacheContexts(['user', 'route'])->addCacheTags(['group_list', 'group_content_list'])->addCacheableDependency($report)->setCacheMaxAge(0);
    }
    $flag = $match->getParameter('flag');
    if (!$flag instanceof FlagInterface) {
      $flag = $this->entities->getStorage('flag')->load((string) $match->getRawParameter('flag'));
    }
    if (!$flag instanceof FlagInterface || !in_array($flag->id(), ReportScope::FLAGS, TRUE)) {
      return AccessResult::allowed()->addCacheContexts(['route']);
    }
    $item = $this->entities->getStorage($flag->getFlaggableEntityTypeId())->load((int) $match->getRawParameter('entity_id'));
    if (!$item instanceof EntityInterface) {
      return AccessResult::forbidden()->setCacheMaxAge(0);
    }
    $view = $item->access('view', $account, TRUE);
    return AccessResult::allowedIf($view->isAllowed())->addCacheableDependency($view)->addCacheContexts(['user', 'route']);
  }

}
