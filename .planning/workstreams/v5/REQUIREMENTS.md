# Requirements: Open Social AI Knowledge Gardens — v5.0 Prototype: one group's journey

**Defined:** 2026-11-28
**Workstream:** v5
**Core Value:** One group's journey (join, accept its rules, discuss, attend, decide, act, take a duty, find the record) built from stock Open Social screens wherever stock does the job.
**Source:** `.planning/research/REQUIREMENTS-PASS-1128/MILESTONE-INPUT-1128.md` (the milestone input, confirmed as written)

## Milestone goal

Build one group's journey: join, accept its rules, discuss, attend, decide, act, take a duty, find the record.
Show it first to a local blockchain meetup group for feedback, then pilot it with a co-op that holds events (rulings W24 and G19). A meetup is one kind of event, not a kind of group.
Use stock Open Social screens wherever stock does the job.
Add the owner's no-reply sense check, learning line, seeded welcomes, thin duties slice and optional practice-payment link.

## v1 Requirements

Requirements for milestone v5.0. Each maps to exactly one roadmap phase.

Tags: [built] means main already does it and the work is only to verify it on a running site (not rebuild it); [part built] names what remains. The rest describe the work needed after the landed, whole stock check on Open Social 13.1.0 (`.planning/research/REQUIREMENTS-PASS-1128/STOCK-CHECK.md`). Stock results are written in below. The remaining running-site checks sit in the phases that need them.

### Set-up

- [x] **SETUP-01**: An organiser can create a fresh meetup site using the existing installer, Solr, calendar settings and hidden profile emails; add base and meetup recipes, missing event and reporting modules, and daily email defaults. [part built]
- [x] **SETUP-02**: A member of every newly created group finds a welcome discussion; reuse the existing content seeder and add automatic welcome seeding. [part built]
- [ ] **SETUP-03**: A member of every newly created group finds a practice sense check; reuse the existing no-written-reply poll behaviour and add the sense-check template and automatic seed. [part built]
- [x] **SETUP-04**: An organiser can enable an optional practice-fund recipe using the existing practice switch; add the recipe and make new demos start with practice funds, keeping sign-up sites’ own choice. [part built]
- [x] **SETUP-05**: A fresh site starts with streaks, random rewards, fear-of-missing-out prompts and leaderboards off; verify the enabled modules’ defaults on a running site. [setting]

### Join and welcome

- [ ] **JOIN-01**: A member sees stock password sign-in with funds off; with funds on, Sign in, Use a browser wallet, then Email me a sign-in link, with Manager sign-in separate and wallet proof before funds or votes; verify on a running site. [built]
- [ ] **JOIN-02**: A member can join an open group; verify on a running site. [built]
- [ ] **JOIN-03**: A member can accept a named rules revision. [new module: group_agreements]
- [ ] **JOIN-04**: A member can see a prompt to accept changed rules. [new module: group_agreements]
- [ ] **JOIN-05**: A member can open the seeded welcome discussion; topic access exists, and the welcome seed remains. [part built]
- [ ] **JOIN-06**: A member can use a members-only group with the existing access protections; verify on a running site, retain working protections and make no extra pilot privacy promise. [built]

### Discuss

- [ ] **DISC-01**: A member can start a group topic; verify on a running site. [built]
- [ ] **DISC-02**: A member can reply to a topic; verify on a running site. [built]
- [ ] **DISC-03**: A member can mention another member; verify the editor and resulting notice on a running site. [built]
- [ ] **DISC-04**: A member can open a linked group_decisions decision from its discussion; reuse the existing source adapter and finish the approved feed link. [part built]
- [ ] **DISC-05**: A member can report content using stock's site-wide report reasons. [stock]
- [ ] **DISC-06**: A site manager closes reports outside members-only groups in stock’s queue; finish only old 49’s already-started group Reports tab for organisers, leaving further private-group hardening at the launch gate. [glue]

### Attend (events)

- [ ] **EVENT-01**: An organiser can publish an event; publication exists, while the ruled public and community starting defaults remain to be added without widening members-only events. [part built]
- [ ] **EVENT-02**: A person can RSVP from a public link without an account using name and email, taking a place at once; enable the stock module and finish the approved Going wording and account-claim drawing. [setting]
- [ ] **EVENT-03**: The person who just signed up for an event that every signed-in member may read (public or community; E13) gets a confirmation mail that names the event, its date and time, its place or online link, and carries a calendar file or link; a members-only event keeps the neutral line (A2-1128, E13); the organiser's existing sign-up notice stays within the same limits (E7); every other notice stays neutral. One change to our notice templates (`localnodes_platform/src/Mail/NoticeMailTemplates.php`), which already make every notice neutral; the no-account sign-up mail (`social_event_an_enroll`, not in that list) is first checked on a site with our modules on. A name-and-email place counts at once, as stock does. [part built]
- [ ] **EVENT-04**: A person can use the existing public event-page calendar download; verify it on a running site and add the confirmation-mail calendar link or file through EVENT-03. [part built]
- [ ] **EVENT-05**: An organiser can set an event capacity. [setting]
- [ ] **EVENT-06**: The event’s maker and co-hosts, and a site manager outside members-only groups, can export attendees; access controls exist, while enabling CSV export, its Email column and an actual download check remain. [part built]
- [ ] **EVENT-07**: A member can find past group events; verify past-event navigation and access through the existing group list or calendar on a running site. [stock]

### Decide

- [ ] **DECIDE-01**: A member can answer a sense check with one tap and no written reply; no-writing quick polls exist, while the one-tap group_decisions flow remains. [part built]
- [ ] **DECIDE-02**: A member can start a proposal from its sense check. [new module: group_decisions]
- [ ] **DECIDE-03**: A member can read each option’s meaning before choosing; existing response labels remain useful, while template-specific explanations remain. [part built]
- [ ] **DECIDE-04**: A member can give a reason when the proposal template requires it; reuse tested block-reason enforcement and finish the group_decisions template rules. [part built]
- [ ] **DECIDE-05**: An organiser can set a closing time; reuse tested deadline enforcement and add the organiser’s closing-time choice in group_decisions. [part built]
- [ ] **DECIDE-06**: An organiser can close a decision with a required written outcome; computed consensus closure exists, while the written-outcome field and closing flow remain. [part built]
- [ ] **DECIDE-07**: An organiser can add an optional "what we learned" line. [new module: group_decisions]

### Act and follow through

- [ ] **ACT-01**: An organiser can assign an action from an outcome. [glue]
- [ ] **ACT-02**: An organiser can set an action's due date. [glue]
- [ ] **ACT-03**: A member can update their action's status. [glue]
- [ ] **ACT-04**: A member can open an action's source decision. [glue]
- [ ] **ACT-05**: A member can link an action to an optional practice payment; reuse retained payments and add the action link, without a second proposal for an already-passed payment decision. [part built]
- [ ] **ACT-06**: A member can read the linked payment’s approval progress; retained payment progress exists, while the action-page link and access check remain. [part built]

### Find the record

- [ ] **FIND-01**: A member can search published outcomes; existing Search API and Solr plumbing remains, while outcome indexing and its access test remain. [part built]
- [ ] **FIND-02**: A member can ask the existing cited assistant for an outcome; outcome ingestion and retrieval remain. [part built]
- [ ] **FIND-03**: A member can open a citation they have permission to read; verify on a running site, including the new outcomes. [built]
- [ ] **FIND-04**: A member can find an outcome's linked actions. [glue]

Retain existing backup, restore and export evidence. Scoped member export stays parked.

### Duties

- [ ] **DUTY-01**: An organiser can create a duty with a name, area, role and schedule. [glue]
- [ ] **DUTY-02**: An organiser can set its holder rotation. [glue]
- [ ] **DUTY-03**: A member can mark their own duty done. [glue]
- [ ] **DUTY-04**: A member can confirm another holder's completed duty. [glue]
- [ ] **DUTY-05**: An organiser can attach an optional practice-money reward slot. [glue]
- [ ] **DUTY-06**: A member can read an append-only completion record: duty, area, doer, confirmer and date. [glue]
- [ ] **DUTY-07**: An organiser can opt the group into weighting. [setting]
- [ ] **DUTY-08**: A member can read weights computed from completion records at read time, never stored. [glue]
- [ ] **DUTY-09**: A member sees a thanks when a duty they completed is confirmed. [glue]
- [ ] **RECOG-01**: A group's page shows plain milestones (first event held, first decision closed, duties done this month) with no ranking of members. [glue]

The reward slot can later hold a payment, credit or voucher. Weighting starts off. Across sites, share signed statements, never a score; that work stays in federation.

### Notifications and one "waiting on you" page

- [ ] **NOTIF-01**: A member can choose a daily digest; verify on a running site, with the missing daily default covered by SETUP-01. [built]
- [ ] **NOTIF-02**: A member keeps their notification choices free from organiser overrides; verify on a running site. [built]
- [ ] **NOTIF-03**: A member receives one invitation when a discussion gains a decision; reuse existing notice deduplication and add the discussion trigger and stock notice-pipeline binding. [part built]
- [ ] **NOTIF-04**: A member can receive a closing reminder only while their response is missing. [glue]
- [ ] **NOTIF-05**: A member opens one page of pending decisions, actions, confirmations, practice approvals, held duties due and unaccepted changed rules; existing decision and notification lists remain, while the combined page and missing task sources remain. [part built]

Phase 60 sets the daily email digest default per kind of notice. Phase 69 covers decision invitations, closing reminders, outcomes, mentions and practice approvals through stock's notice pipeline, respecting each member's email choices.

## Roadmap rules

- Phase numbers: start at Phase 60 and count up. Do not restart at 1. The old roadmap and its branches use numbers up to 52; never reuse an old number.
- Phases follow the journey, in this order where dependencies allow: Set-up first (a fresh site and a new group come up right), then Join and welcome, Discuss, Attend, Decide, Act and follow through, Find the record, Duties, Notifications and the "waiting on you" page. A part may be one phase or two; a phase never mixes two parts.
- Each open question below is taken at its default and written into the roadmap as an assumption a later discuss step may change.
- Where each old phase goes is in `.planning/workstreams/v5/OLD-PHASES.md`. Phases whose verdict there is `prototype: <part>` bring their built plans with them: the new phase reuses that work and finishes only what the group's journey needs.
- The stock check is landed and whole. Before Phases 62 and 69 start, check mention notices (row 28) on a running site; before Phase 63 starts, check past events (row 42) and sign-up on a group's event by a site member outside the group (row 36).
- The owner's order is velocity. Phases 60–63 do not wait for the whole land-or-kill table or the money pass. A phase starting from an old branch waits only for that branch's row to be done; Phases 61 and 62 need old 49, branch `build-site-manager-jobs`. The read-only money pass gates only the first build that touches money.
- Later milestones get no phases yet.

## Fixed decisions

- The five web3 modules stay: siwe_login, safe_smart_accounts, group_treasury, safe_governance, gas_sponsor.
- group_decisions, group_agreements and group_duties (permanent names, ruling H42) live in our repository until after the pilot.
- No publishing of new modules before the pilot.
- Recognition yes, pressure no. Thanks, milestones and visible change are in. Streaks, random rewards, fear-of-missing-out prompts and leaderboards are off by default.
- Recipes beside the install profile.
- Config arrives by a fresh install; no update hooks.
- Stock components first. A new pattern is drawn for the owner before it is built.
- Matching every feature of every leader is not a goal.

## Open questions the roadmap must not guess

Each is taken at its default and written into the roadmap as an assumption a later discuss step may change.

- Which decision templates ship? Default: sense check and proposal; House consensus waits for the house recipe, and time polls are deferred.
- Who may decide in an open group? Default: the organiser names eligible members; readers stay separate.
- Which reasons are required? Default: none for sense checks; a reason for objections or blocks.
- Does the prototype run payments? Default: optional practice-only path using retained code; fund off otherwise.
- What are duty rotation rules? Default: an ordered list with a named second confirmer.
- What weighting rule applies? Default: off; no weighted votes or automatic payouts.
- What counts as prototype done? Default: four of five newcomers complete RSVP, discussion, decision and outcome retrieval without help or access leaks.
- Which invitation terms and service promises apply? Default: retain the existing pilot gates; the owner settles outstanding offer decisions.

## Research

Already on the hub; run no new research.

- `.planning/research/REQUIREMENTS-PASS-1128/OWNER-GO-AND-ADDITIONS-1128.md`
- `.planning/research/REQUIREMENTS-PASS-1128/SOL.md`
- `.planning/research/REQUIREMENTS-PASS-1128/NEON.md`
- `.planning/wiki/raw/research/slice-leaders-2026-11-28/`

The stock check on running Open Social 13.1.0 is landed and whole in `.planning/research/REQUIREMENTS-PASS-1128/STOCK-CHECK.md`; check its remaining open ends before the phase that needs them starts. The 14.0 upgrade is a separate issue. Use our own interface wording.

## Future Requirements

Not in this milestone. Later milestones get no phases yet. The pilot milestone gets its phases when the prototype is built. The design of the tighten and federation milestones stays frozen until the pilot has run two real events and two real decisions.

- **Pilot**: real use and feedback; event reminders and group filter; remaining practice-fund work.
- **Tighten**: real-money rails, enforcement, sanctions, mediation, reporting against a group's own rule, the house recipe with House consensus, full exit proof and assistant expansion.
- **Federation**: cross-site knowledge, authority, funds and attestations; local AI.

Later, as issues:

- Optional event deposit returned on attendance.
- Tool inventory and check-out.
- A game-style second front end.

## Out of Scope

| Feature | Reason |
|---------|--------|
| Reporting against a group's own rule | Tighten milestone; the prototype uses stock's site-wide report reasons and report queue, with old 49's Reports tab for members-only groups |
| DECIDE-08: House consensus | Waits for the house recipe; localnodes_consensus stays installed as it is now, untouched until then |
| Scoped member export | Stays parked; existing backup, restore and export evidence is retained |
| Time polls | Deferred (default answer to the decision-templates question) |
| Weighted votes and automatic payouts | Weighting starts off (default answer to the weighting question) |
| A shared score across sites | Across sites, share signed statements, never a score; that work stays in federation |
| Publishing new modules | No publishing of new modules before the pilot |
| Update hooks for config | Config arrives by a fresh install |
| Streaks, random rewards, fear-of-missing-out prompts, leaderboards | Recognition yes, pressure no; off by default |
| Matching every feature of every leader | Not a goal |
| The Open Social 14.0 upgrade | A separate issue |

## Traceability

Which phases cover which requirements. Filled in during roadmap creation.

| Requirement | Phase | Status |
|-------------|-------|--------|
| SETUP-01 | Phase 60 | Complete |
| SETUP-02 | Phase 60 | Complete |
| SETUP-03 | Phase 65 | Pending |
| SETUP-04 | Phase 60 | Complete |
| SETUP-05 | Phase 60 | Complete |
| JOIN-01 | Phase 61 | Pending |
| JOIN-02 | Phase 61 | Pending |
| JOIN-03 | Phase 61 | Pending |
| JOIN-04 | Phase 61 | Pending |
| JOIN-05 | Phase 61 | Pending |
| JOIN-06 | Phase 61 | Pending |
| DISC-01 | Phase 62 | Pending |
| DISC-02 | Phase 62 | Pending |
| DISC-03 | Phase 62 | Pending |
| DISC-04 | Phase 64 | Pending |
| DISC-05 | Phase 62 | Pending |
| DISC-06 | Phase 62 | Pending |
| EVENT-01 | Phase 63 | Pending |
| EVENT-02 | Phase 63 | Pending |
| EVENT-03 | Phase 63 | Pending |
| EVENT-04 | Phase 63 | Pending |
| EVENT-05 | Phase 63 | Pending |
| EVENT-06 | Phase 63 | Pending |
| EVENT-07 | Phase 63 | Pending |
| DECIDE-01 | Phase 64 | Pending |
| DECIDE-02 | Phase 64 | Pending |
| DECIDE-03 | Phase 64 | Pending |
| DECIDE-04 | Phase 64 | Pending |
| DECIDE-05 | Phase 64 | Pending |
| DECIDE-06 | Phase 64 | Pending |
| DECIDE-07 | Phase 64 | Pending |
| ACT-01 | Phase 66 | Pending |
| ACT-02 | Phase 66 | Pending |
| ACT-03 | Phase 66 | Pending |
| ACT-04 | Phase 66 | Pending |
| ACT-05 | Phase 66 | Pending |
| ACT-06 | Phase 66 | Pending |
| FIND-01 | Phase 67 | Pending |
| FIND-02 | Phase 67 | Pending |
| FIND-03 | Phase 67 | Pending |
| FIND-04 | Phase 67 | Pending |
| DUTY-01 | Phase 68 | Pending |
| DUTY-02 | Phase 68 | Pending |
| DUTY-03 | Phase 68 | Pending |
| DUTY-04 | Phase 68 | Pending |
| DUTY-05 | Phase 68 | Pending |
| DUTY-06 | Phase 68 | Pending |
| DUTY-07 | Phase 68 | Pending |
| DUTY-08 | Phase 68 | Pending |
| DUTY-09 | Phase 68 | Pending |
| RECOG-01 | Phase 68 | Pending |
| NOTIF-01 | Phase 69 | Pending |
| NOTIF-02 | Phase 69 | Pending |
| NOTIF-03 | Phase 69 | Pending |
| NOTIF-04 | Phase 69 | Pending |
| NOTIF-05 | Phase 69 | Pending |

**Coverage:**
- v1 requirements: 56 total
- Mapped to phases: 56
- Unmapped: 0

---
*Requirements defined: 2026-11-28*
*Last updated: 2026-12-16 after rulings W24, G19 and H42 (milestone renamed "one group's journey"; goal, JOIN-02, EVENT-01 and RECOG-01 say "group" or "event" where they said "meetup"; group_duties added to the fixed decisions). The co-op starting setup is Phase 65's success criterion 3 in ROADMAP.md, with no requirement id of its own; the 56 ids and their phases are unchanged.*
*Earlier: 2026-11-28 after the second outside read (stock results in, stock-first re-tags, entry gate narrowed, DISC-04 to 64, DECIDE-08 out, RECOG-01 added) and the reconcile with main and the rulings register (built requirements read "verify on a running site"; JOIN-01 follows S11; private messages stay off).*
