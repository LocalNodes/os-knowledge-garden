# Phase 22.2 deferred items

Out-of-scope problems found while executing a plan. Each entry says who found it, what it is, and where it probably gets fixed.

## localnodes_import Kernel suite errors on Open Social 13.1 (found by 22.2-04, 2026-11-07)

**Resolved 2026-11-07 in `831dd7e`.** The cause is confirmed as described below. A test-only `config.storage.schema` swap (`Support/AllProfilesSchemaStorage`) clears all 152 `hubs_filter` errors. Three CurrentTopicAccessTest failures remain. They come from a 13.1 permission change (group managers get `update any group_node:topic entity`), not from the harness. See 22.2-NOTES.md `## 13.1 Kernel test fix`.

**What.** `scripts/run-phpunit.sh --group phase22 --exclude-group phase22_functional html/modules/custom/localnodes_import` (lane env, `PHPUNIT_IGNORE_CONTRIB_DEPRECATIONS=1`) ends with `Tests: 282, Assertions: 4867, Errors: 152`. All 152 errors are the same:

```
Drupal\Core\Entity\EntityMalformedException: 'hubs_filter' is not a supported key.
html/modules/contrib/group/src/Entity/Storage/GroupRoleStorage.php:72
html/modules/custom/localnodes_import/localnodes_import.install:60
html/modules/custom/localnodes_import/localnodes_import.install:24
html/modules/custom/localnodes_import/tests/src/Kernel/ImportKernelTestBase.php:84
```

Every test class that extends `ImportKernelTestBase` errors in `setUp()`. The other 130 tests pass.

**Pre-existing, not caused by 22.2-04.** With `ImportBatch.php` put back to its committed version (22.2-04's only change in localnodes_import is a docblock), `ImportTracerTest` still gives `Tests: 2, Assertions: 56, Errors: 2` with the same exception. The trace never reaches ImportBatch.

**Real installs are not affected.** On the lane, `drush en localnodes_platform` installs localnodes_import, and `_localnodes_import_grant_group_permission()` saves the group role without error (install log: `Module localnodes_import has been installed.`).

**Probable cause (not yet verified).** Open Social 13.1's `group.role.flexible_group-group_manager.yml` now carries `third_party_settings.social_group.hubs_filter`, and the schema for it (`group.role.*.third_party.social_group`) lives in social_group, a module inside the Open Social profile. Group's role storage validates every save against the schema. `ImportKernelTestBase` installs localnodes_import through the module installer, which rebuilds the container. After the rebuild `%install_profile%` is FALSE, so `config.storage.schema` (an `ExtensionInstallStorage`) probably no longer scans profile modules, social_group's schema goes missing, and the key is rejected. `SolrIndexDirectlyTest` and the other `GroupAccessKernelTestBase` tests use the same shipped role YAML without a container rebuild and pass, which fits this reading.

**Likely fix shape (a pointer, not a verdict).** `ImportKernelTestBase::register()` already swaps `extension.list.module` to `AllProfilesModuleExtensionList` for the same profile-filtering reason. The same kind of test-only swap for `config.storage.schema` (a storage whose extension discovery keeps every profile's modules) probably fixes it. Confirm the cause first, then rerun the whole localnodes_import suite.

**Who.** 22.2-05's must-haves say the localnodes_import suite passes in the lane, so 22.2-05 cannot go green until this is fixed. 22.2-06 and 22.2-14 run the same suite.

## Found by 22.2-15 (2026-11-07)

**composer.json describes the third gemini_provider patch out of date.** Its `extra.patches` text still says "Reset content parts per message in chat(); name the call on an empty tool-call turn". Since 22.2-15 the patch sends a neutral mark (`GeminiProvider::TOOL_TURN_TEXT`) instead of naming the call. It was left alone because editing `extra` changes composer.lock's content hash, and 22.2-15 makes no composer.json change. Whoever next edits composer.json's patch list (22.2-06, 22.2-11 or 22.2-12) can update the text and the lock hash together.

**Sending real function-call parts to Gemini 3 needs a place for the thought signature.** Gemini 3 refuses (HTTP 400) a function-call part in the current turn that comes back without its thought signature. The AI module's `ToolsFunctionOutput` has no field for it, so gemini_provider can't keep it between an agent's loops. That's why 22.2-15's lever 2 used the plan's fallback (a neutral text mark) instead of the real parts. A fuller fix would keep the signature next to the tool call (a field upstream in drupal/ai, or a wrapper in the provider) and send `functionCall` and `functionResponse` parts. That's an upstream-shaped change, not part of this phase.

**[RESOLVED 2026-11-07, orchestrator handed the fix to 22.2: all five mentions (lines 109, 489, 813, 1055, 1324) now say 3,200 and cite 22.2-15.] 22-AI-SPEC.md still names the 1,500-character excerpt cap.** 22.2-15 raised `PermissionAwareRagTool::EXCERPT_CHARS` to 3,200 on the orchestrator's ruling (2026-11-07, option A). The spec says 1,500 at line 109 (data minimisation under GDPR Art. 5(1)(c)), line 813 (the 4b context budget) and line 1055 (truncation). The data-minimisation line matters most: it cites the cap as a minimisation measure, so whoever owns the AI-SPEC should restate it at 3,200 with the reason (the answering chunk ranks 2nd or 3rd on a page). The 4b budget still holds; the derivation is in 22.2-NOTES.md `### Orchestrator ruling A+C` and in `ai_health_report.php`.

**The Gemini key's project shares one daily request cap across lanes.** On 2026-11-07 at 22:39 UTC, 22.2-15's count runs were refused with `generate_requests_per_model_per_day, limit: 200, model: gemini-3.8-flash`. The lane itself had sent 41 chat requests that day, so other users of the same Google project used the rest. A full rerun is about 65 chat requests and the 5-run count about 45, so live-eval plans need either a quiet day on the project, a separate project or a raised limit. The orchestrator owns the key and the project.

## Found by 22.2-06 (2026-11-08)

**`localnodes_import` and `localnodes_platform/tests` exit 1 through `scripts/run-phpunit.sh` on deprecation notices, with every test passing.** On the lane at `d03b669` (drupal/ai 1.5.2): `localnodes_import` is `OK (297 tests, 7369 assertions)` and `localnodes_platform/tests` is `OK (188 tests, 4495 assertions)`, and both exit 1. The notices come from tests that arrived with the hub-main pull after 22.2-05, not from the AI stack: `ModuleHandler::getName()` (core, 476 and 660 calls), `symfony_mailer` `Email::setTo()` in the build phase (53 and 19), `ThemeHandlerInterface::getBaseThemes()` (3 and 3), and `explode(): Passing null` in `LocalNodesEmailTest::testEveryAccountMailUsesTheTemplate` (36). In 22.2-05 these two suites exited 0 (283 tests and 26 tests). Whoever owns those tests either fixes the callers or adds the contrib ones to `tests/phpunit/contrib-deprecations.txt`; 22.2-06 did neither, because none of them touch drupal/ai.

**The `FunctionCallBase::__construct()` deprecation from ai_search's `RagTool::create()` is still raised on drupal/ai 1.5.2 with the standalone ai_search 1.3.0-alpha6.** The standalone `RagTool::create()` passes `ai.context_definition_normalizer` but not the `AiDataTypeConverterPluginManager` argument. Our `PermissionAwareRagTool::create()` inherits it (168 notices in `AgentLeakMatrixTest` alone). It is contrib code; not patched. Upstream fix is theirs.

## Found by 22.2-10 (2026-11-08)

**`AiCeilingIndexingSubscriber::onPreGenerate()` only converts `embeddings` calls, not `embeddings_collection` calls.** A provider that implements `EmbeddingsCollectionInterface` (ai_test's echoai does, gemini_provider does not) sends a multi-chunk item as one `embeddings_collection` request, so the mid-run ceiling stop in localnodes_platform never sees it. Gemini, the only real provider here, sends `embeddings` one chunk at a time, so nothing is affected today. Whoever adds a batch-capable provider (22.2-11 plans batch embeddings) should add `embeddings_collection` to the check. The same class keeps an `indexingDepth` counter that `ITEMS_INDEXED` decrements, so a run that ends on an exception leaves it raised until the request ends; harmless in one cron request.

**The committed composer.lock gained six packages when its hash was refreshed lock-only.** `composer update --lock --no-plugins --no-install` (needed because 22.2-10 edits `extra.patches`) added `drupal/document_loader` 2.0.7, `ahmaadkhader/pdf-to-html` 1.0.2, `phpoffice/phpspreadsheet` 2.4.9, `markbaker/complex`, `markbaker/matrix` and `psr/simple-cache` 3.0.0. No other locked package's `require` names them and `composer depends --locked` finds no dependent, so the cause was not pinned down. No existing package version changed. They are in the lock commit `1679273b` and a `composer install` now puts them on disk (the lane's `html/modules/contrib/document_loader`). If they are unwanted, drop them with a targeted lock edit in a plan that owns composer.

## Found by 22.2-08 (2026-11-09)

**The overview's support-check calls are not in its `answer_summary` token counts, so the monthly cost estimate is a little low for overviews.** `AiOverviewService` adds only its own chat call to `TokenTally`. `SupportCheck::check()` makes a second chat call (`SupportCheck.php:186`) that nothing tallies. The assistant path does not have the gap: `CitationRewriteSubscriber` tallies every chat call that fires a post-generate event while the run is open, and its `chat_calls=3` includes the check. `ai_usage_limits` counts all of them. Measured on the lane: a chatbot answer (3 calls, 3,616 in, 398 out) plus an unchecked overview (2,527 in, 7 out) raised the Gemini totals by exactly 6,143 in and 405 out. Two checked overviews then raised them by 1,686 in and 705 out more than their log lines add up to, about 840 in and 350 out per support check. Small next to the answer calls, but `ai_health_report`'s cost line says "chat only" and should say it leaves overview checks out, or `AiOverviewService` should tally the check's output. The fix is a Phase 22 file (`AiOverviewService`, `SupportCheck`); 22.2-08 did not touch it. The reading guide in `22.2-NOTES.md` states the gap.

**`ai_usage_limits` quirks, contrib code, not patched.** `CountTokenUsageSubscriber.php` line 64 (`$provider_usage['input_token_usage'] += $tokenUsage->reasoning ?? 0;`) adds reasoning tokens to the input counter, so `reasoning_token_usage` never rises. `CheckTokenUsageSubscriber::checkTokenUsage()` reads `$usage_limits[$usage]` with no NULL check, so a provider with stored usage and no `providers.<id>` limits entry is refused from its second call (22.2-08's test hit this on echoai; `localnodes_openrouter.install` already works around the same thing). Both are upstream-shaped (D-09: a draft only, none written here).

**`ai_health_report.php` exits 1 on the lane for the overview latency threshold alone.** After the lane's read-out (3 overviews, 5.1 s p50 against the 5 s threshold) the only BREACH line was `overview latency p50`. That is a §7 threshold read on three samples with a Gemini 3.8 flash call, not a fault in this plan. Phase 22 owns the threshold.
