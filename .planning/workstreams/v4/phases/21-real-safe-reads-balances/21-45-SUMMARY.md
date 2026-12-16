---
phase: 21-real-safe-reads-balances
plan: 45
subsystem: e2e-test-infrastructure
status: complete
tags: [e2e, synpress, metamask, anvil, base-sepolia, CHAIN-02, CHAIN-03]
requires: ["21-43"]
provides:
  - "tests/e2e-live: Synpress 4.1.2 (exact pin) + typescript 5.9.3, lockfile with integrity hashes, scripts off"
  - "tests/e2e-live/local-anvil.e2e.ts: real MetaMask 13.13.1 through SIWE, set-up, propose, two approvals and send on the local 84532 chain"
  - "tests/e2e-live/metamask-steps.ts: our MetaMask 13.13.1 steps (accounts, network, prompts)"
  - "tests/e2e-live/cache-local.ts: the MetaMask profile cache built behind the host block"
  - "tests/e2e-live/live-sepolia.e2e.ts + playwright.config.ts + wallet-setup/live + cache-live.ts: the CI-only live-Sepolia suite (Task B), refused outside CI"
  - "tests/e2e-live/stubs/tx-sentinel-networks.json: the one local MetaMask service stub"
  - "tests/e2e-live/scripts/lock-age-check.sh (+ self-test): lockfile age check that resolves npm aliases"
  - "e2e-evidence/SYNPRESS.md"
affects: ["21-30", "21-46"]
tech-stack:
  added: ["@synthetixio/synpress 4.1.2 (tests/e2e-live only)", "typescript 5.9.3 (tests/e2e-live only)", "MetaMask 13.13.1 extension (downloaded by Synpress, sha256 recorded)"]
  patterns: ["own browser launch and fixtures around Synpress", "MetaMask service calls answered locally with context.route on the service worker", "per-test diagnostics: requests, failures, console, JSON-RPC methods"]
key-files:
  created:
    - tests/e2e-live/package.json
    - tests/e2e-live/package-lock.json
    - tests/e2e-live/browser-args.ts
    - tests/e2e-live/cache-local.ts
    - tests/e2e-live/local.config.ts
    - tests/e2e-live/local-global-setup.ts
    - tests/e2e-live/local-anvil.e2e.ts
    - tests/e2e-live/metamask-steps.ts
    - tests/e2e-live/wallet-setup/local/anvil-local.setup.ts
    - tests/e2e-live/stubs/tx-sentinel-networks.json
    - tests/e2e-live/scripts/lock-age-check.sh
    - tests/e2e-live/scripts/lock-age-check.test.sh
    - tests/e2e-live/scripts/fixtures/alias-lock.json
    - tests/e2e-live/playwright.config.ts
    - tests/e2e-live/live-global-setup.ts
    - tests/e2e-live/wallet-setup/live/live.setup.ts
    - tests/e2e-live/cache-live.ts
    - tests/e2e-live/live-sepolia.e2e.ts
    - tests/e2e-live/scripts/live-suite-check.sh
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/e2e-evidence/SYNPRESS.md
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/21-45-HANDOFF.md
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/21-45-MM-SETUP-RCA.md
  modified:
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/21-45-PLAN.md
decisions:
  - "typescript 5.9.3 added as tsup's optional peer (orchestrator ruling, option a)"
  - "Synpress does download, extension id, defineWalletSetup and import; our steps do the rest, because Synpress 4.1.2's selectors don't match MetaMask 13.13.1 (ruling, path 2)"
  - "MetaMask's local network uses http://localhost:18546: MAP * ~NOTFOUND also catches 127.0.0.1; the rules are unchanged"
  - "One local stub: tx-sentinel /networks answered with {} (ruling); nothing leaves the box"
metrics:
  completed: 2026-11-08
actuals:
  tasks: 2
  commits: 9
plan_head_before: e831e154064ec4e89877ce87ccd9af6788149288
---

# Phase 21 Plan 45: real MetaMask on the local 84532 chain and the CI-only live-Sepolia suite (Tasks A and B done)

Task A is done. Real MetaMask 13.13.1 went through the whole kept flow on the local chain with
chain id 84532, on fresh3.test only, and the payment reached "Sent".
Task B, the CI-only live Sepolia suite, was done on 2026-11-08 (see the Task B addendum at the
end). Both tasks are done, so 21-45 is complete.

## Task A: the run that counts

**Run 20261107T095112Z: 7 passed, 0 failed.** Evidence: `e2e-evidence/runs/20261107T095112Z/synpress/`
(a trace and videos for every step; the table is in `e2e-evidence/SYNPRESS.md`).

- **Host block:** a fetch to sepolia.infura.io failed; the site's ethers file on the CDN loaded.
- **SIWE sign-in (dev 0):** MetaMask's connect prompt, then its sign-in request.
- **Group fund set-up:** MetaMask's transaction prompt; fund
  `0xf6d8Ea4E42148FC8c8E6407792F994183775A14e`, "The group fund is ready.", row `active`.
- **Propose:** "Payment proposed. Organizers can now approve it." and "Approved by 0 of 2. Needs 2."
- **Approve (organizer, Account 1):** a typed-data signature; "You approved this payment." and
  "Approved by 1 of 2."
- **Approve (approver, Account 2):** account switched in MetaMask; "Approved by 2 of 2."
- **Send:** MetaMask's transaction prompt; "Payment sent.", then "Sent" after a reload. The
  Safe's nonce went 0 to 1, and the recipient gained exactly 10^15 wei.

The assertions are as strict as 21-43's payments suite (orchestrator check).

## The stub

- `GET https://tx-sentinel-ethereum-mainnet.api.cx.metamask.io/networks` is answered with `{}`
  (`tests/e2e-live/stubs/tx-sentinel-networks.json`), via `context.route` on MetaMask's
  service worker. 122 hits in the run.
- Why it's needed: after Confirm, MetaMask's publish hook asks this service whether the chain
  supports send bundles. Behind the host block the request fails, and MetaMask then fails the
  send with -32603 "Failed to fetch" before broadcasting. `{}` means "no sentinel features",
  so MetaMask sends through the chain's own RPC. Full root cause: `21-45-MM-SETUP-RCA.md`.

## Versions and checks

- MetaMask 13.13.1, zip sha256 `2a38fc72d6072d4ae0bdb460840eb6f8a1e916f70a6510f8e1728a79ea9bd747`.
- Synpress 4.1.2 and typescript 5.9.3, exact pins, `--before` 14 days, `--ignore-scripts`,
  `--legacy-peer-deps`. The orchestrator's package check PASSED (verbatim in SYNPRESS.md).
- Lockfile age check: the fixed script passes (421 packages before the cutoff). The plan's inline
  check fails only on three npm aliases (see Deviation 2).
- The anvil phrase is in one file only. No other seed-shaped or key-shaped string is in
  tests/e2e-live.

## Deviations

1. **Our own MetaMask steps.** Synpress 4.1.2's account, network and prompt selectors don't match
   MetaMask 13.13.1. Its new accounts page is always on: `isMultichainAccountsFeatureEnabled()`
   returns true for version 2 whatever the flags say, so the flag approach was ruled out.
   - Synpress still does the download, the extension id, `defineWalletSetup` and the import.
   - `metamask-steps.ts` does unlock, add and switch account, add network, and the prompts.
2. **The plan's lockfile age check had an alias bug.** It looked npm aliases up by their key.
   It's fixed in `scripts/lock-age-check.sh`, with a self-test (2fa80e6).
3. **127.0.0.1 is caught by the host block.** `MAP * ~NOTFOUND` maps the IP literal too, so
   MetaMask's local RPC is `http://localhost:18546`. The rules are unchanged. The plan's
   interfaces now carry the note.
4. **"Open wallet" bypass.** MetaMask's last onboarding button waits for its backend; the setup
   opens `home.html` directly.
5. **Typing flake.** Synpress sometimes drops a letter of the phrase; the cache build tries up
   to three fresh profiles.
6. **Account names.** MetaMask names the second account "Account 2" itself, not "Dev 1".
7. **Own cache build and browser launch.** Synpress's own launch ignores our arguments and
   video settings, so both are ours, around Synpress's exported pieces.
8. **One local stub** for tx-sentinel `/networks` (ruled).

## Findings

- **Product (main lane, test-first):** `repos/safe_smart_accounts/js/wallet-errors.js`
  reports a wallet-side failure with no hash as "Something went wrong on our side, and nothing
  was sent." (`classify()` line 83, `message()` line 171). See the RCA.
- **Expected behind the block:** MetaMask warned "Because of an error, we couldn't check for
  security alerts" on deploy, both approvals and send (Blockaid unreachable). Sign-in showed no
  warning.
- **Phase 25 item:** the SIWE message names chain 1 while the wallet is on 84532 (not asserted).

## Task B

Done 2026-11-08. See the Task B addendum at the end.

## Commits (21-45)

- 6ed4288: work in progress, Task A files.
- 2fa80e6: the lockfile age check that resolves npm aliases.
- 33b65a2: the typescript pin and the cache build behind the block.
- f2d7a9f: our MetaMask steps and the deferral.
- 863a88a: the set-up root cause, SYNPRESS.md and the host-block note.
- 1e8b196: the local sentinel stub and the fixed assertions.
- The commit adding this SUMMARY.

`commits: 7` counts these. `git rev-list` from `plan_head_before` also counts other lanes'
commits on main, so it's not used here.

## State

- fresh3-e2e is running (for 21-30's Run 2). Its identity: fresh3 e831e15, SSA 54d11ec,
  GT dafd010, siwe_login e929122, installed 2026-11-07T08:24:27Z.
- No anvil chain is running.
- ROADMAP not updated by this lane: the phase orchestrator owns it (21-45 is complete after the
  Task B addendum).

## Self-Check: PASSED

All the files listed above exist, the six earlier commits are on main, and SYNPRESS.md indexes
run 20261107T095112Z with seven video rows, the package check and the zip sha256.

---

## Task B addendum (2026-11-08, lane fresh3-p21b)

The CI-only live-Sepolia suite is written, committed and checked on desktop-dev, as far as a
machine without the key can check it. It never ran here, and it never runs with a seed outside
CI. Its first run is the nightly workflow from 21-46.

### What was built

- `playwright.config.ts`: `live-sepolia.e2e.ts` only, 1 worker, no retries, 600 s timeout;
  trace, video and screenshots off; base URL from `LN_LIVE_BASE_URL`, default
  `http://localhost:8080`.
- `live-global-setup.ts`: refuses with "live suite refused: CI only" unless `GITHUB_ACTIONS` is
  `true`. Then it refuses unless the base URL host is `localhost` or ends in `.test`.
- `wallet-setup/live/live.setup.ts`: `defineWalletSetup` with the password from
  `SYNPRESS_WALLET_PASSWORD`. Inside the function only, it reads `SYNPRESS_SEED_PHRASE`, refuses
  an empty value or a bad word count (the count only, never the words) and imports the phrase.
  It is the only file that names the seed variable.
- `cache-live.ts`: Task A's own cache build without the host block. It refuses outside CI, checks
  that Synpress pins MetaMask 13.13.1 and that the zip's sha256 is the recorded
  `2a38fc72…bd747`, and tries up to three fresh profiles. It logs no page text and saves no
  screenshot, and on the last failure it rethrows the first error line only, because a full
  Playwright call log could echo what was typed.
- `live-sepolia.e2e.ts`: one serial test, "live Sepolia: sign in, set up, fund, pay", with
  Task A's MetaMask prompt steps and our own browser launch (no host block, no video, no trace).
  Its steps: SIWE sign-in; check that MetaMask's account is `LN_LIVE_WALLET_ADDRESS`; put the
  site on Ethereum Sepolia; check that the wallet holds more than 0.005 ETH; set up the group
  fund with threshold 1 (up to 5 minutes for "The group fund is ready."); fund it with 0.0002
  ETH through `window.ethereum` `eth_sendTransaction` and wait for the receipt over
  `LN_LIVE_RPC_URL`; propose 0.0001 ETH to the wallet; approve; send and wait for "Sent";
  "Refresh balances", where the Ether row must equal a Node-side `eth_getBalance` formatted by
  the UI-SPEC rule, and must be "0.0001 ETH". The page steps are the shared treasury helpers
  (page-level only). The registry label and currency come from localnodes_web3's YAML in the
  checkout, never from drush.
- `package.json`: scripts `list`, `e2e` (Playwright by its root path) and `cache`
  (`node cache-live.ts`).
- `scripts/live-suite-check.sh`: the local checks below.

### Verify results (desktop-dev, no secret in the environment)

- Plan verify (`npm run list` lists live-sepolia.e2e.ts; `env -u GITHUB_ACTIONS npm run e2e`
  fails with "live suite refused: CI only"): **pass**. The list prints 1 test in 1 file. The
  refused run printed no "Running" line.
- `bash tests/e2e-live/scripts/live-suite-check.sh`: **OK**. It covers the list, the CI-only
  refusal, a `GITHUB_ACTIONS=true` run against `https://cascadia.localnodes.xyz` (refused: "is
  not localhost or a .test host"), and the cache build refused outside CI (no profile left). It
  also checks where the seed variable is named and that the live config records nothing.
- Acceptance: `grep -cE SYNPRESS_SEED_PHRASE` prints 0 for live-sepolia.e2e.ts,
  playwright.config.ts, local.config.ts and local-anvil.e2e.ts; `grep -c GITHUB_ACTIONS
  playwright.config.ts` is 1; no caret pins. The anvil phrase is still in one file only. No other
  seed-shaped or key-shaped string is in tests/e2e-live.
- `tsc --noEmit` (the installed 5.9.3, bundler resolution) on the new files: no errors except the
  two-Playwright-copies type identity mismatch that Task A's files show too (Synpress's types
  come from its own playwright-core copy; at run time there is one, the root's).
- `sepoliaEntry()`'s patterns, run against the real YAML: label "Ethereum Sepolia", chain id
  11155111, Ether, ETH, 18.
- Lane setup for these checks: `npm ci --ignore-scripts` at the root and
  `npm ci --prefix tests/e2e-live --ignore-scripts --legacy-peer-deps`, from the committed
  lockfiles (no new package).

### Deviations (Task B)

1. **The switch to Ethereum Sepolia is in the spec, not in the wallet setup.** It's a
   `wallet_switchEthereumChain` request from the site's page after sign-in, followed by a check
   that `eth_chainId` is `0xaa36a7`. Why: our MetaMask steps have no network picker, Synpress
   4.1.2's network selectors don't match MetaMask 13.13.1, and MetaMask 13 keeps a network per
   site. The site never asks to switch: `safe-sdk-manager.js isCorrectNetwork()` only checks.
   Unproven until the first CI run.
2. **`cache` is `node cache-live.ts`, not Synpress's CLI** (Task A deviation 7 carried
   forward), plus the zip sha256 pin.
3. **The password is read when the setup module loads.** `defineWalletSetup` takes it as an
   argument. The seed is read only inside the function, and nothing throws at load, so
   `--list` works with no secret.
4. **Helpers copied, not shared:** `signInWithMetaMask` (without the display-name check) and
   `metaMaskDriver` are copied from local-anvil.e2e.ts. A refactor of Task A's files couldn't be
   re-run in this lane (no DDEV).
5. **Extra checks beyond the plan:** the host refusal in CI, the cache-build refusal, the wallet
   address check against `LN_LIVE_WALLET_ADDRESS`, and the wallet balance floor.

### Archive-only tests

None. The suite reads balances at `latest` and fresh receipts only, so nothing is skipped for
want of an archive RPC.

### Commits (Task B)

- fdbe316: test(21-45): local checks for the CI-only live suite (RED: the suite isn't written yet).
- b0b2d02: test(21-45): live-Sepolia Synpress suite, CI only.

`commits: 9` counts Task A's 7 (including its summary commit) and these 2. The commit adding
this addendum is not counted.

### Self-Check (Task B): PASSED

The six Task B files exist, both commits are ancestors of HEAD, and live-suite-check.sh passes.

