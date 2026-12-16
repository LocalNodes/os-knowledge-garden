<?php

declare(strict_types=1);

namespace Drupal\group_agreements\Entity;

use Drupal\Core\Entity\ContentEntityTypeInterface;
use Drupal\Core\Entity\Sql\SqlContentEntityStorageSchema;

/**
 * Table keys for the rules revisions.
 *
 * A revision name is used once in a group: the table refuses a second row
 * with the same group and name, whatever the code that saves it checked.
 */
class GroupRulesStorageSchema extends SqlContentEntityStorageSchema {

  /**
   * {@inheritdoc}
   */
  protected function getEntitySchema(ContentEntityTypeInterface $entity_type, $reset = FALSE) {
    $schema = parent::getEntitySchema($entity_type, $reset);
    $base_table = $this->storage->getBaseTable();
    if ($base_table && isset($schema[$base_table])) {
      $schema[$base_table]['unique keys'] = ($schema[$base_table]['unique keys'] ?? []) + [
        'group_agreements_rules__gid_name' => ['gid', 'name'],
      ];
    }
    return $schema;
  }

}
