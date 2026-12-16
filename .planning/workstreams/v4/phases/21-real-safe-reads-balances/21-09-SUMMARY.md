---
phase: 21-real-safe-reads-balances
plan: 09
subsystem: safe_smart_accounts
status: complete
tags: [balances, snapshot, keyvalue, ttl, chain-wins, two-network, chain-03, chain-04, tm-35, tdd, phpunit-kernel]

requires:
  - phase: 21-real-safe-reads-balances
    provides: "21-04: AbiDecoder, AbiEncoder, Rpc exceptions, tests/fixtures/rpc; 21-05: NetworkRegistry (forAccount), eth_rpc_client; 21-33: TokenAmount; 21-38: EthRpcClientInterface::call(RpcEndpointInterface), Abi\\Erc20Selectors; 21-06: SafeReader, SafeState, NotASafeException"
provides:
  - "Service\\BalanceReader (service safe_smart_accounts.balance_reader, args @safe_smart_accounts.eth_rpc_client): read(SafeNetworkInterface, string): BalanceSet; const MAX_SYMBOL_LENGTH 32"
  - "Value\\BalanceSet (readonly rows {asset, name, symbol, raw, decimals, error}); amount(int): ?TokenAmount; static rowAmount(?array): ?TokenAmount; consts UNREADABLE 'unreadable', READ_FAILED 'read_failed'"
  - "Service\\ChainSnapshotStore (service safe_smart_accounts.snapshot_store, args @keyvalue, @datetime.time): COLLECTION 'safe_smart_accounts.snapshot'; get / saveSuccess / saveFailure; static key() = '<chain id>:<lowercase address>'"
  - "Service\\SafeSnapshotService (service safe_smart_accounts.snapshot_service, the plan's nine args): current(), refresh(), static cacheTag() 'safe_snapshot:<id>'; DEFAULT_FRESH_SECONDS 60, DEFAULT_REFRESH_MIN_INTERVAL 15"
  - "Value\\SnapshotResult (readonly state, record, network, readAt, errorAt; hasValues()); state consts FRESH, READ_FAILED, CHAIN_MISMATCH, NOT_SAFE, NETWORK_UNKNOWN"
  - "Kernel SafeSnapshotServiceTest (24 methods, 31 cases) and TwoNetworkReadTest (2)"
affects: [21-11, 21-12, 21-13, 21-15, 21-25, 21-36]

actuals:
  tokens: 17599      # chars/4 over git diff 759f2ed..b4ab705 in repos/safe_smart_accounts (70394 chars)
  tasks: 3
  commits: 6         # MEASURED: git -C repos/safe_smart_accounts rev-list --count 759f2ed..HEAD = 6
plan_head_before: "repos/safe_smart_accounts 759f2edc3b141afbb6678d66d5a9f64985a35ae7"
plan_head_after: "repos/safe_smart_accounts b4ab70525da01c5604dee0c88ecfe6388e027653"

tech-stack:
  added: []
  patterns:
    - "Read-through snapshot: keyvalue record per chain_id:address, TTL from settings with a fallback, one RPC request per value"
    - "Failures are stored beside the last good values (last_error, last_error_at); value fields are never defaulted"
    - "Chain wins: local owner/threshold copies are overwritten from the chain after a successful read, only when they differ, and logged"

key-files:
  created:
    - repos/safe_smart_accounts/src/Service/BalanceReader.php
    - repos/safe_smart_accounts/src/Service/ChainSnapshotStore.php
    - repos/safe_smart_accounts/src/Service/SafeSnapshotService.php
    - repos/safe_smart_accounts/src/Value/BalanceSet.php
    - repos/safe_smart_accounts/src/Value/SnapshotResult.php
    - repos/safe_smart_accounts/tests/src/Kernel/SafeSnapshotServiceTest.php
    - repos/safe_smart_accounts/tests/src/Kernel/TwoNetworkReadTest.php
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/tdd-red/21-09-task{1,2,3}-red.{json,xml} + -console.txt, 21-09-task3-twonetwork-pre-console.txt
  modified:
    - repos/safe_smart_accounts/safe_smart_accounts.services.yml

key-decisions:
  - "A token row's error is 'unreadable' for a revert, an undecodable answer (including '0x' from a non-contract) or decimals above 77, and 'read_failed' for a transport failure or a remote error that is not a revert (rate limit). A chain mismatch on a token call is not a row error: it fails the whole read as chain_mismatch, so no value from the wrong network is stored"
  - "symbol(): a revert makes the row 'unreadable' (must_have). An answer that decodes badly (control character, non-UTF-8, over 128 bytes) or is empty, whitespace-only or longer than 32 characters falls back to the registry label, and the row keeps its value"
  - "A token's reads stop at its first failure (balanceOf, decimals, symbol), so a failing token costs at most three requests"
  - "A failed read counts as an attempt for the fresh window and the refresh minimum interval (age = now - max(read_at, last_error_at)), so a dead RPC isn't retried on every render"
  - "not_safe is stored as last_error too (the must_have lists read_failed and chain_mismatch); a Safe that stops answering keeps its last-known values flagged, and the listing (21-25) sees a failed latest read"
  - "A never-read Safe whose read fails gets a failure-only record (value fields NULL, read_at NULL, last_error set), so the listing can see it; SnapshotResult.record stays NULL and hasValues() FALSE"
  - "An account with no valid address (pending deploy) returns not_safe with no request and no store write"
  - "safe_snapshot:<id> is invalidated after every real read, in current() as well as refresh()"
  - "Chain wins writes the SafeAccount loaded unchanged from storage, not the caller's object (so a caller's unsaved edits are never persisted), then sets the caller's threshold to match. Owner comparison is case-insensitive and order-sensitive; the chain's EIP-55 list in chain order is written. A Safe with no SafeConfiguration gets none created (21-17 creates it)"
  - "Native-currency name, symbol and decimals come from the registry entry; token decimals and symbols come from the chain"

patterns-established:
  - "Snapshot consumers branch on SnapshotResult::state and hasValues(); amounts come from BalanceSet::amount()/rowAmount(), NULL for an error row"

requirements-completed: []

coverage:
  - id: D1
    description: "A stale read goes chain -> keyvalue snapshot -> result: owners, threshold 1, native row raw = fixture balance, decimals 18, ETH; stored under 11155111:<lowercase address> with read_at = request time; a second current() at the same time sends nothing; an unknown network id sends nothing"
    requirement: CHAIN-03
    verification:
      - kind: integration
        ref: "SafeSnapshotServiceTest#testStaleReadGoesChainToSnapshotToResult, #testSnapshotIsStoredUnderChainKey, #testSecondCurrentInSameRequestTimeSendsNothing, #testUnknownNetworkSendsNothing"
        status: pass
    human_judgment: false
  - id: D2
    description: "Tokens: [native, USDC] with on-chain decimals 6 and symbol USDC; unusable symbols fall back to the label (4 cases); balanceOf/decimals/symbol revert, decimals 78 and '0x' make only that row unreadable while the other token keeps 1.5 USDC (5 cases); transport and rate-limit errors make the row read_failed"
    requirement: CHAIN-03
    verification:
      - kind: integration
        ref: "SafeSnapshotServiceTest#testTokenRowUsesOnChainDecimalsAndSymbol, #testUnusableSymbolFallsBackToLabel, #testTokenFailureMarksOnlyThatRow, #testTokenTransportFailureMarksRowReadFailed, #testTokenRemoteErrorMarksRowReadFailed"
        status: pass
    human_judgment: false
  - id: D3
    description: "TTL 59 s served / 60 s re-read; every URL failing keeps the last-known values and read_at with last_error read_failed and last_error_at now; no snapshot -> record NULL, hasValues FALSE; chain mismatch keeps old values; getCode 0x -> not_safe; 0x0 -> real zero; undecodable native balance -> read_failed; a failure is served for the fresh window, then retried"
    requirement: CHAIN-01
    verification:
      - kind: integration
        ref: "SafeSnapshotServiceTest#testFreshWindowEdge, #testReadFailureKeepsLastKnownValues, #testReadFailureWithNoSnapshotHasNoValues, #testChainMismatchKeepsOldValues, #testNoCodeIsNotSafe, #testZeroBalanceIsRealZero, #testUndecodableNativeBalanceFailsTheRead, #testFailureIsNotRetriedInsideFreshWindow"
        status: pass
      - kind: other
        ref: "! grep -nE \"\\?\\? ?'?0'?[,;)]|\\?\\? ?\\[\\]\" BalanceReader.php SafeSnapshotService.php ChainSnapshotStore.php -> no lines"
        status: pass
    human_judgment: false
  - id: D4
    description: "Chain wins: signers [A, B, C] threshold 2 locally, chain [A, B] threshold 1 -> SafeConfiguration and SafeAccount follow, logged naming the change; equal copies (case-insensitive) not rewritten; failed read leaves them; works with no SafeConfiguration"
    requirement: CHAIN-04
    verification:
      - kind: integration
        ref: "SafeSnapshotServiceTest#testChainWinsOverLocalCopies, #testMatchingLocalCopiesAreNotRewritten, #testFailedReadLeavesLocalCopies, #testChainWinsWithoutConfiguration"
        status: pass
    human_judgment: false
  - id: D5
    description: "refresh(): 10 s after a read sends nothing and returns fresh; at 15 s it reads and safe_snapshot:<id> is invalidated (a tagged cache item is gone); a refresh inside the 60 s window still reads; unknown network sends nothing"
    requirement: CHAIN-03
    verification:
      - kind: integration
        ref: "SafeSnapshotServiceTest#testRefreshMinimumInterval, #testRefreshReadsInsideFreshWindow, #testRefreshUnknownNetworkSendsNothing"
        status: pass
    human_judgment: false
  - id: D6
    description: "Two networks (criterion 6): ethereum_sepolia and base_sepolia shaped like the localnodes_web3 defaults; one service reads thresholds 1 and 2; requests 1-10 go to eth-sepolia-testnet.api.pocket.network and 11-20 to base-sepolia-testnet.api.pocket.network; snapshot keys 11155111:... and 84532:... both exist; the same address on both networks keeps two records"
    requirement: CHAIN-04
    verification:
      - kind: integration
        ref: "TwoNetworkReadTest#testSameServiceReadsBothTestnets, #testSameAddressOnTwoNetworksKeepsBothSnapshots"
        status: pass
    human_judgment: false

duration: 35min
completed: 2026-11-06
---

# Phase 21 Plan 09: Balances, last-known snapshot store, chain-wins sync and two-network proof Summary

**`SafeSnapshotService` (service `safe_smart_accounts.snapshot_service`) serves a Safe's owners, threshold, nonce and balances from a keyvalue snapshot for 60 s and reads the chain only when the snapshot is stale. A failed read is stored beside the last good values with `last_error` and `last_error_at`, never as a zero. `BalanceReader` reads native ETH first, then each registry token with its on-chain `decimals()` and a sanitized `symbol()`. After each successful read, the local owner and threshold copies follow the chain. One service reads the Ethereum Sepolia and Base Sepolia Safes, each through its own RPC host.**

## Performance

- **Started:** 2026-11-06, about 02:28 local (after 21-06; base 759f2ed); Task 1 RED ran at 02:44, the last GREEN commit about 03:00
- **Duration:** about 35 min, plus the full-suite run
- **Tasks:** 3 (Task 1 tracer, Tasks 2 and 3 auto; all TDD, with a RED commit then a GREEN commit each)
- **Files:** safe_smart_accounts 8 (7 created, 1 modified); fresh3: this summary and 10 tdd-red files

## Accomplishments

- **Snapshot store:** keyvalue collection `safe_smart_accounts.snapshot`, key `<chain id>:<lowercase address>`. It survives `drush cr`. A record holds `owners`, `threshold`, `nonce`, `version`, `balances`, `read_at`, `last_error` and `last_error_at`. Writes are last-write-wins, each with its own `read_at`.
- **Read-through:**
  - `current()` returns the stored record while `now - last attempt < rpc.fresh_seconds` (60 when unset): 59 s is served, 60 s is read again.
  - `refresh()` reads unless the last attempt was less than `rpc.refresh_min_interval` ago (15 when unset).
  - Every real read invalidates `safe_snapshot:<id>`.
- **Failure states:**
  - `NotASafeException` becomes `not_safe`, `RpcChainMismatchException` becomes `chain_mismatch`, and any other `RpcException` or an `AbiException` on the native balance becomes `read_failed`.
  - An unknown network id returns `network_unknown` without a read, and a missing address returns `not_safe` without a read.
- **Balances:**
  - The native row comes first, then the registry tokens in registry order.
  - A token failure marks only that row, and a native failure fails the whole read.
  - A successful zero is a real `'0'` row, not an error.
- **Chain wins (TM-35's signer-list-and-threshold part, D-23):** `SafeAccount.threshold` and the `SafeConfiguration` signers and threshold are rewritten from the chain when they differ, with a `notice` log naming the old and new values. A failed read never touches them.

## Task Commits

repos/safe_smart_accounts (branch 21-real-reads):
1. **Task 1 RED:** `94b44eb` test: snapshot read-through tracer (21-09)
2. **Task 1 GREEN:** `9a21586` feat: Safe snapshot read-through with last-known store (CHAIN-03, 21-09)
3. **Task 2 RED:** `a24fc88` test: token balances and read-failure states (21-09)
4. **Task 2 GREEN:** `b1b9077` feat: token balances and read-failure states (CHAIN-03, 21-09)
5. **Task 3 RED:** `6718542` test: chain-wins sync, refresh interval, two-network proof (21-09)
6. **Task 3 GREEN:** `b4ab705` feat: chain-wins sync, refresh interval, two-network proof (CHAIN-04, TM-35, 21-09)

fresh3 (main): the docs commit for this SUMMARY and the tdd-red files.

## TDD Gate Compliance

- **Task 1 RED** (`94b44eb`): exit 2, `Tests: 4, Assertions: 24, Errors: 4.` Every test errored in setUp with `ServiceNotFoundException ... "safe_smart_accounts.snapshot_service"`; the service is the feature (`tdd-red/21-09-task1-red*`). GREEN (`9a21586`): `OK (4 tests, 89 assertions)`.
- **Tracer gate:** after Task 1 GREEN the `<verify>` was re-run on the committed tree (`OK (4 tests, 89 assertions)`), then expanded.
- **Task 2 RED** (`a24fc88`): exit 2, `Tests: 24, Assertions: 462, Errors: 17, Failures: 1.`
  - The token tests failed in their bodies (only the native row: "actual size 1 matches expected size 2", "Undefined array key 1").
  - The failure-state tests errored because the exceptions escaped `current()`.
  - `testFreshWindowEdge` and `testZeroBalanceIsRealZero` passed already; they pin behaviour Task 1 has.
  - GREEN (`b1b9077`): `OK (24 tests, 582 assertions)`.
- **Task 3 RED** (`6718542`): exit 2, `Tests: 31, Assertions: 712, Errors: 1, Failures: 2.`
  - `testRefreshMinimumInterval` hit "Mock queue is empty" because refresh read at 10 s.
  - The two chain-wins tests found the stale local values.
  - The pins (no rewrite when equal, no write on failure, refresh in the fresh window, unknown network) passed already.
  - `TwoNetworkReadTest` was run before GREEN and passed (`OK (2 tests, 56 assertions)`, `tdd-red/21-09-task3-twonetwork-pre-console.txt`). It proves the Task 1-2 code works on both networks; it is not RED evidence.
  - GREEN (`b4ab705`): `OK (31 tests, 733 assertions)` and `OK (2 tests, 56 assertions)`.
- **Classifier:** `gsd-tools check tdd-red-evidence` on `21-09-task1-red.json`, `-task2-red.json` and `-task3-red.json` -> `RED_EVIDENCE_OK` (`target_test_failed`) for all three.
- **REFACTOR:** none needed.

## Verification

- `bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests/src/Kernel/SafeSnapshotServiceTest.php` -> `OK (31 tests, 733 assertions)` (at least 12 required)
- `bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests/src/Kernel/TwoNetworkReadTest.php` -> `OK (2 tests, 56 assertions)`
- `bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests` -> `OK (293 tests, 2542 assertions)`, 04:18, on the final tree (b4ab705): 21-06's 260 plus the 33 new cases, including HappyPathEndpointsTest and RpcLayerIsolationTest
- The Task 2 grep gate (`?? 0` / `?? '0'` / `?? []` in the three services) printed no lines.
- `grep -c "safe_smart_accounts.snapshot_service:" safe_smart_accounts.services.yml` = 1; `grep -c "COLLECTION = 'safe_smart_accounts.snapshot'" ChainSnapshotStore.php` = 1; `grep -c "base-sepolia-testnet.api.pocket.network" TwoNetworkReadTest.php` = 2.
- phpcs (Drupal, DrupalPractice) is clean on every new file. `src/Rpc` and `src/Abi` are untouched, so RpcLayerIsolationTest stays green.

## Dev-site check (read-only)

After `ddev drush cr`, one `ddev drush php:eval` called only `balance_reader->read()` and `safe_reader->read()` on registry entry `ethereum_sepolia` for `0x3E852dEF104033D32EB20f45e0A82B76a37BF142`. It did not call `current()` or `refresh()`, because those write the snapshot and the chain-wins copies. It returned:

- native `{"raw":"900000000000000","decimals":18,"symbol":"ETH"}` -> **0.0009 ETH**;
- USDC `{"raw":"0","decimals":6,"symbol":"USDC"}` -> **0 USDC** (decimals and symbol read on-chain);
- SafeReader: owners `["0x9F082e184259D2F7089DF5CED36679BB88bfe123"]`, threshold 1, nonce "1", version "1.3.0";
- safe_account 4 now has network `ethereum_sepolia` (no longer the legacy `sepolia` 21-06 saw), threshold 1;
- the snapshot key `11155111:0x3e85…f142` is still `null`: the check wrote nothing.

## Decisions Made

See `key-decisions` in the frontmatter.

## Deviations from Plan

1. **[Rule 2 - DoS, T-21-23] A failure counts as an attempt.** The plan gates the TTL on the snapshot's age. Here the age is `now - max(read_at, last_error_at)`, so after a failed read neither `current()` (60 s) nor `refresh()` (15 s) retries at once. Otherwise every render on a dead RPC would wait out the timeouts (8 s + 3 s per URL). The 59/60 s and 10/15 s edges in the plan still hold for successful reads. Pinned by `testFailureIsNotRetriedInsideFreshWindow`. Commit `9a21586`.
2. **[Plan text vs must_have] Error codes for token rows.**
   - The action text maps any `RpcRemoteException` to `unreadable`. Here only a revert is `unreadable`. Any other remote error (a rate limit) is `read_failed`, the same split SafeReader makes (21-06), because a rate limit says nothing about the token.
   - A symbol that decodes badly falls back to the label. Only a symbol revert makes the row `unreadable`, as the must_have says.
   - Pinned by `testTokenRemoteErrorMarksRowReadFailed` and `testUnusableSymbolFallsBackToLabel`. Commit `b1b9077`.
3. **[Small addition] `not_safe` is stored as `last_error`** (the must_have names read_failed and chain_mismatch). It gets the same keep-the-old-values treatment and the same attempt gate. Commit `b1b9077`.
4. **[Small addition] An account with no valid address returns `not_safe`** with no request and no write, so a pending Safe never creates a `<chain>:` key. Commit `b1b9077`.
5. **[Small addition] `BalanceSet::rowAmount()`** (static), so consumers of a stored record (21-12, 21-36) can build a `TokenAmount` from a row without rebuilding a set. The constants `BalanceSet::UNREADABLE` / `READ_FAILED` and the `SnapshotResult` state constants are also added; their values are the plan's strings.
6. **[Test shape] TwoNetworkReadTest entries match the shipped defaults**: the full RPC lists with Pocket first, plus the USDC token on each. Each read is 10 requests. The Base USDC `balanceOf` and Base ETH balance are hand-built results, because no capture exists.
7. **[Order] The Task 3 RED commit holds TwoNetworkReadTest**, which was already green before GREEN (see TDD Gate Compliance).

No must_have was weakened.

## Steps skipped under the orchestrator's rule 3

- Every `state.*` verb: `state.advance-plan`, `state.update-progress`, `state.record-metric`, `state.add-decision` (one per key decision) and `state.record-session`. STATE.md was not touched.
- `requirements.mark-complete CHAIN-01 CHAIN-03 CHAIN-04` was not run.
- `roadmap update-plan-progress 21` was run, because ROADMAP.md had no other uncommitted hunk. It checked 21-09 and wrote the Phase 21 row as `11/46`. It counts the untracked `21-39`..`21-46-PLAN.md` files another agent is writing right now. The row was set back to `11/38` by hand, which is the 38 PLAN files committed in git, so this commit doesn't count plans that aren't in history yet. The committed ROADMAP change is just the 21-09 checkbox and the row going from `10/38` to `11/38`.

## Notes for later plans

- **21-13:** `applyExecution` calling `refresh()` right after a confirmed execution can land inside the 15 s minimum interval of an earlier read and skip it. If the post-execution chain-wins re-read must always happen, 21-13 needs a forced read (for example a `refresh(…, force: TRUE)` parameter). This plan didn't add one, because no plan asks for it yet.
- **21-11:** the schema for `rpc.fresh_seconds` / `rpc.refresh_min_interval` ships there. The service already reads both and falls back to 60 / 15 for a missing, non-positive or non-numeric value.
- **21-25:** the store keeps a failure-only record (`read_at` NULL) for a Safe never read successfully, so "last_error_at newer than read_at" also covers "never read and the read failed".

## Threat surface

No new route, permission or schema; keyvalue needs none. The only outbound traffic is read-only `eth_getBalance` / `eth_call` (balanceOf, decimals, symbol) through the existing `EthRpcClient`.

- T-21-22: symbol() is capped at 32 characters, refused with control/format characters, and falls back to the label.
- T-21-23: 60 s TTL, 15 s refresh minimum, and failures gated the same way.
- T-21-24: every value carries `read_at`, and a failure keeps the old values with `last_error`.

The chain-wins write is a new write path to SafeAccount/SafeConfiguration. Its input is the chain's own answer, and it is logged.

## Known Stubs

None.

## Self-Check: PASSED

- FOUND: repos/safe_smart_accounts/src/Service/BalanceReader.php, ChainSnapshotStore.php, SafeSnapshotService.php; src/Value/BalanceSet.php, SnapshotResult.php; tests/src/Kernel/SafeSnapshotServiceTest.php, TwoNetworkReadTest.php
- FOUND: tdd-red/21-09-task{1,2,3}-red.{json,xml}, 21-09-task{1,2,3}-red-console.txt, 21-09-task3-twonetwork-pre-console.txt
- FOUND in ssa 21-real-reads (merge-base --is-ancestor): 94b44eb, 9a21586, a24fc88, b1b9077, 6718542, b4ab705
- repos/group_treasury untouched (HEAD still 46e6174, clean)
