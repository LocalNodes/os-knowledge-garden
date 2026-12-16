---
phase: 23-self-serve-onboarding
plan: PILOT-WEB3-PROVISIONING
status: partial
completed: 2026-11-24
mode: B1, B2, B3, B5, B7 done before this lane; B6 carried onto this branch; B4 kept parked; judge not run
---

# Pilot web3 provisioning summary: a sign-up site can come up with practice funds and decisions

## Build list, item by item

| Item | State | Evidence |
|---|---|---|
| B1 workflow input `web3` (off / practice) | Done on main | `3dcc70ef`; `provision-instance.yml:63,101,169,790` |
| B2 `web3_enable_failed` on fresh and resume | Done on main | `3dcc70ef` |
| B2 redeploy that fails sends one failed callback | **Carried by this lane** | `c8feca94` (from hub `lane/pilot-b6` `b970baa3`, Codex MERGE 11-12) |
| B3 `drush localnodes-web3:check` before the marker and before every ready | Done on main | `docker/entrypoint.sh:274-286` |
| B4 sign-up app sends `web3: practice` (`NUXT_PILOT_WEB3`) | **Kept parked** (decision below) | onboarding `archive/1120/onboarding/practice-for-pilots` `794307d` |
| B5 sign-up app accepts the two codes and `relayer_address` | Done, merged | onboarding `371ffc3` (#20) |
| B6 `fund-practice-relayer.yml`, one 0.1 test ETH send per practice site | **Carried by this lane** | `3a6fce99` (from `lane/pilot-b6` `e0e7c6be`..`7835e528`); the sign-up app's record side is onboarding `9fa7176` (#21) |
| B7 docs | Done on main | `CLAUDE.md` "Sign-up sites with practice funds"; `LAUNCH-RUNBOOK.md` rows |

## Why B6 was carried now

The 11-12 orchestrator note (`23-ORCH-INBOX.md`, 03:20): "Not public yet: `fund-practice-relayer.yml`, `scripts/ops/relayer-funding/*`, and the entrypoint and install-test changes on hub `lane/pilot-b6` `7835e528`. They depend on the unpublished pilot-web3 install code and go out with that slice." That install code is now on main (`3dcc70ef`), so the hold reason is gone. Code files were checked byte-identical to the reviewed tip (`git diff hub/pilot-b6 -- <file>` empty for `fund.mjs`, the workflow, its tests and `package.json`). Not carried: `governance-judge.yml` (main has the newer published version, `7f61fb1d`), the 5,107-line review transcript and the pre-move inbox files. The launch-gate todo `2026-11-12-relayer-funding-reorg-and-nonce-reservation.md` came with it. The workflow was never dispatched; nothing was sent.

## Why B4 stays parked (lane decision, 2026-11-24)

The branch inventory of 11-20 (`LH/BRANCH-INVENTORY-1120.md:375`) records the last p23 inbox entry, 11-12 17:15: "HOLD and PARKED, no further round", two MEDIUMs (an unreadable dispatch response is treated as refused and can begin teardown; older records with a renamed marker escape both limits) and one LOW, and "the saved policy was to turn practice on manually for the first few pilot sites rather than ship this branch". The flip is also gated on the proven-session routes. It is 890 lines in the sign-up app's retry and teardown state machine. Carrying it now would buy nothing a pilot can use before the owner flips it, and would cost a review cycle on code that can delete a site. The manual path (dispatch with `web3=practice`) covers the first pilots.

## Tests, run 2026-11-24 on `p23-signup` `3a6fce99` (fakes only)

- `cd scripts/ops/relayer-funding && npm ci && npm test` → `ℹ tests 39 … ℹ pass 39 … ℹ fail 0`
- `bash scripts/ops/tests/fund-relayer-workflow.test.sh` → `# 44 passed, 0 failed`
- `bash scripts/ops/tests/install-resume.test.sh` → `passed 241, failed 0`
- `ONBOARDING_DIR=repos/localnodes-onboarding bash scripts/ops/tests/provision-workflow.test.sh` → `passed: 356  failed: 0`

## Not run

Section 6, the judge, needs a hosted practice sign-up on Sepolia with CI secrets: skipped (hosting server and network). The Q4 check (one WaaP email sign-in on a hosted address) is still UNVERIFIED.
