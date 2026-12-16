---
phase: quick-261207-5i6
verified: 2026-12-07T11:35:00Z
status: passed
score: 6/6 must-haves verified
covered_files:
  - ".planning/workstreams/v5/quick/261207-5i6-refused-rules-form-carries-only-the-revi/261207-5i6-PLAN.md"
  - ".planning/workstreams/v5/quick/261207-5i6-refused-rules-form-carries-only-the-revi/261207-5i6-SUMMARY.md"
  - "html/modules/custom/group_agreements/src/Form/AcceptRulesForm.php"
  - "html/modules/custom/group_agreements/tests/src/Kernel/AcceptReadRevisionTest.php"
covered_digest: "v4:sha256:2a4c59d68cb9c5d70f2f46db2a766b7ab48aed7938739c73f575f4e78c0d20fe"
behavior_unverified: 0
---

# Quick 261207-5i6 Verification Report

**Goal:** After a "rules changed" refusal, the refused rules form carries only the revision its own page shows (the one passed to buildForm), with that revision's token, never a newer one read at validation. Everything else unchanged. A deterministic Kernel test proves it.
**Status:** passed. **Re-verification:** No.

## Observable Truths

| # | Truth | Status | Evidence |
|---|-------|--------|----------|
| 1 | Refused form carries the shown revision and its token, never the current one | VERIFIED | `AcceptRulesForm.php`: `buildForm()` sets `shown_rules_id` from `$rules->id()`. The stale branch of `validateForm()` writes `rules_id['#value']` and `tokenFor(group, shown id)` from `$form_state->get('shown_rules_id')`. No `$current` is used there. |
| 2 | Stale detection and words unchanged | VERIFIED | The diff leaves the `elseif ((int) rules_id !== (int) $current->id())` condition and the `setErrorByName` line untouched. Only the comment and the two `#value` lines changed. |
| 3 | Token check (`carriedRules`), same-group check, history and duplicate handling (`accept()`), and the success path unchanged | VERIFIED | `git diff f0c6433c4 HEAD` touches only `buildForm()` (+3 lines, one of them code) and the stale branch. `submitForm`, `carriedRules` and `RulesRepository` have no hunks. |
| 4 | Deterministic Kernel test through the normal form path; red on f0c6433c4; mutant caught | VERIFIED | The new `testRefusedFormCarriesOnlyTheRevisionItShows` uses `submitThroughFormBuilder` (form_builder `submitForm`) and `shownForm`, with no clocks. The red report (run-20261207T111031Z-2552019) shows only this method FAILED, on the pinned message, with the other 6 ok. The mutant report (run-20261207T111124Z-2556605) shows the same single failure and message. I did not re-run the mutant myself because the task forbids editing code. I checked the two JUnit reports and the log tails instead. |
| 5 | Prior regressions stay green (6 existing methods unchanged) | VERIFIED | The test diff has 0 removed lines (one 43-line addition). My re-run of the file: 7 tests, 283 assertions, 0 failures (run-20261207T112823Z-2628789). |
| 6 | Role/path Functional cases and the module's Kernel tests green | VERIFIED | `round3-suite.log` has rc=0: 24 units, 57 tests, 0 failures, 0 errors. The JUnit report has 57 testcases (the per-class counts sum to 57), none failing. They include the AcceptRulesFlow, AcceptError, ChangedRulesPrompt, WelcomeAfterAccept, JoinRedirect and HiddenGroupRules Functional tests. |

## Scope and hygiene

- Commits since f0c6433c4: exactly two, test first (18e3610d4), then fix (6efd57905). Files changed are exactly the two planned files. No STATE.md or state.json was touched.
- The word scan of added lines for ids and names found 0 hits.
- The working tree has no modifications to the module (only the untracked task directory).
- Anti-patterns: no TODO, FIXME or stub markers added.

## Data-flow and wiring

`shown_rules_id` is set in `buildForm()` and read in `validateForm()` on the same `FormState` object. The test shows this works on the form_builder path, where `submitForm` builds, validates and submits on one state. In the real HTTP path `RulesPageController::view()` passes its already-loaded `$rules` to `getForm(...)`. I read this in the plan's cited source, not by running it, which matches the SUMMARY's own caveat. The key is set on every build, so a rebuilt POST form also has it.

## Residual notes (non-blocking)

- The mutant run is verified from the saved JUnit report and log, not independently re-executed, because editing code was disallowed.
- A POST handled by a form state that never ran `buildForm()` is not reachable through the controller. This was not examined further.

## Human verification

None required.

---

_Verified: 2026-12-07_
_Verifier: Claude (gsd-verifier)_
