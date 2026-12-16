<?php

/**
 * @file
 * The cut walk's settings.local.php for its local throwaway site only.
 *
 * tests/walk/local.sh copies this into the container as
 * sites/default/settings.local.php (the image's settings.php includes it
 * last). It lets Drupal find the test-only fixture modules under each
 * module's tests/modules (chain reads answer from canned data, nothing is
 * sent) and switches on the a11y AI guard's deny, so no page asks an AI
 * provider. Never on a real site.
 */

$settings['extension_discovery_scan_tests'] = TRUE;
$settings['localnodes_a11y_ai_deny'] = TRUE;
