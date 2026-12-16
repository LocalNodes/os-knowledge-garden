---
created: 2026-11-11
title: gemini-3.8-flash timeouts and 503 "high demand" during chat runs
area: ai
gate: launch
source: Phase 22.2 quick task 2 (Juniper House check), 2-SUMMARY.md on hub branch quick/juniper-house-check; orchestrator answer to Q-1111-J (22.2-ORCH-INBOX.md, 2026-11-11)
---

## Problem

In a short test window on 2026-11-11 (about 19 chat calls), the Drupal `ai` watchdog showed:
- cURL error 28 timeouts at 8 s and at 60 s;
- 503 "This model is currently experiencing high demand";
- completed runs that took 6 to 62 s each.

A member who asks a question can wait a minute or get a failure. Once 22.2-17 lands, a failed call shows the fixed fallback copy, not raw tool text, but the wait and the failure rate are still a launch question.

## Steps

- Measure latency and failure rate over a longer window on the paid key.
- Decide on retries, timeouts, a fallback model, or a different provider. Model choice is parked (memory: model-choice-parked), so this waits for that decision.

No work before launch-gate planning (orchestrator, 2026-11-11).
