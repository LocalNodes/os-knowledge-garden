# Architecture Research

**Domain:** Production-grade web3 integration on Drupal 10.6 / Open Social — how v3.0 features (SIWE identity, Safe smart-account treasuries, on-chain balances) wire into the existing four-module stack
**Researched:** 2026-05-31
**Confidence:** HIGH (grounded in direct source inspection of all four modules in this repo + verified STACK/FEATURES siblings)

> Scope: this is an *integration* architecture, not a green-field one. The question is "where do the new pieces (shared RPC read layer, real Safe JS path, bignum balances, fixed nonce) attach to the modules that already exist, and in what order do we build them?" Every recommendation is checked against the actual module wiring (`.services.yml`, `.routing.yml`, `.info.yml`) read on 2026-05-31. This replaces the stale v2.0 (onboarding-frontend) ARCHITECTURE.md, preserved in git history.

---

## Standard Architecture

### The governing constraint: the existing dependency chain

The four modules already form a **clean linear dependency chain** (verified in `.info.yml`):

```
siwe_login                 (base — depends only on drupal:user, drupal:system)
   ▲
   └── safe_smart_accounts  (depends: drupal:user, siwe_login)
          ▲
          └── group_treasury        (depends: group, safe_smart_accounts)
                 ▲
                 └── social_group_treasury  (depends: group_treasury, social_group)
```

`localnodes_web3` is just an **aggregator** that depends on all four; it owns no services. This chain is the single most important architectural fact for the integration: **anything placed lower in the chain (in `siwe_login`) is visible to everything above it, and nothing above can be depended on by something below without creating a cycle.** That is what dictates where the shared read layer lives.

### System Overview (target state)

```
┌──────────────────────────────────────────────────────────────────────┐
│  BROWSER (wallet owner's machine)                                      │
│  ┌────────────────┐  ┌──────────────────────────────────────────┐     │
│  │ siwe-login.js  │  │ safe JS bridge (protocol-kit@7 + viem)    │     │
│  │ (sign message) │  │ deploy / sign(EIP-712) / execTransaction  │     │
│  └───────┬────────┘  └───────────────────┬──────────────────────┘     │
│          │ POST nonce+sig                │ POST tx hash / safe addr    │
│          │ (verify)                      │ (CSRF header token)         │
└──────────┼───────────────────────────────┼──────────────────────────┘
           │                               │      ▲ drupalSettings:
           ▼                               ▼      │  {rpcUrl, chainId, contracts}
┌──────────────────────────────────────────────────────────────────────┐
│  DRUPAL / PHP  (server — NEVER holds a signing key)                    │
│                                                                        │
│  ┌──────────────┐   ┌──────────────────────┐   ┌───────────────────┐  │
│  │ SiweAuth     │   │ SafeDeployment /     │   │ GroupTreasury     │  │
│  │ Controller   │   │ SafeTransaction      │   │ Controller / tab  │  │
│  │ (verify)     │   │ Controller (track)   │   │ (balances view)   │  │
│  └──────┬───────┘   └──────────┬───────────┘   └─────────┬─────────┘  │
│         │                      │                         │            │
│  ┌──────▼───────┐   ┌──────────▼───────────┐   ┌─────────▼─────────┐  │
│  │ NonceStore   │   │ SafeReadService      │   │ BalanceService    │  │
│  │ (PrivateTemp │   │ (owners/threshold/   │   │ (ETH + ERC-20,    │  │
│  │  Store)      │   │  nonce + tx receipts)│   │  brick/math)      │  │
│  └──────────────┘   └──────────┬───────────┘   └─────────┬─────────┘  │
│  ┌──────────────┐              │                         │            │
│  │ EnsService   │◄─────────────┼─────────────────────────┘            │
│  │ (reverse-res)│              │                                      │
│  └──────┬───────┘              │                                      │
│         │       ╔══════════════▼═══════════════╗                      │
│         └──────►║  EthRpcClient  (NEW, shared)  ║  +  Brick\Math      │
│                 ║  Guzzle JSON-RPC, ~120 lines  ║     (uint256/wei)   │
│                 ╚══════════════╤═══════════════╝                      │
│   lives in siwe_login (base of the chain)                            │
└────────────────────────────────┼─────────────────────────────────────┘
                                  │ JSON-RPC (eth_getBalance, eth_call,
                                  │           eth_getTransactionReceipt)
                                  ▼
        ┌─────────────────────────────────────────────────┐
        │  EVM RPC (Pocket Network portal, Sepolia)        │
        │  Safe Transaction Service (api.safe.global,      │
        │     API-key, chainId-routed) — multisig propose  │
        └─────────────────────────────────────────────────┘
```

Three rules this diagram encodes, all derived from the existing code + the sibling STACK/FEATURES research:

1. **Signing keys never reach PHP.** Every write (deploy, sign, execute) happens in the browser via protocol-kit; PHP only *reads* chain state and *records* what the browser reports. (FEATURES anti-feature #1; STACK decision #1.)
2. **There is exactly one server-side read path.** `EthRpcClient` + `brick/math` is the single JSON-RPC + bignum layer; ENS, balances, Safe config, and tx receipts all consume it. (FEATURES "highest-leverage new component.")
3. **The read path sits at the base of the dependency chain** (`siwe_login`) so all three upper modules can use it without a cycle.

### Component Responsibilities

| Component | Responsibility | New / Modified | Lives in |
|-----------|----------------|----------------|----------|
| **`EthRpcClient`** (NEW) | Thin Guzzle JSON-RPC client: `eth_getBalance`, `eth_call`, `eth_getTransactionReceipt`, `eth_blockNumber`. Returns raw hex; no business logic. | **NEW** | `siwe_login` (base) |
| **`EnsService`** (rebuild of `EnsResolver`) | Reverse-resolve address→name, then forward-verify name→address; avatar text record. Consumes `EthRpcClient`. | **MODIFIED** (rebuilt on RPC client, drop web3.php) | `siwe_login` |
| **`NonceStore`** (NEW) | Issue single-use, session+address-bound nonce into `PrivateTempStore`; atomic check-and-consume on verify. | **NEW** (replaces broken cache nonce) | `siwe_login` |
| `SiweMessageValidator` | Field binding (domain/uri/chainId/expiry) + secp256k1 recovery. Now reads/consumes nonce via `NonceStore`. | **MODIFIED** (inject `NonceStore`; stop `new EnsResolver()`) | `siwe_login` |
| `SiweAuthController` | HTTP entry for nonce issue + verify. Move nonce persistence out of controller into `NonceStore`. | **MODIFIED** | `siwe_login` |
| **`SafeReadService`** (rebuild of `SafeBlockchainService` read methods) | `getSafeConfiguration` (owners/threshold/nonce via `eth_call`), `getTransactionStatus` (via `eth_getTransactionReceipt`). Consumes `EthRpcClient`. | **MODIFIED** (un-mock; delegate to RPC client) | `safe_smart_accounts` |
| `SafeApiService` | Propose/confirm via **Safe Transaction Service** — now API-key + `api.safe.global`/chainId (public API retired 2025-10-27). | **MODIFIED** (re-target endpoint + auth) | `safe_smart_accounts` |
| Safe JS bridge (`safe-sdk-manager.js`, `safe-deployment.js`, `transaction-manager.js`) | Client-side deploy/sign/execute with protocol-kit@7 (viem). Reads RPC/chain/contracts from `drupalSettings`; POSTs results back. | **MODIFIED** (upgrade SDK, drop ethers, de-hardcode chainId) | `safe_smart_accounts` (JS) |
| Safe write endpoints (`update-deployment`, `sign`, `execute`) | Receive browser-reported tx hash / safe address; persist to `SafeAccount`/`SafeTransaction` entities; advance state machine. Already CSRF-guarded. | **MODIFIED** (persist real data; remove mock branch) | `safe_smart_accounts` |
| **`BalanceService`** (NEW — restarts abandoned feature) | ETH (`eth_getBalance`) + ERC-20 (`balanceOf`/`decimals`/`symbol` via `eth_call`); scale with `brick/math`; cache + "last updated". Consumes `EthRpcClient`. | **NEW** | `group_treasury` |
| `GroupTreasuryService` / `GroupSafeAccount` relation plugin | Bind one Safe to one Group as a Group-relationship entity; treasury tab. **Keep — the differentiator.** | **UNCHANGED** (consume `BalanceService`) | `group_treasury` |
| Group↔owner reconciliation | Surface *drift* between Drupal role-holders and on-chain Safe owners; never auto-sync. | **MODIFIED** (explicit drift surface, not auto-rotate) | `group_treasury` |
| `social_group_treasury` | Open Social theme/block glue. | **UNCHANGED** | `social_group_treasury` |

---

## The five answers (the questions this milestone must settle)

### (1) Where the shared `EthRpcClient` / read layer lives — and why no cycles

**Decision: `EthRpcClient` and `BalanceService`-style read primitives live in `siwe_login` (the base of the chain), exposed as DI services. `EnsService` (its first consumer) also lives there. `SafeReadService` and `BalanceService` live in their own modules and *consume* `EthRpcClient` via `@siwe_login.eth_rpc_client`.**

Why `siwe_login` and not a new shared module or `localnodes_web3` core:

- **It is already the base.** `safe_smart_accounts → siwe_login` and `group_treasury → safe_smart_accounts → siwe_login`. A service in `siwe_login` is reachable from every module above it with **zero new dependency edges**. (Verified in all three `.info.yml`.)
- **A brand-new `web3_common` module would mean adding it as a dependency of `siwe_login`** (siwe_login needs the RPC client for ENS) — i.e. inserting a *fifth* module *below* the current base. That is more moving parts, another canonical-source/upstream item, and `siwe_login` already needs Ethereum RPC for ENS anyway. Not worth it for v3.0.
- **`localnodes_web3` is the wrong home: it sits at the *top* of the chain** (depends on all four). Putting the client there would invert the dependency direction — `siwe_login`'s ENS could not reach it without a cycle. `localnodes_web3` must stay a thin, service-less aggregator.

**Consumption pattern (no cycles, DI-clean):**

```yaml
# siwe_login.services.yml  (base — owns the shared client)
services:
  siwe_login.eth_rpc_client:
    class: Drupal\siwe_login\Service\EthRpcClient
    arguments: ['@http_client', '@config.factory', '@logger.factory']
  siwe_login.ens_service:
    class: Drupal\siwe_login\Service\EnsService
    arguments: ['@siwe_login.eth_rpc_client', '@cache.default', '@logger.factory']

# safe_smart_accounts.services.yml  (consumes the base client)
  safe_smart_accounts.read_service:
    class: Drupal\safe_smart_accounts\Service\SafeReadService
    arguments: ['@siwe_login.eth_rpc_client', '@config.factory', '@logger.factory']

# group_treasury.services.yml  (consumes the base client)
  group_treasury.balance_service:
    class: Drupal\group_treasury\Service\BalanceService
    arguments: ['@siwe_login.eth_rpc_client', '@cache.default', '@config.factory']
```

> **drupal-skills note — optional dependency:** if any consumer must tolerate the web3 stack being disabled (e.g. a generic Open Social block that *optionally* shows ENS), inject with the optional-service syntax `@?siwe_login.eth_rpc_client` and null-guard. Within the web3 chain itself the dependency is hard (declared in `.info.yml`), so plain `@siwe_login.eth_rpc_client` is correct there.

**Network/chain config also belongs at the base.** Today the RPC URL is read three different ways — `siwe_login.settings:ethereum_provider_url` (for ENS), `safe_smart_accounts.settings:network.{net}.rpc_url`, and `ETHEREUM_PROVIDER_URL` injected via `settings.php`. Consolidate the *resolution* into `EthRpcClient` (read one canonical key, overridable by the env-injected `$config[]`), so every module hits the same endpoint. Keep per-module `network`/token-list config schema, but the **endpoint** resolves through the base client.

### (2) The SIWE nonce store — PrivateTempStore, address/session binding

**Decision: replace the `cache.default` nonce with a `NonceStore` service over `PrivateTempStore`. Issue on `getNonce`, atomically check-and-consume on `verify`, bound to BOTH the session and (on verify) the claimed address.**

The bug, confirmed verbatim in source: `SiweAuthController::getNonce()` writes `siwe_nonce_lookup:<nonce>` to `cache.default` with a TTL, but `verify()` → `SiweMessageValidator::validateMessage()` **never reads, validates, deletes, or address-binds it.** A nonce is reusable indefinitely within its TTL by anyone who observed one signature → replay/impersonation.

Why `PrivateTempStore` over cache (drupal-skills + EIP-4361 alignment):

| Concern | `cache.default` (current) | `PrivateTempStore` (recommended) |
|---------|---------------------------|-----------------------------------|
| Session binding | None — global keyspace | **Per-user/per-session by construction** (keyed on session id for anon) |
| Single-use semantics | Manual; easy to forget the delete (and the code forgot) | Issue → `get` → `delete` is the idiomatic, testable pattern |
| Eviction risk | Cache can be cleared/evicted any time → false "unknown nonce" | TempStore has its own expiry (`nonce_ttl`), not coupled to cache flushes |
| Cross-user leakage | A nonce is valid for *any* address | Nonce is tied to the session that requested it |

**Binding model:**
1. `getNonce` (anonymous, pre-login): `NonceStore::issue()` writes the nonce into `PrivateTempStore('siwe_login')` under the requesting session, with `nonce_ttl` expiry. The store is already session-scoped, giving session binding for free.
2. `verify`: `NonceStore::consume($nonce, $claimedAddress)` — atomically (a) confirm the nonce exists *in this session's* tempstore, (b) confirm it has not been consumed, (c) record the address it was bound to, (d) **delete it**. Reject unknown/expired/reused nonces *before* signature recovery.
3. `SiweMessageValidator` continues to verify that the nonce *in the signed message* equals the issued nonce, and that `domain`/`uri`/`chainId`/`expirationTime`/`issuedAt` match server expectations — the field-binding checks FEATURES flags as the usual gap.

> The anon-session subtlety: SIWE nonce issuance happens *before* the user is authenticated, so the session is the pre-auth anonymous session. `PrivateTempStoreFactory` keys anonymous tempstores on the session id, which is exactly the binding we want — the same browser that requested the nonce must present it. The address binding is enforced at consume time (the nonce becomes valid only for the address that the verified signature recovers to).

### (3) The client-side Safe JS ↔ PHP boundary

This boundary **already exists in the routing and JS** — the milestone hardens it, it does not invent it. Verified:

- `safe_smart_accounts.routing.yml` already splits **reads (GET)** — `configuration`, `status`, `data` — from **writes (POST)** — `update-deployment`, `sign`, `execute` — and the writes already carry `_csrf_request_header_token: 'TRUE'`, `_method: POST`, `_format: json`, `_auth: ['cookie']`, plus a `_custom_access` check. The JS bridges (`safe-deployment.js`, `transaction-manager.js`, `safe-configuration-manager.js`) are already `(function (Drupal, drupalSettings) {…})` IIFEs.

**What PHP persists (server is a ledger/index, not an executor):**

| Browser produces (client-side, protocol-kit) | PHP records on the entity |
|----------------------------------------------|---------------------------|
| Deployed Safe proxy address + deployment tx hash | `SafeAccount.safe_address`, `…deployment_tx`, status → `deploying` |
| EIP-712 Safe-tx hash + per-owner signature collected | `SafeTransaction` confirmations (n/m), state → `awaiting_signatures` / `executable` |
| `execTransaction` tx hash | `SafeTransaction.execution_tx`, state → `executing` |
| (later, polled) receipt status from `eth_getTransactionReceipt` | state → `executed` / `failed` (server-confirmed, **not** browser-trusted) |

The integrity rule: **the browser's POST advances state to a *pending* status; the server confirms terminal status itself** by reading `eth_getTransactionReceipt` via `EthRpcClient`. Never mark a tx "executed" purely because the browser said so — that is the lesson of the mock `getTransactionStatus()` fabricating `crc32`-based statuses.

**drupalSettings contract (server → browser):** attach via `#attached['drupalSettings']` on the forms/controllers that already attach the libraries. Replace the **hardcoded** `SEPOLIA_CHAIN_ID` (`safe-sdk-manager.js`) and literal `11155111` (`treasury-deployment.js`) with server-provided values:

```php
$build['#attached']['drupalSettings']['safeSmartAccounts'] = [
  'rpcUrl'    => $rpcUrl,          // resolved by EthRpcClient config (env-overridable)
  'chainId'   => $chainId,         // per-network config, NOT hardcoded
  'contracts' => [                 // proxy factory / singleton / fallback handler per chain
    'proxyFactory' => $addr, 'singleton' => $addr, 'fallbackHandler' => $addr,
  ],
  'csrfToken' => $csrfToken,       // for the X-CSRF-Token header on writes
  'endpoints' => [ 'updateDeployment' => Url::fromRoute(...)->toString(), ... ],
];
```

**CSRF:** writes keep `_csrf_request_header_token: 'TRUE'`; the JS must send the token in the `X-CSRF-Token` header (fetched from `/session/token` or passed via drupalSettings). Reads stay GET + `_custom_access`. This is already the established pattern — the work is to (a) supply chainId/contracts from config rather than constants, and (b) make the write handlers persist real data instead of mock acknowledgements.

**Bundle:** the prebuilt `libraries/safe-sdk/protocol-kit.bundle.js` exists; STACK mandates regenerating it on **protocol-kit@7 (viem, no ethers)** via `scripts/sync-libraries.js`. Test the JS helpers with **vitest**, mocking RPC at the transport boundary.

### (4) Drupal-Group ↔ Safe-owner reconciliation — two explicit layers, never auto-synced

**Decision: keep two distinct layers and *surface drift*; do not auto-rotate on-chain owners from Drupal role changes.**

This is both a FEATURES anti-feature ("auto-rotating Safe owners on every Group role change") and the existing code's biggest latent trap. The current `GroupRoleAssignSubscriber` / `GroupRoleRemoveSubscriber` react to Drupal Group role changes — the danger is conflating a Drupal *permission* with on-chain *ownership*.

| Layer | Source of truth | Changes how | Drupal mechanism |
|-------|-----------------|-------------|------------------|
| **Off-chain permission** ("who may propose/sign/execute in the UI") | Drupal Group roles + `group_treasury` group-permissions | Group admin edits roles (free, instant) | `GroupSafeAccountPermissionProvider`, the role subscribers |
| **On-chain ownership** ("who can actually move funds") | The Safe contract's `getOwners()` / `getThreshold()` | A Safe owner-management **transaction** (gas-costing, threshold-gated) | A *normal proposed Safe tx* through the propose/sign/execute flow |

Reconciliation = **read both, show the diff, never silently mutate either.** `SafeReadService::getSafeConfiguration()` returns the true on-chain owner set; the treasury tab compares it to the Group's signer-role-holders and renders an explicit drift indicator ("Alice holds the Treasury Signer role but is not an on-chain owner — propose an owner-management transaction to add her"). The role subscribers should therefore **adjust Drupal permissions and warn about drift**, not attempt any on-chain mutation. (The drift indicator itself is a P2 / "add after validation" item per FEATURES; v3.0's job is to keep the layers cleanly separated so the indicator is *buildable* later.)

### (5) Where mock-mode goes — tests only

**Decision: delete the runtime `isMockMode()` branch and the `getMock*()` methods from `SafeBlockchainService`/`SafeApiService`; move equivalent fixtures into the PHPUnit suite. When RPC is unavailable, return an explicit error state — never fabricated data.**

Confirmed in source: `SafeBlockchainService::isMockMode()` defaults to `TRUE` ("Default to mock mode in MVP"), and every method (`deploySafe`, `submitTransaction`, `getTransactionStatus`, `validateSignatures`, `getSafeConfiguration`) returns random/`crc32`-derived fake data. `SafeApiService` duplicates the same `isMockMode()` gate. This is the FEATURES "mock-mode-as-runtime" anti-feature — fabricated "your money moved" UI is catastrophic.

- Mocks become **test doubles**: Kernel/Unit tests inject a stubbed `EthRpcClient` (or Guzzle `MockHandler`) returning canned hex responses. The fixtures that were `getMockSafeConfiguration()` etc. become test data.
- The runtime code path is single: real `EthRpcClient`. RPC failure → try/catch → cached-last-known + explicit "couldn't reach network" state (FEATURES "RPC-down degradation"), surfaced in the UI, never a silent `0`.
- Drop `blockchain.mock_mode` from `safe_smart_accounts.settings` schema (or repurpose it strictly as a test-environment flag that is impossible to set in production config).

---

## Recommended Module-Internal Structure (target)

```
siwe_login/                                  # BASE — owns the shared read layer
├── src/Service/
│   ├── EthRpcClient.php          # NEW  Guzzle JSON-RPC primitive (shared)
│   ├── EnsService.php            # MODIFIED  rebuilt on EthRpcClient (was EnsResolver + web3.php)
│   ├── NonceStore.php            # NEW  PrivateTempStore, single-use + bound
│   ├── SiweMessageValidator.php  # MODIFIED  inject NonceStore; field-binding
│   ├── SiweAuthService.php       # MODIFIED  consume nonce via store
│   └── EthereumUserManager.php   # UNCHANGED  (works — keep)
├── tests/src/{Unit,Kernel,Functional}/      # NEW  nonce, validator, ENS, login flow
safe_smart_accounts/
├── src/Service/
│   ├── SafeReadService.php       # MODIFIED  un-mock; eth_call owners/threshold + receipts
│   ├── SafeApiService.php        # MODIFIED  api.safe.global + API key (public API retired)
│   └── SafeTransactionService.php# MODIFIED  orchestrate state machine over real reads
├── js/                           # MODIFIED  protocol-kit@7/viem; chainId from drupalSettings
├── libraries/safe-sdk/           # MODIFIED  regenerate bundle (no ethers)
├── tests/                        # NEW  + js vitest specs
group_treasury/
├── src/Service/
│   ├── BalanceService.php        # NEW  ETH+ERC-20, brick/math, cache + "last updated"
│   ├── GroupTreasuryService.php  # UNCHANGED  (the differentiator — keep)
│   └── (drift comparison helper) # MODIFIED  read on-chain owners vs Group roles
├── src/Plugin/Group/Relation/    # UNCHANGED  GroupSafeAccount binding (keep-strong)
├── tests/                        # NEW
localnodes_web3/                  # UNCHANGED  thin aggregator, no services
```

### Structure rationale

- **`EthRpcClient`/`EnsService`/`NonceStore` in `siwe_login`:** base-of-chain → reachable by all, no cycles. ENS already needs RPC here, so the client has a first consumer in its home module.
- **`SafeReadService` replaces the *read* half of `SafeBlockchainService`; the *write* half is deleted** (writes are client-side JS now). One service, one responsibility (reading on-chain Safe state + receipts).
- **`BalanceService` in `group_treasury`, not `safe_smart_accounts`:** balances are a *treasury-view* feature, and `group_treasury` is where the tab + Group binding live. It consumes the base client; it doesn't need anything from `safe_smart_accounts`'s read service (different RPC calls).

---

## Data Flow

### SIWE login (nonce-safe)

```
[Browser: Connect Wallet]
   → GET /siwe/nonce ─────────────► NonceStore::issue()  →  PrivateTempStore (session-bound, TTL)
   ← {nonce}
[Browser: wallet signs EIP-4361 message containing nonce]
   → POST /siwe/verify {message, signature, address}
        → SiweMessageValidator: field-binding (domain/uri/chainId/expiry)
        → NonceStore::consume(nonce, address)  →  exists? unused? this session? → DELETE  (atomic)
        → secp256k1 recover (elliptic-php/bcmath)  →  == address?
        → EthereumUserManager: find-or-create by field_ethereum_address
        → user_login_finalize()
   ← {success, uid}
```

### Safe treasury action (client signs, server tracks)

```
[Treasury tab → Propose]  (Drupal Group permission gate)
   → SafeTransaction entity created  (state: Draft)
[Browser JS: protocol-kit builds tx, owner signs EIP-712 in wallet]
   → POST /safe-accounts/{a}/transactions/{t}/sign  (X-CSRF-Token)
        → persist signature/confirmation (n of m)   (state: AwaitingSignatures)
   ... threshold met ...
[Browser JS: execTransaction with collected sigs]
   → POST /safe-accounts/{a}/transactions/{t}/execute  (X-CSRF-Token)
        → persist execution tx hash                  (state: Executing)
[Server polls] eth_getTransactionReceipt via EthRpcClient
        → status==0x1 ? (state: Executed) : (state: Failed)   ← server-confirmed
```

### Treasury balance (read-only, bignum)

```
[Treasury tab render]
   → BalanceService::getBalances(safeAddress)
        → EthRpcClient.eth_getBalance(safe)                → hex wei
        → for each configured token: eth_call balanceOf/decimals/symbol → hex
        → Brick\Math\BigInteger::fromBase(hex,16) → BigDecimal scale by decimals
        → cache 30–60s + "updated Xs ago"; on RPC fail → last-known + error badge
   ← rendered balances (strings, never float)
```

---

## Suggested Build Order (dependency-respecting)

The order is driven by the dependency chain (build the base first), by the FEATURES dependency graph (nonce gates SIWE; shared read layer gates balances/receipts/ENS; real Safe creation gates propose/sign/execute), and by the milestone's own "deps hygiene first" instinct.

| # | Phase | Why here | Touches |
|---|-------|----------|---------|
| **0** | **Dependency hygiene + one canonical source** | Unblocks *everything*: drop `web3p/web3.php` (kills `EnsResolver`'s only consumer), relax `elliptic-php` `ext-gmp` metadata, remove the `replace` hack, add `brick/math`, regenerate the stale lock, pin `core-dev:^10.6`, consolidate the three drifting module copies. You cannot reliably TDD on an unresolvable tree. | composer.json, lock, all four `.info.yml` |
| **1** | **SIWE nonce fix + `NonceStore` (+ tests)** | Cheapest, highest-security fix; gates all SIWE; pure-PHP, no RPC needed → fast TDD; lives in the base module. Also lands `SiweMessageValidator` field-binding. | `siwe_login` |
| **2** | **Shared `EthRpcClient` (+ tests)** | The single highest-leverage new component; base-of-chain so it must exist before any consumer. Build with Guzzle `MockHandler` tests. | `siwe_login` |
| **3** | **`EnsService` on the RPC client (+ tests)** | First real consumer of `EthRpcClient`; proves the client; replaces the now-dependency-free `EnsResolver`; adds verified reverse-resolution. | `siwe_login` |
| **4** | **`BalanceService` — ETH + ERC-20, brick/math (+ tests)** | Read-only, isolated, restarts the abandoned feature; consumes the proven client; no signing complexity → good momentum before the hard Safe write flow. | `group_treasury` |
| **5** | **Safe JS bridge upgrade + `SafeReadService` un-mock (+ vitest + Kernel tests)** | Upgrade protocol-kit@7/viem, de-hardcode chainId via drupalSettings, replace mock reads with `eth_call`/receipts. Real Safe creation + config read. | `safe_smart_accounts` |
| **6** | **Real propose→sign(n/m)→execute + Safe Tx Service (API key) + state machine (+ tests)** | The hardest flow; depends on #5 (real Safe + reads) and the API-key endpoint migration; write endpoints already CSRF-guarded — wire real persistence + server-confirmed receipts; delete runtime mock mode. | `safe_smart_accounts` |
| **7** | **Group↔owner drift surface + treasury-tab polish (+ functional tests)** | Top of the chain; needs real on-chain owner reads (#5) and the balance view (#4). Keeps the two layers explicit; no auto-sync. | `group_treasury` / `social_group_treasury` |

> Phases 1–4 are low-risk and parallelizable across the base; 5–6 are the deep-research / highest-risk phases (client/server signing boundary, Safe Tx Service API-key migration, state machine) and should carry the "needs deeper research" flag for the roadmapper. Phase 0 is a hard prerequisite for clean TDD on all of them.

---

## Anti-Patterns (specific to this integration)

### Anti-Pattern 1: Putting the RPC client in `localnodes_web3` (or a new module *below* `siwe_login`)
**What people do:** "It's shared, so make a `web3_common` module everyone depends on," or "put it in the `localnodes_web3` aggregator."
**Why it's wrong:** `localnodes_web3` is the *top* of the chain → cycle with `siwe_login`'s ENS. A new module *below* the base adds a fifth dependency edge and another upstream/canonical-source burden for no benefit, since `siwe_login` already needs RPC.
**Do this instead:** `EthRpcClient` in `siwe_login`; upper modules consume `@siwe_login.eth_rpc_client`.

### Anti-Pattern 2: Trusting the browser's word that a tx executed
**What people do:** mark `SafeTransaction` "executed" because the JS POSTed a success.
**Why it's wrong:** the browser can lie or the tx can revert after broadcast; this is exactly what the mock `crc32` status faked.
**Do this instead:** browser POST → *pending* state; server confirms terminal state via `eth_getTransactionReceipt`.

### Anti-Pattern 3: Auto-rotating Safe owners from Drupal role changes
**What people do:** wire `GroupRoleAssignSubscriber` to add the new role-holder as an on-chain owner.
**Why it's wrong:** owner changes are gas-costing, threshold-gated on-chain txs — they cannot be silently triggered by an off-chain role edit; it conflates permission with ownership.
**Do this instead:** Drupal roles = UI permission; on-chain owners = via proposed Safe tx; render the drift.

### Anti-Pattern 4: Constructing services with `new` (the `EnsResolver` pattern)
**What people do:** `new EnsResolver($url)` inside `SiweMessageValidator` (current code), `new Web3($url)` inside the constructor — untestable, no DI.
**Why it's wrong:** can't mock, can't config-override cleanly, violates drupal-skills DI.
**Do this instead:** register `EnsService` + `EthRpcClient` as DI services; inject them.

### Anti-Pattern 5: Any wei/uint256 touching PHP `int`/`float`
**What people do:** `(int) hexdec($balance)`, float division by `1e18`.
**Why it's wrong:** 64-bit overflow < 10 ETH; float precision loss past 2^53 → silently wrong balances.
**Do this instead:** `brick/math` `BigInteger`/`BigDecimal`, strings end-to-end (STACK decision #3).

---

## Integration Points

### External Services

| Service | Integration Pattern | Notes / Gotchas |
|---------|---------------------|-----------------|
| EVM RPC (Pocket Network portal) | `EthRpcClient` → Guzzle JSON-RPC; endpoint from `ETHEREUM_PROVIDER_URL` (`$config[]` in settings.php), default Sepolia | Public RPC rate-limits → cache reads, degrade explicitly. One canonical endpoint resolution for all modules. |
| Safe Transaction Service | `SafeApiService` → `api.safe.global`, **API key**, chainId-routed (API Kit v2) | **Public API retired 2025-10-27.** Per-network `safe_service_url` config is stale; needs API key from Safe Dashboard, or self-host. Concrete config-model change. |
| Wallet (EIP-1193) | Browser only — protocol-kit@7/viem signs; PHP never sees keys | Handle user-rejection `4001`; `wallet_switchEthereumChain` on wrong network (chainId from drupalSettings, not hardcoded). |
| Block explorer | Server maps chainId → explorer base URL; link safe address + every tx hash | Trust signal; trivial. |

### Internal Boundaries

| Boundary | Communication | Notes |
|----------|---------------|-------|
| `siwe_login` ↔ `safe_smart_accounts` ↔ `group_treasury` | DI service references *up* the chain (`@siwe_login.eth_rpc_client`) | Never reference in the reverse direction → no cycles. `localnodes_web3` stays service-less. |
| Browser JS ↔ PHP | GET reads / POST writes (CSRF header token, cookie auth) on existing routes | Boundary already exists in routing; harden persistence + confirm receipts server-side. |
| Drupal Group ↔ Safe contract | Two explicit layers, reconciled by reading both + showing drift | Never auto-sync ownership from roles. |
| Mock fixtures ↔ runtime | Mocks live **only** in `tests/`; runtime has a single real path | Delete `isMockMode()` runtime branch + `blockchain.mock_mode` runtime config. |

---

## Scaling Considerations

This is a per-instance, opt-in feature on community-sized Open Social sites — scale pressure is on **RPC calls**, not Drupal request volume.

| Scale | Adjustment |
|-------|-----------|
| Small (a few treasuries/instance) | Cache balance/receipt reads 30–60s; one shared `EthRpcClient`. Fine as-is. |
| More treasuries / heavier tab traffic | Batch JSON-RPC (`eth_call` multicall for ERC-20 sets), longer cache TTL, queue receipt-polling rather than polling on render. |
| Many instances on Pocket portal | Per-instance `ETHEREUM_PROVIDER_URL`/API key to avoid shared rate limits; consider self-hosting Safe Tx Service. |

**First bottleneck:** public RPC / Safe-Tx-Service rate limits → fix with caching + batching, not architecture change.

---

## Sources

- **Direct source inspection (this repo, 2026-05-31):**
  - `*/*.info.yml` — confirmed linear dependency chain `siwe_login ← safe_smart_accounts ← group_treasury ← social_group_treasury`; `localnodes_web3` is a service-less aggregator — HIGH
  - `siwe_login/src/Controller/SiweAuthController.php` + `SiweMessageValidator.php` + `siwe_login.services.yml` — nonce written to `cache.default`, never consumed/bound (replay); `EnsResolver` built with `new Web3()` not DI — HIGH
  - `safe_smart_accounts/safe_smart_accounts.routing.yml` — write endpoints already carry `_csrf_request_header_token`, `_method: POST`, `_auth: cookie`; reads are GET — HIGH
  - `safe_smart_accounts/src/Service/{SafeBlockchainService,SafeApiService}.php` — `isMockMode()` defaults TRUE, all methods return random/`crc32` fakes; real Tx-Service path coded but mock-gated — HIGH
  - `*/js/*.js` — `(Drupal, drupalSettings)` IIFEs; `SEPOLIA_CHAIN_ID` / literal `11155111` hardcoded → must come from drupalSettings — HIGH
  - `group_treasury/{group_treasury.services.yml,src/Service/GroupTreasuryService.php,src/Plugin/Group/Relation/GroupSafeAccount.php,src/EventSubscriber/*}` — strong Group↔Safe binding to keep; role subscribers are the drift-conflation risk — HIGH
- **Sibling research:** `.planning/research/STACK.md` (EthRpcClient over Guzzle, brick/math, protocol-kit@7/viem, drop web3.php, core-dev ^10.6) and `.planning/research/FEATURES.md` (shared read layer as highest leverage; mock-as-runtime anti-feature; Safe Tx Service API retired 2025-10-27; Group↔owner two-layer rule) — HIGH
- [Safe Docs — API keys / endpoint migration](https://docs.safe.global/core-api/how-to-use-api-keys) — public Transaction Service API retired; `api.safe.global` + chainId + key — HIGH
- [EIP-4361 / login.xyz security](https://docs.login.xyz/additional-support/security-considerations) — single-use, session/origin/address-bound nonce — HIGH
- [Drupal PrivateTempStore API](https://api.drupal.org/api/drupal/core!lib!Drupal!Core!TempStore!PrivateTempStore.php) — session-scoped per-user store for the nonce — HIGH

---
*Architecture research for: production-grade web3 integration into the existing four-module Drupal/Open Social stack*
*Researched: 2026-05-31*
