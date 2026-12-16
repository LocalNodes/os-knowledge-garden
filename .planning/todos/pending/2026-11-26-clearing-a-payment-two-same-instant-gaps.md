---
created: 2026-11-26
title: "Clear this payment": two same-instant gaps (an approval dropped; an approver removed while waiting)
area: localnodes_web3 (StoredPaymentGuard::guardClearing, Clearing::clear())
source: Codex, both reads of the "Clear this payment" work at 327da1cc, 11-26 night (unverified: from reading, no run)
severity: LOW x2, marked "unlikely" by the reviewer; neither moves money
gate: none
---

1. A save that adds an approval to a clearing payment takes no lock and no locking read (StoredPaymentGuard::guardClearing). Two approvers saving at the same instant can each pass against the same stored approvals, and the second save drops the first approval; the clearing then needs that approver to sign again. Fix: guard clearing-payment saves under the fund's number lock with a locking read held through the commit; add a two-connection approval race.
2. Clearing::clear() checks that the person is a current approver before the locks, and not again under them. An approver removed while their press waits for a busy lock still gets the clearing made (a do-nothing payment that still needs the approvers' signatures). Fix: reload the approver list and the person, without caches, under both locks and check again; add a removal-during-wait test.
