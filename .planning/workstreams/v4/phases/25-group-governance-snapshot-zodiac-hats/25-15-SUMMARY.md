---
phase: 25-group-governance-snapshot-zodiac-hats
plan: 15
subsystem: safe-smart-accounts-and-group-treasury
status: complete
tags: [safe_smart_accounts, group_treasury, gas_sponsor, localnodes_web3, r4, r5, d-09, d-12, d-22, d-30, sponsored-execute, nonce-filler, payment-builder]
requires:
  - phase: 25-group-governance-snapshot-zodiac-hats
    provides: 25-10 gas_sponsor (GasSponsorInterface::sponsorSafeExecution, typed SponsorException subclasses, GasSponsorDates), 25-14 SSA branch 25-governance-requests (R1 to R3)
  - phase: 21-real-safe-reads-balances
    provides: SafeTransactionController execute, ReceiptStatusUpdater, PaymentState, PaymentView, transaction-manager.js, the T5 group propose form and the 21-23 withdraw path, all on origin/21-real-reads (SSA 4a3ee3f, GT 3d4fa12)
provides:
  - "R5: safe_smart_accounts.settings:sponsored_execution (default false, schema); POST execute {\"sponsored\": true} sends through gas_sponsor.sponsor, signatures sorted by owner, receipt checked by the kept ReceiptStatusUpdater"
  - "R5: SafeTransactionController::sponsoredExecutionAvailable(); refusals cap 429 {error, until, until_text}, refused 403, not configured or unreachable 503, trial run failed 422, already sent 409, setting off or no gas_sponsor 400"
  - "R5: PaymentView sponsored copy and drupalSettings.safeSmartAccounts.sponsored on group pages; transaction-manager.js sponsored send (no wallet, panel from Sending, /status reads for about a minute)"
  - "R5: SafeTransactionService::createNonceFiller(SafeAccountInterface, int $nonce, int $uid) and NONCE_FILLER_DESCRIPTION, called from group_treasury's _group_treasury_withdraw_changes()"
  - "R4: service group_treasury.payment_builder (TreasuryPaymentBuilder::buildElements(), validate(), toTransaction(), nativeCurrency())"
  - "Erc20Selectors::TRANSFER (transfer(address,uint256), 0xa9059cbb)"
  - "group_treasury branch 25-governance-requests (local only), cut from origin/21-real-reads 3d4fa12"
  - "localnodes_web3_install() turns sponsored_execution on when gas_sponsor is enabled (_localnodes_web3_enable_sponsored_execution())"
affects: [25-16, 25-18, 25-23 (V5 payment proposal uses the payment builder), 25-24, 25-28 (HOLD list and the SSA alpha2 / GT release), 25-29 (a11y of the sponsored send panel)]
tech-stack:
  added: []
  patterns:
    - optional module services reach a controller through create() with NULL_ON_INVALID_REFERENCE and a service through an @? argument, so no info.yml dependency is added
    - the sponsor's hash is treated exactly like a wallet's hash, so the receipt check stays the only proof of a send
    - D-30 times are formatted on the server (gas_sponsor.dates) and the browser only shows the text
    - a form's field builders and checks live in a service that runs the shared trait against a throwaway FormState, so another screen gets the same messages keyed by field
key-files:
  created:
    - repos/safe_smart_accounts/tests/src/Kernel/SponsoredExecuteTest.php
    - repos/safe_smart_accounts/tests/src/Kernel/SponsoredPaymentViewTest.php
    - repos/safe_smart_accounts/tests/src/Kernel/NonceFillerTest.php
    - repos/group_treasury/src/Service/TreasuryPaymentBuilder.php
    - repos/group_treasury/tests/src/Kernel/TreasuryPaymentBuilderTest.php
    - html/modules/custom/localnodes_platform/modules/localnodes_web3/tests/src/Kernel/SponsoredExecutionDefaultTest.php
  modified:
    - repos/safe_smart_accounts/src/Controller/SafeTransactionController.php
    - repos/safe_smart_accounts/config/install/safe_smart_accounts.settings.yml
    - repos/safe_smart_accounts/config/schema/safe_smart_accounts.schema.yml
    - repos/safe_smart_accounts/src/Form/SafeSettingsForm.php
    - repos/safe_smart_accounts/src/Service/SafeTransactionService.php
    - repos/safe_smart_accounts/src/Ui/PaymentView.php
    - repos/safe_smart_accounts/safe_smart_accounts.services.yml
    - repos/safe_smart_accounts/js/transaction-manager.js
    - repos/safe_smart_accounts/src/Abi/Erc20Selectors.php
    - repos/safe_smart_accounts/tests/src/Kernel/SettingsConfigTest.php
    - repos/safe_smart_accounts/tests/src/Unit/Abi/AbiDecoderTest.php
    - repos/group_treasury/group_treasury.services.yml
    - repos/group_treasury/group_treasury.module
    - repos/group_treasury/src/Form/TreasuryTransactionProposeForm.php
    - repos/group_treasury/tests/src/Kernel/MembershipChangeNonceTest.php
    - html/modules/custom/localnodes_platform/modules/localnodes_web3/localnodes_web3.install
    - tests/web3/safe-transaction-flows.test.ts
    - html/modules/contrib/group_treasury (gitignored lane symlink to ../../../repos/group_treasury; the alpha1 dist copy moved to repos/.dist-alpha1/group_treasury)
decisions:
  - "Sponsored refusals: SponsorCapReachedException 429 {error, until (ISO UTC), until_text}; SponsorRefusedException 403; SponsorNotConfiguredException 503; SponsorConflictException (relayer simulation_failed) 422, not 409, because the kept browser code reads 409 as 'already sent'; any other SponsorException (unavailable) 503. A payment already sent and pending is 409 before the sponsor is asked."
  - "The sponsored copy and the drupalSettings flag are for group pages only (PaymentView audience 'group'). The relayer only sends for Safes registered with it (D-18), so a personal account's payment would be refused."
  - "The send panel starts at state 2 ('Sending', help 'The community is sending the payment.') and never shows state 1. Removing state 1 from the step list, as the UI-SPEC says, needs a third panel kind in flow-panel.js and SafeUi::panelSteps(), which were outside this plan's files (inbox)."
  - "After a sponsored send the browser reads /status every 3 s, up to 20 times, then shows the waiting-for-the-record state; Send never comes back once the server may have sent."
  - "A server error (500) after a sponsored request hides Send and asks for a reload, because the sponsor may already have sent it."
  - "The filler is created with status pending, the cancelled proposal's creator as created_by, under the Safe's nonce lock, and only when a later proposal exists and no proposal that isn't cancelled holds the nonce."
  - "Token decimals for R4 come from the fund's chain snapshot (BalanceReader rows); a token whose decimals were never read is refused. A token must be in the fund network's registry entry."
  - "TreasuryPaymentBuilder::validate() returns messages keyed by field (recipient, amount, asset) plus the clean values, by running SafeTransactionFormTrait on a throwaway FormState; the form copies the messages with setErrorByName()."
  - "The form takes to, value and data from toTransaction(); a site admin's own call data and operation (D-16) still win."
requirements-completed: [UX-01, GAS-01, GOV-03]
metrics:
  duration: about 55 min of work over 2026-11-08 12:27 to 13:25 UTC, mostly waiting on suite runs
  completed: 2026-11-08
estimate:
  tokens: 100000
actuals:
  tokens: 32000
  tasks: 3
  commits: 3
plan_head_before: 1caee4d724cbb51e475a55ed3105d37e2750fcf9
plan_head_after: 3e971b37683c31a827e037ab3264df14c901e164
module_commits:
  safe_smart_accounts: 6
  group_treasury: 2
module_heads:
  safe_smart_accounts: "25-governance-requests a205339 -> 036314a"
  group_treasury: "25-governance-requests 3d4fa12 -> 1ab3a61 (1.0.x was 57f1b62)"
---

# Phase 25 Plan 15: Sponsored group payments, the sponsored nonce filler and the payment builder Summary

A fully approved group payment can now be sent by the community's sponsor instead of an organizer's wallet, behind a setting that localnodes_web3 turns on; a proposal cancelled behind a later one gets a no-op filler through the Safe; and group_treasury has a payment builder that turns the T5 fields into a transaction for native currency or a registry token, which V5 can reuse.

## Where the work landed

- **Precondition override.** ROADMAP still shows Phase 21 unticked, so both preconditions ("ROADMAP marks Phase 21 complete") fail as written, checked read-only. The orchestrator's 25-ORCH-INBOX ruling on 25-14, answer (a), names this plan among those it unblocks ("Blocks: 25-14, then 25-15, 25-16 and later"). The work ran under that ruling, as 25-14 did.
- **safe_smart_accounts:** branch `25-governance-requests` (local only), a205339 to 036314a, 6 commits.
- **group_treasury:** `git switch -c 25-governance-requests origin/21-real-reads`. The checkout was on `1.0.x` 57f1b62; the new branch starts at 3d4fa12, the commit Phase 21 ended on. The lane's installed copy (drupal.org 1.0.0-alpha1 in composer.lock) is 3d4fa12 plus packaging lines and LICENSE.txt (`git archive` and `diff -rq`). The upstream tracking was removed so nothing can push by accident. 2 commits.
- **Lane wiring:** like 25-14 for SSA, `html/modules/contrib/group_treasury` is now a gitignored symlink to `../../../repos/group_treasury`, and the alpha1 dist copy is at `repos/.dist-alpha1/group_treasury`. Without it the tests would load the untouched alpha1 code. A later `composer install` would undo it; restore with `rm html/modules/contrib/group_treasury && mv repos/.dist-alpha1/group_treasury html/modules/contrib/`.
- Every PHPUnit run used `DDEV_NETWORK=ddev-fresh3-p25_default` and `DDEV_WEBSERVER_IMAGE=ddev/ddev-webserver:v1.25.4-fresh3-p25-built`; group_treasury runs also used `PHPUNIT_IGNORE_CONTRIB_DEPRECATIONS=1` (see Verification).

## What was built

**Task 1, R5 on the server (tracer).** SSA RED 8ee3411, GREEN 15a7106; fresh3 RED e5bc154, GREEN 422fe1c.
- `sponsored_execution: false` in config/install, with schema. The settings form now keeps the key when it saves (it rebuilt the whole object with `setData()`).
- `executeTransaction()` keeps its order: ownership, executed, cancelled, `canExecute()` (TM-106), then the body. Only `{"sponsored": true}` takes the new branch; any other body takes the kept wallet path, unchanged.
- The branch refuses with 400 unless the setting is on and gas_sponsor's sponsor and date helper are present. It refuses with 409 if the payment was already sent and is pending. It reads the chain id from the registry, sorts the stored approvals by owner address (one per owner, format-checked), concatenates them, and calls `sponsorSafeExecution()` with `{to, value, data, operation}`. The returned hash goes through the kept `applyExecution()`, so the answer has the kept key list and the receipt decides (TM-107).
- A cap refusal is 429 with `error`, `until` (ISO UTC) and `until_text` from `gas_sponsor.dates->timeOrShort()`: "2:30 PM MST" on the viewer's same day, "Nov 9, 2:30 PM MST" on another (D-30). Logs carry the class and a sanitized reason only.
- No dependency on gas_sponsor: `create()` gets its services with `NULL_ON_INVALID_REFERENCE`, which runs on every request that builds the controller. The info.yml is unchanged.
- `localnodes_web3_install()` calls `_localnodes_web3_enable_sponsored_execution()`, which sets the key TRUE when gas_sponsor is enabled, idempotently.
- Tracer gate: the Task 1 verify (SponsoredExecuteTest, then HappyPathEndpointsTest) was re-run end to end after GREEN and passed before Task 2 started.

**Task 2, R5 in the browser, the copy and the filler.** SSA RED 1e4d625, GREEN 339eeb6; fresh3 RED 3e971b3.
- `PaymentView` gets two optional arguments (`@config.factory`, `@?gas_sponsor.sponsor`). On a group page with sponsoring available, a ready payment says "The community covers the network fee for this step." above Send, and the page sets `drupalSettings.safeSmartAccounts.sponsored`. Every page now carries the `config:safe_smart_accounts.settings` cache tag. With the setting off, without gas_sponsor or on a personal page, nothing rendered changes: the 813-test SSA suite, including PaymentViewTest unmodified, passed.
- `transaction-manager.js`: with the flag, Send never touches the wallet. It posts `{"sponsored": true}`, starts the panel at "Sending" with "The community is sending the payment.", reads `/status` until the record confirms, and shows "Payment sent." with the record link. A 429 shows "The community's network fee limit is reached. Send it again after ‹until_text›." and keeps Send; 400, 403, 422 and 503 show the server's fixed sentence and keep Send; 409 reads the row; anything else hides Send and asks for a reload. The file formats no date.
- `SafeTransactionService::createNonceFiller()` creates the filler: to the Safe, value 0, data 0x, operation Call, at the cancelled nonce, description "Keeps later payments in order. No money moves.", status pending. It is approved like any payment and blocks the later one until sent (PaymentState `waiting_earlier`, tested).

**Task 3, R4.** SSA RED 4ad34dd, GREEN 036314a; GT RED 876e4b7, GREEN 1ab3a61.
- `Erc20Selectors::TRANSFER` (0xa9059cbb), checked against keccak256 in `AbiDecoderTest::testSelectorsMatchKeccak`.
- `TreasuryPaymentBuilder` (service `group_treasury.payment_builder`) uses SafeTransactionFormTrait:
  - `buildElements($group, $options)` gives T5's recipient and amount fields;
  - `validate($group, $values)` gives T5's messages by field and the clean values;
  - `toTransaction($group, $values)` gives `{to, value, data, operation}` and creates nothing. Native pays the recipient; a registry token is `transfer(recipient, amount)` on the token. 0.5 of a 6-decimal token is `transfer(…, 500000)`.
  - It refuses excess decimals for the asset, zero, non-numbers, assets outside the registry, tokens whose decimals were never read, a recipient that isn't an address, and the fund itself.
- `TreasuryTransactionProposeForm` builds its two fields, checks them and takes to, value and data through the service. It keeps the nonce, the technical details (a site admin's own data and operation still win), the description, drafts and the save. The existing T5 tests (TreasuryProposeFormTest) pass unmodified.
- R5 wiring: `_group_treasury_withdraw_changes()` calls `createNonceFiller()` right after it cancels a change behind a later payment.

## Commits

| Repo and branch | Commit | What |
|---|---|---|
| safe_smart_accounts `25-governance-requests` | 8ee3411 | test: sponsored execute behind a setting, failing first (R5, 25-15) |
| safe_smart_accounts `25-governance-requests` | 15a7106 | feat: sponsored execute behind a setting (R5, D-22) |
| safe_smart_accounts `25-governance-requests` | 1e4d625 | test: sponsored payment page copy and the cancelled-nonce filler, failing first (R5, 25-15) |
| safe_smart_accounts `25-governance-requests` | 339eeb6 | feat: sponsored execute in the browser, R5 copy, sponsored nonce filler (D-22) |
| safe_smart_accounts `25-governance-requests` | 4ad34dd | test: ERC-20 transfer selector, failing first (R4, 25-15) |
| safe_smart_accounts `25-governance-requests` | 036314a | feat: ERC-20 transfer selector (R4, D-22) |
| group_treasury `25-governance-requests` | 876e4b7 | test: payment builder and the cancelled-nonce filler, failing first (R4, R5, 25-15) |
| group_treasury `25-governance-requests` | 1ab3a61 | feat: payment values to a module transaction (R4, D-22) |
| fresh3 `main` | e5bc154 | test(25-15): localnodes_web3 turns sponsored sending on when gas_sponsor is enabled, failing first |
| fresh3 `main` | 422fe1c | feat(25-15): localnodes_web3 turns on sponsored sending of group payments at install (R5) |
| fresh3 `main` | 3e971b3 | test(25-15): sponsored send in the browser, failing first (R5) |
| fresh3 `main` | next commit | docs(25-15): this summary, the ROADMAP tick, the resume row and the inbox entry |

`commits: 3` is `git rev-list --count 1caee4d..HEAD` before the docs commit. Module counts are `rev-list --count` from each branch's base. Nothing was pushed.

## Verification run

- RED evidence:
  - Task 1: SponsoredExecuteTest and SettingsConfigTest gave 15 errors and 2 failures ("sponsored_execution missing schema", the key not installed); SponsoredExecutionDefaultTest gave 1 error and 1 failure (helper undefined).
  - Task 2: NonceFillerTest gave 6 errors ("Call to undefined method …createNonceFiller()"); SponsoredPaymentViewTest gave 1 failure; vitest gave 6 failed sponsored cases. The 409 case first passed through the wallet path, so it got a "no wallet calls, posted {sponsored: true}" assertion before the RED commit.
  - Task 3: AbiDecoderTest gave 1 failure (no TRANSFER constant); TreasuryPaymentBuilderTest gave 13 errors (no service), after the refused-value cases were changed to resolve the service before `expectException()` (a missing service is also an InvalidArgumentException); MembershipChangeNonceTest gave 1 failure (no filler).
- Task 1 verify: `run-phpunit.sh …/SponsoredExecuteTest.php && run-phpunit.sh …/HappyPathEndpointsTest.php` gave OK (14 tests, 352 assertions) and OK (31 tests, 744 assertions), exit 0. Acceptance: `grep -c "sponsored_execution: false"` is 1; the SSA info.yml has no gas_sponsor. localnodes_web3 tests: OK (22 tests, 399 assertions).
- Task 2 verify:
  - vitest `safe-transaction-flows.test.ts`: 37 passed;
  - NonceFillerTest: OK (6 tests);
  - `run-phpunit.sh repos/safe_smart_accounts/tests`: OK (813 tests, 12231 assertions) in 9:48, exit 0;
  - the whole `tests/web3` vitest folder after Task 3: 6 files, 143 passed;
  - after the group_treasury symlink swap, the SSA tests that boot group_treasury (SignerAutocompleteScopeTest, SharedAccountsListTest, SafeAccountManageFormTest): OK (48 tests, 1200 assertions).
- Task 3 verify: `PHPUNIT_IGNORE_CONTRIB_DEPRECATIONS=1 run-phpunit.sh repos/group_treasury/tests && run-phpunit.sh repos/safe_smart_accounts/tests/src/Unit && [ branch = 25-governance-requests ]` gave OK (233 tests, 8464 assertions) and OK (231 tests, 589 assertions), exit 0. Acceptance: `submitForm()` gets to, value and data from `$this->paymentBuilder->toTransaction()`.
- phpcs (Drupal, DrupalPractice) reports nothing new on the changed files. Remaining findings are in lines this plan didn't write:
  - SafeTransactionController: an unused `AccessDeniedHttpException` import and no final newline;
  - PaymentView: four long arrays and three docblocks;
  - AbiDecoderTest: two array closing parentheses;
  - group_treasury.module: lines 99, 106, 165, 385 and 387;
  - MembershipChangeNonceTest: line 44.
- phpstan level 6 (gas_sponsor's phpstan.neon) reports no new errors in the new code. The remaining errors are iterable types, `new static()` and EntityInterface method calls in Phase 21 code. The new controller, service, builder and test code is clean.
- `scripts/ci/check-web3-gates.sh`: clean.

## Deviations from Plan

**1. [Precondition override, orchestrator ruling] Phase 21 isn't ticked in ROADMAP.** See "Where the work landed".

**2. [Rule 1 - Bug] Files outside the plan's list in SSA.**
- `SafeSettingsForm::submitForm()` rebuilt the settings with a fixed map, so any admin save would have deleted `sponsored_execution`. It now keeps the key.
- `SettingsConfigTest` pinned the installed keys to rpc, ui and security. It now lists `sponsored_execution` and has a case showing a save keeps it.
- `safe_smart_accounts.services.yml` gives PaymentView its two optional arguments (`@config.factory`, `@?gas_sponsor.sponsor`).
- `SponsoredPaymentViewTest` is a new sibling of NonceFillerTest, as the plan allowed.

**3. [Rule 3 - Blocking] The filler's call site is in group_treasury.** The cancel path from 21-23 is `_group_treasury_withdraw_changes()` in `group_treasury.module`, which was in no task's file list. The SSA side (`createNonceFiller()` and NonceFillerTest) landed in Task 2. The one-line call and two MembershipChangeNonceTest cases landed in Task 3, test-first, after the branch switch. The existing reversal tests pass unmodified, because their `proposals()` helper skips data 0x rows.

**4. [Rule 3 - Blocking] The lane's group_treasury was swapped for a symlink.** See "Where the work landed".

**5. [Tooling] vitest.** The lane has no node_modules, so `npx --no-install vitest` can't run. No package was installed. Each run used fresh3-work's vitest 3.2.4 (the lockfile's version) read-only:
```
/home/dev/Code/localnodes/fresh3-work/node_modules/.bin/vitest run --root /home/dev/Code/localnodes/fresh3-p25 --config <scratchpad>/vitest-lane/vitest.config.mjs
```
The scratch config is the repo's `vitest.config.ts` without the `vitest/config` import, which can't resolve from the lane. Vite created its cache in the lane's gitignored `node_modules/`.

**6. [Tooling] group_treasury exit status.** Every group_treasury kernel run exits 1 with OK, because of Group 2.3.1's own deprecations; an untouched TreasuryUnlinkTest does the same. The verify chain used Phase 21's documented `PHPUNIT_IGNORE_CONTRIB_DEPRECATIONS=1` workaround (21-12, 21-15, 21-17).

**7. [Design reading] The send panel starts at Sending; it doesn't drop state 1 from the list.** See decisions; inbox item 2.

**8. [Design reading] Sponsored copy on group pages only.** See decisions; inbox item 3.

**9. [Decision] Conflict is 422, and a sponsored 500 hides Send.** See decisions.

**10. [Test fixes between RED and GREEN, behaviour unchanged]**
- The refused and conflict exceptions take a message and a reason.
- Enabling gas_sponsor rebuilds the container, so SponsoredExecuteTest puts the RPC mock and the frozen clock back after it.
- NonceFillerTest's later payment has both approvals, so the state that applies is `waiting_earlier`.
- TreasuryPaymentBuilderTest compares only the builder's own amount attributes (the built form adds `data-drupal-selector`) and leaves the help line to each caller.
- Method names became lowerCamel for phpcs.

## Known Stubs

None. The filler's title on its own page reads "Payment: 0 ETH to ‹the fund's Short ID›" with the 21 template; its list name is the description. This is the 21 rendering, not a stub; inbox item 1 asks about copy.

The broken-windows ledger was not written: lane rules allow only the ROADMAP verb.

## Threat model

- **TM-106 (under-signed sponsored execute):** `canExecute()` stays first; a test shows 2 of 3 never reaches the sponsor. The Safe checks the signatures again, and the relayer simulates before sending.
- **TM-107 (shown as done without proof):** the sponsor's hash goes through `ReceiptStatusUpdater::applyExecution()`; confirmed only on ExecutionSuccess from this Safe (Run 1b receipt), pending when not mined.
- **TM-108 (filler moves money or blocks payments):** the filler is fixed to to = the Safe, value 0, data 0x, operation 0; it is made once per cancelled nonce under the nonce lock, and only when a later proposal waits (tests).
- **TM-109 (precision, token encoding):** brick/math through TokenAmount; excess decimals refused per asset; the transfer selector is checked against keccak; token decimals come only from the chain snapshot.
- **T-25-SC:** no package was installed.

Threat flags: none outside the model. The sponsored branch is a new use of the existing execute route; its access callback and CSRF requirement are unchanged.

## GitHub and drupal.org gate (HOLD list)

- **fresh3 422fe1c** (localnodes_web3_install sets `sponsored_execution`, a key only SSA 25-governance-requests has a schema for) and **e5bc154** (its test, which saves that key under strict schema) must not reach GitHub main until SSA alpha2 is tagged and fresh3's lock is bumped. On alpha1 the install hook would save a key with no schema: harmless at runtime, but the kernel test fails.
- **fresh3 3e971b3** (vitest cases for the sponsored send) loads `repos/safe_smart_accounts/js/transaction-manager.js`. On GitHub CI `repos/` is gitignored, so the whole file skips (`describe.skipIf(!present)`) and nothing fails there. It fails only on a dev checkout whose SSA clone lacks the 25-governance-requests JS. Holding it with the other two is the orchestrator's call; it is safe to sync on its own.
- group_treasury `25-governance-requests` needs SSA `25-governance-requests` (`createNonceFiller()`, `Erc20Selectors::TRANSFER`). A GT release must follow the SSA alpha2 and raise its `drupal/safe_smart_accounts` constraint.
- Pushing either branch to its hub, merging to 1.0.x and tagging are the orchestrator's and Tom's steps.

## Decisions for later plans

- **25-23 (V5 payment proposal):**
  - Inject `group_treasury.payment_builder`. Use `buildElements($group, ['help' => …])` for the fields and `validate($group, ['recipient', 'amount', 'asset'])` for messages keyed by field, then `setErrorByName()`.
  - Use `toTransaction($group, $values)` for the module transaction; asset is 'native' or a registry token address.
  - A token payment needs the token's row in the fund's snapshot (`decimals` read from the chain). Refresh the snapshot first if V5 offers test USDC.
  - The SafeSnap transaction is `{to, value, data, operation: 0}`.
- **25-16, 25-18, 25-24 (setup batches, mint batches, execution through the Safe):** a Safe transaction with enough approvals can go through `POST /safe-accounts/{id}/transactions/{tx}/execute` with `{"sponsored": true}`. Handle 429 `until_text` (show it as is), 403/503/422 (nothing sent) and 409 (already sent). The relayer only sends for Safes registered with it (D-18), so registration has to come first.
- **25-28:** add the three fresh3 commits above to the HOLD list. Release order: SSA alpha2 (R1 to R5), then group_treasury with the raised constraint.
- **25-29 (a11y):** the sponsored panel is the 4-step receipt panel starting at step 2; axe should see it with the `sponsored` flag set.
- **25-28 (SSA alpha2 packaging):** `SafeTransactionController` and `PaymentView` now import `Drupal\gas_sponsor\…` classes. At runtime this is safe without gas_sponsor (nullable arguments get NULL, and `instanceof` and `catch` on a missing class never autoload), and SSA's info.yml has no new dependency. But drupal.org's GitLab CI phpstan will report unknown classes unless SSA's composer.json lists `drupal/gas_sponsor` under `require-dev` (and `suggest`), or the phpstan config scans its path. The lane's phpstan passed only because the `html/modules/contrib/gas_sponsor` symlink exists. So gas_sponsor goes to drupal.org before (or with) SSA alpha2.
- **Lane:** both `html/modules/contrib/safe_smart_accounts` and `html/modules/contrib/group_treasury` are now symlinks; see deviation 4 before any `composer install`.

## Self-Check: PASSED

- Files exist: the six created files and the modified files listed under key-files. `html/modules/contrib/group_treasury` is a symlink to `../../../repos/group_treasury`.
- Commits are ancestors: 8ee3411, 15a7106, 1e4d625, 339eeb6, 4ad34dd and 036314a of SSA `25-governance-requests`; 876e4b7 and 1ab3a61 of GT `25-governance-requests`; e5bc154, 422fe1c and 3e971b3 of fresh3 `main`.
