# Project Research Summary

**Project:** v3.0 Web3 Treasury & Identity (hardening the LocalNodes web3 stack)
**Domain:** Production-grade web3 on Drupal 10.6 / Open Social — SIWE wallet identity, Safe smart-account treasuries bound to Drupal Groups, on-chain balance reads (handles **identity + funds**)
**Researched:** 2026-05-31
**Confidence:** HIGH

## Executive Summary

This milestone does not green-field anything — it **hardens four existing prototype modules** (`siwe_login`, `safe_smart_accounts`, `group_treasury`/`social_group_treasury`) from "demo that logs in and shows a fake treasury" to "production-grade identity + funds." The prototypes have strong Drupal scaffolding (the genuine differentiator: a real Safe bound to a Drupal Group as first-class, access-controlled, ENS-humanized content inside Open Social) but a hollow on-chain truth layer: the SIWE nonce is never consumed (trivially replayable), the entire Safe PHP layer is mock-by-default (`mock_mode` defaults TRUE, fabricating addresses/balances/"confirmed" statuses via `crc32`), balances overflow PHP floats, signatures are stored unverified, and there are **zero tests**. The expert way to build this is well-established and the four research dimensions agree on it tightly.

The recommended approach has one architectural spine: **signing keys never touch PHP.** All writes (Safe deploy / sign / execute) happen client-side in the user's wallet via `@safe-global/protocol-kit@7` (viem-based, no ethers); PHP only *reads* chain state and *records/tracks* what the browser reports — and confirms terminal tx state itself via `eth_getTransactionReceipt`, never trusting the browser's word. The reads run through a single new ~120-line `EthRpcClient` (plain Guzzle JSON-RPC, no `web3p/web3.php`) plus `brick/math` for all uint256/wei arithmetic (strings end-to-end, gmp-free). This shared read layer lives at the **base of the existing dependency chain** (`siwe_login`), so balances, ERC-20 decimals, real tx receipts, and verified ENS reverse-resolution all consume it with zero new dependency edges and no cycles.

The dominant risk is that this is **identity + money code with zero tests on an unresolvable dependency tree.** Three drifting module copies, a stale `composer.lock`, an over-strict `ext-gmp` require, and a `replace: {"web3p/web3.php": "*"}` hack mean fixes can't even be reliably *verified* today — so the work must open with a foundational deps-hygiene/consolidation phase, and TDD must be woven through every subsequent phase, not appended at the end. The two highest-leverage early wins are cheap: the SIWE nonce-replay fix (pure PHP, no RPC, gates all of identity) and the shared `EthRpcClient` (unblocks balances, ENS, receipts, and Safe reads). The deepest-risk work — the client/server signing boundary, the Safe Transaction Service API-key migration (the unauthenticated public API was retired 2025-10-27), the tx state machine with finality — comes last and should carry a "needs deeper research" flag.

## Key Findings

### Recommended Stack

See [STACK.md](STACK.md). The stack is deliberately **dependency-light and gmp-free**: keep the working crypto (`elliptic-php` runs on bcmath despite over-strict metadata; never swap working crypto), replace `web3p/web3.php` with a tiny Guzzle JSON-RPC client, and standardize all bignum math on `brick/math` (no extension required). On the JS side, `protocol-kit@7` dropped ethers and runs on viem internally — the milestone-context "ethers.js" assumption is now stale; do not add ethers alongside viem.

**Core technologies:**
- **`EthRpcClient` (NEW, ~120 lines over `guzzlehttp/guzzle@^7.10`)**: server-side `eth_getBalance`/`eth_call`/`eth_getTransactionReceipt` — modern Guzzle aligns on `psr/http-message ^2` (same as Open Social's oauth2-server), which is what *resolves* the historic conflict `web3p/web3.php` caused.
- **`brick/math@^0.17`**: all uint256/wei/token-decimal math as strings — no ext requirement (pure-PHP fallback), overflow-proof, has `BigDecimal` for decimal scaling. The clean gmp-free answer.
- **`@safe-global/protocol-kit@^7.2` + `@safe-global/api-kit@^4.2` + `@safe-global/types-kit@^3.1` + `viem@^2.21` (client-side JS)**: deploy / sign (EIP-712) / execute in the browser. v7 is viem-based, no ethers, no server-held key.
- **`drupal/core-dev` pinned to `^10.6` (NOT `*`)**: keeps PHPUnit at 9.x to match 10.6 core — the latest core-dev pulls PHPUnit 11 and breaks against 10.6 test base classes. Plus `vitest@^3` for the Safe JS bridge.
- **KEEP as-is:** `simplito/elliptic-php` (secp256k1 recovery, runs on bcmath), `kornrunner/keccak` (pure PHP). Relax elliptic-php's `ext-gmp` metadata at source; ship `ext-bcmath`, not `ext-gmp`.

### Expected Features

See [FEATURES.md](FEATURES.md). The differentiator is **not** re-implementing Safe — it is binding a real Safe to a Drupal Group as first-class, access-controlled, ENS-humanized content. Keep that scaffolding; rebuild the on-chain truth layer beneath it.

**Must have (table stakes / the "production-grade" bar):**
- Single-use, address/session-bound SIWE nonce — *the named security bug; cheapest high-value fix*
- Domain + chainId + expiry binding in `SiweMessageValidator` (recovery already works; field-binding is the gap)
- Real Safe creation + config read (owners/threshold/nonce) via client-side Protocol Kit + JSON-RPC
- Real propose → sign(n/m) → execute flow with client-side signing; server-confirmed receipts
- Real native ETH + ERC-20 balances with bignum math (no PHP floats; read `decimals()` per token, never hardcode 18)
- **Remove mock mode from the runtime** (mocks → test fixtures only) — fabricated "your money moved" UI is catastrophic
- Error/edge states: wallet reject (4001), wrong network, tx failed/reverted, RPC down (never a silent `0`)
- Test suites (Unit/Kernel/Functional) across all three modules — zero today; unshippable for identity/funds
- Consolidate to one canonical source per module; clean deps at source

**Should have (competitive / add after validation):**
- Verified ENS reverse-resolution for display (reverse-then-forward, reject mismatch) — humanizes identity, removes the abandoned `web3p` dep
- Group-role → Safe-owner **drift indicator** (read both layers, show the diff; never auto-sync)
- Transaction history view (read from Transaction Service / on-chain events)

**Defer (v3.x / later milestone):**
- Fiat conversion of balances (feature-flagged, indicative-only)
- ENS avatars, owner-management UI, multiple wallets per user (account-takeover surface)
- On-chain governance / Snapshot / Zodiac voting — explicitly the *next* milestone; keep the data model ready, build no voting
- Server-side relaying / gas sponsorship / paymasters — owners pay their own gas in v3.0

**Anti-features the requirements must mark out of scope:** server-side custody of keys (custodial honeypot), mock-mode-as-runtime fallback, full multi-chain portfolio aggregation, custom in-house multisig contracts, ENS-name-as-source-of-truth identity, auto-rotating Safe owners on Drupal role changes.

### Architecture Approach

See [ARCHITECTURE.md](ARCHITECTURE.md). This is an *integration* architecture governed by one fact: the four modules already form a **clean linear dependency chain** (`siwe_login ← safe_smart_accounts ← group_treasury ← social_group_treasury`), with `localnodes_web3` as a thin, service-less aggregator at the top. Anything placed in `siwe_login` (the base) is reachable by everything above it with zero new edges — which is exactly where the shared read layer must live. Three rules: signing keys never reach PHP; there is exactly one server-side read path; that path sits at the base of the chain.

**Major components:**
1. **`EthRpcClient` (NEW) + `brick/math`** — single Guzzle JSON-RPC + bignum layer; lives in `siwe_login` (base) so ENS, balances, Safe reads, and tx receipts all consume `@siwe_login.eth_rpc_client` without cycles.
2. **`NonceStore` (NEW) + `SiweMessageValidator`** — single-use nonce in `PrivateTempStore` (session-bound by construction, address-bound on consume, atomic check-and-delete), plus domain/uri/chainId/expiry field-binding.
3. **`SafeReadService` (un-mocked) + Safe JS bridge (protocol-kit@7) + write endpoints** — PHP reads owners/threshold/receipts; browser deploys/signs/executes; the existing GET-reads / POST-writes (CSRF-guarded) routing boundary already exists and is hardened, not invented.
4. **`BalanceService` (NEW) + `GroupTreasuryService` (keep) + drift surface** — ETH+ERC-20 balances with cache + "last updated"; the Group↔Safe binding stays; Drupal-permission vs on-chain-ownership kept as two explicit reconciled layers.

### Critical Pitfalls

See [PITFALLS.md](PITFALLS.md) — 21 pitfalls, ordered by severity because this touches identity and money. Top items:

1. **SIWE nonce never consumed/bound (replay → account takeover) [PROTOTYPE BUG]** — issue into `PrivateTempStore`, atomic check-and-delete on verify, bound to session + claimed address; reject reuse before signature recovery. Don't rely on signature uniqueness (ECDSA is malleable — the nonce is the replay control).
2. **Mock-as-runtime: fabricated addresses/balances/"confirmed" statuses [PROTOTYPE BUG]** — remove `mock_mode` from runtime entirely; mocks live only in `tests/`; RPC-down shows an explicit error, never fabricated data or a silent `0`. CI grep gate for `mock_mode`/`crc32`/random-address outside `tests/`.
3. **Server-side custody of a signing key** — non-negotiable rule: all signing is client-side; no `PRIVATE_KEY`/`MNEMONIC` in env/Key/State; any PR adding `eth_sendRawTransaction` from PHP is rejected.
4. **Trusting client-posted signatures / tx hashes [PROTOTYPE BUG]** — verify every signature server-side (recover, confirm current on-chain owner, EIP-712 hash match, low-s/valid-v) before persisting; resolve "executed" from `eth_getTransactionReceipt`, never from a request param.
5. **Integer/float corruption of wei + ERC-20 `decimals` assumed 18 [PROTOTYPE BUG]** — `brick/math` strings end-to-end; ban `hexdec`/`(int)`/`(float)` near balances; read `decimals()` per token (USDC=6, WBTC=8).
6. **Stale Safe Transaction Service assumptions** — public API retired 2025-10-27; unauth is exploration-only (2 RPS / 5k req/mo). Adopt API Kit v2 + API key (stored via Key/State + env, never in exported config) or self-host. A real dependency decision.

## Implications for Roadmap

The cross-dimension agreement is unusually tight: STACK, ARCHITECTURE, and PITFALLS independently converge on the same phase skeleton, driven by (a) the module dependency chain — build the base first, (b) the FEATURES dependency graph — nonce gates SIWE, the shared read layer gates balances/receipts/ENS, real Safe creation gates propose/sign/execute, and (c) the "deps hygiene first" instinct. Suggested phase structure:

### Phase 0: Dependency Hygiene & Consolidation
**Rationale:** Foundational — unblocks *everything*. You cannot reliably TDD identity + funds code on an unresolvable, non-reproducible tree. All three deep-research dimensions name this as the hard prerequisite (Pitfall 20).
**Delivers:** Three drifting module copies consolidated to one canonical source; `web3p/web3.php` dropped from `siwe_login` upstream → `replace` hack removed; `elliptic-php` `ext-gmp` relaxed at source (`require`→`suggest`); `brick/math` added; `core-dev` pinned `^10.6`; `composer.lock` regenerated; ship `ext-bcmath` not `ext-gmp`; secrets pattern (Key/State + `getenv()`) established for the forthcoming `SAFE_API_KEY`.
**Avoids:** Pitfall 20 (drift + stale lock + ext-gmp), Pitfall 11 (secrets in config) — pattern set here.

### Phase 1: SIWE Hardening (nonce, field-binding, session)
**Rationale:** Cheapest, highest-security fix; gates all of identity; pure-PHP (no RPC) so fast to TDD; lives in the base module. Do it first.
**Delivers:** `NonceStore` over `PrivateTempStore` (single-use, session+address-bound, atomic consume); `SiweMessageValidator` field-binding (domain/uri/chainId/expiry); no account creation pre-verify; session regenerated on login; clean 4001-rejection handling. EIP-1271 smart-wallet login is **either in scope (chainId-scoped `eth_call`, session bound to address not verdict) or explicitly fenced** — an open product decision (see below).
**Avoids:** Pitfalls 1, 2, 4, 19 (and 3 if EIP-1271 fenced/scoped).

### Phase 2: Shared `EthRpcClient` + bignum read layer
**Rationale:** The single highest-leverage new component; base-of-chain, so it must exist before any consumer. Build with Guzzle `MockHandler` tests.
**Delivers:** `EthRpcClient` (`eth_getBalance`/`eth_call`/`eth_getTransactionReceipt`/`eth_blockNumber`) with `brick/math` parsing; one canonical RPC endpoint resolution (env-overridable `ETHEREUM_PROVIDER_URL`); the RPC error contract (try/catch → cached last-known + explicit state, never silent `0`).
**Uses:** `guzzlehttp/guzzle@^7.10`, `brick/math` (STACK). **Implements:** the base-of-chain shared read path (ARCHITECTURE component 1).

### Phase 3: ENS reverse-resolution on the RPC client
**Rationale:** First real consumer of `EthRpcClient` — proves the client; replaces the now-dependency-free `EnsResolver`; adds verified identity display.
**Delivers:** `EnsService` (reverse-resolve address→name, then forward-verify name→address, reject mismatch; ENSIP-12 avatar). Server-side verification replaces trusting the client-supplied `ens:` field.
**Avoids:** ENS impersonation (`vitalik.eth` spoof); removes the abandoned `web3p` dep.

### Phase 4: Treasury balances — ETH + ERC-20 (`group_treasury`)
**Rationale:** Read-only, isolated, restarts the abandoned feature; consumes the proven client; no signing complexity → good momentum before the hard Safe write flow.
**Delivers:** `BalanceService` (ETH via `eth_getBalance`; ERC-20 `balanceOf`/`decimals`/`symbol` via `eth_call`; `brick/math` scaling; per-network configured token list; cache 30–60s + "last updated" + manual refresh).
**Avoids:** Pitfalls 8 (float overflow), 9 (decimals=18), 13 (RPC-down → `0`).

### Phase 5: Safe JS bridge upgrade + `SafeReadService` un-mock (real Safe creation)
**Rationale:** First of the two deep-risk phases. Establishes the client/server signing boundary and real on-chain reads; real Safe creation must precede propose/sign/execute.
**Delivers:** `protocol-kit@7`/viem bundle regenerated (no ethers); chainId/contracts/RPC supplied via `drupalSettings` (de-hardcode `SEPOLIA_CHAIN_ID`/`11155111`); `SafeReadService` reads owners/threshold/nonce via `eth_call`; client-side deploy with PHP recording address/tx; vitest specs for the JS helpers.
**Avoids:** Pitfalls 5 (server key custody — rule established here), 10 (begin mock removal), 18 (one-Safe-one-chain, wrong-network prompt).

### Phase 6: Real propose → sign(n/m) → execute + Safe Tx Service (API key) + state machine
**Rationale:** The hardest flow; depends on Phase 5 (real Safe + reads) and the API-key endpoint migration. Write endpoints already CSRF-guarded — wire real persistence + server-confirmed receipts.
**Delivers:** Server-side signature verification (recover + on-chain owner check + EIP-712 hash match + low-s/valid-v); Safe Transaction Service via API Kit v2 + API key (or self-host decision); state machine (Draft→Proposed→AwaitingSignatures(n/m)→Executable→Executing→Executed/Failed) with **server-confirmed** terminal state via receipts; tx reconciliation in a **Queue worker + `lock`** (not the render path); finality/confirmation-depth policy; runtime `mock_mode` deleted.
**Avoids:** Pitfalls 6 (trust client data), 12 (Safe API retired), 14 (tight polling), 15 (reorg/finality), 16 (CSRF).

### Phase 7: Group↔owner drift surface + treasury-tab polish
**Rationale:** Top of the chain; needs real on-chain owner reads (Phase 5) and the balance view (Phase 4). Keeps the two layers explicit; no auto-sync.
**Delivers:** Drift indicator (Drupal signers vs on-chain owners, read both / show diff / never mutate); entity access handlers with correct cache contexts/tags (cross-Group denial; no cross-user cache leak); treasury tab unifying propose/balances/history.
**Avoids:** Pitfalls 7 (permission vs ownership), 17 (broken/uncached access).

### Phase Ordering Rationale

- **Dependency-chain order:** the shared read layer (`EthRpcClient`) must exist in the base (`siwe_login`) before `SafeReadService` (Phase 5) or `BalanceService` (Phase 4) can consume it; consumers sit higher in the chain.
- **Feature dependency graph:** nonce gates production-safe SIWE; the shared read layer gates balances + receipts + verified ENS; real Safe creation gates the propose/sign/execute flow.
- **Risk-front-loading of cheap wins:** Phases 0–4 are low-risk, isolated, and largely parallelizable across the base; the two highest-value early fixes (nonce, RPC client) are also among the cheapest. The deep-risk signing/state-machine work (5–6) lands last, after the read foundation it depends on is proven.
- **TDD is woven through every phase**, not a trailing phase — each hardening item lands as a failing-then-passing test (Pitfall 21). Phase 0 is the prerequisite that makes that TDD reproducible at all.

### Research Flags

Phases likely needing deeper research during planning (`/gsd:research-phase`):
- **Phase 5 (Safe JS bridge + reads):** the client/server signing boundary, `protocol-kit@7`/viem migration (ethers removal), `drupalSettings` contract, deterministic-Safe deployment + contract addresses per chain. Verify against current Safe SDK docs at planning time.
- **Phase 6 (propose/sign/execute + Tx Service):** the Safe Transaction Service **API-key migration** (config model changes from per-network `safe_service_url` to API key + chainId via API Kit v2; or self-host), EIP-712 Safe-tx-hash verification, tx state machine, finality/confirmation-depth, Queue/Lock reconciliation. Highest-risk phase.

Phases with standard, well-documented Drupal patterns (skip research-phase):
- **Phase 0** (composer/deps hygiene), **Phase 1** (PrivateTempStore + SIWE field-binding — patterns documented), **Phase 2** (Guzzle JSON-RPC + brick/math), **Phase 4** (cached service reads), **Phase 7** (entity access handlers + cache contexts — established `drupal-skills` patterns). EIP-1271 within Phase 1 is the one sub-item that may warrant a focused check if kept in scope.

## Confidence Assessment

| Area | Confidence | Notes |
|------|------------|-------|
| Stack | HIGH | Versions verified via npm registry, Packagist API, GitHub source, Context7 Safe docs. `core-dev`/PHPUnit-9 constraint is MEDIUM (version line confirmed across drupal.org issues; exact 10.6 pin inferred). |
| Features | HIGH | SIWE/ENS/Safe behaviors verified against official docs; every prototype gap verified by direct source inspection of this repo on 2026-05-31. |
| Architecture | HIGH | Grounded in direct inspection of all four modules' `.info.yml`/`.services.yml`/`.routing.yml`; dependency chain and existing CSRF GET/POST boundary confirmed verbatim. |
| Pitfalls | HIGH | EIP-4361, EIP-1271, EIP-2/ECDSA malleability, Safe API-key retirement, and Drupal CSRF/access mechanics all verified against official docs; prototype bugs confirmed in source. |

**Overall confidence:** HIGH

### Gaps to Address — open product decisions requirements must resolve

These are not research gaps (the research is conclusive on the mechanics) but **product decisions** the requirements author must settle, because each changes scope or config:

- **EIP-1271 smart-contract-wallet login: in scope or fenced?** The product targets Safe-owning users, so EOA-only login excludes exactly them — but EIP-1271 is a mutable, non-pure on-chain check (session must bind to address, re-verify on sensitive actions) and adds a chainId-scoped `eth_call` in Phase 1. **Decide explicitly**; if out of scope, fail closed with a clear "smart-contract wallets not yet supported" message. *Affects Phase 1 scope.*
- **Safe Transaction Service: API key vs self-host?** The public API retired 2025-10-27; production needs either an API Kit v2 key from the Safe Dashboard (stored via Key/State + env, never in exported config) or a self-hosted service. This changes `safe_smart_accounts`' config model from per-network `safe_service_url` to API-key + chainId. *Affects Phase 6 config + Phase 0 secrets plumbing.*
- **Confirmation/finality depth policy.** What confirmation depth declares a treasury spend "final"? Sepolia (the default, where reorgs are rare and one-confirmation may be acceptable with a clear "testnet" label) vs mainnet (deeper, configurable). One-confirmation-final on mainnet risks phantom-spend UX after reorgs. *Affects Phase 6 state machine; should be per-network config.*

## Sources

### Primary (HIGH confidence)
- **Direct source inspection of this repo (2026-05-31)** — `siwe_login` (nonce never consumed/bound; `EnsResolver` built with `new Web3()` not DI), `safe_smart_accounts` (`isMockMode()` defaults TRUE, `crc32` fake statuses, `validateSignatures()` returns TRUE, real Tx-Service path mock-gated; routing already splits CSRF-guarded POST writes from GET reads; `SEPOLIA_CHAIN_ID`/`11155111` hardcoded in JS), `group_treasury` (strong Group↔Safe binding; role subscribers = drift-conflation risk); all four `.info.yml` confirm the linear dependency chain.
- [EIP-4361 / Sign-In with Ethereum security (login.xyz)](https://docs.login.xyz/) — single-use/address/domain-bound nonce; domain/chainId binding; EIP-191 EOA vs EIP-1271 contract wallets (resolved from chainId, not pure); sessions bound to address; HTTPS.
- [Safe Docs — Protocol Kit / API Kit / How to use API Keys](https://docs.safe.global) (Context7 `/safe-global/safe-docs`) — `Safe.init({provider, signer, safeAddress})`, v7 viem/no-ethers, propose→confirm→execute; **public Transaction Service retired 2025-10-27**, API key + `api.safe.global/tx-service/<chain>` + 2 RPS/5k-mo unauth.
- [EIP-2 + OpenZeppelin ECDSA.sol](https://eips.ethereum.org/EIPS/eip-2) — ECDSA malleability; `ecrecover` accepts high-s; enforce low-s/valid-v where signatures are stored.
- [ENS Front-End Design Guidelines + ENSIP-3/12](https://docs.ens.domains/) — reverse-then-forward verification to prevent impersonation; avatar text records.
- [Drupal CSRF access checking + PrivateTempStore API](https://www.drupal.org/docs/8/api/routing-system/access-checking-on-routes/csrf-access-checking) — `_csrf_request_header_token: 'TRUE'`, `/session/token`, non-safe-methods/cookie-auth only; session-scoped per-user nonce store.
- **Packagist / npm registry / GitHub source** — `simplito/elliptic-php@1.0.12` (declares `ext-gmp`, runs on bcmath via `bigint-wrapper-php`), `brick/math@0.17.2` (no ext require), `guzzlehttp/guzzle@7.10.5` (`psr/http-message ^2`), `@safe-global/protocol-kit@7.2.0` (viem, no ethers peer), `web3p/web3.php@0.3.2` (psr ^1 + ReactPHP — the conflict source).

### Secondary (MEDIUM confidence)
- [Packagist `drupal/core-dev` + Drupal.org PHPUnit-in-Drupal docs](https://packagist.org/packages/drupal/core-dev) — latest core-dev requires PHPUnit `^11.5`; Drupal 10.x core ships PHPUnit 9.x → pin `^10.6` (version line confirmed across issues; exact 10.6 constraint inferred).
- [QuickNode — ERC-20 balance via RPC](https://www.quicknode.com/guides/quicknode-products/apis/how-to-look-up-wallet-balance-of-an-erc20-token-using-rpc-api) — `balanceOf` selector `0x70a08231`, hex→int, per-token decimals.
- [Vitest comparisons](https://vitest.dev/guide/comparisons.html) — vitest as default for ESM/viem/Safe-SDK TS testing.

### Tertiary (LOW confidence)
- None. All findings trace to official docs, verified package metadata/source, or direct inspection of this repository.

---
*Research completed: 2026-05-31*
*Ready for roadmap: yes*
