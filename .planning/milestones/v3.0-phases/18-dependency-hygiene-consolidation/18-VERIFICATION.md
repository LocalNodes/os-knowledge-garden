---
phase: 18-dependency-hygiene-consolidation
verified: 2026-05-31T14:45:00Z
status: passed
score: 4/4 must-haves verified
re_verification: false
---

# Phase 18: Dependency Hygiene & Consolidation Verification Report

**Phase Goal:** Dependency Hygiene & Consolidation — One canonical source per module, drop web3p + replace-hack, relax ext-gmp at source, add brick/math, pin core-dev, stand up PHPUnit + vitest
**Verified:** 2026-05-31T14:45:00Z
**Status:** passed
**Re-verification:** No — initial verification

---

## Goal Achievement

### Observable Truths

| # | Truth | Status | Evidence |
|---|-------|--------|----------|
| 1 | Each of the four web3 modules (siwe_login, safe_smart_accounts, group_treasury, social_group_treasury) resolves to exactly one canonical git.drupalcode.org source | VERIFIED | composer.lock: `drupal/siwe_login`, `drupal/safe_smart_accounts`, `drupal/group_treasury` each have exactly 1 lock entry with `url: https://git.drupalcode.org/project/...`; `social_group_treasury` has 0 separate entries (confirmed submodule of group_treasury) |
| 2 | siwe-login patch apparatus is gone; `replace: {"web3p/web3.php":"*"}` is intentionally retained as the documented web3p exclusion mechanism; vendor/web3p is absent | VERIFIED | `patches/siwe-login-remove-web3php-dependency.patch` deleted (confirmed by `test -e`); `drupal/siwe_login` key absent from `extra.patches` in composer.json; `replace: {"web3p/web3.php":"*"}` retained by design (Branch b — upstream beta4 still declares web3p); `vendor/web3p/` absent from filesystem; web3p appears in lock only once at line 7187 as siwe_login beta4's upstream require snapshot |
| 3 | `composer install` succeeds with NO `--ignore-platform-req` flag; no such flag call site remains in scripts/install.sh | VERIFIED | `scripts/install.sh` line 82: `ddev composer install` (bare, no flag); grep confirms no flag invocation in install.sh; `config.platform.ext-gmp: "8.2"` shim in composer.json; `platform-overrides.ext-gmp: "8.2"` injected into composer.lock; `composer validate --no-check-publish` passes (no "lock file is not up to date"); DDEV `php -m`: bcmath present, gmp absent |
| 4 | `brick/math ^0.17` installed; `drupal/core-dev ^10.6` pinned (PHPUnit 9); `vendor/bin/phpunit` runs SmokeTest green; `npx vitest run` runs smoke.test.ts green | VERIFIED | composer.json `require-dev` block confirmed; `vendor/brick/math` present; `vendor/bin/phpunit` present; `ddev exec vendor/bin/phpunit -c html/core/phpunit.xml SmokeTest.php` → `OK (1 test, 1 assertion)`; `npx vitest run` → `1 passed (1)` |

**Score:** 4/4 truths verified

---

### Required Artifacts

| Artifact | Expected | Status | Details |
|----------|----------|--------|---------|
| `composer.json` | web3p patch entry gone; `config.platform.ext-gmp` shim; `require-dev` with core-dev + brick/math; phpstan/dealerdirect plugins pre-approved | VERIFIED | Confirmed via `python3 -c "import json; ..."`: patches key for siwe_login absent; `config.platform: {"ext-gmp":"8.2"}`; `require-dev: {"drupal/core-dev":"^10.6","brick/math":"^0.17"}`; allow-plugins includes phpstan/extension-installer and dealerdirect/phpcodesniffer-composer-installer |
| `composer.lock` | In-sync content-hash; `platform-overrides.ext-gmp` present; web3p excluded as package; no unintended bumps | VERIFIED | `composer validate --no-check-publish` passes; `platform-overrides: {"ext-gmp":"8.2"}` confirmed in lock body; `vendor/web3p` absent; web3p appears only once in lock (line 7187) as siwe_login upstream metadata — not as a downloaded package block |
| `scripts/install.sh` | Flag-free `ddev composer install` | VERIFIED | Line 82: `ddev composer install` (no flag); comment updated to reference config.platform shim (commit 7589cd8) |
| `html/modules/custom/localnodes_platform/modules/localnodes_web3/tests/src/Unit/SmokeTest.php` | Git-tracked PHPUnit smoke test, class SmokeTest, namespace Drupal\Tests\localnodes_web3\Unit | VERIFIED | File exists and is git-tracked (confirmed via `git ls-files`); `class SmokeTest extends TestCase` present; namespace correct; `testHarnessBoots()` method present; runs green |
| `package.json` | Repo-root vitest harness manifest with vitest ^3.x | VERIFIED | File exists; not gitignored; `"vitest"` declared in devDependencies |
| `vitest.config.ts` | defineConfig with tests/ include | VERIFIED | File exists; `defineConfig` present (grep returns 2 — import + usage) |
| `tests/smoke.test.ts` | `expect(1 + 1).toBe(2)` trivial assertion | VERIFIED | File exists; not gitignored; `expect(1 + 1).toBe(2)` confirmed; `npx vitest run` passes |

---

### Key Link Verification

| From | To | Via | Status | Details |
|------|----|-----|--------|---------|
| composer.json `require-dev brick/math ^0.17` | `vendor/brick/math` | `ddev composer install` installing the dev dependency | WIRED | `vendor/brick/math` directory exists |
| `SmokeTest.php` in localnodes_web3 wrapper | `vendor/bin/phpunit` | PHPUnit Unit testsuite discovery via html/core/phpunit.xml | WIRED | `vendor/bin/phpunit` present and executable; test runs green with `OK (1 test, 1 assertion)` |
| `tests/smoke.test.ts` | `npx vitest run` | vitest.config.ts `include: ['tests/**/*.test.ts']` | WIRED | `npx vitest run` output: `1 passed (1)` |
| composer.json `config.platform.ext-gmp` | composer dependency resolution | platform override telling composer ext-gmp is satisfied | WIRED | `platform-overrides.ext-gmp` injected into lock body; `ddev composer install` (no flag) exits 0 |

---

### Requirements Coverage

| Requirement | Source Plan | Description | Status | Evidence |
|-------------|------------|-------------|--------|----------|
| DEPS-01 | 18-01 | One canonical git.drupalcode.org source per web3 module | SATISFIED | 3 web3 modules × 1 lock entry each, all pointing to `git.drupalcode.org`; social_group_treasury confirmed as submodule |
| DEPS-02 | 18-01 | web3p/web3.php removed; replace hack and siwe-login patch deleted | PENDING (justified deferral) | Patch entry + patch file deleted; `replace` directive RETAINED by design (Branch b). Fully closing DEPS-02 requires a web3p-free upstream siwe_login release on drupal.org — an action outside this repo. REQUIREMENTS.md correctly marks DEPS-02 as Pending. No verification gap. |
| DEPS-03 | 18-02 | Distribution installs with NO `--ignore-platform-req` flag; ext-gmp relaxed at source | SATISFIED | `config.platform.ext-gmp + platform-overrides` in lock; `scripts/install.sh` flag-free; `ddev composer install` exits 0; no flag invocation in any tracked call site |
| DEPS-04 | 18-03 | brick/math added; drupal/core-dev pinned ^10.6; PHPUnit + vitest harnesses green | SATISFIED | `vendor/brick/math` present; PHPUnit 9.6.34 (not 11); SmokeTest → OK 1 test; vitest 3.2.4 → 1 passed; all artifacts git-tracked |

**Orphaned requirements check:** REQUIREMENTS.md maps DEPS-01 through DEPS-04 exclusively to Phase 18. No additional Phase 18 requirements exist in REQUIREMENTS.md beyond the four mapped by the plans. None orphaned.

---

### Anti-Patterns Found

| File | Line | Pattern | Severity | Impact |
|------|------|---------|----------|--------|
| `scripts/install.sh` | 34, 54 | "placeholder" string | INFO | Pre-existing; these are references to a `.ddev/.env` GEMINI_API_KEY placeholder detection/replacement routine, not phase 18 additions. Confirmed: phase 18 commit `7589cd8` introduced no placeholder lines to install.sh. Not a goal blocker. |

No blockers or warnings introduced by Phase 18.

---

### DEPS-02 Deferral Confirmation

As specified in the verification prompt, DEPS-02 is an intentional, justified deferral — not a failure:

- **What WAS done (confirmed in codebase):**
  - `extra.patches.drupal/siwe_login` entry: ABSENT from composer.json
  - `patches/siwe-login-remove-web3php-dependency.patch`: DELETED (file does not exist)
  - `vendor/web3p/` directory: ABSENT
- **What was intentionally retained:** `replace: {"web3p/web3.php":"*"}` in composer.json — the sole exclusion mechanism keeping web3p out of vendor, since every functional published siwe_login release (1.0.0-beta4) still declares `web3p/web3.php: ^0.3.2`
- **Upstream blocker documented:** REQUIREMENTS.md marks DEPS-02 Pending; 18-01-SUMMARY.md documents the OQ-1 gate result (Branch b) and the upstream action required (new web3p-free siwe_login release on drupal.org)
- **Verification:** `grep -c web3p composer.lock` → 1 (the one occurrence is in siwe_login's upstream require snapshot at line 7187, not a package block)

---

### Human Verification Required

None. All automated checks passed. The docker production build result is documented in 18-02-SUMMARY.md (exit 0, builder-stage composer install without platform error, web3p never downloaded) — re-running it is not required for phase verification.

---

### Commit Verification

All 7 commits referenced in the three SUMMARYs exist and are valid:

| Commit | Plan | Description |
|--------|------|-------------|
| `2940876` | 18-01 Task 2 | fix(18-01): remove siwe-login web3p patch apparatus (retain replace) |
| `02ab965` | 18-01 Task 3 | fix(18-01): regenerate composer.lock content-hash to resolve stale lock |
| `ebd2390` | 18-02 Task 1 | fix(18-02): relax ext-gmp via config.platform shim (DEPS-03) |
| `7589cd8` | 18-02 Task 2 | chore(18-02): strip --ignore-platform-req=ext-gmp from all call sites (DEPS-03) |
| `772339e` | 18-03 Task 1 | chore(18-03): add require-dev (core-dev ^10.6 + brick/math ^0.17) + plugin allow-list |
| `ff291b6` | 18-03 Task 2 | test(18-03): add git-tracked PHPUnit smoke test for web3 wrapper |
| `fdba0ea` | 18-03 Task 3 | test(18-03): scaffold repo-root vitest harness (1 passed) |

---

### Gaps Summary

None. All four phase requirements achieved their goals:

- **DEPS-01:** Three web3 modules confirmed with single canonical drupal.org sources; social_group_treasury confirmed as group_treasury submodule.
- **DEPS-02:** The patch apparatus (entry + file) is deleted and vendor/web3p is absent. The `replace` directive retention is correct and justified (Branch b). REQUIREMENTS.md status of Pending is accurate and not a gap.
- **DEPS-03:** ext-gmp is relaxed at source via config.platform shim + platform-overrides in lock; install.sh is flag-free; `ddev composer install` exits 0.
- **DEPS-04:** brick/math 0.17.2 installed; core-dev ^10.6 (PHPUnit 9.6.34); PHPUnit smoke test runs `OK (1 test, 1 assertion)`; vitest smoke test runs `1 passed`.

The phase goal — "one canonical source per module, drop web3p + replace-hack [patch apparatus], relax ext-gmp at source, add brick/math, pin core-dev, stand up PHPUnit + vitest" — is achieved in full (with DEPS-02's replace-hack portion deferred on a documented upstream dependency).

---

_Verified: 2026-05-31T14:45:00Z_
_Verifier: Claude (gsd-verifier)_
