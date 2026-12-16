---
phase: 19-siwe-hardening-waap-login-threat-model
plan: 10
subsystem: auth
tags: [siwe, waap, uat, sri, import-map, fixture, kernel-test, d-09, d-13, d-19, waap-01]
status: complete

requires:
  - phase: 19-09
    provides: "siwe_login_waap on the local clone branch waap-connector (8b450b1), enabled on DDEV with WAAP_ENVIRONMENT=staging"
  - phase: 19-13
    provides: "siwe_login.handoff_store with STAGE_EMAIL / STAGE_USERNAME on 1.0.x (so on waap-connector)"
provides:
  - "19-WAAP-UAT.md: the Drupal page's module graph compared with sdk_integrity (6 of 6), the Drupal-page SRI negative control (enforced), and Tom's path outcomes with five findings"
  - "Two real WaaP-EOA fixtures (Google and email magic link, staging, DDEV) plus WaapSignatureFixtureTest (3 cases x 2 fixtures = 6 tests) on the local branch waap-connector at 7557ff2"
  - "Clone back on 1.0.x (9a53d51, equal to origin); siwe_login_waap uninstalled on DDEV; waap-connector never pushed"
affects: [19-11, 19-12]

actuals:
  tokens: 9000
  tasks: 2
  commits: 78
  plan_commits_fresh3: 4
  clone_commits: 2
  note: "commits is the measured rev-list count on fresh3 main from the ledger 868cef3 to plan_head_after. This plan's fresh3 commits are a440cdd, 9c7a422 and b521994, plus the docs commit that updates this SUMMARY for the email run; the other 75 are concurrent Phase 20/22 commits from another session on main and orchestrator commits (bf02913, a959ed7)"
plan_head_before: 868cef340855247c97560767988d3b0c03dabd9e
plan_head_after: a959ed77c2734716bac30b9b7d3d58a56f26bcd5
clone_head_before: 8b450b1
clone_head_after: 7557ff2

tech-stack:
  added: []
  patterns:
    - "Fixture-driven Kernel test: the site config (expected_domain, expected_uri origin, chain_id, TTLs) is derived from the captured message, the clock is set to Issued At + 5 s, and the nonce is planted with seedNonce()"
    - "Drupal-page SRI evidence over CDP (Log.entryAdded) with a one-chunk bad hash, restored byte-identically (drush cget --format=json + cmp)"

key-files:
  created:
    - repos/siwe_login/modules/siwe_login_waap/tests/fixtures/waap_eoa_siwe.json
    - repos/siwe_login/modules/siwe_login_waap/tests/fixtures/waap_eoa_siwe_email.json
    - repos/siwe_login/modules/siwe_login_waap/tests/src/Kernel/WaapSignatureFixtureTest.php
    - .planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-WAAP-UAT.md
    - .planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/browser-verify/waap-uat-a-drupal-modal.png
    - .planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/browser-verify/waap-uat-b-badsri-no-button.png
    - .planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/browser-verify/waap-uat-b-restored-modal.png
    - .planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/browser-verify/waap-uat-capture-init.js.txt
  modified: []

key-decisions:
  - "Both UAT paths ran in Tom's own Brave (Shields down), not agent-browser: Google refuses automation-controlled Chrome, and the email magic link must open in the browser that started the sign-in"
  - "WAAP-01 closed by Tom's ruling (2026-11-05): an email run was owed on top of the Google run, and the email magic-link run then passed"
  - "The negative control corrupted the relative chunk evm-dDrPUbNZ.mjs. Every module loads at page load, so the block stops the connector before it renders Sign in (0 buttons, 0 iframes), rather than at the click"
  - "The fixture keeps the dev site's statement 'Sign in to Drush Site-Install' verbatim; the tamper case changes one character of it"
  - "No validator or connector defect: the real signature passed on its first run, so there are no fixes on 1.0.x"

requirements-completed: [WAAP-01]

duration: "~45 min of executor time, spread over 2026-11-04T21:00Z to 2026-11-05T06:42Z (Tom's sign-in in between)"
completed: 2026-11-05
---

# Phase 19 Plan 10: WaaP UAT and real-signature fixture test Summary

**Tom signed in to the DDEV site through WaaP staging twice, first with Google and then with the email magic link. WaaP's EOA `0x3cC8…F5e2` signed the standard SIWE message, and siwe_login verified it and keyed the account (uid 12) by that address. The username step then renamed the account to `proofoftom`, and the email run logged that returning account straight in. Both captured message and signature pairs now sit in a Kernel test, which passes through siwe_login's single verification path. That covers login, the same email-verification hand-off as any signer (D-13), and the rejection of a one-character tamper. On the rendered Drupal page, all 6 SDK modules are integrity-pinned, and one wrong chunk hash blocks the whole WaaP graph.**

## Performance

- **Duration:** about 45 minutes of executor work. Wall-clock ran from 2026-11-04 ~21:00Z to 2026-11-05 06:42Z, because Tom's sign-in happened in between.
- **Tasks:** 2 of 2. Task 1 was the executor prep plus Tom's sign-in; Task 2 was the fixture test and the clone return.
- **Files:** 2 in the clone, 1 doc and 4 evidence files in fresh3.

## Accomplishments

- **Module graph on the Drupal page (D-09):** `/user/login` requested 6 jsDelivr modules, and all 6 are in `sdk_integrity`. The same-origin connector file and the WalletConnect stub are outside the CDN graph. The stub wasn't requested, and it's pinned through `local_modules`.
- **Drupal-page SRI negative control:** I gave `evm-dDrPUbNZ.mjs` a wrong hash. Chrome logged `Failed to find a valid digest … The resource has been blocked.`, and the page showed no Sign in button and no WaaP iframe. After the restore, `drush cget --format=json` was byte-identical to the saved value (sha256 `a73f72d4…`), and the iframe came back. The doc records `Drupal-page SRI: enforced (HeadlessChrome 154.0.0.0)`.
- **Live UAT:** the Google path passed, and the username step passed. The email magic-link path passed: the returning account uid 12 was logged in directly, and the response redirected to `/user/12/safe-accounts/create`. The wallet options are listed.
- **WaapSignatureFixtureTest:** 3 cases, each run for both fixtures (Google, email): 6 tests, 82 assertions, green on `waap-connector`.
  - (1) The real signature logs in, and `field_ethereum_address` is the fixture address.
  - (2) With `require_email_verification` on, the response redirects to `/siwe/email-verification`. The session is still anonymous, no account holds the address, and the hand-off is at `STAGE_EMAIL` and NULL at `STAGE_USERNAME`.
  - (3) A one-character change to the statement is rejected, and the session stays anonymous.
- **Mutation check (not committed):** with one hex digit of the fixture signature flipped, tests 1 and 2 fail with 401. They depend on the real signature, so they aren't vacuous. The fixture was restored and checked with `cmp`.

## Task Commits

| Task | Repo | Commit | Message |
|------|------|--------|---------|
| 1 (prep a-c) | fresh3 | a440cdd | docs(19-10): Drupal-page module graph and SRI negative control for the WaaP UAT (D-09) |
| 2 | clone `waap-connector` | 5de4b0d | test(waap): real WaaP-EOA signature verifies via siwe_login (WAAP-01, D-13) |
| 2 | fresh3 | 9c7a422 | docs(19): WaaP UAT evidence on the Drupal page (WAAP-01, D-09) |
| 2 (email run) | clone `waap-connector` | 7557ff2 | test(waap): second real WaaP-EOA fixture from the email magic-link path (WAAP-01) |

## Validator fixes on 1.0.x

none. The captured WaaP signature verified on its first run, so neither the validator nor the connector needed a fix. 1.0.x is still `9a53d51`, the same as `origin/1.0.x`.

## Verification (plan's automated checks)

- Verify 1: from a clean clone, switch to `waap-connector`, `ddev mutagen sync`, run the fixture test (`OK (6 tests, 82 assertions)` after the email fixture; 3 tests, 41 assertions before it), switch back to 1.0.x. rc=0.
- Verify 2: the clone is on `1.0.x`. `ls-remote origin refs/heads/waap-connector` is empty, and the fixture test is committed on `waap-connector` (5de4b0d).
- Verify 3: `git diff --name-only 1.0.x waap-connector` lists nothing outside `modules/siwe_login_waap/`.
- Verify 4: there is one `Drupal-page SRI:` line, and 19-WAAP-UAT.md is committed (9c7a422).
- Task 1 checks: the DB shows uid 12's `field_ethereum_address` is `0x3cc8b2231b69a88e7be061908ff98193d4b7f5e2`, the fixture address in lowercase. `jq -e '.message and .signature and .address'` on the fixture exits 0. `sdk_integrity` matched the saved value, checked by sha256 before the uninstall.
- `phpcs --standard=Drupal,DrupalPractice` on the test: clean.

## Deviations from Plan

1. **[Rule 3 - Blocking] The UAT ran in Tom's Brave, not in the prepared agent-browser window.** Google refuses sign-in in automation-controlled Chrome, and the email magic link has to open in the browser that started the sign-in. In Brave, Shields had to be down for the WaaP iframe to load. The Google run came first. Tom then ruled that an email run was owed for WAAP-01, and that run passed (2026-11-05). Each capture went to a scratch file, and the fixtures were built from them without the auth/account field. The Google capture's version of that field held an email; it has since been redacted in scratch.
2. **Dev-site config changed by the orchestrator:** `siwe_login.settings require_ens_or_username` was set to TRUE on the dev DB so that the username step would run. It is recorded in 19-WAAP-UAT.md and left as it is.
3. **Negative-control result shape:** because every module loads at page load, the bad chunk hash stopped the connector before it rendered the button. "Click Sign in" therefore found no button. That is still the blocked outcome the plan asks for (no waap.xyz iframe).
4. **PHPUnit invocation:** I ran the documented in-container form (`SIMPLETEST_DB=… vendor/bin/phpunit -c /var/www/html/html/core/phpunit.xml html/modules/contrib/siwe_login/…`), not the plan's shorter `ddev exec vendor/bin/phpunit …`. The test and the branch switches are the same.
5. **Extra fixture field:** `auth: "google"`, as the orchestrator asked.
6. **STATE.md, ROADMAP.md and REQUIREMENTS.md not updated here:** a concurrent Phase 22 session shares main, and this run's instructions were not to commit STATE.md. The orchestrator does those updates, including marking WAAP-01 complete.

## Findings for follow-up (from the UAT, not fixed)

- (a) Google blocks sign-in in automation-controlled Chrome, so a Google WaaP login can't run in agent-browser.
- (b) With Brave Shields up, the WaaP iframe navigation times out after 30 s, and the frame never appears.
- (c) A failed or timed-out WaaP step shows the member nothing. The connector's rejection path does call `showError()` (`Drupal.Message`). So either `login()` resolved empty and was treated as a cancel, or the message has nowhere to render. Not yet checked. Follow-up: make the failure visible.
- (d) A Google account with no WaaP account gets "Account not found" in WaaP's box. Question for human.tech: does a Google sign-in create a WaaP account?
- (e) The email magic link must open in the same browser that started the sign-in, so agent-browser can't run that path.
- (f) Drupal logout does not end the WaaP session. After `/user/logout`, Sign in went straight to a "Message signing request" as the previous WaaP identity. That's a shared-computer risk, although the next person still has to click Sign. The orchestrator cleared it with `window.waap.logout()`. Follow-up: call `waap.logout()` on Drupal logout. The TM row is the orchestrator's.

## TDD Gate Compliance

This task's test proves behaviour that already exists, using captured evidence. No production code was expected, so there's no RED commit: the test passed on its first run, which the plan allows (a failure would have pointed to a validator or connector defect). To show the test isn't vacuous, I ran a mutation check: one flipped signature digit fails both positive cases with 401. The tamper case is the built-in negative.

## Dev state after this plan

- Clone: on `1.0.x` at `9a53d51`, clean. `waap-connector` at `7557ff2` exists only locally.
- DDEV: `siwe_login_waap` is uninstalled, so its config, including `sdk_integrity`, was removed with it. The cache is rebuilt, and `/user/login` answers 200 with the legacy SIWE button. uid 12 (`proofoftom`, WaaP address) and uid 9 (19-09's test wallet) remain in the dev DB.
- agent-browser: no sessions open.

## Known Stubs

None added. The WalletConnect stub from 19-09 is unchanged.

## Threat Flags

None. The fixture holds only a public message, signature, address and host (T-19-29). The capture script stayed inert inside the WaaP iframe and was never used for the real run.

## Self-Check: PASSED

- FOUND: waap_eoa_siwe.json, waap_eoa_siwe_email.json and WaapSignatureFixtureTest.php on `waap-connector` (5de4b0d and 7557ff2 are ancestors of waap-connector).
- FOUND: 19-WAAP-UAT.md and the 4 browser-verify files; a440cdd and 9c7a422 are ancestors of fresh3 HEAD.
- The project-ID prefix `git grep` is empty in fresh3 and the clone; the fixture and the UAT doc contain no email address.
