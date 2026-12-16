# Phase 19: SIWE Hardening, WaaP Login & Threat Model - Research

**Researched:** 2026-11-03
**Domain:** EIP-4361 (SIWE) server-side verification in a Drupal 10 contrib module; drupal.org maintainer release flow; WaaP (human.tech) browser SDK as an EIP-1193 connector; STRIDE threat modelling
**Confidence:** MEDIUM (code-level findings HIGH; WaaP SDK behaviour MEDIUM; WaaP licensing, injected-wallet behaviour and the `/evm` login modal LOW/open)

<user_constraints>
## User Constraints (from CONTEXT.md)

### Locked Decisions

#### Code home & release flow (applies to every module Tom owns on drupal.org: siwe_login, safe_smart_accounts, group_treasury)
- **D-01:** drupal.org is the single source of truth for owned modules. Work happens in git clones of the drupal.org repos, symlinked into fresh3 through a composer path repository. The clones are never committed to fresh3. This follows Drupal community practice (path repo + git clone); git submodules and copies in `/custom` were considered and rejected because of the earlier three-copy drift problem. — **Reversibility:** costly — changes how every web3 phase (19, 22, 23+) edits and ships module code
- **D-02:** Switch modules between the released package and a git clone with the `joachim-n/drupal-project-contrib-development` composer plugin. Path-repo wiring is for development only and must not stay in committed `composer.json`/`composer.lock`.
- **D-03:** Once the siwe_login fix is on drupal.org, tag `siwe_login 1.0.0-beta5` and point fresh3's `composer.json`/`composer.lock` at it. Other sites running beta4 have the live nonce-replay bug, so the release is also the security fix for them. — **Reversibility:** one-way — a published drupal.org tag/release can't be taken back
- **D-04:** The agent pushes commits to git.drupalcode.org and tags the release **autonomously**. Tom explicitly authorized this in this discussion (2026-11-03) and declined a review checkpoint. Assumes Tom's SSH key on this machine works for git.drupalcode.org; verify before relying on it. Creating the drupal.org release node may be a web-UI step outside git; the researcher should confirm what a tag push does and doesn't publish.
- **D-05:** The pinned `spruceid/siwe` EIP-4361 vectors (`parsing_positive/negative`, `verification_positive/negative`) and all siwe_login Unit/Kernel tests, including the replay test, live **upstream in the siwe_login repo** (e.g. `tests/fixtures/spruceid/`, with the source commit SHA recorded next to the fixtures). They are not in fresh3's `localnodes_web3`.
- **D-06:** Red-run evidence: commit the failing replay test on its own first, save the PHPUnit failure output into this phase folder (`.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/`), then commit the fix. The git history order is the proof.

#### WaaP connector & SDK
- **D-07:** The WaaP connector is a Drupal submodule inside the siwe_login project: `siwe_login/modules/siwe_login_waap` on drupal.org. It's a JS connector plus a library and settings. WaaP's EOA signs the standard SIWE message and siwe_login's existing hardened endpoint verifies it, so there is **no PHP authentication path of its own**. (Tom leaned this way and left the choice to Claude; Claude confirmed it over rebuilding the sandbox, because fixing or retiring the sandbox is WAAP-F2, which is deferred.)
- **D-08:** The sandbox `waap_login` module (drupal.org sandbox `proofoftom/3565239`) is not used, enabled, or modified in this phase. Its address-only `authenticate()` is a finding for the threat model, not code to reuse.
- **D-09:** Load the WaaP SDK the way drupal.org best practice prescribes for contrib projects. drupal.org's third-party-library policy generally forbids committing third-party JS into project repos, so the default is a Drupal **external library pinned to an exact SDK version with an SRI `integrity` hash and `crossorigin`**. The researcher confirms WaaP's license and distribution (CDN availability, npm package) and whether composer asset-packagist/npm-asset fits better. If best practice doesn't settle it, Claude decides. Use WaaP's **sandbox environment** for this phase (ROADMAP success criterion 5).

#### WaaP sign-in UX & accounts
- **D-10:** The login page has one "Sign in" button that opens WaaP's modal (email, social and connect-wallet). One path for everyone, and no crypto jargon for non-crypto members. The researcher confirms the WaaP modal can offer injected/external wallets. If it can't, keep the existing SIWE wallet button beside it.
- **D-11:** Accounts are keyed by the SIWE-verified address. The browser's claim about the email WaaP verified is never trusted on its own.
- **D-12:** Email clash (Drupal enforces unique emails): if a new WaaP address arrives with an email an existing account already uses, siwe_login sends its verification email to that address, and only after the link is clicked (proving inbox ownership) is the address attached to the existing account. No auto-linking without that proof.
- **D-13:** WaaP logins go through siwe_login's existing `require_email_verification` setting exactly like any SIWE login. There is no WaaP-specific skip.

#### Threat model (SEC-01)
- **D-14:** `THREAT-MODEL.md` lives in fresh3 `.planning/` (per SEC-01) and covers siwe_login, safe_smart_accounts, group_treasury and the WaaP integration (assets, trust boundaries, entry points, STRIDE threats, mitigation or accepted risk). It includes the sandbox `waap_login` finding, the TEE-held key, and the CDN-loaded SDK needing SRI.
- **D-15:** Each accepted risk records **"Accepted by: Tom Cox, YYYY-MM-DD"** plus a one-line reason.
- **D-16:** Each drupal.org module README (siwe_login, safe_smart_accounts, group_treasury) gets a short "Security" section that summarizes that module's threats and mitigations and links to THREAT-MODEL.md at its public GitHub URL. The repo `github.com/LocalNodes/os-knowledge-garden` is PUBLIC (verified 2026-11-03), e.g. `https://github.com/LocalNodes/os-knowledge-garden/blob/main/.planning/...`.
- **D-17:** safe_smart_accounts stores Safe signatures without verifying them server-side. Record this as an **accepted risk, to be revisited in the Safe phases**: it's a non-custodial UI and the Safe contract rejects bad signatures on-chain. No mitigation is built in Phase 19.

#### Carried forward (already decided, not re-asked)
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

### Deferred Ideas (OUT OF SCOPE)
- WAAP-F2: fix or retire the sandbox `waap_login` module (address-only login, MD5, optional CSRF).
- Moving safe_smart_accounts and group_treasury development onto the same path-repo workflow happens in their own phases (22/23); D-01 applies to them when they're touched.
- Server-side verification of Safe signatures: revisit in the Safe phases (D-17).
</user_constraints>

<phase_requirements>
## Phase Requirements

| ID | Description | Research Support |
|----|-------------|------------------|
| SIWE-01 | Nonce single-use, bound to requesting session and address (PrivateTempStore); reuse/replay rejected before signature recovery | §Critical Findings F1/F2 (nonce never consumed; client JSON overrides the signed nonce); §Pattern 2 (session+address-bound nonce record with own TTL, lock-guarded consume, consume before ecrecover); §Pitfall 1 (double validation) |
| SIWE-02 | Login accepted only when signed domain, URI, chainId and expiry all match server expectations | §F2 (client-supplied `domain`/`issuedAt`/`expirationTime` override the signed values); §Pattern 3 (validate only parsed fields; config `expected_domain` + new `expected_uri` + `chain_id`; expiry policy); §Pitfall 4 (strtotime rollover) |
| SIWE-03 | EOA login works; smart-contract wallet rejected with clear "not yet supported", fail closed | §Pattern 4 (ecrecover first; on mismatch, `eth_getCode` via Drupal `http_client` only to choose the message; RPC-down → fail closed with combined message); eip1271.json vectors (argent, loopring) as fixtures |
| SIWE-04 | Pinned spruceid vectors pass; replay test committed before fix fails then passes | §Spruceid vectors (SHA `911f6f2c…`, 19/29/4/10 cases, measured: beta4 parser wrongly ACCEPTS 24/29 negative vectors); §Pattern 1 (parser/serializer/verifier split with injectable clock); §Release & red-run sequencing |
| WAAP-01 | No-wallet member logs in with email/social via WaaP SDK; WaaP EOA's SIWE signature verified by hardened siwe_login; sandbox address-only path not used | §WaaP SDK facts (no API key for email/social; `environment:'staging'`; `walletConnectProjectId` needed for external wallets); §Pattern 5 (connector = EIP-1193 signer feeding the same `/siwe/nonce` → `/siwe/verify`); §Pattern 6 (import-map + SRI loader); §Pattern 7 (D-12 link-after-proof); bare-address negative test |
| SEC-01 | Written STRIDE threat model of siwe_login, safe_smart_accounts, group_treasury, WaaP integration incl. sandbox finding; in `.planning/`, linked from each module README | §Threat Model Inputs (assets, boundaries, entry points, pre-identified threats incl. supply-chain items already in beta4, sandbox NXDOMAIN SDK URL, TEE custody, RPC dependency) |
</phase_requirements>

## Project Constraints (from CLAUDE.md)

Directives the planner must honour (project `CLAUDE.md` + user global instructions):

- **Distribution, not live sites:** module `config/install` / `config/optional` are the source of truth. **No `hook_update_N()`** for config changes. Install-time config goes in a module `hook_install()` (e.g. `localnodes_platform_install()` / `localnodes_web3_install()`).
- **Never** add `drush config:set` hacks to `docker/entrypoint.sh`; **never** run `drush deploy` / `config:import` (no `config/sync` exists).
- Per-instance runtime values come from `settings.php` `$config[...]` overrides driven by `getenv()` (that is how `expected_domain` and `ethereum_provider_url` already work). New per-instance SIWE values (expected URI, chainId, WaaP environment) follow the same pattern.
- `html/modules/contrib/` is gitignored; edits **must** go to the drupal.org clone (D-01), never to `html/modules/contrib/siwe_login` as a copy.
- Web3 is opt-in (`WEB3_ENABLED=true` enables `localnodes_web3`); `localnodes_web3` is the tracked wrapper that would also enable `siwe_login_waap`.
- Members never pay gas (memory `no-user-gas`): login stays signature-only.
- Machine is an 8 GB Mac running two DDEV projects by design; avoid starting heavy processes that aren't needed; judge sluggishness by load average.
- Library docs: use `ctx7` (Context7) before web search for library questions (done for WaaP; result used below).
- No CodeGraph index in this repo (`.codegraph/` absent) — skip CodeGraph.

## Summary

The beta4 `siwe_login` replay bug is worse than "nonce not consumed". Two independent flaws stack: (1) `validateNonce()` only checks that `siwe_nonce_lookup:{nonce}` exists in cache and never deletes it, and (2) `validateMessage()` merges the **client-supplied JSON on top of the parsed, signed message** (`array_merge($parsed_message, $message_data)`), so the `nonce`, `domain`, `issuedAt` and `expirationTime` that get validated are whatever the attacker POSTs, not what was signed. A signature captured on *another* site (phishing domain) can be replayed against this site by POSTing `"domain": "<this site>"` beside it. The fix is therefore a validator restructure (validate only parsed fields, strict EIP-4361 parser, session+address-bound single-use nonce consumed before ecrecover), not a one-line delete. A read-only probe this session ran beta4's parser against the pinned spruceid vectors: it wrongly **accepts 24 of 29** `parsing_negative` cases (out-of-order fields, non-EIP-55 address, `version: 2`, 7-char nonce, non-ISO dates, bad URIs) and misparses the scheme-prefixed domain. The vectors effectively specify a new strict parser.

The release path has a trap. drupal.org's `1.0.x` branch (`39d0642`) is ~1,200 lines ahead of the `1.0.0-beta4` tag. On 1.0.x, `SiweMessageValidator` gets an `EnsResolver` injected whose **constructor eagerly does `new Web3(...)`**, and fresh3 `replace`s `web3p/web3.php` (not installed). Tagging beta5 from 1.0.x HEAD would make the validator service uninstantiable in fresh3 (class-not-found on every login), and the D-06 red run would fail for the wrong reason. Recommendation: cut beta5 from a **hotfix line based on the `1.0.0-beta4` tag**, push only the tag and then merge the fix into `1.0.x`. A tag push publishes nothing by itself. A release needs the "Add new release" web form, and this repo proves it: a stray `1.0.0` git tag exists on drupal.org (pointing at pre-beta4 code) but packages.drupal.org lists only beta1–beta4. So D-04's autonomy covers push and tag. The release node is a Tom-in-browser step.

WaaP needs no account, API key or allow-listed domain for email/social login. `initWaaP({ environment: 'staging' })` targets `https://staging.waap.xyz`, and the only key in the SDK is WalletConnect's `projectId`, required when the `wallet` (external wallets) method is enabled. Two things are not settled by best practice and need Tom: the SDK has **no declared license** (npm `license` empty; source repo `holonym-foundation/silk` is private), which collides with drupal.org's bridge-module rule; and the SDK ships **no prebuilt browser bundle** (bare `ethers` and `events` imports), while jsDelivr's on-the-fly `+esm` bundle explicitly says not to use SRI. The workable D-09 mechanism is an inline **import map with an `integrity` block** over the static, content-hashed `dist/*.mjs` files plus pinned static `ethers` and `eventemitter3` ESM builds. The real email/OTP login can't be automated (OTP inside WaaP's iframe), so criterion 5's positive path is a manual staging UAT, plus automated negative and fixture tests.

**Primary recommendation:** Work in `fresh3/repos/siwe_login` (joachim-n plugin clone, SSH push URL), on a hotfix branch off `1.0.0-beta4`. Commit the replay test red first, then rebuild validation as parse → policy checks on signed fields → atomic nonce consume → ecrecover, with spruceid vectors as the spec. Ship `siwe_login_waap` as a thin EIP-1193 signer loaded via an SRI'd import map. Tag `1.0.0-beta5`; Tom creates the release node; then pin fresh3 with a scoped, verified lock update.

## Critical Findings (read before planning)

| # | Finding | Evidence | Impact on plan |
|---|---------|----------|----------------|
| F1 | Nonce is never consumed and never bound to session/address | `SiweAuthController.php:80` `$this->cache->set('siwe_nonce_lookup:' . $nonce, TRUE, time() + $ttl);` and `SiweMessageValidator.php:263-268` `$nonce_key = 'siwe_nonce_lookup:' . $nonce; $cached_client = $this->cache->get($nonce_key); if (!$cached_client) { throw new InvalidSiweMessageException('Invalid or expired nonce'); }` [VERIFIED: html/modules/contrib/siwe_login (beta4), Read this session] | Replay within `nonce_ttl` (300 s). This is the red test |
| F2 | Client JSON overrides signed fields before validation | `SiweMessageValidator.php:108-111` `$parsed_message = $this->parseSiweMessage($message_data['message']); ... $message_data = array_merge($parsed_message, $message_data);` [VERIFIED: Read this session]. The JS POSTs `message, signature, address, nonce` (`js/siwe-login.js:85-96`) | Attacker supplies `nonce`/`domain`/`issuedAt`/`expirationTime` keys → cross-site replay and expiry bypass. The fix must validate **only parsed values**; the red test should cover this too |
| F3 | Signature is verified **before** nonce (order 116-127: `verifySignature` → `validateTimestamps` → `validateNonce` → `validateDomain`) | `SiweMessageValidator.php:116-130` [VERIFIED: Read this session] | SIWE-01 requires reject-before-recovery: reorder |
| F4 | `validateMessage()` runs twice per login: controller `SiweAuthController.php:111` then `SiweAuthService::authenticate()` at `SiweAuthService.php:98` `$is_valid = $this->messageValidator->validateMessage($data);` [VERIFIED: Read this session] | With a single-use nonce the second call fails → every login breaks. Validate once and pass verified claims down |
| F5 | beta4 parser accepts 24/29 spruceid negative vectors; misses scheme; `strtotime` rolls `2022-02-31` to 3 March; `v` < 27 rejected (vector "recovery byte starting at 0" fails) | Probe run this session (scratchpad script, beta4 code, vectors @ `911f6f2c`) output: `parsing_negative: 29 cases, ACCEPTED (should reject) ...: 24`; `verifySignature()` `$recid = $v - 27; if ($recid < 0 ...) throw` (`SiweMessageValidator.php:195-198`) | New strict parser + date validation + `v` normalisation (0/1 → 27/28) |
| F6 | 1.0.x HEAD is unsafe to tag for fresh3 | `git log 1.0.0-beta4..origin/1.0.x` = 9 commits, `+1223/-122` across 17 files (fresh2 clone; `git ls-remote` confirms `refs/heads/1.0.x` = `39d0642`). 1.0.x `EnsResolver::__construct()` calls `$this->initializeWeb3()` → `new Web3(...)`; validator constructor takes `EnsResolver`. fresh3: `"replace": { "web3p/web3.php": "*" }` (`composer.json:32-34`, Read) and `vendor/web3p` absent | Hotfix off `1.0.0-beta4`; merge into 1.0.x afterwards (see Open Q1) |
| F7 | Tag push ≠ release | `git ls-remote` shows `refs/tags/1.0.0` → `cc9de18` (2025-11-22, ancestor of beta4) while packages.drupal.org p2 lists only `1.0.0-beta4/3/2/1` and `dev-1.0.x`; drupal.org docs: "Creating an official release is a two step process: 1. Create a Git tag 2. Publish the release, from the tag, using the web interface" [CITED: drupal.org/docs/develop/git/git-for-drupal-project-maintainers/creating-a-project-release] | Release node = human checkpoint (Tom's drupal.org login). The stray `1.0.0` tag is a hazard (Open Q4) |
| F8 | SSH to drupal.org works | `ssh -T git@git.drupal.org` → `Welcome to GitLab, @proofoftom!`; `git ls-remote git@git.drupal.org:project/siwe_login.git` returned refs (read-only probes only) | D-04's assumption holds for auth. Push *permission* not exercised (Tom tagged beta4 himself, so expected) [ASSUMED for push] |
| F9 | WaaP SDK has no declared license and no browser bundle | `npm view @human.tech/waap-sdk license` → `""`; `gh api repos/holonym-foundation/silk` → 404; dist has bare `import{getAddress}from"ethers"` and `import{EventEmitter}from"events"`; jsDelivr `+esm` header: "Do NOT use SRI with dynamically generated files!" | D-09 needs import-map SRI (Pattern 6). Licence = human decision before publishing `siwe_login_waap` to drupal.org (Open Q2) |
| F10 | Sandbox `waap_login` loads its SDK from `https://cdn.wallet.human.tech/sdk/v1/waap-sdk.min.js`, which is **NXDOMAIN** | `host cdn.wallet.human.tech` → NXDOMAIN (this session); `js/waap-init.js:101` in a read-only scratch clone | Threat-model entry: the sandbox is non-functional as well as insecure (address-only `authenticate()`, `md5()` in `EmailVerificationForm.php:376`) |

## Architectural Responsibility Map

| Capability | Primary Tier | Secondary Tier | Rationale |
|------------|-------------|----------------|-----------|
| Nonce issue + binding (session, address, TTL) | API / Backend (siwe_login controller + PrivateTempStore) | Database (key_value_expire) | Server must own freshness; the client only echoes it inside the signed text |
| SIWE message construction | Browser (siwe_login JS / siwe_login_waap JS) | API (nonce endpoint supplies domain/uri/chainId/expiry) | Wallet signs in the browser; keys never touch PHP |
| Signing | Browser wallet (injected EOA or WaaP TEE/2PC) | — | Hard rule: signing keys never in PHP |
| Parse + verify (EIP-4361, EIP-191 ecrecover) | API / Backend (siwe_login services) | — | Only trustworthy place; validates the signed bytes only |
| Smart-contract-wallet detection | API / Backend (`http_client` JSON-RPC `eth_getCode`) | External RPC (Pocket) | Server reads chain state; used only to word the rejection |
| Account resolution / email-clash linking | API / Backend (EthereumUserManager, email verification flow) | Email (Resend SMTP) | Address is the key (D-11); inbox proof via signed link (D-12) |
| WaaP SDK loading + integrity | Browser (import map with `integrity`) | CDN (jsDelivr static files) | SRI is enforced by the browser; Drupal only emits the map |
| Threat model | Docs (fresh3 `.planning/THREAT-MODEL.md`) | drupal.org READMEs (links) | SEC-01 location is fixed |

## Standard Stack

### Core (already present, no install)
| Library | Version | Purpose | Why Standard |
|---------|---------|---------|--------------|
| `simplito/elliptic-php` | 1.0.12 (installed; `vendor/composer/installed.json`) | secp256k1 recover (prod) and **sign** (tests: `EC::sign($hash, $priv, ['canonical' => true])` returns `r`, `s`, `recoveryParam`) | Already the siwe_login dependency; keeps tests self-contained, so no external signer is needed [VERIFIED: vendor/simplito/elliptic-php/lib/EC.php:92-93 `public function sign($msg, #[\SensitiveParameter] $key, $enc = null, $options = null)`, :133 `$canonical = isset($options["canonical"]) ? $options["canonical"] : false;`, :175-179 `return new Signature(array("r" => $r, "s" => $s, "recoveryParam" => $recoveryParam));` — Read this session] |
| `kornrunner/keccak` | ^1.0 (installed) | Keccak-256 for EIP-191 hash, EIP-55 checksum | Existing dependency |
| Drupal core `tempstore.private` | core 10.6.3 | Nonce record store (per session/uid) | Locked by SIWE-01 + drupal-skills (`drupal-config-storage` SKILL: "PrivateTempStore for per-user") |
| Drupal core `lock` service | core | Make get→check→delete of the nonce atomic | PrivateTempStore `get()` takes no lock; two parallel POSTs could both pass |
| Drupal core `http_client` (Guzzle) | core | JSON-RPC `eth_getCode` for SIWE-03 | Avoids `web3p/web3.php` (replaced/absent in fresh3); Guzzle `MockHandler` makes it unit-testable |
| PHPUnit | 9.6.34 (Phase 18) | Unit/Kernel/Functional tests | Matches core 10.6.3 test base classes |
| spruceid/siwe test vectors | commit `911f6f2c73ef24deac73fec2f6b84930721d2fb4` (2025-05-30, `main` HEAD) | Conformance fixtures | Reference SIWE implementation; dual-licensed — files `LICENSE-APACHE` + `LICENSE-MIT` at repo root [VERIFIED: gh api tree this session] |

### Supporting (browser, loaded from CDN; not installed in any repo)
| Library | Version | Purpose | When to Use |
|---------|---------|---------|-------------|
| `@human.tech/waap-sdk` | **2.4.2** (npm `latest`, 2026-10-14) — subpath `/evm` | `initWaaP()` → EIP-1193 provider; email/social/wallet modal | siwe_login_waap only. [WARNING: flagged as suspicious — verify before using.] (gate verdict SUS: too-new) |
| `ethers` | **6.16.0** static `dist/ethers.min.js` (ESM, no imports) | Satisfies SDK's `import{getAddress}from"ethers"`; also replace siwe_login's floating `ethers@6` UMD with pinned `6.16.0/dist/ethers.umd.min.js` + SRI | Both the import map and siwe_login's existing library |
| `eventemitter3` | **5.0.1** static `dist/eventemitter3.esm.min.js` (exports `{EventEmitter, default}`, no imports) | Satisfies SDK's `import{EventEmitter}from"events"` (SDK uses `on/once/emit/removeAllListeners`) | Import map only [ASSUMED: API-compatible enough for the SDK's usage; verify in UAT] |

### Dev tooling
| Tool | Version | Purpose | Notes |
|------|---------|---------|-------|
| `joachim-n/drupal-project-contrib-development` | `dev-main` only (no tagged releases; packagist p2 `packages: []`, `~dev` lists `dev-main` 2026-06-02 ref `22230d9e`) | `composer drupal-contrib:switch-clone siwe_login` / `switch-package` | Locked by D-02. Install **globally** so fresh3's committed `require-dev`/lock stay untouched (see Pattern 0) |
| `@human.tech/waap-cli` | 2.2.0 (docs) | Optional: headless `waap-cli signup/login/sign-message` to produce a real WaaP-EOA SIWE signature fixture | [WARNING: flagged as suspicious — verify before using.] Optional; the UAT capture works as an alternative |

### Alternatives Considered
| Instead of | Could Use | Tradeoff |
|------------|-----------|----------|
| Import map + SRI over jsDelivr static files | jsDelivr `/npm/@human.tech/waap-sdk@2.4.2/evm/+esm` | One URL, but jsDelivr says SRI must not be used on generated files and nested imports (`/npm/ethers@6.17.0/+esm`, `@reown/appkit`) are unverifiable. **Rejected** |
| Import map + SRI | Self-hosted single-file bundle (esbuild) in `/libraries/waap-sdk/` built at Docker build time | Removes the CDN trust boundary and SRI browser floor, but is **redistribution** of unlicensed code (F9) and needs a build step drupal.org modules can only document. Revisit if human.tech publishes a license |
| Import map + SRI | asset-packagist `npm-asset/human.tech--waap-sdk` (fresh3 already has the `asset-packagist.org` repository) | Raw npm files still have bare imports (`events` is CJS), so a bundler is still needed. **Not viable alone** |
| `eth_getCode` via `http_client` | `web3p/web3.php` | Not installed in fresh3 (`replace`); DEPS-02 direction is away from it. **Rejected** |
| Hotfix line off `1.0.0-beta4` | Tag beta5 from `1.0.x` HEAD | Ships 1,200 unreviewed lines + eager `new Web3()` fatal in fresh3. **Rejected** unless 1.0.x is fixed first |

**Installation (dev machine only, not committed to fresh3):**
```bash
# Inside DDEV (container composer) or host composer 2.8.1 — pick one and use it consistently
composer global config allow-plugins.joachim-n/drupal-project-contrib-development true
composer global require joachim-n/drupal-project-contrib-development:dev-main
```

**Version verification (this session):** `npm view @human.tech/waap-sdk version` → `2.4.2`; jsDelivr tags `{'latest': '2.4.2', 'staging': '2.4.3-staging-9a7f91'}`; ethers 6.16.0 and eventemitter3 5.0.1 files fetched and hashed (Code Examples).

## Package Legitimacy Audit

| Package | Registry | Age | Downloads | Source Repo | Verdict | Disposition |
|---------|----------|-----|-----------|-------------|---------|-------------|
| `@human.tech/waap-sdk` | npm | created 2025-10-16; latest publish 2026-10-14 | ~1,038/wk (gate); 407/wk (npm page) | `github.com/holonym-foundation/silk` (**404 / private**) | SUS (too-new) | Flagged. Planner must add `checkpoint:human-verify` before first use; also licence decision (Open Q2). Loaded from CDN at runtime, never `npm install`ed into a repo. No postinstall |
| `@human.tech/waap-cli` | npm | 2026-10-07 | ~471/wk | same private repo | SUS (too-new, low-downloads) | Flagged, optional. `checkpoint:human-verify` if used |
| `esbuild` | npm | mature | ~397M/wk | github.com/evanw/esbuild | OK (postinstall `node install.js`, the known binary fetcher) | Only if the self-host fallback is chosen; not in default plan |
| `ethers` 6.16.0, `eventemitter3` 5.0.1 | npm (via jsDelivr static files) | mature | very high | ethers-io/ethers.js, primus/eventemitter3 | not run through the gate [ASSUMED legit: long-established] | CDN files pinned by SRI; no install |
| `joachim-n/drupal-project-contrib-development` | Packagist | repo active (pushed 2026-06-02) | n/a (15 GitHub stars) | github.com/joachim-n/drupal-project-contrib-development | not covered by the gate (npm/pypi/crates only); **no tagged release** | Locked by D-02. Read its `SwitchPackageToGitClone.php` this session: runs `git clone` over https and `composer config`/`composer update` via `exec()`, with no network calls beyond those. Treat as `[ASSUMED]` legitimate (well-known Drupal contributor); install globally |

**Packages removed due to [SLOP] verdict:** none
**Packages flagged as suspicious [SUS]:** `@human.tech/waap-sdk`, `@human.tech/waap-cli`. Planner inserts `checkpoint:human-verify` before each first use.

## Cross-Repo Structure & Workflow

### Where the clones are (orchestrator Q1)
| Path | What it is | Use? |
|------|-----------|------|
| `/Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/siwe_login` | Composer `--prefer-source` checkout (remote named `composer`, https `git.drupalcode.org/project/siwe_login.git`), on `1.0.x` @ `39d0642`, has all tags | **Read-only reference only.** The plugin README warns that with `--prefer-source` "Composer considers itself the owner of the code and may remove branches or delete the whole thing" |
| `/Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/safe_smart_accounts`, `.../group_treasury` | Same kind of composer-owned checkouts (`f5593a6`, `80ee45e`) | Read-only reference for Phases 22/23 |
| `/Users/proofoftom/Code/os-decoupled/drupal/web/modules/custom/siwe_login`, `/Users/proofoftom/Code/os-decoupled/fresh/web/modules/custom/siwe_login` | Old GitHub mirrors `proofoftom/drupal_siwe_login` (Sept 2025, behind) | Stale. Ignore |
| **`/Users/proofoftom/Code/os-decoupled/fresh3/repos/siwe_login`** (to be created) | Plugin convention: hardcoded `$module_repo_path = 'repos/' . $module_name;` [VERIFIED: plugin `Command/SwitchPackageToGitClone.php`, fetched this session] | **The dev home for Phase 19** |

### Which repo each artifact belongs to (orchestrator Q3)
| Artifact | Repo | Path |
|----------|------|------|
| Validator/nonce/controller fix, JS changes, library SRI pin | drupal.org `siwe_login` | `src/…`, `js/…`, `siwe_login.libraries.yml`, `config/install|schema` |
| Unit/Kernel/Functional tests incl. replay test | drupal.org `siwe_login` | `tests/src/{Unit,Kernel,Functional}/…` |
| spruceid fixtures + provenance | drupal.org `siwe_login` | `tests/fixtures/spruceid/*.json` + `tests/fixtures/spruceid/README.md` (source URL, commit SHA, "used under the MIT License (dual MIT/Apache-2.0 upstream)") |
| `siwe_login_waap` submodule | drupal.org `siwe_login` | `modules/siwe_login_waap/…` |
| README "Security" section (D-16) | drupal.org `siwe_login`, `safe_smart_accounts`, `group_treasury` | `README.md` (siwe_login in this phase; the other two READMEs are small doc-only commits in their own clones, see Open Q6) |
| `.gitlab-ci.yml` (drupal.org CI template), recommended | drupal.org `siwe_login` | repo root |
| `THREAT-MODEL.md` | fresh3 | `.planning/THREAT-MODEL.md` (SEC-01 says "stored in `.planning/`") |
| D-06 red-run and green-run output | fresh3 | `.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-REPLAY-RED.txt` (and `19-REPLAY-GREEN.txt`) |
| `/repos/` gitignore entry | fresh3 | `.gitignore` (currently absent, confirmed by Read) |
| beta5 pin | fresh3 | `composer.json` (`"drupal/siwe_login": "^1.0.0-beta5"`), `composer.lock` |
| `localnodes_web3` enabling `siwe_login_waap` + per-instance overrides | fresh3 | `localnodes_web3.info.yml` dependency, `localnodes_web3_install()`, `settings.php` getenv overrides |

### Sequencing (D-02/D-03/D-06)
1. **fresh3 prep (committed):** add `/repos/` to `.gitignore`.
2. **Dev wiring (uncommitted):** `composer drupal-contrib:switch-clone siwe_login`. Per the plugin source it clones `git clone -b 1.0.0-beta4 https://git.drupalcode.org/project/siwe_login.git` into `repos/`, tags local `PROJECT-VERSION`, runs `composer config repositories.siwe_login '{"type":"path","url":"repos/siwe_login","options":{"versions":{"drupal/siwe_login":"1.0.0-beta4"}}}'`, then `exec("composer update drupal/siwe_login")` with **no error check** ("TODO! Check Composer didn't output any errors!"). Then:
   - `git -C repos/siwe_login remote set-url --push origin git@git.drupal.org:project/siwe_login.git`
   - `git -C repos/siwe_login switch -c beta5-hotfix 1.0.0-beta4` (local branch name; push only tags and `1.0.x`, see step 6)
   - Verify `git diff --stat composer.lock` touches only the `drupal/siwe_login` entry. If the Phase-18 drift drops `ai_provider_*`, restore (`git checkout composer.json composer.lock && composer install`) and use the manual fallback: `rm -rf html/modules/contrib/siwe_login && ln -s ../../../repos/siwe_login html/modules/contrib/siwe_login` (zero composer changes).
3. **Red (D-06):** commit the replay test alone on `beta5-hotfix`; run it; save output to fresh3 `19-REPLAY-RED.txt`; commit that file in fresh3.
4. **Green:** fix commits (TDD per case), spruceid fixtures, SIWE-03, JS; `siwe_login_waap` (licence gate, Open Q2).
5. **Docs:** README Security section upstream; `THREAT-MODEL.md` in fresh3.
6. **Release (D-04, autonomous):** `git push origin 1.0.0-beta5` (the tag only; **never `--tags`**, which would publish the local `PROJECT-VERSION` tag), then merge `beta5-hotfix` into `1.0.x` and `git push origin 1.0.x` (resolve conflicts; see Pitfall 9).
7. **Human checkpoint:** Tom creates the release node at drupal.org/project/siwe_login → "Add new release" → tag `1.0.0-beta5`, release type includes "Security update"; wait for packaging ("Usually within 10 minutes") and confirm `https://packages.drupal.org/files/packages/8/p2/drupal/siwe_login.json` lists `1.0.0-beta5`.
8. **fresh3 pin (committed):** `composer drupal-contrib:switch-package siwe_login` (removes path repo, `composer update drupal/siwe_login`), set constraint `^1.0.0-beta5`, scoped update only; check the lock diff is confined to the siwe_login entry + `content-hash` (graft per Phase 18 if not); `composer validate --no-check-publish`; `jq '.repositories[] | select(.type=="path")' composer.json` must be empty. Keep `replace: {web3p/web3.php: *}` because beta4-line `composer.json` still requires `web3p/web3.php ^0.3.2` (DEPS-02 stays Pending).

### How tests run against the clone (Phase 18 harness)
- The path repo symlinks `html/modules/contrib/siwe_login` → `repos/siwe_login`. Drupal's PHPUnit bootstrap follows symlinks when registering `Drupal\Tests\<module>` namespaces: `core/tests/bootstrap.php:24` `new \RecursiveDirectoryIterator($scan_directory, \RecursiveDirectoryIterator::FOLLOW_SYMLINKS)` [VERIFIED: Read this session].
- `html/core/phpunit.xml` is env-local (gitignored under `/html/core`) and has `SIMPLETEST_DB` `mysql://db:db@db:3306/db` [VERIFIED: grep this session; Phase 18 SUMMARY].
- Commands: `ddev exec vendor/bin/phpunit -c html/core/phpunit.xml html/modules/contrib/siwe_login/tests/src/Unit` (Unit also runs on host PHP 8.3.19, which has gmp+bcmath). Kernel and Functional need DDEV up (DB; Functional also `SIMPLETEST_BASE_URL=http://web`).
- Dockerfile copies only committed `composer.json`/`composer.lock` and runs `composer install --no-dev` (`docker/Dockerfile:29,33`), so uncommitted path wiring can't reach CI. A committed path repo would break the image build (no `repos/` in the build context): a pre-commit/verify check is cheap insurance.

## Architecture Patterns

### System Architecture Diagram

```
 Browser                                   Drupal (siwe_login)                         External
 ───────                                   ───────────────────                         ────────
 [Sign in] ──click──► WaaP modal (iframe staging.waap.xyz)   (or injected wallet)
      │                    │ email OTP / social → TEE/2PC EOA
      │◄──── address ──────┘
      │
      ├── GET /siwe/nonce?address=0x… ─────► NonceStore::issue(session owner, address)
      │                                       PrivateTempStore 'siwe_login' key 'nonce'
      │◄── {nonce, domain, uri, chainId, issuedAt, expirationTime} (Cache-Control: no-store)
      │
      ├── build EIP-4361 text (EIP-55 address) ─► personal_sign / signer.signMessage
      │                                           (wallet signs; key never leaves wallet/TEE)
      │
      └── POST /siwe/verify {message, signature}  (Content-Type: application/json)
                                   │
                                   ▼
                        1. strict parse(message) ──fail──► 400 "invalid message"
                        2. policy on PARSED fields only:
                           domain ∈ expected_domain, URI origin ∈ expected_uri,
                           chainId == chain_id, version==1, time window ──fail──► 400
                        3. NonceStore::consume(nonce, address)  [lock; delete-on-use;
                           owner+address+TTL check] ──fail──► 400 (before any ecrecover)
                        4. ecrecover(EIP-191) == address ?
                              yes ─► 5
                              no  ─► eth_getCode(address) via http_client ──► RPC (Pocket)
                                     code≠0x → 403 "smart-contract wallets not yet supported"
                                     code==0x → 401 "signature verification failed"
                                     RPC error → 401 combined message (fail closed)
                        5. VerifiedSiweLogin value object ─► account flow
                           ├─ user by address → login (user_login_finalize)
                           ├─ require_email_verification & new → /siwe/email-verification
                           │     ├─ email unused → verify-link → create account
                           │     └─ email used (D-12) → link-account mail → click in SAME
                           │        session → attach address → login
                           └─ require_ens_or_username → /siwe/create-username
```

### Recommended upstream structure (siwe_login repo)
```
src/
├── Siwe/SiweMessage.php           # immutable value object (all EIP-4361 fields)
├── Siwe/SiweMessageParser.php     # strict ABNF parser → SiweMessage | InvalidSiweMessageException
├── Siwe/SiweMessageSerializer.php # SiweMessage → exact EIP-4361 text (tests + parity)
├── Siwe/SignatureVerifier.php     # EIP-191 hash + ecrecover (keeps the existing verifySignature math)
├── Service/SiweNonceStore.php     # issue()/consume() over tempstore.private + lock + time
├── Service/SiweMessageValidator.php # orchestrates: parse → policy → consume → verify (validate ONCE)
├── Service/ContractWalletDetector.php # eth_getCode via http_client (SIWE-03)
tests/
├── fixtures/spruceid/{parsing_positive,parsing_negative,verification_positive,verification_negative,eip1271}.json + README.md
├── src/Unit/…                     # parser/serializer/verifier vs vectors (no Drupal bootstrap)
├── src/Kernel/…                   # nonce store, policy cases, controller replay, SIWE-03 with Guzzle MockHandler
└── src/Functional/…               # bare-address POST, email-clash link flow
modules/siwe_login_waap/
├── siwe_login_waap.info.yml       # dependencies: siwe_login:siwe_login
├── siwe_login_waap.libraries.yml  # connector JS (type: module); NO third-party code
├── siwe_login_waap.module         # hook_page_attachments → inline importmap with integrity
├── config/install/siwe_login_waap.settings.yml  # environment, auth methods, sdk pins
├── config/schema/…
└── js/siwe-login-waap.js          # initWaaP → login → address → /siwe/nonce → sign → /siwe/verify
```

### Pattern 0: Dev wiring with the joachim-n plugin
**What:** Global plugin install; `switch-clone` creates `repos/siwe_login` and an uncommitted path repo pinned to the installed version via `options.versions`.
**When:** Start of the phase. Reverse with `switch-package` after the release.
**Gotchas:** see Pitfalls 6, 7, 8.

### Pattern 1: Parser / serializer / verifier split (SIWE-04)
**What:** The spruceid vectors come in two shapes. Parsing vectors give `{message, fields}` (positive) or just a message string (negative). Verification vectors are **field objects + `signature`** with optional `time`, `domainBinding` and `matchNonce`, and carry no message text. So the module needs (a) a strict parser, (b) a byte-exact serializer to rebuild the signed text from fields, and (c) a verifier taking an injectable time and optional expected domain and nonce. Site policy (expected URI, chainId, max TTL, required expiry, nonce store) sits **on top**, so 2022-dated vectors can pass conformance without weakening production policy.
**Serialization rule** (matches vectors): `[scheme "://"] domain " wants you to sign in with your Ethereum account:\n" address "\n\n" [statement "\n"] "\n" "URI: …\nVersion: 1\nChain ID: …\nNonce: …\nIssued At: …" [ "\nExpiration Time: …" ] [ "\nNot Before: …" ] [ "\nRequest ID: …" ] [ "\nResources:" ("\n- " uri)* ]`. Without a statement this yields `address\n\n\nURI:`, which is exactly the `no statement` vector. [VERIFIED: vectors read this session; ABNF CITED: eips.ethereum.org/EIPS/eip-4361]
**Strictness the vectors demand:** fixed field order; `Version` must be `1`; nonce `[A-Za-z0-9]{8,}`; address must already be EIP-55 (reject, don't normalize); RFC 3986 URI/resources; RFC 3339 timestamps with **calendar validity** (`2022-02-31` and `2100-02-31` are negatives); statement has no `\n`; optional `scheme://` prefix on domain; IPv6 `[::cafe]` domain; `v` of 0/1 accepted as 27/28.

### Pattern 2: Session + address-bound single-use nonce (SIWE-01)
**What:** `GET /siwe/nonce?address=0x…` stores `{nonce, address_lc, issued, expires}` in `tempstore.private` collection `siwe_login`, key e.g. `siwe_nonce`. Keep one pending nonce per session, and overwrite it on re-request. `consume()` runs **before** ecrecover: acquire `lock` `siwe_login_nonce:<owner>`; `get`; require the record to exist, `hash_equals(record.nonce, parsed.nonce)`, `record.address === lowercase(parsed.address)`, `now <= record.expires`; then `delete` regardless of the later outcome; release. Fail closed if the lock can't be acquired.
**Why own TTL:** the PrivateTempStore expiry is factory-wide: `PrivateTempStore::__construct(..., $expire = 604800)` [VERIFIED: core/lib/Drupal/Core/TempStore/PrivateTempStore.php:87, Read]. Use `nonce_ttl` (`nonce_ttl: 300` [VERIFIED: config/install/siwe_login.settings.yml:3, Read]).
**Why session binding works for anonymous users:** `set()` writes `core.tempstore.private.owner` (random) into the session for anonymous users, and `getOwner()` reads it back, so a nonce from session A is invisible to session B [VERIFIED: PrivateTempStore.php:122-127, 219-227].
**Cacheability:** keep the nonce response a plain `JsonResponse`. Page cache only stores `CacheableResponseInterface` responses (`core/modules/page_cache/src/StackMiddleware/PageCache.php`, `storeResponse()`). Never switch it to `CacheableJsonResponse`. Add route option `no_cache: TRUE` and `Cache-Control: no-store` for proxies.

### Pattern 3: Validate only what was signed (SIWE-02)
**What:** Remove `array_merge($parsed, $client)`. `/siwe/verify` reads only `message` and `signature` from the body (any `address`/`nonce` keys are ignored or must equal the parsed values). Checks against config:
- `domain`: existing `expected_domain` (comma list), exact host[:port] match. fresh3 sets it from `SERVICE_FQDN_OPENSOCIAL` (`settings.php:80-82` [VERIFIED: Read]).
- `uri`: new `expected_uri` (comma list of origins). Default derived as `https://{expected_domain}`. Compare scheme+host+port of the parsed URI exactly. Don't derive from request headers: settings.php trusts `reverse_proxy_addresses = ['0.0.0.0/0']`.
- `chainId`: new `chain_id` (int; module default `1`; fresh3 override from env, Sepolia `11155111` for v4.0) [ASSUMED value choice: Claude's discretion]. The nonce endpoint returns it and the JS puts it in the message, so EOA users never have to switch chains just to log in.
- expiry: require `Expiration Time` present; `now < expirationTime`; `expirationTime - issuedAt <= message_ttl` (`message_ttl: 600`, currently unused); `issuedAt <= now + 30s` skew; `now - issuedAt <= message_ttl`; honour `Not Before`. Replace the hardcoded `300` at `SiweMessageValidator.php:238`.
- Also require `Content-Type: application/json` (blocks `text/plain` cross-site form posts, since `json_decode($request->getContent())` ignores the content type today) [ASSUMED: defense-in-depth recommendation].

### Pattern 4: EOA-only, fail closed (SIWE-03)
**What:** ecrecover first. A contract wallet (EIP-1271) can never produce an ECDSA signature that recovers to its own address, so fail-closed is inherent. On mismatch only, call `eth_getCode(address, "latest")` on the configured chain's RPC (new `chain_rpc_url`, falling back to `ethereum_provider_url` only when `chain_id == 1`) to pick the message. Non-empty code → "Smart-contract wallets (like Safe) aren't supported for sign-in yet. Please use a regular wallet or sign in with email." Empty → "Signature verification failed." RPC error/timeout (2–3 s) → a combined message and still reject.
**Why this order:** the happy path needs no RPC, so login availability doesn't depend on Pocket. EIP-7702 delegated EOAs (code `0xef0100…`) still pass ecrecover first [ASSUMED: 7702 designator format].
**Fixtures:** `eip1271.json` `argent` / `loopring` (message + signature) → expect the contract-wallet rejection with a Guzzle `MockHandler` returning non-empty code.

### Pattern 5: WaaP connector = just another EIP-1193 signer (WAAP-01)
**What:** `siwe_login_waap.js`: `initWaaP({ environment, config: { authenticationMethods, allowedSocials }, walletConnectProjectId? })` → `await waap.login()` (returns `'waap' | 'injected' | 'walletconnect' | null`) → `eth_requestAccounts` → `ethers.getAddress(addr)` (EIP-55) → `GET /siwe/nonce?address=` → build the message → `personal_sign` (or ethers `BrowserProvider(waap).getSigner().signMessage`) → `POST /siwe/verify` → follow `redirect`. There's no PHP route in the submodule. [CITED: docs.waap.human.tech/for-apps/methods/evm, /sdk-reference]
**Settings:** `environment` (`staging` for this phase; per-instance override via settings.php getenv), `authentication_methods` (default `['email','social']`), `allowed_socials`, and `wallet` enabled **only** when siwe_login's existing `walletconnect_project_id` is non-empty. Docs: "`walletConnectProjectId`: … Required if 'wallet' in authenticationMethods" and "To allow external wallets, you must provide a WalletConnect project ID" [CITED: docs.waap.human.tech/for-apps/methods/evm; Context7 /websites/wallet_human_tech].
**D-10 consequence:** until Tom creates a Reown/WalletConnect Cloud project ID, the WaaP modal offers email/social only, so keep the existing SIWE wallet button beside it (D-10's own fallback).
**D-11:** `waap.requestEmail()` may prefill the email field only; never trust it to set `mail`.

### Pattern 6: Loading the SDK with integrity (D-09)
**What:** `hook_page_attachments()` in siwe_login_waap adds, only on pages carrying the sign-in block, an inline `<script type="importmap">` (`#tag => 'script'`, `#attributes => ['type' => 'importmap']`, in `html_head`, which renders before the footer module scripts). It maps:
- `"@human.tech/waap-sdk/evm"` → `https://cdn.jsdelivr.net/npm/@human.tech/waap-sdk@2.4.2/dist/evm.mjs`
- `"ethers"` → `https://cdn.jsdelivr.net/npm/ethers@6.16.0/dist/ethers.min.js`
- `"events"` → `https://cdn.jsdelivr.net/npm/eventemitter3@5.0.1/dist/eventemitter3.esm.min.js`

and an `integrity` entry for **every** module in the static graph: `evm.mjs` → `evm-dDrPUbNZ.mjs`, `UIMessageManager-BSJdvCEF.mjs`, `WalletConnect-DXiTxC-F.mjs` (+ ethers + eventemitter3). **The whole module list is config, not code:** the `imports` map and the `integrity` map (URL → hash) both live in `config/install/siwe_login_waap.settings.yml`, so a changed SDK graph or version is a config bump. The connector library is `type: module`.
**Feasibility gap (spike first, A13):** the documented quickstart imports `initWaaP` from the **root** entry. The `/evm` subpath's `evm.d.ts` describes its `initWaaP` as "Initialize the TAP t1 EVM EIP-1193 provider". Its chunk does define `async login(e)` and a login-method allow-list, but this session didn't prove that `/evm`'s `login()` opens the same chooser modal. The root `index.mjs` additionally pulls `ui-Dc4medG1.mjs`, which statically imports `@wallet-standard/app` and the Solana provider. That graph would need more static ESM files and SRI entries (each verified to have no bare imports). **Wave 0 spike:** a static HTML page with the six-URL import map; call `/evm` `initWaaP({ environment: 'staging' })` then `login()`; confirm the modal appears and `eth_requestAccounts`/`personal_sign` work. If it fails, map the root entry and extend the graph before building the loader task.
**Browser floor:** import-map `integrity` = Chrome 127, Firefox 138, Safari 18 or 18.4 (sources disagree: esmodules.com says 18, testmuai says 18.4) [CITED, MEDIUM]. Older browsers ignore the key silently (no SRI there). Record that as a threat-model note.
**Not covered:** WalletConnect's lazy `import("@reown/appkit")` is unmapped and would fail, which is acceptable while `wallet` is off. The WaaP iframe origin (`staging.waap.xyz` / `waap.xyz`) is an inherent trust boundary that SRI can't cover.
**drupal.org policy fit:** no third-party code in the repo; declare provenance/license metadata in the README and libraries definition ("3rd party libraries should not be hosted on Drupal.org as part of your repo") [CITED: drupal.org/docs/develop/git/setting-up-git-for-drupal/drupal-git-usage-policies/including-3rd-party-libraries].

### Pattern 7: Email clash → link after inbox proof (D-12/D-13)
**What:** In `EmailVerificationForm::validateForm()`, an email that already belongs to an account no longer errors ("This email address is already in use." today). It switches to a **link** flow: send a link-account mail to the existing account's address, with the HMAC over (timestamp, existing uid, mail, address) keyed by `private_key` plus the account's password hash (the existing scheme). Store the pending link in the submitter's **PrivateTempStore**. On confirm, require the link to be opened **in the same session that requested it**, require the account to be active and the HMAC valid, then attach `field_ethereum_address` (only if the account has none; otherwise refuse) and `user_login_finalize()`.
**Why same-session is a feature, not a bug:** it blocks the "attacker types the victim's email, victim clicks the mail" linking attack. The victim's click happens in the victim's session and finds nothing. The cost is that a link opened on another device fails, so say that in the mail and on the page. [ASSUMED: threat analysis; confirm the UX trade-off with Tom]
**Existing behaviour to keep:** `createTempUserWithEmail()` returns an **unsaved** entity (no `->save()`), and the user is created only on confirm. The confirm for new users (uid 0) relies on the tempstore lookup `verification_<hash>`.

### Anti-Patterns to Avoid
- **Merging client JSON over parsed fields:** this is the root cause (F2).
- **`strtotime()` for SIWE timestamps:** it silently normalizes invalid dates. Use `DateTimeImmutable::createFromFormat` with an RFC 3339 regex and check `DateTime::getLastErrors()` (or `checkdate`).
- **Normalizing a non-EIP-55 address in the parser:** the vectors require rejection. Checksum on the client before signing.
- **`git push --tags`:** publishes the plugin's local `PROJECT-VERSION` tag to drupal.org.
- **Tagging from `1.0.x` HEAD:** F6.
- **Any PHP auth route in siwe_login_waap:** violates D-07 and recreates the sandbox hole.

## Don't Hand-Roll

| Problem | Don't Build | Use Instead | Why |
|---------|-------------|-------------|-----|
| secp256k1 recover/sign | own EC math | `simplito/elliptic-php` (existing `verifySignature()` math, tests use `EC::sign`) | The CONTEXT says the existing recovery is correct; keep it |
| Per-session temporary storage | custom table/cache keys | `tempstore.private` + `lock` | Session ownership and expiry handled; the cache backend can be evicted and isn't session-bound |
| JSON-RPC client | `web3p/web3.php` or curl | core `http_client` (Guzzle) | Mockable, no new dependency, web3p is replaced in fresh3 |
| SIWE conformance cases | hand-written edge cases | spruceid vectors @ `911f6f2c` | 62 curated cases incl. calendar-invalid dates and recovery-byte quirks |
| Account-linking token | MD5/random string (sandbox did `md5($data)`) | `Crypt::hmacBase64()` with `private_key` + password hash (existing siwe_login scheme) | Constant-time `hash_equals`, keyed |
| EventEmitter for the SDK | own shim | `eventemitter3@5.0.1` ESM static build | Exports the named `EventEmitter` the SDK imports |
| Release mechanics | scripts against drupal.org | `git push origin <tag>` + the "Add new release" form | Only supported path |

**Key insight:** every hand-rolled shortcut in this module family (`strtotime`, client-field merge, `md5`, address-only auth) is where the bugs are. The phase is mostly deleting shortcuts in favour of standard pieces.

## Common Pitfalls

### Pitfall 1: Double validation consumes the nonce twice
**What goes wrong:** after the fix, every login fails with "invalid or expired nonce".
**Why:** `SiweAuthController::verify()` validates (line 111), then `SiweAuthService::authenticate()` validates again (`SiweAuthService.php:98`).
**How to avoid:** `validateMessage()` returns a `VerifiedSiweLogin` (address, parsed message). `authenticate()` takes that object and never re-validates. The email/username tempstore hand-offs store the verified object, not raw client data.
**Warning sign:** the happy-path Kernel test goes red right after the nonce-consume commit.

### Pitfall 2: Red run fails for the wrong reason
**What goes wrong:** the "red" output shows a setup error (missing field, class not found), not "replay accepted".
**How to avoid:** write the replay test against beta4's public surface (call `getNonce()` then `verify()` twice with an elliptic-php-signed message; assert the second call does not log in). Create `field_ethereum_address` in test `setUp()` rather than relying on `siwe_login_install()` (it needs `block` and the request host). Confirm the failure message is the assertion before saving `19-REPLAY-RED.txt`.

### Pitfall 3: Vectors fail on clock/policy, not conformance
**What goes wrong:** every 2022-dated verification vector fails "Message is too old".
**How to avoid:** the conformance verifier takes `time` from the vector (or "now" when absent, matching spruceid: the negative `expired message` has no `time`). Site policy (max age, required expiry) is tested separately in Kernel tests.

### Pitfall 4: `strtotime('2022-02-31T17:09:38.578Z')` returns 3 March
**How to avoid:** strict RFC 3339 parse plus a calendar check. Vectors `invalid issuedAt/notBefore/expirationTime` cover it.

### Pitfall 5: EIP-55 address from WaaP
**What goes wrong:** WaaP/`eth_requestAccounts` may return lowercase. The strict parser then rejects the message.
**How to avoid:** connector JS always applies `ethers.getAddress()` before building the message. Add a vitest or manual check.

### Pitfall 6: Plugin's silent `composer update` drifts the lock
**What goes wrong:** `switch-clone` runs `composer update drupal/siwe_login` via `exec()` without checking errors. Phase 18 showed re-resolution can drop `ai_provider_deepseek/ollama/openai` (ai_agents dev-1.3.x → drupal/ai ^1.4.0 drift) and even abort on a dirty patched source dir.
**How to avoid:** snapshot `composer.lock`, inspect the diff, restore if anything but siwe_login moved, and fall back to the manual symlink. The same applies at pin time (step 8): graft if needed. Pause Mutagen before composer installs if extraction fails (memory: `~/.ddev/bin/mutagen sync pause --all`).

### Pitfall 7: Plugin clones at the tag in detached HEAD and versions it as beta4
**What goes wrong:** commits land on a detached HEAD, or composer refuses the clone after a branch switch.
**How to avoid:** create `beta5-hotfix` immediately. `options.versions` keeps composer seeing `1.0.0-beta4` whatever the branch.

### Pitfall 8: `git push --tags` or pushing a non-release branch
**How to avoid:** push exactly `1.0.0-beta5` and `1.0.x`. drupal.org release branches must be `{major}.x` / `{major}.{minor}.x` [CITED: release-naming-conventions]. Keep `beta5-hotfix` local [ASSUMED: drupal.org may reject or clutter non-conforming branch names].

### Pitfall 9: Merging the hotfix into 1.0.x
**What goes wrong:** conflicts in `SiweMessageValidator` (1.0.x added `EnsResolver` injection), `siwe_login.services.yml`, `SiweAuthController`/`SiweAuthService` (1.0.x changed `authenticate()` to return an array with `ens_warning`).
**How to avoid:** time-box it. Run the full test suite on 1.0.x after the merge; the Kernel suite will instantiate the validator, so on a web3p-less site it exposes the eager `new Web3()` (decide per Open Q1 whether to make `EnsResolver` lazy in the same merge).

### Pitfall 10: Stray `1.0.0` tag on drupal.org
**What goes wrong:** in "Add new release", Tom picks `1.0.0` (listed because it has no release node) and publishes pre-beta4 code as stable, which composer `^1.0` would then **prefer** over every beta.
**How to avoid:** the human-checkpoint instructions name the tag explicitly (`1.0.0-beta5`). Raise deleting `1.0.0` with Tom (Open Q4). The agent must not delete remote tags.

### Pitfall 11: Supply chain in beta4 JS
`siwe_login.libraries.yml:4-5` loads `https://cdn.jsdelivr.net/npm/ethers@6/dist/ethers.umd.min.js: { type: external }`, a floating major with no integrity [VERIFIED: Read]. `siwe-web3onboard.js` dynamic-imports `https://esm.sh/@web3-onboard/core@2` and `https://esm.sh/ethers@6` (floating, unverifiable; off by default via `web3onboard_enabled: false`). Pin ethers to `6.16.0` + `attributes: { integrity: …, crossorigin: anonymous }`; record web3onboard as an accepted risk or disable it.

### Pitfall 12: DDEV is down
Docker/OrbStack were stopped during research (`ddev list` → "Could not connect to a Docker provider"; `orb status` → `Stopped`). Kernel/Functional tests and UAT need `ddev start`. Do it once, deliberately (8 GB machine).

## Code Examples

### Strict nonce consume (sketch; service names verified, method bodies are recommendations)
```php
// Source: pattern from core PrivateTempStore API (get/set/delete) + LockBackendInterface.
public function consume(string $nonce, string $address): void {
  $store = $this->tempStoreFactory->get('siwe_login');
  $lock_name = 'siwe_login_nonce:' . session_id();          // [ASSUMED] any per-owner name works
  if (!$this->lock->acquire($lock_name, 5.0)) {
    throw new InvalidSiweMessageException('Nonce busy');     // fail closed
  }
  try {
    $record = $store->get('siwe_nonce');
    $store->delete('siwe_nonce');                            // single use, whatever happens next
    if (!$record
      || !hash_equals($record['nonce'], $nonce)
      || $record['address'] !== strtolower($address)
      || $this->time->getCurrentTime() > $record['expires']) {
      throw new InvalidSiweMessageException('Invalid or expired nonce');
    }
  }
  finally {
    $this->lock->release($lock_name);
  }
}
```

### Signing in tests with elliptic-php (no external signer)
```php
// Source: vendor/simplito/elliptic-php/lib/EC.php (sign(), canonical option, recoveryParam).
$ec = new \Elliptic\EC('secp256k1');
$hash = \kornrunner\Keccak::hash("\x19Ethereum Signed Message:\n" . strlen($msg) . $msg, 256);
$sig = $ec->sign($hash, $privateKeyHex, ['canonical' => TRUE]);
$signature = '0x' . str_pad($sig->r->toString(16), 64, '0', STR_PAD_LEFT)
  . str_pad($sig->s->toString(16), 64, '0', STR_PAD_LEFT)
  . dechex(27 + $sig->recoveryParam);
```

### Import map emitted by siwe_login_waap (hashes computed this session, sha384 of the fetched files)
```json
{
  "imports": {
    "@human.tech/waap-sdk/evm": "https://cdn.jsdelivr.net/npm/@human.tech/waap-sdk@2.4.2/dist/evm.mjs",
    "ethers": "https://cdn.jsdelivr.net/npm/ethers@6.16.0/dist/ethers.min.js",
    "events": "https://cdn.jsdelivr.net/npm/eventemitter3@5.0.1/dist/eventemitter3.esm.min.js"
  },
  "integrity": {
    "https://cdn.jsdelivr.net/npm/@human.tech/waap-sdk@2.4.2/dist/evm.mjs": "sha384-idjcCz8DdvvgqijqZoqA0K9VcelmvlHJzxB6Fu4p4gpjyDojbpS/TZsyFRh1SSeB",
    "https://cdn.jsdelivr.net/npm/@human.tech/waap-sdk@2.4.2/dist/evm-dDrPUbNZ.mjs": "sha384-ezp0qySbXuWF3n8YWfw9Xglj7QM834eit2vYYKll+MegI3ILC6A6xqOb4HWWquyB",
    "https://cdn.jsdelivr.net/npm/@human.tech/waap-sdk@2.4.2/dist/UIMessageManager-BSJdvCEF.mjs": "sha384-Nuu4nf4NKohpkyzt0lwoQEJoWIVJaGVyKf3/Qy+aMyJw5A8CL6SheXyP7pDD14UJ",
    "https://cdn.jsdelivr.net/npm/@human.tech/waap-sdk@2.4.2/dist/WalletConnect-DXiTxC-F.mjs": "sha384-fUeyc0zgcW/pYJni19zsYxluNt7n6bANW5/qvj3NSkKzzPCqFOnBJOX03PnM3DSu",
    "https://cdn.jsdelivr.net/npm/ethers@6.16.0/dist/ethers.min.js": "sha384-PicbCmDr1lZqvqvORN2RLnN+vPECUYb+3jCgn6E1UW204KAue5BbAmv1WOfSuPzZ",
    "https://cdn.jsdelivr.net/npm/eventemitter3@5.0.1/dist/eventemitter3.esm.min.js": "sha384-yWyqICE0B+0JptfZu5xqCqPZevRKqhmHnoTy0uhfE+uj5S6cjZQRv41o+XhQyb68"
  }
}
```
siwe_login's own pinned ethers UMD for `siwe_login.libraries.yml`: `https://cdn.jsdelivr.net/npm/ethers@6.16.0/dist/ethers.umd.min.js` → `sha384-id0TslbJZjX9r2IGNL8B1MyE0pjkF0h8S+5bc8YV+VE+AQ7N1aOlGKYy+Dy3CD0V`. The executor must recompute the hashes (`curl -sf URL | openssl dgst -sha384 -binary | openssl base64 -A`) and add a test that the configured hashes match. jsDelivr serves these with `access-control-allow-origin: *` (checked), as SRI on cross-origin modules requires.

### Connector core (sketch)
```js
// Source: docs.waap.human.tech/for-apps/methods/evm (initWaaP, login, request).
import { initWaaP } from '@human.tech/waap-sdk/evm';
import { getAddress } from 'ethers';
const waap = initWaaP({ environment: settings.environment,               // 'staging' this phase
  config: { authenticationMethods: settings.methods, allowedSocials: settings.socials },
  ...(settings.walletConnectProjectId ? { walletConnectProjectId: settings.walletConnectProjectId } : {}) });
const loginType = await waap.login();                                    // null = cancelled
const [raw] = await waap.request({ method: 'eth_requestAccounts' });
const address = getAddress(raw);                                         // EIP-55, Pitfall 5
const p = await (await fetch(`/siwe/nonce?address=${address}`, { credentials: 'same-origin' })).json();
const message = buildSiweMessage({ ...p, address });                     // same serializer rules as PHP
const signature = await waap.request({ method: 'personal_sign', params: [message, address] });
await fetch('/siwe/verify', { method: 'POST', credentials: 'same-origin',
  headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ message, signature }) });
```

## Threat Model Inputs (for SEC-01 / THREAT-MODEL.md)

**Assets:** member Drupal accounts and sessions; the address↔account binding (`field_ethereum_address`); member emails; Group Safe linkage and proposed-transaction records (safe_smart_accounts / group_treasury); the WaaP key (held by WaaP's TEE/2PC, not by us); site private key (HMACs); RPC availability.

**Trust boundaries:** browser ↔ Drupal (`/siwe/*` JSON endpoints, `_access: "TRUE"`); browser ↔ WaaP iframe origin (`staging.waap.xyz` / `waap.xyz`); browser ↔ jsDelivr/esm.sh (SDK and ethers code); Drupal ↔ Ethereum RPC (Pocket public portal); Drupal ↔ SMTP (Resend); drupal.org packaging ↔ every site running siwe_login.

**Entry points:** siwe_login [VERIFIED: siwe_login.routing.yml:1-59, Read]: `path: "/siwe/nonce"`, `path: "/siwe/verify"`, `path: "/siwe/email-verification"`, `path: "/siwe/email-verification/{uid}/{timestamp}/{hash}"`, `path: "/siwe/create-username"` (each `_access: "TRUE"`), `path: "/admin/config/people/siwe"` (`_permission: "administer siwe login settings"`). The routes below come from shell `grep` of the routing files, not Read, so they're unverified for exact values; re-read them when writing THREAT-MODEL.md. safe_smart_accounts: `/user/{user}/safe-accounts/*` (custom access), `/safe-accounts/{safe_account}/transactions/{safe_transaction}/{sign,execute}` and `/update-deployment` (custom access + `_csrf_request_header_token: 'TRUE'`), `/safe-accounts/autocomplete/signers` (`_user_is_logged_in` only: any member can enumerate signers, an Information Disclosure candidate). group_treasury: `/group/{group}/treasury{,/create,/reconnect,/propose,/transaction/{safe_transaction}}` (`TreasuryAccessControlHandler`).

**Pre-identified threats (STRIDE seed list):**
| Threat | STRIDE | Status after Phase 19 |
|--------|--------|------------------------|
| Replay captured (message, signature) within TTL (F1) | Spoofing | Mitigated: single-use bound nonce |
| Cross-site signature reuse via client `domain` override (F2) | Spoofing | Mitigated: validate parsed domain/URI only |
| Expiry bypass via client `issuedAt`/`expirationTime` (F2) | Tampering | Mitigated |
| Nonce race (parallel POSTs) | Spoofing | Mitigated: lock |
| Login CSRF (attacker's signature in the victim's browser) | Spoofing | Mitigated: session-bound nonce + JSON content type |
| Contract-wallet impersonation | Spoofing | Fail closed (SIWE-03) |
| Account-linking via victim click (D-12) | Elevation | Mitigated: same-session link + HMAC + inbox proof |
| Error messages echo exception text (`'error' => $e->getMessage()`) | Info disclosure | Narrow to fixed user-facing strings |
| CDN-loaded SDK/ethers swapped | Tampering | Mitigated by SRI import map (browser floor noted); web3onboard esm.sh path = accepted risk or disable |
| WaaP TEE/2PC custody and liveness (human.tech holds key shares; outage blocks WaaP logins) | Spoofing / DoS | Accepted risk (Tom), with fallback: Drupal password / one-time login |
| RPC dependency for SIWE-03 message only | DoS | Accepted: happy path RPC-free |
| Sandbox `waap_login`: address-only `authenticate()`, `md5()` hash, optional CSRF, NXDOMAIN SDK URL | Spoofing | Not deployed; documented; WAAP-F2 |
| Safe signatures stored without server-side verification (D-17) | Tampering | Accepted risk (Tom), revisit in Safe phases |
| Unlicensed third-party SDK in a GPL module | (legal) | Open Q2 — Tom decision |
| Stray `1.0.0` tag could publish old code as stable | Tampering (supply chain) | Open Q4 |

## State of the Art

| Old Approach | Current Approach | When Changed | Impact |
|--------------|------------------|--------------|--------|
| `useStaging: true` (WaaP) | `environment: 'staging' \| 'production'` | WaaP SDK v2 docs (still accepts old flag) | Use `environment` [CITED: docs.waap.human.tech/for-apps/methods/evm "Deprecated and removed"] |
| `initWaaPSui/Solana()` | `initWaaP({ chain })` | SDK 2.x | EVM default; we use `/evm` subpath |
| SRI only on top-level scripts | Import-map `integrity` covers imported modules | Chrome 127 (2024-07), Firefox 138, Safari 18/18.4 | Makes Pattern 6 possible |
| EIP-4361 without scheme | Optional `scheme://` before domain (vector "domain contains optional scheme") | Current EIP-4361 ABNF | Parser must accept it |

**Deprecated/outdated:** the WaaP CLI `chain set` command (stores nothing); `walletMode` and `sessionProtection` options (removed). Neither is used.

## Assumptions Log

| # | Claim | Section | Risk if Wrong |
|---|-------|---------|---------------|
| A1 | Tom's drupal.org account can push to `siwe_login` (auth verified, push not exercised) | F8 | Release blocked; Tom pushes manually |
| A2 | A release tag on a commit that later becomes an ancestor of `1.0.x` is accepted by "Add new release" | Sequencing, Pitfall 9 | Must instead commit the fix on 1.0.x and fix 1.0.x's eager EnsResolver before tagging |
| A3 | Keeping `beta5-hotfix` local avoids drupal.org branch-name rules | Pitfall 8 | None if it stays local |
| A4 | `eventemitter3` ESM satisfies the WaaP SDK's `events` usage at runtime | Standard Stack, Pattern 6 | Connector fails to init; fallback = self-host bundle (licence permitting) |
| A5 | WaaP staging needs no dApp-origin allow-listing (none in docs or SDK code) | WaaP facts | UAT fails on DDEV origin; ask human.tech |
| A6 | External/injected wallets in the WaaP modal need `walletConnectProjectId` (docs say so for "external wallets"; injected-without-ID untested) | Pattern 5 | If injected works without it, D-10's single button is achievable now |
| A7 | fresh3 login `chain_id` = Sepolia 11155111 | Pattern 3 | Cosmetic; mainnet `1` is equally valid for EOA login |
| A8 | Same-session requirement for the D-12 link is the right UX/security trade-off | Pattern 7 | Cross-device users can't link; Tom may prefer a different binding |
| A9 | EIP-7702 delegated EOAs carry `0xef0100…` code | Pattern 4 | Only affects message wording, since ecrecover-first already accepts them |
| A10 | `waap-cli` can target staging and sign arbitrary SIWE text headlessly | Validation | Use UAT capture of message+signature instead |
| A11 | Requiring `Content-Type: application/json` on `/siwe/verify` breaks no existing client (all three JS clients send it) | Pattern 3 | Minor |
| A12 | `joachim-n` plugin and `ethers`/`eventemitter3` are legitimate (not run through the gate) | Legitimacy Audit | Low |
| A13 | The `/evm` subpath's `initWaaP()` gives a provider whose `login()` opens the WaaP chooser modal (email/social[/wallet]) like the root entry | Pattern 6 | Import-map graph grows (root entry + `@wallet-standard/app` + Solana chunk), so more SRI entries are needed. Wave 0 spike decides |

## Open Questions

1. **beta5 base: hotfix off `1.0.0-beta4` or fix 1.0.x first?** (blocking for the plan shape)
   - Known: 1.0.x is +1,223 lines with eager `new Web3()` in `EnsResolver`, which is injected into the validator. fresh3 lacks web3p.
   - Recommendation: **hotfix off beta4** → tag `1.0.0-beta5` → merge into 1.0.x. During the merge, make `EnsResolver` lazy (construct `Web3` on first use, `class_exists` guard) so 1.0.x also works on web3p-less sites. Keep that to the merge task and out of beta5.
2. **WaaP SDK licence** (human decision before `siwe_login_waap` is pushed to drupal.org)
   - Known: npm `license` empty, no LICENSE in the package `files`, source repo private. drupal.org LWG FAQ: "It is not possible to distribute a module that integrates a non-GPL compatible library with Drupal" [CITED: drupal.org/about/licensing #13].
   - Recommendation: Tom asks human.tech for an explicit licence (Tom does outreach). Meanwhile develop and UAT `siwe_login_waap` in the clone (criterion 5 is about DDEV staging). If the licence isn't settled by release time, beta5 ships the hardening only and `siwe_login_waap` waits (WAAP-01 is proven in dev but not yet released), or Tom records an explicit accepted risk.
3. **WalletConnect / Reown project ID** (human step if the single-button D-10 is wanted now)
   - Where: Reown (formerly WalletConnect) Cloud, `cloud.walletconnect.com` per WaaP docs. A free project bound to the instance domains. Put it in siwe_login's existing `walletconnect_project_id` setting (per-instance override via settings.php getenv).
   - Without it, ship email/social in the WaaP modal plus the existing wallet button (D-10 fallback).
4. **Stray `1.0.0` tag on drupal.org** (`cc9de18`, older than beta4): ask Tom whether to delete it (`git push origin :refs/tags/1.0.0`). The agent must not; D-04 covers push and tag of beta5 only. Until then it's a mis-click risk in the release form and blocks a future stable `1.0.0` on a different commit.
5. **WaaP staging account for UAT:** no developer signup is required, but the UAT needs a real inbox for the OTP. Tom (or the agent via a disposable inbox Tom approves) signs in at the DDEV site. Is that UAT a `checkpoint:human-verify`? Recommend yes.
6. **README Security sections for safe_smart_accounts and group_treasury (D-16):** these are doc-only commits in two more drupal.org repos, which CONTEXT defers moving onto the path-repo workflow (Phases 22/23). Recommend plain clones in `repos/` (no `switch-clone`, no composer change), a README commit pushed to their dev branches, and no release.

## Environment Availability

| Dependency | Required By | Available | Version | Fallback |
|------------|------------|-----------|---------|----------|
| SSH auth to git.drupal.org | push, tag (D-04) | ✓ (`git.drupal.org`, drupal.org's documented push host, answered; `ssh -T git@git.drupalcode.org` returned no banner, which is expected) | key `@proofoftom` | Tom pushes |
| git.drupalcode.org https clone | plugin `switch-clone` | ✓ | — | — |
| Host PHP | Unit tests, probes | ✓ | 8.3.19 (gmp, bcmath, sodium, mbstring) | DDEV |
| Host Composer | global plugin | ✓ | 2.8.1 | DDEV composer |
| Node | vitest, hashing scripts | ✓ | v24.21.0 | — |
| DDEV + Docker (OrbStack) | Kernel/Functional tests, UAT | ✗ (stopped at research time) | — | `orb start` / `ddev start` (blocking for Kernel/Functional/UAT) |
| `gh` CLI | fetching upstream files | ✓ | — | curl |
| WaaP staging (`https://staging.waap.xyz`) | UAT | ✓ (HTTP 200) | — | — |
| jsDelivr | SDK/ethers delivery | ✓ (CORS `*`) | — | self-host (licence permitting) |
| Reown project ID | `wallet` method | ✗ | — | email/social only + existing SIWE wallet button |
| A real email inbox for WaaP OTP | UAT | human | — | — |

**Missing, no fallback:** DDEV must be started for Kernel/Functional tests and UAT (an explicit plan step).
**Missing, with fallback:** Reown project ID.

## Validation Architecture

### Test Framework
| Property | Value |
|----------|-------|
| Framework | PHPUnit 9.6.34 (Drupal core 10.6.3 base classes); vitest 3.2.4 available (fresh3 root) |
| Config file | `html/core/phpunit.xml` (env-local, gitignored; exists) |
| Quick run command | `ddev exec vendor/bin/phpunit -c html/core/phpunit.xml html/modules/contrib/siwe_login/tests/src/Unit` (also runs on host PHP) |
| Full suite command | `ddev exec vendor/bin/phpunit -c html/core/phpunit.xml html/modules/contrib/siwe_login/tests` |

### Phase Requirements → Test Map
| Req ID | Behavior | Test Type | Automated Command | File Exists? |
|--------|----------|-----------|-------------------|-------------|
| SIWE-04 | Replay of the same (message, signature) after a successful login is rejected (**red on beta4 first**) | Kernel | `… tests/src/Kernel/ReplayTest.php` | ❌ Wave 0 |
| SIWE-04 | Replay with client-supplied fresh `nonce`/`domain` fields is rejected | Kernel | same file, second case | ❌ |
| SIWE-04 | 19 parsing_positive → fields match; 29 parsing_negative → rejected | Unit (dataProvider over fixtures) | `… tests/src/Unit/SpruceidParsingTest.php` | ❌ |
| SIWE-04 | 4 verification_positive pass / 10 verification_negative fail (serializer + verifier, `time`/`domainBinding`/`matchNonce`) | Unit | `… tests/src/Unit/SpruceidVerificationTest.php` | ❌ |
| SIWE-01 | Reused nonce rejected; nonce from another session rejected; nonce issued for another address rejected; expired nonce rejected; rejection happens before ecrecover (spy/mock verifier not called) | Kernel | `… tests/src/Kernel/NonceStoreTest.php` | ❌ |
| SIWE-02 | Wrong domain / wrong URI / wrong chainId / expired / missing expiry / too-long TTL each rejected (one test per case) | Kernel | `… tests/src/Kernel/MessagePolicyTest.php` | ❌ |
| SIWE-03 | EOA login succeeds; eip1271 argent/loopring rejected with "not yet supported" (MockHandler code≠0x); RPC error → rejected | Kernel | `… tests/src/Kernel/ContractWalletTest.php` | ❌ |
| WAAP-01 | POST `{address, loginType, sessionData}` (sandbox-style) to `/siwe/verify` → 4xx and the session stays anonymous | Functional | `… tests/src/Functional/BareAddressLoginTest.php` | ❌ |
| WAAP-01 | A real WaaP-EOA signature over a SIWE message (fixture captured in UAT or via waap-cli) verifies through the same path (clock + nonce seeded) | Kernel | `… modules/siwe_login_waap/tests/src/Kernel/WaapSignatureFixtureTest.php` | ❌ |
| WAAP-01 | Import-map hashes in config match the pinned files | Unit (offline: hashes vs committed list) or manual | `… modules/siwe_login_waap/tests/src/Unit/ImportMapTest.php` | ❌ |
| WAAP-01 | Email/social login end to end in WaaP staging on DDEV | **Manual UAT** (OTP in WaaP iframe; not headless) | checkpoint:human-verify | n/a |
| D-12 | Email clash: link mail sent, confirm in same session attaches address; confirm from another session does not | Functional | `… tests/src/Functional/EmailClashLinkTest.php` | ❌ |
| SEC-01 | THREAT-MODEL.md covers 4 components, STRIDE table, every accepted risk has "Accepted by: Tom Cox, YYYY-MM-DD" | doc check | `grep -c "Accepted by: Tom Cox, 20" .planning/THREAT-MODEL.md` + section grep | ❌ |

### Sampling Rate
- **Per task commit:** Unit suite (seconds, host or DDEV)
- **Per wave merge:** full siwe_login suite in DDEV
- **Phase gate:** full suite green + `19-REPLAY-RED.txt` (assertion failure on beta4) and `19-REPLAY-GREEN.txt` saved + UAT recorded, before `/gsd-verify-work`

### Wave 0 Gaps
- [ ] `tests/fixtures/spruceid/*.json` + `README.md` (source URL, SHA `911f6f2c73ef24deac73fec2f6b84930721d2fb4`, MIT election, date)
- [ ] Kernel test base/trait: installs `user` schema, creates `field_ethereum_address` storage+field, sets `siwe_login.settings` (`expected_domain`, `expected_uri`, `chain_id`), provides an elliptic-php signing helper with a fixed test private key
- [ ] `ReplayTest.php` written against beta4's surface, committed alone (D-06)
- [ ] Optional: `.gitlab-ci.yml` (drupal.org GitLab CI template) so tests also run on drupal.org
- [ ] WaaP loader spike (A13): static page + six-URL import map, `/evm` `initWaaP({environment:'staging'})` → `login()` → modal → `personal_sign`. Run it before the siwe_login_waap loader task

## Security Domain

### Applicable ASVS Categories
| ASVS Category | Applies | Standard Control |
|---------------|---------|-----------------|
| V2 Authentication | yes | EIP-4361 + EIP-191 ecrecover (elliptic-php); single-use bound nonce; no address-only auth |
| V3 Session Management | yes | Drupal session; `user_login_finalize()` regenerates the session ID; PrivateTempStore owner binding |
| V4 Access Control | yes | Existing route access; contract wallets fenced; account linking needs inbox + same-session proof |
| V5 Input Validation | yes | Strict EIP-4361 parser (vector-driven), RFC 3339 dates, EIP-55, RFC 3986 URIs; JSON content type |
| V6 Cryptography | yes | Never hand-roll: elliptic-php, keccak, `Crypt::hmacBase64`, `hash_equals`, `random_bytes(16)` nonces (existing `generateNonce()`) |
| V14 Config / supply chain | yes | Pinned versions + SRI (import-map `integrity`, libraries.yml `attributes`) |

### Known Threat Patterns for this stack
| Pattern | STRIDE | Standard Mitigation |
|---------|--------|---------------------|
| Signature replay | Spoofing | Server nonce, single use, session+address bound, consumed pre-verify |
| Cross-domain signature reuse | Spoofing | Domain + URI from the signed text checked against config |
| Signature malleability (high-s) | Tampering | Harmless with single-use nonces; optionally reject s > n/2 |
| Account-linking confusion | Elevation | Inbox proof + initiating-session binding |
| CDN compromise | Tampering | SRI with pinned exact versions |
| RPC spoofing/outage | Tampering/DoS | RPC used only to word rejections; fail closed |

## Sources

### Primary (HIGH confidence)
- beta4 code, Read this session: `html/modules/contrib/siwe_login/src/Service/SiweMessageValidator.php` (108-130, 195-198, 238, 261-269), `src/Controller/SiweAuthController.php` (74-97, 102-259), `src/Service/SiweAuthService.php` (94-113), `config/install/siwe_login.settings.yml` (1-14), `siwe_login.libraries.yml` (1-27); EmailVerificationForm/Controller, EthereumUserManager read via shell
- Drupal core, Read: `core/lib/Drupal/Core/TempStore/PrivateTempStore.php` (87, 104-147, 219-227), `core/tests/bootstrap.php` (22-27), `core/modules/page_cache/src/StackMiddleware/PageCache.php` `storeResponse()`
- fresh3, Read: `composer.json` (1-40), `html/sites/default/settings.php` (76-95), `.gitignore` (1-46)
- drupal.org git (read-only): `git ls-remote https://git.drupalcode.org/project/siwe_login.git`; `ssh -T git@git.drupal.org`; packages.drupal.org p2 `drupal/siwe_login.json`
- 1.0.x diff: `git diff 1.0.0-beta4 origin/1.0.x` in `/Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/siwe_login` (HEAD `39d0642`)
- spruceid/siwe `test/*.json` @ `911f6f2c73ef24deac73fec2f6b84930721d2fb4` (raw.githubusercontent), plus the probe of the beta4 parser against them
- joachim-n plugin `README.md` and `Command/SwitchPackageToGitClone.php` (GitHub API)
- `@human.tech/waap-sdk@2.4.2` dist files (jsDelivr static), npm metadata, sha384 hashes computed this session

### Secondary (MEDIUM confidence)
- docs.waap.human.tech: `/for-apps/start`, `/for-apps/methods/evm`, `/sdk-reference`, `/cli-reference`; Context7 `/websites/wallet_human_tech`
- drupal.org docs: creating-a-project-release, release-naming-conventions, including-3rd-party-libraries, policy-on-3rd-party-assets, /about/licensing
- esmodules.com browser-support matrix; Shopify engineering post (import-map integrity); Chrome 127 beta blog

### Tertiary (LOW confidence)
- testmuai import-maps article (Safari 18.4 for `integrity`, conflicts with esmodules.com's 18)

## Metadata

**Confidence breakdown:**
- Standard stack: HIGH for in-repo pieces; MEDIUM for WaaP (docs + dist inspection, not run in a browser)
- Architecture: HIGH for the validator/nonce design (directly from code and vectors); MEDIUM for the import-map loader (mechanism verified, not exercised)
- Pitfalls: HIGH (most observed directly: double validation, client-field merge, eager Web3, stray tag, plugin `exec` update)
- Licensing/WaaP account behaviour: LOW/open (Open Q2, Q3, A5, A6)

**Research date:** 2026-11-03
**Valid until:** ~2026-11-17 for WaaP (SDK publishes often; a `2.4.3-staging` is already tagged, so re-pin and re-hash at execution); ~2026-12-03 for the rest
