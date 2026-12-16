---
phase: 23-self-serve-onboarding
plan: 41
subsystem: site-terms
status: complete
completed: 2026-11-08
tags: [drupal, form-alter, submit-handler, user-data, kernel-test, mutation-check, consent]

requires:
  - phase: 23-26
    provides: "SiteTermsController::TERMS_CHANGED, the terms_consent box, TermsConsent.php, the register form alter's admin gate"
provides:
  - "TermsConsent::recordAgreement(): after '::save', with a saved uid and the box ticked, writes user.data localnodes_platform / terms_agreed_version (SiteTermsController::TERMS_CHANGED) and terms_agreed_at (request time, int)"
  - "localnodes_platform_form_user_register_form_alter() appends recordAgreement to $form['actions']['submit']['#submit'] after the admin early return"
  - "Test: TermsAgreementRecordTest (Kernel, group phase23, 5 tests)"
affects: [23-23, 23-22]

requirements-completed: [ONB-05]

actuals:
  tokens: 3900       # chars/4 over the three 23-41 commits' diffs (15,439 chars)
  tasks: 2
  commits: 3         # MEASURED: git log --grep='(23-41)' ec21a76..HEAD | wc -l. git rev-list --count ec21a76..HEAD is 9, because the 23-16 pane committed six times on the same main during this plan
plan_head_before: ec21a7654c5e2cd7ddc28b49c691a60d0b28fafb
plan_head_after: 967273c

key-files:
  created:
    - html/modules/custom/localnodes_platform/tests/src/Kernel/TermsAgreementRecordTest.php
  modified:
    - html/modules/custom/localnodes_platform/src/Form/TermsConsent.php
    - html/modules/custom/localnodes_platform/localnodes_platform.module

key-decisions:
  - "23-41: the terms record is user.data localnodes_platform / terms_agreed_version + terms_agreed_at, written by a #submit handler appended after '::save' on the self-registration form only; no record for accounts a site manager creates"

metrics:
  duration: 21min
  tasks: 2
  files: 3
---

# Phase 23 Plan 41: Terms Agreement Record Summary

When someone joins with "I agree to the site terms" ticked, their account now keeps the terms date (`SiteTermsController::TERMS_CHANGED`) and the time they agreed, in `user.data`. A submit handler does this after the account is saved, and only on the self-registration form. This closes the open half of T-23-41. Members see nothing new.

## What was built

- `TermsConsent::recordAgreement(array &$form, FormStateInterface $form_state): void`. It reads `uid` from the form state, which `RegisterForm::save()` sets. It writes nothing unless the uid is a positive integer and `terms_consent` is not empty. Otherwise it writes `terms_agreed_version = SiteTermsController::TERMS_CHANGED` and `terms_agreed_at = datetime.time` request time (int) under module `localnodes_platform`. It sets no message, writes no log line and adds no string.
- The class docblock says what is stored and why (the Changes section promises re-consent). It also says the handler runs after `'::save'` and is never attached to the Add user form, and that core deletes a user's `users_data` rows with the account.
- `localnodes_platform_form_user_register_form_alter()` appends the handler to `$form['actions']['submit']['#submit']`. The append sits after the admin early return, with a one-line comment.

## Task commits

| Task | Commit | Message |
|------|--------|---------|
| 1 RED | 988671e | test(23-41): a ticked sign-up must leave the terms version and time on the account |
| 1 GREEN | b9bf568 | feat(23-41): keep the terms date and time a member agreed to on their account |
| 2 | 967273c | test(23-41): a site manager's Add user form and a failed sign-up leave no terms record |

## Test runs

**RED** (988671e, test only), `--filter TermsAgreementRecordTest`:

```
1) ...TermsAgreementRecordTest::testSelfRegistrationRecordsTheTermsVersion
Failed asserting that null is identical to '2026-11-08'.
2) ...TermsAgreementRecordTest::testRecordHandlerRunsAfterSave
Failed asserting that false is not false.
FAILURES!
Tests: 2, Assertions: 12, Failures: 2.
```

Both fail at the record itself, not earlier: the sign-up succeeds and the account exists, but no row is stored and no handler is attached.

**GREEN** (b9bf568), `--filter 'TermsAgreementRecordTest|SiteTermsTest'`: `OK (14 tests, 120 assertions)`, exit 0. SiteTermsTest's 12 tests pass unchanged.

**Task 2** (967273c), same filter: `OK (17 tests, 141 assertions)`, exit 0.

**Module suite** (`html/modules/custom/localnodes_platform/tests`, sidecar mode, on the tree after 967273c): `OK (193 tests, 4534 assertions)`, with `Unsilenced deprecation notices (36)`, the same as the baseline. The runner's exit 1 comes only from those notices. The flaky `CommunitySeedTest::testInvalidInputExitsNonZeroWithoutCreating` "null for a text" setUp failure did not show up in this run.

**Copy check** (`node scripts/check_copy_rules.mjs`): exit 0, `copy rules: 80 files, 438 strings, 0 findings`, no FLAG line. The count is one string above 23-26's 437. That string isn't from this plan: none of the three files changed here is in the check's scan paths (for localnodes_platform it scans only `templates/`, `src/Controller` and `src/Plugin/EmailBuilder`), and `TermsConsent.php` still has 2 `new TranslatableMarkup(`.

**Functional:** the plan has no Functional test. None of the module's three Functional tests (BrandPaletteTest, GroupFeatureDefaultsTest, ProfileEmailPrivacyTest) touches the register form. They ran inside the module suite above.

## Mutation checks

Each was applied to the GREEN tree. The filter `TermsAgreementRecordTest` ran after each one. The file was then restored with `git checkout -- <file>` and `git diff --quiet` was confirmed clean.

| # | Mutation | Failing test(s) | Message |
|---|----------|-----------------|---------|
| 1 | Delete the `#submit` append (removes the wiring) | testSelfRegistrationRecordsTheTermsVersion, testRecordHandlerRunsAfterSave | "null is identical to '2026-11-08'"; "false is not false" |
| 2 | Move the append above the admin early return | testAdminCreatedAccountRecordsNothing | "The Add user form never runs recordAgreement()" |
| 3 | Prepend with `array_unshift` instead of appending | testSelfRegistrationRecordsTheTermsVersion, testRecordHandlerRunsAfterSave | no uid yet, so null version; "0 is greater than 2" |
| 4 | Drop the `terms_consent` check in recordAgreement() | testHandlerNeedsTheTickedBoxAndAnAccount | "An unticked box stores nothing." |
| 5 | Drop the uid check in recordAgreement() | testHandlerNeedsTheTickedBoxAndAnAccount | "No saved account, nothing stored (not even under uid 0)." |
| 6 | Remove the store: delete both `$user_data->set(...)` lines, guard kept | testSelfRegistrationRecordsTheTermsVersion, testHandlerNeedsTheTickedBoxAndAnAccount (testRecordHandlerRunsAfterSave stays green: the handler is still attached) | "null is identical to '2026-11-08'"; "two arrays are identical" |

All six were caught (the plan's five, plus the brief's "remove the store"), and the file was restored after each one.

## Acceptance greps

- `grep -c 'recordAgreement' localnodes_platform.module`: 1 (baseline 0)
- `grep -c 'terms_agreed_version' src/Form/TermsConsent.php`: 2 (baseline 0)
- `grep -c 'new TranslatableMarkup(' src/Form/TermsConsent.php`: 2 (baseline 2)
- `git diff` of `SiteTermsTest.php` and `templates/`: empty

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 1 - Bug in the test] The type of terms_agreed_at as read back**
- **Found during:** Task 1 GREEN
- **Issue:** The plan asks that `get(..., 'terms_agreed_at')` is an int. Core `UserData::set()` serializes only non-scalar values, so an int is stored as a plain value and the database returns it as a string (`'1794175201'`).
- **Fix:** The handler still stores an int. The test checks that the value is all digits and compares it as `(int)`.
- **Commit:** b9bf568

**2. [Rule 1 - Bug in the test] The time window**
- **Found during:** Task 1 GREEN
- **Issue:** The plan's window is `time()` before and after the submit. A Kernel test's request time is set when the kernel boots, before the test body runs, so the stored request time was 2 s before `$before`.
- **Fix:** The test checks that the stored time equals `datetime.time`'s request time and is no later than `time()` after the submit. This still pins the "request time" source the plan asks for.
- **Commit:** b9bf568

**3. [Rule 1 - Bug in the test] An unticked box in a programmatic submit**
- **Found during:** Task 2
- **Issue:** The plan says to submit `terms_consent 0`. Core `Checkbox::valueCallback()` returns `#return_value` for any input that is set, including 0 (`return isset($input) ? $element['#return_value'] : 0;`). So a programmatic 0 counts as ticked, and the "failed" sign-up created an account.
- **Fix:** testFailedSignUpRecordsNothing leaves `terms_consent` out, which is what a browser sends for an unticked box and what SiteTermsTest::testSubmitWithoutConsentFails does. The direct handler test still uses 0, because it calls recordAgreement() without the value callback.
- **Commit:** 967273c

No code deviations. No UI or copy change, no update hook, no composer change.

## Known limit

The stored version is checked against `SiteTermsController::TERMS_CHANGED`, so a hard-coded copy of today's date (`'2026-11-08'`) in the handler would pass today. It would fail as soon as 23-23 changes the constant, which is when the difference matters.

## Hand-offs

- **23-23 (the lawyer's text):** when the new text lands with a new `TERMS_CHANGED`, new sign-ups store the new date. Members who joined earlier keep the old date. The re-consent step (who gets asked, and how) compares the two. SiteTermsTest's pins still belong to 23-23. This plan didn't touch them.
- **Future re-consent plan:** read the value with `\Drupal::service('user.data')->get('localnodes_platform', $uid, 'terms_agreed_version')`. A missing value means the member never agreed through the box, for example an account a site manager made or the organizer created at provisioning. `terms_agreed_at` comes back as a string of digits (see deviation 1).
- **23-22 dry run:** a sign-up on the live site leaves a `users_data` row under `localnodes_platform`. The UI doesn't show it, so there is nothing to check there.

## Threat register

- T-23-133 (Repudiation): mitigated. Covered by the record test and mutations 1, 3 and 6.
- T-23-134 (Spoofing, consent on someone's behalf): mitigated. Covered by testAdminCreatedAccountRecordsNothing with a forged `terms_consent`, and by mutation 2.
- T-23-135 (Information disclosure): accepted, as planned. The row holds only a date and a timestamp, nothing is logged, and core deletes the row with the account.
- T-23-SC: no package or composer change.

## Shared main

The 23-16 pane committed six times on the same main during this plan (3496451, fff3fa8, b81e8b5, 6389062, 9a2024f, 9c48868), all under `localnodes_openrouter/` and its own files. This plan staged only its three paths. It didn't touch `.planning/config.json`, STATE.md, ROADMAP or `23-ORCH-*.md`.

## Self-Check: PASSED

- FOUND: html/modules/custom/localnodes_platform/tests/src/Kernel/TermsAgreementRecordTest.php
- FOUND: 988671e, b9bf568, 967273c (all ancestors of HEAD)
