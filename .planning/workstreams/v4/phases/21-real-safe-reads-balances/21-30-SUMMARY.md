---
phase: 21-real-safe-reads-balances
plan: 30
subsystem: live-check, safe_smart_accounts, group_treasury, e2e
status: complete
tags: [run-2, recorded-evidence, dropped-send, create2, replaced, CHAIN-01, CHAIN-02, CHAIN-03, CHAIN-04]
requires: ["21-28", "21-29", "21-44", "21-45"]
provides:
  - "21-25 fixes 15 to 17 (dropped send, CREATE2 adoption, Replaced only when it is), test-first, in SSA and GT"
  - "Registry fields drop_after_blocks and block_seconds (shipped: ethereum_sepolia 50 / 12 s, base_sepolia 300 / 2 s)"
  - "EthRpcClient reads eth_blockNumber, eth_getTransactionByHash and eth_getLogs (read-only)"
  - "tests/e2e/send-recovery.e2e.ts: the three fixes in the browser on both chain ids"
  - "21-LIVE-CHECK: Run 2 recorded (21-30), walkthrough items resolved, Tom's optional run, the comparison with Run 1, the A3 line"
affects: ["21-31", "21-VERIFICATION", "24", "25"]
tech-stack:
  added: []
  patterns:
    - "Send checks keep their working state in key-value collections (send_watch, send_dropped, execution_scan, replaced_checked), no entity schema change"
    - "The CREATE2 address is computed server-side with protocol-kit's recipe, checked against browser deploys"
key-files:
  created:
    - repos/safe_smart_accounts/src/Safe/ChainTiming.php
    - repos/safe_smart_accounts/src/Safe/PredictedAddress.php
    - repos/safe_smart_accounts/src/Service/ExecutionFinder.php
    - repos/safe_smart_accounts/tests/src/Kernel/SendReconcileTest.php
    - repos/safe_smart_accounts/tests/src/Kernel/CreateAdoptionTest.php
    - repos/safe_smart_accounts/tests/src/Unit/Safe/PredictedAddressTest.php
    - tests/e2e/send-recovery.e2e.ts
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/21-30-SUMMARY.md
  modified:
    - repos/safe_smart_accounts/src/Service/ReceiptStatusUpdater.php
    - repos/safe_smart_accounts/src/Service/PaymentState.php
    - repos/safe_smart_accounts/src/Ui/PaymentView.php
    - repos/safe_smart_accounts/src/Rpc/EthRpcClient.php
    - repos/safe_smart_accounts/src/Entity/SafeNetwork.php
    - repos/safe_smart_accounts/src/Form/SafeNetworkForm.php
    - repos/safe_smart_accounts/src/Form/SafeAccountManageForm.php
    - repos/safe_smart_accounts/src/Controller/SafeAccountController.php
    - repos/group_treasury/src/Controller/GroupTreasuryController.php
    - html/modules/custom/localnodes_platform/modules/localnodes_web3/config/install/safe_smart_accounts.network.*.yml
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/21-LIVE-CHECK.md
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/21-25-FIXES.md
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/COVERAGE.md
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/e2e-evidence/INDEX.md
key-decisions:
  - "N per chain lives in the registry (drop_after_blocks), not code constants: a constant tripped the D-07 literal guard, and the ruling preferred the registry"
  - "A dropped send whose nonce moved is searched for its own ExecutionSuccess first (a speed-up), then failed"
  - "Until the chain search runs, a payment below the nonce with no hash reads as waiting, never Replaced"
  - "The two networks ran 5 minutes apart under one runId, because the suite now passes SIWE's nonce limit in one go"
metrics:
  started: 2026-11-07T14:20Z
  completed: 2026-11-07T17:45Z
estimate:
  tokens: 50000
actuals:
  tokens: 70000   # chars/4 over the code and test diffs in SSA/GT (about 190 KB) and the docs (about 90 KB); results JSON and INDEX rows are generated
  tasks: 6        # fixes 15, 16, 17, then the plan's three tasks
  commits: 18     # MEASURED own commits: SSA 6 (fc530c9..6711ad2), GT 4 (955684f..769688d), fresh3 8 (264c67f, 2311f70, 565ab97, e97eb22, 6c3aa40, e76a010, 48ae7e5, and the follow-up docs commit); fresh3's range also holds the reconcile/v3 merge and Phase 22 commits
plan_head_before: "fresh3 7d0d96f; SSA fc530c9; GT 955684f"
plan_head_after: "fresh3 this docs commit; SSA 6711ad2; GT 769688d"
addendum_head_before: "fresh3 2729c61; SSA 6711ad2; GT 769688d"   # fixes 18 and 19 (addendum below)
addendum_head_after: "fresh3 the addendum frontmatter commit; SSA 689c397; GT 271427e"
addendum_commits: 14   # MEASURED own commits: SSA 6 (6711ad2..689c397), GT 3 (769688d..271427e), fresh3 5 (32c4244, dcc2bd0, a329aec, 888102b, and this frontmatter commit); fresh3's range also holds Phase 22 commits from the hub
---

# Phase 21 Plan 30: Run 2 on the final code, with the three send fixes Summary

**Run 2 passed on both chain ids, on the merged reconcile/v3 base, with 28 recorded rows. The three ruled send fixes (15 to 17) landed test-first and are recorded in the browser too.**

## The three product fixes (21-25 fixes 15 to 17)

Full write-up: 21-25-FIXES.md, "Fixes 15 to 17".

| Fix | What it does | SSA RED / GREEN | GT RED / GREEN |
|---|---|---|---|
| 15. Dropped send | A stored hash no node knows after N blocks: Send comes back (same nonce), or the payment fails (nonce moved, and its own execution isn't on chain) | `eb83062` / `18acca6` | none |
| 16. CREATE2 adoption | A set-up whose deploy landed without its hash is adopted at its predicted address, only with matching owners, threshold and the owner's linked wallet | `9fb5327` / `12a3cce` | `1dbe491` / `137b427` |
| 17. "Replaced" accuracy | Before "Replaced", the Safe's ExecutionSuccess for this payment is looked for; found means Sent | `3b08fa2` / `6711ad2` | `a694ae4` / `769688d` |

- fresh3: registry timing YAMLs and fix 15 evidence `264c67f`; fixes doc and evidence `2311f70`.
- N per chain: 50 blocks on ethereum_sepolia (12 s blocks), 300 on base_sepolia (2 s blocks), about ten minutes each. Registry fields, so a site can change them.
- Each fix has its mutants in `tdd-red/21-25-fix{15,16,17}-mutants.txt`. Every mutant was caught and the files were restored byte-identical.

## The reconcile safe point (orchestrator, during this plan)

- Hub main moved to the reconcile/v3 merge (3f9c2ff, then e0cca9a). fresh3-work's main was already on it when I looked: none of my commits needed replaying (rebase-own.sh had nothing to do).
- The tracked contrib ai and gemini_provider files left fresh3-work's tree, as expected. No composer run in fresh3-work.
- **fresh3-e2e:** `site.sh code`, then `rm -rf` of the site's contrib `ai` and `gemini_provider` (LANDING.md step 1), then `build.sh --reinstall`.
  - composer upgraded siwe_login to the lock's beta8, and build.sh's link step put the link back to the `git clone --shared` copy at e929122. The other two links were unchanged.
  - One patch still can't apply: "Could not apply patch! Skipping." for the search_api views options-callback patch. The redirect patch now applies (it failed before the reconcile).
  - Core 10.6.20, Open Social 13.0.2, drupal/ai 1.4.11. DeepChatApi.php is back.
  - The settings.local.php include works: the tracked settings.php is clean in `git status`, the local file is gitignored, and the site reads `{"deny":true,"scan":true}`.
  - Fixture off (no `safe_smart_accounts_rpc_fixture:` line); drift check OK.
  - Reinstalled again at 16:57:48Z right before Run 2, so the run started on a clean database.
- **fresh3-p21 (the PHPUnit runner):** its lock differed. I copied composer.json, composer.lock and patches/ from fresh3-work, removed contrib `ai` and `gemini_provider`, and ran `ddev composer install` there. composer replaced the siwe_login link; I put it back to `../../../repos/siwe_login`. The lock now matches fresh3-work's byte for byte, and core reads 10.6.20.

## Test runs

| Run | safe_smart_accounts | group_treasury |
|---|---|---|
| After fix 15 (old lock) | OK, 700 tests | OK, 214 tests |
| After fix 16 (old lock) | OK, 710 tests | OK, 216 tests |
| After fix 17 (old lock) | OK, 715 tests | OK, 216 tests |
| **Final, on the merged lock** | **OK, 715 tests, 10784 assertions** | **OK, 216 tests, 7848 assertions** |

- vitest tests/web3: 134 passed (6 files), after each fix. No JS changed.
- phpcs (Drupal, DrupalPractice): no finding on a changed line.

## Run 2 (recorded, Task 1)

- **Rerun on the final code: 2026-11-07, passed.** Run **20261107T171900Z**, local chain mode.
- ethereum_sepolia: 26 passed, 1 skipped (link (b), fork mode only). base_sepolia: the same.
- 28 R-rows in 21-LIVE-CHECK: the 11 planned flows, plus the 3 new recovery flows, on each chain id. Every row cites a trace and a video.
- Code on the site: fresh3 6c3aa40, SSA 6711ad2, GT 769688d, siwe_login e929122.
- RPC re-probe: all five registry URLs answered with their chain ids (0xaa36a7 or 0x14a34).

The three fixes in the browser:
- **Fix 16:** with update-deployment blocked, the set-up landed without its hash. A reload of the group tab adopted the fund.
- **Fix 15:** after `anvil_dropTransaction`, nothing changed for N - 1 blocks. At N blocks the page offered "Send payment" with the note, and the second send reached "Sent".
- **Fix 17:** with /execute blocked, the send landed without its hash. The payment page showed "Sent" with the real transaction, not "Replaced".

Earlier attempts (each in INDEX.md, none a product failure):
1. 20261107T165827Z: a spec didn't parse (an apostrophe from the 21-29 copy pass). Fixed in e97eb22.
2. 20261107T165954Z: base_sepolia hit SIWE's nonce limit (30 per IP per 5 minutes).
3. 20261107T171100Z: my new spec let /execute through too early, so the page stored the hash. Fixed in 6c3aa40.

## Tasks 2 and 3

- Walkthrough items resolved: the wizard step stays an optional question; the cancelled-nonce filler is named (an organizer, by hand, in Safe{Wallet}; a sponsored no-op after Phase 25); the deploy account is proven.
- **Tom's optional run is written, as the plan's check requires. It is optional, not blocking, and nothing waits for it.** It is named here for the orchestrator, who may batch it or drop it.
- The comparison with Run 1: no Run 1 PASS became a Run 2 FAIL. Run 1's failed group-tab deploy and its "0 ETH" balance both pass now.
- A3: holds on 84532 (the same JS, registry addresses only; and fix 16's prediction matched the browser's 84532 deploy).
- SC7: partly met; the rest is carried to Phase 24 (the unaided tester and pilot), never Tom.
- The dev-site data fix row: not needed, because Run 2 ran on a fresh install.

## The assistant panel over Balances (21-29 finding 4)

- **Fixed, re-checked.** Phase 22's fix c705461 ("the collapsed chat panel is only its launcher bar") is in fresh3 main.
- Re-check on fresh3-e2e as the member, on the group fund tab, at 1280 and 390 px: the panel is collapsed, its body has height 0, its launcher bar doesn't overlap the Balances table, and no amount cell sits under it.
- Evidence: `e2e-evidence/runs/20261107T171900Z/panel/` (panel-report.json and four screenshots). The earlier screenshots are in `runs/20261107T133921Z/unaided/`.

## Deviations from Plan

1. **[Instruction] The fixes came first.** The orchestrator ruled fixes 15 to 17 into 21-30, before Run 2.
2. **[Instruction] The reconcile safe point** (above), and the second reinstall right before Run 2.
3. **[Rule 3] One runId, two invocations.** The suite now signs in more than SIWE's nonce limit allows in 5 minutes. So each network ran on its own, 5 minutes apart, with the same `LN_E2E_RUN_ID`. INDEX.md has one block per network for 20261107T171900Z.
4. **[Rule 1] Test fixes in the e2e lane:** the group-fund locator quote (e97eb22) and the recovery spec's wait (6c3aa40). Test code only; no product code changed in the lane.
5. **[Rule 2] Fix 15's moved-nonce branch looks for the payment's own execution first**, so a wallet's speed-up isn't marked failed.
6. **[Rule 3] Registry fields instead of constants for N** (the D-07 literal guard refused chain ids in code). This adds config schema and two admin form fields.
7. **The new read methods** (eth_blockNumber, eth_getTransactionByHash, eth_getLogs) were OPT-OUT in COVERAGE.md. They are INTEGRATE now, with the reason.
8. **One docs commit for Tasks 1 to 3** (e76a010) instead of three: the sections were written together.

## New user-facing strings (for the copy review)

- "The last send of this payment never reached the public record, so nothing was sent. It can be sent again." (payment page)
- Site admins only (the network form): "Send checks"; "Seconds per block"; "The network's usual time between blocks. 0 uses 1 second."; "Blocks before a lost send can be sent again"; "How many blocks a sent payment may go without a trace on the public record before it can be sent again. About ten minutes of blocks. 0 uses 300."

## Open decisions (for the orchestrator)

1. **The suite now passes SIWE's nonce limit in one go.** Options: (a) run the networks 5 minutes apart, as here; (b) raise `siwe_login.settings:flood.nonce_ip_limit` on fresh3-e2e in build.sh (test-site config, like the SIWE domain list); (c) run.sh waits between networks. Recommendation: (b).
2. **Tom's optional run:** the plan's check requires the section, but the rulings take Tom out of verification. It is written as optional and unblocking. Keep it, or drop it at 21-31.
3. **Fix 17 in lists:** a payment below the nonce that nobody opened shows "Waiting for confirmation" in the payments list until its page is opened. Should the list run the search too (one eth_getLogs per such row, once)?
4. **ExecutionFailure isn't searched** (the ruling names ExecutionSuccess). A lost send that ran and reverted reads as "Replaced" or failed. Add ExecutionFailure to the search?
5. **The personal account page now reads the chain** for a pending set-up with no hash (one getCode, throttled). The hashed `deploying` re-check on personal pages is still deferred.
6. **The browser doesn't cover the "nonce moved past without it" branches** (fix 15 failed, fix 17 Replaced). They need an out-of-app Safe transaction at the same nonce. The Kernel tests cover them. Add a browser case?

## Steps skipped under the lane rules

- No STATE.md edit, no `state.*` verb, no `requirements.mark-complete`.
- ROADMAP had no other uncommitted hunk, so `roadmap update-plan-progress 21` was run. It ticked 21-30 and also 21-45 (its SUMMARY exists) and wrote 44/46. 21-45 was unticked by hand, so Phase 21 reads **43/46**.
- Pushes to the desktop hub only. No GitHub, no drupal.org.
- fresh3-e2e is left running; no anvil chain is running.

## Known Stubs

None.

## Threat Flags

| Flag | File | Description |
|------|------|-------------|
| threat_flag: new-rpc-reads | repos/safe_smart_accounts/src/Rpc/EthRpcClient.php | Three more read methods. eth_getLogs is always filtered by the Safe's address and capped at 5,000 blocks per request and 6 requests per check. Still no send or sign method. |
| threat_flag: adoption-path | repos/safe_smart_accounts/src/Service/ReceiptStatusUpdater.php | A new way for an account to become active without a hash. It needs code at the predicted address, the stored owners and threshold on chain, the owner's linked wallet among them, and no other holder (21-19, 21-20). |

## Addendum: fixes 18 and 19, the lane nonce limit, and the rulings after 21-30 (2026-11-07)

Orchestrator rulings 2026-11-07, done in the main lane before 21-31. Write-up of the fixes: 21-25-FIXES.md, "Fixes 18 and 19".

### The two fixes (test-first)

| Fix | What it does | SSA RED / GREEN | GT RED / GREEN |
|---|---|---|---|
| 19. ExecutionFailure is searched too | A lost send whose payment ran and failed is failed with that record, never "Replaced" and never resendable. The page says it ran but failed | `b70d8b2` / `95a52a2` | none |
| 18. The payments list settles its rows | Rows below the Safe's nonce are checked as their pages check them, at most once per 15 s per account or fund, at most 5 rows per run | `d6d5bcd` / `c838c29` | `7a511b3` / `3fbb53b` |

- Follow-ups: SSA `5cd8261` (a manage-form test's older payment is marked as already searched; the full suite found that the list now reads it), SSA `689c397` and GT `271427e` (phpcs on the new tests).
- fresh3: `32c4244` (site.sh, the nonce limit), `dcc2bd0` (the recovery spec reads the list row first).
- Mutants: `tdd-red/21-25-fix18-mutants.txt` (7, all caught in the final round), `tdd-red/21-25-fix19-mutants.txt` (4, all caught).
- Answers open decisions 1, 3 and 4 above.

### The lane nonce limit (open decision 1, option b)

- fresh3-e2e's gitignored settings.local.php (written by `tests/e2e/site/site.sh`) sets `$config['siwe_login.settings']['flood']['nonce_ip_limit'] = 600;`. fresh3-e2e only.
- Proof: `drush config:get siwe_login.settings flood --include-overridden` reads `nonce_ip_limit: 600`. Without `--include-overridden` it reads 30 (the stored value).
- The tracked settings.php is clean; siwe_login's config is unchanged.
- A whole-suite run on both networks used 36 nonces in 246 seconds.
- Noted in SYNPRESS.md, e2e-evidence/README.md and tests/e2e/README.md.

### The browser rerun

- `build.sh` code sync (no reinstall), then `tests/e2e/run.sh all`: both networks back to back.
- **Run 20261107T194300Z: passed.** ethereum_sepolia 26 passed, 1 skipped; base_sepolia 26 passed, 1 skipped (link (b), fork mode only).
- Fix 18 in the browser: after the lost send hash, the list row said "Sent" before the payment page was opened, and the row was already `executed`, on both networks.
- Run 20261107T193200Z isn't counted: ethereum_sepolia's set-up hit `net::ERR_NETWORK_CHANGED` (the shared-host flake). Its payments and recovery specs passed on both networks.
- Recorded in 21-LIVE-CHECK ("Run 2 addendum: fixes 18 and 19") and in INDEX.md (a note under each run).
- Chains stopped afterwards. fresh3-e2e is running.

### Test runs

| Run | safe_smart_accounts | group_treasury |
|---|---|---|
| After fix 19 | OK, 718 tests, 10897 assertions | not run (no GT change) |
| After fix 18 | 1 error (SafeAccountManageFormTest::testFailedSaveRollsBackEveryRow), fixed in `5cd8261` | OK, 217 tests, 7897 assertions |
| **Final** (SSA 689c397, GT 271427e, fresh3-p21 on the merged lock) | **OK, 722 tests, 11006 assertions** | **OK, 217 tests, 7897 assertions** |

- vitest tests/web3: 134 passed (6 files). No JS changed.
- phpcs (Drupal, DrupalPractice) on every changed file: no finding on a changed line.

### Tom's optional run (open decision 2)

- 21-LIVE-CHECK's "Tom's optional run (21-30)" now reads "Not applicable: Tom is out of verification loops (ruled 2026-11-07)." The heading stays.
- **21-31 drops the section from the plan template.**
- **The 21-30 plan's Task 2 check now fails.** Its `<automated>` line greps that section for the ssh tunnel line, the flock line, "optional" and "not blocking". The ruled sentence has none of them. The walkthrough half of the check still passes; checks 1 and 3 pass. I didn't pad the section to satisfy the grep.

### For 21-VERIFICATION

- **Browser test gap:** no browser case covers the "nonce moved past without this payment" branches: fix 15's failed, fix 17's "Replaced", and fix 18's "Replaced" in the list. They need another Safe transaction at the same nonce, made outside the app. Kernel tests only (SendReconcileTest, TreasuryPaymentsTest).
- **Fix 19 can't be produced in the browser:** this app signs every payment with safeTxGas 0 and gasPrice 0. Safe 1.3.0 and 1.4.1 then revert the whole send when the payment's call fails (GS013), with no ExecutionFailure, and the nonce isn't used. So fix 19 guards payments made with safeTxGas or gasPrice above 0, which none are today. Kernel tests only.
- Since fix 18, the lost-send-hash browser flow is settled by the list before its page opens. The page's own search (fix 17) is covered by the Kernel tests only.

### New user-facing strings

- "This payment ran but failed, so nothing was sent. Propose it again if it's still needed." (fix 19, payment page, personal and group)
- Fix 18 adds none. No string retired.

### Deviations (addendum)

1. **[Rule 2] A row limit in fix 18:** at most 5 rows per list run. The ruling named the 15 s throttle only. The limit bounds what one view can read (each row can cost up to 9 reads). It has its own test and mutant.
2. **[Rule 1] Test fixture change after the full suite:** SafeAccountManageFormTest's older payment (nonce 2, below the chain's 3) is now marked as already searched. The list's new search used the answers queued for the save (`5cd8261`).
3. **[Rule 1] Fix 18's first tests were too weak.** With an empty mock queue, a read's error was caught and looked like no read, so "no throttle" and "no row limit" survived the first mutation round. The tests now queue the answers and assert they stay unused. Two tests were added in GREEN (the row limit, rows at the nonce).
4. **[Rule 3] Two runs.** The first (20261107T193200Z) hit the shared-host network flake on ethereum_sepolia's set-up. I reran the whole suite on both networks (20261107T194300Z) rather than one network, so the counted run is both networks back to back.
5. **[Ruling 4] The 21-30 Task 2 check fails** on the "Not applicable" section (above).
6. **The run id 20261107T194300Z is a label:** the run started at 19:37:49Z.
7. **The walkthrough line about the wizard step** said "listed in his optional run below". It now says the question goes to the orchestrator.

## Self-Check: PASSED

- FOUND (fresh3 HEAD ancestors): 264c67f, 2311f70, 565ab97, e97eb22, 6c3aa40, e76a010.
- FOUND (SSA HEAD ancestors): eb83062, 18acca6, 9fb5327, 12a3cce, 3b08fa2, 6711ad2.
- FOUND (GT HEAD ancestors): 1dbe491, 137b427, a694ae4, 769688d.
- FOUND: ChainTiming.php, PredictedAddress.php, ExecutionFinder.php, send-recovery.e2e.ts, the panel report.
- The plan's three automated checks pass on 21-LIVE-CHECK.md.

