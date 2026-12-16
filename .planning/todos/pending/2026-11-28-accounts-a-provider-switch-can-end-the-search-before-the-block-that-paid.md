---
created: 2026-11-28
title: A switch between network providers can end the search for a payment's run before the block that paid it
area: safe_smart_accounts, the look-up of a payment's own run
source: the second-pass read over the accounts release since the published version (11-28), branch late-first-look-reads-the-fund-number on the hub, head 94e643c. Evidence as the reviewer gave it: an in-memory run with the real chain client.
severity: HIGH (the reviewer, under the money exception; "plausible, low-frequency pilot failure during RPC trouble")
gate: stops the tag request for this release; the choice to ship with it named or to hold is with the laptop lead and the owner
status: the harm it was rated for is resolved (b1dd41f, 5528b26); the mechanism and the blocked-send behaviour below stay tracked here; rating kept HIGH as given
---

The site's access to the network can switch providers between reading the fund's number and reading the height. If the second provider is behind, the search ends before the block that paid. In the reverted-send path the payment is then saved as failed, and the page's later check skips it because its send hash is kept. The page can then say the payment did not go through although it paid. Nothing is sent by this; a person could trust the line and propose the payment again.

To build, as the reviewer says: tie the search to a block that covers the number read; show the waiting line while that cannot be shown. Test: two providers, the second behind, the paid block between them.

## Where it stands, 2026-11-29 (candidate 48836a8)

**Resolved: the false "didn't go through".** In b1dd41f, with 5528b26 for the list, scripts and allowance, a payment the short search left `failed` reads "Couldn't confirm" on its page, in the payments list and in the scripts. The page offers no Send. It keeps counting against the direct-payment allowance. Both send routes refuse it with 409 because its number is used. Every page open searches again, and the payment heals to Sent.

Regression receipt: `SendReconcileTest::testRevertedSearchOneBlockShortIsSentOnALaterOpen` failed on 94e643c and passes at 48836a8 (OK 1236 tests). It models the switch as one node answering a height one block short, not two real providers.

**Still tracked here:**
- `usedNumberOutcome()` still reads the fund's number and the chain height in two separate calls. Nothing ties the search end to a block that covers the number read: the reviewer's fix is not done.
- Until someone opens the payment's page, the row stays `failed`, and later payments of that fund can't be sent through the site (the existing MEDIUM on a used number).
- No test with two real providers.
