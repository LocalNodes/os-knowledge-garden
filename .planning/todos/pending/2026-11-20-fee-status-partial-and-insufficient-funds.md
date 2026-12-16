# Fee-account status: partial reads and insufficient-funds errors (two MEDIUMs)

Found by the outside read of the fresh-site Send fix (2026-11-20). Both are inherited dependency behaviour, not introduced by the fix. Full findings and patches: `~/orch/cards/send-fix-read/READ.md`.

1. **Partial or unserved chains can become a Send-capable stored status.** When the sponsor serves several networks and one read fails or a network is not served, the stored status can still read as working, so Send appears on a fresh site after a public RPC outage. **Small invited pilot: yes.** Fix: store only a read where every served chain answered; otherwise store nothing (fail closed).
2. **The empty-account worst case is overstated.** If the relayer or RPC answers insufficient funds with another error code, an approved payment can stay pending and block an immediate retry. **Small invited pilot: yes.** Fix: map those errors to the plain "nothing was sent" outcome and leave the payment retryable, with a test for each code.

Do both with the practice-dollar card's follow-up or the next fund card, before the demo shows a payment.
