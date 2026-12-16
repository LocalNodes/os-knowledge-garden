# 25 merge of 22.1-member-safety into 25-governance-requests, and suites

Run 2026-11-11 06:00 to 07:00 MST, lane `/home/dev/Code/localnodes/fresh3-p25`, DDEV project `fresh3-p25` (PHPUnit 9.6.38, PHPStan 1.12.34). Commands as in `25-RELEASE-SUITES-1111.md`. fresh3 itself is at `4b9ed993` (contains `81cafcaf`); nothing committed in fresh3. Raw logs: scratchpad `logs/`.

## Verdict first

**`SafetyHelpLinksTest` is green** (localnodes_web3 whole module: OK 35 tests, 554 assertions, was 1 error + 1 failure). The test file in the lane carries the `81cafcaf` pin (the code block `safe-signing-code-block` is followed by `safe-approve-help-links`).

**One new real failure:** group_treasury `NoMockNoLiteralTest::testModuleHasNoMockOrLiteral` fails on the merged code. See "Failures". Everything else is green.

## Merges (pushed to the desktop hub, branch `25-governance-requests`)

| Repo | Old HEAD | Old tree | New HEAD | New tree | Kind |
|---|---|---|---|---|---|
| group_treasury | 623d966a8edb94922c3242b5ba85db0fade4bd90 | c23c34f12732fe802d43139768b7e1439c251d7a | **1dbff16427eea30fb4f779789338594f2c9f62de** | 5d32a940885135f0882fb0d8ff78d9baa0a75b68 | fast-forward (origin/22.1-member-safety was already on top of 623d966) |
| safe_smart_accounts | 162c56baef327933aa483617e0fee9cab98931ef | 2b753ec4d4321fc4217a0ae52820e8a84e4903e2 | **526d4335db104a0a8da8d76688b3ddca8a4d7f64** | 2d018128f485d012734cb0028d9895e2554b585b | `--no-ff` merge of origin/22.1-member-safety (1b13cf2); no conflicts; trailers added |

Pushed: `623d966..1dbff16` and `162c56b..526d433` to `/home/dev/hub/group_treasury.git` and `/home/dev/hub/safe_smart_accounts.git`. No tags. Inside the web container `html/modules/contrib/{group_treasury,safe_smart_accounts}` show `1dbff16` and `526d433`.

## What the merge adds

- **group_treasury** (5 files, +307): new `src/Service/SafeAppLink.php`, `TreasuryViewBuilder.php` (+7), fund template (+9), `group_treasury.module` (+1 theme variable `safe_app_link`), `tests/src/Kernel/SafeAppLinkTest.php`. No update hook, no config/install or config/schema file, no new service id.
- **safe_smart_accounts** (26 files, +4103/-51): `src/Ui/CallKind.php` (new), `PaymentView.php` (+347), `SafeUi.php`, `SafeTransactionController.php`, `SignatureVerifier.php`, `SafeTransaction` entity and interface (+16/+21), `js/transaction-manager.js` (+5), `css/components.css` (+17), `safe_smart_accounts.api.php` (+37, new `hook_safe_smart_accounts_approve_help()`), tests, RPC fixtures, a test module `safe_smart_accounts_approve_help_test`. **Services:** no new service id; `safe_smart_accounts.payment_view` gains three constructor arguments (`@module_handler`, `@safe_smart_accounts.signature_verifier`, `@logger.channel.safe_smart_accounts`). **No update hook, no `.install` change, no config/install or config/schema file.**
- `ddev drush cr`: success. `updb` not needed and not run.

## Suites

| # | Repo | Ref | Command (abridged) | Result | Time |
|---|---|---|---|---|---|
| A | localnodes_web3 | fresh3 4b9ed993 | `run-phpunit.sh html/modules/custom/localnodes_platform/modules/localnodes_web3` (web) | **OK 35 tests, 554 assertions**; SafetyHelpLinksTest green | 0:34.5 |
| B1 | safe_smart_accounts | 526d433 | `run-phpunit.sh html/modules/contrib/safe_smart_accounts` (web) | **OK 993 tests, 16445 assertions**, exit 0 | 23:43 (with 4 other suites running) |
| B2 | safe_smart_accounts | 526d433 | `node --test tests/js/*.test.mjs` | **30 pass / 0 fail** (was 22; `signing-code.test.mjs` adds 8) | 0.5 s |
| B3 | safe_smart_accounts | 526d433 | phpstan, own `phpstan.neon` + baseline | **26 errors, all in test files from the 22.1 branch** (see below) | 20 s |
| B4 | safe_smart_accounts | 526d433 | phpcs `Drupal,DrupalPractice`, ext php,module,inc,install,yml,twig | 190 errors / 20 warnings in the module; **0 new** in merge-changed files (see below) | 14 s |
| C1 | group_treasury | 1dbff16 | `run-phpunit.sh html/modules/contrib/group_treasury` (sidecar, image v1.25.5-fresh3-p25-built) | **FAIL: 261 tests, 9335 assertions, 1 failure**, exit 1 | 17:30 |
| C2 | group_treasury | 1dbff16 | `node --test tests/js/*.test.mjs` | **19 pass / 0 fail** | 0.9 s |
| C3 | group_treasury | 1dbff16 | phpstan, own config + baseline | **[OK] No errors** | 18 s |
| D1 | safe_governance | e64ee2b | `run-phpunit.sh .../safe_governance/tests` (web) | **OK 490 tests, 8276 assertions**, exit 0 | 12:57 |
| D2 | safe_governance | e64ee2b | `run-phpunit.sh .../safe_governance/modules` (web) | **OK 205 tests, 11889 assertions**; exit 1 is the Group deprecation-notice report only (209 self + 207 indirect notices), not a failure | 19:14 |
| D3 | safe_governance | e64ee2b | `node --test tests/js/*.test.mjs` | **82 pass / 0 fail** | 2.0 s |
| E | gas_sponsor | 5d5aeed | `run-phpunit.sh html/modules/contrib/gas_sponsor` (web) | **OK 113 tests, 1595 assertions**, exit 0 | 1:42 |
| F1 | fresh3 root | 4b9ed993 | `npx --no-install vitest run tests/web3` | **157 / 157 pass** (6 files) | 0.7 s |
| F2 | fresh3 root | 4b9ed993 | `npx --no-install vitest run tests/a11y/arbitrator-fixture.test.ts` | **7 / 7 pass** | 0.2 s |
| G | fresh3 | 4b9ed993 | Playwright `governance` (a11y config, chromium, https://fresh3-p25.ddev.site) | **74 passed, 0 failed**, "server-side AI calls during the run: []" | 3.2 min |

Run sequence: A alone, then B1, C1, D1, D2, E in parallel (as the 1111 run did), JS, static analysis and vitest during them, G during the tail. safe_governance 22.1-16 wording: all 695 safe_governance PHPUnit tests and 82 JS tests pass, so no safe_governance test pinned the old "can't describe" / delegate-call wording; nothing to report there.

## Failures (not fixed)

**C1 group_treasury `NoMockNoLiteralTest::testModuleHasNoMockOrLiteral` (real, caused by 22.1-15 commit `1dbff16`, not by the Phase 25 code).** Verbatim:

```
1) Drupal\Tests\group_treasury\Unit\Guard\NoMockNoLiteralTest::testModuleHasNoMockOrLiteral
Failed asserting that two arrays are identical.
-Array &0 ()
+Array &0 (
+    0 => 'src/Service/SafeAppLink.php:20: network name: Sepolia'
+    1 => 'src/Service/SafeAppLink.php:32: chain id: 11155111'
+    2 => 'src/Service/SafeAppLink.php:33: chain id: 8453'
+    3 => 'src/Service/SafeAppLink.php:34: chain id: 84532'
)
(tests/src/Unit/Guard/NoMockNoLiteralTest.php:129)
```

Diagnosis: the 21-27 guard (`7b3d0bc`, present on both branches, no allowlist: `MODULE_OPTIONS = []`) bans literal chain ids and network names anywhere in the module tree. `SafeAppLink::SHORT_NAMES` is a hard-coded map `1 => 'eth', 11155111 => 'sep', 8453 => 'base', 84532 => 'basesep'` and the class docblock (line 20) says "Base Sepolia". Chain 1 is not flagged; the other three ids are. The 22.1 branch was developed on top of `623d966`, so the guard was already there; the 22.1 lane evidently did not run the whole group_treasury suite (the guard test is a Unit test, so it fails on the branch alone). Fix options for the lead to decide (not applied): derive the map from the network registry (the `CHAIN-04` approach the docblock cites), or give `SafeAppLink.php` an explicit allowlist entry in `MODULE_OPTIONS` with a reason. The other 260 tests pass, including the 12 new `SafeAppLinkTest` tests.

**B3 safe_smart_accounts phpstan: 26 errors, all in test files added or changed by the 22.1 branch; `phpstan-baseline.neon` was not touched by the merge.** By file: `CallDescriptionTest.php` 12 (missing iterable value types, `DOMNode::getAttribute()`), `SigningCodeTest.php` 2 (generic `ArrayObject`), `SigningDetailsTest.php` 3 (`assertSame(.., count())`, two argument-type errors at line 493), `SafeUiRenderTest.php` 5 (4 uncovered `DOMNode::getAttribute()` calls, and the baseline entry "expected 40 times, occurred 44 times"). The 1111 run was clean at `0dc5af4`, so these are new with the merge. Source code under `src/` is clean; the fix is baseline/annotations in the tests.

## SSA phpcs, new vs pre-existing (merge-changed files, extensions without `js`)

Pre-merge baseline measured by running phpcs on `git show 162c56b:<file>` with `--stdin-path`.

| File | After merge | Before merge (162c56b) | Verdict |
|---|---|---|---|
| `src/Controller/SafeTransactionController.php` | UnusedUse warning (l.35); EndFileNewline NoneFound (l.769) | same two (l.35, l.774) | pre-existing, 0 new |
| `src/Ui/PaymentView.php` | 3 LongLineDeclaration, 1 ShortNotCapital, 2 ShortSingleLine | 4 LongLineDeclaration, 1 ShortNotCapital, 2 ShortSingleLine | pre-existing, one fewer |

All other merge-changed PHP/YAML/module files (`CallKind.php`, `SafeUi.php`, `SignatureVerifier.php`, entity files, the services file, test files, the test module) are clean. Run with `js` in the extension list as well, `js/transaction-manager.js` shows 95 findings (47 UpperCaseConstant plus 48 OperatorSpacing); the merge adds 5 lines there, and the repo's `phpcs.xml.dist` exempts UpperCaseConstant for JS; the lead's command excludes `js`, so these are outside this table.

## State left behind

DDEV `fresh3-p25` running, both modules at the new SHAs, `drush cr` done, `repos/*` trees clean and in sync with the hub. fresh3: 72 tracked a11y evidence files (`axe-*.json`, `keyboard-*.txt`) rewritten by suite G and unstaged; `tests/e2e/fork/forks.json` modified (not by this run) and unstaged; `25-ORCH-INBOX.md` modified (not by this run). Nothing committed in fresh3.
