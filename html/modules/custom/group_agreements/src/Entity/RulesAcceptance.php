<?php

declare(strict_types=1);

namespace Drupal\group_agreements\Entity;

use Drupal\Core\Entity\ContentEntityBase;
use Drupal\Core\Entity\EntityStorageInterface;
use Drupal\Core\Entity\EntityTypeInterface;
use Drupal\Core\Field\BaseFieldDefinition;
use Drupal\user\EntityOwnerInterface;
use Drupal\user\EntityOwnerTrait;

/**
 * One member's acceptance of one named revision of a group's rules.
 *
 * It holds the group, the member's own account, the exact revision and the
 * time. Earlier acceptances stay when a member accepts a later revision.
 *
 * @ContentEntityType(
 *   id = "group_agreements_acceptance",
 *   label = @Translation("Rules acceptance"),
 *   label_collection = @Translation("Rules acceptances"),
 *   label_singular = @Translation("rules acceptance"),
 *   label_plural = @Translation("rules acceptances"),
 *   handlers = {
 *     "access" = "Drupal\group_agreements\Access\RulesAcceptanceAccessControlHandler",
 *     "storage_schema" = "Drupal\group_agreements\Entity\RulesAcceptanceStorageSchema",
 *   },
 *   base_table = "group_agreements_acceptance",
 *   entity_keys = {
 *     "id" = "id",
 *     "uuid" = "uuid",
 *     "owner" = "uid",
 *   },
 * )
 */
class RulesAcceptance extends ContentEntityBase implements EntityOwnerInterface {

  use EntityOwnerTrait;

  /**
   * The base fields that never change once the acceptance is saved.
   */
  private const RECORDED_FIELDS = ['gid', 'uid', 'rules', 'created'];

  /**
   * {@inheritdoc}
   *
   * A saved acceptance is never changed: a member accepting later rules
   * makes a new acceptance and the earlier one stays.
   */
  public function preSave(EntityStorageInterface $storage): void {
    if (!$this->isNew()) {
      $original = $this->original ?? $storage->loadUnchanged($this->id());
      foreach (self::RECORDED_FIELDS as $field) {
        if ($original === NULL || !$this->get($field)->equals($original->get($field))) {
          throw new \LogicException(sprintf('A saved rules acceptance cannot be changed (%s).', $field));
        }
      }
    }
    parent::preSave($storage);
  }

  /**
   * The id of the group the accepted rules belong to.
   */
  public function getGroupId(): ?int {
    $gid = $this->get('gid')->target_id;
    return $gid === NULL ? NULL : (int) $gid;
  }

  /**
   * The id of the accepted revision.
   */
  public function getRulesId(): ?int {
    $id = $this->get('rules')->target_id;
    return $id === NULL ? NULL : (int) $id;
  }

  /**
   * When the member accepted, as a timestamp.
   */
  public function getCreatedTime(): int {
    return (int) $this->get('created')->value;
  }

  /**
   * {@inheritdoc}
   */
  public static function baseFieldDefinitions(EntityTypeInterface $entity_type): array {
    $fields = parent::baseFieldDefinitions($entity_type);
    $fields += static::ownerBaseFieldDefinitions($entity_type);

    $fields['uid']
      ->setLabel(t('Member'));

    $fields['gid'] = BaseFieldDefinition::create('entity_reference')
      ->setLabel(t('Group'))
      ->setSetting('target_type', 'group')
      ->setRequired(TRUE);

    $fields['rules'] = BaseFieldDefinition::create('entity_reference')
      ->setLabel(t('Rules'))
      ->setSetting('target_type', 'group_agreements_rules')
      ->setRequired(TRUE);

    $fields['created'] = BaseFieldDefinition::create('created')
      ->setLabel(t('Accepted'));

    return $fields;
  }

}
