---
phase: 61-join-and-welcome
plan: 03
subsystem: group-seeds
tags: [drupal, group, seed, retry, kernel-test]

requires:
  - phase: 60-meetup-site-set-up
    provides: the welcome seed module localnodes_group_seeds
  - phase: 61-join-and-welcome
    provides: plan 01 and 02 (group_agreements), measured landing for refused group pages
provides:
  - "GroupSeeder::retryGroup(): a failed seed is tried again on a later group save, at most three retries, never in the request that failed"
  - "localnodes_group_seeds_group_update() calling retryGroup()"
  - "WelcomeSeed::welcomeFor(GroupInterface): ?NodeInterface"
  - "the failed-welcome retry todo moved to done"
affects: [61-06, 61-09]

actuals:
  tokens: 4800
  tasks: 2
  commits: 6
plan_head_before: 8a279f230698cf7674e2ef2006bdd440c6c7d0bf
plan_head_after: 0019d22e2227edd09dd33379ca96035a79918cc9

tech-stack:
  added: []
  patterns:
    - "A failure marker in the existing keyvalue store (failed:{gid}:{seed}, a retry count) is the only thing that lets a group save run a seed"
    - "A per-request static set (drupal_static) keeps a retry out of the request that failed"

key-files:
  created: []
  modified:
    - html/modules/custom/localnodes_group_seeds/src/GroupSeeder.php
    - html/modules/custom/localnodes_group_seeds/localnodes_group_seeds.module
    - html/modules/custom/localnodes_group_seeds/src/Seed/WelcomeSeed.php
    - html/modules/custom/localnodes_group_seeds/tests/src/Kernel/WelcomeSeedTest.php
    - .planning/todos/done/2026-11-29-a-welcome-that-failed-at-group-creation-is-not-tried-again.md

key-decisions:
  - "The marker counts retries: 0 is written when the seed first fails, a later save adds one before it runs the seed, and at 3 nothing runs and nothing is logged (three retries after the failure at creation, four log lines in all)"
  - "seedGroup() keeps its behaviour for direct calls (no cap); a direct call that succeeds also clears the marker"
  - "welcomeFor() checks no access; the caller checks view access before showing anything"

requirements-completed: [JOIN-05]

coverage:
  - id: D1
    description: "A welcome that failed at group creation is added by a later group save, once, with one done record; saving again adds nothing"
    requirement: JOIN-05
    verification:
      - kind: integration
        ref: "html/modules/custom/localnodes_group_seeds/tests/src/Kernel/WelcomeSeedTest.php#testLaterGroupSaveAddsTheWelcomeThatFailedAtCreation"
        status: pass
    human_judgment: false
  - id: D2
    description: "At most three retries, one fixed log line per failed try, nothing tried in the failing request, nothing for a group that was never attempted, a deleted welcome stays deleted"
    requirement: JOIN-05
    verification:
      - kind: integration
        ref: "WelcomeSeedTest#testLaterGroupSavesTryThreeTimesAtMost, #testGroupSaveInTheFailingRequestDoesNotTryAgain, #testNeverAttemptedGroupGetsNoWelcomeFromSaving, #testDeletedWelcomeStaysDeletedAfterLaterGroupSaves"
        status: pass
    human_judgment: false
  - id: D3
    description: "welcomeFor() finds the welcome while it is in the group; a new member opens it in an open, a community and a members-only group; a non-member of the members-only group cannot"
    requirement: JOIN-05
    verification:
      - kind: integration
        ref: "WelcomeSeedTest#testWelcomeForFindsTheWelcomeOnlyWhileItIsInTheGroup, #testWelcomeForFindsNothingWhenGroupHasNoWelcome, #testNewMemberCanOpenTheWelcome (3 data sets), #testNonMemberCannotOpenMembersOnlyWelcome"
        status: pass
    human_judgment: false

duration: 25min
completed: 2026-11-29
status: complete
---

# Phase 61 Plan 03: Welcome retry and lookup Summary

**A welcome that failed when its group was made is added again by a later group save, at most three times and never twice, and `WelcomeSeed::welcomeFor()` finds a group's welcome while it is still in the group.**

## Performance

- **Duration:** about 25 min
- **Completed:** 2026-11-29T18:15Z
- **Tasks:** 2
- **Files modified:** 5

## Accomplishments

- `GroupSeeder::seedGroup()` is unchanged for direct calls, and now also writes `failed:{gid}:{seed}` = 0 when a seed fails (if not already set) and adds the group to a per-request set. A success clears the marker.
- `GroupSeeder::retryGroup()` runs only a seed that has a failure marker, no done record and a count under 3; it raises the count, then runs the seed. At 3 nothing runs and nothing is logged. A group already in this request's set is skipped, so a retry never follows a failure in the same request. A group with no marker is never seeded by a save.
- `localnodes_group_seeds_group_update()` calls `retryGroup()`.
- `WelcomeSeed::welcomeFor()` reads the uuid stored under `pending:{gid}:welcome`, loads the node, and returns it only while a `group_node:topic` relationship links it to the group. The diff of `WelcomeSeed.php` adds 23 lines and removes none; the title stays 'Say Hello'.
- The failed-welcome todo is in `.planning/todos/done/` with its closing line.

## Task Commits

1. **Task 1: retry** - `244306619` (test), `2c11d73f2` (feat)
2. **Task 2: welcomeFor and the new-member checks** - `97135cc85` (test), `b66e300cb` (feat)
3. **Todo to done** - the move is part of `97135cc85` (it was staged when that commit was made; the commit message does not mention it), the closing line is `c45da5007` (docs)
4. **Code-style names** - `0019d22e2` (style): four new method names were renamed so phpcs's lowerCamel rule passes

**Plan metadata:** the docs commit that carries this summary follows.

## Test methods added (all in `WelcomeSeedTest`)

Task 1, each starting a retry by saving the group again as a site does:

- `testLaterGroupSaveAddsTheWelcomeThatFailedAtCreation`
- `testLaterGroupSavesTryThreeTimesAtMost`
- `testGroupSaveInTheFailingRequestDoesNotTryAgain`
- `testNeverAttemptedGroupGetsNoWelcomeFromSaving`
- `testDeletedWelcomeStaysDeletedAfterLaterGroupSaves`

Task 2:

- `testWelcomeForFindsTheWelcomeOnlyWhileItIsInTheGroup`
- `testWelcomeForFindsNothingWhenGroupHasNoWelcome`
- `testNewMemberCanOpenTheWelcome` (three data sets: open, community, members-only)
- `testNonMemberCannotOpenMembersOnlyWelcome`

The five older tests the plan names (`testNewGroupGetsOneWelcomeFromItsOwner`, `testSeedingAgainAndResavingAddNothing`, `testDeletedWelcomeIsNotMadeAgain`, `testFailureLeavesTheGroupSavedLogsOnceAndCanBeRetried`, `testSeederRunsEachSeedOncePerGroupAndRetriesFailure`) pass unchanged.

## Verification

Runner: the lane's DDEV runner `ln-meetup-setup`, with the deprecation opt-in. Kernel class, green by its `OK (` line.

- Red first: with the five new Task 1 tests and no code, `Tests: 18, Assertions: 598, Failures: 3` (the failure marker, the retry and the "no retry counted" assertions); the two tests that guard against over-seeding already passed. With the Task 2 tests and no `welcomeFor()`, five errors `Call to undefined method ...welcomeFor()`.
- Task 1 verify command as written, last lines: `OK (18 tests, 619 assertions)`, exit 0.
- Task 2 verify command as written, last lines: `OK (24 tests, 817 assertions)`, exit 0.
- After the rename commit, the class again: `OK (24 tests, 817 assertions)`.
- The two guards were shown to fire by breaking the code and running the one test each: with the per-request check disabled `testGroupSaveInTheFailingRequestDoesNotTryAgain` failed; with the cap disabled `testLaterGroupSavesTryThreeTimesAtMost` failed. Both changes were reverted before the commit.
- `php -l` clean on all three PHP files; `vendor/bin/phpcs --standard=Drupal,DrupalPractice html/modules/custom/localnodes_group_seeds` clean after the rename commit.
- Acceptance greps: `function retryGroup` 1, `failed:` 1, `localnodes_group_seeds_failed` 2, `function welcomeFor` 1, `function localnodes_group_seeds_group_update` 1. `git status --porcelain .planning/todos` showed the rename into done.
- Word scan of added lines in code and tests (no names, no ruling, phase or plan ids): clean. The one hit was the todo file's own closing line, which names the phase and sits under `.planning/` (exempt, and the plan asks for it).
- `git diff --name-only 8a279f230..HEAD` lists only the module's three source files, its test, and the todo.

## Decisions Made

- The marker counts retries from 0, so the three retries come after the failure at creation, as the plan words it: four failed log lines at most.
- The per-request set holds the group id (not the seed), so the first retried seed blocks further retries of that group in the same request while the seeds of one `retryGroup()` call all run.
- `drupal_static('localnodes_group_seeds_failed')` is used directly in the seeder (the plan's choice); tests reset it with `drupal_static_reset()` between simulated requests.

## Deviations from Plan

**1. [Rule 3 - Blocking] phpcs rejected four new method names**
- **Found during:** after Task 2, a lint run over the module
- **Issue:** names with a lone capital `A` before a word (`...InANewRequest`) fail the lowerCamel rule.
- **Fix:** renamed to `saveGroupInNewRequest`, `testNeverAttemptedGroupGetsNoWelcomeFromSaving`, `testWelcomeForFindsNothingWhenGroupHasNoWelcome`, `testNonMemberCannotOpenMembersOnlyWelcome`; commit `0019d22e2`.

**2. [Process slip] the todo move was committed inside a test commit**
- **Found during:** after the third commit of Task 2
- **Issue:** the `git mv` was staged before the commits, so commit `97135cc85` carries the rename (0 lines changed) beside the test file. Its message does not say so.
- **Fix:** none needed for content; the closing line was committed separately in `c45da5007` and its message says where the move landed. History was not rewritten.

**Total deviations:** 1 auto-fixed, 1 process slip. **Impact on plan:** none on behaviour.

## Issues Encountered

None beyond the above. The class takes about one to three minutes per run on the shared runner.

## Known Stubs

None.

## Threat Flags

None. T-61-06 is mitigated as planned (marker needed, three tries, none in the failing request, one fixed line per failed try with no content, counted by the tests). T-61-07 is mitigated as planned: `welcomeFor()` grants nothing, and `testNonMemberCannotOpenMembersOnlyWelcome` proves a non-member and a visitor cannot open a members-only welcome. No package was installed.

## User Setup Required

None.

## Next Phase Readiness

- Plan 06's accepted panel can call `\Drupal::service('localnodes_group_seeds.welcome')->welcomeFor($group)` and must check `access('view', $account)` before linking to it.
- The members-only check was made on node access in a Kernel test; the signed-in page walk of the welcome as a new member is the later plans' running-site leg.

## Self-Check: PASSED

- Modified files exist: `GroupSeeder.php`, `localnodes_group_seeds.module`, `WelcomeSeed.php`, `WelcomeSeedTest.php`, and the done todo found on disk; the pending todo is gone.
- Commits `244306619`, `2c11d73f2`, `97135cc85`, `b66e300cb`, `c45da5007` and `0019d22e2` are ancestors of HEAD.

---
*Phase: 61-join-and-welcome*
*Completed: 2026-11-29*
