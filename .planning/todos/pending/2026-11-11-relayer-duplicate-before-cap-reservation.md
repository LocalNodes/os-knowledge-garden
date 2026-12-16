---
created: 2026-11-11
title: Relayer: a duplicate send gets 429 when the cap is full, because reservation runs before the duplicate lookup
area: web3
gate: launch
source: Codex relayer dedupe review, 3f075c8..dedupe 8e962c7 (25-REVIEWS.md, 2026-11-11), tagged LAUNCH under the orchestrator's pilot-grade ruling
---

## Problem

Codex [LAUNCH] [LOW] src/sends/pipeline.js:68: INHERITED declared gap, also affecting safeExec. Reservation runs before the duplicate lookup, so a duplicate gets 429 when the cap is full.

## Fix

Check for duplicates before reserving, inside the same serialized queue operation. Do it before launch. Codex tagged it LAUNCH under the pilot-grade ruling. The lane's own judgement, not Codex's: a pilot is unlikely to fill a sponsorship cap, and the duplicate is refused, not sent.
