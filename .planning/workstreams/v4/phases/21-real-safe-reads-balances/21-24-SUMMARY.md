---
phase: 21-real-safe-reads-balances
plan: 24
subsystem: safe_smart_accounts
status: complete
tags: [t7, approval-settings, chain-nonce, all-or-none, d-12, ruling-a, payment-view, admin-only, tdd, phpunit-kernel, vitest]

requires:
  - phase: 21-real-safe-reads-balances
    provides: "21-18: SafeAccountFormTrait builders (audience, viewer, signer search context), approval_fields; 21-37: SafeTransactionService::getNextNonce with the nonce lock, NonceUnavailableException; 21-09: SafeSnapshotService::current, SnapshotResult; 21-20: PaymentView::row/rowHeader/status; 21-16: flowPanel, walletErrors, isCorrectNetwork(provider, networkId); 21-21: the group payments list ordering and pager; 21-23: the resulting-set twin rule; 21-02: D-12 DEAD"
provides:
  - "SafeAccountManageForm (T7 Approval settings): Right now / Last known line from the snapshot (never 0 of), shared approvers fieldset with the viewer fixed as (you), group audience and group id for a group fund (TM-38), threshold field, save note, primary Save approval settings with data-safe-inflight-text"
  - "createConfigurationTransactions(): plans addOwnerWithThreshold / removeOwner / changeThreshold in on-chain owner order (SENTINEL for the first owner), skips twins of live proposals, one getNextNonce() before the database transaction, rows with nonces n, n+1, ... saved all or none"
  - "Read failure and save failure: an inline alert by the button from form-state storage, setRebuild(), nothing created"
  - "Technical details for administrators (read-only, collapsed, administer safe smart accounts); Payments list with PaymentView rows, 50 per page; setup-not-finished alert with Finish setting up the shared account / the group fund"
  - "js/safe-configuration-manager.js on the registry network (ruling A); the dead create-transaction call removed (D-12)"
  - "js/safe-deployment.js attaches to .safe-deploy-button (not the Deploy Safe label)"
affects: [21-25, 21-26, 21-27, 21-28, 21-29, 21-30, 21-32]

estimate:
  tokens: 95000
actuals:
  tokens: 37595      # chars/4: git diff 3bcbda9..HEAD in repos/safe_smart_accounts (135546) + tests/web3/safe-configuration-flows.test.ts (14836)
  tasks: 3
  commits: 6         # MEASURED in repos/safe_smart_accounts: git rev-list --count 3bcbda9..HEAD = 6 (includes the carried 8c7965a RED and 14137a3 WIP). fresh3: f4cce86 (before this session), 55e17ee, d9e6322, plus this docs commit
plan_head_before: "repos/safe_smart_accounts 3bcbda9; fresh3 f4cce86 (the Task 1 RED evidence commit)"
plan_head_after: "repos/safe_smart_accounts 0d091b6239b1b85bab7d2b6c2313793c8321c814; fresh3 (this docs commit)"

tech-stack:
  added: []
  patterns:
    - "Read the next nonce (and take its lock) before startTransaction(), so a rollback undoes the rows but never the lock write"
    - "Plan owner changes against the chain's owner list in order: an add goes first in the list; a removal's prevOwner is its predecessor, or SENTINEL"
    - "A failure after validation goes into form-state storage, and buildForm() shows it as an inline alert on the rebuild (setErrorByName() would throw)"
    - "Kernel form tests that expect a rebuild set the request method to POST and call rebuildForm() after processForm(), as a browser POST does"

key-files:
  created:
    - tests/web3/safe-configuration-flows.test.ts
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/tdd-red/21-24-task2-red.{json,xml} + -console.txt
  modified:
    - repos/safe_smart_accounts/src/Form/SafeAccountManageForm.php
    - repos/safe_smart_accounts/tests/src/Kernel/SafeAccountManageFormTest.php
    - repos/safe_smart_accounts/js/safe-configuration-manager.js
    - repos/safe_smart_accounts/js/safe-deployment.js
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/21-LIVE-CHECK.md

key-decisions:
  - "The group id comes from the optional group_treasury.treasury_service (duck-typed getGroupsForTreasury), not a new hook; no group_treasury edit"
  - "Must 6 (the viewer's own wallet) is refused by construction: when the viewer's linked wallet is an on-chain owner it is listed fixed as (you), never as a row"
  - "When every planned step already has a live twin, nothing is created and the status says the change is already proposed (a new sentence, flagged for 21-29)"
  - "executeConfigurationChange records a send through /execute (receipt verified, 21-13); the old code POSTed to /status, which is the read-only status route"

requirements-completed: []
---

# Phase 21 Plan 24: Approval settings (T7) Summary

**Approval settings now read the chain, propose owner and threshold changes as consecutive-nonce payments saved all or none, show admin-only details and the payments list, and the configuration JS follows the registry network.**

## Performance

- **Resumed:** 2026-11-06 on desktop-dev, from the cutover state (Task 1 RED 8c7965a and WIP 14137a3 on base 3bcbda9)
- **Tasks:** 3 of 3: Task 1 GREEN, Task 2 RED then GREEN, Task 3.

## Task Commits

repos/safe_smart_accounts (branch 21-real-reads), not pushed:
1. `8c7965a` test: approval settings (21-24) (carried from the cutover)
2. `14137a3` WIP (21-24 cutover): approver rows can start from default values (carried)
3. `33cf8fe` feat: approval settings propose changes with chain nonces (CHAIN-02, U5, U6, 21-24)
4. `9030811` test: approval settings polish (21-24)
5. `0a3bb70` feat: approval settings polish (U2, U14, U30, U34, U35, 21-24)
6. `0d091b6` refactor: configuration JS on the registry; remove dead create-transaction call (D-12, U22, 21-24)

fresh3 (main):
1. `f4cce86` Task 1 RED evidence (before this session)
2. `55e17ee` docs(21-24): Task 2 RED evidence
3. `d9e6322` test(21-24): approval settings JS on the registry network; LIVE-CHECK kept flows back on
4. the docs commit with this SUMMARY and the .continue-here.md 21-24 lines

## TDD Gate Compliance

Both REDs were recorded from the real run (`--log-junit`). `gsd-tools check tdd-red-evidence` said "RED evidence verified … GREEN authorized" for each.

| Pair | RED (from the runner) | Why it failed | GREEN (from the runner) |
|------|-----------------------|---------------|-------------------------|
| Task 1 (`8c7965a`) | 11 tests, 10 failures, 1 error (desktop, before this session) | The legacy form: Save Configuration and a table, no Right now line, one createTransaction (and chain read) per change, no rollback, no group search | `OK (11 tests, 281 assertions)` on 33cf8fe |
| Task 2 (`9030811`) | `Tests: 15, Assertions: 371, Errors: 1, Failures: 3.` | Advanced Settings inputs shown to everyone (no #access), the Recent Transactions table with inline style and arrow, a Deploy Safe button with legacy status copy | `OK (15 tests, 413 assertions)` on 0a3bb70 |

- **Tracer gate (Task 1):** no `gate` attribute, and the verify is automated only. It was re-run on the committed tree, then expanded.
- **Mutation, rollback:** with `startTransaction()` and `rollBack()` removed, `testFailedSaveRollsBackEveryRow` fails ("Failed asserting that 2 is identical to 1"). Restored before the commit.

## Verification (copied from the runners)

All PHP runs on desktop-dev, lane fresh3-p21, through `p21-phpunit.sh` / `p21-phpcs.sh`.

| Check | Result |
|-------|--------|
| Baseline, full safe_smart_accounts suite on 14137a3 (the WIP) | 571 tests; only the 11 SafeAccountManageFormTest REDs fail |
| `p21-phpunit.sh repos/safe_smart_accounts/tests`, final tree 0d091b6 | `OK (575 tests, 8199 assertions)`, exit 0 |
| `SafeAccountManageFormTest` (Task 2 verify: at least 8 tests) | `OK (15 tests, 413 assertions)` |
| vitest `tests/web3` (see Deviations: the runner) | `Test Files  5 passed (5)`, `Tests  85 passed (85)` |
| `grep -c "Save approval settings"` the form | 1 |
| `grep -c NonceUnavailableException` the form | 2 |
| `grep -c startTransaction` the form | 1 |
| awk: getNextNonce above startTransaction | exit 0 |
| `grep -c "hidden: true"` the save-failure test module info.yml | 1 |
| `! grep -nE "1e18\|number_format\|\(float\)\|0x742d\|color: #"` the form | no line |
| `node --check` + `! grep -nE "configuration/create-transaction\|createConfigurationTransaction\|alert\(\|innerHTML\|[Ss]epolia\|11155111"` the configuration JS | pass, no line |
| `! grep -rn "configuration/create-transaction"` both clones (js, php, yml) | no line |
| phpcs Drupal,DrupalPractice on the form and the test | clean |

group_treasury was not touched, so its suite was not run.

**vitest mutation check** (tests/web3/safe-configuration-flows.test.ts, 18 tests):
- `isCorrectNetwork(provider)` without the id: 9 fail.
- `eth_requestAccounts` before the `/data` fetch: 3 fail.
- The send skips the network check: 3 fail.
- The submit handler doesn't call `inFlight`: 1 fails.
Each mutant was restored, and the file is byte-identical to the committed one.

## The plan's must_haves

- **Ruling A:** every helper and the send call `isCorrectNetwork(provider, <registry id>)` first; without the id they are refused with zero wallet calls (vitest).
- **T7 copy:** "Right now: needs ‹k› of ‹n› people|organizers to approve a payment." from the snapshot ("Last known: …" after a failed read, no line when never read, never "0 of"); the shared approvers fieldset and threshold field; the save note; primary "Save approval settings".
- **Saving proposes:** chain-aware nonces from one `getNextNonce()`, all or none, "Change proposed. It shows in the list below until it's approved and sent."
- **D-12:** the create-transaction call and its export are deleted.
- **U2:** Fallback handler, Salt nonce and Enabled modules only in the collapsed, read-only "Technical details for administrators".
- **Payments:** PaymentView rows, 50 per page, "No payments yet", "Propose a payment" as a secondary link (`btn btn-default`, shown only when the route allows the viewer).
- **U35:** a pending or deploying account shows the setup-not-finished alert with "Finish setting up the shared account" (group: "…the group fund") and no approvers form.
- **UI-C 43/44:** "Saving…" in flight; a failed read or save shows the inline alert by the button and creates nothing.
- **TM-38:** the approvers search carries `context group` and the group's id on a group fund, `context personal` otherwise.
- **CHAIN-04:** the configuration JS holds no chain literal.

Carried musts (.continue-here): the multi-row save fits the 30 s nonce lock (one read, then local inserts); no twins under the 21-23 rule (`testNoTwinOfLiveOwnerChange`); the viewer's own wallet can't be removed (`testViewerCannotRemoveTheirOwnWallet`); LIVE-CHECK "Kept flows off" updated.

## Task 3: exported functions and their callers

`window.SafeConfigurationManager` keeps five exports. None has a caller in safe_smart_accounts or group_treasury (outside the file itself); SafeConfigurationService.php names the four create* helpers in doc comments only. They stay for later work (a settings change sent from its own page).

| Export | Caller |
|--------|--------|
| createAddOwnerTransaction(safeAddress, newOwner, newThreshold, networkId) | none |
| createRemoveOwnerTransaction(safeAddress, ownerToRemove, newThreshold, networkId) | none |
| createSwapOwnerTransaction(safeAddress, oldOwner, newOwner, networkId) | none |
| createChangeThresholdTransaction(safeAddress, newThreshold, networkId) | none |
| executeConfigurationChange(safeAccountId, transactionId, options) | none (settings changes are approved and sent from the payment page, transaction-manager.js) |

## New user-facing strings (for the 21-29 copy review)

From 21-UI-SPEC (already approved wording): "Approval settings", "Choose who approves payments from this account, and how many must approve.", "Right now: needs @k of @n people|organizers to approve a payment.", the save note, "Save approval settings", "Saving…", "Change proposed. It shows in the list below until it's approved and sent.", the two read-failure sentences, "Something went wrong on our side, and nothing was saved. Try saving again.", "Technical details for administrators", "Payments", "No payments yet", "When someone proposes a payment, it shows here.", "Propose a payment", "Finish setting up the shared account" / "…the group fund", "This group fund isn't set up on the public record yet.", "Finish setting it up to see its balance and approvers here.", "Payments and changes", "Previous page", "Next page", "Payments pages".

New, not in 21-UI-SPEC (please review):
- **"This change is already proposed. It shows in the list below until it's approved and sent."** (every step already has a live twin; invented here)
- "Last known: needs @k of @n people|organizers to approve a payment."
- "Nothing changed, so nothing was proposed."
- "List at least one person who approves payments." / "List at least one organizer who approves payments."
- "This shared account isn't set up on the public record yet." (the personal twin of the group sentence)
- "Setting up the shared account didn't finish." / "Setting up the group fund didn't finish."
- "Fallback handler", "Salt nonce", "Enabled modules", "None" (admin block)
- JS: "Sending the change", "Sending…", "Your wallet is sending the change.", "Change sent.", "Copy ID for this change", "This change didn't go through. Nothing changed.", "No wallet in this browser.", "The wallet is on another network." (the last two are error texts that are logged, not shown)

## Deviations from Plan

1. **[Rule 1, test harness] The Task 1 RED test was changed in the GREEN commit 33cf8fe.** `submit()` now sets the request method to POST and calls `rebuildForm()` after `processForm()`. A programmed submission is never rebuilt by core, so the alert from form-state storage could never show. The rollback test now sets the failure flag after the existing payment, so the save's own second row fails and its first row must be rolled back. Before, the flag was set first, so the existing payment counted as the first new row, and the save failed on its first row with nothing to roll back. No assertion was weakened. A phpcs-only rename: `testNoTwinOfALiveOwnerChange` became `testNoTwinOfLiveOwnerChange`.
2. **[Rule 1] executeConfigurationChange records the send through `/execute`** (receipt verified, as transaction-manager.js does). The old code POSTed `status: executed` to `/status`, which is the read-only `getTransactionStatus` route.
3. **[Handoff trap, in scope] js/safe-deployment.js** finds the setup button by its `safe-deploy-button` class instead of the "Deploy Safe" label (a file outside the plan's list).
4. **vitest runner.** `npx --no-install vitest run tests/web3` can't run in fresh3-work: there is no `node_modules` (npx refuses to fetch `vitest@5.1.0`). The tests ran with vitest **5.0.5** already in the npx cache (`~/.npm/_npx/69c381f8ad94b576`), started with `node …/vitest.mjs run --config <scratchpad config>`. The scratchpad config copies the repo's `vitest.config.ts` (environment node), because that file imports `vitest/config`, which doesn't resolve. `package.json` pins `^3.2.4`. Nothing was downloaded or installed. The tests are plain `vm` harnesses, so a 5.x pass is strong evidence, but it isn't the pinned runner.
5. **deploySafe()** now uses `Cache::invalidateTags()` and the form logger instead of `\Drupal` calls (phpcs). Its messages are unchanged.

## Known limits

- When a step's live twin uses a different threshold from the current one, the plan still simulates the current threshold. The final changeThreshold can then be one step more than needed, or missing. It only matters when a role-change proposal and a settings save overlap with different thresholds.

## Steps skipped under the orchestrator's rules

- STATE.md not edited. Not run: `state.advance-plan`, `state.update-progress`, `state.record-metric`, `state.add-decision`, `state.record-session`, `requirements.mark-complete CHAIN-02`.
- `gsd query commit` not used; the docs commit is pathspec-only.
- `roadmap update-plan-progress 21`: not run (left to the orchestrator).

## Known Stubs

None.

## Threat Flags

| Flag | File | Description |
|------|------|-------------|
| threat_flag: data-mutation | repos/safe_smart_accounts/src/Form/SafeAccountManageForm.php | Approval settings create owner and threshold proposals to the Safe's own address. They still need the current threshold's approvals and a send (T-21-63); the planned set comes from the chain's snapshot, not local copies |
| threat_flag: tightening | repos/safe_smart_accounts/src/Form/SafeAccountManageForm.php | Fallback handler, salt nonce and modules are read-only and need administer safe smart accounts (T-21-64); no form takes them any more |

## Notes for later plans

- **21-26/27:** the copy guard can add the new strings above. The legacy deploySafe() messages ("Safe deployment initiated…", and its error message with the raw exception text) are still there; only the no-JS path shows them.
- **Product note:** the setup-not-finished button also shows for a `deploying` account (as the handoff asks), but deploySafe() refuses anything not `pending`. With JavaScript the deploy flow takes the click; without it, a stuck `deploying` account gets the old error message.
- **21-30 Run 2:** approval settings on the dev site: a save (two proposals at consecutive nonces), then approve and send each from its payment page.

## Self-Check: PASSED

- Final suite (desktop): safe_smart_accounts `OK (575 tests, 8199 assertions)`, exit 0. vitest 85/85 (5.0.5, see Deviations).
- FOUND: SafeAccountManageForm.php, SafeAccountManageFormTest.php, safe-configuration-manager.js, safe-deployment.js, tests/web3/safe-configuration-flows.test.ts, tdd-red/21-24-task2-red.{json,xml} and -console.txt
- FOUND (ancestors of repos/safe_smart_accounts HEAD): 8c7965a, 14137a3, 33cf8fe, 9030811, 0a3bb70, 0d091b6; (ancestors of fresh3 HEAD): f4cce86, 55e17ee, d9e6322
