---
created: 2026-11-12
title: Bound the accessibility baseline for unnamed stream links
area: accessibility / test baseline
source: Job 80; t-applook-codex.md
---

## Problem

The app-look accessibility test accepts any number of unnamed stream links whose address matches `/open/images/<number>/<number>`. A newly introduced link matching that pattern can pass as a known baseline issue instead of failing the check.

Source read on 2026-11-12: `~/orch/t-applook-codex.md:9`, “The baseline still admits new violations,” MEDIUM. It cites `tests/a11y/app-look.spec.ts:46` and `:98`. The reader's in-memory probe accepted 50 extra matching violations through `unexpectedIn()`. This filing concerns that unlimited baseline only, not the other app-look findings.

## Why not now

Recorded by the orchestrator on 2026-11-12 at 10:50 MST: this is test strictness, not a shipped defect. A reliable limit needs deterministic seeded stream content, which the demo-sites work supplies. The baseline correction waits for that content.

## Trigger and fix

When the demo work supplies deterministic seeded stream content, baseline the specific instances for each screen and width. Then one additional unnamed link must fail instead of matching an unlimited exception. This job makes no accessibility or rendering claim and changes no test or screen.

The founder may reverse this.
