---
phase: 60-meetup-site-set-up
plan: 03
subsystem: group-content
tags: [drupal, group, open-social, hook_group_insert, service_collector, kernel-test]

requires:
  - phase: 60-meetup-site-set-up
    provides: probe verdict (reading 6, a uid-0 topic page opens for a member) and the lane's PHPUnit runner
provides:
  - module localnodes_group_seeds with a tagged seed list that runs once per new group
  - the welcome seed (one published topic, first in the group, group-only in members-only groups)
  - WelcomeSeedTest (13 Kernel tests)
affects: [60-05 meetup recipe (names the module), Phase 65 (adds seeds by tagging a service)]

plan_head_before: f84810237916abd63dee2ea837438bd587965bd5
plan_head_after: 1b22bbda5e3ba4feb3e675f8a9ce761d0b387f1a

actuals:
  tokens: 7600
  tasks: 2
  commits: 3

tech-stack:
  added: []
  patterns:
    - "service_collector tag localnodes_group_seed with call addSeed"
    - "done record per group and seed id in keyvalue collection localnodes_group_seeds"
    - "pending UUID noted before a node save and found again on retry"

key-files:
  created:
    - html/modules/custom/localnodes_group_seeds/localnodes_group_seeds.info.yml
    - html/modules/custom/localnodes_group_seeds/localnodes_group_seeds.services.yml
    - html/modules/custom/localnodes_group_seeds/localnodes_group_seeds.module
    - html/modules/custom/localnodes_group_seeds/src/GroupSeedInterface.php
    - html/modules/custom/localnodes_group_seeds/src/GroupSeeder.php
    - html/modules/custom/localnodes_group_seeds/src/Seed/WelcomeSeed.php
    - html/modules/custom/localnodes_group_seeds/tests/src/Kernel/WelcomeSeedTest.php
  modified: []

key-decisions:
  - "A visibility the stock rule cannot choose (empty answer, or one not among the allowed options) becomes group, so the welcome fails closed"
  - "A retry that finds the saved welcome by its pending UUID still checks and adds the group relationship"
  - "The topic type is resolved before anything is written, so the no-terms failure leaves no pending note"

requirements-completed: [SETUP-02]

coverage:
  - id: D1
    description: "A new flexible group gets exactly one published topic titled Say Hello as its first topic, authored by the group owner (account 0 when the owner is account 1), and the owner can edit it"
    requirement: SETUP-02
    verification:
      - kind: integration
        ref: "html/modules/custom/localnodes_group_seeds/tests/src/Kernel/WelcomeSeedTest.php#testNewGroupGetsOneWelcomeFromItsOwner, testWelcomeIsTheFirstTopic, testGroupOwnedByTheSiteOwnerGetsAnAuthorlessWelcome"
        status: pass
    human_judgment: false
  - id: D2
    description: "A second call, a re-save or a deleted welcome adds nothing; two groups each get their own"
    requirement: SETUP-02
    verification:
      - kind: integration
        ref: "WelcomeSeedTest#testSeedingAgainAndResavingAddNothing, testTwoGroupsEachGetTheirOwnWelcome, testDeletedWelcomeIsNotMadeAgain, testSeederRunsEachSeedOncePerGroupAndRetriesFailure"
        status: pass
    human_judgment: false
  - id: D3
    description: "A members-only group, or a group allowing no visibility option, keeps its welcome inside the group; a signed-in non-member cannot view it"
    requirement: SETUP-02
    verification:
      - kind: integration
        ref: "WelcomeSeedTest#testMembersOnlyGroupWelcomeIsVisibleToMembersOnly, testMembersOnlyGroupThatAllowsOpenOptionsStillKeepsItsWelcomeInside, testGroupWithNoAllowedVisibilityKeepsItsWelcomeInside, testPublicGroupWelcomeFollowsTheStockVisibilityRule"
        status: pass
    human_judgment: false
  - id: D4
    description: "A seed failure leaves the group saved, writes one fixed log line and no done record, and a later call adds the welcome"
    requirement: SETUP-02
    verification:
      - kind: integration
        ref: "WelcomeSeedTest#testFailureLeavesTheGroupSavedLogsOnceAndCanBeRetried"
        status: pass
    human_judgment: false
  - id: D5
    description: "The welcome's wording is plain, Title Case title and sentence case body, with no banned word"
    requirement: SETUP-02
    verification:
      - kind: unit
        ref: "WelcomeSeedTest#testWelcomeWordsArePlainAndFreeOfBannedWords"
        status: pass
    human_judgment: true
    rationale: "The test rules out banned words and markup; whether the sentence reads warmly to an ordinary neighbour is a human reading"

duration: 30min
completed: 2026-11-29
status: complete
---

# Phase 60 Plan 03: Group welcome seed Summary

**New module `localnodes_group_seeds`: `hook_group_insert` runs a tagged seed list once per new group, and the welcome seed adds one published "Say Hello" topic as the group's first, credited only to a real group owner and kept inside members-only groups.**

## Performance

- **Duration:** about 30 min
- **Completed:** 2026-11-29
- **Tasks:** 2
- **Files:** 7 created, 0 modified

## Accomplishments

- Seed list: `GroupSeeder` collects services tagged `localnodes_group_seed`, runs each once per group, writes `done:<gid>:<seed id>` in keyvalue collection `localnodes_group_seeds`, and catches every `\Throwable` with one fixed log line (`A seed (@seed) could not be added to group @gid.`; no exception message) and no done record. The hook runs on insert only.
- Welcome seed: topic `Say Hello`, body `Welcome to the group. Reply here to say hello and, if you like, tell us what brought you.` (plain_text). Author is the group owner when that account loads, is not anonymous and is not account 1, else account 0. Visibility is `group` for a members-only group or when no option is allowed, else the stock `calculateVisibility()` answer from the site default. Topic type is the term named News, else the lowest id.
- `WelcomeSeedTest`: 13 tests, 438 assertions, green.

## Task Commits

1. **Task 1: seed module and seed list** - `7ca26fd01` (feat)
2. **Task 2 RED: failing welcome seed test** - `1ed788d80` (test)
3. **Task 2 GREEN: welcome seed** - `1b22bbda5` (feat)

**Plan metadata:** the docs commit that follows this file. `commits: 3` is measured from the ledger (`f84810237..1b22bbda5`).

## Evidence

**Runner line (exit 0):** `PHPUNIT_IGNORE_CONTRIB_DEPRECATIONS=1 DDEV_NETWORK=ddev-ln-meetup-setup_default DDEV_WEB_CONTAINER=ddev-ln-meetup-setup-web DDEV_WEBSERVER_IMAGE=ddev/ddev-webserver:v1.25.5-ln-meetup-setup-built scripts/run-phpunit.sh --filter WelcomeSeedTest html/modules/custom/localnodes_group_seeds` printed `OK (13 tests, 438 assertions)`, rc 0. `phpcs --standard=Drupal,DrupalPractice` on the module is clean. Acceptance greps: 1 / 1 / 1 for Task 1, 1 / 1 / 13 for Task 2.

**RED.** The commit at `1ed788d80` fails because the welcome class is not there: the container will not build (`Service 'localnodes_group_seeds.welcome' for consumer 'localnodes_group_seeds.seeder' does not implement ...GroupSeedInterface`), 13 errors. That is the failure the plan names, but it is a build failure and not an assertion, so I also ran the same test against a throwaway no-op `WelcomeSeed` (never committed, deleted): 12 of 13 tests failed on the planned behaviour (`Failed asserting that actual size 0 matches expected size 1.` for the welcome count; `Failed asserting that true is false.` for the done marker). The 13th is the seeder retry test, which uses its own stub seeds and tests Task 1. Semantic assessment: RED is valid for the behaviour once the class exists.

**Planted violations (each on the committed file, restored from a saved copy; `git status` clean afterwards, `cmp` with the saved copies equal):**

- (a) Added "Earn points." to `WelcomeSeed::BODY` -> `testWelcomeWordsArePlainAndFreeOfBannedWords`: `The body holds no banned word. Failed asserting that 'points' is null.` Tests: 13, Failures: 1.
- (b) Visibility rule returns `community` always -> three tests fail: `testMembersOnlyGroupWelcomeIsVisibleToMembersOnly`, `testMembersOnlyGroupThatAllowsOpenOptionsStillKeepsItsWelcomeInside` and `testGroupWithNoAllowedVisibilityKeepsItsWelcomeInside`, each `Failed asserting that two strings are identical.` Tests: 13, Failures: 3.
- (c) Removed the done-record check in `GroupSeeder::seedGroup()` -> `testDeletedWelcomeIsNotMadeAgain`: `Failed asserting that actual size 1 matches expected size 0.` and `testSeederRunsEachSeedOncePerGroupAndRetriesFailure`: `Failed asserting that 2 is identical to 1.` Tests: 13, Failures: 2. The plain second-call test `testSeedingAgainAndResavingAddNothing` stays green under (c), because the welcome's pending-UUID note makes a repeat call add nothing anyway; see deviation 2.

## Group types the site can create (orchestrator's question)

The DDEV runner `ln-meetup-setup` has no installed site (`SELECT id FROM group_type` fails; no group tables), so this is a read of shipped config, not a run. The shipped `group.type.*.yml` files under `html/` are `flexible_group` (`social_group_flexible_group`, the only type of a stock install), `course_basic` and `course_advanced` (`social_course_basic` / `social_course_advanced`). Nothing in `composer.json`, `docker/entrypoint.sh` or the recipes mentions `social_course`, so on a fresh site only `flexible_group` can be created. If a course module were enabled, `hook_group_insert` would fire for its groups too, and the seed returns without error for any type that has no `group_node:topic` relation plugin (the course types ship no topic relationship config, by grep). Scope not widened.

## Decisions Made

- Fail closed when the stock visibility rule cannot choose (see deviation 1).
- The welcome seed returns early only when a group type has no `group_node:topic` plugin; everything that can fail (topic type) is resolved before the pending note is written.

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 2 - Missing Critical] Stock visibility rule can answer an empty string**
- **Found during:** Task 2
- **Issue:** `calculateVisibility()` returns `''` when the site default is unset or unknown and two or more options are allowed; saving that would leave the welcome with no visibility, or one the group does not allow.
- **Fix:** an empty answer, or one not among the allowed options, becomes `group` (T-60-10).
- **Files modified:** `src/Seed/WelcomeSeed.php`
- **Committed in:** `1b22bbda5`

**2. [Plan text] Planted violation (c) does not turn the "second call" test red**
- **Issue:** with the done check removed the welcome seed still returns through its pending-UUID note, so a repeat call adds nothing and `testSeedingAgainAndResavingAddNothing` stays green.
- **Fix:** added `testSeederRunsEachSeedOncePerGroupAndRetriesFailure` (counting and failing stub seeds added through `addSeed`; no production change). (c) now turns that test and `testDeletedWelcomeIsNotMadeAgain` red.
- **Files modified:** `tests/src/Kernel/WelcomeSeedTest.php`
- **Committed in:** `1ed788d80`, `1b22bbda5`

**3. [Rule 3 - Blocking] The plan's verify line exits 1 on stock deprecation notices**
- **Issue:** with every test passing, `scripts/run-phpunit.sh` exits 1 because of Group 2's own deprecation notices ("group.membership_loader ... deprecated", "translatable string as a category for field type").
- **Fix:** none in code. The script's own opt-in `PHPUNIT_IGNORE_CONTRIB_DEPRECATIONS=1` gives rc 0. A later plan that copies this verify line needs the same variable.

**4. [Rule 3 - Blocking] Test set-up gaps in the base class**
- **Issue:** `GroupAccessKernelTestBase` installs neither `field_group_allowed_visibility` nor `entity_access_by_field.settings`, and grants no node edit permission.
- **Fix:** `WelcomeSeedTest::setUp()` installs both from shipped config, grants `edit own topic content` to `verified` (mirrors a fresh install), creates the News and Blog terms, and adds a collecting logger. The base class is untouched.
- **Committed in:** `1ed788d80`

**5. [Rule 1 - Bug, in the test] Reading a topic through its relationship broke deleting it**
- **Issue:** asking a relationship for `getEntity()` and then deleting that topic fails with `Update existing 'node' entity while changing the ID is not supported` (Group re-saves the removed entity). A plain topic and the welcome both delete fine when read by id.
- **Fix:** the test helper loads topics by `getEntityId()`; recorded in a comment. Not a seed defect.
- **Committed in:** `1b22bbda5`

**6. [Design, within the plan's intent]** On the found-by-pending-UUID path the seed continues to the relationship check (as `createStarterItem()` does) instead of returning, so a crash between save and `addRelationship` is repaired by the retry; the topic type is resolved before the pending note is written.

---

**Total deviations:** 6 (1 Rule 2, 2 Rule 3, 1 Rule 1 in test, 2 plan/design notes). **Impact:** none beyond the seed module and its test; no scope creep.

## Issues Encountered

None open. Two cases in the plan's author rule are not exercised by a test: an owner that is anonymous or missing (a group cannot be created that way through the group API, since its creator membership needs an owner). That line is marked `backstop` in the plan; the account-1 case is tested, and the probe read a uid-0 topic page as a member.

## Known Stubs

None. No `.planning/WINDOWS.md` entry was needed.

## Threat Flags

None. The module adds no route, form or schema; the new content is covered by T-60-10 to T-60-13.

## User Setup Required

None. The module is not enabled anywhere yet; plan 05 adds it to the meetup recipe.

## Next Phase Readiness

Ready for plan 05 to name `localnodes_group_seeds` in the meetup recipe. A later seed is one class plus one tagged service. A redeploy leg is plan 05's: the module is new to an existing site only through that recipe.

## Self-Check: PASSED

All seven files exist; commits `7ca26fd01`, `1ed788d80`, `1b22bbda5` are on HEAD; the test run printed `OK (13 tests, 438 assertions)`; the module tree is clean after the planted-violation restores.

---
*Phase: 60-meetup-site-set-up*
*Completed: 2026-11-29*
