---
phase: 21-real-safe-reads-balances
plan: 13
subsystem: safe_smart_accounts
status: complete
tags: [receipts, tm-36, tm-35, tm-39, d-33, safe-version, canonical-deployments, chain-01, chain-02, u30, tdd, phpunit-kernel]

requires:
  - phase: 21-real-safe-reads-balances
    provides: "21-01: SafeKernelTestBase, HappyPathEndpointsTest; 21-04: EthRpcClient, AbiDecoder, Address, fixtures; 21-05/21-07: SafeNetwork registry and the localnodes_web3 entries (1.4.1 factory slot); 21-09: SafeSnapshotService (refresh, chain wins); 21-11: SafeNetwork::validationErrors() 3-argument form and the registry admin form; 21-38: Safe\\Selectors"
provides:
  - "safe_network.safe_version (config_export, schema, SafeNetworkInterface::getSafeVersion()); localnodes_web3 ships '1.4.1' on both entries"
  - "Safe\\CanonicalDeployments: SLOTS, versions(), isSupported(), addresses(version, slot), isCanonical(version, slot, address); rows 1.3.0 (canonical + eip155) and 1.4.1 (canonical), from safe-global/safe-deployments"
  - "SafeNetwork::validationErrors(): 'safe_version' (unknown version; or empty while a Safe singleton/factory slot is set) and 'contracts.<slot>' (singleton, L2 singleton or proxy factory not canonical for the version)"
  - "Service\\ReceiptVerifier (service safe_smart_accounts.receipt_verifier, args @safe_smart_accounts.eth_rpc_client, @logger.channel.safe_smart_accounts): CONFIRMED/PENDING/FAILED/UNVERIFIED; deployment(network, tx_hash, claimed_address); execution(network, tx_hash, safe_address)"
  - "Service\\ReceiptStatusUpdater (service safe_smart_accounts.receipt_status_updater, args @safe_smart_accounts.receipt_verifier, @safe_smart_accounts.network_registry, @safe_smart_accounts.snapshot_service, @logger.factory): applyDeployment, recheckDeployment, applyExecution, recheckExecution"
  - "SafeSnapshotService::refresh(SafeAccountInterface $safe, bool $force = FALSE)"
  - "Safe\\Selectors::PROXY_CREATION_TOPIC, EXECUTION_SUCCESS_TOPIC, EXECUTION_FAILURE_TOPIC"
  - "JSON key receipt_status on update-deployment (200), execute (200) and status responses"
  - "Fixtures: receipt-deploy-141, receipt-deploy-130, receipt-reverted, receipt-exec-success, getcode-sepolia-safe-141, getcode-sepolia-safe-130"
  - "Kernel ReceiptVerifierTest (15 tests); HappyPathEndpointsTest 17 -> 30 tests; NetworkRegistryTest 43 -> 61 tests"
affects: [21-16, 21-18, 21-26, 21-27, 21-30, 21-32, 21-34, 21-35, 21-37]

actuals:
  tokens: 34380      # chars/4 over git diff ae13bde..5dc5d53 in repos/safe_smart_accounts (137520 chars, fixtures included) plus the fresh3 a1cb898 diff (~1.3k chars)
  tasks: 3           # Task 0 (inserted by D-33), Task 1 (tracer), Task 2
  commits: 6         # MEASURED: git -C repos/safe_smart_accounts rev-list --count ae13bde..HEAD = 6; plus fresh3 a1cb898 and the docs commit
plan_head_before: "repos/safe_smart_accounts ae13bde963b8fb89570d1eb17c3dfeeaea09312b"
plan_head_after: "repos/safe_smart_accounts 5dc5d53b80bfa8ebbe9281780d5f013385361bc9"

tech-stack:
  added: []
  patterns:
    - "Verdicts, not booleans: a receipt read gives confirmed / pending / failed / unverified, and only confirmed upgrades a status; an RPC failure never does"
    - "Only the registry's contract counts: a ProxyCreation log is evidence only when its emitter equals the entry's safe_proxy_factory (Address::equals)"
    - "Chain wins after a write the chain confirmed: a confirmed execution forces a snapshot read; decoded call data is never applied"
    - "Receipt-shaped test variants (another emitter, ExecutionFailure) are derived in the test from a real captured receipt, not stored as edited fixtures"

key-files:
  created:
    - repos/safe_smart_accounts/src/Safe/CanonicalDeployments.php
    - repos/safe_smart_accounts/src/Service/ReceiptVerifier.php
    - repos/safe_smart_accounts/src/Service/ReceiptStatusUpdater.php
    - repos/safe_smart_accounts/tests/src/Kernel/ReceiptVerifierTest.php
    - repos/safe_smart_accounts/tests/fixtures/rpc/receipt-deploy-141.json
    - repos/safe_smart_accounts/tests/fixtures/rpc/receipt-deploy-130.json
    - repos/safe_smart_accounts/tests/fixtures/rpc/receipt-reverted.json
    - repos/safe_smart_accounts/tests/fixtures/rpc/receipt-exec-success.json
    - repos/safe_smart_accounts/tests/fixtures/rpc/getcode-sepolia-safe-141.json
    - repos/safe_smart_accounts/tests/fixtures/rpc/getcode-sepolia-safe-130.json
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/tdd-red/21-13-{task0,task1,task2,task2-happypath}-red.{json,xml} + -console.txt
  modified:
    - repos/safe_smart_accounts/src/Entity/SafeNetwork.php
    - repos/safe_smart_accounts/src/Entity/SafeNetworkInterface.php
    - repos/safe_smart_accounts/src/Form/SafeNetworkForm.php
    - repos/safe_smart_accounts/config/schema/safe_smart_accounts.schema.yml
    - repos/safe_smart_accounts/src/Safe/Selectors.php
    - repos/safe_smart_accounts/src/Service/SafeSnapshotService.php
    - repos/safe_smart_accounts/src/Controller/SafeDeploymentController.php
    - repos/safe_smart_accounts/src/Controller/SafeTransactionController.php
    - repos/safe_smart_accounts/safe_smart_accounts.services.yml
    - repos/safe_smart_accounts/tests/fixtures/rpc/README.md
    - repos/safe_smart_accounts/tests/src/Kernel/HappyPathEndpointsTest.php
    - repos/safe_smart_accounts/tests/src/Kernel/NetworkRegistryTest.php
    - repos/safe_smart_accounts/tests/src/Unit/Abi/AbiDecoderTest.php
    - html/modules/custom/localnodes_platform/modules/localnodes_web3/config/install/safe_smart_accounts.network.ethereum_sepolia.yml
    - html/modules/custom/localnodes_platform/modules/localnodes_web3/config/install/safe_smart_accounts.network.base_sepolia.yml
    - html/modules/custom/localnodes_platform/modules/localnodes_web3/tests/src/Kernel/DefaultNetworksTest.php

key-decisions:
  - "CanonicalDeployments has a 1.3.0 row: safe-deployments lists two 1.3.0 deployment types on both Sepolias, canonical and eip155, so the row accepts either per slot. Run 1b's kept deploy used the eip155 set (factory 0xC228...10BC, GnosisSafeL2 0xfb1b...91EA). zksync addresses are left out (no zkSync entry)"
  - "safe_version may be '' only while the singleton, L2 singleton and proxy factory slots are all empty (an entry used to read existing Safes, which any version can be). With any of them set, an empty version is refused. This keeps group_treasury's and other suites' slot-less test entries valid"
  - "Only safe_singleton, safe_l2_singleton and safe_proxy_factory are checked against the table (Task 0's list); fallback_handler is in the table for 21-16 but not enforced, since a Safe may legitimately use another fallback handler"
  - "A non-canonical slot is keyed contracts.<slot> (so the form shows it on that field), an unknown version safe_version; preSave's message names the slot and the version"
  - "An entry with no safe_proxy_factory gives unverified without any RPC call (the TM-36 warning names the network); a network not in the registry also gives unverified"
  - "Status 0x1 with neither ExecutionSuccess nor ExecutionFailure from the Safe (the hash is some other transaction) is unverified, not failed, so a wrong hash can't mark a payment failed; both events at once is unverified too"
  - "A receipt whose transactionHash differs from the one asked for, or that lacks a string status or a logs list, is unverified"
  - "Receipt status 0x1 and a matching ProxyCreation but eth_getCode '0x' (a lagging node) is unverified, not failed"
  - "FAILED deployments keep the hash, set status error and clear safe_address when it holds the claimed address; PENDING/UNVERIFIED keep hash and claimed address with status deploying"
  - "The update-deployment and execute bodies keep their keys; success is FALSE only for a failed verdict, and message names the verdict. HTTP stays 200 for every verdict, so the kept JS reads the body as before"
  - "receipt_status on the status response is NULL when nothing was checked (only a pending payment with a stored hash is re-checked)"
  - "ReceiptVerifier logs through @logger.channel.safe_smart_accounts (a second argument the plan didn't list), at the point that knows why a claim stays unverified"
  - "Forced refresh: SafeSnapshotService::refresh($safe, force: TRUE) skips only the 15 s minimum-interval gate; it is called only from ReceiptStatusUpdater::applyExecution on CONFIRMED. A member's refresh click keeps the gate (T-21-23)"

patterns-established:
  - "A kept endpoint's verified result is reported as receipt_status beside its unchanged keys"

requirements-completed: []

coverage:
  - id: D1
    description: "safe_version on the registry; the 1.4.1 shipped shape and a full canonical 1.4.1 set save; a 1.3.0 entry takes canonical or eip155 1.3.0 contracts; six non-canonical contracts on a 1.4.1 entry, four unknown versions and a contract without a version are refused with field-keyed messages; empty slots save with or without a version; the form shows the Safe version select and refuses a 1.3.0 factory on contracts][safe_proxy_factory"
    requirement: CHAIN-02
    verification:
      - kind: integration
        ref: "bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests/src/Kernel/NetworkRegistryTest.php -> OK (61 tests, 573 assertions)"
        status: pass
      - kind: integration
        ref: "bash scripts/run-phpunit.sh html/modules/custom/localnodes_platform/modules/localnodes_web3/tests -> OK (15 tests, 163 assertions) (DefaultNetworksTest#testEntriesNameSafeVersion141)"
        status: pass
    human_judgment: false
  - id: D2
    description: "update-deployment: confirmed on the 1.4.1 receipt through the EntryPoint and on the 1.3.0 data layout; failed for another proxy, for a ProxyCreation from another emitter (TM-36, Run 1b's receipt on a 1.4.1 entry) and for status 0x0, with the claimed address not stored; pending on null; unverified on RPC failure and on an entry with no factory (warning names the network, no RPC); 400 cases read nothing; keys = 21-01 + receipt_status; fixed 500 body"
    requirement: CHAIN-01
    verification:
      - kind: integration
        ref: "bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests/src/Kernel/HappyPathEndpointsTest.php -> OK (30 tests, 650 assertions)"
        status: pass
      - kind: other
        ref: "mutation: dropping the emitter comparison in ReceiptVerifier::isEvent makes testUpdateDeploymentRefusesOtherEmitter fail; restored"
        status: pass
    human_judgment: false
  - id: D3
    description: "execute: executed only on ExecutionSuccess from the Safe; ExecutionFailure and 0x0 failed; null pending with the hash; status re-checks a pending hash; exact wei value via BigInteger::of; fixed sign/execute 500 bodies; topic constants equal kornrunner keccak256"
    requirement: CHAIN-01
    verification:
      - kind: integration
        ref: "bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests/src/Kernel/ReceiptVerifierTest.php -> OK (15 tests, 293 assertions)"
        status: pass
      - kind: other
        ref: "! grep -nE \"sprintf\\('%\\.0f'|\\(float\\)\" SafeTransactionController.php -> no lines; grep -c recheckExecution SafeTransactionController.php = 1"
        status: pass
    human_judgment: false
  - id: D4
    description: "TM-35: a confirmed addOwnerWithThreshold execution leaves Drupal's signers equal to the chain's (old owner only) when the chain hasn't changed, and follows the chain (new owner, threshold 2) when it has; a confirmed execution 5 s after a read forces the re-read, while a plain refresh at 5 s sends nothing"
    requirement: CHAIN-01
    verification:
      - kind: integration
        ref: "ReceiptVerifierTest#testConfirmedOwnerChangeFollowsChainNotCallData, #testConfirmedOwnerChangeAppliesChainState, #testConfirmedExecutionForcesChainReadInsideRefreshInterval"
        status: pass
      - kind: other
        ref: "mutation: refresh($safe) without TRUE in applyExecution makes testConfirmedExecutionForcesChainReadInsideRefreshInterval fail; restored"
        status: pass
      - kind: integration
        ref: "bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests/src/Kernel/SafeSnapshotServiceTest.php -> OK (31 tests, 733 assertions) (21-09 unchanged)"
        status: pass
    human_judgment: false

duration: 45min
completed: 2026-11-06
---

# Phase 21 Plan 13: Receipt-verified deploys and executions, and safe_version on the registry Summary

**The server no longer takes the browser's word. update-deployment marks a Safe active only when the receipt shows status 0x1, a ProxyCreation of the claimed address emitted by the registry entry's own Safe factory, and code at that address (TM-36). execute marks a payment executed only on an ExecutionSuccess log from the Safe, and the owner and threshold changes it may carry reach Drupal only through a forced chain read, never from decoded call data (TM-35). Each registry entry now names its Safe version, and its singleton and factory slots must be the official safe-deployments addresses for that version (D-33).**

## Performance

- **Started:** 2026-11-06, about 11:55 UTC (base ae13bde; the ledger was written at 12:10)
- **Duration:** about 45 min, plus the full-suite run
- **Tasks:** 3 (Task 0 auto, inserted by D-33; Task 1 tracer; Task 2 auto). All TDD: a RED commit, then a GREEN commit, per task
- **Files:** safe_smart_accounts 23 (10 created, 13 modified); fresh3 3, plus this summary and 12 tdd-red files

## Accomplishments

- **Task 0, safe_version (D-33).** `safe_network` has a `safe_version` field. `Safe\CanonicalDeployments` holds the official addresses per version, each with its source file in safe-global/safe-deployments (branch main at ca9cb0d2, checked 2026-11-06):
  - 1.4.1 (canonical): Safe `0x41675C09…7461a`, SafeL2 `0x29fcB43b…0C762`, SafeProxyFactory `0x4e1DCf7A…0ec67`, CompatibilityFallbackHandler `0xfd0732Dc…9Ec99`;
  - 1.3.0: the canonical and eip155 sets, since both are deployed on both Sepolias.
  - `validationErrors()` refuses an unknown version and a non-canonical singleton, L2 singleton or factory, keyed by field. Empty slots stay allowed. The admin form has a "Safe version" select. localnodes_web3 ships `safe_version: '1.4.1'` on both entries.
- **Task 1, deploys (CHAIN-01, TM-36).**
  - `ReceiptVerifier::deployment()` checks the status, then a ProxyCreation log whose emitter is the entry's `safe_proxy_factory` and whose proxy is the claimed address (topics[1] on 1.4.1, data word 0 on 1.3.0), then `eth_getCode`. The receipt's `to` isn't checked, so a 4337 bundler deploy (to = EntryPoint) is accepted the same way.
  - `ReceiptStatusUpdater::applyDeployment()` turns the verdict into a state: confirmed → active; pending or unverified → deploying with the hash and the claimed address kept; failed → error, with the claimed address not stored.
  - `updateDeployment` keeps its access → rate limit → JSON → format → already-associated order and then calls it. The response adds `receipt_status`, and the 500 body is the fixed "Something went wrong on our side."
- **Task 2, executions (CHAIN-01, TM-35, U30, TM-39).**
  - `ReceiptVerifier::execution()` gives confirmed only for ExecutionSuccess from the Safe, and failed for ExecutionFailure or 0x0. `executeTransaction` keeps every 21-01 check, then calls `applyExecution()`. It no longer calls `applyConfigurationChange()`.
  - On a confirmed execution, `SafeSnapshotService::refresh($safe, TRUE)` re-reads owners and threshold even inside the 15 s minimum interval (see "Forced refresh" below).
  - `getTransactionStatus` re-checks a pending payment that has a stored hash, once per call.
  - `getTransactionData`'s value is `(string) BigInteger::of()` of the stored decimal.
  - The sign and execute 500 bodies are fixed strings; the exception text goes to the log only.

## Forced refresh (carried by the orchestrator from 21-09)

- **Design:** `SafeSnapshotService::refresh(SafeAccountInterface $safe, bool $force = FALSE)`. `$force` skips only the minimum-interval check; the read, the store, chain wins and the cache-tag invalidation are unchanged. The only caller with `TRUE` is `ReceiptStatusUpdater::applyExecution()` on a CONFIRMED verdict. A member's refresh click (21-25) still gets the 15 s gate (T-21-23).
- **Test:** `ReceiptVerifierTest::testConfirmedExecutionForcesChainReadInsideRefreshInterval`:
  - at T, `current()` reads owners [A], threshold 1;
  - at T+5 s, a plain `refresh()` sends no request and returns `readAt` T;
  - then `applyExecution()` on Run 1b's ExecutionSuccess receipt sends the receipt read plus the full Safe read (eth_getCode, 4 × eth_call, eth_getBalance);
  - afterwards the snapshot's `readAt` is T+5, the configuration is [A, B] and the threshold 2.
  - Mutation: with `refresh($safe)` (no TRUE), the test fails.
  - 21-09's SafeSnapshotServiceTest is unchanged and green (31 tests).

## Task Commits

repos/safe_smart_accounts (branch 21-real-reads), not pushed:
1. **Task 0 RED:** `bb799d8` test: safe_version and canonical deployment check on the registry (D-33, 21-13)
2. **Task 0 GREEN:** `305329b` feat: safe_version and canonical deployment check on the registry (D-33, 21-13)
3. **Task 1 RED:** `64e3ec1` test: deployment receipt verification (21-13)
4. **Task 1 GREEN:** `9fcd0aa` feat: verify deploy receipts before marking a Safe active (CHAIN-01, TM-36, 21-13)
5. **Task 2 RED:** `fdd0a05` test: execution receipts, chain re-read, exact values, fixed error bodies (21-13)
6. **Task 2 GREEN:** `5dc5d53` feat: verify execution receipts; owner changes from the chain; exact values; fixed error bodies (CHAIN-01, U30, TM-35, TM-39, 21-13)

fresh3 (main):
- `a1cb898` feat(21-13): ship safe_version 1.4.1 on both default networks (D-33). This holds the two localnodes_web3 YAMLs and the DefaultNetworksTest check, committed after the module GREEN.
- The docs commit for this SUMMARY, the tdd-red files and the ROADMAP hunk.

## TDD Gate Compliance

Each RED was recorded from the real run with `--log-junit` and checked with `gsd-tools check tdd-red-evidence`. All four records gave `RED_EVIDENCE_OK` (`target_test_failed`): `tdd-red/21-13-task0-red.json`, `-task1-red.json`, `-task2-red.json` and `-task2-happypath-red.json`.

| Task | RED result | Why it failed | GREEN |
|------|-----------|---------------|-------|
| 0 (`bb799d8`) | `Tests: 61, Assertions: 530, Errors: 6, Failures: 13` | `getSafeVersion()` undefined; CanonicalDeployments missing; non-canonical contracts and unknown versions saved; safe_version not exported. The 42 earlier tests passed | `OK (61 tests, 573 assertions)` |
| 1 (`64e3ec1`) | `Tests: 26, Assertions: 486, Errors: 6, Failures: 4` | updateDeployment marked active with no receipt read, had no receipt_status, left the queued fixtures unused; ReceiptStatusUpdater missing; the 500 body carried the exception text. The 16 earlier tests passed | `OK (26 tests, 548 assertions)` |
| 2 (`fdd0a05`) | ReceiptVerifierTest `Tests: 15, Assertions: 238, Errors: 11, Failures: 1`; HappyPath `Tests: 30, Assertions: 609, Errors: 1, Failures: 5` | No execution topics, no `execution()`/`applyExecution()`/`recheckExecution()`; execute applied decoded call data and had no receipt_status; status didn't re-check; the value went through a float; fixed 500 bodies missing. The 3 ReceiptVerifierTest cases that passed pin Task 1 behaviour (emitter rule, recheckDeployment, unknown network) | `OK (15 tests, 293 assertions)`; `OK (30 tests, 650 assertions)` |

- **Tracer gate (Task 1):** no `gate` attribute; auto mode off; human_verify_mode end-of-phase; the verify is automated only. It was re-run on the committed tree after `9fcd0aa` (`OK (26 tests, 548 assertions)`), then the plan went on to Task 2. `ddev drush cr` followed.
- **REFACTOR:** no separate commit was needed.
- **The GREEN commits also carry small test-only edits:**
  - phpcs line splits and docblocks in both test files;
  - one assertion in `testConfirmedOwnerChangeFollowsChainNotCallData`, which wrongly expected EIP-55 casing. 21-09's chain wins leaves a list that is equal ignoring case as stored, so the assertion now compares lowercase.

## Verification

| Check | Result |
|-------|--------|
| `bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests/src/Kernel/NetworkRegistryTest.php` | OK (61 tests, 573 assertions) |
| `bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests/src/Kernel/HappyPathEndpointsTest.php` | OK (30 tests, 650 assertions) |
| `bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests/src/Kernel/ReceiptVerifierTest.php` | OK (15 tests, 293 assertions); at least 9 required |
| `bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests/src/Kernel/SafeSnapshotServiceTest.php` | OK (31 tests, 733 assertions) (21-09 green) |
| `bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests/src/Kernel/SafeNetworkFormTest.php` | OK (16 tests, 322 assertions) |
| `bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests/src/Unit/Abi/AbiDecoderTest.php` | OK (45 tests, 114 assertions) |
| `PHPUNIT_IGNORE_CONTRIB_DEPRECATIONS=1 bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests` (full module suite, final tree 5dc5d53) | OK (399 tests, 4224 assertions), exit 0, 06:24: 21-11's 353 + 18 NetworkRegistryTest + 13 HappyPathEndpointsTest + 15 ReceiptVerifierTest |
| `PHPUNIT_IGNORE_CONTRIB_DEPRECATIONS=1 bash scripts/run-phpunit.sh html/modules/custom/localnodes_platform/modules/localnodes_web3/tests` | OK (15 tests, 163 assertions) |
| `npx vitest run tests/web3` (D-01 kept flows; no JS changed) | 1 file, 6 tests passed |
| `bash scripts/ci/check-web3-gates.sh` | clean (html/modules/custom) |
| `grep -c "applyDeployment" src/Controller/SafeDeploymentController.php` | 1 |
| `grep -nE "'error' => [^,]*getMessage" src/Controller/SafeDeploymentController.php` | no lines |
| `! grep -nE "sprintf\('%\.0f'\|\(float\)" src/Controller/SafeTransactionController.php` | no lines |
| `grep -c "recheckExecution" src/Controller/SafeTransactionController.php` | 1 |
| phpcs (Drupal, DrupalPractice) on every file touched | Clean on new code. The remaining hits are older: three long arrays in HappyPathEndpointsTest (21-01), two closing-parenthesis hits in AbiDecoderTest's provider (21-38), and in SafeTransactionController an unused `use`, an 81-character comment and no newline at the end of the file |

Every PHPUnit call ran after the 21-VALIDATION slot check, one path per call. repos/group_treasury was not touched, so its suite was not run (a grep found no group_treasury code that subclasses or constructs anything changed here).

## Dev site (fresh3.ddev.site), read-only

- `ddev drush cr` after Task 1 and after Task 2; `/user/login` → 200 both times.
- No module enabled or uninstalled, no config imported or set, no entity saved, no entity-definition update. The safe_network entries were **not** given safe_version (the orchestrator does that data fix through the entity API).
- Read-only verdicts. The verifier was built in a `drush php:script` with a NullLogger, so not even a watchdog row was written. It ran against the live `ethereum_sepolia` entry:
  - safe_version: `''` today;
  - safe_proxy_factory: `0x4e1DCf7AD4e460CfD30791CCC4F9c8a4f820ec67` (canonical 1.4.1).
  - The verifier reads only the factory slot, not safe_version, so these verdicts are the same after the data fix sets 1.4.1.

| Run 1b transaction | Verdict | Why |
|--------------------|---------|-----|
| deploy `0x09533b22…e676` (Safe `0x3E852dEF…F142`) | **failed** | Its ProxyCreation was emitted by the 1.3.0 eip155 factory `0xC228…10BC`, not the entry's 1.4.1 factory (D-33 interim: expected until 21-16/21-18) |
| execute `0x7f8cd284…b04c` | **confirmed** | status 1 and ExecutionSuccess from the Safe; executions are version-agnostic |

## Decisions Made

See `key-decisions` in the frontmatter.

## Deviations from Plan

1. **[Rule 3 - Blocking] AbiDecoderTest extended (file outside the plan's list).**
   - `testSelectorsMatchKeccak` pins Safe\Selectors to exactly its four 4-byte selectors. Adding the three topic constants there, as the plan says, would break it.
   - The test now lists the topics too, and checks a `*_TOPIC` constant against the whole keccak256. The guard that every constant is covered still holds.
   - Commits `9fcd0aa`, `5dc5d53`.
2. **[Orchestrator-carried] SafeSnapshotService.php changed (not in the plan's list):** the forced refresh, `refresh($safe, bool $force = FALSE)`. Commit `5dc5d53`.
3. **[Small addition] DefaultNetworksTest gains `testEntriesNameSafeVersion141` (fresh3, outside the list).**
   - It is the "shipped entries validate" test: safe_version is 1.4.1 and validationErrors() is empty for each entry.
   - The module test can't read fresh3's YAMLs, because safe_smart_accounts has no LocalNodes coupling (D-04).
   - NetworkRegistryTest checks the same shape (1.4.1 plus the 4e1D factory) inside the module.
   - Commit `a1cb898`.
4. **[Plan vs code] Empty safe_version is allowed only while the Safe singleton, L2 singleton and factory slots are empty.**
   - The plan says the field "refuses an unknown safe_version". An empty version with a Safe contract set is refused. An empty version on an entry with no Safe contracts is allowed, as a read-only entry.
   - Otherwise every slot-less test entry, group_treasury's included, would need a version, and group_treasury is not this plan's to edit.
   - Every entry that ships has a version.
5. **[Plan vs code] ReceiptVerifier takes a logger (`@logger.channel.safe_smart_accounts`) besides the RPC client**, so it can log the TM-36 "no factory set" warning (naming the network) and failed reads at the point that knows the reason.
6. **[Scope] Two more fixtures than the plan's four.** `getcode-sepolia-safe-141` and `getcode-sepolia-safe-130` are real `eth_getCode` answers for the two deployed proxies, so the confirmed cases use their own Safe's code rather than the Base Safe's.
7. **[Plan wording] Receipt-shaped variants are derived, not stored.** The "other emitter" variant (only in ReceiptVerifierTest; the HappyPath case uses Run 1b's real 1.3.0 receipt against a 1.4.1 entry) and the ExecutionFailure variant are built in the test from a real receipt. No edited receipt sits in tests/fixtures/rpc, and the README says so.
8. **[Small addition] More verdict rules than the plan names:**
   - a receipt for another hash is unverified;
   - a malformed receipt is unverified;
   - ExecutionSuccess from another contract is unverified;
   - getCode '0x' after a matching ProxyCreation is unverified.
   - Each is pinned in ReceiptVerifierTest.

No must_have was weakened.

## Steps skipped under the orchestrator's rule 3

- Every `state.*` verb: `state.advance-plan`, `state.update-progress`, `state.record-metric`, `state.add-decision` (one per key decision) and `state.record-session`. STATE.md was not touched.
- `requirements.mark-complete CHAIN-01 CHAIN-02` was not run.
- `roadmap update-plan-progress 21` **was** run, because ROADMAP.md had no other uncommitted hunk. It checked 21-13 and moved the Phase 21 row from `15/46` to `16/46` (46 PLAN files and, with this one, 16 SUMMARYs are in git). Only that hunk is committed.

## Notes for later plans

- **21-16 / 21-18 (deploy JS, D-33):**
  - Pass protocol-kit `safeVersion: network.getSafeVersion()` and `contractNetworks` from the entry.
  - The shipped entries fill only `safe_proxy_factory`; DefaultNetworksTest pins the other slots empty. So the singleton and fallback handler for the JS should come from `CanonicalDeployments::addresses($version, $slot)[0]`, or the entries should gain those slots (a DefaultNetworksTest change).
  - Until then, a kept deploy on the dev site verifies as failed (shown above), as D-33 expects.
- **Nothing calls `recheckDeployment()` yet.** A Safe left `deploying` (null receipt, RPC failure, no factory) stays there until a screen calls it; the deploy screen (21-18) is the natural caller. update-deployment's "already being deployed" 400 is unchanged (D-01), so a retry can't move it.
- **21-34 (TM-34/35 sign half):** ExecutionSuccess's data word 0 is the safeTxHash. Comparing it with the payment's computed safeTxHash would also close "a hash of another execution of the same Safe marks this payment executed". This plan checks only that the Safe emitted ExecutionSuccess in that transaction.
- **21-26 / 21-27 (D-07 literal gate):** `src/Safe/CanonicalDeployments.php` holds literal Safe contract addresses on purpose (D-33's per-version table), so the module guard needs it on its allowlist.
- **Residual (not new):** a pending or unverified deploy stores the claimed address in `safe_address`, as the plan says. A member could therefore claim another Safe's address, which then trips "already associated with another account" for its real owner until the claim fails a re-check. Before this plan the claim was stored as active outright.

## Threat surface

There is no new route or permission. The new outbound traffic is read-only: `eth_getTransactionReceipt`, `eth_getCode`, and the snapshot read after a confirmed execution, all through the existing EthRpcClient.
- **T-21-33:** status, the proxy equal to the claimed address, getCode, and ExecutionSuccess/Failure from the Safe; an RPC failure never upgrades a status.
- **T-21-88:** only the registry factory's log counts; an empty slot gives unverified.
- **T-21-90:** decoded call data is no longer applied; a confirmed execution forces the chain read.
- **T-21-35:** fixed 500 bodies on update-deployment, sign and execute; also the new data-endpoint error path.

## Known Stubs

None.

## Self-Check: PASSED

- FOUND: src/Safe/CanonicalDeployments.php, src/Service/ReceiptVerifier.php, src/Service/ReceiptStatusUpdater.php, tests/src/Kernel/ReceiptVerifierTest.php and the six new fixtures in repos/safe_smart_accounts
- FOUND: tdd-red/21-13-{task0,task1,task2,task2-happypath}-red.{json,xml} and -console.txt (12 files)
- FOUND in ssa 21-real-reads (merge-base --is-ancestor): bb799d8, 305329b, 64e3ec1, 9fcd0aa, fdd0a05, 5dc5d53; working tree clean
- FOUND in fresh3: a1cb898
- Artifacts: ReceiptVerifier.php contains PROXY_CREATION_TOPIC; ReceiptVerifierTest.php contains EXECUTION_SUCCESS_TOPIC; ReceiptStatusUpdater.php calls refresh(
- repos/group_treasury untouched (HEAD 1590274, clean); repos/siwe_login untouched; docs/security/THREAT-MODEL.md untouched
