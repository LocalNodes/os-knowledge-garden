---
phase: 19-siwe-hardening-waap-login-threat-model
plan: 04
subsystem: auth
tags: [siwe, eip-4361, replay, nonce, private-tempstore, lock, csrf, ens, phpunit, kernel-test, node-vm]

requires:
  - phase: 19-01
    provides: "siwe_login clone on 1.0.x, Kernel harness, red ReplayTest (22d8e9a), DDEV-equivalent PHPUnit runner"
  - phase: 19-03
    provides: "SiweMessageParser, SiweMessageSerializer, SignatureVerifier, SiweConformance::checkTimeWindow(), MalformedSignatureException"
provides:
  - "SiweNonceStore (siwe_login.nonce_store): issue()/consume() over tempstore.private, per-session binding token 'siwe_login.nonce_binding', slot siwe_nonce:<sha256>, lock siwe_login_nonce:<sha256>, own nonce_ttl, fail closed; currentBinding() for 19-13; protected buildRecord()/write() seams"
  - "VerifiedSiweLogin value object (address, message, rawMessage, ensName; toArray() = address, message, ensName, chainId)"
  - "SiweMessageValidator::validateMessage(string, string): VerifiedSiweLogin, fixed order parse > domain > URI > chainId > time window > nonce consume > signature > ENS"
  - "SiweAuthService::authenticate(VerifiedSiweLogin) with no second validation"
  - "GET /siwe/nonce?address= contract {nonce, domain, uri, chainId, statement, issuedAt, expirationTime}, no-store; POST /siwe/verify JSON-only, message+signature only"
  - "Services siwe_login.nonce_store, siwe_login.message_parser, siwe_login.signature_verifier; config expected_uri, chain_id, chain_rpc_url (+ schema, settings form)"
  - "Test helpers SiweKernelTestBase::replaceClock(float), seedNonce(), resetSiweServices(), getNonceResponse()"
  - "ReplayTest green, unchanged since 22d8e9a (19-REPLAY-GREEN.txt)"
  - "Both JS clients build byte-identical EIP-4361 text from /siwe/nonce fields, with Expiration Time"
affects: [19-05, 19-06, 19-10, 19-11, 19-13]

actuals:
  tokens: 28422
  tasks: 3
  commits: 4
  clone_commits: 7
plan_head_before: e054d4b835d543567c7b4028c13079c47f03523b
plan_head_after: 3e6f6c76735884e5a60a2382d63f8ae65515cd65
clone_head_before: b4397f9
clone_head_after: ae7791c

tech-stack:
  added: []
  patterns:
    - "Session binding is explicit (random token in a session attribute, sha256 in key and record), never inferred from the PrivateTempStore owner"
    - "Validate once per request; the VerifiedSiweLogin result is the only source of address and ENS downstream"
    - "Message times compared at microsecond precision against getCurrentMicroTime(); nonce times in whole seconds"
    - "Kernel tests swap a dependency, then resetSiweServices() so nonce store, validator and auth service are rebuilt"

key-files:
  created:
    - repos/siwe_login/src/Service/SiweNonceStore.php
    - repos/siwe_login/src/Siwe/VerifiedSiweLogin.php
    - repos/siwe_login/tests/src/Kernel/NonceStoreTest.php
    - repos/siwe_login/tests/src/Kernel/MessagePolicyTest.php
    - repos/siwe_login/tests/src/Kernel/EndpointContractTest.php
    - .planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-REPLAY-GREEN.txt
    - .planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-js-message-parity.mjs
    - .planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-js-message-roundtrip.php
  modified:
    - repos/siwe_login/src/Service/SiweMessageValidator.php
    - repos/siwe_login/src/Service/SiweAuthService.php
    - repos/siwe_login/src/Controller/SiweAuthController.php
    - repos/siwe_login/src/Form/SiweSettingsForm.php
    - repos/siwe_login/siwe_login.services.yml
    - repos/siwe_login/siwe_login.routing.yml
    - repos/siwe_login/config/install/siwe_login.settings.yml
    - repos/siwe_login/config/schema/siwe_login.schema.yml
    - repos/siwe_login/js/siwe-login.js
    - repos/siwe_login/js/siwe-web3onboard.js
    - repos/siwe_login/js/siwe-browser-wrapper.js
    - repos/siwe_login/tests/src/Kernel/SiweKernelTestBase.php

key-decisions:
  - "The nonce statement is 'Sign in to <site name>' only when that text fits the EIP-4361 statement charset; otherwise (no name, non-ASCII, quotes) the module default 'Sign in with Ethereum to Drupal' is used, so a site name can never make every login unparseable"
  - "The validator lets typed exceptions propagate (no blanket re-wrap), so MalformedSignatureException reaches 19-05 intact; an ENS resolver exception counts as 'could not resolve' and discards the claim"
  - "Only the first 'ens:' resource is an ENS claim; other resources are allowed and ignored by the ENS step"
  - "GET /siwe/nonce answers 500 (not a message with an empty domain) when expected_domain is empty; the validator also fails closed on it"
  - "Domain and URI port must match exactly (https://siwe.test and https://siwe.test:443 are different origins); a domain or URI with userinfo never matches"
  - "pending_siwe_data keeps the raw signed text under 'message', because the 19-06-owned email consumers still parse it; ensName in it is the verified value or NULL"

patterns-established:
  - "SiweKernelTestBase::fieldsFor() builds messages from the server's /siwe/nonce response when the nonce came from requestNonce(), else from site defaults"
  - "Protected-seam test access via Closure::call on the real service (seedNonce), never a re-implemented record shape"

requirements-completed: []

coverage:
  - id: D1
    description: "Single-use nonce bound to session and address: reuse, other session, two authenticated sessions of one UID, no binding token, other address, TTL boundary (accepted at +ttl, rejected at +ttl+1), lock failure, re-issue overwrite, session-slot lock name, currentBinding() each tested"
    requirement: SIWE-01
    verification:
      - kind: integration
        ref: "repos/siwe_login/tests/src/Kernel/NonceStoreTest.php (OK (12 tests, 78 assertions)); mutation: tempstore key ignoring the binding fails testTwoAuthenticatedSessionsOfOneUserAreSeparate"
        status: pass
    human_judgment: false
  - id: D2
    description: "Policy runs on the signed fields only, one test per case: wrong domain, URI, chainId, expired, missing Expiration Time, TTL too long, TTL equal accepted, now == exp rejected, notBefore future, issuedAt skew (+31 rejected, +30 accepted), fractional clock T+0.4/T+0.6, 9-digit fraction truncation, empty expected_domain, derived expected_uri, host case, port, pre-beta5 config"
    requirement: SIWE-02
    verification:
      - kind: integration
        ref: "repos/siwe_login/tests/src/Kernel/MessagePolicyTest.php (OK (29 tests, 130 assertions)); mutation: whole-second now() fails testFractionalExpiryAfterIsRejected and testNineDigitFractionIsComparedAfterTruncation"
        status: pass
    human_judgment: false
  - id: D3
    description: "Nonce rejection happens before any signature recovery (SignatureVerifier spy: 0 calls on nonce failure, 1 on success)"
    requirement: SIWE-01
    verification:
      - kind: integration
        ref: "repos/siwe_login/tests/src/Kernel/MessagePolicyTest.php#testNonceFailureSkipsSignatureRecovery"
        status: pass
    human_judgment: false
  - id: D4
    description: "ENS on the direct path is the validator's verified name only: forward match kept, mismatch rejected, NULL lookup / unavailable resolver / validation off discard the claim, non-ens resources accepted; the controller and auth service no longer read 'ens:' from the raw message"
    requirement: SIWE-02
    verification:
      - kind: integration
        ref: "MessagePolicyTest ENS cases (6); EndpointContractTest#testUnverifiedEnsClaimIsNotUsedForTheUsername, #testUnverifiedEnsClaimDoesNotSkipUsernameCreation; grep -cF \"'ens:'\" controller/auth service = 0/0"
        status: pass
    human_judgment: false
  - id: D5
    description: "Nonce endpoint contract (EIP-55 address required, 400 otherwise; all signed fields; no-store) and verify contract (application/json only, 415 otherwise; message+signature only; pending_siwe_data = VerifiedSiweLogin::toArray(); binding survives login's session migrate)"
    requirement: SIWE-01
    verification:
      - kind: integration
        ref: "repos/siwe_login/tests/src/Kernel/EndpointContractTest.php (OK (11 tests, 74 assertions))"
        status: pass
    human_judgment: false
  - id: D6
    description: "ReplayTest from 19-01 passes unchanged (D-06 green half); full siwe_login suite green"
    requirement: SIWE-04
    verification:
      - kind: integration
        ref: "19-REPLAY-GREEN.txt (OK (2 tests, 15 assertions) at clone a28c979); git -C repos/siwe_login diff 22d8e9a HEAD -- tests/src/Kernel/ReplayTest.php empty; run-phpunit.sh repos/siwe_login/tests: Tests: 162, Assertions: 469, Skipped: 1"
        status: pass
    human_judgment: false
  - id: D7
    description: "Both JS clients build byte-identical EIP-4361 text from one set of /siwe/nonce fields, with Expiration Time right after Issued At, and the text round-trips byte for byte through SiweMessageParser and SiweMessageSerializer"
    requirement: SIWE-02
    verification:
      - kind: other
        ref: "node 19-js-message-parity.mjs repos/siwe_login (exit 0) + php8.3 19-js-message-roundtrip.php (PARITY_OK); ad-hoc: resources [] / ens: resource / no statement also SAME + PARITY_OK"
        status: pass
    human_judgment: false
  - id: D8
    description: "Browser-wallet login on the DDEV site (MetaMask through the SIWE button): prompt shows the site domain and server chain id, login succeeds without a chain switch"
    requirement: SIWE-02
    verification: []
    human_judgment: true
    rationale: "Plan <human-check>; needs a running DDEV router (mkcert missing tonight) and a browser wallet, so it was not run. Deferred to Tom / verify-phase UAT"

duration: 27min
completed: 2026-11-04
status: complete
---

# Phase 19 Plan 04: Session-bound single-use nonce, signed-fields-only validation, replay fixed Summary

**The siwe_login replay bug is fixed. A SIWE login now needs a nonce that is single-use and bound to the browser session (an explicit token in the session) and to the address. The nonce is consumed under a session-slot lock before any signature recovery. Only the signed message's domain, URI origin, chain ID and expiry are checked (expiry at microsecond precision), and the request is validated exactly once. `/siwe/nonce` supplies every field both JS clients sign. ReplayTest, red since 19-01, passes unchanged.**

## Performance

- **Duration:** about 27 min
- **Started:** 2026-11-04T11:34:25Z
- **Completed:** 2026-11-04T12:01Z
- **Tasks:** 3 of 3
- **Files created or modified:** 20 (17 in the siwe_login clone, 3 in fresh3), plus this SUMMARY

## Accomplishments

- **SiweNonceStore** (clone `13525df`): one pending nonce per browser session in `tempstore.private` under `siwe_nonce:<sha256(token)>`. The token is `bin2hex(random_bytes(32))` in the session attribute `siwe_login.nonce_binding`, created on first `issue()`. `consume()` deletes the record unconditionally, then requires `hash_equals` on binding and nonce, the lowercase address and `now <= expires`. Both operations lock `siwe_login_nonce:<sha256(token)>` (acquire, wait once, acquire, else fail closed). A pushed request without a session counts as "no token" and is rejected.
- **Validator** (clone `e89dd9b`): `validateMessage(string $message, string $signature): VerifiedSiweLogin`. It parses once with the strict 19-03 parser, then checks the domain (host case-insensitive, port exact), the URI origin (an empty `expected_uri` derives `https://<each expected_domain>`) and `chain_id` (NULL means 1). `Expiration Time` is required, and the time checks are `SiweConformance::checkTimeWindow()` at a microsecond `now` built from `getCurrentMicroTime()` through `createFromFormat('U.u', ...)`, `issuedAt <= now+30s`, `exp - issuedAt <= message_ttl` and `now - issuedAt <= message_ttl`. Then come `consume()`, `SignatureVerifier::verify()` and the ENS step. The client-field merge, `strtotime`, the cache nonce lookup and the fixed 300 s age check are gone (grep: 0 and 0).
- **Controller and auth service** (clone `a28c979`): `getNonce` requires an EIP-55 address and returns all seven fields with `Cache-Control: no-store`; the route has `no_cache: TRUE`. `verify` returns 415 for anything but JSON, reads only `message` and `signature`, validates once and passes the `VerifiedSiweLogin` to the email and username branches, `pending_siwe_data` and `authenticate()`. `authenticate()` has no second validation (grep: 0), and `extractEnsNameFromMessage()` is deleted.
- **JS** (clone `a28c979`): both clients fetch `/siwe/nonce?address=<EIP-55>` with `credentials: 'same-origin'`, build the message only from the server's fields (no `window.location`, `eth_chainId` or client clock) and POST `{message, signature}` as JSON. `createSiweMessage` now emits Expiration Time, Not Before and Request ID in EIP-4361 order, plus the serializer's blank-line layout when there is no statement. The wrapper emits `Resources:` only when there is at least one resource.
- **Mutation checks:**
  - A tempstore key that ignores the binding fails `testTwoAuthenticatedSessionsOfOneUserAreSeparate`.
  - A whole-second `now()` fails the T+0.6 test and the 9-digit-fraction test.
  - Both files were restored and checked with `cmp`.
- **Full suite:** `Tests: 162, Assertions: 469, Skipped: 1` (the skip is 19-01's EnsResolverTest case (e), since web3p is absent). ReplayTest alone: `OK (2 tests, 15 assertions)`.

## 19-03's open edges, closed

- **(a) Empty `Resources:`:** `siwe-browser-wrapper.js` now writes the section only when `Array.isArray(this.resources) && this.resources.length > 0`. An ad-hoc check built three extra shapes through both clients (`resources: []`, an `ens:` resource, no statement). All three came out identical and printed `PARITY_OK` through the strict parser and serializer.
- **(b) Parse once, pass both:** `validateMessage()` parses `$message` once. That `$parsed` and the same `$message` string then go together to `consume($parsed->nonce, $parsed->address)` and `SignatureVerifier::verify($message, $signature, $parsed->address)`. `SiweConformance::verify()` isn't used on this path; only `checkTimeWindow()` is.

## Task Commits

siwe_login clone (local `1.0.x`, nothing pushed):

1. **Task 1 RED:** `e19551d` test: nonce store cases (SIWE-01)
2. **Task 1 GREEN:** `13525df` feat: session+address-bound single-use nonce store (SIWE-01)
3. **Task 2 RED:** `fcd2152` test: message policy cases (SIWE-02)
4. **Task 2 GREEN:** `e89dd9b` fix: validate only signed fields, consume nonce before recovery (SIWE-01, SIWE-02)
5. **Task 3 RED:** `f2d3461` test: nonce endpoint fields, JSON-only verify, verified-only hand-offs
6. **Task 3 GREEN:** `a28c979` fix: validate once, verified-only hand-offs, nonce endpoint returns signed fields (SIWE-01, SIWE-02)
7. **Follow-up test:** `ae7791c` test: nonce binding survives the session migrate on login

fresh3 (main):

- `3e6f6c7` test(19): record green replay run (D-06), containing 19-REPLAY-GREEN.txt, 19-js-message-parity.mjs and 19-js-message-roundtrip.php

**Measured fresh3 count:** `git rev-list --count e054d4b..HEAD` = 4 at SUMMARY time. Three of those (`70493e0`, `374945c`, `2ccb028`) are the concurrent Phase 22 session's commits; this plan's only fresh3 code commit is `3e6f6c7`. Clone: `git -C repos/siwe_login rev-list --count b4397f9..HEAD` = 7. `19-REPLAY-RED.txt` (`cc55e56`) comes before `19-REPLAY-GREEN.txt` (`3e6f6c7`) in fresh3's history.

## Files Created/Modified

Clone (`repos/siwe_login`):
- `src/Service/SiweNonceStore.php` (new): the nonce primitive described above.
- `src/Siwe/VerifiedSiweLogin.php` (new): the validate-once result.
- `src/Service/SiweMessageValidator.php`: rewritten around the fixed order. The lenient `parseSiweMessage()` is kept (marked deprecated) for 19-06.
- `src/Controller/SiweAuthController.php`: the nonce contract and the JSON-only, validate-once verify. The constructor now takes the nonce store and the time service instead of the cache.
- `src/Service/SiweAuthService.php`: `authenticate(VerifiedSiweLogin)` and `authenticateUser(VerifiedSiweLogin)`. `generateNonce()` is marked deprecated.
- `src/Form/SiweSettingsForm.php`: `expected_uri`, `chain_id` and `chain_rpc_url` fields, with code defaults.
- `siwe_login.services.yml`, `siwe_login.routing.yml`, `config/install/siwe_login.settings.yml`, `config/schema/siwe_login.schema.yml`.
- `js/siwe-login.js`, `js/siwe-web3onboard.js`, `js/siwe-browser-wrapper.js`.
- `tests/src/Kernel/NonceStoreTest.php` (12), `MessagePolicyTest.php` (29), `EndpointContractTest.php` (11); `SiweKernelTestBase.php` (helpers).

fresh3: `19-REPLAY-GREEN.txt`, `19-js-message-parity.mjs`, `19-js-message-roundtrip.php`.

## TDD Gate Compliance

The RED/GREEN commits live in the clone and use the plan's own message text (`test: ...`, `feat: ...`, `fix: ...`). So a fresh3 log grep for `test(19-04):`/`feat(19-04):` finds nothing, and the Task 2 and Task 3 GREEN commits are `fix:` as the plan words them. Each GREEN descends from its RED. `tdd_mode` is false in init, so the classifier gate was not run. Semantic RED assessment per task:

- **Task 1:** 12 errors, all `Class "Drupal\siwe_login\Service\SiweNonceStore" not found` or `non-existent service "siwe_login.nonce_store"`. All 12 tests ran and failed only because the class under test didn't exist yet. Raw JUnit is in the gitignored `repos/.parity/nonce-red.xml`.
- **Task 2:** 28 `TypeError`s (`validateMessage(): Argument #1 ($message_data) must be of type array, string given`) and 1 assertion failure (the other-key signature case got a TypeError, not the expected exception). The contract the task introduces didn't exist yet. Raw output is in `repos/.parity/policy-red.txt`.
- **Task 3:** 8 errors (the old validator signature) and 3 assertion failures on 1.0.x behaviour: the nonce came back 200 without an address, 200 for a non-checksummed address, and the response was cacheable (`no-cache, private`, no `no-store`). The parity script printed `JS_PARITY_FAIL clients differ` because `createSiweMessage` stopped at `Issued At:`.
- **REFACTOR:** none.

## Verification results

All PHPUnit runs went through `repos/run-phpunit.sh` (DDEV's built webserver image, DDEV network, tree bind-mounted live).

| Check | Result |
|-------|--------|
| `run-phpunit.sh .../Kernel/NonceStoreTest.php` (>= 11 tests) | `OK (12 tests, 78 assertions)` |
| grep `siwe_login.nonce_binding` / `request_stack` / `function currentBinding` | 2 / 1 / 1 |
| `grep -c chain_id` schema; services register the three ids | 2; 3 |
| `run-phpunit.sh .../Kernel/MessagePolicyTest.php` | `OK (29 tests, 130 assertions)` |
| `siwe_nonce_lookup` / `strtotime` in the validator | 0 / 0 |
| `run-phpunit.sh repos/siwe_login/tests` | `Tests: 162, Assertions: 469, Skipped: 1`, exit 0, no FAILURES/ERRORS |
| `grep -c '^OK (' 19-REPLAY-GREEN.txt`; `messageValidator->validateMessage` in the auth service | 1; 0 |
| `'ens:'` in controller / auth service | 0 / 0 |
| `siwe/nonce?address=` in both clients; `Expiration Time` in web3onboard; `expirationTime` in siwe-login | pass |
| `node 19-js-message-parity.mjs repos/siwe_login` + `19-js-message-roundtrip.php` | exit 0, `PARITY_OK` |
| `git -C repos/siwe_login diff 22d8e9a HEAD -- tests/src/Kernel/ReplayTest.php` | empty |
| Verify bodies in both JS clients | `{message, signature}` only |
| composer.json / composer.lock shasums | unchanged (`1c5b048...`, `95af842...`) |

## Decisions Made

See `key-decisions` above. **BC note for the drupal.org release:**
- `SiweAuthController::__construct()` and `SiweMessageValidator::__construct()` changed signature.
- `validateMessage()` now takes `(string, string)` and returns `VerifiedSiweLogin`.
- `SiweAuthService::authenticate()` and `authenticateUser()` now take a `VerifiedSiweLogin`.
- Nothing in fresh3 outside the module calls any of these (grep over `html/modules/custom`, `html/profiles` and `repos`).

## Deviations from Plan

### Auto-fixed Issues

**1. [Orchestrator fact 1] PHPUnit via `repos/run-phpunit.sh` instead of `ddev exec`**
- DDEV is half-started (host mkcert missing). Every `ddev exec vendor/bin/phpunit -c html/core/phpunit.xml X` was run as `repos/run-phpunit.sh X`. The literal form is deferred to Tom and recorded in `.planning/WINDOWS.md`.

**2. [Rule 3 - Blocking] Parity round trip without `ddev drush php:eval`**
- **Issue:** `ddev drush` can't run, and the web container's tree is the unsynced Mutagen volume, so drush there would read stale code.
- **Fix:** new fresh3 file `19-js-message-roundtrip.php`. It loads composer's autoloader, maps `Drupal\siwe_login\` to the clone's `src/`, and prints `PARITY_OK` when `serialize(parse(m)) === m` and Expiration Time is present. It ran in the DDEV image with the same docker pattern as the runner.
- **Committed in:** `3e6f6c7`

**3. [Rule 3 - Blocking] The parity script can't use `createRequire()`**
- **Issue:** fresh3's root `package.json` declares `"type": "module"`, so Node loads `siwe-browser-wrapper.js` as ESM. Its UMD then takes the global branch and exports nothing (`JS_PARITY_FAIL ... does not export SiweMessage`).
- **Fix:** the wrapper is evaluated in a `node:vm` context with a CommonJS `module`/`exports` shim, which is exactly the plan's CommonJS path, independent of the package type. siwe-web3onboard.js is evaluated in a vm context as the plan specifies. Node built-ins only.
- **Committed in:** `3e6f6c7`

**4. [Rule 2 - Missing critical] Statement fallback for site names that can't be signed**
- **Issue:** 19-03's parser enforces the EIP-4361 statement charset. "Sign in to " followed by a site name containing non-ASCII characters or `"` would make every message unparseable, so every login would fail.
- **Fix:** use "Sign in to <name>" only when it matches the charset; otherwise use "Sign in with Ethereum to Drupal" (the previous default). Tested both ways.
- **Committed in:** `a28c979`

**5. [Rule 2 - Missing critical] `getNonce` returns 500 when `expected_domain` is empty**
- Instead of returning a message with an empty domain. Committed in `a28c979`.

**6. [Plan order] `replaceClock()` pulled into Task 1**
- NonceStoreTest's TTL boundary needs the settable clock, so `replaceClock(float)` and `resetSiweServices()` landed in the Task 1 RED commit (`e19551d`) rather than Task 2. `seedNonce()` and the config defaults landed in Task 2 as planned.

**7. [Scope, test addition] `EndpointContractTest.php` (not in the plan's file list)**
- Task 3's behaviours needed a home: nonce 400s, no-store, text/plain 415, extra keys ignored, verified-only hand-off, unverified ENS on the direct path. 11 tests.
- A follow-up assertion (`ae7791c`) proves the binding token survives `user_login_finalize()`'s session migrate, which 19-13 relies on. In Kernel tests the request session is the container's `session` service, so the migrate really runs on it.

**8. [Scope] Extra cases beyond the plan's behaviour list**
- MessagePolicyTest also covers:
  - a valid-message control;
  - an issuedAt exactly 30 s ahead (accepted);
  - a signature by another key;
  - `seedNonce()` single use;
  - ENS with validation off.
- NonceStoreTest splits the TTL boundary into two methods (12 tests, not 11).

**9. [Process] fresh3 commit on `main`**
- Same as 19-01: sequential dispatch on the shared tree, with the pin guard and detached-HEAD check run before every commit. Clone commits were made with `git -C repos/siwe_login`.

---

**Total deviations:** 9 (2 environment blockers, 2 missing-critical fixes, 1 orchestrator fact, 1 plan order, 2 test scope, 1 process)
**Impact on plan:** every must-have truth holds. Two are not run tonight: the literal `ddev exec`/`ddev drush` forms (equivalent runs done) and the MetaMask human check.

## Precondition

The Task 1 `<precondition>` (`ddev describe` shows web running and `html/core/phpunit.xml` exists) was checked read-only. `ddev-fresh3-web` and `ddev-fresh3-db` report `running` (`docker inspect`) and `html/core/phpunit.xml` exists. `ddev describe` itself reports the project not running because of the partial start (19-01 Deviation 3), so the test infrastructure precondition was taken as met through the equivalent runner, per orchestrator fact 1.

## Issues Encountered

- PHPUnit's `TestCase::at()` collided with a private `at()` helper in MessagePolicyTest (fatal at load time); renamed it `ts()` before the RED commit.

## Known Stubs

None. `chain_rpc_url` is stored and editable, but nothing reads it yet. That is by design: 19-05 consumes it for contract-wallet checks.

## Deferred to Tom

1. **Literal DDEV forms** (once mkcert is back and `ddev start` completes): run `ddev exec vendor/bin/phpunit -c /var/www/html/html/core/phpunit.xml` on `repos/siwe_login/tests/src/Kernel/NonceStoreTest.php`, then `MessagePolicyTest.php`, then `repos/siwe_login/tests`, and confirm 12 / 29 / 162 tests. Then run the plan's `ddev mutagen sync && ddev drush php:eval '...'` parity check and expect `PARITY_OK`.
2. **MetaMask human check:** log in through the SIWE button on the DDEV site. The signature prompt should show the site domain and the server-supplied chain id, and login should succeed without a chain switch. Note: the DDEV site's `siwe_login.settings` predates the new keys; the code defaults (chain 1, derived URI) cover that, but `expected_domain` must match the DDEV host.
3. **Clone commit trailers:** the seven new clone commits (`e19551d` to `ae7791c`) carry `Co-Authored-By: Claude ...` and `Claude-Session:` trailers. Strip them before any drupal.org push if you don't want them there.
4. **Nothing pushed:** the clone's `1.0.x` is now 15 commits ahead of `origin/1.0.x` (`39d0642`).
5. **mkcert:** unchanged from 19-01 (`brew install mkcert nss && mkcert -install` once Homebrew is repaired).

## User Setup Required

None. No external service configuration.

## Next Phase Readiness

- **19-05** can insert the contract-wallet branch at step (4) of `validateMessage()` (where `verify()` returns FALSE or throws `MalformedSignatureException`, after the nonce is consumed) and read `chain_rpc_url`.
- **19-06** must switch EmailVerificationForm and EmailVerificationController to the verified `ensName` in `pending_siwe_data`, then delete the deprecated `parseSiweMessage()`. Until then, those two files still re-read ENS claims from `pending_siwe_data['message']`. This is the planned, owned gap; no tag comes before 19-06/19-11.
- **19-10** can plant WaaP fixture nonces with `seedNonce()`.
- **19-13** can build `SiweHandoffStore` on `SiweNonceStore::currentBinding()`; the binding is proven stable across the login session migrate.
- SIWE-01, SIWE-02 and SIWE-04 are shared with later 19-xx plans (`requirements.ready-ids` reports all three blocked), so none is marked complete here.

---
*Phase: 19-siwe-hardening-waap-login-threat-model*
*Completed: 2026-11-04*

## Self-Check: PASSED

All 8 created files exist (5 in the clone, 3 in fresh3). Clone commits e19551d, 13525df, fcd2152, e89dd9b, f2d3461, a28c979, ae7791c are ancestors of the clone HEAD. fresh3 commit 3e6f6c7 is an ancestor of HEAD. composer.json and composer.lock are unchanged.
