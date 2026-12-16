---
phase: 21-real-safe-reads-balances
plan: 41
subsystem: e2e-test-infrastructure
status: complete
tags: [e2e, playwright, eip-1193, siwe, anvil, test-wallet, CHAIN-02]
requires: ["21-39", "21-40"]
provides:
  - "tests/e2e/playwright.config.ts: the wallet e2e config; refuses a base URL outside .test and loopback hosts"
  - "tests/e2e/wallet/test-wallet.ts: isAllowedTestHost, TestWalletRefused, assertSuiteFork, forkRpc, devAccounts, installTestWallet, signInWithEthereum (plus readForksRun, parseWalletError, toChecksumAddress, e2eBaseUrl)"
  - "tests/e2e/helpers/site.ts: siteDdev, siteDrush, siteScript, siteDir"
  - "tests/e2e/global-setup.ts: chain check, fixture-module refusal, seed, process.env.LN_E2E"
  - "tests/e2e/seed-e2e.php: e2e-organizer, e2e-approver, e2e-member with anvil dev accounts 0, 1, 2"
  - "tests/e2e/siwe.e2e.ts and tests/e2e/wallet-guard.e2e.ts"
  - "gates/e2e-wallet-guard-proof.txt: m1 to m8 (plus m1a, m1b), caught 10 of 10"
affects: ["21-42", "21-43", "21-44", "21-45", "21-30"]
tech-stack:
  added: []
  patterns: ["injected EIP-1193 wallet through exposeBinding + addInitScript", "keyless signing by anvil's unlocked dev accounts", "bridge errors carried across the binding as a tagged JSON message", "planted-mutation sweep with an exactly-once anchor check"]
key-files:
  created:
    - tests/e2e/playwright.config.ts
    - tests/e2e/global-setup.ts
    - tests/e2e/wallet/test-wallet.ts
    - tests/e2e/helpers/site.ts
    - tests/e2e/seed-e2e.php
    - tests/e2e/siwe.e2e.ts
    - tests/e2e/wallet-guard.e2e.ts
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/gates/e2e-wallet-guard-proof.txt
  modified: []
decisions:
  - "A Playwright binding drops an error's code, so the bridge throws `LN_WALLET_ERROR {json}` and the page-side provider rebuilds {code, message, data.reason}"
  - "Case (2)'s cross-host frame is https://fresh3-e2e.ddev.site/robots.txt: Drupal pages send X-Frame-Options SAMEORIGIN"
  - "installTestWallet checks the e2e base URL (LN_E2E_BASE_URL or https://fresh3.test); a BrowserContext has no public base URL getter"
  - "EIP-55 checksums use a small keccak-256 in test-wallet.ts (no keccak package is installed; Node's sha3-256 is NIST SHA-3), self-checked against anvil dev account 0"
metrics:
  duration: "about 35 minutes"
  completed: 2026-11-07
actuals:
  tokens: 11800    # chars/4 over the added lines (47227 chars)
  tasks: 2
  commits: 2
plan_head_before: b6efb68cb7beae86c4e5b2cd52d3316eaf65803a
plan_head_after: 6cd82b24994047535aa4ce3cc45bb40be4121964
---

# Phase 21 Plan 41: The injected test wallet, SIWE on fresh3.test, and the guard test Summary

The e2e lane now has a keyless test wallet. Playwright injects it into fresh3.test pages.
Anvil signs for its own dev accounts, so no key exists in our code. The organizer signs in
with it through the site's own SIWE button. Every safety refusal of the wallet has a test,
and each test was seen to go red on a planted mutation.

## What was built

- **playwright.config.ts.**
  - Base URL from LN_E2E_BASE_URL, default https://fresh3.test.
  - At load it throws "e2e refused: <host> is not a .test or loopback host" for any other
    host. The check is the wallet's own isAllowedTestHost.
  - Bundled Chromium (no channel), headless, one worker, no retries, 180 s timeout.
  - Trace and video on every test. Screenshot on failure.
  - outputDir: LN_E2E_EVIDENCE_DIR (resolved against fresh3-work), else test-results/e2e.
  - Reporters: list, plus json at tests/e2e/.state/report-<network>.json.
  - For a .test host Chromium gets `--host-resolver-rules=MAP <host> 127.0.0.1`.
- **wallet/test-wallet.ts.**
  - The init script defines window.ethereum only in a frame whose own hostname passes
    isAllowedTestHost. It embeds that function's source, so it's one function.
  - The bridge `__lnTestWallet` checks `source.page.url()` and `source.frame.url()` on every
    call. Either one off an allowed host gets 4100, reason host.
  - assertSuiteFork, in order: loopback and not remote (no network call yet), anvil
    clientVersion, the recorded instanceId, the recorded chain id.
  - It runs at install and again before every personal_sign, eth_signTypedData_v4 and
    eth_sendTransaction.
  - Signatures and sends only for the selected account (4100, reason account). The address
    check is lowercase on both sides, because ethers lowercases it.
  - The read allowlist is the plan's list, unchanged. Everything else gets 4200.
  - wallet_switchEthereumChain: null for the current chain, 4902 for any other.
  - personal_sign payloads are decoded into signedMessages.
  - The module has no side effects at import, so `--list` works without the global setup.
- **helpers/site.ts.** Every ddev and drush call goes through `site.sh exec` from the
  fresh3-work root. siteScript copies the PHP file into the site's
  tests/e2e/.state/scripts/ and runs it with `drush php:script`.
- **seed-e2e.php.** Loads or creates e2e-organizer (Wren Organizer), e2e-approver (Linden
  Approver) and e2e-member (Sorrel Member). They are active and verified.
  - The address is set only when the field is empty, lowercase.
  - It refuses if another user holds the address, and doesn't touch that user.
  - It reloads the user and checks the address stuck.
  - It prints `LN_E2E_USERS={json}`.
- **global-setup.ts.** Checks the suite chain ("start the chain first: bash
  tests/e2e/fork/fork.sh up <network>" on failure). Refuses while
  safe_smart_accounts_rpc_fixture is enabled. Seeds with dev accounts 0, 1 and 2. Sets
  LN_E2E.
- **siwe.e2e.ts.** The organizer signs in with dev account 0. Then:
  - /user lands on /user/<organizer uid>;
  - users_field_data.login is at least the start time;
  - the signed message's first line names fresh3.test and its second line is the
    organizer's checksummed address;
  - it has `URI: https://fresh3.test`. Nothing checks the chain line.
- **wallet-guard.e2e.ts.** Cases (1) to (11) from the plan, one test each.

## The site

- fresh3-e2e, unchanged from 21-40: fresh3 ea998a9, safe_smart_accounts 3ee516d,
  group_treasury 5df7a87, siwe_login e929122. No rebuild was needed: 21-41 needs no newer
  SSA code.
- Seeded users: e2e-organizer uid 2, e2e-approver uid 3, e2e-member uid 4.
- No module was enabled or uninstalled.

## How it was verified

- **Preconditions:** @playwright/test 1.63.0 present; `/user/login` on fresh3.test 200; the
  fixture module not enabled.
- **Task 1 verify 1** (chain up, siwe.e2e.ts, chain down): exit 0, `1 passed`. Passed on the
  first run and again on the exact verify (tracer gate).
- **Task 1 verify 2:** trace.zip and video.webm present. Exit 0.
- **Task 1 acceptance:** addInitScript 1, exposeBinding 1, `frame.url()` 1, no key-shaped
  names in the wallet, setup or config, "Chain ID" 0, `channel:` 0.
- **Task 2 RED step:** all 11 cases passed against Task 1's wallet. No guard was missing.
- **Task 2 verify 1** (chain up, guard spec, chain down): exit 0, `11 passed`.
- **Task 2 verify 2:** exit 0.
  - With LN_E2E_BASE_URL=https://fresh3-e2e.ddev.site, `--list` fails with
    "e2e refused: fresh3-e2e.ddev.site is not a .test or loopback host".
  - With the default it lists wallet-guard.e2e.ts.
  - The proof log has m1 to m8 with named red tests, and `clean: 11 passed`.
  - `git diff --quiet -- tests/e2e/wallet` exits 0.
- **Task 2 acceptance:** 11 `test(` cases. Case (3) asserts
  `expect(spy.calls.length).toBe(0)`.
- **Whole suite:** `12 passed` (SIWE plus the 11 guard cases), then the chain was stopped.
- **Guard stability:** after the case (2) fix the guard spec passed every run: 5 runs in a
  row, 3 more after the case (1) extension, the final sweep's pristine and clean runs, the
  verify and the whole-suite run.

## The mutation sweep

- Runner: a Node script in the session scratchpad (`mutate-21-41.mjs`, not committed).
  - Saves a copy of test-wallet.ts first, and restores from that copy after each mutant.
  - Each mutant's anchor must occur exactly once, or it counts as an anchor error.
  - The pristine run must be green first.
  - It resets the chain after m6 and m7, which change chain state when they get through.
- Final sweep, on test-wallet.ts sha256 `13181f6c…40cb` and wallet-guard.e2e.ts sha256
  `0b0b9beb…5b82`:
  - `pristine: rc=0 passed=11/11`
  - `caught 10 of 10; anchor errors: 0`
  - `clean: rc=0 passed=11/11`
- Each mutant turned exactly its expected cases red, on the guarding assertion:

  | Mutant | Red |
  |--------|-----|
  | m1 bridge host checks off | (1), (2) |
  | m1a frame check only off | (2) |
  | m1b page check only off | (1) |
  | m2 instanceId check off | (5), (7) |
  | m3 window.ethereum on every host | (1), (2) |
  | m4 chain id check off | (6) |
  | m5 loopback and remote check off | (3) |
  | m6 anvil_* through the allowlist | (8) |
  | m7 selected-account check off | (9) |
  | m8 clientVersion check off | (4) |

- This sweep replaces two earlier ones (see Deviations 3 and 4).

## Deviations from Plan

### Auto-fixed issues

**1. [Rule 1 - Bug] The cross-host iframe can't be a Drupal page**
- **Found during:** Task 2, before writing case (2).
- **Issue:** Drupal sends `X-Frame-Options: SAMEORIGIN`. An iframe of
  https://fresh3-e2e.ddev.site/user/login would land on a Chrome error page.
- **Fix:** case (2) frames https://fresh3-e2e.ddev.site/robots.txt, which has no such
  header. The host check is what's under test, not the page.
- **Commit:** 6cd82b2

**2. [Rule 1 - Bug] The bridge errors lost their code**
- **Found during:** design, before Task 1.
- **Issue:** a Playwright binding passes only an error's message to the page. ethers and
  the guard tests need `.code` and the reason.
- **Fix:** the bridge throws `LN_WALLET_ERROR {"code":…,"reason":…,"message":…}`. The
  provider rebuilds an error with `code`, `message` and `data.reason`. A direct binding call
  rejects with the same tagged message, which the tests parse with parseWalletError.
- **Commit:** 5bd502a

**3. [Rule 1 - Bug] Case (2) was flaky**
- **Found during:** the first sweep. Case (2) also went red under m4, m5 and m7, with
  `expect(received).toBeDefined()`.
- **Issue:** a new iframe starts at about:blank. The test looked for the data: frame before
  it had its URL.
- **Fix:** the test waits until each frame has its own URL and has loaded. The first
  sweep's count was dropped.
- **Commit:** 6cd82b2

**4. [Rule 2 - Missing test] Nothing tested the bridge's page check on its own**
- **Found during:** an extra mutant, m1b (page check off, frame check kept), which turned
  nothing red.
- **Issue:** in case (1) the calling frame is the page itself, so the frame check refused
  it alone.
- **Fix:** case (1) also frames https://fresh3.test/robots.txt inside the non-.test page.
  That frame passes its own host check, so only the page check can refuse it. m1b now
  turns (1) red. The whole sweep was run again.
- **Commit:** 6cd82b2

### Other notes

- installTestWallet checks the e2e base URL from LN_E2E_BASE_URL (default
  https://fresh3.test) instead of the context's. A BrowserContext has no public base URL
  getter. The config uses the same value.
- The plan's "rejects with 4100" for a data: iframe holds: Playwright installs the binding
  in data: frames too, and the bridge refuses them.
- `bridge` uses `source.page.url()` and `source.frame.url()` without optional chaining, to
  match the plan's acceptance grep. The first draft used `?.` and the grep counted 0.
- The seed also stops if a seeded user already has a different address. The plan was
  silent on that case.
- eth_signTypedData_v4 goes through the same account check as eth_sendTransaction, but no
  case signs typed data. m7 is caught through the send. 21-42 may want a typed-data case.
- The SIWE flood (5 failed verifies per address in 6 h) was never hit. No flood row was
  cleared.
- `commits: 2` counts this plan's commits (5bd502a, 6cd82b2). `git rev-list --count` over
  the ledger range gives 5: other lanes committed in parallel.

## Findings for the orchestrator (not fixed)

- No product bug found.
- Still open from 21-40: the SIWE statement on the lane site is "Sign in to Drush
  Site-Install" (site:install's default site name).

## Known Stubs

None.

## Threat Flags

None beyond the plan's register.
- T-21-106 and T-21-107: cases (1) to (10) and the mutation log.
- T-21-108: the key-name grep is empty.
- T-21-110: the global setup refuses while the fixture module is enabled.

## Disk, load and timing

- Disk: 40 GB free at the start and at the end.
- Load: the 1-minute average peaked at 5.2, during the sweep.
- A guard spec run takes about 6 s. A full sweep (pristine, ten mutants, clean) takes about
  90 s.

## Resume notes (e2e lane)

- 21-42 is next. Not started.
- fresh3-e2e is running at the 21-40 identity (fresh3 ea998a9, SSA 3ee516d). No anvil chain
  is running.
- Run the suite from fresh3-work:
  ```
  bash tests/e2e/fork/fork.sh up ethereum_sepolia
  npx --no-install playwright test -c tests/e2e/playwright.config.ts
  bash tests/e2e/fork/fork.sh down all
  ```
- The seeded users exist on fresh3-e2e: uids 2, 3, 4 (dev accounts 0, 1, 2). A
  `build.sh --reinstall` removes them; the next global setup seeds them again.
- If 21-42 needs the newest SSA, refresh first with `bash tests/e2e/site/build.sh`, and
  record the SHA from the identity file.

## Self-Check: PASSED

Commits 5bd502a and 6cd82b2 are on HEAD and pushed. All eight created files exist.
