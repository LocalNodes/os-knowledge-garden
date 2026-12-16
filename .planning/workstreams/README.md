# Workstreams

Since 2026-11-24 the planning folder is split into GSD workstreams, so that parallel lanes each keep their own roadmap, state and phase folders.

| Workstream | What it holds |
|---|---|
| `v4` | The v4.0 roadmap, requirements, state and every phase folder that used to sit at `.planning/phases/` |
| `architecture` | Discuss and research on group kinds, roles and per-group features, for every kind of group. No build work |

Shared by all workstreams, still at the root of `.planning/`: `PROJECT.md`, `config.json`, `RULINGS-REGISTER.md`, `milestones/`, `research/`, `todos/`, `cards/`, `gtm/`, `brand/`, `wiki/`, `quick/`.

## Using it

- Pick a workstream per chat with `GSD_WORKSTREAM=<name>` in the environment, or `--ws <name>` on a GSD command. `.planning/active-workstream` is local to a checkout and is not committed.
- `.claude/` is not committed either, so each checkout and each worktree needs its own install of GSD 1.23.0:
  `node ~/Code/localnodes/gsd-core-1.23.0/package/bin/install.js --local --claude --relative-includes`
  It adds its hooks to that checkout's `.claude/settings.local.json`; keep a copy of that file first if it holds settings of its own.
- A new workstream: `node .claude/gsd-core/bin/gsd-tools.cjs workstream create <name>`.
- Old paths were rewritten in the same commit: `.planning/phases/...` became `.planning/workstreams/v4/phases/...`, and the same for the roadmap, state and requirements files. A branch cut before the move that adds files under the old paths must move them when it merges.
