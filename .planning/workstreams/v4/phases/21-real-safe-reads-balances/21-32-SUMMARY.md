---
phase: 21-real-safe-reads-balances
plan: 32
subsystem: safe_smart_accounts, group_treasury
status: complete
tags: [d-20, d-24, d-29, release-prep, fix-13, copy, tdd, phpunit-unit, phpunit-kernel, vitest]

requires:
  - phase: 21-real-safe-reads-balances
    provides: "21-06: safe_smart_accounts.safe_reader; 21-26/21-27: module guards; 21-25 fixes 6, 10 and 12"
provides:
  - "group_treasury_requirements() (key group_treasury_safe_reader) and GroupTreasuryRequirementsTest (one test per phase)"
  - "No hard-coded versions; group_treasury requires drupal/safe_smart_accounts ^1.0"
  - "Both READMEs link docs/security/THREAT-MODEL.md; Security bullets for TM-34/35/36/38/39/43 name commit and test"
  - "Fix 13: approval changes post the send hash first (SSA JS)"
  - "Pending owner-change note on approval settings"
  - "Group tab reads \"Fund\" (Tom, 2026-11-07)"
  - "User edit form box removed; profile tab pinned; dead cards library removed; TreasuryLinkForm relation check"
affects: [21-29, 21-30, 21-31]

estimate:
  tokens: 55000
actuals:
  tokens: 12282      # chars/4 over the code and test diffs: SSA 97b83c9..415150a without README (29861, includes the deleted 255-line CSS) + GT a431cf1..7ddb8f1 without README and CLAUDE.md (12406) + fresh3 tests/web3 (6863)
  tasks: 3           # plus fix 13, the owner note, the Fund tab and five carried items
  commits: 25        # MEASURED: SSA git rev-list --count 97b83c9..HEAD = 10; GT a431cf1..HEAD = 10; fresh3 own commits = 4 (43f7da9, a538fd0, f4bcca9, ded0514), plus this docs commit
plan_head_before: "SSA 97b83c9c6ff897e60fb2ea45275da7c369b87aed; GT a431cf1b917b74ebf041d1f9c1f8e1479e9a49cb; fresh3 bdec2a2c48aef8cca4507da8775c27b04f501518"
plan_head_after: "SSA 415150a; GT 7ddb8f1; fresh3 this docs commit"

key-files:
  created:
    - repos/group_treasury/tests/src/Unit/GroupTreasuryRequirementsTest.php
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/tdd-red/21-25-fix13-red-vitest.txt
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/tdd-red/21-25-fix13-server-guards.txt
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/tdd-red/21-32-*.txt
  modified:
    - repos/safe_smart_accounts/js/safe-configuration-manager.js
    - repos/safe_smart_accounts/src/Form/SafeAccountManageForm.php
    - repos/safe_smart_accounts/safe_smart_accounts.module
    - repos/safe_smart_accounts/safe_smart_accounts.libraries.yml
    - repos/safe_smart_accounts/safe_smart_accounts.info.yml
    - repos/safe_smart_accounts/composer.json
    - repos/safe_smart_accounts/README.md
    - repos/group_treasury/group_treasury.install
    - repos/group_treasury/group_treasury.links.task.yml
    - repos/group_treasury/src/Form/TreasuryLinkForm.php
    - repos/group_treasury/composer.json
    - repos/group_treasury/README.md
    - repos/group_treasury/CLAUDE.md
    - tests/web3/safe-configuration-flows.test.ts
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/21-UI-SPEC.md
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/21-25-FIXES.md
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/deferred-items.md
  deleted:
    - repos/safe_smart_accounts/css/safe-accounts-cards.css (intentional: unattached, hard-coded colours)

key-decisions:
  - "Fix 13 mirrors fix 10 exactly; the server's 409 and the hash-keyed send control were already generic, so their tests are guards proven by mutants"
  - "The owner-change note is a second warning, independent of 21-27's threshold note; a save still proposes nothing"
  - "Only the tab's local-task title became \"Fund\"; the page title callback and the h2 keep \"Group fund\""
  - "The relation for group types created after install is deferred, not fixed (see deferred-items.md)"
  - "The shared-helper move was not done: not cheap, and no copy was made"
---

# Phase 21 Plan 32: Release prep, fix 13 and the last carried items Summary

**group_treasury now refuses to run with a safe_smart_accounts that lacks the chain-read service, and still installs in one step with it. Both modules are ready for drupal.org packaging, and their READMEs describe the closed threat-model rows truthfully. Before that: approval changes now save their send hash first (fix 13), and approval settings say when a waiting change will change the approvers.**

## Performance

- **Done:** 2026-11-07 on desktop-dev, lane fresh3-p21.
- **Tasks:** 3 of 3, plus fix 13, the owner-change note, the "Fund" tab and the carried items.

## Commits

repos/safe_smart_accounts (21-real-reads, pushed to the desktop hub):

Fix 13 (first, separate from 21-32):
1. `18c6014` test: an approval change with a stored hash gets the 409 and no second send (guards)
2. `beeda6a` fix: approval changes post the send hash before waiting for the block

Owner-change note:
3. `9cdf001` test (RED)
4. `46ba78f` feat: approval settings say when a waiting change will change the approvers

21-32:
5. `da19f73` chore: let drupal.org packaging set the version (Task 2)
6. `f707c81` docs: threat-model link and Security bullets (Task 3)
7. `5313903` test: members reach Shared accounts from their profile; no box on the user edit form (RED)
8. `294cfad` fix: remove the shared-accounts box from the user edit form
9. `43dba3e` refactor: remove the unattached safe_accounts_cards library and its CSS

phpcs:
10. `415150a` style: phpcs on the fix 13 tests

repos/group_treasury (21-real-reads, pushed):

"Fund" tab (21-27 copy follow-up):
1. `1f4d135` test (RED)
2. `03ea933` feat: the group tab reads "Fund"

21-32:
3. `745cf57` test: the read-service requirement, one test per phase (RED, Task 1)
4. `d7f22e9` feat: require the safe_smart_accounts read service at runtime (Task 1)
5. `6bf13cd` chore: packaging sets the version; require safe_smart_accounts ^1.0 (Task 2)
6. `a5b10a9` docs: threat-model link and Security bullets (Task 3)
7. `4e2e401` docs: CLAUDE.md names the real hooks and tab titles
8. `778e7ab` test: linking without the fund relation shows the plain note (RED)
9. `b2c2603` fix: the link page shows the note and no form

phpcs:
10. `7ddb8f1` style: phpcs on the requirement hook and its test

fresh3 (main, pushed):
1. `43f7da9` test(21-25 fix 13): vitest RED
2. `a538fd0` docs(21-25 fix 13): fix 13 in 21-25-FIXES.md, with the server-guard evidence
3. `f4bcca9` test(21-32): RED evidence for the owner-change note
4. `ded0514` docs(21-32): UI-SPEC row "Fund" (Tom, 2026-11-07), with RED evidence
5. this SUMMARY (with the other RED evidence and deferred-items.md)

## Fix 13: approval changes post the hash first

Written up in full in 21-25-FIXES.md ("Fix 13").
- The send hash goes to /execute the moment the wallet returns it, then again after the block.
- Once the server has it, no error brings the button back.
- The server's 409 and the hidden send control already keyed on the hash (fix 10). New tests pin both for an approval change.
- `executeConfigurationChange()` has no caller today. Approval changes are sent from their payment page, which fix 10 already made hash-first.

## The pending owner-change note

- Before: a save that matched the chain said only "Nothing changed, so nothing was proposed.", even when a waiting change would add or remove an approver.
- Now: the page also warns "A change already in the list below will change who approves payments once it's sent."
- It sits next to 21-27's threshold note. Both show when a waiting change does both.
- A waiting change that was already sent (it has a hash) doesn't count.
- The save still proposes nothing (ruled 2026-11-06).

## The "Fund" tab (Tom, 2026-11-07; a 21-27 copy-pass follow-up)

- The group tab (`group_treasury.treasury_tab` in links.task.yml) now reads "Fund".
- Not changed: the page title callback (`treasuryTitle()`, "Group fund"), the h2 "Group fund" and every in-page sentence.
- 21-UI-SPEC.md's copy table has a new row: Group tab label "Fund" (Tom, 2026-11-07).
- PHPUnit: TreasuryUnlinkTest::testTabAndPageTitles pins "Fund" exactly (RED `1f4d135`, then GREEN).
- vitest: no test keys on the tab text.
- e2e locators changed: **none**. `tests/e2e/helpers/treasury.ts` `openFund()` opens `/group/{gid}/treasury` by URL. Checked with `grep -rnE "(getByRole|getByText|getByLabel|locator|name:).*Group fund" tests/e2e tests/e2e-live` (no output).
- Remaining case-sensitive "Group fund" in tab or title contexts: only the page title callback and the h2, both kept on purpose.

## Task 1: the runtime requirement (D-20b)

- `group_treasury_requirements($phase)`:
  - install phase, safe_smart_accounts not installed yet: returns `[]` without asking the container (a single `drush en` installs both);
  - otherwise, when `safe_smart_accounts.safe_reader` is missing: a `group_treasury_safe_reader` entry with REQUIREMENT_ERROR naming Safe Smart Accounts.
- It asks only the container and the module handler. The no-disk-reads grep prints nothing.
- GroupTreasuryRequirementsTest: testRuntimePhase, testUpdatePhase, testInstallPhase, 7 data sets.
- Mutant: the install-phase early return removed fails the "still to be installed" case.
- Container note: a group_treasury service that hard-references a safe_smart_accounts service an older safe_smart_accounts lacks stops the container build first, with Symfony's non-existent-service error naming that service. This requirement is what an administrator sees at install, on the status report and in `drush updb` whenever the container builds.

## Task 2: versions (D-20a, D-20c)

- `version: 0.1.0` is gone from safe_smart_accounts.info.yml.
- Both composer.json files lost their `extra` block. safe_smart_accounts keeps 21-33's requirements (brick/math `^0.17 || ^1.0`).
- group_treasury requires `drupal/safe_smart_accounts: ^1.0` (was `*`).
- group_treasury.info.yml is unchanged.

## Task 3: README links and Security bullets (D-24, D-29)

Both READMEs link https://github.com/LocalNodes/os-knowledge-garden/blob/main/docs/security/THREAT-MODEL.md. The old .planning link is gone.

| Row | safe_smart_accounts README | group_treasury README |
|-----|----------------------------|-----------------------|
| TM-34 | `6ac9dcc`, `063fad3`; SignatureVerifierTest | through safe_smart_accounts `6ac9dcc`, `063fad3`; SignatureVerifierTest |
| TM-35 | `063fad3` (SignatureVerifierTest), `57169ed` (ReceiptVerifierTest), `5dc5d53` (ReceiptVerifierTest, SafeSnapshotServiceTest) | through safe_smart_accounts `57169ed`; ReceiptVerifierTest |
| TM-36 | `9fcd0aa`; ReceiptVerifierTest | (not this module's row) |
| TM-38 | `883c3e4`; SignerAutocompleteScopeTest | `d863a1b`; GroupSignerCandidatesTest |
| TM-39 | `917a0d0`, `20fcf0e`; JsonErrorBodyTest | (not this module's row) |
| TM-43 | `1ecbab7`; NextNonceTest | safe_smart_accounts `1ecbab7` (NextNonceTest); `c831d42` (MembershipChangeNonceTest) |

- Each commit hash came from `git log origin/1.0.x..21-real-reads --grep TM-<n>`. Every row had at least one.
- Bundled bullets were split, so each TM line carries its own commit and test: SSA's Routes bullet (TM-33 stays alone), and GT's "Smaller risks" (TM-43 and TM-44 now separate).
- Both plan verifies pass.

## Carried items

- **User edit form box: removed** (`294cfad`). It showed "Manage Safe Accounts", "Safe #@id" and the raw network id.
  - First, the way in was pinned (`5313903`): a member's own profile page has the "Shared accounts" tab, linking to their list and open to them; the toolbar link's title reads "Your shared accounts". A mutant moving the tab off the profile page fails it.
  - The linked-wallet lock on the form stays.
- **safe_accounts_cards: removed** (`43dba3e`). Nothing attached it, and no template, script or theme used any of its classes. Its 255-line CSS had hard-coded colours. The file deletion is intentional.
- **group_treasury_preprocess_table:** already removed in 21-27 (`c7e4d2e`). Dropped here.
- **repos/group_treasury/CLAUDE.md:132:** now names `hook_ENTITY_TYPE_insert/update/delete()` for group_content (Group 2.x) and group_relationship (Group 3.x). The stale tab snippet above it ("Treasury", "Propose Transaction") now shows the current titles.
- **Shared-helper move: not done.** The 3-argument updateSafeAccountEntity no longer exists. getSafeConfiguration() is protected in SafeConfigurationService, and two classes have their own loadSafeConfiguration(). One helper needs a public method plus injection in two classes, so it isn't cheap. No copy was made. Logged in deferred-items.md.
- **TreasuryLinkForm relation check: done** (RED `778e7ab`, GREEN `b2c2603`). On a group type without the fund relation, the link page shows fix 6's plain note and "Back to the group fund", and no form. A post anyway reads and links nothing.
- **The relation for group types created after install: deferred** (deferred-items.md). Reasons:
  - flexible_group exists before social_group_treasury installs on the distribution;
  - a later type would also miss the treasury role permissions, so a group-type insert hook is half a fix;
  - Group's own admin page installs the relation by hand;
  - both pages now show the plain note instead of failing.

## TDD Gate Compliance

| Pair | RED (from the runner) | GREEN |
|------|-----------------------|-------|
| Fix 13 vitest (fresh3 `43f7da9`) | `6 failed, 119 passed` | `beeda6a`: 125 passed |
| Fix 13 server tests (`18c6014`) | none: OK on the first run (generic rules) | proven by mutants (2 and 4 failures) |
| Owner-change note (`9cdf001`) | `Tests: 27, Failures: 2` | `46ba78f`: OK (27 tests) |
| "Fund" tab (`1f4d135`) | `Tests: 7, Failures: 1` ('Fund' vs 'Group fund') | `03ea933`: OK (7 tests) |
| Task 1 (`745cf57`) | `Tests: 7`, 7 errors (no hook) | `d7f22e9`: OK (7 tests, 13 assertions) |
| User edit box (`5313903`) | `Tests: 14, Failures: 1` (the box test; the reach pin passes by design) | `294cfad`: OK (14 tests) |
| Link relation (`778e7ab`) | `Tests: 30, Failures: 1` (form rendered) | `b2c2603`: OK (30 tests) |

- **Tracer gate (Task 1):** no `gate` attribute; the verify is automated only. Rerun after GREEN: OK. Then expanded.
- Evidence: `tdd-red/21-25-fix13-*.txt` and `tdd-red/21-32-*.txt`.

## Verification

All PHP runs are on desktop-dev, lane fresh3-p21, through `p21-phpunit.sh`.

| Check | Result |
|-------|--------|
| Full safe_smart_accounts suite (on 43dba3e) | `OK (689 tests, 10246 assertions)` |
| Full group_treasury suite (on b2c2603) | `OK (210 tests, 7720 assertions)` |
| After the phpcs commits (415150a, 7ddb8f1; tests and docblocks only) | PaymentViewTest `OK (21 tests)`, ReceiptVerifierTest `OK (32 tests)`, GroupTreasuryRequirementsTest `OK (7 tests)` |
| vitest tests/web3 | 5 files, 125 tests pass (was 120) |
| GT and SSA tests/src/Unit/Guard | `OK (6 tests)` each |
| Task 1 verify: no disk reads (grep) | prints nothing |
| Task 2 verify: node JSON parse, both jq checks, `^version` count 0, `"version"` count 0, info.yml unchanged against origin/1.0.x | pass |
| Task 3 verify: the link check and the per-row check | pass |
| phpcs (Drupal, DrupalPractice) on the changed PHP and YAML files | no new findings after the style commits. The ones left are older: safe_smart_accounts.module (58, down from 73: the box's lines went), PaymentViewTest (14 long arrays and line 69), ReceiptVerifierTest:703, group_treasury.install:51 and :135, TreasuryLinkForm.php:148 and :453, TreasuryLinkFormTest (8, older lines), TreasuryUnlinkTest:206 |
| Free disk after the suites | 38 GB |

## New user-facing strings (for the 21-29 copy review)

- "A change already in the list below will change who approves payments once it's sent." (approval settings, a warning)
- "Fund" (the group tab label; Tom, 2026-11-07)
- Admin only (status report and install): "Group Treasury"; "Safe Smart Accounts is out of date"; "Group Treasury needs the on-chain read service from a newer Safe Smart Accounts. Update Safe Smart Accounts to the release made with this version of Group Treasury, then rebuild caches."
- Reused, no new copy: the link page's no-relation note (fix 6's sentence) and "Back to the group fund".
- Removed from member screens: the user-form box's "Shared accounts", "Safe #@id", "Manage Safe Accounts", "No shared accounts yet" and "Create shared account" (the profile tab's list keeps its own).
- Fix 13 adds no copy.

## Deviations from Plan

1. **[Ruled] Work before and outside the plan:** fix 13, the owner-change note, the "Fund" tab and the carried items. The plan covers only Tasks 1 to 3.
2. **[Rule 1] Task 1's test called the hook before booting the container** (PHP evaluates arguments left to right). Found in GREEN, fixed in the GREEN commit `d7f22e9`; the RED still failed for the right reason (no hook).
3. **Task 2's invariant names `1.0.x`.** The clone has no local 1.0.x branch, so it ran against `origin/1.0.x`. It passes.
4. **Task 3 split two bundled bullets** so the line-based verify could hold: SSA's Routes bullet and GT's "Smaller risks". TM-33 and TM-44 keep their old wording.
5. **The plan's verify names `scripts/run-phpunit.sh`.** The lane runs it through `p21-phpunit.sh` (the lane rules).
6. **`ddev drush cr` was skipped.** The lane is a test runner with no installed site.
7. **Fix 13's server tests are guards,** passing on the first run; mutants prove them (see 21-25-FIXES.md). The ruling asked for a server RED; there was no server bug to make red.
8. **TreasuryLinkForm:** a validate-time check was written, then removed. A mutant showed it never runs: with no form elements, a post carries no account ID, so nothing is read.
9. **The new SharedAccountsListTest request carries a session.** Without it core 10.3 logs a deprecation.

No plan text conflicted with fixes 1 to 13.

## Open decisions (for the orchestrator)

- **The browser title and the tab differ.** The tab reads "Fund"; the page title callback still says "Group fund" (pinned by TreasuryUnlinkTest). Kept as ruled ("the tab and local-task title only").
- **group_treasury README's TM-42 bullet is now untrue.** It says role changes don't propose owner changes, but 21-21 and fix 4 made them do so. The plan says to leave other bullets, so it's unchanged. Rewriting it needs a row closure in the threat model, which Phase 21 doesn't edit.

## Steps skipped under the lane rules

- STATE.md not edited. No `state.*` verbs, no `requirements.mark-complete`.
- `gsd query commit` not used; every commit is pathspec-only.
- Pushes went to the desktop hub only. When the hub had moved on, my own commits were replayed on it without touching other lanes' dirty files (no stash, no hard reset).
- `roadmap update-plan-progress 21` was run (ROADMAP had no other uncommitted change): 40/46. It also ticked 21-45, because 21-45-SUMMARY.md exists (its Task B is still open).

## Known Stubs

None.

## Threat Flags

None. The requirement hook reads only the container. The link page's new state renders no form. The removed box and library took away surface.

## Self-Check: PASSED

- FOUND: repos/group_treasury/tests/src/Unit/GroupTreasuryRequirementsTest.php, the tdd-red files, this SUMMARY
- FOUND (ancestors of SSA HEAD 415150a): 18c6014, beeda6a, 9cdf001, 46ba78f, da19f73, f707c81, 5313903, 294cfad, 43dba3e
- FOUND (ancestors of GT HEAD 7ddb8f1): 1f4d135, 03ea933, 745cf57, d7f22e9, 6bf13cd, a5b10a9, 4e2e401, 778e7ab, b2c2603
- FOUND (fresh3 main): 43f7da9, a538fd0, f4bcca9, ded0514
