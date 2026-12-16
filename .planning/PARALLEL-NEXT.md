# Parallel work for the next phases (agreed with Tom 2026-11-05)

**Short answer:** when Phases 21, 22 and 22.1 finish, the next batch starts as GSD workstreams, one per area, so each keeps its own STATE, ROADMAP and REQUIREMENTS. Code-heavy work that needs its own Drupal site runs in a second working copy on the Linux desktop. The milestone ROADMAP.md stays the single view of cross-phase dependencies.

## Now (until 21, 22 and 22.1 finish)

- Flat `.planning/`, with the orchestrator rule: no `state.*` pointer verbs in phase sessions, a resume point in each phase directory, and the orchestrator reconciling STATE.md.
- One working tree and one DDEV site on the Mac; executors commit by pathspec only.

## Next batch

| Workstream | Phases | Where it runs |
|---|---|---|
| `treasury` | 21.1 Treasury-aware assistant, then the governance phases (25 onward) | Mac (needs the fresh3 DDEV site and Tom's Brave/wallet checks) |
| `knowledge` | 22.2 Open Social 13.1 upgrade (fresh install on 13.1, patch reconciliation, D11 scan) | Linux desktop (its own clone and DDEV site, so the upgrade never touches fresh3's site) |
| `brand` | follow-ups to 22.1 (landing iterations, Impeccable fixes) | Mac (localnodes-onboarding, no DDEV) |

How to start one: `/gsd-workstreams create <name>`, move that phase's directory and its roadmap and requirements section into the workstream, then run `/gsd-autonomous --only N --ws <name>` in that phase's session. The milestone ROADMAP.md keeps a one-line pointer per phase to its workstream.

## Before the next batch

1. Reconcile local fresh3 main with origin/main (local is about 320 commits ahead and 60 behind). Every phase so far ships through PRs cut from origin/main; the merge must keep both sides.
2. Desktop working copy (`desktop-dev`): clone of fresh3 made from a git bundle (so `.planning/` never goes to GitHub), the module clones in `repos/`, and its own DDEV project. Its disk is tight (about 53 GB free on a 1.2 TB disk, mostly tradetastic's Docker volumes), so keep it to one DDEV project and check `df` before each install.
3. Results move back to the Mac as git bundles or PRs from origin/main, never by pushing local main.
