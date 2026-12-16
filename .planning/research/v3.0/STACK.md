# Stack Research

**Milestone:** v3.0 Web3 Treasury & Identity (hardening/completing the web3 stack)
**Domain:** Production-grade web3 (SIWE identity + Safe smart accounts + on-chain treasury balances) on Drupal 10.6 / Open Social / PHP 8.3
**Researched:** 2026-05-31
**Confidence:** HIGH (versions verified via npm registry, Packagist API, GitHub source, and Context7 Safe docs)

> Scope note: this replaces the v2.0 onboarding-frontend STACK.md content. It covers ONLY the stack additions/changes for v3.0 web3 work. It does not re-research the AI/search platform (v1.0) or the Nuxt onboarding app (v2.0, paused).

## TL;DR — The Five Decisions

1. **Safe ops: keep them client-side JS, but upgrade the SDK and DROP ethers.** `@safe-global/protocol-kit@^7.2.0` no longer uses ethers — it runs on **viem** internally, and `Safe.init()` takes an RPC URL string + private key / EIP-1193 provider, not an ethers `Signer`. The mock PHP `SafeBlockchainService`/`SafeApiService` should **not** be reimplemented as a real on-chain executor; PHP only needs to *read* state and *enqueue/track* via the Safe Transaction Service.
2. **On-chain reads from PHP: plain Guzzle JSON-RPC, no web3.php.** Build a tiny `EthRpcClient` over `guzzlehttp/guzzle@^7.10` (already transitively present). `eth_getBalance`, `eth_call` for ERC-20 `balanceOf`/`decimals`/`symbol`. ~120 lines, zero new heavy deps, no `psr/http-message` conflict.
3. **Bignum/precision: use `brick/math` for ALL uint256/wei math. Treat every value as a string. NEVER cast to PHP int/float.** `brick/math` requires no extension (gmp/bcmath are perf-only with a pure-PHP fallback), so it sidesteps the gmp problem entirely and gives correct arbitrary-precision decimal scaling for token amounts.
4. **SIWE crypto stays gmp-free — it already is.** `simplito/elliptic-php` *declares* `ext-gmp` in composer.json but its runtime (`bn-php` → `bigint-wrapper-php`) auto-falls-back to **bcmath**. Keep the lib; fix only the over-strict metadata. Do NOT swap crypto libs.
5. **Testing: `drupal/core-dev` pinned to the 10.x branch (PHPUnit 9) for PHP Unit/Kernel/Functional; `vitest` for the Safe JS.**

## Recommended Stack

### Core Technologies (CHANGES / ADDITIONS only)

| Technology | Version | Purpose | Why Recommended |
|------------|---------|---------|-----------------|
| `@safe-global/protocol-kit` (npm) | `^7.2.0` | Client-side Safe create/sign/execute | Current major. v7 dropped ethers — runs on **viem** internally; `Safe.init({provider, signer, safeAddress})` takes an RPC URL + private key, no ethers adapter. The `EthAdapter`/`EthersAdapter` were removed back in v4. |
| `@safe-global/api-kit` (npm) | `^4.2.0` | Propose/confirm multisig txs via Safe Transaction Service | Needed for the *collect-signatures-then-execute* multisig flow (threshold > 1). Pairs with protocol-kit 7.x; also viem-based. |
| `@safe-global/types-kit` (npm) | `^3.1.0` | Shared TS types (`MetaTransactionData`, etc.) | Replaces the old `@safe-global/safe-core-sdk-types`. Peer of protocol-kit 7.x. |
| `viem` (npm) | `^2.21.8` (resolves to `2.51.x`) | EVM client under Safe SDK; can also do client-side balance reads | Already pulled transitively by protocol-kit 7. If you need *client-side* reads/contract calls, use viem — do NOT add ethers alongside it. |
| `brick/math` (composer) | `^0.17.2` | Arbitrary-precision uint256 / wei / token-decimal math in PHP | **No ext requirement** (gmp/bcmath optional, pure-PHP fallback). Correct, overflow-proof, and gmp-free. The clean answer to "ETH + ERC-20 with correct precision." |
| `guzzlehttp/guzzle` (composer) | `^7.10` (already present) | JSON-RPC transport for the PHP `EthRpcClient` | Already in the tree (Drupal/Open Social ship it). Modern Guzzle uses `psr/http-message ^2` — same as `league/oauth2-server` — so reusing it AVOIDS the conflict that web3.php caused. |

### Supporting Libraries (KEEP — already in composer.json, do not replace)

| Library | Version | Purpose | When to Use |
|---------|---------|---------|-------------|
| `simplito/elliptic-php` | `^1.0` (latest `1.0.12`) | secp256k1 ECDSA recovery for SIWE signature verification | KEEP. Runtime is bcmath-capable. Only the composer metadata is over-strict (see fix below). |
| `kornrunner/keccak` | `^1.0` (latest `1.1.0`) | keccak256 for Ethereum address derivation / EIP-191 hashing | KEEP. Pure PHP (`symfony/polyfill-mbstring` only). No ext-gmp. |
| `drupal/siwe_login` | `^1.0` | SIWE login module (ours) | KEEP. Drop its `web3p/web3.php` dependency permanently (see §What NOT to Use). The current patch that strips it should become the upstream default. |
| `drupal/safe_smart_accounts` | `^1.0` | Safe account module (ours) | KEEP scaffolding. Rip out mock `SafeBlockchainService`/`SafeApiService`; replace PHP role with read/track + JS bridge (see Architecture research). |
| `drupal/group_treasury` | `^1.0` | Group treasury module (ours) | KEEP. Restart the balance feature using the `EthRpcClient` + `brick/math`. |
| `drupal/social_group_treasury` | `^1.0` (in `localnodes_web3` aggregate) | Open Social glue for group treasuries | KEEP. No new deps; consumes `group_treasury` balance service. |

### Development Tools

| Tool | Version | Purpose | Notes |
|------|---------|---------|-------|
| `drupal/core-dev` (composer, `--dev`) | **pin to `^10.6` / `10.6.x-dev`** — NOT `*` | Pulls PHPUnit + traits for Unit/Kernel/Functional tests | **Critical:** the *latest* `drupal/core-dev` requires PHPUnit **11**, but Drupal **10.x core ships PHPUnit 9.x**. Requiring it unpinned will pull PHPUnit 11 and break against 10.6 core test base classes. Match the branch to core. |
| `phpunit/phpunit` | `^9.6` (comes via core-dev 10.x) | Test runner for the three modules | Run via `vendor/bin/phpunit -c html/core` (or a project `phpunit.xml`). Use `\Drupal\Tests\UnitTestCase`, `KernelTestBase`, `BrowserTestBase`. |
| `vitest` (npm, `-D`) | `^3.x` (latest `3.2.x`) | Unit-test the Safe client JS (sign/build-tx helpers, mocked RPC) | Vitest is the modern default for viem/Safe-SDK TS; native ESM (protocol-kit 7 is ESM-first), Jest-compatible API, ~10x faster cold start. Mock RPC at the transport boundary. |
| `@vitest/coverage-v8` (npm, `-D`) | matches vitest | Coverage for the JS bridge | Optional but cheap; pairs with the TDD standard. |

> **drupal-skills alignment:** the `EthRpcClient`, `BalanceService`, and `NonceStore` are constructor-injected services with config schema; SIWE nonces live in `PrivateTempStore` (single-use + address-bound). All five new/changed pieces are TDD-able with the tools above.

## Installation

```bash
# --- PHP / Drupal (composer) ---
# Add the clean bignum lib (gmp-free, no ext requirement)
composer require brick/math:^0.17

# Dev tooling — PIN to the 10.x branch so PHPUnit stays at 9.x to match core
composer require --dev "drupal/core-dev:^10.6"
# guzzlehttp/guzzle is already present (transitive); no explicit require needed.

# --- Safe client JS (npm, in the module's JS bridge package) ---
npm install @safe-global/protocol-kit@^7.2.0 \
            @safe-global/api-kit@^4.2.0 \
            @safe-global/types-kit@^3.1.0 \
            viem@^2.21.8

# --- JS test tooling ---
npm install -D vitest@^3 @vitest/coverage-v8
```

## Alternatives Considered

| Recommended | Alternative | When to Use Alternative |
|-------------|-------------|-------------------------|
| `brick/math` for bignum | raw `bcmath` calls (`bcadd`, `bcmul`, `bcpow`) | Fine if you want zero new deps and are disciplined about string-only operands; but you hand-roll hex→dec, decimal scaling, and rounding. `brick/math` gives `BigInteger::fromBase($hex,16)` + `BigDecimal` scaling out of the box and is gmp-free anyway. Prefer the lib. |
| `brick/math` for bignum | `ext-gmp` directly (`gmp_init`, `gmp_strval`) | Only if gmp is guaranteed in every image. It isn't (the whole point is gmp-free), and gmp has no decimal type for token scaling. Avoid. |
| Plain Guzzle `EthRpcClient` | `web3p/web3.php` | Never for this project — it forces `psr/http-message ^1` and conflicts with `league/oauth2-server`'s `^2` (the exact reason it's `replace`d to `*` today). It also drags in a full ReactPHP async stack. |
| Plain Guzzle `EthRpcClient` | `furqansiddiqui/erc20-php` | Tempting (has `balanceOf()`/`getScaledValue()`), but it **hard-requires ext-gmp + ext-bcmath** and adds an HTTP/RPC stack you don't control. Re-introduces the gmp posture you're trying to shed. A ~120-line client + `brick/math` is cleaner and dependency-light. |
| Client-side Safe (protocol-kit JS) | Server-side Safe execution from PHP | Only if you ever need *unattended/automated* treasury txs (e.g. scheduled disbursements). That requires a server-held signer key — a security liability you don't want in v3.0. For user-initiated multisig, JS-in-browser + Safe Transaction Service is the canonical, key-safe path. Defer server-side signing to a later milestone with a proper KMS. |
| `viem` (under Safe SDK) | `ethers@^6.16` | Only if a piece of UI already speaks ethers. For *new* code, don't add ethers next to viem — protocol-kit 7 already bundles viem, so ethers would be a redundant second EVM lib. The milestone-context "ethers.js" assumption is now stale. |
| `vitest` | `jest@^30` | If the module's JS toolchain is already Jest-based. For greenfield ESM + viem/Safe, vitest is faster and needs no ESM transform config. |

## What NOT to Use

| Avoid | Why | Use Instead |
|-------|-----|-------------|
| `web3p/web3.php` | Requires `psr/http-message ^1`; conflicts with `psr/http-message ^2` from `league/oauth2-server` (Open Social). Currently hidden by a `replace: {"web3p/web3.php": "*"}` hack + a `siwe_login` patch. Also drags in a full ReactPHP async stack. | Plain `guzzlehttp/guzzle@^7.10` JSON-RPC client (`eth_getBalance`, `eth_call`). Remove the `replace` directive and make the siwe_login "remove web3.php" patch the upstream default. |
| `replace: {"web3p/web3.php": "*"}` (current composer.json hack) | Masks the real fix; brittle; confuses dependency resolution. | Eliminate the transitive need for web3.php (drop it from siwe_login upstream), then delete the `replace` entry. |
| Re-implementing a real on-chain executor in PHP (un-mocking `SafeBlockchainService`) | Would require a server-held private key to sign/execute Safe txs — a custody/security liability and a large surface (gas estimation, nonce mgmt, EIP-712 Safe tx hashing) PHP isn't suited for. | Client-side `@safe-global/protocol-kit` for sign/execute; `@safe-global/api-kit` (Safe Transaction Service) to propose/collect; PHP only **reads** state and **tracks** tx hashes. |
| Adding `ethers@^6` alongside the Safe SDK | protocol-kit v7 dropped ethers and uses viem; adding ethers duplicates the EVM client and bloats the bundle. | `viem` (already a protocol-kit dependency) for any client-side reads/contract calls. |
| Casting wei / uint256 to PHP `int` or `float` | 64-bit `int` overflows above ~9.2e18 wei (< 10 ETH); `float` loses precision past 2^53. Silent corruption of balances. | `brick/math` `BigInteger`/`BigDecimal`, operands and results as **strings** end to end. |
| `furqansiddiqui/erc20-php` | Hard-requires `ext-gmp` **and** `ext-bcmath`; re-introduces the gmp dependency posture and an opaque RPC layer. | Own `EthRpcClient` + `brick/math`. |
| `ext-gmp` as a hard platform requirement | The whole point is a gmp-free image. elliptic-php's gmp declaration is over-strict, not a runtime need. | Keep `ext-bcmath` in the image; relax the elliptic-php metadata (below). `brick/math` needs neither. |

## The gmp/bcmath/string decision (explicit, verified at source)

`simplito/elliptic-php@1.0.12` `composer.json` declares `"ext-gmp": "*"` as a *hard require*, but the actual runtime path is:

```php
// simplito/bigint-wrapper-php → lib/BigInteger.php (loaded transitively by elliptic-php via bn-php)
if (!defined("S_MATH_BIGINTEGER_MODE")) {
    if (extension_loaded("gmp"))         define("S_MATH_BIGINTEGER_MODE", "gmp");
    else if (extension_loaded("bcmath")) define("S_MATH_BIGINTEGER_MODE", "bcmath");  // ← fallback
    else throw new \Exception("Neither gmp nor bcmath module is loaded");
}
```

So **SIWE verification already runs on bcmath when gmp is absent** — confirming the milestone's "runs on bcmath, over-strict metadata" note. You can even force it by defining `S_MATH_BIGINTEGER_MODE = "bcmath"` before autoload. The problem is *only* that composer refuses to install/validate without `ext-gmp` in the platform.

**Decision matrix:**

| Use case | Library | Backing extension | Rationale |
|----------|---------|-------------------|-----------|
| SIWE secp256k1 verify (existing) | `elliptic-php` (KEEP) | **bcmath** (runtime fallback) | Already gmp-free at runtime; correct; well-tested. Don't replace working crypto. |
| ETH/ERC-20 balance math, hex→dec, decimal scaling (NEW) | **`brick/math`** | **none required** (pure-PHP fallback; uses bcmath/gmp only for speed if present) | Arbitrary precision, no overflow, a `BigDecimal` for token-decimal scaling, and **zero ext requirement** — the cleanest gmp-free posture. |
| Raw string math (NOT recommended as primary) | hand-rolled `bcmath` (`bcadd`/`bcmul`) | bcmath | Works but error-prone for hex parsing + decimal scaling; only as a fallback if you refuse a new dep. |

**Net image posture:** ship `ext-bcmath` (satisfies elliptic-php runtime + speeds up brick/math), **do not** need `ext-gmp`. Relax elliptic-php's metadata rather than installing gmp.

**How to relax the elliptic-php `ext-gmp` requirement (pick one; "at source" is preferred per project philosophy):**
- **(best) Upstream/source fix:** since these web3 modules are *ours*, submit a PR to `simplito/elliptic-php` (or carry a small composer patch) moving `ext-gmp` from `require` → `suggest` and noting bcmath as an alternative. Aligns with the milestone goal "clean deps at source."
- **(acceptable) Project platform shim:** add `config.platform.ext-gmp` to the project `composer.json` so resolution treats gmp as present, while the image actually runs bcmath. Document why.
- **(build-time only, weakest) `--ignore-platform-req=ext-gmp`** during install — does not fix metadata, only suppresses the gate; avoid as the permanent answer.

## Version Compatibility

| Package A | Compatible With | Notes |
|-----------|-----------------|-------|
| `@safe-global/protocol-kit@^7.2.0` | `viem@^2.21.8`, `@safe-global/api-kit@^4.2.0`, `@safe-global/types-kit@^3.1.0` | v7 is viem-based; **no ethers peer dependency**. `Safe.init({provider: RPC_URL, signer: PRIVATE_KEY, safeAddress})`. `createTransaction({transactions:[…], options})` (array form since v2). |
| `simplito/elliptic-php@1.0.12` | PHP 8.3 + `ext-bcmath` | Declares `ext-gmp` but runs on bcmath. Fix the metadata; do not install gmp. |
| `brick/math@^0.17.2` | PHP `^8.2` (8.3 ✓) | No ext requirement. Latest is 0.17.x; pre-1.0 but stable and ubiquitous (pulled by `brick/money`, Stripe/Laravel ecosystems). |
| `guzzlehttp/guzzle@^7.10` | `psr/http-message ^2`, `league/oauth2-server` | Modern Guzzle aligns on psr/http-message ^2 — same as Open Social's oauth2-server. Reusing it is what *resolves* the historic conflict. |
| `drupal/core-dev` | Drupal 10.6 core (PHPUnit **9.x**) | **Pin to `^10.6`.** The unpinned/latest core-dev now requires PHPUnit 11 and will not work against 10.6 core test base classes. Drupal 11 is the PHPUnit 10/11 line. |
| `kornrunner/keccak@1.1.0` | PHP ≥7.3, mbstring polyfill | Pure PHP; no conflict; keep as-is. |
| `composer.lock` (stale, content-hash mismatch) | — | Regenerate after the elliptic-php metadata fix + removing the `web3p/web3.php` `replace` + siwe patch + adding `brick/math`. The lock fix is a *consequence* of resolving the above, not a separate dep. |

## Stack Patterns by Variant

**If treasury threshold = 1 (single-owner Safe):**
- Client does `protocol-kit` `createTransaction → signTransaction → executeTransaction` directly against the RPC. `api-kit` optional. PHP just reads balance + tx hash.

**If threshold > 1 (true multisig treasury — the governance direction):**
- Client uses `api-kit` to **propose** to the Safe Transaction Service, other owners **confirm**, any owner **executes**. PHP polls/webhooks the Transaction Service for pending/confirmed state and stores tx hashes; still never signs.

**If/when unattended automated disbursements are needed (LATER milestone, out of scope now):**
- The *only* case justifying server-side signing → requires a KMS/HSM-held key + `viem` (Node) signer service. Explicitly deferred; do not build a PHP signer in v3.0.

**Reads always (every variant):**
- PHP `EthRpcClient` (Guzzle) → `eth_getBalance` for ETH; `eth_call` to ERC-20 `balanceOf(address)` + `decimals()` + `symbol()`; parse hex with `Brick\Math\BigInteger::fromBase(ltrim($hex,'0x'),16)`; scale to human units with `BigDecimal` using `decimals()`. RPC = Pocket Network portal (Sepolia for Safe testnet) via `ETHEREUM_PROVIDER_URL`.

## Sources

- npm registry (`npm view`) — `@safe-global/protocol-kit@7.2.0` (deps: viem `^2.21.8`, types-kit `^3.1.0`, **no ethers**), `@safe-global/api-kit@4.2.0`, `@safe-global/types-kit@3.1.0`, `ethers@6.16.0`, `viem@2.51.3` — HIGH
- [Context7 `/safe-global/safe-docs`](https://docs.safe.global) — `Safe.init({provider, signer, safeAddress})`, create/sign/execute, v2 array-form `createTransaction`, v4 EthAdapter/EthersAdapter removal — HIGH
- Packagist API (repo.packagist.org/p2) — `simplito/elliptic-php@1.0.12` (`require: ext-gmp + simplito/bn-php ~1.1.0`), `kornrunner/keccak@1.1.0`, `brick/math@0.17.2` (`require: php ^8.2`, no ext), `guzzlehttp/guzzle@7.10.5`, `web3p/web3.php@0.3.2` (ReactPHP + guzzle `^6.3|^7.0`) — HIGH
- GitHub source [`simplito/bigint-wrapper-php` `lib/BigInteger.php`](https://github.com/simplito/bigint-wrapper-php/blob/master/lib/BigInteger.php) — verbatim `extension_loaded("gmp") ? "gmp" : extension_loaded("bcmath") ? "bcmath" : throw` selection (proves bcmath fallback) — HIGH
- [GitHub `brick/math`](https://github.com/brick/math) — gmp/bcmath optional (perf only), pure-PHP fallback, PHP 8.2+ — HIGH
- [Packagist `drupal/core-dev`](https://packagist.org/packages/drupal/core-dev) + [Drupal.org PHPUnit-in-Drupal docs](https://www.drupal.org/docs/develop/automated-testing/phpunit-in-drupal/running-phpunit-tests) — latest core-dev requires PHPUnit `^11.5`; Drupal 10.x core ships PHPUnit 9.x → pin core-dev to 10.6 branch — MEDIUM (version line confirmed across multiple drupal.org issues; exact 10.6 constraint inferred from core's PHPUnit 9 line)
- [login.xyz security considerations](https://docs.login.xyz/additional-support/security-considerations) / [EIP-4361](https://eips.ethereum.org/EIPS/eip-4361) — single-use, address-bound, domain-bound nonce to prevent replay (informs `NonceStore` in `PrivateTempStore`) — HIGH
- [Vitest comparisons](https://vitest.dev/guide/comparisons.html) + 2025–2026 ecosystem comparisons — vitest as default for ESM/viem/Safe-SDK TS testing — MEDIUM

---
*Stack research for: web3 treasury & identity hardening on Drupal 10.6 / Open Social*
*Researched: 2026-05-31*
