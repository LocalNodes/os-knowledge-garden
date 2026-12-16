---
phase: 45-fee-wallet-service-site-enrolment-and-a-fund-creation-route
plan: "11"
subsystem: gas-sponsor-relayer, gas_sponsor, localnodes_web3
tags: [relayer, status, created-funds, coversSafe, D-26, tdd]
requires:
  - phase: 45
    provides: "45-08 createdFunds(db, siteUuid) and boundSite(policy, db); 45-04 gas_sponsor at 0d198e8"
provides:
  - "relayer GET /status: new last key createdFunds [{chainId, safe}], the list POST /send/safe-exec counts (D-24)"
  - "gas_sponsor SponsorStatus::createdFunds() and SponsorStatus::coversSafe(int $chain_id, string $safe): bool"
  - "createdFunds() also reads a confirmed slot whose stored status stayed sending (Read A)"
affects: [phase 39 (PaymentView switches groups() to coversSafe()), phase 41, 45-03 (self-bound relayer reads createdFunds), 45-02 (inserts M210 row between M209 and M211), 45-06]
tech-stack:
  added: []
  patterns: ["one list for the site's covered question, computed by the same function safe-exec uses"]
key-files:
  created:
    - repos/gas-sponsor-relayer/test/unit/status-created-funds.test.js
    - repos/gas_sponsor/tests/src/Unit/SponsorStatusCoversSafeTest.php
    - html/modules/custom/localnodes_platform/modules/localnodes_web3/tests/src/Kernel/CreatedFundStatusOnCronTest.php
  modified:
    - repos/gas-sponsor-relayer/src/server.js
    - repos/gas-sponsor-relayer/src/creations.js
    - repos/gas-sponsor-relayer/scripts/mutate.mjs
    - repos/gas-sponsor-relayer/test/MUTATIONS.md
    - repos/gas-sponsor-relayer/README.md
    - repos/gas_sponsor/src/Value/SponsorStatus.php
    - .planning/todos/done/2026-11-24-created-fund-payments-not-covered.md
key-decisions:
  - "createdFunds is computed in status() by createdFunds(db, boundSite(policy, db)), identical to safe-exec's list"
  - "coversSafe() checks the address pattern first, then walks groups() then createdFunds(), exact chainId, case-insensitive address"
requirements-completed: [P45-SC8]
status: complete
duration: ~3 h wall, most of it waiting for a busy machine
completed: 2026-11-24
commits: 9
plan_head_before: 0af3be8e0aec908204d77dac3c6af67be0c99239
plan_head_after: a55e310ea8be557509cc513129f82d37743f41aa
actuals:
  tokens: 8100
  tasks: 3
  commits: 9
---

# Phase 45 Plan 11: GET /status lists created funds and the site can ask coversSafe() (D-26) Summary

The relayer's `GET /status` now ends with `createdFunds`, the bound site's confirmed created funds, and gas_sponsor's `SponsorStatus::coversSafe()` answers TRUE for a registered group or one of those funds, FALSE for anything else. `commits: 9` counts this plan's commits across three repos (relayer 5, gas_sponsor 3, fresh3 1); `plan_head_before` and `plan_head_after` are the fresh3 heads around the one fresh3 commit (later fresh3 commits by other lanes are not this plan's).

## Built shape (for phases 39 and 41)

- **`SponsorStatus::coversSafe(int $chain_id, string $safe): bool`** (`repos/gas_sponsor/src/Value/SponsorStatus.php`). FALSE at once when `$safe` is not `0x` plus 40 hex digits. Otherwise TRUE when an entry of `groups()` or `createdFunds()` has the exact same `chainId` and the same address compared with `strtolower()`. `createdFunds(): list<array{chainId:int, safe:string}>`.
- **What lists a fund in `createdFunds`:** a slot of the relayer's bound site (`boundSite(policy, db)`: the operator's `policy.siteUuid` until 45-03) whose `slotState()` is `confirmed` (its own queue row has receiptStatus success), read from slots stored as `pending` and as `sending`. `safe` is the stored `predictedAddress`. A pending, sending, failed or not_sent slot, another site's slot, and an unbound relayer list nothing. A created fund is never in `groups`.
- **Parse:** `fromRelayer()` reads `createdFunds` leniently (missing or not an array = empty list); an entry must be an array with int `chainId` > 0 and a string `safe` that is an address, else `UnexpectedValueException('The status has a malformed created-fund entry.')`.
- **Phase 39 hand-off:** replace the `groups()` read at `PaymentView.php:1109` with `SponsorStatus::fromRelayer($stored['status'])->coversSafe($chain_id, $safe)`. The own-wallet branch and its text are phase 39's. `StatusMemory::remember()` stores the raw body, so the key survives (proved by `testStoredReadKeepsCreatedFunds` and the Kernel test). Until phase 39 switches, the payment page still reads `groups()`.
- **Known lag:** a created fund reads as covered from the first status refresh after its creation confirms: one cron interval, or at once when the Network Fee Account page is opened.

## Commits

Relayer (`repos/gas-sponsor-relayer`, base 5aaa136):

| Hash | Subject |
|---|---|
| d1f4f51 | test: GET /status lists a confirmed created fund apart from groups (red) |
| 008d778 | feat: GET /status lists the site's confirmed created funds apart from groups |
| 56c53b7 | test: a confirmed fund whose slot stayed sending is not listed (red) |
| fcfda00 | fix: created funds also read a confirmed slot whose stored status stayed sending |
| a73150e | test: what never lists as a created fund, the unchanged status shape, and their mutation records |

gas_sponsor (`repos/gas_sponsor`, base 0d198e8):

| Hash | Subject |
|---|---|
| 9300a27 | Status: tests that a fund the backend created counts as covered, failing first |
| d5fc9b3 | Status: read the funds the backend created for this site, and answer whether a fund's sends are covered |
| bd3160b | Status: tests for every coverage case, an older backend, malformed entries and the stored read |

fresh3: `a55e310e` test(45-11): a cron status refresh keeps the created funds ... todo closed for the status half (D-26). (SUMMARY committed separately after it.)

safe_smart_accounts HEAD at start and end: `2e8fe516072e3d1cf7b489767930602c700c9dc3` (unchanged).

## RED / GREEN evidence

- Relayer task 1: RED `d1f4f51` failed at `status-created-funds.test.js:49` (`createdFunds` undefined, expected `[]`), `# fail 1`; GREEN `008d778`, `npm test` `# pass 422` / `# fail 0`.
- Read A: RED `56c53b7`: `not ok 2 - status-created-funds D-26 (Read A): a confirmed creation whose slot stayed sending ...` (`# pass 2` / `# fail 1`; the no-row case passed and guards the filter); GREEN `fcfda00` (only `src/creations.js`), `npm test` `# pass 424` / `# fail 0`.
- gas_sponsor: RED `9300a27`: `ERRORS! Tests: 2, Assertions: 1, Errors: 2.` (`Call to undefined method ... createdFunds()`); GREEN `d5fc9b3`: `OK (2 tests, 6 assertions)`.

## Test results

- `npm --prefix repos/gas-sponsor-relayer test` on `a73150e`: `# pass 431` / `# fail 0`. `status-created-funds D-26` cases: 10 `ok` lines.
- `45-run-test.sh --filter SponsorStatusCoversSafeTest html/modules/contrib/gas_sponsor` on `bd3160b`: `OK (13 tests, 31 assertions)` (9 test methods; the data provider adds 5 cases).
- `45-run-test.sh --filter CreatedFundStatusOnCronTest html/modules/custom/localnodes_platform/modules/localnodes_web3`: `OK (2 tests, 21 assertions)`.

## Mutations (relayer, one at a time through `node scripts/mutate.mjs --only <id>`)

`--check`: `all finds occur once`. Baseline 431 pass.

| Id | Result |
|---|---|
| M199 | caught by 5 tests |
| M200 | caught by 2 tests |
| M208 | caught by 5 tests (first: `status-created-funds D-26: a fund is listed once its creation is confirmed ...`) |
| M209 | caught by 4 tests (first: `created-fund D-24: naming is unchanged ...`) |
| M211 | caught by 1 test (`status-created-funds D-26 (Read A): a confirmed creation whose slot stayed sending ...`) |

No survivors, so no extra test was needed. `scripts/mutate.mjs` holds M208, M209, M211 (`grep -cE 'id: "M(20[89]|211)"'` prints 3). `test/MUTATIONS.md` gained rows M208, M209, M211 in id order (M210 is plan 45-02's and takes its row between M209 and M211) and one History bullet; `git diff 601e78e HEAD -- test/MUTATIONS.md README.md` removes no line. Hand mutations of the status line (relayer): listing every stored slot with no site check fails tests 6 and 9; moving `createdFunds` before `groups` fails tests 8 and 9.

## gas_sponsor hand mutations (each restored by `git checkout`; tree clean after)

| Mutation | Caught by |
|---|---|
| (a) coversSafe ignores createdFunds | testCreatedFundIsCovered, testOtherChainIsNotCovered, testStoredReadKeepsCreatedFunds (`Failures: 3`) |
| (b) address compare is exact case | testCreatedFundIsCovered, testStoredReadKeepsCreatedFunds (`Failures: 2`) |
| (c) chain id not compared | testOtherChainIsNotCovered (`Failures: 1`) |
| (d) a missing createdFunds key throws | five tests, including testRegisteredGroupIsCovered and testOldRelayerBodyAnswersByGroupsOnly (`Errors: 5`) |
| (e) non-address input compared anyway | testNonAddressIsNeverCovered (`Failures: 1`) |

## Release evidence (gas_sponsor)

Final gas_sponsor commit: **`bd3160ba4d8a6f631be7222391d31ba2c44ec041`** (clean tree, branch p45-fee-wallet-routes). It supersedes plan 45-04's run.

1. `P45_TEST_TIMEOUT=3000 bash .../45-run-test.sh html/modules/contrib/gas_sponsor` (under a cross-lane test slot, load 14 or less): `OK (267 tests, 2631 assertions)`, runner exit 0.
2. `vendor/bin/phpcs --standard=Drupal,DrupalPractice --extensions=php,module,inc,install,yml -n repos/gas_sponsor`: exit 0.
3. `vendor/bin/phpstan analyse -c repos/gas_sponsor/phpstan.neon --memory-limit=1G --no-progress`: `[OK] No errors`, exit 0.

GuardTest rule: `grep -ciE '<network names>|<chain ids>|0x[0-9a-fA-F]{40}' repos/gas_sponsor/src/Value/SponsorStatus.php` prints 0.

## Deviations from Plan

**1. [Rule 1 - Bug] phpcs on the first GREEN gas_sponsor commit.** The class docblock's first line ran onto a second line ("Doc comment short description must be on a single line"). I fixed it and amended the unpushed commit (`d5fc9b3` is the amended hash) before any further work.
**2. [Process] RED/GREEN split of task 1.** The plan names one commit per repo for task 1; lane rule 7 asks for RED before GREEN, so each repo got a RED test commit and a GREEN commit. The relayer GREEN subject is the plan's.
**3. [Naming] A test method was renamed.** `testCreatedFundsNotAListIsEmpty` failed phpcs' lowerCamel check (`AList`), so it is `testCreatedFundsOfAnotherTypeAreEmpty`.
**4. [Test strengthening] The "no site" relayer test uses a file-backed database with a confirmed fund under another policy.** An empty database would not have caught a mutation that dropped the site check.
**5. [Todo] The todo was already under `.planning/todos/done/` in HEAD** (moved by the lead's commit `e9b5d41d`); my commit only added the `status`, `resolved` and `resolved_by` front matter and the closing paragraph.
**6. [Process] Slot rule.** Lane rule 12 arrived mid-plan: the full gas_sponsor suite was run under cross-lane slot-2 (taken 14:52, released by trap; verified gone). All other runs were short filtered runs or single `npm test` runs. Earlier runner attempts at load 50 or more exited 75 (busy) and are not results; the 45-run-test.sh runs quoted here were all exit 0 or the expected mutation failures.

## Known Stubs

None.

## Threat Flags

None. T-45-26 to T-45-28 mitigations are in place as the plan describes; T-45-29 accepted (chain ids and public fund addresses only, route keeps its bearer check and web3-off 503).

## Unverified

- No test runs a real relayer image against a real Drupal site; the link between them is the status body shape, checked on both sides by tests only.
- The payment page itself was not run (it still reads `groups()` until phase 39).
- Within the Kernel test, `localnodes_web3_cron()` runs without plan 45-05's catch-up (45-05 has not run); the test does not depend on it.

## Self-Check: PASSED

Commits d1f4f51, 008d778, 56c53b7, fcfda00, a73150e (relayer), 9300a27, d5fc9b3, bd3160b (gas_sponsor) and a55e310e (fresh3) exist on branch p45-fee-wallet-routes; created files exist.
