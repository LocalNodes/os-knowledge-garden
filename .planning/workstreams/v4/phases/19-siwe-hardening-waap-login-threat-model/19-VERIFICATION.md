---
phase: 19-siwe-hardening-waap-login-threat-model
verified: 2026-11-05T13:30:00Z
status: passed
score: 6/6 must-haves verified
covered_files:
  - .planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-01-PLAN.md
  - .planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-01-SUMMARY.md
  - .planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-02-PLAN.md
  - .planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-02-SUMMARY.md
  - .planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-03-PLAN.md
  - .planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-03-SUMMARY.md
  - .planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-04-PLAN.md
  - .planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-04-SUMMARY.md
  - .planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-05-PLAN.md
  - .planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-05-SUMMARY.md
  - .planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-06-PLAN.md
  - .planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-06-SUMMARY.md
  - .planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-07-PLAN.md
  - .planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-07-SUMMARY.md
  - .planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-08-PLAN.md
  - .planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-08-SUMMARY.md
  - .planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-09-PLAN.md
  - .planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-09-SUMMARY.md
  - .planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-10-PLAN.md
  - .planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-10-SUMMARY.md
  - .planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-11-PLAN.md
  - .planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-11-SUMMARY.md
  - .planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-12-PLAN.md
  - .planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-12-SUMMARY.md
  - .planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-13-PLAN.md
  - .planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-13-SUMMARY.md
  - docs/security/THREAT-MODEL.md
  - docs/security/siwe-release-gate.md
  - docs/security/waap-uat.md
covered_digest: "v4:sha256:f74d4e40109108bbce92880b18fbfb101a9dcc5362f3c1a5615d7750ecdf1b49"
behavior_unverified: 0
overrides_applied: 0
deferred:
  - truth: "SEC-01 clause: the threat model is linked from each module's README (safe_smart_accounts and group_treasury READMEs on drupal.org 1.0.x still link the 404 path .planning/THREAT-MODEL.md)"
    addressed_in: "Phase 21 (plans 21-31 / 21-32, D-24)"
    evidence: "21-31-PLAN.md must_haves: 'The README changes from 21-32 (the threat-model link, D-24 ...) ship inside the first tagged releases'"
---

# Phase 19: SIWE Hardening, WaaP Login & Threat Model Verification Report

**Phase Goal:** A wallet login can't be replayed or moved to another site, a member with no wallet can sign in with email or social through WaaP using that same check, and the web3 modules have a written threat model.
**Verified:** 2026-11-05
**Status:** passed (with warnings, listed below)
**Re-verification:** No, initial verification

I started from the assumption that the goal was missed and checked the code, the tests, the tags, the published docs and the live URLs directly. SUMMARY claims were used only as pointers.

## Goal Achievement

### Observable Truths (ROADMAP success criteria)

| # | Truth | Status | Evidence |
|---|-------|--------|----------|
| 1 | A replay test committed before the fix fails on current siwe_login (red-run output), then passes after | VERIFIED | `22d8e9a` (test: failing replay test) is an ancestor of the fix `e89dd9b` (`git merge-base --is-ancestor`). `19-REPLAY-RED.txt` shows both `ReplayTest` cases failing with the replayed signature accepted (`{"success":true,...} (HTTP 200)`) on clone commit `22d8e9a`. `19-REPLAY-GREEN.txt` shows `OK (2 tests, 15 assertions)`. I re-ran `ReplayTest` on 1.0.x/beta7 in DDEV: passes. |
| 2 | Pinned `spruceid/siwe` vectors (parsing +/-, verification +/-) copied at a recorded SHA pass against the parser/validator | VERIFIED | `tests/fixtures/spruceid/README.md` records commit `911f6f2c73ef24deac73fec2f6b84930721d2fb4` and per-file SHA-256 (19 / 29 / 4 / 10 cases, plus eip1271). `SpruceidParsingTest` and `SpruceidVerificationTest` passed in my DDEV run. |
| 3 | Reused nonce, nonce from another session or address, wrong domain/URI/chainId and expired message are each rejected, one test per case | VERIFIED | `NonceStoreTest`: `testSecondConsumeIsRejected`, `testConsumeFromAnotherSessionIsRejected`, `testConsumeWithDifferentAddressIsRejected`, `testConsumeOneSecondAfterTtlIsRejected`. `MessagePolicyTest`: `testWrongDomainIsRejected`, `testWrongUriIsRejected`, `testWrongChainIdIsRejected`, `testExpiredMessageIsRejected`, `testNonceFailureSkipsSignatureRecovery`. Code read: `SiweMessageValidator::validateMessage()` parses once, checks domain/URI/chain/time on the signed text only, calls `nonceStore->consume()` before `signatureVerifier->verify()`. `SiweNonceStore::consume()` deletes the record whatever the outcome, binds it to the session token (sha256, `hash_equals`) and the lowercased address, and takes a lock. `/siwe/verify` reads only `message` and `signature`. All of these passed in my run. |
| 4 | A smart-contract wallet login fails closed with a clear message | VERIFIED | `rejectUnverifiedSignature()` throws on every branch; `ContractWalletDetector` (`eth_getCode`) only chooses between two fixed strings ("Smart-contract wallets (like Safe) aren't supported for sign-in yet. Please use a regular wallet or sign in with email." / the unconfirmed variant); controller answers 403 or 401. `ContractWalletTest` (15 tests) passed, including Argent, Loopring 66-byte signatures, RPC down, null result. |
| 5 | A member with no wallet logs in with email through the WaaP SDK (sandbox): the WaaP EOA signs the SIWE message and siwe_login verifies it; POSTing a bare address does not log anyone in | VERIFIED | Connector `modules/siwe_login_waap/js/siwe-login-waap.js` (read with `git show waap-connector:`) fetches `/siwe/nonce`, signs via `personal_sign`, posts to `/siwe/verify`; the module has no PHP auth path and no route. I independently recovered the signer of both real WaaP captures (Google and email magic link) with 1.0.x `SignatureVerifier` in DDEV: recovered `0x3cc8...f5e2` = fixture address, `verify=true` for both. Recorded Tom UAT (Google and real-inbox email) in `docs/security/waap-uat.md`. `BareAddressLoginTest` (4 tests: bare address, unsigned message, text/plain body, signed login over HTTP) passed in my run. No `waap_login` reference in fresh3 `composer.json` or custom modules. |
| 6 | `THREAT-MODEL.md` covers siwe_login, safe_smart_accounts, group_treasury and WaaP (assets, trust boundaries, STRIDE, mitigation/accepted risk incl. TEE key and CDN SDK/SRI); every accepted risk names who accepted it | VERIFIED | `docs/security/THREAT-MODEL.md` has Assets, Trust boundaries, Entry points, four component sections with six STRIDE categories each, 57 threat rows (TM-01 to TM-57, none missing). I parsed every table row: every `accept` row carries `Accepted by: Tom Cox, <date>`; no unexplained dispositions. TM-45 is the sandbox `waap_login` finding; TM-47 the TEE key (transfer to human.tech); TM-48 the CDN SDK with SRI. SRI spot check: sha384 of live jsDelivr `ethers@6.16.0/dist/ethers.umd.min.js` equals the hash pinned in both `siwe_login.libraries.yml` and `safe_smart_accounts.libraries.yml`. Published copy: `https://github.com/LocalNodes/os-knowledge-garden/blob/main/docs/security/THREAT-MODEL.md` returns 200 and `origin/main` (1b96db6) is byte-identical to local for all four docs. |

**Score:** 6/6 truths verified, 0 behavior-unverified.

### Requirements Coverage

| Requirement | Description | Status | Evidence |
|-------------|-------------|--------|----------|
| SIWE-01 | Single-use nonce bound to session and address | SATISFIED | `SiweNonceStore`, `NonceStoreTest`, `ReplayTest` (run, green) |
| SIWE-02 | Domain, URI, chainId, expiry must match | SATISFIED | `SiweMessageValidator::check*`, `MessagePolicyTest` (run, green) |
| SIWE-03 | EOA login works; contract wallet fails closed with clear message | SATISFIED | `ContractWalletTest` (run, green); `ContractWalletNotSupportedException` strings |
| SIWE-04 | Pinned spruceid vectors pass; replay test committed before the fix | SATISFIED | See truths 1 and 2 |
| WAAP-01 | WaaP email/social login through SIWE verification, sandbox `authenticate()` not used | SATISFIED | See truth 5. Caveat: connector is unreleased by design (D-19 licence hold) |
| SEC-01 | Written threat model for the four components, linked from each module README | SATISFIED for content; README-link clause partial | Content verified (truth 6). siwe_login `1.0.0-beta7` README links the live `docs/security/THREAT-MODEL.md`; beta5/beta6 READMEs and the pushed safe_smart_accounts and group_treasury 1.0.x READMEs link `.planning/THREAT-MODEL.md`, which now returns 404 (curl: 404). Fix is on the Phase 21 branches and ships in their first tags (21-31 / 21-32, D-24): deferred, explicit. |

All six phase requirement IDs appear in the plans' frontmatter and in REQUIREMENTS.md; none orphaned.

### Required Artifacts and Wiring

| Artifact | Status | Details |
|----------|--------|---------|
| `repos/siwe_login` 1.0.x = `004eeb9` = tag `1.0.0-beta7` (beta5 `460f5b8`, beta6 `0b19b67`) | VERIFIED | `git ls-remote --tags origin` shows all three annotated tags peeling to those commits; no stray `1.0.0` tag |
| `SiweNonceStore`, `SiweMessageValidator`, `SignatureVerifier`, `SiweMessageParser`, `ContractWalletDetector`, `SiweHandoffStore` | VERIFIED | Substantive; wired through `SiweAuthController::verify()`; `/siwe/verify` flow read end to end |
| `siwe_login_waap` on branch `waap-connector` (`a742b77`) | VERIFIED, unreleased | 17 files under `modules/siwe_login_waap/`; zero on the remote (`ls-remote` for the branch is empty), none in beta5/6/7 per the gate doc |
| fresh3 pin | VERIFIED | `origin/main` composer.lock pins `drupal/siwe_login` `1.0.0-beta7` |
| fresh3 `settings.php` on `origin/main` | VERIFIED | `expected_domain` / `expected_uri` normalised from the FQDN (lines 89-91); `reverse_proxy_addresses` now comes from `trusted-proxies.php`, not `0.0.0.0/0` (PR #40, #45) |

### Behavioral Spot-Checks

| Behavior | Command | Result | Status |
|----------|---------|--------|--------|
| Replay, vectors, nonce, policy, contract wallet, bare address | `ddev exec ... phpunit ... --filter "ReplayTest\|SpruceidParsingTest\|SpruceidVerificationTest\|ContractWalletTest\|BareAddressLoginTest\|NonceStoreTest\|MessagePolicyTest"` | `OK (145 tests, 536 assertions)` | PASS |
| Real WaaP signatures recover to the claimed address | standalone `SignatureVerifier` call on both fixtures via `git show waap-connector:` | both `verify=true`, recovered equals fixture address | PASS |
| ethers SRI hash matches live bytes | `curl` + `openssl dgst -sha384` | matches pinned hash | PASS |
| Published doc is reachable | `curl` on blob URL | 200 (old `.planning` path: 404) | PASS / see warning 1 |

I did not re-run the full 8-minute suite or the `siwe_login_waap` tests (they need the `waap-connector` checkout, and I was told not to switch branches). The recorded full-suite and CI results (257 tests on 1.0.x and the beta7 tarball; WaapSignatureFixtureTest 6/6 on both tarballs; pipelines 1032009, 1032106, 1032257 green) are taken from the repo's own records and are consistent with the 145-test subset I ran.

### Anti-Patterns Found

No unreferenced `TBD/FIXME/XXX` blockers surfaced in the code I read (controller, validator, nonce store, verifier). The 13 code-review findings in `19-REVIEW.md` are dispositioned in `19-REVIEW-DISPOSITION.md`: the one critical (CR-01, spoofable client IP via `0.0.0.0/0` proxy trust) is fixed and live (PR #40); WR-01..06, IN-01..06 and OPS-01 are open as siwe_login beta8 candidates. None is a Phase 19 success-criterion blocker. WR-01 (verification-link expiry not enforced on the new-account path) is the most security-relevant of the open ones.

### Deferred Items

| # | Item | Addressed In | Evidence |
|---|------|-------------|----------|
| 1 | Module-README links to the published threat model for safe_smart_accounts and group_treasury | Phase 21 (21-31 / 21-32, D-24) | 21-31-PLAN.md must_haves: README threat-model link ships inside the first tagged releases |

### Human Verification Required

None blocking. The browser-dependent WaaP behaviors (SRI blocking a tampered chunk, Google and email sign-in, logout ending the WaaP session) were run by Tom and the executor and are recorded in `docs/security/waap-uat.md`; I confirmed the cryptographic result independently but did not re-run the browser flows. One item remains that Tom already tracks for before the connector ships (not for this phase): sign in with WaaP in Brave with wallet extensions ON.

## Warnings (not blockers)

1. **SEC-01 README links are dead in two modules and in the beta5/beta6 siwe_login releases.** `repos/safe_smart_accounts` (`9cb8e81`) and `repos/group_treasury` (`57f1b62`) READMEs on drupal.org 1.0.x link `.../blob/main/.planning/THREAT-MODEL.md` (404). Deferred to Phase 21's first tags. Until then, a reader following those links does not reach the threat model.
2. **REQUIREMENTS.md is stale for SEC-01.** The checkbox is still `[ ]` and the traceability row says `Pending`; the text still says "stored in `.planning/`" although Tom chose `docs/security/` (option B, 19-12). Update when the README-link clause closes, or reword the requirement.
3. **`waap-connector` has a single copy.** The branch exists only in the gitignored local clone `repos/siwe_login` (never pushed, by D-19). If that checkout is lost, WAAP-01's implementation and its fixtures are lost. Consider a private backup remote or a bundle.
4. **`19-SECURITY.md` rows are stale on two items.** T-19-46 (FQDN normalisation not on origin/main) and T-19-41 (published threat model drift) are recorded as open; both are now resolved on `origin/main` (PR #45: settings.php lines 89-91 present; all four `docs/security/*` blobs identical to local). Close them in the next SECURITY refresh.
5. **WAAP-01 holds only on the dev site.** fresh3 does not enable `siwe_login_waap`; it cannot ship until human.tech grants a GPL-compatible licence (TM-54 / D-19). SC5 is scoped to sandbox, so the criterion is met, but no deployed instance offers email/social sign-in yet.
6. **Accepted residual risks to keep visible** (all owned by Tom Cox, 2026-11-05, each with a revisit trigger): TM-35 (one Safe signer can forge Drupal's signer list; deferred to Phase 21), TM-52 (no recovery path for default-config WaaP accounts), TM-57, TM-14 (web3onboard esm.sh imports; client off by default).

## Gaps Summary

No gaps. All six roadmap success criteria are backed by committed code, tests I ran, and independently re-derived evidence. The only unmet clause (README links in two modules for SEC-01) is explicitly scheduled in Phase 21 and recorded under `deferred`.

---

_Verified: 2026-11-05_
_Verifier: Claude (gsd-verifier)_
