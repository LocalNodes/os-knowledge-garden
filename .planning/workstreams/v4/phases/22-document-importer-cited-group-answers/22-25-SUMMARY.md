---
phase: 22-document-importer-cited-group-answers
plan: 25
subsystem: importer
tags: [drupal, open-social, search-api, pager, playwright, axe, kernel-test, tdd, d-12, d-21, d-22, d-05]
status: complete

requires:
  - phase: 22-06
    provides: "The background worker whose stopping the stale alert reports"
  - phase: 22-07
    provides: "Import run and item entities (search_item_id, outcome, changed), the (gid, outcome) index"
  - phase: 22-17
    provides: "RunReportController, the S4 report template, badges and the stale-run rule (STALE_AFTER)"
  - phase: 22-23
    provides: "ImportRunFinalizer behaviour on close"
  - phase: 22-24
    provides: "Refresh runs (one 'refreshed' row), the second choice card, the report breakdown line '1 refreshed from its source'"
provides:
  - "Service localnodes_import.search_status (SearchStatus): forGroup(), forRun(), waitingList(), noTextList(), noTextReason()"
  - "Route localnodes_import.status (GET /group/{group}/import/status, JSON) and SearchStatusController (panel() and json())"
  - "Hook localnodes_import_node_delete(): unlinks rows naming a deleted Topic; the row that made it becomes 'deleted'"
  - "Template localnodes-import-status.html.twig (S5 panel) and library localnodes_import/status (js/status.js + import.css)"
  - "Theme hook pager__localnodes_import (pager--localnodes-import.html.twig): nav labelled per list, aria-current, 'Previous page' / 'Next page'"
  - "S1 Past imports (newest first, 50 per page, counts by outcome, 'In progress'), S1 choice card styles and icons"
  - "S4 'Search is catching up…' line (theme variable search)"
  - "RunBreakdownTrait: the outcome breakdown lines shared by the report and Past imports"
  - "tests/a11y/status.spec.ts, tests/a11y/seed-status.php; axe-S1-empty.json, axe-S5-populated.json, axe-S5-paged.json"
affects: [22-26, 22-28, 22-32]

actuals:
  tokens: 28000    # chars/4 over the added lines of this plan's 5 commits under html/ and tests/a11y (about 112,000 chars; axe JSON and RED evidence under .planning excluded)
  tasks: 3
  commits: 5       # MEASURED: git rev-list --count 4620bc7..HEAD before the docs commit. All 5 are this plan's
plan_head_before: 4620bc7ad27767ad0d760930c67b5775a5515175
plan_head_after: eec66fbc790df8741de80d03e81d573569c7e716

tech-stack:
  added: []
  patterns:
    - "S5 numbers from SQL: the durable item rows LEFT JOIN search_api_item on index_id 'social_posts' and item_id = search_item_id; aggregate CASE expressions for N, no-text and the oldest wait"
    - "Several pagers on one page: a module pager theme suggestion with base hook 'pager', a per-list '#localnodes_import_label' for the nav name, distinct '#element' values (0 Past imports, 1 waiting, 2 no text) and an explicit '#route_name'"
    - "A refresh button that works without JS: a GET form back to the page (keeping ?page=), intercepted by JS to read a JSON route"
    - "Polling timed by the browser's own clock (last attempt + 30 s), never the server timestamp, so clock skew or failures can't make it spin"

key-files:
  created:
    - html/modules/custom/localnodes_import/src/Service/SearchStatus.php
    - html/modules/custom/localnodes_import/src/Controller/SearchStatusController.php
    - html/modules/custom/localnodes_import/src/Controller/RunBreakdownTrait.php
    - html/modules/custom/localnodes_import/templates/localnodes-import-status.html.twig
    - html/modules/custom/localnodes_import/templates/pager--localnodes-import.html.twig
    - html/modules/custom/localnodes_import/js/status.js
    - html/modules/custom/localnodes_import/tests/src/Kernel/SearchStatusTest.php
    - html/modules/custom/localnodes_import/tests/src/Kernel/ImportLogPagerTest.php
    - tests/a11y/status.spec.ts
    - tests/a11y/seed-status.php
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/a11y/axe-S1-empty.json
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/a11y/axe-S5-populated.json
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/a11y/axe-S5-paged.json
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/.tdd-evidence/22-25-t1-red.json
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/.tdd-evidence/22-25-t1-red-junit.xml
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/.tdd-evidence/22-25-t2-red.json
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/.tdd-evidence/22-25-t2-red-junit.xml
  modified:
    - html/modules/custom/localnodes_import/src/Controller/ImportLandingController.php
    - html/modules/custom/localnodes_import/src/Controller/RunReportController.php
    - html/modules/custom/localnodes_import/localnodes_import.module
    - html/modules/custom/localnodes_import/localnodes_import.services.yml
    - html/modules/custom/localnodes_import/localnodes_import.routing.yml
    - html/modules/custom/localnodes_import/localnodes_import.libraries.yml
    - html/modules/custom/localnodes_import/templates/localnodes-import-landing.html.twig
    - html/modules/custom/localnodes_import/templates/localnodes-import-report.html.twig
    - html/modules/custom/localnodes_import/css/import.css
    - tests/a11y/playwright.config.ts

key-decisions:
  - "M counts imported and imported-not-searchable rows only; refreshed, duplicate and failed rows name a Topic another row already counts"
  - "An imported page with no social_posts tracker row counts as waiting, never searchable"
  - "Stale = a waiting page whose tracker row (or, without one, the item) changed more than an hour ago, so a refreshed page waits from its refresh"
  - "Deleting a Topic unlinks every row naming it; only the imported/not-searchable row becomes 'deleted'; duplicate, failed and refreshed rows keep their outcome"
  - "Empty state and status panel key on M = 0; Past imports keys on any run, so a group whose only run failed shows both 'Nothing imported yet' and Past imports"
  - "The landing closes stale open runs on load, as the report already does"

requirements-completed: []

duration: ~100min
completed: 2026-11-05
---

# Phase 22 Plan 25: Search status, Past imports and pagers Summary

**The Import tab now says how much of a group's imported text is searchable ("2 of 5 imported pages are searchable."), warns when pages have waited more than an hour, lists what's waiting and what can't be searched, and keeps a "Past imports" log, all paged 50 at a time under labelled pagers. The report adds "Search is catching up…" while its pages wait. Axe finds no serious or critical issue in S1 empty, S5 populated or S5 paged.**

## Performance

- **Duration:** about 100 minutes
- **Tasks:** 3 of 3
- **Files:** 10 created, 10 modified (plus axe results and RED evidence)

## What was built

1. **SearchStatus** (`localnodes_import.search_status`) reads the item rows joined to the `social_posts` tracker, for a group or for one run.
   - M is every page an import made: imported, or imported but not searchable.
   - N is imported pages the tracker has indexed (status 0).
   - No text is the not-searchable rows, whatever the tracker says.
   - Waiting is the rest.
   - Stale means a waiting page has waited more than an hour.
   - `waitingList()` and `noTextList()` page 50 at a time and give titles, links and the copy-table reason.
2. **Deleted Topics** leave the counts. `localnodes_import_node_delete()` sets `nid` to NULL on every row that names the Topic, and the row that made it becomes `deleted`.
3. **S5 panel** sits above the choice cards once the group has an imported page. Top to bottom:
   - h2 "Search status";
   - the count sentence, in tabular numbers;
   - the stale alert (`role="alert"`, rendered once by the server);
   - the non-zero breakdown lines, or "All imported pages are searchable." with the success icon;
   - "See what's still waiting (‹W›)" and "See pages that can't be searched (‹X›)", each with its own pager (a list stays open while it's past page 1);
   - "Updated just now" in a `<time datetime>`, with the absolute time visually hidden inside it;
   - the "Refresh search status" default button.
4. **status.js** reads `GET /group/{group}/import/status` when the button is pressed. It polls at most every 30 seconds, only while pages wait and the tab is visible. It writes with `textContent` and announces only the change to "All imported pages are searchable." in the panel's one polite live region. Without JS, the button's GET form reloads the page and keeps `?page=`.
5. **Past imports** lists the group's runs newest first, 50 per page. Each entry shows:
   - the date, linked to its S4 report;
   - "Files" or "Web pages";
   - who ran it;
   - counts by outcome, the same lines as the report ("1 refreshed from its source" for a refresh run);
   - "In progress" for a run that's still open.

   An open run whose items stopped changing 30 minutes ago is closed when the list loads, as the report already did.
6. **Pagers** (`pager__localnodes_import`): `<nav aria-label="Past imports pages">` (or "Waiting list pages", "Not searchable list pages"), `aria-current="page"` from core's preprocess, and "Previous page" / "Next page" links with 44px targets. No shared heading id, so three pagers on one page don't clash (socialbase's pager hardcodes `id="pagination-heading"`).
7. **S1 choice cards** get their styles, which the landing never loaded before. The landing now attaches `localnodes_import/status`. The cards sit side by side from 768px and stack below it. Each has a 20px/600 title and an inline SVG icon (file, globe), and the whole card is one link.
8. **S4 report** shows "Search is catching up. ‹N› of ‹M› new pages are searchable so far. The rest are usually ready within a few minutes." while the run's pages wait, and nothing extra once they're all searchable.

## Task Commits

1. **Task 1 RED:** `f31ad4c` test(22-25): add failing SearchStatus counts, lists and delete tests
2. **Task 1 GREEN:** `ac11127` feat(22-25): SearchStatus service and deleted-Topic bookkeeping
3. **Task 2 RED:** `5b417be` test(22-25): add failing Past imports, status panel and pager tests
4. **Task 2 GREEN:** `9ccb6e3` feat(22-25): status panel, Past imports, report status line, pagers and polling
5. **Task 3:** `eec66fb` test(22-25): S1 and S5 axe spec

## Test results

- `--filter SearchStatusTest`: `OK (8 tests, 277 assertions)`
- `--group localnodes_import html/modules/custom/localnodes_import`: `OK (138 tests, 5394 assertions)`. The script exits 1 on the pre-existing field-type category deprecation only.
- After the last template change, `--filter 'ImportLogPagerTest|RunReportTest'`: `OK (17 tests, 632 assertions)`
- `npx playwright test -c tests/a11y/playwright.config.ts status.spec.ts`: `3 passed`. All three axe files have zero violations. The only `incomplete` result is `color-contrast` "background could not be determined because it is overlapped", the same pre-existing result as on other screens. The colours are the Part 1 tokens on white.

## TDD Gate Compliance

| Task | RED | Evidence | GREEN |
|------|-----|----------|-------|
| 1 | `f31ad4c`: all 8 SearchStatusTest tests ran, and 234 setup and seeding assertions passed. Each test errored at its first call to the missing `localnodes_import.search_status` service | `.tdd-evidence/22-25-t1-red.json` (JUnit), `RED_EVIDENCE_OK`, target `testGroupCounts` | `ac11127` |
| 2 | `5b417be`: all 8 ImportLogPagerTest tests ran, and 242 seeding assertions passed. 7 failed on their first S5/Past imports assertion (0 of 50 rows, no panel, no catching-up line), and `testStatusRoute` errored on the missing SearchStatusController | `.tdd-evidence/22-25-t2-red.json` (JUnit), `RED_EVIDENCE_OK`, target `testPastImportsPageFiftyAtATime` | `9ccb6e3` |

The `runStartedAt` values were captured with `date -u` just before each RED run. No REFACTOR commits.

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 1 - Accessibility] socialbase's pager would repeat a heading id three times**
- **Found during:** Task 2
- **Issue:** socialbase's `pager.html.twig` hardcodes `id="pagination-heading"` and `aria-labelledby`. The Import tab has up to three pagers, which breaks axe `duplicate-id-aria`, and every nav would be named "Pagination".
- **Fix:** a module theme suggestion `pager__localnodes_import` (base hook `pager`) with its own template and a per-list label. Core's preprocess still builds the links and `aria-current`.
- **Commit:** `9ccb6e3`

**2. [Rule 1 - Bug] The S1 landing loaded no stylesheet**
- **Issue:** 22-24 noted the unstyled cards. `import.css` was only attached on S2, S3, S4 and S6.
- **Fix:** the landing attaches `localnodes_import/status`, and the S1 card, empty-state, panel, Past imports and pager rules are in `import.css`. The `icon-file` / `icon-link` spans rendered nothing, so the cards use inline SVG (the report's convention).
- **Commit:** `9ccb6e3`

**3. [Rule 2 - Correctness] Stale "In progress" runs in Past imports**
- **Issue:** a dead run would show "In progress" until someone opened its report (RESEARCH Pitfall 3 warning sign).
- **Fix:** the landing closes such runs as the report does, using the same `STALE_AFTER` rule.
- **Commit:** `9ccb6e3`

**4. [Rule 1 - Bug] Polling could spin after a failed read**
- **Fix:** each poll is scheduled from the last attempt's time, so a failure waits 30 seconds like a success.
- **Commit:** `9ccb6e3`

**5. [Rule 3] Files not in `files_modified`**
- `src/Controller/RunBreakdownTrait.php` (the breakdown lines are shared, not copied)
- `templates/pager--localnodes-import.html.twig`
- `css/import.css`
- `tests/a11y/seed-status.php`
- `tests/a11y/playwright.config.ts` (status.spec.ts in the steward project)

**6. [Scope] The a11y spec seeds its own groups**
- The plan seeds the a11y group (`LN_GROUP`). "A11y Garden" already holds 18 runs and the other specs' state.
- status.spec.ts seeds "A11y Status Garden" (gid 3 on DDEV) and "A11y Empty Garden" (gid 4) instead, both managed by a11y-steward. Nothing in A11y Garden changes.
- The seed takes its fictional Topics out of this request's indexing, so there's no Gemini call. It marks the two "searchable" fixtures as indexed in the tracker and resets the tracker rows on every run.

**7. [Copy] Wording the copy table doesn't give**
- "1 has no readable text and can't be searched" / "@count have …": pluralised, where the table has "‹X› have".
- "Updated just now" / "Updated ‹n› minutes ago" / "Updated ‹n› hours ago".
- Past imports columns "Date", "Imported by", "Result", with the kind words "Files" / "Web pages".
- Pager names "Past imports pages", "Waiting list pages", "Not searchable list pages".

**8. [Rule 2] RunReportController reuses `SearchStatus::noTextReason()`** for the two not-searchable sentences, so S4 and S5 can't drift. The wording is unchanged.

**Total deviations:** 4 fixes, 1 set of extra files, 1 test-fixture scope change, 1 set of new wording, 1 shared helper. **Impact:** every must-have truth holds.

## Decisions for Tom or the orchestrator

1. **What counts toward M.** Refreshed rows are left out: they share a Topic with its original import row. An imported page with no `social_posts` tracker row counts as waiting, and so can raise the stale alert. Please confirm this is the honest reading you want.
2. **Empty state vs Past imports.** A group whose only import failed shows "Nothing imported yet" and Past imports together.
3. **What updates live.** Only the S1 panel refreshes and polls. The report's "Search is catching up" line updates when the page is reloaded. In the panel, a list hides when its count reaches 0, but its titles only change on a reload. The stale alert can disappear without a reload, but appears only on a page load, so it's announced once.
4. **The copy in item 7 above** isn't in the Copywriting Contract.
5. **D-05 manual gates are still open:** the keyboard and VoiceOver passes of S1 and S5. The "All imported pages are searchable." announcement is covered by Kernel and JSON tests, but no one has heard it live.
6. **REQUIREMENTS.md** wasn't touched (KNOW-01 and DES-01 are phase-wide), following 22-23 and 22-24.

## Known Stubs

None.

## Next Phase Readiness

- The search status, Past imports and pagers are in place for the phase verification (22-32) and the unaided walkthrough.
- The DDEV site has two fixture groups, "A11y Status Garden" and "A11y Empty Garden". Rerunning `status.spec.ts` is idempotent.

## Self-Check: PASSED

- All files in `key-files.created` exist.
- `f31ad4c`, `ac11127`, `5b417be`, `9ccb6e3` and `eec66fb` are ancestors of HEAD.
- The working tree under `html/modules/custom/localnodes_import` and `tests/a11y` is clean.
