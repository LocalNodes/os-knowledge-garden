---
phase: 60-meetup-site-set-up
plan: 01
subsystem: infra
tags: [drupal-recipes, drush, docker-entrypoint, install-resume]

requires: []
provides:
  - recipes/localnodes_base and recipes/localnodes_meetup (recipe files in the image at /var/www/html/recipes)
  - apply_recipe helper in docker/entrypoint.sh, called once after the platform enable on a fresh install or resume
  - install-resume test section 15
  - a running probe site built from the tracer commit, for plan 10
affects: [60-02, 60-03, 60-04, 60-05, 60-06, 60-07, 60-08, 60-09, 60-10]

actuals:
  tokens: 3800
  tasks: 1
  commits: 1
plan_head_before: 7ed4eafb36010653f852f8b60f26c36a3e627863
plan_head_after: 92b0f696064482cabacf25dc0c1589e28a459cb8

tech-stack:
  added: []
  patterns:
    - "Recipe modules are enabled with an ordinary drush en, read back, and only then drush recipe applies the config actions"
    - "Step marker written after drush recipe succeeds, so a restart in the middle repeats the whole step"

key-files:
  created:
    - recipes/localnodes_base/recipe.yml
    - recipes/localnodes_meetup/recipe.yml
  modified:
    - docker/Dockerfile
    - docker/entrypoint.sh
    - scripts/ops/tests/install-resume.test.sh

key-decisions:
  - "Stops inside apply_recipe keep the reason platform_enable_failed (the sign-up app's list of reasons is closed); the call sits before FAIL_REASON=install_failed"
  - "The helper enables the recipe's modules itself, because a recipe's own module install skips a module's config entities and optional config (the report terms are the proof)"

requirements-completed: [SETUP-01]

coverage:
  - id: D1
    description: "A site built from the image has the four stock modules on, the report terms Abuse, Other and Spam, and the daily email key set, through the helper"
    requirement: SETUP-01
    verification:
      - kind: integration
        ref: "docker exec on p60-probe-a: mods=4 terms=Abuse,Other,Spam daily=daily step=set"
        status: pass
    human_judgment: false
  - id: D2
    description: "The stub test pins the order, the resume skip, the failure reason, the read-back failure, the bad list and the redeploy branch"
    requirement: SETUP-01
    verification:
      - kind: unit
        ref: "scripts/ops/tests/install-resume.test.sh (section 15): passed 303, failed 0"
        status: pass
    human_judgment: false

duration: 12min
completed: 2026-11-29
status: complete
---

# Phase 60 Plan 01: Tracer, one fresh install applies the meetup recipe through the helper Summary

**A fresh install enables the meetup recipe's four stock modules the normal way, reads them back, applies the recipe's config actions with drush recipe, and marks the step last; a site built from the image reads back mods=4, the three report terms and the daily email key.**

Phase base: 7ed4eafb36010653f852f8b60f26c36a3e627863
Tracer commit: 92b0f696064482cabacf25dc0c1589e28a459cb8
Probe site: p60-probe-a on 127.0.0.1:38160

## Performance

- **Duration:** about 12 min of work (the site install itself took 145 s)
- **Tasks:** 1 (tracer)
- **Files modified:** 5 (2 new, 3 changed)

## Accomplishments

- Two recipe files: the base recipe installs `localnodes_platform` only (no `config:` key); the meetup recipe requires base, names the four stock modules in order, and sets one dotted key, `template_frequencies.create_comment_reply: daily`.
- `COPY recipes/ /var/www/html/recipes/` in the runtime stage, directly after the custom modules line.
- `apply_recipe NAME` in `docker/entrypoint.sh`, with `RECIPES_DIR` (default `/var/www/html/recipes`, override `LOCALNODES_RECIPES_DIR`), called plainly after `$DRUSH en localnodes_platform -y` and before `FAIL_REASON=install_failed`. The redeploy branch has no call; no configuration line was added to the entrypoint.
- Test section 15 (14 checks) with a `recipe)` stub case and two `php:eval` stub cases; the whole file ends `passed 303, failed 0`.
- Real-site proof on `p60-probe-a`: `mods=4 terms=Abuse,Other,Spam daily=daily step=set`. The container log shows `Applying recipe localnodes_meetup...`, `Installed configuration for LocalNodes meetup recipe.`, `Applied LocalNodes meetup recipe.` before `=== FRESH INSTALL COMPLETE ===`.

## Task Commits

1. **Task 1: One fresh install applies the meetup recipe through the helper, end to end** - `92b0f696064482cabacf25dc0c1589e28a459cb8` (feat)

**Plan metadata:** the docs(60-01) commit that follows this file.

## Files Created/Modified

- `recipes/localnodes_base/recipe.yml` - base recipe, platform only
- `recipes/localnodes_meetup/recipe.yml` - meetup recipe: base, four stock modules, one daily email key
- `docker/Dockerfile` - one COPY line for recipes/
- `docker/entrypoint.sh` - `RECIPES_DIR`, two PHP read strings, `apply_recipe`, one call line
- `scripts/ops/tests/install-resume.test.sh` - recipes dir on every `env -i` run, stub cases, section 15

## Decisions Made

- The call sits between the platform enable and the line that resets `FAIL_REASON`, so a failed enable, read-back or `drush recipe` reports `platform_enable_failed`.
- Section 15 sits before the final "writes no configuration" check of section 14, as the plan says, so it ends up between the last two checks of section 14. Its own last check repeats the no-configuration test for `config:set`, `config:import`, `cim` and `deploy` calls.

## Deviations from Plan

### Existing install-resume counts that changed (named as the plan asks)

**1. [Rule 1 - Bug in a count the new lines change] "count failure: nothing marked" (section 4b)**
- **Found during:** Task 1, test run
- **Issue:** that check counted every state file. A resume now reaches the recipe step first, so the step marker `localnodes.install_step.recipe_localnodes_meetup` exists before the node count fails.
- **Fix:** the count now ignores state files that start with `localnodes.install_step.recipe_`; the check still proves nothing else was marked. Its name says so.
- **Files modified:** scripts/ops/tests/install-resume.test.sh
- **Committed in:** 92b0f69

**2. [Rule 1 - Bug in a count the new lines change] `guard_reads` (flip guard checks, section 5)**
- **Found during:** Task 1, test run
- **Issue:** `guard_reads` counts `php:eval` lines that mention `moduleExists`; the helper's read-back does too, so "fresh install: no guard read" read 1.
- **Fix:** `guard_reads` leaves out lines with `RECIPE_MODULES`; it still counts only the provider guard's reads.
- **Files modified:** scripts/ops/tests/install-resume.test.sh
- **Committed in:** 92b0f69

---

**Total deviations:** 2 auto-fixed (both counts the new lines change)
**Impact on plan:** none on behavior; no existing check was loosened beyond leaving out the new step's own lines.

## Issues Encountered

- `tests/walk/local.sh` finished with exit 1 because Playwright is not installed on this machine (`npx` refused to download `playwright@1.65.1` without a yes flag). Nothing was installed. The walk's pages verdict is not this task's check; the install, seed and read-back above ran, and the site was left running (`WALK_KEEP_UP=1`).
- The seed step of the walk ran on the probe site after the read-back, as it does for any walk. Plan 10 should know this site carries the walk's seeds.

## User Setup Required

None - no external service configuration required.

## Next Phase Readiness

- Plan 10 can start from this file: the phase base, the tracer commit and the running site `p60-probe-a` on `127.0.0.1:38160` are named above. The site's containers are `p60-probe-a-*` (compose project `p60-probe-a`), image `localnodes-walk:92b0f69`.
- Plans 02 to 09 wait for plan 10's verdict line.
- Not yet checked: that a redeploy of an existing site moved to this image leaves it unchanged (the redeploy branch has no recipe call, pinned by check 15g on the stub only). The existing-site leg belongs to the cut's walk.

## Known Stubs

None.

## Threat Flags

None - the helper adds no endpoint, auth path or file access beyond reading a recipe file from a fixed image folder.

## Self-Check: PASSED

- recipes/localnodes_base/recipe.yml, recipes/localnodes_meetup/recipe.yml: found, tracked by git
- Commit 92b0f69 is on HEAD
- `bash scripts/ops/tests/install-resume.test.sh`: passed 303, failed 0
- Site read-back line matches on p60-probe-a: `mods=4 terms=Abuse,Other,Spam daily=daily step=set`
- Acceptance greps: helper 1, call 1, platform enable 1, redeploy branch 0, COPY 1, modules 4, base platform 1, stub case 1, config:set 0

---
*Phase: 60-meetup-site-set-up*
*Completed: 2026-11-29*
