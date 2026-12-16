---
created: 2026-11-11
title: Relayer: a safeExec retry after the first send mined gets 409, not the existing hash
area: web3
gate: launch
source: Codex relayer dedupe review, 3f075c8..dedupe 8e962c7 (25-REVIEWS.md, 2026-11-11), tagged LAUNCH under the orchestrator's pilot-grade ruling
---

## Problem

Codex [LAUNCH] [LOW] src/sends/safeExec.js:96: INHERITED declared gap. A retry after mining reads Safe nonce N+1 and fails simulation with 409, not the existing hash.

## Fix

Persist a stable signed-request identity and check it before simulation, so the retry gets the original hash. Do it before launch. Codex tagged it LAUNCH under the pilot-grade ruling. The lane's own judgement, not Codex's: the retry is refused at simulation, so no second send goes out; the caller gets a 409 and not the hash.
