---
phase: 19-siwe-hardening-waap-login-threat-model
plan: 03
subsystem: auth
tags: [siwe, eip-4361, eip-191, eip-55, secp256k1, elliptic-php, keccak, spruceid, phpunit, conformance]

requires:
  - phase: 19-01
    provides: "repos/siwe_login clone on 1.0.x (symlinked into html/modules/contrib), test harness, DDEV-equivalent PHPUnit runner"
provides:
  - "Drupal\\siwe_login\\Siwe\\SiweMessage: immutable EIP-4361 value object with raw timestamps and UTC accessors"
  - "SiweMessageParser::parse(): strict ABNF parser (48/48 spruceid parsing vectors)"
  - "SiweMessageSerializer::serialize(): byte-exact EIP-4361 text (19/19 parity)"
  - "SignatureVerifier::recoverAddress()/verify(): EIP-191 + secp256k1 recovery moved from SiweMessageValidator, v 0/1 normalised, typed MalformedSignatureException"
  - "SiweConformance::checkTimeWindow()/verify(): time window with injectable clock, optional domain/nonce binding, signature"
  - "Pinned spruceid fixtures @ 911f6f2c with provenance README in the siwe_login repo"
affects: [19-04, 19-05, 19-10, 19-11]

actuals:
  tokens: 21427
  tasks: 2
  commits: 0
  clone_commits: 4
plan_head_before: 17f731882b8d4a5b3b72faf05f168d13ea43ee9d
plan_head_after: 17f731882b8d4a5b3b72faf05f168d13ea43ee9d
clone_head_before: 22d8e9a
clone_head_after: b4397f9

tech-stack:
  added: []
  patterns:
    - "Conformance layer (parser, serializer, verifier, time window) is plain PHP under src/Siwe, testable without a container; site policy goes on top in 19-04"
    - "Verification vectors run as build -> serialize -> strict parse -> conformance, so calendar-invalid dates are rejected by the same gate a real message passes through"
    - "Signature shape and range checks run before any EC work; library failures rethrow as MalformedSignatureException"

key-files:
  created:
    - repos/siwe_login/src/Siwe/SiweMessage.php
    - repos/siwe_login/src/Siwe/SiweMessageParser.php
    - repos/siwe_login/src/Siwe/SiweMessageSerializer.php
    - repos/siwe_login/src/Siwe/SignatureVerifier.php
    - repos/siwe_login/src/Siwe/SiweConformance.php
    - repos/siwe_login/src/Exception/MalformedSignatureException.php
    - repos/siwe_login/tests/fixtures/spruceid/parsing_positive.json
    - repos/siwe_login/tests/fixtures/spruceid/parsing_negative.json
    - repos/siwe_login/tests/fixtures/spruceid/verification_positive.json
    - repos/siwe_login/tests/fixtures/spruceid/verification_negative.json
    - repos/siwe_login/tests/fixtures/spruceid/eip1271.json
    - repos/siwe_login/tests/fixtures/spruceid/README.md
    - repos/siwe_login/tests/src/Unit/SpruceidParsingTest.php
    - repos/siwe_login/tests/src/Unit/SpruceidVerificationTest.php
    - repos/siwe_login/tests/src/Unit/SiweEdgeCaseTest.php
  modified:
    - repos/siwe_login/src/Exception/InvalidSiweMessageException.php

key-decisions:
  - "InvalidSiweMessageException logs only when \\Drupal::hasService('logger.factory'): without this every Unit-level rejection surfaced as a container error instead of the typed exception"
  - "SignatureVerifier rejects r or s outside [1, n-1] before EC work: elliptic-php has no range check, and with s = n it recovers a garbage address (FALSE), which the mutation check confirmed"
  - "v is narrowed to {0, 1, 27, 28}; the legacy code allowed recovery IDs 0-3 (v 27-30)"
  - "Chain ID with a leading zero is rejected (fail closed): an int cannot reproduce '01' byte for byte"
  - "Statement charset follows the EIP-4361 ABNF (reserved / unreserved / space); non-ASCII statements are rejected"
  - "An empty 'Resources:' section is accepted (ABNF allows zero items) but does not round-trip: the serializer omits the header when resources is []; SiweMessage was not widened"

patterns-established:
  - "Every siwe_login Unit test that needs fixtures reads them through SpruceidParsingTest::fixture()"
  - "Malformed-shape rejections carry no previous exception; recovery failures carry the library exception as previous"

requirements-completed: []

coverage:
  - id: D1
    description: "Five spruceid vector files copied byte for byte at 911f6f2c into the siwe_login repo, with provenance README (source, SHA, date, per-file SHA-256, MIT election)"
    requirement: SIWE-04
    verification:
      - kind: other
        ref: "curl -s <raw-url@911f6f2c>/<name>.json | cmp - tests/fixtures/spruceid/<name>.json for all five (exit 0, checked before the RED commit and after Task 2); grep -c 911f6f2c... README.md = 3"
        status: pass
    human_judgment: false
  - id: D2
    description: "Strict EIP-4361 parser: 19 positive vectors parse to exactly their fields, 29 negative vectors are rejected, each at the part it breaks"
    requirement: SIWE-04
    verification:
      - kind: unit
        ref: "repos/siwe_login/tests/src/Unit/SpruceidParsingTest.php (OK (48 tests, 67 assertions))"
        status: pass
    human_judgment: false
  - id: D3
    description: "Timestamp precision contract: :60 in each field and hour 24 rejected; 9-digit fraction truncates to .123456 in UTC while the raw text round-trips"
    requirement: SIWE-04
    verification:
      - kind: unit
        ref: "repos/siwe_login/tests/src/Unit/SiweEdgeCaseTest.php (timestamp cases + testNineDigitFractionRoundTrips)"
        status: pass
    human_judgment: false
  - id: D4
    description: "Byte-exact serializer: serialize(parse(m)) === m for all 19 positive parsing vectors"
    requirement: SIWE-04
    verification:
      - kind: unit
        ref: "repos/siwe_login/tests/src/Unit/SpruceidVerificationTest.php#testSerializerParity (19 cases)"
        status: pass
    human_judgment: false
  - id: D5
    description: "Verification vectors: 4 positive verify and 10 negative fail with the vector's own time/domainBinding/matchNonce; recovery byte 0/1 verifies like 27/28"
    requirement: SIWE-04
    verification:
      - kind: unit
        ref: "repos/siwe_login/tests/src/Unit/SpruceidVerificationTest.php#testPositiveVectorVerifies, #testNegativeVectorIsRejected; SiweEdgeCaseTest#testRecoveryByteZeroOneMatchesTwentySevenTwentyEight"
        status: pass
    human_judgment: false
  - id: D6
    description: "EIP-1271 fixtures can't pass EOA verification: lengths asserted first (130 / 132), argent -> FALSE, loopring -> MalformedSignatureException"
    requirement: SIWE-04
    verification:
      - kind: unit
        ref: "repos/siwe_login/tests/src/Unit/SpruceidVerificationTest.php#testEip1271FixtureFailsEoaVerification; jq length check (130, 132)"
        status: pass
    human_judgment: false
  - id: D7
    description: "Out-of-range r (0) or s (n), wrong length, missing 0x, non-hex and bad v bytes all throw MalformedSignatureException, never a raw library exception"
    requirement: SIWE-04
    verification:
      - kind: unit
        ref: "repos/siwe_login/tests/src/Unit/SiweEdgeCaseTest.php#testZeroRIsMalformedSignature, #testSEqualToCurveOrderIsMalformedSignature, #testMalformedSignatureIsRejectedBeforeRecovery (7 cases)"
        status: pass
    human_judgment: false
  - id: D8
    description: "SignatureVerifier keeps the 1.0.x EIP-191/Keccak/secp256k1 steps (moved, not rewritten)"
    requirement: SIWE-04
    verification:
      - kind: other
        ref: "Side-by-side diff in this SUMMARY (comment-stripped diff of SiweMessageValidator::verifySignature vs SignatureVerifier::recoverAddress)"
        status: pass
    human_judgment: true
    rationale: "The diff is mechanical, but judging that the added edge checks don't change the recovery math is a reviewer call"

duration: 9min
completed: 2026-11-04
status: complete
---

# Phase 19 Plan 03: Strict EIP-4361 core (parser, serializer, verifier, conformance) Summary

**siwe_login now has a standards-exact EIP-4361 core in `src/Siwe`: a strict ABNF parser, a byte-exact serializer, the existing secp256k1 recovery moved into `SignatureVerifier` with v 0/1 normalisation, r/s range checks and a typed `MalformedSignatureException`, and `SiweConformance` with an injectable clock. All 62 pinned spruceid vectors pass (48 parsing, 14 verification), plus 19 serializer parity cases, 2 EIP-1271 cases and 15 edge cases.**

## Performance

- **Duration:** about 9 min
- **Started:** 2026-11-04T11:18:46Z
- **Completed:** 2026-11-04T11:27Z
- **Tasks:** 2 of 2
- **Files created or modified:** 16, all in the siwe_login clone (plus this SUMMARY in fresh3)

## Accomplishments

- Fixtures (clone `3ea928b`): the five spruceid files at `911f6f2c73ef24deac73fec2f6b84930721d2fb4`, byte-identical to upstream (`cmp` exit 0 for all five, checked twice), with `tests/fixtures/spruceid/README.md` recording source, SHA, retrieval date, per-file SHA-256 and the MIT election plus licence text.
- Parser (clone `a9507b1`): every negative vector is rejected at the part it breaks (probe output: missing fields at their own line, out-of-order optional fields as "unexpected content", `#notrfc4501` at domain, lowercase address at checksum, the split statement at layout, invalid URIs and resources, `Version: 3`, `Chain ID: ?`, 7-char nonce, the three non-ISO timestamps).
- Verifier and conformance (clone `b4397f9`): the 10 verification negatives each fail at their own check (expired x2, domain binding, nonce binding, not yet valid, malformed signature (131 hex), wrong signature, and the three `-02-31` dates at the parser). Argent recovers to `0x41784c6f...` instead of `0xa5b3a538...` (FALSE); loopring (132 hex) throws `MalformedSignatureException` with no previous exception.
- Mutation check: with the r/s range check disabled, `testSEqualToCurveOrderIsMalformedSignature` fails ("exception ... is thrown" not met), so elliptic-php would have returned FALSE for s = n. r = 0 is caught by the recovery wrap (the library throws). The file was restored and `cmp`-verified.
- Kernel tracer `LoginHappyPathTest` still passes after the exception change: `OK (2 tests, 24 assertions)`.

## Task Commits

siwe_login clone (local `1.0.x`, nothing pushed):

1. **Task 1 RED:** `3ea928b` test: spruceid parsing vectors and timestamp edge cases (SIWE-04)
2. **Task 1 GREEN:** `a9507b1` feat: strict EIP-4361 parser + SiweMessage (SIWE-04)
3. **Task 2 RED:** `7931718` test: spruceid verification vectors (SIWE-04)
4. **Task 2 GREEN:** `b4397f9` feat: EIP-4361 serializer, signature verifier, conformance checks (SIWE-04)

fresh3: no code commits (the plan says "No fresh3 commits"). Only this SUMMARY and the state/roadmap update are committed in fresh3. **Measured fresh3 count:** `git rev-list --count 17f7318..HEAD` = 0 at SUMMARY write time. Clone count: `git -C repos/siwe_login rev-list --count 22d8e9a..HEAD` = 4.

## Files Created/Modified (all under repos/siwe_login)

- `src/Siwe/SiweMessage.php` - readonly value object per the interfaces block; `issuedAtTime()`, `expirationTimeValue()`, `notBeforeTime()` truncate fractions to 6 digits with `(\.\d{6})\d+` and return UTC.
- `src/Siwe/SiweMessageParser.php` - strict parser; also exposes `HEADER_SUFFIX` and a static `toChecksumAddress()`.
- `src/Siwe/SiweMessageSerializer.php` - exact EIP-4361 text.
- `src/Siwe/SignatureVerifier.php` - non-final; `recoverAddress()` and `verify()`.
- `src/Siwe/SiweConformance.php` - `checkTimeWindow()` and `verify()`.
- `src/Exception/MalformedSignatureException.php` - extends `InvalidSiweMessageException`, default message "Malformed signature".
- `src/Exception/InvalidSiweMessageException.php` - logs only when a logger service exists (Deviation 1).
- `tests/fixtures/spruceid/*.json` + `README.md` - pinned vectors and provenance.
- `tests/src/Unit/SpruceidParsingTest.php` (48), `SpruceidVerificationTest.php` (35), `SiweEdgeCaseTest.php` (17).

## Side-by-side: verifySignature (1.0.x) vs SignatureVerifier::recoverAddress

Comment- and blank-stripped `diff` of `SiweMessageValidator.php` lines 184-232 (left, `<`) against `SignatureVerifier::recoverAddress()` (right, `>`). Lines that don't appear are identical in both: the `r`/`s`/`v` substr/hexdec extraction, `new EC('secp256k1')`, the `$sign` array, `$recid = $v - 27`, `recoverPubKey($message_hash, $sign, $recid)`, `hex2bin($pubKey->encode('hex'))`, `substr($pubKeyBin, 1)` and `Keccak::hash($pubKeyWithoutPrefix, 256)`.

```
1,6c1,3
< protected function verifySignature(string $message, string $signature, string $address): bool {
< $message_prefix = "\x19Ethereum Signed Message:\n" . strlen($message);
< $prefixed_message = $message_prefix . $message;
< $message_hash = Keccak::hash($prefixed_message, 256);
< if (substr($signature, 0, 2) === '0x') {
< $signature = substr($signature, 2);
---
> public function recoverAddress(string $message, string $signature): string {
> if (!preg_match('/^0x([0-9a-fA-F]{130})$/D', $signature, $matches)) {
> throw new MalformedSignatureException();
7a5
> $signature = strtolower($matches[1]);
10a9,21
> if (!in_array($v, [0, 1, 27, 28], TRUE)) {
> throw new MalformedSignatureException();
> }
> if ($v < 27) {
> $v += 27;
> }
> $zero = str_repeat('0', 64);
> if ($r === $zero || $s === $zero || strcmp($r, self::CURVE_ORDER) >= 0 || strcmp($s, self::CURVE_ORDER) >= 0) {
> throw new MalformedSignatureException();
> }
> $message_prefix = "\x19Ethereum Signed Message:\n" . strlen($message);
> $prefixed_message = $message_prefix . $message;
> $message_hash = Keccak::hash($prefixed_message, 256);
14,16c25
< if ($recid < 0 || $recid > 3) {
< throw new InvalidSiweMessageException('Invalid recovery ID: ' . $v);
< }
---
> try {
18a28,31
> }
> catch (\Throwable $e) {
> throw new MalformedSignatureException('Malformed signature', 0, $e);
> }
21,25c34
< $recovered_address = '0x' . substr($address_hash, 24);
< if (strtolower($recovered_address) !== strtolower($address)) {
< throw new InvalidSiweMessageException('Signature verification failed');
< }
< return TRUE;
---
> return '0x' . substr($address_hash, 24);
```

Reading the diff: the EIP-191 prefix and Keccak hash lines are identical, moved below the new pre-checks. The `0x` strip became a required prefix plus exact length. The old `recid` range check is replaced by the stricter v set. The address comparison moved to `verify()`, which now returns FALSE (with `hash_equals`) instead of throwing, as the interface specifies. `SiweMessageValidator` itself is untouched (19-04 wires it).

## TDD Gate Compliance

The RED/GREEN commits are in the clone, with the plan's own message style (`test: ...` / `feat: ...`), so the `test(19-03):` / `feat(19-03):` log grep in fresh3 finds nothing. Order in the clone: `3ea928b` (test) -> `a9507b1` (feat) -> `7931718` (test) -> `b4397f9` (feat); each GREEN descends from its RED.

- **Task 1 RED:** `SpruceidParsingTest` 48 tests: 19 errors and 29 failures, all `Class "Drupal\siwe_login\Siwe\SiweMessageParser" not found`; `SiweEdgeCaseTest` 6 tests failing on the same missing class. `gsd-tools check tdd-red-evidence` on the JUnit report returned `INVALID_RED / no_target_test_failure`. Semantic assessment: the target tests executed and failed only because the SUT class doesn't exist yet. That is the RED shape the plan specifies ("see them fail (class missing)") for a greenfield class, not a setup fault; no stub classes were written to manufacture assertion failures.
- **Task 2 RED:** Unit directory 106 tests: 36 errors and 10 failures, all from missing `SiweMessageSerializer`, `SignatureVerifier` or `MalformedSignatureException`; the 59 Task 1 and 19-01 tests still passed. Same semantic assessment.
- **GREEN:** `SpruceidParsingTest` `OK (48 tests, 67 assertions)`; Unit directory `Tests: 106, Assertions: 150, Skipped: 1` (the skip is 19-01's EnsResolverTest case (e), web3p absent).
- **REFACTOR:** none needed.

## Verification results

All PHPUnit commands ran through `repos/run-phpunit.sh` (DDEV's built webserver image on the DDEV network, tree bind-mounted live), in place of `ddev exec vendor/bin/phpunit -c html/core/phpunit.xml`.

| Check | Result |
|-------|--------|
| `run-phpunit.sh repos/siwe_login/tests/src/Unit/SpruceidParsingTest.php` | `OK (48 tests, 67 assertions)` |
| `run-phpunit.sh repos/siwe_login/tests/src/Unit/SiweEdgeCaseTest.php` (after Task 1) | `OK (6 tests, 9 assertions)` (>= 5) |
| `grep -c 911f6f2c... README.md` and `jq length parsing_negative.json` = 29 | 3, pass |
| `run-phpunit.sh repos/siwe_login/tests/src/Unit` | `Tests: 106, Assertions: 150, Skipped: 1`, exit 0, no FAILURES (>= 90) |
| eip1271 lengths (jq) and `grep -c MalformedSignatureException SignatureVerifier.php` | 130, 132, 8 |
| `cmp` of all five fixtures against upstream @ 911f6f2c | exit 0 x5 (before the RED commit and after Task 2) |
| `grep -rc strtotime repos/siwe_login/src/Siwe` | 0 for every file |
| `LoginHappyPathTest` (Kernel) after the exception change | `OK (2 tests, 24 assertions)` |
| composer.json / composer.lock shasums | unchanged (`1c5b048...`, `95af842...`) |

## Decisions Made

See `key-decisions` above. In short: log guard in the base exception, explicit r/s range check, narrowed v set, leading-zero chain IDs rejected, ABNF statement charset enforced, empty `Resources:` accepted without round-trip.

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 3 - Blocking] InvalidSiweMessageException needed a container**
- **Found during:** Task 1 GREEN, first run
- **Issue:** the constructor calls `\Drupal::logger()`. In a plain PHPUnit `TestCase` all 29 negatives died with a container error at `InvalidSiweMessageException.php:12` instead of the expected exception.
- **Fix:** log only when `\Drupal::hasService('logger.factory')`. In a full Drupal request it still logs as before.
- **Files modified:** `repos/siwe_login/src/Exception/InvalidSiweMessageException.php` (not in the plan's file list)
- **Verification:** 48/48 parsing vectors; Kernel `LoginHappyPathTest` still green.
- **Committed in:** `a9507b1`

**2. [Rule 2 - Missing critical] Explicit r/s range check in SignatureVerifier**
- **Found during:** Task 2 GREEN (read `EC::recoverPubKey()` first)
- **Issue:** the plan expected wrapping `recoverPubKey()` to turn out-of-range r/s into `MalformedSignatureException`. elliptic-php 1.0.12 has no range check, so s = n recovers a garbage point and `verify()` would return FALSE. That would skip 19-05's classifier, which the plan's truth forbids.
- **Fix:** reject r or s outside [1, n-1] before any EC work (fixed-width hex compare). The wrap is kept for other library failures (r = 0 is caught there too).
- **Verification:** mutation check above: guard off -> the s = n test fails; guard on -> passes.
- **Committed in:** `b4397f9`

**3. [Rule 1 - Bug, own code] Offset capture-group index in the date check**
- **Found during:** Task 1 GREEN. "timezone not utc" errored with `Undefined array key 9` (the fraction group is non-capturing). Fixed to groups 7/8 before the GREEN commit.

**4. [Orchestrator fact 1] PHPUnit via `repos/run-phpunit.sh` instead of `ddev exec`**
- DDEV is half-started (host mkcert missing). Every verify command ran through the equivalent runner with the absolute config path. The literal `ddev exec` form is deferred to Tom.

**5. [Process] RED evidence classifier verdict INVALID_RED**
- See TDD Gate Compliance. Recorded as is; GREEN went ahead on the plan's explicit "class missing" RED definition.

**6. [Scope, test additions] Extra edge cases beyond the plan's minimum**
- `SiweEdgeCaseTest` has 17 tests, not 7: a control test that the base message parses, the 9-digit round trip (needs the Task 2 serializer, so it landed in Task 2), v 0/1 vs 27/28 equality (including upper-case hex), and 7 malformed shapes that must throw with no previous exception (proving the pre-check, not recovery, rejected them).

---

**Total deviations:** 6 (1 blocking fix, 1 missing-critical fix, 1 own-code bug, 1 environment, 1 process, 1 test scope)
**Impact on plan:** every must-have truth holds. The base exception change and the range check are both needed for the typed-exception contract that 19-05 depends on.

## Open edges for verify-phase (SIWE-04, outside the vectors)

- **Empty `Resources:` section.** Accepted (ABNF allows zero items), but `serialize(parse(m))` drops the bare header, so that one input doesn't round-trip. `siwe-browser-wrapper.js` emits a bare header when `resources` is `[]` (`if (this.resources)` is truthy for an empty array). 19-04 owns that JS: emit the header only when non-empty. The parse is still correct; only parity is affected.
- **`SiweConformance::verify()` trusts the caller to pass the SiweMessage parsed from the same `$message`.** It does not re-serialize to compare. 19-04's validator must parse the signed text once and pass both together.
- **Statement charset** is the ABNF set (ASCII reserved/unreserved/space). A site-configured statement with non-ASCII characters or `"` would be rejected. The module's built-in statements ("Sign in with Ethereum to Drupal") are fine.
- **Chain ID with leading zeros** is rejected (spec allows `1*DIGIT`); fail closed for byte-exactness.
- **High-s signatures** (s > n/2) are accepted, like spruceid/ethers; malleability doesn't matter once the nonce is single-use (19-04).

## Issues Encountered

None beyond the deviations.

## Deferred to Tom

1. **Literal `ddev exec` verify form:** once mkcert is back and `ddev start` completes, run `ddev exec vendor/bin/phpunit -c /var/www/html/html/core/phpunit.xml repos/siwe_login/tests/src/Unit` and confirm it matches `Tests: 106, Assertions: 150, Skipped: 1`.
2. **Clone commit trailers:** the four new clone commits (`3ea928b`, `a9507b1`, `7931718`, `b4397f9`) carry `Co-Authored-By: Claude ...` and `Claude-Session:` trailers, like 19-01's. Strip them before any push to drupal.org if you don't want them there.
3. **Nothing pushed:** the clone's `1.0.x` is now 8 commits ahead of `origin/1.0.x` (39d0642). The push stays with you (and with 19-08).

## User Setup Required

None. No external service configuration.

## Next Phase Readiness

- 19-04 can wire `SiweMessageParser`, `SiweConformance::checkTimeWindow()` and `SignatureVerifier` into `SiweMessageValidator` (parse once, policy, nonce consume, then verify), and register `siwe_login.signature_verifier` (19-11 expects that service id).
- 19-05 can catch `MalformedSignatureException` from `SignatureVerifier::verify()` after nonce consumption; loopring-style 66-byte signatures and out-of-range r/s land there.
- SIWE-04 is shared with later 19-xx plans; `requirements.ready-ids` reports it blocked, so it is not marked complete here.

---
*Phase: 19-siwe-hardening-waap-login-threat-model*
*Completed: 2026-11-04*

## Self-Check: PASSED

All 15 created files and the modified exception exist in the clone; clone commits 3ea928b, a9507b1, 7931718, b4397f9 are ancestors of the clone HEAD; composer files unchanged.
