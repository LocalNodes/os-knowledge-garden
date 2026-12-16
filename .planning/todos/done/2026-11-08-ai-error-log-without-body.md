---
created: 2026-11-08
title: Log AI provider errors without the message body (it may echo member input)
area: ai
resolves_phase: 22.2
owner: 22.2-09 (guardrail owner)
files:
  - html/modules/contrib/ai/src/EventSubscriber/AiExceptionEventSubscriber.php
---

## Problem

drupal/ai's own `AiExceptionEventSubscriber` writes the provider exception's message to the `ai` channel at error level. If a provider's error message echoes the request, member text can end up in dblog. 23-10 found this; its own failover logging records only provider ids, model ids and exception classes.

## Solution (orchestrator, 2026-11-08)

Log provider errors that may echo input without the message body: class, provider and model only. Possible routes are a decorator or a subscriber that runs first and stops the core log line, or a composer patch upstream. Add a test with an error message that contains a canary string.
