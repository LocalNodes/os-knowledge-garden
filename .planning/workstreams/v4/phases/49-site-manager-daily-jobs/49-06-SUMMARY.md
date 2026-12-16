---
phase: 49-site-manager-daily-jobs
plan: 06
subsystem: administrator role (allow list)
tags: [drupal, permissions, views_ui, administrator, withheld, phpunit, gap-closure]
requires:
  - phase: 49-03
    provides: the site manager's and administrator's refusal of the list builder (SiteManagerDailyJobsTest, Views UI on, additions empty)
provides:
  - "'administer views' on the administrator's withheld list (reason 'groups'), so the site's own additions cannot hand it over"
  - a guard leg that turns Views UI on and requires every permission it brings to be classified
  - a page test with the site's additions naming the permission, Views UI on, 403 expected
affects: [phase 49 cut condition D-09, UAT test 1 (existing-site leg), the todo on Views UI]
actuals:
  tokens: 3500
  tasks: 3
  commits: 3
plan_head_before: 25c9dafbee9b79b6d8684a744368440f046710a5
plan_head_after: 2fa3a38ec2869ddab5e02eeb179ba2062f63eeb6
tech-stack:
  added: []
  patterns:
    - "an optional module's permissions get their own Kernel leg that enables the module and asserts AdministratorPermissions::unclassified() is empty"
key-files:
  created:
    - .planning/workstreams/v4/phases/49-site-manager-daily-jobs/evidence/k-AdministratorAllowListTest-before-line.txt
    - .planning/workstreams/v4/phases/49-site-manager-daily-jobs/evidence/f-AdministratorAllowListInstallTest-testSiteCannotAddTheListBuilder-before-line.txt
    - .planning/workstreams/v4/phases/49-site-manager-daily-jobs/evidence/k-AdministratorAllowListTest-after-line.txt
    - .planning/workstreams/v4/phases/49-site-manager-daily-jobs/evidence/f-AdministratorAllowListInstallTest-testSiteCannotAddTheListBuilder-after-line.txt
    - .planning/workstreams/v4/phases/49-site-manager-daily-jobs/evidence/f-SiteManagerDailyJobsTest-after-line.txt
  modified:
    - html/modules/custom/localnodes_platform/src/Account/AdministratorPermissions.php
    - html/modules/custom/localnodes_platform/tests/src/Kernel/AdministratorAllowListTest.php
    - html/modules/custom/localnodes_platform/tests/src/Functional/AdministratorAllowListInstallTest.php
    - .planning/workstreams/v4/phases/49-site-manager-daily-jobs/49-SECURITY.md
    - .planning/workstreams/v4/phases/49-site-manager-daily-jobs/49-CONTEXT.md
    - .planning/todos/pending/2026-11-26-administrator-views-ui-reads-members-only-content.md
key-decisions:
  - "'administer views' is withheld from the administrator under the existing reason key 'groups' (Q8 answer (a), D-13); one line, nothing else in the file changes"
requirements-completed: [G15, G1, G2]
duration: 10 min
completed: 2026-11-28
status: complete
---

# Phase 49 Plan 06: The list builder permission is withheld from the administrator Summary

**One line, `'administer views' => 'groups',`, on the administrator's withheld list, with a withheld-row test, a Views UI classification leg and a page test with the site's own additions naming the permission; all three were red before the line and are green after.**

## Performance

- **Duration:** 10 min (14:44:59, when the plan was sent to its executor, to 14:55:08, this summary's commit; local time, 28 November 2026. The executor wrote "13 min (about 14:42 to 14:55)" from its own estimate; corrected from the record.)
- **Tasks:** 3
- **Files modified:** 6 tracked files changed plus 5 new run logs (3 under html/)

## Accomplishments

- `AdministratorPermissions.php` gained exactly one line (`git diff --numstat` reads `1 0`), in the 'groups' block between `'administer safe smart accounts'` and `'bypass node access'`.
- The withheld row in `testRoleHoldsOnlyTheAllowList` names 'administer views'.
- New Kernel leg `testOptionalViewsUiPermissionsAreClassified`, built like the OpenRouter leg: it enables `views_ui`, asserts the permission exists and that nothing is unclassified.
- New page test `testSiteCannotAddTheListBuilder`: the site's additions name 'administer views' (saved before Views UI is installed, so the install's narrowing reads it), the administrator gets 403 on `/admin/structure/views` and on `/admin/structure/views/view/report_overview/preview/default`.
- T-49-16 closed in 49-SECURITY.md (counts now 22 total, 19 closed, 3 open); D-09 in 49-CONTEXT.md gained its one sentence; the Views UI todo stays in pending with a "Partly done (2026-11-28)" section.

## Task Commits

1. **Task 1: the three tests, run red** - `c95d14b58` (test)
2. **Task 2: the one line, runs green** - `35bb7e32e` (fix)
3. **Task 3: records, logs, todo note** - `2fa3a38ec` (docs)

**Plan metadata:** this summary is committed after `2fa3a38ec`.

## Literal run lines

### Before the line (head 25c9dafbe, tests uncommitted, line not in)

Kernel file, `evidence/k-AdministratorAllowListTest-before-line.txt`:

```
FAILURES!
Tests: 8, Assertions: 298, Failures: 2.
```

- `testRoleHoldsOnlyTheAllowList`: `administer views is withheld on purpose.` then `Failed asserting that null is not null.`
- `testOptionalViewsUiPermissionsAreClassified`: `Every permission the list builder brings is classified.` with the diff `-Array &0 ()` / `+Array &0 (` / `+    0 => 'administer views'` / `+)`. That is the only added entry, so no other permission is unclassified (stop check A held).

Page test, `evidence/f-AdministratorAllowListInstallTest-testSiteCannotAddTheListBuilder-before-line.txt`:

```
FAILURES!
Tests: 1, Assertions: 4, Failures: 1.
-    '/admin/structure/views' => 403
-    '/admin/structure/views/view/report_overview/preview/default' => 403
+    '/admin/structure/views' => 200
+    '/admin/structure/views/view/report_overview/preview/default' => 200
```

(the failure message: `The administrator is refused the list builder and a list's preview, even when the site names it.`). Both pages answered 200 (stop check B held).

### After the line (head 35bb7e32e)

- Kernel file, `evidence/k-AdministratorAllowListTest-after-line.txt`: `OK (8 tests, 303 assertions)`
- Page test, `evidence/f-AdministratorAllowListInstallTest-testSiteCannotAddTheListBuilder-after-line.txt`: `OK (1 test, 4 assertions)`
- Existing refusal test, unchanged and whole, `evidence/f-SiteManagerDailyJobsTest-after-line.txt`: `OK (1 test, 146 assertions)`

The wrapper's exit status is 1 on the two Functional runs (deprecation notices); the result line counts, as the plan says.

## Decisions Made

- 'groups' as the reason key, as the plan set; no new reason, no comment on the line.

## Deviations from Plan

None - plan executed exactly as written. No STOP fired. Stop checks A, B and C all held on the first before-runs, and the one set-up fix of Task 1 step 6 was not needed (no `-first` log exists). The tool wrapper `gsd_run` was not on the path in this shell, so the commit guard used its five-name fallback for the protected-branch check; the branch `build-site-manager-jobs` is not one of them.

## Issues Encountered

None. Each run took the slot `slot-1` of `~/Code/localnodes/lead-handoff/chief/test-turns/` and removed it by its literal path when it ended; load stayed under 1.3 throughout.

## Todo outcome

`.planning/todos/pending/2026-11-26-administrator-views-ui-reads-members-only-content.md` is left in pending as partly done. Closed (read before written): the administrator (this line and the three tests); the site manager and the content manager (their allowed lists do not name the permission, and the narrowing revokes what is not allowed; the site manager's refusal is also asserted by SiteManagerDailyJobsTest; the content manager's side is read from code, not run here); account 1 keeps Drupal's full access through the core super-user policy. What stays: the condition's read of the built list with this answered. This plan ran no part of UAT test 1's existing-site leg on the final head (to be given `WALK_ENABLE_AFTER=views_ui`) and asked for no reviewer's read of the line. Which read the condition asks for is not decided in the note.

## Records

- 49-SECURITY.md: T-49-16 closed, citing the line and the tests; "four" read "three" in the two places; one audit-trail row added; `threats_open` stays 0.
- 49-CONTEXT.md: D-09 kept as it was and gained one sentence at its end naming G-49-2, the six points of 28 November and commit 35bb7e32e. One line of the file changed.
- STATE.md and ROADMAP.md were not written (the orchestrator owns them).

## What this gap does not cover (for the lane; no todo made for either)

- Optional modules other than Views UI and OpenRouter are still outside every guard inventory. This stays outside the six points.
- UAT test 1 (the existing-site leg on the final head) is still to run now that this line is in. It must be given `WALK_ENABLE_AFTER=views_ui` (the leg does not set it by itself), so the administrator role is read back on the moved site after Views UI is turned on. The read-back lines expected, in the leg's output folder:
  - `enable-after.txt` reads "module views_ui: off before, on after turning it on (read back)".
  - Its line "administrator role after turning on views_ui:" gives a withheld total one higher than the summary's line "# administrator role after the cut's start:", with the same stored-withheld and stored-unclassified counts. This read-back is what tells the code with the line from the code without it: with the additions setting empty, the role's stored permissions are the same with or without the line, so `enable-after.txt` also reads "administrator role: unchanged by turning on views_ui" either way.
  - `admin-role-after-module.txt` has no "perm administer views" line and no "withheld held administer views" line.
  - The seed's line reads `READBACK administrator role holds "administer views": no`.

## The existing-site leg (UAT test 1): who runs it, and when

Added after the build closed, so that it is not lost. The plan checker's last warning was that the existing-site leg has no task and no named owner in this plan. The person who decides for this work answered it outside the plan on 28 November (about 14:30), in these words:

> the existing-site leg is run by this lane, once, on the final head after the gap is built and before the Codex reads, with Views UI switched on after the pages; I give item 1 its pass on your lines.

("I" is that person; "your lines" are the lines the leg prints.) So UAT test 1 stays blocked until that one run; its lines go to that person, who gives the test its pass.

## Known Stubs

None.

## Threat Flags

None. No new network endpoint, auth path, file access or schema change was added.

## Self-Check: PASSED

- Commits `c95d14b58`, `35bb7e32e`, `2fa3a38ec` are ancestors of HEAD.
- Files read back: the three html/ files differ from c29c7d99d (3 files, 45 insertions, 1 deletion; the one deletion is the Kernel row line that gained a name), the five evidence logs are tracked, the todo is in pending and not in done, STATE.md is unchanged from c29c7d99d, the added html/ lines pass the word scan with 0 hits.
