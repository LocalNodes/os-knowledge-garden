<?php

declare(strict_types=1);

namespace Drupal\localnodes_group_seeds;

use Drupal\group\Entity\GroupInterface;

/**
 * One piece of starting content for a new group.
 *
 * A service that implements this and carries the localnodes_group_seed tag is
 * run once for every new group.
 */
interface GroupSeedInterface {

  /**
   * A stable machine name for this piece of content.
   *
   * It is part of the "already done" record, so it must never change.
   */
  public function id(): string;

  /**
   * Adds this piece of content to the group.
   *
   * @throws \Throwable
   *   When the content cannot be made. The seeder logs it and tries again the
   *   next time it is called for the group.
   */
  public function seed(GroupInterface $group): void;

}
