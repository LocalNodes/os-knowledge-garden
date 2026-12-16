---
phase: 19-siwe-hardening-waap-login-threat-model
plan: 06
subsystem: auth
tags: [siwe, waap, d-12, account-linking, lock, private-tempstore, ens, browsertestbase, functional-test, kernel-test, phpunit]

requires:
  - phase: 19-04
    provides: "VerifiedSiweLogin::toArray() in pending_siwe_data (verified ensName or NULL); hardened /siwe/nonce and JSON-only /siwe/verify"
  - phase: 19-05
    provides: "Fixed /siwe/verify error strings (400 generic, 415); no-network http_client pattern for Kernel tests"
provides:
  - "SiweFunctionalTestBase: config from the base URL, fetchNonce(), messageFromNonce(), signedBody(), postVerifyJson() through Mink's own BrowserKit client, email-form / mail-link / holder helpers"
  - "siwe_login_test module (tests/modules): no-network http_client on the site under test"
  - "BareAddressLoginTest, EnsHandoffTest, RecoveryPathTest, EmailClashLinkTest (Functional, real HTTP); AccountLinkTest (Kernel)"
  - "EthereumUserManager::linkVerifiedAddress(UserInterface, string): bool with address lock 'siwe_login_link:<sha256>' then account lock 'siwe_login_link_account:<uid>', reload + recheck + save; @lock injected"
  - "EmailVerificationForm D-12 path: link_<hash> {uid, address, timestamp} in the submitter's PrivateTempStore, siwe_login verification mail to the existing account, one generic message"
  - "EmailVerificationController::confirm(): uid > 0 judged only by the session's link_<hash> entry, HMAC over timestamp:uid:mail:address, 86400 s window; public static linkHash()"
  - "Removed: SiweMessageValidator::parseSiweMessage() (+ private toChecksumAddress), EmailVerificationController::determineErrorRedirect() and validatePathParameters()"
  - "siwe_login.info.yml depends on drupal:field; block.settings.siwe_login_block schema"
affects: [19-07, 19-08, 19-10, 19-11, 19-12, 19-13]

actuals:
  tokens: 15600
  tasks: 3
  commits: 1
  clone_commits: 7
plan_head_before: 70328c7911c721bddfc4cac37d491810dc31a10f
plan_head_after: 3138c33bf27a13ebd91e7c8c8796cc7de584827f
clone_head_before: 80ff00d
clone_head_after: 1a8ce35

tech-stack:
  added: []
  patterns:
    - "Functional tests run over real HTTP against a throwaway php -S container on the DDEV network (siwe-web:8080), with the host tree bind-mounted"
    - "JSON posts go through getSession()->getDriver()->getClient()->request() after prepareRequest(), so the SIMPLETEST_USER_AGENT cookie and the rotated session cookie share Mink's jar"
    - "The only writer of field_ethereum_address on an existing account is linkVerifiedAddress(): two locks in fixed order, then loadUnchanged and recheck"
    - "Tempstore deletes happen before user_login_finalize(), while the anonymous session still owns the entries"

key-files:
  created:
    - repos/siwe_login/tests/src/Functional/SiweFunctionalTestBase.php
    - repos/siwe_login/tests/src/Functional/BareAddressLoginTest.php
    - repos/siwe_login/tests/src/Functional/EnsHandoffTest.php
    - repos/siwe_login/tests/src/Functional/RecoveryPathTest.php
    - repos/siwe_login/tests/src/Functional/EmailClashLinkTest.php
    - repos/siwe_login/tests/src/Kernel/AccountLinkTest.php
    - repos/siwe_login/tests/modules/siwe_login_test/siwe_login_test.info.yml
    - repos/siwe_login/tests/modules/siwe_login_test/src/SiweLoginTestServiceProvider.php
    - repos/siwe_login/tests/modules/siwe_login_test/src/NoNetworkHttpClientFactory.php
  modified:
    - repos/siwe_login/src/Form/EmailVerificationForm.php
    - repos/siwe_login/src/Controller/EmailVerificationController.php
    - repos/siwe_login/src/Service/SiweMessageValidator.php
    - repos/siwe_login/src/Service/EthereumUserManager.php
    - repos/siwe_login/siwe_login.services.yml
    - repos/siwe_login/siwe_login.info.yml
    - repos/siwe_login/config/schema/siwe_login.schema.yml
    - .planning/WINDOWS.md

key-decisions:
  - "Functional tests are served by a throwaway container (php8.3 -S on the DDEV webserver image, alias siwe-web:8080) rather than the DDEV web container, whose /var/www is the Mutagen volume, not the host tree the runner writes test sites into"
  - "pending_siwe_data is kept after the email form on every path (unused and clashing email alike) until a link is confirmed, so revisiting the form gives no enumeration signal"
  - "A D-12 link entry is single use: confirm() deletes link_<hash> on every outcome once found; a missing entry (other session, tampered hash, or a session that already logged in) shows the same-browser message, a failed check shows 'This sign-in link can no longer be used. Please sign in again.'"
  - "linkVerifiedAddress() waits once for each lock (acquire, wait, acquire), as SiweNonceStore does, then fails closed"
  - "The link HMAC lives in EmailVerificationController::linkHash() and the form calls it, so issue and check can't drift"

patterns-established:
  - "Every siwe_login Functional test lists siwe_login_test in $modules (inherited from the base), so the site under test can't reach a network"
  - "Message equality for enumeration checks compares the full [data-drupal-messages] text"

requirements-completed: []

coverage:
  - id: D1
    description: "Sandbox-style address-only login can't work: {address, loginType, sessionData} and an unsigned message get 400 with the fixed body, the signed body as text/plain gets 415; each leaves no account and an anonymous session. The signed control logs in and /user then shows that account (rotated cookie reached Mink)"
    requirement: WAAP-01
    verification:
      - kind: e2e
        ref: "repos/siwe_login/tests/src/Functional/BareAddressLoginTest.php (OK (4 tests, 49 assertions)) over http://siwe-web:8080"
        status: pass
    human_judgment: false
  - id: D2
    description: "Email onboarding never re-trusts an unverifiable ENS claim: email branch gets the generated 0x....name, username branch lands on /siwe/create-username; no account carries the claimed name; parseSiweMessage() deleted"
    requirement: WAAP-01
    verification:
      - kind: e2e
        ref: "repos/siwe_login/tests/src/Functional/EnsHandoffTest.php (OK (2 tests, 32 assertions)); grep gate parseSiweMessage( in src = 0, 'ens:' only in SiweMessageValidator.php"
        status: pass
    human_judgment: false
  - id: D3
    description: "Recovery facts for the threat model: default-config account has an @ethereum.local mail and no password; a verified-email account receives exactly one user_password_reset mail at that address"
    requirement: WAAP-01
    verification:
      - kind: e2e
        ref: "repos/siwe_login/tests/src/Functional/RecoveryPathTest.php (OK (2 tests, 31 assertions))"
        status: pass
    human_judgment: false
  - id: D4
    description: "D-12 link after same-session inbox proof: same session links and logs in; other session, tampered hash, already-linked target, competing second link, address registered elsewhere all attach nothing; target logged in elsewhere still links; identical message for unused and clashing email"
    requirement: WAAP-01
    verification:
      - kind: e2e
        ref: "repos/siwe_login/tests/src/Functional/EmailClashLinkTest.php (OK (8 tests, 167 assertions))"
        status: pass
    human_judgment: false
  - id: D5
    description: "linkVerifiedAddress(): normalized attach, refusals (target has address, held elsewhere, blocked, stale entity), address lock then account lock with reload after both, either lock unavailable saves nothing and releases the address lock"
    requirement: WAAP-01
    verification:
      - kind: integration
        ref: "repos/siwe_login/tests/src/Kernel/AccountLinkTest.php (OK (8 tests, 46 assertions)); grep gates linkVerifiedAddress/loadUnchanged/siwe_login_link_account: >= 1; determineErrorRedirect|validatePathParameters = 0"
        status: pass
    human_judgment: false
  - id: D6
    description: "Full siwe_login suite green after all three tasks"
    verification:
      - kind: integration
        ref: "repos/run-phpunit-functional.sh repos/siwe_login/tests: Tests: 207, Assertions: 1002, Skipped: 1 (repos/.parity/full-suite-19-06.txt)"
        status: pass
    human_judgment: false
  - id: D7
    description: "Real inbox and real browser: the link mail arrives through the instance's mailer and opening it in the same browser links the wallet"
    verification: []
    human_judgment: true
    rationale: "Tonight's runs used Drupal's test mail collector (no real mail may be sent) and BrowserKit, not a browser or the Resend transport"

duration: 32min
completed: 2026-11-04
status: complete
---

# Phase 19 Plan 06: Bare-address login refused over HTTP, verified-only email onboarding, D-12 account linking Summary

**Over real HTTP, the sandbox waap_login's address-only POST to `/siwe/verify` is refused (400 or 415) and the browser stays anonymous, while a signed login through the same helper logs in. Email onboarding now uses only the verified ENS name, and the legacy lenient parser is gone. An email that belongs to an existing account now leads to a link mail instead of an "in use" error. The wallet is attached only when that link is opened in the same browser session, and only through `linkVerifiedAddress()`, which takes an address lock, then an account lock, reloads the account and checks that neither side is already bound.**

## Performance

- **Duration:** about 32 min
- **Started:** about 2026-11-04T12:24Z (the start stamp file was written at 12:36:48Z, after the HTTP server setup)
- **Completed:** 2026-11-04T12:56Z
- **Tasks:** 3 of 3
- **Files created or modified:** 16 in the siwe_login clone, plus `.planning/WINDOWS.md` and this SUMMARY in fresh3

## Accomplishments

- **Functional HTTP harness** (clone `80c5a76`):
  - `SiweFunctionalTestBase` sets `expected_domain` to `siwe-web:8080` and `expected_uri` to `http://siwe-web:8080`, both taken from `$this->baseUrl`. It builds every message from the `/siwe/nonce` response.
  - `postVerifyJson()` first calls `prepareRequest()`. That sets the `SIMPLETEST_USER_AGENT` cookie; without it the site's test-UA guard would answer 403 and the negative cases would pass for the wrong reason. It then posts through `getDriver()->getClient()->request(...)`. Grep gates: `getDriver()->getClient()->request(` = 1, `getSessionCookies` = 0.
  - A `siwe_login_test` module swaps `http_client` on the site under test for an empty-MockHandler client.
- **BareAddressLoginTest** (4 tests): the three negatives assert the exact status and body, no account for the address, and an anonymous `/user/login` afterwards. The control logs in and then `drupalGet('user')` lands on `/user/<uid>` with the account name.
- **ENS hand-off** (clone `6a60129`):
  - The form and `confirm()` take `ensName` from the verified hand-off only. Both re-parse blocks in the controller are deleted.
  - `parseSiweMessage()` and its private `toChecksumAddress()` are deleted from the validator, along with the now-unused Keccak import.
  - In the RED run, the email branch created an account named `siwe-test-claim.invalid`, and the username branch logged straight in as `/user/2` instead of landing on `/siwe/create-username`.
- **RecoveryPathTest:** passed from the start, so no module change was needed. The facts the threat model can cite:
  - With the default config, the account's mail ends with `@ethereum.local` and its password is empty.
  - With email verification on, a `real@example.com` account gets exactly one `user_password_reset` mail.
- **D-12 linking** (clone `ccb94db`):
  - **`linkVerifiedAddress()` steps:**
    1. Normalize the address and require `^0x[0-9a-f]{40}$` and a uid above 0.
    2. Take the address lock (acquire, wait once, acquire again; 5 s), then the account lock the same way.
    3. Reload the account with `loadUnchanged`.
    4. Require it to be active with an empty field, and `findUserByAddress()` to return NULL.
    5. Save, then release the account lock and the address lock in `finally` blocks.

    Every refusal logs a notice with the uid.
  - **Form:** `validateForm()` no longer reports "already in use". When another account uses the email:
    - If it is blocked or already has a wallet address, nothing is sent.
    - Otherwise a `link_<hash>` entry `{uid, address, timestamp}` goes into the submitter's PrivateTempStore, and siwe_login's verification mail goes to that account. The address comes from `pending_siwe_data`, never from the form.

    Every path shows "Check your inbox and open the link in this same browser to finish signing in."
  - **Controller:** `confirm()` sends uid > 0 to `confirmLink()`, which looks up this session's `link_<hash>` first and deletes it once found. It then requires:
    - the account exists and is active;
    - the entry's uid and timestamp equal the route's;
    - `0 <= now - timestamp <= 86400`;
    - `hash_equals` against `linkHash()`;
    - `linkVerifiedAddress()` returns TRUE.

    Only then does it delete `pending_siwe_data` and call `user_login_finalize()`. `determineErrorRedirect()` and `validatePathParameters()` are deleted. The uid 0 flow is unchanged, except that it now also deletes `pending_siwe_data` before login.
  - No other code path writes `field_ethereum_address` on an existing account. `grep "set('field_ethereum_address'"` in src finds only `linkVerifiedAddress()`.
- **Full suite:** `Tests: 207, Assertions: 1002, Skipped: 1`, exit 0. The skip is 19-01's EnsResolverTest case (e). That is 183 from 19-05, plus 16 Functional and 8 Kernel tests.

## Task Commits

siwe_login clone (local `1.0.x`, nothing pushed):

1. **Task 1 fix (Rule 1):** `500a34a` fix: declare the field dependency and the SIWE block settings schema
2. **Task 1:** `80c5a76` test: bare-address (sandbox-style) login is rejected over HTTP (WAAP-01)
3. **Task 2 RED:** `c646d1b` test: email onboarding must not re-trust ENS claims; recovery-path facts
4. **Task 2 GREEN:** `6a60129` fix: email onboarding uses only the verified ENS name; drop the legacy lenient parser
5. **Task 3 RED:** `213d4d6` test: email-clash link-after-proof and atomic linking (D-12)
6. **Task 3 GREEN:** `ccb94db` feat: link a verified wallet to an existing account only after same-session inbox proof, atomically (D-12)
7. **Test refinement:** `1a8ce35` test: pin which refusal stops the second of two competing links

**Measured counts:** fresh3 `git rev-list --count 70328c7..HEAD` = 1 at SUMMARY time. That one commit is `3138c33` (docs(22), from the concurrent Phase 22 session). This plan's only fresh3 commit is the metadata commit that follows this SUMMARY. Clone `git -C repos/siwe_login rev-list --count 80ff00d..HEAD` = 7.

## Files Created/Modified

Clone (`repos/siwe_login`):
- `tests/src/Functional/SiweFunctionalTestBase.php` (new): the harness and helpers described above.
- `tests/src/Functional/BareAddressLoginTest.php` (4), `EnsHandoffTest.php` (2), `RecoveryPathTest.php` (2), `EmailClashLinkTest.php` (8), all new.
- `tests/src/Kernel/AccountLinkTest.php` (8, new): constructs `EthereumUserManager` by hand with a recording lock.
- `tests/modules/siwe_login_test/` (new): the info.yml, `SiweLoginTestServiceProvider` and `NoNetworkHttpClientFactory`.
- `src/Service/EthereumUserManager.php`: `@lock` is the 5th constructor argument; adds `linkVerifiedAddress()` and `acquireLinkLock()`.
- `siwe_login.services.yml`: `"@lock"` added to `siwe_login.user_manager`.
- `src/Form/EmailVerificationForm.php`: adds `otherAccountWithEmail()` and `requestAccountLink()`, uses one generic message, makes `validateForm()` a no-op, and gives `sendVerificationEmail()` an optional URL argument.
- `src/Controller/EmailVerificationController.php`: adds `confirmLink()`, `linkHash()` and `LINK_TIMEOUT`; removes the legacy pre-check.
- `src/Service/SiweMessageValidator.php`: `parseSiweMessage()`, `toChecksumAddress()` and the Keccak import are deleted.
- `siwe_login.info.yml` (`drupal:field`) and `config/schema/siwe_login.schema.yml` (`block.settings.siwe_login_block`).

fresh3: `.planning/WINDOWS.md` (entries 7 and 8).

Gitignored helpers in fresh3 `repos/` (not committed, like `run-phpunit.sh`):
- `repos/run-phpunit-functional.sh`: a copy of the runner with `SIMPLETEST_BASE_URL=http://siwe-web:8080` (overridable) and `BROWSERTEST_OUTPUT_DIRECTORY=/var/www/html/html/sites/simpletest/browser_output`.
- `repos/serve-functional-site.sh`: starts the throwaway `siwe-fn-web` container.

## TDD Gate Compliance

As in 19-03 to 19-05, the RED/GREEN commits are in the clone with the plan's message text, so a fresh3 log grep for `test(19-06):` finds nothing. Each GREEN descends from its RED. `tdd_mode` is off. Semantic RED assessment:

- **Task 1:** the plan expected the negatives and the control to pass at once, since the hardening already exists. They did, after the two install-time fixes in `500a34a`. Before those fixes all 4 tests errored in `setUp()`; see Deviation 1.
- **Task 2 RED** (`c646d1b`): the email branch failed `assertNotSame(CLAIM, name)`, and the username branch failed `addressEquals('siwe/create-username')` (it was at `/user/2`). RecoveryPathTest passed, as the plan allows.
- **Task 3 RED** (`213d4d6`):
  - AccountLinkTest: 8 errors, all `Call to undefined method ...::linkVerifiedAddress()`.
  - EmailClashLinkTest: 8 failures. They were "This email address is already in use." where the generic message was expected, the old per-email message on the unused path, or 0 verification mails where 1 was expected.
- **REFACTOR:** none. `1a8ce35` only adds an assertion.

## Verification results

PHPUnit ran through `repos/run-phpunit.sh` (Kernel) and `repos/run-phpunit-functional.sh` (Functional and full suite). Both use DDEV's built webserver image on the DDEV network with the tree bind-mounted live. Functional HTTP went to `siwe-web:8080`.

| Check | Result |
|-------|--------|
| `.../Functional/BareAddressLoginTest.php` (>= 4 tests) | `OK (4 tests, 49 assertions)` |
| `getDriver()->getClient()->request(` >= 1 and `getSessionCookies` = 0 in the base | 1 / 0 |
| `.../Functional/EnsHandoffTest.php` (>= 2) | `OK (2 tests, 32 assertions)` |
| `.../Functional/RecoveryPathTest.php` (>= 2) | `OK (2 tests, 31 assertions)` |
| `parseSiweMessage(` in src = 0; `'ens:'` only in the validator | pass (GREP_GATE_OK) |
| `.../Kernel/AccountLinkTest.php` (>= 5) | `OK (8 tests, 46 assertions)` |
| `.../Functional/EmailClashLinkTest.php` | `OK (8 tests, 167 assertions)` |
| `repos/siwe_login/tests` (after Task 2 / after Task 3) | `Tests: 191 ... Skipped: 1` / `Tests: 207, Assertions: 1002, Skipped: 1`, exit 0 |
| `linkVerifiedAddress` in the controller, `loadUnchanged` and `siwe_login_link_account:` in the manager | all >= 1 |
| Non-comment `determineErrorRedirect`/`validatePathParameters` in the controller | 0 (baseline 4) |
| Core smoke over the same server: `UserLoginTest::testLoginCacheTagsAndDestination` | `OK (1 test, 6 assertions)` |
| composer.json / composer.lock shasums | unchanged (`1c5b048...`, `95af842...`) |
| Throwaway container `siwe-fn-web` | removed (`docker rm -f`); only the ddev-* containers remain |

## Decisions Made

See `key-decisions` above.

**BC notes for the drupal.org release:**
- `EthereumUserManager::__construct()` gained a 5th argument, `LockBackendInterface`.
- `EmailVerificationForm::sendVerificationEmail()` gained an optional third argument.
- `SiweMessageValidator::parseSiweMessage()` and `EmailVerificationController::determineErrorRedirect()`/`validatePathParameters()` are gone.
- The email form no longer refuses an email in use.
- `siwe_login` now hard-depends on `drupal:field`.

Nothing in fresh3 outside the module constructs these classes (19-05's grep, re-checked for `EthereumUserManager(`: none outside the clone's tests).

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 1 - Bug] The install hook failed on a site without the field module, and its block failed strict schema**
- **Found during:** Task 1, first Functional run (all 4 tests errored in `setUp()`).
- **Issue:**
  - `siwe_login_install()` creates `FieldStorageConfig`, but the info.yml didn't declare `drupal:field`, so the install failed with `"field_storage_config" entity type does not exist`.
  - The block it places has a `button_text` setting with no schema (`SchemaIncompleteException`).
- **Fix:** added `drupal:field` to `dependencies`, and a `block.settings.siwe_login_block` schema (`type: block_settings`, `button_text: label`).
- **Files modified:** `siwe_login.info.yml`, `config/schema/siwe_login.schema.yml`.
- **Commit:** `500a34a`.

**2. [Rule 2 - Missing critical] `pending_siwe_data` kept on the unused-email path too**
- **Found during:** Task 3.
- **Issue:** the plan keeps `pending_siwe_data` on the clash path, so that competing links can exist, and says the unused path "keeps today's behaviour", which deletes it. With that split, revisiting `/siwe/email-verification` after a submit would show the form for a clashing email and "No pending SIWE authentication found" for an unused one. That is an enumeration signal, which the must-have truth forbids.
- **Fix:** both paths keep it until a link is confirmed. The uid 0 confirmation now deletes it before login. `testResponseIsIdenticalForUnusedAndClashingEmail` asserts that the revisit looks the same in both cases.
- **Commit:** `ccb94db`.

**3. [Rule 2 / orchestrator fact 3] `siwe_login_test` module keeps the site under test offline**
- The Kernel MockHandler only covers the runner. Every Functional test enables `siwe_login_test`, whose service provider replaces `http_client` on the site under test with an empty-MockHandler client. ENS needs no stub: web3p is absent, so the resolver reports unavailable, which is the branch the plan accepts.
- **Files:** `tests/modules/siwe_login_test/*` (not in the plan's file list).
- **Commit:** `80c5a76`.

**4. [Orchestrator fact 2] Real HTTP server for BrowserTestBase**
- **Why not option (a):** the DDEV web container runs no nginx or php-fpm. Its `/var/www` is the `fresh3_project_mutagen` volume, not the host tree, so test sites the runner writes to `html/sites/simpletest/` would reach it late or not at all.
- **What ran instead (option (b)):**
  - A throwaway container `siwe-fn-web`, from the same `ddev/ddev-webserver:v1.24.6-fresh3-built` image, on `ddev-fresh3_default` with alias `siwe-web`.
  - It ran `php8.3 -S 0.0.0.0:8080 -t html html/.ht.router.php` with `PHP_CLI_SERVER_WORKERS=4`, as the host uid, with the host tree bind-mounted.
  - A core UserLoginTest passed over it first.
- **Runner:** a copy, `repos/run-phpunit-functional.sh`, points `SIMPLETEST_BASE_URL` at it. It also overrides `BROWSERTEST_OUTPUT_DIRECTORY` to the gitignored `html/sites/simpletest/browser_output`, because phpunit.xml's `/var/www/html/sites/...` path is outside the docroot in this layout.
- **Config untouched:** no config file on disk changed and `repos/run-phpunit.sh` was not edited. The container was removed at the end.

**5. [Orchestrator fact 1] PHPUnit via the runners instead of `ddev exec`**
- The literal `ddev exec vendor/bin/phpunit ...` verifies are recorded in `.planning/WINDOWS.md` as entries 7 and 8 (kind `unrun-verify`).

**6. [Scope, tests] Extras beyond the behaviour list**
- AccountLinkTest has 8 cases, not 7. The extra is a blocked target.
- EmailClashLinkTest also checks:
  - that the real link still works after the tampered one;
  - that the form revisit looks the same for an unused and a clashing email.
- The Functional base gained email-form, mail-link and holder helpers in Task 2, outside Task 2's file list.

**7. [Test accuracy] What refuses the second competing link**
- In `testCompetingPendingLinksBindOnce`, opening X's link logs the session in as X. From then on, the PrivateTempStore owner is X's uid, so Z's `link_<hash>` entry is not found and the same-browser refusal applies. The uniqueness recheck never runs in that case.
- `1a8ce35` pins that by asserting the message. The uniqueness recheck itself is exercised over HTTP by `testAddressRegisteredElsewhereBeforeConfirmation` (message "can no longer be used") and in Kernel by `testAddressHeldElsewhereIsRefused`.

**8. [Process] Commits**
- All code commits are in the clone, made with `git -C repos/siwe_login` from the fresh3 root. The pin guard and the detached-HEAD check ran before each one.

---

**Total deviations:** 8 (1 bug fix, 2 missing-critical, 2 orchestrator facts, 2 test scope/accuracy, 1 process)
**Impact on plan:** every must-have truth and both prohibitions hold and are tested over HTTP or in Kernel. Only the literal `ddev` forms were not run.

## Precondition

The Task 1 precondition was checked read-only:
- `ddev-fresh3-web` and `ddev-fresh3-db` report running.
- `html/core/phpunit.xml` sets `SIMPLETEST_BASE_URL`.

`ddev describe` reports the project not running, because of the partial start. So the precondition was taken as met through the equivalent runner and the throwaway HTTP server, per orchestrator facts 1 and 2.

## Issues Encountered

- PHPUnit 9 runs only the first of several test-file arguments, so files were run one at a time.
- The shared DB has 17 `test<prefix>` tables. They are all `create_time` 03:55 UTC (the DB container start), before this run, so they were left alone.

## Known Stubs

None.

## Threat notes for 19-07 / 19-12 (THREAT-MODEL.md)

- **T-19-16:** BareAddressLoginTest shows that the sandbox shape gets 400 with the fixed body, a text/plain body gets 415, and the session stays anonymous.
- **Recovery row:** cite RecoveryPathTest.
  - Default config: no deliverable recovery path (an `@ethereum.local` mail and no password).
  - Verified email: Drupal's reset mail reaches that address.

  Word the WaaP recovery fallback conditionally on `require_email_verification`.
- **T-19-17 / T-19-18 / T-19-36 / T-19-47 / T-19-48:** mitigated as planned. See D4 and D5 in `coverage`.
- **Residual:** the link mail reuses the `email_verification` body, which says "To complete your registration". That wording is off for an existing account, and a dedicated mail key would be clearer. 19-13 or Tom should decide.
- **19-13** still owns:
  - stage enforcement on `/siwe/create-username`;
  - serialized account-creation writers under the same `siwe_login_link:` address lock;
  - the race where an email becomes used between the form submit and the uid 0 confirmation.

## Deferred to Tom

1. **Literal DDEV forms** (once mkcert is back and `ddev start` completes):
   - Run `ddev exec vendor/bin/phpunit -c /var/www/html/html/core/phpunit.xml` on each of `BareAddressLoginTest.php`, `EnsHandoffTest.php`, `RecoveryPathTest.php`, `Kernel/AccountLinkTest.php`, `repos/siwe_login/tests/src/Functional` and `repos/siwe_login/tests`.
   - Expect 4, 2, 2, 8, 16 and 207 tests.
   - These need DDEV's nginx serving `http://web`, and Mutagen synced first.
2. **Real mail and browser (D7):** check the D-12 link mail through the instance's mailer (Resend) and open it in a real browser. Tonight used the test mail collector only.
3. **Link mail wording:** decide whether existing-account links get their own mail key and text (see the residual above).
4. **Clone commit trailers:** the seven new clone commits (`500a34a` to `1a8ce35`) carry `Co-Authored-By: Claude ...` and `Claude-Session:` trailers. Strip them before any drupal.org push if you don't want them there.
5. **Nothing pushed:** the clone's `1.0.x` is now 26 commits ahead of `origin/1.0.x`.

## User Setup Required

None.

## Next Phase Readiness

- **19-07** can cite the recovery facts and the T-19-16/17/18/35/36/47/48 mitigations.
- **19-10** can reuse `SiweFunctionalTestBase` for the WaaP fixture, including D-13: `require_email_verification` applies identically on the same endpoint.
- **19-13** builds on `linkVerifiedAddress()`'s `siwe_login_link:<sha256>` lock name for the account-creation writers. Two things it needs to know:
  - `EthereumUserManager` now needs `@lock`.
  - Functional tests need `repos/serve-functional-site.sh` running and `repos/run-phpunit-functional.sh`. The full suite must use the functional runner, because `run-phpunit.sh` points at `http://web`, which serves nothing.
- WAAP-01 is shared with 19-10 (`requirements.ready-ids` reports it blocked), so it is not marked complete here.

---
*Phase: 19-siwe-hardening-waap-login-threat-model*
*Completed: 2026-11-04*

## Self-Check: PASSED

All 9 created files exist in the clone. Clone commits 500a34a, 80c5a76, c646d1b, 6a60129, 213d4d6, ccb94db and 1a8ce35 are ancestors of the clone HEAD, and the clone working tree is clean. Every `must_haves.artifacts` `contains` string is present. composer.json and composer.lock are unchanged, and the throwaway container siwe-fn-web is removed.
