---
phase: 22-document-importer-cited-group-answers
plan: 19
subsystem: ai-model-config
tags: [drupal, php, phpunit, gemini, gemini_provider, composer-patches, hook_requirements, settings.php, github-actions, guardrails, g6, g8, e10, e11, know-03, know-04]
status: complete

requires:
  - phase: 22-03
    provides: in-sync composer.lock and the Locker::getContentHash recompute method
  - phase: 22-05
    provides: localnodes_platform.install hook_install layout (brand palette), localnodes_platform deps
  - phase: 22-16
    provides: agent prompt (ai_agents.ai_agent.group_assistant system_prompt) the assistant now mirrors; AgentLoopTrait; deferred items on the assistant config
provides:
  - "Service social_ai_indexing.gemini_request_config_subscriber (GeminiRequestConfigSubscriber::onPreGenerate): gemini chat tagged ai_agents_group_assistant -> maxOutputTokens 2048, social_ai_overview -> 1024; ThinkingConfig(includeThoughts FALSE, ThinkingLevel::LOW); temperature/topP/topK/responseSchema/responseMimeType removed"
  - "patches/gemini-provider-reset-content-parts.patch (second drupal/gemini_provider entry): $content_parts = [] per message; an empty model turn becomes 'Called <fn> <args JSON>' (GeminiProvider::describeToolCalls(), never empty)"
  - "Assistant config group_assistant: no sampling keys, history_context_length 5, instructions = the 22-16 agent prompt"
  - "Settings $settings['localnodes_ai_data_tier'] ('local' on DDEV; off DDEV 'paid' | 'unpaid' | '') from getenv('GEMINI_KEY_TIER'); $settings['localnodes_demo_module'] = getenv('DEMO_MODULE') ?: 'localnodes_demo'"
  - "hook localnodes_platform_requirements('runtime'): requirement key localnodes_ai_data_tier: OK (paid/local), INFO (demo exempt), ERROR naming GEMINI_KEY_TIER (non-demo, no paid key)"
  - "provision-instance.yml input gemini_key_tier (undeclared|paid|free) + step 'Check Gemini key tier (G8)'; GEMINI_KEY_TIER passed to Coolify; docker-compose passes GEMINI_KEY_TIER into the container"
  - "Kernel tests GenerationConfigTest, DataTierGateTest, ObservabilityDefaultsTest (@group phase22)"
affects: [22-22, 22-27, 22-31, 22-32, 22-33, 23, 24]

actuals:
  tokens: 9718       # chars/4 over the non-.planning diff ledger..HEAD (38,872 chars, 14 files incl. tests; TDD evidence not counted)
  tasks: 3
  commits: 5         # MEASURED: git rev-list --count 3cd1f5a..HEAD before the docs commit. 4 are this plan's; 0a1654f (docs(20)) is a concurrent session's commit.
plan_head_before: 3cd1f5a9f5c1ac5d6036548b043555b97fe77cbc
plan_head_after: 6378811

tech-stack:
  added: []
  patterns:
    - "Per-caller model config at PreGenerateResponseEvent, keyed on the caller tag (llm_configuration never reaches the provider on the agent path)"
    - "12-factor gate: settings.php derives a normalised setting from env (so a public instance can't declare 'local'), hook_requirements() reports it; no entrypoint config:set"
    - "Including settings.php in a Kernel test, in a closure with putenv(), to test env derivation"

key-files:
  created:
    - html/modules/custom/social_ai_indexing/src/EventSubscriber/GeminiRequestConfigSubscriber.php
    - html/modules/custom/social_ai_indexing/tests/src/Kernel/GenerationConfigTest.php
    - html/modules/custom/social_ai_indexing/tests/src/Kernel/DataTierGateTest.php
    - html/modules/custom/social_ai_indexing/tests/src/Kernel/ObservabilityDefaultsTest.php
    - patches/gemini-provider-reset-content-parts.patch
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/.tdd-evidence/22-19-t1-red.json
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/.tdd-evidence/22-19-t1-red-junit.xml
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/.tdd-evidence/22-19-t3-red.json
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/.tdd-evidence/22-19-t3-red-junit.xml
  modified:
    - html/modules/custom/social_ai_indexing/social_ai_indexing.services.yml
    - html/modules/custom/localnodes_platform/config/install/ai_assistant_api.ai_assistant.group_assistant.yml
    - html/modules/custom/localnodes_platform/localnodes_platform.install
    - html/modules/contrib/gemini_provider/src/Plugin/AiProvider/GeminiProvider.php
    - html/sites/default/settings.php
    - composer.json
    - composer.lock
    - docker-compose.yaml
    - .github/workflows/provision-instance.yml
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/deferred-items.md

key-decisions:
  - "G8 mechanism = warn-and-provision, demos exempt (Tom, 2026-11-05): a status-report error plus a provisioning check, NO runtime block; sites whose DEMO_MODULE names a demo module are exempt from both"
  - "Demo exemption reads the entrypoint's effective value: settings.php sets localnodes_demo_module = getenv('DEMO_MODULE') ?: 'localnodes_demo', so unset/empty counts as the default demo and only DEMO_MODULE=none is a real site; a missing setting is not exempt (fail closed)"
  - "Off DDEV only GEMINI_KEY_TIER=paid counts (case/space-insensitive); every other value becomes 'unpaid', so a public instance can't claim 'local'"
  - "ai_observability stays a DDEV-only tracer, not a platform dependency (planner decision); enabled on DDEV for 22-27 with log_input/log_output false"
  - "history_context_length written unquoted (5) per the plan; schema type is string, AiAssistant's typed string property coerces it and the runner casts with (int)"

patterns-established:
  - "Re-applying a changed contrib patch: delete the package folder and run composer install with Mutagen paused; never composer reinstall (composer-patches 1.7.3 removed three packages)"

requirements-completed: [KNOW-03, KNOW-04]

coverage:
  - id: D1
    description: "Every gemini chat request tagged ai_agents_group_assistant leaves with maxOutputTokens 2048 and thinking LOW, social_ai_overview with 1024; no temperature/topP/topK; other calls untouched (G6, E11)"
    requirement: KNOW-04
    verification:
      - kind: integration
        ref: "html/modules/custom/social_ai_indexing/tests/src/Kernel/GenerationConfigTest.php"
        status: pass
    human_judgment: false
  - id: D2
    description: "Assistant config: sampling keys removed, history_context_length 5, instructions mirror the agent prompt; agent-loop suites still green"
    requirement: KNOW-04
    verification:
      - kind: other
        ref: "grep -c 'history_context_length: 5' (1); ! grep -qE '^  (temperature|topP|topK):'; instructions === rtrim(agent system_prompt) via Symfony Yaml"
        status: pass
      - kind: integration
        ref: "scripts/run-phpunit.sh --filter 'GenerationConfigTest|GuardRunnerTest|AgentLeakMatrixTest|LogHygieneTest' -> OK (14 tests, 766 assertions)"
        status: pass
    human_judgment: false
  - id: D3
    description: "gemini_provider content-parts patch registered, applied by composer, lock content-hash only; placeholder text for an empty tool-call turn"
    requirement: KNOW-04
    verification:
      - kind: other
        ref: "composer install log: 'Applying patches for drupal/gemini_provider ... gemini-provider-reset-content-parts.patch'; grep 'content_parts = \\[\\];' GeminiProvider.php; ddev composer validate exit 0; lock diff = 1 line pair"
        status: pass
      - kind: other
        ref: "drush php:script smoke: describeToolCalls() -> 'Called ai_search_rag_search {\"index\":\"social_posts\",\"search_string\":\"meeting\"}' and 'Called a tool.'"
        status: pass
    human_judgment: true
    rationale: "The live effect (no HTTP 400 on loop 2 with the reset, input tokens stop growing per loop) needs a real Gemini call; measured in 22-27"
  - id: D4
    description: "G8 warn-and-provision: settings.php tier/demo derivation, status-report error for a non-demo site without a paid key, demo exemption, no runtime block"
    requirement: KNOW-03
    verification:
      - kind: integration
        ref: "html/modules/custom/social_ai_indexing/tests/src/Kernel/DataTierGateTest.php (8 tests)"
        status: pass
      - kind: other
        ref: "ddev drush core:requirements -> 'Gemini data tier OK Local DDEV'"
        status: pass
    human_judgment: false
  - id: D5
    description: "Provisioning refuses a non-demo site (demo_module=none) unless gemini_key_tier=paid, before any Coolify call"
    requirement: KNOW-03
    verification:
      - kind: other
        ref: "step script extracted from the workflow and run for 5 input pairs: localnodes_demo/undeclared 0, none/undeclared 1, none/free 1, none/paid 0, boulder_demo/free 0"
        status: pass
    human_judgment: true
    rationale: "The workflow was not run (no Coolify calls by rule); the dispatch-time input validation and the Coolify env write are only provable on a real run"
  - id: D6
    description: "ai_observability log_input/log_output FALSE wherever enabled; nothing we ship mentions ai_observability (E10)"
    requirement: KNOW-03
    verification:
      - kind: integration
        ref: "html/modules/custom/social_ai_indexing/tests/src/Kernel/ObservabilityDefaultsTest.php (mutation-checked: both cases fail when log_input is set TRUE / an ai_observability.settings.yml is shipped)"
        status: pass
      - kind: other
        ref: "ddev drush php:eval var_export(log_input)|var_export(log_output) -> false|false"
        status: pass
    human_judgment: false

duration: 20min
completed: 2026-11-05
---

# Phase 22 Plan 19: Gemini caps, content-parts patch, G8 gate, observability defaults Summary

**Gemini chat requests from the group assistant (2048 tokens) and the AI overview (1024) are now capped with thinking set to low and no sampling keys. A composer patch stops gemini_provider resending every earlier message. The G8 gate follows Tom's warn-and-provision choice: a status-report error plus a provisioning-workflow check, with demo sites exempt from both. Tests confirm prompt logging stays off.**

## Performance

- **Duration:** about 20 min
- **Started:** 2026-11-05T07:33:00Z
- **Completed:** 2026-11-05T07:53Z
- **Tasks:** 3 (Task 2 settled by Tom's recorded decision)
- **Files modified:** 14 outside `.planning/` (plus TDD evidence and deferred-items)

## Task 2 decision (G8 data-tier gate)

**Tom chose `warn-and-provision`, demos exempt, on 2026-11-05.** His decision, paraphrased:

> Tom: warn, with demos exempt. Option 2 (a status-report error plus a provisioning check that new sites declare a paid key), but sites with DEMO_MODULE set to a demo (fake content only) are exempt from both, so free-tier demos keep working. Real communities will need a paid key or their own key (ONB-07, Phase 23).

What was built:
1. **Status report.** `localnodes_platform_requirements('runtime')` reports an **error** that names `GEMINI_KEY_TIER` when the site is off DDEV, `GEMINI_KEY_TIER` isn't `paid`, and the site isn't a demo. Paid or local DDEV shows OK. A demo site gets an **info** line saying the check was skipped and why, so the exemption stays visible.
2. **Provisioning.** `.github/workflows/provision-instance.yml` has a new `gemini_key_tier` input (`undeclared`, `paid` or `free`; default `undeclared`). The step "Check Gemini key tier (G8)" runs before any Coolify call. It refuses to provision when `demo_module` is `none` and `gemini_key_tier` isn't `paid`. It passes `GEMINI_KEY_TIER` to the app unless the value is `undeclared`.
3. **No runtime block.** `DataTierGateTest::testNoRuntimeBlock` checks that a Gemini chat or embeddings event on an undeclared tier isn't short-circuited and doesn't throw.

**How the demo exemption reads DEMO_MODULE.** `settings.php` sets `$settings['localnodes_demo_module'] = getenv('DEMO_MODULE') ?: 'localnodes_demo'`. That's the same value and default as `docker/entrypoint.sh` (`DEMO_MODULE="${DEMO_MODULE:-localnodes_demo}"`) and `docker-compose.yaml` (`${DEMO_MODULE:-localnodes_demo}`). So an unset or empty `DEMO_MODULE` counts as the default demo and is exempt. Only `DEMO_MODULE=none`, a blank community site, gets the error. In the workflow, `demo_module` is a required choice, so the exemption applies to every value except `none`. If the setting is missing entirely (say, an old settings.php), the site isn't exempt; the check fails closed.

**How the tier is read.** On DDEV (`IS_DDEV_PROJECT=true`) the tier is `local`. Off DDEV, the value of `GEMINI_KEY_TIER` is trimmed and lowercased. Only `paid` counts. Any other value, including `local`, becomes `unpaid`, so a public instance can't declare itself local. An unset variable stays `''`.

## Rollout checklist for Tom (nothing was deployed; nothing touched Cascadia)

Production rule: none of this reaches an instance until it's redeployed with your OK.
- [ ] **Each instance, before its next deploy:** decide the key tier. If the instance uses a key from a Google Cloud project with billing on, set `GEMINI_KEY_TIER=paid` in Coolify. The variable reaches the container only after the new `docker-compose.yaml` is deployed, because the compose file now passes `GEMINI_KEY_TIER: ${GEMINI_KEY_TIER:-}`.
- [ ] **Cascadia, Boulder, Portland:** check each one's `DEMO_MODULE` in Coolify. If it's unset or names a demo module (`localnodes_demo`, `boulder_demo`, `portland_demo`), the site is exempt and the status report shows an info line, not an error. If it's `none`, the site needs `GEMINI_KEY_TIER=paid`, or the status report shows an error. No answers are blocked either way.
- [ ] **Any caller of `provision-instance.yml`** (the Nuxt onboarding BFF): a non-demo site (`demo_module=none`) must now pass `gemini_key_tier=paid`. A dispatch that leaves it out gets `undeclared` and is refused for `none`. Demo dispatches are unaffected.
- [ ] **Shared key:** the workflow passes the single `secrets.GEMINI_API_KEY`. Declaring `paid` is an assertion that this key's Cloud project has billing on. Nothing checks it against Google.

## Residual risk (for Tom)

- **A "demo" site that real people join can still send real members' content to a free key.** The exemption keys on `DEMO_MODULE`, not on what the site actually holds. Every current instance is probably a demo by this definition (unset counts as `localnodes_demo`), so all of them are exempt today. If real members post on one, their posts and documents go to Gemini on whatever key it runs, with only an info line on the status report. The terms rule out the free tier for such content, and for any EEA, Swiss or UK user. Before a demo instance opens to real members, switch it to `DEMO_MODULE=none` with `GEMINI_KEY_TIER=paid` (or the community's own key, ONB-07, Phase 23).
- **An existing non-demo instance on a free key keeps working.** It shows only a status-report error. That's the trade-off you accepted by choosing no runtime block.
- **`paid` is a declaration, not a check.** Nothing verifies billing against Google.

## Accomplishments

- **G6 generation caps (E11).** `GeminiRequestConfigSubscriber` handles PreGenerateResponseEvent at priority 0, for provider `gemini` and operation `chat` only. It sets `maxOutputTokens` from the caller's tag, as an int, and `thinkingConfig` with `ThinkingLevel::LOW`. It removes `temperature`, `topP`, `topK`, `responseSchema` and `responseMimeType`. Untagged calls, other providers and embeddings are left byte-identical.
- **Assistant config cleanup.** The assistant config no longer claims a temperature it can't send. `history_context_length` is 5 (it was '20'), and `instructions` is the 22-16 agent `system_prompt`, checked byte-equal with Symfony Yaml. This closes both 22-16 deferred items.
- **Content-parts patch (pitfall 16).** `$content_parts = [];` now resets at the top of each message. A model turn with no text gets a non-empty line from `describeToolCalls()`, for example `Called ai_search_rag_search {"index":"social_posts","search_string":"meeting"}` (smoke-tested with drush), and `Called a tool.` if there are no tools. The patch applies cleanly to pristine upstream d77b529 after the existing chat_with_tools patch.
- **composer.lock.** Only the content-hash line changed, from `b2f6c5b0…` to `09856cdc…`, recomputed with `Composer\Package\Locker::getContentHash()`. The same method reproduced HEAD's hash from HEAD's composer.json first. `ddev composer validate --no-check-publish --no-check-all` exits 0. No `composer update` was run.
- **E10.** `ObservabilityDefaultsTest` boots with `ai_observability` and `localnodes_platform` (and their dependencies) enabled. It checks that `log_input`, `log_output` and both `otel_spans_store_*` settings are FALSE after install. It also scans everything we ship (custom modules minus tests, settings.php, the entrypoint) for any mention of `ai_observability`. On DDEV, `ddev drush php:eval` with var_export printed exactly **`false|false`**, after `ddev drush en ai_observability -y`. The module stays enabled on DDEV for 22-27.

## Task Commits

1. **Task 1: generation caps, assistant config, content-parts patch.** RED `b05e6fe` (test), GREEN `cce8478` (feat)
2. **Task 2: Tom's G8 decision.** Recorded above. No code, no commit.
3. **Task 3: G8 gate and observability defaults.** RED `8f48271` (test), GREEN `6378811` (feat)

`0a1654f` (docs(20)) landed between them from a concurrent session. It isn't this plan's.

## TDD Gate Compliance

- **Task 1 RED:** `GenerationConfigTest::testGroupAssistantIsCapped` failed on its planned assertion: `maxOutputTokens` was 1024, not 2048, because nothing capped the request. `testOverviewIsCapped` failed with no `thinkingConfig`. `testOtherCallsAreUnchanged` passed, as it should. `gsd-tools check tdd-red-evidence` gave `RED_EVIDENCE_OK` (`.tdd-evidence/22-19-t1-red.json` plus the JUnit XML). GREEN: `OK (3 tests, 109 assertions)`.
- **Task 3 RED:** all 7 gate tests in `DataTierGateTest` failed on planned assertions: `function_exists('localnodes_platform_requirements')` was false, and the settings were null. `RED_EVIDENCE_OK` (target `testNonDemoSiteWithoutPaidKeyIsAnError`). `testNoRuntimeBlock` and both `ObservabilityDefaultsTest` cases pass by construction: warn-and-provision adds no block, and the contrib defaults are already false. They're guards, so I mutation-checked them after GREEN. With `log_input` set TRUE in setUp and a temporary `localnodes_platform/config/install/ai_observability.settings.yml`, both cases failed ("log_input is FALSE. Failed asserting that true is false" and "…ships no ai_observability config"). Then I reverted. GREEN: `OK (13 tests, 800 assertions)` for DataTierGateTest, ObservabilityDefaultsTest and GenerationConfigTest.
- The runner exits 1 on deprecation notices even when tests pass, so every result above is read from the `OK (` line.

## Files Created/Modified

- `social_ai_indexing/src/EventSubscriber/GeminiRequestConfigSubscriber.php`: the per-caller caps.
- `social_ai_indexing/social_ai_indexing.services.yml`: registers `social_ai_indexing.gemini_request_config_subscriber`.
- `localnodes_platform/config/install/ai_assistant_api.ai_assistant.group_assistant.yml`: the cleanup above.
- `patches/gemini-provider-reset-content-parts.patch`, `composer.json` (second `drupal/gemini_provider` entry) and `composer.lock` (content-hash only).
- `html/modules/contrib/gemini_provider/src/Plugin/AiProvider/GeminiProvider.php`: this file is tracked in git from an old commit, despite `.gitignore`. I updated it to the patched output so the repo copy matches what composer installs.
- `html/sites/default/settings.php`: the tier and demo settings, next to the Gemini key override and before the DDEV include.
- `localnodes_platform/localnodes_platform.install`: `localnodes_platform_requirements()`.
- `docker-compose.yaml`: `GEMINI_KEY_TIER: ${GEMINI_KEY_TIER:-}`.
- `.github/workflows/provision-instance.yml`: the input, the check step, the env write and a summary row.
- Three Kernel tests, the TDD evidence files, and a 22-19 section in `deferred-items.md`.

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 2 - Missing critical] GEMINI_KEY_TIER couldn't reach the container**
- **Found during:** Task 3
- **Issue:** Coolify env vars enter the `opensocial` container only through the compose `environment:` map, the same way `GEMINI_API_KEY` and `DEMO_MODULE` do. Without an entry there, `getenv('GEMINI_KEY_TIER')` would always be empty off DDEV, and every non-demo instance would show the error forever.
- **Fix:** added `GEMINI_KEY_TIER: ${GEMINI_KEY_TIER:-}` to `docker-compose.yaml` (empty by default, so it changes nothing until set).
- **Files modified:** docker-compose.yaml
- **Committed in:** 6378811

**2. [Rule 2 - Missing critical] Off DDEV, 'local' can't be declared**
- **Found during:** Task 3
- **Issue:** the plan's hook treats `local` as OK. If settings.php passed `GEMINI_KEY_TIER` through as-is, a public instance with `GEMINI_KEY_TIER=local` would pass the check.
- **Fix:** settings.php produces `local` only from `IS_DDEV_PROJECT`. Off DDEV, any declared value other than `paid` becomes `unpaid`. Tested in `testSettingsDeriveTheTier`.
- **Committed in:** 6378811

**3. [Rule 3 - Blocking] `ddev composer reinstall drupal/gemini_provider` removed three packages**
- **Found during:** Task 1
- **Issue:** with composer-patches 1.7.3, the reinstall removed drupal/gemini_provider, drupal/redirect and drupal/search_api from disk, then aborted with "Package is not installed". For a moment the DDEV site had no search_api.
- **Fix:** with fresh3's Mutagen session paused, `ddev composer install` reinstalled the 3 packages from the unchanged lock and applied both gemini_provider patches. Then I resumed Mutagen, ran `drush cr` and checked `/user/login` (200). The lock wasn't touched.
- **Verification:** `git diff --stat composer.lock` showed 1 line pair. The patched file is identical on the host and in the container.

**4. [Plan wording] history_context_length unquoted**
- The plan's acceptance grep needs `history_context_length: 5`. The schema type is string, and the old value was `'20'`. I kept the plan's form. `AiAssistant::$history_context_length` is a typed string property, so PHP coerces 5 to '5', and `AiAssistantApiRunner` casts it with `(int)`, so it behaves the same. Config saved through the entity (as the tests do) is cast to '5' by the schema.

**Total deviations:** 3 auto-fixed (2 Rule 2, 1 Rule 3) plus one wording note. **Impact:** the compose line and the `local` normalisation are needed for the gate to work at all, and to keep it from being bypassed. No scope creep: nothing touches Coolify or the entrypoint.

## Issues Encountered

- **Two dependency patches don't apply, and didn't before this plan.** On reinstall, composer-patches skipped search_api #2949022 and redirect #2991423 ("Could not apply patch! Skipping"). Both come from Open Social's own patch list, against unchanged locked versions, so every image build gets the same result. The redirect reroll is already queued (0a1654f). I logged both in deferred-items.md.
- **The `social_ai_overview` tag isn't passed yet.** The overview's 1024 cap starts working once `AiOverviewService` passes the tag (22-22/22-31). The test covers the subscriber side.

## Verification (plan-level)

- `bash scripts/run-phpunit.sh --filter GenerationConfigTest html/modules/custom/social_ai_indexing`: `OK (3 tests, 109 assertions)`
- `bash scripts/run-phpunit.sh --filter 'DataTierGateTest|ObservabilityDefaultsTest' …`: `OK` (part of the 13-test run above)
- Task 1 verify command 2 (patch registered and applied, no sampling keys, composer validate): `VERIFY2_PASS`
- Task 3 verify command 2 (`getenv('GEMINI_KEY_TIER')` in settings.php, the requirements hook): `VERIFY3_PASS`
- `git diff --quiet docker/entrypoint.sh`: unchanged, no `config:set` added
- Agent-loop regression after the assistant config change: `OK (14 tests, 766 assertions)` (GenerationConfig, GuardRunner, AgentLeakMatrix, LogHygiene)
- Full `--group phase22` over `html/modules/custom` (131 tests): started after the GREEN commits but not finished when this SUMMARY was written, because the machine is under load. It isn't one of this plan's verify commands. The suites the changes touch were run directly (lines above). The result goes in the hand-back report.

## User Setup Required

See the rollout checklist above: `GEMINI_KEY_TIER` per instance, `DEMO_MODULE` per instance, and `gemini_key_tier` for workflow callers. There's no USER-SETUP.md.

## Next Phase Readiness

- 22-22/22-31 pass the `social_ai_overview` tag from `AiOverviewService`. The cap applies automatically.
- 22-27 (the live check): ai_observability is enabled on DDEV with logging off. Check thinking low, the loop-2 tool-call turn (no 400), input tokens per loop, and that the logger serialises `ThinkingConfig`.
- 22-31/32/33 can build on the composer and settings.php work here.

## Self-Check: PASSED

- FOUND: GeminiRequestConfigSubscriber.php, GenerationConfigTest.php, DataTierGateTest.php, ObservabilityDefaultsTest.php, patches/gemini-provider-reset-content-parts.patch
- FOUND commits on HEAD: b05e6fe, cce8478, 8f48271, 6378811
- Acceptance re-run: GenerationConfigTest OK; `history_context_length: 5` count 1; lock diff 1 line pair; DataTierGateTest and ObservabilityDefaultsTest OK; entrypoint unchanged
