---
phase: 61-join-and-welcome
plan: 15
subsystem: ui
tags: [drupal, group-agreements, publish-form, stock-card, buttons, gap-closure]

requires:
  - phase: 61-join-and-welcome
    provides: "Plan 12's page_title heading at the top of the publish form and the acceptance list"
provides:
  - "The publish form's fields sit in one stock card headed New rules, in the order How the group agreed, Rules name, Rules, What changed"
  - "The acceptance sentence sits after the fields, just above the buttons"
  - "Publish rules is the stock primary button; Cancel and Back to rules are stock bordered buttons"
  - "PublishFormLayoutTest"
affects: [61-18, 61-19]

actuals:
  tokens: 3900
  tasks: 2
  commits: 2

tech-stack:
  added: []
  patterns:
    - "A form's fields in one stock card: container.card holding a fieldset.card__block (flat values, no #tree)"
    - "wrapper class field--widget-string-textarea for Open Social's taller long-text box"

key-files:
  created:
    - html/modules/custom/group_agreements/tests/src/Functional/PublishFormLayoutTest.php
  modified:
    - html/modules/custom/group_agreements/src/Form/PublishRulesForm.php
    - html/modules/custom/group_agreements/src/Controller/AcceptanceListController.php

key-decisions:
  - "The What-changed guard in validateForm reads $form['new_rules']['fields']['change_summary'], same meaning as before"
  - "The Rules box height: the closest stock part (106 px minimum height) is built; the drawing's 210 px is named as stock cannot give"

requirements-completed: [JOIN-03]

duration: 75min
completed: 2026-11-30
status: complete
plan_head_before: 7b5188ada6a1495f1b82ed94e69dc586e84579e1
plan_head_after: a6a4e20aeaadd61c6b33e829fa300e319432f121
commits: 2

coverage:
  - id: D1
    description: "The publish form shows one stock card headed New rules with the labels in the drawn order (no What changed for the first rules), the acceptance sentence after the fields and before the main button, and the stock taller-box wrapper on the Rules box"
    requirement: JOIN-03
    verification:
      - kind: integration
        ref: "html/modules/custom/group_agreements/tests/src/Functional/PublishFormLayoutTest.php#testNewRulesCardOrderAndSentence, #testFirstRulesHaveNoWhatChanged"
        status: pass
    human_judgment: false
  - id: D2
    description: "A later revision still publishes with its What changed line and is refused without it, with the guard reading the field at its new place"
    requirement: JOIN-03
    verification:
      - kind: integration
        ref: "html/modules/custom/group_agreements/tests/src/Functional/PublishFormLayoutTest.php#testLaterRevisionStillPublishesAndNeedsWhatChanged; PublishRulesTest#testLaterRevisionNeedsWhatChangedAndMembersReadItFirst"
        status: pass
    human_judgment: false
  - id: D3
    description: "Publish rules is the primary button; Cancel and Back to rules carry btn and btn-default and lead to /group/{id}/rules"
    requirement: JOIN-03
    verification:
      - kind: integration
        ref: "html/modules/custom/group_agreements/tests/src/Functional/PublishFormLayoutTest.php#testPublishAndCancelButtonKinds, #testBackToRulesIsABorderedButton"
        status: pass
    human_judgment: false
  - id: D4
    description: "That the card, the sentence place and the buttons look like the drawing at 1280 and 390 (the Functional tests read markup, not the layout), and the Rules box is shorter than the drawing's 210 px"
    verification: []
    human_judgment: true
    rationale: "Layout is read by the walk and a look at its pictures; this plan did not run the walk. The box height is a stock gap, named below."
---

# Phase 61 Plan 15: The publish form's card, order and buttons Summary

**The organiser's publish form puts its four fields in one stock "New rules" card in the drawn order, with the acceptance sentence above the buttons, Publish rules as the primary button, and Cancel and Back to rules as bordered buttons.**

## Performance

- **Duration:** about 75 min (most of it Functional runs of 6 to 22 minutes)
- **Tasks:** 2
- **Files modified:** 3 (two classes changed, one test class added)

## Accomplishments

- `PublishRulesForm::buildForm()` keeps the plan-12 `heading` first, then `new_rules` (container, class `card`) holding `fields` (fieldset titled "New rules", class `card__block`) with `agreement_note`, `name`, `body`, and `change_summary` (later revisions only). The `intro` sentence comes after the card, before `actions`. Field names, titles, descriptions, required flags and messages are unchanged; the form is not `#tree`, so values stay flat.
- The What-changed guard in `validateForm()` read `$form['change_summary']`, which no longer exists at the top after nesting and would have blocked every later revision; it now reads `$form['new_rules']['fields']['change_summary']` (threat T-61-37).
- `body` carries `#wrapper_attributes` class `field--widget-string-textarea`, which gives Open Social's taller long-text box.
- The submit has `#button_type` `primary`; the Cancel link and the list's Back to rules link carry `btn btn-default`. Routes and words unchanged (both lead to `/group/{id}/rules`).

## Stock cannot give: the Rules box height

The drawing's Rules box is 210 px tall. Stock cannot give that without a theme change:

- `html/profiles/contrib/social/themes/socialbase/templates/form/textarea.html.twig` line 22 drops the `rows` attribute (`removeAttribute('rows')`), so `#rows` has no effect.
- `html/profiles/contrib/social/themes/socialbase/assets/css/form-controls.css` lines 100-102 set `height: auto` on `form:not(.layout-builder-configure-block) textarea.form-control`.
- The only taller plain text box in stock is on lines 170-173 of the same file: `.field--widget-string-textarea .form-textarea` gets `min-height: 106px`.

The closest stock part (the 106 px box, through the wrapper class) was built. No theme, CSS or template file was changed and no stock was patched. For the look layer's list: the Rules box is about 106 px, not 210 px.

## Task Commits

1. **Task 1 (tracer): the New rules card, field order and sentence place** - `a5dbf0012` (feat)
2. **Task 2: button kinds on the publish form and the list** - `a6a4e20ae` (feat)

**Plan metadata:** the docs commit that follows this file.

## Test runs

Runner: the lane's DDEV runner with `PHPUNIT_IGNORE_CONTRIB_DEPRECATIONS=1`. Every run exited 1 on contrib deprecation notices only; each is green by the `OK (` line with no `FAILURES!` or `ERRORS!` line.

Red runs (before the change):

- Task 1, `--filter PublishFormLayoutTest` (3 methods): `ERRORS!` / `Tests: 3, Assertions: 50, Errors: 2.` `testNewRulesCardOrderAndSentence` and `testFirstRulesHaveNoWhatChanged` failed with `ElementNotFoundException: Element matching xpath "//div[contains(... ' card ')]//fieldset[contains(... ' card__block ')][legend/span[normalize-space()='New rules']]" not found.` `testLaterRevisionStillPublishesAndNeedsWhatChanged` passed before and after.
- Task 2, the two new methods: `FAILURES!` / `Tests: 2, Assertions: 36, Failures: 2.` `Failed asserting that 'button js-form-submit form-submit btn js-form-submit' contains "btn-primary".` and `Failed asserting that an array contains 'btn'.`

Green runs (after):

- Task 1, `--filter 'PublishFormLayoutTest|PublishRulesTest|RulesPagesFrameTest'`: `OK (12 tests, 345 assertions)`.
- Task 2, `--filter 'PublishFormLayoutTest|PublishRulesTest'`: `OK (10 tests, 288 assertions)`.
- After both tasks, `--filter RulesPagesFrameTest`: `OK (4 tests, 100 assertions)`.

## Decisions Made

- The wrapper class on the textarea (not a heavier custom height) is the way to get stock's taller box; `#rows` stays as it was.
- Task 2's red run was done on the two new methods only to save a 6-minute full run; the later green runs cover the whole class.

## Deviations from Plan

None - plan executed exactly as written.

## Issues Encountered

None. One shell command with an `rm -f $S/*.done` was refused by the safety check before it ran; it only cleared a run marker, so it was dropped and the commands re-run without it.

## State

STATE.md and state.json were not touched (concurrent phases: lane rule). No state verb was run. ROADMAP.md was updated with `roadmap update-plan-progress` only. 61-UAT.md was not edited (plan 19 does).

## Threat Flags

None - no new route, access path or schema; access to both routes is unchanged.

## Known Stubs

None.

## Next Phase Readiness

Ready for the plans that re-walk the cut (look at the publish card at 1280 and 390, and the 106 px box against the drawing).

## Self-Check: PASSED

- `PublishFormLayoutTest.php` exists; commits `a5dbf0012` and `a6a4e20ae` are ancestors of HEAD; `git show --stat` of the task 2 commit lists only the form, the controller and the test; no unexpected deletions.
