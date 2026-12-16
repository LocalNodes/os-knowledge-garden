---
phase: 23-self-serve-onboarding
plan: 10
subsystem: ai-failover
status: complete
completed: 2026-11-08
tags: [ai, failover, AiExceptionEvent, openrouter, gemini, zdr, d-21, onb-07]

requires:
  - phase: 23-06
    provides: "Backup models per AI choice (amended 2026-11-08: OpenRouter backup openai/gpt-oss-120b; Gemini backup models/gemini-3.1-flash-lite)"
  - phase: 23-08
    provides: "settings.php localnodes_ai_backup (provider, model) from AI_BACKUP_PROVIDER / AI_BACKUP_MODEL, each key only when set"
  - phase: 23-16
    provides: "localnodes_openrouter.settings backup_chat_model and its ZDR-only pin; OpenRouterRequestConfigSubscriber caps keyed on the caller's tag"
provides:
  - "AiFailoverSubscriber (service localnodes_platform.ai_failover_subscriber): chat-only, same-provider, once-only failover on drupal/ai's AiExceptionEvent"
  - "OpenRouter's 429 and 5xx recognised as rate limit and request error (ai_provider_openrouter 1.1.9 reports them as AiResponseErrorException)"
  - "Test module localnodes_ai_failover_test (ThrowingTestProvider, FixedTestProvider)"
  - "OpenRouterFailoverTest: real provider stack, proves the backup keeps the caller's cap and gets its own ZDR pin"
affects: [23-21, 23-23, 23-27]

requirements-completed: [ONB-07]

tech-stack:
  added: []
  patterns:
    - "Failover by forced output on AiExceptionEvent; the backup call goes back through ProviderProxy so every tag-keyed subscriber and the provider's privacy decorator apply"
    - "Loop guard by request tag (localnodes_failover), not by state"

key-files:
  created:
    - html/modules/custom/localnodes_platform/src/EventSubscriber/AiFailoverSubscriber.php
    - html/modules/custom/localnodes_platform/tests/src/Kernel/AiFailoverSubscriberTest.php
    - html/modules/custom/localnodes_platform/tests/modules/localnodes_ai_failover_test/localnodes_ai_failover_test.info.yml
    - html/modules/custom/localnodes_platform/tests/modules/localnodes_ai_failover_test/src/Plugin/AiProvider/ThrowingTestProvider.php
    - html/modules/custom/localnodes_platform/tests/modules/localnodes_ai_failover_test/src/Plugin/AiProvider/FixedTestProvider.php
    - html/modules/custom/localnodes_platform/modules/localnodes_openrouter/tests/src/Kernel/OpenRouterFailoverTest.php
  modified:
    - html/modules/custom/localnodes_platform/localnodes_platform.services.yml

key-decisions:
  - "Gemini backup chat model: models/gemini-3.1-flash-lite, confirmed listed by the live models.list check (coordinator, fresh3-p222 lane, 2026-11-08); the only 3.8-generation flash-lite listed is a TTS model"
  - "OpenRouter failover model: openai/gpt-oss-120b, equal to localnodes_openrouter.settings backup_chat_model; no default is coded, the per-site env sets it (23-21 / provisioning)"
  - "OpenRouter's 429 and 5xx fail over: matched by openai-php's RateLimitException / ServerException in the previous chain of AiResponseErrorException; other response errors (e.g. 402, no credit) do not"
  - "A backup model equal to the failed model is skipped and logged once"
  - "The backup runs with its own model defaults; the caller's provider configuration (e.g. an agent's temperature) is not copied. Output caps come back through the caller's tags"

duration: 40min    # approx.: first code ledger 13:36Z, last suite run about 14:05Z, plus reading before the ledger
actuals:
  tokens: 10679    # chars/4 over the plan's code diff (git diff fe534b7..2ecafb2), SUMMARY excluded
  tasks: 2
  commits: 5       # MEASURED: git rev-list --count fe534b7..HEAD before the docs commit
plan_head_before: fe534b70db78d91010f35649a3182e00893aad23
plan_head_after: 2ecafb233bc02d1e9b78614cd9a85a11ff07f782
---

# Phase 23 Plan 10: AI failover Summary

**A chat that fails with a quota, rate-limit or request error is now answered once by the site's backup model on the same provider (ONB-07, D-21). Embeddings never fail over, a backup on another provider is refused, and a failed backup leaves the original error. Through the real OpenRouter stack, a 429 on mistral-small-2603 is answered by gpt-oss-120b with the caller's output cap (2048), zero data retention and gpt-oss-120b's own ZDR-only pin list. On the way, the build found that OpenRouter's rate limits never reached drupal/ai's rate-limit class, and fixed that inside the subscriber.**

## What was built

- `AiFailoverSubscriber` listens to `AiExceptionEvent` (dispatched by `ProviderProxy` under its class name). It acts only when all of these hold:
  - the operation is `chat` and no other subscriber has set a forced output;
  - the request does not carry the `localnodes_failover` tag;
  - the exception is `AiQuotaException`, `AiRateLimitException` or `AiRequestErrorException`, or an `AiResponseErrorException` caused by openai-php's `RateLimitException` (429) or `ServerException` (5xx);
  - `Settings::get('localnodes_ai_backup')` has both `provider` and `model`;
  - the backup provider is the provider that failed (otherwise: refused, one warning per request);
  - the backup model is not the model that failed (otherwise: skipped, one warning per request).
- It then calls the backup provider's `chat()` through `ai.provider` with the same input, the backup model, and the caller's tags plus `localnodes_failover`. It sets the answer as the forced output, so the proxy returns it to the caller. One notice is logged with provider, models and exception class.
- If the backup throws, the subscriber logs one warning with both exception classes and leaves the event alone, so the caller gets the original exception (class and message).
- Logs never carry the input or an exception message (the messages can echo the input). The test asserts this against a chat text placed inside the exception message.

## Live backup-id check (closed)

Run by the coordinator, not by this executor, per the orchestrator's answer in `23-ORCH-INBOX.md` (2026-11-08, the 23-10 entry). No Gemini key was used or seen here.

- Method: one `ddev exec` in the fresh3-p222 lane's web container, where the key already lives. It sent `GET v1beta/models?pageSize=1000` and printed only the `name` values containing "flash-lite". The key was never loaded or printed. p222 was started for the check and stopped again.
- Listed ids: `models/gemini-flash-lite-latest`, `models/gemini-2.5-flash-lite`, `models/gemini-3.1-flash-lite-preview`, `models/gemini-3.1-flash-lite`, `models/gemini-3.1-flash-lite-image`, `models/gemini-3.5-flash-lite`, `models/gemini-3.8-flash-lite-tts`.
- Rule (orchestrator ruling, 2026-11-08): use a 3.8-generation flash-lite if one is listed, otherwise `models/gemini-3.1-flash-lite`. The only 3.8 id is a TTS model, not a chat model.
- Result: the Gemini backup stays **`models/gemini-3.1-flash-lite`**, confirmed listed.
- Note: `models/gemini-3.5-flash-lite` also exists. The coordinator is flagging it to the orchestrator; it was not used here.
- The Gemini primary (`models/gemini-3.8-flash`, `localnodes_platform.install` line 461) differs from this backup, so a Gemini failover goes to a different model and a different per-model quota.

## Tests

- `AiFailoverSubscriberTest` (group phase23, 22 tests): tracer (rate-limited chat returns the backup text, calls are primary then backup); each of quota, rate limit and request error; caller tags kept on the backup and `localnodes_failover` added; one notice without the chat text; OpenRouter-mapped 429 and 503; embeddings never fail over; a failed backup leaves the original error; a `localnodes_failover` request is not failed over; a cross-provider backup is refused and logged once over two calls; no setting, provider only, model only and empty values do nothing; response error, 402 response error, unsafe prompt, bad request and setup failure are left alone; a backup equal to the failed model is skipped and logged once.
- `OpenRouterFailoverTest` (group phase23, 1 test, real provider stack, mocked HTTP): 429 on the primary `chat_model`; backup = `backup_chat_model`; second request body has the backup model, `max_tokens` 2048 (caller tag `ai_agents_group_assistant`), `zdr: true`, `data_collection: deny`, and `provider.only` equal to the backup's configured pin.
- Mutation check (each guard proved to fire): removing the chat-only check fails the embeddings case; removing the tag guard fails the double-failure and already-failover cases; removing the same-provider check fails the cross-provider case. The file was restored after each.
- Gemini caps: covered by the tag test (the backup request carries the caller's tag into `PreGenerateResponseEvent`, which `GeminiRequestConfigSubscriber` keys on). There is no Gemini HTTP-level failover test; no Gemini double exists on this lane.
- Suites at the end (on `2ecafb2`, lane fresh3-p23):
  - `html/modules/custom/localnodes_platform/tests`: `OK (173 tests, 4375 assertions)` (baseline 151; +22 from AiFailoverSubscriberTest). The runner exits 1 on deprecation notices only: 36 unsilenced `explode(): Passing null` notices in LocalNodesEmailTest and OnlineOnlyCommunityTest (social_swiftmail, the same notice 22.2-03 recorded), plus core, Open Social and Group self/indirect notices. None comes from 23-10 code.
  - `html/modules/custom/localnodes_platform/modules/localnodes_openrouter`: `OK (26 tests, 200 assertions)`, exit 0 (baseline 25; +1 OpenRouterFailoverTest).

## TDD Gate Compliance

- Task 1: RED `7712a40` (6 errors: the original exception reached the caller), GREEN `8dbbdd2` (6 tests OK). Tracer verify re-run at the gate: exit 0, 6 tests.
- Task 2: RED `5180030` (3 of 22 failed: OpenRouter-mapped 429 and 503, same model; the real-stack test failed with `AiResponseErrorException: Request rate limit has been exceeded.`), GREEN `175848f` (23 tests, 74 assertions OK). The plan's own Task 2 guards passed at RED because Task 1 built them; the mutation check above stands in for their RED.
- Suite regression: the first full-suite run (173 tests, 52 errors, all the missing `ai.provider` service) was the RED for `2ecafb2`; GuidePageTest plus AiFailoverSubscriberTest then passed (34 tests, 172 assertions), and the full suites were re-run.

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 1 - Bug] OpenRouter rate limits and outages never failed over**
- **Found during:** Task 2 (code read, then the real-stack test)
- **Issue:** ai_provider_openrouter 1.1.9 sends chat through openai-php. On HTTP 429 openai-php throws `RateLimitException` ("Request rate limit has been exceeded."), on 5xx `ServerException`. The provider only checks the message for "Too Many Requests" or "You exceeded your current quota", so both become `AiResponseErrorException`. With the plan's three classes, an OpenRouter site would never fail over.
- **Fix:** the subscriber also accepts an `AiResponseErrorException` whose previous chain holds one of those two openai-php classes (matched by name, no new dependency). Other response errors, such as 402 (no credit on the same account), stay alone.
- **Files modified:** AiFailoverSubscriber.php, AiFailoverSubscriberTest.php, OpenRouterFailoverTest.php
- **Commit:** `5180030` (RED), `175848f` (GREEN)

**2. [Rule 2 - Missing guard] A backup equal to the failed model**
- **Found during:** Task 2
- **Issue:** the 23-06 ruling first named the Gemini primary's own id as its backup. A failover to the same model hits the same limit and doubles the call.
- **Fix:** same provider and same model means skip, logged once per request.
- **Commit:** `175848f`

**3. [Rule 1 - Bug] The new service broke 52 kernel tests in the module suite**
- **Found during:** the end-of-plan run of `localnodes_platform/tests`
- **Issue:** GuidePageTest, LocalNodesBrandingTest, LocalNodesEmailTest, LocalNodesEmailWeb3Test, OrganizerWelcomeFooterTest and OrganizerWelcomeTest enable `localnodes_platform` without the `ai` module, so the container failed to build: `The service "localnodes_platform.ai_failover_subscriber" has a dependency on a non-existent service "ai.provider".`
- **Fix:** `@?ai.provider` and a nullable constructor argument; no provider manager means no failover. On a site, `ai` is a hard dependency of `localnodes_platform`, so this changes nothing there.
- **Files modified:** AiFailoverSubscriber.php, localnodes_platform.services.yml
- **Commit:** `2ecafb2`

### Other changes from the plan text

- **Test provider split:** with the same-provider rule, the backup must be on the throwing provider itself, so `ThrowingTestProvider` is model-keyed (primary model throws, backup model answers). `FixedTestProvider` is the "other provider" that must never be called.
- **Extra test file** `localnodes_openrouter/tests/src/Kernel/OpenRouterFailoverTest.php`: the 23-16 hand-offs asked for proof that caps and pins apply to the backup, which needs the real OpenRouter stack.
- **Notice content:** the plan says "provider ids and the exception class only". The notice also names the two model ids (not content), which the operator needs to read it.
- **No `AI_BACKUP_MODEL` default in code.** The plan truth "with no backup configured the subscriber does nothing" holds. The hand-off "any default must equal backup_chat_model" moves to whoever sets the env per site (see Hand-offs).

## Decisions Made

- Gemini backup: `models/gemini-3.1-flash-lite` (confirmed by the live check above).
- OpenRouter backup: `openai/gpt-oss-120b`, equal to `localnodes_openrouter.settings` `backup_chat_model`. The subscriber reads only `localnodes_ai_backup`; it does not read the OpenRouter config.
- The backup call does not copy the failed request's provider configuration. The backup runs with its own model defaults (for gpt-oss-120b this includes its reasoning setting, which the caps subscriber lowers to "low"). A caller setting such as an agent's temperature is not carried over. Output caps come back through the caller's tags.

## Open items

- None for the live check (closed above).
- Upstream `ai`'s own `AiExceptionEventSubscriber` logs the exception message on the `ai` channel at error level, before and regardless of failover. Not changed here; a provider message that echoes input would land in dblog through it.

## Hand-offs

- **23-21 (runbook):**
  - Set the backup per site. OpenRouter sites: `AI_BACKUP_PROVIDER=openrouter`, `AI_BACKUP_MODEL=openai/gpt-oss-120b` (must equal `backup_chat_model`; change both together). Gemini sites: `AI_BACKUP_PROVIDER=gemini`, `AI_BACKUP_MODEL=models/gemini-3.1-flash-lite`. Never a backup on the other provider: it is refused and logged.
  - No provisioning step sets these today (23-08 maps them into settings.php only), so a new site has no failover until they are set. Either the runbook sets them by hand or the provisioning workflow sets them from the AI choice, with a contract test that reads `localnodes_openrouter.settings.yml` `backup_chat_model`.
  - Log lines to look for: `AI chat failed over: …` (notice), `AI failover failed: …`, `AI failover refused: …`, `AI failover skipped: …` (warnings), channel `localnodes_platform`.
  - When upgrading ai_provider_openrouter, re-check how it maps 429 and 5xx (the subscriber relies on openai-php's `RateLimitException` / `ServerException` being the previous exception).
  - `models/gemini-3.5-flash-lite` also exists (coordinator flag); any switch is the orchestrator's call.
- **23-23 (live OpenRouter proof):** expect gpt-oss-120b only on failover. Failover fires on 429 and 5xx, not on 402 (no credit on the account) or other response errors. A forced failover is not needed live; `OpenRouterFailoverTest` covers it with the real stack and a mocked 429.
- **23-27 (entrypoint / compose):** no change needed for failover; the subscriber lives in `localnodes_platform`, always enabled. If 23-27 or the provisioning workflow gives `AI_BACKUP_MODEL` a default for OpenRouter sites, it must equal `backup_chat_model` (`openai/gpt-oss-120b`). docker-compose already passes `AI_BACKUP_PROVIDER` and `AI_BACKUP_MODEL` through (23-08).

## Threat model

- T-23-32 (cross-provider disclosure): mitigated; same-provider rule in code, refused and logged, `testCrossProviderBackupIsRefused` and the mutation check.
- T-23-33 (failover loop): mitigated; `localnodes_failover` tag guard, `testFailedBackupLeavesOriginalError`, `testFailoverRequestIsNotFailedOverAgain` and the mutation check.
- T-23-SC (composer): no package change.
- No new endpoints or trust boundaries. The backup request leaves the site only to the provider the organizer already chose, with that provider's privacy pins.

## Self-Check: PASSED

- FOUND: the six created files listed under key-files.
- FOUND (ancestors of HEAD): `7712a40`, `8dbbdd2`, `5180030`, `175848f`, `2ecafb2`.
