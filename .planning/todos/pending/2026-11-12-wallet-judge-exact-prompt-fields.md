---
created: 2026-11-12
title: Match wallet test prompts by exact site and operation fields
area: test harness / wallet
source: Job 80; judge5-delta-codex.md and judge6-gate-codex.md
---

**MISMATCH — source scope:** the named reads establish hostname substring matching, but do not identify a line that compares the network by substring. The older judge5 delta also reports that an unrelated request in the same broad category could be confirmed. Judge6 records zero-click refusal for the cases it checked, not a blanket proof that every wrong prompt is refused. The recorded reason below is retained as the orchestrator's disposition, without extending those test results.

## Problem

The wallet test harness can accept text containing the expected site instead of matching a dedicated site field exactly. The filed leftover also includes matching the network by substring; its precise network-comparison line is UNVERIFIED in the supplied reads. A prompt that merely contains the expected text can be mistaken for the intended request.

Source read on 2026-11-12: `~/orch/judge6-gate-codex.md:11–13` identifies `judge-wallet.ts:36` (leaf path as given in that read) and says the hostname comparison remains a substring check. `~/orch/judge5-delta-codex.md:1–5` cites `tests/e2e-live/metamask-steps.ts:104,106,334,340,360,410` and `tests/e2e-live/governance/live-steps.ts:93`: route categories are broader than concrete operations, and the origin was logged rather than enforced. These are the existing readers' findings at their reviewed revisions, not a fresh code check.

## Why not now

Recorded by the orchestrator on 2026-11-12 at 10:50 MST: this is only the test harness; wrong prompts were refused before any click in the cases run; the wallet holds only test-network funds. This records the reason for deferral, with the source limits above.

## Trigger and fix

Take this up when broadening the wallet judge to more prompt/site/network combinations or any use beyond the isolated test-network wallet. Match the concrete operation, site/origin and network fields exactly before confirmation; add the same-category mismatch cases already requested by judge5. Establish the missing network-comparison location then. This job neither changes the harness nor runs it.

The founder may reverse this.
