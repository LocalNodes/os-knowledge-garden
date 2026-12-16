---
created: 2026-11-25
title: Decision payment save guard has no lock between its read and the write
area: localnodes_payment_decision (44-03 StoredPaymentGuard)
severity: HIGH (unverified, from reading; Codex first pass on 44-03)
gate: before any real-money network (laptop lead, 11-25 evening: plan 44-11 is off the cut condition for test-network cuts; the rating stays HIGH because a reopened payment is a money matter on a real network).
---

Codex's first pass on 44-03 (`.chief-reviews/codex-code-read-44-03.md`) rated this HIGH, unverified. The second pass (`.chief-reviews/codex-code-read-44-03-codex-second-pass.md`) calls it "an outstanding release dependency".

The finding: `StoredPaymentGuard.php:68` reads the stored payment, then checks approvals (:88) and status (:93). Nothing holds that read through core's write. Two saves can both pass against the same old row:
- the later one can drop an approval, or put an executed or cancelled payment back to pending;
- a receipt save holding an older copy can be refused because an approval landed during its network read.

Owner: 44-11 (not built). Its plan adds the fund's number lock, taken before any stored state is read, for a save that adds an approval, a save that cancels, and a delete. It also adds `PaymentLife::lockedState()` with a locking read (44-11-PLAN.md :51, :52, :131, :132).

Check this when 44-11 is read: does that lock cover the receipt-save half of the finding (pending to executed or failed, against a stale approval save)?

Changed 11-25 evening by the laptop lead under the owner's rule that a finding needing two actions at the same moment does not hold a test-network release: this no longer holds a test-network cut. It gates any real-money network. The condition on 44-07 and 44.2-03 (who is shown a payment) is unchanged. Its rating stays HIGH.
