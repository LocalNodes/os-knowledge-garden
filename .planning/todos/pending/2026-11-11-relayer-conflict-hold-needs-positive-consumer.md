---
created: 2026-11-11
title: Relayer: a conflict-held row must not settle when the next consumer lookup fails
area: web3
gate: launch
source: Codex relayer dedupe review, 3f075c8..dedupe 8e962c7 (25-REVIEWS.md, 2026-11-11), tagged LAUNCH under the orchestrator's pilot-grade ruling
---

## Problem

Codex [LAUNCH] [MEDIUM] src/queue.js:488: INHERITED, incompletely fixed. A conflict-held row settles if the next consumer lookup fails and returns null, even though the contradictory history has not changed. Reproduced through recheck: confirming/1,000 reserved became mined/150.

## Fix

Require a positive matching consumer before clearing an existing conflict hold, with a test that a failed lookup keeps the hold. Do it before launch. Codex tagged it LAUNCH under the pilot-grade ruling. The lane's own judgement, not Codex's: it needs a node returning contradictory history and then a failed lookup, which the ruling counts as two independent failures. Note that Codex's repro changes the spend accounting (confirming/1,000 reserved became mined/150).
