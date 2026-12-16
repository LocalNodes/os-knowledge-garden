---
created: 2026-11-28
title: The fee service writes its first-scan line again each minute while the first log read keeps failing
area: gas-sponsor-relayer, the watcher's first scan with no cursor
source: Codex, both reads of the first-scan change (11-28). Review logs beside the hand-over: lead-handoff/chief/reviews/fee-service-early-question/
severity: LOW (the reviewer's rating, given by both reads)
gate: none
---

With no cursor at all, the service writes one plain line before its first scan, saying how far back it looked. If the first log read fails (the network's endpoint is down at start-up), no cursor is saved, so each tick writes the line again until a read succeeds: once a minute per module during the outage. The harm is log noise only; nothing is read wrongly and no payment is touched.

Fix, later: remember that the line was written for this chain and module, independent of the scan's progress; extend the no-cursor test with a failing first range and assert one line.
