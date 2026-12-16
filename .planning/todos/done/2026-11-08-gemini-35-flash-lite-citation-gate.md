---
created: 2026-11-08
title: Run the citation gate on gemini-3.5-flash-lite before the first Gemini-backed paying site
area: ai
resolves_phase: 23
files:
  - scripts/eval/
  - .planning/workstreams/v4/phases/23-self-serve-onboarding/23-06-SUMMARY.md
closed: 2026-11-11
closed_note: "Closed, not done: overtaken by the model-choice ruling (3.5-lite rejected, choice parked); lives on in model-choice-later; see TRIAGE-1111.md row 16."
---

## Problem

The Gemini backup chat model is `models/gemini-3.1-flash-lite` (orchestrator, 2026-11-08). `models/gemini-3.5-flash-lite` is listed by the API and is newer, but it hasn't been run through the citation-support gate.

## Solution

Before the first Gemini-backed paying site, run the Phase 22 citation gate on 3.5-flash-lite. Use the same pipeline and two-model labels as 23-16. The gate: 0 not supported, partly at most 10%, no partly answers in members-only, and at least 10 cited answers. If it passes, switch the backup and record a dated amendment in 23-06-SUMMARY.md. Evidence from the 23-16 runs is in `23-16-live-run.jsonl`.
