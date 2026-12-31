<?php

/**
 * @file
 * Settings for the sites that PHPUnit's browser tests build. Nothing else.
 *
 * Core copies this file into each test site (FunctionalTestSetupTrait) and
 * includes it there. A real site never reads it.
 */

// A request can go on working after it has answered: the platform indexes new
// content for search at that point. A test that ends meanwhile deletes its site
// under that request, which then logs an error into the folder being deleted,
// and the test goes red with "rmdir(...): Directory not empty". So each request
// a test makes waits until that work is done. Core's own setting for this is
// written as off for every test site, after its services file is read, so it is
// switched on in a file that is read later.
$settings['container_yamls'][] = dirname(DRUPAL_ROOT) . '/tests/phpunit/wait-terminate.services.yml';
