---
phase: 22-document-importer-cited-group-answers
plan: 33
subsystem: ai-cost-safety
tags: [drupal, php, phpunit, drupal-ai, ai_usage_limits, guardrails, search_api, d-27, know-03]
status: complete

requires:
  - phase: 22-19
    provides: "localnodes_platform_install() and its helpers (the place the ceiling helper joins)"
  - phase: 22-22
    provides: "AiOverviewService builds the overview ChatInput (where the guardrail set attaches)"
provides:
  - "localnodes_platform depends on ai_usage_limits; _localnodes_platform_configure_ai_usage_limits() sets providers.gemini (enable_limits TRUE, all five counters 30000000) and retention_days 30 only when providers.gemini is absent, and makes the ai_usage_limits State an array"
  - "AiCeilingIndexingSubscriber (service localnodes_platform.ai_ceiling_indexing_subscriber, new localnodes_platform.services.yml): INDEXING_ITEMS on a search_api_ai_search server whose embeddings provider is at its ceiling throws SearchApiException before the backend runs; inside a run, an embeddings call at the ceiling (PreGenerateResponseEvent priority 50) throws SearchApiException; depth resets on throw and on kernel terminate; constant MESSAGE"
  - "AiOverviewService::GUARDRAIL_SET = 'localnodes_ai_requests'; chat() attaches it with setGuardrailSet() when AiGuardrailSet::load() finds it"
  - "22-GUARDRAILS.md: installed versions, token ceiling, overview guardrail (hook-up shipped, config deferred), chatbot guardrail (attach point: none found)"
  - "Tests: Kernel AiUsageCeilingTest (8), GuardrailAttachTest (4, one skipped on dev-1.3.x)"
affects: [22-26, 20]

actuals:
  tokens: 11500    # chars/4 over the added lines under html/ plus 22-GUARDRAILS.md (46,068 chars)
  tasks: 3
  commits: 7       # MEASURED: git rev-list --count 49353c1..HEAD before this docs commit; all 7 are this plan's
plan_head_before: 49353c13866dc6a7d4fb8bb6481e9726f0dcce4c
plan_head_after: a61ccf3884f8fa1aeecbb6cbffa67cb820862624

tech-stack:
  added: [drupal/ai_usage_limits enabled (already in composer.json and composer.lock)]
  patterns:
    - "Contrib exception converted to the caller's caught type at the event layer: a higher-priority listener throws SearchApiException where ai_usage_limits would throw AiTokenUsageException, only inside search_api index runs"
    - "Stop an AI index run at INDEXING_ITEMS (before the VDB backend's delete-then-embed), not mid-run"
    - "Guardrail set attached by id when present, so shipping the set's config later switches it on with no code change"

key-files:
  created:
    - html/modules/custom/localnodes_platform/localnodes_platform.services.yml
    - html/modules/custom/localnodes_platform/src/EventSubscriber/AiCeilingIndexingSubscriber.php
    - html/modules/custom/social_ai_indexing/tests/src/Kernel/AiUsageCeilingTest.php
    - html/modules/custom/social_ai_indexing/tests/src/Kernel/GuardrailAttachTest.php
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/22-GUARDRAILS.md
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/.tdd-evidence/22-33-t1-red.json
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/.tdd-evidence/22-33-t1-red-junit.xml
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/.tdd-evidence/22-33-t2-red.json
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/.tdd-evidence/22-33-t2-red-junit.xml
  modified:
    - html/modules/custom/localnodes_platform/localnodes_platform.info.yml
    - html/modules/custom/localnodes_platform/localnodes_platform.install
    - html/modules/custom/social_ai_indexing/src/Service/AiOverviewService.php

key-decisions:
  - "22-33: An AI index run at the ai_usage_limits ceiling is stopped at search_api's INDEXING_ITEMS, before the backend runs, because the VDB providers delete an item's old vectors before embedding it. A run that crosses the ceiling mid-run is stopped at its next embeddings call. Both throw SearchApiException, which search_api's cron and post-request catches log while keeping the items tracked."
  - "22-33: The ceiling check copies ai_usage_limits' own rule (a counter with usage whose limit is missing or lower), so the conversion fires exactly when ai_usage_limits would refuse."
  - "22-33: On drupal/ai dev-1.3.x no InputLengthLimit guardrail config ships; the overview's guardrail hook-up is in place and the set switches on once Phase 20's bump ships the config. The chatbot has no attach point in dev-1.3.x (recorded in 22-GUARDRAILS.md)."

patterns-established:
  - "AiUsageCeilingTest's real search_api_ai_search server on ai_test's echo_db VDB with echoai embeddings: install the shipped ai_search.index.social_posts config first (the embedding strategy reads its indexing_options)"

requirements-completed: [KNOW-03]

duration: 75min
completed: 2026-11-05
---

# Phase 22 Plan 33: AI usage ceiling and Drupal AI guardrails Summary

**The site now has a Gemini spend ceiling from drupal/ai_usage_limits: 30M tokens per 30 days, the same limit on all five counters. At the ceiling every AI path degrades safely, and index runs pause without losing items. The overview attaches a Drupal AI guardrail set whenever one exists. The InputLengthLimit guardrail itself waits for Phase 20's drupal/ai bump.**

## Performance

- **Duration:** about 75 min
- **Tasks:** 3 (two TDD, one record), plus one Task 1 follow-up
- **Commits:** 7 (two RED, two GREEN, one follow-up RED and fix, one record)
- **Files:** 9 created (4 of them TDD evidence), 3 modified

## Accomplishments

- **Token ceiling (D-27; Tom, 2026-11-05).**
  - `localnodes_platform.info.yml` depends on `ai_usage_limits:ai_usage_limits`, so a fresh install enables it before `localnodes_platform_install()` runs.
  - `_localnodes_platform_configure_ai_usage_limits()` sets `providers.gemini` (enable_limits TRUE, input/output/total/cached/reasoning all 30,000,000) and `retention_days: 30`, only when `providers.gemini` is absent. The config passes ai_usage_limits' schema validation. Change the ceiling per instance at /admin/config/ai/usage_limits.
  - No `ai_usage_limits.settings.yml` is added to any custom module, and settings.php has no override.
- **Index runs at the ceiling (W-1 c).** `AiCeilingIndexingSubscriber`:
  - stops a run on a `search_api_ai_search` server at `INDEXING_ITEMS` when its embeddings provider is at the ceiling. No embeddings call is attempted, and the backend's delete-then-embed never starts;
  - stops a run that crosses the ceiling at its next embeddings call (priority 50, before ai_usage_limits' check at 0);
  - throws `SearchApiException('AI token ceiling reached; indexing paused until the usage window resets')` in both cases. search_api's cron path (`Index::indexItems()`) and post-request path (`PostRequestIndexing::destruct()`) log it, and the items stay tracked. After the window resets, the same items index.
  - leaves calls outside an index run, and chat calls inside one, to ai_usage_limits' own `AiTokenUsageException`.
  - leaves the keyword index alone: it keeps indexing at the ceiling.
- **Query paths at the ceiling (W-1 a, b).** No new catch was needed. Each existing catch handles `AiTokenUsageException`:
  - HybridSearchService's vector leg logs `Vector search failed: Token limit reached for …` and the permission-filtered keyword leg answers, with no G-MO for P-NON;
  - RelatedContentService returns [];
  - `AiOverviewService::retrieve()` returns normally;
  - PermissionAwareRagTool returns NO_RESULTS with reason `search_failed:…AiTokenUsageException`, and no fixture text;
  - the overview controller returns 200 `{"summary_html": null}`.
- **Chatbot at the ceiling.** By reading the code: AiAssistantApiRunner's catch turns the exception into the assistant's `error_message` (22-21's copy), and DeepChatApi's own catch returns that copy as a 500 JSON body. No new copy string.
- **Overview guardrail (Task 2).** `AiOverviewService::chat()` loads `localnodes_ai_requests` with `AiGuardrailSet::load()` and calls `$input->setGuardrailSet()` when it exists. GuardrailAttachTest shows that:
  - the set rides on every overview ChatInput;
  - drupal/ai's GuardrailsEventSubscriber applies it (a RegexpGuardrail stop forces its message as the reply, so the overview is hidden);
  - without the set, the overview is unchanged.
- **Gated config.** The installed drupal/ai (dev-1.3.x, 3178fbc) has no InputLengthLimit plugin, so neither `ai.ai_guardrail.localnodes_input_length.yml` nor `ai.ai_guardrail_set.localnodes_ai_requests.yml` ships. The test checks that nothing ships and skips its 1.4+ case with a reason naming Phase 20. The todo `.planning/todos/pending/2026-11-05-rerun-22-33-guardrails-after-ai-bump.md` (resolves_phase 20) tracks the re-run of Tasks 2 and 3. 22-GUARDRAILS.md gives the exact YAML shape to ship, including the `post_generate_guardrails: {plugin_id: []}` the entity needs.
- **Chatbot guardrail (Task 3).** Attach point: none found. drupal/ai dev-1.3.x and ai_agents dev-1.3.x (edbc20f) have no guardrail key on the assistant or the agent, and nothing in the assistant, agent or DeepChat code calls `setGuardrailSet()`. Neither YAML changed. The chatbot stays on 22-32's custom limit and caps.
- **Dev site.** `ddev drush en ai_usage_limits -y`, `drush cr`, then the helper through `php:eval`. providers.gemini is at 30,000,000 on all five counters, the subscriber service is registered, and the usage State is []. No Gemini call was made.

## Task Commits

1. **Task 1 RED:** `57a1de4` test: AiUsageCeilingTest. 4 of 8 fail; the classifier returned RED_EVIDENCE_OK.
2. **Task 1 GREEN:** `cbb2e8f` feat: the ai_usage_limits dependency, the install helper, the subscriber and services.yml.
3. **Task 1 follow-up RED:** `cb9dcf7` test: a run that starts at the ceiling attempts no embeddings, and the keyword index keeps indexing.
4. **Task 1 follow-up GREEN:** `7da2721` fix: the subscriber stops AI index runs at INDEXING_ITEMS.
5. **Task 2 RED:** `a808257` test: GuardrailAttachTest. 2 of 4 fail and 1 is skipped; RED_EVIDENCE_OK.
6. **Task 2 GREEN:** `4972294` feat: the overview attaches the set; 22-GUARDRAILS.md gets its first sections.
7. **Task 3:** `a61ccf3` docs: the chatbot section of 22-GUARDRAILS.md.

## TDD Gate Compliance

- **Task 1 RED** (`.tdd-evidence/22-33-t1-red.json`): RED_EVIDENCE_OK. 4 of 8 tests fail on planned assertions:
  - the two helper tests, on `function_exists`;
  - testIndexRunsPauseAtCeilingAndResume, on "The cron index run lets no exception escape", with the real `AiTokenUsageException` escaping `Index::indexItems()`;
  - testOnlyIndexRunEmbeddingsConverted, on the registration assertion.
  - The 4 that pass cover query paths that already catch, and the contrib chat refusal. The plan expected these to hold before GREEN.
  - The first RED run errored in setUp on the missing `ai_search.index.social_posts` config. The test now installs the shipped file, and the recorded run is the later one.
- **Task 1 follow-up RED** (`cb9dcf7`): ran without a JUnit record. 2 of 8 failed on the new assertions: "Cron path: the run stops before the backend deletes or embeds anything" (1 attempt instead of 0), and "INDEXING_ITEMS at the ceiling on the AI search server is refused".
- **Task 2 RED** (`.tdd-evidence/22-33-t2-red.json`): RED_EVIDENCE_OK. 2 of 4 fail because the overview input's set is NULL. testNoSetNoGuardrail passes, and the 1.4+ case is skipped.
  - In the first draft, testAttachedSetIsApplied passed on RED: the unarmed echo reply hides the overview anyway. A listener at priority -500 now checks the guardrail's own forced message, and the recorded run is the later one.
- **GREEN:** all pass (see below).
- **Mutation check**, reverted at once: moving the subscriber to priority -50 and dropping the depth reset made testIndexRunsPauseAtCeilingAndResume and testOnlyIndexRunEmbeddingsConverted fail.

## Test Results

- `bash scripts/run-phpunit.sh --filter AiUsageCeilingTest html/modules/custom/social_ai_indexing`: `OK (8 tests, 335 assertions)`.
- `--filter GuardrailAttachTest` with 22-22's and 22-31's overview Kernel tests (`GuardrailAttachTest|OverviewCostTest|OverviewRewriteTest|OverviewLeakTest|OverviewAccessTest`): `Tests: 26, Assertions: 1147, Skipped: 1`. The skip is the expected 1.4+ case.
- Whole `--group phase22` Kernel suite for social_ai_indexing: `Tests: 191, Assertions: 6215, Skipped: 1` (OK, 9m11s). The runner exits 1 on deprecation notices only.
- Functional (web mode) `OverviewSanitiseTest|OverviewCacheLeakTest|CitedLinksResolveTest`: `OK (3 tests, 148 assertions)`.
- Acceptance check "still pass with ai_usage_limits enabled". `ai_usage_limits` was added to the test's modules for one run each, then reverted with `git checkout --`:
  - AgentLeakMatrixTest, with localnodes_platform too: `OK (4 tests, 152 assertions)`;
  - CitedLinksResolveTest: `OK (1 test, 59 assertions)`.
- Verify gates: Task 1's grep gate, Task 2's (`VERIFY2_OK`) and Task 3's (`VERIFY3_OK`) all pass. No `ai.ai_guardrail*` file is in any config directory.
- No real Gemini call: every provider is ai_test's echo provider or the scripted LLM.

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 2 - Missing critical functionality] AI index runs stop before the backend deletes vectors**
- **Found during:** Task 1, reading `AiVdbProviderClientBase::indexItems()` and `QdrantProvider::indexItems()`.
- **Issue:** Both delete an item's existing vectors before the first `getEmbedding()`. Converting only at the embeddings call kept the items tracked, as planned, but at the ceiling an edited Topic's old vectors would be gone from Qdrant until the window reset.
- **Fix:** The subscriber also checks at `INDEXING_ITEMS`, for `search_api_ai_search` servers only, using the provider in the server's `embeddings_engine`. It throws before the backend runs.
- **Files modified:** AiCeilingIndexingSubscriber.php, AiUsageCeilingTest.php
- **Commits:** cb9dcf7, 7da2721

**2. [Rule 2] The ai_usage_limits State is initialised to []**
- **Found during:** Task 1, reading `ai_usage_limits_cron()`.
- **Issue:** `ai_usage_limits_cron()` runs `foreach` over `state->get('ai_usage_limits')` with no NULL check, so it warns on every cron run until the first chat call is counted.
- **Fix:** The install helper sets the State to [] when it isn't an array. No contrib change.
- **Commit:** cbb2e8f

**3. [Plan detail] The guardrail set is attached in `chat()`, not `generateFromResults()`**
- `generateFromResults()` calls `chat()`, which is where the ChatInput is built, so the set rides on every overview call, including the retry. It's loaded with the static `AiGuardrailSet::load()`, so the constructor and OverviewCostTest's spy are unchanged.

### Not changed

- No new catch in any query path: all four callers already degrade (W-1 a, b).
- No composer change: `drupal/ai_usage_limits` was already in composer.json (`dev-1.0.x`) and the lock.

## Known Stubs

None.

## Threat Flags

None. No new endpoint, route or permission. The subscriber reads State and config, and its exception message holds no content.

## Notes for the orchestrator and Tom

- **Deploy note (D-27, for Tom).** Existing instances such as Cascadia don't run hook_install on redeploy. On each one, enabling the ceiling is a one-off: `drush en ai_usage_limits -y`, then the helper (`drush php:eval "\Drupal::moduleHandler()->loadInclude('localnodes_platform','install'); _localnodes_platform_configure_ai_usage_limits();"`), then `drush cr`. This joins the existing `use ai overview` grant note. No update hook (CLAUDE.md).
- **Residual risks, accepted (T-22-100):**
  - At the ceiling, new or edited content isn't vector-searchable until ai_usage_limits_cron resets the window. Keyword search keeps indexing.
  - ai_usage_limits counts chat output tokens only. Embeddings spend isn't counted toward the ceiling, but it is refused at the ceiling.
- **Pre-existing behaviour, not changed:**
  - At the ceiling the overview's no-overview answer is cached for NO_OVERVIEW_TTL (600 seconds). A member may see no overview for up to 10 minutes after the window resets.
  - A run stopped at INDEXING_ITEMS leaves 22-32's EmbeddingCacheSubscriber indexing depth raised until kernel terminate. Its embedding cache is off for the rest of that request, which is the safe direction.
- **Phase 20 re-run:** the todo `.planning/todos/pending/2026-11-05-rerun-22-33-guardrails-after-ai-bump.md` stays pending. After the drupal/ai 1.4.11 or 1.5.2 bump, re-run Tasks 2 and 3 as 22-GUARDRAILS.md describes.

## Self-Check: PASSED

- All 7 created source, test and record files are present, and both RED records are present.
- All 7 commits are ancestors of HEAD: 57a1de4, cbb2e8f, cb9dcf7, 7da2721, a808257, 4972294, a61ccf3.
