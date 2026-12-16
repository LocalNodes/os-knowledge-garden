---
phase: 61-join-and-welcome
plan: 04
subsystem: group-agreements
tags: [drupal, form-api, block-plugin, access, kernel-test, functional-test]

requires:
  - phase: 61-join-and-welcome
    provides: "plans 01 and 02: the group_agreements entities, repository, scope service, access handlers and Rules tab"
provides:
  - "the publish form asks for 'What changed' on every revision after a group's first, and members read it above the new rules"
  - "every state of the rules page: no rules (organiser and member), organiser buttons before the rules, a member's earlier acceptance"
  - "the 'Your acceptance' panel (block group_agreements_acceptance) placed in complementary_top, built on the rules page only"
  - "the organiser's list at /group/{group}/rules/acceptances (Rules Acceptance), newest first, current members only, no address"
  - "RulesRepository::latestAcceptance() and acceptances(); GroupRulesScope::canListAcceptances() and listAccess()"
  - "the group's header and statistics blocks list /group/*/rules and /group/*/rules/*"
  - "the Phase 64 todo that links a revision to the decision that agreed it"
affects: [61-05, 61-06, 61-07, 61-08, 61-09, 61-10, 61-11]

actuals:
  tokens: 13900
  tasks: 3
  commits: 5
plan_head_before: 4c3f105447d546fef2cdd0a3f5b333a82c14f2ba
plan_head_after: 79472fb459d6e3550f870f086b28fba6a5c35721

tech-stack:
  added: []
  patterns:
    - "A member's state message built into the page as a status_messages render element (not the session's messages), so a cached page never carries another person's words"
    - "A side-column block kept out of its region by blockAccess() (route, membership, rules exist), not only by an empty build, because the theme lays the page out from whether the region is empty"
    - "Hero and statistics paths added to the request_path pages of the stock blocks in hook_install, idempotently, guarded for a site without the block module"

key-files:
  created:
    - html/modules/custom/group_agreements/src/Controller/AcceptanceListController.php
    - html/modules/custom/group_agreements/src/Plugin/Block/AcceptancePanelBlock.php
    - html/modules/custom/group_agreements/config/optional/block.block.socialblue_group_agreements_acceptance.yml
    - html/modules/custom/group_agreements/tests/src/Functional/PublishRulesTest.php
    - html/modules/custom/group_agreements/tests/src/Kernel/AcceptanceRecordTest.php
    - .planning/todos/pending/2026-11-29-link-a-rules-revision-to-the-group-decision-that-agreed-it.md
  modified:
    - html/modules/custom/group_agreements/group_agreements.routing.yml
    - html/modules/custom/group_agreements/group_agreements.install
    - html/modules/custom/group_agreements/src/RulesRepository.php
    - html/modules/custom/group_agreements/src/Access/GroupRulesScope.php
    - html/modules/custom/group_agreements/src/Access/RulesAcceptanceAccessControlHandler.php
    - html/modules/custom/group_agreements/src/Controller/RulesPageController.php
    - html/modules/custom/group_agreements/src/Form/PublishRulesForm.php
    - html/modules/custom/group_agreements/tests/src/Functional/AcceptRulesFlowTest.php
    - html/modules/custom/localnodes_platform/tests/src/Functional/PressureOffTest.php

key-decisions:
  - "The acceptance handler lets an organiser of the group view any acceptance in it through GroupRulesScope::canListAcceptances() (membership, then the group permission); a member views only their own; no site role or account 1 exception"
  - "The panel is kept out of the side column by blockAccess() as well as by build(), because the socialbase page layout is chosen by whether the region has content"
  - "The list leaves out the rows of members who left but the stored rows stay"
  - "The route, access method, repository reader and list controller were built in Task 1 instead of Task 3, because the organiser's 'Rules acceptance' button on the rules page links to the route"

requirements-completed: [JOIN-03, JOIN-04]

coverage:
  - id: D1
    description: "An organiser publishes first rules with a name, the text and how the group agreed; a later revision also needs 'What changed', which members read above the new rules; typed markup shows as text"
    requirement: JOIN-03
    verification:
      - kind: e2e
        ref: "html/modules/custom/group_agreements/tests/src/Functional/PublishRulesTest.php#testLaterRevisionNeedsWhatChangedAndMembersReadItFirst"
        status: pass
    human_judgment: false
  - id: D2
    description: "The rules page states: no rules for an organiser and for a member, organiser buttons before the rules, none for a member, and 'You accepted {earlier}. Please read and accept {current}.' with the accept form for a member whose acceptance is earlier"
    requirement: JOIN-04
    verification:
      - kind: e2e
        ref: "html/modules/custom/group_agreements/tests/src/Functional/PublishRulesTest.php#testRulesPageStatesForOrganiserAndMember"
        status: pass
    human_judgment: false
  - id: D3
    description: "The 'Your acceptance' panel shows the member's name, the rules name and the time in the viewer's zone, keeps the earlier record, and appears only to a member on the rules page"
    requirement: JOIN-03
    verification:
      - kind: e2e
        ref: "html/modules/custom/group_agreements/tests/src/Functional/PublishRulesTest.php#testYourAcceptancePanelStatesAndPlaces"
        status: pass
    human_judgment: false
  - id: D4
    description: "The group's hero and statistics blocks show on the rules, publish and acceptance pages"
    requirement: JOIN-03
    verification:
      - kind: e2e
        ref: "html/modules/custom/group_agreements/tests/src/Functional/PublishRulesTest.php#testGroupFrameShowsOnTheRulesPublishAndListPages"
        status: pass
    human_judgment: false
  - id: D5
    description: "Only the group's organisers open the list: member, rules and time per row, newest first, current members only, no address; every other viewer is turned away"
    requirement: JOIN-03
    verification:
      - kind: e2e
        ref: "html/modules/custom/group_agreements/tests/src/Functional/PublishRulesTest.php#testOrganiserReadsTheListAndNobodyElseDoes"
        status: pass
      - kind: integration
        ref: "html/modules/custom/group_agreements/tests/src/Kernel/AcceptanceRecordTest.php#testReadersOfAnAcceptance"
        status: pass
    human_judgment: false
  - id: D6
    description: "The acceptance record: made only for the given member, only for the current revision, once per member and revision, earlier rows kept, list newest first for current members only"
    requirement: JOIN-03
    verification:
      - kind: integration
        ref: "html/modules/custom/group_agreements/tests/src/Kernel/AcceptanceRecordTest.php"
        status: pass
    human_judgment: false
  - id: D7
    description: "The panel sits beside the rules in the side column at 1280 and below them at 390"
    verification: []
    human_judgment: true
    rationale: "The placement is stock (the theme's complementary_top region) and was not looked at on a running page in this plan; the screenshots of plan 09 settle it"

duration: 157min
completed: 2026-11-29
status: complete
---

# Phase 61 Plan 04: Rules page states, publish form, acceptance panel and organiser's list Summary

**The Rules tab now runs a group's rules end to end: organisers publish with a required "What changed" line, the page shows every drawn state, a "Your acceptance" panel holds the member's own record in the side column, and only the group's organisers open a newest-first list of who accepted what.**

## Performance

- **Duration:** about 157 min (2026-11-29T18:17Z to 20:54Z)
- **Tasks:** 3
- **Files modified:** 15 (6 created, 9 modified)

## Accomplishments

- **Publish form.** A group with a revision gets a required "What changed" field ("Members see this above the new rules."). `RulesRepository::publish()` refuses a later revision without it ("Say what changed, so members can see it."); the form shows the same sentence beside the field and also catches the case where rules were published while the form was open. The drawing's decision field is not built; the required "How the group agreed" line stands in its place.
- **Rules page.** No rules: an organiser reads "This group has no written rules yet. When the group has agreed its rules, publish them here." with a "Publish rules" button; everyone else reads "This group has no written rules yet." With rules: an organiser gets "Publish rules" and "Rules acceptance" buttons before the name; "What changed" and its line, the agreement line, the text and "Published {date}" follow; a member whose latest acceptance is earlier reads "You accepted {earlier}. Please read and accept {current}." at the top, as a status-messages element built into the page.
- **Your acceptance panel.** Block plugin `group_agreements_acceptance`, placed in `complementary_top` by optional config. `blockAccess()` allows it only on the rules route, for a member, while the group has rules. It shows "You haven't accepted these rules.", or a Member/Rules/Accepted on list and "You can read your acceptance here. Organisers can read the group's list.", or the earlier record and "You haven't accepted {current}.". Cache contexts `user`, `route`, `timezone`; tags of the group, the rules, the acceptances and `group_content_list`.
- **Organiser's list.** Route `group_agreements.acceptances` (`/group/{group}/rules/acceptances`, title "Rules Acceptance", `listAccess`): the two explanation lines, "Back to rules", and one stock table (Member, Rules, Accepted on), newest first, only current members, no address, no count.
- **Group frame.** `_group_agreements_show_group_blocks()` adds `/group/*/rules` and `/group/*/rules/*` to the hero and statistics blocks' pages, idempotently, called from `group_agreements_install()`.
- **Handler.** An organiser of the group can view any acceptance of it; a member only their own.
- **Pressure list.** `'group_agreements_acceptance'` is in `PressureOffTest::ALLOWED_BLOCK_PLUGINS`, in a commit of its own.
- **Todo.** `.planning/todos/pending/2026-11-29-link-a-rules-revision-to-the-group-decision-that-agreed-it.md` (P2, groups) for the decide phase.

## Task Commits

1. **Task 1: publish form and rules page states** - `ef5498dc5` (feat)
2. **Task 2a: the pressure check's block list** - `e824a93eb` (test, one file, one line)
3. **Task 2b: panel, block placement, group frame** - `d1439ac71` (feat)
4. **Task 3: organiser's read of acceptances, Kernel test, todo** - `5c8f63b5c` (feat)
5. **Style: a test comment over the line-length limit** - `79472fb45` (style)

**Plan metadata:** the docs commit that carries this summary follows.

`git log -1 --format=%s -- html/modules/custom/localnodes_platform/tests/src/Functional/PressureOffTest.php` is the `e824a93eb` commit and `git show --stat` lists one file.

## New test methods

`PublishRulesTest` (Functional, `@group group_agreements`, `@group phase22_functional`; 5 methods):

- `testLaterRevisionNeedsWhatChangedAndMembersReadItFirst`
- `testRulesPageStatesForOrganiserAndMember`
- `testYourAcceptancePanelStatesAndPlaces`
- `testGroupFrameShowsOnTheRulesPublishAndListPages`
- `testOrganiserReadsTheListAndNobodyElseDoes`

`AcceptanceRecordTest` (Kernel, `@group group_agreements`, 6 methods):

- `testAcceptanceIsMadeForTheGivenMemberOnly`
- `testOnlyTheCurrentRevisionCanBeAccepted`
- `testLaterAcceptanceKeepsTheEarlierRow`
- `testListIsNewestFirstForCurrentMembersOnly`
- `testReadersOfAnAcceptance`
- `testNobodyElseGainsAnythingFromBeingAnOrganiserElsewhere`

## Verification

Runner: the lane's DDEV runner `ln-meetup-setup`, with `PHPUNIT_IGNORE_CONTRIB_DEPRECATIONS=1`. Kernel runs are green by exit 0 and an `OK (` line. Functional classes are green by an `OK (` line with no `FAILURES!` or `ERRORS!` line, not by exit code.

Red first:

- Task 1: `Tests: 2, Assertions: 36, Errors: 2` (the "What changed" field was not found).
- Task 2: `Tests: 4, Assertions: 125, Errors: 2` (the panel and the group frame were absent).
- Task 3: `AcceptanceRecordTest` `Tests: 6, Assertions: 242, Failures: 2` (an organiser could not view an acceptance).

Each task's own verify command, run as written, last lines:

```
Task 1:
OK (2 tests, 94 assertions)
exit 0

Task 2:
OK (7 tests, 233 assertions)        <- PublishRulesTest|AcceptRulesFlowTest
OK (1 test, 50 assertions)          <- PressureOffTest
exit 0

Task 3:
OK (20 tests, 878 assertions)       <- AcceptanceRecordTest|RulesRevisionTest (Kernel)
OK (5 tests, 189 assertions)        <- PublishRulesTest
exit 0
```

Failed runs on the way, each fixed in the code or test named and then run again to the lines above:

- Task 2, first full run: `Tests: 7, Assertions: 233, Errors: 1`: `AcceptRulesFlowTest::testMemberFindsTheRulesTabOnTheGroupPage` read the first `h1`, which is now the group header's. See deviation 2.
- Task 3, first run: `Tests: 5, Assertions: 151, Errors: 1`: the list test read the first `h1`. Second run: `Tests: 5, Assertions: 188, Errors: 1`: `drupalLogout()` after account 1 did not find the confirm form, so account 1 now comes last in the loop and nothing signs it out afterwards.

After the last comment-only style commit (`79472fb45`) only `php -l` and phpcs were run again.

Acceptance criteria, each run:

- Task 1: `Members see this above the new rules.` in the form 1; `Please read and accept` in the page controller 1; `addStatus|addMessage` in the page controller 0; `decision` (case-insensitive) in the form 0: PASS.
- Task 2: `'group_agreements_acceptance'` in `PressureOffTest` 1; `complementary_top` in the block YAML 1; `config/install/block.block.socialblue_group_agreements_acceptance.yml` absent; the last commit touching `PressureOffTest` lists one file: PASS.
- Task 3: `group_agreements.scope::listAccess` in routing 1; `mail` (case-insensitive) in the list controller 0; `_title: 'Rules Acceptance'` in routing 1: PASS.
- phpcs `Drupal,DrupalPractice` over `src/`, the install file, `AcceptanceRecordTest` and the Functional tests: only `Do not disable strict config schema checking in tests` on line 46 of `AcceptRulesFlowTest` and line 48 of `PublishRulesTest`. That is the setting every recipe-site Functional class in this repository sets; it is not new.
- Word scan of every line added under `html/` since `4c3f10544` (no names, no ruling, phase, plan or requirement ids, none of the drawing's invented people or group): clean.
- `git diff --name-only 4c3f10544..HEAD` over `localnodes_platform/modules` (the web3 modules), `patches`, `composer.json` and `composer.lock`: nothing.

## Decisions Made

- The route, `listAccess()`, `acceptances()` and the list controller came forward into Task 1 (deviation 1).
- The panel's heading is inside the block and the block's own label is off, so the panel reads the same in any theme.
- The record in the panel is a stock `inline_template` definition list (Twig escapes the values), since a plain html_tag cannot carry child elements reliably.
- The panel and the rules page build the time the same way as the list: `'F j, Y, g:i a T'` through `date.formatter`, with the `timezone` cache context.
- The member's "You accepted ... Please read and accept ..." line is shown only to a member whose latest acceptance is earlier; a member who never accepted gets no such line on the rules page (the panel says "You haven't accepted these rules.").
- The list skips a row whose member or revision no longer loads, rather than failing the page.

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 3 - Blocking] The organiser's list route had to exist in Task 1**
- **Found during:** Task 1
- **Issue:** The organiser's "Rules acceptance" button on the rules page links to `group_agreements.acceptances`; a link to a route that is not defined throws when the page renders, so Task 1's test could not pass.
- **Fix:** The route, `GroupRulesScope::listAccess()` (with `canListAcceptances()`), `RulesRepository::acceptances()` and `AcceptanceListController` were built in Task 1. Task 3 kept the handler change, the Kernel test, the list assertions and the todo.
- **Files modified:** `group_agreements.routing.yml`, `GroupRulesScope.php`, `RulesRepository.php`, `AcceptanceListController.php`
- **Committed in:** `ef5498dc5`

**2. [Rule 1 - Bug] Showing the group's header made the Rules tab test read the wrong heading**
- **Found during:** Task 2 (the first full verify run)
- **Issue:** With the group header on the rules page, the first `h1` is the group's name; the page title block still prints "Group Rules" in its own `h1`, as in the drawing. `AcceptRulesFlowTest::testMemberFindsTheRulesTabOnTheGroupPage` read the first `h1`.
- **Fix:** The test asserts an `h1` whose text is exactly "Group Rules" exists. The two new tests that read the list's and the rules page's titles do the same. The page itself is unchanged.
- **Files modified:** `AcceptRulesFlowTest.php`, `PublishRulesTest.php`
- **Committed in:** `d1439ac71` and `5c8f63b5c`

**3. [Rule 1 - Bug in the test] The hero and statistics blocks do not carry the block wrapper id**
- **Found during:** Task 2 (first red run: the control assertion on the group's About page failed)
- **Issue:** I looked for `block-socialblue-groupheroblock`; the group header is drawn by its own template without that wrapper id.
- **Fix:** The test looks for the markup the group templates print (`.hero__group` with the group's name, `.card__counter` with the member count), and checks the About page first as a control, so a pass on the module's pages means the stock blocks are really there.
- **Files modified:** `PublishRulesTest.php`
- **Committed in:** `d1439ac71`

**4. [Rule 2 - Missing critical] A rules revision published while the publish form was open**
- **Found during:** Task 1
- **Issue:** The form is built without "What changed" for a group with no rules; if another organiser publishes the first rules before it is submitted, the submit needs the line and there is no field.
- **Fix:** `validateForm()` sets the same plain error ("Say what changed, so members can see it.") when the group now has a revision and the form has no such field. The repository refuses it as well.
- **Files modified:** `PublishRulesForm.php`
- **Committed in:** `ef5498dc5`

### Wording beyond the plan (listed for the word and promise review)

- The list's empty table: "Nobody has accepted these rules yet." (an organiser's page; never shown to anyone else).
- The status-messages heading for the member's earlier-acceptance line: "Status message" (the stock heading, only read by a screen reader).
- "What changed" is an `h3` above its line on the rules page.
- The publish form's general error is now "The rules could not be published. Check the fields and try again." (was "the three fields"; there can be four now).
- Everything else uses the drawing's sentences and the plan's.

### Process

- The pressure-list line was committed before the block that needs it, so every commit in order keeps `PressureOffTest` green; the acceptance criterion for that file (one commit, one file) holds.
- `79472fb45` is a style-only commit for one comment line over 80 characters in a test I had just committed.

**Total deviations:** 4 auto-fixed (1 Rule 3, 2 Rule 1, 1 Rule 2), plus the wording and process notes. **Impact on plan:** Task 3 holds less and Task 1 more than the plan says; nothing is dropped.

## Issues Encountered

- A whole `PublishRulesTest` run takes about 13 minutes (each of its five methods installs the full meetup site); the plan's two Functional verify lines each took 13 to 20 minutes on the shared runner. Several runs went to the background.
- The first Task 2 verify run's full output was lost because my wrapper script wrote its copy to an unset path; the run was repeated, which is where the `Errors: 1` above comes from.
- Plan 02's `RulesRevisionTest` does not pass the code-style check (33 errors: test names with a lone capital letter before a word such as `testViewOfARevisionFollowsReadAccess`, and missing doc comments). It is not a file of this plan and I left it alone; it needs a rename commit like the one plan 03 needed. My own new test files pass.

## Known Stubs

None.

## Look points stock cannot give

None found, but one is not checked: the panel's place at 1280 (beside the rules, in the theme's `complementary_top` column) and at 390 (below them) was not looked at on a running page here. The block is the closest stock thing and is placed there; plan 09's screenshots settle it. If it does not sit beside the rules, record it on the look layer's list as a picture pair with one line for the laptop lead.

Two known differences from the drawing, for the screenshot notes: the drawing's decision field is not built (the "How the group agreed" line stands in); and the page shows the group header's heading and the page title's heading both as `h1`, as the drawing's frames do.

## Threat Flags

None beyond the plan's register:

- T-61-08: `listAccess()` and the handler need membership and the organiser-only group permission. `testReadersOfAnAcceptance` (Kernel, open and members-only group) and `testOrganiserReadsTheListAndNobodyElseDoes` (Functional: visitor, member, organiser of another group, non-member, site manager outside the group, account 1) prove another member, another group's organiser, a visitor, staff and account 1 get nothing.
- T-61-09: no address, no count; the panel builds only for the signed-in member's own record and varies by user; the list names current members only.
- T-61-10: markup typed into "What changed" and into a revision name shows as text on the rules page and in the list (both tests assert the typed tags are not in the response).
- No package was installed.

## User Setup Required

None.

## Existing-site leg

The module's tables, block and group permissions arrive by a fresh install only (no update hook, as the project rule says); a moved site does not get `group_agreements`. The block placement and the hero paths were proven on a recipe-built fresh site by the Functional run. Nothing in this plan changes an existing site.

## STATE.md

Not touched, as the concurrent-phases rule says: no STATE verb was run and `state.json` was not edited. The ROADMAP progress row was updated with `roadmap update-plan-progress`. REQUIREMENTS.md was left alone because JOIN-03 and JOIN-04 are declared by later plans of this phase too.

## Next Phase Readiness

- Plan 05 can build on `GroupRulesScope` (`canRead`, `isMember`, `publishAccess`, `listAccess`, `canListAcceptances`) and `RulesRepository::latestAcceptance()`; the changed-rules prompt can use the same earlier-acceptance test the rules page uses.
- Plan 09's screenshots should include the panel at 1280 and 390, the organiser's page with its two buttons, the list, and the member's redirect (a member who opens the list address ends on the group's stream, by way of the About page).

## Self-Check: PASSED

- Created files exist: `AcceptanceListController.php`, `AcceptancePanelBlock.php`, the block YAML, `PublishRulesTest.php`, `AcceptanceRecordTest.php` and the todo, each found on disk.
- Commits `ef5498dc5`, `e824a93eb`, `d1439ac71`, `5c8f63b5c` and `79472fb45` are ancestors of HEAD.

---
*Phase: 61-join-and-welcome*
*Completed: 2026-11-29*
