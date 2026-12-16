---
phase: 21-real-safe-reads-balances
plan: 20
subsystem: safe_smart_accounts
status: complete
tags: [t6-personal, payment-page, payment-rows, payment-state, d-25, d-28, d-15, ruling-a, approve, send, receipt-panel, approval-panel, deploy-claim, linked-wallet, tm-35, d-01b, chain-01, chain-02, tdd, phpunit-kernel, vitest]

requires:
  - phase: 21-real-safe-reads-balances
    provides: "21-09: SafeSnapshotService::current, ChainSnapshotStore (nonce in the record), BalanceSet::rowAmount; 21-10: SafeUi (testNetworkBanner, shortId, amount, feeNote, inlineAlert, receiptPanel); 21-13: ReceiptStatusUpdater::recheckExecution, receipt_status; 21-16: flowPanel, walletErrors, Drupal.safeSDK.isCorrectNetwork(provider, networkId) / networkLabel / explorerTxUrl; 21-18: claimDeployment, the claim rules; 21-19: ownersMatch(), OWNERS_MISMATCH, the propose form's success sentence; 21-33: TokenAmount; 21-34: the sign endpoint's 403 refusals"
provides:
  - "Service\\PaymentState (service safe_smart_accounts.payment_state, args @entity_type.manager, @safe_smart_accounts.snapshot_service): evaluate(tx, safe, ?viewer) -> {key, approvals, needed, next_in_line, blocking_id, approvers, approved_by, viewer_is_approver, viewer_approved, viewer_approved_at, chain_nonce, snapshot}; KEYS; snapshot(safe) (one read per Safe per request); static nonceOf(tx)"
  - "Ui\\PaymentView (service safe_smart_accounts.payment_view; final, constructor-injected): page(tx, safe, context), row(tx, safe, context), rowHeader(), status(tx, safe, ?viewer) -> {key, label, variant}, name(tx), badge(status); BADGE_ICONS. Context keys: audience, back_url, can_send, viewer_address, payment_url (callable), proposed_message"
  - "SafeAccountController::viewTransaction delegates to PaymentView::page (re-checks a sent payment's receipt first; 404 for a payment of another account); takeProposedMessage()"
  - "js/transaction-manager.js: handleApprove (approval panel) and handleSend (receipt panel) on the kept protocol-kit calls and endpoints; focus on [data-safe-focus-on-load]"
  - "ReceiptStatusUpdater::ownersMatch() also requires the account owner's linked wallet among the on-chain owners (ownerWalletIsOnChainOwner())"
  - "Kernel PaymentViewTest (19 tests); ClaimExpiryTest 16 -> 19; group_treasury TreasuryStatesTest 10 -> 11; fresh3 vitest tests/web3/safe-transaction-flows.test.ts (17)"
affects: [21-21, 21-22, 21-24, 21-25, 21-26, 21-28, 21-29, 21-30, 21-36]

estimate:
  tokens: 100000
actuals:
  tokens: 40036      # chars/4: git diff d485083..HEAD in repos/safe_smart_accounts (139850) + 5b39fe1..HEAD in repos/group_treasury (2940) + 9740ff4..HEAD -- tests/web3 in fresh3 (17355)
  tasks: 4           # the plan's 3, plus the orchestrator's Task 0
  commits: 10        # MEASURED in repos/safe_smart_accounts: git rev-list --count d485083..HEAD = 10. repos/group_treasury: git rev-list --count 5b39fe1..HEAD = 1. fresh3: git rev-list --count 9740ff4..HEAD = 4 before this docs commit
plan_head_before: "repos/safe_smart_accounts d485083135dac3594145bd45eeae98cc701b2f42; repos/group_treasury 5b39fe1b4c0778fbc5445dfe2257087211e86d84; fresh3 9740ff4e47c95480ca9e7617af4655f5517b3a0b"
plan_head_after: "repos/safe_smart_accounts bbc3c7b3d2359de6f198c7cf737aa63b69939eec; repos/group_treasury 0ceb71085742fc8e66ca41ff02007555bbc78196; fresh3 4ece379 before this docs commit"

tech-stack:
  added: []
  patterns:
    - "Status logic in one plain service (PaymentState) and copy in one renderer (PaymentView): renderers map keys, never compare nonces"
    - "A deploy claim proves control of the Safe only through the account owner's own SIWE-linked wallet, never a stored or typed owner list"
    - "A server-known flow state (a sent payment with no receipt) renders the panel at its step on reload; the JS panel continues the same markup"
    - "The flow's network check runs on the server-sent registry id before any wallet call; no id, no wallet call"

key-files:
  created:
    - repos/safe_smart_accounts/src/Service/PaymentState.php
    - repos/safe_smart_accounts/src/Ui/PaymentView.php
    - repos/safe_smart_accounts/tests/src/Kernel/PaymentViewTest.php
    - tests/web3/safe-transaction-flows.test.ts
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/tdd-red/21-20-{task0,task0-gt,task1,task2}-red.{json,xml} + -console.txt; 21-20-task3-red-console.txt
  modified:
    - repos/safe_smart_accounts/src/Service/ReceiptStatusUpdater.php
    - repos/safe_smart_accounts/src/Controller/SafeAccountController.php
    - repos/safe_smart_accounts/safe_smart_accounts.services.yml
    - repos/safe_smart_accounts/js/transaction-manager.js
    - repos/safe_smart_accounts/css/components.css
    - repos/safe_smart_accounts/tests/src/Kernel/ClaimExpiryTest.php
    - repos/safe_smart_accounts/tests/src/Kernel/HappyPathEndpointsTest.php
    - repos/safe_smart_accounts/tests/src/Kernel/ReceiptVerifierTest.php
    - repos/group_treasury/tests/src/Kernel/TreasuryStatesTest.php
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/21-LIVE-CHECK.md
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/deferred-items.md

key-decisions:
  - "Task 0: the linked wallet is siwe_login's field_ethereum_address on the claiming SafeAccount's owner user (user_id). siwe_login writes it only from a verified SIWE sign-in or EthereumUserManager::linkVerifiedAddress() (its 'only writer' on an existing account, D-12); the field is created with no form widget. The check sits in ownersMatch(), so applyDeployment, both claimDeployment branches (including 21-19's same-hash holder rule) and recheckDeployment all need it. No owner, no valid wallet, or a wallet that isn't an on-chain owner: OWNERS_MISMATCH, nothing stored, the same fixed 400 sentence"
  - "Caller vs account owner: update-deployment's access (safeDeploymentAccess / checkSafeAccountAccess) allows the account's owner with 'manage own safe smart accounts', or anyone with 'administer safe smart accounts'. So the caller and the owner differ only for a site admin. recheckDeployment has no caller at all: it runs for any group member viewing the fund tab (GroupTreasuryController) and from TreasuryLinkForm. The check always uses the account's owner, never the caller"
  - "PaymentView is a final service with constructor injection, not a static class: the module's CLAUDE.md forbids \\Drupal::service() in classes, and a static PaymentView would need it to reach PaymentState (CLAUDE.md wins over the plan's 'static'). Method names and signatures are the plan's. The controller calls $this->paymentView->page(); 'PaymentView::page' appears in its docblock (the plan's grep)"
  - "Next in line (PaymentState): pending payment nonce == the snapshot record's nonce (BigInteger). Pending payments below the chain nonce are replaced (D-28) and never block; failed, executed and cancelled never count. With no snapshot nonce: the lowest nonce among pending (and draft) payments. blocking_id is the lowest pending nonce between the chain nonce and this one. A pending payment with a stored send hash is waiting_confirmation, decided before replaced, because a sent payment moves the Safe's nonce past its own before its receipt is read"
  - "Approvals count only signatures from current approvers (the chain-synced SafeConfiguration). Needed is the snapshot's threshold when it has values, else the configuration's, else the account's"
  - "Personal can_send: the account's owner (with 'manage own safe smart accounts') or a site admin, matching 'The person who set up this account will send it.'"
  - "Focus (21-19 deferral): viewTransaction takes 'Payment proposed. People who approve payments can now approve it.' (or the group sentence) out of the messenger, other status messages stay, and PaymentView shows it first as a role=status success alert with tabindex=-1 and data-safe-focus-on-load; transaction-manager.js focuses it once on attach"
  - "The page title (h1) is PaymentView's '#title'; the route/tab title 'Payment details' stays 21-25's"
  - "The send flow drops the old client-side can_execute pre-check: PaymentState decides when Send is offered, and the execute endpoint still refuses too few approvals"

requirements-completed: []

coverage:
  - id: D0
    description: "Task 0: a copied owner list with no own linked wallet among the owners never activates or wins; the real creator's claim activates; an owner with no linked wallet fails closed; every earlier confirmed-deploy case still activates with the owner's wallet among the owners"
    requirement: CHAIN-01
    verification:
      - kind: integration
        ref: "ClaimExpiryTest#testCopiedOwnerListWithoutOwnWalletStoresNothing, #testCopiedOwnerListFrontRunLosesToTheRealCreator, #testOwnerWithoutLinkedWalletFailsClosed; group_treasury TreasuryStatesTest#testFundWhoseOrganizerIsNotAnOwnerStaysUnconfirmed; ClaimExpiryTest, HappyPathEndpointsTest, ReceiptVerifierTest, TreasuryStatesTest, TreasuryLinkFormTest green"
        status: pass
    human_judgment: false
  - id: D1
    description: "Tracer: a pending 0.05 ETH payment with 1 of 2 approvals renders 'Payment: 0.05 ETH to 0x3C44…93BC', 'Waiting for approvals', 'Approved by 1 of 2. Needs 2.', Amount / To (Copy ID for the recipient) / What it's for / Proposed by, and an Approver / Approval table; no Nonce, TX #, Signer, Signed At, no float"
    requirement: CHAIN-02
    verification:
      - kind: integration
        ref: "PaymentViewTest#testPendingPaymentPage, #testNoTechnicalTermsOrFloats, #testControllerDelegatesToPaymentView"
        status: pass
    human_judgment: false
  - id: D2
    description: "Status mapping and rows (U14): stored statuses, waiting for confirmation, row name/amount/badge/'Approvals 1 of 2', no Nonce / TX # / arrow / style attribute, Ready to send"
    requirement: CHAIN-02
    verification:
      - kind: integration
        ref: "PaymentViewTest#testStatusMapping, #testRow"
        status: pass
    human_judgment: false
  - id: D3
    description: "One primary at a time and the T6 situations; next in line by chain nonce; failed and superseded payments never block; fallback without a snapshot; D-28 Replaced; balance alert fresh / last known / none; reload renders receipt state 3; Sent / didn't go through / cancelled; no network name; at most one primary in every state"
    requirement: CHAIN-02
    verification:
      - kind: integration
        ref: "PaymentViewTest (14 Task 2 tests)"
        status: pass
    human_judgment: false
  - id: D4
    description: "Ruling A: sign and execute call isCorrectNetwork(provider, data.network) before any wallet call and are refused with zero wallet calls without it; approval and receipt panels; 403 -> not-an-approver copy; other non-2xx -> unknown approval copy; Sent only on confirmed; focus on the propose sentence; JS source gate"
    requirement: CHAIN-02
    verification:
      - kind: unit
        ref: "tests/web3/safe-transaction-flows.test.ts (17)"
        status: pass
    human_judgment: false
  - id: D5
    description: "In the browser with a wallet: approve and send on the dev site"
    requirement: CHAIN-02
    verification:
      - kind: manual
        ref: "21-LIVE-CHECK.md Run 2 (21-30)"
        status: pending
    human_judgment: true

duration: 1h50m
completed: 2026-11-06
---

# Phase 21 Plan 20: Payment page, approve and send Summary

**One payment renderer (PaymentView over a plain PaymentState service) for the personal payment page and future group pages and lists; approve and send rebuilt on the approval and receipt panels with the Safe's own registry network checked before any wallet call; and a deploy claim that counts only when the account owner's own SIWE-linked wallet is one of the Safe's on-chain owners.**

## What was built

**Task 0, orchestrator's extra must: a deploy claim proves control of the Safe.**
- 21-19's `ownersMatch()` compared the on-chain owner set with the claiming account's stored approvers. Anyone can copy those from a pending deploy's call data.
- Now `ownersMatch()` also requires `ownerWalletIsOnChainOwner()`: the claiming SafeAccount's owner user (`user_id`) has a valid `field_ethereum_address`, and that address is one of the on-chain owners.
- Where the wallet comes from: siwe_login stores the verified address in `field_ethereum_address` on the user, lowercase (siwe_login.install creates the field; `EthereumUserManager` writes it only on a verified SIWE sign-in or through `linkVerifiedAddress()`, "the only writer of field_ethereum_address on an existing account (D-12)"). repos/siwe_login was only read.
- Covers the plain confirm (`applyDeployment`), both `claimDeployment` branches including 21-19's same-hash holder rule (`testPendingFrontRunLosesToTheRealCreator` still passes; the holder now keeps the address only if its own owner's wallet is an owner), and `recheckDeployment` (the group fund tab and the link form call it).
- No owner, no linked wallet, or one that isn't an owner: `OWNERS_MISMATCH`. Nothing is stored, and update-deployment answers the same fixed 400 sentence, which names nobody.
- **Caller vs owner:** update-deployment allows the account's owner (with `manage own safe smart accounts`) or a site admin (`administer safe smart accounts`). The caller and the owner can differ only for a site admin. A re-check has no caller at all. The rule always uses the account's owner.
- **Group funds:** the claimant is the organizer who set the fund up (`TreasuryCreateForm` / `TreasuryLinkForm` set `user_id` to the current user). Their linked wallet must be an owner.

**Task 1 (tracer) and Task 2: PaymentState and PaymentView.**
- `Service\PaymentState` holds every status and next-in-line decision (D-25). It has no Request, form or render dependency, so 21-36 can wrap it.
- `Ui\PaymentView` maps PaymentState keys to the Color § Status mapping, the T6 copy and the buttons. It never reads a nonce (the plan's grep gate passes).
- The personal page `/user/{user}/safe-accounts/{id}/transactions/{tx}` is now PaymentView's page: the test network banner, the status badge, Amount / To / What it's for / Proposed by, the Approvals sentence and the Approver / Approval table, then exactly one action area.
- Rows (`row()` + `rowHeader()`) are ready for 21-21 and 21-24.

**Task 3: approve and send in the browser.**
- Both flows fetch `/data`, then call `Drupal.safeSDK.isCorrectNetwork(provider, data.network)` before `eth_requestAccounts` or any protocol-kit call (ruling A). This re-enables the sign and execute flows 21-16 had turned off (21-LIVE-CHECK.md § "Kept flows off" updated).
- Approve uses the approval panel. Send uses the receipt panel, and "Payment sent." appears only on `receipt_status: confirmed`.
- The sign endpoint's 403 shows the not-an-approver message; any other non-2xx shows the approval's unknown-error copy.
- There is no `alert()`, no `innerHTML`, no `Drupal.message` toast and no network literal.

## How the musts are met

| Must | Where it is proved |
|------|-------------------|
| Task 0: a copied owner list never activates or wins; the real creator's claim activates | ClaimExpiryTest `testCopiedOwnerListWithoutOwnWalletStoresNothing`, `testCopiedOwnerListFrontRunLosesToTheRealCreator` |
| Task 0: no linked wallet fails closed, same 400 sentence, names nobody | ClaimExpiryTest `testOwnerWithoutLinkedWalletFailsClosed` |
| Task 0: group fund organizer not an owner never activates | group_treasury TreasuryStatesTest `testFundWhoseOrganizerIsNotAnOwnerStaysUnconfirmed` |
| Task 0: earlier positive cases still activate (fixtures give the owner a linked wallet among the owners; no assertion changed) | ClaimExpiryTest (owner wallet = CHAIN_OWNER), HappyPathEndpointsTest (3 confirmed-deploy tests use a deployer with SAFE_141_OWNER / RUN1_SIGNER), ReceiptVerifierTest `testRecheckDeployment`, TreasuryStatesTest `testDeployingWithConfirmedReceiptBecomesActive` |
| Ruling A (plan line 25) | vitest `safe-transaction-flows.test.ts`: approve and send each check `isCorrectNetwork(provider, 'base_sepolia')` after `/data` and before the wallet; with no network id, zero `ethereum:*`, `wallet:*` or `kit:*` calls |
| Focus on "Payment proposed. People who approve payments can now approve it." | Kernel `testProposedMessageTakesFocus` (alert with role=status, tabindex=-1, data-safe-focus-on-load; taken out of the messenger, other messages kept; max-age 0); vitest "moves focus to the propose success sentence once" |
| TM-35: execution stays bound to the payment's own safeTxHash | ReceiptStatusUpdater's execution path untouched; SignatureVerifierTest, ReceiptVerifierTest and HappyPathEndpointsTest green |
| No alert(); plain errors through walletErrors and flow-panel | the Task 3 grep gate and the vitest source gate; every error goes to `panel.error(walletErrors…)` |
| One primary at a time; the T6 situations; next in line by chain nonce; failed/superseded never block; D-28 Replaced; balance alert; reload state 3; Sent / didn't go through; D-15 | PaymentViewTest (19 tests) |
| 403 from the sign endpoint -> not-an-approver copy; other non-2xx -> unknown | vitest "shows the server's 403…", "shows any other refusal…" |

## Deviations from Plan

### CLAUDE.md-driven

**1. PaymentView is a service, not a static class.**
- **Why:** the module's CLAUDE.md says "Never use `\Drupal::service()` in classes - always inject via constructor". A static PaymentView would need it to reach PaymentState, the date formatter and the registry.
- **What:** `final class PaymentView` registered as `safe_smart_accounts.payment_view`, with the plan's method names and signatures (`page`, `row`, `status`, `name`), plus `rowHeader()` and `badge()`. 21-21, 21-24 and 21-36 get it from the container.
- **Grep:** the controller calls `$this->paymentView->page()`; the plan's `PaymentView::page` grep matches the controller's docblock.
- **Commit:** b6f31b1.

### Orchestrator must (Task 0, outside the plan's file list)

**2. ReceiptStatusUpdater and four test fixtures.**
- ReceiptStatusUpdater (fe49e22).
- Fixture updates (00c0f8b, 0ceb710): ClaimExpiryTest's real creator gets CHAIN_OWNER as their linked wallet. HappyPathEndpointsTest's three confirmed-deploy tests are reported by a deployer whose wallet is the chain owner (the shared owner, SIGNER, still drives the sign and execute tests). ReceiptVerifierTest `testRecheckDeployment` uses a creator with 0x820e…. TreasuryStatesTest's confirmed case is set up by an organizer with SEPOLIA_OWNER.
- Not in the orchestrator's named list, but needed: ReceiptVerifierTest `testRecheckDeployment`, HappyPathEndpointsTest's three deploy cases. No assertion was weakened or removed.

### Auto-fixed issues

**3. [Rule 2 - Security] The payment page 404s a payment that isn't the account's.**
- **Found during:** Task 1.
- **Issue:** `transactionAccess` checks access to the Safe account only. The old `viewTransaction` rendered any payment ID under any accessible account's URL.
- **Fix:** it now throws NotFoundHttpException unless the payment's `safe_account` is the route's account.
- **File:** SafeAccountController.php. **Commit:** b6f31b1.

**4. [Rule 1 - Bug] The primary button stayed disabled with its spinner after success.**
- **Found during:** review after Task 3.
- **Issue:** after "You approved this payment.", "Payment sent.", waiting for the record, or a failed receipt, the button kept "Approving…" / "Sending…".
- **Fix:** these final states hide the button. Retryable errors still restore it.
- **Commits:** dcd9129 (test), 7bbb214 (fix), 4ece379 (the pending-receipt assertion, added after the fix).

**5. [Rule 1 - Bug] A drained messenger alert in a cacheable page.**
- **Found during:** review after Task 3.
- **Issue:** the page is cached per user for 60 s, so a reload would show and focus "Payment proposed." again.
- **Fix:** a page that carries the proposed message has max-age 0, asserted in `testProposedMessageTakesFocus`.
- **Commits:** 5869fda (test), bbc3c7b (fix).

### Smaller deviations

**6. Structural CSS for the badge and stacked rows** in css/components.css (not in the plan's file list). Structure only, no colour, per D-04. The colours are in deferred-items. **Commit:** 5fb60cc.

**7. The client-side `can_execute` pre-check is gone from the send flow.** PaymentState decides when Send is offered (its next-in-line rule can disagree with the entity's `canExecute()` when an earlier payment failed). The execute endpoint still refuses too few approvals.

**8. Test tweak after RED:** with no network in `/data`, the flow passes `''` (not `undefined`) to `isCorrectNetwork`. The vitest expectation was changed to `''`. Both mean "no id", and the zero-wallet-calls assertions are unchanged (5bbf8a3).

**9. Task 2's RED:** 9 of its 14 new tests failed. The other 5 passed already, because Task 1's GREEN built PaymentState's full next-in-line logic (failed and superseded payments never block, the fallback) and the controller's focus target. They pin that logic; the RED evidence says so (tdd-red/21-20-task2-red.json).

**10. Task 3's RED** (tdd-red/21-20-task3-red-console.txt): the old JS failed every case by calling `isCorrectNetwork(provider)` with no id and then `alert()`, which is the behaviour being removed.

**11. Dev site:** `ddev drush cr` after each services or JS change (allowed). Signed-out GETs only: `/user/login` 200; a payment URL 404 (no such entity), no 500. Nothing was enabled, submitted, signed or written.

## TDD Gate Compliance

| Task | RED commit | GREEN commit | RED evidence |
|------|-----------|--------------|--------------|
| 0 (ssa) | 00c0f8b | fe49e22 | tdd-red/21-20-task0-red.json: RED_EVIDENCE_OK (3 of 19 fail on the rule) |
| 0 (gt) | 0ceb710 | fe49e22 (the rule lives in safe_smart_accounts) | tdd-red/21-20-task0-gt-red.json: RED_EVIDENCE_OK |
| 1 | fa58c02 | b6f31b1 | tdd-red/21-20-task1-red.json: RED_EVIDENCE_OK |
| 2 | 842d9ef | 5fb60cc | tdd-red/21-20-task2-red.json: RED_EVIDENCE_OK |
| 3 | eaadaca (fresh3) | abc5803 | tdd-red/21-20-task3-red-console.txt (vitest: 17 of 17 failed) |

## Threat Flags

| Flag | File | Description |
|------|------|-------------|
| threat_flag: tightening | repos/safe_smart_accounts/src/Service/ReceiptStatusUpdater.php | A confirmed deploy now also needs the account owner's SIWE-linked wallet among the on-chain owners. That closes the copied-owner-list claim (Task 0). An organizer without a linked wallet can no longer complete a deploy (see deferred-items: 21-22 should require the viewer's own wallet as an approver). |
| threat_flag: tightening | repos/safe_smart_accounts/src/Controller/SafeAccountController.php | The payment page 404s a payment ID that belongs to another account (an IDOR the old page had). |

## Known Stubs

None. The badge colours are a theme-layer follow-up (deferred-items.md § From 21-20), not a stub: the badges carry their icon and word.

## Steps skipped under the orchestrator's rule 3

- `state.advance-plan`, `state.update-progress`, `state.record-metric`, `state.add-decision` (one per key decision), `state.record-session`: not run. STATE.md was not edited.
- `requirements.mark-complete CHAIN-01 CHAIN-02`: not run.
- `gsd query commit` for the docs commit: not used, because it stages STATE.md. A pathspec-only `git commit --only` was used instead.
- `roadmap.update-plan-progress 21`: run, because ROADMAP.md had no other uncommitted hunk (see the docs commit).

## Test results (copied from the runners)

| Run | Result |
|-----|--------|
| `bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests` (final code, bbc3c7b) | `OK (556 tests, 7712 assertions)`, exit 0 (an earlier full run at 7bbb214: `OK (556 tests, 7711 assertions)`) |
| `PHPUNIT_IGNORE_CONTRIB_DEPRECATIONS=1 bash scripts/run-phpunit.sh repos/group_treasury/tests` | `OK (81 tests, 3071 assertions)`, exit 0 |
| `npx vitest run tests/web3` | `Test Files 3 passed (3)`, `Tests 57 passed (57)` |
| PaymentViewTest | `OK (19 tests, 669 assertions)` |
| ClaimExpiryTest | `OK (19 tests, 672 assertions)` |
| HappyPathEndpointsTest | `OK (31 tests, 744 assertions)` |
| ReceiptVerifierTest (incl. `testActivePreVerifierRecordIsNeverReverified`) | `OK (21 tests, 446 assertions)` |
| JsonErrorBodyTest | `OK (8 tests, 175 assertions)` |
| group_treasury TreasuryStatesTest | `OK (11 tests, 385 assertions)` |
| group_treasury TreasuryLinkFormTest | `OK (29 tests, 1214 assertions)` |
| Plan gates | `node --check` + the Task 3 grep clean; `flowPanel` 8, `receipt_status` 2, `403` 3 in transaction-manager.js; PaymentView has no nonce read and names `payment_state`; `Replaced` 1, `PaymentView::page` 1 in the controller |

## Commits

repos/safe_smart_accounts (branch 21-real-reads):
- 00c0f8b test: a deploy claim needs the owner's own linked wallet among the Safe's owners
- fe49e22 fix: a deploy claim counts only when the owner's linked wallet is a Safe owner
- fa58c02 test: payment page
- b6f31b1 feat: plain payment page renderer (U18, U30, U42, U44)
- 842d9ef test: payment actions and states
- 5fb60cc feat: payment actions and states (UI-C 29-32, D-15)
- abc5803 feat: approve and send with panels and plain errors (U19-U29)
- 7bbb214 fix: the primary button goes once a payment is approved, sent or failed
- 5869fda test: a page carrying the propose sentence is never cached
- bbc3c7b fix: a payment page carrying the propose sentence is never cached

repos/group_treasury (branch 21-real-reads):
- 0ceb710 test: a group fund confirms only for an organizer who is an owner

fresh3:
- eaadaca test: approve and send ask for the Safe's own network first (ruling A)
- 5bbf8a3 test: an empty network id reaches isCorrectNetwork as ''
- dcd9129 test: the primary button goes after an approval, a send or a failed receipt
- 4ece379 test: the send button goes while the receipt is pending
- the docs commit (this SUMMARY, 21-LIVE-CHECK.md, deferred-items.md, tdd-red/21-20-*, ROADMAP.md)

## Next

- 21-21 (group payments list and page) and 21-24 (approval settings list) use `safe_smart_accounts.payment_view` with `audience: 'group'` and a `payment_url` callable for the group route.
- 21-22 must make the group set-up form require the organizer's own linked wallet as an approver (deferred-items § From 21-20). Without it, Task 0 leaves such a fund unconfirmed.
- 21-30 Run 2: approve and send with a wallet on the dev site, from a site account whose linked wallet is an approver.

## Self-Check: PASSED

- Files: PaymentState.php, PaymentView.php, PaymentViewTest.php, tests/web3/safe-transaction-flows.test.ts, the tdd-red 21-20 files: all FOUND.
- Commits: all 10 safe_smart_accounts hashes, 0ceb710 in group_treasury and the 4 fresh3 hashes are ancestors of their HEADs.
