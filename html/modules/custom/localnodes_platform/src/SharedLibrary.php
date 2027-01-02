<?php

declare(strict_types=1);

namespace Drupal\localnodes_platform;

use Drupal\Core\Access\AccessResult;
use Drupal\Core\Access\AccessResultInterface;
use Drupal\Core\Cache\CacheableMetadata;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\KeyValueStore\KeyValueFactoryInterface;
use Drupal\Core\Session\AccountInterface;
use Drupal\Core\StringTranslation\StringTranslationTrait;
use Drupal\group\Entity\GroupInterface;
use Drupal\node\NodeInterface;

/**
 * The one public group where a members' community puts what it shares.
 *
 * A community that only its members can see may still be in the LocalNodes
 * hub. It shares copies, which a person puts here one by one; the pages they
 * were made from stay where they are. A community anyone can see needs no
 * library: its public pages are what it shares (see SharedPages).
 *
 * People are added to the group by its managers, so sharing is not something
 * every member can do from the start.
 */
final class SharedLibrary {

  use StringTranslationTrait;

  /**
   * The group's fixed uuid: a site has one library, whatever it is called.
   */
  public const GROUP_UUID = '5d0c3c52-6b1e-4f0b-9a53-0f6d1b7e2a94';

  /**
   * Which copy was made from which page, by node id. Never shown to visitors.
   */
  private const COPIES = 'localnodes_platform.shared_copies';

  /**
   * What a copy takes along, when the page has it.
   */
  private const FIELDS = [
    'field_topic_type', 'field_topic_image', 'field_files',
    'field_source_url', 'field_source_license', 'field_source_license_text', 'field_source_attribution',
  ];

  public function __construct(
    private readonly EntityTypeManagerInterface $entityTypeManager,
    private readonly KeyValueFactoryInterface $keyValue,
    private readonly SiteSharing $sharing,
  ) {}

  /**
   * Whether this site shares through a library.
   */
  public function isUsed(): bool {
    $choices = $this->sharing->choices();
    return $choices['listed'] && $choices['visibility'] === 'community';
  }

  /**
   * The library, or NULL when the site has none.
   */
  public function group(): ?GroupInterface {
    $found = $this->entityTypeManager->getStorage('group')->loadByProperties(['uuid' => self::GROUP_UUID]);
    return $found ? reset($found) : NULL;
  }

  /**
   * Makes the library where the site uses one and has none yet.
   *
   * A library that exists is left as its managers keep it.
   */
  public function ensure(AccountInterface $manager): void {
    if (!$this->isUsed() || $this->group()) {
      return;
    }
    $group = $this->entityTypeManager->getStorage('group')->create([
      'type' => 'flexible_group',
      'uuid' => self::GROUP_UUID,
      'label' => (string) $this->t('Shared library'),
      'uid' => $manager->id(),
    ]);
    $values = [
      'field_flexible_group_visibility' => 'public',
      'field_group_allowed_visibility' => ['public'],
      'field_group_allowed_join_method' => 'added',
      'field_group_posts_enabled' => 0,
      'field_group_description' => [
        'value' => '<p>' . $this->t('Pages we share with other communities. Anyone on the internet can read them.') . '</p>',
        'format' => 'basic_html',
      ],
    ];
    foreach ($values as $field => $value) {
      if ($group->hasField($field)) {
        $group->set($field, $value);
      }
    }
    $group->save();
    // The group type makes its creator a manager; this covers one that won't.
    if (!$group->getMember($manager)) {
      $group->addMember($this->entityTypeManager->getStorage('user')->load($manager->id()), ['group_roles' => ['flexible_group-group_manager']]);
    }
  }

  /**
   * Whether the person may put a copy of this page in the library.
   *
   * They must be able to change the page itself, and to add pages to the
   * library.
   */
  public function access(NodeInterface $node, AccountInterface $account): AccessResultInterface {
    $metadata = (new CacheableMetadata())
      ->setCacheContexts(['user.roles:authenticated'])
      ->setCacheTags(['config:localnodes_platform.settings', 'config:entity_access_by_field.settings', 'taxonomy_term_list'])
      ->addCacheableDependency($node);
    $no = static fn (): AccessResultInterface => AccessResult::forbidden()->addCacheableDependency($metadata);
    if ($account->isAnonymous() || $node->bundle() !== 'topic' || !$node->isPublished() || !$this->isUsed() || SiteGuide::isGuide($node)) {
      return $no();
    }
    $metadata->addCacheContexts(['user', 'user.permissions'])
      ->addCacheTags(['node_list', 'group_list', 'group_content_list', 'config:group_role_list']);
    $library = $this->group();
    if (!$library || !$library->hasPermission('create group_node:topic entity', $account) || $this->holds($library, $node)) {
      return $no();
    }
    if (!$node->access('view', $account) || !$node->access('update', $account)) {
      return $no();
    }
    $copy = $this->copyOf($node);
    return AccessResult::allowedIf(!$copy || $copy->access('update', $account))->addCacheableDependency($metadata);
  }

  /**
   * The copy made from this page earlier, while it is still in the library.
   */
  public function copyOf(NodeInterface $node): ?NodeInterface {
    $id = $this->keyValue->get(self::COPIES)->get((string) $node->id());
    $copy = $id ? $this->entityTypeManager->getStorage('node')->load($id) : NULL;
    $library = $this->group();
    return $copy instanceof NodeInterface && $library && $this->holds($library, $copy) ? $copy : NULL;
  }

  /**
   * Puts a copy of the page in the library, or brings its copy up to date.
   *
   * The caller has checked access().
   */
  public function share(NodeInterface $node, AccountInterface $account): NodeInterface {
    $library = $this->group() ?? throw new \LogicException('This site has no shared library.');
    $copy = $this->copyOf($node);
    $new = $copy === NULL;
    $copy ??= $this->entityTypeManager->getStorage('node')->create(['type' => 'topic', 'uid' => $account->id()]);
    $copy->setTitle($node->getTitle());
    $body = $node->get('body')->first()?->getValue() ?? [];
    foreach (['value', 'summary'] as $part) {
      if (isset($body[$part])) {
        // A mention would show another member's name to everyone.
        $body[$part] = self::withoutMentions($body[$part], (string) $this->t('a member'));
      }
    }
    $copy->set('body', $body ?: NULL);
    foreach (self::FIELDS as $field) {
      if ($node->hasField($field)) {
        $copy->set($field, $node->get($field)->getValue());
      }
    }
    $copy->set('field_content_visibility', 'public');
    $copy->setPublished();
    $copy->setNewRevision();
    $copy->setRevisionUserId((int) $account->id());
    $copy->save();
    if ($new) {
      try {
        $library->addRelationship($copy, 'group_node:topic');
      }
      catch (\Throwable $e) {
        // Outside the library it would be a public page nobody asked for.
        $copy->delete();
        throw $e;
      }
      $this->keyValue->get(self::COPIES)->set((string) $node->id(), (int) $copy->id());
    }
    return $copy;
  }

  /**
   * Takes the members a text mentions out of it.
   */
  public static function withoutMentions(string $text, string $instead): string {
    return (string) preg_replace('/\[~[^\]\s]+\]/u', $instead, $text);
  }

  /**
   * Whether the page is in the library.
   */
  private function holds(GroupInterface $library, NodeInterface $node): bool {
    return (bool) $library->getRelationshipsByEntity($node);
  }

}
