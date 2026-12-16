# Specialty lanes fit, but decisions come first

The owner's suspicion is supported by the evidence: one roadmap file driven by one orchestrator session did break down here, and GSD has a feature built for the split (workstreams, which give each lane its own roadmap and state inside one repository). But the project's own record says the number of lanes was never the limit. The limits were the desktop's processor, one test site per lane, the weekly Claude allowance, unanswered owner questions and review rounds that did not end, so the proposal in this report is a small number of specialty lanes, each a GSD workstream in its own Orca workspace with its own lead, started only after GSD is upgraded from 1.19.0 to 1.23.0 and after the open "all kinds of group" architecture questions have gone through GSD's discuss step.

The owner decided on 2026-11-23 to bring GSD back, with the condition that it be used correctly and to its fullest extent, not just picked from and chosen among, which reverses his 2026-11-20 decision to drop it. How to set it up is what this report proposes. All work is otherwise paused by the owner and nothing in this report has been started.

**Correction added after a check on 2026-11-23:** version 1.19.0 is installed only in the laptop's checkout. The desktop, where lanes would run, has no active GSD install (the hub's main branch carries no `.claude/` files, and the desktop clone has no `gsd-core` folder; only download-cache copies exist). So wherever this report says "upgrade", on the desktop it means a fresh install of 1.23.0.

**How to read this report.** Facts come from four research notes dated 2026-11-23 and are cited to the upstream page or the local file the notes name. Sections 1 to 4 are facts; where something is the notes' inference or is unverified, the text says so. Section 5 is recommendation and is labelled as such. Local files are cited by their path inside the repository or by a short description; "hub" means the shared git repository on the desktop machine that holds the current roadmap, and "the lead" means the AI session that coordinates workers.

Terms used throughout, each explained once:

| Term | Plain meaning |
|---|---|
| GSD | "Get Shit Done", now published as GSD Core: a set of slash commands and helper agents that make an AI coding tool work from written specs |
| Phase | One unit of work on the roadmap, with its own folder of planning files |
| Milestone | A group of phases that ships together as a version |
| Subagent | A helper AI started by the main session with a fresh, empty memory |
| Orchestrator / lead | The main session that hands out work and collects results |
| Lane | One stream of work running beside others, with its own session |
| Checkout | A working copy of the code on disk |
| Git worktree | A second working copy of the same repository, on its own branch |
| Workstream (GSD) | A named sub-folder of the planning directory with its own roadmap and state |
| Workspace (GSD) | A fully separate directory with its own checkout and its own planning directory |
| Workspace (Orca) | Orca's tracked view of one git worktree plus its agents, terminals and tabs |
| Wave | A group of plans inside one phase that do not depend on each other and so can run at once |
| UAT | User acceptance testing: a person confirms the built thing does what was asked |
| Test site | A full local copy of the product (here a DDEV project, a Docker-based local web stack) |
| Run / Dispatch (Orca) | A Run is a lead's mailbox and task list; a Dispatch is one attempt by one worker |
| Context / tokens | Context is the text an AI session carries into every turn; tokens are the units it is measured and billed in |
| Git index | Git's list of changes staged for the next commit; one per checkout |
| Headless | Running with no window or person attached |
| Relayer | A small service that submits blockchain transactions and pays their fees so members do not |

## GSD is a five-step loop with 72 commands, 35 agents and file-based gates

### Which version is installed, and what GSD says it is for

The copy this project runs is `@opengsd/gsd-core` **1.19.0**, installed inside the project on 2026-10-28 for Claude Code only. Upstream's latest is **1.23.0**, published 2026-11-23 ([npm](https://www.npmjs.com/package/@opengsd/gsd-core)). An older, disabled copy of the predecessor package (`get-shit-done` 1.25.1) sits in the home directory and is not on any active path; its higher number belongs to a different numbering scheme. The notes did not inspect the desktop machine's GSD install, so its version there is unverified.

Upstream describes GSD as a system that solves "context rot" by "running all heavy research, planning, and execution work in fresh-context subagents while keeping your main session lean", with planning files that survive between sessions and a verify step before a phase is declared done ([README](https://github.com/open-gsd/gsd-core/blob/main/README.md)). The intended loop is the same for every phase: **Discuss, Plan, Execute, Verify, Ship**, with an optional design step for screens. Upstream is direct that "the loop is not a formality. Each step exists because it guards against a specific class of failure that the previous step alone cannot prevent" ([the phase loop](https://github.com/open-gsd/gsd-core/blob/main/docs/explanation/the-phase-loop.md)).

### The lifecycle step by step

| Step | Command | What it does | What it writes | Can it be skipped? |
|---|---|---|---|---|
| Start a project | `/gsd-new-project` | Questions, optional research by four parallel researchers, requirements, roadmap | `PROJECT.md`, `REQUIREMENTS.md`, `ROADMAP.md`, `STATE.md`, `config.json`, `research/` | No (roadmap and requirements are a hard gate for planning) |
| Start a milestone | `/gsd-new-milestone [--ws name]` | Same flow for an existing project; surfaces "seeds" (parked ideas) whose trigger now matches | Updates the same files plus `MILESTONES.md` | No |
| Clarify what (optional) | `/gsd-spec-phase` | Locks what the phase delivers before discussing how | `NN-SPEC.md` | Yes |
| Explore (optional) | `/gsd-explore`, `/gsd-spike`, `/gsd-sketch` | Open-ended thinking, throwaway experiments and mockups; `--wrap-up` packages findings for discuss to read | Spike and sketch folders, a findings skill | Yes |
| Discuss | `/gsd-discuss-phase N` | Turns the phase goal into numbered, locked decisions (D-01, D-02 and so on) | `NN-CONTEXT.md`, `NN-DISCUSSION-LOG.md` | Yes, by answering "continue without context", by `--prd`, or by config; not a hard gate |
| Design contract | `/gsd-ui-phase N` | Writes and checks a design contract for screen work | `NN-UI-SPEC.md` | Prompted by default for screen phases; `--skip-ui` bypasses |
| AI contract | `/gsd-ai-integration-phase N` | Framework choice, evaluation plan and guardrails for phases that build AI features | `NN-AI-SPEC.md` | Recommended, not blocking, in manual mode |
| Plan | `/gsd-plan-phase N` | Research, test strategy, threat model, pattern map, plans, plan check (up to three rounds), coverage gates | `NN-RESEARCH.md`, `NN-VALIDATION.md`, `NN-MM-PLAN.md` | Research and plan check can be skipped by flag; the two coverage gates block |
| Outside plan review (optional) | `/gsd-review`, `/gsd-plan-review-convergence` | Other AI tools read the plans; the second command loops replan and review | `NN-REVIEWS.md` | Yes; off unless turned on |
| Execute | `/gsd-execute-phase N` | Runs plans in waves, each by an executor subagent; then code review, regression tests and a verifier | `NN-MM-SUMMARY.md` per plan, `NN-REVIEW.md`, `NN-VERIFICATION.md` | Needs a plan; the phase closes only on a `passed` verification |
| Human check | `/gsd-verify-work N` | Walks a person through tests one at a time; failures become fix plans | `NN-UAT.md` | Yes, but a verifier result of `human_needed` keeps the phase open |
| Retro-audits | `/gsd-validate-phase`, `/gsd-secure-phase`, `/gsd-ui-review`, `/gsd-eval-review` | Fill test gaps, confirm threat mitigations, score the built screens, score AI evaluation coverage | `NN-VALIDATION.md`, `NN-SECURITY.md`, `NN-UI-REVIEW.md`, `NN-EVAL-REVIEW.md` | Yes |
| Ship | `/gsd-ship` | Pushes the branch and opens a pull request from the phase's summaries | Updates `STATE.md` | Yes ("optional" in upstream's diagram) |
| Close the milestone | `/gsd-audit-milestone`, `/gsd-complete-milestone` | Cross-phase wiring check and requirement coverage; then archive, retrospective and release tag | `vX-MILESTONE-AUDIT.md`, `milestones/`, `RETROSPECTIVE.md` | Audit is recommended before archiving |

Sources: upstream [user guide](https://github.com/open-gsd/gsd-core/blob/main/docs/USER-GUIDE.md) and the installed workflow files under `.claude/gsd-core/workflows/`.

The notes sort the steps into what truly cannot be skipped and what can. **Hard gates:** a roadmap and requirements before planning; a plan before execution; after planning, every requirement and every numbered discuss decision must appear in a plan; a `passed` verification before a phase closes; a summary before human testing. **Default-on but skippable:** discuss, research, design contract, plan check, code review, test-coverage ("Nyquist") validation, security audit, human testing, ship. That distinction matters for "use it fully": GSD does not stop anyone from skipping the second group, and because every hand-off is a file, a skipped step shows afterwards as a missing file (no `CONTEXT.md` means no discuss; no `VERIFICATION.md` means the phase never closed).

### The discuss step, which the owner said he misses

Discuss exists so the planner does not guess. Upstream: without it "the planner must make these calls itself. Sometimes it guesses right. Often it guesses plausibly but wrongly" ([the phase loop](https://github.com/open-gsd/gsd-core/blob/main/docs/explanation/the-phase-loop.md)). It reads the roadmap, the project file, requirements, up to three earlier `CONTEXT.md` files (or a `DECISIONS-INDEX.md` if one exists), matching todos, and any spike or sketch findings, then writes decisions the planner must treat as locked. Scope is fixed: discussion settles how, "never WHETHER to add new capabilities"; new ideas go to a "Deferred" section.

| Mode | How it is turned on | What the person does |
|---|---|---|
| Default (interview) | No flag | Picks 3 to 4 grey areas, answers about four questions each, with a recommended option shown |
| Assumptions | `--assumptions` or `workflow.discuss_mode: "assumptions"` | Reads evidence-backed assumptions, each with a confidence level and "what goes wrong if this is wrong", and corrects the wrong ones; about 2 to 4 exchanges instead of 15 to 20 ([discuss mode](https://github.com/open-gsd/gsd-core/blob/main/docs/workflow-discuss-mode.md)) |
| Advisor | Not a flag; active only when a user profile file made by `/gsd-profile-user` exists | Chooses from research-backed comparison tables |
| Auto | `--auto` | Nothing; the recommended option is taken every time and logged |
| Chain | `--chain` | Answers discuss interactively, then plan and execute run on their own |
| Overlays | `--all`, `--analyze`, `--batch`, `--text`, `--power` | All areas; a trade-off table first; grouped questions; plain text; an offline question file |

A decision can carry a reversibility rating; a "one-way" rating makes the planner insert a human checkpoint before the task that implements it. Decisions written outside the numbered block, or placed under "Claude's Discretion", are not tracked into plans. Whether advisor mode is active on this project was not checked.

### Commands beyond the main loop

The install holds 72 command files. The notes name the ones below; they did not list every one of the 72, and the session's visible skill list showed only about 35 of them for a reason the notes could not determine.

| Group | Commands named in the notes |
|---|---|
| Entry and routing | `/gsd-next`, `/gsd-progress` (`--next`, `--auto`, `--converge`, `--forensic`, `--do`), `/gsd-onboard`, `/gsd-help`, six `gsd-ns-*` routers |
| Smaller work | `/gsd-quick` (planner plus executor, state tracked, roadmap untouched), `/gsd-quick-batch`, `/gsd-fast` (three file edits or fewer, no subagent), `/gsd-mvp-phase`, `/gsd-ultraplan-phase` |
| Automation | `/gsd-autonomous` (discuss, plan and execute over the remaining phases, one phase at a time), `/gsd-manager` |
| Roadmap edits | `/gsd-phase` (add, `--insert` a decimal phase, `--remove`, `--edit`), `/gsd-review-backlog` |
| Intake | `/gsd-capture` (todo by default; `--note`, `--backlog`, `--seed`, list views), `/gsd-thread`, `/gsd-inbox`, `/gsd-import`, `/gsd-ingest-docs` |
| Session | `/gsd-pause-work`, `/gsd-resume-work`, `/gsd-debug`, `/gsd-undo`, `/gsd-forensics`, `/gsd-health`, `/gsd-cleanup`, `/gsd-stats` |
| Review and audit | `/gsd-code-review` (`--fix`, `--depth`, outside-reviewer flags), `/gsd-review`, `/gsd-plan-review-convergence`, `/gsd-audit-uat`, `/gsd-audit-fix`, `/gsd-add-tests` |
| Knowledge | `/gsd-map-codebase`, `/gsd-graphify`, `/gsd-docs-update`, `/gsd-extract-learnings`, `/gsd-milestone-summary`, `/gsd-profile-user`, memory recall and capture |
| Setup | `/gsd-settings`, `/gsd-config`, `/gsd-surface`, `/gsd-update`, `/gsd-workspace`, `/gsd-workstreams`, `/gsd-pr-branch` |

Each intake container has exactly one route back into planned work, so an idea left in the wrong one will not surface: todos are matched into a phase during discuss; backlog items (numbered 999.x) are promoted by `/gsd-review-backlog`; seeds are checked only at `/gsd-new-milestone`; notes are promoted to todos; threads are promoted to phases or backlog. The hub holds **155 pending todos**, which under GSD would re-enter work only through discuss.

### The 35 agents

| Side | Agents |
|---|---|
| Planning | project researcher, research synthesizer, roadmapper, phase researcher, pattern mapper, planner, plan checker, advisor researcher, assumptions analyzer, UI researcher, UI checker, framework selector, AI researcher, domain researcher, eval planner |
| Execution and checking | executor, code reviewer, code fixer, verifier, DOM verifier, Nyquist auditor, security auditor, UI auditor, eval auditor, integration checker, debugger, debug session manager |
| Context and docs | codebase mapper, intel updater, doc classifier, doc synthesizer, doc writer, doc verifier, user profiler, memory curator |

The counts in the sources do not agree and were not reconciled: 35 agent files installed, 33 agents in upstream's model table, and "45 agent types" in the lead's 11-18 analysis.

### Config settings, with this project's values

All settings live in `.planning/config.json`. `/gsd-settings` covers common toggles; `/gsd-config --advanced` and `--integrations` cover the rest.

| Setting | What it changes | Default | This project (laptop copy) |
|---|---|---|---|
| `mode` | `interactive` shows gates and asks; `yolo` auto-approves most decisions | interactive | **yolo** |
| `model_profile` | Which model tier each agent uses (`quality`, `balanced`, `budget`, `adaptive`, `inherit`) | balanced | quality (the hub copy says **adaptive**; the laptop checkout is older and locally modified) |
| `models`, `model_overrides`, `dynamic_routing` | Per-step and per-agent model choice; fallback on rate limits | unset | unset |
| `granularity` | Planning depth | standard | standard |
| `parallelization` | Whether plans in a wave run at once | true | **false** |
| `workflow.use_worktrees` | Whether each executor gets its own worktree | true | **false** |
| `workflow.research`, `plan_check`, `verifier`, `nyquist_validation`, `ai_integration_phase` | The research, plan-check, verify, test-coverage and AI-contract steps | true | true |
| `workflow.ui_phase`, `ui_safety_gate`, `code_review`, `security_enforcement`, `api_coverage_gate`, `context_coverage_gate` | Design contract, code review, threat model, API coverage, decision coverage | on | on (absent, so default) |
| `workflow.discuss_mode` | Interview or assumptions | discuss | discuss (default) |
| `workflow.skip_discuss`, `auto_advance` | Skip discuss; roll on to the next phase | false | false |
| `workflow.plan_review_convergence` | Enables the outside-review loop command | off (implied) | not set |
| `git.branching_strategy` | `none`, a branch per `phase`, or one per `milestone` | none | none |
| `review.models.*`, `review.parallel_lanes`, `review.timeouts.*` | Outside-reviewer model, whether reviewers run at once, time limits | lanes one at a time | Gemini reviewer model set, **parallel on**, 30-minute limit for one reviewer |
| `context_window` | At 500,000 or more, workflows read earlier summaries in full | 200,000 | default |
| `hooks.*` | Context warnings, an opt-in workflow guard, a block on reading secret files | warnings on | default |

Source: installed `references/planning-config.md` and the project's `.planning/config.json`. Three consequences follow from these values. First, every agent-level quality toggle is already on; what is off is anything that makes discuss or outside plan review happen by itself. Second, with worktrees and parallel off, plans run one after another in the main checkout, which upstream calls a supported choice "for solo developers or when worktree merges cause issues". Third, the notes infer (without tracing each prompt) that in yolo mode the "no context found, continue?" question is auto-approved, so **a missing discuss step can pass silently**.

### Quality gates and when each runs

| When | Check | Blocks? |
|---|---|---|
| Before execution | Plan checker (over a dozen dimensions including requirement coverage, scope reduction, test coverage, project-rules compliance), up to 3 rounds | Yes, escalates after 3 |
| Before execution | Test strategy mapped to each requirement ("Nyquist"); threat model in each plan; design-contract checker; package legitimacy audit; requirement and decision coverage gates | Yes |
| Before execution | Outside plan review by other AI tools | Only if turned on |
| Inside execute | Code review, then regression tests, then the verifier, which works backward from the phase goal and reports `passed`, `gaps_found` or `human_needed` | Phase stays open unless `passed` |
| After execute | Human testing; security audit; retro test audit; screen audit; AI evaluation audit | Security can block ship at high severity |
| Milestone end | Cross-phase integration check, three-source requirement coverage, outstanding human-test debt | Audit outcome |
| Always | Hooks: block shrinking the roadmap or state file by whole-file overwrite; block reading secret files; scan planning writes for injected instructions | First two block |

A verifier result of `human_needed` is normal: it appears whenever a behaviour could not be exercised automatically, and "passed is ONLY valid when the human verification section is empty". The notes record the owner saying on 11-20 that he wants to be around for design decisions and little else, and that he was not sure the lead understood how little he wants to be in the loop, so a full-GSD setup would have to supply that evidence another way: behavioural tests, coverage blocks in summaries, or the browser-driven checks described next.

### What upstream says about using it properly

Upstream's guidance, assembled by the notes from the README, the phase-loop page and the installed anti-pattern list: keep the main session thin and clear its memory between steps; never let it do the building itself; always use the `gsd-*` agents, not generic ones; change `STATE.md` and `ROADMAP.md` only through GSD's tool, never by hand; keep exact plan file names because detection depends on them; treat locked decisions as locked; and size phases so each has "a handful of non-overlapping plans, not dozens" and a done test "a verifier can check without reading the entire codebase". For small work the lighter commands are the sanctioned path, "the phase loop is one tool, not the only tool". The notes found no upstream page that speaks for or against wrapping GSD in a home-grown process such as job cards; the documented extension points are config toggles, per-agent skills, hooks at named loop points, and re-applied local patches.

## The 1.19.0 install is five releases behind, and the gap is mostly lane fixes

### What upgrading to 1.23.0 would fix

The installed copy is four minor versions and five releases behind (1.20.0, 1.20.1, 1.21.0, 1.22.0, 1.23.0). The notes read only the headline changes; about 230 "Fixed" lines were counted but not read ([changelog](https://github.com/open-gsd/gsd-core/blob/main/CHANGELOG.md)).

| Problem on 1.19.0 | Fixed in | Why it matters for lanes here |
|---|---|---|
| Two orchestrators in one checkout overwrite each other's isolation record and deny each other's work ([issue #5682](https://github.com/open-gsd/gsd-core/issues/5682)) | 1.20.1 (also listed under 1.21.0) | Two workstream leads sharing a checkout |
| Commands under a workstream read and committed the root project's state, roadmap, requirements and phases | 1.22.0 | Workstreams cannot be trusted before this |
| New milestone or project under a workstream wrote root roadmap files; health repair touched the root archive | 1.22.0 | Same |
| A quoted `--ws "name"` was silently ignored | 1.23.0 | Scripted lanes |
| The outside-review loop asks a person at its cycle limit and cannot end unattended ([issue #4617](https://github.com/open-gsd/gsd-core/issues/4617)) | 1.23.0: `--on-escalation exit` ends with a status line (`converged`, `open_conflicts`, `stalled`, `max_cycles`) | A lane with no person attached blocks on 1.19.0 |
| Outside reviewers silently trim an oversized prompt | 1.20.0: capped by default, refuses instead | A review that looks complete but read only part of the plans |
| Autonomous discuss asks about everything | 1.21.0: decides reversible technical choices itself and lists them; still asks hard-to-reverse and product questions | Matches an owner who wants design questions only |
| No browser-driven check before human testing | 1.23.0: `workflow.deep_verify` | Evidence without the owner testing by hand |
| A requirement shared by plans in one parallel wave is never marked complete ([issue #6102](https://github.com/open-gsd/gsd-core/issues/6102)) | 1.23.0 | Wave execution |
| A plan cannot be handed to another AI tool's runtime | 1.23.0: `executor_runtime` plus `workflow.cross_runtime_execution` | Using spare Codex allowance for builds |
| Local install bakes absolute file paths, so it "stops working once the same repository is checked out more than once" | Install with `--relative-includes` ([install guide](https://github.com/open-gsd/gsd-core/blob/main/docs/how-to/install-on-your-runtime.md)); flag absent from 1.19.0 | **Every Orca worktree is a second checkout**; the notes confirmed absolute paths in this install |
| State file grows without warning; global defaults ignored when a project config exists | 1.22.0, 1.23.0 | Housekeeping |

Two changelog items appear under two versions each, so which release truly carries them is unverified. The notes also read upstream's `main` branch, not the default `next` branch, which may be further ahead.

### What stays open upstream even after upgrading

Four problems that bear directly on lanes are open as of 2026-11-23. Planning a phase in a second session while another executes moves the single "current phase" marker and leaves a contradictory record ([issue #6509](https://github.com/open-gsd/gsd-core/issues/6509), confirmed on 1.22.0). Pausing work writes one project-wide handoff file, so "the second session to pause silently overwrites the first session's handoff" ([issue #4845](https://github.com/open-gsd/gsd-core/issues/4845)). With one worktree per workstream and a branch per phase, a missing phase branch is cut from the remote default branch and "a worktree with unpushed planning loses its own plans" ([issue #6139](https://github.com/open-gsd/gsd-core/issues/6139)); this project's `branching_strategy: none` avoids that path. And running several phases at once inside one Claude Code session is an approved but unshipped epic that explicitly rules out a separate process per phase ([issue #5969](https://github.com/open-gsd/gsd-core/issues/5969)).

### The five parallel features and what each is built for

| Feature | What it isolates | What stays shared | Built for |
|---|---|---|---|
| **Workstreams** (`/gsd-workstreams create, switch, status, progress, complete, resume`) | `STATE.md`, `ROADMAP.md`, `REQUIREMENTS.md`, `phases/` under `.planning/workstreams/<name>/`; per-workstream locks | Source code, git branch and index, `PROJECT.md`, `config.json`, `milestones/`, `codebase/`, research, todos | Several sessions on different milestone areas of one repository ([how-to](https://github.com/open-gsd/gsd-core/blob/main/docs/how-to/work-in-parallel-with-workstreams.md)) |
| **Workspaces** (`/gsd-workspace --new`) | Everything: own worktree or clone, own branch, own empty `.planning/` | Nothing | Multi-repository work or a fully separate feature ([how-to](https://github.com/open-gsd/gsd-core/blob/main/docs/how-to/isolate-work-with-workspaces.md)) |
| **Executor worktrees** | Each executor's edits during a wave, merged back after | One orchestrator, one phase | Parallel plans inside one phase |
| **Waves** | Nothing by itself; groups plans by their declared dependencies | Plans that list a shared file are forced to run in sequence; a build-and-test run follows each merge | Speed inside one phase ([multi-agent orchestration](https://github.com/open-gsd/gsd-core/blob/main/docs/explanation/multi-agent-orchestration.md)) |
| **Cross-AI review** (`/gsd-review`, `/gsd-plan-review-convergence`) | Each reviewer reads alone | One `REVIEWS.md` with a consensus summary | A second opinion from another provider ([how-to](https://github.com/open-gsd/gsd-core/blob/main/docs/how-to/set-up-cross-ai-review.md)) |

Details that decide how these can be used here:

| Point | Detail |
|---|---|
| **Workstreams** | The first `create` in a flat project moves the existing root roadmap, state, requirements and phases into a workstream folder; this was not tried on this repository's non-standard planning folders. Which workstream a command acts on is resolved from a `--ws` flag, then a `GSD_WORKSTREAM` environment variable, then a per-session pointer, then a shared marker file that the installed reference calls "fundamentally unsafe when multiple Claude/Codex instances are active", so a scripted lane must pass the flag or set the variable. "Complete" only archives the folder; **there is no merge-back into a single roadmap**. Phase numbers can repeat across workstreams. Upstream's how-to and the installed code disagree on whether a new workstream is activated automatically and on where a completed one is kept. |
| **Waves** | The template's `max_concurrent_agents: 3` has no reader in 1.19.0, so the notes infer there is no working cap; width is whatever the planner put in a wave. Conflict protection is only as good as the planner's declared file lists. |
| **Concurrent phases in one flat planning folder are not supported** | Upstream's own report: "Two GSD phases run from separate sessions in the same working tree silently corrupt each other's shared state", and the fix was an advisory claim file that warns and proceeds ([issue #3311](https://github.com/open-gsd/gsd-core/issues/3311)). `/gsd-next` and `/gsd-autonomous` both read the single current-phase slot. |
| **Cross-AI review** | Reviewers include a separate Claude session, Codex, CodeRabbit, OpenCode, Qwen, Cursor, Antigravity, local models and Kimi. On 1.19.0 the loop defaults to 3 cycles and exits only on zero HIGH concerns, zero actionable lower concerns and zero open conflicts; upstream's how-to says only "HIGH-concern count reaches zero", a doc-versus-code conflict. Reviews measured about 570 seconds for Codex and 525 for headless Claude, so the wrapping command needs a 15 to 20 minute time limit or "a silent empty output" is a timeout kill. Reviewers run one at a time by default "because concurrent invocation can trip provider rate limits"; this project has parallel reviewers turned on. |
| **Locks** | GSD's lock files live inside one checkout's planning folder; the notes infer they cannot coordinate lanes in separate checkouts or machines. Two lanes that each add "the next phase" in their own worktree of a flat roadmap would mint the same number. |
| **`worktree.bgIsolation`** | This is a Claude Code setting, not a GSD one; GSD neither reads nor documents it. Its exact meaning was not confirmed against Claude Code's own documentation. |
| **Several AI tools on one planning folder** | GSD installs per tool and keeps state in tool-neutral files, and its session code anticipates mixed Claude and Codex use, but no upstream page blesses or forbids it and no cross-version guarantee is stated. The project install is Claude-only. |
| **Model cost** | Model choice is per project, shared by every lane using that config. The cheapest lever is a `models` block or per-agent overrides sending research and verification to cheaper tiers; whether a workstream can carry its own config was not traced. |

## The project's own record: lanes ran, the execute half of GSD ran, discuss mostly did not

### Three cuts of parallel work

| Cut | When | Split by | What happened |
|---|---|---|---|
| 1 | 2026-11-05, a hub file headed "agreed with [the owner]" | Product area as GSD workstreams (`treasury`, `knowledge`, `brand`), each with its own state and roadmap | No evidence `/gsd-workstreams create` was ever run; a search of the hub finds no workstream path |
| 2 | 11-06 to 11-19 | Roadmap phase: one Claude lane per phase number (25, 23, 22.2, 22.1) plus two Codex lanes, in terminal panes on the desktop, coordinated by a laptop orchestrator through per-phase inbox files | The only cut with more than a day of record |
| 3 | 11-18, the lead's recommendation | Kind of work: "one lead; three Claude lanes by kind of work (group funds and voting; the site and demos; sign-up and hosting); the Codex pool for builds and reads. One roadmap, with each lane owning its section." | Not run as described; on 11-20 a single lead ran ten workers at once from job cards |

The 11-18 document also assessed "five roadmaps, each with a lead" and concluded against it: "Our evidence agrees: six lanes on 11-12 produced 325 commits and no change to the demo sites" and "What limits us now is not the number of lanes: the test repository's billing, the owner's open answers, and suite waits" (`.planning/research/FACTORY-FLOW-1118.md`). That is the lead's recommendation, not an owner decision.

### What went wrong in cut 2

Sources for this subsection: the hub's orchestrator handoff files of 11-11 and 11-13, and the orchestrator's memory notes on state-file collisions, lane routing, idle lanes, session practice, usage and the 11-12 review night, as cited in the project-history research note.

The problems recorded are consistent across the handoff files and memory notes:

| Point | Detail |
|---|---|
| **Shared state file** | Concurrent sessions collided on `STATE.md` (reported by Phase 22), so lanes were barred from GSD's state commands and kept resume points in each phase folder. `STATE.md` has not been maintained since 2026-11-05, and the roadmap's checkbox list, its progress table and the state file now tell three different stories for phases 22, 23 and 23.1. |
| **Lost messages** | Cross-session messages did not reach desktop panes and "rulings were lost for hours"; five Phase 25 questions sat unanswered; "Missed entries stalled lanes twice." |
| **Idle lanes** | One lane sat idle 100 minutes and a test run hung for 83; another sat about 5 hours. |
| **Context cost** | Resumed lane sessions "carried 465K to 750K tokens of history into every turn; a fresh lane started from its `.continue-here.md` carried 125K"; one 19-hour orchestrator session "cost about $435" and took the weekly meter to 72%. |
| **Machine load** | The 16-core desktop was "at load 15 of 16 cores with four lanes each waiting 30 to 75 minutes on whole suites". |
| **Review rounds** | The relayer "took 5 Codex rounds to converge"; three rounds on one money rule "each found a new corner". |
| **The night of 11-12** | The owner asked whether the lead was going in circles. The counts: "94 outside (Codex) reads in 16 hours, 60 of them HOLD; 325 hub commits; six lanes running at once; the demo sites did not change." The stated causes: "fix rounds chasing findings in rare corners, bundles too big to read in one go, and one session with a huge context woken by every event." |

The owner also pushed the other way on 11-11: he asked for more lanes to be started, since usage allowances had reset, and said he needed to see results. Both pressures are on file.

### How fully GSD was used

Sources: the hub's `.planning/workstreams/v4/phases/` file tree and `.planning/workstreams/v4/ROADMAP.md`; `.planning/research/FACTORY-FLOW-1118.md` for the measured-use table and its reading; the memory notes on cross-model plan review and pilot grade.

| Evidence | What it shows |
|---|---|
| Phases 19, 20, 21, 22, 22.1 | Close to a full cycle: context, research, plans, summaries, verification |
| Phases 23 and 25 | Dozens of plans and summaries (47/41 and 32/27) and **no verification file**; the same two phases the sources say grew through review rounds |
| Phase 25.3 | Full discuss and plan set, 11 plans, zero executed |
| Phase 23.1 | 11 plans, no context or research |
| Phase sizes | Phase 21 had "47 plans in 29 waves"; Phase 23 "grew to 44 plans"; upstream's guidance is "a handful of non-overlapping plans, not dozens" |
| Measured use, Claude lanes, 11-07 to 11-16 | "Of 290 GSD agents started, 243 were the executor. The planning commands ran about 20 times in ten days." Use "fell to almost nothing after 11-12, although the rule to use it was restated" |
| Outside plan review | "Phases 21–25 drifted to Claude-only plan checks. Only Phase 19 had a Codex + Antigravity plan review. Several 11-08 defects were plan gaps found mid-build" |
| Discussion logs | Exist for phases 19, 22.2, 23, 25 and 25.3 only |

The lead's 11-18 reading of its own table: "The data does not show GSD costing us. 11-08 had 103 GSD agents, 2,848 lane turns and 559 commits. 11-12 had 9 GSD agents and 21,309 lane turns: the night of 94 outside reads and 60 holds, where most fix rounds had no plan behind them. That fits 'working without a plan cost us' at least as well as 'GSD cost us'." The same document still recommended replacing GSD because "the rule has been restated three times and has not held" and the lead handed out work as inbox entries beside the GSD path, not on it. Its stated limits: Claude lanes only, and "commits are activity, not output". Counts between sources differ (325 commits for the 16-hour night against 439 for the calendar day) and were not reconciled.

### The 11-20 change and what followed

Sources: the memory notes recording the GSD retirement and the "check prior rulings" instruction; `.planning/JOB-CARD-TEMPLATE.md`; and the desktop lead's audit, conflicts and pause notes of 11-20.

On 2026-11-20 the owner said to drop GSD and write the card template with those six rules; the recorded reasons were "fewer moving parts; Orca does the worker tracking; GSD's deeper steps were barely used", with the note that he cares that research is not lost. Lanes became Orca workers started from one-page job cards by a single lead. Later the same day the owner said that previous plans, decisions and designs were now being worked around or ignored, that the lead was taking the quickest way to the finish line, and that the project was losing some of its polished touch and consideration; the memory note adds that he misses GSD's discuss step (it really helped surface and iron out assumptions) and is not convinced by the unstructured approach used since, and that "if he asks for GSD back, that is his call to make".

Two positions are therefore on file and unreconciled: the lead's 11-18 recommendation to drop the discuss phase because "we already do that better with a canvas and the question dialog", and the owner's remark two days later naming discuss as the thing he misses. The card template's second version added a required "what was already decided and designed here" section and an "assumptions pass" with D-numbered answers, which the notes read as rebuilding two functions of discuss without the GSD commands.

An audit the same night found work contradicting recorded rulings, including (rated HIGH) a live home page promising that money "moves only when the approvers your group chose sign off" while "today approvers can pay any amount with no decision". All work was then paused: "No new dispatches, merges, pushes, releases, slices, live runs, deploys or publishing." Nine cards were in flight with unpushed work on about nine branches, eight or nine test sites were left running, and 44 commits had landed on the hub. Waiting on the owner at the pause: mockups, 24 questions, three conflicts between rulings, and 11 undecided assumptions on the sign-in card. No document after 11-20/21 shows the pause lifted.

### The end goal and why it changes the plan

Sources: the memory note on architecture for all group kinds (11-23); the hub's `.planning/workstreams/v4/ROADMAP.md` and `.planning/GATE-A-STATUS-1120.md`.

On 11-23 the owner said that the work may have veered into being a little too specific for the initial pilot group and that all possible group types need to be considered as it is built, and that the project should look down the road at the feature-complete implementation rather than build stepping stones. Four questions are recorded as open and his to rule, with nothing built: how group kinds are modelled (one group type with a kind, or separate types); how on-chain roles ("hats") map to site and group roles; which features are per group; and whether there is one way to spend. The recorded process instruction is to do "a research-and-discuss pass that writes the end state and tests it on paper against very different groups (co-op house, market vendor, maker space, meetup, guild, giving project)" before any card touches these areas.

There is no promised date. The working target is the next ETHBoulder, a mid-February 2027 date the lead assumed; the gate dates are "the orchestrator's, not promises". Gate A stood at "1 of 11 first-pilot rows met" on 11-20.

## Orca can run a lead per lane, and its limits are the machine's

### What Orca provides

Orca is an open-source desktop app for running AI coding agents in parallel git worktrees, with a command-line tool that controls it ([README](https://raw.githubusercontent.com/stablyai/orca/main/README.md)). Version 1.4.265 runs on both machines: a headless server on the desktop (16 cores, 31 GB of memory) and the app on the 8 GB laptop, which is paired to the desktop as a client. Orchestration is labelled experimental and remote servers beta, and the public documentation trails the installed build on several commands, so the notes advise writing any runbook from the guide the binary itself prints.

| Capability | What the notes establish |
|---|---|
| Lane container | One Orca workspace is one git worktree on its own branch with its own agents and terminals ([worktrees](https://orca.dev/docs/model/worktrees)); parent and child nesting is cosmetic and gives no isolation |
| Starting a lead | `worktree create --agent ... --prompt ...` or `agent launch` starts an unsupervised chat the owner can keep talking to |
| Starting workers | `orchestration worker-start` with a self-contained spec, an agent (`claude`, `codex`, `antigravity` are installed on the desktop), optional model and effort, and a placement (the lead's workspace, an existing one, a new child, or a new top-level one) |
| Task graphs | `run-create`, `task-create --deps`, `task-list --ready`; decision gates block a task until resolved ([orchestration](https://orca.dev/docs/cli/orchestration)) |
| Messages | Stored in per-recipient mailboxes; a chat gets the whole message as its own incoming message; a terminal agent gets only a note telling it to read its mail. A send receipt means stored, not read |
| Wake-ups | The lead is woken on a worker's done report, a question, a worker stopping without reporting, an exit or a loss |
| Context reset | A chat keeps its address across `/clear`; the Run, tasks, worker transcripts and mail live outside the conversation and are resumed with `run-use` |
| Observation | `worker-list`, `worker-show`, `worker-read`, `agent list`, `agent read`, `worktree ps`, `inbox` are read-only |
| Scheduled prompts | `automations create` with an hourly or cron trigger and an optional pre-check command |

### Hazards and limits

Sources: the help text and bundled guides of the installed Orca 1.4.265, read-only status commands run on both machines on 11-23, `.planning/research/FACTORY-FLOW-1118.md` section 12, and the desktop lead's handoff notes.

| Point | Detail |
|---|---|
| **No stall wake** | "A worker stuck in a long command produces none of those" wake events. The cover proposed locally is a time limit in every spec, reading `worker-list` on every wake, and an hourly automation; that automation exists on the desktop and is **disabled**. |
| **Consuming reads** | A plain `orchestration check` marks mail handled, so "a script's plain `check` takes your mail"; watchers must use `--peek`. |
| **Fragile addresses** | Mail to a bare terminal is lost if the terminal closes; Run and Dispatch addresses are the durable ones. What happens to mail for a chat whose workspace is asleep is not stated. |
| **One-way pairing** | The desktop lead cannot start a new message to the laptop lead; it can only reply on a thread the laptop opened. |
| **Isolation is by convention** | All agents on the desktop run as one user with the same home folder, credentials, Docker service and ports; per-terminal memory and process limits exist but are off by default. |
| **No documented cap** | The only numbers are "about 4" workers per start batch (start-up advice, not a limit on live workers), a nesting depth of 4, and a breaker after three failed starts. Several leads on one server "has not been tried here". |
| **No browser on the desktop server** | "Browser automation has no backend on this host", so browser-driven checks, including GSD's deep verification and DOM checks, cannot run there; the laptop holds the browser and the owner's sign-ins. |
| **Carry-over** | The desktop restarted on 11-23, so retained workers show as "unverifiable"; 76 Dispatch records and 26 worktrees remain from the job-card period, and deletion is a sensitive action after a delete on 11-20 orphaned linked worktrees (nothing was lost). |
| **Conflict in the record** | Handoff notes say the server is bound to one address; the service observed on 11-23 was started with a wider bind plus a refuse-public flag. The cause was not determined. |

### The structural options

**How to hold the planning record**

| Option | Shared | Isolated | Hazards | Evidence |
|---|---|---|---|---|
| A. One flat roadmap, one lead, lanes per phase | Everything | Nothing | Single-slot state file, warn-only lock, lost handoffs | This is cut 2; it failed here and upstream documents the same corruption |
| B. Workstreams, all lanes in one checkout | Code, branch, git index, project file, config | Roadmap, state, requirements, phases per lane | One lane's commit can sweep in another's edits; the 1.19.0 isolation-record bug | Upstream-supported for planning; code collisions remain |
| C. Workstreams, each lane in its own worktree and branch | Project file, config, register, a top-level dependency view (by rule: one writer) | Planning record and code per lane | Planning files travel with each branch and meet at merge; lock files do not span checkouts; absolute install paths on 1.19.0; one test site per lane | Closest to upstream issue #6139's setup; safe with `branching_strategy: none` |
| D. GSD workspaces, one per lane | Nothing | Everything | No shared roadmap or decisions at all; each starts with an empty planning folder | Built for multi-repository work; fits the separate module repositories better than the main one |
| E. One lead, Orca workers, job cards, no GSD | One roadmap file, the register | Code per card worktree | No discuss, no gates; decisions lived outside cards | This is the 11-20 setup; the audit and the owner's remarks are its record |

**How to arrange the leads**

| Option | What it gives | What it costs |
|---|---|---|
| One lead overall | One place for every decision and message | The record names "one session with a huge context woken by every event" as a cause of the 11-12 night |
| A chat lead per lane, flat, plus a thin chief lead | Each lead has its own Run, mailbox and small context; Orca scopes worker lists and group mail to the caller's Run, so lanes do not see each other's workers | The chief has no built-in done or stall signal from lane leads; needs a status-file convention and a scheduled prompt |
| A chief lead that starts lane leads as kept-open workers (nested) | The chief gets done, escalation and liveness for lane leads | Uses nesting depth; lane leads become subject to worker settlement; neither Orca source recommends it |

**What must be shared and what must be isolated**

| Item | Proposed handling | Reason from the evidence |
|---|---|---|
| Roadmap | One per lane (workstream), plus one short cross-lane dependency view with a single writer | GSD has no merge-back; the 11-05 plan said the milestone roadmap "stays the single view of cross-phase dependencies" |
| State | Per lane, written only through GSD's tool | The state file is a single slot; hand-editing breaks tooling |
| Rulings register | One, shared, single writer, read by every discuss run | Cards "cut from the Gate A table alone" skipped rulings; 161 rows on the hub, a 162-row version unmerged |
| Project file and config | Shared, changed only by the chief lead | They are shared across workstreams by design |
| Git checkout | One worktree and branch per lane | Shared index in one checkout lets commits swallow another lane's edits |
| Test sites | One per lane, named after its worktree, with a cap on how many run suites at once | Four lanes on whole suites saturated the desktop |
| Handoff | Per-phase resume files, not `/gsd-pause-work` | The project-wide handoff file is overwritten by the second lane to pause |
| Publishing and owner sign-ins | Laptop only | Credentials are not copied between machines |

## Recommended setup: three build lanes and one architecture lane, after an upgrade

Everything in this section is recommendation. It is the report's reading of the evidence, not a record of anything decided.

### Assessment of the owner's proposal

The proposal is right about the shape and incomplete about the cause. **Right:** the project's work does fall into specialty areas with few couplings; a single orchestrator carrying every lane's context was a named cause of the worst night; GSD's state file cannot serve two lanes; and upstream built workstreams for this case: separate sessions working different areas of one repository. **Incomplete:** the record says more lanes did not produce more product. Six lanes produced 325 commits and no visible change; four lanes filled the desktop's processor; the scarce items were the weekly Claude allowance, test-site capacity and the owner's answers. Splitting into six lanes at once would multiply exactly those. And the one cut that matches the proposal (workstreams by area, 11-05) was never run, so there is no local evidence that it works, only upstream's design and a list of bugs fixed after the installed version.

The strongest counter-position is the lead's 11-18 one: keep one roadmap and one lead, with three lanes by kind of work. It deserves weight because it was written from the measured data. Its weakness is that the single state file is what collided on record (and the single roadmap's checkboxes and progress table have since drifted apart), and that it came packaged with dropping discuss, which the owner contradicted two days later. The recommendation below keeps its lane count and its "by kind of work" cut, and replaces its single planning record with workstreams.

### What "using GSD fully" would mean here

The record shows which parts were skipped, so full use can be stated as a checklist against the files GSD leaves behind:

| # | Item |
|---|---|
| 1 | Every phase has a `CONTEXT.md` with numbered decisions before it has a plan. Because yolo mode can wave a missing one through, each lane's start instruction would say that planning does not begin without it; whether GSD's opt-in workflow guard hook enforces this was not established. |
| 2 | Discuss runs in **assumptions mode** with the owner correcting assumptions and looking at mockups. This is the designed fit for an owner who wants to be near design decisions and little else, and after the upgrade the autonomous variant decides reversible technical choices itself and still brings product questions to a person. |
| 3 | Screen phases get a design contract; AI phases get an AI contract; money, privacy and sign-in phases keep the threat model and get a security audit before ship. |
| 4 | Outside plan review is turned on for new phases with a different provider as reviewer (the owner's stated preference is cross-provider), reviewers run one at a time, and the loop ends by a fixed machine-readable exit, which needs 1.23.0. The 11-13 publish bar recorded in the project's memory notes (no open HIGH; below HIGH becomes a todo; one fix round) is the natural exit rule to carry over. |
| 5 | A phase closes only on a passed verification. Phases 23 and 25, which have no verification file, would be closed out or explicitly superseded before new work builds on them. |
| 6 | Phases are sized to upstream's "handful of plans". Phases of 30 to 47 plans are the pattern to stop. |
| 7 | Small work uses `/gsd-quick` and `/gsd-fast`. That is full use, not picking and choosing; the job card's good parts ("what was already decided here", "what the person sees") map onto discuss output and the design contract. |
| 8 | The 155 pending todos, the backlog and seeds are fed through their one route each, mainly discuss. |
| 9 | State and roadmap change only through GSD's tool; sessions are cleared between steps; only `gsd-*` agents do the work. |

One open design point: no file describes how a discuss run should load the rulings register, since the register was created hours after GSD was dropped. A workable route is to list the register in each phase's mandatory "canonical references" block and to give discuss a decisions index built from it, since discuss already reads `DECISIONS-INDEX.md` when present. The format that file needs was not checked, so this route is **unverified** and should be tried on one phase first. The register also covers phase-level decisions only where the owner's own words appear, so earlier `CONTEXT.md` and design-contract files still have to be read.

### The setup

| Point | Detail |
|---|---|
| **Upgrade first, on a copy** | Move to 1.23.0 on every machine and tool that will run GSD, the same version everywhere, installed with relative include paths so it works in Orca worktrees. Rehearse the first `workstream create` on a throwaway clone, because it moves the existing roadmap, state, requirements and phase folders and has never been run on this repository's layout. Evaluating lanes on 1.19.0 would under-rate GSD and hit bugs already fixed. |
| **Option C for the record: one workstream per lane, each in its own long-lived Orca workspace** | (worktree plus branch), with the workstream named by environment variable so nothing depends on the shared marker file, `branching_strategy` left at `none`, and each lane meant to write only inside its own workstream folder. Shared files (project file, config, rulings register, the cross-lane dependency view) are meant to have one writer, the chief lead, on the main branch. The aim is to turn the "planning files diverge per branch" hazard into ordinary merges of non-overlapping folders. That is an inference and has not been tested, and GSD itself writes some shared files from inside a lane, so the rehearsal has to check four things: the project file, which the end-of-phase transition step updates; todos, which the notes list as shared across workstreams; the auto-chain flag, which lives in the shared config; and the root handoff file written by pausing work. |
| **Flat leads: one Orca chat per lane plus a thin chief lead** | Each lane lead runs GSD commands one step at a time, clears its chat between steps (its address survives), and lets GSD's own subagents do the heavy work. Orca workers are used where a different provider or a second checkout is needed. The chief lead holds no lane detail: it owns shared files, cross-lane dependencies, the queue of owner questions, merges to main, and the hand-off to the laptop for publishing and browser checks. Whether GSD's subagent spawning behaves normally inside an Orca-launched chat was not tested and should be the first thing checked. |
| **Cap concurrency by machine, not by lane count** | Start with at most three lanes building at once and one lane that only discusses and researches (it needs no test site). Give each lane a time window or a queue for whole-suite test runs. Re-enable an hourly stall check that reads worker lists and never consumes mail. Consider switching on Orca's per-terminal memory limits. |
| **Keep wave parallelism and executor worktrees off at first** | Lanes already multiply load; in-lane parallelism can be turned on per lane later. |
| **Spread cost** | Keep the stronger model for planners; send research and verification agents to cheaper tiers with a `models` block; use Codex for outside reads and, after the upgrade, for selected plans, since the record says Codex allowance is the spare one and the Claude week the scarce one. |

### Candidate lanes and their dependencies

The six areas below recur across the roadmap, the earlier lane rosters, the register's sections and the todo names. The couplings in the last column are from the files unless marked as the notes' reading.

| Lane | Covers | Open work on record | Depends on |
|---|---|---|---|
| 1. Funds, voting and roles | Sign-in with a wallet, group funds, voting, gas sponsoring and the relayer; phases 19, 21, 25, 25.1 | Release and live vote run; "payment links to a decision" not built (audit HIGH); three paused cards; "one way to spend" unruled | Lane 2 (roles and kinds); a lawyer's read for money in and out |
| 2. Group kinds, templates and roles architecture | How kinds, roles and per-group features are modelled; phase 25.3 | Four unruled architecture questions; per-template wording; 11 plans never executed; three templates landed on 11-20 unreviewed against these questions | The owner's rulings; facts from lane 1 (the fund is attached to a group; joining a group queues a role on chain) |
| 3. Platform, privacy and export | Platform module, events, messages, export and backup; phases 20, 22.2 | Export cards with 6 HIGH findings; a leaver's-pages conflict | Lane 2 for which roles may read private groups |
| 4. AI indexing and cited answers | Indexing, document import, the assistant; phases 22, 22.3, 21.1 | Citation card; an empty-answer fallback; the treasury-aware assistant | Lane 1 for the treasury-aware assistant; lane 3 for privacy bounds on indexing (the notes' reading) |
| 5. Sign-up, provisioning and hosting | The sign-up app, provisioning scripts, deployment; phases 23, 23.1, 24 | Hosted end-to-end run; items waiting on the owner, the hosting server and the lawyer | Lane 2 (sign-up creates the starting groups a kind defines, the notes' reading); lane 1 (sign-in method depends on funds being on) |
| 6. Demo content and landing | Demo packs, brand, landing page; phase 22.1 | Two tours; a demo conflict; home-page wording that contradicts funds rulings (audit HIGH) | Lanes 1 and 2 for what may truthfully be claimed and shown |

Read as a dependency order, this gives a sequence, not six simultaneous starts. **Lane 2 comes first and is discuss-and-research only**: it writes the end state for all kinds of group and tests it on paper against very different groups, as the process instruction recorded beside the owner's 11-23 remarks asks, and its numbered decisions then feed lanes 1, 3, 5 and 6. Lanes 3 and 4 are the least coupled and could build beside it, and the 11-18 shape already grouped them (with demos) as "the site and demos", so they can be one lane if capacity is short. Lane 5 can progress on hosting work that does not touch starting groups. Lane 1 would hold to work the open questions do not touch until "one way to spend" and the roles mapping are ruled. Lane 6 is light until wording and demo rulings are settled. The shared platform module spans lanes 2, 3 and 6 and its internal boundaries were not mapped, so that is the most likely place for two lanes to edit the same files.

### Decisions that remain the owner's

| # | Item |
|---|---|
| 1 | Already decided, listed for the record: GSD comes back and is used in full (the owner, 2026-11-23). What remains his under this item is only the shape of the setup, items 2 to 6. |
| 2 | Whether to upgrade to 1.23.0 and restructure the planning folder into workstreams, after a rehearsal on a copy. |
| 3 | The lane set, how many build at once, and which machine and AI allowance each uses. |
| 4 | Lead structure: a lead per lane with a thin chief, one lead overall, or nested. |
| 5 | How much he is in the discuss step: assumptions mode with mockups is proposed; interview and fully automatic are the alternatives. |
| 6 | Whether `mode` stays at yolo, given that it can pass over a missing discuss step. |
| 7 | The four architecture questions (group kinds, roles mapping, per-group features, one way to spend), the three open conflicts between rulings, the 24 open questions and the 11 sign-in assumptions. |
| 8 | What happens to the paused work: nine in-flight cards with unpushed commits, the unmerged 162-row register, the running test sites, and 26 worktrees whose deletion needs care. |
| 9 | The outside-review rule: which providers, and whether the 11-13 publish bar becomes the loop's fixed exit. |
| 10 | Whether job cards survive beside GSD for small work or are replaced by GSD's quick commands. |
| 11 | Gate dates and the first-pilot target, which are the lead's working assumptions today. |
| 12 | Anything involving spending, real money, legal questions, public promises, stable releases and credentials. The job card template lists these as not delegable, and the owner excepted spending, real money and public promises from what the lead may approve. |

## Conclusion

The research changes the question. It began as "one roadmap or several lanes" and the evidence says the lane count was never what held the product back: six lanes on the night of 11-12 produced hundreds of commits and no change to the demo sites, and ten job-card workers on 11-20 did land visible features but with work that contradicted recorded rulings, while the phases that went through GSD's whole loop are the ones with a verification file to show for it. What was missing was the front of the loop. Discussion logs exist for five phases, outside plan review ran for one, and the rulings that should have steered the work sat in files no command was required to read. Seen that way, specialty lanes and a return to GSD are the same proposal: a workstream is a lane whose every phase has to pass through discuss, and discuss is where an "all kinds of group" architecture gets decided before code is cut to fit one pilot.

Two things are new relative to the earlier attempts and both lower the risk. The tooling gap has a known size: most of what made multi-lane GSD unsafe on the installed version is fixed four minor versions on, and the four problems still open upstream are each avoidable by a convention this project already half-follows. And the machine limit has a measured upper bound: four lanes running whole test suites filled the desktop, which is why this report proposes three building lanes and not six; three is a proposal below that bound, not a tested figure. The untested parts are named in the text above and are small enough to try on a copy before anything is committed: the workstream migration on this repository, GSD subagents inside an Orca chat, and feeding the rulings register to discuss.
