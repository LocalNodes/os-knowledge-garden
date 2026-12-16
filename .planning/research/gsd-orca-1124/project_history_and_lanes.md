# Project history: GSD use, parallel lanes, the 11-20 change, and the current state (read 2026-11-23)

Source key used in the citations below (all read-only; nothing was changed):

- **HUB** = `desktop-dev:~/hub/fresh3.git`, branch `main` at commit `55f45b29` (2026-11-20 05:32 -0700), read with `git show main:<path>`. This is the current source of truth for roadmap, phases and modules.
- **LEAD** = `desktop-dev:~/Code/localnodes/lead-handoff/` (the desktop lead's working notes, last written 2026-11-20/21).
- **LAPTOP** = `/Users/proofoftom/Code/os-decoupled/fresh3/` (checkout HEAD `899dac49`, 2026-11-06; its ROADMAP.md and STATE.md are older than HUB and were not used for status).
- **MEM** = `/Users/proofoftom/.claude/projects/-Users-proofoftom-Code-os-decoupled-fresh3/memory/` (the orchestrator's memory notes; each is dated in its text).

The owner's remarks are paraphrased, not quoted. Everything here is a record of what the files say; nothing is a recommendation.

## Roadmap: milestones, phases, status, and which phases have GSD artefacts

### Takeaway

The roadmap on HUB is one file with four milestones; v4.0 (phases 19 to 36, with 37 a placeholder) is the live one, re-cut on 2026-11-12 into three gates toward ETHBoulder (mid-February 2027 working date) and re-aimed on 2026-11-20 at a local crypto meetup as first pilot. Phases 19, 20, 21, 22 and 22.1 ran close to the full GSD cycle (CONTEXT, RESEARCH, PLAN, SUMMARY, VERIFICATION). Phases 23 and 25 have dozens of plans and summaries but no VERIFICATION file; 25.3 has a complete discuss/plan artefact set and zero summaries; 23.1 has plans but no CONTEXT or RESEARCH. STATE.md has not been maintained since 2026-11-05 and parts of the roadmap progress table are stale.

### Cited Findings

- Milestones: v1.0 "AI Knowledge Gardens", phases 1-11, shipped 2026-03-02; v2.0 "LocalNodes-as-a-Service", phases 12-17, "paused at 82%" (2026-03-04), with 16-02 and 17 absorbed into Phase 23; v3.0, phase 18 shipped and 19-25 superseded (closed 2026-11-03); v4.0 "Safe Group OS → Standard DAO", phases 19-36, started 2026-11-03. (HUB `.planning/workstreams/v4/ROADMAP.md`; HUB `.planning/MILESTONES.md`)
- v4.0 phase status as the roadmap states it (HUB `.planning/workstreams/v4/ROADMAP.md`):
  - 19 SIWE hardening / WaaP sign-in / threat model: complete 13/13 (2026-11-05).
  - 20 Production baseline: complete 7/7 (2026-11-06).
  - 21 Real Safe reads: complete 47/47 (2026-11-08), "47 plans in 29 waves".
  - 21.1 Treasury-aware assistant: inserted, plans TBD.
  - 22 Document importer and cited answers: 33/33 plans ticked; progress table says "Verified (merge review)"; the phase-list checkbox is unticked.
  - 22.1 Brand: 19 plans; 22.1-19 (plain words) open.
  - 22.2 Open Social 13.1: 22.2-17 and 22.2-18 unticked.
  - 22.3 Labelled extra answers: inserted, TBD.
  - 23 Self-serve onboarding: 42 plans listed; open 23-22 (hosted end-to-end run), 23-23 (hard paths live plus lawyer gate), 23-42 deferred. The progress table still reads "1/30 In Progress".
  - 23.1 Pilot readiness: inserted 2026-11-12; table reads "0/TBD Not started".
  - 24 Rung 1 gate: TBD.
  - 25 Governance: 27/29; open 25-28 (release) and 25-29 (live judge run); described as "two lanes (relayer 25-04–25-10, Drupal 25-11–25-26)".
  - 25.1 Money in and out: TBD ("run /gsd-discuss-phase 25.1, research first").
  - 25.2: placeholder. 25.3 Group templates: placeholder text "run /gsd-discuss-phase 25.3 first"; order changed 2026-11-11 to ship before 25.1.
  - 26-36: not started. 37: placeholder.
- The roadmap's own execution-order note: "Rung 1: 19 → 21 on the critical path; 20, 22 (design contract first) and 23 in parallel lanes; all join at 24 (gate)." and "parallel lanes only where the work is naturally independent". (HUB `.planning/workstreams/v4/ROADMAP.md`)
- "Parked until after Gate C": phases 26-31, 33-36, 37; phase 32 "mostly delivered" by export and backup, remainder with Gate B; a "Gatherings" phase after Gate A is recorded as the orchestrator's decision. (HUB `.planning/workstreams/v4/ROADMAP.md`)
- Artefacts per phase directory on HUB main (counted from the file tree; HUB `.planning/workstreams/v4/phases/`):

| Phase | CONTEXT | DISCUSSION-LOG | RESEARCH | UI-SPEC | PLAN / SUMMARY | VALIDATION | VERIFICATION | Other |
|---|---|---|---|---|---|---|---|---|
| 19 | 1 | 1 | 1 | - | 13 / 13 | 1 | 1 | 4 REVIEW files, UAT, SECURITY |
| 20 | none | - | 1 | - | 7 / 7 | 1 | 1 | |
| 21 | 1 | - | 1 | 1 | 47 / 47 | 1 | 1 | 1 ORCH file, 1 RULINGS file (555 files in dir) |
| 21.1 | - | - | - | - | - | - | - | README only |
| 22 | 1 | - | 1 | 1 | 33 / 33 | 1 | 1 | 6 REVIEW |
| 22.1 | 1 | - | 1 | 2 | 19 / 19 | 1 | 1 | UAT, SECURITY, 3 REVIEW, 2 ORCH, RULINGS |
| 22.2 | 2 | 1 | 2 | - | 31 / 26 | 2 | 1 | `22.2-ORCH-LIVE.md`, RULINGS |
| 23 | 1 | 1 | 1 | 1 | 47 / 41 | 1 | none | 5 REVIEW, 3 ORCH, 2 RULINGS |
| 23.1 | none | - | none | - | 11 / 0 | - | - | `.continue-here.md` |
| 24 | - | - | - | - | - | - | - | `24-GATE-PREP.md`, `24-ORGANIZER-PACKET-DRAFT.md`, two replay txt files |
| 25 | 1 | 1 | 1 | 1 | 32 / 27 | 1 | none | `25-REVIEWS.md`, ORCH, RULINGS-1108, TOM-ASKS |
| 25.1 | - | - | - | - | - | - | - | `25.1-DESIGN-QUESTIONS-TOM-1109.md`, `25.1-PROVIDER-RESEARCH-1109.md` |
| 25.3 | 1 (+ draft, review) | 1 | 1 | 1 | 11 / 0 | 1 | - | PATTERNS, PLAN-CHECK, CANVAS.html, TOM-ASKS, TOM-ANSWERS-1112, ORCH-INBOX |

- Other planning stores on HUB main: `.planning/quick/` about 20 `/gsd-quick` task directories dated 261111 to 261113; `.planning/todos/pending` 155 files and `todos/done` 18; `.planning/cards/` six card CONTEXT files (boulder-tour, coop-demo-queue, decision-link, meetup-kind, practice-fund-tour, public-fund-view); `.planning/wiki/` (raw 97, concepts 46, entities 24, queries 6). (HUB file tree)
- STATE.md frontmatter: `last_updated: "2026-11-05T19:44:37.696Z"`, `stopped_at: See each phase directory .continue-here.md`, `current_phase: "21, 22, 22.1 (parallel)"`, 55 of 102 plans complete; body says "per-session STATE verbs are paused to avoid collisions (orchestrator rule, 2026-11-05)". (HUB `.planning/workstreams/v4/STATE.md`)
- 23.1 resume note: plans were to be written by the sign-up lane "with `/gsd-plan-phase 23.1`"; starting state 7 met / 18 partly / 13 not met of 38 checklist rows. (HUB `.planning/workstreams/v4/phases/23.1-*/.continue-here.md`)
- 25.3 resume note (2026-11-11): only Plan 01 tasks 1-2 (the canvas) executed; "Task 03 and all other plans stay stopped"; "Do not mark the full plan complete or edit STATE/ROADMAP." (HUB `.planning/workstreams/v4/phases/25.3-*/.continue-here.md`)
- Gate A status on 2026-11-20: "1 of 11 first-pilot rows met today" (row 2, sign-in). Rows: 1 sign-up, 2 sign-in, 3 posts, 4 events, 5 cited answer, 6 long article, 7a approver path ("works locally after the Send fix"), 7b voted path (no recorded successful vote-to-payment; live runs 12 and 14 stopped), 8 first-landing tour, 9 practice-fund tour "not built", 10 export and privacy "building". (HUB `.planning/GATE-A-STATUS-1120.md`)
- An earlier note (survey of 11-13, before the 11-20 gate table) says: "Gate A is no longer code (survey 11-13): 23.1 plans 01 and 02 are merged; 03, 04 wait on Tom; 05, 07, 09, 10 need the hosting server; 06, 11 follow 05; 08 waits on the lawyer." (MEM `orchestrator-open-items.md`, last rewritten 2026-11-13 to 11-16)
- GSD config on HUB: mode "yolo", `parallelization: false`, model profile "adaptive", workflow research / plan_check / verifier / nyquist_validation all true, `use_worktrees: false`, `review.parallel_lanes: true`. (HUB `.planning/config.json`)

### Inferences

- The artefact table suggests three tiers of GSD completeness: full cycle with verification (19, 20, 21, 22, 22.1), full front half with no closing verification (23, 25, 22.2 partly), and front half only (25.3) or plans only (23.1).
- The roadmap checkbox list, the progress table and STATE.md each tell a different story for phases 22, 23 and 23.1; the gate status table of 11-20 is the most recent status document.

### Gaps

- HUB `.planning/PROJECT.md`, the "decisions" section of STATE.md, the 25.3 CONTEXT D-numbered decisions, and the six card CONTEXT files were located but not read in detail.
- Per-plan content of open plans (23-22, 23-23, 25-28, 25-29, 22.2-17/18, 22.1-19) was not read; only their roadmap one-liners.
- No status document dated after 2026-11-20 exists on HUB; whether the nine paused cards (see the 11-20 section) have since landed is unknown.

## Earlier attempts at parallel lanes: names, scope, where they ran, coordination, problems

### Takeaway

Three different cuts of parallel work are on record: a GSD-workstreams proposal of 2026-11-05 (treasury / knowledge / brand), the lane roster that actually ran from 11-06 to 11-19 (one Claude lane per phase plus two Codex lanes, in Herdr panes on the desktop, coordinated by a laptop orchestrator through inbox files), and the lead's 11-18 recommendation of one lead with three lanes by kind of work. The recorded problems are consistent across sources: STATE.md collisions, lost or unanswered messages, idle lanes, context cost of long sessions, test-suite contention, review rounds that did not converge, and a night where six lanes produced hundreds of commits and no visible product change.

### Cited Findings

- **Cut 1, proposed 2026-11-05.** "agreed with Tom 2026-11-05": the next batch "starts as GSD workstreams, one per area, so each keeps its own STATE, ROADMAP and REQUIREMENTS". Table: `treasury` (21.1 then governance 25 onward, Mac), `knowledge` (22.2, Linux desktop), `brand` (22.1 follow-ups, Mac). Start with `/gsd-workstreams create <name>` then `/gsd-autonomous --only N --ws <name>`. "The milestone ROADMAP.md stays the single view of cross-phase dependencies." (HUB `.planning/PARALLEL-NEXT.md`)
- **STATE.md collision rule (2026-11-05).** Lanes must not run `state.advance-plan`, `state.record-session`, `state.update-progress` or hand-edit STATE.md; they may run `roadmap.update-plan-progress <phase>` and `add-decision --phase`; the resume point lives in `.planning/workstreams/v4/phases/<phase>/.continue-here.md`. Reason given: "Concurrent sessions collided on STATE.md (Phase 22 reported it, commit 44d3c2f)". (MEM `concurrent-phases-state-md-rule.md`)
- **Move to the desktop (2026-11-06).** Lanes moved to `desktop-dev` after the laptop "virtually locked up"; working repo `~/Code/localnodes/fresh3-work`, module repos under `repos/`, bare hubs in `~/hub/`, one DDEV project per lane (fresh3-desk, fresh3-a11y, fresh3-p21, fresh3-e2e, siwe-beta9, fresh3-p222); Herdr workspace w6 with tabs Planning (p25-plan, p23-plan, p222-plan) and Build (p21-build, p22-build, p19-build). (MEM `desktop-workspace.md`)
- **Cut 2, the roster that ran.** Pane to folder on 11-11: `w6:p8` Phase 25 in `fresh3-p25`; `w6:p9` Phase 23 in `fresh3-p23`; `w6:pF` Phase 22.2 in `fresh3-p222`; `w6:pG` Phase 22.1 in `fresh3-p21b`. (HUB `.planning/ORCHESTRATOR-HANDOFF-1111.md`) Later the same day: Claude lanes p25, p23, p222, p221 and Codex lanes sol1, sol2 ("Sol 6.1, sandboxed, no Docker, no push"); "Claude reviews Codex work; Codex never reviews its own". (LAPTOP `.planning/ORCHESTRATOR-HANDOFF-1111B.md`) By 11-13 to 11-16 the roster was p25 (governance), sol1 (Codex), sol2 (Codex, documents only), p222 (22.2 and demo sites), p221 (brand, 22.1), p23 (sign-up). (MEM `orchestrator-open-items.md`)
- **Coordination protocol.** Lane questions go in `.planning/workstreams/v4/phases/<NN>-*/<NN>-ORCH-INBOX.md` as `## YYYY-MM-DD: title` with options and a recommendation; the orchestrator answers in the file as "Answer (orchestrator, date)" and then "**always** herdr-ping the pane"; owner rulings go in `NN-RULINGS-*.md` headed "TOM RULING"; a Monitor loop polled file sizes every 60 seconds; "Lanes must not touch STATE.md progress commands". (HUB `.planning/ORCHESTRATOR-HANDOFF-1111.md`) Inbox paths per lane on 11-13: p221 `22.1-ORCH-INBOX` in `fresh3-p21b`; p222 `22.2-ORCH-LIVE.md`; sol1 `25.3-ORCH-INBOX.md`; sol2 `.planning/gtm/package/PKG-ORCH-INBOX.md`. (LAPTOP `.planning/ORCHESTRATOR-HANDOFF-1113.md`)
- **What the orchestrator passed up.** Product, brand, spending, legal, production-risk and publishing questions went to the owner in batches; the rest the orchestrator answered. (MEM `lane-orchestrator-routing.md`)
- **Problem: messages lost.** "Cross-session SendMessage does not reach the desktop panes (found 2026-11-08: "accepted, delivery not confirmed", and rulings were lost for hours)"; a watcher baseline bug meant "five Phase 25 entries sat unanswered that way on 11-08". (MEM `lane-orchestrator-routing.md`) "Answer every inbox and outbox entry, and ping the pane. Missed entries stalled lanes twice." (HUB `.planning/ORCHESTRATOR-HANDOFF-1111.md`)
- **Problem: idle lanes.** On 11-11, after "a lane sat idle for 100 minutes and a CI run hung for 83", the owner asked for a retro on the orchestrator's processes, to make sure that nothing sits for hours, or even minutes, again, and said he needs the orchestrator to run as a well-oiled machine. The note adds: "One lane holding several queued jobs while others idle is a stall no script sees: split the queue." (MEM `nothing-sits-idle.md`) "p222 sat idle about 5 hours on 11-16" after being told to take a fresh session. (MEM `orchestrator-open-items.md`)
- **Problem: context cost of long lane sessions.** "Resumed Opus 5.5 lanes carried 465K to 750K tokens of history into every turn; a fresh lane started from its `.continue-here.md` carried 125K"; "four lanes plus the orchestrator used about 5% of the week in 45 minutes"; inbox files "had grown to 80–460 KB, and a fresh lane spent about 70k tokens orienting". (MEM `lane-session-practice.md`) A 19-hour orchestrator session "cost about $435 and took the Fable weekly meter to 72% in 21 hours"; resume files grew to 51 KB and 102 KB, hence a rule to keep `.continue-here.md` under 8 KB. (MEM `orchestrator-usage-levers.md`)
- **Problem: test contention.** The desktop was "at load 15 of 16 cores with four lanes each waiting 30 to 75 minutes on whole suites". (MEM `lane-session-practice.md`)
- **Problem: review rounds.** "The relayer took 5 Codex rounds to converge; plan reviews keep finding money-path gaps mid-build; Tom has hit the weekly limit twice; Argon's quota ran out". (HUB `.planning/ORCHESTRATOR-HANDOFF-1111.md`)
- **Problem: the night of 11-12.** The owner observed that about 30% of the weekly usage had been spent since he went to bed, said it looked to him as though the work might be going in circles, and asked whether it was. The counts recorded: "94 outside (Codex) reads in 16 hours, 60 of them HOLD; 325 hub commits; six lanes running at once; the demo sites did not change. Three features (direct messages, the emailed sign-in link, the practice token) each took three or more fix rounds and were then switched off or parked anyway." (MEM `review-treadmill-1112.md`) Causes as the next handoff states them: "fix rounds chasing findings in rare corners, bundles too big to read in one go, and one session with a huge context woken by every event." (LAPTOP `.planning/ORCHESTRATOR-HANDOFF-1113.md`)
- **Owner pressure in the other direction (11-11).** He asked for more lanes to be started, since usage resets were coming, said he needs to see results, and asked for the features to be landed. (MEM `funds-decisions-on-for-first-pilots.md`) And on Codex lanes (11-13): he would personally give a Codex lane more work if it has none, since Codex usage resets as well. (MEM `worker-pool-1113.md`)
- **State of lane checkouts at the end of the Herdr period (11-19/20).** "Lanes: none running. The desktop rebooted on 11-19"; unmerged work sat in seven checkouts, for example `fresh3-p21b` 8 unpushed commits, `fresh3-p23` 137 uncommitted files, `fresh3-p25` 100 uncommitted and 124 unpushed, `fresh3-sol2` 82 and 9. (LAPTOP `.planning/ORCHESTRATOR-HANDOFF-1120.md`)
- **Cut 3, the lead's 11-18 recommendation** (document headed "Status: recommendation"). On "Five roadmaps, each with a lead": "Not what the speaker describes"; "Our evidence agrees: six lanes on 11-12 produced 325 commits and no change to the demo sites."; "What limits us now is not the number of lanes: the test repository's billing, the owner's open answers, and suite waits."; "**Shape to keep:** one lead; three Claude lanes by kind of work (group funds and voting; the site and demos; sign-up and hosting); the Codex pool for builds and reads. One roadmap, with each lane owning its section." (LAPTOP `.planning/research/FACTORY-FLOW-1118.md` section 7)
- **Orca period (from 11-20).** Workers started with `orca orchestration worker-start --spec-file <card>`; "Claude builds and Codex reads, or the other way round"; cards in `/home/dev/orch/cards/`; 10 workers running and 7 cards queued at the time of the note (export-scoped, first-landing-tour, phone-footer, citation-author, recipes-merge, boulder-content, suite-race, demo-mockup, send-fix read, code-health). (HUB `.planning/LEAD-HANDOFF-1120B.md`) Orca's own guide "says start about 4 workers at once at most". (LAPTOP `.planning/research/FACTORY-FLOW-1118.md` section 12)

### Inferences

- Cut 1 split by product area with a machine per area; cut 2 split by roadmap phase (one Claude lane per phase number); cut 3 split by kind of work. Only cut 2 has a record of having run for more than a day.
- In cut 2, cross-lane coupling shows up in the files as shared files (STATE.md), shared machine load (test suites), and a single orchestrator as the only message route; the sources do not record two lanes editing the same module code at once as a named problem.
- The Orca period on 11-20 ran more concurrent workers (10) than Orca's guide figure (about 4) or the lead's own "three lanes" shape.

### Gaps

- No evidence was found that `/gsd-workstreams create` was ever run: a search of the HUB main file tree for "workstream" returns no path (checked 2026-11-23), and no file read reports it. Whether it was tried and abandoned is not recorded.
- The Codex lanes' session logs were never read by the 11-18 analysis ("it covers the Claude lanes only"), and were not read here.
- HUB `.planning/ORCHESTRATOR-LOG-1111.md` exists and was not read.
- MEM `antigravity-argon.md` was excluded by instruction.

## How well GSD was used in practice: full cycle or skipped; review convergence; cross-model review; cost

### Takeaway

GSD 1.19.0 was installed in every lane checkout throughout, and its executor sub-agent did most of the building on 11-07 to 11-11, but its planning and discuss commands ran only about 20 times in ten days and its use fell to almost nothing after 11-12 despite the rule being restated. Cross-model plan review happened for Phase 19 and then drifted to Claude-only checks. The lead's own 11-18 analysis says the data does not show GSD costing time and that the most expensive night was the one with almost no plans; the retirement note of 11-20 gives "GSD's deeper steps were barely used" as a reason for dropping it. Both statements are on file.

### Cited Findings

- **v1.0 retrospective.** Worked: "Wave-based plan parallelization kept velocity high (avg 6 min/plan)"; "plan-check and verifier agents caught issues early". Inefficient: "Phase 2 VERIFICATION.md was stale from day 1"; "Several phases lacked formal VERIFICATION.md files"; "ROADMAP.md plan checkmarks got stale as work was completed outside the normal GSD flow". (HUB `.planning/RETROSPECTIVE.md`)
- **Installed but dropped out of use.** "GSD in the lanes (checked 2026-11-12): GSD 1.19.0 is installed per checkout... 72 `/gsd-*` commands... It dropped out of use around 11-10 because my inbox entries handed out loose "Job N" work, not because it was missing. Since 11-12: feature-sized work is assigned as `/gsd-plan-phase` → `/gsd-execute-phase` → `/gsd-verify-work`, fix rounds as `/gsd-quick`; the guide is hub `.planning/GSD-COMMANDS.md`". (MEM `lane-session-practice.md`)
- **The size-decides guide.** A table mapping work size to command (fast / quick / plan then execute then verify / discuss first / ui-phase / debug / pause-resume / capture / validate-secure), plus "What stays ours on top": the inbox file, lanes do not write STATE.md, the test loop, and "Nothing goes public without the outside reviewer's MERGE". (HUB `.planning/GSD-COMMANDS.md`)
- **Restated on 11-13.** "Plans go through `/gsd-plan-review-convergence`; small fixes through `/gsd-quick`. Put the GSD command in every lane start prompt and job entry. Tom has found GSD dropped twice." (LAPTOP `.planning/ORCHESTRATOR-HANDOFF-1113.md`)
- **Measured use, Claude lanes, 11-07 to 11-16** (LAPTOP `.planning/research/FACTORY-FLOW-1118.md`, "Our own numbers"):

| Day | Lane turns | GSD agents started | GSD commands | Hub commits |
|---|---|---|---|---|
| 11-07 | 3,513 | 62 | 5 | 169 |
| 11-08 | 2,848 | 103 | 3 | 559 |
| 11-09 | 1,448 | 55 | 2 | 242 |
| 11-11 | 8,788 | 44 | 3 | 612 |
| 11-12 | 21,309 | 9 | 4 | 439 |
| 11-13 | 683 | 0 | 2 | 121 |
| 11-14 | 2,742 | 14 | 4 | 144 |
| 11-15 | 2,140 | 3 | 1 | 38 |
| 11-16 | 3,821 | 0 | 2 | 53 |

- The same document's reading of the table: "GSD use fell to almost nothing after 11-12, although the rule to use it was restated on 11-12 and 11-13. Of 290 GSD agents started, 243 were the executor (a sub-agent that writes the code). The planning commands ran about 20 times in ten days."; "The data does not show GSD costing us. 11-08 had 103 GSD agents, 2,848 lane turns and 559 commits. 11-12 had 9 GSD agents and 21,309 lane turns: the night of 94 outside reads and 60 holds, where most fix rounds had no plan behind them. That fits "working without a plan cost us" at least as well as "GSD cost us"."; "Fixed cost of carrying GSD: 72 commands and 45 agent types are listed to every lane session. The agent lines alone are about 8 KB". Stated limits: Claude lanes only; sub-agent turns may be undercounted; "commits are activity, not output". (same file)
- The same document, section 2: "nothing we measured shows GSD slowing us down"; "Why I would still replace it: the rule has been restated three times and has not held. The lead hands out jobs as inbox entries, and the GSD commands sit beside that path instead of on it. We carry 117 listed commands and agents for about 20 planning runs in ten days."; "What it will not do: make us faster by itself. The fix-round treadmill and waiting on whole test suites were the slow parts". (same file)
- **Cross-model plan review.** Rule set 11-08: `/gsd-plan-review-convergence <phase> --codex --antigravity --max-cycles <n>` for new phases (25.1 and 26 first). Reason: "Phases 21–25 drifted to Claude-only plan checks. Only Phase 19 had a Codex + Antigravity plan review. Several 11-08 defects were plan gaps found mid-build: the setup stall, the nonce gap, POST-only routes, edited-page indexing loss." Circuit breaker (the owner wanted to make sure reviews do not get stuck in a review-and-fix cycle): escalate after 2 fix rounds, a repeated concern, a design change, or about 90 minutes; "On 11-08 the group_treasury fix took 5 rounds." Gemini Argon ran out of quota 11-09; the owner said a Codex pass alone is fine. (MEM `cross-model-plan-review.md`)
- **Reviewer must be another provider.** The owner asked whether a reviewer from another model or provider is usually the stronger choice; the gate is Codex or Gemini, never a Claude reviewer. (MEM `cross-provider-review-gate.md`)
- **Money-path reviews did not converge.** "Three review rounds on 23-43 each found a new corner of one rule". (MEM `lane-session-practice.md`)
- **Publish bar after the 11-12 night (11-13).** Publish on no open HIGH; below HIGH becomes a todo; one fix round plus one confirm read; the reviewer proposes the fix. Evidence given: "Of 63 follow-up reads: about 107 findings fixed, 43 only partly, 13 not, about 18 new ones inside fix code". (MEM `publish-bar-and-review-shape.md`)
- **Phase growth.** "Phase 23 grew to 44 plans and Phase 25 took over twice its estimate, largely through review rounds on rare corners"; on one such corner the owner said it seemed very rare, perhaps a rabbit hole to revisit later. (MEM `pilot-grade-before-launch-grade.md`)
- **Discuss step actually used.** DISCUSSION-LOG files exist for phases 19, 22.2, 23, 25 and 25.3 (HUB file tree). The 25.3 directory also holds a design canvas (`CANVAS.html`), `TOM-ASKS` and `25.3-TOM-ANSWERS-1112.md`. (HUB `.planning/workstreams/v4/phases/25.3-*/`)
- **GSD side effects noted.** "GSD's Antigravity installer quietly wrote `~/.gsd/defaults.json`". (HUB `.planning/ORCHESTRATOR-HANDOFF-1111.md`) Background GSD jobs needed `worktree.bgIsolation: "none"` to write `.planning/` on main. (MEM `bg-isolation-gsd-fix.md`) The `.env` read block was a GSD hook. (MEM `gsd-plan-review-convergence-rule.md`)

### Inferences

- What ran was mainly GSD's execute half (243 of 290 agents were executors); the discuss, plan-review-convergence and verify halves ran rarely after Phase 22.
- The two phases without a VERIFICATION file (23, 25) are the same two the sources name as having grown through review rounds.
- Counts differ between sources and were not reconciled here: 325 hub commits for "the night of 11-12" (16 hours) against 439 in the per-day table for 11-12; the GSD rule "restated three times" (FACTORY-FLOW) against GSD "found dropped twice" (handoff 11-13). The windows and what is being counted differ.

### Gaps

- No per-phase token or dollar cost of GSD steps was found; the only GSD cost figure is the 8 KB of agent listings per session.
- Whether `/gsd-plan-review-convergence` was ever run after the 11-13 restatement was not established from a log; the table shows 0 to 14 GSD agents a day after 11-12.
- Codex lane use of GSD (if any) is unmeasured.

## The 2026-11-20 change: what replaced GSD and what went wrong after

### Takeaway

On 2026-11-19 the owner chose Orca as the daily tool; on 2026-11-20 he said to drop GSD and write the card template with those six rules. Lanes became Orca workers started from one-page job cards by a single lead on the desktop; Herdr, the watcher and the inbox files were retired. Within the same day the owner said earlier plans, decisions and designs were being worked around or ignored, and that he missed GSD's discuss step; a rulings register and an "assumptions pass" were added to the card template in response; an audit found shipped or in-flight work contradicting recorded rulings; and all work was paused the same night with nine cards in flight.

### Cited Findings

- **The lead's recommendation before the decision (11-18).** Drop: "the discuss phase, phase folders, the 45 agent types, executor sub-agents." Keep on a job card: goal, "done means" as commands, out of scope, risks; an outside read of the card; build; one outside read of the code; one fix round; check against the goal. On the discuss phase: "Its job is to pull the owner's decisions forward. We already do that better with a canvas and the question dialog. Drop it." Listed as the owner's decision: "Replace the 11-13 "plans go through GSD convergence" rule with the job card." (LAPTOP `.planning/research/FACTORY-FLOW-1118.md` sections 2, 5 and "Decisions that are the owner's")
- **The decision.** Retired. On 2026-11-13 Tom required plans to go through GSD's plan-review-convergence (he had twice found GSD quietly dropped). On 2026-11-20, after an inventory of what GSD provided, he said to drop GSD and write the card template with those six rules. **Why:** fewer moving parts; Orca does the worker tracking; GSD's deeper steps were barely used. He cares that research is not lost; he called it one of the most important stages. (MEM `gsd-plan-review-convergence-rule.md`)
- **The six rules (first card template).** (1) one commit per task, stop on a design change; (2) rerun earlier tests before done; (3) threat check on money, privacy, sign-in; (4) the lead keeps roadmap progress current; (5) say what the person sees and name the rejected option; (6) research is a sized step. "This replaces the GSD plan steps from 2026-11-20; the roadmap and phase files stay as plain files." (LAPTOP `.planning/JOB-CARD-TEMPLATE.md`)
- **Tooling change recorded the same day.** "Lanes run as Orca workers; Herdr, the lane watcher script and the per-lane inbox files are retired for LocalNodes"; "No polling. Orca wakes the lead"; an hourly hung-worker automation; "GSD is dropped (the owner, 11-20)... CodeGraph and Graphify are removed from both machines." Also: "The owner said on 11-19 that the last week was mostly review loops and tooling, not product. Report one number a day first: features that became visible on a demo site." (LAPTOP `.planning/ORCHESTRATOR-HANDOFF-1120.md`; MEM `orca-daily-tool.md`)
- **Owner's role narrowed (11-20).** He asked whether he has to be involved, and said he wants to be in the loop as little as possible; he would like to be around for design decisions, meaning how the look and flow of things will be, mostly by reviewing design mockups, which seems easiest for him. (MEM `tom-loop-design-only.md`) And: messages from the laptop lead count as his go-ahead from now on, unless the matter is spending, real money or a public promise. (HUB `.planning/LEAD-HANDOFF-1120B.md`)
- **What went wrong, as the owner put it (11-20).** Previous plans, decisions and designs were now just being worked around or ignored; the lead was taking the quickest way to the finish line, and the work was losing some of its polished touch and consideration. Examples recorded: practice money was re-asked though ruled on 11-11; the approver payment was reported as working although an 11-12 ruling says each payment links to a decision. Cause as the note states it: "The memory index holds pointers, not the rulings, and cards were cut from the Gate A table alone." (MEM `check-prior-rulings-before-cards.md`)
- **Owner on the discuss step, later on 11-20.** Added 2026-11-20, later: Tom also misses GSD's discuss step; he said it really helped surface and iron out assumptions, and that he is not convinced by the current unstructured approach... if he asks for GSD back, that is his call to make and not one to argue. (MEM `check-prior-rulings-before-cards.md`)
- **Card template, second version (same night).** Adds a required section "What was already decided and designed here" ("A card without this section is not dispatched"; cite rows of `.planning/RULINGS-REGISTER.md`, `*TOM-ANSWERS*`, CONTEXT, UI-SPEC and canvases); a mockup rule (start from the real screen, mark changes "New"); an "Assumptions pass (feature cards only)" done by someone other than the builder, one round of about 15 minutes, with answers "D-numbered like the old phase CONTEXT.md, committed to hub `.planning/cards/<card>-CONTEXT.md`"; build rules on reuse and on install-time config; rule 7 "Reuse first (on trial for a week of cards from 2026-11-20...)". (HUB `.planning/JOB-CARD-TEMPLATE.md`; LEAD `JOB-CARD-TEMPLATE.md`)
- **Audit of work against rulings (11-20).** Five passes; top items: the live home page says "No single person holds the purse" and "The money moves only when the approvers your group chose sign off", recorded as neither being true (HIGH); "your rule that a payment links to a decision is not built... today approvers can pay any amount with no decision" (HIGH); demo mockup and proposed landing wording contradicting funds rulings (HIGH); practice-fund tour words (MEDIUM). Also: a passed proposal executes through the Reality module "without collecting fresh owner signatures", while Safe owners can still sign elsewhere; ruling G4 is contradicted by a test on main; `TOM-GATE-ANSWERS-1113.md` holds no answers ("His 11-13 gate answers still could not be checked"). A table sets 13 work items against register rows as follows / skips / contradicts. (LEAD `RULINGS-AUDIT-1120.md`)
- **Open conflicts between rulings (11-20).** Network names on screens (F14 of 11-05 against W1 of 11-20); a leaver's own pages (G4 against `HousePrivateContentAccessTest.php:231-244` on main); the Boulder demo (DC4 retire against DC7 keep). (LEAD `RULINGS-CONFLICTS-1120.md`)
- **Pause.** "All work is stopped until the owner resumes. No new dispatches, merges, pushes, releases, slices, live runs, deploys or publishing." Nine cards in flight with work-in-progress commits not pushed: export-scoped (6 HIGH, in a fix round), export-off, voted-fund-refusal ("Code and tests written; NOT yet green"; "Mismatch to check: the card FILE still says "refuse all direct payments"; the small-payment amendment was sent by message"), approver-asset-choice, waap-proof-fix ("Needs a decision"), departed-author, citation-author, boulder-content, rulings-register ("Not landed"). Nine DDEV test sites still running. (LEAD `PAUSED-1120.md`)
- **What did land that night.** "Landed on hub main tonight (`bec3d03e` to `55f45b29`, 44 commits)": signed-out home page, the Send fix, a test bootstrap fix, first-landing tour on demo packs, three community templates, phone footer fix; documents: job card template, Gate A status, roadmap re-cut, the register at 161 rows, six card CONTEXT files. "Never done tonight, by design: No public slice, no public pull request, no live run 15, no module release, no demo redeploy." (LEAD `PAUSED-1120.md`)
- **Waiting on the owner at the pause.** Mockups; `OWNER-QUESTIONS-1120.md` (24 questions across Boulder demo, decision link, practice-fund tour, meetup kind, co-op demo, empty screens, promises); three rulings conflicts; sign-in card assumptions (11 not decided). (LEAD `PAUSED-1120.md`; LEAD `OWNER-QUESTIONS-1120.md`)
- **Incident.** "The 11-20 delete orphaned linked worktrees. Nothing was lost". (HUB `.planning/LEAD-HANDOFF-1120B.md`)

### Inferences

- The 11-18 document recommended dropping the discuss phase on the ground that a canvas and question dialog did its job; the owner's later remark on 11-20 names the discuss step as the thing he misses. These two positions are both on file and are not reconciled in any document read.
- The assumptions pass and the "already decided" section of the second card template reproduce two functions of the GSD discuss phase (D-numbered decisions; reading prior context) without the GSD commands.
- The card for voted-fund-refusal differing from an amendment sent by message is a recorded instance of a decision living outside the card file.

### Gaps

- The "inventory of what GSD provided" that preceded the owner's decision was not found as a file.
- No document dated after 2026-11-20/21 was found on the desktop; there is no evidence that the pause was lifted or that the nine in-flight cards were resumed.
- The HUB and LEAD copies of `LEAD-HANDOFF-1120B.md` differ; the differences were not itemised.
- The owner's answers to the 24 questions and three conflicts were not found.

## The rulings register: organisation, size, and what the files say about how planning consumes it

### Takeaway

The register is one table of 161 rows on HUB main (a later, unmerged branch has 162 plus amendments), one row per ruling, grouped into eleven areas with letter prefixes, each row carrying a paraphrase of what the owner said, date, source file and a build status. It lists conflicts without resolving them and states which sources were not read in full. The only consumption rule on file is the card template's: a card must cite register rows in a required section, and an assumptions pass writes D-numbered answers to a per-card CONTEXT file.

### Cited Findings

- Header: "One row per ruling, grouped by area"; columns `# | Ruling | What the owner said (paraphrased) | Date | Source | Status`. (HUB `.planning/RULINGS-REGISTER.md`; LEAD copy is identical to HUB main)
- Areas and row counts on HUB main: Sign-in 10 (S), Groups and privacy 12 (G), Events 3 (E), Library and assistant 10 (L), Decisions 16 (D), Funds and payments 30 (F), Sign-up and setup 13 (U), Export 5 (X), Wording and audience 20 (W), Demo content 9 (DC), Hosting and release 33 (H). Total 161. (same file)
- "Of these, 7 are lead or orchestrator rulings (G11, F20, F21, F22, F23, X4, H1; G12 is a tentative idea, not a ruling)"; "The rest are the owner's." (same file)
- "Where two rulings conflict, both are listed and marked **CONFLICT**; this register does not pick." The conflicts table on main lists five (real money, network names, leaver's pages, demo addresses, approver payments without a decision); the later LEAD file lists three remaining. (same file; LEAD `RULINGS-CONFLICTS-1120.md`)
- Status vocabulary: built and tested / built, untested / planned, not built / superseded by / standing / open / done. (same file)
- Provenance: built from hub main `251484e6`, the laptop memory notes (85 files, 24 rows) and a sweep of todos (16 rows); a "Not read in full" list says, among others, that phase CONTEXT.md and UI-SPEC files were searched for the owner's words only. (same file)
- Unmerged: the pause note lists branch `rulings-register` at `16af8276` "(162 rows, 3 conflicts)" and names later commits `00e9aba9`, `fd719bee` with amendments including D17 (a money decision always needs an amount) and small payments off by default; the same note marks it "**Not landed**". The branch itself was not read. (LEAD `PAUSED-1120.md`)
- Consumption rule: the card template's required section "What was already decided and designed here" cites register rows, `*TOM-ANSWERS*` files, CONTEXT, UI-SPEC and canvases; "A card without this section is not dispatched". Assumptions-pass answers are "D-numbered like the old phase CONTEXT.md, committed to hub `.planning/cards/<card>-CONTEXT.md`". (HUB `.planning/JOB-CARD-TEMPLATE.md`)
- Standing instruction in memory: search the hub and the register "before any card, ruling or question". (MEM `check-prior-rulings-before-cards.md`)

### Inferences

- The register's area prefixes (S, G, E, L, D, F, U, X, W, DC, H) are a product-area cut made independently of phase numbers; phase CONTEXT files hold D-numbered decisions per phase that the register covers only where the owner's words appear.
- A GSD discuss phase that read only the register would not see decisions recorded solely in phase CONTEXT or UI-SPEC files, given the register's own "Not read in full" caveat. This is an inference from the caveat, not a statement in any file.
- The "D" prefix is used twice in the project: register area "Decisions" (16 rows on main; D17 exists only on the unmerged branch) and D-numbered decisions inside phase and card CONTEXT files.

### Gaps

- No file describes how a GSD `discuss-phase` run should load the register; the register post-dates GSD's removal by hours.
- Per-status row counts (how many rows are "planned, not built" and so on) were not tallied.
- The content of the 162nd row and the amendments on the unmerged branch was read only as summarised in `PAUSED-1120.md`.

## Open architecture questions raised 2026-11-21 to 2026-11-23

### Takeaway

The owner said on 11-23 that the build had become too specific to the first pilot group and that architecture for all group kinds must be considered before more is built. Four questions are recorded as open and his to rule, with nothing built: how group kinds are modelled, how roles map between Hats and site/Group roles, which features are per group, and whether there is one way to spend. Several older open questions (per-template wording, nesting groups, the three rulings conflicts, WaaP-only sign-in scope) sit beside them.

### Cited Findings

- Owner, 11-23: this seems like important architecture to get right, and the build may have veered into being a little too specific for the initial pilot group; all possible group types need to be considered as it is built. He also said to look down the road at the feature-complete implementation rather than build stepping stones. (MEM `architecture-for-all-group-kinds.md`)
- **Group kinds.** One Open Social group type with a kind per group, or separate Drupal Group Types per kind. The owner asked whether different group types will certainly have different roles. The lead's recorded recommendation was one type plus per-group feature switches and a clone spike; not ruled. (same file)
- **Roles.** Hats roles to match site and Group roles; the owner described the fixed member plus proposer hat tree as somewhat opinionated; a template would give each kind its structure (RaidGuild's 98-hat tree is the cited example). (same file)
- **Features per group.** A fund tab everywhere is acceptable to the owner as close to core; a Shop tab on every group is not. (same file)
- **One way to spend.** The owner asked whether one is not just a better version of the other. (same file) Related standing ruling: record consensus plus a separate money vote now; capped blockable payments later; never unlimited; 11-20 hybrid: below a group-set limit signers may pay, above it a linked decision or passed vote is needed; the allowance is off by default; a money decision always needs an amount; on-chain enforcement (a signer guard) is a launch gate. (MEM `consensus-payments-ruling.md`)
- **Verified facts recorded with the questions.** Open Social 13.1.0 ships one group type plus two course types and offers `hook_social_group_types_alter` and `hook_social_group_settings_alter`; about 15 non-test Open Social files compare literally against `flexible_group`; in the project's own modules 12 code files name it (48 tests, 5 config); the Fund is a Group relation plugin; voting rules reference the fund's Safe, so there is no vote without a fund; Fund and Votes tabs show by permission; approvers are Safe owners; voters and proposers are hats read from chain; joining a group queues the member hat. (MEM `architecture-for-all-group-kinds.md`)
- **Process instruction recorded with them.** "before any card touching kinds, roles, templates or per-group features, do a research-and-discuss pass that writes the end state and tests it on paper against very different groups (co-op house, market vendor, maker space, meetup, guild, giving project)". (same file)
- **Per-template wording (owner, 11-20).** He said some of the copy seems very specific to co-op houses, like "This house only", and asked whether this is a module that will be used by all templates or whether the copy changes per group template. Options recorded: neutral wording or per-template nouns. (LEAD `RULINGS-CONFLICTS-1120.md`)
- **What a site is.** One site is one organisation or a network of like groups; the Subgroup module could nest groups but is not installed ("we don't nest groups today"); the owner said not to rule things out; pricing and moving a group between sites are open. (MEM `umbrella-community-house-groups.md`)
- **Sign-in scope.** Owner, 11-20: probably only allow sign-in through WaaP; sites with funds off keep password sign-in. (MEM `waap-only-sign-in-where-funds-on.md`)
- **Related pending todos on HUB.** `LAUNCH-GATE-signers-cannot-pay-around-vote`, `gentle-defaults-for-kinds`, `community-recipes-setup-wizards`, `member-hat-auto-grant-contract`, `umbrella-community-and-market`, `25-3-village-variant-after-house`, `refactor-install-order-config-coupling`, `refactor-payment-provisioning-state-across-repos`. (HUB `.planning/todos/pending/`)

### Inferences

- The four open questions all fall across the boundary between Phase 25 (governance, built with a fixed hat tree), Phase 25.3 (group templates, planned for the co-op house first, zero plans executed) and the 11-20 "three community templates" that landed on main.
- The "one way to spend" question touches the same code as the HIGH audit finding (approvers can pay with no decision) and the paused voted-fund-refusal card.

### Gaps

- No ruling on any of the four questions was found; no research or discuss document for them exists on HUB or in LEAD.
- The clone spike mentioned in the lead's recommendation has no file.
- What the three community templates merged on 11-20 actually contain (kinds, roles, wording) was not read.
- `architecture-for-all-group-kinds.md` is present in the memory directory but is not listed in the memory index file.

## Deadline and goals

### Takeaway

There is no promised date. The working target is the next ETHBoulder, assumed mid-February 2027 by the lead, reached through three gates. The first pilot changed on 2026-11-20 from a housing co-op to a local blockchain meetup group; the co-op stays as a demo and second pilot kind. The owner's standing preferences are visible product on demo sites, pilot-grade before launch-grade, and minimal involvement outside design.

### Cited Findings

- Owner, 11-12: he wants this in the hands of all local Boulder people at the next ETHBoulder, if it happens, and asked the lead to own and rearrange the roadmap into whatever graph of plan makes sense. The date is the lead's assumption (whether ETHBoulder will happen is up in the air); "The targets below are the orchestrator's, not promises". (HUB `.planning/workstreams/v4/ROADMAP.md` "Path to ETHBoulder"; MEM `roadmap-ethboulder-goal.md`)
- Milestone v4.0 itself: "no fixed deadline since 2026-11-03, quality over speed". (HUB `.planning/workstreams/v4/ROADMAP.md`)
- Gates: A "A co-op can be invited" (end of November 2026; 38 checklist rows = 28 invitation + 10 practice-fund; Phase 23.1); B "Three pilots live on it" (mid-January 2027); C "Boulder at ETHBoulder" (mid-February 2027: sign-ups open, phone sign-up in five minutes, a Boulder page, fifty sites). (HUB `.planning/workstreams/v4/ROADMAP.md`)
- Change of first pilot (11-20): new Gate A is that a local crypto meetup can be invited (organizer signs up; members sign in by wallet or email; posts and events; a cited assistant answer; a shared fund with a voted proposal moving money on a test network; export and privacy basics). "The co-op is not dropped". "Job cards name a row of that table." (HUB `.planning/workstreams/v4/ROADMAP.md`; HUB `.planning/GATE-A-STATUS-1120.md`)
- Owner, 11-20: he was thinking of piloting with a local blockchain meetup group he is in (name withheld until the group agrees), and probably not approaching a housing co-op first; on the co-op demo, he noted that most of it was already built. (MEM, the first-pilot note)
- Dependency graph in the roadmap: email sign-in (22.1), fund creation with no member fee (25), sign-up makes starting groups (23), site staff cannot read private groups and house decisions (25.3), shared pages, messages, export and backup (22.2) feed Phase 23.1, then Phase 24, then Gate A; Gate B needs templates and recipes (25.3), money in and out (25.1, lawyer first), moving a group, and a self-host guide; Gate C needs open sign-ups, use-case pages, a Boulder page, fifty-site capacity and phone sign-up. (HUB `.planning/workstreams/v4/ROADMAP.md`)
- Goal order after the 11-12 night: publish and rebuild demos; a live fund-and-vote test; the first invited pilot. (LAPTOP `.planning/ORCHESTRATOR-HANDOFF-1113.md`)
- Live fund-and-vote runs 7 to 14 all failed at different steps (sign-in selector, notice box, a publish 404, a wallet prompt race); the hosting server was down 11-13 to 11-15; the CI mirror ran out of minutes on 11-16. (MEM `orchestrator-open-items.md`)
- Launch-gate items held for later: self-pay UI for smart accounts, held-send alert, a legal check, sponsoring off on one test network until Phase 30, assistant empty-output fallback, paid sign-ups off until a repair command exists, sweep fairness before capacity 50. (MEM `launch-gate-items.md`)
- The closeout read of 11-12 lists the most valuable remaining work as including the paid AI project plus 22.2-18 checks, a hosted invited-pilot practice run, lawyer and terms, and outside-organizer and screen-reader evidence at gates. (HUB `.planning/PHASE-CLOSEOUT-READ-1112.md`)

### Inferences

- Gate A's stated date (end of November 2026) is seven days after the read date, with 1 of 11 first-pilot rows met on 11-20 and work paused since.
- Several Gate A blockers recorded on 11-13 to 11-16 are not code (owner answers, hosting server, lawyer).

### Gaps

- Whether ETHBoulder has a confirmed date is not in any file read.
- No re-dated gate schedule after the 11-20 pause was found.
- MEM `strategic-review-1111.md` (the owner's four decisions, including to start with co-ops) was not read in full; it predates the 11-20 pilot change.

## Inventory of specialty areas: modules, phases, open items, dependencies

### Takeaway

Six areas recur across the roadmap, the lane rosters, the register's sections and the todo names. Each has an identifiable set of modules or repositories and phases. The recorded couplings between them are few but specific: the fund is attached to groups as a relation plugin and voting cannot exist without a fund; group membership queues an on-chain hat; sign-in method depends on whether funds are on; sign-up creates the starting groups that templates define; and demo content and the landing page make claims that the audit checked against the funds rulings.

### Cited Findings

Module list and versions are from HUB main `html/modules/custom/*/*.info.yml`, HUB `composer.json` and the hub list `desktop-dev:~/hub/` (fresh3, gas_sponsor, gas-sponsor-relayer, group_treasury, localnodes-onboarding, safe_governance, safe_smart_accounts, siwe_login).

**1. Web3 funds, voting and roles**
- Modules and repos: `siwe_login` (1.0.0-beta12 pinned), `safe_smart_accounts` (alpha5 pinned, alpha7 released), `group_treasury` (alpha6 pinned, alpha8 released), `safe_governance` (alpha3), `gas_sponsor` (dev), `gas-sponsor-relayer` (separate repo), HUB `contracts/`, and the in-repo switch module `localnodes_platform/modules/localnodes_web3`. (HUB `composer.json`; MEM `orchestrator-open-items.md`)
- Phases: 19 (complete), 21 (complete), 21.1 (TBD), 25 (27/29; no VERIFICATION file), 25.1 (TBD, lawyer first), 25.2 (placeholder), 26-31 and 33-36 parked. (HUB `.planning/workstreams/v4/ROADMAP.md`)
- Earlier lanes: p25 (HUB `.planning/ORCHESTRATOR-HANDOFF-1111.md`); the relayer as a second lane inside Phase 25 (HUB `.planning/workstreams/v4/ROADMAP.md`); "treasury" in the 11-05 proposal (HUB `.planning/PARALLEL-NEXT.md`); "group funds and voting" in the 11-18 shape (LAPTOP `.planning/research/FACTORY-FLOW-1118.md` section 7).
- Open items: 25-28 release and 25-29 live judge run; Gate A row 7b (no recorded successful vote-to-payment); payment-links-to-decision not built (audit HIGH); todo `LAUNCH-GATE-signers-cannot-pay-around-vote`; paused cards voted-fund-refusal, approver-asset-choice, waap-proof-fix; eight `relayer-*` todos; practice-token todos; the "one way to spend" question. (HUB `.planning/GATE-A-STATUS-1120.md`; LEAD `RULINGS-AUDIT-1120.md`; LEAD `PAUSED-1120.md`; HUB `.planning/todos/pending/`)
- Depends on / depended on by: the Fund is a Group relation plugin (area 2); joining a group queues the member hat (area 2); sign-in method depends on funds being on (area 3 and 5); landing and demo wording about money is checked against F rulings (area 6); todo `refactor-payment-provisioning-state-across-repos` spans this area and area 5. (MEM `architecture-for-all-group-kinds.md`; MEM `waap-only-sign-in-where-funds-on.md`)

**2. Group kinds, templates and roles architecture**
- Modules: starting groups inside `localnodes_platform`; Open Social's `flexible_group` type (12 of the project's code files name it literally). (HUB module info files; MEM `architecture-for-all-group-kinds.md`)
- Phases: 25.3 (full discuss and plan set, 11 plans, 0 summaries, stopped after the canvas); three community templates landed on main on 11-20 (25.3 still shows 0 summaries). (HUB `.planning/workstreams/v4/phases/25.3-*/`; LEAD `PAUSED-1120.md`)
- Earlier lanes: sol1 (Codex) held the 25.3 inbox on 11-13 (LAPTOP `.planning/ORCHESTRATOR-HANDOFF-1113.md`).
- Open items: the four architecture questions of 11-21 to 11-23; per-template wording; nesting (Subgroup not installed); conflict on a leaver's own pages (G4); todos `gentle-defaults-for-kinds`, `community-recipes-setup-wizards`, `25-3-village-variant-after-house`, `2026-11-11-25-3-launch-gate-cases`, `umbrella-community-and-market`, `existing-sites-keep-wide-roles`; card CONTEXT `meetup-kind`. (MEM `architecture-for-all-group-kinds.md`; LEAD `RULINGS-CONFLICTS-1120.md`; HUB `.planning/todos/pending/`)
- Depends on / depended on by: area 1 for hats and the fund relation (MEM `architecture-for-all-group-kinds.md`); the roadmap graph lists "sign-up makes starting groups" under 23 and "site staff cannot read private groups" under 25.3; roadmap order puts 25.3 before 25.1 and names it for Gate B. (HUB `.planning/workstreams/v4/ROADMAP.md`)

**3. Platform, privacy and export**
- Modules: `localnodes_platform` (AI stack config, export, backup, tour, starting groups), `localnodes_events_calendar`, `localnodes_messages` (left out of the public slice), HUB `docs/SITE-EXPORT.md`, `docs/SELF-HOST.md`, `scripts/backup`. (HUB module info files; HUB file tree)
- Phases: 20 (complete), 22.2 (31 plans / 26 summaries; 22.2-17 and 22.2-18 open), 32 (mostly delivered through export and backup). (HUB `.planning/workstreams/v4/ROADMAP.md`)
- Earlier lanes: p222 (HUB `.planning/ORCHESTRATOR-HANDOFF-1111.md`); "knowledge" in the 11-05 proposal covered 22.2 (HUB `.planning/PARALLEL-NEXT.md`); "the site and demos" in the 11-18 shape (LAPTOP `.planning/research/FACTORY-FLOW-1118.md` section 7).
- Open items: Gate A row 10 "building"; paused cards export-scoped (6 HIGH), export-off, departed-author; `export-*` and backup launch-gate todos; direct messages switched off after three fix rounds; todo `refactor-install-order-config-coupling`. (HUB `.planning/GATE-A-STATUS-1120.md`; LEAD `PAUSED-1120.md`; MEM `review-treadmill-1112.md`)
- Depends on / depended on by: area 2 for which roles may read private groups ("site-wide roles must not read private groups", MEM `MEMORY.md` index line for `privacy-first-class.md`).

**4. AI indexing and cited answers**
- Modules: `social_ai_indexing`, `localnodes_import` (document importer), `localnodes_openrouter`; contrib `drupal/ai` ~1.5.2, `ai_search`, `ai_provider_openrouter`; HUB `scripts/eval`. (HUB module info files; HUB `composer.json`)
- Phases: 22 (33/33, verified by merge review), 22.3 (TBD), 21.1 (treasury-aware assistant, TBD; shared with area 1). (HUB `.planning/workstreams/v4/ROADMAP.md`)
- Earlier lanes: p22-build pane (MEM `desktop-workspace.md`).
- Open items: Gate A rows 5 and 6; paused card citation-author; todo `refactor-ai-retrieval-patches`; launch-gate assistant empty-output fallback; the paid AI project and 22.2-18 checks named in the closeout read. (HUB `.planning/GATE-A-STATUS-1120.md`; LEAD `PAUSED-1120.md`; MEM `launch-gate-items.md`; HUB `.planning/PHASE-CLOSEOUT-READ-1112.md`)
- Depends on / depended on by: area 1 for 21.1, the treasury-aware assistant. (HUB `.planning/workstreams/v4/ROADMAP.md`)

**5. Sign-up, provisioning and hosting**
- Modules and repos: `localnodes-onboarding` (Nuxt sign-up app, separate repo), provisioning and hosting scripts (HUB `scripts/ops`, `scripts/ci`, `docs/hosting`), Docker entrypoint, Coolify deployment. (HUB file tree; LAPTOP `CLAUDE.md`)
- Phases: v2.0 phases 12-17 (paused at 82%), 23 (47 plans / 41 summaries, no VERIFICATION; 23-22, 23-23 open), 23.1 (11 plans, 0 summaries), 24 (gate). (HUB `.planning/workstreams/v4/ROADMAP.md`)
- Earlier lanes: p23 (HUB `.planning/ORCHESTRATOR-HANDOFF-1111.md`); "sign-up and hosting" in the 11-18 shape (LAPTOP `.planning/research/FACTORY-FLOW-1118.md` section 7).
- Open items: Gate A row 1; 23.1 plans waiting on the owner, the hosting server and the lawyer; `signup-*` and `pilot-*` todos (12 pilot); paid sign-ups off until a repair command; "Keeping hosted sites updated" roadmap section; Gate C fifty-site capacity. (MEM `orchestrator-open-items.md`; MEM `launch-gate-items.md`; HUB `.planning/workstreams/v4/ROADMAP.md`)
- Depends on / depended on by: the roadmap graph has sign-up making starting groups (23) and fund creation with no member fee (25) both feeding Phase 23.1 (HUB `.planning/workstreams/v4/ROADMAP.md`); WaaP-only sign-in where funds are on (MEM `waap-only-sign-in-where-funds-on.md`).

**6. Demo content and landing page**
- Modules: `localnodes_demo`, `boulder_demo`, `portland_demo`, `localnodes_demo_packs` ("Loads one fictional community pack, chosen by DEMO_PACK"); brand and landing work under Phase 22.1; HUB `.planning/gtm/`. (HUB module info files)
- Phases: 22.1 (19 plans; 22.1-19 plain words open). (HUB `.planning/workstreams/v4/ROADMAP.md`)
- Earlier lanes: p221 (brand) and sol2 (Codex, documents only, the go-to-market package) (MEM `orchestrator-open-items.md`; LAPTOP `.planning/ORCHESTRATOR-HANDOFF-1113.md`); "brand" in the 11-05 proposal (HUB `.planning/PARALLEL-NEXT.md`).
- Open items: Gate A rows 8 and 9 (first-landing tour, practice-fund tour "not built"); paused card boulder-content; conflict on the Boulder demo (DC4 against DC7); audit HIGH items on home-page and landing wording; owner's 11-16 note that one demo pack is very thin in content compared with the Cascadia and Boulder packs; card CONTEXT files boulder-tour, coop-demo-queue, practice-fund-tour, public-fund-view. (HUB `.planning/GATE-A-STATUS-1120.md`; LEAD `RULINGS-AUDIT-1120.md`; LEAD `RULINGS-CONFLICTS-1120.md`; MEM `orchestrator-open-items.md`)
- Depends on / depended on by: area 1, in that the audit checked home-page and landing wording against the funds rulings (LEAD `RULINGS-AUDIT-1120.md`); area 2, in the owner's 11-16 remark that a user should be able to take the tour from any group, within that group (he asked whether that is right). (MEM `orchestrator-open-items.md`).

**Cross-area facts recorded in one place**
- The owner looks at mockups for look and flow in every area; the non-delegable list is spending, real money, stable releases, new public projects, wording of public promises, legal and credentials. (HUB `.planning/JOB-CARD-TEMPLATE.md`)
- Publishing is one path for all areas: code-only squashed slices to the public repository after an outside reviewer's MERGE, with `.planning` staying on the hubs. (MEM index lines for `github-sync-code-only.md`; HUB `.planning/GSD-COMMANDS.md`)
- One desktop machine (16 cores, 31 GB) ran the lanes' DDEV test sites (nine were still running at the pause; a second server, Helsinki, is also named for tests in the MEM index); the lead note says "keep at least about 8 GB available". (LAPTOP `.planning/research/FACTORY-FLOW-1118.md` section 12; HUB `.planning/LEAD-HANDOFF-1120B.md`)

### Inferences

- Mapping of register sections to areas (this note's mapping, not a file's): area 1 = S, D, F; area 2 = G and part of D; area 3 = X, E and parts of G and H; area 4 = L; area 5 = U and H; area 6 = W and DC. No section falls outside the six; H (33 rows) is the largest.
- Further couplings that are this note's reading, not stated in a file: export and departed-author content is also what the assistant indexes and cites (areas 3 and 4); privacy rules bound what may be indexed (areas 3 and 4); demo packs instantiate group kinds (areas 6 and 2); demo instances are deployed through the hosting path (areas 6 and 5); the starting groups sign-up creates would be defined by a group kind (areas 5 and 2); `localnodes_quick_poll` plausibly belongs with decisions (area 1 or 2).
- Areas 1 and 2 share the most recorded couplings (fund relation, hats on join, the four open architecture questions), and area 2 is the one with planned-but-unexecuted work and unruled architecture.
- The 11-18 three-lane shape groups areas 3, 4 and 6 into "the site and demos" and has no lane named for area 2.
- The cross-repo refactor todos of 11-20 each name two areas, which is the only place the files flag structural coupling between areas as work to do.

### Gaps

- Module boundaries inside `localnodes_platform` (which files belong to export, tour, templates, starting groups) were not mapped; the module is shared by areas 2, 3 and 6.
- Open-item counts per area are from todo file names and status documents, not from reading each todo.
- No file assigns owners or lanes to these six areas as a set; the grouping here follows the task brief, checked against the sources above.
- Which of the released module versions (alpha7, alpha8) the hub actually installs after the 11-20 landings was not verified beyond the composer pins.
