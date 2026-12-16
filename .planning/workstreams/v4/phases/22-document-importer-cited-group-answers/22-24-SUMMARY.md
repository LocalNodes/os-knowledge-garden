---
phase: 22-document-importer-cited-group-answers
plan: 24
subsystem: importer
tags: [drupal, open-social, form-api, ajax, confirm-form, licence-detection, revisions, playwright, axe, kernel-test, tdd, d-08, d-15, d-25, d-26]
status: complete

requires:
  - phase: 22-14
    provides: "Run fields (visibility, topic_type, rights_confirmed_by/at, license), the Reference term helper, UploadFilesForm's rights check and error summary"
  - phase: 22-17
    provides: "RunReportController and the S4 report template (Refreshed badge, '1 refreshed from its source' breakdown line)"
  - phase: 22-18
    provides: "SafeFetcher, MediaWikiClient, WebPageExtractor::fetchPage() and licenseFor(), TopicFactory::fromWebPage() and the web failure reasons"
  - phase: 22-20
    provides: "The S6 Source box template (reused for the S3 preview) and its 'Refreshed from source ‹date›' meta line; tests/a11y seed-source-box.php"
  - phase: 22-23
    provides: "setSyncing(TRUE) suppression pattern; ImportRunFinalizer closes a run and posts no summary when no Topic was created"
provides:
  - "Route localnodes_import.web (/group/{group}/import/web) and ImportWebPagesForm (S3): addresses, visibility (public), detected licence lines, Check licences, Type of page, Source box preview, rights checkbox, Import ‹N› pages"
  - "WebPageExtractor::siteFor(): licence, site name and credited address for one address from the same one fetch per host as licenseFor()"
  - "ImportFormTrait: visibility picker, page type select, rights checkbox and its server check, error summary (shared by S2, S3 and the refresh confirmation)"
  - "Service localnodes_import.refresh_from_source: RefreshFromSource::refresh(NodeInterface $topic, ImportRun $run): ImportItem"
  - "Route localnodes_import.refresh (/group/{group}/import/refresh/{topic}?run=) and RefreshFromSourceConfirmForm"
  - "Report: 'Refresh from source' on duplicate web rows; refresh-run summaries; theme variables refresh, group_id, run_id"
  - "Landing: second choice card 'Import web pages' and the empty-state link"
  - "tests/a11y/web.spec.ts and seed-refresh.php; axe-S3-empty/filled/error.json and axe-S4-refresh.json"
  - "Test module localnodes_import_save_spy (records whether each node save was syncing)"
affects: [22-25, 22-26, 22-28, 22-32]

actuals:
  tokens: 32500    # chars/4 over the added lines of this plan's 7 commits under html/ and tests/a11y (about 130,000 chars; the axe JSON results and RED evidence under .planning are excluded)
  tasks: 3
  commits: 16      # MEASURED: git rev-list --count 18b38a9..HEAD before the docs commit. 7 are this plan's; 9 are other sessions' commits
plan_head_before: 18b38a995ceea75d9463b31d9e149666ece6b607
plan_head_after: cccd364df68dae36023636ba8ac60e0d54f60f8d

tech-stack:
  added: []
  patterns:
    - "A form with a count-in-the-label submit button and a second button: an #after_build makes the count button the fallback triggering element, so a stale label never falls through to the other button"
    - "Don't put #ajax on a textarea the person may submit right after editing: core disables the triggering element while its request runs, and a disabled field isn't posted. Trigger a button's #ajax from JS instead"
    - "A route with a {node} parameter is treated by Open Social as that node's page (hero replaces the title); name it {topic} with type entity:node, and give a confirm form a _title_callback"
    - "Refresh = new revision of the body only, saved syncing with AI indexes in batch tracking, as its own import run"

key-files:
  created:
    - html/modules/custom/localnodes_import/src/Form/ImportWebPagesForm.php
    - html/modules/custom/localnodes_import/src/Form/ImportFormTrait.php
    - html/modules/custom/localnodes_import/src/Form/RefreshFromSourceConfirmForm.php
    - html/modules/custom/localnodes_import/src/Service/RefreshFromSource.php
    - html/modules/custom/localnodes_import/js/web.js
    - html/modules/custom/localnodes_import/tests/src/Kernel/ImportWebPagesFormTest.php
    - html/modules/custom/localnodes_import/tests/src/Kernel/RefreshFromSourceTest.php
    - html/modules/custom/localnodes_import/tests/modules/localnodes_import_save_spy/localnodes_import_save_spy.info.yml
    - html/modules/custom/localnodes_import/tests/modules/localnodes_import_save_spy/localnodes_import_save_spy.module
    - tests/a11y/web.spec.ts
    - tests/a11y/seed-refresh.php
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/a11y/axe-S3-empty.json
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/a11y/axe-S3-filled.json
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/a11y/axe-S3-error.json
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/a11y/axe-S4-refresh.json
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/.tdd-evidence/22-24-t1-red.json
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/.tdd-evidence/22-24-t1-red-junit.xml
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/.tdd-evidence/22-24-t2-red.json
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/.tdd-evidence/22-24-t2-red-junit.xml
  modified:
    - html/modules/custom/localnodes_import/localnodes_import.routing.yml
    - html/modules/custom/localnodes_import/localnodes_import.services.yml
    - html/modules/custom/localnodes_import/localnodes_import.libraries.yml
    - html/modules/custom/localnodes_import/localnodes_import.module
    - html/modules/custom/localnodes_import/src/Controller/ImportLandingController.php
    - html/modules/custom/localnodes_import/src/Controller/RunReportController.php
    - html/modules/custom/localnodes_import/src/Fetch/WebPageExtractor.php
    - html/modules/custom/localnodes_import/src/Form/UploadFilesForm.php
    - html/modules/custom/localnodes_import/templates/localnodes-import-report.html.twig
    - html/modules/custom/localnodes_import/css/import.css
    - tests/a11y/playwright.config.ts

key-decisions:
  - "22-24: The licence line always reads 'We'll credit the ‹site name› on each one.' The copy table's template has no 'the', but Tom's D-25 example and the plan's must-have literal do ('the P2P Foundation Wiki'). One fixed rule, no name heuristics. Live, it reads 'We'll credit the Wikipedia on each one.', which is awkward. Tom to confirm."
  - "22-24: Licence lines are built in buildForm whenever the form is built with addresses: Check licences, a submit with errors shown again, and the final submit. The final submit therefore costs one extra page fetch per host (plus siteinfo for a wiki) before the batch starts. That's within T-22-68 (one per host per form build)."
  - "22-24: With JavaScript, a change to the textarea runs Check licences through that button's #ajax (web.js). The textarea has no #ajax: core disables the triggering element during its request, and the disabled textarea was left out of the POST when Import was pressed straight after editing."
  - "22-24: Check licences reports no errors (#limit_validation_errors []). Bad lines just get no licence line until the final submit, which lists them. UI-SPEC Part 3: errors on submit, not while typing."
  - "22-24: A repeated line (compared by canonical address) is a numbered error that blocks the submit, like the other bad lines. It isn't counted in 'Import ‹N› pages'."
  - "22-24: The no-licence alert's bold first line is the site name (data, not new copy), so two unlicensed sites give two alerts you can tell apart."
  - "22-24: The refresh confirmation is a page, not a modal. Initial focus is on 'Keep current version' (autofocus, plus a JS fallback). Escape and the cancel link go back to the report named by ?run=, or to the Import tab. UI-SPEC Part 3 asks for a modal; the plan allows either. Orchestrator to confirm."
  - "22-24: The refresh route's parameter is {topic}, not {node} (same path shape). With {node}, Open Social showed the node's hero and title instead of the question."
  - "22-24: A failed refresh row keeps the Topic's nid, so its report names and links the page. Import failures never carry a nid, so the report recognises a refresh run by a one-row web run whose row is refreshed, or failed with a nid."
  - "22-24: The refresh run's visibility and page type come from the Topic, its licence is empty, and the rights confirmation comes from the session and the request time (orchestrator default for D-25b, Tom to confirm)."

patterns-established:
  - "ImportFormTrait for every import form: visibilityElement($group, $preferred), topicTypeElement(), rightsElement() with validateRights(), errorSummary([[name, message], ...])"
  - "tests/modules/localnodes_import_save_spy for asserting a save was syncing (positive control included)"

requirements-completed: [KNOW-02]

coverage:
  - id: S3-1
    description: "S3 fields in order, copy, no licence picker; visibility public among the group's options (most open allowed otherwise); Reference default; posted page type outside topic_types refused with no run"
    requirement: KNOW-02
    verification:
      - kind: integration
        ref: "ImportWebPagesFormTest#testFieldsInOrder, #testVisibilityDefaultsToPublic, #testPageType"
        status: pass
    human_judgment: false
  - id: S3-2
    description: "Bad lines numbered in the summary and linked to the textarea; blank lines ignored; too many lines; no lines; a refused line never fetched"
    requirement: KNOW-02
    verification:
      - kind: integration
        ref: "ImportWebPagesFormTest#testBadLinesAreListedByNumber, #testTooManyLines, #testNoAddresses"
        status: pass
    human_judgment: false
  - id: S3-3
    description: "Detected licence lines per site with the deed link, the no-licence alert (unlicensed, CC BY-NC, unreadable), the Source box preview, one fetch per host per build, site name escaped"
    requirement: KNOW-02
    verification:
      - kind: integration
        ref: "ImportWebPagesFormTest#testP2pLicenceLineAndSourceBoxPreview, #testSitesWithoutAnOpenLicenceGetTheWarning, #testSiteNameIsEscaped"
        status: pass
    human_judgment: false
  - id: S3-4
    description: "Check licences rebuilds with the text kept and makes no run; the #ajax callback replaces the lines, preview and actions"
    verification:
      - kind: integration
        ref: "ImportWebPagesFormTest#testCheckLicencesRebuildsWithoutARun"
        status: pass
    human_judgment: false
  - id: S3-5
    description: "Rights checkbox required on the server (missing, 0); the web run records the current user and request time, empty licence; pasted order kept and the batch imports"
    requirement: KNOW-02
    verification:
      - kind: integration
        ref: "ImportWebPagesFormTest#testRightsCheckbox, #testValidLinesMakeOneRunInPastedOrder"
        status: pass
    human_judgment: false
  - id: S1
    description: "Landing: 'Import web pages' card and the empty-state links to both screens"
    verification:
      - kind: integration
        ref: "ImportWebPagesFormTest#testLandingOffersWebPages"
        status: pass
    human_judgment: false
  - id: R1
    description: "Refresh: new revision with the new sanitised body; nid, alias, comments, title and the four credit fields byte-identical; its own run with one refreshed row; original run and rows unchanged; success message and redirect to the new report"
    requirement: KNOW-02
    verification:
      - kind: integration
        ref: "RefreshFromSourceTest#testRefreshReplacesOnlyTheText"
        status: pass
      - kind: other
        ref: "Mutation: setting field_source_license to not_stated in RefreshFromSource made it fail on 'byte-identical'; reverted at once"
        status: pass
    human_judgment: false
  - id: R2
    description: "Confirmation copy, danger 'Refresh page', 'Keep current version' with autofocus, checkbox above the buttons and unticked; no fetch, run or change without the box (missing, 0, 'yes')"
    verification:
      - kind: integration
        ref: "RefreshFromSourceTest#testConfirmationCopy, #testRightsRequiredBeforeAnyFetch"
        status: pass
    human_judgment: false
  - id: R3
    description: "Report: refresh summary, 'Refreshed' row linking the page, duplicate web rows link the confirmation with ?run=, file duplicates don't; failed refresh keeps the page and shows the failure copy; Source box gets the refreshed date and keeps its credit; syncing save; 403 for members and visitors, 404 outside the group"
    verification:
      - kind: integration
        ref: "RefreshFromSourceTest#testRefreshRunReport, #testDuplicateRowLinksTheConfirmation, #testFailedFetchKeepsThePage, #testSourceBoxAfterRefresh, #testRefreshCreatesNoActivity, #testAccess"
        status: pass
    human_judgment: false
  - id: A11Y
    description: "axe on S3 empty, filled (live Check licences) and error, and on the refresh confirmation: zero violations of any impact"
    verification:
      - kind: e2e
        ref: "tests/a11y/web.spec.ts (4 passed)"
        status: pass
    human_judgment: false
  - id: MANUAL
    description: "Keyboard and VoiceOver pass of S3 and the confirmation, and Tom's unaided walkthrough (D-05)"
    verification:
      - kind: other
        ref: "not done in this plan"
        status: pending
    human_judgment: true
    rationale: "Part 5 manual gates belong to the phase's walkthrough"

duration: 40min
completed: 2026-11-05
---

# Phase 22 Plan 24: Import web pages and Refresh from source Summary

**Organizers can now paste up to 50 page addresses on "Import web pages". Each site gets one read-only licence line, for example "These pages are CC BY-SA 4.0. We'll credit the P2P Foundation Wiki on each one.", or a warning when it states no open licence. The form also shows the first page's Source box, the page type (default Reference) and a required rights checkbox. A page already in the group can be refreshed from its source: the text gets a new revision, and the address, comments and credit stay. Each refresh is its own import run, with its own rights record and one "Refreshed" row.**

## Performance

- **Duration:** about 40 min of work (14:35Z to 15:15Z), plus test runs of up to 20 min in the background
- **Tasks:** 3 of 3. Tasks 1 and 2 were RED then GREEN; Task 3 found one bug (fixed in `42568d3`)
- **Files:** 19 created (code, tests, test module, seed, axe results, evidence), 11 modified

## Accomplishments

- **S3 form** (`/group/{group}/import/web`, same group permission):
  - Fields in the UI-SPEC order:
    1. Page addresses (8 rows; help names the 50 limit from `max_urls`).
    2. Who can see these pages? (Public by default; the group's options only.)
    3. Detected licence lines and the "Check licences" button.
    4. Type of page (Reference by default).
    5. Source box preview of the first valid address.
    6. Rights checkbox, directly above "Import ‹N› pages" and "Back to import options".
  - Line checks, by line number:
    - "isn't a web address": no http(s) scheme or host.
    - "points to a private network address": fails `SafeFetcher::isAllowedUrl()`.
    - "is the same as line ‹m›": compared by canonical address.
    - Too many lines, and no lines.
    - Blank lines are skipped.
  - The summary lists every message, linked to its field. Focus moves to it (web.js).
- **Licence lines:**
  - The valid lines are grouped by host. Each host is asked once, through `licenseFor()` and the new `siteFor()`, which share one cached fetch per host.
  - Label, full name and deed come from `DetectedLicense`. The site name is escaped. A host with no open licence, an NC/ND licence or no answer gets the attention alert, with its site name as the first line.
- **Check licences:**
  - Without JavaScript it's a plain submit that only rebuilds the form, keeping the pasted text.
  - With JavaScript it's #ajax. A change to the textarea runs it too, and the response replaces the lines, the preview and the button (its count).
  - It never creates a run and reports no errors.
- **Server checks on Import:** lines, visibility, page type and rights (the raw value must be exactly "1"). The web run gets kind web, the visibility and page type, an empty licence, and `rights_confirmed_by`/`_at` from the session and the request time. Then it gets one queued item per line in pasted order, and `ImportBatch::build()` starts.
- **Refresh from source:**
  - `RefreshFromSource::refresh()` re-fetches through `WebPageExtractor::fetchPage()` (the 22-18 path). It saves only the body as a new revision, with a log message and the current user. The save is syncing, and the AI indexes are in batch tracking.
  - It writes the run's one row (refreshed with nid, canonical_url and revid; or failed with nid and reason) and finalises the run. No stream summary is posted, because no Topic was created.
  - `RefreshFromSourceConfirmForm` has the copy-table title, body and buttons. "Refresh page" is danger style; "Keep current version" is a default button with initial focus.
  - Its rights checkbox is checked before anything is fetched. On success: the status message, then the new run's report. Escape cancels.
  - A node that isn't a web-imported Topic of the group in the path gets a 404.
- **Report:**
  - Duplicate web rows have "Refresh from source", a link to the confirmation with `?run=`. Its accessible name includes the page title.
  - A refresh run's summary reads "‹title› was refreshed from its source." or "‹title› couldn't be refreshed. The current version stays."
- **Landing:** the "Import web pages" card and the empty-state link.
- **Shared code:** `ImportFormTrait` now holds the visibility, page type, rights and error-summary code that `UploadFilesForm` had. S2 behaves the same, and UploadFormTest passes unchanged.

## Task Commits

1. **Task 1 RED:** `6dd20dc` ImportWebPagesFormTest, 13 tests. All failed on their first planned assertion. RED_EVIDENCE_OK.
2. **Task 1 GREEN:** `af0705e` S3 form, route, trait, `siteFor()`, landing card, web.js, styles.
3. **Task 2 RED:** `3714daa` RefreshFromSourceTest (9 tests) and the save-spy test module. All failed on their first planned assertion. RED_EVIDENCE_OK.
4. **Task 2 GREEN:** `91ba0ff` refresh service, confirmation form and route, report link and summaries, Escape/focus in web.js.
5. **Fix found in Task 3:** `42568d3` the textarea no longer has #ajax; Check licences reports no errors.
6. **Task 3:** `5f9666d` web.spec.ts, seed-refresh.php, the steward project entry, four axe result files.
7. **Fix after review:** `cccd364` the S3 live region moves to the container that #ajax doesn't replace. The axe results were rerun.

## Test Results

- `--filter 'RefreshFromSourceTest|ImportWebPagesFormTest|RunReportTest|ImportAccessTest'` after the last code change: `OK (33 tests, 1353 assertions)`.
- `--filter 'ImportWebPagesFormTest|UploadFormTest|UploadRouteTest|ImportAccessTest|WebImportTest|UploadFidBindingTest'` after the trait refactor: `OK (38 tests, 1633 assertions)`. `--filter 'MediaWikiImportTest|ProvenanceTest'` after the `siteFor()` change: `OK (23 tests, 650 assertions)`.
- Whole module (`bash scripts/run-phpunit.sh html/modules/custom/localnodes_import`), rerun after `5f9666d`: `OK (242 tests, 5179 assertions)`. The only later change, `cccd364`, moves one `aria-live` attribute, and its own test was rerun (below). An earlier whole-module run that overlapped the fixes also gave `OK (242 tests, 5178 assertions)`.
- Exit status is 1 from deprecation notices only.
- `npx playwright test -c tests/a11y/playwright.config.ts web.spec.ts` (rerun after `cccd364`): 4 passed. axe-S3-empty, -filled, -error and axe-S4-refresh have 0 violations of any impact. `--filter ImportWebPagesFormTest` after `cccd364`: `OK (13 tests, 551 assertions)`.
- Live on DDEV: `siteFor()` gives "Wikipedia | CC BY-SA 4.0" for en.wikipedia.org and "example.com | none" for example.com. So the filled state showed one licence line and one alert.
- Mutation: forcing `field_source_license = not_stated` in the refresh made `testRefreshReplacesOnlyTheText` fail on "byte-identical". Reverted with `git checkout --`.
- Acceptance greps all match. `localnodes_import.web` is in the routing file. "doesn't say its pages can be reused", `rights_confirmed_at`, `licenseFor`, "Check licences" and `isAllowedUrl` are in ImportWebPagesForm. `rights_confirmed_at` and "Keep current version" are in the confirmation form. `OUTCOME_REFRESHED` and `setNewRevision` are in the service. "was refreshed from its source." and `localnodes_import.refresh` are in the report template.

## TDD Gate Compliance

- **Task 1:** RED `6dd20dc` came before GREEN `af0705e`. Evidence is in `.tdd-evidence/22-24-t1-red.json` (RED_EVIDENCE_OK, target_test_failed).
  - Semantic check: all 13 tests ran (390 assertions). 12 failed on "The S3 form exists" and the landing test on its missing card. setUp passed every time.
- **Task 2:** RED `3714daa` came before GREEN `91ba0ff`. Evidence is in `.tdd-evidence/22-24-t2-red.json` (RED_EVIDENCE_OK).
  - Semantic check: all 9 ran (281 assertions). 8 failed on "The refresh confirmation exists" and the duplicate-row test on the missing link. setUp's real batch import of the fixture passed every time.
- **Task 3:** no TDD (an axe spec). Its first run found a real bug, fixed in `42568d3`, with the kernel test updated to the new mechanism.

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 1 - Bug] A textarea with #ajax drops the addresses from the submit**
- **Found during:** Task 3 (first browser run of the error state).
- **Issue:** Pressing Import right after editing fired the textarea's change #ajax. Core disables the triggering element while its request runs, and a disabled textarea isn't posted. The server saw no addresses and said "Paste at least one page address."
- **Fix:**
  - The textarea has no #ajax. web.js runs the Check licences button's #ajax on change, which disables only the button.
  - Check licences now reports no errors (`#limit_validation_errors []`). With `[['addresses']]`, the change-triggered check showed core's error box while the person was still editing.
  - The kernel test asserts the new mechanism.
- **Commit:** `42568d3` (web.js part in `91ba0ff`)

**2. [Rule 1 - Bug] The {node} route parameter made Open Social show the node's page header**
- **Found during:** Task 3.
- **Issue:** The confirmation's h1 was the node title with its hero (Edit content, likes) instead of the question.
- **Fix:**
  - The parameter is `{topic}` (type entity:node), on the same path shape `/group/{group}/import/refresh/‹nid›`.
  - A `_title_callback` gives the question as the page title.
- **Commit:** `91ba0ff`

**3. [Rule 1 - Bug] Two submit buttons and a label that counts**
- **Issue:** Core matches the clicked button by its posted label. "Import ‹N› pages" can be posted with a label from an earlier build. Core then falls back to the first button, which is Check licences, so validation would be skipped and nothing imported.
- **Fix:** An `#after_build` makes the import button the fallback. "Check licences" never changes its label, so it's still recognised.
- **Commit:** `af0705e`

**4. [Rule 3 - Blocking] `WebPageExtractor::siteFor()` (a 22-18 file)**
- **Issue:** `licenseFor()` returns only the licence. The line needs the site name, and the preview needs the credited address.
- **Fix:** `siteFor()` caches one answer per host: licence, name, wiki siteinfo. `licenseFor()` reads the same cache. For a wiki, the preview address comes from siteinfo and `titleFromUrl()`, with no parse call.
- **Commit:** `af0705e`

**5. [Rule 3] `ImportFormTrait` and the UploadFilesForm refactor**
- Visibility, page type, rights and error summary are now shared code, not a copy.
- S2 is unchanged in behaviour: UploadFormTest, UploadRouteTest and UploadFidBindingTest pass.
- **Commit:** `af0705e`

**6. [Rule 3] Files not in `files_modified`**
- `localnodes_import.libraries.yml` (the `web` library)
- `js/web.js`
- `css/import.css`
- `localnodes_import.module` (report theme variables)
- `RunReportController.php` (row data and refresh summaries)
- `tests/a11y/playwright.config.ts` (web.spec.ts in the steward project)
- `tests/a11y/seed-refresh.php`
- The save-spy test module

**7. [Test harness] Kernel test mechanics, no behaviour change**
- The programmed-submit helpers set the request method to POST (needed for `rebuildForm()`).
- The refresh test reads the redirect after `setProgrammed(FALSE)`, because programmed forms never redirect.
- Helpers were renamed where they clashed with KernelTestBase (`render`, `xpath`).

**8. [Scope] Page, not modal**
- The confirmation is a page with the Part 3 behaviours that make sense there: initial focus on the safe choice, Escape cancels, and the cancel link goes back to the report.
- A modal (focus trap) wasn't built. The plan's Task 3 allows "Escape (modal variant) or the cancel link".

**9. [Rule 1 - Accessibility] The live region was inside the replaced element**
- **Issue:** `aria-live` sat on the licence-lines container, which the #ajax response replaces. A replaced live region isn't reliably announced.
- **Fix:** The region is now the stable container around the lines and the button.
- **Commit:** `cccd364`

**Total deviations:** 4 bug fixes, 2 structural additions, 1 set of extra files, 1 set of test-harness fixes and 1 scope note. **Impact:** every must-have truth holds. The refresh route's parameter name differs from the plan: `{topic}`, same path shape.

## Known Stubs

None.

## Threat Flags

| Flag | File | Description |
|------|------|-------------|
| threat_flag: fetch-on-demand | html/modules/custom/localnodes_import/src/Form/ImportWebPagesForm.php | Each "Check licences" (and each textarea change with JavaScript) is a new request, so it fetches each host once again (cached per request only). Bounded by the group import permission, 50 lines, refused lines never fetched, and SafeFetcher's per-host interval. Same surface as T-22-68, but repeated clicks repeat the fetches. |

## Decisions for Tom or the orchestrator

1. **"credit the ‹site name›"**: the always-"the" rule reads "We'll credit the Wikipedia on each one." for Wikipedia. Options:
   - keep it;
   - drop "the" (the copy-table template: "credit P2P Foundation Wiki");
   - use "the" only when the name ends in "Wiki" (a heuristic).
2. **Confirmation as page or modal**: the UI-SPEC asks for a modal. The page meets the keyboard rules except a focus trap.
3. **Refresh as its own run** (D-25b orchestrator default) is built as specified. Tom still has to confirm.
4. **web.spec.ts fetches en.wikipedia.org and example.com live** from the DDEV site (accepted in the D-25 defaults).
5. **REQUIREMENTS.md** checkboxes were not touched; `requirements-completed: [KNOW-02]` is only claimed here, as 22-23 did for KNOW-01.

## Next Phase Readiness

- 22-25 (S5 search status) can render into the landing's `#status`. Both choice cards are now there.
- The S1 choice cards have no styles of their own yet. A screenshot on DDEV shows two stacked, bulleted-list cards with large headings and no icon, where the UI-SPEC asks for side by side from 768px, a 20px heading and an icon. This was the same before this plan, but S1 isn't in any axe spec. It's for 22-25, which touches S1.
- Past imports (D-21) should count a refresh run as "1 refreshed from its source". The breakdown line already exists in RunReportController.
- Manual keyboard/VoiceOver passes of S3 and the confirmation are still open (D-05).
- The RED evidence files' `runStartedAt` values are approximate (rounded by hand), not captured from the runner.

## Self-Check: PASSED

- All 19 files in `key-files.created` exist.
- The plan's 7 commits are ancestors of HEAD: `6dd20dc`, `af0705e`, `3714daa`, `91ba0ff`, `42568d3`, `5f9666d`, `cccd364`.
- The working tree under `html/` and `tests/a11y/` is clean.
