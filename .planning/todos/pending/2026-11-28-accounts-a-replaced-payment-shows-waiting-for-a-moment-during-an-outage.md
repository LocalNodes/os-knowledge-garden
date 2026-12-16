---
created: 2026-11-28
title: A payment settled as Replaced shows "Waiting for confirmation" when opened while the network cannot be read
area: safe_smart_accounts, the payment page
source: the accounts module's last fix round (11-28), branch late-first-look-reads-the-fund-number on the hub, head 94e643c; the last confirming read. From the reviewer's read; present before this round.
severity: LOW (the reviewer: a limitation that was already there, not introduced by the round)
gate: none; a wrong status for a moment, no money
---

A dropped payment that the site settled as Replaced, opened while the fund's reading fails, shows the waiting line, because the dropped-send check runs before the Replaced record is read. The next open that can read shows Replaced again.

To build: read the settled Replaced record before the dropped-send check. Test: dropped, settled as Replaced, the fund unreadable, the page.
