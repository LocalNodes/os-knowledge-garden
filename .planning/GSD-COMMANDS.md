# Which GSD command for which job

Installed version: **1.19.0** (in each build lane's checkout; Claude lanes as `/gsd-…` commands, the Codex lane as skills of the same names). The list at the bottom is generated from the installed command files, not from the project's website, so it matches what the lanes can actually run.

## Size decides

| The job | Use | What it gives |
|---|---|---|
| A one-line or one-file change | `/gsd-fast` | Done inline, no planning |
| A fix round after a review; a small job of a few commits | `/gsd-quick` | One commit per change, state tracked, no optional agents |
| A feature: a new screen, a new flow, a new site, anything touching who can read or who can pay, anything over about half a day | `/gsd-plan-phase` → `/gsd-execute-phase` → `/gsd-verify-work` | A written plan checked by the plan checker before any build; a build in waves; a check that the goal was met, not only that tasks ran |
| A feature with open questions | `/gsd-discuss-phase` first | The grey areas listed; answers come from the lane's inbox file, not from the founder |
| A feature with a screen | `/gsd-ui-phase` before planning | A written design contract; the founder sees a canvas before the build |
| A bug not found in twenty minutes; a failure that comes and goes | `/gsd-debug` | A method, and notes that survive a fresh session |
| A clean stop | `/gsd-pause-work`; next session `/gsd-resume-work` | The handoff written and read back |
| An idea or a todo that is not this job | `/gsd-capture` | Filed where it belongs, not lost in an inbox entry |
| Closing a phase | `/gsd-validate-phase`, `/gsd-secure-phase` | Test coverage against the requirements; the threat list checked against the code |
| Finding where something is in the plans | `/gsd-graphify` | The planning graph |
| Not sure | `/gsd-next` | Reads the state and says which command fits |

## What stays ours on top

- The inbox file is still how a lane and the orchestrator talk. A GSD checkpoint that asks a person a question goes into the inbox as a question.
- Lanes do not write `STATE.md` (several phases run at once). The resume point stays in the phase folder's `.continue-here.md`.
- The test loop: affected classes while building, the full suite once per branch.
- Nothing goes public without the outside reviewer's MERGE. GSD's own review commands do not replace it.

## Every installed command

| Command | What it does |
|---|---|
| `/gsd-add-tests` | Generate tests for a completed phase based on UAT criteria and implementation |
| `/gsd-ai-integration-phase` | Generate an AI-SPEC.md design contract for phases that involve building AI systems. |
| `/gsd-audit-fix` | Autonomous audit-to-fix pipeline — find issues, classify, fix, test, commit |
| `/gsd-audit-milestone` | Audit milestone completion against original intent before archiving |
| `/gsd-audit-uat` | Cross-phase audit of all outstanding UAT and verification items |
| `/gsd-autonomous` | Run all remaining phases autonomously — discuss→plan→execute per phase |
| `/gsd-capture` | Capture ideas, tasks, notes, and seeds to their destination |
| `/gsd-cleanup` | Archive accumulated phase directories from completed milestones |
| `/gsd-code-review` | Review source files changed during a phase for bugs, security issues, and code quality problems |
| `/gsd-complete-milestone` | Archive completed milestone and prepare for next version |
| `/gsd-config` | Configure GSD settings — workflow toggles, advanced knobs, integrations, and model profile |
| `/gsd-debug` | Systematic debugging with persistent state across context resets |
| `/gsd-discuss-phase` | Gather phase context through adaptive questioning before planning. |
| `/gsd-docs-update` | Generate or update project documentation verified against the codebase |
| `/gsd-eval-review` | Audit an executed AI phase's evaluation coverage and produce an EVAL-REVIEW.md remediation plan. |
| `/gsd-execute-phase` | SDD phase execution — execute all plans in a phase with dependency-aware wave parallelization |
| `/gsd-explore` | Socratic ideation and idea routing — think through ideas before committing to plans |
| `/gsd-extract-learnings` | Extract decisions, lessons, patterns, and surprises from completed phase artifacts |
| `/gsd-fast` | Execute a trivial task inline — no subagents, no planning overhead |
| `/gsd-forensics` | Post-mortem investigation for failed GSD workflows — diagnoses what went wrong. |
| `/gsd-graphify` | Build, query, and inspect the project knowledge graph in .planning/graphs/ |
| `/gsd-health` | Diagnose planning directory health and optionally repair issues |
| `/gsd-help` | Show available GSD commands and usage guide |
| `/gsd-import` | Ingest external plans with conflict detection against project decisions before writing anything. |
| `/gsd-inbox` | Triage and review open GitHub issues and PRs against project templates and contribution guidelines. |
| `/gsd-ingest-docs` | Bootstrap or merge a .planning/ setup from existing ADRs, PRDs, SPECs, and docs in a repo. |
| `/gsd-manager` | Interactive command center for managing multiple phases from one terminal |
| `/gsd-map-codebase` | Analyze codebase with parallel mapper agents to produce .planning/codebase/ documents |
| `/gsd-mempalace-capture` | File a phase artifact into MemPalace; mirror decision facts into its temporal KG |
| `/gsd-mempalace-recall` | Recall decisions, patterns, and surprises from MemPalace before planning |
| `/gsd-milestone-summary` | Generate a comprehensive project summary from milestone artifacts for team onboarding and review |
| `/gsd-mvp-phase` | Plan a phase as a vertical MVP slice — user story, SPIDR splitting, then plan-phase |
| `/gsd-new-milestone` | Start a new milestone cycle — update PROJECT.md and route to requirements |
| `/gsd-new-project` | Initialize a new project with deep context gathering and PROJECT.md |
| `/gsd-next` | Smart entry — detect project state and route to the right next GSD action. |
| `/gsd-ns-context` | codebase intel / map graphify docs learnings mempalace |
| `/gsd-ns-ideate` | exploration capture / explore sketch spike spec capture |
| `/gsd-ns-manage` | config workspace / workstreams thread update ship inbox |
| `/gsd-ns-project` | project lifecycle / milestones audits summary |
| `/gsd-ns-review` | quality gates / code review debug audit security eval ui |
| `/gsd-ns-workflow` | workflow / discuss plan execute verify phase progress |
| `/gsd-onboard` | Guide existing codebase onboarding through mapping, doc ingest, and planning setup |
| `/gsd-pause-work` | Create context handoff when pausing work mid-phase |
| `/gsd-phase` | Multi-phase management — add, insert, remove, or edit phases in ROADMAP.md (roadmap phase CRUD) |
| `/gsd-plan-phase` | Create detailed phase plan (PLAN.md) with verification loop |
| `/gsd-plan-review-convergence` | Cross-AI plan convergence - replan until review concerns are resolved. |
| `/gsd-pr-branch` | Create a clean PR branch by filtering out .planning/ commits — ready for code review |
| `/gsd-profile-user` | Generate developer behavioral profile and create Claude-discoverable artifacts |
| `/gsd-progress` | Check progress, advance workflow, or dispatch freeform intent — the unified GSD situational command |
| `/gsd-quick-batch` | Batch several `/gsd-quick`-shaped tasks together — planned, dispatched, and merged as one run |
| `/gsd-quick` | Execute a quick task with GSD guarantees (atomic commits, state tracking) but skip optional agents |
| `/gsd-resume-work` | Resume work from previous session with full context restoration |
| `/gsd-review-backlog` | Review and promote backlog items to active milestone |
| `/gsd-review` | Request cross-AI peer review of phase plans from external AI CLIs |
| `/gsd-secure-phase` | Retroactively verify threat mitigations for a completed phase |
| `/gsd-settings` | Configure GSD workflow toggles and model profile |
| `/gsd-ship` | Create PR, run review, and prepare for merge after verification passes |
| `/gsd-sketch` | Sketch UI/design ideas with throwaway HTML mockups, or propose what to sketch next (frontier mode) |
| `/gsd-spec-phase` | Clarify WHAT a phase delivers with ambiguity scoring; produces a SPEC.md before discuss-phase. |
| `/gsd-spike` | Spike an idea through experiential exploration, or propose what to spike next (frontier mode) |
| `/gsd-stats` | Display project statistics — phases, plans, requirements, git metrics, and timeline |
| `/gsd-surface` | Toggle which skills are surfaced — apply a profile, list, or disable a cluster without reinstall |
| `/gsd-thread` | Manage persistent context threads for cross-session work |
| `/gsd-ui-phase` | Generate UI design contract (UI-SPEC.md) for frontend phases |
| `/gsd-ui-review` | Retroactive 6-pillar visual audit of implemented frontend code |
| `/gsd-ultraplan-phase` | [BETA] Offload plan phase to Claude Code's ultraplan cloud; review in browser and import back. |
| `/gsd-undo` | Safe git revert. Roll back phase or plan commits using the phase manifest with dependency checks. |
| `/gsd-update` | Update GSD to latest version with changelog display |
| `/gsd-validate-phase` | Retroactively audit and fill Nyquist validation gaps for a completed phase |
| `/gsd-verify-work` | Validate built features through conversational UAT |
| `/gsd-workspace` | Manage GSD workspaces — create, list, or remove isolated workspace environments |
| `/gsd-workstreams` | Manage parallel workstreams — list, create, switch, status, progress, complete, and resume |
