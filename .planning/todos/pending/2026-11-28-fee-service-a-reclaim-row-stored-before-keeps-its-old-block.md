---
created: 2026-11-28
title: The fee service lowers an existing reclaim row's starting block when a question's block is read again earlier
area: gas-sponsor-relayer, the watcher's store (insertQuestion)
source: Codex, first pass on the fee service's branch that reads only final blocks (11-28); the reviewer reproduced it. Review log beside the hand-over: lead-handoff/chief/reviews/fee-service-early-question/
severity: MEDIUM (the reviewer's rating; rated unlikely on a small pilot)
gate: none
---

A challenge stores the question's re-read block for taking the deposit back through an insert that leaves an existing row alone. When the question already has such a row (one an older release stored at a block the network later moved earlier), the earlier block is dropped, and taking the deposit back keeps starting after the first answer: "history:incomplete" on every retry. The deposit stays recoverable by hand. No payment is made wrongly.

Fix, later: when a question's block is read again earlier, lower the existing row's starting block to it, keeping its deposit accounting; plus a test that starts with an existing row.
