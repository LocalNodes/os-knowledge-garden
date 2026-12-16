# API Coverage — drupal/ai 1.5 and Gemini (plus Open Social 13.1's API surfaces)

> Full coverage by default. Opt-outs are explicit, reasoned decisions.

Phase 22.2, written by the planner on 2026-11-07. INTEGRATE rows are built or kept in plans 22.2-06 to 22.2-13. Each OPT-OUT row gives its reason.

| capability | decision | reason |
|---|---|---|
| Gemini single embeddings (embedContent) for indexing and search | INTEGRATE | |
| Gemini batch embeddings (batchEmbedContents, EmbeddingsCollectionInterface) | INTEGRATE | |
| Gemini chat (generateContent) for the assistant and the AI overview | INTEGRATE | |
| Gemini error mapping, including the 429 RetryInfo retry delay | INTEGRATE | |
| Chat token-usage reporting (ai_usage_limits totals, TokenTally) | INTEGRATE | |
| drupal/ai 1.5 chatbot request contract (chat_processor_plugin) | INTEGRATE | |
| drupal/ai guardrails (ai_guardrail, ai_guardrail_set, InputLengthLimit) | INTEGRATE | |
| ai_agents guardrail_set on the group_assistant agent | INTEGRATE | |
| Standalone drupal/ai_search (backend, RagTool, embedding strategies) | INTEGRATE | |
| drupal.org GitLab API, read only (MR !102 on #3570907) | INTEGRATE | |
| Reranking (drupal/ai rerank operation, Search API AI reranker processor) | OPT-OUT | D-10: Gemini has no rerank operation, and the processor reranks one index, not our merged Solr + Qdrant hybrid list |
| Embeddings token-usage reporting | OPT-OUT | not available: drupal/ai 1.5.2's EmbeddingsOutput carries no token usage, so the throttle counts embedding calls locally instead |
| ai_logging request and response logging | OPT-OUT | D-04 and D-11: it stores prompts and answers; installed as code by ai 1.5.2, never enabled |
| ai_observability on the platform | OPT-OUT | D-11: stays a DDEV-only tracer (Phase 22, 22-19) |
| ai 1.5 split-out modules (content suggestions, translate, validations) | OPT-OUT | not needed yet: ai_content_suggestions, ai_translate, ai_validations and field_widget_actions come as code with ai 1.5.2, not enabled, no use case in this phase |
| Open Social GraphQL 5 API (social_graphql, graphql_oauth) | OPT-OUT | criterion 3: experimental API that nothing of ours reads |
| Open Social event stream / webhooks (social_eda) | OPT-OUT | criterion 3: needs a closed Kafka dispatcher; Phase 36 design input only |
| BigBlueButton meeting API (meeting_api_bbb) | OPT-OUT | criterion 3: needs a BBB server we'd have to run; alpha, outside security coverage |
