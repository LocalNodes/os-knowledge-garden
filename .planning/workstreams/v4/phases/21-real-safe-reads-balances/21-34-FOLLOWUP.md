# 21-34 follow-up: an execution confirms only its own safeTxHash (TM-35)

Not a plan. A small follow-up carried from 21-13 (Notes for later plans) and
21-34 (Carried must), done 2026-11-06 in `repos/safe_smart_accounts`, branch
`21-real-reads`. No SUMMARY, no STATE.md or ROADMAP change.

## Why

Until now any ExecutionSuccess log from the payment's Safe in the reported
transaction marked the payment executed. So if the same Safe executed a
different payment, its receipt could mark this one executed (TM-35).
ExecutionSuccess and ExecutionFailure carry `(bytes32 txHash, uint256
payment)` in data, and word 0 is the safeTxHash. 21-34 made
`SignatureVerifier::safeTxHash()` public and proved it live (`0x805f…6222`
for Run 1b's payment, which is word 0 in `receipt-exec-success`).

## What was built

- `ReceiptVerifier::execution(network, tx_hash, safe_address, callable $safe_tx_hash)`.
  - The callable gives the expected safeTxHash, or NULL when it couldn't be
    read. It is called at most once, and only after the receipt shows
    status 0x1.
  - Only logs whose data word 0 equals that hash count (compared
    lowercase). Events for other hashes are skipped before the
    success/failure tally.
  - Status 0x1 with no matching event, or both events, is UNVERIFIED, not
    CONFIRMED. A NULL or malformed hash is UNVERIFIED.
- `ReceiptStatusUpdater::executionVerdict()` passes a closure that calls
  `SignatureVerifier::safeTxHash(network, safe_address, payment)`. The
  closure catches `RpcException`, `NotASafeException`, `MathException` and
  `\InvalidArgumentException`, logs a warning and returns NULL. So a failed
  read leaves the payment `pending` with its `blockchain_tx_hash` kept for a
  later re-check, and nothing reads owners.
- `receipt_status_updater` takes a fifth argument,
  `@safe_smart_accounts.signature_verifier`. There is no cycle: the
  signature verifier needs only the RPC client, SafeReader, the registry and
  the entity type manager. `ddev drush cr` rebuilt the container cleanly.

**Where the hash read sits:** after the receipt read and only on status
0x1. The order is `eth_getTransactionReceipt`, then `eth_call`
getTransactionHash, then (when confirmed) the forced snapshot read. A
pending (null), reverted (0x0) or unreadable receipt costs no extra call.
The "takes the expected safeTxHash" design became "takes a callable that
gives it", which is what makes the read lazy.

## Tests

RED first (`fcea8ab`): 10 failures in ReceiptVerifierTest (21 tests) and 3
in HappyPathEndpointsTest (31 tests), all assertion failures.

New cases (ReceiptVerifierTest, 15 → 21):
- `testExecutionSuccessForAnotherSafeTxHashIsNotConfirmed`: Run 1b's
  receipt with word 0 set to another hash is UNVERIFIED (built in the test
  from `receipt-exec-success`, no new fixture). The real receipt confirms,
  even with an uppercase expected hash.
- `testOtherPaymentsEventsAreIgnored`: an extra ExecutionFailure for another
  hash from the same Safe doesn't stop this payment's ExecutionSuccess.
- `testHashIsReadOnlyAfterASuccessfulReceipt`: null, 0x0 and a failed
  receipt read never call the hash callable. A NULL hash is UNVERIFIED.
- `testAnotherPaymentsExecutionLeavesThisOnePending`: end to end through
  the execute endpoint. The payment stays pending with the hash kept, and
  getTransactionHash goes to this Safe.
- `testHashReadFailureIsUnverified`: a failed hash read leaves the payment
  pending. A later re-check confirms it.

Updated 21-13 cases (8): `testRecheckExecution`,
`testConfirmedOwnerChangeFollowsChainNotCallData`,
`testConfirmedOwnerChangeAppliesChainState`,
`testConfirmedExecutionForcesChainReadInsideRefreshInterval`,
`testUnconfirmedExecutionDoesNotReadChainState` (ReceiptVerifierTest), and
`testExecuteTransactionMarksExecuted`,
`testExecuteTransactionExecutionFailureIsFailed`,
`testExecuteNullReceiptThenStatusRecheck` (HappyPathEndpointsTest). Each now
queues `gettxhash-run1`. The direct verifier cases pass the hash as a
closure.
- The hash comes from an eth_call, not from local hashing, so the canned
  answer matches the receipt's word 0 whatever the payment's stored fields
  are.
- The ReceiptVerifierTest payments keep their 21-13 fields: a Safe
  self-call (to the Safe, value 0). The four owner-change, forced-refresh
  and unconfirmed cases keep their `addOwnerWithThreshold(NEW_OWNER, 2)`
  call data.
- The HappyPath execute payment has Run 1b's fields (0.0001 ETH to
  `0x9f08…e123`, data `0x`, Call, nonce 0); before, it went to `SIGNER_2`.
  No assertion there depends on the recipient. `testExecuteTransactionMarksExecuted` also pins the
getTransactionHash call data to the README's `RUN1_TX_HASH_CALLDATA`.
`testActivePreVerifierRecordIsNeverReverified` is unchanged and passes.

## Deviations

1. **Two method-list assertions changed shape.** The new eth_call can't
   leave them as they were:
   - `testConfirmedExecutionForcesChainReadInsideRefreshInterval` now
     expects `eth_call` right after `eth_getTransactionReceipt`.
   - `testUnconfirmedExecutionDoesNotReadChainState` now expects
     `chainId, receipt, eth_call, receipt`. The failed half reads the hash
     (status 0x1 with ExecutionFailure); the pending half does not.
   - No other assertion was removed or loosened.
2. **The owner-change call data was swapped out at first, then restored
   (coordinator review).** The first version (`fcea8ab`) gave the
   owner-change payments Run 1b's fields with data `0x`. That would have
   stopped `testConfirmedOwnerChangeFollowsChainNotCallData` from guarding
   that decoded call data is never applied.
   - `3e635c9` restores the `addOwnerWithThreshold` call data
     on all four cases that had it. It also restores `addOwnerCallData()`,
     the 21-13 `safeWithPayment(string $data, …)` helper, and the original
     owner-change and NEW_OWNER docblocks.
   - `gettxhash-run1` stays queued.
   - The forced-refresh and unconfirmed docblocks keep one added sentence
     on where the hash read sits.
   - **Mutation proof:** I added code to `ReceiptStatusUpdater::applyExecution()`
     that applied the decoded call data after the forced read
     (`SafeConfigurationService::detectConfigurationChange()` and
     `applyConfigurationChange()`), then saved the Safe. ReceiptVerifierTest
     went red: `FAILURES! Tests: 21, Assertions: 426, Failures: 3.` The three
     failures were `testConfirmedOwnerChangeFollowsChainNotCallData` (signers
     gained `0x7099…79c8`), `testConfirmedOwnerChangeAppliesChainState` and
     `testConfirmedExecutionForcesChainReadInsideRefreshInterval`.
     I reverted it with `git checkout -- src/Service/ReceiptStatusUpdater.php`
     and never committed it.
3. **Fixture README** now names the derived "other safeTxHash" variant. It
   also says that `gettxhash-run1` is queued and matches whatever the stored
   fields are. No fixture was added or edited.

## Commits

- `repos/safe_smart_accounts`:
  - `fcea8ab` test: execution confirms only its own safeTxHash (TM-35, after 21-34)
  - `57169ed` fix: tie execution receipts to the payment's safeTxHash (TM-35, after 21-34)
  - `3e635c9` test: keep call-data-not-applied guard on owner changes (TM-35, after 21-34)
- fresh3: this note.

## Test counts

Copied from the runner (`bash scripts/run-phpunit.sh <path>`, one path per
call, slot check before each):

- RED `ReceiptVerifierTest.php`: `FAILURES! Tests: 21, Assertions: 398, Failures: 10.`
- RED `HappyPathEndpointsTest.php`: `FAILURES! Tests: 31, Assertions: 707, Failures: 3.`
- GREEN `ReceiptVerifierTest.php`: `OK (21 tests, 435 assertions)`
- GREEN `HappyPathEndpointsTest.php`: `OK (31 tests, 711 assertions)`
- Full `repos/safe_smart_accounts/tests`: `OK (448 tests, 5042 assertions)`
- `npx vitest run tests/web3`: 1 file, `Tests  6 passed (6)`
- After restoring the guard, `ReceiptVerifierTest.php`: `OK (21 tests, 435 assertions)`
- With the mutation applied, `ReceiptVerifierTest.php`: `FAILURES! Tests: 21, Assertions: 426, Failures: 3.`
- Full `repos/safe_smart_accounts/tests` after the restore: `OK (448 tests, 5042 assertions)`
