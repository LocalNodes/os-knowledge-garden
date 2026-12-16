---
phase: 61-join-and-welcome
plan: 01
subsystem: group-agreements
tags: [drupal, group, content-entity, form-api, functional-test]

requires:
  - phase: 60-meetup-site-set-up
    provides: the meetup recipe, RecipeSiteTrait and the welcome seed module
provides:
  - "html/modules/custom/group_agreements: entities group_agreements_rules and group_agreements_acceptance"
  - "RulesRepository (current, nameIsTaken, publish, acceptanceOf, accept) and GroupRulesScope (isMember, canRead, readAccess, publishAccess)"
  - "routes group_agreements.rules (/group/{group}/rules) and group_agreements.publish (/group/{group}/rules/publish)"
  - "group permissions 'publish group rules' and 'view group rules acceptances', granted to the group organiser role only"
  - "the meetup recipe switches group_agreements on"
affects: [61-02, 61-03, 61-04, 61-05, 61-06, 61-07, 61-08, 61-09, 61-10, 61-11]

actuals:
  tokens: 10400
  tasks: 1
  commits: 2
plan_head_before: b507d55c74a23a7d368aa238451c0d1595a1a23d
plan_head_after: b41b9ce44ed3e5255bbdd83e142aa778fe1a8c1d

tech-stack:
  added: []
  patterns:
    - "Plain content entities that hold the group by id (no group relationships)"
    - "Custom route access service: membership first, then group permission, no site-role exception"
    - "Hidden revision id on the accept form, compared with the current revision on submit"

key-files:
  created:
    - html/modules/custom/group_agreements/group_agreements.info.yml
    - html/modules/custom/group_agreements/group_agreements.install
    - html/modules/custom/group_agreements/group_agreements.routing.yml
    - html/modules/custom/group_agreements/group_agreements.group.permissions.yml
    - html/modules/custom/group_agreements/group_agreements.services.yml
    - html/modules/custom/group_agreements/src/Entity/GroupRules.php
    - html/modules/custom/group_agreements/src/Entity/RulesAcceptance.php
    - html/modules/custom/group_agreements/src/Access/GroupRulesScope.php
    - html/modules/custom/group_agreements/src/RulesRepository.php
    - html/modules/custom/group_agreements/src/Controller/RulesPageController.php
    - html/modules/custom/group_agreements/src/Form/AcceptRulesForm.php
    - html/modules/custom/group_agreements/src/Form/PublishRulesForm.php
    - html/modules/custom/group_agreements/tests/src/Functional/AcceptRulesFlowTest.php
  modified:
    - recipes/localnodes_meetup/recipe.yml

key-decisions:
  - "The entity annotations name no access or storage_schema handler in this plan; nothing here checks entity access, the routes use GroupRulesScope"
  - "Form classes keep their services in protected, non-readonly properties so the form serialisation can put them back"
  - "A member's refused visit to the publish page ends on the group's stream: stock sends the refusal to About and About sends a member on to the stream"

requirements-completed: [JOIN-03]

coverage:
  - id: D1
    description: "An organiser publishes a named rules revision and a member accepts it with a tick; one record holds group, member, revision and time"
    requirement: JOIN-03
    verification:
      - kind: e2e
        ref: "html/modules/custom/group_agreements/tests/src/Functional/AcceptRulesFlowTest.php#testOrganiserPublishesAndMemberAccepts"
        status: pass
    human_judgment: false
  - id: D2
    description: "A signed-out visitor reads an open group's rules with no form; a member's visit to the publish page adds nothing; typed markup shows as text"
    requirement: JOIN-03
    verification:
      - kind: e2e
        ref: "html/modules/custom/group_agreements/tests/src/Functional/AcceptRulesFlowTest.php#testVisitorsMembersAndMarkup"
        status: pass
    human_judgment: false
  - id: D3
    description: "The meetup recipe switches group_agreements on and the recipe file rules still pass"
    requirement: JOIN-03
    verification:
      - kind: unit
        ref: "scripts/run-phpunit.sh --filter 'RecipeFilesTest|StaysOffTest' html/modules/custom/localnodes_platform"
        status: pass
    human_judgment: false

duration: 55min
completed: 2026-11-29
status: complete
---

# Phase 61 Plan 01: Group rules tracer Summary

**A new `group_agreements` module in which an organiser publishes a named rules revision and a member accepts it with their own tick, leaving one record, proven end to end on a meetup-recipe site.**

Phase base: 53c0b1bc5dbca9a60bf72e993e406d1aa8cae7ad

## Performance

- **Duration:** about 55 min
- **Completed:** 2026-11-29T16:57Z
- **Tasks:** 1 (the tracer)
- **Files modified:** 14 (13 created, 1 modified)

## Accomplishments

- Two plain content entities (`group_agreements_rules`, `group_agreements_acceptance`) holding the group by id, with the accessors the later plans read.
- `GroupRulesScope`: membership first, then the group permission; a members-only group is read by its members only through `MembersOnlyScope::groupIsMembersOnly()`; no exception for account 1, the administrator role or any site role.
- `RulesRepository`: `current`, `nameIsTaken`, `publish`, `acceptanceOf`, `accept` (refuses a non-member and a revision that is not current; returns the existing row when there is one).
- The rules page (`/group/{id}/rules`), the accept form (required tick, hidden revision id compared with the current one on submit, current user only) and the publish form (`/group/{id}/rules/publish`).
- `hook_install` grants the two new group permissions to `flexible_group-group_manager` only, idempotently. No site permission file.
- The meetup recipe lists `group_agreements` as its last `install:` line.

## Task Commits

1. **Task 1: tracer, publish and accept a named rules revision** - tracer commit `f643834cc` (feat)
2. **Recipe line, its own commit** - recipe commit `b41b9ce44` (chore)

**Plan metadata:** the docs commit that carries this summary follows.

`git log --format=%s -2` before the docs commit shows the recipe commit after the module commit.

## Verification

Test runner: the lane's DDEV runner `ln-meetup-setup`. The Functional class is green by its `OK (` line, with no `FAILURES!` or `ERRORS!` line.

The plan's own verify command, run as written, last lines of its output:

```
......                                                              6 / 6 (100%)

Time: 00:00.072, Memory: 14.00 MB

OK (6 tests, 48 assertions)
OK (2 tests, 78 assertions)
exit 0
```

The first `OK` is `RecipeFilesTest|StaysOffTest` (Unit) with the module in the recipe; the second is `AcceptRulesFlowTest` (Functional). The same command passed twice on the final module code; the second run came after the last change to the test file (the agreement-line sentence in the markup test).

Red first: before the module existed and before the recipe line, the class failed at its own first assertion (`group_agreements is on after the meetup recipe.`; `Tests: 2, Assertions: 20, Failures: 2`).

Acceptance criteria, each run:

- recipe names `group_agreements` once (comment lines left out): 1, PASS
- `group_agreements.permissions.yml` absent: PASS
- `admin_permission` in both entity files: 0 and 0, PASS
- tracer commit `f643834cc`: no `StorageSchema` or `AccessControlHandler` in `GroupRules.php` or `RulesAcceptance.php`: 0 and 0, PASS
- `isMembersOnly(` in `GroupRulesScope.php`: 0; `groupIsMembersOnly`: 1, PASS
- `isAdmin` outside comments in `GroupRulesScope.php`: 0, PASS
- `phase22_functional` in the test: 1, PASS
- recipe line in a commit of its own, after the module commit: PASS
- `git diff --name-only 53c0b1bc5dbca9a60bf72e993e406d1aa8cae7ad..HEAD` over the web3 module, `patches`, `composer.json` and `composer.lock`: prints nothing, PASS
- word scan of added lines in the module and recipe (no names, no ruling, phase or plan ids; `phase22_functional` is the allowed exception): clean

## Decisions Made

- Entity annotations carry no `access` or `storage_schema` handler here, as the plan says; core's default handler allows nothing and nothing in this plan reads entity access.
- Form classes hold their services in `protected` properties, not `readonly`, because Drupal's form serialisation writes the services back by id.
- Names, the agreement line and the "Published" line are output through render elements that escape: the heading and the paragraphs pass `t()` objects or escaped strings to `html_tag`, the text goes through `processed_text` with `plain_text`.

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 1 - Bug in the plan's expectation] A member who opens the publish page ends on the stream, not on About**
- **Found during:** Task 1 (first green run of the second test method)
- **Issue:** The plan says the member "lands on the group's About page". The run showed the final address is `/group/{id}/stream`: stock sends a refused request on a group route to About, and stock then sends a member from About on to the stream. The refusal itself and the redirect are stock and unchanged.
- **Fix:** The test asserts the final address `/group/{id}/stream`, that no "Publish rules" button is on the page and that no revision was added. It still proves the visit was refused (a plain 403 would leave the address on the publish page) and that nothing was saved. The check was not weakened: it asserts a specific stock landing, not just "not the publish page".
- **Files modified:** `html/modules/custom/group_agreements/tests/src/Functional/AcceptRulesFlowTest.php`
- **Committed in:** `f643834cc`

### Wording beyond the plan (listed for the word and promise review)

The plan fixed most sentences; these are mine:
- Status message after publishing: "You published {name}."
- Error on a failed publish for an empty field or a race on the name: "The rules could not be published. Check the three fields and try again."
- Error when saving an acceptance is refused by the repository: "Your acceptance could not be saved."
- The rules page prefixes the agreement line with "How the group agreed: ".
- The accept form's check for a group with no rules at all reuses "This group has no written rules yet."

**Total deviations:** 1 auto-fixed (a plan expectation corrected to the stock behaviour). **Impact on plan:** none on the module; one test assertion names the real landing.

## Issues Encountered

- The first green run failed in the second test method for the reason above; everything before that assertion (76 assertions) passed.
- `drupalLogout()` was removed from the visitor test before the first green run: nobody is signed in at that point.

## Known Stubs

None. The Rules tab, the organiser's text and button on an empty rules page, the change summary requirement, the unique keys, immutability, entity access handlers and the not-found answer for members-only groups are the work of later plans, as the plan says.

## Threat Flags

None beyond the plan's register. The two new routes are the ones its threat model names, with the mitigations built: no account field on the accept form, `accept()` refuses a non-member and a non-current revision, text through `processed_text` and escaped names, publishing gated on membership then the organiser-only group permission, no site-role exception.

## User Setup Required

None.

## Next Phase Readiness

- Plan 02 can add the handler keys, unique keys and immutability to both entities, the Rules tab and the module's line in the two module-list tests, without changing any shape built here.
- `GroupRulesScope::canRead()` is the one function plan 02's access handlers should build on.

## Self-Check: PASSED

- Created files exist: all 13 module files found on disk.
- Commits `f643834cc` and `b41b9ce44` are ancestors of HEAD.

---
*Phase: 61-join-and-welcome*
*Completed: 2026-11-29*
