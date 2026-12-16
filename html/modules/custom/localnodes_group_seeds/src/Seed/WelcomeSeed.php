<?php

declare(strict_types=1);

namespace Drupal\localnodes_group_seeds\Seed;

use Drupal\Component\Uuid\UuidInterface;
use Drupal\Core\Config\ConfigFactoryInterface;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\KeyValueStore\KeyValueFactoryInterface;
use Drupal\Core\KeyValueStore\KeyValueStoreInterface;
use Drupal\group\Entity\GroupInterface;
use Drupal\localnodes_group_seeds\GroupSeedInterface;
use Drupal\node\NodeInterface;
use Drupal\social_group_flexible_group\FlexibleGroupContentVisibilityUpdate;

/**
 * The welcome discussion every new group starts with.
 *
 * It is one published topic in the group, the first one. It is credited to the
 * group's owner when that is a real person, and to nobody otherwise. Inside a
 * members-only group, or a group that allows no visibility option, it can be
 * seen by members only.
 */
final class WelcomeSeed implements GroupSeedInterface {

  /**
   * The topic's title.
   */
  public const TITLE = 'Say Hello';

  /**
   * The topic's body, as plain text.
   */
  public const BODY = 'Welcome to the group. Reply here to say hello and, if you like, tell us what brought you.';

  /**
   * The note kept between saving the topic and writing the seed down.
   */
  private KeyValueStoreInterface $store;

  /**
   * Constructs the welcome seed.
   */
  public function __construct(
    private readonly EntityTypeManagerInterface $entityTypeManager,
    private readonly ConfigFactoryInterface $configFactory,
    KeyValueFactoryInterface $keyValueFactory,
    private readonly UuidInterface $uuid,
  ) {
    $this->store = $keyValueFactory->get('localnodes_group_seeds');
  }

  /**
   * {@inheritdoc}
   */
  public function id(): string {
    return 'welcome';
  }

  /**
   * {@inheritdoc}
   */
  public function seed(GroupInterface $group): void {
    $plugin = 'group_node:topic';
    if (!$group->getGroupType()->hasPlugin($plugin)) {
      return;
    }

    $storage = $this->entityTypeManager->getStorage('node');
    $pending_key = 'pending:' . $group->id() . ':welcome';

    // An earlier attempt may have saved the topic and stopped before it was
    // put in the group: find it again instead of making a second one.
    $node = NULL;
    $uuid = $this->store->get($pending_key);
    if (is_string($uuid) && $uuid !== '') {
      $found = $storage->loadByProperties(['uuid' => $uuid]);
      $node = $found ? reset($found) : NULL;
    }

    if (!$node instanceof NodeInterface) {
      // Everything that can fail is worked out before anything is written.
      $type = $this->topicType();
      $values = [
        'type' => 'topic',
        'title' => self::TITLE,
        'uid' => $this->authorId($group),
        'status' => NodeInterface::PUBLISHED,
        'body' => ['value' => self::BODY, 'format' => 'plain_text'],
        'field_content_visibility' => $this->visibility($group),
        'field_topic_type' => $type,
      ];
      $uuid = $this->uuid->generate();
      $this->store->set($pending_key, $uuid);
      $node = $storage->create(['uuid' => $uuid] + $values);
      $node->save();
    }

    if (!$group->getRelationshipsByEntity($node, $plugin)) {
      $group->addRelationship($node, $plugin);
    }
  }

  /**
   * The group's welcome, while it is still in the group.
   *
   * Nothing is checked about who may open it: a caller shows it only to
   * someone who passes the topic's own view access.
   *
   * @return \Drupal\node\NodeInterface|null
   *   The welcome topic, or NULL when there is none or it was deleted or taken
   *   out of the group.
   */
  public function welcomeFor(GroupInterface $group): ?NodeInterface {
    $uuid = $this->store->get('pending:' . $group->id() . ':welcome');
    if (!is_string($uuid) || $uuid === '') {
      return NULL;
    }
    $found = $this->entityTypeManager->getStorage('node')->loadByProperties(['uuid' => $uuid]);
    $node = $found ? reset($found) : NULL;
    if (!$node instanceof NodeInterface || !$group->getRelationshipsByEntity($node, 'group_node:topic')) {
      return NULL;
    }
    return $node;
  }

  /**
   * The author: the group's owner when that is a real person, else nobody.
   *
   * Account 1 is the site's own account and is never credited with a welcome.
   */
  private function authorId(GroupInterface $group): int {
    $owner = $group->getOwner();
    if ($owner === NULL || $owner->isAnonymous() || (int) $owner->id() === 1) {
      return 0;
    }
    return (int) $owner->id();
  }

  /**
   * Who may see the welcome: the group's own rule, closed when in doubt.
   */
  private function visibility(GroupInterface $group): string {
    if ($group->hasField('field_flexible_group_visibility') && $group->get('field_flexible_group_visibility')->value === 'members') {
      return 'group';
    }

    $rows = [];
    $options = social_group_get_allowed_visibility_options_per_group_type($group->bundle(), NULL, NULL, $group);
    foreach ($options as $option => $allowed) {
      if ($allowed) {
        $rows[] = ['value' => (string) $option];
      }
    }
    if (!$rows) {
      return 'group';
    }

    $default = (string) $this->configFactory->get('entity_access_by_field.settings')->get('default_visibility');
    $visibility = (string) FlexibleGroupContentVisibilityUpdate::calculateVisibility($default, $rows);
    // The stock rule answers an empty string when it cannot choose.
    return in_array($visibility, array_column($rows, 'value'), TRUE) ? $visibility : 'group';
  }

  /**
   * The topic type id: the one named News, else the first one.
   *
   * @throws \RuntimeException
   *   When the site has no topic type at all.
   */
  private function topicType(): int {
    $terms = $this->entityTypeManager->getStorage('taxonomy_term')->loadByProperties(['vid' => 'topic_types']);
    $first = NULL;
    foreach ($terms as $term) {
      $id = (int) $term->id();
      if (mb_strtolower(trim((string) $term->label())) === 'news') {
        return $id;
      }
      $first = $first === NULL ? $id : min($first, $id);
    }
    if ($first === NULL) {
      throw new \RuntimeException('No topic type is available for the welcome.');
    }
    return $first;
  }

}
