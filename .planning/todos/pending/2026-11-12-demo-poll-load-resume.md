---
created: 2026-11-12
title: Complete fixture votes when a demo poll load is interrupted
area: demo content / loader
source: Job 80; t-demo-codex.md finding 2
---

## Problem

If demo loading stops after a poll is saved but before every fixture answer is saved, loading again skips the existing poll. The missing answers are never filled in, so the poll remains incomplete.

Source read on 2026-11-12: `~/orch/t-demo-codex.md:5`, finding 2, MEDIUM. It cites `html/modules/custom/localnodes_platform/modules/localnodes_quick_poll/src/DemoContent/QuickPollDemoContent.php:34` and `html/modules/custom/localnodes_demo/tests/src/Functional/DemoFeaturesTest.php:99`. The test retries a completed load only. The reader reports source tracing and an isolated read-only probe of the skip branch; no loader was run here.

## Why not now

Recorded by the orchestrator on 2026-11-12 at 10:50 MST: demo sites are installed fresh and reloaded as a whole; these fixtures are not real community data. Resuming a partly loaded poll is therefore left out of the current work.

## Trigger and fix

Take this up if demo sites need supported in-place resume after an interrupted load, or the loader is reused for persistent community data. Reuse an existing fixture poll and insert its missing fixture votes; cover an interruption between the poll save and answer saves. Do not alter real members' answers to imitate fixture totals. This job changes no loader or data.

The founder may reverse this.
