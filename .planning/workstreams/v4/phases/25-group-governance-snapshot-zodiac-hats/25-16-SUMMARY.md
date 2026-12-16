---
phase: 25-group-governance-snapshot-zodiac-hats
plan: 16
subsystem: safe-governance-drupal
status: complete
tags: [safe_governance, setup-batch, multisend, hats, zodiac-reality, ensv2, membership-queue, d-04, d-05, d-07, d-13, d-17, d-28, d-32, d-39]
requires:
  - phase: 25-group-governance-snapshot-zodiac-hats
    provides: 25-06 setup-batch.json executed on a fork and the vendored Arbitrator; 25-11 SafeGovernance record, GovernanceMemberChange and GovernanceContracts; 25-12 HatId, the vector copies and VotingStrategyShape; 25-14 R1 (AbiEncoder string, bool, uint32, uint64, bytes32[], uint256[], address[])
provides:
  - Drupal\safe_governance\Service\SetupPlanner (service safe_governance.setup_planner) with plan(), arbitratorInitCode(), PERFORM_CREATE2, ENABLE_MODULE, REGISTRY_KEYS
  - Drupal\safe_governance\Service\SetupRefusedException (getReason(): no_proposer_rule, no_safety_check, already_set_up, bad_owners, no_safe, registry_incomplete, bad_input)
  - Drupal\safe_governance\Service\MembershipBatcher (service safe_governance.membership_batcher) with build()
  - Drupal\safe_governance\Codec\MultiSendCodec (pack, multiSend), HatsCodec (mintTopHat, createHat, mintHat, batchMintHats, setHatWearerStatus, removeWearer, isWearerOfHat, decodeBool, lastTopHatId, decodeLastTopHatId), RealityModuleCodec (initializer, deployModule, predictModule, predictCreate2, setRealitio, txHash, txHashesKeccak, question, questionId, addProposal, executeProposalWithIndex, crossCheckTransactionHash, crossCheckQuestion, crossCheckQuestionId, decodeBytes32, decodeQuestion), EnsV2Codec (contracts, makeCommitment, commitment, commit, register, findExactOwner, dnsEncode, decodeAddress)
  - Drupal\safe_governance\Snapshot\VotingStrategy::memberHat() (D-39)
  - repos/safe_governance/resources/reality/Arbitrator.bin and resources/SOURCES.md
  - setupBatch({..., proposerRule}) in tests/governance/lib/governance.mjs; setup-batch.json with inputs.proposerRule and variants.any_member (fresh3, the relayer fixture and the module fixture)
affects: [25-17 V6 voting setup (calls plan(), saves the record), 25-18 setup approvals and sending, 25-20 V8 approval queue (MembershipBatcher), 25-24 execution pipeline (Reality hashes and cross-check), 25-25 host-power and daily checks (EnsV2Codec owner read, HatsCodec isWearerOfHat), 25-28 release order]
tech-stack:
  added: []
  patterns:
    - every ABI word comes from safe_smart_accounts' AbiEncoder; encodePacked preimages are AbiEncoder words cut to their packed widths, and MultiSend's packed layout is the only layout assembled here
    - a planner that refuses with a fixed reason code before building anything and only then sets fields on the record, never saving it
    - vector hex compared as bytes (lowercase), because viem keeps EIP-55 letter case inside packed bytes
key-files:
  created:
    - repos/safe_governance/resources/reality/Arbitrator.bin
    - repos/safe_governance/resources/SOURCES.md
    - repos/safe_governance/src/Codec/MultiSendCodec.php
    - repos/safe_governance/src/Codec/HatsCodec.php
    - repos/safe_governance/src/Codec/RealityModuleCodec.php
    - repos/safe_governance/src/Codec/EnsV2Codec.php
    - repos/safe_governance/src/Service/SetupPlanner.php
    - repos/safe_governance/src/Service/SetupRefusedException.php
    - repos/safe_governance/src/Service/MembershipBatcher.php
    - repos/safe_governance/src/Snapshot/VotingStrategy.php
    - repos/safe_governance/tests/fixtures/reality-calls.json
    - repos/safe_governance/tests/src/Unit/Service/SetupPlannerTest.php
    - repos/safe_governance/tests/src/Unit/Service/MembershipBatcherTest.php
    - repos/safe_governance/tests/src/Unit/Codec/RealityCodecTest.php
    - repos/safe_governance/tests/src/Unit/Codec/HatsCodecTest.php
    - repos/safe_governance/tests/src/Unit/Codec/MultiSendCodecTest.php
    - repos/safe_governance/tests/src/Unit/Codec/EnsV2CodecTest.php
    - tests/governance/test/setup-batch.test.mjs
  modified:
    - tests/governance/lib/governance.mjs
    - tests/governance/vectors.mjs
    - tests/governance/vectors/setup-batch.json
    - repos/gas-sponsor-relayer/test/fixtures/vectors/setup-batch.json
    - repos/gas-sponsor-relayer/test/fixtures/vectors/README.md
    - repos/safe_governance/tests/fixtures/vectors/setup-batch.json
    - repos/safe_governance/tests/fixtures/vectors/README.md
    - repos/safe_governance/safe_governance.services.yml
decisions:
  - "SetupPlanner::plan($record, $owners, $details, $arbitrator_salt, $module_salt_nonce): the caller reads the owners from the chain and chooses both salts; the only chain read inside is Hats lastTopHatId (next top hat = last + 1)."
  - "Refusal order: no_proposer_rule, then no_safety_check, then already_set_up (a ready record), then the inputs, the Safe account and the registry. Nothing is read from the chain or set on the record before every check passes."
  - "no_safety_check is strict: an empty reality_timeout refuses even on a test group with an override. The override replaces the organizer's value only on a test group (D-16); a real group ignores it."
  - "The planner doesn't check the one-hour floor; SafetyCheckLength refuses a shorter value on a real group when the record is saved (25-11)."
  - "Cooldown is safe_governance.settings reality_cooldown, or reality_cooldown_override on a test group; expiration and the minimum bond come from settings; the template id is the registry's reality_template_id, and an empty one (Base Sepolia) refuses as registry_incomplete."
  - "plan() sets top_hat, member_hat, proposer_hat (uint256 decimal strings), module and arbitrator on the record, and voting_strategy only when it is empty; it never saves."
  - "Under any_member the proposer hat is still created (the tree stays <top>.1 and <top>.2 whatever the rule); nobody is minted it."
  - "The Arbitrator init code is checked against its pinned sha256 at runtime; a different file makes the planner throw."
  - "MembershipBatcher puts every addition into one batchMintHats (member additions, then proposer additions, each in the given order) and one setHatWearerStatus per removal (member, then proposer). It refuses contradictory pairs, changes that aren't waiting and changes of another record."
  - "EnsV2Codec::contracts() throws \\DomainException('no_ens_on_network') when any of the three registry ENS keys is empty."
requirements: [GOV-01, GOV-02]
requirements-progress: "GOV-01 and GOV-02: the PHP side now builds the exact setup transaction 25-06 executed on a fork, the role batches and every Reality hash and call, all vector-tested. Not marked complete here: the screens and sends that use them (25-17, 25-18, 25-20, 25-24) are later plans."
metrics:
  duration: about 1 h (2026-11-08, 13:00 to 14:00 UTC)
  completed: 2026-11-08
actuals:
  tokens: 42000
  tasks: 3
  commits: 1
plan_head_before: fb7e204695aebebe1280f4c6c786a8d4b042ecbe
plan_head_after: a324000
module_commits: 7
module_head_before: 1faba466413e1f05590f2f944a4202afd47cd1b8
module_head_after: 1118354
relayer_commits: 1
relayer_head_before: b97e9096dc40fb93845904a2a5baa3adf0932a6a
relayer_head_after: 7ba6c6d
---

# Phase 25 Plan 16: Codecs, setup planner and member-role batches Summary

safe_governance now turns a group's voting-rules record into the exact setup transaction its owners approve, byte for byte the batch 25-06 executed on a Sepolia fork, and refuses when the organizer hasn't chosen a proposer rule or a safety-check length. It also builds the member and proposer role batches, every Reality module hash and call with the module's own cross-check reads, the Hats and MultiSend call data, and the ENS registration calls.

## Precondition

The plan's precondition asks for Phase 21 to be ticked in ROADMAP.md, and it isn't. The orchestrator's ORCH-INBOX answer (a) of 2026-11-08 to "25-14: the Phase 21 precondition fails as written" lists "25-14, then 25-15, 25-16 and later" as blocked and rules that the brief's ruling satisfies the precondition. R1 landed in 25-14 (SSA `25-governance-requests`). This plan ran under that override.

## What was built

**Task 1, tracer: record to setup transaction (fresh3 a324000; relayer 7ba6c6d; module RED e551503, GREEN 53a9e36).**
- The generator first (D-28, which supersedes the 25-06 option (b) ruling):
  - `setupBatch()` takes a required `proposerRule` (`any_member` or `proposer_hat`) and throws without it;
  - the proposer hat is minted to every owner only under `proposer_hat`.
  - `setup-batch.json` gains `inputs.proposerRule: "proposer_hat"` and `variants.any_member`, which holds the 9 calls, their MultiSend payload, the outer `multiSend` data and a note.
  - `git diff e5e3f0a -- tests/governance/vectors/setup-batch.json` shows additions only: one line in `inputs` and the `variants` block. The 11 calls, the SafeTx, its hash and the signatures are unchanged.
  - A new node test, `tests/governance/test/setup-batch.test.mjs`, pins the refusal and both batches. Run against the old generator (a scratch copy), 2 of its 3 tests fail.
  - The relayer fixture is a byte copy, and its README names a324000.
- `SetupPlanner` (`safe_governance.setup_planner`) builds the 11 calls in the order 25-06 proved:
  - CreateCall `performCreate2` (delegatecall) of the vendored Arbitrator;
  - `setRealitio`;
  - `deployModule` with owner, avatar and target all the Safe;
  - `enableModule`;
  - `mintTopHat` to the Safe;
  - two `createHat` calls, with eligibility and toggle the Safe;
  - the member hat to every owner;
  - under `proposer_hat` only, the proposer hat to every owner.

  These are wrapped in MultiSend 1.4.1 with operation 1. plan() returns the predicted Arbitrator and module (CREATE2), the top hat (lastTopHatId + 1) and `<top>.1` and `<top>.2`, as uint256 and dotted.
- `VotingStrategy::memberHat($hats, $dotted)` is the one definition of the Phase 25 strategy: `{name: 'hats-protocol-hat-id', params: {address, hatId}}` (D-39).
- `MultiSendCodec`, `HatsCodec` and `RealityModuleCodec` got the calls the planner needs.
- `resources/reality/Arbitrator.bin` is byte-identical to fresh3's copy. `resources/SOURCES.md` records the monorepo commit and both sha256 values.
- Tracer gate: both `<verify>` blocks were re-run end to end after GREEN. Both passed: SetupPlannerTest OK with 23 tests and both `cmp` checks silent; the vector checks and the fork setup test gave `# pass 9`, `# fail 0`.

**Task 2, the codecs at every vector (module RED 743ed08, GREEN 65884bd).**
- `RealityModuleCodec`:
  - `txHash()` (EIP-712, nonce = index), `txHashesKeccak()`, `question()` (U+241F, lowercase hex without 0x) and `questionId()`;
  - `addProposal()` and `executeProposalWithIndex()`;
  - the cross-check builders `crossCheckTransactionHash()`, `crossCheckQuestion()` and `crossCheckQuestionId()`, with `decodeBytes32()` and `decodeQuestion()` for the answers.
- `HatsCodec`: `batchMintHats()`, `setHatWearerStatus()`, `removeWearer()` (false, true), `isWearerOfHat()` and `decodeBool()`.
- Tests check every case: the 8 transaction hashes, the 4 questions and question ids, all 9 hats.json calls, the multisend.json vector, and each selector against keccak of its signature.

**Task 3, ENS and role batches (module RED 9a29a85, GREEN 467c2c1).**
- `EnsV2Codec`:
  - `makeCommitment()`, `commit()` and `register()` equal ens.json, and `commitment()` gives the vector's commitment;
  - `findExactOwner($label)` sends `<label>.eth` in DNS wire format, matching viem's `packetToBytes`;
  - `contracts()` reads the three ENS registry keys and refuses with `no_ens_on_network`.
- `MembershipBatcher` (`safe_governance.membership_batcher`) builds one MultiSendCallOnly transaction (operation 1, inner calls only) from selected waiting changes. Three additions and one removal give the hats.json 3-wearer `batchMintHats` plus `setHatWearerStatus(member, d, false, true)`.
- A docs commit, 1118354, names the test that reads each vector copy.

## Commits

| Repo and branch | Commit | What |
|---|---|---|
| fresh3 `main` | a324000 | test(25-16): setup batch takes the organizer's proposer rule, any_member variant (D-28) |
| gas-sponsor-relayer `main` | 7ba6c6d | test(25-16): refresh the setup batch vector (proposer rule, any_member variant) |
| safe_governance `1.0.x` | e551503 | test: group setup planner against the fork-proven vector, failing first |
| safe_governance `1.0.x` | 53a9e36 | feat: Group setup planner, held to the fork-proven vector (D-28, D-32, D-39, 25-16) |
| safe_governance `1.0.x` | 743ed08 | test: Reality, Hats and MultiSend codecs at every vector, failing first |
| safe_governance `1.0.x` | 65884bd | feat: Reality, Hats and MultiSend codecs |
| safe_governance `1.0.x` | 9a29a85 | test: ENS codec and member-role batches, failing first |
| safe_governance `1.0.x` | 467c2c1 | feat: ENS codec and member-role batches (D-05) |
| safe_governance `1.0.x` | 1118354 | docs: name the codec tests that read each vector, and the viem call-data fixture |
| fresh3 `main` | next commit | docs(25-16): this summary, the ROADMAP tick and the resume-table row |

`commits: 1` is the measured fresh3 count, `fb7e204..a324000`. The module made 7 commits (`1faba46..1118354`) and the relayer made 1 (`b97e909..7ba6c6d`). Nothing was pushed.

## Verification run

Every PHPUnit run used `DDEV_NETWORK=ddev-fresh3-p25_default` and `DDEV_WEBSERVER_IMAGE=ddev/ddev-webserver:v1.25.4-fresh3-p25-built`.

- Task 1 verify 1: `--filter SetupPlannerTest` gave OK, 23 tests and 253 assertions. Both `cmp` lines were silent.
- Task 1 verify 2:
  - `vectors.mjs --check` printed `vectors OK (11 files)`;
  - the relayer copy `cmp` was silent, and `jq -e` returned true;
  - the fork steps ran in order: `fork.sh pin ethereum_sepolia`, `fork.sh up`, then the `TEST_PATTERN=setup` fork run, then `fork.sh down all`;
  - the result was `# pass 9`, `# fail 0` and exit 0, both before and after GREEN.
  - The tap file was written to the session scratchpad instead of `/tmp`.
- Task 2 verify (`--filter 'RealityCodecTest|HatsCodecTest|MultiSendCodecTest'`): OK, 23 tests and 197 assertions.
- Task 3 verify (whole safe_governance suite): OK, 285 tests and 2269 assertions. That is 221 before this plan plus 64 new.
- fresh3 `tests/governance` `node --test`: 56 pass, 0 fail.
- Relayer `npm test` (unit): `# tests 151`, `# pass 151`, `# fail 0`. Relayer `npm run test:fork` (all suites; fork pinned, up, then down): `# tests 21`, `# pass 21`, `# fail 0`.
- phpcs (Drupal, DrupalPractice; php, module, inc, install, yml, twig) on `repos/safe_governance`: no output.
- phpstan level 6 with the module's phpstan.neon: `[OK] No errors`.
- `scripts/ci/check-web3-gates.sh`: clean. GuardTest (literals, banned words, coupling) passes in the full suite. It first caught a "Sepolia" in a SetupPlanner docblock, which was reworded.
- Acceptance checks:
  - `grep -rn "function encode\|str_pad(.*64" src/Codec` hits only `HatId.php` lines 59 and 82. Those are 25-12's hat-id hex conversion, not an ABI word encoder. The new codecs have no hit.
  - `RealityModuleCodec` exposes `crossCheckTransactionHash`, `crossCheckQuestion` and `crossCheckQuestionId`.
  - `MembershipBatcher` targets the registry's `multi_send_call_only`, never `multi_send`.
- Mutation checks, run on the files and restored afterwards:
  - defaulting an empty proposer rule to `proposer_hat`: 2 SetupPlannerTest failures;
  - minting proposer hats under any rule: 1 failure;
  - pointing MembershipBatcher at `multi_send`: 3 failures;
  - `removeWearer` with standing false: 5 failures.
- `docker ps` showed no anvil container after each fork run. `tests/e2e/fork/forks.json` and `.planning/config.json` stay uncommitted.

## Deviations from Plan

**1. [Rule 3] Files outside the plan's list.**
- `src/Service/SetupRefusedException.php` exists because the plan's refusals name that exception.
- `tests/governance/test/setup-batch.test.mjs` is the generator's own test of its refusal and both batches.
- `tests/fixtures/reality-calls.json` holds viem 2.57.10's call data for addProposal, executeProposalWithIndex and the three views. It is built from reality.json's own inputs, because reality.json has only their selectors and the plan asks for those calldata to equal a reference. The script that built it lives in the session scratchpad. The fixtures README says how to rebuild it.
- Both vector READMEs were updated.

No file in safe_smart_accounts, group_treasury, siwe_login or gas_sponsor was touched.

**2. [Test] Hex compared as bytes.** viem keeps the EIP-55 letter case of addresses inside packed bytes. So the vector's `multiSendPacked`, `safeTx.data`, `variants.any_member.*` and multisend.json hex are mixed case, while the codec writes lowercase. The tests compare with `strtolower()` on the vector side. The bytes are identical.

**3. [Addition] `variants.any_member` also carries `safeTxData` and a `note`**, beside the `calls` and `multiSendPacked` the plan names. The diff stays additive.

**4. [TDD shape] The generator change is one fresh3 commit.** Its RED evidence is a scratch run of the new node test against the old generator, where 2 of 3 failed. MultiSendCodecTest passed in Task 2's RED run, because MultiSendCodec was already complete for the planner in Task 1. Every other Task 2 and Task 3 test failed first.

**5. [Rule 2] Extra refusals in the planner.**
- `already_set_up` for a ready record.
- `bad_owners` for an empty list, a repeated address or a non-address.
- `no_safe` for a missing Safe account or one on another network.
- `registry_incomplete`, naming the key.
- `bad_input` for malformed salts, settings or a chain answer.

Each one is tested or pinned by the type checks.

**6. [Rule 2] Extra refusals in the batcher.** It refuses a contradictory pair, a change that isn't waiting, a change of another record, and an unknown change.

**7. [Interpretation] `no_safety_check` is strict.** An admin override on a test group doesn't stand in for the organizer's empty choice. The plan's truth says "when reality_timeout is empty", and D-32 says the organizer sets it.

**8. [Process] Fork tap output in the scratchpad.** The plan's verify writes `/tmp/p25-16-t1.tap`. The lane writes temporary files to the session scratchpad.

**9. [Paths] 25-PATTERNS names other codec paths** (`src/Reality/ModuleCodec.php`, `src/Hats/HatsCodec.php`, and so on). The plan's `src/Codec/*` paths were used.

## GitHub HOLD list and release order

- fresh3 a324000 is test-only (`tests/governance`). It adds no runtime dependency, so it is **not held**.
  - The relayer README (7ba6c6d) and the module fixtures README (e551503, 1118354) name it by its lane SHA.
  - If the phase orchestrator rebases fresh3 before pushing, both READMEs should name the hub SHA.
- The docs commit for this SUMMARY is not held.
- safe_governance now calls R1 types: `string`, `bool`, `uint32`, `uint64`, `bytes32[]`, `uint256[]` and `address[]`. Those exist only on SSA `25-governance-requests`, so safe_governance's suite needs that branch.
  - For 25-28, safe_governance goes out after SSA 1.0.0-alpha2, and its composer constraint must require alpha2.
  - Before this plan, safe_governance needed only alpha1.

## Auth gates

None.

## Known Stubs

None. No screen calls the planner, the batcher or the codecs yet. Their first callers are 25-17, 25-18, 25-20 and 25-24.

## Deferred Issues

- `resources/SOURCES.md` doesn't yet record the license of the Reality.eth Arbitrator bytecode. Check it before safe_governance is published (25-28).
- The module README doesn't describe the setup planner, the batcher or the codecs. README.md was not in this plan's list, as 25-13 also noted.
- phpstan prints "You're running an old version of PHPStan" (1.12.x, the shared toolchain), as in 25-11 to 25-13.

## Threat Flags

None outside the plan's threat model.

| ID | Evidence |
|----|----------|
| TM-110 | The authorities are fixed by the vector equality:<br>- the Arbitrator is deployed from the Safe by delegatecall;<br>- the module's owner, avatar and target are the Safe;<br>- the top hat goes to the Safe;<br>- eligibility and toggle are the Safe.<br>The vector bytes were re-run on a fork with the regenerated file. |
| TM-153 | The generator and the planner refuse without a proposer rule, and the planner refuses without a safety check. Tests and a mutation pin both refusals. |
| TM-111 | The module hashes, questions and question ids equal the vectors. The cross-check builders call the module's own views, with answer decoders. |
| TM-112 | MembershipBatcher targets MultiSendCallOnly with inner calls only; a mutation to MultiSend fails 3 tests. Only the setup planner uses MultiSend. |
| T-25-SC | Arbitrator.bin is `cmp`-identical to fresh3's copy and pinned by sha256 in SOURCES.md. The planner checks the hash at runtime, and a test checks it against the vector's `arbitratorInitCodeSha256`. No package was installed. |

## Decisions for later plans

- **25-17 (V6 voting setup):**
  - Call `\Drupal::service('safe_governance.setup_planner')->plan($record, $owners, $group_name, $arbitrator_salt, $module_salt_nonce)`, then save the record. plan() sets the predictions and the strategy but never saves.
  - Read `$owners` from the chain (`safe_smart_accounts.safe_reader`) in the Safe's order.
  - Map `SetupRefusedException::getReason()` to screen copy. `no_proposer_rule` and `no_safety_check` mean "choose this first".
  - Salts are the caller's choice. Store them, for example in `setup_tx`, so a rebuild predicts the same addresses. One option is `keccak256("<space>/arbitrator")` for the Arbitrator, as the vector does with `gov-vectors.eth/arbitrator`, and any unused uint for the module nonce.
- **25-18 (approvals and sending):**
  - The outer transaction is `plan()['transaction']` (to MultiSend, operation 1). Add the Safe's nonce and collect the owners' signatures through the Phase 21 flow.
  - Send it with `POST /safe-accounts/{id}/transactions/{tx}/execute` and `{"sponsored": true}`. The answers mean:
    - 429 with `until_text`: show the text as given;
    - 403, 503 or 422: nothing was sent;
    - 409: already sent.
  - The Safe must be registered with the relayer first (D-18).
  - If someone mints a top hat between plan and execution, the batch reverts and the Safe nonce stays unused. Call plan() again and collect new signatures.
- **25-20 (V8 approval queue):**
  - `safe_governance.membership_batcher->build($record, $selected_changes)` returns `transaction` (MultiSendCallOnly, operation 1), `calls` and `change_ids`. Mark those changes batched.
  - An empty selection throws, so the screen must not offer "Approve" with nothing selected.
  - A member who leaves with the proposer role needs both rows, `remove_member` and `remove_proposer`, to lose both roles in one batch.
- **25-24 (execution pipeline):**
  - Before `addProposal`, compare `txHash()`, `question()` and `questionId()` with the module's answers. Read them through `eth_call` with `crossCheck*()` and decode them with `decodeBytes32()` and `decodeQuestion()`.
  - The module's `questionId` uses the module's own timeout, bond, arbitrator and template. Read them from the chain or from the record and the plan's `settings`.
- **25-25 (host-power and daily checks):** `EnsV2Codec::findExactOwner($label)` and `decodeAddress()` read the voting page name's owner. `HatsCodec::isWearerOfHat()` and `decodeBool()` read a wearer.
- **25-28:**
  - safe_governance ships after SSA alpha2 (R1).
  - Check the Arbitrator bytecode's license.
  - Refresh the two READMEs that name a324000 if fresh3 is rebased.

## Self-Check: PASSED

- Files exist: every path under key-files created and modified, in fresh3, `repos/safe_governance` and `repos/gas-sponsor-relayer`.
- Commits are ancestors of their branches' HEAD:
  - fresh3 a324000 on `main`;
  - relayer 7ba6c6d on `main`;
  - safe_governance e551503, 53a9e36, 743ed08, 65884bd, 9a29a85, 467c2c1 and 1118354 on `1.0.x`.
- RED commits come before GREEN commits for all three tasks.
- `git status` is clean in `repos/safe_governance` and `repos/gas-sponsor-relayer`. In fresh3 only `.planning/config.json` and `tests/e2e/fork/forks.json` are modified, and neither is committed.
