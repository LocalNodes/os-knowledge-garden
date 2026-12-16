---
phase: 61-join-and-welcome
plan: 14
subsystem: group_agreements
tags: [drupal, forms, inline-form-errors, accessibility, open-social, gap-closure]

requires:
  - phase: 61-join-and-welcome
    provides: "The accept form (plan 09) and the rules pages' own frame and headings (plan 12)"
provides:
  - "An unticked or refused accept shows one stock top message with the box's label linked to the box, and one plain line directly under the box, tied to the box for screen readers"
  - "'Accept rules' is the main (filled) button"
  - "AcceptErrorTest: counts, texts, ties and order of both lines; the rules-changed path; the button kind"
affects: [61-19 (UAT re-test of tests 3 and 6), walk of the cut]

actuals:
  tokens: 9000
  tasks: 2
  commits: 2
  plan_head_before: 0726984788065f9bd9ce0bb9b7345cb02a6d83c4
  plan_head_after: cb3f6eafed2bae558b1ef5be6b41cbae3efc9388

tech-stack:
  added: []
  patterns:
    - "#error_no_message on the box plus a validateForm() that prints the top message and adds the line under the box (stock Inline Form Errors parts, no template or CSS change)"

key-files:
  created:
    - html/modules/custom/group_agreements/tests/src/Functional/AcceptErrorTest.php
  modified:
    - html/modules/custom/group_agreements/src/Form/AcceptRulesForm.php

key-decisions:
  - "The line added in validateForm() carries its own #parents and #array_parents: core's form error handler walks every child of the form after validation and reads #parents from each (FormErrorHandler.php line 166, FormState::getError reads them), so a child added late without them stops the page with 'Undefined array key #parents'"
  - "validateForm() no longer returns early when the group has no rules; it takes the same shape for that refusal too, so every error on the box (no rules, rules changed, unticked) is shown the same way"

patterns-established:
  - "A refusal shown as two lines: stock status message with a link to the field, and a help-block text-danger line under the field with aria-describedby and aria-invalid on the field"

requirements-completed: [JOIN-03]

coverage:
  - id: D1
    description: "An unticked accept shows exactly one top error message with the label linked to the box and no 'error has been found' summary"
    requirement: JOIN-03
    verification:
      - kind: e2e
        ref: "html/modules/custom/group_agreements/tests/src/Functional/AcceptErrorTest.php#testUntickedAcceptShowsTheDrawnError"
        status: pass
    human_judgment: false
  - id: D2
    description: "One plain line under the box, once, above the 'You're agreeing to' line, tied to the box by aria-describedby, with no bubble and no close mark"
    requirement: JOIN-03
    verification:
      - kind: e2e
        ref: "html/modules/custom/group_agreements/tests/src/Functional/AcceptErrorTest.php#testUntickedAcceptShowsTheDrawnError"
        status: pass
    human_judgment: false
  - id: D3
    description: "The rules-changed refusal takes the same two-line shape with its own words and saves nothing"
    requirement: JOIN-03
    verification:
      - kind: e2e
        ref: "html/modules/custom/group_agreements/tests/src/Functional/AcceptErrorTest.php#testRulesChangedWhileReadingTakesTheSameShape"
        status: pass
    human_judgment: false
  - id: D4
    description: "'Accept rules' is the main (filled) button"
    requirement: JOIN-03
    verification:
      - kind: e2e
        ref: "html/modules/custom/group_agreements/tests/src/Functional/AcceptErrorTest.php#testAcceptRulesIsTheMainButton"
        status: pass
    human_judgment: false
  - id: D5
    description: "The error and the button look like the approved drawing's 'unchecked' frame in a browser"
    requirement: JOIN-03
    verification: []
    human_judgment: true
    rationale: "The tests prove structure, text and order; whether the stock alert and the help-block line look like the drawn frame is a picture comparison the UAT re-test makes."

duration: 75min
completed: 2026-11-29
status: complete
commits: 2
plan_head_before: 0726984788065f9bd9ce0bb9b7345cb02a6d83c4
plan_head_after: cb3f6eafed2bae558b1ef5be6b41cbae3efc9388
---

# Phase 61 Plan 14: The accept form's drawn error and main button Summary

**An unticked accept now shows one stock top message with "I agree to the group rules" linked to the box and one plain "Agree to the group rules to save your acceptance." line directly under it, tied to the box by aria-describedby, and "Accept rules" is the main button.**

## Performance

- **Duration:** about 75 min (most of it the Functional runs, 2 to 10 minutes each on a loaded machine)
- **Completed:** 2026-11-29
- **Tasks:** 2
- **Files modified:** 2 (one form class, one new Functional class)

## Accomplishments

- UAT test 6: the box is marked `#error_no_message`, so Inline Form Errors neither lists it in its "1 error has been found" summary nor prints its bordered bubble with the close mark. `validateForm()` reads the box's error and prints one stock error message (`<a href="#edit-agree">I agree to the group rules</a>: <words>`), adds the `p#group-agreements-accept-error` line (classes `help-block text-danger`) under the box, and sets `aria-describedby` to the line and the hint and `aria-invalid="true"` on the box.
- The "You're agreeing to ..." line moved from the box's `#description` to its own `p#group-agreements-accept-hint` (`help-block`), so the order is box, error line, hint, button.
- The same code runs for every error on the box: no written rules, rules changed while reading, unticked.
- UAT test 3, accept part: the submit has `#button_type` `primary` and renders with `btn-primary`.

## Task Commits

1. **Task 1 (tracer): unticked accept shows one linked top message and one plain line** - `da0061a55` (feat)
2. **Task 2: rules-changed refusal tested in the same shape; Accept rules is the main button** - `cb3f6eafe` (feat)

`git show --stat --format=` of each lists only `AcceptRulesForm.php` and `AcceptErrorTest.php`.

## Rendered text (from the test's page)

Unticked submit, as the test reads it from the page the member gets back:

- Top message (the stock status message, its own close mark removed from the comparison): `I agree to the group rules: Agree to the group rules to save your acceptance.` with one link, text "I agree to the group rules", href `#edit-agree`.
- Line under the box (`#group-agreements-accept-error`): `Agree to the group rules to save your acceptance.`, no button, no `.close`.
- Page text has neither "error has been found" nor "errors have been found"; no `.form-item--error-message`; exactly one `.alert-danger`.
- Box: `aria-describedby="group-agreements-accept-error group-agreements-accept-hint"`, `aria-invalid="true"`.

Rules changed while reading: top message `I agree to the group rules: The rules changed while you were reading. Please read the new rules.` and the same words on the line; no acceptance row for either revision.

The stock top message keeps Open Social's own dismiss mark (a stock status-message feature). The plan's "no close mark" applies to the line under the box, and that is what the test asserts.

## Test runs (lane runner; Functional classes, one per run)

Red runs:

- Task 1, before the change: `AcceptErrorTest` `FAILURES! Tests: 1, Assertions: 17, Failures: 1.` ("Exactly one element carries the error alert class. Failed asserting that actual size 2 matches expected size 1": the summary and the bubble.)
- Task 2, before the button change: `AcceptErrorTest` `FAILURES! Tests: 3, Assertions: 81, Failures: 1.` The failing test was `testAcceptRulesIsTheMainButton` ("Failed asserting that 'button js-form-submit form-submit btn js-form-submit' contains \"btn-primary\""). The rules-changed test was already green after Task 1, because the same code in `validateForm()` serves every error on the box.

Green runs after both tasks (last lines; each class exits 1 on contrib deprecation notices, so green means an `OK (` line and no `FAILURES!` or `ERRORS!` line):

- `AcceptErrorTest`: `OK (3 tests, 81 assertions)`
- `AcceptRulesFlowTest`: `OK (3 tests, 97 assertions)`
- `PublishRulesTest`: `OK (5 tests, 189 assertions)`
- `JoinRedirectTest`: `OK (2 tests, 37 assertions)`

## Decisions Made

See `key-decisions` above. Nothing was added to STATE.md (lane rule, see below).

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 1 - Bug] The late-added error line broke the page without parents**
- **Found during:** Task 1 (first green attempt)
- **Issue:** the plan adds `agree_error` to `$form` in `validateForm()`; core's form error handler then visits that new child and `FormState::getError()` fails with "Undefined array key #parents".
- **Fix:** the element carries `#parents` and `#array_parents` of `['agree_error']`.
- **Files modified:** `AcceptRulesForm.php`
- **Committed in:** `da0061a55`

**2. [Rule 1 - Bug] The "no rules yet" refusal returned before the shared shape**
- **Found during:** Task 1
- **Issue:** `validateForm()` returned early for a group with no written rules, so that refusal (set on the same box) would have shown nothing at all now that the box suppresses its own error.
- **Fix:** the early `return` became an `if / elseif`; the shared block after it handles all three refusals. Not covered by a test of its own (the page offers no accept form when a group has no rules; the plan's tests do not reach it).
- **Files modified:** `AcceptRulesForm.php`
- **Committed in:** `da0061a55`

**3. [Test detail] The top message comparison drops Open Social's own close mark**
- **Found during:** Task 1
- **Issue:** the stock top message ends with its dismiss mark, so a strict text comparison needs it removed.
- **Fix:** the test strips "Error message" and the mark from the text before comparing; the plan only forbids a close mark on the line under the box.
- **Files modified:** `AcceptErrorTest.php`

---

**Total deviations:** 2 auto-fixed bugs (Rule 1) and one test detail.
**Impact on plan:** none on scope; the same two files.

## Issues Encountered

- My first regression run used a 280-second limit that was too short for a loaded machine (the first class took 9.5 minutes); the runs were repeated without the limit and all passed.
- Stock cannot give: nothing needed. The top message is the stock error message and the two lines use Open Social's `help-block` and `text-danger` classes; no template, CSS, core, Open Social or contrib change.

## Known Stubs

None.

## Threat Flags

None. No new route, access path or file access; the code only changes how the existing refusals are displayed. T-61-35: `#required`, the revision check and the "current user only" accept are unchanged, and both refusal tests assert no acceptance row. T-61-36: the top message is built with `t()` (`@` placeholders escape, the `:` URL is `#` plus the box's own id) and the line's text goes through `Html::escape()`.

## User Setup Required

None - no external service configuration required.

## Not touched (lane rules)

- `STATE.md` and `state.json` were not touched (concurrent phases); the stop point is "61-14 complete".
- No `hook_update_N`, no entrypoint change, no `config/sync`, no push.
- The funds-off check script finds the box by its label and the error by its text; both are unchanged.

## Next Phase Readiness

Plan 19 re-tests UAT tests 3 and 6 against the drawing. The picture comparison of the stock alert and the help-block line with the drawn "unchecked" frame is the one thing the tests do not prove (coverage D5).

## Self-Check: PASSED

- `html/modules/custom/group_agreements/src/Form/AcceptRulesForm.php`: found
- `html/modules/custom/group_agreements/tests/src/Functional/AcceptErrorTest.php`: found
- Commits `da0061a55` and `cb3f6eafe`: on HEAD

---
*Phase: 61-join-and-welcome*
*Completed: 2026-11-29*
