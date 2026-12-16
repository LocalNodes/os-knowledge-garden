---
created: 2026-11-12
title: Require exact capitalization of the practice-token dispatch word
area: practice token / workflow
source: Job 80; ptoken-delta-codex.md
---

## Problem

The practice-token deployment workflow accepts `deploy` as well as `DEPLOY`: its expression compares strings without case sensitivity. The confirmation word therefore does not enforce the exact capitalization stated by the dispatch check.

Source read on 2026-11-12: the latest supplied `ptoken-*-codex.md` is `~/orch/ptoken-delta-codex.md`, read of `3423365c..44bac877`. Its line 21 cites `.github/workflows/practice-token.yml:60`, rates this pre-existing caveat LOW and retains the manual-dispatch/main restrictions. Its overall verdict is MERGE; this item was not reported as a new defect in that delta.

## Why not now

Recorded by the orchestrator on 2026-11-12 at 10:50 MST: this deploys only a test-network token with no value, and dispatch is limited to maintainers on main. Those are the recorded grounds for leaving the capitalization check for later.

## Trigger and fix

Fix this before widening who can dispatch or reusing the workflow for anything with value. Pass the input as an environment variable and make the shell require the exact case-sensitive `DEPLOY` value before deployment, as the outside read recommends. No workflow or deployment is changed here.

The founder may reverse this.
