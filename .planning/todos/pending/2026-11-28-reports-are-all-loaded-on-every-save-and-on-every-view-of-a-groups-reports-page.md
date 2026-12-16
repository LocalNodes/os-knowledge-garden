---
created: 2026-11-28
title: Reports are all loaded on every save and on every view of a group's Reports page
area: moderation
source: the security read of the site manager's daily jobs, 28 November 2026 (49-SECURITY.md, T-49-20, low)
---

# Reports are all loaded on every save and on every view of a group's Reports page

**What happens.** Nobody has to do anything wrong; it is load that grows with the site.

- Every save of a topic, event, post or group, and every change of an item's link to a group, loads every report on the site and its notices (`ReportNotices::sweep()`, called from `localnodes_moderation.module`).
- Every view of a group's Reports page loads every open report on the site before it keeps the group's own (`GroupReportsController`).
- The rule that lets the site manager remove items outside members-only groups loads every group (`OpenGroupRemovalCalculator`).

**Why it waits.** The first sites are one small community each, with a handful of reports.

**To do.** Ask for the reports of one item or one group in the query itself, and for the groups by their visibility, with a limit on each list; a test with a few hundred reports that counts the loads.
