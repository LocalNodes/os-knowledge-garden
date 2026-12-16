priority: P3 | cluster: money
created: 2026-11-28
title: The accounts guide, a few comments and one allowance test say more than the code knows about a failed payment
area: safe_smart_accounts USERGUIDE.md (the "Couldn't confirm" line), comments in PaymentState, PaymentView, the services file and ReceiptStatusUpdater; tests/src/Kernel/DirectPaymentRuleTest.php
source: Codex second pass on accounts 5528b26, LOW, from reading. To be done in the comments-only pass before the next accounts tag.

- The guide says "A try to send it failed and the site can't tell whether the payment went out another way"; a stored failure can also come from a send that was never found. Say "The site couldn't confirm whether this payment went out."
- Comments still tie an unused-number read to "no money moved", say the search start is SEARCH_MARGIN_SECONDS before the payment (the check is five minutes), and keep "never reached the public record" and numbered fix labels.
- The allowance test inserts a failed payment with no send hash, so excluding unproven failures only when they keep a hash would pass. Add a case with a hash.
