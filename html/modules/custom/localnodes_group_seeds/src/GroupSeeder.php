<?php

declare(strict_types=1);

namespace Drupal\localnodes_group_seeds;

use Drupal\Core\KeyValueStore\KeyValueFactoryInterface;
use Drupal\Core\KeyValueStore\KeyValueStoreInterface;
use Drupal\group\Entity\GroupInterface;
use Psr\Log\LoggerInterface;

/**
 * Runs every tagged seed once for a group.
 *
 * A seed that has run for a group is written down, so calling this again for
 * the same group adds nothing, even if the content was deleted meanwhile. A
 * seed that fails is logged with one fixed line and not written down, so a
 * later call can try again; the failure never reaches the group's own save.
 *
 * A failure is also marked, and a group that is saved later gets that seed
 * tried again, at most three times and never in the request that failed. A
 * group with no mark is never seeded by being saved.
 */
final class GroupSeeder {

  /**
   * How many times a failed seed is tried again by a later save of the group.
   */
  private const MAX_RETRIES = 3;

  /**
   * The shared library's fixed uuid (SharedLibrary::GROUP_UUID).
   *
   * Anyone may read what is in that group, and a person puts each page there,
   * so it starts empty. Written out here because this module also runs on
   * sites without localnodes_platform; a test keeps the two the same.
   */
  private const SHARED_LIBRARY = '5d0c3c52-6b1e-4f0b-9a53-0f6d1b7e2a94';

  /**
   * The seeds, in the order they were added.
   *
   * @var \Drupal\localnodes_group_seeds\GroupSeedInterface[]
   */
  private array $seeds = [];

  /**
   * The record of finished seeds.
   */
  private KeyValueStoreInterface $store;

  /**
   * Constructs the seeder.
   */
  public function __construct(KeyValueFactoryInterface $keyValueFactory, private readonly LoggerInterface $logger) {
    $this->store = $keyValueFactory->get('localnodes_group_seeds');
  }

  /**
   * Adds a seed; called once per tagged service by the service collector.
   */
  public function addSeed(GroupSeedInterface $seed): void {
    $this->seeds[] = $seed;
  }

  /**
   * Runs every seed that has not yet run for this group.
   */
  public function seedGroup(GroupInterface $group): void {
    if ($group->uuid() === self::SHARED_LIBRARY) {
      return;
    }
    $gid = (string) $group->id();
    foreach ($this->seeds as $seed) {
      if ($this->store->has($this->doneKey($gid, $seed))) {
        continue;
      }
      if ($this->runSeed($seed, $group, $gid)) {
        continue;
      }
      // Marked once, with no retry made yet, so a later save of the group can
      // try again; a mark that is already there keeps its count.
      $failed_key = $this->failedKey($gid, $seed);
      if (!$this->store->has($failed_key)) {
        $this->store->set($failed_key, 0);
      }
      $failed = &drupal_static('localnodes_group_seeds_failed', []);
      $failed[$gid] = TRUE;
    }
  }

  /**
   * Tries again each seed that failed earlier for this group.
   *
   * Only a seed that was marked as failed is run, so a group that was never
   * attempted is never seeded here. A seed is tried at most three times this
   * way, and not at all in a request that already had a failure for the group.
   */
  public function retryGroup(GroupInterface $group): void {
    $gid = (string) $group->id();
    $failed = &drupal_static('localnodes_group_seeds_failed', []);
    if (isset($failed[$gid])) {
      return;
    }
    foreach ($this->seeds as $seed) {
      $failed_key = $this->failedKey($gid, $seed);
      if ($this->store->has($this->doneKey($gid, $seed)) || !$this->store->has($failed_key)) {
        continue;
      }
      $tries = (int) $this->store->get($failed_key);
      if ($tries >= self::MAX_RETRIES) {
        continue;
      }
      $failed[$gid] = TRUE;
      $this->store->set($failed_key, $tries + 1);
      $this->runSeed($seed, $group, $gid);
    }
  }

  /**
   * Runs one seed; writes it down on success and logs one line on failure.
   *
   * @return bool
   *   TRUE when the seed ran.
   */
  private function runSeed(GroupSeedInterface $seed, GroupInterface $group, string $gid): bool {
    try {
      $seed->seed($group);
      $this->store->set($this->doneKey($gid, $seed), time());
      $this->store->delete($this->failedKey($gid, $seed));
      return TRUE;
    }
    catch (\Throwable) {
      // The message is left out on purpose: it can carry content. A seed
      // that failed is not written down, so a later call can add it.
      $this->logger->error('A seed (@seed) could not be added to group @gid.', [
        '@seed' => $seed->id(),
        '@gid' => $gid,
      ]);
      return FALSE;
    }
  }

  /**
   * The key that says a seed has run for a group.
   */
  private function doneKey(string $gid, GroupSeedInterface $seed): string {
    return 'done:' . $gid . ':' . $seed->id();
  }

  /**
   * The key that holds how many retries a failed seed has had.
   */
  private function failedKey(string $gid, GroupSeedInterface $seed): string {
    return 'failed:' . $gid . ':' . $seed->id();
  }

}
