---
phase: 25-group-governance-snapshot-zodiac-hats
plan: 10
subsystem: gas-sponsor-drupal
status: complete
tags: [gas_sponsor, drupal-contrib, sponsor-seam, waap-f3, relayer-client, v10, d-01, d-03, d-30, d-38, gas-01, ux-01]
requires:
  - phase: 25-group-governance-snapshot-zodiac-hats
    provides: 25-04 to 25-08 relayer HTTP API (repos/gas-sponsor-relayer README), 25-09 lane relayer and compose env, 25-11 module shape and GuardTest, 25-01 approved canvas board 9 (D-38)
  - phase: 21-real-safe-reads-balances
    provides: safe_smart_accounts SafeUi (banner, amount, updated stamp, Short ID, inline alert, network label), TokenAmount, NetworkRegistry, SafeKernelTestBase (lane symlink to the 25-governance-requests branch)
provides:
  - repos/gas_sponsor, a new local git repo on 1.0.x (no remote), module gas_sponsor, GPL-2.0-or-later
  - Drupal\gas_sponsor\GasSponsorInterface (status, registerGroup, sponsorSafeExecution, registerName, job, startExecution, postAnswer, execute, events)
  - SelfHostedRelayer and SelfHostedRelayerFactory; services logger.channel.gas_sponsor, gas_sponsor.relayer, alias gas_sponsor.sponsor, gas_sponsor.dates
  - Value\SponsorStatus and Value\CapWindow (cap windows per scope, D-38)
  - Exception\SponsorException and its five subclasses (NotConfigured, Unavailable, Refused, Conflict, CapReached with getLimit, getUntil, getMonthStartsAt, getScope)
  - Ui\GasSponsorDates (FULL, SHORT, TIME, MONTH; full, short, timeOrShort, relative, monthName in UTC, addCacheContext)
  - route gas_sponsor.network_fees at /admin/community/network-fees, permission 'view network fee account' (restrict access), menu link under system.admin_config_services
  - Form\NetworkFeeRefreshForm (flood 6 per 60 s per person), State key gas_sponsor.last_status
  - hook_gas_sponsor_covered_groups_alter() (gas_sponsor.api.php)
  - test module gas_sponsor_fixture (State key gas_sponsor_fixture.scenario; configured, cap_day, cap_month, cap_month_next, low_balance, unreachable, not_set_up, no_groups)
  - settings.php $settings['gas_sponsor'] relayer_url, relayer_token, low_balance_wei
  - localnodes_web3 depends on gas_sponsor and grants 'view network fee account' to sitemanager at install
affects: [25-12 onward on the Drupal lane, 25-15 and 25-16 (sponsored sends through gas_sponsor.sponsor), 25-23 and 25-24 (proposal steps), 25-25 (events feed for organizer alerts), R5 sponsored execute in SSA, 25-28 publish and gate list, Phase 27 EAS (reuses the relayer)]
tech-stack:
  added: []
  patterns:
    - one intent-based interface behind a service alias as the backend seam (no plugin manager until a second backend exists)
    - http_errors off and a status-code map, so no Guzzle exception (which carries the bearer header) is ever logged or chained
    - per-scope cap windows in the value object, rendered one Limits block per scope
    - last good read stored in State with per-network balances, so a failed read shows labelled last-known values and never a zero
    - date patterns held once in a UI helper that formats in the viewer's timezone and adds the timezone cache context; month names read in UTC
    - decorator test module that does not inject the decorated backend, so nothing can leave the site
key-files:
  created:
    - repos/gas_sponsor/gas_sponsor.info.yml
    - repos/gas_sponsor/composer.json
    - repos/gas_sponsor/README.md
    - repos/gas_sponsor/LICENSE.txt
    - repos/gas_sponsor/phpstan.neon
    - repos/gas_sponsor/.gitlab-ci.yml
    - repos/gas_sponsor/gas_sponsor.services.yml
    - repos/gas_sponsor/gas_sponsor.routing.yml
    - repos/gas_sponsor/gas_sponsor.permissions.yml
    - repos/gas_sponsor/gas_sponsor.links.menu.yml
    - repos/gas_sponsor/gas_sponsor.module
    - repos/gas_sponsor/gas_sponsor.api.php
    - repos/gas_sponsor/src/GasSponsorInterface.php
    - repos/gas_sponsor/src/SelfHostedRelayer.php
    - repos/gas_sponsor/src/SelfHostedRelayerFactory.php
    - repos/gas_sponsor/src/Value/SponsorStatus.php
    - repos/gas_sponsor/src/Value/CapWindow.php
    - repos/gas_sponsor/src/Exception/ (SponsorException and five subclasses)
    - repos/gas_sponsor/src/Controller/NetworkFeeAccountController.php
    - repos/gas_sponsor/src/Form/NetworkFeeRefreshForm.php
    - repos/gas_sponsor/src/Ui/GasSponsorDates.php
    - repos/gas_sponsor/templates/gas-sponsor-network-fee-account.html.twig
    - repos/gas_sponsor/templates/gas-sponsor-spend-meter.html.twig
    - repos/gas_sponsor/tests/modules/gas_sponsor_fixture/ (info, services, src/FixtureSponsor.php)
    - repos/gas_sponsor/tests/src/Unit/SelfHostedRelayerTest.php
    - repos/gas_sponsor/tests/src/Unit/GuardTest.php
    - repos/gas_sponsor/tests/src/Kernel/NetworkFeeAccountTest.php
    - repos/gas_sponsor/tests/src/Kernel/FrozenClock.php
    - html/modules/custom/localnodes_platform/modules/localnodes_web3/tests/src/Kernel/NetworkFeePermissionTest.php
    - html/modules/contrib/gas_sponsor (gitignored symlink to ../../../repos/gas_sponsor)
  modified:
    - html/sites/default/settings.php
    - html/modules/custom/localnodes_platform/modules/localnodes_web3/localnodes_web3.info.yml
    - html/modules/custom/localnodes_platform/modules/localnodes_web3/localnodes_web3.install
decisions:
  - "The relayer's /status chains map is shown as one Network line and one Balance row per registry entry the relayer serves, in registry order. One served network renders exactly as canvas board 9; with several, each Balance row carries the network's registry label. A chain the relayer serves but the registry lacks is not shown."
  - "configured: false on a 200 /status is the not-set-up state, the same as a 503 or missing settings (the relayer README's keyless case)."
  - "The page reads the sponsor on every load and is never cached (max-age 0). Refresh balance is a flood-limited POST (6 per minute per person) that reloads the page at Balance; the read happens on load. A freshness cache was tried in design and dropped, because it hid scenario changes."
  - "When the read fails, the page keeps the last good read's meters, Add funds and Groups covered, as canvas frame v10-unreachable shows (board 9 approved, D-38). Only the balance is labelled 'Last known' with its age. With nothing known, only the alerts and the balance failure show: no meter, no account, no list, no zero."
  - "Limit alerts come only from a live read, never from stale values. 'Reached' means spent at or over the cap."
  - "The low-balance floor is $settings['gas_sponsor']['low_balance_wei'] from SPONSOR_RELAYER_LOW_BALANCE_WEI, default 0.02 ETH, the relayer's own default. It is a setting, not config."
  - "Groups covered lists each group's voting space name; hook_gas_sponsor_covered_groups_alter() lets a group-aware module show names or links (D-03: gas_sponsor knows no groups)."
  - "The spend meter's bar is a native progress element (aria-hidden) inside a div with role=progressbar, aria-valuemin 0, aria-valuemax 100, aria-valuenow (whole percent, BigInteger, rounded down) and aria-valuetext '<spent> of <cap> ETH'. No inline style."
  - "Relayer answers 400, 404 and 413 map to SponsorRefusedException (nothing sent) beside 403; 500 and 502 map to SponsorUnavailableException; every 503 (not_configured, chain_not_available, web3_disabled) is SponsorNotConfiguredException. A reason code reaches a log line only when it matches [a-z0-9_:]{1,64}."
  - "The page's h1 and browser title are 'Network Fee Account' (Title Case, 22-UI-SPEC Part 6, which wins over 25-UI-SPEC by its own rule); the menu link is 'Network fee account'."
requirements-completed: [GAS-01, UX-01]
metrics:
  duration: about 45 min (2026-11-08 10:50 to 11:35 UTC)
  completed: 2026-11-08
actuals:
  tokens: 47000
  tasks: 3
  commits: 3
plan_head_before: bdef74d39ab895f92594d3c9f342610f8a88e41b
plan_head_after: f7adb5879585bfb211ecf32d1e431e4078bd2f91
module_commits: 6
module_head: 3d0a5dd8f6233f8f93eec9e324a4de0ddd9495e9
---

# Phase 25 Plan 10: gas_sponsor, the sponsor seam and the Network Fee Account page Summary

A new generic drupal.org-style module, gas_sponsor, gives the site one intent-based interface for sponsored sends (WAAP-F3), a relayer client that maps every relayer answer to a typed exception without ever logging the token, and the stewards' read-only Network Fee Account page in every V10 state, with D-30 dates and the month name computed from the cap's own UTC month.

## What was built

**Task 1, the tracer (module RED c7ee1b5, GREEN e19da91; fresh3 5fab3ff).** `git init -b 1.0.x repos/gas_sponsor` with no remote, and the gitignored symlink `html/modules/contrib/gas_sponsor`. settings.php gained a commented block that maps `SPONSOR_RELAYER_URL` and `SPONSOR_RELAYER_TOKEN` into `$settings['gas_sponsor']` only when the environment holds them, plus the optional low-balance floor. The service `gas_sponsor.relayer` is built by `SelfHostedRelayerFactory::create(@http_client, @logger.channel.gas_sponsor)`, which reads those settings and never throws, so the fixture can decorate it in the not-set-up state. `gas_sponsor.sponsor` is a public alias to it. `GasSponsorInterface` documents every intent and the exceptions each can throw. The tracer test read GET /status through the mocked http_client and rendered the page with the bearer header checked. It was re-run after GREEN (2 tests) before Task 2 started.

**Task 2, every intent and the guards (RED fb5c4bc, GREEN 2e2256a).** `SelfHostedRelayer` sends each intent at the README's path and body: `POST /groups` (201 is new, 200 already registered), `POST /send/safe-exec` with gasPrice, gasToken and refundReceiver fixed at zero, `POST /send/ens`, `GET /jobs/:id`, `POST /send/reality/{add,answer,execute}`, and `GET /events?since=`. Values that can't be right are refused with `InvalidArgumentException` before any request. With `http_errors` off, answers map on the status code: 401 and network errors to SponsorUnavailable, 403, 400, 404 and 413 to SponsorRefused (with the reason), 409 to SponsorConflict, 429 to SponsorCapReached (limit, until, monthStartsAt, scope defaulting to 'community'), 503 to SponsorNotConfigured, and 500 or 502 to SponsorUnavailable. No Guzzle exception is logged or chained, and log lines carry the path, the status and a sanitized reason code only. `gas_sponsor_fixture` decorates `gas_sponsor.sponsor` with the eight State-selected scenarios. `cap_month` and `cap_month_next` differ only in monthStartsAt and the month reset.

**Task 3, every V10 state and the wiring (module RED 08534a5, GREEN 3d0a5dd; fresh3 RED 1ccecc9, GREEN f7adb58).** `Ui\GasSponsorDates` holds the D-30 patterns and formats in the viewer's account timezone (or the site default) through core date.formatter's custom type. `timeOrShort()` compares calendar days in that timezone, `relative()` returns a `<time datetime title aria-label>` whose title is the Full date, and `monthName()` reads UTC. The controller builds the states from typed exceptions plus the State-stored last good read, with per-network balances kept apart, and renders one Limits block per cap scope. The refresh form is a Form API POST with core flood. The module got its README (the seam, settings.php keys, the relayer API it calls, security notes), the GPL-2.0 LICENSE.txt, phpstan.neon (level 6, one documented ignore for hook_theme's array type, which Drupal's standard forbids documenting) and drupal.org's .gitlab-ci.yml. localnodes_web3 depends on gas_sponsor, and `localnodes_web3_install()` calls the new `_localnodes_web3_grant_network_fee_permission()`.

## Commits

| Repo and branch | Commit | What |
|---|---|---|
| gas_sponsor `1.0.x` | c7ee1b5 | test: network fee account page reads the relayer status (25-10) |
| gas_sponsor `1.0.x` | e19da91 | feat: sponsor seam, relayer client status and network fee page (D-01, 25-10) |
| gas_sponsor `1.0.x` | fb5c4bc | test: every sponsor intent, typed errors and the module guards (25-10) |
| gas_sponsor `1.0.x` | 2e2256a | feat: all sponsor intents, typed errors, guards (25-10) |
| gas_sponsor `1.0.x` | 08534a5 | test: every network fee page state, dates and refresh flood (25-10) |
| gas_sponsor `1.0.x` | 3d0a5dd | feat: every network fee page state, D-30 dates, contrib packaging (25-10) |
| fresh3 `main` | 5fab3ff | feat(25-10): settings.php maps the sponsor relayer URL and token into gas_sponsor |
| fresh3 `main` | 1ccecc9 | test(25-10): site managers get the network fee permission at install |
| fresh3 `main` | f7adb58 | feat(25-10): localnodes_web3 depends on gas_sponsor and lets site managers see network fees |
| fresh3 `main` | next commit | docs(25-10): this summary, the ROADMAP tick, the resume-table row and the inbox entry |

`commits: 3` is measured with `git rev-list --count bdef74d..HEAD` before the docs commit. `module_commits: 6` is `git -C repos/gas_sponsor rev-list --count HEAD`. Nothing was pushed.

## Verification run

Every run used `DDEV_NETWORK=ddev-fresh3-p25_default` and `DDEV_WEBSERVER_IMAGE=ddev/ddev-webserver:v1.25.4-fresh3-p25-built`.

- RED evidence: Task 1, 2 errors ("Unavailable module: 'gas_sponsor'"). Task 2, 26 errors in SelfHostedRelayerTest; GuardTest already passed on the Task 1 tree. Task 3, 3 errors and 10 failures in NetworkFeeAccountTest (missing LAST_STATUS_KEY, refresh form, alerts, dates, cache context, menu link), and 2 errors and 1 failure in NetworkFeePermissionTest (helper undefined).
- Task 1 verify (`--filter NetworkFeeAccountTest`): OK, 2 tests, 33 assertions; re-run as the tracer gate.
- Task 2 verify (`--filter 'SelfHostedRelayerTest|GuardTest'`): OK, 37 tests, 254 assertions.
- Task 3 verify chain, exit 0:
  - `run-phpunit.sh repos/gas_sponsor/tests`: OK, 57 tests, 664 assertions;
  - `run-phpunit.sh html/modules/custom/localnodes_platform/modules/localnodes_web3/tests`: OK, 20 tests, 384 assertions;
  - phpcs with Drupal and DrupalPractice on php, module, inc, install, yml and twig: no output;
  - phpstan: `[OK] No errors`.
- Acceptance: `git -C repos/gas_sponsor remote` prints nothing; no CLAUDE.md; `grep -c SPONSOR_RELAYER_TOKEN settings.php` is 1; the month-name grep over src and templates prints nothing; the hook_update grep on localnodes_web3.install prints nothing; `gas_sponsor:gas_sponsor` appears once in localnodes_web3.info.yml. SelfHostedRelayerTest fails if GasSponsorInterface gains a method without a case (reflection). GuardTest names its planted violations and its must-not-fire words ("what", "that", "chat", "safety", "safe").
- phpcs on the changed localnodes_web3 files is clean; `scripts/ci/check-web3-gates.sh` is clean.
- Real-site check on the lane: `drush en gas_sponsor` (pulled in safe_smart_accounts and siwe_login), the service resolved to SelfHostedRelayer, the route and its restricted permission were present, and a status read against the lane relayer gave SponsorUnavailableException with one log line holding the path and class only. The cause is the relayer, not this client: with the anvil forks stopped, its GET /status took 41 s (measured with curl from the web container), longer than the client's 10 s timeout (inbox item 4). All three modules were uninstalled again, so the lane site is back as it was.

## Deviations from Plan

**1. [Copy rule] Page title in Title Case.** The plan's behavior and the canvas say "Network fee account"; the h1 and browser title read "Network Fee Account". 22-UI-SPEC Part 6 (Tom, 2026-11-07) puts page titles in Title Case, and 25-UI-SPEC defers to 22 on any conflict; the orchestrator applied the same rule to the recipient page (25-ORCH-INBOX D-29 answer). Tests assert the Title Case form. Inbox item 2.

**2. [Rule 2, D-03] Groups covered shows space names.** V10 wants group names linked to the Votes tab; gas_sponsor knows no groups. It lists the relayer's `space` and offers `hook_gas_sponsor_covered_groups_alter()`. See Known Stubs. Inbox item 3.

**3. [Design reading] Several networks.** The relayer reports balances per chain (both Sepolia networks in the lane). The page shows one Network line and one Balance row per served registry entry; one network renders as the canvas. Recorded under decisions.

**4. [Design reading] Last-known values in the unreachable state.** The meters, Add funds and Groups covered keep the last good read without a "Last known" label, as canvas frame v10-unreachable shows (board 9 approved, D-38); 22-UI-SPEC Part 3's rule is met for the balance, which carries "Last known" and its age. Limit alerts are never built from stale values.

**5. [Test harness] Fixes between RED and GREEN in NetworkFeeAccountTest.** The asserted behavior did not change. (a) Setting REQUEST_TIME on the kernel request did not reach the page's clock, so a settable `FrozenClock` replaces `datetime.time` right after the fixture module is enabled. (b) A programmed Form API submission reports no redirect, so the refresh form's submit handler is called directly. (c) The menu tree is rebuilt before the link is read. (d) Expected copy uses raw apostrophes, because TranslatableMarkup output is not entity-encoded.

**6. [Scope] Files beyond the plan's list, all inside the new module:** `src/Form/NetworkFeeRefreshForm.php`, `src/Value/CapWindow.php`, `gas_sponsor.api.php`, `tests/src/Kernel/FrozenClock.php`. No shared module code outside the plan was edited.

**7. [Rule 3] The tracer's first GREEN had a deprecated `installSchema('system', ['sequences'])` line,** removed before the commit.

**8. [Process]** One Task 1 commit command ran `cd repos/gas_sponsor` after the root-pin guard, with every git call still `git -C <absolute path>`. One read-only `git stash list` slipped into an inspection command; it changed nothing. This file's commit also carries the orchestrator's uncommitted answer to the 25-14 entry in 25-ORCH-INBOX.md, which was already in the working tree.

## Known Stubs

| File | Line | Stub | Owner |
|---|---|---|---|
| repos/gas_sponsor/src/Controller/NetworkFeeAccountController.php | groups() | Groups covered shows each group's voting space name, not the group's name linked to its Votes tab, until a group-aware module implements `hook_gas_sponsor_covered_groups_alter()` | The plan that builds the Votes tab in safe_governance_group (V1); inbox item 3 asks the orchestrator to confirm |

The broken-windows ledger (`windows append`) was not written: lane rules allow only the ROADMAP verb. The stub is recorded here and in the inbox.

## Threat model

- **TM-90 (token in config or logs):** the URL and token are settings from the environment only; a sentinel token never appears in any log line or exception message across every error path, request bodies (signatures) and the relayer host are never logged, and no Guzzle exception is chained.
- **TM-91 (members see the page):** restricted permission, granted only to sitemanager at install; a 403 test with no relayer read.
- **TM-92 (stale or zero shown as current):** typed exceptions; last-known balance labelled with its age; no meter, list or zero when nothing is known; tests for unreachable, unreachable with nothing known, and not set up.
- **TM-152 (wrong month or reset):** month from monthStartsAt in UTC (a Denver viewer still reads November, the next window reads December), resets in the viewer's timezone with the zone named (Denver MST, Berlin CET), Time or Short by calendar day; the month-name grep is empty.
- **T-25-SC:** no package was installed.

No new surface outside the threat model.

## Gates

- **GitHub gate:** fresh3 f7adb58 (localnodes_web3 depends on gas_sponsor) and 1ccecc9 (a localnodes_web3 kernel test that enables gas_sponsor) must not reach GitHub main before gas_sponsor is in the production image; an enabled web3 instance would fail to rebuild, and CI would miss the module. 5fab3ff (settings.php) is safe on its own.
- gas_sponsor has no remote. Publishing to drupal.org waits for Tom's confirmation (the project exists and is empty).

## Handoff notes

- Callers inject `gas_sponsor.sponsor` (`GasSponsorInterface`) and catch `SponsorException` subclasses; a sponsor's answer is never proof, so read the receipt.
- R5 (sponsored execute in SSA) and 25-15/25-16 use `sponsorSafeExecution()`; 25-23/25-24 use `startExecution()`, `postAnswer()` and `execute()`; 25-25 polls `events()` with its own cursor.
- A11y runs (25-29) can show every V10 state by enabling `gas_sponsor_fixture` and setting `gas_sponsor_fixture.scenario`. Its times are fixed in November 2026.
- The lane symlinks `html/modules/contrib/gas_sponsor` and `safe_smart_accounts` must stay in place for later plans; see 25-14 deviation 3 before any `composer install`.
- The relayer's GET /status needs a per-chain time box (inbox item 4), and compose should pass `SPONSOR_RELAYER_LOW_BALANCE_WEI` to the opensocial service too (inbox item 5).

## Self-Check: PASSED

- Files exist: every file under key-files (the module's 35 tracked files, the fresh3 test, settings.php and the two localnodes_web3 files); `html/modules/contrib/gas_sponsor` is a symlink to `../../../repos/gas_sponsor`.
- Commits c7ee1b5, e19da91, fb5c4bc, 2e2256a, 08534a5 and 3d0a5dd are ancestors of gas_sponsor `1.0.x`; 5fab3ff, 1ccecc9 and f7adb58 are ancestors of fresh3 `main`.
