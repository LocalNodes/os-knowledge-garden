# v5.0 — Prototype: one meetup journey

Workstream: v5. New phases start at 60 (the old roadmap and its branches use numbers up to 52). Never reuse an old number.

## Goal

Build one meetup journey: join, discuss, attend, decide, act, find the record.
Use stock Open Social screens wherever stock does the job.
Add the owner's no-reply sense check, learning line, seeded welcomes, thin duties slice and optional practice-payment link.

## What a person can do

These are candidate requirements. Tags describe expected work, not verified stock support: nothing here has been checked against stock Open Social yet, so every `[stock]` line carries the (stock check) mark.

### Join and welcome

- A member can sign in by email. [stock] (stock check)
- A member can join an open meetup group. [stock] (stock check)
- A member can accept a named rules revision. [new module: group_agreements] (stock check)
- A member can see a prompt to accept changed rules. [new module: group_agreements]
- A member can open the seeded welcome discussion. [glue]
- A member can use a members-only group whose records stay hidden from outside site managers. [glue]

### Discuss

- A member can start a group topic. [stock] (stock check)
- A member can reply to a topic. [stock] (stock check)
- A member can mention another member. [stock] (stock check)
- A member can open a linked decision from its discussion. [glue]
- A member can report content against a group rule. [glue]
- An organiser can close a group report within their access rights. [setting]

### Attend (events)

- An organiser can publish a meetup event. [stock] (stock check)
- A member can RSVP from a public link without an account, using name and email. [stock] (stock check)
- A member can confirm an RSVP through a mail link. [glue] (stock check)
- A member can receive a calendar file on confirmation. [glue] (stock check)
- An organiser can set an event capacity. [setting]
- An organiser can export the attendee list within their access rights. [stock] (stock check)
- A member can find past group events. [stock] (stock check)

### Decide

- A member can answer a sense check with one tap and no written reply. [new module: group_decisions]
- A member can start a proposal from its sense check. [new module: group_decisions]
- A member can read each option's meaning before choosing. [new module: group_decisions]
- A member can give a reason when the proposal template requires it. [new module: group_decisions]
- An organiser can set a closing time. [new module: group_decisions]
- An organiser can close a decision with a required written outcome. [new module: group_decisions]
- An organiser can add an optional "what we learned" line. [new module: group_decisions]
- A member can use the retained House consensus method. [setting]

### Act and follow through

- An organiser can assign an action from an outcome. [glue]
- An organiser can set an action's due date. [glue]
- A member can update their action's status. [glue]
- A member can open an action's source decision. [glue]
- A member can link an action to an optional practice payment. [glue]
- A member can read the linked payment's approval progress. [glue]

### Find the record

- A member can search published outcomes they may read. [glue]
- A member can ask the existing assistant for a cited outcome. [glue]
- A member can open a citation they have permission to read. [glue]
- A member can find an outcome's linked actions. [glue]

Retain existing backup, restore and export evidence. Scoped member export stays parked.

### Duties

- An organiser can create a duty with a name, role and schedule. [glue]
- An organiser can set its holder rotation. [glue]
- A member can mark their own duty done. [glue]
- A member can confirm another holder's completed duty. [glue]
- An organiser can attach an optional practice-money reward slot. [glue]
- A member can read an append-only completion record: duty, area, doer, confirmer and date. [glue]
- An organiser can opt the group into weighting. [setting]
- A member can read weights computed from completion records at read time, never stored. [glue]

The reward slot can later hold a payment, credit or voucher. Weighting starts off. Across sites, share signed statements, never a score; that work stays in federation.

### Notifications and one "waiting on you" page

- A member can choose a daily digest. [setting] (stock check)
- A member can keep their notification choices free from organiser overrides. [glue] (stock check)
- A member can receive one invitation when a discussion gains a decision. [glue]
- A member can receive a closing reminder only while their response is missing. [glue]
- A member can open one page of their pending decisions, actions, confirmations and practice approvals. [glue]

Default interruptions cover decision invitations, closing reminders, outcomes, mentions and practice approvals. Other activity goes in the digest.

### Set-up

- An organiser can create a fresh meetup site with base and meetup recipes beside the install profile. [setting]
- A member of any newly created group finds a welcome discussion already there, without the organiser adding it. [glue]
- A member of any newly created group finds a practice sense check already there, without the organiser adding it. [glue]
- An organiser can enable an optional practice-fund recipe. [setting]

## Fixed decisions

- The five web3 modules stay: siwe_login, safe_smart_accounts, group_treasury, safe_governance, gas_sponsor.
- group_decisions and group_agreements live in our repository until after the pilot.
- No publishing of new modules before the pilot.
- Recognition yes, pressure no. Thanks, milestones and visible change are in. Streaks, random rewards, fear-of-missing-out prompts and leaderboards are off by default.
- Recipes beside the install profile.
- Config arrives by a fresh install; no update hooks.
- Stock components first. A new pattern is drawn for the owner before it is built.
- Matching every feature of every leader is not a goal.

## Not in this milestone

- Pilot: real use and feedback; event reminders and group filter; remaining practice-fund work.
- Tighten: real-money rails, enforcement, sanctions, mediation, the house recipe, full exit proof and assistant expansion.
- Federation: cross-site knowledge, authority, funds and attestations; local AI.

Later milestones get no phases yet. The pilot milestone gets its phases when the prototype is built. The design of the tighten and federation milestones stays frozen until the pilot has run two real events and two real decisions.

Later, as issues:

- Optional event deposit returned on attendance.
- Tool inventory and check-out.
- A game-style second front end.

## Research

Already on the hub:

- .planning/research/REQUIREMENTS-PASS-1128/OWNER-GO-AND-ADDITIONS-1128.md
- .planning/research/REQUIREMENTS-PASS-1128/SOL.md
- .planning/research/REQUIREMENTS-PASS-1128/NEON.md
- .planning/wiki/raw/research/slice-leaders-2026-11-28/

Run no new research. Check marked stock behaviour on running Open Social 13.1.0 for two to five days, then build. The 14.0 upgrade is a separate issue. Use our own interface wording.

## Open questions the roadmap must not guess

- Which decision templates ship? Default: sense check, proposal and retained House consensus; defer time polls.
- Who may decide in an open group? Default: the organiser names eligible members; readers stay separate.
- Which reasons are required? Default: none for sense checks; a reason for objections or blocks.
- Does the prototype run payments? Default: optional practice-only path using retained code; fund off otherwise.
- What are duty rotation rules? Default: an ordered list with a named second confirmer.
- What weighting rule applies? Default: off; no weighted votes or automatic payouts.
- What counts as prototype done? Default: four of five newcomers complete RSVP, discussion, decision and outcome retrieval without help or access leaks.
- Which invitation terms and service promises apply? Default: retain the existing pilot gates; the owner settles outstanding offer decisions.

## Answers to the roadmap tool's questions

- Milestone: v5.0, "Prototype: one meetup journey". Confirmed as written above.
- Research before requirements: skip. The research is the files named above.
- Scope: every candidate requirement above is in this milestone, under its part. Nothing else is added.
- Phase numbers: start at Phase 60 and count up. Do not restart at 1.
- Phases follow the journey, in this order where dependencies allow: Set-up first (a fresh site and a new group come up right), then Join and welcome, Discuss, Attend, Decide, Act and follow through, Find the record, Duties, Notifications and the "waiting on you" page. A part may be one phase or two; a phase never mixes two parts.
- Each open question above is taken at its default and written into the roadmap as an assumption a later discuss step may change.
- Where each old phase goes is in `.planning/workstreams/v5/OLD-PHASES.md`. Phases whose verdict there is `prototype: <part>` bring their built plans with them: the new phase reuses that work and finishes only what the meetup journey needs.
- A requirement marked (stock check) rests on behaviour that is being checked on a running stock site now (`.planning/research/REQUIREMENTS-PASS-1128/STOCK-CHECK.md` when it lands). Its phase says so, and plans for it wait for that row.

