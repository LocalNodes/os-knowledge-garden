---
phase: 61-join-and-welcome
plan: 17
subsystem: group_agreements
tags: [drupal, open-social, event-subscriber, access-denied, gap-closure, walk]

requires:
  - phase: 61-join-and-welcome
    provides: "HiddenGroupNotFoundSubscriber at priority 150 (plan 05); the walk's heading lines in both pages files (plan 12)"
provides:
  - "RulesPageRefusalSubscriber (priority 120): a refusal on a group_agreements.* route becomes a plain HttpException(403), which Open Social's two move-to-About subscribers (101, 100) do not match; core renders its own 'Access denied' page on the same address"
  - "Signed-out visitors on the publish page or the list are sent to sign in by the site's own sign-in redirect, with the address kept as the destination"
  - "Kernel matrix runs both module subscribers in dispatcher order and checks the order against the stock priorities"
  - "Functional tests and the walk's pages files state the 403 page on the module's routes (fresh-kind site and moved site after the module)"
affects: [61-18, 61-19]

actuals:
  tokens: 5600
  tasks: 3
  commits: 3

plan_head_before: 260ce316f0dea9a49eb25ad38607f0832da209dd
plan_head_after: 072354b01586e72ac1c1289402b65007c167da6c

tech-stack:
  added: []
  patterns:
    - "Replace the exception class (not the answer) at a priority between two existing subscribers so a stock subscriber that tests the class no longer matches it"

key-files:
  created:
    - html/modules/custom/group_agreements/src/EventSubscriber/RulesPageRefusalSubscriber.php
  modified:
    - html/modules/custom/group_agreements/group_agreements.services.yml
    - html/modules/custom/group_agreements/tests/src/Kernel/RulesAccessMatrixTest.php
    - html/modules/custom/group_agreements/tests/src/Functional/AcceptRulesFlowTest.php
    - html/modules/custom/group_agreements/tests/src/Functional/HiddenGroupRulesTest.php
    - html/modules/custom/group_agreements/tests/src/Functional/PublishRulesTest.php
    - tests/walk/cuts/join-and-welcome.pages
    - tests/walk/cuts/join-and-welcome-after-module.pages
    - tests/walk/existing.sh

key-decisions:
  - "The new subscriber acts on every group_agreements.* route, not only publish and acceptances; the members-only not-found subscriber (150) already runs first on all of them, and the read page's refusal for anyone else is the same plain 403"
  - "Account 1 is made able to sign in in the list test (as HiddenGroupRulesTest already does), because the platform install turns its browser sign-in off and a blocked account is shown the sign-in page like a signed-out visitor"

requirements-completed: [JOIN-03, JOIN-06]

duration: 62min
completed: 2026-11-30
status: complete
---

# Phase 61 Plan 17: The refused frame, a plain 403 on the module's own pages Summary

**A refusal on the rules publish page and the acceptance list is turned into a plain 403 at priority 120, so a member who may not use the page reads Drupal's own "Access denied" page on that address instead of being moved to About and on to the stream; members-only outsiders still get "not found" and stock routes keep their move.**

## Performance

- **Duration:** about 62 min (waiting on Functional runs of 4 to 11 minutes each)
- **Started:** 2026-11-30T10:20Z
- **Completed:** 2026-11-30T11:25Z
- **Tasks:** 3 (tracer, two auto)
- **Files modified:** 9 (1 created)

## Accomplishments

- `RulesPageRefusalSubscriber` (`final`, route match only) subscribes to `KernelEvents::EXCEPTION` at 120 and replaces an `AccessDeniedHttpException` on a route starting `group_agreements.` with `new HttpException(403, message, previous)`. Order is 150 (not found) > 120 > 101 (default-route redirect) > 100 (flexible-group redirect).
- The signed-out answer as built: a signed-out visitor on the publish page or the list is sent to `/user/login` with `destination=/group/{id}/rules/acceptances` (the test reads the final URL: `http://localhost/user/login?destination=/group/1/rules/acceptances`), which is the site's sign-in redirect (`r4032login`) answering any 403; not the About page.
- Tests and walk lines that described the old move now describe the 403 page. `JoinRedirectTest` (the stock join route) was left unchanged and passes.

## Task Commits

1. **Task 1: tracer, the subscriber and its service, proven through the real priorities** - `610abe641` (feat)
2. **Task 2: the three Functional classes assert the 403 page, the signed-out sign-in, nothing shown or saved** - `28a8980c7` (test)
3. **Task 3: the walk's pages files expect refused for the member; the after-module run hands the member a link** - `072354b01` (test)

**Plan metadata:** the commit holding this summary and the roadmap row (docs).

## Test runs (last lines)

Kernel (`--filter RulesAccessMatrixTest`), after the subscriber: `OK (6 tests, 788 assertions)`, exit 0.

Red first (Kernel, before the subscriber and service existed): `ERRORS!` / `Tests: 6, Assertions: 656, Errors: 2.` Both new/extended methods failed with `ServiceNotFoundException: You have requested a non-existent service "group_agreements.rules_page_refusal"` (`testRefusalStaysOnTheAddressForViewersOfTheGroup`, `testSubscriberRunsAheadOfTheStockRedirect`). `testRefusalBecomesNotFoundForOutsidersOfMembersOnlyGroup` passed unchanged in both runs.

Functional (one class per run; these runs exit 1 on contrib deprecation notices, so green means an `OK (` line and no `FAILURES!`/`ERRORS!`):

- `AcceptRulesFlowTest`: `OK (3 tests, 100 assertions)` (exit 1 on deprecations only)
- `HiddenGroupRulesTest`: `OK (2 tests, 68 assertions)` (exit 1 on deprecations only)
- `PublishRulesTest`: `OK (5 tests, 190 assertions)` (exit 1 on deprecations only)
- `JoinRedirectTest` (unchanged): `OK (2 tests, 37 assertions)` (exit 1 on deprecations only)

The Task 2 test edits were made after the subscriber (Task 1), so there is no separate red run for them. The first run of `PublishRulesTest` failed (see Deviations), the third run is the one quoted.

## Changed assertions (Task 2)

- `AcceptRulesFlowTest.php`, the member's publish visit (`testVisitorsMembersAndMarkup`, around lines 164-172): was `addressEquals('/group/{id}/stream')`; now `statusCodeEquals(403)`, `addressEquals` on the publish address, the xpath `//h1[normalize-space(.)="Access denied"]`, the sentence "You are not authorized to access this page."; kept `buttonNotExists('Publish rules')` and the revision count.
- `HiddenGroupRulesTest.php`, the plain member's `publish` and `list` loop (around lines 88-104 and the method's docblock summary): was "not the same address, ended on /stream"; now 403, the same address, the heading and the sentence; kept `pageTextNotContains('Accepted on')` and `('Publish Group Rules')`. The outsider 404 lines are untouched.
- `PublishRulesTest.php`, `testOrganiserReadsTheListAndNobodyElseDoes` (around lines 350-395): the loop's comment and assertions. Signed-in people (a member, another group's organiser, a signed-in non-member, a site manager outside the group, account 1): status 403 on the list's own address with the heading and the sentence. Signed-out: final path `/user/login`, a `destination` query value ending in the list's path. Kept the "no list text" lines and the row count of 3.

Old-move grep, `grep -rn "About page\|on to the group's stream" html/modules/custom/group_agreements/tests`:

```
JoinRedirectTest.php:96:    // a member to the About page, which sends a member on to the group's
PublishRulesTest.php:252:    // The panel is for the rules page only: not the group's About page, its
PublishRulesTest.php:280:    // The control: the group's own About page carries both blocks.
RulesAccessMatrixTest.php:459:   * the About page does not match it. Outsiders of a members-only group still
```

The first three are the ones the plan allows (the stock join route, and the About page as a page). The fourth is the new Kernel test's own comment saying the stock move does not match the plain 403; it describes the new behaviour.

## Decisions Made

- The subscriber matches every `group_agreements.` route (as the not-found subscriber does) rather than naming publish and acceptances; for the read page a refusal only reaches it for people the not-found subscriber has already handled or who may not read, and a plain 403 there is the same kind of answer.
- No change to `r4032login` settings or anything outside the module.

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 1 - Bug] The list test never really asked account 1**
- **Found during:** Task 2 (first and second `PublishRulesTest` runs)
- **Issue:** The first run failed with status 200 at the account 1 row; with a message added, the second run showed "account 1 gets the refusal page (ended on http://localhost/user/login?destination=/group/1/rules/acceptances)". The platform's install turns account 1's browser sign-in off, so `drupalLogin()` of it left a session that is shown the sign-in page like a signed-out visitor. The old assertion (ends on About or stream) was satisfied by that too, so the row never tested account 1.
- **Fix:** Before the loop, load user 1, `activate()->save()` and copy `passRaw`, exactly as `HiddenGroupRulesTest` already does, and use that account in the row. Added the failing label and final URL to the status assertion's message.
- **Files modified:** `html/modules/custom/group_agreements/tests/src/Functional/PublishRulesTest.php`
- **Verification:** third run `OK (5 tests, 190 assertions)`.
- **Committed in:** `28a8980c7`

**2. [Rule 1 - Style] phpcs: namespaced classes used inline, and an over-long docblock line**
- **Found during:** Tasks 1 and 2
- **Fix:** `use ... as` imports for the two stock subscriber classes in the Kernel class; a shorter docblock summary in `HiddenGroupRulesTest`.
- **Committed in:** `610abe641`, `28a8980c7`

---

**Total deviations:** 2 auto-fixed (1 test that did not test what it said, 1 style).
**Impact on plan:** none on the shipped code; the account 1 row is now a real check.

## Word scan

The lane's scan pattern (61-10 plan, Task 1) over the added lines of each task commit and of the working diff: no hits (the pattern fires on a sample line with a ruling id, checked).

## Issues Encountered

None beyond the deviations. Each Functional class takes 4 to 11 minutes on the DDEV runner.

## Known Stubs

None.

## Threat Flags

None. The subscriber only changes the class of an existing refusal; it sets no response and grants no access. T-61-39 (members-only not found stays first) is covered by the Kernel matrix running both subscribers in dispatcher order for every outsider on all three routes, and by `HiddenGroupRulesTest`'s unchanged 404 lines.

## Existing-site leg

Not run here: the walk's moved-site leg (`tests/walk/existing.sh` with `WALK_PAGES_AFTER_ENABLE`) is walked by plan 18. This plan gives it the member's sign-in link (`WALK_LINK_MEMBER="$(fresh_link "$MEMBER")"`, the one added line in the script) and the member's two `expect refused` lines. A new subscriber in an existing module is picked up by `drush cr` on redeploy; the walk checks that on the moved site.

## State

STATE.md and state.json were NOT touched (concurrent phases, lane rule). No `state.*` verb was run. `requirements.mark-complete` was not run either (REQUIREMENTS.md is not among the files this lane commits); the plan's requirement ids are JOIN-03 and JOIN-06.

## Next Phase Readiness

Plan 18 walks both pages files; plan 19 updates 61-UAT.md test 8 (not edited here).

## Self-Check: PASSED

- Created and modified files exist (checked from `git diff --name-only 260ce316f..HEAD`): the subscriber, the services file, the Kernel class, three Functional classes, two pages files, `existing.sh`.
- Commits `610abe641`, `28a8980c7`, `072354b01` are on `HEAD` (`git rev-list --count 260ce316f..HEAD` = 3).
- Task 3 acceptance: `git show --stat` of `072354b01` lists only the two pages files and `tests/walk/existing.sh`; the script's diff is the one added link line; `bash -n tests/walk/existing.sh` passes.

---
*Phase: 61-join-and-welcome*
*Completed: 2026-11-30*
