---
title: "Withdraw this payment: a member-facing way to take back a payment that has not been sent"
area: payments
created: 2026-11-24
source: phase 44 research (Open Question 1), lead decision D-06/D-23 in 44-CONTEXT.md
gate: pilot
---

No route lets anyone cancel, withdraw or delete a payment from a fund (only group_treasury's withdrawal of unapproved approver changes writes `cancelled`). After phase 44, a payment linked to a decision holds its amount against that decision's "up to" total until it fails, so a mistaken payment uses up part of an agreed decision.

Build a "Withdraw this payment" action for the proposer or an approver before the payment is sent: set `cancelled` under the fund's nonce lock, create a nonce filler (`createNonceFiller()`) so later payments are not stuck, refuse while a send is open (`ReceiptStatusUpdater::sendOutcomeOpen()`), and test that the decision's amount is freed. Money-moving code: its own plan, cross-model read and tests.

**Smallest shape (laptop lead, 11-24; gate: pilot).** Who: the person who proposed the payment, or any approver of the fund, while the payment has not been sent (no send started, nothing waiting for a receipt). Approvals already given stop counting at once: the payment is marked withdrawn and can no longer be approved or sent, and a no-op payment takes its place in the fund's order so the payments after it are not held up and the old approvals can never be used. The decision's amount: what the payment held is released straight away and shows again as "left" on the decision. This adds a button people will see, so it goes on the roadmap as its own small piece with a screen for the owner (H6) before it is built.
