priority: P2 | cluster: money
created: 2026-11-28
title: A failed or replaced payment's re-looks need a per-payment throttle and lock, and a search start that can move back later
area: safe_smart_accounts, ReceiptStatusUpdater settleFailed(), settleReplaced(), recheckExecution(), the checked search start; PaymentView::page()
source: Codex twice on accounts b1dd41f and 5528b26, MEDIUM and LOW, from reading and runs. Kept out of the fix by its brief.

- No per-payment throttle or lock: every open of an undecided payment's page reads the chain, and an unfinished Replaced look skips its interval. A viewer reloading one page makes repeated reads (MEDIUM).
- PaymentView::page() re-looks before it decides whether the viewer gets the payment's details, so a viewer of the shortened page can start the reads (MEDIUM; no data shown by it).
- After a found run's receipt disagrees and a send watch is already old, one look can search twice (MEDIUM/LOW, unlikely).
- The search start rests on the site's clock and the node's block time within five minutes; once kept it never moves back, so a clock wrong by more hides the run for good (MEDIUM, unlikely).
- The personal payment page keeps a failed state in cache for up to a minute (LOW).
- A failed payment never found keeps counting against the direct-payment allowance for good; a vote can still pay (LOW, by design: never free room on absence alone). A payment whose number another payment the site knows ran could be shown as proven unpaid (LOW).
Fix proposed: one lock and interval per payment covering unfinished and failed looks; decide the viewer before the reads; let a kept start widen back to the fund's creation block; no cache for undecided outcomes.
