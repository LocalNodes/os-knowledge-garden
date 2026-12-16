---
created: 2026-11-28
title: A failed payment saved by the released version keeps "Waiting for confirmation" in the payments list until someone opens its page
area: safe_smart_accounts, the payments list's own re-check
source: the accounts module's last fix round (11-28), branch late-first-look-reads-the-fund-number on the hub, head 94e643c; the last confirming read. The lane's own line; no reviewer's rating.
severity: not rated
gate: none; the badge is true (not yet looked at) and no send starts from the list
---

Only a payment's page looks at the fund's number for a failed payment that the released version saved without a record of having run. The list's own re-check covers pending payments only. So such a payment's badge says "Waiting for confirmation" without end if nobody opens its page.

To build: let the list's re-check look at these payments too, with the same three outcomes as the page (its own run found, the number went to another payment, not able to look).
