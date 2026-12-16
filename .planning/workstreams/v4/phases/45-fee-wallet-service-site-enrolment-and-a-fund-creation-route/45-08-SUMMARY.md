---
phase: 45-fee-wallet-service-site-enrolment-and-a-fund-creation-route
plan: "08"
subsystem: gas-sponsor-relayer
tags: [relayer, safe-exec, fund-creation, D-24, tdd]
requires: []
provides:
  - "boundSite(policy, db) and createdFunds(db, siteUuid) in repos/gas-sponsor-relayer/src/creations.js"
  - "POST /send/safe-exec counts the site's confirmed created funds as registered and in its allow-list (D-24)"
affects: [45-03 (extends boundSite with the stored binding), 45-06 (appends MUTATIONS.md rows for M198-M203), 45-07 rehearsal, phase 41]
tech-stack:
  added: []
  patterns: ["read-only created-fund term inside one route; isRegistered and listGroups untouched"]
key-files:
  created:
    - repos/gas-sponsor-relayer/test/unit/created-fund.test.js
  modified:
    - repos/gas-sponsor-relayer/src/creations.js
    - repos/gas-sponsor-relayer/src/sends/safeExec.js
    - repos/gas-sponsor-relayer/src/server.js
    - repos/gas-sponsor-relayer/scripts/mutate.mjs
key-decisions:
  - "D-24 implemented as plan said: created funds join only safe-exec's registration check and allow-list"
requirements-completed: [P45-SC8]
status: complete
duration: ~15 min
completed: 2026-11-24
commits: 3
plan_head_before: 601e78e28ceb8565f67b71a746fefa1b0d4b21c0
plan_head_after: 43f82e6604c24706fdd6551d564e377ed52fd774
actuals:
  tokens: 3900
  tasks: 2
  commits: 3
---

# Phase 45 Plan 08: Created fund counts for sponsored sends (D-24) Summary

A Safe the relayer created for its own site now passes `POST /send/safe-exec` registration and the allow-list as soon as its own creation receipt succeeded, with no space and no `POST /groups`.

## What was built

- `src/creations.js`: `boundSite(policy, db)` (the operator's non-empty `policy.siteUuid`, else `null`; `db` unused until plan 45-03 adds the stored binding) and `createdFunds(db, siteUuid)` (stored-pending slots of the site whose `slotState` is `confirmed`, mapped to `{ chainId, safe: predictedAddress }`).
- `src/sends/safeExec.js`: `safeExec({ ..., policy })` computes `createdFunds(db, boundSite(policy, db))`; refuses `safe_not_registered` only if the Safe is neither registered nor a created fund at the same chain and address (compared without case); allow-list is `build(networks, [...db.listGroups(), ...funds])`.
- `src/server.js`: `sendSafeExec` passes `policy` (one line).
- Fee wallet pays every send (F1); no route, field or answer lets a member pay.

## Commits (repos/gas-sponsor-relayer, branch p45-fee-wallet-routes)

- f9472d8 test(45-08): a created fund sends once its creation is confirmed (D-24, red)
- 37d6bc3 feat(45-08): a fund the relayer created is registered for sponsored sends once confirmed (D-24)
- 43f82e6 test(45-08): what never counts as a created fund; mutations M198-M203 (D-24)

The commits that make D-24 green for phase 41: 37d6bc3 (code) with 43f82e6 (guards and mutants).

## TDD Gate Compliance

- RED: f9472d8 (three tests; at that commit all three failed with 403 `safe_not_registered`, the stated reason).
- GREEN: 37d6bc3 (suite 399 pass, 0 fail).
- Task 2 tests (43f82e6) guard the rule and pass at once by design; each is tied to a caught mutant or a hand mutation (below).
- The RED/GREEN pair lives in the relayer clone, not the fresh3 branch (lead clarification), so a fresh3-only gate finding no RED commit is not a gate trip.

## Verification

- `npm test` at the end: `# tests 404`, `# pass 404`, `# fail 0`; 8 lines `ok N - created-fund D-24: ...`.
- Mutation loop (`node scripts/mutate.mjs --only M198..M203`): all six `caught` (M198 5 tests, M199 2, M200 1, M201 1, M202 1, M203 5). Working tree clean after.
- Hand mutations (restored with `git checkout -- <file>`): a not_sent slot counted as created (list not_sent, no state check) failed tests 1, 2, 3, 5, 6, 7 including the not_sent test; `isRegistered` returning true failed the `/send/ens` and GET /status test (8) and others.
- Acceptance greps: `createdFunds(db, boundSite(policy, db))` count 1; diff over registration.js, allowlist.js, ens.js, watcher.js, reclaim.js, reality.js, groups.js, db.js is empty; server.js diff removes exactly 1 line and no route line; test file names none of getCreation, updateCreation, insertCreationAttempt, countedCreationAttempts, quotaVerdict.
- GET /status assertion is on `groups` only (no entry for the created fund), as plan 45-11 will add a separate `createdFunds` key.

## Deviations from Plan

None to the plan's decisions. Process notes:
- The RED test was committed alone before the implementation (lane rule 7), so Task 1 is two commits.
- The relayer clone has no git identity configured; commits used `GIT_AUTHOR_*` and `GIT_COMMITTER_*` environment variables with the same name and email as the fresh3 worktree. No git config was changed.
- Machine rule: two test runs started at a 1-minute load of 12.45 and one set of hand-mutation runs at 18.84 (above the 12 limit) before I rechecked; later runs waited for the load to fall under 12. No test result was affected (all green).

## Known Stubs

None.

## Threat Flags

None. T-45-11 and T-45-12 mitigated as planned (tests plus M198-M203; no change to the other route files).

## Not verified

- plan 45-07's rehearsal (a real sponsored send from an approver-only created fund) is not run here; tests use the stubbed chain.
- `test/MUTATIONS.md` rows for M198-M203 are left to plan 45-06.
- `.planning/.../45-CONTEXT.md` shows as modified in fresh3 from another agent; not touched or committed here.

## Self-Check: PASSED

Commits f9472d8, 37d6bc3, 43f82e6 are on branch p45-fee-wallet-routes in repos/gas-sponsor-relayer; files listed above exist.
