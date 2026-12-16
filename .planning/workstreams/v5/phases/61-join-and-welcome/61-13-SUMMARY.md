---
phase: 61-join-and-welcome
plan: 13
subsystem: ui
tags: [drupal, group-agreements, stock-cards, status-messages, gap-closure]

requires:
  - phase: 61-join-and-welcome
    provides: "The rules page with its own heading and the tab strip (plan 12), the accept form's error and main button (plan 14), the information-message prompt and join message (plan 16)"
provides:
  - "The rules page's name, lead-in line, rules text, Published line and accept form in one stock card; the welcome in a second stock card after accepting; no empty card"
  - "The earlier-acceptance line on the rules page is the stock information message"
  - "The 'Your acceptance' panel's content inside the stock card block"
  - "RulesPageCardsTest (five tests)"
affects: [61-17, 61-18, 61-19]

actuals:
  tokens: 4986
  tasks: 2
  commits: 2

tech-stack:
  added: []
  patterns:
    - "Stock card on a page's main column: a container with class card holding a container with class card__block, no CSS of our own"
    - "Group label shown through an @ placeholder of t(), so it stays plain text"

key-files:
  created:
    - html/modules/custom/group_agreements/tests/src/Functional/RulesPageCardsTest.php
  modified:
    - html/modules/custom/group_agreements/src/Controller/RulesPageController.php
    - html/modules/custom/group_agreements/src/Plugin/Block/AcceptancePanelBlock.php

key-decisions:
  - "The welcome card is built from welcomeCard()'s own elements when it has a title; when it has none the cache-only array is passed through unchanged, so no empty card is drawn and node_list still bubbles"
  - "The page's earlier-acceptance line uses message type info with the stock heading 'Informative message'"

requirements-completed: [JOIN-03, JOIN-05]

duration: 95min
completed: 2026-11-30
status: complete
plan_head_before: 90aeaabc2a395ba2c034f4d382d3db8c90bc8f0b
plan_head_after: 745085b30def0f3aa9e74afe71e13cfeb8d8ac14
commits: 2

coverage:
  - id: D1
    description: "The rules page in every state shows 'These are the rules for taking part in {group}.' under the name (and under What changed and the agreement line) and above the rules text, group name as plain text (UAT test 5)"
    requirement: JOIN-03
    verification:
      - kind: integration
        ref: "html/modules/custom/group_agreements/tests/src/Functional/RulesPageCardsTest.php#testRulesSitInOneCardWithTheLeadIn, #testChangedRulesKeepTheLeadInUnderWhatChanged"
        status: pass
    human_judgment: false
  - id: D2
    description: "The rules and accept form sit in one stock card, the welcome in its own card after accepting, no empty card without a welcome (UAT test 9)"
    requirement: JOIN-05
    verification:
      - kind: integration
        ref: "html/modules/custom/group_agreements/tests/src/Functional/RulesPageCardsTest.php#testWelcomeSitsInItsOwnCard"
        status: pass
    human_judgment: false
  - id: D3
    description: "The earlier-acceptance line is a stock information message (alert-info), not a success message"
    requirement: JOIN-03
    verification:
      - kind: integration
        ref: "html/modules/custom/group_agreements/tests/src/Functional/RulesPageCardsTest.php#testEarlierAcceptanceIsAnInformationMessage"
        status: pass
    human_judgment: false
  - id: D4
    description: "The 'Your acceptance' panel holds its heading, record and state line in the stock card block (UAT test 4, padding part)"
    requirement: JOIN-03
    verification:
      - kind: integration
        ref: "html/modules/custom/group_agreements/tests/src/Functional/RulesPageCardsTest.php#testYourAcceptanceHasTheCardBlock"
        status: pass
    human_judgment: false
  - id: D5
    description: "That the cards and the panel padding look like the drawing at 1280 and 390"
    verification: []
    human_judgment: true
    rationale: "The Functional tests read markup, not layout; the walk's pictures (plan 18) and a look settle the look. This plan did not run the walk."
---

# Phase 61 Plan 13: Rules cards, lead-in line and panel padding Summary

**The rules page now draws the rules in one stock card with the "These are the rules for taking part in {group}." line under the name, the welcome in a second card, the earlier-acceptance line as the stock information message, and "Your acceptance" inside the stock card block.**

## Performance

- **Duration:** about 95 min, most of it Functional runs (2 to 10 min a class)
- **Completed:** 2026-11-30
- **Tasks:** 2 (tracer, then auto; both TDD)
- **Files modified:** 3 (one new)

## Accomplishments

- UAT test 5: `RulesPageController::view()` adds a `lead_in` paragraph after the name, "What changed" and the agreement line, before the rules text, in every state. The group's label goes through the `@group` placeholder of `t()`, so `Corner & <b>garden</b>` shows as text and the response holds no `<b>garden</b>`.
- UAT test 9: a `rules` container (class `card`) holding a `block` container (class `card__block`) carries the name, the change lines, the agreement line, the lead-in, the rules text, the Published line and the accept form. After accepting, the welcome (title, line, "Open welcome discussion") is a second `card` with its own `card__block`; with no welcome, or one the viewer may not open, the cache-only array is kept and no card is drawn. Plan 14's and plan 16's work in `AcceptRulesForm` and the join message is untouched.
- Nearby, same file: the earlier-acceptance line is `#message_list` and `#status_headings` keyed `info` (heading "Informative message"), so it renders as `alert-info`, as the drawing's changed frame draws it.
- UAT test 4, padding: `AcceptancePanelBlock::build()` puts the heading, the record and the state line inside one `card__block` container; the outer array keeps its `#cache`.

## Task Commits

1. **Task 1: the rules in one stock card with the lead-in (tracer)** - `d88c5053b` (feat)
2. **Task 2: the welcome card, the information message and the panel's card block** - `745085b30` (feat)

**Plan metadata:** the docs commit that carries this file and ROADMAP.md.

## UAT test 4: what stock cannot give (named, not built, no stock file changed)

Built: the stock padding (`card__block`, `padding: 1.25rem` at `html/profiles/contrib/social/themes/socialbase/assets/css/cards.css` line 42) inside the side column. Two parts of test 4 are not stock and were not built:

1. **The gap between the acceptance card and the card above at 1280.** In the sky layout the side column is one merged card, and its blocks are separated by a stock divider line, not a gap: `html/profiles/contrib/social/themes/socialblue/templates/layout/page--sky.html.twig` lines 68-72 (`content-merged--sky--complementary card` wrapping `complementary_top` and `complementary_bottom`) and `html/profiles/contrib/social/themes/socialblue/assets/css/cards--sky.css` lines 68-76 (the `:after` line on every block but the last). A separate card with a gap would need a theme change. Closest stock built: the panel's own content padded in the merged card, below the stock divider.
2. **The card's place on a phone (under the rules, not above them).** Below 900 px the side column comes before the tabs and the content: `html/profiles/contrib/social/themes/socialblue/assets/css/layout--sky.css` lines 109-115 (`.region--complementary` `order: 0`, `.region--content` after it). The side column's bottom region is hidden on a phone: `html/profiles/contrib/social/themes/socialbase/assets/css/layout.css` lines 82-84 (`.region--complementary-bottom { display: none; }`). Moving the panel under the rules on a phone needs a theme change. Closest stock built: the panel stays in the side column with the card padding.

For the picture-pair list of the look layer (plan 18 and the journey lead): these two are the "look points stock cannot give" for the rules page's side card; the drawing frames are the lead-handoff questions file `phase-61-group-rules-drawing.html`.

## Red runs (before the changes)

- Task 1, `RulesPageCardsTest` at HEAD, no controller change: both methods failed on "The main column holds one card block. Failed asserting that actual size 0 matches expected size 1." `Tests: 2, Assertions: 32, Failures: 2.`
- Task 2, after adding three methods, before the changes: `testWelcomeSitsInItsOwnCard` "After accepting there are two cards. Failed asserting that actual size 1 matches expected size 2."; `testEarlierAcceptanceIsAnInformationMessage` "The line is inside one information message. Failed asserting that actual size 0 matches expected size 1."; `testYourAcceptanceHasTheCardBlock` error "Element matching css "[id="block-socialblue-group-agreements-acceptance"] .card__block" not found." `Tests: 5, Assertions: 103, Errors: 1, Failures: 2.` (the two Task 1 methods stayed green).

## Test runs after the changes (Functional; one class per run, lane runner, `PHPUNIT_IGNORE_CONTRIB_DEPRECATIONS=1`; green = an `OK (` line and no `FAILURES!`/`ERRORS!`)

The runner line ran the Functional classes in web mode on its own here (the filter matches classes under `tests/src/Functional/`), so no `PHPUNIT_MODE` override was needed; each run printed an `OK (` line and none printed "No tests executed".

- Task 1: `RulesPageCardsTest`: `OK (2 tests, 53 assertions)`; `PublishRulesTest`: `OK (5 tests, 189 assertions)`; `AcceptRulesFlowTest`: `OK (3 tests, 97 assertions)`; `ChangedRulesPromptTest`: `OK (6 tests, 122 assertions)`
- Task 2: `RulesPageCardsTest`: `OK (5 tests, 118 assertions)`; `PublishRulesTest`: `OK (5 tests, 189 assertions)`; `WelcomeAfterAcceptTest`: `OK (3 tests, 65 assertions)`; `ChangedRulesPromptTest`: `OK (6 tests, 122 assertions)`
- Extra, after Task 2: `RulesPagesFrameTest`: `OK (4 tests, 100 assertions)`; `AcceptRulesFlowTest`: `OK (3 tests, 97 assertions)`

## Files Created/Modified

- `html/modules/custom/group_agreements/src/Controller/RulesPageController.php` - rules card with the lead-in, welcome card, information message type.
- `html/modules/custom/group_agreements/src/Plugin/Block/AcceptancePanelBlock.php` - panel content inside a `card__block` container.
- `html/modules/custom/group_agreements/tests/src/Functional/RulesPageCardsTest.php` - five tests (card order and escaping in the first and changed states, welcome card and its absence, information message, panel card block).

## Decisions Made

- The welcome card reuses `welcomeCard()`'s own elements and its `#cache`, so the existing method and its callers' words (title, line, button) stay as built.
- Both new containers set no CSS or template: only `card` and `card__block`, as the plan says.

## Deviations from Plan

**1. [Rule 1 - Formatting] Indentation of the no-rules branch**
- **Found during:** Task 1
- **Issue:** The `heading` element in the no-rules branch of `view()` was indented one level too shallow (left by plan 12), in a method this task was already changing.
- **Fix:** Re-indented those four lines; no behaviour change.
- **Files modified:** `RulesPageController.php`
- **Committed in:** `d88c5053b`

**Total deviations:** 1 (whitespace in our own code). **Impact:** none.

## Issues Encountered

- A Functional class takes 2 to 10 minutes, so the plan's one combined run per task was run as one class per run in a background script, as the brief says.

## Not done here

- The walk (1280 and 390, fresh-kind and existing-site legs) was not run; the Functional tests read markup. Whether the cards and padding match the drawing is for plan 18's pictures. No walk-pages lines were added by this plan.
- `61-UAT.md` was not edited (plan 19 does that).
- STATE.md and state.json were not touched (lane rule for concurrent phases); ROADMAP.md was updated with `roadmap update-plan-progress` only. Stop point: plan 61-13 complete.

## Threat Flags

None. T-61-33 (stored markup in the lead-in) is mitigated by the `@group` placeholder and the escaped-name assertion; T-61-34 (cache) by keeping the outer `#cache` on both builds and the cache-only welcome array, with the existing per-member tests rerun and green.

## Self-Check: PASSED

- Files exist: the controller, the panel block and `RulesPageCardsTest.php` (checked below).
- Commits `d88c5053b` and `745085b30` are on the branch; `commits: 2` is measured from the recorded base `90aeaabc2`.
- Added lines in code and tests carry no planning ids or ruling words (scan printed 0 lines).
