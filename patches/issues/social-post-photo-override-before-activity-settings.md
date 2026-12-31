Status: draft, not posted. Nothing is sent without approval.

Attach `patches/social-post-photo-override-before-activity-settings.patch` from our repository.

# The photo post override warns when a message template has no activity settings yet

## Issue Metadata

- **Title:** The photo post override warns when a message template has no activity settings yet
- **Project:** Open Social (goalgorilla/open_social, drupal/social)
- **Version:** 17.0.x (seen on 17.0.0)
- **Component:** Code (social_post_photo)
- **Category:** Bug report

## Problem/Motivation

`SocialPostPhotoConfigOverride::loadOverrides()` reads `third_party_settings.activity_logger.activity_bundle_entities` of four `message.template.create_post_*` templates and checks `$entities['post-post']`. During install a template can be read before its activity settings are saved, so `$entities` is NULL and PHP warns `Trying to access array offset on null` (line 58).

Four warnings in every `drush site:install social`. Test runs with PHPUnit's `failOnWarning` (Drupal core's default) fail every Functional test that installs the profile.

## Steps to reproduce

1. `drush site:install social` on 17.0.0.
2. Four `Trying to access array offset on null SocialPostPhotoConfigOverride.php:58` warnings.

## Proposed resolution

Check `$entities['post-post'] ?? NULL`: with no settings there is nothing to extend, as the existing comment says ("Only override if the configuration for posts exist").

## Remaining tasks

Review the patch.

## User interface changes

None.

## API changes

None.

## Data model changes

None.
