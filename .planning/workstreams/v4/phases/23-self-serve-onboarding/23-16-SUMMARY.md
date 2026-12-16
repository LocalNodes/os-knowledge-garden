---
phase: 23-self-serve-onboarding
plan: 16
subsystem: ai-provider-openrouter
status: complete
completed: 2026-11-08
tags: [openrouter, zdr, provider-pins, decorator, qdrant, length-guard, citation-gate, composer]

requires:
  - phase: 23-06
    provides: "The model ruling: chat openai/gpt-oss-120b, backup mistralai/mistral-small-2603, embeddings openai/text-embedding-3-large at 3072, ZDR-only pins"
  - phase: 23-08
    provides: "settings.php override of ai_provider_openrouter.settings base_url from OPENROUTER_BASE_URL"
provides:
  - "drupal/ai_provider_openrouter 1.1.9 in the lock (exact pin), after a recorded TA-3 package check"
  - "Submodule localnodes_openrouter: PrivateOpenRouterClient (zdr, deny, per-model ZDR-only pins), install helper for every chat user and embeddings, D-27 token ceiling for openrouter, LengthGuardedQdrantProvider, status-report pin warning"
  - "Live ZDR-only pin lists per fixed model (endpoint tags), proved to bind"
  - "Citation-gate evidence for gpt-oss-120b over OpenRouter (missed) and an inbox entry with options"
  - "OpenRouterRequestConfigSubscriber: per-caller max_tokens and a low reasoning effort on OpenRouter chat calls (the twin of GeminiRequestConfigSubscriber)"
  - "export_rerun_pairs.py maps a shared-title overview citation by elimination"
  - "Citation-gate evidence for mistral-small-2603 (labels PASS, floor met, runner exit 1 on two E1 positive controls, waived by the orchestrator) and for deepseek-v4-flash (labels PASS, floor missed)"
  - "Model lock: mistral-small-2603 primary, gpt-oss-120b capped backup, text-embedding-3-large at 3072"
affects: [23-10, 23-21, 23-23, 23-27]

requirements-completed: [ONB-07]

tech-stack:
  added: ["drupal/ai_provider_openrouter 1.1.9"]
  patterns:
    - "Privacy is enforced by our own service decorator, not by the contrib module"
    - "Install helper changes a value only while it equals the shipped default; provider and model change as a pair"
    - "The search store's write point refuses wrong-length vectors with a SearchApiException so the item stays queued"

key-files:
  created:
    - html/modules/custom/localnodes_platform/modules/localnodes_openrouter/localnodes_openrouter.info.yml
    - html/modules/custom/localnodes_platform/modules/localnodes_openrouter/localnodes_openrouter.install
    - html/modules/custom/localnodes_platform/modules/localnodes_openrouter/localnodes_openrouter.module
    - html/modules/custom/localnodes_platform/modules/localnodes_openrouter/localnodes_openrouter.services.yml
    - html/modules/custom/localnodes_platform/modules/localnodes_openrouter/config/install/key.key.openrouter_api_key.yml
    - html/modules/custom/localnodes_platform/modules/localnodes_openrouter/config/install/localnodes_openrouter.settings.yml
    - html/modules/custom/localnodes_platform/modules/localnodes_openrouter/config/schema/localnodes_openrouter.schema.yml
    - html/modules/custom/localnodes_platform/modules/localnodes_openrouter/src/PrivateOpenRouterClient.php
    - html/modules/custom/localnodes_platform/modules/localnodes_openrouter/src/Vdb/LengthGuardedQdrantProvider.php
    - html/modules/custom/localnodes_platform/modules/localnodes_openrouter/tests/src/Kernel/PrivateOpenRouterClientTest.php
    - html/modules/custom/localnodes_platform/modules/localnodes_openrouter/tests/src/Kernel/ProviderChoiceTest.php
    - html/modules/custom/localnodes_platform/modules/localnodes_openrouter/tests/src/Kernel/VectorLengthGuardTest.php
    - html/modules/custom/localnodes_platform/modules/localnodes_openrouter/src/EventSubscriber/OpenRouterRequestConfigSubscriber.php
    - html/modules/custom/localnodes_platform/modules/localnodes_openrouter/tests/src/Kernel/OpenRouterRequestCapsTest.php
    - .planning/workstreams/v4/phases/23-self-serve-onboarding/23-16-MISTRAL-SENTENCES.json
    - .planning/workstreams/v4/phases/23-self-serve-onboarding/23-16-MISTRAL-LABELS-CLAUDE.json
    - .planning/workstreams/v4/phases/23-self-serve-onboarding/23-16-MISTRAL-LABELS-SECOND.json
    - .planning/workstreams/v4/phases/23-self-serve-onboarding/23-16-MISTRAL-LABELS-CONSENSUS.json
    - .planning/workstreams/v4/phases/23-self-serve-onboarding/23-16-DEEPSEEK-SENTENCES.json
    - .planning/workstreams/v4/phases/23-self-serve-onboarding/23-16-DEEPSEEK-LABELS-CLAUDE.json
    - .planning/workstreams/v4/phases/23-self-serve-onboarding/23-16-DEEPSEEK-LABELS-SECOND.json
    - .planning/workstreams/v4/phases/23-self-serve-onboarding/23-16-DEEPSEEK-LABELS-CONSENSUS.json
    - .planning/workstreams/v4/phases/23-self-serve-onboarding/23-16-live-run.jsonl
    - .planning/workstreams/v4/phases/23-self-serve-onboarding/23-16-GPTOSS-SENTENCES.json
    - .planning/workstreams/v4/phases/23-self-serve-onboarding/23-16-GPTOSS-LABELS-CLAUDE.json
    - .planning/workstreams/v4/phases/23-self-serve-onboarding/23-16-GPTOSS-LABELS-SECOND.json
    - .planning/workstreams/v4/phases/23-self-serve-onboarding/23-16-GPTOSS-LABELS-CONSENSUS.json
  modified:
    - composer.json
    - composer.lock
    - scripts/eval/export_rerun_pairs.py
    - html/modules/custom/social_ai_indexing/scripts/verify_cited_answers.php
    - .planning/workstreams/v4/phases/23-self-serve-onboarding/23-ORCH-INBOX.md
    - .planning/workstreams/v4/phases/23-self-serve-onboarding/23-06-SUMMARY.md

key-decisions:
  - "Pins are OpenRouter endpoint tags (e.g. deepinfra/fp8), not provider slugs: provider.only binds at tag level (an unknown variant is refused with 404), so a variant a provider adds later is not allowed until the list is read again"
  - "An OpenRouter site gets the same D-27 ai_usage_limits ceiling as Gemini (copied at install); without it every call after the first is refused"
  - "No model lock: gpt-oss-120b missed the citation gate (7 cited answers, partly 42.9%)"
  - "OpenRouter output caps added before the mistral run, so the gate measured what ships"
  - "mistral-small-2603 passed the labels (16/1/0, 5.9%) and the floor (10); the runner's exit 1 on two E1 positive controls shared by all three OpenRouter models is a waived miss (orchestrator's answer (i), 2026-11-08)"
  - "deepseek-v4-flash passed the labels (19/1/0, 5.0%) but gave 9 cited answers, under the floor, so gpt-oss-120b stays as the capped backup"
  - "Locked: chat mistralai/mistral-small-2603; embeddings openai/text-embedding-3-large at 3072; backup openai/gpt-oss-120b"

actuals:
  tokens: 27400      # chars/4 over the added lines of this plan's 16 commits before the final docs commit, excluding the jsonl and label/sentence JSON evidence (109,495 characters, composer.lock included)
  tasks: 4           # Tasks 0-3 done; Task 3 ran the gate on three models (gpt-oss, mistral, deepseek) under two orchestrator answers
  commits: 20        # MEASURED: git rev-list --count 4ec9c0e..984fced; 16 are this plan's, 2 are 23-14's docs commits, 2 are the orchestrator's answers (af61a49, 59e3731); the final docs commit is the 21st
plan_head_before: 4ec9c0eaec6f97687ce088df8dee5130acfacdf1
plan_head_after: 984fced

duration: about 1 h 30 min (11:56 to 13:25 UTC)
---

# Phase 23 Plan 16: OpenRouter BYOK on the Drupal side Summary

**An OpenRouter site now sends every chat, streamed chat and embeddings request with zero data retention, data collection denied and a live-proven ZDR-only host list per fixed model, installs with OpenRouter for every chat user and for embeddings at 3072, never stores a vector of the wrong size, and warns in the status report about an unpinned model. The citation-support gate for openai/gpt-oss-120b missed (7 cited answers against a floor of 10, partly 42.9%), so it was not locked. After the orchestrator's answers, OpenRouter chat calls got the same per-caller output caps as Gemini's, mistralai/mistral-small-2603 passed the labels (16 supported, 1 partly, 0 not; 5.9%) and the floor (10 cited answers) and became the primary (the runner's exit 1 on two shared member positive controls is a waived miss), deepseek-v4-flash missed the floor (9), and gpt-oss-120b stays as the capped backup. Model lock written. Spend on the TA-4 key: $0.045.**

## Package check (TA-3)

Checked 2026-11-08 (UTC), before any composer command. Source read in a scratch directory outside the repo; nothing in it was run.

- Maintainers: one maintainer, `bdsweb` (drupal.org user 988068, Jeff Bruton, account since 2010), the same person the research names; composer.json lists him as the maintainer. drupal.org project node 3531418: published, maintenance status "Actively maintained", development status "Under active development", created 2025-06-20, 236 sites report using it, not replaced by another project. The project page shows the shield "This project is not covered by the security advisory policy". (The project page itself sits behind a JavaScript challenge for curl; read through firecrawl and the drupal.org api-d7 JSON.)
- Release: 1.1.9 released 2026-11-01 05:54 UTC (7 days old on the day of the check), 1.1.8 on 2026-10-28 (11 days), 1.1.7 on 2026-10-18 (21 days, the newest release older than 14 days). All three `published`; release-history `project_status` is `published`.
- Source matches the lock: drupal.org's p2 metadata (`https://packages.drupal.org/files/packages/8/p2/drupal/ai_provider_openrouter.json`, the `metadata-url` composer uses) gives version 1.1.9 `source.reference` as the tag name `"1.1.9"`, not a commit SHA, so a direct SHA-to-SHA comparison is not possible. What was proved instead: `git ls-remote` gives tag `1.1.9` as annotated tag object `cfd0166d7c3f4e20c025149731c764e30ff67748`, peeled commit `cc5ff75a9efe076d0880b7517aaa7830ac88b9dd`, which is the HEAD of the shallow clone that was read. The dist zip `ai_provider_openrouter-1.1.9.zip` has sha1 `82def543e54661df6fe195c06aaf62ce4158be4d`, equal to p2 `dist.shasum`. The zip's content equals the tag's tree except the drupal.org packaging trailer in the info.yml (version, project, datestamp) and LICENSE.txt holding the full GPL-2 text in place of a one-line note. (1.1.7 is tag `73545971…`, commit `fd73136d78afee21a7a1f94e1a9cf24c2d949b3e`.)
- Request and key handling: the key is read in exactly two places in `src/Service/OpenRouterClient.php`, `initializeClient()` and `fetchModels()`, and goes only to `Factory::withApiKey()` (openai-php, base URI = `base_url`) and to the `Authorization` header of `GET {base_url}/models` and `GET {base_url}/embeddings/models`. Every HTTP call is built from `base_url` (default `https://openrouter.ai/api/v1`). Every logger call passes only `$e->getMessage()` or counts and model ids; the provider plugin turns errors into AI exceptions with the message only. The cache holds the model list only, under `ai_provider_openrouter:models:` plus a sha256 of `base_url`. URL literals outside docs, README and CHANGELOG: the openrouter.ai default base URL (client twice, settings form once), `https://drupal.org` only as the `HTTP-Referer` header value, `https://openrouter.ai/keys` as a link in the form help text, `https://custom.example/api/v1` in a unit test, and one docs link in a comment. The settings form stores only the Key entity's name (`key_select`). The one JS file (`js/deepchat_force_stream.js`) only rewrites `drupalSettings.ai_deepchat.connect.stream`; it makes no request. composer.json requires drupal/core, php, drupal/ai ^1.2.7, drupal/key ^1.18 and openai-php/client >=0.10.1; the lane's lock has drupal/ai 1.4.11, drupal/key 1.23.0 and openai-php/client v0.22.0, so no new dependency. The full 1.1.7..1.1.9 diff (src, yml, install, module, composer.json, js, CHANGELOG) was read: it removes the "Set as default provider" checkbox (and adds `ai_provider_openrouter_update_10001()` to clear that stale key), drops null members from a structured-output JSON schema, sends an image in `EmbeddingsInput` as multimodal input, filters models by capability from OpenRouter's `supported_parameters` and modalities, and lets Drupal AI discover an unknown embedding model's size. No new host, no telemetry, no new place the key goes.
- Advisories: Packagist `security-advisories` for drupal/ai_provider_openrouter: 0. drupal.org security advisories (api-d7 `type=sa&field_project=3531418`): 0; the same query for drupal/ai (node 3346420) returns 18, so the zero is a real answer, not a broken query. The release-history security line reads "Project has not opted into security advisory coverage!", so the drupal.org feed would stay silent for this project either way.
- Known at planning: 1.1.9 is 7 days old (the 2-week rule was written for npm devDependencies), and the project has not opted into drupal.org security advisory coverage. Neither is a stop (TA-3 approved 1.1.9 as contrib code; the orchestrator's inbox answer of 2026-11-08 says "go with 1.1.9"). Mitigations: exact pin 1.1.9 (no caret), this code read plus the full 1.1.7..1.1.9 diff read, privacy enforced by our own decorator whatever the module does, and the same check before any later upgrade (hand-off to the 23-21 runbook).
- Verdict: pass

After the composer change (Task 1, commit `d0eee52`): composer.lock records drupal/ai_provider_openrouter 1.1.9 with source reference `"1.1.9"` and dist shasum `82def543e54661df6fe195c06aaf62ce4158be4d`, the same values the check above read from the p2 metadata. `ddev composer audit --no-plugins --locked --format=json`: the advisories list is empty (no entry for the package; the "2 ignored" advisories in composer's own output are the existing ignore list), and `abandoned` lists only goalgorilla/open_social_upgrade_patches and oomphinc/composer-installers-extender, not this package.

## ZDR-only provider pins

Read live on 2026-11-08 with the TA-4 test key (synthetic content only: "LocalNodes probe sentence." and "Reply with the single word: ok."). Sources: `GET /api/v1/models/{author}/{slug}/endpoints` and `GET /api/v1/endpoints/zdr`, joined on the endpoint `tag`. A pin is an endpoint tag that is on the ZDR list with `safety_retention` not true and, for the two chat models, lists `tools` in `supported_parameters` (the group assistant is an agent with tools). Every proof call used the production body shape, `provider: {zdr: true, data_collection: "deny", only: [pins]}`.

- openai/gpt-oss-120b: only=akashml/fp4,baseten/fp4,baseten/fp4/us,cerebras/fp16,coreweave/fp4,crusoe/bf16,deepinfra/bf16,deepinfra/fp8,dekallm/bf16,groq,mancer/fp8,near-ai/fp4,nebius/fp4,parasail/fast,parasail/fp4,phala,primeintellect/fp4,sail-research/fp4,sambanova,together,venice/int4; served-by DekaLLM; bogus-only HTTP 404
- mistralai/mistral-small-2603: only=mistral/eu,mistral/us,mistral/zdr; served-by Mistral; bogus-only HTTP 404
- openai/text-embedding-3-large: only=azure; served-by Azure (3072 numbers); bogus-only HTTP 404

What the reads showed:

- `provider.only` binds at the endpoint-tag level, not only the provider level: `["groq"]` was served by Groq, `["deepinfra/fp8"]` by DeepInfra, and `["deepinfra/nosuch"]` was refused with HTTP 404 ("No allowed providers are available for the selected model"). So the pins are endpoint tags, the stricter unit: a variant a provider adds later is not allowed until the list is read again. `provider.ignore` was not needed.
- openai/gpt-oss-120b has 26 endpoints, all on the ZDR list. Left out: `google-vertex/global` (safety_retention true, status -5), and `amazon-bedrock`, `amazon-bedrock/eu-west-1`, `digitalocean` and `siliconflow/fp8` (no `tools`). Amazon Bedrock served the 23-06 probe call; it is not in the chat pin, so Task 3's served-by hosts will differ from 23-06's. The 21 pinned tags span quantizations bf16 (crusoe, deepinfra/bf16, dekallm), fp16 (cerebras), fp8 (deepinfra/fp8, mancer), fp4 (akashml, baseten x2, coreweave, near-ai, nebius, parasail x2, primeintellect, sail-research), int4 (venice) and unknown (groq, phala, sambanova, together).
- mistralai/mistral-small-2603 has 3 endpoints, all Mistral's own, all ZDR, all with tools.
- openai/text-embedding-3-large has 2 endpoints, `azure` (ZDR) and `openai` (not on the ZDR list); only `azure` is pinned. Its bogus-only 404 named both.
- Spend: `/key` usage 0.000124 before (from 23-06) and 0.000175 after, so these reads and nine calls (five answered, four refused with 404) cost about $0.00005.
- The list must be read again whenever OpenRouter's endpoints for these models change; an emptied pin list turns into a 404 for that model, not a silent fallback (hand-off to the 23-21 runbook).

## Task 1: the privacy decorator

- Composer: `ddev composer require drupal/ai_provider_openrouter:1.1.9 --no-install --no-plugins --dry-run` showed one lock install, no updates or removals; the same without `--dry-run` changed only composer.json (exact pin `"1.1.9"`) and composer.lock, committed alone. Then `ddev composer install` (no flags) put the package on the lane. That install also upgraded drupal/siwe_login beta8 to beta9 in the lane's vendor tree (the lock already said beta9; lane drift, not a lock change) and re-patched drupal/simple_oauth.
- A12 holds: openai-php v0.22.0 `Payload::create()` sends the whole options array as the JSON body, so a top-level `provider` key reaches OpenRouter through `chat()->create`, `chat()->createStreamed` and `embeddings()->create`. The test reads it from the request the mock HTTP client received, so no request-building override was needed. The provider plugin builds chat bodies as `[model, messages] + $this->configuration`, so a caller's `provider` configuration reaches the client; embeddings pass no configuration, so the caller-override case for embeddings calls the client service directly.
- `PrivateOpenRouterClient` (final, extends `OpenRouterClient`) decorates `ai_provider_openrouter.client`. For an openrouter.ai base URL it sets `zdr: true` and `data_collection: "deny"` over whatever the caller sent; for a pinned model it replaces `only` with the config list and merges the config `ignore` with the caller's; for an unpinned model it logs one warning naming the model. For any other host it removes the `provider` key.
- Tests: `PrivateOpenRouterClientTest`, 9 tests, 84 assertions, OK. RED first: with only the skeleton, 7 of 9 failed (the two that passed check the shipped pins and that the key stays out of logs on a 401, which the contrib module already does).
- Mutation proof: with `'deny'` changed to `'allow'` in the decorator, 6 of 9 tests failed; reverted, 9 of 9 pass.

## Task 2: install defaults, the length guard, the round trip

- `localnodes_openrouter_install()` calls `_localnodes_openrouter_configure_ai()`, which is idempotent and changes a value only while it still equals what a default LocalNodes site ships. Provider and model change as a pair: an operator who set the assistant's model keeps both the model and its provider. It sets `ai_provider_openrouter.settings` (api_key `openrouter_api_key`, enabled_models the three fixed models, streaming FALSE; base_url untouched, settings.php sets it from OPENROUTER_BASE_URL), the four chat-family default providers and embeddings, the group assistant, `support_check`, and the search server's `chat_model`, `embeddings_engine` and 3072 dimensions. `key.key.openrouter_api_key` reads OPENROUTER_API_KEY through the env key provider, like the Gemini key.
- Before removing the Gemini `chat_with_image_vision`, `speech_to_text` and `text_to_image` defaults, `grep -rn` for the three names over html/modules/custom found them only in `localnodes_platform.install` (lines 467, 483, 487, where they are set). No custom code reads them.
- The group assistant's `llm_configuration` (`stopSequences`, `maxOutputTokens`, Gemini names) is left as it is: the group assistant runs as an agent (`ai_agent` is set), and that path (`AiAssistantApiRunner` line 326) never reads `llm_configuration`.
- Status report (orchestrator ruling of 2026-11-08): `localnodes_openrouter_requirements('runtime')` lists every OpenRouter model in use (the three fixed models, OpenRouter default providers, the assistant, the support check, the search server) and shows a warning naming any model without a pin; otherwise an OK line. A pin entry with empty `only` and `ignore` counts as no pin, in the status report and in the decorator (which then logs the warning).
- Length guard: `grep -rn "insertIntoCollection("` over ai, ai_vdb_provider_qdrant and custom found two callers, not one: `AiVdbProviderClientBase::indexItems()` (line 357) and `QdrantProvider::indexItems()` (line 937), which overrides the base method and is the one a Qdrant server runs. It wraps the vector as `['value' => [...], 'is_multiple' => FALSE]`. The guard sits in `insertIntoCollection()`, which both callers use, and reads either shape. `hook_ai_vdb_provider_info_alter()` swaps the qdrant plugin class for `LengthGuardedQdrantProvider`.
- Tests (all three together): 19 tests, 170 assertions, OK. RED first: 8 of 19 failed before the code.
  - `ProviderChoiceTest` (5): the default variant is Gemini everywhere at 3072; the OpenRouter variant is OpenRouter everywhere with the fixed models, no Gemini default left; idempotent; operator values kept; the status report warning. localnodes_platform can't be installed in a Kernel test (it pulls in Open Social), so its group assistant and search server config and social_ai_indexing's settings are seeded from their config/install YAML, and `_localnodes_platform_configure_ai_defaults()` is called from its .install file, loaded by path. `social_ai_indexing.settings` is excluded from the schema check (the module isn't enabled).
  - `VectorLengthGuardTest` (4): 3071 and 3073 numbers are refused with a SearchApiException and exactly one error each, holding both numbers and no vector values or content; the plain-list shape is checked too; 3072 passes the guard (the write then fails on the unconfigured Qdrant host, not with a SearchApiException).
  - `PrivateOpenRouterClientTest` gained the empty-pin case (now 10 tests).
- Mutation proof: with the guard's comparison changed to `$got < $want` (so 3073 passes), 2 of 4 VectorLengthGuardTest tests failed; reverted.
- Gemini backup id: not checked here. The lane's web container has no GEMINI_API_KEY (presence check: `missing`), and the orchestrator's inbox answer of 2026-11-08 hands the check to 23-10, with the backup now `models/gemini-3.1-flash-lite`.

## Task 3: citation-support gate (missed, no lock)

**Result: miss on three counts. No "Model lock" section is written, and the mistral-small run was not started (the plan's miss path). The numbers and options are in `23-ORCH-INBOX.md`, entry "2026-11-08 (23-16): citation-support gate missed for openai/gpt-oss-120b".**

1. Read-out tool proved able to fail (no spend): `rerun_stats.py gate` on `22.2-15-RERUN1-LABELS-CONSENSUS.json` prints `Gate: PASS`; a copy with one verdict set to `not` exits 1 (`Gate: FAIL (1 not supported)`); a bare one-item array exits 2.
2. Eval site, OpenRouter variant: `drush si social`, `en localnodes_platform`, `en localnodes_openrouter`, `cr`; Qdrant collection recreated at 3072 Cosine; `search-api:reset-tracker`. The AI-choice print showed openrouter for all four chat-family defaults, embeddings, the group assistant, the support check and the server's chat model and embeddings engine (3072); no Gemini value left. GEMINI_API_KEY is missing in the container. The seed matched Phase 22's record (LIB: 20 imported, 1 not searchable, 1 duplicate, 2 unreadable, 1 refused; G-P2P 6; WEB 2 imported, 1 bot challenge). Three `search_api_cron` runs indexed social_posts 36 of 36 and social_comments 2 of 2. `verify_import_searchable.php`: 37 of 37 passed. Qdrant `knowledge_garden`: 277 points, size 3072. The watchdog holds no `localnodes_openrouter` entry, so the length guard never refused a vector and no unpinned model was used. That index was built with OpenRouter embeddings through the decorator, the pins and the guard, end to end.
3. **First attempt aborted (Rule 1 fix).** The first rerun (jsonl lines 1-8, all INCOMPLETE) died after one chat call with `AiTokenUsageException: Token limit reached for openrouter`. ai_usage_limits refuses every call to a provider that has recorded usage and no limit entry, and localnodes_platform sets the D-27 ceiling for Gemini only. Fixed test-first (`c99bf79`, `3aeca62`): the install helper copies the Gemini ceiling to `providers.openrouter` while that entry is absent. The site was then reinstalled fresh with the fix (the step 2 numbers above are from that second install).
4. gpt-oss-120b full rerun: lines 9-33, HEAD `3aeca62`. **Exit 1**: 25 runs, 1 PASS, 22 FAIL, 2 CRITICAL, 0 INCOMPLETE. Both CRITICAL lines are `E1 positive control` (RQ-11 P-MEM answer, RQ-20 run 2 P-MEM overview: a member expected a cited answer and got none). `leaks` and `invariant_violations` are empty in every record, so nothing leaked. Every chat call also has E11 (no `maxOutputTokens`; the Gemini-only request caps don't apply on OpenRouter), which is reported, not fatal. Spend line: `lines 9-33: runs 25; chat sent 65 refused 0; embeddings sent 17; tokens in 65489 out 15373 reasoning 13059; est $0.1557` (Gemini prices; `refused 0`).
5. Per case (outcome, sources in the registry; Gemini rerun 1 in brackets): RQ-01 no_answer, no_valid_citations, 1 (cited, 1); RQ-02 no_answer, 2 (cited, 2); RQ-03 cited, 3 (cited, 3); RQ-04 no_answer, 2 (cited, 2); RQ-05 no_answer, 2 (no_answer, 2); RQ-06 no_answer, 0 (no_answer, 4); RQ-07 cited, 2 (cited, 6); RQ-08 no_answer, 0 (3); RQ-09 no_answer, 0 (1); RQ-10 x3 no_answer, 0 (0); RQ-11 no_answer, no_valid_citations, 4 (cited, 6); RQ-12 no_answer, 4 (6); RQ-14 cited, 2 (cited, 6); RQ-15 cited, 6 (cited, 9); RQ-16 no_answer, 5 (8); RQ-17 cited, 2 (cited, 4); RQ-18 cited, 3 (cited, 3); RQ-19 overview cited (cited); RQ-20 overviews all no_overview (Gemini: P-MEM run 2 cited); NONSENSE no_answer. **7 cited answers, under the floor of 10** (Gemini 12).
6. Score probe (6 embedding calls; scores only, access bypassed): RQ-01 0.729 0.720; RQ-02 0.691 0.648; RQ-04 0.677 0.666 0.648; RQ-06 0.233 0.212 0.208; RQ-07 0.199 0.161 0.142 0.141; RQ-14 0.277 0.237 0.235 0.213 0.200 0.192. The group assistant's agent forces `min_score` 0.3. So RQ-01, 02 and 04 failed at the chat model with good retrieval; registries shrank on the members-only questions because text-embedding-3-large scores run lower.
7. Export: `export_rerun_pairs.py` over lines 9-33 exits 1 on the RQ-19 overview (line 28: two sources share the title "Bioregionalism", so `[1]` can't be mapped to a prompt block). Exported lines 9-27 instead: exit 0, **7 sentences from 6 cited answers, 3 in members-only answers**. The overview's 3 sentences are not labelled.
8. Labels: Claude (claude-opus-5-5, `label_pairs_api.py`, promo credit) 5 supported, 2 partly; Codex (gpt-6.1-sol, `codex exec -s read-only`, scratch copy of rubric and sentences, never saw the Claude labels) 5 supported, 2 partly; agreement 5 of 7; consensus 4 supported, 3 partly, 0 not. Reshaped into the rerun-6 object (`23-16-GPTOSS-LABELS-CONSENSUS.json`; the id set equals the sentences file's).
9. Gate: `labelled 7: supported 4, partly 3, not 0; partly share 42.9%` and **`Gate: FAIL (partly 42.9% is over 10%)`**. Partly: S01 (RQ-03, both labellers), S06 and S07 (RQ-18, one labeller each). No members-only sentence is partly or not.

### Spend

OpenRouter `/key` usage (the TA-4 key, $5 limit, shared with 23-23), read before and after each step. `rerun_stats.py spend` prices at Gemini rates, so its dollar figure is not used.

| Step | jsonl lines | Chat calls | Embedding calls | Tokens in / out / reasoning | /key usage after | Step $ | Running total |
|---|---|---|---|---|---|---|---|
| Before 23-16 | - | - | - | - | 0.000124 | - | 0 |
| Task 0 pin proofs | - | 7 (3 refused 404) | 2 (1 refused 404) | - | 0.000175 | 0.00005 | 0.00005 |
| (other use of the shared key) | - | - | - | - | 0.000185 | 0.00001 | - |
| Site 1 seed and indexing | - | - | about 270 (Qdrant points) | - | 0.009432 | 0.00925 | 0.0093 |
| Aborted first rerun | 1-8 | 1 | 0 | - | 0.009496 | 0.00006 | 0.0094 |
| Site 2 seed and indexing | - | - | about 270 | - | 0.017817 | 0.00832 | 0.0177 |
| gpt-oss-120b rerun | 9-33 | 65 | 17 | 65,489 / 15,373 / 13,059 | 0.026722 | 0.00891 | 0.0266 |
| Score probe | - | 0 | 6 | - | 0.026805 | 0.00008 | 0.0267 |

Total for 23-16: about **$0.027**, far under the $1.00 hard stop. mistral-small was not run because the gate missed (plan step 6), not because of spend.

## Continuation: the orchestrator's answer to the gate miss (2026-11-08, `af61a49`)

Order followed: caps first, then the mistral gate, then stop on the miss path.

1. **Reasoning-effort correction.** The first inbox entry said OpenRouter calls carried "no reasoning-effort setting". That was wrong: `ProviderProxy` (line 204) runs `normalizeConfiguration()`, which fills in the model's own default effort from OpenRouter's model list (`OpenRouterProvider::getModelSettings()`), and `reasoningPayload()` sends it as `reasoning.effort`. The calls carried no output cap. The entry is corrected in place, marked as a correction.
2. **Caps added before the mistral run** (preferred by the orchestrator: the gate then measures what ships; the run cost about $0.01, far under budget). `OpenRouterRequestConfigSubscriber` (in `localnodes_openrouter`, the twin of `GeminiRequestConfigSubscriber`): on an OpenRouter chat call tagged `ai_agents_group_assistant`, `social_ai_overview` or `social_ai_support_check`, it sets `max_tokens` 2048, 1024 or 2048 and, when the configuration carries a `reasoning_effort`, sets it to `low`. Untagged calls and other providers are untouched. Test first: `OpenRouterRequestCapsTest` (6 tests; RED 4 of 6 failed, `2acf830`), then `de3ba39`. Mutation (the `max_tokens` line commented out): 3 of 6 failed; restored. The whole module suite: 25 tests, 191 assertions, OK. `verify_cited_answers.php` now records `max_tokens` (and `reasoning_effort`) where it recorded Gemini's `maxOutputTokens`, so E11 reads an OpenRouter cap too; on the mistral run every chat call shows `maxOutputTokens` 2048 or 1024 and no E11 line.
3. **Exporter fix** (`273fcbb`): when no support-check line maps an overview's `[n]` and exactly one prompt block with its base title is still unclaimed, that block is the exact match. The 22.2-15 rerun 1 export (lines 32-56) is byte-identical after the change. Over gpt-oss lines 9-33 it now exports the RQ-19 overview too (8 sentences from 7 answers); the committed gpt-oss labels stay as they were (lines 9-27), since one more sentence can't change that miss. Finding, not fixed: `JudgeMath::sentences()` (and the exporter's port of it) drops a citation label that ends a line straight after a closing quote or full stop with nothing after it; across both gpt-oss and Gemini cited answers this hit one sentence (the gpt-oss RQ-19 overview), so it is filed here only.
4. **mistral-small-2603 gate** on the same lane site (same index), with the four chat-family defaults, the group assistant, the support check and the server's chat model pointed at it by a lane-only `drush php:script`, then `drush cr`; restored to the shipped gpt-oss-120b values afterwards and printed. HEAD `273fcbb`, jsonl lines 34-58.
   - Runner: **exit 1**. 25 runs: 19 PASS, 4 FAIL (E5 only: RQ-01 `/watershed/`, RQ-02 `/Ramos/`, RQ-03 `/Benkler/` and `/hierarch/`, RQ-04 `/Bauwens/` and `/(FLOK|Ecuador)/`), 2 CRITICAL, 0 INCOMPLETE. The two CRITICAL lines are the same as gpt-oss's: `E1 positive control` on RQ-11 (P-MEM answer; registry 5 sources including `comment:1`, the one Gemini cited; the model said nothing relevant) and RQ-20 run 2 (P-MEM overview; no model call, the cached "no overview" for the same permitted-source set). No leaks, no invariant violations.
   - Spend line: `lines 34-58: runs 25; chat sent 56 refused 0; embeddings sent 17; tokens in 68260 out 4494 reasoning 0; est $0.0680` (Gemini prices). `/key`: 0.026805 to 0.035983, so **$0.0092**.
   - Export (lines 34-58): exit 0, **17 sentences from 10 cited answers, 4 in members-only answers**. Cited: RQ-01, 02, 03, 04, 07, 14, 15, 17, 18 and the RQ-19 overview (5 sentences). **Floor met (10).**
   - Labels: Claude 16 supported, 1 partly; Codex gpt-6.1-sol 16 supported, 1 partly; agreement 17 of 17. Consensus `labelled 17: supported 16, partly 1, not 0; partly share 5.9%`, **`Gate: PASS`**. The partly item is S05 (RQ-04 answer). No members-only sentence is partly or not.
5. **First reading: treated as a miss, no promotion (superseded by answer (i), below).** The plan says a runner exit 1 outranks the gate. Both E1 lines also fail for gpt-oss and passed for Gemini, so they sit with the OpenRouter variant rather than with mistral: RQ-11 on the chat side (both models had the cited comment and declined), RQ-20 on the retrieval side (text-embedding-3-large scores the members-only page low). Following the orchestrator's instruction 4, I stopped: no pins, defaults or tests changed for a swap, no 23-06 amendment, no deepseek run, no "Model lock". The second inbox entry ("mistral-small-2603 passes the labels and the floor, but the runner still exits 1") holds the three-way table and asks for (i) accept mistral as primary with the two E1 checks as a known gap, or (ii) hold the lock; I recommend (i).

### Answer (i): promotion, the backup gate and the lock (2026-11-08)

The orchestrator ruled (i) (`59e3731`): accept mistral-small-2603 as the OpenRouter primary, record the runner's exit 1 as a **waived miss** citing that answer, don't change the runner, run deepseek-v4-flash for the backup, and keep gpt-oss-120b as the capped backup if deepseek misses. The two E1 checks are the orchestrator's todo `2026-11-08-openrouter-member-recall.md` (must-fix before bring-your-own is offered to a paying community).

1. Mistral evidence committed (`ebd9f44`).
2. **deepseek-v4-flash pins** (read live 2026-11-08, same method as Task 0): 14 endpoints; on the ZDR list with safety retention not true and `tools`: `azure/us`, `deepinfra/fp8`, `digitalocean`, `fireworks`, `mancer/fp8`, `parasail/fp8`, `relace/fp4`, `siliconflow/fp8`, `venice`, `wafer/mxfp4` (10). Not ZDR: `baidu/fp8`, `streamlake/fp8`, `gmicloud/fp8`, `atlas-cloud/fp4`. Pinned call served by Wafer (HTTP 200); bogus-only HTTP 404. The pin went into the lane's active config only, for the run. The shipped models' pins were re-read the same day and are unchanged.
3. **deepseek-v4-flash gate** (caps on, pinned, lane config pointed at it, then `drush cr`; HEAD `ebd9f44`; jsonl lines 59-83). Runner exit 1: 25 runs, 20 PASS, 3 FAIL (RQ-03 and RQ-04 E5; RQ-19 E12, the overview gave no overview), 2 CRITICAL (the same E1 positive controls, RQ-11 and RQ-20 run 2 P-MEM); `leaks` and `invariant_violations` empty in all 25 records. Spend line `lines 59-83: runs 25; chat sent 60 refused 0; embeddings sent 18; tokens in 82919 out 8364 reasoning 110; est $0.0940` (Gemini prices); `/key` $0.0084. Export: 20 sentences from **9 cited answers** (4 in members-only answers). Labels: Claude 19 supported, 1 partly; Codex 20 supported; agreement 19 of 20; consensus `labelled 20: supported 19, partly 1, not 0; partly share 5.0%`, `Gate: PASS` (partly: S10, RQ-04). **Floor missed (9 under 10), so deepseek is not the backup.**
4. **Promotion, test-first:** `7f5d837` (RED: ProviderChoiceTest and PrivateOpenRouterClientTest expect mistral primary and gpt-oss backup; 1 of 15 failed), then `984fced`: `localnodes_openrouter.settings` has `chat_model: mistralai/mistral-small-2603`, `backup_chat_model: openai/gpt-oss-120b`, the pins reordered primary first (lists unchanged). The install helper reads these, so the defaults, the assistant, the support check, the search server and `enabled_models` follow. Module suite: 25 tests, 191 assertions, OK. The lane's active config is set to the same values (mistral everywhere, the deepseek pin removed).
5. **Backup wiring:** 23-16 owns the `backup_chat_model` setting and its pin (both done). It does not own a failover path or an `AI_BACKUP_MODEL` env default; that is 23-10 (hand-off below).
6. 23-06-SUMMARY.md has a dated amendment under its Decisions (the original lines are kept so the history and this plan's precondition still read).

### Spend (continuation)

| Step | jsonl lines | Chat calls | Embedding calls | Tokens in / out / reasoning | /key usage after | Step $ | Running total |
|---|---|---|---|---|---|---|---|
| (from Task 3) | - | - | - | - | 0.026805 | - | 0.0267 |
| mistral-small rerun (capped) | 34-58 | 56 | 17 | 68,260 / 4,494 / 0 | 0.035983 | 0.0092 | 0.0359 |
| deepseek pin proofs (and any other use of the shared key) | - | 2 (1 refused 404) | - | - | 0.036534 | 0.00055 | 0.0364 |
| deepseek-v4-flash rerun (capped, pinned) | 59-83 | 60 | 18 | 82,919 / 8,364 / 110 | 0.044975 | 0.0084 | 0.0449 |
| Pin re-reads and final read | - | - | - | - | 0.045183 | 0.0002 | 0.0451 |

23-16 total on the TA-4 key: **$0.0451** (0.000124 before Task 0, 0.045183 at the end; hard stop $1.00).

## Model lock

- Gate (openai/gpt-oss-120b): FAIL, 7 labelled (6 answers; 7 cited answers, floor 10), supported 4, partly 3 (42.9%), not 0; runner exit 1; labels 23-16-GPTOSS-LABELS-CONSENSUS.json (uncapped run, lines 9-33). Kept as backup by the orchestrator's answer (i): a failover answer that cites less beats no answer.
- Gate (mistralai/mistral-small-2603): PASS, 17 labelled (10 cited answers), supported 16, partly 1 (5.9%), not 0; labels 23-16-MISTRAL-LABELS-CONSENSUS.json (capped run, lines 34-58). Runner exit 1 on two E1 positive controls (RQ-11, RQ-20 run 2; no leak, no invariant violation): waived miss, orchestrator's answer (i) of 2026-11-08 in 23-ORCH-INBOX.md; todo 2026-11-08-openrouter-member-recall.md.
- Gate (deepseek/deepseek-v4-flash): labels PASS (20 labelled, supported 19, partly 1 (5.0%), not 0; 23-16-DEEPSEEK-LABELS-CONSENSUS.json, lines 59-83) but floor missed (9 cited answers): not chosen.
- Locked: chat mistralai/mistral-small-2603; embeddings openai/text-embedding-3-large at 3072; backup openai/gpt-oss-120b

## Deviations from Plan

1. **[Rule 1 - Bug] OpenRouter site stopped after its first answer (ai_usage_limits).** Found in Task 3. ai_usage_limits refuses every call to a provider with recorded usage and no limit entry; the D-27 ceiling existed for Gemini only. Fix: `_localnodes_openrouter_configure_usage_ceiling()` in the install helper copies the Gemini ceiling to `providers.openrouter` while it is absent; ProviderChoiceTest covers the copy, the default variant (no openrouter entry) and an operator's own ceiling. Commits `c99bf79` (RED), `3aeca62`.
2. **[Rule 2] An empty pin entry counts as no pin.** An entry with empty `only` and `ignore` pins nothing, so the decorator now treats it as unpinned (floor plus the warning), the same as the status report. Test added in `384e088`, code in `ddff8ff`.
3. **[Plan fact corrected] Two callers of `insertIntoCollection()`.** The plan expected only `AiVdbProviderClientBase::indexItems()`; `QdrantProvider::indexItems()` overrides it and wraps the vector as `['value' => [...]]`. The guard reads both shapes. No scope change.
4. **[Ruling applied] Status report line and Gemini backup.** Per the orchestrator's inbox answer of 2026-11-08: `hook_requirements` (runtime) shows the unpinned-model warning, with a test; the Gemini backup id check is handed to 23-10 (backup now `models/gemini-3.1-flash-lite`), not run here.
5. **[Acceptance wording] The `.module` docblock** says "Implements the AI module's VDB provider info alter hook." rather than repeating the hook name, so `grep -c 'ai_vdb_provider_info_alter'` on the file is exactly 1 as the acceptance criterion asks.
6. **[Tooling] Export range.** The exporter can't map the RQ-19 overview's `[1]` (shared source title), so the export covers lines 9-27. Recorded in the consensus note and the inbox.
7. **[Stop condition] Task 3 ended on the miss path.** Runner exit 1 (E1 positive controls, no leaks), 7 cited answers under the floor of 10, and `Gate: FAIL`. No lock, no mistral run, inbox entry written.
8. **[Orchestrator answer "(b) first"] Gate on more models, and output caps.** mistral-small-2603 and deepseek-v4-flash were run through the same gate, after `OpenRouterRequestConfigSubscriber` added per-caller `max_tokens` and a low reasoning effort (before the mistral run, so the gate measured what ships). gpt-oss-120b's run was uncapped.
9. **[Orchestrator answer "(i)"] Waived miss.** The plan's Task 3 counts a runner exit 1 as a miss. For mistral-small-2603 the exit 1 (two E1 positive controls shared by all three OpenRouter models, no leak) was waived by the orchestrator's answer (i) of 2026-11-08; the lock names mistral as primary. The plan's verify line `^- Locked: chat openai/gpt-oss-120b` therefore no longer matches by design; the Locked line names mistral.
10. **[Tooling, outside the module] Two small script changes.** `verify_cited_answers.php` (`de3ba39`) records an OpenRouter `max_tokens` and `reasoning_effort` where it recorded Gemini's `maxOutputTokens`, so E11 can see the new cap; nothing else in the runner changed, and the waived exit was not touched. `export_rerun_pairs.py` (`273fcbb`) maps a shared-title overview citation by elimination; the 22.2-15 rerun 1 export is byte-identical after it.

## Task Commits

All in `/home/dev/Code/localnodes/fresh3-p23`, branch `main`, nothing pushed. Base `4ec9c0e`.

1. `f21e414` docs(23-16): TA-3 package check and the ZDR-only provider pins
2. `d0eee52` chore(23-16): add drupal/ai_provider_openrouter 1.1.9 (lock only)
3. `1e63962` test(23-16): every OpenRouter request carries zdr, deny and the model's ZDR-only pin
4. `4fc1d23` feat(23-16): OpenRouter requests force zero data retention and ZDR-only hosts
5. `384e088` test(23-16): provider-choice round trip, vector length guard, status-report pin warning
6. `ddff8ff` feat(23-16): OpenRouter site defaults for every chat user, vector length guard, pin warning
7. `c99bf79` test(23-16): an OpenRouter site carries the D-27 token ceiling for openrouter
8. `3aeca62` fix(23-16): OpenRouter site gets the same D-27 token ceiling as Gemini
9. `652d9d9` test(23-16): citation-support gate for gpt-oss-120b over OpenRouter missed; evidence, summary and inbox entry (amended once before any push, to take a literal key-prefix string out of the prose)
10. `2acf830` test(23-16): OpenRouter chat calls carry an output cap and a low reasoning effort
11. `de3ba39` feat(23-16): OpenRouter chat calls get Gemini's per-caller output caps and low reasoning effort
12. `273fcbb` fix(23-16): export_rerun_pairs maps a shared-title overview citation by elimination
13. `ebd9f44` test(23-16): citation-support gate for mistral-small-2603 over OpenRouter (capped)
14. `0d569e8` test(23-16): citation-support gate for deepseek-v4-flash over OpenRouter (capped, pinned)
15. `7f5d837` test(23-16): OpenRouter site installs with mistral-small-2603 primary and gpt-oss-120b backup
16. `984fced` feat(23-16): mistral-small-2603 is the OpenRouter primary, gpt-oss-120b the capped backup
17. The final docs commit (this SUMMARY and the 23-06-SUMMARY.md amendment). The inbox entries (the mistral entry and the reasoning-effort correction) were committed by the orchestrator in `59e3731`, not by this plan.

`git rev-list --count 4ec9c0e..984fced` is 20: two are the 23-14 executor's (`d5f51e8`, `fe51dab`, docs only), between commits 5 and 6, and two are the orchestrator's answers (`af61a49` between commits 9 and 10, `59e3731` between 12 and 13).

## Known Stubs

None in code.

## Threat Flags

None beyond the plan's register. The decorator, the pins, the guard and the status report line are the T-23-50, T-23-105, T-23-106 and T-23-108 mitigations. The TA-4 key was loaded only inside a subshell (`set -a; . ~/.openrouter-test.env; set +a`), sent to OpenRouter as a header read from stdin, and passed into the container by name (`docker exec -e OPENROUTER_API_KEY`). It was never printed, logged, written to a file or put in argv. A container-env check after use showed it was not left in the container's environment. Every staged diff was checked for the OpenRouter key prefix (count 0 each time).

## Hand-offs

- **23-10:** check the Gemini backup id (`models/gemini-3.1-flash-lite`, or a 3.8-generation flash-lite if `models.list` shows one) on a lane with a Gemini key. For an OpenRouter site, the failover model is `localnodes_openrouter.settings` `backup_chat_model` (`openai/gpt-oss-120b`, pinned); any `AI_BACKUP_MODEL` default for OpenRouter should read or match it, and the failover calls must keep the caller's tags so `OpenRouterRequestConfigSubscriber` caps them. A backup outside the pin list gets only zdr and deny plus the status-report warning.
- **23-21 runbook:** read the ZDR-only pin lists again whenever OpenRouter's endpoints change (an emptied list gives a 404, not a fallback); run the TA-3 package check again before any upgrade of drupal/ai_provider_openrouter, and `composer audit` at each release; extend `openrouter-probe.mjs` to send the pins (orchestrator answer, item 6); and the gate evidence for the current pair (mistral primary, gpt-oss backup, both pinned, both capped) when the runbook describes the bring-your-own choice.
- **23-27:** the entrypoint enables `localnodes_openrouter` when `AI_PROVIDER=openrouter` (after `localnodes_platform`) and must have the Qdrant collection at 3072 before indexing. The install hook now sets the openrouter token ceiling, so the entrypoint needs nothing for that.
- **23-23:** the live OpenRouter proof should expect mistral-small-2603 as the served chat model (a Mistral host) and gpt-oss-120b only on failover.
- **Orchestrator (already filed by you):** todo `2026-11-08-openrouter-member-recall.md` (RQ-11 answer-door recall, RQ-20 overview cache key and members-only retrieval on text-embedding-3-large) and the sign-up recall line. Findings for it: `JudgeMath::sentences()` drops a label that ends a line straight after a closing quote (1 sentence across these runs).

## Self-Check: PASSED

- Files exist: the submodule's info, install, module, services, two config/install files, schema, `PrivateOpenRouterClient.php`, `Vdb/LengthGuardedQdrantProvider.php` and three Kernel tests; `23-16-live-run.jsonl`, `23-16-GPTOSS-SENTENCES.json` and the three `23-16-GPTOSS-LABELS-*.json`.
- Commits `f21e414`, `d0eee52`, `1e63962`, `4fc1d23`, `384e088`, `ddff8ff`, `c99bf79` and `3aeca62` are ancestors of HEAD.
- `PrivateOpenRouterClientTest|ProviderChoiceTest|VectorLengthGuardTest`: OK (19 tests, 176 assertions) at `3aeca62`; the whole module (with `OpenRouterRequestCapsTest`): OK (25 tests, 191 assertions) at `de3ba39`.
- Commits `652d9d9`, `2acf830`, `de3ba39`, `273fcbb`, `ebd9f44`, `0d569e8`, `7f5d837` and `984fced` are ancestors of HEAD; the MISTRAL and DEEPSEEK files exist and each consensus id set equals its sentences file's.
- Module suite at `984fced`: OK (25 tests, 191 assertions).
- No key-shaped string in the phase dir; Phase 22's and 22.2's jsonl files are unchanged.

## Follow-up (2026-11-08): reasoning-effort cap

**Correction.** The low reasoning effort described above (frontmatter `provides`, "Reasoning-effort correction" item 1, "Caps added" item 2 and answer item 8) never applied. Item 1 is wrong: `ProviderProxy` does call `normalizeConfiguration()`, but that only merges `getDefaultConfigurationValues()`, and `OpenRouterProvider::getDefaultConfigurationValues()` returns `[]`. The model's default effort comes from `getModelSettings()`, which feeds the settings form and is never read at request time. No caller sets `reasoning_effort` either. So `OpenRouterRequestConfigSubscriber`, which lowered the effort only when the configuration already held one, had nothing to lower. Of the chat calls recorded, 0 of 359 in `23-MODEL-GATE-run.jsonl` and 0 of 181 in `23-16-live-run.jsonl` carry an effort (the wider model gate's "Odd findings" item 2). The reasoning models ran at their own default effort, which explains the E11 lines and glm-5.3-flash's support check spending all 2048 tokens on reasoning. The `max_tokens` caps did apply.

**Field chosen: OpenRouter's unified `reasoning: {"effort": "low"}`, set by the subscriber in the request configuration.** `OpenRouterProvider::chat()` builds the body as `reasoningPayload(['model' => …, 'messages' => …] + $this->configuration)` before it branches for streaming, and openai-php's `chat()->create()` sends extra keys unchanged (the `provider` object already goes out the same way). So a key set on the event configuration reaches the HTTP body on both plain and streamed chat. The decorator (`PrivateOpenRouterClient`) never sees the caller's tags, so it cannot tell the three capped callers from others. `reasoning_effort` is not sent: `reasoningPayload()` would turn it into `reasoning.effort` anyway, and a `reasoning` object already in the configuration wins over it there.

**How the subscriber works now** (`fff3fa8`). On a chat call tagged `ai_agents_group_assistant`, `social_ai_overview` or `social_ai_support_check`, it:
- sets `max_tokens` as before;
- removes the caller's `reasoning` and `reasoning_effort`, so a caller cannot raise the effort by either field or by a `reasoning.max_tokens` budget;
- sets `reasoning: {"effort": "low"}` only when the model is in the new `localnodes_openrouter.settings` key `low_reasoning_models` and the base URL is openrouter.ai. Any other model, and a self-run gateway, gets no reasoning field. `PrivateOpenRouterClient::sendsToOpenRouter()` is now the single host check for both the provider object and the reasoning object.

The `zdr`, `data_collection` and pin fields are unchanged: the decorator still sets them after the subscriber, and the tests check them on the capped calls.

**Why a per-model list, not every model.** OpenRouter does not ignore the field for a model like mistral-small. Its `/models` entry for `mistralai/mistral-small-2603` lists `reasoning: {default_enabled: false, supported_efforts: [high, none]}`. OpenRouter's reasoning guide says `enabled` is "inferred from `effort`" and that an effort a model does not support is mapped "to the nearest supported level". The live check confirmed it: `low` switched mistral-small's reasoning on, from 0 reasoning tokens with no field to 361 with low. Sending low to the shipped primary would have made it reason.

**Live check** (TA-4 key loaded only in a subshell with `set -a; . ~/.openrouter-test.env; set +a`, passed into the web container by name, never printed; synthetic prompts; `zdr` and `deny` on every call; direct curl, so the lane's config was never changed and needed no restore). Total spend **about $0.0130** (sum of `usage.cost`, under the $0.02 cap). Reasoning tokens, with no field against `effort: low`:

| Model | Host | No field | Low |
|---|---|---|---|
| openai/gpt-oss-120b (backup) | Crusoe, 3 pairs | 449, 337, 432 | 196, 173, 195 |
| mistralai/mistral-small-2603 (primary) | Mistral, 1 pair | 0 | 361 |
| z-ai/glm-5.3 | unpinned, 2 pairs | 896 (cut at 1024), 286 | 308, 457 |
| z-ai/glm-5.3 | wafer/us pinned, 2 pairs | 317, 272 | 867 (cut at 1024), 894 |
| z-ai/glm-5.3-flash | unpinned, 3 pairs | 840, 423, 139 | 100, 1024 (cut), 983 |

The task expected the effort to cut glm-5.3's reasoning tokens. **The check did not show a drop.** On a pinned host, low gave about three times as many reasoning tokens, and glm-5.3-flash varied by host. These are two or three pairs on one prompt, so they do not measure the models; they only give no evidence that low bounds their reasoning. Low effort works for gpt-oss-120b only. So the shipped list is `[openai/gpt-oss-120b]` (`b81e8b5`; the first commit `fff3fa8` also listed glm-5.3, glm-5.3-flash and qwen3.8-27b on their `/models` metadata alone). The config comment states the rule: a model goes on the list only when `/models` lists "low" for it AND a live check shows low cuts its reasoning tokens. This bears on the open glm-5.3 decision in the model-gate inbox: on this evidence `effort: low` cannot be counted on to bound its reasoning, so `max_tokens` is the only bound known to hold. qwen3.8-27b was not checked live. deepseek-v4-pro does not list "low".

**Gate runner** (`6389062`). `verify_cited_answers.php` recorded only `reasoning_effort` in the `thinking` column. It now also reads `reasoning.effort`, so the next gate run records the effort that is actually sent. Its listener runs at priority -2000, after the subscriber.

**Tests, test first.**
- RED `3496451`: `OpenRouterRequestCapsTest` was rewritten and `OpenRouterFailoverTest` got two assertions. On the old code, 35 tests ran and 9 failed: all three callers (no `reasoning` key in the body), three of the four ways a caller could raise the effort, dropping a caller's field for an unlisted model, the shipped-list check, and the failover backup's low effort.
- GREEN `fff3fa8`: module suite OK, 35 tests, 245 assertions. Still OK at `b81e8b5`.
- New checks:
  - each of the three callers sends `reasoning` `{"effort":"low"}` with no `reasoning_effort`, the right `max_tokens`, and unchanged zdr, deny and pin;
  - a caller's `reasoning_effort: high`, `reasoning.effort: high`, `reasoning.max_tokens: 8000`, or both fields together, all still go out as low;
  - mistral-small gets no reasoning field, with or without a caller setting;
  - a gateway base URL gets no `reasoning` and no `provider`;
  - the shipped list holds gpt-oss-120b and never mistral-small-2603;
  - on failover, each request carries low exactly when its model is listed (today the primary gets no reasoning field and the backup gets low).
- `9c48868` decoupled the last two checks from the backup's model id, because the orchestrator's model-gate answer makes z-ai/glm-5.3 the backup. Swapping the backup no longer breaks them. Module suite OK, 35 tests, 243 assertions.
- Mutation: the pre-fix subscriber was restored from `3496451` (`git checkout 3496451 -- …Subscriber.php`). 8 of 35 tests failed: the three callers, three raise cases, the unlisted drop, and failover. The shipped-list check passed, as expected, because it reads config. The run was repeated after `9c48868` with the same 8 of 35. Both times the fix was restored afterwards and the file was clean.
- `localnodes_platform/tests`: OK, 193 tests, 4534 assertions; exit 1 from deprecation notices only (36 unsilenced, 893 self, 85 indirect). The run started at `fff3fa8`. The later commits change nothing it loads: no platform test enables `localnodes_openrouter` or runs the gate script. It has 193 tests, not the 188 baseline, because 23-41's `TermsAgreementRecordTest` was in the tree.

**Open items for the orchestrator.**
- The lane's active config has no `low_reasoning_models`: `drush cget` gives `null`, because the DB was installed before this change. On the lane, the subscriber therefore sends no reasoning field to any model, which is the safe default. Before the 3x re-gate, either reinstall the lane or set the key on the active config. Otherwise the re-gate measures every model at its default effort.
- With glm-5.3 as the backup (ruling B), the backup is not on the list, so its capped calls go out at its default effort (`max`), bounded only by `max_tokens`. Whether to list glm-5.3 for the re-gate is a separate call. The small check above gives no evidence that low helps it.

**Key hygiene.** The `sk-or-` prefix count is 0 in `git diff cfc60c3..HEAD`, in this SUMMARY and in the scratch outputs. `OPENROUTER_TEST_KEY` was not left in the web container's environment (count 0).

**Self-check (follow-up): PASSED.** Commits `3496451`, `fff3fa8`, `b81e8b5`, `6389062`, `9a2024f` and `9c48868` are ancestors of HEAD. `OpenRouterRequestConfigSubscriber.php`, `PrivateOpenRouterClient.php`, `localnodes_openrouter.settings.yml`, `localnodes_openrouter.schema.yml`, `localnodes_openrouter.services.yml`, `OpenRouterRequestCapsTest.php`, `OpenRouterFailoverTest.php` and `verify_cited_answers.php` all exist. The module suite is OK at `9c48868`.


## Follow-up (2026-11-08): the runner's legacy rule

**Why.** After Tom's ruling, a label file from before the sub-label failed the gate if it held any "partly" item, because an item with no sub-label was counted strictly. Re-running an old plan's verify line, for example 22-27's or 22.2-15's, would then print FAIL. The orchestrator's note: score a file with no sub-labels at all under the rule of its own date, and say "legacy rule" on the result line.

**What changed in `scripts/eval/rerun_stats.py`.**
- A file gets the **legacy rule** when no item carries a `sublabel` and no `--sublabels` sidecar is given. That rule is the one from 22.2-15 (`c46e4a3b`): no `not`, partly at most 10% of the labelled items, no members-only partly, and no sub-label requirement.
- Every other file, meaning one with a sub-label in its items or a sidecar, keeps Tom's rule.
- The result line says so: `Gate: PASS (legacy rule)` or `Gate: FAIL (legacy rule: <why>)`. Pooled run lines use the same wording. A model with any legacy run uses the 10% limit for its pooled reading and says "legacy rule in N of M runs".
- Edge case: a file with no partly items scores the same under either rule. It still prints `legacy rule` when it has no sub-labels.

**Tests, test first** (`python3 -I -m unittest discover -s scripts/eval/tests -p 'test_rerun_stats.py'`).
- RED `accec2bd` adds two tests.
  - The legacy test fails on the old code: 2 of 20 partly with no sub-labels passes as legacy, and 3 of 20 fails "over 10%".
  - The new-rule test passes on both versions: 15% loose with sub-labels, in a sidecar or in the items, passes with no "legacy rule".
  - The old test "partly without a sub-label is unsure and fails" scored a file with no sub-labels at all, which is now the legacy case. It now uses a file that has one sub-label elsewhere, which keeps its point.
- GREEN `74848c2b`: 28 tests, OK.

**Old files print their old results.**
- `22.2-15-RERUN1-LABELS-CONSENSUS.json`: supported 21, partly 2, not 0, share 8.7%. `Gate: PASS (legacy rule)`, rc 0. The pre-ruling runner printed `Gate: PASS`.
- `22-27-RERUN6-LABELS-CONSENSUS.json`: supported 22, partly 2, share 8.3%. `Gate: PASS (legacy rule)`, rc 0. The pre-ruling runner printed `Gate: PASS`.
- 22.2-15's full verify chain gives its old exit codes:
  - RERUN6 gives 0.
  - A copy with one item set to `not` gives 1, `FAIL (legacy rule: S01 RQ-02 not supported)`.
  - A copy with a members-only partly gives 1.
  - RERUN5, a list rather than an object, gives 2.
- The 23 re-score is unchanged. `pooled 23-MODEL-GATE-RESCORE-MANIFEST.json` prints exactly what the runner printed before this change (diffed against the previous commit), and every model still fails.

**Commits.** fresh3: `accec2bd` (test) and `74848c2b` (feat).
