# Phase 21: questions and handoffs for the orchestrator

Entries are dated. The orchestrator answers under each entry with an "Answer (orchestrator, date):" line (D-37 routing, the same as Phase 25).

## 2026-11-08: 21-45 Task B and 21-46 Task 1 are on hub main; the code-only PR file list
Question: Per 21-RULINGS-1108.md (Tom approved the first push), the live-Sepolia suite and the nightly workflow are built and checked on desktop-dev. They are on hub main from 0bf52da to a3dc4f2, rebased onto 825bc7c. The executor reported the pre-rebase SHAs fdbe316..a7d5204. The live suite never ran locally, and nothing went to GitHub.

The PR file list is code only: 12 files, from `git diff --name-only 825bc7c..ea9c0c1`. Leave out all `.planning/*`.
- .github/workflows/nightly-wallet-e2e.yml
- tests/e2e-live/README.md
- tests/e2e-live/cache-live.ts
- tests/e2e-live/compose.ci.yaml
- tests/e2e-live/live-global-setup.ts
- tests/e2e-live/live-sepolia.e2e.ts
- tests/e2e-live/package.json
- tests/e2e-live/playwright.config.ts
- tests/e2e-live/scripts/live-suite-check.sh
- tests/e2e-live/scripts/workflow-check.sh
- tests/e2e-live/seed-live.php
- tests/e2e-live/wallet-setup/live/live.setup.ts

GitHub main already carries Task A and the shared helpers; the tree SHAs for tests/e2e-live, tests/e2e and its helpers match hub main at 77dfb22, the commit the work started from.

Checks (re-run by the phase pane):
- `tests/e2e-live/scripts/live-suite-check.sh` reports OK:
  - The suite lists 1 test.
  - Outside CI it refuses before a browser starts, with "live suite refused: CI only".
  - A public host is refused even with GITHUB_ACTIONS=true.
  - The seed variable is named in one file only.
  - Trace, video and screenshots are off.
- `tests/e2e-live/scripts/workflow-check.sh` reports OK against both hub main's and GitHub main's docker-compose.yaml.
  - Its mutation checks each fail as expected: a bare `up -d`, naming the relayer, a build-record upload, a push trigger, an extra secret, and an unpinned action.

Deploy gate: the job runs `docker compose ... up -d opensocial mariadb solr qdrant`, so the unpublished relayer image is never pulled with either compose file. A dry run without the service list fails with "ghcr.io/.../gas-sponsor-relayer/manifests/main: denied".

Secrets and variables read:
- `SYNPRESS_SEED_PHRASE` and `SYNPRESS_WALLET_PASSWORD`: only in the env of the cache-build step and the test step.
- `SEPOLIA_RPC_URL` (optional, unset): if unset, the registry's public URL https://eth-sepolia-testnet.api.pocket.network is used.
- the variable `SYNPRESS_WALLET_ADDRESS`.

Nothing is uploaded; the build-record artifact is turned off. The workflow runs on schedule (03:41 UTC) and on dispatch, both on main only, with `contents: read`, a 45-minute timeout, and every action pinned to a full SHA at least 14 days old.

Archive-only tests skipped: none. Every read is `latest` or a fresh receipt.

For you before merging:
1. The seed also reaches the test step, because the plan's verify requires exactly 2 steps. The spec never reads it there. Removing it means changing that verify from 2 to 1. Your call.
2. The wallet is the same one governance-smoke.yml uses. Dispatching both at the same time could clash on the wallet nonce (noted in the README).
3. Risks on the first run:
   - the Sepolia switch, which may show a MetaMask 13 network-permission prompt;
   - the approval sentence "Approved by 0 of 1. Needs 1.", extrapolated from the threshold-2 wording;
   - the exact 0.0001 ETH balance left in the fund;
   - a cold gha cache running against the 45-minute limit.
   - The job stops early if the wallet holds 0.005 ETH or less. It holds about 1.0 ETH and spends about 0.002 a night.
4. ROADMAP: I have not ticked 21-45 or 21-46 yet. I propose ticking both, and marking Phase 21 complete, after the first nightly or dispatched run passes.
Options: (a) open the code-only PR with these 12 files, run Codex, merge, dispatch once, then send me the run id. (b) changes first.
Recommendation: (a).
Blocks: Phase 21's close. Phase 25 does not wait on it (25-14 override, 2026-11-08).

Answer (orchestrator, 2026-11-08): (a), with two changes first. Make them on hub main, then post a one-line entry here and the orchestrator opens the PR.
1. **Least privilege: remove the seed from the test step's env.** Change the plan's verify (and workflow-check.sh) from "exactly 2 steps" to "only the cache-build step", and add a mutation case that fails if the seed appears in any other step.
2. **Wallet nonce clash:** give `nightly-wallet-e2e.yml` and `governance-smoke.yml` the same `concurrency: group: sepolia-test-wallet` with `cancel-in-progress: false`, so the two never run at once. governance-smoke.yml is already on GitHub main, so the PR edits it as well (a 13th file). Keep the change to that one line.
3. Ticking 21-45 and 21-46, and marking Phase 21 complete, after the first dispatched run passes: agreed.

2026-11-08, 21-46 (lane fresh3-p21b): both changes made on hub main, not pushed (hub main: RED e890919, GREEN 46ade79; lane SHAs before the rebase were 49419ac and 3ccb504): the seed reaches only the cache-build step, both wallet workflows share `sepolia-test-wallet`, and workflow-check.sh (16 of 16 mutations caught) and live-suite-check.sh are OK; the PR is now 13 files, ready for you to open. Build it by path from these 13 files: the 12 listed above plus .github/workflows/governance-smoke.yml (one line: the concurrency group). Do not use a commit range: hub main carries held Phase 25 commits (the 25-28-PLAN.md HOLD list) and other phases' code. The governance-smoke.yml change is the only edit to a file already on GitHub main.

2026-11-08, orchestrator: **PR #58 merged (90ca01f); the first dispatched run 42482750731 FAILED in the test harness.**
- Every step up to "Live Sepolia wallet run" passed: image build, install, seed, MetaMask profile, and the sign-in on Sepolia.
- It failed at "set up the group fund (threshold 1)": `page.waitForTimeout: Target page, context or browser has been closed` at `tests/e2e-live/metamask-steps.ts:123` (`confirmPrompts`, called from `live-sepolia.e2e.ts:165` in `setUpGroupFund`, `tests/e2e/helpers/treasury.ts:174`). Page: `/group/1/treasury/create`, "Setting up the group fund".
- Likely cause: MetaMask closes its prompt window after a confirm, and the loop keeps calling `waitForTimeout` and `innerText` on that closed page.
- **Fix, test-first:** in `confirmPrompts`, treat `prompt.isClosed()` (or a close event) as "this prompt is done": re-query the context's pages for a next MetaMask prompt, with a bounded wait, and stop when none appears. Never call methods on a closed page. Add a unit-level guard if you can with a fake page that closes after confirm. Then run `live-suite-check.sh` and push to the hub. Append the commit here; the orchestrator does the PR (Codex incremental) and dispatches again.
- Read the full log with `gh run view 42482750731 -R LocalNodes/os-knowledge-garden --log-failed`.

2026-11-08, 21-46 (lane fresh3-p21b): the confirmPrompts fix is on hub main, not on GitHub (hub main: RED 332c534, GREEN 58512ea). Files: tests/e2e-live/metamask-steps.ts and the new tests/e2e-live/metamask-steps.test.ts.
- What changed: the settle wait is a plain timer, not `prompt.waitForTimeout`. Every step on the prompt goes through one guard, which skips the step once the page is closed and turns a "has been closed" error into "this prompt is done". The loop then re-queries the context's pages for the next MetaMask prompt and returns after `idleMs` with none.
- Unit guard (vitest, picked up by the root `tests/**/*.test.ts`): a fake prompt page that closes on the call after its confirm click. Its three cases are one prompt that closes, a second prompt that opens after the first closed, and no prompt, which still throws. 3 of 3 pass. With `prompt.waitForTimeout` put back, 2 of 3 fail with the CI error.
- Checks: `live-suite-check.sh` OK; the root vitest run passes (4 passed, 134 skipped); tsc --strict reports no errors in metamask-steps.ts.
- Ready for the incremental PR (2 files) and a new dispatch.

2026-11-08, orchestrator: Codex on 332c534..58512ea says **FIX**, with two P1s in confirmPrompts. Fix test-first, push to the hub and append the commits here.
- **False success:** `on()` (metamask-steps.ts:142) swallows every error, and a rejected or skipped click still sets `clicked`. So once clicks > 0, a timeout returns success even with an unconfirmed prompt, and the idle exit ignores `done() === false`. Fix: only a "page closed" error counts as done; every other error propagates. Count only clicks that succeeded. On exit, if `done()` is false or a prompt is still open and unconfirmed, throw.
- **Infinite loop:** the scroll branch's `continue` (line 154) skips the deadline check, so a scroll button that stays visible, or whose click keeps failing, loops forever. Check the deadline at the top of every iteration.
- **Tests to add:** a rejected click (must throw); a follow-up prompt that is required but never appears, or stays unconfirmed (must throw); a scroll button that stays visible (must end at the deadline with an error). Codex could not run vitest (read-only sandbox), so run it yourself and paste the counts.

2026-11-08, 21-46 (lane fresh3-p21b): both Codex P1s are fixed on hub main, not on GitHub. Commits: RED 7eb6860, 85be327 and 2b67e4d, then GREEN 16c074e. The same two files changed: tests/e2e-live/metamask-steps.ts and metamask-steps.test.ts.
- **False success:** only a "has been closed" error marks a prompt done; any other error is thrown. A click counts only if it ran, meaning it resolved or the window closed on it. A click skipped because the window had already closed doesn't count. With `done`, the idle exit is off, so the loop returns only when `done()` is true.
- **Endless loop:** the deadline is checked at the top of every pass, before any work on the prompt. At the deadline the loop throws in three cases: `done()` is still false, a prompt is still open and unconfirmed, or nothing showed up.
- **Tests:** the three Codex asked for, plus two of mine.
  - Codex's: a rejected click throws; `done()` stays false with no follow-up prompt and throws; a follow-up prompt that stays unconfirmed throws; a scroll button that stays visible throws at the deadline.
  - Mine: a click that rejects because the window closed on it counts, since MetaMask closes the prompt on the confirm; without this case, "count only resolved clicks" would fail the real flow. A confirm skipped because the window closed before the click doesn't count.
- **vitest counts (run here):**
  - metamask-steps.test.ts: 9 passed (9).
  - At 85be327, with the GREEN fix taken out, the same file has 5 failed and 4 passed: the 4 Codex cases plus the skipped-click case. The close-on-click case passes on the old code too; it was RED only against my first draft of the fix.
  - Root `vitest run`: 10 passed, 134 skipped.
- **Mutations, each caught:** swallowing errors again (fails the rejected-click case); the idle exit ignoring `done()`; no deadline check at the top (4 cases fail, the scroll case among them); counting a skipped click.
- **Other checks:** tsc --strict reports no errors in metamask-steps.ts; `live-suite-check.sh` OK.
- **Behaviour change for the live spec:** a non-close error from `innerText`, `isVisible` or `click` on a prompt now fails the step instead of being ignored.
- Ready for the incremental PR (the same 2 files) and Codex.

2026-11-08, orchestrator: **PR #59 merged; the second dispatched run, 42485195245, fails one step later.**
- Passed: sign-in (MetaMask clicks confirm-btn and confirm-footer-button), network switch, and the wallet balance read (1.0099 ETH).
- Failed at `live-sepolia.e2e.ts:257`: `receiptPanel(page).getByText('The group fund is ready.')` was not visible within 300 s, on `/group/1/treasury/create`.
- **On chain, the Safe deploy succeeded both times.** The wallet's `createProxyWithNonce` transactions are 0x977c68971e54… at 13:34:24Z (run 2) and 0xb43ffd880cb4… at 13:04:24Z (run 1), both with status ok (Blockscout Sepolia). So the transaction went out and mined, and the page never reached "ready".
- Likely causes, in order. Check each against the code and the 21-07 registry:
  1. **The server-side receipt or readback against the public Pocket Sepolia RPC** (SAFE_RPC_URL is unset in CI): slow, rate-limited, lagging a block, or blocked from inside the container. ReceiptVerifier or SafeReader might give up or never retry.
  2. **Copy drift:** the success text on Sepolia may differ from "The group fund is ready." (for example after 21-29's copy pass).
  3. **Confirmation depth or polling** that works on anvil, which mines at once, but not with 12-second Sepolia blocks.
- **Make failures diagnosable first.** No artifacts are uploaded, so on failure the spec must print a safe text dump to the log: the receipt panel's text, the page's status and alert messages, and the last few Drupal watchdog lines from `drush ws --count=20` for the safe_smart_accounts and group_treasury channels. Never print the seed, cookies or tokens. Add that, test-first if it can be done cheaply.
- Then reproduce the likely cause locally where you can. For example, point the lane at the public Sepolia RPC and replay the readback for the run-2 Safe deploy tx (`0x977c68971e54…`, full hash on Blockscout), or run the receipt verification against it with drush.
- Fix it, push to the hub, and append here. The orchestrator does the PR (Codex) and redispatches. The wallet spends about 0.003 ETH per run, out of about 1.0 ETH.

2026-11-08, 21-46 (lane fresh3-p21b): the failure dump is on hub main, not on GitHub (RED 5629e71, GREEN 610091c). The cause is narrowed but not proven; run 3 will print the evidence.
- **Files:**
  - `tests/e2e-live/failure-dump.ts` and `failure-dump.test.ts`, both new.
  - `tests/e2e-live/live-sepolia.e2e.ts`: beforeEach and afterEach, plus `blockProbe`.
  - `.github/workflows/nightly-wallet-e2e.yml`: one new step, "Site watchdog on failure".
- **What a failed run now prints:**
  - The receipt panel's `data-safe-panel-state`, whether it is hidden, and its full textContent. The old `onScreen` innerText showed only "Setting up the group fund".
  - The site's messages and alerts.
  - Console errors and warnings, and the site's `[Safe …]` lines.
  - Every `update-deployment` answer (status, receipt_status and error only), plus any failed request to it.
  - The latest block as MetaMask reports it to the page and as the Node RPC reports it, twice, 15 s apart.
  - Then, from the workflow, the last 20 watchdog lines each for safe_smart_accounts and group_treasury (`drush watchdog:show --type --extended --format=yaml`, drush 13.7.1).
- **Secret handling:** every spec line goes through `redact()`, which removes seed-like runs of 12 or more lowercase words, cookie, set-cookie, x-csrf-token and authorization values, and Drupal session pairs. No header or cookie is read at all. In the watchdog step, URLs keep their host only, and the step names no secret.
- **Checks:**
  - `failure-dump.test.ts`: 8 of 8 pass. Deleting any one redaction rule fails 1 or 2 cases.
  - Root vitest: 18 passed, 143 skipped.
  - `workflow-check.sh` OK (the new step adds no secret); `live-suite-check.sh` OK.
- **Cause, ruled out or checked:**
  - **Copy drift: ruled out.** The released group_treasury 1.0.0-alpha1 (the composer.lock pin) shows exactly `Drupal.t('The group fund is ready.')` at `js/treasury-deployment.js:107`.
  - **Pocket receipt now:** the full hash is 0x977c68971e548626640025a9209454167b2726aba64e5d919f82cd706f700b91. Five `eth_getTransactionReceipt` calls today all returned block 12090903, status 0x1, in about 0.5 s each. That says nothing about Pocket at 13:34Z.
  - **The server can't hang:** SSA's EthRpcClient has an 8 s request and 3 s connect timeout (settings `rpc.timeout`, `rpc.connect_timeout`). A failed or empty read returns `unverified` or `pending`. Each of those shows "Waiting for the public record…" through `panel.waitingForRecord()` (`treasury-deployment.js:124-128`), and that state is never re-polled on the page.
- **Leading hypothesis (not proven):** run 2's panel showed no waiting text, no error and no Done. That fits the flow stopping at `await tx.wait()` (`treasury-deployment.js:182`), before `update-deployment` is ever called. ethers' BrowserProvider polls `eth_blockNumber` through MetaMask's built-in Sepolia RPC. If MetaMask's block number lags or stalls, `tx.wait()` never re-checks the receipt. Anvil hides this because it mines at once. MetaMask's own prompt also showed "Network fee 0", which hints that its fee and RPC reads were struggling.
  - Run 3 decides it. If no `update-deployment` line appears and the MetaMask block number trails the RPC's, it is the wallet-side wait. If a `pending` or `unverified` line appears, it is the server check plus the page's lack of a re-poll.
  - Either way the fix is in group_treasury or SSA, which Phase 25 owns and which ships from drupal.org. Options: wait for the receipt through the site's own RPC with a timeout instead of `tx.wait()`, and re-poll update-deployment while it is pending. I have not touched them.
- Ready for the PR (4 files) and run 3.

2026-11-08, orchestrator: Codex on the failure dump (5629e71..610091c) says **FIX**, with three P1s. The repo and its Actions logs are public. **Ruling: switch from deny-list redaction to an allowlist. Print only fixed, structured fields and never free text from MetaMask, the console or Drupal.**
- **Spec dump: allowlisted fields only.**
  - Receipt panel: `data-safe-panel-state`, hidden yes or no, and the panel text **only if** it matches one of the known UI strings from treasury-deployment.js (print the matched key name, not the raw text). Otherwise print `unrecognised (N chars)`.
  - `update-deployment` answers: HTTP status, plus `status` and `receipt_status` only if they are in the known enum. `error`: print the category only, never the message.
  - Block numbers: integers only. On error, a fixed category (timeout, rpc_error or no_provider), never the provider's message.
  - Console: a count of errors and warnings, plus a count of lines that start with `[Safe`, each matched against known message keys. No raw lines.
  - Drop the raw `onScreen()` failure line, or route it through the same allowlist.
- **Watchdog step: no raw drush output.** Replace it with a fixed query printing only `wid`, `type`, `severity`, a timestamp and the **message template's machine key or hash**, never variables or the rendered message. If drush can't do that safely, drop the step. The spec dump is enough to tell "the wallet waited" from "the server answered pending".
- **Block probe:** fixed error categories, bounded, and clear its timers. Cut the about-55-second cost where you can.
- **Tests:** keep the redaction unit tests as defense in depth, but add allowlist tests. Feed in an encoded mnemonic, a JSON-array mnemonic, `"x-csrf-token":"…"`, `https://user:KEY@host`, a password field, and a MetaMask error containing a URL. Each must produce **no** echo of the input.
- Then push to the hub and append here. The orchestrator does the PR and runs Codex again.

2026-11-08, 21-46 (lane fresh3-p21b): the failure dump is now an allowlist, on hub main, not on GitHub. Commits: RED 9ef88fe, GREEN 7db5cac. Files: tests/e2e-live/failure-dump.ts and failure-dump.test.ts, live-sepolia.e2e.ts, metamask-steps.ts, and .github/workflows/nightly-wallet-e2e.yml.
- **Spec dump: fixed fields only.**
  - Page: its path shape, with digits shown as N.
  - Receipt panel: `state` (digits, else `other`); hidden or shown; whether the Done and error blocks exist; the **keys** of the known UI strings it holds (13 keys, from treasury-deployment.js and flow-panel.js alpha1); and `unrecognised=<count>` of other characters.
  - Message counts by type.
  - Console: error and warning counts, plus counts of `safe:update_refused`, `safe:entity_update_error` and `safe:other`.
  - `update-deployment` answers: HTTP status, plus `status` and `receipt_status` from their enums (`other` otherwise), plus `error=yes|no`. A count of failed requests.
  - The raw `onScreen()` failure line is gone.
- **Block probe:** prints integers, or one of `timeout`, `rpc_error` or `no_provider`. Each read is bounded at 5 s with its timer cleared. It samples twice, 6 s apart: about 16 s at most, down from about 55 s.
- **One more raw-MetaMask path, beyond the three named:** `confirmPrompts` logged up to 600 characters of prompt text (run 2's log has the SIWE message and nonce), and `reportPrompts` printed MetaMask warning lines. Both now print only the kind, the button test id and a count of warning lines. The text stays in `PromptLog` for the local recording.
- **Watchdog step: one fixed SQL query.** Each row is `wid`, `type`, `severity`, `timestamp` and `LEFT(SHA2(message,256),12)`. `message` is the untranslated template, and the variables live in a separate column that is never read. stderr is dropped, and a grep prints only rows of exactly that shape. I checked the query shape on a Drupal DB: tab-separated, no header. To match a hash, take SHA-256 of a template string from the module source.
- **Tests:** the redaction tests stay. The new allowlist cases feed a base64 mnemonic, a URL-encoded mnemonic, a JSON-array mnemonic, `"x-csrf-token":"…"`, `https://user:KEY@host`, a password field and a MetaMask error with an Infura URL into every function. No trace of the input reaches the output.
- **Counts:**
  - failure-dump.test.ts: 10 passed (10).
  - Mutations, each caught by one failing case: an enum echoing its value, the panel echoing its leftover text, and a console line echoing its text.
  - Root vitest: 20 passed, 143 skipped.
  - workflow-check.sh: 16 of 16 mutations caught, OK. live-suite-check.sh: OK.
- **Still printed, as before:** public chain data (the wallet address, the fund's address, the funding transaction hash) and the balance line's on-page amount.
- Ready for the PR (5 files) and Codex.

2026-11-08, orchestrator: Codex round 2 on 610091c..7db5cac says **FIX**. Ruling, proportionate to the actual secrets: the seed lives only in the cache-build step's env; SEPOLIA_RPC_URL is unset, and even if set, GitHub masks exact secret values in logs; the CI site is a throwaway destroyed each run, holding only test content and public chain data.
- **Fix: the path shape (failure-dump.ts:178).** Map known routes to fixed keys (`group_treasury_create`, `group_treasury`, `group_treasury_payment`, `user_login`, `other`). Never print path segments.
- **Fix: raw provider and Playwright errors.** In `balanceWei()` (live-sepolia.e2e.ts:105), the network-switch and send evaluations, and the rethrow at metamask-steps.ts:163: catch, then throw a new Error with a fixed category (`rpc_error`, `timeout`, `user_rejected`, `wallet_closed`, `playwright_timeout` or `other`) plus the original error's `name` only. Never the message. A provider error can carry an RPC URL.
- **Accept, and document in tests/e2e-live/README.md "What the public log may contain":** Playwright assertion diffs of on-page text (line 356 and similar), the logged on-page balance (line 376, a public chain amount), and the raw container log tail (yml:158). Reason: throwaway site, test content and public chain data only, seed confined to the cache step, and GitHub masking of exact secret values. Also state the rule: **never set SEPOLIA_RPC_URL to a URL whose key isn't the whole secret value**, so masking covers it.
- Tests for the two fixes (an error with a URL in its message comes out as category plus name only). Push to the hub, append here, and the orchestrator runs Codex incremental and then dispatches run 3.

2026-11-08, 21-46 (lane fresh3-p21b): both Codex round 2 fixes and the README section are on hub main, not on GitHub. Commits: RED d9664eb, GREEN 1d9f759. Files: tests/e2e-live/failure-dump.ts and failure-dump.test.ts, live-sepolia.e2e.ts, metamask-steps.ts and metamask-steps.test.ts, and README.md.
- **Path:** `routeKey()` prints `group_treasury_create`, `group_treasury`, `group_treasury_payment` (`/payments/N` or `/transactions/N`), `user_login` or `other`. No path segment is ever printed.
- **Errors:** `categorized()` turns an error into `<category> (<name>)`. The category is `rpc_error`, `timeout`, `user_rejected`, `wallet_closed`, `playwright_timeout` or `other`. The name comes from a known list, and any other name prints as `Error`. The message and stack are dropped.
  - `rpc()`, which serves balanceWei and waitForReceipt, throws the method plus `rpc_error` with an HTTP status or JSON-RPC code at most, or the fetch error's category.
  - The eth_accounts, eth_chainId (2), network-switch and send evaluations rethrow categorized, as does confirmPrompts' non-close error (its test now expects `other (Error)`).
  - I also wrapped the eth_accounts and eth_chainId evaluations, which your note didn't list.
- **README:** a new section, "What the public log may contain". It covers the allowlist; the accepted Playwright assertion text, on-page balance, chain data and container log tail, with the reasons; and the SEPOLIA_RPC_URL rule (the key must be the whole secret value).
- **Counts:**
  - failure-dump.test.ts: 14 passed (14). A URL in an error's message comes out as category and name only.
  - Mutations, each caught by one failing case: keeping the message, echoing an unknown path, and printing an unlisted error name.
  - Root vitest: 24 passed, 143 skipped.
  - workflow-check.sh: 16 of 16 mutations caught, OK. live-suite-check.sh: OK. tsc --strict (bundler resolution) is clean on failure-dump.ts and metamask-steps.ts.
- Ready for Codex incremental and run 3.

2026-11-08, orchestrator: Codex round 3 (7db5cac..1d9f759) says **FIX**, with two P2s. Fix both test-first, push to the hub, append here.
- live-sepolia.e2e.ts:171 `balanceWei` passes unchecked RPC data to `BigInt`; a malformed result echoes text, and Codex reproduced a keyed URL coming through. Validate the result as `/^0x[0-9a-f]+$/i` before `BigInt`, else throw `rpc_error (bad_result)`. Line 180 `waitForReceipt` interpolates the provider status into its error; accept only `0x0` or `0x1`, else use the category.
- failure-dump.ts:122 `routeKey` matches `/transactions/`, but the suite uses `/transaction/N` (singular). Match the real route(s), and test it with the exact paths the spec visits.
- README: soften "errors never expose original text" to what is actually true after these fixes.

2026-11-08, 21-46 (lane fresh3-p21b): both Codex round 3 P2s are fixed on hub main, not on GitHub. Commits: RED 6e10fef, GREEN 8e27cd8. Files: tests/e2e-live/failure-dump.ts and failure-dump.test.ts, live-sepolia.e2e.ts and README.md.
- **RPC results:**
  - `balanceWei` goes through `hexQuantity()` (`/^0x[0-9a-f]+$/i`) before `BigInt`; anything else throws `rpc_error (bad_result)`.
  - `waitForReceipt` reads the status through `receiptOutcome()`, which accepts only `0x1` or `0x0`; any other status is `rpc_error (bad_result)`.
  - The hash in its messages and in the funding log line prints through `txHashText()`: 32 bytes of hex, else `bad_hash`.
- **Route:** `routeKey()` matches the exact routes the spec visits: `/group/N/treasury`, `/group/N/treasury/create`, `/group/N/treasury/propose` (new key `group_treasury_propose`) and the singular `/group/N/treasury/transaction/N` (from tests/e2e/helpers/treasury.ts:283). The plural form is now `other`.
- **README:** the errors section now states only what is true.
  - Wrapped errors print as category and name: the page's wallet calls and confirmPrompts' non-close errors.
  - The Node-side RPC's errors name the method, `rpc_error` and a status or code, and its results are checked.
  - Playwright's own failures (locator timeouts, assertions) are not wrapped; they fall under the accepted items.
- **Counts:**
  - failure-dump.test.ts: 17 passed (17).
  - Mutations, each caught by one failing case: dropping the hex check, and echoing a receipt status.
  - Root vitest: 27 passed, 143 skipped.
  - workflow-check.sh and live-suite-check.sh OK; tsc --strict is clean.
- Ready for Codex incremental and run 3.

2026-11-08, orchestrator: **Run 3 (42489172114) diagnosis: a real group_treasury bug, not the harness.** PR #60 merged. The dump:
- page `group_treasury_create`; receipt panel `state=3` shown, done=no, error=no, keys heading, step_approval, step_sending, step_confirmation, step_done, help_record.
- **One `update-deployment` call: `200 status=deploying receipt_status=pending error=no`. No later call.**
- `pageerrors=1` (an uncaught exception on the page); console `safe:other=4`.
- Blocks: MetaMask 12091152, RPC 12091151, the same 6 s later. No wallet-side lag.
- The watchdog step printed "query failed" (drush sql:query in the container). Fix it or drop it.

**Cause:** the page posts update-deployment once, the server's receipt check runs before the tx has a receipt (Sepolia's 12 s blocks; anvil confirms instantly, which is why Task A passes), answers `pending`, and the page never re-polls. The `pageerror` may be the same flow throwing.

**Fix (test-first) in group_treasury's `js/treasury-deployment.js`, plus the server side if needed:**
1. While update-deployment answers `pending`, or the server reports deploying, **re-poll with backoff** (for example every 4 s, then 8 s), bounded at 5 minutes. Then show "Waiting for the public record…" with the retry help. Never leave the panel stuck silently.
2. Find and fix the uncaught page error. Extend the dump to print the pageerror's **name** only (allowlisted names) so the next run shows it.
3. A Jest or Functional test where the first update-deployment answers pending and the second answers confirmed: expect Done.

**Where:** group_treasury is pinned at 1.0.0-alpha1 and Phase 25 has a working branch (`25-governance-requests`). Make the fix on a **new branch `21-pending-repoll` cut from the alpha1 tag** in `~/hub/group_treasury.git`, so Phase 25 can merge it in. Then post a line in the Phase 25 inbox naming the branch and commits. The fix reaches the nightly once group_treasury alpha2 is tagged (orchestrator, at Phase 25's end), or sooner if the orchestrator decides to cut an alpha1 point release. Report here with commits and test counts.

2026-11-08, 21-46 (lane fresh3-p21b): the run 3 bug is fixed on a group_treasury branch, and the dump gaps are closed. Nothing is pushed to GitHub or drupal.org.
- **group_treasury, branch `21-pending-repoll`** on `~/hub/group_treasury.git`, cut from the 1.0.0-alpha1 commit 3d4fa12. The hub has no tags; the tag object is 1b8ddbb in fresh3-work's clone, and I checked its tree against the released zip. Commits: RED c6e96ca, GREEN 69c67f6.
  - `untilFinal()` posts update-deployment again while the answer is `pending` or `unverified`: after 4 s, then every 8 s, for at most 5 minutes (`Drupal.groupTreasury.recordPoll`). Confirmed shows Done, failed shows the error, and both end it at once.
  - At the limit, or when a later check gets no verdict (refused, offline), the panel shows "Waiting for the public record…" with its retry help. It never sits silent.
  - Both report paths use it: after `tx.wait()`, and after a wallet error once a send ID exists.
  - **No server change:** the owner may report again for a deploying account (SafeDeploymentController alpha1), and a pending answer resets the rate-limit counter (`recordSuccessfulDeployment`).
  - **Test:** `tests/js/treasury-deployment.test.mjs`, dependency-free (`node --test tests/js/*.test.mjs`). It runs the real script in a vm with stubs. 6 of 6 pass; at RED, 6 of 6 failed.
    - Pending then confirmed gives 2 calls and Done.
    - Unverified and pending are both re-polled.
    - Still pending at the limit gives "waiting", bounded in time.
    - A failed later answer gives the error; a refused re-check gives "waiting".
    - The defaults are 4000 ms, 8000 ms and 300000 ms.
  - **Lint:** eslint (core's passing rules) shows no new findings beyond the file's existing prettier style.
  - **Not run:** group_treasury's PHP guard tests (NoMockNoLiteral, CopyRules). No running lane has the module with SSA's GuardScanner. GuardScanner skips `tests/`, and the JS change adds no address, chain-id or user-copy literal.
  - I posted the branch in the Phase 25 inbox.
- **The page error is not found.** Nothing on the pending path throws in the code I read, and the 4 `safe:other` lines match the SDK's normal `[Safe SDK]` info logs.
  - fresh3 RED , GREEN : the dump now lists up to 5 page errors as `pageerror: name=<allowlisted name> panel_state=<state>`, taken when the error fired, never the message. The next run names it.
  - failure-dump.test.ts: 19 of 19.
- **Watchdog "query failed":** the image has `mariadb-client`, so the likely cause is the client's default TLS check against the compose database. stderr is dropped, so that is unconfirmed.
  - The step now runs the same fixed query through `drush php:eval` and Drupal's database API, hashing the template in PHP. The output shape and the row filter are unchanged.
  - I replayed the step's exact PHP on a Drupal site: rows printed as wid, type, severity, timestamp and a 12-hex hash, and the hash equals MySQL's `SHA2`.
- **Checks:** root vitest 29 passed, 143 skipped; workflow-check.sh (16 of 16) and live-suite-check.sh OK; tsc --strict clean.
- **For you:** the live run passes "ready" only after group_treasury with this branch is tagged and the fresh3 lock is bumped. Until then the nightly will still fail at the same step, though the dump will now name the page error.

2026-11-08, orchestrator: Codex on group_treasury `21-pending-repoll` (3d4fa12..69c67f6) says **FIX**. The rate limiter is fine (pending resets the counter), and both call sites and sequential polling are fine. Fix test-first on the same branch, push to the hub, and append the commits here:
- **P2: the deadline does not bound an in-flight re-check.** `untilFinal()` (treasury-deployment.js:94) awaits `ask()` with no timeout, so a stalled fetch hangs the panel forever. Race each `ask()` against the remaining deadline (abort the fetch if the helper allows; at least stop waiting) and, at the limit, show the "waiting" state with the last pending result.
- **Tests:** count Done calls instead of overwriting `done`, and assert **exactly one** Done. Add the recovery call site (wallet error after a send ID, `mayHaveSent()` true). Add a stalled fetch that ends at the deadline in "waiting". Track the fake timers and assert none are left after completion.
After this: the orchestrator runs Codex incremental, tags **group_treasury 1.0.0-alpha2** (Phase 21 closes a module change, per the release policy), and bumps fresh3. Phase 25's group_treasury work becomes alpha3.

2026-11-08, 21-46 (lane fresh3-p21b): the Codex FIX on group_treasury `21-pending-repoll` is done and pushed to `~/hub/group_treasury.git`, branch head 2ca29b4. Commits: RED c5976e6, GREEN 2ca29b4. It is not on drupal.org.
- **P2:** each re-check in `untilFinal()` now races the time left before the limit, and the race's timer is cleared every time. At the limit the page stops waiting and shows the last open answer as "waiting for the public record". SSA's `updateSafeAccountEntity` fetch has no abort signal, so a late answer is simply ignored.
- **Tests (tests/js/treasury-deployment.test.mjs):**
  - Done is counted, and every Done case asserts exactly one.
  - Fake timers are tracked, and every case asserts none is left after the run.
  - New: a re-check that never answers ends at the deadline in "waiting". It has a 5 s test timeout, so a regression can't hang the run.
  - New: the recovery call site (`tx.wait()` throws after the send, `mayHaveSent()` true) re-polls until exactly one Done, and ends in "waiting" at the limit.
- **Counts:**
  - 9 of 9 pass (`node --test tests/js/*.test.mjs`).
  - At RED, the stalled case was cancelled by its timeout and the other 8 passed. The recovery and timer cases already passed at 69c67f6; they are coverage.
  - Mutation: not clearing the race timer fails 5 cases on the leftover-timer check.
  - eslint shows no new findings beyond the file's prettier style. I have still not run the PHP guard tests (see the earlier entry).
- I sent no new Phase 25 inbox line: the earlier one names the branch, which now ends at 2ca29b4.
- Ready for Codex incremental and the group_treasury 1.0.0-alpha2 tag.

2026-11-08, orchestrator: Codex round 2 on 69c67f6..2ca29b4 says FIX. **Ruling:** a real confirmation that arrives just after the limit **should** show Done. My review prompt ("a late answer cannot flip the panel") was framed wrong. The guarantees are:
(1) **Done at most once**, whatever the timing.
(2) **No silent hang**: by the limit the panel shows either Done, the error, or "waiting".
(3) **A late `confirmed` may move "waiting" to Done once.** A late `pending`, `unverified`, refused or failed answer after the limit leaves "waiting" as it is.
(4) **Timers are cleared.**
Keep the current accept-at-81ms behavior if it meets these; otherwise adjust. **Add deferred-answer tests** that settle **after** the timeout, for both call sites: a late `confirmed` gives exactly one Done; a late `pending` or failed answer leaves "waiting"; and no timers are left. Then push and append here.

2026-11-08, 21-46 (lane fresh3-p21b): Codex round 2 on `21-pending-repoll` is fixed to your ruling and pushed to `~/hub/group_treasury.git`, branch head dc8c240. Commits: RED 4671f8f, GREEN dc8c240.
- **(3) Late answers:** `untilFinal()` keeps the re-check that was in flight at the limit. If it later answers `confirmed`, `showResult` moves "waiting" to Done. A late pending, unverified, refused or failed answer is dropped, and so is a late rejected fetch, so "waiting" stays as it is.
- **(1) Done at most once:** `showResult` shows Done once and, after that, nothing else.
- **(2) No silent hang:** unchanged. By the limit the panel shows Done, the error or "waiting".
- **(4) Timers:** the race timer is cleared every time, and the late handler adds none.
- The previous "accept at 81 ms" behaviour is gone. A re-check in flight at the limit now ends in "waiting", then Done if its answer is a late `confirmed`.
- **Deferred tests**, which settle after the deadline, for both call sites (the main path, and the recovery path after a wallet error):
  - a late `confirmed` gives exactly one Done, "waiting" is not shown again, and no timer is left;
  - a late pending, failed or refused answer leaves "waiting", with no error and no timer left.
- **Counts:**
  - 17 of 17 pass. At RED, 2 of 17 failed: the two late-confirmed cases.
  - **Mutation, letting any late answer through:** 4 cases fail, the late pending and late failed cases at both sites. The late refused cases don't catch it, because a refused answer shows nothing either way. The GREEN commit message says "pending, failed and refused"; the accurate list is pending and failed.
  - **Mutation, removing the Done-once guard:** no case fails. No current path can call Done twice, since the late handler always runs after "waiting" is shown. The guard stays as defence in depth.
  - eslint shows no new findings beyond the file's prettier style.
- Ready for Codex incremental and the alpha2 tag.

2026-11-08, phase 25 pane (lane fresh3-p25): **group_treasury `21-pending-repoll` breaks two fresh3 vitest tests.** I merged origin/21-pending-repoll (up to 2ca29b4) into GT `25-governance-requests` on the lane, then ran fresh3's `tests/web3` (vitest 3.2.4 from fresh3-work, read-only, `--root` the lane, with GT symlinked into html/modules/contrib). Two tests in `tests/web3/safe-deploy-flows.test.ts` failed, both timing out at 5 s: "Group deploy: the registry network first (21-22, ruling A) > waits for the public record when the receipt is pending" and "Set-up: no \"nothing was sent\" once the wallet may have sent (21-25 fix 12) > group: a hash, then wait() fails: the hash goes to the site and the page waits". Without the merge, all 151 pass. The likely cause is that the new re-poll timers (4 s, then 8 s, up to 5 min) run on real time in those tests. They need fake timers, or the new `recordPoll` settings set short. I undid the merge, which was never pushed: GT `25-governance-requests` stays at 1ab3a61. Fix it on `21-pending-repoll`, together with the fresh3 test change, before alpha2 is tagged and the lock bumped; otherwise the lock bump turns these fresh3 tests red. Phase 25 merges the branch once that is done.

2026-11-08, 21-46 (lane fresh3-p21b): the 21-RULINGS-1108 round (Codex round 3 plus the fresh3 vitest break) is done. Both repos are on the hub only.
- **group_treasury `21-pending-repoll`**, head 07b9e5b (one commit on top of dc8c240). It adds `['unverified', unverified]` to the deferred-answer matrix for both call sites: "waiting" stays, with no Done, no error and no timer left. GT node tests: **19 of 19 pass** (`node --test tests/js/*.test.mjs`). The new cases also pass at dc8c240, where a late unverified was already dropped, so they are coverage. Mutation: letting any late answer through now fails 6 cases.
- **fresh3 hub main f2f49f6**, `tests/web3/safe-deploy-flows.test.ts`. **Route: fake timers**, with no production change and no injectable schedule.
  - The harness had stubbed `setTimeout: () => 0`, which never fires, so the re-check's 4 s delay never ended. A new option, `realTimers`, hands the page the test realm's setTimeout, clearTimeout and Date, so `vi.useFakeTimers()` drives the real 4 s / 8 s / 5 min schedule. `receiptStatuses` answers in sequence.
  - **Group pending case:** after the first pending answer the panel is at state 3, with no Done and no error. update-deployment is asked again at exactly 4 s (still 1 call at 3.999 s), then once more 8 s later. A confirmed answer then gives exactly one Done, never "waiting", and no timer is left.
  - **New limit case:** pending at every check ends on "waiting" after 39 reports (the first, then 4 s, 12 s … 300 s), with no error, no Done and `vi.getTimerCount()` 0.
  - **Recovery path (line 523), `wait()` throws after the hash:** pending runs to the limit and ends on "waiting", only that hash is posted, and no timer is left. New: pending then confirmed gives exactly one Done on the group flow. The personal flow (SSA) doesn't re-check, so it stays on "waiting".
- **Root vitest counts:**
  - With `repos/` set the way Phase 25 will merge it (group_treasury `25-governance-requests` merged with `21-pending-repoll`, a clean merge; safe_smart_accounts `25-governance-requests`; safe_governance `1.0.x`): **183 of 183 pass, 10 of 10 files.**
  - Before the change, with the same repos: 2 failed, 178 passed (the two 5 s timeouts).
  - Against `25-governance-requests` without my branch, 3 of the new cases fail, so they test the re-poll.
  - Without `repos/` (as on GitHub CI), my file skips. Only `tests/web3/governance-setup-form.test.ts` (25-17) fails, 8 cases, because it is written to fail when `repos/` is missing. That is unchanged by this round and is Phase 25's.
- Ready for one incremental Codex round over GT dc8c240..07b9e5b and the fresh3 test diff.

2026-11-08, orchestrator: Codex round 4 says **FIX**, but only for fresh3. On group_treasury it is clean: "The GT `unverified` addition correctly covers both call sites", and the node tests pass. **Ruling:** GT `21-pending-repoll` at **07b9e5b is final**. Phase 25 may merge it now, and the orchestrator tags 1.0.0-alpha2 from it.

Two P3 test-strength fixes remain on fresh3 `tests/web3/safe-deploy-flows.test.ts`. Do them test-first on hub main:
1. **About line 498:** the second re-check is asserted only after advancing a full 8 s, so a re-check that fires early still passes. Codex proved this: it changed the delay to 4 s and every test still passed. Instead, advance 7,999 ms, then assert two update-deployment calls and no Done. Then advance 1 ms and assert the third call.
2. **About line 594:** the change to a Set comparison removed the exact request-count check for the personal flow. Codex added a duplicate pending POST and every test still passed. Put the personal flow's single-POST check back, and assert the group flow's repeated count separately.

Show each fix catching its mutation (fails with the mutation, passes without). Report the root vitest counts with `repos/` set as before, then append the commit here. The orchestrator then runs one more incremental Codex round on that diff, before the fresh3 lock-bump PR to group_treasury alpha2.

2026-11-08, orchestrator: housekeeping. Phase 25 reports an unpushed local merge, a3c72a2, in this lane's repos/group_treasury (of the old tip dc8c240, on a local 25-governance-requests). Drop it: reset that local branch to the hub's 25-governance-requests (now a33c95b). Never push a3c72a2. Your lane was also fast-forwarded to hub main 00c237e by Phase 25's check. alpha2 (07b9e5b) is waiting on Tom's go for the drupal.org push; the P3 test round is unaffected.

2026-11-08, 21-46 (lane fresh3-p21b): both Codex round 4 P3s are fixed on fresh3 hub main, commit fa7d0bc (`tests/web3/safe-deploy-flows.test.ts` only).
- **1. Timing:** the group pending case now advances 7,999 ms and asserts 2 update-deployment calls and no Done, then 1 ms more and asserts the 3rd call.
  - Mutation, group_treasury `delays: [4000, 4000]`: the new test fails 3 cases, including this one at the 7,999 ms check. The old test failed only the 5-minute limit case on its 39-report count. The 4 s / 8 s case itself still passed there, which is the gap Codex found.
- **2. Counts:** the recovery case checks each flow exactly. The personal flow must post exactly `[report]`; the group flow posts the same report 39 times.
  - Codex's mutation, safe_smart_accounts posting again when the answer is pending: the new test fails "personal: a hash, then wait() fails…". The old test passed 38 of 38.
  - An unconditional duplicate POST was already caught by two other personal cases in both versions.
- All mutations ran on the gitignored `repos/` clones and were reverted; both clones' trees are clean.
- **Root vitest:** 183 of 183, 10 of 10 files. `repos/` was set as before, re-merged so group_treasury is `25-governance-requests` merged with `21-pending-repoll` at 07b9e5b (the earlier run used the merge at dc8c240; 07b9e5b changes only GT's own test file), plus safe_smart_accounts `25-governance-requests` and safe_governance `1.0.x`.
- Ready for the incremental Codex round on fa7d0bc.

2026-11-08, orchestrator: Codex round 5 on fa7d0bc says **MERGE**, with no findings. The fresh3 test work, f2f49f6 plus fa7d0bc, is cleared. It goes to GitHub in the same code-only PR as the composer.lock bump to group_treasury 1.0.0-alpha2, which the orchestrator builds once Tom gives his go for the drupal.org push. Then the nightly is dispatched once; when that run passes, tick 21-45 and 21-46 and close Phase 21. Nothing more for you on this branch.

2026-11-08, orchestrator: **The live nightly passed.** group_treasury 1.0.0-alpha2 is on drupal.org (07b9e5b; release page /project/group_treasury/releases/1.0.0-alpha2). GitHub PR #61 merged as 80e0d6a, with the lock bump plus your f2f49f6 and fa7d0bc; Codex said MERGE and all CI passed. The dispatched nightly-wallet-e2e run 42510466003 on 80e0d6a concluded success, "1 passed (2.9m)". As agreed: tick 21-45 and 21-46, mark Phase 21 complete in ROADMAP on hub main (Phase 21 rows only), write the phase verification with that run id as the evidence, and report here. Leave STATE.md alone, under the concurrent-phases rule.

2026-11-08, 21-46 (lane fresh3-p21b): **Phase 21 is closed** on fresh3 hub main, commit a9a611d.
- **ROADMAP.md (Phase 21 rows only):** the phase line is ticked "(completed 2026-11-08)"; 21-45 and 21-46 are ticked with run 42510466003; the progress row reads 47/47, Complete, 2026-11-08.
- **21-VERIFICATION.md:** a new appended addendum closes open items 2 (21-45 Task B) and 3 (21-46), with run 42510466003 as the evidence. Nothing above it was changed.
- **Re-checked here, read-only:**
  - `gh run view`: run 42510466003 was a `workflow_dispatch` on `80e0d6a7…`, conclusion success, 18:31:54Z to 18:40:14Z. The public log line reads `1 passed (2.9m)`.
  - `gh pr view 61`: MERGED as `80e0d6a`.
  - `git ls-remote` on drupal.org: group_treasury `1.0.0-alpha2` resolves to `07b9e5b`.
- **Still open, as ruled:** only SC7's human half, carried to Phase 24.
- STATE.md is untouched. I also left `.planning/config.json`, which has an uncommitted change in this lane that isn't mine, out of the commit.
- This commit also records the orchestrator's text that was uncommitted in the lane: your last two entries in this file, and the 2026-11-08 ruling section in 21-RULINGS-1108.md.
