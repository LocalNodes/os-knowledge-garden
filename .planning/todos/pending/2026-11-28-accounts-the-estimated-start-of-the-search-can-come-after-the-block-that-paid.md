---
created: 2026-11-28
title: The estimated start of the search for a payment's run can come after the block that paid, on a network faster than its configured block time
area: safe_smart_accounts, the look-up of a payment's own run
source: the second-pass read over the accounts release since the published version (11-28), branch late-first-look-reads-the-fund-number on the hub, head 94e643c. How the reviewer showed it is not recorded here; read its file (late-first-look-final-second-pass.md in the accounts worktree's review folder) before building.
severity: HIGH (the reviewer, under the money exception; "unlikely on a pilot restricted to correctly matching two- or twelve-second entries; the supplied module does not establish that restriction")
gate: stops the tag request for this release; the choice to ship with it named or to hold is with the laptop lead and the owner
status: CLOSED 2026-11-29, in accounts b1dd41f (in alpha13 e95fff4 and the candidate 48836a8); rating kept HIGH as given
---

The search for a payment's own run starts from a block estimated from the network's block time. On a network that makes blocks faster than its configured time, a late first look can start after the block that paid, so the run is never found and the page can say the payment did not go through. The reviewer notes the same formula already served the older path for sends without a hash.

To build, as the reviewer says: a proven start, such as a recorded creation block, in place of the estimate. Related: the todo on a long search that can keep starting again.

## Closed, 2026-11-29

Closed by b1dd41f: `ReceiptStatusUpdater::searchFrom()` checks the guessed start against that block's own time, with a margin, and steps back up to 12 times. If no block can be checked it decides nothing. All three searches use it.

Regression receipt: `SendReconcileTest::testFasterNetworkThanItsEntryStillFindsTheRun` failed on 94e643c (`~/executor-runs/unproven-failure/red-94e643c.txt`) and passes in the whole suite at 48836a8 (`~/executor-runs/fee-not-in-use/exactset-accounts-48836a8.txt`, OK 1236 tests). It is backed by `testSearchStartAllowsForClockDifference` and `testUncheckedSearchStartDecidesNothing`.

What is left is not this finding: a saved start never widens if the site's clock runs ahead (the MEDIUM todo on a start that can widen).
