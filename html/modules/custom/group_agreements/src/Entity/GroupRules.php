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
 * One named revision of a group's rules.
 *
 * Base fields only: the schema installs with the module, there are no
 * bundles, forms or Field UI. A group changes its rules by publishing a new
 * revision, never by editing a saved one. The group is held by id, because a
 * revision is a record about the group, not content shown inside it.
 *
 * @ContentEntityType(
 *   id = "group_agreements_rules",
 *   label = @Translation("Group rules"),
 *   label_collection = @Translation("Group rules"),
 *   label_singular = @Translation("group rules"),
 *   label_plural = @Translation("group rules"),
 *   handlers = {
 *     "access" = "Drupal\group_agreements\Access\GroupRulesAccessControlHandler",
 *     "storage_schema" = "Drupal\group_agreements\Entity\GroupRulesStorageSchema",
 *   },
 *   base_table = "group_agreements_rules",
 *   entity_keys = {
 *     "id" = "id",
 *     "uuid" = "uuid",
 *     "owner" = "uid",
 *     "label" = "name",
 *   },
 * )
 */
class GroupRules extends ContentEntityBase implements EntityOwnerInterface {

  use EntityOwnerTrait;

  /**
   * The base fields that never change once the revision is saved.
   */
  private const RECORDED_FIELDS = ['gid', 'name', 'body', 'agreement_note', 'change_summary', 'uid', 'created'];

  /**
   * {@inheritdoc}
   *
   * A saved revision is never changed in place: a change is a new revision.
   */
  public function preSave(EntityStorageInterface $storage): void {
    if (!$this->isNew()) {
      $original = $this->original ?? $storage->loadUnchanged($this->id());
      foreach (self::RECORDED_FIELDS as $field) {
        if ($original === NULL || !$this->get($field)->equals($original->get($field))) {
          throw new \LogicException(sprintf('A saved group rules revision cannot be changed (%s).', $field));
        }
      }
    }
    parent::preSave($storage);
  }

  /**
   * The id of the group these rules belong to.
   */
  public function getGroupId(): ?int {
    $gid = $this->get('gid')->target_id;
    return $gid === NULL ? NULL : (int) $gid;
  }

  /**
   * The name of this revision.
   */
  public function getName(): string {
    return (string) $this->get('name')->value;
  }

  /**
   * The rules text: plain text with blank lines between paragraphs.
   */
  public function getBody(): string {
    return (string) $this->get('body')->value;
  }

  /**
   * How the group agreed these rules.
   */
  public function getAgreementNote(): string {
    return (string) $this->get('agreement_note')->value;
  }

  /**
   * What changed since the earlier revision, when it was given.
   */
  public function getChangeSummary(): ?string {
    $value = $this->get('change_summary')->value;
    return $value === NULL || $value === '' ? NULL : (string) $value;
  }

  /**
   * When this revision was published, as a timestamp.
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
      ->setLabel(t('Published by'));

    $fields['gid'] = BaseFieldDefinition::create('entity_reference')
      ->setLabel(t('Group'))
      ->setSetting('target_type', 'group')
      ->setRequired(TRUE);

    $fields['name'] = BaseFieldDefinition::create('string')
      ->setLabel(t('Rules name'))
      ->setSetting('max_length', 255)
      ->setRequired(TRUE);

    $fields['body'] = BaseFieldDefinition::create('string_long')
      ->setLabel(t('Rules'))
      ->setRequired(TRUE);

    $fields['agreement_note'] = BaseFieldDefinition::create('string')
      ->setLabel(t('How the group agreed'))
      ->setSetting('max_length', 255)
      ->setRequired(TRUE);

    $fields['change_summary'] = BaseFieldDefinition::create('string')
      ->setLabel(t('What changed'))
      ->setSetting('max_length', 255);

    $fields['created'] = BaseFieldDefinition::create('created')
      ->setLabel(t('Published'));

    return $fields;
  }

}
