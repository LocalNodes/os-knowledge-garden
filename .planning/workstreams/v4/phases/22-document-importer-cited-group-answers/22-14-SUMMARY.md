---
phase: 22-document-importer-cited-group-answers
plan: 14
subsystem: ui
tags: [drupal, file-upload, csrf, tempstore, form-api, playwright, axe, a11y, d-11, d-25, d-26]
status: complete

requires:
  - phase: 22-07
    provides: UploadFilesForm (no-JS path), ImportRun/ImportItem entities, ImportBatch, run report
  - phase: 22-11
    provides: Playwright + axe harness (personas, checkA11y, LN_GROUP)
  - phase: 22-13
    provides: TopicFactory file pipeline that the batch runs
provides:
  - "POST /group/{group}/import/files/upload (localnodes_import.upload_file): one file per request, X-CSRF-Token + group permission, 200 {fid} / 422 {error}"
  - "PrivateTempStore localnodes_import uploads:{gid} = [fid => uploaded name]; form accepts only bound, owned, temporary fids"
  - "Full S2 form: visibility (group's allowed set, default group), Type of page (default Reference), licence text (255), credit, rights checkbox, hidden fids/not_uploaded/refused, error summary"
  - "ImportRun base fields rights_confirmed_by, rights_confirmed_at, topic_type; licence widened to 255 with empty default"
  - "_localnodes_import_create_reference_term() called from hook_install"
  - "Topic field field_source_license_text (string 255), hidden from Topic displays"
  - "Library localnodes_import/upload (js/upload.js, css/import.css) with drupalSettings localnodes_import.upload"
  - "UploadRules service (localnodes_import.upload_rules): allow-list, size limit, refusal codes and copy"
  - "checkA11y(page, screen, state, {include, exclude}) scoping option"
affects: [22-18, 22-20, 22-26, 22-15]

actuals:
  tokens: 32000    # chars/4 over the realized diff, excluding the six axe JSON result files
  tasks: 3
  commits: 5       # git rev-list --count e6a5612..9870734; all five are this plan's (no foreign commits landed in the window)
plan_head_before: e6a5612e025765add31c54aa7e7183bae9cdab86
plan_head_after: 9870734

tech-stack:
  added: []
  patterns:
    - "Per-file XHR upload as progressive enhancement over a native multiple file input; ids bound server-side in private tempstore"
    - "Form error summary built in validateForm (the failed form isn't rebuilt), with #parents on each child"
    - "Raw-input check for required checkboxes: core's Checkbox value callback treats any posted value, even '0', as ticked"
    - "Axe scoped to '#block-socialblue-content' and 'h1' so pre-existing DeepChat/socialblue violations don't mask a screen's own result"

key-files:
  created:
    - html/modules/custom/localnodes_import/src/Controller/UploadController.php
    - html/modules/custom/localnodes_import/src/UploadRules.php
    - html/modules/custom/localnodes_import/js/upload.js
    - html/modules/custom/localnodes_import/css/import.css
    - html/modules/custom/localnodes_import/localnodes_import.libraries.yml
    - html/modules/custom/localnodes_import/config/install/field.storage.node.field_source_license_text.yml
    - html/modules/custom/localnodes_import/config/install/field.field.node.topic.field_source_license_text.yml
    - html/modules/custom/localnodes_import/tests/src/Kernel/UploadRouteTest.php
    - html/modules/custom/localnodes_import/tests/src/Kernel/UploadFidBindingTest.php
    - html/modules/custom/localnodes_import/tests/src/Kernel/UploadFormTest.php
    - html/modules/custom/localnodes_import/tests/src/Kernel/Support/UploadRequestTrait.php
    - tests/a11y/upload.spec.ts
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/a11y/axe-S2-{empty,filled,error,rights-unticked,in-progress,finished}.json
  modified:
    - html/modules/custom/localnodes_import/src/Form/UploadFilesForm.php
    - html/modules/custom/localnodes_import/src/Entity/ImportRun.php
    - html/modules/custom/localnodes_import/localnodes_import.install
    - html/modules/custom/localnodes_import/localnodes_import.routing.yml
    - html/modules/custom/localnodes_import/localnodes_import.services.yml
    - html/modules/custom/localnodes_import/tests/src/Kernel/ImportTracerTest.php
    - tests/a11y/helpers/axe.ts
    - tests/a11y/playwright.config.ts

key-decisions:
  - "Rights checkbox is validated on the raw user input being exactly '1' as well as the processed value, because Drupal's checkbox value callback turns a posted '0' into the return value (ticked)"
  - "Licence text has no #maxlength (core's own length message would replace the copy-table one); the browser hint is an HTML maxlength=255 attribute and validateForm enforces 255 with 'Shorten the licence to 255 characters or fewer.'"
  - "A group without its own field_group_allowed_visibility (or with it empty) still gets 'group' (the D-09 default) offered; real flexible groups use their allowed list only"
  - "Tempstore holds fid => cleaned uploaded name, so item titles and report rows use the name the organizer chose, not core's renamed file"
  - "Over-size no-JS POST copy (not in the UI-SPEC table): 'The files you chose add up to more than ‹post_max_size› MB. Without JavaScript you can import up to ‹max_file_uploads› files and ‹post_max_size› MB at a time. For more, import in a few rounds.'"
  - "UploadRules service is the single source for allow-list, size limit, refusal codes and copy, shared by form, endpoint and (through drupalSettings) upload.js"

patterns-established:
  - "upload.js sets the primary button's text (socialblue renders <button>), keeping its value so Drupal still finds the triggering element; final submit uses form.submit() with the file input disabled"

requirements-completed: [KNOW-01, DES-01]  # declared by this plan; NOT marked complete in REQUIREMENTS.md: requirements.ready-ids returned ready=[] (sibling plans still open)

coverage:
  - id: D1
    description: "One-file JSON upload endpoint: CSRF header + permission, core validators, temporary private file bound in tempstore; 422 copy for exe, xlsx, 21 MB and empty files"
    requirement: KNOW-01
    verification:
      - kind: integration
        ref: "html/modules/custom/localnodes_import/tests/src/Kernel/UploadRouteTest.php"
        status: pass
    human_judgment: false
  - id: D2
    description: "Form accepts only fids that are bound, owned and temporary; run records rights_confirmed_by/at and topic_type; licence 255 wide, empty default"
    requirement: KNOW-01
    verification:
      - kind: integration
        ref: "html/modules/custom/localnodes_import/tests/src/Kernel/UploadFidBindingTest.php"
        status: pass
    human_judgment: false
  - id: D3
    description: "Full S2 form: visibility, Type of page (Reference), licence text, credit, rights checkbox, error summary, no-JS limits, over-size POST error, refused/not-uploaded rows, button label; Reference helper and field_source_license_text"
    requirement: KNOW-01
    verification:
      - kind: integration
        ref: "html/modules/custom/localnodes_import/tests/src/Kernel/UploadFormTest.php"
        status: pass
      - kind: integration
        ref: "bash scripts/run-phpunit.sh --group phase22 html/modules/custom/localnodes_import (50 tests OK)"
        status: pass
    human_judgment: false
  - id: D4
    description: "upload.js per-file transport over the native input, with rights check before sending, progress, retry, stop and auto-submit; six S2 states with zero axe violations"
    requirement: DES-01
    verification:
      - kind: automated_ui
        ref: "npm run test:a11y (tests/a11y/upload.spec.ts: 7 passed; a11y/axe-S2-*.json, 0 violations each)"
        status: pass
      - kind: e2e
        ref: "DDEV run 4 from the 'finished' spec: topic_type Reference, rights_confirmed_by uid 10, rights_confirmed_at set, status finished"
        status: pass
    human_judgment: false
  - id: D5
    description: "DDEV dev site carries the new ImportRun columns, the 255 licence, field_source_license_text and one Reference term"
    verification:
      - kind: other
        ref: "ddev drush php:eval change-list + Reference term check -> READY"
        status: pass
    human_judgment: false
  - id: D6
    description: "Upload screen feels right to an organizer: drop zone, row layout, wording, retry and stop behaviour under a real slow connection"
    verification: []
    human_judgment: true
    rationale: "Retry and Stop are exercised only by code paths, not by the spec (the spec holds a response but doesn't fail or stop one); visual quality and real-network behaviour need a person"

duration: ~50min
completed: 2026-11-05
---

# Phase 22 Plan 14: Upload files (S2) Summary

**Per-file JSON uploads with CSRF header and tempstore fid binding, the full Upload files form (visibility, Reference page type, licence text, credit, required rights checkbox recorded on the run), upload.js with progress/retry/stop, and six S2 axe states at zero violations.**

## Performance

- **Duration:** about 50 min (first commit 20:02, last code commit 20:3x local, 2026-11-04)
- **Tasks:** 3 of 3
- **Files:** 26 changed (13 created source/test files, 8 modified, 6 axe result files)

## Accomplishments

- An organizer can choose or drop 21+ files in one action; upload.js sends them one per POST to `/group/{gid}/import/files/upload?_format=json` with the `X-CSRF-Token` header, so PHP's 20-file and post-size limits never drop a file (D-11).
- The endpoint runs core's upload handler with the extension, size (min of 20 MB and the PHP limit) and name-length constraints, returns the copy-table string on refusal, stores a temporary private file and binds `fid => name` to the user and group in private tempstore. The form ignores any fid that isn't bound, owned by the current user and temporary (T-22-36).
- The form follows UI-SPEC S2 order and copy: "Choose your files" with the no-JS note (runtime `max_file_uploads` and `post_max_size`), "Who can see these pages?" limited to the group's allowed set and defaulting to group, "Type of page" defaulting to Reference, "Licence (if you know it)", "Credit", and the rights checkbox directly above "Import files" with "Back to import options" beside it.
- Server checks: visibility against the group, `topic_type` against topic_types, licence length, and rights (raw input must be "1"). The error summary "Fix these to continue" links each error to its field and gets focus (server and JS).
- Each run records `rights_confirmed_by` (current user), `rights_confirmed_at` (request time), `topic_type`, trimmed licence text and credit. Refused and not-uploaded files become item rows, so the report lists every chosen file.
- 22-07 follow-up: three new ImportRun base fields; the licence is 255 wide with no default; `_localnodes_import_create_reference_term()` runs in hook_install; `field_source_license_text` ships and is hidden from Topic displays.
- `npm run test:a11y`: 9 passed (smoke's login axe is the known expected failure); `upload.spec.ts` covers all six states plus keyboard reach of "Choose files", "Remove ‹name›" button names, Reference default, the 21-file count line and zero upload requests while the box is unticked.

## Task Commits

1. **Task 1: endpoint, binding, run fields**: `a738221` (test, RED), `0a4ae9a` (feat, GREEN)
2. **Task 2: full form**: `d7131d2` (test, RED), `ea51e3e` (feat, GREEN)
3. **Task 3: upload.js, styles, axe spec, DDEV in-place step**: `9870734` (feat)

## TDD Gate Compliance

- Task 1 RED: `UploadRouteTest` + `UploadFidBindingTest`, 6 tests, 6 failures, 0 errors, every failure on the intended assertion (missing route, missing controller, missing run fields, submission not validating). JUnit record `html/sites/simpletest/red/t1.json` (gitignored) → `gsd-tools check tdd-red-evidence`: **RED_EVIDENCE_OK** (target `UploadRouteTest#testAccess`). GREEN: 6 tests OK.
- Task 2 RED: `UploadFormTest`, 11 tests, 10 failures, 0 errors. `testNoJavaScriptNote` already passed at RED because 22-07's note printed `Environment::getUploadMaxSize()`, which equals `post_max_size` (100M) on DDEV; the GREEN form now reads `post_max_size` itself. Record `html/sites/simpletest/red/t2.json` → **RED_EVIDENCE_OK** (target `UploadFormTest#testRightsCheckbox`). GREEN: 11 tests OK; the module's phase22 group: 50 tests OK.

## DDEV in-place step (dev site only)

localnodes_import was already enabled on DDEV, so the additions were applied in place with one idempotent `drush php:script` (kept at gitignored `html/sites/simpletest/ln-22-14-inplace.php`), after a `drush cr` so the new base fields were visible. This was not an update hook, an entrypoint change or a deploy step, and the module was not uninstalled. What the script did:
1. `installFieldStorageDefinition()` for `rights_confirmed_by`, `rights_confirmed_at`, `topic_type`.
2. Widened `license` through `updateFieldStorageDefinition()`: the run table had 0 rows. If it had rows, the script would use schema `changeField` + `setLastInstalledFieldStorageDefinition`.
3. Created `field.storage.node.field_source_license_text` and `field.field.node.topic.field_source_license_text` from the module YAML, ran `_localnodes_import_hide_source_fields()`.
4. `_localnodes_import_create_reference_term()` → tid 5.
The plan's check now prints READY: an empty change list and exactly one Reference term. Fresh installs get all of this from the entity definitions and hook_install (22-26 reinstalls fresh).

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 2 - Missing critical] Rights checkbox needed a raw-input check**
- **Found during:** Task 2
- **Issue:** Core's `Checkbox::valueCallback()` returns `#return_value` for any posted input, so a crafted POST with `rights_confirmed=0` would count as ticked (T-22-83).
- **Fix:** validateForm requires the raw user input to be exactly "1" and the processed value to be 1. UploadFormTest covers both a missing value and a posted 0.
- **Files:** UploadFilesForm.php. **Commit:** ea51e3e

**2. [Rule 1 - Bug] Button label written to `value` on a `<button>`**
- **Found during:** Task 3 (axe spec)
- **Issue:** socialblue renders the submit as `<button>`, so setting `.value` changed nothing visible.
- **Fix:** `setButtonLabel()` sets textContent on a `<button>` and keeps its value, so Drupal still finds the triggering element.
- **Files:** js/upload.js. **Commit:** 9870734

**3. [Rule 3 - Blocking] Error summary added after build lacked `#parents`**
- **Found during:** Task 2. FormErrorHandler walks every element and failed on the summary added in validateForm. Each summary child now sets `#parents`. **Commit:** ea51e3e

**4. [Rule 3 - Blocking] ImportTracerTest submitted without the now-required rights box**
- **Fix:** it posts `rights_confirmed => 1`. Without its own allowed-visibility list, the tracer group needs the D-09 'group' default, which leads to deviation 5. **Commit:** ea51e3e

**5. [Rule 2] Visibility fallback**
- social_group's fallback branch (no `field_group_allowed_visibility`) offers public and community but not group. The form adds 'group' when the group has no allowed list, so the D-09 default exists. Real flexible groups use their list as is.

**6. [Rule 2] Licence #maxlength**
- `#maxlength` is unset so core's generic length error can't replace "Shorten the licence to 255 characters or fewer."; the 255 browser hint is an HTML attribute.

**7. Files outside the plan's list (all small, Rule 3)**
- `src/UploadRules.php` + its `localnodes_import.services.yml` entry: shared allow-list, limit and copy.
- `tests/src/Kernel/Support/UploadRequestTrait.php`: routed request and fake upload helpers.
- `tests/a11y/playwright.config.ts`: `upload.spec.ts` added to STEWARD_SPECS.
- `tests/a11y/helpers/axe.ts`: optional `{include, exclude}`. DeepChat sits inside `<main>`, so S2 scopes to `#block-socialblue-content` and `h1`. The 3-argument calls behave as before.

**8. Copy not in the UI-SPEC table**
- Over-size no-JS POST: "The files you chose add up to more than ‹post_max_size› MB. Without JavaScript you can import up to ‹max_file_uploads› files and ‹post_max_size› MB at a time. For more, import in a few rounds."
- Field-level fallbacks: "Choose who can see these pages." and "Choose a type of page." Generic endpoint failure: "Something went wrong on our side. Try importing it again." (reuses the "Failed: unknown" row). The UI-SPEC can adopt or change these.

**Total deviations:** 8 (1 bug, 3 missing-critical, 4 blocking/scope). **Impact:** no architectural change; every addition supports the planned behaviour.

## Known Stubs

None that block this plan's goal. Planned hand-offs (not stubs):
- `run.topic_type` is stored, but TopicFactory still assigns the "Content" term. 22-18 switches it to the run's type.
- `run.license` (upload licence text) is stored, but nothing writes `field_source_license_text` or renders it yet. 22-18 writes it and 22-20 renders it in the Source box.
- Refused and not-uploaded rows exist with reason codes. The report shows their badge word ("Not imported" / "Not uploaded") but not the reason copy yet. The report plan for S4 owns the per-reason copy.

## Threat Flags

None beyond the plan's register. The new endpoint is T-22-35/36/37, mitigated and tested.

## Next Phase Readiness

- 22-18 can read `run.topic_type`, `run.license` and `run.credit`, and write `field_source_license_text`.
- 22-20 can render `field_source_license_text`.
- Any later screen can scope axe with `checkA11y(..., { include: ['#block-socialblue-content', 'h1'] })`.

## Self-Check: PASSED

- All created files exist on disk; commits a738221, 0a4ae9a, d7131d2, ea51e3e, 9870734 are ancestors of HEAD.
- Acceptance greps: route token requirement 1; three run fields present; `setDefaultValue('not_stated')` gone; licence 255 and "Licence"; form copy strings 1+ each; `ini_get('max_file_uploads')` 2; licence-text storage YAML present; no innerHTML in upload.js.
- Plan verification: Kernel (UploadRouteTest, UploadFidBindingTest, UploadFormTest) green; upload.spec.ts green with six axe-S2 JSONs at 0 violations; DDEV READY.
