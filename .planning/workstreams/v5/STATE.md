---
gsd_state_version: "1.0"
milestone: v5.0
milestone_name: "Prototype: one meetup journey"
current_phase: 61
current_phase_name: Join and welcome
status: planning
stopped_at: Phase 60 complete, ready to plan Phase 61
last_updated: "2026-11-29T15:24:05.779Z"
last_activity: 2026-11-29
last_activity_desc: Phase 60 complete, transitioned to Phase 61
state_head: c8264aacc4d55600bf582356768ece6edca9ae12
progress:
  total_phases: 10
  completed_phases: 1
  total_plans: 10
  completed_plans: 10
  percent: 10
---

# Project State

## Project Reference

See: .planning/PROJECT.md (updated 2026-11-03; it still names v4.0 as the current milestone)
Milestone: .planning/workstreams/v5/REQUIREMENTS.md and .planning/workstreams/v5/ROADMAP.md

**Core value:** Group Assistants: each Group feels like it has its own intelligent assistant that knows their content, can answer questions, and helps members discover institutional knowledge.
**Current focus:** Phase 60 — Meetup site set-up

## Current Position

Phase: 61 — Join and welcome
Plan: Not started
Status: Ready to plan
Last activity: 2026-11-29 - Completed quick task 261129-b2l: A CI job runs the PHP tests in shards before the image build

Progress: [█░░░░░░░░░] 10%

## Performance Metrics

**Velocity:**
- Total plans completed: 10
- Average duration: -
- Total execution time: -

**By Phase:**

| Phase | Plans | Total | Avg/Plan |
|-------|-------|-------|----------|
| 60 | 10 | - | - |

*Updated after each plan completion*
**Per-Plan Metrics:**

| Plan | Duration | Tasks | Files |
|------|----------|-------|-------|
| Phase 60 P01 | 12 min | 1 tasks | 5 files |
| Phase 60 P10 | 21 min | 2 tasks | 1 files |
| Phase 60 P02 | 20 min | 2 tasks | 3 files |
| Phase 60 P03 | 30 min | 2 tasks | 7 files |
| Phase 60 P04 | 75 min | 3 tasks | 5 files |
| Phase 60 P05 | 120 min | 3 tasks | 7 files |
| Phase 60 P06 | 25 min | 2 tasks | 1 files |
| Phase 60 P07 | 15 min | 2 tasks | 0 files |
| Phase 60 P08 | 50min | 2 tasks | 5 files |
| Phase 60 P09 | 55 min | 2 tasks | 2 files |

## Accumulated Context

### Decisions

Decisions are logged in PROJECT.md Key Decisions table. Recent decisions affecting current work:

- Roadmap: phases follow the journey (Set-up, Join, Discuss, Attend, Decide, Act, Find, Duties, Notifications); one part per phase, numbered from 60.
- Roadmap: Set-up has two phases. SETUP-03 (the seeded practice sense check) is Phase 65 because it seeds the sense check template that Phase 64 builds.
- Roadmap: the eight open questions are taken at their defaults and written into the roadmap as assumptions a discuss step may change.
- [Phase 60]: apply_recipe keeps platform_enable_failed for every stop; recipe modules are enabled normally and read back before drush recipe runs the config actions
- [Phase 60]: Probe verdict CONFIRMED: the enable-then-recipe helper stays; the recipe alone leaves out the vocabulary, views, fields and four config_modify files
- [Phase 60]: Plan 05 takes its daily email ids from the table in 60-PROBE.md Reading 3 (member_added_by_event_organiser is on the form; event_request_approved is not)
- [Phase 60]: A restart after the practice-fund step still names localnodes_web3 to drush before the helper skips (keeps the section-11 count of three enables; the helper stays shared)
- [Phase 60]: Welcome seed fails closed: a visibility the stock rule cannot choose becomes group
- [Phase 60]: 60-04: the pressure guard's block allow-list is the probe's list plus system_menu_block:account, because the probe site had the sign-in modules on and siwe_login switches that block off
- [Phase 60]: 60-04: no pressure module named in research exists under html/, so the module check takes its list as an argument and its fire step uses a real module that is off
- [Phase 60]: 60-05: report_reasons select/view permissions go under modules and unflag report_* under groups (calls the plan's rules did not cover); all 23 new permissions withheld, none allowed
- [Phase 60]: 60-05: daily email keys are the twelve ids of probe Reading 3, in its order; the redeploy leg is not in this plan (an already-applied recipe is skipped)
- [Phase 60]: Plan 06: the fresh walk (local.sh) never reads a pages file, so the cut's pages were also walked as a fresh-kind existing.sh leg
- [Phase 60]: 60-07: the funds-off site's pressure check rests on the journey lead's reading of member-page screenshots; a person's own signed-in look is still owed at the owner's weekly look
- [Phase 60]: 60-08: the review gate did not pass; one Codex HIGH (People export lists members-only group names to an administrator) is open on both passes and not fixed, filed as todo for the journey lead
- [Phase 60]: 60-08 fix round (D-24): the meetup recipe leaves both export modules off; the review gate passed on ref 0946b651d, both Codex passes no HIGH, every phase test green, walk legs run; supersedes the earlier line that one HIGH is open
- [Phase 60]: Plan 60-09: the web3 input is auto, off or practice (default auto), resolved once in Validate inputs by run kind; gate passed on e6cffba3f (Codex twice, no HIGH; one LOW todo on the stale CLAUDE.md line; Gemini owed)

### Pending Todos

None yet.

### Blockers/Concerns

- Entry gate for the whole milestone: no phase is built until the stock check's table is whole (two to five days on a running stock site) and one read-only pass over the money modules is done. Landing or parking the open branches runs beside it.
- Stock check: 14 requirements (in Phases 61, 62, 63, 69) wait for their rows in `.planning/research/REQUIREMENTS-PASS-1128/STOCK-CHECK.md`, which has not landed.
- Old 49 (site manager jobs and reports) lands as built outside this roadmap; Phase 61's JOIN-06 builds on it, and Phase 62's DISC-05 and DISC-06 wait for it.

### Quick Tasks Completed

| # | Description | Date | Commit | Directory |
|---|-------------|------|--------|-----------|
| 261128-woa | Make GSD run our PHP tests: scripts/test/php.sh, v5 test_command and time limit | 2026-11-29 | 84c40aef0 | [261128-woa-make-gsd-run-our-php-tests](./quick/261128-woa-make-gsd-run-our-php-tests/) |
| 261129-b2l | A CI job runs the PHP tests in shards before the image build | 2026-11-29 | c8264aacc | [261129-b2l-add-a-github-ci-job-that-runs-the-php-te](./quick/261129-b2l-add-a-github-ci-job-that-runs-the-php-te/) |

## Deferred Items

Items acknowledged and deferred at milestone close, most recent first:

| Category | Item | Status | Deferred At | Milestone |
|----------|------|--------|-------------|-----------|
| *(none)* | | | | |

## Session Continuity

Last session: 2026-11-29T13:10:28.980Z
Stopped at: Phase 60 complete, ready to plan Phase 61
Resume file: None
