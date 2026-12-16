---
phase: 21-real-safe-reads-balances
plan: 02
subsystem: live-check
tags: [live-check, baseline, sepolia, d-01a, d-12, d-08]

requires:
  - phase: 21-real-safe-reads-balances
    provides: "21-01: HappyPathEndpointsTest (server endpoints of the kept flows)"
provides:
  - "21-LIVE-CHECK.md: baseline code identity, Run 1 / Run 1b results, D-12 = DEAD, Test Safes deferred to 21-30"
  - "The kept happy path is proven on a real group treasury on Ethereum Sepolia (D-01a)"
affects: [21-06, 21-13, 21-16, 21-24, 21-30]

actuals:
  tasks: 3
  commits: 6   # fresh3 only: 9b51c3a, ac2a2f3, 7d3a9a1, c3c9134, the Task 3 completion commit, and this SUMMARY's commit
plan_head_before: 6dd20dc3e34fd4384eb7d3f064c5a660f7cee7d8   # fresh3 (.git/gsd-plan-head-before-21-02)

key-files:
  modified:
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/21-LIVE-CHECK.md
---

# 21-02 summary: Run 1 baseline, D-12 and the test Safes

## What happened

- **Task 1** (9b51c3a, ac2a2f3): probed the live baseline on fresh3.ddev.site, recorded the code identity and wrote Tom's plain-steps Run 1 script.
- **Task 2** was Tom's run, in two parts on 2026-11-06:
  - **Run 1** on the unchanged code: (a) PASS, (b) FAIL. The group Treasury tab's deploy threw "Drupal.safeDeployment.SafeDeployer is not a constructor". group_treasury had been calling a class that safe_smart_accounts removed in 6e9cbfc (2025-12-12), and step 4 still showed "Deployment complete!" after the error. Steps (c) to (g) were blocked.
  - **Fix before Run 1b** (outside the plan, done at the orchestrator's request): group_treasury 6926ccc (deploy through `Drupal.safeSDK`, step 4 starts neutral) and safe_smart_accounts 15626cb (same panel fix on the personal form). The regression test is fresh3 cb7347a, `tests/web3/safe-deploy-flows.test.ts`, 6 tests. It was RED on Tom's exact error and is green now.
  - **Run 1b** on the fixed code:
    - (b) PASS. Group 5's pending treasury record 4 was deployed through the personal "Deploy Safe" page: Safe 0x3E852dEF104033D32EB20f45e0A82B76a37BF142, owner 0x9f08…e123, 1 of 1.
    - (c) PASS, after the dev-DB fix (see Issues).
    - (d) PASS.
    - (e) PASS: tx 0x7f8c…b04c, status 1, ExecutionSuccess.
    - (f) NOTE: the tab shows "Balance: 0 ETH" while the chain holds 0.0009 ETH. That's the mock read Phase 21 replaces.
    - (g) PASS. The save is a plain form POST.
    - (h) Deferred.
- **Task 3** (this commit): filled every Run 1 row, the D-12 line and Test Safes. The plan's automated check passes (no TBD row; D-12 starts with DEAD).

## Decisions recorded

- **D-12: DEAD.** Save Configuration posts the Drupal form, and the JS `createConfigurationTransaction()` call has no caller, so 21-24 deletes it. T7 keeps its server-side save, and the preview decision 17 fallback isn't needed.
- **Baseline flag cleared for 21-06** (orchestrator ruling, 2026-11-06). The wallet check of the group tab's own Deploy button moves to 21-30 Run 2.
- **Test Safes (D-08):** deferred to 21-30.

## Issues found (all recorded in 21-LIVE-CHECK)

- **Dev-DB drift:** safe_transaction had an installed `description` field with no column. The orchestrator fixed the dev site. The new read-only check `scripts/ops/check-entity-column-drift.php` (173608f) now runs before every live run.
- **Copy and polish, routed to plans:**
  - The SIWE message says Chain ID 1 on a Sepolia site. Phase 25 fixes it (allowed chain IDs in siwe_login).
  - Deploy success uses `alert()`. 21-16/21-18 already ban it.
  - The propose form lost its values after a server error. This goes to the 21-20 and 21-23 executors as a must, with a test.

## What 21-01 missed

HappyPathEndpointsTest covered only the server endpoints of the kept flows, not the browser JS. So the group deploy had been broken since December 2025, and the test didn't notice. The JS half now has `tests/web3/safe-deploy-flows.test.ts`. 21-22's rewrite of `treasury-deployment.js` must keep it green.

## Deviations

- Two code fixes (6926ccc, 15626cb) and a regression test landed between Run 1 and Run 1b. The orchestrator asked for them, and none of them is in this plan's files.
- Run 1b deployed through the personal page, not the group tab. It still deployed group 5's own treasury record.
- No `state.*` verbs were run, and STATE.md is untouched (concurrent-phases rule).
