<?php

declare(strict_types=1);

namespace Drupal\localnodes_hub;

use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\localnodes_hub\Entity\HubPage;

/**
 * Finds the shared pages that fit some words.
 */
final class HubSearch {

  public const LIMIT = 8;

  /**
   * The length of a passage, in characters.
   */
  public const PASSAGE = 700;

  /**
   * Words of a question that say nothing about its subject.
   */
  private const COMMON = [
    'a', 'about', 'an', 'and', 'any', 'are', 'as', 'at', 'be', 'been', 'but', 'by', 'can', 'could', 'did', 'do', 'does', 'for', 'from',
    'has', 'have', 'how', 'i', 'if', 'in', 'into', 'is', 'it', 'its', 'me', 'my', 'no', 'not', 'of', 'on', 'or', 'our', 'should', 'so',
    'that', 'the', 'their', 'them', 'there', 'these', 'they', 'this', 'to', 'us', 'was', 'we', 'were', 'what', 'when', 'where', 'which',
    'who', 'why', 'will', 'with', 'would', 'you', 'your',
  ];

  public function __construct(private readonly EntityTypeManagerInterface $entityTypeManager) {}

  /**
   * The pages that fit best, each with its community and a passage.
   *
   * @return array<int, array{community: string, site: string, title: string, url: string, passage: string, source: array|null}>
   *   Best first.
   */
  public function search(string $words): array {
    $terms = self::terms($words);
    $index = $this->entityTypeManager->getStorage('search_api_index')->load('localnodes_hub_pages');
    if (!$terms || !$index || !$index->status()) {
      return [];
    }
    $query = $index->query();
    $query->getParseMode()->setConjunction('OR');
    $query->keys(implode(' ', $terms))->range(0, self::LIMIT);
    $query->sort('search_api_relevance', 'DESC');
    $found = [];
    foreach ($query->execute()->getResultItems() as $item) {
      // A copy deleted since it was indexed has no entity.
      $page = $item->getOriginalObject()?->getValue();
      if ($page instanceof HubPage) {
        $found[] = [
          'community' => (string) $page->get('community')->value,
          'site' => (string) $page->get('site')->value,
          'title' => (string) $page->label(),
          'url' => (string) $page->get('url')->value,
          'passage' => self::passage((string) $page->get('text')->value, $terms),
          'source' => $page->get('source_url')->isEmpty() ? NULL : [
            'url' => (string) $page->get('source_url')->value,
            'license' => $page->get('license')->value,
            'credit' => $page->get('credit')->value,
          ],
        ];
      }
    }
    return $found;
  }

  /**
   * The words worth looking for.
   *
   * @return string[]
   *   In lower case, each once.
   */
  public static function terms(string $words): array {
    preg_match_all('/[\p{L}\p{N}]+/u', mb_strtolower($words), $found);
    return array_slice(array_values(array_unique(array_diff($found[0], self::COMMON))), 0, 24);
  }

  /**
   * The part of the text where most of the words are, in whole paragraphs.
   */
  public static function passage(string $text, array $terms): string {
    $paragraphs = array_values(array_filter(array_map('trim', explode("\n", $text)), static fn (string $part): bool => $part !== ''));
    $best = 0;
    $most = 0;
    foreach ($paragraphs as $i => $paragraph) {
      $lower = mb_strtolower($paragraph);
      $count = count(array_filter($terms, static fn (string $term): bool => str_contains($lower, $term)));
      if ($count > $most) {
        [$best, $most] = [$i, $count];
      }
    }
    $passage = '';
    foreach (array_slice($paragraphs, $best) as $paragraph) {
      if ($passage !== '' && mb_strlen($passage) + mb_strlen($paragraph) >= self::PASSAGE) {
        break;
      }
      $passage .= ($passage === '' ? '' : "\n") . $paragraph;
    }
    return mb_strlen($passage) > self::PASSAGE ? rtrim(mb_substr($passage, 0, self::PASSAGE - 1)) . '…' : $passage;
  }

}
