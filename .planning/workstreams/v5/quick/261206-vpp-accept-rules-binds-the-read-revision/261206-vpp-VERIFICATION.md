---
phase: quick-261206-vpp
verified: 2026-12-06T00:00:00Z
status: passed
score: 6/6 must-haves verified
covered_files:
  - ".planning/workstreams/v5/quick/261206-vpp-accept-rules-binds-the-read-revision/261206-vpp-PLAN.md"
  - ".planning/workstreams/v5/quick/261206-vpp-accept-rules-binds-the-read-revision/261206-vpp-SUMMARY.md"
  - "html/modules/custom/group_agreements/src/Form/AcceptRulesForm.php"
  - "html/modules/custom/group_agreements/tests/src/Kernel/AcceptReadRevisionTest.php"
covered_digest: "v4:sha256:b5fe15b3657431936c7e564970d473114ce1e190a7061a4abb3acc499b717c1e"
behavior_unverified: 0
overrides_applied: 0
---

# Quick 261206-vpp: Accepting the rules binds the read revision - Verification Report

**Goal:** Accepting the group rules records the exact revision the member read, never a newer one. When the read revision is no longer current at submit, nothing is saved, the member sees the changed-rules sentence and is sent to the group's rules page. Everything else is unchanged. One deterministic Kernel regression, red on the old code and green on the fix.
**Status:** passed
**Re-verification:** No

## Observable Truths

| # | Truth | Status | Evidence |
|---|-------|--------|----------|
| 1 | Revision B published between validate and submit: no row for A or B, exact changed-rules sentence, redirect to group_agreements.rules | VERIFIED | `submitForm()` passes only `carriedRules()` (the hidden `rules_id` revision) to `accept()`. `accept()` refuses a non-current revision before writing. The catch reads `current()` and, when it differs from the read revision, shows the sentence and sets `Url::fromRoute('group_agreements.rules', ...)`. `testNewerRulesPublishedBeforeSubmitRecordNothing` asserts all of it. I re-ran it and it passes. |
| 2 | No publish in between: exactly one acceptance of A in A's group, "You accepted <strong>name</strong>.", redirect to rules page | VERIFIED | `testOrdinarySubmitRecordsTheRevisionRead` passes. The success path uses `$read->getName()` and the redirect. |
| 3 | Revision of another group or a missing revision: nothing saved, "Your acceptance could not be saved." | VERIFIED | The guard `$read === NULL \|\| group id mismatch` is in the code. `testRevisionOfAnotherGroupIsRefused` covers both a foreign id and a non-existent id. |
| 4 | `accept()` receives only the loaded carried revision, never `current()`. `current()` is read only inside the catch | VERIFIED | Diff: the old `$current = ... current($group)` before `accept()` is removed. `current()` appears only in the catch block. `setErrorByName` is not used. |
| 5 | `validateForm()`, `accept()` rules, history, routes unchanged. Existing Kernel and the four Functional tests pass | VERIFIED | `git diff 84aad5ac2 HEAD` touches only `AcceptRulesForm.php` (class doc, a comment, `submitForm()`, a new private helper) and the new test. `validateForm()` has no changed lines (the one diff hit is a hunk-header context line). The executor's suite run (`test-results/php/run-20261207T061041Z-396768/report.xml`) shows 20 units, 49 tests, 2350 assertions, 0 failures, 0 errors. |
| 6 | Test red on old code, committed before the fix, each guard shown to fire by a one-line mutant | VERIFIED | The commit order is a8cd7e7ac (test only), then d5d440653 (fix only). `test-results/quick-261206-vpp/red.log` shows RED rc=1, 3 tests, 2 failures, 0 errors, with the first failure on "Nothing is recorded for rules the member never read". The SUMMARY records M1 and M2 mutants, each failing only its own method on its pinned message. I did not re-run the mutants. |

**Score:** 6/6 truths verified, 0 behavior-unverified.

## Required Artifacts

| Artifact | Status | Details |
|----------|--------|---------|
| `html/modules/custom/group_agreements/tests/src/Kernel/AcceptReadRevisionTest.php` | VERIFIED | 3 test methods, 256 lines, no sleep, clock or time mocking. The publish is the test's own step between `validateForm()` and `submitForm()`. |
| `html/modules/custom/group_agreements/src/Form/AcceptRulesForm.php` | VERIFIED | Substantive and wired. `carriedRules()` loads from `group_agreements_rules`. `RulesRepository::accept()` is called with the carried revision. |

## Key Links

| From | To | Status |
|------|----|--------|
| AcceptRulesForm::submitForm | RulesRepository::accept (carried revision) | WIRED |
| AcceptRulesForm::submitForm | route `group_agreements.rules` (catch and success) | WIRED |
| AcceptReadRevisionTest | AcceptRulesForm (buildForm, validateForm, setValidationComplete, submitForm on one FormState) | WIRED |

## Behavioral Spot-Checks

| Behavior | Command | Result | Status |
|----------|---------|--------|--------|
| New Kernel test is green on HEAD | `bash scripts/test/php.sh html/modules/custom/group_agreements/tests/src/Kernel/AcceptReadRevisionTest.php` | rc=0, 3 tests, 123 assertions, 0 failures, 0 errors (`test-results/php/run-20261207T063001Z-510408/report.xml`) | PASS |
| Test is red on old code | Executor's `red.log` (not re-run, since that would need an edit to code) | rc=1, 2 failures (stale revision and foreign revision) on the pinned messages, 0 errors | PASS |

## Requirements Coverage

Requirement `quick-261206-vpp` is satisfied by the evidence above.

## Anti-Patterns Found

None in the changed files. There are no TBD, FIXME or XXX markers and no stubs. The comments carry no workflow ids or people's names. The working tree is clean apart from the untracked task directory.

## Notes (informational)

- When the member has already accepted the carried revision and it is still current, `accept()` returns the stored row. That is the existing duplicate-submit handling and it is unchanged.
- The old early return for a missing `current()` is gone. It cannot matter now: a carried revision that exists and belongs to the group implies the group has a current revision.

## Human Verification Required

None.

## Gaps Summary

No gaps. The goal is achieved: the submit records only the revision the form carries, a stale or foreign revision saves nothing with the right words and redirect, and the regression test is red on the old code and green on the fix.

---

_Verified: 2026-12-06_
_Verifier: Claude (gsd-verifier)_

## Closing note (2026-12-07)
This task was followed by two corrective quick tasks on the same branch, 261207-0xk (binding to the revision shown) and 261207-5i6 (the refused form carries only the revision its page shows). Each has its own plan, summary and verification. The final reviewed code 0577ebe3d passed the focused suite before landing: exit 0, 57 tests, JUnit sha256 20e29985...a536b. STATE.md was not edited.
