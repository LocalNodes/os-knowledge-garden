<?php

declare(strict_types=1);

namespace Drupal\group_agreements\Access;

use Drupal\Core\Access\AccessResult;
use Drupal\Core\Access\AccessResultInterface;
use Drupal\Core\Entity\EntityAccessControlHandler;
use Drupal\Core\Entity\EntityHandlerInterface;
use Drupal\Core\Entity\EntityInterface;
use Drupal\Core\Entity\EntityTypeInterface;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Session\AccountInterface;
use Drupal\group\Entity\GroupInterface;
use Drupal\group_agreements\Entity\RulesAcceptance;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Who may view one member's acceptance of a revision.
 *
 * The member who accepted, while they may read the group's rules, and an
 * organiser of the group the acceptance belongs to (membership first, then the
 * group permission, through the scope service). Another member, an organiser
 * of another group, a visitor, a site manager outside the group and account 1
 * get nothing. Nobody updates or deletes a saved acceptance and nobody creates
 * one through entity access: the repository saves it for the member's own
 * submit.
 */
class RulesAcceptanceAccessControlHandler extends EntityAccessControlHandler implements EntityHandlerInterface {

  public function __construct(
    EntityTypeInterface $entity_type,
    protected GroupRulesScope $scope,
    protected EntityTypeManagerInterface $entityTypeManager,
  ) {
    parent::__construct($entity_type);
  }

  /**
   * {@inheritdoc}
   */
  public static function createInstance(ContainerInterface $container, EntityTypeInterface $entity_type): static {
    return new static(
      $entity_type,
      $container->get('group_agreements.scope'),
      $container->get('entity_type.manager'),
    );
  }

  /**
   * {@inheritdoc}
   */
  protected function checkAccess(EntityInterface $entity, $operation, AccountInterface $account): AccessResultInterface {
    if ($operation !== 'view' && $operation !== 'view label') {
      return AccessResult::forbidden()->addCacheContexts(['user']);
    }
    $group = $entity instanceof RulesAcceptance && $entity->getGroupId() !== NULL
      ? $this->entityTypeManager->getStorage('group')->load($entity->getGroupId())
      : NULL;
    if (!$group instanceof GroupInterface) {
      return AccessResult::forbidden()->addCacheContexts(['user'])->addCacheableDependency($entity);
    }
    $own = $account->isAuthenticated() && (int) $entity->getOwnerId() === (int) $account->id();
    $allowed = ($own && $this->scope->canRead($group, $account))
      || $this->scope->canListAcceptances($group, $account);
    $result = $allowed ? AccessResult::allowed() : AccessResult::forbidden();
    return $result->addCacheContexts(['user'])->addCacheableDependency($group)->addCacheableDependency($entity);
  }

  /**
   * {@inheritdoc}
   */
  protected function checkCreateAccess(AccountInterface $account, array $context, $entity_bundle = NULL): AccessResultInterface {
    return AccessResult::forbidden()->addCacheContexts(['user']);
  }

}
