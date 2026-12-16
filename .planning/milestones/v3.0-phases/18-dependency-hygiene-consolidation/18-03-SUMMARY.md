---
phase: 18-dependency-hygiene-consolidation
plan: 03
subsystem: testing
tags: [composer, require-dev, core-dev, brick-math, phpunit, vitest, tdd-harness, allow-plugins, composer-lock]

# Dependency graph
requires:
  - phase: 18-01
    provides: in-sync composer.lock (content-hash) — precondition for re-syncing the lock after adding dev deps
  - phase: 18-02
    provides: config.platform.ext-gmp shim + platform-overrides in the lock — preserved through this plan's lock graft so install stays flag-free
provides:
  - "require-dev block (drupal/core-dev ^10.6 + brick/math ^0.17) installed; PHPUnit pinned at 9.6.34 (not 11), brick/math 0.17.2 (gmp-free) for the Phase-20 EthRpcClient bignum work"
  - "phpstan/extension-installer + dealerdirect/phpcodesniffer-composer-installer pre-approved in allow-plugins so non-interactive installs never prompt"
  - "html/core/phpunit.xml configured for DDEV (env-local / gitignored) + a git-tracked PHPUnit smoke Unit test in the localnodes_web3 wrapper (OK, 1 test)"
  - "repo-root vitest harness (package.json + vitest.config.ts + tests/smoke.test.ts + package-lock.json) running green (1 passed)"
  - "A green PHPUnit + vitest baseline so TDD (TEST-01) is possible from Phase 19 onward"
affects: [phase-19-siwe-hardening, phase-20-ethrpcclient, phase-22, phase-23, tdd, test-01]

# Tech tracking
tech-stack:
  added:
    - "drupal/core-dev ^10.6 (10.6.10) — dev-only; pulls PHPUnit 9.6.34, phpstan, phpcs, prophecy"
    - "brick/math ^0.17 (0.17.2) — dev-only; php ^8.2, ZERO ext requirement (gmp-free)"
    - "vitest ^3.2.4 (3.2.4) — repo-root JS test harness, mirrors the v2.0 onboarding sibling"
  patterns:
    - "Lock-graft sync for added dev deps under upstream drift: resolve dev deps with a scoped `composer update ... --no-install`, then graft NEW packages-dev + content-hash onto HEAD's production packages, re-adding the packages a full re-resolution wrongly dropped (the ai_agents -> drupal/ai ^1.4.0 drift collateral). Avoids both the drift AND hand-authoring 84 transitive dev entries."
    - "core-dev ^10.6 keeps PHPUnit at 9.x to match core 10.6.3 test base classes (unpinned core-dev pulls PHPUnit 11, which breaks them)"
    - "Smoke tests prove the harness BOOTS, not coverage — git-tracked in the localnodes_web3 wrapper (PHP) and repo root (JS); real per-module specs land upstream in Phases 19/22/23"

key-files:
  created:
    - html/modules/custom/localnodes_platform/modules/localnodes_web3/tests/src/Unit/SmokeTest.php
    - package.json
    - vitest.config.ts
    - tests/smoke.test.ts
    - package-lock.json
    - html/core/phpunit.xml (GITIGNORED — env-local, not committed)
  modified:
    - composer.json
    - composer.lock
    - .gitignore

key-decisions:
  - "require-dev pinned EXACTLY to drupal/core-dev ^10.6 (-> 10.6.10, PHPUnit 9.6.34) and brick/math ^0.17 (-> 0.17.2). ^10.6 holds PHPUnit at 9.x to match core 10.6.3; ^0.17 is the gmp-free brick/math line for the Phase-20 client."
  - "composer.lock re-synced by GRAFTING, not full re-resolution. The plan's `composer require --dev` / `composer update --with-all-dependencies` both hit the pre-existing ai_agents dev-1.3.x -> drupal/ai ^1.4.0 drift, which DROPS ai_provider_deepseek/ollama/openai (Pitfall 4) and aborts on a patched-contrib dirty source dir. Instead: scoped `composer update core-dev brick/math --no-install` produced a fully-resolved lock; grafted its packages-dev (84 pkgs) + content-hash onto HEAD's 263 production packages, re-adding the 5 wrongly-removed production packages (deepseek-php-client, ai_provider_deepseek/ollama/openai, polyfill-php85)."
  - "Legitimate symfony 7.4 -> 6.4 downgrade KEPT (css-selector/error-handler/var-dumper): drupal/core-dev requires symfony/* ^6.4, and v6.4 still satisfies the broader production constraints (drush ^6.0||^7, error-handler ^6.4|^7.0|^8.0). Not drift — the version Drupal 10.6 actually ships."
  - "html/core/phpunit.xml is GITIGNORED by Drupal core (git check-ignore confirms), so it is env-local. The git-tracked harness artifact is SmokeTest.php; phpunit.xml was filled with DDEV values (SIMPLETEST_DB=mysql://db:db@db:3306/db, SIMPLETEST_BASE_URL=http://web) but not committed."
  - "node_modules/ and /html/sites/simpletest/ added to .gitignore (generated/runtime; must not be committed)."

requirements-completed: [DEPS-04]

# Metrics
duration: 8min
completed: 2026-05-31
---

# Phase 18 Plan 03: Test Harness Bootstrap (DEPS-04) Summary

**Stood up a green PHPUnit + vitest baseline so TDD is possible from Phase 19 onward: added a `require-dev` block (`drupal/core-dev ^10.6` -> PHPUnit 9.6.34, `brick/math ^0.17` -> 0.17.2 gmp-free), pre-approved the phpstan/phpcs installer plugins, and scaffolded one git-tracked PHPUnit smoke Unit test (in the `localnodes_web3` wrapper) plus a repo-root vitest harness — both run green with a flag-free, in-sync composer lock.**

## Performance

- **Duration:** ~8 min
- **Started:** 2026-05-31T14:24:36Z
- **Completed:** 2026-05-31 (~14:33Z)
- **Tasks:** 3 (all `type="auto"`, `tdd="true"`)
- **Files modified:** 3 (composer.json, composer.lock, .gitignore) + 5 created tracked (SmokeTest.php, package.json, package-lock.json, vitest.config.ts, tests/smoke.test.ts) + 1 created env-local (html/core/phpunit.xml, gitignored)

## Resolved Versions (the DEPS-04 proof)

| Package | Constraint | Resolved | Note |
|---------|-----------|----------|------|
| `drupal/core-dev` | `^10.6` | **10.6.10** | dev-only; matches core 10.6.3 |
| `phpunit/phpunit` | (via core-dev) | **9.6.34** | 9.x, NOT 11 — pinning held |
| `brick/math` | `^0.17` | **0.17.2** | php ^8.2, ZERO ext requirement (gmp-free) |
| `vitest` | `^3.2.4` | **3.2.4** | repo-root JS harness |

## Harness Results

```
$ ddev exec vendor/bin/phpunit -c html/core/phpunit.xml \
    html/modules/custom/localnodes_platform/modules/localnodes_web3/tests/src/Unit/SmokeTest.php
PHPUnit 9.6.34 by Sebastian Bergmann and contributors.
OK (1 test, 1 assertion)

$ npx vitest run
 ✓ tests/smoke.test.ts (1 test) 2ms
 Test Files  1 passed (1)
      Tests  1 passed (1)
```

## phpunit.xml: git-tracked vs env-local

`html/core/phpunit.xml` is **GITIGNORED** by Drupal core (`/html/core` is in `.gitignore`, and `git check-ignore html/core/phpunit.xml` confirms). It was copied from `phpunit.xml.dist` and filled with DDEV values:
- `SIMPLETEST_DB = mysql://db:db@db:3306/db` (DDEV internal MariaDB DSN)
- `SIMPLETEST_BASE_URL = http://web` (DDEV internal web hostname)
- `BROWSERTEST_OUTPUT_DIRECTORY = /var/www/html/sites/simpletest/browser_output`

Because it is env-local, the **git-tracked harness artifact is `SmokeTest.php`** (in the tracked `localnodes_web3` wrapper, namespace `Drupal\Tests\localnodes_web3\Unit`). The vitest harness files (package.json, vitest.config.ts, tests/smoke.test.ts, package-lock.json) ARE git-tracked.

## Task Commits

1. **Task 1: require-dev + plugin allow-list + lock graft** — `772339e` (chore) — composer.json, composer.lock
2. **Task 2: git-tracked PHPUnit smoke test** — `ff291b6` (test) — SmokeTest.php (phpunit.xml env-local/gitignored, not committed)
3. **Task 3: repo-root vitest harness** — `fdba0ea` (test) — package.json, package-lock.json, vitest.config.ts, tests/smoke.test.ts, .gitignore

**Plan metadata:** (final docs commit — SUMMARY.md, STATE.md, ROADMAP.md, REQUIREMENTS.md)

## Decisions Made

- **Lock synced by GRAFT, not the plan's `composer require --dev` / full re-resolution.** Exactly as the `<pre_existing_state>` warning anticipated, a full re-resolution hits the pre-existing upstream drift (`drupal/ai_agents dev-1.3.x` requires `drupal/ai ^1.4.0` vs the root `drupal/ai dev-1.3.x` pin) and removes `ai_provider_deepseek`/`ollama`/`openai` + `deepseek-php-client` + `polyfill-php85` — then aborts on a patched-contrib dirty source dir (`ai_provider_deepseek`). I restored the lock, ran a scoped `composer update core-dev brick/math --with-all-dependencies --minimal-changes --no-install` to fully resolve the dev tree, then **grafted** the NEW lock's `packages-dev` (84 pkgs) + composer.json-derived `content-hash` onto HEAD's 263-package production `packages`, re-inserting the 5 wrongly-removed production packages. `ddev composer install` (NO `--ignore-platform-req` flag) then exited 0.
- **Kept the legitimate symfony 6.4 downgrade.** `drupal/core-dev` requires `symfony/{css-selector,error-handler,var-dumper} ^6.4`; HEAD had them at v7.4 (the highest the broader production constraints allowed). v6.4 is what Drupal 10.6 actually ships and still satisfies production (drush `^6.0||^7`, error-handler `^6.4|^7.0|^8.0`). This is correct, not drift.
- **node_modules/ + /html/sites/simpletest/ gitignored.** Generated/runtime output; added to `.gitignore` so they are never committed.

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 3 - Blocking] `composer require --dev` / full re-resolution drops AI providers on the pre-existing ai_agents drift**
- **Found during:** Task 1 (installing the new dev deps)
- **Issue:** The plan's `ddev composer require --dev "drupal/core-dev:^10.6" "brick/math:^0.17"` (and the `composer update --with-all-dependencies` fallback) re-resolve the whole tree, which under the pre-existing `ai_agents dev-1.3.x -> drupal/ai ^1.4.0` drift REMOVES `drupal/ai_provider_deepseek`/`ollama`/`openai` + `deepseek-php-client` + `symfony/polyfill-php85` (Pitfall 4), then aborts: `Source directory .../ai_provider_deepseek has uncommitted changes` (a patched contrib dir). Identical class of blocker to Plans 18-01/18-02.
- **Fix:** Restored composer.lock to HEAD; ran a scoped `composer update core-dev brick/math --with-all-dependencies --minimal-changes --no-install` to fully resolve ONLY the dev tree into a throwaway lock; grafted that lock's `packages-dev` (84 pkgs) + content-hash onto HEAD's production `packages`, re-adding the 5 wrongly-removed production packages (verified via `jq` diff). `ddev composer install` then exited 0, flag-free.
- **Files modified:** composer.json (the require-dev + allow-plugins edits), composer.lock (grafted)
- **Verification:** `ddev composer install` exits 0 with no `--ignore-platform-req`; `composer validate --no-check-publish` reports lock in sync; the 4 watched prod packages (open_social 13.0.0, drupal/ai dev-1.3.x, gemini_provider dev-1.x, ai_vdb_provider_qdrant dev-1.0.x) are byte-for-byte unchanged; all 3 AI providers restored.
- **Committed in:** `772339e` (Task 1)

**2. [Rule 3 - Blocking] node_modules/ and simpletest output were not gitignored**
- **Found during:** Task 3 (after `npm install` and the PHPUnit run)
- **Issue:** `npm install` created `node_modules/` (51 pkgs) and the PHPUnit run created `html/sites/simpletest/` — neither was covered by `.gitignore`, so both showed as untracked and would have been committed.
- **Fix:** Added `node_modules/` and `/html/sites/simpletest/` to `.gitignore`. Confirmed via `git check-ignore` that both are now ignored.
- **Files modified:** .gitignore
- **Verification:** `git status --short` no longer lists node_modules or simpletest; the only remaining untracked items are pre-existing out-of-scope `.planning/` artifacts.
- **Committed in:** `fdba0ea` (Task 3)

---

**Total deviations:** 2 auto-fixed (both Rule 3 - blocking)
**Impact on plan:** Both fixes were mechanical and necessary to reach the plan's stated end state (dev deps installed + harnesses green + flag-free in-sync lock) given the pre-existing upstream drift and the generated-artifact gitignore gap. No scope creep; the end state matches the plan exactly.

## Issues Encountered

- **Pre-existing patch-skip warnings during `composer install`** (`search_api` #2949022, `redirect` #2991423) — declared by upstream `goalgorilla/open_social`, not this project; non-fatal (install exits 0). Already logged to `deferred-items.md` in Plan 18-02. Out of scope.
- **Pre-existing `.planning/` working-tree state** (deleted `15-provisioning-pipeline/.continue-here.md`, untracked `.planning/v2.0/`) — unrelated to this plan; left untouched.

## User Setup Required

None - no external service configuration required. (To run the JS harness locally: `npm install` then `npm test` / `npx vitest run`. Host Node >=18 required; tested on Node v25.8.1.)

## Next Phase Readiness

- **DEPS-04 satisfied:** a green PHPUnit (9.6.34) + vitest (3.2.4) baseline exists; TDD (TEST-01) is now possible from Phase 19 onward. `brick/math` (0.17.2, gmp-free) is in place for the Phase-20 `EthRpcClient` bignum work.
- Real per-module Unit/Kernel/JS coverage (TEST-01) for siwe_login / safe_smart_accounts / group_treasury lands UPSTREAM on drupal.org in Phases 19/22/23 — this plan only proves the harnesses BOOT.
- Phase 18 (Dependency Hygiene & Consolidation) is now 3/3 plans complete: DEPS-01 (lock + web3p apparatus), DEPS-03 (ext-gmp shim), DEPS-04 (test harness). DEPS-02 remains Pending (needs an upstream web3p-free siwe_login release). Module-drift retirement (os-sandbox subtree) is a cross-repo follow-up.

## Self-Check: PASSED

- FOUND: composer.json `require-dev` (core-dev ^10.6 + brick/math ^0.17)
- FOUND: html/modules/custom/localnodes_platform/modules/localnodes_web3/tests/src/Unit/SmokeTest.php
- FOUND: package.json, vitest.config.ts, tests/smoke.test.ts, package-lock.json
- FOUND: commit 772339e (Task 1)
- FOUND: commit ff291b6 (Task 2)
- FOUND: commit fdba0ea (Task 3)
- VERIFIED: PHPUnit smoke OK (1 test, 1 assertion); vitest 1 passed; composer lock in sync; flag-free install exits 0

---
*Phase: 18-dependency-hygiene-consolidation*
*Completed: 2026-05-31*
