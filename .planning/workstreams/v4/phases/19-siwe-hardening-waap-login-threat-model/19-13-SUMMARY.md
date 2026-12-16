---
phase: 19-siwe-hardening-waap-login-threat-model
plan: 13
subsystem: auth
tags: [siwe, waap, d-11, d-13, onboarding, private-tempstore, session-binding, lock, browsertestbase, functional-test, kernel-test, phpunit]

requires:
  - phase: 19-04
    provides: "SiweNonceStore::currentBinding() (sha256 of the session's binding token, survives the login session migrate); VerifiedSiweLogin::toArray() hand-off shape; Kernel two-sessions pattern"
  - phase: 19-06
    provides: "EthereumUserManager::linkVerifiedAddress() with 'siwe_login_link:<sha256>' then 'siwe_login_link_account:<uid>' and @lock; D-12 link_<hash> flow; SiweFunctionalTestBase and the siwe-web:8080 functional harness"
provides:
  - "SiweHandoffStore (siwe_login.handoff_store): set()/get()/delete() over tempstore.private, bound to SiweNonceStore::currentBinding() in key and record, hash_equals on read; STAGE_EMAIL = 'email_required', STAGE_USERNAME = 'username_required'"
  - "Stage gates: verify() writes pending_siwe_data at STAGE_EMAIL (email branch) or STAGE_USERNAME (username branch); the email form reads only STAGE_EMAIL; only confirm() moves it to STAGE_USERNAME after the inbox link; the username form builds and submits only for STAGE_USERNAME"
  - "No form or controller injects tempstore.private; every pending_siwe_data, verification_<hash> and link_<hash> access goes through the hand-off store"
  - "EthereumUserManager::withAddressLock(): one per-address critical section around findOrCreateUser, findOrCreateUserWithEmail, createUserWithUsername and linkVerifiedAddress; AddressLockUnavailableException on lock failure"
  - "HandoffStoreTest (8, Kernel), OnboardingStageTest (6, Functional over HTTP), BindingWriterLockTest (9, Kernel)"
affects: [19-07, 19-08, 19-10, 19-11, 19-12]

actuals:
  tokens: 17400
  tasks: 3
  commits: 1
  clone_commits: 6
plan_head_before: c68b650ccc16b3596cde7165e033d1c28f55a94a
plan_head_after: 3d4aacc97e6dc86e3a0614836a2acf94aeea1c5f
clone_head_before: 1a8ce35
clone_head_after: d1b06d7

tech-stack:
  added: []
  patterns:
    - "Every onboarding hand-off is session-bound like the nonce: tempstore key derived from name + SiweNonceStore::currentBinding(), binding stored in the record and compared with hash_equals"
    - "Completion routes read the hand-off with the stage they require; a NULL read means no form, so a forged POST is never processed (buildForm's redirect becomes an EnforcedResponseException before submit)"
    - "Every writer of field_ethereum_address runs its lookup and save inside withAddressLock(), taken once per public writer; protected creators never lock"
    - "Deterministic race tests: a test lock whose acquire() first runs the concurrent writer's commit"

key-files:
  created:
    - repos/siwe_login/src/Service/SiweHandoffStore.php
    - repos/siwe_login/src/Exception/AddressLockUnavailableException.php
    - repos/siwe_login/tests/src/Kernel/HandoffStoreTest.php
    - repos/siwe_login/tests/src/Functional/OnboardingStageTest.php
    - repos/siwe_login/tests/src/Kernel/BindingWriterLockTest.php
  modified:
    - repos/siwe_login/siwe_login.services.yml
    - repos/siwe_login/src/Controller/SiweAuthController.php
    - repos/siwe_login/src/Controller/EmailVerificationController.php
    - repos/siwe_login/src/Form/EmailVerificationForm.php
    - repos/siwe_login/src/Form/UsernameCreationForm.php
    - repos/siwe_login/src/Service/EthereumUserManager.php
    - repos/siwe_login/tests/src/Kernel/SiweKernelTestBase.php
    - repos/siwe_login/tests/src/Kernel/EndpointContractTest.php
    - .planning/WINDOWS.md

key-decisions:
  - "The hand-off tempstore key is 'siwe_handoff:' + sha256(name ':' binding), not '<name>:<binding>': key_value_expire.name is 128 characters and PrivateTempStore prefixes a 43-character anonymous owner, so 'verification_<hash>:<binding>' overflowed and every verification mail failed"
  - "A lock failure in a binding writer is AddressLockUnavailableException (extends RuntimeException); linkVerifiedAddress() catches only that class and keeps 19-06's FALSE, the username form and confirm() turn it into their existing 'unable to create' errors, and the direct /siwe/verify path already turns it into 401 'Authentication failed' through SiweAuthService::authenticate()"
  - "createUserWithUsername() returns the account that already holds the address when the lookup under the lock finds one, and never creates a second account"
  - "confirm()'s uid 0 branch is the only writer of STAGE_USERNAME while email verification is required; verify()'s username branch writes STAGE_USERNAME only when email verification is off or the account already has a real email"

patterns-established:
  - "New siwe_login Kernel tests that need a session binding call requestNonce() in the session under test (bindSession() in HandoffStoreTest)"
  - "Tests that must tell a module RuntimeException from PHPUnit's own fail() catch a module-specific exception class (PHPUnit 9's AssertionFailedError is a RuntimeException)"

requirements-completed: []

coverage:
  - id: D1
    description: "Hand-offs are bound to the browser session and staged: same-session read, second anonymous session, two authenticated sessions of one user across pending_siwe_data / verification_<hash> / link_<hash> (neither reads nor overwrites the other), stage mismatch NULL / match / no required stage, no binding (set throws, get NULL), foreign binding under this session's key ignored, delete only this session's entry, real-length names fit the store anonymously"
    requirement: SIWE-01
    verification:
      - kind: integration
        ref: "repos/siwe_login/tests/src/Kernel/HandoffStoreTest.php (OK (8 tests, 70 assertions)); mutations: binding-free key fails testTwoAuthenticatedSessionsOfOneUserAreSeparate, dropping hash_equals fails testRecordWithForeignBindingIsIgnored, the plan's '<name>:<binding>' key fails testRealLengthNamesFitTheStoreAnonymously (Data too long for column 'name')"
        status: pass
    human_judgment: false
  - id: D2
    description: "Required inbox proof can't be skipped: GET /siwe/create-username before the inbox link (new address, and placeholder @ethereum.local account) shows 'No pending SIWE authentication found.', no username field, anonymous session, no new account; a forged form POST {username: skipper} leaves the session anonymous and creates no account"
    requirement: SIWE-01
    verification:
      - kind: e2e
        ref: "repos/siwe_login/tests/src/Functional/OnboardingStageTest.php#testUsernameFormRefusesBeforeInboxProofForNewAddress, #testForgedUsernamePostBeforeInboxProofCreatesNothing, #testUsernameFormRefusesBeforeInboxProofForPlaceholderAccount over http://siwe-web:8080 (RED on 1.0.x: the form rendered, and the forged POST logged in as /user/2)"
        status: pass
    human_judgment: false
  - id: D3
    description: "Positive controls and placeholder regression: without an email requirement the username form renders and logs in with the chosen name; after the inbox link the browser lands on /siwe/create-username and finishes; a placeholder-email account ends with real@example.com on the same account, logged in, user count unchanged"
    requirement: SIWE-01
    verification:
      - kind: e2e
        ref: "repos/siwe_login/tests/src/Functional/OnboardingStageTest.php (OK (6 tests, 110 assertions))"
        status: pass
    human_judgment: false
  - id: D4
    description: "Every binding writer takes 'siwe_login_link:<sha256 of the lowercase address>'; create vs create for all three creation writers returns the earlier holder; create vs link returns the linked account and creates nothing; link vs create refuses; lock unavailable throws and creates nothing; after each, one loadByProperties on field_ethereum_address returns exactly the expected holder"
    verification:
      - kind: integration
        ref: "repos/siwe_login/tests/src/Kernel/BindingWriterLockTest.php (OK (9 tests, 69 assertions)); repos/siwe_login/tests/src/Kernel/AccountLinkTest.php unchanged (OK (8 tests, 46 assertions), exact lock-call sequences); grep -c 'withAddressLock(' EthereumUserManager.php = 6 (>= 5)"
        status: pass
    human_judgment: false
  - id: D5
    description: "No form or controller injects tempstore.private; the stage constants are read where required; full siwe_login suite green after Tasks 2 and 3"
    verification:
      - kind: integration
        ref: "grep -rlF \"'tempstore.private'\" src/Form src/Controller empty (baseline 4); STAGE_USERNAME in UsernameCreationForm = 2, STAGE_EMAIL in EmailVerificationForm = 2; repos/run-phpunit-functional.sh repos/siwe_login/tests: Tests: 221 / Assertions: 1183 (after Task 2) and Tests: 230, Assertions: 1252, Skipped: 1, exit 0 (after Task 3; repos/.parity/full-suite-19-13.txt)"
        status: pass
    human_judgment: false
  - id: D6
    description: "D-13 parity for WaaP with a real WaaP signature: a WaaP sign-in with require_email_verification on gets the same gated path"
    verification: []
    human_judgment: true
    rationale: "By construction here (WaaP uses the same /siwe/* endpoints and forms, which OnboardingStageTest covers); the real-signature assertion is 19-10's"

duration: 24min
completed: 2026-11-04
status: complete
---

# Phase 19 Plan 13: Stage-gated, session-bound onboarding hand-offs and per-address binding writers Summary

**Required email verification can no longer be skipped. Every onboarding hand-off (`pending_siwe_data`, `verification_<hash>`, `link_<hash>`) now goes through a new `SiweHandoffStore`. The store binds the hand-off to the browser session's SIWE binding, as 19-04 did for the nonce, and records an explicit stage. `/siwe/create-username` builds and submits only at `username_required`. While email verification is on, only the inbox link sets that stage, so a GET or a forged POST before inbox proof leaves the browser anonymous and creates nothing. All four writers that bind a wallet address to an account now do their lookup and save under one per-address lock, so no race leaves two accounts on one address.**

## Performance

- **Duration:** about 24 min
- **Started:** 2026-11-04T13:05:00Z
- **Completed:** 2026-11-04T13:28:35Z
- **Tasks:** 3 of 3
- **Files created or modified:** 13 in the siwe_login clone, plus `.planning/WINDOWS.md` and this SUMMARY in fresh3

## Accomplishments

- **SiweHandoffStore** (clone `b8c2dc4`, key fixed in `b719e12`):
  - It is `set(name, data, ?stage)`, `get(name, ?required_stage)` and `delete(name)` over `tempstore.private` (collection `siwe_login`).
  - The key is `siwe_handoff:` + sha256(`name:binding`), and the record is `{data, stage, binding}`. `binding` is `SiweNonceStore::currentBinding()`.
  - `get()` returns data only when the stored binding is a string equal to this session's (`hash_equals`). If a stage is required, the stored stage must match too.
  - Without a binding, `set()` throws `InvalidSiweMessageException('No sign-in session')`, and `get()`/`delete()` return NULL or do nothing.
  - Registered as `siwe_login.handoff_store` (`@tempstore.private`, `@siwe_login.nonce_store`).
- **Stage gates** (clone `b719e12`):
  - **`SiweAuthController::verify`:** the email branch (no account yet, or an empty or `@ethereum.local` mail) writes `STAGE_EMAIL`. The username branch writes `STAGE_USERNAME`; it is reached only when email verification is off or the account already has a real email.
  - **`EmailVerificationForm`:** `buildForm` and `submitForm` read `STAGE_EMAIL` only. `link_<hash>`, including its delete when a send fails, and `verification_<hash>` go through the store without a stage.
  - **`EmailVerificationController::confirm`:** `verification_<hash>` and `link_<hash>` are read through the store. The uid 0 hand-over to the username form writes `STAGE_USERNAME`, which is the only place that stage is reached while email verification is required. The link branch keeps 19-06's order and HMAC. Deletes still happen before `user_login_finalize()`.
  - **`UsernameCreationForm`:** `buildForm` and `submitForm` read `STAGE_USERNAME` only. A NULL read redirects with "No pending SIWE authentication found." and never reaches `user_login_finalize()`. On success the hand-off is deleted before login.
  - None of the four classes injects `tempstore.private` any more.
- **Per-address critical section** (clone `d1b06d7`):
  - **`withAddressLock(address, critical)`:**
    1. Takes `siwe_login_link:` + sha256 of the lowercase address: acquire, wait once, then acquire again (5 s), as 19-06 does.
    2. On failure, logs a notice and throws `AddressLockUnavailableException('Could not lock the wallet address')`.
    3. Otherwise runs the critical section and releases the lock in `finally`.
  - **Callers:** `findOrCreateUser`, `findOrCreateUserWithEmail` and `createUserWithUsername` run their `findUserByAddress` lookup and their create or update inside it. `createUserWithUsername` returns the account that already holds the address instead of creating a second one.
  - **`linkVerifiedAddress`:** takes the same lock through the helper (split into `linkUnderAddressLock()`). It keeps the account lock, the reload and FALSE on any lock failure. AccountLinkTest's exact lock-call sequences still pass unchanged.
  - **Lock rules:** each public writer takes the lock once, and the protected creators never lock. `createTempUserWithEmail` stays unlocked because it saves nothing.
- **Full suite:** `Tests: 230, Assertions: 1252, Skipped: 1`, exit 0. That is 207 from 19-06, plus 8 (HandoffStoreTest), 6 (OnboardingStageTest) and 9 (BindingWriterLockTest). The skip is 19-01's EnsResolverTest case (e).

## Task Commits

siwe_login clone (local `1.0.x`, nothing pushed):

1. **Task 1 RED:** `a65d7d4` test: session-bound staged hand-off store (SIWE-01)
2. **Task 1 GREEN:** `b8c2dc4` feat: session-bound staged hand-off store (SIWE-01)
3. **Task 2 RED:** `0ca6d71` test: onboarding routes refuse a skipped stage (D-13)
4. **Task 2 GREEN:** `b719e12` fix: stage-gated, session-bound onboarding hand-offs (D-13, SIWE-01)
5. **Task 3 RED:** `1e2c404` test: binding writers serialize per address (D-11)
6. **Task 3 GREEN:** `d1b06d7` fix: serialize every wallet-binding writer per address (D-11)

**Measured counts:**
- **fresh3:** `git rev-list --count c68b650..HEAD` = 1 at SUMMARY time. That one is `3d4aacc` (docs(22)), from the concurrent Phase 22 session. This plan's fresh3 commits are the metadata commits that follow this SUMMARY.
- **Clone:** `git -C repos/siwe_login rev-list --count 1a8ce35..HEAD` = 6.

## Files Created/Modified

Clone (`repos/siwe_login`):
- `src/Service/SiweHandoffStore.php` (new): the store described above.
- `src/Exception/AddressLockUnavailableException.php` (new): extends `\RuntimeException`.
- `siwe_login.services.yml`: adds `siwe_login.handoff_store`.
- `src/Controller/SiweAuthController.php`, `src/Controller/EmailVerificationController.php`, `src/Form/EmailVerificationForm.php`, `src/Form/UsernameCreationForm.php`: the hand-off store replaces `PrivateTempStoreFactory`, with the stage gates above. The last two also catch the lock exception.
- `src/Service/EthereumUserManager.php`: adds `withAddressLock()`, `linkUnderAddressLock()` and `createUserWithUsernameUnderLock()`; the four writers are locked.
- `tests/src/Kernel/HandoffStoreTest.php` (8), `tests/src/Kernel/BindingWriterLockTest.php` (9), `tests/src/Functional/OnboardingStageTest.php` (6), all new.
- `tests/src/Kernel/SiweKernelTestBase.php`: `resetSiweServices()` also resets `siwe_login.handoff_store`.
- `tests/src/Kernel/EndpointContractTest.php`: reads `pending_siwe_data` through the store at `STAGE_EMAIL`.

fresh3: `.planning/WINDOWS.md` (entries 9 and 10).

## TDD Gate Compliance

As in 19-04 and 19-06, the RED/GREEN commits are in the clone with the plan's message text, so a fresh3 grep for `test(19-13):` finds nothing. Each GREEN descends from its RED. `tdd_mode` is off, so the classifier was not run. Semantic RED assessment:

- **Task 1** (`a65d7d4`): 7 errors, all `non-existent service "siwe_login.handoff_store"`. Every test ran and failed only because the service under test didn't exist yet.
- **Task 2** (`0ca6d71`), run against 1.0.x as 19-06 left it:
  - **Both GET bypass cases** failed `assertStringContainsString('No pending SIWE authentication found.')` (empty messages, the username form rendered).
  - **The forged POST case** failed `addressEquals('user/login')`: the page was `/user/2`. The POST was processed, `skipper` was created and the browser was logged in, so the bypass was real and not a test artefact.
  - **The three controls** passed, as intended.
- **Task 3** (`1e2c404`): 8 of 9 failed.
  - No address lock was taken by the creation writers, so the interleaving callback never fired.
  - In create vs link, a second account was created (2 vs 1).
  - With the lock unavailable, the writers ran anyway.

  Link vs create passed from the start: 19-06's `linkVerifiedAddress()` already held this lock.
- **REFACTOR:** none.

## Verification results

PHPUnit ran through `repos/run-phpunit.sh` (Kernel) and `repos/run-phpunit-functional.sh` (Functional and full suite). Both use DDEV's built webserver image on the DDEV network with the tree bind-mounted live. Functional HTTP went to the throwaway `siwe-fn-web` container (`siwe-web:8080`).

| Check | Result |
|-------|--------|
| `.../Kernel/HandoffStoreTest.php` (>= 7 tests) | `OK (8 tests, 70 assertions)` |
| `currentBinding` / `hash_equals` in the store; `siwe_login.handoff_store` in services | 4 / 1 / 1 |
| `const STAGE_EMAIL = 'email_required'`, `const STAGE_USERNAME = 'username_required'` | present |
| `.../Functional/OnboardingStageTest.php` (>= 6 tests) | `OK (6 tests, 110 assertions)` |
| `grep -rlF "'tempstore.private'" src/Form src/Controller` | empty (baseline 4) |
| `STAGE_USERNAME` in UsernameCreationForm / `STAGE_EMAIL` in EmailVerificationForm | 2 / 2 |
| `repos/siwe_login/tests` after Task 2 | `Tests: 221, Assertions: 1183, Skipped: 1`, exit 0 |
| `.../Kernel/BindingWriterLockTest.php` (>= 7 tests) | `OK (9 tests, 69 assertions)` |
| `grep -c 'withAddressLock(' EthereumUserManager.php` (>= 5) | 6 (definition, 4 callers, 1 doc line) |
| `.../Kernel/AccountLinkTest.php` (19-06, unchanged) | `OK (8 tests, 46 assertions)` |
| `repos/siwe_login/tests` after Task 3 | `Tests: 230, Assertions: 1252, Skipped: 1`, exit 0 |
| Mutations (restored and checked with `cmp`) | key without binding → two-sessions test fails; no `hash_equals` → foreign-binding test fails; the plan's `<name>:<binding>` key → real-length test errors (`Data too long for column 'name'`) |
| composer.json / composer.lock shasums | unchanged (`1c5b048...`, `95af842...`) |
| Throwaway container `siwe-fn-web` | removed (`docker rm -f`); only the ddev-* containers remain |

## Decisions Made

See `key-decisions` above.

**BC notes for the drupal.org release:**
- The constructors of `SiweAuthController`, `EmailVerificationController`, `EmailVerificationForm` and `UsernameCreationForm` now take `SiweHandoffStore` where they took `PrivateTempStoreFactory`.
- The protected `EmailVerificationController::confirmLink()` lost its first argument.
- Hand-off data now lives under `siwe_handoff:<sha256>` keys, so `pending_siwe_data` etc. are no longer readable straight from `tempstore.private`. In-flight onboarding at upgrade time is lost, and the visitor signs in again.
- The three creation writers can throw `AddressLockUnavailableException`.

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 1 - Bug] The plan's `<name>:<binding>` key overflows `key_value_expire.name`**
- **Found during:** Task 2 GREEN. The positive control and the placeholder regression got "Unable to send verification email". A temporary debug line (removed) showed `DatabaseExceptionWrapper: Data too long for column 'name'`.
- **Issue:** PrivateTempStore stores `<owner>:<key>`. For an anonymous visitor the owner is a 43-character random string. `verification_` + a 43-character HMAC + `:` + a 64-character binding comes to about 165 characters, against a 128-character column. Task 1's tests used short names, so they passed.
- **Fix:** the key is `siwe_handoff:` + sha256(`name:binding`), 77 characters at most. It is still derived from the binding, and the record still carries the binding for the `hash_equals` check. HandoffStoreTest now reaches the key through the store's protected seam (`Closure::call`, as `seedNonce()` does), and its new `testRealLengthNamesFitTheStoreAnonymously` errors on the old key.
- **Files modified:** `src/Service/SiweHandoffStore.php`, `tests/src/Kernel/HandoffStoreTest.php`.
- **Committed in:** `b719e12` (Task 2 GREEN).

**2. [Rule 2 - Missing critical] Lock failure outside `/siwe/verify` would have been a 500**
- **Found during:** Task 3.
- **Issue:** `UsernameCreationForm::submitForm()` and `confirm()`'s uid 0 branch call creation writers outside any try/catch.
- **Fix:** both catch `AddressLockUnavailableException` and fall into their existing errors, "Unable to create user account." and "Unable to create or authenticate user.". Nothing is created.
- **Files modified:** these are Task 2's files, edited again in Task 3.
- **Committed in:** `d1b06d7`.

**3. [Rule 2] A dedicated exception class instead of a bare `\RuntimeException`**
- **Why:** in PHPUnit 9, `fail()` throws a `\RuntimeException` subclass, so a test catching `\RuntimeException` would swallow its own failure. Also, `linkVerifiedAddress()` must turn only a lock failure into FALSE, not any runtime error from `save()`.
- **Fix:** `AddressLockUnavailableException extends \RuntimeException`, carrying the plan's message. It is a new file, not in the plan's list.
- **Committed in:** `d1b06d7`; the test change is in `1e2c404`.

**4. [Rule 3 - Blocking] Existing tests that read the raw tempstore**
- **Issue:** EndpointContractTest (19-04) read `tempstore.private → pending_siwe_data` directly. That read breaks once the key and record change.
- **Fix:** it now reads through `siwe_login.handoff_store` at `STAGE_EMAIL`, with the same assertion. `resetSiweServices()` also resets the hand-off store.
- **Committed in:** `b719e12` and `b8c2dc4`.

**5. [Plan text vs code] Small mismatches, no behaviour change**
- **One email branch, not two:** `verify()` has a single combined condition (no account, or an empty or `@ethereum.local` mail). The plan describes two branches; both now write `STAGE_EMAIL`.
- **Lock failure on `/siwe/verify`:** the plan says 19-05's mapping gives the generic 400. In fact `SiweAuthService::authenticate()` catches the exception and returns no user, so the controller answers 401 `Authentication failed`. It still fails closed with nothing created, and was left as is.

**6. [Orchestrator fact 1] PHPUnit via the runners instead of `ddev exec`**
- The literal `ddev exec vendor/bin/phpunit ...` verifies are recorded in `.planning/WINDOWS.md` as entries 9 and 10 (kind `unrun-verify`).

**7. [Scope, tests] Extras beyond the behaviour list**
- HandoffStoreTest has 8 cases, not 7. The extra is the real-length case from Deviation 1.
- BindingWriterLockTest has 9: the create-vs-create and lock-unavailable cases are split per writer.

**8. [Process] Commits**
- All code commits are in the clone, made with `git -C repos/siwe_login` from the fresh3 root, with the pin guard and detached-HEAD check before each. The fresh3 commits go to `main`, as in 19-04 and 19-06 (sequential dispatch on the shared tree).

---

**Total deviations:** 8 (1 bug, 2 missing-critical, 1 blocking, 1 plan-text note, 1 orchestrator fact, 1 test scope, 1 process)
**Impact on plan:** every must-have truth and both prohibitions hold and are tested, over HTTP or in Kernel. The artifact text "tempstore key pattern `<name>:<binding>`" is replaced by a key derived from the same two values (Deviation 1). Only the literal `ddev` forms were not run.

## Precondition

The Task 1 `<precondition>` was checked read-only:
- `docker inspect` reports `ddev-fresh3-web` and `ddev-fresh3-db` as `running`.
- `grep -c 'function currentBinding' repos/siwe_login/src/Service/SiweNonceStore.php` = 1.

`ddev describe` reports the project not running because of the partial start, so the precondition was taken as met through the equivalent runners, as in 19-04 and 19-06.

## Issues Encountered

- PHPUnit 9 runs only the first of several test-file arguments, so files were run one at a time. The full suite was run as the directory.

## Known Stubs

None.

## Threat notes for 19-07 / 19-12 (THREAT-MODEL.md)

- **T-19-49 (stage skip):** mitigated. OnboardingStageTest covers the GET and forged-POST bypasses for a new address and for a placeholder account. Both were red on 1.0.x: the forged POST logged in as `/user/2`.
- **T-19-50 (cross-session hand-off):** mitigated. HandoffStoreTest covers two sessions of one uid across all three names, plus a foreign binding under this session's key.
- **T-19-51 (racing binding writers):** mitigated. BindingWriterLockTest covers create vs create, create vs link, link vs create and lock unavailable.
- **Residuals, not in this plan's scope:**
  - **Email race on uid 0:** an email can become used by another account between the email-form submit and the uid 0 confirmation. `createUserFromAddressWithEmail()` would then save a second account with that mail, because Drupal checks mail uniqueness on `validate()`, not on `save()`. 19-06 listed this for 19-13, but this plan's tasks don't cover it. Tom or 19-12 should decide.
  - **Race-path login without rename:** if `createUserWithUsername()` finds an existing holder under the lock, the form logs in as that holder without applying the chosen username. This only happens in a race.

## Deferred to Tom

1. **Literal DDEV forms** (once mkcert is back and `ddev start` completes):
   - Run `ddev exec vendor/bin/phpunit -c /var/www/html/html/core/phpunit.xml` on `repos/siwe_login/tests/src/Kernel/HandoffStoreTest.php`, `.../Functional/OnboardingStageTest.php`, `.../Kernel/BindingWriterLockTest.php` and `repos/siwe_login/tests`.
   - Expect 8, 6, 9 and 230 tests.
   - The Functional runs need DDEV's nginx serving `http://web`, with Mutagen synced first.
2. **WaaP real-signature D-13 check:** this is 19-10's job. It should assert the redirect to `/siwe/email-verification`, the anonymous session and that no account was created, with a real WaaP signature.
3. **Email-in-use race on the uid 0 confirmation:** decide whether to recheck mail uniqueness under a lock (see the residuals above).
4. **Clone commit trailers:** the six new clone commits (`a65d7d4` to `d1b06d7`) carry `Co-Authored-By: Claude ...` and `Claude-Session:` trailers. Strip them before any drupal.org push if you don't want them there.
5. **Nothing pushed:** the clone's `1.0.x` is now 32 commits ahead of `origin/1.0.x`. 19-08 pushes.

## User Setup Required

None.

## Next Phase Readiness

- **19-08:** can push 1.0.x once 19-10/19-11 are done.
- **19-10:** reuses `SiweFunctionalTestBase` and OnboardingStageTest's pattern for the WaaP D-13 assertions. A WaaP sign-in hits the same stage gates.
- **19-07 / 19-12:** can cite T-19-49/50/51 as mitigated, with the tests above.
- **Requirements:** SIWE-01 and WAAP-01 are shared with other 19-xx plans (`requirements.ready-ids` reports both blocked), so neither is marked complete here.

---
*Phase: 19-siwe-hardening-waap-login-threat-model*
*Completed: 2026-11-04*

## Self-Check: PASSED

- All 5 created clone files exist: SiweHandoffStore.php, AddressLockUnavailableException.php, HandoffStoreTest.php, OnboardingStageTest.php, BindingWriterLockTest.php.
- Clone commits a65d7d4, b8c2dc4, 0ca6d71, b719e12, 1e2c404 and d1b06d7 are ancestors of the clone HEAD, and the clone working tree is clean.
- Every `must_haves.artifacts` `contains` string is present (`class SiweHandoffStore`, `class HandoffStoreTest`, `class OnboardingStageTest`, `function withAddressLock`, `class BindingWriterLockTest`).
- composer.json and composer.lock are unchanged.
- The throwaway container siwe-fn-web is removed.
- Nothing was pushed.
- REQUIREMENTS.md is untouched: SIWE-01 and WAAP-01 are blocked by sibling plans per `requirements.ready-ids`.
