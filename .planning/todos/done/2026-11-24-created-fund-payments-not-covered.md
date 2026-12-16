---
created: 2026-11-24
title: Payments from a fund the fee service created are not shown as covered (members would pay from their own wallet)
area: funds / payments / fee wallet
source: phase 45 planner finding (lane p45-fee-wallet-routes); ruling F1
status: resolved
resolved: 2026-11-24
resolved_by: "plan 45-11 (phase 45, D-26): relayer GET /status lists the bound site's confirmed created funds in createdFunds and gas_sponsor SponsorStatus::coversSafe() answers TRUE for them; still phase 39's: PaymentView.php:1109 switches its groups() read to coversSafe(), and the own-wallet payment branch and its text are replaced"
---

`safe_smart_accounts` `PaymentView.php:1109` decides whether a fund's payments are covered by reading the relayer's `GET /status` `groups` list, which lists only funds registered through voting set-up (`POST /groups`). Phase 45's D-24 lets the relayer accept sponsored sends from a fund it created (after confirmation) but deliberately leaves `GET /status` unchanged (naming, the watcher and `/send/ens` read the same list). So on a fresh site a created fund's payment page still treats payments as not covered and offers the member's own-wallet send, against F1 ("Members never pay network fees").

Fix (own card): either `GET /status` gains a separate list of created funds the site reads as covered, or PaymentView asks the client a direct "is this fund covered" question; plus the own-wallet payment branch (`PaymentView.php:674-689`, `SafeTransactionController.php:512` "Send it from your own wallet") is replaced by "waits, here is what makes it possible", as phase 45 did for group set-up.

Related: a member can set up a personal account from their own wallet and then link it as the group's fund (45-09 todo item 8).

Closed for the status half by plan 45-11: the fee service now lists the funds it created for the site, once their creation is confirmed, apart from the registered groups, and the site can ask one question, "does the fee service cover a send from this fund", through `SponsorStatus::coversSafe()`. A created fund reads as covered from the first status refresh after its creation is confirmed, so one cron interval later (or at once when the Network Fee Account page is opened). Still phase 39's: the payment page switches its read at `PaymentView.php:1109` from `groups()` to `coversSafe()`, and the own-wallet send on a group fund and its text are replaced.
