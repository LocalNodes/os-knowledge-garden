---
phase: 21-real-safe-reads-balances
plan: 23
subsystem: group_treasury
status: complete
tags: [t5-group, propose, token-amount, chain-nonce, d-16, d-26, payment-draft, private-tempstore, role-change, signer-sync, group-visibility, d-15, d-28, tdd, phpunit-kernel, vitest]

requires:
  - phase: 21-real-safe-reads-balances
    provides: "21-19: SafeTransactionFormTrait T5 builders with audience, ErrorSummaryTrait; 21-37: SafeTransactionService::getNextNonce, NonceUnavailableException, SafeTransaction::preSave D-16 force; 21-20: PaymentView proposed_message alert; 21-21: group payments list and page, role-change nonce, TreasuryAccessControlHandler view access; 21-22: hook_safe_smart_accounts_signer_candidates (group + personal); 21-17: group_treasury/treasury_forms (data-inflight-text, data-group-treasury-focus); 21-09: SafeSnapshotService, ChainSnapshotStore"
provides:
  - "TreasuryTransactionProposeForm on the T5 builders (audience group): TokenAmount at the native decimals, getNextNonce, organizers intro and balance help from the snapshot, error summary, D-16 admin-only technical block, messenger + setRebuild on a failed nonce read or save, redirect to group_treasury.transaction_view"
  - "D-26 seam: TreasuryTransactionProposeForm::DRAFT_COLLECTION = 'group_treasury.payment_draft' (PrivateTempStore), DRAFT_ID_PATTERN ^[A-Za-z0-9_-]{1,64}$; only ?draft=<id> is read; value {group:int, to, amount, description, token?}; defaults only; draft deleted after a successful submit; token draft -> empty amount + info note"
  - "GroupTreasuryController::viewTransaction passes the group success sentence as PaymentView's proposed_message and marks it data-group-treasury-focus with group_treasury/treasury_forms"
  - "group_treasury.module: _group_treasury_sync_signers() under a Throwable guard; _group_treasury_owner_change() (slot-exact decode of add/remove/swap/changeThreshold); _group_treasury_live_owner_changes(); _group_treasury_known_chain_nonce() (snapshot store, no RPC); _group_treasury_pending_change_to() (same resulting signer set); _group_treasury_withdraw_changes() (tail delete / cancel)"
  - "TreasuryAccessControlHandler: every treasury route also needs view access to the group itself"
  - "GroupTreasuryProposeBlock: 'Propose a payment', only on an active fund whose network the registry knows"
affects: [21-24, 21-26, 21-27, 21-28, 21-29, 21-30, 21-32]

estimate:
  tokens: 75000
actuals:
  tokens: 25956      # chars/4: git diff 167b39a..HEAD in repos/group_treasury (98671) + 32f0316..HEAD in repos/safe_smart_accounts (1570) + tests/web3/group-treasury-forms.test.ts (3583)
  tasks: 6           # the orchestrator's Task 0 (A and B), the plan's Tasks 1-3, the carried musts (#33 test, api.php, vitest)
  commits: 11        # MEASURED in repos/group_treasury: git rev-list --count 167b39a..HEAD = 11. repos/safe_smart_accounts: 1 (32f0316..HEAD). fresh3: 1 code-test commit (00a89db) + this docs commit
plan_head_before: "repos/group_treasury 167b39aede9bac57022a76da95f658f15de51139; repos/safe_smart_accounts 32f031672da55b0182e0cf71627d6cc5c4e07ed1; fresh3 25843d271be6d77a8f758787289b7e005ba90db3"
plan_head_after: "repos/group_treasury 5df7a87; repos/safe_smart_accounts 3bcbda9; fresh3 (this docs commit)"

tech-stack:
  added: []
  patterns:
    - "A prefill seam reads one query key, resolves it through owner-scoped PrivateTempStore, and only sets #default_value; the existing validators and the person's own submit stay the only way to create"
    - "Role-change side effects run inside entity hooks under a Throwable guard; anything that reads the chain is bounded by the RPC client's timeouts, and bookkeeping (dedupe, withdrawal) reads only stored state"
    - "Owner-change calldata is compared slot by slot, never by substring"
    - "Treasury routes AND the group's own view access, so fund visibility follows group visibility"

key-files:
  created:
    - repos/group_treasury/tests/src/Kernel/TreasuryProposeFormTest.php
    - repos/group_treasury/tests/src/Kernel/PersonalRecipientByGroupTest.php
    - tests/web3/group-treasury-forms.test.ts
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/tdd-red/21-23-{task0a,task0b,task1,task3}-red.{json,xml} + -console.txt, -cmd.txt
  modified:
    - repos/group_treasury/src/Form/TreasuryTransactionProposeForm.php
    - repos/group_treasury/modules/social_group_treasury/src/Plugin/Block/GroupTreasuryProposeBlock.php
    - repos/group_treasury/src/Controller/GroupTreasuryController.php
    - repos/group_treasury/src/Access/TreasuryAccessControlHandler.php
    - repos/group_treasury/group_treasury.module
    - repos/group_treasury/tests/src/Kernel/MembershipChangeNonceTest.php
    - repos/group_treasury/tests/src/Kernel/TreasuryPaymentsTest.php
    - repos/safe_smart_accounts/safe_smart_accounts.api.php
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/deferred-items.md
    - .planning/WINDOWS.md (#33 fixed)

key-decisions:
  - "A3 approach: a role change reversed before approval withdraws its own unapproved proposal (addOwnerWithThreshold for a demotion or departure, removeOwner for a re-promotion of that address). If it holds the fund's highest stored nonce it is deleted, so the next proposal reuses the nonce. If a later payment is already behind it, it is set to cancelled ('Cancelled' badge, 'This payment was cancelled.'), because deleting it would leave a gap. An approved change is left for the approvers. A change below the fund's last known nonce is Replaced (D-28) and is never touched. No chain read, no lock"
  - "A2: a duplicate is a live change (pending or draft, no send hash, not below the last known chain nonce) whose resulting signer set equals the new one's, computed from the SafeConfiguration signers and the slot-decoded change. This replaces the stripos match, which read an address in removeOwner's prevOwner slot as the removed owner, and which let a Replaced change block a re-proposal"
  - "The last known chain nonce for A2/A3 comes from ChainSnapshotStore, never SafeSnapshotService::current(), so a role save never triggers a full Safe read"
  - "A1: the whole sync runs inside try/catch(\\Throwable); before, only the dispatch was guarded and only \\Exception, so an \\Error from an RPC client rolled back the role save"
  - "B1: treasury routes (tab, propose, manage, payment page) AND $group->access('view'); a secret group's fund stays hidden even if the outsider role holds view group_treasury"
  - "The group form no-form states (no fund, not active, network not in the registry) reuse 21-UI-SPEC copy with a 'Back to the group fund' link"
  - "#33's proof lives in group_treasury (PersonalRecipientByGroupTest), not safe_smart_accounts: the personal candidates hook needs Group to boot (the same reason as 21-19's GroupFundNotPersonalTest). It drives safe_smart_accounts' own SafeTransactionForm"
  - "Role-change success copy ('Transaction proposed … Transaction #@id') is not replaced: the copy table has only the failure sentence for role changes. Left for 21-27"

requirements-completed: []

coverage:
  - id: D1
    description: "Tracer: a member proposes 0.05 ETH 'Tools' at chain nonce 2 -> value 50000000000000000, nonce 2, operation 0, gas NULL, data 0x, pending; redirect to group_treasury.transaction_view; 'Payment proposed. Organizers can now approve it.' with no nonce"
    requirement: CHAIN-02
    verification:
      - kind: integration
        ref: "TreasuryProposeFormTest#testMemberProposesExactWeiAtChainNonce"
        status: pass
    human_judgment: false
  - id: D2
    description: "A failed nonce read or save creates nothing, shows the plain message and keeps what was typed (Run 1b note)"
    requirement: CHAIN-02
    verification:
      - kind: integration
        ref: "TreasuryProposeFormTest#testNonceReadFailureCreatesNothingAndKeepsValues, #testSaveFailureKeepsValues"
        status: pass
    human_judgment: false
  - id: D3
    description: "D-16: a member reaches no Data/Operation/Gas element and a hand-post of operation=1, gas 300000, data saves Call, NULL, 0x; a site admin gets the collapsed block and DelegateCall"
    requirement: CHAIN-02
    verification:
      - kind: integration
        ref: "TreasuryProposeFormTest#testNonAdminHandPostIsForcedToCall, #testAdminGetsDelegateCallWhenChosen"
        status: pass
    human_judgment: false
  - id: D4
    description: "Plain fields and copy, intro with 'Needs 2 of 3 organizers' from a fresh snapshot and first sentence only when never read, 10 validation cases with the summary and no jargon, typed co-member name in the group"
    requirement: CHAIN-01
    verification:
      - kind: integration
        ref: "TreasuryProposeFormTest#testPlainFieldsAndCopy, #testIntroWithFreshSnapshot, #testIntroWhenTheSnapshotIsMissing, #testValidationMessages (10), #testRecipientByNameInsideTheGroup"
        status: pass
    human_judgment: false
  - id: D5
    description: "D-26: own draft prefills and creates nothing; another user's draft, query-string values, another group's, malformed and unknown ids prefill nothing; ?draft=d1&amount=9 gives 0.05; submit creates exactly one and deletes the draft; a token draft leaves the amount empty with the note"
    verification:
      - kind: integration
        ref: "TreasuryProposeFormTest#testOwnDraftPrefillsWithoutCreatingAnything, #testAnotherUsersDraftIsIgnored, #testQueryStringValuesAreIgnored, #testSubmitCreatesOnePaymentAndDeletesTheDraft, #testIgnoredDraftRendersEmpty (3), #testTokenDraftLeavesTheAmountEmptyWithNote"
        status: pass
    human_judgment: false
  - id: D6
    description: "Focus after propose: the member's payment page carries the alert with data-group-treasury-focus and tabindex -1, treasury_forms attached, no transaction_manager; the JS focuses it once and shows 'Proposing…' on the submitter"
    verification:
      - kind: integration
        ref: "TreasuryProposeFormTest#testProposedMessageTakesFocusOnTheMemberPage"
        status: pass
      - kind: unit
        ref: "tests/web3/group-treasury-forms.test.ts (2)"
        status: pass
    human_judgment: false
  - id: D7
    description: "Task 0A: A1 timeout/throwable never breaks the role save; A2 no twin for the same signer set, prevOwner slot not the owner, Replaced doesn't block; A3 reversal before approval leaves no stray (tail delete, cancel when a later payment is behind), approved/Replaced left alone"
    requirement: CHAIN-02
    verification:
      - kind: integration
        ref: "MembershipChangeNonceTest (13)"
        status: pass
    human_judgment: false
  - id: D8
    description: "Task 0B: outsiders of a closed and a secret group get neither the list nor a payment page; a member sees no Approve/Send and no registry label"
    verification:
      - kind: integration
        ref: "TreasuryPaymentsTest#testOutsiderOfClosedGroupIsRefused, #testOutsiderOfSecretGroupIsRefused, #testReadyPaymentForMemberAndOrganizer, #testMemberPaymentPageCarriesNoNetworkLabel"
        status: pass
    human_judgment: false
  - id: D9
    description: "WINDOWS #33: the personal propose form finds a co-member by typed name, and not someone sharing no group"
    verification:
      - kind: integration
        ref: "PersonalRecipientByGroupTest#testCoMemberNameResolvesOnThePersonalForm"
        status: pass
    human_judgment: false
  - id: D10
    description: "Propose block label and visibility rule"
    verification:
      - kind: other
        ref: "grep 'Propose a payment' and no 'Propose Transaction' in GroupTreasuryProposeBlock.php"
        status: pass
      - kind: manual
        ref: "21-28 Playwright on a group page (no Kernel test: Open Social's _social_group_get_current_group())"
        status: pending
    human_judgment: true

duration: 41min
completed: 2026-11-06
---

# Phase 21 Plan 23: Propose a payment (T5 group) Summary

**Members and organizers now propose a group payment in plain words on the same builders as the personal form: who receives it, the amount in ETH parsed exactly, and what it's for. The nonce comes from the chain under the nonce lock, technical fields are for site admins only, and a server error keeps what was typed. After proposing, the group payment page shows and focuses "Payment proposed. Organizers can now approve it." even for a member. A private draft (D-26) can prefill the form for its owner without creating anything. Before that, the orchestrator's Task 0: organizer role changes can no longer break a role save, propose twins, or leave stray proposals when reversed, and a group's payments now follow the group's own visibility.**

## Performance

- **Started:** 2026-11-06T21:37Z (bases: group_treasury 167b39a, safe_smart_accounts 32f0316, fresh3 25843d2)
- **Completed:** about 23:00Z (about 41 min of work to the last code commit, then the desktop suites)
- **Tasks:** Task 0A and 0B (orchestrator), then the plan's Tasks 1 to 3, then the carried musts. Each behaviour task was a RED commit, then a GREEN commit. Task 2 (a label and a visibility rule in an Open Social block) has grep checks and the full suite, as planned.

## Task Commits

repos/group_treasury (branch 21-real-reads), not pushed:
1. `e72cb38` test: role-change approver sync fails soft, no twins, no strays (21-23)
2. `bce6699` fix: role-change approver sync never fails, never twins, withdraws reversals (21-23)
3. `796d231` test: group payments follow group visibility; members get no controls (21-23)
4. `aa1de82` fix: the group fund follows the group's own visibility (B1, 21-23)
5. `5eba8bf` test: group propose form (21-23)
6. `30767e7` feat: plain group propose form; D-16 admin-only technical fields (U8-U13, D-16, 21-23)
7. `78492ea` test: propose form prefills from the owner's draft only (D-26, 21-23)
8. `eae6341` fix: propose block label (U13, 21-23)
9. `ec3b584` feat: propose form prefill from a private draft (D-26, 21-23)
10. `c960a9d` test: the personal propose form finds a co-member by name (WINDOWS #33, 21-23)
11. `5df7a87` style: coding standards on the 21-23 files (test names without one-letter words, arrays wrapped, doc comment capitals; no behaviour change)

repos/safe_smart_accounts (branch 21-real-reads), not pushed:
1. `3bcbda9` docs: the group signer-candidates context needs membership, not manage (21-23)

Why safe_smart_accounts was touched: the api.php hook example said the group context requires "may manage that group's fund"; group_treasury's hook (21-22) returns members to any member. A doc-only fix, the one must that needed this clone.

fresh3 (main):
1. `00a89db` test: group fund forms focus the propose alert and show Proposing… (21-23)
2. the docs commit with this SUMMARY, the 21-23 tdd-red files, deferred-items.md, WINDOWS.md (and ROADMAP.md if its progress command changes it)

## TDD Gate Compliance

Each RED was recorded from the real run (`--log-junit`) and checked with `gsd-tools check tdd-red-evidence`. Each returned `RED evidence verified … GREEN authorized`.

| Pair | RED (from the runner) | Why it failed | GREEN (from the runner) |
|------|-----------------------|---------------|-------------------------|
| 0A (`e72cb38`) | `Tests: 13, Assertions: 390, Errors: 1, Failures: 5.` | An `\Error` from the RPC client escaped the hook; stripos read the prevOwner slot as the owner; a Replaced change blocked a re-proposal; reversals left their proposals pending | `OK (13 tests, 408 assertions)` |
| 0B (`796d231`) | `Tests: 17, Assertions: 736, Failures: 1.` | A secret group's outsider with `view group_treasury` opened the tab and a payment page | `OK (17 tests, 737 assertions)` |
| Task 1 (`5eba8bf`) | `Tests: 20, Assertions: 632, Errors: 1, Failures: 19.` | The old form: to_address/value fields, local nonce, posted operation, tab redirect with the nonce, no focus target | `OK (20 tests, 815 assertions)` |
| Task 3 (`78492ea`) | `Tests: 28, Assertions: 1087, Failures: 4.` | No draft read: no prefill, no 0.05 over ?amount=9, draft kept after submit, no token note | `OK (28 tests, 1099 assertions)` |

- In 0A and 0B some new tests passed on the old code (the timeout case, the same-set dedupe, approved/replaced left alone, the closed group, the B3 member assertions). They pin behaviour that had to survive and are named in each RED's assessment.
- Task 3's first RED run errored on "Session has not been set" (PrivateTempStore needs a session on the request). The harness now sets a mock session, and the RED was re-recorded before the commit.
- **Tracer gate (Task 1):** no `gate` attribute, verify automated only. Re-run on the committed tree after 30767e7: `OK (20 tests, 815 assertions)`, then expanded.

## Verification (copied from the runners)

Where each run happened: Tom's rule (no Docker or DDEV on the laptop for Phase 21) arrived mid-plan. Everything up to and including the Task 3 GREEN and the #33 test ran on the Mac (`scripts/run-phpunit.sh` through the DDEV webserver image, after the slot check). The final full suites ran on the desktop through `p21-phpunit.sh` (fresh3-p21), as did phpcs (`p21-phpcs.sh`). vitest ran on the Mac.

| Check | Where | Result |
|-------|-------|--------|
| Each RED and GREEN in the TDD table, TreasuryPaymentsTest, PersonalRecipientByGroupTest (`OK (1 test, 41 assertions)`) | Mac | as listed |
| `PHPUNIT_IGNORE_CONTRIB_DEPRECATIONS=1 … repos/group_treasury/tests` after Task 2 (block eae6341, form 30767e7) | Mac | `OK (154 tests, 6172 assertions)`, exit 0 |
| `PHPUNIT_IGNORE_CONTRIB_DEPRECATIONS=1 bash p21-phpunit.sh repos/group_treasury/tests`, final tree 5df7a87 | desktop | `OK (163 tests, 6497 assertions)`, exit 0 |
| `PHPUNIT_IGNORE_CONTRIB_DEPRECATIONS=1 bash p21-phpunit.sh repos/safe_smart_accounts/tests`, tree 3bcbda9 | desktop | `OK (560 tests, 7786 assertions)`, exit 0 |
| `npx vitest run tests/web3` | Mac | `Test Files  4 passed (4)`, `Tests  67 passed (67)` |
| phpcs Drupal,DrupalPractice on every changed PHP file | desktop | Clean for the lines this plan added after 5df7a87. What's left is older: group_treasury.module 97/104/163/519/521, a doc-comment capital at GroupTreasuryController:210, older TreasuryPaymentsTest lines, the `\Drupal` warnings in the access handler and block (existing pattern), and the copied "Safe configuration ids…" doc line (89 chars) |
| `! grep -nE "sort\('nonce', 'DESC'\)\|1e18\|\(float\)\|Nonce: @nonce"` the form | Mac | no line |
| `grep -c getNextNonce` the form | Mac | 2 |
| `! grep -nE "query->get\('(amount\|to\|recipient\|description\|value)'\)\|query->all\(\)"` the form | Mac | no line |
| `grep -c group_treasury.payment_draft` the form | Mac | 1 (the DRAFT_COLLECTION constant) |
| Block: `grep -q "Propose a payment"` and `! grep -q "Propose Transaction"` | Mac | pass |

- A first desktop group_treasury run (on c960a9d plus the uncommitted style edits) gave `Tests: 163, Assertions: 6490, Errors: 1.`. The one error was "Call to undefined method …testTokenDraftLeavesTheAmountEmptyWithANote()": I renamed that test for phpcs while the run was going, and the ssa run's rsync then replaced the file under it. All other 162 passed. The re-run on the committed 5df7a87 is the final group_treasury row: `OK (163 tests, 6497 assertions)`.
- A Mac full-suite run started just before the rule arrived was stopped (its processes were sent SIGTERM; it had printed no result). It is not counted anywhere.

The regressions the orchestrator named (ReceiptVerifierTest `testActivePreVerifierRecordIsNeverReverified`, ClaimExpiryTest, TreasuryStatesTest, TreasuryLinkFormTest, LinkedWalletFieldLockTest, GroupFundNotPersonalTest, GroupSignerCandidatesTest) run inside the two full suites.

## How Task 0 is met

**A1. A role save never fails or slows because of the chain.** `testFailedNonceReadFailsSoftly` covered no-throw for a connect failure, but checked the role on the in-memory membership. Added:
- `testRpcTimeoutKeepsTheRoleAndBoundsTheWait`: a cURL 28 timeout. The role is read back from storage (`loadUnchanged` on the group_content row), nothing is proposed, the organizer gets the copy-table warning, and every RPC request the save sent carried `timeout` 8 and `connect_timeout` 3 (the settings), so the wait is bounded.
- `testThrowingRpcClientKeepsTheRole`: the RPC client throws an `\Error`. Before, only the dispatch was guarded, and only `\Exception`, so the role save threw and rolled back (the RED). Now the whole sync runs under `catch (\Throwable)`, logs once, and the role is saved.

**A2. No duplicate.** A new add or remove isn't proposed when a live change (pending or draft, unsent, not Replaced) already leads to the same signer set, computed from the SafeConfiguration signers and the slot-decoded change. This holds for the role change's own earlier proposal and for an approval-settings `addOwnerWithThreshold` of the same person with another threshold. No chain read is spent on a duplicate (`testSameSignerSetIsNotProposedTwice`). Two bugs in the old substring check are fixed and pinned:
- An address in removeOwner's prevOwner slot no longer counts as the removed owner (`testPrevOwnerSlotIsNotTheSamePerson`).
- A Replaced change no longer blocks proposing it again, as the D-28 copy tells people to (`testReplacedChangeDoesNotBlockNewOne`).

**A3. A role change and its reversal before approval leaves no stray proposal.** Approach as in key-decisions:
- Promote then demote: the unapproved add is deleted (`testPromoteThenDemoteLeavesNoProposal`, no chain read).
- Demote then promote: the unapproved removal is deleted (`testDemoteThenPromoteLeavesNoProposal`).
- With a later payment behind it, it is cancelled, so it reads "Cancelled" in the list and PaymentState returns `cancelled` (`testReversalBehindLaterPaymentIsCancelled`).
- An approved change and a Replaced one are left as they are (`testApprovedOrReplacedChangeIsLeftAlone`).

D-28 stays consistent: "live" excludes anything below the last known chain nonce, so a Replaced change is never counted, cancelled or deleted. The residual (a cancelled nonce still needs some on-chain transaction before the payment behind it can go) is in deferred-items.

**B1. Access goes through Group.** `view group_treasury` was already a group permission. The handler now also requires `$group->access('view')` on every treasury route, so the fund follows the group's own visibility. That holds even for a group type whose outsider role was given `view group_treasury`.

**B2.** `testOutsiderOfClosedGroupIsRefused`: the outsider can see the closed group but gets neither the tab (the payments list) nor a payment page. `testOutsiderOfSecretGroupIsRefused`: the outsider can't see the secret group, and gets neither even with `view group_treasury` on the outsider role (the RED). Both check that members still get both routes. Route access checks return 403.

**B3.** In `testReadyPaymentForMemberAndOrganizer`, the member's page has no sign/execute button, no `btn-primary`, no "Approve payment" or "Send payment" text, and no registry label in the HTML or its drupalSettings. `testMemberPaymentPageCarriesNoNetworkLabel` (no transaction_manager for a member) is unchanged and green.

## How the carried musts are met

- **Values kept after a server error:** `testNonceReadFailureCreatesNothingAndKeepsValues` and `testSaveFailureKeepsValues` render the rebuilt form with `value="0x7099…"`, the amount and `<textarea>Seeds</textarea>`, and create nothing.
- **Focus after a propose:** `viewTransaction()` takes the group sentence out of the messenger (other statuses kept), passes it as PaymentView's `proposed_message`, marks it `data-group-treasury-focus` and attaches `group_treasury/treasury_forms`. Kernel: `testProposedMessageTakesFocusOnTheMemberPage` (attribute, `tabindex="-1"`, library, no transaction_manager). JS: `tests/web3/group-treasury-forms.test.ts` (focus once; "Proposing…" on the submitter after the submit is read).
- **D-16 hand-post:** `testNonAdminHandPostIsForcedToCall`, mirroring 21-19.
- **WINDOWS #33:** `PersonalRecipientByGroupTest` passes, so `gsd-tools windows fixed 33` was run (open 20 -> 19).
- **Docs:** api.php now says the group context needs membership (`3bcbda9`).
- **Copy:** the role-change success text ("Transaction proposed … Transaction #@id") stays. The copy table covers only the role-change failure sentence. Left for 21-27 (deferred-items § From 21-23).
- **No regressions:** see Verification.
- **Dev site (on the Mac, before Tom's no-Docker rule arrived):** `ddev drush cr` once. Signed-out GETs: `/group/5/treasury/propose`, `/group/5/treasury` and `/group/5/treasury/transaction/2` each answered 302 to `/group/5/about` (Open Social's redirect for anonymous visitors; no 500). No `drush uli`, no php:eval, no entity query, no config read, nothing created or submitted, no wallet.

## The plan's must_haves

| Truth | Where |
|-------|-------|
| Same plain fields as T5, intro with k of n from the snapshot, "Propose payment", "Back to the group fund" | `testPlainFieldsAndCopy`, `testIntroWithFreshSnapshot`, `testIntroWhenTheSnapshotIsMissing` |
| Nonce from getNextNonce; a failed read shows the group sentence and creates nothing | `testMemberProposesExactWeiAtChainNonce`, `testNonceReadFailureCreatesNothingAndKeepsValues` |
| D-16 technical block for site admins only; a member's hand-post saves Call, no gas | `testNonAdminHandPostIsForcedToCall`, `testAdminGetsDelegateCallWhenChosen` |
| Redirect to the group payment page with "Payment proposed. Organizers can now approve it." and no nonce | tracer test; focus test |
| Propose block reads "Propose a payment" | Task 2 greps |
| "Proposing…" with spinner | `data-inflight-text` asserted in Kernel; the vitest proves `flowPanel.inFlight(button, 'Proposing…')` (the spinner is flowPanel's) |
| D-26 prefill from the owner's draft for this group, only `draft` read, nothing created until submit, draft deleted after | the six D-26 tests (8 cases) |
| D-26 token draft: recipient and description, empty amount, note | `testTokenDraftLeavesTheAmountEmptyWithNote` |
| Prohibition: no DelegateCall by a member through the group form | form `#access` + `technicalValues()` + 21-37 preSave; hand-post test |

**New copy for Tom's eye (21-29):** the D-26 note, exactly as shown: "This draft was for a payment in another currency. Payments here are in ETH only, so enter the amount yourself." (the symbol comes from the registry's native currency). The no-form states reuse table copy (deferred-items § From 21-23).

## Deviations from Plan

1. **[Orchestrator Task 0, scope]** `group_treasury.module`, `TreasuryAccessControlHandler.php`, `MembershipChangeNonceTest.php` and `TreasuryPaymentsTest.php` are outside files_modified. The access change also covers propose and manage (they share `checkTreasuryAccess()`); members and organizers can see their own groups, so nothing they could do before is lost.
2. **[Carried must, scope]** `GroupTreasuryController.php` (focus) and the new `PersonalRecipientByGroupTest.php` (#33) are outside files_modified, and so is the fresh3 vitest `tests/web3/group-treasury-forms.test.ts`.
3. **[Rule 2] The propose form's no-form states** (no fund, not active, network not in the registry) now use copy-table sentences and a back link instead of "This group does not have a treasury." and similar. This matches T1's rule for when proposing is possible.
4. **[Rule 1] The propose block also checks the registry.** The plan asked for this (T1's rule). It adds the `config:safe_network_list` cache tag so a registry change re-evaluates it.
5. **[Test harness]** The D-26 tests set a mock session on the request, which PrivateTempStore needs; recorded with Task 3's RED.
6. **[Not done, by scope]** The legacy builders in SafeTransactionFormTrait now have no caller. They were not removed: the clone's only allowed change here was api.php. Logged in deferred-items.

No must_have was weakened.

## Steps skipped under the orchestrator's rule 3

- Not run, and STATE.md not edited: `state.advance-plan`, `state.update-progress`, `state.record-metric`, `state.add-decision` (one per key decision), `state.record-session`.
- `requirements.mark-complete CHAIN-02 CHAIN-01`: not run.
- `gsd query commit` for the docs commit: not used (it stages STATE.md); a pathspec-only `git commit --only` instead.
- `roadmap update-plan-progress 21`: **not run**. ROADMAP.md had another phase's uncommitted hunk (Phase 22: 22-28 ticked and 30/33), checked right before. The orchestrator can tick 21-23 when it reconciles.

## Known Stubs

None.

## Threat Flags

| Flag | File | Description |
|------|------|-------------|
| threat_flag: tightening | repos/group_treasury/src/Access/TreasuryAccessControlHandler.php | Every treasury route now also requires view access to the group, so a fund follows its group's visibility (B1) |
| threat_flag: data-mutation | repos/group_treasury/group_treasury.module | A role change reversed before approval deletes or cancels that role change's own unapproved, unsent, non-Replaced proposal. It only matches the role-change shapes for that exact address (slot-decoded), never touches approved or sent rows, and reads no chain |
| threat_flag: input-seam | repos/group_treasury/src/Form/TreasuryTransactionProposeForm.php | D-26 prefill (T-21-94): only `?draft=<id>` matching `^[A-Za-z0-9_-]{1,64}$`; owner-scoped PrivateTempStore; must name this group; values only become defaults and go through the same validators; nothing is created without the person's own submit |

## Notes for later plans

- **21-24:** the approval settings form's changes now count in the role-change dedupe (`addOwnerWithThreshold`, `removeOwner`, `swapOwner` and `changeThreshold` are decoded). A pending settings change that leads to the same signer set stops a twin.
- **21-26 / 21-32:** remove the legacy trait builders (deferred-items).
- **21-27:** the role-change success copy; the propose form's strings for the copy guard; the D-15 guard can rely on a member's group payment page carrying no transaction_manager.
- **21-28:** the propose block on a group page; the propose form's in-flight state in a browser.
- **Next phase's assistant (D-26):** write `['group' => gid, 'to' => address, 'amount' => '0.05', 'description' => '…', 'token' => optional]` with `\Drupal::service('tempstore.private')->get('group_treasury.payment_draft')->set($id, …)` as the person, then link them to `/group/{gid}/treasury/propose?draft={id}`.

## Self-Check: PASSED

- Final suites (desktop): group_treasury `OK (163 tests, 6497 assertions)` on 5df7a87; safe_smart_accounts `OK (560 tests, 7786 assertions)` on 3bcbda9. vitest (Mac) 67/67
- FOUND: TreasuryProposeFormTest.php, PersonalRecipientByGroupTest.php, tests/web3/group-treasury-forms.test.ts, this SUMMARY, 16 tdd-red/21-23-* files
- FOUND (ancestors of repos/group_treasury HEAD): e72cb38, bce6699, 796d231, aa1de82, 5eba8bf, 30767e7, 78492ea, eae6341, ec3b584, c960a9d, 5df7a87
- FOUND (ancestor of repos/safe_smart_accounts HEAD): 3bcbda9; (ancestor of fresh3 HEAD): 00a89db
- Both clones' working trees clean; nothing pushed
