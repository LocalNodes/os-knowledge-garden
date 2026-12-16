# Addendum to PAUSED-1120.md, written 2026-11-24 by the laptop lead

Read `PAUSED-1120.md` first, then this. This file overrides it where they differ.

## What changed since 11-21

1. **The pause is lifted (owner, 11-24):** he thinks the pause can be lifted. The lift covers hub work: planning, discuss, research, builds and merges on the hubs. Anything public keeps its own gate: no open HIGH plus green tests on the same ref, and the export switch lands before any public slice. Releases and deploys are not restarted by the lift alone.
2. **GSD is back (owner, 11-23):** bring GSD back, but make sure it is used correctly and to its fullest extent, not only picked and chosen from. Register row H34. Job cards without a discuss step are over for feature-sized work. The research is in `.planning/research/gsd-orca-1124/`. Upstream is `@opengsd/gsd-core` 1.23.0.
3. **Design for every kind of group (owner, 11-23).** Group kinds, roles and per-group features must be designed for all kinds of group, not the first pilot, and toward the feature-complete end state. A discuss-and-research pass comes before any card that touches them.
4. **The old lead chat is retired.** It reached 930K of context. Do not message it. Opus and Fable now compact at 400K on this machine (`~/.claude/settings.json` and the lead checkout's `settings.local.json`). Start a fresh lead chat at each clean stop, and give each job its own worker.
5. **Rulings since 11-21** are in the register: H34 to H36, F32, D18, G13, N1 to N4, and F28 amended. The main ones:
   - A Community Safe is created at site set-up, organisers as first owners, handed over to the groups later (F32). This changes step 28 / NEST-01.
   - A consensus decision becomes a public record: members sign their responses, and one fingerprint per closed decision goes on chain (D18).
   - A funding round is a real-money feature (F28).
   - Four directory choices for the regen garden (N1 to N4).
6. **How the owner wants to be asked (11-24, H36):** a short video he can watch on his iPad and answer by voice, for anything waiting on his input. A trial is being made with explainroo in `~/Code/localnodes/explainroo`.
7. **New direction, nothing built:** a "Regen Garden", a LocalNodes site that is a library and directory of the regen networks and reads other sites' public pages. Files in `.planning/research/regen-1124/` (start with its README).

## Rules for checking, learned the hard way on 11-24

- Check code and notes on hub main (`git grep` / `git show main:` in `~/hub/fresh3.git`). Never conclude "not found" from a search cut off by `head`, or without listing `.planning/research/`.
- For a web "not found", try spelling variants and several domains, and use a real browser for pages built by script. Report what was searched, not "nothing exists".
- Before any card, ruling or question to the owner, search the register and the hub for what he already decided, and quote it.

## State of the paused work on 11-24

27 worktrees, all intact. Every branch that was only in a worktree is now on its hub under `backup/1124/<name>`:

- `fresh3.git`: boulder-content, citation-author, departed-author, export-off, export-scoped, first-landing-tour, local-fund-vote, phone-footer, recipes-merge, rulings-register, waap-proof-fix.
- `group_treasury.git`: approver-asset-choice, voted-fund-refusal, work-vfr-work. `safe_smart_accounts.git` and `safe_governance.git`: voted-fund-refusal, work-vfr-work. `gas_sponsor.git`: voted-fund-refusal.

The rulings-register branch is merged into main. Uncommitted files in four worktrees are scratch and DDEV files only. `~/orch/cards/` (127 MB) is in no repository. Nothing is to be deleted without the owner.

## Still owed from PAUSED-1120.md

The voted-fund refusal default must become off; the decision-link research note still describes small payments as on.
