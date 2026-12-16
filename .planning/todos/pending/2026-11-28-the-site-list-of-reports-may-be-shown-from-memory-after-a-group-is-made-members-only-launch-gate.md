---
created: 2026-11-28
title: The site's list of reports may be shown from memory after a group is made members-only
area: moderation
gate: launch
source: a note from reading the code in the security read of the site manager's daily jobs, 28 November 2026 (49-SECURITY.md). From reading, no run, not rated.
---

# The site's list of reports may be shown from memory after a group is made members-only

**Label.** From reading the code only. No run shows it; it is not rated. The only person it concerns is a site manager or an administrator (site-wide staff).

**What might happen.** A member reports an item in a group anyone can read; the site manager sees the row on the site's list of reports. Later the group is made members-only by changing only its visibility setting. The list keeps its results in memory under the names of the things it lists, and no group is among those names, and our filter (`ReportListFilter`) adds none. So the site manager might be shown the old row for a while, where the rule says nothing of a members-only group reaches a site role.

**What narrows it.** Open Social saves the group's content again when a group's visibility narrows, and that clears the list's memory.

**The one test that settles it.** As the site manager open /admin/content/reports while the group is open and see the row; save the group with members-only visibility; open the list again; assert no row and none of the report's words in the page source. If it fails: the list's memory carries the group's name (a cache tag from `ReportListFilter`), and the test stays.

## Rated by a reviewer (2026-11-28)

Codex, first read of the built work on 63430ebe5 (`.chief-reviews/49-build-codex-first-pass.md`, finding 1): **HIGH**, from reading, no run; kept at HIGH under the private-data exception, with the reviewer's own words "Additional lists are unlikely on a small pilot". What it adds to the note above:

- `ReportListFilter.php` (about line 56) adds no cache dependencies on the groups or items whose privacy decides its results. Views restores cached results and the total, and only then runs the module's filter, which takes the newly private rows out but leaves the old total and pager.
- A list of reports only (one the first account would have to build; site roles cannot) depends only on the reports, so it can keep a report's words after its item is made members-only. For the stock list the narrower case is an old count or pager until the content-update batch ends.
- Who can read it: only people who hold "view inappropriate reports", which the install gives to the site manager, the content manager and the administrator, and to nobody else (read in `social_content_report.install` and `localnodes_moderation.install` on 63430ebe5; the existing-site leg read back that the site manager holds it).
- The fix named: clear the report lists' memory whenever an item's or group's privacy or place changes, also when the notice sweep deletes nothing; give both the results and the rendered page those dependencies; a test that warms a report-only list and its pager, changes privacy and asks again.
