priority: P3 | cluster: fund

# Fund: an unlink in the same instant as a fund setup's check still has that one setup paid for

From reading, 2026-12-01. Codex twice, LOW, unlikely (.chief-reviews/fee-release/fund-codex-first.md, fund-codex-second.md). One fee at most; ships with this todo.

`SponsoredFundCreation` (src/Service/SponsoredFundCreation.php:503) checks the link, then asks the fee account. An organiser who unlinks in between leaves that one request paid for. The accounts send route has the same check-then-send shape (SafeTransactionController.php:764). Fix: one lock shared by unlink and the paid request, with the link checked again under it.
