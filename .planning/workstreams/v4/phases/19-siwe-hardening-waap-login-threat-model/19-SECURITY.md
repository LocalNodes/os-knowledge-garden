---
phase: "19"
slug: "siwe-hardening-waap-login-threat-model"
status: verified
# threats_open = count of OPEN threats at or above workflow.security_block_on severity (the blocking gate)
threats_open: 0
asvs_level: 1
created: "2026-11-05"
---

# Phase 19: Security

> Per-phase security contract: threat register, accepted risks, and audit trail.
> The project threat model (STRIDE per component, Tom's accept stamps, revisit triggers) is [docs/security/THREAT-MODEL.md](../../../docs/security/THREAT-MODEL.md). This file covers the phase plans' own T-19 registers.

---

## Trust Boundaries

| Boundary | Description | Data Crossing |
|----------|-------------|---------------|
| Browser to `/siwe/nonce` and `/siwe/verify` | Anonymous public endpoints | SIWE message and signature, wallet address, session cookie |
| Browser to jsDelivr and esm.sh | Third-party code (ethers, WaaP SDK, web3onboard) | Script bytes, pinned with SRI where possible |
| Browser to the WaaP iframe (human.tech) | Login identity (email or social) and key custody | Signature requests and results |
| Drupal to the Ethereum RPC | ENS and contract-code reads | Wallet address |
| Client to Cloudflare to Traefik to Drupal | Reverse-proxy chain | X-Forwarded-For and Proto (trusted only from Cloudflare and the app's own /24) |
| Agent to drupal.org | Release refs and tags | Pushed only on Tom's word |

---

## Threat Register

Built from the 13 plans' `<threat_model>` blocks (66 threats). Verified by gsd-security-auditor (ASVS L1, block_on high); the installed-package evidence was added by the orchestrator.

| Threat ID | Category | Component | Severity | Disposition | Mitigation / evidence | Status |
|-----------|----------|-----------|----------|-------------|------------|--------|
| T-19-01 | Tampering | composer.lock via switch-clone | high | mitigate | The plugin was never run. The manual symlink fallback was used and composer.json and composer.lock stayed byte-identical (19-01-SUMMARY:46, :149). Re-checked: `html/modules/contrib/siwe_login` -> `../../../repos/siwe_login` | closed |
| T-19-02 | Denial of service | EnsResolver eager Web3 | high | mitigate | `src/Service/EnsResolver.php:182-184` `class_exists(Web3::class)`; `:218-230` lazy `ensureWeb3()`. Tests: `EnsResolverTest::testDependencyAbsentConstructsAndResolvesToNull` and the `LoginHappyPathTest` tracer | closed |
| T-19-03 | Repudiation | D-06 red evidence | medium | mitigate | Clone `22d8e9a` touches only `tests/src/Kernel/ReplayTest.php`. 19-REPLAY-RED.txt:1 records the SHA, and its output is "FAILURES! Tests: 2, Assertions: 13, Failures: 2" on the named assertions. ReplayTest is unchanged from 22d8e9a to 004eeb9 | closed |
| T-19-30 | Denial of service | EnsResolver failover NULL Web3 | medium | mitigate | `EnsResolver.php:290-296` calls `ensureWeb3()` at the top of every failover iteration. Tests: `EnsResolverTest::testFailoverRebuildsWeb3ForTheNextProvider`, `::testResolutionAfterFailoverStartsAtFirstProvider`, `::testAllProvidersFailingReturnsNullAndResetsIndex`, `::testRealWeb3PresentConstructsLazily` (skipped without web3p) | closed |
| T-19-42 | Denial of service | NULL cached while unavailable | low | mitigate | `EnsResolver.php:333` and `:399` return on `!isAvailable()` before any cache get (`:339`, `:411`) or set. Test: `EnsResolverTest::testDependencyAbsentNeverTouchesTheCache` | closed |
| T-19-SC (19-01) | Tampering | composer global plugin | high | mitigate | The plugin was never run (19-01-SUMMARY:147). fresh3's composer files are byte-identical (:149). No package installs | closed |
| T-19-04 | Tampering | CDN-served SDK modules | high | mitigate | The spike's `waap-importmap.html` pins exact versions (`@2.4.2`, `@6.16.0`, `@5.0.1`) and has 6 integrity entries, one per static module. The same hashes ship in `waap-connector:modules/siwe_login_waap/config/install/siwe_login_waap.settings.yml:31-42`. 19-REVIEW: the hashes match the live jsDelivr bytes | closed |
| T-19-05 | Information disclosure | WalletConnect project ID | low | mitigate | `.gitignore:37` ignores `.ddev/.env`, and it is not tracked. Tracked config holds an empty value (siwe_login `config/install` :34, `siwe_login_waap.settings.yml:15`). settings.php:142 reads the env var. `git grep` finds no 32-hex project ID on main or origin/main. The .env contents were not read (secret guard) | closed |
| T-19-06 | Spoofing | WaaP iframe origin | medium | transfer | THREAT-MODEL.md:171 TM-51 "Transfer (human.tech WaaP)", and :167 TM-47 (key custody) | closed |
| T-19-31 | Tampering | Browser that ignores import-map integrity | medium | mitigate | 19-WAAP-SPIKE.md:94-112, run (c): a wrong entry hash was blocked, "SRI enforcement: enforced (HeadlessChrome 154.0.0.0)". The browser floor is TM-49, accepted by Tom (THREAT-MODEL:195) | closed |
| T-19-43 | Tampering | Transitive chunk swap | medium | mitigate | 19-WAAP-SPIKE.md:116-136, run (d): a wrong relative-chunk hash was blocked, "SRI transitive: enforced". Repeated on the Drupal page (waap-uat.md:41-54) | closed |
| T-19-SC (19-02) | Tampering | @human.tech/waap-sdk | high | mitigate | Tom approved version 2.4.2 at the blocking-human gate (19-02-SUMMARY:61). The SDK loads from the CDN only and was never npm-installed (19-WAAP-SPIKE.md:13). Pin and SRI as in T-19-04 | closed |
| T-19-07 | Tampering | SiweMessageParser | high | mitigate | Strict parser `src/Siwe/SiweMessageParser.php` (time ranges at :309). `tests/fixtures/spruceid/parsing_negative.json` holds 29 vectors (counted). Test: `SpruceidParsingTest::testNegativeVectorIsRejected` | closed |
| T-19-08 | Spoofing | SignatureVerifier | high | mitigate | `SignatureVerifier.php:47,58,68` throws the typed `MalformedSignatureException` before EC work; `:124` `hash_equals` on the recovered address. Tests: `SpruceidVerificationTest::testEip1271FixtureFailsEoaVerification`, `SiweEdgeCaseTest::testMalformedSignatureIsRejectedBeforeRecovery` | closed |
| T-19-44 | Tampering | Timestamp edge encodings, curve-invalid r/s | low | mitigate | Parser `:309` rejects seconds above 59. `SiweMessage.php:90` truncates fractions. `SignatureVerifier.php:93-94` rethrows library failures, and the r/s range guard runs before EC work (19-03 deviation, mutation-checked). Tests: `SiweEdgeCaseTest` (three leap-second cases, 9-digit fraction, zero r, s = n) | closed |
| T-19-SC (19-03) | Tampering | spruceid fixtures | low | mitigate | `tests/fixtures/spruceid/README.md:13` pins commit `911f6f2c…`. The sha256 of all 5 fixture files matches the README table (recomputed) | closed |
| T-19-09 | Spoofing | Replay of a captured message and signature | critical | mitigate | `SiweNonceStore.php:119-153`: `consume()` deletes the record (`:133`) before it checks binding, nonce, address and expiry. `SiweMessageValidator.php:186` consumes before signature recovery. Tests: `ReplayTest` (red at 22d8e9a, green in 19-REPLAY-GREEN.txt) | closed |
| T-19-10 | Spoofing | Cross-site reuse via client JSON fields | critical | mitigate | `SiweAuthController.php:270-275` reads only `message` and `signature` and validates once. The policy runs on parsed fields (`SiweMessageValidator.php:172-207`). Tests: `ReplayTest::testClientSuppliedFieldsCannotOverrideSignedMessage`, `EndpointContractTest::testVerifyIgnoresClientKeysBesidesMessageAndSignature` | closed |
| T-19-11 | Spoofing | Parallel POST race on one nonce | high | mitigate | Lock `'siwe_login_nonce:'` + binding (`SiweNonceStore.php:251`) around `issue()` (`:86-98`) and get/delete (`:125-149`). Lock failure throws (`:126-128`). Tests: `NonceStoreTest::testIssueAndConsumeLockTheSessionSlot`, `::testLockFailureRejects` | closed |
| T-19-12 | Spoofing | Login CSRF | medium | mitigate | `SiweAuthController.php:256-257` returns 415 unless the body is JSON; the nonce is session-bound. Tests: `EndpointContractTest::testVerifyWithTextPlainIsRejected`, `NonceStoreTest::testConsumeFromAnotherSessionIsRejected`, `BareAddressLoginTest::testSignedBodyAsTextPlainIsRejected` | closed |
| T-19-32 | Spoofing | Nonce shared across sessions of one user | high | mitigate | `SiweNonceStore.php:34` sets `SESSION_KEY = 'siwe_login.nonce_binding'`; `:195` binding in the record; `:137` `hash_equals`. Test: `NonceStoreTest::testTwoAuthenticatedSessionsOfOneUserAreSeparate` | closed |
| T-19-33 | Spoofing | Whole-second clock | low | mitigate | `SiweMessageValidator.php:335` uses `getCurrentMicroTime()`. `MessagePolicyTest:173` and `:187` use `replaceClock(T+0.4 / T+0.6)` | closed |
| T-19-45 | Denial of service | Client omits Expiration Time | medium | mitigate | `js/siwe-web3onboard.js:96-97,186` and `js/siwe-login.js:83` copy `expirationTime` from `/siwe/nonce`. The validator requires it (`:307-309`). `19-js-message-parity.mjs` (Node built-ins only) plus the roundtrip PHP, PARITY_OK (TM-11) | closed |
| T-19-SC (19-04) | Tampering | dependencies | low | accept | Acceptance recorded in the plan. Checked: composer `require` from `d1b06d7` to `004eeb9` only loses web3p, which moved to `suggest`. The parity script imports only `node:fs`, `node:path` and `node:vm` | closed |
| T-19-13 | Spoofing | Contract-wallet impersonation, RPC spoofing | high | mitigate | `SiweMessageValidator.php:192-199` runs ecrecover first. Every branch of `:216-225` (`rejectUnverifiedSignature(): never`) throws. Test: `ContractWalletTest`, 15 tests including the ConnectException, NULL-result and JSON-RPC-error cases | closed |
| T-19-14 | Information disclosure | /siwe/verify error bodies | medium | mitigate | `SiweAuthController.php:38` `GENERIC_ERROR`, `:384-386` fixed body. `:379` returns only the two constant strings of `ContractWalletNotSupportedException` (`:18`, `:23`). No `getMessage()` reaches a response body. Test: `ErrorResponseTest` (6 tests) | closed |
| T-19-15 | Tampering | ethers CDN library | high | mitigate | `siwe_login.libraries.yml:5-6`: `ethers@6.16.0` with sha384 integrity and crossorigin. Exact esm.sh pins at `js/siwe-web3onboard.js:14,20,26,121`. `config/install/siwe_login.settings.yml:32` `web3onboard_enabled: false`. Residual is TM-14 | closed |
| T-19-34 | Information disclosure | 66-byte signatures skip the contract wording | low | mitigate | `SiweMessageValidator.php:194-199` sends `MalformedSignatureException` to `rejectUnverifiedSignature()` after `consume()`. Tests: `ContractWalletTest::testLoopringSixtySixByteSignatureWithCodeIsRejectedAsContract`, `::testSixtySixByteSignatureForEoaAddressIsGenericFailure`, `::testSixtySixByteSignatureWithRpcDownIsUnconfirmed` | closed |
| T-19-46 | Denial of service | SERVICE_FQDN normalisation | medium | mitigate | Fixed on origin/main by PR #45 (2026-11-05): settings.php normalises SERVICE_FQDN_OPENSOCIAL with parse_url into expected_domain and expected_uri | closed |
| T-19-SC (19-05) | Tampering | ethers / @web3-onboard via CDN | medium | mitigate | As T-19-15. The web3onboard residual went to Tom: THREAT-MODEL.md:113 TM-14 "mitigate later … confirmed by: Tom Cox, 2026-11-05", and a self-hosted hashed bundle is a precondition for enabling the client | closed |
| T-19-16 | Spoofing | Address-only login | critical | mitigate | `SiweAuthController.php:270-275` requires `message` and `signature`, then runs the full `validateMessage()`. Test: `BareAddressLoginTest` (4 tests) | closed |
| T-19-17 | Elevation of privilege | Account linking via the victim's click | high | mitigate | `EmailVerificationForm.php:296-300` puts `link_<hash>` in the submitter's session-bound `SiweHandoffStore`. `EmailVerificationController.php:228-249` requires that entry and checks a `hash_equals` HMAC keyed with the private key plus the password hash (`:271-274`), within 86400 s. Tests: `EmailClashLinkTest::testOtherSessionAttachesNothing`, `::testTamperedHashAttachesNothing` | closed |
| T-19-18 | Information disclosure | Enumeration via the email form | medium | mitigate | `EmailVerificationForm.php:236-255` shows one status message for every path. A refused link returns TRUE silently (`:284-287`). Test: `EmailClashLinkTest::testResponseIsIdenticalForUnusedAndClashingEmail` | closed |
| T-19-35 | Spoofing | Unverified ENS claim re-read during onboarding | high | mitigate | The ENS name comes only from the verified hand-off (`EmailVerificationController.php:153-157`, `EmailVerificationForm.php:230-233`). Grep gate: `parseSiweMessage` has 0 hits in src. Test: `EnsHandoffTest` (email and username branches) | closed |
| T-19-36 | Elevation of privilege | Duplicate or racing bindings during D-12 linking | high | mitigate | `EthereumUserManager.php:135-150` uses `withAddressLock`; `:155-180` reloads with `loadUnchanged`, rechecks emptiness and uniqueness, and saves under the locks. Tests: `AccountLinkTest` (8), `EmailClashLinkTest::testCompetingPendingLinksBindOnce`, `::testAddressRegisteredElsewhereBeforeConfirmation` | closed |
| T-19-47 | Denial of service | Legacy uid > 0 pre-check rejects D-12 links | medium | mitigate | `EmailVerificationController.php:141-143`: uid > 0 goes to `confirmLink()` first. Grep gate: `determineErrorRedirect` and `validatePathParameters` have 0 hits. Tests: `EmailClashLinkTest` happy path, `::testTargetLoggedInElsewhereStillLinks`, `::testTamperedHashAttachesNothing` | closed |
| T-19-48 | Elevation of privilege | Two addresses linked to one empty account | medium | mitigate | `EthereumUserManager.php:156` takes `'siwe_login_link_account:'` + uid after the address lock, then reloads (`:162`). Tests: `AccountLinkTest::testAccountLockOrderAndReloadAfterIt`, `::testAccountLockUnavailableReleasesAddressLock` | closed |
| T-19-SC (19-06) | Tampering | dependencies | low | accept | Acceptance recorded in the plan. No new packages (composer `require` checked) | closed |
| T-19-19 | Repudiation | THREAT-MODEL.md accepted risks | high | mitigate | THREAT-MODEL has 15 `accept` rows (TM-08, 12, 22, 23, 26, 28, 34, 36, 38, 39, 42, 43, 49, 52, 57) and the same 15 "Accepted by: Tom Cox" entries (:183-197). Tom's decision is recorded at :181 (he chose option A for TM-57 and confirmed all). Evidence defect: see the notes below | closed |
| T-19-20 | Tampering | drupal.org refs of safe_smart_accounts and group_treasury | medium | mitigate | Live `ls-remote`: safe_smart_accounts `refs/heads/1.0.x` = `9cb8e81` = local; group_treasury `refs/heads/1.0.x` = `57f1b62` = local. Neither remote has tags or any other head | closed |
| T-19-37 | Repudiation | Recovery fallback claim | medium | mitigate | THREAT-MODEL.md:172 TM-52 is worded conditionally and cites `RecoveryPathTest` (2 tests, present). Tom accepted the default-config residual (:196) | closed |
| T-19-SC (19-07) | Tampering | dependencies | low | accept | Acceptance recorded in the plan. Doc-only plan, plain clones | closed |
| T-19-21 | Tampering | Unintended refs published | high | mitigate | siwe-release-gate.md:16-22 records one ref pushed and tags unchanged. Live `ls-remote`: heads are only `1.0.x` and `main`, with no `waap-connector`. `git ls-tree 1.0.x -- modules/siwe_login_waap` returns 0 files | closed |
| T-19-38 | Tampering | Untested web3p-present resolver path downstream | medium | mitigate | The local gate exists: EnsResolverTest simulated-present cases and the MessagePolicyTest ENS cases (`:311-347`). CI was polled: siwe-release-gate.md:7-9 records "Dependency-present CI: unavailable" and names the "Dependency-present uncovered" gap, which is the fallback 19-08-PLAN:146 and :152 define. The coverage debt is tracked at THREAT-MODEL.md:209 | closed |
| T-19-SC (19-08) | Tampering | Supply chain to downstream sites | high | mitigate | The pushed `9a53d51` had a green full suite at that SHA (siwe-release-gate.md:6, :29). 19-DELTA-REVIEW.md exists. No vendored third-party code: no tracked file is over 40 KB, and `js/` holds only the module's own 3 scripts. No tag was cut before 19-11 | closed |
| T-19-24 | Spoofing | PHP auth path in the connector | critical | mitigate | `git ls-tree waap-connector -- modules/siwe_login_waap` shows no `*.routing.yml`, no `*.services.yml` and no Controller. `git grep` for `user_login_finalize`, `->authenticate(` and `requestEmail` finds nothing. The JS calls only `/siwe/nonce` and `/siwe/verify` (`siwe-login-waap.js:269`, `:283`) | closed |
| T-19-25 | Tampering | SDK module swap on the CDN | high | mitigate | `ImportMapBuilder.php:51-64` refuses a missing or non-sha384 hash; `:125-127` accepts only absolute http(s) URLs; `:116` sets `JSON_HEX_TAG\|AMP\|APOS\|QUOT`. Tests: `ImportMapTest` (9 methods, including `testBuildRefusesAnImportWithoutAHash`, `testToScriptJsonIsHexEscaped`, `testShippedConfigHashesEveryImport`). The live-hash recompute is in 19-09-SUMMARY:86 and 19-REVIEW | closed |
| T-19-26 | Spoofing | Browser-claimed WaaP email | high | mitigate | `requestEmail` has 0 hits in the connector. Accounts are keyed by the verified address. Test: `WaapSignatureFixtureTest::testEmailVerificationAppliesToWaapLikeAnySigner` | closed |
| T-19-39 | Denial of service | Import map or connector attachments dropped | medium | mitigate | `siwe_login_waap.module:71-75` (build alter) sets `#create_placeholder` FALSE and adds the settings dependency and `url.site`. `:84-118` (view alter) attaches the `html_head` import map. Test: `ConnectorAttachmentTest` cold, warm, session and config-change cases | closed |
| T-19-52 | Tampering | Legacy wallet button still delivered | low | mitigate | `siwe_login_waap.module:93` appends `#pre_render` `SiweLoginBlockPreRender` (`:54`). `ConnectorAttachmentTest::testWalletButtonOffDropsLegacyAssets` (`:181-184`) asserts that siwe-login.js, siwe-browser-wrapper.js, ethers.umd.min.js and `id="siwe-login-button"` are absent | closed |
| T-19-SC (19-09) | Tampering | waap-sdk, ethers, eventemitter3 via CDN | high | mitigate | Version approved at the 19-02 gate; exact pins and SRI. Live `ls-remote`: no waap-connector branch on drupal.org. `1.0.0-beta5`, `beta6` and `beta7` each contain 0 files under `modules/siwe_login_waap` | closed |
| T-19-27 | Spoofing | WaaP login acceptance | high | mitigate | Tests: `WaapSignatureFixtureTest::testCapturedWaapSignatureLogsIn` and `::testTamperedStatementIsRejected`, for both fixtures. 19-10-SUMMARY:92-94 records "Validator fixes on 1.0.x: none". Re-run green on `a742b77` (rebased onto ce007ff), siwe-release-gate.md:13 | closed |
| T-19-29 | Information disclosure | UAT fixture contents | low | mitigate | Both fixtures hold only the keys address, auth, captured_at, environment, host, message and signature. No email, OTP or project ID | closed |
| T-19-SC (19-10) | Tampering | dependencies | low | accept | Acceptance recorded in the plan. No installs | closed |
| T-19-22 | Tampering | Stray `1.0.0` tag | high | mitigate | Live `ls-remote --tags`: only `1.0.0-beta1` to `1.0.0-beta7`, and no `refs/tags/1.0.0` | closed |
| T-19-23 | Repudiation | Release content vs tested code | medium | mitigate | beta6: a742b77 differs from ce007ff only under modules/siwe_login_waap, and the fixture passed there. beta5 and beta7: Installed-package check, 2026-11-05: the drupal.org release tarballs (beta7 sha256 4397bb32…, beta5 sha256 5c15b9a0…) were put in place of the dev symlink at html/modules/contrib/siwe_login, with modules/siwe_login_waap added from waap-connector. Installed beta7: siwe_login suite 257 tests, 1 skipped, OK; WaapSignatureFixtureTest OK (6 tests, 82 assertions). Installed beta5: suite 241 tests, 1 skipped, OK; WaapSignatureFixtureTest OK (6, 82). The beta7 tarball equals clone 1.0.x 004eeb9 except LICENSE.txt and packaging lines in info.yml. Symlink restored afterwards | closed |
| T-19-28 | Tampering | composer.lock drift during the pin | high | mitigate | The jq diff wasn't recorded at pin time. I re-ran the whole-object `jq -S` diff on the committed locks. `672645e` (origin/main, PR #37, the build input) changes only `drupal/siwe_login` (beta4 to beta5) and `content-hash`, exactly the declared limit. Local `122274f` also drops 5 packages composer.json no longer requires (deepseek-php-client, ai_provider_deepseek, ai_provider_ollama, ai_provider_openai, polyfill-php85; named in the commit) and changes `plugin-api-version` (not named). The packages composer-patches deleted on disk were restored by `composer install` (19-11 Deviation 4) | closed |
| T-19-40 | Tampering | Release or pin missing a WaaP-forced validator fix | high | mitigate | Tag cut after 19-10, which needed no validator fixes. Installed-package check, 2026-11-05: the drupal.org release tarballs (beta7 sha256 4397bb32…, beta5 sha256 5c15b9a0…) were put in place of the dev symlink at html/modules/contrib/siwe_login, with modules/siwe_login_waap added from waap-connector. Installed beta7: siwe_login suite 257 tests, 1 skipped, OK; WaapSignatureFixtureTest OK (6 tests, 82 assertions). Installed beta5: suite 241 tests, 1 skipped, OK; WaapSignatureFixtureTest OK (6, 82). The beta7 tarball equals clone 1.0.x 004eeb9 except LICENSE.txt and packaging lines in info.yml. Symlink restored afterwards | closed |
| T-19-53 | Repudiation | Tag after a late CI-driven change | high | mitigate | Tag created explicitly on 460f5b8; CI phpunit ran on exactly that commit (pipeline 1032009; beta6 1032106; beta7 1032257). Fixture now run on the installed beta5 package, which is 460f5b8: Installed-package check, 2026-11-05: the drupal.org release tarballs (beta7 sha256 4397bb32…, beta5 sha256 5c15b9a0…) were put in place of the dev symlink at html/modules/contrib/siwe_login, with modules/siwe_login_waap added from waap-connector. Installed beta7: siwe_login suite 257 tests, 1 skipped, OK; WaapSignatureFixtureTest OK (6 tests, 82 assertions). Installed beta5: suite 241 tests, 1 skipped, OK; WaapSignatureFixtureTest OK (6, 82). The beta7 tarball equals clone 1.0.x 004eeb9 except LICENSE.txt and packaging lines in info.yml. Symlink restored afterwards | closed |
| T-19-SC (19-11) | Tampering | 1.0.0-beta5 from packages.drupal.org | high | mitigate | Annotated tag 26e6539 -> 460f5b8, reviewed, CI-tested, no vendored code. Installed-package check, 2026-11-05: the drupal.org release tarballs (beta7 sha256 4397bb32…, beta5 sha256 5c15b9a0…) were put in place of the dev symlink at html/modules/contrib/siwe_login, with modules/siwe_login_waap added from waap-connector. Installed beta7: siwe_login suite 257 tests, 1 skipped, OK; WaapSignatureFixtureTest OK (6 tests, 82 assertions). Installed beta5: suite 241 tests, 1 skipped, OK; WaapSignatureFixtureTest OK (6, 82). The beta7 tarball equals clone 1.0.x 004eeb9 except LICENSE.txt and packaging lines in info.yml. Symlink restored afterwards | closed |
| T-19-41 | Repudiation | Public THREAT-MODEL drifting from the as-built system | medium | mitigate | Fixed by PR #45 (2026-11-05): origin/main docs/security is byte-identical to fresh3's (verifier check, 1b96db6) | closed |
| T-19-SC (19-12) | Tampering | dependencies | low | accept | Acceptance recorded in the plan. Doc-only, and the agent made no pushes | closed |
| T-19-49 | Elevation of privilege | /siwe/create-username skipping inbox proof | high | mitigate | `UsernameCreationForm.php:98` and `:168` read only `STAGE_USERNAME`. That stage is set only at `SiweAuthController.php:326` (after the email-required branch has returned at :291-298) and at `EmailVerificationController.php:187` (after the inbox link). The stage is matched at `SiweHandoffStore.php:111`. Test: `OnboardingStageTest` (6 tests, including the forged POST) | closed |
| T-19-50 | Spoofing | Onboarding state across sessions of one user | medium | mitigate | `SiweHandoffStore.php:75`, `:100` use `currentBinding()`; `:107` `hash_equals`; `:144` key is `sha256(name:binding)`. Tests: `HandoffStoreTest::testTwoAuthenticatedSessionsOfOneUserAreSeparate`, `::testRecordWithForeignBindingIsIgnored` | closed |
| T-19-51 | Tampering | Racing binding writers | high | mitigate | All four saves that write `field_ethereum_address` run inside `withAddressLock` (EthereumUserManager `:91`->`:257`, `:319`->`:352`, `:408`->`:502`, `:144`->`:177`). `createTempUserWithEmail()` (`:279-302`) only builds an unsaved entity. `withAddressLock()` throws on lock failure (`:212-216`). Test: `BindingWriterLockTest` (9 tests) | closed |
| T-19-SC (19-13) | Tampering | dependencies | low | accept | Acceptance recorded in the plan. No new packages | closed |

*Status: open · closed · open — below high threshold (non-blocking)*

### Open, non-blocking

None. T-19-46 and T-19-41 were closed by PR #45.

---

## Accepted Risks Log

| Risk ID | Threat Ref | Rationale | Accepted By | Date |
|---------|------------|-----------|-------------|------|
| AR-19-01 | T-19-SC (19-04, 19-06, 19-07, 19-10, 19-12, 19-13) | No new dependencies, or doc-only plans; recorded as accepted in each plan's register | Plan authors (dependency check verified by the auditor) | 2026-11-04 |

Project-level accepted risks (TM-08, 12, 22, 23, 26, 28, 34, 36, 38, 39, 42, 43, 49, 52, 57) are in docs/security/THREAT-MODEL.md, each with "Accepted by: Tom Cox" and a revisit trigger.

---

## Security Audit Trail

| Audit Date | Threats Total | Closed | Open | Run By |
|------------|---------------|--------|------|--------|
| 2026-11-05 | 66 | 60 | 6 (3 high) | gsd-security-auditor |
| 2026-11-05 | 66 | 64 | 2 (0 blocking) | orchestrator, after the installed-package runs of beta5 and beta7 |
| 2026-11-05 | 66 | 66 | 0 | orchestrator, after PR #45 |

---

## Sign-Off

- [x] All threats have a disposition (mitigate / accept / transfer)
- [x] Accepted risks documented in the Accepted Risks Log
- [x] `threats_open: 0` confirmed
- [x] `status: verified` set in frontmatter

**Approval:** verified 2026-11-05
