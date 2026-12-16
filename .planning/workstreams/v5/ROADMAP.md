# Roadmap: Open Social AI Knowledge Gardens

## Milestones

- 🚧 **v5.0 Prototype: one group's journey** - Phases 60-69 (in progress, started 2026-11-28; named "one meetup journey" until 2026-12-16)

Later milestones (pilot, tighten, federation) get no phases yet. The pilot gets its phases when the prototype is built. The design of tighten and federation stays frozen until the pilot has run two real events and two real decisions.

The co-op pilot uses those two events and decisions for its [second-organizer acceptance walkthrough](../../pilot/FIRST-PILOT-NOTES.md#second-organizer-acceptance-test). A second host takes over an event using the LocalNodes record, and an authorized member can find the decisions made through the group's usual process. Try a voluntary first contribution where the group has a natural way to pitch in.

## Overview

One group's journey, end to end: a fresh site and a new group come up right, a newcomer joins, accepts the group's rules and is welcomed, members discuss, attend an event, decide, act on the outcome and find the record later; a thin duties slice and one "waiting on you" page close the loop. Any kind of group takes this journey; a meetup is one kind of event, not a kind of group (`.planning/research/community-and-group-1216/MODEL.md`). The journey is shown first to a local blockchain meetup group for feedback, then piloted with a co-op that holds events, on its own site (rulings W24 and G19). Stock Open Social screens are used wherever stock does the job; the new work is general modules in our repository (`group_agreements`, `group_decisions` and the duties module `group_duties`; permanent names, H42), recipes beside the install profile, and glue. Phase numbers start at 60 because the old roadmap and its branches use numbers up to 52; no old number is reused.

**Entry gates:** the owner's order is velocity. Phases 60–63 do not wait for the whole land-or-kill table or the money pass. A phase starting from an old branch waits only for that branch's row to be done, with its saved checks finished. The read-only money pass gates only the first build that touches money: any change to money code waits for it. Phase 60's practice-fund recipe only switches on the existing fund stack through the existing practice switch and changes no money code, so it does not wait. Cleanup and the other land-or-kill rows continue alongside work that does not need them.

**Rules for every phase** (fixed decisions, from REQUIREMENTS.md):
- Stock components first. A new pattern is drawn as one HTML mockup and built straight on; the owner reviews drawing and built screen weekly (his rule of 28 November).
- Config arrives by a fresh install; no update hooks. Recipes sit beside the install profile.
- `group_decisions`, `group_agreements` and `group_duties` live in our repository; no new module is published before the pilot (order after it: H47).
- The five web3 modules stay (siwe_login, safe_smart_accounts, group_treasury, safe_governance, gas_sponsor). Money in this milestone is practice money only.
- Recognition yes, pressure no: thanks, milestones and visible change are in; streaks, random rewards, fear-of-missing-out prompts and leaderboards are off by default.
- Our own interface wording; labels quoted from other products are re-read at the source first.
- Members-only groups: every record type added later in this milestone (decisions, outcomes, actions, duties, completion records) stays hidden from site managers who are not in the group, as Phase 61 sets out for JOIN-06.

**Stock check:** landed and whole on running Open Social 13.1.0 (`.planning/research/REQUIREMENTS-PASS-1128/STOCK-CHECK.md`). Its module switches, email defaults, profile privacy and Solr dependency are in Phase 60; stock enrollment, search access and notification choices are reused. Mention notices are checked before Phases 62 and 69, and past events and sign-up by a site member outside the group before Phase 63. These open ends do not hold Phase 60. The 14.0 upgrade is a separate issue.

**Milestone-level assumptions** (defaults for the open questions; a later discuss step may change them):
- **Prototype done:** four of five newcomers complete RSVP, discussion, decision and outcome retrieval without help or access leaks. Judged at the milestone audit; it has no phase of its own.
- **Invitation terms and service promises:** retain the existing pilot gates; the owner settles the outstanding offer decisions.

**Work that lands outside this roadmap** (land-or-kill, per `OLD-PHASES.md`): old 49 (site manager jobs and reports, branch `build-site-manager-jobs`) lands as built and closes on its own. Phases 61 and 62 wait for that row to be done, not for the whole table. A landing verdict is not proof that checks passed; the saved checks are finished first.

## Phases

**Phase Numbering:**
- Integer phases (60, 61, 62): planned milestone work
- Decimal phases (60.1, 60.2): urgent insertions (marked with INSERTED)

### 🚧 v5.0 Prototype: one group's journey (In Progress)

**Milestone Goal:** one group's journey (join, accept its rules, discuss, attend, decide, act, take a duty, find the record), shown first to a local blockchain meetup group for feedback, then piloted with a co-op that holds events; built from stock Open Social screens wherever stock does the job, plus the no-reply sense check, the learning line, seeded welcomes, a thin duties slice and an optional practice-payment link.

- [x] **Phase 60: Meetup site set-up** - A fresh meetup site comes up from the base and meetup recipes, every new group starts with a welcome discussion, and an optional practice-fund recipe can be turned on (completed 2026-11-29)
- [x] **Phase 61: Join and welcome** - A newcomer signs in (S11 on funds sites, password on funds-off sites), joins an open group, accepts its named rules and finds the welcome; members-only records stay hidden from outside site managers (completed 2026-12-06)
- [ ] **Phase 62: Discuss** - Members start topics, reply, mention each other and report content using stock's site-wide reasons; organisers close reports in members-only groups and site managers close them in open groups
- [ ] **Phase 63: Attend** - An organiser publishes an event with a capacity; a person with no account RSVPs by name and email, takes a place at once and gets confirmation mail and a calendar file; past events stay findable
- [ ] **Phase 64: Decide** - A one-tap sense check leads to a proposal whose options carry their meaning; the organiser closes it on time with a written outcome and an optional learned line; members open the linked decision from its discussion
- [ ] **Phase 65: Practice sense check in new groups** - Every new group also starts with a practice sense check, and a co-op site can start from a co-op starting setup (the second Set-up phase, after the sense check exists)
- [ ] **Phase 66: Act and follow through** - An outcome becomes assigned actions with due dates that members update, each traceable to its decision and, where practice funds are on, to a practice payment
- [ ] **Phase 67: Find the record** - A member searches outcomes, asks the assistant for a cited outcome, opens only citations they may read, and follows an outcome to its actions
- [ ] **Phase 68: Duties** - A rotating duty is marked done by its holder and confirmed by a second member, recorded append-only, with an optional practice reward and opt-in weighting computed when read; the group page shows plain milestones without ranking members
- [ ] **Phase 69: Notifications and the waiting-on-you page** - Members are interrupted only for what needs them, can take a daily digest, and see everything waiting on them on one page

## Phase Details

### Phase 60: Meetup site set-up
**Goal**: An organiser's fresh meetup site comes up right from the recipes, and every group created on it starts with its welcome discussion, with no hand configuration after install.
**Lead**: journey lead (done)
**Depends on**: Nothing (first phase of this milestone)
**Requirements**: SETUP-01, SETUP-02, SETUP-04, SETUP-05
**Success Criteria** (what must be TRUE):
  1. An organiser who creates a fresh site gets a working meetup site set up by the base and meetup recipes beside the install profile, with nothing configured by hand afterwards.
  2. A member of any group created on that site finds a welcome discussion already there, though the organiser never added it.
  3. The optional practice-fund recipe uses the existing practice switch; new demo sites default to practice funds (U14), while sign-up sites keep their own choice; a site where it is not turned on offers no funds anywhere.
  4. On a fresh site, streaks, random rewards, fear-of-missing-out prompts and leaderboards all start off: a member using the site meets none of them.
  5. The recipes switch on the stock modules our install still leaves off: `social_event_an_enroll`, `social_event_max_enroll` and `social_content_report`. The attendee export (`social_event_enrolments_export`) waits for Phase 63, which switches it on together with its access rules (D-24 in 60-CONTEXT). Add to calendar is already on through our platform, with its iCalendar settings, and stays so. Private messages stay off (A6-1128; `MessagesOffByDefaultTest`).
  6. Email defaults per kind of notice are Daily rather than Immediately (row 53); member choices remain their own. The recipes keep `social_profile_show_email` off (row 18), carrying over the existing `localnodes_platform` install setting and its test.
  7. Search works with the Solr service available; stock has no database fallback (row 33).
**Boundary**: recipes, defaults and welcome seeding on the provisioning and fund code that already exists, nothing more. The practice-fund recipe only switches on the existing fund stack and changes no file in the money modules; if it turns out to need such a change, that part waits for the read-only money pass and the rest of the phase goes ahead.
**Carries**: old 23 (self-serve onboarding: reuse the built provisioning path, finish the meetup defaults) and old 25.3 (group templates: base and meetup defaults; broader recipes wait). Existing module: `localnodes_group_setup`; `localnodes_consensus` stays installed as it is now (a platform dependency, with `localnodes_proposal_feed`), untouched until the house recipe.
**Assumption** (a later discuss step may change it): the prototype runs payments only as an optional practice-only path using retained code. The fund is off on sign-up sites unless their organiser picks practice; new demo sites come up with practice funds on (U14, not yet built: provisioning still defaults `web3` to off). Changing that default touches the provisioning workflow's key and token steps, so it waits for the read-only money pass if it needs more than the input's default value. This covers SETUP-04 here and ACT-05/ACT-06 in Phase 66.
**Note**: the seeded practice sense check (SETUP-03) is Set-up work too, but it seeds a template that Phase 64 builds, so it is Phase 65.
**Plans**: 10/10 plans complete

Plans:
**Wave 1**
- [x] 60-01-PLAN.md — tracer: base and meetup recipes applied by one entrypoint helper; one site built from the image, read back and left running (wave 1)

**Wave 2** *(blocked on Wave 1 completion)*
- [x] 60-10-PLAN.md — throwaway-site probe on the tracer's site and a phase-base site; verdict line; PHPUnit runner up (wave 2, before every later plan)

**Wave 3** *(blocked on Wave 2 completion)*
- [x] 60-02-PLAN.md — practice-fund recipe on the existing switch; organiser calls defer indexing (wave 3)
- [x] 60-03-PLAN.md — welcome seed module: one welcome discussion in every new group (wave 3)
- [x] 60-04-PLAN.md — guards: recipe file rules, stays-off scan, pressure features off, funds-off site (wave 3)

**Wave 4** *(blocked on Wave 3 completion)*
- [x] 60-05-PLAN.md — final meetup recipe and daily email; recipe-site defaults; permissions classified; launch-gate rows (wave 4)

**Wave 5** *(blocked on Wave 4 completion)*
- [x] 60-06-PLAN.md — gate legs: fresh walk and existing-site leg (wave 5)

**Wave 6** *(blocked on Wave 5 completion)*
- [x] 60-07-PLAN.md — funds-off image site; a person checks the member pages (wave 6)

**Wave 7** *(blocked on Wave 6 completion)*
- [x] 60-08-PLAN.md — review gate: Codex twice on one ref, Gemini prompt owed (wave 7)

**Wave 8** *(blocked on Wave 7 completion)*
- [x] 60-09-PLAN.md — U14: new demo sites start with practice funds, sign-up runs keep their choice; own gate or revert (wave 8, last)

### Phase 61: Join and welcome
**Goal**: A newcomer gets into a group and knows its rules: sign in the way the site offers (S11's order with funds on, stock password with funds off), join an open group, accept the group's named rules revision, and find the welcome waiting; a members-only group keeps its records from site managers who are not in it.
**Lead**: journey lead
**Depends on**: Phase 60; old 49's `build-site-manager-jobs` land-or-kill row done
**Requirements**: JOIN-01, JOIN-02, JOIN-03, JOIN-04, JOIN-05, JOIN-06
**Success Criteria** (what must be TRUE):
  1. Verify open joining and both sign-in paths on a running site: stock password sign-in with funds off; with funds on, S11's order (the sign-in panel, the person's own browser wallet, then "Email me a sign-in link"), with "Manager sign-in" separate and the wallet proof before funds or votes.
  2. A member can accept a named revision of the group's rules, and the group keeps a record of who accepted which revision.
  3. When the rules change, a member who accepted an earlier revision sees a prompt to accept the new one.
  4. A new member can open the group's seeded welcome discussion.
  5. Verify the existing members-only access protections without weakening them; no new privacy promise or hardening work for members-only groups (A13-1128 moves that to the launch gate).
**Stock check**: stock provides sign-in and open joining (rows 21 and 23); per-group consent is not in stock (row 12), so JOIN-03 uses `group_agreements`.
**New module**: `group_agreements` (rules with tracked consent), in our repository; its screens are drawn as one HTML mockup in `lead-handoff/questions/` (phase number in the file name) and built straight on; the owner looks at drawing and built screen together in his weekly look.
**Builds on**: the members-only scope already in `localnodes_platform` (`MembersOnlyScope`), and old 49 (a site manager sees and does nothing inside a members-only group they are not in), which lands as built outside this roadmap.
**Plans**: 22/22 plans executed

Plans:
**Wave 1**
- [x] 61-01-PLAN.md — tracer: the group_agreements module's thinnest whole path; an organiser publishes named rules and a member accepts them on a meetup-recipe site; the meetup recipe switches it on (wave 1)

**Wave 2** *(blocked on Wave 1 completion)*
- [x] 61-02-PLAN.md — the record's guarantees: unique keys, revisions and acceptances that never change, entity access handlers; the Rules tab; the module named in the two meetup test lists (wave 2)
- [x] 61-03-PLAN.md — welcome retry for a group whose welcome failed, and the welcome lookup (wave 2)

**Wave 3** *(blocked on Wave 2 completion)*
- [x] 61-04-PLAN.md — publish form with "What changed", rules page states, side panel, organisers' acceptance list (wave 3)

**Wave 4** *(blocked on Wave 3 completion)*
- [x] 61-05-PLAN.md — access matrix, not found for members-only rules outside the group, clean-up on account and group deletion (wave 4)

**Wave 5** *(blocked on Wave 4 completion)*
- [x] 61-06-PLAN.md — changed-rules prompt; the first-minutes branch's entry steps recorded as taken or deferred; landing on the rules after joining; welcome card after accepting (wave 5)

**Wave 6** *(blocked on Wave 5 completion)*
- [x] 61-07-PLAN.md — walk changes: seed step, members-only placeholder, not found expectation, the cut's pages files (wave 6)

**Wave 7** *(blocked on Wave 6 completion)*
- [x] 61-08-PLAN.md — sign-in title test fixed; funds-off site: stock sign-in, joining, accepting and the welcome (wave 7)

**Wave 8** *(blocked on Wave 7 completion)*
- [x] 61-09-PLAN.md — funds-on sign-in order, fresh walk and existing-site legs, screenshots and the built note (wave 8)

**Wave 9** *(blocked on Wave 8 completion; gap closure of 61-UAT.md)*
- [x] 61-12-PLAN.md — gap closure: the Rules tab active on the publish page and the list, and each page's own heading in the content (UAT 1, 2) (wave 9)
- [x] 61-14-PLAN.md — gap closure: the unticked error as drawn (top message linking to the box, plain line under it), Accept rules as the main button (UAT 6, 3) (wave 9)
- [x] 61-16-PLAN.md — gap closure: the changed-rules prompt as an information message with its button, the join message as information (UAT 7) (wave 9)

**Wave 10** *(blocked on 61-12)*
- [x] 61-13-PLAN.md — gap closure: the rules and the welcome in stock cards, the lead-in sentence, the acceptance card's padding (UAT 5, 9, 4) (wave 10)
- [x] 61-15-PLAN.md — gap closure: the publish form's "New rules" card and field order, Publish rules main, Cancel and Back to rules bordered (UAT 10, 3) (wave 10)
- [x] 61-17-PLAN.md — gap closure: the site's own refusal page on the publish page and the list (D-26), tests and pages file updated (UAT 8) (wave 10)

**Wave 11** *(blocked on 61-12 to 61-17)*
- [x] 61-18-PLAN.md — gap closure: the closing walk on one cut: plan 08's and plan 09's running-site checks again, the refusal on the fresh-kind and the moved site (wave 11)

**Wave 12** *(blocked on 61-18)*
- [x] 61-19-PLAN.md — gap closure: the closing compare: 22 pictures read at both widths, built note rewritten, 61-UAT.md updated; stops the phase if a lane-built difference is open (wave 12)

**Wave 13** *(blocked on 61-19)*
- [x] 61-20-PLAN.md — gap closure: the second round's fixes: whether the 390 tab strip is ours (one funds-off site, both picture ways), then tests 10 to 16 fixed with stock classes or named as stock, every test class green (wave 13)

**Wave 14** *(blocked on 61-20)*
- [x] 61-21-PLAN.md — gap closure: the closing walk again on the cut after the second round's fixes: plan 08's and plan 09's running-site checks, plan 18's records kept aside (wave 14)

**Wave 15** *(blocked on 61-21)*
- [x] 61-22-PLAN.md — gap closure: the closed-list compare: tests 1 to 16 only, each pass, stock cannot give or launch-gate (todo and LAUNCH-GATE row), built note and 61-UAT.md closed; stops the phase only on private data, a payment or a page a person cannot finish (wave 15)

**Wave 16** *(blocked on 61-22)*
- [x] 61-10-PLAN.md — review gate: word scan, tests on one ref, Codex twice, Gemini prompt owed (wave 16)

**Wave 17** *(blocked on Wave 16 completion and old 49's land-or-kill row)*
- [x] 61-11-PLAN.md — JOIN-06 on a running site after old 49 lands (or against main's protections if it is killed) (wave 17, last)
**UI hint**: yes

### Phase 62: Discuss
**Goal**: Members talk in their group and report content using stock's site-wide reasons; organisers close reports inside members-only groups and site managers close them in open groups.
**Lead**: journey lead
**Depends on**: Phase 61; old 49's `build-site-manager-jobs` land-or-kill row done
**Requirements**: DISC-01, DISC-02, DISC-03, DISC-05, DISC-06
**Success Criteria** (what must be TRUE):
  1. A member can start a topic in their group, reply to a topic and mention another member in it.
  2. A member can report a topic or reply using stock's site-wide report reasons (`report_reasons`, rows 49–50).
  3. A site manager closes reports outside members-only groups in stock's queue; only old 49's already-started group Reports tab for organisers is finished, and further members-only hardening stays at the launch gate (A13-1128).
**Stock check**: stock provides topics and replies (rows 26–27). Before this phase starts, check a mention typed in the comment box and its notice on a running site (row 28).
**Builds on**: old 49's group Reports tab for members-only groups and stock's report queue outside them. Its `build-site-manager-jobs` row must be done before this phase starts. Reporting against a group's own rule waits for Tighten; DISC-04 and old 43's feed work move to Phase 64.
**Plans**: TBD

### Phase 63: Attend
**Goal**: A newcomer goes from a shared event link to the attendee list with only a name and email, taking a place at once as stock does, then gets confirmation mail and a calendar file; the organiser controls capacity and the attendee list; past events stay findable.
**Lead**: site lead (includes switching the attendee export on)
**Depends on**: Phase 61
**Requirements**: EVENT-01, EVENT-02, EVENT-03, EVENT-04, EVENT-05, EVENT-06, EVENT-07
**Success Criteria** (what must be TRUE):
  1. An organiser can publish an event and set how many people it can take, and the event page shows it.
  2. A person with no account can RSVP from the event's public link using only their name and email, and their place counts at once (rows 5 and 37). For an event every signed-in member may read (public or community; E13), the confirmation mail to that person names the event, its date and time, its place or online link, and carries a calendar file or link; for a members-only event it keeps the neutral line, and every other notice stays neutral. This is one change to our notice templates (`NoticeMailTemplates`), not a new mail system.
  3. Switch on stock's attendee export (`social_event_enrolments_export`, which pulls in `social_user_export`) only together with a project-owned restriction that holds whatever `administer users` says: no column, the group-memberships column included, shows a members-only group to someone who may not see it, on both the People export and the attendee export, proved by a Functional test that exports such a member and reads the file (todo `2026-11-28-meetup-member-export-is-on-for-staff-before-its-columns-are-set.md`, rated HIGH). Then verify the actual CSV export, with the Email column, for the event's maker, its co-hosts and site managers outside members-only groups; being a group organiser alone grants nothing.
  4. A member can find the group's past events.
**Stock check**: stock provides immediate enrollment and capacity (rows 36–38), CSV export with a setting (row 6), and add to calendar after its two settings are filled (row 7). Row 5's mail finding describes plain stock only: on our sites `localnodes_platform`'s `NoticeMailTemplates` (since 11 November) already replaces every notice mail with a neutral line (no raw placeholder, but no event name, date or place either). The no-account sign-up mail (`social_event_an_enroll`) is not in that list; check it on a site with our modules on before planning EVENT-03. Before this phase starts, also check past group events (row 42) and sign-up on a group's event by a site member outside the group, including "enroll outside group" (row 36), on a running site.
**Carries**: old 51 (three built plans: who may open the attendee list, the calendar file, the organiser's notice); this phase reuses them and finishes only the event gaps the group's journey needs. Existing modules: `localnodes_events`, `localnodes_events_calendar`. Old 51.1 (reminders, group filter) stays in the pilot.
**Plans**: TBD
**UI hint**: yes

### Phase 64: Decide
**Goal**: A group decides in the open, up the ladder sense check, proposal, outcome: a sense check takes one tap, a proposal explains each option, every closed decision carries a written outcome, and a member can open the linked group_decisions decision from its discussion.
**Lead**: journey lead
**Depends on**: Phase 62
**Requirements**: DECIDE-01, DECIDE-02, DECIDE-03, DECIDE-04, DECIDE-05, DECIDE-06, DECIDE-07, DISC-04
**Success Criteria** (what must be TRUE):
  1. A member can answer a sense check with one tap, without writing anything.
  2. A member can start a proposal from a sense check, read what each option means before choosing, and give a reason where the proposal's template asks for one.
  3. An organiser can set a decision's closing time, and can close it only by writing its outcome on the decision page, adding a "what we learned" line if they wish.
  4. From a discussion that led to a decision, a member can open that decision in one step, tested against `group_decisions`.
**Assumptions** (a later discuss step may change them):
  - Templates: sense check and proposal ship; House consensus waits for the house recipe and time polls are deferred.
  - Who may decide in an open group: the organiser names the eligible members; readers stay separate.
  - Reasons: none for sense checks; a reason is required for objections or blocks.
**Carries**: old 47 (carry its three built plans forward and finish only the decision slice this journey needs), old 50 (the approved decision screens, built here with the new decisions part, not twice) and old 43 (reuse the held feed work for the discussion-to-decision link against `group_decisions`). Existing feed module: `localnodes_proposal_feed`. `localnodes_consensus` stays installed as it is now (a platform dependency, with `localnodes_proposal_feed`), untouched until the house recipe.
**New module**: `group_decisions` (named templates, a meaning under each option, reasons, a closing time, a written outcome), in our repository, built flat under `html/modules/custom/group_decisions/` with no dependency on `localnodes_platform` and its Open Social screens in a `modules/social_group_decisions/` add-on folder from the first commit (H44; todo `2026-12-16-phase-64-group-decisions-flat-with-add-on-folder.md`); its screens are drawn as one HTML mockup in `lead-handoff/questions/` (phase number in the file name) and built straight on; the owner looks at drawing and built screen together in his weekly look.
**Plans**: TBD
**UI hint**: yes

### Phase 65: Practice sense check in new groups
**Goal**: Every new group starts with a practice sense check beside its welcome discussion, so a member's first decision is a safe one-tap try.
**Lead**: journey lead
**Depends on**: Phase 60, Phase 64
**Requirements**: SETUP-03
**Success Criteria** (what must be TRUE):
  1. A member of any newly created group finds a practice sense check already there, though the organiser never added it.
  2. A member can answer that practice sense check with one tap, as with any other sense check.
  3. An organiser who creates a fresh site from the co-op starting setup gets, with nothing configured by hand afterwards, the Commons group, a stewards group and a working group, in co-op words and with open visibility; each of those groups also starts with its welcome discussion and its practice sense check. (Added 2026-12-16 for the co-op pilot, W24 and G19; `.planning/research/community-and-group-1216/MODEL.md`, section 4.)
**Note**: this is the second Set-up phase. It stands alone because it seeds the sense check template built in Phase 64, and a phase never mixes two parts. The co-op starting setup is Set-up too, so the phase still covers one part; it sits beside the meetup recipe, which stays the feedback demo's setup.
**Plans**: TBD

### Phase 66: Act and follow through
**Goal**: A decision's outcome turns into work that gets done: assigned actions with due dates, kept up to date by the members doing them, each traceable to its decision and, where practice funds are on, to a practice payment.
**Lead**: money lead (waits on Phase 64)
**Depends on**: Phase 60, Phase 64
**Requirements**: ACT-01, ACT-02, ACT-03, ACT-04, ACT-05, ACT-06
**Success Criteria** (what must be TRUE):
  1. From a closed decision's outcome, an organiser can assign an action to a member and set its due date.
  2. A member can update the status of their own action and open the decision it came from.
  3. On a site with the practice-fund recipe on, a member can link an action to a practice payment and read how far that payment's approval has got.
  4. On a site without practice funds, actions work the same and offer no payment link.
  5. Visible change is shown by stock's activity stream on the group page plus each action's status.
**New pattern**: drawn as one HTML mockup in `lead-handoff/questions/` (phase number in the file name; drafted 28 November) and built straight on; the owner looks at drawing and built screen together in his weekly look.
**Carries**: old 44; take its unfinished payment-to-decision branch as the starting point, complete its deliberately red stop test, then finish the action-to-payment path. Practice money only.
**Assumption** (a later discuss step may change it): payments run only as the optional practice-only path using retained code; the fund is off otherwise (see Phase 60).
**Plans**: TBD
**UI hint**: yes

### Phase 67: Find the record
**Goal**: A member can find what the group decided and what came of it, by search or by asking the assistant, and is never shown anything they may not read.
**Lead**: journey lead
**Depends on**: Phase 66
**Requirements**: FIND-01, FIND-02, FIND-03, FIND-04
**Success Criteria** (what must be TRUE):
  1. A member can search for published outcomes and finds those from groups they may read, never those from groups they may not.
  2. A member can ask the existing assistant what the group decided and get an answer that cites the outcome.
  3. A member can open a citation they may read, and an answer never cites an outcome they may not read.
  4. From an outcome, a member can find the actions it led to.
**Boundary**: FIND-01 only indexes outcomes in stock Search API; stock's verified group access handles filtering (row 34), using the Solr service from Phase 60 (row 33).
**Carries**: the access checks of old 22 (closed: built), retained here. The existing backup, restore and export evidence is retained; scoped member export stays parked.
**Plans**: TBD

### Phase 68: Duties
**Goal**: A group shares its recurring duties fairly and visibly: each duty rotates, the holder marks it done, a second member confirms it, and the record of who did what cannot be rewritten.
**Lead**: money lead
**Depends on**: Phase 60, Phase 61
**Requirements**: DUTY-01, DUTY-02, DUTY-03, DUTY-04, DUTY-05, DUTY-06, DUTY-07, DUTY-08, DUTY-09, RECOG-01
**Success Criteria** (what must be TRUE):
  1. An organiser can create a duty with a name, area, role and schedule, and set the order in which members hold it.
  2. The holder can mark their duty done, and another member can confirm it.
  3. A member can read the append-only completion record (duty, area, doer, confirmer, date), and no entry in it can be changed or removed.
  4. An organiser can attach an optional practice-money reward slot to a duty when the practice-fund recipe is on; when it is off, the slot stays hidden.
  5. Weighting starts off, and no member sees weights. Once an organiser opts the group in, a member can read weights worked out from the completion record, and when the weighting rule changes, the weights shown change with it. That weights are worked out when read and never saved is proved by a named test or a storage check, not by a screen.
  6. A member can see that, after a completion is confirmed, the duty's next scheduled occurrence belongs to the next named holder in the rotation.
  7. When a duty a member completed is confirmed, that member sees a thanks for it.
  8. A group's page shows plain milestones (first event held, first decision closed, duties done this month) with no ranking of members.
**New pattern**: drawn as one HTML mockup in `lead-handoff/questions/` (phase number in the file name; drafted 28 November) and built straight on; the owner looks at drawing and built screen together in his weekly look.
**Module**: `group_duties` (renamed from `localnodes_duties`, H42), depending only on Group and Open Social, with no dependency on the decisions or set-up modules; the "Our milestones" block lives in the platform (H43). Hand-off to the lane: todo `2026-12-16-phase-68-group-duties-rename-and-dependencies.md`.
**Assumptions** (a later discuss step may change them):
  - Rotation: an ordered list of holders, with a named second confirmer.
  - Weighting: off by default; no weighted votes and no automatic payouts.
**Note**: the reward slot can later hold a payment, a credit or a voucher. Across sites, signed statements are shared, never a score; that work stays in federation.
**Plans**: TBD
**UI hint**: yes

### Phase 69: Notifications and the waiting-on-you page
**Goal**: Members are interrupted only for what needs them, and they can see everything waiting on them in one place.
**Lead**: site lead
**Depends on**: Phase 61, Phase 62, Phase 64, Phase 66, Phase 68
**Requirements**: NOTIF-01, NOTIF-02, NOTIF-03, NOTIF-04, NOTIF-05
**Success Criteria** (what must be TRUE):
  1. A member can choose a daily digest, and an organiser cannot override a member's notification choices.
  2. When a discussion gains a decision, each member gets one invitation to it.
  3. A member gets a closing reminder only while their response is still missing; once they respond, the reminders stop.
  4. A member can open one page that lists the decisions, actions and duty confirmations waiting on them, the duties they hold that are due, the changed rules they have not yet accepted, and, on a site with practice funds on, the practice approvals too.
**Stock check**: members already choose per-kind email frequency (row 53), and stock preserves their choices when defaults change (row 17); NOTIF-02 is verify only. Before this phase starts, check mention notices on a running site (row 28).
**Defaults**: Phase 60's recipe sets daily email digests per kind of notice. This phase keeps the member-facing choice and uses stock's notice pipeline for decision invitations, closing reminders, outcomes, mentions and practice approvals, respecting member choices.
**New pattern**: drawn as one HTML mockup in `lead-handoff/questions/` (phase number in the file name; drafted 28 November) and built straight on; the owner looks at drawing and built screen together in his weekly look.
**Plans**: TBD
**UI hint**: yes

## Old phases brought into this milestone

`OLD-PHASES.md` gives each old phase its verdict. The ones with a `prototype:` verdict land here. Old 44 is one of them although its branch is unfinished and its stop test is deliberately red: Phase 66 takes that branch as its starting point.

| Old phase | Verdict | New phase |
|-----------|---------|-----------|
| 23 Self-serve onboarding | prototype: Phase 60 Meetup site set-up | Phase 60 |
| 25.3 Group templates and consensus | prototype: Phase 60 Meetup site set-up | Phase 60 |
| 43 Proposals in the discussion feed | prototype: Phase 64 Decide (DISC-04 moved here) | Phase 64 |
| 51 Meetup event basics | prototype: Phase 63 Attend | Phase 63 |
| 47 Decisions in every group | prototype: Phase 64 Decide | Phase 64 |
| 50 Decisions pages match what was approved | prototype: Phase 64 Decide | Phase 64 |
| 44 Payments linked to decisions | prototype: Phase 66 Act and follow through (branch unfinished, stop test deliberately red) | Phase 66 |

Each new phase reuses the carried work and finishes only what the group's journey needs. A saved branch alone is not proof that its phase is nearly finished.

## Progress

**Execution Order:**
Phases execute in numeric order: 60 → 61 → 62 → 63 → 64 → 65 → 66 → 67 → 68 → 69

| Phase | Plans Complete | Status | Completed |
|-------|----------------|--------|-----------|
| 60. Meetup site set-up | 10/10 | Complete    | 2026-11-29 |
| 61. Join and welcome | 22/22 | Complete    | 2026-12-06 |
| 62. Discuss | 0/TBD | Not started | - |
| 63. Attend | 0/TBD | Not started | - |
| 64. Decide | 0/TBD | Not started | - |
| 65. Practice sense check in new groups | 0/TBD | Not started | - |
| 66. Act and follow through | 0/TBD | Not started | - |
| 67. Find the record | 0/TBD | Not started | - |
| 68. Duties | 0/TBD | Not started | - |
| 69. Notifications and the waiting-on-you page | 0/TBD | Not started | - |

---
*Last updated: 2026-12-16 after the owner's rulings W24, G19 and H42 and the orchestrator's H43 to H47 (milestone renamed "one group's journey": a meetup is an event, not a kind of group; goal and the meetup-only goal wording generalised; co-op starting setup added to Phase 65 as criterion 3; module notes in Phases 64 and 68). Phase numbers, names and completed states unchanged.*
*Earlier: 2026-11-28 after the second outside read (stock results in, stock-first re-tags, entry gate narrowed, DISC-04 to 64, DECIDE-08 out, RECOG-01 added) and the reconcile with main and the rulings register (built requirements read "verify on a running site"; JOIN-01 follows S11; private messages stay off).*
