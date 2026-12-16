---
phase: 25-group-governance-snapshot-zodiac-hats
plan: 06
subsystem: gas-sponsor-relayer
status: complete
tags: [group-setup-batch, safe-multisend, create2, hats, zodiac-reality, module-discovery, ensv2, anvil-fork]
requires:
  - phase: 25-05
    provides: spend caps, serial nonce queue, web3-off guard, the relayer image
provides:
  - tests/governance/vectors/setup-batch.json, the one Safe transaction that builds a Group's governance, produced by vectors.mjs from fixed inputs
  - a fork test that sends that transaction through the relayer and shows the Safe owns, wears and administers everything it created
  - src/groups.js, per-Group Reality module discovery from the chain only, and an allowlist that covers discovered modules
  - src/sends/ens.js, POST /send/ens and GET /jobs/:id, a relayer-paid ENSv2 name owned by the Safe
affects: [25-07, 25-08, 25-09, 25-10, 25-16]
tech-stack:
  added: []
  patterns:
    - every authority a Group has is created inside the owners' own Safe batch, so no block ever shows the host owning, wearing or administering anything
    - allowlist.build(networks, groups, modules) takes modules found on the chain by groups.js; a request body can never add one
    - multi-transaction work runs as a job row in sqlite, each step through the allowlist, cap.reserve and the serial queue
key-files:
  created:
    - tests/governance/vectors/setup-batch.json
    - tests/governance/vendor/reality/Arbitrator.bin
    - tests/governance/vendor/SOURCES.md
    - repos/gas-sponsor-relayer/src/groups.js
    - repos/gas-sponsor-relayer/src/sends/ens.js
    - repos/gas-sponsor-relayer/test/fixtures/vectors/setup-batch.json
    - repos/gas-sponsor-relayer/test/fork/setup.fork.test.js
    - repos/gas-sponsor-relayer/test/fork/ens.fork.test.js
    - repos/gas-sponsor-relayer/test/unit/groups.test.js
    - repos/gas-sponsor-relayer/test/unit/ens.test.js
  modified:
    - tests/governance/lib/governance.mjs
    - tests/governance/vectors.mjs
    - repos/gas-sponsor-relayer/src/allowlist.js
    - repos/gas-sponsor-relayer/src/db.js
    - repos/gas-sponsor-relayer/src/queue.js
    - repos/gas-sponsor-relayer/src/server.js
    - repos/gas-sponsor-relayer/README.md
    - repos/gas-sponsor-relayer/test/fixtures/vectors/README.md
    - repos/gas-sponsor-relayer/test/helpers/fork.js
    - repos/gas-sponsor-relayer/test/unit/auth.test.js
    - repos/gas-sponsor-relayer/test/unit/guard.test.js
    - repos/gas-sponsor-relayer/test/unit/web3-disabled.test.js
decisions:
  - "The setup batch mints both the member and the proposer hat to every Safe owner (four mintHat calls), not only the member hat. The vector's settings use the proposer hat as the proposal validation rule, so a Group whose owners could not propose right after setup would be dead on arrival. The plan allows it ('and proposer hat if the rule needs it')."
  - "The vector's Reality templateId is the constant 7. RealityModule.setUp (v2.0.0) does not check that the template exists, so the setup batch does not depend on one. The real SafeSnap template is created per chain by 25-07."
  - "An ENS job a restart interrupted is marked failed (interrupted_by_restart) and never resumed. Re-running a half-done commit, approve and register could pay twice; asking again is cheap and the availability check keeps it safe."
  - "The wait between commit and register is a hook (wait). The default polls the chain's latest block timestamp until it is at least the commit block timestamp + MIN_COMMITMENT_AGE + 1 s. A local chain with no new blocks would never get there, so the fork tests pass a hook that moves anvil's clock."
  - "Reason codes for ENS refusals: invalid_label is 400; unknown_chain, no_ens_on_network (with detail 'no ENS on this network'), safe_not_registered and label_not_space are 403; name_taken and job_in_progress are 409."
requirements: [GOV-01, GOV-02, GAS-01]
requirements-progress: "GOV-01 and GOV-02: the Group's governance can be created in one sponsored, owner-signed transaction and its voting-page name is Safe-owned, both proven on a fork. GAS-01: the relayer now sends the setup and ENS transactions. Not marked complete here: the PHP SetupPlanner (25-16) and the Drupal client (25-10) still have to use these routes and the vector."
metrics:
  duration: about 3 h of wall clock, including three pin refreshes for the fork provider
  completed: 2026-11-08
actuals:
  tokens: 56000
  tasks: 3
  commits: 6
commits_scope: "6 task commits: 1 in fresh3 (e5e3f0a) and 5 in the relayer repo (git -C repos/gas-sponsor-relayer rev-list --count e97e240..HEAD). The SUMMARY is a seventh commit in fresh3 that follows the measurement, so plan_head_after is the last task commit in fresh3."
plan_head_before: d05bf2c13474632a7e61f32f03bd020c612eb2b3
plan_head_after: e5e3f0ac9b01a75cf6cede476e3096d6e7f941e4
relayer_head_before: e97e240df8dfba569642d5f696adee70a2a92610
relayer_head_after: 2880722b52855a0131e22cf50657688ede23dcf5
---

# Phase 25 Plan 06: Group setup batch, module discovery and Safe-owned ENS names Summary

One owner-signed, relayer-sent Safe transaction now creates a Group's whole governance on a Sepolia fork (reference Arbitrator, Zodiac Reality module, top hat, member and proposer hats), the relayer finds the resulting module from the chain alone, and `POST /send/ens` registers the Group's `<label>.eth` with the Safe as owner while the relayer pays.

## Commits

fresh3 repo (branch main, nothing pushed):

| SHA | Message |
|-----|---------|
| e5e3f0a | test(25-06): setup batch vector and vendored reference Arbitrator (D-07, D-13, D-17) |

The SUMMARY commit follows (its SHA is in the final report; a document cannot hold its own hash).

Relayer repo, `repos/gas-sponsor-relayer` (branch main, nothing pushed), 5 commits after e97e240:

| SHA | Message |
|-----|---------|
| c71c4d0 | test(25-06): Group setup batch on a fork, Safe owns every authority (D-07, D-13, D-17) |
| a3dca6f | test(25-06): per-Group module discovery from the chain only (TM-77) |
| 5599e04 | feat(25-06): per-Group module discovery from the chain (TM-77) |
| 59383ce | test(25-06): Safe-owned ENSv2 names paid by the relayer (D-08, TM-76, TM-78) |
| 2880722 | feat(25-06): Safe-owned ENSv2 names paid by the relayer (D-08, TM-76, TM-78) |

The relayer's test fixtures README records fresh3 `e5e3f0a` as the generator commit for `setup-batch.json`. `tests/e2e/fork/forks.json` carries the lane-local block pin and `.planning/config.json` is modified by the lane; neither is committed.

## What was built

**Task 1, tracer (e5e3f0a, c71c4d0).**

- `tests/governance/lib/governance.mjs` gained pure builders: `predictSafeProxy` (the SafeProxy 1.4.1 creation code is a constant read from the factory's `proxyCreationCode()` on the fork, with its keccak checked on every generator run), `predictCreate2`, `safeTxTypedData` and `setupBatch`. `vectors.mjs` writes `setup-batch.json` from fixed inputs: 2 anvil owners, threshold 2, Safe salt nonce 250601, top hat number 5000, a fixed Arbitrator salt, module salt nonce 6, timeout 600, cooldown 300, expiration 0, bond 10^15, template id 7.
- The batch is 11 inner calls inside one MultiSend 1.4.1 delegatecall: (1) `CreateCall.performCreate2` of the vendored Arbitrator, (2) `Arbitrator.setRealitio`, (3) `ModuleProxyFactory.deployModule` with owner, avatar and target = the Safe, (4) `Safe.enableModule`, (5) `Hats.mintTopHat(Safe)`, (6, 7) `createHat` for Member (`5000.1`) and Proposer (`5000.2`) with eligibility and toggle = the Safe, (8 to 11) `mintHat` of both hats to both owners. The vector also holds the outer SafeTx, its EIP-712 hash, both owner signatures (plain ecrecover over the hash, ascending owner order), the packed MultiSend payload, and the predicted Safe, Arbitrator, module and hat ids.
- `Arbitrator.bin` is vendored from reality-eth-monorepo `40b9886afdf7c0a3d755c6ed2738ce3f1c5bc632` with its sha256 in `tests/governance/vendor/SOURCES.md` (file `e160a66b...24dd`, decoded init code `0x022c7c77...aa0b`). `sha256sum` of the file matches.
- `test/fork/setup.fork.test.js` deploys the 2-owner Safe at the vector's salt nonce and requires it to land on the predicted address, sets Hats' `lastTopHatId` (storage slot 5, checked to hold that value alone) to 4999 with `anvil_setStorageAt`, registers the Safe, checks the Safe's own `getTransactionHash` and the owners' signatures equal the vector, sends the batch through `POST /send/safe-exec` (operation 1 to MultiSend, so no new route was needed), and then checks: Arbitrator at the predicted address with `owner()` = Safe and `realitio()` = Reality 3.0; module enabled with `owner()`, `avatar()`, `target()` = Safe and oracle, timeout, cooldown, expiration, bond, template and arbitrator equal to the vector inputs; the Safe wears the top hat; both hats have eligibility and toggle = Safe and are mutable and active; each owner wears both hats; the relayer is not `owner()` of the Arbitrator or the module, and wears and administers no Group hat; the Arbitrator and the module have no code at the block before the setup block.

**Task 2 (a3dca6f, 5599e04).**

- `src/groups.js`: `discoverModules` and `createGroupModules({networks, chains})`. A module counts only if it is in the Safe's `getModulesPaginated` list (paged), its runtime code is exactly the ERC-1167 proxy of `realityMastercopy`, and `avatar()` and `target()` are the Safe. A read failure gives `[]` and is not cached. One-minute cache per Safe (case-insensitive key), in-flight reads shared, and `invalidate()` makes a read that started before it unusable as a cache entry.
- `allowlist.build(networks, groups, modules = [])` adds `addProposal` and `executeProposalWithIndex` on each discovered module on a configured chain, and nothing else; Reality's `submitAnswer`, `claimWinnings` and `withdraw` rows stay one per chain. `groupModules.allowlist(groups)` builds the list with discovery.
- `createQueue` takes `onMined(row, receipt)`; the server drops the Safe's cache entry when a send from that Safe mines, so the module a setup transaction enabled shows up in `GET /status` without waiting for the minute. `GET /status` group entries gain `module` (the module or `null`).
- The setup fork test also shows this against the real chain: `module` is `null` before the send and the predicted module after one `queue.tick()`, and the allowlist covers it but not the Arbitrator.
- 12 unit tests in `groups.test.js` (including a source scan that no handler reads a module from a request, and a registration request with `module` and `modules` fields that adds nothing).

**Task 3 (59383ce, 2880722).**

- `src/sends/ens.js`: `isValidLabel` (lowercase a-z, 0-9, hyphen, 3 to 40, no hyphens in positions 3 and 4, plus `normalize(label) === label`), `ensCommitment` (equals the shared `ens.json` vector), `parseEnsBody` and `createEns`. A request is refused before anything is sent for: an invalid label (400), an unconfigured chain or one with no registrar (Base Sepolia: 403 `no_ens_on_network`, detail `no ENS on this network`), an unregistered Safe (403), a label other than the Safe's registered space (403 `label_not_space`), an open job for the label (409), a taken name (409, from the registrar's `isAvailable`).
- The job (sqlite `jobs` table, new): `getRegisterPrice`, mint (only when the network is flagged `testnet`; otherwise the relayer's token balance must cover the price), `approve`, `commit`, status `committed`, wait until the chain's clock is the commit block time + `MIN_COMMITMENT_AGE` (read from the registrar) + 1 s, a last look at availability and price, `register` with owner = the Safe, subregistry and resolver zero, 365 days and the registry payment token, then `findExactOwner` through the UniversalHelper must return the Safe. Every step runs the allowlist check, gas estimate, `cap.reserve`, `queue.enqueue` and waits for the receipt under any hash the queue has used.
- `POST /send/ens` answers `202 {jobId, status: pending}`; `GET /jobs/:id` (32 hex digits) answers pending, committed, registered or failed with `txHashes` and, if failed, an `error` such as `commit:reverted`. No RPC text is stored. The commit secret is stored in the row and never returned.
- The fork test (3 tests) runs the whole flow against the real ENSv2 registrar and MockUSDC on the fork: refusals send nothing; the job reaches `committed` with 3 hashes, then `registered` with 4; the UniversalHelper owner read is the Safe and not the relayer; `isAvailable` flips to false; the register block is at least `MIN_COMMITMENT_AGE + 1` s after the commit block; the relayer's token balance ends where it started (it minted the price and paid it) and the Safe paid nothing; a second request answers 409.
- `grep -rnE "setText|setResolver" src` prints nothing, and a unit test scans `ens.js`, `server.js` and `allowlist.js` for `setText`, `setResolver` and `setAddr`.

## Verification run

- Task 1 verify, verbatim from the plan (`vectors.mjs --check`, `cmp` of the vector and the relayer copy, `fork.sh up`, `TEST_PATTERN=setup` fork run, `fork.sh down all`): exit 0, `# pass 5`, `# fail 0`.
- Task 2 verify: `TEST_PATTERN='groups|allowlist'` gives `# fail 0` and more than 4 passing tests (26 pass).
- Task 3 verify: `TEST_PATTERN=ens` unit run `# fail 0`; the fork run `# pass 7`, `# fail 0` (the pattern also matches the other suites' file lines).
- Unfiltered at the end: `npm test` in the relayer gives `# tests 89`, `# pass 89`, `# fail 0` (was 59). `npm run test:fork` gives `# tests 15`, `# pass 15`, `# fail 0` (was 10: setup 2, ens 3). `node tests/governance/vectors.mjs --check` prints `vectors OK (11 files)`. `docker ps` shows no anvil container after each run.
- Mutation checks on scratch copies, restored afterwards: Task 1, a member hat toggle other than the Safe and an `enableModule` call replaced by an empty call each make the setup fork test fail (the RED test fires). Task 2, dropping the code check, checking avatar only, an inclusive cache TTL and removing the `onMined` hook each make `groups` tests fail (1 failing test each). Task 3, owner = relayer, a wait of MIN_COMMITMENT_AGE without the extra second, always minting, dropping the label-equals-space check and a non-zero resolver each make `ens` tests fail (1 failing test each).
- No package outside the 13-package lock was installed: `package.json` and `package-lock.json` are untouched in the relayer, and fresh3's `tests/governance/package.json` is untouched.

## Threat model

| ID | Evidence |
|----|----------|
| TM-76 | The whole batch runs in the Safe's context (MultiSend delegatecall, CreateCall delegatecall, factory initializer with owner = Safe, top hat minted to the Safe). The setup fork test asserts the Arbitrator and module owners are the Safe, the relayer is not an owner, wearer or admin of any Group hat, and neither contract has code in the block before the setup block. The ENS register call has owner = Safe; the fork test reads the owner back through the UniversalHelper and the job fails with `register:owner_mismatch` otherwise. |
| TM-77 | Modules come only from `getModulesPaginated`, the exact ERC-1167 code of the configured mastercopy, and avatar and target = Safe. Unit tests cover another mastercopy, another avatar, another target, a near-miss code, a module not enabled, and a request with `module` and `modules` fields; a source scan finds no handler reading a module from a request. |
| TM-78 | `isValidLabel` and `normalize(label) === label` run before anything else; the label must equal the Safe's registered space (`label_not_space`); `ens.js` never sets a resolver or a record (grep and scan test). |
| T-25-SC | `Arbitrator.bin` pinned to a monorepo commit with sha256 in SOURCES.md; the setup fork test checks the deployed Arbitrator's `owner()` and `realitio()`. The SafeProxy creation code constant is hashed on every generator run and proven by the fork deploy landing on the predicted address. |

## Deviations from Plan

**1. [Rule 3 - Ordering] Task 1's RED test passed on arrival.** The plan says the relayer needs no new route for the setup batch ("fix only what the test proves missing"), and it needed nothing: the existing `/send/safe-exec` with operation 1 to MultiSend, the allowlist and the cap accepted the batch. There is no GREEN commit for Task 1. The two planted-mutation runs above are the evidence that the test fires. Same acceptance as the orchestrator's 25-04 ruling. Task 2 and Task 3 have real RED commits (import of a missing module) followed by GREEN.

**2. [Rule 2 - Missing critical] Both hats are minted to every owner.** The plan's must_haves list `mintHat(member)` for each owner. The vector's space settings validate proposals with the proposer hat, so without it a new Group could not propose. The batch has four `mintHat` calls. If 25-16 wants the proposer hat minted another way, change `setupBatch` in `tests/governance/lib/governance.mjs` and regenerate.

**3. [Rule 3 - Blocking] The guard test lists the relayer's read-only views.** `test/unit/guard.test.js` allowed only the sendable functions and `isValidSignature`. Module discovery and the ENS job read `getModulesPaginated`, `avatar`, `target`, `isAvailable`, `getRegisterPrice`, `MIN_COMMITMENT_AGE`, `balanceOf` and `findExactOwner`. They are views; the sendable list and the "no Hats, Arbitrator or enableModule" tests are unchanged. The guard also forced `SENTINEL_MODULES` to be built with `pad` instead of a literal address.

**4. [Rule 3 - Blocking] Route and status tests changed with the new routes.** `web3-disabled.test.js` lists the two new routes and hits `GET /jobs/:id` with a real-looking id (an unknown job is a 404 whose body says `job_not_found`); `auth.test.js` includes both routes in the 401 checks and expects `module: null` in `/status` group entries.

**5. [Rule 3 - Blocking] Hats' lastTopHatId is storage slot 5.** Found by reading slots 0 to 7 on the fork (slot 4 is the name, slot 5 equals `lastTopHatId()`). The fork test asserts the slot holds exactly that value before overwriting it.

**6. [Rule 3 - Blocking] The fork provider forgets old blocks.** The fork pin went stale within about an hour (`historical state ... is not available`, anvil exits). Every fork run in this plan re-pinned first with `fork.sh pin ethereum_sepolia`. Nothing in the tests depends on the block. The relayer README now says to pin right before `up`.

**7. [Rule 3 - Blocking] `tests/governance/vendor` is force-added.** The root `.gitignore` ignores `vendor/`; `tests/e2e/fork/vendor` is tracked the same way. `git add -f` on the three named paths.

**8. Commit trailer.** Commits use `Co-Authored-By: Claude Sonnet 5.5`, per the dispatch, not the Opus line in the lane rules file (same as 25-04 and 25-05).

## Auth gates

None.

## Known Stubs

None.

Known limitations, not stubs:

- The default commit-to-register wait polls the chain's latest block timestamp. On a chain that produces no blocks on its own (anvil without a block time) it would wait forever; the fork tests pass a hook that advances anvil's clock.
- A job runs in the relayer's process. A restart marks an unfinished job `failed` (`interrupted_by_restart`); a name committed but not registered stays unregistered until someone asks again.
- `safeExec` still builds its allowlist with `build(networks, groups)` and no modules, because an `execTransaction` only needs the Safe's own tuple and discovery would add RPC calls to every send. The module rows matter for 25-07's direct sends.
- The Reality `templateId` in the setup vector (7) is a constant, not a template the batch creates.

## Threat Flags

| Flag | File | Description |
|------|------|-------------|
| threat_flag: new-endpoint | repos/gas-sponsor-relayer/src/server.js | `POST /send/ens` and `GET /jobs/:id` are new authenticated routes; both are inside the plan's TM-76/TM-78 model and behind the bearer token and the web3-off guard. |
| threat_flag: stored-secret | repos/gas-sponsor-relayer/src/db.js | The `jobs` table stores the ENS commit-reveal secret until the job ends. It is a one-use secret for a public label, is never returned or logged, and sits in the same sqlite file as the rest of the relayer state. |

## Handoff notes

- 25-07: Reality sends go through `groupModules.allowlist(db.listGroups())` (or `groupModules.modulesFor`) to get the module rows, then follow the usual order: estimate, `cap.reserve`, simulate, `queue.enqueue`. `src/sends/ens.js` `step()` is a second copy of that pattern that waits for the receipt. The test helper is `startRelayer(envOverrides, {ensWait})` and returns `groupModules` and `ens`.
- 25-16: build the PHP `SetupPlanner` test against `setup-batch.json`: `inputs`, `safeInitializer`, `moduleInitializer`, each `calls[]` entry (`operation`, `to`, `value`, `data`), `multiSendPacked`, `safeTx` (nonce 0), `safeTxHash` and the `predicted` block. The Safe address depends on `SAFE_PROXY_CREATION_CODE` (in `governance.mjs`) and the Arbitrator address on the vendored init code, both pinned. The AbiEncoder needs `string`, `bool`, `uint32` for these calls (request R1, `abi.json`).
- 25-09 and the image: `src/groups.js` and `src/sends/ens.js` are under `src/`, so the existing Dockerfile copies them. No new environment variable.
- 25-10: `GET /status` groups entries carry `module`. `POST /send/ens` takes `{chainId, safe, label}` and answers `202 {jobId}`; poll `GET /jobs/:id` for `pending`, `committed`, `registered` or `failed` with `error`. Read `registered` from the chain too (the answer is not proof, as with every send).
- Fork runs: `fork.sh pin ethereum_sepolia` immediately before `fork.sh up ethereum_sepolia`, `fork.sh down all` after, `forks.json` uncommitted. The setup test sets Hats `lastTopHatId` itself and needs the fork to still be below top hat 4999.

## Self-Check: PASSED

- Files: every path in `key-files.created` exists (checked with `[ -f ]` in both repos); `sha256sum tests/governance/vendor/reality/Arbitrator.bin` equals the value in SOURCES.md.
- fresh3 commit e5e3f0a and relayer commits c71c4d0, a3dca6f, 5599e04, 59383ce and 2880722 are on their repos' main (`git merge-base --is-ancestor` against HEAD), and `git status` in the relayer is clean. RED commits precede GREEN commits for Tasks 2 and 3; Task 1 has no GREEN commit (deviation 1).
- Nothing was pushed from either repo. No STATE.md or ROADMAP.md change; `.planning/config.json` and `tests/e2e/fork/forks.json` are not committed.

## Orchestrator rulings (2026-11-08)

1. **TDD (Task 1 had no GREEN commit).** Accepted, as for 25-04. The two planted mutations, a hat toggle other than the Safe and a removed `enableModule`, each fail the test and stand as the firing evidence.
2. **Hats at setup: option (b).** Setup mints only the member hat to the owners. It mints the proposer hat according to the organizer's chosen proposer rule from the Group record, in the same batch. Nothing is preselected, so D-06 holds. This is done when 25-16 builds the codec: change `setupBatch` in `tests/governance/lib/governance.mjs` and regenerate `setup-batch.json` (and the relayer fixture copy). A test pins that a setup batch with no proposer rule chosen refuses rather than defaulting.
