---
phase: 60-meetup-site-set-up
plan: 10
subsystem: infra
tags: [probe, drupal-recipes, drush, docker-walk, email-frequency]

requires:
  - phase: 60-meetup-site-set-up
    provides: plan 01's helper-built site p60-probe-a and its tracer commit
provides:
  - 60-PROBE.md with the verdict line PROBE CONFIRMED on its third line and readings 1 to 7
  - the member email form table (which ids are daily, which stay immediate, which are not on the form)
  - the placed block plugin id list for the pressure guard
  - the lane's PHPUnit runner (ddev project ln-meetup-setup)
affects: [60-02, 60-03, 60-04, 60-05, 60-06, 60-07, 60-08, 60-09]

actuals:
  tokens: 9000
  tasks: 2
  commits: 3
plan_head_before: 7999371aa8c5c38c80fbd596d843e4ab8b6174e1
plan_head_after: e8d5f3c7f572097f6d0c08723f3c3bc65f94b6a0

tech-stack:
  added: []
  patterns:
    - "Read a throwaway site by drush php:eval and curl with a cookie jar; the sign-in link goes into a shell variable and is never printed"

key-files:
  created:
    - .planning/workstreams/v5/phases/60-meetup-site-set-up/60-PROBE.md
  modified: []

key-decisions:
  - "Verdict PROBE: CONFIRMED. The helper path (enable the four modules, read back, then drush recipe) is the one that yields the vocabulary, views, fields and config_modify files; the recipe alone does not"
  - "The member email table in 60-PROBE.md is the list plan 05 takes its daily ids from; it differs from research F5 in three ids"

requirements-completed: [SETUP-01, SETUP-02, SETUP-05]

coverage:
  - id: D1
    description: "The helper path leaves the report vocabulary, its three terms, the views, the event fields and the four config_modify files on a real site; the recipe-only path does not"
    requirement: SETUP-01
    verification:
      - kind: integration
        ref: "60-PROBE.md Reading 1 (site A) and Reading 2 (site B)"
        status: pass
    human_judgment: false
  - id: D2
    description: "A site built from the helper resumes without applying the recipe a second time"
    requirement: SETUP-01
    verification:
      - kind: integration
        ref: "60-PROBE.md Reading 7: skip line count 1, applying line count 1, same read-back"
        status: pass
    human_judgment: false
  - id: D3
    description: "No placed block, view sort or page text on a helper-built site ranks members or counts a run of activity; the block id list is written for the guard"
    requirement: SETUP-05
    verification:
      - kind: integration
        ref: "60-PROBE.md Reading 5 (73 blocks, 17 view sorts, six pages scanned, scan shown to fire)"
        status: pass
    human_judgment: false
  - id: D4
    description: "A signed-out visitor sees no Register wording on an event with the module off, on, and the per-event tick on"
    requirement: SETUP-02
    verification:
      - kind: integration
        ref: "60-PROBE.md Reading 4"
        status: pass
    human_judgment: false

duration: 21min
completed: 2026-11-29
status: complete
---

# Phase 60 Plan 10: Throwaway-site probe Summary

**Two throwaway sites read for the claims plans 02 to 09 rest on: the enable-then-recipe helper is needed (the recipe alone leaves out the vocabulary, views, fields and four config_modify files), no stock block or page text ranks members, the signed-out event page never says Register, and a resumed install skips the recipe. Verdict: PROBE: CONFIRMED.**

Verdict line (third line of `60-PROBE.md`): `PROBE: CONFIRMED`
Site projects: `p60-probe-a` (port 38160, image `localnodes-walk:92b0f69`, plan 01's site) and `p60-probe-b` (port 38161, image `localnodes-walk:7ed4eaf`, the phase base).
Site A was neither brought back nor rebuilt: it was still running when the plan started. Its read-back line matched before any reading.
PHPUnit runner: web container `ddev-ln-meetup-setup-web`, webserver image tag `ddev/ddev-webserver:v1.25.5-ln-meetup-setup-built`, the same tag later plans use.

## Performance

- **Duration:** about 21 min (start estimated from the site B build log, not recorded at start)
- **Tasks:** 2
- **Files modified:** 1 (new)

## Accomplishments

- Reading 1 (site A, helper path): the five modules and `config_modify` on; `config_modify.applied` holds 33 files including the four from `social_content_report`; vocabulary `report_reasons` with the terms Abuse, Spam, Other; views `manage_enrollments` and `report_overview`; `social_event_enrolments_export` owns no config entity (it ships an action plugin only). No role holds the five permissions the modules define (`manage all enrollments`, `view inappropriate reports`, `close inappropriate reports`, `administer social_content_report settings`, `administer social_user_export`). The platform's role protection is the likely cause (read in code, not run per permission).
- Reading 2 (site B, recipe only): modules on, `social_swiftmail` key set, but the vocabulary, both views, the event fields and the four `config_modify` files are missing and three orphan term rows exist. Research F1 holds.
- Reading 3: `social_swiftmail.settings` exists. The member form lists 21 selects: 18 message templates (12 to go daily, 6 stay immediate) and 3 Always/Never community-update selects. `content_reported` and `event_request_approved` are email templates not on the form. This explains stock row 53's "19 of 21" as 19 template selects plus 2 community selects on the Always scale (inferred for the stock site).
- Reading 4: no Register in any of the three states; with the tick on a signed-out visitor sees one "Enroll" link.
- Reading 5: 73 placed blocks, all sorts by date; no page text matched the pressure words on home, group, event, profile, stream and explore.
- Reading 6: a uid 0 topic in a group the walk member belongs to answers 200 and shows no author name.
- Reading 7: after deleting `localnodes.install_complete` and restarting, one skip line, no second application, and the read-back is unchanged.

## Task Commits

1. **Task 1: readings 1 to 7** - `bb98e4a49` (docs)
2. **Task 2: verdict, teardown, runner** - `736d6c288` (docs)
3. **Notes pass on the permission cause and what was not read** - `e8d5f3c7f` (docs)

## Files Created/Modified

- `.planning/workstreams/v5/phases/60-meetup-site-set-up/60-PROBE.md` - verdict, readings 1 to 7, the email table, the block id list, the runner tag

## Decisions Made

- Verdict is CONFIRMED by the plan's own checks. Research A8 and F8 are partly contradicted (`member_added_by_event_organiser` is on the form, `create_like_node_or_post_10302` is not a template here, no role holds the module permissions). No plan from 02 to 09 hard-codes those ids or grants, and plan 05 already says the probe's table wins, so the verdict is not DISPROVED. This is the reading to check if the reader thinks otherwise.

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 1 - Bug in my own reading] First welcome-backstop attempt used a group the walk member is not in**
- **Found during:** Task 1, reading 6
- **Issue:** the topic was put in group 1; the member got 403, which is the right answer for group-only content and says nothing about the backstop.
- **Fix:** deleted the topic, repeated in group 6 (the member's group); both attempts are written in the probe file.
- **Files modified:** none beyond 60-PROBE.md
- **Commit:** `bb98e4a49`

**Total deviations:** 1 auto-fixed. **Impact:** none on the verdict.

## Issues Encountered

- Playwright ran and passed on site B's walk (exit 0, 1 test), which contradicts plan 01's note that it was not installed. The cause was not looked into.
- Site B's stopped containers and volumes hold the recipe-only state (the probe applied the recipe by hand there); they are not a clean baseline for any later read.
- Both probe sites' stopped containers and volumes were kept, as `tests/walk/site.sh stop` does. Only their own four networks were removed.
- Not read, listed in 60-PROBE.md: the fifth `config/modify` file of `social_content_report`, the enroll dialog page, and the stock check site's module list.

## User Setup Required

None.

## Next Phase Readiness

- Plans 02 to 09 may start; the precondition `grep -qx 'PROBE: CONFIRMED'` holds.
- Plan 05 takes its daily ids from the Reading 3 table, and its permission list from Reading 1.
- Plan 04's guard takes its allow-list from `## Placed block plugin ids`.
- The DDEV runner `ln-meetup-setup` is up and counts as one of the lane's two sites.

## Known Stubs

None.

## Threat Flags

None. No sign-in link, key or `.env` was printed; `docker logs` was read with `grep -c` only.

## Self-Check: PASSED

- `60-PROBE.md` exists, line 3 is the verdict, one `PROBE: ` line, both site lines, readings 1 to 7 and the block id heading
- Commits `bb98e4a49`, `736d6c288` and `e8d5f3c7f` are on HEAD
- No container labelled `p60-probe-a` or `p60-probe-b` is running and their four networks are gone
- `git status --porcelain .ddev` shows nothing tracked changed

---
*Phase: 60-meetup-site-set-up*
*Completed: 2026-11-29*
