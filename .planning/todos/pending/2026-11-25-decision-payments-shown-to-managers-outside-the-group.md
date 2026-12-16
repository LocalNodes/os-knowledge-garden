---
created: 2026-11-25
title: A decision's payment shows payee, amount and proposer to managers who are not members (cut condition)
area: safe_smart_accounts PaymentView and SafeTransactionController::transactionApiAccess; phase 44 plans 44-07 (pages) and 44.2-03 (who may send and read, register D31)
source: both Codex reads of phase 44's plan 44-02 at f177b475 (`.chief-reviews/codex-code-read-44-02.md` and `-codex-second-pass.md` in the p44-payment-decision-link worktree)
severity: HIGH (the reviewer's rating; kept; from reading, not run)
gate: HARD CONDITION (laptop lead, 11-25): plans 44-02 and 44-03 reach no public cut and no site before 44-07 and 44.2-03 are built and read.
---

Plan 44-02 turns an agreed money decision into a pending payment. That payment carries the payee, the amount and the proposer, and the existing payment pages and the payment data route still show them to site managers and administrators who are not members of the group. Registers D28, D29 and D31 say they are not shown.

The fix is already planned where it belongs: 44-07 (the pages) and 44.2-03 (who may send and who may read). Nothing is changed in 44-02 for it. When both are built, a test with a manager who is not a member closes this todo.
