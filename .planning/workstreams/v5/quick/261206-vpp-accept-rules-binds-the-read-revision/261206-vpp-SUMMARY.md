---
phase: quick-261206-vpp
plan: 01
subsystem: group_agreements
tags: [rules, acceptance, consent-record, kernel-test]
requires: []
provides:
  - "AcceptRulesForm::submitForm() accepts exactly the revision the form carries"
affects: [group_agreements]
tech-stack:
  added: []
  patterns: ["one authority for staleness (RulesRepository::accept()); current() read only after a refusal to choose the words"]
key-files:
  created:
    - html/modules/custom/group_agreements/tests/src/Kernel/AcceptReadRevisionTest.php
  modified:
    - html/modules/custom/group_agreements/src/Form/AcceptRulesForm.php
decisions:
  - "No separate staleness check before accept(); accept()'s own current-only check is the single authority"
  - "Submit-time refusal of a stale revision is a plain messenger error with validateForm()'s sentence, plus a redirect to the rules page"
status: complete
commits: 2
plan_head_before: 84aad5ac21d1ebbcf52050806641a64ab0127499
plan_head_after: d5d440653a29043472103721f7285e3808ca18ea
actuals:
  tokens: 9000
  tasks: 2
  commits: 2
completed: 2026-12-06
---

# Quick 261206-vpp: Accepting the rules records the revision the member read

`submitForm()` now loads the revision named by the hidden `rules_id`, refuses one that is missing or belongs to another group, and passes only that revision to `RulesRepository::accept()`. If the group published a newer revision in between, `accept()` refuses, nothing is saved, the member sees "The rules changed while you were reading. Please read the new rules." and is sent to the group's rules page.

## Commits

| Task | Commit | Subject |
| ---- | ------ | ------- |
| 1 (red test) | a8cd7e7ac | test(quick-261206-vpp): accepting the rules records the revision the member read |
| 1 (fix) | d5d440653 | fix(quick-261206-vpp): accepting the rules records the revision the member read, never a newer one |

The test commit holds only `AcceptReadRevisionTest.php`; the fix commit holds only `AcceptRulesForm.php`. Task 2 changed nothing (mutants were restored byte for byte, `cmp` succeeded, module tree clean).

## Test runs

All run with `bash scripts/test/php.sh`, from the checkout root. Run logs are copied to `/home/dev/orca/workspaces/fresh3-orca/new-milestone-prototype/test-results/quick-261206-vpp/` (the JUnit reports are under `test-results/php/`, same root).

### 1. Red run (before the fix)

- Command: `bash scripts/test/php.sh html/modules/custom/group_agreements/tests/src/Kernel/AcceptReadRevisionTest.php`
- Exit code: 1
- Tested commit: 84aad5ac2 (the old form code) with the new test file in the working tree; the file was committed unchanged as a8cd7e7ac right after
- JUnit: `/home/dev/orca/workspaces/fresh3-orca/new-milestone-prototype/test-results/php/run-20261207T060931Z-385848/report.xml`, sha256 `e18f56ccb55a2d623ff9f1b5870a14cf7157b60c6186b0aabe807df94a5166c3`
- Log: `.../test-results/quick-261206-vpp/red.log`
- Result: 3 tests, 2 failures, 0 errors. Check output: `as expected: ['testNewerRulesPublishedBeforeSubmitRecordNothing', 'testRevisionOfAnotherGroupIsRefused']`
- Failing methods and messages (both failures, not errors):
  - `testNewerRulesPublishedBeforeSubmitRecordNothing`: "Nothing is recorded for rules the member never read. Failed asserting that an array does not contain 2." (the old code recorded B)
  - `testRevisionOfAnotherGroupIsRefused`: "A revision of another group is never accepted through this form. Failed asserting that two arrays are identical" (expected `[]`, actual `[1]`)
  - `testOrdinarySubmitRecordsTheRevisionRead` passed.

### 2. Green run (after the fix)

- Command: `bash scripts/test/php.sh html/modules/custom/group_agreements/tests/src/Kernel/AcceptReadRevisionTest.php`
- Exit code: 0
- Tested commit: d5d440653
- JUnit: `/home/dev/orca/workspaces/fresh3-orca/new-milestone-prototype/test-results/php/run-20261207T060958Z-389648/report.xml`, sha256 `1c298e3c43ba975f3aa5fcf344d83da0d89a93f5472c006b58094d47df78179b`
- Log: `.../test-results/quick-261206-vpp/green.log`
- Result: 3 tests, 123 assertions, 0 failures, 0 errors. Check output: `as expected: all pass`

### 3. Mutant M1 (group guard)

- One-line edit, `AcceptRulesForm.php` line 160: `if ($read === NULL || (int) $read->getGroupId() !== (int) $group->id()) {` became `if ($read === NULL || FALSE) {` (diff showed exactly one changed line)
- Command: same single-file run as above; exit code 1
- Tested commit: d5d440653 plus the one-line mutation (restored afterwards)
- JUnit: `/home/dev/orca/workspaces/fresh3-orca/new-milestone-prototype/test-results/php/run-20261207T061016Z-392989/report.xml`, sha256 `f66ec2afe238591f6b22d00c9e965a58bf6b5c936fb8023052fa04cf842efae8`
- Log: `.../test-results/quick-261206-vpp/m1.log`
- Check output: `as expected: ['testRevisionOfAnotherGroupIsRefused']` (failure on "A revision of another group is never accepted through this form"; the other two passed)

### 4. Mutant M2 (changed-rules branch)

- One-line edit, line 172: `if ($current !== NULL && (int) $current->id() !== (int) $read->id()) {` became `if (FALSE) {` (exactly one changed line)
- Command: same single-file run; exit code 1
- Tested commit: d5d440653 plus the one-line mutation (restored afterwards)
- JUnit: `/home/dev/orca/workspaces/fresh3-orca/new-milestone-prototype/test-results/php/run-20261207T061029Z-395250/report.xml`, sha256 `7f9f92ef12fd5023346abf564e17a69ca9c54235eb997e7f7b5d0f23ce400cb1`
- Log: `.../test-results/quick-261206-vpp/m2.log`
- Check output: `as expected: ['testNewerRulesPublishedBeforeSubmitRecordNothing']` (failure on "The member is told the rules changed while reading")

The mutation for the original bug (accepting `current()` instead of the carried revision) is run 1.

After both mutants: `cmp` against the saved copy succeeded and `git status --porcelain -- html/modules/custom/group_agreements` printed nothing.

### 5. Suite run (once, in the background)

- Command: `bash scripts/test/php.sh html/modules/custom/group_agreements/tests/src/Kernel html/modules/custom/group_agreements/tests/src/Functional/AcceptRulesFlowTest.php html/modules/custom/group_agreements/tests/src/Functional/AcceptErrorTest.php html/modules/custom/group_agreements/tests/src/Functional/ChangedRulesPromptTest.php html/modules/custom/group_agreements/tests/src/Functional/WelcomeAfterAcceptTest.php`
- Exit code: 0
- Tested commit: d5d440653 (module tree clean)
- JUnit: `/home/dev/orca/workspaces/fresh3-orca/new-milestone-prototype/test-results/php/run-20261207T061041Z-396768/report.xml`, sha256 `409a496f122aa767d7914512e6d87b7104286cc63beb033b1bc8b3bfa1f90d16`
- Log: `.../test-results/quick-261206-vpp/suite.log`
- Summary line: `php tests: 20 units, 49 tests, 2350 assertions, 0 failures, 0 errors, 0 skipped, 10818 deprecation notices, 3763s summed unit time` (5 Kernel units, 15 Functional methods)

## Other plan checks (all at d5d440653)

- `--list` of the Kernel folder: 5 kernel units (was 4).
- `accept($current` outside comments in `AcceptRulesForm.php`: 0; `group_agreements_rules` outside comments: at least 1.
- validateForm() diff against 84aad5ac2: 0 lines (unchanged).
- Test commit holds 1 file, fix commit holds 1 file.
- No sleep, clock or time mocking in the new test (0 matches).
- Added lines carry no workflow ids (0 matches). `git diff 84aad5ac2..HEAD --name-only` lists only the two files.

## Deviations from Plan

None - plan executed exactly as written. The test file reads the member's rows with `getOwnerId()` as the plan said. The class doc line, the comment above `rules_id`, and the two comments in `submitForm()` were reworded as the plan asked.

## Known Stubs

None.

## Threat Flags

None. No new endpoint, auth path or schema; the change narrows what the submit can record.

## Self-Check: PASSED

- FOUND: html/modules/custom/group_agreements/tests/src/Kernel/AcceptReadRevisionTest.php
- FOUND: a8cd7e7ac and d5d440653 are ancestors of HEAD
