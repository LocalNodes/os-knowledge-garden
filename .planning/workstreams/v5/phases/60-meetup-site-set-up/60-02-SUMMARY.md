---
phase: 60-meetup-site-set-up
plan: 02
subsystem: infra
tags: [drupal-recipes, drush, docker-entrypoint, install-resume, web3-switch, indexing]

requires:
  - phase: 60-meetup-site-set-up
    provides: "plan 01's apply_recipe helper and install-resume section 15; plan 10's PROBE: CONFIRMED"
provides:
  - recipes/localnodes_practice_fund/recipe.yml (installs localnodes_web3, no config actions)
  - the fresh WEB3_ENABLED=true branch applies the practice recipe through apply_recipe
  - organizer-setup and organizer-welcome run with direct indexing off
  - install-resume test section 16 (16a-16h)
affects: [60-03, 60-04, 60-07, 60-09]

actuals:
  tokens: 2788
  tasks: 2
  commits: 2
plan_head_before: a5b792f82e7c39208f2c2735b6aaefc983eb7c1d
plan_head_after: c60a8b40e2bcbfe68e647c6688b0e485909c3a9b

tech-stack:
  added: []
  patterns:
    - "An optional recipe is the named unit for an optional module stack: install list only, applied by the same helper, inside the switch that already exists"
    - "A command that saves content during install gets LOCALNODES_DEFER_INDEXING=1, as the demo load and the seed already do"

key-files:
  created:
    - recipes/localnodes_practice_fund/recipe.yml
  modified:
    - docker/entrypoint.sh
    - scripts/ops/tests/install-resume.test.sh

key-decisions:
  - "A restart after the practice step finished still names localnodes_web3 to drush before the helper skips, so the existing section-11 count of three enables stays true (see Deviations)"
  - "The practice recipe has no recipes: and no config: key; it is optional and stands alone"

requirements-completed: [SETUP-04, SETUP-02]

coverage:
  - id: D1
    description: "With WEB3_ENABLED=true a fresh install enables localnodes_web3 through the helper (enable, read back, drush recipe, step marker, in that order, after the meetup recipe); a failure in the enable or in the recipe reports web3_enable_failed and leaves the step unmarked"
    requirement: SETUP-04
    verification:
      - kind: unit
        ref: "scripts/ops/tests/install-resume.test.sh 16a, 16b, 16c: passed 321, failed 0"
        status: pass
    human_judgment: true
    rationale: "Proved by the stub test only. No real site ran drush recipe on the practice recipe with WEB3_ENABLED=true in this plan; the walk and the first practice provisioning are the real-host proof."
  - id: D2
    description: "Web3 off, unset or false runs no practice step; a redeploy applies no recipe and its enable, warning line and REDEPLOY_W3_EN_FAILED are unchanged"
    requirement: SETUP-04
    verification:
      - kind: unit
        ref: "scripts/ops/tests/install-resume.test.sh 16e, 16f and the unchanged section 11 and 13 checks"
        status: pass
    human_judgment: false
  - id: D3
    description: "organizer-setup and organizer-welcome run with direct indexing off, so an embedding failure while the first group's welcome is saved cannot end them non-zero"
    requirement: SETUP-02
    verification:
      - kind: unit
        ref: "scripts/ops/tests/install-resume.test.sh 16g, 16h (calls record organizer-setup DEFER=1 and organizer-welcome DEFER=1)"
        status: pass
    human_judgment: true
    rationale: "The stub proves the call carries the deferral; that a real embedding failure no longer ends the command is a property of settings.php and search_api, not run here."

duration: 20min
completed: 2026-11-29
status: complete
---

# Phase 60 Plan 02: Practice-fund recipe through apply_recipe Summary

**A fresh install with WEB3_ENABLED=true turns the practice stack on through a one-module localnodes_practice_fund recipe and the plan 01 helper (enable, read back, drush recipe, step marker), and both organiser set-up commands now run with direct indexing off.**

## Performance

- **Duration:** about 20 min
- **Completed:** 2026-11-29T07:33Z (tree state at close: `c60a8b40e`)
- **Tasks:** 2
- **Files modified:** 3 (1 new, 2 changed), 83 insertions, 7 deletions

## Accomplishments
- `recipes/localnodes_practice_fund/recipe.yml`: name, description, type, `install:` with exactly `localnodes_web3`; no `recipes:` and no `config:` key.
- The fresh web3 branch calls `apply_recipe localnodes_practice_fund` between the unchanged `FAIL_REASON=web3_enable_failed` and `FAIL_REASON=install_failed` lines. The helper's ordinary `drush en localnodes_web3 -y` installs the network entities; a stop in the enable, the read-back or `drush recipe` reports `web3_enable_failed` and leaves the practice marker unset.
- The redeploy branch (its enable, its warning line, `REDEPLOY_W3_EN_FAILED`), the web3 check, the ready callback and the provisioning workflows are untouched; a redeploy applies no recipe.
- `LOCALNODES_DEFER_INDEXING=1` now prefixes `localnodes:organizer-setup` and `localnodes:organizer-welcome`, with one plain sentence added to the comment above each.
- Test section 16: 16a order and single runs, 16b enable fails, 16c practice recipe fails (meetup marker kept), 16d resume with both markers (no `drush recipe` line), 16e web3 off / unset / false (no line names the practice recipe), 16f redeploy with web3 on (one enable, no recipe; a failing enable keeps its warning), 16g and 16h the deferred organiser calls. The drush stub's `recipe)` case also fails for the folder named in `FAIL_RECIPE_NAME`.

## Task Commits

1. **Task 1: practice-fund recipe through the helper** - `b27d6bfd3` (feat)
2. **Task 2: organiser calls defer indexing** - `c60a8b40e` (fix)

**Plan metadata:** the docs commit that follows this file.

## Files Created/Modified
- `recipes/localnodes_practice_fund/recipe.yml` - the optional practice-fund recipe
- `docker/entrypoint.sh` - practice recipe call in the fresh web3 branch; deferral on the two organiser calls
- `scripts/ops/tests/install-resume.test.sh` - stub `FAIL_RECIPE_NAME`, section 16 (16a-16h)

## Decisions Made
- The practice recipe stands alone (no `recipes:` key), because it is optional and the base recipe is already applied before it.
- No failure reason was added: the closed list stands, and every stop in the practice step reports `web3_enable_failed`.

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 1 - Bug] An existing section-11 check broke when the helper skipped the enable on a restart**
- **Found during:** Task 1, first run of the suite after the swap
- **Issue:** "practice, the install and its two restarts: localnodes_web3 enabled on each (three)" returned 1, not 3. Once the install has marked `recipe_localnodes_practice_fund`, a restart skips the whole helper, so the old per-start `drush en localnodes_web3 -y` no longer ran. The plan says an existing section-11 or 13 check that fails means the helper changed an existing behaviour, and that the fix goes in the helper, not the check.
- **Fix:** In the fresh web3 branch, before `apply_recipe localnodes_practice_fund`, `if step_done recipe_localnodes_practice_fund; then $DRUSH en localnodes_web3 -y; fi`, with a plain comment. The fix is in the caller, not the helper, because making `apply_recipe` enable on its skip path would break section 15c ("no module enable for it") for the meetup recipe, and the helper is shared. A restart therefore names the module to drush as every start did before; on the first run the helper's enable is the only one (check 11a "enabled once" still holds).
- **Files modified:** `docker/entrypoint.sh`
- **Verification:** the full suite, 321 passed, 0 failed; section 11 and 13 checks are unchanged. A mutation that put the plain enable back in place of the recipe call failed 6 checks, and one that made the redeploy branch call the recipe failed the 16f check and the "practice redeploys" check.
- **Committed in:** `b27d6bfd3`

**Two things for the journey lead to rule on, stated plainly:**
- The first acceptance criterion `grep -c '^    \$DRUSH en localnodes_web3 -y$'` is `0` only because the kept enable sits at six spaces inside the `if`. A plain enable of the module does still exist in the fresh web3 branch, on the path where the practice step is already marked.
- The web3-enable branch of the fresh install therefore changed by more than the plan's single call line (the added `if` and comment). Under the diff-size rule for money-adjacent code this is a bigger diff than planned; it moves no file in the money modules and no key or provisioning code.

---

**Total deviations:** 1 auto-fixed (Rule 1)
**Impact on plan:** keeps an existing behaviour and every existing check unchanged, at the cost of three added lines in the web3 branch.

## Issues Encountered
None beyond the deviation above.

## Money boundary
Held. `git diff --name-only 7ed4eafb36010653f852f8b60f26c36a3e627863..HEAD` over `html/modules/custom/localnodes_platform/modules/localnodes_web3`, `patches`, `composer.json`, `composer.lock` and `docker-compose.yaml` prints nothing, run after both task commits.

## Existing checks whose expected value changed
None. Section 11 and 13 stand as they were. The "fresh: no other command runs with indexing deferred" check (expects 1) runs with no organiser, so the new deferral does not touch it.

## Scope of proof
The proof here is the stub test only (`bash scripts/ops/tests/install-resume.test.sh`: passed 321, failed 0). No real site ran `drush recipe` on the practice recipe with `WEB3_ENABLED=true` in this plan, and no real embedding failure was provoked against the deferred organiser calls. The probe (plan 10) proved the helper path on a site with the meetup recipe's modules; the practice recipe installs one module through the same helper. SETUP-04 and SETUP-02 are both carried by later plans (the default-on check, the walk's existing-site leg), so a shared ID is only marked once every plan declaring it has a summary.

## Known Stubs
None.

## Threat Flags
None. No new network endpoint, auth path or schema change; the practice recipe runs only inside the existing `WEB3_ENABLED=true` branch.

## User Setup Required
None - no external service configuration required.

## Next Phase Readiness
Ready for plan 03 (the welcome seed saves a topic during the organiser commands, which now defer indexing).

## Self-Check: PASSED
- `recipes/localnodes_practice_fund/recipe.yml` exists; commits `b27d6bfd3` and `c60a8b40e` are ancestors of HEAD.
- All eight acceptance greps pass (1, 0, 1, 1, 7 for task 1; 1, 1, 2 for task 2) and the suite's last line is `passed 321, failed 0`.

---
*Phase: 60-meetup-site-set-up*
*Completed: 2026-11-29*
