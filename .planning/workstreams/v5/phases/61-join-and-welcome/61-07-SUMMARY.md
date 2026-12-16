---
phase: 61-join-and-welcome
plan: 07
subsystem: testing
tags: [walk, playwright, existing-site-leg, members-only, group-rules]

requires:
  - phase: 61-join-and-welcome
    provides: "The rules pages, prompt, join landing and not-found behaviour (plans 01 to 06) that the walk now opens"
provides:
  - "WALK_SEED_AFTER on the existing-site leg (the site manager jobs branch's lines, ported unchanged)"
  - "{members_only_group} placeholder read back from the site by visibility, with a failing leg when there is none"
  - "expect not found page expectation (404 passes, anything else is NOT AS EXPECTED)"
  - "The fresh walk's closed-group list extended with the rules and acceptances pages and the rules name"
  - "tests/walk/seed-rules.php, and the rules step in seed-walk.php"
  - "Three pages files for the cut: fresh, moved, after-module"
affects: [61-09, 61-11]

actuals:
  tokens: 4600
  tasks: 3
  commits: 8

tech-stack:
  added: []
  patterns:
    - "A cut's own PHP seed run once on the throwaway site after the start on the cut"
    - "A placeholder read back from the running site by a field value, never by name or fixed id"

key-files:
  created:
    - tests/walk/seed-rules.php
    - tests/walk/cuts/join-and-welcome.pages
    - tests/walk/cuts/join-and-welcome-moved.pages
    - tests/walk/cuts/join-and-welcome-after-module.pages
  modified:
    - tests/walk/existing.sh
    - tests/walk/existing.spec.ts
    - tests/walk/walk.spec.ts
    - tests/walk/seed-walk.php
    - tests/walk/README.md

key-decisions:
  - "Existing-site leg output strings of the closed-group walk are left as they were (plan 09 greps them); only the page list and the looked-for names grew"
  - "{members_only_group} is wanted when either pages file names it, so a moved leg whose stock file has no placeholder still reads it for its after-module file"
  - "STATE.md was not touched (concurrent phases)"

requirements-completed: [JOIN-03, JOIN-04, JOIN-06]
plan_head_before: 394b7f4cb
plan_head_after: fef59f0b301768e6be03f5826ec29affeb1b64e9
commits: 8

coverage:
  - id: D1
    description: "The existing-site leg runs a cut's own seed (WALK_SEED_AFTER) and fails when it fails"
    requirement: JOIN-03
    verification:
      - kind: other
        ref: "bash -n tests/walk/existing.sh; all 19 added non-blank lines of the seed commit are also in hub main's existing.sh"
        status: pass
    human_judgment: true
    rationale: "Not run on a running site in this plan; plan 09 runs the leg"
  - id: D2
    description: "{members_only_group} read back from the site by visibility, printed as members_only_group: gid=<n> visibility=members, leg fails with no members-only group on the <kind> site"
    requirement: JOIN-06
    verification:
      - kind: other
        ref: "Task 1 automated verify; php -l of the extracted eval; bash test of the read and the empty case"
        status: pass
    human_judgment: true
    rationale: "The entity query was syntax-checked only; its first real run is plan 09's existing-site leg"
  - id: D3
    description: "expect not found passes only on a 404"
    requirement: JOIN-06
    verification:
      - kind: other
        ref: "esbuild parse; playwright --list parses all three pages files"
        status: pass
    human_judgment: true
    rationale: "Behaviour against a live 404 is shown by plan 09's legs"
  - id: D4
    description: "The fresh walk opens the members-only group's rules and acceptance pages as the outsider, site manager and administrator and fails the first two on a leak"
    requirement: JOIN-06
    verification:
      - kind: other
        ref: "esbuild parse of walk.spec.ts; Task 2 automated verify"
        status: pass
    human_judgment: true
    rationale: "Needs the fresh walk of plan 09"
  - id: D5
    description: "The three pages files for the cut, matching the drawing's frames"
    requirement: JOIN-03
    verification:
      - kind: other
        ref: "Task 3 automated verify; playwright --list with each file"
        status: pass
    human_judgment: true
    rationale: "Wording is checked against the built pages only when the legs run (plan 09)"

duration: 40min
completed: 2026-11-29
status: complete
---

# Phase 61 Plan 07: The walk sees the join and rules cut Summary

**The existing-site leg can now seed a cut's own states, read the lowest-id members-only group back from the site, and expect a 404; the fresh walk checks the members-only group's rules pages from outside; and three pages files hold the cut's pages for the fresh, moved and after-module walks.**

## Performance

- **Duration:** about 40 min
- **Tasks:** 3 of 3
- **Files:** 4 created, 5 modified
- **Nothing ran against a Docker site in this plan** (plan 09 runs the legs). Checks run here are parses, greps and one shell test.

## Commits

| # | Commit | What |
|---|--------|------|
| 1 | a0f2a9ebd | `existing.sh`: the seed step (`WALK_SEED_AFTER`), 20 added lines, none removed |
| 2 | 3f18fae9b | `existing.sh` + `existing.spec.ts`: `{members_only_group}` read back from the site |
| 3 | 49e4eef74 | `existing.spec.ts` + one header line in `existing.sh`: `expect not found` |
| 4 | 8e74debf2 | README: one line each for the seed step, the placeholder and `expect not found` |
| 5 | 99ea5f110 | `walk.spec.ts`: closed-group list gains the rules and acceptances pages and the rules name |
| 6 | 1d39afe5c | `seed-walk.php`: rules published in "Walk Closed Circle" when `group_agreements` is on |
| 7 | d7f2854cc | new `seed-rules.php` |
| 8 | fef59f0b3 | the three pages files, and the README's members-only paragraph (six pages now) |

## The seed step beside the other branch's

The hunks of commit 1, against the same lines of `build-site-manager-jobs`:

| This branch (a0f2a9ebd) | Site manager jobs branch |
|---|---|
| `@@ -29,6 +29,8 @@` the two `WALK_SEED_AFTER` header lines | `@@ -29,9 +29,19 @@` the same two lines, plus the `WALK_ADMIN_GAINS` and `{site_page}` header lines (not ported) |
| `@@ -266,6 +268,22 @@` the seed block | `@@ -266,6 +273,29 @@` the same block, plus the ids block after it (not ported) |
| `@@ -281,6 +299,7 @@` the STATUS line | `@@ -281,6 +311,7 @@` |
| `@@ -363,6 +382,7 @@` the summary line | `@@ -363,6 +395,7 @@` |

All 19 non-blank added lines of commit 1 are present, byte for byte, in the added lines of that branch's `existing.sh`; none was removed from `existing.sh` anywhere since the phase base (`git diff 53c0b1bc5..HEAD -- tests/walk/existing.sh | grep -c '^-[^-]'` prints 0).

## The pages files

`join-and-welcome.pages` (fresh-kind site, run with `WALK_SEED_AFTER=tests/walk/seed-rules.php`):

| Walker | Page | Expectation | Canvas |
|---|---|---|---|
| member | `/group/{group}/topics` | open | `#choice-a`; the changed-rules prompt, "You can keep posting...", control Read the rules |
| member | `/group/{group}/rules` | open | `#changed`; "You accepted Walk rules: first...", What changed, I agree..., Your acceptance, control Accept rules |
| organizer | `/group/{group}/rules` | open | none; controls Publish rules, Rules acceptance |
| organizer | `/group/{group}/rules/publish` | open | `#publish`; words, control, and a `named` line for the decision choice |
| organizer | `/group/{group}/rules/acceptances` | open | `#list`; words, control Back to rules |
| member | `/group/{group}/rules/acceptances` | none (recorded; the site sends a member to the About page, which sends a member on to the group's stream) | none |
| member | `/group/{members_only_group}/rules` | open | none |
| first-account | `/group/{members_only_group}/rules` | not found | none |
| sitemanager | `/group/{members_only_group}/rules` and `/rules/acceptances` | not found | none |
| admin-none | `/group/{members_only_group}/rules` and `/rules/publish` | not found | none |

`join-and-welcome-moved.pages` (stock pages only): member `/group/{group}/stream`, organizer `/group/{group}/stream` (neighbour events), member `/group/{group}/about`, each `expect open`; then `admin-none,admin-runs,sitemanager /admin/people` with no expectation, which makes the leg create the three walkers the after-module walk needs.

`join-and-welcome-after-module.pages`: admin-runs `/group/{group}/rules`, `/rules/publish` (also `expect field input[name="name"]`, the form's own field name) and `/rules/acceptances`, each open; sitemanager `/group/{members_only_group}/rules`, admin-none `/group/{members_only_group}/rules/acceptances` and first-account `/group/{members_only_group}/rules`, each not found.

## Verification run (real output)

- Task 1 automated line: passed (`TASK1-VERIFY-PASS`). `WALK_SEED_AFTER` count in `existing.sh` 6; `WALK_MEMBERS_ONLY_GROUP` count in the spec 2; `'not found'` count in the spec 2.
- Task 2 automated line: passed (`TASK2-VERIFY-PASS`); `grep -ciE 'uli' tests/walk/seed-rules.php` prints 0.
- Task 3 automated line: passed (`TASK3-VERIFY-PASS`); 3 files; 3 `expect not found` in the after-module file; 1 people-list line in the moved file.
- `playwright test --list` with each of the three pages files loads the spec and lists its one test; with `WALK_MEMBERS_ONLY_GROUP` unset the fresh file stops with "{members_only_group} in the pages file, but no members-only group was found on the site".
- A bash test of the read (empty read, then a found `5 members`) behaves as written under `set -euo pipefail`.
- Word scan of added lines under `tests/` since the plan's base: the only hits are the four canvas lines naming the drawing's file.

## Deviations from Plan

**1. [Plan statement out of date] The site manager jobs branch is already on hub main**
- **Found during:** Task 1
- **Issue:** The plan says that branch's walk changes are not on hub main. `origin/main` (eccbd9e2a) already holds them: `git diff origin/build-site-manager-jobs origin/main -- tests/walk/existing.sh` is empty.
- **Fix:** Ported the named hunks from `origin/build-site-manager-jobs` as the plan says; they are identical to hub main's.
- **Consequence for the merge (not tested):** this branch carries the seed block without the ids block that follows it on hub main, and my members-only block sits right after the seed block, so a merge of hub main into this branch may stop on a conflict there and in the header; the README may also end with two seed-step lines. Whoever merges should keep hub main's lines and then my additions.

**Total deviations:** 1 (no code fix). **Impact:** merge note only.

## Known limits and things not proven

- No Docker site was run. `seed-rules.php` and the `{members_only_group}` entity query have been syntax-checked (`php -l`), not run; their first real run is plan 09's legs. A mistake in them will show there as a failed seed or "no members-only group on the fresh site".
- The words in the pages file come from the plan's text and the drawing; whether the built pages carry each is decided by plan 09's `NOT AS CANVAS` lines.
- The leg's prompt check depends on the member having accepted "Walk rules: first" before "Walk rules: changed" is published, which the seed does in that order.
- A `{members_only_group}` mention in a pages file's comment also counts as wanting it (the check is a grep); the moved file keeps its comments free of it.

## Requirements

`JOIN-03`, `JOIN-04`, `JOIN-06` are listed in the plan's frontmatter and copied above. `requirements.ready-ids` reports all three ready, but they were not marked complete here: the lane rule limits the commit to this plan's files, and the walk legs that prove them have not run. Plan 09 or the phase close decides.

## State updates

`state.advance-plan`, `state.update-progress`, `state.record-metric`, `state.record-session` and every other STATE step were skipped (concurrent phases lane rule). Stop point: plan 07 complete, plan 08 next. ROADMAP progress updated through `roadmap update-plan-progress`.

## Known Stubs

None.

## Threat Flags

None. The new lines print group ids, counts and invented names only; `seed-rules.php` has no link, key or password word; no compose, project name or teardown line changed.

## Self-Check: PASSED
