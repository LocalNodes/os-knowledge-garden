---
phase: 61-join-and-welcome
plan: 06
subsystem: group-agreements
tags: [drupal, block-plugin, form-after-build, access, functional-test, cache]

requires:
  - phase: 61-join-and-welcome
    provides: "plans 01 to 05: the group_agreements entities, repository, rules page, acceptance form, members-only protections; plan 03's WelcomeSeed::welcomeFor()"
provides:
  - "RulesPromptBlock (group_agreements_prompt): the group-scoped prompt to read and accept the current rules, placed under the stock messages block"
  - "RulesRepository::needsAcceptance()"
  - "JoinRedirect: after the stock join form, a new member lands on the group's rules page when the group has rules"
  - "a welcome card on the rules page after accepting: the welcome's own title, the drawn line and 'Open welcome discussion'"
  - "ChangedRulesPromptTest, JoinRedirectTest, WelcomeAfterAcceptTest; one line in PressureOffTest"
  - "the D-18 record of the first-minutes branch, and one bullet in the CONTEXT file's Deferred block"
affects: [61-07, 61-08, 61-09, 61-10, 61-11]

actuals:
  tokens: 9800
  tasks: 3
  commits: 9
plan_head_before: 3be412c1c87060ac33a6d2bac1afb0a54051aa71
plan_head_after: 741b8a70433ff2959428961c88df83e1faeb31ba

tech-stack:
  added: []
  patterns:
    - "A block that returns an empty build states its cache contexts and tags on the plugin as well, so the empty answer given to one person is never served to a member who needs the prompt"
    - "A form #after_build that adds a last submit handler to a stock button, changing the triggering element's copy as well as the button"
    - "An optional module reached only behind \\Drupal::hasService() and the node's own view access"

key-files:
  created:
    - html/modules/custom/group_agreements/src/Plugin/Block/RulesPromptBlock.php
    - html/modules/custom/group_agreements/config/optional/block.block.socialblue_group_agreements_prompt.yml
    - html/modules/custom/group_agreements/src/Form/JoinRedirect.php
    - html/modules/custom/group_agreements/tests/src/Functional/ChangedRulesPromptTest.php
    - html/modules/custom/group_agreements/tests/src/Functional/JoinRedirectTest.php
    - html/modules/custom/group_agreements/tests/src/Functional/WelcomeAfterAcceptTest.php
  modified:
    - html/modules/custom/group_agreements/src/RulesRepository.php
    - html/modules/custom/group_agreements/group_agreements.module
    - html/modules/custom/group_agreements/src/Controller/RulesPageController.php
    - html/modules/custom/localnodes_platform/tests/src/Functional/PressureOffTest.php
    - .planning/workstreams/v5/phases/61-join-and-welcome/61-CONTEXT.md

key-decisions:
  - "The prompt block finds a topic's or event's group by handing the node to the current-group provider, which returns nothing for a node route otherwise"
  - "The prompt states its cache contexts (user, route) and tags on the plugin, not only on the build, so an empty build is cached per person and per page"
  - "The join step also changes the triggering element's copy of the submit list, because the form reads its handlers from that copy once the whole form is built"
  - "The no-mail check counts what is queued to send (advanced queue, queue, message, activity rows) with a control, because neither mail capture saw a mail on this site"
  - "Joining through an invitation uses the same form id, so it gets the same landing on the rules, as the research expected"

requirements-completed: [JOIN-02, JOIN-04, JOIN-05]

coverage:
  - id: D1
    description: "A member whose last acceptance is an earlier revision is asked 'The group rules have changed. Please read and accept {name}.' with 'Read the rules' on the group's stream and on a topic inside it, on pages cached before the new rules existed; accepting removes it; a member of the current rules is never asked"
    requirement: JOIN-04
    verification:
      - kind: e2e
        ref: "html/modules/custom/group_agreements/tests/src/Functional/ChangedRulesPromptTest.php#testChangedRulesPromptShowsInTheGroupOnlyAndGoesOnceAccepted"
        status: pass
    human_judgment: false
  - id: D2
    description: "A member who joined after rules existed and never accepted is asked 'Please read and accept {name}.'; the prompt never shows in another group, on the home stream, on a profile, to a signed-in outsider or to a visitor, and not on the rules page"
    requirement: JOIN-04
    verification:
      - kind: e2e
        ref: "ChangedRulesPromptTest#testMemberWhoNeverAcceptedIsAskedInPlainWords, #testPromptIsForTheGroupAndItsMembersOnly"
        status: pass
    human_judgment: false
  - id: D3
    description: "While the prompt shows the member opens the topic form and saves a topic; the topics page says 'You can keep posting while you read the new rules.' and the stream does not; publishing and showing the prompt queue no mail, notice or activity"
    requirement: JOIN-04
    verification:
      - kind: e2e
        ref: "ChangedRulesPromptTest#testPostingStaysOpenWhileThePromptShows, #testPublishingSendsNoMailOrNotice"
        status: pass
    human_judgment: false
  - id: D4
    description: "A fresh verified member joins an open group with rules through the stock join form and lands on its rules page with \"You've joined {group}. Please read and accept the group rules.\" and the unticked box; a group with no rules keeps the stock landing; joining again makes no second membership and ends on the group's stream"
    requirement: JOIN-02
    verification:
      - kind: e2e
        ref: "html/modules/custom/group_agreements/tests/src/Functional/JoinRedirectTest.php"
        status: pass
    human_judgment: false
  - id: D5
    description: "After accepting, the rules page offers the group's welcome ('Say Hello', the drawn line, 'Open welcome discussion') in an open and in a members-only group, and the link opens it; no card before accepting or once the welcome is deleted; a new member of a group with no rules finds the welcome in the group's topics"
    requirement: JOIN-05
    verification:
      - kind: e2e
        ref: "html/modules/custom/group_agreements/tests/src/Functional/WelcomeAfterAcceptTest.php"
        status: pass
    human_judgment: false
  - id: D6
    description: "How the prompt, the landing and the welcome card look beside the drawing, and the prompt's place on the topics page (above the list, not under its heading)"
    verification: []
    human_judgment: true
    rationale: "A look point for the owner's weekly look; plan 09 lists it with a picture pair"

duration: 2h07m
completed: 2026-11-29
status: complete
---

# Phase 61 Plan 06: The prompt, the landing and the welcome Summary

**A member behind on a group's rules is asked, inside that group only, by a stock status message and a "Read the rules" button; a newcomer who joins an open group through the stock join form lands on its rules; and after accepting, the rules page offers the group's welcome. Nothing waits on any of it.**

## Performance

- **Duration:** about 2 h 07 min, most of it waiting for Functional runs (one class takes 5 to 9 minutes on the shared runner)
- **Started:** 2026-11-29T21:36Z (14:36 local; no timestamp was taken at the start, read back from the first commit)
- **Completed:** 2026-11-29T23:45Z
- **Tasks:** 3
- **Files modified:** 11 (6 created, 5 modified)

## Accomplishments

- **The prompt.** `RulesPromptBlock` renders Drupal's own `status_messages` element and a link drawn as the stock button. It finds the group with `social_group.current_group_provider`, and for a topic or event it hands the provider the node (the provider returns nothing on a node route otherwise). It is empty on every `group_agreements.` route, when there is no group, when the viewer is not a member, and when the viewer accepted the current revision. Words: "The group rules have changed. Please read and accept {name}." when the member's latest acceptance is of an earlier revision, "Please read and accept {name}." for a member who never accepted. On the topics page only, "You can keep posting while you read the new rules." follows the button. No number, date or count appears in it.
- **Placement.** `block.block.socialblue_group_agreements_prompt` in `config/optional`, region `content`, weight -16, under the stock messages block (-17). No visibility conditions.
- **Cache.** The contexts `user` and `route` and the tags (the group, the revision, the rules list, the acceptance list, the membership list) are stated on the build and on the plugin. The plugin level matters: an empty build carries only what the plugin says, so without it the empty answer could be served to someone who needs the prompt. The tests warm the pages before the new rules exist.
- **The landing.** `group_agreements_form_alter()` adds `JoinRedirect::afterBuild` to forms ending `-group_membership_group-join_form`; it appends `JoinRedirect::submit` last on the join button (after Open Social's handler) and on the triggering element's copy. `submit()` sets the redirect to `group_agreements.rules` with the group's id and adds "You've joined {group}. Please read and accept the group rules." only when the group has a current revision. A group with no rules keeps the stock redirect. `JoinRedirect.php` contains no `destination`.
- **The welcome card.** After accepting, `RulesPageController` adds a card below the "Published" line: the welcome's own title, "Tell us what you're curious about, or just say hello." and an "Open welcome discussion" button. The welcome comes from `welcomeFor()` only behind `\Drupal::hasService('localnodes_group_seeds.welcome')`, and only when the node's own `view` access allows the viewer. The card carries the node's cache tags and `node_list`. `group_agreements.info.yml` names no seed module.
- **The pressure check.** `'group_agreements_prompt'` added to `PressureOffTest::ALLOWED_BLOCK_PLUGINS`, in its own commit that lists that one file.

## D-18: branch 22.1-20-first-minutes

Read with `git show origin/22.1-20-first-minutes:...` (never checked out or merged): `22.1-20-PLAN.md` (T1 to T7, "Founder asks", "Out of scope"), `22.1-20-REVIEW-R1.md`, `22.1-20-REVIEW-R2.md` and `.continue-here.md`. The branch is documents only, no code. Every entry step the notes name, and the one taken:

| Step | Decision | Reason |
|------|----------|--------|
| T1, the idea of choosing where a person lands, here landing on the rules page after the stock join form | **taken** | It is the join order of this phase (join first, then the rules). Built as `JoinRedirect` on the stock join form, not as the branch's hook. |
| T1, the landing-gate hook, `afterGate()` and `target()` asking the gate first | deferred | Nothing else would use the gate; it is about a name step, not about rules or the welcome. |
| T2, the name step "What should we call you?" with its prefill | deferred | Sign-in provider name handling, past this phase's boundary. |
| T3, the username made from the name | deferred | Part of the same name handling. |
| T4, the "New member" display-name fallback | deferred | Same. |
| T5, the first landing on home with a tour when no group is marked for everyone | deferred | `FirstLanding` stays unchanged here; the prompt covers members who join any way. |
| T5, the three site tour steps with seen-state and phone handling | deferred | A tour, not an entry step into rules or the welcome. |
| T5, the Site guide link in the help menu | deferred | Not tied to joining or the welcome. |
| T5, the "Take the site tour" links in the account menu and on Get help | deferred | A tour. |
| T6, the tour on any group a member belongs to, with its render element and tip script | deferred | A tour. |
| T6, the "Take the tour" button on the group page | deferred | A tour. |
| T6, the first-group tip ("Read the stream, or use the post box to say hello") | deferred | It overlaps the welcome, which keeps its own body. |
| Founder asks FA-1, the email prefill through a provider consent window | deferred | Provider sign-in, not an entry step into rules or the welcome. |
| Founder asks FA-2, the last name optional | deferred | Part of the name step. |
| Founder asks FA-3, the three site steps and the template landing in the group | deferred | A tour and a landing change in `FirstLanding`. |
| Out of scope, other providers' names, a server check of the provider email, Open Social's email sign-up, starting group steps on joining, changing the sign-in module | not entry steps | Listed by the notes as out of scope; nothing to take. |
| T7, review order | not a step | A plan for its own review. |

Only the first row is taken. The other rows are one bullet in the CONTEXT file's `<deferred>` block (commit `32e8450fa`, that one file).

## Task Commits

1. **Task 1: the prompt** - `4648761f3` (test, written first and run red: 5 errors), `80b9cdd6d` (feat: block, config, `needsAcceptance()`, and the test's fixes), `8b1276ad4` (test: the one `PressureOffTest` line, one file), `a15fd77a1` (test: the no-mail check reworked, see Deviations)
2. **Task 2: the landing** - `32e8450fa` (docs: the D-18 bullet in CONTEXT, one file), `b3e7693c2` (test), `049c6fea3` (feat: `JoinRedirect` and the form alter)
3. **Task 3: the welcome card** - `5a5d5fd6f` (test), `741b8a704` (feat: the controller)

**Plan metadata:** the docs commit that carries this summary and the ROADMAP row follows. `commits: 9` was measured with `git rev-list --count` before it.

## Verification

Runner: the lane's DDEV runner `ln-meetup-setup` with `PHPUNIT_IGNORE_CONTRIB_DEPRECATIONS=1`. Each task's `<automated>` line was run as written (copied out of the plan), on the tree at `741b8a704`:

```
Task 1 (ChangedRulesPromptTest, then PressureOffTest), exit 0:
OK (5 tests, 99 assertions)
OK (1 test, 50 assertions)

Task 2 (JoinRedirectTest), exit 0:
OK (2 tests, 37 assertions)

Task 3 (WelcomeAfterAcceptTest and AcceptRulesFlowTest), exit 0:
OK (6 tests, 162 assertions)
```

Beyond the plan: `PublishRulesTest|HiddenGroupRulesTest|AcceptRulesFlowTest` (the prompt now renders on group pages for anyone behind on the rules, so the classes that go through the module's pages were run again): `OK (10 tests, 356 assertions)`, exit 1 from contrib deprecation notices, no `FAILURES!` or `ERRORS!` line (green by its `OK (` line, as the lane's environment note says for Functional classes).

Red and mutation:
- Task 1, red first: `Tests: 5, Assertions: 75, Errors: 5` (the prompt element not found in four tests, and a missing mail helper in the fifth, fixed in the test before the commit).
- Tasks 2 and 3 were written beside their code, so there was no red run before their test commits. After the green runs, the code was broken and put back (`git checkout --` of those files; the tree is clean): without the form alter's `#after_build` line `testJoiningGroupWithRulesLandsOnItsRules` failed with 'Current page is "/group/1/stream", but "/group/1/rules" expected'; with the welcome card replaced by an empty element `testAcceptingOffersTheWelcomeInAnOpenGroup` failed with 'The text "Say Hello" was not found anywhere in the text of the current page'.

Acceptance criteria, each run:
- Task 1: `'group_agreements_prompt'` in `PressureOffTest` 1; `weight: -16` in the block YAML 1; `countdown|deadline|days left` in the block 0; `git show --stat 8b1276ad4` lists that one file: PASS.
- Task 2: the Deferred block names `first-minutes` (1) and "name step" (1); `git show --stat 32e8450fa` lists `61-CONTEXT.md` only; `group_membership_group-join_form` in the `.module` 1; `destination` in `JoinRedirect.php` 0; `FirstLanding.php` unchanged since `53c0b1bc5`: PASS. The D-18 table is above, one taken row.
- Task 3: `Open welcome discussion` in the controller 1; `hasService('localnodes_group_seeds.welcome')` 1; `localnodes_group_seeds` in `group_agreements.info.yml` 0: PASS.

Lint: `php -l` and `yaml-lint` clean. `phpcs --standard=Drupal,DrupalPractice` over `src/`, the `.module` and the three Functional classes: only the house flag `Do not disable strict config schema checking in tests` (every recipe-site class sets it) and two `\Drupal calls should be avoided in classes` warnings in `RulesPageController`, which the plan's own `hasService` wording asks for.

Word scan of every line added under `html/` since `3be412c1c`: no names, no ruling, phase, plan or requirement ids.

## Did stock print a join message of its own?

No. Read from the page after joining (every message element on it): with rules, the only message was ours ("Status message You've joined Shared care circle. Please read and accept the group rules."); with no rules, the only message was the stream's own "No upcoming events in this group", nothing about joining. Stock's own join text is left as it is (it printed none here).

## Decisions Made

- The prompt hands the node to the provider on node routes; without it a topic inside the group would show no prompt.
- Cache is stated on the plugin as well as the build (T-61-15).
- `JoinRedirect::afterBuild` changes the triggering element's copy of `#submit` too. This comes from reading `FormBuilder::doBuildForm` (the submit handlers are read from that copy after the root form's after-build step); I did not run a button-only version to prove it would fail.
- The landing for an invitation accept is the same as for a direct join, because both use the same form id.
- The measured landing wording is used in the tests: joining again ends on `/group/{id}/stream` (the member is sent to the About page, which sends a member on to the group's stream); a group with no rules lands on `/group/{id}/stream`.

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 1 - Bug] The current-group provider finds no group on a node route**
- **Found during:** Task 1 (reading `CurrentGroupProvider` before writing the block)
- **Issue:** the plan says the provider "also finds the group on a topic or event inside it". With no entity argument it returns NULL when the route has a `node` parameter.
- **Fix:** the block passes the route's node to `getCurrentGroup()`. The topic page case is a test.
- **Files:** `RulesPromptBlock.php`. **Commit:** `80b9cdd6d`

**2. [Rule 2 - Missing critical] Cache metadata on the plugin, not only on the build (T-61-15)**
- **Found during:** Task 1
- **Issue:** a block that returns `[]` carries no `#cache` from its build, so the empty answer for one person could be cached for a member who needs the prompt.
- **Fix:** `getCacheContexts()` and `getCacheTags()` on the plugin, besides the build's own.
- **Files:** `RulesPromptBlock.php`. **Commit:** `80b9cdd6d`

**3. [Rule 1 - Bug in the test] The stock link reads "Create Topic"**
- **Found during:** Task 1 (the first green attempt)
- **Issue:** the plan and the first test said "Create topic". The stock link and block say "Create Topic"; the form's button reads "Create topic". The form takes topic types as checkboxes named `field_topic_type[n]`.
- **Fix:** the test clicks "Create Topic" and fills the form by field name.
- **Commit:** `80b9cdd6d`

**4. [Rule 3 - Blocking] The mail captures see no mail on this site, so the no-mail check counts the queues**
- **Found during:** Task 1 (the check the plan asks for, "read the test mail collector after publishing")
- **Issue:** a control (a mail the site sends) must show the capture works. The first control failed for the set-up mail; core's collector did not see mail sent through Symfony Mailer, and `symfony_mailer_test` saw nothing even for a direct `sendTypedEmail` (the site's `system.mail` interface is the core test collector). A check that cannot fail checks nothing.
- **Fix:** `testPublishingSendsNoMailOrNotice` counts the rows of the advanced queue, the core queue, messages and activity before and after publishing, accepting and showing the prompt, and a control proves the count moves when a person joins a group. It checks what the site queues to send, not the transport.
- **Commit:** `a15fd77a1`. This is a different check from the plan's wording; the prohibition (no email, no notification) is checked, the mailer's own capture is not.

**5. [Process] No red run before the test commits of Tasks 2 and 3**
- The tests were written with their code and committed first, after they had been seen green once. The mutation runs above stand in for the red run.

**Total deviations:** 3 auto-fixed (one Rule 2, two Rule 1), 1 Rule 3 change of check, 1 process note. **Impact:** none on the behaviour asked for.

## Issues Encountered

- A Functional run of `ChangedRulesPromptTest` takes about 9 minutes on the shared runner; `fwrite(STDERR, ...)` in a Functional test makes PHPUnit report an error, so debug lines were thrown out of the test before it was committed.
- A `--filter` naming one method must name its class too (as plan 05 noted); a misspelled method name in a mutation filter ran one test instead of two, caught and rerun.

## Known Stubs

None.

## Look points stock cannot give

- **The prompt's place on the topics page.** The drawing's choice (a) frame puts "You can keep posting while you read the new rules." under the topic list's heading, beside "Create topic". The block sits in the content region above the list. Closest stock part built: Drupal's status message and the stock button. For plan 09's picture pair and one line to the laptop lead; no question.
- **Words for a member who never accepted (D-08a)** and **the welcome's title (D-24):** the card shows the real title "Say Hello", not the drawing's "Welcome to ...". Both are on the owner's look list with the screenshots.

## Threat Flags

None beyond the plan's register:

- T-61-15: the block is empty unless the viewer is a member who needs to accept; contexts `user` and `route` on both plugin and build; the test warms the cache before publishing and then asks as a second member, a visitor and a signed-in outsider.
- T-61-16: the redirect names `group_agreements.rules` and the group's id only; `destination` appears 0 times in `JoinRedirect.php`.
- T-61-17: the prompt is on group pages only; no email, notice or activity is queued (counted, with a control); no number or date in its words.
- T-61-18: nothing in the prompt, the block or the card reads acceptance for an access answer; the test saves a topic while the prompt shows.
- No package was installed.

## User Setup Required

None.

## Existing-site leg

The block config is `config/optional`, so it installs where the theme is installed, on a fresh install with the meetup recipe. A site moved to the new image already has `group_agreements` only if the module was on before; there, `drush updatedb -y && drush cr` registers the new block plugin, the form alter and the controller, but the block's placement config is not imported (no config import, and no update hook, as the project rule says), so a moved site shows no prompt until its block is placed. The existing-site leg of the walk (plan 09) reads this back; no existing-site check was run in this plan.

## STATE.md

Not touched, as the concurrent-phases rule says: no STATE verb was run, no decision was added and `state.json` was not edited. The ROADMAP progress row is updated with `roadmap update-plan-progress`. REQUIREMENTS.md was left alone: `requirements.ready-ids` returned JOIN-02, JOIN-04 and JOIN-05 as blocked, because later plans of this phase declare them too.

## Next Phase Readiness

- Plan 07 onward can rely on: `RulesRepository::needsAcceptance()`, the block id `socialblue_group_agreements_prompt` (css id `block-socialblue-group-agreements-prompt`), the join landing, the card (`Open welcome discussion`) and the measured landings (join again and the no-rules landing both end on `/group/{id}/stream`).
- Plan 09's walk: a moved site gets no prompt block (see above); a fresh site does.

## Self-Check: PASSED

- Created files exist: `RulesPromptBlock.php`, the prompt block YAML, `JoinRedirect.php`, `ChangedRulesPromptTest.php`, `JoinRedirectTest.php` and `WelcomeAfterAcceptTest.php`, each found on disk.
- Commits `4648761f3`, `32e8450fa`, `80b9cdd6d`, `8b1276ad4`, `b3e7693c2`, `5a5d5fd6f`, `a15fd77a1`, `049c6fea3` and `741b8a704` are ancestors of HEAD.

---
*Phase: 61-join-and-welcome*
*Completed: 2026-11-29*
