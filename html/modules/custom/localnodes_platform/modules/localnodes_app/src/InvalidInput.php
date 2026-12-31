<?php

declare(strict_types=1);

namespace Drupal\localnodes_app;

/**
 * Something the app sent can't be used: which field, and what to say about it.
 */
final class InvalidInput extends \InvalidArgumentException {

  public function __construct(
    public readonly string $field,
    string $message,
  ) {
    parent::__construct($message);
  }

}
