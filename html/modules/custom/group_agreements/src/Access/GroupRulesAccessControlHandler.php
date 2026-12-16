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
use Drupal\group_agreements\Entity\GroupRules;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Who may view a revision of a group's rules.
 *
 * Viewing follows whether the viewer may read the group's rules. Nobody
 * updates or deletes a saved revision and nobody creates one through entity
 * access: the repository creates them, behind the publish page's own check.
 * The handler asks the rules scope only, so no site role and not account 1
 * has a way in that membership does not give.
 */
class GroupRulesAccessControlHandler extends EntityAccessControlHandler implements EntityHandlerInterface {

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
    $group = $entity instanceof GroupRules && $entity->getGroupId() !== NULL
      ? $this->entityTypeManager->getStorage('group')->load($entity->getGroupId())
      : NULL;
    if (!$group instanceof GroupInterface) {
      return AccessResult::forbidden()->addCacheContexts(['user'])->addCacheableDependency($entity);
    }
    $result = $this->scope->canRead($group, $account) ? AccessResult::allowed() : AccessResult::forbidden();
    return $result->addCacheContexts(['user'])->addCacheableDependency($group)->addCacheableDependency($entity);
  }

  /**
   * {@inheritdoc}
   */
  protected function checkCreateAccess(AccountInterface $account, array $context, $entity_bundle = NULL): AccessResultInterface {
    return AccessResult::forbidden()->addCacheContexts(['user']);
  }

}
