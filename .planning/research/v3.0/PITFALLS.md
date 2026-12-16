# Pitfalls Research

**Domain:** Production-grade web3 on Drupal/Open Social — SIWE wallet identity, Safe smart-account treasuries bound to Drupal Groups, on-chain balance reads (handles **identity + funds**)
**Researched:** 2026-05-31
**Confidence:** HIGH (SIWE/EIP-4361, EIP-1271, EIP-2/ECDSA malleability, Safe API-key change, and Drupal CSRF/access mechanics all verified against official docs; prototype bugs verified by source inspection per STACK.md/FEATURES.md)

> **How to read this file.** Pitfalls are ordered by severity because this milestone touches identity and money. Each has a *warning sign* (how to detect it), an *actionable prevention*, and a *suggested phase*. The phases referenced are a recommendation to the roadmap author — see the **Pitfall-to-Phase Mapping** at the end for the consolidated view. Every known prototype bug from the milestone context is represented and cross-referenced as **[PROTOTYPE BUG]**.
>
> **Suggested phase skeleton this file assumes** (roadmap may rename):
> - **Phase A — Consolidation & deps** (one canonical source per module, kill `web3p/web3.php` + `replace` hack, relax `ext-gmp`, regenerate lock, `core-dev` pin)
> - **Phase B — SIWE hardening** (nonce, field-binding, EIP-1271, session)
> - **Phase C — Shared RPC + bignum read layer** (EthRpcClient, brick/math, ERC-20 decimals, error contract)
> - **Phase D — Safe accounts (real on-chain path)** (client-side Protocol Kit, Transaction Service w/ API key, remove mock mode)
> - **Phase E — Group treasury binding + balances** (role↔owner reconciliation, treasury tab, balance display)
> - **Phase F — Test suites / TDD** (woven through A–E; called out separately because it's an explicit requirement and a gating standard)

---

## Critical Pitfalls

### Pitfall 1: SIWE nonce never consumed or bound — signed message is replayable [PROTOTYPE BUG]

**What goes wrong:**
The server issues a nonce (`/siwe/nonce` writes `siwe_nonce_lookup:<nonce>` to `cache.default`) but `verify()` never reads, validates, or deletes it, and the nonce is never tied to an address or session. A captured `(message, signature)` pair authenticates **anyone who replays it** for the cache TTL. This is account takeover by replay — the single highest-severity bug in the codebase.

**Why it happens:**
The signature-recovery half "works" (correct secp256k1), so the flow *looks* complete in a demo: connect wallet, sign, log in. The nonce lifecycle (issue → bind → atomically consume → reject reuse) is invisible in a happy-path demo and was never wired. Caches are also the wrong store — `cache.default` can be cleared, is not transactional, and offers no atomic check-and-delete.

**How to avoid:**
- Issue the nonce into **`PrivateTempStore`** (per-session, server-side), not `cache.*`. Bind the stored record to the session and, on verify, to the **claimed address** in the SIWE message.
- On verify, perform an **atomic check-and-delete**: load nonce → confirm it exists, is unexpired, matches this session, and matches the message's `nonce` field → delete it **before** finalizing login. Reject unknown/reused/expired nonces with 401.
- Do **not** rely on signature uniqueness as a replay defense — ECDSA signatures are malleable (see Pitfall 4); the nonce is the replay control.
- Enforce `expirationTime` / `issuedAt` / `notBefore` server-side too (the `nonce_ttl` config currently exists but is unused).

**Warning signs:**
`verify()` has no `->get()`/`->delete()` of the nonce; a captured request replays successfully in `curl`; nonce store is any `cache.*` bin; the same nonce authenticates twice; no test asserts "second use of a nonce → 401."

**Phase to address:** Phase B (SIWE hardening) — *do this first; it is the cheapest high-value fix.*

---

### Pitfall 2: SIWE message fields not bound to server expectations (domain / uri / chainId / expiry)

**What goes wrong:**
The server recovers the signer address but does not verify that the signed message's `domain`, `uri`, `chainId`, `nonce`, and time fields match what the server expects. An attacker phishes a signature on **their** site (different `domain`) and replays it against ours, or signs for a different `chainId`, and the server accepts it because it only checked "is the signature valid for some address."

**Why it happens:**
EIP-4361 binding is enforcement of *message contents*, which is separate from cryptographic recovery. The recovery code is the "keep strong" part; field-binding is the classic omission. EIP-4361 is explicit: *"Wallets MUST check that the `domain` matches the actual signing request source"* and *"checked against a trusted data source such as the browser window."* The server side must mirror this.

**How to avoid:**
In `SiweMessageValidator`, after recovery, assert: `domain` == site host; `uri` origin == site origin; `chainId` == the instance's configured chain; `nonce` == the server-issued nonce (Pitfall 1); `issuedAt`/`expirationTime`/`notBefore` valid against `now`. Any mismatch → reject. Treat these as hard gates, not warnings. Derive the expected `domain`/`uri` from the request host / configured base URL, not from the message itself.

**Warning signs:**
Validator only calls signature recovery and a find-or-create; no comparison of `domain`/`chainId` against server config; a signature produced on a staging origin authenticates on prod; tests don't cover "wrong domain → reject."

**Phase to address:** Phase B (SIWE hardening).

---

### Pitfall 3: Smart-contract wallets (Safe, Argent) can't sign in — and EIP-1271 isn't a pure function

**What goes wrong:**
Two opposite failures: (a) the login path assumes an EOA and rejects smart-contract-wallet users entirely (their "signature" isn't an ECDSA sig over the message — it's validated by their contract's `isValidSignature`), excluding exactly the Safe-owning users this product targets; or (b) EIP-1271 is bolted on naively and the result is cached/trusted permanently, even though *"EIP-1271 implementations are not required to be pure functions and can return different results"* (EIP-4361) — a contract can return "valid now, invalid later" as owners change.

**Why it happens:**
SIWE tutorials default to EOA/EIP-191 verification. Smart-account support requires an on-chain `eth_call` to the wallet contract's `isValidSignature(bytes32,bytes)` resolved **from the message's `chainId`** — and that's a runtime, mutable check. Teams either skip it or treat it like a static signature check.

**How to avoid:**
- Support both paths: EIP-191 recovery for EOAs; **EIP-1271** (`isValidSignature` via `eth_call`, contract resolved from the declared `chainId`) for contract wallets. EIP-4361: *"the contract performing the verification MUST be resolved from the specified chain-id."*
- Because EIP-1271 is not pure, **bind the Drupal session to the `address`, not to a one-time "valid" verdict**, and re-verify on sensitive actions if the wallet is a contract. EIP-4361: *"Sessions MUST be bound to the `address` and not to further resolved resources that may change… the server SHOULD invalidate sessions appropriately"* if the implementation/resources change.
- Decide scope explicitly: if EIP-1271 is out of scope for v3.0, *document it* and fail closed with a clear "smart-contract wallets not yet supported" message — don't silently mis-handle them.

**Warning signs:**
Verification has only an `ecrecover`-style path; a Safe/Argent user can't log in; an EIP-1271 "valid" result is stored and reused indefinitely; no `chainId`-scoped `eth_call` to the wallet contract.

**Phase to address:** Phase B (SIWE), with the `eth_call` riding on the Phase C RPC client.

---

### Pitfall 4: Treating ECDSA signatures as unique / using malleability as identity (no low-s, no recovered-address check)

**What goes wrong:**
Code assumes one message → one signature, e.g. dedupes by signature bytes, or uses signature-equality as a replay guard. ECDSA is **malleable**: for any valid `(r, s, v)`, `(r, secp256k1n − s, flip v)` is *also valid* for the same message and signer. Verified: *"ecrecover() doesn't care at all about malleability… EIP-2 still allows signature malleability for ecrecover()."* So a "seen signature" set is trivially bypassed, and any logic keyed on signature uniqueness breaks.

**Why it happens:**
`ecrecover`/`elliptic-php` recovery accept high-s values (EIP-2's low-s rule applies to *transaction* validity, not the recover precompile). Developers conflate "valid signature" with "unique signature" and skip the low-s normalization that OpenZeppelin's `ECDSA.sol` enforces.

**How to avoid:**
- **Never** use signature bytes as a uniqueness/replay key — use the server-issued nonce (Pitfall 1).
- Verify by **recovered address**, not by signature value: confirm the recovered address equals the address claimed in the SIWE message; that's the identity assertion.
- If you ever store/compare signatures (e.g. Safe owner sigs — Pitfall 6), **enforce low-s** (reject `s > secp256k1n/2`) and a valid `v ∈ {27,28}` before accepting, matching Safe/OpenZeppelin behavior.

**Warning signs:**
A `seen_signatures` table/cache; equality checks on signature hex; no `s`-range or `v` validation; tests pass with one signature but a malleated variant also authenticates.

**Phase to address:** Phase B (SIWE recovery hardening) + Phase D (Safe signature acceptance).

---

### Pitfall 5: Server-side custody of private keys / signing on the server

**What goes wrong:**
To "let the server execute treasury transactions automatically," a private key is placed on the server. One server compromise drains **every** Group treasury, and the non-custodial commons becomes a custodial honeypot (withheld from the public copy: legal work). This is the worst possible outcome for a funds-handling product.

**Why it happens:**
PHP devs reach for "do it server-side" by reflex, and the mock `SafeBlockchainService` *implies* the server can transact. Reimplementing it "for real" naturally suggests holding a key.

**How to avoid:**
- **Architectural rule, non-negotiable:** all signing/execution happens **client-side in the user's wallet** via `@safe-global/protocol-kit` (JS). PHP only **reads** chain state and **records/tracks** addresses and tx hashes. (STACK.md decision #1.)
- Never add a signer key to `settings.php`, env, or Key/State. Server-side signing is deferred to a **later** milestone behind a real KMS/HSM and is explicitly out of scope now.
- Code-review gate: any PR introducing a private key, mnemonic, or `eth_sendRawTransaction` from PHP is rejected by default.

**Warning signs:**
A `PRIVATE_KEY`/`MNEMONIC` env var or Key entry; PHP code that signs or broadcasts; "relayer"/"automated disbursement" language in v3.0 scope; `eth_sendTransaction`/`eth_sendRawTransaction` calls from the server.

**Phase to address:** Phase D (Safe architecture) — establish the rule before any Safe code lands; enforce in Phase F review checklist.

---

### Pitfall 6: Trusting client-posted signatures / tx hashes without server-side verification [PROTOTYPE BUG]

**What goes wrong:**
`safe_smart_accounts` stores Safe signatures **without server-side cryptographic verification** (`validateSignatures()` is a mock returning `TRUE`), relying on the Safe contract to reject bad sigs on-chain. The DB signature store is therefore **unauthenticated attacker input**: a client can POST arbitrary signatures, fake "2 of 3 signed" UI states, or associate forged confirmations with a transaction. Similarly, trusting a client-posted **tx hash** as "executed" lets the UI claim "your money moved" when nothing happened on-chain.

**Why it happens:**
"The Safe contract will reject it anyway" feels safe, but it ignores everything *before* on-chain execution: the off-chain signature-collection state, the pending-tx UI, accountability ledgers — all driven by unverified client data. Mock mode made this invisible.

**How to avoid:**
- **Verify every signature server-side before persisting**: recover the signer, confirm it's a current on-chain Safe owner (Pitfall 7), confirm it signs the exact EIP-712 Safe-tx hash, enforce low-s/valid-v (Pitfall 4). Reject otherwise.
- **Never trust a client-posted tx hash as truth.** Resolve status from chain: `eth_getTransactionReceipt` and check `status`; for multisig, reconcile against the Safe Transaction Service. The mock `getTransactionStatus()` that fabricates statuses via `crc32` must be deleted.
- Treat the off-chain signature store as **untrusted until verified** — apply the same rigor you'd apply to a payment webhook.

**Warning signs:**
`validateSignatures()` returns a constant; signatures inserted on POST with no recovery; UI confirmation count derived from DB rows a client can create; "executed" state set from a request param, not a receipt; `crc32`-based status.

**Phase to address:** Phase D (Safe real path) — gated by Phase C (need RPC `eth_call`/`eth_getTransactionReceipt`).

---

### Pitfall 7: Conflating Drupal permissions with on-chain Safe ownership (no reconciliation)

**What goes wrong:**
The system treats "has the Drupal Group permission to propose/sign/execute" as equivalent to "is an on-chain Safe owner." They are independent: on-chain ownership changes **only** via a Safe transaction (gas-costing, threshold-gated). A Group admin grants a Drupal role and assumes the user can now sign — but the wallet isn't a Safe owner, so on-chain execution fails; or worse, a former owner retains on-chain power after losing the Drupal role. Auto-syncing owners on every role change would silently fire on-chain txs.

**Why it happens:**
Both layers are "who can act on the treasury," so they collapse in the mental model. The prototype scaffolds `GroupRoleAssign/RemoveSubscriber` and group permissions, which invites the assumption that Drupal roles drive on-chain ownership.

**How to avoid:**
- Keep two **explicit, separate** layers: Drupal Group permission = *off-chain UI/action gate*; on-chain owner set = *authority that actually moves funds*.
- **Read the owner set + threshold from chain** (`eth_call` to the Safe), never from mock or from Drupal roles. Reconcile and **surface drift** ("3 Drupal signers, 2 on-chain owners") rather than auto-correcting.
- Owner changes are **deliberate Safe owner-management transactions**, proposed/signed like any other — never a side effect of a Drupal role edit.

**Warning signs:**
Owner list rendered from `group_content` roles instead of an on-chain read; a role-change subscriber that attempts to add/remove Safe owners; no "on-chain owners" view distinct from "Drupal signers"; threshold read from config rather than the contract.

**Phase to address:** Phase E (Group↔Safe binding), reading via Phase C RPC.

---

### Pitfall 8: Integer/float corruption of wei and token balances [PROTOTYPE BUG]

**What goes wrong:**
`hexdec()` on a wei value returns a PHP `float` above ~9.2e18 (< 10 ETH), and 64-bit `int` overflows there too; `float` loses precision past 2^53. Balances are silently wrong — a treasury showing the wrong number is a trust-destroying, potentially fund-misdirecting bug. The abandoned balance feature had exactly this.

**Why it happens:**
`hexdec()`/`intval()`/`(float)` are the obvious PHP tools and work fine for small test amounts, so the overflow is invisible until a real balance crosses ~9.2 ETH. uint256 simply doesn't fit any native PHP numeric type.

**How to avoid:**
- Use **`brick/math`** for *all* uint256/wei math; treat every on-chain value as a **string** end-to-end. Parse hex with `BigInteger::fromBase(ltrim($hex,'0x'),16)`; scale to human units with `BigDecimal` using the token's `decimals()`. (STACK.md decision #3.)
- **Ban** `hexdec`, `intval`, `(int)`, `(float)`, and `*`/`/` on balance values in review and (ideally) a static-analysis/grep CI check.
- Test the boundaries: max-uint256, exactly 2^53, ~9.2 ETH, 1 wei, zero.

**Warning signs:**
Any `hexdec()`/`(float)`/`(int)` near a balance; balances rendered with PHP arithmetic operators; correct in tests with 1 ETH but wrong with 100 ETH; scientific-notation (`9.2E+18`) leaking into the UI.

**Phase to address:** Phase C (shared bignum read layer) — single source of truth for all three modules.

---

### Pitfall 9: ERC-20 `decimals` assumed to be 18 (or read once and trusted)

**What goes wrong:**
Code divides every token balance by `10**18`. USDC/USDT use **6** decimals; WBTC uses **8**; some tokens use 0 or non-standard values. A 1000-USDC balance displays as `0.000000000001 USDC` (or a giant number) — visibly broken, and dangerous if any spend logic keys off the displayed amount.

**Why it happens:**
ETH is 18 decimals, so 18 becomes the lazy default. `decimals` is a per-token on-chain value, not a constant, and `eth_call` to `decimals()` is an extra round-trip teams skip.

**How to avoid:**
- For each token, `eth_call` `decimals()` (and `symbol()`) and scale by `10**decimals` via `brick/math` `BigDecimal`. Never hardcode 18 for ERC-20.
- Maintain a **configured token list per network** (raw JSON-RPC can't enumerate "all tokens held" without an indexer — see Pitfall 18). Cache `decimals`/`symbol` per token address (they're effectively immutable).
- Handle tokens that don't implement `decimals()`/`symbol()` (older/non-standard) gracefully.

**Warning signs:**
`10**18` literal in token scaling; USDC shown with 12+ leading zeros; no `decimals()` call in the ERC-20 path; token list hardcoded to ETH only.

**Phase to address:** Phase C (RPC/bignum) + Phase E (token-list config on the treasury).

---

### Pitfall 10: Mock-as-runtime — shipping fabricated addresses, balances, and "confirmed" statuses [PROTOTYPE BUG]

**What goes wrong:**
The entire PHP on-chain layer is mock (`mock_mode` defaults **TRUE**): `deploySafe()` returns a random hex address, `getPendingTransactions()` invents confirmations, `getTransactionStatus()` fabricates statuses via `crc32`. If any of this reaches users, the UI shows a fake Safe address, fake balances, and fake "your transaction confirmed" — catastrophic for a funds product, and it masks that the real path was never built.

**Why it happens:**
Mock mode let the UI be built without a chain, and the default was never flipped. "Keep it as a fallback when RPC is down" is the tempting rationalization that keeps fabricated data in the runtime path.

**How to avoid:**
- **Remove mock mode from the runtime entirely.** Mocks live only in the **test suite** as fixtures. There is no `mock_mode` config in production code paths.
- When RPC is down, show an **explicit error state** (Pitfall 13), never fabricated data. "Fake fallback" is an anti-feature.
- Grep CI gate: fail the build if `mock_mode`, `crc32(`-as-status, or random-address generation appears outside `tests/`.

**Warning signs:**
`mock_mode` default true; random/`crc32` data in service classes; a "demo mode" that returns plausible numbers; no real `eth_call`/`eth_getTransactionReceipt` anywhere; UI works with `WEB3_ENABLED=true` but no RPC configured.

**Phase to address:** Phase D (Safe) — removal is a hard exit criterion; reinforced by Phase F tests owning the mocks.

---

### Pitfall 11: Secrets (RPC URL with key, Safe API key) committed in exported config

**What goes wrong:**
The Safe Transaction Service now needs an **API key** (Pitfall 12), and RPC endpoints may carry keys. Putting these in module `config/install` YAML or a `drush cex` export commits secrets to git and bakes them into the distribution image — leaking credentials across every instance.

**Why it happens:**
Drupal config is the natural home for settings, and this project's philosophy is "config in module install dirs." But that's for **non-secret** distribution config; secrets must not be in exported config.

**How to avoid:**
- Store secrets via the **Key** module and/or **`State`**, sourced from environment (`getenv()` in `settings.php`, per the project's 12-factor pattern — `GEMINI_API_KEY`, `RESEND_API_KEY`, `ETHEREUM_PROVIDER_URL` already do this). Add `SAFE_API_KEY` the same way.
- Config schema may *reference* the key (key id / state name), never the secret value. Nothing secret in `config/install`, `config/optional`, or any `drush cex` diff.
- Keep RPC override (`ETHEREUM_PROVIDER_URL`) and any Safe API key as **runtime `$config[]`/State overrides**, matching the established Solr/Qdrant/Gemini pattern.

**Warning signs:**
An API key string in any YAML under `config/`; a key visible in `drush cex` output; secrets hardcoded in a service; the same key shipped in the Docker image for all instances.

**Phase to address:** Phase A (deps/config plumbing) for the pattern; Phase D when the Safe API key is introduced.

---

### Pitfall 12: Stale Safe Transaction Service assumptions — public API retired 2025-10-27

**What goes wrong:**
The prototype's `SafeApiService` assumes per-network `safe_service_url` and unauthenticated GET/POST. As of **2025-10-27** the public Safe Transaction Service requires an **API key** for production; unauthenticated access is exploration-only (verified: **2 RPS / 5,000 requests per month**), and endpoints moved to a unified `api.safe.global/tx-service/<chain>/api/v2/...` pattern resolved by chain. The old assumptions will hit rate limits / 401s in production.

**Why it happens:**
The prototype predates the change; "it worked when I tested it" against the old free endpoint. Rate limits don't bite in a demo with a handful of calls.

**How to avoid:**
- Adopt **API Kit v2** client-side with a **Safe API key** (stored per Pitfall 11), or **self-host** the Transaction Service. Decide explicitly — it's a real dependency decision (FEATURES.md flags this).
- Update config model from `safe_service_url` per network to **API key + chainId** (API Kit v2 resolves the URL).
- Design for the **2 RPS unauth / quota** reality: cache, back off, and never poll tightly (Pitfall 14).

**Warning signs:**
Code hits legacy `safe-transaction-*.safe.global` hosts; no API key in the request; 401/429 from the Transaction Service; per-network base-URL config; polling that exceeds 2 RPS unauthenticated.

**Phase to address:** Phase D (Safe accounts).

---

### Pitfall 13: Lying / unreliable / down RPCs surfaced as `0` or as truth

**What goes wrong:**
Public RPCs (Pocket portal, free tiers) time out, rate-limit, or return stale/incorrect data; a malicious or misconfigured RPC can simply **lie** about balances or call results. If a read failure renders as `0` (or fabricated data, Pitfall 10), members see "the treasury is empty" — false alarm, eroded trust. Trusting a single untrusted RPC for funds-relevant reads is a data-integrity risk.

**Why it happens:**
`eth_getBalance` "usually works," and the unhappy path (timeout, 429, malformed hex, reorged value) is easy to skip. A `catch (\Exception)` that returns `0` looks harmless.

**How to avoid:**
- Every RPC read is wrapped: try/catch → **cached last-known value + explicit "couldn't reach network / updated Xs ago" state**, never a silent `0`.
- Show a **"last updated" timestamp** and a manual refresh so a stale number reads as stale, not as current.
- For high-value confirmations, prefer a **trusted/owned RPC** or cross-check against the Safe Transaction Service / a second provider; don't make irreversible UX claims ("funds received") off a single public-RPC read.
- Validate RPC responses (well-formed hex, expected length) before parsing.

**Warning signs:**
`catch { return 0; }` in balance code; no timestamp on balances; a treasury flips to `0` then back; single hardcoded public RPC for funds reads; no timeout on the Guzzle client.

**Phase to address:** Phase C (RPC error contract) + Phase E (treasury UI states).

---

### Pitfall 14: Tight tx-polling without Queue/Lock — hammering RPCs and racing on receipts

**What goes wrong:**
Polling `eth_getTransactionReceipt`/Transaction Service in a request cycle or a naive cron loop, with no concurrency control, multiplies calls (every page load, every concurrent admin), blows the 2 RPS Safe limit (Pitfall 12) and public-RPC rate limits, and races multiple workers updating the same tx row to inconsistent states.

**Why it happens:**
"Just poll until confirmed" is the obvious approach; Drupal's Queue API and `lock` service aren't reached for until something breaks under concurrency.

**How to avoid:**
- Move tx status reconciliation into the **Queue API** (a queue worker), not the request path. Use the **`lock`** service so only one worker reconciles a given tx/Safe at a time.
- Back off and cache; respect rate limits; debounce balance/status refreshes (~30–60s cache per FEATURES.md), with manual refresh as the user-driven path.
- Make reconciliation **idempotent** and finality-aware (Pitfall 15).

**Warning signs:**
RPC calls in a route/controller render path; cron polling with no lock; duplicate "executed" notifications; 429s under light concurrent use; tx state flapping.

**Phase to address:** Phase D (tx tracking) + Phase C (rate-limit-aware client).

---

### Pitfall 15: Ignoring reorgs / finality — treating 1 confirmation as final

**What goes wrong:**
A tx/receipt seen at the chain head can be **reorged out**; a balance read at the tip can reflect a block that gets orphaned. Marking a treasury spend "confirmed/final" on first sight can show funds moved when they later didn't (or double-fire notifications when the canonical block re-includes it).

**Why it happens:**
On testnets and in demos, reorgs are rare and unnoticed; "got a receipt → done" is the intuitive model.

**How to avoid:**
- Require a **confirmation depth** before declaring finality (configurable; more on mainnet, fewer acceptable on the Sepolia default). Track `Proposed → Executing → Executed(pending finality) → Final`.
- Re-check status on reorg/idempotently in the queue worker (Pitfall 14); don't fire irreversible UX ("funds received") until finality threshold met.
- For balances, the cache + timestamp model (Pitfall 13) naturally tolerates short-lived tip changes.

**Warning signs:**
"Confirmed" set at 1 confirmation; no confirmation-depth config; a tx shown executed then disappearing; notifications that can't be un-sent fired at the tip.

**Phase to address:** Phase D (tx lifecycle state machine).

---

### Pitfall 16: Missing CSRF protection on JS-called write endpoints

**What goes wrong:**
The web3 modules expose write routes called from JS (record Safe address, store a (verified) signature, trigger reconciliation). On cookie-authenticated requests, omitting CSRF protection lets a malicious page forge state-changing requests as the logged-in user. Verified: Drupal requires the CSRF check on **non-safe methods** for cookie auth; it does **not** apply to GET/HEAD/OPTIONS/TRACE.

**Why it happens:**
Custom JSON routes often skip `_csrf_token`/`_csrf_request_header_token`; devs assume "it's behind login" is enough. CSRF is specifically the gap that login doesn't close.

**How to avoid:**
- Add **`_csrf_request_header_token: 'TRUE'`** (System-module requirement; superseded REST's `_access_rest_csrf`) to every state-changing route, and have the JS fetch the token from **`/session/token`** and send it as `X-CSRF-Token`. Per `drupal-skills` standards for JS-called write endpoints.
- Keep reads (GET) idempotent and side-effect-free so they need no token; never perform writes on GET.

**Warning signs:**
A `*.routing.yml` POST/PATCH/DELETE route with no `_csrf_*` requirement; JS POSTs without `X-CSRF-Token`; writes triggered by GET; functional test missing a "no token → 403" case.

**Phase to address:** Phase D/E (any new write routes); pattern set in Phase A standards.

---

### Pitfall 17: Broken or uncached access control on treasury/Safe entities

**What goes wrong:**
Two failure modes: (a) entity/route access handlers don't actually gate who can view/propose/sign on a treasury (e.g., relying on the form being hidden, or permissions not checked in the access handler), leaking treasury data or actions across Group boundaries; (b) access **results aren't cached correctly** — missing cache contexts (`user`, `user.permissions`, group membership) mean Drupal's render/dynamic-page cache serves one user's allowed view to another, or caches a "denied" forever. For a funds + Group-scoped feature, both are serious.

**Why it happens:**
Custom entities need explicit access handlers and correct `getCacheContexts()`/`getCacheTags()` on access results; it's easy to return `AccessResult::allowed()` without `->addCacheContexts([...])->cachePerPermissions()`/`->cachePerUser()` or relevant group cache contexts. The v1.0 platform already cares deeply about permission-aware behavior (pre/post-filter) — the same rigor must extend here.

**How to avoid:**
- Implement real **entity access handlers** checking Group membership + the specific propose/sign/execute permission; never depend on UI hiding.
- On every access result, add the right **cache contexts/tags** (`cachePerUser()` / `cachePerPermissions()` / group-membership context) and invalidate on membership/role/treasury changes. Follow `drupal-skills` access patterns.
- Test cross-user/cross-Group: User A of Group 1 must not see/act on Group 2's treasury, and a cached page for A must not leak to B.

**Warning signs:**
Access handler returns `allowed()` with no cache metadata; treasury tab visible to non-members; a page cached for one user shown to another; no Kernel test for cross-Group access.

**Phase to address:** Phase E (Group binding + access), tests in Phase F.

---

### Pitfall 18: Cross-chain / cross-network replay and "one Safe, one chain" violations

**What goes wrong:**
A Safe address is deterministic and can exist at the **same address on multiple chains**; a transaction/signature crafted for one chain (or a config that mixes mainnet reads with a Sepolia Safe) can be confused or replayed across networks. Reading balances for the wrong chain, or proposing against the wrong chainId, sends funds/queries into the void or to the wrong network.

**Why it happens:**
The Safe SDK and RPC are network-parameterized, and "it's the same address" hides that chainId is load-bearing. The default is Sepolia but instances may run mainnet; a single hardcoded chain leaks.

**How to avoid:**
- Treat **one Safe = one chain**; carry `chainId` explicitly through every read, propose, sign, and execute, and validate it matches the configured network (ties to Pitfall 2 SIWE chainId binding and Pitfall 12 chainId-resolved endpoints).
- Detect **wrong-network** in the client (read wallet `chainId`, compare to the Safe's network, prompt `wallet_switchEthereumChain`) — a top prototype UX gap.
- Don't build a multi-chain aggregator (anti-feature); per-instance single network keeps replay surface small.

**Warning signs:**
Hardcoded chain; balance read on a different chain than the Safe; no wrong-network prompt; signatures accepted without chainId context; the same Safe used across networks in config.

**Phase to address:** Phase D (Safe/tx) + Phase E (network config) + Phase B (SIWE chainId).

---

### Pitfall 19: Session fixation / half-created accounts in the SIWE login flow

**What goes wrong:**
(a) A user row is created **before** a valid signature is verified (e.g., on nonce request or on wallet connect), leaving orphan/half-provisioned accounts and a pre-auth account-creation surface. (b) The session ID isn't regenerated at `user_login_finalize`, enabling **session fixation** — an attacker who fixes a session id before login rides the authenticated session after.

**Why it happens:**
Wallet-connect and account-find-or-create get interleaved; and Drupal's `user_login_finalize()` is trusted to "just handle sessions" without confirming session regeneration around the SIWE entry point.

**How to avoid:**
- **No user/account state changes until** signature + nonce + field-binding all pass. Find-or-create happens only after `verify()` succeeds.
- Ensure the session is **regenerated on login** (Drupal's standard login path does this; confirm the SIWE controller routes through `user_login_finalize()` and doesn't pre-seed an authenticated session). Handle wallet **user-rejection (EIP-1193 code 4001)** by resetting UI with no side effects.
- Test: cancelling the wallet popup creates no user; replaying an old session id post-login fails.

**Warning signs:**
A user is created on `/siwe/nonce` or on connect; session id unchanged across login; orphan `eth_*` users with no successful login; rejection (4001) leaves a half-state.

**Phase to address:** Phase B (SIWE flow).

---

### Pitfall 20: Three drifting module copies + stale lock + over-strict deps [PROTOTYPE BUG]

**What goes wrong:**
The same modules exist in multiple repos/copies (the original prototype lives in `~/Code/os-sandbox/open-social-coolify` as git subtrees; the canonical ones are on drupal.org). Fixing a bug in one copy leaves the others vulnerable — e.g., the nonce-replay fix lands in one place and the live site runs another. Plus: a **stale `composer.lock`** (content-hash mismatch), an over-strict **`ext-gmp`** require on `elliptic-php` (it runs on bcmath), and a **`replace: {"web3p/web3.php": "*"}`** hack masking a `psr/http-message` conflict. These make builds non-reproducible and tests untrustworthy.

**Why it happens:**
Rapid prototyping forked copies; the lock and dep hacks accreted to "make it install." Without one canonical source, security fixes don't propagate.

**How to avoid:**
- **Consolidate to one canonical source per module** (the drupal.org module); land local fixes upstream; delete the divergent copies. This is an explicit milestone requirement and a **prerequisite for reliable tests**.
- Drop `web3p/web3.php` from `siwe_login` upstream → remove the `replace` hack; relax `elliptic-php`'s `ext-gmp` at source (PR or composer patch: `require` → `suggest`); **regenerate `composer.lock`** as a consequence (STACK.md). Ship `ext-bcmath`, not `ext-gmp`.
- Pin **`drupal/core-dev:^10.6`** so PHPUnit stays 9.x (latest core-dev pulls PHPUnit 11 and breaks 10.6 test base classes).

**Warning signs:**
Two files with the same module name in different repos; `composer install` warns "lock file out of date"; `replace` directives for your own deps; `--ignore-platform-req=ext-gmp` in build scripts; PHPUnit 11 pulled into a Drupal 10 project.

**Phase to address:** Phase A (consolidation & deps) — *foundational; do before deep test/feature work.*

---

### Pitfall 21: Zero automated tests on identity/funds code [PROTOTYPE BUG]

**What goes wrong:**
All three modules have **zero tests**. Every fix above (nonce single-use, field-binding, bignum, signature verification, access control, mock removal) is unverifiable and will silently regress. For identity + funds, untested is unshippable per `drupal-skills`.

**Why it happens:**
Prototypes skip tests; mock mode made "it works" feel sufficient. TDD wasn't applied.

**How to avoid:**
- **TDD, outside-in** (drupal-skills): write the failing test first for each hardening item. Minimum coverage:
  - **Unit:** nonce single-use/binding, SIWE field-binding, ECDSA recovery + low-s, bignum hex→dec + decimal scaling (boundaries: max-uint256, 2^53, ~9.2 ETH, 1 wei), ERC-20 decimals scaling.
  - **Kernel:** entities/services, entity access (cross-Group denial), config schema, queue worker reconciliation.
  - **Functional:** SIWE login happy/replay/wrong-domain/rejected-wallet paths, treasury tab visibility, CSRF on write routes.
- Mocks live **only** in tests (Pitfall 10). Pin `core-dev:^10.6` (Pitfall 20) so PHPUnit 9 matches core.

**Warning signs:**
No `tests/` dir; "I'll add tests later"; a security fix with no accompanying failing-then-passing test; CI with no PHPUnit run.

**Phase to address:** Phase F (test suites), woven through A–E as each feature lands.

---

## Technical Debt Patterns

| Shortcut | Immediate Benefit | Long-term Cost | When Acceptable |
|----------|-------------------|----------------|-----------------|
| Keep `mock_mode` as a "fallback" | UI works without RPC | Fabricated balances/statuses reach users; masks missing real path | **Never** in runtime; mocks belong in `tests/` only |
| Nonce in `cache.default` not `PrivateTempStore` | Less plumbing | No atomic consume → replay (the live bug) | Never |
| `hexdec()`/floats for balances | Trivial to write | Silent overflow > ~9.2 ETH; wrong treasury numbers | Never for on-chain values |
| `replace: {"web3p/web3.php": "*"}` | Makes composer install | Masks real psr conflict; brittle; confuses resolution | Never — fix at source (drop the dep) |
| `--ignore-platform-req=ext-gmp` | Build proceeds | Doesn't fix metadata; hides the real posture | Build-time stopgap only, never permanent |
| Trust client-posted signatures (Safe rejects on-chain) | No server verification code | Unauthenticated DB store; fake "n/m signed" UI | Never for a funds feature |
| Skip CSRF on JS write routes | Faster endpoint | Forged state-changing requests as the user | Never on non-safe methods with cookie auth |
| Hardcode `decimals=18` / single chain | Less config | USDC displays wrong; cross-network confusion | Never — read `decimals`, carry `chainId` |
| One-confirmation "final" | Simpler state | Reorg shows phantom spends | Acceptable only on Sepolia testnet with a clear "testnet" label |
| Defer tests "until features work" | Faster demo | Every security fix regresses unverifiably | Never on identity/funds code |
| Server-held signer key for "automation" | Auto-execution | Custodial honeypot; one breach drains all | Never in v3.0 (later milestone w/ KMS only) |

## Integration Gotchas

| Integration | Common Mistake | Correct Approach |
|-------------|----------------|------------------|
| **Safe Transaction Service** | Unauthenticated per-network `safe_service_url` GET/POST | API Kit v2 + **API key** (post-2025-10-27), `api.safe.global` resolved by chainId; or self-host. 2 RPS/5k-mo unauth = exploration only |
| **Safe signing/execution** | Reimplement a real executor in PHP (server key) | **Client-side `@safe-global/protocol-kit`** (viem-based, no ethers); PHP reads/tracks only |
| **Public RPC (Pocket portal)** | Trust a single RPC; render failures as `0` | Timeouts + try/catch → cached last-known + explicit error/timestamp; trusted RPC or cross-check for funds confirmations |
| **JSON-RPC reads from PHP** | Pull in `web3p/web3.php` (psr ^1 conflict + ReactPHP) | ~120-line Guzzle `EthRpcClient` (`eth_getBalance`, `eth_call`); reuses existing `psr/http-message ^2` |
| **ERC-20 contracts** | Assume `decimals=18`; assume `decimals()`/`symbol()` exist | `eth_call` `decimals()`/`symbol()` per token; handle non-standard; configured token list per network |
| **secp256k1 (`elliptic-php`)** | Swap the crypto lib over the `ext-gmp` metadata | Keep the lib (runs on bcmath); relax metadata at source; never replace working crypto |
| **ENS resolution** | Trust client-supplied `ens:` name in the SIWE message; forward-only resolve | Server-side **reverse-resolve address→name then forward-resolve name→address**; reject on mismatch (ENS guideline) |
| **EIP-1271 (smart wallets)** | Treat `isValidSignature` result as static/pure | `eth_call` resolved from message `chainId`; re-verify on sensitive actions; bind session to address |
| **Drupal Queue/Lock** | Poll tx status in request path | Queue worker + `lock` service; idempotent, rate-limit-aware, finality-aware reconciliation |

## Performance Traps

| Trap | Symptoms | Prevention | When It Breaks |
|------|----------|------------|----------------|
| RPC reads in render path | Slow treasury tab; RPC 429s on page load | Cache (~30–60s) + "last updated"; manual refresh; reads in a service, not inline | A handful of concurrent viewers |
| Tight tx polling, no lock | 429s under light use; tx state flaps; dup notifications | Queue API + `lock`; backoff; debounce | A few concurrent admins / any cron loop |
| Re-reading immutable `decimals`/`symbol` each load | Extra RPC round-trips per token per view | Cache per token address (immutable) | Multiple tokens × multiple viewers |
| Unauthenticated Safe Tx Service polling | Hits 2 RPS / 5k-mo wall → 429 | API key + caching + backoff | Almost immediately in production |
| Missing cache contexts → cache thrash or leak | Wrong user's view served, or no caching at all | Correct `cachePerUser`/`cachePerPermissions`/group context + tags | First multi-user access |

## Security Mistakes

| Mistake | Risk | Prevention |
|---------|------|------------|
| Nonce never consumed/bound [PROTO] | Replay → account takeover | PrivateTempStore, atomic check-and-delete, address/session-bound |
| No domain/chainId field-binding | Phishing-signed message replays on our site | Assert `domain`/`uri`/`chainId`/expiry == server config |
| Signature-uniqueness as replay guard | Malleated sig bypasses it | Nonce is the control; verify by recovered address; enforce low-s/valid-v |
| Trusting client sigs/tx hashes [PROTO] | Forged "n/m signed", fake "executed" | Server-side recover + owner check + EIP-712 hash match; status from receipt/Tx Service |
| Server-side private key | One breach drains all treasuries | Client-side signing only; no key in env/Key/State |
| Secrets in exported config | Credential leak across instances | Key/State + env (`getenv()`); never in `config/install` or `cex` |
| No CSRF on JS write routes | Forged state-changing requests | `_csrf_request_header_token: TRUE` + `/session/token` header |
| Broken/uncached entity access | Cross-Group treasury leak; cached allow served to denied user | Real access handlers + correct cache contexts/tags |
| EIP-1271 result cached as static | Stale "valid" after owners change | Re-verify; bind session to address, not verdict |
| Half-created accounts / session fixation | Pre-auth account surface; fixed-session ride | No state change pre-verify; regenerate session on login |
| Cross-chain replay / wrong network | Funds/queries to wrong chain | One Safe = one chain; carry chainId; wrong-network prompt |

## UX Pitfalls

| Pitfall | User Impact | Better Approach |
|---------|-------------|-----------------|
| RPC failure shown as `0` balance | "Our treasury is empty!" false alarm | Explicit "couldn't reach network" + last-updated + cached value |
| No wrong-network detection | Every action fails confusingly (wallet on Mainnet, Safe on Sepolia) | Read `chainId`, prompt `wallet_switchEthereumChain` |
| Fabricated "confirmed" status (mock) | "My money moved" when it didn't | Real receipt polling + finality; explorer links |
| Wallet rejection (4001) errors out | Looks broken on a normal cancel | Catch 4001, reset UI cleanly, no side effects |
| Stale balance, no timestamp | Reads as broken/current when it's old | "Updated Xs ago" + manual refresh |
| ENS name shown unverified | Impersonation (`vitalik.eth` spoof) | Reverse-then-forward verify before display; checksum/identicon |
| uint256 shown in scientific notation | `9.2E+18` gibberish to members | brick/math BigDecimal string formatting |
| Drupal "signer" who isn't an on-chain owner | "I have permission but signing fails" | Surface role↔owner drift; explain the two layers |

## "Looks Done But Isn't" Checklist

- [ ] **SIWE login:** Often missing nonce **consume + bind** — verify a replayed `(message,signature)` and a reused nonce both 401
- [ ] **SIWE login:** Often missing **domain/chainId/expiry** binding — verify a signature from another origin/chain is rejected
- [ ] **Smart-contract wallets:** Often missing **EIP-1271** path — verify a Safe-owned wallet can (or is explicitly told it can't) log in
- [ ] **Safe signatures:** Often missing **server-side verification** — verify a forged signature POST is rejected, not stored
- [ ] **Safe execution:** Often missing **real on-chain path** — verify the Safe address exists on-chain (explorer), not a mock random hex
- [ ] **Mock mode:** Often still **wired into runtime** — grep for `mock_mode`/`crc32`/random-address outside `tests/`
- [ ] **Balances:** Often **overflow > ~9.2 ETH** — verify a 100 ETH and a max-uint256 balance render correctly
- [ ] **ERC-20:** Often **hardcoded 18 decimals** — verify USDC (6) and WBTC (8) display correctly
- [ ] **RPC errors:** Often shown as **`0`** — verify "network down" shows an error state, not an empty treasury
- [ ] **Tx status:** Often **first-confirmation = final** — verify finality/confirmation depth handling
- [ ] **Write routes:** Often **no CSRF** — verify a POST without `X-CSRF-Token` returns 403
- [ ] **Entity access:** Often **no cache contexts** — verify User B can't see User A's cached treasury view; verify cross-Group denial
- [ ] **Owners/threshold:** Often read from **Drupal roles/mock**, not chain — verify they're read via `eth_call`
- [ ] **Secrets:** Often **in exported config** — verify no API/RPC key appears in `drush cex`
- [ ] **Deps:** Often **stale lock / replace-hack / ext-gmp** — verify `composer validate`, no `replace`, no gmp require, PHPUnit 9
- [ ] **Tests:** Often **absent** — verify each hardening item has a failing-then-passing test

## Recovery Strategies

| Pitfall | Recovery Cost | Recovery Steps |
|---------|---------------|----------------|
| Nonce replay shipped | HIGH (live identity bug) | Disable `WEB3_ENABLED` on affected instances → move nonce to PrivateTempStore w/ atomic consume + binding → add replay test → redeploy |
| Mock data reached users | HIGH (trust) | Disable web3 → rip mock from runtime → real RPC/Safe path → reconcile any displayed state against chain → re-enable |
| Float-corrupted balances displayed | MEDIUM | Swap to brick/math string math → boundary tests → recompute/refresh all displayed balances |
| Secrets committed to config/git | HIGH | **Rotate the key immediately** → move to Key/State+env → purge from git history → redeploy |
| Three copies drifted | MEDIUM | Consolidate to canonical drupal.org module → land fixes upstream → delete forks → regenerate lock |
| Client-posted sigs stored unverified | MEDIUM | Add server-side recover+owner+EIP-712 verification → revalidate/purge existing unverified rows |
| Cross-Group access leak | HIGH (data) | Add/repair access handlers + cache contexts → invalidate caches → audit logs for exposure |
| Safe Tx Service 401/429 in prod | LOW–MEDIUM | Provision Safe API key (Key/State) → switch to API Kit v2/chainId → add caching/backoff |

## Pitfall-to-Phase Mapping

| Pitfall | Prevention Phase | Verification |
|---------|------------------|--------------|
| 1. Nonce replay [PROTO] | **B** SIWE | Replay + reused-nonce tests → 401; nonce in PrivateTempStore, deleted on verify |
| 2. Field-binding (domain/chainId/expiry) | **B** SIWE | Wrong-origin / wrong-chain / expired signature rejected (test) |
| 3. EIP-1271 smart wallets | **B** SIWE (+C RPC) | Contract-wallet login path exercised or explicitly fenced; chainId-scoped `eth_call` |
| 4. ECDSA malleability / low-s | **B** SIWE (+D) | Malleated signature does not re-authenticate; low-s/valid-v enforced where sigs stored |
| 5. Server-side key custody | **D** Safe (rule) | No private key anywhere; review gate active |
| 6. Trust client sigs/tx hashes [PROTO] | **D** Safe (+C) | Forged sig POST rejected; status only from receipt/Tx Service |
| 7. Permission vs on-chain ownership | **E** Treasury | Owners/threshold read via `eth_call`; drift surfaced, not auto-synced |
| 8. Wei/float overflow [PROTO] | **C** RPC/bignum | Boundary tests (max-uint256, 2^53, 9.2 ETH) pass; no `hexdec`/float |
| 9. ERC-20 decimals | **C** + **E** | USDC(6)/WBTC(8) render correctly; `decimals()` read per token |
| 10. Mock-as-runtime [PROTO] | **D** Safe | No `mock_mode`/`crc32`/random-addr outside `tests/`; CI grep gate |
| 11. Secrets in config | **A** (+D) | No key in `cex`; Key/State+env in use |
| 12. Safe API key / retired public API | **D** Safe | API key present; no 401/429; chainId endpoints |
| 13. Lying/down RPC → `0` | **C** (+E UI) | RPC-down shows error+timestamp, never `0`/fabricated |
| 14. Tight polling, no Queue/Lock | **D** (+C) | Status reconciled in queue worker w/ lock; no RPC in render path |
| 15. Reorg/finality | **D** tx lifecycle | Confirmation-depth before "final"; reorg-idempotent worker |
| 16. CSRF on write routes | **D/E** (pattern **A**) | POST without `X-CSRF-Token` → 403 (functional test) |
| 17. Access control + cache contexts | **E** (tests **F**) | Cross-Group denial; no cross-user cache leak (Kernel test) |
| 18. Cross-chain replay / wrong network | **D/E** (+B chainId) | chainId carried everywhere; wrong-network prompt; one-Safe-one-chain |
| 19. Session fixation / half-created accounts | **B** SIWE | No user created pre-verify; session regenerated on login; 4001 clean |
| 20. Drift + stale lock + ext-gmp [PROTO] | **A** Consolidation/deps | One canonical source; `composer validate`; no `replace`/gmp; PHPUnit 9 |
| 21. Zero tests [PROTO] | **F** (through A–E) | Unit/Kernel/Functional coverage of every hardening item |

## Sources

- [EIP-4361 / Sign-In with Ethereum security considerations (login.xyz)](https://docs.login.xyz/general-information/siwe-overview/eip-4361) — nonce per-session entropy & replay; *"Wallets MUST check that the `domain` matches the actual signing request source"*; EIP-191 for EOAs / **EIP-1271 SHOULD for contract wallets, resolved from chain-id**; *"EIP-1271 implementations are not required to be pure functions"*; *"Sessions MUST be bound to the `address`"*; HTTPS — **HIGH**
- [Safe Docs — How to use API Keys](https://docs.safe.global/core-api/how-to-use-api-keys) — APIs unauthenticated for exploration / **API key for production**; **2 RPS, 5,000 req/mo** unauth; `api.safe.global/tx-service/<chain>/api/v2/...` (EIP-3770 chain) — **HIGH**
- [Safe Help Center — migrate to new endpoint](https://help.safe.global/en/articles/395657) + FEATURES.md flag — **public Transaction Service retired 2025-10-27**; API Kit v2 resolves URL by chainId — **HIGH**
- [EIP-2: Homestead Hard-fork Changes](https://eips.ethereum.org/EIPS/eip-2) + [OpenZeppelin ECDSA.sol](https://github.com/OpenZeppelin/openzeppelin-contracts/blob/master/contracts/utils/cryptography/ECDSA.sol) + [Coder's Errand — ECDSA Malleability](https://coders-errand.com/malleability-ecdsa-signatures/) — *"ecrecover() doesn't care at all about malleability… EIP-2 still allows signature malleability for ecrecover()"*; enforce low-s — **HIGH**
- [Drupal.org — CSRF access checking](https://www.drupal.org/docs/8/api/routing-system/access-checking-on-routes/csrf-access-checking) + [CSRF moved to System module (node/2772399)](https://www.drupal.org/node/2772399) — `_csrf_request_header_token: 'TRUE'`, `/session/token`, non-safe methods only, cookie-auth only — **HIGH**
- [ENS Front-End Design Guidelines](https://docs.ens.domains/dapp-developer-guide/front-end-design-guidelines) + [ENSIP-3 Reverse Resolution](https://docs.ens.domains/ensip/3/) — reverse-then-forward verification to prevent impersonation — **HIGH**
- **Project research (this milestone):** `/.planning/research/STACK.md` (brick/math, EthRpcClient, client-side Safe, ext-gmp/bcmath, core-dev pin, web3.php removal) and `/.planning/research/FEATURES.md` (prototype-gap source inspection: nonce, mock layer, abandoned balances, role↔owner) — **HIGH**
- **Milestone context / direct source inspection (2026-05-31):** known prototype bugs — nonce replay, unverified Safe signature store, hexdec overflow, mock_mode default, zero tests, stale lock / ext-gmp / web3.php replace-hack — **HIGH**

---
*Pitfalls research for: production-grade web3 (SIWE identity + Safe Group treasuries + on-chain balances) on Drupal/Open Social — handling identity + funds*
*Researched: 2026-05-31*
