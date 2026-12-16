---
phase: 22-document-importer-cited-group-answers
plan: 16
subsystem: ai-citations
tags: [drupal, php, phpunit, ai_agents, ai_assistant_api, citations, guardrails, logging, d-17, d-19, d-20, know-03, know-04]
status: complete

requires:
  - phase: 22-08
    provides: SourceRegistry, CitationRewriter, CitedAnswer copy constants, CitationInvariants::check()
  - phase: 22-09
    provides: stub AI backend (honour/ignore), StubSearchTrait, SearchQuerySubscriber fail-closed rules
  - phase: 22-12
    provides: PermissionAwareRagTool, social_ai_indexing.source_registry, logger.channel.social_ai_indexing, RagToolTrait
  - phase: 22-04
    provides: tests/fixtures/eval/cases.yml (RQ-07 to RQ-12)
provides:
  - "Service social_ai_indexing.citation_rewrite_subscriber (CitationRewriteSubscriber::onFinished): rewrites every group_assistant answer at AgentFinishedExecutionEvent; markRewritten(); logs answer_summary"
  - "Service social_ai_indexing.agent_runner_guard (CitationGuardAgentRunner, decorates ai_assistant_api.agent_runner): resets the registry per run; any unrewritten group_assistant exit becomes CitedAnswer::FALLBACK plus a guard_fallback warning (reasons max_loops, verbose, tool_message, not_a_message); drops the stale unfinished agent from ai_assistant_threads on non-verbose fallbacks"
  - "Service social_ai_indexing.tool_trace_subscriber (ToolTraceSubscriber): tool_trace log line per tool call (plugin, index, result count, labels, registry size)"
  - "Service social_ai_indexing.citation_rewriter (CitationRewriter)"
  - "Log events on channel social_ai_indexing: answer_summary (info; path, group id|invalid|none, asker member|non_member|anonymous, outcome cited|no_answer|fallback, reason, sources, found, kept, dropped, loops, latency_ms, prompt_hash), guard_fallback (warning; agent, reason), tool_trace (info)"
  - "Agent config ai_agents.ai_agent.group_assistant: [R#] prompt with NO_RELEVANT_CONTENT sentinel and a one-line citing example, max_loops 5, progress message 'Searching pages you can see…'"
  - "Test services: social_ai_indexing_test.scripted_llm (ScriptedLlmSubscriber: script(), inputs(), remaining(), reset(), static text(), toolCall(), toolLabels(), snapshot()), social_ai_indexing_test.spy_logger (SpyLogger, tagged logger: records(), reset(), static flatten())"
  - "tests/src/Traits/AgentLoopTrait: setUpAgentLoop(), askAssistant(account, scope, question, script, verbose, thread), citeEverythingScript(), citeRelevantScript(), searchTurn(), leakCases(), personaAccount(), scopeValue(), fixtureCanaries()"
  - "Kernel tests AgentLeakMatrixTest, GuardRunnerTest, LogHygieneTest (@group phase22)"
affects: [22-21, 22-22, 22-26, 22-27, 22-32]

actuals:
  tokens: 18346      # chars/4 over the html/ diff 707696c..HEAD (73,384 chars, 14 files incl. tests). Evidence .json/.xml not counted.
  tasks: 3
  commits: 6         # MEASURED: git rev-list --count 707696c..HEAD before the docs commit. All 6 are this plan's (no concurrent commits landed).
plan_head_before: 707696c597e973778ebf3283d2640ceefe585d00
plan_head_after: f85a75a07fdf32f048a6dd780434bfbd7797b046

tech-stack:
  added: []
  patterns:
    - "Server-owned exit: rewrite at AgentFinishedExecutionEvent, then a decorator of ai_assistant_api.agent_runner replaces anything that escaped the rewrite (the registry's rewritten flag is the handshake)"
    - "Subscribers in a module that doesn't depend on ai_agents use literal event-name strings, never the ai_agents ::EVENT_NAME constants (reading a constant autoloads a class that may be absent at container compile)"
    - "Scripted LLM double at PreGenerateResponseEvent -1000 with callable turns, so a turn can depend on what the tool returned (cite every label given, or cite only what mentions the topic)"
    - "Logs carry counts, labels, reason codes and hashes; browser-supplied values (scope hint, model-written index) are logged only when they match a strict shape, else as 'invalid'"

key-files:
  created:
    - html/modules/custom/social_ai_indexing/src/EventSubscriber/CitationRewriteSubscriber.php
    - html/modules/custom/social_ai_indexing/src/EventSubscriber/ToolTraceSubscriber.php
    - html/modules/custom/social_ai_indexing/src/Service/CitationGuardAgentRunner.php
    - html/modules/custom/social_ai_indexing/tests/modules/social_ai_indexing_test/social_ai_indexing_test.services.yml
    - html/modules/custom/social_ai_indexing/tests/modules/social_ai_indexing_test/src/EventSubscriber/ScriptedLlmSubscriber.php
    - html/modules/custom/social_ai_indexing/tests/modules/social_ai_indexing_test/src/Logger/SpyLogger.php
    - html/modules/custom/social_ai_indexing/tests/src/Traits/AgentLoopTrait.php
    - html/modules/custom/social_ai_indexing/tests/src/Kernel/AgentLeakMatrixTest.php
    - html/modules/custom/social_ai_indexing/tests/src/Kernel/GuardRunnerTest.php
    - html/modules/custom/social_ai_indexing/tests/src/Kernel/LogHygieneTest.php
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/.tdd-evidence/22-16-t2-red.json
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/.tdd-evidence/22-16-t2-red-junit.xml
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/.tdd-evidence/22-16-t3-red.json
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/.tdd-evidence/22-16-t3-red-junit.xml
  modified:
    - html/modules/custom/social_ai_indexing/social_ai_indexing.services.yml
    - html/modules/custom/social_ai_indexing/config/optional/ai_agents.ai_agent.group_assistant.yml
    - html/modules/custom/social_ai_indexing/tests/modules/social_ai_indexing_test/social_ai_indexing_test.info.yml
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/deferred-items.md

key-decisions:
  - "22-16: in_group (which no-answer copy) is TRUE when a group_id key is present in the runner context at all, valid or not, so forged scopes S, 999999 and abc all get the same group no-answer reply (door 4)."
  - "22-16: Subscribers use literal event names ('ai_agents.finished_execution', 'ai_agents.started_execution', 'ai_agents.tool_finished_executed'), not the ::EVENT_NAME constants: social_ai_indexing doesn't depend on ai_agents, and the agent config lives in config/optional."
  - "22-16: The rewrite subscriber also fails closed on any \\Throwable (fallback copy, reason rewrite_error:<class>), not only UncitableAnswerException, and marks the registry in both cases."
  - "22-16: Guard exits log guard_fallback only; answer_summary is one per finished-event answer. Fallback rate = answer_summary outcome=fallback + guard_fallback count."
  - "22-16: On a non-verbose guard fallback, the guard deletes the agent AgentRunner stored in ai_assistant_threads for that thread (it persists the loop counter), so one max_loops exit doesn't turn every later question on the thread into the fallback copy."
  - "22-16: The scope hint is logged as the group id only when it is a positive integer, else 'invalid' or 'none'; the tool trace logs the model-written index only when it is a machine name."

patterns-established:
  - "Agent-path Kernel tests enable social_ai_indexing_test, social_email_broadcast, ai_test, modeler_api and ai_agents, load the shipped agent + assistant YAML through AgentLoopTrait (provider swapped to echoai), and give every run a fresh thread key"
  - "Log-hygiene tests reset the SpyLogger after setUp and check SpyLogger::flatten() (message, filled placeholders and the whole context) of every record"

requirements-completed: [KNOW-03, KNOW-04]   # this plan's share; REQUIREMENTS.md not marked (shared IDs, sibling plans open)

coverage:
  - id: D1
    description: "Every group assistant exit passes through server-owned citation code: finished answers are rewritten ([1]..[k], Sources from the registry); max_loops, verbose and raw-tool-message exits return exactly the fallback copy with one guard_fallback warning; the registry resets per run; a fallback exit doesn't poison the thread"
    requirement: KNOW-04
    verification:
      - kind: integration
        ref: "html/modules/custom/social_ai_indexing/tests/src/Kernel/GuardRunnerTest.php (6 tests)"
        status: pass
    human_judgment: false
  - id: D2
    description: "Leak matrix through the real agent loop: RQ-07 to RQ-12 (RQ-10 for S, 999999, abc) in stub modes ignore and honour, doors 1 (LLM input), 2 (registry), 3 (answer + Sources + CitationInvariants) and 4 (no-answer byte-identical to a nonsense question's); member positive controls cite G-MO and its comment with #comment-N"
    requirement: KNOW-03
    verification:
      - kind: integration
        ref: "html/modules/custom/social_ai_indexing/tests/src/Kernel/AgentLeakMatrixTest.php (4 tests)"
        status: pass
    human_judgment: false
  - id: D3
    description: "Log hygiene over the full leak run: no canary, fixture title, question or answer in any record on any channel; one answer_summary per answer with only the documented fields and the right asker class"
    requirement: KNOW-03
    verification:
      - kind: integration
        ref: "html/modules/custom/social_ai_indexing/tests/src/Kernel/LogHygieneTest.php#testLeakSuiteLogsHoldNoContent"
        status: pass
    human_judgment: false
  - id: D4
    description: "Agent prompt ([R#] only, no Sources or URLs, fenced text is data, NO_RELEVANT_CONTENT), max_loops 5, progress message 'Searching pages you can see…'"
    requirement: KNOW-04
    verification:
      - kind: other
        ref: "Task 1 automated grep verify (VERIFY1_PASS)"
        status: pass
    human_judgment: true
    rationale: "Config only reaches a site on a fresh install (22-26), and whether the live Gemini model actually cites with [R#] and uses the sentinel is the 22-27 live check"

duration: 33 min
completed: 2026-11-05
---

# Phase 22 Plan 16: Rewrite at Agent Exit, Guard and Leak Matrix Summary

**Every Group assistant answer is now rewritten on the server before it goes out. A subscriber on `AgentFinishedExecutionEvent` runs the 22-08 rewriter: `[R#]` labels become [1], [2], [3], Sources come only from what retrieval returned, and uncitable text becomes the fallback copy. A decorator of `ai_assistant_api.agent_runner` replaces every exit that skipped the rewrite (max_loops, verbose mode, a raw tool message) with the fallback copy and a `guard_fallback` warning. The agent prompt now uses `[R#]` and the `NO_RELEVANT_CONTENT` sentinel, with max_loops 5. The leak matrix ran end to end through `AiAssistantApiRunner::process()` with a scripted model: no hidden canary reached any door, and the logs hold counts and codes only.**

## Performance

- **Duration:** about 33 minutes (2026-11-05T04:20:51Z to 04:53:29Z)
- **Tasks:** 3 of 3
- **Files:** 10 created and 3 modified in code and tests, plus 4 evidence files and deferred-items.md
- **Test cost:** the three new classes are 11 tests (about 25 s). The whole phase22 group for social_ai_indexing is 120 tests in about 4.5 minutes.

## Accomplishments

- **Rewrite at exit (Task 1).** `CitationRewriteSubscriber` is limited to agent `group_assistant`. It counts labels, rewrites, calls `setText()` on the same `ChatMessage` that AgentRunner returns, then calls `markRewritten()`. It logs one `answer_summary`.
- **Guard (Task 1).** `CitationGuardAgentRunner` keeps AgentRunner's constructor and adds the registry and the logger. It resets the registry, runs the parent, and replaces any group_assistant output that wasn't rewritten.
- **Tool trace (Task 1).** One `tool_trace` line per tool call: plugin id, index, result count, labels and registry size.
- **Agent config (Task 1).** The AI-SPEC "Tool Use" prompt plus a one-line citing example ("The group meets in the community hall on Tuesdays [R2]."), `max_loops: 5`, and progress message `Searching pages you can see…` (U+2026). `require_usage: 1` and `tool_usage_limits` are unchanged. The tools list still has only `ai_search:rag_search`, with index `only_allow` set to social_posts and social_comments.
- **Leak matrix (Task 2).** Each case runs through the real runner, agent loop, permission-aware tool and rewrite. Only the model is scripted. Every door is checked separately, on both stub modes.
- **Guard exits and log hygiene (Task 3).** GuardRunnerTest covers all three exits plus the pass-through, registry reset and thread-poisoning cases. LogHygieneTest puts a spy on every channel for the whole leak run.

## Task Commits

1. **Task 1:** `cf40262` feat(22-16): rewrite group assistant answers at agent exit, guard unrewritten exits
2. **Task 2:** `4ddc9eb` test(22-16): leak matrix through the real agent loop, doors 1 to 4
3. **Task 3:** `ce47479` test(22-16): guard exits and log hygiene over the full leak run
4. **Refactor:** `0f25755` refactor(22-16): clear Drupal coding-standard findings in the agent-loop tests
5. **Task 3 gap, RED:** `81fc444` test(22-16): a max_loops exit must not poison the thread (red)
6. **Task 3 gap, fix:** `f85a75a` fix(22-16): guard drops the stale unfinished agent after a fallback exit

No concurrent commits from other sessions landed in the range.

## TDD Gate Compliance

The git order is `feat` (Task 1), then `test` (Tasks 2 and 3), then `refactor`, then a real `test` to `fix` pair. **The plan ordered the implementation (Task 1) before the tests (Tasks 2 and 3), so the first valid run of each Task 2 and Task 3 class was green.** The ancestry check will therefore find no `feat(22-16)` that descends from a `test(22-16)` for the Task 1 code. That is by design of the plan, not a skipped RED.

| Gate | Commit | Result |
|------|--------|--------|
| Task 2 "RED" | `4ddc9eb` | First valid run `OK (4 tests, 152 assertions)`. Record `.tdd-evidence/22-16-t2-red.json`: **INVALID_RED (nonzero_exit_without_test_failure)**, because exit 1 comes from deprecation notices only. I recorded it as unexpected GREEN, not as RED. |
| Task 3 "RED" | `ce47479` | First run `OK (6 tests, 466 assertions)`. Unexpected GREEN, same reason. |
| Task 3 gap RED | `81fc444` | `GuardRunnerTest::testMaxLoopsExitDoesNotPoisonTheThread` failed on its assertion: 0 model calls on the next question, 3 expected. Record `.tdd-evidence/22-16-t3-red.json`: **RED_EVIDENCE_OK (target_test_failed)**. |
| GREEN | `f85a75a` (`fix(22-16)`) | GuardRunnerTest `OK (6 tests, 228 assertions)` |
| REFACTOR | `0f25755` | The three classes still `OK (10 tests, 618 assertions)` |

**Harness faults fixed before the first valid run (not RED):**
- `installConfig(['ai_agents'])` also installs the shipped `config/optional` agent, so the agent "already exists". The helper now replaces it.
- PHP turned the array key `'999999'` into an int.

**Unexpected GREEN, investigated.** The tests were shown to be sensitive by mutating the code under test. Each mutation was reverted with `git checkout -- <file>`, and each one was caught:

| Mutation | File | What caught it |
|---|---|---|
| M1: rewrite subscriber returns early | CitationRewriteSubscriber | AgentLeakMatrixTest, both modes: the forged-scope reply became FALLBACK (the guard fired) |
| M2: `access('view')` bypassed | PermissionAwareRagTool | AgentLeakMatrixTest: 48 door-1 hits; door-2 and door-3 hits for P-NON and P-ANON; door 4 byte-equality failed (3 of 4 tests failed) |
| M3: `in_group` from validity, not presence | CitationRewriteSubscriber | AgentLeakMatrixTest: forged `abc` got NO_ANSWER_SITE |
| M4: guard always passes output through | CitationGuardAgentRunner | GuardRunnerTest: all three exit tests |
| M5: titles added to tool_trace | ToolTraceSubscriber | LogHygieneTest: ZQ7 and the G-PUB and G-COM titles found in a log record |

`workflow.tdd_mode` is not armed in config.json.

## Acceptance Criteria

| Criterion | Result |
|-----------|--------|
| Task 1 verify (decorator, `max_loops: 5`, NO_RELEVANT_CONTENT, no 'SOURCES section') | PASS (VERIFY1_PASS) |
| The container builds: `--filter StubBackendTest` | PASS: `OK (1 test, 54 assertions)` |
| Agent YAML lists only `ai_search:rag_search`, index only_allow social_posts and social_comments | PASS (parsed with Symfony YAML) |
| AgentLeakMatrixTest: all six cases at doors 1-4 in both modes; P-MEM positive controls | PASS: `OK (4 tests)` |
| GuardRunnerTest covers the three exits; LogHygieneTest passes over the full leak run | PASS |
| Plan verification: `--group phase22` on social_ai_indexing | PASS: `OK (120 tests, 2944 assertions)`. The runner exits 1 on deprecation notices only, as 22-09 and 22-12 recorded. |
| phpcs (Drupal, DrupalPractice) on every file this plan touched | Clean |

## Files Created/Modified

- `src/EventSubscriber/CitationRewriteSubscriber.php`: the exit rewrite, `answer_summary`, and the asker class and scope label helpers.
- `src/Service/CitationGuardAgentRunner.php`: the decorator. It handles `guard_fallback` and the stale-agent cleanup.
- `src/EventSubscriber/ToolTraceSubscriber.php`: the `tool_trace` line.
- `social_ai_indexing.services.yml`: `citation_rewriter`, `citation_rewrite_subscriber`, `tool_trace_subscriber` and `agent_runner_guard` (`decorates: ai_assistant_api.agent_runner`).
- `config/optional/ai_agents.ai_agent.group_assistant.yml`: the prompt, max_loops and progress message.
- Test module: `ScriptedLlmSubscriber`, `SpyLogger`, the services file, and the `ai:ai` dependency in info.yml.
- `tests/src/Traits/AgentLoopTrait.php` and the three Kernel test classes.

**Not edited:** `PermissionFilterService.php`, `SearchQuerySubscriber.php` and `PermissionAwareRagTool.php`. They were listed as possible edits, but the leak matrix found nothing to fix in them. M2 touched PermissionAwareRagTool only temporarily, and it was reverted.

## Decisions Made

See `key-decisions` in the frontmatter.

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 1 - Bug] A guard fallback poisoned the thread**
- **Found during:** Task 3 review. I checked the stored agent with `AiAgentEntityWrapper::toArray()`, and it persists `looped`.
- **Issue:** AgentRunner stores an unfinished agent in the `ai_assistant_threads` tempstore under the thread key and reloads it on the next request. With `allow_history: session_one_thread` that key is stable per user, so after one max_loops exit every later question reloaded an agent already past the cap. It made 0 model calls and returned the fallback copy, forever. Lowering max_loops from 20 to 5 makes this likelier.
- **Fix:** On a non-verbose fallback the guard deletes that tempstore entry. Verbose mode keeps it, because resuming one loop per request is its design.
- **Files modified:** `src/Service/CitationGuardAgentRunner.php`
- **Verification:** `GuardRunnerTest::testMaxLoopsExitDoesNotPoisonTheThread`, red then green.
- **Commits:** `81fc444` (RED) and `f85a75a` (fix)

**2. [Rule 3 - Blocking] Literal event names**
- **Issue:** `social_ai_indexing` doesn't depend on `ai_agents`. The 22-09 and 22-12 Kernel tests enable it without ai_agents, and so could a site. Reading `AgentFinishedExecutionEvent::EVENT_NAME` in `getSubscribedEvents()` would autoload a class that may not exist when the container compiles.
- **Fix:** Both subscribers use the literal strings and say why in a comment.
- **Commit:** `cf40262`

**3. [Rule 2 - Missing critical] Fail-closed and log-shape hardening beyond the AI-SPEC sketch**
- The rewrite subscriber also catches `\Throwable`: it sends the fallback copy, logs reason `rewrite_error:<class>`, and still marks the registry.
- The scope hint is logged only as an id, `invalid` or `none`.
- The model-written index is logged only when it is a machine name.
- The guard sets reason `not_a_message` for a non-ChatMessage output.
- **Commit:** `cf40262`

**4. [Rule 3] Test helpers not listed in files_modified**
- `tests/src/Traits/AgentLoopTrait.php` is shared by the three classes, the same shape as 22-12's `RagToolTrait`.
- `SpyLogger` and its service are what the plan's "spy logger" needed.
- `ai:ai` was added to the test module's dependencies, because `ScriptedLlmSubscriber` uses ai's classes.
- **Commits:** `4ddc9eb`, `ce47479`

**5. Test harness choices (test-only)**
- The shipped assistant's `llm_provider`/`llm_model` become `echoai`/`gpt-test` in the test copy, because gemini isn't installed in Kernel. The scripted model answers first, so echoai is never called.
- Every run gets a fresh thread key instead of `allow_history: none`. The shipped history setting stays, and P-NON and P-FORGE (one account) don't replay each other's history.
- Door 4 uses a "cite only what mentions the topic" script. The stub ignores the search string, so a fixed NO_RELEVANT_CONTENT script would make door 4 vacuous. With this script, a leaked G-MO would be cited and the reply would differ. A member positive control proves the comparison isn't trivially true.

**6. Prompt example wording**
- The plan asked for "its one-line citing example". I used "The group meets in the community hall on Tuesdays [R2]." I avoided "old …" phrasing so it can't be confused with the `old mill` canary.

**Total deviations:** 4 auto-fixed (1 bug, 1 blocking, 1 missing-critical, 1 test-harness blocking), plus 2 choices recorded. **Impact:** the production design is the AI-SPEC's. The extra fix closes a real availability bug at the guard exit this plan owns.

## Issues Encountered

- **The runner exits 1 when every test passes,** because of deprecation notices. This plan adds about 128 more of the contrib `FunctionCallBase::__construct()` notices. I judged every run by its `OK (` line.
- The load average was 4.7 to 5.5 throughout. I ran no `drush pmu` and no site reinstall.

## Known Stubs

None. The scripted LLM and the spy logger are test-only (hidden test module).

## Threat Flags

None. The new surface is the threat register's own mitigations: T-22-44 (the rewrite), T-22-45 (the guard), T-22-46 (one no-answer string per scope) and T-22-47 (log hygiene). No new endpoint.

## Requirements Note

`requirements-completed` lists KNOW-03 and KNOW-04, as the template asks. Both are shared with sibling plans that are still open, so REQUIREMENTS.md is left to `requirements.ready-ids`.

## User Setup Required

None.

## Next Phase Readiness

- **22-21 and 22-22** can reuse `AgentLoopTrait`, `ScriptedLlmSubscriber` and `SpyLogger`. The overview path still needs its own rewrite (AI-SPEC §4 step 6).
- **22-26:** a fresh DDEV install picks up the new agent prompt and max_loops.
- **22-27:** the live check can read `answer_summary` and `guard_fallback` lines on the social_ai_indexing channel.
- **Deferred** (deferred-items.md):
  - the assistant entity's `instructions` still hold the old `[1]`/SOURCES prompt (unused on the agent path);
  - `history_context_length` is still 20, where the AI-SPEC asks for 5;
  - the health report must sum `answer_summary outcome=fallback` and `guard_fallback`.

## Self-Check: PASSED

- All 10 created code and test files, the 4 evidence files and the 3 modified files exist on disk.
- Commits cf40262, 4ddc9eb, ce47479, 0f25755, 81fc444 and f85a75a are ancestors of HEAD.
- `--group phase22` on social_ai_indexing gives `OK (120 tests, 2944 assertions)`.
