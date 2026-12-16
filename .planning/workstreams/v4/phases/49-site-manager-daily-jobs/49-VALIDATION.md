---
phase: "49"
slug: "site-manager-daily-jobs"
status: validated
nyquist_compliant: true
wave_0_complete: true
created: "2026-11-28"
---

# Phase 49 — Validation Strategy

> Written after the build from the plans, the summaries and the test files (no earlier validation file existed). Report only: no test was added by this audit.

---

## Test Infrastructure

| Property | Value |
|----------|-------|
| **Framework** | PHPUnit (kernel and functional, run inside ddev), vitest (`npm test`), Playwright (the walk, `tests/walk/`) |
| **Config file** | `phpunit.xml` of the build site, `vitest` settings in `package.json`, `tests/walk/playwright.config.ts` |
| **Quick run command** | `npm test` |
| **Full suite command** | the module's kernel and functional suites in ddev, then `WALK_ACTING=1 tests/walk/local.sh <commit> site-manager-jobs` |
| **Estimated runtime** | `npm test` about 365 seconds; the acting leg about 6 minutes; the functional suites longer |

---

## Sampling Rate

- **After every task commit:** the task's own test class
- **After every plan wave:** the module's suites; `npm test` at the end of the last wave (exit 0 at fa6c08362: 164 passed, 157 skipped)
- **Before the verify step:** the suites are run again on the final ref (owed before the hand-over; the results below are the recorded runs at the commits named in the summaries)

---

## Per-Task Verification Map

| Task ID | Plan | Wave | Requirement | Threat Ref | Secure Behavior | Test Type | Automated Command | File Exists | Status |
|---------|------|------|-------------|------------|-----------------|-----------|-------------------|-------------|--------|
| 49-01-01, 49-01-02 | 01 | 1 | G17 | — | N/A (pictures and words for the owner) | manual | none | — | manual-only |
| 49-02-01..03 | 02 | 2 | G17, G1 | — | the site manager removes outside members-only groups and is refused inside | kernel | `html/modules/custom/localnodes_platform/modules/localnodes_moderation/tests/src/Kernel/SiteManagerRemovalTest.php` | ✅ | ✅ green ("OK (33 tests, 1610 assertions)") |
| 49-02-02 | 02 | 2 | G1 | — | one members-only rule; site roles kept out | kernel | `html/modules/custom/localnodes_platform/tests/src/Kernel/MembersOnlyScopeTest.php`, `html/modules/custom/localnodes_platform/tests/src/Kernel/SiteRolesOutsideMembersOnlyGroupTest.php` | ✅ | ✅ green |
| 49-02-03 | 02 | 2 | G15 | — | the administrator holds the fixed list and nothing else | kernel | `html/modules/custom/localnodes_platform/tests/src/Kernel/AdministratorAllowListTest.php` | ✅ | ✅ green |
| 49-02-04 | 02 | 2 | G17 | — | edit and remove through the pages, each refusal | functional | `html/modules/custom/localnodes_platform/modules/localnodes_moderation/tests/src/Functional/SiteManagerDailyJobsTest.php` | ✅ | ✅ green |
| 49-03-01..03 | 03 | 3 | G17, G1 | — | the site list and the close route leave out members-only items | functional | `html/modules/custom/localnodes_platform/modules/localnodes_moderation/tests/src/Functional/SiteReportsListTest.php`, `html/modules/custom/localnodes_platform/modules/localnodes_moderation/tests/src/Functional/MemberReportsTest.php` | ✅ | ✅ green |
| 49-03-04 | 03 | 3 | G2, G1 | — | reports and notices inside a members-only group reach nobody outside it | kernel, functional | `html/modules/custom/localnodes_platform/modules/localnodes_moderation/tests/src/Kernel/ReportNoticeTest.php`, `html/modules/custom/localnodes_platform/modules/localnodes_moderation/tests/src/Functional/ReportNoticeAfterPrivacyChangeTest.php` | ✅ | ✅ green |
| 49-03-05 | 03 | 3 | G17 | — | plain words; the member's view | functional | `html/modules/custom/localnodes_platform/modules/localnodes_moderation/tests/src/Functional/MemberReportsTest.php` | ✅ | ✅ green |
| 49-04-01, 49-04-02 | 04 | 4 | G17 | — | the organizer sees, removes and closes reports of her group only | functional | `html/modules/custom/localnodes_platform/modules/localnodes_moderation/tests/src/Functional/OrganizerReportsTest.php` | ✅ | ✅ green ("OK (1 test, 153 assertions)") |
| 49-04-03 | 04 | 4 | G17 | — | the organizers' email choice | kernel | `html/modules/custom/localnodes_platform/modules/localnodes_moderation/tests/src/Kernel/OrganizerReportEmailTest.php` | ✅ | ✅ green |
| 49-04-04 | 04 | 4 | G17 | — | N/A (pictures for the owner) | manual | none | — | manual-only |
| 49-05-01..03 | 05 | 5 | G17 | — | the three daily jobs, a member's report and the refusals, acted through a browser with state read back | e2e | `WALK_ACTING=1 tests/walk/local.sh` (`tests/walk/jobs.spec.ts`), `tests/walk/existing.sh` | ✅ | ✅ acting leg 11 of 11 at 8f58f101b; the existing-site leg's first line is FAIL for look lines (see 49-05-SUMMARY.md) |
| 49-05 (third check) | 05 | 5 | G17 | — | the current tab is in view on a phone | unit (browser) | `npm test` (`tests/group-tabs-more.test.ts`) | ✅ | ✅ green |
| 49-05-04 | 05 | 5 | G17 | — | N/A (a person's check of the summary and the pictures) | manual | none | — | approved 12:24, 28 November 2026 |

*Status: ⬜ pending · ✅ green · ❌ red · ⚠️ flaky*

---

## Wave 0 Requirements

Existing infrastructure covers all phase requirements.

---

## Manual-Only Verifications

| Behavior | Requirement | Why Manual | Test Instructions |
|----------|-------------|------------|-------------------|
| Each built page matches its approved screen at 1280 and 390 px | G17 | a look is judged by a person; the walk only finds overlap and a tab out of view | the side-by-side pictures named in the hand-over |
| The words on the pages | G17 | plain-words reading by a person | 49-WORDS.md |

---

## Notes

- The four requirement ids of the plans (G1, G2, G15, G17) are not lines of the workstream's REQUIREMENTS.md; `requirements.mark-complete G17` answered "not_found". They are described in 49-CONTEXT.md.
- The plans carry no `<automated>` commands of their own; the commands above are the test classes the summaries name.
- The green results are the recorded runs at the commits the summaries name, not a run of this audit.

## Validation Audit

| Metric | Count |
|--------|-------|
| Gaps found | 0 |
| Resolved | 0 |
| Escalated | 0 |
