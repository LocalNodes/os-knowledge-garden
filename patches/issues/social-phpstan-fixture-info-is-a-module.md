Status: draft, not posted. Nothing is sent without approval.

Attach `patches/social-phpstan-fixture-info-is-a-module.patch` from our repository.

# The phpstan test fixture's info.yml stops Drupal when test folders are scanned

## Issue Metadata

- **Title:** The phpstan test fixture's info.yml stops Drupal when test folders are scanned
- **Project:** Open Social (goalgorilla/open_social, drupal/social)
- **Version:** 17.0.x (seen on 17.0.0)
- **Component:** Code (tests)
- **Category:** Bug report

## Problem/Motivation

`tests/phpstan/data/private_function_example/private_function_example.info.yml` holds only a comment. Drupal's extension discovery reads every `*.info.yml` it finds, and with test folders included it finds this one. That happens during PHPUnit runs, and on any site that sets `$settings['extension_discovery_scan_tests'] = TRUE`. The info parser then throws `Missing required keys (type, name)`, and every request and every test bootstrap stops.

## Steps to reproduce

1. Install Open Social 17.0.0 with `$settings['extension_discovery_scan_tests'] = TRUE` in settings.php, or run any Kernel test of a module in the same code base.
2. Drupal throws `InfoParserException: Missing required keys (type, name) in .../private_function_example.info.yml`.

## Proposed resolution

Make the fixture a valid hidden module: `name`, `type: module`, `core_version_requirement` and `hidden: true`. It stays out of the UI, phpstan still finds it, and discovery accepts it. Another way would be renaming the file so discovery skips it, if phpstan does not need the `.info.yml` name.

## Remaining tasks

Review the patch.

## User interface changes

None.

## API changes

None.

## Data model changes

None.
