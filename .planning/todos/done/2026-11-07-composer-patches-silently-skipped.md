> Closed 2026-11-11. Done: composer-exit-on-patch-failure is true and the 13.1 upgrade rebaselined the patches; see TRIAGE-1111.md row 08.

# Two composer patches are skipped silently on every build

Found by Phase 21's e2e lane (2026-11-07): every `composer install` prints "Could not apply patch! Skipping." for the Views options-callback patch and the redirect patch. The build continues, so the fixes they carry are missing without anyone noticing.

- Owner: Phase 22.2 (Open Social 13.1 upgrade), first slice, since it re-baselines composer and patches.
- Do: find which patch entries fail and why (upstream already includes the change, or the patch no longer applies). Drop the ones upstream includes, re-roll the rest.
- Then make a failed patch fail the build (`composer-exit-on-patch-failure: true`), so this can't recur silently.
