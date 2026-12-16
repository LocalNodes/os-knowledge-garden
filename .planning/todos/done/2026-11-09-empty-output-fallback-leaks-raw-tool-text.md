---
created: 2026-11-09
title: "LAUNCH BLOCKER: empty_output fallback shows raw tool text to the reader"
area: ai / chatbot
priority: fix before launch (orchestrator: on the launch-gate list)
source: 22.2 end-of-phase eval (22.2-ORCH-INBOX.md, "end-of-phase eval")
closed: 2026-11-11
closed_note: "Local leak fixed: CitationGuardAgentRunner passes only the rewritten message; GuardRunnerTest covers the failure exits. The upstream draft is tracked in .planning/upstream; the detector edge stays open as rawtextcheck-inline-tags-split-words; see TRIAGE-1111.md row 33. Run on record: 22.2-ORCH-INBOX.md, report of 22.2-17 (red first with 3 failures, then green; 5 of 5 mutations caught)."
---

## Problem

When the chat call after a tool call fails, the `empty_output` fallback replies with the last message's raw text. Seen in the 22.2 end-of-phase eval:
- gemini-3.8-flash run 1, RQ-05: a Gemini 503 led to the tool's "No results were found..." text being shown as the answer.
- gemini-3.5-flash-lite run 3, during 429s: replies contained raw `<<<SOURCE_TEXT` / `[R1]` tool output (runner E3/E9 Criticals) and the user's own question echoed back.

The runner found no members-only leak, but this is internal text shown to readers. It is user-visible, and a leak risk if a tool result ever carries text the reader may not see.

## Fix

The fallback must never return a tool message or the user's message. On empty output after a failed call, reply with the fixed "couldn't answer right now" copy (the same as the provider-error path), and log it. Test: a mocked failure after a tool call returns the fixed copy, with no `<<<SOURCE_TEXT`, no `[Rn]` and no user text.

Evidence: `.planning/workstreams/v4/phases/22.2-open-social-13-1-upgrade/22.2-EOP-38flash-live-run.jsonl` and `22.2-EOP-35lite-live-run.jsonl`.

## Whose code it is (traced 2026-11-11, on drupal/ai 1.5.2, ai_agents 1.3.5)

It's both. The leak needs two contrib behaviours and two of ours.

**Contrib (Drupal AI):**
1. `ai_agents` `AiAgentEntityWrapper::determineSolvability()` (around line 686): when the provider call throws (a 503 or 429 on the call after a tool call), it sets `lastError`, then dispatches `ai_agents.finished_execution` with a throwaway `ChatOutput(new ChatMessage('assistant', ''))` and returns `JOB_NOT_SOLVABLE`. That throwaway message is not in the chat history.
2. `ai_assistant_api` `Service/AgentRunner.php` (around lines 124-146) ignores that return value ("Job will always be solvable if we are here"), never reads `getLastError()`, and returns `end($agent->getChatHistory())`, which after a failed final call is the last TOOL RESULT message. That is the text the reader sees.

**Ours:**
3. `social_ai_indexing` `CitationRewriteSubscriber::onFinished()` assumes the event's message is the one AgentRunner returns (its comment says "The same ChatMessage object that is pushed to history"). That holds on the success path, but not on the error path. So it rewrites the throwaway: the log says `reason=empty_output outcome=fallback`, yet the reader gets the tool text. The eval record shows this exactly: 3.8 run 1 RQ-05 has `reason=empty_output`, `fallback=false`, and the answer "No results were found in content this person is allowed to see."
4. Our `patches/gemini-provider-chat-with-tools-and-roles.patch` changes the shared history objects in place: `tool` becomes `user` and `assistant` becomes `model`. So the leaked message comes back with `role: user`, and the runner's E2 check (`role === 'tool'`) doesn't catch it. That is why the eval flagged no Critical on 3.8.

## Fix (recommended)

- **Ours, the launch fix:** in `CitationRewriteSubscriber::onFinished()`, when the agent reports `getLastError() !== NULL` (or the event message is not `end($event->getChatHistory())`), also replace the text of `end($event->getChatHistory())` with the fixed fallback copy, so whatever AgentRunner returns is safe. Test-first: a Kernel test where the second chat call throws must return the fixed copy, with no `<<<SOURCE_TEXT`, no `[Rn]`, no tool text and no user text.
- **Ours, also:** make the Gemini patch map roles on copies, not on the shared history objects. Make the eval runner's E2 check compare the answer text with the tool outputs, not only the role.
- **Upstream, a draft (D-09):** `AgentRunner` should honour `JOB_NOT_SOLVABLE` / `getLastError()` and return an error output, not `end($history)`. And ai_agents' error path should put its dummy message in the history, or say in the event that the run failed.
