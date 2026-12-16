---
phase: 61-join-and-welcome
plan: 12
subsystem: ui
tags: [drupal, group-agreements, local-tasks, block-access, page-title, gap-closure]

requires:
  - phase: 61-join-and-welcome
    provides: "The rules page, publish form and acceptance list (plans 01 to 06), the walk cut and its look check (plans 07 and 09)"
provides:
  - "The publish page and the acceptance list show the group's own tab strip with Rules active"
  - "Each of the module's three pages prints its own heading at the top of the main column; the stock title block stays off the module's routes only"
  - "RulesPagesFrameTest, and seven heading lines in the two walk pages files"
affects: [61-13, 61-17, 61-18, 61-19]

actuals:
  tokens: 3040
  tasks: 2
  commits: 2

tech-stack:
  added: []
  patterns:
    - "hook_menu_local_tasks_alter copies the tab set core builds for one route onto sibling routes, with its cacheability"
    - "hook_block_access keeps one stock block off a module's own routes, with the route.name cache context"
    - "page_title render element printed inside a page's own content"

key-files:
  created:
    - html/modules/custom/group_agreements/tests/src/Functional/RulesPagesFrameTest.php
  modified:
    - html/modules/custom/group_agreements/group_agreements.module
    - html/modules/custom/group_agreements/src/Form/PublishRulesForm.php
    - html/modules/custom/group_agreements/src/Controller/RulesPageController.php
    - html/modules/custom/group_agreements/src/Controller/AcceptanceListController.php
    - tests/walk/cuts/join-and-welcome.pages
    - tests/walk/cuts/join-and-welcome-after-module.pages

key-decisions:
  - "Strip: no new tab and no parent_id; the alter copies the rules route's own level-0 tabs, so the group's strip shows one active Rules tab and no second row"
  - "Heading: the stock title block is forbidden by access on group_agreements.* routes (route.name context); every other route, error pages included, keeps it"
  - "Task 1 forbade the title block on the publish route only, and Task 2 widened it to the module's routes, so each commit leaves the earlier tests green"

patterns-established:
  - "A page's own heading is a page_title element at the top of its build, after any page-owned message line"

requirements-completed: [JOIN-03]

duration: 55min
completed: 2026-11-29
status: complete
plan_head_before: 39f9f2a6cef7dde1812acf095fbdbafc035ae743
plan_head_after: 6e52b6ed4157b691e98545488e42dea163c05a99
commits: 2

coverage:
  - id: D1
    description: "The publish page and the acceptance list show the group's tab strip, one active tab 'Rules' leading to /group/{id}/rules"
    requirement: JOIN-03
    verification:
      - kind: integration
        ref: "html/modules/custom/group_agreements/tests/src/Functional/RulesPagesFrameTest.php#testPublishPageHasTheGroupFrame, #testAcceptanceListHasTheGroupFrame"
        status: pass
    human_judgment: false
  - id: D2
    description: "Each of the three pages shows its heading once in the main column (region--content), none in the stock title region; the earlier-acceptance line sits above the rules heading; other pages keep the stock title"
    requirement: JOIN-03
    verification:
      - kind: integration
        ref: "html/modules/custom/group_agreements/tests/src/Functional/RulesPagesFrameTest.php#testRulesPageHeadingSitsUnderItsOwnLine, #testOtherPagesKeepTheStockTitle"
        status: pass
    human_judgment: false
  - id: D3
    description: "That the heading is visible at 1280 and 390 (the Functional test reads markup, not the layout)"
    verification: []
    human_judgment: true
    rationale: "Layout is read by the walk (plan 18) and a look at the pictures; this plan only adds the walk's heading lines, it did not run the walk"
---

# Phase 61 Plan 12: The rules pages' strip and headings Summary

**The publish page and acceptance list now show the group's tab strip with Rules active (core's own tab set copied by a local-tasks alter), and all three rules pages print their own `page_title` heading in the main column while the stock title block is kept off the module's routes by `hook_block_access`.**

## Performance

- **Duration:** about 55 min, most of it waiting on Functional runs (a class takes 2 to 6 min)
- **Completed:** 2026-11-29
- **Tasks:** 2 (tracer then auto, both TDD)
- **Files modified:** 7 (one new)

## Accomplishments

- UAT test 1: `group_agreements_menu_local_tasks_alter()` sets level-0 tabs on `group_agreements.publish` and `group_agreements.acceptances` from `getLocalTasks('group_agreements.rules', 0)` and merges that result's cacheability. The Rules tab comes back active, its link is `/group/{id}/rules`, and there is no second row.
- UAT test 2: the publish form, the rules page and the list each start (after the rules page's own earlier-acceptance line) with a `page_title` element. `group_agreements_block_access()` forbids `social_page_title_block` on `group_agreements.*` routes with the `route.name` cache context, so the heading sits once in `region--content` and the stock title region prints none on those pages.
- Walk: `expect field .region--content h1:text-is("..."):visible` lines under the member and organiser rules pages, the publish page and the list in the fresh-kind file (4), and under the three `admin-runs` pages in the after-module file (3). Plan 18 runs them.

## Task Commits

1. **Task 1: the publish page's strip and heading (tracer)** - `374d58b38` (feat)
2. **Task 2: the list and the rules page, widened block access, walk lines** - `6e52b6ed4` (feat)

**Plan metadata:** the docs commit that carries this file and ROADMAP.md.

## Red runs (before the changes)

- Task 1, `RulesPagesFrameTest` at HEAD: `testPublishPageHasTheGroupFrame` failed at the first strip assertion: "Failed asserting that null is not null." (no `#block-socialblue-local-tasks` on the page). `Tests: 1, Assertions: 16, Failures: 1.`
- Task 2, after adding three methods and before the controller changes: `testAcceptanceListHasTheGroupFrame` and `testRulesPageHeadingSitsUnderItsOwnLine` failed with `One "Rules Acceptance" heading sits in the main column.` / `One "Group Rules" heading sits in the main column.` "Failed asserting that actual size 0 matches expected size 1." `Tests: 4, Assertions: 79, Failures: 2.` (the strip already showed for the list, as Task 1's alter covers it; the 404 control passed).
- Between the two tasks a trial run with the block access widened to every module route already, and no heading on the list yet, failed `PublishRulesTest::testOrganiserReadsTheListAndNobodyElseDoes` (no `h1` "Rules Acceptance"). This is why Task 1 limits the access hook to the publish route and Task 2 widens it.

## Test runs after the changes (Functional; green = an `OK (` line and no `FAILURES!`/`ERRORS!`)

Runner: the lane's `ln-meetup-setup` DDEV runner, one class per run, `PHPUNIT_IGNORE_CONTRIB_DEPRECATIONS=1`.

- Task 1, `RulesPagesFrameTest|PublishRulesTest|HiddenGroupRulesTest`: `OK (8 tests, 282 assertions)`
- Task 2 (each class on its own run, the combined 5-class run exceeded the shell's time limit and was stopped):
  - `RulesPagesFrameTest`: `OK (4 tests, 100 assertions)`
  - `PublishRulesTest`: `OK (5 tests, 189 assertions)`
  - `AcceptRulesFlowTest`: `OK (3 tests, 97 assertions)`
  - `ChangedRulesPromptTest`: `OK (5 tests, 99 assertions)`
  - `HiddenGroupRulesTest`: `OK (2 tests, 70 assertions)`

## Files Created/Modified

- `html/modules/custom/group_agreements/group_agreements.module` - the tab alter and the block access hook.
- `html/modules/custom/group_agreements/src/Form/PublishRulesForm.php` - `heading` element first.
- `html/modules/custom/group_agreements/src/Controller/RulesPageController.php` - `heading` first with no rules; with rules after the earlier-acceptance `state` element and before the organiser's buttons.
- `html/modules/custom/group_agreements/src/Controller/AcceptanceListController.php` - `heading` before `intro`.
- `html/modules/custom/group_agreements/tests/src/Functional/RulesPagesFrameTest.php` - four tests (publish, list, rules page ordering and no-rules case, 404 control for the stock title).
- `tests/walk/cuts/join-and-welcome.pages`, `join-and-welcome-after-module.pages` - heading lines and a header comment; insertions only.

## Decisions Made

- Followed the plan's route (journey lead approved): `hook_block_access` on the module's own routes, nothing in the stock block config, no stock file touched. The stock-only gap is none: nothing here needed a change to core, Open Social or contrib.
- The block access hook ignores any operation other than `view` and any block that is not `social_page_title_block`, and returns neutral with no cache context for those, as planned.

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 1 - Ordering] Block access limited to the publish route in Task 1, widened in Task 2**
- **Found during:** Task 1
- **Issue:** The plan has the hook forbid the title block on every `group_agreements.` route in Task 1, but the list prints its heading only in Task 2, so with the plan's code `PublishRulesTest::testOrganiserReadsTheListAndNobodyElseDoes` (named in Task 1's verify) failed with the list's `h1` missing.
- **Fix:** Task 1's hook tests `$route_name === 'group_agreements.publish'`; Task 2 changes it to `str_starts_with($route_name, 'group_agreements.')`, the plan's final form.
- **Files modified:** `html/modules/custom/group_agreements/group_agreements.module`
- **Verification:** the Task 1 run above (8 tests green) and the Task 2 runs.
- **Committed in:** `374d58b38` and `6e52b6ed4`.

**Total deviations:** 1 (ordering only). **Impact:** none on the end state; every commit leaves the named tests green. Task 2's commit also lists `group_agreements.module` and the test class beyond the plan's Task 2 `<files>`, for the same reason.

## Issues Encountered

- A first five-class Functional run in one command exceeded the 30-minute background limit and was stopped; its partial output (12 dots, no failure) is not counted. The classes were then run one by one, as listed above.

## Not done here

- The walk itself (both widths, fresh-kind and existing-site legs) was not run; plan 18 does it. The Functional tests read markup; the 1280 and 390 look of the heading above the side column is for the walk's pictures.
- `61-UAT.md` is not edited (plan 19 does that).
- STATE.md and state.json were not touched (lane rule for concurrent phases); ROADMAP.md was updated with `roadmap update-plan-progress` only. Stop point: plan 61-12 complete.

## Threat Flags

None. The two hooks are the ones in the plan's register: T-61-31 (the title plugin's result carries `route.name`; the 404 control test shows the stock title elsewhere) and T-61-32 (tabs come from core's builder, which checks each tab's access for the viewer).

## Self-Check: PASSED

- Files exist: the module, form, both controllers, `RulesPagesFrameTest.php` and both pages files (checked below).
- Commits `374d58b38` and `6e52b6ed4` are on the branch; `commits: 2` is the measured count from the recorded base.
- Added lines in code, tests and walk files carry no planning ids or ruling words (scan of the task diffs printed 0).
