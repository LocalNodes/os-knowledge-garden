<?php

declare(strict_types=1);

namespace Drupal\localnodes_app\Event;

/**
 * The event no longer allows what the person asked for, such as a full event.
 */
final class SignupConflict extends \RuntimeException {}
