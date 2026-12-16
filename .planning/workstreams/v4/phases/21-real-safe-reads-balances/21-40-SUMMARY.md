---
phase: 21-real-safe-reads-balances
plan: 40
subsystem: e2e-test-infrastructure
status: complete
tags: [e2e, ddev, lane-site, fresh3.test, anvil, settings.php, CHAIN-04]
requires: ["21-39"]
provides:
  - "tests/e2e/site/site.sh: init / code / dir / exec for the lane sites (fresh3-e2e, fresh3-p21-a11y only)"
  - "tests/e2e/site/build.sh [--reinstall]: build, refresh or reinstall a lane site from committed HEADs"
  - "tests/e2e/.state/site-identity-<project>.json: {project, dir, fresh3, safe_smart_accounts, group_treasury, siwe_login, siwe_login_source, discarded, syncedAt, installedAt}"
  - "tests/e2e/.state/<project>.lock: the per-project flock (the first line names the holder)"
  - "settings.php: on DDEV, .test requests read ethereum_sepolia and base_sepolia from http://anvil-<id>:8545"
  - "The running fresh3-e2e site: https://fresh3.test and https://fresh3-e2e.ddev.site"
affects: ["21-41", "21-42", "21-43", "21-44", "21-45", "21-28", "21-29", "21-30"]
tech-stack:
  added: []
  patterns: ["detached git worktrees as a disposable site mirror", "git clone --shared for a read-only clone", "host-keyed settings.php override, DDEV only", "client-side host mapping (curl --resolve, Chromium --host-resolver-rules)"]
key-files:
  created:
    - tests/e2e/site/site.sh
    - tests/e2e/site/build.sh
  modified:
    - html/sites/default/settings.php
decisions:
  - "siwe_login in the site is a git clone --shared copy, not a worktree (orchestrator ruling, 2026-11-06, option b)"
  - "Drupal merges a settings.php list override into the stored list by index. So build.sh keeps only the first stored RPC URL per network on fresh3-e2e, and a stopped chain gives an honest read error on .test"
  - "build.sh restores the committed settings.php when site:install appends to it"
metrics:
  duration: "about 25 minutes"
  completed: 2026-11-07
actuals:
  tokens: 9500    # chars/4 over the added lines (about 38000 chars)
  tasks: 2
  commits: 2
plan_head_before: 1cc99c0b83cc71ece29978334d575fb82ad8b86b
plan_head_after: ea998a9c6d18800a890bfd782443502d0a718903
---

# Phase 21 Plan 40: The e2e lane site, fresh3-e2e, with fresh3.test reading the local chains Summary

fresh3-e2e is now the e2e lane's own Open Social site on desktop-dev. It runs committed code
only, with the three module clones linked in. Its test hostname, fresh3.test, reads the local
anvil chains from 21-39. Every other hostname reads the real public RPCs. Production is
unchanged.

## Rulings applied

- **R-A:** "a lane-owned full site replaces the shared Mac dev site." fresh3-e2e is that site.
  The lane owns it and may reinstall it.
- **R-B:** "the executor sets additional_fqdns in fresh3-e2e itself (in its gitignored
  config.local.yaml, written before the first start, so no restart), Chromium uses
  `--host-resolver-rules`, no sudo, no /etc/hosts."
- **R2:** settings.php checks IS_DDEV_PROJECT and a .test host. A test proves it does nothing
  in production.
- **siwe_login (orchestrator ruling, 2026-11-06):** option (b), a `git clone --shared` copy.
  Nothing is written into repos/siwe_login or its .git.

## Why worktrees

- The site dir is a detached `git worktree` of fresh3-work. safe_smart_accounts and
  group_treasury in it are detached worktrees of their clones.
- One `git checkout --detach <sha>` moves a checkout. No fetch or rsync is needed.
- The objects are shared, which matters on a 97% full disk.
- A commit SHA can't carry uncommitted edits. An rsync copy would have carried the main
  lane's uncommitted work onto the site.
- siwe_login is the exception (see Deviations).

## What was built

- **settings.php (aed363a).** A new block, "Local e2e chain routing (DDEV only, .test hosts;
  21-40)", right after 21-07's RPC override block. It needs both:
  - `getenv('IS_DDEV_PROJECT') == 'true'`;
  - a request host that ends in `.test` (lowercased, port dropped).

  Then it sets `rpc_urls` for ethereum_sepolia and base_sepolia to
  `http://anvil-<id with dashes>:8545`. Additions only. CLI runs with no HTTP_HOST get nothing.
- **site.sh (ea998a9).**
  - Refuses with exit 2 unless its own repo root is fresh3-work ("site refused: run from
    fresh3-work").
  - Refuses with exit 2 any project but fresh3-e2e and fresh3-p21-a11y.
  - `init`: prunes stale worktree entries (fresh3-work, safe_smart_accounts,
    group_treasury; never siwe_login), adds the site worktree and the two module worktrees,
    and clones siwe_login with `--shared`. It refuses a dir that exists but isn't the
    expected checkout.
  - `code`: lists and discards tracked-file changes in all four checkouts, moves each to its
    source's current HEAD, and writes the identity file (with the discarded paths).
  - `dir` prints the site dir. `exec` runs a command there.
  - The header documents the teardown. No plan runs it.
- **build.sh (ea998a9).**
  - Same root check and allowlist, before anything else.
  - Takes the flock `tests/e2e/.state/<project>.lock` (30-minute wait, then exit 1 naming
    the holder). Refuses under 15 GB free.
  - `site.sh init` and `code`, then `.ddev/config.local.yaml` (fresh3-e2e:
    `additional_fqdns: ["fresh3.test"]`), with `DDEV_NONINTERACTIVE=true`.
  - `ddev start`, `ddev composer install`, then symlinks
    `html/modules/contrib/<module>` to `../../../repos/<module>` and checks each.
  - First time or `--reinstall`: `site:install social`, restore the committed settings.php
    if it changed, `en localnodes_platform`, `en localnodes_web3`, `cr`, record installedAt.
    Otherwise: `updatedb`, `cr`. Never config:import.
  - fresh3-e2e only: the SIWE domain list
    `fresh3.test,fresh3-e2e.ddev.site,fresh3-e2e.ddev.site:33000`, and the RPC list trim (see
    Deviations).
  - `fork.sh connect all`, then prints the URLs and the identity.

## The site now

- **Running:** ddev-fresh3-e2e-web, -db, -solr and -qdrant. No anvil chain is running.
- **URLs:** https://fresh3.test (mapped by the client) and https://fresh3-e2e.ddev.site.
  HTTP is on port 33000 because port 80 is taken.
- **Code (identity file):** fresh3 ea998a9, safe_smart_accounts 3ee516d, group_treasury
  5df7a87, siwe_login e929122 (beta9). The site moved with the other lanes' commits during
  this plan: the first build was at fresh3 aed363a and safe_smart_accounts 23b5ff7.
- **Installed:** 2026-11-07T04:02:55Z (the `--reinstall` run).

## How it was verified

- **Task 1 verify 1 (settings.php evaluation):** exit 0, before the commit and again after
  the scripts commit. No IS_DDEV_PROJECT with HTTP_HOST fresh3.test gives `[null,null]`.
  IS_DDEV_PROJECT=true with fresh3-e2e.ddev.site gives `[null,null]`. IS_DDEV_PROJECT=true
  with fresh3.test:443 gives both anvil URLs.
- **D-18 guard check (21-VALIDATION.md § Execution constraints):** exit 0 after the edit.
- **Task 1 verify 2 (drush proof):** exit 0, twice. With the Ethereum Sepolia chain up:
  - anvil dev account 7 holds `0x21e19e0c9bab2400000` (10000 ETH);
  - the real `safe_smart_accounts.eth_rpc_client` on `--uri=https://fresh3.test` returns
    `0x21e19e0c9bab2400000`;
  - on `--uri=https://fresh3-e2e.ddev.site` it returns `0x0`, the real Sepolia balance.
    The shipped Pocket RPC answered `eth_chainId` with `0xaa36a7`.
- **Chain down on .test (the backstop truth):** `RpcTransportException: JSON-RPC transport
  failure at anvil-ethereum-sepolia: request failed`. No real-chain data. With
  `--include-overridden`, .test shows exactly one URL per network.
- **Task 1 verify 3 (identity, links, settings.php commit):** exit 0.
- **Acceptance:** `grep -c "anvil-"` in settings.php is 1 (0 before). The new block names
  IS_DDEV_PROJECT.
- **Task 2 verify 1:** exit 0.
  - `curl --resolve fresh3.test:443:127.0.0.1` on /user/login: 200.
  - Headless Chrome (`--headless=new --ignore-certificate-errors
    --host-resolver-rules='MAP fresh3.test 127.0.0.1' --dump-dom`) shows
    `siwe-login-button`. `--no-sandbox` wasn't needed.
  - `ddev describe -j` lists `"fresh3.test"`.
  - The SIWE nonce for dev account 0 has `"domain":"fresh3.test"` (full answer:
    `{"nonce":"…","domain":"fresh3.test","uri":"https:\/\/fresh3.test","chainId":1,
    "chainIds":[1],"statement":"Sign in to Drush Site-Install",…}`).
- **Task 2 verify 2:** exit 0. site.sh and build.sh exit 2 for fresh3-desk, fresh3-a11y,
  siwe-beta9 and fresh3-p21. installedAt is set.
- **Extra checks:**
  - Copies of the scripts inside the site worktree refuse with exit 2 ("run from
    fresh3-work").
  - `build.sh --bogus` exits 2. `site.sh code` before `init` exits 1.
  - `site.sh code` discarded two planted tracked edits (fresh3 README.md and
    group_treasury README.md) and recorded them. A second `code` run reset the record to `[]`.
  - `find repos/siwe_login/.git -newer <build start>` is empty. Its worktree list is unchanged.
- **/etc/hosts:** `ddev start` printed "Not trying to add hostnames to hosts file because
  DDEV_NONINTERACTIVE=true". It didn't block. /etc/hosts has no fresh3.test line.
  `/usr/bin/ddev-hostname` isn't setuid.

## Disk, load and timing

- **Disk:** 41 GB free before the first build, 40 GB after it, 40 GB at the end (`df -BG`:
  40G). The project images share layers with the other `-built` images.
- **Load:** the 1-minute load average stayed under 2.5.
- **First build:** 128 s (03:53:04Z to 03:55:12Z): `ddev start` 35 s, composer install 14 s,
  site:install 54 s, the two enables 21 s.
- **Refresh build** (no install): 25 s. **Reinstall:** 98 s.

## Deviations from Plan

### Ruling-driven

**1. siwe_login is a `git clone --shared` copy, not a worktree**
- **Why:** the orchestrator's ruling on the 21-39 open question (option b). A worktree would
  add metadata under repos/siwe_login/.git, and siwe_login is read-only for Phase 21.
- **How:** `git clone --shared --no-checkout`, then `checkout --detach <HEAD>`. `code` fetches
  from origin only if the commit isn't reachable through the alternates (a read of the
  source). init never prunes in siwe_login. The teardown uses `rm -rf` for it.
- **Safe because:** `--shared` borrows siwe_login's objects. That's fine while siwe_login
  gets no gc or history rewrite. Phase 19 owns it; if it ever rewrites beta9, re-clone.
- **Commit:** ea998a9

### Auto-fixed issues

**2. [Rule 1 - Bug] The .test host fell back to the real chain when anvil was down**
- **Found during:** Task 1, after verify 2 passed.
- **Issue:** Drupal merges a settings.php list override into the stored list by index. The
  one-URL override replaced only index 0, so .test read `[anvil, publicnode]`. With the chain
  down, the real EthRpcClient logged the anvil failure, then returned `0x0` from real Sepolia.
  That breaks the must-have "If a chain isn't running, the .test host gets an honest read
  error, never real-chain data". No verify covers the chain-down case.
- **Fix:** build.sh, as fresh3-e2e test-site setup (like the SIWE domain list), keeps only the
  first stored RPC URL of each network. It reads the URL with config:get, so nothing is hard
  coded. Then .test reads exactly the anvil URL, and the ddev.site host reads the first
  shipped Pocket RPC.
- **Why not settings.php:** verify 1 expects one-URL lists, and verify 3 expects the last
  settings.php commit to be additions only. A settings.php fix would break both.
- **Residual:** if someone adds RPC URLs on this test site in the admin UI, the fallback comes
  back until the next build.
- **Commit:** ea998a9

**3. [Rule 1 - Bug] site:install wrote to the tracked settings.php**
- **Found during:** the first build. `git status` in the site showed settings.php changed:
  site:install had appended `$databases` and a `hash_salt`.
- **Fix:** build.sh restores the committed file right after site:install. DDEV's
  settings.ddev.php, included at the end, sets both values already. The site answered 200
  after the restore. The reinstall run didn't append anything.
- **Note:** this differs from 22-28's note that a fresh install changed no tracked file.
- **Commit:** ea998a9

### Other notes

- Task 2 found nothing to fix in the scripts, so its planned commit wasn't made.
- The plan's identity file gained two fields: `siwe_login_source` and `discarded`.
- Composer skipped the same two patches as 22-28 and fresh3-desk (the views options-callback
  patch and the redirect language patch). They predate this plan.
- `ddev start` warned that the mkcert CA isn't readable. HTTPS works with `-k` /
  `--ignore-certificate-errors`.
- `site.sh init` pruned a stale worktree entry in fresh3-work: another session's scratchpad
  `bwt`, whose dir was already gone.
- `commits: 2` counts this plan's own commits (aed363a, ea998a9). `git rev-list --count` over
  the ledger range gives 6, because the main lane and Phase 22 sessions committed in parallel.

## Findings for the orchestrator (not fixed)

- **21-07's `SAFE_RPC_URL_*` env block has the same index-merge gap, in production.** Setting
  SAFE_RPC_URL_ETHEREUM_SEPOLIA replaces only the first stored URL. The other shipped URLs
  (publicnode; for Base Sepolia also sepolia.base.org) stay on as silent fallbacks. Its
  comment ("instead of the entry's default RPC URLs") is wrong. One possible fix: make the
  override fill every index, or let the reader take a settings value that replaces the list.
- **The SIWE message statement is "Sign in to Drush Site-Install"** on this site, because
  site:install keeps Drush's default site name. Test-site only; noted for the copy review.
- **SIWE chainId is 1 (mainnet)** on the lane site. The allowed chain-ID list arrives in
  Phase 25 (known).

## Known Stubs

None.

## Threat Flags

None beyond the plan's register. T-21-102 and T-21-103: verify 1 and the D-18 check.
T-21-128: the refusals. T-21-129: the identity check, the discard test and the links.

## Resume notes (e2e lane)

- 21-41 is next. fresh3-e2e is running. No anvil chain is running; `fork.sh up <id>` attaches
  itself to ddev-fresh3-e2e_default.
- Rebuild or refresh: `bash tests/e2e/site/build.sh` (25 s) or `--reinstall` (about 100 s).
- Free disk: 40 GB.

## Self-Check: PASSED

Commits aed363a and ea998a9 are on HEAD. tests/e2e/site/site.sh, tests/e2e/site/build.sh and
the identity file exist.
