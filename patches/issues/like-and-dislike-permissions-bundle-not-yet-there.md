Status: draft, not posted. Nothing is sent without approval.

Attach `patches/like-and-dislike-permissions-bundle-not-yet-there.patch` from our repository.

# Vote permissions warn for a bundle named in the settings before it exists

## Issue Metadata

- **Title:** Vote permissions warn for a bundle named in the settings before it exists
- **Project:** Like & Dislike (drupal/like_and_dislike)
- **Version:** 2.0.x (seen on 2.0.2)
- **Component:** Code
- **Category:** Bug report

## Problem/Motivation

`LikeDislikePermissions::addLikeAndDislikePermission()` reads `getBundleInfo($entity_type_id)[$bundle]` for every bundle in `like_and_dislike.settings:enabled_types`. A bundle can be named there before it exists, for example when another module's config override adds its bundle while that module is still being installed. The lookup then gives `Undefined array key` and `Trying to access array offset on null` warnings each time permissions are built.

On Open Social 17 (Drupal 11.5) this happens during every site install: social_post_photo's config override adds the `photo` post type to the enabled types before the type exists. Twenty-two warnings in a `drush site:install`. Test runs with PHPUnit's `failOnWarning` (Drupal core's default) fail every Functional test that installs the profile.

## Steps to reproduce

1. Name a bundle that does not exist yet in `enabled_types` (for example, through a config override).
2. Build the permission list (`drush php:eval "\Drupal::service('user.permissions')->getPermissions();"`).
3. PHP warns at `LikeDislikePermissions.php:115` and `:122`.

## Proposed resolution

Use the bundle's machine name as its label when bundle info has no entry. The permission keeps the same name, so a role that is granted it during install keeps it: skipping the bundle would let core drop the grant as a non-existent permission.

## Remaining tasks

Review the patch.

## User interface changes

None (the label reads the machine name only while the bundle does not exist).

## API changes

None.

## Data model changes

None.
