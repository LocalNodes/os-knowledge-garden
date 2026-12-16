---
phase: 22-document-importer-cited-group-answers
plan: 32
subsystem: ai-cost-safety
tags: [drupal, php, phpunit, cache, flood, search_api, drupal-ai, robots, d-27, know-01, know-03]
status: complete

requires:
  - phase: 22-19
    provides: "social_ai_indexing.services.yml held in Wave 7 by this plan"
  - phase: 22-22
    provides: "Overview retrieval through search_api queries (the path the embedding cache gates on)"
provides:
  - "Cache bin service cache.ai_embeddings (bin ai_embeddings)"
  - "EmbeddingCacheSubscriber: query-side embedding cache over PreGenerateResponseEvent (forced output) and PostGenerateResponseEvent (store), gated on search_api QUERY_PRE_EXECUTE/PROCESSING_RESULTS for the search_api_ai_search backend, off between INDEXING_ITEMS and ITEMS_INDEXED, reset on kernel terminate"
  - "EmbeddingCacheSubscriber::normalise() (NFC, whitespace collapsed, trimmed, case kept), constants MAX_CHARS 1000, TTL 604800, HIT_METADATA"
  - "NoIndexHeaderSubscriber: X-Robots-Tag 'noindex, nofollow' on /search, /search/*, /api/ai/* (main requests, RESPONSE priority 200)"
  - "ChatbotGuardSubscriber: ai_chatbot.api POST, REQUEST priority 25; 413 over max_message_chars, 429 + Retry-After over user_limit / anonymous_limit / ip_limit; flood events social_ai_indexing.chatbot_user, .chatbot_anonymous, .chatbot_ip; DEFAULTS fallback"
  - "Config social_ai_indexing.chatbot_limits (2000, 60, 200, 120, 3600) + its own schema file"
  - "Log records 'chatbot_message_too_long limit=@limit' and 'chatbot_rate_limited limit=@limit'"
  - "Tests: Kernel EmbeddingCacheTest (11), NoIndexHeaderTest (3), ChatbotGuardTest (9)"
affects: [22-33, 22-26]

actuals:
  tokens: 14000    # chars/4 over the added lines under html/ in this plan's 7 commits (55,832 chars)
  tasks: 3
  commits: 7       # MEASURED: git rev-list --count 145ec52..HEAD before this docs commit; all 7 are this plan's
plan_head_before: 145ec520ffe5339dc3889492839e554ca9acab66
plan_head_after: 6c2fa6c5d7e74049d3c475154e1cc0cd1ef5f949

tech-stack:
  added: []
  patterns:
    - "Request-scoped gate on a shared subscriber: search_api events bound a query context, indexing events close the cache, kernel terminate resets"
    - "Cache key computed on the pre event and carried to the post event by request thread id, so only calls found eligible before the provider ran are stored"
    - "Kernel tests read a custom bin through cache_factory (MemoryBackendFactory keeps one backend per bin), so RED reads an empty bin instead of erroring on a missing service"
    - "Registration assertions inside the test helper (container->has(service)), so RED fails on assertions, not ServiceNotFoundException"
    - "22-31 patterns reused: DatabaseBackend flood in Kernel tests, client IP passed explicitly, DEFAULTS when the config object is missing"

key-files:
  created:
    - html/modules/custom/social_ai_indexing/src/EventSubscriber/EmbeddingCacheSubscriber.php
    - html/modules/custom/social_ai_indexing/src/EventSubscriber/NoIndexHeaderSubscriber.php
    - html/modules/custom/social_ai_indexing/src/EventSubscriber/ChatbotGuardSubscriber.php
    - html/modules/custom/social_ai_indexing/config/install/social_ai_indexing.chatbot_limits.yml
    - html/modules/custom/social_ai_indexing/config/schema/social_ai_indexing.chatbot_limits.schema.yml
    - html/modules/custom/social_ai_indexing/tests/src/Kernel/EmbeddingCacheTest.php
    - html/modules/custom/social_ai_indexing/tests/src/Kernel/NoIndexHeaderTest.php
    - html/modules/custom/social_ai_indexing/tests/src/Kernel/ChatbotGuardTest.php
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/.tdd-evidence/22-32-t1-red.json
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/.tdd-evidence/22-32-t1-red-junit.xml
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/.tdd-evidence/22-32-t2-red.json
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/.tdd-evidence/22-32-t2-red-junit.xml
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/.tdd-evidence/22-32-t3-red.json
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/.tdd-evidence/22-32-t3-red-junit.xml
  modified:
    - html/modules/custom/social_ai_indexing/social_ai_indexing.services.yml

key-decisions:
  - "22-32: The embedding cache's query context opens only for an index whose server backend is search_api_ai_search (not by index id), and only when the query isn't already aborted: its QUERY_PRE_EXECUTE listener runs at -1000, after SearchQuerySubscriber's fail-closed abort at 100, so an aborted query (which never reaches PROCESSING_RESULTS) opens no context."
  - "22-32: The cache id is computed on the pre event and carried to the post event by request thread id. A real call stores only if the pre event found it eligible, and a later subscriber's input change can't move the entry to another key."
  - "22-32: The chatbot's 413 copy formats the limit with number_format() ('2,000'), matching the UI-SPEC copy row and the must-have."
  - "22-32: ChatbotGuardSubscriber falls back to DEFAULTS (2000, 60, 200, 120, 3600) when social_ai_indexing.chatbot_limits is missing or a value isn't a positive integer, the 22-31 pattern: existing instances never get the new config object on redeploy."
  - "22-32: Chatbot flood checks the member-or-anonymous event before the IP event; the log names whichever trips first."

requirements-completed: []   # KNOW-01 and KNOW-03 are shared with 22-33, still open

coverage:
  - id: D1
    description: "Repeated query text (same provider and model) is one real provider call; whitespace normalised, case kept; model and provider in the key"
    requirement: KNOW-03
    verification: "EmbeddingCacheTest::testRepeatedQueryIsOneCall, ::testModelAndProviderAreSeparateEntries"
  - id: D2
    description: "No cache read or write outside a query context, for other backends, or during indexing (members-only chunk never stored); terminate resets"
    requirement: KNOW-03
    verification: "EmbeddingCacheTest::testOutsideQueryContextIsNotCached, ::testOtherBackendDoesNotOpenContext, ::testIndexingIsNeverCached, ::testTerminateResetsContext; mutation check (indexing gate removed: testIndexingIsNeverCached fails)"
  - id: D3
    description: "Over 1,000 characters and chat calls never cached; a higher-priority forced output is left alone; stored item is the vector only, 7-day expiry, no tags"
    requirement: KNOW-03
    verification: "EmbeddingCacheTest::testLongInputAndChatAreNotCached, ::testForcedOutputIsLeftAlone, ::testStoredItem"
  - id: D4
    description: "RelatedContentService's query text hits the cache across a node_list invalidation; a changed body is a new call (D-27c)"
    requirement: KNOW-01
    verification: "EmbeddingCacheTest::testRelatedContentTextHitsCache"
  - id: D5
    description: "X-Robots-Tag noindex, nofollow on /search and /api/ai only, main requests, never doubled"
    requirement: KNOW-03
    verification: "NoIndexHeaderTest (3); DDEV curl on /search/all/garden and /api/ai/overview (header present), /user/login (absent)"
  - id: D6
    description: "Chatbot: 413 over 2,000 characters; 429 + Retry-After over the member, shared anonymous and IP limits; one event per passing message; refused messages register nothing; other routes and GET untouched; logs carry codes only; defaults without config; shipped config + schema"
    requirement: KNOW-03
    verification: "ChatbotGuardTest (9); mutation check (mb_strlen to strlen: testLengthLimit fails)"
---

# Phase 22 Plan 32: Embedding cache, noindex header and chatbot caps Summary

**Repeated search, assistant-tool, overview and related-content queries now reuse a cached query embedding instead of paying Gemini again, and index-time chunk embeddings are never cached. Search pages and AI endpoints tell crawlers noindex, nofollow. The chatbot refuses messages over 2,000 characters and caps each member at 60 messages an hour, all anonymous visitors together at 200, and each IP at 120.**

## Performance

- **Tasks:** 3 of 3
- **Commits:** 7, all this plan's (three RED, three GREEN and one Task 1 follow-up)
- **Started:** 2026-11-05, about 17:05Z; tasks finished 17:22Z
- **Files:** 14 created (6 of them TDD evidence), 1 modified

## Accomplishments

- **Embedding cache (D-27b).**
  - `cache.ai_embeddings` is its own bin. `EmbeddingCacheSubscriber` serves a hit on `PreGenerateResponseEvent` (priority 100) with `setForcedOutputObject(new EmbeddingsOutput($normalized, [], ['social_ai_indexing_cache' => 'hit']))`. ProviderProxy then returns it without calling the provider, and no post event fires.
  - A real call's `getNormalized()` array is stored, unchanged, from `PostGenerateResponseEvent`. The key is `emb:‹provider›:‹model›:‹sha256›` of the text after NFC, whitespace collapsing and trimming. Case is kept. Entries expire after 604800 seconds and carry no tags.
  - **Query side only (W-2).** The cache acts only while query depth > 0 and indexing depth = 0:
    - query depth +1 on `QUERY_PRE_EXECUTE` for an index on the `search_api_ai_search` backend whose query isn't aborted, −1 on `PROCESSING_RESULTS`, never below 0;
    - indexing depth +1 on `INDEXING_ITEMS`, −1 on `ITEMS_INDEXED`;
    - both reset on `KernelEvents::TERMINATE`.
  - Inputs over 1,000 characters, image embeddings, non-embeddings operations, and calls another listener already forced are skipped.
- **RelatedContentBlock (D-27c).** Unchanged, as planned. Its query text (label + body, cut to 500 bytes) goes through the same search_api query path, so after any node save a render-cache miss costs Qdrant and Solr only, until the node's own title or body changes.
- **Noindex (D-27d).** `NoIndexHeaderSubscriber` sets `X-Robots-Tag: noindex, nofollow` on `/search`, `/search/*` and `/api/ai/*` main-request responses at RESPONSE priority 200. That's above dynamic_page_cache, and the page cache middleware stores after every subscriber, so cached copies carry it.
- **Chatbot caps (D-27; Tom, 2026-11-05).** `ChatbotGuardSubscriber` runs on REQUEST priority 25, after routing (32) and the access check (30), for `ai_chatbot.api` POST only. It reads the latest `role: user` text the way DeepChatApi does.
  - Over `max_message_chars`, measured with `mb_strlen`: 413 `{"error": "That message is too long. Keep it under 2,000 characters."}`.
  - Over the member limit (`uid:‹uid›`), the shared anonymous bucket (`anonymous`) or the IP limit (client IP): 429 `{"error": "You've sent a lot of messages in a short time. Wait a little while, then ask again."}` with `Retry-After: ‹window›`.
  - A passing message registers one member-or-anonymous event and one IP event. A refused one registers nothing. Invalid JSON or a body with no user message is left to DeepChatApi's own 400/422.
  - The config `social_ai_indexing.chatbot_limits` ships in config/install with its own schema file. Built-in DEFAULTS apply when it's missing.

## Task Commits

1. **Task 1 RED:** `54ab1d8` test: EmbeddingCacheTest. 9 of 11 fail on assertions, and the classifier returned RED_EVIDENCE_OK.
2. **Task 1 GREEN:** `821d140` feat: the subscriber and bin in services.yml. The test also installs `ai_mock_provider_result`, which the echo provider's chat call needs.
3. **Task 2 RED:** `f6048e8` test: NoIndexHeaderTest. 3 of 3 fail, RED_EVIDENCE_OK.
4. **Task 2 GREEN:** `98fa11c` feat: NoIndexHeaderSubscriber.
5. **Task 3 RED:** `cbbfb03` test: ChatbotGuardTest. 9 of 9 fail, RED_EVIDENCE_OK.
6. **Task 3 GREEN:** `a46638b` feat: ChatbotGuardSubscriber, config, schema.
7. **Task 1 follow-up:** `6c2fa6c` fix: caps the embedding cache's pending-key list at 64 entries.

## TDD Gate Compliance

- **Task 1 RED** (`.tdd-evidence/22-32-t1-red.json`): RED_EVIDENCE_OK, with 9 of 11 failing on assertions.
  - Real-call counts were one higher wherever a hit is required, the bin was empty where an entry must be stored, and the bin service was missing.
  - The two passing tests are negative cases that hold before GREEN: another backend opens no context, and a forced output is left alone.
  - The first RED run had 8 errors: `\Drupal::cache('ai_embeddings')` throws on a missing service. The test reads the bin through `cache_factory` instead, and the recorded run is the second.
- **Task 2 RED** (`.tdd-evidence/22-32-t2-red.json`): RED_EVIDENCE_OK, with 3 of 3 failing on the registration assertion.
- **Task 3 RED** (`.tdd-evidence/22-32-t3-red.json`): RED_EVIDENCE_OK, with 9 of 9 failing: 8 on the registration assertion, and testShippedConfig on the missing config file.
- **GREEN:** all three classes pass (see below).
- **Mutation checks**, each reverted at once with `git checkout --`:
  - Removing the indexing gate makes testIndexingIsNeverCached fail.
  - `mb_strlen` changed to `strlen` makes testLengthLimit fail on the multibyte line.

## Test Results

- `bash scripts/run-phpunit.sh --filter EmbeddingCacheTest html/modules/custom/social_ai_indexing` gives `OK (11 tests, 373 assertions)`.
- `--filter NoIndexHeaderTest` gives `OK (3 tests, 121 assertions)`.
- `--filter ChatbotGuardTest` gives `OK (9 tests, 370 assertions)`.
- **Phase 22 group after Task 1** (`--group phase22 html/modules/custom/social_ai_indexing`, sidecar, Functional excluded): `OK (167 tests, 5241 assertions)`. Every existing AI Kernel test passes with the new PreGenerateResponseEvent subscriber.
- **Plan verification, the three-class filter** `'EmbeddingCacheTest|NoIndexHeaderTest|ChatbotGuardTest'`, on the final code: `OK (23 tests, 864 assertions)`.
- **Phase 22 group, final:** `OK (179 tests, 5732 assertions)`, which is 167 + 3 + 9. The run began before the pending-cap commit `6c2fa6c`, and the three-class filter above covers that change.
- **22-21's chat tests:** Functional `CitedLinksResolveTest|OverviewCacheLeakTest` gives `OK (2 tests, 108 assertions)`, and Unit `CitedAnswerTest` gives `OK (9 tests, 21 assertions)`. LogHygieneTest and AgentLeakMatrixTest run inside the phase22 group.
- **DDEV:**
  - After `ddev mutagen sync && ddev drush cr`, `curl -skI https://fresh3.ddev.site/search/all/garden` sends `x-robots-tag: noindex, nofollow`.
  - So does the anonymous 403 from `/api/ai/overview`.
  - `/user/login` sends no X-Robots-Tag.
  - `cache.ai_embeddings` resolves to `DatabaseBackend` and the guard service exists.
- **Dev-site convenience:** created `social_ai_indexing.chatbot_limits` from the shipped YAML with `drush php:eval` (it was missing because the module was already enabled), then ran `drush cr`. This is non-destructive, and there are no entrypoint changes. No chatbot or overview question was sent to the dev site.

## Self-Check: PASSED

All 8 source and test files exist. All plan commits are ancestors of HEAD. The plan's grep verifies pass (INDEXING_ITEMS, QUERY_PRE_EXECUTE, cache.ai_embeddings, chatbot_rate_limited, ai_chatbot.api, max_message_chars: 2000, setForcedOutputObject). The commit count comes from the ledger.

## Size Note

A 3072-dimension Gemini vector serialises to roughly 70 KB per entry. Drupal's database cache garbage collection drops expired rows on cron and caps each bin at 5000 rows by default (`database_cache_max_rows`), so the worst case is about 350 MB in `cache_ai_embeddings` before the row cap trims it. New entries come only from distinct query texts of 1,000 characters or less, bounded by search volume and the overview flood limit (22-31).

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 3 - Blocking, test] The echo provider's chat call needs the ai_mock_provider_result entity table**
- **Found during:** Task 1 GREEN. testLongInputAndChatAreNotCached errored with "Table … ai_mock_provider_result doesn't exist".
- **Fix:** EmbeddingCacheTest::setUp() runs `installEntitySchema('ai_mock_provider_result')`.
- **Commit:** `821d140`

**2. [Rule 2 - Correctness] The query context opens only for a query that isn't aborted**
- **Issue:** the plan says depth +1 on QUERY_PRE_EXECUTE. But SearchQuerySubscriber aborts fail-closed queries on that same event, and an aborted query never reaches PROCESSING_RESULTS, so the context would stay open until terminate.
- **Fix:** the listener runs at priority −1000 and skips a query that `wasAborted()`. Terminate still resets everything as the backstop.
- **Commit:** `821d140`

**3. [Rule 2 - Correctness] The cache key travels from the pre event to the post event**
- **Change:** the subscriber stores the cid it computed on the pre event, keyed by request thread id, and the post event stores under that cid only. It doesn't recompute the cid from the post event.
- **Why:** ProviderProxy passes the pre event's possibly-modified input to the post event. With this change, only calls found eligible before the provider ran are stored, and the stored key always matches what the next pre event looks up.
- **Bound:** when a lower-priority listener forces an output, no post event fires and the pending entry stays behind until terminate. A long-lived process with no kernel terminate (drush, queue workers) could keep adding them, so the pending list is cleared once it holds 64 entries. That cap came in a follow-up commit, `6c2fa6c`.
- **Commits:** `821d140` and `6c2fa6c`

**4. [Rule 3 - Testability] The chatbot guard reads the route from the event's request**
- **Change:** the guard reads `_route` from `$event->getRequest()->attributes`, not `current_route_match`, and passes the client IP to flood explicitly.
- **Why:** this follows 22-31. Synthetic Kernel requests aren't the request stack's current request. In production the result is the same.
- **Commit:** `a46638b`

**Total deviations:** 1 test fix, 2 correctness tightenings and 1 testability choice. **Impact:** every must-have holds as written.

## Threat Flags

| Flag | File | Description |
|------|------|-------------|
| threat_flag: ip-spoofing | html/sites/default/settings.php | As in 22-31: `reverse_proxy_addresses` trusts every address, so the chatbot's per-IP leg is advisory (T-22-98). The member limit and the shared anonymous bucket are binding. The anonymous bucket is site-wide, so one bot can use up all visitors' 200 messages an hour. That's by design (it bounds spend), but legitimate visitors then get 429 until the window passes. Flagged for Tom. |
| threat_flag: timing | html/modules/custom/social_ai_indexing/src/EventSubscriber/EmbeddingCacheSubscriber.php | Accepted residual risk (T-22-93): a fast response can show that someone recently searched the same text. It reveals no content, and index-time chunks are never cached. |

## Known Stubs

None.

## Notes for the Orchestrator and Tom

- **No live 413/429 check on DDEV.** `/api/deepchat` requires a session CSRF token. A refused message never reaches the controller or a provider, so the Kernel tests drive the subscriber directly, and testRunsAfterAccessCheck asserts the priority (25: after router 32 and access 30). A live check belongs with 22-26.
- **Existing instances (Cascadia):** `social_ai_indexing.chatbot_limits` won't be created on redeploy (updatedb + cr only), so the built-in DEFAULTS, which equal the shipped values, apply. The `cache_ai_embeddings` table is created on first use. Nothing needs Tom's OK for this plan.
- **Kernel tests on the stub backend never see the cache.** The gate is the `search_api_ai_search` backend id. OverviewCostTest, OverviewLeakTest and the other stub-backend Kernel tests run retrieval on `social_ai_indexing_test_stub`, so the query context never opens there, and EmbeddingCacheTest mocks the backend id instead. A future test that needs the cache live on the stub would have to mock the server or widen the gate. This is recorded as a phase 22 decision.
- **Forced outputs and ai_usage_limits (22-33):** a cache hit skips the post event, so drupal/ai's usage tracking never sees cached embeddings. That's correct, since no tokens were spent. ai_usage_limits counts chat output only anyway.

