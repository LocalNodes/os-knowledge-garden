priority: P1 | cluster: accounts

# Accounts: a failure record written by alpha12 is still trusted (launch gate)

The accounts release 1.0.0-alpha12 wrote its "this payment ran and failed" record for any failed verdict of a found run, also a receipt that only reverted with no failure event (`ReceiptStatusUpdater::applyFound()`). From 1.0.0-alpha13 the record is written only with the payment's own failure event, but a record already on a site is still trusted: on a site that ran alpha12 and holds such a record, the payment's page says no money moved, the payments list says "Didn't go through", and the payment stops counting against the direct-payment allowance.

Rating: HIGH (both Codex reads of 5528b26; "unlikely" by odds, kept HIGH under the money exception). Recorded as not reachable on a fresh install: no real site exists, and every site that ran alpha12 is a throwaway test or demo site (laptop lead's ruling, 2026-11-28, option 2 of `lead-handoff/questions/2026-11-28-accounts-old-failure-records-after-two-fix-rounds.md`).

Correction 2026-11-29 (from reading the tags, not run): the same writer, with the same condition, is in every accounts release from 1.0.0-alpha1 to 1.0.0-alpha12 (`applyFound()`: a FAILED verdict and a saved payment write the record; `ReceiptVerifier` returns FAILED for any receipt status other than 0x1, the same in alpha9 and alpha12; `ExecutionFinder` and `ReceiptVerifier` are identical between alpha9 and alpha12). So a site that ran alpha9, the version in our lock and on every published site, can hold such a record too, not only a site that ran alpha12. No published site ran alpha12 (the lock history shows alpha12 only on the check branch lock-raise-check-1128, never on main; from records, not read from the sites).

Before any real site exists, one of:
1. recreate every site that ran an accounts release before alpha13 (today every site with funds on; the fresh-demo recreation already ruled for funds-on demo sites covers them only if it also covers sites upgraded in place), or
2. ship the renamed record (a new name only the new code writes, so no older record is read as proof), with a test from a record the old writer produced.

Evidence: accounts worktree p441-setup-leak-run, `.chief-reviews/unproven-failure-r2-codex-first.md` and `-r2-codex-second-pass.md`.
