---
phase: "49"
slug: "site-manager-daily-jobs"
status: verified
# threats_open = count of OPEN threats at or above workflow.security_block_on severity (the blocking gate)
threats_open: 0
asvs_level: 1
created: "2026-11-28"
---

# Phase 49 — Security

> Threat register built after the build (no plan of this phase held a threat model), by the security auditor reading the code at abefc46ed. No test was run by the audit: "closed" means the control is present at the cited lines. Paths: M = html/modules/custom/localnodes_platform/modules/localnodes_moderation, P = html/modules/custom/localnodes_platform.

---

## Trust Boundaries

| Boundary | Description | Data Crossing |
|----------|-------------|---------------|
| Site roles and a members-only group | the site manager and the administrator are kept out of items, reports and notices inside a members-only group | posts, topics, events, replies, report rows, notices, emails |
| Member and report | a member reports only what they can view | report rows |
| Organizer and other groups | an organizer reads and closes reports of her own group only | report rows |
| The walk's acting leg and any site that is not local | the leg acts (reports, removes, closes) | test actions |

---

## Threat Register

| Threat ID | Category | Component | Severity | Disposition | Mitigation | Status |
|-----------|----------|-----------|----------|-------------|------------|--------|
| T-49-01 | I | site report list and any view over report rows | high | mitigate | M/localnodes_moderation.module:63, M/src/Report/ReportListFilter.php:25-79 | closed |
| T-49-02 | E/T | the site's close address | high | mitigate | M/src/Routing/RouteSubscriber.php:20-21, M/src/Access/ReportAccess.php:32-41 | closed |
| T-49-03 | I | a report's own record | high | mitigate | M/localnodes_moderation.module:81-98 | closed |
| T-49-04 | E | site roles editing or removing inside a members-only scope | high | mitigate | P/localnodes_platform.module:303-353, P/localnodes_platform.install:125,168 | closed |
| T-49-05 | E | the removal calculator | high | mitigate | M/src/Access/OpenGroupRemovalCalculator.php:44-63 | closed |
| T-49-06 | E | the reply-removal hook | medium | mitigate | M/localnodes_moderation.module:32-44 | closed |
| T-49-07 | I | notices, emails and the generic alert | high | mitigate | M/src/Plugin/ActivityContext/GroupAwareReportActivityContext.php:23-46, P/src/Mail/GroupNoticeCleanup.php, M/src/Report/ReportNotices.php:23-85 | closed |
| T-49-08 | E | the organizers' Reports page | high | mitigate | M/src/Controller/GroupReportsController.php:41-46, M/src/Report/ReportScope.php:55-70, M/localnodes_moderation.install:63-68 | closed |
| T-49-09 | T | closing another group's report by id | high | mitigate | GroupReportsController.php:49-68, :79 | closed |
| T-49-10 | S/T | cross-site request to the organizers' close address | medium | mitigate | M/localnodes_moderation.routing.yml:23 | closed |
| T-49-11 | I | reporting an item one cannot view | medium | mitigate | M/localnodes_moderation.module:106-113, RouteSubscriber.php:26-27, ReportAccess.php:43-55 | closed |
| T-49-12 | S | a made-up address shows "removed" or "closed" | low | mitigate | GroupReportsController.php:258-291 | closed |
| T-49-13 | T | reporter's words and names on the organizers' page | medium | mitigate | GroupReportsController.php:174-183, :242 | closed |
| T-49-14 | I | the log line | low | mitigate | ReportListFilter.php:77 | closed |
| T-49-15 | E | a list built by the administrator around the filter | high | mitigate | the filter works on tables; P/src/Account/AdministratorPermissions.php:64-67; M/tests/src/Functional/SiteManagerDailyJobsTest.php:148 | closed |
| T-49-16 | E | "administer views" (Views UI) for the administrator role | medium | mitigate | P/src/Account/AdministratorPermissions.php WITHHELD ('administer views' => 'groups', commit 35bb7e32e); P/tests/src/Kernel/AdministratorAllowListTest.php (the withheld row; testOptionalViewsUiPermissionsAreClassified); P/tests/src/Functional/AdministratorAllowListInstallTest.php testSiteCannotAddTheListBuilder (200 on both pages before the line, 403 after); M/tests/src/Functional/SiteManagerDailyJobsTest.php:144-158 run again; logs evidence/*-before-line.txt and evidence/*-after-line.txt | closed |
| T-49-17 | T | taking a report back | medium | mitigate | AdministratorPermissions.php:522-524, P/localnodes_platform.install:337-340 | closed |
| T-49-18 | I | the whole-site export | medium | transfer | .planning/todos/pending/2026-11-24-export-scoped-allow-list-audit.md:43; the export is off on a fresh install | closed |
| T-49-19 | T | the acting leg against a site that is not local | medium | mitigate | tests/walk/playwright.config.ts:20-25, tests/walk/jobs.spec.ts:38-40 | closed |
| T-49-20 | D | scans with no limit (every report on each save and each view of the Reports page; every group in the calculator) | low | open | none | open (below the block level) |
| T-49-21 | R | nothing records who closed a report | low | open | none | open (below the block level) |
| T-49-22 | D | a report in a members-only group with no active organizer reaches nobody | medium | open | accepted for the pilot on 26 November in 49-04-SUMMARY.md:183; not yet in the log below | open (below the block level) |

Unverified note of the auditor (code reading, no run, not rated): after a group is made members-only by changing only its visibility field, the site's report list may be served from its cache for a while (the list's cache carries no group tag; ReportListFilter adds none). Open Social re-saves group content when visibility narrows, which clears it. No test reopens /admin/content/reports after the change.

---

## Accepted Risks Log

| Risk ID | Threat Ref | Rationale | Accepted By | Date |
|---------|------------|-----------|-------------|------|

No risk is accepted by this audit; the three open rows are with the person who decides.

---

## Security Audit Trail

| Audit Date | Threats Total | Closed | Open | Run By |
|------------|---------------|--------|------|--------|
| 2026-11-28 | 22 | 18 | 4 (none at the block level) | gsd-security-auditor (opus), retroactive register |
| 2026-11-28 | 22 | 19 | 3 (none at the block level) | gap closure 49-06 (G-49-2): one line and three tests, runs logged in evidence/ |

---

## Sign-Off

- [x] No open threat at or above the block level (high)
- [ ] The three open rows below the block level decided
