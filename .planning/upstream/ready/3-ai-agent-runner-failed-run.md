# READY 3: new issue on drupal/ai

- **Kind:** new issue (bug report, no patch, no merge request yet)
- **Where:** https://git.drupalcode.org/project/ai/-/work_items (template `bug_report`)
- **Title:** Agent-backed assistant returns the tool output or the user's own message as its answer when the provider call fails
- **Project / branch:** drupal/ai, AI Assistant API. Same code on 1.5.x (c725c31), 1.6.x and 2.0.x (ffcb7bb) on 2026-11-11. We run 1.5.2 with ai_agents 1.3.5.
- **Category / priority:** bug, normal. Labels: `category::bug`, `aiAssistantsApi`
- **Replaces our drafts:** `patches/issues/ai-assistant-api-agent-runner-failed-run.md`, and `patches/issues/ai-chatbot-provider-error-200.md` (folded in as one sentence: on stock code its symptom only appears once this bug is fixed)
- **Patch:** none attached. We work around it in our own code. `patches/ai-chatbot-provider-error-200.patch` stays local until a maintainer picks a direction.
- **Duplicate search (2026-11-11):** none found for AgentRunner, runAsAgent, determineSolvability, JOB_NOT_SOLVABLE in drupal/ai. Related: ai_agents #3586079 (fixed 2026-09-02, added `getLastError()`), drupal/ai #3499597 (closed, added the assistant's error messages), drupal/ai #3586505 (plan: agent runner as plugins, 2.0.x).
- **What was tested, and where:** seen on our site in an evaluation run (drupal/ai 1.5.2, ai_agents 1.3.5, Gemini): a provider 429 or 503 after a search tool call showed the tool's output as the answer, and a failure on the first call showed the question back. The code references were read on the three branches. NOT reproduced on a clean install of upstream, and no upstream test was written.
- **Codex review (2026-11-11):** FIX; the five blocking points are applied below. Codex had no 1.6.x file; I diffed `AgentRunner.php` across 1.5.x, 1.6.x and 2.0.x and the three are identical. Round 2: the four factual points are resolved; the one left was where the AI note goes, so it is now a separate first comment, as the bug template says. That last change was not re-reviewed.
- **Added after the reviews, not re-reviewed:** the Provider line now says our Gemini provider carries local tool-calling patches.
- **Before posting:** Tom reads it and puts it in his own words.

## Text to post

## Summary

`AgentRunner::runAsAgent()` ignores what `$agent->determineSolvability()` returns (the comment there says "Job will always be solvable if we are here") and ends by returning `end($history)`.

When the provider call fails during an agent run, ai_agents catches the exception and returns `JOB_NOT_SOLVABLE`; since ai_agents #3586079 it also keeps the reason in `getLastError()`. The runner reads neither. So the "answer" is whatever is last in the history: the raw tool result if a tool had already run, or the user's own message if the first call failed. The assistant's configured error message is not used.

## Steps to reproduce

Seen on my site. I have not yet verified these steps on a clean install.

1. Create an assistant backed by an agent that has one tool which returns text (for example a search tool, with "return directly" off), and place it in a chatbot block with verbose mode off.
2. Make the second provider call of the run fail: a provider that answers 429 or 503, or a test provider that throws on its second call.
3. In a new conversation, ask something that makes the model call the tool first.

## Expected result

A controlled error reply, preferably the assistant's configured error message, and never an earlier message from the history.

## Actual result

A message with role `tool` that holds the tool's raw output, shown as the assistant's reply. If the first call fails instead, the reply is the user's own question with role `user`.

## Environment

- Drupal version: 10.6.21
- Module version: ai 1.5.2, ai_agents 1.3.5. `AgentRunner.php` is the same file on 1.5.x, 1.6.x and 2.0.x today (lines 130 to 152).
- PHP version: 8.3
- Provider: Gemini, with local tool-calling patches (stock gemini_provider cannot run this loop yet, see gemini_provider #3589188). The runner code above does not depend on the provider; any provider that supports tools and fails on a later call should show it.

## Any other information

A possible direction: in `runAsAgent()`, when `determineSolvability()` returns `JOB_NOT_SOLVABLE` or `getLastError()` is not NULL, do not return `end($history)`; throw, or return an error `ChatOutput` with the assistant's message. The loop-limit case already appends its own assistant message and should stay as it is.

One thing to decide with it: if the runner throws, `AiAssistantApiProcessor::doExecute()` picks the assistant's message and rethrows it as `AiRequestErrorException`, but `DeepChatApi::api()` catches exceptions from request processing and returns a fixed text with HTTP 500, so the configured message still would not reach the visitor (see #3499597 for where those messages came from). Returning an error `ChatOutput` from the runner would avoid that.

I work around this in site code today. I can open a merge request with a Kernel test once you say which direction you prefer. Related: ai_agents #3586079, #3586505.

/label ~"category::bug" ~"aiAssistantsApi"

---

**END OF THE ISSUE BODY. Do not paste anything below this line into the issue.**

## Separate first comment, added right after posting (the bug template asks for the AI note "in a comment below")

AI-Generated: Yes (an LLM traced the code path and drafted the issue text; I reviewed and edited it, and the behaviour was seen on my own site).
