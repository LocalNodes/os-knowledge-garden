<?php

declare(strict_types=1);

namespace Drupal\localnodes_app;

use Drupal\Component\Serialization\Json;
use Drupal\Core\Entity\EntityInterface;
use Drupal\Core\Entity\EntityTypeManagerInterface;

/**
 * Reads long lists a page at a time, keeping to what the person may see.
 *
 * Each stream is one sorted query. Every item is checked before it counts, and
 * reading goes on until the page is full, so what is left out shows nowhere:
 * not as a gap, a short page or a number in the cursor. The cursor is the
 * place of the last item shown.
 */
final class Pages {

  public const SIZE = 20;

  private const BATCH = 50;

  public function __construct(
    private readonly EntityTypeManagerInterface $entities,
  ) {}

  /**
   * One page out of one or more streams, merged.
   *
   * @param array $streams
   *   By name: type (entity type), sort and id (fields), query (narrows
   *   the query), keep (whether the person gets this item), and checked: FALSE
   *   for a type whose queries know nothing of access.
   * @param string $direction
   *   ASC or DESC.
   * @param string|null $after
   *   The cursor, or NULL for the first page.
   * @param callable $view
   *   Turns the stream's name and the entity into the item.
   *
   * @return array
   *   The items, and next: a cursor or NULL.
   *
   * @throws \Drupal\localnodes_app\InvalidInput
   */
  public function page(array $streams, string $direction, ?string $after, callable $view): array {
    ksort($streams);
    $place = $after === NULL ? NULL : $this->place($after, array_keys($streams));
    $sign = $direction === 'DESC' ? -1 : 1;
    $open = [];
    foreach ($streams as $name => $stream) {
      $open[$name] = $this->read($name, $stream, $direction, $place);
    }
    $items = [];
    $last = NULL;
    while ($open = array_filter($open, static fn (\Generator $some): bool => $some->valid())) {
      if (count($items) === self::SIZE) {
        return ['items' => $items, 'next' => $last];
      }
      $first = NULL;
      foreach ($open as $name => $some) {
        // Streams keep their order at the same moment, as read() expects.
        if ($first === NULL || $sign * ($some->key() <=> $open[$first]->key()) < 0) {
          $first = $name;
        }
      }
      $entity = $open[$first]->current();
      $last = rtrim(strtr(base64_encode(Json::encode([$open[$first]->key(), $first, (int) $entity->id()])), '+/', '-_'), '=');
      $items[] = $view($first, $entity);
      $open[$first]->next();
    }
    return ['items' => $items, 'next' => NULL];
  }

  /**
   * The stream's items after the place, by their sort value.
   */
  private function read(string $name, array $stream, string $direction, ?array $place): \Generator {
    $storage = $this->entities->getStorage($stream['type']);
    $beyond = $direction === 'DESC' ? '<' : '>';
    do {
      $query = $storage->getQuery()->accessCheck($stream['checked'] ?? TRUE);
      $stream['query']($query);
      if ($place) {
        [$value, $at, $id] = $place;
        if ($name === $at) {
          $query->condition($query->orConditionGroup()
            ->condition($stream['sort'], $value, $beyond)
            ->condition($query->andConditionGroup()
              ->condition($stream['sort'], $value)
              ->condition($stream['id'], $id, $beyond)));
        }
        else {
          $query->condition($stream['sort'], $value, $name > $at ? "$beyond=" : $beyond);
        }
      }
      $ids = $query->sort($stream['sort'], $direction)->sort($stream['id'], $direction)->range(0, self::BATCH)->execute();
      foreach ($storage->loadMultiple($ids) as $entity) {
        $value = $this->value($entity, $stream['sort']);
        $place = [$value, $name, (int) $entity->id()];
        if ($stream['keep']($entity)) {
          yield $value => $entity;
        }
      }
    } while (count($ids) === self::BATCH);
  }

  private function value(EntityInterface $entity, string $field): string|int {
    $value = $entity->get($field)->value;
    return in_array($field, ['created', 'changed'], TRUE) ? (int) $value : (string) $value;
  }

  /**
   * Reads a cursor back: the sort value, the stream and the id.
   */
  private function place(string $after, array $names): array {
    $place = Json::decode((string) base64_decode(strtr($after, '-_', '+/'), TRUE));
    if (!is_array($place) || !array_is_list($place) || count($place) !== 3
      || !(is_string($place[0]) || is_int($place[0])) || !in_array($place[1], $names, TRUE) || !is_int($place[2])) {
      throw new InvalidInput('after', 'Start again from the top of the list.');
    }
    return $place;
  }

}
