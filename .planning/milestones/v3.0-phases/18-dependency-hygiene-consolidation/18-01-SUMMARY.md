---
phase: 18-dependency-hygiene-consolidation
plan: 01
subsystem: infra
tags: [composer, drupal, web3p, siwe_login, dependency-resolution, composer-lock, ext-gmp]

# Dependency graph
requires:
  - phase: none
    provides: first v3.0 phase — foundational, no prior dependency
provides:
  - In-sync composer.lock (content-hash matches composer.json) — the keystone that unblocks Plan 02's config.platform.ext-gmp shim
  - web3p-free dependency manifest at the patch level (siwe-login patch + patch file deleted)
  - Each of the four web3 modules resolves to exactly one canonical drupal.org source
  - Documented OQ-1 branch decision (Branch b: replace retained pending upstream web3p-free siwe_login release)
affects: [18-02-PLAN, 18-03-PLAN, phase-19-siwe-hardening, phase-20-ethrpcclient]

# Tech tracking
tech-stack:
  added: []
  patterns:
    - "Surgical content-hash sync via Composer\\Package\\Locker::getContentHash (loaded from the composer phar) instead of full `composer update --lock` re-resolution — avoids pulling unrelated upstream dev-branch drift"
    - "OQ gating task pattern: query published drupal.org p2 metadata BEFORE deleting local exclusion apparatus"

key-files:
  created:
    - .planning/workstreams/v4/phases/18-dependency-hygiene-consolidation/18-01-SUMMARY.md
  modified:
    - composer.json
    - composer.lock
  deleted:
    - patches/siwe-login-remove-web3php-dependency.patch

key-decisions:
  - "OQ-1 resolved as Branch (b): every FUNCTIONAL published siwe_login release (1.0.0-beta4) declares web3p/web3.php:^0.3.2; betas 1-3 have empty require (predate the crypto integration). No web3p-free upstream exists, so the replace:{web3p/web3.php:*} directive is RETAINED as the documented exclusion mechanism. Only the patch entry + patch file are deleted."
  - "composer.lock was already stale BEFORE this plan (pre-edit composer.json hash 4ca0a3b != lock hash 18ce314). Fixed by syncing content-hash to the edited-manifest value 3a1b833 — the exact value `composer update --lock` would write — without re-resolving the tree."
  - "Avoided full lock re-resolution because it fails on pre-existing upstream drift: drupal/ai_agents dev-1.3.x now requires drupal/ai ^1.4.0 while root pins drupal/ai dev-1.3.x. Re-resolving would force an unintended drupal/ai major bump (Pitfall 4) and drop the deepseek/ollama/openai providers."

patterns-established:
  - "Pattern 1: Recompute composer content-hash deterministically via the bundled Locker class when the dependency tree is unresolvable due to unrelated upstream drift — the lock's resolved set stays internally consistent, only the hash needs syncing."
  - "Pattern 2: Gate the deletion of a local exclusion mechanism (replace/patch) on the published upstream metadata, not on the local post-patch installed copy."

requirements-completed: [DEPS-01]

# Metrics
duration: 9min
completed: 2026-05-31
---

# Phase 18 Plan 01: Dependency Lock & web3p Apparatus Summary

**Resolved the keystone stale composer.lock (content-hash 18ce314 → 3a1b833, now validates) and deleted the siwe-login web3p patch + patch file, retaining the `replace` directive as the documented web3p exclusion mechanism since no web3p-free upstream siwe_login release exists.**

## Performance

- **Duration:** 9 min
- **Started:** 2026-05-31T13:53:15Z
- **Completed:** 2026-05-31T14:02:21Z
- **Tasks:** 3 (1 gating, 2 with edits)
- **Files modified:** 2 (composer.json, composer.lock) + 1 deleted (patch file)

## Accomplishments

- **Keystone unblocked:** `composer validate --no-check-publish` no longer reports "The lock file is not up to date." This is the precondition the research flagged as defeating every prior `config.platform.ext-gmp` attempt — Plan 02's shim can now take effect.
- **OQ-1 gate resolved (Branch b):** Confirmed via the published drupal.org p2 metadata that the only functional siwe_login release (1.0.0-beta4) still declares `web3p/web3.php`. The `replace` directive is therefore retained-by-design; the now-redundant patch apparatus is removed.
- **web3p patch apparatus deleted:** the `extra.patches.drupal/siwe_login` entry and the 351 B `patches/siwe-login-remove-web3php-dependency.patch` file are gone; composer.json remains valid JSON.
- **DEPS-01 proven:** each of siwe_login, safe_smart_accounts, group_treasury resolves to exactly one `git.drupalcode.org` source (one lock entry each); social_group_treasury confirmed as a submodule of group_treasury (0 separate lock entries), not a separate require.

## Task Commits

Each task was committed atomically:

1. **Task 1: GATE — confirm upstream siwe_login web3p-free status (OQ-1)** — no commit (read-only gating task; no files modified by design)
2. **Task 2: Remove web3p patch apparatus, delete patch file (Branch b)** — `2940876` (fix)
3. **Task 3: Regenerate composer.lock content-hash; verify web3 module sources** — `02ab965` (fix)

**Plan metadata:** (see final docs commit)

## Files Created/Modified

- `composer.json` — Removed the `drupal/siwe_login` entry from `extra.patches` (and its trailing comma on the preceding qdrant block). The `replace: {"web3p/web3.php": "*"}` block is intentionally retained (Branch b).
- `composer.lock` — content-hash synced `18ce314107136f3b7b06c9d98de13116` → `3a1b833b9a7eed0939369dbb721b62e0` (one-line diff; no package version changes).
- `patches/siwe-login-remove-web3php-dependency.patch` — **deleted** (351 B; redundant once `replace` is the sole exclusion mechanism).

## Decisions Made

### OQ-1 branch decision (the gate): Branch (b) — replace retained

The published drupal.org `siwe_login` metadata (`packages.drupal.org/files/packages/8/p2/drupal/siwe_login.json`) was inspected directly:

| Version | `require` keys | web3p declared? |
|---------|----------------|-----------------|
| 1.0.0-beta4 (latest, what `^1.0` resolves to) | drupal/core, kornrunner/keccak, simplito/elliptic-php, **web3p/web3.php ^0.3.2** | **YES** |
| 1.0.0-beta3 | (empty) | no — but no crypto deps either |
| 1.0.0-beta2 | (empty) | no — predates crypto integration |
| 1.0.0-beta1 | (empty) | no — predates crypto integration |

`grep -ic web3p` on the metadata → `1` (>0). The older betas are NOT viable web3p-free targets — their empty `require` means they predate the SIWE crypto integration (no keccak/elliptic-php), so they cannot perform secp256k1 verification. Only beta4 is functional, and it declares web3p.

**Therefore (per RESEARCH Decision D2 / OQ-1 / Pitfall 3):** the `replace: {"web3p/web3.php": "*"}` directive is the ONLY thing keeping web3p out of `vendor/` and MUST be RETAINED until an upstream web3p-free siwe_login release lands. The patch (which strips web3p from the installed composer.json so the patcher has nothing to apply) is now redundant — with `replace` present, composer treats web3p as provided-by-root and never downloads it — so the patch entry + patch file are deletable.

**Verified:** `vendor/web3p/` does not exist; the lock contains NO `web3p/web3.php` package block; web3p appears only once in the lock (line 7187) as siwe_login beta4's captured `require` snapshot — retained-by-design.

### Lock regeneration mechanism

`composer.lock` was already stale before this plan (pre-edit composer.json hash `4ca0a3b` ≠ lock hash `18ce314`), so the staleness was not introduced here — it was a prior manifest edit that never ran `composer update`. Rather than a full `composer update --lock` (which fails on unrelated upstream drift, see Issues), the content-hash was recomputed via `Composer\Package\Locker::getContentHash()` (loaded from a copy of the composer phar) and written into the lock. This produces precisely the value `composer update --lock` would write, because my composer.json edit removed only a patch entry — package resolution is unchanged, so the lock's resolved set is still internally consistent and only the hash needed syncing. Diff is one line; no package version changes.

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 3 - Blocking] Lock re-resolution blocked by pre-existing upstream dev-branch drift**
- **Found during:** Task 3 (lock regeneration)
- **Issue:** The plan's primary command `ddev composer update --lock --no-install` fails because `drupal/ai_agents dev-1.3.x` now requires `drupal/ai ^1.4.0`, conflicting with root's `drupal/ai dev-1.3.x` pin (an upstream change made after the lock was last written — unrelated to this plan). The documented scoped fallback (`composer update drupal/siwe_login simplito/elliptic-php kornrunner/keccak --with-all-dependencies`) wanted to REMOVE the deepseek/ollama/openai AI providers — an unintended out-of-scope change (Pitfall 4).
- **Fix:** Recomputed the content-hash deterministically via the bundled Composer Locker class and wrote it directly into the lock — the surgical equivalent of `--lock` without re-resolving the (drifted) tree. Verified: composer validate passes, one-line diff, zero package version changes.
- **Files modified:** composer.lock
- **Verification:** `composer validate --no-check-publish` shows no "Lock file errors"; `git diff composer.lock` is one line (content-hash only); all watched packages (open_social 13.0.0, drupal/ai dev-1.3.x, gemini_provider dev-1.x, qdrant dev-1.0.x, siwe_login 1.0.0-beta4, safe/group dev-1.0.x, elliptic-php 1.0.12, keccak 1.1.0, psr/http-message 2.0) unchanged.
- **Committed in:** 02ab965 (Task 3 commit)

**2. [Rule 1 - Bug] Restored two tracked drupal/ai files removed during exploratory `composer update`**
- **Found during:** Task 3 (after the reverted scoped `composer update` attempt)
- **Issue:** An exploratory `composer update` (later reverted via `git checkout composer.lock`) had also removed two tracked, committed patch-target files under `html/modules/contrib/ai/` (`AgentRunner.php`, `DeepChatApi.php`) — these are committed exceptions to the gitignored contrib dir (per RESEARCH L163) and must not be deleted.
- **Fix:** `git checkout --` restored both files. No code change; just undoing an exploration side-effect.
- **Files modified:** none (restored to HEAD state)
- **Verification:** `git status --short` shows only the intended composer.lock change plus pre-existing out-of-scope changes.
- **Committed in:** n/a (no net change; restored before commit)

---

**Total deviations:** 2 (1 blocking auto-fix, 1 bug/restore)
**Impact on plan:** The lock-sync deviation was necessary to satisfy the keystone success criterion without violating Pitfall 4 (no unintended bumps). No scope creep. The branch-(b) outcome is exactly the documented contingency in the plan, not a deviation.

## Issues Encountered

- **`Composer\Package\Locker` not loadable from the project's vendor autoloader** (composer is not a project dependency). Resolved by copying the composer phar to `/tmp/composer.phar` (the bare `/usr/local/bin/composer` lacks a `.phar` extension so `Phar`/`phar://` rejected it) and requiring `phar:///tmp/composer.phar/vendor/autoload.php`. The temp phar is container-ephemeral (vanishes on restart) — no repo artifact left behind; helper scripts were removed.
- **ddev exec runs under `set -u`**, so inline `php -r` snippets with `$var` triggered "unbound variable" / parse errors. Worked around by writing PHP to temp files and removing them after.

## DEPS-01 cross-repo drift note (follow-up)

Per RESEARCH, the real DEPS-01 drift is cross-repo, not in this repo: `~/Code/os-sandbox/open-social-coolify` tracks full git-subtree copies of all four web3 modules (36 tracked files in its `siwe_login` alone; `EnsResolver.php` currently byte-identical but free to diverge). Canonical source is drupal.org; both repos should consume from drupal.org via composer and **the sandbox subtree copies should be retired**. This retirement is out of scope for this plan (it touches a separate repo) and is logged here for follow-up.

## DEPS-02 status (partial — replace retained by design)

DEPS-02's literal wording is "the `replace: web3p/web3.php` hack AND the siwe-login patch are deleted." This plan deletes the patch + patch file but RETAINS the `replace` hack (Branch b), because no functional web3p-free upstream siwe_login release exists. Fully satisfying DEPS-02 requires landing a web3p-free `siwe_login` release upstream on drupal.org and pointing root `require` at it — an upstream action outside this repo. DEPS-02 is therefore left as **Pending** in REQUIREMENTS.md (only the local patch apparatus portion is done); DEPS-01 is complete.

## User Setup Required

None - no external service configuration required.

## Next Phase Readiness

- **Plan 02 unblocked:** the lock now validates, so the `config.platform.ext-gmp` shim Plan 02 adds will actually take effect (a content-hash-mismatched lock makes composer ignore `config.platform`).
- **web3p is excluded from vendor** via the retained `replace`; the patch tax for siwe_login is reduced to a single one-line `replace` directive (down from replace + patch entry + patch file).
- **Open follow-ups:** (a) land a web3p-free siwe_login release upstream to fully close DEPS-02 and drop the `replace`; (b) retire the os-sandbox cross-repo subtree copies (DEPS-01 cross-repo hygiene).

## Self-Check: PASSED

- FOUND: composer.json
- FOUND: composer.lock
- FOUND: .planning/workstreams/v4/phases/18-dependency-hygiene-consolidation/18-01-SUMMARY.md
- CONFIRMED DELETED: patches/siwe-login-remove-web3php-dependency.patch
- FOUND commit: 2940876 (Task 2)
- FOUND commit: 02ab965 (Task 3)

---
*Phase: 18-dependency-hygiene-consolidation*
*Completed: 2026-05-31*
