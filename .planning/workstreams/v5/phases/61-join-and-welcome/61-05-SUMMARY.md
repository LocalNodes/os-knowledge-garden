---
phase: 61-join-and-welcome
plan: 05
subsystem: group-agreements
tags: [drupal, access, event-subscriber, kernel-test, functional-test, clean-up]

requires:
  - phase: 61-join-and-welcome
    provides: "plans 01 to 04: the group_agreements entities, repository, GroupRulesScope, access handlers, rules page, publish form, acceptance panel and organiser's list"
provides:
  - "HiddenGroupNotFoundSubscriber: a refusal on a group_agreements route of a members-only group, for a non-member, becomes not found (priority 150)"
  - "RulesAccessMatrixTest: read, publish, list and view-acceptance asked of every viewer in a public, a community and a members-only group, before and after the protect step"
  - "group_agreements.module: hook_user_delete and hook_group_delete clean-up; nothing on leaving a group"
  - "RulesCleanupTest and HiddenGroupRulesTest"
affects: [61-06, 61-09, 61-11]

actuals:
  tokens: 13300
  tasks: 3
  commits: 4
plan_head_before: bff218bf4bdb77311c9a1a1f012a5ec9aaacd47c
plan_head_after: 9cc434ba6ffd499f9692f25d62d954c7355de150

tech-stack:
  added: []
  patterns:
    - "A kernel exception subscriber at priority 150 that changes only an access-denied answer on the module's own route names, and decides by group membership alone"
    - "Clean-up hooks that go through entity storage, not access-checked operations"

key-files:
  created:
    - html/modules/custom/group_agreements/group_agreements.module
    - html/modules/custom/group_agreements/src/EventSubscriber/HiddenGroupNotFoundSubscriber.php
    - html/modules/custom/group_agreements/tests/src/Kernel/RulesAccessMatrixTest.php
    - html/modules/custom/group_agreements/tests/src/Kernel/RulesCleanupTest.php
    - html/modules/custom/group_agreements/tests/src/Functional/HiddenGroupRulesTest.php
  modified:
    - html/modules/custom/group_agreements/group_agreements.services.yml
    - html/modules/custom/group_agreements/tests/src/Kernel/RulesRevisionTest.php

key-decisions:
  - "GroupRulesScope needed no change: it already checked membership first and held no exception for account 1 or any site role, so the matrix passed on its first run"
  - "The subscriber reads the route name, the group parameter and the current user, and asks GroupRulesScope::isMember() alone; it has no isAdmin() and no account 1 branch"
  - "Stock Group deletes every group an account owns when that account is deleted; the group clean-up hook then removes the records, and the test for a deleted publisher uses a second organiser who does not own the group"

requirements-completed: [JOIN-03, JOIN-06]

coverage:
  - id: D1
    description: "Every viewer gets exactly the drawn read, publish, list and view-acceptance answers in a public, a community and a members-only group, before and after the protect step; account 1 and the administrator are refused on the members-only group both times; a site manager who is a plain member reads as a member does and is refused publish and the list"
    requirement: JOIN-06
    verification:
      - kind: integration
        ref: "html/modules/custom/group_agreements/tests/src/Kernel/RulesAccessMatrixTest.php"
        status: pass
    human_judgment: false
  - id: D2
    description: "On a members-only group, a signed-out visitor, a signed-in non-member, a site manager, an administrator and account 1, none of them members, get a real 404 on the rules, publish and list addresses with no group name, rules name, member, date or group header on the page; the member reads the rules; a plain member who opens the publish or list address ends on the group's stream"
    requirement: JOIN-06
    verification:
      - kind: e2e
        ref: "html/modules/custom/group_agreements/tests/src/Functional/HiddenGroupRulesTest.php#testOutsidersGetNotFoundAndTheMemberReads"
        status: pass
      - kind: integration
        ref: "html/modules/custom/group_agreements/tests/src/Kernel/RulesAccessMatrixTest.php#testRefusalBecomesNotFoundForOutsidersOfMembersOnlyGroup"
        status: pass
    human_judgment: false
  - id: D3
    description: "A members-only group with no rules: a member reads 'This group has no written rules yet.', a non-member gets 404 on all three addresses and the page does not say the group exists"
    requirement: JOIN-06
    verification:
      - kind: e2e
        ref: "html/modules/custom/group_agreements/tests/src/Functional/HiddenGroupRulesTest.php#testMembersOnlyGroupWithNoRules"
        status: pass
    human_judgment: false
  - id: D4
    description: "The not-found answer is limited to the module's own routes, to access-denied answers and to members-only groups; another route, another kind of answer, an open or community group and a member keep the answer they had"
    requirement: JOIN-06
    verification:
      - kind: integration
        ref: "html/modules/custom/group_agreements/tests/src/Kernel/RulesAccessMatrixTest.php#testRefusalBecomesNotFoundForOutsidersOfMembersOnlyGroup"
        status: pass
      - kind: integration
        ref: "html/modules/custom/group_agreements/tests/src/Kernel/RulesAccessMatrixTest.php#testSubscriberRunsAheadOfTheStockRedirect"
        status: pass
    human_judgment: false
  - id: D5
    description: "Deleting an account deletes its acceptances in every group; deleting a group deletes its revisions and acceptances and no other group's; leaving a group deletes nothing; a revision outlives the account that published it and the rules page still shows it"
    requirement: JOIN-03
    verification:
      - kind: integration
        ref: "html/modules/custom/group_agreements/tests/src/Kernel/RulesCleanupTest.php"
        status: pass
    human_judgment: false
  - id: D6
    description: "The not-found answer on a running site of the real host's whole stack (reverse proxy and page cache) and the existing-site leg"
    verification: []
    human_judgment: true
    rationale: "These tests run on a test site; the running-site check of the members-only protections is the phase's last plan, and the module reaches a site by a fresh install only"

duration: 30min
completed: 2026-11-29
status: complete
---

# Phase 61 Plan 05: Members-only protections and clean-up Summary

**A members-only group's rules, publish and list addresses answer a real 404 to everyone outside it (account 1 and every site role included) through a priority-150 subscriber limited to the module's own routes, an access matrix across three group kinds proves the rest of the access, and acceptances and revisions are deleted with their account or group and kept when a member leaves.**

## Performance

- **Duration:** about 30 min of work, plus runner time (the Functional class takes about 6 minutes, the regression pair about 20)
- **Started:** 2026-11-29T20:50Z (about; no timestamp was taken at the start)
- **Completed:** 2026-11-29T21:25Z
- **Tasks:** 3, plus one extra commit asked for by the journey lead
- **Files modified:** 7 (5 created, 2 modified)

## Accomplishments

- **Access matrix.** `RulesAccessMatrixTest` builds a public, a community and a members-only group, each with its own organiser, a plain member, a published revision and the member's acceptance, plus a fourth group for "an organiser of another group". Every viewer is asked the four questions (read, publish, list, view the member's acceptance) before and after `_localnodes_platform_protect_private_groups()`.
- **Not found.** `HiddenGroupNotFoundSubscriber` turns an `AccessDeniedHttpException` into `NotFoundHttpException` when the route name starts with `group_agreements.`, the `group` parameter is a group, `MembersOnlyScope::groupIsMembersOnly()` is true and `GroupRulesScope::isMember()` is false for the current user. The line that sets the priority: `return [KernelEvents::EXCEPTION => ['onException', 150]];`. A Kernel test reads the registered priorities back: 150 for this subscriber, 100 for Open Social's `social_group_flexible_group.redirect_subscriber`.
- **Clean-up.** `group_agreements_user_delete()` deletes the account's acceptances through the entity storage; `group_agreements_group_delete()` deletes the group's acceptances and then its revisions. No hook on membership removal.
- **House-pattern kept.** `strictConfigSchema = FALSE` stays in the new Functional class, as in every recipe-site Functional class here.

## The matrix as run

Throwaway dump of the answers as given by the code (not the expected table), read from the run on the pre-commit tree; `R` read, `P` publish, `L` list, `A` view the member's acceptance; `Y` allowed, `-` refused. The three rows for the groups were identical before and after the protect step for every row that exists in both; the last row exists after only.

| Viewer | public R P L A | community R P L A | members-only R P L A |
|---|---|---|---|
| the member | Y - - Y | Y - - Y | Y - - Y |
| the organiser | Y Y Y Y | Y Y Y Y | Y Y Y Y |
| a signed-out visitor | Y - - - | - - - - | - - - - |
| a signed-in non-member | Y - - - | Y - - - | - - - - |
| an organiser of another group | Y - - - | Y - - - | - - - - |
| a site manager, not a member | Y - - - | Y - - - | - - - - |
| a content manager, not a member | Y - - - | Y - - - | - - - - |
| an administrator, not a member | Y - - - | Y - - - | - - - - |
| account 1, not a member | Y - - - | Y - - - | - - - - |
| a site manager who is a plain member (after the protect step) | Y - - - | Y - - - | Y - - - |

Account 1 and the administrator are refused on the members-only group before and after the protect step (also asserted apart from the table in `testAccountOneAndAdministratorAreNotLetIntoMembersOnlyGroup`). The site manager who is a member also has their own acceptance readable by themself and by the organiser only, and cannot read the other member's (`testSiteManagerWhoIsMemberReadsAsMemberDoes`).

Controls: before the protect step, stock lets a site manager view the members-only group (`$group->access('view')` is true), so the refusals in that half come from the module's check; after it, stock refuses too. Both are asserted.

Mutation checks, run and reverted: letting account 1 through in `canRead()` fails two of the three matrix tests ("before the protect step, members-only group, account 1 who is not a member: may read the rules"); removing the membership test from the subscriber fails the subscriber test on "the member: a member's refusal is left as it was"; widening the route-name test to every route fails it too; taking the `event_subscriber` tag off makes the Functional class fail ("Current response status code is 200, but 404 expected": without the subscriber a signed-out visitor is sent on to the sign-in page); renaming the group-delete hook fails two clean-up tests.

## Task Commits

0. **Extra: code-style names and doc comments in plan 02's `RulesRevisionTest`** - `82f1decaf` (style)
1. **Task 1: the rules access matrix** - `f2514188f` (test)
2. **Task 2: not found for outsiders of a members-only group** - `30e378e3c` (feat)
3. **Task 3: clean-up on account and group delete** - `9cc434ba6` (feat)

**Plan metadata:** the docs commit that carries this summary follows.

## New test methods

`RulesAccessMatrixTest` (Kernel, `@group group_agreements`, 5 methods): `testEveryViewerGetsExactlyTheDrawnAccess`, `testAccountOneAndAdministratorAreNotLetIntoMembersOnlyGroup`, `testSiteManagerWhoIsMemberReadsAsMemberDoes`, `testRefusalBecomesNotFoundForOutsidersOfMembersOnlyGroup`, `testSubscriberRunsAheadOfTheStockRedirect`.

`RulesCleanupTest` (Kernel, 5 methods): `testDeletingAnAccountDeletesItsAcceptances`, `testDeletingGroupDeletesItsRecords`, `testLeavingGroupDeletesNothing`, `testDeletingTheOwnerTakesTheGroupRecordsWithIt`, `testRevisionOutlivesItsPublisher`.

`HiddenGroupRulesTest` (Functional, `@group group_agreements`, `@group phase22_functional`, 2 methods): `testOutsidersGetNotFoundAndTheMemberReads`, `testMembersOnlyGroupWithNoRules`.

## Verification

Runner: the lane's DDEV runner `ln-meetup-setup` with `PHPUNIT_IGNORE_CONTRIB_DEPRECATIONS=1`. Kernel runs are green by exit 0 and an `OK (` line. Functional classes are green by an `OK (` line with no `FAILURES!` or `ERRORS!` line (their exit code is 1 on contrib deprecation notices).

Each task's own verify command, run as written, last lines:

```
Task 1 (RulesAccessMatrixTest, 3 methods at that commit):
OK (3 tests, 411 assertions)
exit 0

Task 2:
OK (5 tests, 614 assertions)        <- RulesAccessMatrixTest (Kernel)
OK (2 tests, 70 assertions)         <- HiddenGroupRulesTest (Functional; exit 1 from deprecation notices)
verify_exit=0

Task 3:
OK (30 tests, 1684 assertions)      <- RulesCleanupTest|RulesRevisionTest|AcceptanceRecordTest|RulesAccessMatrixTest (Kernel)
exit 0
```

Plan-level checks:

- `git diff --name-only 53c0b1bc5dbca9a60bf72e993e406d1aa8cae7ad..HEAD -- html/modules/custom/localnodes_platform/modules/localnodes_web3` prints nothing.
- Regression of the two earlier Functional classes that go through this module's routes: `PublishRulesTest|AcceptRulesFlowTest` gave `OK (8 tests, 286 assertions)` (exit 1 from deprecation notices).
- Red first: Task 3's `RulesCleanupTest` before the hooks existed: `Failures: 2` (the account and the group deletes left the records); its two keep-cases passed. Tasks 1 and 2 had no red: Task 1 checks code that was already right (see below), and Task 2's subscriber was written before its test, so the mutation checks above stand in for the red run.

Acceptance criteria, each run:

- Task 1: `isMembersOnly(` in `GroupRulesScope.php` 0; `administer group` 0; `isAdmin` outside comments 0: PASS.
- Task 2: `KernelEvents::EXCEPTION` in the subscriber 1; `group_agreements\.` in the subscriber 1 (the route-name limit); `isMembersOnly(` 0; `isAdmin` outside comments 0: PASS.
- Task 3: `function group_agreements_user_delete` 1; `group_content_delete` or `group_relationship_delete` 0: PASS.
- phpcs `Drupal,DrupalPractice` over `src/`, the `.module` file, the Kernel tests and the new Functional class: only `Do not disable strict config schema checking in tests` on line 44 of `HiddenGroupRulesTest`, the house flag every recipe-site Functional class sets.
- Word scan of every line added under `html/` since `bff218bf4`: no names, no ruling, phase, plan or requirement ids (one case-insensitive hit, "tom" inside `testAccountOneAndAdministratorAreNotLetIntoMembersOnlyGroup`, is not a name).

## Decisions Made

- `GroupRulesScope` is unchanged: the plan expected a possible fix, but it was already membership-first with no exception for account 1 or any site role.
- The Functional class turns account 1's sign-in on again before asking what it would see, because the platform's install blocks it; account 1 comes last so nothing signs it out afterwards.
- The Functional class asserts the members' stock turn-away as the measured address: a plain member who opens the publish or list address is sent to the About page, which sends a member on to `/group/{id}/stream`.
- The clean-up hooks go through the entity storage (`loadByProperties` and `delete`), and the group hook deletes acceptances before revisions.
- The "revision outlives its publisher" test uses a second organiser who does not own the group, because of the stock behaviour below.

## Deviations from Plan

### Extra item from the journey lead

**1. Plan 02's `RulesRevisionTest` did not pass the code-style check**
- **Found during:** before Task 1 (named in the dispatch, and listed as an open issue in plan 04's summary)
- **Fix:** test method names without a lone capital before a word (`testNothingIsSavedForALaterRevisionOrANonMember` became `testNothingIsSavedForLaterRevisionOrNonMember`, and four more like it), a doc comment on every member and method, and one array over 120 columns split over lines.
- **No assertion changed.** The array split is a code-shape change (a `foreach` over a literal became a `foreach` over a local variable), more than names and doc comments, so it is named here.
- **Label:** the commit is labelled `style(61-02)`, because the file is plan 02's.
- **Verification:** phpcs clean; `RulesRevisionTest` `OK (14 tests, 603 assertions)`, run before the last two comment-only edits (two doc comments said "or deleted" for tests that only check changes; reworded). The class also ran in the Task 3 verify (`OK (30 tests, 1684 assertions)`).
- **The five renamed methods** appear by their old names only in the planning summaries of plans 02 and 04; nothing under `html/`, `scripts/` or `tests/` names them.
- **Commit:** `82f1decaf`
- `strictConfigSchema = FALSE` was left alone, as asked.

### Auto-fixed Issues

**2. [Rule 1 - Bug in the test] Wrong count for the other member after an account delete**
- **Found during:** Task 3 (first green attempt)
- **Issue:** the test expected one acceptance for the other member; they hold one in each of the two groups.
- **Fix:** expected 2. **Commit:** `9cc434ba6`

**3. [Rule 1 - Bug in the test] A revision does not outlive a publisher who owns the group**
- **Found during:** Task 3
- **Issue:** `group_user_delete()` in the Group module (`group.module`: "If a user is deleted, we delete all of their groups too") deletes every group the account owns. The test deleted the owner and publisher, so the group and, through the new group hook, its revisions went too.
- **Fix:** the test publishes a second revision as a second organiser who is not the group's owner, deletes that account, and checks the revision stays and the page shows it. A fifth test pins the owner case (deleting the owner takes the group and its records).
- **Commit:** `9cc434ba6`

**Total deviations:** 1 extra item, 2 auto-fixed (both Rule 1, in the test). **Impact on plan:** none on the code the plan asked for.

## Issues Encountered

- A `--filter` on a method name does not put the runner in web mode, so a Functional method must be run with its class in the filter (`HiddenGroupRulesTest::testOutsiders`); a bare method name printed "No tests executed!" with exit 0.
- Group's own behaviour of deleting an account's groups with the account is stock and unchanged; it is recorded here so a later plan that deletes accounts knows records go with the groups.

## Known Stubs

None.

## Look points stock cannot give

None. This plan adds no visible page of its own; the 404 is the site's stock not-found page.

## Threat Flags

None beyond the plan's register:

- T-61-11: `canRead()` refuses non-members, the subscriber turns the refusal into not found before the stock redirect, and the Functional class asserts 404 with no group name, rules name, member name, date, group header or counter in the body, for five kinds of outsider.
- T-61-12: membership is checked first; the matrix runs before and after the protect step with account 1 and the administrator as non-member rows.
- T-61-13: the subscriber acts only on `group_agreements.` routes and only on access-denied answers; Kernel cases cover another route, a look-alike route name, open and community groups, members, and answers that are not refusals.
- T-61-14: clean-up hooks tested; leaving keeps the rows. Data retention beyond this is for `/gsd-secure-phase`.
- No package was installed.

## User Setup Required

None.

## Existing-site leg

The module reaches a site by a fresh install only (no update hook, as the project rule says), so a moved site has neither the subscriber nor the hooks. On a site that already has `group_agreements` and moves to this image, a cache rebuild (`drush updatedb -y && drush cr`, the redeploy flow) registers the new `.module` file's hooks and the subscriber service; nothing is stored, so there is nothing to migrate. The running-site check of the members-only protections is the phase's last plan.

## STATE.md

Not touched, as the concurrent-phases rule says: no STATE verb was run and `state.json` was not edited. The ROADMAP progress row is updated with `roadmap update-plan-progress`. REQUIREMENTS.md was left alone because JOIN-03 and JOIN-06 are declared by later plans of this phase too, and JOIN-06 waits for its check on a running site.

## Next Phase Readiness

- Plan 06 adds its form alter to `group_agreements.module`, which now exists with the two delete hooks.
- Plan 11's JOIN-06 check on a running site can expect: a real 404 on the three addresses for every non-member of a members-only group (account 1 and site staff included), and a plain member sent to the group's stream when they open the publish or list address.
- Plan 09's walk can use the same measured redirect wording: "sent to the About page, which sends a member on to the group's stream".

## Self-Check: PASSED

- Created files exist: `group_agreements.module`, `HiddenGroupNotFoundSubscriber.php`, `RulesAccessMatrixTest.php`, `RulesCleanupTest.php` and `HiddenGroupRulesTest.php`, each found on disk.
- Commits `82f1decaf`, `f2514188f`, `30e378e3c` and `9cc434ba6` are ancestors of HEAD.

---
*Phase: 61-join-and-welcome*
*Completed: 2026-11-29*
