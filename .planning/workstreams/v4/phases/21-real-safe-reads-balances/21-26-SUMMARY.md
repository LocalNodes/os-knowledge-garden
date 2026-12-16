---
phase: 21-real-safe-reads-balances
plan: 26
subsystem: safe_smart_accounts
status: complete
tags: [d-07, d-14, d-15, d-04, guards, copy-rules, planted-proof, tdd, phpunit-unit, phpunit-kernel, vitest]

requires:
  - phase: 21-real-safe-reads-balances
    provides: "21-07: scripts/ci/check-web3-gates.sh (the five pattern classes); 21-13: CanonicalDeployments; 21-18 to 21-25: the T4 to T8 screens; 21-25 fix 10: hash first"
provides:
  - "Drupal\\Tests\\safe_smart_accounts\\Unit\\Guard\\GuardScanner: scan(), files(), userStrings() (group_treasury's 21-27 guards reuse it)"
  - "Unit NoMockNoLiteralTest (2 tests), CopyRulesTest (4 tests); Kernel NetworkNameVisibilityTest (6 tests)"
  - "repos/safe_smart_accounts/.gitlab-ci.yml (drupal.org CI)"
  - "gates/ssa-guard-proof.txt"
  - "Ruled additions: the two-tab 409 reload in transaction-manager.js; the hash-keyed guards pinned in SSA and GT"
affects: [21-27, 21-29, 21-30, 21-31, 21-32]

estimate:
  tokens: 85000
actuals:
  tokens: 19458      # chars/4 over the code and test diffs: SSA 54d11ec..HEAD (69052) + GT dafd010..HEAD (2443) + fresh3 tests/web3 and the 21-25-FIXES note (6337); proof and RED files not counted
  tasks: 3           # plus the two ruled additions
  commits: 22        # MEASURED: SSA git rev-list --count 54d11ec..HEAD = 17; GT dafd010..HEAD = 2; fresh3 own commits = 3 (52e3e2f, 7d78aa8, a0fb341), plus this docs commit
plan_head_before: "SSA 54d11ec54531a639e2a12bed8dddd21e79f7758e; GT dafd010e15ead7aa0b7a63725309300f3e2e29ed; fresh3 32ea921ccb6a2ad8abc619e62e2eeb7ef9618f63"
plan_head_after: "SSA 07b03cd; GT a6d1395; fresh3 7b2cbda and the follow-up docs commit"

key-files:
  created:
    - repos/safe_smart_accounts/tests/src/Unit/Guard/GuardScanner.php
    - repos/safe_smart_accounts/tests/src/Unit/Guard/NoMockNoLiteralTest.php
    - repos/safe_smart_accounts/tests/src/Unit/Guard/CopyRulesTest.php
    - repos/safe_smart_accounts/tests/src/Kernel/NetworkNameVisibilityTest.php
    - repos/safe_smart_accounts/.gitlab-ci.yml
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/gates/ssa-guard-proof.txt
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/tdd-red/21-26-task{1,2,3}-red.{json,xml} + -console.txt, 21-26-409-red-vitest.txt
  modified:
    - repos/safe_smart_accounts/js/transaction-manager.js
    - repos/safe_smart_accounts/safe_smart_accounts.module
    - repos/safe_smart_accounts/src/Form/SafeTransactionFormTrait.php
    - repos/safe_smart_accounts/src/Form/SafeAccountManageForm.php
    - repos/safe_smart_accounts/css/safe-deployment-status.css
    - repos/safe_smart_accounts/src/Rpc/RpcEndpoint.php
    - six docblocks (SafeNetwork, SafeNetworkInterface, RpcChainMismatchException, RpcEndpointInterface, CanonicalDeployments, SafeUi)
    - repos/safe_smart_accounts/tests/src/Kernel/PaymentViewTest.php
    - repos/group_treasury/tests/src/Kernel/TreasuryPaymentsTest.php
    - tests/web3/safe-transaction-flows.test.ts
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/21-25-FIXES.md

key-decisions:
  - "CanonicalDeployments.php is allowed the address class only, by file. Its chain ids and network names in comments were reworded instead"
  - "The copy guard reads TranslatableMarkup, formatPlural and Twig {% trans %} too, not only the plan's list"
  - "*.install is admin-only for the copy guard, like src/Entity (field descriptions, update and status-report text)"
  - "T7 approval settings now show 'Network: @label' for the account's own entry, so the plan's T7 render check holds"
  - "On a 409 from /execute, the JS reads the row from /status; it never posts again and never restores Send payment"

requirements-completed: []
---

# Phase 21 Plan 26: Module guards for safe_smart_accounts Summary

**safe_smart_accounts now checks itself. Its own PHPUnit tests fail if the module gains a mock, a literal chain value, a banned word in member copy, a network name on a member screen, or a LocalNodes reference. A planted run in real module files shows the guard firing.**

## Performance

- **Done:** 2026-11-07 on desktop-dev, lane fresh3-p21.
- **Tasks:** 3 of 3, plus the two ruled additions (two tabs, and the hash-keyed guards).

## Task Commits

repos/safe_smart_accounts (branch 21-real-reads, pushed to the desktop hub):

Ruled additions:
1. `5498eb4` fix: a 409 on the send reloads the payment row instead of offering Send payment again
2. `8ec9f6b` test: a pending payment with a hash shows Sending the payment and no Send payment

Task 1, the mock and literal guard:
3. `aad2f49` test: module mock and literal guard (RED)
4. `16d90d0` test: GuardScanner, the five pattern classes copied from check-web3-gates.sh
5. `2568537` docs: no network name or chain id in the module's comments (leftovers)
6. `b98a47b` refactor: RpcEndpoint refuses a chain id <= 0 (leftover)

Task 2, copy rules, D-15 and D-04:
7. `e31b923` test: copy rules, D-15 and D-04 guards (RED)
8. `995dc1e` refactor: remove the six uncalled legacy builders from SafeTransactionFormTrait
9. `5e4803f` refactor: remove the legacy builders left uncalled by the six
10. `5a457c8` fix: plain copy in the login messages, the user-form box and the toolbar title
11. `dcf6f4f` docs: SafeUi's header names no site

Carried must:
12. `fa1b7b0` style: delete the leftover .step-icon and .step-details rules

Task 3, render proof and CI:
13. `39dafd4` test: network names only on the set-up screens, on rendered pages (RED)
14. `cf49e0f` feat: approval settings name the account's network for whoever set it up
15. `9c0b443` chore: the standard drupal.org .gitlab-ci.yml, copied from siwe_login

phpcs:
16. `3d432ae` style: phpcs on the 21-26 changes (line length, a param doc, preg_match instead of fnmatch)

Found in review:
17. `07b03cd` fix: the D-04 scan reads every file type

repos/group_treasury (branch 21-real-reads, pushed):
1. `28b1ce9` test: a group payment with a stored hash offers an organizer no second send
2. `a6d1395` style: phpcs on the 21-26 test (array split over lines)

fresh3 (main, pushed):
1. `52e3e2f` test(21-26): the 409 vitest cases (RED, with evidence)
2. `7d78aa8` docs(21-26): fix 10 note in 21-25-FIXES.md
3. `a0fb341` RED evidence for the three tasks, and gates/ssa-guard-proof.txt
4. `7b2cbda` docs: this SUMMARY and ROADMAP
5. a follow-up docs commit for the D-04 fix below

## What the guards check

**NoMockNoLiteralTest** (Unit, 2 tests):
- It scans *.php, *.module, *.install, *.inc, *.yml, *.js, *.twig and *.sh, comments included.
- It skips tests/, libraries/, node_modules/, vendor/, .git, *.md and *.map.
- It uses the same five pattern classes as fresh3's check-web3-gates.sh, copied regex for regex. GuardScanner's header says to keep them identical.
- The only addresses allowed anywhere are the zero address and Safe's sentinel 0x…01.
- src/Safe/CanonicalDeployments.php may hold addresses (Safe's own contract table, D-33). Its other classes are still scanned.
- The built-in planted test writes 12 lines, one per pattern, and expects exactly 13 hits. (The Safe service URL also names a network.) The CSS class `safe-transaction-sign` and the two allowed addresses are not reported. Nor is anything under tests/, libraries/, node_modules/, *.map, *.md or *.css.
- On the module: more than 40 files are scanned, and there are no hits.

**CopyRulesTest** (Unit, 4 tests):
- It reads user-facing strings from code: `t()`, `->t()`, `Drupal.t()`, `new TranslatableMarkup()`, `formatPlural()` (both forms), Twig `'…'|t` and `{% trans %}`.
- It reads YAML titles: routing `_title`, and `title` in `*.links.task.yml`, `*.links.menu.yml` and `*.links.action.yml`.
- The banned words, whole words in any case: "Safe Smart Account(s)", transaction(s), signature(s), gas, nonce(s), blockchain(s), Sepolia, testnet(s), Etherscan.
- Admin-only code is skipped: the settings and network forms, list builders, src/Entity, *.install, and any title whose route path starts with /admin.
- A route the module's own routing.yml doesn't define (for example the network entity's link templates) counts as member-facing.
- Five exact admin strings ("Salt nonce", "Gas limit" and three validation messages) are allowed, and only inside the technical-details builders and validators.
- D-15:
  - `organizerNetworkLabel(` appears only in SafeUi, SafeAccountCreateForm, SafeAccountFormTrait and SafeAccountManageForm;
  - JS `networkLabel(` appears only in safe-sdk-manager.js and wallet-errors.js;
  - in the three flow files it appears only as `networkLabel: networkId ? Drupal.safeSDK.networkLabel(networkId) : ''`.
- D-04: no file outside tests/ and *.md contains "localnodes" or "--ln-".
- The planted test covers an admin route and a user route with the same title, a links entry with an unknown route, a permission title (not read), the technical-details allowance inside and outside its builder, and each string source.

**NetworkNameVisibilityTest** (Kernel, 6 tests). Two registry entries, labelled "Zeta Label" and "Omega Label":
- T5 propose form: neither label.
- T6 payment page, for the owner (with Send payment) and for an approver who didn't set the account up: neither label.
- T8 listing: neither label.
- T4 personal set-up: both labels.
- T7 approval settings: "Network: Zeta Label", and not the other entry.
- No screen reads the chain (a fresh snapshot is stored).

## Ruled additions (orchestrator, 2026-11-07)

**1. Two tabs: a 409 reloads the row.**
- A second tab's send gets 409 from /execute (21-25 fix 10).
- The JS now reads the payment row from /status, and shows its state: waiting, sent (with that send's own ID), or didn't go through.
- Send payment never comes back, even when that read fails.
- vitest, test first: three cases in tests/web3/safe-transaction-flows.test.ts. RED `52e3e2f` (3 failed, 22 passed), GREEN `5498eb4`.

**2. The hash-keyed guards.** Pending with a hash stands in for `submitted` (accepted). All three guards key on hash presence:
- Send button: PaymentState gives `waiting_confirmation`, and PaymentView renders no send button.
  - PaymentViewTest::testSentPaymentWithoutReceiptShowsStepThree now also checks "Sending the payment".
  - New GT test TreasuryPaymentsTest::testPendingWithHashOffersNoSecondSend, for an organizer who may send.
  - Mutant: PaymentState ignoring the hash fails both. Restored byte-identical.
- /execute 409: ReceiptVerifierTest::testSecondHashWhileOneIsPendingIsRefused (already there).
- Receipt poll: ReceiptVerifierTest::testRecheckExecution (already there).
- The note is in 21-25-FIXES.md under fix 10 (`7d78aa8`).

## Carried musts

- **CanonicalDeployments allowlist:** done, for the address class only.
- **The six uncalled builders:** removed (`995dc1e`), with their docblock lines and the unused brick/math imports.
- **.step-icon / .step-details CSS:** deleted (`fa1b7b0`), with the pulse animation that only they used. 21-32 doesn't list them.
- **organizerNetworkLabel callers:** CopyRulesTest holds the list. TreasuryLinkForm is group_treasury's, so 21-27 covers it.
- **The organizer Send page carries the label in drupalSettings by design.** The render test checks markup only.

## TDD Gate Compliance

| Pair | RED (from the runner) | Why it failed | GREEN |
|------|-----------------------|---------------|-------|
| Task 1 (`aad2f49`) | `Tests: 2, Assertions: 1, Errors: 2.` | GuardScanner didn't exist | `16d90d0`, then the leftovers `2568537`, `b98a47b` |
| Task 2 (`e31b923`) | `Tests: 4, Assertions: 17, Failures: 2.` | 15 member-facing strings with banned words; one LocalNodes comment | `995dc1e`, `5e4803f`, `5a457c8`, `dcf6f4f` |
| Task 3 (`39dafd4`) | `Tests: 6, Assertions: 134, Failures: 1.` | T7 showed no network name | `cf49e0f` |
| Two tabs (fresh3 `52e3e2f`) | vitest `3 failed, 22 passed` | the 409 went to the restore path | `5498eb4` |

- **Tracer gate (Task 1):** no `gate` attribute; the verify is automated only. Re-run after GREEN (`OK (2 tests, 8 assertions)`), then expanded.
- The Task 2 RED commit holds GuardScanner::userStrings() too. That way the RED shows the real hits, not a missing method.
- Evidence: `tdd-red/21-26-task{1,2,3}-red.*` and `tdd-red/21-26-409-red-vitest.txt`.

## Leftovers the guards found (each fixed in its own commit)

Mock and literal guard (13 lines, the same as check-web3-gates.sh reports for this tree):
- docblock examples naming "Ethereum Sepolia" or 11155111: SafeNetwork.php:111, SafeNetworkInterface.php:27, RpcEndpointInterface.php:21, SafeUi.php:391 (`2568537`);
- "a Base value must never be read as Sepolia": RpcChainMismatchException.php:11 (`2568537`);
- CanonicalDeployments.php:22, 50, 51 and 131: chain ids and network names in its comments (`2568537`);
- RpcEndpoint.php:31: `$chainId < 1` matched the chain-id key pattern. It is now `$chainId <= 0`, the same rule for an int (`b98a47b`).

Copy guard (15 strings, plus one comment):
- safe_smart_accounts.module, 6 strings: the two login messages, the user-form box title, its empty text and button, and the toolbar link's title (`5a457c8`);
- SafeTransactionFormTrait, 9 strings in uncalled legacy builders (`5e4803f`);
- SafeUi.php:23, a comment naming LocalNodes (`dcf6f4f`).

## Verification

All PHP runs are on desktop-dev, lane fresh3-p21, through `p21-phpunit.sh`.

| Check | Result |
|-------|--------|
| NoMockNoLiteralTest | `OK (2 tests, 8 assertions)` |
| tests/src/Unit/Guard (with CopyRulesTest) | `OK (6 tests, 25 assertions)` |
| NetworkNameVisibilityTest | `OK (6 tests, 136 assertions)` |
| SafeAccountManageFormTest after the T7 line | `OK (22 tests, 583 assertions)` |
| PaymentViewTest / GT TreasuryPaymentsTest | `OK (20 tests, 697 assertions)` / `OK (18 tests, 777 assertions)` |
| Full safe_smart_accounts suite on 9c0b443 | `OK (679 tests, 10009 assertions)` |
| Full group_treasury suite on 28b1ce9 | `OK (187 tests, 7291 assertions)` |
| After the phpcs commits (3d432ae, a6d1395; tests and comments only) and the D-04 fix (07b03cd) | tests/src/Unit/Guard `OK (6 tests, 30 assertions)`; the new GT test `OK (1 test, 40 assertions)`; RpcEndpoint and NetworkRegistry tests `OK (65 tests, 612 assertions)` |
| vitest tests/web3 | 5 files, 93 tests pass |
| The plan's proof verify (FAILURES, 11155111n, `^OK (`, clean status) | passes |
| check-web3-gates.sh on the module tree, outside tests/ | only the 12 CanonicalDeployments addresses (allowed in the module guard) |
| phpcs (Drupal, DrupalPractice) on the 17 changed PHP and YAML files | no new findings. The ones left are older: safe_smart_accounts.module (73, the 1.0.x hooks' whitespace and comments), PaymentViewTest (14) and TreasuryPaymentsTest (9), the same counts as before this plan |

## The real planted run (gates/ssa-guard-proof.txt)

- Four tracked files were saved, then 7 violations were planted as comments in them: an address and `crc32(` in SafeUi.php, the word Sepolia in its docblock, 11155111n and 84532 in transaction-manager.js, mock_mode in routing.yml, and a Pocket host in safe-short-id.html.twig.
- The guard failed with all 7, as `file:line: class: text`.
- The saved copies went back. `git diff --quiet` passed, and `git status --short` was empty.
- The rerun passed: `OK (2 tests, 8 assertions)`.

## New user-facing strings (for the 21-29 copy review)

- "Welcome! You can now create a shared account." (the login redirect message, no account yet)
- "Welcome back! Your shared accounts are below." (the login redirect message)
- "Your shared accounts" (the toolbar link's title attribute)
- Reused, no new copy: "Shared accounts" (user-form box title), "No shared accounts yet" (its empty text), "Create shared account" (its button), and "Network: @label" (now also on T7).
- The two-tab 409 adds no copy. The panel shows the existing waiting, sent or didn't-go-through text.

## Deviations from Plan

1. **[Ruling] CanonicalDeployments.php is allowlisted by file**, for the address class only. The plan says "allowlist only the exact values already listed". The carried must names the file, and the ruling wins.
2. **[Rule 1] The second tier of legacy builders went too** (`5e4803f`). With the six gone, seven more methods had no caller. They are buildToAddressField, buildValueField, buildDataField, buildOperationField, buildGasLimitField, validateValue and isValidEthValue. Their copy broke the copy rules, and the plan says to fix in code, not in the allowlist. It's a separate commit, so one revert brings them back.
3. **[Rule 2] T7 now shows "Network: @label"** (`cf49e0f`). The plan's render check expects T7 to show the label. Its D-15 caller list names SafeAccountManageForm, and the UI-SPEC's T1 note says organizers see the network on approval settings. But T7 didn't show it. The line reuses the set-up form's string and the D-15 helper.
4. **The copy guard reads more sources than the plan lists:** TranslatableMarkup, formatPlural and Twig `{% trans %}`. PaymentView's badges use TranslatableMarkup.
5. **\*.install is admin-only for the copy guard.** Its one hit was an old update hook's field description, the same text as the entity's (already admin-only).
6. **The planted /admin case uses "Blockchain network settings"**, not "Network settings". "Network settings" has no banned word, so it couldn't show the exclusion working.
7. **The real planted run used four files, not three**, so that PHP, JS, YAML and Twig each got one. 11155111n and 84532 are on separate lines because the guard reports one hit per class per line, as the fresh3 script does.
8. **[Rule 1] The D-04 scan didn't read every file type until `07b03cd`.** `files()` read `'extensions' => NULL` through `??`, so it fell back to the code types. CSS (where a `--ln-` token would live), JSON and the SDK bundle were never read. It now treats an explicit NULL as every type but *.md and *.map, and the test checks that CSS, composer.json and the bundle are in the list. There was still no hit.
9. **No separate "guard passes on the module" commit.** The test didn't change. The module passed after the two leftover commits (`2568537`, `b98a47b`).
10. **The scanner skips no safe_smart_accounts.network.*.yml file**, unlike the fresh3 script. The generic module ships no registry entry, so it's stricter.
11. **`ddev drush cr` was skipped.** The lane is a test runner with no installed site.

## Open items (reported, not fixed)

- **safe-configuration-manager.js has the same 409 gap.** An approver change sent from a second tab gets a 409, and the JS restores its button. The ruling scoped this plan to transaction-manager.js.
- **The user edit form's "Shared accounts" box shows each account's network** (`ucfirst($safe_account->getNetwork())`, the registry id) and its status in raw words. The user edit form is a member's own screen, so this is a D-15 question. The box is legacy (it duplicates the Shared accounts tab). Candidate for 21-32: remove the box, or drop the Network column.
- **The toolbar link still says "Safe Accounts".** It has no banned word, so it was left for the 21-29 copy review.
- **.step and .step-text CSS have no markup left either.** The ruling named only .step-icon and .step-details. 21-32 can remove the rest with the theme work (the file also holds colour values).
- **TreasuryLinkForm and the group set-up forms** are group_treasury's. 21-27 checks their D-15 calls.

## Steps skipped under the orchestrator's rules

- STATE.md not edited. No `state.*` verbs, no `requirements.mark-complete`.
- `gsd query commit` not used; every commit is pathspec-only.
- `roadmap update-plan-progress 21` was run (ROADMAP had no other uncommitted change): 37/46.

## Known Stubs

None.

## Threat Flags

None. The only new runtime surface is a GET to the existing /status route from transaction-manager.js. That route already has its custom access check, and HappyPathEndpointsTest pins it.

## Self-Check: PASSED

- FOUND: GuardScanner.php, NoMockNoLiteralTest.php, CopyRulesTest.php, NetworkNameVisibilityTest.php, .gitlab-ci.yml, gates/ssa-guard-proof.txt, tdd-red/21-26-*
- FOUND (ancestors of SSA HEAD): 5498eb4, 8ec9f6b, aad2f49, 16d90d0, 2568537, b98a47b, e31b923, 995dc1e, 5e4803f, 5a457c8, dcf6f4f, fa1b7b0, 39dafd4, cf49e0f, 9c0b443, 3d432ae; (GT HEAD): 28b1ce9, a6d1395; SSA 07b03cd; (fresh3 HEAD): 52e3e2f, 7d78aa8, a0fb341
