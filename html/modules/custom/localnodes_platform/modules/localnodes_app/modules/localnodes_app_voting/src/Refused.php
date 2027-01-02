<?php

declare(strict_types=1);

namespace Drupal\localnodes_app_voting;

/**
 * The site says no, with a reason the app has words for.
 */
final class Refused extends \RuntimeException {

  public function __construct(public readonly string $reason, public readonly int $status = 409, public readonly ?string $group = NULL) {
    parent::__construct($reason);
  }

}
