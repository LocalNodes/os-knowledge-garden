<?php

declare(strict_types=1);

namespace Drupal\localnodes_platform;

use Drupal\Component\Utility\Html;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Render\RendererInterface;
use Drupal\Core\Session\AccountSwitcherInterface;
use Drupal\Core\Session\AnonymousUserSession;
use Drupal\group\Entity\GroupInterface;
use Drupal\node\NodeInterface;

/**
 * The pages this community shares with others, as the hub reads them.
 *
 * Only what somebody who is not signed in can already read. On a site anyone
 * can see that is its public pages; on a members' site only the ones in its
 * shared library. Each page is asked about anew as a visitor, so one that is
 * deleted or closed is gone from the list at once. Nothing here comes from the
 * search index, which holds private pages too.
 *
 * Names no person: no author, and no one a page mentions.
 */
final class SharedPages {

  public const KINDS = ['topic', 'page', 'book'];

  public const BATCH = 100;

  /**
   * What the answers depend on.
   */
  public const CACHE_TAGS = [
    'node_list', 'group_list', 'group_content_list', 'taxonomy_term_list',
    'config:localnodes_platform.settings', 'config:entity_access_by_field.settings',
    'config:system.site', 'config:user.role.anonymous', 'config:filter_format_list', 'config:group_role_list',
  ];

  public function __construct(
    private readonly EntityTypeManagerInterface $entityTypeManager,
    private readonly AccountSwitcherInterface $accountSwitcher,
    private readonly RendererInterface $renderer,
    private readonly SiteSharing $sharing,
    private readonly SharedLibrary $library,
  ) {}

  /**
   * One batch of the list, in the order the pages were made.
   *
   * @param int $after
   *   Where the last batch ended; 0 to start.
   *
   * @return array{pages: array, next: int|null}
   *   The pages, and where to go on; NULL at the end.
   */
  public function batch(int $after = 0): array {
    $query = $this->entityTypeManager->getStorage('node')->getQuery()
      // Each page is checked as a visitor below.
      ->accessCheck(FALSE)
      ->condition('type', self::KINDS, 'IN')
      ->condition('status', 1)
      ->condition('field_content_visibility', 'public')
      ->condition('nid', $after, '>')
      ->sort('nid')
      ->range(0, self::BATCH);
    if ($this->library->isUsed()) {
      $ids = $this->libraryIds();
      if (!$ids) {
        return ['pages' => [], 'next' => NULL];
      }
      $query->condition('nid', $ids, 'IN');
    }
    $ids = array_values($query->execute());
    $pages = [];
    foreach ($this->entityTypeManager->getStorage('node')->loadMultiple($ids) as $node) {
      if ($this->isShared($node)) {
        $pages[] = $this->summary($node);
      }
    }
    return ['pages' => $pages, 'next' => count($ids) === self::BATCH ? (int) end($ids) : NULL];
  }

  /**
   * One shared page with its text, or NULL when it is not shared.
   */
  public function page(string $uuid): ?array {
    $found = $this->entityTypeManager->getStorage('node')->loadByProperties(['uuid' => $uuid]);
    $node = $found ? reset($found) : NULL;
    return $node && $this->isShared($node) ? $this->summary($node) + ['text' => $this->text($node)] : NULL;
  }

  /**
   * Whether anyone may read the page and the community shares it.
   */
  public function isShared(NodeInterface $node): bool {
    if (!$this->sharing->choices()['listed'] || !in_array($node->bundle(), self::KINDS, TRUE) || !$node->isPublished()
      || !$node->hasField('field_content_visibility') || $node->get('field_content_visibility')->value !== 'public'
      // Every site has the same guide.
      || SiteGuide::isGuide($node)) {
      return FALSE;
    }
    $visitor = new AnonymousUserSession();
    if (!$node->access('view', $visitor)) {
      return FALSE;
    }
    // Drupal lets a visitor read a public page inside a members' group, so the
    // groups are asked as well.
    $in_library = FALSE;
    foreach ($this->entityTypeManager->getStorage('group_content')->loadByEntity($node) as $relationship) {
      // Loaded anew: a relationship keeps the group as it was when first asked.
      $group = $this->entityTypeManager->getStorage('group')->load($relationship->getGroupId());
      if (!$group instanceof GroupInterface || !$group->isPublished() || !$group->hasField('field_flexible_group_visibility')
        || $group->get('field_flexible_group_visibility')->value !== 'public' || !$group->access('view', $visitor)) {
        return FALSE;
      }
      $in_library = $in_library || $group->uuid() === SharedLibrary::GROUP_UUID;
    }
    return $in_library || !$this->library->isUsed();
  }

  /**
   * What the list says about a page.
   */
  private function summary(NodeInterface $node): array {
    $summary = [
      'id' => $node->uuid(),
      'kind' => $node->bundle(),
      'title' => (string) $node->label(),
      'url' => $node->toUrl('canonical', ['absolute' => TRUE])->toString(TRUE)->getGeneratedUrl(),
      // Changes whenever the text may have.
      'version' => $node->getRevisionId() . '-' . $node->getChangedTime(),
      'changed' => gmdate('Y-m-d\TH:i:s\Z', (int) $node->getChangedTime()),
    ];
    // Where a page brought in from elsewhere came from, and its licence.
    if ($node->hasField('field_source_url') && !$node->get('field_source_url')->isEmpty()) {
      $summary['source'] = [
        'url' => (string) $node->get('field_source_url')->uri,
        'license' => $node->hasField('field_source_license') ? $node->get('field_source_license')->value : NULL,
        'credit' => $node->hasField('field_source_attribution') ? $node->get('field_source_attribution')->value : NULL,
      ];
    }
    return $summary;
  }

  /**
   * The page's words, as a visitor is shown them, without markup.
   */
  private function text(NodeInterface $node): string {
    $body = $node->hasField('body') ? $node->get('body')->first() : NULL;
    if (!$body) {
      return '';
    }
    $build = [
      '#type' => 'processed_text',
      '#text' => SharedLibrary::withoutMentions((string) $body->value, ''),
      '#format' => $body->format,
      '#langcode' => $node->language()->getId(),
    ];
    $this->accountSwitcher->switchTo(new AnonymousUserSession());
    try {
      $html = (string) $this->renderer->renderInIsolation($build);
    }
    finally {
      $this->accountSwitcher->switchBack();
    }
    $html = (string) preg_replace('~<(script|style)\b.*?</\1>~is', '', $html);
    $html = (string) preg_replace('~<(?:br|/p|/h[1-6]|/li|/tr|/blockquote|/div|/pre|/figcaption)\b[^>]*>~i', "$0\n", $html);
    $text = Html::decodeEntities(strip_tags($html));
    $text = (string) preg_replace(['/[^\S\n]+/u', '/ ?\n ?/u', '/\n{3,}/u'], [' ', "\n", "\n\n"], $text);
    return trim($text);
  }

  /**
   * The pages in the library.
   *
   * @return int[]
   *   Their node ids.
   */
  private function libraryIds(): array {
    $library = $this->library->group();
    if (!$library) {
      return [];
    }
    $ids = [];
    foreach ($library->getRelationships() as $relationship) {
      if (str_starts_with($relationship->getPluginId(), 'group_node:')) {
        $ids[] = (int) $relationship->getEntityId();
      }
    }
    return $ids;
  }

}
