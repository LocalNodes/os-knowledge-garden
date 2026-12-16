# Phase 19: SIWE Hardening, WaaP Login & Threat Model - Context

**Gathered:** 2026-11-03
**Status:** Ready for planning

<domain>
## Phase Boundary

A wallet login can't be replayed or moved to another site (single-use, session- and address-bound nonce; domain/URI/chainId/expiry all checked; nonce rejected before signature recovery). A member with no wallet signs in with email or social through the WaaP SDK, and the WaaP EOA's SIWE signature is verified by the same hardened siwe_login path. Smart-contract wallets fail closed. The web3 modules (siwe_login, safe_smart_accounts, group_treasury, WaaP integration) get a written STRIDE threat model.

Requirements: SIWE-01, SIWE-02, SIWE-03, SIWE-04, WAAP-01, SEC-01. Success criteria are in `.planning/workstreams/v4/ROADMAP.md` § Phase 19.

</domain>

<decisions>
## Implementation Decisions

### Code home & release flow (applies to every module Tom owns on drupal.org: siwe_login, safe_smart_accounts, group_treasury)
- **D-01:** drupal.org is the single source of truth for owned modules. Work happens in git clones of the drupal.org repos, symlinked into fresh3 through a composer path repository. The clones are never committed to fresh3. This follows Drupal community practice (path repo + git clone); git submodules and copies in `/custom` were considered and rejected because of the earlier three-copy drift problem. — **Reversibility:** costly — changes how every web3 phase (19, 22, 23+) edits and ships module code
- **D-02:** Switch modules between the released package and a git clone with the `joachim-n/drupal-project-contrib-development` composer plugin. Path-repo wiring is for development only and must not stay in committed `composer.json`/`composer.lock`.
- **D-03:** Once the siwe_login fix is on drupal.org, tag `siwe_login 1.0.0-beta5` and point fresh3's `composer.json`/`composer.lock` at it. Other sites running beta4 have the live nonce-replay bug, so the release is also the security fix for them. — **Reversibility:** one-way — a published drupal.org tag/release can't be taken back
- **D-04:** The agent pushes commits to git.drupalcode.org and tags the release **autonomously**. Tom explicitly authorized this in this discussion (2026-11-03) and declined a review checkpoint. Assumes Tom's SSH key on this machine works for git.drupalcode.org; verify before relying on it. Creating the drupal.org release node may be a web-UI step outside git; the researcher should confirm what a tag push does and doesn't publish.
- **D-05:** The pinned `spruceid/siwe` EIP-4361 vectors (`parsing_positive/negative`, `verification_positive/negative`) and all siwe_login Unit/Kernel tests, including the replay test, live **upstream in the siwe_login repo** (e.g. `tests/fixtures/spruceid/`, with the source commit SHA recorded next to the fixtures). They are not in fresh3's `localnodes_web3`.
- **D-06:** Red-run evidence: commit the failing replay test on its own first, save the PHPUnit failure output into this phase folder (`.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/`), then commit the fix. The git history order is the proof.

### WaaP connector & SDK
- **D-07:** The WaaP connector is a Drupal submodule inside the siwe_login project: `siwe_login/modules/siwe_login_waap` on drupal.org. It's a JS connector plus a library and settings. WaaP's EOA signs the standard SIWE message and siwe_login's existing hardened endpoint verifies it, so there is **no PHP authentication path of its own**. (Tom leaned this way and left the choice to Claude; Claude confirmed it over rebuilding the sandbox, because fixing or retiring the sandbox is WAAP-F2, which is deferred.)
- **D-08:** The sandbox `waap_login` module (drupal.org sandbox `proofoftom/3565239`) is not used, enabled, or modified in this phase. Its address-only `authenticate()` is a finding for the threat model, not code to reuse.
- **D-09:** Load the WaaP SDK the way drupal.org best practice prescribes for contrib projects. drupal.org's third-party-library policy generally forbids committing third-party JS into project repos, so the default is a Drupal **external library pinned to an exact SDK version with an SRI `integrity` hash and `crossorigin`**. The researcher confirms WaaP's license and distribution (CDN availability, npm package) and whether composer asset-packagist/npm-asset fits better. If best practice doesn't settle it, Claude decides. Use WaaP's **sandbox environment** for this phase (ROADMAP success criterion 5).

### WaaP sign-in UX & accounts
- **D-10:** The login page has one "Sign in" button that opens WaaP's modal (email, social and connect-wallet). One path for everyone, and no crypto jargon for non-crypto members. The researcher confirms the WaaP modal can offer injected/external wallets. If it can't, keep the existing SIWE wallet button beside it.
- **D-11:** Accounts are keyed by the SIWE-verified address. The browser's claim about the email WaaP verified is never trusted on its own.
- **D-12:** Email clash (Drupal enforces unique emails): if a new WaaP address arrives with an email an existing account already uses, siwe_login sends its verification email to that address, and only after the link is clicked (proving inbox ownership) is the address attached to the existing account. No auto-linking without that proof.
- **D-13:** WaaP logins go through siwe_login's existing `require_email_verification` setting exactly like any SIWE login. There is no WaaP-specific skip.

### Threat model (SEC-01)
- **D-14:** `THREAT-MODEL.md` lives in fresh3 `.planning/` (per SEC-01) and covers siwe_login, safe_smart_accounts, group_treasury and the WaaP integration (assets, trust boundaries, entry points, STRIDE threats, mitigation or accepted risk). It includes the sandbox `waap_login` finding, the TEE-held key, and the CDN-loaded SDK needing SRI.
- **D-15:** Each accepted risk records **"Accepted by: Tom Cox, YYYY-MM-DD"** plus a one-line reason.
- **D-16:** Each drupal.org module README (siwe_login, safe_smart_accounts, group_treasury) gets a short "Security" section that summarizes that module's threats and mitigations and links to THREAT-MODEL.md at its public GitHub URL. The repo `github.com/LocalNodes/os-knowledge-garden` is PUBLIC (verified 2026-11-03), e.g. `https://github.com/LocalNodes/os-knowledge-garden/blob/main/.planning/...`.
- **D-17:** safe_smart_accounts stores Safe signatures without verifying them server-side. Record this as an **accepted risk, to be revisited in the Safe phases**: it's a non-custodial UI and the Safe contract rejects bad signatures on-chain. No mitigation is built in Phase 19.

### Post-research decisions (Tom, 2026-11-03, after 19-RESEARCH.md)
- **D-18:** beta5 is built from the **1.0.x mainline**, not from a hotfix branch off beta4. Tom: choose whatever sets the project up best going forward. No sites outside LocalNodes' own run beta4, so there's no need for a minimal hotfix release for others. Consequences: first make 1.0.x work in fresh3 without `web3p/web3.php`, by making `EnsResolver` lazy or optional so the eager `new Web3()` can't crash login. Then review the ~1,200 lines 1.0.x carries beyond beta4. Only then write the D-06 red replay test against 1.0.x, so it fails on the replay assertion, not on a class-not-found error. Tag `1.0.0-beta5` from 1.0.x and push only that tag (never `--tags`). — **Reversibility:** one-way (published tag)
- **D-19:** WaaP licence: build and test `siwe_login_waap` in this phase, but **hold its release**. `1.0.0-beta5` ships the SIWE hardening without the WaaP submodule. Tom asks human.tech for an explicit GPL-compatible licence, and the submodule is pushed to drupal.org only once that's cleared. The submodule's code is committed on a local, unpushed branch (or otherwise kept out of the beta5 tag) until then. THREAT-MODEL.md records the unlicensed-SDK status.
  - **D-19 revised (Tom, 2026-11-06):** the licence no longer holds the release. drupal.org's third-party library policy asks modules not to bundle libraries, and `siwe_login_waap` bundles nothing: it loads `@human.tech/waap-sdk` 2.4.2 (plus ethers and eventemitter3) from jsDelivr through an SRI import map, so every file on drupal.org is our GPL code. The README states that the SDK is human.tech's code under human.tech's terms and that its npm licence field is empty. Tom sent human.tech a Telegram message on 2026-11-06 asking them to add a licence (MIT or Apache-2.0); a reply is nice to have, not a gate. Publishing the submodule in a siwe_login release still needs Tom's go, like any drupal.org push. The branch is backed up at github.com/LocalNodes/siwe-login-waap (private).
- **D-20:** The single WaaP "Sign in" modal **also offers external/injected wallets** (D-10's preferred path). Tom creates a WalletConnect/Reown Cloud project ID by hand, which is a human-action checkpoint. It's wired in as `siwe_login_waap` config with a per-instance settings.php/env override. It's never hardcoded in committed code.
- **D-21:** Stray `1.0.0` remote tag: **Tom deletes it manually**. That's a human-action checkpoint before the beta5 release node is created. The agent never deletes remote tags. The release-node checkpoint still tells Tom to select `1.0.0-beta5`.

### Carried forward (already decided, not re-asked)
- Smart-contract wallet (EIP-1271) login is fenced: EOA-only, fails closed with a clear "not yet supported" message (v3.0 decision; SIWE-03).
- Signing keys never touch PHP; the browser signs, and PHP verifies and reads chain state.
- TDD: failing-then-passing tests are woven into the work (TEST-01). The PHPUnit 9.6 + vitest harness exists since Phase 18.
- Nonce storage is `PrivateTempStore`, per SIWE-01 and drupal-skills guidance.
- Members never pay gas (no gas in any Phase 19 flow; login is signature-only).

### Claude's Discretion
- Connector placement detail (D-07), confirmed by Claude at Tom's invitation.
- SDK loading mechanism if drupal.org policy and WaaP's distribution don't settle it (D-09).
- How expected URI and chainId are configured per instance (likely alongside the existing `expected_domain` / env-driven SIWE domain in settings.php).
- How smart-contract wallets are detected (e.g. `eth_getCode` over the configured RPC), and the fail-closed message when RPC is unavailable.
- Plan and wave breakdown, and the order of tasks across the drupal.org clone and fresh3.

</decisions>

<canonical_refs>
## Canonical References

**Downstream agents MUST read these before planning or implementing.**

### Phase scope
- `.planning/workstreams/v4/ROADMAP.md` § Phase 19: goal, 6 success criteria, depends on Phase 18 harness
- `.planning/workstreams/v4/REQUIREMENTS.md`: SIWE-01..04, WAAP-01, SEC-01 (Phase 19); WAAP-F1/F2/F3, GAS-01 (out of scope, context only)
- `.planning/workstreams/v4/STATE.md` § Decisions: v3.0 roadmap-level web3 decisions (EOA-only, keys never in PHP, TDD) and the Phase 18 DEPS-02 `replace:{web3p/web3.php:*}` note (beta5 may affect it)

### Prior phase (test harness)
- `.planning/milestones/v3.0-phases/18-dependency-hygiene-consolidation/18-03-SUMMARY.md`: PHPUnit 9.6.34 + vitest 3.2.4 harness; `html/core/phpunit.xml` is gitignored/env-local; the smoke test is in `html/modules/custom/localnodes_platform/modules/localnodes_web3/tests`
- `.planning/milestones/v3.0-phases/18-dependency-hygiene-consolidation/18-RESEARCH.md`: composer-lock drift pitfalls (ai_agents → drupal/ai ^1.4.0; use scoped/grafted lock updates, never a full re-resolution)

### Owned-module dev workflow (user asked to follow Drupal best practice)
- https://drupalize.me/blog/using-composer-path-repositories-handle-module-dependencies-during-development: path repositories for module dev
- https://www.drupaleasy.com/node/1147: cloning and working on contrib projects
- https://packagist.org/packages/joachim-n/drupal-project-contrib-development: the plugin chosen in D-02

### Standards & guidance
- EIP-4361 (Sign-In with Ethereum) and the `spruceid/siwe` repo test vectors (pin a commit SHA)
- `~/Code/drupal-skills` (`proofoftom/drupal-skills`): Drupal best-practice and TDD skills; prescribes PrivateTempStore for per-user SIWE nonces
- drupal.org third-party libraries / packaging policy (governs D-09)

### Current code (read-only reference; gitignored composer install of beta4)
- `html/modules/contrib/siwe_login/src/Service/SiweMessageValidator.php`: `validateMessage()` order, `validateNonce()` (existence-only cache check), `validateDomain()`, parser
- `html/modules/contrib/siwe_login/src/Controller/SiweAuthController.php`: `getNonce()` stores `siwe_nonce_lookup:{nonce}` in cache with `nonce_ttl`
- `html/modules/contrib/siwe_login/config/install/siwe_login.settings.yml`: `nonce_ttl`, `message_ttl`, `require_email_verification`, `ethereum_provider_url`, etc.

### Memory notes (project history)
- Sandbox `waap_login` finding: `WaapAuthService::authenticate()` logs in or creates a user from a client-supplied address, with no signature or nonce; MD5 in email verification; optional CSRF

</canonical_refs>

<code_context>
## Existing Code Insights

### Reusable Assets
- siwe_login secp256k1 signature recovery (`verifySignature()`): cryptographically correct; keep it, don't rewrite it.
- siwe_login email-verification flow (`EmailVerificationForm`/`EmailVerificationController`, `siwe:email-verification-url` token): reuse for D-12/D-13.
- siwe_login JS (`js/siwe-login.js`, `siwe-web3onboard.js`, `siwe-browser-wrapper.js`): existing message-building and sign flow that the WaaP connector can mirror or hook into.
- `localnodes_web3` wrapper (`html/modules/custom/localnodes_platform/modules/localnodes_web3`, tracked): enables the web3 stack when `WEB3_ENABLED=true`; it would also enable `siwe_login_waap`.

### Established Patterns
- Current gaps (beta4): the nonce is only checked for existence in cache; it is never consumed and isn't bound to session or address. `validateMessage()` verifies the signature **before** the nonce, while SIWE-01 requires rejection before signature recovery. URI and chainId are parsed but never validated against expected values. The domain is checked against comma-separated `expected_domain`.
- Config lives in module `config/install`; per-instance runtime values come from settings.php `getenv()` overrides (SIWE domain, `ETHEREUM_PROVIDER_URL`). No `config:set` in the entrypoint, no `hook_update_N` (CLAUDE.md).
- `html/modules/contrib/` is gitignored. Plans must never point edits there (tracked-source rule); edits go into the drupal.org clone (D-01).

### Integration Points
- fresh3 `composer.json` requires `drupal/siwe_login ^1.0`; it moves to beta5 (D-03). Watch the `replace:{web3p/web3.php:*}` directive and the lock-graft pitfalls.
- The Docker image and CI (`ghcr.io/localnodes/os-knowledge-garden`) install modules via composer, so the beta5 pin flows to all instances with no CI change.

</code_context>

<specifics>
## Specific Ideas

- Tom's framing: all three web3 modules are his drupal.org projects that started as custom modules. He wants a workflow where development feels local but releases go to drupal.org, done the Drupal-best-practice way.
- Audience: community organizers and members, not crypto natives. That's why one "Sign in" button and no wallet jargon.

</specifics>

<deferred>
## Deferred Ideas

- WAAP-F2: fix or retire the sandbox `waap_login` module (address-only login, MD5, optional CSRF).
- Moving safe_smart_accounts and group_treasury development onto the same path-repo workflow happens in their own phases (22/23); D-01 applies to them when they're touched.
- Server-side verification of Safe signatures: revisit in the Safe phases (D-17).

</deferred>

---

*Phase: 19-siwe-hardening-waap-login-threat-model*
*Context gathered: 2026-11-03*
