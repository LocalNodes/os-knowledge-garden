---
phase: 22-document-importer-cited-group-answers
plan: 17
subsystem: ui
tags: [drupal, batch-api, theme-negotiator, aria, axe-core, playwright, twig]

requires:
  - phase: 22-13
    provides: "ImportRunFinalizer::finalize() (no liveness check), item outcome and reason codes, search_item_id only for Topic-creating items"
  - phase: 22-14
    provides: "UploadRules refusal copy, refused and not-uploaded item rows, upload.js, checkA11y include/exclude scoping, STEWARD_SPECS"
provides:
  - "S4 report: RunReportController::view() ordering (problems first), summary, non-zero breakdown, per-outcome row copy, stale-run finalisation on load"
  - "localnodes-import-report.html.twig and the localnodes_import/report library (badges, stacked rows under 768px)"
  - "localnodes_import.batch_theme_negotiator: socialblue on /batch for import batches only"
  - "progress_bar__localnodes_import template and localnodes_import/progress_a11y (js/progress-a11y.js): progressbar ARIA, one visible step line, throttled polite announcements"
  - "ImportBatch: run title per kind, '0 of N' init message, '<i> of <N>: <name>' step text"
  - "tests/a11y/batch.spec.ts with axe-S4-in-progress.json and axe-S4-finished.json"
affects: [22-24, 22-25, 22-26]

actuals:
  tokens: 18300
  tasks: 3
  commits: 6

plan_head_before: 1b9ca5491114c37deb1d6d7620c5de1a17c69661
plan_head_after: 9b2777207857286b871279cbdc1ebb40f6716914

tech-stack:
  added: []
  patterns:
    - "Theme negotiator keyed on a marker in the stored batch set (batch.storage keeps extra set keys, RESEARCH A5 confirmed)"
    - "Module-owned theme suggestion (progress_bar__localnodes_import) that attaches its own JS, so the script loads only on our batch"
    - "Wrap Drupal.ProgressBar.prototype.setProgress once at behaviour attach to post-process every update"

key-files:
  created:
    - html/modules/custom/localnodes_import/templates/localnodes-import-report.html.twig
    - html/modules/custom/localnodes_import/src/Theme/BatchThemeNegotiator.php
    - html/modules/custom/localnodes_import/js/progress-a11y.js
    - html/modules/custom/localnodes_import/templates/progress-bar--localnodes-import.html.twig
    - html/modules/custom/localnodes_import/tests/src/Kernel/RunReportTest.php
    - html/modules/custom/localnodes_import/tests/src/Kernel/BatchThemeNegotiatorTest.php
    - tests/a11y/batch.spec.ts
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/a11y/axe-S4-in-progress.json
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/a11y/axe-S4-finished.json
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/a11y/S4-report-desktop.png
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/a11y/S4-report-mobile-375.png
  modified:
    - html/modules/custom/localnodes_import/src/Controller/RunReportController.php
    - html/modules/custom/localnodes_import/src/Batch/ImportBatch.php
    - html/modules/custom/localnodes_import/localnodes_import.module
    - html/modules/custom/localnodes_import/localnodes_import.services.yml
    - html/modules/custom/localnodes_import/localnodes_import.libraries.yml
    - html/modules/custom/localnodes_import/css/import.css
    - tests/a11y/playwright.config.ts

key-decisions:
  - "Summary numerator is imported plus not-searchable (the plan's behaviour), so '18 of 21 imported.' sits over a breakdown line '17 imported'. The UI-SPEC example reads '18 imported'. One of the two documents should change; Tom to confirm"
  - "A run is stale when its newest item change (or its creation, with no items) is more than 30 minutes old; only then does the report call run_finalizer. A live run shows the run title as h1 and an 'In progress' badge, and its page is not cached (max-age 0)"
  - "Every item, refused and not-uploaded included, is a batch operation, so N in '<i> of <N>' counts every submitted item. Kept because finished() needs at least one operation to learn the run id"
  - "Init message is '0 of <N>', derived from the copy table's run progress text (there is no init-message row)"
  - "'Upload files' in the not-uploaded copy links back to S2; the stopped case reads 'Not uploaded: you stopped the upload. Upload it again from Upload files.'"
  - "Web fetch reason codes (no_response, too_big for pages, not_a_page, not_found, blocked_address) already map to their copy rows; bot_challenge has no row and falls back to 'Something went wrong on our side. Try importing it again.' (for 22-23 to decide)"
  - "Negotiator priority 500: above user's admin negotiator (-40), below core's BatchNegotiator (1000), which returns NULL on a GET and so falls through"
  - "The batch page's navbar h1 is #343434 on #27272a (1.19:1) in socialblue on admin routes; a scoped rule in import.css (loaded there only through progress_a11y) makes it white"

patterns-established:
  - "Batch page axe scope is main + h1 (the batch page has no block layout, so there is no #block-socialblue-content and no DeepChat)"
  - "To test a held batch step, fetch the real op=do response and fulfil it with percentage 99 when it is 100, so the page stays for the checks; the next request finishes the run"

requirements-completed: [KNOW-01, DES-01]  # declared by this plan; REQUIREMENTS.md left to the shared-ID gate (sibling plans still open)

coverage:
  - id: D1
    description: "Report rows ordered failed/refused/not uploaded, then not searchable, then already here, then imported, submitted order within each, stable across loads; one row per submitted item"
    requirement: KNOW-01
    verification:
      - kind: integration
        ref: "html/modules/custom/localnodes_import/tests/src/Kernel/RunReportTest.php#testRowsAreOrderedProblemsFirst"
        status: pass
      - kind: automated_ui
        ref: "tests/a11y/batch.spec.ts (3 rows, refused budget.xlsx first)"
        status: pass
    human_judgment: false
  - id: D2
    description: "Summary '<imported> of <total> imported.' and breakdown of non-zero outcomes only"
    requirement: KNOW-01
    verification:
      - kind: integration
        ref: "RunReportTest.php#testSummaryAndBreakdown"
        status: pass
    human_judgment: false
  - id: D3
    description: "Badge and copy-table reason per outcome and reason code (scanned_pdf, no_text, unreadable, spreadsheet/slides, other type, too_big, empty, stopped, upload failed, unknown, duplicate file); title linked with the original file name under it; names escaped"
    requirement: KNOW-01
    verification:
      - kind: integration
        ref: "RunReportTest.php#testRowCopy, #testFileNamesAreEscaped"
        status: pass
    human_judgment: false
  - id: D4
    description: "A run idle more than 30 minutes is finalised on load; one idle 5 minutes shows 'In progress'"
    requirement: KNOW-01
    verification:
      - kind: integration
        ref: "RunReportTest.php#testStaleRunIsFinalisedOnLoad, #testRecentRunShowsInProgress"
        status: pass
    human_judgment: false
  - id: D5
    description: "Page structure: one h1 (page title), h2 'Results', column headers, primary 'View imported pages', link 'Import more'; batch title, init and step text"
    requirement: DES-01
    verification:
      - kind: integration
        ref: "RunReportTest.php#testPageStructure, #testBatchCopy"
        status: pass
    human_judgment: false
  - id: D6
    description: "Batch page in socialblue for import batches only; others and other routes untouched; asked before the admin negotiator"
    requirement: DES-01
    verification:
      - kind: integration
        ref: "html/modules/custom/localnodes_import/tests/src/Kernel/BatchThemeNegotiatorTest.php (3 tests)"
        status: pass
      - kind: automated_ui
        ref: "tests/a11y/batch.spec.ts (drupalSettings theme socialblue, socialblue body class, no gin class)"
        status: pass
    human_judgment: false
  - id: D7
    description: "JS bar: role progressbar named by the run title, aria-valuemin/max/now and aria-valuetext '<i> of <N>', visible '<i> of <N>: <name>', aria-live removed from the bar, one polite region holding the finished item"
    requirement: DES-01
    verification:
      - kind: automated_ui
        ref: "tests/a11y/batch.spec.ts"
        status: pass
    human_judgment: false
  - id: D8
    description: "Announcements at most every 5 seconds"
    requirement: DES-01
    verification:
      - kind: other
        ref: "grep 'ANNOUNCE_INTERVAL = 5000' js/progress-a11y.js; announce() keeps only the latest text and waits out the interval"
        status: pass
    human_judgment: true
    rationale: "The spec sees only the first announcement, which is immediate; no test drives two finished items inside 5 seconds. A VoiceOver pass should confirm"
  - id: D9
    description: "No-JS progress bar (progress-bar--localnodes-import.html.twig): same ARIA and the hint"
    requirement: DES-01
    verification: []
    human_judgment: true
    rationale: "Only the first render of this template is seen by the spec (JS then replaces it). A no-JavaScript run through several steps was not tested"
  - id: D10
    description: "S4 progress page and report pass axe with zero serious or critical issues"
    requirement: DES-01
    verification:
      - kind: automated_ui
        ref: "npx playwright test -c tests/a11y/playwright.config.ts upload.spec.ts batch.spec.ts (8 passed); a11y/axe-S4-in-progress.json, axe-S4-finished.json: 0 violations"
        status: pass
    human_judgment: false
  - id: D11
    description: "Report layout: table on desktop, stacked cards with column labels below 768px, long names wrap"
    verification:
      - kind: other
        ref: "a11y/S4-report-desktop.png, a11y/S4-report-mobile-375.png (scrollWidth 375 at 375px)"
        status: pass
    human_judgment: true
    rationale: "Visual quality needs a person; the screenshots are the evidence"

duration: 38min
completed: 2026-11-05
status: complete
---

# Phase 22 Plan 17: S4 Import Run and Report Summary

**The import progress page now renders in socialblue for our batches only. Its bar is a named progressbar with "‹i› of ‹N›" values and one visible "‹i› of ‹N›: ‹name›" line, and finished items are announced through one polite region at most every 5 seconds. The report lists every submitted item, problems first, with a summary, a non-zero breakdown and the copy-table reason for each row. A run idle for more than 30 minutes is closed when its report opens. Both pages pass axe with zero violations.**

## Performance

- **Duration:** about 38 min
- **Started:** 2026-11-05T05:01:23Z
- **Completed:** 2026-11-05T05:39:07Z
- **Tasks:** 3 (two RED then GREEN, one spec), plus one refactor commit
- **Files:** 18 (11 created, 7 modified)

## Accomplishments

- **Report (S4):**
  - h1 "Import finished" (or the run title while a run is live, with an "In progress" badge).
  - The summary "‹imported› of ‹total› imported.", then only the non-zero breakdown lines.
  - h2 "Results", then a table with "File"/"Page", "Result" and "What you can do".
  - Primary "View imported pages" (the group's Topics list, newest first) and the link "Import more".
- **Ordering:** couldn't be imported, refused and not uploaded first, then not searchable, already here and imported. Submitted order holds within each group. Every item has a row (the phase prohibition stays resolved).
- **Row copy:** badges with icons in the four UI-SPEC variants. Each reason comes from the copy table, and refusals reuse `UploadRules::refusalMessage()`. The page title is linked with the original file name under it in muted text. File names are escaped.
- **Stale runs:** the report finalises an in-progress run through `localnodes_import.run_finalizer` only after 30 minutes without any item change, so a live batch is never closed under it.
- **Batch copy:** "Importing your files" or "Importing your web pages", "0 of ‹N›" before the first item, then "‹i› of ‹N›: ‹name›".
- **Theme:** `BatchThemeNegotiator` returns the default theme on `system.batch_page.html` when the stored batch's first set has `localnodes_import => TRUE`.
- **Accessible progress:** the `progress_bar__localnodes_import` suggestion (our batch only) adds the ARIA, the run title as the bar's name and the hint. It also attaches `progress-a11y.js`, which gives bootstrap's JS bar the same contract, removes `aria-live` from it and throttles a separate polite region.
- **Axe:** `batch.spec.ts` runs the real flow (scanned PDF, spreadsheet, text PDF). It holds the first step, checks theme, ARIA, step text, live region and hint, then checks the report order. Both axe files show 0 violations.

## Task Commits

1. **Task 1 RED:** `3e87bcf` (test). RunReportTest, 7 tests.
2. **Task 1 GREEN:** `754c4b7` (feat). Report controller, template, report library and CSS, batch copy, plus `testBatchCopy`.
3. **Task 2 RED:** `a78f699` (test). BatchThemeNegotiatorTest, 3 tests.
4. **Task 2 GREEN:** `9253e13` (feat). Negotiator and service, suggestion, preprocess, progress template, progress_a11y library and JS, batch-page CSS.
5. **Task 3:** `71d0843` (test). batch.spec.ts, STEWARD_SPECS, two axe JSON files.
6. **Refactor:** `9b27772`. Drupal coding-standard findings in the report controller (line length, doc summaries). RunReportTest re-run: OK (8 tests).

## TDD Gate Compliance

Each RED was recorded with `--log-junit` and classified by `gsd-tools check tdd-red-evidence`. Records are in the gitignored `repos/22-17/` folder (`t1-red.json`, `t2-red.json`, with JUnit XML and console output).

| Task | RED target | Verdict | Semantic assessment |
|------|-----------|---------|---------------------|
| 1 | `RunReportTest#testRowsAreOrderedProblemsFirst` | RED_EVIDENCE_OK (`target_test_failed`), 6 of 7 failed | Each test failed on an assertion about missing behaviour: the old table had rows in submitted order with no `data-item`, no summary, no badges, no finalisation and no "Results" h2. Setup (group, topics, items) completed. `testFileNamesAreEscaped` passed at RED, because the 22-07 table already escaped names. It is kept as a guard. |
| 2 | `BatchThemeNegotiatorTest#testImportBatchGetsDefaultTheme` | RED_EVIDENCE_OK (`target_test_failed`), 3 of 3 failed | All failed on "The negotiator is registered". The class file existed but was unregistered, so no service could apply. |

GREEN: Task 1 OK (7 tests, 262 assertions), then the whole module group. Task 2 OK (3 tests, 98 assertions). `scripts/run-phpunit.sh` exits 1 on deprecation notices, so runs were judged by `OK (` and the absence of FAILURES!/ERRORS!.

**Plan verification:**
- `bash scripts/run-phpunit.sh --group localnodes_import html/modules/custom/localnodes_import` gave OK (61 tests, 2442 assertions).
- `npx playwright test -c tests/a11y/playwright.config.ts upload.spec.ts batch.spec.ts` gave 8 passed, so S2 still passes against the new report.

## Acceptance Checks

- Task 1: every behaviour line passes. `grep -c 'View imported pages' templates/localnodes-import-report.html.twig` = 1.
- Task 2: `grep -c 'theme_negotiator' localnodes_import.services.yml` = **2**, not 1. The plan's own service id, `localnodes_import.batch_theme_negotiator`, contains the substring. Exactly one tag (`grep -c 'name: theme_negotiator'` = 1). The service id was kept because the plan's artifact list fixes it. PASS with this note.
- Task 2: progress-a11y.js sets `aria-valuetext` and uses `ANNOUNCE_INTERVAL = 5000`. It writes only attributes and `textContent`: no `innerHTML`, no `.html(` (T-22-50).
- Task 3: both axe files exist with 0 serious or critical violations, and the spec asserts socialblue on /batch. `axe-S4-finished.json` holds one `incomplete` color-contrast entry. That is a node axe couldn't decide, not a violation.

## Files Created/Modified

- `src/Controller/RunReportController.php`: DI controller with stale check, ordering, counts, badges, reasons, and a fallback to the group page when the Topics view route is absent (Kernel tests).
- `templates/localnodes-import-report.html.twig`: the S4 report with inline badge icons (aria-hidden).
- `src/Theme/BatchThemeNegotiator.php`: `applies()`, `determineActiveTheme()`, `isImportBatch()` (in-request batch first, then `batch.storage` by `id`, memoised per id), and `isMarked()`.
- `localnodes_import.module`: report and progress-bar theme hooks, the suggestion alter, and the progress-bar preprocess (numbers, bar name, library, drupalSettings).
- `js/progress-a11y.js`, `templates/progress-bar--localnodes-import.html.twig`: the accessible bar for JS and no-JS.
- `src/Batch/ImportBatch.php`: titles, init message, step message and `batchSize()`.
- `css/import.css`: badge variants, report table and cards, hint, live region, batch-page h1.
- `localnodes_import.services.yml`, `localnodes_import.libraries.yml`: the negotiator, plus the `report` and `progress_a11y` libraries.
- Tests: `RunReportTest.php` (8 tests), `BatchThemeNegotiatorTest.php` (3), `tests/a11y/batch.spec.ts`, `tests/a11y/playwright.config.ts`.

## Decisions Made

See `key-decisions` in the frontmatter. The two most likely to need Tom:
- the summary numerator and "‹n› imported" line;
- `bot_challenge` having no copy row.

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 1 - Bug] Bootstrap's batch.js replaces the progress element; it doesn't empty it**
- **Found during:** Task 3 (first browser run)
- **Issue:** RESEARCH and the first JS version assumed core's batch.js, which empties `[data-drupal-progress]`. The theme's `bootstrap/js/misc/batch.js` calls `replaceWith()`, so the new bar sits outside any `[data-drupal-progress]`. The first `setProgress(-1, init)` ran before our wrapper existed, and the bar kept `aria-live` and `aria-valuemax=100` until the first response.
- **Fix:** the behaviour enhances any `.progress-wrapper` (the library loads on our batch only). The `setProgress` wrapper handles jQuery elements and detached bars.
- **Files:** js/progress-a11y.js. **Commit:** 9253e13 (found in Task 3, committed with Task 2's code)

**2. [Rule 1 - Bug] Batch page h1 contrast 1.19:1**
- **Found during:** Task 3 (axe in-progress)
- **Issue:** on admin routes, socialblue prints the h1 inside the dark navbar but keeps the body text colour (#343434 on #27272a).
- **Fix:** a rule in import.css, `.path-batch .navbar-default .section-title { color: #fff }`. It loads only on our batch, through progress_a11y.
- **Commit:** 9253e13

**3. [Rule 1 - Bug] N didn't match the batch's own count**
- **Found during:** Task 1 (whole-group run)
- **Issue:** the first `batchSize()` left refused and not-uploaded items out, but `build()` makes every item an operation. The step text would say "of 2" while the batch counted 3.
- **Fix:** count every item of the run. The test expects "0 of 3" and "1 of 3: minutes.pdf".
- **Commit:** 754c4b7

**4. [Plan wording] Theme assertion and axe scope on /batch**
- The batch page has no block layout, so `#block-socialblue-content` doesn't exist there.
- The spec asserts `drupalSettings.ajaxPageState.theme === 'socialblue'`, a `socialblue--` body class and no `gin` class.
- Axe on /batch is scoped to `main` + `h1`. The report keeps the S2 scope.

**5. [Plan addition] Spec holds the finishing step at 99%**
- The batch runs as many items per request as fit in a second, so the first response can already be 100% and redirect.
- The spec fulfils the real first response with percentage 99, checks the step text and ARIA, and lets the next request finish.

**6. [Plan addition] testBatchCopy**
- Added in the Task 1 GREEN commit as a test-after check of the batch title, init message, step text and marker. The plan's Task 1 action sets this copy but its behaviour list doesn't test it.

**7. [Plan wording] Sharing files between tasks**
- `localnodes_import.module`, `libraries.yml` and `import.css` are in both tasks' file lists.
- Task 1's commit holds only the report parts. The progress parts were added back from a scratch copy and committed in Task 2.

**Total deviations:** 7 (3 bugs, 4 wording or test additions). **Impact:** no architectural change and no scope creep.

## Issues Encountered

- The first Playwright attempt timed out launching Chrome while setting up the browser context. The retry ran normally (load about 2.4).
- `ddev drush cr` was run on the dev site three times, so the new service, hooks and template were picked up. No module was uninstalled and the site was not reinstalled.
- The S2 axe JSON files were regenerated by the regression run; they were restored to 22-14's committed versions (all still 0 violations). The S4 JSON files in the docs commit are from the latest passing run.
- `vendor/bin/phpcs --standard=Drupal,DrupalPractice` over the new PHP, module and YAML files is clean after the refactor.

## Known Stubs

None that block this plan. Planned hand-offs:
- **22-24:** the "Refresh from source" button on web duplicates and the refresh-run summary strings. The controller already renders the "Refreshed" badge and the "‹n› refreshed from its source" line.
- **22-25:** the S5 "Search is catching up" line in the report. Past imports can reuse the in-progress title and badge.

## Threat Flags

None beyond the plan's register:
- **T-22-48:** the negotiator only picks a theme, only for a marked stored batch. `batch.storage` loads a batch only with the session's CSRF token for its id.
- **T-22-49:** the route keeps the group import permission and the IDOR check. Names render through Twig and `#plain_text` (escaping tested).
- **T-22-50:** the JS writes only ARIA attributes and `textContent`.

## Requirements Note

`requirements-completed` repeats the plan's KNOW-01 and DES-01. Open sibling plans in Phase 22 share both, so the REQUIREMENTS.md checkboxes are left to the shared-ID gate.

## User Setup Required

None.

## Next Phase Readiness

- Wave 4 is complete with this plan.
- 22-24 and 22-25 edit the same controller and template. Rows carry `data-item` and outcome classes, and `RunReportController::action()` is the single place for row copy.
- `ImportRunFinalizer` now has its second caller, as 22-13 planned.

## Self-Check: PASSED

- All 11 created files exist on disk.
- Commits 3e87bcf, 754c4b7, a78f699, 9253e13, 71d0843 and 9b27772 are ancestors of HEAD.
- `commits: 6` was measured with `git rev-list --count 1b9ca54..HEAD`. All six are this plan's; no other session committed in the window.

---
*Phase: 22-document-importer-cited-group-answers*
*Completed: 2026-11-05*
