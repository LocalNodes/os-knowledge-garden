---
phase: 22-document-importer-cited-group-answers
plan: 21
subsystem: ui
tags: [deepchat, ai_chatbot, a11y, axe, citations, block-config, style-file, browsertestbase, functional-test, ddev, know-04, des-01]
status: complete

requires:
  - phase: 22-05
    provides: "96px chat clearance on other pages; ln-tokens"
  - phase: 22-11
    provides: "axe harness and the 3 pre-existing DeepChat violations on /user/login"
  - phase: 22-16
    provides: "Rewrite at agent exit, guard, AgentLoopTrait, ScriptedLlmSubscriber"
  - phase: 22-20
    provides: "Root-relative citation URLs"
provides:
  - "Block socialblue_aideepchatchatbot (config/install): label and bot name 'AI assistant', copy-table first message, style_file module:social_ai_indexing:localnodes.yml, stream null, hidden on /group/*/import and /group/*/import/*"
  - "deepchat_styles/localnodes.yml: DeepChat style from UI-SPEC Part 1 tokens, input placeholder 'Ask a question', ln-* classes for citations"
  - "social_ai_indexing_ai_chatbot_style_modules_alter() and social_ai_indexing_theme_registry_alter() (module ai-deepchat.html.twig override)"
  - "Preprocess: service-error copy as DeepChat errorMessages overrides; Json::encode for every value (single-quoted attributes)"
  - "Assistant error_message and specific_error_messages = 'Something went wrong and I couldn't answer. Wait a moment, then ask again.'"
  - "js/deepchat-links.js: Sources list rebuilt as an ordered list; inline [n] links named 'Source ‹n›: ‹page title›'; send button and message list named; typed question restored after a service error"
  - "Functional test CitedLinksResolveTest (@group phase22, phase22_functional): every Sources link returns 200 for P-MEM, P-NON and P-ANON"
  - "scripts/run-phpunit.sh web mode: Functional tests run inside the DDEV web container; sidecar runs exclude phase22_functional"
affects: [22-22, 22-26, 22-27, 22-28, 22-33]

actuals:
  tokens: 10500    # chars/4 over the added lines of this plan's 5 code/test commits (42,103 chars), evidence JSON included
  tasks: 3
  commits: 25      # MEASURED: git rev-list --count f7a3244..HEAD before this docs commit. Only 5 are this plan's; 20 are other sessions' docs commits on main (19, 20, 21, security, roadmap) that landed in the window
plan_head_before: f7a3244d3f5ecbd4fb963036899f40fc32945034
plan_head_after: c3e7fbb

tech-stack:
  added: []
  patterns:
    - "Functional (BrowserTestBase) tests run inside the DDEV web container: the test user agent's HMAC is keyed on bootstrap.inc's ctime and inode, which differ between a sidecar bind mount and the Mutagen copy, so a sidecar drupalGet() gets 403"
    - "Open Social profile installs in a BrowserTestBase in about 2.5 minutes (social, socialblue, strict schema off); one test method per class, several personas per method"
    - "In a long-lived test process, AiAgentManager loses config agents after any plugin cache clear; merge them again (mergeAgentConfigurations) after resetAll()"
    - "DeepChat settings printed by the ai-deepchat template sit in single-quoted attributes: encode with Json::encode(), never json_encode()"
    - "Citation markup in the chat: the script only adds ln-* classes; colours and target sizes live in the style file's auxiliaryStyle (shadow root)"

key-files:
  created:
    - html/modules/custom/social_ai_indexing/deepchat_styles/localnodes.yml
    - html/modules/custom/social_ai_indexing/templates/ai-deepchat.html.twig
    - html/modules/custom/social_ai_indexing/css/deepchat.css
    - html/modules/custom/social_ai_indexing/tests/src/Functional/CitedLinksResolveTest.php
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/.tdd-evidence/22-21-t3-mutation.json
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/.tdd-evidence/22-21-t3-mutation-junit.xml
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/.tdd-evidence/22-21-t3-green-junit.xml
  modified:
    - html/modules/custom/social_ai_indexing/social_ai_indexing.module
    - html/modules/custom/social_ai_indexing/social_ai_indexing.libraries.yml
    - html/modules/custom/social_ai_indexing/js/deepchat-links.js
    - html/modules/custom/localnodes_platform/config/install/block.block.socialblue_aideepchatchatbot.yml
    - html/modules/custom/localnodes_platform/config/install/ai_assistant_api.ai_assistant.group_assistant.yml
    - scripts/run-phpunit.sh

key-decisions:
  - "22-21: The service-error copy lives on the assistant entity (error_message and all five specific_error_messages), because DeepChatApi returns that string with a 500; the empty specific strings were returned as-is. The same copy is also DeepChat's errorMessages overrides, for failures that never reach the API's JSON."
  - "22-21: DeepChat 'names' is not set. The block passes bot_name to DeepChat only in toolbar placement, and in the floating panel a name column squeezed each answer to a few words a line. bot_name stays 'AI assistant' in config; the always-visible header and the first message carry the disclosure."
  - "22-21: The ai_deepchat template is overridden from social_ai_indexing (hook_theme_registry_alter) to clear the axe violations 22-28 would hit: the menu button moves beside the role=button header and gets the name 'Chat options'; the header is named by its visible label."
  - "22-21: Functional tests run in the DDEV web container through scripts/run-phpunit.sh (picked automatically for Functional paths, the phase22_functional group or a --filter naming a Functional class); sidecar runs exclude phase22_functional."
  - "22-21: The send button's accessible name is 'Send question' and the scrolling message list is a focusable region named 'Chat messages'. Neither string is in the copy table yet."

patterns-established:
  - "A Functional class that needs an agent: install the shipped agent and assistant (AgentLoopTrait::installShippedConfigFrom), resetAll(), then merge config agents into plugin.manager.ai_agents"
  - "Buffer and drop only what parent::setUp() prints: the install's final cron can run search_api_solr_cron(), whose fire-and-forget request prints the Solr reply"

requirements-completed: [KNOW-04, DES-01]   # this plan's share; both IDs are shared with open sibling plans

coverage:
  - id: D1
    description: "Chat block ships labelled 'AI assistant' (header always visible), bot name 'AI assistant', the copy-table first message (answers only from pages you can see, numbers sources, can be wrong), stream null, LocalNodes style file, hidden on /group/*/import*"
    requirement: KNOW-04
    verification:
      - kind: other
        ref: "Task 1 automated grep verify (VERIFY1_PASS); grep -c 'I can get things wrong' = 1"
        status: pass
      - kind: other
        ref: "Dev site after applying the shipped block settings: header text 'AI assistant', first message rendered, placeholder 'Ask a question' (scratch Playwright check)"
        status: pass
    human_judgment: true
    rationale: "Config reaches a site only on a fresh install. The live chat checks (header collapsed and open, toggle absent on /group/<id>/import) are 22-28's chat.spec.ts after 22-26 reinstalls"
  - id: D2
    description: "localnodes.yml uses only UI-SPEC Part 1 colours (#0f766e, #134e4a, #115e59, #343434, #555555, #8a8a8a, #e6e6e6, #ffffff, #f3f3f3); submit button teal with white icon once text is typed"
    requirement: DES-01
    verification:
      - kind: other
        ref: "grep -oiE '#[0-9a-f]{3,8}|rgba?\\(|named colours' localnodes.yml: only token hexes; typed-state submit background rgb(15,118,110)"
        status: pass
    human_judgment: false
  - id: D3
    description: "Inline [n] markers link to their page with visible text [n] and aria-label 'Source ‹n›: ‹page title›'; the Sources list is an ordered list of '[n] ‹page title›' links; same tab; only root-relative anchors become links; no Sources list = untouched"
    requirement: KNOW-04
    verification:
      - kind: automated_ui
        ref: "Scratch headless-Chrome check of deepchat-links.js on a fake shadow root: cited answer, no-answer copy, late-filled bubble, protocol-relative and external hrefs refused, error restores the question"
        status: pass
      - kind: other
        ref: "Task 2 verify: aria-label and 'Source ' present, node --check (VERIFY2_PASS)"
        status: pass
    human_judgment: true
    rationale: "The real-answer check (markers carry 'Source ' names on a Gemini answer) is 22-28's chat.spec.ts on the fresh install"
  - id: D4
    description: "Every Sources link in a rewritten answer returns HTTP 200 for P-MEM (including the members-only G-MO page and its #comment anchor), P-NON and P-ANON"
    requirement: KNOW-04
    verification:
      - kind: integration
        ref: "html/modules/custom/social_ai_indexing/tests/src/Functional/CitedLinksResolveTest.php#testSourcesResolveForEachAsker (OK, 1 test, 59 assertions)"
        status: pass
    human_judgment: false
  - id: D5
    description: "Chat widget has no axe violations (WCAG 2.2 AA tags) closed, open or with typed text; it had button-name, aria-command-name and nested-interactive"
    requirement: DES-01
    verification:
      - kind: automated_ui
        ref: "Scratch @axe-core/playwright run scoped to .ai-deepchat on https://fresh3.ddev.site/user/login: closed [], open [], typed []"
        status: pass
    human_judgment: true
    rationale: "Not saved as phase evidence (scratch script). 22-28 reruns the chat states on the fresh install and saves the JSON"
  - id: D6
    description: "Service error shows 'Something went wrong and I couldn't answer. Wait a moment, then ask again.' and keeps the typed question"
    requirement: KNOW-04
    verification:
      - kind: automated_ui
        ref: "Scratch check: an 'error' event on the chat element puts the last user question back in an empty #text-input"
        status: pass
    human_judgment: true
    rationale: "No live service-error run: forcing a real 500 from the chatbot API on the shared dev site was not attempted"

duration: 59 min
completed: 2026-11-05
---

# Phase 22 Plan 21: S7 chat (AI label, style, accessible citations, links that open) Summary

**The group chat now says it's an AI in its header and first message, uses the LocalNodes colours, and gives each citation marker a spoken name ("Source 2: ‹page title›"). A new Functional test logs in as a member, a non-member and a visitor and opens every Sources link in a real rewritten answer. Every link returned 200. The chat widget's three old axe failures are also fixed.**

## Performance

- **Duration:** about 59 minutes (2026-11-05T11:04:33Z to 12:03:47Z)
- **Tasks:** 3 of 3
- **Files:** 4 created and 6 modified in code, tests and config, plus 3 evidence files
- **Test cost:** CitedLinksResolveTest installs Open Social once per run. A run took 2 to 6.5 minutes, depending on load from other sessions.

## Accomplishments

- **Task 1: block, style and copy.**
  - The block (config/install) now has:
    - label and bot name "AI assistant"
    - the copy-table first message
    - the new style file
    - `stream: null`, unchanged
    - a `request_path` rule (negated) that hides the chat on `/group/*/import` and `/group/*/import/*`
  - `localnodes.yml` follows UI-SPEC S7:
    - Montserrat 16/1.5
    - user bubble `#f3f3f3`; AI message white with a `#e6e6e6` top rule
    - teal submit button, `#134e4a` on hover and press
    - `#8a8a8a` input border and a 2px teal focus ring
    - 8px panel radius
    - placeholder "Ask a question"
  - The preprocess hook no longer hard-codes the old `#4a90d9` / `#f8f9fa` message colours.
- **Task 2: citation links.** `deepchat-links.js` rebuilds the Sources list as an ordered list and turns each inline `[n]` into a link named "Source ‹n›: ‹page title›".
  - It finds the list the server emits explicitly. The old script also turned the list's own `[n]` numbers into links.
  - It builds links only from root-relative Sources anchors, using createElement and textContent.
  - It leaves no-answer and fallback replies alone.
- **Task 3: links open for the asker.** CitedLinksResolveTest runs the real agent loop for each persona. Only the model and the search backend are doubles.
  - It parses the Sources list and opens every link over HTTP as that persona, expecting 200.
  - P-MEM must cite G-MO and its comment anchor. The other personas must not cite G-MO.
- **Accessibility (asked for by the orchestrator).** On /user/login, axe scoped to the chat now reports 0 violations closed, open and with typed text. It used to report `button-name`, `aria-command-name` and `nested-interactive`.

## Task Commits

1. **Task 1:** `c8cb580` feat(22-21): label the chat 'AI assistant' with the LocalNodes style and disclosure
2. **Task 2:** `0447531` feat(22-21): accessible citation links in the chat answer
3. **Axe follow-up (Tasks 1 and 2):** `02cb291` fix(22-21): chat passes axe closed, open and typed on the dev site
4. **Task 3:** `b9b1460` test(22-21): every Sources link returns 200 for the asker (AI-SPEC E3)
5. **Task 3, ordering:** `c3e7fbb` test(22-21): check each Sources link's status before which pages are cited

## TDD Gate Compliance

Task 3 is `tdd="true"`, but the code it tests already shipped (22-08, 22-16 and 22-20). So the first valid run was green: `OK (1 test, 59 assertions)`. The runner exits 1 on deprecation notices only. As in 22-16, this is unexpected GREEN by design, not a skipped RED. `workflow.tdd_mode` is not armed.

| Gate | Commit | Result |
|------|--------|--------|
| First valid run | `b9b1460` | Green. The earlier runs failed on harness faults (below), never on an assertion. |
| Mutation (sensitivity) | evidence in `c3e7fbb` | I prefixed Topic URLs in `RetrievedSource` with `/zz-mutation`. The run failed with "P-MEM: Sources link /zz-mutation/node/1 returns 200 (got 404)". The citation invariants still passed, which is exactly the gap this test closes. `gsd-tools check tdd-red-evidence` gives **RED_EVIDENCE_OK (target_test_failed)**. I reverted with `git checkout --`. |
| Green after the reorder | `c3e7fbb` | `OK (1 test, 59 assertions)` |

The first mutation run was caught earlier, by the G-MO containment check. So I moved the HTTP fetches ahead of the containment checks (`c3e7fbb`), and the 404 now fails on the status-code assertion itself.

**Harness faults fixed before the first valid run:**
- A sidecar `drupalGet()` got a 403, because the test user agent's HMAC doesn't validate across the bind mount and Mutagen. The fix is web-container mode in the runner.
- `PluginNotFoundException: group_assistant`. AiAgentManager adds config agents only in its constructor, and a plugin cache clear in the test process drops them. The fix is `resetAll()` plus `mergeAgentConfigurations()`.
- "Printed unexpected output" (`{"command":"buildAll"}`) appeared on some runs. The install's final cron reaches `search_api_solr_cron()`. Only `parent::setUp()`'s output is buffered and dropped.

## Acceptance Criteria

| Criterion | Result |
|-----------|--------|
| Task 1 verify (label, style_file, `/group/*/import`, `stream: null`, style hook) | PASS (VERIFY1_PASS) |
| `grep -c "I can get things wrong"` on the block config is 1 | PASS (1) |
| localnodes.yml has no colour outside the Part 1 token table | PASS. The only hexes are tokens. No rgba(). The only named-colour match is `white-space`. |
| Task 2 verify (aria-label, 'Source ', `node --check`) | PASS (VERIFY2_PASS) |
| Inline markers get "Source ‹n›: ‹page title›" | PASS on the scratch shadow-root check. The live check belongs to 22-28. |
| CitedLinksResolveTest passes for all three personas | PASS: `OK (1 test, 59 assertions)` |
| Style discovered through the alter hook | PASS: `getStyles()` lists `module:social_ai_indexing:localnodes.yml => LocalNodes` |
| Sidecar runner still runs Kernel/Unit | PASS: `--filter CitedAnswerTest` gives `OK (9 tests, 21 assertions)`, with phase22_functional excluded |
| phpcs (Drupal, DrupalPractice) on the lines this plan wrote | Clean, except `$strictConfigSchema = FALSE` in the test. It's deliberate and matches GroupAccessKernelTestBase. Pre-existing findings in the module (preprocess_block `case` spacing, an FQCN at line ~104) were left alone. |

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 2 - Missing critical] The service-error copy is on the assistant, not the block**
- **Found during:** Task 1
- **Issue:** The block has no error-message setting. DeepChatApi returns the assistant's `error_message` with a 500. It also returned the empty `specific_error_messages` strings as they are, because `'' ?? $fallback` keeps the `''`.
- **Fix:** All six strings now carry the copy-table text. DeepChat's `errorMessages.overrides` carries it too.
- **Files:** `localnodes_platform/config/install/ai_assistant_api.ai_assistant.group_assistant.yml`, `social_ai_indexing.module`
- **Commit:** `c8cb580`

**2. [Rule 1 - Bug] Apostrophes broke the DeepChat attributes**
- **Found during:** Task 1, checking the rendered page
- **Issue:** The template prints `key='{{ value|raw }}'`, and `json_encode()` leaves `'` in "couldn't" as it is, which ends the attribute early.
- **Fix:** Every preprocess value, including the existing `connect` value, now goes through `Json::encode()`, as DeepChatFormBlock does.
- **Commit:** `c8cb580`

**3. [Rule 2 - Missing critical] DeepChat axe violations (orchestrator ask; 22-28 gate)**
- **What:** a module template override (`templates/ai-deepchat.html.twig`, registered by `hook_theme_registry_alter`) and `css/deepchat.css`. The script also names the send button and the scrolling message list. These clear `button-name`, `nested-interactive`, `aria-command-name` and the `scrollable-region-focusable` failure that the longer first message caused.
- **Not in `files_modified`:** the template, the CSS, the library entry, the assistant YAML and the runner script.
- **Commits:** `c8cb580`, `02cb291`

**4. [Rule 2] Keep the typed question after a service error**
- **Issue:** This is a must-have truth. DeepChat clears the input on send and doesn't restore it.
- **Fix:** The script puts the last user message back into an empty input on the chat's `error` event.
- **Commit:** `0447531`

**5. [Rule 3 - Blocking] Functional runner mode**
- **Issue:** 22-01 never chose a Functional base, and no Functional test existed. A sidecar run can't pass.
- **Fix:** `scripts/run-phpunit.sh` now runs Functional tests inside the web container. Sidecar runs exclude phase22_functional, so `--group phase22` wave gates aren't broken by a class that can't pass there.
- **Commit:** `b9b1460`

**6. Names injection removed (plan said bot_name only)**
- I tried setting DeepChat `names` so the bot name would show beside messages. The screenshot showed it squeezing answers into a narrow column, so I removed it (`02cb291`). See key-decisions.

**Total deviations:** 5 auto-fixed (1 bug, 3 missing-critical, 1 blocking) and 1 choice recorded. **Impact:** the S7 contract is met. The extra template override is the one structural addition, and it keeps every class and data attribute that contrib's JS relies on.

## Live dev site (non-destructive)

- **Block settings:** I applied the shipped block's `settings` and `visibility` to the running DDEV site's `socialblue_aideepchatchatbot` block, using `drush php:eval` that loads the block and sets both from the YAML. Its UUID is unchanged.
- **Cache:** I ran `drush cr` twice.
- **Assistant:** its `error_message` on the running site is unchanged. It reaches a site on the 22-26 reinstall.
- **Not run:** no pmu, no reinstall, no `composer update`.
- **Mutation window:** the mutation was live on the shared tree twice: about 11:47 to 11:50Z, then 11:50:49 to 11:57:19Z. Each time it was reverted with `git checkout --` right after the run. Another session's RetrievedSource tests run in those windows would have seen `/zz-mutation` Topic URLs.

## Issues Encountered

- The load average was 5 to 7. Functional runs took 2 to 6.5 minutes each. I made 8 Functional runs, more than the 4 I budgeted: 3 harness faults, 1 diagnostic, 2 mutations and 2 greens.
- The browser check of the citation script used a fake shadow root, not a real Gemini answer. 22-28's chat.spec.ts covers the real one.

## Known Stubs

None.

## Threat Flags

None new. The template override renders the same `deepchat_settings` the contrib template did. It is now Json::encode()d, which is safer. There is no new endpoint, and no new data reaches the browser.
- T-22-60: only root-relative Sources anchors become links, built with createElement and textContent.
- T-22-61: the "AI assistant" header and the first-message disclosure.
- T-22-62: `stream: null` is kept, and the block grep gate checks it.

## Requirements Note

KNOW-04 and DES-01 are shared with sibling plans that are still open, so REQUIREMENTS.md is left to `requirements.ready-ids`.

## User Setup Required

None.

## Next Phase Readiness

- **22-22:** can copy the Functional pattern for OverviewCacheLeakTest and OverviewSanitiseTest:
  - the web-container runner mode
  - the `ob_start` around `parent::setUp()`
  - `resetAll()` and `mergeAgentConfigurations()`
- **22-26:** a fresh install picks up the block, the style file and the assistant error copy.
- **22-28:** `chat.spec.ts` should find:
  - "AI assistant" in the header while collapsed
  - `aria-label` starting "Source " on markers
  - an `ol.ln-sources` list
  - no chat on `/group/<id>/import`

  The closed and open states were axe-clean on the dev site.
- **Copy table:** "Send question", "Chat messages" and "Chat options" are new accessible names not in the UI-SPEC copy table. "Clear History" is contrib's string.

## Self-Check: PASSED

- The 4 created code and test files, the 3 evidence files and the 6 modified files exist on disk.
- Commits c8cb580, 0447531, 02cb291, b9b1460 and c3e7fbb are ancestors of HEAD.
- CitedLinksResolveTest gives `OK (1 test, 59 assertions)`. The Task 1 and Task 2 verify commands pass.
