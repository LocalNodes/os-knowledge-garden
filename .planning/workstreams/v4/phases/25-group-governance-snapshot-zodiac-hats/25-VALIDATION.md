---
phase: "25"
slug: "group-governance-snapshot-zodiac-hats"
# status lifecycle: draft (seeded by plan-phase) → validated (set by validate-phase §6)
status: draft
nyquist_compliant: false
wave_0_complete: false
created: "2026-11-06"
---

# Phase 25 — Validation Strategy

> Per-phase validation contract for feedback sampling during execution. Source: `25-RESEARCH.md` § Validation Architecture.

---

## Test Infrastructure

| Property | Value |
|----------|-------|
| **Framework** | PHPUnit (Unit, Kernel, Functional) in DDEV for `safe_governance` and `gas_sponsor`; `node:test` for the relayer; anvil forks (21-39 `fork.sh`); Synpress 4.1.2 + Playwright for the live judge; `@axe-core/playwright` 4.13.0 for a11y |
| **Config file** | module `tests/` + core `phpunit.xml`; relayer `package.json` (`"test": "node --test"`); `tests/e2e/fork/forks.json`; `tests/a11y/playwright.config.ts`; `tests/e2e-live/` |
| **Quick run command** | `bash scripts/run-phpunit.sh --filter <TestName> repos/<module>/tests` (lane env DDEV_NETWORK=ddev-fresh3-p25_default, DDEV_WEBSERVER_IMAGE=<lane image>) and relayer `TEST_PATTERN=<name> npm --prefix repos/gas-sponsor-relayer test` |
| **Full suite command** | `bash scripts/run-phpunit.sh repos/safe_governance/tests`, `… repos/safe_governance/modules/safe_governance_group/tests`, `… repos/gas_sponsor/tests`, `… repos/safe_smart_accounts/tests`, `… repos/group_treasury/tests`; relayer `npm test` and `npm run test:fork` with `bash tests/e2e/fork/fork.sh up <id>` (fork mode); `npx --no-install vitest run tests/web3/`; `npx --no-install playwright test -c tests/a11y/playwright.config.ts -g governance`; phpcs (Drupal, DrupalPractice) and phpstan via `ddev exec` |
| **Estimated runtime** | ~30 s quick (per component); full suite several minutes (forks) |

The DDEV lane for this phase must be assigned by the orchestrator (pane rule 4). Commands run inside that lane only.

---

## Sampling Rate

- **After every task commit:** the touched module's unit filter + relayer `npm test` (under 30 s each).
- **After every plan wave:** full PHPUnit groups, relayer unit + fork suite, phpcs (Drupal, DrupalPractice) and phpstan.
- **Before `/gsd-verify-work`:** all of the above green, a11y green, the live judge evidence file `25-JUDGE.md` present.
- **Max feedback latency:** 30 seconds (quick runs).

---

## Per-Task Verification Map

One row per task in the 29 plans (filled by the planner, 2026-11-07). Exact commands and their failure signals are in each PLAN's `<verify>`/`<fails_when>`.

| Task ID | Plan | Wave | Requirement | Threat Ref | Test Type | Automated Command | File Exists | Status |
|---|---|---|---|---|---|---|---|---|
| 25-01-1 | 25-01 | 1 | GOV-03 | TM-60 | doc check | grep canvas strings; stubbed TA-2 dry run recorded | ❌ W0 | ⬜ pending |
| 25-01-2 | 25-01 | 1 | GOV-03 | TM-61 | doc check | member-frame banned-word check (python one-liner) | ❌ W0 | ⬜ pending |
| 25-01-3 | 25-01 | 1 | UX-01, GAS-01 | TM-60 | checkpoint | UI-SPEC reviewed_at + TA-1 approved row | ❌ W0 | ⬜ pending |
| 25-02-1 | 25-02 | 1 | GAS-01 | T-25-SC | checkpoint | 25-PACKAGE-CHECK.md PASSED + lockfile jq check | ❌ W0 | ⬜ pending |
| 25-02-2 | 25-02 | 1 | GOV-01 | TM-62 | fork | `node tests/governance/smoke.mjs --fork` → FORK DRY RUN OK; `vectors.mjs --check` | ❌ W0 | ⬜ pending |
| 25-02-3 | 25-02 | 1 | GOV-02, GOV-04 | TM-62 | fork + vectors | `node tests/governance/vectors.mjs --fork-check` and `--check` | ❌ W0 | ⬜ pending |
| 25-03-1 | 25-03 | 2 | GOV-01 | TM-64 | fork | `smoke.mjs --live` on the fork with SMOKE_HUB=off → SMOKE PASS | ❌ W0 | ⬜ pending |
| 25-03-2 | 25-03 | 2 | GOV-01 | TM-65 | workflow check | governance-smoke.yml YAML check + action age check | ❌ W0 | ⬜ pending |
| 25-03-3 | 25-03 | 2 | GOV-01, GOV-02 | TM-66, TM-67 | live smoke (D-24 hard stop) | 25-WAVE0-SMOKE.md Result: PASS checks | ❌ W0 | ⬜ pending |
| 25-04-1 | 25-04 | 2 | GAS-01 | TM-70 | relayer fork | TEST_PATTERN='registration|safe-exec' npm run test:fork | ❌ W0 | ⬜ pending |
| 25-04-2 | 25-04 | 2 | GAS-01, UX-01 | TM-69, TM-71, TM-72 | relayer unit | npm test (allowlist, no-direct-hats, auth, planted, empty config) | ❌ W0 | ⬜ pending |
| 25-04-3 | 25-04 | 2 | GAS-01 | TM-68 | relayer unit | npm test (status) + README API grep | ❌ W0 | ⬜ pending |
| 25-05-1 | 25-05 | 3 | GAS-01 | TM-73, TM-74 | relayer fork | TEST_PATTERN=queue npm run test:fork | ❌ W0 | ⬜ pending |
| 25-05-2 | 25-05 | 3 | GAS-01 | TM-73 | relayer unit | TEST_PATTERN='cap|queue|integer' npm test | ❌ W0 | ⬜ pending |
| 25-05-3 | 25-05 | 3 | GAS-01 | TM-75 | image | docker build + run healthz/status, non-root, digest base | ❌ W0 | ⬜ pending |
| 25-06-1 | 25-06 | 4 | GOV-01, GOV-02 | TM-76 | relayer fork | TEST_PATTERN=setup npm run test:fork + vectors --check | ❌ W0 | ⬜ pending |
| 25-06-2 | 25-06 | 4 | GAS-01 | TM-77 | relayer unit | TEST_PATTERN='groups|allowlist' npm test | ❌ W0 | ⬜ pending |
| 25-06-3 | 25-06 | 4 | GOV-01 | TM-78 | unit + fork | TEST_PATTERN=ens npm test and npm run test:fork | ❌ W0 | ⬜ pending |
| 25-07-1 | 25-07 | 5 | GOV-02, GOV-04, UX-01 | TM-79, TM-80 | relayer fork | TEST_PATTERN=reality npm run test:fork | ❌ W0 | ⬜ pending |
| 25-07-2 | 25-07 | 5 | GOV-04 | TM-79 | relayer unit | TEST_PATTERN='pass-rule|answer' npm test | ❌ W0 | ⬜ pending |
| 25-07-3 | 25-07 | 5 | GAS-01 | TM-81, TM-82 | relayer fork | TEST_PATTERN=reclaim npm run test:fork | ❌ W0 | ⬜ pending |
| 25-08-1 | 25-08 | 6 | GOV-02, GOV-04 | TM-83 | relayer fork | TEST_PATTERN=watcher npm run test:fork | ❌ W0 | ⬜ pending |
| 25-08-2 | 25-08 | 6 | GAS-01 | TM-84, TM-85 | relayer unit | TEST_PATTERN='watcher|events' npm test | ❌ W0 | ⬜ pending |
| 25-08-3 | 25-08 | 6 | GOV-02 | TM-83 | doc check | README grep | ❌ W0 | ⬜ pending |
| 25-09-1 | 25-09 | 4 | GAS-01 | TM-89 | DDEV integration | ddev-relayer.sh enable; healthz/status from the web container | ❌ W0 | ⬜ pending |
| 25-09-2 | 25-09 | 4 | GAS-01 | TM-87, TM-88 | compose check | docker compose config + YAML assertions | ❌ W0 | ⬜ pending |
| 25-09-3 | 25-09 | 4 | GAS-01 | TM-86 | workflow check | mask-before-store awk checks | ❌ W0 | ⬜ pending |
| 25-10-1 | 25-10 | 4 | GAS-01 | TM-90 | kernel | run-phpunit --filter NetworkFeeAccountTest repos/gas_sponsor/tests | ❌ W0 | ⬜ pending |
| 25-10-2 | 25-10 | 4 | GAS-01, UX-01 | TM-90 | unit | --filter 'SelfHostedRelayerTest|GuardTest' | ❌ W0 | ⬜ pending |
| 25-10-3 | 25-10 | 4 | GAS-01 | TM-91, TM-92, TM-152 | kernel + lint | gas_sponsor and localnodes_web3 suites (V10 D-30 dates, month from monthStartsAt in UTC, cap scope D-38); month-name grep; phpcs; phpstan | ❌ W0 | ⬜ pending |
| 25-11-1 | 25-11 | 3 | GOV-01, GOV-02 | TM-93, TM-94, TM-95 | kernel | --filter 'SafeGovernanceEntityTest|GovernanceContractsTest' (safety check floor and freeze D-32, voting_strategy shape D-39) | ❌ W0 | ⬜ pending |
| 25-11-2 | 25-11 | 3 | GOV-03 | TM-93 | kernel + guard | --filter 'SafeGovernanceEntityTest|GuardTest' | ❌ W0 | ⬜ pending |
| 25-11-3 | 25-11 | 3 | GOV-01, GOV-02 | TM-95 | kernel + lint | localnodes_web3 suite (DefaultNetworksTest); web3 gate; phpcs; phpstan | ❌ W0 | ⬜ pending |
| 25-12-1 | 25-12 | 4 | GOV-01 | TM-96 | unit | --filter TypedDataTest + vector copies cmp | ❌ W0 | ⬜ pending |
| 25-12-2 | 25-12 | 4 | GOV-01 | TM-97 | unit | --filter 'SettingsBuilderTest|SpaceNameTest|HatIdTest' (strategies from the record; a different strategy entry gives different settings JSON, D-39) | ❌ W0 | ⬜ pending |
| 25-12-3 | 25-12 | 4 | GOV-04 | TM-98 | unit | --filter PassRuleTest | ❌ W0 | ⬜ pending |
| 25-13-1 | 25-13 | 5 | GOV-03 | TM-99 | kernel | --filter ProposalSyncTest | ❌ W0 | ⬜ pending |
| 25-13-2 | 25-13 | 5 | GOV-04 | TM-100, TM-101 | unit + kernel | --filter 'HubClientTest|ProposalSyncTest' | ❌ W0 | ⬜ pending |
| 25-13-3 | 25-13 | 5 | GOV-03 | TM-99 | kernel | safe_governance suite | ❌ W0 | ⬜ pending |
| 25-14-1 | 25-14 | 3 | GOV-02 | TM-104, TM-105 | unit (SSA) | SSA Unit suite + abi-r1.json cmp + branch check | ❌ W0 | ⬜ pending |
| 25-14-2 | 25-14 | 3 | GOV-04 | TM-103 | kernel (SSA) | ReceiptVerifierTest | ❌ W0 | ⬜ pending |
| 25-14-3 | 25-14 | 3 | GOV-01 | TM-102 | kernel (SSA) | SSA full suite | ❌ W0 | ⬜ pending |
| 25-15-1 | 25-15 | 5 | UX-01, GAS-01 | TM-106, TM-107 | kernel (SSA) | SponsoredExecuteTest + HappyPathEndpointsTest | ❌ W0 | ⬜ pending |
| 25-15-2 | 25-15 | 5 | UX-01 | TM-108 | vitest + kernel | vitest safe-transaction-flows; NonceFillerTest; SSA suite | ❌ W0 | ⬜ pending |
| 25-15-3 | 25-15 | 5 | GOV-03 | TM-109 | kernel (GT) | GT suite + SSA Unit + branch check | ❌ W0 | ⬜ pending |
| 25-16-1 | 25-16 | 6 | GOV-01, GOV-02 | TM-110, TM-153 | unit + vectors + relayer fork | --filter SetupPlannerTest + vector/Arbitrator cmp; `vectors.mjs --check`, relayer fixture cmp, jq on proposerRule and variants.any_member, TEST_PATTERN=setup relayer fork run (D-28 proposer mints by rule, refusals without a rule or safety check, D-32 timeout from the record, D-39 strategy entry) | ❌ W0 | ⬜ pending |
| 25-16-2 | 25-16 | 6 | GOV-02 | TM-111 | unit | --filter 'RealityCodecTest|HatsCodecTest|MultiSendCodecTest' | ❌ W0 | ⬜ pending |
| 25-16-3 | 25-16 | 6 | GOV-01 | TM-112 | unit | safe_governance suite (EnsV2CodecTest, MembershipBatcherTest) | ❌ W0 | ⬜ pending |
| 25-17-1 | 25-17 | 7 | GOV-01, GOV-03 | TM-114 | kernel | --filter VotingSetupFormTest | ❌ W0 | ⬜ pending |
| 25-17-2 | 25-17 | 7 | GOV-01 | TM-115, TM-154 | kernel + vitest | --filter VotingSetupFormTest + GuardTest; governance-setup-form.test.ts (fraction buttons D-31, safety check field D-32, "Add new members to the approval list automatically" default D-33, proposer wording D-28/D-34) | ❌ W0 | ⬜ pending |
| 25-17-3 | 25-17 | 7 | GOV-01 | TM-113 | kernel | --filter HostPowerCheckTest + submodule suite | ❌ W0 | ⬜ pending |
| 25-18-1 | 25-18 | 8 | GOV-01, GOV-02 | TM-116 | kernel | --filter SetupApprovalsTest; SetupApproveRouteTest | ❌ W0 | ⬜ pending |
| 25-18-2 | 25-18 | 8 | UX-01 | TM-118 | vitest | governance-setup-approve.test.ts ("Confirmation 1 of 3" to "3 of 3", D-35) | ❌ W0 | ⬜ pending |
| 25-18-3 | 25-18 | 8 | GOV-01 | TM-117 | kernel | both module suites | ❌ W0 | ⬜ pending |
| 25-19-1 | 25-19 | 9 | GOV-01, GOV-02, GAS-01 | TM-119 | kernel | --filter SetupRunnerTest; gas_sponsor suite | ❌ W0 | ⬜ pending |
| 25-19-2 | 25-19 | 9 | GOV-01 | TM-120 | kernel | SetupRunnerTest + VotingSetupFormTest | ❌ W0 | ⬜ pending |
| 25-19-3 | 25-19 | 9 | GOV-01, UX-01 | TM-121 | kernel + guard | submodule suite + GuardTest | ❌ W0 | ⬜ pending |
| 25-20-1 | 25-20 | 10 | GOV-01, GAS-01 | TM-122, TM-125 | kernel | MembershipRunnerTest; MembershipQueueTest | ❌ W0 | ⬜ pending |
| 25-20-2 | 25-20 | 10 | GOV-01 | TM-124, TM-155, TM-156 | kernel | MembershipQueueTest (selected rows D-33, manager roles D-34, leaver row D-28); SignerSyncTest (signer changes, D-28 amendment) | ❌ W0 | ⬜ pending |
| 25-20-3 | 25-20 | 10 | GOV-01, UX-01 | TM-123 | kernel + guard | submodule suite + GuardTest | ❌ W0 | ⬜ pending |
| 25-21-1 | 25-21 | 11 | GOV-03 | TM-126, TM-127 | kernel | --filter GovernancePagesTest | ❌ W0 | ⬜ pending |
| 25-21-2 | 25-21 | 11 | GOV-03 | TM-128 | kernel + guard | GovernancePagesTest + GuardTest | ❌ W0 | ⬜ pending |
| 25-21-3 | 25-21 | 11 | GOV-03 | TM-126, TM-127 | kernel | both module suites (Payment rows and recipient page D-29, D-30 dates) | ❌ W0 | ⬜ pending |
| 25-22-1 | 25-22 | 12 | UX-01 | TM-129, TM-131 | kernel | --filter VoteForwarderTest; VoteForwardTest | ❌ W0 | ⬜ pending |
| 25-22-2 | 25-22 | 12 | GOV-03, UX-01 | TM-130 | vitest + kernel | governance-vote.test.ts; GovernancePagesTest | ❌ W0 | ⬜ pending |
| 25-22-3 | 25-22 | 12 | UX-01 | TM-129 | kernel (needs beta9, D-11) | GovernancePagesTest | ❌ W0 | ⬜ pending |
| 25-23-1 | 25-23 | 13 | GOV-03 | TM-134 | kernel | --filter ProposalBuilderTest; ProposalCreateTest | ❌ W0 | ⬜ pending |
| 25-23-2 | 25-23 | 13 | GOV-04 | TM-132 | kernel | ProposalBuilderTest; ProposalCreateTest | ❌ W0 | ⬜ pending |
| 25-23-3 | 25-23 | 13 | UX-01 | TM-133 | vitest + kernel | governance-propose.test.ts; submodule suite; GuardTest | ❌ W0 | ⬜ pending |
| 25-24-1 | 25-24 | 14 | GOV-04, GAS-01 | TM-135, TM-137 | kernel | --filter ExecutionPipelineTest; gas_sponsor suite | ❌ W0 | ⬜ pending |
| 25-24-2 | 25-24 | 14 | GOV-04 | TM-135, TM-136 | kernel | --filter 'FinalizeScoresTest|ModuleReceiptTest|ExecutionPipelineTest' | ❌ W0 | ⬜ pending |
| 25-24-3 | 25-24 | 14 | GOV-04, UX-01 | TM-135 | kernel | both module suites (CarryOutPanelTest: Payment rows D-29, D-30 times) | ❌ W0 | ⬜ pending |
| 25-25-1 | 25-25 | 15 | GOV-04 | TM-138, TM-139 | kernel | RelayerEventPollerTest; OrganizerAlertTest | ❌ W0 | ⬜ pending |
| 25-25-2 | 25-25 | 15 | GOV-02 | TM-138 | kernel | --filter WrongAnswerCheckTest | ❌ W0 | ⬜ pending |
| 25-25-3 | 25-25 | 15 | GOV-04 | TM-140 | kernel + gate | both suites; web3 gate | ❌ W0 | ⬜ pending |
| 25-26-1 | 25-26 | 16 | GOV-03 | TM-141 | a11y | playwright -g 'V2 open' + axe JSON zero serious/critical | ❌ W0 | ⬜ pending |
| 25-26-2 | 25-26 | 16 | GOV-03, UX-01 | TM-141, TM-142 | a11y + keyboard | playwright -g governance; ≥40 state results; 25-A11Y.md two-model review | ❌ W0 | ⬜ pending |
| 25-26-3 | 25-26 | 16 | GOV-02 | T-25-SC | relayer fork (Base Sepolia, D-10) | FORK_NETWORK=base_sepolia TEST_PATTERN='reality|watcher' npm run test:fork | ❌ W0 | ⬜ pending |
| 25-27-1 | 25-27 | 17 | GOV-03 | TM-144 | e2e labels-only | playwright -c tests/e2e-live/governance/labels.config.ts | ❌ W0 | ⬜ pending |
| 25-27-2 | 25-27 | 17 | GOV-04, UX-01 | TM-143, TM-144 | e2e list/refusal + compose | judge --list; local refusal; compose merge; php -l | ❌ W0 | ⬜ pending |
| 25-27-3 | 25-27 | 17 | GAS-01 | TM-143, TM-145 | workflow check | governance-judge.yml YAML + action age checks | ❌ W0 | ⬜ pending |
| 25-28-1 | 25-28 | 18 | all | TM-146 | release record | 25-RELEASE.md HEADs, suites, composer validate | ❌ W0 | ⬜ pending |
| 25-28-2 | 25-28 | 18 | all | TM-146 | checkpoint (Tom, TA-6) | Chosen line + TA-6 row | ❌ W0 | ⬜ pending |
| 25-28-3 | 25-28 | 18 | all | TM-146, TM-147, TM-148 | remote checks | digest resolves; PR merged; GitHub main pins digest | ❌ W0 | ⬜ pending |
| 25-29-1 | 25-29 | 19 | GOV-04 | TM-149 | live judge (CI) | 25-JUDGE.md Result: PASS, ≥8 hashes, Blockscout links | ❌ W0 | ⬜ pending |
| 25-29-2 | 25-29 | 19 | GOV-01..04, UX-01, GAS-01 | TM-149, TM-150 | independent reads | criterion 1-7 sections, zero balance, admins [] | ❌ W0 | ⬜ pending |
| 25-29-3 | 25-29 | 19 | all | — | doc check | 25-THREAT-ROWS.md TM-60+; no pending rows | ❌ W0 | ⬜ pending |

*Status: ⬜ pending · ✅ green · ❌ red · ⚠️ flaky*

Research requirement → test names are kept: SettingsBuilderTest, SafeMessage digest (TypedDataTest), settings-1271 (25-02 fork dry run, 25-03 live), MembershipQueueTest, HatsCodecTest, no-direct-hats, SetupPlannerTest, setup (fork), RealityCodecTest, GovernancePagesTest, ModuleReceiptTest, PassRuleTest, pass-rule, FinalizeScoresTest, VoteForwardTest, allowlist, cap, StewardStatus (NetworkFeeAccountTest), registration (fork), no-literal guards (GuardTest), WrongAnswerCheckTest, HostPowerCheckTest, Base Sepolia fork (25-26). Added for the 2026-11-08 rulings (D-28 to D-39): SignerSyncTest (25-20), governance-setup-form.test.ts (25-17), the regenerated setup-batch vector with its any_member variant (25-16).

---

## Wave 0 Requirements

- [ ] Fixture generator script (viem 2.57.10) and committed vectors — 25-02
- [ ] Package check for viem 2.57.10 recorded — 25-02 Task 1
- [ ] D-08 path proven on a Sepolia fork — 25-02 Task 2
- [ ] Live smoke for the D-08 gaps (Safe threshold 2, Safe-owned ENSv2 name, settings accepted) — 25-03 (D-24 hard stop for work that needs the hub smoke result: the Drupal lane from 25-11 and 25-14 on; the relayer lane does not wait for it, orchestrator ruling 2026-11-07)
- [ ] Relayer repo with node:test, stub hub, fork harness — 25-04 to 25-07 (wave 2 onward, after 25-02's package verdict; forks and the stub hub only, so it does not wait for 25-03)
- [ ] Guard tests with planted violations — 25-04 (relayer), 25-10 (gas_sponsor), 25-11 (safe_governance)

---

## Manual-Only Verifications

| Behavior | Requirement | Why Manual | Test Instructions |
|----------|-------------|------------|-------------------|
| Canvas review | GOV-03 | Design approval is Tom's call (carried-forward rule) | 25-01 Task 3, sitting A |
| Publishing go | all | One-way door (D-03, D-20) | 25-28 Task 2, sitting B |
| Unaided tester | GOV-03 / C4 | Replaced by the automated judge (D-23); a human organizer who isn't Tom tests at the Phase 35 gate | none in Phase 25 |
| Keyboard and screen-reader pass | C4 | Recorded automatically and reviewed by two models (25-26); human pass deferred to Phase 35 | none in Phase 25 |
| WaaP email member votes with zero ETH | UX-01 / C5 | Optional, not a gate (D-23); folds into Tom's existing one-minute WaaP check | none required |

---

## Validation Sign-Off

- [ ] All tasks have `<automated>` verify or Wave 0 dependencies
- [ ] Sampling continuity: no 3 consecutive tasks without automated verify
- [ ] Wave 0 covers all MISSING references
- [ ] No watch-mode flags
- [ ] Feedback latency < 30s
- [ ] `nyquist_compliant: true` set in frontmatter

**Approval:** pending
