# Note for the Phase 22 lane: lane-only settings moved (21-29 follow-up, 2026-11-07)

## What changed

- Lane-only settings no longer go in the tracked `html/sites/default/settings.php`.
- They now go in `html/sites/default/settings.local.php`. That file is gitignored, so it can't be committed by accident.
- The tracked `settings.php` now ends with the standard include: if `settings.local.php` exists, it's loaded last. A real site has no such file, so nothing changes there.
- `.gitignore` and `.dockerignore` both cover `html/sites/*/settings.local.php`. A stray copy never reaches git or the Docker image.
- fresh3 commit: `c795c6b` ("lane-only settings go in a gitignored settings.local.php").

## How your a11y global-setup lines are supplied now

- `tests/e2e/site/site.sh code` writes the file on every sync. `build.sh` runs `site.sh code`, so builds write it too.
- It holds the two lines your `tests/a11y/global-setup.ts` checks for:
  - `$settings['extension_discovery_scan_tests'] = TRUE;`
  - `$settings['localnodes_a11y_ai_deny'] = TRUE;`
- It's written for both Phase 21 lane sites (fresh3-e2e and fresh3-p21-a11y). The deny does nothing until your global-setup enables the guard module.
- A sync used to wipe hand-added lines, because `site.sh code` resets tracked files. The new file isn't tracked, so a sync keeps it (and rewrites it anyway).

## Proof (fresh3-e2e, 2026-11-07)

- Ran `site.sh code` twice on fresh3-e2e (code only, no reinstall), then `drush cr`.
- `git status` on the tracked `settings.php`: clean.
- `settings.local.php` shows as ignored (`!!`), matched by `.gitignore:18`.
- On the running site, `Settings::get()` gives `{"deny":true,"scan":true}`.
- Full record: `gates/21-29-settings-local-proof.txt`.

## What's still yours

- `tests/a11y/README.md` and the error message in `tests/a11y/global-setup.ts` still say "add these lines to settings.php". They're your files, so I didn't change them. Suggested wording: "add them to the site's gitignored settings.local.php (Phase 21 lane sites get them from tests/e2e/site/site.sh)".
- Your own lane sites (for example fresh3-a11y) aren't built by site.sh. If you want the same set-up there, put the two lines in that site's `html/sites/default/settings.local.php`. It's loaded once that site runs fresh3 at `c795c6b` or later.
- 22.2 D-23 still owns the install flow (site:install writing into the tracked settings.php). This change only adds the include line.
