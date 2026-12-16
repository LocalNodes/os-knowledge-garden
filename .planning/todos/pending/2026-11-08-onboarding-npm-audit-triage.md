---
created: 2026-11-08
title: Onboarding repo hygiene: npm audit critical/high triage, stale skill test count, typecheck script
area: onboarding
resolves_phase: 23
files:
  - ../localnodes-onboarding/package.json
  - ../localnodes-onboarding/package-lock.json
  - ../localnodes-onboarding/.claude/skills/run-localnodes-onboarding/SKILL.md
---

## Problem

The orchestrator's read-only check of localnodes-onboarding main (be22ff3) on 2026-11-08 (`23-ORCH-NOTE-1108.md`) found:
- `npm audit` reports 60 issues: 7 critical, 28 high, 20 moderate and 5 low. `glob@10.5.0` is deprecated.
- `.claude/skills/run-localnodes-onboarding/SKILL.md` still says "111 passed (10 files)". The suite is far larger now: 678 tests in 24 files on `lane/phase-23` after 23-25.
- There is no typecheck or lint script.

## Solution (orchestrator ruling, 2026-11-08)

Done by the Phase 23 pane inside its normal flow, on the onboarding branch `lane/phase-23`:
1. Run `npm audit fix` without `--force`, re-run the full vitest suite and `npm run build`, and commit `package-lock.json` only if both pass. Record what was fixed and what stays (and why) in the commit message.
2. Update the skill's test count to the current run.
3. Add a `typecheck` script (`nuxi typecheck`) if it needs no new dependency and runs cheaply. If it needs `vue-tsc` as a new dependency, or reports a large backlog, record that here instead of forcing it.

## Done (2026-11-08, Phase 23 pane, onboarding branch `lane/phase-23`)

1. `npm audit fix --ignore-scripts`, run without `--force`, cut the advisories from 60 (7 critical, 28 high, 20 moderate, 5 low) to 21 (2 critical, 3 high, 8 moderate, 8 low). Only the lockfile changed; package.json did not. On the new lock, vitest passes 734 of 734 in 25 files, and `npm run build` passes with the landing-claims check. Commit a83effa.
   - Left on purpose, because each fix is a semver-major change:
     - vitest/tinypool (critical, dev-only): the fix is vitest 5.
     - @nuxt/content and zod (high): npm proposes a different @nuxt/content major line.
     - @nuxt/ui (high): the in-range fix did not apply.
   - These need a deliberate upgrade plan. That is a new todo for after Phase 23, not done here.
2. The skill's test count now reads "734 passed (25 files)". Commit 6ac33cb.
3. The typecheck script was not added. `nuxi typecheck` needs `vue-tsc` (and `typescript`) as new devDependencies, which are not installed, and the onboarding plans forbid new dependencies without a ruling. To do it: `npm i -D vue-tsc typescript`, then add `"typecheck": "nuxi typecheck"`, then measure the error backlog first. The orchestrator decides.
