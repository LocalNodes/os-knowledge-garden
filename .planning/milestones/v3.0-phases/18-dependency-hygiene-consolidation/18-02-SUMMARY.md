---
phase: 18-dependency-hygiene-consolidation
plan: 02
subsystem: infra
tags: [composer, ext-gmp, platform-override, bcmath, elliptic-php, ddev, docker, siwe_login]

# Dependency graph
requires:
  - phase: 18-01
    provides: in-sync composer.lock (content-hash matched composer.json) so config.platform takes effect; web3p patch removed
provides:
  - "config.platform.ext-gmp shim in composer.json (resolution passes on bcmath, no gmp compiled into DDEV)"
  - "platform-overrides.ext-gmp in composer.lock so the install-time lock-compat check honors the shim"
  - "Flag-free 'ddev composer install' across all paths (local DDEV, worktree hook, prod build)"
  - "Every --ignore-platform-req=ext-gmp call site removed (install.sh, worktree hook)"
affects: [18-03, web3, siwe_login, safe_smart_accounts, group_treasury, ddev-worktree-provisioning]

# Tech tracking
tech-stack:
  added: []
  patterns:
    - "Relax-don't-compile: satisfy over-strict ext-gmp metadata via config.platform shim + lock platform-overrides rather than building gmp into the image; runtime uses bcmath (elliptic-php auto-selects via simplito/bn-php)"
    - "Two-place platform override: config.platform in composer.json governs RESOLUTION; platform-overrides in composer.lock governs the install-time lock-compat CHECK — both required when the lock is hand-synced instead of composer-regenerated"

key-files:
  created:
    - .planning/workstreams/v4/phases/18-dependency-hygiene-consolidation/deferred-items.md
  modified:
    - composer.json
    - composer.lock
    - scripts/install.sh
    - .claude/hooks/ddev-worktree-create.sh (gitignored — edited on disk only)
    - .claude/hooks/README.md (gitignored — edited on disk only)

key-decisions:
  - "Lock synced by recomputing content-hash via Composer\\Package\\Locker (Plan 01's technique), NOT full 'composer update --lock' which still fails on pre-existing ai_agents dev-1.3.x -> drupal/ai ^1.4.0 drift"
  - "platform-overrides.ext-gmp manually injected into composer.lock: the install-time platform-compat check reads the lock's platform-overrides, not config.platform — a content-hash-only sync leaves it absent, so the shim alone did not pass install"
  - "ext-gmp declared at version 8.2 (any valid version satisfies the ext-gmp:* constraint; not load-bearing)"

patterns-established:
  - "Pattern 1: When a hand-synced lock must honor a config.platform override, inject the matching platform-overrides block into the lock body — content-hash is composer.json-only so this does not desync the lock"
  - "Pattern 2: Distinguish flag INVOCATION (removed everywhere) from flag NAME in explanatory comments (retained, per plan, to document why the flag is no longer needed)"

requirements-completed: [DEPS-03]

# Metrics
duration: 16min
completed: 2026-05-31
---

# Phase 18 Plan 02: ext-gmp Platform Shim (DEPS-03) Summary

**Flag-free `composer install` everywhere via a `config.platform.ext-gmp` shim in composer.json plus a matching `platform-overrides` block in the lock — relaxing the over-strict ext-gmp check onto DDEV's bcmath runtime instead of compiling gmp, and stripping `--ignore-platform-req=ext-gmp` from every call site.**

## Performance

- **Duration:** ~16 min
- **Started:** 2026-05-31T14:04Z (continued from 18-01 session)
- **Completed:** 2026-05-31T14:20:36Z
- **Tasks:** 3
- **Files modified:** 4 tracked-or-on-disk (composer.json, composer.lock, scripts/install.sh, .claude/hooks/* on disk) + 1 created (deferred-items.md)

## Accomplishments
- Added `config.platform.ext-gmp = "8.2"` to composer.json so dependency resolution passes without gmp.
- Synced composer.lock (content-hash `3a1b833…` → `08f020f…` via `Composer\Package\Locker::getContentHash`) and injected `platform-overrides.ext-gmp` so the install-time lock-compat check honors the shim.
- Proved a FLAG-FREE `ddev composer install` exits 0 (the DEPS-03 core proof) with `bcmath` present / `gmp` absent in the DDEV runtime — validating relax-don't-compile (OQ-5).
- Removed every `--ignore-platform-req=ext-gmp` invocation (scripts/install.sh, the worktree hook) and rewrote the hooks README to document the real lock-regen + config.platform fix.
- Re-verified the production docker build succeeds (exit 0) against the regenerated lock — builder-stage `composer install` ran without a platform error and never downloaded web3p; Dockerfile unchanged.

## Live `php -m` Output (OQ-5 mechanism validation)

```
$ ddev exec php -m | grep -iE 'bcmath|gmp'
bcmath          # present  → elliptic-php's secp256k1 path runs on bcmath in DDEV
                # gmp ABSENT → relaxing the install-time check (not compiling gmp) is correct
```

## The Shim Added

composer.json `config` block:
```json
"config": {
    "platform": {
        "ext-gmp": "8.2"
    },
    "allow-plugins": { ... }
}
```

composer.lock (new `platform-overrides` block; content-hash also re-synced):
```json
"platform-overrides": {
    "ext-gmp": "8.2"
},
```

## Flag-Free Install Confirmation

```
$ ddev composer install        # NO --ignore-platform-req
... (patches applied) ...
exit: 0
$ ddev exec composer validate --no-check-publish   # lock in sync (no "Lock file errors")
```

## Production Docker Build Result

```
$ docker build -f docker/Dockerfile -t localnodes-phase18-verify .
... builder 7/9: composer install --no-dev ... → Package operations: 263 installs, 0 updates, 0 removals
... exit 0
```
- No `requires ext-gmp` / platform error in the build log.
- `web3p/web3.php` never downloaded (the `replace` directive holds).
- `git diff --stat docker/Dockerfile` → empty (Dockerfile unchanged). Verification image removed afterward.

## Task Commits

1. **Task 1: config.platform.ext-gmp shim + lock sync + flag-free install proof** — `ebd2390` (fix) — composer.json, composer.lock
2. **Task 2: strip --ignore-platform-req call sites + correct README** — `7589cd8` (chore) — scripts/install.sh (the `.claude/hooks/*` edits are on disk only; `.claude/` is gitignored)
3. **Task 3: re-verify prod docker build** — no commit (read-only verification; Dockerfile unmodified by design)

**Plan metadata:** (final docs commit — SUMMARY.md, STATE.md, ROADMAP.md, REQUIREMENTS.md, deferred-items.md)

## Files Created/Modified
- `composer.json` — added `config.platform.ext-gmp` shim.
- `composer.lock` — content-hash re-synced + `platform-overrides.ext-gmp` injected.
- `scripts/install.sh` — reverted the flag-based workaround to a bare `ddev composer install`; updated the comment.
- `.claude/hooks/ddev-worktree-create.sh` (gitignored, on disk) — dropped the flag, kept `--no-interaction` + `>&2` + error handler, removed stale "(11 patches)" count.
- `.claude/hooks/README.md` (gitignored, on disk) — rewrote the ext-gmp note to document the real fix.
- `.planning/workstreams/v4/phases/18-dependency-hygiene-consolidation/deferred-items.md` — logged two pre-existing upstream patch-skip warnings.

## Decisions Made
- **Lock synced surgically, not via `composer update --lock`.** The plan's prescribed `ddev composer update --lock --no-install` still fails on the pre-existing upstream drift (`ai_agents dev-1.3.x → drupal/ai ^1.4.0` vs the pinned `dev-1.3.x`), exactly as Plan 01 hit. Applied Plan 01's proven technique: recompute the content-hash via the bundled `Composer\Package\Locker` from a copied composer phar, write it into the lock. Zero package bumps.
- **`platform-overrides` block manually added to the lock.** This was the genuinely new discovery: the `config.platform` shim alone did NOT pass install — composer's install-time "Verifying lock file contents can be installed on current platform" step reads `platform-overrides` from the *lock*, not `config.platform` from composer.json. A content-hash-only sync leaves `platform-overrides` absent. Injecting it (which a full `composer update` would have written) made the flag-free install succeed. Content-hash is composer.json-only, so adding it to the lock body does not desync the lock.

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 3 - Blocking] `composer update --lock --no-install` fails on pre-existing upstream drift**
- **Found during:** Task 1 (lock re-sync after adding config.platform)
- **Issue:** The plan's lock-sync command aborts: `drupal/ai_agents dev-1.3.x requires drupal/ai ^1.4.0` conflicts with the root `drupal/ai dev-1.3.x` pin — an upstream change unrelated to this plan (documented in STATE.md and Plan 01).
- **Fix:** Recomputed the content-hash deterministically via `Composer\Package\Locker::getContentHash()` (copied composer phar → `/tmp/composer.phar`) and wrote `08f020f…` into composer.lock — the exact value a successful `--lock` would produce, with no re-resolution.
- **Files modified:** composer.lock
- **Verification:** `composer validate --no-check-publish` reports no lock-file errors; one-line content-hash diff; zero package version changes.
- **Committed in:** `ebd2390` (Task 1 commit)

**2. [Rule 3 - Blocking] config.platform shim ignored by the install-time lock-compat check**
- **Found during:** Task 1 (first flag-free `ddev composer install` attempt)
- **Issue:** Even with the lock in sync and `config.platform.ext-gmp` set, `ddev composer install` still failed at "Verifying lock file contents can be installed on current platform" with `requires ext-gmp … missing from your system`. Composer's lock-compat check reads `platform-overrides` from the lock body — which a content-hash-only sync never wrote.
- **Fix:** Injected `"platform-overrides": { "ext-gmp": "8.2" }` into composer.lock (the block `composer update` would have written from `config.platform`). Re-ran install → exit 0.
- **Files modified:** composer.lock
- **Verification:** `ddev composer install` (no flag) exits 0; lock still validates in sync (content-hash unchanged, since it is composer.json-only).
- **Committed in:** `ebd2390` (Task 1 commit)

---

**Total deviations:** 2 auto-fixed (both Rule 3 - blocking)
**Impact on plan:** Both fixes were mechanical substitutions required to achieve the plan's stated goal (flag-free install) given the pre-existing upstream drift and a composer internals nuance the plan did not anticipate. No scope creep; the end state matches the plan exactly (shim in composer.json, flag-free install, all call sites stripped, prod build green).

## Issues Encountered
- **Two upstream patches fail to apply** during `ddev composer install` (`search_api` views_filter_options_callback #2949022, `redirect` interface-language #2991423). These are declared by upstream `goalgorilla/open_social`, not this project's composer.json, are pre-existing, and non-fatal (install still exits 0). Logged to `deferred-items.md`; out of scope for DEPS-03 (which only relaxes the ext-gmp check).

## User Setup Required
None - no external service configuration required.

## Next Phase Readiness
- DEPS-03 satisfied: the distribution installs flag-free across local DDEV, worktree provisioning, and prod. Plan 18-03 (dev tooling / TDD harness via `drupal/core-dev` + `brick/math`) can proceed — those are `--dev` deps and won't touch the prod (`--no-dev`) tree.
- MEMORY note `ddev-composer-gmp-gap.md` should be updated: the `--ignore-platform-req=ext-gmp` workaround it warned about is now removed at source.
- Remaining Phase 18 work: module drift (cross-repo os-sandbox subtree retirement) is a follow-up, not blocking.

## Self-Check: PASSED

- FOUND: `.planning/workstreams/v4/phases/18-dependency-hygiene-consolidation/18-02-SUMMARY.md`
- FOUND: `.planning/workstreams/v4/phases/18-dependency-hygiene-consolidation/deferred-items.md`
- FOUND: composer.json `config.platform.ext-gmp` shim
- FOUND: composer.lock `platform-overrides`
- FOUND: scripts/install.sh flag-free `ddev composer install`
- FOUND: commit `ebd2390` (Task 1)
- FOUND: commit `7589cd8` (Task 2)

---
*Phase: 18-dependency-hygiene-consolidation*
*Completed: 2026-05-31*
