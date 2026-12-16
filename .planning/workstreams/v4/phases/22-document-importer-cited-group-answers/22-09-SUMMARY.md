---
phase: 22-document-importer-cited-group-answers
plan: 09
subsystem: ai-search-permissions
tags: [drupal, php, phpunit, search_api, qdrant, permissions, fail-closed, d-17, d-18, know-03, f-1, f-2]
status: complete

requires:
  - phase: 22-01
    provides: GroupAccessKernelTestBase, LeakFixtureTrait, IndexFixtureTrait, the access POLICY/SCOPE_HIDDEN record, scripts/run-phpunit.sh
provides:
  - "Test module social_ai_indexing_test (hidden: true, package Testing) with backend plugin social_ai_indexing_test_stub: modes honour / ignore / throw (state social_ai_indexing_test.backend_mode), items in key_value social_ai_indexing_test.stub_items, last condition group in state social_ai_indexing_test.last_conditions; static StubAiSearchBackend::conditionGroupToArray()"
  - "tests/src/Traits/StubSearchTrait: createStubSearchServer(), setStubMode(), lastStubConditions(), resetStubConditions(), indexAllItems(), runAsPersona(index, account, hint), resultIds(), itemId(entity), findConditions(group, field)"
  - "PermissionFilterService::applyPermissionFilters(QueryInterface, AccountInterface, ?int) now applies the AI-SPEC §4 step 3 matrix: field_content_visibility IN (public | public,community | +group for members of the scope group); a scope hint adds group_id = hint; a missing or unviewable scope group aborts (ABORT_SCOPE_UNAVAILABLE)"
  - "SearchQuerySubscriber: required fields group_id + field_content_visibility (REQUIRED_FIELDS), hint validation (present but not a positive integer aborts), catch (\\Throwable) aborts, every abort logs 'permission_abort index=@index reason=@reason'"
  - "permission_abort reason codes: missing_group_id, missing_field_content_visibility, invalid_scope_hint, scope_group_unavailable, filter_error"
  - "Processor content_visibility_metadata (ContentVisibilityMetadata, property parent_content_visibility, string)"
  - "Index field field_content_visibility on social_comments (search_api config + both identical ai_search copies, indexing_option attributes)"
  - "Kernel tests StubBackendTest, LeakMatrixPostsTest, LeakMatrixCommentsTest, FailClosedTest (@group phase22)"
affects: [22-10, 22-12, 22-16, 22-21, 22-22, 22-26]

actuals:
  tokens: 13757      # chars/4: 42,442 chars of new code/tests (9 files) + 12,586 chars of diff in modified src/config. The 4 evidence .txt files (21,549 chars) and .tdd-evidence records are not counted.
  tasks: 3
  commits: 20        # MEASURED: git rev-list --count 2cb3a76..HEAD before the docs commit. 6 are this plan's (f6d18bc, e4424bd, 939c1fe, cefbe29, b3e5bc7, 5b8ed1f); 14 are concurrent Phase 19/20/22-planning commits from other sessions. Reproduce this plan's share with: git rev-list --count -E --grep='\(22-09\)' 2cb3a76..HEAD
plan_head_before: 2cb3a767eb3ca26f37e4a6669d686e78dfef24a0
plan_head_after: 5b8ed1fc40786f38463c647d7aaba96646fd5b0f

tech-stack:
  added: []
  patterns:
    - "Stub search backend that mirrors QdrantProvider's filter translation (including the silent drop of conditions on fields the index lacks), so Kernel leak tests run the real query lifecycle with no Qdrant, Solr or Gemini"
    - "Safeguard 1 tested alone: the stub does no entity access check, so a leak test sees exactly what the vector DB filter lets through"
    - "Server decides, client hints: the scope hint only narrows (group_id = hint); membership and the visibility list are computed on the server; an unusable hint aborts"
    - "Fail closed with a reason code: abort + one permission_abort log record (index id + reason code only, never exception text)"

key-files:
  created:
    - html/modules/custom/social_ai_indexing/tests/modules/social_ai_indexing_test/social_ai_indexing_test.info.yml
    - html/modules/custom/social_ai_indexing/tests/modules/social_ai_indexing_test/src/Plugin/search_api/backend/StubAiSearchBackend.php
    - html/modules/custom/social_ai_indexing/tests/src/Traits/StubSearchTrait.php
    - html/modules/custom/social_ai_indexing/tests/src/Kernel/StubBackendTest.php
    - html/modules/custom/social_ai_indexing/tests/src/Kernel/LeakMatrixPostsTest.php
    - html/modules/custom/social_ai_indexing/tests/src/Kernel/LeakMatrixCommentsTest.php
    - html/modules/custom/social_ai_indexing/tests/src/Kernel/FailClosedTest.php
    - html/modules/custom/social_ai_indexing/src/Plugin/search_api/processor/ContentVisibilityMetadata.php
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/22-F1-RED.txt
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/22-F1-GREEN.txt
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/22-F2-RED.txt
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/22-F2-GREEN.txt
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/.tdd-evidence/22-09-f1-red.json
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/.tdd-evidence/22-09-f1-red-junit.xml
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/.tdd-evidence/22-09-f2-red.json
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/.tdd-evidence/22-09-f2-red-junit.xml
  modified:
    - html/modules/custom/social_ai_indexing/src/Service/PermissionFilterService.php
    - html/modules/custom/social_ai_indexing/src/EventSubscriber/SearchQuerySubscriber.php
    - html/modules/custom/localnodes_platform/config/install/search_api.index.social_comments.yml
    - html/modules/custom/localnodes_platform/config/install/ai_search.index.social_comments.yml
    - html/modules/custom/social_ai_indexing/config/optional/ai_search.index.social_comments.yml

key-decisions:
  - "22-09: A scope hint that is present but unusable aborts with zero results: non-numeric, zero or negative (subscriber, reason invalid_scope_hint), or a group that doesn't exist or that the asker can't view, such as a secret group (service, reason scope_group_unavailable). NULL and '' count as absent, on both the query option and the runner context path."
  - "22-09: With no hint (site-wide), nobody gets 'group' (members-only) content, members included. Inside a group's assistant, members of that group do."
  - "22-09: Every AI search query gets field_content_visibility IN (...) with operator IN, anonymous included (previously '= public')."
  - "22-09: permission_abort is logged on the social_ai_indexing channel as warning 'permission_abort index=@index reason=@reason'. The exception message is never logged, because it can carry content (T-22-24). The logger is \\Drupal::logger because 22-10 owns social_ai_indexing.services.yml this wave."
  - "22-09: A comment takes its post's field_content_visibility. An entity with no such field gets no value, so every visibility condition excludes it. That includes comments on Open Social Post entities, which use field_visibility; their 0/2 values are both labelled Community and weren't mapped. Those comments drop out of AI search (fail closed)."
  - "22-09: Following the 22-01 harness, H-MO for P-MEMH and P-NON is scope-hidden, not access-denied, and is asserted at the query layer through the group-G hint. The plan's task text called it a hard access denial."

patterns-established:
  - "Leak tests use StubSearchTrait::runAsPersona() with the stub in honour mode, and assert exact result sets plus the recorded conditions (lastStubConditions/findConditions)"
  - "To take a field off social_posts for a fail-closed test, remove it in memory after indexing (Index::setFields), never on save: Open Social's locked social_*_query_alter processors re-add field_content_visibility on every save"

requirements-completed: [KNOW-03]   # this plan's share; REQUIREMENTS.md not marked (shared ID, sibling plans open; requirements.ready-ids reports blocked)

coverage:
  - id: D1
    description: "Stub AI search backend (honour / ignore / throw) mirroring QdrantProvider filter translation, including the silent drop of conditions on non-indexed fields; records the last condition group"
    requirement: KNOW-03
    verification:
      - kind: kernel
        ref: "html/modules/custom/social_ai_indexing/tests/src/Kernel/StubBackendTest.php#testModes"
        status: pass
    human_judgment: false
  - id: D2
    description: "F-1 closed: server-side membership and the visibility matrix on social_posts. Adjacency edge (P-MEMH in G gets only G content), non-member edge (community but never members-only), anonymous edge (public only), forged and unusable hints abort, site-wide gets no members-only content"
    requirement: KNOW-03
    verification:
      - kind: kernel
        ref: "html/modules/custom/social_ai_indexing/tests/src/Kernel/LeakMatrixPostsTest.php (13 cells)"
        status: pass
      - kind: evidence
        ref: ".planning/workstreams/v4/phases/22-document-importer-cited-group-answers/22-F1-RED.txt -> 22-F1-GREEN.txt (RED e4424bd before fix 939c1fe)"
        status: pass
    human_judgment: false
  - id: D3
    description: "F-2 closed: comments carry their parent post's visibility on social_comments, so the comment on G-MO is hidden from P-NON and P-ANON and visible to members"
    requirement: KNOW-03
    verification:
      - kind: kernel
        ref: "html/modules/custom/social_ai_indexing/tests/src/Kernel/LeakMatrixCommentsTest.php (6 cells)"
        status: pass
      - kind: evidence
        ref: ".planning/workstreams/v4/phases/22-document-importer-cited-group-answers/22-F2-RED.txt -> 22-F2-GREEN.txt (RED cefbe29 before fix b3e5bc7)"
        status: pass
    human_judgment: false
  - id: D4
    description: "Fail closed: a missing group_id, a missing field_content_visibility, and a filter throwing \\Exception or \\Error each abort with zero results and one permission_abort record carrying the reason code and no fixture canary"
    requirement: KNOW-03
    verification:
      - kind: kernel
        ref: "html/modules/custom/social_ai_indexing/tests/src/Kernel/FailClosedTest.php (4 tests)"
        status: pass
    human_judgment: false
  - id: D5
    description: "The shipped config reaches a site only on a fresh install. Live DDEV/Qdrant behaviour (comment payloads carrying field_content_visibility, real QdrantProvider filtering) is not exercised here"
    requirement: KNOW-03
    human_judgment: true
    rationale: "Needs a fresh DDEV reinstall and reindex; 22-26 does the live D-20 check"

duration: 35 min
completed: 2026-11-04
---

# Phase 22 Plan 09: F-1 and F-2 Permission Fixes (red, then green) Summary

**The server now decides who sees what in AI search. The browser's group_id only narrows the search to one group. Every query on social_posts and social_comments carries a group condition (when scoped) and a visibility condition. Comments inherit their post's visibility, and any missing field, unusable hint or filter failure aborts the search with nothing returned. A stub backend that mirrors Qdrant's filter translation proved the leaks before each fix.**

## Performance

- **Duration:** ~35 min (2026-11-04T20:28Z to 21:03Z)
- **Tasks:** 3 of 3
- **Files:** 16 created, 5 modified
- **Test cost:** the phase22 group for social_ai_indexing is 91 tests and runs in about 2 to 6 minutes, depending on load

## Accomplishments

- **The stub backend (Task 1).** `social_ai_indexing_test_stub` copies QdrantProvider's handling of conditions:
  - `=`, `IN`, `<>`, `!=` and `NOT IN`;
  - AND maps to must and must_not, OR maps to should;
  - nested groups that come out empty are dropped;
  - multi-value fields match if any value matches;
  - a condition on a field the index lacks is silently dropped. That's the F-2 mechanism.

  `ignore` mode fails open and `throw` mode throws. A mutation check showed StubBackendTest catches the field-drop rule: making missing fields filter fails the test.
- **F-1 (Task 2).** `applyPermissionFilters()` now follows the AI-SPEC §4 step 3 matrix. Membership comes from `group.membership_loader` on the server. A forged or secret scope group aborts. `SearchQuerySubscriber` aborts on `abc`, `0` and similar hints instead of falling back to a site-wide search.
- **F-2 (Task 3):**
  - the new `content_visibility_metadata` processor and the `social_comments` field give each comment its post's visibility;
  - the subscriber now refuses to run without `group_id` and `field_content_visibility`;
  - `catch (\Throwable)` aborts the search;
  - every abort writes one `permission_abort` log line with the index id and a reason code only.

## Task Commits

1. **Task 1: stub backend.** `f6d18bc` (test)
2. **Task 2: F-1.** RED `e4424bd` (test and 22-F1-RED.txt only), then GREEN `939c1fe` (fix and 22-F1-GREEN.txt)
3. **Task 3: F-2.** RED `cefbe29` (tests and 22-F2-RED.txt only), then GREEN `b3e5bc7` (fix, config, 22-F2-GREEN.txt and the `\Error` test case)
4. **Coding-standard cleanup.** `5b8ed1f` (refactor)

## RED/GREEN Evidence (D-01)

| Fix | RED commit | RED shows | GREEN commit | GREEN |
|-----|-----------|-----------|--------------|-------|
| F-1 | e4424bd | `LEAK: P-NON (hint G) received G-MO`; `LEAK: P-ANON (hint G) received H-PUB`; `LEAK: P-NON (hint S) received S-MO`; hints 999999, abc and 0 not aborted; no visibility condition on scoped logged-in queries (13 cells, 10 fail) | 939c1fe | OK (13 tests, 544 assertions) |
| F-2 | cefbe29 | `LEAK: P-NON/P-ANON (hint G and no hint) received G-MO-COMMENT`; FailClosedTest: `Fail-open: the query returned content` for missing group_id, missing field_content_visibility and a throwing filter (9 tests, 9 fail) | b3e5bc7 | OK (91 tests, whole phase22 group) |

- **Classifier.** `gsd-tools check tdd-red-evidence` on each RED's JUnit report gave **RED_EVIDENCE_OK (target_test_failed)**:
  - F-1 target: `LeakMatrixPostsTest#testScopedVisibility with data set "P-NON in G"`
  - F-2 target: `LeakMatrixCommentsTest#testCommentVisibility with data set "P-NON in G"`
  - records are in `.tdd-evidence/22-09-f{1,2}-red.json`
- **Semantic assessment.** Both REDs failed on the leak or fail-open assertion itself. There were no runner, load or missing-class errors.
- **Order check.** The plan's git-order check passes for both fixes: each RED commit is an earlier ancestor of the commit that changed the fixed file.

**Leaks the RED tests found (CONTEXT asked whether F-1 was scope or visibility; it was both):**
- **Visibility:** a logged-in user with a hint got only `group_id = G`, so P-NON received members-only G-MO.
- **Scope:** an anonymous user's hint was ignored, so P-ANON received group H's public page.
- **Forged scope:** a secret group as the hint returned that group's members-only page.

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 3 - Blocking] Field removal in the fail-closed test fixture**
- **Found during:** Task 3 RED
- **Issue:** Removing `field_content_visibility` from a saved copy of the social_posts config didn't work. Open Social's locked `social_node_query_alter` and `social_group_query_alter` processors re-add that field on every index save (`SocialSearchSearchApiProcessorTrait::preIndexSave()`), and the first RED run failed that fixture assertion instead of the leak.
- **Fix:** FailClosedTest now removes the field in memory after indexing, with `Index::setFields()`, on the same index object the query uses. The fix was made before the RED commit. The committed 22-F2-RED.txt comes from the corrected run and notes this.
- **Files modified:** tests/src/Kernel/FailClosedTest.php
- **Commit:** cefbe29

**2. [Rule 2 - Missing critical] `\Error` case for the fail-closed catch**
- **Found during:** Task 3 GREEN
- **Issue:** The plan's throwing filter tested `\RuntimeException` only. A `\TypeError` escaped the old `catch (\Exception)`.
- **Fix:** Added `testThrowingErrorAborts` (`\TypeError`) with the fix commit. It isn't in RED: before the fix it would have errored, not failed on an assertion.
- **Files modified:** tests/src/Kernel/FailClosedTest.php
- **Commit:** b3e5bc7

**3. [Rule 2] Shared helper trait not listed in the plan**
- **Issue:** Four test classes needed the same setup: stub server, mode, persona queries and condition lookup.
- **Fix:** Added `tests/src/Traits/StubSearchTrait.php`. Later plans (22-12, 22-16 and 22-22) can reuse it.
- **Commit:** f6d18bc

**4. [Clarification] H-MO cells follow the 22-01 harness**
- The task text called H-MO a hard access denial. H-MO is asserted as scope-hidden at the query layer, through hint G, per the orchestrator's correction and 22-TEST-HARNESS.md.

**5. Commit prefix**
- GREEN commits use `fix(22-09):` as the plan specifies. `workflow.tdd_mode` isn't set, so the `feat(` gate pattern doesn't apply.

**Total deviations:** 3 auto-fixed (1 blocking, 2 missing-critical), plus 2 clarifications. **Impact:** only the test fixtures changed. The production fix is the plan's.

## Issues Encountered

- **The runner exits 1 when every test passes.** The Symfony deprecation helper reports notices from a contrib field-type plugin ("translatable string as a category") and group's deprecated `GroupMembershipLoader`. 22-01's tests show the same notices, and they don't come from this plan. The plan's verify steps treat a non-zero exit as failure, so read the `OK (` line instead. Both GREEN files say so in their headers. Logged to deferred-items.md.
- **DDEV restarted during one full-group run.** Another session restarted the stack, and 4 tests failed with `getaddrinfo for db failed`. After the db was healthy again, a rerun was green: 91 tests, 1545 assertions.

## Known Stubs

None. The test-only stub backend is intentional: it lives in a hidden test module and never ships.

## Threat Flags

None. The new surface is the threat register's own mitigations (T-22-21 to T-22-24). `permission_abort` logs only the index id and a reason code, and FailClosedTest checks every log record for fixture canaries.

## Next Phase Readiness

- **22-10** (services.yml owner this wave) can inject the logger into `SearchQuerySubscriber` instead of `\Drupal::logger`.
- **22-12, 22-16 and 22-22** can use the stub backend (`social_ai_indexing_test_stub`) and `StubSearchTrait` for safeguard 2 (mode `ignore`) and combined (mode `honour`) tests.
- **Until a fresh install,** the running DDEV site's `social_comments` index lacks `field_content_visibility`, so comment AI searches there now return nothing. That's the intended fail-closed state (AI-SPEC pitfall 3). 22-26 reinstalls DDEV before the live check.
- **KNOW-03 is shared with open sibling plans,** so it isn't marked complete. `requirements.ready-ids` reports it blocked.

## Self-Check: PASSED

- All 21 key files exist on disk.
- Commits f6d18bc, e4424bd, 939c1fe, cefbe29, b3e5bc7 and 5b8ed1f are ancestors of HEAD.
- Plan verify for Task 2 (VERIFY2_PASS) and Task 3 (VERIFY_T3_PASS) passed.
- Acceptance criteria:
  - `abort(` in PermissionFilterService: 1
  - `field_content_visibility` in search_api.index.social_comments.yml: 1
  - `catch (\Throwable` in SearchQuerySubscriber: 1
  - the old log-and-continue message: 0
  - the two ai_search copies are identical
  - RED commits touch no module `src/`
- The phase22 group for social_ai_indexing is OK (91 tests).
