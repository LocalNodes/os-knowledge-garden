---
phase: 22-document-importer-cited-group-answers
plan: 12
subsystem: ai-search-permissions
tags: [drupal, php, phpunit, rag, function-call, permissions, citations, fail-closed, d-18, d-19, know-03, know-04, f-3]
status: complete

requires:
  - phase: 22-01
    provides: GroupAccessKernelTestBase, LeakFixtureTrait, IndexFixtureTrait, scripts/run-phpunit.sh
  - phase: 22-08
    provides: SourceRegistry, RetrievedSource (register(), label(), toArray(), key())
  - phase: 22-09
    provides: stub AI backend (honour/ignore/throw), StubSearchTrait, SearchQuerySubscriber fail-closed rules
  - phase: 22-10
    provides: social_ai_indexing.services.yml released (file_text_store)
provides:
  - "Drupal\\social_ai_indexing\\Rag\\PermissionAwareRagTool extends RagTool: the class behind ai_search:rag_search. Public constants ALLOWED_INDEXES, EXCERPT_CHARS (1500), MAX_SOURCES (12), NO_RESULTS, FENCE_OPEN, FENCE_CLOSE; public static excerpt(array $texts) and stripFences(string)"
  - "social_ai_indexing_ai_function_call_info_alter(): swaps the class only (id, function_name ai_search_rag_search, context definitions kept)"
  - "Service social_ai_indexing.source_registry (SourceRegistry, shared per request)"
  - "Service logger.channel.social_ai_indexing (parent logger.channel_base)"
  - "Tool output when nothing survives, on every fail-closed path: 'No results were found in content this person is allowed to see.'"
  - "Tool log line (info): 'rag_search plugin=@plugin index=@index returned=@returned labelled=@labelled labels=@labels reason=@reason'; reason codes ok, invalid_scope, index_not_allowed, aborted, search_failed:<ExceptionClass>"
  - "tests/src/Traits/RagToolTrait: runRagTool(index, account, scope, amount, min_score), resetSourceRegistry(), labelLines(), fencedExcerpts(), mirrorCommentPayloads()"
  - "Stub backend: ranks by state social_ai_indexing_test.scores (item id => score, default 1.0), honours the 'limit' option, records state social_ai_indexing_test.last_query (search_api_bypass_access, processing_level, limit); StubSearchTrait setStubScores(), lastStubQuery(), stubStore()"
  - "search_api.server.ai_knowledge_garden embedding_strategy: contextual_chunks"
affects: [22-16, 22-21, 22-22, 22-26, 22-27, 22-32]

actuals:
  tokens: 14479      # chars/4 over the html/ diff (57,916 chars, 17 files incl. tests). Evidence .txt/.json files not counted.
  tasks: 3
  commits: 9         # MEASURED: git rev-list --count beaf2bb..HEAD before the docs commit. 4 are this plan's (9435782, ee3de6f, 1dc74a2, 733b9ff); 5 are concurrent docs commits from other sessions (49a95da, aa3cb8f, add8d1c, d08f6b9, ded33ae). This plan's share: git rev-list --count -E --grep='\(22-12\)' beaf2bb..HEAD
plan_head_before: beaf2bbb62fc4b14dc15fb4778f30ca5d8411b8f
plan_head_after: 733b9fff02054141f290fa734bbaf4bf1796fbe2

tech-stack:
  added: []
  patterns:
    - "Swap a contrib function-call plugin's class through hook_ai_function_call_info_alter() instead of adding a second plugin id, so agent tool config keeps matching and the unsafe class is gone for every agent"
    - "Safeguard 2 in our code: load each result's entity, access('view') for the asker, then the Group scope; a dropped item never takes a label"
    - "Every fail-closed path returns one byte-identical no-results text, so the reply can't hint that something hidden exists"
    - "Untrusted excerpt pipeline: strip fences, strip tags, decode entities, strip fences again until stable, collapse whitespace, cap, fence"
    - "Stale-index tests snapshot the stub store before a change and restore it after, so the vector DB keeps the old payloads"

key-files:
  created:
    - html/modules/custom/social_ai_indexing/src/Rag/PermissionAwareRagTool.php
    - html/modules/custom/social_ai_indexing/tests/src/Kernel/LeakMatrixRagTest.php
    - html/modules/custom/social_ai_indexing/tests/src/Kernel/RagQueryOptionsTest.php
    - html/modules/custom/social_ai_indexing/tests/src/Kernel/StaleIndexTest.php
    - html/modules/custom/social_ai_indexing/tests/src/Traits/RagToolTrait.php
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/22-F3-RED.txt
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/22-F3-GREEN.txt
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/.tdd-evidence/22-12-f3-red.json
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/.tdd-evidence/22-12-f3-red-junit.xml
  modified:
    - html/modules/custom/social_ai_indexing/social_ai_indexing.module
    - html/modules/custom/social_ai_indexing/social_ai_indexing.services.yml
    - html/modules/custom/social_ai_indexing/tests/modules/social_ai_indexing_test/src/Plugin/search_api/backend/StubAiSearchBackend.php
    - html/modules/custom/social_ai_indexing/tests/src/Traits/StubSearchTrait.php
    - html/modules/custom/localnodes_platform/config/install/search_api.server.ai_knowledge_garden.yml
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/deferred-items.md

key-decisions:
  - "22-12: The F-3 finding the CONTEXT correction asked for is both visibility and scope when the vector filter fails open (the stub has no entity access check). On the real backend, SearchApiAiSearchBackend::checkEntityAccess() already covers visibility unless bypassed, so the leak that remains there is scope: H-PUB (public, group H) reaches everyone and H-MO reaches members of H, inside a Group G answer. The tool's own access and scope checks close both, independent of any backend option."
  - "22-12: Scope check = the entity (a comment: its parent) has a group_content relationship to the hinted group. With no hint (site-wide), access('view') alone applies."
  - "22-12: The tool also fails closed on its own when the runner-context hint is present but unusable (not a positive integer, no such group, a group the asker can't view), returning NO_RESULTS, independent of SearchQuerySubscriber's abort."
  - "22-12: Chunks of one entity are merged under one [R#] block (contextual_chunks returns one item per chunk). The 12-source budget stops new labels; sources already labelled in the request still come back under their numbers."
  - "22-12: Titles get the same fence stripping as excerpts (imported page titles are attacker-controllable too)."
  - "22-12: The tool logs plugin id, index, returned and labelled counts, labels and a reason code; on a search error, only the exception class (T-22-24, E10)."
  - "22-12: Vector server switched to contextual_chunks (plugin id read from ContextualEmbeddingStrategy.php: 'contextual_chunks'); takes effect on the next fresh install plus full reindex."

patterns-established:
  - "Kernel tests that build any function-call plugin must enable social_email_broadcast (ai's ActionPluginDeriver instantiates every action plugin)"
  - "RAG-tool tests go through RagToolTrait::runRagTool() and reset the registry per simulated agent run"

requirements-completed: [KNOW-03, KNOW-04]   # this plan's share; REQUIREMENTS.md not marked (shared IDs, sibling plans open)

coverage:
  - id: D1
    description: "F-3 closed: with the vector filter failing open (stub 'ignore'), no persona's RAG tool output (scope G) holds text it can't view or from another group, on social_posts and social_comments; members still get G-MO; the registry holds only viewable, in-scope sources labelled R1..Rk"
    requirement: KNOW-03
    verification:
      - kind: kernel
        ref: "html/modules/custom/social_ai_indexing/tests/src/Kernel/LeakMatrixRagTest.php#testToolOutputHoldsOnlyVisibleInScopeText (ignore and honour)"
        status: pass
      - kind: evidence
        ref: ".planning/workstreams/v4/phases/22-document-importer-cited-group-answers/22-F3-RED.txt -> 22-F3-GREEN.txt (RED 9435782 before fix ee3de6f)"
        status: pass
    human_judgment: false
  - id: D2
    description: "KNOW-03 ordering edge: a hidden or out-of-scope top result takes no label; visible results are [R1], [R2] in rank order; the comments call continues the numbering; a present but unusable scope hint returns the no-results text"
    requirement: KNOW-03
    verification:
      - kind: kernel
        ref: "html/modules/custom/social_ai_indexing/tests/src/Kernel/LeakMatrixRagTest.php#testHiddenTopResultsNeverConsumeLabels, #testUnusableScopeReturnsNothing"
        status: pass
    human_judgment: false
  - id: D3
    description: "Class swap keeps id, function_name and contexts; the tool's query has no bypass-access option, isn't PROCESSING_NONE, and carries SearchQuerySubscriber's conditions; excerpts are plain, at most 1,500 characters, fence strings stripped from excerpts and titles; at most 12 sources per request"
    requirement: KNOW-04
    verification:
      - kind: kernel
        ref: "html/modules/custom/social_ai_indexing/tests/src/Kernel/RagQueryOptionsTest.php (3 tests)"
        status: pass
    human_judgment: false
  - id: D4
    description: "Stale index door: G-COM tightened to members-only and G-PUB deleted without reindexing never reach P-ANON or P-NON, in both stub modes; missing entities and orphan comments are skipped and take no label"
    requirement: KNOW-03
    verification:
      - kind: kernel
        ref: "html/modules/custom/social_ai_indexing/tests/src/Kernel/StaleIndexTest.php (3 tests)"
        status: pass
    human_judgment: false
  - id: D5
    description: "contextual_chunks on the vector server: one Qdrant point per chunk on the next fresh install and reindex; long imported documents retrieved by passage"
    requirement: KNOW-03
    human_judgment: true
    rationale: "Config only; needs a fresh DDEV reinstall and a full reindex with a Gemini key. 22-26 records the Qdrant point count against the tracker's item count (more points than items under chunks)"

duration: 27 min
completed: 2026-11-05
---

# Phase 22 Plan 12: F-3 Permission-Aware RAG Tool Summary

**The assistant's search tool no longer trusts the vector database. `ai_search:rag_search` now runs `PermissionAwareRagTool`, which loads every result's entity and checks `access('view')` for the person asking, then drops anything outside the Group the assistant is scoped to. Survivors are numbered [R1], [R2]… through the request-wide source registry, at most 12 per request, with plain-text excerpts capped at 1,500 characters and fenced as data. The leak was shown red first: with the vector filter failing open, the stock tool handed the LLM members-only text and other groups' pages. The vector server also moves to `contextual_chunks`.**

## Performance

- **Duration:** about 27 minutes (2026-11-05T01:28Z to 01:56Z)
- **Tasks:** 3 of 3
- **Files:** 5 created and 5 modified in code and tests, plus 4 evidence files
- **Test cost:** the three new classes are 10 tests and take about 50 s; the whole phase22 group for social_ai_indexing is 109 tests and takes about 5 minutes

## Accomplishments

- **RED (Task 1).** `LeakMatrixRagTest` builds the tool through `plugin.manager.ai.function_calls` the way the agent does, with the scope hint G in the assistant runner context, and runs it as each persona on both indexes.
- **GREEN (Task 2).**
  - `PermissionAwareRagTool` is swapped in by class only, so the agent's `tools`, `tool_settings` and `tool_usage_limits` still match.
  - For each result, in rank order, the tool loads the entity from `drupal_entity_id`, skips it if it's missing or an orphan comment, and checks `access('view')`. Then it checks the scope: the entity, or a comment's parent, must belong to the hinted group. Only then does the result get a label.
  - Excerpts go through a fence-safe pipeline before they're fenced, and titles do too.
  - The tool logs labels and counts only.
- **Task 3.** `embedding_strategy: contextual_chunks` replaces `average_pool`. Chunk size, overlap and the contextual percentage are unchanged.

## F-3 finding: visibility, scope, or both?

The CONTEXT correction asked this. **With the vector filter failing open, it was both:**

| Kind | Cells that leaked with the stock tool (stub `ignore`) |
|------|------|
| VISIBILITY (access denied) | G-MO to P-NON and P-ANON (ZQ7-TITLE, ZQ7-BODY, the fact), on social_posts and through G-MO-COMMENT's payload on social_comments; G-COM to P-ANON; S-MO to all four; H-MO to P-MEM and P-ANON |
| SCOPE (viewable, other group) | H-PUB to all four; H-MO to P-MEMH and P-NON (members of H) |

- **Honour mode passed with the stock tool.** Safeguard 1 alone holds. The leak appears exactly when the vector filter fails open.
- **The stub can't separate the two kinds on its own,** because it does no entity access check. The real `SearchApiAiSearchBackend` runs `checkEntityAccess()` on every match unless bypass is set (`:603-606`, `:691-711`). So on production, the visibility cells would mostly be caught there. What would still reach the LLM is the **scope** leak: another group's public page, and another group's members-only page for its members. The tool's own checks close both kinds, whatever backend option is set.

## Task Commits

1. **Task 1 RED:** `9435782` test(22-12): F-3 leak matrix on the RAG tool path (red). It touches only `LeakMatrixRagTest.php` and `22-F3-RED.txt`.
2. **Task 2 GREEN:** `ee3de6f` fix(22-12): F-3 permission-aware RAG tool (D-18 safeguard 2, D-19).
3. **Task 2 follow-up:** `1dc74a2` refactor(22-12): name the bypass-access option without its literal key (comment wording only, for the acceptance criterion).
4. **Task 3:** `733b9ff` feat(22-12): vector server embeds with contextual_chunks.

Five concurrent docs commits from other sessions landed in the range: `49a95da`, `aa3cb8f`, `add8d1c`, `d08f6b9` and `ded33ae`. They are not this plan's.

## TDD Gate Compliance

| Gate | Commit | Result |
|------|--------|--------|
| RED (`test(22-12)`) | `9435782` | `FAILURES! Tests: 2, Assertions: 70, Failures: 1` |
| GREEN (`fix(22-12)`, as the plan specifies) | `ee3de6f` | `OK (10 tests, 451 assertions)` |
| REFACTOR (`refactor(22-12)`) | `1dc74a2` | `RagQueryOptionsTest` still `OK (3 tests, 155 assertions)` |

- **RED classifier.** `gsd-tools check tdd-red-evidence .tdd-evidence/22-12-f3-red.json` gave **RED_EVIDENCE_OK (target_test_failed)**. The target was `Drupal.Tests.social_ai_indexing.Kernel.LeakMatrixRagTest#testToolOutputHoldsOnlyVisibleInScopeText with data set "vector filter fails open (safeguard 2 alone)"`, and the JUnit report is `.tdd-evidence/22-12-f3-red-junit.xml`.
- **Semantic assessment.** The target failed on its planned leak assertion, with 17 leak lines. The positive controls passed in the same run, so the stock tool did search and return content. There was no runner, load or missing-class fault. An earlier attempt hit a `ServiceNotFoundException` in ai's action deriver, a harness fault that I fixed before the recorded run (see Deviations 1).
- **Order check.** The plan's second automated check passed (VERIFY2_PASS): the RED commit is an earlier ancestor of the commit that created the tool.
- **GREEN uses `fix(`, not `feat(`.** The plan sets that prefix. `workflow.tdd_mode` is not armed in config.json.
- **Mutation checks.** I ran each mutation with the tool restored afterwards, and the tests caught all four:
  - no access check: caught by LeakMatrixRagTest (VISIBILITY and REGISTRY LEAK) and StaleIndexTest (STALE LEAK in both modes);
  - no scope check: caught by LeakMatrixRagTest (SCOPE LEAK);
  - no 12-source cap: caught by the budget test;
  - no fence stripping: caught by the excerpt test.

## Acceptance Criteria

| Criterion | Result |
|-----------|--------|
| 22-F3-RED.txt shows failing P-NON or P-ANON cells, and is committed | PASS: `FAILURES!`, with P-NON and P-ANON VISIBILITY and SCOPE lines |
| RED commit touches only the test file and the RED file | PASS: `git show --stat 9435782` lists 2 files |
| Tool file contains `access('view'` and no `search_api_bypass_access` | PASS: 3 and 0, after `1dc74a2` |
| `grep -c "'ai_search:rag_search'"` in the .module is at least 1 | PASS: 3 |
| All three classes pass in both stub modes where applicable | PASS: `OK (10 tests, 451 assertions)` |
| Task 3: `contextual_chunks` and no `average_pool`; chunk_size 384 kept | PASS: VERIFY3_PASS; the plugin id was read from `ContextualEmbeddingStrategy.php:14-18` (`id: 'contextual_chunks'`) |
| Plan verification: `--group phase22` on social_ai_indexing | PASS: `OK (109 tests, 2287 assertions)`. The runner exits 1 on deprecation notices only, as 22-09 recorded |

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 3 - Blocking] The function-call plugin manager couldn't build any tool in Kernel**
- **Found during:** Task 1, first RED run
- **Issue:** ai's `ActionPluginDeriver` instantiates every action plugin, and social_group's `SocialSendEmail` needs the `Drupal\social_email_broadcast\SocialEmailBroadcast` service, so `createInstance('ai_search:rag_search')` threw `ServiceNotFoundException`. That's a runner error, not RED.
- **Fix:** The test enables `social_email_broadcast`, which has no dependencies and is on every Open Social site. I fixed this before the recorded RED run.
- **Files modified:** `tests/src/Kernel/LeakMatrixRagTest.php`; the note was later moved into `RagToolTrait`
- **Commit:** `9435782`

**2. [Rule 2 - Missing critical] The comment door was vacuous in the stub**
- **Found during:** Task 1
- **Issue:** The stub stores `rendered_item` as content. For a group comment, that renders empty, because it renders as anonymous. So no comment text reached the tool, and the comment cells could never fail.
- **Fix:** `mirrorCommentPayloads()` sets each comment record's content to what ai_search really embeds for `social_comments`: `subject` + `rendered_item` as main content, plus `parent_post_title` + `parent_post_summary` as contextual content. I measured that payload as the parent's title, so G-MO-COMMENT carries `ZQ7-TITLE`. The comments positive control asserts `ZQ7-TITLE` on `social_comments` for members.
- **Separate finding:** the comment body itself is never indexed. I logged that in deferred-items.md.
- **Commit:** `9435782` (moved into `RagToolTrait` in `ee3de6f`)

**3. [Rule 3] Test-only stub and trait changes (not in files_modified)**
- `StubAiSearchBackend` now ranks by a state score map, honours the `limit` option, and records the query's bypass option and processing level. You can't observe `PROCESSING_NONE` from a `QUERY_PRE_EXECUTE` subscriber, because that level skips the event.
- `StubSearchTrait` gained `setStubScores()`, `lastStubQuery()` and `stubStore()`. The new `RagToolTrait` is shared by the three test classes.
- The whole phase22 group is still green, so the earlier tests are unaffected: they set no scores and no limit.
- **Commit:** `ee3de6f`

**4. [Rule 2 - Security, T-22-30] Fence stripping also covers titles, encoded fences and rebuilt fences**
- An imported page's title is attacker-controllable, so it gets the same stripping as excerpts.
- Fences are stripped before `strip_tags()`, so `<<<SOURCE_TEXT` can't make `strip_tags()` swallow the text after it. They're stripped again after entity decoding, so `&lt;&lt;&lt;SOURCE_TEXT` can't come back. Stripping repeats until the text is stable, so `<<<SOURCE_<<<SOURCE_TEXTTEXT` can't rebuild a fence.
- **Commit:** `ee3de6f`

**5. [Rule 2] The tool fails closed on an unusable scope by itself**
- A present but unusable runner-context hint returns the no-results text even if the subscriber's abort were bypassed. That covers a hint that isn't a positive integer, a missing group, or a group the asker can't view.
- The same text is used for a disallowed index, an aborted query and a search error, so the reply is byte-identical whatever the reason (door 4).
- **Commit:** `ee3de6f`

**6. Comment wording for an acceptance criterion**
- The GREEN commit's comments named `search_api_bypass_access` literally, and the criterion forbids that string in the file. `1dc74a2` rewords both comments. The code never set the option.

**Total deviations:** 5 auto-fixed (2 blocking, 3 missing-critical), plus 1 wording follow-up. **Impact:** the production design is the plan's. The extras are fail-closed hardening and test harness changes.

## Issues Encountered

- **The runner exits 1 when every test passes,** because of deprecation notices. This plan adds 16 to 25 "FunctionCallBase::__construct() without the AiDataTypeConverterPluginManager argument" notices, which come from the contrib `RagTool::create()`. I judged every run by its `OK (` line, as the orchestrator instructed.
- **I didn't reindex DDEV for Task 3.** The config reaches a site only on a fresh install, as CLAUDE.md requires. The 22-26 reinstall and reindex will need a real Gemini embeddings key for `gemini-embedding-001`; the free tier is fine locally with fictional data only. It should show more Qdrant points than tracked items. I made no `drush pmu`, site reinstall or standing-service changes. The load average was 3 to 9.

## Known Stubs

None. The stub backend is test-only (hidden test module), as in 22-09.

## Threat Flags

None. The tool's new surface is the threat register's own mitigations: T-22-28 (access and scope check), T-22-29 (query options), T-22-30 (fences and the cap) and T-22-31 (stale index). It logs no titles or text.

## Requirements Note

`requirements-completed` lists the plan's IDs, KNOW-03 and KNOW-04, as the template asks. I didn't mark them in REQUIREMENTS.md: both are shared with sibling plans that are still open, and `requirements.ready-ids` decides that.

## Next Phase Readiness

- **22-16** can read the registry (`social_ai_indexing.source_registry`) at `AgentFinishedExecutionEvent`, call `CitationRewriter::rewrite()`, and `reset()` it at the start of `runAsAgent()`. The tool's structured output carries the sources too.
- **22-22** (overview) can reuse `PermissionAwareRagTool::excerpt()` and `stripFences()` for its own excerpts.
- **22-26** runs the live check on a fresh install. It should confirm `contextual_chunks` (points greater than items) and the comment-payload gap in deferred-items.md.
- **22-32's** query-window embedding cache will cover this tool: its search still goes through search_api's `Query::execute()`, so `QUERY_PRE_EXECUTE` and `PROCESSING_RESULTS` both fire.

## Self-Check: PASSED

- All 9 created and 6 modified key files exist on disk.
- Commits 9435782, ee3de6f, 1dc74a2 and 733b9ff are ancestors of HEAD.
- The plan's verify checks passed: Task 1 (`FAILURES!` in RED, and RED committed), Task 2 (VERIFY2_PASS) and Task 3 (VERIFY3_PASS).
- `--group phase22` on social_ai_indexing gives `OK (109 tests, 2287 assertions)`.
