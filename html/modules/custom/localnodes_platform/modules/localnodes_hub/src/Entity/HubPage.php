<?php

declare(strict_types=1);

namespace Drupal\localnodes_hub\Entity;

use Drupal\Core\Entity\ContentEntityBase;
use Drupal\Core\Entity\EntityTypeInterface;
use Drupal\Core\Field\BaseFieldDefinition;

/**
 * The hub's copy of one page a community shares.
 *
 * Not a page of this site: nobody opens it here. Search results link to the
 * community's own page. It lives only as long as the community lists it.
 *
 * @ContentEntityType(
 *   id = "localnodes_hub_page",
 *   label = @Translation("Hub page"),
 *   base_table = "localnodes_hub_page",
 *   admin_permission = "administer site configuration",
 *   entity_keys = {
 *     "id" = "id",
 *     "uuid" = "uuid",
 *     "label" = "title",
 *   },
 * )
 */
final class HubPage extends ContentEntityBase {

  /**
   * {@inheritdoc}
   */
  public static function baseFieldDefinitions(EntityTypeInterface $entity_type): array {
    $fields = parent::baseFieldDefinitions($entity_type);
    $strings = [
      'site' => 'The host the page came from',
      'community' => 'The name of the community',
      'remote_id' => 'The id of the page on its own site',
      'version' => 'The version that was read',
      'title' => 'Title',
      'license' => 'The licence of a page brought in from elsewhere',
      'credit' => 'Whom that page credits',
    ];
    foreach ($strings as $name => $label) {
      $fields[$name] = BaseFieldDefinition::create('string')->setLabel($label)->setSetting('max_length', 255);
    }
    foreach (['url' => 'The address of the page', 'source_url' => 'Where it was brought in from'] as $name => $label) {
      $fields[$name] = BaseFieldDefinition::create('uri')->setLabel($label);
    }
    $fields['text'] = BaseFieldDefinition::create('string_long')->setLabel('The words of the page');
    return $fields;
  }

}
