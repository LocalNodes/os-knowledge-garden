---
created: 2026-11-24
title: GroupNoticeCleanup::departedGroups() memo can go stale inside a long-running cron or queue process
area: houses
files:
  - html/modules/custom/localnodes_platform/src/Mail/GroupNoticeCleanup.php
  - html/modules/custom/localnodes_platform/src/QueryAccess/PrivateHouseQuerySubscriber.php
---

## Problem

LOW. `departedGroups($uid)` is memoised per service instance (`$departedGroupCache`). The memo is cleared by this process's own writes (`invalidateDeparture()`), not by another process's. A cron or queue worker that lives across many items could keep an old list after a web request records or clears a departure.

Checked, and why it is below HIGH: the only caller on a decision path is `DepartedAuthorAccess::departedGroupIds()`, which feeds the node listing exception in `PrivateHouseQuerySubscriber`. The notice delivery check (`delivery()`, `departedWithoutMembership()`), `canRetainView()`, the departure time and the "reading closed" flag all read the key-value store directly, with no memo. `departedGroupIds()` re-reads the closed flag on every call, and the listing condition re-reads the departure time. So a stale memo can at worst hide a leaver's own page from a listing (too little), or keep a listing exception for someone who has since rejoined, who can read those pages as a member anyway. It cannot reopen a closed reading or take a page from a current member.

## Solution

Only memoise inside a web request (for example key the memo on the request, or skip it when running under cron or the queue). Alternatively keep it and add a time limit. Cover with a unit case that a second process's write is seen.

## Update after the outside read (2026-11-24)

The Gemini read found one worse effect than the two above: when a departure is cleared in another process after the memo was filled, the listing condition was left as an empty SQL group and node queries for that person threw a syntax error (fails closed). That case is fixed in the review fix round (`PrivateHouseQuerySubscriber` adds the exception only when at least one house condition was built) and covered by `DepartedAuthorReadAccessTest::testADepartureClearedAfterTheListWasReadKeepsListingsWorking`, red before the fix. The memo itself is unchanged, so this todo stays for the under-listing case.
