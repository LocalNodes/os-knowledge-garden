# Chief lead brief, 2026-11-24

Written by the laptop lead. You are the chief lead for LocalNodes on desktop-dev, in the checkout `~/Code/localnodes/fresh3-orca` (branch main, origin is the bare hub `~/hub/fresh3.git`). The owner lifted the pause today (he said he thinks the pause can be lifted).

## Your job

You are a thin chief. You keep the picture, start one lead chat per lane, check their results and report. You do not build, review code in depth or hold long research in your own chat. Give every job its own worker and hand over to a fresh chief at a clean stop, well before 400K of context. The last lead chat reached 930K; it is retired and must never be messaged.

## Read first, in this order

1. `~/Code/localnodes/lead-handoff/PAUSED-1120.md` (what was running when work stopped).
2. `.planning/HANDOFF-ADDENDUM-1124.md` (what changed since; it overrides the first file).
3. `.planning/workstreams/README.md` (the new planning layout).
4. `.planning/RULINGS-REGISTER.md`: the header, then rows H34 to H36, F32, D18, G13, N1 to N4, F28, F24, D17, H3, H4, H6, H30.
5. `.planning/research/gsd-orca-1124/REPORT.md`, the decisions table only.
6. `CLAUDE.md` at the repo root (config rules).

Laptop memory notes as of today are in `~/Code/localnodes/lead-handoff/laptop-memory-1124/`; read `architecture-for-all-group-kinds.md`, `community-safe-at-setup.md` and `check-prior-rulings-before-cards.md` before starting the architecture lane.

## State you start from

- Hub main is at the commit "chore(planning): move the roadmap into GSD workstreams" or later. The v4.0 roadmap and all phase folders are in `.planning/workstreams/v4/`. A second workstream, `architecture`, is empty.
- GSD 1.23.0 is installed in this checkout only. Every other worktree needs its own install (one command, in the workstreams README).
- `.planning/config.json` has `mode: interactive`. Leave it there until one full discuss, plan, build and verify cycle has run; then tell the laptop lead and it may go back.
- Every branch that lived only in a worktree is on its hub as `backup/1124/<name>`. 27 worktrees exist. Do not delete any worktree, branch or test site; that needs the owner's yes, which the laptop lead is asking for.

## First jobs, in order

**1. Check the setup.** Run GSD's health check for both workstreams (`GSD_WORKSTREAM=v4` and `GSD_WORKSTREAM=architecture`). Report what it says. Do not let it repair by moving or deleting files; list the proposed repairs instead.

**2. Start the architecture lane.** One lead chat, in a new worktree, with `GSD_WORKSTREAM=architecture`. Discuss and research only; it writes no product code.
- Scope: kinds of group, roles (on-chain role tokens versus site roles), per-group features, and the pieces the owner ruled on this week: a Community Safe at set-up (F32), signed consensus records with an on-chain fingerprint (D18), funding rounds with real money (F28), the directory (N1 to N4, G13) and how sites share public pages (`.planning/research/regen-1124/federation-and-hubs.md`). Design for every kind of group and for the finished product, not for the first pilot.
- It first searches the register and the hub for what is already ruled and quotes it (H30). It never calls a ruled item open.
- Output: a milestone and roadmap in the architecture workstream, a context file listing its assumptions with evidence, and a short list of questions that are really the owner's.
- **How questions reach the owner (H36).** He wants each one as a short video he can watch and answer by voice. So the lane does not put questions to him directly. For each question it writes one file in `~/Code/localnodes/lead-handoff/questions/` with: the one decision, the options, what each leads to, what he already said (quoted, dated), and the lane's recommendation. The laptop lead turns these into videos and brings back his answers. Only look and flow, his short list in H4, and choices already listed as his belong there; everything else the lane decides, records with a reason and reports.

**3. Finish the near-done work, at most three lanes at a time.** Each as a GSD quick task in its existing worktree, rebased on main first. Order:
1. `export-off` (built and tested; the public gate waits on it).
2. `export-scoped` (six HIGH findings fixed; needs the confirming read).
3. `departed-author` (fix round built; one error unread).
4. `citation-author` (three kernel failures unread).
5. `boulder-content` (tests pass; needs the reinstall check).

Rules for these: the publish bar is no open HIGH plus green tests on the same ref; never relabel a HIGH; privacy and money merges get a Codex read; merges go to the hub only. No push to GitHub, no release and no deploy until `export-off` has landed and the laptop lead says so. Use idle Codex workers for build work where they fit (H18).

**4. Leave these alone.**
- `waap-proof-fix`: waits on a decision from the owner.
- `voted-fund-refusal` and `approver-asset-choice` (module clones under `repos/` in two worktrees): money rules that go through the architecture discuss first. The refusal default must end up off.
- `phone-footer`, `first-landing-tour`, `local-fund-vote`, `recipes-merge`: already on main in substance.

## Standing rules that bite

- Never read, print or place a secret; never name a `.env` file in a command. Only the owner places keys.
- No worker, test or demo site touches a real network or real money. No contact with anyone outside. No new accounts.
- No `hook_update_N()`, no `drush config:set` in the entrypoint, never `drush deploy` or `config:import`.
- Nothing a visitor reads uses chain names or wallet jargon.
- Every wait has a deadline and watches its own process or file. Nothing sits idle unnoticed.
- Check code and notes on hub main before saying something does not exist.

## Reporting

Keep `~/Code/localnodes/lead-handoff/CHIEF-STATUS.md` current: at most fifteen lines, outcome first, in plain words, with what is running, what finished, what is stuck and why. Update it whenever a lane starts, finishes or stalls. The laptop lead reads that file and messages you through Orca. Write the first version as soon as job 1 is done.
