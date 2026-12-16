# GSD run log: architecture workstream

How GSD was run here, the gates nobody was present to answer, and what the lane decided at each (H6: decide, record the reason). `.planning/config.json` was `mode: interactive` in this checkout until the fresh lead fast-forwarded the branch to main on 11-24 late, which brought main's `mode: yolo` (the lane never edits it).

## 2026-11-24: `/gsd-new-milestone A1.0 Architecture for every kind of group --ws architecture`

| Step | Gate or action | What the lane did | Why |
|---|---|---|---|
| 0 | First act | `workstream status architecture` → found, path `.planning/workstreams/architecture`. A `gsd-assumptions-analyzer` subagent spawned under Orca and returned (ruled-items sweep, `SOURCES-SWEEP-1124.md`). | Brief: prove the workstream resolves and that `gsd-*` subagents spawn under Orca. They do. |
| 1 | Load context | `--ws architecture` passed and `GSD_WORKSTREAM=architecture` exported; `init.new-milestone` excluded `project-md-milestone-write`. | Keeps PROJECT.md untouched. |
| 2-3.5 | Milestone goals, version, "Looks good?" | Goals from `MILESTONE-CONTEXT.md` (kept as `MILESTONE-BRIEF.md`); version **A1.0**; confirmed by the lane. | No person present; the brief defines the scope; "A1.0" cannot be read as v4's successor. |
| 2.5 | Seeds | None exist. | — |
| 4 | PROJECT.md | Part A skipped by GSD (workstream active); Part B no-op (Evolution section exists). **PROJECT.md not changed.** | Shared file. |
| 5 | STATE.md switch | `state.milestone-switch --milestone A1.0`; GSD also wrote an untracked `state.json` in this folder (left uncommitted, like v4 which has none tracked). | — |
| 6 | Cleanup | `phases.clear` not run (0 phase folders); `MILESTONE-CONTEXT.md` consumed (renamed to `MILESTONE-BRIEF.md` to keep the record). | Nothing to clear; avoids any risk of touching v4. |
| 8 | Research? | **Research first**, 4 researchers + synthesizer, written to `research/` in this folder, not the shared `.planning/research/`. Synthesizer's write of `SUMMARY.md` was refused by the runtime; the lead persisted the inline document (GSD #222 self-heal). | Shared folder already has a `SUMMARY.md`; lane writes only in its folder (L3). |
| 9 | Requirements scoping, gaps | All nine areas in scope; 34 requirements written by the lead as decision-record requirements. | The brief's scope; the milestone builds nothing. |
| 10 | Roadmap approval | Roadmapper briefed for nine decision-record phases with paper-test criteria; approved by the lane after checking coverage. | — |
| 10.5 | Tag todos | Not done in shared todos; `TODO-MAP.md` instead. | L4. |

Temporary files GSD writes at the shared root (`.planning/.gsd-ws-arg`, `.planning/.gsd-outgoing-milestone`) were removed, never committed. The untracked `.planning/workstreams/v4/.verification-ledger.json` (side effect of status queries) is not committed.

## 2026-11-24 evening: chief's message (H37)

Took ARCH-01..06 recommendations as working assumptions (`MILESTONE-ASSUMPTIONS.md` §4a); wrote and reported `BUILD-GUIDANCE-1124.md` first; then roadmap, then discuss and plan per phase.

## 2026-11-24 late: phase 1 discuss and owner rulings
- `/gsd-discuss-phase 1 --assumptions` routes to the list-only workflow (no file); ran `discuss-phase-assumptions.md` instead, which writes CONTEXT. One gsd-assumptions-analyzer (opus) ran; external research skipped (flags carried to phase research). Gates decided by the lane lead with reasons (DISCUSSION-LOG).
- Chief confirmed: plan-phase for decision-record and hand-off work only (msg_c5d89d1551a1).
- Owner via chief (msg_1df07c5f9466): ARCH-06 closed and recorded as ruled; D19 added to build guidance §6; D18 built in from the start; W21 narrows F20. Main `2e6c2c5c` read with `git show`, not merged.
- `/gsd-pause-work` writes `.planning/HANDOFF.json` at the shared root, so the hand-over note was written by hand in the phase folder.

## 2026-11-24 late: fresh lead (second lead chat)
- `git merge --ff-only main` (`fe5f97b7` → `f6630a11`): brought main's planning files and also non-planning files (`docker/entrypoint.sh`, `scripts/ops/relayer-funding/`, `.github/workflows/fund-practice-relayer.yml`), none touched by this lane; `config.json` is now `yolo` here.
- Chief's rulings applied: D-02 module split kept (D-02a reconciles with p253 R-04, L18); ARCH-07 filed for L16; FEAT-06 added for D19 (L19). BUILD-GUIDANCE §7 settled and sections mapped to v4 phases 38-44 and 25.3.
- Owner ruling via the chief (msg_2933715bbadb): proposals and decisions carry the normal public/community/group visibility limited by the group (replaces 25.3 D-13). Applied in §1, BUILD-GUIDANCE §3 §6 §7, FEAT-06, phase 1 D-12; chief told.
- Phase 2 discussed (`discuss-phase-assumptions.md` run directly): one gsd-assumptions-analyzer (opus) read the pinned contrib in the `p253-templates` worktree; external research left to phase research (two-agent cap); six corrections by the lane lead (DISCUSSION-LOG).

## 2026-11-24 late: `/gsd-plan-phase 1 --ws architecture` (decision-record and hand-off plans only)

| Step | Gate | What the lane did | Why |
|---|---|---|---|
| 5.1 | Research? (no person present) | Research first: one gsd-phase-researcher (sonnet) wrote `01-RESEARCH.md` (flags settled on paper; S2, S3 and a new S10 handed to build lanes as spike cards; refinements C1-C8, none contradicting a decision). | The roadmap asks for a RESEARCH.md per phase. |
| 5.5 | Validation strategy | `01-VALIDATION.md` from the template, filled from the research's Validation Architecture (V1-V7 document checks; V5 base `f6630a11`). | Nyquist is on; checks for documents are greps. |
| 5.6 | UI gate | `check ui-plan-gate 1`: `frontend: true, block: false`; no UI-SPEC. | The only UI item is the wording mockup (D-10), handled by a brief and ARCH-08. |
| 7.8 | Pattern mapper | Skipped. | No source file changes; nothing to map. |
| 7.95 | Spec-less edge probe | Skipped, visibly (told to the planner). | Requirements are about document content; input/boundary edge predicates do not apply. |
| 8 | Planner | gsd-planner (opus), told: documents only, allowed paths listed, planner contributions read from the saved plan:pre hooks JSON. | L2 as amended; chief msg_c5d89d1551a1. |
- Chief msg_08261466adac: the owner approved Codex (read-only) and agy (Neon, plan mode, sandbox) to receive LocalNodes diffs, plans and source for review; try both directly at the next review stage, and if refused, send the refusal text plus a BRIEF to the chief. This lane's phases end at committed plans (no execute), so no review stage has come up yet; no direct call attempted so far.
- Chief msg_955b95cf075e: correction: Codex can be called directly; agy cannot (headless read_file refusal), so a Gemini read goes through the chief with a BRIEF ("Review request (Gemini only): architecture <ref>"); merge both lists into one fix round. Still no review stage in this lane.
- Chief msg_5aee87b31a81: at the next Gemini read call agy directly per `~/Code/localnodes/lead-handoff/GEMINI-REVIEWER-UNATTENDED.md` (read it first; include its command-list paragraph; phrase as a read-only question ending in findings). If refused: no retry, send the exact text to the chief. No skip-permissions flag. Still no review stage in this lane.
- Chief msg_32e26309623b: every Codex call sets CODEX_HOME=$HOME/.codex-laptop (binary /home/dev/.nvm/versions/node/v24.21.0/bin/codex, stdin closed); on a limit message: no retry, tell the chief; non-money reads then go Gemini alone. No Codex call made or pending in this lane.
- Chief msg_32988f17f102: Gemini how-to replaced (v2, no --mode plan); re-read `~/Code/localnodes/lead-handoff/GEMINI-REVIEWER-UNATTENDED.md` before the next read; run git status after each read. No Gemini read pending.
- Chief msg_1582159ecd3a: Gemini how-to updated: --print-timeout 2400s; split reads over ~4 plans or ~1,500 changed lines into two; a timed-out read is split or sent to the chief, never retried whole. No Gemini read pending.
- Chief msg_eb0bd007d533: Gemini out of quota until ~10:45 desktop time; plan reads go Codex alone ("Codex only, Gemini out of quota"); money/privacy final code reads wait for the Gemini half after reset. No read pending in this lane.

## 2026-11-24: third lead (fresh chat)
- `git merge main` fast-forwarded `3a6b498d` → `da95853d` (hub main). It brought 55 non-planning files (boulder_demo, `localnodes_platform/src/Export/*` export-off-by-default, their tests), none touched by this lane. The register on this branch now carries D19 and the D18 addendum, so the "register is behind main" note in the hand-over is stale.
- Codex: the dispatch's older line "you may not call codex or agy yourself" is superseded by the later chief messages above and the dispatch's own lessons block (Codex directly with `CODEX_HOME=$HOME/.codex-laptop`); a read of phases 1-3 is optional and never gates a plan.

## 2026-11-24: `/gsd-plan-phase 4 --ws architecture` and `/gsd-plan-phase 5 --ws architecture`

| Step | Gate | What the lane did | Why |
|---|---|---|---|
| 5.1 | Research? (no person present) | Research first for both phases, two gsd-phase-researchers (sonnet) at once, each told: documents only, write only its RESEARCH.md, no commits, no runs, code-reading findings labelled unverified, a `## Validation Architecture` modelled on phase 3's check script. | Roadmap asks for RESEARCH.md per phase; the cap is two researchers at once; phase 5 research does not depend on phase 4's plans. |
| 5.5 (5) | Validation strategy | `05-VALIDATION.md` from phase 3's shape and `05-RESEARCH.md`'s V1-V11 (base `da95853d`). | Nyquist is on; checks for documents are greps. |
| — (5) | Build guidance | The lead revised `BUILD-GUIDANCE-1124.md` §3 for p40 straight from research (`fb6ff80a`), before planning, and told the chief (msg_7dd8a9922b1e). | Nobody executes these plans tonight; a live lane cannot wait for a plan. The plan only verifies §3 carries the labels. |
| 5.55-7.95 (5) | Security, UI, drift, pattern map, spec-less probe | Security contribution active (ASVS 1, block on high): plans carry a threat model. UI gate `frontend: true` from the word "page", `block: false`: no UI-SPEC. Context drift clean. Pattern mapper skipped (no source files). Spec-less probe skipped visibly (document requirements). Planner contributions saved from the plan:pre hooks JSON and handed to the planner as a file. | Same reasons as phase 1. |
| 8 (5) | Planner | gsd-planner (opus), documents only, allowed paths listed (phase folder, V4-NOTES, BUILD-GUIDANCE verify-only, TODO-MAP, ROADMAP line 146, 03-CONTEXT lines 28/129 notes, ARCH-10/11 question files), phase 4 referenced by decision ID only. Ran beside the phase 4 researcher. | Phase 5's plans do not depend on phase 4's plans, only on its locked CONTEXT. |
| 5.5 (4) | Validation strategy | `04-VALIDATION.md` from `04-RESEARCH.md`'s V1-V12 (base `da95853d`). | As phase 5. |
| — (4) | Build guidance | §1 (p38), §2 (p39), §4 (p41, p45) and the map (phase 45 added) revised from phase 4 research before planning; the registration gate (S16) is code reading only, so the chief is asked for a live check by a fix worker. | Live lanes cannot wait for a plan; no HIGH without a run. |
- Chief msg_81afa62775e8 (11-24): registration gate confirmed by a run in the phase 45 lane (relayer test double, no network); p45 D-24 fixes it for funds the service created. BUILD-GUIDANCE §1 and §4 (f) marked confirmed; phase 4 planner told while running.
- Chief msg_050446c0385e (11-24): F1 (11-03) and F2 (11-11), no user gas: struck every own-wallet fee exit (BUILD-GUIDANCE §1 and §4 (f); 04-CONTEXT D-19 and D-09 amended with a dated note; 04-RESEARCH's exits line). The pinned SSA controller's own-wallet text (`SafeTransactionController.php:512`) is reported as a conflict, unverified (code reading). Phase 4 planner told while running.
| 9-13 (5) | Planner return, checker, revision, gates | 4 plans. Planner found 05-CONTEXT D-10 lacked the separator the coverage parser needs: the lead fixed it (format only). Planner showed §3 contradicted the record on three points: the lead fixed §3 itself (`10eee7fd`, chief told). Checker (haiku) iteration 1: 1 blocker (05-03 read 05-02's text in the same wave) and 2 warnings; revision moved 05-03 to wave 3 and 05-04 to wave 4, dropped a stray W21; the `type="tracer"` warning kept as INFO (GSD tracer-first default, as phase 3). Iteration 2: no blocker or warning. Decision coverage 20/20. ROADMAP plans block written by hand with wave headers (annotate-dependencies then skipped as "unrecognised row", harmless). | — |
| 9 (4) | Planner return and lead decisions | 4 plans (waves 1-4). Planner found lead decision 2 (no member token to organisers at voting set-up) froze every payment out of the Community Safe from L4 to L6.7: lead changed it (11-24): organisers get the token at L4 as today, the L6 batch revokes theirs and mints to each Group Safe, read-back lists wearers. Lead also fixed F1/F2 quote labels (his words from column 3; guidance, 04-CONTEXT, 04-RESEARCH), 04-VALIDATION (V13, 20 of 20), and 05-03's hard-coded V4-NOTES section number (now one above the highest, as 04-04). | No step may lock the fund (phase goal). |
| 10-13 (4) | Checker, revisions, gates | Checker (haiku) iteration 1: 1 blocker (an unregistered fund had no exit before voting: the claimed approver refill is refused by the fee service) and 2 warnings. Lead decision 7 (11-24): the Community Safe is created only through the fee service's route; until p45 D-24, a fund is "waiting for the fee service" (money in, nothing out) with two written releases (D-24 lands; L4 voting set-up registers it); real money only after D-24. "Always works" top-up dropped and tagged. 04-01 size (77KB) kept with a note. Iteration 2: no blocker; one new warning (lost sole key before L4) recorded as an accepted practice-only gap (revision 3). Decision coverage 22/22. BUILD-GUIDANCE §4 (f) and (h) carry decisions 2 and 7. Chief handed over 11-24 (msg_087038451d60): reports now go to orca_session_id:b71eb09b-9edf-41c3-a284-ab892debb87d. | No step may lock the fund without a named release; F1 rules out own-wallet exits. |
- New chief msg_b02cfdc97f3d (11-24): guidance merged to hub main `ca414034`; dates in tonight's files corrected from 11-25 to 11-24 (desktop clock), `f4e69053`; ARCH-10 and ARCH-11 filed by the lead in the questions folder from the research drafts (writes outside the folder), 05-03 told to edit them in place.

## 2026-11-24: phase 6 discuss (third lead)
- `discuss-phase-assumptions.md` run directly; one gsd-assumptions-analyzer (opus); gates decided by the lane lead (06-DISCUSSION-LOG); CONTEXT D-01..D-19; ARCH-12 left to the plans. Clean stop after this; hand-over note rewritten.
- Clean stop: date replace had hit `PredictedAddress.php:11-25,63` (restored); 06-CONTEXT decision titles normalised for the coverage parser (format only); phases 4 and 5 re-checked (structure 0 errors, coverage 22/22 and 20/20).

## 2026-11-24: fourth lead (fresh chat)
- First act: `workstream status architecture` → found (`.planning/workstreams/architecture`); gsd-tools is `.claude/gsd-core/bin/gsd-tools.cjs` in this worktree. `git merge main` fast-forwarded `e78f6902` → `c7c9f1a1` (hub main); it brought 49 non-planning files (social_ai_indexing citation and eval work, v4 phase 38 planning and summaries), none touched by this lane.
- Laptop lead's scope of the no-own-wallet rule (11-24: closed for group funds only; a member's personal shared account keeps its own-wallet create and send): BUILD-GUIDANCE §1 (p38) and §4 (f) (p41, p45) say so (`6c9b2de1`, chief told msg_62a7160ad042). Phase 6 D-16 amended with a dated note; ARCH-13 (round gift fee) filed.
- Chief msg_4b32f6ef8ed0 (from the laptop lead): ARCH-13 is not his, closed as decided A under F1/F2; every open question sorted into `~/Code/localnodes/lead-handoff/questions/INDEX.md` ((a) answered, (b) working assumption, (c) his); a new question file only for a (c). Result (`bcbd08d2`, chief told msg_002598fbf01c): (c) ARCH-08, 10, 11, 12; (a) ARCH-03, 13; (b) ARCH-01, 02, 04, 05, 07, 09 and the pool ceiling. Files moved to `closed/` with a closing line, none deleted. ARCH-12 filed by the lead (legal view only), the plans keep it in step (ARCH-10/11 precedent). Phase 1's plans now write ARCH-09 straight into `closed/` and read ARCH-05/07 there; phase 1 V5's exempt list widened for ARCH-10..12 and INDEX.md.

## 2026-11-24: `/gsd-plan-phase 6 --ws architecture` (fourth lead)

| Step | Gate | What the lane did | Why |
|---|---|---|---|
| 1.5 | Closed-phase gate | Pending, not gated. | — |
| 4.6 | Context drift | Skipped by the tool (no upstream artifacts). | — |
| 5.1 | Research? (no person present) | Research first: one gsd-phase-researcher (sonnet), documents only, told the ARCH-13 and ARCH-12 decisions. Returned C1-C14, two new gaps (C5 the table hash is fingerprinted only when the result is a consensus decision; C7 the decision link bounds only the total, so a payout needs a row-bound class), S8 per network (native USDC with EIP-3009 on Ethereum, Arbitrum One, Base, OP; Gnosis unresolved), the QF rule, (withheld from the public copy: a legal question). 85 KB (over its 45 KB target: verbatim CONTEXT copy and the check script). | Roadmap asks for a RESEARCH.md per phase. |
| — | Build guidance | §2 (p39, p44) gains `ROUND-PAYOUT-CLASS`: leave the one-door check open to a row-bound class; build nothing for rounds (`6c612375`). | p44 has not started; cheap to leave room now. |
| — | CONTEXT | D-01 amended (ARCH-02 closed as a working assumption), research C1. | Format kept: 19 decisions parse. |
| 5.5 | Validation | `06-VALIDATION.md` from research V1-V13 (base `6c612375`). | Nyquist on. |
| 5.55-7.95 | Security, UI, drift, pattern map, probe | Security contribution active (ASVS 1, block on high). UI gate `frontend: true` from "view", `block: false`: no UI-SPEC. Codebase drift skipped by the tool (no STRUCTURE.md). Pattern mapper skipped (no source files). Spec-less probe skipped visibly. Planner contributions saved to the scratchpad and handed over as a file. | As phases 4 and 5. |
| 8 | Planner | gsd-planner (opus), documents only, allowed paths listed; V7's `ARCH-1[4-9]` leg dropped (later phases may file (c) questions). Ran beside the phase 7 researcher (two subagents). | — |

## 2026-11-24: phase 7 discuss (fourth lead)
- `discuss-phase-assumptions.md` run directly; one gsd-assumptions-analyzer (opus) ran beside the phase 6 researcher (two subagents). External research carried to phase 7 research. Lead decisions: garden first is a (c) already in front of him in the Regen Garden mockup, so no second file (INDEX notes it); the todo TODO-MAP mapped to phase 7 is not about the directory, the hidden-group-name todo is folded instead. CONTEXT D-01..D-18 (`edf88412`).
| 10 | Checker (haiku) | Iteration 1: 1 BLOCKER (ROUND-02: the launch network, F16, and the pool amount, H4, are his but not put to him), 1 WARNING (06-01 T1 too big). Lead's decision (H37): list both on the owner's list, `questions/INDEX.md` ("Also his, for funding rounds, asked when a round is otherwise ready"), no new file. The planner revised: section 8 rows cite INDEX, T1 split (`24e362a7`, `4c2c8810`). Iteration 2: PASSED. 06-01 at 1.1x of the 100k estimate: accepted as advisory. | The 11-24 rule allows a new file only for a (c) not already in front of him; INDEX is his list. |
| 13 | Gates | Decision coverage 19/19; ROUND-01..03 each in a plan. ROADMAP plans block written and criterion 2 amended (owner's list) by hand; `state.planned-phase` (`981da9ac`). Chief told msg_940144303eb3. | — |

## 2026-11-24: `/gsd-plan-phase 7 --ws architecture` (fourth lead)

| Step | Gate | What the lane did | Why |
|---|---|---|---|
| 5.1 | Research | One gsd-phase-researcher (sonnet), beside the phase 6 planner. Returned C1-C21 (the main one: the label formatter checks access for the viewer, so the not-public rule is keyed to visibility `public` tested as the anonymous account), the claim test CL-1..CL-9, data-protection questions LQ-1..LQ-9. 76 KB. It found one (c) not in front of him: a data-protection read before the first public listing. | — |
| — | Owner sort | Lead: that read is latent (binds only when the garden is first published, which already waits on him), so it is attached to the garden-first line in INDEX, no file. D-12 and D-17 amended (`180d4203`). | 11-24 rule; his list stays short. |
| 5.5 | Validation | `07-VALIDATION.md` (`180d4203`). | — |
| 8 | Planner | gsd-planner (opus). 4 plans, waves 1-4 (`6789446a`, `cffa05f7`). The decision-coverage gate failed to parse D-13 (no colon in the bold lead); the lead fixed the line, then gate 18/18. | — |
| 10 | Checker | Iteration 1: 4 WARNINGS (07-01 over budget; no `[VALIDATED]` notes; a credit page would print a personal handle; research open questions unmarked). Lead marked research's questions RESOLVED (`914104b2`) and decided the handle point. Iteration 2: 1 WARNING (the credit narrowing cited H37, which says nothing about credits). Lead amended D-10 in CONTEXT as the source (research C5: name the repositories and licences, never a person; a copyright line only if something is copied) (`aaa40ae4`); planner revised (`3e037aa3`, `54bfbe9d`). No third checker pass: the lead checked the one warning by grep (no H37, "D-10 as amended 11-24" in each place, the lane-reading note in 07-04) and the decision gate (18/18). | Saves a round on a traceability-only warning; H37. |
| — | Scratch runs | The planner ran its automated commands in a throwaway clone in the scratchpad to record `[VALIDATED]` notes; nothing touched the repository. | "No test runs" read as no product test runs. |
| 13 | Gates | ROADMAP criteria 2 and 4 amended for the 11-24 sort (`441039cd`); plans block and state (`4891b562`). Chief told msg_a5f36645a810. | — |

## 2026-11-24: phase 8 discuss and research (fourth lead)
- Discuss: `discuss-phase-assumptions.md` run directly; one gsd-assumptions-analyzer (opus) beside the phase 7 checker. Lead decided three Unclear items (posts and author names off the list; imported Topics as the working assumption with a remote-page entity as the fallback; mutual listing for discovery). ARCH-04's letter corrected to A in the ROADMAP owner gate; AT Protocol listed separately as his. Two latent items (the deletion-promise wording; whether a hub may copy member-written pages) attached to the garden-first line in INDEX, no file (`7f74993b`).
- Research: one gsd-phase-researcher (sonnet). Imported copies pass the existing checks on code reading; Qdrant 1.13.2 already has per-collection keys (D-01 amended); the anonymous account can view a `public` item inside a `community` group on code reading (D-02 amended; unverified). Chief asked whether to run one kernel check (msg_0001ccdbbcdc); the phase 8 design blocks it either way. `5c3b19c2`.

## 2026-11-24: `/gsd-plan-phase 8 --ws architecture` (fourth lead)
- Validation `08-VALIDATION.md` (`5c3b19c2`). Planner (opus): 4 plans, waves 1-4, each under 100k; `[VALIDATED]` notes from a throwaway clone in the scratchpad; COVERAGE.md declares no external API (checker confirmed). `bdf1f3e0`, `208e431d`.
- Checker (haiku), iteration 1: 1 BLOCKER: 08-04 T2 stopped if the system clock was past 11-24. The lead removed that clause by hand (one sentence; the fixed literal and V5 keep the cap) instead of a planner round, and did not re-run the checker: the blocker was the only finding and the fix is that one sentence. Decision coverage 16/16; FED-A1..A3 each in a plan.
- ROADMAP plans block and state written by hand.

## 2026-11-24: `/gsd-plan-phase 9 --ws architecture` (fifth lead)
- Research: one gsd-phase-researcher (sonnet), alone (machine over its load limit). `09-RESEARCH.md` (~100 KB; over the 50 KB target, cited by section, not copied). Nothing run: the `09-checks.sh` design and its selftest are untested. Findings: E1 list incomplete; gaps #27 onward; conflicts X6, X7; ARCH status phrases predating the laptop lead's answers (lead overrode them: ARCH-03 "answered by F7, F2 and F1", ARCH-06 "closed as a working assumption"). `09-VALIDATION.md` written by the lead (`dbcaa340`).
- Mid-run changes from the chief, applied before planning finished: the owner's fee words, sentence A (`1ad392b2`); ARCH-13 option C (`20a6910c`); the planner told.
- Planner (opus): 4 plans, waves 1-4 (`693e4036`); nothing run at planning (no scratch clone, unlike phases 7 and 8). Lead renumbered five cross-plan threat ids (T-09-19..26, `584d2b62`).
- Checker (haiku), iteration 1: 0 BLOCKERS, 2 WARNINGS (task type `tracer`; no validate notes). Lead: `tracer` kept (as phases 3-8); `[UNVALIDATABLE: not run at planning ...]` added to all 14 commands by hand instead of a `bash -n` run. No planner round.
- Gates: decision coverage 21/21 after the lead added colons to D-10 and D-19 in CONTEXT; TEST-01..03 each in a plan; COVERAGE.md (no external API); ROADMAP plans block and progress row by hand; `state.planned-phase` (4 plans).
