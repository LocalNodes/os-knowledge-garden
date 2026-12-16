<?php

declare(strict_types=1);

namespace Drupal\group_agreements\Entity;

use Drupal\Core\Entity\ContentEntityTypeInterface;
use Drupal\Core\Entity\Sql\SqlContentEntityStorageSchema;

/**
 * Table keys for the rules acceptances.
 *
 * One member has one acceptance of one revision: the table refuses a second
 * row with the same revision and member, so two requests at once cannot
 * leave two.
 */
class RulesAcceptanceStorageSchema extends SqlContentEntityStorageSchema {

  /**
   * {@inheritdoc}
   */
  protected function getEntitySchema(ContentEntityTypeInterface $entity_type, $reset = FALSE) {
    $schema = parent::getEntitySchema($entity_type, $reset);
    $base_table = $this->storage->getBaseTable();
    if ($base_table && isset($schema[$base_table])) {
      $schema[$base_table]['unique keys'] = ($schema[$base_table]['unique keys'] ?? []) + [
        'group_agreements_acceptance__rules_uid' => ['rules', 'uid'],
      ];
    }
    return $schema;
  }

}
