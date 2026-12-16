---
created: 2026-11-26
title: A bookkeeping save on a decision payment can write back older, empty approvals
area: localnodes_web3 (decision payments), safe_smart_accounts
source: Codex, both reads of the "payment nobody sends ends safely" work at 0096bb20, 11-26 night (unverified: from reading, no run)
severity: HIGH (kept at the reviewer's rating; two requests at the same instant, so shipped with this todo by the owner's rule of 11-25)
gate: before any real-money network; the receipt-save half of the stored-payment-guard todo
---

A save that changes no approval (description, send, receipt) takes no lock and no locking read. If it runs while another request adds the first approval, it can write back the older empty approvals; past the window, cron can then close a payment whose approval an approver already holds.

Fix: every linked-payment save reads its row with a locking read and keeps the stored approvals (not the fund's number lock, so a receipt save is never refused by a busy lock); add a two-request test, approval against a bookkeeping save, then cron.

Also (LOW, same read): `ExpiryScreensTest` invalidates a cache tag by hand. Assert the snapshot tag and the 60-second max-age instead.
