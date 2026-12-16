---
phase: 21-real-safe-reads-balances
plan: 42
subsystem: e2e-test-infrastructure
status: complete
tags: [e2e, playwright, group-fund, safe-deploy, balances, link, anvil, CHAIN-01, CHAIN-02, CHAIN-03, CHAIN-04]
requires: ["21-41", "21-12", "21-13", "21-15", "21-17", "21-22"]
provides:
  - "tests/e2e/group-fund.e2e.ts: set up (from the group tab), fund, balances"
  - "tests/e2e/link-safe.e2e.ts: link (a) a factory-made Safe and unlink; link (b) the real Safe, fork mode only"
  - "tests/e2e/helpers/chain.ts: cast, owners, threshold, safeNonce, safeVersion, code, ethBalance, tokenBalance, tokenDecimals, tokenSymbol, receipt, sendFrom, sendEth, mintTestUsdc, createSafeViaFactory, setAutomine, mine, increaseTime, registry, mode, record, e2eRun"
  - "tests/e2e/helpers/treasury.ts: WalletDriver, injectedDriver, seedRunGroups, safeAddressForGroup, openFund, setUpGroupFund, linkExistingSafe, unlinkFund, refreshBalances, balanceText, stampText, approverCount, thresholdSentence, accountId, formatUnits, flow, onScreen"
  - "tests/e2e/seed-e2e.php --groups=<runId>-<network> [--install-relation-plugin]"
  - "tests/e2e/read-fund.php: the group's linked safe_account row, read-only"
  - "tests/e2e/fixtures/known-safes.json"
  - "tests/e2e/evidence-index.mjs and e2e-evidence/INDEX.md"
  - "The results file contract: tests/e2e/.state/results-<network>.json"
affects: ["21-43", "21-44", "21-45", "21-30"]
tech-stack:
  added: []
  patterns: ["cast inside the anvil container for chain reads and dev-account sends", "one results file per network, reset per runId", "a flow() wrapper that records pass or fail with on-screen text and the trace path", "a Playwright JSON report turned into a committed evidence index"]
key-files:
  created:
    - tests/e2e/group-fund.e2e.ts
    - tests/e2e/link-safe.e2e.ts
    - tests/e2e/helpers/chain.ts
    - tests/e2e/helpers/treasury.ts
    - tests/e2e/read-fund.php
    - tests/e2e/fixtures/known-safes.json
    - tests/e2e/evidence-index.mjs
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/e2e-evidence/INDEX.md
  modified:
    - tests/e2e/seed-e2e.php
decisions:
  - "The set-up path is the tab's 'Create a new group fund' card, then 'Set up group fund' on the create page: the tab's empty state has two cards and no primary button (UI-SPEC T1)"
  - "The group fund relation plugin is missing on a fresh install; the seed installs it only on request (LN_E2E_INSTALL_RELATION_PLUGIN=1) and the run records that"
  - "The safe_transaction.description drift (precondition) doesn't touch any 21-42 flow, so the plan ran; the lane DB was left as installed"
  - "fresh3-e2e stayed at the 21-40 identity; no rebuild was needed"
metrics:
  duration: "about 25 minutes"
  completed: 2026-11-07
actuals:
  tokens: 13700    # chars/4 over the added lines (54858 chars)
  tasks: 2
  commits: 4
plan_head_before: 7faf9f78e58672d45ad934f5f4f85c72bf80942d
plan_head_after: a5825abb0d4526142ce32d43723729f44d47af9a
---

# Phase 21 Plan 42: Group fund set-up, funding, balances and linking on the local chains Summary

The group tab's own set-up now has a wallet run. On both local chains the organizer sets up
a 2-of-2 group fund from the group tab, the suite funds it, and "Refresh balances" shows the
chain's values. A Safe made outside the app links and unlinks. The page, the chain and the
database agree at every step. Each flow has its own trace and video, listed in INDEX.md.

Two product bugs block a fresh install. Both are reported below, not fixed. The run went
ahead with one test-site step for the first; the second doesn't touch this plan's flows.

## What was built

- **group-fund.e2e.ts**, three serial tests on "E2E Fund <runId>-<network>":
  - **set up the group fund from the group tab.** Sign in with dev account 0. Open the tab.
    Click "Create a new group fund". The form lists "Wren Organizer (you)" first and
    "Linden Approver" ticked. Choose the run's network, threshold 2, "Set up group fund".
    - The receipt panel shows "Setting up the group fund", then "The group fund is ready."
      and "Open the group fund" within 120 s.
    - The URL is the same 5 s later (no redirect).
    - "Open the group fund": 2 approvers, "Needs 2 of 2 organizers to approve a payment."
    - Database: the group's row is active, on the run's network, with an address.
      Account details show the same full ID.
    - Chain: getOwners is exactly {dev 0, dev 1}, getThreshold is 2, VERSION is 1.4.1, and
      there is code. The stored deployment hash's receipt has status 0x1 and a ProxyCreation
      log from the registry's factory, with topics[1] equal to the address.
  - **fund the group fund.** 0.01 ETH from dev 0. 1,250.5 USDC minted (1250500000 units)
    from dev 9. The chain reads 10^16 wei, 1250500000 units and 6 decimals.
  - **balances come from the chain.** Open the tab, wait 16 s (21-15's 15 s rule), press
    "Refresh balances". The Ether row reads "0.01 ETH" and the USDC row "1,250.5 USDC".
    Both equal the chain reads formatted by the UI-SPEC rule. The stamp reads "Updated just
    now".
- **link-safe.e2e.ts**, two serial tests on "E2E Link <runId>-<network>":
  - **link (a) a Safe made outside the app.** createSafeViaFactory with owners dev 4 and
    dev 5, threshold 2, a random salt, from dev 4. "Link an account you already have",
    network, Account ID, "Link account". The page says "The account is linked. Its balance
    and approvers are shown below." The card shows 2 approvers and "Needs 2 of 2 …",
    matching the chain. Then "Unlink group fund" in its modal: "The group fund was
    unlinked. Its account and money are unchanged." and the empty state.
  - **link (b) the real pre-existing Safe.** Runs only in fork mode. Otherwise it records a
    "skipped" entry and skips with "real pre-existing Safe exists only on a fork of the real
    chain (ruling 2026-11-06)". In fork mode it links the fixture's `existing` Safe,
    refreshes, compares approvers, threshold and the ETH row with the chain, and unlinks.
    Not run yet (no archive RPC key).
- **helpers/chain.ts.**
  - Every read and send is `cast` inside the run's anvil container (from forks-run.json).
    Sends use `cast send --unlocked` from anvil dev accounts. No key exists here.
  - registry() reads the site's active config once per run.
  - mintTestUsdc: local mode uses MockUSDC's public mint. Fork mode impersonates the
    token's masterMinter, gives it gas, runs configureMinter, stops impersonating, then
    mints from dev 9. Not run in fork mode yet.
  - record() follows the results file contract below.
- **helpers/treasury.ts.** The WalletDriver seam (`injectedDriver` is a no-op), the page
  helpers, and `flow()`. flow() records a pass with the page and chain values. On a
  failure it records the on-screen text, the error and the trace path, then rethrows.
- **seed-e2e.php `--groups=<runId>-<network>`.** Load-or-creates the three per-run groups
  (Fund, Link, Pay) as public flexible groups. e2e-organizer and e2e-approver are group
  managers, e2e-member is a member. Prints `LN_E2E_GROUPS={...}` and
  `LN_E2E_RELATION_PLUGIN=present|missing|installed`. Deletes nothing.
- **read-fund.php.** Prints the group's linked safe_account (id, address, network, status,
  threshold, deployment hash) through group_treasury's own service. Read-only.
- **fixtures/known-safes.json.** Per network: `existing`, `safeL2Singleton141` and
  `fallbackHandler141` (from 21-39's vendor files).
- **evidence-index.mjs.** Plain Node. Reads the JSON report and appends a
  "## Run <runId> · <network> · <mode>" block and one row per test to INDEX.md. Paths are
  relative to the phase folder. A skipped fork-only test reads "skipped (fork mode only)".

### The results file contract

- `tests/e2e/.state/results-<network>.json` is one JSON array of
  `{runId, step, at, result, page, chain, finding?}`. result is pass, fail or skipped.
- record() reads, appends and writes the whole array. Entries from another runId are
  dropped first, so the file holds only the latest invocation.
- Steps so far: `set up`, `fund`, `balances`, `link (a)`, `link (b)`. Also
  `relation plugin` when the plugin wasn't there, and `mint` if a mint reverts.

## The site

- fresh3-e2e, unchanged from 21-40: fresh3 ea998a9, safe_smart_accounts 3ee516d,
  group_treasury 5df7a87, siwe_login e929122. No rebuild: no flow needed newer product
  code.
- **One change to its data, beyond the per-run groups:** the seed installed the
  group_safe_account:safe_account relation plugin on flexible_group (Deviation 2). It stays
  until the next `build.sh --reinstall`.
- Groups: the per-run Fund, Link and Pay groups of each run. Rows from the dry runs stay.

## How it was verified

- **Preconditions:**
  - @playwright/test 1.63.0 present. 21-22-SUMMARY exists. The fixture module isn't
    enabled. Both registry configs exist (`config:get`, chain ids 11155111 and 84532).
  - The drift check did **not** print OK: `safe_transaction.description: column
    safe_transaction.description missing`. See Deviation 1.
- **Task 1 verify** (chain up, `-g "group tab"`, chain down): exit 0, `1 passed`. It
  passed first with the plugin step, then again on the exact verify (tracer gate).
- **Task 1 acceptance:** the jq check on results-ethereum_sepolia.json is `true`. The
  chain id and factory grep prints 0 for group-fund.e2e.ts and treasury.ts (and for
  link-safe.e2e.ts).
- **Task 2 verify** (both chains, run 20261107T044706Z): exit 0.
  - Each chain id: `4 passed`, `1 skipped`, about 38 s.
  - INDEX.md has 10 rows for the run, 8 of them local-mode flows with a trace and a video.
- **Task 2 acceptance:**
  - The results jq check is `true` for both networks.
  - link (b) reads "skipped (fork mode only)" on both chain ids.
  - `git check-ignore -q` holds for a recorded trace.zip. INDEX.md is tracked.
- **Whole suite afterwards** (SIWE, the 11 guard cases, the 5 new tests, on Ethereum
  Sepolia): `16 passed`, `1 skipped`. The 21-41 tests are unchanged.
- **Values seen** (Base Sepolia, the same on Ethereum Sepolia): the set-up Safe had 2
  owners and threshold 2. Balances read "0.01 ETH" and "1,250.5 USDC". Link (a) read
  "Needs 2 of 2 organizers to approve a payment."
- The verify run's results files are copied to
  `e2e-evidence/runs/20261107T044706Z/` (gitignored). The live files now hold the
  whole-suite run.

## Deviations from Plan

### Precondition

**1. The drift precondition was unmet; the plan ran anyway**
- **Found:** before Task 1. `check-entity-column-drift.php` printed
  `safe_transaction.description: column safe_transaction.description missing`.
- **Why it ran:** no 21-42 flow writes a safe_transaction. The only writers are the
  propose form and the role-change helpers. The helpers act only when a group already has
  a fund, and the seed sets roles before any fund exists. The tab only runs an id query.
- **Not done:** the column wasn't added on the lane site. That would hide the bug from
  21-43 (see Findings, bug B).

### Test-site step

**2. The relation plugin is installed by the seed, on request**
- **Found:** Task 1, first run with the flag off. The set-up form's submit failed (bug A).
- **What:** `seed-e2e.php --install-relation-plugin` installs the plugin the way
  GroupTreasuryKernelTestBase does. It runs only with LN_E2E_INSTALL_RELATION_PLUGIN=1. The
  run then records a `relation plugin` finding. Task 1's green run used the flag. The
  verify runs didn't need it: the plugin was already there.
- **Evidence of the failure:** `e2e-evidence/runs/flagoff-20261107T0441Z/` (trace, video,
  screenshot, results).
- **Remove it** once the product installs the plugin.

### Auto-fixed issues

**3. [Rule 3 - Blocking] The tab has no "Set up group fund" button**
- **Issue:** the plan says the tab's primary button is "Set up group fund". The tab's
  empty state is two cards, "Link an account you already have" and "Create a new group
  fund", and no primary button (UI-SPEC T1). "Set up group fund" is the create page's
  submit.
- **Fix:** the test clicks "Create a new group fund", then "Set up group fund". The
  set-up still starts from the group tab.
- **Commit:** b6aa8af

**4. [Rule 1 - Bug] The create page's h1 isn't "Set up the group fund"**
- **Issue:** the h1 is the route title, "Set up group fund" (U36). UI-SPEC T4 asks for
  "Set up the group fund". The spec contradicts itself.
- **Fix:** the test accepts either h1 and checks the form by its intro sentence. The h1
  goes to the results file. Copy note for 21-29.
- **Commit:** b6aa8af

**5. [Rule 1 - Bug] `cast calldata` got the RPC URL as two more values**
- **Issue:** cast() appended `--rpc-url` to every call. calldata failed with "encode
  length mismatch: expected 8 types, got 10".
- **Fix:** offline subcommands get no RPC URL.
- **Commit:** a5825ab

**6. [Rule 1 - Bug] Two "Unlink group fund" buttons in the modal**
- **Issue:** Drupal's dialog copies the form's buttons into its button pane and hides the
  originals. The role locator matched both.
- **Fix:** the helper clicks the one in `.ui-dialog-buttonpane`.
- **Commit:** a5825ab

### Other notes

- **read-fund.php is a new file** not in the plan's file list. It reads through
  group_treasury's service, so no relationship table join is guessed.
- **One SIWE flake.** The very first run failed at sign-in: "SIWE sign-in refused by the
  site: Error message × Failed to fetch". It didn't come back in about ten later sign-ins.
  A browser-side network error, probably the first request after the seed. Watch for it
  in 21-43.
- **No eth_signTypedData_v4 case yet.** The deploy is a send. Link and refresh don't sign.
  21-43's approvals will be the first.
- **The receipt panel's "Open the group fund" lands on the tab** with `?check_logged_in=1`
  in the URL after a refresh. Harmless.
- `commits: 4` is the ledger count. Two are this plan's (b6aa8af, a5825ab). Two are other
  lanes' (e32df43, 1f8588f).

## Findings for the orchestrator (not fixed)

**Bug A: a fresh install can't set up or link a group fund.**
- **What:** nothing installs the `group_safe_account:safe_account` relation plugin on
  flexible_group. group_treasury's README lists it as a manual step. A fresh install has
  only the invitation, membership, event, topic and membership-request relation types.
- **Effect:**
  - "Set up group fund" fails at submit. The log says "Failed to set up a group fund:
    Drupal\Component\Plugin\Exception\PluginNotFoundException: Plugin ID
    'group_safe_account:safe_account' was not found."
  - **The page shows nothing.** The button comes back. No message appears (screenshot
    in the flag-off evidence). The organizer can't tell what happened.
  - Linking calls the same addTreasury(), so it fails the same way.
- **Where to fix:** at install, in localnodes_web3 (or group_treasury /
  social_group_treasury). For example a `config/install` relationship type, or install it
  in hook_install. Separately: the AJAX submit's error message doesn't reach the page.
- **Step:** set up. **Trace:**
  `e2e-evidence/runs/flagoff-20261107T0441Z/group-fund.e2e.ts-group-fu-ecf7c-oup-fund-from-the-group-tab-e2e/trace.zip`.

**Bug B: a fresh install has no safe_transaction.description column.**
- **What:** `safe_smart_accounts_schema()` (hook_schema) defines the `safe_account` and
  `safe_transaction` tables. Its safe_transaction has no `description` column, but the
  entity's base fields do (since 06de8ae). Core doesn't create an entity table that
  hook_schema already made.
- **Evidence:** fresh3-e2e was installed fresh on 2026-11-07. `SHOW COLUMNS FROM
  safe_transaction` has no description. The drift check reports it.
- **Effect:** every proposal insert fails ("Unknown column 'description'", as in Run 1b
  step c). **This blocks 21-43** and any production proposal.
- **Where to fix:** safe_smart_accounts. Content entity tables shouldn't be in hook_schema
  at all (or at least add the column there).
- The drift script's header ("Fresh installs are not affected") is wrong.

**Copy note for 21-29:** the create page's h1 (Deviation 4).

## Open decisions

1. **The plugin step (Deviation 2).** Options:
   - (a) keep the opt-in seed step until the product fix lands, then remove it;
   - (b) the main lane fixes bug A first, and 21-42 runs again on a reinstalled site.

   Recommendation: (a). The finding is recorded, and 21-44 and 21-30 reinstall the site
   anyway.
2. **Bug B before 21-43.** 21-43's payments need the column. Recommendation: the main lane
   fixes it in SSA first. Then `build.sh --reinstall` fresh3-e2e on the new HEADs.

## Known Stubs

None.

## Threat Flags

None beyond the plan's register.
- T-21-112: link (b) is skipped outside fork mode. The site routes only .test requests to
  the local chains.
- T-21-113: every step's page and chain values are in the results file. Failures carry the
  text and the trace path.
- T-21-130: traces and videos stay under the gitignored e2e-evidence/runs/.

## Disk, load and timing

- Disk: 40 GB free at the start and at the end. The evidence so far is 24 MB.
- Load: the 1-minute average peaked at 4.1.
- One spec pair on one chain id takes about 40 s (set-up 9 s, balances 18 s with the 16 s
  wait).

## Resume notes (e2e lane)

- 21-43 is next. Not started.
- **Before 21-43:** bug B must be fixed and the site reinstalled, or every proposal fails.
  `bash tests/e2e/site/build.sh --reinstall` (about 100 s), then record the identity SHAs.
  After a reinstall the relation plugin is gone again: set
  `LN_E2E_INSTALL_RELATION_PLUGIN=1` until bug A is fixed.
- If you rebuild on fresh3 8f21fb0 or later, settings.php routes .test through
  `$settings['safe_rpc_urls']` (SSA 1f055c7 reads it). Keep build.sh's RPC trim until a
  rebuild on those commits has run.
- fresh3-e2e is running at the 21-40 identity. No anvil chain is running.
- Run the group fund specs from fresh3-work:
  ```
  bash tests/e2e/fork/fork.sh up all
  LN_E2E_NETWORK=ethereum_sepolia npx --no-install playwright test -c tests/e2e/playwright.config.ts group-fund.e2e.ts link-safe.e2e.ts
  bash tests/e2e/fork/fork.sh down all
  ```
- 21-43 should seed with `seedRunGroups(runId, network)` and use the `pay` group, so its own
  set-up never meets an existing fund.
- Reuse `flow()`, `setUpGroupFund()` and the chain helpers. The approvals will be the first
  eth_signTypedData_v4 calls through the test wallet.

## Self-Check: PASSED

Commits b6aa8af and a5825ab are on HEAD and pushed. All eight created files and the
modified seed exist.
