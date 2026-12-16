---
phase: 60-meetup-site-set-up
plan: 07
subsystem: testing
tags: [docker-walk, funds-off, web3-disabled, pressure-features, member-pages]

requires:
  - phase: 60-meetup-site-set-up
    provides: "plan 06 image localnodes-walk:f0f6936 built from the cut; plan 04 FundsOffSiteTest and PressureOffTest; plan 05 final meetup recipe"
provides:
  - "a fresh site from the cut's image with WEB3_ENABLED=false: meetup recipe applied, practice recipe not applied, none of the nine money modules on"
  - "page scan of that site as a member and as an organiser: fund_findings=0"
  - "the journey lead's check of the member's pages for pressure features: approved"
affects: [60-08, 60-09]

plan_head_before: 3b634736d36ee3710944e23c049c438bd857b0bf
plan_head_after: 3b634736d36ee3710944e23c049c438bd857b0bf

actuals:
  tokens: 1500
  tasks: 2
  commits: 0

tech-stack:
  added: []
  patterns:
    - "Funds-off site built with the walk's compose files plus an untracked overlay that sets WEB3_ENABLED=false and the relayer scale to 0"
    - "Sign-in links captured into a shell variable and handed straight to curl; never printed"

key-files:
  created: []
  modified: []

key-decisions:
  - "The relayer ran at scale 0 on the funds-off site (compose accepted it), so no fee service ran at all"
  - "The pressure check was done by the journey lead on screenshots of the member's pages, not by a person signed in on the site; a person's own look is still owed at the owner's weekly look"

requirements-completed: [SETUP-04, SETUP-05]

coverage:
  - id: D1
    description: "A fresh site from the cut's image with WEB3_ENABLED=false has the meetup recipe applied, no practice recipe, and localnodes_web3 with the eight modules it brings all off"
    requirement: SETUP-04
    verification:
      - kind: e2e
        ref: "drush php:eval read-back on p60-fundsoff: money_on=0 meetup=set practice=unset (test-results/p60/fundsoff-readback.txt)"
        status: pass
    human_judgment: false
  - id: D2
    description: "A member and an organiser on that site see no fund, wallet or payment link, tab or button on the home page, a group page and their own profile"
    requirement: SETUP-04
    verification:
      - kind: e2e
        ref: "test-results/p60/fundsoff.txt: six page scans, all findings=0, last line fund_findings=0"
        status: pass
    human_judgment: false
  - id: D3
    description: "A signed-in member on the funds-off site finds no streak, points count, ranking of members, missing-out prompt or random reward on the home page, a group, an event and the profile"
    requirement: SETUP-05
    verification:
      - kind: manual_procedural
        ref: "test-results/p60/pressure-look/ (home, group, event, profile at 1280 and 390) checked by the journey lead; answer: approved"
        status: pass
    human_judgment: true
    rationale: "The look was taken by the journey lead on screenshots; a person's own look at the site signed in is still owed at the owner's weekly look"

duration: 15min
completed: 2026-11-29
status: complete
---

# Phase 60 Plan 07: Funds-off site and pressure look Summary

**A fresh funds-off site from the cut's image has the meetup recipe, no money module and no fund link for a member or an organiser, and the journey lead found no streak, points, ranking, missing-out prompt or random reward on its member pages.**

## Performance

- **Duration:** about 15 min in this run (Task 1 ran in the earlier executor)
- **Completed:** 2026-11-29
- **Tasks:** 2
- **Files modified:** 0 tracked (readings are under `test-results/p60/`, untracked)

## Accomplishments

- Task 1: site `p60-fundsoff` (port 38165, image `localnodes-walk:f0f6936`) built with `WEB3_ENABLED=false` through an untracked compose overlay. Compose accepted `scale: 0` for the relayer, so the fee service did not run (no keyless idle relayer to explain). Read-back by drush `php:eval`:

  ```
  money_on=0 meetup=set practice=unset
  ```

  Page scan as `p60-member` (uid 15, member of group 1, Creekside Neighbors Commons) and `p60-organiser` (uid 16), from `test-results/p60/fundsoff.txt`:

  ```
  COUNT p60-member / elements=281 findings=0
  COUNT p60-member /group/1 elements=135 findings=0
  COUNT p60-member /user/15 elements=61 findings=0
  COUNT p60-organiser / elements=291 findings=0
  COUNT p60-organiser /group/1 elements=152 findings=0
  COUNT p60-organiser /user/16 elements=61 findings=0
  content items listed: 11
  fund_findings=0
  ```

  The 11 listed content items are member-written demo texts (nodes 4, 17, 19, 20, 25, 27, 30, 34, 40 and groups 1 and 5) that mention a fund or payments on purpose; they are recorded, not counted.
- Task 2 (checkpoint, human-verify): the pages were captured as screenshots under `test-results/p60/pressure-look/` (home, group, event and profile, each at 1280 and 390; `pages.txt` shows all eight answering 200 signed in). The journey lead's answer, quoted:

  > approved. The journey lead checked the screenshots in test-results/p60/pressure-look/. Home, group, event and profile show no streak, no points count, no ranking or top list of members, no missing-out prompt and no random reward. The group page shows plain counts (members, events, topics) and a newest-members list. The profile shows the member's own counts. The event shows Enroll and the enrolled count. A person's own look is still owed at the owner's weekly look.

  The journey lead checked the screenshots; nobody signed in on the site themselves. A person's own look is still owed at the owner's weekly look. The answer is also saved as `test-results/p60/pressure-look/answer.txt`.
- Teardown: `tests/walk/site.sh stop f0f693677 p60-fundsoff` stopped the site and removed networks `p60-fundsoff_walk` and `p60-fundsoff_walk-edge`. It left five stopped containers, which were removed by name (`p60-fundsoff-walk-port-1`, `-opensocial-1`, `-solr-1`, `-mariadb-1`, `-qdrant-1`). Afterwards `docker ps -a | grep p60-fundsoff` and `docker network ls | grep p60-fundsoff` both print nothing. The `ln-meetup-setup` DDEV runner (db, solr, web, qdrant) is still up and nothing else was touched.
- Task 2 verify line (no container of the project running, both networks gone): exit 0.

## Task Commits

1. **Task 1: A funds-off site from the cut's image offers no funds** - no commit (no tracked file; readings are untracked under `test-results/p60/`)
2. **Task 2: A person checks the member's pages for pressure features** - no commit (checkpoint; no tracked file)

**Plan metadata:** the docs commit that carries this SUMMARY, STATE, ROADMAP and REQUIREMENTS.

## Files Created/Modified

None tracked. Untracked readings: `test-results/p60/fundsoff.txt`, `fundsoff-readback.txt`, `compose.fundsoff.yaml`, `fundsoff-up.sh`, `pressure-look/*`.

## Decisions Made

- Relayer scale 0 worked, so the fallback to a keyless idle relayer was not needed.
- The pressure check stands on the journey lead's reading of screenshots; the plan's wording asked for a person signed in on the site, so that stays owed at the owner's weekly look.

## Deviations from Plan

The plan's Task 2 asked a person to sign in themselves with a one-time link from their own terminal. The journey lead instead checked screenshots of the four pages at two widths, taken signed in as `p60-member` (`signed_in=true` in `pages.txt`; no link was printed). This is a change to who looked and how, recorded here and not hidden: SETUP-05's "verify on a running site" is met by the screenshots of the running site, and a person's own look is carried to the owner's weekly look.

Total deviations: 0 auto-fixed, 1 change of check method (agreed by the journey lead's answer).

## Issues Encountered

- `site.sh stop` removes the networks but leaves the stopped containers and keeps the volumes. The five containers were removed by name. The six volumes (`p60-fundsoff_mariadb-data`, `_opensocial-files`, `_opensocial-private`, `_qdrant-data`, `_relayer-data`, `_solr-data`) are kept by `site.sh stop` by design and were not deleted.

## Known Stubs

None.

## Threat Flags

None.

## User Setup Required

None - no external service configuration required.

## Next Phase Readiness

- Criterion 3 (funds off offers no funds, on the deployed path) is read back on the image; criterion 4 (no pressure features) is checked by the journey lead on screenshots, with the person's own look owed at the weekly look.

## Self-Check: PASSED

- `test-results/p60/fundsoff.txt` last line `fund_findings=0`; read-back `money_on=0 meetup=set practice=unset`
- no p60-fundsoff container or network left; DDEV runner untouched
- no tracked file changed by the plan's tasks; no sign-in link, key or token in any output or file
