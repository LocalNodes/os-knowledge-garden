---
phase: quick-261124-6xv
plan: 01
subsystem: localnodes_platform (departed-author reading)
tags: [house-privacy, group, mentions, vbo, mutation-evidence]
status: complete
requirements: [G4, G5, H3, H30]
commits: 5
plan_head_before: 177d7bcb736096d33799b8b95b6973f524dacb8c
plan_head_after: e1c909f6e2f0b53dcc0833f79a447f7666c94efa
evidence_head: e1c909f6e2f0b53dcc0833f79a447f7666c94efa
evidence_tree: 71247ead17e314900082754ab37234fcc3fe75c1
actuals:
  tokens: 60000
  tasks: 3
  commits: 5
key-files:
  modified:
    - html/modules/custom/localnodes_platform/src/Mention/NewHouseMentionContext.php
    - html/modules/custom/localnodes_platform/tests/src/Kernel/DepartedAuthorDepartureFormsTest.php
    - html/modules/custom/localnodes_platform/tests/src/Unit/DepartedAuthorNoticeTest.php
  created:
    - html/modules/custom/localnodes_platform/tests/src/Kernel/NewNodeHouseRelationshipsTest.php
    - .planning/todos/pending/2026-11-24-departed-author-two-house-member-line.md
    - .planning/todos/pending/2026-11-24-departed-groups-memo-stale-in-long-processes.md
    - .planning/todos/pending/2026-11-24-social-group-computed-groups-field-resave.md
---

# Phase quick-261124-6xv Plan 01: departed-author fix round Summary

The NoticeSendAccessTest HIGH was a data-loss bug in our mention check, not in the access code: reading a new node's computed `groups` field in presave made the next save of that node object delete its house relationships. It is fixed at the cause, the bulk-remove test now runs VBO's real action with VBO's context, and every claimed fix has a red run on old code.

## Commits (branch departed-author, nothing pushed)

| SHA | Subject |
|-----|---------|
| 801ac178 | fix(localnodes_platform): a mention check no longer makes a node's next save delete its house relationships |
| ecb96c0b | test(localnodes_platform): run the real bulk remove action with VBO's view and context |
| 7b3c9357 | test(localnodes_platform): the new-node relationship test runs where mentions is installed |
| 091e4535 | test(localnodes_platform): the public-page notice test reaches the privacy check it names |
| e1c909f6 | docs(todos): departed-author follow-ups |

## Task 1: root cause (HIGH, D2)

**One sentence.** `entity_presave` (`localnodes_platform.module`) calls `MentionEligibility::violations()`, which calls `NewHouseMentionContext::isPrivate()` and then `groups()`; `groups()` read `$root->get('groups')->getValue()` (line 25 at 177d7bcb, line 30 now) on a node that was still new, which marks the computed field as computed with an empty list, and on that same object's next save `SocialGroupReferenceItemList::postSave()` (`html/profiles/contrib/social/modules/social_features/social_group/src/Plugin/Field/SocialGroupReferenceItemList.php:192-194`) deletes every house relationship the list lacks. In NoticeSendAccessTest the page was created public, attached to house B afterwards, then saved again, so both relationships were deleted and the current member lost the page.

Why `testCurrentMemberStillReceivesTheNotice` passed: with a private page `DepartedAuthorAccess::isPrivate()` returns early and never reaches `groups()`.

Fix: read the field from a clone (`NewHouseMentionContext.php:30`). No guard was weakened, NoticeSendAccessTest and GroupAccessKernelTestBase are byte-identical to main (`git diff --quiet main -- ...` rc=0). Regression test: `NewNodeHouseRelationshipsTest` (the first version, in `DepartedAuthorReadAccessTest`, passed without the fix because that class has no `mentions` module; it was moved in 7b3c9357).

Note for the squash: the 801ac178 message says "NewHouseMentionContext.php:30 before this fix"; the line before the fix was 25.

### Bisect (logs 04 onward; CAUGHT = the failure persisted, SURVIVED = it vanished, so the code is implicated)

| Step | Log | Result line | Outcome |
|------|-----|-------------|---------|
| Diagnostic: access result for the member | 04 | access forbidden, reason "Private house content requires current house access." though `$a->getMember($member)` is true | the loop found no group |
| (a) swap `.module` from main | 05 | `OK (3 tests, 147 assertions)` | vanished: `.module` implicated |
| hook off: entity_presave | 06 | `OK (3 tests, 147 assertions)` | vanished: implicated |
| hook off: entity_type_alter, module_implements_alter, activity_access, group_content_delete | 07-10 | `Tests: 3, Assertions: 132, Failures: 3.` each | persisted |
| MentionEligibility without loadUnchanged | 14 | `Failures: 3` | persisted |
| MentionEligibility early return after `root()` / before `$storage` | 15 | `OK (3 tests, 147 assertions)` / `Failures: 3` | implicated `isPrivate()` call |
| Timeline of `loadByEntity` vs DB rows | 13 | `afterPageSave: loadByEntity=0 db=0` (was 2 before the save) | the page save deleted the rows |
| Backtrace of the deletion | 16 | `SocialGroupReferenceItemList->postSave()` line 194 | mechanism |

Not run, because the logs above made them unnecessary: swaps (b) services.yml with PrivateHouseQuerySubscriber, (c) GroupNoticeCleanup, (d) libraries.yml; the other five hook renames; the access-hook-hunk-removed mutant. Logs 12 and 13 are diagnostics with a throwaway test class that was deleted and never committed. Logs 18 and 19 are superseded (the test passed without the fix because `mentions` was not installed).

### Red/green for the fix

| Run | Log | Result line |
|-----|-----|-------------|
| fix reverted, new test | 22, 23 | `Tests: 1, Assertions: 37, Failures: 1.` (verdict CAUGHT, message "Saving the same node object again keeps both house relationships.") |
| fix reverted, NoticeSendAccessTest method | 20, 24 | `Tests: 3, Assertions: 132, Failures: 3.` (CAUGHT at NoticeSendAccessTest.php:180) |
| fix in place, NoticeSendAccessTest | t1-green-notice | `OK (29 tests, 1360 assertions)` |

## Task 2: bulk remove (D1)

`testActualBulkDeleteActionRecordsEachRemoval` now prepares the real `social_group_delete_group_content_action` as `ViewsBulkOperationsActionProcessor` does: `createInstance` (with the processor's view data as context), `setContext`, `setView` with a real ViewExecutable, `access()` asserted allowed for the shipped manager role with no extra permission, then one `executeMultiple()`. Assertion texts unchanged, no reflection, no mocks. The shipped `group_manage_members` view needs better_exposed_filters, profile and social_profile that this kernel lacks, so a minimal view over `group_relationship_field_data` is created in the test. Result: `OK (5 tests, 198 assertions)` (t2-green-forms).

## Evidence, all on the final code (HEAD e1c909f6, tree 71247ead; the module tree is unchanged since 091e4535)

| Run | Log | Result line |
|-----|-----|-------------|
| NoticeSendAccessTest | t1-green-notice | `OK (29 tests, 1360 assertions)` |
| HousePrivateContentAccessTest + DepartedAuthorReadAccessTest + NewNodeHouseRelationshipsTest | t1-green-card-read | `OK (65 tests, 2609 assertions)` |
| Unit: Departed, HouseInteractionControls, HouseActivityFactory, NewHouseMentionContext, MentionEligibility | t1-green-unit | `OK (80 tests, 236 assertions)` |
| DepartedAuthorDepartureFormsTest | t2-green-forms | `OK (5 tests, 198 assertions)` |
| NoticeSendAccessTest and GroupAccessKernelTestBase vs main | n/a | `git diff --quiet main -- ...` rc=0 |

## D3: card tests on main's module code vs HEAD

Main's non-test module paths with the branch's tests: log 25, `Tests: 52, Assertions: 1974, Failures: 20.` (all 20 are failures by assertion, no Errors, `restore: clean`). HEAD, same class: log 26, `OK (52 tests, 2114 assertions)`.

| Test (all 4 data sets each) | Red on main | Quote |
|-----------------------------|-------------|-------|
| testLeavingTheHouseKeepsOnlyAnAuthorsReading | by assertion, line 241 | "A recorded former author retains reading only." Failed asserting that false is true. |
| testRemovedWriterKeepsReadingTheirOwnPostsAndComments | by assertion, line 316 | "A removed writer keeps reading the page they wrote." |
| testRemovedWriterReadsNobodyElsesWords | by the precondition, line 333 | "The retained reading exists, so the closures below are not trivial." |
| testSafetyRemovalClosesTheWritersReading | by the precondition, line 344 | Failed asserting that false is true. |
| testNonMemberSiteStaffReadNoneOfIt | by the precondition, line 365 | "The writer's reading is personal, not a role grant." |

### D3 shortfalls ("Findings for the lead")

The last three tests are red on main only because the retained reading does not exist there; their denial assertions are not what turns them red. Pairing with the D4 mutants (each run on HEAD):

- testRemovedWriterReadsNobodyElsesWords: M1 (owner) turns it red at HousePrivateContentAccessTest.php:336 "Another member's post stays closed." (log 53). Paired.
- testSafetyRemovalClosesTheWritersReading: M3 (read_closed in canRetainView) turns it red at line 355 "own is closed after the safety choice." (log 57). Paired.
- **testNonMemberSiteStaffReadNoneOfIt: no pairing.** None of the four D4 mutants can turn it red (staff is not the owner and has no departure record). Its denial assertions are shown to hold on HEAD but have no mutation evidence. Not fixed here; it asserts a main behaviour, not a fix-round guard.

## D3b: one red/green pair per fix (mutant = that fix reverted to its a06e24be text; green = HEAD runs above)

CAUGHT is the script's verdict: a PHPUnit failure block (not an error) naming the test and an assertion.

| Row | Fix | Log | Result line | Red cause | Verdict |
|-----|-----|-----|-------------|-----------|---------|
| B1 | bulk MEDIUM: recordRemoval in predelete | 30 | `Tests: 1, Assertions: 36, Failures: 1.` | DepartedAuthorDepartureFormsTest.php:125 "The bulk action reaches the actual relationship predelete hook." | CAUGHT |
| B2 | created-before-departure, access | 31 | `Tests: 6, Assertions: 10, Failures: 2.` | DepartedAuthorAccessTest.php:354 (node and post data sets) | CAUGHT |
| B2 | same | 32 | `Tests: 1, Assertions: 37, Failures: 1.` | DepartedAuthorReadAccessTest.php:239, access assertion | CAUGHT |
| B3 | created-before-departure, listing | 33 | `Tests: 1, Assertions: 39, Failures: 1.` | DepartedAuthorReadAccessTest.php:241, listing assertion | CAUGHT |
| B4 | blocked author, access | 34 | `Tests: 1, Assertions: 1, Failures: 1.` | DepartedAuthorAccessTest.php:361 | CAUGHT |
| B4 | same | 35 | `Tests: 1, Assertions: 35, Failures: 1.` | DepartedAuthorReadAccessTest.php:251 | CAUGHT |
| B5 | blocked author, listing | 36 | `Tests: 1, Assertions: 36, Failures: 1.` | DepartedAuthorReadAccessTest.php:252, listing arrays differ | CAUGHT |
| B6 | blocked author, notice | 37 | `Tests: 1, Assertions: 1, Failures: 1.` | DepartedAuthorNoticeTest.php:119 | CAUGHT |
| B7 | early return, notice | 38 | `OK (1 test, 2 assertions)` | the test never reached the clause (mock node had no entity type, so attachToView returned earlier) | **SURVIVED: test gap**, fixed in 091e4535 |
| B7 (after fix) | same | 47 | `Tests: 1 ... Failures: 1` | `DepartedAuthorAccess::root(...) was not expected to be called` | CAUGHT; green on HEAD: log 46 `OK (8 tests, 24 assertions)` |
| B8a | controls early return, entity | 39 | `Tests: 1, Assertions: 0, Failures: 1, Risky: 1.` | HouseInteractionControlsTest.php:91 `deniesParticipation(...)` unexpected call | CAUGHT |
| B8b | controls early return, comment | 40 | `Tests: 1, Assertions: 1, Failures: 1.` | HouseInteractionControlsTest.php:95 `deniesParticipation(...)` unexpected call | CAUGHT |
| B9 | memo read/write | 41 | `Tests: 1, Assertions: 3, Failures: 1.` | DepartedAuthorAccessTest.php:370 "2 is identical to 1" (scan count) | CAUGHT |
| B10 | memo invalidation (D8) | 42 | `Tests: 1, Assertions: 4, Failures: 1.` | DepartedAuthorAccessTest.php:372 arrays differ (refresh half) | CAUGHT |
| B11 | factory delivery rule | 43 | `Tests: 3, Assertions: 9, Failures: 1.` | "explicit report-handler exception" data set: mock expectation "load ... expected 1 times, actually called 0 times" | red by expectation failure; the script's assertion pattern did not match a mock-matcher failure, so it printed OTHER-FAILURE and I classed it by reading the log |

Aggregate, all non-test module paths at a06e24be with HEAD's tests:

- Unit, log 44: `Tests: 49, Assertions: 161, Failures: 7.` All seven red by assertion or mock expectation: created-before-departure x2, blocked author access, memo, blocked notice, factory report-handler, controls early return. B7 (public-page notice) is not red there either, consistent with the test gap above.
- Kernel, log 45: `Tests: 17, Assertions: 632, Failures: 4.` Bulk predelete (line 125), the after-the-fact safety close (DepartedAuthorDepartureFormsTest.php:146, red by assertion because the `localnodes_platform.close_retained_reading` route does not exist at a06e24be, which is fix (b)), created-before-departure (239), blocked author (251).

## D4: guard mutants in DepartedAuthorAccess (log t3-d4-sweep.log, printed by the script)

```
pristine: rc=0
caught 4 of 4
uncaught/anchor errors: 0 of 4
```

Pristine: `OK (8 tests, 21 assertions)` unit, `OK (11 tests, 452 assertions)` kernel. A mutant counts only if every stage is CAUGHT by a failure block naming the test.

| Mutant | Stage | Log | Result line | Assertion |
|--------|-------|-----|-------------|-----------|
| M1 owner | unit | 52 | `Tests: 1, Assertions: 1, Failures: 1.` | testAnotherMembersPageDoesNotBecomeReadable, DepartedAuthorAccessTest.php:176 |
| M1 owner | kernel | 53 | `Tests: 4, Assertions: 152, Failures: 4.` | testRemovedWriterReadsNobodyElsesWords, HousePrivateContentAccessTest.php:336 |
| M2 created-before-departure | unit | 54 | `Tests: 6, Assertions: 10, Failures: 2.` | DepartedAuthorAccessTest.php:354 |
| M2 | kernel | 55 | `Tests: 1, Assertions: 37, Failures: 1.` | DepartedAuthorReadAccessTest.php:239 |
| M3 read_closed in canRetainView | unit | 56 | `Tests: 1, Assertions: 4, Failures: 1.` | testSafetyClosureIsExplicitAndExcludesOnlyThatHouse, DepartedAuthorAccessTest.php:283 |
| M3 | kernel | 57 | `Tests: 4, Assertions: 156, Failures: 4.` | testSafetyRemovalClosesTheWritersReading, HousePrivateContentAccessTest.php:355 |
| M4 read_closed in departedGroupIds | kernel | 58 | `Tests: 16, Assertions: 626, Failures: 5.` | listing assertions: HousePrivateContentAccessTest.php:357 (4 data sets, "two arrays are identical") and DepartedAuthorReadAccessTest::testSafetyRemovalClosesRetainedReadingAndRejoinRestoresMembership line 202 |

## D7 todos (committed in e1c909f6)

- `2026-11-24-departed-author-two-house-member-line.md` (LOW 5).
- `2026-11-24-social-group-computed-groups-field-resave.md`: the Open Social behaviour behind the HIGH, for a draft upstream issue later (no contrib patch made).
- `2026-11-24-departed-groups-memo-stale-in-long-processes.md`: D8 check. `departedGroups()` is reached on a decision path only through `departedGroupIds()` for the node listing exception. Notice delivery, `canRetainView()`, the departure time and the closed flag read the store directly with no memo, and the closed flag is re-read on every call. A stale memo can under-list a leaver's own page or keep a listing exception for someone who has since rejoined (and can read it as a member). It cannot take a page from a current member or reopen a closed reading, so it is below HIGH.

## Deviations from Plan

1. **[Rule 1 - Bug] Root cause was outside the plan's candidate files.** The plan expected the fix in the `.module`, services, GroupNoticeCleanup or the query subscriber. It was in `NewHouseMentionContext` (a branch-added class reached through the presave hook, which the plan allows). Commit 801ac178.
2. **Task 2 action manager.** I used `plugin.manager.views_bulk_operations_action`, the manager VBO's processor itself uses, not `plugin.manager.action` as the plan's Done line says. It extends the core ActionManager and creates the same plugin.
3. **[Rule 1 - Bug] B7 test gap.** Fixed in 091e4535 (mock node now reports type `node`); red/green shown in logs 46, 47.
4. **Extra test commit 7b3c9357.** The first regression test was in a class without `mentions`; it passed without the fix (log 19). Moved to its own class and re-proved red (22, 23). So "the new test fails without the fix" is true from 7b3c9357, not from 801ac178.
5. **Bisect shortened** (see list of steps not run above).
6. **`mutate-run.sh` verdict rule tightened mid-run** to require the test pattern and the assertion pattern in the same failure block. Logs 06-15 and 19-22 used the earlier looser rule (one OR-ed pattern); I reread the failure blocks of those by hand. Logs 23, 24 and everything from 30 on used the strict rule.
7. **Machine load rule (from the lead, mid-task).** `bin/loadgate.sh` waits while the 1-minute load is above 10 (5-minute rechecks, 30 minutes at most) before each run from log 26 onward. Logs 25 and the earlier runs predate the rule; each gated log header records the load it saw. Most runs found it at or below 10 with no wait; two waited one 5-minute interval (loads 5.72 and 4.82 on the recheck). The 30-minute limit was never reached. One run at a time throughout.

## Known stubs

None.

## Threat flags

None. The new code only reads from a clone; no new endpoint or access path.

## Self-Check: PASSED

- Commits 801ac178, ecb96c0b, 7b3c9357, 091e4535, e1c909f6 are on `departed-author` (`git rev-list --count 177d7bcb..HEAD` = 5).
- Module tree clean (`git status --short -- html` empty); no `restore: DIRTY` in any log; 40 logs carry `restore: clean`.
- Neither `.verification-ledger.json` nor STATE.md is in `git diff --name-only 52ea0d90 HEAD`. This SUMMARY, the logs and the scripts are uncommitted for the lead's docs commit.
