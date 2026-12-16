---
phase: 21-real-safe-reads-balances
plan: 31
subsystem: release
status: complete
tags: [release, drupal.org, push-and-pr, D-10, D-11, D-20c, CHAIN-01, CHAIN-04]
requires: ["21-29", "21-30", "21-03", "21-32"]
provides:
  - "21-RELEASE.md: remotes, module state, evidence index, threat-model rows closed, follow-ups, and Tom's decision with the push record"
  - "drupal.org 1.0.x carries Phase 21's module code: safe_smart_accounts 4a3ee3f, group_treasury 3d4fa12 (fast-forward, no tags)"
affects: ["21-47", "21-VERIFICATION", "22.2", "25"]
tech-stack:
  added: []
  patterns:
    - "Read-only fetches into explicit refs (refs/remotes/drupal/1.0.x, refs/remotes/github/main); no remote added; the hub is never a publish target"
key-files:
  created:
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/21-31-SUMMARY.md
  modified:
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/21-RELEASE.md
decisions:
  - "Tom chose push-and-pr (push, no tag, 2026-11-07); the PR waits for 22.2's first slice"
  - "The drupal.org push was run by the orchestrator from the laptop with Tom's key, not by this lane"
  - "D-20 first releases made as 1.0.0-alpha1 (Tom's request, made by the orchestrator); next alpha at the end of each phase that changes the modules; beta after Phase 26, the live nightly and a pilot"
metrics:
  completed: 2026-11-07
  tasks: 3
actuals:
  tasks: 3
  commits: 6
---

# Phase 21 Plan 31: Release decision Summary

Tom chose to push both modules to drupal.org 1.0.x with no tags. Later the same day he asked for alpha releases, and the orchestrator tagged `1.0.0-alpha1` on both. The GitHub PR waits for 22.2's first slice.

## What happened

- **Task 1 (done earlier):** 21-RELEASE.md was written up to § Decision.
  - It has the remotes, the module state, the evidence index and the "Threat-model rows closed" table.
  - Suites at the then-heads: SSA OK, 722 tests (`689c397`). GT OK, 217 tests (`271427e`).
  - The PR branch the plan asked for (`build/21-brick-math-runtime`) was moot. brick/math was already on GitHub main (#54).
- **Task 2 (decision):** Tom chose to push without a tag on 2026-11-07.
  - The orchestrator relayed it. Tom also confirmed it directly to this session.
  - Recorded as `Chosen: push-and-pr` and `PR: after 22.2 first slice`.
- **Task 3 (the push):** the orchestrator ran it from Tom's laptop.
  - It used Tom's drupal.org key (authenticated as `proofoftom`).
  - Fast-forward only. No tags.
  - safe_smart_accounts 1.0.x: `9cb8e81` to `4a3ee3f7b78e993d5d162873be82df450c57e555`.
  - group_treasury 1.0.x: `57f1b62` to `3d4fa12392e4f6bb2d799cd6744c61696ca5db3c`.
- **This lane's record and checks (2026-11-07T22:16Z):**
  - `git ls-remote` on both drupal.org URLs prints the two new heads.
  - `git ls-remote --tags` prints nothing on both. 0 tags.
  - `refs/remotes/drupal/1.0.x` was fetched read-only from the https URLs, with no remote added.
  - packages.drupal.org's `~dev.json` already lists `dev-1.0.x` at both new heads.
  - The pushed heads equal the clones' `21-real-reads` and the hub's.

## What the pushed code adds over the tested heads

- Two docs-only commits per module, after the suite runs.
- safe_smart_accounts: CLAUDE.md, README.md, SERVICE_INTERFACES.md, USERGUIDE.md.
- group_treasury: CLAUDE.md, README.md.
- They close 21-VERIFICATION's "stale module docs" item: the docs no longer describe the deleted services.

## Deviations from Plan

1. **Task 3's push was not run by this lane (ruled).**
   - The orchestrator ran it from the laptop with Tom's key.
   - desktop-dev holds no drupal.org key.
   - This lane only recorded it and re-checked it with `git ls-remote`.
2. **The GitHub part of push-and-pr is deferred (ruled).**
   - The PR comes after 22.2's first slice (22.2-05 is not done yet).
   - The orchestrator reviews and pushes it.
   - The stale branch `build/hub-code-97aadbe` is not used. 21-47 builds a new one.
3. **D-20's first releases are done as `1.0.0-alpha1`, not `1.0.0-beta1`.**
   - At the push itself there were no tags.
   - Later the same day Tom asked for alpha releases. The orchestrator made them: annotated `1.0.0-alpha1` tags at exactly the pushed heads, plus release nodes on drupal.org.
   - SSA tag object `f8a16600f2b9` points at `4a3ee3f`. GT tag object `1b8ddbb97631` points at `3d4fa12`.
   - This lane made no tag. It recorded and re-checked them (21-RELEASE.md § "First releases: 1.0.0-alpha1").
   - Standing ruling: tag the next alpha at the end of each phase that changes these modules. Beta waits for Phase 26, the live nightly and a pilot.
   - group_treasury's own constraint bump is still not made (21-RELEASE.md follow-up 7).
4. **Task 1's first automated check fails, by ruling.** It expects `build/21-brick-math-runtime`, which is moot. This was recorded in Task 1.
5. **No worktree to remove.** The plan's worktree was never made. The scratch worktree for the ruled branch was removed in Task 1.

## Commits (fresh3, by `git log --grep='(21-31)'`)

- `4e00b5c` release record up to Tom's decision.
- `c160dcb` hub main moved after the PR branch was built.
- `23bf272` resume point at Task 2.
- `a7d36a1` suite outputs in gates/; PR timing as its own line.
- `bbff15f` § Decision filled, push recorded, this SUMMARY, ROADMAP 44/47.
- `1865ba9` the 1.0.0-alpha1 tags and release nodes recorded.

## Follow-ups (from 21-RELEASE.md)

- 21-47: move fresh3's lock to the pushed heads and run the suites on the 13.1 lock.
- The GitHub PR after 22.2-05, rebuilt from the then-current hub main.
- group_treasury's constraint bump, only on Tom's word. The next alpha at the end of the next phase that changes the modules.
- The module hubs' `1.0.x` refs: the orchestrator's housekeeping.

## Self-Check: PASSED

- `^Chosen: push-and-pr` is in 21-RELEASE.md; 21-31 Task 3's automated check passes.
- No `git push` to the hub or the origin is written in 21-RELEASE.md.
- Both drupal.org heads re-checked with `git ls-remote`.
