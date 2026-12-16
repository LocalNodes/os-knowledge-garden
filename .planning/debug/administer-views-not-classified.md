---
status: diagnosed
trigger: "administer-views-not-classified: The permission is classified (recommendation: withhold, account 1 only), so a later Views UI cannot hand the administrator a way to copy the reports list with query rewriting off."
created: 2026-11-28T20:25:18Z
updated: 2026-11-28T20:34:05Z
---

## Current Focus

bug_class: Bohrbug (deterministic: a constant's contents, plus a test inventory that never contains the permission)
hypothesis: CONFIRMED. Q8's answer (withhold) was never written into WITHHELD, and the classification guard never sees the permission because views_ui is off in every inventory it reads.
candidate_causes:
  - "code: 'administer views' missing from AdministratorPermissions::WITHHELD (confirmed by reading)"
  - "process: Q8 answered on 11-26 at 02:57 -0700 (c08c70f9d, this phase's planning files); the G15 list first committed on 11-26 at 05:53 -0700 (fc83e69f6, branch administrator-fixed-allow-list) without the line. Whether that lane had Q8's answer in hand is not shown. D-09 kept phase 49 off the role, and the pending todo still names G15 as 'planned, not built' (confirmed by reading)"
  - "environment/test inventory: views_ui is never on in AdministratorAllowListInstallTest or AdministratorAllowListTest, so unclassified() never sees the permission (confirmed by reading)"
  - "code: a 403 that fails today with Views UI on (eliminated by a run on bc8ad72af)"
and_gate: "yes. The missing line alone would have been caught had the guard's inventory included views_ui. The blind inventory alone would be harmless had the line been written. Both held."
next_action: hand back ROOT CAUSE FOUND (diagnose-only)

## Symptoms

expected: The permission is classified (recommendation: withhold, account 1 only), so a later Views UI cannot hand the administrator a way to copy the reports list with query rewriting off.
actual: 'administer views' is on neither list in AdministratorPermissions, and plan 49-03 makes its classification a condition for any cut. Chief's decision (for the laptop lead to accept or turn): WITHHELD. Add one line in WITHHELD in AdministratorPermissions.php, its guard-test row, and one test that the administrator gets 403 on /admin/structure/views and on a view's preview route. Nothing else in that file. If the administrator gets anything but 403 on those two pages today, stop before changing anything.
errors: None reported
reproduction: Test 2 in 49-UAT.md
started: Discovered during UAT (2026-11-28)

## Eliminated

- hypothesis: "With Views UI on, the administrator gets something other than 403 on /admin/structure/views or a view's preview route"
  evidence: SiteManagerDailyJobsTest on bc8ad72af, OK (1 test, 146 assertions). Lines 151-157 assert 403 for site_admin (and sm) on the builder, report_overview's edit page and its preview/default.
  timestamp: 2026-11-28T20:31:40Z

- hypothesis: "Another ref (origin/main, main) already carries the WITHHELD line, so the fix is a merge"
  evidence: git log --all -S and git grep on origin/main and main, as of the last fetch (FETCH_HEAD 2026-11-28 13:16 -0700; origin/main at bb630eaea). The string appears only in the house-role unit test, never in AdministratorPermissions.
  timestamp: ~2026-11-28T20:30Z (approximate)

## Evidence

Timestamps marked ~ are approximate (written from the session's order, not read from the clock); the run and file times are from the clock.

- timestamp: ~2026-11-28T20:26Z
  checked: Phase 0 knowledge base, and the GSD references
  found: no .planning/debug/ existed in this worktree or in the main checkout (/home/dev/Code/localnodes/fresh3-orca), so there is no knowledge-base.md and no MemPalace query was made. The GSD references are in the main checkout (/home/dev/Code/localnodes/fresh3-orca/.claude/gsd-core/references/), not in this worktree. mandatory-initial-read.md and common-bug-patterns.md were read there. Nearest pattern: Environment / Config (true on one inventory, fresh install, and absent from another, Views UI on).
  implication: no known-pattern candidate

- timestamp: ~2026-11-28T20:27Z
  checked: html/modules/custom/localnodes_platform/src/Account/AdministratorPermissions.php (whole file)
  found: 'administer views' is on neither ALLOWED (lines 96-396) nor WITHHELD (lines 399-525). withheldReason() returns NULL for it, with no regex match either. The class docblock (lines 17-19) says an unclassified permission is not granted "and the platform's tests fail until someone puts it on one list".
  implication: the symptom is confirmed in code; the permission is unclassified

- timestamp: ~2026-11-28T20:28Z
  checked: html/core/modules/views_ui/views_ui.permissions.yml; views_ui.routing.yml lines 1-60 and 110-127; views/src/Entity/View.php
  found: 'administer views' is defined only by views_ui (restrict access: true). entity.view.collection (/admin/structure/views) requires `_permission: 'administer views'`. entity.view.preview_form (/admin/structure/views/view/{view}/preview/{display_id}) requires `_permission: 'administer views'`. entity.view.edit_form requires `_entity_access: view.update`, and View's admin_permission is "administer views".
  implication: the permission exists only while views_ui is on; both pages the chief names are gated directly on it

- timestamp: ~2026-11-28T20:29Z
  checked: grep for views_ui in Open Social profile, html/modules/custom, docker/, scripts/
  found: nothing installs views_ui. Only SiteManagerDailyJobsTest.php:149 installs it, inside a test.
  implication: on a fresh install the permission does not exist

- timestamp: ~2026-11-28T20:30Z
  checked: AdministratorAllowListInstallTest::assertEveryPermissionClassified (lines 313-324) and AdministratorAllowListTest (Kernel)
  found: the "every permission is classified" check reads user.permissions on the fresh install, web3 off and then on. views_ui is never on in either leg. The Kernel test has a deliberate optional-module leg for OpenRouter (testOptionalOpenRouterPermissionsAreClassified, lines 163-171) but none for views_ui. Its withheld-row list (line 51) has 6 rows, none for 'administer views'.
  implication: the guard meant to catch an unclassified permission never sees this one, which is why nothing failed

- timestamp: ~2026-11-28T20:31Z
  checked: localnodes_platform.install _localnodes_platform_narrow_administrator_role (159-176); localnodes_platform.module localnodes_platform_modules_installed (937-943); AdministratorPermissions::grantable / mayHandOut (code reading)
  found: after every module install the role is reset to AdministratorPermissions::grantable($existing, added()). An unclassified permission is left out unless the site lists it in localnodes_platform.settings:administrator_permissions_added; a withheld one is left out even then. mayHandOut() refuses a role holding a permission that grantable() would not keep.
  implication: today, with views_ui on, the administrator does not hold the permission (observed below). What WITHHELD adds over "unclassified", by code reading only and not run for this permission: (1) the site setting can no longer add it; (2) mayHandOut() refuses a role holding it even when the setting lists it; (3) the guard counts it as classified once views_ui is on.

- timestamp: ~2026-11-28T20:32Z
  checked: 49-QUESTIONS.md Q8; 49-CONTEXT.md D-09, D-13 and line 52; 49-03-PLAN.md line 38; 49-SECURITY.md T-49-16; 49-VERIFICATION.md item 2; git log of AdministratorPermissions.php and of the Q8 answer
  found: Q8 was answered "(a), as recommended" (withhold, user 1 only) in c08c70f9d at 2026-11-26 02:57 -0700. The allow list was first committed in fc83e69f6 at 2026-11-26 05:53 -0700 ("the administrator role's allow list, named (G15)"), with later commits through 11-28, none adding the line. D-09: "Phase 49 itself never edits the administrator role"; the classification is left to the administrator-role lane. CONTEXT line 52 reports the permission as on neither list "as a state, not decided here". T-49-16 is still open.
  implication: the decision existed about three hours before the list was first committed, but it was recorded only in this phase's planning files. The records do not show whether the list's lane had it. The fix was owned by "G15, not built", and that owner condition expired when G15 was built.

- timestamp: ~2026-11-28T20:33Z
  checked: SiteManagerDailyJobsTest.php lines 144-158; evidence/f-SiteManagerDailyJobsTest-f4768ad09.txt
  found: the test asserts that the administrator role does not hold 'administer views', installs views_ui, calls resetAll(), then expects 403 for site_admin and sm on /admin/structure/views, /admin/structure/views/view/report_overview and /admin/structure/views/view/report_overview/preview/default. The run on f4768ad09 printed "OK (1 test, 146 assertions)"; its "exit=1" is the wrapper's status, from deprecation notices.
  implication: a 403 test of the kind the chief asks for already exists, in localnodes_moderation rather than beside the guard

- timestamp: ~2026-11-28T20:30Z
  checked: git log --all -S"administer views" -- html/modules/custom/localnodes_platform; git grep on origin/main and main (as of FETCH_HEAD 2026-11-28 13:16 -0700)
  found: 4 commits touch the string (13391768b, d21666967, 106bbbd27, 1faad7728); none adds it to AdministratorPermissions. On origin/main and main it appears only in tests/src/Unit/HouseRolePrivacyTest.php:45, the site-manager/content-manager "broad permission" policy, which already strips it from the house roles.
  implication: the fix is an edit, not a merge. The house roles are covered; only the administrator list lacks the line.

- timestamp: ~2026-11-28T20:30Z
  checked: .planning/todos/pending/2026-11-26-administrator-views-ui-reads-members-only-content.md
  found: severity HIGH, "hard cut condition for phase 49"; the fix is assigned to "G15's allow list (the administrator-role lane, planned, not built)"
  implication: stale owner; G15 is built (fc83e69f6). The todo closes with the fix.

- timestamp: ~2026-11-28T20:31Z
  checked: grep for per-permission withheld tables ('assign all roles') in tests; grep for uses of REASONS/withheldReason outside tests
  found: the administrator list's per-permission withheld table is AdministratorAllowListTest.php:51 (6 rows; asserts withheldReason() !== NULL and that the role lacks it). HousePrivateAccountAccessTest.php:37,86 and HouseRolePrivacyTest.php:55 are house-role tables. REASONS is used only inside AdministratorPermissions; no page shows the reason text.
  implication: "its guard-test row" = one entry in the array on AdministratorAllowListTest.php:51. The reason must reuse an existing key: 'groups' (the threat is reading members-only content, as with 'bypass node access') or 'modules' (views are site configuration).

- timestamp: ~2026-11-28T20:32Z
  checked: the lane's own dev site (ddev ln-build-sm-jobs, worktree at bc8ad72af), read-only drush php:eval
  found: views on, views_ui off; 'administer views' not defined. The administrator role is not an all-permissions role and does not hold it. withheldReason('administer views') = null; administrator_permissions_added = []. Routes entity.view.collection and entity.view.preview_form do not exist.
  implication: on a real install today (Views UI off) the two paths have no route. The HTTP status was not requested; "not found" is inferred from the missing route. The 403 can only be observed with Views UI on, which is what 49-03-PLAN line 38 specifies.

- timestamp: 2026-11-28T20:31:40Z
  checked: SiteManagerDailyJobsTest on HEAD bc8ad72af, in ddev-ln-build-sm-jobs-web (DDEV_NETWORK=ddev-ln-build-sm-jobs_default); start 13:29:44 -0700 at load 0.20; slot-1 taken and released
  found: "OK (1 test, 146 assertions)" in 01:55. The wrapper's exit=1 comes from "Remaining self deprecation notices (1229)". Log: .planning/workstreams/v4/phases/49-site-manager-daily-jobs/evidence/f-SiteManagerDailyJobsTest-bc8ad72af.txt
  implication: CONFIRMED. With Views UI on, the administrator gets 403 on both pages today. Access is already fail-closed; the failure is classification only.

## Resolution

root_cause: "Two contributing causes (the AND-gate fired). (1) Process: Q8 was answered (a) withhold, user 1 only, on 11-26 at 02:57 -0700, in this phase's planning files only. The administrator's allow list (G15) was first committed the same day at 05:53 -0700 without the line, and nothing later added it. D-09 kept phase 49 off the role, and the todo still names G15 as unbuilt. So 'administer views' is on neither ALLOWED nor WITHHELD (AdministratorPermissions.php:96-525). (2) Test inventory: the guard that should report any unclassified permission (AdministratorAllowListInstallTest::assertEveryPermissionClassified; AdministratorAllowListTest) only sees permissions defined on a fresh install, web3 off and on. views_ui is the only module that defines 'administer views', and nothing installs it, so the guard never saw the permission and never failed. Access today is fail-closed: an unclassified permission is not granted, and with Views UI on the administrator gets 403 on both pages (run on bc8ad72af). The open risk, by code reading: a site's administrator_permissions_added can add an unclassified permission but not a withheld one, and mayHandOut() would then accept a role holding it."
fix: (diagnose-only; not applied)
verification: (diagnose-only)
files_changed: []
