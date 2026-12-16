---
phase: 21-real-safe-reads-balances
plan: 47
subsystem: release, composer
status: complete
tags: [lock-bump, 1.0.0-alpha1, open-social-13.1, CHAIN-01, CHAIN-02, CHAIN-03, CHAIN-04]
requires: ["21-31"]
provides:
  - "fresh3's composer.lock pins drupal/safe_smart_accounts and drupal/group_treasury at 1.0.0-alpha1 (tags on 4a3ee3f / 3d4fa12), with ^1.0@alpha in composer.json"
  - "Full SSA and GT suites pass on the Open Social 13.1 lock from the release zips"
  - "e2e run 20261107T233740Z passes on both chain ids on a fresh install from the bumped lock"
affects: ["21-VERIFICATION", "22.2", "the orchestrator's code-only PR"]
tech-stack:
  added: []
  patterns:
    - "Lock-only Composer runs (--no-install --no-plugins) in the fresh3-p21 webserver image with php8.3"
    - "Suites run on Composer's installed module copies, not the repos/ clones"
key-files:
  created:
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/21-47-SUMMARY.md
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/gates/21-47-composer-dry-run.txt
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/gates/21-47-ssa-full.txt
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/gates/21-47-gt-full.txt
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/gates/21-47-e2e-build.txt
  modified:
    - composer.json
    - composer.lock
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/21-RELEASE.md
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/e2e-evidence/INDEX.md
decisions:
  - "Pin the 1.0.0-alpha1 tags (^1.0@alpha), not dev-1.0.x (orchestrator, after Tom asked for alpha releases)"
  - "Replay onto hub main as-is despite 22.2-15's gemini_provider patch change; no rebuild or rerun"
  - "No PR branch from this plan; the orchestrator builds one combined code-only PR after 22.2-05"
metrics:
  completed: 2026-11-07
  tasks: 3
actuals:
  tasks: 2
  commits: 6
---

# Phase 21 Plan 47: Lock bump Summary

fresh3's lock now pins safe_smart_accounts and group_treasury at their first drupal.org releases, `1.0.0-alpha1`. It's on hub main. Production gets it when the orchestrator's PR merges and the image rebuilds.

## What changed

- composer.json: both modules `^1.0` became `^1.0@alpha` (orchestrator ruling).
- composer.lock: both modules moved to `1.0.0-alpha1`.
  - safe_smart_accounts: from dev-1.0.x `f5593a6` (2025-12-29). The tag points at `4a3ee3f`. Zip sha1 `9bc8003…`.
  - group_treasury: from dev-1.0.x `80ee45e` (2025-12-13). The tag points at `3d4fa12`. Zip sha1 `1cbd303…`.
  - Also changed: `content-hash`, and two `stability-flags` entries (15 = alpha). Nothing else in the lock moved.
- Commits on hub main:
  - `9881816` lock to dev-1.0.x (before the alpha ruling);
  - `4f51e60` 21-31's alpha1 record;
  - `d2f72e4` lock to 1.0.0-alpha1;
  - `c9e2102` lock bump record and suites;
  - `41ef92b` the e2e run;
  - `ce4df5a` resume point;
  - plus this SUMMARY's commit.

## Proof

- **Suites** on fresh3-p21, with Open Social 13.1.0 and core 10.6.21, using Composer's install of the release zips:
  - safe_smart_accounts: OK, 722 tests, 11006 assertions;
  - group_treasury: OK, 217 tests, 7897 assertions;
  - same counts as 21-31 on the 13.0.2 lock.
- **e2e** run `20261107T233740Z`, after a fresh `build.sh --reinstall`:
  - 15 pass, 1 skipped per network (link (b), fork mode only);
  - the same as 20261107T194300Z.
- **Site identity:** SSA `4a3ee3f`, GT `3d4fa12` (the tag commits), siwe_login `e929122`.

## Deviations from Plan

1. **Alpha tags instead of dev-1.0.x (ruled).**
   - Tom asked for alpha releases. The orchestrator tagged `1.0.0-alpha1` and created the release nodes.
   - The lock commit therefore changes composer.json too.
   - The first lock commit (dev-1.0.x) was made before the ruling arrived. A second commit moved it to alpha1. No history was rewritten.
2. **Task 1's verify #2 fails, by ruling.** It expects a composer.lock-only commit and an unchanged rest of the lock. The ruled commit also touches composer.json, `content-hash` and `stability-flags`.
3. **The lock's `source.reference` is the tag name `1.0.0-alpha1`, not a SHA.** packages.drupal.org publishes releases that way. The commit was checked two other ways:
   - each tag points at `4a3ee3f` / `3d4fa12`;
   - each zip equals `git archive` of that commit, apart from LICENSE.txt and the version lines drupal.org adds to .info.yml.
4. **packages.drupal.org listed safe_smart_accounts' release late.**
   - It appeared at 23:21:47Z, about 60 minutes after the tag. The orchestrator's limit was about 30 minutes; the plan's was 60.
   - The cause was a cached 404 at the CDN. The origin already had the release.
   - No workaround was used.
5. **fresh3-p21 needed one more step for a tagged release.** Composer switched the existing git checkout to the tag in place. The module dirs were deleted so the suites ran on the release zips.
6. **The hub moved during the plan. The plan's two stop rules fired, and the orchestrator ruled on both:**
   - **A patch file changed** (`9cb9232`, 22.2-15, gemini_provider):
     - ruling: replay as-is, with no rebuild or rerun;
     - no Phase 21 module suite or e2e spec touches gemini_provider;
     - the lanes deny server-side AI calls through settings.local.php;
     - the patch belongs to 22.2's evidence;
     - identity difference: fresh3-e2e and fresh3-p21 were built with the old patch.
   - **.planning/config.json changed upstream** while it is dirty here by ruling:
     - it was backed up, reverted for the replay, then restored;
     - sha256 `e1931552…b303` before and after (match);
     - it is still dirty and uncommitted.
7. **The commits were pushed together after the e2e run,** not after each commit. The plan holds the push until then; the lane rule says push after each commit.
8. **Task 3 was skipped (ruled).**
   - The orchestrator builds one combined, code-only PR from hub main after 22.2-05.
   - A scratch branch `build/hub-code-ce4df5a` was started before that ruling arrived. It had no commit (it was still at GitHub main `02655f6`). It was deleted unused, with its worktree.
   - Nothing went to GitHub.
9. **siwe_login stays on the lane clone** `e929122` in the e2e site, while the lock pins `1.0.0-beta8` (standing ruling). This is the one known difference from production.

## For the next lock move

- A lane that links SSA or GT fails its first `composer install` after the lock moves ("The .git directory is missing"). Remove the links first.
- With a tagged release, also delete the module dirs in fresh3-p21 if the suites must run on the zip.

## Self-Check: PASSED

- Task 1 verify #1: both lock entries are fetched drupal.org tags. Passes.
- Task 1 verify #3: suites OK, the fresh3-p21 lock is byte-identical, and the modules are Composer's installs, not links. Passes.
- Task 2 verify #1: the site runs the tag commits, and installed.json matches the lock. Passes.
- Task 2 verify #2: the run is indexed, every step passed or was skipped, and the lock commit is on hub main. Passes.
- GitHub main is still `02655f6`. No push to GitHub or drupal.org from this plan.
