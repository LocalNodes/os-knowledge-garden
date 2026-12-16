# 21-45 handoff: Task A is done; Task B is open (CI only) (2026-11-07)

## Gap closed: Task A reached "Sent" with real MetaMask

- Run **20261107T095112Z**: all seven steps passed with real MetaMask 13.13.1 on the local
  84532 chain, fresh3.test only: host block, SIWE sign-in, group fund set-up, propose, approve
  (organizer), approve (approver), send ("Sent"; nonce 0 to 1; exactly 10^15 wei received).
- One local stub: MetaMask's tx-sentinel `/networks` answered with `{}` (SYNPRESS.md).
- The **known-gap note below is closed.** R-D's "real wallet prompts" evidence is in place.
- Task A is back in Phase 21 (21-45-SUMMARY.md). The follow-up todo is resolved and moved to
  `.planning/todos/done/`.
- Task B (live Sepolia, CI only) is still open. ROADMAP doesn't count 21-45 complete yet.

*Earlier history follows.*

## (Superseded) Task A deferral

## The one extra cycle (2026-11-07, run 20261107T094421Z): the deferral stands

- A local stub for MetaMask's tx-sentinel `/networks` (`{}`, via `context.route` on the
  service worker; host block unchanged) let **group fund set-up pass with real MetaMask**.
- The run then failed at **propose, on a test assertion** (wrong locator; the page was right).
  Approvals and send didn't run. So "Sent" wasn't reached, and the deferral and the todo stand.
- The assertions are fixed in the spec but **not run** (one cycle only). The next attempt needs
  no rebuild: run the recording with the current cache.
- **Known gap, updated:** real-MetaMask evidence now covers the host block, SIWE sign-in and
  group fund set-up. Propose, the two approvals and send are still covered only by the
  injected-wallet 21-43 runs.
- Stub details: `e2e-evidence/SYNPRESS.md`. Cycle write-up: the end of `21-45-MM-SETUP-RCA.md`.
- fresh3-e2e is left running for 21-30's Run 2; the anvil chain this cycle started is stopped.

## Root cause of the set-up failure (2026-11-07, 2 runs)

Full write-up: `21-45-MM-SETUP-RCA.md`. In short:
- MetaMask's `eth_sendTransaction` returns `-32603 "Failed to fetch"`. Right after Confirm,
  MetaMask 13.13.1 fetches `tx-sentinel-ethereum-mainnet.api.cx.metamask.io/networks`; the host
  block stops it, and MetaMask gives up before broadcasting. Nothing reached the chain (dev 0's
  nonce unchanged, empty mempool).
- The deploy code is fine: right chain (0x14a34), same anvil node.
- A product fix for the main lane, test-first: `repos/safe_smart_accounts/js/wallet-errors.js`.
  `classify()` (line 83) and `message()` (line 171) show a wallet-side failure as "Something
  went wrong on our side, and nothing was sent."

**Host block note.** 127.0.0.1 is caught by `MAP * ~NOTFOUND` too, so the local RPC is
`http://localhost:18546`. The rules are unchanged. The same note is now in 21-45-PLAN.md's
interfaces and in `e2e-evidence/SYNPRESS.md`.

## Deferred (orchestrator ruling, path c)

The ruling allowed 4 build cycles in total. All 4 are used. The recording isn't complete, so
Task A is deferred out of Phase 21. Task B was not started (CI only, never run locally).

**Known gap.** Ruling R-D's "real wallet prompts" evidence is weakened. Real MetaMask is on
record only for the host block and the SIWE sign-in. The flows themselves are covered by the
21-43 injected-wallet runs: run 20261107T083751Z reaches "Sent" on both chains, with page,
chain and database agreeing (21-43-RERUN.md).

**Follow-up todo:** `.planning/todos/pending/2026-11-07-metamask-recording-local-84532.md`.

### Path 1: the feature-flag theory (failed, from the code, 0 cycles)

- MetaMask asks for its remote flags at
  `https://client-config.api.cx.metamask.io/v1/flags?client=…&distribution=…&environment=…`
  (background-2.js, `@metamask/remote-feature-flag-controller`, `fetchRemoteFeatureFlags()`).
  The answer is an array of objects, merged.
- The full-page Accounts list is the "multichain accounts state 2" UI. Its flag is
  `enableMultichainAccountsState2` (common-14.js, `ui/selectors/multichain-accounts/feature-flags.ts`).
- But the check ignores the flag for state 2. In common-12.js
  (`shared/lib/multichain-accounts/remote-feature-flag.ts`):
  `isMultichainAccountsFeatureEnabled=(e,t)=>{…;return t===i||n()}`, where `i` is
  FEATURE_VERSION_2. For version 2 it returns true whatever the flags say.
- So no flag answer can bring back the popover that Synpress expects. I didn't build a flag
  JSON or a route, because the code shows it can't work.

### Path 2: our own steps (4 cycles, partly working)

**Which steps are Synpress's and which are ours:**
- Synpress: the extension download (`prepareExtension`), the extension id
  (`getExtensionId`), `defineWalletSetup`, and the wallet import (`importWallet`).
- Ours (`tests/e2e-live/metamask-steps.ts`, MetaMask's own test ids from the 13.13.1 bundle):
  - unlock;
  - add account ("Add account" on the Accounts list; MetaMask names it "Account 2");
  - switch account;
  - add the network ("Add a custom network": name, "Add RPC URL", chain id, symbol, Save);
  - every prompt: connect (`confirm-btn`), signatures and transactions
    (`confirm-footer-button`), alerts, scroll-to-bottom, and older pages
    (`page-container-footer-next`).
- Also ours: opening the wallet past "Open wallet" (see below), the cache build and the
  browser launch.

**The cycles:**
1. Exploration on the half-built profile, chain up. "Add account" and account switching
   work. The network form is a modal on the home page. `page.evaluate` is blocked on
   extension pages (LavaMoat scuttling), so the steps use locators only.
2. Cache build: the network form's test ids sit on wrappers, not inputs. Fixed (fill the
   inner input).
3. Cache build: "Could not fetch chain ID. Is your RPC URL correct?" Cause: the host block's
   `MAP * ~NOTFOUND` also catches the IP literal 127.0.0.1. A probe page outside MetaMask got
   ERR_NAME_NOT_RESOLVED for `http://127.0.0.1:<port>`, and loaded `http://localhost:<port>`.
   Fixed by using `http://localhost:18546` as the RPC; `EXCLUDE localhost` is already in the
   rules. The rules themselves are unchanged. The plan assumed the IP literal needs no name;
   that's wrong.
4. Cache build, then the recording (run 20261107T092010Z):
   - the cache built on the first attempt;
   - **host block: pass.** A fetch to sepolia.infura.io failed ("Failed to fetch"); the
     ethers file on cdn.jsdelivr.net loaded (status 200, 522,092 bytes);
   - **SIWE sign-in (dev 0): pass**, through real MetaMask: connect (`confirm-btn`), then the
     signature (`confirm-footer-button`). No MetaMask warning lines;
   - **set up: fail** after 3.7 minutes. The panel stayed on "Waiting for your approval /
     Confirm it in your wallet." and showed "Something went wrong on our side, and nothing
     was sent.":
     - MetaMask had a transaction (its log shows a `transaction-added` event);
     - the site made no update-deployment POST after `GET /safe-accounts/18/configuration`;
     - I couldn't find the root cause without another cycle (see the todo);
   - propose, both approvals and send didn't run (serial).
   - Evidence: `e2e-evidence/runs/20261107T092010Z/synpress/` (trace, videos of every page,
     `results-synpress.json`).

**Not a product bug as far as I can tell.** The same set-up passes with the injected wallet
on both chains. The failure sits between MetaMask 13.13.1 behind the host block and the site's
deploy JavaScript, and I couldn't narrow it down further.

### Other facts from this round

- MetaMask 13.13.1 zip sha256: `2a38fc72d6072d4ae0bdb460840eb6f8a1e916f70a6510f8e1728a79ea9bd747`.
- MetaMask's backend calls fail behind the block, by design: remote flags ("Feature flag
  endpoint is unreachable"), exchange rates, snap market data, backup-and-sync sign-in. None
  of these blocked the SIWE sign-in.

---

*The earlier update (Synpress selector drift) follows.*

# 21-45 handoff: Task A is blocked again, now on Synpress versus MetaMask 13.13.1 (2026-11-07)

## Update after the orchestrator's rulings (later on 2026-11-07)

Task A still hasn't recorded anything. The package blocker is solved. A new one is not.

**Done:**
- **typescript 5.9.3** (ruling 1, option a). It's an exact-pinned devDependency in
  tests/e2e-live only, installed with the same flags (scripts off). Reason: typescript is an
  optional peer of tsup 8.0.2, and `--legacy-peer-deps` leaves it out.
  - Lockfile entry: version 5.9.3, `dev: true`, integrity
    `sha512-jl1vZzPDinLr9eUt3J/t7V6FgNEw9QjvBPdysz9KfQDD41fQrC2Y4vKQdiaUpFT4bXlb1RHhLpp8wtm6M5TgSw==`,
    the value the orchestrator checked.
  - Synpress now loads.
- **The age check** (ruling 2) is fixed in its own commit (2fa80e6):
  - `tests/e2e-live/scripts/lock-age-check.sh` looks up an alias by `.name`;
  - `lock-age-check.test.sh`: an aliased package younger than the floor fails, and an older
    one passes;
  - the mutant (key lookup) fails the self-test;
  - the real lockfile passes: 421 packages before the cutoff.
- **MetaMask 13.13.1** (ruling 3) is downloaded from MetaMask's GitHub release:
  - URL: `https://github.com/MetaMask/metamask-extension/releases/download/v13.13.1/metamask-chrome-13.13.1.zip`
  - **zip sha256: `2a38fc72d6072d4ae0bdb460840eb6f8a1e916f70a6510f8e1728a79ea9bd747`**
  - extension id `nhlkdafjjplocjnnlgiknobmjjokclef`.
- **Behind the host block**, MetaMask imports the anvil phrase, sets its password and opens
  its home page ("Account 1").

**Worked around (our files only, nothing in node_modules):**
- **"Open wallet" does nothing behind the block.** MetaMask's last onboarding button first
  signs in to MetaMask's backend for backup and sync. The block stops that (console: "failed
  to generate nonce: Failed to fetch", six times). The wallet is ready anyway, so the setup
  opens `home.html` directly and unlocks. The block was not loosened.
- **The phrase sometimes loses a letter.** Synpress types it with a 10 ms key delay. In
  about one build in three, word 2 came out as "est", and MetaMask refused the phrase.
  `cache-local.ts` now tries up to three fresh profiles.
- `cache-local.ts` also closes MetaMask's second onboarding tab, logs MetaMask's console
  errors and failed requests, and saves screenshots when the setup fails (in the gitignored
  `.cache-synpress/`).

**The new blocker: Synpress 4.1.2's selectors don't match MetaMask 13.13.1's screens.**
- `metamask.addNewAccount("Dev 1")` fails the same way on three fresh profiles:
  `waiting for locator('.multichain-account-menu-popover [data-testid="multichain-account-menu-popover-action-button"]')`.
  MetaMask 13.13.1 shows a full-page "Accounts" list (`#account-list`, with "Add account"
  and "Add wallet") instead of the popover Synpress expects.
- Synpress's `switchAccount` and `importWalletFromPrivateKey` use the same popover, so
  they'll fail the same way.
- Read-only probes (nothing run against them):
  - The popover test ids are still in the 13.13.1 bundle. So the new page may be the
    default, or a feature flag. I couldn't tell which: the block stops MetaMask's remote
    config, and the background worker's requests aren't visible to the page listener. The
    failed requests the page saw were on-ramp-content.api.cx.metamask.io and chainid.network.
  - Synpress's typed-data signature selectors (`signature-request-scroll-button`,
    `signature-sign-button`, `request-signature__sign`) are absent from the 13.13.1 bundle.
    Its confirm button `page-container-footer-next` is present, but so is the newer
    `confirm-footer-button`. So approvals and the SIWE signature may break next.
  - `choose-account-list__list-check-box` (connect page) is present.
  - The gas-setting selectors are absent, but `confirmTransaction` uses "site" gas, which
    doesn't touch them.
- The plan says a Synpress helper failure is stop-and-report. I made five fix passes on the
  cache build and stopped there. I didn't hand-roll MetaMask's account screens.

**Decision needed. Options:**
- **(a) Let this lane drive the drifted MetaMask screens with its own steps**, in our files
  only, starting with "Add account" and account switching, and the confirmation screens if
  they drift too. Risk: an unknown number of 3- to 5-minute cycles, and "driven by Synpress"
  becomes "Synpress plus our own steps".
- **(b) Pin an older MetaMask that Synpress 4.1.2's selectors match.** This lane launches
  both browsers itself, so it can load any version. That needs a new download ruling, and the
  version should come from Synpress's own release notes or tests, not a guess.
- Loosening the host block isn't an option. The plan rules it out.

**Lane state:** fresh3-e2e is unchanged (fresh3 e831e15, SSA 54d11ec, GT dafd010). No chain
is running. `.cache-synpress/` holds the MetaMask zip, the unzipped extension and the last
half-built profile (194 MB, gitignored).

---

*The earlier handoff (before the rulings) follows.*

Task A is written but has not run.
Synpress can't load with the install the plan asks for.
Adding the missing package needs a package check. That's the orchestrator's call.
Task B was not started (CI only; out of this lane's brief).

## What's built (committed, not yet run)

All under `tests/e2e-live/`:

- `package.json`, `package-lock.json`: `@synthetixio/synpress` exactly 4.1.2, installed as the
  plan says: `--before` 14 days back (2026-10-24T08:30:57Z), `--ignore-scripts`,
  `--legacy-peer-deps`, `--save-exact`. 361 packages, 139 MB. No caret pins.
  Lockfile integrity for synpress: `sha512-os6lKXFT…SIO3w==`.
- `browser-args.ts`: the host block, exactly as the plan writes it, plus
  `--ignore-certificate-errors`. Also the local network (84532, `http://127.0.0.1:18546`) and
  the two account names.
- `wallet-setup/local/anvil-local.setup.ts`: `defineWalletSetup`, import of anvil's public
  mnemonic, a second account ("Dev 1"), the local network, switch to it. The only file with
  the phrase. It reads no environment variable.
- `cache-local.ts`: builds the MetaMask profile cache itself, behind the host block.
  Synpress's own cache CLI launches Chromium with fixed arguments, so MetaMask would import
  the wallet with no host block. This script uses Synpress's exported `prepareExtension()`
  and prints the MetaMask version, URL and zip sha256.
- `local.config.ts`, `local-global-setup.ts`: workers 1, retries 0, timeout 600 s, base URL
  https://fresh3.test, trace and video on. The global setup refuses unless the host passes
  `isAllowedTestHost` and base_sepolia passes `assertSuiteFork` with chain id 84532. Then it
  runs the wallet suite's own global setup (fixture refusal, seeded users, `LN_E2E`).
- `local-anvil.e2e.ts`: seven serial tests: host block, SIWE sign-in (dev 0), set up,
  propose, approve (organizer), approve (approver), send. It imports 21-42/21-43's page
  helpers through the WalletDriver seam (one Playwright copy: the root 1.63.0).
  - Its own `context` fixture replaces Synpress's, which ignores launch arguments and the
    video option. It copies the cached profile, loads the extension, adds the host block,
    records a video of every page and writes a trace. It also replaces `extensionId`,
    `metamaskPage` and `metamask`, which read Synpress's module-level page.
  - The MetaMask driver: deploy and send confirm a transaction; approve and sign-in confirm
    a signature. Each prompt's text is attached, and warning lines are noted as findings.
  - Step facts go to `results-synpress.json` in the run's evidence folder.

## The blocker

```
Error: Cannot find module 'typescript'
Require stack:
- tests/e2e-live/node_modules/tsup/dist/index.js
```

- Every Synpress entry point imports `@synthetixio/synpress-cache`.
  That imports `tsup` 8.0.2, whose `dist/index.js` line 2185 runs `require('typescript')`
  at load time.
- `typescript` is an optional peer of tsup. `--legacy-peer-deps` doesn't install it, and the
  fresh3-work root has no copy.
- So nothing from Synpress loads: not its CLI, not `defineWalletSetup`, not the MetaMask
  class.
- The esbuild binary is fine (`@esbuild/linux-x64` came as an optional dependency;
  `transformSync` works).

## The decision

Options:

- **(a) Add `typescript` to tests/e2e-live, one exact pin, same install flags.**
  Recommended: **5.9.3**. Facts for the package check:
  - published 2025-09-30, before the 14-day cutoff;
  - no install, postinstall or prepare scripts; no dependencies;
  - maintainers: Microsoft's accounts (microsoft1es, typescript-bot, typescript-deploys,
    microsoft-oss-releases) and the TypeScript team (weswigham, andrewbranch, jakebailey);
  - integrity `sha512-jl1vZzPDinLr9eUt3J/t7V6FgNEw9QjvBPdysz9KfQDD41fQrC2Y4vKQdiaUpFT4bXlb1RHhLpp8wtm6M5TgSw==`.
  - 6.0.3 (2026-04-16) is the other candidate. 7.x is the native port, and tsup 8.0.2
    predates it, so avoid it.
  - Install command: `npm install --prefix tests/e2e-live --before "$B" --ignore-scripts
    --legacy-peer-deps --save-exact typescript@5.9.3`.
- **(b) Install without `--legacy-peer-deps`.** Rejected: it also pulls @playwright/test
  1.48.2 (synpress-phantom's peer) and playwright-core 1.48.2 (synpress-cache's peer). That's
  a second Playwright copy, which the plan rules out.
- **(c) A stub `typescript` module.** Rejected: a fake dependency.

## The MetaMask download (passes the brief's gate)

- Pinned in synpress-cache 0.0.14: `DEFAULT_METAMASK_VERSION = "13.13.1"`.
- URL: `https://github.com/MetaMask/metamask-extension/releases/download/v13.13.1/metamask-chrome-13.13.1.zip`
  (MetaMask's own GitHub release, fixed version).
- Not downloaded yet: the import failed first. `cache-local.ts` prints the sha256 when it
  runs.

## A bug in the plan's lockfile age check

The second `<automated>` verify fails, but not because of a new package:

```
too new or unknown: string-width-cjs@4.2.3 missing
too new or unknown: strip-ansi-cjs@6.0.1 missing
too new or unknown: wrap-ansi-cjs@7.0.0 missing
```

- These three are npm aliases (`npm:string-width@4.2.3` and so on). The script queries the
  alias name, which doesn't exist on the registry.
- The real packages: string-width 4.2.3 (2021-09-23), strip-ansi 6.0.1 (2021-09-23),
  wrap-ansi 7.0.0 (2020-04-22). All old.
- Fix for the script: look up `.value.name // <key basename>`, not the key.
- Every other entry passed. The synpress pin and integrity check passes. No caret pins.

## When it runs: what to expect first

- `switchNetwork(name, false)` may need `true`: MetaMask can list chain 84532 under test
  networks.
- Run the recording at least 5 minutes after any e2e suite run. SIWE allows 30 nonce
  requests per IP per 300 s, and the recording signs in six times (see 21-43-RERUN.md).
- The fixture unlocks MetaMask without Synpress's "window is stable" wait (not exported).
  If the unlock flakes, that's the first place to look.
- If a Synpress helper times out on a MetaMask request that the host block stops, that's
  a stop-and-report. The rules are never loosened.

## Resume commands (from fresh3-work)

After the package ruling and its install:

1. The cache, under the run lock, with the chain up:
   ```
   flock -w 600 tests/e2e/.state/fresh3-e2e.lock bash -c 'bash tests/e2e/fork/fork.sh up base_sepolia &&
     xvfb-run -a npm --prefix tests/e2e-live run cache:local; rc=$?; bash tests/e2e/fork/fork.sh down all; exit $rc'
   ```
   Record `LN_METAMASK_VERSION`, `LN_METAMASK_URL` and `LN_METAMASK_ZIP_SHA256` from its output.
2. The plan's first verify (the recording).
3. Write `e2e-evidence/SYNPRESS.md` (package check verbatim, versions, zip sha256, host-block
   probe, the step table), then commit as the plan says.

## State

- fresh3-e2e: fresh3 e831e15, SSA 54d11ec, GT dafd010, siwe_login e929122; installed
  2026-11-07T08:24:27Z. No chain running.
- ROADMAP and .continue-here.md untouched. No 21-45 SUMMARY: the plan isn't complete.
