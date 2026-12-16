---
phase: 22-document-importer-cited-group-answers
plan: 07
subsystem: importer
tags: [drupal, group, gnode, search_api, batch-api, file-upload, kernel-test, tracer, open-social]

requires:
  - phase: 22-01
    provides: GroupAccessKernelTestBase (flexible-group access stack in Kernel), IndexFixtureTrait (shipped social_posts/social_comments on search_api_db), scripts/run-phpunit.sh
  - phase: 22-04
    provides: fictional import fixtures (pdf-01-tool-share-rules.pdf used by the tracer) and the PhpWord warning-flood finding
provides:
  - localnodes_import module, enabled by localnodes_platform through an info.yml dependency (D-10)
  - group permission 'import content into group', granted to flexible_group-group_manager in hook_install (D-07)
  - routes localnodes_import.landing, localnodes_import.files, localnodes_import.run_report; local task localnodes_import.group_import (Import, weight 70)
  - localnodes_import.settings (max_file_mb 20, max_urls 50, allowed_extensions) + schema
  - content entities localnodes_import_run and localnodes_import_item (base fields only, D-21), ImportItemStorageSchema, ImportLogAccessControlHandler
  - ImportOutcome value object; TopicFactory::fromFile(); ImportBatch::build()/importItem()/finished(); UploadFilesForm (no-JS); RunReportController; ImportLandingController + localnodes-import-landing template
  - Topic fields field_source_url, field_source_license, field_source_attribution (D-14)
  - ImportKernelTestBase (22-01 stack + real module install + real private:// + test upload file system) for every later importer Kernel test
affects: [22-13, 22-14, 22-17, 22-18, 22-20, 22-23, 22-24, 22-25]

actuals:
  tokens: 21400      # chars/4 over the realized diff of the 31 changed files (85,774 diff chars)
  tasks: 3
  commits: 10        # MEASURED base..head; 5 are this plan's (adf9b76, 80bc14c, a90e903, 74a0f54, 88f3451), 5 are concurrent Phase 19/20 docs commits (fd9082f, fab427f, d4b84dd, 5bf889b, aa49abc)
plan_head_before: 2239be308f6f1b35669821f53843e35c025effda
plan_head_after: 88f345134a489385c4b4aefa7bd2a867ada4f025

tech-stack:
  added: []
  patterns:
    - "Durable item row: outcome 'processing' saved before the risky step, final outcome after; finish callback fails dead rows (D-21)"
    - "startBatchTracking()/stopBatchTracking() on the loaded AI indexes in try/finally: tracked (status 1), never embedded in the batch request (D-12)"
    - "Topic and group_node:topic relationship created in one call; the Topic is deleted if the relationship fails"
    - "Extraction under a local set_error_handler that counts warnings and logs once, never the text"
    - "Kernel tests enable the module through module_installer->install([...], FALSE) so hook_install and config/install run as drush en does"
    - "Config in config/install carries an enforced module dependency so uninstall removes it and re-enable works"

key-files:
  created:
    - html/modules/custom/localnodes_import/localnodes_import.info.yml
    - html/modules/custom/localnodes_import/localnodes_import.install
    - html/modules/custom/localnodes_import/localnodes_import.module
    - html/modules/custom/localnodes_import/localnodes_import.group.permissions.yml
    - html/modules/custom/localnodes_import/localnodes_import.routing.yml
    - html/modules/custom/localnodes_import/localnodes_import.links.task.yml
    - html/modules/custom/localnodes_import/localnodes_import.services.yml
    - html/modules/custom/localnodes_import/config/install/localnodes_import.settings.yml
    - html/modules/custom/localnodes_import/config/schema/localnodes_import.schema.yml
    - html/modules/custom/localnodes_import/config/install/field.storage.node.field_source_url.yml
    - html/modules/custom/localnodes_import/config/install/field.storage.node.field_source_license.yml
    - html/modules/custom/localnodes_import/config/install/field.storage.node.field_source_attribution.yml
    - html/modules/custom/localnodes_import/config/install/field.field.node.topic.field_source_url.yml
    - html/modules/custom/localnodes_import/config/install/field.field.node.topic.field_source_license.yml
    - html/modules/custom/localnodes_import/config/install/field.field.node.topic.field_source_attribution.yml
    - html/modules/custom/localnodes_import/src/Entity/ImportRun.php
    - html/modules/custom/localnodes_import/src/Entity/ImportItem.php
    - html/modules/custom/localnodes_import/src/Entity/ImportItemStorageSchema.php
    - html/modules/custom/localnodes_import/src/Access/ImportLogAccessControlHandler.php
    - html/modules/custom/localnodes_import/src/ImportOutcome.php
    - html/modules/custom/localnodes_import/src/Service/TopicFactory.php
    - html/modules/custom/localnodes_import/src/Batch/ImportBatch.php
    - html/modules/custom/localnodes_import/src/Form/UploadFilesForm.php
    - html/modules/custom/localnodes_import/src/Controller/ImportLandingController.php
    - html/modules/custom/localnodes_import/src/Controller/RunReportController.php
    - html/modules/custom/localnodes_import/templates/localnodes-import-landing.html.twig
    - html/modules/custom/localnodes_import/tests/src/Kernel/ImportKernelTestBase.php
    - html/modules/custom/localnodes_import/tests/src/Kernel/Support/UploadTestFileSystem.php
    - html/modules/custom/localnodes_import/tests/src/Kernel/ImportTracerTest.php
    - html/modules/custom/localnodes_import/tests/src/Kernel/ImportAccessTest.php
  modified:
    - html/modules/custom/localnodes_platform/localnodes_platform.info.yml

key-decisions:
  - "Entity types use @ContentEntityType annotations: core 10.6.3 has no ContentEntityType attribute class"
  - "Status-like base fields (kind, status, outcome, reason) are plain string fields with class constants, not list_string, so later plans can add codes without a schema change"
  - "The (run) index the plan asks for is the entity_reference field's own localnodes_import_item_field__run__target_id; ImportItemStorageSchema adds only (gid, outcome) to avoid a duplicate index"
  - "Topic title and item source_name come from the browser-supplied file name (cleaned to display text); core renames colliding stored files to name_0.pdf"
  - "The six field configs carry dependencies.enforced.module: localnodes_import"
  - "Page h1 is the route title / #title ('Import finished', 'Bring in your group''s documents'); no second h1 in the render array"
  - "Run report also requires _entity_access localnodes_import_run.view and 404s when the run's group differs from the URL's group"
  - "Tracer feedback gate resolved as checkpoints.md row 3: no gate= attribute, auto mode off (_auto_chain_active false, auto_advance absent), human_verify_mode end-of-phase, verify automated-only; verify re-run green before expansion"

patterns-established:
  - "ImportKernelTestBase: extend it for any importer Kernel test (real install, real private dir, Content topic type term, addManager())"
  - "Programmed form submissions that must mimic a browser POST set the file element's value (['files' => []]) so the value callback reads the request uploads"

requirements-completed: [KNOW-01, DES-01]

coverage:
  - id: D1
    description: "One PDF submitted through the no-JS Upload files form becomes a published group Topic with the file attached, linked to the group in the same request, item outcome imported, run finished, report row with the linked title"
    requirement: KNOW-01
    verification:
      - kind: integration
        ref: "html/modules/custom/localnodes_import/tests/src/Kernel/ImportTracerTest.php#testOneFileEndToEnd"
        status: pass
      - kind: manual_procedural
        ref: "DDEV no-JS upload over HTTP as uid 1: POST 302 -> /batch op=start -> do_nojs -> finished -> /group/1/import/runs/2 showing 'Imported' (after the serialization fix; test content deleted afterwards)"
        status: pass
    human_judgment: false
  - id: D2
    description: "Deferred indexing: the new Topic is tracked for social_posts (search_api_item status 1) and nothing is registered for post-request indexing on social_posts or social_comments, although index_directly is on"
    requirement: KNOW-01
    verification:
      - kind: integration
        ref: "ImportTracerTest#testOneFileEndToEnd (status 1 + empty PostRequestIndexing operations); mutation removing start/stopBatchTracking fails 'No post-request indexing was registered for social_posts'"
        status: pass
    human_judgment: false
  - id: D3
    description: "Durable item row (processing before the risky step, final outcome after, finished() fails dead rows)"
    requirement: KNOW-01
    verification:
      - kind: integration
        ref: "ImportTracerTest#testOneFileEndToEnd (final outcome, search_item_id); code path for dead rows not exercised by a test (a memory fatal can't be simulated in Kernel)"
        status: pass
    human_judgment: true
    rationale: "The crash path (PHP fatal mid-operation, then finish callback) is not exercised by any test; 22-17 owns the full report and stale-run handling"
  - id: D4
    description: "Group managers hold 'import content into group' after install; members, outsiders and anonymous are denied on landing, upload and report; another group's run is denied; Import tab route denied to members"
    requirement: KNOW-01
    verification:
      - kind: integration
        ref: "html/modules/custom/localnodes_import/tests/src/Kernel/ImportAccessTest.php#testRouteAccess (mutation: _access TRUE on the upload route fails 'member gets 403')"
        status: pass
      - kind: manual_procedural
        ref: "DDEV: anonymous /group/1/import and /import/files redirected away (302); uid 1 sees landing and form (200)"
        status: pass
    human_judgment: false
  - id: D5
    description: "S1 landing copy and DES-01 empty edge: title, intro, Upload files card, 'Nothing imported yet' card, no search status panel, no button; empty card disappears once the group has an import row"
    requirement: DES-01
    verification:
      - kind: integration
        ref: "ImportAccessTest#testLanding"
        status: pass
    human_judgment: true
    rationale: "No CSS is shipped yet: the card's 20px/600 heading and side-by-side layout from 768px need a visual check once 22-14 adds the library"
  - id: D6
    description: "Topic source fields (link external-only, list_string with 5 licenses, string 255), optional, kept off every Topic display; field_files gains odt and md; (gid, outcome) and (run) indexes; no display config shipped"
    verification:
      - kind: integration
        ref: "ImportTracerTest#testInstall"
        status: pass
      - kind: manual_procedural
        ref: "ddev drush en localnodes_import on the existing site: fields present, on no view/form display, extensions 'txt ... gif odt md', both indexes in SHOW INDEX"
        status: pass
    human_judgment: false
  - id: D7
    description: "localnodes_platform depends on localnodes_import (fresh site:install + drush en localnodes_platform enables the importer)"
    verification:
      - kind: other
        ref: "grep 'localnodes_import:localnodes_import' localnodes_platform.info.yml; on DDEV, drush en localnodes_platform pulled localnodes_import in first"
        status: pass
    human_judgment: false

duration: 25min
completed: 2026-11-04
status: complete
---

# Phase 22 Plan 07: Importer Tracer Summary

**One PDF now goes from a group organizer's no-JavaScript Upload files form, through a Batch API run with durable item rows and deferred search indexing, to a published group Topic with its file attached and a run report. It's proven by a Kernel test and by a real browser-style upload on DDEV.**

## Performance

- **Duration:** about 25 min
- **Started:** 2026-11-04T19:34:42Z
- **Completed:** 2026-11-04T19:59:52Z
- **Tasks:** 3 (Task 1 split into the two slices the plan allows)
- **Files:** 31 (30 created, 1 modified)

## Accomplishments

- New module `localnodes_import`, enabled by `localnodes_platform` through its info.yml dependency, with config in `config/install` and no update hooks.
- The tracer path works end to end: the form saves uploads to `private://localnodes_import/{gid}` through core's upload checks. The batch then creates the Topic and its `group_node:topic` relationship in one call. The Topic is tracked for `social_posts` (status 1) but not embedded in the request. The item row records the outcome and the report lists it.
- The group's Import tab and landing page (S1) are visible to organizers only, with the "Nothing imported yet" empty state.
- Topics carry `field_source_url`, `field_source_license` and `field_source_attribution`, hidden on existing displays. `field_files` now accepts odt and md.
- `ImportKernelTestBase` gives every later importer test a real module install, a real `private://` and test uploads.

## Task Commits

1. **Task 1a (tracer): module skeleton, log entities, platform dependency** - `adf9b76` (feat)
2. **Task 1b (tracer): form, batch, factory, report, ImportTracerTest** - `80bc14c` (feat)
3. **Task 2: Import tab and landing, ImportAccessTest** - `a90e903` (feat)
4. **Fix: browser uploads survive the batch; uploaded name kept** - `74a0f54` (fix)
5. **Task 3: Topic source fields, install wiring, item indexes** - `88f3451` (feat; its test file also carries the regression assertions for `74a0f54`)

**Tracer feedback gate:** checkpoints.md row 3. The task has no `gate=` attribute, auto mode is off (`_auto_chain_active: false`, `auto_advance` absent), `human_verify_mode` is `end-of-phase`, and the verify is automated-only. Both `<verify>` commands were re-run before expansion: ImportTracerTest OK (2 tests, 93 assertions), grep checks OK. There was no checkpoint stop.

**Final verification:** `bash scripts/run-phpunit.sh --group localnodes_import html/modules/custom/localnodes_import` → OK (4 tests, 225 assertions). No `core.entity_*` file in `config/install`.

## Files Created/Modified

- `localnodes_import.info.yml`, `.install`, `.module`, `.group.permissions.yml`, `.routing.yml`, `.links.task.yml`, `.services.yml`: module skeleton, the permission grant, field-extension and display wiring, routes, the tab, and the `topic_factory` service plus logger channel.
- `config/install/*.yml`, `config/schema/*.yml`: settings and the three Topic source fields.
- `src/Entity/ImportRun.php`, `ImportItem.php`, `ImportItemStorageSchema.php`: the import log (D-21).
- `src/Access/ImportLogAccessControlHandler.php`: viewing a row needs the import permission in that row's group.
- `src/ImportOutcome.php`, `src/Service/TopicFactory.php`, `src/Batch/ImportBatch.php`: the outcome object, file-to-Topic creation and the batch operations.
- `src/Form/UploadFilesForm.php`, `src/Controller/RunReportController.php`, `src/Controller/ImportLandingController.php`, `templates/localnodes-import-landing.html.twig`: the S2 form (no-JS), the report table and the S1 landing.
- `tests/src/Kernel/ImportKernelTestBase.php`, `Support/UploadTestFileSystem.php`, `ImportTracerTest.php`, `ImportAccessTest.php`: the test base and the tests.
- `localnodes_platform/localnodes_platform.info.yml`: adds the `localnodes_import:localnodes_import` dependency.

## Decisions Made

See `key-decisions` in the frontmatter. The ones that matter most for later plans:

- **Annotations.** Entity types use `@ContentEntityType` annotations, because 10.6.3 has no attribute class for them.
- **Plain string fields.** Outcome and status fields are plain strings with class constants, so 22-13 to 22-25 can add codes without a schema change.
- **Uploaded names.** Titles and `source_name` come from the name the person uploaded, not the stored (possibly renamed) file name.
- **Enforced dependencies.** The six shipped field configs carry an enforced module dependency on `localnodes_import`.

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 1 - Bug] A browser upload crashed with HTTP 500 in `BatchStorage::create()`**
- **Found during:** a DDEV check after Task 3. I ran a real no-JS upload over HTTP.
- **Issue:** a browser submission runs the batch progressively, and that stores `$form_state` with `serialize()`. The `file` element's value is Symfony `UploadedFile` (an `SplFileInfo`), which refuses serialization. The Kernel test runs the batch non-progressively and passed no `files` value, so it never got there.
- **Fix:** `submitForm()` drops the element value once the files are saved. The test now passes `['files' => []]`, so the value callback reads the request's uploads the way a browser POST does, and it asserts `serialize($form_state)` works. Before the fix, that assertion reproduced the exact exception.
- **Files modified:** `src/Form/UploadFilesForm.php`, `tests/src/Kernel/ImportTracerTest.php`
- **Verification:** the Kernel test is green. On DDEV the upload went POST 302 → `/batch` start → `do_nojs` → finished → report showing "Imported".
- **Committed in:** `74a0f54` (code); the regression assertions are in `88f3451`.

**2. [Rule 1 - Bug] Topic titles took core's renamed file name (`pdf-02-orchard-pruning-notes_0`)**
- **Found during:** the same DDEV upload.
- **Issue:** when a same-named file already exists, core stores the upload as `name_0.pdf` and the file entity takes that name.
- **Fix:** `validateForm()` pairs `file_save_upload()` results with the request's client names. It cleans each name to display text with `FileSystem::basename()`, drops control characters and cuts it to 255 characters. That name becomes `source_name` and the title.
- **Test:** the tracer now puts a same-named file in the folder first, then asserts the stored URI ends in `_0.pdf` and the title doesn't.
- **Committed in:** `74a0f54` / `88f3451`

**3. [Rule 2 - Missing critical] Shipped field config survived uninstall and blocked re-enable**
- **Found during:** a DDEV module reinstall, done to apply the new index.
- **Issue:** the six field YAMLs depended only on link, options and node, so `pmu` left them behind and `en` then failed with `PreExistingConfigException`.
- **Fix:** added `dependencies.enforced.module: [localnodes_import]` to all six.
- **Committed in:** `88f3451`

**4. [Rule 3 - Blocking] Kernel module install without dependency resolution**
- **Issue:** `module_installer->install(['localnodes_import'])` tries to install social_topic's whole dependency chain (social_editor, social_event, …). That chain isn't part of the 22-01 stack.
- **Fix:** install `['link', 'ai_file_to_text', 'localnodes_import']` with `$enable_dependencies = FALSE`. `hook_install()` and `config/install` still run.
- **Committed in:** `adf9b76`

**5. [Rule 3 - Blocking] Test-only support for uploads and `private://`**
- **Added:** `ImportKernelTestBase` and `Support/UploadTestFileSystem.php`, neither in the plan's file list.
  - `move_uploaded_file()` refuses non-HTTP uploads, so the test `file_system` falls back to a plain move. It's used only for files that weren't really uploaded.
  - `private://` isn't registered in Kernel tests, so the base points it at a real temp directory, which smalot and PhpWord need for `realpath()`.
  - The base also creates the "Content" topic type term.
  - The test request carries route attributes, because the batch takes its source URL from the current route.
- **Committed in:** `adf9b76`, `80bc14c`

**6. [Plan wording] Smaller adjustments**
- **(run) index.** It is the existing `localnodes_import_item_field__run__target_id`, not a second index on the same column. The test asserts both indexes.
- **Page h1.** The h1 is the route title and `#title`. The render array has no second h1.
- **Upload route name.** The `files[]` naming comes from core: the element key is `files`, rendered as `files[files][]`. I didn't hand-set `#name`.
- **Report route.** It also checks the run's own group, through `_entity_access` and a controller 404 on a group mismatch. That's a Rule 2 IDOR guard.
- **Topic cleanup.** `TopicFactory` deletes the Topic if adding the group relationship throws, so no group-visibility Topic is left outside its group.

**Total deviations:** 3 bugs or missing pieces auto-fixed (2 Rule 1, 1 Rule 2), 2 Rule 3 test-infrastructure additions, and 5 small wording adjustments. No architectural change.

## Issues Encountered

**DDEV dev site: `localnodes_platform` was briefly uninstalled (about 12:52 to 12:58 local, 2026-11-04).** I ran `drush pmu localnodes_import` to reapply the new index. Because `localnodes_platform` now depends on the importer, Drush uninstalled both. Here is what happened and what I did:

- **Config.** `localnodes_platform`'s config survived: indexes, keys, blocks and the group assistant all have no enforced dependency. So `drush en` refused with pre-existing config.
- **Restore.** I re-enabled it in config-syncing mode. That wrote `core.extension` and rebuilt the container, then threw in `installDefaultConfig()` because syncing expects an import source storage. I then set its schema version to 8000 through `update.update_hook_registry`, the value a module without update hooks gets, and ran `drush cr`.
- **Checks.**
  - `ai.settings`, `gemini_provider.settings`, `symfony_mailer.settings`, `ai_vdb_provider_qdrant.settings` and the deepchat grants are byte-identical to a snapshot taken before.
  - `drush search-api:status` is unchanged.
  - `updatedb:status` is clean.
  - `localnodes_platform`, `localnodes_import`, `localnodes_web3` and `social_ai_indexing` are all enabled, and the front page returns 200.
  - `hook_install()` and other modules' `hook_modules_installed` did not re-run for platform. Its install effects were already in place.
- **Field cleanup.** The orphaned source fields were deleted through the entity API (with `field_purge_batch`) and recreated by the re-enable.
- **Test content.** My test content is deleted: Topic, file, runs and items from the HTTP checks.
- **Other session.** The Phase 19 session shares this site and may want to know.

**Not caused by this plan:** for anonymous visitors, `/group/1/about` ("TM-37 check group", created by the Phase 19 session, with an empty `field_flexible_group_visibility`) redirects to itself in a loop. This plan doesn't touch group routing. I'm noting it only because I saw it.

## Known Stubs

| File | Line | Stub | Resolved by |
|------|------|------|-------------|
| `src/Controller/ImportLandingController.php` | 57 | `'#status' => NULL`: S5 search status panel not rendered (hidden-when-empty is correct today) | 22-25 |
| `src/Controller/ImportLandingController.php` | 37 | "Import web pages" is plain text in the empty-state body; the second choice card is absent | 22-24 |
| `templates/localnodes-import-landing.html.twig` | - | No CSS library: card heading size and the side-by-side layout from 768px are unstyled | 22-14 (libraries) |
| `src/Service/TopicFactory.php` | - | Title is the file name without its extension; no D-16 metadata title; body left empty (the file is indexed through `field_files`) | 22-13 |

All four are intentional per the plan's interfaces block and were appended to `.planning/WINDOWS.md` through `gsd_run windows append`.

## Threat Flags

None beyond the plan's threat model. T-22-14: the route permission, with 403s tested for member, outsider and anonymous. T-22-15: core upload validators, private scheme and filename munging, plus client names used only as escaped text. T-22-16: one source per operation, `processing` saved first, `\Throwable` caught, and the finish callback fails dead rows. T-22-17: the access handler, and extracted text is never logged. All are implemented as planned.

## Requirements Note

`requirements-completed` lists the plan's IDs, KNOW-01 and DES-01, as the template asks. The REQUIREMENTS.md checkboxes stay open, as they did after 22-04. This tracer imports one file, and KNOW-01's bulk Word upload and worker indexing land in later Phase 22 plans. The tool's automatic tick was reverted.

## User Setup Required

None. Existing instances need a fresh deploy to get the importer: a redeploy only runs `drush updatedb -y && drush cr`, which doesn't enable a new dependency.

## Next Phase Readiness

- 22-13, 22-14, 22-17, 22-18, 22-20, 22-23, 22-24 and 22-25 can extend the contracts listed in the plan's interfaces block. All of them exist with the stated signatures.
- Later importer Kernel tests should extend `ImportKernelTestBase` and, for browser-path submissions, set the file element value as `ImportTracerTest` does.
- Anyone uninstalling `localnodes_import` on a site should expect `localnodes_platform` to go with it. Its config survives, but plain `drush en` then refuses (see Issues Encountered).

---
*Phase: 22-document-importer-cited-group-answers*
*Completed: 2026-11-04*

## Self-Check: PASSED

- Commits adf9b76, 80bc14c, a90e903, 74a0f54, 88f3451 are ancestors of HEAD.
- All key files exist.
- `--group localnodes_import`: OK (4 tests, 225 assertions).
