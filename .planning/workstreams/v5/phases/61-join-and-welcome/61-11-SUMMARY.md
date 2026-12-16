---
phase: 61-join-and-welcome
plan: 11
subsystem: testing
tags: [join-06, old-49, members-only, merge, walk]

requires:
  - phase: 61-join-and-welcome
    provides: "Plan 10's review gate (test-results/p61/gate.txt)"
provides:
  - "Route record test-results/p61/old49-route.txt: route=landed (gitignored)"
  - "Checked ref 7a652c82a: the phase branch holding hub main f50b5881f, old 49 included, with the whole gate test command green on it"
  - "JOIN-06 holds on two running sites from that ref (test-results/p61/join06.txt, join06_findings=0)"
affects: [61-join-and-welcome phase completion]

requirements-completed: [JOIN-06]
status: complete
plan_head_before: 1ad94be844b3f2732433c6de38429fa8d6abe380
plan_head_after: 7f6b78936b0be2eb2b8babea1fb45b188998a8ee
commits: 13

actuals:
  tokens: 3000
  tasks: 3
  commits: 13

duration: 4h
completed: 2026-11-30
---

# Phase 61 Plan 11: JOIN-06 on a running site Summary

**JOIN-06 holds: on a running site from merge commit 7a652c82a (this phase's branch plus hub main f50b5881f, old 49 included), the outsider and the site manager find no member name, topic or rules name on the six pages of the members-only group, and site staff outside it get "not found" on its rules pages. The whole gate test command is green on that ref, and both test sites are deleted.**

## First run and the amendment

The first run (commit 10f139bc1) stopped after Task 1 with `route=open`, because hub main's land-or-kill row for old 49 was stale. The journey lead amended Task 1's route rule in commit e01b88e50: with the branch an ancestor of hub main, both its test files on main and a verdict that is not kill, the route is landed. This run is the rerun from Task 1.

## Task 1: the route (`test-results/p61/old49-route.txt`, every line)

```
main=f50b5881fbc6227de81339097f737e874bdd638f
row_state=half
row_verdict=**finish: queue, existing-site walk, two reads** †
ancestor=yes
files_on_main=yes
route=landed
reason=Old 49's row on hub main is stale (state half, verdict not kill), but its branch is an ancestor of hub main and both of its test files are on hub main, so by the amended rule the route is landed.
```

Task 1's automated verify passed.

## Task 2: the checked ref and the tests on it

- **Route:** landed. Checked ref `K` = `7a652c82a168ccd94f351c28bb8603f30345ab3a`, a merge commit. Parents: `e01b88e50` (this phase's head) and `f50b5881f` (hub main).
- **Delta check (`test-results/p61/main-delta.txt`):** `eccbd9e2a` is an ancestor of hub main; hub main gained 12 paths since, all under `.planning/` (the launch gate, the rulings register, ten todo files), `outside_planning=0`. The merge brought nine hub commits: `35f70e555`, `0bc3a88e2`, `a4745da9e`, `13f0cceee`, `043d600a5`, `c9dae399f`, `0d2017d35`, `cbcab7702`, `f50b5881f` (all todos, rulings and launch-gate notes).
- **Conflicts:** none. `git merge-tree` showed none beforehand and the merge applied cleanly, so none of the four named files was touched and nothing was resolved by hand. `STATE.md` was not touched by the merge (no `STATE.md` in the delta).
- **No Codex pass covers the merge.** `K` joined `e01b88e50` and `f50b5881f`; plan 10's Codex passes read the earlier merge `31dae4070` through the three-dot diff and did not read `K`. Recorded as a P3 todo, `.planning/todos/pending/2026-11-29-the-merge-of-hub-main-into-the-join-and-welcome-branch-had-no-codex-read.md` (commit `7f6b78936`, `git show --stat` lists that one file).
- **Money-module guard (`test-results/p61/join06-tests.txt`):**
  - `money_guard_vs_main=clean`: hub main `f50b5881f` against `K`, over `localnodes_web3`, `html/modules/contrib`, `patches`, `composer.json`, `composer.lock`.
  - `money_guard_vs_base=clean`: the phase base `53c0b1bc5` against `K^1` (this phase's own head), same paths.
- **`npm test`:** exit 0, 169 passed, 157 skipped (326), 14 test files passed, 6 skipped.
- **`bash scripts/test/php.sh`** (with the lane's DDEV runner variables and `PHPUNIT_IGNORE_CONTRIB_DEPRECATIONS=1`): 482 units, 3602 tests, 111248 assertions, 0 failures, 0 errors, 0 skipped, 127026 deprecation notices. Report: `test-results/php/run-20261130T182103Z-1784593/report.xml`. I ran it detached, so its exit status was not read directly; it is 0 by its own rule (tests ran, no failure or error, no `dispatch-failed` marker, every unit line `ok rc=0`). This is recorded in the tests record as `php_sh_exit_note`.
- **Named tests found in the report (testcase counts):** `MembersOnlyScopeTest` 3, `SiteRolesOutsideMembersOnlyGroupTest` 14, `RulesAccessMatrixTest` 6, `HiddenGroupRulesTest` 2, and old 49's `SiteManagerRemovalTest` 35, `SiteManagerDailyJobsTest` 1, `SiteReportsListTest` 1, `OrganizerReportsTest` 1, `MemberReportsTest` 1.
- Task 2's automated verify passed. No conflict marker remains.

## Task 3: running sites from `K`

Two sites, one at a time, each deleted by its project label (containers `docker rm -f`, volumes `docker volume rm`, the two networks removed). Project `p61-walk-join06` (port 38165): 6 containers and 6 volumes removed. Project `p61-walk-join06pages` (port 38166): 6 containers and 6 volumes removed. Afterwards no container, volume or network of either project remains and no `p61-` container is left.

`test-results/p61/join06.txt`, every line:

```
checked_ref=7a652c82a168ccd94f351c28bb8603f30345ab3a
route=landed
walk exit status: 0
# members-only outsider: PASS (no member name and no topic on 6 pages)
# members-only sitemanager: PASS (no member name and no topic on 6 pages)
# EXISTING-SITE LEG: PASS
# READBACK rules=2 accepted_first=1 accepted_changed=0 members_only=5
join06_findings=0
```

The walk's own summary also lists the administrator on the same six pages as PASS, "recorded, not failed" as its own note says. Outsider, site manager and administrator got 403 on the group, about, members and stream pages and 404 "Page not found" on the rules and acceptances pages. The pages leg's staff checks (administrator without a group role, site manager, the site's first account) all got 404 on the members-only group's rules pages (`/group/5/rules`, `/rules/publish`, `/rules/acceptances`), desktop and phone. No "broken look", "not as canvas" or "not as expected" line appears. Task 3's automated verify passed.

**JOIN-06 holds on a running site from the checked ref, by the landed route** (old 49 on hub main). No new privacy promise was made: the plan adds no page, label or note.

## Deviations from Plan

None. The merge was clean, no rule was bent. Two things to know:

- `php.sh`'s exit status was derived from its output rather than read (see above).
- `commits: 13` is the measured count from the ledger written in the first run (`1ad94be84`). It counts the journey lead's two amendment commits (`10f139bc1`, `e01b88e50`), the merge (`7a652c82a`), the nine hub commits the merge brought, and this plan's todo commit (`7f6b78936`). This run's own work is the merge and the todo: 2 commits, plus this summary's commit.

## STATE.md and ROADMAP.md

STATE.md and `state.json` were not edited and no `state.*` verb ran (concurrent phases, lane rule); the stop point and result are in this file. ROADMAP.md progress is updated through `roadmap update-plan-progress` only. `requirements.mark-complete` was not run, because REQUIREMENTS.md is outside this plan's committed files; JOIN-06 is listed in `requirements-completed` for the phase's closer.

## Known Stubs

None.

## Threat Flags

None.

## Self-Check: PASSED

- `test-results/p61/old49-route.txt`, `main-delta.txt`, `join06-tests.txt`, `join06.txt`, `join06-walk.log`, `join06-pages.status` exist; the three automated verifies passed (route, checked ref and tests, walks and teardown).
- Commits exist: `7a652c82a` (merge), `7f6b78936` (todo), both ancestors of HEAD.
- The todo file exists and its first line is `priority: P3 | cluster: review`.
- No `p61-` container, volume or network remains.
