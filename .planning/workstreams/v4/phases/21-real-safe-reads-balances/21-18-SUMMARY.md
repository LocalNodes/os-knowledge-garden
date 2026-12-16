---
phase: 21-real-safe-reads-balances
plan: 18
subsystem: safe_smart_accounts
status: complete
tags: [t4-personal, salt-nonce, network-registry, tm-38, claim-expiry, recheck-throttle, squatting, receipt-panel, wallet-errors, d-01b, d-15, d-21, d-27, d-33, chain-04, tdd, phpunit-kernel, vitest]

requires:
  - phase: 21-real-safe-reads-balances
    provides: "21-10: SafeUi (testNetworkBannerForChoices, organizerNetworkLabel, feeNote, receiptPanel, inlineAlert), ErrorSummaryTrait; 21-11: registry-driven SafeAccount.network; 21-13: ReceiptVerifier, ReceiptStatusUpdater (applyDeployment active guard, recheckDeployment), receipt_status; 21-16: Drupal.safeSDK.deploymentConfig/isCorrectNetwork(provider, id)/network/networkLabel/explorerAddressUrl, walletErrors, flowPanel; 21-17: TreasuryLinkForm holder check with recheck; 21-35: JsonErrorTrait"
provides:
  - "SafeAccountFormTrait: networkChoices(), buildNetworkField() (registry radios / value), buildTreasuryNetworkField() delegates, buildThresholdField(['audience','approvers','default_value']), buildSignersFieldset(['audience','group_id','viewer','admin_signers','show_admin_warning']), signerSearchContext(), buildTechnicalDetails(), buildSaltNonceField() (#access admin), generateSaltNonce(): string (random_int(1, PHP_INT_MAX)), saltNonceFor(), isValidSaltNonce(), validateApproverRows(), defaultThreshold() (more than half), thresholdSentence()"
  - "Library safe_smart_accounts/approval_fields (js/approval-fields.js, behavior safeApprovalFields)"
  - "hook_safe_smart_accounts_signer_candidates(string $context, array $params, AccountInterface $caller): int[] (safe_smart_accounts.api.php); SafeSignerAutocompleteController::CONTEXTS = ['personal','group']; UserSignerResolver::searchUsers(string $search, int $limit, array $candidate_uids)"
  - "ReceiptStatusUpdater: EXPIRED, HELD, CLAIMED_AT ('deployment_claimed_at' in SafeAccount metadata), claimDeployment(), claimedAt(), throttled recheckDeployment(); constructor + @config.factory, @datetime.time, @keyvalue, @entity_type.manager"
  - "Setting rpc.claim_expiry_minutes (default 30, schema, install YAML, settings field 1-1440)"
  - "getConfiguration serves salt_nonce as a decimal string"
  - "Drupal.safeDeployment.runDeploy(options); legacy updateDeploymentStep/getCurrentStep/getSafeConfiguration/updateSafeAccountEntity kept (text only) for group_treasury until 21-22"
  - "TreasuryLinkForm HELD_PERSONAL: someone else's personal account links only for an on-chain owner"
  - "Test module safe_smart_accounts_signer_test; Kernel SafeAccountCreateFormTest (19), SignerAutocompleteScopeTest (5), ClaimExpiryTest (11); TreasuryLinkFormTest 26 -> 29; vitest safe-deploy-flows 6 -> 13"
affects: [21-19, 21-20, 21-22, 21-24, 21-26, 21-27, 21-28, 21-29, 21-30, 21-32]

estimate:
  tokens: 105000
actuals:
  tokens: 51882      # chars/4: git diff 1e19b34..5baaf9c in repos/safe_smart_accounts (171783) + 43194e6..1dd7271 in repos/group_treasury (17167) + tests/web3 in fresh3 (18578)
  tasks: 5           # Tasks 1-3 of the plan, plus the orchestrator's expiry/throttle/squatting pair and the coordinator's group-link case
  commits: 11        # MEASURED in repos/safe_smart_accounts (the code repo): git rev-list --count 1e19b34..HEAD = 11. repos/group_treasury: 5 (git rev-list --count 43194e6..HEAD). fresh3: 1 test commit (7810794) plus this docs commit
plan_head_before: "repos/safe_smart_accounts 1e19b3437fe87373b19debb112fa4b16ae2fab17; repos/group_treasury 43194e6b6a0a1adc5b945f273d68df2a464ebe01; fresh3 a1ad9709378df6dbcafd5649d65861191a3dc08b"
plan_head_after: "repos/safe_smart_accounts 5baaf9c0d7eac5e132fbac57d94c8f2a4bd356e7; repos/group_treasury 1dd7271bc4959eb121b075610bfa0ab9aa3896d7; fresh3 7810794 (before this docs commit)"

tech-stack:
  added: []
  patterns:
    - "A form state with nothing to submit renders no <form>: '#theme_wrappers' => [] plus an #after_build that hides form_build_id/form_token/form_id"
    - "Per-row button labels that change with input are matched against the labels of the build the browser saw (stored in form state, reused while a POST is processed)"
    - "Claims carry their own clock: the claim time is written by the server at the transition into deploying, never taken from the browser's metadata"
    - "A per-entity re-check throttle in a key-value collection, bypassed once a deadline has passed"
    - "Extension hook for a security boundary (TM-38): no implementer means no results"

key-files:
  created:
    - repos/safe_smart_accounts/js/approval-fields.js
    - repos/safe_smart_accounts/safe_smart_accounts.api.php
    - repos/safe_smart_accounts/tests/src/Kernel/SafeAccountCreateFormTest.php
    - repos/safe_smart_accounts/tests/src/Kernel/SignerAutocompleteScopeTest.php
    - repos/safe_smart_accounts/tests/src/Kernel/ClaimExpiryTest.php
    - repos/safe_smart_accounts/tests/modules/safe_smart_accounts_signer_test/ (info.yml, .module)
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/tdd-red/21-18-{task1,task1-tm38,expiry,expiry-settings,task2,gt-personal}-red.{json,xml} + -console.txt, 21-18-task3-red-vitest.{json,xml} + -console.txt
  modified:
    - repos/safe_smart_accounts/src/Form/SafeAccountCreateForm.php
    - repos/safe_smart_accounts/src/Form/SafeAccountFormTrait.php
    - repos/safe_smart_accounts/src/Controller/SafeSignerAutocompleteController.php
    - repos/safe_smart_accounts/src/Service/UserSignerResolver.php
    - repos/safe_smart_accounts/src/Service/ReceiptStatusUpdater.php
    - repos/safe_smart_accounts/src/Controller/SafeDeploymentController.php
    - repos/safe_smart_accounts/src/Form/SafeSettingsForm.php
    - repos/safe_smart_accounts/js/safe-deployment.js
    - repos/safe_smart_accounts/safe_smart_accounts.libraries.yml
    - repos/safe_smart_accounts/safe_smart_accounts.services.yml
    - repos/safe_smart_accounts/safe_smart_accounts.routing.yml
    - repos/safe_smart_accounts/config/install/safe_smart_accounts.settings.yml
    - repos/safe_smart_accounts/config/schema/safe_smart_accounts.schema.yml
    - repos/safe_smart_accounts/tests/src/Kernel/HappyPathEndpointsTest.php
    - repos/safe_smart_accounts/tests/src/Kernel/JsonErrorBodyTest.php
    - repos/safe_smart_accounts/tests/src/Kernel/SettingsConfigTest.php
    - repos/group_treasury/src/Form/TreasuryLinkForm.php
    - repos/group_treasury/tests/src/Kernel/TreasuryLinkFormTest.php
    - repos/group_treasury/src/Controller/GroupTreasuryController.php
    - repos/group_treasury/tests/src/Kernel/TreasuryStatesTest.php
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/21-LIVE-CHECK.md (one line in § Kept flows off)
    - tests/web3/safe-deploy-flows.test.ts
    - .planning/WINDOWS.md (one stub appended)
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/deferred-items.md

key-decisions:
  - "Squatting (check 4, personal create): the address a personal create claims is reported at update-deployment. Another SafeAccount holds it only on the same network and only while active or deploying (pending and error hold nothing); the lookup is case-insensitive. A deploying holder is re-checked first (expiry applies). An active holder, or a holder citing the same transaction hash, refuses the report. A holder that is still an unconfirmed claim with another hash loses to a report whose receipt is CONFIRMED: the factory creates an address once, so that claim can't be right, and it is failed and released. Without that rule a squatter could re-claim after every expiry and hold the address for good"
  - "Group link to someone else's personal SafeAccount (coordinator's added check): option (b). It links only when the organizer's connected address is one of the Safe's on-chain owners, from the link's own chain read (no extra RPC). Anyone else gets one sentence that names nobody: \"This account is someone else's shared account on this site. Only one of its approvers can link it.\" The holder counts when active, or deploying after its re-check. The user's own personal account and pending/failed accounts don't count. The link creates the group's own record and never touches the personal one"
  - "The claim time lives in SafeAccount metadata (deployment_claimed_at), written by the server when a claim starts (a new hash or address, or the first one), else the record's created time. No new base field, so no entity-definition update on the dev site. update-deployment strips that key from browser-sent metadata"
  - "Throttle: recheckDeployment reads at most once per rpc.refresh_min_interval (15 s) per Safe, tracked in the keyvalue collection safe_smart_accounts.deployment_recheck. A throttled call returns NULL (nothing checked). Once the claim is past the window the throttle is skipped, so the expiry fires on the first re-check after it"
  - "Expiry: older than rpc.claim_expiry_minutes (strictly greater), the receipt is still read. CONFIRMED activates and FAILED fails as before; anything else returns ReceiptStatusUpdater::EXPIRED, sets error and empties the address, and keeps the hash"
  - "salt_nonce is stored as an int on SafeConfiguration and served as a decimal string by getConfiguration: random_int(1, PHP_INT_MAX) is 63 bits and JavaScript rounds a JSON number above 2^53, which would change the deployed address"
  - "TM-38: the controller asks the hook only for 'personal' and 'group' (plus a positive group id); the resolver adds uid IN and runs no query for []. With safe_smart_accounts alone the personal search returns nothing until group_treasury's personal branch (D-27) lands in 21-22. Pasting an account ID keeps working"
  - "Personal deploy order: getConfiguration -> deploymentConfig(config.network) -> isCorrectNetwork(provider, config.network) -> panel state 1 -> eth_requestAccounts -> protocol-kit. The wrong network is refused before the connect prompt too"
  - "A failed receipt on the personal flow reads \"Setting up didn't go through. No shared account was created.\" (the personal variant of the copy table's group sentence; new copy for 21-29)"

requirements-completed: []

coverage:
  - id: D1
    description: "Create stores a generated salt nonce (1..PHP_INT_MAX, not the request time) and the registry network; getConfiguration serves both (salt as a decimal string); a non-admin's posted 123 is ignored, an admin's kept; the salt field only for admins inside 'Technical details for administrators'; one entry is a value, two are radios with registry labels in registry order"
    requirement: CHAIN-04
    verification:
      - kind: integration
        ref: "SafeAccountCreateFormTest#testCreateStoresGeneratedSaltNonceAndRegistryNetwork, #testNonAdminPostedSaltNonceIsIgnored, #testAdminPostedSaltNonceIsKept, #testSaltNonceFieldIsForAdminsOnly, #testOneEntryHasNoNetworkControl, #testTwoEntriesAreRadiosInRegistryOrder"
        status: pass
    human_judgment: false
  - id: D2
    description: "TM-38: no context, an unknown context or no candidates returns []; searchUsers stays inside the candidate ids and runs no query for []; a module's candidates are the only results, the hook is asked only for known contexts with the caller; approver rows carry ['context' => 'personal'] or ['context' => 'group', 'group' => 7]; JsonErrorBodyTest's autocomplete data set still reaches its forced failure"
    requirement: CHAIN-01
    verification:
      - kind: integration
        ref: "SignerAutocompleteScopeTest (5 tests); JsonErrorBodyTest (8)"
        status: pass
    human_judgment: false
  - id: D3
    description: "Claim expiry and throttle: 31 min released, 29 min kept, confirmed before expiry activates, the window from settings, the real owner's report succeeds after a false claim expires, a confirmed receipt beats an unconfirmed claim inside the window, an unconfirmed report can't take a claimed address, an active holder refuses with no read (any case), another network's holder doesn't block, re-checks 5 s apart don't read, the first re-check after the window reads and expires; settings field and bounds"
    requirement: CHAIN-01
    verification:
      - kind: integration
        ref: "ClaimExpiryTest (11); SettingsConfigTest (15); ReceiptVerifierTest (21, incl. testActivePreVerifierRecordIsNeverReverified); HappyPathEndpointsTest (31)"
        status: pass
    human_judgment: false
  - id: D4
    description: "Plain copy and states (U3, U5-U7, U32-U34, U39): title, intro, legend, '(you)' row, 'Add another person', 'Person n' rows with 'Remove <name>', threshold label and live sentence, more-than-half defaults, the spec's errors with the summary, no form for no account / already has one / no networks, one network named, banner first, fee line right before the primary, receipt panel hidden until submit, no jargon"
    requirement: CHAIN-04
    verification:
      - kind: integration
        ref: "SafeAccountCreateFormTest (19 tests in all)"
        status: pass
      - kind: other
        ref: "node --check js/approval-fields.js; grep -c approval_fields libraries.yml = 1"
        status: pass
    human_judgment: false
  - id: D5
    description: "Personal deploy (ruling A): deploymentConfig and isCorrectNetwork(provider, the Safe's registry id) before eth_requestAccounts; not-ready network refused with zero wallet calls; wrong network refused before the connect prompt with the registry label; setState 1-2-3, Done only on receipt_status confirmed (explorer link, Short ID), pending waits, failed and refused get plain copy; no redirect. The Run 1 regression assertions are all kept"
    requirement: CHAIN-04
    verification:
      - kind: unit
        ref: "tests/web3/safe-deploy-flows.test.ts (13 tests)"
        status: pass
      - kind: other
        ref: "Mutation: deploymentConfig moved after eth_requestAccounts -> 2 tests fail; isCorrectNetwork without the id -> 1 fails; restored -> 13/13"
        status: pass
    human_judgment: false
  - id: D6
    description: "Group link to someone else's personal account: refused for a non-owner organizer with the fixed sentence (the person never named), allowed for an on-chain owner with the group's own record; the personal record (owner, network, address, status, threshold, metadata, configuration label, signers, threshold, salt) unchanged either way and in no group; a 31-minute-old deploying claim no longer blocks a link"
    requirement: CHAIN-02
    verification:
      - kind: integration
        ref: "TreasuryLinkFormTest#testOthersPersonalAccountRefusedForNonOwner, #testOnChainOwnerLinksOthersPersonalAccount, #testExpiredDeployingClaimFreesTheLink"
        status: pass
    human_judgment: false
  - id: D7
    description: "In the browser: the live sentence's announcement, add/remove rows by AJAX (button matching), the receipt panel run with a real wallet, focus on errors"
    verification:
      - kind: manual
        ref: "21-28 Playwright / 21-30 Run 2 (no wallet or form submit on the dev site in this plan)"
        status: pending
    human_judgment: true

duration: 55min
completed: 2026-11-06
---

# Phase 21 Plan 18: Create a shared account (T4 personal) Summary

**The personal "Create a shared account" form now says everything in plain words, and the server makes the salt nonce (`random_int(1, PHP_INT_MAX)`, only a site admin may set it). The network comes from the registry. The deploy JS checks the Safe's own registry network before it asks the wallet anything. Each step shows in the receipt panel, and "Done" appears only when the public record confirms. That turns back on the personal deploy that 21-16 switched off. A deploy claim that never confirms now expires after 30 minutes (`rpc.claim_expiry_minutes`), and re-checks of a deploying Safe are throttled. Neither a false personal claim nor a group link can squat someone else's Safe address. The signer search finds only the people a module supplies for the form's context (TM-38).**

## Performance

- **Started:** 2026-11-06T16:30Z (bases: safe_smart_accounts 1e19b34, group_treasury 43194e6, fresh3 a1ad970)
- **Completed:** about 17:25Z (about 55 min)
- **Tasks:** the plan's 3, plus the expiry/throttle/squatting pair (orchestrator) and the group-link case (coordinator). Each was a RED commit, then a GREEN commit.

## Acceptance checks

1. **Personal deploy (ruling A).** `runDeploy()` in js/safe-deployment.js:
   - It reads `config.network` from getConfiguration, then calls `Drupal.safeSDK.deploymentConfig(config.network)`, then `Drupal.safeSDK.isCorrectNetwork(provider, config.network)`, and only then `eth_requestAccounts`.
   - The vitest (`Personal deploy: the registry network first`) proves the call order and the registry id passed.
   - A not-ready network (`SSA_NETWORK_NOT_READY`) is refused with zero `ethereum:`/`wallet:` calls and the 21-16 copy.
   - The wrong network is refused before the connect prompt.
   - Mutation checks: moving `deploymentConfig` after the connect fails 2 tests, and dropping the id from `isCorrectNetwork` fails 1.
   - `safe-deploy-flows.test.ts` keeps every Run 1 assertion; only the personal flow's step source and stubs changed (see deviation 6).
2. **Pending-claim expiry.**
   - `rpc.claim_expiry_minutes` has a default of 30, a schema entry, the install YAML and a settings field (1-1440).
   - `recheckDeployment` fails an unconfirmed claim older than the window and releases its address (`EXPIRED`).
   - The required Kernel cases are in ClaimExpiryTest: 31 minutes released, 29 kept, confirmed before expiry activates, and the real owner's create (update-deployment) succeeds after a false claim expires.
   - TreasuryLinkFormTest adds the same for a link.
3. **Recheck throttle.**
   - Re-checks are at least `rpc.refresh_min_interval` (15 s) apart per Safe, tracked in keyvalue `safe_smart_accounts.deployment_recheck`.
   - `testRecheckIsThrottledPerSafe` covers it: no read 5 s later, a read 16 s later.
   - `testExpiryFiresOnFirstRecheckAfterTheWindow` covers the bypass: 10 s after a read, but past the window, it reads and expires.
4. **Personal create squatting.** Decided as in key-decisions ("Squatting").
   - The holder check moved into `ReceiptStatusUpdater::claimDeployment()`. Before, it was an exact-string `loadByProperties` on any network.
   - The rules: same network only, case-insensitive, recheck before refusal, an active or same-hash holder refuses, and a confirmed receipt beats an unconfirmed claim.
   - Tests: `testConfirmedReceiptBeatsAnUnconfirmedClaimInsideTheWindow`, `testUnconfirmedReportDoesNotTakeClaimedAddress`, `testActiveHolderRefusesWithoutReading`, `testHolderOnAnotherNetworkDoesNotBlock`.
   - **The other direction, option (b):** a group link to someone else's personal account works only for an on-chain owner. Tested both ways, and the personal record is unchanged both times.
5. **TM-38 (D-21/D-27).** The search returns only hook candidates for a known context, and nothing by default. `testHookCandidatesAreTheOnlyResults` shows a user outside the candidates (Bea) is never found, even though she matches.
   - The D-27 variant, "a user who shares no group with the owner can't be found", needs group_treasury's personal branch of the hook. The plan gives that branch to 21-22.
   - Until then, the personal search finds nobody. That is safe, and it is logged as a WINDOWS stub.

## Task Commits

repos/safe_smart_accounts (branch 21-real-reads), not pushed:
1. `8e5e784` test: shared account creation (21-18)
2. `4718885` feat: generated salt nonce and registry network on create (D-01b, U1, U4, 21-18)
3. `800e8ba` test: signer search stays inside its context (TM-38, 21-18)
4. `883c3e4` feat: signer search limited to the form's context (D-21, TM-38, 21-18)
5. `319bc61` test: unconfirmed deploy claims expire; re-checks are throttled (21-18)
6. `d4ec2b5` feat: unconfirmed deploy claims expire; settled before refusing (21-18)
7. `2b9b30d` test: plain-language shared account set-up (21-18)
8. `3151d05` feat: plain-language shared account set-up (U3, U5-U7, U32-U34, U39, 21-18)
9. `86efc5e` feat: deploy flow with receipt panel and plain errors (U19-U29, CHAIN-04, 21-18)
10. `501a3aa` fix: the create page's browser title is 'Create a shared account' (21-18)
11. `5baaf9c` style: coding standards on the 21-18 files

repos/group_treasury (branch 21-real-reads), not pushed:
1. `76c51d8` test: linking someone else's personal shared account; expired claims (21-18)
2. `1bdb222` fix: someone else's personal account links only for an on-chain owner (21-18)
3. `3737a59` style: coding standards on the 21-18 link changes
4. `bb9c015` test: a throttled view of a deploying fund stays uncached (21-18)
5. `1dd7271` fix: a deploying fund's tab is never cached, throttled or not (21-18)

fresh3 (main):
1. `7810794` test: personal deploy uses the Safe's registry network first (21-18). This commit has the vitest and the RED evidence recorded up to that point.
2. The docs commit: this SUMMARY, the group-link RED evidence, WINDOWS.md and deferred-items.md.

## TDD Gate Compliance

Every RED was recorded from the real run (`--log-junit`, or vitest `--reporter=junit`) and checked with `gsd-tools check tdd-red-evidence`. Each one returned `RED evidence verified … GREEN authorized`.

| Pair | RED (from the runner) | Why it failed | GREEN |
|------|-----------------------|---------------|-------|
| Task 1 create (`8e5e784`) | `Tests: 6, Assertions: 81, Failures: 6.` | Hard-coded sepolia/hardhat select refused the registry ids; non-admin salt field | `OK (6 tests, 122 assertions)` |
| TM-38 (`800e8ba`) | `Tests: 5, Assertions: 78, Errors: 1, Failures: 4.` | Ben and Bea listed with no context; no candidate limit; no route parameters | `OK (5 tests, 104 assertions)` |
| Expiry (`319bc61`) | `Tests: 11, Assertions: 264, Errors: 3, Failures: 5.` + settings `Tests: 15, Assertions: 195, Errors: 1, Failures: 4.` | No EXPIRED, no setting, the real owner refused, no throttle | `OK (11 tests, 316 assertions)`, `OK (15 tests, 210 assertions)` |
| Task 2 copy (`2b9b30d`) | `Tests: 19, Assertions: 301, Errors: 2, Failures: 10.` | Old copy, a form in no-form states, no panel, banner or fee line | `OK (19 tests, 362 assertions)` |
| Task 3 vitest (`7810794`) | `Tests 7 failed \| 6 passed (13)` | No deploymentConfig; one-argument isCorrectNetwork after connect; no panel states | `Tests 13 passed (13)` |
| Group link (`76c51d8`) | `Tests: 29, Assertions: 1201, Errors: 1.` | A non-owner linked another user's personal account | `OK (29 tests, 1214 assertions)` |
| Tab cache (`bb9c015`) | `Tests: 10, Assertions: 333, Failures: 1.` | A throttled view of a deploying fund was cacheable (max-age -1) | `OK (10 tests, 333 assertions)` |

- **Tracer gate (Task 1):** no `gate` attribute; the verify is automated only. It was re-run on the committed tree (`OK (6 tests, 122 assertions)`, HappyPath `OK (31 tests, 711 assertions)`) before expanding.
- **Corrected after Task 2's RED:** two assertions in `testBannerAndFeeLine` were test bugs.
  - The banner text is split by a `<strong>`.
  - The fee check now asserts that the next `<input>` is the primary button.
  - Both are noted in the RED evidence.

## Verification (copied from the runners)

| Check | Result |
|-------|--------|
| `PHPUNIT_IGNORE_CONTRIB_DEPRECATIONS=1 bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests` (final tree 5baaf9c) | `OK (500 tests, 6097 assertions)`, exit 0, 09:55 |
| `PHPUNIT_IGNORE_CONTRIB_DEPRECATIONS=1 bash scripts/run-phpunit.sh repos/group_treasury/tests` (final tree 1dd7271) | `OK (78 tests, 2969 assertions)`, exit 0, 03:24 |
| The same on 3737a59 (before the tab-cache fix) | `OK (77 tests, 2937 assertions)`, exit 0, 03:18 |
| Earlier full runs (tree d4ec2b5..86efc5e + 1bdb222) | ssa `OK (500 tests, 6097 assertions)` exit 0, 09:44; gt `OK (77 tests, 2937 assertions)` exit 0, 03:32 |
| `npx vitest run tests/web3` | `Test Files 2 passed (2)`, `Tests 40 passed (40)` (safe-deploy-flows 13, safe-js 27) |
| Per-path: SafeAccountCreateFormTest / SignerAutocompleteScopeTest / ClaimExpiryTest / SettingsConfigTest / ReceiptVerifierTest / HappyPathEndpointsTest / JsonErrorBodyTest | 19 / 5 / 11 / 15 / 21 / 31 / 8 tests, all OK |
| group_treasury TreasuryLinkFormTest / TreasuryStatesTest (after the throttle) | `OK (29 tests, 1214 assertions)` / `OK (9 tests, 301 assertions)` |
| `! grep -nE "time\(\)\|'sepolia'\|Sepolia\|Hardhat"` the form and the trait | no lines |
| `grep -c "random_int(1, PHP_INT_MAX)"` trait | 1 |
| `grep -c safe_smart_accounts_signer_candidates` controller / api.php | 2 / 1 |
| `node --check` approval-fields.js, safe-deployment.js | exit 0 |
| `! grep -nE "alert\(\|innerHTML\|etherscan\|[Ss]epolia\|11155111\|window\.location…=\|Drupal\.message\("` safe-deployment.js | no lines |
| `grep -c "Drupal.t("` safe-deployment.js / flowPanel / receipt_status | 13 / 6 / 4 |
| `grep -c approval_fields` libraries.yml / `Drupal.announce` approval-fields.js | 1 / 2 |
| phpcs Drupal,DrupalPractice on the changed files | Clean for what this plan added. The remaining findings are on older lines: the trait's 1.0.x inline comments and TreasuryLinkForm/TreasuryLinkFormTest lines from 21-17 |

Every PHPUnit call ran after the 21-VALIDATION slot check, one path per call, with at most two containers machine-wide.

## What the personal create page shows (dev site, GET only)

`ddev drush cr`, then a `drush uli` session (only the session write), then GET `/user/{uid}/safe-accounts/create`, both 200:

- **uid 3** (connected address, no shared account). Browser title "Create a shared account". The page shows, in order:
  - "Test network: no real money moves here."
  - The intro: "A shared account holds money that needs one or more people to approve each payment. Choose who approves, then confirm it in your wallet."
  - The receipt panel, hidden: "Creating your shared account", with "Waiting for your approval / Confirm it in your wallet. / Sending / Waiting for confirmation / Done".
  - **Network** radios: "Ethereum Sepolia" and "Base Sepolia", in that order.
  - **People who approve payments**, with "Only people who have connected an account can approve payments."
  - "0x1b5b...3c2d (you)". The display name is the SIWE short address.
  - "Add another person".
  - **How many people must approve a payment** (min 1, max 1), with "Needs 1 of 1 people to approve a payment.".
  - "This step needs a small network fee, paid from your own wallet. Members never pay it.".
  - "Create shared account" (`data-safe-inflight-text="Creating…"`), then "Back to shared accounts".
  - No salt nonce field.
  - The aggregated JS includes `safeApprovalFields`, `safeDeploymentTrigger` and `deploymentConfig(networkId)`.
- **uid 2** (already has one): no `<form>`, "You already have a shared account." and the link "Open your shared account".

Nothing was submitted, created, configured or enabled. The new setting isn't in the dev site's active config; the code reads it as `?? 30`.

## Deviations from Plan

1. **[Orchestrator truths, scope] Expiry, throttle and squatting are their own RED/GREEN pair.** They touch `ReceiptStatusUpdater`, `SafeDeploymentController::updateDeployment`, the settings schema, install YAML and form, and `services.yml`, none of which are in files_modified. The updater's constructor gains four services. Its only callers are the container and the mocks in JsonErrorBodyTest and HappyPathEndpointsTest.
2. **[Coordinator, group_treasury] TreasuryLinkForm and its test** were changed for the added case (option b). That repo isn't in the plan's files; the coordinator allowed it.
3. **[Rule 1] getConfiguration's salt_nonce became a string.** HappyPathEndpointsTest's 21-01 pin changed from `7` to `'7'`, because a 63-bit number doesn't survive JSON in JavaScript.
4. **[Rule 1] validateForm skipped every AJAX trigger, the primary submit included**, so nothing was ever validated. Now only the add/remove approver buttons (`#safe_signer_button`, `#limit_validation_errors` []) skip it.
5. **[Rule 1] Browser title.** The profile pages render no h1, so the route `_title` was what showed ("Create Safe Smart Account"). It is now "Create a shared account" (routing.yml, outside the files list), pinned in SafeAccountCreateFormTest.
6. **[Vitest stubs] safe-deploy-flows.test.ts.**
   - The personal flow's four steps now come from SafeUi's receipt panel labels, and a flowPanel stub moves them. The PHP step markup they were parsed from is gone (Task 2).
   - The stubs gained `network`, `receipt_status`, `deploymentConfig`, `networkLabel`, `explorerAddressUrl`, `Drupal.t` and `Drupal.announce`, and the harness loads the real wallet-errors.js.
   - Every Run 1 assertion is unchanged, the group flow's included.
7. **[Mock targets] Two test mocks moved to the new entry point.** JsonErrorBodyTest and HappyPathEndpointsTest now mock `claimDeployment` instead of `applyDeployment`. JsonErrorBodyTest's autocomplete data set enables the test module, re-spies the logger after the container rebuild, and passes `context=personal`. The fixed-500 assertions are unchanged.
8. **[SettingsConfigTest] The exact `rpc` arrays and `validValues()` gained `claim_expiry_minutes`,** with two bound data sets and the form-field assertions.
9. **[Copy, for Tom's eye in 21-29]** New strings:
   - "No network is set up on this site yet, so a shared account can't be created. Tell whoever looks after your community's site."
   - "Network: ‹label›" with one entry (the 21-17 pattern).
   - "Setting up didn't go through. No shared account was created."
   - "Remove person ‹n›" for an empty row.
   - "Copy ID for your shared account".
   - The group-link refusal, "This account is someone else's shared account on this site. Only one of its approvers can link it."
10. **[Legacy JS kept] `Drupal.safeDeployment.updateDeploymentStep/getCurrentStep/getSafeConfiguration/updateSafeAccountEntity`** stay for group_treasury's treasury-deployment.js until 21-22. The step helper now sets text only; it had used innerHTML. `updateSafeAccountEntity` accepts both the old 4-argument form and the new 3-argument form.
11. **[Rule 1, group_treasury] The tab of a deploying fund is never cached** (`1dd7271`, GroupTreasuryController, outside the files list). The throttle made a second view inside 15 s skip the re-check. The tab set max-age 0 only after a re-check ran, so that view was cached and later views would never check again: the claim could neither confirm nor expire from the tab. Found on review, after the advisor's "expiry from a GET" question. Pinned by `TreasuryStatesTest::testThrottledViewOfDeployingFundIsNotCached`.
12. **[Trait default] With no `audience`, the builders use the group copy.** TreasuryCreateForm passes none, so it now shows "Organizers who approve payments" and the U7 alert as an inline alert. It still renders. 21-22 reworks it.

No must_have was weakened. The active-record guard test (`testActivePreVerifierRecordIsNeverReverified`) stays green, and update-deployment still answers 400 for an active record.

## Steps skipped under the orchestrator's rule 3

- Not run, and STATE.md not edited: `state.advance-plan`, `state.update-progress`, `state.record-metric`, `state.add-decision` (one per key decision), `state.record-session`.
- `requirements.mark-complete CHAIN-04 CHAIN-01`: not run.
- `roadmap update-plan-progress 21` **was run**: ROADMAP had no other uncommitted hunk, checked right before. It ticked 21-18 and set Phase 21 to 23/46. The change is in the docs commit.

## Known Stubs

- **The personal signer search returns nothing** until group_treasury answers `hook_safe_smart_accounts_signer_candidates('personal', …)` with the owner's group-mates (D-27, 21-22). The approved help text, "Start typing a name, or paste their account ID.", is half true until then: pasting an account ID and typing an exact username both work. This is appended to `.planning/WINDOWS.md` as a stub.

## Threat Flags

| Flag | File | Description |
|------|------|-------------|
| threat_flag: residual | repos/safe_smart_accounts/src/Service/ReceiptStatusUpdater.php | **Claim theft by citing someone else's hash.** A member who reports another person's real deployment hash for that address before its owner does gets a CONFIRMED receipt, because TM-36 checks that the factory created the address, not who created it. The holder then keeps the address against its real owner. This is the same-hash case, where the first reporter wins. It is bounded: the owner's browser reports seconds after mining. Closing it means checking, on CONFIRMED, that the record owner's address is among the Safe's on-chain owners. That is one getOwners read, and every confirmed-deploy test's RPC queue changes. Suggested for 21-19/21-20 or the orchestrator |
| threat_flag: extension-point | repos/safe_smart_accounts/safe_smart_accounts.api.php | A new hook decides who a member can find. Implementers must return only users the caller may see for that context (documented). 21-22 adds the group_treasury implementations |
| threat_flag: enumeration | repos/safe_smart_accounts/src/Form/SafeAccountFormTrait.php | A typed username resolves across all users, so "We couldn't find ‹name›" tells whether that exact username has a connected address. Logged in deferred-items.md |

## Notes for later plans

- **21-22:**
  - Pass `['audience' => 'group', 'group_id' => $group->id(), 'viewer' => …, 'admin_signers' => …, 'show_admin_warning' => …]` to `buildSignersFieldset`.
  - Pass `['audience' => 'group', 'approvers' => n]` to `buildThresholdField`.
  - Attach `safe_smart_accounts/approval_fields` (the threshold field attaches it too).
  - Implement both hook branches.
  - Move treasury-deployment.js to `Drupal.safeDeployment.runDeploy`-style code, or its own flowPanel use, and the `deploymentConfig`-first order.
- **21-24:** `buildSignersFieldset`/`buildThresholdField` with the audience, plus `validateApproverRows()` for the copy.
- **21-26 / 21-27 (D-15 allowlist):** `SafeUi::organizerNetworkLabel()` has two new callers on the personal set-up screen: `SafeAccountFormTrait::buildNetworkField()` (radio labels) and `SafeAccountCreateForm::buildForm()` (the one-entry "Network: ‹label›" note). Add them beside 21-17's TreasuryLinkForm.
- **21-30:** 21-LIVE-CHECK § "Kept flows off" now records the personal deploy as back on (`86efc5e`).
- **Deferred** (deferred-items.md): the "one shared account per person" check counts group funds the organizer owns, and the username resolution note above. **Visible on the dev site now:** uid 13 (proofoftom2) owns safe_account 4, group 5's fund, so `/user/13/safe-accounts/create` shows "You already have a shared account." instead of the form.
- **Dev-site data and the expiry:** a read-only `SELECT` of safe_account shows two records, 3 (uid 2) and 4 (uid 13), both `active`. No record is `deploying`, so no tab view can expire a claim today. A deploying record would expire on the first re-check after 30 minutes. GroupTreasuryController tests `!== NULL`, so an `EXPIRED` result re-renders the tab in its "Setup didn't finish" state.

## Self-Check: PASSED

- Final suites on the final trees: safe_smart_accounts `OK (500 tests, 6097 assertions)`, group_treasury `OK (78 tests, 2969 assertions)`, vitest 40/40
- FOUND: js/approval-fields.js, safe_smart_accounts.api.php, tests/src/Kernel/SafeAccountCreateFormTest.php, SignerAutocompleteScopeTest.php, ClaimExpiryTest.php, tests/modules/safe_smart_accounts_signer_test/ (repos/safe_smart_accounts); tests/web3/safe-deploy-flows.test.ts; the 21-18 tdd-red files
- FOUND (ancestors of repos/safe_smart_accounts HEAD): 8e5e784, 4718885, 800e8ba, 883c3e4, 319bc61, d4ec2b5, 2b9b30d, 3151d05, 86efc5e, 501a3aa, 5baaf9c
- FOUND (ancestors of repos/group_treasury HEAD): 76c51d8, 1bdb222, 3737a59, bb9c015, 1dd7271
- FOUND (ancestor of fresh3 HEAD): 7810794
- Both clones' working trees clean; nothing pushed
