---
phase: 21-real-safe-reads-balances
plan: 27
subsystem: group_treasury
status: complete
tags: [d-07, d-14, d-15, d-04, guards, copy-rules, planted-proof, tdd, phpunit-unit, phpunit-kernel, vitest]

requires:
  - phase: 21-real-safe-reads-balances
    provides: "21-26: GuardScanner (scan, files, userStrings), safe_smart_accounts' CopyRulesTest; 21-25 fixes 1, 3 and 8; 21-18 to 21-23: the group screens"
provides:
  - "group_treasury Unit NoMockNoLiteralTest (2 tests), CopyRulesTest (4 tests); Kernel NetworkNameVisibilityTest (9 tests)"
  - "repos/group_treasury/.gitlab-ci.yml (drupal.org CI)"
  - "gates/gt-guard-proof.txt"
  - "safe_smart_accounts CopyRulesTest::RETIRED: retired strings, banned in both modules, admin code included"
  - "Carried items: plain role-change copy and fix 8's skip messages (GT); the no-JS Finish warning, the toolbar's Shared accounts and the pending-threshold note (SSA); the approval-change 409 reload (SSA JS)"
affects: [21-29, 21-30, 21-31, 21-32]

estimate:
  tokens: 65000
actuals:
  tokens: 15206      # chars/4 over the code and test diffs: SSA 07b03cd..a976e63 (15895) + GT a6d1395..609c596 (40740) + fresh3 tests/web3 (4189); proof, RED files and the phpcs commits not counted
  tasks: 3           # plus the carried and ruled items
  commits: 17        # MEASURED: SSA git rev-list --count 07b03cd..316ebd3 = 6; GT a6d1395..d1fe3a5 = 8; fresh3 own commits = 2 (fd91606, b37e8ac), plus this docs commit
plan_head_before: "SSA 07b03cd99e99c86b5f3fd2330d5ac040fdd25909; GT a6d13958856d8ed1ae794100036aa7a4365dfb27; fresh3 9dbed9f314ea66321a7eda5e00a649f47b2ffe62"
plan_head_after: "SSA 316ebd3; GT d1fe3a5; fresh3 b37e8ac and this docs commit"

key-files:
  created:
    - repos/group_treasury/tests/src/Unit/Guard/NoMockNoLiteralTest.php
    - repos/group_treasury/tests/src/Unit/Guard/CopyRulesTest.php
    - repos/group_treasury/tests/src/Kernel/NetworkNameVisibilityTest.php
    - repos/group_treasury/.gitlab-ci.yml
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/gates/gt-guard-proof.txt
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/tdd-red/21-27-*.txt
  modified:
    - repos/group_treasury/group_treasury.module
    - repos/group_treasury/CLAUDE.md
    - repos/group_treasury/tests/src/Kernel/MembershipChangeNonceTest.php
    - repos/safe_smart_accounts/tests/src/Unit/Guard/CopyRulesTest.php
    - repos/safe_smart_accounts/src/Form/SafeAccountManageForm.php
    - repos/safe_smart_accounts/safe_smart_accounts.module
    - repos/safe_smart_accounts/js/safe-configuration-manager.js
    - repos/safe_smart_accounts/tests/src/Kernel/DeployingStateTest.php
    - repos/safe_smart_accounts/tests/src/Kernel/SafeAccountManageFormTest.php
    - tests/web3/safe-configuration-flows.test.ts

key-decisions:
  - "group_treasury's guards reuse safe_smart_accounts' GuardScanner, banned-word list and retired strings, so each rule has one source"
  - "group_treasury allowlists no file for addresses: it has no CanonicalDeployments table"
  - "Retired strings are banned everywhere, admin code included; banned words still skip admin code"
  - "group_treasury's admin-only code is *.install, src/Plugin/Group and the group-type form alter (by function name)"
  - "The dead group_treasury_preprocess_table was removed here, not left for 21-32"
  - "The no-JS Finish post now warns, in the same shape as group_treasury's fix 11 copy"
---

# Phase 21 Plan 27: Module guards for group_treasury Summary

**group_treasury now checks itself, like safe_smart_accounts. Its own PHPUnit tests fail if the module gains a mock, a literal chain value, a banned word or a retired string in member copy, a network name on a member screen, or a LocalNodes reference. A planted run in real module files shows the guard firing. The carried copy items are done too.**

## Performance

- **Done:** 2026-11-07 on desktop-dev, lane fresh3-p21.
- **Tasks:** 3 of 3, plus the carried items and the two items the orchestrator proposed.

## Task Commits

repos/group_treasury (branch 21-real-reads, pushed to the desktop hub):

Task 1, the mock and literal guard:
1. `7b3d0bc` test: group_treasury mock and literal guard

Task 2, copy rules, D-15 and D-04:
2. `766f5b0` test: group copy rules, D-15 helper callers and D-04 (RED)
3. `d65d569` test: role changes tell the organizer what was proposed, or why nothing was (RED)
4. `c7e4d2e` refactor: remove the dead group_treasury_preprocess_table (leftover)
5. `3c3411f` fix: plain role-change copy, and the organizer hears why nothing was proposed
6. `af04e29` test: group screens show network names only to organizers setting the fund up

Task 3, CI:
7. `609c596` chore: the standard drupal.org .gitlab-ci.yml, copied from siwe_login

phpcs:
8. `d1fe3a5` style: phpcs on the 21-27 tests

repos/safe_smart_accounts (branch 21-real-reads, pushed):
1. `c33301d` test: retired strings are banned everywhere in the copy guard (RED)
2. `ee104b9` fix: the no-JS Finish post says nothing was set up, and the toolbar says Shared accounts
3. `a5301a4` test: a save that matches the chain notes a live threshold change (RED)
4. `894da6c` feat: approval settings say when a waiting change will alter the threshold
5. `a976e63` fix: a 409 on an approval change reloads its row instead of restoring the button
6. `316ebd3` style: phpcs on the 21-27 tests

fresh3 (main, pushed):
1. `fd91606` test(21-27): gates/gt-guard-proof.txt and the RED evidence
2. `b37e8ac` test(21-27): the approval-change 409 vitest cases (RED, with evidence)
3. this SUMMARY

## What the guards check

**NoMockNoLiteralTest** (Unit, 2 tests):
- It calls safe_smart_accounts' GuardScanner. The five pattern classes have one source.
- The namespace `Drupal\Tests\safe_smart_accounts\Unit\Guard` resolves from group_treasury's tests. Checked first with the Drupal test bootstrap (`class_exists` true).
- It scans the whole tree, modules/social_group_treasury included.
- No file is allowlisted. group_treasury has no table of Safe's own contract addresses, so the CanonicalDeployments rule has nothing to mirror here. The planted test proves an address in a file of that name is reported.
- The planted test writes 12 lines (one per pattern) into the submodule's .module file, plus 3 controls and the skipped paths. It expects exactly 14 hits.
- On the module: more than 25 files are scanned, and there are no hits.

**CopyRulesTest** (Unit, 4 tests):
- It reads safe_smart_accounts' banned-word list and its new retired-strings list.
- Admin-only: *.install, src/Plugin/Group/ (relation labels and permissions on the group type's admin pages), and the group-type form alter and its builder (by function name, because group_treasury.module mixes admin and member code). Routes under /admin too.
- Retired strings are reported everywhere, admin code included.
- D-15: `organizerNetworkLabel(` only in TreasuryLinkForm, TreasuryCreateForm and TreasuryWizardStepForm. JS `networkLabel(` only in js/treasury-deployment.js, and only as `networkLabel: networkId ? Drupal.safeSDK.networkLabel(networkId) : ''`.
- D-04: no file outside tests/ and *.md contains "localnodes" or "--ln-". Every file type is read, CSS included.

**NetworkNameVisibilityTest** (Kernel, 9 tests). The fund's registry entry is labelled "Zeta Label":
- The group fund tab, for a member and an organizer: filled, read failed, chain mismatch, set-up not finished, network not set up. No label.
- The propose form (member and organizer): no label.
- The group payment page, for an organizer offered Send payment and for a member: no label.
- The link form, the set-up form and its wizard step, for an organizer: "Network: Zeta Label".
- The organizer's Send page carries the label in drupalSettings by design (D-15). This test checks markup only. TreasuryPaymentsTest already pins the settings.

**Retired strings** (safe_smart_accounts CopyRulesTest::RETIRED, read by both modules):
- "An error occurred while initiating Safe deployment: …"
- "Safe deployment initiated. …"
- "Transaction proposed to add/remove @user as treasury signer…" and "Transaction #@id"
- the toolbar's old "Safe Accounts" (exact string)

## Carried items

- **Copy guard bans:** the three retired strings are banned (see above). The "initiated" message is fixed, not just banned (`ee104b9`). The role-change messages are rewritten (`3c3411f`).
- **D-07 allowlist:** SSA's CanonicalDeployments allowlist is unchanged. group_treasury has no such file, so it allowlists nothing.
- **D-15 callers:** TreasuryLinkForm, TreasuryCreateForm (the one-network note; it also gets SafeAccountFormTrait's network radios, which SSA's list covers) and TreasuryWizardStepForm.
- **The organizer Send page's drupalSettings label:** by design. The render test checks markup only.
- **Pending-threshold note** (`894da6c`): when a save matches the chain but a live proposal will change the threshold, the page now adds a warning under "Nothing changed, so nothing was proposed." The save still proposes nothing (ruled). It reads no chain: the live rows and the snapshot are local.
- **Fix 8's skipped proposals** (`3c3411f`): the organizer making the role change now sees why nothing was proposed. The log line stays.
- **Two items from the orchestrator:**
  - safe-configuration-manager.js: a 409 from /execute now reads the row from /status and shows it. The button never comes back, even when that read fails (`a976e63`).
  - The toolbar link reads "Shared accounts" (`ee104b9`).

## TDD Gate Compliance

| Pair | RED (from the runner) | Why it failed | GREEN |
|------|-----------------------|---------------|-------|
| Task 1 (`7b3d0bc`) | none: `OK (2 tests, 8 assertions)` on the first run | the scanner existed and the tree was clean | (no code change) |
| GT copy guard (`766f5b0`) | `Tests: 4, Failures: 1` | 3 member strings: the two role-change messages and "Propose Transaction" | `c7e4d2e`, `3c3411f` |
| Role-change copy (`d65d569`) | `Tests: 4, Failures: 4` | old copy; the skips were logged only | `3c3411f` |
| NetworkNameVisibilityTest (`af04e29`) | none: `OK (9 tests, 345 assertions)` on the first run | the screens already kept to D-15 | (no code change) |
| SSA retired strings (`c33301d`) | `Tests: 4, Failures: 1` | the "initiated" message and the toolbar's "Safe Accounts" | `ee104b9` |
| Pending-threshold note (`a5301a4`) | `Tests: 3, Failures: 1` | no note | `894da6c` |
| Approval-change 409 (fresh3 `b37e8ac`) | vitest `3 failed, 93 passed` | the 409 went to the restore path | `a976e63` |

- **The two first-run passes aren't faked into a RED.** Their firing is proven instead:
  - NoMockNoLiteralTest: the built-in planted tree, and the real planted run (gates/gt-guard-proof.txt).
  - NetworkNameVisibilityTest: two mutants in TreasuryViewBuilder. The label added to the set-up section fails 1 test. The label added after the lazy card fails 3 (filled, read failed, chain mismatch). Both restored, `git diff --quiet` after.
- **Tracer gate (Task 1):** no `gate` attribute; the verify is automated only. Re-run after the later commits, then expanded.
- Evidence: `tdd-red/21-27-*.txt`.

## The real planted run (gates/gt-guard-proof.txt)

- Five tracked files were saved, then 6 lines were planted as comments: an address in src/Service/GroupTreasuryService.php, 11155111n in js/treasury-deployment.js, mock_mode in group_treasury.services.yml, crc32( in group_treasury.module, and a Blockscout host and the word Sepolia in templates/group-treasury-fund.html.twig.
- The guard failed with 7 hits (the host line also names the network).
- The saved copies went back. `git diff --quiet` passed, and `git status --short` was empty.
- The rerun passed: `OK (2 tests, 8 assertions)`.
- The plan's proof verify (FAILURES, 11155111n, `^OK (`, clean status) passes.

## Verification

All PHP runs are on desktop-dev, lane fresh3-p21, through `p21-phpunit.sh`.

| Check | Result |
|-------|--------|
| GT tests/src/Unit/Guard | `OK (6 tests, 29 assertions)` |
| GT NetworkNameVisibilityTest | `OK (9 tests, 345 assertions)` |
| GT MembershipChangeNonceTest | `OK (28 tests, 881 assertions)` |
| SSA tests/src/Unit/Guard | `OK (6 tests, 30 assertions)` |
| SSA DeployingStateTest | `OK (8 tests, 197 assertions)` |
| SSA SafeAccountManageFormTest | `OK (24 tests, 631 assertions)` |
| Full safe_smart_accounts suite on a976e63 | `OK (681 tests, 10063 assertions)` |
| Full group_treasury suite on 609c596 | `OK (202 tests, 7671 assertions)` |
| After the phpcs commits (316ebd3, d1fe3a5; tests only) | both Guard folders `OK (6 tests)`; the three testNothingChanged cases `OK (3 tests, 70 assertions)` |
| vitest tests/web3 | 5 files, 96 tests pass |
| phpcs (Drupal, DrupalPractice) on the 10 changed PHP files | no new findings after the style commits. The ones left are older: safe_smart_accounts.module (73, as in 21-26), group_treasury.module (the 1.0.x lines 99, 106, 165, 385 and 387), and one long line in MembershipChangeNonceTest |
| Free disk after the suites | 39 GB |

## New user-facing strings (for the 21-29 copy review)

group_treasury (to the organizer changing a role):
- "Adding @user as an approver of the group fund is proposed. It shows on the group fund page until it's approved and sent."
- "Removing @user as an approver of the group fund is proposed. It shows on the group fund page until it's approved and sent."
- "@user is already an approver of the group fund, so no change was proposed." (fix 8 skip)
- "@user isn't an approver of the group fund, so no change was proposed." (fix 8 skip)

safe_smart_accounts:
- "A change already in the list below will make payments need 1 approval once it's sent." / "… need @count approvals once it's sent." (pending-threshold note, a warning under "Nothing changed, so nothing was proposed.")
- "Setting up a shared account needs your wallet, so the page has to finish loading first. Nothing was set up. Try again in a moment." (the no-JS Finish post; a warning)
- "Shared accounts" (the toolbar link; an existing string)
- The approval-change 409 adds no copy. The panel shows the existing waiting, sent or didn't-go-through text.

## Deviations from Plan

1. **[Carried, ruled] Work outside the plan's file list:** the SSA copy items, the threshold note, the toolbar rename and the approval-change 409. The plan only listed group_treasury files.
2. **No RED for Task 1 or the render test.** Both passed on the first run (see TDD). The plan asks RED then GREEN; there was nothing to fix. Proven by planted runs and mutants instead.
3. **[Rule 1] The dead group_treasury_preprocess_table was removed** (`c7e4d2e`). It's on 21-32's list. Its "Propose Transaction" broke the copy guard, and the plan says to fix hits in code, not in an allowlist. It never ran: the personal accounts list has been cards, not a table, since SSA 9500c90 (Dec 2025). Its rows also showed the network id and inline styles. GT's CLAUDE.md section about it now says it's gone. **21-32 can drop this item.**
4. **Retired strings are a new guard rule** (`RETIRED`). The banned-word list couldn't catch "Safe deployment initiated…" (no banned word). It lives in SSA's CopyRulesTest; GT reads it.
5. **GT's admin exemption uses function names too** (ADMIN_FUNCTIONS), not only files. group_treasury.module holds both the group-type form alter (admin) and member messages.
6. **The real planted run used five files, not three.** The plan's step 3 lists five places.
7. **The plan's verify names `scripts/run-phpunit.sh`.** The lane runs it through `p21-phpunit.sh` on fresh3-p21 (the lane rules).
8. **DeployingStateTest's new message assertion went into the GREEN commit** (`ee104b9`). The RED for that change is the copy guard (`c33301d`).
9. **`ddev drush cr` was skipped.** The lane is a test runner with no installed site.

## Open items (reported, not fixed)

- **safe-configuration-manager.js still posts the hash after `wait()`.** A reload mid-send still loses it. transaction-manager.js posts it first (fix 10). Not ruled for approval changes.
- **The user edit form's box** still has "Manage Safe Accounts", "Safe Account", "Safe #@id" and the raw network id. It's the legacy box 21-26 parked for 21-32. Only the toolbar link was in scope.
- **The pending-threshold note covers the threshold only.** A live owner change that a save matches on the chain (for example a live addOwner) still gets only "Nothing changed". Not ruled.
- **A live addOwner already proposed for the same person** still skips silently (the A2 duplicate check). Only fix 8's two skips were in scope.

## Steps skipped under the orchestrator's rules

- STATE.md not edited. No `state.*` verbs, no `requirements.mark-complete`.
- `gsd query commit` not used; every commit is pathspec-only.
- `roadmap update-plan-progress 21` was run (ROADMAP had no other uncommitted change): 38/46.

## Known Stubs

None.

## Threat Flags

None. The only new runtime surface is a GET to the existing /status route from safe-configuration-manager.js. That route already has its access check, and HappyPathEndpointsTest pins it.

## Self-Check: PASSED

- FOUND: the three GT tests, repos/group_treasury/.gitlab-ci.yml, gates/gt-guard-proof.txt, tdd-red/21-27-*.txt
- FOUND (ancestors of GT HEAD d1fe3a5): 7b3d0bc, 766f5b0, d65d569, c7e4d2e, 3c3411f, af04e29, 609c596
- FOUND (ancestors of SSA HEAD 316ebd3): c33301d, ee104b9, a5301a4, 894da6c, a976e63
- FOUND (fresh3 HEAD): fd91606, b37e8ac
