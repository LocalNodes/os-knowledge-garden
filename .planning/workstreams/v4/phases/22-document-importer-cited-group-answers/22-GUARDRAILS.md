# 22-GUARDRAILS: Drupal AI guardrails and the token ceiling (D-27)

Written by 22-33 on 2026-11-05. Tom's direction (2026-11-05): use Drupal AI's own guards where they fit. This file records what the installed modules provide and what has shipped.

**Update 2026-11-08 (Phase 22.2, plan 22.2-09):** the re-run after the drupal/ai bump happened in Phase 22.2, not Phase 20. drupal/ai is now 1.5.2 and ai_agents 1.3.5, the InputLengthLimit guardrail set ships on both AI surfaces, and the todo (`.planning/todos/pending/2026-11-05-rerun-22-33-guardrails-after-ai-bump.md`) now points at 22.2. The sections below keep the 2026-11-05 text as history, each with a dated 22.2 note under it.

## Installed drupal/ai

**Current (composer.lock on 2026-11-08, Phase 22.2-09):**

| Package | Version | Source reference |
|---------|---------|------------------|
| drupal/ai | 1.5.2 | 1.5.2 |
| drupal/ai_agents | 1.3.5 | 1.3.5 |
| drupal/ai_search | 1.3.0-alpha6 | 1.3.0-alpha6 (standalone, since 22.2-06) |
| drupal/ai_usage_limits | dev-1.0.x | 3b81dc97db7383539564e6a51690a445146aff34 |

- `InputLengthLimit` (`input_length_limit`) is present in `html/modules/contrib/ai/src/Plugin/AiGuardrail/`. On 1.5.2 it measures only the last user message, unless `scan_all_user_messages` is set (`Guardrail/UserMessageSelectionTrait`). We leave that setting out.
- `InputInterface::setGuardrailSet()` and `getGuardrailSet()` are deprecated since ai 1.4.0 (removed in 2.0.0). Our code uses `addGuardrailSet()` and `getGuardrailSets()`.
- ai_agents 1.3.5 has the `guardrail_set` key on `ai_agents.ai_agent.*`, applied by `AiAgentEntityWrapper` through `ai.guardrail_helper`.

**As of 2026-11-05** (history, before the bump). From composer.lock on 2026-11-05:

| Package | Version | Source reference |
|---------|---------|------------------|
| drupal/ai | dev-1.3.x | 3178fbc9118d299d59134b03440398c0bcb4764b |
| drupal/ai_agents | dev-1.3.x | edbc20ff5ecf38d5bed4102a1217d10d76d34732 |
| drupal/ai_usage_limits | dev-1.0.x | 3b81dc97db7383539564e6a51690a445146aff34 |

- Guardrail framework: present. The `ai_guardrail` and `ai_guardrail_set` config entities, `GuardrailsEventSubscriber` (applies a set found on the input at the pre-generate and post-generate events), `InputInterface::setGuardrailSet()`, and the `ai.guardrail_helper` service.
- Guardrail plugins in `html/modules/contrib/ai/src/Plugin/AiGuardrail/`: `RegexpGuardrail` (`regexp_guardrail`) and `RestrictToTopic`. **InputLengthLimit: absent.** Moderation and SensitiveContentStream are absent too.

## Token ceiling (ai_usage_limits)

Shipped and active on fresh installs:
- `localnodes_platform` depends on `ai_usage_limits`. `localnodes_platform_install()` calls `_localnodes_platform_configure_ai_usage_limits()`, which sets `providers.gemini` to 30,000,000 on all five counters (input, output, total, cached, reasoning) with `enable_limits: true`, and `retention_days: 30`. It writes only when `providers.gemini` is absent, so a change made at /admin/config/ai/usage_limits survives.
- `AiCeilingIndexingSubscriber` (localnodes_platform) turns the ceiling into a SearchApiException for index runs. A run on a `search_api_ai_search` server whose embeddings provider is at its ceiling stops at `INDEXING_ITEMS`, before the backend deletes old vectors or embeds anything; a run that crosses the ceiling stops at its next embeddings call. search_api's cron and post-request catches log it and keep the items tracked.
- Query paths degrade on their own catches: the hybrid search's vector leg falls back to the keyword leg, related content returns nothing, the RAG tool fails closed (`search_failed`), the overview returns `{"summary_html": null}`, and the chatbot shows the assistant's error message.

Not covered by ai_usage_limits: per-user, anonymous and per-IP caps (it has none), and embeddings tokens (it counts chat output only). Those stay as flood control and length checks in social_ai_indexing (22-31 overview, 22-32 chatbot), active on any drupal/ai version.

Existing instances (Cascadia and any redeploy) don't run hook_install again: enabling `ai_usage_limits` and running the helper there is part of the D-27 deploy note for Tom. The DDEV dev site has it enabled and configured (2026-11-05).

## Overview guardrail

**Shipped (22.2-09, 2026-11-08).** The set `localnodes_ai_requests` and its guardrail `localnodes_input_length` are in `html/modules/custom/social_ai_indexing/config/optional/`:
- `ai.ai_guardrail.localnodes_input_length`: `guardrail: input_length_limit`, `max_length: 2000`, `use_tokens: false`, a plain violation message. No `scan_all_user_messages` or `check_all_messages` key (the name differs between 1.4.11 and 1.5.2, and both default to off).
- `ai.ai_guardrail_set.localnodes_ai_requests`: `stop_threshold: 1`, `pre_generate_guardrails: { plugin_id: [localnodes_input_length] }`, `post_generate_guardrails: { plugin_id: [] }`. The empty `plugin_id` list stays: `AiGuardrailSet::getPostGenerateGuardrails()` reads `['plugin_id']` with no check.
- Both carry `dependencies.enforced.module: [social_ai_indexing]`.

**The D-12 layout.** The overview's user message used to carry every source excerpt, so a 2,000-character limit would have stopped nearly every overview. `AiOverviewService` now sends the sources in the system prompt: `SYSTEM_PROMPT` (the rules, with the fence rule) first, then the "Sources." header and the labelled blocks, each fenced with `PermissionAwareRagTool::FENCE_OPEN` and `FENCE_CLOSE`. The user message is only `Search query: <query>`, plus `RETRY_NOTE` on the one retry. So the guardrail measures the query, which 22-31 already caps at 300 characters in the controller. Titles still go through `stripFences()` and the whitespace collapse, excerpts through `excerpt()`. `GuardrailAttachTest` pins it: `testRealisticOverviewPasses` (12 sources, over 6,000 characters of text, passes), `testLongUserTurnStops` (a 2,000-plus character user turn is stopped before the provider), `testSourcesNotInUserTurn`, and `testHostileSourceStaysFenced` (injection text and fence markers in a title and a body stay in their fence or on their label line).

`AiOverviewService::chat()` loads the set (`AiGuardrailSet::load()`) and, when it exists, calls `$input->addGuardrailSet($set)`. drupal/ai's GuardrailsEventSubscriber applies it at the pre-generate event. 22-31's 300-character check in the controller still runs first, before any paid call, and stays.

History (2026-11-05): the hook-up shipped then, and the guardrail config was deferred because drupal/ai dev-1.3.x had no InputLengthLimit plugin (no config for a missing plugin, T-22-101).

## Chatbot guardrail

**Shipped (22.2-09, 2026-11-08): attach point = the agent's `guardrail_set`.** `ai_agents.ai_agent.group_assistant` (social_ai_indexing config/optional) now has `guardrail_set: localnodes_ai_requests`. ai_agents 1.3.5 applies it in `AiAgentEntityWrapper` on every chat call of the agent loop. On drupal/ai 1.5.2 only user messages are measured, so a long tool result (a RAG search that returns several thousand characters) does not stop an agent run. `GuardrailAttachTest` pins both sides: `testAgentCarriesGuardrailSet`, `testLongToolResultDoesNotStopAgent` and `testLongUserMessageStopsAgent`.

22-32's custom controls stay in place and still run first on the HTTP path: `ChatbotGuardSubscriber`'s 2,000-character limit (413) and its per-member, shared anonymous and per-IP flood caps (429), plus the site-wide ai_usage_limits ceiling above. The guardrail is a second layer, reached only by a message that got past the HTTP guard (a direct call to the agent). At the ceiling, the assistant's chat call surfaces as the assistant's error message ("Something went wrong and I couldn't answer. Wait a moment, then ask again.", 22-21).

`ai_assistant_api.ai_assistant.group_assistant` (localnodes_platform config/install) is unchanged: the assistant has no guardrail key; the agent behind it carries the set.

**Re-run record:** the re-run of 22-33 Tasks 2 and 3 happened in Phase 22.2, plan 22.2-09, on 2026-11-08 (drupal/ai 1.5.2, ai_agents 1.3.5).

**History (2026-11-05): attach point: none found.** Neither YAML was changed then. Checked against drupal/ai dev-1.3.x (3178fbc) and drupal/ai_agents dev-1.3.x (edbc20f):
- No guardrail key in any config schema or source file of `ai_assistant_api`, `ai_chatbot` or `ai_agents`.
- The only callers of `setGuardrailSet()` outside tests were `InputBase` itself and `AiGuardrailHelper::applyGuardrailSetToChatInput()`, which only the `ai_api_explorer` chat form used.
- No contrib patch added one (T-22-102).
