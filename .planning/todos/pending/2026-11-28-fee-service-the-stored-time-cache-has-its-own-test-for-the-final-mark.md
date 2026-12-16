---
created: 2026-11-28
title: The fee service's stored-time cache has a test of its own for the final mark
area: gas-sponsor-relayer, tests and the mutation table (questionAskedAt)
source: Codex, second pass on the fee service's branch that reads only final blocks (11-28). Review log beside the hand-over: lead-handoff/chief/reviews/fee-service-early-question/
severity: LOW (the reviewer's rating); a coverage gap, not a payment fault
gate: none
---

The test rows whose stored time is not final also have no question key, so removing only the final-mark check from the cache condition leaves the tests green (the one mutation there removes both checks at once). Today's writers store a keyed row only as final.

Fix, later: a test row with a valid key, not final, and a stale time that must be read again from final blocks; and a mutation that removes only the final-mark check.
