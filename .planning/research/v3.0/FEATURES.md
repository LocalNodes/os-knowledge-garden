# Feature Research

**Domain:** Production-grade web3 on Drupal/Open Social — SIWE wallet identity, Safe smart-account treasuries bound to Drupal Groups, and on-chain balance display
**Researched:** 2026-05-31
**Confidence:** HIGH (SIWE, ENS, Safe behaviors verified against official docs; prototype gaps verified by reading source)

> **Scope note for the requirements author.** This milestone (v3.0) *hardens existing prototypes* — it does not green-field. Every feature below is tagged with its category (**Identity/SIWE**, **Safe accounts**, **Treasury/Group binding**, **Balances**, **Error/edge**), a complexity estimate, the **module it depends on** (`siwe_login`, `safe_smart_accounts`, `group_treasury`/`social_group_treasury`), and a concrete note on **what the current prototype lacks** — derived from reading the source in this repo on 2026-05-31.
>
> **Note:** This file replaces the prior v2.0 (LocalNodes-as-a-Service onboarding) feature research, which is preserved in git history. v2.0 is paused; v3.0 is the active milestone.

---

## Feature Landscape

### Table Stakes (Users Expect These)

Features users assume exist in any production dapp. Missing these = the feature feels broken, insecure, or fake.

| Feature | Category | Module | Why Expected | Complexity | Prototype gap / notes |
|---------|----------|--------|--------------|------------|-----------------------|
| **Single-use, address-bound nonce** | Identity/SIWE | `siwe_login` | Replay protection is the entire point of a nonce; reusable nonces = trivial replay/impersonation | MEDIUM | **BROKEN — the named vulnerability.** `getNonce()` writes `siwe_nonce_lookup:<nonce>` to `cache.default`, but `verify()` never reads, validates, or deletes it, and the nonce is never bound to the address. **Fix:** issue nonce into `PrivateTempStore` bound to session/address; on verify, atomically check-and-delete; reject reuse and unknown nonces. |
| **Domain + chainId binding in the signed message** | Identity/SIWE | `siwe_login` | EIP-4361 / MetaMask anti-phishing: message `domain`/`uri` must equal the site origin and declared `chainId` must match | MEDIUM | Confirm `SiweMessageValidator` enforces `domain`, `uri`, `chainId`, `nonce`, `expirationTime`/`notBefore` against server expectations — not just signature recovery. The secp256k1 recovery is the "keep strong" part; field-binding enforcement is the usual gap. |
| **Message expiry validation** | Identity/SIWE | `siwe_login` | Stale signed messages must not authenticate forever | LOW | `nonce_ttl` exists but is unused (nonce isn't checked). Validate `expirationTime`/`issuedAt` server-side. |
| **Find-or-create user keyed on normalized address** | Identity/SIWE | `siwe_login` | Same wallet = same account every login | LOW | **WORKS.** `EthereumUserManager` lowercases the address and matches `field_ethereum_address`. Keep. (Stores lowercased, not EIP-55 checksummed — fine for lookup; re-checksum for display.) |
| **HTTPS-only auth flow** | Identity/SIWE | deploy | EIP-4361 requires transport encryption for off-chain auth | LOW | Already TLS-terminated by Coolify/Traefik. Document, don't rebuild. |
| **Session after sign-in (sign once, then cookie)** | Identity/SIWE | `siwe_login` | Users sign **once**; later requests use the Drupal session — never re-sign per action | LOW | **WORKS** via `user_login_finalize()`. Keep. |
| **Graceful "wallet rejected the signature"** | Identity/SIWE | `siwe_login` (JS) | Users routinely cancel the wallet popup; must not error or half-create accounts | LOW | Client JS (`siwe-login.js`/`siwe-web3onboard.js`) must catch EIP-1193 user-rejection (code `4001`) and reset UI. Verify no user row is created before a valid signature. |
| **Real on-chain Safe creation (deploy proxy)** | Safe accounts | `safe_smart_accounts` | A "treasury" that isn't a real on-chain Safe is a demo, not a product | HIGH | **MOCKED.** `SafeBlockchainService::deploySafe()` returns a random hex address. Must deploy a real Safe proxy. **Recommended:** client-side **Safe Protocol Kit (JS)** signs+sends deployment from the user's wallet (no server-held keys); PHP records address/tx. The JS bundle (`protocol-kit.bundle.js`) already ships. |
| **Configurable owners + threshold at creation** | Safe accounts | `safe_smart_accounts` | Multisig is defined by its owner set and M-of-N threshold | MEDIUM | Entity + forms exist (`SafeAccountCreateForm`, signer autocomplete). Must pass the **real** owner list + threshold into on-chain `setup()` and read them back on-chain, not from mock. |
| **Propose a transaction** | Safe accounts | `safe_smart_accounts` | Core multisig flow, step 1 | MEDIUM | Entities + forms exist; `SafeApiService::proposeTransaction()` has a **real** Safe Transaction Service POST already coded, gated behind `isMockMode()`. **But the endpoint/auth model changed Oct 2025** — see pitfalls. |
| **Sign / confirm a pending tx (off-chain signature collection)** | Safe accounts | `safe_smart_accounts` | Owners add signatures until threshold met; off-chain collection is the gas-saving norm | HIGH | Signing must happen **client-side in the owner's wallet** (EIP-712 Safe tx hash). `validateSignatures()` is a mock that always returns `TRUE`. Real path: confirm via Transaction Service or aggregate signatures for on-chain `execTransaction`. |
| **Pending-signature state ("2 of 3 signed")** | Safe accounts | `safe_smart_accounts` | Users must see who signed and how many more are needed | MEDIUM | Mock `getPendingTransactions()` returns `confirmationsRequired`/`confirmations`. Needs real data + a clear state machine: *Draft → Proposed → Awaiting signatures (n/m) → Executable → Executing → Executed/Failed*. |
| **Execute once threshold met** | Safe accounts | `safe_smart_accounts` | Step 3 — the actual on-chain spend | HIGH | `submitTransaction()` is mocked. Real execution = client-side `execTransaction` with collected signatures (or relayed). Surface resulting tx hash + explorer link. |
| **Transaction history (executed txs)** | Safe accounts | `safe_smart_accounts` | Treasury accountability — members expect a ledger | MEDIUM | `getTransactionHistory()` real path coded but mock-gated. Read from Transaction Service or index on-chain events. |
| **Map Group roles → propose/sign/execute rights** | Treasury | `group_treasury` | The premise: a Group's leadership are the Safe's signers | HIGH | Partially scaffolded — `GroupRoleAssignSubscriber`/`GroupRoleRemoveSubscriber` + group permissions exist. **Critical:** Drupal *permission* to propose/sign ≠ being an *on-chain Safe owner*. On-chain ownership changes only via a Safe tx. The prototype likely conflates them; production must keep the two layers explicit and reconciled. |
| **Real native (ETH) balance display** | Balances | `group_treasury` | A treasury with no visible balance is not a treasury | MEDIUM | **ABANDONED feature.** `eth_getBalance` via JSON-RPC, parse hex-wei with bignum, format to 18 decimals. Never use PHP floats for wei. |
| **Real ERC-20 token balances** | Balances | `group_treasury` | Treasuries hold stablecoins/tokens, not just ETH | MEDIUM | `eth_call` to `balanceOf(address)` (selector `0x70a08231`), read `decimals()`/`symbol()` per token, divide by `10**decimals` with bignum. Needs a configured token list per network (raw RPC can't enumerate "all tokens held" without an indexer). |
| **Correct precision / no float math** | Balances | `group_treasury` | Wei is up to 256-bit; floats silently corrupt balances | MEDIUM | Explicit milestone requirement. Standardize on one bignum lib (`gmp`/`bcmath` or string math) across all three modules. Test max-uint256 and dust. |
| **Balance refresh + "last updated" timestamp** | Balances | `group_treasury` | On-chain state changes; a stale number with no timestamp reads as broken | LOW | Cache RPC reads (~30–60s) with visible "updated Xs ago" and manual refresh. Protects against RPC rate limits. |
| **Wrong-network detection + switch prompt** | Error/edge | JS (all) | Wallet on Mainnet but Safe on Sepolia = every action fails confusingly | MEDIUM | Client JS reads `chainId`, compares to the Safe's network, prompts `wallet_switchEthereumChain`. Likely missing. |
| **RPC-down / read-failure degradation** | Error/edge | `group_treasury`/`safe_smart_accounts` | Public RPCs (Pocket portal) time out; UI must say "couldn't reach network", not show `0` | MEDIUM | All RPC reads need try/catch → cached-last-known + explicit error state, never a silent `0`. |
| **Tx-failed / reverted feedback** | Error/edge | `safe_smart_accounts` | Reverts, out-of-gas, rejected sends must produce a clear message + explorer link | MEDIUM | Mock `getTransactionStatus()` fabricates statuses via `crc32`. Real receipt polling (`eth_getTransactionReceipt`, `status` field) required. |
| **Automated test coverage** | All | all three | `drupal-skills` TDD standard; a production module with zero tests is unshippable | HIGH | **ZERO tests exist.** Unit (nonce, bignum, message validation), Kernel (entities, services, access), Functional (login flow, treasury tab) all needed. |
| **Block-explorer links** | All | all three | Users verify on-chain truth on Etherscan; standard trust signal | LOW | Map network → explorer base URL; link Safe address, owners, every tx hash. |

### Differentiators (Competitive Advantage)

Features that make this more than a generic Safe wrapper — they exploit the Drupal/Open Social context and the LocalNodes "self-custodied financial commons" core value.

| Feature | Category | Module | Value Proposition | Complexity | Notes |
|---------|----------|--------|-------------------|------------|-------|
| **ENS name + avatar in Open Social profiles** | Identity/SIWE | `siwe_login` | Members appear as `alice.eth` with an avatar instead of `eth_a1b2c3d4` — humanizes wallet identity inside the community | MEDIUM | Prototype reads ENS only from the SIWE message resource (`ens:` prefix) — i.e. trusts client-supplied data. Production needs **server-side reverse resolution + forward-resolution check** (resolve address→name, then name→address; reject on mismatch — per ENS guidelines, prevents impersonation). Existing `EnsResolver` is forward-only and uses the abandoned `web3p` callback style; rebuild on plain JSON-RPC ("web3p/ENS → plain JSON-RPC" per milestone). Add avatar via ENSIP-12 text record. |
| **Treasury bound to a Group as first-class Drupal content** | Treasury | `group_treasury` | The Safe is a Group relationship entity with Drupal access control, cache tags, and a treasury tab — not a bolt-on iframe | MEDIUM | **Strong existing code.** `GroupSafeAccount` relation plugin + `GroupTreasuryService` are competent. This is the genuine differentiator vs. "just use Safe{Wallet}." Keep and harden. |
| **One-treasury-per-Group invariant + treasury tab UI** | Treasury | `group_treasury`/`social_group_treasury` | Clear mental model: each Group has exactly one commons wallet | LOW | `addTreasury()` throws if one exists. Keep. Polish the tab (propose block, balances, history in one view). |
| **Fiat conversion of balances (optional, read-only)** | Balances | `group_treasury` | "$1,240 in the commons" is more legible to non-crypto members than "0.41 ETH + 800 USDC" | MEDIUM | One price API, clearly labeled indicative, cached aggressively, **feature-flagged**. Adds an external dependency + a "not financial advice" surface. Defer if it threatens the timeline. |
| **Multi-network awareness (Sepolia default, Mainnet-capable)** | Safe/Balances | `safe_smart_accounts` | Self-hosters test on Sepolia; real commons run on Mainnet/L2 — same code | MEDIUM | Network is already a parameter throughout. Make it clean per-instance config, not hardcoded. **Don't** build a full multi-chain aggregator (see anti-features). |
| **Multiple wallets per Drupal user (link addresses)** | Identity/SIWE | `siwe_login` | Power users have a hot wallet + a hardware wallet; linking both to one account is a real convenience | HIGH | **Not present** — strictly one address ↔ one user today. Linking (prove a second address via SIWE, attach to the logged-in account) adds account-takeover surface + primary-address UX. Strong candidate to **defer** unless explicitly required. |

### Anti-Features (Commonly Requested, Often Problematic)

Features that seem natural for a "web3 treasury" but create security, scope, or maintenance problems. **The requirements author should explicitly mark these out of scope.**

| Feature | Why Requested | Why Problematic | Alternative |
|---------|---------------|-----------------|-------------|
| **Server-side custody of private keys / signing on the server** | "Then the server executes transactions automatically" | Turns a non-custodial commons into a custodial honeypot; one server compromise drains every treasury; (withheld from the public copy: legal work) | **Always sign client-side in the user's wallet** (Safe Protocol Kit JS). PHP only records state and reads chain data. This is the core architectural rule. |
| **On-chain governance / proposals / Snapshot / Zodiac voting now** | "Treasuries naturally lead to voting" | Explicitly out of scope per PROJECT.md; huge surface (vote weighting, proposal lifecycle, execution modules); would swallow the milestone | Ship treasuries + identity first. Governance is the **next** milestone. Keep the data model governance-ready, build no voting. |
| **Server-side relaying / gas sponsorship / paymasters** | "Members shouldn't need ETH for gas" | Requires funding a relayer, key management, abuse controls; large new dependency | Owners pay their own gas in v3.0. Revisit ERC-4337 paymasters after the core flow is proven. |
| **Mock-mode as a shipped runtime path** | "Nice fallback when RPC is down" | The mock layer fabricates plausible-but-fake addresses, balances, and "confirmed" statuses — catastrophic if it reaches users (fake "your money moved" UI) | **Remove mock mode from runtime entirely.** Mocks belong only in the test suite. When RPC is down, show an explicit error — never fabricated data. |
| **Full multi-chain portfolio aggregation** | "One view of all tokens on all chains" | Impossible from raw JSON-RPC without indexers (Alchemy/Covalent); per-token, per-chain enumeration explodes scope + adds paid deps | Configured token list on the treasury's single network. One Safe = one chain. |
| **Custom in-house multisig contracts** | "Tailor the contract to Groups" | Re-implementing audited multisig is a security disaster | Use **Safe** (Gnosis Safe) contracts as-is. Never fork the contract. |
| **ENS name as the source-of-truth identity** | "Just key users on their ENS name" | ENS names are transferable/expirable; the address is the durable identity | Key users on the **address**; treat ENS as a display layer refreshed via verified reverse-resolution. |
| **Auto-rotating Safe owners on every Group role change** | "Keep on-chain owners synced with Drupal roles automatically" | Each owner change is an on-chain, gas-costing, threshold-gated Safe tx — can't be silently triggered by a Drupal role edit | Drupal roles = off-chain permission layer; **surface drift** between role-holders and on-chain owners; owners deliberately propose owner-management txs. |
| **Email/password fallback on SIWE accounts** | "Let wallet users also log in with a password" | Re-introduces the credential-theft surface SIWE removes; muddles recovery semantics | Keep SIWE accounts wallet-only. The existing optional email-verification step is for notifications/recovery contact, not a second auth factor. |

---

## Feature Dependencies

```
[Single-use address-bound nonce]   (security prerequisite)
        └──gates──> [SIWE login is production-safe]
                        └──requires──> [Session after sign-in]
                        └──enhances──> [ENS name + avatar display]

[Real on-chain Safe creation]      (kills mock layer for Safe accounts)
        └──requires──> [Client-side Safe Protocol Kit signing]
        └──requires──> [JSON-RPC reads: Safe config, owners, threshold]
        └──enables──>  [Propose → Sign(n/m) → Execute flow]
                            └──requires──> [Safe Transaction Service access (API KEY)]
                            └──produces──> [Transaction history]

[JSON-RPC + bignum read layer]     (shared foundation — highest leverage)
        └──enables──> [Native ETH balance]
        └──enables──> [ERC-20 balances]  ──enhanced by──> [Fiat conversion]
        └──enables──> [Real tx status / receipts]
        └──enables──> [Verified ENS reverse-resolution]

[Group ↔ Safe binding]             (keep-strong existing code)
        └──requires──> [Real Safe creation]
        └──maps──────> [Group roles → propose/sign/execute permissions]
                            └──reconciles-against──> [On-chain owner set]

[Test suites (TDD)]   ──must-cover──> [every feature above]
[Remove mock mode]    ──conflicts-with──> [Mock-mode-as-runtime anti-feature]
[One canonical source]──prerequisite-for──> [clean tests + upstream landing]
```

### Dependency Notes

- **Nonce fix gates everything in Identity/SIWE.** No login feature is "production-grade" while replay is possible. It is also the cheapest fix with the highest security payoff — do it first.
- **A real JSON-RPC + bignum read layer is the shared foundation** for balances, real tx status, and verified ENS. Building it once (one bignum standard, one RPC client, one error-handling contract) serves three features — the highest-leverage piece of new code.
- **Real Safe creation must precede the propose/sign/execute flow** — you can't sign a transaction for a Safe that only exists as a random mock address.
- **The Safe Transaction Service dependency now requires an API key** (see pitfall) — this changes `safe_smart_accounts`' config model from per-network `safe_service_url` to an authenticated `api.safe.global` + chainId pattern. A concrete config change, not just "wire up the API."
- **Group-role → Safe-owner mapping reconciles two layers** (off-chain Drupal permission vs. on-chain ownership). They are *not* the same and cannot be auto-synced silently. Keep them explicit.
- **Removing mock mode conflicts directly with the "mock as fallback" anti-feature** — requirements should state mock code moves into tests only.

### Production pitfall to flag for requirements (verified 2026-05-31)

> **Safe Transaction Service public API retired 2025-10-27.** Unauthenticated access is now exploration-only (~2 RPS / 5,000 req/mo). Production usage requires an **API key** from the Safe Dashboard, and endpoints moved to a unified `api.safe.global` pattern resolved by **chainId** (API Kit v2 resolves the URL automatically). The prototype's per-network `safe_service_url` config and unauthenticated GET/POST assumptions in `SafeApiService` are **stale**. Either (a) adopt API Kit v2 client-side with an API key, or (b) self-host the Safe Transaction Service. This is a real dependency decision the requirements must capture. Source: Safe Docs "How to use API Keys" + Safe Help Center migration notice.

---

## MVP Definition

### Launch With (v3.0 — the "production-grade" bar)

The non-negotiable set to call these modules production-grade and tested.

- [ ] **Fix SIWE nonce replay** — single-use, address/session-bound nonce in PrivateTempStore, atomic check-and-delete — *the named security bug; cheapest high-value fix* (`siwe_login`)
- [ ] **Enforce domain + chainId + expiry binding** in `SiweMessageValidator` — *completes "secure SIWE"* (`siwe_login`)
- [ ] **Real Safe creation + read (owners/threshold/nonce)** via client-side Protocol Kit + JSON-RPC — *kills the mock deploy/config path* (`safe_smart_accounts`)
- [ ] **Real propose → sign(n/m) → execute flow** with client-side signing — *the core treasury action* (`safe_smart_accounts`)
- [ ] **Real native + ERC-20 balance display with bignum math** — *restarts the abandoned feature* (`group_treasury`)
- [ ] **Remove mock mode from runtime** (mocks → test fixtures only) — *prevents fabricated-data-in-prod* (`safe_smart_accounts`)
- [ ] **Error/edge states**: wallet reject, wrong network, tx failed/reverted, RPC down — *the prototype's biggest UX gap* (all)
- [ ] **Verified ENS reverse-resolution for display** (replace web3p with plain JSON-RPC) — *humanizes identity + removes abandoned dep* (`siwe_login`)
- [ ] **Test suites (unit/kernel/functional) across all three modules** — *drupal-skills TDD standard; explicit requirement* (all)
- [ ] **Consolidate to one canonical module source per module; clean deps at source** — *explicit requirement; unblocks reliable testing* (all)

### Add After Validation (v3.x)

- [ ] **Fiat conversion of balances** — *once core balances are trusted and a price source is chosen; feature-flagged*
- [ ] **ENS avatars in profiles** — *after name resolution is solid*
- [ ] **Owner-management UI (add/remove Safe owners via Safe tx)** — *once propose/sign/execute is proven for value transfers*
- [ ] **Drupal-role ↔ on-chain-owner drift indicator** — *surfaces mismatch once both layers exist*

### Future Consideration (later milestone)

- [ ] **Multiple wallets per user (address linking)** — *adds takeover surface + primary-address UX; not required for the commons model*
- [ ] **On-chain governance / proposals / voting (Snapshot, Zodiac)** — *explicitly the next milestone per PROJECT.md*
- [ ] **Gas relaying / ERC-4337 paymasters** — *defer until owners-pay-gas is validated*
- [ ] **L2 / multi-chain treasuries** — *one network per Safe for now*

## Feature Prioritization Matrix

| Feature | User Value | Implementation Cost | Priority |
|---------|------------|---------------------|----------|
| Fix SIWE nonce replay | HIGH (security) | LOW | P1 |
| Domain/chainId/expiry binding | HIGH (security) | LOW | P1 |
| JSON-RPC + bignum read layer (shared) | HIGH | MEDIUM | P1 |
| Real native + ERC-20 balances | HIGH | MEDIUM | P1 |
| Real Safe creation + config read | HIGH | HIGH | P1 |
| Real propose/sign/execute flow | HIGH | HIGH | P1 |
| Remove mock mode from runtime | HIGH (safety) | LOW | P1 |
| Error/edge states (reject/network/fail/RPC) | HIGH | MEDIUM | P1 |
| Test suites (all three modules) | HIGH | HIGH | P1 |
| Canonical source + clean deps | MEDIUM | MEDIUM | P1 |
| Verified ENS reverse-resolution display | MEDIUM | MEDIUM | P2 |
| Group-role → Safe-owner mapping/drift | MEDIUM | HIGH | P2 |
| Transaction history view | MEDIUM | MEDIUM | P2 |
| Fiat conversion | MEDIUM | MEDIUM | P3 |
| ENS avatars | LOW | LOW | P3 |
| Multiple wallets per user | LOW | HIGH | P3 |
| On-chain governance | (next milestone) | — | P3 |

**Priority key:** P1 = must have for the production-grade bar · P2 = should have, add when possible · P3 = defer.

## Competitor / Reference Feature Analysis

| Feature | Safe{Wallet} (official) | Generic SIWE dapp (RainbowKit + SIWE) | Our Approach |
|---------|--------------------------|----------------------------------------|--------------|
| Wallet sign-in | n/a (connect only) | Client SIWE → JWT/session | Server-verified SIWE → **Drupal user** keyed on address (find-or-create) |
| Multisig creation | Full UI, all networks | n/a | Client-side Protocol Kit deploy, recorded as a **Group relationship entity** |
| Propose/sign/execute | Native, via Transaction Service | n/a | Same Transaction Service (API-key era), but gated by **Drupal Group permissions** |
| Balances | Native, multi-chain, fiat | Often via Alchemy/Covalent | JSON-RPC native+ERC-20 (configured token list), single network, optional fiat |
| Identity display | Address / ENS | ENS via wagmi hooks | **Verified reverse-resolution** surfaced in Open Social profiles |
| Governance | via 3rd-party (Snapshot/Zodiac) | n/a | **Out of scope** this milestone (data model kept ready) |

**Takeaway:** the differentiator is *not* re-implementing Safe — it's binding a real Safe to a Drupal Group as first-class, access-controlled, ENS-humanized content inside Open Social. The "keep strong" Drupal scaffolding (relation plugin, treasury service, entities, access handlers) is exactly that differentiator and should be preserved; the "rebuild weak" work is the on-chain truth layer (RPC reads, real signing/execution, bignum balances) plus tests.

## Sources

- [Sign-In with Ethereum docs (login.xyz / EIP-4361)](https://docs.login.xyz/) — nonce single-use, domain binding, session model — HIGH
- [MetaMask SIWE guide](https://docs.metamask.io/metamask-connect/evm/guides/sign-data/siwe/) — domain-binding anti-phishing, nonce/expiry/origin validation — HIGH
- [Safe Docs — Propose and confirm transactions](https://docs.safe.global/sdk/api-kit/guides/propose-and-confirm-transactions) — propose→confirm off-chain flow — HIGH
- [Safe Docs — Execute transactions (Protocol Kit)](https://docs.safe.global/sdk/protocol-kit/guides/execute-transactions) — threshold-then-execute — HIGH
- [Safe Docs — Smart account overview](https://docs.safe.global/advanced/smart-account-overview) — owners/threshold/owner types — HIGH
- [Safe Docs — How to use API Keys](https://docs.safe.global/core-api/how-to-use-api-keys) + [Help: migrate to new endpoint](https://help.safe.global/en/articles/395657-action-needed-migrate-to-safe-s-api-new-endpoint) — **public API retired 2025-10-27; API key + `api.safe.global` + chainId required** — HIGH
- [ENS Front-End Design Guidelines](https://docs.ens.domains/dapp-developer-guide/front-end-design-guidelines) — forward-resolution check after reverse-resolution; truncation (first4/last4); identicon checksum — HIGH
- [ENSIP-3 Reverse Resolution](https://docs.ens.domains/ensip/3/) / [ENSIP-12 Avatar Text Records](https://docs.ens.domains/ensip/12/) — reverse records + avatars — HIGH
- [QuickNode — ERC-20 balance via RPC](https://www.quicknode.com/guides/quicknode-products/apis/how-to-look-up-wallet-balance-of-an-erc20-token-using-rpc-api) — `balanceOf` selector `0x70a08231`, hex→int, decimals — MEDIUM
- **Direct source inspection (2026-05-31, this repo):** `siwe_login/src/Controller/SiweAuthController.php` (nonce never validated/consumed → replay), `siwe_login/src/Service/{SiweAuthService,EthereumUserManager,EnsResolver}.php`, `safe_smart_accounts/src/Service/{SafeBlockchainService,SafeApiService}.php` (mock layer; real Transaction Service path coded but `isMockMode()`-gated), `group_treasury/src/Service/GroupTreasuryService.php` (strong Group-binding) — HIGH

---
*Feature research for: production-grade web3 (SIWE identity + Safe Group treasuries + on-chain balances) on Drupal/Open Social*
*Researched: 2026-05-31*
