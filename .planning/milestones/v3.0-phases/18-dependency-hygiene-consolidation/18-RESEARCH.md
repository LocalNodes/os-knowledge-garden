# Phase 18: Dependency Hygiene & Consolidation - Research

**Researched:** 2026-05-31 (re-verified end-to-end against live files; supersedes the prior draft)
**Domain:** Composer dependency resolution, Drupal contrib sourcing, PHP elliptic-curve crypto (ext-gmp vs ext-bcmath), test-harness bootstrap (PHPUnit + vitest)
**Confidence:** HIGH (every claim grounded in a direct file read / command output; external versions verified against Packagist 2026-05-31; `composer validate` run live)

## Summary

Phase 18 is a **mechanical, foundational cleanup with no new feature code**. The four web3 modules (`siwe_login`, `safe_smart_accounts`, `group_treasury`, and `social_group_treasury` which is a *submodule of* `group_treasury`) are pulled from **drupal.org as composer contrib** into `html/modules/contrib/` (gitignored, composer-managed). A thin git-tracked wrapper module `localnodes_web3` only declares them as Drupal dependencies and sets RPC defaults. The four DEPS requirements decompose into independent, surgical edits to `composer.json` + a **lock regeneration** (the keystone) + harness scaffolding.

The single root cause behind most symptoms is a **stale `composer.lock`**: `composer validate` reports live *"The lock file is not up to date with the latest changes in composer.json."* This content-hash mismatch is exactly what defeated the previous clean `config.platform` attempt (documented in `.claude/hooks/README.md` L60-64). **Regenerate the lock first; it gates DEPS-02, DEPS-03, and DEPS-04.**

Three findings correct the prior draft and are load-bearing for planning:
- **The siwe-login patch is NOT vestigial — it is applied and working.** `vendor/composer/installed.json` records `patches_applied: { "Remove web3p/web3.php dependency…" }` (L7589). The `replace: {"web3p/web3.php": "*"}` directive means web3p is **never installed in `vendor/`** (confirmed: `vendor/web3p/` does not exist). The patch strips `web3p/web3.php: ^0.3.2` from the *installed* `siwe_login/composer.json` so the tree resolves. DEPS-02 removes this whole apparatus (replace + patch + patch file). The driver was real: `psr/http-message` resolves to **2.0** in the tree (web3p needs `^1`), conflicting with `league/oauth2-server`.
- **`brick/math` latest is `0.17.2`** (php `^8.2`, **zero ext requirement**) — not `0.13.x`. Use `^0.17`. It needs neither gmp nor bcmath (pure-PHP fallback), which is the cleanest gmp-free posture for the Phase 20 `EthRpcClient`.
- **The ext-gmp fix is "relax the metadata + rely on bcmath," NOT "compile gmp into the DDEV image."** DDEV's webimage **ships `bcmath` by default but not `gmp`** (DDEV issue #7603 confirms gmp is opt-in). `simplito/elliptic-php` declares `ext-gmp:*` but its runtime (`bn-php` → `bigint-wrapper-php`) **auto-selects bcmath when gmp is absent** — so SIWE secp256k1 verification *already runs on bcmath in DDEV today*. Only the install-time *platform check* trips. The milestone-level `STACK.md` and `PITFALLS.md` (Pitfall 20) both prescribe: ship `ext-bcmath`, relax elliptic-php's `ext-gmp` at source, do **not** install gmp.

**Primary recommendation:** Four surgical, independently-verifiable edits. **(1)** Drop the web3p apparatus (replace + patch entry + patch file). **(2)** Relax the `ext-gmp` platform check at source (`config.platform.ext-gmp` shim and/or composer patch moving elliptic-php `require → suggest`) and remove every `--ignore-platform-req` call site. **(3)** Add `require-dev` with `drupal/core-dev:^10.6` (keeps PHPUnit at 9.x to match core 10.6.3) + `brick/math:^0.17`. **(4)** Scaffold one git-tracked PHPUnit smoke test and one vitest smoke test. **Regenerate `composer.lock` as the first task** — it unblocks the platform fix and the patch deletion. **Two real decisions need the planner's ruling: D1 (ext-gmp mechanism) and D2 (ENS-now vs ENS-deferred-to-Phase-21).**

---

<user_constraints>
## User Constraints

**No CONTEXT.md exists for this phase** (no `/gsd:discuss-phase` was run; `has_context: false`). Constraints are derived from `CLAUDE.md` (project-level, binding) and the v3.0 roadmap decisions in `.planning/workstreams/v4/STATE.md`.

### Locked Decisions (from CLAUDE.md — binding project philosophy)

- **This is a distribution, not a live site.** No real production sites exist; every instance is throwaway. Dependency changes are validated by **fresh `composer install` + fresh `site:install`**, NOT migrations.
- **Do NOT use `hook_update_N()`** for config changes. (Largely N/A this phase — dependency edits, not config.)
- **Do NOT run `drush deploy` / `config:import` (cim).** There is no `config/sync`.
- **Do NOT add `drush config:set` hacks to `docker/entrypoint.sh`.** Config belongs in module `config/install` + `hook_install()`.
- **Web3 is opt-in** via `WEB3_ENABLED=true` (default off); the four modules live under the `localnodes_web3` wrapper; the entrypoint runs `drush en localnodes_web3` only when the flag is set (entrypoint.sh L84-86).
- **RPC default:** Pocket Network keyless public portal; override per-instance with `ETHEREUM_PROVIDER_URL`.

### Locked Decisions (from STATE.md — v3.0 roadmap-level)

- **Modules are owned upstream by us (drupal.org)** — *"the patch tax is self-inflicted; fixes land at source."* This is the spine of DEPS-01/DEPS-02.
- The shared on-chain read path (`EthRpcClient` + `brick/math`) lives in `siwe_login` and is built in **Phase 20**. Phase 18 only *adds* `brick/math` to the tree; it builds no client.
- Mock-mode is deleted from the runtime in later phases (23); not a Phase 18 concern.

### Claude's Discretion (this phase)

- Exact mechanism for the ext-gmp fix (see **Decision D1**).
- Whether to fully rebuild ENS removal vs. delete-the-dependency-and-defer (see **Decision D2** — recommend **defer to Phase 21**).
- Smoke-test shape and rooting for PHPUnit/vitest (see **Validation Architecture**).

### Deferred Ideas (OUT OF SCOPE for Phase 18)

- Building `EthRpcClient` (Phase 20), verified ENS reverse-resolution (Phase 21), the SIWE nonce-replay fix (Phase 19), treasury balances (Phase 22), Safe reads/creation (Phases 23-24), UI polish (Phase 25). Phase 18 only makes the tree **resolvable and testable**.
- Upgrading `@safe-global/protocol-kit` from `^5` to `^7` (STACK.md flags this for Phase 23, not 18).
</user_constraints>

---

<phase_requirements>
## Phase Requirements

| ID | Description | Research Support |
|----|-------------|-----------------|
| **DEPS-01** | Each web3 module has ONE canonical source; local fixes landed upstream on drupal.org | In *this* repo the four modules are composer-managed contrib (gitignored) — exactly one physical copy each, no in-repo drift. The **real drift source is a SEPARATE repo**: `~/Code/os-sandbox/open-social-coolify` tracks full git-subtree copies of all four (36 tracked files in `siwe_login` alone; `EnsResolver.php` currently IDENTICAL but free to diverge). Canonical source = **drupal.org**; both repos must consume from there, and the sandbox subtrees retired. "Local fixes to land upstream" = the siwe-login patch (which strips web3p) + the `replace` hack. See "Module Inventory & DEPS-01." |
| **DEPS-02** | Remove `web3p/web3.php` from siwe_login; delete the `replace:` hack and the siwe-login patch | `replace` at composer.json **L28-30**; patch entry at **L100-102**; patch file `patches/siwe-login-remove-web3php-dependency.patch` (351 B). Patch is **applied** (installed.json L7589). Only consumer of `Web3\` is `EnsResolver.php` (L5-6), instantiated once at `SiweMessageValidator.php:314`, reached **only when `enable_ens_validation` is TRUE** — and that key is **absent from config/install defaults**, so it is OFF in the shipped distribution. See "DEPS-02: web3p Removal." |
| **DEPS-03** | Install with NO `--ignore-platform-req`; relax ext-gmp at source, ship ext-bcmath; lock regenerated & in sync | `elliptic-php` declares `ext-gmp:*` (lock L13205) but runs on **bcmath** via `bn-php`/`bigint-wrapper-php` (verified in source). DDEV ships bcmath, lacks gmp → only the install-time check trips. Prod Dockerfile already compiles gmp and installs with NO flag (L33). Flag currently at **3 call sites** (install.sh L84, worktree hook L154; README documents it). `composer validate` confirms the lock is stale. See **Decision D1** + "DEPS-03." |
| **DEPS-04** | Add `brick/math`; pin `drupal/core-dev:^10.6`; PHPUnit + vitest run green | **No `require-dev` block exists.** No `drupal/core-dev`, no `phpunit/phpunit`, no `brick/math` in lock; no root `package.json`/`vitest.config.*`; no `tests/` dir in any web3 module. Core is **10.6.3** shipping `phpunit/phpunit: ^9.6`; `^10.6` pins core-dev to the PHPUnit-9 line. `brick/math` latest **0.17.2** (php ^8.2, no ext). `html/core/phpunit.xml.dist` exists; no `phpunit.xml`. v2.0 sibling already runs `vitest@^3.2.4`. See "DEPS-04: Test Harness." |
</phase_requirements>

---

## Current-State Facts (verified by file read / command output)

### composer.json (project root) — exact relevant blocks WITH line numbers

**`require` (L8-27):**
```json
"require": {
    "goalgorilla/open_social": "~13.0.0",
    "php": "^8.3",
    "monolog/monolog": "^2.3.5",
    "drush/drush": "^13.7",
    "drupal/ai": "dev-1.3.x",
    "drupal/ai_agents": "dev-1.3.x",
    "drupal/key": "^1.19",
    "drupal/ai_usage_limits": "dev-1.0.x",
    "drupal/ai_file_to_text": "^1.0",
    "drupal/search_api": "^1.40",
    "drupal/gemini_provider": "1.x-dev",
    "league/commonmark": "^2.8",
    "drupal/ai_vdb_provider_qdrant": "1.0.x-dev",
    "drupal/siwe_login": "^1.0",
    "drupal/safe_smart_accounts": "^1.0",
    "drupal/group_treasury": "^1.0",
    "kornrunner/keccak": "^1.0",
    "simplito/elliptic-php": "^1.0"
}
```
- `social_group_treasury` is **not** a separate require — it ships inside `group_treasury` as a submodule.
- `kornrunner/keccak` + `simplito/elliptic-php` pinned at the project root (belt-and-suspenders; siwe_login also requires them).
- **No `web3p/web3.php` in require. No `brick/math`. No `require-dev` block at all** (top-level keys: name, description, type, license, minimum-stability, prefer-stable, require, replace, repositories, extra, config).
- `minimum-stability: dev`, `prefer-stable: true` (L6-7) — important: `^1.0` on safe/group resolves to **dev branches** (see lock below).

**`replace` (L28-30) — DEPS-02 deletes this ENTIRE block:**
```json
"replace": {
    "web3p/web3.php": "*"
}
```

**`extra.enable-patching` (L76):** `true` — **must stay** (8 other patches depend on it).

**`extra.patches` siwe-login entry (L100-102) — DEPS-02 deletes this entry (the only key under `drupal/siwe_login`, so remove the package key too):**
```json
"drupal/siwe_login": {
    "Remove web3p/web3.php dependency (conflicts with psr/http-message ^2.0 from league/oauth2-server)": "patches/siwe-login-remove-web3php-dependency.patch"
}
```

**`config.allow-plugins` (L106-113):** `composer/installers`, `cweagans/composer-patches`, `drupal/core-composer-scaffold`, `oomphinc/composer-installers-extender`, `php-http/discovery`, `zaporylie/composer-drupal-optimizations`. **Adding `drupal/core-dev` will pull `phpstan/extension-installer` + `dealerdirect/phpcodesniffer-composer-installer` plugins** — pre-add them here in the same change so non-interactive installs (prod Dockerfile uses `--no-interaction`, though it's `--no-dev`) don't prompt.

**Minor cleanup (free win):** `"license": "GPL-2.0+"` (L5) is a deprecated SPDX id; `composer validate` warns to use `GPL-2.0-or-later`. Optional.

### The patch file — `patches/siwe-login-remove-web3php-dependency.patch` (351 B, verbatim)

```diff
diff --git a/composer.json b/composer.json
index 1234567..abcdefg 100644
--- a/composer.json
+++ b/composer.json
@@ -7,8 +7,7 @@
     "require": {
         "kornrunner/keccak": "^1.0",
-        "simplito/elliptic-php": "^1.0",
-        "web3p/web3.php": "^0.3.2"
+        "simplito/elliptic-php": "^1.0"
     },
     "autoload": {
         "psr-4": {
```
**This patch is ACTIVE, not vestigial.** It removes `web3p/web3.php: ^0.3.2` from the *upstream* `siwe_login/composer.json`. Proof it applies and is recorded:
- `vendor/composer/installed.json` L7589 lists it under `patches_applied` for `drupal/siwe_login`.
- The *installed* `html/modules/contrib/siwe_login/composer.json` shows only `kornrunner/keccak` + `simplito/elliptic-php` in `require` (web3p already stripped by the patch).
- `vendor/web3p/` **does not exist** (the `replace` directive makes composer treat web3p as provided-by-root → never downloaded).
- No `.rej` file for siwe (the only `.rej` files are for unrelated `search_api`/`redirect` patches).

### composer.lock — STALE (the keystone problem)

- **`composer validate --no-check-publish` (run live, host composer 2):** `./composer.json is valid, but with a few warnings` → **`# Lock file errors — The lock file is not up to date with the latest changes in composer.json`**. Content-hash: `18ce314107136f3b7b06c9d98de13116`.
- **`.claude/hooks/README.md` L60-64** documents this exactly: a content-hash-mismatched lock makes composer run a lock-compat re-check that **ignores `config.platform`** — *"A 'cleaner' `config.platform.ext-gmp` in composer.json was tried and failed verification."* → **The stale lock is why the clean platform fix failed before. Regenerating the lock is task 1.**
- **siwe_login lock entry (L7169-7219):** `version: 1.0.0-beta4`, and its captured `require` (L7183-7188) still lists `"web3p/web3.php": "^0.3.2"` — this is the **upstream release metadata** snapshot; the patch strips it post-install. Regenerating won't remove this line by itself (it reflects what drupal.org publishes); deleting the `replace`+patch and confirming the published release no longer needs web3p is the DEPS-02 work.
- **No `brick/math`, no `phpunit/phpunit`** anywhere in the lock.
- `psr/http-message` resolves to **2.0** (the conflict that justified the web3p removal).

### Module inventory & DEPS-01

| Module | Physical path (this repo) | Lock-resolved version | Git status here |
|--------|---------------------------|-----------------------|-----------------|
| `siwe_login` | `html/modules/contrib/siwe_login/` | `1.0.0-beta4` (tagged) | gitignored (`.gitignore` L3 `/html/modules/contrib`) |
| `safe_smart_accounts` | `html/modules/contrib/safe_smart_accounts/` | **`dev-1.0.x`** (info.yml says `0.1.0`) | gitignored |
| `group_treasury` | `html/modules/contrib/group_treasury/` | **`dev-1.0.x`** (info.yml says `0.0.1`) | gitignored |
| `social_group_treasury` | `html/modules/contrib/group_treasury/modules/social_group_treasury/` | submodule of `group_treasury` (no own composer.json) | gitignored |
| `localnodes_web3` (wrapper) | `html/modules/custom/localnodes_platform/modules/localnodes_web3/` | local custom (`.info.yml` + `.install`) | **git-tracked** |

**DEPS-01 findings:**
1. **No committed in-repo source drift.** All four modules are composer-managed + gitignored; exactly one physical copy of each. The 4 tracked files under `html/modules/contrib/` are for `ai`/`gemini_provider` (committed patches to *those* modules), not web3.
2. **The actual drift is cross-repo.** `~/Code/os-sandbox/open-social-coolify` (the prototype, confirmed present) tracks full **git-subtree copies** of all four web3 modules in git (36 tracked files in its `siwe_login`). Its `siwe_login/composer.json` require is `{kornrunner/keccak, simplito/elliptic-php}` (already web3p-free) and its `EnsResolver.php` is **byte-identical** to this repo's today — but nothing keeps them in sync. This is the PITFALLS.md Pitfall 20 scenario: *"the same modules exist in multiple copies; fixing a bug in one leaves the others vulnerable."* **DEPS-01's resolution: drupal.org is the single canonical source; both repos consume from drupal.org via composer; retire the sandbox subtree copies.**
3. The `localnodes_web3` wrapper correctly declares the four as Drupal deps (no change needed):
   ```yaml
   dependencies:
     - siwe_login:siwe_login
     - safe_smart_accounts:safe_smart_accounts
     - group_treasury:group_treasury
     - group_treasury:social_group_treasury
   ```
4. **OQ-3 (version constraints):** root `require: "^1.0"` resolves safe/group to `dev-1.0.x` (because `minimum-stability: dev`) and siwe to `1.0.0-beta4`. The `.info.yml` versions (`0.1.0`/`0.0.1`) are pre-1.0; verify after lock regen that the published drupal.org versions still resolve cleanly under `^1.0` (the current lock resolves them via the `1.0.x` dev branch). If a tagged release exists, prefer pinning to it.

### simplito/elliptic-php — the ext-gmp chain (verified at source)

```
drupal/siwe_login (+ root)
  └── simplito/elliptic-php ^1.0   composer.json require: { "ext-gmp": "*", "simplito/bn-php": "~1.1.0" }
        └── simplito/bn-php          require: { "simplito/bigint-wrapper-php": "~1.0.0" }
              └── simplito/bigint-wrapper-php   require: {}   (no ext)
                    lib/BigInteger.php (L5-16):
                      if (!defined("S_MATH_BIGINTEGER_MODE")) {
                          if (extension_loaded("gmp"))          define(..., "gmp");
                          else if (extension_loaded("bcmath"))  define(..., "bcmath");   // ← DDEV path
                          else throw "Neither gmp nor bcmath module is loaded";
                      }
```
- **Verified:** the secp256k1 signature path used by `SiweMessageValidator::verifySignature()` (`new EC('secp256k1')`, L189) **runs on bcmath when gmp is absent.** `ext-gmp:*` is an **over-strict install-time check, not a runtime requirement.**
- **DDEV reality:** the DDEV webimage **ships `bcmath` by default, not `gmp`** (DDEV docs + open issue ddev/ddev#7603 "DDEV should install the php GMP extension by default"). So elliptic-php's runtime already works in DDEV; only `composer install`'s platform gate fails. **Implication: do NOT compile gmp into the DDEV image — relax the metadata instead.** (DDEV not running during research, so `php -m` could not be queried live; bcmath-by-default is HIGH confidence from DDEV docs.)
- Latest `simplito/elliptic-php`: **1.0.12** (Packagist 2026-05-31); currently locked there.

### web3p → ENS coupling (verified)

- **Only consumer:** `html/modules/contrib/siwe_login/src/Service/EnsResolver.php` — `use Web3\Web3; use Web3\Contract;` (L5-6); constructor (L89) `$this->web3 = new Web3($provider_url);`. Does **forward** resolution (ENS name → address) via ENS Registry `resolver(node)` then resolver `addr(node)` `eth_call`s; `namehash()` uses `kornrunner\Keccak` (not web3p).
- **Invocation:** `new EnsResolver(...)` appears exactly once, `SiweMessageValidator.php:314`, inside `validateENS()`, called from `validate()` L138 **only when** `$this->config->get('enable_ens_validation')` is truthy AND a `resources[0]` `ens:` field is present (gate at L133).
- **Default = OFF.** `enable_ens_validation` is **absent** from `config/install/siwe_login.settings.yml` and is not set by `localnodes_web3.install` or `localnodes_platform`. So `config->get('enable_ens_validation')` is NULL/falsy → the ENS path is **unreachable in the shipped distribution**. `web3p` is **never executed at runtime by default** (and since `vendor/web3p/` doesn't exist, instantiating `EnsResolver` would fatal — but nothing does so by default).
- **Guzzle is already present** (`guzzlehttp/guzzle` ships with Drupal core / Open Social; `psr/http-message ^2`). The future ENS-over-JSON-RPC resolver needs no new dependency.
- **Phase boundary:** roadmap puts **verified ENS reverse-then-forward resolution in Phase 21 (ENS-01)**, built on the **Phase 20 `EthRpcClient`**. DEPS-02's parenthetical *"ENS via Guzzle JSON-RPC"* describes the *eventual* replacement, not Phase-18 work. **See Decision D2.**

### Production vs DDEV install reality (the DEPS-03 crux)

- **Production `docker/Dockerfile`** builder stage installs `libgmp-dev` + `docker-php-ext-install -j$(nproc) zip gd gmp` (L18-20), then **`RUN composer install --no-dev --optimize-autoloader --no-interaction --no-scripts`** with **NO `--ignore-platform-req`** (L33). Runtime stage also installs gmp (L52, L64). **Production already installs cleanly** — the gmp check passes because gmp is compiled in. **No Dockerfile change is required for DEPS-03**, but re-verify the build after lock regen.
- **`scripts/install.sh`** (git status: *Modified*, uncommitted). The modification ADDED the flag:
  ```bash
  # L79-83 (added comment) + L84:
  ddev composer install --ignore-platform-req=ext-gmp
  ```
  `git diff` confirms the prior line was `ddev composer install`. **DEPS-03 target: revert to `ddev composer install` (no flag); drop the comment.**
- **`.claude/hooks/ddev-worktree-create.sh` L148-155** also passes the flag:
  ```bash
  ddev composer install --no-interaction --ignore-platform-req=ext-gmp >&2 \
    || { err "composer install failed (11 patches) — env won't boot"; provision_failed=1; }
  ```
  **Must be updated too** for DEPS-03 to hold across ALL install paths.
- **`.ddev/config.yaml`** (php 8.3, nginx-fpm, `composer_version: "2"`) has no ignore flag and no gmp. `.ddev/web-build/Dockerfile.example` exists (copy → `Dockerfile` to extend the image; additions appended last). `webimage_extra_packages` is available (commented example at L197 even shows `php-bcmath`) — the lever for Option A if chosen.
- **`docker/entrypoint.sh`** runs no `composer install` (deps are baked into the image); enables `localnodes_web3` only on `WEB3_ENABLED=true` (L84-86, L217-219). No ignore flag. No change needed.

---

## Decisions for the Planner (REAL forks — present options, do not silently pick)

### Decision D1 — How to achieve "install with NO `--ignore-platform-req`" (DEPS-03)

The literal requirement: *"elliptic-php `ext-gmp` relaxed at source → ship `ext-bcmath`; `composer.lock` regenerated and in sync."* That wording points away from "install gmp" and toward "relax the check, run on bcmath."

| Option | What it does | Pros | Cons / Risk |
|--------|-------------|------|-------------|
| **A. `config.platform.ext-gmp` shim in composer.json** | Tell composer the platform "provides" `ext-gmp` so resolution passes; runtime still uses bcmath (already present in DDEV) | Honors DEPS-03 ("relax at source"); environment-agnostic (works anywhere bcmath exists, incl. DDEV today); no image change; tiny diff | Slightly "dishonest" (declares gmp present when it isn't) — but harmless because elliptic-php truly runs on bcmath. **Requires the regenerated lock first** (stale lock ignores `config.platform`). |
| **B. Composer-patch elliptic-php metadata `require → suggest`** (or `provide`) | Move `ext-gmp` out of `require` in `simplito/elliptic-php/composer.json` so it's no longer a hard gate | Truest "relax at source"; no platform lie | Patching a vendor composer.json is fragile (composer reads metadata from the lock before applying file patches → chicken/egg); **reintroduces a patch** — the exact "patch tax" this milestone eliminates. Upstream PR to simplito is the clean version but is out-of-band (third-party, not ours). |
| **C. Install gmp into the DDEV web image** (`webimage_extra_packages: [php8.3-gmp]` or `.ddev/web-build/Dockerfile`) | Mirror production; make the `ext-gmp` check pass honestly | Matches prod exactly; gmp is faster than bcmath | **DDEV-only** — doesn't help any other gmp-less env; needs `ddev restart`/rebuild; does **not** satisfy "relax at source / ship bcmath"; contradicts the milestone's explicit gmp-free posture (STACK.md, PITFALLS.md). The prior draft recommended this; the milestone research overrides it. |

**Recommendation: A (config.platform shim) as primary, with the lock regen as the hard prerequisite.**
1. **Regenerate `composer.lock` first** (fixes the content-hash mismatch that defeats `config.platform`).
2. **Add `config.platform.ext-gmp`** to composer.json's `config` block so resolution passes; rely on the bcmath runtime that DDEV already ships.
3. **Remove the flag** from `scripts/install.sh` and `.claude/hooks/ddev-worktree-create.sh`; update `.claude/hooks/README.md`.
4. Re-run the **prod `docker build`** to confirm the regenerated lock stays prod-compatible (prod keeps compiling gmp; harmless).

**Rationale:** Option A is the smallest, most portable change that satisfies the literal DEPS-03 wording and works in DDEV *because bcmath is already present*. Avoid B's vendor-composer-json patch (reintroduces patch tax + chicken/egg) and C's gmp install (DDEV-only, contradicts the gmp-free milestone direction). **Flag to planner:** if the success criterion is read strictly as "elliptic-php no longer *declares* ext-gmp in the resolved tree," only B/upstream-PR fully achieves that; A makes the *install* succeed without the flag (which is the literal DEPS-03 / ROADMAP success criterion #1). Recommend **A**, and optionally open an upstream simplito PR as the long-term "at source" fix without blocking the phase. (OQ-4.)

### Decision D2 — Does DEPS-02 require a working ENS replacement now, or deletion + defer?

| Option | Scope in Phase 18 | Fit with roadmap |
|--------|-------------------|------------------|
| **D2a. Delete web3p apparatus (replace + patch + patch file) + neutralize the dead ENS path**, defer real ENS to Phase 21 | Small, mechanical; keeps Phase 18 a pure-deps phase | **Matches the roadmap exactly:** Phase 21 (ENS-01) rebuilds verified reverse-then-forward ENS on the Phase 20 `EthRpcClient`. ENS needs a read client that doesn't exist until Phase 20. |
| **D2b. Replace `EnsResolver` with a Guzzle-JSON-RPC resolver now** | Large; pulls Phase 20/21 forward; needs eth_call encoding, namehash, error handling, tests | Contradicts dependency-chain-first ordering; builds the read path before Phase 20 establishes the canonical `EthRpcClient` → likely throwaway code |

**Recommendation: D2a (delete + defer).** DEPS-02's success criterion is *"`web3p/web3.php` no longer appears in the tree; the replace directive and the siwe-login patch are deleted."* That is satisfied by removing the `replace` block, the patch entry, and the patch file, then regenerating the lock. Because `enable_ens_validation` is **off by default**, no shipped behavior breaks. The real ENS feature lands in Phase 21 on the proven RPC client.

**Critical nuance for the planner (OQ-1):** removing the `replace`+patch means a fresh `composer install` will resolve `siwe_login` from drupal.org. **If the published `1.0.0-beta4` release still declares `web3p/web3.php: ^0.3.2`** (the lock's captured metadata at L7186-7188 says it does), then deleting the patch will make composer try to install `web3p/web3.php` → which needs `psr/http-message ^1` → **conflict with the tree's `psr/http-message 2.0`**. So DEPS-02 is **not** "just delete three things" — it requires that **`siwe_login`'s upstream release no longer depends on web3p**. Three sub-options, in order of cleanliness:
- **(best, DEPS-01-aligned)** Land the web3p removal **upstream on drupal.org** (tag a new `siwe_login` release whose composer.json drops web3p), bump the root `require` to that release, then delete the local replace+patch. This makes DEPS-01 and DEPS-02 true together.
- **(interim)** Keep a *minimal* relationship until the upstream tag exists — but the requirement explicitly wants the patch gone, so this only works if the published release is already web3p-free.
- **Verify empirically:** after deleting the replace+patch, run a clean `composer install`; if it tries to pull web3p, the upstream release still declares it → the upstream tag must land first. **This verification is itself a Phase-18 task.**

---

## DEPS-02: web3p Removal — surgical task spec

| Step | File | Current | Target | Verify |
|------|------|---------|--------|--------|
| Delete replace directive | `composer.json` L28-30 | `"replace": { "web3p/web3.php": "*" }` | (entire block removed) | `grep -c '"web3p/web3.php"' composer.json` → on the replace line specifically; overall `grep -c web3p composer.json` → `0` after patch entry also gone |
| Delete patch entry | `composer.json` L100-102 | the `drupal/siwe_login` patches block | (remove the entry AND the now-empty `drupal/siwe_login` key) | `grep -c siwe-login-remove composer.json` → `0` |
| Delete patch file | `patches/siwe-login-remove-web3php-dependency.patch` | exists (351 B) | deleted | `test ! -e patches/siwe-login-remove-web3php-dependency.patch` |
| Ensure upstream release is web3p-free (D2/OQ-1) | drupal.org `siwe_login` + root `require` constraint | beta4 lock metadata still lists web3p | a release whose composer.json omits web3p; root `require` points at it | clean `composer install` does NOT attempt to download `web3p/web3.php` |
| Regenerate lock | `composer.lock` | L7186 lists web3p under siwe_login | no `web3p` anywhere | `grep -c web3p composer.lock` → `0` |
| (Defer, per D2a) leave `EnsResolver.php` removal to Phase 21 | — | dead, off-by-default code | unchanged this phase (or stubbed upstream) | a test asserts default-config login never instantiates `EnsResolver` |

**Caveat:** edits to `html/modules/contrib/siwe_login/**` are to a **composer-managed, gitignored** module — overwritten on the next `composer install` unless landed upstream. Per DEPS-01, the web3p removal must be an **upstream drupal.org change**, not a re-encoded local patch (which would just trade one patch for another).

---

## DEPS-03: Platform Requirement — surgical task spec (regenerate lock FIRST)

| Step (ordered) | File | Current | Target | Verify |
|------|------|---------|--------|--------|
| 1. Regenerate lock | `composer.lock` | stale (content-hash mismatch — confirmed by `composer validate`) | in sync | `composer validate --no-check-publish` → no "Lock file errors" (run in web container) |
| 2. Add platform shim (D1-A) | `composer.json` `config` block | no `platform` key | `"platform": { "ext-gmp": "8.2" }` (or appropriate version) under `config` | `composer install` (no flag) exits 0 |
| 3. Revert install.sh | `scripts/install.sh` L79-84 | `ddev composer install --ignore-platform-req=ext-gmp` (+ comment) | `ddev composer install` | `! grep -n 'ignore-platform-req' scripts/install.sh` |
| 4. Update worktree hook | `.claude/hooks/ddev-worktree-create.sh` L148-155 | `ddev composer install --no-interaction --ignore-platform-req=ext-gmp` | flag removed | `! grep -n 'ignore-platform-req' .claude/hooks/ddev-worktree-create.sh` |
| 5. Update README note | `.claude/hooks/README.md` L48-65 | "Fix = --ignore-platform-req" | document the real fix | grep shows no "Fix = `--ignore-platform-req`" |
| 6. Re-verify prod build | `docker/Dockerfile` | already gmp + no flag (L33) | unchanged; build still green | `docker build .` succeeds with the regenerated lock |

**Order matters:** the lock regen (1) must precede the platform shim (2) — the stale lock makes composer ignore `config.platform` (README L60-64). Also delete the web3p `replace`+patch **before/with** the lock regen so the regenerated lock is clean.

---

## DEPS-04: Test Harness — what "run green" requires (greenfield)

**Current state (verified):** No `require-dev` block. No `drupal/core-dev`/`phpunit/phpunit` in lock. No root `package.json`/`vitest.config.*`. No `tests/` dir in any web3 module. `html/core/phpunit.xml.dist` exists (5.3 KB, Drupal core template); no `phpunit.xml`. `safe_smart_accounts` ships its own `package.json` (esbuild bundle for `@safe-global/protocol-kit ^5.0.4`, `postinstall: sync-libraries.js`, **no test script**, `node >=18`). v2.0 sibling `../localnodes-onboarding/package.json` runs `vitest@^3.2.4` (`"test": "vitest run"`).

### PHPUnit (PHP) — rooted in the Drupal app, run inside the `web` container

| Step | Action | Verify |
|------|--------|--------|
| Add dev deps | `composer.json` `require-dev`: `"drupal/core-dev": "^10.6"`, `"brick/math": "^0.17"` | `grep -n core-dev composer.json`; `grep -n brick/math composer.json` |
| Pre-approve plugins | add `phpstan/extension-installer`, `dealerdirect/phpcodesniffer-composer-installer` to `config.allow-plugins` | `composer install` no plugin prompt |
| Provide phpunit config | copy `html/core/phpunit.xml.dist` → `html/core/phpunit.xml` with DDEV `SIMPLETEST_DB` / `SIMPLETEST_BASE_URL` env; point a testsuite at the tracked smoke test | `ddev exec vendor/bin/phpunit --version` works |
| Smoke test (git-tracked location) | one trivial Unit test (asserts `true`; Unit needs no DB) in the **tracked** wrapper: `html/modules/custom/localnodes_platform/modules/localnodes_web3/tests/src/Unit/SmokeTest.php` | `ddev exec vendor/bin/phpunit html/modules/custom/localnodes_platform/modules/localnodes_web3/tests` → green |

**Rooting caveat:** tests inside `html/modules/contrib/**` are **gitignored + composer-overwritten** — they won't persist. Real per-module Unit/Kernel tests (TEST-01, Phases 19/22/23) belong **upstream on drupal.org**. For Phase 18's "smoke suite runs green," put the smoke test in the **git-tracked `localnodes_web3` wrapper** so it persists and proves the harness boots.

**Versions (verified Packagist 2026-05-31):**
- `brick/math` → **0.17.2** (`require: php ^8.2`, **no ext**). Use `^0.17`. (The prior draft's `0.13.1` is stale.)
- `drupal/core-dev` → pin **`^10.6`**. Core is **10.6.3**, shipping `phpunit/phpunit: ^9.6` (confirmed in `html/core/composer.json` references). Unpinned/latest core-dev pulls **PHPUnit 11**, which breaks 10.6 core test base classes — `^10.6` keeps PHPUnit at 9.x. (HIGH per core's own phpunit `^9.6` constraint; the "latest needs PHPUnit 11" claim is MEDIUM, corroborated across STACK.md + multiple drupal.org issues.)

### vitest (JS) — rooted in a git-tracked location

The web3 modules ship JS (`siwe_login/js/{siwe-web3onboard,siwe-login,siwe-browser-wrapper}.js`; `safe_smart_accounts/js/{safe-deployment,safe-sdk-manager,transaction-manager,transaction-form,safe-configuration-manager}.js`; `group_treasury/js/treasury-deployment.js`) — but that JS is **gitignored**. For a committable, persistent harness, root the smoke at a tracked location.

| Option | Root | Notes |
|--------|------|-------|
| Per-module (TEST-01 long-term) | inside each contrib module + upstream | overwritten locally; belongs on drupal.org |
| **Phase-18 smoke (recommended)** | repo-root `package.json` + `vitest.config.ts` + one trivial `*.test.ts` (`expect(1+1).toBe(2)`) | proves the JS harness boots; mirrors the v2.0 sibling's `vitest@^3.2.4` setup; simplest `npx vitest run` |

**Recommend vitest `^3.x`** (matches the v2.0 sibling). Node `>=18` (safe_smart_accounts already requires it). **Decision D3 (minor):** repo-root vs wrapper for the vitest smoke — recommend **repo-root** (simplest, git-tracked); real per-module specs land upstream in Phases 19/23.

---

## Don't Hand-Roll

| Problem | Don't build | Use instead | Why |
|---------|-------------|-------------|-----|
| Bignum / hex parsing for chain values | custom `hexdec()`/`(int)` math | `brick/math` (this phase adds it; Phase 20 uses it) | `hexdec` overflows past ~9.2e18 wei (<10 ETH); `float` loses precision past 2^53. `BigInteger`/`BigDecimal` are exact. RPC-01 explicitly bans `hexdec`/`(int)`/`(float)`. brick/math needs no ext (gmp-free). |
| ENS resolution | a bespoke resolver now | defer to Phase 21 on `EthRpcClient` (Phase 20) | Building it now duplicates the canonical read path before it exists |
| Platform-req bypass | `--ignore-platform-req` at every call site | regenerate lock + `config.platform.ext-gmp` shim (bcmath already present) | The flag hides real resolution state and must be remembered at install.sh, the worktree hook, and CI |
| secp256k1 bignum inside elliptic-php | nothing — it's handled | `bn-php`/`bigint-wrapper-php` auto-select bcmath when gmp absent | Already works on bcmath in DDEV; no action beyond relaxing the platform check |
| PHPUnit bootstrap for Drupal | hand-rolled bootstrap | `drupal/core-dev:^10.6` (ships PHPUnit 9 + Drupal test base classes + listeners) | Standard Drupal testing stack; `^10.6` matches the running core line |
| JSON-RPC client (later) | `web3p/web3.php` | plain Guzzle (`psr/http-message ^2`, already in tree) | web3p forces `psr/http-message ^1` (conflicts with league/oauth2-server `^2`) + drags ReactPHP |

**Key insight:** every "fix" here is *removing* custom apparatus (replace hack, patch, ignore flag) or *adding* a standard library (`core-dev`, `brick/math`) — the milestone's whole premise is eliminating self-inflicted patch tax so later phases are TDD-able.

---

## Common Pitfalls

### Pitfall 1: Editing gitignored contrib modules and losing the change
**What goes wrong:** edits to `html/modules/contrib/siwe_login/**` vanish on the next `composer install`.
**Why:** `/html/modules/contrib` is gitignored (`.gitignore` L3); composer re-materializes from drupal.org.
**Avoid:** land siwe_login/safe/group fixes **upstream on drupal.org** (DEPS-01's whole point). For Phase-18 smoke tests, root them in the **git-tracked `localnodes_web3` wrapper** or repo root.

### Pitfall 2: `config.platform.ext-gmp` silently ignored due to stale lock
**What goes wrong:** you add `config.platform` but composer still fails the gmp check.
**Why:** `.claude/hooks/README.md` L60-64 — a content-hash-mismatched lock triggers a lock-compat re-check that ignores `config.platform`. Confirmed live: `composer validate` reports the lock is not up to date.
**Avoid:** **regenerate the lock first** (task 1). Verify the platform fix only after the lock validates.

### Pitfall 3: Deleting the patch makes composer try to install web3p (psr conflict)
**What goes wrong:** removing the `replace`+patch, a fresh `composer install` resolves `siwe_login`'s upstream metadata which (per lock L7186) still requires `web3p/web3.php: ^0.3.2` → needs `psr/http-message ^1` → conflicts with the tree's `2.0` → install fails.
**Why:** the published beta4 release still declares web3p; only the local patch strips it.
**Avoid:** ensure the **upstream drupal.org release is web3p-free** (new tag) and the root `require` points at it BEFORE deleting the local apparatus. **Verify empirically** with a clean install. (D2/OQ-1.)

### Pitfall 4: Regenerating the lock pulls unintended major bumps
**What goes wrong:** a blanket `composer update` could move Open Social, drupal/ai dev branches, etc.
**Why:** `minimum-stability: dev` + several `dev-*`/`1.x-dev` constraints (`drupal/ai: dev-1.3.x`, `drupal/gemini_provider: 1.x-dev`, `drupal/ai_vdb_provider_qdrant: 1.0.x-dev`, safe/group resolve to `dev-1.0.x`).
**Avoid:** prefer **targeted** updates: `composer require drupal/core-dev:^10.6 brick/math:^0.17 --update-with-dependencies` and `composer update --lock` for the hash, rather than a full `composer update`. **Diff the lock**; re-run the prod `docker build` to confirm no break.

### Pitfall 5: core-dev plugin allow-list prompts break non-interactive installs
**What goes wrong:** `drupal/core-dev` pulls phpstan/phpcs installer plugins; `--no-interaction` installs may fail on unapproved plugins.
**Avoid:** pre-add `phpstan/extension-installer` + `dealerdirect/phpcodesniffer-composer-installer` to `config.allow-plugins` in the same change. (Prod builds `--no-dev`, so core-dev isn't installed there — but local/CI dev installs hit this.)

### Pitfall 6: Wrong `brick/math` version
**What goes wrong:** pinning `^0.13` (the prior draft's number) installs an older line.
**Avoid:** use **`^0.17`** (latest 0.17.2, php ^8.2, no ext). Verified Packagist 2026-05-31.

---

## State of the Art

| Old approach (current repo) | Target approach | Impact |
|-----------------------------|-----------------|--------|
| `web3p/web3.php` for ENS (callback-style, psr/http-message ^1) + `replace` hack + patch | Drop web3p upstream; future ENS via Guzzle JSON-RPC (Phase 21 on Phase 20 client) | Removes the psr `^1↔^2` conflict; Guzzle ships with core |
| `--ignore-platform-req=ext-gmp` at every call site | regenerated lock + `config.platform.ext-gmp` shim; bcmath runtime (already in DDEV) | Reproducible install; no per-call-site flag to remember |
| No automated tests | `drupal/core-dev:^10.6` (PHPUnit 9) + vitest `^3` | Makes every later hardening phase verifiable (the milestone's premise) |
| `hexdec`/native int for chain values (EnsResolver-era) | `brick/math` 0.17 exact bignum (added now, used Phase 20) | No 256-bit overflow (RPC-01) |

**Deprecated/outdated in this context:**
- The siwe-login patch + `replace: web3p/web3.php` — to be deleted (web3p removed upstream).
- `.claude/hooks/README.md` "resolved 2026-05-31" note — describes the band-aid as the fix; update once the real fix lands.
- The prior draft's `brick/math ^0.13` and "compile gmp into the DDEV image" recommendation — superseded (use `^0.17`; relax metadata, don't install gmp).

---

## Open Questions

1. **OQ-1 (DEPS-01/02 upstream boundary — the gating one):** Does the published `siwe_login` release still declare `web3p/web3.php`? The lock says beta4 does (L7186). If so, deleting the local patch breaks a clean install (Pitfall 3). **Resolution path:** land a web3p-free `siwe_login` release on drupal.org and point root `require` at it, then delete replace+patch. *Verify empirically with a clean `composer install` during the phase.*
2. **OQ-2 (smoke-test rooting):** Confirm Phase-18 PHPUnit/vitest smoke tests live in **git-tracked** locations (the `localnodes_web3` wrapper for PHP; repo root for JS), with real per-module coverage deferred upstream to Phases 19/22/23. *Recommendation: yes.*
3. **OQ-3 (version constraints):** safe/group resolve to `dev-1.0.x` under `minimum-stability: dev`; `.info.yml` versions are `0.1.0`/`0.0.1`. After lock regen, confirm the published drupal.org versions resolve cleanly under root `^1.0`; pin to a tag if one exists. *Verify empirically.*
4. **OQ-4 (D1 strictness):** Is "ext-gmp relaxed at source" satisfied by the `config.platform` shim (install succeeds, ROADMAP criterion #1), or must the *resolved tree* no longer declare ext-gmp (needs a vendor patch / upstream simplito PR)? *Recommendation: shim (A) for the phase; optional upstream PR as the long-term fix.*
5. **OQ-5 (DDEV bcmath assumption):** DDEV was not running during research, so `php -m | grep bcmath` could not be confirmed live. DDEV-ships-bcmath-by-default is HIGH from DDEV docs/issues, but **the planner's first install task should `ddev exec php -m | grep -iE 'bcmath|gmp'`** to confirm bcmath present + gmp absent before relying on Option A.

---

## Validation Architecture (Nyquist)

> `workflow.nyquist_validation` is **absent** from `.planning/config.json` → treated as **enabled**. This section drives the phase's VALIDATION.md.

### Test Framework
| Property | Value |
|----------|-------|
| PHP framework | PHPUnit 9.x via `drupal/core-dev:^10.6` (no `vendor/bin/phpunit` yet — created this phase) |
| PHP config file | `html/core/phpunit.xml` (copied from `.dist`; DDEV env vars) — **Wave 0** |
| JS framework | vitest `^3.x` (mirrors v2.0 sibling `vitest@^3.2.4`) — **Wave 0** |
| JS config file | repo-root `vitest.config.ts` + `package.json` — **Wave 0** |
| Quick run (PHP) | `ddev exec vendor/bin/phpunit html/modules/custom/localnodes_platform/modules/localnodes_web3/tests` |
| Quick run (JS) | `npx vitest run` (or `ddev npm run test`) |
| Full suite (phase gate) | `composer validate` (lock in sync) + clean `ddev composer install` (NO flag) + smoke PHPUnit + smoke vitest + fresh `ddev drush si social && drush en localnodes_web3` + prod `docker build` |

### Phase Requirements → Validation Map (each command proves a DEPS criterion TRUE)
| Req | Behavior to prove TRUE | Type | Automated command / grep | Exists? |
|-----|------------------------|------|--------------------------|---------|
| DEPS-01 | Each module resolves to one canonical drupal.org source; no local patch tax for the four | smoke | `composer show drupal/siwe_login drupal/safe_smart_accounts drupal/group_treasury` (each resolves) + `! grep -rn 'patches/siwe-login' composer.json` + clean `composer install` applies no patches to the four modules | ❌ Wave 0 (verification only) |
| DEPS-02 | web3p gone from the tree; replace + patch + patch file deleted | grep + install | `grep -c web3p composer.json` → `0`; `grep -c web3p composer.lock` → `0`; `test ! -e patches/siwe-login-remove-web3php-dependency.patch`; clean `composer install` does NOT download web3p | ❌ Wave 0 |
| DEPS-03 | Install succeeds with NO `--ignore-platform-req`; lock in sync | install | `ddev composer install` (exit 0, no flag); `composer validate --no-check-publish` → no "Lock file errors"; `! grep -rn 'ignore-platform-req' scripts/install.sh .claude/hooks/ddev-worktree-create.sh`; prod `docker build .` succeeds | ❌ Wave 0 |
| DEPS-04 | brick/math 0.17 installed; core-dev ^10.6; PHPUnit + vitest green | unit/smoke | `composer show brick/math` (0.17.x); `grep -nE 'drupal/core-dev.*\^10\.6' composer.json`; `ddev exec vendor/bin/phpunit <smoke>` → green; `npx vitest run` → green | ❌ Wave 0 |

### Sampling Rate
- **Per task commit:** the relevant grep / `composer validate` for that task.
- **Per wave merge:** full clean `ddev composer install` (no flag) + both smoke suites.
- **Phase gate:** clean install + fresh `ddev drush si social` + `drush en localnodes_web3` (WEB3 enabled) boots; both harnesses green; prod `docker build` green; **all four DEPS greps pass** → then `/gsd:verify-work`.

### Wave 0 Gaps (must exist before/within implementation)
- [ ] `composer.lock` regenerated and `composer validate` clean — **keystone, do first** (unblocks the platform shim and the patch deletion).
- [ ] web3p apparatus removed (replace block + patch entry + patch file) AND upstream siwe_login release confirmed web3p-free (OQ-1).
- [ ] `config.platform.ext-gmp` shim in `composer.json` `config`; flag removed from `scripts/install.sh` + `.claude/hooks/ddev-worktree-create.sh`; README updated.
- [ ] `require-dev` block: `drupal/core-dev:^10.6` + `brick/math:^0.17`; `config.allow-plugins` extended.
- [ ] `html/core/phpunit.xml` (from `.dist`) with DDEV `SIMPLETEST_DB`/`SIMPLETEST_BASE_URL`.
- [ ] Git-tracked PHPUnit smoke test in `localnodes_web3` wrapper (`tests/src/Unit/`).
- [ ] Repo-root `package.json` + `vitest.config.ts` + one tracked `*.test.ts` smoke.

*(All of the above are gaps — there is no existing test infrastructure; the harness is built fresh this phase.)*

---

## Sources

### Primary (HIGH — direct file reads / command output, this repo, 2026-05-31)
- `composer.json` (require L8-27 / replace L28-30 / enable-patching L76 / siwe patch L100-102 / allow-plugins L106-113 — exact lines cited)
- `composer.lock` (siwe_login entry L7169-7219 incl. web3p at L7186; elliptic-php ext-gmp at L13205; `psr/http-message` resolves to 2.0; safe/group resolve to `dev-1.0.x`)
- **`composer validate --no-check-publish`** run live → "Lock file is not up to date" (proves the stale-lock keystone)
- `patches/siwe-login-remove-web3php-dependency.patch` (verbatim, 351 B)
- `vendor/composer/installed.json` (L7589 `patches_applied` — proves the patch is applied) + absence of `vendor/web3p/`
- `html/modules/contrib/siwe_login/{composer.json, src/Service/EnsResolver.php (L5-6,89), src/Service/SiweMessageValidator.php (L133-138,314), config/install/siwe_login.settings.yml (no enable_ens_validation), config/schema/siwe_login.schema.yml}`
- `html/modules/contrib/{safe_smart_accounts,group_treasury}/composer.json` + `.info.yml`; `safe_smart_accounts/package.json`
- `html/modules/contrib/group_treasury/modules/social_group_treasury/` (submodule, no composer.json)
- `html/modules/custom/localnodes_platform/modules/localnodes_web3/{localnodes_web3.info.yml,.install}`
- `vendor/simplito/{elliptic-php,bn-php,bigint-wrapper-php}/composer.json` + `bigint-wrapper-php/lib/BigInteger.php` (L5-16 gmp/bcmath selection)
- `scripts/install.sh` (+ `git diff` of the modification, L79-84) ; `docker/Dockerfile` (L18-20 gmp, L33 install no-flag, L52/64 runtime gmp) ; `docker/entrypoint.sh` (L84-86 WEB3_ENABLED)
- `.claude/hooks/README.md` (L48-65 ext-gmp note) ; `.claude/hooks/ddev-worktree-create.sh` (L148-155 flag)
- `.ddev/config.yaml`, `.ddev/web-build/Dockerfile.example`
- `html/core/phpunit.xml.dist` (exists; no `phpunit.xml`) ; `html/core` version 10.6.3, phpunit `^9.6`
- `~/Code/os-sandbox/open-social-coolify/html/modules/contrib/siwe_login/` (drift source: 36 tracked files; EnsResolver byte-identical) — confirms DEPS-01 cross-repo drift
- `.planning/research/{STACK.md,PITFALLS.md}` (milestone-level web3 research: gmp-free posture, brick/math 0.17, core-dev ^10.6 / PHPUnit 9, Pitfall 20 drift)
- `CLAUDE.md`, `.planning/{STATE.md,ROADMAP.md,REQUIREMENTS.md}`, `.gitignore`

### Secondary (MEDIUM-HIGH — registry / docs, verified 2026-05-31)
- Packagist p2: `brick/math` → 0.17.2 (php ^8.2, no ext); `simplito/elliptic-php` → 1.0.12 (require ext-gmp + bn-php ~1.1.0)
- DDEV docs + GitHub ddev/ddev#7603 — DDEV webimage ships bcmath by default, **gmp is opt-in** (`webimage_extra_packages`)
- Drupal core 10.6.x ships PHPUnit 9.x; latest unpinned `drupal/core-dev` pulls PHPUnit 11 (MEDIUM — corroborated across STACK.md + drupal.org issues)
- `../localnodes-onboarding/package.json` — `vitest@^3.2.4`, `"test": "vitest run"`

### Tertiary (LOW — noted, not relied upon)
- ENS resolution specifics (reverse-then-forward) — Phase 21 concern, not Phase 18.

---

## Metadata

**Confidence breakdown:**
- Current-state facts (composer.json/lock, modules, patch, install paths): **HIGH** — direct reads with line numbers + live `composer validate`.
- ext-gmp/bcmath mechanism: **HIGH** — verified in `bigint-wrapper-php` source; DDEV-ships-bcmath HIGH from docs (live `php -m` deferred to OQ-5).
- Patch-is-applied (not vestigial): **HIGH** — `installed.json` `patches_applied` + absent `vendor/web3p/`.
- DEPS-01 drift mapping: **HIGH** — sandbox repo confirmed present with 36 tracked siwe_login files.
- External versions (brick/math 0.17, core-dev/PHPUnit-9): **HIGH** for brick/math + core's own phpunit `^9.6`; **MEDIUM** for "latest core-dev needs PHPUnit 11."
- D1 mechanism + D2 ENS boundary: **HIGH** — grounded in milestone STACK.md/PITFALLS.md + roadmap Phase 20/21 ordering + invocation-path read.

**Research date:** 2026-05-31
**Valid until:** ~2026-06-30 (stable Drupal/composer domain; re-verify versions if planning slips a month).
**Supersedes:** the earlier 18-RESEARCH.md draft (corrected: brick/math 0.17 not 0.13; patch is applied not vestigial; relax-metadata not compile-gmp; identified the sandbox cross-repo drift source).
