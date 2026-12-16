---
phase: 61-join-and-welcome
plan: 02
subsystem: group-agreements
tags: [drupal, content-entity, storage-schema, access-handler, kernel-test, local-task]

requires:
  - phase: 61-join-and-welcome
    provides: "plan 01's group_agreements entities, repository, scope service, routes and install hook"
provides:
  - "unique keys on (gid, name) of the rules table and on (rules, uid) of the acceptance table"
  - "a saved revision or acceptance throws when saved changed"
  - "entity access handlers: view follows GroupRulesScope::canRead() (an acceptance: its own member only); create, update and delete refused to everyone"
  - "accept() returns the stored row when it loses a race; publish() reports a lost name race as an invalid publish"
  - "the Rules tab on the group's page"
  - "group_agreements named in the install allow-list test and the meetup recipe site test"
affects: [61-03, 61-04, 61-05, 61-06, 61-07, 61-08, 61-09, 61-10, 61-11]

actuals:
  tokens: 10500
  tasks: 3
  commits: 4
plan_head_before: 6d700313a4c7febe78b89877f19d40ab1c268ec4
plan_head_after: f35d92da06c84657ec8e737db79c2fb27b198a93

tech-stack:
  added: []
  patterns:
    - "Unique keys added in a SqlContentEntityStorageSchema::getEntitySchema() override, guarded with ?? []"
    - "Immutable record: preSave() compares the recorded base fields with the unchanged copy and throws a LogicException"
    - "Entity access handler that asks the module's own scope service only (no administer shortcut, no account 1 exception)"
    - "A competing save simulated by a clock whose read runs the competing save, to reach the race catch"

key-files:
  created:
    - html/modules/custom/group_agreements/src/Entity/GroupRulesStorageSchema.php
    - html/modules/custom/group_agreements/src/Entity/RulesAcceptanceStorageSchema.php
    - html/modules/custom/group_agreements/src/Access/GroupRulesAccessControlHandler.php
    - html/modules/custom/group_agreements/src/Access/RulesAcceptanceAccessControlHandler.php
    - html/modules/custom/group_agreements/tests/src/Kernel/RulesRevisionTest.php
    - html/modules/custom/group_agreements/group_agreements.links.task.yml
  modified:
    - html/modules/custom/group_agreements/src/Entity/GroupRules.php
    - html/modules/custom/group_agreements/src/Entity/RulesAcceptance.php
    - html/modules/custom/group_agreements/src/RulesRepository.php
    - html/modules/custom/group_agreements/tests/src/Functional/AcceptRulesFlowTest.php
    - html/modules/custom/localnodes_platform/tests/src/Functional/AdministratorAllowListInstallTest.php
    - html/modules/custom/localnodes_platform/tests/src/Functional/MeetupRecipeSiteTest.php

key-decisions:
  - "The table, not only the code, refuses a taken revision name in a group and a second acceptance of one revision by one member"
  - "Both access handlers ask GroupRulesScope only: no administer-group shortcut and no exception for account 1 or any site role"
  - "publish() turns a lost name race into the same InvalidArgumentException the publish form already catches, so the page shows its plain error instead of a storage exception"

requirements-completed: [JOIN-03]

coverage:
  - id: D1
    description: "A revision name is unique within a group and a member has one acceptance per revision, enforced by the tables and by accept() returning the stored row after a lost race"
    requirement: JOIN-03
    verification:
      - kind: integration
        ref: "html/modules/custom/group_agreements/tests/src/Kernel/RulesRevisionTest.php#testRevisionNameIsUniqueWithinOneGroupOnly"
        status: pass
      - kind: integration
        ref: "html/modules/custom/group_agreements/tests/src/Kernel/RulesRevisionTest.php#testOneMemberNeverHasTwoAcceptancesOfOneRevision"
        status: pass
      - kind: integration
        ref: "html/modules/custom/group_agreements/tests/src/Kernel/RulesRevisionTest.php#testLosingTheAcceptanceRaceReturnsTheStoredRow"
        status: pass
    human_judgment: false
  - id: D2
    description: "A saved revision or acceptance cannot be changed, and update and delete are refused to everyone"
    requirement: JOIN-03
    verification:
      - kind: integration
        ref: "html/modules/custom/group_agreements/tests/src/Kernel/RulesRevisionTest.php#testSavedRevisionCannotBeChanged"
        status: pass
      - kind: integration
        ref: "html/modules/custom/group_agreements/tests/src/Kernel/RulesRevisionTest.php#testSavedAcceptanceCannotBeChanged"
        status: pass
      - kind: integration
        ref: "html/modules/custom/group_agreements/tests/src/Kernel/RulesRevisionTest.php#testNobodyUpdatesOrDeletesARecord"
        status: pass
    human_judgment: false
  - id: D3
    description: "Viewing a revision follows who may read the group's rules; a member views only their own acceptance; nobody creates a record through entity access; no site permission and only the organiser role holds the two group permissions"
    requirement: JOIN-03
    verification:
      - kind: integration
        ref: "html/modules/custom/group_agreements/tests/src/Kernel/RulesRevisionTest.php#testViewOfARevisionFollowsReadAccess"
        status: pass
      - kind: integration
        ref: "html/modules/custom/group_agreements/tests/src/Kernel/RulesRevisionTest.php#testAMemberViewsOnlyTheirOwnAcceptance"
        status: pass
      - kind: integration
        ref: "html/modules/custom/group_agreements/tests/src/Kernel/RulesRevisionTest.php#testNobodyCreatesARecordThroughEntityAccess"
        status: pass
      - kind: integration
        ref: "html/modules/custom/group_agreements/tests/src/Kernel/RulesRevisionTest.php#testTheModuleAddsNoSitePermission"
        status: pass
      - kind: integration
        ref: "html/modules/custom/group_agreements/tests/src/Kernel/RulesRevisionTest.php#testOnlyTheOrganiserRoleHoldsTheGroupPermissions"
        status: pass
    human_judgment: false
  - id: D4
    description: "A member finds a Rules tab on the group's page and it opens the rules page"
    requirement: JOIN-03
    verification:
      - kind: e2e
        ref: "html/modules/custom/group_agreements/tests/src/Functional/AcceptRulesFlowTest.php#testMemberFindsTheRulesTabOnTheGroupPage"
        status: pass
    human_judgment: false
  - id: D5
    description: "The install allow-list test and the meetup recipe site test name group_agreements and still pass"
    requirement: JOIN-03
    verification:
      - kind: e2e
        ref: "scripts/run-phpunit.sh --filter 'AdministratorAllowListInstallTest|MeetupRecipeSiteTest' html/modules/custom/localnodes_platform"
        status: pass
    human_judgment: false

duration: 56min
completed: 2026-11-29
status: complete
---

# Phase 61 Plan 02: Group rules record guarantees Summary

**The rules tables refuse a repeated revision name in a group and a second acceptance of one revision by one member, saved records never change, entity access follows who may read the group's rules, and the group's page carries a Rules tab.**

## Performance

- **Duration:** about 56 min
- **Started:** 2026-11-29T17:02:22Z
- **Completed:** 2026-11-29T17:59Z
- **Tasks:** 3
- **Files modified:** 12 (6 created, 6 modified)

## Accomplishments

- Two storage schema classes add the unique keys `group_agreements_rules__gid_name` on (`gid`, `name`) and `group_agreements_acceptance__rules_uid` on (`rules`, `uid`); the entity annotations name them with the `storage_schema` handler key.
- Both entities override `preSave()`: for a saved record every recorded base field (revision: `gid`, `name`, `body`, `agreement_note`, `change_summary`, `uid`, `created`; acceptance: `gid`, `uid`, `rules`, `created`) is compared with the unchanged copy and any difference throws a `LogicException`.
- Two access handlers (`GroupRulesAccessControlHandler`, `RulesAcceptanceAccessControlHandler`): view of a revision is `GroupRulesScope::canRead()` on its group; view of an acceptance is its own member while `canRead()` holds; update, delete and create are forbidden to everyone. Each result carries the `user` cache context and the group as a cacheable dependency. No `admin_permission`, no `administer group`, no exception for account 1 or a site role.
- `RulesRepository::accept()` catches an integrity failure from the unique key and returns the stored row; any other exception goes on up. `publish()` keeps its own taken-name refusal and now also reports a lost name race as an `InvalidArgumentException`.
- The group's page gets a `Rules` tab (weight 52, between Topics at 50 and Import at 55).
- `'group_agreements'` is named in `AdministratorAllowListInstallTest` and `MeetupRecipeSiteTest`, one commit each; the allow-list test still finds every permission classified with the module on.

## Task Commits

1. **Task 1: unique keys, records that never change, access handlers** - `6b85d311e` (feat)
2. **Task 2: the Rules tab** - `d21c56379` (feat)
3. **Task 3a: allow-list test names the module** - `be42647a1` (test)
4. **Task 3b: meetup recipe site test names the module** - `f35d92da0` (test)

**Plan metadata:** the docs commit that carries this summary follows.

The tab commit is `d21c56379`; the two test-list commits are `be42647a1` (allow-list test) and `f35d92da0` (recipe site test). `git log --format=%s -2 -- html/modules/custom/localnodes_platform/tests/src/Functional` shows those two, one per file.

The Task 1 and Task 2 commits each carry the failing-first test and the implementation together, as plan 01 did.

## New test methods

`RulesRevisionTest` (Kernel, `@group group_agreements`, 14 methods):

- `testLaterPublishedRevisionIsCurrent`
- `testRevisionNameIsUniqueWithinOneGroupOnly`
- `testLosingTheNameRaceIsRefusedAsAnInvalidPublish`
- `testOneMemberNeverHasTwoAcceptancesOfOneRevision`
- `testLosingTheAcceptanceRaceReturnsTheStoredRow`
- `testNothingIsSavedForALaterRevisionOrANonMember`
- `testSavedRevisionCannotBeChanged`
- `testSavedAcceptanceCannotBeChanged`
- `testNobodyUpdatesOrDeletesARecord`
- `testViewOfARevisionFollowsReadAccess`
- `testAMemberViewsOnlyTheirOwnAcceptance`
- `testNobodyCreatesARecordThroughEntityAccess`
- `testTheModuleAddsNoSitePermission`
- `testOnlyTheOrganiserRoleHoldsTheGroupPermissions`

`AcceptRulesFlowTest` (Functional): `testMemberFindsTheRulesTabOnTheGroupPage` (new).

## Verification

Runner: the lane's DDEV runner `ln-meetup-setup`. Kernel run: exit 0 with an `OK (` line. Functional runs: green by an `OK (` line with no `FAILURES!` or `ERRORS!` line (not by exit code).

Red first, before any implementation:

- Kernel: `Tests: 14, Assertions: 553, Failures: 8` (the unique-key, immutability and access cases; the six that pass already were the permission and current-revision cases that plan 01 satisfied).
- Functional: `Tests: 3, Assertions: 94, Errors: 1` (`ElementNotFoundException`: the Rules tab link was absent).

Last lines of each run on the committed code:

```
Task 1, RulesRevisionTest (Kernel, exit 0):
OK (14 tests, 603 assertions)
Task 1, AcceptRulesFlowTest (Functional, tracer, after Task 1):
OK (2 tests, 78 assertions)
Task 2, AcceptRulesFlowTest (Functional, with the tab test):
OK (3 tests, 97 assertions)
Task 3, RecipeFilesTest|StaysOffTest (Unit, exit 0):
OK (6 tests, 48 assertions)
Task 3, AdministratorAllowListInstallTest|MeetupRecipeSiteTest (Functional):
OK (12 tests, 305 assertions)
verify exit 0
```

Guard check: the race catch in `accept()` was neutered for one run (`if (TRUE)` in place of the stored-row test); `testLosingTheAcceptanceRaceReturnsTheStoredRow` then errored on the table's refusal, and the file was restored from the saved copy before the commit. So the test reaches the catch.

Acceptance criteria, each run:

- `unique keys` in both schema classes: 1 and 1, PASS
- `LogicException` in both entities: 1 and 1, PASS
- `admin_permission` in both entities: 0 and 0, PASS
- `administer group` in both handlers: 0 and 0, PASS
- `group_agreements.permissions.yml` absent: PASS
- `storage_schema` in both entities: 1 and 1, PASS
- tab file: `base_route: entity.group.canonical` 1, `weight: 52` 1, `title: 'Rules'` 1, `yaml-lint` OK, PASS
- `'group_agreements'` once in each of the two test files: 1 and 1, PASS
- `git diff --name-only 53c0b1bc5dbca9a60bf72e993e406d1aa8cae7ad..HEAD` over the web3 module, `patches`, `composer.json`, `composer.lock`: prints nothing, PASS
- word scan of every line added since `6d700313a` (no names, no ruling, phase or plan ids): clean

## Decisions Made

- The handlers check access for `view` and `view label` only; every other operation is forbidden outright, so a later module's allowing answer cannot open update or delete (a forbidden answer wins when answers are combined).
- The test builds its groups with the organiser as owner, not the fixture owner, so account 1 is not a member of any of them; the test asserts that before the "account 1 is refused" checks.

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 2 - Missing critical functionality] A lost name race surfaced as a storage exception on the publish page**
- **Found during:** Task 1 (reading `PublishRulesForm`, which catches only `InvalidArgumentException`)
- **Issue:** With the table's key in place, a publish that loses a race on a revision name would throw an `EntityStorageException` past the form's error handling and show an error page.
- **Fix:** `RulesRepository::publish()` catches an `EntityStorageException` whose cause is an integrity violation and rethrows it as the `InvalidArgumentException` the form already shows as its plain error. Covered by `testLosingTheNameRaceIsRefusedAsAnInvalidPublish`, which publishes the competing row from inside the repository's clock read.
- **Files modified:** `html/modules/custom/group_agreements/src/RulesRepository.php`
- **Committed in:** `6b85d311e`

### Behaviour that differs from the plan's wording (not a failure)

The plan says a changed save "throws a LogicException". `SqlContentEntityStorage::save()` wraps whatever a save throws in an `EntityStorageException`, so the `LogicException` arrives as its cause. The test follows the cause chain to the `LogicException` and fails if there is none; it does not accept any exception. The table-refusal tests likewise assert the `EntityStorageException`'s cause is an `IntegrityConstraintViolationException`.

**Total deviations:** 1 auto-fixed (Rule 2). **Impact on plan:** one extra catch in a file the plan already changes; no scope beyond the record's race handling.

## Issues Encountered

- The plan's own race case (a direct clash saved before `accept()` runs) returns from `accept()`'s existence check and never reaches the save's catch. A second case was added that runs the competing save between the check and the save, and the neutering run above shows it fires the catch.
- The combined Task 3 verify command passed the 10-minute foreground limit and finished in the background; its output is quoted above.

## Known Stubs

None.

## Threat Flags

None beyond the plan's register. T-61-03 (change after saving), T-61-29 (duplicates) and T-61-30 (entity access on an acceptance) are mitigated as the plan says and covered by the Kernel class.

## User Setup Required

None.

## Next Phase Readiness

- Plans 03 and 04 can rely on the unique keys, the immutable records and the two handlers. Plan 04 adds the organiser's read of the acceptance list through `listAccess()`, as the handler's own comment says; the acceptance handler's `view` is the member's own only.
- The unique keys reach a site by a fresh install only: no update hook was written (project rule), and the tests install fresh. The existing-site leg of the walk has no `group_agreements` tables, since recipes apply on a fresh install only.
- The plan's requirement `JOIN-03` is also declared by later plans in this phase, so it is not marked complete yet.

## Self-Check: PASSED

- Created files exist: both schema classes, both handlers, `RulesRevisionTest.php`, `group_agreements.links.task.yml`.
- Commits `6b85d311e`, `d21c56379`, `be42647a1` and `f35d92da0` are ancestors of HEAD.

---
*Phase: 61-join-and-welcome*
*Completed: 2026-11-29*
