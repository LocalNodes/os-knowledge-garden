---
created: 2026-11-11
title: Relayer: a duplicate Reality answer after a failed insertQuestion leaves the reclaim record missing
area: web3
gate: launch
source: Codex relayer dedupe review, 3f075c8..dedupe 8e962c7 (25-REVIEWS.md, 2026-11-11), tagged LAUNCH under the orchestrator's pilot-grade ruling
---

## Problem

Codex [LAUNCH] [MEDIUM] src/sends/reality.js:185: INTRODUCED. After the first insertQuestion fails, duplicate answers skip repairing the missing reclaim record.

## Fix

Persist the reclaim metadata with the original queued send, and replay that record idempotently on a duplicate. Do it before launch. Codex tagged it LAUNCH under the pilot-grade ruling. The lane's own judgement, not Codex's: it needs the first insertQuestion to fail and then a duplicate answer.

## Question to answer before any pilot uses a real bond (todo triage, 2026-11-11)

The waiver to launch grade assumed two independent failures. The triage points out that one failed `insertQuestion` followed by an ordinary retry may be enough. Before real bond money is used, the Phase 25 owner shows whether a recoverable bond or reclaim can be lost that way and what a person can do to recover it. If money can be lost, this part moves to before that pilot. The first pilots are library-only, so nothing is blocked today.
