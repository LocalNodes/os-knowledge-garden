# GSD 1.23.0 rehearsal on a throwaway copy, 2026-11-24

Run by the laptop lead on desktop-dev, in a fresh clone of hub main (`55f45b29`) with pushing disabled. The clone and the downloaded package were deleted afterwards. The desktop's own `~/.claude/settings.json` and the hub's refs were byte-identical before and after.

## What was run

1. `npm pack @opengsd/gsd-core@1.23.0` (download only), then `node bin/install.js --local --claude --relative-includes` inside the clone. Node is at `~/.nvm/versions/node/v24.21.0/bin` and is not on the PATH of a plain ssh command.
2. `node .claude/gsd-core/bin/gsd-tools.cjs workstream create architecture`.
3. `workstream list`, and `progress` with `GSD_WORKSTREAM=<name>`.

## Results

- **Install:** 72 commands, agents and hooks landed in the clone's `.claude/`. All 59 command files that include workflows use project-relative paths (`@.claude/gsd-core/...`), none absolute. Nothing was written outside the clone. The status line was skipped for a local install.
- **`.claude/` is git-ignored in this repo** (`.gitignore` line 40). So every checkout and every Orca worktree needs its own install; it does not travel with a branch. One command per new worktree.
- **The first `workstream create` moved four things** into `.planning/workstreams/safe-group-os-standard-dao/` (the slug of the current milestone): `ROADMAP.md`, `STATE.md`, `REQUIREMENTS.md` and `phases/` (2,378 files). It created `.planning/workstreams/architecture/` with an empty `STATE.md` and `phases/`, and wrote `.planning/active-workstream`.
- **Everything else stayed shared at the root:** `PROJECT.md`, `config.json`, `RULINGS-REGISTER.md`, `milestones/`, `research/`, `todos/`, `cards/`, `gtm/`, `brand/`, `wiki/`, `quick/` and the handoff files.
- **Both workstreams resolve.** `workstream list` shows the old milestone as "executing" with 14 phases and the new one as "Not started".
- **Path references that go stale after the move:** 2 lines in the rulings register, 27 todo files and 4 card files point at `.planning/workstreams/v4/phases/...` or the root roadmap. `CLAUDE.md`, `PROJECT.md` and `GSD-COMMANDS.md` have none.
- **The paused branches do not collide with the move.** None of the 11 branches with unpushed commits changes a file under the moved paths.

## Not tried

- A discuss run with the rulings register as input. It needs the owner in the conversation.
- Two lanes running at once in two worktrees.
- The Codex install (`--codex`).
- `--migrate-name`, to give the old milestone's workstream a shorter name than `safe-group-os-standard-dao`.

## Order of work once the pause is lifted (lead's plan)

1. Commit the 11-23/24 research and the owed register rows to the hub.
2. Install 1.23.0 in the lead checkout; do the workstream move as one commit; fix the stale path references.
3. Start a fresh chief lead from `PAUSED-1120.md` plus `ADDENDUM-1124.md`.
4. Open the architecture workstream with a discuss run on group kinds, roles and per-group features.
