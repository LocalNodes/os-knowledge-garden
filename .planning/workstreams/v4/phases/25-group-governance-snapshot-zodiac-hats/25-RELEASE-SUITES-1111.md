# 25-28 Task 1 part A: full suites at the final HEADs

Run 2026-11-11 04:34 to 05:25 MST, lane `/home/dev/Code/localnodes/fresh3-p25`, DDEV project `fresh3-p25` (Drupal core 10.6.21, PHP 8.3.36, PHPUnit 9.6.38, PHPStan 1.12.34). No code changes, commits, pushes or tags. Raw logs: `scratchpad/release/logs/`, Q5(b) reports: `scratchpad/release/q5/`.

## Checked-out HEADs (all clean working trees, no checkout was needed: they were already at the final SHAs)

| Repo | Branch | SHA |
|---|---|---|
| fresh3 | main | `0c6373a5fd07` at start of run; `0d40b9c1a700` at end (a docs-only "25-28 resume note" commit landed during the run; no code path used here changed). Working tree carries uncommitted a11y evidence rewrites, see below |
| repos/safe_governance | 1.0.x | e64ee2b79929f9613fb97b99003a16978ff8c997 (local only; hub 883284c expected) |
| repos/gas_sponsor | 1.0.x | 5d5aeedadbdfbe7ed0ff35368d9ce2f00b8e64d8 |
| repos/safe_smart_accounts | 25-governance-requests | 0dc5af4341e1b18389c5cb507736763d6d9e93b5 |
| repos/group_treasury | 25-governance-requests | 623d966a8edb94922c3242b5ba85db0fade4bd90 |
| repos/gas-sponsor-relayer | main | 6a78cf0b6e4385d27243d553b103187f44f190db |
| repos/siwe_login | 1.0.x | bc76846e46b60a80793f38699da4587473ffe988 (`1.0.0-beta8-1-gbc76846`) |

How DDEV loads them: `html/modules/contrib/{safe_governance,gas_sponsor,safe_smart_accounts,group_treasury}` are relative symlinks to `../../../repos/<name>` (the lane's working copies; verified inside the web container, `repos/safe_governance` shows `e64ee2b` there). `localnodes_web3` is `html/modules/custom/localnodes_platform/modules/localnodes_web3` (part of fresh3). **`siwe_login` is NOT wired to `repos/siwe_login`**: `html/modules/contrib/siwe_login` is a real directory, the composer-installed `drupal/siwe_login 1.0.0-beta9` (40 files differ from `repos/siwe_login`). So the siwe_login SHA above is what is checked out, not what the site runs. `composer.lock` still names `drupal/group_treasury 1.0.0-alpha2` and `drupal/safe_smart_accounts 1.0.0-alpha1`; the symlinks override them. `drush cr` run after the checks; also run at the end.

## Suites

PHPUnit form: `PHPUNIT_IGNORE_CONTRIB_DEPRECATIONS=1 DDEV_NETWORK=ddev-fresh3-p25_default PHPUNIT_MODE=web DDEV_WEB_CONTAINER=ddev-fresh3-p25-web scripts/run-phpunit.sh <path under html/modules/...>` (web mode runs every test type, in the web container). Several suites ran in parallel in that container (each Kernel test uses its own table prefix), so durations are with contention.

**Caveat on web mode:** `run-phpunit.sh` exits on the web-mode branch before it applies `PHPUNIT_IGNORE_CONTRIB_DEPRECATIONS`, so the flag does nothing there. Suites whose Kernel tests boot Group print "Remaining self/indirect deprecation notices" (Group 2.3.2 field-type category, `group.membership_loader`) and PHPUnit exits **1 while reporting "OK"**. Affected: safe_governance/modules and group_treasury (web mode). I reran group_treasury in sidecar mode (the flag applies there, image `ddev/ddev-webserver:v1.25.5-fresh3-p25-built`): OK, exit 0. All results below are the PHPUnit "OK (...)" line unless a failure is named.

| # | Repo | Ref | Command (abridged) | Result | Time |
|---|---|---|---|---|---|
| 1a | safe_governance | e64ee2b | `run-phpunit.sh html/modules/contrib/safe_governance/tests` | **OK 490 tests, 8276 assertions** (0 fail, 0 error, 0 skip) | 14:00.98 |
| 1b | safe_governance | e64ee2b | `run-phpunit.sh html/modules/contrib/safe_governance/modules` | **OK 205 tests, 11889 assertions**; exit 1 from the deprecation-helper caveat only | 21:11.86 |
| 1c | safe_governance | e64ee2b | `cd repos/safe_governance && node --test tests/js/*.test.mjs` | **82 pass / 0 fail / 0 skip** (7 files) | 2.0 s |
| 1d | safe_governance | e64ee2b | `ddev exec vendor/bin/phpcs --standard=Drupal,DrupalPractice --extensions=php,module,inc,install,yml,twig repos/safe_governance` | **clean (exit 0, no output)** | 8 s |
| 1e | safe_governance | e64ee2b | `ddev exec vendor/bin/phpstan analyse -c repos/safe_governance/phpstan.neon --no-progress repos/safe_governance` | **[OK] No errors** (level 6) | 24 s |
| 2a | gas_sponsor | 5d5aeed | `run-phpunit.sh html/modules/contrib/gas_sponsor` | **OK 113 tests, 1595 assertions** (Unit + Kernel; no JS tests exist) | 1:10.77 |
| 2b | gas_sponsor | 5d5aeed | phpcs, same flags as 1d, `repos/gas_sponsor` | **clean** | 1.5 s |
| 2c | gas_sponsor | 5d5aeed | phpstan, `-c repos/gas_sponsor/phpstan.neon` | **[OK] No errors** | 12 s |
| 3a | safe_smart_accounts | 0dc5af4 | `run-phpunit.sh html/modules/contrib/safe_smart_accounts` | **OK 901 tests, 14544 assertions**, exit 0. **Test types that ran: Unit (12 files) + Kernel (37 files). The repo has no Functional or FunctionalJavascript directory, so nothing was left out** (same 901 as the earlier run) | 25:21.73 |
| 3b | safe_smart_accounts | 0dc5af4 | `cd repos/safe_smart_accounts && node --test tests/js/*.test.mjs` | **22 pass / 0 fail** (3 files) | 0.1 s |
| 3c | safe_smart_accounts | 0dc5af4 | phpstan with the repo's own `phpstan.neon` + `phpstan-baseline.neon` | **[OK] No errors** | 19 s |
| 4a | group_treasury | 623d966 | `run-phpunit.sh html/modules/contrib/group_treasury` (web mode) | **OK 249 tests, 8979 assertions**; exit 1 from the deprecation-helper caveat only. **Types: Unit (6 files) + Kernel (18 files); no Functional dirs** | 18:19.78 |
| 4b | group_treasury | 623d966 | same, sidecar mode (`PHPUNIT_MODE=sidecar DDEV_WEBSERVER_IMAGE=ddev/ddev-webserver:v1.25.5-fresh3-p25-built`) | **OK 249 tests, 8979 assertions, exit 0** | 9:33.84 |
| 4c | group_treasury | 623d966 | `cd repos/group_treasury && node --test tests/js/*.test.mjs` | **19 pass / 0 fail** (1 file) | 0.9 s |
| 4d | group_treasury | 623d966 | phpstan with the repo's own `phpstan.neon` + baseline | **[OK] No errors** | 18 s |
| 5 | gas-sponsor-relayer | 6a78cf0 | `npm --prefix repos/gas-sponsor-relayer test` | **343 pass / 0 fail / 0 skip** (68 suites); matches baseline 343. Fork suite not run (done: 26/26) | 6.4 s |
| 6a | localnodes_web3 | fresh3 `0c6373a5` | `run-phpunit.sh html/modules/custom/localnodes_platform/modules/localnodes_web3` | **FAIL: 35 tests, 542 assertions, 1 error + 1 failure**, same on rerun (deterministic). Details below | 0:58.7 / 0:58.9 |
| 6b | fresh3 root | `0c6373a5` | `npx --no-install vitest run tests/web3` | **FAIL: 6 files, 146 tests: 113 pass, 33 fail** (`safe-configuration-flows` 17 fail of 32, `safe-transaction-flows` 16 fail of 37); same on rerun. Details below | 1.3 s |
| 6c | fresh3 root | `0c6373a5` | `npx --no-install vitest run tests/a11y/arbitrator-fixture.test.ts` | **7 pass / 0 fail** | 0.8 s |
| 7 | fresh3 / governance a11y | see below | Playwright, all governance specs | **74 pass / 0 fail** | 3.9 min |

### Failures (not fixed, per instruction)

**6b vitest `tests/web3`: 33 failures, introduced by SSA `0dc5af4` ("no wallet send while another payment at the same nonce is sent and pending").** Evidence: with only `repos/safe_smart_accounts/js` swapped for `0dc5af4~1`, `safe-configuration-flows` and `safe-transaction-flows` pass (32/32 and 37/37 in the harness, no failures); with `0dc5af4`'s JS they fail. The commit makes `transaction-manager.js` and `safe-configuration-manager.js` POST `{"check": true}` to `/execute` right before `executeTransaction`. The fresh3 harness fetch mocks (`tests/web3/safe-transaction-flows.test.ts`, `safe-configuration-flows.test.ts`) don't answer that call, so they stop before the wallet (`expected [ 'fetch:execute' ] to have a length of 2 but got 1`, `expected false to be true` on the call order, etc.). Last commit touching these tests: `39d5bb43`, before `0dc5af4`. Needs the two harnesses updated for the pre-check; SSA's own `tests/js/*.test.mjs` (22) already cover it.

**6a localnodes_web3 `SafetyHelpLinksTest`: 2 failures, caused by a missing module branch, not by the Phase 25 code.** `testShippedNetworksHaveSafeAppLinks`: `Class "Drupal\group_treasury\Service\SafeAppLink" not found`. `testPaymentPageLinksTheHelpPage`: `'safe-payment-panel'` does not contain `safe-approve-help-links`. Both need the 22.1-15 module-side changes. Those live on the hub branches `22.1-member-safety` (group_treasury `1dbff16`, safe_smart_accounts `5bfcdb5`; `SafeAppLink.php` is in GT `22.1-member-safety`). I checked in the bare hubs: **neither `22.1-member-safety` branch is an ancestor of the hub `1.0.x` or of `25-governance-requests`**, and `git log -S SafeAppLink` finds nothing in the lane's GT or SSA history. So the Phase 25 SSA/GT heads do not contain the 22.1 member-safety changes that fresh3 main's tests (`74e17046`, `599d74ba`, `ab20d8c7`) already expect. This is a merge-order item for the release plan, not a flake. The other 33 tests in the suite pass.

## 7. Governance a11y (Playwright)

Command: `LN_BROWSER_CHANNEL=chromium LN_BASE_URL=https://fresh3-p25.ddev.site npx --no-install playwright test -c tests/a11y/playwright.config.ts governance` (the positional filter selects every spec file whose name contains "governance"). Local time of the run: **2026-11-11 04:49:55 to 04:53:51 MST** (3.9 min). Result: **74 passed, 0 failed, 0 skipped, no flaky**; "server-side AI calls during the run: []".

| Project | Spec | Passed |
|---|---|---|
| member | `governance.spec.ts` (V1 to V10 states in all personas, plus the D-30 dates test) | 67 / 67 |
| steward | `governance-keyboard.spec.ts` (V3 keys, V2/V4 panels, V6, V8 modal, keyboard walks, 320 px reflow, V7/V8 panels) | 7 / 7 |
| anonymous, onboarding | no governance spec is registered in these projects in `playwright.config.ts` | n/a |

(25-RELEASE.md recorded 72 in the 2026-11-08 run; this run found 74 because the Phase 25 fixes added tests since.)

**Blocker 6 (V4 safety-check clock dependence): fixed in the test.** `tests/a11y/helpers/governance-states.ts` line ~237, commit `6af42e50` (2026-11-09, "the V4 safety-check state accepts D-30 Short as well as Time"): the expectation regex is now `/Anyone can check the result until (?:[A-Z][a-z]{2} \d{1,2}, )?\d{1,2}:\d{2} [AP]M [A-Z]{2,4}\./`, so a deadline that falls on the next day ("Nov 12, 12:28 AM MST") also matches. This run (04:50 to 04:54 MST) did not cross midnight, so it passed on the same-day form and does not exercise the date form; the regex was read, not run across midnight.

Side effects of the run, left as found (not staged, not reverted): the 67 tracked `.planning/workstreams/v4/phases/25-.../a11y/axe-*.json` files are rewritten, plus 2 tracked `keyboard-V2-V4-panels.txt` and `keyboard-V8-withdraw.txt`. `tests/e2e/fork/forks.json` also shows modified in `git status`; the a11y suite does not write it, so it comes from the fork run, and it was not staged or committed.

## 8. Q5(b): phpcs and phpstan, last release vs HEAD (orchestrator ruling: HEAD adds NO new entries)

Method: `git worktree add --detach` of `1.0.0-alpha1` (SSA `4a3ee3f`) and `1.0.0-alpha2` (GT `07b9e5b`) into the scratchpad, bind-mounted over `/var/www/html/repos/<module>` in a throwaway container from the web image, so Drupal's symlinked module path resolves to the tag and file keys are identical (`repos/<module>/...`) at tag and HEAD. Worktrees removed and pruned afterwards; no changes in the repos. phpcs: exactly `vendor/bin/phpcs --standard=Drupal,DrupalPractice --extensions=php,module,inc,install,yml,twig,js --report=json repos/<module>`. Comparison key: relative file + source sniff + severity + message (line numbers ignored), as a multiset (an extra occurrence of an old message counts). phpstan: level 6, `treatPhpDocTypesAsCertain: false`, excluding `node_modules`, **no baseline** (neither tag has a phpstan config), same neutral config at both refs; key: file + identifier + message, with the line number inside `class@anonymous/...:N` names normalised (otherwise 10 anonymous-class entries look new only because their line moved). Analysis env: Drupal core 10.6.21, PHPStan 1.12.34, PHP 8.3.36. **GT was analysed against SSA at HEAD `0dc5af4` in both runs** (the symlinked module), so any difference comes from GT's own code.

| Module | Tool | Tag total | HEAD total | Entries at HEAD not at tag | Verdict |
|---|---|---|---|---|---|
| safe_smart_accounts | phpstan L6 | 739 | 738 | **0** (1 tag-only entry gone) | PASS |
| group_treasury | phpstan L6 | 324 | 324 | **0** | PASS |
| group_treasury | phpcs | 51 err, 22 warn | 51 err, 22 warn | **0** (identical key sets) | PASS |
| safe_smart_accounts | phpcs | 390 err, 21 warn | 416 err, 22 warn | **27 (5 new keys + 6 keys with more occurrences)** | **FAIL under the exact command** |

With the repos' own settings (phpstan.neon + baseline) SSA and GT are both "[OK] No errors" at HEAD (3c, 4d).

### New SSA phpcs entries at HEAD (all introduced after `a60d5d1`, the earlier "clear the findings" commit, i.e. in the 25-29 commits)

A. Five `Drupal.NamingConventions.ValidFunctionName.ScopeNotCamelCaps` errors in `tests/src/Kernel/SponsoredExecuteTest.php` (commit `3c771094`, "no wallet send while another payment... "), because of the "A" followed by a capital: 
- `Public method name "SponsoredExecuteTest::testPrecheckIsRefusedWhileASiblingSendIsOpen" is not in lowerCamel format` (line 828)
- `... "SponsoredExecuteTest::testPrecheckIsAllowedWithAClosedSibling" ...` (844)
- `... "SponsoredExecuteTest::testPrecheckIsRefusedForAPaymentAlreadySent" ...` (873)
- `... "SponsoredExecuteTest::testPageDoesNotOfferSendWhileASiblingSendIsOpen" ...` (903)
- `... "SponsoredExecuteTest::testPageOffersSendWithAClosedSibling" ...` (936)

B. One `Drupal.Classes.UnusedUseStatement.UnusedUse` (WARNING, "Unused use statement") in `src/Controller/SafeTransactionController.php`: `use Drupal\safe_smart_accounts\Entity\SafeTransactionInterface;` (line 24) became unused when `0dc5af4` removed its last use. The file now has 2 such warnings, the tag had 1 (`AccessDeniedHttpException`, line 36, pre-existing).

C. 21 more occurrences of `Generic.PHP.UpperCaseConstant.Found` ("TRUE, FALSE and NULL must be uppercase; expected X but found x") in two JS files, both touched by `0dc5af4` and earlier 25-29 JS commits: `js/transaction-manager.js` (`true` 24 vs 13 at the tag, `null` 14 vs 10, `false` 9 vs 7: +17) and `js/safe-configuration-manager.js` (`null` 10 vs 8, `true` 9 vs 7: +4). This sniff cannot apply to JavaScript (upper case is a ReferenceError there), and `repos/safe_smart_accounts/phpcs.xml.dist` already excludes it for `*.js`; the ruling's exact command does not load that file, so these count in the raw comparison. They are the same message the tag already had in those files, only more lines of ordinary JS. The orchestrator should decide whether the ruling's command or the repo ruleset governs for JS.

Strictly under the ruling: **SSA fails Q5(b) on A (5 errors) and B (1 warning); C is the same sniff the repo's ruleset exempts for JS.** Per-key detail: `scratchpad/release/q5/phpcs-ssa-cmp.txt`; reports `phpcs-{ssa,gt}-{tag,head}.json`, `phpstan-{ssa,gt}-{tag,head}.json`, comparers `cmp-phpcs.py`, `cmp-phpstan.py`.

## State left behind

DDEV `fresh3-p25` running with all final HEADs checked out and `drush cr` done; no scratch worktrees left in `repos/safe_smart_accounts` or `repos/group_treasury` (`git worktree list` shows only the main one). `git status` in fresh3: a11y evidence files (69, see section 7) and `tests/e2e/fork/forks.json` modified, nothing staged, no new untracked files from this run.
