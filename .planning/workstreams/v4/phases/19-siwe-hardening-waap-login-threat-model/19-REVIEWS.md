---
phase: 19
round: 2
reviewers: [codex, antigravity]
reviewed_at: 2026-11-04T09:36:15Z
plans_reviewed: [19-01-PLAN.md, 19-02-PLAN.md, 19-03-PLAN.md, 19-04-PLAN.md, 19-05-PLAN.md, 19-06-PLAN.md, 19-07-PLAN.md, 19-08-PLAN.md, 19-09-PLAN.md, 19-10-PLAN.md, 19-11-PLAN.md, 19-12-PLAN.md]
models:
  codex: "gpt-6.1-sol (reasoning=high)"
  antigravity: "gemini-4-argon-high"
model_sources:
  codex: "banner"
  antigravity: "pinned"
---

# Cross-AI Plan Review — Phase 19

<!-- gsd:plan-revision-conflicts:begin -->
## Plan-Revision Conflicts
<!-- gsd:plan-revision-conflicts:end -->

> Round 2. Reviews the plans as replanned in `8268664` against round 1 (`d1f6081`). Both reviewers were told this is round 2 and asked to test whether the round-1 fixes hold and to look for defects the replan introduced.

## Codex Review

Reviewed all 12 plans against the local source, including the `siwe_login` 1.0.x checkout at `39d0642` and fresh3’s Drupal core. No files were changed and no implementation tests were run. Live WaaP behavior and remote CI availability remain unverified.

Source links below point to the actual checkout, rather than the future `repos/siwe_login` clone.

## 19-01

**Summary:** The tracer and lazy ENS initialization are well grounded in the existing code. One verification command will reject a correctly completed review.

- **Strengths:** The revised failover design addresses the real initialization sequence: construction currently initializes Web3 eagerly, and provider changes initialize it again. Moving initialization inside each retry iteration preserves that behavior. See [EnsResolver.php:171](/Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/siwe_login/src/Service/EnsResolver.php:171) and [EnsResolver.php:226](/Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/siwe_login/src/Service/EnsResolver.php:226).
- **Concern — MEDIUM:** The delta-review checker excludes `tests/` rows while comparing their count against **all** changed files. Task 1 has already added four test files before this check runs. A complete table therefore fails the prescribed gate. See [19-01-PLAN.md:195](/Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-01-PLAN.md:195).
- **Suggestions:** Compare actual filename sets rather than counts. Alternatively, freeze the historical upstream SHA before making tracer changes and review that fixed delta.
- **Risk assessment: MEDIUM.** The implementation direction is sound; the checker creates an avoidable execution blocker.

## 19-02

**Summary:** The spike now distinguishes successful loading, blocked loading, and actual SRI enforcement. Those are useful separate outcomes.

- **Strengths:** The bad-hash negative control tests whether integrity is enforced, addressing the weakness of a successful-load-only check. This improves on the current external-library configuration, which has neither an exact ethers version nor integrity attributes. See [siwe_login.libraries.yml:4](/Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/siwe_login/siwe_login.libraries.yml:4) and [19-02-PLAN.md:140](/Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-02-PLAN.md:140).
- **Concerns:** No additional verified blocker. The SDK graph, modal behavior, and lazy wallet imports remain open runtime questions; the planned spike appropriately owns them.
- **Suggestions:** Preserve the exact browser version, console output, and requested module URLs with each verdict so later work can reproduce the result.
- **Risk assessment: MEDIUM.** Feasibility depends on the spike’s outcome, but failure now has an explicit stopping condition.

## 19-03

**Summary:** Separating parsing, serialization, signature recovery, and production policy gives the conformance tests a clear purpose.

- **Strengths:** Extracting the existing EIP-191/Keccak recovery sequence avoids introducing new cryptographic math. The existing recovery-byte calculation also confirms why explicit normalization is needed. See [SiweMessageValidator.php:184](/Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/siwe_login/src/Service/SiweMessageValidator.php:184) and [SiweMessageValidator.php:207](/Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/siwe_login/src/Service/SiweMessageValidator.php:207).
- **Concerns:** No additional verified blocker. The revised malformed-signature contract resolves the earlier inconsistency between strict EOA lengths and contract-wallet encodings.
- **Suggestions:** Keep fixture outcomes derived from the copied bytes, and retain byte-for-byte serialization assertions. Do not weaken production policy to accommodate historical vector timestamps.
- **Risk assessment: MEDIUM.** This replaces security-sensitive parsing, but the planned tests and separation of responsibilities are appropriate.

## 19-04

**Summary:** The signed-field validation and single-use nonce design address the demonstrated replay defects. Session binding is still lost during subsequent onboarding.

- **Strengths:** The plan removes both actual defects: client fields overwrite parsed fields at [SiweMessageValidator.php:123](/Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/siwe_login/src/Service/SiweMessageValidator.php:123), and authentication validates again at [SiweAuthService.php:120](/Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/siwe_login/src/Service/SiweAuthService.php:120).
- **Concern — HIGH:** The explicit nonce binding does not extend to `pending_siwe_data`, `verification_<hash>`, or `link_<hash>`. The proposed hand-off still uses an ordinary tempstore key at [19-04-PLAN.md:250](/Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-04-PLAN.md:250). For authenticated users, PrivateTempStore namespaces these entries by UID, not browser session: [PrivateTempStore.php:209](/Users/proofoftom/Code/os-decoupled/fresh3/html/core/lib/Drupal/Core/TempStore/PrivateTempStore.php:209). Consequently, another authenticated session of the same user can consume the first session’s verified wallet-onboarding state without signing for that wallet.
- **Suggestions:** Carry and validate the session binding through every onboarding hand-off. Test two authenticated sessions of the same UID through email submission, username completion, and link confirmation—not just nonce consumption.
- **Risk assessment: HIGH.** The nonce primitive is improved, but the authentication workflow does not preserve its session boundary.

## 19-05

**Summary:** The classifier remains safely outside the acceptance decision: RPC results select rejection wording rather than establish identity.

- **Strengths:** Routing both mismatched and malformed signatures into classification addresses the contract-signature explanation gap. The existing signature check already rejects a recovered-address mismatch at [SiweMessageValidator.php:225](/Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/siwe_login/src/Service/SiweMessageValidator.php:225). Pinning ethers also fixes the actual floating URL at [siwe_login.libraries.yml:4](/Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/siwe_login/siwe_login.libraries.yml:4).
- **Concerns:** No additional verified acceptance-path defect. The important invariant is that classification exceptions and unknown results always end in rejection.
- **Suggestions:** Assert request counts as well as response codes: zero RPC calls for valid EOAs, bounded calls for classification, and no account mutation on rejected signatures.
- **Risk assessment: LOW.** The planned network dependency affects error wording and latency, while authentication remains cryptographically gated.

## 19-06

**Summary:** The ENS hand-off correction is substantive. Required-email enforcement and atomic wallet binding remain incomplete.

- **Strengths:** The plan removes the actual ENS reparsing sites in [EmailVerificationForm.php:240](/Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/siwe_login/src/Form/EmailVerificationForm.php:240) and [EmailVerificationController.php:148](/Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/siwe_login/src/Controller/EmailVerificationController.php:148).
- **Concern — HIGH:** Required email verification can be bypassed through `/siwe/create-username`. That route is public; its form requires only `pending_siwe_data`, then creates or updates an account and finalizes login. See [siwe_login.routing.yml:41](/Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/siwe_login/siwe_login.routing.yml:41), [UsernameCreationForm.php:92](/Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/siwe_login/src/Form/UsernameCreationForm.php:92), and [UsernameCreationForm.php:178](/Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/siwe_login/src/Form/UsernameCreationForm.php:178). The generic pending state survives the email redirect, so navigating directly to this form avoids inbox proof.
- **Concern — HIGH:** The new address lock protects only `linkVerifiedAddress()`. Preserved account-creation paths still perform unlocked lookup-then-create operations: [EthereumUserManager.php:232](/Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/siwe_login/src/Service/EthereumUserManager.php:232) and [EthereumUserManager.php:258](/Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/siwe_login/src/Service/EthereumUserManager.php:258). Creation can race linking and produce duplicate holders. Two different addresses linking to one empty target also acquire different locks and can overwrite each other. The proposed critical section is at [19-06-PLAN.md:223](/Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-06-PLAN.md:223).
- **Suggestions:** Enforce explicit onboarding stages server-side. Apply shared address serialization across **all** binding writers, plus target-account serialization or an equivalent atomic update. Add deterministic interleaving tests and direct username-route bypass tests.
- **Risk assessment: HIGH.** These gaps affect identity resolution and the promised inbox-proof requirement.

## 19-07

**Summary:** The threat-model structure and explicit acceptance checkpoint are appropriate, particularly the corrected recovery wording.

- **Strengths:** The conditional recovery claim matches account creation: generated addresses receive `@ethereum.local` mail and no password in the creation data. See [EthereumUserManager.php:107](/Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/siwe_login/src/Service/EthereumUserManager.php:107) and [EthereumUserManager.php:343](/Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/siwe_login/src/Service/EthereumUserManager.php:343). The signer-autocomplete exposure is also accurately identified by its logged-in-only route requirement: [safe_smart_accounts.routing.yml:130](/Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/safe_smart_accounts/safe_smart_accounts.routing.yml:130).
- **Concerns:** No additional verified blocker in the documentation workflow. Evidence marked pending must remain provisional until checked.
- **Suggestions:** Include the onboarding-stage bypass, session-binding loss, and competing binding writers in the threat inventory. Do not mark them mitigated solely because nonce or linking unit tests pass.
- **Risk assessment: LOW.** The process distinguishes evidence, accepted risks, and unfinished work clearly.

## 19-08

**Summary:** Separating the branch push from release publication improves the release sequence. Dependency-present validation remains conditional.

- **Strengths:** Testing both dependency modes addresses a real difference: fresh3 replaces web3p at [composer.json:33](/Users/proofoftom/Code/os-decoupled/fresh3/composer.json:33), while the resolver’s normal implementation constructs Web3 at [EnsResolver.php:181](/Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/siwe_login/src/Service/EnsResolver.php:181).
- **Concern — MEDIUM, open verification question:** I could not verify the live GitLab pipeline/API. The plan permits `Dependency-present CI: unavailable`, so successful execution does not necessarily prove the real dependency-present path. Simulated factory tests provide useful coverage but do not execute the actual Web3 integration.
- **Suggestions:** Record the actual CI job command, dependency versions, and executed test count. If CI is unavailable, identify the remaining coverage explicitly; an isolated local dependency-present run would close it.
- **Risk assessment: MEDIUM.** The limitation is honestly documented, but a normal downstream configuration may remain untested.

## 19-09

**Summary:** The revised attachment mechanism matches Drupal’s render lifecycle and resolves the earlier lazy-builder problem.

- **Strengths:** Drupal invokes the build alter before assigning the lazy builder at [BlockViewBuilder.php:65](/Users/proofoftom/Code/os-decoupled/fresh3/html/core/modules/block/src/BlockViewBuilder.php:65), invokes the view alter on the actual renderable block at [BlockViewBuilder.php:134](/Users/proofoftom/Code/os-decoupled/fresh3/html/core/modules/block/src/BlockViewBuilder.php:134), and replaces the lazy-builder element at [Renderer.php:422](/Users/proofoftom/Code/os-decoupled/fresh3/html/core/lib/Drupal/Core/Render/Renderer.php:422). The proposed hook placement therefore addresses the actual mechanism.
- **Concerns:** No additional verified blocker. HTML attachment tests establish presence and ordering; browser UAT must still establish successful execution.
- **Suggestions:** Preserve the cold-cache, warm-cache, and anonymous-session cases. During UAT, verify the rendered Drupal page’s module graph and integrity behavior, rather than relying exclusively on the standalone spike.
- **Risk assessment: LOW.** The framework integration is now well supported; SDK behavior remains an explicit runtime gate.

## 19-10

**Summary:** Capturing a real signature and testing it through the shared verifier provides useful integration evidence.

- **Strengths:** The fixture exercises the same EIP-191 recovery operation used by existing authentication, whose hashing and recovery sequence is visible at [SiweMessageValidator.php:184](/Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/siwe_login/src/Service/SiweMessageValidator.php:184). The tampered-message case checks that acceptance depends on signed bytes.
- **Concern — MEDIUM:** The D-13 assertion checks only that verification returns an email-form redirect: [19-10-PLAN.md:94](/Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-10-PLAN.md:94). It does not prove inbox verification is enforced. The alternate username completion path can finalize login from pending state at [UsernameCreationForm.php:164](/Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/siwe_login/src/Form/UsernameCreationForm.php:164).
- **Suggestions:** Keep the signature fixture test focused on signer compatibility. Support D-13 with HTTP tests that attempt every completion route before email proof and verify they remain anonymous.
- **Risk assessment: MEDIUM.** The signature evidence is strong; the claimed email-policy evidence is narrower than the requirement.

## 19-11

**Summary:** The normal release path now checks the right source and package. A late CI-fix branch can still bypass the final pre-publication evidence.

- **Strengths:** Installed-package group discovery is supported by Drupal’s extension test scanning at [TestSuiteBase.php:67](/Users/proofoftom/Code/os-decoupled/fresh3/html/core/tests/TestSuites/TestSuiteBase.php:67). Whole-object lock comparison also addresses source-reference and dependency-metadata drift.
- **Concern — HIGH:** Source equality and the WaaP fixture rerun happen at [19-11-PLAN.md:124](/Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-11-PLAN.md:124). The subsequent CI loop explicitly permits additional `1.0.x` fixes at line 129, then immediately creates and pushes the tag at line 130. Those fixes are not required to merge back into `waap-connector` or repeat the fixture/equality checks. The verification at line 136 detects divergence **after the tag has been published**.
- **Suggestions:** Route every CI-driven source change back through merging, fixture execution, the full suite, and source equality. Make tagging the final mutation after all evidence matches the final SHA.
- **Risk assessment: HIGH.** The normal sequence is improved, but this explicit failure branch can publish a tag that immediately fails its own release gate.

## 19-12

**Summary:** The as-built reconciliation and public-content comparison provide a useful closing gate. The threat-ID checker conflicts with the addendum instructions.

- **Strengths:** Checking public raw content against the committed file verifies more than URL availability. The recovery reconciliation also rests on concrete account behavior at [EthereumUserManager.php:343](/Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/siwe_login/src/Service/EthereumUserManager.php:343).
- **Concern — MEDIUM:** The plan requires new addendum threats to be referenced from their owning component section at [19-12-PLAN.md:86](/Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-12-PLAN.md:86). Its checker at line 92 orders **every ID’s first appearance**, including references. A reference to new `TM-42` in an early component section precedes existing lower-numbered definitions, causing a valid document to fail.
- **Suggestions:** Validate uniqueness and ordering on threat-table definition rows only. Validate cross-references separately for existence.
- **Risk assessment: MEDIUM.** The closing process is sound, but the prescribed checker can block legitimate reconciliation.

## Overall assessment

**Coverage: 12/12 plans reviewed. Overall risk: HIGH until the authentication and release gaps are corrected.**

The round-1 ENS, nonce-owner, malformed-signature, attachment-stage, and lock-comparison revisions are substantive. The remaining priorities are:

1. Preserve browser-session binding throughout onboarding.
2. Enforce email-verification stages on every completion route.
3. Serialize every wallet-binding writer and protect the target account.
4. Repeat all release evidence after any late CI fix.
5. Correct the delta-review and threat-ID verification commands.

These changes fit the settled architecture and authorization decisions; they do not require reopening the autonomous Drupal release flow.


---

## Antigravity Review

## 19-01

### Summary
Plan [19-01-PLAN.md](file:///Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-01-PLAN.md) switches `siwe_login` into a `repos/siwe_login` git worktree on `1.0.x`, removes the undeclared `web3p/web3.php` runtime dependency by introducing lazy `class_exists(\Web3\Web3::class)` degradation in [`EnsResolver`](file:///Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/siwe_login/src/Service/EnsResolver.php#L15-L498), and scaffolds the Phase 19 PHPUnit suite. Round 1 findings (`L25`, `L30`, `L104`, `L108`, `L172`, `L178` in [19-REVIEWS.md](file:///Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-REVIEWS.md)) were substantially addressed, particularly by resetting `$this->web3 = NULL` and `$this->eth = NULL` at the top of [`EnsResolver::executeWithFailover()`](file:///Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/siwe_login/src/Service/EnsResolver.php#L226-L254) and switching to whole-object `composer.lock` diffing. However, a cache-poisoning bug in [`EnsResolver::resolveName()`](file:///Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/siwe_login/src/Service/EnsResolver.php#L267-L273) and [`EnsResolver::resolveAddress()`](file:///Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/siwe_login/src/Service/EnsResolver.php#L334-L353) remains when `executeWithFailover()` returns `NULL` instead of throwing, and the Composer path-repository version pin in [composer.json](file:///Users/proofoftom/Code/os-decoupled/fresh3/composer.json#L58) can drift when switching the clone from `1.0.0-beta4` to `1.0.x`.

### Strengths
- **Fixes the `executeWithFailover()` initialization and failover reset bug**: In [`EnsResolver.php:226-237`](file:///Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/siwe_login/src/Service/EnsResolver.php#L226-L237), `$this->eth` is never initialized prior to the first `$operation()` call (`initializeWeb3()` was only called inside the `catch` block at line 237). [19-01-PLAN.md:1077](file:///Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-01-PLAN.md#L1077) resets `$this->web3 = NULL; $this->eth = NULL;` at the top of each loop iteration and calls `ensureWeb3()` before `$operation()`.
- **Whole-object `composer.lock` package comparison**: [19-01-PLAN.md:1084](file:///Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-01-PLAN.md#L1084) compares the full sorted `.packages[]` objects (excluding only `drupal/siwe_login`) via `jq -S`, preventing hidden dependency drift in URLs, shasums, or transitive constraints.
- **Resumable clone and symlink fallback**: [19-01-PLAN.md:1074](file:///Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-01-PLAN.md#L1074) guards `git clone` with `if [ ! -d repos/siwe_login/.git ]`, making retries idempotent.

### Concerns
- **MEDIUM — `EnsResolver::resolveName()` and `EnsResolver::resolveAddress()` cache `NULL` for `cacheTtl` (3600s) when `web3p/web3.php` is absent**: In [`EnsResolver.php:267-273`](file:///Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/siwe_login/src/Service/EnsResolver.php#L267-L273) and [`EnsResolver.php:334-353`](file:///Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/siwe_login/src/Service/EnsResolver.php#L334-L353), both methods call `$this->executeWithFailover(...)` inside a `try` block and then unconditionally write `$this->cache->set($cache_key, $address, time() + $this->cacheTtl)` (and `$reverse_name` at line 352) whenever `executeWithFailover()` does not throw. Previously, `executeWithFailover()` threw `\RuntimeException` on failure so `cache->set()` was skipped; under [19-01-PLAN.md:1077](file:///Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-01-PLAN.md#L1077), `executeWithFailover()` returns `NULL` when `ensureWeb3()` returns `FALSE` on iteration 0. As a result, calling `resolveName()` or `resolveAddress()` while `isAvailable() === FALSE` writes `NULL` into `cache.default` for 1 hour (`cache_ttl: 3600` in [`siwe_login.settings.yml:12`](file:///Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/siwe_login/config/install/siwe_login.settings.yml#L12)), poisoning subsequent lookups even if `isAvailable()` or a mock is later enabled.
- **MEDIUM — `composer drupal-contrib:switch-clone` version pin mismatch when switching from `1.0.0-beta4` to `1.0.x`**: In [composer.json:58](file:///Users/proofoftom/Code/os-decoupled/fresh3/composer.json#L58), `drupal/siwe_login` is pinned to `"1.0.0-beta4"`, while [`siwe_login/composer.json:18`](file:///Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/siwe_login/composer.json#L18) on `1.0.x` declares `"extra": {"drupal": {"version": "1.0.x-dev"}}`. In [19-01-PLAN.md:1074-1075](file:///Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-01-PLAN.md#L1074-L1075), step 3 runs `ddev composer drupal-contrib:switch-clone siwe_login` (which succeeds against the initially checked-out `1.0.0-beta4` tag and writes `"options": {"versions": {"drupal/siwe_login": "1.0.0-beta4"}}` to `composer.json`), and step 4 then switches `repos/siwe_login` to `1.0.x`. If any subsequent Composer command runs before `19-11`, Composer sees `1.0.x-dev` in the path repo unless the `options.versions` override in `composer.json` is preserved and audited.
- **LOW — `LoginHappyPathTest::testLoginWithUpstreamEnsDefaults()` does not exercise `SiweMessageValidator::validateENS()`**: In [19-01-PLAN.md:1132](file:///Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-01-PLAN.md#L1132), `testLoginWithUpstreamEnsDefaults()` signs a SIWE message with default `ens_resolution_enabled = true`, which only triggers reverse lookup in [`SiweAuthService::authenticateWithSiwe()`](file:///Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/siwe_login/src/Service/SiweAuthService.php#L131). Note that on `1.0.x` prior to `19-04`, if a SIWE message contains ` https://ens.domains/` in `Resources`, [`SiweMessageValidator::validateENS()`](file:///Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/siwe_login/src/Service/SiweMessageValidator.php#L326-L330) throws `InvalidSiweMessageException('Failed to resolve ENS name: ...')` when `resolveName()` returns `NULL`.

### Suggestions
- In [`EnsResolver::resolveName()`](file:///Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/siwe_login/src/Service/EnsResolver.php#L252) and [`EnsResolver::resolveAddress()`](file:///Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/siwe_login/src/Service/EnsResolver.php#L319), short-circuit with `if (!$this->isAvailable()) { $this->warnUnavailableOnce(); return NULL; }` before checking/writing `$this->cache`, or only cache when `$this->isAvailable()` is `TRUE`.
- Add an assertion in `EnsResolverTest` case `(b)` verifying that calling `resolveName()` / `resolveAddress()` when `isAvailable() === FALSE` does **not** populate `cache.default`.

### Risk Assessment
**LOW** — The lazy guard is well-scoped to `EnsResolver`, and preventing negative caching on unavailable `web3p` is a one-line guard before `$this->cache->set()`.

---

## 19-02

### Summary
Plan [19-02-PLAN.md](file:///Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-02-PLAN.md) spikes `@human.tech/waap-sdk@1.1.4` and `viem@2.48.0` via an inline `<script type="importmap">` with per-URL `integrity` hashes, adding an explicit `Graph verdict: enumerable|blocked` decision line and a negative control (`spike/waap-importmap-badsri.html`). While this addresses the Round 1 finding on missing SRI enforcement verification (`L115`, `L184` in [19-REVIEWS.md](file:///Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-REVIEWS.md)), the negative control only corrupts the top-level entry specifier rather than a transitive statically imported chunk.

### Strengths
- **Explicit `Graph verdict` contract gated by `19-09`**: [19-02-PLAN.md:1335-1337](file:///Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-02-PLAN.md#L1335-L1337) defines exact halt thresholds (>25 URLs, unresolvable dynamic `import()`, runtime bare specifiers, or unenumerated transitive fetches) and records `Graph verdict: enumerable|blocked` so [19-09-PLAN.md:3195](file:///Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-09-PLAN.md#L3195) can gate on it automatically.
- **Negative control for import-map `integrity` support**: [19-02-PLAN.md:1388-1391](file:///Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-02-PLAN.md#L1388-L1391) tests a tampered `sha384-AAAA...` hash in `spike/waap-importmap-badsri.html` and records `SRI enforcement: enforced|not-enforced`.

### Concerns
- **MEDIUM — `spike/waap-importmap-badsri.html` only corrupts the top-level entry hash (`evm.mjs` or `index.mjs`), not a transitive relative chunk**: In [19-02-PLAN.md:1388](file:///Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-02-PLAN.md#L1388), only the entry URL's hash is replaced. In `<script type="importmap">`, top-level bare specifiers listed in `imports` resolve directly to their mapped URL, whereas transitive relative imports inside `evm.mjs` (such as `./evm-dDrPUbNZ.mjs`) bypass `imports` and only match `integrity` if the key in `integrity` exactly matches the browser's canonicalized resolved URL. Corrupting only the top-level entry does not verify that transitive chunk URLs in `integrity` are actually matched and enforced by the browser.
- **LOW — Bash process substitution `<(...)` in `<verify>`**: [19-02-PLAN.md:1399](file:///Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-02-PLAN.md#L1399) uses `diff -u <(git status --porcelain) ...`, which requires `bash`/`zsh` and fails if the runner invokes `/bin/sh -c`.

### Suggestions
- In [19-02-PLAN.md:1388](file:///Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-02-PLAN.md#L1388), test corrupting a **transitive chunk** hash (e.g., `./evm-dDrPUbNZ.mjs` in the `integrity` map) in addition to the top-level entry URL so the negative control proves SRI covers the transitive module graph.
- Replace `<(git status --porcelain)` in [19-02-PLAN.md:1399](file:///Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-02-PLAN.md#L1399) with a temporary file in `/tmp` or wrap in `bash -c '...'`.

### Risk Assessment
**LOW** — This is a zero-footprint research spike; strengthening the negative control to corrupt a transitive chunk ensures accurate SRI coverage data for `19-07` and `19-09`.

---

## 19-03

### Summary
Plan [19-03-PLAN.md](file:///Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-03-PLAN.md) extracts `SiweMessage`, `SiweMessageParser`, `SignatureVerifier`, and `MalformedSignatureException` from [`SiweMessageValidator.php`](file:///Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/siwe_login/src/Service/SiweMessageValidator.php#L1-L464) and adds unit tests against official EIP-4361 / `spruceid/siwe` vectors. Round 1's contradiction over the 66-byte Loopring signature (`L38`, `L118`, `L187` in [19-REVIEWS.md](file:///Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-REVIEWS.md)) is cleanly resolved via `MalformedSignatureException extends InvalidSiweMessageException`. However, there is a cross-plan contract gap between `19-03` and `19-04` regarding RFC 3339 timestamps with >6 fractional second digits (nanoseconds), and `Elliptic\EC::recoverPubKey()` can still throw uncaught library exceptions on curve-invalid 65-byte signatures.

### Strengths
- **Resolves the 65-byte vs 66-byte signature contract cleanly**: Introducing `MalformedSignatureException extends InvalidSiweMessageException` in [19-03-PLAN.md:1596](file:///Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-03-PLAN.md#L1596) and testing the exact measured hex lengths (`130` for Argent, `132` for Loopring in [19-03-PLAN.md:1645](file:///Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-03-PLAN.md#L1645)) aligns `19-03` unit tests with `19-05`'s smart-wallet detector path.
- **Line-oriented grammar parser**: Replacing the multi-pass `preg_match` parser in [`SiweMessageValidator::parseSiweMessage()`](file:///Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/siwe_login/src/Service/SiweMessageValidator.php#L61-L133) with a strict line-indexed state machine prevents spoofed field labels inside `statement` from shadowing real EIP-4361 fields.

### Concerns
- **MEDIUM — Missing >6 fractional digit truncation and leap-second (`:60`) handling in `SiweMessage` DateTime accessors**: [19-04-PLAN.md:1753](file:///Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-04-PLAN.md#L1753) states that *"RFC 3339 fractions longer than 6 digits are truncated by the 19-03 accessors"* and [19-04-PLAN.md:1897](file:///Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-04-PLAN.md#L1897) tests an `Issued At` with 9 fractional digits (`2025-01-01T00:00:00.123456789Z`). However, [19-03-PLAN.md:1557, 1599](file:///Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-03-PLAN.md#L1557) only specifies *"parsed with `\DateTimeImmutable` at full fractional precision"* without mentioning truncation of >6 fractional digits or rejection of `:60` leap seconds. In PHP (`DateTimeImmutable`), fractional seconds beyond 6 digits (`.123456789Z`) either throw `DateMalformedStringException` / `Exception: Failed to parse time string` or fail format parsing unless normalized/truncated to 6 microsecond digits before calling `new \DateTimeImmutable()`, and `spruceid/siwe` negative vectors include leap-second timestamps (`:60Z`) which PHP's `DateTimeImmutable` rolls over to the next minute instead of rejecting unless validated by regex (`:[0-5]\d(\.\d+)?(Z|[+-][0-2]\d:[0-5]\d)$`).
- **LOW — `Elliptic\EC::recoverPubKey()` can throw raw `\Exception` on 65-byte signatures with out-of-range `r`/`s`**: In [`SiweMessageValidator.php:203-219`](file:///Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/siwe_login/src/Service/SiweMessageValidator.php#L203-L219), a 130-hex-char signature with a valid `v` (`27`/`28`) but `r = 0`, `s = 0`, or `r >= secp256k1->n` passes the hex/length/v checks and throws a generic `\Exception` inside `secp256k1->recoverPubKey()`. If `SignatureVerifier::verify()` catches `\Throwable` and rethrows `InvalidSiweMessageException` (instead of `MalformedSignatureException` or returning `FALSE`), `19-05`'s smart-wallet classification or `SignatureVerifierTest` could treat a 65-byte synthetic smart-wallet signature with non-curve bytes differently than expected.

### Suggestions
- Explicitly specify in [19-03-PLAN.md:1599](file:///Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-03-PLAN.md#L1599) that `SiweMessageParser` validates RFC 3339 timestamps with seconds restricted to `00-59` (rejecting `:60` leap seconds) and that `SiweMessage::issuedAtTime()`, `expirationTimeValue()`, and `notBeforeTime()` truncate fractional seconds longer than 6 digits (`preg_replace('/(\.\d{6})\d+/', '$1', $ts)`) before constructing `\DateTimeImmutable`.
- In `SignatureVerifier::verify()`, catch exceptions from `recoverPubKey()` and return `FALSE` (or throw `MalformedSignatureException`) rather than a generic `InvalidSiweMessageException`.

### Risk Assessment
**MEDIUM** — Without explicit 6-digit fractional truncation and leap-second rejection in `19-03`, either `spruceid` negative vectors in `19-03` or the 9-digit nanosecond test in `19-04` will fail at runtime.

---

## 19-04

### Summary
Plan [19-04-PLAN.md](file:///Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-04-PLAN.md) introduces `SiweConformance`, `SiweNonceStore` (single-use atomic consume), `VerifiedSiweLogin`, and refactored `SiweMessageValidator` / `SiweAuthService` / `SiweAuthController` wiring so `validateMessage()` executes exactly once per `/siwe/verify` request. Round 1's critical findings on `PrivateTempStore` anonymous session keying (`L44`, `L125`, `L192` in [19-REVIEWS.md](file:///Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-REVIEWS.md)) and integer clock truncation (`L132`, `L193`) are resolved. However, there is a **HIGH-severity client-side bug** in [`js/siwe-login.js`](file:///Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/siwe_login/js/siwe-login.js#L77-L78) and [`js/siwe-web3onboard.js`](file:///Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/siwe_login/js/siwe-web3onboard.js#L69-L93) when `Expiration Time` is made mandatory, and a lock-key mismatch in `SiweNonceStore::consume()`.

### Strengths
- **Fixes `PrivateTempStore` anonymous session collision**: Because [`PrivateTempStore::getOwner()`](file:///Users/proofoftom/Code/os-decoupled/fresh3/html/core/lib/Drupal/Core/TempStore/PrivateTempStore.php#L219-L225) returns `$this->currentUser->id() ?: $this->requestStack->getSession()->getId()` (which switches to UID for authenticated users and shares UID across multiple sessions of the same user), [19-04-PLAN.md:1857](file:///Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-04-PLAN.md#L1857) stores an explicit 128-bit random token in `$session->get('siwe_login.nonce_binding')` and keys `tempstore.private` on `'siwe_nonce:' . $binding`.
- **Microsecond-precision time comparison**: [19-04-PLAN.md:1897](file:///Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-04-PLAN.md#L1897) derives `$now` via `\DateTimeImmutable::createFromFormat('U.u', sprintf('%.6F', $this->time->getCurrentMicroTime()))`, eliminating sub-second false positives and negatives.
- **Eliminates double validation**: Refactoring [`SiweAuthController::verify()`](file:///Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/siwe_login/src/Controller/SiweAuthController.php#L111) and [`SiweAuthService::authenticateWithSiwe()`](file:///Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/siwe_login/src/Service/SiweAuthService.php#L120) around `VerifiedSiweLogin` guarantees `validateMessage()` (and thus `SiweNonceStore::consume()`) runs once.

### Concerns
- **HIGH — [`js/siwe-login.js:77-78`](file:///Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/siwe_login/js/siwe-login.js#L77-L78) calls an undefined `new SiweMessage(messageParams).prepareMessage()` and [`js/siwe-web3onboard.js:69-93`](file:///Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/siwe_login/js/siwe-web3onboard.js#L69-L93) omits `Expiration Time` from `createSiweMessage()`**:
  - In [19-04-PLAN.md:1909](file:///Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-04-PLAN.md#L1909), Task 2 makes `Expiration Time` mandatory (`if ($msg->expirationTime() === NULL)` throws `InvalidSiweMessageException('SIWE message must include Expiration Time')`) and instructs: *"In `js/siwe-login.js` and `js/siwe-web3onboard.js`, add `expirationTime` computed as `new Date(Date.now() + (nonceData.ttl * 1000)).toISOString()` to `messageParams`."*
  - However, in [`js/siwe-web3onboard.js:69-93`](file:///Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/siwe_login/js/siwe-web3onboard.js#L69-L93), `createSiweMessage(params)` only destructures `{ domain, address, statement, uri, version, chainId, nonce, issuedAt, resources }` and constructs a template string ending at `Issued At: ${issuedAt}` — it **never renders `Expiration Time: ${expirationTime}`** even if `expirationTime` is added to `messageParams`!
  - Furthermore, in [`js/siwe-login.js:77-78`](file:///Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/siwe_login/js/siwe-login.js#L77-L78), the script calls `const siweMessage = new SiweMessage(messageParams); const message = siweMessage.prepareMessage();`, where `SiweMessage` is not loaded by `siwe_login/siwe_login_js` (unlike `siwe-web3onboard.js` which defines `createSiweMessage`). Both files need a complete `createSiweMessage` serializer that outputs `Expiration Time: ${expirationTime}` before `Resources:`.
- **MEDIUM — `SiweNonceStore::consume()` locks on `'siwe_login_nonce:' . hash('sha256', $nonce)` instead of the session slot `'siwe_login_nonce:' . $binding`**: In [19-04-PLAN.md:1857-1859](file:///Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-04-PLAN.md#L1857-L1859), the nonce record is stored under the session's single slot key `'siwe_nonce:' . $binding`, and `consume()` deletes `'siwe_nonce:' . $binding` unconditionally regardless of whether `$nonce` matches. Because the lock is keyed on `hash('sha256', $nonce)` rather than `$binding`, two concurrent requests in the same session supplying different `$nonce` strings acquire different locks and race on reading/deleting `'siwe_nonce:' . $binding`.
- **MEDIUM — `UsernameCreationForm::submitForm()` and `SiweAuthController::verify()` compatibility with `VerifiedSiweLogin::toArray()`**: In [`SiweAuthController.php:126-218`](file:///Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/siwe_login/src/Controller/SiweAuthController.php#L126-L218), `$data` previously held raw request keys (`['message' => ..., 'signature' => ..., 'address' => ...]`). When [19-04-PLAN.md:1911](file:///Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-04-PLAN.md#L1911) replaces `$data` in `pending_siwe_data` with `$login->toArray()`, note that [`UsernameCreationForm::submitForm()`](file:///Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/siwe_login/src/Form/UsernameCreationForm.php#L170-L183) reads `$pending_data['address']` and calls `createUserWithUsername($pending_data['address'], $username)` (which ignores `ensName` and also crashes if an existing user lacked a username at [`SiweAuthController.php:159`](file:///Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/siwe_login/src/Controller/SiweAuthController.php#L159)).

### Suggestions
- In [19-04-PLAN.md:1909](file:///Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-04-PLAN.md#L1909), update `createSiweMessage(params)` in [`js/siwe-web3onboard.js:69-93`](file:///Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/siwe_login/js/siwe-web3onboard.js#L69-L93) to destructure `expirationTime` and append `\nExpiration Time: ${expirationTime}` immediately after `Issued At: ${issuedAt}` (before `Resources:`), and use the same `createSiweMessage(messageParams)` helper in [`js/siwe-login.js:77-78`](file:///Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/siwe_login/js/siwe-login.js#L77-L78) instead of `new SiweMessage(messageParams).prepareMessage()`.
- Key the lock in `SiweNonceStore::consume()` (and `issue()`) on `'siwe_login_nonce:' . $binding` (where `$binding` is already a 32-hex-char random token) so all operations on that session's nonce slot serialize on the same lock.

### Risk Assessment
**MEDIUM** — The server-side nonce and conformance architecture is strong, but omitting `Expiration Time: ${expirationTime}` from the template string in `js/siwe-web3onboard.js` (and leaving `new SiweMessage` in `js/siwe-login.js`) will break browser-wallet sign-in once `Expiration Time` is required.

---

## 19-05

### Summary
Plan [19-05-PLAN.md](file:///Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-05-PLAN.md) hardens domain, URI origin, and chainId enforcement against host-header spoofing, pins `@web3-onboard/*` esm.sh URLs, and adds `ContractWalletDetector` to classify EOA signature failures when `eth_getCode` indicates a smart-contract wallet. Round 1 findings (`L49`, `L139`, `L142`, `L198` in [19-REVIEWS.md](file:///Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-REVIEWS.md)) are well addressed by routing both `SignatureVerifier::verify() === FALSE` and `MalformedSignatureException` through `ContractWalletDetector::classify()` *after* `SiweNonceStore::consume()`. One minor edge case remains around URL normalization in `settings.php` and `SiweMessageValidator`.

### Strengths
- **Routes both `verify() === FALSE` and `MalformedSignatureException` through `ContractWalletDetector` after nonce consumption**: [19-05-PLAN.md:2184](file:///Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-05-PLAN.md#L2184) consumes the nonce in step 5 and catches `MalformedSignatureException` alongside `verify() === FALSE` in step 6, ensuring 66-byte Loopring (`spruceid` EIP-1271) and >65-byte Safe signatures get classified as `SmartWalletUnsupportedException` without leaving the nonce reusable.
- **Fail-closed `expected_domain` and `expected_uri`**: Rejecting empty `expected_domain` / `expected_uri` when `allow_request_domain_fallback` is `FALSE` eliminates the `$this->requestStack->getCurrentRequest()->getHost()` fallback in [`SiweMessageValidator.php:279-280`](file:///Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/siwe_login/src/Service/SiweMessageValidator.php#L279-L280).

### Concerns
- **MEDIUM — `SERVICE_FQDN_OPENSOCIAL` trailing slash / path stripping in [`html/sites/default/settings.php:80-82`](file:///Users/proofoftom/Code/os-decoupled/fresh3/html/sites/default/settings.php#L80-L82)**: Currently, `settings.php:81` runs `$config['siwe_login.settings']['expected_domain'] = preg_replace('#^https?://#', '', $fqdn);`. If `SERVICE_FQDN_OPENSOCIAL` has a trailing slash (e.g. `https://cascadia.localnodes.xyz/`), `$stripped_host` retains the trailing `/`, which breaks `expected_domain` matching (`$msg->domain() === $expected_domain`) and produces `https://cascadia.localnodes.xyz/` (with trailing slash) for `expected_uri`.
- **LOW — [`js/siwe-web3onboard.js:26, 35-44`](file:///Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/siwe_login/js/siwe-web3onboard.js#L26) hardcodes `requiredChains: [1]` and `chains = [{ id: '0x1', ... }]`**: While `19-05` pins the `@web3-onboard/*` URLs in `js/siwe-web3onboard.js` and adds `SIWE_CHAIN_ID` support in `settings.php`, `js/siwe-web3onboard.js` still requests `eth_chainId` / `wallet_switchEthereumChain` against hardcoded chain `1` if `web3onboard_enabled` is ever turned on for a non-mainnet deployment.

### Suggestions
- In [`html/sites/default/settings.php:80-82`](file:///Users/proofoftom/Code/os-decoupled/fresh3/html/sites/default/settings.php#L80-L82) ([19-05-PLAN.md:2232](file:///Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-05-PLAN.md#L2232)), strip any trailing slash (`rtrim(preg_replace('#^https?://#', '', $fqdn), '/')`) before setting `expected_domain` and `expected_uri`.
- Ensure origin extraction in `SiweMessageValidator` (`scheme://host[:port]`) normalizes case on `scheme` and `host` and strips default ports (`:443` for `https`, `:80` for `http`) if present.

### Risk Assessment
**LOW** — The validation order and smart-wallet detector flow are well-structured and thoroughly covered by `DomainChainPolicyTest` and `SmartWalletDetectionTest`.

---

## 19-06

### Summary
Plan [19-06-PLAN.md](file:///Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-06-PLAN.md) removes the remaining `parseSiweMessage()` call sites in [`EmailVerificationForm`](file:///Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/siwe_login/src/Form/EmailVerificationForm.php#L101) and [`EmailVerificationController`](file:///Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/siwe_login/src/Controller/EmailVerificationController.php#L144), deletes `SiweMessageValidator::parseSiweMessage()`, redesigns existing-email account linking to require an HMAC-signed verification link before mutating `field_ethereum_address`, and adds `EmailVerificationLinkHijackTest` and `RecoveryPathTest`. While Round 1's Mink cookie-jar issue and account-linking race were addressed in the plan, **there is a HIGH-severity blocker in [`EmailVerificationController::confirm()`](file:///Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/siwe_login/src/Controller/EmailVerificationController.php#L130-L137) and [`validatePathParameters()`](file:///Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/siwe_login/src/Controller/EmailVerificationController.php#L292-L309) that will cause every `uid > 0` link confirmation to fail HMAC validation and redirect to `<front>` before the `link_<hash>` branch is ever reached**.

### Strengths
- **Closes the pre-verification account hijack (`SIWE-06`)**: [`EmailVerificationForm::submitForm()`](file:///Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/siwe_login/src/Form/EmailVerificationForm.php#L228-L266) previously wrote `field_ethereum_address` and called `$existing_user->save()` immediately on form submission before email confirmation; deferring the write to `EmailVerificationController::confirm()` via `link_<hash>` prevents unverified email claims from hijacking an account.
- **Session-isolated HTTP verification in `EmailVerificationLinkHijackTest`**: [19-06-PLAN.md:2589](file:///Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-06-PLAN.md#L2589) uses `$this->getSession()->getDriver()->getClient()->request('POST', ...)` instead of `\Drupal::httpClient()` so session cookies (`pending_siwe_data` and `siwe_login.nonce_binding`) are preserved across `/siwe/nonce` → `/siwe/verify` → `/siwe/email-verification`.
- **Atomic `EthereumUserManager::linkVerifiedAddress()`**: Acquiring `'siwe_login_link:' . hash('sha256', strtolower($address))` and calling `loadUnchanged($user->id())` prevents concurrent double-linking.

### Concerns
- **HIGH — [`EmailVerificationController::confirm()`](file:///Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/siwe_login/src/Controller/EmailVerificationController.php#L130-L137) calls `determineErrorRedirect()` -> `validatePathParameters()` for all `$uid > 0` *before* checking `link_<hash>`, and `validatePathParameters()` computes a different HMAC without `:address`**:
  - Look at [`EmailVerificationController.php:130-137`](file:///Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/siwe_login/src/Controller/EmailVerificationController.php#L130-L137):
    ```php
    if ($uid > 0) {
      $user = $this->entityTypeManager()->getStorage('user')->load($uid);
      if ($redirect = $this->determineErrorRedirect($user, $timestamp, $hash)) {
        return $redirect;
      }
    }
    ```
  - Inside [`determineErrorRedirect()`](file:///Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/siwe_login/src/Controller/EmailVerificationController.php#L257-L281), line 274 calls [`$this->validatePathParameters($user, $timestamp, $hash, $timeout)`](file:///Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/siwe_login/src/Controller/EmailVerificationController.php#L292-L309), which computes:
    ```php
    $data = $timestamp . ':' . $user->id() . ':' . $user->getEmail();
    $expected_hash = Crypt::hmacBase64($data, $this->privateKey->get() . $user->getPassword());
    return ($timestamp >= $user->getLastLoginTime()) && $timestamp <= $current && $timeout_valid && hash_equals($expected_hash, $hash);
    ```
  - Meanwhile, [19-06-PLAN.md:2531](file:///Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-06-PLAN.md#L2531) generates the link hash in `EmailVerificationForm::submitForm()` using `data = timestamp:X uid:X mail:address` (**with `:address` appended**), and then expects `EmailVerificationController::confirm()` to handle `$uid > 0` in the `link_<hash>` branch at line 140!
  - Because `validatePathParameters()` at line 303 omits `:address` from `$data`, `hash_equals($expected_hash, $hash)` in `validatePathParameters()` **always returns `FALSE`** for every link generated by `EmailVerificationForm`, causing `determineErrorRedirect()` at line 133 to set `"You have tried to use a one-time login link that has either been used or is no longer valid"` and redirect to `<front>` before line 140 (`link_<hash>`) is ever reached!
  - Additionally, line 308 of [`EmailVerificationController.php`](file:///Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/siwe_login/src/Controller/EmailVerificationController.php#L308) checks `$timestamp >= $user->getLastLoginTime()`. If user X is actively logged in or logs in between requesting the link and clicking the email link, `$timestamp < $user->getLastLoginTime()` will also fail if `validatePathParameters()` is used.
- **MEDIUM — Existing SIWE user with placeholder `@ethereum.local` email flow ([`SiweAuthController.php:142-156`](file:///Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/siwe_login/src/Controller/SiweAuthController.php#L142-L156)) collides in `EmailVerificationForm::submitForm()`**: When an existing SIWE user whose email ends in `@ethereum.local` logs in after `require_email_verification` is enabled, `SiweAuthController` redirects to `/siwe/email-verification`. If they enter a brand-new email address (not belonging to another user), [`EmailVerificationForm.php:270`](file:///Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/siwe_login/src/Form/EmailVerificationForm.php#L270) takes the `else` branch (`uid = 0`) and `confirm()` calls `findOrCreateUserWithEmail()`, which finds the existing user by `field_ethereum_address` in [`EthereumUserManager::findOrCreateUserWithEmail()`](file:///Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/siwe_login/src/Service/EthereumUserManager.php#L211-L218) — **without updating their `@ethereum.local` email** to the verified `$email`!
- **LOW — `EthereumUserManager::createUserFromAddress()` does not acquire the `siwe_login_link:<sha256(address)>` lock**: If a direct SIWE login (`findOrCreateUser()`) runs concurrently at the exact millisecond `linkVerifiedAddress()` runs for the same address, `findOrCreateUser()` does not acquire `siwe_login_link:<sha256(address)>`.

### Suggestions
- In [19-06-PLAN.md:2533](file:///Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-06-PLAN.md#L2533), update [`EmailVerificationController::confirm()`](file:///Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/siwe_login/src/Controller/EmailVerificationController.php#L129-L165) to remove or bypass `determineErrorRedirect()` / `validatePathParameters()` and instead look up `$tempstore->get('link_' . $hash)` first for both `$uid === 0` and `$uid > 0`, verifying the HMAC against `$timestamp . ':' . $uid . ':' . $email . ':' . $address` as specified in `19-06` Task 1 step 3.
- In [`EthereumUserManager::findOrCreateUserWithEmail()`](file:///Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/siwe_login/src/Service/EthereumUserManager.php#L211-L218), if an existing user is found by `$address` whose email still ends with `@ethereum.local`, update `$user->setEmail($email)` and save on confirmation.

### Risk Assessment
**HIGH** — Unless [`EmailVerificationController::confirm()`](file:///Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/siwe_login/src/Controller/EmailVerificationController.php#L130-L137) is updated to remove the pre-check call to `determineErrorRedirect()` / `validatePathParameters()` (which hashes `$timestamp:$uid:$email` without `:$address`), `EmailVerificationLinkHijackTest` case `(b)` will fail every time when confirming a `uid > 0` link.

---

## 19-07

### Summary
Plan [19-07-PLAN.md](file:///Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-07-PLAN.md) drafts `.planning/THREAT-MODEL.md` (covering all 7 `THREAT-01` surfaces, STRIDE table, and residual-risk register) and adds `## Security & Threat Model` sections to the `safe_smart_accounts` and `group_treasury` READMEs. Round 1 concerns regarding the overstated WaaP recovery claim (`L65`, `L158`, `L207` in [19-REVIEWS.md](file:///Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-REVIEWS.md)) are well addressed by accurately documenting `@ethereum.local` placeholder emails and adding a `PENDING` residual-risk row for Tom's sign-off.

### Strengths
- **Accurate WaaP outage recovery scoping (`THREAT-01` surface 3)**: [19-07-PLAN.md:2754-2758](file:///Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-07-PLAN.md#L2754-L2758) distinguishes between accounts with a verified real email (recoverable via `/user/password` as proved by `RecoveryPathTest`) and default `@ethereum.local` accounts (which require either key export on `wallet.human.tech` or enabling `require_email_verification: true`), and records the default-config gap as an explicit `accept` candidate for Tom.
- **Concrete route and code citations across `safe_smart_accounts` and `group_treasury`**: Accurately cites [`safe_smart_accounts.routing.yml`](file:///Users/proofoftom/Code/os-decoupled/fresh3/html/modules/contrib/safe_smart_accounts/safe_smart_accounts.routing.yml#L1-L206) and [`group_treasury.routing.yml`](file:///Users/proofoftom/Code/os-decoupled/fresh3/html/modules/contrib/group_treasury/group_treasury.routing.yml#L1-L70).

### Concerns
- **LOW — Wave 5 parallelism with `19-06` introduces temporary `"evidence: RecoveryPathTest (pending 19-06)"` text**: Because [19-07-PLAN.md:2666-2667](file:///Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-07-PLAN.md#L2666-L2667) is scheduled in Wave 5 depending on `["19-02", "19-05"]` instead of `["19-02", "19-06"]`, [19-07-PLAN.md:2772](file:///Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-07-PLAN.md#L2772) has a fallback to write `"evidence: RecoveryPathTest (pending 19-06)"` until `19-12` reconciles it.

### Suggestions
- Add `"19-06"` to `depends_on` in [19-07-PLAN.md:2667](file:///Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-07-PLAN.md#L2667) (moving `19-07` after `19-06`) so `RecoveryPathTest` and `EmailVerificationLinkHijackTest` are guaranteed to exist when `19-07` writes `.planning/THREAT-MODEL.md`.

### Risk Assessment
**LOW** — Documentation and threat-model artifacts are thorough, accurate, and later audited by `19-12`.

---

## 19-08

### Summary
Plan [19-08-PLAN.md](file:///Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-08-PLAN.md) adds `.gitlab-ci.yml`, updates `README.md` and `CHANGELOG.md` (`## [Unreleased]`), runs the full `siwe_login` PHPUnit suite locally, pushes `1.0.x` to `drupal` and `github`, and polls drupal.org GitLab CI to verify the `web3p/web3.php`-present dependency mode. Moving the `1.0.0-beta5` tag and `composer.json` pin out of `19-08` into `19-11` cleanly resolves the Round 1 tag-sequencing defect (`L57`, `L146`, `L203` in [19-REVIEWS.md](file:///Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-REVIEWS.md)). One concern remains around PSR-4 test autoloading in `siwe_login/composer.json` and `web3p/web3.php` Composer installability in drupal.org GitLab CI.

### Strengths
- ** Defers `1.0.0-beta5` tag until after `19-10` WaaP UAT**: Keeping `CHANGELOG.md` under `## [Unreleased]` in `19-08` ensures that any validator fix discovered during live WaaP UAT in `19-10` lands in `1.0.0-beta5` without re-tagging or creating a `1.0.0-beta6`.
- **Automated polling of drupal.org GitLab CI (`phpunit` job)**: [19-08-PLAN.md:2994-2998](file:///Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-08-PLAN.md#L2994-L2998) polls the GitLab API for the pushed `HEAD` SHA to exercise `EnsResolverTest` case `(e)` (`web3p/web3.php` installed).

### Concerns
- **MEDIUM — `web3p/web3.php: ^0.3.2` in [`siwe_login/composer.json:13`](file:///Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/siwe_login/composer.json#L13) may fail Composer resolution on drupal.org GitLab CI (Drupal 10.6 / PHP 8.3)**: `web3p/web3.php ^0.3.2` pins legacy `guzzlehttp/guzzle` and `react/*` constraints that historically conflicted with Drupal 10/11's locked Guzzle 7.x in `fresh3` (which is why `fresh3`'s root `composer.json` could not require `web3p/web3.php`). While [19-08-PLAN.md:2997](file:///Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-08-PLAN.md#L2997) anticipates this by allowing `Dependency-present CI: unavailable (composer failed to resolve web3p/web3.php — ...)` when the `composer` stage fails, if that happens, `EnsResolverTest` case `(e)` (where `class_exists(\Web3\Web3::class)` is `TRUE`) is never executed in either local DDEV or GitLab CI.
- **LOW — `.gitlab-ci.yml` default jobs (`phpcs`, `phpstan`, `cspell`) vs `phpunit`**: Standard `project: 'project/gitlab_templates'` runs `phpcs`, `phpstan`, `cspell`, `eslint`, and `phpunit`. While `19-08` only gates on the `phpunit` job status, failing lint jobs will mark the overall drupal.org pipeline red unless configured or fixed.

### Suggestions
- In `EnsResolverTest` (`19-01` / `19-08`), add a unit test case that exercises `EnsResolver` with a mocked/injected factory or subclass overriding `ensureWeb3()` / `isAvailable()` so the failover and caching logic when `isAvailable() === TRUE` is tested deterministically in local PHPUnit even if drupal.org's `composer` stage cannot resolve `web3p/web3.php ^0.3.2`.

### Risk Assessment
**LOW** — The CI polling and fallback documentation handle upstream drupal.org infrastructure or `web3p` resolution failures gracefully without blocking `19-11`.

---

## 19-09

### Summary
Plan [19-09-PLAN.md](file:///Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-09-PLAN.md) builds the `siwe_login_waap` submodule on the `waap-connector` branch (`github` remote only), attaching an inline `<script type="importmap">` with per-URL `sha384` hashes and a single "Sign in" button (`D-10`). Round 1's BigPipe/render-cache bug (`L74`, `L150`, `L213` in [19-REVIEWS.md](file:///Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-REVIEWS.md)) was partially addressed by moving `#attached` into `hook_block_view_siwe_login_block_alter` while keeping `#create_placeholder = FALSE` in `hook_block_build_siwe_login_block_alter`. However, **`SiweLoginBlock::build()` still attaches `siwe_login/siwe_login_js` (loading external `cdn.ethers.io` scripts and binding click handlers)** even when `show_siwe_wallet_button` is `FALSE`, and block render-cache tags need to be attached in `hook_block_build_siwe_login_block_alter` so config edits invalidate the cached block.

### Strengths
- **Splits `hook_block_build_siwe_login_block_alter` and `hook_block_view_siwe_login_block_alter` (`19-09` Task 2)**: In [`BlockViewBuilder.php:65-72`](file:///Users/proofoftom/Code/os-decoupled/fresh3/html/core/modules/block/src/BlockViewBuilder.php#L65-L72), `hook_block_build_BASE_BLOCK_ID_alter` runs before the `create_placeholder` decision (line 72), whereas [`BlockViewBuilder.php:134`](file:///Users/proofoftom/Code/os-decoupled/fresh3/html/core/modules/block/src/BlockViewBuilder.php#L134) invokes `hook_block_view_BASE_BLOCK_ID_alter` inside `preRender()` after `$build['content']` is built.
- **Automated `ConnectorAttachmentTest` Functional test**: Verifies import-map attachment across enabled/disabled toggles, config changes without `drush cr`, and warm-cache second page loads.

### Concerns
- **HIGH — [`SiweLoginBlock::build()`](file:///Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/siwe_login/src/Plugin/Block/SiweLoginBlock.php#L126-L141) still attaches `siwe_login/siwe_login_js` (loading `https://cdn.ethers.io/lib/ethers-5.7.2.umd.min.js`) and renders `<input type="submit" id="siwe-login-button">` without a container when `show_siwe_wallet_button` is `FALSE`**:
  - In [`SiweLoginBlock.php:126-141`](file:///Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/siwe_login/src/Plugin/Block/SiweLoginBlock.php#L126-L141), `buildLegacyButton()` returns:
    ```php
    $build['siwe_login_button'] = [
      '#type' => 'submit',
      '#value' => $this->t('Sign in with Ethereum'),
      '#id' => 'siwe-login-button',
      ...
      '#attached' => ['library' => ['siwe_login/siwe_login_js']],
    ];
    ```
  - When `siwe_login_waap` is enabled with `show_siwe_wallet_button: false` (default), `siwe_login/siwe_login_js` is still attached in `$build['content']['siwe_login_button']['#attached']['library']`, which loads `https://cdn.ethers.io/lib/ethers-5.7.2.umd.min.js` on every `/user/login` load and binds [`js/siwe-login.js:6`](file:///Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/siwe_login/js/siwe-login.js#L6) (`document.getElementById('siwe-login-button')`).
  - Furthermore, in `buildLegacyButton()`, `$build['content']` has no wrapper element around `#siwe-login-button` (unlike `buildWeb3OnboardButton()` which has `#siwe-web3onboard-container`). [19-09-PLAN.md:3271](file:///Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-09-PLAN.md#L3271) says *"once() render a single button labelled 'Sign in' into the SIWE block"* — `siwe-login-waap.js` needs a stable selector (such as `#siwe-login-button`'s parent or a wrapper added in `hook_block_view_siwe_login_block_alter`) to mount the button cleanly.
- **MEDIUM — `config:siwe_login_waap.settings` cache tag must be added in `hook_block_build_siwe_login_block_alter` (`BlockViewBuilder.php:65`) in addition to `hook_block_view_siwe_login_block_alter`**:
  - Look at [`BlockViewBuilder.php:51-65`](file:///Users/proofoftom/Code/os-decoupled/fresh3/html/core/modules/block/src/BlockViewBuilder.php#L51-L65) and [`Renderer.php:405-421`](file:///Users/proofoftom/Code/os-decoupled/fresh3/html/core/lib/Drupal/Core/Render/Renderer.php#L405-L421): `BlockViewBuilder::viewMultiple()` sets `$build[$entity_id]['#cache']['keys'] = ['entity_view', 'block', $entity->id()]` and calls `hook_block_build_siwe_login_block_alter` *before* render caching reads/writes the cached block entry. While tags added inside `preRender()` (`hook_block_view_siwe_login_block_alter`) bubble up into the cache item on a cache miss, [`BlockViewBuilder.php:64`](file:///Users/proofoftom/Code/os-decoupled/fresh3/html/core/modules/block/src/BlockViewBuilder.php#L64) explicitly designates `hook_block_build_siwe_login_block_alter` for altering cacheability metadata (`CacheableMetadata::createFromRenderArray($build)->addCacheableDependency($config)->applyTo($build)`). Adding the config dependency in `hook_block_build_siwe_login_block_alter` guarantees cache invalidation even if `enabled` toggles from `false` to `true`.
- **LOW — Duplicate `siwe_login_block` placement in `ConnectorAttachmentTest`**: [`siwe_login_install()`](file:///Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/siwe_login/siwe_login.install#L194-L273) automatically creates a `siwe_login` block when `siwe_login` is installed. If `ConnectorAttachmentTest` ([19-09-PLAN.md:3283](file:///Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-09-PLAN.md#L3283)) calls `drupalPlaceBlock('siwe_login_block')` without checking or removing the install-created block, two `siwe_login_block` blocks may render on `/user/login`.

### Suggestions
- In `siwe_login_waap_block_build_siwe_login_block_alter()`, attach `CacheableMetadata::createFromRenderArray($build)->addCacheableDependency($config)->applyTo($build)` alongside `$build['#create_placeholder'] = FALSE;`.
- In `siwe_login_waap_block_view_siwe_login_block_alter()`, when `enabled` is `TRUE` and `show_siwe_wallet_button` is `FALSE`, unset `$build['content']['siwe_login_button']['#attached']['library']` (so `cdn.ethers.io` is not loaded unnecessarily) and wrap or mark the block container with a deterministic attribute (e.g., `data-siwe-waap-container`) for `js/siwe-login-waap.js`.

### Risk Assessment
**MEDIUM** — Attaching the cache tag in `hook_block_build_siwe_login_block_alter` and suppressing the legacy `cdn.ethers.io` library when `show_siwe_wallet_button` is `FALSE` prevents both unnecessary third-party script loads and DOM/click-handler collisions.

---

## 19-10

### Summary
Plan [19-10-PLAN.md](file:///Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-10-PLAN.md) runs the manual browser UAT across all 4 WaaP login paths, captures a real WaaP-signed SIWE payload into `WaapSignatureFixtureTest`, commits any validator fixes on `1.0.x` first before merging into `waap-connector`, and returns the repo to `1.0.x`. While the branch discipline in `<action>` is well thought out, **Task 2's `<verify>` block contains two mutually contradictory `<automated>` commands** that cannot both succeed after `<action>` completes.

### Strengths
- **Validator fixes land on `1.0.x` first and merge into `waap-connector`**: [19-10-PLAN.md:3477](file:///Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-10-PLAN.md#L3477) ensures `1.0.x` remains free of `siwe_login_waap` commits while `waap-connector` receives the fix before `19-11` tags `1.0.0-beta5`.
- **Captures real WaaP signature fixture**: `WaapSignatureFixtureTest` turns live UAT output into a repeatable Kernel test.

### Concerns
- **HIGH — Task 2's `<verify>` block ([19-10-PLAN.md:3481-3486](file:///Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-10-PLAN.md#L3481-L3486)) runs `WaapSignatureFixtureTest.php` *after* `<action>` has already switched `repos/siwe_login` back to `1.0.x`**:
  - In `<action>` step 6 ([19-10-PLAN.md:3478-3479](file:///Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-10-PLAN.md#L3478-L3479)):
    *"Run `ddev exec vendor/bin/phpunit -c html/core/phpunit.xml repos/siwe_login/modules/siwe_login_waap/tests/src/Kernel/WaapSignatureFixtureTest.php` and the full `siwe_login` test group while on `waap-connector`... Then: `ddev drush pmu siwe_login_waap -y`, `git -C repos/siwe_login switch 1.0.x`, `ddev drush cr`."*
  - Then in `<verify>` ([19-10-PLAN.md:3482-3485](file:///Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-10-PLAN.md#L3482-L3485)), there are two `<automated>` commands:
    1. Line 3482: `ddev exec vendor/bin/phpunit -c html/core/phpunit.xml repos/siwe_login/modules/siwe_login_waap/tests/src/Kernel/WaapSignatureFixtureTest.php`
    2. Line 3484: `test "$(git -C repos/siwe_login branch --show-current)" = "1.0.x" && test -f .planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-WAAP-UAT.md ...`
  - Because `modules/siwe_login_waap/` only exists on `waap-connector` and **does not exist on `1.0.x`**, both `<automated>` commands cannot pass at the end of Task 2! Once `<action>` switches to `1.0.x`, running line 3482 fails with `Cannot open file "repos/siwe_login/modules/siwe_login_waap/tests/src/Kernel/WaapSignatureFixtureTest.php"`.
- **MEDIUM — `WaapSignatureFixtureTest` sets `nonce_ttl = 300` and seeds nonce at `issuedAt`, which can conflict with the fixture's own `Expiration Time`**: In [19-10-PLAN.md:3474](file:///Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-10-PLAN.md#L3474), `WaapSignatureFixtureTest` sets `nonce_ttl = 300`, seeds the nonce with `issuedAt`, and pins `TimeInterface` to `issuedAt + 5`. This works as long as the live UAT server also had `nonce_ttl >= 5` so the signed `Expiration Time` in the fixture is after `issuedAt + 5`, and `domain` / `uri` / `chain_id` in the test config match the exact values in the captured message (rather than assuming `https://` + `domain` if the captured `URI` had a path or port).

### Suggestions
- In [19-10-PLAN.md:3482](file:///Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-10-PLAN.md#L3482), either run the `WaapSignatureFixtureTest` `<automated>` command inside a `git -C repos/siwe_login switch waap-connector && ... && git -C repos/siwe_login switch 1.0.x` wrapper, or verify the fixture on `1.0.x` using the parsed `19-WAAP-UAT.md` fixture (just like `19-11` Task 3 does).
- In `WaapSignatureFixtureTest` ([19-10-PLAN.md:3474](file:///Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-10-PLAN.md#L3474)), derive `expected_uri` from the parsed `$msg->uri()` origin (`scheme://host[:port]`) rather than `'https://' . $msg->domain()`.

### Risk Assessment
**MEDIUM** — The contradictory post-task `<verify>` commands in Task 2 will cause automated verification to fail unless wrapped or adjusted.

---

## 19-11

### Summary
Plan [19-11-PLAN.md](file:///Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-11-PLAN.md) finalizes `CHANGELOG.md` for `1.0.0-beta5`, tags `1.0.0-beta5` on `1.0.x`, pushes the tag to `drupal` and `github`, verifies `waap-connector` is in sync with `1.0.0-beta5` outside `modules/siwe_login_waap` and `CHANGELOG.md`, and switches `fresh3` back from the path repository to `"drupal/siwe_login": "1.0.0-beta5"`. This new plan cleanly addresses Round 1's tag-sequencing and lockfile-verification concerns, though `19-waap-fixture-check.php` currently bypasses `SiweMessageValidator::validateMessage()`.

### Strengths
- **Pathspec-scoped branch parity check**: [19-11-PLAN.md:3711](file:///Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-11-PLAN.md#L3711) runs `git -C repos/siwe_login diff --quiet 1.0.0-beta5 waap-connector -- . ':!modules/siwe_login_waap' ':!CHANGELOG.md'`, proving every validator commit in `1.0.0-beta5` is present in `waap-connector` and no `siwe_login_waap` file leaked onto `1.0.0-beta5`.
- **Whole-object `composer.lock` diff**: [19-11-PLAN.md:3739](file:///Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-11-PLAN.md#L3739) verifies no package other than `drupal/siwe_login` changed in `composer.lock`.

### Concerns
- **MEDIUM — `19-waap-fixture-check.php` ([19-11-PLAN.md:3728-3729](file:///Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-11-PLAN.md#L3728-L3729)) only exercises `message_parser` and `signature_verifier`, bypassing `SiweMessageValidator::validateMessage()`**:
  - In [19-11-PLAN.md:3728](file:///Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-11-PLAN.md#L3728), `19-waap-fixture-check.php` calls `siwe_login.message_parser` and `siwe_login.signature_verifier->verify(...)`, but **never calls `siwe_login.message_validator->validateMessage(...)`** (or `SiweConformance::checkTimeWindow()`).
  - If a validator fix discovered during `19-10` was in `SiweMessageValidator` or `SiweConformance` (for example, URI origin parsing or timestamp fractional precision), `19-waap-fixture-check.php` would not test that code path against the installed `1.0.0-beta5` package at all.
- **LOW — Task 3 `<verify>` ([19-11-PLAN.md:3745](file:///Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-11-PLAN.md#L3745)) compares `git show HEAD~1:composer.lock` vs `HEAD:composer.lock` using bash `<(...)` process substitution**: This assumes the pin commit was just created as `HEAD` (which is true after `<action>` step 9) and requires `bash`/`zsh` for `<(...)`.

### Suggestions
- Have `19-waap-fixture-check.php` ([19-11-PLAN.md:3728](file:///Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-11-PLAN.md#L3728)) also exercise `SiweConformance::checkAddress($msg)` and `SiweConformance::checkTimeWindow($msg, $issuedAtTime->modify('+5 seconds'), 300, 5)` (or `SiweMessageValidator::validateMessage()` with a seeded nonce) in addition to `message_parser` and `signature_verifier`.

### Risk Assessment
**LOW** — The release tagging, remote verification, and `composer.lock` verification steps are solid and well-sequenced.

---

## 19-12

### Summary
Plan [19-12-PLAN.md](file:///Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-12-PLAN.md) reconciles `.planning/THREAT-MODEL.md` against the as-built state of `19-01` through `19-11`, collects Tom's sign-off on every `accept` row, and verifies that the public GitHub links in `safe_smart_accounts` and `group_treasury` READMEs resolve and match local `.planning/THREAT-MODEL.md` byte-for-byte. This directly resolves Round 1's phase-closing gate concern (`L162`, `L219` in [19-REVIEWS.md](file:///Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-REVIEWS.md)).

### Strengths
- **Byte-for-byte public URL vs local file verification**: [19-12-PLAN.md:3947](file:///Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-12-PLAN.md#L3947) fetches `raw.githubusercontent.com/ProofOfTom/opensocial-decoupled/main/.planning/THREAT-MODEL.md` and runs `cmp -s` against local `.planning/THREAT-MODEL.md`, preventing stale public links from passing via an older commit on `main`.
- **Automated test-reference existence check**: [19-12-PLAN.md:3915](file:///Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-12-PLAN.md#L3915) verifies that every `*Test` class cited in `.planning/THREAT-MODEL.md` exists on disk.

### Concerns
- **LOW — Test class regex `[A-Z][A-Za-z]+Test\b` in [19-12-PLAN.md:3915](file:///Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-12-PLAN.md#L3915) matches across the entire `.planning/THREAT-MODEL.md` file**: If prose in `.planning/THREAT-MODEL.md` mentions a generic name ending in `Test` (e.g. `KernelTest` or `FunctionalTest`) that is not a concrete test file under `repos/siwe_login`, `repos/safe_smart_accounts`, or `repos/group_treasury`, the `for t in $(grep -oE '\b[A-Z][A-Za-z]+Test\b' .planning/THREAT-MODEL.md | sort -u)` loop will fail.
- **LOW — `WaapSignatureFixtureTest` is on `waap-connector`, not `1.0.x`**: In [19-12-PLAN.md:3904, 3915](file:///Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-12-PLAN.md#L3904), Task 1 cites `WaapSignatureFixtureTest` in `.planning/THREAT-MODEL.md` and then checks `find repos/siwe_login ... -name "${t}.php"`. Because `repos/siwe_login` is on `1.0.x` (or `1.0.0-beta5`) after `19-10`/`19-11`, `WaapSignatureFixtureTest.php` (which lives only on the `waap-connector` branch under `modules/siwe_login_waap/tests/src/Kernel/WaapSignatureFixtureTest.php`) **will not be found on disk in `repos/siwe_login` on `1.0.x`**, causing the `find` check at line 3915 (`test -n "$(find repos/siwe_login ... -name "${t}.php")"`) to fail!

### Suggestions
- In [19-12-PLAN.md:3915](file:///Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-12-PLAN.md#L3915), allow the test-existence loop to also check `git -C repos/siwe_login ls-tree -r --name-only waap-connector | grep -q "/${t}.php$"` so `WaapSignatureFixtureTest` and `ConnectorAttachmentTest` (which live on `waap-connector`) pass the existence check while `repos/siwe_login` has `1.0.x` checked out.

### Risk Assessment
**LOW** — Checking `git ls-tree waap-connector` alongside the working tree in `19-12` Task 1's `<verify>` command prevents a false-negative failure on `WaapSignatureFixtureTest` and `ConnectorAttachmentTest`.

---

## Overall Phase 19 Review Summary (Round 2)

The Round 2 replanning (`19-01` through `19-12`) resolved the architectural issues from Round 1 — specifically the `PrivateTempStore` anonymous session bug (`19-04`), the fractional-second clock comparison (`19-04`), the 66-byte Loopring signature routing (`19-03` + `19-05`), the `1.0.0-beta5` tag sequencing (`19-08` → `19-10` → `19-11`), and the closing threat-model reconciliation gate (`19-12`).

Before execution, **four concrete implementation bugs** found via source verification should be corrected:
1. **`19-06` (HIGH)**: [`EmailVerificationController::confirm()`](file:///Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/siwe_login/src/Controller/EmailVerificationController.php#L130-L137) calls `determineErrorRedirect()` → [`validatePathParameters()`](file:///Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/siwe_login/src/Controller/EmailVerificationController.php#L303-L308) for all `$uid > 0` *before* reaching the `link_<hash>` check, and `validatePathParameters()` computes its HMAC over `$timestamp:$uid:$email` (without `:$address`), which will reject every `uid > 0` verification link generated by `EmailVerificationForm`.
2. **`19-04` (HIGH)**: [`js/siwe-web3onboard.js:69-93`](file:///Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/siwe_login/js/siwe-web3onboard.js#L69-L93) (`createSiweMessage`) never interpolates `Expiration Time: ${expirationTime}` into the SIWE message string, and [`js/siwe-login.js:77-78`](file:///Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/siwe_login/js/siwe-login.js#L77-L78) calls an undefined `new SiweMessage(messageParams).prepareMessage()`.
3. **`19-10` & `19-12` (HIGH/MEDIUM)**: [19-10-PLAN.md:3482-3485](file:///Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-10-PLAN.md#L3482-L3485) and [19-12-PLAN.md:3915](file:///Users/proofoftom/Code/os-decoupled/fresh3/.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-12-PLAN.md#L3915) check for `WaapSignatureFixtureTest.php` / `ConnectorAttachmentTest.php` in the working tree of `repos/siwe_login` while `repos/siwe_login` is checked out on `1.0.x` (where `modules/siwe_login_waap` does not exist).
4. **`19-01` & `19-09` (MEDIUM)**: [`EnsResolver::resolveName()`](file:///Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/siwe_login/src/Service/EnsResolver.php#L271) and [`resolveAddress()`](file:///Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/siwe_login/src/Service/EnsResolver.php#L351) cache `NULL` for 1 hour when `executeWithFailover()` returns `NULL` on missing `web3p/web3.php`; and [`SiweLoginBlock::build()`](file:///Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/siwe_login/src/Plugin/Block/SiweLoginBlock.php#L139) attaches `siwe_login/siwe_login_js` (`cdn.ethers.io`) unless unset by `siwe_login_waap` when `show_siwe_wallet_button` is `FALSE`.


---

## Consensus Summary

Two source-grounded reviewers ran (Codex and Antigravity on Gemini 4 Argon High). Both cite `file:line` evidence throughout and reviewed all 12 plans, so both carry full weight. They mostly found *different* defects, so true 2-reviewer agreement is limited; the findings below are grouped by where they converge on the same area.

**Citation caveat (Antigravity):** its citations into `19-NN-PLAN.md` use line numbers from the combined review prompt (e.g. `19-10-PLAN.md:3482`), not from the plan files themselves — locate by quoted text, not by line. Its `fresh2/.../siwe_login` citations are the 1.0.x reference at `39d0642` (correct basis). Codex's plan-line citations are file-accurate.

**Round-1 fixes:** both agree the round-1 ENS hand-off, nonce-owner, malformed-signature (Loopring), attach-hook and lock-diff revisions are substantively sound.

### Agreed Strengths
- Signed-field validation-once + single-use nonce design fixes the demonstrated replay defects (both, 19-04).
- 19-11's source-equality gate and whole-object lock diff are the right shape for release selection (both).
- 19-02's bad-hash negative control is a real SRI-enforcement test (both).
- Kernel/HTTP tests reuse Drupal core mechanisms correctly (attachment stage, BrowserKit client).

### Agreed Concerns
Areas both reviewers flagged (different mechanisms, same weak spot — highest priority):
1. **19-06 email-onboarding / verification flow (HIGH, both).** Codex: `/siwe/create-username` finalizes login from `pending_siwe_data` alone, bypassing required email verification; account-creation paths still do unlocked lookup-then-create, and two addresses linking one account take different locks. Antigravity: `EmailVerificationController::confirm()` runs `validatePathParameters()` (HMAC over `timestamp:uid:email`, no address) for every `uid > 0` link *before* the `link_<hash>` branch, so every clash-link confirmation fails; existing `@ethereum.local` users entering a new email never get it updated.
2. **19-04 session/onboarding correctness (HIGH, both).** Codex: the per-session binding covers the nonce but not `pending_siwe_data` / `verification_<hash>` / `link_<hash>`, which stay UID-keyed for authenticated users. Antigravity: making `Expiration Time` mandatory breaks browser-wallet login — `js/siwe-web3onboard.js` never emits it and `js/siwe-login.js` calls an undefined `SiweMessage`; plus `SiweNonceStore::consume()` locks on the nonce hash rather than the session slot.
3. **19-10 / 19-11 / 19-12 release & evidence gates (HIGH/MEDIUM, both).** Codex: 19-11's CI-fix loop can change 1.0.x after the fixture/equality checks and then tag immediately (HIGH). Antigravity: 19-10 Task 2 and 19-12 verify WaaP test files after `repos/siwe_login` is back on `1.0.x`, where `modules/siwe_login_waap` doesn't exist (HIGH); 19-11's drush fixture script bypasses `validateMessage()` (MEDIUM).
4. **Verify-command defects that would block correct work (MEDIUM, both).** Codex: 19-01 delta-review count check and 19-12 threat-ID ordering check reject valid output. Antigravity: 19-10 post-task verify contradictions.

### Divergent Views
Single-reviewer findings worth checking:
- Codex only: 19-10 D-13 assertion doesn't prove inbox verification is enforced (MEDIUM); 19-08 dependency-present CI may legitimately end "unavailable" (MEDIUM, open question).
- Antigravity only: EnsResolver caches `NULL` for an hour when web3p is absent (MEDIUM, 19-01); `switch-clone` version pin vs `1.0.x-dev` (MEDIUM, 19-01); bad-SRI page only corrupts the entry hash, not transitive chunks (MEDIUM, 19-02); >6-digit fractional seconds and `:60` leap seconds in `DateTimeImmutable` (MEDIUM, 19-03/19-04); trailing slash in `SERVICE_FQDN_OPENSOCIAL` breaks `expected_domain` (MEDIUM, 19-05); `SiweLoginBlock::build()` still loads legacy `cdn.ethers.io` JS when the wallet button is hidden, and a missing cache tag on the build-stage alter (HIGH/MEDIUM, 19-09); web3p ^0.3.2 may not resolve on drupal.org CI (MEDIUM, 19-08).
- Codex rated 19-05, 19-07 and 19-09 LOW risk; Antigravity found a HIGH in 19-09 (legacy JS still attached). Investigate 19-09 before trusting the LOW.
