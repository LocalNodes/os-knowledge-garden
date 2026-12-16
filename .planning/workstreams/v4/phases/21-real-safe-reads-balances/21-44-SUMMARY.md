---
phase: 21-real-safe-reads-balances
plan: 44
subsystem: e2e-evidence, live-check
status: complete
tags: [e2e, run-2, evidence, live-check, docs, CHAIN-02, CHAIN-03, CHAIN-04]
requires: ["21-43", "21-27", "21-32"]
provides:
  - "e2e-evidence/README.md: run 20261107T111416Z on both chain ids, on the current code, with its code identity and every step's page and chain values"
  - "e2e-evidence/results-ethereum_sepolia.json and results-base_sepolia.json (copies of the run's results)"
  - "21-LIVE-CHECK.md § Run 2 split: each Run 2 step mapped to its recording and to SYNPRESS.md"
  - "group_treasury README: the TM-42 bullet tells the truth about role changes"
affects: ["21-30"]
tech-stack:
  added: []
  patterns: []
key-files:
  created:
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/e2e-evidence/README.md
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/e2e-evidence/results-ethereum_sepolia.json
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/e2e-evidence/results-base_sepolia.json
  modified:
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/e2e-evidence/INDEX.md
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/21-LIVE-CHECK.md
    - repos/group_treasury/README.md
key-decisions:
  - "First pass: fresh3-e2e was reserved for 21-30, so the docs used the older run 20261107T083751Z"
  - "Resolved: the orchestrator released fresh3-e2e (option B). The e2e lane reinstalled it on the current code and reran the suite: run 20261107T111416Z is the 21-44 evidence"
metrics:
  started: 2026-11-07T10:40Z
  completed: 2026-11-07
estimate:
  tokens: 45000
actuals:
  tokens: 19000     # chars/4 over README.md (twice, about 23 KB each) and the LIVE-CHECK split (about 6 KB, then 3 lines); the results copies and INDEX rows are generated
  tasks: 2          # plus the ruled README fix, and the rerun pass
  commits: 8        # fresh3: 194c667, 6c4f413, e6438de (SUMMARY), 94f1b6e (README drift fix), 231d7b5 (rerun evidence), 4e2b822 (split run id), plus this close-out; GT: 5b62332. The fresh3 range 963263f..HEAD also holds other lanes' commits (22-30, the 21 resume note)
plan_head_before: "fresh3 963263fc0eee7924901d103f4d9417aa39b85c7c; GT 7ddb8f1"
plan_head_after: "fresh3 this close-out commit; GT 5b62332"
---

# Phase 21 Plan 44: Run 2 recorded on the local chains Summary

**The whole recorded suite passed on both chain ids on the current code (run 20261107T111416Z). Each Run 2 step is mapped to that run and to the real-MetaMask recording. 21-30 still reruns on the final code after 21-28 and 21-29.**

## What was done

1. **The ruled docs fix** (group_treasury `5b62332`).
   - The README's TM-42 bullet said role changes don't propose owner changes. That stopped being true at 21-21.
   - It now says: becoming an organizer proposes adding the person as an approver; losing the role, or leaving, proposes removing them.
   - Each proposal uses the chain's owners and threshold, read just now, never the stored copy.
   - A removal never asks for more approvals than the owners left, and takes the previous owner from the chain's order.
   - With no chain read, nothing is proposed and the organizer is told.
   - A proposal still needs approving and sending. So the threat model's "accepted" stays true: a role change never changes the Safe by itself.
2. **Task 1, first pass** (fresh3 `194c667`, `94f1b6e`).
   - Used the older run 20261107T083751Z, because fresh3-e2e was reserved.
   - Wrote e2e-evidence/README.md and copied that run's results.
3. **Task 2** (fresh3 `6c4f413`).
   - Added "### Run 2 split: recorded on the local chains (21-44)" under the walkthrough items in 21-LIVE-CHECK.md. Additions only.
   - Eight rows, (0) to (f). The third column names SYNPRESS.md's steps where the MetaMask run covers them, and says "Not covered" elsewhere.
   - "- A3 on the local chains: holds", with the evidence.
   - Two sentences for 21-30: rerun on the final code after 21-28 and 21-29, and put its "Run 2 recorded (21-30)" section above the split.
4. **Task 1 on the current code** (the e2e lane, after the orchestrator released fresh3-e2e; fresh3 `231d7b5`).
   - Cleared the stale run lock (see below).
   - `bash tests/e2e/site/build.sh --reinstall`: exit 0 in 91 s.
   - Drift check: OK.
   - `drush pml`: 161 modules enabled, not `safe_smart_accounts_rpc_fixture`. (corrected 2026-11-07: `pml` never lists this module, because it is `hidden: true`, so this check couldn't have seen it either way. Rechecked with `drush config:get core.extension module`: no `safe_smart_accounts_rpc_fixture` line on fresh3-e2e. See gates/21-25-fixture-off-check.txt.)
   - `@playwright/test` is 1.63.0.
   - `npm run test:e2e`: run 20261107T111416Z, exit 0.
   - Copied the two results files. INDEX.md gained the run's rows (58 lines, written by run.sh).
   - Rewrote e2e-evidence/README.md for the new run: the lock and site steps, the code identity, both per-network tables with the new addresses and hashes, the A3 outcome and the findings.
5. **The split's run id** (fresh3 `4e2b822`).
   - Inside the split only: the opening paragraph now names the new run and its four SHAs.
   - Row (0) cites the new run id.
   - The note to 21-30 now says why its rerun is still needed (21-28 and 21-29 can change module code). It no longer says the split covers older code.

## The run

- Run 20261107T111416Z, 2026-11-07 from 11:14:16Z, `npm run test:e2e`, local chain mode on both networks.
- Ethereum Sepolia (11155111): 22 passed, 0 failed, 1 skipped (link (b), fork mode only).
- Base Sepolia (84532): 22 passed, 0 failed, 1 skipped (link (b), fork mode only).
- Code on the site: fresh3 `b31ce83`, SSA `415150a`, GT `5b62332`, siwe_login `e929122`.
  - Synced 2026-11-07T11:12:29Z, installed 2026-11-07T11:13:55Z.
  - Files the build discarded: none.
  - fresh3 gained two commits during the run (`cc9b063`, `101660c`). Both are planning docs only.
- The reload test still shows no "Send payment" button after fixes 12 and 13, on both networks.
  - The results record `sendButtonShown: false`, one waiting line, and "Waiting for confirmation" before the block.
- No test needed a change. No locator broke on the copy that 21-27 or fix 12 changed.
- run.sh stopped both chains. fresh3-e2e is left running for 21-30.

## The stale lock

- tests/e2e/.state/fresh3-e2e.lock said "run.sh pid 1162269 since 2026-11-07T08:37:51Z".
- `ps -p 1162269` found no such process.
- No suite run.sh or Playwright process was alive.
- `flock -n` on the file succeeded, so nothing held it.
- The text was cleared at 2026-11-07T11:12:20Z with `: > fresh3-e2e.lock`, the same step run.sh and build.sh do when they take the lock.
- After the run, the file names run.sh pid 1844550. That is normal: run.sh leaves its note, and the flock is released when it exits.

## Verification

- Task 1's automated check, on run 20261107T111416Z: PASS.
  - Both results files: 11 passes for the runId, nothing failed.
  - INDEX.md: 38 rows with a trace and a video for the run (needs 18).
  - "Code identity" present; no provider key; all four files tracked.
- Task 2's region check, after the run-id edit: PASS.
- Whole-file counts on 21-LIVE-CHECK.md after the edit: 1 line with a hex chain id, 0 lines starting "- A3: ", 0 dated rerun lines, 0 "Comparison". Unchanged.
- The diff of `4e2b822` touches only lines 233, 237 and 248, all inside the split (lines 231 to 248).

## Test runs (on SSA 415150a, GT 5b62332)

- safe_smart_accounts, full suite: OK (689 tests, 10246 assertions).
- group_treasury, full suite: OK (210 tests, 7720 assertions).
- vitest tests/web3: 125 passed (5 files). No JS changed.
- phpcs: not run. No PHP file changed; the only module change is README.md, which phpcs doesn't check.

## Deviations from Plan

1. **Resolved: the older run.** The first pass used run 20261107T083751Z, from before 21-26, 21-27 and 21-32, because fresh3-e2e was reserved for 21-30.
   - The orchestrator then released fresh3-e2e.
   - Task 1's skipped steps (reinstall, drift check, `drush pml`, the suite) are now done on the current code.
   - The evidence is run **20261107T111416Z**. The plan's first must-have is met.
2. **Resolved: the `drush pml` precondition.** It ran on the reinstalled site. The fixture module isn't enabled. (corrected 2026-11-07: `pml` never lists this module, because it is `hidden: true`, so this check couldn't have seen it either way. Rechecked with `drush config:get core.extension module`: no `safe_smart_accounts_rpc_fixture` line on fresh3-e2e. See gates/21-25-fixture-off-check.txt.)
3. **Resolved: the stale lock.** Cleared and recorded (above).
4. **[Instruction] The ruled README fix** (TM-42 bullet) came before the plan, as its own commit.
5. **[Instruction] The split was edited, not only added to.** Task 2's additions-only check passed on `6c4f413`. The orchestrator then asked for the run id to be updated inside the split. So `4e2b822` changes three lines of the split, and nothing outside it. Run against `4e2b822`, that additions-only check would now report the three changed lines. That is expected.
6. **Requirements not marked.** CHAIN-02/03/04 stay Pending: 21-30 gates phase verification. No STATE.md change.

No conflict with fixes 1 to 13 was found: this plan changes no product code. The split's step (f) describes fix 10's "pending with a hash" state as the page shows it ("Waiting for confirmation", no "Send payment").

## Findings

- No product bug in run 20261107T111416Z.
- The composer step of every build, this one included, prints "Could not apply patch! Skipping." for the views options-callback and redirect patches. It's in every earlier build log too. Not Safe-flow code, and not new.

## New user-facing strings (21-29 copy)

None. This plan changed no product code.

## Threat model

- T-21-117: only the results copies, the INDEX rows and a hand-written README are committed. No provider URL or key (checked by Task 1's key-pattern grep). Traces and videos stay under the gitignored runs/.
- T-21-118: the README records the code identity, runId and chain mode. The split still tells 21-30 to rerun on the final code.

## Self-Check

PASSED.
- FOUND: e2e-evidence/README.md, results-ethereum_sepolia.json, results-base_sepolia.json, INDEX.md (run 20261107T111416Z rows).
- FOUND (fresh3 HEAD ancestors): 194c667, 6c4f413, 231d7b5, 4e2b822.
- FOUND (GT HEAD ancestor): 5b62332.
