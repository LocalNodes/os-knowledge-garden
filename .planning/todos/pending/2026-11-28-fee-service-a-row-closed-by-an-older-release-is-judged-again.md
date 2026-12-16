---
created: 2026-11-28
title: The fee service judges a question again when an older release closed it before its vote was final
area: gas-sponsor-relayer, the watcher's handling loop
source: Codex, second pass on the fee service's branch that reads only final blocks (11-28); the reviewer reproduced it. Review log beside the hand-over: lead-handoff/chief/reviews/fee-service-early-question/
severity: LOW (the reviewer's rating)
gate: none
---

A question that an older release already closed (for example an early final no, reported at once) stays closed when discovery refreshes it. The handling loop reads only open rows, so the new rule (an early final no stays watched until its vote is final, and is reported if the proposal passes) never applies to it. Limited to rows from before the upgrade; it misses an alert and moves no money.

Shown by a run on 2026-11-28: a database written by the published release was moved to the new head. Every question that release had closed stays unread there (no asking time, no key), not only an early no. Its deposit row is untouched by the move, and the head took the deposit back for such a row exactly once in a further run; nothing was sent twice. Not shown by that run: the deposit coming back onto the group's fee limit (the run's test data had no deposit entry for the row, so the service logged the credit as skipped; the published release and the new head name that entry the same way, from reading). Lines: lead-handoff/chief/reviews/fee-service-early-question/leg3-from-47126d0/.

Fix, later: one re-check of older closed rows once their block is final, without repeating alerts, and an upgrade test that starts with a closed row.
