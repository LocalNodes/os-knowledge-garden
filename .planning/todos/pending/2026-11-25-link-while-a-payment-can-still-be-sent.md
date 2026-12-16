---
created: 2026-11-25
title: Linking an account to a group while a payment of it can still be sent (two HIGH, for the send-hold plan)
area: group_treasury PaymentWaitingCheck / TreasuryLinkForm / group_treasury.module presave; safe_smart_accounts SafeTransactionService approvals, SafeTransaction::canExecute
source: Codex scoped confirm of GT 0d64328 (SSA 18f2dba), .chief-reviews/vfr-link-touch-codex-confirm.md in the voted-fund-refusal worktree: "Verdict: not fixed (2 HIGH)"
severity: HIGH (Codex's rating; both from Codex's reading plus an in-memory check, not a kernel run; the first was also seen by the builder's probe run)
gate: the send-hold plan; the branch stays out of public cuts until that plan lands (laptop lead, 11-25)
---

# Linking while a payment of the account can still be sent

The laptop lead's one bounded change refuses to link an account to a group while it has an approved payment not yet sent ("This account has a payment waiting to be sent. Send or cancel it, then link the account."). Two gaps remain. In each, one payment's own-wallet send and the community's send can both be asked (one fee wasted; the payment cannot go out twice).

1. A FAILED payment that still has enough approvals does not block the link, yet it can still be sent: the send endpoint refuses only executed and cancelled payments. Builder's probe: precheck=200, linked=yes, coverage=covered, the fee account asked once (/home/dev/executor-runs/39/p39-switch/link-probe-failed-approved.txt). Fix direction: block on whatever the send endpoint would still accept (SafeTransaction::canExecute's status rule), not on a separate list.
2. Approval and linking are not serialized: the link checks under its own lock, but saving an approval takes no lock, so an approval saved between the link's last check and its commit is not seen; the owner can then fetch approvals and pass the wallet's pre-check before the link commits. Fix direction: one shared lock (or the hold plan's per-fund attempt record) taken by both approving and linking.

Also noted (not rated HIGH): a payment approved after the link is not covered by this rule (the interim's community-only send covers it once the fund is a group's); "Send or cancel it" may be impossible: no route sets a payment to cancelled, so a payment the fund has moved past, or one held after an unknown outcome, can block linking for good (from reading). Unlinking and relinking a fund with an approved unsent payment is now refused (SG test adjusted).
