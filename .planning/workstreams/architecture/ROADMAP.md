# Roadmap: Open Social AI Knowledge Gardens

## Milestones

- 🚧 **A1.0 Architecture for every kind of group** — Phases 1-9 (architecture workstream; started 2026-11-24; decision records only, no product code)

## Milestone A1.0: Architecture for every kind of group

**Workstream:** `architecture` (run every GSD command with `--ws architecture`). Phase numbers are local to this workstream ("architecture phase N"); the v4 workstream keeps its own numbering (lane decision L1).

**Goal:** Write down the feature-complete end state for how LocalNodes models kinds of group, roles and per-group features, and the pieces the owner ruled on 11-23/24 (Community Safe at set-up F32, public consensus record D18, real-money funding rounds F28, the directory N1-N4 and G13, sharing public pages between sites), tested on paper against very different groups, so later build lanes (funds/voting, platform/privacy, sign-up, demos) start from numbered, quoted decisions instead of guesses shaped to the first pilot. Owner's framing (11-23): consider all possible group types as we build this; look down the road at what this looks like in its feature-complete implementation rather than building stepping stones.

**This milestone writes NO product code.** Every phase delivers a decision record:

1. `CONTEXT.md` from `/gsd-discuss-phase N --assumptions --ws architecture`, with numbered decisions; every owner ruling it rests on is quoted with its register row and date (`.planning/RULINGS-REGISTER.md`, locked list in `MILESTONE-ASSUMPTIONS.md` section 1) and is never presented as open (H30).
   - (11-24 late, checker note) Wherever a phase criterion below says "`CONTEXT.md` names / has / designs …", the phase's `NN-DECISION-RECORD.md` (written by its plans from `CONTEXT.md`) carries it in full; either file meets the criterion.
2. `RESEARCH.md` for the phase (domain research already in `research/`; the phase research settles the flags listed below).
3. A plan for the decision-record and hand-off work only (L2 as amended 11-24 under H37): writing and checking the record, the question files, and the notes for v4 (`V4-NOTES.md`) and the chief (`TODO-MAP.md`). No build plans, no execution of product work.

**Checks every phase's success criteria apply:**

- **(a) Paper test.** The phase's decisions are walked through for the six test groups: **co-op house, market vendor, maker space studio, meetup chapter, online guild, giving project**, each with a **web3-off row** (A9: `WEB3_ENABLED` defaults off, so the default site has no wallets, no funds and no role tokens). Gaps are recorded, not smoothed over.
- **(b) Rulings quoted, never reopened.** Every owner ruling the phase touches is quoted with its register row and date; none is called open. Lead or orchestrator text the owner later overrode (C253 D-05, D-07, D-13; C25 D-06/D-31) follows the owner (`MILESTONE-ASSUMPTIONS.md` section 2).
- **(c) Owner questions carried, not waited on.** Where a question file in `~/Code/localnodes/lead-handoff/questions/` applies (ARCH-01 to ARCH-05 and ARCH-07; ARCH-06 was ruled 11-24), the record states the working assumption from `MILESTONE-ASSUMPTIONS.md` section 4a and what changes if he answers otherwise (H37: nobody waits on him). New owner questions go out as files only where the decision is his (H4, H6, H36).

**Writes:** only inside `.planning/workstreams/architecture/` and the question files. No edits to v4 files, the rulings register, `PROJECT.md` or shared todos; proposals go to `V4-NOTES.md` and `TODO-MAP.md`.

## Phases

**Phase Numbering:**
- Integer phases (1, 2, 3): Planned milestone work
- Decimal phases (2.1, 2.2): Urgent insertions (marked with INSERTED)

- [ ] **Phase 1: Kinds, templates and the group record** - How any kind of group is modelled, what group and community templates carry, and the label-to-shape mapping
- [ ] **Phase 2: Roles, role tokens and source of truth** - Which record owns each role relation, per-kind role structures, web3-off roles and the role lifecycle
- [ ] **Phase 3: Features, decisions without a fund, one way to spend** - The per-kind feature matrix, decisions with no fund or no web3, one payment door and the paused money cards
- [ ] **Phase 4: Community Safe, handover ladder and fee wallet** - The Community Safe from site set-up to the end of the handover, and fee-wallet refills by decision
- [ ] **Phase 5: Public consensus record** - Member-signed responses, one fingerprint per closed decision, privacy for private groups, the web3-off record
- [ ] **Phase 6: Funding rounds with real money** - Where a round runs, the matching pool, who gives and receives, and the payout as one money decision
- [ ] **Phase 7: Directory and organisation record** - The directory entry's form, states, claims and credits, and its link to a Group or another site
- [ ] **Phase 8: Sharing public pages between sites** - How a site publishes public pages, how a hub reads and cites them, and his riffs on hubs
- [ ] **Phase 9: End-state paper test and hand-off** - The whole model walked through for every kind, gaps recorded, and numbered decisions handed to the build lanes

## Phase Details

### Phase 1: Kinds, templates and the group record
**Goal**: The decision record fixes how any kind of group is modelled (one group type carrying a per-group set-up record, a type per kind, or the hybrid), what a group template and a community template carry, how any label an organiser uses maps onto a shape, and where nesting and a change of kind would attach, so phases 2 to 9 build on one model.
**Depends on**: Nothing (first phase)
**Requirements**: KIND-01, KIND-02, KIND-03, KIND-04, KIND-05
**Success Criteria** (what must be TRUE):
  1. `CONTEXT.md` names the kinds model (K1, K2 or K3) with its costs counted from code: the `flexible_group` comparisons and creation sites (`GuideController.php:171`, `OrganizerCommands.php`), the private-group guard (`localnodes_platform.module:191-194`, `PrivateHouseQuerySubscriber.php:62-78`) and the Open Social patch points (`social_group.api.php:26,378`); it states how the private-group guard fails closed for every kind under the chosen model. ARCH-05's working assumption (K1, a separate type only with a written reason, K3) is stated with what changes if he picks a type per kind (the set-up record is still needed; added types, patches under `patches/`, and the guard rebuilt per type).
  2. The record defines what a group template carries (kind, roles shown, features on, default rules per D3/D6, wording, starting audience per G3) and what a community template carries (default groups and their templates, a few site defaults), how both stay editable with an advanced path (U8), the label-to-shape table that gives every kind he named (TA:145, E2, W19 as a stress case) a shape and helper questions with no refusal (G8), the nesting attachment point only (G7 parked), and how a group changes kind or moves site (X5).
  3. The per-kind wording ("This house only" versus "This group only") is put to the owner as a mockup with the lane's recommendation (look and flow, H6/H13, L9), and the record states the wording used until he answers.
  4. Paper test: each of the six groups gets a kind, a template, a shape and a starting audience, each with a web3-off row; the anonymous fellowship and the gathering are noted for the phase 9 stress test.
  5. G1, G3, G6, G7, G8, U2, U8, U11, W8/W12 and E2 are quoted with register row and date and none is called open; G13 stays his question for phase 7.
**Owner gate**: ARCH-07 who decides a group's move to another site (filed 11-24 late; working assumption: the group alone, L16). ARCH-05 group kinds (his lean is toward types; working assumption K1 with K3 as the escape hatch). Per-kind wording mockup (look and flow).
**Research flags**: Behaviour of a second group type on Open Social 13.1.0 (clone spike on paper) and the tab alter point; re-count Open Social's hard-coded `flexible_group` sites; Group 2.3.2 source versus the 4.x docs, including whether a group's kind can change; spike S2 (`group_permissions` 2.0.0-rc4 for the advanced path); spike S3 (ggroup) only to place the nesting attachment point. Pitfalls K1-K8, M4, M5.
**Plans**: 3 plans (decision-record and hand-off work only; waves 1 → 2 → 3)

Plans:
**Wave 1**
- [ ] 01-01-PLAN.md — tracer: `01-checks.sh` (V1-V7) and the record skeleton run green; then KIND-01 (kinds model, fail-closed privacy service, set-up record, spike S10) and KIND-02 (templates, owning-level table, application and advanced path, spike S2)

**Wave 2** *(blocked on Wave 1 completion)*
- [ ] 01-02-PLAN.md — record part B: KIND-03 labels to shapes on both axes, KIND-05 interim wording, KIND-04 nesting attachment, change of kind, moving site (ARCH-07), spike S3, paper test with web3-off rows, owner questions, hand-offs, corrections C1-C8

**Wave 3** *(blocked on Wave 2 completion)*
- [ ] 01-03-PLAN.md — hand-offs (V4-NOTES, TODO-MAP), KIND-05 wording mockup brief and owner question ARCH-09, final check (`01-checks.sh all`, every quoted ruling compared with the register)
**UI hint**: yes

### Phase 2: Roles, role tokens and source of truth
**Goal**: The decision record names the source of truth for every role relation and the direction of every mapping, shows how each kind's template brings roles that fit it, states what holds with web3 off, and covers the whole role lifecycle, so the funds/voting and platform lanes build one role model.
**Depends on**: Phase 1
**Requirements**: ROLE-01, ROLE-02, ROLE-03, ROLE-04
**Success Criteria** (what must be TRUE):
  1. `CONTEXT.md` has one table of role relations (Group roles, site roles, on-chain role tokens, fund approvers, connected outside DAOs) giving each one's source of truth and the direction of every mapping (working position A8: role tokens mirror Group roles, not the reverse).
  2. The record defines a role catalogue with per-kind subsets and a per-kind role-token tree whose default is the member-and-proposer tree but not its limit, and the lifecycle (joining, leaving, removal, lost wallet, drift between site and chain) with the reconcile path for each and who pays each on-chain change (F1, F2).
  3. A web3-off row shows every role still working with no role tokens, and site roles are narrowed so no site role reads a private group (G1); the private-group role-token fork (member tokens are readable on chain) is decided with a reason, or filed with the owner if it touches a public promise.
  4. Paper test: each of the six groups has a roles row (roles shown, tokens minted or not, recovery path, web3-off behaviour).
  5. G1, F1, F2, F8 and S9 are quoted with register row and date and none is called open; C25 D-13 and D-34 are cited as lead text, not rulings. No ARCH question file applies: the per-kind tree beyond member and proposer (O9) and member role tokens for private groups (O10) are recorded as lane decisions with reasons and go to him only if the design forks into his area (L8).
**Owner gate**: None filed. O9 and O10 are forks for this phase's discuss; the reviewer of the claims-hatter contract is his.
**Research flags**: Hats facts only from code on file; Hats beyond our code; MultiClaimsHatter with Allowlist or Agreement eligibility (spike S6); wearer visibility for private groups (unverified); per-role weighted Hats voting in Snapshot (spike S9); direction of mapping for connected outside DAOs (CONN-03). Pitfalls R1-R7.
**Plans**: 3 plans (decision-record and hand-off work only; waves 1 → 2 → 3)

Plans:
**Wave 1**
- [ ] 02-01-PLAN.md — tracer: `02-checks.sh` (V1-V8) and the record skeleton run green and shown to fire; then ROLE-01 (relations table, approver role, one may-decide list, connected outside groups) and ROLE-02 (role catalogue, roles shown per kind, token trees as template data, unlinked trees, cost lines, spikes S6 and S9)

**Wave 2** *(blocked on Wave 1 completion)*
- [ ] 02-02-PLAN.md — record part B: ROLE-04 lifecycle with who pays (joining, leaving, removal, lost wallet, drift), spikes S11 and S12; ROLE-03 web3 off, no site role reads a private group, the private-group token fork (D-16) beside ARCH-08; paper test with web3-off rows, gaps, owner questions, conflicts and hand-offs, corrections C1-C8

**Wave 3** *(blocked on Wave 2 completion)*
- [ ] 02-03-PLAN.md — hand-offs (V4-NOTES section 4, TODO-MAP), final check (`02-checks.sh all`, every quoted ruling compared with the register, every spike tag with research)

### Phase 3: Features, decisions without a fund, one way to spend
**Goal**: The decision record fixes which features each kind of group gets and what switching them off does, how decisions work with no fund and with web3 off, and one way to spend with every payment tied to an agreed decision and an amount, so the funds/voting lane and the two paused money cards resume on settled rules.
**Depends on**: Phase 1, Phase 2
**Requirements**: FEAT-01, FEAT-02, FEAT-03, FEAT-04, FEAT-05, FEAT-06
**Success Criteria** (what must be TRUE):
  1. A feature matrix covers the six groups against library, events, decisions, fund, payment votes, small-payment allowance, shop, bounty board, funding rounds, directory entry and shared public pages, marking each default, switchable or later; it states that switching a feature off hides its content and never deletes it, and what happens when a fund holding money is switched off.
  2. The record shows decisions working for a group with no fund and on a web3-off site (today voting needs a fund), with the fallback for a fundless group that wants majority votes (O8).
  3. The record designs one way to spend as ruled 11-24 (ARCH-06 closed: one "Propose a payment" door; before voting is on, approvers pay and each payment links to a decision with an amount, D17; once voting is on, the vote machinery pays and direct payments are refused unless the allowance is on), with the small-payment allowance off by default at $0 and turned on only by a group decision (F24 as amended 11-20), how a linked decision cannot pay twice, and how proposals show in the activity feed to whoever each proposal's own visibility allows (public, community or group, limited by its group; owner ruling 11-24 late), with a discussion thread (D19).
  4. The record marks each money rule as enforced by the site only or by the fund itself, with the wording rule that follows (F20, W1); the two paused money cards are dispositioned (voted-fund-refusal's default changed to allowance off at $0 per L6; approver-asset-choice placed under the spend design), each with what it needs before it resumes.
  5. Paper test of all six groups with a web3-off row; D1, D3 to D7, D17, D19 (11-24), F8, F9, F12, F13 and F24 (as amended 11-20) are quoted with register row and date and none is called open.
**Owner gate**: none left for the spend model (ARCH-06 closed 11-24, ruled). The allowance staying off at $0 is ruled (F24).
**Research flags**: On-chain guard choice (Allowance module, Roles modifier, or our reviewed guard or fallback-handler contract; unverified); a pre-send hook in `safe_smart_accounts` (a release of a module we publish); a fundless majority-vote engine. Pitfalls SP1-SP5, FS1, FS2.
**Plans**: 4 plans (decision-record and hand-off work only; waves 1 → 2 → 3 → 4)

Plans:
**Wave 1**
- [ ] 03-01-PLAN.md — tracer: `03-checks.sh` (V1-V10 plus a 24-case selftest) and the record skeleton run green and shown to fire; then FEAT-01 (one feature-access service, switch rules with a fund only ever paused, the feature matrix) and FEAT-02 (one decision engine behind one door, the vote door while ARCH-08 is not yet answered, fundless majority as a proposal to p253, one read seam)

**Wave 2** *(blocked on Wave 1 completion)*
- [ ] 03-02-PLAN.md — FEAT-03 one way to spend (the shared check on every direct route, the decision link and spent total, the allowance off at $0, paying once; spike S14), FEAT-05 what the fund enforces against what only the site does with draft wording, FEAT-04 the two paused money cards; spike S13

**Wave 3** *(blocked on Wave 2 completion)*
- [ ] 03-03-PLAN.md — FEAT-06 proposals in the activity feed (visibility, one item per proposal, stream guards, discussion thread; spike S15), then the paper test of six groups with web3-off rows, gaps, owner questions, conflicts and hand-offs, corrections C1-C8

**Wave 4** *(blocked on Wave 3 completion)*
- [ ] 03-04-PLAN.md — hand-offs (V4-NOTES section 5, TODO-MAP, BUILD-GUIDANCE sections 2 and 6, insert-only), final check (`03-checks.sh all`, every quoted ruling compared with the register, every tag with research)

### Phase 4: Community Safe, handover ladder and fee wallet
**Goal**: The decision record designs the Community Safe from site set-up to the end of the handover to the Group Safes, and the fee wallet's refill from it, so no step can lock the fund, no temporary owner remains at the end, and the host is never an owner.
**Depends on**: Phase 2, Phase 3
**Requirements**: CSAFE-01, CSAFE-02, CSAFE-03, CSAFE-04
**Success Criteria** (what must be TRUE):
  1. `CONTEXT.md` designs the Community Safe at set-up (F32): where it lives (the everyone-group's fund, with a separate-owner fallback), its first owners (the organisers' sign-in wallets), its threshold, and creation on practice and on real networks, plus what set-up does on a web3-off site and on a single-house site. ARCH-03's working assumption (address fixed at set-up, created on first use, fee from the community's own fee account) is stated with the result of the technical check, and with what changes if he has the organiser or the host pay.
  2. The handover (COMMUNITY-LADDER-1112) is written step by step with the owner-swap order and threshold at every step so the fund can never lock, ends with "no temporary owner remains" and "the host is never an owner", and records the nested-signature gap in the pinned signature check (`SignatureVerifier.php:262-277` rejects contract signatures and approved hashes) with the chosen fix.
  3. The record makes adding money to the Community Safe easy (he said it should be easy to add funds to the Community Safe) and defines refilling the fee wallet from it by a decision with an amount; proposed NEST-01 and step 28 text is ready for the v4 workstream in `V4-NOTES.md`, with v4 files untouched.
  4. Paper test of all six groups (including a site with a single group and nothing to hand over) with a web3-off row; F32 (11-24), F1, F2, F4 to F7, F13 and X5 are quoted with register row and date, and F32 is never called open.
**Owner gate**: ARCH-03 who pays to create the Community Safe on a real network (spending is his; working assumption C). (Amended 2026-11-24, fifth lead: since the 11-24 sort ARCH-03 is answered by F2 (11-11) and F1 (11-03): the community's own fee wallet pays, through the fee service's route; see the pre-execution note in `04-CONTEXT.md` and phase 9 D-12.) The launch network (F16) is his. F32 itself is ruled.
**Research flags**: Nested contract signatures (spike S4: Group Safe `approveHash` on the Community Safe, `execTransaction` with `v = 1`, the owner-swap ladder); whether our Group Safes carry the fallback handler; relayer behaviour for an intent from a Safe that is not a group's; the top-up look and flow. Pitfalls CS1-CS6.
**Plans**: 4 plans (decision-record and hand-off work only; sequential, they share the record)

Plans:
**Wave 1**
- [ ] 04-01-PLAN.md — check script 04-checks.sh (V1-V13, selftest 20 of 20) and record spine (tracer); set-up and ARCH-03 (sections 2-3); ladder table L1-L7 with in-batch rows

**Wave 2** *(blocked on Wave 1)*
- [ ] 04-02-PLAN.md — ladder prose 4.1, 4.3-4.10 (waiting state, role tokens, nested signatures) and the one-door class (section 5)

**Wave 3** *(blocked on Wave 2)*
- [ ] 04-03-PLAN.md — money in and the fee wallet (6.1-6.4), merged NEST-01 / step 28 text (7), gaps 9.2, sections 10-12

**Wave 4** *(blocked on Wave 3)*
- [ ] 04-04-PLAN.md — V4-NOTES, TODO-MAP, ARCHITECTURE.md §6.2-6.4 notes, 02-CONTEXT note, BUILD-GUIDANCE check, final check 04-RECORD-CHECK.md

### Phase 5: Public consensus record
**Goal**: The decision record designs D18's public record: members sign their responses with their sign-in wallet, one fingerprint per closed decision goes on chain paid by the fee wallet, a private group's decisions stay private while any later change would show, and a web3-off site has its own honest record.
**Depends on**: Phase 3, Phase 4
**Requirements**: REC-01, REC-02, REC-03, REC-04
**Success Criteria** (what must be TRUE):
  1. `CONTEXT.md` specifies what a member signs with the sign-in wallet, how the signature is checked, and what members see, with no wallet jargon (W1, F13).
  2. The record specifies one fingerprint per closed decision paid by the fee wallet, with a paragraph on what it proves and does not prove and its wording; a private decision's fingerprint is not guessable, a later change would show, and lawful edits or erasure are handled.
  3. The record defines what a decision record is on a web3-off site (a site record that is never called on-chain) and reconciles 25.3's overridden lead text (C253 D-05, D-07, D-13) with D4, D6, G3 and D18 in one table.
  4. Paper test of all six groups (with a private-group row) and a web3-off row; D18 (11-24), D4, D6, G1, G3, F1, F13 and W1 are quoted with register row and date, and D18's "one fingerprint per closed decision" is never called open.
  5. Batching is ruled (main register D18 addendum: the count is public on purpose; no batching or delay) and is never asked. ARCH-08 applies (one line for which groups decide only through the site record). His choices go to him as question files: ARCH-10 (does a public decision's page show who confirmed) and ARCH-11 (the wording of the public promise), with counts only and the record's own wording as the positions until he answers. (Corrected 11-24 late by phase 5 discuss.)
**Owner gate**: Signer addresses on public decisions (ARCH-10); the wording of the public promise (ARCH-11, H4); ARCH-08. Batching is ruled (D18 addendum).
**Research flags**: Whether a WaaP typed-data signature is ecrecover-verifiable (spike S1); EAS per candidate network and its cost against plain calldata (spike S5); the anchor adapter; signature format and replay (PR7). STACK and PITFALLS disagree on batching; reported, not resolved. Pitfalls PR1-PR7, M2.
**Plans**: 4 plans (decision-record and hand-off work only; waves 1 → 2 → 3 → 4)

Plans:
**Wave 1**
- [ ] 05-01-PLAN.md — check script 05-checks.sh (V1-V11, selftest) and record skeleton (tracer); signing (REC-01, spike S1); fingerprint, anchor and the proves paragraph (REC-02, spike S5)

**Wave 2** *(blocked on Wave 1)*
- [ ] 05-02-PLAN.md — privacy, corrections, erasure and moves (REC-03); web3-off record and reconciliation (REC-04); owner questions, hand-offs, corrections C1-C14

**Wave 3** *(blocked on Wave 2)*
- [ ] 05-03-PLAN.md — question files ARCH-10 and ARCH-11; V4-NOTES section 6 (five labels), TODO-MAP erasure item, ROADMAP research-flags line, 03-CONTEXT superseded notes

**Wave 4** *(blocked on Wave 3)*
- [ ] 05-04-PLAN.md — BUILD-GUIDANCE §3 consistency bullet (insert-only), cross-file consistency, final check 05-RECORD-CHECK.md

### Phase 6: Funding rounds with real money
**Goal**: The decision record designs a real-money quadratic funding round end to end (where it runs, the matching pool, who gives and who receives, the payout as one money decision with an amount) and names what it waits on (the network, the legal view), so a round can be built once those are answered.
**Depends on**: Phase 3, Phase 4
**Requirements**: ROUND-01, ROUND-02, ROUND-03
**Success Criteria** (what must be TRUE):
  1. `CONTEXT.md` designs a round under ARCH-02's working assumption (our own pages, our own QF maths, the pool in the Community Safe or a group fund, the payout as one money decision with an amount), with what changes if he picks another platform or adds an outside tally.
  2. The record defines who may give and who may receive, the defence against fake accounts and collusion, and the legal and network questions the round depends on (F6, F16), each filed with the owner where it is his. (Amended 2026-11-24, fourth lead: under the owner-question rule of 11-24 the legal view is ARCH-12; the launch network and the pool amount are listed as his in `questions/INDEX.md`, asked when a round is otherwise ready.)
  3. The record separates "a group takes part in a round" from "a community runs a round", with a row for each of the six groups.
  4. Paper test with a web3-off row (no round runs; taking part is a project page only); F28 as amended 11-24 (he said this would be a real-money thing, not practice money), D17 and F5 to F7 are quoted with register row and date, none is called open, and no practice-money round is designed.
**Owner gate**: ARCH-02 where rounds run (real money is his; working assumption A). The launch network (F16), the pool amount and the legal check are his.
**Research flags**: Sponsoring the fee on a member-signed transfer; which stablecoin and gasless-transfer standard exist on the launch network (spike S8); network fit; (withheld from the public copy: legal work). Pitfalls Q1-Q8.
**Plans**: 4 plans (decision-record and hand-off work only; waves 1 → 2 → 3 → 4)

Plans:
**Wave 1**
- [ ] 06-01-PLAN.md — check script 06-checks.sh (V1-V13, selftest; tracer), record skeleton, where a round runs, the pool and the payout as one money decision (ROUND-01)

**Wave 2** *(blocked on Wave 1)*
- [ ] 06-02-PLAN.md — who gives and who receives, defences, the QF rule, taking part versus running a round with the six groups, paper test, corrections C1-C14 (ROUND-02, ROUND-03)

**Wave 3** *(blocked on Wave 2)*
- [ ] 06-03-PLAN.md — ARCH-12 brought in step (edit in place); V4-NOTES and TODO-MAP hand-off labels

**Wave 4** *(blocked on Wave 3)*
- [ ] 06-04-PLAN.md — BUILD-GUIDANCE §2 consistency (insert-only), cross-file consistency, final check 06-RECORD-CHECK.md


### Phase 7: Directory and organisation record
**Goal**: The decision record decides the directory entry's form, its states, claims and credits, and how an entry links to a Group or to another LocalNodes site, keeping N1 to N4 exactly as ruled.
**Depends on**: Phase 1
**Requirements**: DIR-01, DIR-02, DIR-03
**Success Criteria** (what must be TRUE):
  1. `CONTEXT.md` decides the entry's form under ARCH-01's working assumption (its own record, optionally linked to a Group or to the organisation's own site), with what changes if he makes entries Groups, and keeps N1 to N4 as ruled.
  2. The entry states (listed, claimed, has a site, any hidden draft) are designed and put to the owner; claims by link back or domain email, "their team" and never a person, and crediting sources (the MIT credit, his) are specified.
  3. The record defines how an entry links to a Group or to another LocalNodes site and what the entry shows when the linked group is private (G1).
  4. Paper test: each of the six groups has an entry row (listed or not, claimed how, linked to what) and a web3-off row; N1 to N4 (11-24), G6 and G1 are quoted with register row and date, G13's ruled part ("an organisation is not a kind of topic", 11-23) is quoted as ruled, and own record versus a Group is carried as his question ARCH-01, not as a lane ruling. (Amended 2026-11-24, fourth lead: under the owner-question rule of 11-24 (`questions/INDEX.md`), ARCH-01 is closed as a working assumption C and the entry states are a working assumption; both stay his to change, G13 stays "his choice", and garden first is his, already in front of him in the Regen Garden mockup with the data-protection read attached. No new question file.)
**Owner gate**: ARCH-01 organisation record (G13; working assumption C). The entry states, garden first, the garden's name and the MIT credit (choice 6) are on his list.
**Research flags**: None beyond the owner's list. Pitfalls DR1-DR4 (claim proof on shared hosts, listing people who did not ask, licence credit, two sources of truth), M1.
**Plans**: 4 plans (decision-record and hand-off work only; waves 1 → 2 → 3 → 4)

Plans:
**Wave 1**
- [ ] 07-01-PLAN.md — check script 07-checks.sh (V1-V13, selftest 37; tracer) and record skeleton (DIR-01, DIR-03)

**Wave 2** *(blocked on Wave 1)*
- [ ] 07-02-PLAN.md — entry form and link; states and claims (CL-1..CL-9); credits (D-10 as amended); data-protection questions LQ-1..LQ-9 (DIR-01, DIR-02)

**Wave 3** *(blocked on Wave 2)*
- [ ] 07-03-PLAN.md — the not-public rule and places list; web3-off; paper test; owner sort (no question file); hand-off text; corrections C1-C21

**Wave 4** *(blocked on Wave 3)*
- [ ] 07-04-PLAN.md — lane notes DIR-V4-DAO, DIR-TODO-MAP, DIR-MA-LINE, DIR-03-NOTE, DIR-G6-PHASE8; final check 07-RECORD-CHECK.md


### Phase 8: Sharing public pages between sites
**Goal**: The decision record designs how a site publishes its public pages and how a hub reads and cites them, with nothing private ever leaving a site and deletions propagating, aligned with v4 FED-01 and FED-03, and lists his riffs on hubs without ruling them.
**Depends on**: Phase 1, Phase 7
**Requirements**: FED-A1, FED-A2, FED-A3
**Success Criteria** (what must be TRUE):
  1. `CONTEXT.md` designs publishing and hub reading under ARCH-04's working assumption (both routes into one hub, the public feed and hub pull first), with what changes if he picks a single route; nothing private ever leaves a site, and a page deleted or made private after a hub copied it is removed from the hub.
  2. The record designs citing another site's page in a hub answer (new work on either route) and states its alignment with v4 FED-01 and FED-03, with any proposed change written to `V4-NOTES.md`.
  3. Hub ownership, hub-to-hub reading, hubs offering hosting and AT Protocol events are listed as his riffs (he said he was only brainstorming and using the lead as a sounding board) with the lane's view and what each would need, and none is turned into a rule.
  4. Paper test of all six groups (which pages of a private group a hub may read: none) with a web3-off row; G6, G1 and G3 are quoted with register row and date and none is called open.
**Owner gate**: ARCH-04 how a hub reads other sites (working assumption C). AT Protocol and hub ownership are riffs, not gates. (Amended 2026-11-24, fourth lead: ARCH-04 is closed as a working assumption **A** (public feed and hub pull first; a shared index for hosted sites, B, comes back to him as a new question before it is built), so criterion 1's "both routes" reads "route A, with what B would add". AT Protocol is separately his (`owner-rulings-1124.md:31`), not under the brainstorming remark; nothing waits on it. No new question file.)
**Research flags**: Qdrant and `ai_search` behaviour for remote entities (spike S7: effort for a foreign-result patch); the route A local-entity check; re-embedding cost and model mismatch; embedding exposure on route B. Pitfalls FD1-FD6, M3.
**Plans**: 4 plans (decision-record and hand-off work only; waves 1 → 2 → 3 → 4)

Plans:
**Wave 1**
- [ ] 08-01-PLAN.md — check script 08-checks.sh (V1-V13, selftest 53; tracer) and record skeleton

**Wave 2** *(blocked on Wave 1)*
- [ ] 08-02-PLAN.md — route A and route B; what is public and the list row; pull and deletion sequence; embedding cost (FED-A1)

**Wave 3** *(blocked on Wave 2)*
- [ ] 08-03-PLAN.md — how a hub holds and cites a page; v4 alignment; riffs, AT Protocol and G6; paper test; owner sort (no question file); corrections C1-C14 (FED-A2, FED-A3)

**Wave 4** *(blocked on Wave 3)*
- [ ] 08-04-PLAN.md — V4-NOTES and TODO-MAP notes (insert-only); final check 08-RECORD-CHECK.md


### Phase 9: End-state paper test and hand-off
**Goal**: The whole model is walked through for every kind of group with every gap recorded, and the build lanes and the chief receive the numbered decisions each must follow, the build order and the cross-cutting risks.
**Depends on**: Phase 1, Phase 2, Phase 3, Phase 4, Phase 5, Phase 6, Phase 7, Phase 8
**Requirements**: TEST-01, TEST-02, TEST-03
**Success Criteria** (what must be TRUE):
  1. One walk-through covers kinds, roles, features, spending, the Community Safe, the record, rounds, the directory and sharing for each of the six groups plus a gathering, a tool library and an anonymous fellowship as stress cases, each with a web3-off row, and every gap is recorded with the phase or lane that owns it.
  2. Hand-off notes for the funds/voting, platform/privacy, sign-up and demo lanes list the numbered decisions each must follow and the build order, web3-off work first where possible.
  3. The cross-cutting risks are handed to the chief: Drupal 10 end of life (2026-12-09) under Open Social 14; EAS availability per candidate network; the network choice (F16) that rounds and real money depend on.
  4. Every owner ruling used in phases 1 to 8 is checked line by line against the register, quoted with row and date and none called open; each ARCH-01 to ARCH-06 answer received since is applied, and each still unanswered is listed with its working assumption and the phase records that change if he answers otherwise. (Amended 2026-11-24, fifth lead: checked by register row id, not line number; the list covers ARCH-01 to ARCH-13 as sorted in `questions/INDEX.md` on 11-24, plus INDEX's "also his" lines: garden first, the launch network, the pool size.)
**Owner gate**: None. He receives the hand-off in the report.
**Research flags**: The stress cases (anonymous fellowship, tool library, gathering); web3-off treated as an afterthought (Z1); chain words in member text (Z2; the W1 versus F14 conflict stays unpicked).
**Plans**: 4 plans (decision-record and hand-off work only; executes after phases 1-8; waves 1 → 2 → 3 → 4)

Plans:
**Wave 1**
- [ ] 09-01-PLAN.md — check script 09-checks.sh (V1-V13, selftest 47 planned; tracer) and record skeleton with the draft grid, Register quotes and gaps 1-26

**Wave 2** *(blocked on Wave 1)*
- [ ] 09-02-PLAN.md — grid ids re-checked against the eight executed records; gaps #27 onward; where private starts; the three stress walks; conflicts X1-X7 and corrections E1, E2 (TEST-01)

**Wave 3** *(blocked on Wave 2)*
- [ ] 09-03-PLAN.md — rulings check by row id; ARCH-01 to ARCH-13 against INDEX; the four lane hand-offs with build order; TEST-03 risks; list for the chief (TEST-02, TEST-03)

**Wave 4** *(blocked on Wave 3)*
- [ ] 09-04-PLAN.md — insert-only stale-text notes in six lane files; eight earlier checks re-run; final check 09-RECORD-CHECK.md

## Progress

**Execution Order:**
Phases run in numeric order: 1 → 2 → 3 → 4 → 5 → 6 → 7 → 8 → 9. Phases 5 and 6 can run in parallel after 4. Phase 7 needs only phase 1 and may start early if capacity allows; it sits after 6 to keep the owner's questions batched and short (H36). The web3-off parts (phase 1, the roles of phase 2, the features and decisions of phase 3, phase 7, the feed of phase 8) can be built by later lanes before any web3 work.

| Phase | Plans Complete | Status | Completed |
|-------|----------------|--------|-----------|
| 1. Kinds, templates and the group record | 0/3 | Planned | - |
| 2. Roles, role tokens and source of truth | 0/3 | Planned | - |
| 3. Features, decisions without a fund, one way to spend | 0/4 | Planned | - |
| 4. Community Safe, handover ladder and fee wallet | 0/4 | Planned (pre-execution correction, phase 9 D-12) | - |
| 5. Public consensus record | 0/4 | Planned | - |
| 6. Funding rounds with real money | 0/4 | Planned | - |
| 7. Directory and organisation record | 0/4 | Planned | - |
| 8. Sharing public pages between sites | 0/4 | Planned | - |
| 9. End-state paper test and hand-off | 0/4 | Planned | - |

---
*Roadmap created: 2026-11-24 for milestone A1.0 (architecture workstream). Sources: `REQUIREMENTS.md`, `research/SUMMARY.md` ("Implications for Roadmap"), `MILESTONE-ASSUMPTIONS.md` (section 1 rulings, section 4a working assumptions).*
