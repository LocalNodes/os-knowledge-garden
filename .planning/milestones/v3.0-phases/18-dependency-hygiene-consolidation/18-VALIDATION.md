---
phase: 18
slug: dependency-hygiene-consolidation
status: planned
nyquist_compliant: true
wave_0_complete: false
created: 2026-05-31
---

# Phase 18 — Validation Strategy

> Per-phase validation contract for feedback sampling during execution.
> Derived from `18-RESEARCH.md` → "## Validation Architecture". Per-task map filled in during planning (3 plans, 9 tasks).

---

## Test Infrastructure

| Property | Value |
|----------|-------|
| **PHP framework** | PHPUnit via `drupal/core-dev:^10.6` (PHPUnit 9.x to match core 10.6.3) — installed in Plan 03 Task 1 |
| **PHP config file** | `html/core/phpunit.xml` (from `.dist`, DDEV `SIMPLETEST_DB`/`SIMPLETEST_BASE_URL`) — created in Plan 03 Task 2 |
| **JS framework** | vitest `^3.x` (mirrors v2.0 sibling `vitest@^3.2.4`) — installed in Plan 03 Task 3 |
| **JS config file** | repo-root `vitest.config.ts` + `package.json` — created in Plan 03 Task 3 |
| **Quick run command (PHP)** | `ddev exec vendor/bin/phpunit -c html/core/phpunit.xml html/modules/custom/localnodes_platform/modules/localnodes_web3/tests/src/Unit/SmokeTest.php` |
| **Quick run command (JS)** | `npx vitest run` (or `ddev npm run test`) |
| **Full suite command** | `ddev exec composer validate --no-check-publish && ddev composer install` (no flag, exit 0) `&& ddev exec vendor/bin/phpunit <smoke> && npx vitest run` |
| **Estimated runtime** | ~60–180 seconds (smoke suites; full clean install dominates) |

---

## Sampling Rate

- **After every task commit:** Run the relevant `grep` / `composer validate` for that task (e.g. `grep -c web3p composer.json`)
- **After every plan wave:** Run full clean `ddev composer install` (no `--ignore-platform-req`) + both smoke suites
- **Before `/gsd:verify-work`:** Full suite green + fresh `ddev drush si social && drush en localnodes_web3` boots + prod `docker build` green + all four DEPS greps pass
- **Max feedback latency:** ~180 seconds

---

## Per-Task Verification Map

*Each task's `<acceptance_criteria>` maps to a DEPS proof below. Task IDs: `{plan}-{task}`.*

| Task ID | Plan | Wave | Requirement | Test Type | Automated Command | Status |
|---------|------|------|-------------|-----------|-------------------|--------|
| 18-01-T1 | 01 | 1 | DEPS-01 / DEPS-02 (OQ-1 gate) | metadata | `curl -sS https://packages.drupal.org/files/packages/8/p2/drupal/siwe_login.json \| grep -ic web3p` (branch decision) | ⬜ pending |
| 18-01-T2 | 01 | 1 | DEPS-02 | grep | `python3 -c "import json;json.load(open('composer.json'))"`; `grep -c 'siwe-login-remove' composer.json` →0; `! test -e patches/siwe-login-remove-web3php-dependency.patch` | ⬜ pending |
| 18-01-T3 | 01 | 1 | DEPS-03 (lock keystone) / DEPS-01 | install | `ddev exec composer validate --no-check-publish` → lock in sync; `grep -c web3p composer.lock` →0 (branch a); `ddev composer show` the 3 modules resolve | ⬜ pending |
| 18-02-T1 | 02 | 2 | DEPS-03 (OQ-5) | install | `ddev exec php -m \| grep -i bcmath` present; `grep -nE 'ext-gmp' composer.json` (shim); `ddev composer install` (NO flag) exit 0 | ⬜ pending |
| 18-02-T2 | 02 | 2 | DEPS-03 | grep | `! grep -rn 'ignore-platform-req' scripts/install.sh .claude/hooks/ddev-worktree-create.sh`; README documents config.platform fix | ⬜ pending |
| 18-02-T3 | 02 | 2 | DEPS-03 (prod path) | build | `docker build -f docker/Dockerfile .` succeeds (exit 0) | ⬜ pending |
| 18-03-T1 | 03 | 3 | DEPS-04 | unit | `grep -nE 'drupal/core-dev.*\^10\.6' composer.json`; `ddev composer show brick/math` →0.17.x; `ddev composer show phpunit/phpunit` →9.x | ⬜ pending |
| 18-03-T2 | 03 | 3 | DEPS-04 | smoke | `ddev exec vendor/bin/phpunit -c html/core/phpunit.xml <SmokeTest>` → `OK (1 test, 1 assertion)` | ⬜ pending |
| 18-03-T3 | 03 | 3 | DEPS-04 | smoke | `npx vitest run` → `1 passed`; `! git check-ignore package.json vitest.config.ts tests/smoke.test.ts` | ⬜ pending |

*Status: ⬜ pending · ✅ green · ❌ red · ⚠️ flaky*

**Requirement coverage:** DEPS-01 (T1/T3 of Plan 01), DEPS-02 (T1-T3 of Plan 01), DEPS-03 (T3 of Plan 01 + all of Plan 02), DEPS-04 (all of Plan 03). All four DEPS IDs covered; no task triplet runs without an automated verify.

### DEPS criterion → proof (from RESEARCH Validation Architecture)

| Req | Automated proof |
|-----|-----------------|
| DEPS-01 | `ddev composer show drupal/siwe_login drupal/safe_smart_accounts drupal/group_treasury` resolve to one drupal.org source each + `! grep -rn 'patches/siwe-login' composer.json` + clean install applies no module patches |
| DEPS-02 | `grep -c web3p composer.json` →0; `grep -c web3p composer.lock` →0 (branch a); `! test -e patches/siwe-login-remove-web3php-dependency.patch`; clean `composer install` does NOT download web3p |
| DEPS-03 | `ddev composer install` (exit 0, NO flag); `composer validate` → lock up to date; `! grep -rn 'ignore-platform-req' scripts/install.sh .claude/hooks/ddev-worktree-create.sh`; prod `docker build .` green |
| DEPS-04 | `composer show brick/math` →0.17.x; `grep -nE 'drupal/core-dev.*\^10\.6' composer.json`; `ddev exec vendor/bin/phpunit <smoke>` green; `npx vitest run` green |

---

## Wave 0 Requirements

> All Wave-0 gaps are addressed by the plans below (there is no pre-existing test infrastructure; the harness is built fresh this phase).

- [x] `composer.lock` regenerated and validating — **keystone, first task** → Plan 01 Task 3
- [x] web3p apparatus removed + upstream siwe_login web3p-free status confirmed (OQ-1) → Plan 01 Tasks 1-2
- [x] ext-gmp platform check relaxed via `config.platform` shim (NOT compile gmp) + all flag call sites stripped → Plan 02 Tasks 1-2
- [x] `require-dev`: `drupal/core-dev:^10.6` + `brick/math:^0.17`; allow-plugins extended → Plan 03 Task 1
- [x] `html/core/phpunit.xml` (from `.dist`) with DDEV `SIMPLETEST_DB`/`SIMPLETEST_BASE_URL` → Plan 03 Task 2
- [x] Git-tracked PHPUnit smoke test in the `localnodes_web3` wrapper (`tests/src/Unit/`) → Plan 03 Task 2
- [x] Repo-root `package.json` + `vitest.config.ts` + one tracked `*.test.ts` smoke → Plan 03 Task 3

---

## Manual-Only Verifications

| Behavior | Requirement | Why Manual | Test Instructions |
|----------|-------------|------------|-------------------|
| Upstream `siwe_login` drupal.org release is web3p-free before the patch is deleted | DEPS-01 / DEPS-02 (OQ-1) | Requires checking the published drupal.org release / preparing an upstream MR — outside the local install loop. Handled as Plan 01 Task 1 (gating, automatable via the packages.drupal.org metadata curl); falls back to manual upstream-release prep only if every published release still declares web3p (branch b) | Confirm the latest `drupal/siwe_login` release's `composer.json` no longer declares `web3p/web3.php`; if it still does, the `replace` directive is retained as the exclusion mechanism and the patch + patch file are deleted |
| DEPS-01 cross-repo drift retirement (`~/Code/os-sandbox/open-social-coolify` subtree copies) | DEPS-01 | Retiring git-subtree copies in a separate repo is out-of-band from this repo's install loop | Recorded in Plan 01 SUMMARY as follow-up; both repos consume the four modules from drupal.org via composer |

*All other phase behaviors have automated verification.*

---

## Validation Sign-Off

- [x] All tasks have `<automated>` verify or Wave 0 dependencies (9/9 tasks have an `<automated>` verify)
- [x] Sampling continuity: no 3 consecutive tasks without automated verify
- [x] Wave 0 covers all MISSING references
- [x] No watch-mode flags
- [x] Feedback latency < 180s
- [x] `nyquist_compliant: true` set in frontmatter

**Approval:** planned (3 plans, 9 tasks, 3 waves) — pending execution
