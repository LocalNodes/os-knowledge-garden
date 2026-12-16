---
phase: quick-261207-0xk
verified: 2026-12-07T08:40:00Z
status: passed
score: 7/7 must-haves verified
covered_files:
  - .planning/workstreams/v5/quick/261207-0xk-accept-rules-binds-the-rendered-revision/261207-0xk-PLAN.md
  - .planning/workstreams/v5/quick/261207-0xk-accept-rules-binds-the-rendered-revision/261207-0xk-SUMMARY.md
  - html/modules/custom/group_agreements/src/Form/AcceptRulesForm.php
  - html/modules/custom/group_agreements/tests/src/Kernel/AcceptReadRevisionTest.php
covered_digest: "v4:sha256:2c837e875b55956ea9dc75594dd2637fa4e9c26026cc1fe9751dc59921dfbdf3"
behavior_unverified: 0
overrides_applied: 0
re_verification: false
---

# Quick 261207-0xk: Accepting the rules binds the rendered revision. Verification Report

**Goal:** Accepting the group rules is bound to the revision the server rendered for this member and group (session-bound core CSRF token over group id and rules id). A posted revision the member was not shown, a missing token or another group's revision records nothing. The stale-revision regression is kept. The honest retry after the "rules changed" refusal records the new revision. Authorization, history, duplicate handling, stale words and redirect, and the success path are unchanged. Every test asserts the full acceptance table.
**Status:** passed
**Re-verification:** No, initial verification

## Observable Truths

| # | Truth | Status | Evidence |
|---|-------|--------|----------|
| 1 | A post for a revision the member was not shown, or with no token, records nothing for anyone and shows "Your acceptance could not be saved." | VERIFIED | `carriedRules()` returns NULL unless `csrfToken->validate($posted, 'group_agreements_accept:{form group}:{posted id}')` passes. `submitForm()` then shows the existing refusal. `testPostedRevisionTheMemberWasNotShownIsRefused` posts B with A's token, then B with no token key, through `form_builder->submitForm()`. It asserts the whole table is `[]` and the error is exactly that sentence. I re-ran it: green. |
| 2 | The token is read from the raw user input, not the processed value | VERIFIED | `$form_state->getUserInput()['rules_token'] ?? NULL` in `carriedRules()`. Mutant M2 (read from `getValue`) fails only the no-token post, on "Nothing is recorded when the post leaves the token out". |
| 3 | An ordinary submit records exactly one row, for this member, group and revision shown, with the same success words | VERIFIED | `testOrdinarySubmitThroughTheFormBuilderRecordsTheRevisionShown` asserts the table is `[member:group:A]` and the status is "You accepted <strong>Shared care first</strong>.". `testOrdinarySubmitRecordsTheRevisionRead` (kept) also asserts the whole table and the redirect. |
| 4 | After the changed-rules refusal, the refused form shows the current revision's id with its own token, and the retry records exactly that revision | VERIFIED | The added `validateForm()` line sets `$form['rules_token']['#value']` for the current id. `testRetryAfterTheChangedRulesRefusalRecordsTheNewRules` asserts the refusal words, an empty table, the refused form showing B, and the retry giving exactly `[member:group:B]`. Mutant M3 (line commented out) fails only this test, on its pinned message. |
| 5 | The same-group check stays pinned on its own | VERIFIED | `testRevisionOfAnotherGroupIsRefused` has a third post: a foreign id with a token made under this form's group key, so the token passes. The `submitForm()` group check is unchanged. Mutant M4 (`|| FALSE`) fails only this method, on "A foreign revision is refused by the group check even with a token for it". |
| 6 | Everything else is kept: current user only, authorization, history and duplicate handling in accept(), stale words and redirect, success path | VERIFIED | Diff of `validateForm()`: 0 removed lines, 1 added (`rules_token`). Diff of `submitForm()` code lines (comments excluded): 0 lines. `RulesRepository`, routes, config and STATE files are untouched (`git diff --name-only f26f52bc2 HEAD` lists only the two files). The only non-test caller of `->accept(` is `AcceptRulesForm.php:180`, fed by `carriedRules()`. The kept Kernel tests and the four Functional tests pass (suite log, 20 units, 52 tests, 0 failures, 0 errors). |
| 7 | Test-first discipline, and every test asserts the full table | VERIFIED | The commits are 597f7c2a6 (test, only the test file) and then 8f0b56df9 (fix, child of it, only the form). Report `run-20261207T080740Z-1250100` shows 6 methods with only `testPostedRevisionTheMemberWasNotShownIsRefused` failing, on "Nothing is recorded for a revision the member was not shown". Every method asserts `acceptanceTable()` (all rows, any owner, as strings). The old per-member and per-group checks are gone. |

**Score:** 7/7. No behavior-dependent truth is left unexercised, and each is covered by a named, passing test.

## Required Artifacts

| Artifact | Status | Details |
|----------|--------|---------|
| `AcceptRulesForm.php` | VERIFIED | Substantive and wired. `csrf_token` is injected through `create()`. `buildForm()` renders `rules_token`. `carriedRules()` gates on `validate()`. Token value strings are built in one helper (`tokenValue`). |
| `AcceptReadRevisionTest.php` | VERIFIED | 6 methods (3 kept, 3 new). Round 2 green run: 242 assertions. |

## Key Links

| From | To | Status |
|------|----|--------|
| Form to `csrf_token` service | WIRED (`get()` in `buildForm()` and in the `validateForm()` stale branch, `validate()` in `carriedRules()`) |
| Form to `RulesRepository::accept()` | WIRED (only `carriedRules()`'s token-bound revision is passed) |
| Test to form via `form_builder` | WIRED (`shownForm()` is the GET, `submitThroughFormBuilder()` is each POST) |

## Mutation and Run Evidence (verified by reading the JUnit reports myself)

| Run | Result |
|-----|--------|
| Red (test commit, old form) | Only `testPostedRevisionTheMemberWasNotShownIsRefused` fails, as a failure on the pinned message. |
| Green | 6/6 pass. |
| M1, binding off | Only the binding test fails, on the same message as red. |
| M2, token read from value | Only the binding test fails, on "...the post leaves the token out". |
| M3, refused form's token line off | Only the retry test fails. |
| M4, group check off | Only the foreign-revision test fails. |
| Suite (Kernel folder plus 4 Functional tests) | 20 units, 52 tests, 0 failures, 0 errors. |
| My re-run of `AcceptReadRevisionTest.php` | rc=0, 6 tests, 242 assertions (`run-20261207T083202Z-1398314`). |

All seven `round2-*.log` files exist and end with their rc line.

## Spot-Checks Done by the Verifier

- Plan gate scripts (reproduced by hand): `validateForm()` diff is one added line naming `rules_token` and nothing removed. The `submitForm()` code-line diff is 0. The scan of added lines for workflow ids and names finds 0 hits. STATE.md and state.json hits: 0.
- Cache claims (read from source, not run): the `form_token` build in `FormBuilder.php` has `max-age 0`. The controller build uses the `user` and `timezone` contexts with no cache keys. `core.services.yml` has `max-age: 0` and the `session` and `user` contexts for Dynamic Page Cache. These match the SUMMARY's citations. I did not independently re-read `NoSessionOpen.php` or re-run the `renderer.config` grep.

## Anti-Patterns

None in the changed files: no TODO/FIXME/XXX markers added, no stubs, no empty handlers.

## Gaps and Human Verification

No gaps. The one SUMMARY deviation (the comment wording for the foreign-group third post: the member does belong to both groups) is accurate against the test as written and does not affect behavior.

Notes, not blockers:
- Browser-level behavior (a real POST carrying `rules_token` in `$_POST`) is exercised only through programmed `form_builder` posts in Kernel tests. `getUserInput()` is the same source core's own form token check uses, and the Functional flow tests pass, so I do not treat this as a gap.
- The residual overlapping-publish ordering in `RulesRepository::accept()` pre-dates this change and is recorded in the SUMMARY.

---

_Verified: 2026-12-07_
_Verifier: Claude (gsd-verifier)_
