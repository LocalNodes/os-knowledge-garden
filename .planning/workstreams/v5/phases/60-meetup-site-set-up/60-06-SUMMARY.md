---
phase: 60-meetup-site-set-up
plan: 06
subsystem: testing
tags: [docker-walk, playwright, existing-site-leg, drupal-recipes, search-api]

requires:
  - phase: 60-meetup-site-set-up
    provides: "plan 02 practice-fund recipe, plan 05 final meetup recipe, plan 03 welcome seed, plan 10 probe"
provides:
  - tests/walk/cuts/meetup-set-up.pages (the cut's pages file, five page lines, five expect open, no canvas line)
  - fresh walk of the cut, exit status 0, with the fresh-site read-back saved to test-results/p60/fresh-readback.txt
  - existing-site leg from the phase base to the cut, PASS, with the moved-site read-back saved to test-results/p60/moved-readback.txt
affects: [60-07, 60-08, 60-09]

plan_head_before: 0c648b9d47159fcc6b2676999f5bc88b6053c891
plan_head_after: f0f69367776ffc0ff4529d60e6020a2fa160d4e7

actuals:
  tokens: 450
  tasks: 2
  commits: 1

tech-stack:
  added: []
  patterns:
    - "Read a kept-up walk site by drush php:eval from a script file, write the one line to test-results/p60 before the site is stopped"

key-files:
  created:
    - tests/walk/cuts/meetup-set-up.pages
  modified: []

key-decisions:
  - "The pages file names no neighbour for the search page (no page of the same kind), and no canvas line anywhere: each page says no approved screen"
  - "The fresh-kind pages were also walked, with existing.sh HEAD HEAD, because local.sh never reads a pages file (see Deviations)"

requirements-completed: [SETUP-01, SETUP-02, SETUP-04]

coverage:
  - id: D1
    description: "A fresh site built from the cut's image walks with exit status 0, has exactly one Say Hello topic in every group (14 of 14), the practice stack with its Sepolia network, both recipe step markers, and Solr search that finds the welcome"
    requirement: SETUP-02
    verification:
      - kind: e2e
        ref: "tests/walk/local.sh HEAD meetup-set-up: walk exit status: 0; test-results/p60/fresh-readback.txt: groups=all web3=1 sepolia=1 steps=both search=yes"
        status: pass
    human_judgment: false
  - id: D2
    description: "The cut's pages open on a fresh site and on a site moved from the phase base: five page lines at desktop and phone width for the member and the organizer, all answering 200"
    requirement: SETUP-01
    verification:
      - kind: e2e
        ref: "tests/walk/existing.sh HEAD HEAD meetup-set-up (fresh kind) and existing.sh 7ed4eaf HEAD meetup-set-up (moved kind): both EXISTING-SITE LEG: PASS, 0 BROKEN LOOK, 0 NOT AS lines"
        status: pass
    human_judgment: true
    rationale: "look.txt carries a look required line for every page, walker and width; a person has not yet compared the pictures"
  - id: D3
    description: "A site moved from the phase base to the cut comes up, answers, reads back its module list with the four stock modules and the seed module still off, and keeps its administrator role unchanged"
    requirement: SETUP-04
    verification:
      - kind: e2e
        ref: "test-results/p60/existing.status = 0; test-results/p60/moved-readback.txt: new_on=0 platform=1; summary.txt administrator role: unchanged by the start on the cut"
        status: pass
    human_judgment: false

duration: about 25 min
completed: 2026-11-29
status: complete
---

# Phase 60 Plan 06: Gate legs for the meetup set-up cut Summary

**The cut's pages file, a fresh walk that ends with exit status 0 on a site with one welcome in each of 14 groups, the practice stack, both recipe markers and working search, and an existing-site leg from the phase base that passes with the four stock modules and the seed module correctly still off.**

## Performance

- **Duration:** about 25 min (start not recorded at the time; estimated from the first and last command times of 03:30 and 03:50)
- **Tasks:** 2
- **Files modified:** 1 (new)

## Accomplishments

- **Cut commit** `f0f693677` writes `tests/walk/cuts/meetup-set-up.pages`: member and organizer on `/group/{group}/stream`, the member on `/group/{group}/events`, `/group/{group}/about` and `/search/content/Hello`, each with `expect open`, no `canvas` line.
- **Fresh walk** (`WALK_KEEP_UP=1 WALK_PORT=38163 WALK_PROJECT=p60-walk-fresh tests/walk/local.sh HEAD meetup-set-up`, image `localnodes-walk:f0f6936`): last line `walk exit status: 0` (build 23 s, install 274 s, seed 35 s, walk 102 s, total 434 s). Playwright reported `1 passed`.
- **Fresh-site read-back** (after `drush search-api:index` on all indexes), saved to `test-results/p60/fresh-readback.txt`: `groups=all web3=1 sepolia=1 steps=both search=yes`. Extra read on the same site: 14 groups, 14 topics titled Say Hello, and `social_event_an_enroll`, `social_event_max_enroll`, `social_event_enrolments_export`, `social_content_report`, `localnodes_group_seeds` all on.
- **Signed in as the walk member** (`a11y-member`, uid 16; link held in a variable, passed to curl with a cookie jar under `test-results/p60/`, never printed): `/search/content/Hello` answered 200 and shows `Say Hello` (10 results on the page); the event `/node/44` in group 6 answered 200; `/user/16` answered 302 to `/user/16/stream`, which answered 200.
- **Existing-site leg** (`WALK_KEEP_UP=1 WALK_PORT=38164 WALK_PROJECT=p60-walk-moved tests/walk/existing.sh 7ed4eafb36010653f852f8b60f26c36a3e627863 HEAD meetup-set-up`): `test-results/p60/existing.status` is `0`; `summary.txt` starts `# EXISTING-SITE LEG: PASS`, installed from `7ed4eaf`, started on `f0f6936`; required modules off before and after the start: none; site-role group roles: 4 read, 0 differ; 0 BROKEN LOOK lines and 0 NOT AS CANVAS or NOT AS EXPECTED lines.
- **Moved-site module read-back** (`test-results/p60/moved-readback.txt`): `new_on=0 platform=1`. Extra read on the moved site: `localnodes.install_step.recipe_localnodes_meetup` is unset, `social_swiftmail.settings` `template_frequencies` is null (no daily key), 0 Say Hello topics, `localnodes_web3` on. The container log has no line naming a recipe; the entrypoint ran "EXISTING INSTALL", `No pending updates`, cache rebuild, and `Already installed: localnodes_web3`. This is what the probe's Reading 7 predicted: a redeploy applies no recipe and migrates nothing.
- **Administrator role on the moved site**, quoted from `summary.txt` (the full lists are in `admin-role-before.txt` and `admin-role-after.txt`):
  - before: `administrator role before the cut's start: is_admin 0, 362 permissions stored (sha 2856f7c0d9ac), 0 of the 120 withheld permissions stored, 0 unclassified stored`
  - after: `administrator role after the cut's start: is_admin 0, 362 permissions stored (sha 2856f7c0d9ac), 0 of the 120 withheld permissions stored, 0 unclassified stored`
  - `administrator role: unchanged by the start on the cut (is_admin and every stored permission)`
- **Extra, fresh-kind pages walk** (`existing.sh HEAD HEAD meetup-set-up`, project `p60-walk-freshpages`, port 38165, output in `test-results/walk/meetup-set-up-f0f6936/fresh-pages/`): `EXISTING-SITE LEG: PASS`, 10 `page:` steps (five page lines for the walkers listed, at both widths), 0 BROKEN LOOK, 0 NOT AS lines. Administrator role on that fresh meetup site: 368 stored, 0 of the 140 withheld stored, 0 unclassified stored, unchanged by the start (the 20 extra withheld are the plan 05 meetup permissions).

## Task Commits

1. **Task 1: the cut's pages and the fresh walk** - `f0f693677` (test); the walk, the read-backs and the stop produced no tracked file.
2. **Task 2: the existing-site leg** - no commit; the plan's one file was not touched again (the leg passed first time).

**Plan metadata:** the docs commit that follows this file. `commits: 1` is measured from the ledger (`0c648b9d4..f0f693677`).

## Files Created/Modified

- `tests/walk/cuts/meetup-set-up.pages` - the cut's page lines and a plain-words header
- `test-results/p60/*`, `test-results/walk/meetup-set-up-f0f6936/*` - untracked results (read-backs, run.txt, the existing-site folder)

## Decisions Made

- No neighbour is named for the search page: the walk's neighbour compare is for a page of the same kind, and none exists for a search result page.
- A third walk was run (fresh kind, pages file) so that "the cut's pages file walked" holds on a fresh site too, see below.

## Deviations from Plan

### Auto-fixed Issues

None to code. One departure from the plan's wording:

**1. [Rule 3 - Blocking, scope] `local.sh` does not read the pages file**
- **Found during:** Task 1
- **Issue:** The plan's first truth says the fresh walk ends with exit status 0 "with the cut's pages file walked". `tests/walk/local.sh` runs `walk.spec.ts`, which walks the fund and vote pages and never reads `WALK_PAGES`; only `existing.sh` does. So the fresh walk's exit 0 says nothing about the new pages file.
- **Fix:** Ran one more leg, `existing.sh HEAD HEAD meetup-set-up` (a site installed from the cut itself, kind `fresh`), after the plan's two legs and with one site up at a time. It passed.
- **Files modified:** none
- **Verification:** `test-results/walk/meetup-set-up-f0f6936/fresh-pages/summary.txt` starts `EXISTING-SITE LEG: PASS`, `site kind: fresh`; project stopped, its two networks removed.

---

**Total deviations:** 1 (a missing leg added; no code or test changed)
**Impact on plan:** None on the plan's own checks. Every `expect open` line holds on both kinds of site.

## Issues Encountered

- `drush search-api:index` printed one `Batch embedding failed for 3 chunks, falling back to single-chunk processing` warning on the Social Posts index. The walk site has no outside network, so the embedding service is unreachable; the Solr indexes still returned the welcome (`search=yes`) and the member's search page showed it. Not a failure of this plan.
- The fresh walk's `summary.txt` carries one `stopped requests: outside host cdn.jsdelivr.net` note on the signed-out front page, the walk's own no-outside-contact rule at work.
- The search page's look line says "header no" because it is not a group page; the walk compares it with nothing.

## Docker use

- At most one walk site ran at a time, and the lane's DDEV project `ln-meetup-setup` stayed up throughout, so the lane never had more than two. The DDEV runner was not stopped.
- `p60-walk-fresh`, `p60-walk-moved` and `p60-walk-freshpages` were each stopped with `tests/walk/site.sh stop` or by the walk itself; their own networks (`<project>_walk`, `<project>_walk-edge`) were removed by name. No volume, container, image or other project's network was touched. The stopped sites' volumes are kept.

## Known Stubs

None. This plan added a pages file only.

## Threat Flags

None. No new network endpoint, auth path or schema; the walk's own sign-in links stayed in variables.

## User Setup Required

None - no external service configuration required.

## Next Phase Readiness

- The walk and the existing-site leg both pass for HEAD `f0f693677`. For a hand-over, a person still has to compare the pictures named in `look.txt` (every page, walker and width gets a "look required" line); the leg's own checks found 0 BROKEN LOOK lines.
- Plans 07 and 08 may need the DDEV runner restarted only if it was stopped; it was not.

---
*Phase: 60-meetup-site-set-up*
*Completed: 2026-11-29*

## Self-Check: PASSED

- tests/walk/cuts/meetup-set-up.pages exists; commit f0f693677 is on HEAD; existing.status 0; both read-back lines match; no p60 container running and no p60 network left.
