---
phase: 25-group-governance-snapshot-zodiac-hats
plan: 12
subsystem: safe-governance-drupal
status: complete
tags: [safe_governance, eip-712, snapshot, safe-message, hats, pass-rule, vectors, d-06, d-08, d-15, d-17, d-18, d-39]
requires:
  - phase: 25-group-governance-snapshot-zodiac-hats
    provides: 25-02 shared vectors (tests/governance/vectors, last touched by 5a055c1), 25-11 safe_governance module (SafeGovernance record with voting_strategy, GovernanceContracts, GuardTest)
  - phase: 21-real-safe-reads-balances
    provides: safe_smart_accounts AbiEncoder (address, uint256 and bytes32 words only, all in 1.0.0-alpha1) and Value\Address
provides:
  - Drupal\safe_governance\Snapshot\TypedData (typesJson, payload, digest, safeMessage, sponsorRegistration, hash, domainSeparator; constants SNAPSHOT_DOMAIN, SPACE_TYPES, PROPOSAL_TYPES, VOTE_TYPES, SNAPSHOT_TYPES, SAFE_MESSAGE_TYPES, REGISTRATION_DOMAIN, REGISTRATION_TYPES, JSON_FLAGS)
  - Drupal\safe_governance\Snapshot\SettingsBuilder (build, toJson; VALIDATION_STRATEGY, SYMBOL, TREASURY_NAME), service safe_governance.settings_builder
  - Drupal\safe_governance\Snapshot\SpaceName (isValid, slug; MIN_LENGTH 3, MAX_LENGTH 40)
  - Drupal\safe_governance\Codec\HatId (toUint, toDotted, member, proposer)
  - Drupal\safe_governance\Service\PassRule (outcome, passed; PASSED, PENDING, NOT_ENOUGH_VOTES, MORE_AGAINST, TIED, OUTCOMES), service safe_governance.pass_rule
  - repos/safe_governance/tests/fixtures/vectors (11 byte-identical vector copies and a README naming 5a055c1)
affects: [25-13 proposal sync (store hub numbers as decimal strings for PassRule), 25-16 setup batch (HatId), 25-17 V6 setup screen (SpaceName, SettingsBuilder), 25-18 settings signatures and relayer registration (TypedData::safeMessage, sponsorRegistration), 25-19/25-22 vote and proposal signing (TypedData::payload, typesJson), 25-21 results block (PassRule outcomes), 25-24 execution pipeline and 25-25 daily check (PassRule)]
tech-stack:
  added: []
  patterns:
    - EIP-712 hashStruct in PHP over AbiEncoder's alpha1 static words, with uint32 and uint64 range-checked locally and encoded as uint256 words, so the module needs no R1 type
    - json_encode with JSON_UNESCAPED_SLASHES, JSON_UNESCAPED_UNICODE and JSON_UNESCAPED_LINE_TERMINATORS to match JSON.stringify byte for byte, an empty params map as stdClass, and floats refused
    - a pure decision class (PaymentState shape) whose outcomes map the shared vector's reasons one to one
key-files:
  created:
    - repos/safe_governance/src/Snapshot/TypedData.php
    - repos/safe_governance/src/Snapshot/SettingsBuilder.php
    - repos/safe_governance/src/Snapshot/SpaceName.php
    - repos/safe_governance/src/Codec/HatId.php
    - repos/safe_governance/src/Service/PassRule.php
    - repos/safe_governance/tests/fixtures/vectors/ (abi, ens, hats, multisend, pass-rule, reality, registration, safe-message, settings, setup-batch, snapshot .json, and README.md)
    - repos/safe_governance/tests/src/Unit/Snapshot/TypedDataTest.php
    - repos/safe_governance/tests/src/Unit/Snapshot/SettingsBuilderTest.php
    - repos/safe_governance/tests/src/Unit/Snapshot/SpaceNameTest.php
    - repos/safe_governance/tests/src/Unit/Codec/HatIdTest.php
    - repos/safe_governance/tests/src/Unit/Service/PassRuleTest.php
  modified:
    - repos/safe_governance/safe_governance.services.yml
decisions:
  - "SettingsBuilder::build(SafeGovernanceInterface $record, array $space) reads only $space['name'] from the caller. Every other key, admins, moderators, members, strategies and symbol included, is ignored, so admins, moderators and members are always [] (TM-97). The Safe address comes from the record's safe_account entity (entity_type.manager is injected beside safe_governance.contracts), which must be on the record's network."
  - "The validation hat is derived from the record's top_hat through HatId (<top>.1 for any_member, <top>.2 for proposer_hat, D-17). When the record also stores member_hat or proposer_hat, they must be those children, or build() throws."
  - "Empty registry values are refused: GovernanceContracts returns '' with a warning, and SettingsBuilder turns that into an exception, so an empty network or Hats address never reaches signed settings."
  - "Strategy params are copied as stored (D-39). A float anywhere in them is refused because PHP writes 1.0 where JSON.stringify writes 1; an empty params map serializes as {}."
  - "The Hats address in the validation strategy and every Safe or module address are emitted in EIP-55 form; voting-strategy params are not touched."
  - "TypedData::payload() is for the wallet (eth_signTypedData_v4) and carries an EIP712Domain type; the sequencer envelope must carry typesJson(), which has none. safeMessage() and sponsorRegistration() payloads carry EIP712Domain too."
  - "PassRule maps the vector reasons: not-closed, scores-not-final and scores-missing are pending; quorum-not-met is not_enough_votes; for-not-above-against is tied when For equals Against and more_against otherwise. A closed and final proposal with fewer than two scores is pending, never passed."
  - "PassRule takes ints and decimal strings only (brick/math BigDecimal). A PHP float, an exponent, a negative number or a missing scores_total or quorum on a closed and final proposal throws InvalidArgumentException."
  - "HatId refuses non-canonical ids the JS reference accepts: a zero top-hat domain (\"0\"), leading zeros, and (from uint256) a level after an empty one. Every accepted id round-trips."
  - "SpaceName accepts a leading or trailing hyphen, as the shared JS rule and ENSIP-15 CheckHyphens do; only hyphens in both the third and fourth place are refused."
requirements-completed: [GOV-01, GOV-03, GOV-04]
metrics:
  duration: about 32 min (2026-11-08 11:10 to 11:42 UTC)
  completed: 2026-11-08
actuals:
  tokens: 21000
  tasks: 3
  commits: 0
plan_head_before: 58a27ab457dcaab375e6a42d723a03037a40096f
plan_head_after: 58a27ab457dcaab375e6a42d723a03037a40096f
module_commits: 6
module_head_before: 328c5a5
module_head_after: 1a3eb5f
---

# Phase 25 Plan 12: Snapshot typed data, space settings, space name, hat ids and the pass rule Summary

safe_governance now builds, in plain PHP, every byte a member or Safe owner signs (Snapshot Space, Proposal and Vote messages, the SafeMessage wrapper and the relayer registration), the space settings from a group's voting-rules record, the voting page name rules, hat id conversion, and the one PHP pass rule. Each is held to the shared viem vectors byte for byte.

## What was built

All work is in `repos/safe_governance` on `1.0.x` (local, no remote). There are no fresh3 code commits.

**Task 1, the typed data (tracer; RED 8e381d4, GREEN 9404f66).**
- `tests/fixtures/vectors/` holds byte-identical copies of all 11 files in fresh3's `tests/governance/vectors/`. The README names the generator commit `5a055c1391af6b1544467e7a49804dfa579ad62e` and which test reads which file.
- `TypedData` is a final class with static methods only, and it has no I/O.
  - It holds the Snapshot domain and the three type lists as constants, copied key by key from snapshot.js.
  - `typesJson()` equals JSON.stringify byte for byte, and its sha256 equals the vector's `typesSha256`.
  - `payload()` builds the wallet payload: the domain without a chain id, and `EIP712Domain` [name, version].
  - `digest()` and `hash()` implement EIP-712 hashStruct with kornrunner Keccak.
  - `safeMessage()` uses the Safe's {chainId, verifyingContract} domain, with the message bytes equal to the 32-byte hash.
  - `sponsorRegistration()` builds the D-18 message.
  - `domainSeparator()` returns the domain separator.
- A message must have exactly its type's fields. A value that doesn't fit is refused:
  - a uint64 of 2^64, a uint32 of 2^32, a negative number or a float;
  - a non-string or non-UTF-8 string, or a bad `string[]`;
  - a bad address or a wrong EIP-55 checksum.
- The Space, Proposal and Vote digests, the SafeMessage domain separator and digest, the registration digest and the Safe-wrapped registration digest all equal the vectors.
- The tracer gate re-ran the full Task 1 verify after GREEN (28 tests OK, the six `cmp` lines silent) before Task 2 started.

**Task 2, settings, space name and hat ids (RED 5f76f5a, GREEN 102e1e3).**
- `SettingsBuilder` is the service `safe_governance.settings_builder`. It takes `@safe_governance.contracts` and `@entity_type.manager`.
  - The vector record and registry give `settings.json` exactly, both as an array and through `toJson()`. That string also gives the Space vector digest.
  - strategies[0] is the record's `voting_strategy` with the network added.
  - Validation follows the proposer rule over `<top>.2` or `<top>.1`.
  - Quorum is the absolute `quorum_votes`.
  - An `erc20-balance-of` record changes only strategies[0] (D-39).
  - It throws on any of these: an empty quorum, period, proposer rule or strategy; a missing top hat or module; a stored member or proposer hat that doesn't match; an empty registry value; a missing Safe account, or one on another network; an empty name; a float in the params.
- `SpaceName::isValid()` and `slug()` follow the plan's cases. Every accepted label has a byte length equal to its character length. A 60-character name is cut to 40 with no trailing hyphen, and "!!!" gives "".
- `HatId` converts every hats.json pair both ways and round-trips a 15-level all-ones id. It refuses "0", "1.65536" and the other malformed forms in the test. `member('3758')` is `3758.1` and `proposer('3758')` is `3758.2`.

**Task 3, the pass rule (RED f85f0d8, GREEN 1a3eb5f).**
- `PassRule` is the service `safe_governance.pass_rule`. Every one of the 12 pass-rule.json cases gives its mapped outcome and its `passed` verdict.
- Decimal-string cases discriminate against floats:
  - a For margin of 1e-19 passes; as floats it would be a tie;
  - a total 1e-19 below the quorum is not_enough_votes; as a float it would meet the quorum;
  - equal fractional scores are tied;
  - mixed ints and strings work.
- Malformed numbers are refused.

## Commits

| Repo and branch | Commit | What |
|---|---|---|
| safe_governance `1.0.x` | 8e381d4 | test: Snapshot and SafeMessage typed data against the shared vectors, failing first |
| safe_governance `1.0.x` | 9404f66 | feat: Snapshot and SafeMessage typed data |
| safe_governance `1.0.x` | 5f76f5a | test: space settings, voting page name and hat ids, failing first |
| safe_governance `1.0.x` | 102e1e3 | feat: settings, space name and hat ids (D-06, D-08, D-15, D-17, D-39) |
| safe_governance `1.0.x` | f85f0d8 | test: pass rule against the shared vector, failing first (GOV-04) |
| safe_governance `1.0.x` | 1a3eb5f | feat: pass rule (GOV-04) |
| fresh3 `main` | next commit | docs(25-12): this summary, the ROADMAP tick and the resume-table row |

`commits: 0` is the measured fresh3 count `58a27ab..58a27ab` for code. The module has 6 commits of its own, `328c5a5..1a3eb5f`.

## Verification run

Every PHPUnit run used `DDEV_NETWORK=ddev-fresh3-p25_default` and `DDEV_WEBSERVER_IMAGE=ddev/ddev-webserver:v1.25.4-fresh3-p25-built`.

- Task 1 verify (`--filter TypedDataTest` plus the six `cmp` lines): OK, 28 tests, 116 assertions, no "vector copy differs" line. All 11 vector files also compare equal.
- Task 2 verify (`--filter 'SettingsBuilderTest|SpaceNameTest|HatIdTest'`): OK, 99 tests, 201 assertions.
- Task 3 verify (`--filter PassRuleTest` and `--filter GuardTest`): OK, 30 tests, 61 assertions, and OK, 6 tests, 17 assertions.
- The whole safe_governance suite: OK, 194 tests, 1248 assertions. That is 37 before this plan, plus 157 new.
- phpcs (Drupal, DrupalPractice; php, module, inc, install, yml, twig) on `repos/safe_governance`: no output.
- phpstan level 6 with the module's phpstan.neon: `[OK] No errors`.
- `scripts/ci/check-web3-gates.sh`: clean.
- Acceptance checks:
  - TypedData is final and has only static public methods. Its source has no Drupal service lookup and no network call, which the test asserts.
  - SettingsBuilder reads the network id and the Hats address through `safe_governance.contracts`, and GuardTest still passes.
  - `'hats-protocol-hat-id'` appears once in SettingsBuilder, as `VALIDATION_STRATEGY`, which the test asserts.
  - `grep -nE "\(float\)|floatval|round\(" src/Service/PassRule.php` prints nothing.

## No R1 dependency (GitHub and release gate)

safe_governance calls `AbiEncoder::encode()` only with `address`, `bytes32` and `uint256`, and it calls `Address::hasValidChecksum()` and `Address::checksum()`. All of these exist in safe_smart_accounts 1.0.0-alpha1 (checked against `repos/.dist-alpha1/safe_smart_accounts`). uint32 and uint64 are range-checked in TypedData and encoded as uint256 words, so nothing here needs R1, R2 or R3.

This plan made no fresh3 code commit, so it adds **nothing to the GitHub HOLD list**. The one fresh3 commit is docs only. The module still waits for Tom's word before any drupal.org push, as before.

## Deviations from Plan

**1. [Interpretation] PassRule's outcome for scores-missing.** The plan names the outcomes as passed, pending, not_enough_votes, more_against and tied, but doesn't say which one a closed and final proposal with fewer than two scores gets. It is `pending`, never passed. The pipeline should not act on that read.

**2. [Rule 2 - Missing critical] Floats refused in PassRule and in strategy params.** The plan asks for decimal strings with no floats. A PHP float in a score, total or quorum throws instead of being converted. A float in voting-strategy params also throws, because it would change the signed settings string.

**3. [Rule 2] Stricter HatId than the JS reference.** `hatIdToUint("0")` passes in governance.mjs, but the plan says "0" refuses. HatId also refuses leading zeros, and a uint256 with a level after an empty one, which the JS silently cuts short. Every vector id still round-trips.

**4. [Rule 2] Consistency checks in SettingsBuilder.** These go beyond the behavior list:
- the record's stored member_hat and proposer_hat must be `<top>.1` and `<top>.2`;
- the Safe account must exist and be on the record's network;
- empty registry values are refused.

**5. [Decision] The `filters` key is kept.** The plan's prose list of settings keys leaves out `filters: {onlyMembers: false}`, but the settings.json vector has it. SettingsBuilder follows the vector.

**6. [Style] Test files touched in GREEN commits.** phpcs and phpstan fixes landed with the GREEN code:
- a docblock capital letter;
- a `use` statement and shorter array lines;
- a shared proposal builder in PassRuleTest;
- a `default` match arm.

No assertion was weakened. The PHP 4 constructor sniff also made the private payload builder `assemble()` instead of `typedData()`.

## Auth gates

None.

## Known Stubs

None.

## Deferred Issues

- phpstan prints "You're running an old version of PHPStan" (1.12.x in the fresh3 root). That is the shared toolchain, as 25-11 noted.

## Threat Flags

None outside the plan's threat model.
- **TM-96 (signed bytes differ):** every payload and digest is tested against the vectors, and the types strings are pinned as constants and compared byte for byte.
- **TM-97 (admins slipped in):** admins, moderators and members are literal `[]`. A test passes all three, plus strategies and symbol, and gets the vector back unchanged.
- **TM-98 (pass on pending or partial scores):** closed and final are checked first. Pending, active, invalid and short-score proposals are pending, and floats are refused.
- **T-25-SC:** no package was installed.

## Handoff notes

- 25-13: keep hub scores, scores_total and quorum as ints or decimal strings. A float from `json_decode` makes PassRule throw. Hats votes are whole numbers, so this only bites with a weighted strategy (D-39).
- 25-19 and 25-22: send `TypedData::typesJson()` to the sequencer, never `payload()['types']`, which includes EIP712Domain.
- 25-17: `SettingsBuilder::build($record, ['name' => $group_label])`. Prefill the name field with `SpaceName::slug()` and validate it with `SpaceName::isValid()`. An empty slug means "Choose a name for the group's voting page."
- 25-18: owners sign `TypedData::safeMessage($chain_id, $safe, TypedData::digest('Space', $message))`. The relayer registration is `TypedData::hash(TypedData::sponsorRegistration(...))`, wrapped the same way.
- 25-21: PassRule outcomes map to the V2 outcome lines: passed, not enough votes, more Against and tied. Pending is "Counting the votes".

## Self-Check: PASSED

- Files exist: the five classes, the six test files, the 11 vector copies and the README, and the services file.
- Commits are ancestors of safe_governance `1.0.x`: 8e381d4, 9404f66, 5f76f5a, 102e1e3, f85f0d8 and 1a3eb5f.
