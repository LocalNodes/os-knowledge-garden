# Phase 21: Real Safe Reads & Balances - Research

**Researched:** 2026-11-05
**Domain:** Server-side EVM JSON-RPC reads in Drupal 10.6 (Guzzle + brick/math), Safe contract reads, a per-community network registry (config entities), CI literal/mock gates, UX polish of the kept Safe flows to the DES-01 bar
**Confidence:** HIGH for the chain facts and the code map (verified live on both testnets and by reading the code). MEDIUM for the caching and refresh design (a reasoned recommendation). LOW only where tagged `[ASSUMED]`.

<user_constraints>
## User Constraints (from CONTEXT.md)

### Locked Decisions

All decisions below were made by the **orchestrator** on 2026-11-05 unless marked otherwise. None of them is Tom's own call unless it says "Tom".

#### Scope: real server-side reads; working client flows kept
- **D-01 (corrected by the orchestrator 2026-11-05, replacing the first version):** The Safe create/deploy and propose/sign/execute flows **work end to end** (Tom has created Safes and signed transactions with them; the orchestrator confirmed in code that `js/safe-deployment.js`, `js/safe-sdk-manager.js` and `js/transaction-manager.js` use Safe protocol-kit with the user's own wallet: `Safe.init`, `signTransaction`, `executeTransaction`). **Keep those flows. Don't remove or disable them.** "The fake data paths are gone" means only the **server-side mocks**: `SafeBlockchainService`'s `mock_mode` (default TRUE), `random_bytes` addresses and transaction hashes, and `crc32` statuses and block numbers (and the matching mock paths in `SafeApiService` and the settings form). Replace them with real reads through `EthRpcClient`, and default `mock_mode` off or remove it. — **Reversibility:** costly (server-side mock code deleted from the drupal.org modules)
- **D-01a:** Before planning, map exactly which server paths (routes, controllers, services, form handlers) the working JS flow calls. That happy path (create/deploy a Safe, propose, sign, execute) stays green as a regression check throughout the phase.
- **D-01b (Tom, via the orchestrator 2026-11-05):** The kept create and propose/sign/execute flows were built at hackathon pace and need **UX polish for non-crypto members**. That polish is in Phase 21's scope, held to the DES-01 design bar (22-UI-SPEC Parts 3 to 6: copy rules, state patterns, accessibility bar) and shown to Tom in the visual preview before it's built.
  - Concrete case: `SafeAccountCreateForm` exposes `advanced.salt_nonce`, which Tom used to reproduce Safe addresses counterfactually. Lay users don't see it. It's **generated automatically, stored with the Safe** so the address can be reproduced, and at most kept behind an **admin-only** advanced setting.
  - Audit the rest of both flows the same way: raw hex, gas wording, network jargon, error messages, empty and loading states. **Each finding is listed in the plan with its fix.**
- **D-01c (orchestrator 2026-11-05):** Stay with **Drupal behaviors and vanilla JS**. No new front-end framework (Tom mentioned experimenting with Vue; none exists in either module) and no new build step, unless research shows a concrete need. If it does, it's raised as a question to the orchestrator, not decided in the plan.
- **D-02:** A steward can also link an **existing** Safe created in Safe{Wallet}, by address. Linking is a Drupal form; it sends no transaction.
- **D-03:** Gas: the existing deploy/execute flow has the steward's own wallet pay gas. **Phase 21 doesn't change that.** Phase 21 adds no new flow that asks anyone to pay gas: the new parts (link a Safe, read owners, threshold and balances, refresh) are reads. Moving deploy/execute to sponsored gas is deferred to the later sponsored-gas phase (GAS-01, UX-01), not removed.

#### Network registry (CHAIN-04)
- **D-04:** The network registry lives in the drupal.org module **`safe_smart_accounts`**, as config. The generic drupal.org modules (`safe_smart_accounts`, `group_treasury`) carry **no LocalNodes coupling**. — **Reversibility:** costly (the registry's home and schema are what every later web3 phase reads)
- **D-05:** `localnodes_platform` (or its `localnodes_web3` submodule) only **supplies default registry entries**, through `config/install` / `config/optional` or its install hook. No `hook_update_N()`, no `drush config:set` in the entrypoint (project CLAUDE.md).
- **D-06:** A fresh install ships **two testnet entries: Ethereum Sepolia and Base Sepolia**, each with native ETH plus a test USDC token (6 decimals). **No mainnet entries.**
- **D-07:** The registry carries every chain id, RPC URL, contract address (Safe, Reality, Hats, EAS, arbitrator, DAOstar, as later phases need them) and explorer link. A CI gate fails on any literal chain id or address outside the registry's config files and `tests/`.

#### Test Safes and live checks
- **D-08:** Test Safes are a **`checkpoint:human-action` at execution time**: Tom creates one Safe on each testnet (Ethereum Sepolia and Base Sepolia) in Safe{Wallet}, using free faucet test ETH, and pastes the two addresses. Planning does not block on this.
- **D-09:** Every automated test runs on **canned JSON-RPC responses** and needs no live Safe. The live Safes are for the end-to-end check and the walkthrough only.

#### Release flow
- **D-10:** **No drupal.org pushes in Phase 21.** Work happens on local branches in the `repos/safe_smart_accounts` and `repos/group_treasury` clones (Phase 19 D-01/D-02 code-home pattern). Pushing to `1.0.x` or tagging needs Tom's word at that point, as in Phase 19. This overrides Phase 19 D-04's autonomous-push permission for this phase. — **Reversibility:** one-way if a push happens, so it never happens without Tom

#### Carried forward (already decided, not re-asked)
- Design contract: `22-UI-SPEC.md` (DES-01) binds the treasury screen. Phase 21 adds a **delta** in its own folder (components and copy only; it may not change a token, type size, weight, the copy rules or the accessibility bar). Treasury row in Part 7; read-from-the-chain and Test network patterns in Part 3; Last-updated stamp and Short ID components in Part 4; copy rules in Part 6 ("group fund", "public record", "account", no gas words).
- Visual preview before execution (Tom, 2026-11-04): a Design canvas built from the phase's UI-SPEC delta, reviewed by Tom before `/gsd-execute-phase 21`. It covers the treasury screen, the link-a-Safe form **and** the polished create and propose/sign/execute screens (D-01b).
- Communities are any shared purpose, online guilds and DAOs included, not only places (`.planning/gtm/POSITIONING.md`, PLACE-01). Treasury copy assumes no location.
- Network-agnostic (Tom, 2026-11-04): Sepolia is for testing only; nothing hard-codes a network.
- Signing keys never touch PHP. PHP reads chain state only.
- TDD: failing test first, then the code (Phase 18 harness: PHPUnit 9.6 + vitest).
- Safe signatures stored without server-side verification is an accepted risk to revisit in the Safe phases (Phase 19 D-17). The propose/sign flow stays (D-01), so this accepted risk stands unchanged in Phase 21.
- Safe package versions are re-checked before planning (roadmap criterion 5: protocol-kit at v8, not v7).

#### Constraints on how the work runs (orchestrator brief, 2026-11-05)
- **Phase 19 is still executing in another pane.** Phase 21 reads 19's plans and summaries but never touches 19's files, worktrees or branches: nothing under `repos/siwe_login`, and no edit to `.planning/THREAT-MODEL.md` until 19-12 closes.
- **8 GB machine:** don't start an extra DDEV stack. No `claude --worktree` (its hook provisions a full Open Social stack). Verification uses the existing fresh3 DDEV or site-less PHPUnit via `repos/run-phpunit.sh`.
- Questions go to the orchestrator pane: technical ones the orchestrator answers; product, spending and legal ones go to Tom.

### Claude's Discretion
- Registry shape (a config entity per network, or one settings object with a networks map), its schema, and how a Safe or Group points at its network.
- How owners and threshold are read (direct `eth_call` to the Safe contract is preferred over the per-network Safe Transaction Service, which would add a per-network dependency outside the registry; research confirms).
- Caching of reads, where the "last known" value is stored, and how refresh works.
- How the CI gates are written and where they run (grep gates in the fresh3 CI and/or the module repos' own tests).
- What `localnodes_web3_install()` becomes, since it currently writes literal Pocket RPC URLs into `safe_smart_accounts.settings` and `siwe_login.settings`.
- Who the unaided tester is. Default: Tom, as in Phase 22 (he didn't build the screens), unless he names someone else at the checkpoint.

### Deferred Ideas (OUT OF SCOPE)
- **Launch network (Tom's later call; NET-F1):** which real-money network(s) LocalNodes launches on. No mainnet registry entries ship until Tom decides.
- **Move Safe deploy/execute to sponsored gas** (today the steward's wallet pays): the later sponsored-gas phase (Phase 25 onward, GAS-01, UX-01). Deferred, not removed.
- Pushing the safe_smart_accounts / group_treasury changes to drupal.org `1.0.x` and tagging a release: needs Tom's word.
- Reconciling `.planning/THREAT-MODEL.md` with the removed server-side mock paths: after Phase 19 closes.
</user_constraints>

## Summary

Every read Phase 21 needs works with plain `eth_call`, `eth_getBalance`, `eth_getCode`, `eth_getStorageAt` and `eth_getTransactionReceipt` against keyless public RPCs. I ran each one this session against real Safes on **Ethereum Sepolia (11155111)** and **Base Sepolia (84532)**. `getOwners()` (`0xa0e67e2b`), `getThreshold()` (`0xe75235b8`), `nonce()` (`0xaffed0e0`) and `VERSION()` (`0xffa1ad74`) give the same ABI shapes on Safe v1.3.0, v1.4.1 and v1.5.0. Circle's test USDC returns `decimals()=6` and `symbol()="USDC"` on both networks. So the server needs **no Safe SDK and no Safe Transaction Service**: one `EthRpcClient` (Guzzle, ~150 lines), a small ABI decoder, and `brick/math` for every uint256. My proof script decoded real responses, including `2^256-1` wei, which the old `hexdec()` path turns into `1.157920892373162E+77`.

The orchestrator's correction (D-01) changes the shape of the phase. The **client-side create/deploy and propose/sign/execute flows work and stay**. I mapped every server path they call (§ "Happy-path map (D-01a)"). **None of the happy-path endpoints calls mock code.** The mocks are reached in three places only:
1. The **treasury tab render**: `TreasuryAccessibilityChecker` calls `SafeApiService::getSafeInfo()`. In mock mode that returns a fake owner `0x1234…7890` and no balance key, so the page always shows **"0 ETH"**. That is the "fake data path" criterion 1 is about.
2. **Dead code**: `SafeTransactionService::executeTransaction()` and `updateTransactionStatuses()`, and `SafeBlockchainService::deploySafe/submitTransaction/validateSignatures/estimateGas`. Nothing calls them, and there is no cron hook.
3. The **settings form toggles**.

Delete the mock code rather than un-mock it. Then make five real-read upgrades inside the kept flow:
- read the next nonce from the chain (today a linked Safe would get nonce 0 and revert on execute);
- verify deploy and execute receipts instead of trusting the browser's claim;
- seed linked Safes' owners and threshold from the chain;
- feed chain id and explorer from the registry into `drupalSettings` (the JS hard-codes `11155111` and `sepolia.etherscan.io` today, which the CHAIN-04 gate would fail);
- fix the float `/1e18` displays.

Three blocking environment facts:
1. `brick/math` is **require-dev only** in fresh3, and the Docker image runs `composer install --no-dev`, so production has no `Brick\Math` until it moves to `require`.
2. The module code lives in gitignored `repos/` clones, so a fresh3 GitHub Actions grep gate **cannot see** safe_smart_accounts or group_treasury. Their gates must be PHPUnit tests inside each module repo.
3. The `safe_account.network` column is `varchar(20)` (from `hook_schema`), so registry ids must be 20 characters or fewer.

**Primary recommendation:** Build `EthRpcClient` + `AbiDecoder` + `TokenAmount` (brick/math) + a `safe_network` **config entity** registry in safe_smart_accounts, shipped empty. localnodes_web3 supplies `ethereum_sepolia` and `base_sepolia` in `config/install`. Replace `SafeApiService` and the mock half of `SafeBlockchainService` with a `SafeReader` service. Keep each read's last good value in **keyvalue** with its time. Render the treasury through a lazy builder with a 60 s max-age, and handle refresh with a Form API POST limited by flood. Gate mocks and literals with a planted-violation-proven PHPUnit guard test in each module, plus a fresh3 shell gate for `html/modules/custom`.

## Architectural Responsibility Map

| Capability | Primary Tier | Secondary Tier | Rationale |
|------------|-------------|----------------|-----------|
| JSON-RPC transport, ABI decode, uint256 math | API / Backend (safe_smart_accounts PHP services) | — | PHP reads chain state only; keys never touch PHP (CONTEXT carried decision) |
| Network registry (chain id, RPC URLs, explorer, tokens, contract slots) | Database / Storage (config entities `safe_smart_accounts.network.*`) | Frontend Server (settings.php `$config` overrides per instance) | Config is the per-community source of truth (D-04, D-07); env overrides are 12-factor |
| Default registry entries | localnodes_web3 `config/install` | — | D-05: platform supplies defaults, generic module carries no LocalNodes coupling |
| Last-known chain snapshot + timestamp | Database / Storage (keyvalue) | Render cache (max-age, tags) | Must survive `drush cr` and show "Last known…, 3 hours ago" |
| Treasury screen, link/unlink forms, refresh | Frontend Server (Drupal render/Form API in group_treasury) | Browser (Drupal behaviors for copy button) | Server-rendered; refresh is a CSRF-protected form POST |
| Safe create/deploy, propose/sign/execute | Browser (protocol-kit + the member's wallet) | API / Backend (records results, now verifies receipts) | Kept as is (D-01); the wallet pays gas (D-03) |
| Chain id / explorer for the JS | Frontend Server → Browser via `drupalSettings` | — | Removes literal chain ids from JS (CHAIN-04) |
| Mock and literal gates | Module repos' PHPUnit (`tests/src/Unit`) | fresh3 CI shell gate over `html/modules/custom` | fresh3 CI cannot see the gitignored clones |

<phase_requirements>
## Phase Requirements

| ID | Description | Research Support |
|----|-------------|------------------|
| CHAIN-01 | One server-side `EthRpcClient` reads `eth_getBalance`, `eth_call` and `eth_getTransactionReceipt` over JSON-RPC, parsing every value with `brick/math`. An RPC failure shows an explicit error state, never a made-up or silent-zero value. | § Standard Stack (Guzzle `@http_client`, brick/math), § Pattern 1–3 (client, decoder, amounts), § Verified RPC behaviour (EOA returns `"0x"`, revert shapes, HTTP 200 on errors), § Pattern 6 (receipt verification in the kept flow), § Pitfalls 1–4 |
| CHAIN-02 | A Group steward can link an existing Sepolia Safe by address. The Group page shows that Safe's real owners and threshold read on-chain, and mock mode is gone from runtime code. | § Safe reads (selectors verified on v1.3.0/1.4.1/1.5.0), § Pattern 5 (link form seeds SafeAccount + SafeConfiguration), § Happy-path map (mock reach is only the treasury render + dead code), § Mock inventory |
| CHAIN-03 | A Group treasury shows its real ETH and configured ERC-20 balances, with each token's on-chain `decimals()`, a "last updated" time and a manual refresh. | § USDC verified on both testnets, § Pattern 4 (snapshot in keyvalue + lazy builder + refresh form + flood), § Treasury screen contents |
| CHAIN-04 | Every chain id, RPC URL, contract address and arbitrator comes from a per-community network registry… A CI gate blocks literal chain ids and addresses outside the registry and tests… | § Network registry design (config entity `safe_network`), § Gate design (regexes, scan roots, allowlist, planted-violation proof), § literal inventory (JS `11155111`, `sepolia.etherscan.io`, settings form defaults), § two-network test |
</phase_requirements>

## Project Constraints (from CLAUDE.md)

- Config lives in module `config/install` / `config/optional`. **No `hook_update_N()`** for config changes. **No `drush config:set` in `docker/entrypoint.sh`**. **No `drush deploy` / `config:import`** (no `config/sync`). Install-time config goes in `hook_install()` (the `localnodes_platform_install()` pattern). [VERIFIED: /Users/proofoftom/Code/os-decoupled/fresh3/CLAUDE.md]
- To apply config changes, deploy fresh. Existing installs only get `drush updatedb -y && drush cr`. [VERIFIED: CLAUDE.md]
- The entrypoint does infrastructure only. App config (permissions, block placement…) belongs in module YAML. [VERIFIED: CLAUDE.md]
- Web3 is opt-in through `localnodes_web3` (`WEB3_ENABLED=true`). [VERIFIED: CLAUDE.md]
- User global rule: use `ctx7` for library docs. (`ctx7` was not used this session. Library facts were checked directly against the installed vendor source, the brick/math changelog and the npm registry; see Sources. The planner may run ctx7 for Drupal config-entity override behaviour (A1) if wanted.)
- Memory: one DDEV stack only (8 GB machine); `html/modules/contrib/` is gitignored, so edits go to the `repos/` clones (Phase 19 D-01); never reintroduce `--ignore-platform-req`.

## Standard Stack

### Core
| Library | Version | Purpose | Why Standard |
|---------|---------|---------|--------------|
| `guzzlehttp/guzzle` | 7.10.0 (in lock) [VERIFIED: composer.lock] | JSON-RPC POST transport | Drupal core ships it; the `http_client` service is `GuzzleHttp\Client` built by `http_client_factory` [VERIFIED: html/core/core.services.yml:609-612 `http_client: class: GuzzleHttp\Client … factory: ['@http_client_factory', 'fromOptions']` and `GuzzleHttp\ClientInterface: '@http_client'`]. Inject `@http_client`. |
| `brick/math` | lock 0.17.2 (2026-05-25), latest **1.0.0 (2026-09-12)** [VERIFIED: composer.lock; CITED: packagist p2 JSON + github.com/brick/math CHANGELOG] | uint256 / wei / token-decimal math | No PHP extension needed. `BigInteger::fromBase($hex, 16)`, `BigDecimal::ofUnscaledValue($raw, $decimals)`, `toScale($n, RoundingMode::Down)` exist in the installed 0.17.2 [VERIFIED: vendor/brick/math/src/BigInteger.php:91, BigDecimal.php:95, :1078]. 1.0.0 is "No changes from version 0.20.0". 0.18–0.20 break only named args on `fromBytes`, trailing-`\n` acceptance and an exception rename. |
| `kornrunner/keccak` | 1.1.0 (in lock, root `require`) [VERIFIED: composer.lock, composer.json] | EIP-55 checksum, selector derivation | Already a runtime dep (siwe_login requires it). Use it directly; don't call siwe_login's `SiweMessageParser::toChecksumAddress` (another module's internal, on a Phase 19 branch). |
| Drupal core APIs | 10.6.3 | `keyvalue`, `flood`, `datetime.time`, `date.formatter`, `cache_tags.invalidator`, config entities | All verified present in core.services.yml (keyvalue :505, flood :1491, datetime.time :473, date.formatter :1564) [VERIFIED] |

### Supporting
| Library | Version | Purpose | When to Use |
|---------|---------|---------|-------------|
| `GuzzleHttp\Handler\MockHandler` | ships with Guzzle | Canned JSON-RPC responses in tests (D-09) | Every Unit/Kernel test of the client and readers [VERIFIED: vendor/guzzlehttp/guzzle/src/Handler/MockHandler.php exists] |
| `@axe-core/playwright` 4.13.0, `@playwright/test` 1.63.0 | root `package.json` devDeps [VERIFIED: package.json] | axe WCAG 2.2 AA gate | Reuse `tests/a11y/` harness (Phase 22) |
| `@safe-global/protocol-kit` (bundled) | bundle built 2025-12-25 from `package.json` `^5.0.4`; source map shows `@safe-global/types-kit` + `viem` and contract version strings up to `1.4.1` only [VERIFIED: libraries/safe-sdk/protocol-kit.bundle.js(.map)] | Client create/sign/execute (kept) | Keep as is. Current is **8.0.11** [VERIFIED: npm view]. A bump is optional (orchestrator). See State of the Art. |

### Alternatives Considered
| Instead of | Could Use | Tradeoff |
|------------|-----------|----------|
| Direct `eth_call` for owners/threshold | Safe Transaction Service (`api.safe.global/tx-service/{sep,basesep}`) | The old per-network hosts now 308-redirect to `api.safe.global/tx-service/sep/…` and enforce EIP-55 (HTTP 422 on a lowercase address) [VERIFIED: curl this session]. Sustained use needs an API key [CITED: docs.safe.global/core-api/api-authentication]. It is a second, per-network, keyed dependency outside the registry, and it doesn't serve balances in our shape. **Don't use it.** `safe_service_url` config becomes dead. |
| `brick/math` | bcmath strings | Hand-rolled hex→dec and scaling; brick/math already locked. |
| web3p/web3.php | — | Replaced via composer `replace` (psr/http-message conflict) [VERIFIED: composer.json `"replace": {"web3p/web3.php": "*"}`]. Note `SafeBlockchainService::encodeSafeSetupData()` still does `new Contract(...)` with no import: it would fatal if ever called (dead). |

**Installation (fresh3 root, Phase 21):**
```bash
# Move brick/math from require-dev to require (production image runs --no-dev).
ddev composer require "brick/math:^0.17 || ^1.0" --no-update
ddev composer update brick/math --with-dependencies   # resolves to 1.0.0 or keeps 0.17.2; either works
```
And in `repos/safe_smart_accounts/composer.json` `require`: `"brick/math": "^0.17 || ^1.0"`, `"kornrunner/keccak": "^1.0"`. That declaration only reaches fresh3's lock after the deferred drupal.org push, so **the root `require` entry is what makes Phase 21 work** (see Pitfall 5).

**Version verification:** `npm view @safe-global/protocol-kit version` → 8.0.11; api-kit 5.0.4; relay-kit 6.1.5; types-kit 4.0.1; `@safe-global/safe-core-sdk-types` 5.1.0 is deprecated ("renamed to @safe-global/types-kit"); safe-smart-account (contracts) 1.5.0; safe-deployments 1.37.66 [VERIFIED: npm registry, 2026-11-05].

## Package Legitimacy Audit

| Package | Registry | Age | Downloads | Source Repo | Verdict | Disposition |
|---------|----------|-----|-----------|-------------|---------|-------------|
| brick/math | Packagist | mature; 1.0.0 published 2026-09-12 | n/a (seam has no composer support) | github.com/brick/math | not checkable by seam (`--ecosystem` accepts npm/pypi/crates only); already installed in lock since Phase 18 | Approved (already in lock; moving it from dev to runtime) |
| @safe-global/protocol-kit | npm | latest 8.0.11 published 2026-10-28 | 208,974/wk | github.com/safe-global/safe-core-sdk | **SUS** ("too-new": latest patch is 8 days old) | **Only if the optional bump is taken:** planner adds `checkpoint:human-verify` before `npm install`. Default: no bump, no install. |

**Packages removed due to [SLOP] verdict:** none
**Packages flagged as suspicious [SUS]:** `@safe-global/protocol-kit@8.0.11` (age only; a well-known package). Applies only to the optional bump.

No new runtime package is introduced. Guzzle and keccak are already runtime deps.

## Verified chain facts (live, 2026-11-05)

| Fact | Evidence |
|------|----------|
| Pocket keyless RPC: `https://eth-sepolia-testnet.api.pocket.network` → `eth_chainId` `0xaa36a7` (11155111); `https://base-sepolia-testnet.api.pocket.network` → `0x14a34` (84532) | [VERIFIED: curl] Docs list both slugs and the limits "2,000 requests per IP per minute" and "10 second timeout limit" [CITED: docs.pocket.network/developers/supported-chains, api.pocket.network/docs] |
| Fallbacks that work: `https://ethereum-sepolia-rpc.publicnode.com` (0xaa36a7), `https://base-sepolia-rpc.publicnode.com` and `https://sepolia.base.org` (0x14a34) | [VERIFIED: curl]. publicnode refuses `eth_getLogs` without an address (error -32701); this phase doesn't need getLogs |
| **`https://rpc.sepolia.org` (the module's current default) is dead** (no HTTP response) | [VERIFIED: curl, HTTP 000] |
| Safe on Sepolia `0x73509489f0939efda59f4879255ecb160337ee87`: owners `[0x820e…9ae1]`, threshold 1, nonce 0, `VERSION()` "1.4.1", slot0 singleton `0x41675c09…461a` | [VERIFIED: eth_call / eth_getStorageAt] |
| Safe on Base Sepolia `0x821abd6a11026dd92e19de6147829e9257e7de5a`: 2 owners, threshold 2, "1.4.1", singleton `0x29fcb43b…c762` (SafeL2) | [VERIFIED] |
| Same selectors work on Safe **1.3.0** (`0x3c54e991…3d04`, singleton `0x69f4d178…2938`) and **1.5.0** (`0x01dd5b34…1e24`, `0x64692e63…8de2`) | [VERIFIED: VERSION() decoded "1.3.0"/"1.5.0", owners/threshold decoded] |
| Selectors: getOwners `0xa0e67e2b`, getThreshold `0xe75235b8`, nonce `0xaffed0e0`, VERSION `0xffa1ad74`, getModulesPaginated `0xcc2f8452`, balanceOf `0x70a08231`, decimals `0x313ce567`, symbol `0x95d89b41`, name `0x06fdde03`; ProxyCreation topic `0x4f51faf6c4561ff95f067657e43439f0f856d97c04d9ec9070a6199ad418e235`; SafeSetup topic `0x141df868…a1a8` | [VERIFIED: keccak via kornrunner in the DDEV web container] |
| **EOA:** `eth_getCode` → `"0x"`; `eth_call getOwners` → `{"result":"0x"}` (success, empty) | [VERIFIED]. Decoding `"0x"` as zero would invent data |
| **Non-Safe contract** (USDC) `getOwners` → `{"error":{"code":3,"message":"execution reverted"}}`, **HTTP 200** on both Pocket and publicnode | [VERIFIED]. Pocket docs say errors map to 4xx/5xx [CITED: api.pocket.network/docs]. So handle both. |
| Unknown tx receipt → `{"result":null}`; real receipt has `status:"0x1"`, `logs`, `to` (a Sepolia Safe deploy went through the 4337 EntryPoint `0x0000000071727de2…a032`, so `to` ≠ factory) | [VERIFIED] |
| ProxyCreation layout: **v1.4.1** factory `0x4e1dcf7a…ec67` puts `proxy` **indexed in topics[1]**, singleton in data; **v1.3.0** factory `0xc2283458…10bc` puts **both in data** (proxy = word 0) | [VERIFIED: receipts 0x9ebc07e1…, 0xa85e02c4…] |
| JSON-RPC batch arrays work on Pocket and publicnode | [VERIFIED: `[eth_chainId, eth_blockNumber]` → array] |
| Test USDC: Sepolia `0x1c7D4B196Cb0C7B01d743Fbc6116a902379C7238`, Base Sepolia `0x036CbD53842c5426634e7929541eC2318f3dCF7e` | [CITED: developers.circle.com/stablecoins/usdc-contract-addresses] and [VERIFIED: eth_call decimals()=6, symbol()="USDC", name()="USDC" on both] |
| Safe Tx Service short names `sep`, `basesep` exist (`/about/` → version 6.14.0) | [VERIFIED: curl] |
| Safe{Wallet} supports Base Sepolia | [CITED: app.safe.global/new-safe/create?chain=basesep; chaincatcher 2025-03-06 "Supported testnets include: Sepolia, Base Sepolia"]. The client gateway returned 403 to curl, so no direct probe |
| Explorers: `https://eth-sepolia.blockscout.com`, `https://base-sepolia.blockscout.com` answer 200; `sepolia.etherscan.io` / `sepolia.basescan.org` return 403 to curl (bot wall, not proof of absence) | [VERIFIED: curl]. Etherscan/Basescan URL patterns `/address/{a}`, `/tx/{h}` [ASSUMED from common use] |

Proof script (`decode.php`, run in the DDEV web container) decoded the real Base Sepolia owners to EIP-55 `0x3dd578a97F758366e6932C0cD9a3e5478629b337`, `0xC3F45C10610aA25534F38040Cc2a5DB2bFC65890`. It formatted `2^256-1` wei to an exact 78-digit decimal, while `hexdec(str_repeat('f',64))` gave `1.157920892373162E+77`. It showed `BigInteger::fromBase('0x10',16)` throws `NumberFormatException`, and that 1 wei at 4 dp rounds to `0.0000`. [VERIFIED]

## Happy-path map (D-01a): what the kept JS calls, and what hits mock code

| Step | JS (file:line) | Server path | Handler | Hits mock? | Phase 21 change |
|------|----------------|-------------|---------|-----------|-----------------|
| Create personal Safe (form) | — | `GET/POST /user/{user}/safe-accounts/create` | `SafeAccountCreateForm` (attaches `safe_smart_accounts/safe_deployment`, :122) | No (creates SafeAccount `pending` + SafeConfiguration with `salt_nonce`) | UX audit; network select from registry; drop the lay salt field |
| Create group treasury (form) | — | `/group/{group}/treasury/create` (`accessManage`) | `TreasuryCreateForm` (attaches `group_treasury/treasury_deployment`, :116) | No | same |
| Read deploy config | safe-deployment.js:301 | `GET /safe-accounts/{id}/configuration` | `SafeDeploymentController::getConfiguration` (:85; returns `salt_nonce` :119) | No | add `chain_id` / explorer to response or drupalSettings |
| Wallet deploys Safe | safe-sdk-manager.js:88 `Safe.init({provider: window.ethereum, predictedSafe…})`; chain check :149 vs `SEPOLIA_CHAIN_ID = 11155111n` (:22); treasury-deployment.js:53 `chainId !== 11155111` | — (wallet RPC) | — | — | chain id from `drupalSettings` (registry entry of the Safe's network) |
| Record deployment | safe-deployment.js:331 `/session/token`, :342 | `POST /safe-accounts/{id}/update-deployment` (`_csrf_request_header_token`) | `SafeDeploymentController::updateDeployment` (:140): validates hex formats, rate-limits, **trusts claimed address + hash** | No | **verify receipt**: `status==0x1` and a ProxyCreation log whose proxy == claimed address, plus `eth_getCode(address) != "0x"` (Pattern 6) |
| Manage page | — | `/user/{user}/safe-accounts/{id}` | `SafeAccountManageForm` (attaches safe_deployment, transaction_manager, configuration_manager :139-141) | No | UX audit |
| Propose (personal) | — | `/user/{user}/safe-accounts/{id}/transactions/create` | `SafeTransactionForm` → `SafeTransactionService::createTransaction` → `getNextNonce()` (**local DB only**, :405-431) | No | **nonce = max(on-chain `nonce()`, local max+1)** |
| Propose (group) | — | `/group/{group}/treasury/propose` (`accessPropose`) + `GroupTreasuryProposeBlock` | `TreasuryTransactionProposeForm` | No | same nonce fix; UX audit |
| Signer changes on admin-role change | — | `hook_group_relationship_insert/update/delete` | `_group_treasury_handle_membership_change()` creates addOwner/removeOwner SafeTransaction rows (group_treasury.module:339-429) | No | same nonce fix applies (they use createTransaction-like code; read and confirm) |
| Fetch tx data to sign/execute | transaction-manager.js:300, safe-configuration-manager.js:307 | `GET /safe-accounts/{id}/transactions/{tx}/data` | `SafeTransactionController::getTransactionData` (:98): serves `signers`, `threshold`, `nonce`, `value` (`sprintf('%.0f',(float)…)` only if an `e` appears, :122-125) | No | signers/threshold must be the chain's (Pattern 5) |
| Sign | transaction-manager.js:122 `protocolKit.signTransaction`, POST :344 | `POST …/transactions/{tx}/sign` | `signTransaction` → `SafeTransactionService::addSignature` | No | none (accepted risk D-17 stands) |
| Execute | transaction-manager.js:248 `executeTransaction`, waits `transactionResponse.wait()` (:253), POST :397 | `POST …/transactions/{tx}/execute` | `SafeTransactionController::executeTransaction` (:247): `markExecuted($hash)` **without a receipt check** | No | **verify receipt** (status 0x1 → executed; 0x0 → failed; null/RPC error → keep hash, stay pending, re-check on status read) |
| Status | safe-configuration-manager.js:351 (POST) | `…/transactions/{tx}/status` | `getTransactionStatus` (:359) reads the entity | No | may re-check the receipt |
| Config change | safe-configuration-manager.js:183 | `POST /safe-accounts/{id}/configuration/create-transaction` | **No such route** in safe_smart_accounts.routing.yml | — | **Broken path** today: route it or remove the call. Planner checks which UI triggers it (manage form "Save Configuration") |
| **Treasury tab render** | — | `GET /group/{group}/treasury` | `GroupTreasuryController::treasuryTab` → `TreasuryAccessibilityChecker::checkAccessibility` → **`SafeApiService::getSafeInfo()`** | **YES**: in mock mode returns owner `0x1234…7890`, threshold 1, no `balance` → `'balance' => $safe_info['balance'] ?? '0'` (TreasuryAccessibilityChecker.php:54) → `'#markup' => ($accessibility['balance'] ?? '0') . ' ETH'` (GroupTreasuryController.php:332) | Replace with `SafeReader` + snapshot; never `?? '0'` |
| Reconnect | — | `/group/{group}/treasury/reconnect` | `TreasuryReconnectForm` → `verifySafeAddress()` → `getSafeInfo()` (mock); offers `'mainnet'` (:90-91), takes no new address | **YES** | replace with "Change linked account" / link form |

**Dead code (no callers, no `hook_cron`):** `SafeTransactionService::executeTransaction()` (calls mock `submitTransaction`, :214-280) and `updateTransactionStatuses()` (calls mock `getTransactionStatus`, :281-330). In `SafeBlockchainService`: `deploySafe`, `submitTransaction`, `validateSignatures`, `estimateGas`, `encodeSafeSetupData`, and every `getMock*` / `calculateMockGasEstimate`. All of `SafeApiService` except what the treasury needs, which `SafeReader` replaces. The group_treasury role subscribers subscribe to nothing (`getSubscribedEvents()` returns `[]`, GroupRoleAssignSubscriber.php:63-70). Disposition: delete them with the dead code (they are inert placeholders); keeping them inert is acceptable if the planner prefers a smaller diff. [VERIFIED: grep of every caller + Read]

**Regression check for the happy path:** there is no automated test of the JS flow today, and the wallet makes it manual by nature. Make it a scripted checkpoint (Tom, on the local DDEV site, test ETH from a faucet) run at least twice: before the server changes and at phase end. Steps: create treasury → deploy → propose → sign → execute → page shows the real balance and owners. Add Kernel tests that pin the server contract of each endpoint above (status codes, JSON keys, CSRF requirement). They are the automated half.

## Mock inventory (what the CI gate must keep out)

| Pattern | Where today (verbatim) |
|---------|------------------------|
| `mock_mode` | schema `safe_smart_accounts.schema.yml:62-64` and `:78-80` (`mock_mode: type: boolean label: "Mock mode enabled"`); `SafeSettingsForm.php:142-146, 185-189, 341-354`; `SafeApiService.php:309` `return $config->get('api.mock_mode') ?? TRUE;`; `SafeBlockchainService.php:369` `return $config->get('blockchain.mock_mode') ?? TRUE;` [VERIFIED: Read] |
| `isMockMode` / `getMock*` / `calculateMockGasEstimate` | SafeApiService.php:81-82, 135-136, 185-186, 232-233, 282, 306, 323, 355, 398, 433; SafeBlockchainService.php:142-143, 191-192, 235-236, 282, 308-309, 352-353, 366, 383, 418, 441, 479, 505 |
| random address / hash | SafeBlockchainService.php:385 `$mock_safe_address = '0x' . bin2hex(random_bytes(20));`, :386 and :419 and :458 `'0x' . bin2hex(random_bytes(32))`; SafeApiService.php:441 `'safeTxHash' => '0x' . bin2hex(random_bytes(32))` |
| `crc32` | SafeBlockchainService.php:444 `crc32($transaction_hash) % count($statuses)`, :456, :457 |
| fake owners | SafeApiService.php:329 `'0x1234567890123456789012345678901234567890'`; SafeBlockchainService.php:483-484 |

Nothing in group_treasury, localnodes_web3 or any JS matches these patterns [VERIFIED: grep]. **Don't ban `random_bytes` / `random_int` outright**: the auto-generated salt nonce (D-01b) legitimately uses `random_int`. Ban the shapes: `bin2hex\(\s*random_bytes\(\s*(20|32)\s*\)\s*\)`, `\bcrc32\s*\(`, `mock_mode`, `isMockMode`, `getMock[A-Z]`, `calculateMock`.

## Network registry design (CHAIN-04, D-04..D-07)

**Use a config entity `safe_network`** (config prefix `network`, so config names are `safe_smart_accounts.network.<id>`). Don't use one settings object with a map. Reasons:
- Each entry can be overridden per instance in settings.php: `$config['safe_smart_accounts.network.ethereum_sepolia']['rpc_urls']`. Config overrides apply when a config entity loads through storage [ASSUMED from Drupal core behaviour; the planner can verify with a Kernel test that sets `$GLOBALS['config']`].
- Entries carry their own dependencies, and later phases fill contract slots per entry.
- A list builder and an admin form come almost free.
- A shipped entry can sit in another module's `config/install` with `dependencies: module: [safe_smart_accounts]`.

**Id constraint:** `safe_account.network` is `varchar(20)` NOT NULL default `'sepolia'`. Verbatim from `safe_smart_accounts.install:129-135`: `'network' => [ 'type' => 'varchar', 'length' => 20, 'not null' => TRUE, 'default' => 'sepolia', …`. The live DDEV table shows `network varchar(20) NO MUL sepolia` [VERIFIED: ddev drush sqlq]. **Registry ids must be ≤ 20 chars** (`ethereum_sepolia` = 16, `base_sepolia` = 12). Enforce `Length(max=20)` on the machine name.

**Schema (`config/schema/safe_smart_accounts.schema.yml`, new type):**
```yaml
safe_smart_accounts.network.*:
  type: config_entity
  label: 'Network'
  mapping:
    id: { type: machine_name, label: 'ID' }          # ≤ 20 chars
    label: { type: label, label: 'Name' }            # "Ethereum Sepolia"
    chain_id: { type: integer, label: 'Chain ID' }
    is_testnet: { type: boolean, label: 'Test network' }   # drives the Test network banner
    rpc_urls: { type: sequence, label: 'RPC URLs (tried in order)', sequence: { type: uri } }
    explorer:
      type: mapping
      mapping:
        name: { type: label }                         # "Blockscout"
        address_url: { type: string }                 # "https://eth-sepolia.blockscout.com/address/{address}"
        tx_url: { type: string }                      # ".../tx/{hash}"
    native_currency:
      type: mapping
      mapping: { name: { type: label }, symbol: { type: string }, decimals: { type: integer } }
    tokens:
      type: sequence
      sequence:
        type: mapping
        mapping:
          address: { type: string }                   # 0x…40
          label: { type: label }                      # fallback display name; decimals() and symbol() are read on-chain
    contracts:                                        # slots later phases fill; empty strings now
      type: mapping
      mapping:
        safe_singleton: { type: string }
        safe_l2_singleton: { type: string }
        safe_proxy_factory: { type: string }
        fallback_handler: { type: string }
        reality: { type: string }
        hats: { type: string }
        eas: { type: string }
        arbitrator: { type: string }
        daostar: { type: string }
    weight: { type: integer }
```
[ASSUMED: shape is the recommendation; the key names are new and not in any file yet]

**Who ships what:**
- `safe_smart_accounts` ships **no entries**: a generic drupal.org module with an empty registry and an admin list at `/admin/config/safe-accounts/networks` (permission `administer safe smart accounts`, which is `restrict access: true` [VERIFIED: safe_smart_accounts.permissions.yml:1-4]).
- `localnodes_web3/config/install/safe_smart_accounts.network.ethereum_sepolia.yml` and `…base_sepolia.yml` carry the verified values above: Pocket first, publicnode second (Base also `https://sepolia.base.org`), Blockscout explorers, USDC token, Safe 1.4.1 contract slots optional. localnodes_web3 already depends on safe_smart_accounts [VERIFIED: localnodes_web3.info.yml]. If both modules shipped the same id, install would fail with PreExistingConfigException [ASSUMED: core behaviour], which is a second reason the generic module ships none.
- **Delete** the `network:` map and `api:` block from `safe_smart_accounts.settings.yml`. Verbatim today (:1-20): `network: sepolia: name: "Sepolia Testnet" chain_id: 11155111 rpc_url: "https://rpc.sepolia.org" safe_service_url: "https://safe-transaction-sepolia.safe.global" … hardhat: … chain_id: 31337 rpc_url: "http://127.0.0.1:8545" … safe_singleton: "0xd9Db270c1B5E3Bd161E8c8503c55cEABeE709552" …` plus `api: timeout: 30 retry_attempts: 3 cache_ttl: 300`. Keep a small `rpc: { timeout: 8, connect_timeout: 3, fresh_seconds: 60, refresh_min_interval: 15 }`. Rewrite `SafeSettingsForm` to drop the per-network fields and mock toggles.
- **`localnodes_web3_install()` becomes:** drop the `safe_smart_accounts.settings` network write (:41-46, `$network['sepolia']['rpc_url'] = 'https://eth-sepolia-testnet.api.pocket.network';`), which is now config/install YAML. Keep the `siwe_login.settings` `ethereum_provider_url` write (:32-36). siwe_login is Phase 19's boundary; the gate allowlists this one URL with a comment, to be revisited after 19 closes.
- **settings.php:** add per-network env overrides next to the existing web3 block (:124-133), e.g. `if ($u = getenv('SAFE_RPC_URL_ETHEREUM_SEPOLIA')) { $config['safe_smart_accounts.network.ethereum_sepolia']['rpc_urls'] = [$u]; }` and the same for BASE_SEPOLIA. Leave `ETHEREUM_PROVIDER_URL`, `SIWE_CHAIN_ID`, `SIWE_CHAIN_RPC_URL` (:115-133) alone (siwe's).

**How a Safe points at its network:** keep `SafeAccount.network` as `list_string`, but replace the hard-coded `allowed_values` with `allowed_values_function` returning registry ids → labels. Verbatim today (SafeAccount.php:89-99): `'allowed_values' => [ 'sepolia' => 'Sepolia Testnet', 'hardhat' => 'Hardhat Local', ], … ->setDefaultValue('sepolia')`. Drop the default value. `allowed_values_function` is a supported list setting [VERIFIED: html/core/modules/options/config/schema/options.schema.yml:22-24, verbatim `allowed_values_function: type: string label: 'Allowed values function'`]. The column stays varchar(20). Also fix the `'sepolia'` literals in SafeAccountFormTrait.php:51-54, SafeAccountCreateForm.php:426, TreasuryReconnectForm.php:90-91, the `$network = 'sepolia'` defaults on every service method, and `safe_smart_accounts.install:133`. The group's network is its Safe's network; no Group field is needed.

**JS gets chain data from the registry:** every page that attaches `safe_deployment` / `transaction_manager` / `configuration_manager` / `treasury_deployment` adds `drupalSettings.safeSmartAccounts.networks[<id>] = {chainId, label, isTestnet, explorer: {name, txUrl, addressUrl}}` and the Safe's `network` id. The JS replaces `SEPOLIA_CHAIN_ID` (safe-sdk-manager.js:22), the `11155111` checks (treasury-deployment.js:53; "Please switch to Sepolia" in safe-configuration-manager.js:55/86/117/147/227, transaction-manager.js:72/194, safe-deployment.js:87/219) and the `https://sepolia.etherscan.io/tx/${txHash}` URLs (safe-deployment.js:248, treasury-deployment.js:107). protocol-kit resolves contract addresses per chain from `safe-deployments`, so the same JS deploys on Base Sepolia once the chain check is data-driven [ASSUMED: protocol-kit resolves by the wallet's chain id; verify in the live check on Base Sepolia].

**Chain-id sanity check:** on first use per request, `EthRpcClient` calls `eth_chainId` and refuses (`RpcChainMismatchException`) if the result isn't the entry's `chain_id`. This catches a mis-set env override that points Base at Sepolia.

## Architecture Patterns

### System Architecture Diagram

```
 Member/steward browser
   │  GET /group/{g}/treasury                POST refresh form (CSRF)        wallet (kept flows)
   ▼                                          │                                │ protocol-kit + window.ethereum
 GroupTreasuryController ── lazy builder ─────┤                                ▼
   │  (render cache max-age 60s,              │ flood check            POST update-deployment / execute
   │   tags safe_account:ID, safe_snapshot:ID)│ min-interval check            │
   ▼                                          ▼                               ▼
 TreasuryViewBuilder ──► SafeReader / BalanceReader  ◄──────────── ReceiptVerifier (status, ProxyCreation, getCode)
                          │  needs: network entry        │
                          ▼                              │
                     NetworkRegistry (safe_network config entities + settings.php overrides)
                          │ rpc_urls[], chain_id
                          ▼
                     EthRpcClient (Guzzle @http_client, timeout 8s, connect 3s, http_errors=false,
                          │        eth_chainId check, try next URL on transport error)
                          ▼
                     Public RPC (Pocket → publicnode)  ── JSON-RPC result / error / timeout
                          │
            ┌─────────────┴──────────────┐
            ▼ success                     ▼ failure (typed RpcException)
     AbiDecoder + TokenAmount        Snapshot store read-only
     (brick/math, EIP-55)                 │
            ▼                             ▼
     Snapshot store (keyvalue        View: "Couldn't read this right now" +
     safe_smart_accounts.snapshot,   "Last known: 0.52 ETH, 3 hours ago" + Refresh balances
     key chainId:address, read_at)   (never 0, never blank)
            ▼
     View: balances table + approvers + "Needs 2 of 3…" + Updated <time> + Refresh balances
           + explorer link (registry name) + Test network banner (is_testnet)
```

### Recommended Project Structure
```
repos/safe_smart_accounts/
├── src/Rpc/EthRpcClient.php            # JSON-RPC over Guzzle; typed exceptions
├── src/Rpc/RpcException.php (+ Transport/Remote/Malformed/ChainMismatch subclasses)
├── src/Abi/AbiDecoder.php              # words(), uint(), address(), addressArray(), string(); strict
├── src/Value/Address.php               # validate, EIP-55 checksum (kornrunner/keccak)
├── src/Value/TokenAmount.php           # brick/math raw + decimals → display string
├── src/Entity/SafeNetwork.php          # config entity + SafeNetworkInterface, ListBuilder, Form
├── src/Network/NetworkRegistry.php     # load, allowedValues() for SafeAccount.network, drupalSettings payload
├── src/Service/SafeReader.php          # owners, threshold, nonce, version, isSafe(); replaces mock reads
├── src/Service/BalanceReader.php       # native + registry tokens (balanceOf/decimals/symbol)
├── src/Service/ReceiptVerifier.php     # eth_getTransactionReceipt use in the kept flow
├── src/Service/ChainSnapshotStore.php  # keyvalue last-known + read_at
├── tests/src/Unit/{Rpc,Abi,Value}/…    # canned responses (MockHandler)
├── tests/src/Unit/Guard/NoMockNoLiteralTest.php
├── tests/src/Kernel/…                  # registry, readers on two networks, endpoints, nonce
└── tests/fixtures/rpc/*.json           # responses captured 2026-11-05 (this file's evidence)
repos/group_treasury/
├── src/Form/TreasuryLinkForm.php       # link an existing Safe by address (D-02)
├── src/Form/TreasuryUnlinkForm.php     # confirm form (Part 3 confirmation)
├── src/Form/TreasuryRefreshForm.php    # "Refresh balances"
├── src/Service/TreasuryViewBuilder.php # lazy builder (replaces TreasuryAccessibilityChecker)
├── templates/group-treasury-fund.html.twig
└── tests/src/{Unit,Kernel}/…
html/modules/custom/localnodes_platform/modules/localnodes_web3/config/install/
    safe_smart_accounts.network.ethereum_sepolia.yml, safe_smart_accounts.network.base_sepolia.yml
scripts/ci/check-web3-gates.sh + .github/workflows/web3-gates.yml   # custom code only
```

### Pattern 1: EthRpcClient (never a zero on failure)
```php
// Source: Guzzle 7 request options; JSON-RPC 2.0 spec; behaviour verified against Pocket/publicnode 2026-11-05.
final class EthRpcClient {
  public function __construct(private ClientInterface $http, private ConfigFactoryInterface $config) {}

  /** @return mixed The JSON-RPC "result" (string|array|null). Throws, never returns a default. */
  public function call(SafeNetworkInterface $network, string $method, array $params): mixed {
    $last = NULL;
    foreach ($network->getRpcUrls() as $url) {
      try {
        $response = $this->http->request('POST', $url, [
          'json' => ['jsonrpc' => '2.0', 'id' => 1, 'method' => $method, 'params' => $params],
          'timeout' => 8, 'connect_timeout' => 3,
          'http_errors' => FALSE,            // Pocket may map JSON-RPC errors to 4xx/5xx; read the body regardless
          'allow_redirects' => FALSE,
          'headers' => ['Accept' => 'application/json'],
        ]);
      }
      catch (TransferException $e) { $last = new RpcTransportException($url, $e); continue; }
      $body = json_decode((string) $response->getBody(), TRUE);
      if (!is_array($body)) { $last = new RpcMalformedException($url); continue; }
      if (isset($body['error'])) {
        // Remote error (revert code 3, -32601 …): deterministic, don't try the next URL.
        throw new RpcRemoteException((int) ($body['error']['code'] ?? 0), (string) ($body['error']['message'] ?? ''));
      }
      if (!array_key_exists('result', $body)) { $last = new RpcMalformedException($url); continue; }
      return $body['result'];
    }
    throw $last ?? new RpcTransportException('', NULL);
  }
}
```
Never write `$result ?? '0x0'`. Log the host and exception class only, never the full URL (a provider key may sit in the path).

### Pattern 2: Strict ABI decoding
```php
// Verified on real responses (decode.php, 2026-11-05).
public static function words(string $hex): array {
  if (!preg_match('/^0x([0-9a-fA-F]*)$/', $hex, $m)) throw new AbiException('not hex');
  if ($m[1] === '') throw new NotAContractException();           // EOA / no code: eth_call returns "0x"
  if (strlen($m[1]) % 64 !== 0) throw new AbiException('not word-aligned');
  return str_split($m[1], 64);
}
public static function uint(string $word): BigInteger { return BigInteger::fromBase($word, 16); } // never with "0x"
public static function address(string $word): string {
  if (substr($word, 0, 24) !== str_repeat('0', 24)) throw new AbiException('dirty address word');
  return Address::checksum('0x' . substr($word, 24));
}
public static function addressArray(string $hex): array {
  $w = self::words($hex);
  if (self::uint($w[0])->toInt() !== 32) throw new AbiException('offset');
  $n = self::uint($w[1])->toInt();
  if ($n < 1 || $n > 100 || count($w) !== 2 + $n) throw new AbiException('length');   // a Safe has ≥ 1 owner
  return array_map([self::class, 'address'], array_slice($w, 2, $n));
}
// string(): offset word, length word ≤ 64 bytes for symbol/VERSION, then bytes; reject control chars.
```

### Pattern 3: Amounts with brick/math
```php
$raw = AbiDecoder::uint($balanceWord);                       // or BigInteger::fromBase(substr($ethGetBalance, 2), 16) after the "0x"/empty check
$amount = BigDecimal::ofUnscaledValue($raw, $decimals);      // decimals from on-chain decimals(), never assumed
$display = $amount->toScale(min($decimals, 6), RoundingMode::Down)->strippedOfTrailingZeros()->toString();
// If $raw > 0 and $display is "0": show "< 0.000001 ‹symbol›", never "0". Thousands separators via
// string grouping on the integral part; never number_format() on a float.
```
Treat `decimals()` > 77 or a revert as "unreadable token" (error row), not 18.

### Pattern 4: Snapshot, caching and refresh
- **Store:** `keyvalue` collection `safe_smart_accounts.snapshot`, key `"{chain_id}:{lowercase address}"`, value `['owners'=>[], 'threshold'=>int, 'nonce'=>string, 'version'=>string, 'native'=>raw string, 'tokens'=>[addr=>['raw'=>string,'decimals'=>int,'symbol'=>string]], 'read_at'=>int, 'last_error'=>?string, 'last_error_at'=>?int]`. keyvalue survives `drush cr`, a cache bin doesn't, and Part 3 needs the stale value with its age. KeyValue API: `get($key, $default)`, `set($key, $value)` [VERIFIED: core/lib/Drupal/Core/KeyValueStore/KeyValueStoreInterface.php:40,72].
- **Render:** the treasury card is a `#lazy_builder` callback (BigPipe streams it) with `#cache max-age = fresh_seconds (60)`, tags `safe_account:ID` + `safe_snapshot:ID`, and contexts `user.group_permissions`, `route.group`. Inside: if the snapshot is younger than 60 s, render it; else read (one batch request is possible; both providers accept arrays), store on success, and store `last_error` on failure. Never read the RPC outside the TTL gate.
- **Refresh:** `TreasuryRefreshForm`, a Form API POST (form token = CSRF). It runs `flood->isAllowed('group_treasury.refresh', 6, 60, "uid:$uid")` [VERIFIED: FloodInterface.php:64 `isAllowed($name, $threshold, $window = 3600, $identifier = NULL)`, :29 `register(...)`] plus a per-Safe min interval (15 s: if `read_at` is newer, skip the RPC). Then it reads, invalidates `safe_snapshot:ID`, and moves focus to the result heading after the redirect. Show the flood refusal as an inline alert ("You've refreshed a lot just now. Try again in a minute.").
- **Error render:** "Couldn't read this right now." + "Refresh balances" + "Last known: 0.52 ETH, 3 hours ago" (relative time via `date.formatter->formatTimeDiffSince`, absolute in `<time datetime>`). With no snapshot at all, the same alert without the last-known line. Never "0".
- **Chain wins, local copies follow:** on each successful read, if owners/threshold differ from `SafeConfiguration` / `SafeAccount.threshold`, update them and log it. The sign/execute JS gets signers and threshold from these local copies (`getTransactionData` :98-145), so stale copies break the kept flow for linked Safes.

### Pattern 5: Link an existing Safe (D-02)
Route `/group/{group}/treasury/link`, `_custom_access: TreasuryAccessControlHandler::accessManage`, which is the existing group permission `manage group_treasury` [VERIFIED: group_treasury.group.permissions.yml:21-23 `manage group_treasury: title: 'Manage group treasury' description: 'Add, remove, or reconnect treasury Safe accounts'`]. The install hook grants it to `{bundle}-admin` and `{bundle}-group_manager` [VERIFIED: group_treasury.install:33-44, 60-63]. Fields: network (registry select, default the only/first entry) and account address. Validate in order:
1. Format `^0x[0-9a-fA-F]{40}$`.
2. If mixed case, the EIP-55 checksum must match (a wrong checksum is a typo: refuse).
3. `eth_getCode` ≠ `"0x"` ("There's no group fund account at this address on ‹network›.").
4. `getOwners()` decodes to ≥ 1 owner and `getThreshold()` is between 1 and the owner count; a revert means "not a group fund account".
5. Not already linked to another group.

Submit creates `SafeAccount` (user_id = steward, checksummed address, network, threshold, status `active`, `deployed_at` now), a `SafeConfiguration` (`safe_<id>`, signers = on-chain owners, threshold, salt_nonce 0), and the `group_safe_account:safe_account` relationship through `GroupTreasuryService::addTreasury()`. Then it writes the first snapshot. **Unlink**: a confirmation form that removes the relationship only (`removeTreasury()`), with copy per Part 3. Replace `TreasuryReconnectForm` with these two.

### Pattern 6: Receipts in the kept flow (CHAIN-01's tested use)
`ReceiptVerifier::deployment(network, txHash, claimedAddress)`:
- `null` receipt → `PENDING` (store the hash; status stays `pending`/`deploying`);
- `status 0x0` → `FAILED`;
- `status 0x1` with a ProxyCreation log whose proxy equals the claimed address (topics[1] for 1.4.1+, data word 0 for 1.3.0), **and** `eth_getCode(claimed) ≠ "0x"` → `CONFIRMED`.

Don't require `receipt.to == factory`: deploys through a 4337 bundler have `to = EntryPoint` [VERIFIED].

`ReceiptVerifier::execution(network, txHash, safeAddress)`: status 0x1 and at least one log emitted by the Safe address → `CONFIRMED`. An `ExecutionSuccess`/`ExecutionFailure` topic check is optional [ASSUMED: the event names are Safe's; derive the topics with keccak in a test before use].

An RPC failure during verification **doesn't fail the member's request**: store the hash and show "Waiting for the public record to confirm this" until a later status read confirms it.

### Anti-Patterns to Avoid
- **`?? '0'` / `?? 0` on any chain value** (TreasuryAccessibilityChecker.php:54, GroupTreasuryController.php:332). This is the silent-zero bug criterion 1 forbids.
- **`hexdec()` / `(float)` / `/ 1e18` / `number_format()` on wei** (SafeAccountManageForm.php:862, SafeAccountController.php:891, GroupTreasuryController.php:420 and :649, SafeTransactionController.php:124).
- **A live RPC in the render path without a TTL**, or without timeouts. Guzzle's default timeout is 0 (infinite) [ASSUMED: Drupal's ClientFactory defaults to 30 s; set it explicitly either way].
- **Trusting the browser's claimed Safe address / tx hash** (updateDeployment, executeTransaction).
- **Reading signers/threshold for a linked Safe from local config only.**
- **Adding a new framework or build step** (D-01c).

## Don't Hand-Roll

| Problem | Don't Build | Use Instead | Why |
|---------|-------------|-------------|-----|
| uint256 / decimals | hexdec, floats, manual bcmath scaling | `brick/math` BigInteger/BigDecimal | overflow above 2^53, scientific notation |
| keccak / EIP-55 | own keccak | `kornrunner/keccak` (already runtime) | correctness |
| Rate limiting | counters in state | core `flood` service | windowed, per identifier, purged by cron |
| CSRF on refresh | custom tokens | Form API form token | built in |
| Last-known storage | custom table | core `keyvalue` | no schema |
| Network list UI | settings form with fixed keys | config entity + ConfigEntityListBuilder + EntityForm | per-entry overrides, dependencies |
| Owner/threshold source | Safe Transaction Service | direct `eth_call` | keyless, per-registry, verified on 1.3.0–1.5.0 |
| Test transport | live RPC in tests | Guzzle `MockHandler` + captured fixtures | D-09 |

**Key insight:** every wrong value in this domain looks plausible ("0 ETH", owner `0x1234…`). The defence is typed failures that can't be coerced to a number, plus a gate that keeps the mocks out.

## Runtime State Inventory

(Included because the phase removes mock paths and changes the `network` values.)

| Category | Items Found | Action Required |
|----------|-------------|------------------|
| Stored data | Local DDEV `safe_account` row id 3: `network=sepolia`, `status=active`, `safe_address=0x7777777777777777777777777777777777777777` (a fake address) [VERIFIED: ddev drush sqlq]. Active config `safe_smart_accounts.settings` has the `network` map with Pocket RPC and no `mock_mode` keys, so **mock mode is ON by the `?? TRUE` default** [VERIFIED: ddev drush php:eval]. `safe_configuration.*` config entities hold per-Safe signers. | Fresh install for verification (CLAUDE.md). If the dev DB is kept, the old `sepolia` value has no registry match: the treasury must show "This group fund's network isn't set up on this site", never crash or zero. No migration code (no installs). |
| Live service config | Production instances don't run Phase 21 code (lock pins drupal.org `dev-1.0.x` @ `f5593a6`). Nothing to change live. | None in Phase 21 |
| OS-registered state | None: no cron hook or queue uses these services [VERIFIED: grep `hook_cron`/`_cron(`]. | None |
| Secrets/env vars | `ETHEREUM_PROVIDER_URL`, `SIWE_CHAIN_ID`, `SIWE_CHAIN_RPC_URL` (siwe only; settings.php:115-133). New optional `SAFE_RPC_URL_ETHEREUM_SEPOLIA`, `SAFE_RPC_URL_BASE_SEPOLIA`. | Code edit in settings.php; nothing to rotate |
| Build artifacts | `libraries/safe-sdk/protocol-kit.bundle.js` (2.2 MB) + `.map` (6.8 MB) kept; `node_modules/` absent | None unless the optional bump is taken |

**Note:** `SafeConfiguration` is a **config entity** that holds per-Safe runtime data. A `drush cex` would export it, which conflicts with the project's no-`config/sync` rule. Not Phase 21's to fix; record it for the Safe phases.

## Common Pitfalls

### Pitfall 1: Decoding "0x" as zero
**What goes wrong:** an EOA or a wrong address returns `{"result":"0x"}` with no error, and code shows owners `[]` or a balance of 0.
**How to avoid:** `AbiDecoder::words()` throws `NotAContractException` on an empty body; `eth_getCode` first at link time.
**Warning signs:** a test fixture for "EOA" that asserts 0.

### Pitfall 2: Errors with HTTP 200 (or 4xx/5xx)
Pocket and publicnode returned HTTP 200 with an `error` object [VERIFIED], while Pocket's docs describe mapping to 4xx/5xx [CITED]. Set `http_errors => FALSE` and always parse the body.

### Pitfall 3: `fromBase` with the prefix
`BigInteger::fromBase('0x10', 16)` throws [VERIFIED]. Strip `0x`, and refuse an empty body before calling.

### Pitfall 4: Tiny balances rounding to "0"
1 wei at 4 dp is `0.0000` [VERIFIED]. Show "< 0.000001 ETH", never 0.

### Pitfall 5: brick/math missing in production
No conflict with the patch set: brick/math 0.17.2 requires only `php: ^8.2` and no other locked package requires brick/math [VERIFIED: composer.lock], so the move touches no other constraint.
Root composer.json has it under `require-dev` (verbatim :30-33 `"require-dev": { "drupal/core-dev": "^10.6", "brick/math": "^0.17" }`) and docker/Dockerfile:33 runs `RUN composer install --no-dev --optimize-autoloader --no-interaction --no-scripts` [VERIFIED: Read]. Move it to `require`.

### Pitfall 6: Stale local nonce for linked Safes
`getNextNonce()` starts at 0 from local rows. A Safe{Wallet} Safe with on-chain nonce 5 would get a proposal at nonce 0 that can never execute. Fix: `max(onchain nonce(), local max+1)`; Kernel test with a canned nonce 5.

### Pitfall 7: The gate that can't see the code
fresh3 `.gitignore` has `/repos/` and `/html/modules/contrib` [VERIFIED]; GitHub Actions checkout has neither. Module gates must live in the module repos. The fresh3 workflow can only gate `html/modules/custom`.

### Pitfall 8: Gate false positives
Allowlist by **exact value**: the zero address `0x0000000000000000000000000000000000000000` and Safe's owner-list sentinel `0x0000000000000000000000000000000000000001` (SafeConfigurationService.php:52 `protected const SENTINEL_OWNER = '0x0000000000000000000000000000000000000001';`, group_treasury.module:651) [VERIFIED]. Exclude `*.map`, `libraries/`, `node_modules/`, `vendor/`, `tests/`, the registry config files, and `*.md` (docs may show addresses; or scan docs too and allow examples, the planner's choice). Placeholders like `0x742d35Cc6634C0532925a3b8D8938d9e1Aac5C63` (SafeTransactionFormTrait.php:47, SafeAccountFormTrait.php:185, SafeAccountManageForm.php:285) **are** literals: replace them with plain-language help text (that also serves the UX audit).

### Pitfall 9: varchar(20) network id
A longer id like `ethereum_sepolia_testnet` (24) fails at insert. Enforce max 20.

### Pitfall 10: Phase 19 / Phase 22.2 collisions
siwe_login is on `waap-connector` mid-phase. safe_smart_accounts Kernel tests enable siwe_login (an info.yml dependency) and so load that branch's code. Pure Unit tests avoid this. Phase 22.2 (Open Social 13.1) may also rewrite composer.lock: sequence the brick/math move with it.

## Gate design (criterion 4 and 6)

**A. Module guard tests** (`tests/src/Unit/Guard/NoMockNoLiteralTest.php` in each of safe_smart_accounts and group_treasury). They scan the module's own tree (`src/`, `js/`, `*.module`, `*.install`, `*.yml`, `templates/`, `modules/`), excluding `tests/`, `libraries/`, `node_modules/`, `*.map`, and for literals also `config/install`/`config/optional` files named `*.network.*.yml`. Each hit fails with `file:line: matched text`.
- Mock patterns: `mock_mode|isMockMode|getMock[A-Z]|calculateMock|\bcrc32\s*\(|bin2hex\(\s*random_bytes\(\s*(20|32)\s*\)\s*\)`
- Address literal: `0x[0-9a-fA-F]{40}(?![0-9a-fA-F])`, minus the two allowlisted values.
- Chain ids, distinctive anywhere: `\b(11155111|84532|8453|31337|42161|421614|11155420|80002|10200|17000)\b`, hex forms `\b0x(aa36a7|14a34|2105|7a69)\b`, and `eip155:\d+`.
- Small chain ids only in chain context: `(chain[_-]?id|chainId|CHAIN_ID)\W{0,6}(1|10|56|100|137|250|324|1101)\b`.
- RPC/explorer hostnames (CHAIN-04 "RPC URL"): `api\.pocket\.network|publicnode\.com|sepolia\.base\.org|rpc\.sepolia\.org|etherscan\.io|basescan\.org|blockscout\.com|safe-transaction-|api\.safe\.global`.

These run locally via `scripts/run-phpunit.sh` and on drupal.org GitLab CI after Tom pushes. Add the `.gitlab-ci.yml` template siwe_login uses (`include: project: $_GITLAB_TEMPLATES_REPO … /includes/include.drupalci.main.yml` [VERIFIED: siwe_login .gitlab-ci.yml]); neither module has one today.

**B. fresh3 shell gate** `scripts/ci/check-web3-gates.sh` (same regexes) over `html/modules/custom/localnodes_platform` (and all of `html/modules/custom`). Allowlist: the localnodes_web3 registry YAMLs and the one siwe `ethereum_provider_url` line in localnodes_web3.install (Phase 19 boundary). It runs in a new `.github/workflows/web3-gates.yml` on push/PR. **Boundary:** siwe_login is not scanned in Phase 21 (its `chain_id: 1` and RPC settings are Phase 19's). Propose a follow-up once 19 closes.

**C. Prove each gate fires** (guard-test rule): plant one violation per pattern class in a scratch copy or committed WIP (an address in a `src/` comment, `84532` in a `js/` comment, `mock_mode` in a YAML comment, `crc32(` in a comment), run only the guard, confirm FAIL naming `file:line`, restore from the saved copy, and check `git status` is clean. Record the printed results. The planted token goes in a comment so the failure is the guard's.

## Treasury screen contents (Part 7 "Treasury (21)")

1. **Test network banner** (when `is_testnet`): "Test network: no real money moves here." Full width, not dismissible.
2. h1 = group name (existing); h2 "Group fund". First mention: "group fund, held in a shared account that needs several organizers to approve payments".
3. **Balances table**: caption, columns Asset | Amount; rows: native (registry `native_currency`), each registry token (on-chain `symbol()` escaped, fallback to registry label); tabular numbers; per-row error state if one token fails.
4. **Last-updated stamp**: "Updated 2 minutes ago" `<time datetime=…>` + "Refresh balances" (the refresh form).
5. **Approvers**: "Needs 2 of 3 organizers to approve a payment". Each owner maps to a site user by `field_ethereum_address`, compared **lowercase both sides**. siwe_login stores lowercase on create (EthereumUserManager.php:251 `'field_ethereum_address' => $normalized_address`, with `normalizeAddress()` = `strtolower(trim($address))` :477-480) but the raw value on email-link (:175 `$target->set('field_ethereum_address', $address);`) [VERIFIED on the waap-connector checkout; line numbers may move]. A mapped owner shows the display name; an unmapped one shows a Short ID `0x3dd5…b337` with copy.
6. "See the public record on ‹explorer name›" (registry `explorer.name`, `address_url`), same tab, with visually hidden "(opens another site)".
7. Existing payments list (kept flow), with amounts via `TokenAmount`.
8. **Organizer actions:** "Change linked account" / "Unlink group fund" (manage permission).
9. **Empty state (no Safe):** card h2 "This group doesn't have a group fund yet". Organizers get two choice cards: "Link an account you already have" (link form) and "Create a new group fund" (kept create flow). Members get one sentence: "When an organizer sets one up, its balance shows here." `view group_treasury` is granted to members (group_treasury.install:47-51) [VERIFIED].
10. **Network not configured** (the Safe's `network` isn't in the registry): inline error "This group fund's network isn't set up on this site. An administrator can add it." No balances.

## UX Audit of Existing Safe Flows (D-01b)

Rules cited: P3 = Part 3 state patterns, P4 = Part 4 components, P5 = Part 5 accessibility bar, P6 = Part 6 copy rules. "Lay member sees" is the literal string or behaviour today. [VERIFIED: Read/grep of each file this session; line numbers from the 1.0.x checkout]

| # | file:line | What a lay member sees today | Rule broken | Proposed fix |
|---|-----------|------------------------------|-------------|--------------|
| U1 | safe_smart_accounts/src/Form/SafeAccountCreateForm.php:201-207; SafeAccountFormTrait.php:242-243; group_treasury/src/Form/TreasuryCreateForm.php:186-191 | "Advanced Options" › "Salt Nonce — Optional salt nonce for deterministic Safe address generation…" | P6 jargon; D-01b | Remove from lay forms. Generate with `random_int(1, PHP_INT_MAX)` (today `time()`, SafeAccountCreateForm.php:319, which collides for same owners in the same second). It's already stored: `SafeConfiguration` `config_export` includes `salt_nonce` (SafeConfiguration.php:51, getter :462) and is served to JS (SafeDeploymentController.php:119). Admin-only details element behind `administer safe smart accounts` at most |
| U2 | SafeAccountManageForm.php:344-374 | "Advanced Settings": Fallback Handler address, Salt Nonce ("CREATE2… address collision errors"), "Enabled Modules: List of module addresses" | P6 (hex, module, CREATE2) | Admin-only; hide for lay users |
| U3 | SafeAccountCreateForm.php:126-127, :215; SafeAccountController.php:211, :223 | "Create Safe Smart Account", "multi-signature functionality" | P6 "Safe, multisig" → "group fund"/"shared account" | "Create a shared account"/"Set up the group fund"; first-mention sentence from P6 |
| U4 | SafeAccountFormTrait.php:48-54 | "Network: Select the Ethereum network… Sepolia Testnet / Hardhat Local" | P6 (testnet, Sepolia → banner); CHAIN-04 | Registry select shown only to organizers when > 1 entry exists; label "Where this account lives"; Test network banner instead of the word |
| U5 | SafeAccountFormTrait.php:90-91; SafeAccountManageForm.php:320-337 | "Signature Threshold — Number of signatures required to execute transactions" | P6 (signature, transaction) | "How many organizers must approve a payment" + "Needs 2 of 3" preview |
| U6 | SafeAccountFormTrait.php:125-136, :184-185; SafeAccountManageForm.php:273-285 | "Signers", "Primary Signer (Your Address)", "your Ethereum address from SIWE authentication", placeholder `alice or 0x742d…5C63` | P6 (sign, wallet address); literal gate | "Organizers who approve payments"; show names; Short ID only where needed; drop the hex placeholder |
| U7 | SafeAccountFormTrait.php:151-152 | "No group admins have Ethereum addresses configured." | P6; P3 error formula | "None of this group's organizers has connected an account yet. Ask them to sign in with their wallet first." |
| U8 | SafeTransactionFormTrait.php:45-46, :67-68 | "To Address — The Ethereum address (0x...)… wallet address or a smart contract" | P6 | "Who receives the payment" (account picker by member name, or paste an account ID) |
| U9 | SafeTransactionFormTrait.php:92-93, :110-111 | "Value (ETH) … up to 18 decimal places" | P6 numbers | "Amount" with the asset name from the registry; validate with brick/math |
| U10 | SafeTransactionFormTrait.php:134-135, :151-152 | "Transaction Data — Hex-encoded data… encoded function signature" | P6 (raw hex) | Hide from lay users (admin-only advanced) |
| U11 | SafeTransactionFormTrait.php:173-199 | "Operation Type: Call / **DelegateCall** (use with extreme caution)" | P6; **security** (DelegateCall lets the target run code as the Safe) | Remove from member forms; force `operation=0`; admin-only at most |
| U12 | SafeTransactionFormTrait.php:220-221, :360 | "Gas Limit — Maximum gas…", "Gas limit must be at least 21,000." | P6 (gas never shown to members); UX-01 | Remove the field (protocol-kit estimates) |
| U13 | SafeTransactionForm.php:95-96, :149, :155, :162; TreasuryTransactionProposeForm.php:105-106, :141, :147, :230 | "Create Safe Transaction… Safe #@id… @threshold signature(s)", "Create Transaction Proposal", "Cancel", "…created successfully. Nonce: @nonce" | P6 (transaction, nonce; "Cancel" alone) | "Propose a payment", "Needs 2 of 3 organizers to approve"; link "Back to the group fund"; success: "Payment proposed. Organizers can approve it from the group fund page." |
| U14 | SafeAccountManageForm.php:408-438; GroupTreasuryController.php:400-551 | "Recent Transactions… sequential nonce order (0, 1, 2...)… <strong style="color: #0073aa;">→</strong>", "TX #@id", "Nonce: @nonce", "Value (ETH)", "Signatures" | P6; P5 (colour + arrow only; inline style off-token) | Payments list: what, amount, status badge (P4), "Approved by 1 of 2"; "Next to carry out" as text + badge, not colour |
| U15 | GroupTreasuryController.php:317-333 | "Safe Address:" raw hex, "Network: Sepolia" (`ucfirst`), "Balance: 0 ETH" (fake) | P3 read-from-chain; P6; criterion 1 | Treasury screen per § above |
| U16 | GroupTreasuryController.php:368 | `<span class="signer-icon">👤</span>` + raw signer address | P4 icon map (sprite, aria-hidden); P6 | Name or Short ID; socialbase icon `aria-hidden="true"` |
| U17 | GroupTreasuryController.php:196-198, :248; templates/group-treasury-error.html.twig:16-39 | "This treasury Safe account has not been deployed to the blockchain yet.", "Deploy Safe", "Unable to access treasury Safe account", "Recovery Options" | P6 (blockchain, deploy); P3 error formula | "This group fund isn't set up on the public record yet. Finish setting it up." / "Finish setting up the group fund"; error per formula with one action |
| U18 | GroupTreasuryController.php:753, :761, :775, :788 | "…sequential nonce order", "needs @needed more signature(s)… executed", "Sign Transaction", "Execute Transaction" | P6 | "Waiting for the earlier payment to go through first", "Needs 1 more organizer to approve", "Approve payment", "Send payment" |
| U19 | safe-deployment.js:387, :395; transaction-manager.js:491, :499; safe-configuration-manager.js:394, :402 | Browser `alert()` for success and errors | P3 (inline alert near the action; success alert + result); P5 (one live region) | Inline alert component in the page + one `aria-live="polite"` region; `role="alert"` once for blocking errors |
| U20 | every JS file (0 `Drupal.t()` calls) | English-only hard-coded strings | P6 / i18n | Wrap all strings in `Drupal.t()`; pass registry names through `drupalSettings` |
| U21 | safe-deployment.js:76, :212; transaction-manager.js:63, :186; safe-configuration-manager.js:220; treasury-deployment.js:35 | "Please install MetaMask or another Web3 wallet" | P6 (wallet jargon); WaaP path (Phase 19) | "To approve this, sign in with your account first." (copy to be aligned with Phase 19's WaaP wording) |
| U22 | safe-sdk-manager.js:22, :149; treasury-deployment.js:53-54; safe-configuration-manager.js:55, 86, 117, 147, 227; transaction-manager.js:72, 194; safe-deployment.js:87, 219 | "Please switch to Sepolia testnet in your wallet"; hard-coded `11155111` | P6 (testnet, Sepolia); CHAIN-04 | Chain from `drupalSettings`; copy: "Your wallet is on a different network. Switch it to ‹registry label› and try again." (organizer-only wording; members never deploy) |
| U23 | safe-deployment.js:209; treasury-deployment.js:29, 84, 91 | "Waiting for MetaMask signature...", "Please check your wallet" | P6 (signature); P3 receipt panel | Receipt panel state 1 "Waiting for your approval" |
| U24 | SafeAccountCreateForm.php:145-164; TreasuryCreateForm.php:132-151; safe-deployment.js:425-448 | Steps "Saving Safe configuration...", "Waiting for transaction signature...", "Waiting for blockchain confirmation...", "Deployment complete!"; icons as `✅ ⏳ ❌` via `textContent` | P3 known-steps loading + receipt panel; P4 icons; P5 live region | Four-state receipt panel ("Waiting for your approval", "Sending", "Waiting for confirmation" + time estimate, "Done" + "See the public record on ‹explorer›" + Short ID); sprite icons `aria-hidden`; one polite live region announcing step changes |
| U25 | safe-deployment.js:248-253, :277; treasury-deployment.js:107-112, :168 | "View on Etherscan" `target="_blank"`, "(Est. 30 seconds)" | P5 (same tab, explorer named from registry, "(opens another site)"); CHAIN-04 | Registry explorer name/URL template; same tab |
| U26 | safe-deployment.js:120, :289; transaction-manager.js (error paths); safe-configuration-manager.js:239, :293 | "Deployment failed: ${error.message}" (raw SDK/wallet messages), "Not enough signatures: 1/2", "HTTP error! status: 500" | P3 "Error (we don't know why)": no system words or codes | Map known cases (user rejected → "You didn't approve it in your wallet. Nothing changed."; wrong chain; insufficient funds for the organizer's own gas: "Your wallet doesn't have enough test ETH to send this." — organizer-only, D-03) else "Something went wrong on our side." + named retry; log the raw error to the console only |
| U27 | safe-deployment.js:112; transaction-manager.js:269 | "Safe deployed successfully at address: 0x…", "Transaction executed successfully! Tx: 0x12ab…" | P6; P3 success | "The group fund is ready." / "Payment sent." + Short ID with copy + explorer link |
| U28 | safe-deployment.js:65, :123; transaction-manager.js:57, :180 | Button text swaps to "Deploying..." / "Signing..." / "Executing..." with no spinner semantics | P3 primary action rule | Disabled while in flight with spinner + "Setting up…" / "Approving…" / "Sending…"; restore on error; focus to the alert |
| U29 | safe-deployment.js:448; treasury-deployment.js:112, :168 | `detailsEl.innerHTML = details` with interpolated tx hash / address | Security (DOM injection if a value were ever untrusted) | Build nodes with `textContent` and `createElement('a')` |
| U30 | SafeAccountController.php:891; SafeAccountManageForm.php:862; GroupTreasuryController.php:420, :649 | Amounts via `(float)… / 1e18`, `number_format` | P6 amounts; CHAIN-01 | `TokenAmount` formatter |
| U31 | SafeAccountController.php:197, :223; GroupTreasuryController.php:124, :550 | "You do not have any Safe Smart Accounts yet.", "This group does not have a treasury Safe account yet.", "No transactions yet" | P3 empty state (heading, sentence, next-step action) | Empty states per § Treasury screen 9; "No payments yet. When an organizer proposes one, it shows here." |
| U32 | SafeAccountCreateForm.php:101-105; TreasuryCreateForm.php:98-100 | "You already have a Safe Smart Account on the @network network." | P6 | "You already have a shared account. Open it." |
| U33 | SafeAccountFormTrait.php:428; SafeTransactionFormTrait.php:311, :327, :343 | "Invalid Ethereum address: @address", "Value must be a valid non-negative number…", "Transaction data must be valid hex format" | P3 form validation (error summary, `aria-invalid`, `aria-describedby`); P6 no blame | Error summary "Fix these to continue" with links; per-field messages ("This isn't an account ID. It starts with 0x and has 42 characters.") |
| U34 | SafeAccountFormTrait.php:192, :215; SafeAccountManageForm.php:231, :293, :308 | "Remove" (alone), "Add another signer", "Add another signer field" | P6 buttons name their object; P5 icon-only names | "Remove ‹name›", "Add another organizer" |
| U35 | SafeAccountManageForm.php:386, :393 | "Save Configuration", "Deploy Safe" | P6 | "Save approval settings", "Finish setting up the group fund" |
| U36 | group_treasury.links.task.yml:10-32 | Child tabs "Propose Transaction", "Create Treasury", "Reconnect Treasury", "Transaction Details" (hidden by preprocess) | P6 | Rename titles: "Propose a payment", "Set up group fund", "Change linked account", "Payment details" |
| U37 | TreasuryWizardStepForm.php:34-67 | "The group type requires deployment of a Safe Smart Account treasury.", "Skip (add treasury later)", "Deploy Treasury & Complete" | P6 | "Set up the group fund now, or later from the group's page." / "Set up group fund" / "Do this later" |
| U38 | SafeAccountController.php:439-570 | "Admin (Signer)", "Proposers: @count members", "Your Role:" | P6 | "Organizer (approves payments)", "Members who can propose payments" |
| U39 | treasury and Safe pages (no banner today) | No Test network banner | P3 Test network | Banner from registry `is_testnet` on every money screen, including create and propose |
| U40 | js/*.js (both modules), SafeAccountCreateForm.php, TreasuryCreateForm.php (the files grepped) | No `aria-` or `role=` attributes, no error summary, no focus management found in those files | P5 | Form API `#description` wires `aria-describedby`; add an error summary; after AJAX/JS steps move focus to the alert or result heading |

**Front-end framework need:** none found. Every fix above is Form API, Twig, and Drupal behaviors with vanilla DOM (D-01c). No open question raised.

## Code Examples

### Two-network Kernel test (criterion 6)
```php
// Same SafeReader, two registry entries, canned responses; asserts URL routing and identical decode.
$history = [];
$stack = HandlerStack::create(new MockHandler([
  rpc('0xaa36a7'), rpc(OWNERS_SEPOLIA), rpc(THRESHOLD_1),      // ethereum_sepolia
  rpc('0x14a34'),  rpc(OWNERS_BASE),    rpc(THRESHOLD_2),      // base_sepolia
]));
$stack->push(Middleware::history($history));
$this->container->set('http_client', new Client(['handler' => $stack]));
$a = $reader->read($registry->load('ethereum_sepolia'), '0x73509489f0939efda59f4879255ecb160337ee87');
$b = $reader->read($registry->load('base_sepolia'), '0x821abd6a11026dd92e19de6147829e9257e7de5a');
$this->assertSame(1, $a->threshold); $this->assertSame(2, $b->threshold);
$this->assertSame('base-sepolia-testnet.api.pocket.network', $history[3]['request']->getUri()->getHost());
```
(Fixture hex strings are the real responses in § Verified chain facts; put them in `tests/fixtures/rpc/`. The Safe addresses are allowed in `tests/`.)

### Failure is never zero
```php
$mock = new MockHandler([new ConnectException('timeout', new Request('POST', 'x'))]);
// … render treasury with a stored snapshot read 3 hours ago
$this->assertStringContainsString("Couldn't read this right now", $html);
$this->assertStringContainsString('Last known: 0.52 ETH', $html);
$this->assertDoesNotMatchRegularExpression('/>\s*0(\.0+)?\s*ETH/', $html);
```

## State of the Art

| Old Approach | Current Approach | When Changed | Impact |
|--------------|------------------|--------------|--------|
| v3.0 research: protocol-kit ^7.2, api-kit ^4.2, types-kit ^3.1 | protocol-kit **8.0.11**, api-kit 5.0.4, relay-kit 6.1.5, types-kit 4.0.1 | by 2026-10-28 | Server side needs none of them. The bundle (≥ v5 era, viem-based) keeps working. A bump is **optional**: it touches `package.json`, `scripts/sync-libraries.js` (entry exports `Safe`, `EthSafeSignature`) and a rebuild. Whether `Safe.init({provider, signer, safeAddress | predictedSafe})` is unchanged in v8 is [ASSUMED]; check the v8 migration notes before bumping |
| Safe Tx Service per-network hosts | `api.safe.global/tx-service/<shortName>`, API key for sustained use | 2025 | Don't depend on it (`safe_service_url` dead) |
| Safe contracts 1.3.0/1.4.1 | 1.5.0 exists on Sepolia; Safe{Wallet} defaults to 1.4.1 (`NEXT_PUBLIC_SAFE_VERSION`, "defaults to 1.4.1") [CITED: safe-wallet-monorepo apps/web/README.md] | 2025–26 | Reads verified on all three |
| `rpc.sepolia.org` | Pocket / publicnode / sepolia.base.org | — | Module default is dead today |
| brick/math 0.17 | 1.0.0 stable | 2026-09-12 | `^0.17 \|\| ^1.0` |

**Deprecated/outdated:** `@safe-global/safe-core-sdk-types` (renamed to types-kit); `safe_service_url`, `api.*`, `blockchain.*`, `monitoring.*` settings keys; the `hardhat` network entry (a local fork; a site that wants it adds a registry entry).

## Assumptions Log

| # | Claim | Section | Risk if Wrong |
|---|-------|---------|---------------|
| A1 | settings.php `$config` overrides apply to config entities loaded through storage | Registry | Per-instance RPC override wouldn't work; Kernel test catches it |
| A2 | Shipping the same config id from two modules causes PreExistingConfigException | Registry | Low; the design avoids it anyway |
| A3 | protocol-kit picks contract addresses by the wallet's chain id, so the kept JS deploys on Base Sepolia once the chain check is data-driven | Registry / JS | The Base Sepolia live check fails; may need `contractNetworks` from the registry slots |
| A4 | Etherscan/Basescan URL patterns `/address/{a}`, `/tx/{h}` | Registry defaults | Wrong link; Blockscout (verified 200) is the recommended default |
| A5 | `Safe.init` signature unchanged in protocol-kit v8 | State of the Art | Only matters if the optional bump is taken |
| A6 | ExecutionSuccess/ExecutionFailure topic check for execute receipts | Pattern 6 | Optional; derive the topics by keccak in a test first |
| A7 | Guzzle/Drupal default timeout values | Anti-patterns | None if timeouts are set explicitly (recommended) |
| A8 | Registry schema key names (new) | Registry | Planner may rename; later phases read them |
| A9 | Caching numbers (60 s fresh, 15 s min interval, flood 6/60 s) | Pattern 4 | Tuning only |

## Open Questions

1. **Production reach.** Phase 21 code runs only on local DDEV until Tom approves the drupal.org push (D-10) and the lock moves off `f5593a6`. The root `require` for brick/math can land in fresh3 now. Recommendation: say so in the phase summary; no action.
2. **`/configuration/create-transaction` has no route.** Which UI calls `safe-configuration-manager.js:183` today (manage form "Save Configuration")? Recommendation: the planner checks in the browser during the first happy-path run; route it (a thin controller over `SafeTransactionService::createTransaction` with the chain nonce) or remove the JS call. Escalate to the orchestrator if it widens scope.
3. **Fate of `SafeApiService`.** Recommendation: delete it (its only live consumer is replaced). It is a public service name in a 0.1.0 module with no other users.
4. **a11y fixtures for error/last-known states** need deterministic RPC on the live dev site. Recommendation: a test-only module `safe_smart_accounts_rpc_fixture` (under `tests/modules/`) that decorates the RPC client with canned responses selected by a State key, enabled only on local DDEV for the Playwright run; or seed a snapshot through `drush php:script` and point the entry's RPC at an unreachable `http://127.0.0.1:9` via a temporary override. The planner picks one.
5. **Approver names for SIWE-linked users** depend on Phase 19's address storage, which is in flight. Compare lowercase; revisit after 19 closes.

## Environment Availability

| Dependency | Required By | Available | Version | Fallback |
|------------|------------|-----------|---------|----------|
| fresh3 DDEV (web, db, solr, qdrant) | Kernel tests (db), a11y run, live check | ✓ running | DDEV web nginx-fpm PHP 8.3 | — (don't start another stack) |
| `scripts/run-phpunit.sh` | All PHPUnit | ✓ | ran `localnodes_web3` SmokeTest: `OK (1 test, 1 assertion)` | `repos/run-phpunit.sh` (same shape) |
| PHPUnit | tests | ✓ | 9.6.34 (lock) | — |
| brick/math | runtime | ✓ dev / ✗ prod image | 0.17.2 | move to `require` |
| Playwright + Chrome | axe | ✓ (Phase 22 harness, channel chrome) | 1.63.0 / axe 4.13.0 | — |
| Public RPCs | live check only | ✓ Pocket + publicnode both networks | — | each other |
| Host PHP | — | ✗ broken (dyld libaspell) | — | run PHP in the DDEV web container (`docker exec -i -w /var/www/html ddev-fresh3-web php`) |
| Faucet test ETH + Safe{Wallet} | D-08 human action | human | — | — |

**Missing with no fallback:** none. **Missing with fallback:** host PHP (use the container).

## Validation Architecture

### Test Framework
| Property | Value |
|----------|-------|
| Framework | PHPUnit 9.6.34 (Drupal core-dev ^10.6) + Playwright 1.63 / @axe-core/playwright 4.13 |
| Config file | `html/core/phpunit.xml` (falls back to `.dist`), `tests/a11y/playwright.config.ts` |
| Quick run command | `bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests/src/Unit` |
| Full suite command | `bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests && bash scripts/run-phpunit.sh repos/group_treasury/tests && bash scripts/ci/check-web3-gates.sh && npx playwright test -c tests/a11y/playwright.config.ts` |

### Phase Requirements → Test Map
| Req / criterion | Behavior | Test Type | Automated Command | File Exists? |
|--------|----------|-----------|-------------------|-------------|
| CHAIN-01 / SC1 | JSON-RPC result, remote error, transport error, malformed, chain mismatch, URL fallback | unit | `bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests/src/Unit/Rpc/EthRpcClientTest.php` | ❌ Wave 0 |
| CHAIN-01 / SC1 | ABI words/uint/address/array/string, `"0x"` → NotAContract, dirty word refused | unit | `…/tests/src/Unit/Abi/AbiDecoderTest.php` | ❌ |
| CHAIN-01 / SC1 | TokenAmount: 2^256-1, 0.52 ETH, 1234.5 USDC, 1 wei → "< 0.000001" | unit | `…/tests/src/Unit/Value/TokenAmountTest.php` | ❌ |
| CHAIN-01 | EIP-55 checksum vectors (incl. the two Base owners above) | unit | `…/tests/src/Unit/Value/AddressTest.php` | ❌ |
| CHAIN-01 | Receipt verification: null → pending, 0x0 → failed, 0x1 + ProxyCreation v1.4.1 topic / v1.3.0 data → confirmed; 4337 `to` accepted | kernel | `…/tests/src/Kernel/ReceiptVerifierTest.php` | ❌ |
| CHAIN-01 / SC1 | RPC failure renders "Couldn't read this right now" + last known, never "0 ETH" | kernel | `bash scripts/run-phpunit.sh repos/group_treasury/tests/src/Kernel/TreasuryReadStateTest.php` | ❌ |
| CHAIN-02 / SC2 | Link form validation order (format, checksum, no code, revert, threshold), creates SafeAccount + SafeConfiguration + relationship, permission `manage group_treasury` | kernel (form submit) | `…/group_treasury/tests/src/Kernel/TreasuryLinkFormTest.php` | ❌ |
| CHAIN-02 | Next nonce = max(chain, local+1) | kernel | `…/safe_smart_accounts/tests/src/Kernel/NextNonceTest.php` | ❌ |
| CHAIN-02 | Kept endpoints' contract (JSON keys, CSRF, status codes) unchanged | kernel | `…/safe_smart_accounts/tests/src/Kernel/HappyPathEndpointsTest.php` | ❌ |
| CHAIN-03 / SC3 | Native + registry token balances, on-chain decimals, Updated stamp, refresh invalidates + flood refusal | kernel | `…/group_treasury/tests/src/Kernel/TreasuryBalancesTest.php`, `TreasuryRefreshTest.php` | ❌ |
| CHAIN-04 / SC6 | Registry entity CRUD, id ≤ 20, settings.php override applies, `allowed_values_function` | kernel | `…/safe_smart_accounts/tests/src/Kernel/NetworkRegistryTest.php` | ❌ |
| CHAIN-04 / SC6 | Same reader on ethereum_sepolia and base_sepolia (URL routing + decode) | kernel | `…/safe_smart_accounts/tests/src/Kernel/TwoNetworkReadTest.php` | ❌ |
| SC4 / SC6 | Gates: mocks, literals, hostnames; planted-violation proof | unit + shell | `bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests/src/Unit/Guard` ; `… repos/group_treasury/tests/src/Unit/Guard` ; `bash scripts/ci/check-web3-gates.sh` | ❌ |
| SC4 | Default registry entries install with localnodes_web3 | kernel | `bash scripts/run-phpunit.sh html/modules/custom/localnodes_platform/modules/localnodes_web3/tests/src/Kernel/DefaultNetworksTest.php` | ❌ |
| SC7 | axe zero serious/critical: treasury empty (member, organizer), filled, error + last known, refresh refused, link form empty/error, create/propose screens | e2e | `npx playwright test -c tests/a11y/playwright.config.ts treasury.spec.ts` | ❌ (add to STEWARD_SPECS/MEMBER_SPECS; make `helpers/axe.ts` RESULTS_DIR configurable, it's hard-coded to the Phase 22 folder) |
| SC7 | Keyboard + VoiceOver pass; unaided tester reads a balance and its time | manual | `21-A11Y-MANUAL.md`, `21-WALKTHROUGH.md` (Phase 22's 22-30 pattern) | ❌ |
| SC2/SC3 live | Tom's Safes (D-08) on both networks show real owners/threshold/balances; happy path create→deploy→propose→sign→execute | manual checkpoint | recorded in `21-LIVE-CHECK.md` | ❌ |
| SC5 | Safe package versions re-checked | doc | this file § Standard Stack | ✅ |

### Sampling Rate
- **Per task commit:** the task's own test file via `bash scripts/run-phpunit.sh <file>`.
- **Per wave merge:** both module `tests/` dirs + `scripts/ci/check-web3-gates.sh`.
- **Phase gate:** full suite green, gate planted-violation log saved, axe JSON in the phase folder, manual logs, live check.

### Wave 0 Gaps
- [ ] `repos/safe_smart_accounts/tests/` (does not exist), `repos/group_treasury/tests/` (does not exist)
- [ ] `tests/fixtures/rpc/*.json` from the captured responses
- [ ] `tests/a11y/helpers/axe.ts`: results-dir parameter (env `LN_A11Y_RESULTS_DIR` or an option)
- [ ] `tests/a11y/seed.php` extension or `seed-treasury.php` (link a Safe to "A11y Garden", seed a snapshot)
- [ ] `scripts/ci/check-web3-gates.sh` + `.github/workflows/web3-gates.yml`

## Security Domain

### Applicable ASVS Categories
| ASVS Category | Applies | Standard Control |
|---------------|---------|-----------------|
| V2 Authentication | no (siwe_login, Phase 19) | — |
| V3 Session Management | no | — |
| V4 Access Control | yes | Group permissions `view group_treasury` / `manage group_treasury` via `group_permission.checker`; registry admin `administer safe smart accounts` (restrict access) |
| V5 Input Validation | yes | Address regex + EIP-55; strict ABI decoding; length caps on on-chain strings; brick/math parse |
| V6 Cryptography | yes (hashing only) | kornrunner/keccak; no keys in PHP |
| V11 Business logic / DoS | yes | flood + per-Safe min interval + TTL; bounded timeouts |
| V12 SSRF (files/resources) | yes | RPC URLs are admin config only; stewards supply addresses, never URLs; `allow_redirects=false`; https-only validation on the registry form |

### Known Threat Patterns
| Pattern | STRIDE | Standard Mitigation |
|---------|--------|---------------------|
| SSRF via RPC URL | Tampering / Info disclosure | Only `administer safe smart accounts` edits `rpc_urls`; validate `https://` (allow `http://` only for localhost dev with a warning); no redirects; log host only |
| Malicious or wrong RPC answers (fake balance, fake owners) | Spoofing | `eth_chainId` check per entry; strict decoding; multiple RPC URLs; values labelled with their read time. A lying RPC is accepted risk (no consensus check): document it |
| Silent zero on failure | Repudiation / integrity | Typed exceptions; last-known UI; tests |
| XSS from on-chain strings (`symbol()`, `VERSION()`) | Tampering | Twig autoescape / `#plain_text`; strip control chars; cap 32 chars; fall back to the registry label |
| Wrong-address link (typo, phishing paste) | Spoofing | EIP-55 refusal on bad mixed case; `getCode` + `getOwners` check; show owners for confirmation before saving |
| Refresh hammering → RPC ban (2,000 req/IP/min on Pocket) | DoS | flood 6/60 s per user, 15 s per Safe, 60 s TTL, batch requests |
| Client-claimed deploy/execute results | Spoofing | ReceiptVerifier (Pattern 6) |
| DelegateCall exposed to members | Elevation of privilege | Force `operation=0` on member forms (U11) |
| DOM injection in the JS step details | Tampering | `textContent` / createElement (U29) |
| Stored Safe signatures unverified | Tampering | Accepted risk, D-17, unchanged |
| Mocks reintroduced | Integrity | Module guard tests + fresh3 gate, proven by planted violations |

## Sources

### Primary (HIGH confidence)
- Live JSON-RPC calls this session to `eth-sepolia-testnet.api.pocket.network`, `base-sepolia-testnet.api.pocket.network`, `ethereum-sepolia-rpc.publicnode.com`, `base-sepolia-rpc.publicnode.com`, `sepolia.base.org` (chainId, eth_call, getCode, getStorageAt, getBalance, getLogs, receipts, batch)
- Repo source read this session: safe_smart_accounts (services, entities, forms, controllers, routing, schema, settings, JS, bundle map), group_treasury (controller, services, forms, permissions, install, module, JS), localnodes_web3.install, settings.php, composer.json/lock, docker/Dockerfile, tests/a11y/*, scripts/run-phpunit.sh, siwe_login (read-only: EthereumUserManager, .gitlab-ci.yml)
- Vendor source: brick/math 0.17.2 BigInteger/BigDecimal, Guzzle MockHandler, Drupal core.services.yml, FloodInterface, KeyValueStoreInterface, options schema
- npm registry (`npm view`) for Safe packages, 2026-11-05

### Secondary (MEDIUM confidence)
- https://github.com/brick/math/blob/main/CHANGELOG.md (0.17 → 1.0.0)
- https://developers.circle.com/stablecoins/usdc-contract-addresses (test USDC)
- https://docs.pocket.network/developers/supported-chains/ and https://api.pocket.network/docs (slugs, limits, error mapping)
- https://docs.safe.global/core-api/api-authentication (Tx Service keys)
- https://app.safe.global/new-safe/create?chain=basesep ; https://github.com/safe-global/safe-wallet-monorepo/blob/dev/apps/web/README.md

### Tertiary (LOW confidence)
- https://www.chaincatcher.com/en/article/2171140 (Safe{Wallet} restored Base Sepolia, 2025-03-06)
- Third-party Safe keyless rate figures (not relied on)

## Metadata

**Confidence breakdown:**
- Standard stack: HIGH. Versions from lock/npm, APIs from vendor source.
- Chain behaviour: HIGH. Live calls on both networks and three Safe versions.
- Code map / mock reach: HIGH. Every caller grepped and read.
- Architecture (registry, caching, refresh): MEDIUM. Sound Drupal patterns, but the specifics are recommendations.
- UX audit: HIGH for findings (literal strings), MEDIUM for the proposed copy (Tom reviews it in the visual preview).

**Research date:** 2026-11-05
**Valid until:** 2026-12-05 (RPC endpoints and Safe packages move; re-probe RPCs at execution)
