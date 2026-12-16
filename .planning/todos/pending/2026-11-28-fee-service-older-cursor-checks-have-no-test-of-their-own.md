---
created: 2026-11-28
title: The fee service's checks on an older release's cursor have no test of their own
area: gas-sponsor-relayer, the watcher's first scan after a move from an older release (tests)
source: Codex, first read of the first-scan change (11-28); the second read notes the same gap. Review logs beside the hand-over: lead-handoff/chief/reviews/fee-service-early-question/
severity: LOW (the reviewer's rating; rated unlikely on a small pilot)
gate: none
---

On a move from an older release the first scan starts at the older cursor minus the look-back. Two checks guard that start: the older cursor must be a whole number, and the start never goes below block 0 when the older cursor is smaller than the look-back. Removing either leaves every test green. The code handles both today; a later change could drop one unnoticed.

Fix, later: one test with a malformed older cursor and one with an older cursor below the look-back, each asserting that the scan goes on and its bounds are never negative; plus a mutation entry for each.
