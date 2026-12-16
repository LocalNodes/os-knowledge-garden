---
status: diagnosed
phase: 49-site-manager-daily-jobs
source: [49-VERIFICATION.md]
started: 2026-11-28T20:22:42Z
updated: 2026-11-28T20:37:12Z
---

## Current Test

[testing paused — 1 items outstanding]

## Tests

### 1. Run the existing-site leg again on the final branch head (published version moved to this image), then open the organizer's Reports page on a phone-width window on that moved site.
expected: The Reports tab is in view in the group's tab strip. The leg's first line is still FAIL for the two assistant-widget overlaps that the published version also has; the third BROKEN LOOK line (Reports tab out of view) is gone.
result: blocked
blocked_by: prior-phase
reason: "Blocked: depends on the 'administer views' line being built first. Partly done: on the site moved from the published version and started on the image of 8f58f10, the organizer's Reports tab was in view 6 of 6 times at 390 px (strip-moved-after/strip.txt). The whole existing-site leg has not been run on the final head. It is run once on the final head, after the 'administer views' line is in; result follows."

### 2. Settle Q8 (does the administrator role keep 'administer views') and put 'administer views' on one of the two lists in AdministratorPermissions before any cut or site takes this phase.
expected: The permission is classified (recommendation: withhold, account 1 only), so a later Views UI cannot hand the administrator a way to copy the reports list with query rewriting off.
result: issue
reported: "Issue. 'administer views' is on neither list in AdministratorPermissions, and plan 49-03 makes its classification a condition for any cut. Decided by the chief, for the laptop lead to accept or turn: WITHHELD. Add one line in WITHHELD in AdministratorPermissions.php, its guard-test row, and one test that the administrator gets 403 on /admin/structure/views and on a view's preview route. Nothing else in that file. If the administrator gets anything but 403 on those two pages today, stop before changing anything."
severity: major

## Summary

total: 2
passed: 0
issues: 1
pending: 0
skipped: 0
blocked: 1

## Gaps

- gap_id: G-49-2
  truth: "The permission is classified (recommendation: withhold, account 1 only), so a later Views UI cannot hand the administrator a way to copy the reports list with query rewriting off."
  status: failed
  reason: "User reported: Issue. 'administer views' is on neither list in AdministratorPermissions, and plan 49-03 makes its classification a condition for any cut. Decided by the chief, for the laptop lead to accept or turn: WITHHELD. Add one line in WITHHELD in AdministratorPermissions.php, its guard-test row, and one test that the administrator gets 403 on /admin/structure/views and on a view's preview route. Nothing else in that file. If the administrator gets anything but 403 on those two pages today, stop before changing anything."
  severity: major
  test: 2
  root_cause: "The decision to withhold 'administer views' (26 November) was written in this phase's planning files only and never into AdministratorPermissions; and the guard that every permission is classified reads only permissions a fresh install defines, and only Views UI (off on every install) defines this one, so the guard never failed. Access is already refused: the role is reset to the classified allowed list, and with Views UI on the administrator gets 403 on /admin/structure/views, a view's edit page and its preview route (SiteManagerDailyJobsTest.php lines 144-158, run on bc8ad72af: OK, 1 test, 146 assertions)."
  artifacts:
    - path: "html/modules/custom/localnodes_platform/src/Account/AdministratorPermissions.php"
      issue: "no 'administer views' entry in WITHHELD"
    - path: "html/modules/custom/localnodes_platform/tests/src/Kernel/AdministratorAllowListTest.php"
      issue: "the per-permission withheld row (line 51) does not name 'administer views'"
    - path: "html/modules/custom/localnodes_platform/modules/localnodes_moderation/tests/src/Functional/SiteManagerDailyJobsTest.php"
      issue: "none: lines 144-158 already hold the 403 test for /admin/structure/views and a view's preview route; it passes today"
  missing:
    - "The gap as set by the person who decided, after the diagnosis (28 November, about 13:35), in six points; a plan keeps to exactly these."
    - "1. One line in WITHHELD in AdministratorPermissions.php: 'administer views' with the existing reason key 'groups'."
    - "2. The guard-test row: 'administer views' added to the withheld row of AdministratorAllowListTest.php (line 51). It is the one that goes red before the line and green after. Both literal result lines recorded."
    - "3. NO second 403 test. The existing one (SiteManagerDailyJobsTest.php lines 144-158) is run again after the change and its literal line recorded."
    - "4. IN: a page test that puts 'administer views' into the site setting for added administrator permissions (localnodes_platform.settings:administrator_permissions_added) with Views UI on and expects 403 for the administrator. It must be run BEFORE the line (expected from reading: 200) and AFTER (403), both literal lines recorded. If it is 403 already before the line, the reading was wrong: STOP and report, change nothing further; the line may then be doing nothing."
    - "5. IN: a Views UI leg in the guard tests (nothing left unclassified with Views UI on), built like the existing leg for the other switched-off module (the OpenRouter leg of AdministratorAllowListTest.php, about lines 163-171). BOUND: if that leg turns up any OTHER permission that is on neither list, STOP and report the names; classify none of them."
    - "6. Tests only besides the one line. No other change in AdministratorPermissions.php, no change to the setting's code."
    - "After the build: the security row for this point (T-49-16) may be closed in 49-SECURITY.md. The todo .planning/todos/pending/2026-11-26-administrator-views-ui-reads-members-only-content.md: if the line and these tests close all of it, move it to done in the same gap; if part of it stays, leave it open and say in the summary what stays."
    - "The decision itself is of 26 November: 49-QUESTIONS.md, Q8 option (a) 'Withhold it from every site role; user 1 only.' and its line 'Answer (laptop lead, 11-26): (a), as recommended.'"
    - "Operating limits of this repository for whoever builds it: tests in the ddev site ln-build-sm-jobs only (never a site install on it); start a test run only when the first number in /proc/loadavg is under 11 and a slot folder is free (mkdir ~/Code/localnodes/lead-handoff/chief/test-turns/slot-N with a who file, removed by literal path afterwards, never another's slot); no push; no STATE.md write; no update hook; commits end with the Co-Authored-By line the repository uses."
  debug_session: .planning/debug/administer-views-not-classified.md
