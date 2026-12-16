---
phase: 25-group-governance-snapshot-zodiac-hats
plan: 14
subsystem: safe-smart-accounts-shared
status: complete
tags: [safe_smart_accounts, abi, receipts, eip-1271, safe-message, d-12, d-22, r1, r2, r3]
requires:
  - phase: 21-real-safe-reads-balances
    provides: AbiEncoder, ReceiptVerifier, SignatureVerifier, Safe\Selectors and the canned-RPC kernel base, on origin/21-real-reads 4a3ee3f (the code drupal.org ships as 1.0.0-alpha1)
  - phase: 25-group-governance-snapshot-zodiac-hats
    provides: 25-02 vectors (tests/governance/vectors/abi.json, reality.json, safe-message.json)
provides:
  - safe_smart_accounts branch 25-governance-requests (local only), cut from origin/21-real-reads 4a3ee3f
  - "R1: AbiEncoder types bool, uint32, uint64, string, bytes32[], uint256[], address[] (encode() and callWith())"
  - "R2: ReceiptVerifier::event(SafeNetworkInterface $network, string $tx_hash, string $emitter, string $topic0, ?string $topic1 = NULL): string"
  - "R3: SignatureVerifier::verifySafeMessage(SafeAccountInterface $safe, string $message_hash, string $signature, string $signer, AccountInterface $caller): SafeState and ::safeMessageHash(SafeNetworkInterface $network, string $safe_address, string $message_hash): string"
  - Safe\Selectors::EXECUTION_FROM_MODULE_SUCCESS_TOPIC, EXECUTION_FROM_MODULE_FAILURE_TOPIC, GET_MESSAGE_HASH
  - tests/fixtures/abi-r1.json (byte-for-byte copy of fresh3 tests/governance/vectors/abi.json)
affects: [25-16 codecs (AbiEncoder::callWith with the R1 types), 25-18 setup approvals and relayer registration (verifySafeMessage), 25-24 execution pipeline ("Carried out" through event()), the SSA alpha2 release]
tech-stack:
  added: []
  patterns:
    - dynamic ABI values (bytes, string, T[]) share one head/tail loop; arrays are limited to one-word static element types
    - a generic receipt event check that never treats a missing event as a disproof (UNVERIFIED), leaving the "no" to an explicit failure-event query
    - the Safe computes every hash it will check (getTransactionHash, getMessageHash); PHP only recovers through the ecrecover precompile
    - the caller, deployment, network and owner checks and the recovery step are private helpers shared by verify() and verifySafeMessage()
key-files:
  created:
    - repos/safe_smart_accounts/tests/fixtures/abi-r1.json
  modified:
    - repos/safe_smart_accounts/src/Abi/AbiEncoder.php
    - repos/safe_smart_accounts/src/Safe/Selectors.php
    - repos/safe_smart_accounts/src/Service/ReceiptVerifier.php
    - repos/safe_smart_accounts/src/Service/SignatureVerifier.php
    - repos/safe_smart_accounts/tests/src/Unit/Abi/AbiEncoderTest.php
    - repos/safe_smart_accounts/tests/src/Unit/Abi/AbiDecoderTest.php
    - repos/safe_smart_accounts/tests/src/Kernel/ReceiptVerifierTest.php
    - repos/safe_smart_accounts/tests/src/Kernel/SignatureVerifierTest.php
    - html/modules/contrib/safe_smart_accounts (gitignored lane symlink to ../../../repos/safe_smart_accounts; the alpha1 dist copy moved to repos/.dist-alpha1/safe_smart_accounts)
decisions:
  - "The branch 25-governance-requests is cut from origin/21-real-reads 4a3ee3f, the commit Phase 21 ended on, not from the checked-out 1.0.x 9cb8e81, which lacks SafeNetwork, NetworkRegistry and ReceiptVerifier::execution(). The alpha1 dist copy the lane had installed is 4a3ee3f plus packaging lines."
  - "event() returns UNVERIFIED, with a notice, for a status 0x1 receipt without the exact log. A generic check can't tell a disproof from another transaction, and FAILED is terminal for ReceiptStatusUpdater. A caller that needs a 'no' asks for the failure event (EXECUTION_FROM_MODULE_FAILURE_TOPIC) the same way; that case is tested as CONFIRMED."
  - "event() takes topic1 as a 32-byte topic word (an indexed address is left-padded by the caller). An address-length topic1 is refused, not padded."
  - "AbiEncoder refuses a string that isn't valid UTF-8, a bool that isn't TRUE or FALSE, an array that isn't a list, and arrays of dynamic types, nested arrays and fixed-size arrays."
  - "verifySafeMessage() refuses a malformed message hash with InvalidArgumentException before any check; a getMessageHash answer that isn't one word (a Safe without the compatibility fallback handler) is NotASafeException, as safeTxHash() does."
requirements-completed: [GOV-01, GOV-02, GOV-04]
metrics:
  duration: about 50 min (2026-11-08 09:55 to 10:45 UTC)
  completed: 2026-11-08
actuals:
  tokens: 13000
  tasks: 3
  commits: 0
plan_head_before: ead424a3d66d4ef7b05a87746aac74954bbc9378
plan_head_after: ead424a3d66d4ef7b05a87746aac74954bbc9378
module_commits: 6
module_head_before: 4a3ee3f7b78e993d5d162873be82df450c57e555
module_head_after: a205339edadbc4c55eb934967e3b2185ff9d298f
---

# Phase 25 Plan 14: R1 to R3 in safe_smart_accounts Summary

The shared Safe module can now encode every governance call (string, bool, uint32, uint64 and the three dynamic arrays, checked against the 25-02 vectors and the Reality addProposal call), prove from a receipt that a given contract emitted a given event (a Zodiac module execution), and check an owner's signature over a SafeMessage hash that the Safe itself computes. All three are additions on a new local branch, `25-governance-requests`, and the full SSA suite passes.

## Where the work landed

- **Checkout:** `repos/safe_smart_accounts`, a git clone of `/home/dev/hub/safe_smart_accounts.git`. Before the switch it was on `1.0.x` at `9cb8e81` with a clean tree.
- **Branch:** `git switch -c 25-governance-requests origin/21-real-reads` (base `4a3ee3f`). The plan's action says to switch from the current HEAD, but the must-have says the branch is cut "from the commit Phase 21 ended on". `1.0.x` has none of the classes the plan's interfaces name, and `origin/21-real-reads` is 208 commits ahead of it. The lane's installed copy, which matches drupal.org's 1.0.0-alpha1 in `composer.lock`, is `4a3ee3f` plus packaging lines (checked with `git archive` and `diff -rq`).
- **Test wiring:** `scripts/run-phpunit.sh` autoloads the module from `html/modules/contrib`, so the composer-installed copy there was moved to `repos/.dist-alpha1/safe_smart_accounts` (outside `html/`, gitignored), and `html/modules/contrib/safe_smart_accounts` is now a symlink to `../../../repos/safe_smart_accounts`. This is the Phase 21 pattern (21-40) and the 25-11 `safe_governance` pattern. Every run used `DDEV_NETWORK=ddev-fresh3-p25_default` and `DDEV_WEBSERVER_IMAGE=ddev/ddev-webserver:v1.25.4-fresh3-p25-built`.

## What was built

**Task 1, R1 (tracer; RED 6c0aea3, GREEN e2ba259).**
- `tests/fixtures/abi-r1.json` is a byte-for-byte copy of fresh3's `tests/governance/vectors/abi.json` (from 25-02 commit 6a8e457).
- `AbiEncoderTest::testSharedVectorsEncode` runs all 19 cases through `callWith()` and also checks each case's selector against keccak256 of its signature.
- `testRealityAddProposalCalldata` encodes `addProposal(string, bytes32[])` with reality.json's selector `0x8dcd2661`, proposal id and transaction hash. The proposal id is a Solidity string, so its 66 ASCII characters are encoded.
- `encode()` now treats `bytes`, `string` and `T[]` as dynamic values in the same head/tail loop:
  - `bool` is TRUE or FALSE only;
  - `uint32` and `uint64` are range-checked words;
  - `string` must be UTF-8 and is encoded as its bytes;
  - `bytes32[]`, `uint256[]` and `address[]` must be lists.

  The class docblock lists the supported types.
- 16 new refusal cases: 2^32, 2^64, a negative uint64, 1, 'true' and NULL as a bool, an int as a string, non-UTF-8 text, a scalar as an array, an array with keys, a bad element, a float-string element, `string[]`, `bytes[]`, `uint256[][]` and `uint256[2]`.
- **Tracer gate:** after GREEN, the Task 1 verify chain was re-run end to end. The Unit suite passed 231 tests, `cmp` matched, and the branch check passed. Only then did Task 2 start.

**Task 2, R2 (RED 749890c, GREEN 750e97a).**
- `Selectors::EXECUTION_FROM_MODULE_SUCCESS_TOPIC` `0x6895c136…becb8` and `EXECUTION_FROM_MODULE_FAILURE_TOPIC` `0xacd2c870…bd375`. Both were computed with viem and are checked against kornrunner Keccak in `ReceiptVerifierTest` and in `AbiDecoderTest`'s exhaustive constant list.
- `ReceiptVerifier::event()` validates the hash, emitter and topics, then reads the receipt through the existing `receipt()` (same PENDING, UNVERIFIED and logging rules).
  - Status other than 0x1 is FAILED.
  - Any log from the emitter with topic0 (and topic1 when given) is CONFIRMED.
  - Otherwise it is UNVERIFIED, with a notice naming the transaction, network, topic, emitter and topic1.
  - It saves nothing.
- The test receipts are derived in code from Run 1b's captured `receipt-exec-success`, as the test class requires. The ExecutionFromModuleSuccess log from Run 1b's Safe, with reality.json's predicted module as topic1, is placed first, second of three and last.
  - The near misses all stay UNVERIFIED: another emitter, the failure topic, another module, the topic moved into data, and a log with no topic1.
  - Status 0x0 (in code and the captured `receipt-reverted`) is FAILED.
  - A null receipt is PENDING.
  - A connect failure, a malformed receipt and another transaction's receipt are UNVERIFIED.
  - Five malformed-argument cases are refused before any RPC.

**Task 3, R3 (RED 1e0811a, GREEN a205339).**
- `Selectors::GET_MESSAGE_HASH` `0x0a1028c4`, `getMessageHash(bytes)`, is also checked in `AbiDecoderTest`.
- `safeMessageHash()` makes an `eth_call` of `getMessageHash(bytes)` on the Safe; its compatibility fallback handler computes the SafeMessage hash. A malformed answer is `NotASafeException`. No EIP-712 domain hashing happens in PHP.
- `verifySafeMessage()` uses two private helpers that it shares with `verify()`:
  - `ownerOnChain()` makes the not_caller, not_deployed and network_unknown checks, then reads the owners from the chain for the not_owner check;
  - `assertRecovers()` makes the signature format and v 27/28 or 31/32 checks, then calls the ecrecover precompile and compares the recovered address (bad_signature).

  `verify()`'s order, RPC calls and reasons are unchanged; its existing 14 tests pass unmodified.
- The tests use the vector Safe, owners and signatures from `safe-message.json`:
  - The canned getOwners answer lists the two vector owners.
  - getMessageHash returns the vector's `safeMessageDigest`.
  - The test asserts the exact getMessageHash call data and the precompile input (digest, v, r, s).
  - Both owner signatures verify for a caller linked to that owner. The v 31 form recovers over the EIP-191 digest.
  - These are refused with verify()'s reasons, and an entity snapshot shows each refusal stored nothing:
    - an owner's signature posted by another caller (not_caller, no RPC);
    - a non-owner (not_owner, no hash or recovery call);
    - v 29, a short signature, the other owner's signature, and the precompile's empty answer (bad_signature);
    - a pending Safe and an unknown network.
  - These raise exceptions instead: an unreadable hash is NotASafe, an RPC failure propagates, and a malformed message hash is InvalidArgumentException before any RPC.

## Commits

| Repo and branch | Commit | What |
|---|---|---|
| safe_smart_accounts `25-governance-requests` | 6c0aea3 | test: R1 ABI types (25-14) |
| safe_smart_accounts `25-governance-requests` | e2ba259 | feat: AbiEncoder string, bool, uint32, uint64 and arrays (R1, D-22) |
| safe_smart_accounts `25-governance-requests` | 749890c | test: receipt check for an event from an address, failing first (R2, 25-14) |
| safe_smart_accounts `25-governance-requests` | 750e97a | feat: receipt check for an event from an address (R2, D-22) |
| safe_smart_accounts `25-governance-requests` | 1e0811a | test: SafeMessage owner signatures, failing first (R3, 25-14) |
| safe_smart_accounts `25-governance-requests` | a205339 | feat: SafeMessage owner signatures (R3, D-22) |
| fresh3 `main` | next commit | docs(25-14): this summary, the ROADMAP tick and the resume-table row |

`commits: 0` is the measured fresh3 count (`plan_head_before` equals `plan_head_after`, `ead424a`): in fresh3 this plan is docs-only, and its one commit is the docs commit. `module_commits: 6` is measured in the module repo with `git -C repos/safe_smart_accounts rev-list --count 4a3ee3f..25-governance-requests`. Nothing was pushed: `25-governance-requests` exists only in the lane clone.

## Verification run

- Baseline before any edit, with the symlink in place: the SSA Unit suite passed 193 tests, and `ReceiptVerifierTest` with `SignatureVerifierTest` passed 46.
- The RED runs failed for the intended reasons:
  - Task 1: 22 errors, "Unsupported ABI type".
  - Task 2: 14 errors, undefined constant and undefined `event()`.
  - Task 3: 8 errors and 2 failures, undefined `verifySafeMessage()`, plus 1 failure in the exhaustive selector list.
- Task 1 verify: `run-phpunit.sh repos/safe_smart_accounts/tests/src/Unit` passed 231 tests and 585 assertions. `cmp` of the fixture and the vector matched, and the branch is `25-governance-requests`.
- Task 2 verify: `ReceiptVerifierTest` passed 50 tests and 981 assertions. The Unit suite passed 231 tests and 587 assertions.
- Task 3 verify: `run-phpunit.sh repos/safe_smart_accounts/tests` passed 788 tests and 11625 assertions in 11:35, exit 0. It was re-run on the committed tree after the last docblock and line-wrap edits: OK, 788 tests and 11625 assertions in 13:39, exit 0.
- Acceptance criteria:
  - `git -C repos/safe_smart_accounts diff --stat 4a3ee3f..HEAD -- src/Controller src/Form js` is empty, so no kept flow was touched.
  - `event()` contains no `save()` or `set()`.
  - `safeMessageHash()` reads the hash with `eth_call` and has no Keccak call.
  - The branch-wide diff touches only the three classes, Selectors and tests.
- phpcs (Drupal, DrupalPractice) reports nothing new on the changed files. Three errors are pre-existing at `4a3ee3f`, in lines this plan didn't touch: the `testHashIsReadOnlyAfterASuccessfulReceipt` method name and two array closing parentheses in `AbiDecoderTest`.
- phpstan level 6 on the four changed classes reports no new errors. The four it reports are pre-existing at the base: iterable value types on `callWith()`/`encode()` `$values`, `receipt()` and `hasProxyCreation()`. The new `ownerOnChain()` return type is an array shape.

## Deviations from Plan

**1. [Precondition override, orchestrator ruling] Phase 21 isn't ticked in ROADMAP.** Task 1's precondition `grep -qE '^- \[x\] \*\*Phase 21' .planning/workstreams/v4/ROADMAP.md` fails; Phase 21 is still unticked. The orchestrator ruled on it in 25-ORCH-INBOX.md, entry "2026-11-08: 25-14: the Phase 21 precondition fails as written":

> Answer (orchestrator, 2026-11-08; relayed in the pane, the file had no answer yet when read): (a). Run 25-14 after 25-11 and record the override in its SUMMARY.

Option (a) of that entry reads: "The brief's ruling satisfies the precondition. 25-14 runs after 25-11, with the override recorded in its SUMMARY." The brief it refers to said "R1-R5 preconditions met (alpha1 locked on hub main 3c2dc23)". The precondition was checked read-only and found unmet, and the work ran under this ruling.

**2. [Rule 3 - Blocking] Branch base.** The branch was cut from `origin/21-real-reads` `4a3ee3f`, not from the checked-out `1.0.x` `9cb8e81` (see "Where the work landed").

**3. [Rule 3 - Blocking] The lane's installed SSA was swapped for a symlink.** Without it, the tests would have loaded the untouched alpha1 copy, and GREEN could never pass. The alpha1 copy is kept at `repos/.dist-alpha1/safe_smart_accounts`. `composer.lock` and `vendor/composer/installed.json` still name 1.0.0-alpha1 at that path, so a later `composer install` in this lane would replace the symlink with the dist copy. Restore with `rm html/modules/contrib/safe_smart_accounts && mv repos/.dist-alpha1/safe_smart_accounts html/modules/contrib/`. The lane site has no web3 module enabled (25-11), so the live site is unaffected.

**4. [Source gap] reality.json has no addProposal call data.** It has the selector, the proposal id and the transaction hashes only. The expected call data in `testRealityAddProposalCalldata` was computed with viem's `encodeFunctionData` (from the lane's existing `tests/governance/node_modules`; nothing was installed) over those arguments, and is written out in the test with its source. The 25-02 vector file was not regenerated.

**5. [Rule 3] AbiDecoderTest updated (not in files_modified).** `AbiDecoderTest::testSelectorsMatchKeccak` requires every `Safe\Selectors` constant to be listed with its signature ("a new constant without a signature here fails the test"). The three new constants were added to it: the two topics in the R2 GREEN commit, and `GET_MESSAGE_HASH` in the R3 RED commit. That test is the "keccak test" the plan asks for.

**6. [Test fix] The string byte count in the R1 test.** `testStringLengthIsBytes` first expected 11 bytes for "café 🌱"; the string is 10 bytes. The test was corrected in the GREEN commit, which says so, and it now asserts `strlen` explicitly.

**7. [Decision] event() verdict for a receipt without the event.** The plan's truth names CONFIRMED, FAILED, PENDING and UNVERIFIED, but not this case. It is UNVERIFIED (see decisions), and the test asserts it.

**8. [Process] One commit was made from inside the module directory.** The R2 GREEN commit ran `git commit` after `cd repos/safe_smart_accounts` in the same shell, once, right after a root-pin guard run from the lane root. The commit and its content are correct. Every other commit used `git -C`. The module clone also got the local `user.name` and `user.email` its history uses (Tommy Cox), as 25-11 did for safe_governance.

## GitHub and drupal.org gate

- `composer.lock` pins `drupal/safe_smart_accounts` 1.0.0-alpha1 from drupal.org (git.drupalcode.org tag `1.0.0-alpha1`). R1 to R3 live only on the local branch `25-governance-requests`, which no hub or remote has.
- 25-16 (codecs), 25-18 (setup approvals, registration) and 25-24 (execution pipeline) call these APIs. The production image won't have them until one of these happens:
  - (a) the branch reaches the drupal.org project and an alpha2 is tagged. That is a push and a release, so it is Tom's call (D-03).
  - (b) fresh3's composer constraint points at a branch or commit that carries them.
- **Until then, no fresh3 commit that calls `AbiEncoder` with the R1 types, `ReceiptVerifier::event()` or `SignatureVerifier::verifySafeMessage()` may reach GitHub main.**
- Pushing `25-governance-requests` to `/home/dev/hub/safe_smart_accounts.git` is the orchestrator's step.

## Auth gates

None.

## Known Stubs

None.

## Deferred Issues

- The pre-existing phpcs and phpstan findings listed under Verification are in Phase 21 code and were left alone.

## Threat Flags

None outside the plan's threat model.
- **TM-102 (spoofed settings or registration signature):** verifySafeMessage recovers the signer, requires a current on-chain owner and the caller's linked address, and reads the hash from the chain. Tests cover another caller, a non-owner and a wrong recovery.
- **TM-103 (wrong event or emitter):** event() requires the exact emitter, topic0 and topic1, and the near-miss tests cover each part.
- **TM-104 (malformed ABI):** all 19 vector cases and the addProposal call pass, with range and type refusals. There is one ABI layer only.
- **TM-105 (Phase 21 code edited before close):** the work is on a separate local branch under the orchestrator's override. Kept flows are untouched (empty diff on src/Controller, src/Form and js), and only additions plus a behaviour-preserving extraction in SignatureVerifier were made.
- **T-25-SC:** no package was installed.

## Handoff notes

- 25-16: `AbiEncoder::callWith($selector, ['string', 'bytes32[]'], [$proposal_id, $tx_hashes])` gives the addProposal call data. Arrays take only bytes32, uint256 and address elements, so any `string[]` or `bytes[]` need is a new request.
- 25-24: "Carried out" is `event($network, $tx, $safe_address, Selectors::EXECUTION_FROM_MODULE_SUCCESS_TOPIC, $module_topic)` returning CONFIRMED, where `$module_topic` is the module address left-padded to 32 bytes. Ask for `EXECUTION_FROM_MODULE_FAILURE_TOPIC` the same way to get a definite failure.
- 25-18: `verifySafeMessage()` returns the chain-read `SafeState`, so a caller can count distinct owner signatures against `$state->threshold`.
- The lane symlink for SSA stays in place for the later plans that need R1 to R3. See deviation 3 before running `composer install` in this lane.

## Self-Check: PASSED

- Files exist: `repos/safe_smart_accounts/tests/fixtures/abi-r1.json` and the eight modified files. `html/modules/contrib/safe_smart_accounts` is a symlink to `../../../repos/safe_smart_accounts`.
- The commits 6c0aea3, e2ba259, 749890c, 750e97a, 1e0811a and a205339 are ancestors of `25-governance-requests`.
