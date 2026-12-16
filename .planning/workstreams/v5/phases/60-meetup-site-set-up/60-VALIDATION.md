---
phase: "60"
slug: "meetup-site-set-up"
# status lifecycle: draft (seeded by plan-phase) → validated (set by validate-phase §6)
# audit-milestone §5.5 distinguishes NOT-VALIDATED (draft) from PARTIAL (validated + nyquist_compliant: false) (#2117)
status: draft
nyquist_compliant: false
wave_0_complete: false
created: "2026-11-28"
---

# Phase 60 — Validation Strategy

> Per-phase validation contract for feedback sampling during execution.

---

## Test Infrastructure

| Property | Value |
|----------|-------|
| **Framework** | PHPUnit (Drupal core 10.6.21) through `scripts/run-phpunit.sh`; bash tests under `scripts/ops/tests/`; the walk under `tests/walk/` |
| **Config file** | `html/core/phpunit.xml(.dist)` via `scripts/run-phpunit.sh` |
| **Quick run command** | `bash scripts/ops/tests/install-resume.test.sh` and `scripts/run-phpunit.sh --filter <Class> html/modules/custom/<module>` |
| **Full suite command** | `scripts/run-phpunit.sh --group localnodes_platform html/modules/custom/localnodes_platform` plus the bash tests; `tests/walk/local.sh` and `tests/walk/existing.sh` at the phase gate |
| **Estimated runtime** | ~{N} seconds |

---

## Sampling Rate

- **After every task commit:** Run `{quick run command}`
- **After every plan wave:** Run `{full suite command}`
- **Before `/gsd-verify-work`:** Full suite must be green
- **Max feedback latency:** {N} seconds

---

## Per-Task Verification Map

| Task ID | Plan | Wave | Requirement | Threat Ref | Secure Behavior | Test Type | Automated Command | File Exists | Status |
|---------|------|------|-------------|------------|-----------------|-----------|-------------------|-------------|--------|
| 60-01-01 | 01 | 1 | SETUP-01 | T-60-01, T-60-02, T-60-03 | Module list validated before drush en; read back before drush recipe; marker only after success | bash + site read-back | `bash scripts/ops/tests/install-resume.test.sh` then the p60-probe-a php:eval read-back line in the plan | ❌ W0 (section 15, recipe files) | ⬜ pending |
| 60-10-01 | 10 | 2 | SETUP-01, SETUP-02, SETUP-05 | T-60-04 | No .env, key or sign-in link printed; site A read back before any reading | probe file check | the seven `## Reading N: ` headings, `## Placed block plugin ids`, and the phase base and probe commit lines matching `60-01-SUMMARY.md` (verify line in the plan) | ❌ W0 (60-PROBE.md) | ⬜ pending |
| 60-10-02 | 10 | 2 | SETUP-01, SETUP-05 | T-60-04, T-60-05 | Only the two probe projects stopped, each with its own build commit | probe file check | `grep -c '^PROBE: ' .planning/workstreams/v5/phases/60-meetup-site-set-up/60-PROBE.md` (verdict on line 3) plus the container and network checks in the plan | ❌ W0 (60-PROBE.md) | ⬜ pending |
| 60-02-01 | 02 | 3 | SETUP-04 | T-60-06, T-60-07, T-60-09 | Practice recipe only when WEB3_ENABLED=true; web3_enable_failed on any failure; no money-path file changed | bash | `bash scripts/ops/tests/install-resume.test.sh` and the money-path git diff in the plan | ✅ extend (section 16) | ⬜ pending |
| 60-02-02 | 02 | 3 | SETUP-02 | T-60-08 | Organiser calls defer direct indexing | bash | `bash scripts/ops/tests/install-resume.test.sh` | ✅ extend (16g, 16h) | ⬜ pending |
| 60-03-01 | 03 | 3 | SETUP-02 | T-60-12, T-60-13 | Seed failure never rolls back the group; log line holds ids only | lint | `php -l` on the module files and `php vendor/bin/yaml-lint` on its YAML | ❌ W0 (new module) | ⬜ pending |
| 60-03-02 | 03 | 3 | SETUP-02 | T-60-10, T-60-11 | Members-only welcome stays in the group; author is the real creator or uid 0 | Kernel | `scripts/run-phpunit.sh --filter WelcomeSeedTest html/modules/custom/localnodes_group_seeds` (lane runner variables) | ❌ W0 (WelcomeSeedTest) | ⬜ pending |
| 60-04-01 | 04 | 3 | SETUP-05, SETUP-04 | T-60-16 | No stays-off or money module in a non-practice recipe | Unit | `scripts/run-phpunit.sh --filter 'RecipeFilesTest\|StaysOffTest' html/modules/custom/localnodes_platform` | ❌ W0 (RecipeFilesTest), ✅ extend StaysOffTest | ⬜ pending |
| 60-04-02 | 04 | 3 | SETUP-05 | T-60-14 | No ranking block, count sort or pressure phrase on a recipe site | Functional | `scripts/run-phpunit.sh --filter PressureOffTest html/modules/custom/localnodes_platform` | ❌ W0 (PressureOffTest, RecipeSiteTrait) | ⬜ pending |
| 60-04-03 | 04 | 3 | SETUP-04 | T-60-15 | A funds-off site shows no fund link or word and has no money module on | Functional | `scripts/run-phpunit.sh --filter FundsOffSiteTest html/modules/custom/localnodes_platform` | ❌ W0 (FundsOffSiteTest) | ⬜ pending |
| 60-05-01 | 05 | 4 | SETUP-01, SETUP-02 | T-60-17, T-60-21 | Profile email stays hidden; every email kind classified; member choice wins | Functional | `scripts/run-phpunit.sh --filter 'MeetupRecipeSiteTest\|PressureOffTest\|FundsOffSiteTest' html/modules/custom/localnodes_platform` | ❌ W0 (MeetupRecipeSiteTest) | ⬜ pending |
| 60-05-02 | 05 | 4 | SETUP-01 | T-60-18 | Administrator role gains none of the new permissions | Functional | `scripts/run-phpunit.sh --filter AdministratorAllowListInstallTest html/modules/custom/localnodes_platform` | ✅ extend | ⬜ pending |
| 60-05-03 | 05 | 4 | SETUP-01 | T-60-19, T-60-20 | Staff-only exposures recorded on the launch gate | file check | `grep -q 'stock-report-queue-shows-members-only-group-reports-to-staff.md' .planning/LAUNCH-GATE.md` | ❌ W0 (two todo files) | ⬜ pending |
| 60-06-01 | 06 | 5 | SETUP-01, SETUP-02, SETUP-04 | T-60-22, T-60-23 | Only this plan's walk project stopped; links never printed | walk + site read-back | `tests/walk/local.sh HEAD meetup-set-up` (WALK_KEEP_UP=1), then run.txt and the p60-walk-fresh read-back in the plan | ❌ W0 (meetup-set-up.pages) | ⬜ pending |
| 60-06-02 | 06 | 5 | SETUP-01 | T-60-24 | A moved site gains no module and keeps its administrator role | walk + site read-back | `tests/walk/existing.sh <phase base> HEAD meetup-set-up`, then test-results/p60/existing.status and the p60-walk-moved read-back | ✅ existing.sh | ⬜ pending |
| 60-07-01 | 07 | 6 | SETUP-04 | T-60-25 | Funds-off image site: no money module, no fund link or word | image site read-back | the p60-fundsoff read-back and `tail -n 1 test-results/p60/fundsoff.txt` | ❌ W0 (scratch overlay, untracked) | ⬜ pending |
| 60-07-02 | 07 | 6 | SETUP-05 | T-60-26, T-60-27 | The person signs in in their own terminal | manual + teardown check | the p60-fundsoff container and network checks in the plan | n/a | ⬜ pending |
| 60-08-01 | 08 | 7 | SETUP-01, SETUP-02, SETUP-04, SETUP-05 | T-60-28, T-60-29 | Ratings copied as given; reviewer reads read-only | review files + tests | `bash scripts/ops/tests/install-resume.test.sh` and the brief and first-pass files in the plan | n/a (.chief-reviews/ untracked) | ⬜ pending |
| 60-08-02 | 08 | 7 | SETUP-01, SETUP-02, SETUP-04, SETUP-05 | T-60-28 | No open HIGH after one fix round | review files | second-pass, Gemini prompt and open-high checks in the plan | n/a | ⬜ pending |
| 60-09-01 | 09 | 8 | SETUP-04 | T-60-30, T-60-31, T-60-32 | Sign-up runs that leave web3 out stay off; shared bash byte-identical | bash | `bash scripts/ops/tests/provision-workflow.test.sh` and `bash scripts/ops/tests/funds-on-workflow.test.sh` | ✅ extend | ⬜ pending |
| 60-09-02 | 09 | 8 | SETUP-04 | T-60-31, T-60-33 | Codex twice on the key and token steps, or revert | review files + bash | `bash scripts/ops/tests/provision-workflow.test.sh` and the review-file checks in the plan | n/a | ⬜ pending |

*Status: ⬜ pending · ✅ green · ❌ red · ⚠️ flaky*

---

## Wave 0 Requirements

- [ ] `scripts/ops/tests/install-resume.test.sh` section 15 — a `recipe)` stub and two `php:eval` cases (plan 01)
- [ ] `html/modules/custom/localnodes_platform/tests/src/Traits/RecipeSiteTrait.php` — builds a recipe site as the entrypoint does (plan 04)
- [ ] `RecipeFilesTest`, `PressureOffTest`, `FundsOffSiteTest` (plan 04); `WelcomeSeedTest` (plan 03); `MeetupRecipeSiteTest` (plan 05)
- [ ] `tests/walk/cuts/meetup-set-up.pages` (plan 06)
- [ ] The lane's PHPUnit runner: an untracked `.ddev/config.local.yaml` (`name: ln-meetup-setup`), `ddev start`, `ddev composer install` (plan 10 Task 2); every PHPUnit command runs with `DDEV_NETWORK=ddev-ln-meetup-setup_default DDEV_WEB_CONTAINER=ddev-ln-meetup-setup-web DDEV_WEBSERVER_IMAGE=<tag recorded in 60-PROBE.md>`

---

## Manual-Only Verifications

| Behavior | Requirement | Why Manual | Test Instructions |
|----------|-------------|------------|-------------------|
| A member meets no streak, points count, ranking, missing-out prompt or random reward on the home page, a group, an event and their profile | SETUP-05 | D-15 asks a person to look; `PressureOffTest` covers the named items, a person covers what a list cannot | 60-07 Task 2: the person signs in on the funds-off image site from their own terminal and opens the four pages |
| The probe's readings (member email form, signed-out event wording, placed blocks) | SETUP-01, SETUP-05 | Read once on a running stock-plus-recipe site to settle research claims; later tests copy the result | 60-10 Task 1 (readings), Task 2 (verdict) |

---

## Validation Sign-Off

- [ ] All tasks have `<automated>` verify or Wave 0 dependencies
- [ ] Sampling continuity: no 3 consecutive tasks without automated verify
- [ ] Wave 0 covers all MISSING references
- [ ] No watch-mode flags
- [ ] Feedback latency < {N}s
- [ ] `nyquist_compliant: true` set in frontmatter

**Approval:** {pending / approved YYYY-MM-DD}
