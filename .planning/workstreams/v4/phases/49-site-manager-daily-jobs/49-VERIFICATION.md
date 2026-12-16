---
phase: 49-site-manager-daily-jobs
verified: 2026-11-28T21:25:00Z
status: human_needed
score: 9/9 must-haves verified
covered_files:
  - ".planning/workstreams/v4/phases/49-site-manager-daily-jobs/49-01-PLAN.md"
  - ".planning/workstreams/v4/phases/49-site-manager-daily-jobs/49-01-SUMMARY.md"
  - ".planning/workstreams/v4/phases/49-site-manager-daily-jobs/49-02-PLAN.md"
  - ".planning/workstreams/v4/phases/49-site-manager-daily-jobs/49-02-SUMMARY.md"
  - ".planning/workstreams/v4/phases/49-site-manager-daily-jobs/49-03-PLAN.md"
  - ".planning/workstreams/v4/phases/49-site-manager-daily-jobs/49-03-SUMMARY.md"
  - ".planning/workstreams/v4/phases/49-site-manager-daily-jobs/49-04-PLAN.md"
  - ".planning/workstreams/v4/phases/49-site-manager-daily-jobs/49-04-SUMMARY.md"
  - ".planning/workstreams/v4/phases/49-site-manager-daily-jobs/49-05-PLAN.md"
  - ".planning/workstreams/v4/phases/49-site-manager-daily-jobs/49-05-SUMMARY.md"
  - "html/modules/custom/localnodes_platform/localnodes_platform.module"
  - "html/modules/custom/localnodes_platform/modules/localnodes_moderation/localnodes_moderation.install"
  - "html/modules/custom/localnodes_platform/modules/localnodes_moderation/localnodes_moderation.module"
  - "html/modules/custom/localnodes_platform/modules/localnodes_moderation/src/Access/OpenGroupRemovalCalculator.php"
  - "html/modules/custom/localnodes_platform/modules/localnodes_moderation/src/Access/ReportAccess.php"
  - "html/modules/custom/localnodes_platform/modules/localnodes_moderation/src/Controller/GroupReportsController.php"
  - "html/modules/custom/localnodes_platform/modules/localnodes_moderation/src/Report/ReportListFilter.php"
  - "html/modules/custom/localnodes_platform/src/Access/MembersOnlyScope.php"
covered_digest: "v4:sha256:95bff7c597bd37317eae9377abaedcc0a741074a9e865488e3b3a7839e6f988e"
behavior_unverified: 0
overrides_applied: 0
human_verification:
  - test: "Run the existing-site leg again on the final branch head (published version moved to this image), then open the organizer's Reports page on a phone-width window on that moved site."
    expected: "The Reports tab is in view in the group's tab strip. The leg's first line is still FAIL for the two assistant-widget overlaps that the published version also has; the third BROKEN LOOK line (Reports tab out of view) is gone."
    why_human: "The tab-strip fix (6f6aadaae) came after the only existing-site run (ca0f59d39). 49-05-SUMMARY says the leg was not run again. The fix is proved on a fresh site (12 of 12 in view, was 21 of 42), not on a moved one. Which look lines the lane accepts is the lane's decision."
  - test: "Settle Q8 (does the administrator role keep 'administer views') and put 'administer views' on one of the two lists in AdministratorPermissions before any cut or site takes this phase."
    expected: "The permission is classified (recommendation: withhold, account 1 only), so a later Views UI cannot hand the administrator a way to copy the reports list with query rewriting off."
    why_human: "Hard cut condition D-09 names this as the laptop lead's decision. Today the permission is on neither list, so the role does not hold it (SiteManagerDailyJobsTest.php:148 asserts that). It is not classified (security register T-49-16, open)."
---

# Phase 49: The site manager's daily jobs: Verification Report

**Phase Goal:** A site manager (and so the administrator) edits any site page and removes any post, topic, event or reply outside members-only groups; Open Social's reporting is on, so a member can report and a manager sees and closes reports outside members-only groups. Inside a members-only group the site manager is not in, the group's organizers get the report and moderate; the site manager sees and can do nothing there. Register G17.
**Verified:** 2026-11-28
**Status:** human_needed
**Re-verification:** No, initial verification.

The ROADMAP goal reads "Plans only", but all five plans were built and executed on branch `build-site-manager-jobs`. I verified the code on this branch. I ran the key test classes myself in this project's DDEV web container (results below). I did not rely on the SUMMARY.md claims.

## Goal Achievement

### Observable Truths

ROADMAP gives no separate success-criteria list, so these nine truths were derived from the goal and merged with the plans' must_haves.

| # | Truth | Status | Evidence |
|---|-------|--------|----------|
| 1 | The site manager removes any topic, event, post, photo post and reply outside members-only groups (no group, public group, community group, group-only item in a public group). | VERIFIED | `OpenGroupRemovalCalculator.php` gives `delete any group_node:topic/event entity` only in groups that are not members-only. `localnodes_moderation_comment_access()` allows delete only. The install grants the permissions (`localnodes_moderation.install`) and `_localnodes_platform_house_role_allowed_permissions` keeps them (`localnodes_platform.install:313-322`). I ran `SiteManagerRemovalTest`: OK (34 tests, 1664 assertions). I ran `SiteManagerDailyJobsTest` (real page requests): OK (1 test, 146 assertions). |
| 2 | The site manager edits any site page (page and landing_page) but not a member's topic. | VERIFIED | Grants `edit any page content` and `edit any landing_page content`. `SiteManagerDailyJobsTest` saves a page by another account (line 95-98) and passes. The removal table keeps the "edit a member's topic stays refused" row. |
| 3 | Inside a members-only group the site manager is not in, the site manager can do nothing: no site role reaches an item there (remove, edit), as a non-member or a plain member. | VERIFIED | `_localnodes_platform_private_house_access()` plus `_localnodes_platform_member_may_change()` (`localnodes_platform.module:~300-370`): only the owner or a membership role of the account's own, not a synchronized one, may change another's item. The calculator makes no item for a members-only group. Passed: `SiteManagerRemovalTest`, `SiteRolesOutsideMembersOnlyGroupTest` (14 tests, 804 assertions), `MembersOnlyScopeTest` (3 tests, 110 assertions) and the 403 loop in `SiteManagerDailyJobsTest`. |
| 4 | Open Social's reporting is on, and a member can report a post, topic, event or reply they can see, and not one they cannot view, and not twice. | VERIFIED | `localnodes_moderation.info.yml` requires `social:social_content_report`. The platform requires the module (`localnodes_platform.info.yml:53`). `localnodes_moderation_flag_action_access()` and `ReportAccess` (the `flag.field_entry` route) check view access. The form validate refuses a second report. `MemberReportsTest`: OK (1 test, 135 assertions). It covers the 403 on a second report, a second POST adding no report, the help line for each of three places and the "Reply" label. |
| 5 | A manager sees the reports outside members-only groups and closes them. The list, the count, every copy or relationship view of it and the close route leave out members-only reports. | VERIFIED | `ReportListFilter::alterQuery()` is a `hook_query_views_alter` that keys on the `flagging` table, not the view id. It has an SQL NOT EXISTS via `MembersOnlyScope::sqlCondition` and a post-execute second wall. `ReportAccess` (kind `close`) is added beside the stock `_custom_access` by `RouteSubscriber`. `localnodes_moderation_flagging_access` forbids a record on a members-only item except for its organizers. I ran `SiteReportsListTest`: OK (1 test, 350 assertions), which checks the page source for item words, the count and 403 on close. A recorded mutation run (`evidence/m-SiteReportsListTest-query-alter-off-948fc438f.txt`) shows it going red with the filter off. |
| 6 | A report on an item inside a members-only group reaches that group's organizers and not the site manager or administrator: notice, email and generic alert, including after the group is made members-only later. | VERIFIED | `GroupAwareReportActivityContext::getRecipients()` sends only to active members whose own membership role holds `see and close reports in this group`. `ReportNotices::sweep()` is run on entity update and on group-content insert, update and delete. I ran `ReportNoticeTest`: OK (10 tests, 539 assertions). I ran `ReportNoticeAfterPrivacyChangeTest`: OK (1 test, 83 assertions). I ran `OrganizerReportEmailTest`: OK (4 tests, 175 assertions). I ran `NoticeDepartureAccessTest`: OK (3 tests, 162 assertions). |
| 7 | The group's organizers moderate in their group: they remove any kind of item, in members-only and open groups. | VERIFIED | The removal table includes the organizer row for each kind, including both reply kinds. The organizer role is Open Social's `flexible_group-group_manager`, used as it is. `SiteManagerDailyJobsTest` has the organizer removing each kind through the pages (line 138). |
| 8 | An organizer's Reports tab at `/group/{group}/reports` shows the open reports of that group only, with View, Remove and Close report, and gives a 403 and no tab to everyone else, including the site manager and administrator (unless they also hold the organizer role there). Closing another group's report by id is refused. | VERIFIED | `GroupReportsController::access()`, `closes()` and `closeAccess()` (`routing.yml`: `_custom_access` and `_csrf_token`). The install grants `see and close reports in this group` to the group_manager role of each group type, never to a synchronized role. I ran `OrganizerReportsTest`: OK (1 test, 153 assertions). |
| 9 | A redeployed (existing) site gets all of it with no update hook, no entrypoint line, no `config:set` and no `config/sync` file. | VERIFIED | `localnodes_platform.info.yml:53` requires the module, so the redeploy's module step turns it on. `localnodes_moderation_install()` grants everything. `grep` finds no `hook_update_`, no `config:set` and no moderation line in `docker/entrypoint.sh`, and `config/sync` holds only a README. The existing-site leg's evidence file (`~/Code/localnodes/lead-handoff/cut-walks/site-manager-jobs-1128/site-manager-jobs/summary.txt`) says every page, permission, module and read-back check passed on a site installed from the published version and moved to the branch image (the start turned on `localnodes_moderation` and `social_content_report`). The leg's overall line is FAIL for look lines only (see Human Verification). |

**Score:** 9/9 truths verified (0 present but behavior-unverified).

### Required Artifacts

| Artifact | Expected | Status | Details |
|----------|----------|--------|---------|
| `src/Access/MembersOnlyScope.php` | the one members-only rule | VERIFIED | 195 lines. Used by the platform access rule, `PrivateHouseQuerySubscriber` and the moderation module. `MembersOnlyScopeTest` is green. |
| `modules/localnodes_moderation/src/Access/OpenGroupRemovalCalculator.php` | remove permissions in non-members-only groups only | VERIFIED | Service tagged `flexible_permission_calculator`. Fails closed if `MembersOnlyScope` is missing. |
| `modules/localnodes_moderation/src/Report/ReportListFilter.php` | list leaves out members-only reports | VERIFIED | Wired by `localnodes_moderation_query_views_alter` and `_views_post_execute`. Not a stub. |
| `src/Report/ReportScope.php`, `ReportAccess.php`, `RouteSubscriber.php`, `ReportNotices.php`, `GroupAwareReportActivityContext.php` | scope, route access, route alter, notice sweep, recipients | VERIFIED | Each exists, is substantive, and is registered in `services.yml` or hooks. |
| `src/Controller/GroupReportsController.php` and `localnodes_moderation.routing.yml` | organizer's Reports tab | VERIFIED | The route has a custom access check and a CSRF token on close. `links.task.yml` is present. |
| Plan 02's `OrganizerRemovalTest.php`, plan 03's `ReportInstallTest.php` and `ReportRoutingTest.php` | named in `files_modified` | MISSING, covered elsewhere | The summaries say these were folded into `SiteManagerRemovalTest` (33 or 34 cases, with the organizer's row), `SiteManagerDailyJobsTest` and the page tests. I confirmed the folded coverage exists and passes. The two install orders are proved by the page tests and the walk's existing-site leg, not by a kernel test. This is a documented deviation and does not change a truth. |

### Key Link Verification

| From | To | Via | Status | Details |
|------|----|-----|--------|---------|
| `localnodes_platform.info.yml` | `localnodes_platform:localnodes_moderation` | dependencies, line 53 | WIRED | Present. |
| `localnodes_moderation.info.yml` | `social_content_report`, `group`, `flag` | dependencies | WIRED | Present. |
| RouteSubscriber | `social_content_report.close_report` and `flag.field_entry` | `_localnodes_report` requirement, added beside the stock one | WIRED | `ReportAccess` is tagged `access_check` with `applies_to: _localnodes_report`. |
| `hook_activity_creator_activity_context_info_alter` | `GroupAwareReportActivityContext` | replaces the class of `content_report_activity_context` | WIRED | Present in the module file. |
| `_localnodes_platform_private_house_access` | `MembersOnlyScope` | static calls | WIRED | Present. |

### Data-Flow Trace (Level 4)

| Artifact | Data Variable | Source | Produces Real Data | Status |
|----------|---------------|--------|--------------------|--------|
| Site report list (`/admin/content/reports`) | view result | Open Social's `report_overview` view over `flagging`, narrowed by `ReportListFilter` | Yes: tests assert real rows appear for outside reports. | FLOWING |
| Organizer's Reports page | `openReports($group)` | flagging entity queries scoped by `ReportScope::groups()` | Yes: `OrganizerReportsTest` asserts rows with item, reporter, reason and words. | FLOWING |
| Notices | `getRecipients()` | group memberships and the roles' group permission | Yes: `ReportNoticeTest` reads the notice tables. | FLOWING |

### Behavioral Spot-Checks

All run on 2026-11-28 in the web container `ddev-ln-build-sm-jobs-web`, project head 869459526 (code last changed at `8f58f101b`, plus later document-only commits).

| Behavior | Command | Result | Status |
|----------|---------|--------|--------|
| Removal and refusal table | phpunit `SiteManagerRemovalTest.php` | OK (34 tests, 1664 assertions) | PASS |
| Pages: remove, edit, 403s | phpunit `SiteManagerDailyJobsTest.php` | OK (1 test, 146 assertions) | PASS |
| List leaves out members-only reports, close refused | phpunit `SiteReportsListTest.php` | OK (1 test, 350 assertions) | PASS |
| Organizer's Reports tab | phpunit `OrganizerReportsTest.php` | OK (1 test, 153 assertions) | PASS |
| Member reporting | phpunit `MemberReportsTest.php` | OK (1 test, 135 assertions) | PASS |
| Notice routing, later privacy change, organizer email | phpunit `ReportNoticeTest`, `ReportNoticeAfterPrivacyChangeTest`, `OrganizerReportEmailTest` | OK (10/539), OK (1/83), OK (4/175) | PASS |
| Platform guards: scope, site roles, allow list, departure | phpunit `MembersOnlyScopeTest`, `SiteRolesOutsideMembersOnlyGroupTest`, `AdministratorAllowListTest`, `NoticeDepartureAccessTest` | OK (3/110), OK (14/804), OK (7/271), OK (3/162) | PASS |

I did not run the walk's Playwright acting leg myself. Its recorded result is 11 of 11 at `8f58f101b` (`49-05-SUMMARY.md`, `49-VALIDATION.md`) and I did not recheck it.

### Probe Execution

Step 7c: SKIPPED. The phase declares no `probe-*.sh` scripts.

### Requirements Coverage

`G17`, `G15`, `G1` and `G2` are not lines of `.planning/workstreams/v4/REQUIREMENTS.md`. That file holds only SIWE, WAAP, SEC and OPS style IDs. The four IDs are rulings in `.planning/RULINGS-REGISTER.md` (rows at lines 105, 106, 119 and 121). `49-VALIDATION.md` notes the same, and `requirements.mark-complete G17` answered "not_found". All four are accounted for in the register and in the plans' frontmatter, and none is orphaned. The ID-to-REQUIREMENTS.md cross-reference cannot be done as written; the register is the real source.

| Requirement | Source Plan | Description | Status | Evidence |
|-------------|-------------|-------------|--------|----------|
| G17 | 49-01 to 49-05 | Site manager edits pages and removes items outside members-only groups; reporting on; organizers moderate and get in-group reports; site manager gets nothing there. | SATISFIED | Truths 1 to 8 above. |
| G15 | 49-02 | The administrator role is a fixed allow list; the phase must not widen it. | SATISFIED, with one open classification | `AdministratorAllowListTest` (7 tests) passes. The phase adds only the site manager's own permissions. `administer views` is on neither list (T-49-16, Human Verification item 2). |
| G1 | 49-02, 49-03 | Site roles cannot read or change private-group content. | SATISFIED | `SiteRolesOutsideMembersOnlyGroupTest` (14 tests) and `MembersOnlyScopeTest` pass, and the synchronized site-role group roles stay empty. |
| G2 | 49-03 | Privacy first: close the access path in the product. | SATISFIED | List, close route, flagging record, notices and email are all closed for members-only reports (truths 5 and 6). |

### Anti-Patterns Found

| File | Line | Pattern | Severity | Impact |
|------|------|---------|----------|--------|
| the moderation module | all | `TBD`, `FIXME`, `XXX`: none found. No update hook and no `config:set`. | Info | Clean. |
| `localnodes_moderation.module` | ~243-281 | `ReportNotices::sweep()` is called from entity and group-content hooks with no `try/catch` (code review WR-01). | Warning | An exception in the sweep could abort a member leaving a group or a save. The review's disposition is `open`. It does not break a goal truth. |
| `GroupReportsController.php` | 29-38, 118-148 | A "cards" phone layout is unreachable code behind a constant (WR-03). | Warning | Dead code. No behavior. |
| `localnodes_moderation.module` | 170 | `array_diff()` over `#validate` converts array callables to strings (WR-04). | Warning | Can raise an "Array to string conversion" warning on the report form when another alter adds an array callable. `MemberReportsTest` passes today. |
| `ReportListFilter.php` | postExecute | Drops rows in PHP and logs a warning on every view that does (IN-01). | Info | Second wall only. |
| `localnodes_consensus/.../GroupPageBlocksOverride.php` | all | Runtime config override against the project's config rule (WR-02). | Warning | Another module, not this phase's goal. |

The code review (`49-REVIEW.md`) has 0 critical findings. Its disposition file records all 8 findings as `open`. The security register (`49-SECURITY.md`) shows 0 open threats at or above the block level. T-49-16, T-49-20, T-49-21 and T-49-22 are open below the block level.

### Human Verification Required

#### 1. The existing-site leg after the tab-strip fix

**Test:** Run `tests/walk/existing.sh` from the published version (hub ref `parked/cut-1128a-three-items`) to the final branch head. Open `/group/{id}/reports` as the organizer in a 390 px wide window, several times.
**Expected:** The Reports tab is in view every time. Only the two assistant-widget overlap lines remain, and both also exist on the published version.
**Why human:** The only moved-site run (head `ca0f59d39`) printed three BROKEN LOOK lines, one of them the Reports tab out of view. The fix `6f6aadaae` is proved on a fresh site, but the summary says the leg was not run again on a moved site. Whether to accept the two older overlap lines is the lane's call.

#### 2. "administer views" and the hard cut condition (Q8)

**Test:** The laptop lead decides Q8. Then put `administer views` on a list in `AdministratorPermissions`.
**Expected:** The permission is classified; withheld is the recommendation.
**Why human:** Plan 03's must-have and 49-CONTEXT D-09 say phase 49 reaches no cut until this is decided. The role does not hold the permission today, because unclassified means not granted, and `SiteManagerDailyJobsTest` asserts that. It is still an open decision and an open security-register row (T-49-16).

### Gaps Summary

No gaps. Every truth of the goal is verified by code I read and by tests I ran. The status is `human_needed` and not `passed` for two reasons. The moved-site look check was not re-run after the last fix. The classification of `administer views` is a decision left to a person by the plans themselves.

Three smaller notes for whoever ships this:
- The code review's four warnings are all still `open` in `49-REVIEW-DISPOSITION.md`. WR-01 is the only one that touches live behavior, and it is a robustness point rather than a failed truth.
- Plan 02 says a site manager who is a plain member and also a co-host of an event inside a members-only group cannot edit that event. The summary lists it as a launch-gate todo, and it blocks nothing in the goal.
- The goal says "Plans only; the build starts from hub main". This branch has the build. The base check (hub main with the administrator allow list) is satisfied: `AdministratorPermissions` and its tests are on this branch and pass.

---

_Verified: 2026-11-28T21:25:00Z_
_Verifier: Claude (gsd-verifier)_
