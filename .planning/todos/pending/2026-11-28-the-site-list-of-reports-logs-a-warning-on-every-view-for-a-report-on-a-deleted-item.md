---
created: 2026-11-28
title: The site list of reports logs a warning on every view for a report on a deleted item
area: moderation
source: the code read of the site manager's daily jobs, 28 November 2026 (49-REVIEW.md, IN-01, info; from reading, no run)
---

# The site list of reports logs a warning on every view for a report on a deleted item

**What happens.** The list's database condition keeps a report whose item is gone (it finds no row that says members-only). The check that runs afterwards treats a gone item as members-only and drops the report from the page, and writes a warning to the log each time the list is opened. The pager's count still includes the dropped row. Reports are normally deleted with their item, so this should be rare.

**Why it waits.** Nothing is shown that should not be: the second check drops the row. The cost is log lines and a count that can be one too high.

**To do.** Make the database condition drop a report whose item no longer exists, so both rules agree; or log once per request at a lower level. A test with a report left behind by a deleted item: not on the page, count right, no warning per view.
