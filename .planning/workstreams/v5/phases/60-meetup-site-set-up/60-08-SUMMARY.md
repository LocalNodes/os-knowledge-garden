---
phase: 60-meetup-site-set-up
plan: 08
subsystem: testing
tags: [review-gate, codex, word-scan, phpunit]

requires:
  - phase: 60-meetup-site-set-up
    provides: "plans 01 to 07 and the probe (plan 10); plan 06 walk legs, plan 07 funds-off site"
provides:
  - "first run: review ref 543f2a5e0 with every phase test green, Codex twice, one HIGH open (the attendee export)"
  - "fix round: review ref 0946b651d (the meetup recipe no longer switches on the attendee export), every phase test green, the walk legs run, Codex twice with no HIGH; the Gemini prompt for it (owed)"
  - "todos at the reviewer's rating: reports (MEDIUM), site manager email on another organiser's event (MEDIUM), welcome retry (LOW)"
affects: [60-09, ship]

plan_head_before: 510fc8955e180f1a0579996aec031a24b076eaeb
plan_head_after: d27626064e9e52f8aa5500e88998c5570edeb94f

actuals:
  tokens: 4000
  tasks: 2
  commits: 3

key-files:
  created:
    - .planning/todos/pending/2026-11-29-meetup-member-reports-have-no-one-who-can-read-them.md
  modified:
    - html/modules/custom/localnodes_platform/tests/src/Functional/MeetupRecipeSiteTest.php
    - html/modules/custom/localnodes_platform/tests/src/Functional/PressureOffTest.php
    - tests/walk/cuts/meetup-set-up.pages
    - .planning/LAUNCH-GATE.md
    - .planning/todos/pending/2026-11-28-meetup-member-export-is-on-for-staff-before-its-columns-are-set.md

key-decisions:
  - "First run: no fix round for the one HIGH; filed at the reviewer's rating and handed to the journey lead"
  - "Fix round (the lead's ruling D-24): the meetup recipe leaves both export modules off; the withheld entry for administer social_user_export stays classified because no test needs it to exist; the gate passed on 0946b651d"

requirements-completed: []

duration: about 50 min
completed: 2026-11-29
status: complete
---

# Phase 60 Plan 08: The review gate Summary

**First run: every phase test green on review ref 543f2a5e0, but both Codex passes ended "HIGH open (1)" and no fix round was run. Fix round: the meetup recipe no longer switches on the attendee export, and the gate passed on ref 0946b651d (both Codex passes: no HIGH). This first-run text below is kept as it was; the Fix round section at the end is the current result.**

## Gate result

**NOT PASSED on 543f2a5e0; PASSED on 0946b651d after the fix round (D-24), see the Fix round section at the end.** The first run's finding: the plan's truth "neither pass leaves an open HIGH" is not met.

- Review ref: `543f2a5e0aba0e4a42eb414b7b16819969f011de`. HEAD is later by `.planning`-only commits; the code at HEAD is the code at the review ref. Phase base `7ed4eafb36010653f852f8b60f26c36a3e627863`.
- Both passes: `VERDICT: HIGH open (1)`, the same finding both times (finding 1 below).
- No fix round was run, and the finding is not closed. It is filed as a todo at the reviewer's rating and handed to the journey lead for a decision. `.chief-reviews/60-open-high.md` holds one line for him, so the plan's Task 2 verify line (which requires that file to be absent) fails on purpose.
- Why no fix: the finding concerns members-only group names and the administrator role. The lane's reading of the standing rule R7 (members-only findings wait at the launch gate, no new hardening work) and of the staff-role rule is that it waits there. That is the lane's reading, to be confirmed by the journey lead. One fact R7 does not obviously cover: this path is opened by this phase's own recipe (the event export module pulls in `social_user_export`); a site built from the phase base does not have the export on. The platform code does not remove or restrict the People-list export action for the administrator (executor's read of `PeopleListAddToGroupTest.php` line 196 and a search of the platform's non-test code: the action is only listed as a known action; no run).

## Review ref and tests

Word scan commit `543f2a5e0` (below) is the review ref. Test results on it, each from this run (`DDEV` runner variables from the lane notes, `PHPUNIT_IGNORE_CONTRIB_DEPRECATIONS=1`):

| Run | Result line | Exit |
|---|---|---|
| `bash scripts/ops/tests/install-resume.test.sh` | `passed 321, failed 0` | 0 |
| `RecipeFilesTest` | `OK (2 tests, 35 assertions)` | 0 |
| `StaysOffTest` | `OK (4 tests, 13 assertions)` | 0 |
| `WelcomeSeedTest` (localnodes_group_seeds) | `OK (13 tests, 438 assertions)` | 0 |
| `localnodes_group_setup` Kernel tests (whole `tests/src/Kernel` folder, starter counts unchanged) | `OK (11 tests, 662 assertions)` | 0 |
| `PressureOffTest` | `OK (1 test, 51 assertions)` | 1 |
| `FundsOffSiteTest` | `OK (1 test, 53 assertions)` | 1 |
| `MeetupRecipeSiteTest` | `OK (6 tests, 113 assertions)` | 1 |
| `AdministratorAllowListInstallTest` | `OK (5 tests, 170 assertions)` | 1 |
| `ProfileEmailPrivacyTest` (filter matches the Kernel and the Functional class) | `OK (4 tests, 41 assertions)` | 1 |
| `MessagesOffByDefaultTest` | `OK (1 test, 26 assertions)` | 1 |

The Functional runs exit 1 on deprecation notices with `OK (...)` and no failures or errors (the P3 tests todo `2026-11-29-tests-functional-runs-print-ok-but-exit-1-on-deprecation-notices.md`); `OK (...)` is read as green. Outputs are in the scratchpad runs folder (the ten files named in its `index.txt`).

Walk legs: the walk ref of plans 06 and 07 is `f0f693677`; between it and the review ref the only non-`.planning` change is the word-scan commit (comments and one assertion message), so the legs were not run again.

Test turn: the PHPUnit batch ran about 38 minutes (03:58 to 04:34) with no test-turn slot taken (each class was started alone, load stayed near 5). Reported here, not hidden.

## Word scan

Command: `git diff 7ed4eafb3..HEAD -- recipes docker html/modules/custom tests scripts | grep '^+'`, searched for names (Tom, Cox), ruling, register, phase or plan with ids, decision ids (D, F, W, G, H, U, S, A with digits), plan ids (two digits, dash, two digits), `60-PROBE`, `reading N`, `research A9`, "the plan", "the probe", fix letters. 2750 added lines.

Removed in comment commit `543f2a5e0` (3 files, php lint clean): `60-PROBE.md` and "(reading N)" in `MeetupRecipeSiteTest` (six docblocks), `60-PROBE.md`, "the probe", "research A9" and "The plan's fire step" in `PressureOffTest`, "in the plan" in `tests/walk/cuts/meetup-set-up.pages`. `git diff --stat`: 3 files, 20 insertions, 20 deletions. **One non-comment line changed:** an assertion message in `PressureOffTest` ("Every placed block is on the probe's list." became "Every placed block is on the list."); no logic line changed. The plan's "no non-comment line changed" is therefore not literally true, and this is the exception.

Scan output after the commit (hits kept, with reasons):

- `@group phase22_functional` on `MeetupRecipeSiteTest`, `PressureOffTest` and one more new Functional class: the test runner and `scripts/ci/phase22-evals.sh` select Functional tests by that group name, used by every Functional test in the repo; renaming it is not a comment change.
- `'phase'` and `'plan'` in the pressure-phrase list: words a visitor might read on a page, not labels.
- `$W3`, `FAIL_EN_W3` in `install-resume.test.sh`, "planted" in `PressureOffTest`: false positives of the letter-and-digit patterns.
- No person's name, ruling, register, decision or plan id remains in the added lines.

## Codex passes (rating as given by the reviewer, never changed)

Command as the lane rules give it (`CODEX_HOME=$HOME/.codex-laptop .../codex exec --sandbox read-only "<brief>" < /dev/null`). Brief: `.chief-reviews/60-review-brief.md`, rating paragraph copied word for word from `review-note.md` (checked with `grep -F`), no conclusions of the executor. The second pass is a new `codex exec` call with the same brief, byte-identical (checked with `cmp`). Outputs: `.chief-reviews/60-codex-first-pass.md`, `.chief-reviews/60-codex-second-pass.md` (git-ignored).

| # | Pass | Rating | Finding | What was done |
|---|---|---|---|---|
| 1 | first and second | **HIGH** (reviewer: private data shown to someone who should not read it keeps its rating; from reading, no run) | The event export module pulls in `social_user_export`; its People-list export gives every column to anyone with `administer users`, so withholding `administer social_user_export` does not stop it, and the "Group memberships" column writes an exported person's group names and ids, members-only groups included, for an administrator outside the group. Reviewer's fix: a project-owned export restriction enforcing safe columns and group access whatever `administer users` says, plus a Functional test. | Not fixed. Read by the executor in stock `UserExportService::pluginAccess()` and `UserGroupMemberships::getValue()`: the claim holds by reading (no run). Filed in the existing todo `2026-11-28-meetup-member-export-is-on-for-staff-before-its-columns-are-set.md`, raised to `priority: P1 | cluster: privacy`, rating text added; its row in `.planning/LAUNCH-GATE.md` now carries the reviewer's rating. Open HIGH for the journey lead. |
| 2 | first only | **MEDIUM** (from reading, no run) | A member's report has no ordinary recipient: the administrator's fixed list withholds the view and close permissions, stock leaves them off the content and site manager, notices go to accounts with the permission, and account 1 is blocked, so nobody is told and nobody can close it. Reviewer's fix: a handling path scoped to who may act, keeping the members-only boundary, with tests. | Not fixed (MEDIUM). Todo `2026-11-29-meetup-member-reports-have-no-one-who-can-read-them.md`, `priority: P2 | cluster: reports`. It is not limited to members-only groups: a report in an open group goes unread the same way. |

The second pass found no MEDIUM or LOW finding.

## Gemini

Prompt: `.chief-reviews/60-gemini-prompt.md`, same brief, review ref `543f2a5e0aba0e4a42eb414b7b16819969f011de`. **Owed, not run** (Gemini is not a gate for a test-network or funds-off site; the read is owed before any real-money network).

## Task Commits

1. **Task 1 word scan** - `543f2a5e0` (docs): labels out of the new test comments
2. **Task 1 and 2 todos** - `4da14842e` (docs): launch-gate todos for the two findings
3. **Todo wording** - `d27626064` (docs): export todo left to the lead's decision; report todo made a plain todo (its first wording named members-only groups only, which is not the finding's scope; the first commit message of `4da14842e` says "both are about members-only groups", which is wrong for finding 2)

No fix commits: no fix round was run.

## Deviations from Plan

- **[Rule 4 - not taken] No fix round for the HIGH.** The plan gives a HIGH that leaks private data one fix round. I did not run it, because the fix is new hardening of the administrator role and the people export (project code outside this phase's own files' scope and against R7 "no new hardening work"), and because the lane's reading of R7 may be wrong for a path this phase opens. The journey lead decides: either confirm launch gate, or order the fix round (reviewer's fix above), after which both passes would be run again on the new ref.
- The word scan commit changed one assertion message string (see Word scan).

## Known Stubs

None.

## Threat Flags

None new beyond finding 1, which is a review finding on the phase's own recipe.

## Fix round

**Gate result: PASSED on final ref `0946b651dc9c185b843263eba00a86a72d67b8c3`.** Both Codex passes on it end `VERDICT: no HIGH`, every phase test is green on it, the fresh walk, the existing-site leg and the funds-off leg ran on it. `.chief-reviews/60-open-high.md` is deleted. Phase base `7ed4eafb36010653f852f8b60f26c36a3e627863`. HEAD after this summary is later by `.planning`-only commits; the code at HEAD is the code at the ref.

### The fix (the lead's ruling D-24), commit `0946b651d` (`fix(60-08): the meetup recipe no longer switches on the attendee export`)

- `recipes/localnodes_meetup/recipe.yml`: `social_event_enrolments_export` is out of the install list. The recipe's config actions touch only `social_swiftmail.settings`, so none needed removing.
- `MeetupRecipeSiteTest`: the module list is now four modules; a new constant `EXPORT_MODULES_LEFT_OFF` names the two export modules; new test `testNoMemberExportIsOnAndThePeopleListOffersNone` reads back, on the recipe-built site, that neither module is in `core.extension` or enabled, that the action plugin `social_user_export_user_action` has no definition, and that `/admin/people` signed in as account 1 offers bulk actions (the check asserts some exist, so it is not empty) none of which has "export" in its label or value. It passes (24 assertions on its own). Checked that it fires: with the module put back in the recipe, it failed at "social_event_enrolments_export is off after the meetup recipe" (`Failed asserting that true is false`); the recipe was restored. A second plant covered the people-list half: module put back in the recipe and the two module assertions skipped, so only the list check could fail; it failed with `Failed asserting that 'Export the selected users to CSV 7' does not contain "export"`. Recipe and test restored with `git checkout --`; nothing committed from the plants.
- `AdministratorAllowListInstallTest`: the install list and the comment no longer name the event export module; `administer social_user_export` leaves `MEETUP_WITHHELD` (the permission does not exist on a meetup site).
- `PressureOffTest`: the module loop no longer expects `social_event_enrolments_export`.
- `AdministratorPermissions.php`: **kept** the withheld entry `'administer social_user_export' => 'sign_in'`. No test requires a classified permission to exist on the site (the install test checks that every existing permission is classified, not the reverse; `withheldReason()` is only asserted for permissions that are listed). The module returns when the export is switched on, and a site that turns it on by hand meanwhile still has the permission classified and withheld. `SiteRolesOutsideMembersOnlyGroupTest` names it and, run on the new ref, ends `OK (14 tests, 804 assertions)` (exit 0). The event export module defines no permission of its own.
- `PeopleListAddToGroupTest` and `SiteRolesOutsideMembersOnlyGroupTest`: unchanged, and both run on the new ref after the batch (not in the gate's list): `PeopleListAddToGroupTest` `OK (3 tests, 32 assertions)` (exit 1, the deprecation notices), `SiteRolesOutsideMembersOnlyGroupTest` `OK (14 tests, 804 assertions)` (exit 0).
- Install path check: `grep` over `recipes/`, `docker/`, `scripts/`, `tests/`, `composer.json`, every `html/modules/custom` file and the `.info.yml` dependencies of `localnodes_platform`, `social_event_an_enroll`, `social_event_max_enroll`, `social_content_report` and `localnodes_group_seeds` finds no other path that switches either export module on (the base recipe installs `localnodes_platform` only). The two sites built from the new ref confirm it (read-backs below).

### Word scan on the new ref

Command: `git diff 7ed4eafb3..HEAD -- recipes docker html/modules/custom tests scripts | grep '^+'` (2788 added lines), same patterns as the first run (names, ruling, register, phase or plan with a number, decision, `60-PROBE`, "reading N", "research A9", "the plan", "the probe", fix letters, `NN-NN` ids, `D|F|W|G|H|U|S|A` plus digits). 16 hits, all of the kinds the first run kept: `@group phase22_functional` (3, the repo's Functional group name), "planted" (5, `PressureOffTest`), a block-content uuid (1, matches `H8`-style digits), `$W3` and `FAIL_EN_W3` in `install-resume.test.sh` (7). No name, ruling, register, phase, decision or plan id; none of the added lines of the fix commit hit.

### Test results on the new ref (`0946b651d`)

`DDEV` runner variables from the lane notes, `PHPUNIT_IGNORE_CONTRIB_DEPRECATIONS=1`; outputs in the scratchpad `runs2` folder. Functional runs exit 1 on deprecation notices (todo `2026-11-29-tests-functional-runs-print-ok-but-exit-1-on-deprecation-notices.md`); `OK (...)` with no failures or errors is read as green.

| Run | Result line | Exit |
|---|---|---|
| `bash scripts/ops/tests/install-resume.test.sh` | `passed 321, failed 0` | 0 |
| `RecipeFilesTest` | `OK (2 tests, 35 assertions)` | 0 |
| `StaysOffTest` | `OK (4 tests, 13 assertions)` | 0 |
| `WelcomeSeedTest` | `OK (13 tests, 438 assertions)` | 0 |
| `localnodes_group_setup` Kernel tests | `OK (11 tests, 662 assertions)` | 0 |
| `PressureOffTest` | `OK (1 test, 49 assertions)` | 1 |
| `FundsOffSiteTest` | `OK (1 test, 52 assertions)` | 1 |
| `MeetupRecipeSiteTest` | `OK (7 tests, 129 assertions)` | 1 |
| `AdministratorAllowListInstallTest` | `OK (5 tests, 168 assertions)` | 1 |
| `ProfileEmailPrivacyTest` | `OK (4 tests, 41 assertions)` | 1 |
| `MessagesOffByDefaultTest` | `OK (1 test, 26 assertions)` | 1 |

The assertion counts fell by one or two against the first run (one module fewer on the recipe-built sites, one withheld entry fewer in the install test); the test count rose by one (`MeetupRecipeSiteTest` 6 to 7). The batch ran concurrently with the walk legs and the Codex passes (16 cores, load about 5); no test failed or timed out because of it.

### Walk legs on the new ref (image `localnodes-walk:0946b65`)

- **Fresh walk** (`WALK_KEEP_UP=1 WALK_PORT=38163 WALK_PROJECT=p60-walk-fresh tests/walk/local.sh 0946b651d meetup-set-up`): `walk exit status: 0`, Playwright `1 passed`. Read-back on the site: `groups=all web3=1 sepolia=1 steps=both search=yes`. Module read-back: `export_modules_on=0 export_action=0 meetup_modules_on=4 platform=1` (the four are `social_event_an_enroll`, `social_event_max_enroll`, `social_content_report`, `localnodes_group_seeds`; the four export-related modules `social_event_enrolments_export`, `social_user_export`, `social_group_members_export`, `social_event_an_enroll_enrolments_export` all off). `/admin/people` signed in as a throwaway administrator account (made with `drush user:create` and `user:role:add`; the sign-in link was held in a variable and never printed; account 1 is blocked on these sites): `http=200`, 5 bulk actions (Send email, Unblock, Block, Cancel the selected user accounts, Add members to group), `export_actions=0`.
- **Existing-site leg** (`existing.sh 7ed4eafb3 0946b651d meetup-set-up`, project `p60-walk-moved`, exit 0): `EXISTING-SITE LEG: PASS`, installed from `7ed4eaf`, started on `0946b65`; required modules off before and after the start: none; site-role group roles 4 read, 0 differ; 0 BROKEN LOOK, 0 NOT AS lines; administrator role unchanged by the start (362 permissions, 0 of 120 withheld stored, 0 unclassified). Read-back: `export_modules_on=0 export_action=0 meetup_modules_on=0 platform=1`, `meetup_step=NULL web3=1` (a redeploy applies no recipe, as before), `/admin/people` 5 actions, `export_actions=0`.
- **Fresh-kind pages** (`existing.sh 0946b651d 0946b651d meetup-set-up`, project `p60-walk-freshpages`): `EXISTING-SITE LEG: PASS`, 10 page lines, 0 BROKEN LOOK, 0 NOT AS; administrator role 368 stored, 0 of the 139 withheld stored (one fewer than the first run's 140, as expected from `administer social_user_export` no longer existing on the site), 0 unclassified, unchanged by the start. Read-back `export_modules_on=0 export_action=0 meetup_modules_on=4 platform=1`, `/admin/people` 5 actions, 0 export. (Its exit status was not captured because my driver script was stopped mid-leg to fix a read-back bug; the process finished by itself and its `summary.txt` says PASS. Saved under `test-results/p60r2/run1/`.)
- **Funds-off leg** (project `p60-fundsoff`, same compose overlay as before: `WEB3_ENABLED=false`, relayer scale 0): read-back `money_on=0 meetup=set practice=unset`; page scan as `p60-member` and `p60-organiser` (home, group 1, own profile, all signed in): six scans, every one `findings=0`, last line `fund_findings=0`; export read-back `export_modules_on=0 export_action=0 meetup_modules_on=4`, `/admin/people` 5 actions, 0 export. The pressure screenshots were not taken again (the instruction); the pages the journey lead approved were from `f0f693677`.
- A first attempt at the read-back used `drush php:script` on a file with no PHP tag, which printed the file instead of running it, and signed in as account 1, which is blocked; the first fresh and moved sites had been removed by then, so both legs were run a second time with the read-back fixed (their first-run results: fresh walk exit 0, existing-site leg PASS, saved under `test-results/p60r2/run1/`). The results above are from the second runs.
- **Docker**: at most one walk site ran beside the DDEV runner. Each site was stopped with `tests/walk/site.sh stop`, then its containers and volumes removed by its own project label (never a prune) and its two networks removed by the script. Afterwards no container, network or volume with `p60` in its name exists. The DDEV runner and the other lanes' projects were not touched.

### Codex, twice, on `0946b651d`

Command as the lane rules give it (`CODEX_HOME=$HOME/.codex-laptop .../codex exec --sandbox read-only "<brief>" < /dev/null`). Brief `.chief-reviews/60-review-brief-2.md`: the ref, the phase base, the diff to read, the phase in plain words, what to look at hardest, the rating paragraph word for word from `review-note.md` (checked with `grep -F`), and nothing of the earlier finding, the fix or my conclusions. The second pass is a new `codex exec` call with the same brief, byte-identical to the first (checked with `cmp` against copies taken before each call). Outputs `.chief-reviews/60-codex-2-first-pass.md`, `.chief-reviews/60-codex-2-second-pass.md` (git-ignored). Both passes: from reading, no run.

| # | Pass | Rating (as given) | Finding | What was done |
|---|---|---|---|---|
| 1 | first and second | **MEDIUM** | Submitted reports have no ordinary reviewer: report-view and close permissions are withheld from administrators and left off site and content managers by stock; notices go by that permission; account 1 is blocked. | The existing todo `2026-11-29-meetup-member-reports-have-no-one-who-can-read-them.md` (P2, reports) already covers it; a line added that both passes raised it again at MEDIUM. Not fixed. |
| 2 | first only | **MEDIUM** | `social_event_an_enroll` replaces the email action on the attendee list with one that ignores the scoped access that lets a site manager into another organiser's list, so staff cannot email the people they select. | New todo `2026-11-29-meetup-site-manager-cannot-email-attendees-of-another-organisers-event.md`, `priority: P2 | cluster: events`. Not fixed. |
| 3 | second only | **LOW**, "unlikely" | A group's welcome that failed at creation (topic types removed meanwhile) is not retried when the group is saved again; only the insert hook seeds. | New todo `2026-11-29-a-welcome-that-failed-at-group-creation-is-not-tried-again.md`, `priority: P3 | cluster: groups`. Not fixed. |

Verdicts: first pass `VERDICT: no HIGH`; second pass `VERDICT: no HIGH`. No rating was changed.

### Gemini

Prompt `.chief-reviews/60-gemini-prompt.md`, same brief, now pointing at ref `0946b651dc9c185b843263eba00a86a72d67b8c3`. **Owed, not run** (Gemini is not a gate for a test-network or funds-off site; the read is owed before any real-money network).

### Commits of the fix round

1. `0946b651d` (fix): the recipe, its read-back test and the tests that expected the export modules on.
2. The docs commit that carries this section, the two new todos and the line added to the reports todo.

`commits:` measured from the ledger for the round: `4656d8313..0946b651d` is 1 code commit; the docs commit follows. No push, nothing landed, nothing changed in a money module, no `.env` read, no key, token or sign-in link printed.

### Deviations in the fix round

- **Stopped driver and doubled legs.** My first walk driver script printed no usable read-back (a `drush php:script` call on a file without a PHP tag, and a sign-in as account 1, which is blocked). I stopped the driver while the fresh-kind pages leg was running (that leg's own process finished by itself), and ran the fresh and moved legs a second time with the read-back fixed; the first-run logs are in `test-results/p60r2/run1/`. The results above are from the second runs and were checked against the current logs (10 page lines on the moved site, 0 BROKEN LOOK, 0 NOT AS, `1 passed`, `walk exit status: 0`).
- **STATE.md and ROADMAP.md.** STATE.md is updated with the fix-round result through `gsd-tools`. `requirements-completed` is left empty for the lead. The first run's STATE line "one HIGH open" is history; the new decision line supersedes it.
- **LAUNCH-GATE.md.** The new site-manager email MEDIUM (staff role only) and the reports MEDIUM are plain todos, as instructed; no LAUNCH-GATE.md row was added. The lead decides whether the email one needs a row (the file's header asks a lane to add a row when it parks work that only a site-wide staff role reaches).
- The test batch, the walk legs and the Codex passes ran in parallel to save time; no result depended on the order. Nothing in code or tests changed between the doubled walk runs.

## Self-Check (fix round): PASSED

- `0946b651d` is on HEAD; `.chief-reviews/60-review-brief-2.md`, both second-round Codex outputs and the Gemini prompt exist and are git-ignored; `.chief-reviews/60-open-high.md` is deleted.
- Three todo files named above exist under `.planning/todos/pending/`.
- No p60 container, network or volume remains.

## Self-Check: PASSED

- Review brief, first pass, second pass, Gemini prompt and open-high note exist under `.chief-reviews/`, git-ignored.
- Commits `543f2a5e0`, `4da14842e`, `d27626064` are on HEAD.
- No push, no message, no change in a money module, Docker: no p60 container running at the end; the DDEV runner stayed up and nothing else was touched.
