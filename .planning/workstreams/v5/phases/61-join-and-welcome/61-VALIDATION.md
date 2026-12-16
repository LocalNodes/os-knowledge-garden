---
phase: "61"
slug: "join-and-welcome"
# status lifecycle: draft (seeded by plan-phase) → validated (set by validate-phase §6)
# audit-milestone §5.5 distinguishes NOT-VALIDATED (draft) from PARTIAL (validated + nyquist_compliant: false) (#2117)
status: draft
nyquist_compliant: false
wave_0_complete: false
created: "2026-11-29"
---

# Phase 61 — Validation Strategy

> Per-phase validation contract for feedback sampling during execution. Source: 61-RESEARCH.md, "Validation Architecture". Every command there was read from the repository, not run.

---

## Test Infrastructure

| Property | Value |
|----------|-------|
| **Framework** | PHPUnit (Drupal core bundle) via `scripts/run-phpunit.sh` and `bash scripts/test/php.sh`; Playwright for the walk and the a11y specs; bash tests under `scripts/ops/tests/` |
| **Config file** | `html/core/phpunit.xml(.dist)` (the local copy is gitignored); `tests/a11y/playwright.config.ts`; `tests/walk/` scripts |
| **Quick run command** | `env DDEV_NETWORK=ddev-ln-meetup-setup_default DDEV_WEB_CONTAINER=ddev-ln-meetup-setup-web DDEV_WEBSERVER_IMAGE=ddev/ddev-webserver:v1.25.5-ln-meetup-setup-built PHPUNIT_IGNORE_CONTRIB_DEPRECATIONS=1 scripts/run-phpunit.sh --filter <Test> <module path>` |
| **Full suite command** | `npm test && bash scripts/test/php.sh` (GSD's gate command, time limit 10800 s) |
| **Estimated runtime** | One Kernel class: ~1–3 min. One Functional class: ~5–15 min. The full PHP suite: ~90 min (hold a test slot). |

Green for a Functional class means an `OK (...)` line with no failures or errors. Functional runs exit 1 on deprecation notices, a known P3 todo.

---

## Sampling Rate

- **After every task commit:** run the quick command for the touched class.
- **After every plan wave:** run every new `group_agreements` class, plus `WelcomeSeedTest`, `AdministratorAllowListInstallTest`, `MeetupRecipeSiteTest` and `SignInEntryTest`.
- **Before the phase gate:** run the full suite on one ref, then `tests/walk/local.sh <ref> join-and-welcome` and `tests/walk/existing.sh <before> <ref> join-and-welcome`.
- **Max feedback latency:** 900 seconds for one class.

---

## Per-Task Verification Map

The planner fills in task IDs. Each requirement maps to these proofs:

| Requirement | Secure behaviour | Test type | Automated command (path; prefix the quick runner) | File exists | Status |
|-------------|------------------|-----------|----------------------------------------------------|-------------|--------|
| JOIN-01 | Funds-on order and labels, manager link separate, member password hidden | Kernel (existing) | `--filter SignInEntryTest html/modules/custom/localnodes_platform/modules/localnodes_web3` | yes | ⬜ pending |
| JOIN-01 | Wallet proof before funds and votes | Kernel (existing) | `--filter 'ProofRoutesTest\|SignatureSessionTest' html/modules/custom/localnodes_platform/modules/localnodes_web3` | yes | ⬜ pending |
| JOIN-01 (D-16) | The sign-in title smoke test expects the exact words for the site's state, and is shown to fire | Playwright | `npx playwright test -c tests/a11y/playwright.config.ts smoke.spec.ts`, with and without `LN_WEB3_OFF=1` | edit | ⬜ pending |
| JOIN-01 | Both sites read from the rendered page | running site (two Docker sites) | reader script, output under `test-results/p61/` | Wave 0 | ⬜ pending |
| JOIN-02 | Open group join, then a redirect to the rules page or the group | Functional | `--filter JoinRedirectTest html/modules/custom/group_agreements` | Wave 0 | ⬜ pending |
| JOIN-03 | Group-scoped unique name; immutable; the current revision is the highest id | Kernel | `--filter RulesRevisionTest html/modules/custom/group_agreements` | Wave 0 | ⬜ pending |
| JOIN-03 | Own account only; current revision only; once per revision; history kept | Kernel + Functional | `--filter 'AcceptanceRecordTest\|AcceptRulesFlowTest' html/modules/custom/group_agreements` | Wave 0 | ⬜ pending |
| JOIN-03 / JOIN-06 | Read matrix (open, community, members-only) × (member, other member, organiser of another group, site manager, content manager, administrator before and after the protect step, signed-out, uid 1) | Kernel | `--filter RulesAccessMatrixTest html/modules/custom/group_agreements` | Wave 0 | ⬜ pending |
| JOIN-03 | Organiser-only publish and list; members-only group gives "not found" to non-members (D-20) | Functional | `--filter 'PublishRulesTest\|HiddenGroupRulesTest' html/modules/custom/group_agreements` | Wave 0 | ⬜ pending |
| JOIN-03 | No new site permission; module in the meetup install list | Functional | `--filter AdministratorAllowListInstallTest` and `--filter MeetupRecipeSiteTest html/modules/custom/localnodes_platform` | extend | ⬜ pending |
| JOIN-04 | Prompt for an earlier acceptance and for a never-accepted member; gone after accepting; only in that group; never for non-members; posting still allowed | Functional | `--filter ChangedRulesPromptTest html/modules/custom/group_agreements` | Wave 0 | ⬜ pending |
| JOIN-05 | A new member can open the welcome (open, community, members-only) | Kernel + Functional | extend `WelcomeSeedTest`; `--filter WelcomeAfterAcceptTest html/modules/custom/group_agreements` | extend + Wave 0 | ⬜ pending |
| JOIN-05 (D-17) | A failed welcome is tried again on a later save, at most three tries, never duplicated; a group with no attempt is never seeded | Kernel | `--filter WelcomeSeedTest html/modules/custom/localnodes_group_seeds` | extend | ⬜ pending |
| JOIN-06 | Existing protections hold | Kernel (existing) | `--filter 'MembersOnlyScopeTest\|SiteRolesOutsideMembersOnlyGroupTest' html/modules/custom/localnodes_platform` | yes | ⬜ pending |
| JOIN-06 | With old 49 on hub main, its tests and walk leg | Kernel + Functional + walk | per the last plan (D-13) | on the branch | ⬜ pending |

*Status: ⬜ pending · ✅ green · ❌ red · ⚠️ flaky*

---

## Wave 0 Requirements

- [ ] `html/modules/custom/group_agreements/` with `tests/src/Kernel` and `tests/src/Functional`
- [ ] The new classes in the map
- [ ] `tests/walk/cuts/join-and-welcome.pages`, its after-module pages file, and a walk seed file for the states a GET-only walk cannot create
- [ ] The reader script for the two Docker sites (untracked, `test-results/p61/`)
- [ ] An edit to `tests/a11y/smoke.spec.ts` (D-16)
- [ ] Extensions to `WelcomeSeedTest`, `AdministratorAllowListInstallTest` and `MeetupRecipeSiteTest`

---

## Manual-Only Verifications

| Behavior | Requirement | Why Manual | Test Instructions |
|----------|-------------|------------|-------------------|
| The drawn screens against the built ones | JOIN-03, JOIN-04 | The owner looks at the drawing and the built screen together in his weekly look | Screenshots at 1280 and 390 go beside `lead-handoff/questions/phase-61-group-rules-drawing.html`, with the known differences listed (D-05, D-24) |
| A real provider sign-in on a funds-on site | JOIN-01 | It needs a real account, which is the owner's (credentials) | Not done by the lane; the panel order is read from the page |

---

## Validation Sign-Off

- [ ] All tasks have `<automated>` verify or Wave 0 dependencies
- [ ] Sampling continuity: no 3 consecutive tasks without automated verify
- [ ] Wave 0 covers all MISSING references
- [ ] No watch-mode flags
- [ ] Feedback latency < 900s
- [ ] `nyquist_compliant: true` set in frontmatter

**Approval:** pending
