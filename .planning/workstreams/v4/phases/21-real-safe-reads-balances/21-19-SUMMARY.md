---
phase: 21-real-safe-reads-balances
plan: 19
subsystem: safe_smart_accounts
status: complete
tags: [t5-personal, propose, token-amount, chain-nonce, d-16, delegatecall, tm-38, tm-36, front-run, owner-check, group-fund, d-01b, chain-01, chain-02, tdd, phpunit-kernel]

requires:
  - phase: 21-real-safe-reads-balances
    provides: "21-09: SafeSnapshotService::current, ChainSnapshotStore, BalanceSet::rowAmount, SnapshotResult; 21-10: SafeUi, ErrorSummaryTrait; 21-16: safe_smart_accounts/flow (flowPanel.inFlight/restore) as a transaction_form dependency; 21-18: ReceiptStatusUpdater::claimDeployment, hook_safe_smart_accounts_signer_candidates, SafeAccountCreateForm; 21-33: TokenAmount::parse; 21-37: SafeTransactionService::getNextNonce, NonceUnavailableException, SafeTransaction::preSave D-16 force"
provides:
  - "SafeTransactionFormTrait T5 builders with $options['audience'] ('personal'|'group'): buildRecipientField(), buildAmountField(['symbol','help']), buildPurposeField(), buildTechnicalDetails() (details, #open FALSE, #access administer safe smart accounts), canSeeTechnicalDetails(), recipientSearchContext(), proposeIntro(?record), balanceHelp(SnapshotResult, relative), relativeReadTime(), validateRecipient(), resolveRecipientName() (hook candidates only), validateAmount() (TokenAmount codes -> T5 copy), validateTechnicalDetails(), technicalValues() (non-admin: Call, '0x', no gas), readFailureMessage()"
  - "SafeTransactionForm: the personal T5 form (title 'Propose a payment', route _title too), exact wei, service nonce, messenger + setRebuild on NonceUnavailableException or a failed save, redirect to safe_smart_accounts.transaction_view"
  - "js/transaction-form.js: behavior safeTransactionForm (form.safe-propose-form): flowPanel.inFlight(button, 'Proposing…') after the submit is read, a second submit ignored, restore on pageshow from bfcache"
  - "hook_safe_smart_accounts_group_funds(array $safe_account_ids): int[] (safe_smart_accounts.api.php); SafeAccountCreateForm::checkExistingSafeAccount() skips the ids it returns; group_treasury_safe_smart_accounts_group_funds() answers from group_safe_account relationships"
  - "ReceiptStatusUpdater::OWNERS_MISMATCH ('owners_mismatch'); a CONFIRMED deploy verdict now also requires SafeReader::read() owners (set, any case) and threshold to equal the claiming account's SafeConfiguration; constructor + @safe_smart_accounts.safe_reader; update-deployment answers 400 with a fixed sentence"
  - "Test module safe_smart_accounts_group_fund_test; Kernel SafeTransactionFormTest (15 methods, 27 cases); ClaimExpiryTest 11 -> 16; SafeAccountCreateFormTest 19 -> 21; group_treasury GroupFundNotPersonalTest (2)"
affects: [21-20, 21-22, 21-23, 21-24, 21-25, 21-26, 21-27, 21-28, 21-29, 21-30, 21-32]

estimate:
  tokens: 85000
actuals:
  tokens: 29793      # chars/4: git diff 5baaf9c..d485083 in repos/safe_smart_accounts (113327) + 1dd7271..5b39fe1 in repos/group_treasury (5847)
  tasks: 5           # the plan's 3, plus the orchestrator's Task 0a and Task 0b
  commits: 11        # MEASURED in repos/safe_smart_accounts: git rev-list --count 5baaf9c..HEAD = 11. repos/group_treasury: 3 (git rev-list --count 1dd7271..HEAD). fresh3: this docs commit
plan_head_before: "repos/safe_smart_accounts 5baaf9c0d7eac5e132fbac57d94c8f2a4bd356e7; repos/group_treasury 1dd7271bc4959eb121b075610bfa0ab9aa3896d7; fresh3 9b97374"
plan_head_after: "repos/safe_smart_accounts d485083; repos/group_treasury 5b39fe1b4c0778fbc5445dfe2257087211e86d84; fresh3 (this docs commit)"

tech-stack:
  added: []
  patterns:
    - "Form-level D-16: fields a user can't reach (#access FALSE) take no input, and the submit handler ignores their values for non-admins as well; the entity's preSave force (21-37) is the backstop"
    - "A server error after validation (nonce read, save) is a messenger error plus setRebuild(): nothing created, what was typed kept"
    - "Typed names resolve only inside the extension hook's candidates, the same set the autocomplete may return (TM-38)"
    - "A confirmed receipt proves an address was created; an on-chain owner and threshold match against the claimant's stored set-up proves who created it"

key-files:
  created:
    - repos/safe_smart_accounts/tests/src/Kernel/SafeTransactionFormTest.php
    - repos/safe_smart_accounts/tests/modules/safe_smart_accounts_group_fund_test/ (info.yml, .module)
    - repos/group_treasury/tests/src/Kernel/GroupFundNotPersonalTest.php
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/tdd-red/21-19-{task0a,task0a-gt,task0b,task1,task2}-red.{json,xml} + -console.txt
  modified:
    - repos/safe_smart_accounts/src/Form/SafeTransactionForm.php
    - repos/safe_smart_accounts/src/Form/SafeTransactionFormTrait.php
    - repos/safe_smart_accounts/js/transaction-form.js
    - repos/safe_smart_accounts/safe_smart_accounts.routing.yml
    - repos/safe_smart_accounts/src/Form/SafeAccountCreateForm.php
    - repos/safe_smart_accounts/safe_smart_accounts.api.php
    - repos/safe_smart_accounts/src/Service/ReceiptStatusUpdater.php
    - repos/safe_smart_accounts/src/Controller/SafeDeploymentController.php
    - repos/safe_smart_accounts/safe_smart_accounts.services.yml
    - repos/safe_smart_accounts/tests/src/Kernel/SafeAccountCreateFormTest.php
    - repos/safe_smart_accounts/tests/src/Kernel/ClaimExpiryTest.php
    - repos/safe_smart_accounts/tests/src/Kernel/HappyPathEndpointsTest.php
    - repos/safe_smart_accounts/tests/src/Kernel/ReceiptVerifierTest.php
    - repos/group_treasury/group_treasury.module
    - repos/group_treasury/tests/src/Kernel/TreasuryStatesTest.php
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/deferred-items.md
    - .planning/WINDOWS.md (two entries appended)

key-decisions:
  - "Ruling A shape: a new hook, hook_safe_smart_accounts_group_funds(ids): ids, keeps safe_smart_accounts free of Group. group_treasury implements it from the group_safe_account:safe_account relationships, the same 'personal = not linked to a group' rule TreasuryLinkForm's HELD_PERSONAL check uses. No new base field (no entity-definition update on the dev site). Pending and failed personal accounts still count, as in 21-18"
  - "Ruling B shape: the owner check sits inside ReceiptStatusUpdater::deploymentVerdict(), so applyDeployment, both claimDeployment branches and recheckDeployment all get it. Only a matching owner set (lowercase set equality, no duplicates) and threshold is CONFIRMED. A mismatch, or an account with no SafeConfiguration (fail closed, no read sent), is OWNERS_MISMATCH and saves nothing: a pending account stays pending with no address or hash; a stored deploying claim stays as it was and expires after rpc.claim_expiry_minutes. An owner read that fails (RpcException, NotASafeException) is UNVERIFIED, the same as a receipt read that fails"
  - "Ruling B, the same-hash front-run (21-18's threat flag): a claim reported while the deploy was still pending is stored as deploying with the real hash. The real creator's later report of that hash used to get HELD until expiry. Now a confirmed, matching report beats a same-hash holder whose own approvers don't match the chain, and releases it. A same-hash holder that also matches keeps the address (first reporter wins, as before). The owner check runs before any holder is released"
  - "update-deployment's mismatch reply: 400, success false, error \"The public record shows other approvers for this account than the ones set up here, so nothing was saved.\", receipt_status owners_mismatch. It names no person, address or account. It also counts as a failed deployment attempt (the existing rate-limit record). The deploy JS shows its generic error for any 400; the legit flow never hits this"
  - "Ruling C: NonceUnavailableException (read_failed, busy, out_of_range) and any exception from the save are messenger errors plus setRebuild(). Never setErrorByName() after validation"
  - "Typed recipient names resolve only among hook_safe_smart_accounts_signer_candidates() answers for the form's context (TM-38), not through UserSignerResolver::getAddressByUsername(), so this form opens no new enumeration path. With safe_smart_accounts alone the personal context has no candidates until 21-22 (D-27). Pasting an account ID works"
  - "Balance help and intro come only from SafeSnapshotService::current(). The 'right now' sentence and the intro's 'Needs k of n' numbers need state fresh. A failed latest read with earlier values gives 'Last known: ‹amount›, ‹relative›.' (the stamp's rule: just now / N ago / j F Y). Nothing is shown when it was never read. The form's max-age is 60 s, with the snapshot's cache tag"
  - "The stored recipient is EIP-55 (Address::checksum), whatever case was pasted. Self-payment is checked against the Safe's address in any case"
  - "Personal wording follows the copy table's 'organizers -> people' rule: intro \"People approve each payment before it's sent. Needs ‹k› of ‹n› people to approve a payment.\" and success \"Payment proposed. People who approve payments can now approve it.\" (the plan's must_have). New copy for Tom's eye in 21-29"
  - "The test network banner (SafeUi::testNetworkBanner) heads the form. It names no network (D-15)"

requirements-completed: []

coverage:
  - id: D1
    description: "Tracer: 0.05 ETH to a valid address, 'Seeds', chain nonce 5, no local rows -> value 50000000000000000, nonce 5, operation 0, gas NULL, data 0x, description Seeds, status pending; RPC eth_chainId + one eth_call; redirect to transaction_view with the payment id; one success message with no nonce"
    requirement: CHAIN-02
    verification:
      - kind: integration
        ref: "SafeTransactionFormTest#testProposeStoresExactWeiAndChainNonce"
        status: pass
    human_judgment: false
  - id: D2
    description: "Ruling C: a ConnectException on the nonce read, a busy nonce lock, or a failed save (100 billion ETH overflows decimal(28,0)) -> no payment, no field error, no redirect, the form rebuilt, the plain message, and the recipient, amount and What it's for still filled in the rendered form"
    requirement: CHAIN-02
    verification:
      - kind: integration
        ref: "SafeTransactionFormTest#testNonceReadFailureCreatesNothingAndKeepsValues, #testBusyNonceLockCreatesNothing, #testSaveFailureKeepsValues"
        status: pass
    human_judgment: false
  - id: D3
    description: "Plain fields and copy, the 13 T5 validation cases with the error summary and no RPC, fresh/last-known/never-read balance help (never 0), above-balance accepted, native only, typed names inside candidates only"
    requirement: CHAIN-01
    verification:
      - kind: integration
        ref: "SafeTransactionFormTest#testPlainFieldsAndCopy, #testValidationMessages (13 data sets), #testFreshBalanceHelp, #testLastKnownBalanceHelp, #testNeverReadHasNoBalanceSentence, #testMoreThanTheBalanceIsAccepted, #testRecipientByNameStaysInsideCandidates"
        status: pass
    human_judgment: false
  - id: D4
    description: "D-16 hand-post proof: a member reaches no Data, Operation type or Gas limit; posting advanced[operation]=1, advanced[gas_limit]=500000 and data leaves form state at its default and saves operation 0, gas NULL, data 0x. An admin gets the collapsed block with the D-16 help and saves operation 1, gas 500000, the data"
    requirement: CHAIN-02
    verification:
      - kind: integration
        ref: "SafeTransactionFormTest#testNonAdminHasNoTechnicalFields, #testNonAdminHandPostIsForcedToCall, #testAdminTechnicalDetails; OperationForceTest (4)"
        status: pass
    human_judgment: false
  - id: D5
    description: "Ruling A: a group fund the user owns doesn't count as their shared account (test module and a real Group relationship); a personal account beside it still gives 'You already have a shared account.' with the link to the personal one"
    requirement: CHAIN-04
    verification:
      - kind: integration
        ref: "SafeAccountCreateFormTest#testOwnedGroupFundDoesNotCount, #testPersonalAccountBesideGroupFundStillCounts; group_treasury GroupFundNotPersonalTest (2)"
        status: pass
    human_judgment: false
  - id: D6
    description: "Ruling B: owner set or threshold not the claimant's -> 400 naming nobody, nothing stored; matching -> active, with the owner read after the receipt; no stored approvers -> mismatch, no read; a pending-time front-run never activates and loses to the real creator's same-hash report; every earlier confirmed-deploy case still passes with matching approvers"
    requirement: CHAIN-01
    verification:
      - kind: integration
        ref: "ClaimExpiryTest#testMismatchedOwnerSetStoresNothing, #testMismatchedThresholdStoresNothing, #testMatchingOwnerSetActivates, #testMissingConfigurationStoresNothing, #testPendingFrontRunLosesToTheRealCreator; ReceiptVerifierTest#testActivePreVerifierRecordIsNeverReverified; HappyPathEndpointsTest (31); group_treasury TreasuryStatesTest (10)"
        status: pass
    human_judgment: false
  - id: D7
    description: "In the browser: the in-flight button, the double-submit guard, bfcache restore, focus on the error summary, the autocomplete"
    verification:
      - kind: other
        ref: "node --check js/transaction-form.js; no console.log/alert(/innerHTML; grep -c Proposing = 2"
        status: pass
      - kind: manual
        ref: "21-28 Playwright / 21-30 Run 2 (no form submit or wallet on the dev site in this plan)"
        status: pending
    human_judgment: true

duration: 75min
completed: 2026-11-06
---

# Phase 21 Plan 19: Propose a payment (T5 personal) Summary

**A member now proposes a payment in plain words: who receives it, the amount, and what it's for. The amount is parsed to exact wei with brick/math. The nonce comes from the chain under the nonce lock. Data, DelegateCall and the gas limit sit in a collapsed block that only site admins can reach. A member's hand-posted operation=1 and gas limit never reach the payment. When the chain can't be read or the save fails, nothing is created, a plain message shows, and the form keeps what was typed. Before the plan's tasks, two orchestrator rulings landed. An organizer who owns a group fund can now create a personal shared account. And a confirmed deploy only activates when the Safe's on-chain owners and threshold match the claimant's own set-up, which closes the deploy-hash front-run that 21-18 flagged.**

## Performance

- **Started:** about 10:05 local (bases: safe_smart_accounts 5baaf9c, group_treasury 1dd7271, fresh3 9b97374)
- **Completed:** about 11:20 local (about 75 min)
- **Tasks:** Task 0a and Task 0b (orchestrator rulings A and B), then the plan's Tasks 1 to 3. Ruling C is inside Task 1. Each task was a RED commit, then a GREEN commit (Task 3 is JS-only with automated gates, as planned).

## Task Commits

repos/safe_smart_accounts (branch 21-real-reads), not pushed:
1. `a81e732` test: a group fund isn't its owner's personal shared account (21-19)
2. `e1c3f94` fix: one shared account per person counts personal accounts only (21-19)
3. `a6bab75` test: a confirmed deploy activates only for the Safe's real creator (21-19)
4. `49434cb` fix: a confirmed deploy counts only for the Safe's real creator (21-19)
5. `8e8c1c9` test: propose a payment (21-19)
6. `69d8681` feat: propose a payment with exact amounts and the chain nonce (CHAIN-02, U9, 21-19)
7. `9f03b37` test: plain propose form; technical fields admin-only (21-19)
8. `fc9ac5f` feat: plain propose form; technical fields admin-only (U8-U13, U33, D-16, 21-19)
9. `31aa04c` style: coding standards on the 21-19 claim tests
10. `d41d45d` feat: propose form in-flight state (U28, 21-19)
11. `d485083` test: the propose form's banner and order; coding standards (21-19)

repos/group_treasury (branch 21-real-reads), not pushed:
1. `44d7b76` test: a group fund owner can still create a personal shared account (21-19)
2. `8ff270c` feat: name group funds to safe_smart_accounts (21-19)
3. `5b39fe1` test: a confirmed fund deploy needs its approvers stored (21-19)

fresh3 (main): the docs commit with this SUMMARY, the 21-19 tdd-red files, deferred-items.md and WINDOWS.md.

**Why group_treasury was touched (allowed only if a must truly needs it):**
- Ruling A. safe_smart_accounts can't see Group relationships, so only group_treasury can say which accounts are group funds. That needs the hook implementation (`8ff270c`). The literal uid-13 acceptance case, a real group-linked fund, can only boot in group_treasury's Kernel base (`44d7b76`).
- Ruling B. `TreasuryStatesTest::testDeployingWithConfirmedReceiptBecomesActive` confirms a group fund's deploy through the updater. It now needs the fund's stored approvers and the extra owner read (`5b39fe1`). The test changed only, no code.

## TDD Gate Compliance

Each RED was recorded from the real run (`--log-junit`) and checked with `gsd-tools check tdd-red-evidence`. Each returned `RED evidence verified … GREEN authorized`.

| Pair | RED (from the runner) | Why it failed | GREEN (from the runner) |
|------|-----------------------|---------------|-------------------------|
| 0a ssa (`a81e732`) | `Tests: 21, Assertions: 391, Failures: 2.` | A group fund still counted; the link opened the fund | `OK (21 tests, 393 assertions)` |
| 0a gt (`44d7b76`) | `Tests: 2, Assertions: 48, Failures: 2.` | The real fund owner saw "You already have a shared account." | `OK (2 tests, 50 assertions)` |
| 0b (`a6bab75`) | `Tests: 16, Assertions: 449, Errors: 3, Failures: 2.` | A mismatched owner set activated (200); no owner read; no OWNERS_MISMATCH verdict | `OK (16 tests, 533 assertions)` |
| Task 1 (`8e8c1c9`) | `Tests: 5, Assertions: 66, Failures: 5.` | The old form had no recipient/amount/description; it had its own getNextNonce() | `OK (5 tests, 101 assertions)` |
| Task 2 (`9f03b37`) | `Tests: 27, Assertions: 386, Errors: 6, Failures: 14.` | No help, copy, T5 messages, summary, balance help, name lookup; technical fields reachable | `OK (27 tests, 512 assertions)` |

- **Tracer gate (Task 1):** no `gate` attribute, and the verify is automated only. It was re-run on the committed tree before expanding: `OK (5 tests, 101 assertions)`.
- **After GREEN, `d485083`** added three assertions (the banner, and the banner and intro order) and wrapped two long arrays. The first full-suite run had picked up a half-edited copy of that test, failing on the banner text split by a `<strong>`. The suite was re-run on `d485083`.
- **Harness fixes after RED** (in the GREEN commits, not weakening any assertion):
  - FormState::getRedirect() returns FALSE for programmed forms, so the test reads the property.
  - The router is rebuilt before the lock service is swapped, because the router rebuild takes a lock.
  - enableModules() rebuilds the container, which drops the mock RPC client and the current user, so both are set again (the 21-18 JsonErrorBodyTest pattern).
  - One RED assertion was changed from assertNull to the property read before the RED commit, and the RED was re-recorded.

## Verification (copied from the runners)

| Check | Result |
|-------|--------|
| `PHPUNIT_IGNORE_CONTRIB_DEPRECATIONS=1 bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests` (final tree d485083) | `OK (534 tests, 6888 assertions)`, exit 0 (the run on the d41d45d code with a half-edited test file: `Tests: 534, Assertions: 6854, Failures: 1.`, the banner assertion, see TDD notes) |
| `PHPUNIT_IGNORE_CONTRIB_DEPRECATIONS=1 bash scripts/run-phpunit.sh repos/group_treasury/tests` (final tree 5b39fe1) | `OK (80 tests, 3024 assertions)`, exit 0 |
| `npx vitest run tests/web3` | `Test Files  2 passed (2)`, `Tests  40 passed (40)` |
| Per path: SafeTransactionFormTest / ClaimExpiryTest / SafeAccountCreateFormTest / HappyPathEndpointsTest / ReceiptVerifierTest / JsonErrorBodyTest / OperationForceTest | `OK (27 tests, 516 assertions)` / `OK (16 tests, 533 assertions)` / `OK (21 tests, 393 assertions)` / `OK (31 tests, 732 assertions)` / `OK (21 tests, 442 assertions)` / `OK (8 tests, 175 assertions)` / `OK (4 tests, 74 assertions)` |
| group_treasury GroupFundNotPersonalTest / TreasuryStatesTest / TreasuryLinkFormTest | `OK (2 tests, 50 assertions)` / `OK (10 tests, 338 assertions)` / `OK (29 tests, 1214 assertions)` |
| `! grep -n "function getNextNonce" SafeTransactionForm.php` | exit 0 (no line) |
| `grep -nE "1e18\|\(float\)\|bcmul\|pow\(10"` the form and the trait | no lines |
| `grep -c "Technical details for administrators"` trait / `grep -c "0x742d"` trait | 2 / 0 |
| `node --check js/transaction-form.js` and `! grep -nE "console\.log\|alert\(\|innerHTML"` | exit 0, no lines |
| `grep -c "Proposing" js/transaction-form.js` | 2 |
| phpcs Drupal,DrupalPractice on every changed PHP file | Clean for the lines this plan added. What's left is older: three 1.0.x lines in the trait (two backslash-escaped strings in buildOperationField/buildOperationRadiosField, one inline comment in isValidEthValue), HappyPathEndpointsTest lines from 21-13/21-34 (five), one ReceiptVerifierTest method name, one TreasuryStatesTest line length |

Every PHPUnit call ran after the 21-VALIDATION slot check, one path per call.

## How the musts are met

**Ruling A (one per person counts personal accounts only).**
- `SafeAccountCreateForm::checkExistingSafeAccount()` loads the user's SafeAccount ids, asks `hook_safe_smart_accounts_group_funds()` which are group funds, and returns the first one that isn't.
- group_treasury answers from `group_content` with `plugin_id = group_safe_account:safe_account`.
- uid 13's case: `GroupFundNotPersonalTest::testGroupFundOwnerSeesTheCreateForm` uses a real Group fund owned by the user. The form renders with "Create shared account", and "You already have a shared account." isn't shown.
- With a personal account beside the fund, the message shows and the link opens the personal account (`testPersonalAccountStillCounts`, and the ssa pair with the test module).

**Ruling B (the deploy-hash front-run).**
- On a CONFIRMED receipt, the updater reads the Safe through the existing `SafeReader::read()` (EthRpcClient: getCode, getOwners, getThreshold, nonce, VERSION). It then compares the owners and threshold with the claiming account's SafeConfiguration.
- A mismatch is `OWNERS_MISMATCH`, and `saveDeploymentVerdict()` returns before saving. The account keeps status pending, no address and no hash (`testMismatchedOwnerSetStoresNothing`, `testMismatchedThresholdStoresNothing`).
- The reply is a fixed 400 sentence. The test checks it contains neither address, the Safe, nor either person's name.
- Positive case: `testMatchingOwnerSetActivates` activates and sends the owner read right after the receipt.
- `ReceiptVerifierTest::testActivePreVerifierRecordIsNeverReverified` is unchanged and green; the active short-circuit comes before any read.
- 21-18's ClaimExpiryTest: all 11 original cases are green. The four that reach a confirmed deploy now store the matching approvers and queue the owner read (see deviations).

**Ruling C (values survive a server error).** The submit handler catches `NonceUnavailableException` and any save exception. It adds the plain messenger error and calls `setRebuild()`. Three Kernel tests render the rebuilt form and find `value="0x7099…"`, `value="0.05"` (or the large amount) and `<textarea …>Seeds</textarea>`, with no payment created.

**The plan's must_haves.**
- **Plain fields.** "Who receives the payment", "Amount (ETH)" via `TokenAmount::parse` at the registry's native decimals, and a required "What it's for" stored in `description`. Primary "Propose payment", link "Back to your shared account". There is no wallet, fee or public-record step.
- **Nonce.** `SafeTransactionService::getNextNonce()`. The form's own nonce method is deleted. A read failure or busy lock shows the inline (messenger) error and creates nothing.
- **D-16 hand-post proof.** A member's built form has no reachable data, operation or gas_limit element (`#access` FALSE on the details block and on each child).
  - In `testNonAdminHandPostIsForcedToCall` the member posts `advanced[operation]=1`, `advanced[gas_limit]=500000` and `advanced[data]=0xabcdef`.
  - Form state keeps the defaults; Drupal ignores input for unreachable elements because the harness sets `setProgrammedBypassAccessCheck(FALSE)`, as a real POST does.
  - `technicalValues()` returns Call, `0x` and no gas limit for non-admins anyway.
  - The saved payment has operation 0, gas_estimate NULL and data `0x`. 21-37's preSave is the backstop.
  - An admin keeps DelegateCall: operation 1 and gas 500000 are saved.
- **Validation.** The ten T5 messages (13 cases), each with the "Fix these to continue" summary. Nothing is read from the chain before the form is valid.
- **Balance help.** "Your shared account has 0.52 ETH right now." from a fresh snapshot. "Last known: 0.52 ETH, 3 hours ago." when the latest read failed. No sentence (and no "0 ETH") when it was never read.
- **Above balance.** 10 ETH against 0.52 is accepted. The warning belongs to the payment page (21-20).
- **Native only.** There is no token or asset element.
- **In flight.** `js/transaction-form.js` calls `flowPanel.inFlight(button, Drupal.t('Proposing…'))` in a `setTimeout(…, 0)`, so the button's op still posts. It ignores a second submit and restores on `pageshow` with `persisted`.
- **Success.** Redirect to `safe_smart_accounts.transaction_view` for the new payment, with "Payment proposed. People who approve payments can now approve it." and no nonce. Moving focus to that alert is the payment page's job, which 21-20 rebuilds (see deviations).

## What the propose page shows (GET)

The dev-site GET was **not done**:
- `ddev drush cr` ran.
- Signing in as uid 2 / uid 13 with `drush uli` (as 21-18 did) was refused by the permission classifier, so no authenticated GET of `/user/2/safe-accounts/3/transactions/create` or `/user/13/safe-accounts/create` happened. I did not work around it.
- An anonymous GET of the propose URL answers 307 (to sign-in).
- It is logged in WINDOWS.md as an unrun verify.

What the Kernel render shows instead (SafeTransactionFormTest, a test-network entry and a fresh 0.52 ETH snapshot), in this order. `testPlainFieldsAndCopy` asserts the banner, the banner before the intro, and the intro before the fields:
1. "Test network: no real money moves here."
2. "People approve each payment before it's sent. Needs 1 of 1 people to approve a payment."
3. **Who receives the payment**, with "Start typing a member's name, or paste their account ID. It starts with 0x." (autocomplete, context personal).
4. **Amount (ETH)** (inputmode decimal), with "Your shared account has 0.52 ETH right now."
5. **What it's for** (3 rows), with "Members see this in the payments list. For example: Seeds for the spring planting."
6. "Propose payment", then "Back to your shared account".

There is no network name, nonce, gas or DelegateCall text, and no technical block for a member. To see it live, one signed-in GET as uid 2 is needed (Tom's browser, or a session the orchestrator allows).

## Deviations from Plan

1. **[Orchestrator ruling A, scope] Task 0a.** It touched `SafeAccountCreateForm.php` and `safe_smart_accounts.api.php`, added a test module, and changed `group_treasury.module` plus a new group_treasury test. None of these are in files_modified. The create form's constructor gained `@module_handler`. It has no subclasses.
2. **[Orchestrator ruling B, scope] Task 0b.** It touched `ReceiptStatusUpdater.php` (the constructor gains `@safe_smart_accounts.safe_reader`; its only callers are the container and mocks), `SafeDeploymentController::updateDeployment`, and `services.yml`.
3. **[Ruling B, existing tests] Confirmed-deploy cases now store matching approvers and queue the owner read.**
   - ClaimExpiryTest (4 cases), HappyPathEndpointsTest (3 cases, including the exact method list in `testUpdateDeploymentRecordsTheDeployment`), ReceiptVerifierTest::testRecheckDeployment, and group_treasury TreasuryStatesTest (1 case).
   - These follow the new rule. No assertion was relaxed: each still asserts active/confirmed.
4. **[Ruling B, beyond the letter] The same-hash front-run.** The ruling covers a claim checked when its receipt confirms. A claim reported while the deploy was pending is the realistic front-run, because the kept JS reports after `tx.wait()`. That claim held the address against the real creator until expiry (HELD). Now a confirmed, matching report wins over a same-hash holder whose approvers don't match. Pinned by `testPendingFrontRunLosesToTheRealCreator`.
5. **[Ruling B] Missing SafeConfiguration fails closed.** No owner read is sent and nothing is stored. Every kept create path (personal create, group create, link) writes one, so only a hand-made record is affected.
6. **[Spec conformance] The "Save as Draft" button, the "Transaction Summary" preview box and both `0x742d…` placeholders are gone.** T5 has one primary and a back link. The legacy builders the group form still uses (`buildTreasury*Field()`, `buildOperationRadiosField()`, `validateToAddress()`, `ethToWei()`) are kept for 21-23. `ethToWei()` now uses brick/math (BigDecimal × 10^18) instead of bcmul.
7. **[Rule 2, TM-38] Typed recipient names** resolve only among the hook's candidates, not across all users. On a personal account that finds nobody until 21-22 (logged in WINDOWS.md as a stub). Pasting an account ID works.
8. **[Rule 1] Browser title.** The route `_title` was "Create Transaction". It is now "Propose a payment" (routing.yml, outside the files list), pinned in the test.
9. **[Copy, for Tom's eye in 21-29]** New strings:
   - The personal intro "People approve each payment before it's sent. Needs ‹k› of ‹n› people to approve a payment."
   - "Your shared account has ‹amount› right now."
   - "Something went wrong on our side, and nothing was saved. Try proposing again."
   - The update-deployment mismatch sentence (an API reply; the JS shows its generic error).
10. **[Ownership] The success alert's focus.** The message goes through the messenger to the payment page. Focus on it is 21-20's (PaymentView), noted in deferred-items.md.
11. **[Copy] The admin's "Data" field is a 2-row textarea, not a one-line field.** It defaults to empty, which stores `0x`.

No must_have was weakened.

## Steps skipped under the orchestrator's rule 3

- Not run, and STATE.md not edited: `state.advance-plan`, `state.update-progress`, `state.record-metric`, `state.add-decision` (one per key decision), `state.record-session`.
- `requirements.mark-complete CHAIN-01 CHAIN-02`: not run.
- `roadmap update-plan-progress 21` **was run**: ROADMAP had no other uncommitted hunk, checked right before. It ticked 21-19 and set Phase 21 to 24/46. The change is in the docs commit.

## Known Stubs

- **Recipient by typed name on a personal account finds nobody** until group_treasury answers `hook_safe_smart_accounts_signer_candidates('personal', …)` (D-27, 21-22). The autocomplete has the same limit (21-18's WINDOWS stub). Pasting an account ID works. Appended to `.planning/WINDOWS.md`.

## Threat Flags

| Flag | File | Description |
|------|------|-------------|
| threat_flag: extension-point | repos/safe_smart_accounts/safe_smart_accounts.api.php | `hook_safe_smart_accounts_group_funds()` decides which of a user's accounts are excluded from the one-per-person rule. An implementer that over-reports lets a user create a second personal account. That is a UX rule, not a money boundary, and the only implementer reads group relationships |
| threat_flag: residual | repos/safe_smart_accounts/src/Service/ReceiptStatusUpdater.php | Two SafeAccounts with identical approvers and threshold on the same network both match a Safe's owners, so the first reporter of a same-hash claim still keeps it. Both records belong to people who control the same owner set |

## Notes for later plans

- **21-20:**
  - Focus the success alert on the payment page.
  - Drop the old table's nonce, "Value (ETH)" `/ 1e18` and "Operation" rows for members.
  - Show the above-balance warning.
- **21-23:**
  - Use the T5 builders with `['audience' => 'group', 'group_id' => …]`.
  - The class needs `$currentUser`, `$entityTypeManager` and `$moduleHandler` properties.
  - `readFailureMessage(['audience' => 'group'])` and `balanceHelp(…, ['audience' => 'group'])` give the group copy.
  - After that, the legacy builders and `ethToWei()` can go.
  - A class that uses both traits needs an `insteadof` rule for `buildTechnicalDetails()` and `canSeeTechnicalDetails()`.
- **21-22:** implementing the 'personal' candidates branch makes typed recipient names work on personal accounts too.
- **21-26 / 21-27 (guards):** the update-deployment mismatch sentence and the propose copy are new strings for the copy-rule guard.

## Self-Check: PASSED

- Final suites: safe_smart_accounts `OK (534 tests, 6888 assertions)` on d485083; group_treasury `OK (80 tests, 3024 assertions)` on 5b39fe1 (ssa code as at d485083); vitest 40/40
- FOUND: repos/safe_smart_accounts/tests/src/Kernel/SafeTransactionFormTest.php, tests/modules/safe_smart_accounts_group_fund_test/ (info.yml, .module); repos/group_treasury/tests/src/Kernel/GroupFundNotPersonalTest.php; this SUMMARY; 15 tdd-red/21-19-* files
- FOUND (ancestors of repos/safe_smart_accounts HEAD): a81e732, e1c3f94, a6bab75, 49434cb, 8e8c1c9, 69d8681, 9f03b37, fc9ac5f, 31aa04c, d41d45d, d485083
- FOUND (ancestors of repos/group_treasury HEAD): 44d7b76, 8ff270c, 5b39fe1
- Both clones' working trees clean; nothing pushed
