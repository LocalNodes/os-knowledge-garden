priority: P2 | cluster: privacy
created: 2026-11-28
title: The stock report queue shows reports about members-only groups to site staff, until the reports step lands
source: the meetup set-up's probe, reading 1 (60-PROBE.md), and a second read on a recipe-built test site (plan 60-05). The report module is on after the meetup recipe. Stock's install grants `view inappropriate reports` and `close inappropriate reports` to the content manager and site manager, and `administer social_content_report settings` to the site manager. On the probe's site and on the test site no role held them; the probe reads that as the platform's role protection (from code, not shown by a run per permission). The administrator's fixed list withholds all three.

Stock's report queue lists every report on the site, and a report quotes the reported item. A report about something inside a members-only group therefore shows that item to a staff member who is not in the group, once a staff role holds the permission.

The reports step (who sees and who closes a report, including inside members-only groups) owns the fix. Until it lands, no staff role should be given the report permissions on a site that has a members-only group.
