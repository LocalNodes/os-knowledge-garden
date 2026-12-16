---
phase: 22-document-importer-cited-group-answers
plan: 20
subsystem: ui
tags: [provenance, creative-commons, licence, source-box, extra-field, search-api, citation-metadata, a11y, axe, phpunit, playwright]
status: complete

requires:
  - phase: 22-07
    provides: "Topic source fields (field_source_url, field_source_license, field_source_attribution), ImportRun/ImportItem"
  - phase: 22-14
    provides: "field_source_license_text; the run's licence text and credit"
  - phase: 22-17
    provides: "Import item outcomes (imported, imported_not_searchable, refreshed) and module hook_theme"
  - phase: 22-18
    provides: "DetectedLicense (fromLabel; label format 'CC BY ‹v›' / 'CC BY-SA ‹v›' / 'CC0 1.0'); TopicFactory writing the licence fields"
provides:
  - "Extra field localnodes_import_source_box on node.topic (display, weight 1, visible by default); no entity_view_display shipped"
  - "localnodes_import_node_view(): renders the S6 Source box on the full view of Topics with an imported, not-searchable or refreshed item row"
  - "localnodes_import_preprocess_node(): adds class localnodes-import-imported to imported Topics (scopes the blockquote styles)"
  - "Template localnodes-import-source-box.html.twig and library localnodes_import/source_box"
  - "Helper _localnodes_import_open_licence(): open key -> allowed-values label; DetectedLicense label in field_source_license_text -> that label; anything else -> no licence"
  - "CitationMetadata properties citation_source_url, citation_license, citation_attribution; citation_url and comment permalinks root-relative"
  - "social_posts search_api fields and both ai_search copies index the three as attributes"
  - "field_source_license label 'Licence', description 'The licence the source was published under.' (fresh install)"
  - "tests/a11y/source-box.spec.ts (member project) and tests/a11y/seed-source-box.php"
affects: [22-22, 22-24, 22-26, "S7 chat citations", "S8 AI overview", "live P2P/Wikipedia run"]

actuals:
  tokens: 14200    # chars/4 over the added lines of this plan's 8 commits, excluding the two axe JSON result files
  tasks: 3
  commits: 21      # MEASURED: git rev-list --count 035a4ec..af2a970. Only 8 are this plan's; 13 are other sessions' docs commits on main (19, 20, 21, 22.1, roadmap) that landed in the window
plan_head_before: 035a4ec0368fe69ea961036994625365dcb9fd9e
plan_head_after: af2a970e38ba4085484f1892bb6f02e687488fbf

tech-stack:
  added: []
  patterns:
    - "Provenance as an extra field, not shipped display config: EntityDisplayBase::init() adds visible extra fields to every Topic display"
    - "Add cache metadata with CacheableMetadata::createFromRenderArray($build)->...->applyTo($build); never applyTo() a fresh object onto an entity build"
    - "Licence shown only from a fixed map (DetectedLicense) keyed by a stored key or label; organizer text is plain escaped text"
    - "a11y seeds take their entities out of search_api post-request indexing so they don't need an AI provider key"

key-files:
  created:
    - html/modules/custom/localnodes_import/templates/localnodes-import-source-box.html.twig
    - html/modules/custom/localnodes_import/tests/src/Kernel/ProvenanceTest.php
    - tests/a11y/source-box.spec.ts
    - tests/a11y/seed-source-box.php
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/a11y/axe-S6-web.json
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/a11y/axe-S6-file.json
  modified:
    - html/modules/custom/localnodes_import/localnodes_import.module
    - html/modules/custom/localnodes_import/localnodes_import.libraries.yml
    - html/modules/custom/localnodes_import/css/import.css
    - html/modules/custom/localnodes_import/config/install/field.field.node.topic.field_source_license.yml
    - html/modules/custom/social_ai_indexing/src/Plugin/search_api/processor/CitationMetadata.php
    - html/modules/custom/localnodes_platform/config/install/search_api.index.social_posts.yml
    - html/modules/custom/localnodes_platform/config/install/ai_search.index.social_posts.yml
    - html/modules/custom/social_ai_indexing/config/optional/ai_search.index.social_posts.yml
    - tests/a11y/playwright.config.ts

key-decisions:
  - "22-20: The Source box reads DetectedLicense (fromLabel) for the deed address and full licence name instead of re-implementing the label format, because 22-18 is already committed and names fromLabel() as the 22-20 contract"
  - "22-20: An open field_source_license key shows its allowed-values label on the Source box and in citation_license (one source for both surfaces), so cc0_1_0 reads 'CC0 (no rights reserved)' and links to the CC0 1.0 deed; a label in field_source_license_text shows as the label itself"
  - "22-20: The licence link has aria-label set to the full licence name, as the plan states, and its visually hidden '(opens another site)' is attached through aria-describedby, so screen readers still hear it"
  - "22-20: The credit paragraph that follows a blockquote keeps normal body styling. CSS can't tell it from the page's own next paragraph. Only the quote (4px #8a8a8a rule, 16px padding) and a cite inside it are styled"
  - "22-20: Web or file is taken from the import run's kind (field_source_url as a fallback). Imported date = the latest imported or not-searchable row; Refreshed = the latest refreshed row; duplicate and failed rows don't make a Topic imported"

patterns-established:
  - "A Kernel test that renders a Topic gives the runtime default display the shipped body component, since the shipped display can't be imported without social_core's file_image_default formatter"
  - "Kernel render tests that only use renderInIsolation() miss render-cache bugs; testCacheMetadataIsMerged builds through the view builder and renderRoot()"

requirements-completed: [KNOW-02, DES-01]

coverage:
  - id: D1
    description: "Imported web page shows 'Source: ‹site›, ‹address›, ‹licence›' with the address and licence linked, the change note and 'Imported ‹date›' (plus '· Refreshed from source ‹date›' after a refresh)"
    requirement: KNOW-02
    verification:
      - kind: integration
        ref: "html/modules/custom/localnodes_import/tests/src/Kernel/ProvenanceTest.php#testWebTopicAttribution, testRefreshedTopicShowsBothDates"
        status: pass
      - kind: e2e
        ref: "tests/a11y/source-box.spec.ts#web: attribution, licence deed, change note, quote kept"
        status: pass
    human_judgment: false
  - id: D2
    description: "No licence is claimed unless detected: not_stated with empty text ends after the address; a 'CC BY-SA 3.0' label links to the 3.0 deed; NC, 'All rights reserved' and a bare deed address in the text show nothing"
    requirement: KNOW-02
    verification:
      - kind: integration
        ref: "ProvenanceTest#testNoLicenceIsClaimed, testDetectedLabelInTextIsLinked, testUnrecognisedTextOnAWebTopicIsNotShown"
        status: pass
    human_judgment: false
  - id: D3
    description: "Imported file shows 'Source: uploaded file ‹name›' linked to the download, Credit and Licence lines only when given, licence text escaped and never linked, no change note"
    requirement: KNOW-02
    verification:
      - kind: integration
        ref: "ProvenanceTest#testFileTopic, testFileTopicWithoutLicenceOrCredit, testFileLicenceTextIsEscaped"
        status: pass
      - kind: e2e
        ref: "tests/a11y/source-box.spec.ts#file: uploaded file, credit, licence as text, no change note"
        status: pass
    human_judgment: false
  - id: D4
    description: "No Source box on Topics that weren't imported, on Topics only named by a duplicate row, or outside the full view; the box sits after the page text; cache metadata merged so the real page renders"
    requirement: KNOW-02
    verification:
      - kind: integration
        ref: "ProvenanceTest#testNoBoxWhenNotImportedOrNotFull, testImportedBodyIsMarkedForQuoteStyles, testCacheMetadataIsMerged"
        status: pass
    human_judgment: false
  - id: D5
    description: "CitationMetadata gives citation_source_url, citation_license (open key label, else licence text, else empty) and citation_attribution, indexed as attributes; citation_url root-relative"
    requirement: KNOW-02
    verification:
      - kind: integration
        ref: "ProvenanceTest#testCitationMetadataCarriesProvenance, testCitationMetadataWithoutSourceFields"
        status: pass
      - kind: command
        ref: "diff -q of the two ai_search.index.social_posts.yml copies; ! grep \"'absolute' => TRUE\" CitationMetadata.php; scripts/run-phpunit.sh --group phase22 social_ai_indexing (OK, 133 tests)"
        status: pass
    human_judgment: false
  - id: D6
    description: "Source box passes axe (WCAG 2.2 AA tags) with zero serious or critical violations, web and file"
    requirement: DES-01
    verification:
      - kind: e2e
        ref: "tests/a11y/source-box.spec.ts -> a11y/axe-S6-web.json (0 violations), a11y/axe-S6-file.json (0 violations)"
        status: pass
    human_judgment: false
  - id: D7
    description: "Prohibition: quoted writers are never shown as the community's words (the blockquote keeps its 4px grey rule; the credit line stays visible after it)"
    requirement: KNOW-02
    verification:
      - kind: e2e
        ref: "tests/a11y/source-box.spec.ts (blockquote border-left 4px rgb(138,138,138))"
        status: pass
    human_judgment: true
    rationale: "The test proves the quote is visually a quote and its credit line is present. Whether a reader takes the quoted words as the writer's, and not the group's, is a judgment for the keyboard/VoiceOver pass and the live run (22-26)."
  - id: D8
    description: "UI strings use British 'licence'; field_source_license is relabelled 'Licence' for fresh installs"
    requirement: DES-01
    verification:
      - kind: command
        ref: "grep -qx 'label: Licence' html/modules/custom/localnodes_import/config/install/field.field.node.topic.field_source_license.yml"
        status: pass
    human_judgment: true
    rationale: "Orchestrator default (Tom to confirm). The config change applies on the next fresh install (22-26), not in place."

duration: 65min
completed: 2026-11-05
---

# Phase 22 Plan 20: Source Box and Provenance for the Assistant Summary

**Every imported page now ends with a "Source" box that credits it the way CC BY-SA 4.0 asks.** It names the site, links the original address, links the licence to its Creative Commons deed, adds the "Formatting was converted" note, and shows the import and refresh dates. The box names a licence only when one was detected, or when the organizer typed one for a file (shown as plain text). The same source address, licence and credit now reach the assistant as three new index attributes from `CitationMetadata`, and `citation_url` is stored root-relative. Axe found nothing in either the web or the file box.

## Performance

- **Duration:** about 65 min (09:48 to 10:53 UTC). Load average was 15 to 17 from concurrent sessions, so each Kernel run took 2 to 4 minutes.
- **Tasks:** 3 of 3. Tasks 1 and 2 went RED then GREEN. A regression went RED then fix after the Playwright run exposed a render-cache bug.
- **Files:** 6 created, 9 modified

## Accomplishments

- **Source box (S6).**
  - `localnodes_import_entity_extra_field_info()` declares `localnodes_import_source_box` on Topic displays at weight 1. That is after the body (0); the theme moves the comments field into `below_content`.
  - `localnodes_import_node_view()` renders the box on the `full` view only, and only when an import item row for the node ended `imported`, `imported_not_searchable` or `refreshed`.
  - No `core.entity_view_display` file was added.
  - The box's cache metadata is merged into the node build. It adds the `localnodes_import_item_list` tag, so a refresh row updates the dates.
- **Web page line.** "Source: ‹site name›, ‹address›, ‹licence›".
  - The address is the link text, with `overflow-wrap: anywhere`.
  - The licence part comes from `_localnodes_import_open_licence()`. An open key gives its allowed-values label. Otherwise, licence text in DetectedLicense's label format gives that label.
  - The deed URL and full name always come from `DetectedLicense::fromLabel()`, never from a stored address (T-22-87).
  - Both links carry an `aria-hidden` external icon and a visually hidden "(opens another site)", and open in the same tab.
  - Then the change note, then "Imported ‹j F Y›" and "· Refreshed from source ‹j F Y›".
- **File line.** "Source: uploaded file ‹name›" linked to the attached file's download, then "Credit: …" and "Licence: …" when given. There's no change note. Licence text goes to Twig as a plain string, so `<script>` shows as text.
- **Styles** (`import.css`, library `localnodes_import/source_box`):
  - The box is a tinted `#f0fdfa` card with a 4px teal rule, 24px padding, max width 72ch, an h2 at 20/600 and a muted 14px meta line. Links are at least 24px tall.
  - Imported Topics get the `localnodes-import-imported` class, which scopes the blockquote styles: 4px `#8a8a8a` rule, 16px padding, body text.
- **CitationMetadata.** It adds `citation_source_url`, `citation_license` and `citation_attribution`.
  - `citation_license` is the allowed-values label for `cc_by_4_0` / `cc_by_sa_4_0` / `cc0_1_0`, else `field_source_license_text`, else empty. It is never "Not stated" or "All rights reserved".
  - Entities without the fields give empty values.
  - Both canonical-URL calls are now root-relative.
  - The three fields were added to `search_api.index.social_posts.yml`, and to both byte-identical `ai_search.index.social_posts.yml` copies with `indexing_option: attributes`.
- **Spelling follow-up.** The `field_source_license` label is now "Licence" and its description "The licence the source was published under." This is fresh-install config only; nothing was applied in place.
- **Axe spec.** `source-box.spec.ts` runs in the member project. `seed-source-box.php` builds an imported web Topic (`cc_by_sa_4_0`, quoted writer in the body) and an imported file Topic (licence text "CC BY 4.0", credit) in A11y Garden, with their import rows and no fetch. Results: `axe-S6-web.json` and `axe-S6-file.json` have 0 violations.

## Task Commits

1. **Task 1 RED:** `4893b5d` test(22-20): add failing Source box provenance test (red)
2. **Task 1 GREEN:** `460c9c4` feat(22-20): S6 Source box on imported Topics
3. **Task 2 RED:** `64e6568` test(22-20): add failing citation provenance cases (red)
4. **Task 2 GREEN:** `0678e4c` feat(22-20): provenance reaches the assistant through CitationMetadata
5. **Task 3:** `e0a886d` test(22-20): Source box axe spec and seed. Committed early at the orchestrator's request, so Phase 21 wave 12 could have a clean tests/a11y.
6. **Regression RED:** `31d413c` test(22-20): Source box must merge, not replace, the Topic's cache metadata (red)
7. **Fix:** `aab1e0b` fix(22-20): merge the Source box cache metadata into the Topic build
8. **Task 3 follow-up:** `af2a970` test(22-20): S6 axe spec passes; seed skips immediate indexing

## TDD Gate Compliance

Each RED was recorded with `--log-junit` and classified by `gsd-tools check tdd-red-evidence`. The records are in the gitignored `html/sites/simpletest/red/` (`22-20-t1.json`, `22-20-t2.json`, `22-20-t1b.json`, each with its JUnit XML and console output).

| Gate | RED target | Verdict | Semantic assessment |
|------|-----------|---------|---------------------|
| Task 1 | `ProvenanceTest#testWebTopicAttribution` | RED_EVIDENCE_OK (`target_test_failed`), 9 of 10 failed | Every failure was "no Source box" or "not marked". Setup (group, Topics, runs, items, files) completed. `testNoBoxWhenNotImportedOrNotFull` passed at RED by design: it is the negative guard. A first attempt had two TypeErrors from a missing null guard, so null asserts were added before the evidence run. |
| Task 2 | `ProvenanceTest#testCitationMetadataCarriesProvenance` | RED_EVIDENCE_OK, 2 of 2 failed | It failed on "The shipped social_posts index has citation_source_url". The second test failed on `'http://localhost/node/1' starts with "/"`. A first attempt read fields before extraction (empty for every field), so the helper now extracts through the index's processors. |
| Regression | `ProvenanceTest#testCacheMetadataIsMerged` | RED_EVIDENCE_OK, 1 of 1 failed | It failed on "The Topic's own tag is kept" (`node:1` missing), which is exactly the bug the live page showed. |

GREEN runs: Task 1 `OK (10 tests, 346 assertions)`, Task 2 `OK (12 tests, 426 assertions)`, after the fix `OK (13 tests, 458 assertions)`. The runner exits 1 on deprecation notices; these were judged by the `OK (` line.

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 1 - Bug] Source box replaced the Topic build's cache metadata**
- **Found during:** Task 3 (the first real page load in Playwright)
- **Issue:** `$cache->applyTo($build)` on a fresh `CacheableMetadata` overwrote the node build's `#cache`. The page then threw `LogicException: The complete set of cache contexts for a variation cache item must contain all of the initial cache contexts, missing: theme`. Kernel tests missed it because `renderInIsolation()` skips the render cache.
- **Fix:** Start from `CacheableMetadata::createFromRenderArray($build)`. Added `testCacheMetadataIsMerged`, which builds through the view builder and `renderRoot()`.
- **Files modified:** localnodes_import.module, ProvenanceTest.php
- **Commits:** `31d413c` (RED), `aab1e0b` (fix)

**2. [Rule 3 - Blocking] The seed needed a live Gemini key**
- **Found during:** Task 3
- **Issue:** Saving the fixture Topics queued search_api post-request indexing. Embedding needs `GEMINI_API_KEY`, which the DDEV site doesn't have, so `drush php:script` exited 1 after the data was saved.
- **Fix:** At the end of the seed, `search_api.post_request_indexing->removeFromIndexing()` takes the two Topics out of immediate indexing for every index. They stay tracked.
- **Files modified:** tests/a11y/seed-source-box.php
- **Commit:** `af2a970`

**3. [Rule 1 - Test bug] The visible-text assertion included the screen-reader notes**
- **Found during:** Task 3
- **Issue:** `toContainText` reads `textContent`, which includes the visually hidden "(opens another site)".
- **Fix:** The spec compares the attribution line with the `.visually-hidden` spans removed, matching the Kernel test, and checks the two notes separately.
- **Commit:** `af2a970`

### Plan adjustments (not bugs)

- **DetectedLicense is called, not re-implemented.** The plan said 22-20 should read the label format "as documented rather than calling DetectedLicense", because both plans were in Wave 5. 22-18 is committed (`44d3c2f`), and its `DetectedLicense` names `fromLabel()` as the 22-20 contract. Using it keeps one licence map.
- **Two files beyond the plan's file list:** `localnodes_import.libraries.yml` (the new `source_box` library) and `tests/a11y/playwright.config.ts` (`source-box.spec.ts` added to `MEMBER_SPECS`, which was empty). Both were needed.
- **Kernel display setup.** The shipped `core.entity_view_display.node.topic.default` can't be imported in this test stack: its `field_files` formatter `file_image_default` comes from social_core. So the test gives the runtime default display the shipped body component (`text_default`, weight 0). This is test-only; nothing is shipped.
- **Credit line under a quote.** UI-SPEC asks for a 14px "— " credit line under each quote. The sanitised P2P text keeps the credit as an ordinary `<p>(Source: …)</p>` right after the blockquote, and the `imported_html` format allows no class to mark it. A `blockquote + p` rule would shrink the page's own next paragraph wherever no credit follows. So the credit stays a visible body-text line, and only the quote and a `cite` inside it are styled. See key decisions.
- **aria-label with a description.** The plan wants the licence link's accessible name to be the full licence name, and every external link to say "(opens another site)". An aria-label hides the link's inner text, so the hidden note is the link's `aria-describedby` instead. Playwright confirms the accessible description.

**Total deviations:** 3 auto-fixed (2 Rule 1, 1 Rule 3), plus 5 documented plan adjustments. **Impact:** the render-cache fix was required for the box to appear on any real page. Everything else is scope-neutral.

## Applied to the running DDEV site

- `ddev drush cr`, twice. That registered the new hooks, template and library; no reinstall and no config import.
- The field relabel (`label: Licence`) is fresh-install config. It is not applied in place, so the dev site still shows "License" in the field UI until 22-26 reinstalls.
- The seed created Topics 7 (web) and 8 (file) and their import rows in A11y Garden. It also made `private://localnodes_import/garden-committee-minutes.txt`.

## STATE.md, ROADMAP.md and requirements

- I did not run the pointer-moving STATE verbs (`state.advance-plan`, `state.record-session`, `state.update-progress`), per the orchestrator's coordination rule. STATE.md was not hand-edited.
- I ran `roadmap.update-plan-progress 22` and `state.add-decision --phase 22` for the key decisions. ROADMAP.md already had other sessions' uncommitted edits (Phase 21's plan list), so only this plan's hunk is staged, if it can be separated.
- `requirements.ready-ids` reports KNOW-02 and DES-01 as blocked: other phase 22 plans that declare them have no SUMMARY yet. So `requirements.mark-complete` was skipped. The orchestrator marks them when the last declaring plan finishes.

## Known Stubs

None. Every value in the box and the three citation properties is read from stored fields and import rows.

## Threat Flags

None new. The box renders stored remote and organizer values only through Twig escaping. Links are the external-only `field_source_url` and deed addresses from DetectedLicense's fixed map (T-22-58, T-22-87). The organizer's licence text is never linked. ProvenanceTest covers a `<script>` licence text.

## Next Phase Readiness

- 22-22 and 22-24 can read `citation_source_url`, `citation_license` and `citation_attribution` from social_posts results. The live Qdrant/Solr index only gets these attributes after a fresh install or a re-save of the index config, plus a reindex. 22-26 reinstalls, so nothing was changed in place.
- `AiOverviewService::extractUrl()` now receives a root-relative `citation_url`, which is what `RetrievedSource` expects. Its fallback still builds absolute URLs from the entity, unchanged.

## Self-Check: PASSED

- FOUND: html/modules/custom/localnodes_import/templates/localnodes-import-source-box.html.twig (contains "Formatting was converted for this site")
- FOUND: html/modules/custom/social_ai_indexing/src/Plugin/search_api/processor/CitationMetadata.php (contains citation_license)
- FOUND: tests/a11y/source-box.spec.ts, tests/a11y/seed-source-box.php, a11y/axe-S6-web.json, a11y/axe-S6-file.json
- FOUND: commits 4893b5d, 460c9c4, 64e6568, 0678e4c, e0a886d, 31d413c, aab1e0b, af2a970 are ancestors of HEAD
- PASS: `grep -qx "label: Licence"`; no entity_view_display in config/install; the ai_search copies are identical; no `'absolute' => TRUE`; `grep -c citation_source_url` in the search_api index = 2
- PASS: ProvenanceTest OK (13 tests); social_ai_indexing phase22 OK (133 tests); source-box.spec.ts 2 passed
