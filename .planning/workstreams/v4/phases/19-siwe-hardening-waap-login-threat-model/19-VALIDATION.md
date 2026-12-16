---
phase: "19"
slug: "siwe-hardening-waap-login-threat-model"
# status lifecycle: draft (seeded by plan-phase) → validated (set by validate-phase §6)
# audit-milestone §5.5 distinguishes NOT-VALIDATED (draft) from PARTIAL (validated + nyquist_compliant: false) (#2117)
status: validated
nyquist_compliant: true
wave_0_complete: true
created: "2026-11-03"
---

# Phase 19 — Validation Strategy

> Per-phase validation contract for feedback sampling during execution.
> Source: `19-RESEARCH.md` § Validation Architecture.

---

## Test Infrastructure

| Property | Value |
|----------|-------|
| **Framework** | PHPUnit 9.6.34 (Drupal core 10.6.3 base classes); vitest 3.2.4 available at fresh3 root |
| **Config file** | `html/core/phpunit.xml` (env-local, gitignored; exists since Phase 18) |
| **Quick run command** | `ddev exec vendor/bin/phpunit -c html/core/phpunit.xml html/modules/contrib/siwe_login/tests/src/Unit` (host PHP 8.3.19 at /opt/homebrew/bin/php currently fails to start: libaspell dylib missing; run inside DDEV) |
| **Full suite command** | `ddev exec vendor/bin/phpunit -c html/core/phpunit.xml html/modules/contrib/siwe_login/tests` |
| **Estimated runtime** | ~5 s Unit; ~60–120 s full (Kernel + Functional) |

Note: during development `html/modules/contrib/siwe_login` is the path-repo symlink to the drupal.org clone at `repos/siwe_login` (D-01/D-02). Test files are tracked in the clone, not in fresh3. Kernel/Functional tests need DDEV running; start it once, on purpose (8 GB machine).

---

## Sampling Rate

- **After every task commit:** Run the Unit suite (quick command)
- **After every plan wave:** Run the full siwe_login suite in DDEV
- **Before `/gsd-verify-work`:** The full suite must be green, `19-REPLAY-RED.txt` (the replay assertion failure on 1.0.x per D-18) and `19-REPLAY-GREEN.txt` must be saved, and the WaaP UAT must be recorded
- **Max feedback latency:** 120 seconds

---

## Per-Task Verification Map

| Req | Plan / Task | Behavior | Test Type | Test file (in siwe_login clone unless noted) | File Exists | Status |
|-----|-------------|----------|-----------|----------------------------------------------|-------------|--------|
| D-18 | 19-01 / T1 | EnsResolver modes: dependency absent; simulated present with first-provider failure → second-provider success; post-reset resolution; all-fail; unavailable resolver never reads or writes the cache (case f, round 2); real web3p (skipped in fresh3, runs on drupal.org CI) | Unit | `tests/src/Unit/EnsResolverTest.php` | ✅ | ✅ green |
| D-18 | 19-01 / T1 | Signed login succeeds with the upstream ENS defaults on and web3p absent | Kernel | `tests/src/Kernel/LoginHappyPathTest.php` (`testLoginWithUpstreamEnsDefaults`) | ✅ | ✅ green |
| SIWE-04 | 19-01 / T3 → 19-04 / T3 | Replaying the same (message, signature) after a login is rejected. **Red on 1.0.x first, after the lazy EnsResolver** (D-06, D-18) | Kernel | `tests/src/Kernel/ReplayTest.php` | ✅ | ✅ green |
| SIWE-04 | 19-01 / T3 → 19-04 / T3 | Replay with client-supplied fresh `nonce`/`domain` fields is rejected | Kernel | `tests/src/Kernel/ReplayTest.php` | ✅ | ✅ green |
| SIWE-04 | 19-03 / T1 | spruceid parsing_positive fields match; parsing_negative are rejected | Unit | `tests/src/Unit/SpruceidParsingTest.php` | ✅ | ✅ green |
| SIWE-04 | 19-03 / T1-T2 | Timestamp and signature edge cases (round 2): `:60` leap seconds and hour 24 rejected; a 9-digit fraction parses, truncates to microseconds and still serializes byte for byte; out-of-range r or s throws MalformedSignatureException | Unit | `tests/src/Unit/SiweEdgeCaseTest.php` | ✅ | ✅ green |
| SIWE-04 | 19-03 / T2 | spruceid verification_positive pass; verification_negative fail; eip1271 argent (130 hex) → FALSE, loopring (132 hex, 66 bytes) → MalformedSignatureException, lengths asserted from the pinned fixture | Unit | `tests/src/Unit/SpruceidVerificationTest.php` | ✅ | ✅ green |
| SIWE-01 | 19-04 / T1 | Each rejected: reused nonce, nonce from another session, nonce from another address, expired nonce, missing binding token; two authenticated sessions of one user can't consume each other's nonce; issue and consume lock the session slot, not the nonce value (round 2). The rejection comes before ecrecover | Kernel | `tests/src/Kernel/NonceStoreTest.php` | ✅ | ✅ green |
| SIWE-02 | 19-04 / T2 | Each rejected, one test per case: wrong domain, wrong URI, wrong chainId, expired, missing expiry, TTL too long; fractional expiry checked against the microsecond clock (T+0.4 accepted, T+0.6 rejected); ENS on with a stubbed resolver (match kept, mismatch rejected, NULL or unavailable discarded) | Kernel | `tests/src/Kernel/MessagePolicyTest.php` | ✅ | ✅ green |
| SIWE-02 | 19-04 / T3 | Both browser clients build identical EIP-4361 text with the server's Expiration Time, and it round-trips through the strict parser and serializer (round 2) | node + drush | fresh3 `19-js-message-parity.mjs` (`PARITY_OK`) | ✅ | ✅ green |
| SIWE-03 | 19-05 / T1-T2 | EOA login succeeds. A contract wallet gets "not yet supported". An RPC error is rejected (fail closed). The unmodified 66-byte Loopring signature → 403 (code present) / 400 (EOA) / 401 (RPC down), never accepted | Kernel | `tests/src/Kernel/ContractWalletTest.php` | ✅ | ✅ green |
| WAAP-01 | 19-06 / T1 | A bare-address POST (sandbox-style) to `/siwe/verify` returns 4xx and the session stays anonymous; the positive control posts through Mink's own client and then loads /user as the logged-in account | Functional | `tests/src/Functional/BareAddressLoginTest.php` | ✅ | ✅ green |
| D-11 | 19-06 / T2 | Email onboarding (email and username branches) never turns an unverifiable ENS claim into an account name; the legacy lenient parser is gone | Functional | `tests/src/Functional/EnsHandoffTest.php` | ✅ | ✅ green |
| SEC-01 | 19-06 / T2 | Recovery facts for the threat model: default config → @ethereum.local email, no password; verified email → password-reset mail delivered | Functional | `tests/src/Functional/RecoveryPathTest.php` | ✅ | ✅ green |
| D-12 | 19-06 / T3 | Email clash: confirming in the same session attaches the address; another session doesn't; competing pending links attach only once; an address registered elsewhere before confirmation is refused; a link still attaches after the target logged in elsewhere, and a tampered hash attaches nothing (round 2: link branch first, legacy pre-check removed) | Functional | `tests/src/Functional/EmailClashLinkTest.php` | ✅ | ✅ green |
| D-12 | 19-06 / T3 | linkVerifiedAddress: lock unavailable, stale entity, target already linked, address held elsewhere → refused; address lock then account lock, so two addresses can't both link one account (round 2); happy path attaches | Kernel | `tests/src/Kernel/AccountLinkTest.php` | ✅ | ✅ green |
| D-13 | 19-13 / T2 | Every completion route tried before inbox proof (GET and forged POST of /siwe/create-username, new and placeholder accounts) leaves the session anonymous with no account; positive controls; placeholder email updated on confirmation | Functional | `tests/src/Functional/OnboardingStageTest.php` | ✅ | ✅ green |
| SIWE-01 | 19-13 / T1 | Hand-offs (pending, verification, link) are bound to the browser session and staged; a second session of the same user can't read or overwrite them | Kernel | `tests/src/Kernel/HandoffStoreTest.php` | ✅ | ✅ green |
| D-11 | 19-13 / T3 | Every binding writer serializes on one per-address lock: create vs create, create vs link, link vs create, lock unavailable | Kernel | `tests/src/Kernel/BindingWriterLockTest.php` | ✅ | ✅ green |
| D-09 | 19-02 / T3 | Import-map integrity is enforced: one wrong hash blocks the entry module and the iframe (`SRI enforcement:` line, browser version); one wrong hash on a relative chunk is blocked too (`SRI transitive:`, round 2) | agent-browser spike | fresh3 `19-WAAP-SPIKE.md`, `spike/waap-importmap-badsri.html`, `spike/waap-importmap-badsri-chunk.html` | ✅ | ✅ green |
| WAAP-01 | 19-09 / T1 | Import-map integrity hashes match the pinned files | Unit | `modules/siwe_login_waap/tests/src/Unit/ImportMapTest.php` | ✅ | ✅ green |
| WAAP-01 | 19-09 / T2 | Placed SIWE block rendered cold, warm and with an anonymous session: one importmap before every module script, drupalSettings.siweLoginWaap, connector script; with the wallet button off no legacy button or wallet library reaches the page; a config change shows without a cache clear (round 2) | Functional | `modules/siwe_login_waap/tests/src/Functional/ConnectorAttachmentTest.php` | ✅ | ✅ green |
| WAAP-01 | 19-10 / T2 (re-run 19-11 / T1) | A captured WaaP-EOA SIWE signature verifies through the same path; tamper rejected; D-13 redirect with the session still anonymous, no account and the email_required stage (round 2) | Kernel | `modules/siwe_login_waap/tests/src/Kernel/WaapSignatureFixtureTest.php` | ✅ | ✅ green |
| D-09 | 19-10 / T1 | On the rendered Drupal login page, every requested module URL is in sdk_integrity and a one-chunk-hash negative control blocks the WaaP iframe (round 2) | agent-browser UAT | fresh3 `docs/security/waap-uat.md` (`Drupal-page SRI:`) | ✅ | ✅ green |
| D-18 | 19-08 / T2 | Dependency-present run on drupal.org GitLab CI for the pushed 1.0.x SHA (module composer.json, web3p installed); job command, web3p version, counts and job statuses recorded; any uncovered path named (round 2) | CI evidence | fresh3 `docs/security/siwe-release-gate.md` (was 19-RELEASE-GATE.md) (`Dependency-present CI:`, `CI evidence:`, `Dependency-present uncovered:`) | ✅ | ✅ green |
| D-03 | 19-11 / T1, T3 | Tagged source equals the WaaP-tested source; every evidence line (suite, fixture re-run, CI) names the peeled tag SHA, and any late fix restarts the evidence loop (round 2); pinned tag contains every 1.0.x source change; lock compared as whole objects (only drupal/siwe_login and content-hash change) | git / jq | fresh3 `docs/security/siwe-release-gate.md`, composer.lock diff (19-11 verify) | ✅ | ✅ green |
| WAAP-01 | 19-11 / T3 | The captured WaaP signature verifies against the installed 1.0.0-beta5 package (not the clone); serializer round trip and time window pass on those bytes (round 2); tamper rejected | Kernel, installed package | Done by PHPUnit instead of the planned drush script: `WaapSignatureFixtureTest` run against the installed drupal.org tarballs of beta5 and beta7 (OK, 6 tests each; 19-SECURITY.md). `19-waap-fixture-check.php` was not written | ✅ | ✅ green |
| SEC-01 | 19-07 / T1-T3 | THREAT-MODEL.md covers all 4 components with STRIDE, and every accepted risk names who accepted it | doc check | `grep -c "Accepted by: Tom Cox, 20" docs/security/THREAT-MODEL.md` (fresh3; moved from .planning on 2026-11-05) | ✅ | ✅ green |
| SEC-01 | 19-12 / T1-T3 | Every cited (backticked) test exists and passed; TM IDs checked on definition rows only (round 2); WaaP and release rows as built; public URL returns 200 with content equal to the committed file (or the deferral recorded as open) | doc check + curl | `docs/security/THREAT-MODEL.md` (fresh3), 19-12 verify; public copy checked after PR #39 | ✅ | ✅ green |

*Status: ⬜ pending · ✅ green · ❌ red · ⚠️ flaky*

---

## Wave 0 Requirements

- [x] `tests/fixtures/spruceid/*.json` + `README.md` (source URL, SHA `911f6f2c73ef24deac73fec2f6b84930721d2fb4`, date)
- [x] Kernel test base/trait: `user` schema, `field_ethereum_address`, `siwe_login.settings` (`expected_domain`, `expected_uri`, `chain_id`), and an elliptic-php signing helper with a fixed test key
- [x] `EnsResolverTest.php` (lazy construction and failover modes) committed red before the EnsResolver fix (19-01)
- [x] `ReplayTest.php` written against 1.0.x (after lazy EnsResolver, D-18) and committed alone (D-06)
- [x] WaaP loader spike (A13): import map + `/evm` `initWaaP({environment:'staging'})` → `login()` → modal → `personal_sign`, run before the siwe_login_waap loader task

---

## Manual-Only Verifications

All three were done: WaaP Google and email sign-ins by Tom (docs/security/waap-uat.md); the release nodes for beta5, beta6 and beta7; and the public THREAT-MODEL link via PR #39 (D-16 gate passed).

| Behavior | Requirement | Why Manual | Test Instructions |
|----------|-------------|------------|-------------------|
| Email/social login end to end through WaaP staging on DDEV | WAAP-01 | The OTP is entered inside WaaP's iframe, so it can't be run headless | `checkpoint:human-verify`: Tom signs in with a real inbox on the DDEV site, confirms he's logged in as the WaaP EOA's account, and the captured signature is saved as the Kernel fixture |
| drupal.org release node for `1.0.0-beta5` | SIWE-01..04 (delivery, D-03) | A tag push does not publish a release; the "Add new release" form is web-only | 19-11 Task 2: Tom deletes the stray `1.0.0` tag (D-21), then creates the release from the `1.0.0-beta5` tag (NOT `1.0.0`). The tag is cut only after the WaaP UAT (19-10) |
| Public THREAT-MODEL.md link resolves to the as-built file | SEC-01 (D-16) | Pushing fresh3 is Tom's; the agent has no push authorization for fresh3 | 19-12 Task 3: Tom pushes fresh3 main; the executor checks HTTP 200 and raw-content equality, or records "push deferred" as an open gate |

---

## Validation Sign-Off

- [x] All tasks have `<automated>` verify or Wave 0 dependencies
- [x] Sampling continuity: no 3 consecutive tasks without automated verify
- [x] Wave 0 covers all MISSING references
- [x] No watch-mode flags
- [x] Feedback latency < 120s
- [x] `nyquist_compliant: true` set in frontmatter

**Approval:** validated 2026-11-05

---

## Validation Audit 2026-11-05

| Metric | Value |
|--------|-------|
| Gaps found | 0 |
| Resolved | 0 |
| Escalated | 0 |

Every mapped test exists (17 in siwe_login 1.0.x, 3 on waap-connector, plus the fresh3 parity script and spike/UAT records) and runs green: siwe_login suite 257 tests, 1 skipped, on 1.0.x and on the installed beta7 package; siwe_login_waap 34 tests. Later additions not in this map: EmailClaimLockTest (TM-55), FloodControlTest and FloodSettingsFormTest (TM-24), LogoutCookieTest and ConnectorLibraryTest (TM-56).
