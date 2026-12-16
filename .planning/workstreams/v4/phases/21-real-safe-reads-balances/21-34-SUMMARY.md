---
phase: 21-real-safe-reads-balances
plan: 34
subsystem: safe_smart_accounts
status: complete
tags: [signatures, tm-34, tm-35, d-23, ecrecover, eth-call, abi-encoder, chain-02, chain-01, tdd, phpunit-kernel]

requires:
  - phase: 21-real-safe-reads-balances
    provides: "21-01: SafeKernelTestBase, HappyPathEndpointsTest; 21-04: EthRpcClient, AbiDecoder, AbiEncoder::call, Address; 21-05: NetworkRegistry::forAccount; 21-06: SafeReaderInterface::read; 21-38: Safe\\Selectors, the Rpc/Abi isolation guard; 21-13: fixed sign/execute 500 bodies, receipt-exec-success; 21-37: D-16 forced operation 0 on the entity"
provides:
  - "Service\\SignatureVerifier (service safe_smart_accounts.signature_verifier, args @safe_smart_accounts.eth_rpc_client, @safe_smart_accounts.safe_reader, @safe_smart_accounts.network_registry, @entity_type.manager): verify(safe, tx, signature, signer, caller): SafeState; safeTxHash(network, safe_address, tx): string; ECRECOVER_PRECOMPILE"
  - "Service\\SignatureRejectedException: NOT_CALLER, NOT_OWNER, BAD_SIGNATURE, NOT_DEPLOYED, NETWORK_UNKNOWN; getReason()"
  - "AbiEncoder::encode(types, values) and AbiEncoder::callWith(selector, types, values): address, uint8, uint256, bytes32, bytes (head/tail)"
  - "Safe\\Selectors::GET_TRANSACTION_HASH = 0xd8d11f78"
  - "Sign endpoint: verify() before addSignature(); 403 \"This approval can't be accepted.\", 400 \"This shared account isn't on the public record yet.\", 503 \"We couldn't check this approval right now.\"; threshold and can_execute from the chain's threshold"
  - "Fixtures: getcode/getowners/getthreshold/nonce/version/gettxhash/ecrecover-run1.json, captured live (read-only) from Run 1b's Safe"
  - "Kernel SignatureVerifierTest (14 tests); Unit AbiEncoderTest (15 tests); HappyPathEndpointsTest 30 -> 31 tests"
affects: [21-13, 21-20, 21-26, 21-30, 21-32, 21-35]

actuals:
  tokens: 18280      # chars/4 over git diff a0c1553..2e2c9f4 in repos/safe_smart_accounts (73122 chars, fixtures included)
  tasks: 3
  commits: 5         # MEASURED: git -C repos/safe_smart_accounts rev-list --count a0c1553..HEAD = 5; plus the fresh3 docs commit
plan_head_before: "repos/safe_smart_accounts a0c1553cdf814a72d8dbf8078e6548b4e668e4fb"
plan_head_after: "repos/safe_smart_accounts 2e2c9f4f5b8cce4412a2ef8b21271ee14f2bba33"

tech-stack:
  added: []
  patterns:
    - "The chain computes and checks: the Safe's own getTransactionHash gives the safeTxHash, the ecrecover precompile gives the signer, both through eth_call; PHP reimplements neither EIP-712 nor secp256k1"
    - "Bind before you read: the caller binding and the deployed check run before any RPC, so a misattributed approval costs nothing"
    - "A canned test asserts what was sent, not only what came back: the getTransactionHash and ecrecover request bodies are compared with the call data the live chain accepted"

key-files:
  created:
    - repos/safe_smart_accounts/src/Service/SignatureVerifier.php
    - repos/safe_smart_accounts/src/Service/SignatureRejectedException.php
    - repos/safe_smart_accounts/tests/src/Kernel/SignatureVerifierTest.php
    - repos/safe_smart_accounts/tests/src/Unit/Abi/AbiEncoderTest.php
    - repos/safe_smart_accounts/tests/fixtures/rpc/{getcode,getowners,getthreshold,nonce,version,gettxhash,ecrecover}-run1.json
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/tdd-red/21-34-task1-{happypath,encoder}-red.{json,xml} + -console.txt, 21-34-task2-first-run.xml + -console.txt (a passing first run, not RED evidence), 21-34-task2-mutation.txt
  modified:
    - repos/safe_smart_accounts/src/Abi/AbiEncoder.php
    - repos/safe_smart_accounts/src/Safe/Selectors.php
    - repos/safe_smart_accounts/safe_smart_accounts.services.yml
    - repos/safe_smart_accounts/src/Controller/SafeTransactionController.php
    - repos/safe_smart_accounts/tests/src/Kernel/HappyPathEndpointsTest.php
    - repos/safe_smart_accounts/tests/src/Unit/Abi/AbiDecoderTest.php
    - repos/safe_smart_accounts/tests/fixtures/rpc/README.md

key-decisions:
  - "Recovery, not checkNSignatures: ecrecover over the Safe-computed safeTxHash plus the chain owner list binds the approval to the caller and works the same on Safe 1.3.0 and 1.4.1 (D-33)"
  - "Pinned signed fields: to, value, data, operation, nonce from the stored payment; safeTxGas 0, baseGas 0, gasPrice 0, gasToken and refundReceiver the zero address (protocol-kit standardizeSafeTransactionData for a Safe >= 1.3.0 with gasPrice 0). A Safe below 1.3.0 would get an estimated safeTxGas the server can't reproduce; no such Safe is supported"
  - "The nonce and value are read the way getTransactionData hands them to the signing JS: an unset nonce is 0, and the value goes through BigInteger::of (the dev DB stores Run 1b's value as 1.0E+14)"
  - "v 27/28 recover from the safeTxHash; v 31/32 from keccak256('\\x19Ethereum Signed Message:\\n32' . hash) with v - 4; every other v (including 0 contract signatures and 1 approved hashes) is bad_signature"
  - "A precompile answer of '0x', a malformed answer or another address is bad_signature (fail closed). A getTransactionHash answer that isn't one word is NotASafeException(not_safe)"
  - "NotASafeException from SafeReader::read or safeTxHash maps to 503 like an RpcException (couldn't check right now), matching 21-13's lagging-node reading of getCode '0x'. network_unknown is 503 too, as the plan says"
  - "can_execute in the sign response is count(signatures) >= the chain threshold AND isNextExecutable(), so the nonce-order rule still holds"
  - "The ExecutionSuccess safeTxHash check in ReceiptVerifier was NOT wired in this plan (outside its files and truths); see Carried must"

patterns-established:
  - "Refusal reasons are typed (SignatureRejectedException::getReason()) and go to the log; the body is one of three fixed strings"

requirements-completed: []

coverage:
  - id: D1
    description: "Run 1b's real approval verifies end to end through the sign endpoint on its live-captured answers: 200 with exactly the 21-01 keys, stored, chain threshold, can_execute TRUE; getTransactionHash goes to the Safe with the README call data, then ecrecover to the precompile with hash, v, r, s; only eth_chainId, eth_getCode and eth_call are sent"
    requirement: CHAIN-02
    verification:
      - kind: integration
        ref: "HappyPathEndpointsTest#testSignTransactionVerifiesRun1Approval, #testSignRequestContractAfterVerification"
        status: pass
      - kind: other
        ref: "Live, read-only: getTransactionHash on Safe 0x3E85…F142 returned 0x805f22f7…a56e6222 (= ExecutionSuccess word 0 in receipt-exec-success) and ecrecover returned 0x9f08…e123 (= the stored signer)"
        status: pass
    human_judgment: false
  - id: D2
    description: "not_caller (no RPC), unlinked caller, chain non-owner (listed in Drupal, not on the chain), other recovered address, '0x' recovery, v 29 before the precompile, EIP-191 digest for v 31 and 32, pending Safe (no RPC, 400), unknown network (no RPC, 503), RPC down (RpcTransportException; 503), fixed bodies with no detail, nothing stored on any refusal; chain threshold wins over Drupal's"
    requirement: CHAIN-02
    verification:
      - kind: integration
        ref: "bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests/src/Kernel/SignatureVerifierTest.php -> OK (14 tests, 412 assertions)"
        status: pass
      - kind: other
        ref: "tdd-red/21-34-task2-mutation.txt: six mutations of SignatureVerifier, each fails its cases"
        status: pass
    human_judgment: false
  - id: D3
    description: "AbiEncoder: GET_TRANSACTION_HASH = keccak selector; head/tail layout with empty bytes; 33-byte bytes pads to two words; uint8 and bytes32 single words; Run 1b's fields encode to the README call data; nine out-of-type values refused"
    requirement: CHAIN-02
    verification:
      - kind: unit
        ref: "bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests/src/Unit/Abi/AbiEncoderTest.php -> OK (15 tests, 20 assertions)"
        status: pass
    human_judgment: false

duration: 80min
completed: 2026-11-06
---

# Phase 21 Plan 34: Server-side approval check against the chain Summary

**The sign endpoint now stores an approval only after the chain confirms it. The posted signer must be the caller's own linked address and an owner of the Safe on the chain right now. The Safe computes the payment's safeTxHash itself (eth_call getTransactionHash), and the ecrecover precompile, also through eth_call, must recover that same signer from the signature. Every call is a read; PHP holds no key and sends nothing. This closes TM-34 and the sign half of TM-35 (D-23).**

## Performance

- **Started:** 2026-11-06T13:22:02Z (ledger base a0c1553, the orchestrator's guard commit above 21-37)
- **Duration:** about 80 min, including the full-suite runs
- **Tasks:** 3 (Task 1 tracer, TDD; Task 2 auto, TDD; Task 3 auto)
- **Files:** safe_smart_accounts 18 (11 created, 7 modified); fresh3: this summary and the tdd-red files

## Accomplishments

- **SignatureVerifier** (`safe_smart_accounts.signature_verifier`) checks, in order, stopping at the first failure:
  1. caller binding: the caller's `field_ethereum_address` is set and `Address::equals` the posted signer, else `not_caller`. No RPC yet.
  2. the Safe is `active` with an address, else `not_deployed`. No RPC.
  3. `NetworkRegistry::forAccount`, NULL gives `network_unknown`.
  4. `SafeReader::read` (eth_getCode plus four eth_call). The signer must be among the chain's owners, never Drupal's SafeConfiguration list, else `not_owner`.
  5. `safeTxHash()`: eth_call `getTransactionHash` on the Safe over the stored payment's fields.
  6. v from the last byte: 27/28 use the safeTxHash; 31/32 use the EIP-191 hash with v minus 4; anything else is `bad_signature`.
  7. eth_call to the ecrecover precompile with digest, v, r, s. `"0x"` is checked before decoding. Any answer other than one word holding the signer is `bad_signature`.
  It returns the fresh `SafeState`.
- **Sign endpoint:** `verify()` runs after the format checks and before `addSignature()`.
  - `not_caller`, `not_owner`, `bad_signature` give 403 "This approval can't be accepted."
  - `not_deployed` gives 400 "This shared account isn't on the public record yet."
  - `network_unknown`, any `RpcException`, and `NotASafeException` give 503 "We couldn't check this approval right now."
  - The reason and exception class go to the safe_smart_accounts log, never the body. On success the keys are unchanged; `threshold` is the chain's, and `can_execute` is counted against the same chain threshold (plus `isNextExecutable()`).
- **AbiEncoder::encode / callWith:** address, uint8, uint256 (through BigInteger), bytes32 and dynamic bytes, in the standard head/tail layout. `src/Abi` still references no Drupal or Safe code (RpcLayerIsolationTest green). `Safe\Selectors::GET_TRANSACTION_HASH` = `0xd8d11f78`, added to AbiDecoderTest's selector-coverage guard.

## Pinned signed fields (Task 1 step 1)

- `js/transaction-manager.js` calls `protocolKit.createTransaction({transactions: [{to, value, data, operation}], options: {nonce}})`, then `protocolKit.signTransaction(safeTx)`.
- protocol-kit's `standardizeSafeTransactionData` (libraries/safe-sdk/protocol-kit.bundle.js) fills `baseGas: "0"`, `gasPrice: "0"`, `gasToken: ZERO_ADDRESS` and `refundReceiver: ZERO_ADDRESS`. It sets `safeTxGas: "0"` when the Safe has `SAFE_TX_GAS_OPTIONAL` (">=1.3.0") and gasPrice is "0". Only below 1.3.0 does it estimate safeTxGas, and no such Safe is supported (CanonicalDeployments has 1.3.0 and 1.4.1). **So: safeTxGas 0, baseGas 0, gasPrice 0, gasToken 0x0…0, refundReceiver 0x0…0.**
- Proven live, read-only, on Run 1b's payment (safe_transaction 2 on Safe `0x3E852dEF104033D32EB20f45e0A82B76a37BF142`, Safe 1.3.0 L2):
  - `getTransactionHash` returned `0x805f22f7a5fcde5d1572e86d945b5871b9920b16d81b8480f6e6d235a56e6222`.
  - That equals word 0 of the ExecutionSuccess log in `receipt-exec-success.json`, the hash the Safe computed when it executed this payment. The same receipt's SafeMultiSigTransaction log shows the ten fields as executed: operation 0, safeTxGas 0, baseGas 0, gasPrice 0, gasToken and refundReceiver zero, nonce 0.
  - **The ecrecover precompile returned `0x9f082e184259d2f7089df5ced36679bb88bfe123`, which equals Run 1b's stored signer.** The stored signature has v 27 (typed data), so the digest was the safeTxHash itself.
- The capture was one `ddev drush php:script`: the real `EthRpcClient` and `SafeReader` on a Guzzle client with a history middleware and a NullLogger, entities loaded but never saved. Each response body was saved byte for byte. Host, methods, the full calldata and the date are in `tests/fixtures/rpc/README.md`.

## Carried must: ExecutionSuccess safeTxHash check in ReceiptVerifier

**Not wired in this plan. Reported instead, per the orchestrator's instruction.** Reasons:
- `ReceiptVerifier.php`, `ReceiptStatusUpdater.php` and `ReceiptVerifierTest.php` are not in this plan's `files_modified`. All six must_have truths are about the sign endpoint, so the check is outside both.
- It changes 21-13's pinned behaviour. Every execute would make one more eth_call, which changes the queued fixture sequence in about nine 21-13 cases: ReceiptVerifierTest's execution, recheck and owner-change cases, plus three HappyPathEndpointsTest execute and status cases.

What this plan provides for it: `SignatureVerifier::safeTxHash(network, safe_address, tx)` is public and proven live.

Concrete follow-up:
1. `ReceiptVerifier::execution(network, tx_hash, safe_address, string $safe_tx_hash)`: an ExecutionSuccess or ExecutionFailure log counts only when its data word 0 equals `$safe_tx_hash`. A matching event for another hash gives UNVERIFIED.
2. `ReceiptStatusUpdater::executionVerdict()` computes the hash with `SignatureVerifier::safeTxHash()`. A failed read gives UNVERIFIED. Preferably compute it only once the receipt has status 0x1, so a pending receipt costs no extra call. This needs `@safe_smart_accounts.signature_verifier` injected into `receipt_status_updater`.
3. Tests: one case where an ExecutionSuccess with a different safeTxHash is not confirmed for this payment, built in the test from receipt-exec-success. Also re-queue `gettxhash-run1` in the 21-13 execute cases and give their payments Run 1b's fields, so the canned hash stays truthful.

Run 1b's receipt-exec-success already carries the matching word (`0x805f…6222`), so the confirmed cases stay green with `gettxhash-run1` queued.

## Task Commits

repos/safe_smart_accounts (branch 21-real-reads), not pushed:
1. **Task 1 RED:** `7b39401` test: sign verifies the approval against the chain (TM-34, 21-34)
2. **Task 1 GREEN:** `6ac9dcc` feat: verify approvals against the chain before storing them (TM-34, TM-35, D-23, 21-34)
3. **Task 2 RED (tests):** `1a91df7` test: refused approvals (TM-34, TM-35, 21-34)
4. **Task 2 GREEN:** `063fad3` fix: refuse forged and misattributed approvals (TM-34, TM-35, 21-34)
5. **Task 3:** `2e2c9f4` test: pin the sign request contract after verification (D-01a, 21-34)

fresh3 (main): the docs commit for this SUMMARY and the tdd-red files.

## TDD Gate Compliance

| Task | RED | Why it failed | GREEN |
|------|-----|---------------|-------|
| 1 (`7b39401`) | HappyPath `Tests: 30, Assertions: 635, Errors: 2`; AbiEncoderTest `Tests: 3, Assertions: 0, Errors: 3` | No SignatureVerifier service. The Run 1 fixtures weren't captured yet. No `encode()`/`callWith()` and no `GET_TRANSACTION_HASH`. The 28 earlier HappyPath cases passed | HappyPath `OK (30 tests, 671 assertions)`; AbiEncoderTest `OK (3 tests, 4 assertions)` |
| 2 (`1a91df7`) | **Not observed:** SignatureVerifierTest `OK (14 tests, 412 assertions)` and AbiEncoderTest `OK (15 tests, 20 assertions)` on first run | Task 1's action step 5 had already implemented the full verify order, so nothing failed. Instead, six mutations of SignatureVerifier each fail their cases (`tdd-red/21-34-task2-mutation.txt`): no caller binding, no owner check, any v accepted, no EIP-191 prefix, recovered address not compared, not_deployed skipped | `063fad3` changes no behaviour: reason names in the docblock (the acceptance grep for `not_caller`) and phpcs |

- No Task 2 RED `.json` record exists, because no RED was observed. `tdd-red/21-34-task2-first-run.xml` and `-console.txt` hold that passing first run.
- Both Task 1 records give `RED_EVIDENCE_OK` (`target_test_failed`) from `gsd-tools check tdd-red-evidence`: `tdd-red/21-34-task1-happypath-red.json` and `-task1-encoder-red.json`.
- **Tracer gate (Task 1):** there is no `gate` attribute, auto mode is off, human_verify_mode is end-of-phase, and the verify is automated only. It was re-run on the committed tree after `6ac9dcc` (`OK (30 tests, 671 assertions)`) before Task 2. Then `ddev drush cr`, and `/user/login` returned 200.

## Deviations from Plan

1. **[Rule 3, blocking] AbiDecoderTest gains GET_TRANSACTION_HASH.** The file isn't in the plan's list. Its selector-coverage guard requires every `Safe\Selectors` constant to be listed with its signature, as the orchestrator noted. Commit `7b39401`.
2. **[Plan vs code] SignatureVerifier takes `@entity_type.manager` as a fourth argument.** It needs it to load the caller's `field_ethereum_address` from an `AccountInterface`. This is the same kind of addition as 21-13's logger argument.
3. **[Plan vs code] Two existing HappyPath cases changed, on purpose (D-01a):**
   - `testSignTransactionAddsSignature` used a format-only signature on a Safe whose network isn't in the registry. It is replaced by `testSignTransactionVerifiesRun1Approval`, which keeps every old assertion (21-01 keys, stored entry keys, checksummed signer lowercased).
   - `testSignAndExecuteErrorBodiesAreFixed` now mocks `safe_smart_accounts.signature_verifier`, so its storage failure is still reached after the check.
4. **[Plan vs code] NotASafeException maps to 503.** The plan names RpcException for 503 but doesn't map NotASafeException (from `SafeReader::read`, or a getTransactionHash answer that isn't one word). It is treated as "couldn't check right now" and logged with its class.
5. **[Plan wording] Task 2 had no failing RED** (see TDD Gate Compliance). Mutation evidence stands in for it, and the "fix" commit carries no behaviour change.
6. **[Small addition] Tests beyond the list:**
   - SignatureVerifierTest has 14 (plan: at least 9): the unknown network, a chain threshold that differs from Drupal's, `safeTxHash()` on the dev DB's `1.0E+14` value form, and both v 31 and 32.
   - AbiEncoderTest has 15 (plan: at least 5), nine of them out-of-type refusals.
7. **[Carried must not done]** The ReceiptVerifier safeTxHash check is reported, not wired (see Carried must).

No must_have was weakened.

## Residuals (not changed here)

- **addSignature still checks Drupal's signer list.** `SafeTransactionService::addSignature()` calls `isValidSigner()` against SafeConfiguration *after* the chain check. An on-chain owner whom Drupal's list doesn't have yet (before a snapshot refresh syncs it, 21-09) passes verification and then gets 500 "Failed to add signature". This fails closed. Removing that second gate is a SafeTransactionService change, outside this plan's files.
- **The status field follows the local threshold.** `addSignature` sets `pending` from `canExecute()`, which reads the local threshold. The sign response's `threshold` and `can_execute` are the chain's. The execute endpoint's 400 below-threshold check is still local (21-01 pinned). In practice 21-09's chain-wins refresh keeps the two equal.
- **Contract owners can't approve here.** A Safe owner that is itself a contract (a nested Safe, EIP-1271, v 0) or an approved hash (v 1) is `bad_signature`. The kept JS flow only produces v 27/28/31/32.
- **Kept-flow precondition (21-30 Run 2):** an approver's site account must carry the wallet they sign with (`field_ethereum_address`, set by SIWE login with that wallet). Otherwise the sign is refused as not_caller (403).

## Steps skipped under the orchestrator's rule 3

- `state.advance-plan`, `state.update-progress`, `state.record-metric`, `state.add-decision` (one per key decision), `state.record-session`: not run. STATE.md was not touched.
- `requirements.mark-complete CHAIN-02 CHAIN-01`: not run.
- `roadmap update-plan-progress 21` **was** run, because ROADMAP.md had no other uncommitted hunk. It checked 21-34 under Wave 12 and moved the Phase 21 row from `17/46` to `18/46`. Only that hunk is committed.

## Dev site (fresh3.ddev.site)

- Read-only: one `SELECT` on safe_transaction and safe_account (precondition), the one `drush php:script` capture above (entity loads plus eth_* reads, NullLogger), and `ddev drush cr` after Task 1 GREEN. `/user/login` returned 200.
- A read-only `ddev drush php:eval` after the rebuild: `\Drupal::hasService('safe_smart_accounts.signature_verifier')` is `TRUE`, the service is `Drupal\safe_smart_accounts\Service\SignatureVerifier`, and `SafeTransactionController::create()` builds from the live container.
- No module enabled or uninstalled, no config imported or set, no entity saved, no entity-definition update. The temporary script `/tmp/capture2134.php` in the web container was deleted.

## Threat surface

There is no new route or permission. The new outbound traffic is read-only eth_call (getTransactionHash on the Safe, ecrecover at address 1) plus SafeReader's reads, through the existing EthRpcClient and its allowed methods. No signing or sending method and no key reference exists in SignatureVerifier (the plan's grep is clean).
- **T-21-83:** the not_caller and bad_signature cases.
- **T-21-84:** recovery over the Safe-computed hash, with nothing stored on any refusal.
- **T-21-85:** owners from SafeReader::read, and a case where Drupal lists a signer the chain doesn't.
- **T-21-86:** 503 on an RPC failure, never an accept.

## Known Stubs

None.

## Verification

Every PHPUnit call ran after the 21-VALIDATION slot check, one path per call.

| Check | Result |
|-------|--------|
| `bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests/src/Kernel/HappyPathEndpointsTest.php` | OK (31 tests, 704 assertions) |
| `bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests/src/Kernel/SignatureVerifierTest.php` | OK (14 tests, 412 assertions) |
| `bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests/src/Unit/Abi/AbiEncoderTest.php` | OK (15 tests, 20 assertions) |
| `bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests/src/Unit/Abi/AbiDecoderTest.php` | OK (45 tests, 115 assertions) |
| `bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests/src/Unit/Rpc/RpcLayerIsolationTest.php` | OK (16 tests, 22 assertions) (D-30 isolation green) |
| `PHPUNIT_IGNORE_CONTRIB_DEPRECATIONS=1 bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests` (full suite, final tree 2e2c9f4) | OK (443 tests, 4913 assertions), exit 0, 06:55. That is 21-37's 412, plus the orchestrator's guard test, 14 SignatureVerifierTest, 15 AbiEncoderTest and 1 net HappyPath case |
| `PHPUNIT_IGNORE_CONTRIB_DEPRECATIONS=1 bash scripts/run-phpunit.sh repos/group_treasury/tests` (untouched; run because Task 3's verify names it) | OK (40 tests, 929 assertions), exit 0 |
| `npx vitest run tests/web3` (D-01 kept flows; no JS changed) | 1 file, 6 tests passed |
| `bash scripts/ci/check-web3-gates.sh` | clean (html/modules/custom) |
| `grep -c "signature_verifier" src/Controller/SafeTransactionController.php` | 1; and `gettxhash-run1.json`, `ecrecover-run1.json` are non-empty |
| `! grep -nE "['\"](eth_sign\|eth_send\|personal_)[A-Za-z_]*['\"]\|privateKey\|private_key" src/Service/SignatureVerifier.php` | no lines |
| `grep -c "not_caller" src/Service/SignatureVerifier.php` | 1 |
| `ddev drush cr` then `curl -sk -o /dev/null -w '%{http_code}' https://fresh3.ddev.site/user/login` | 200 |
| phpcs (Drupal, DrupalPractice) on the new and changed code | Clean. Older hits are unchanged: in SafeTransactionController an unused `use`, an 81-character line and no newline at the end of the file (as 21-13 recorded) |

## Self-Check: PASSED

- FOUND (16 files): SignatureVerifier.php, SignatureRejectedException.php, SignatureVerifierTest.php, AbiEncoderTest.php, the seven `*-run1.json` fixtures, the four task1 tdd-red records (json, xml), and 21-34-task2-mutation.txt
- FOUND in ssa 21-real-reads (merge-base --is-ancestor): 7b39401, 6ac9dcc, 1a91df7, 063fad3, 2e2c9f4. The working tree is clean
- repos/group_treasury untouched (HEAD 1590274, clean); repos/siwe_login untouched (clean); docs/security/THREAT-MODEL.md and .planning/workstreams/v4/STATE.md untouched
- Artifacts: SignatureVerifier.php contains `getTransactionHash`; SignatureVerifierTest.php contains `not_caller`; the controller references `signature_verifier`
