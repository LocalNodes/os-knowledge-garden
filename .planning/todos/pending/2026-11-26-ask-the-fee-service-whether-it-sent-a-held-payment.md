---
created: 2026-11-26
title: Ask the fee service, once it answers again, whether it sent a held payment
area: gas_sponsor (sendStatus), gas-sponsor-relayer, safe_smart_accounts SendAttempts (phase 48)
source: the laptop lead's Q2 answer, 11-26 (register F43): "strict now (the do-nothing payment); ask-the-service later, as a todo."
severity: improvement, not a defect
gate: none; after phase 48
---

When a community send's answer was "maybe sent" (for example the hosting gateway answered for a fee service that was down), the payment is held under its attempt. Today the only ways past are the public record or the organizer's do-nothing payment, which costs one fee.

Later: once the fee service answers again, the site asks it whether it sent anything for this payment. If it answers a definite "nothing" for this payment at this number, the attempt closes as unused with no organizer step and no extra fee.

gas_sponsor has `sendStatus(chain, hash)` (GasSponsorInterface.php:263 @546eece), but it is keyed by a transaction hash, and a held send has none. Unknown: whether the relayer can answer by payment (safeTxHash) or by attempt. Its dedupe store (`db.js`) is the place to check first.
