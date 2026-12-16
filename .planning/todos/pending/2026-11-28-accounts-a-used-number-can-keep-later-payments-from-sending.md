priority: P1 | cluster: money
created: 2026-11-28
title: A payment whose number the fund already used, but which the site has not seen as sent, can keep the fund's later payments from being sent
area: safe_smart_accounts, SafeTransaction::isNextExecutable() and canExecute(), the send route (SafeTransactionController, before its fresh number check)
source: Codex twice on accounts 5528b26 (branch unproven-failure-makes-no-money-claim), MEDIUM in both, pre-existing, shown by an in-memory run.

The send route orders payments by the rows this site has stored as sent. When payment 3 used its number on the fund but stays pending or failed here (a search that missed it, answers that disagreed), payment 4 is next on the fund yet the route refuses it with the not-enough-approvals answer, even with enough approvals. Nobody is told why.
Fix proposed: order by the fund's own number, read fresh, as the page's state already does; keep the stored rows only for what the site knows. Test: payment 3 pending at a used number, payment 4 approved, the send route accepts 4.
