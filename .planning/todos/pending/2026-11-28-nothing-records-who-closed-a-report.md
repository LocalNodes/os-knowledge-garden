---
created: 2026-11-28
title: Nothing records who closed a report
area: moderation
source: the security read of the site manager's daily jobs, 28 November 2026 (49-SECURITY.md, T-49-21, low)
---

# Nothing records who closed a report

**What happens.** A site manager closes a report on the site's list, or an organizer closes one on her group's Reports page. The report is marked closed and nothing keeps who closed it or when. Open Social's own close does the same; ours (`GroupReportsController::close()`) follows it.

**Why it waits.** Low: on a small site the people who can close a report are few and known.

**To do.** Keep the closer and the time with the report (a field on the report's record, or a log line that names no item inside a members-only group), and show them to the people who may read that report. A test for both close paths.
