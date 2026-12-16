---
created: 2026-11-11
title: Relayer: a plain sequential Reality answer retry gets 409 already_answered before reaching the queue
area: web3
gate: launch
source: Codex relayer dedupe review, 3f075c8..dedupe 8e962c7 (25-REVIEWS.md, 2026-11-11), tagged LAUNCH under the orchestrator's pilot-grade ruling
---

## Problem

Codex [LAUNCH] [LOW] src/sends/reality.js:182: INHERITED. The behaviour is outside the new dedupe handling: an ordinary sequential answer retry meets the stored question and returns 409 already_answered before it reaches the queue.

## Fix

After authorization, check for the existing send before applying that state guard, so the retry gets the original hash. Do it before launch. Codex tagged it LAUNCH under the pilot-grade ruling. The lane's own judgement, not Codex's: the retry is refused before it reaches the queue, so no second send goes out; the caller gets a 409 and not the hash.
