---
phase: "45"
slug: "fee-wallet-service-site-enrolment-and-a-fund-creation-route"
# status lifecycle: draft (seeded by plan-phase) → validated (set by validate-phase §6)
status: draft
nyquist_compliant: false
wave_0_complete: false
created: "2026-11-24"
---

# Phase 45 — Validation Strategy

> Per-phase validation contract for feedback sampling during execution. Source: 45-RESEARCH.md "Validation Architecture". Three repos, all on branch `p45-fee-wallet-routes`: relayer (`repos/gas-sponsor-relayer`), gas_sponsor (`repos/gas_sponsor`), fresh3 worktree.

---

## Test Infrastructure

| Property | Value |
|----------|-------|
| **Framework** | Relayer: `node --test` (Node 24), mutation `scripts/mutate.mjs`, fork tests `test/fork/*.fork.test.js`. gas_sponsor / localnodes_web3: PHPUnit (Drupal core `html/core/phpunit.xml.dist`): Unit on host PHP, Kernel in the DDEV sidecar through the lane runner. Entrypoint: `scripts/ops/tests/install-resume.test.sh` (bash, stubbed drush). |
| **Config file** | `repos/gas-sponsor-relayer/package.json`; `html/core/phpunit.xml.dist`; lane runner `45-run-test.sh` (Wave 0, lock `/tmp/ln-p45-phpunit.lock`, load ≤ 12 and ≥ 6 GB available, waits ≤ 15 min) |
| **Quick run command** | relayer: `cd repos/gas-sponsor-relayer && TEST_PATTERN=<suite> npm test`; PHP: the single test file of the task |
| **Full suite command** | relayer `npm test` + mutation run of the new/changed ids; gas_sponsor Unit directory; localnodes_web3 affected Kernel classes; `bash scripts/ops/tests/install-resume.test.sh`; `scripts/ci/check-web3-gates.sh` |
| **Estimated runtime** | relayer suite ~10 s; mutation run minutes; PHP Unit ~1 min; Kernel classes several minutes each |

---

## Sampling Rate

- **After every task commit:** the file-scoped test of that task.
- **After every plan wave:** the full suite of each repo the wave touched (relayer `npm test` always; mutation run of the changed ids).
- **Before `/gsd-verify-work`:** relayer `npm test` green, mutation all caught for new and changed ids, PHP Unit green, affected Kernel classes green, entrypoint test green, web3 gate script green — all on the same final refs.
- **Max feedback latency:** 60 s for unit tests; Kernel runs follow the machine rule.

---

## Per-Task Verification Map

Filled by the planner per task; criteria from research (P45-SC1..SC8) and CONTEXT D-01..D-23.

| Criterion | Behaviour | Type | Command | File exists | Status |
|-----------|-----------|------|---------|-------------|--------|
| P45-SC1 (D-02, D-17) | two networks, same site and group, independent slots and quotas; old-schema DB migrates in place; `?chainId=`, `chain_id_required`, 404 shape | unit | `npm test` | ❌ W0 | ⬜ pending |
| P45-SC2 (D-03, D-16) | repeat answers the stored address with zero prediction calls; other intent 409 | unit | `npm test` | ❌ W0 | ⬜ pending |
| P45-SC3 (D-04, D-15) | balance 0 / insufficient estimate / -32003 each give 502 `payer_empty`, nothing reserved or left open | unit + fork | `npm test`; fork test with local anvil | ❌ W0 | ⬜ pending |
| P45-SC4 (D-05, D-20) | bind 201/200/409, 400s, 401, web3-off 503, no rebind route, creation and `GET /creations` read the bound site; operator siteUuid wins | unit | `npm test` | ❌ W0 | ⬜ pending |
| P45-SC5 (D-06, D-07, D-21) | shipped policy valid and on with self-binding; testnet guard over networks.json; groups empty = all, non-empty = allow-list | unit | `npm test` | changes | ⬜ pending |
| P45-SC6 (D-09, D-10, D-18) | client maps each status; enrolment never under `/send/`; fixture scenarios; enrolment fixture identical in both repos; contract blob `b98a3089` unchanged | unit | PHP single file | ❌ W0 | ⬜ pending |
| P45-SC7 (D-11, D-19, D-23) | enrol service codes; drush output sweep (no token/key); cron catch-up and stop; entrypoint fresh/resume/redeploy non-fatal | unit + kernel + bash | PHP; runner; `bash scripts/ops/tests/install-resume.test.sh` | ❌ W0 / extend | ⬜ pending |
| P45-SC8 (D-13, D-14, D-22) | keyless fork rehearsal runs; evidence sweep finds no key or token; owner list written | script | rehearsal driver | ❌ W0 | ⬜ pending |
| P45-SC9 (D-27, D-28, D-31) | a fund the fee service did not create is covered once its approvers sign one listing, checked by the fund itself; bound site and practice networks only; `coversSafe()` says yes for it; the card asks approvers in plain words and never asks a member to pay | unit + fork + kernel + node | `npm --prefix repos/gas-sponsor-relayer test`; fork file; mutate M212-M219; runner (gas_sponsor, group_treasury); `node --test tests/js/*.test.mjs` | ❌ W0 (45-12 to 45-15) | ⬜ pending |
| P45-SC10 (D-35 to D-39) | a send, or the voted path's execute, that the fee account cannot pay is answered payer_empty before anything is reserved (empty and little-left), never for a send that reverts on its own or one already queued; an estimate that cannot be had is fee_estimate_failed; the site tells it apart with SponsorFeeAccountEmptyException; no balance figure | unit + mutation | `npm --prefix repos/gas-sponsor-relayer test`; mutate M241-M256; runner on gas_sponsor | ❌ W0 | ⬜ pending |

*Status: ⬜ pending · ✅ green · ❌ red · ⚠️ flaky*

---

## Wave 0 Requirements

- [ ] `repos/gas-sponsor-relayer/test/helpers/fork.js` — local, non-forking anvil allowed for the safe-create fork test (D-22)
- [ ] `tests/e2e/fork/compose.yaml` — `LN_FORK_IMAGE` override (D-22)
- [ ] New relayer tests (site binding, migration, per-network slots, empty payer), mutants M168+, README
- [ ] Enrolment fixture in both repos with matching pins
- [ ] gas_sponsor interface, fixture implementation, tests
- [ ] localnodes_web3 service, drush command, cron catch-up, tests
- [ ] `install-resume.test.sh` explicit enrol arm and checks
- [ ] `45-run-test.sh` lane runner and the lane DDEV project (untracked config)
- [ ] Rehearsal driver and evidence sweep

---

## Manual-Only Verifications

| Behavior | Requirement | Why Manual | Test Instructions |
|----------|-------------|------------|-------------------|
| Live Sepolia practice run | D-14 | Needs a published image, a digest bump in phase 42's file, pushes and a funded practice fee wallet: owner items | Owner list in the phase summary; run after those items |
| Real Sepolia node behaviour for an empty payer | D-15 | No public RPC contact from this lane | First step of the live run |

---

## Validation Sign-Off

- [ ] All tasks have `<automated>` verify or Wave 0 dependencies
- [ ] Sampling continuity: no 3 consecutive tasks without automated verify
- [ ] Wave 0 covers all MISSING references
- [ ] No watch-mode flags
- [ ] Feedback latency < 60s for unit tests
- [ ] `nyquist_compliant: true` set in frontmatter

**Approval:** pending
