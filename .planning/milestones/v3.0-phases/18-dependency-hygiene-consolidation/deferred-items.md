# Deferred Items — Phase 18

Out-of-scope discoveries logged during execution. NOT fixed here.

## From Plan 18-02 (DEPS-03, ext-gmp shim)

### Two upstream patches fail to apply (pre-existing, non-fatal)

`ddev composer install` reports `Could not apply patch! Skipping` for two patches that are NOT in this project's `composer.json` patches block — they are declared by upstream `goalgorilla/open_social`:

1. `drupal/search_api` — `views_filter_options_callback--2949022-18_0.patch` (Issue #2949022: Ensure field definition allowed values callbacks are used for field filter callbacks)
2. `drupal/redirect` — `redirect-interface_language_different_from_content_language_2991423-22.patch` (Issue #2991423: Redirection issue when interface language is different from content language)

- **Pre-existing:** unrelated to DEPS-03 (which only relaxes the ext-gmp platform check). These patch-skips occurred before this plan and are independent of the `config.platform` / lock changes.
- **Non-fatal:** `composer install` still exits 0; composer-patches treats these as best-effort skips.
- **Likely cause:** the referenced drupal.org patch versions no longer apply cleanly against the currently-locked `search_api` / `redirect` versions (upstream drift), or are already partially applied.
- **Action:** Out of scope for Phase 18. Revisit if either module misbehaves; the fix is upstream-side (refresh/repoint the patch URLs in open_social or pin compatible module versions).
