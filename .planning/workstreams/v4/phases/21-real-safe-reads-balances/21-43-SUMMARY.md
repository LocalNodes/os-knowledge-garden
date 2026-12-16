---
phase: 21-real-safe-reads-balances
plan: 43
subsystem: e2e-test-infrastructure
status: complete
tags: [e2e, playwright, payments, eip-712, safe-exec, runner, anvil, CHAIN-01, CHAIN-02, CHAIN-03, CHAIN-04]
requires: ["21-42", "21-20", "21-21", "21-23", "21-34", "21-37"]
provides:
  - "tests/e2e/payments.e2e.ts: propose, approve (organizer), approve (approver), send, reload while waiting"
  - "tests/e2e/helpers/treasury.ts: proposePayment, approvePayment, sendPayment, paymentStatus, approvalsSentence, paymentPanel, readPayment, paymentId, ajaxReady, gotoPage, followLink, signIn, networkRetries"
  - "tests/e2e/read-payment.php: one safe_transaction, read-only"
  - "tests/e2e/run.sh [ethereum_sepolia|base_sepolia|all] and npm run test:e2e"
  - "tests/e2e/README.md"
affects: ["21-44", "21-45", "21-30"]
tech-stack:
  added: []
  patterns: ["per-test browser context per signer, each with its own trace and video", "record page, chain and database facts before the plan's assertions, so a failure still leaves the evidence", "one retry only for requests that change nothing, after a host network change"]
key-files:
  created:
    - tests/e2e/payments.e2e.ts
    - tests/e2e/read-payment.php
    - tests/e2e/run.sh
    - tests/e2e/README.md
  modified:
    - tests/e2e/helpers/treasury.ts
    - tests/e2e/helpers/chain.ts
    - tests/e2e/seed-e2e.php
    - tests/e2e/site/build.sh
    - tests/e2e/group-fund.e2e.ts
    - tests/e2e/link-safe.e2e.ts
    - package.json
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/e2e-evidence/INDEX.md
decisions:
  - "The relation-plugin seed step is gone: a fresh install has the plugin (21-25 fix 6); the seed only reports it, and missing is recorded as a regression"
  - "build.sh's stored RPC list trim is gone: with the full shipped list stored, a .test read with the chain stopped fails at the anvil URL only"
  - "The tracer gate let Task 2 go ahead: Task 1 failed only on product bugs the plan says to record, not on a broken test slice"
  - "Each test signs in its own browser context, instead of two contexts kept across tests, so each step has its own trace and video"
metrics:
  duration: "about 37 minutes"
  completed: 2026-11-07
actuals:
  tokens: 13700    # chars/4 over the added lines (54732 chars)
  tasks: 2
  commits: 3
plan_head_before: 03fc0f14adaafc1416d309f4fe68d37807e01002
plan_head_after: 18207f0
---

# Phase 21 Plan 43: Payments on the local chains, and one runner for the whole suite Summary

A group payment now has a wallet run on both local chains. The organizer proposes. Two
organizers approve with real typed-data signatures. The organizer sends, and the chain
moves the money.

But the payment never shows "Sent". The server's receipt check reads the old Safe 1.3.0 log
layout, and every new Safe is v1.4.1. So the `send` test fails on both chains. That's a
product bug. It's recorded below, not fixed.

`npm run test:e2e` runs the whole suite on both chain ids, records it and indexes it.

## Step 1: the lane site on the fixed code

- **Rebuilt** with `build.sh --reinstall` from committed HEADs, three times (see Deviation 3).
  The final site, used by every run below:
  - fresh3 03fc0f1, safe_smart_accounts 2fedb4b, group_treasury ed980c3, siwe_login e929122;
  - installed 2026-11-07T06:03:34Z.
  - fresh3 and SSA are past the ruling's floor (f4139ff, 4f1a2d7) because other lanes
    committed meanwhile: 77b930e and 03fc0f1 (22-27), and SSA 2fedb4b (21-25 fix 7, a test).
- **Bug B is gone.** The drift check prints `OK: every installed field of the SQL-stored
  Safe entity types has its column`. `SHOW COLUMNS` lists `description longtext`.
- **Bug A is gone.** With no manual step, `group.content_type.group_content_type_1dcae1fd5550d`
  exists: `group_type: flexible_group`, `content_plugin: 'group_safe_account:safe_account'`.
- **The opt-in plugin step is removed** (c7841ac):
  - seed-e2e.php has no `--install-relation-plugin`. It prints
    `LN_E2E_RELATION_PLUGIN=present|missing` and installs nothing.
  - seedRunGroups() has no `LN_E2E_INSTALL_RELATION_PLUGIN`. A `missing` plugin is
    recorded as a failed `relation plugin` step (a regression of fix 6).
  - No other file used the flag.
- **The 21-42 specs pass from a clean install without the flag.** After a fresh
  reinstall, group-fund.e2e.ts and link-safe.e2e.ts gave set up, fund, balances and
  link (a) on both chains: in the cleaninstall2 runs (with Deviation 1's retry noted there)
  and again in the run.sh run below. The set-up POST is the AJAX one
  (`POST 200 …/treasury/create?ajax_form=1&_wrapper_format=drupal_ajax`).
- **The RPC trim is removed** (c7841ac). The test, with no trim, the full shipped list stored
  and both chains stopped, through the product's own EthRpcClient with
  `drush --uri=https://fresh3.test`:
  ```
  ethereum_sepolia stored=["https://eth-sepolia-testnet.api.pocket.network","https://ethereum-sepolia-rpc.publicnode.com"]
  ethereum_sepolia used=["http://anvil-ethereum-sepolia:8545"]
  ethereum_sepolia READ FAILED: …RpcTransportException: JSON-RPC transport failure at anvil-ethereum-sepolia: request failed
  base_sepolia stored=[…3 URLs…]
  base_sepolia used=["http://anvil-base-sepolia:8545"]
  base_sepolia READ FAILED: …RpcTransportException: JSON-RPC transport failure at anvil-base-sepolia: request failed
  ```
  The read fails honestly. No public RPC was tried.

## What was built

- **payments.e2e.ts**, five serial tests on "E2E Pay <runId>-<network>":
  - **beforeAll:** sign in as dev 0, set up a 2-of-2 fund from the group tab (21-42's
    path), and send it 0.01 ETH. Recorded as `pay set up`.
  - **propose:** the organizer proposes 0.001 ETH to dev 3, "E2E payment <runId>".
    - The page says "Payment proposed. Organizers can now approve it." and
      "Approved by 0 of 2. Needs 2."
    - Database: the stored value is exactly `1000000000000000`.
  - **approve (organizer):** dev 0 presses "Approve payment". The panel says "You approved
    this payment. Approved by 1 of 2." The row has dev 0's approval.
  - **approve (approver):** dev 1, in its own context, approves. The panel says
    "Approved by 2 of 2." and "It's ready to send." The row has both approvals.
  - **send:** dev 0 opens the page, presses "Send payment", and waits for the panel's last
    state. It records the database row, then the chain: the Safe's nonce, the recipient's
    balance, the receipt and its ExecutionSuccess log. Then the plan's page checks, in
    order:
    - "Payment sent." and a public record link equal to the registry's `tx_url`;
    - the row is executed, has 2 approvals and nonce n;
    - after a reload, "Sent" and the same link;
    - on the fund tab, after 16 s, "Refresh balances" shows the chain's balance.
  - **reload while waiting:** propose 0.0001 ETH, two approvals, then automine off. Press
    "Send payment" and wait for the transaction in anvil's mempool. Then:
    - wait up to 20 s for the page to post the hash to `/execute`;
    - reload and note the page;
    - mine, then automine on, in a `finally`;
    - reload and note the page again.
    The plan's checks come last.
- **helpers/treasury.ts.** The payment helpers above. They wait until the transaction
  manager has bound a button (`safe-tx-processed`) before clicking it.
  - `ajaxReady()`: waits for Drupal's `data-once="drupal-ajax"` on the set-up button.
  - `gotoPage()`, `followLink()`, `signIn()`: one retry after a host network change
    (Deviation 1).
- **read-payment.php.** Prints one safe_transaction: status, to, value, nonce, hashes, and
  the approvers' addresses (never the signature bytes). Read-only.
- **run.sh.** As the plan says, plus:
  - it stops any running suite chain before `fork.sh up`, which refuses a running chain;
  - it copies each network's results file into the run's evidence folder.
  `package.json` gains only `"test:e2e": "bash tests/e2e/run.sh"`.
- **README.md.** Coverage mapped to 21-30's Run 2, how to run it, the safety rule, evidence,
  notes and the A3 outcome.

## How it was verified

- **Preconditions:**
  - @playwright/test 1.63.0 is present.
  - The 21-20, 21-21, 21-23, 21-34 and 21-37 SUMMARYs exist.
  - The fixture module isn't enabled.
  - The drift check prints OK.
- **Task 1 verify** (eth chain, payments.e2e.ts): **fails**, exit 1. propose and both
  approvals pass. send fails on finding 1. reload while waiting doesn't run (serial).
  The tracer gate re-ran it: same result (Deviation 4).
- **Task 1 acceptance:** `finally` 4, chain ids 0, the five test names 5.
- **Task 2 verify** (`bash tests/e2e/run.sh all`, run 20261107T062045Z): **fails**, exit 1.
  - Each chain: `19 passed`, `1 failed` (send), `1 skipped` (link b), `1 did not run`
    (reload while waiting), about 1 minute.
  - The results check is `false` on both chains: 8 passes and one `send` fail each.
  - INDEX.md has 4 payment rows with trace and video per chain (the plan wants 5; the fifth
    didn't run).
  - No chain container is left running.
- **Task 2 acceptance:**
  - `test:e2e` prints `bash tests/e2e/run.sh`. The package.json diff is the scripts block
    only.
  - The README names the A3 outcome and the lane rules.
  - `flock` 2, `evidence-index.mjs` 2.
- **Values seen on both chains (send):**
  - The Safe's nonce went 0 → 1.
  - The recipient gained exactly 10^15 wei.
  - Receipt status 0x1, with an ExecutionSuccess log from the Safe.
  - The row stays `pending`, with the hash and 2 approvals.
  - The panel reads "Waiting for the public record to confirm this. We'll check again when
    you open this page."
- **The DecimalItem bug didn't touch these amounts.** 10^15 and 10^14 wei have one
  significant digit. Both were stored exactly (`1000000000000000`, `100000000000000`), so no
  amount had to change.

## Base Sepolia (assumption A3): holds

On chain 84532 the same JS, with no contract addresses passed in, set up the fund, took two
typed-data approvals the server accepted, and executed the payment. The nonce, the balance,
the receipt and the ExecutionSuccess log all match. `send` fails there only on finding 1,
the same as on Ethereum Sepolia.

## Findings for the orchestrator (not fixed)

**1. No group payment ever reaches "Sent" (P1, blocks CHAIN-01..04 and 21-30 Run 2).**
- **Where:** safe_smart_accounts `ReceiptVerifier::isForSafeTxHash()`. It reads the safeTxHash
  from the log's data word 0, and its comment says "neither field is indexed". That is Safe
  1.3.0's layout. In v1.4.1, `ExecutionSuccess(bytes32 indexed txHash, uint256 payment)`
  carries the hash in `topics[1]`. Every new deploy is v1.4.1 (D-33). The deploy check in the
  same file already handles both layouts (its line 51).
- **Effect:** the payment goes through on the chain. The server calls it unverified, the row
  stays `pending`, and the page says "Waiting for the public record…" for ever.
- **Evidence** (eth chain, payment 1, execution
  0x7c23db59a35e3620d2a382ea5f3e41e891aa8d6c3ad04f6021164b62c4092aed):
  - The receipt has status 0x1 and a log from the Safe 0x3ee8…f9d4 with
    `topics: [0x442e715f…556e (ExecutionSuccess), 0xab6eb429…f48c]` and data `0x00…00`.
  - The watchdog notice: "Execution 0x7c23… on ethereum_sepolia has no ExecutionSuccess or
    ExecutionFailure from Safe 0x3EE8Aa225E3A4Bed8d30c1Ea4F8bF4752704F9D4 for safeTxHash
    0xab6eb429757d14dd73545086886ee0d9396e37c13c63ed68da6c88ebe3a7f48c, so it stays
    unverified."
  - topics[1] is that safeTxHash.
- **Step:** send. **Traces:** `e2e-evidence/runs/20261107T062045Z/<network>/payments.e2e.ts-a-group-payment-on-the-local-chain-send-e2e/`.

**2. A reload during the send loses the hash, and the page offers "Send payment" again (P2).**
- **Where:** safe_smart_accounts `js/transaction-manager.js` handleSend(). It posts the hash
  to `/execute` only after `transactionResponse.wait()`, so only after the block is mined.
- **What the run saw** (automine off, the wallet's transaction in the mempool):
  - nothing reached `/execute` in 20 s;
  - after a reload the badge read "Ready to send" and "Send payment" showed again. There was
    no waiting line;
  - after mining, the chain nonce was 1 and the transaction succeeded (0x1). The page still
    read "Ready to send", and the row was `pending` with no hash.
- **Effect:**
  - A person who closes or reloads the page mid-send leaves a sent payment that looks
    unsent. A second send would revert, and the member would pay gas for it.
  - The plan's deterministic waiting state (21-30 step f) can't happen with this JS.
- **Evidence:** `e2e-evidence/runs/reload-waiting-20261107T0617Z/` (trace, video, and the
  results excerpt). Run by itself with `-g "reload while waiting"`, because the serial run
  stops after `send`.

**3. A set-up submitted before the page's JavaScript is ready saves a fund that never deploys (P3).**
- **What:** on the first run after a reinstall, the click landed about 120 ms into the page
  load, before Drupal bound the AJAX button. The form then posted without JS:
  `POST 303 /group/1/treasury/create`.
- **Effect:**
  - It saved a `pending` safe_account with no address and no hash.
  - It redirected to "This group already has a group fund."
  - No wallet step ran.
- The tab renders pending funds through setupSection() with the manage controls (code read,
  not checked live), so it's probably not a dead end.
- It's the group-side sibling of 21-25 fix 1 (the no-JS personal deploy).
- **Evidence:** `e2e-evidence/runs/cleaninstall-20261107T0558Z/`.

**4. The shared host aborts browser requests (environment, not product).** See Deviation 1.

**Notes:**
- `read-payment.php` reads `safe_tx_hash` as empty on these rows. The verifier gets the
  expected hash some other way (its closure). Worth a look at 21-30, but not a bug in itself.

## Deviations from Plan

**1. [Rule 3 - Blocking] Requests aborted by other lanes' containers**
- **Found:** Step 1's clean runs. Link (a) failed twice: once at `/siwe/verify` ("Failed to
  fetch") and once on the link page (a blank page). Both had `net::ERR_NETWORK_CHANGED`.
- **Cause:** `ip monitor` showed a veth and its IPv6 link-local address being added just as
  a request was in flight. The container was in `ddev-fresh3-p21_default`: the main lane's
  PHPUnit runner. Chromium aborts in-flight requests on any address change. The lane can't
  isolate the browser: unprivileged network namespaces are blocked by AppArmor.
- **Fix:** one retry for page loads, link follows and the SIWE sign-in only. Each retry is
  listed in the step's results (`networkRetries`). Proposals, approvals and sends are never
  retried. The 21-42 specs now sign in through the same `signIn()`.
- **Left:** siwe.e2e.ts and wallet-guard.e2e.ts don't retry. A whole-suite run can still fail
  on this once in a while. The final run.sh run had no retries.
- **Commits:** b921177 (helpers, specs).

**2. [Rule 1 - Bug] The set-up click raced Drupal's AJAX binding**
- **Found:** Step 1, the first clean run (finding 3 is the product side).
- **Fix:** setUpGroupFund() waits for the page load and `data-once~=drupal-ajax` on the
  button. The payment buttons wait for `safe-tx-processed` the same way.
- **Commit:** c7841ac.

**3. Three reinstalls instead of one**
- 1st: the ruling's rebuild (fresh3 f4139ff, SSA 4f1a2d7, GT ed980c3). It still had the trim.
- 2nd: without the trim, for the RPC test.
- 3rd: to reproduce the clean-install failure with its logs kept. The final identity is above.

**4. The tracer gate: Task 2 went ahead after Task 1's verify failed**
- Task 1 fails only on findings 1 and 2. The plan says product failures are recorded and
  reported. The test slice works: propose, both approvals and the chain half of send pass.
  Task 2's runner, README and the A3 run don't depend on the product fix.

**5. [Rule 1 - Bug] `cast sig-event` got an RPC URL**
- cast() appended `--rpc-url`, which `sig-event` refuses. Added to the offline set
  (b921177).

**6. The send test records first, then asserts**
- It waits for the panel's final state, records the database row and the chain, then runs
  the plan's checks in the plan's order. No check was changed or dropped. A failure still
  leaves the chain facts in the results file.

**7. Contexts per test, not two kept across tests**
- The plan named context A and context B. Each test signs in its own context instead (dev 0
  or dev 1), so each step has its own trace and video. The waiting test opens a second
  context for the approver's approval.

**8. run.sh stops running chains first**
- `fork.sh up` refuses a running chain, and then tears it down. run.sh runs
  `fork.sh down all` first.

## Known Stubs

None.

## Threat Flags

None beyond the plan's register.
- T-21-114: automine is restored in a `finally`. The run.sh trap stops every chain. No
  container was left (checked).
- T-21-115: run.sh and global setup refuse while the fixture module is on.
- T-21-116: the A3 outcome is in results-base_sepolia.json and the README.
- T-21-131: run.sh holds build.sh's flock and refuses under 10 GB.
- T-21-SC: only a scripts entry in package.json. Nothing was installed.

## Disk, load and timing

- Disk: 40 GB free at the start and at the end. The evidence folder is 95 MB.
- Load: the 1-minute average peaked at about 3.9.
- run.sh all takes about 2.5 minutes: about 1 minute per chain, plus chain start-up.

## Open decisions

1. **Finding 1** blocks every payment flow, here and at 21-30. Who fixes it, and when?
   Recommendation: the main lane, test-first, before 21-44/45. Read topics[1] when the log
   has it, and data word 0 for 1.3.0. Then rebuild fresh3-e2e and rerun `npm run test:e2e`.
   The suite then checks the whole path, including "Sent" and the record link.
2. **Finding 2** decides whether 21-30 step f can be shown at all. Options:
   - (a) post the hash to the server as soon as the wallet returns it, then wait;
   - (b) keep the order and accept the gap.
   Recommendation: (a). The server already has a pending/unverified path for a hash
   without a receipt.
3. **Finding 3** (no-JS group set-up). Recommendation: handle it with 21-25's fix 1 family,
   for example refuse the no-JS submit or show the set-up state.

## Resume notes (e2e lane)

- 21-45 is next (Task A). Not started. 21-44 isn't this lane's.
- fresh3-e2e is at the final identity above. No chain is running.
- After a product fix: `bash tests/e2e/site/build.sh` (or `--reinstall`), then
  `npm run test:e2e`. Expect `send` and `reload while waiting` to be the tests that move.
- The flake in Deviation 1 depends on what the other lanes are doing. If a run fails on
  `ERR_NETWORK_CHANGED` in its trace, run it again.

## Self-Check: PASSED

Commits c7841ac, b921177 and 18207f0 are on HEAD and pushed to origin. payments.e2e.ts,
read-payment.php, run.sh and README.md exist. INDEX.md has run 20261107T062045Z.
