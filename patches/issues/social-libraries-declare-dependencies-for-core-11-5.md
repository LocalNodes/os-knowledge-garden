Status: draft, not posted. Nothing is posted upstream without approval.

# Open Social 17 on Drupal 11.5: libraries that do not declare their dependencies stop running

- Project: Open Social (goalgorilla/open_social): themes socialbase and socialblue, modules social_core and social_user
- Version seen: Open Social 17.0.0 on Drupal core 11.5.0. The same code runs without errors on 16.0.0 (core 10.6) and on core 11.4.
- Category: bug (JavaScript; accessibility for `social_core/accessibility`)
- No patch carried: this distribution keeps core on 11.4 until Open Social and the contrib modules below declare their dependencies.

## Problem

Core 11.5 orders asset libraries by their declared dependencies only (see the 11.5.0 release notes: per-file weights are gone and there is no backwards-compatibility layer). A library that uses `Drupal`, `jQuery`, `once` or `drupalSettings` without declaring `core/drupal`, `core/jquery`, `core/once` or `core/drupalSettings` can now load before them and fail.

On a fresh Open Social 17.0.0 site on core 11.5.0, every page we opened (signed out, member, site manager) throws one or more of these:

| Library | Script | Error | Missing dependency |
|---|---|---|---|
| `social_core/accessibility` | `assets/js/accessibility.js` | `jQuery is not defined` / `once is not defined` | `core/drupal`, `core/jquery`, `core/once` |
| `socialbase/alert` | `/libraries/bootstrap/js/alert.js` | `jQuery is not defined` | `core/jquery` |
| `socialbase/like` | `assets/js/like_and_dislike_service.min.js` | `jQuery is not defined` / `Drupal is not defined` | `core/jquery`, `core/drupal`, `core/drupalSettings` |
| `socialbase/photoswipe.image` | `assets/js/photoswipe.min.js` | `jQuery is not defined` / `Drupal is not defined` | `core/jquery`, `core/drupal` |
| `socialbase/nav-tabs` | `/libraries/bootstrap/js/tab.js` | `jQuery is not defined` | `core/jquery` |
| `socialblue/waves` | `assets/js/waves.min.js` | `jQuery is not defined` / `Drupal is not defined` | `core/jquery`, `core/drupal` |
| `social_user/admin.people` | `assets/js/views-exposed-form--admin-people.js` | `Drupal is not defined` | `core/drupal` |

A static read also finds `socialblue/navbar` (`navbar-secondary.min.js` uses jQuery and `once` without declaring them).

With JS aggregation on, an aggregate is one script, so the first error also stops every other file in it. The effects we saw:

- `social_core/accessibility` never runs. Links inside `aria-hidden="true"` stay in the Tab order. For example, each stream item's author picture is a link inside `<div class="media-left avatar" aria-hidden="true">`, and axe reports `aria-hidden-focus` on the member home stream.
- The button ripple, the like buttons' script, the photo viewer, Bootstrap's alert close and tabs do not run on the pages where their aggregate fails.

The same change breaks two contrib modules on these pages (to report to their own projects, not posted):

- `better_exposed_filters/auto_submit` (7.0.5): `jQuery is not defined`.
- `ckeditor5_plugin_pack/drupal_powered_by` (1.5.7): `r(...) is not a function` on every edit form (it loads before CKEditor 5).

## Steps to reproduce

1. Install Open Social 17.0.0 on Drupal core 11.5.0, theme socialblue, with some content.
2. Open the front page signed out, or the home stream signed in, with the browser console open.
3. The console shows the errors above; `Drupal.behaviors.social_core_accessibility` and `Drupal.behaviors.initWaves` are undefined.

## Proposed resolution

Declare the dependencies on each library. For example:

```diff
 accessibility:
   js:
     assets/js/accessibility.js: {}
+  dependencies:
+    - core/drupal
+    - core/jquery
+    - core/once
```

```diff
 alert:
   css:
     component:
       assets/css/alert.css: {}
   js:
     /libraries/bootstrap/js/alert.js: {}
+  dependencies:
+    - core/jquery
```

The same for the other rows of the table. `accessibility.js` could also drop jQuery (`once(...).forEach(link => link.setAttribute('tabindex', '-1'))`), so that pages without other jQuery code don't load it.
