---
created: 2026-11-26
title: The administrator role can read members-only content through Views UI
area: the administrator role (G15's allow list); privacy (G1, G2)
source: Codex, both passes on the phase 49 plans (HIGH, private data keeps its rating); laptop lead's rule of 11-25 on a HIGH owned by another unbuilt plan
severity: HIGH
gate: hard cut condition for phase 49
---

With "administer views", an administrator can build a view with SQL rewriting turned off, or copy the reports view, and read any content, members-only groups included. True of the administrator role today, with or without phase 49 (on the deny-list shape of `administrators-outside-private-groups` the role gets every permission not withheld).

Fix: G15's allow list (the administrator-role lane, planned, not built) classifies "administer views"; recommended withheld from every site role, user 1 only (phase 49 Q8, the laptop lead's to decide).

Condition: phase 49 reaches no cut and no site until that list is built and read with this answered.

## Partly done (2026-11-28)

Closed, each read before it is written here:

- The administrator. The line `'administer views' => 'groups',` is on the withheld list (commit 35bb7e32e), so the site's own additions can no longer give the administrator the permission. The three tests run red before the line (commit c95d14b58) and read OK after it: the Kernel file (the withheld row and the Views UI leg, 8 tests), the page test with the site's additions naming the permission (403 on the list builder and on a list's preview; 200 on both before the line), and the existing refusal test in `SiteManagerDailyJobsTest` (additions empty, run again). The logs are `evidence/*-before-line.txt` and `evidence/*-after-line.txt` in the phase folder.
- The site manager and the content manager. Their own allowed lists do not name the permission, and any permission not on a house role's allowed list is revoked: `_localnodes_platform_house_permission_is_broad` (`localnodes_platform.install`, about line 337), applied to both roles in `_localnodes_platform_protect_private_groups` (about lines 117-135). `HouseRolePrivacyTest.php` line 54 lists `'administer views'` among the unsafe ones. `SiteManagerDailyJobsTest` asserts the site manager does not hold it (line 47) and gets 403 (lines 151-157). No run in this plan reads the content manager's role directly; that part is read from the code.
- Account 1 keeps Drupal's full access ("user 1 only"): core's super-user access policy gives account 1 every permission whatever its roles hold, and the list is the administrator role's.

What stays: the condition's read of the built list with this answered. This plan ran no part of UAT test 1's existing-site leg on the final head (it is to be given `WALK_ENABLE_AFTER=views_ui`) and asked for no reviewer's read of the line. Which read the condition asks for is not decided in this note; the todo stays in pending until that read is made.
