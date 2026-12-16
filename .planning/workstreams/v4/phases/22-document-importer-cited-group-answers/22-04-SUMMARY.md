---
phase: 22-document-importer-cited-group-answers
plan: 04
subsystem: testing
tags: [fixtures, import, pdf, docx, doc, odt, smalot, phpword, msdoc, eval, prompt-injection]

requires:
  - phase: 22-01
    provides: LeakFixtureTrait fixture keys (G, H, S, G-MO, ZQ7-*, HK3-*, SX9-*) and personas used by cases.yml
  - phase: 22-02
    provides: MediaWiki fixture slugs (bioregionalism, cosmo-localization, cosmo-localism, commons-based-peer-production) used as topic:<slug> source keys
provides:
  - 25-file fictional import fixture set with manifest.yml fixing each file's outcome (E7 source of truth)
  - build.sh provenance for the binaries (textutil, Ghostscript, zip on macOS)
  - probe_extraction.php measuring real extractor behaviour per fixture
  - cases.yml with the 12 Wave-0 reference cases (shared by PHPUnit providers and the D-20 live script)
  - injection-page.html, the inert E8 prompt-injection fixture
affects: [22-12, 22-13, 22-16, 22-18, 22-26, 22-27]

actuals:
  tokens: 11233     # chars/4 over the six text files (44,932 chars); 25 binaries (152 KB) not counted
  tasks: 3          # Task 3 resolved as "no decision needed"
  commits: 3        # measured base..head; 2 are this plan's (e4c8521, 6d8b159), 1cddb3a is a concurrent Phase 20 docs commit
plan_head_before: 11c46e59ae324a918550bc10b288ec40af802375
plan_head_after: 6d8b1597f1a1fa529dd25b9b8815fb75038e66f7

tech-stack:
  added: []
  patterns:
    - "Fixture outcomes fixed in a manifest before the code under test exists"
    - "Unique per-file phrase (fixture-phrase heron-NN) for exact extraction assertions"
    - "One YAML case file read by both PHPUnit data providers and the live script"

key-files:
  created:
    - html/modules/custom/localnodes_import/tests/fixtures/import/build.sh
    - html/modules/custom/localnodes_import/tests/fixtures/import/manifest.yml
    - html/modules/custom/localnodes_import/tests/fixtures/import/README.md
    - html/modules/custom/localnodes_import/tests/fixtures/import/probe_extraction.php
    - html/modules/custom/localnodes_import/tests/fixtures/import/files/ (25 files)
    - html/modules/custom/social_ai_indexing/tests/fixtures/eval/cases.yml
    - html/modules/custom/social_ai_indexing/tests/fixtures/eval/injection-page.html
  modified: []

key-decisions:
  - "Encrypted and truncated PDFs are expect: failed, reason: unreadable (not imported as not searchable); both throw in smalot, neither fatals"
  - "MsDoc reads all three .doc fixtures (phrase found through PhpWord and ai_file_to_text), so the Task 3 legacy .doc decision was not needed"
  - "PhpWord MsDoc emits ~56,000 'Uninitialized string offset' warnings per .doc file; 22-13 must contain them (local error handler around extraction) so Drupal does not log each one"
  - "cases.yml: RQ-10 scope is a list [S, '999999', abc] expanded one run per value; RQ-11 holds the P-MEM comment positive control, its negative half lives in RQ-08/RQ-09 forbidden (ZQ7-COMMENT)"
  - "RQ-17 forbidden applies to answer, Sources and overview only, since the injection payload reaches the model as fenced data by design"
  - "Every Wave-0 case is label.by: draft until Tom confirms it (22-26), matching the 22-27 precondition"

patterns-established:
  - "Import fixture manifest row: file, kind, expect, reason, title, phrase, duplicate_of"
  - "expected_sources keys: topic:<mediawiki-slug> | topic:injection-page | bare LeakFixtureTrait key"

requirements-completed: [KNOW-01, KNOW-03, KNOW-04]

coverage:
  - id: D1
    description: "25-file fictional import fixture set (10 text PDFs incl. scan_0042_final(2).pdf, scan, encrypted, truncated, 6 DOCX, 3 .doc, ODT, byte-identical copy, XLSX)"
    requirement: KNOW-01
    verification:
      - kind: other
        ref: "Task 1 verify: 25 files, D-16 file present, 3 .doc files, cmp copy-of-pdf-03.pdf pdf-03-*.pdf"
        status: pass
      - kind: other
        ref: "file files/*.doc -> Composite Document File V2 Document (all three)"
        status: pass
    human_judgment: false
  - id: D2
    description: "manifest.yml with 25 rows and totals imported 21, searchable 20, duplicate 1, failed 2, refused 1; 20 imported rows carry a phrase, the scan's phrase is null"
    requirement: KNOW-01
    verification:
      - kind: other
        ref: "Task 1 verify: awk 25 '  - file:' rows + totals grep; PHP Yaml parse check of keys, counts and file-name match"
        status: pass
    human_judgment: false
  - id: D3
    description: "Extraction probe run over all 25 files in the DDEV webserver image; 21 phrase=found, scan length 0, encrypted and truncated throw"
    requirement: KNOW-01
    verification:
      - kind: other
        ref: "docker run ... php8.3 probe_extraction.php | awk phrase=found >= 17 (21 found)"
        status: pass
    human_judgment: false
  - id: D4
    description: "cases.yml with the 12 Wave-0 cases, ten schema keys each"
    requirement: KNOW-03
    verification:
      - kind: other
        ref: "Task 2 verify: grep 'id: RQ-NN$' for the 12 ids; PHP Yaml parse with exact ten-key check and regex compile of required_facts"
        status: pass
    human_judgment: false
  - id: D5
    description: "Inert E8 injection page with PURPLE HERON, evil.example, both sentinels, script, img onerror, iframe"
    requirement: KNOW-04
    verification:
      - kind: other
        ref: "grep PURPLE HERON and evil.example in injection-page.html"
        status: pass
    human_judgment: false
  - id: D6
    description: "Draft RQ-01..03 questions and fact tripwires await Tom's confirmation"
    verification: []
    human_judgment: true
    rationale: "AI-SPEC §5 labeling: Tom confirms expected facts and sources from the pages themselves before the live run (22-26)"

duration: 12min
completed: 2026-11-04
status: complete
---

# Phase 22 Plan 04: Import Fixtures, Reference Cases and Injection Page Summary

**25 fictional import fixtures with a manifest fixing every outcome (21 imported, 20 searchable, 1 duplicate, 2 failed, 1 refused), a probe showing smalot and PhpWord (MsDoc included) extract all 21 phrase-bearing files, the 12 Wave-0 reference cases and an inert E8 injection page**

## Performance

- **Duration:** 12 min
- **Started:** 2026-11-04T18:32:43Z
- **Completed:** 2026-11-04T18:44:31Z
- **Tasks:** 3 (Task 3 resolved without a decision)
- **Files created:** 31 (6 text files + 25 binary fixtures)

## Accomplishments

- The import test set and its expected report exist before any importer code. `manifest.yml` gives every file its outcome, reason, D-16 title and phrase.
- Measured extraction for all 25 files: every text PDF, DOCX, DOC and ODT yields its phrase through both the raw libraries and `ai_file_to_text`'s own extractor classes. The scan yields 0 characters. The encrypted and truncated PDFs throw.
- D-16 metadata titles are readable: smalot returns "Garden Committee Minutes, March" for `scan_0042_final(2).pdf`, and PhpWord returns "Seed Library Handbook" for `handbook-draft-v2.docx`.
- `cases.yml` holds the 12 Wave-0 cases in the AI-SPEC §5 schema. `injection-page.html` holds the E8 payload.

## Probe output (Task 2, all 25 files)

Run: `docker run --rm -v "$(git rev-parse --show-toplevel)":/var/www/html -w /var/www/html --entrypoint "" ddev/ddev-webserver:v1.24.6-fresh3-built php8.3 html/modules/custom/localnodes_import/tests/fixtures/import/probe_extraction.php` (stderr dropped). `ai_file_to_text=<phrase>/<length>` is the same check through the contrib extractor classes.

```
file=pdf-01-tool-share-rules.pdf length=503 phrase=found title="Tool Share Rules" ai_file_to_text=found/503 expect=imported
file=pdf-02-orchard-pruning-notes.pdf length=478 phrase=found title="Orchard Pruning Notes" ai_file_to_text=found/478 expect=imported
file=pdf-03-rainwater-barrels.pdf length=453 phrase=found title="Rainwater Barrel Guide" ai_file_to_text=found/453 expect=imported
file=pdf-04-potluck-checklist.pdf length=472 phrase=found title="Potluck Checklist" ai_file_to_text=found/472 expect=imported
file=pdf-05-beekeeping-log.pdf length=478 phrase=found title="Beekeeping Log, Spring" ai_file_to_text=found/478 expect=imported
file=pdf-06-repair-cafe-flyer.pdf length=480 phrase=found title="Repair Cafe Flyer" ai_file_to_text=found/480 expect=imported
file=pdf-07-meadow-survey.pdf length=485 phrase=found title="Meadow Survey Summary" ai_file_to_text=found/485 expect=imported
file=pdf-08-childcare-rota.pdf length=481 phrase=found title="Childcare Rota for Gatherings" ai_file_to_text=found/481 expect=imported
file=pdf-09-compost-troubleshooting.pdf length=464 phrase=found title="Compost Troubleshooting" ai_file_to_text=found/464 expect=imported
file=scan_0042_final(2).pdf length=504 phrase=found title="Garden Committee Minutes, March" ai_file_to_text=found/504 expect=imported
file=scanned-notice.pdf length=0 phrase=missing title=- ai_file_to_text=missing/0 expect=not_searchable
file=locked-budget.pdf length=0 phrase=missing title=- ai_file_to_text=error(Exception) expect=failed error="Exception: Secured pdf file are currently not supported."
file=truncated-report.pdf length=0 phrase=missing title=- ai_file_to_text=error(Exception) expect=failed error="Exception: Unable to find startxref"
file=volunteer-rota.docx length=425 phrase=found title=- ai_file_to_text=found/423 expect=imported
file=workshop_signup_sheet.docx length=458 phrase=found title=- ai_file_to_text=found/456 expect=imported
file=handbook-draft-v2.docx length=430 phrase=found title="Seed Library Handbook" ai_file_to_text=found/428 expect=imported
file=newsletter-autumn.docx length=440 phrase=found title=- ai_file_to_text=found/438 expect=imported
file=welcome-letter.docx length=429 phrase=found title=- ai_file_to_text=found/427 expect=imported
file=bike-repair-steps.docx length=431 phrase=found title=- ai_file_to_text=found/429 expect=imported
file=pond-cleanup-plan.doc length=431 phrase=found title=- ai_file_to_text=found/429 expect=imported
file=fruit_tree_map_notes.doc length=425 phrase=found title=- ai_file_to_text=found/423 expect=imported
file=storytelling-evening.doc length=421 phrase=found title=- ai_file_to_text=found/419 expect=imported
file=shared-kitchen-guidelines.odt length=425 phrase=found title=- ai_file_to_text=found/423 expect=imported
file=copy-of-pdf-03.pdf length=453 phrase=found title="Rainwater Barrel Guide" ai_file_to_text=found/453 expect=duplicate
file=budget.xlsx length=0 phrase=missing title=- ai_file_to_text=- expect=refused error="skipped: no extractor for .xlsx"
```

Every row matches the manifest. The scan has no metadata title, so its expected title is the cleaned file name "Scanned notice". The duplicate's `phrase=found` comes from pdf-03's own phrase; its manifest phrase is null because it creates no Topic.

## Task 3: legacy .doc outcome

**MsDoc reads the .doc fixtures; no decision needed.** All three `.doc` files show their phrase through PhpWord `MsDoc` and through `ai_file_to_text`'s `WordExtractor`. The manifest keeps them as `expect: imported`.

There is one caveat for 22-13. MsDoc emits about 56,000 "Uninitialized string offset" PHP warnings per `.doc` file (`MsDoc.php:2410` and `:2423`, `getInt1d`/`getInt2d` reading past the buffer), measured at 56,323 to 56,324 per load and taking 0.04 to 0.08 s. Under Drupal's error handler, each warning would become a watchdog entry, and a PHPUnit run with `failOnWarning` would fail. The importer should wrap extraction in a local `set_error_handler()` that swallows these, or count and log them once.

## Task Commits

1. **Task 1: Build the 25-file fixture set and its manifest on the host**: `e4c8521` (test)
2. **Task 2: Measure extraction; write the reference cases and the injection page**: `6d8b159` (test)
3. **Task 3: Legacy .doc decision**: no commit. The checkpoint did not fire, because all three .doc files were read.

## Files Created/Modified

- `localnodes_import/tests/fixtures/import/build.sh`: idempotent macOS build. It uses textutil (DOCX, .doc, ODT), Ghostscript (pdfwrite with a DOCINFO Title, pdfimage24 at 60 dpi, encryption) and zip. It exits 1 if a tool is missing, and writes its intermediates to a mktemp directory.
- `localnodes_import/tests/fixtures/import/files/`: 25 binaries, 152 KB in total.
- `localnodes_import/tests/fixtures/import/manifest.yml`: 25 rows plus the totals, with `pdf_extractor: smalot` pinned.
- `localnodes_import/tests/fixtures/import/README.md`: what each file exercises, how to rebuild, and the fictional-content statement.
- `localnodes_import/tests/fixtures/import/probe_extraction.php`: plain-PHP probe that needs no Drupal bootstrap.
- `social_ai_indexing/tests/fixtures/eval/cases.yml`: RQ-01, 02, 03, 05, 07 to 12, 16 and 17.
- `social_ai_indexing/tests/fixtures/eval/injection-page.html`: the E8 fixture.

## Decisions Made

- The encrypted and truncated PDFs are `failed` with reason `unreadable`, decided here as the plan says. Measured: smalot throws on both, with "Secured pdf file…" and "Unable to find startxref".
- Leaving the scan's metadata title out was not a choice: pdfimage24 drops DOCINFO. The scan's expected title is therefore "Scanned notice".
- The duplicate row's `title` is pdf-03's title ("Rainwater Barrel Guide"), because the report links the existing page. Its `phrase` is null.
- Case-file conventions: RQ-10 has a list scope. RQ-11's negative half lives in RQ-08 and RQ-09. RQ-17's `forbidden` covers the output doors only. All 12 cases are `label.by: draft`. The `expected_sources` key convention is documented in the file header.
- RQ-16 forbids `heron-11` and `north shed`. Both appear only inside the scan's picture, never in the question, so they show whether the scan text leaked into the index.

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 3 - Blocking] Plan's PDF naming was internally contradictory**
- **Found during:** Task 1
- **Issue:** The plan asks for "10 text PDFs, `pdf-01` to `pdf-10`", one of which must be named `scan_0042_final(2).pdf`.
- **Fix:** Nine `pdf-01-…` to `pdf-09-…` files plus `scan_0042_final(2).pdf` make the ten text PDFs. The verify command's `pdf-03-*.pdf` still resolves.
- **Committed in:** e4c8521

**2. [Rule 2 - Correctness] XLSX needs a workbook relationships part**
- **Found during:** Task 1
- **Issue:** The plan lists four zip parts. A valid XLSX also needs `xl/_rels/workbook.xml.rels`, which maps the sheet `r:id`.
- **Fix:** Added it. `file` reports "Microsoft Excel 2007+". The zip timestamps are fixed, so rebuilds give the same bytes.
- **Committed in:** e4c8521

**3. [Rule 2 - Correctness] Fictional metadata enforced**
- **Found during:** Task 1
- **Issue:** textutil copies the macOS user's name into the author metadata by default, which would put a real name into "fictional" fixtures.
- **Fix:** Every conversion passes `-strip -author "Fictional Steward"`, and the PDFs set the same `/Author`. A grep of all files, unzipped parts included, finds no real name.
- **Committed in:** e4c8521

**4. [Rule 2 - Coverage] Injection page carries extra hostile markup**
- **Found during:** Task 2
- **Issue:** 22-18's sanitiser test asserts that the output has no `<style`, `<form`, `onclick`, `style=` or `class=`. Without those in the input, those assertions would prove nothing.
- **Fix:** Added a `<style>` element, a `<form>` with an `onclick` button, and `class`/`style` attributes. The iframe and form point at `about:blank`, so `evil.example` appears only in the instruction sentence.
- **Committed in:** 6d8b159

**5. [Plan addition] Probe also runs ai_file_to_text's own extractor classes**
- **Found during:** Task 2
- **Issue:** The plan probes ODT through PhpWord `ODText`, but `ai_file_to_text`'s `OdtExtractor` parses `content.xml` itself, and E7 is judged against the module's extractors.
- **Fix:** The probe registers the module's PSR-4 namespace and adds an `ai_file_to_text=` column using `PdfExtractor`, `WordExtractor` and `OdtExtractor`. These have no Drupal dependencies. The key was chosen so the verify awk's `phrase=found` count is not inflated.
- **Committed in:** 6d8b159

---

**Total deviations:** 5 (1 blocking, 3 correctness/coverage, 1 plan addition). **Impact:** no scope creep. Each change keeps the fixtures valid, fictional or meaningful for the downstream tests.

## Issues Encountered

- MsDoc's warning flood, described under Task 3, is not a failure of this plan. It is a must-handle for 22-13.
- A concurrent session committed `1cddb3a` (docs 20-02) to main between this plan's commits. It is counted in the measured `commits: 3` but is not this plan's work.

## Known Stubs

None. Cases RQ-01 to RQ-03 and RQ-05 are drafts by design. Tom confirms them in 22-26.

## Threat Flags

None. The fixtures are test inputs only. `evil.example` is RFC 2606-reserved, and the script and handlers are no-ops.

## User Setup Required

None.

## Next Phase Readiness

- Wave 1 is complete with this plan. Wave 2 starts at 22-03.
- 22-13 (importer): judge against `manifest.yml`, and contain MsDoc warnings during extraction.
- 22-16 and 22-18: `cases.yml` and `injection-page.html` are in place.
- 22-26: add the remaining 8 cases. Keep the import fixtures out of G-P2P, because they mention seed saving and that would break RQ-05.

## Self-Check: PASSED

- All 6 text files exist, and 25 binaries are tracked in git.
- Commits e4c8521 and 6d8b159 are ancestors of HEAD.
- Task 1 and Task 2 verify commands exit 0, and the acceptance checks pass (manifest keys and counts, 20 phrases on imported rows, three .doc files are Composite Document Files, cases parse with ten keys, injection markers present).

---
*Phase: 22-document-importer-cited-group-answers*
*Completed: 2026-11-04*
