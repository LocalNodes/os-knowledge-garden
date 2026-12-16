---
phase: 22-document-importer-cited-group-answers
plan: 10
subsystem: ai-search-indexing
tags: [drupal, php, phpunit, search_api, ai_file_to_text, smalot, phpword, key_value, f-4, d-01, know-01]
status: complete

requires:
  - phase: 22-01
    provides: GroupAccessKernelTestBase, IndexFixtureTrait (createShippedIndex, assertShippedProcessorLoaded), scripts/run-phpunit.sh
  - phase: 22-04
    provides: import fixtures and manifest.yml phrases (pdf-01, volunteer-rota.docx, pond-cleanup-plan.doc, shared-kitchen-guidelines.odt, budget.xlsx, truncated-report.pdf)
provides:
  - "Service social_ai_indexing.file_text_store (Drupal\\social_ai_indexing\\Service\\FileTextStore, args @keyvalue, @file_system): get(FileInterface): ?string (NULL when absent, unreadable or sha256 changed; '' = extracted, no text), put(FileInterface, string): void, delete(int): void; key_value collection social_ai_indexing.file_text, value {sha256, text, extracted_at}"
  - "FileContentExtractor (plugin id file_content_extractor, property file_content unchanged): support = ai_file_to_text.extractor_manager->isSupported(ext); store first, else extract(file_system->realpath(uri), ext, 'text') and put(); catch \\Throwable; empty results are stored too"
  - "hook social_ai_indexing_file_delete(): stored text is removed with the file"
  - "Kernel test FileContentExtractorTest (@group phase22): 6 attachment data sets + store-hit + file-delete"
affects: [22-13, 22-14, 22-16]

actuals:
  tokens: 6028       # chars/4: 22,413 chars of the three new/rewritten PHP files + 1,698 chars of .module/.services.yml diff. Evidence .txt and .tdd-evidence files not counted.
  tasks: 2
  commits: 5         # MEASURED: git rev-list --count 510090e..HEAD before the docs commit. 2 are this plan's (6692784, e02e074); 3 are concurrent commits from other sessions (a440cdd 19-10, 868cef3 20-06, b65b118 22 planning).
plan_head_before: 510090e802e9ce4225a4c7a0f5aceb75edcaa372
plan_head_after: e02e074da847c582f9c4e7515242fedf01611002

tech-stack:
  added: []
  patterns:
    - "Extract once, keyed by fid and checked against sha256; a parse failure stores '' so a hostile file is never parsed twice"
    - "Parser notices are counted under a local set_error_handler() and logged once (fid + count); exceptions log fid + class only"
    - "Kernel tests that need real files put private:// on a real temp directory (setUpFilesystem override): KernelTestBase's vfs public:// returns vfs:// from realpath() and ZipArchive can't open it"
    - "Optional contrib service injected as NULL when its module is absent ($container->has()), so the shipped index still builds without ai_file_to_text"

key-files:
  created:
    - html/modules/custom/social_ai_indexing/src/Service/FileTextStore.php
    - html/modules/custom/social_ai_indexing/tests/src/Kernel/FileContentExtractorTest.php
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/22-F4-RED.txt
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/22-F4-GREEN.txt
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/.tdd-evidence/22-10-f4-red.json
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/.tdd-evidence/22-10-f4-red-junit.xml
  modified:
    - html/modules/custom/social_ai_indexing/src/Plugin/search_api/processor/FileContentExtractor.php
    - html/modules/custom/social_ai_indexing/social_ai_indexing.services.yml
    - html/modules/custom/social_ai_indexing/social_ai_indexing.module

key-decisions:
  - "22-10: FileContentExtractor checks extractor support before the store, so unsupported attachments (images, spreadsheets) are never hashed; within supported files the store is read first, as the plan's key_link says"
  - "22-10: An extraction that throws or finds no text is stored as '' under the file's sha256, so a broken or hostile file is parsed at most once per byte content (T-22-25)"
  - "22-10: ai_file_to_text stays an optional dependency of social_ai_indexing: the processor gets a NULL manager and extracts nothing without it (localnodes_platform and localnodes_import already depend on ai_file_to_text)"
  - "22-10: ODT is supported because ai_file_to_text has an ODT extractor (support follows the installed extractors); so is ODS, which no plan claimed as 'not supported'"

patterns-established:
  - "FileTextStore is the single place extracted text lives; 22-13's importer should put() at import so the index pass is a store hit"

requirements-completed: [KNOW-01]

coverage:
  - id: D1
    description: "Text inside a PDF, DOCX, DOC or ODT attached to a Topic in field_files reaches the indexed file_content field"
    requirement: KNOW-01
    verification:
      - kind: integration
        ref: "html/modules/custom/social_ai_indexing/tests/src/Kernel/FileContentExtractorTest.php#testAttachedFileTextReachesFileContent (pdf, docx, doc, odt)"
        status: pass
    human_judgment: false
  - id: D2
    description: "Spreadsheets and broken files leave file_content empty, and no exception escapes indexing"
    requirement: KNOW-01
    verification:
      - kind: integration
        ref: "html/modules/custom/social_ai_indexing/tests/src/Kernel/FileContentExtractorTest.php#testAttachedFileTextReachesFileContent (xlsx, truncated pdf)"
        status: pass
    human_judgment: false
  - id: D3
    description: "Extracted text is stored once per file (fid + sha256) and reused on reindex; a sha256 change re-extracts"
    requirement: KNOW-01
    verification:
      - kind: integration
        ref: "html/modules/custom/social_ai_indexing/tests/src/Kernel/FileContentExtractorTest.php#testSecondPassReusesStoredText"
        status: pass
    human_judgment: false
  - id: D4
    description: "Deleting a file removes its stored text"
    requirement: KNOW-01
    verification:
      - kind: integration
        ref: "html/modules/custom/social_ai_indexing/tests/src/Kernel/FileContentExtractorTest.php#testDeletingFileRemovesStoredText"
        status: pass
    human_judgment: false

duration: 10min
completed: 2026-11-04
---

# Phase 22 Plan 10: F-4 file text reaches the index, and FileTextStore Summary

**Fixed F-4 test-first: the file_content processor now reads text from attached PDF, DOCX, DOC and ODT files through `ai_file_to_text.extractor_manager` at the file's real `private://` path. Each file is parsed once, and the result is kept in a sha256-checked key_value store that is cleared when the file is deleted.**

## Performance

- **Duration:** about 10 min (2026-11-04T21:13:10Z to 21:22:34Z)
- **Tasks:** 2 of 2
- **Files:** 3 created, 3 modified, plus 2 evidence files and 2 `.tdd-evidence` records
- **Test cost:** FileContentExtractorTest takes 8 Kernel boots, 57 s. Load average was 4 to 6 during runs.

## Accomplishments

- **F-4 reproduced, then fixed.** Before the fix, every Topic attachment indexed as empty. The processor asked for `ai_file_to_text.extractor`, which doesn't exist, and returned NULL. In the same RED run, the real manager read every phrase directly from the same files, so the fault was in the processor alone.
- **The processor follows the installed extractors.** `isSupported($ext)` replaced the MIME list, which had claimed xls, xlsx, ppt and pptx. The processor reads the store first. On a miss it calls `extract(realpath, ext, 'text')` and stores the result. It catches `\Throwable` and logs only the fid and the exception class. PhpWord MsDoc's ~56k warnings per .doc are counted under a local error handler and logged once.
- **`FileTextStore`** follows the interface 22-13 consumes: `get`, `put` and `delete`, collection `social_ai_indexing.file_text`, value `{sha256, text, extracted_at}`.
- **Erasure:** `social_ai_indexing_file_delete()` deletes the stored text.

## RED/GREEN Evidence (D-01)

| Fix | RED commit | RED shows | GREEN commit | GREEN |
|-----|-----------|-----------|--------------|-------|
| F-4 | 6692784 | pdf, docx, doc, odt: `F-4: file_content for the Topic with <file> is missing its text 'fixture-phrase heron-NN' (processor returned 0 value(s))`; xlsx and truncated pdf pass (6 tests, 4 fail) | e02e074 | OK (8 tests, 291 assertions) |

- **Classifier.** `gsd-tools check tdd-red-evidence` on the RED JUnit report gave **RED_EVIDENCE_OK (target_test_failed)**. The target was `FileContentExtractorTest#testAttachedFileTextReachesFileContent with data set "pdf"`, and the record is `.tdd-evidence/22-10-f4-red.json`.
- **Semantic assessment.** The target failed on the planned F-4 assertion (file_content empty). In the same test, the container has `ai_file_to_text.extractor_manager` and lacks `ai_file_to_text.extractor`, and the manager reads the phrase straight from the real path. There were no setup, load, class or runner errors. The test never references FileTextStore, so the RED can't be a missing-class error. The RED commit touches only the test and `22-F4-RED.txt`.
- **ODT note.** The ODT case also failed RED on the old MIME list, which had no ODT entry. That is the same symptom (no text), with a second cause that the fix also removes.
- **Exit status.** `scripts/run-phpunit.sh` exits 1 on the remaining deprecation notices even when every test passes (22-09 finding). GREEN is judged by `OK (8 tests, 291 assertions)` and the absence of `FAILURES!` and `ERRORS!`. The evidence file says so.
- **Order check.** The plan's git-order check passes: the RED commit is an earlier ancestor of the commit that changed the processor.
- **Proved to fire.** With the store lookup mutated to `$stored = NULL`, `testSecondPassReusesStoredText` fails ("The second pass used the stored text…"). The test was then restored.
- **No regression without ai_file_to_text.** `RenderedItemMembersOnlyTest` and `StubBackendTest` build and index the shipped `social_posts` index without that module: OK (2 tests, 95 assertions).
- **PDF extractor.** It is smalot. The test image has no `pdftotext` or `pdftohtml`, so the Poppler extractor isn't available, which matches manifest.yml's pin.

## Task Commits

1. **Task 1: F-4 red** - `6692784` (test)
2. **Task 2: F-4 green + FileTextStore** - `e02e074` (fix)

## Files Created/Modified

- `html/modules/custom/social_ai_indexing/src/Service/FileTextStore.php`: the key_value store, with the sha256 check
- `html/modules/custom/social_ai_indexing/src/Plugin/search_api/processor/FileContentExtractor.php`: the F-4 fix
- `html/modules/custom/social_ai_indexing/social_ai_indexing.services.yml`: registers `social_ai_indexing.file_text_store`
- `html/modules/custom/social_ai_indexing/social_ai_indexing.module`: `social_ai_indexing_file_delete()`, plus a `use Drupal\file\FileInterface;`
- `html/modules/custom/social_ai_indexing/tests/src/Kernel/FileContentExtractorTest.php`: 6 data sets and 2 behaviour tests

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 3 - Blocking] private:// needs a real directory in Kernel tests**
- **Found during:** Task 1
- **Issue:** KernelTestBase puts files on vfsStream. `realpath()` returns a `vfs://` URL there, and ZipArchive (DOCX, ODT) can't open it. The private stream wrapper is also registered only if `file_private_path` is set before the container is built.
- **Fix:** the test overrides `setUpFilesystem()` to point `file_private_path` at a temp directory on disk, and removes that directory in `tearDown()`.
- **Files modified:** FileContentExtractorTest.php
- **Commit:** 6692784

**2. [Rule 2 - Missing critical] The processor must still build without ai_file_to_text**
- **Found during:** Task 2
- **Issue:** `social_ai_indexing` doesn't depend on `ai_file_to_text`. A hard `$container->get()` in `create()` would throw ServiceNotFoundException whenever an index with this processor is built without that module. That covers every sibling Kernel test.
- **Fix:** the manager is injected as NULL when the service is absent, and a NULL manager supports no extension.
- **Verification:** RenderedItemMembersOnlyTest + StubBackendTest pass (OK, 2 tests).
- **Commit:** e02e074

**3. [Scope] Six attachment cases instead of four**
- The plan's behaviour list names PDF, DOCX, XLSX and the truncated PDF. The plan's must-have truth also names DOC and ODT, so the data provider has those two as well. The test therefore has 8 cases in all (6 data sets and 2 behaviour tests) where the acceptance criterion counted six. All 8 pass.

**4. [Rule 1 - Bug] The JUnit log was written under html/**
- PHPUnit resolved the relative `--log-junit repos/22-10/...` against `html/`. The report was moved to `repos/22-10/` (gitignored), and the stray `html/repos/` directory was removed before any commit. The RED record notes this.

**Total deviations:** 4 (1 blocking, 1 missing-critical, 1 scope, 1 tooling). **Impact:** none on the contract. The interfaces block is implemented as written.

## Issues Encountered

- `social_ai_indexing.module` still has 3 coding-standard errors from before this plan (lines 42, 45 and 78: case-break blank lines and an inline `\Drupal\group\Entity\GroupInterface`). They are out of scope and were left alone. The new code in the four touched PHP files is clean under Drupal and DrupalPractice.

## Next Phase Readiness

- 22-13 (importer) can call `\Drupal::service('social_ai_indexing.file_text_store')->put($file, $text)` right after it extracts. The index pass is then a store hit, and the 50-character "not searchable" threshold can be applied to that same text.
- Ready for the next Wave 2 plan.

## TDD Gate Compliance

RED is `6692784` (`test(22-10)`). GREEN is `e02e074`, committed as `fix(22-10)` because the plan's action text names that message (22-09 used the same convention), so a `^feat\(22-10\):` grep finds no GREEN commit even though one exists. The order is verified by ancestry: the plan's `git merge-base --is-ancestor` check passes, and RED_EVIDENCE_OK was recorded before any processor change.

## Self-Check: PASSED

- FOUND: html/modules/custom/social_ai_indexing/src/Service/FileTextStore.php
- FOUND: html/modules/custom/social_ai_indexing/tests/src/Kernel/FileContentExtractorTest.php
- FOUND: .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/22-F4-RED.txt
- FOUND: .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/22-F4-GREEN.txt
- FOUND: .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/.tdd-evidence/22-10-f4-red.json
- FOUND: commits 6692784, e02e074 (ancestors of HEAD)
