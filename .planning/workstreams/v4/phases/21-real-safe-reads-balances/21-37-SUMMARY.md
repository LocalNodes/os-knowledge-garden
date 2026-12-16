---
phase: 21-real-safe-reads-balances
plan: 37
subsystem: safe_smart_accounts
status: complete
tags: [nonce, lock, tm-43, chain-02, d-16, delegatecall, tdd, phpunit-kernel]

requires:
  - phase: 21-real-safe-reads-balances
    provides: "21-01: SafeKernelTestBase (queueRpc/queueRaw/rpcMethods/createAccountUser/createSafeAccount); 21-05: NetworkRegistry::forAccount; 21-06: SafeReaderInterface::readNonce(network, address): BigInteger, NotASafeException; 21-38: EthRpcClient (eth_chainId once per URL per instance); 21-13: last plan before this one in the safe_smart_accounts order"
provides:
  - "SafeTransactionService::getNextNonce(SafeAccountInterface): int, public: max(chain nonce, local max + 1) for an active Safe, local max + 1 (0 when none) otherwise; BigInteger compare; refused above PHP_INT_MAX"
  - "TM-43 lock: SafeTransactionService::NONCE_LOCK_PREFIX 'safe_smart_accounts.nonce:' + Safe id, acquired before the read, never released by the service (the lock backend's shutdown releaseAll() ends it with the request); re-entrant within a request"
  - "Service\\NonceUnavailableException: READ_FAILED 'read_failed', OUT_OF_RANGE 'out_of_range', BUSY 'busy'; getReason(); the underlying RPC exception as previous"
  - "services.yml transaction_service arguments: @entity_type.manager, @logger.factory, @safe_smart_accounts.safe_reader, @safe_smart_accounts.network_registry, @current_user, @lock, 5 (lock wait in seconds, last argument)"
  - "createTransaction() logs and rethrows NonceUnavailableException (every other exception still becomes NULL)"
  - "SafeTransaction::preSave(): a new row saved without administer safe smart accounts gets operation 0 and gas_estimate NULL (D-16)"
  - "Kernel NextNonceTest (9 tests), OperationForceTest (4 tests)"
affects: [21-19, 21-21, 21-23, 21-24, 21-32, 21-34]

actuals:
  tokens: 7339       # chars/4 over git diff 5dc5d53..620b7ed in repos/safe_smart_accounts (29356 chars)
  tasks: 2
  commits: 4         # MEASURED: git -C repos/safe_smart_accounts rev-list --count 5dc5d53..HEAD = 4; plus the fresh3 docs commit
plan_head_before: "repos/safe_smart_accounts 5dc5d53b80bfa8ebbe9281780d5f013385361bc9"
plan_head_after: "repos/safe_smart_accounts 620b7ed5f1192ea581a9b6b484b76171f9fc9a45"

tech-stack:
  added: []
  patterns:
    - "Allocation under a request-long lock: acquire, wait once, acquire once more, else busy; never release, so the read and every save after it in the request are covered"
    - "Kernel tests that need real locking re-register lock as DatabaseLockBackend in register() (KernelTestBase installs NullLockBackend) and contend from a second backend instance"
    - "Security-relevant field defaults enforced on the entity (preSave) so every creation path is covered, not only forms"

key-files:
  created:
    - repos/safe_smart_accounts/src/Service/NonceUnavailableException.php
    - repos/safe_smart_accounts/tests/src/Kernel/NextNonceTest.php
    - repos/safe_smart_accounts/tests/src/Kernel/OperationForceTest.php
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/tdd-red/21-37-task{1,2}-red.{json,xml} + -console.txt
  modified:
    - repos/safe_smart_accounts/src/Service/SafeTransactionService.php
    - repos/safe_smart_accounts/safe_smart_accounts.services.yml
    - repos/safe_smart_accounts/src/Entity/SafeTransaction.php

key-decisions:
  - "Only status 'active' counts as on the chain. pending, deploying and error Safes use local nonces and send no RPC, so a Safe whose deploy isn't verified yet (D-33 interim) still gets proposals from 0"
  - "An active Safe whose network isn't in the registry, whose stored address is bad, or whose nonce() read throws RpcException or NotASafeException gives read_failed. None of them falls back to the local nonce"
  - "The lock is taken first, before the local query and before the active/pending branch, so pending Safes are covered too"
  - "The lock's own expiry is 30 s (NONCE_LOCK_TIMEOUT). Shutdown releases it; the expiry only bounds a request that dies without running shutdown functions"
  - "Local max + 1 is computed as a BigInteger too, so a local nonce at PHP_INT_MAX is out_of_range rather than an overflow"
  - "@current_user is used in the nonce-failure log line (which user's request couldn't allocate)"
  - "D-16 applies to anonymous saves as well (drush, cron): only a holder of administer safe smart accounts keeps DelegateCall or a gas limit. Existing rows are never rewritten (isNew() only)"
  - "D-16's server force wasn't in 21-13 (its SUMMARY and code have no DelegateCall or gas rule), so nothing was duplicated"

patterns-established:
  - "Callers of getNextNonce catch NonceUnavailableException and show their 'couldn't read … right now' copy; they never release the lock"

requirements-completed: []

coverage:
  - id: D1
    description: "Active Safe, chain nonce 5, local 0-2 -> 5, sending eth_chainId then one eth_call; chain 3, local 6-7 -> 8; pending Safe with no rows -> 0 and with rows 0-1 -> 2, no RPC"
    requirement: CHAIN-02
    verification:
      - kind: integration
        ref: "repos/safe_smart_accounts/tests/src/Kernel/NextNonceTest.php#testChainNonceAboveLocal, #testLocalNonceAboveChain, #testPendingSafeUsesLocalOnly"
        status: pass
    human_judgment: false
  - id: D2
    description: "Connect failure on the only RPC URL -> NonceUnavailableException read_failed; chain nonce 2^64 -> out_of_range; createTransaction rethrows read_failed and creates nothing"
    requirement: CHAIN-02
    verification:
      - kind: integration
        ref: "NextNonceTest#testReadFailureThrows, #testChainNonceOutOfRange, #testCreateTransactionRethrows"
        status: pass
    human_judgment: false
  - id: D3
    description: "TM-43: a second DatabaseLockBackend holding safe_smart_accounts.nonce:<id> -> busy at once (lock wait 0 in the test), no RPC, nothing created; after getNextNonce the second backend can't acquire, still can't after a save, can after releaseAll() on the container's lock service; two allocate-and-save cycles in one request with chain 5 -> 5 and 6"
    requirement: CHAIN-02
    verification:
      - kind: integration
        ref: "NextNonceTest#testHeldLockIsBusy, #testLockHeldUntilRequestEnds, #testConsecutiveAllocationsInOneRequest"
        status: pass
      - kind: other
        ref: "mutation check: disabling the acquire branch in getNextNonce made testHeldLockIsBusy error and testLockHeldUntilRequestEnds fail ('Locked after the read.'); source restored before the commit"
        status: pass
    human_judgment: false
  - id: D4
    description: "D-16: a non-admin's and an anonymous new SafeTransaction with operation 1 and gas 500000 are stored as operation 0, gas NULL; an admin's keep 1 and 500000; a non-admin updating an admin's DelegateCall row keeps operation 1 and the gas limit"
    requirement: CHAIN-02
    verification:
      - kind: integration
        ref: "repos/safe_smart_accounts/tests/src/Kernel/OperationForceTest.php (4 tests)"
        status: pass
    human_judgment: false
  - id: D5
    description: "Full module suite green with both new classes in it; dev site 200 after ddev drush cr; the live container builds the service with its new arguments; kept JS flows green"
    requirement: CHAIN-02
    verification:
      - kind: integration
        ref: "bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests -> OK (412 tests, 4406 assertions); --list-tests lists 13 NextNonceTest/OperationForceTest cases"
        status: pass
      - kind: other
        ref: "ddev drush cr; curl https://fresh3.ddev.site/user/login -> 200; drush php:eval get_class(transaction_service) -> SafeTransactionService; npx vitest run tests/web3 -> 6 passed"
        status: pass
    human_judgment: false

duration: 14min
completed: 2026-11-06
---

# Phase 21 Plan 37: Chain nonce under a lock, and D-16 on the server Summary

**A proposal on a linked Safe now gets the chain's next nonce, max(on-chain nonce, local max + 1). It's allocated under a per-Safe lock that lasts until the request ends, so two people proposing at once can't get the same nonce (TM-43). A new payment saved by anyone who isn't a site admin is forced to a plain Call with no gas limit (D-16).**

## Performance

- **Duration:** 14 min
- **Started:** 2026-11-06T12:48:56Z
- **Completed:** 2026-11-06T13:02:51Z
- **Tasks:** 2 of 2
- **Files:** safe_smart_accounts 6 (3 created, 3 modified); fresh3 6 tdd-red files plus this summary

## Accomplishments

- `getNextNonce()` is public and takes `SafeAccountInterface`.
  - For an active Safe it reads `nonce()` through `SafeReader`, compares it with the local max + 1 as BigInteger and returns the larger one.
  - For a Safe not on the chain yet it returns the local max + 1 (0 when there are none) and sends nothing.
  - It never guesses. An RPC or not-a-Safe failure is `read_failed`, a nonce above PHP_INT_MAX is `out_of_range`, and a lock held past the wait is `busy`.
- TM-43: the lock `safe_smart_accounts.nonce:<id>` is acquired before anything is read. The service never releases it; the lock backend does that at request shutdown. A second call in the same request re-enters the lock, so approval settings (21-24) can give consecutive nonces from one request.
- `createTransaction()` logs and rethrows `NonceUnavailableException`. Every other exception still becomes NULL, as before.
- D-16: `SafeTransaction::preSave()` forces operation 0 and clears `gas_estimate` on new rows unless the current user has `administer safe smart accounts`. Hiding the fields in the forms is 21-19 / 21-23.

## Task Commits

All in `repos/safe_smart_accounts`, branch `21-real-reads` (not pushed):

1. **Task 1 RED:** `1fdfe3b` test: chain nonce under a lock (TM-43, 21-37)
2. **Task 1 GREEN:** `1ecbab7` feat: next nonce from the chain under a lock (CHAIN-02, TM-43, 21-37)
3. **Task 2 RED:** `3cff97e` test: D-16 enforcement (21-37)
4. **Task 2 GREEN:** `620b7ed` feat: DelegateCall and gas limit admin-only on the server (D-16, 21-37)

**Plan metadata:** the fresh3 docs commit for this SUMMARY and the tdd-red files.

## TDD Gate Compliance

Each RED was recorded from the real run with `--log-junit` and checked with `gsd-tools check tdd-red-evidence`. Both gave `RED_EVIDENCE_OK` (`target_test_failed`).
- `tdd-red/21-37-task1-red.json`: 9 tests, 8 errors and 1 failure. getNextNonce was protected, NonceUnavailableException didn't exist, and createTransaction swallowed the failure.
- `tdd-red/21-37-task2-red.json`: 4 tests, 2 failures. Operation stayed 1 for the non-admin and anonymous saves. The admin and existing-row cases pass on the baseline by design, because they pin behaviour the rule must not change.

GREEN runs:
- NextNonceTest: OK (9 tests, 108 assertions)
- OperationForceTest: OK (4 tests, 74 assertions)
- Full suite `repos/safe_smart_accounts/tests`: OK (412 tests, 4406 assertions)

## Decisions Made

See key-decisions in the frontmatter. The main ones:
- Only `active` Safes read the chain.
- An active Safe that can't be read is refused. It never falls back to the local nonce.
- The lock is taken before both branches, so pending Safes are covered too.

## Deviations from Plan

None that change a must_have. Small additions:
- **The test harness puts the real lock back.** KernelTestBase registers `lock` as `NullLockBackend`, which grants every lock and writes nothing, so TM-43 couldn't be tested on it. NextNonceTest's `register()` re-registers `lock` as `DatabaseLockBackend` on `@database`. It also sets the transaction service's last argument (the lock wait) to 0. The busy test asserts it fails in under 2 s, which proves the wait override took effect. The semaphore table isn't in `system_schema()`; DatabaseLockBackend creates it on first use.
- **Two tests beyond the plan's list:**
  - `testCreateTransactionRethrows` (createTransaction's rethrow contract).
  - `testAnonymousIsForcedToCall` (drush and cron saves are forced too).
  - NextNonceTest therefore has 9 tests (plan: at least 8) and OperationForceTest has 4 (plan: at least 3).
- **A public constant `NONCE_LOCK_PREFIX`,** so later callers and tests can name the lock without retyping it.

## Interim state for the callers (not changed here; the plan's file list is authoritative)

- `SafeAccountManageForm` goes through `createTransaction()`, so its configuration proposals now get the chain-aware nonce under the lock. Its existing `catch (\Exception)` around each `createTransaction()` call catches the rethrown `NonceUnavailableException`: it logs, shows no "Created transaction" message, and doesn't 500. 21-24 adds the proper inline copy.
- These still compute their own local nonce, outside the lock, until their plans land:
  - `SafeTransactionForm::getNextNonce()` (21-19)
  - `TreasuryTransactionProposeForm` (21-23)
  - group_treasury's `_group_treasury_propose_add_signer()` / `_group_treasury_propose_remove_signer()` (21-21)
- D-16 already covers all of these paths, because the rule is on the entity.

## Issues Encountered

None.

## Known Stubs

None.

## Next Phase Readiness

- 21-19, 21-21, 21-23 and 21-24 can call `getNextNonce()` and catch `NonceUnavailableException`.
- 21-23 can rely on the D-16 entity rule.
- 21-34 follows in the safe_smart_accounts order.
- Dev site: no data was written. Safe 0x3E852dEF104033D32EB20f45e0A82B76a37BF142 (chain nonce 1, safe_transaction 2 executed at 0) would get nonce 1 for its next proposal: max(1, 0 + 1).

## Self-Check: PASSED

- FOUND: repos/safe_smart_accounts/src/Service/NonceUnavailableException.php, tests/src/Kernel/NextNonceTest.php, tests/src/Kernel/OperationForceTest.php
- FOUND: commits 1fdfe3b, 1ecbab7, 3cff97e, 620b7ed on repos/safe_smart_accounts 21-real-reads (ancestors of HEAD)
- FOUND: tdd-red/21-37-task{1,2}-red.{json,xml} and -console.txt (6 files)
