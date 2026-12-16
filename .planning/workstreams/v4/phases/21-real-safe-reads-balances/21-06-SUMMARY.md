---
phase: 21-real-safe-reads-balances
plan: 06
subsystem: safe_smart_accounts, group_treasury
status: complete
tags: [safe-reader, json-rpc, d-13, chain-02, mock-removal, tdd, phpunit-kernel, phpunit-unit]

requires:
  - phase: 21-real-safe-reads-balances
    provides: "21-04: AbiDecoder, Address, Rpc exceptions, tests/fixtures/rpc; 21-05: NetworkRegistry (forAccount/load), eth_rpc_client service; 21-38: EthRpcClientInterface::call(RpcEndpointInterface, ...), Safe\\Selectors; 21-02: Run 1b proved the kept flows on group 5's real treasury"
provides:
  - "Service\\SafeReaderInterface: read(SafeNetworkInterface, string): SafeState; readNonce(SafeNetworkInterface, string): BigInteger"
  - "Service\\SafeReader (service safe_smart_accounts.safe_reader, args @safe_smart_accounts.eth_rpc_client)"
  - "Service\\NotASafeException (getReason(): NO_CODE 'no_code' | NOT_SAFE 'not_safe')"
  - "Value\\SafeState (readonly owners, threshold, nonce, version)"
  - "group_treasury TreasuryAccessibilityChecker(SafeReaderInterface, NetworkRegistry): checkAccessibility(), verifySafeAddress(address, network_id), reasonMessage(reason)"
  - "Kernel SafeReaderTest (26 tests); group_treasury Unit TreasuryAccessibilityCheckerTest (15 tests), the module's first tests/ tree"
  - "Deleted: SafeApiService, SafeBlockchainService, services api_service / blockchain_service, SafeTransactionService::executeTransaction() / updateTransactionStatuses() / updateTransactionStatus() / mapBlockchainStatus(), both mock_mode toggles and schema keys"
affects: [21-09, 21-11, 21-12, 21-15, 21-17, 21-24, 21-32, 21-34, 21-37]

actuals:
  tokens: 23206      # chars/4 over git diff 846eb79..759f2ed (ssa, 71196 chars) + 6926ccc..46e6174 (gt, 21630 chars)
  tasks: 2
  commits: 5         # MEASURED: ssa git rev-list --count 846eb79..HEAD = 3; gt git rev-list --count 6926ccc..HEAD = 2
plan_head_before: "repos/safe_smart_accounts 846eb79841bb95eb9c9a3f6afc0464983b1f342f; repos/group_treasury 6926ccc666c95c8522f1c68cf3ea68ef8d49a7cc"
plan_head_after: "repos/safe_smart_accounts 759f2edc3b141afbb6678d66d5a9f64985a35ae7; repos/group_treasury 46e617411186f3f2d30cb3a72cf1d408438c0a06"

tech-stack:
  added: []
  patterns:
    - "Safe reads go SafeReader -> EthRpcClientInterface::call(network, ...); the registry entry is the endpoint (D-30), and src/Rpc / src/Abi stay untouched"
    - "A chain answer that isn't a Safe's is NotASafeException; an RPC failure stays a typed RpcException; the checker maps both to fixed reason codes and one fixed message per code"
    - "Consumers of reads type-hint SafeReaderInterface, so Unit tests mock it"

key-files:
  created:
    - repos/safe_smart_accounts/src/Service/SafeReaderInterface.php
    - repos/safe_smart_accounts/src/Service/SafeReader.php
    - repos/safe_smart_accounts/src/Service/NotASafeException.php
    - repos/safe_smart_accounts/src/Value/SafeState.php
    - repos/safe_smart_accounts/tests/src/Kernel/SafeReaderTest.php
    - repos/group_treasury/tests/src/Unit/TreasuryAccessibilityCheckerTest.php
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/tdd-red/21-06-task1-reader-red.{json,xml} + -console.txt
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/tdd-red/21-06-task1-checker-red.{json,xml} + -console.txt
  modified:
    - repos/safe_smart_accounts/safe_smart_accounts.services.yml
    - repos/safe_smart_accounts/src/Service/SafeTransactionService.php
    - repos/safe_smart_accounts/src/Form/SafeSettingsForm.php
    - repos/safe_smart_accounts/config/schema/safe_smart_accounts.schema.yml
    - repos/safe_smart_accounts/src/Form/SafeAccountManageForm.php
    - repos/group_treasury/group_treasury.services.yml
    - repos/group_treasury/src/Service/TreasuryAccessibilityChecker.php
    - repos/group_treasury/src/Controller/GroupTreasuryController.php
    - repos/group_treasury/src/Form/TreasuryReconnectForm.php
  deleted:
    - repos/safe_smart_accounts/src/Service/SafeApiService.php (intentional, D-13c)
    - repos/safe_smart_accounts/src/Service/SafeBlockchainService.php (intentional, D-13c)

key-decisions:
  - "SafeReader validates the address first (Address::hasValidChecksum); a malformed address or a wrong mixed-case checksum is NotASafeException not_safe with no request sent, so the checker never sees an \\InvalidArgumentException that would 500 the tab"
  - "A revert is RpcRemoteException with code 3, or any code whose message contains 'execution reverted' (nodes that answer -32000). A revert on getOwners, getThreshold or nonce is not_safe. Any other remote error (rate limit, internal) propagates as RpcRemoteException, so the checker says read_failed, not 'not a Safe'"
  - "An undecodable getOwners / getThreshold / nonce answer (AbiException, '0x', zero owners, not hex, dirty words) is not_safe. A malformed eth_getCode answer is not_safe; '0x' is no_code"
  - "VERSION() is informational: a revert or an undecodable answer gives version ''; transport and chain-mismatch failures still propagate"
  - "Threshold is checked with BigInteger (isLessThan(1), isGreaterThan(count)) before toInt(), so a 2^255 threshold is not_safe, never an overflow"
  - "readNonce() sends only eth_call nonce() (no getCode); '0x' is no_code, anything undecodable not_safe"
  - "The checker maps NotASafeException (both reasons) to not_safe, RpcChainMismatchException to chain_mismatch and any other RpcException to read_failed. Results are exactly ['accessible' => TRUE, 'owners', 'threshold'] or ['accessible' => FALSE, 'reason']"
  - "The reason -> copy table lives in one place, TreasuryAccessibilityChecker::reasonMessage(); the controller and the reconnect form both use it. An unknown reason reads as \"Couldn't read this right now.\""
  - "The whole treasury view uses the chain's owners and threshold, including the per-payment 'Signatures: n of k' line and the Execute-button gate; the SafeConfiguration load for signers/threshold was dropped from buildTreasuryView, so one page can't show two thresholds"
  - "Cache: the inaccessible view now carries max-age 0 (a transient read_failed must not be cached as the tab); the readable view gets max-age 60 (interim, 21-12 moves reads to a snapshot with its own TTL)"
  - "Signers render as #plain_text items (escaped), without the old emoji icon"

patterns-established:
  - "Call NetworkRegistry::forAccount()/load() first and treat NULL as network_unknown, never a default network"
  - "Fixed reason codes in service results; copy chosen by the code at render time (T-21-15)"

requirements-completed: []

coverage:
  - id: D1
    description: "SafeReader reads the Sepolia fixture Safe as owners [0x820eEf12958e2F904f0192f89bE1Ed6EcC2A9aE1], threshold 1, nonce '0', version '1.4.1', sending eth_chainId, eth_getCode, then eth_call getOwners / getThreshold / nonce / VERSION in that order to the lowercase address; fetched from the container as safe_smart_accounts.safe_reader"
    requirement: CHAIN-02
    verification:
      - kind: integration
        ref: "repos/safe_smart_accounts/tests/src/Kernel/SafeReaderTest.php#testReadsSepoliaSafe"
        status: pass
      - kind: integration
        ref: "SafeReaderTest#testChecksummedAddressIsAccepted, #testThresholdEqualToOwnerCountIsAccepted (2 of 2, Base fixtures)"
        status: pass
    human_judgment: false
  - id: D2
    description: "Not-a-Safe boundary: eth_getCode 0x -> no_code with no eth_call; getOwners revert (code 3, HTTP 200) or undecodable (0x, zero owners, not hex, one word, dirty word) -> not_safe; threshold 0, 3 of 2, 2^255, two words, empty -> not_safe; getThreshold revert -> not_safe; bad address -> not_safe with nothing sent"
    requirement: CHAIN-02
    verification:
      - kind: integration
        ref: "SafeReaderTest#testNoCodeIsNotASafe, #testRevertingGetOwnersIsNotASafe, #testUndecodableGetOwnersIsNotASafe (5), #testBadThresholdIsNotASafe (5), #testRevertingGetThresholdIsNotASafe, #testBadAddressIsNotASafe (4)"
        status: pass
    human_judgment: false
  - id: D3
    description: "RPC failures propagate typed: ConnectException on both URLs -> RpcTransportException naming the last host; a non-revert remote error -> RpcRemoteException; a wrong-chain URL -> RpcChainMismatchException; VERSION revert -> version ''"
    requirement: CHAIN-02
    verification:
      - kind: integration
        ref: "SafeReaderTest#testConnectFailureOnEveryUrlPropagatesTransport, #testRemoteErrorOtherThanRevertPropagates, #testChainMismatchPropagates, #testVersionRevertGivesEmptyVersion; readNonce: #testReadNonce, #testReadNonceWithoutCodeIsNotASafe"
        status: pass
      - kind: other
        ref: "bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests/src/Kernel/SafeReaderTest.php -> OK (26 tests, 321 assertions)"
        status: pass
    human_judgment: false
  - id: D4
    description: "Checker on mocked SafeReaderInterface + NetworkRegistry: known network + SafeState -> exactly accessible/owners/threshold (no balance, no error key); NULL network -> network_unknown with no read; NotASafe (both) -> not_safe; chain mismatch -> chain_mismatch; transport / remote -> read_failed; the sentinel host in exception text never reaches the result; verifySafeAddress loads by id with the same shape; one fixed message per reason"
    requirement: CHAIN-02
    verification:
      - kind: unit
        ref: "bash scripts/run-phpunit.sh repos/group_treasury/tests/src/Unit/TreasuryAccessibilityCheckerTest.php -> OK (15 tests, 27 assertions)"
        status: pass
    human_judgment: false
  - id: D5
    description: "Group fund tab: no Balance line; owners and 'Needs k of n organizers to approve a payment.' from the chain; failure copy chosen by reason. On the shared dev site group 5's treasury (legacy network value 'sepolia', not a registry id) renders the network_unknown copy and no balance; the same real Safe read on ethereum_sepolia returns its on-chain owner and threshold 1"
    requirement: CHAIN-02
    verification:
      - kind: other
        ref: "! grep -nE \"\\['balance'\\]|\\?\\? '0'\" GroupTreasuryController.php TreasuryAccessibilityChecker.php -> no lines"
        status: pass
      - kind: other
        ref: "ddev drush php:eval (read only): checkAccessibility(group 5 treasury) -> {accessible:false, reason:network_unknown}; verifySafeAddress(0x3E85…F142, ethereum_sepolia) -> {accessible:true, owners:[0x9F082e184259D2F7089DF5CED36679BB88bfe123], threshold:1}; treasuryTab rendered as group member uid 13 -> network_unknown copy, no 'Balance'"
        status: pass
    human_judgment: false
  - id: D6
    description: "Mock mode gone from runtime code: SafeApiService / SafeBlockchainService and their services deleted after the re-grep; no mock_mode, isMockMode, getMock*, calculateMock, crc32( or bin2hex(random_bytes(20|32)) outside tests/ and libraries/ in either repo or html/modules/custom; the kept endpoints and JS flows stay green"
    requirement: CHAIN-02
    verification:
      - kind: other
        ref: "Task 2 mock grep over repos/safe_smart_accounts repos/group_treasury html/modules/custom -> no lines"
        status: pass
      - kind: other
        ref: "bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests -> OK (260 tests, 1753 assertions) (21-08's 234 + 26 new; includes HappyPathEndpointsTest, RpcLayerIsolationTest, NetworkRegistryTest, RpcFixtureModuleTest)"
        status: pass
      - kind: other
        ref: "bash scripts/run-phpunit.sh repos/group_treasury/tests -> OK (15 tests, 27 assertions)"
        status: pass
      - kind: other
        ref: "npx vitest run tests/web3 -> safe-deploy-flows.test.ts 6 passed"
        status: pass
    human_judgment: false

duration: 17min
completed: 2026-11-06
---

# Phase 21 Plan 06: Real Safe reads replace the mock API on the group fund tab Summary

**`SafeReader` (service `safe_smart_accounts.safe_reader`) reads a Safe's owners, threshold, nonce and version through `EthRpcClient`: `eth_getCode`, then four `eth_call`s. Anything that isn't a Safe is `NotASafeException`, and RPC failures stay typed. `TreasuryAccessibilityChecker` now runs on it, so the group fund tab shows the chain's owners and "Needs k of n organizers to approve a payment." with no balance line, or one fixed message per failure reason. After that switch, the mock `SafeApiService` and `SafeBlockchainService`, their dead callers and both mock toggles were deleted (D-13, in order).**

## Performance

- **Started:** 2026-11-06T09:15:31Z
- **Completed:** 2026-11-06T09:31:16Z (about 16 min, plus the summary)
- **Tasks:** 2 (Task 1 tracer with TDD, RED then GREEN in each repo; Task 2 auto)
- **Files:** safe_smart_accounts 12 changed (5 created, 2 deleted, 5 modified); group_treasury 5 changed (1 created, 4 modified); fresh3 6 tdd-red files plus this summary

## Accomplishments

- **D-13a:** `SafeReaderInterface` / `SafeReader` / `NotASafeException` / `SafeState`. The validation order is address, getCode, getOwners (at least 1 owner), getThreshold (from 1 to the owner count), nonce, VERSION. It type-hints `EthRpcClientInterface` and passes the `SafeNetworkInterface` straight in. Nothing in `src/Rpc` or `src/Abi` changed.
- **D-13b:** `group_treasury.accessibility_checker` now takes `['@safe_smart_accounts.safe_reader', '@safe_smart_accounts.network_registry']`. The checker returns owners and threshold, or one of the reasons `network_unknown`, `not_safe`, `read_failed` or `chain_mismatch`. It never returns a balance, an `error` key or exception text.
- **Tab:** the Balance item is deleted. Signers come from `$accessibility['owners']` as escaped plain text. The line "Needs @k of @n organizers to approve a payment." uses the chain's values, and the same threshold drives the per-payment signature count and the Execute gate. The failure view shows the plan's four fixed messages.
- **Reconnect form:** uses `accessible` / `reason` with the same fixed messages.
- **D-13c:** the caller grep was re-run (below), then both mock services, their service definitions, SafeTransactionService's two dead methods and their two helpers, both "Enable Mock Mode" toggles (URL validation is now unconditional) and both `mock_mode` schema keys were deleted. So was the comment naming the deleted service in SafeAccountManageForm.

## Task Commits

repos/safe_smart_accounts (branch 21-real-reads):

1. **Task 1 RED:** `d9df714` test: real Safe reads and checker (D-13a/b, 21-06)
2. **Task 1 GREEN:** `b601e9d` feat: group fund tab reads owners and threshold on-chain (D-13a/b, CHAIN-02, 21-06)
3. **Task 2:** `759f2ed` refactor: delete server-side mock services and toggles (D-01, D-13c, 21-06)

repos/group_treasury (branch 21-real-reads):

1. **Task 1 RED:** `955c12c` test: real Safe reads and checker (D-13a/b, 21-06)
2. **Task 1 GREEN:** `46e6174` feat: group fund tab reads owners and threshold on-chain (D-13a/b, CHAIN-02, 21-06)

fresh3 (main): the docs commit for this SUMMARY and the six tdd-red files.

Order: ssa RED, ssa GREEN, then gt RED, gt GREEN. The group_treasury Unit test autoloads the safe_smart_accounts classes through the `html/modules/contrib` symlink. Running its RED after the reader existed means it failed only because of the checker.

## TDD Gate Compliance

- **Task 1 RED, safe_smart_accounts** (`d9df714`): exit 2, `Tests: 26, Assertions: 156, Errors: 26.` Every test errored in setUp with `ServiceNotFoundException: ... "safe_smart_accounts.safe_reader"`, and the reader service is the feature (`tdd-red/21-06-task1-reader-red-console.txt`). Classifier: `RED_EVIDENCE_OK` (`target_test_failed`, 0 pass, 26 fail).
- **Task 1 GREEN, safe_smart_accounts** (`b601e9d`): `OK (26 tests, 321 assertions)`.
- **Task 1 RED, group_treasury** (`955c12c`): exit 2, `Tests: 15, Assertions: 0, Errors: 15`. Every test hit a TypeError because `TreasuryAccessibilityChecker::__construct()` still required `SafeApiService` (`tdd-red/21-06-task1-checker-red-console.txt`). Classifier: `RED_EVIDENCE_OK`.
- **Task 1 GREEN, group_treasury** (`46e6174`): `OK (15 tests, 27 assertions)`.
- **Tracer gate:** after GREEN, both `<verify>` runs passed, the balance grep printed nothing, and `ddev drush cr` then `/user/login` gave 200. No file changed between those runs and the commits, so it expanded to Task 2.
- **Task 2** is `type="auto"` without `tdd="true"`. It only deletes code, so there was no new behaviour to RED. The full suites and the mock grep are its safety net. The orchestrator's "RED then GREEN per task" was applied to Task 1, the only TDD task.
- **REFACTOR:** none needed.

## Task 2 pre-deletion caller grep (re-run 2026-11-06, before any deletion)

Command: `grep -rnE "safe_smart_accounts\.api_service|safe_smart_accounts\.blockchain_service|SafeApiService|SafeBlockchainService" repos/safe_smart_accounts repos/group_treasury repos/siwe_login html/modules/custom --include='*.php' --include='*.yml' --include='*.module' --include='*.install' --include='*.js' --include='*.twig' --include='*.inc' | grep -v "/libraries/"`

```
repos/safe_smart_accounts/safe_smart_accounts.services.yml:2:  safe_smart_accounts.api_service:
repos/safe_smart_accounts/safe_smart_accounts.services.yml:3:    class: Drupal\safe_smart_accounts\Service\SafeApiService
repos/safe_smart_accounts/safe_smart_accounts.services.yml:6:  safe_smart_accounts.blockchain_service:
repos/safe_smart_accounts/safe_smart_accounts.services.yml:7:    class: Drupal\safe_smart_accounts\Service\SafeBlockchainService
repos/safe_smart_accounts/safe_smart_accounts.services.yml:12:    arguments: ['@entity_type.manager', '@safe_smart_accounts.api_service', '@safe_smart_accounts.blockchain_service', '@logger.factory']
repos/safe_smart_accounts/tests/src/Unit/Rpc/RpcLayerIsolationTest.php:105:      'service' => ["<?php\nuse Drupal\\safe_smart_accounts\\Service\\SafeApiService;\n", TRUE],
repos/safe_smart_accounts/src/Form/SafeAccountManageForm.php:785:      // 1. Call SafeBlockchainService to deploy the Safe
repos/safe_smart_accounts/src/Service/SafeTransactionService.php:33:   * @var \Drupal\safe_smart_accounts\Service\SafeApiService
repos/safe_smart_accounts/src/Service/SafeTransactionService.php:35:  protected SafeApiService $safeApiService;
repos/safe_smart_accounts/src/Service/SafeTransactionService.php:40:   * @var \Drupal\safe_smart_accounts\Service\SafeBlockchainService
repos/safe_smart_accounts/src/Service/SafeTransactionService.php:42:  protected SafeBlockchainService $safeBlockchainService;
repos/safe_smart_accounts/src/Service/SafeTransactionService.php:56:   * @param \Drupal\safe_smart_accounts\Service\SafeApiService $safe_api_service
repos/safe_smart_accounts/src/Service/SafeTransactionService.php:58:   * @param \Drupal\safe_smart_accounts\Service\SafeBlockchainService $safe_blockchain_service
repos/safe_smart_accounts/src/Service/SafeTransactionService.php:65:    SafeApiService $safe_api_service,
repos/safe_smart_accounts/src/Service/SafeTransactionService.php:66:    SafeBlockchainService $safe_blockchain_service,
repos/safe_smart_accounts/src/Service/SafeBlockchainService.php:19:class SafeBlockchainService {
repos/safe_smart_accounts/src/Service/SafeBlockchainService.php:36:   * Constructs a SafeBlockchainService object.
repos/safe_smart_accounts/src/Service/SafeApiService.php:20:class SafeApiService {
repos/safe_smart_accounts/src/Service/SafeApiService.php:49:   * Constructs a SafeApiService object.
```

This matches the caller table's safe_smart_accounts rows: services.yml (both definitions and the transaction_service argument), SafeTransactionService (properties and constructor), and the SafeAccountManageForm comment. The class files themselves also show up, and so does one row the planning grep predates: `RpcLayerIsolationTest.php:105`. That row is a PHP string literal in 21-38's guard probe data (a planted `use` line the guard must flag). It is not a caller, loads nothing, and stays green with the class deleted. There are no group_treasury rows (Task 1 removed them), no siwe_login rows and no html/modules/custom rows. A second grep for the property names (`safeApiService|safeBlockchainService|(api|blockchain)_service`) found only the SafeTransactionService lines, including `:243 submitTransaction` and `:355 getTransactionStatus` inside the two dead methods. `SafeTransactionService::executeTransaction()` and `updateTransactionStatuses()` have no caller: the only `executeTransaction(` hits are `SafeTransactionController::executeTransaction` (the kept endpoint) and HappyPathEndpointsTest's calls to that controller.

## Verification

- `bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests/src/Kernel/SafeReaderTest.php` -> `OK (26 tests, 321 assertions)` (at least 7 required)
- `bash scripts/run-phpunit.sh repos/group_treasury/tests/src/Unit/TreasuryAccessibilityCheckerTest.php` -> `OK (15 tests, 27 assertions)` (at least 5 required)
- `bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests` -> `OK (260 tests, 1753 assertions)`, 02:35, on the final tree (759f2ed)
- `bash scripts/run-phpunit.sh repos/group_treasury/tests` -> `OK (15 tests, 27 assertions)`, on the final tree (46e6174)
- `npx vitest run tests/web3` -> `Test Files 1 passed (1)`, `Tests 6 passed (6)`
- `bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests/src/Kernel/HappyPathEndpointsTest.php` -> `OK (17 tests, 356 assertions)`, on the final tree (759f2ed); the D-01 regression pins are unchanged
- SafeSettingsForm: the URL checks that are now unconditional read existing elements (`network.sepolia.rpc_url` :69, `network.sepolia.safe_service_url` :77, under `#tree`), and their defaults are valid URLs, so the form still saves as shipped
- Balance grep and the Task 2 mock grep: no lines. `grep -c "@safe_smart_accounts.safe_reader" group_treasury.services.yml` = 1; `grep -c getSafeInfo TreasuryAccessibilityChecker.php` = 0 (it was 2); both deleted files are gone.
- `ddev drush cr` then `curl https://fresh3.ddev.site/user/login` gave 200, after each task and at the end. An anonymous `/group/5/treasury` gives 302 (login).
- Container check (`ddev drush php:eval`, read only): `api_service` and `blockchain_service` are gone, `transaction_service` builds with two arguments, and SafeSettingsForm builds without the toggles. Active `safe_smart_accounts.settings` has no `mock_mode` key, so no stale config was left behind.
- Every PHPUnit call ran after the 21-VALIDATION slot check and only one ran at a time, so at most one of mine was live.

## What /group/5/treasury shows now

Checked while logged in: the controller was rendered with `drush php:eval` as group 5 member uid 13 through `account_switcher`, an in-memory switch with no writes. The tab shows "Unable to access treasury Safe account" with "This group fund's network isn't set up on this site. An administrator can add it.", then the network value `sepolia`, the address `0x3E852dEF104033D32EB20f45e0A82B76a37BF142` and the Reconnect / Create New buttons. There is no balance line, so the fake "Balance: 0 ETH" is gone. This is the expected network_unknown path. The treasury row (safe_account 4) still has the legacy network value `sepolia`, which isn't a registry id, so `forAccount()` returns NULL and nothing is guessed. The row was not rewritten; that waits for 21-11. To prove the reader works against the real Safe, `verifySafeAddress('0x3E85…F142', 'ethereum_sepolia')` read the live chain (read-only eth_calls) and returned `{"accessible":true,"owners":["0x9F082e184259D2F7089DF5CED36679BB88bfe123"],"threshold":1}`.

## Decisions Made

See `key-decisions` in the frontmatter.

## Deviations from Plan

1. **[Rule 2 - correctness] Cache metadata on the tab.** The inaccessible view had no `#cache`, so a transient `read_failed` could be cached as the tab. It now has `max-age 0` plus the group and safe_account tags. The readable view's chain data now has `max-age 60` instead of no expiry. Interim: 21-12 owns caching (snapshot TTL, lazy builder). Files: GroupTreasuryController.php. Commit `46e6174`.
2. **[Rule 1 - consistency] The whole treasury view uses the chain threshold.** The plan names the signers block, but `$threshold` also fed the per-payment "Signatures: n of k" line and the Execute gate. All three now use the chain's value, and the SafeConfiguration load for signers and threshold was removed from `buildTreasuryView`. Commit `46e6174`.
3. **[Rule 2 - security] Bad addresses are refused in the reader.** A malformed or wrong-checksum address throws `NotASafeException(not_safe)` before any request is sent, so the checker's contract (no other exception) holds. Pinned by `testBadAddressIsNotASafe`. Commit `b601e9d`.
4. **[Small addition] `TreasuryAccessibilityChecker::reasonMessage()`.** The plan puts the reason copy in the controller, but the reconnect form needs the same copy. It lives in one method used by both, with the plan's four strings verbatim. It's tested by `testReasonMessage`.
5. **[Reconnect form, beyond the key rename]** `verifySafeAddress()` now returns the checker's shape, so the form reads `accessible` as well as `reason`, not just `error` -> `reason`. Its network select still offers `sepolia` / `mainnet`, neither of which is a registry id, so for now it always reports the network_unknown message. That is honest, and 21-17 replaces the form.
6. **[Fixture choice]** There is no `eth_getCode` capture for the Sepolia Safe. The Sepolia read uses `getcode-safe.json` (Base Safe proxy bytecode) for the getCode step; the reader only checks that the code is not "0x".
7. **[Emoji dropped]** The signers list no longer prints the 👤 icon. Addresses are escaped `#plain_text`, ahead of 21-12's U16 rule.
8. **[Caller grep row]** `RpcLayerIsolationTest.php:105` appeared, which the planning-time table predates. It is a test string literal, not a caller (see above), so deletion went ahead.

## Steps skipped under the orchestrator's rule 3

- Every `state.*` verb: `state.advance-plan`, `state.update-progress`, `state.record-metric`, `state.add-decision` (one per key decision) and `state.record-session`. STATE.md was not touched.
- `requirements.mark-complete CHAIN-02` was not run. CHAIN-02 isn't marked complete; it closes across 21-06, 21-12 and later plans.
- `roadmap update-plan-progress 21` was run. ROADMAP.md had no other uncommitted hunk; the only changes are 21-06 checked and the Phase 21 row going to 10/38.

## Issues Encountered

- zsh doesn't word-split a `$F` file list, so the first GREEN `git add $F` failed with a pathspec error. Nothing was staged or committed; it was re-run with the paths listed out.

## Threat surface

No new endpoint, route or permission. The only new outbound traffic is the read-only `eth_getCode` / `eth_call` to the registry's RPC URLs through the existing `EthRpcClient` (host-only logging, T-21-09), which T-21-14 and T-21-15 already cover. T-21-14: the balance item and mock services are deleted, and owners and threshold come from SafeReader. T-21-15: fixed reason codes and fixed copy; `getMessage()` doesn't reach the render array. T-21-16: caller re-grep, full suites, and `drush cr` with HTTP 200.

## Deferred

- The module docs (`CLAUDE.md`, `SERVICE_INTERFACES.md`) still describe the deleted services. Logged in `deferred-items.md` and not edited here (outside the plan's files).

## Next Phase Readiness

- 21-09 (SafeSnapshotService) and 21-12 (BalanceReader, fund card) can build on `safe_smart_accounts.safe_reader` and `SafeState`. 21-37 can use `readNonce()`.
- 21-32 can check for the `safe_smart_accounts.safe_reader` service id.
- 21-11 owns migrating the legacy `sepolia` network value. Until then, group 5's tab shows the network_unknown message.

## Self-Check: PASSED

- FOUND: repos/safe_smart_accounts/src/Service/SafeReaderInterface.php, SafeReader.php, NotASafeException.php, src/Value/SafeState.php, tests/src/Kernel/SafeReaderTest.php
- FOUND: repos/group_treasury/tests/src/Unit/TreasuryAccessibilityCheckerTest.php
- GONE (intended): repos/safe_smart_accounts/src/Service/SafeApiService.php, SafeBlockchainService.php
- FOUND in ssa 21-real-reads: d9df714, b601e9d, 759f2ed; in gt 21-real-reads: 955c12c, 46e6174
- FOUND: the six tdd-red files for 21-06
