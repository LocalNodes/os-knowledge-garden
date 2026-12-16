---
phase: 22-document-importer-cited-group-answers
plan: 08
subsystem: ai-citations
tags: [drupal, php, phpunit, tdd, citations, rag, value-objects, d-19, know-04]

requires:
  - phase: 22-01
    provides: scripts/run-phpunit.sh (repo-root PHPUnit runner in the DDEV webserver image)
provides:
  - Drupal\social_ai_indexing\Citation\RetrievedSource (final readonly; fromEntity(), key(), label(), toArray(), static isRootRelative())
  - Drupal\social_ai_indexing\Citation\SourceRegistry (register(), byLabelNumber(), all(), count(), markRewritten(), wasRewritten(), reset())
  - Drupal\social_ai_indexing\Citation\CitedAnswer (cited(), noRelevantContent(bool $in_group), fallbackMarkdown(), toMarkdown(), static linkTexts(); constants NO_ANSWER_GROUP, NO_ANSWER_SITE, FALLBACK, SOURCES_HEADING)
  - Drupal\social_ai_indexing\Citation\CitationRewriter::rewrite(string, SourceRegistry, bool $in_group = TRUE)
  - Drupal\social_ai_indexing\Citation\CitationInvariants::check(string, SourceRegistry) returning coded violations
  - Drupal\social_ai_indexing\Citation\UncitableAnswerException (message = reason code)
  - tests/src/Unit/Citation/CitationTestEntities trait (mocked nodes/comments whose toUrl() honours the fragment option)
affects: [22-12, 22-16, 22-21, 22-22, 22-27]

actuals:
  tokens: 11900      # chars/4 over the 11 authored code files (47,608 chars). The 4 generated RED evidence files add 206,780 chars (~51.7k) and are not counted.
  tasks: 2
  commits: 9         # MEASURED: git rev-list --count 70097f6..HEAD before the docs commit. 5 are this plan's (6daced1, c66674f, 3321ade, 6810517, e9419b6); 4 are concurrent Phase 19/20 docs commits (ced995c, 334beed, cecbc60, 628058a). Reproduce this plan's share with: git rev-list --count -E --grep='\(22-08\)' 70097f6..HEAD
plan_head_before: 70097f6714c00cff34d0e744e84a4c5e2f196557
plan_head_after: e9419b6

tech-stack:
  added: []
  patterns:
    - "Pydantic-equivalent value objects: final readonly classes whose constructors / named constructors throw, so an invalid source or answer cannot exist"
    - "Model text is parser input only: every preg_* call goes through a fail-closed wrapper (NULL -> '' -> UncitableAnswerException)"
    - "One shared invariant check (CitationInvariants::check) used by unit tests and, later, the live run (E3)"
    - "Unit-test entity mocks: toUrl() builds the path from the options it receives, so a missing #comment-N fragment fails the test"

key-files:
  created:
    - html/modules/custom/social_ai_indexing/src/Citation/RetrievedSource.php
    - html/modules/custom/social_ai_indexing/src/Citation/SourceRegistry.php
    - html/modules/custom/social_ai_indexing/src/Citation/CitedAnswer.php
    - html/modules/custom/social_ai_indexing/src/Citation/CitationRewriter.php
    - html/modules/custom/social_ai_indexing/src/Citation/UncitableAnswerException.php
    - html/modules/custom/social_ai_indexing/src/Citation/CitationInvariants.php
    - html/modules/custom/social_ai_indexing/tests/src/Unit/Citation/CitationTestEntities.php
    - html/modules/custom/social_ai_indexing/tests/src/Unit/Citation/RetrievedSourceTest.php
    - html/modules/custom/social_ai_indexing/tests/src/Unit/Citation/SourceRegistryTest.php
    - html/modules/custom/social_ai_indexing/tests/src/Unit/Citation/CitedAnswerTest.php
    - html/modules/custom/social_ai_indexing/tests/src/Unit/Citation/CitationRewriterTest.php
    - html/modules/custom/social_ai_indexing/tests/src/Unit/Citation/CitationInvariantsTest.php
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/.tdd-evidence/22-08-t1-red.json
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/.tdd-evidence/22-08-t1-red-junit.xml
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/.tdd-evidence/22-08-t2-red.json
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/.tdd-evidence/22-08-t2-red-junit.xml
  modified: []

key-decisions:
  - "22-08: UI copy (no-answer per scope, fallback) lives in CitedAnswer public constants, not t(): byte-identical per scope (T-22-20) and usable from pure Unit tests with no container; translation is deferred"
  - "22-08: CitedAnswer::linkTexts() makes Sources link texts unique. Brackets become parentheses, whitespace collapses, and a repeated title gets ' (2)', ' (3)'. So two same-titled pages never share link text"
  - "22-08: A comment source is titled 'Comment on <parent title>' and links to the parent canonical URL with #comment-N; node and comment keys ('node:5', 'comment:5') never collide"
  - "22-08: CitationInvariants::check() returns 'code: detail' strings. The code vocabulary is numbering, dangling, orphan, duplicate_link_text, leftover_label, absolute_url_in_body, link_in_body, url_not_root_relative, not_in_registry, duplicate_entity, malformed_sources_line and parse_failure. Entries map to registry sources by URL"
  - "22-08: CitationRewriter never calls markRewritten(); the 22-16 subscriber owns that flag (AI-SPEC line 665)"

patterns-established:
  - "Citation core is pure PHP under social_ai_indexing/src/Citation: no services.yml wiring yet; 22-12/22-16 register SourceRegistry as a service"

requirements-completed: [KNOW-04]

coverage:
  - id: D1
    description: "Gap-free, request-wide source labels: one [R#] per entity across both indexes and tool calls; node and comment with the same id stay distinct; reset() clears sources and the rewritten flag"
    requirement: KNOW-04
    verification:
      - kind: unit
        ref: "html/modules/custom/social_ai_indexing/tests/src/Unit/Citation/SourceRegistryTest.php"
        status: pass
    human_judgment: false
  - id: D2
    description: "Root-relative-only sources: constructor rejects n<1, id<1, blank title, https:// and //host; comments link to parent#comment-N as 'Comment on <title>'; orphan comments throw"
    requirement: KNOW-04
    verification:
      - kind: unit
        ref: "html/modules/custom/social_ai_indexing/tests/src/Unit/Citation/RetrievedSourceTest.php"
        status: pass
    human_judgment: false
  - id: D3
    description: "Rewriter turns model text into continuously numbered [1], [2], [3] answers (first-use order) and strips every model-written source (Sources lists, links, anchors, bare URLs, plain [n], unknown labels); uncitable or empty output throws; NO_RELEVANT_CONTENT gives the scope copy"
    requirement: KNOW-04
    verification:
      - kind: unit
        ref: "html/modules/custom/social_ai_indexing/tests/src/Unit/Citation/CitationRewriterTest.php (21 data-provider rows + 2 tests, each cited row also passes CitationInvariants::check)"
        status: pass
    human_judgment: false
  - id: D4
    description: "Exact UI-SPEC no-answer and fallback copy, '**Sources**' + '- [n] [Title](/path)' rendering, and the shared invariant check that reports gaps, dangling numbers, orphan entries, duplicate link text, leftover labels, absolute URLs and //host links"
    requirement: KNOW-04
    verification:
      - kind: unit
        ref: "html/modules/custom/social_ai_indexing/tests/src/Unit/Citation/CitedAnswerTest.php, CitationInvariantsTest.php"
        status: pass
    human_judgment: false

duration: 15min
completed: 2026-11-04
status: complete
---

# Phase 22 Plan 08: Citation Core Summary

**This is the server-owned citation core for D-19. A request-wide SourceRegistry gives gap-free [R#] labels, and RetrievedSource only accepts root-relative URLs. A strict CitationRewriter renumbers model labels [1], [2], [3] by first use and strips every model-written link and Sources list. CitedAnswer holds the exact UI-SPEC copy, and a single CitationInvariants::check() is shared by the unit tests and the later live run. The whole thing was built test-first: 62 unit tests and 310 assertions, run in about 1 second.**

## Performance

- **Duration:** about 15 minutes (2026-11-04 20:09 to 20:24 UTC)
- **Tasks:** 2 of 2
- **Files:** 12 code files created (6 src, 6 tests, including the shared mock trait), plus 4 RED evidence files

## Accomplishments

- `RetrievedSource` and `SourceRegistry` match the interfaces block exactly. Labels have no gaps (a number is taken only when an entity key is new), and an orphan comment consumes no number.
- `CitationRewriter::rewrite()` turns any model text into one of two things. It is either a continuously numbered answer whose Sources are registry entries only, or a reason-coded `UncitableAnswerException` that callers turn into the fallback copy.
- `CitedAnswer` renders `body`, a blank line, `**Sources**`, then `- [i] [Title](/path)`. That line shape is the one `js/deepchat-links.js` already parses: it keys on the `[N]` text before each anchor, not on the heading text.
- `CitationInvariants::check()` is the single E3 check, with stable violation codes that 22-16 and 22-27 can assert on.
- phpcs (Drupal, DrupalPractice) is clean on `src/Citation` and `tests/src/Unit/Citation`.

## Task Commits

1. **Task 1 RED:** `6daced1` test(22-08): add failing tests for RetrievedSource and SourceRegistry
2. **Task 1 GREEN:** `c66674f` feat(22-08): implement RetrievedSource and SourceRegistry
3. **Task 2 RED:** `3321ade` test(22-08): add failing tests for CitedAnswer, CitationRewriter and CitationInvariants
4. **Task 2 GREEN:** `6810517` feat(22-08): implement CitedAnswer, CitationRewriter and CitationInvariants
5. **REFACTOR:** `e9419b6` refactor(22-08): clear Drupal coding-standard findings in citation code (docblocks only, plus one lowerCamel test rename; 62 tests still pass)

Concurrent commits from another session landed in between: `ced995c`, `334beed`, `cecbc60` and `628058a` (Phase 19/20 docs). They are not this plan's.

## Files Created/Modified

- `src/Citation/RetrievedSource.php`: the value object. Its constructor validates, `fromEntity()` handles node and comment (parent URL + `#comment-N`, "Comment on ‹title›"), and `isRootRelative()` rejects `//` and `/\`.
- `src/Citation/SourceRegistry.php`: the request-wide registry.
- `src/Citation/CitedAnswer.php`: the validated answer, the copy constants, and `toMarkdown()`/`linkTexts()`.
- `src/Citation/CitationRewriter.php`: the parser and validator, with fail-closed regex wrappers.
- `src/Citation/UncitableAnswerException.php`: reason-coded exception.
- `src/Citation/CitationInvariants.php`: the shared invariant check.
- `tests/src/Unit/Citation/*Test.php` (5 classes) + `CitationTestEntities.php` (mock trait).

## TDD Gate Compliance

| Gate | Task 1 | Task 2 |
|------|--------|--------|
| RED (`test(22-08)`) | `6daced1` | `3321ade` |
| GREEN (`feat(22-08)`) | `c66674f` | `6810517` |
| REFACTOR (`refactor(22-08)`) | `e9419b6` (both tasks) | |

The `test` commit precedes the `feat` commit for both tasks. Here is `git log --format=%s -- tests/.../SourceRegistryTest.php src/Citation/SourceRegistry.php`, newest first:

```
refactor(22-08): clear Drupal coding-standard findings in citation code
feat(22-08): implement RetrievedSource and SourceRegistry
test(22-08): add failing tests for RetrievedSource and SourceRegistry
```

**RED, Task 1 (`6daced1`).** The command was `bash scripts/run-phpunit.sh --group phase22_unit --log-junit /var/www/html/.planning/workstreams/v4/phases/22-document-importer-cited-group-answers/.tdd-evidence/22-08-t1-red-junit.xml html/modules/custom/social_ai_indexing/tests/src/Unit/Citation`. It exited 2: 17 tests, 9 errors and 8 failures. The record is `.tdd-evidence/22-08-t1-red.json` (JUnit format). For the target `Drupal.Tests.social_ai_indexing.Unit.Citation.SourceRegistryTest#testRegisterIsIdempotentPerEntity`, `gsd_run check tdd-red-evidence` returned **RED_EVIDENCE_OK (target_test_failed)**. The first two classifier runs gave INVALID_RED (no_target_test_failure) only because of the target name form: the backslash class name and the bare `Class#method` both failed to match. The JUnit `classname` form (dots) matched. No test changed.
**Semantic assessment:** the target ran and failed, but on a PHP `Error` (class `SourceRegistry` not found), not on its planned assertion. All 17 tests failed for that one reason: the classes under test did not exist yet. That is the expected RED for brand-new PHP classes, and it counts as a load-type fault, not an assertion failure. There was no syntax error, fixture fault or unrelated failure. I committed no stub classes, so that the test commit precedes any commit touching `SourceRegistry.php`, as the plan's acceptance criterion requires. `workflow.tdd_mode` is not armed in `config.json`.

**RED, Task 2 (`3321ade`).** The same command, logging to `.tdd-evidence/22-08-t2-red-junit.xml`, exited 2: 62 tests, of which the 17 Task 1 tests passed and 45 errored. The record is `.tdd-evidence/22-08-t2-red.json`. For the target `CitationRewriterTest#testRewrite with data set "first-use order: [R3] then [R1] becomes [1] then [2]"`, the classifier returned **RED_EVIDENCE_OK (target_test_failed)**.
**Semantic assessment:** all 45 new tests failed for one reason, the same greenfield load-type fault. `CitedAnswer`, `CitationRewriter`, `CitationInvariants` and `UncitableAnswerException` did not exist yet (13 + 23 + 8 class-not-found errors, plus 1 `expectException` on the missing exception class). Nothing else failed.

**GREEN.** Both implementations passed on the first run: `OK (17 tests, 58 assertions)` after Task 1, and `OK (62 tests, 310 assertions)` after Task 2. The plan's floor of at least 25 tests is met. **REFACTOR:** I changed docblock wording only, and the suite is still `OK (62 tests, 310 assertions)`.

## Decisions Made

See `key-decisions` in the frontmatter. In short: the copy lives in constants, not `t()`. Link texts are made unique. Comments are titled "Comment on ‹title›". The invariant codes are a fixed vocabulary. The rewriter leaves `markRewritten()` to its caller.

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 2 - Missing critical] Duplicate link text for two different pages with the same title**
- **Found during:** Task 2 design
- **Issue:** The plan's truth "no two Sources entries share link text" holds for a comment and its parent page. It did not hold for two distinct Topics that share a title, such as two "Meeting notes" pages. The invariant would then fail on a legitimate answer in the live run.
- **Fix:** `CitedAnswer::linkTexts()` keeps the first occurrence as is and suffixes later ones " (2)", " (3)" and so on. `CitedAnswerTest::testDuplicateTitlesGetDistinctLinkTexts` covers it.
- **Files modified:** `src/Citation/CitedAnswer.php`
- **Commit:** `6810517`

**2. [Rule 2 - Security, T-22-18] The rewriter strips more model-written link forms than the AI-SPEC sketch**
- **Issue:** The sketch handled `[text](url)`, bare `https?://` and a `**Sources:**` block. Model output can also contain HTML `<a href>` anchors, `<https://…>` autolinks, `www.` URLs, images `![alt](url)`, `## Sources` headings, grouped plain numbers `[1, 2]`, lowercase `[r1]`, and labels wrapped in links `[R1](url)`.
- **Fix:** Anchors and images become their text, and autolinks and `www.` URLs are removed. `[1, 2]` is dropped. Labels match case-insensitively, and a link-wrapped `[R1](url)` stays a citation. Gaps are tidied (double spaces and space before punctuation). Each case has a data-provider row.
- **Commit:** `6810517`

**3. [Rule 2] More invariant codes than the §5 list**
- The check also reports `link_in_body`, `malformed_sources_line`, `duplicate_entity` (one entity under two numbers) and `parse_failure` (a `preg_match_all` failure fails closed). 22-27 consumes the full vocabulary listed in `key-decisions`.
- **Commit:** `6810517`

**4. [Rule 3] `RetrievedSource::isRootRelative()` added as a public static**
- `CitationInvariants` and the constructor share one root-relative rule, and it also rejects `/\`, which some browsers treat as protocol-relative.
- **Commit:** `c66674f`

**5. Copy strings as constants instead of `t()` (the AI-SPEC sketch used `t()`)**
- This follows the plan's interfaces block, which gives the exact copy, and T-22-20, which requires byte identity. `t()` would also need a container in every Unit test. Translation of these three strings is deferred. Wrapping them would require a `StringTranslationTrait` and a container in Unit tests.

### Process notes

- The commit ledger range includes 4 concurrent commits from another session (listed above). `actuals.commits` is the measured 9, and this plan's own share is 5.

## Issues Encountered

- None blocking. The load average was about 9.5 at the start (6-CPU OrbStack cap). Each Unit run took about 1 to 5 seconds and added no services.

## Known Stubs

None. The classes are complete. They are not yet wired into services or the agent path, by design: 22-12 (RAG tool registers sources), 22-16 (agent exit rewrite + `markRewritten()`) and 22-22 (AI overview) plug them in.

## Threat Flags

None. No new endpoint, auth path, file access or schema. The code is pure PHP, and its only input is model text that is already inside the trust boundary the plan models (T-22-18/19/20, all mitigated as planned).

## Requirements Note

`requirements-completed` lists the plan's ID, KNOW-04, as the template asks. The REQUIREMENTS.md checkbox stays open. KNOW-04 is shared with 22-12, 22-16, 22-19, 22-21, 22-22, 22-27 and 22-29, which are all still open. This plan delivers the enforcement core, not the end-to-end cited group answer.

## User Setup Required

None.

## Next Phase Readiness

- 22-12 and 22-16 can register `SourceRegistry` as a service, call `register()` from the RAG tool, run `CitationRewriter::rewrite($text, $registry, $in_group)` at agent exit, and use `CitedAnswer::fallbackMarkdown()` on `UncitableAnswerException`.
- 22-27 can call `CitationInvariants::check($markdown, $registry)` on every live answer and assert on the violation codes.

## Self-Check: PASSED

- All 16 created files exist; commits 6daced1, c66674f, 3321ade, 6810517, e9419b6 are ancestors of HEAD.
- Re-run: `bash scripts/run-phpunit.sh --group phase22_unit html/modules/custom/social_ai_indexing/tests/src/Unit/Citation` gives `OK (62 tests, 310 assertions)`.
