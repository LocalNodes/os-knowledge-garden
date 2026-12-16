---
phase: 22-document-importer-cited-group-answers
plan: 13
subsystem: importer
tags: [drupal, import, smalot, phpword, sha256, lock, dedupe, batch-api, kernel-test, tdd, d-16, d-15, e7]

requires:
  - phase: 22-04
    provides: 25-file fixture set and manifest.yml (E7 source of truth), MsDoc warning-flood finding
  - phase: 22-07
    provides: localnodes_import module, ImportKernelTestBase, TopicFactory, ImportBatch, ImportOutcome, item/run entities (content_hash field)
  - phase: 22-10
    provides: social_ai_indexing.file_text_store (FileTextStore get/put/delete, sha256-checked)
provides:
  - "final readonly class ExtractedDocument (text, ?title, ?failure: null|'unreadable'|'unsupported_type', looksScanned) + failed() constructor"
  - "Service localnodes_import.document_text_extractor: DocumentTextExtractor::extract(FileInterface): ExtractedDocument, supports(string): bool, static textLength(string): int"
  - "Service localnodes_import.duplicate_finder: DuplicateFinder::findFileDuplicate(int $gid, string $sha256): ?int"
  - "Service localnodes_import.run_finalizer: ImportRunFinalizer::finalize(ImportRun $run, string $status = STATUS_FINISHED): void"
  - "TopicFactory::cleanTitle(string $filename): string (public static)"
  - "Lock name pattern localnodes_import:{gid}:{sha256} (lifetime 300 s, wait 30 s)"
  - "Kernel tests DocumentTextExtractorTest (25 data sets), ImportManifestTest, InterruptedRunTest; test support RecordingExtractorManager"
affects: [22-14, 22-17, 22-18, 22-23, 22-25]

actuals:
  tokens: 15200      # chars/4 over the realized html/ diff (60,826 diff chars, 13 files)
  tasks: 3
  commits: 16        # MEASURED base..head; 6 are this plan's (523645b, a1aeea5, 1996363, 58bb061, 0740422, 3f1ce18), 10 are concurrent Phase 19/20/22-33/gtm/roadmap docs commits by another session
plan_head_before: 78b6891d0f39010819f73dfa3fedc630904e4f02
plan_head_after: 1dede0706effce53f1422f64853f7cca947a4777

tech-stack:
  added: []
  patterns:
    - "One parse per document: smalot Parser with a memory-safe Config for PDFs; ZipArchive metadata part for DOCX/ODT titles; text from ai_file_to_text for Word/ODT"
    - "Check-and-create under a lock keyed by group and content hash; the outcome is saved on the item before the lock is released"
    - "Run finalisation from durable item rows (processing -> failed/unreadable, queued -> failed/unknown), never from $context['results']"
    - "Recording subclass of a contrib service swapped in through register() to prove a file never reached a parser"

key-files:
  created:
    - html/modules/custom/localnodes_import/src/Service/DocumentTextExtractor.php
    - html/modules/custom/localnodes_import/src/Service/ExtractedDocument.php
    - html/modules/custom/localnodes_import/src/Service/DuplicateFinder.php
    - html/modules/custom/localnodes_import/src/Service/ImportRunFinalizer.php
    - html/modules/custom/localnodes_import/tests/src/Kernel/DocumentTextExtractorTest.php
    - html/modules/custom/localnodes_import/tests/src/Kernel/ImportManifestTest.php
    - html/modules/custom/localnodes_import/tests/src/Kernel/InterruptedRunTest.php
    - html/modules/custom/localnodes_import/tests/src/Kernel/Support/RecordingExtractorManager.php
  modified:
    - html/modules/custom/localnodes_import/src/Service/TopicFactory.php
    - html/modules/custom/localnodes_import/src/Batch/ImportBatch.php
    - html/modules/custom/localnodes_import/src/ImportOutcome.php
    - html/modules/custom/localnodes_import/localnodes_import.services.yml
    - html/modules/custom/localnodes_import/tests/src/Kernel/ImportTracerTest.php

key-decisions:
  - "A .doc has no metadata title: PhpWord MsDoc loads the SummaryInformation stream but never parses it into DocInfo, so a second parse would find nothing. .doc text comes from one MsDoc parse; the title is the cleaned file name"
  - "PDFs are parsed by smalot directly (no image content kept, 32 MiB cap per decompressed stream), not through ai_file_to_text, whose PDF path uses a default Parser with no limits"
  - "ExtractedDocument.failure also takes 'unsupported_type' (beyond the planned null|'unreadable'), so the extractor can refuse a type without parsing it; TopicFactory still refuses on the settings allow-list first"
  - "The duplicate outcome carries no reason code (was 'already_in_group'), matching manifest.yml; the outcome itself is the 'Already here' message"
  - "TopicFactory saves the item's outcome, reason, nid and content_hash inside the lock, so a simultaneous import of the same bytes sees the first Topic"
  - "Only items that created a Topic (imported, imported_not_searchable) get a search_item_id; a duplicate links another item's Topic and must not count it twice in S5"
  - "finalize() takes an optional closed status: ImportBatch::finished() passes 'stopped' when the batch ended with an error (keeps 22-07's behaviour); the default and every interrupted-run path is 'finished'. A run already closed (finished or stopped) is left unchanged"
  - "A refused type is turned away before hashing, so its item has no content_hash; every other item records the sha256 it was judged on"

patterns-established:
  - "Importer Kernel tests store fixtures under core's renamed name (name_0.ext) so file-name titles must come from source_name"
  - "Spy logger through logger.factory->addLogger() to prove no extracted text reaches any channel"

requirements-completed: [KNOW-01]

coverage:
  - id: D1
    description: "DocumentTextExtractor: each manifest file opened once; metadata title (D-16) or none; searchable files give their phrase; the scan gives under 50 chars and looksScanned; encrypted and truncated PDFs give 'unreadable' with no exception; the xlsx reaches no parser"
    requirement: KNOW-01
    verification:
      - kind: integration
        ref: "html/modules/custom/localnodes_import/tests/src/Kernel/DocumentTextExtractorTest.php#testManifestRow (25 data sets, OK 876 assertions)"
        status: pass
    human_judgment: false
  - id: D2
    description: "E7: the 25-file set in one run gives exactly the manifest report (21 imported, 20 searchable, 1 duplicate, 2 failed, 1 refused), one report row per file, D-16 titles incl. 'Garden Committee Minutes, March' for scan_0042_final(2).pdf"
    requirement: KNOW-01
    verification:
      - kind: integration
        ref: "html/modules/custom/localnodes_import/tests/src/Kernel/ImportManifestTest.php#testManifestRun (OK 171 assertions)"
        status: pass
    human_judgment: false
  - id: D3
    description: "Same-group duplicate by sha256 links the existing Topic and deletes its temporary; the same file into another group imports normally (D-15)"
    requirement: KNOW-01
    verification:
      - kind: integration
        ref: "ImportManifestTest#testManifestRun (duplicate nid == pdf-03 nid, File::load(fid) NULL, bytes gone; second group gets a new Topic)"
        status: pass
    human_judgment: false
  - id: D4
    description: "Simultaneous same-file import into the same group produces one Topic: check-and-create under lock localnodes_import:{gid}:{hash}, outcome saved before release"
    requirement: KNOW-01
    verification:
      - kind: other
        ref: "grep -c 'acquire(' TopicFactory.php = 2 (acquire, retry after wait); Kernel tests register lock as NullLockBackend, so no test runs two requests at once"
        status: pass
    human_judgment: true
    rationale: "Plan marks this truth 'verification: backstop'. No test races two real requests; the lock path is reviewed in code only"
  - id: D5
    description: "Extracted text stored once in social_ai_indexing.file_text_store at import; no fixture text in any log record"
    requirement: KNOW-01
    verification:
      - kind: integration
        ref: "ImportManifestTest#testManifestRun (store->get() holds each phrase; spy logger saw records, none contains fixture-phrase or heron-)"
        status: pass
    human_judgment: false
  - id: D6
    description: "Interrupted runs: finalize() turns processing into failed/unreadable and queued into failed/unknown, marks the run finished, leaves a closed run alone; ImportBatch::finished() delegates"
    requirement: KNOW-01
    verification:
      - kind: integration
        ref: "html/modules/custom/localnodes_import/tests/src/Kernel/InterruptedRunTest.php (3 tests, OK 102 assertions)"
        status: pass
    human_judgment: false
  - id: D7
    description: "Whole localnodes_import group stays green, tracer included"
    verification:
      - kind: integration
        ref: "bash scripts/run-phpunit.sh --group localnodes_import html/modules/custom/localnodes_import -> OK (33 tests, 1374 assertions)"
        status: pass
    human_judgment: false

duration: 46min
completed: 2026-11-05
status: complete
---

# Phase 22 Plan 13: File Pipeline (D-16 Titles, Hash Dedupe, Manifest Run, Interrupted Runs) Summary

**The importer now opens each document once for its text and its own title. It skips a byte-identical file already in the group, under a group-and-hash lock, and stores the text for indexing. The 25-file manifest set imports with exactly the expected report: 21 imported (20 searchable), 1 duplicate, 2 failed, 1 refused. Interrupted runs close with every item accounted for.**

## Performance

- **Duration:** about 46 min
- **Started:** 2026-11-05T02:00:30Z
- **Completed:** 2026-11-05T02:46:50Z
- **Tasks:** 3, each RED then GREEN
- **Files:** 13 (8 created, 5 modified)
- **Load note:** another session kept the load average at 7 to 11, so the 25-data-set extractor test took about 21 min for GREEN against 4 min for RED.

## Accomplishments

- **Titles (D-16):** a Topic is titled with the document's own metadata title, or else the cleaned uploaded name. `scan_0042_final(2).pdf` becomes "Garden Committee Minutes, March", `handbook-draft-v2.docx` becomes "Seed Library Handbook", and `workshop_signup_sheet.docx` becomes "Workshop signup sheet".
- **One parse per file:**
  - PDFs go through smalot with no image retention and a decode cap.
  - DOCX and ODT titles come from a zip metadata part, with text from `ai_file_to_text`.
  - MsDoc warnings are counted and logged once.
- **Honest outcomes:**
  - A scanned PDF is imported but not searchable (`scanned_pdf`).
  - Encrypted and truncated PDFs fail as `unreadable`.
  - The xlsx is refused before any parser sees it.
  - A copy of pdf-03 is reported as a duplicate, linked to the existing Topic, and its temporary file is deleted.
  - pdf-03 imported into a second group creates a new Topic there.
- **Indexing reuse:** every imported file's text goes into `social_ai_indexing.file_text_store`, so the index pass is a store hit.
- **Interrupted runs:** `ImportRunFinalizer` fails the rows a dead batch left behind, and `ImportBatch::finished()` uses it.

## Task Commits

1. **Task 1 RED:** `523645b` (test). DocumentTextExtractorTest, 25 data sets, plus RecordingExtractorManager.
2. **Task 1 GREEN:** `a1aeea5` (feat). DocumentTextExtractor, ExtractedDocument, service.
3. **Task 2 RED:** `1996363` (test). ImportManifestTest.
4. **Task 2 GREEN:** `58bb061` (feat). TopicFactory widened, DuplicateFinder, ImportOutcome and ImportBatch changes, tracer assertions, services.
5. **Task 3 RED:** `0740422` (test). InterruptedRunTest.
6. **Task 3 GREEN:** `3f1ce18` (feat). ImportRunFinalizer, batch delegation, service.
7. **Test hardening (after the SUMMARY commit):** `5f6a74f` (test). Each Word or ODT row now asserts exactly one call through the recording manager, and each PDF or text row asserts none. Before this, the xlsx row's "no parser was called" check could pass even if the recorder swap had never taken effect. Re-run on 6 data sets (docx, doc, odt, xlsx, a text PDF and the scan): OK.

## TDD Gate Compliance

Each RED was recorded from the real run with `--log-junit`. The record went to `gsd_run check tdd-red-evidence`, which returned `RED_EVIDENCE_OK` (`target_test_failed`) before any production edit. The records are in the gitignored `repos/22-13/` folder: `t1-red.json`, `t2-red.json` and `t3-red.json`, each with its JUnit XML and console output.

| Task | RED target | What failed | Semantic assessment |
|------|-----------|-------------|---------------------|
| 1 | `DocumentTextExtractorTest#testManifestRow with data set "scan_0042_final(2).pdf"` | 25 of 25 data sets: "The extractor service is registered" | The test ran and failed on an assertion about the planned service, not on a missing-class error. Setup completed for every row. |
| 2 | `ImportManifestTest#testManifestRun` | "Every file has exactly the manifest outcome, reason and title" | The diff showed exactly the missing behaviour: file-name titles, `no_text` instead of `scanned_pdf`, the copy imported instead of reported as a duplicate, and the xlsx imported instead of refused. The encrypted and truncated PDFs already failed (22-07). |
| 3 | `InterruptedRunTest#testInterruptedRunIsFinalised` | "The run finaliser service is registered" (all 3 tests) | The test failed on an assertion about the planned service. Setup completed. |

GREEN runs: Task 1 OK (25 tests, 876 assertions), Task 2 OK (1 test, 171 assertions) plus the tracer OK, Task 3 OK (3 tests, 102 assertions). `scripts/run-phpunit.sh` exits 1 on deprecation notices even when every test passes (22-09/22-10 finding), so each run was judged by its `OK (` line and the absence of FAILURES!/ERRORS!.

**Final verification:** `bash scripts/run-phpunit.sh --group localnodes_import html/modules/custom/localnodes_import` gave OK (33 tests, 1374 assertions).

## Files Created/Modified

- `src/Service/ExtractedDocument.php`: the result value object.
- `src/Service/DocumentTextExtractor.php`: one parse per file, the title, `looksScanned`, and `\Throwable` mapped to unreadable.
- `src/Service/DuplicateFinder.php`: the same-group sha256 lookup, which checks that the Topic still exists.
- `src/Service/ImportRunFinalizer.php`: closes runs from the item rows.
- `src/Service/TopicFactory.php`:
  - refuses unsupported types, hashes the file and takes the lock;
  - checks for a duplicate, extracts the text and creates the Topic;
  - stores the text, saves the outcome inside the lock, and releases the lock in `finally`;
  - adds `cleanTitle()`.
- `src/Batch/ImportBatch.php`: `finished()` delegates to the finaliser, and only Topic-creating outcomes get a `search_item_id`.
- `src/ImportOutcome.php`: the duplicate outcome has no reason code.
- `localnodes_import.services.yml`: three new services, and the topic factory has new arguments.
- `tests/src/Kernel/*`: the three new tests, RecordingExtractorManager, and the tracer's title assertions.

## Decisions Made

See `key-decisions` in the frontmatter. The two that matter most for later plans:

- **`'unsupported_type'` failure:** `ExtractedDocument.failure` can now be `'unsupported_type'`, beyond the planned `null | 'unreadable'`. 22-17, 22-18, 22-23 and 22-25 should treat any non-null failure as "nothing read".
- **Stale runs:** `finalize()` doesn't check whether a batch is still working on the run. When 22-17's report controller finalises a run on load, it must decide first that the run is stale.

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 1 - Bug] The tracer's title assertions encoded the 22-07 stub**
- **Found during:** Task 2
- **Issue:** `ImportTracerTest` expected the title `pdf-01-tool-share-rules`. D-16 now titles it with the PDF's own Title, "Tool Share Rules".
- **Fix:** updated the label assertion and the report-HTML assertion. The renamed `_0.pdf` file check stays, now commented as "the title must never come from the stored name". This closes WINDOWS.md entry 15 ("file-name titles (22-13)"), marked fixed.
- **Files modified:** `tests/src/Kernel/ImportTracerTest.php`
- **Commit:** `58bb061`

**2. [Rule 2 - Correctness] The outcome must be durable before the lock is released**
- **Found during:** Task 2
- **Issue:** under the plan's flow, the item outcome would be saved by `ImportBatch` after `fromFile()` returned, which is after the lock is released. A simultaneous import of the same bytes could then miss the first Topic, and the lock would not close the race.
- **Fix:** `TopicFactory::record()` saves outcome, reason, nid and `content_hash` on the item inside the lock. The batch's later save is idempotent.
- **Commit:** `58bb061`

**3. [Rule 1 - Bug] The duplicate reason disagreed with the manifest**
- **Found during:** Task 2
- **Issue:** `ImportOutcome::duplicate()` set `'already_in_group'`, but the manifest's duplicate row has `reason: null`. Nothing read the code.
- **Fix:** set the reason to NULL.
- **Commit:** `58bb061`

**4. [Rule 2 - Correctness] A duplicate must not own a search item**
- **Found during:** Task 2
- **Issue:** `ImportBatch` set `search_item_id` for every outcome with a nid, so a duplicate would point at another item's Topic and S5 would count it twice.
- **Fix:** only imported and not-searchable outcomes set `search_item_id`.
- **Commit:** `58bb061`

**5. [Plan wording] .doc metadata title**
- **Issue:** the plan says to take the .doc title "from PhpWord doc info". MsDoc never fills DocInfo, so this would mean a second full parse that returns nothing, against "each document is opened once".
- **Fix:** one MsDoc parse for the text, and the file-name title. All three .doc manifest titles are file-name titles.
- **Commit:** `a1aeea5`

**6. [Plan addition] Test support and stronger fixtures**
- **RecordingExtractorManager** (not in `files_modified`) makes "budget.xlsx isn't passed to any parser" testable.
- **Renamed fixtures:** ImportManifestTest stores each fixture under core's renamed name (`name_0.ext`). Every file-name title therefore proves that `source_name` is used, which keeps 22-07's rename regression covered after the tracer moved to metadata titles.
- **Test-only fix in GREEN:** `renderInIsolation()` takes its argument by reference, so the Task 2 GREEN commit holds a one-line correction to the RED test.
- **Commits:** `523645b`, `58bb061`

**7. [Plan wording] Status of an errored batch**
- **Issue:** the plan's interface says `finalize()` marks the run finished.
- **Fix:** that is the default, but `finalize()` takes an optional status. `ImportBatch::finished(FALSE, ...)` passes `stopped`, which keeps 22-07's record of an errored batch. InterruptedRunTest covers both cases.
- **Commit:** `3f1ce18`

**Total deviations:** 7: 2 bugs (Rule 1), 2 correctness fixes (Rule 2), and 3 wording or test-support changes. **Impact:** no architectural change and no scope creep. The D-25/D-26 rights fields and the Reference topic type stay with 22-14, as instructed.

## Issues Encountered

- **JUnit report location:** with a relative `--log-junit` path, the first JUnit report landed in `html/repos/22-13/`, because Drupal's PHPUnit bootstrap changes directory to `html/`. I moved it to `repos/22-13/` and removed the stray folder. Later runs used the absolute container path `/var/www/html/repos/...`.
- **DDEV cache:** I ran `ddev drush cr` after the GREEN commits, so the shared dev site picks up the new `topic_factory` constructor arguments. Without it, an import there would hit an ArgumentCountError. Nothing was installed or uninstalled.
- **Other session's commits:** a concurrent session committed 10 docs commits to main during this plan. They are counted in the measured `commits: 16` but are not this plan's work.

## Known Stubs

None. The Topic body stays empty by design: the attached file is indexed through `field_files` and the stored text.

## Threat Flags

None beyond the plan's threat model:
- **T-22-32:** one file per operation, smalot without image retention and with a decode cap, `\Throwable` mapped to failed, and the finaliser for uncatchable fatals.
- **T-22-33:** the lock around check-and-create, with the outcome durable inside it.
- **T-22-34:** no text and no parser messages in logs; the spy logger asserts this.

The new ZipArchive metadata read is capped at 64 KB per part and parsed with `LIBXML_NONET`. It reads a file the upload validators have already accepted.

## Requirements Note

`requirements-completed` repeats the plan's KNOW-01. Open sibling plans in Phase 22 share it, so the REQUIREMENTS.md checkbox is left to the shared-ID gate.

## User Setup Required

None.

## Next Phase Readiness

- **22-14** (rights, licence and Reference type, browser transport) builds on the new `TopicFactory`. Its constructor now takes the extractor, duplicate finder, file text store, lock and config factory.
- **22-17** can call `localnodes_import.run_finalizer` for a stale run, as long as it decides staleness first.
- **22-25** (S5 status) can rely on `search_item_id` being set only for items that created a Topic.

## Self-Check: PASSED

- All 8 created files exist, and the 5 modified files carry the changes.
- Commits 523645b, a1aeea5, 1996363, 58bb061, 0740422 and 3f1ce18 are ancestors of HEAD.
- Acceptance checks pass:
  - `catch (\Throwable` count is 1 in DocumentTextExtractor.php.
  - `setRetainImageContent` is present.
  - `acquire(` count is 2 and `findFileDuplicate` count is 1 in TopicFactory.php.
  - `file_text_store` is wired in services.yml.
- Plan verification: `--group localnodes_import` gave OK (33 tests, 1374 assertions), with no FAILURES! or ERRORS!.

---
*Phase: 22-document-importer-cited-group-answers*
*Completed: 2026-11-05*
