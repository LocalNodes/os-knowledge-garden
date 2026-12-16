# Requirements: A1.0 Architecture for every kind of group

**Defined:** 2026-11-24
**Workstream:** `architecture` (discuss and research only; no product code)
**Core value (project):** each group feels like it has its own assistant and shares memory, money and say. **This milestone's value:** later build lanes start from numbered, quoted decisions for every kind of group, not from guesses shaped to the first pilot.

Every requirement below is met by a **decision record**: a phase `CONTEXT.md` (discuss in assumptions mode, numbered decisions, each owner ruling quoted with its register row) plus a phase `RESEARCH.md`, and a paper test against the six test groups: **co-op house, market vendor, maker space (studio), meetup chapter, online guild, giving project**. "Owner question" means a file in `~/Code/localnodes/lead-handoff/questions/`; the record states the lane's working assumption until he answers. Locked rulings: `MILESTONE-ASSUMPTIONS.md` section 1.

## Milestone A1.0 requirements

### Group kinds and templates (KIND)

- [ ] **KIND-01**: The record decides how a kind of group is modelled (one group type with a per-group set-up record, a type per kind, or the hybrid), with the costs counted from code (`flexible_group` sites, the private-group guard, Open Social patch points) and owner question ARCH-05 answered or its working assumption stated.
- [ ] **KIND-02**: The record defines what a group template carries (kind, roles shown, features switched on, default rules per D3/D6, wording, starting audience per G3) and what a community template carries (default groups and their templates, a few site defaults), and how both stay editable with an advanced path (U8).
- [ ] **KIND-03**: The record defines the label-to-shape mapping ("what people call themselves" mapped onto a few shapes) so any group an organiser describes gets a shape and helper questions, never a refusal (G8), covering every kind he named (TA:145, E2, W19 as a stress case).
- [ ] **KIND-04**: The record states where nesting would attach later (G7 parked: no design beyond the attachment point) and how a group changes kind or moves site (X5).
- [ ] **KIND-05**: Per-kind wording ("This house only" versus "This group only") is settled by a mockup put to the owner (look and flow, H6/H13), with the lane's recommendation.

### Roles (ROLE)

- [ ] **ROLE-01**: The record names the source of truth for each role relation (Group roles, site roles, on-chain role tokens, fund approvers) and the direction of every mapping, including connected outside DAOs.
- [ ] **ROLE-02**: The record defines how each kind's template brings a role structure that fits it (a role catalogue and per-kind subsets; a per-kind role-token tree with the member-and-proposer tree as default, not limit), tested against the six groups.
- [ ] **ROLE-03**: The record states what holds on a site with web3 off (no role tokens; every role still works) and keeps site roles from reading private groups (G1).
- [ ] **ROLE-04**: The record covers the role lifecycle: joining, leaving, removal, lost wallet, and drift between site and chain, with who pays each on-chain change (F1, F2).

### Per-group features and spending (FEAT)

- [ ] **FEAT-01**: A feature matrix for the six groups (library, events, decisions, fund, payment votes, small-payment allowance, shop, bounty board, funding rounds, directory entry, shared public pages) with which features are default, switchable or later, and what switching off does to existing content (hidden, never deleted).
- [ ] **FEAT-02**: Decisions work for a group with no fund and on a site with web3 off (today voting needs a fund), with the fallback for groups that want majority votes.
- [ ] **FEAT-03**: The record designs the one way to spend the owner ruled on 11-24 (ARCH-06 closed): one payment door, the vote machinery carrying out a passed vote, every payment linked to an agreed decision with an amount (F9, D17), the small-payment allowance **off by default, $0** and turned on only by a group decision (F24 as amended 11-20), and how a linked decision cannot pay twice.
- [ ] **FEAT-04**: The two paused money cards are dispositioned: voted-fund-refusal's default changed to allowance off; approver-asset-choice placed under the spend design; with what each needs before it resumes.
- [ ] **FEAT-05**: The record states plainly which money rules are enforced by the site only and which by the fund itself, and the wording rule that follows (F20, W1).
- [ ] **FEAT-06**: The record designs D19 (11-24; he said all proposals should show up in the activity feed, for transparency): one feed item per proposal (payment, decision, rule change), seen by whoever the proposal's own visibility allows (public, community or group, limited to what its group allows, the group's usual default; owner ruling 11-24 late), with a discussion thread whose comments never count toward the outcome, the guards that keep a private group's proposals out of the site-wide stream, search, the assistant and the directory (G1), and the web3-off case (decision proposals only).

### Community Safe and handover (CSAFE)

- [ ] **CSAFE-01**: The record designs the Community Safe at site set-up (F32): where it lives, its first owners (the organisers' sign-in wallets), its threshold, and how it is created on practice and on real networks, with owner question ARCH-03 (who pays creation) answered or assumed.
- [ ] **CSAFE-02**: The record designs the handover to Group Safes step by step (COMMUNITY-LADDER-1112), including owner-swap order so the fund can never lock, the end state "no temporary owner remains" and "the host is never an owner", and the nested-signature gap in the pinned signature check.
- [ ] **CSAFE-03**: The record makes adding money to the Community Safe easy (he said it should be easy to add funds to the Community Safe) and defines refilling the fee wallet from it by a decision.
- [ ] **CSAFE-04**: Proposed NEST-01 / step 28 text is ready for the v4 workstream (`V4-NOTES.md`).

### Public consensus record (REC)

- [ ] **REC-01**: The record designs member-signed responses with the sign-in wallet (D18), what is signed, how it is checked, and what members see (no wallet jargon, W1/F13).
- [ ] **REC-02**: The record designs one fingerprint per closed decision on chain paid by the fee wallet, what it proves and does not prove, and its wording.
- [ ] **REC-03**: The record keeps private groups private (only the fingerprint is public, not guessable) while any later change would show, and handles lawful edits or erasure.
- [ ] **REC-04**: The record states what a decision record is on a site with web3 off and reconciles 25.3's overridden lead text (C253 D-05, D-07, D-13) with D4, D6, G3 and D18.

### Funding rounds (ROUND)

- [ ] **ROUND-01**: The record designs a real-money funding round (F28): where it runs (owner question ARCH-02), the matching pool (Community Safe or a group fund), the payout as one money decision with an amount.
- [ ] **ROUND-02**: The record defines who may give and who may receive, the defence against fake accounts, and the legal and network questions it depends on (F6, F16), sent to the owner where they are his.
- [ ] **ROUND-03**: The record separates "a group takes part in a round" from "a community runs a round", for the six groups.

### Directory (DIR)

- [ ] **DIR-01**: The record decides the directory entry's form (owner question ARCH-01, G13) and keeps N1 to N4 as ruled.
- [ ] **DIR-02**: The record designs entry states (listed, claimed, has a site, any hidden draft) for the owner's decision, claims by link back or domain email, "their team", and crediting sources (MIT credit, his).
- [ ] **DIR-03**: The record defines how a directory entry links to a Group or to another LocalNodes site, and what shows when the linked group is private.

### Sharing public pages (FED)

- [ ] **FED-A1**: The record designs how a site publishes its public pages and how a hub reads them (owner question ARCH-04), with nothing private ever leaving a site and deletions propagating.
- [ ] **FED-A2**: The record designs citing another site's page in a hub answer (new work on either route) and aligns with v4 FED-01 and FED-03.
- [ ] **FED-A3**: The record lists hub ownership, hub-to-hub reading, hubs offering hosting and AT Protocol events as his riffs, with the lane's view and what each would need, without ruling them.

### End-state paper test (TEST)

- [ ] **TEST-01**: The whole model (kinds, roles, features, spending, Community Safe, record, rounds, directory, sharing) is walked through for each of the six groups, plus a gathering, a tool library and an anonymous fellowship as stress cases, with every gap recorded.
- [ ] **TEST-02**: Hand-off notes for the build lanes (funds/voting, platform/privacy, sign-up, demos) list the numbered decisions each must follow and the build order (web3-off work first where possible).
- [ ] **TEST-03**: Cross-cutting risks found in research are handed to the chief: Drupal 10 end of life (2026-12-09) under Open Social 14; EAS availability per candidate network; the network choice (F16) that rounds and real money depend on.

## Future requirements (not this milestone)

- **Nesting design** (G7 parked): subgroups and how a subgroup tree and a role-token tree stay aligned.
- **Reputation-weighted votes** beyond storing the strategy as data (D15).
- **Pricing for many-group sites** (U3, his).
- **On-chain enforcement build** (SignerGuard or allowance module): designed here only as the end state; built by the funds lane.

## Out of scope

| Item | Reason |
|------|--------|
| Product code, plans for building, execution | Lane is discuss and research only (brief). |
| Editing v4 files, the rulings register, PROJECT.md, todos | Shared files; the chief owns them. Proposals go in `V4-NOTES.md` and `TODO-MAP.md`. |
| Choosing the launch network | His (F16, F17); recorded as a dependency. |
| Any public promise, sign-up opening or real-money step | His (H4). |
| Turning his riffs (hubs, hub hosting) into rules | Brief; `R1124/owner-rulings-1124.md` (he said he was only brainstorming). |

## Traceability

Filled by the roadmap (`ROADMAP.md`, 2026-11-24). Each requirement is met by its phase's decision record (`CONTEXT.md` plus `RESEARCH.md`), not by code.

| Requirement | Phase | Status |
|-------------|-------|--------|
| KIND-01 | Phase 1 | Pending |
| KIND-02 | Phase 1 | Pending |
| KIND-03 | Phase 1 | Pending |
| KIND-04 | Phase 1 | Pending |
| KIND-05 | Phase 1 | Pending |
| ROLE-01 | Phase 2 | Pending |
| ROLE-02 | Phase 2 | Pending |
| ROLE-03 | Phase 2 | Pending |
| ROLE-04 | Phase 2 | Pending |
| FEAT-01 | Phase 3 | Pending |
| FEAT-02 | Phase 3 | Pending |
| FEAT-03 | Phase 3 | Pending |
| FEAT-04 | Phase 3 | Pending |
| FEAT-05 | Phase 3 | Pending |
| FEAT-06 | Phase 3 | Pending |
| CSAFE-01 | Phase 4 | Pending |
| CSAFE-02 | Phase 4 | Pending |
| CSAFE-03 | Phase 4 | Pending |
| CSAFE-04 | Phase 4 | Pending |
| REC-01 | Phase 5 | Pending |
| REC-02 | Phase 5 | Pending |
| REC-03 | Phase 5 | Pending |
| REC-04 | Phase 5 | Pending |
| ROUND-01 | Phase 6 | Pending |
| ROUND-02 | Phase 6 | Pending |
| ROUND-03 | Phase 6 | Pending |
| DIR-01 | Phase 7 | Pending |
| DIR-02 | Phase 7 | Pending |
| DIR-03 | Phase 7 | Pending |
| FED-A1 | Phase 8 | Pending |
| FED-A2 | Phase 8 | Pending |
| FED-A3 | Phase 8 | Pending |
| TEST-01 | Phase 9 | Pending |
| TEST-02 | Phase 9 | Pending |
| TEST-03 | Phase 9 | Pending |

**Coverage:** 35 requirements (FEAT-06 added 11-24 late on the chief's ruling); mapped: 35/35 (each to exactly one phase); unmapped: 0.

---
*Requirements defined: 2026-11-24 by the architecture lane lead*
