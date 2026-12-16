---
phase: 19-siwe-hardening-waap-login-threat-model
plan: 05
subsystem: auth
tags: [siwe, eip-1271, eth_getCode, contract-wallet, fail-closed, guzzle, mockhandler, sri, settings-php, phpunit, kernel-test]

requires:
  - phase: 19-03
    provides: "SignatureVerifier::verify() (FALSE on wrong signer) and MalformedSignatureException for non-65-byte signatures; pinned eip1271.json fixtures"
  - phase: 19-04
    provides: "SiweMessageValidator::validateMessage() with the nonce consumed before step (4); chain_id / chain_rpc_url config keys; SiweKernelTestBase helpers"
provides:
  - "ContractWalletDetector (siwe_login.contract_wallet_detector): classify(address) = eoa | contract | unknown via eth_getCode over core http_client"
  - "ContractWalletNotSupportedException(bool $confirmed), isConfirmed(), MESSAGE_CONFIRMED / MESSAGE_UNCONFIRMED constants"
  - "Validator step (4): a FALSE verify or a MalformedSignatureException goes to classify(), after the nonce is consumed; no branch returns a login"
  - "/siwe/verify error contract: 403 message A (contract), 401 message B (RPC can't tell), 400 one fixed string for everything else; 415 unchanged"
  - "ethers 6.16.0 UMD with sha384 SRI and crossorigin anonymous; web3onboard esm.sh imports pinned to exact versions"
  - "fresh3 settings.php: normalised SERVICE_FQDN_OPENSOCIAL -> expected_domain + expected_uri; SIWE_CHAIN_ID -> chain_id; SIWE_CHAIN_RPC_URL -> chain_rpc_url"
  - "SiweKernelTestBase: http_client defaults to an empty MockHandler (no Kernel test can reach a network)"
affects: [19-06, 19-07, 19-08, 19-10, 19-11, 19-13]

actuals:
  tokens: 11164
  tasks: 2
  commits: 1
  clone_commits: 4
plan_head_before: 62a2aae2abd2aa00aad38478b56fafa946f94726
plan_head_after: f87dcc446d27c843950dd874ac22287534f49b67
clone_head_before: ae7791c
clone_head_after: 80ff00d

tech-stack:
  added: []
  patterns:
    - "The RPC is consulted only after an EOA signature check failed, and only to word the rejection; every outcome of the classifier throws"
    - "Kernel tests replace http_client with a Guzzle Client on a MockHandler plus Middleware::history to count requests actually served"
    - "Controller error bodies are fixed strings; exception text goes to the siwe_login logger only"

key-files:
  created:
    - repos/siwe_login/src/Service/ContractWalletDetector.php
    - repos/siwe_login/src/Exception/ContractWalletNotSupportedException.php
    - repos/siwe_login/tests/src/Kernel/ContractWalletTest.php
    - repos/siwe_login/tests/src/Kernel/ErrorResponseTest.php
  modified:
    - repos/siwe_login/src/Service/SiweMessageValidator.php
    - repos/siwe_login/siwe_login.services.yml
    - repos/siwe_login/src/Controller/SiweAuthController.php
    - repos/siwe_login/siwe_login.libraries.yml
    - repos/siwe_login/js/siwe-web3onboard.js
    - repos/siwe_login/tests/src/Kernel/SiweKernelTestBase.php
    - repos/siwe_login/tests/src/Kernel/MessagePolicyTest.php
    - html/sites/default/settings.php

key-decisions:
  - "A JSON-RPC null result, error, non-hex result or transport failure at one URL moves on to the next URL (at most 2); only a hex string result is an answer"
  - "chain_rpc_url, when set, is the only URL tried; without it only chain 1 has RPCs (ethereum_provider_url, then RpcProviderManager fallbacks), any other chain is UNKNOWN with zero requests"
  - "The controller catches ContractWalletNotSupportedException first (403 confirmed / 401 unconfirmed, its own fixed text), then every other \\Exception as 400 'Sign-in failed. Please request a new sign-in and try again.'"
  - "SIWE_CHAIN_ID is applied only when it is a non-empty digit string (ctype_digit); the FQDN override always writes expected_uri as https://<host[:port]>, even for an http:// input"
  - "ethers stays pinned to 6.16.0 as planned even though npm latest is 6.17.0; the jsDelivr hash recomputed tonight equals the research value"

patterns-established:
  - "Every siwe_login Kernel test starts with a no-network http_client; a test that needs RPC answers installs its own MockHandler and calls resetSiweServices() (which now also drops the detector)"

requirements-completed: []

coverage:
  - id: D1
    description: "EOA login succeeds with zero RPC requests (a queued answer stays unconsumed)"
    requirement: SIWE-03
    verification:
      - kind: integration
        ref: "repos/siwe_login/tests/src/Kernel/ContractWalletTest.php#testEoaLoginMakesNoRpcRequest"
        status: pass
    human_judgment: false
  - id: D2
    description: "Contract wallet rejected 403 with message A: argent and loopring addresses with a test-key signature, and the unmodified 66-byte loopring signature (nonce consumed: the replay gets the generic 400 without another RPC request)"
    requirement: SIWE-03
    verification:
      - kind: integration
        ref: "ContractWalletTest#testArgentAddressWithCodeIsRejectedAsContract, #testLoopringAddressWithCodeIsRejectedAsContract, #testLoopringSixtySixByteSignatureWithCodeIsRejectedAsContract"
        status: pass
    human_judgment: false
  - id: D3
    description: "Fail closed: ConnectException, null result, JSON-RPC error, 66-byte signature with the RPC down, and a non-mainnet chain without chain_rpc_url (zero requests) all give 401 message B; 0x and 0x0 (and a 66-byte signature for an EOA) give the generic 400; every rejection keeps the user count unchanged, the user anonymous and the RPC at <= 2 requests"
    requirement: SIWE-03
    verification:
      - kind: integration
        ref: "ContractWalletTest (OK (15 tests, 158 assertions)); #testMainnetFallbackTriesAtMostTwoUrls; #testDetectorSendsEthGetCode (lowercase address, latest, timeout 3, connect_timeout 2)"
        status: pass
    human_judgment: false
  - id: D4
    description: "Error bodies are fixed strings; parser, policy, nonce, request-data and unexpected-exception text is logged on siwe_login and never in the body; non-JSON stays 415 with a fixed string"
    requirement: SIWE-03
    verification:
      - kind: integration
        ref: "repos/siwe_login/tests/src/Kernel/ErrorResponseTest.php (OK (6 tests, 48 assertions))"
        status: pass
    human_judgment: false
  - id: D5
    description: "ethers pinned to 6.16.0 with SRI and crossorigin; esm.sh imports pinned to exact versions"
    requirement: SIWE-03
    verification:
      - kind: other
        ref: "curl jsDelivr | openssl sha384 -> grep -c in libraries.yml = 1; grep -c 'ethers@6/dist' = 0; Symfony Yaml parse shows integrity + crossorigin; node --check siwe-web3onboard.js; the four pinned esm.sh URLs answer 200"
        status: pass
    human_judgment: false
  - id: D6
    description: "fresh3 settings.php overrides: normalised FQDN gives expected_domain/expected_uri; SIWE_CHAIN_ID / SIWE_CHAIN_RPC_URL"
    requirement: SIWE-03
    verification:
      - kind: other
        ref: "php8.3 -l in the DDEV webserver image (no syntax errors); settings.php include with SERVICE_FQDN_OPENSOCIAL=https://Cascadia.localnodes.xyz/ printed 'cascadia.localnodes.xyz https://cascadia.localnodes.xyz'; grep gates 2 and 1"
        status: pass
    human_judgment: false
  - id: D7
    description: "Real browser behaviour: a Safe or other contract wallet sees message A in the login UI"
    requirement: SIWE-03
    verification: []
    human_judgment: true
    rationale: "Needs a running DDEV router and a contract wallet in a browser; not run tonight. The JS clients show the error body as is (unchanged code path), but no test drives the browser"

duration: 14min
completed: 2026-11-04
status: complete
---

# Phase 19 Plan 05: Contract wallets fail closed, fixed error strings, pinned CDN JS, per-instance SIWE overrides Summary

**A smart-contract wallet can no longer get a confusing error or slip past siwe_login. When a signature doesn't verify as a normal wallet (EOA) signature, including Loopring's 66-byte signature, the address is checked once with `eth_getCode`. That check only decides the wording: 403 "Smart-contract wallets (like Safe) aren't supported..." when there is code, 401 with the softer message when the RPC can't tell, and the generic 400 for a normal wallet. Every branch rejects. Error bodies are now fixed strings, ethers is pinned with SRI, and fresh3 can set the SIWE URI and chain per instance.**

## Performance

- **Duration:** about 14 min
- **Started:** 2026-11-04T12:08:07Z
- **Completed:** 2026-11-04T12:21:38Z
- **Tasks:** 2 of 2
- **Files created or modified:** 12 (11 in the siwe_login clone, 1 in fresh3), plus this SUMMARY and the windows ledger

## Accomplishments

- **ContractWalletDetector** (clone `2dc73c2`):
  - POSTs `{"jsonrpc":"2.0","id":1,"method":"eth_getCode","params":[<lowercase address>,"latest"]}` through core `http_client`, with `timeout` 3 and `connect_timeout` 2.
  - URL choice: `chain_rpc_url` alone when set. Otherwise only chain 1 has RPCs (`ethereum_provider_url`, then `RpcProviderManager::getProviderUrls()`, deduplicated). It tries at most 2 URLs.
  - A result matching `^0x0*$` (case-insensitive) is EOA; any other hex string is CONTRACT. Exceptions, JSON-RPC errors and null, non-string or non-hex results are all UNKNOWN. Each failure logs a warning with only the URL host and the error class.
  - It doesn't use web3p (`grep -c Web3` = 0).
- **Validator step (4)** (clone `2dc73c2`): `verify()` returning FALSE, or throwing `MalformedSignatureException`, leads to `rejectUnverifiedSignature()`. That method is typed `never`, so it always throws: CONTRACT gives `ContractWalletNotSupportedException(TRUE)`, UNKNOWN gives `(FALSE)`, EOA gives `InvalidSiweMessageException('Signature verification failed')`. Only the typed exception is caught, and the catch sits after step (3), so the nonce is still consumed before recovery.
- **Controller** (clone `80ff00d`): `ContractWalletNotSupportedException` returns its own fixed message with 403 (confirmed) or 401 (unconfirmed). Every other `\Exception` returns 400 with "Sign-in failed. Please request a new sign-in and try again." Both branches log `SIWE verification failed: @message` on `siwe_login`. The 415 and the 401 "Authentication failed" paths are unchanged.
- **Supply chain** (clone `80ff00d`):
  - `libraries.yml` loads `https://cdn.jsdelivr.net/npm/ethers@6.16.0/dist/ethers.umd.min.js` with `integrity: sha384-id0TslbJZjX9r2IGNL8B1MyE0pjkF0h8S+5bc8YV+VE+AQ7N1aOlGKYy+Dy3CD0V` and `crossorigin: anonymous`. That hash, recomputed tonight, equals the research value byte for byte.
  - `siwe-web3onboard.js` imports `@web3-onboard/core@2.24.1`, `injected-wallets@2.11.3`, `walletconnect@2.6.3` and `ethers@6.16.0` from esm.sh. Versions came from registry.npmjs.org `latest`, and all four URLs answer 200.
- **fresh3 settings.php** (`f87dcc4`):
  - `SERVICE_FQDN_OPENSOCIAL` gets `https://` added when it has no scheme, then goes through `parse_url`. `$siwe_host` is the lowercased host plus `:port` when present, and it feeds both `expected_domain` and `expected_uri` (`https://` + host). A value with no host sets neither key.
  - `SIWE_CHAIN_ID` sets `chain_id` only when it is all digits, and `SIWE_CHAIN_RPC_URL` sets `chain_rpc_url`.
  - Cases checked:

    | Input | Result |
    |-------|--------|
    | `https://Cascadia.localnodes.xyz/` | `cascadia.localnodes.xyz` / `https://cascadia.localnodes.xyz` |
    | `Cascadia.localnodes.xyz` | same as above |
    | `http://localhost:8443/path/` | `localhost:8443` / `https://localhost:8443` |
    | `https://` or empty | neither key set |
    | `SIWE_CHAIN_ID=abc` | `chain_id` not set |

- **Full suite:** `Tests: 183, Assertions: 677, Skipped: 1`, exit 0, no FAILURES or ERRORS. The skip is 19-01's EnsResolverTest case (e), web3p absent. The output is in the gitignored `repos/.parity/full-suite-19-05.txt`.

## Task Commits

siwe_login clone (local `1.0.x`, nothing pushed):

1. **Task 1 RED:** `bdf7691` test: contract-wallet fail-closed cases (SIWE-03)
2. **Task 1 GREEN:** `2dc73c2` feat: fail closed for smart-contract wallets via eth_getCode (SIWE-03)
3. **Task 2 RED:** `5c4792f` test: fixed error bodies, 403/401 contract-wallet mapping
4. **Task 2 GREEN:** `80ff00d` fix: fixed error strings, SRI-pinned ethers, exact web3onboard versions

fresh3 (main):

- `f87dcc4` feat(19): per-instance SIWE expected_uri/chain_id/chain_rpc_url overrides

**Measured counts:** fresh3 `git rev-list --count 62a2aae..HEAD` = 1 at SUMMARY time (`f87dcc4`, this plan's only fresh3 code commit). Clone `git -C repos/siwe_login rev-list --count ae7791c..HEAD` = 4.

## Files Created/Modified

Clone (`repos/siwe_login`):
- `src/Service/ContractWalletDetector.php` (new): the classifier described above.
- `src/Exception/ContractWalletNotSupportedException.php` (new): `__construct(bool $confirmed)`, `isConfirmed()`, and messages A and B as constants.
- `src/Service/SiweMessageValidator.php`: the constructor takes the detector (8th argument); adds the step (4) branch and `rejectUnverifiedSignature()`.
- `siwe_login.services.yml`: registers `siwe_login.contract_wallet_detector` (`@http_client`, `@config.factory`, `@siwe_login.rpc_provider_manager`, `@logger.factory`) and injects it into the validator.
- `src/Controller/SiweAuthController.php`: the error mapping, `GENERIC_ERROR` and `logVerifyFailure()`.
- `siwe_login.libraries.yml`, `js/siwe-web3onboard.js`: the pins.
- `tests/src/Kernel/ContractWalletTest.php` (15 tests), `tests/src/Kernel/ErrorResponseTest.php` (6 tests).
- `tests/src/Kernel/SiweKernelTestBase.php`: a no-network `http_client`, and `resetSiweServices()` now also drops the detector.
- `tests/src/Kernel/MessagePolicyTest.php`: the other-key case queues `0x` and asserts the exact EOA wording.

fresh3: `html/sites/default/settings.php`.

## TDD Gate Compliance

As in 19-03 and 19-04, the RED/GREEN commits are in the clone with the plan's own message text, so a fresh3 log grep for `test(19-05):` finds nothing. Each GREEN descends from its RED. `tdd_mode` is off, so the classifier gate was not run. Semantic RED assessment:

- **Task 1 RED** (`bdf7691`): 15 tests, 4 errors and 8 failures.
  - 3 errors are `Class "Drupal\siwe_login\Service\ContractWalletDetector" not found`, plus 1 uncaught generic `InvalidSiweMessageException` where the typed one was expected.
  - The 8 failures are wrong wording: `'Signature verification failed'` or `'Malformed signature'` came back where message A or B was expected.
  - The 3 passes are the EOA zero-request case and the two `0x`/`0x0` cases. Those were already true at 19-04 and are regression guards.
  - JUnit is in the gitignored `repos/.parity/contract-red.xml`.
- **Task 2 RED** (`5c4792f`): ContractWalletTest had 11 failures, all status codes (400 where 403 or 401 was expected) or echoed exception text. ErrorResponseTest had 5 failures, all bodies carrying exception text instead of the fixed string. The 415 test passed, since that behaviour already existed.
- **REFACTOR:** none.

## Verification results

All PHPUnit runs used `repos/run-phpunit.sh` (DDEV's built webserver image, DDEV network, tree bind-mounted live).

| Check | Result |
|-------|--------|
| `run-phpunit.sh .../Kernel/ContractWalletTest.php` (>= 10 tests) | `OK (15 tests, 158 assertions)` |
| `grep -c MalformedSignatureException` validator; `grep -c loopring` ContractWalletTest | 2; 7 |
| `grep -c Web3` ContractWalletDetector.php | 0 |
| `run-phpunit.sh .../Kernel/ErrorResponseTest.php` | `OK (6 tests, 48 assertions)` |
| `run-phpunit.sh repos/siwe_login/tests` | `Tests: 183, Assertions: 677, Skipped: 1`, exit 0 |
| Live ethers hash `grep -c "sha384-$H"` libraries.yml | 1 |
| `grep -c 'ethers@6/dist'` libraries.yml | 0 (baseline 1) |
| `php8.3 -l html/sites/default/settings.php` (DDEV image) | No syntax errors detected |
| Non-comment `SIWE_CHAIN_ID` / `['expected_uri']` in settings.php | 2 / 1 |
| FQDN normalisation (`https://Cascadia.localnodes.xyz/`) | `cascadia.localnodes.xyz https://cascadia.localnodes.xyz` |
| composer.json / composer.lock shasums | unchanged (`1c5b048...`, `95af842...`) |

## Decisions Made

See `key-decisions` above.

**BC note for the drupal.org release:**
- `SiweMessageValidator::__construct()` gained an 8th argument (`ContractWalletDetector`).
- `/siwe/verify` error bodies no longer carry exception text, and contract-wallet rejections now answer 403 or 401 instead of 400.

Nothing in fresh3 outside the module constructs the validator or parses those bodies (grep over `repos`, `html/modules/custom`).

## Deviations from Plan

### Auto-fixed Issues

**1. [Orchestrator fact 1] PHPUnit via `repos/run-phpunit.sh` instead of `ddev exec`**
- Every `ddev exec vendor/bin/phpunit -c html/core/phpunit.xml X` ran as `repos/run-phpunit.sh X`. The literal forms are recorded in `.planning/WINDOWS.md` (kind `unrun-verify`).

**2. [Rule 3 - Blocking] `ddev exec php -l` and the `ddev exec "... drush php:eval ..."` normalisation check**
- **Issue:** `ddev exec` refuses to run, and drush isn't available (19-04 Deviation 2).
- **Fix:** ran `php8.3 -l` in the same DDEV webserver image. For the drush check, a PHP script stubs `$app_root`, `$site_path`, `$databases`, `$settings` and `$config`, sets `SERVICE_FQDN_OPENSOCIAL=https://Cascadia.localnodes.xyz/`, includes the real `settings.php` (also with `IS_DDEV_PROJECT=true`) and echoes the two keys. It printed exactly `cascadia.localnodes.xyz https://cascadia.localnodes.xyz`.
- This reads the `$config` override that drush would see at runtime. It does not read active config through `\Drupal::config()`, which needs a bootstrapped site. The script is in the gitignored `repos/.parity/siwe-settings-norm.php`. The literal form is recorded in WINDOWS.md.

**3. [Rule 2 - Missing critical] No-network default `http_client` in SiweKernelTestBase**
- **Issue:** once Task 1 was GREEN, any Kernel test with a non-verifying signature on chain 1 (for example `MessagePolicyTest::testSignatureByAnotherKeyIsRejected`) would reach `RpcProviderManager`'s public mainnet RPCs. That makes live network calls from the test suite, which tonight's limits forbid, and makes it flaky.
- **Fix:** the base class `setUp()` now installs a Guzzle Client on an empty `MockHandler`, so any request a test did not queue throws and the detector fails closed. `resetSiweServices()` also drops `siwe_login.contract_wallet_detector`, so a replaced `http_client` takes effect.
- **Files modified:** `tests/src/Kernel/SiweKernelTestBase.php` (not in the plan's file list).
- **Commit:** `bdf7691`.

**4. [Rule 1 - Test accuracy] `MessagePolicyTest::testSignatureByAnotherKeyIsRejected`**
- **Issue:** after the change above, the test still passed, but only because `expectExceptionMessage()` is a substring match and message B starts with "Signature verification failed".
- **Fix:** the test queues an `eth_getCode` answer of `0x` and asserts the exact generic message, and that the exception is not a `ContractWalletNotSupportedException`.
- **Commit:** `2dc73c2`.

**5. [Scope, test additions] Extra cases beyond the plan's behaviour list**
- ContractWalletTest has 15 tests rather than 10. The extras are `0x0`, a JSON-RPC error, the two-URL cap on the mainnet fallback (2 ConnectExceptions with a third answer queued, so exactly 2 served and UNKNOWN), the `eth_getCode` request shape and timeouts, and a validator-level check of the typed exception and `isConfirmed()`.
- ErrorResponseTest also checks that the real reason reaches the `siwe_login` logger.

**6. [Process] fresh3 commit on `main`**
- Same as 19-01 and 19-04: sequential dispatch on the shared tree, with the pin guard and the detached-HEAD check run before every commit. Clone commits were made with `git -C repos/siwe_login` from the fresh3 root.

---

**Total deviations:** 6 (1 orchestrator fact, 1 environment blocker, 1 missing-critical test guard, 1 test accuracy fix, 1 test scope, 1 process)
**Impact on plan:** every must-have truth holds and is tested. The literal `ddev` forms were not run tonight; equivalent runs were done.

## Precondition

The Task 1 `<precondition>` was checked read-only. `ddev-fresh3-web` and `ddev-fresh3-db` report `running` (`docker inspect`), and `html/core/phpunit.xml` exists. `ddev describe` reports the project not running because of the partial start, so the precondition was taken as met through the equivalent runner, per orchestrator fact 1 (same as 19-04).

## Threat notes for 19-07 (THREAT-MODEL.md)

- **T-19-15 / T-19-SC residual:** the four esm.sh imports in `siwe-web3onboard.js` are dynamic `import()` calls, which can't carry Subresource Integrity. Exact versions stop silent upgrades but not a compromised CDN. The client stays off by default (`web3onboard_enabled: false`), and no LocalNodes instance enables it. Tom has to decide whether to accept this risk.
- **T-19-13:** the RPC can only pick between three rejections. A spoofed or hostile RPC can at most change 403 to 401 or 400; it can't cause an acceptance.
- **requiredChains: [1] in web3onboard** (Round 2 deferral) is unchanged; it is a residual for 19-07.

## Issues Encountered

None beyond the deviations.

## Known Stubs

None.

## Deferred to Tom

1. **Literal DDEV forms** (once mkcert is back and `ddev start` completes):
   - Run `ddev exec vendor/bin/phpunit -c /var/www/html/html/core/phpunit.xml` on `repos/siwe_login/tests/src/Kernel/ContractWalletTest.php`, then on `repos/siwe_login/tests`. Expect 15 and 183 tests.
   - Run `ddev exec php -l html/sites/default/settings.php`.
   - Run the plan's `ddev exec "SERVICE_FQDN_OPENSOCIAL=https://Cascadia.localnodes.xyz/ vendor/bin/drush php:eval '...'"` check. Expect `cascadia.localnodes.xyz https://cascadia.localnodes.xyz`.
2. **Coolify env vars:** none were set, and nothing was deployed. When an instance should use a non-mainnet chain or its own RPC, set `SIWE_CHAIN_ID` and `SIWE_CHAIN_RPC_URL` on it. `SERVICE_FQDN_OPENSOCIAL` is already provided by Coolify, so `expected_uri` follows from it after the next fresh deploy.
3. **Browser check (D7):** a Safe or other contract wallet should see message A in the login UI.
4. **Clone commit trailers:** the four new clone commits (`bdf7691` to `80ff00d`) carry `Co-Authored-By: Claude ...` and `Claude-Session:` trailers. Strip them before any drupal.org push if you don't want them there.
5. **Nothing pushed:** the clone's `1.0.x` is now 19 commits ahead of `origin/1.0.x`.
6. **web3onboard residual:** the risk decision for 19-07, described above.

## User Setup Required

None tonight. The optional per-instance env vars are listed under Deferred to Tom.

## Next Phase Readiness

- **19-06** owns the email-onboarding consumers. The validator constructor now has 8 arguments, and any new test that builds it by hand must pass the detector.
- **19-07** can record the esm.sh residual and the `requiredChains` residual. The `/siwe/verify` error contract is 403, 401, 400 and 415.
- **19-10 and 19-11** (WaaP): WaaP's EOA-style signatures take the zero-RPC happy path. Any non-verifying WaaP signature goes through the classifier like every other login.
- SIWE-03 is shared with another 19-xx plan (`requirements.ready-ids` reports it blocked), so it is not marked complete here.

---
*Phase: 19-siwe-hardening-waap-login-threat-model*
*Completed: 2026-11-04*

## Self-Check: PASSED

All 4 created files exist in the clone. Clone commits bdf7691, 2dc73c2, 5c4792f and 80ff00d are ancestors of the clone HEAD, and fresh3 commit f87dcc4 is an ancestor of HEAD. The clone working tree is clean, and composer.json and composer.lock are unchanged.
