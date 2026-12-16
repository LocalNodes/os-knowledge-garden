# Architecture milestone: what is already ruled, the lane's assumptions, and the lane's decisions

Written 2026-11-24 by the architecture lane lead (Orca worker, branch `architecture`, cut from hub main `52ea0d90`; hub main checked still at `52ea0d90` the same day). Discuss and research only; no product code.

Sources: `.planning/RULINGS-REGISTER.md` (read in full, rows quoted by id), the laptop memory notes in `~/Code/localnodes/lead-handoff/laptop-memory-1124/`, `.planning/research/regen-1124/`, `.planning/research/gsd-orca-1124/REPORT.md`, and a read-only sweep by a `gsd-assumptions-analyzer` subagent the same day (25.3 TOM-ANSWERS in full, directory skeleton, QF options, 24 pending todos, MEETUP-DEFAULTS, 25 and 25.3 CONTEXT, code on hub main and the pinned contrib releases). Short names: `TA` = `.planning/workstreams/v4/phases/25.3-group-templates/25.3-TOM-ANSWERS-1112.md`; `C253` = the 25.3 `CONTEXT.md`; `C25` = `.planning/workstreams/v4/phases/25-group-governance-snapshot-zodiac-hats/25-CONTEXT.md`; `LH/` = `~/Code/localnodes/lead-handoff/`; `LHM/` = `LH/laptop-memory-1124/`; `R1124/` = `.planning/research/regen-1124/`; `td/` = `.planning/todos/pending/`.

---

## 1. Already ruled: quoted, never to be called open (H30)

The owner's words (paraphrased), with register row and date. Everything here binds every phase of this milestone.

### Shape of a site and of groups
- **G6 (11-12):** one site is one organisation or one network of like groups; a single house is a valid site; the town-wide layer is a later directory of sites. He agreed with the rest of the reasoning, and liked that groups can nest inside groups at every level. His example (TA:135), as a question: whether BLDG 61 and STUDIO 24 would be two groups in a Boulder makerspace community, as decided before, like with like groups.
- **G7 (11-12):** don't say "groups can't nest"; nested groups stay parked. He said that was not entirely true and that we need to zoom out for that one. On a woodshop as its own group (TA:157): he felt it could be a subgroup if it called for it.
- **G8 (11-12):** he said not to rule things out: offer shapes and helper questions, never exclusions.
- **G1 (11-12):** narrow the roles so the site does not have to say who else can read; members should feel free to talk without feeling that someone can snoop.
- **G3 (11-12):** every member reads; only the roster responds; each decision, document and topic has its own audience, starting group-only. he asked whether visibility can be set when the decision, document or any topic is created.
- **G13 (11-23):** an organisation is not a kind of topic. He asked why organization profile is a topic type, and said it seems it should be its own entity type, if not just a Group. Own record versus a Group is **his, open**.
- **U8 (11-12):** sane, editable template defaults on one gentle screen, with an advanced path. He said that applies to everything in general, not just this question.
- **U2 (11-11):** the unit is the community (one site), never "per group".
- **U11 (11-08):** community recipes and setup wizards live inside the site after it is live, not in sign-up.
- **W8 (11-05), W12 (11-12):** communities are any shared purpose; fraternity and sorority houses are not a segment (he said to get rid of that for now).
- **E2 (11-12):** a community-run gathering is a community kind. He agreed enthusiastically, saying conferences seem like a natural fit.
- He liked further kinds (TA:145, not in the register): tenant unions, community gardens, clubs and leagues, arts collectives, PTAs, congregations, tool libraries, food co-ops, mutual aid: he said these are good.

### Decisions
- **D1 (11-11):** a consensus decision records only; money moves by a separate step; he said never the same rule for any size of payment.
- **D3 (11-12):** who must respond and for how long come from the group's own rules (template defaults, editable; separate everyday, money and rule-change rules as the power-user path); changing the rules is itself a decision. He remarked that if it is a decision about changing a protocol, there should probably be a protocol for that as well.
- **D4, D5, D6, D7 (11-11/12):** a block needs a written reason; responses can change while open, early close only when all agree; house default two-thirds respond, someone agrees, nobody blocks; advanced settings are quorum and threshold.
- **D15 (11-08):** voting strategy stored as data so weight can later reflect contribution; reputation decays.
- **D16 (11-06):** explore codifying written rules and hierarchies: he wondered how we can help codify things such as written rules and community/group hierarchies (open, exploration).
- **D17 (11-20):** every money decision states an amount. He sees an open-ended spending permission as risky.
- **D18 (11-24):** a consensus decision becomes a public record: members sign their responses with their sign-in wallet; one fingerprint per closed decision goes on chain, paid by the community's fee wallet; a private group's decisions stay private, but a later change would show. He thought that what was meant by Public Record was an on-chain, transparent, reviewable record.

- **D19 (11-24, late):** every proposal shows in the activity feed. He said all proposals should show up in the activity feed, for transparency. Lead's reading on the register: shown to people who can see the group, so a private group's proposals stay inside it; a discussion thread on a proposal (v4 phase 43, lane p43-proposals-feed).
- **Proposal and decision visibility (11-24, late; relayed by the chief msg_2933715bbadb; on main the D19 row now carries his words and records the rule as "Lead's decision on that"):** a proposal (payment or decision) carries the same visibility choice as other group content (public, community or group), limited to what its group allows, with the group's usual default; no special rule for signed-out visitors. Replaces 25.3 D-13 (members-only). He asked whether each piece of content in an Open Social group does not already have a visibility field with the options public, community or group, and whether there is a reason to lock the visibility config so users cannot choose. Applied in BUILD-GUIDANCE §3, §6, §7, FEAT-06 and phase 1 D-12. p253 already follows it (25.3 R-03 on branch `p253-templates`).
- **D18 correction (11-24):** the 25.3 consensus decisions screen is planned, not built, so D18 is built in from the start (lanes p253-templates and p40-consensus-record), not added afterwards.

### Money
- **ARCH-06 closed (11-24, late, relayed by the chief msg_1df07c5f9466; F9, F24, D17, F21 note):** a passed vote is carried out by the vote machinery, not the signers; one "propose a payment" door; before voting is on, approvers pay and each payment links to a decision; once voting is on, direct payments are refused unless the group turned on the small-payments allowance (off by default). What he said (F21, 11-24), as a question: he thought one replaced the other, where Snapshot or Reality.eth or Zodiac or something similar became the executor of votes, rather than the N-of-M multisig signers; he asked whether that is right. Ruled, not an assumption; the question file is in `questions/closed/`.
- **W21 (11-24):** marketing copy is not checked against edge cases; **F20 narrowed** to literal guarantees (he said it feels very pedantic).
- **F1, F2 (11-03, 11-11):** members never pay network fees; he said the community should fund it, because the host cannot afford to sponsor communities.
- **F6, F7, F4 (11-11; F5 is withheld from the public copy):** real-money networks are bounded by what Safe supports and, more limiting, what the sign-in wallet (WaaP) supports; the organizer or the community fund pays to create a fund, and both ways should be offered; practice first, then real.
- **F8 (11-12):** approvers are whoever the group makes signers, starting with the organizer alone; he asked why it is presented as a static number.
- **F9 (11-12):** he said treasury signers should not be able to move money without a prior decision, and asked whether that is right.
- **F12 (11-20):** practice money is shown in dollars, practice USDC underneath.
- **F13 (11-07):** no member screen shows a wallet, seed phrase, gas, network or token name; amounts in dollars; the host never holds money.
- **F24 (11-20), amended the same day:** hybrid payments, and **"the small-payment allowance is OFF by default"**: a group rule, not a site setting; default limit $0, so every payment needs an agreed decision; while off, the fund and payment form show no small-payment parts; turning it on or changing the limit is itself a group decision; a template may ship with it on; 50/200/30 become the suggested values when a group turns it on. He wondered whether cookie jar features should be enabled via configuration and off by default to keep things simple; to the recommendation, he agreed.
- **F27 (11-08):** groups may cover or contribute to their own network fees (idea, D-38).
- **F28 (11-08, amended 11-24):** a community or group can run a quadratic funding round; he said this would be a real-money thing, not practice money. Rounds on our own pages are the lead's recommendation, **not ruled**.
- **F29, F30 (11-06, 11-12):** Open Collective-style funnel; a reserve beside the spending fund (open, explorations).
- **F32 (11-24):** a Community Safe is created at site set-up, organisers as first owners, handed over to the groups later. He agreed. Lead-in: he said he thinks a site Community Safe is probably a dependency, and asked whether it is; he also said it should be easy to add funds to the Community Safe. The register adds: "No temporary owner remains" must still hold at the end of the handover.
- **X5 (11-12):** a group that leaves keeps its fund and should be able to move: he expressed enthusiastic support for panarchy.
- **S9 (11-20):** on a site with funds and decisions on, the sign-in service is the only member sign-in, so every member has a wallet from the first session.

### Directory and network
- **N1 to N4 (11-24):** own entry rule; funder is a filter with a "fund" kind only for a named pot someone else runs; claims proven by a link back or a domain email, "their team", never a person; authors and hosts credited exactly as printed.
- Still his, per the register (line 296): the entry states; garden first or demo network site first; the garden's name; how a hub reads other sites. Also his (sweep, `R1124/directory-skeleton.md:422`): how the upstream MIT files are credited (choice 6).
- Hubs, hub owners, hub-to-hub search, hubs offering hosting: he said he was only brainstorming and using the lead as a sounding board (`R1124/owner-rulings-1124.md`). **Riffs, not rules.**

### Process
- **H4, H6 (11-13, 11-20):** his loop is look and flow plus spending, real money, stable releases, new public projects, opening sign-ups, the wording of public promises, legal, credentials; leads decide everything else, record it with a reason, report it.
- **H30 (11-20), H34 (11-23), H36 (11-24):** search before asking; GSD in full; questions to him as files that become short videos.
- **W1 (11-20):** no chain names or wallet jargon in anything a visitor reads. **Conflict with F14 stays unpicked here.**

### His architecture direction (11-21 to 11-23), stated by him, not yet ruled
From `LHM/architecture-for-all-group-kinds.md`: he said to consider all possible group types as we build this, and to look down the road at what this looks like fully implemented rather than building stepping stones; he asked whether different group types will definitely have different roles; he called a fixed member-plus-proposer hat tree somewhat opinionated (his example: RaidGuild's 98-hat tree); a fund tab everywhere is fine (he called it core-ish), a Shop tab on every group is not; on two ways to spend, he asked whether one is not just a better version of the other. The note records group kinds, roles mapping, per-group features and one way to spend as **his to rule**. This lane treats them that way: designed and recommended here, ruled by him.

---

## 2. Lane rules that override older lead text

The sweep found lead or orchestrator text in v4 phase files that the owner later overrode. Phases in this milestone follow the owner:
- C253 D-05 ("everyone responding is suggested, or the house sets a minimum N") is superseded by **D6**.
- C253 D-07 ("A block stops agreement even without an explanation") is contradicted by **D4**.
- C253 D-13 (consensus records members-only, "no outside-publication path, including opt-in") is contradicted by **G3** and **D18**.
- C25 D-06 / D-31 ("Nothing is preselected") runs against **U8**.
- Register status lines G6 and DC3 say market, single house and neighbourhood are on branch `recipes-merge`; they are on main since `f6b98000` (2026-11-20). The four community templates on main are `localnodes_platform.community_template.{housing_coop,market,neighbourhood_association,single_house}.yml`. Reported to the chief for the register; not edited here.

---

## 3. Assumptions, each with evidence and what goes wrong if it is wrong

Confidence: High = verified in code or quoted ruling; Medium = inferred from several sources; Low = the lane's working guess.

| # | Assumption | Evidence | Confidence | If wrong |
|---|---|---|---|---|
| A1 | Every group today is Open Social's one `flexible_group` type; only one literal comparison against it exists in our code. | `GuideController.php:171` is the only comparison; `OrganizerCommands.php:293,314,412,423,739,743` create every starting group as `flexible_group`; `social_group_treasury.install:48` switches the fund relation on for `flexible_group` only (sweep, verified on main and pinned alpha8). | High (as stated); **corrected by research** | **Correction (research/PITFALLS.md K1, ARCHITECTURE.md §3):** "one literal comparison" understates it: 273 `flexible_group` hits in 65 custom files (field names, role ids, permissions, the fund relation), and the private-group guard (`localnodes_platform.module:191-194`, `PrivateHouseQuerySubscriber.php:62-78`) recognises only `closed_group`, `secret_group` or the flexible group's visibility field, so a new type would escape it. |
| A2 | Open Social 13.1.0 supports extra group types through `hook_social_group_types_alter` and `hook_social_group_settings_alter`; no module of ours implements them. | `social_group.api.php:26,378` in the installed 13.1.0; flexible_group adds itself at `social_group_flexible_group.module:48`; git grep on main exits 1 (sweep). | High; **corrected by research** | **Correction (ARCHITECTURE.md §3):** the hooks exist but 18 hard-coded `flexible_group` sites in 12 Open Social files do not respond to them, so a type per kind still needs patches; a group's type can never change after creation. |
| A3 | Voting needs a fund today: no fund, no vote. | `safe_governance_group.info.yml` depends on `group_treasury`; `VotingSetupForm.php:237-248` says "Set up the group fund first…"; `MembershipQueue.php:391-403` (sweep). | High | A meetup or guild with votes and no money would already work; phase 3's feature matrix would be different. |
| A4 | Consensus decisions without a fund are designed (C253:13) but not built; `localnodes_consensus` is absent from main. | Register G3 status; sweep (git grep). | High | Phase 5 (public record) would have code to read instead of a design to extend. |
| A5 | Joining a group queues a member hat; the hat is minted only after the group's voting is ready and the Safe owners sign a batch. | `safe_governance_group.module:87-124,139`; `MembershipQueue.php:89-127,289-298,30-33` (sweep). | High | Role-token design in phase 2 would rest on a wrong lifecycle. |
| A6 | Subgroup (ggroup) is not installed anywhere on any hub branch. | composer.json/lock on all 186 hub branches (sweep). | High | Nesting would already be in reach; G7's parking would need revisiting sooner. |
| A7 | A community template is a thin recipe naming the default groups, their group template and a few site defaults. | Proposed at TA:87; `td/2026-11-12-umbrella-community-and-market.md:22` says "not ruled by him"; his agreement (TA:105) is not recorded as covering it. | Medium | If he wants community templates to carry more (rules, funds, roles), phase 1's split between community and group templates moves. |
| A8 | Roles should follow the group's own roles: Hats mirror Group roles (and site roles where they matter), not the other way round, and each kind's template brings a hat structure that fits it. | His wish, `LHM/architecture-for-all-group-kinds.md` ("he wants Hats roles to match site/Group roles"); C25 D-13 keeps the tree minimal (lead, 11-06); C25 D-34 managers get the proposer hat automatically. | Medium | If the chain is the source of truth instead, group roles must be read from chain, and a site without web3 has a different role model from one with it. |
| A9 | A site with web3 off must keep working for every kind of group: decisions, library, events, roles without tokens. | `CLAUDE.md` (web3 opt-in, `WEB3_ENABLED` default off); C253:13 (templates work without a fund). | High | Designs that assume a wallet would break sites with funds off; S9's password sign-in for those sites would be contradicted. |
| A10 | Two ways to pay exist today: the approver path (fund signers approve, `group_treasury` propose form) and the voted path (`safe_governance` payment vote, carried out through the fund's vote module). Neither links a payment to a consensus decision yet. | F9 status ("the approver form saves no decision reference"); `LH/VOTE-BYPASS-1120.md`; voted-fund-refusal RESEARCH table. | High | "One way to spend" could be simpler or harder than phase 3 assumes. |
| A11 | Signers can still pay around a vote on chain until an on-chain guard exists (SignerGuard or allowance), so site-level refusal is not the end state. | F20, F24 ("on-chain enforcement … is the launch gate"), F31. | High | A design that calls site refusal "enforced" would make a false public claim (W4, F20). |
| A12 | The Community Safe at set-up (F32) is created on the same network as the group funds and is owned at first by the organisers' sign-in wallets; the end state is the Group Safes as owners with no temporary owner and the host never an owner. | F32; NEST-01 (`.planning/workstreams/v4/REQUIREMENTS.md:99`); COMMUNITY-LADDER-1112 steps 1 to 5. | Medium | If organiser wallets cannot be Safe owners on the chosen network, or if handover needs a contract we have not reviewed, the ladder's last step stalls. |
| A13 | Who pays to create the Community Safe on a real network is not ruled. F7 covers funds (organiser or community fund); for the first community-level Safe there is no community fund yet; `td/2026-11-11-practice-round-then-real-fund.md:27,33` leaves "the host paying the one-time creation of a community's first real fund" as his yes or no. | Those lines; F2; his 11-24 remark that he might have some funds to sponsor gas and AI for the first few pilot communities, but that the process cannot depend on him (`R1124/owner-rulings-1124.md`). | High (that it is open) | Building a host-paid creation without his word would be spending (H4). |
| A14 | The fee wallet is a key-held wallet in its own container, not a Safe, and is created for every site today, funds on or off. | `R1124/federation-and-hubs.md` "Money and records"; `LHM/community-safe-at-setup.md` (D-01, todo T087). | High | D18's "paid by the community's fee wallet" would need another payer. |
| A15 | A public record (D18) means: the signed responses and the closed record can be checked by anyone holding them against one on-chain fingerprint; a private group's record stays private, and only its fingerprint is public. | D18 row and his 11-24 words. | Medium | If he means the full record is published on chain, private groups clash with G1/G2 and the design changes. |
| A16 | A funding round needs real money, members who have added money themselves, a matching pool, and a network chosen for real money; the network is not chosen (F16, F17). | F28 amended; F16 ("no mainnet registry entries until he picks the launch network"); `R1124/qf-round-options.md`; `.planning/research/NETWORK-CHOICE-1112.md`. | High | Phase 6 cannot finish its design without the network; it states the dependency instead. |
| A17 | The directory is a feature of a LocalNodes site (the "Regen Garden" is one such site), not a separate product. | `R1124/README.md`; `R1124/directory-skeleton.md`; G6 ("a later directory of sites"). | Medium | If the garden is its own product, phase 7 lives outside this distribution. |
| A18 | Sites share public pages only; nothing private ever leaves a site; a hub cannot cite another site's vectors without new work on either route. | `R1124/federation-and-hubs.md` (`ai_search` loads and checks the local entity, `checkEntityAccess`); FED-01. | High | Phase 8 underestimates the work. |
| A19 | The six test groups (co-op house, market vendor, maker space, meetup, guild, giving project) are enough to test the end state on paper, plus the extra kinds he liked (TA:145) and the gathering (E2) as spot checks. | Brief; `LHM/architecture-for-all-group-kinds.md` "How to apply". | Medium | A kind with a very different shape (anonymous fellowship, W19) could break the model; phase 9 adds it as a stress case. |
| A20 | Nothing in this milestone changes a public promise, opens sign-ups or moves real money; it writes designs only. | Brief; H4. | High | Any such step goes to the owner first. |

---

## 4. Decisions this lane made, with reasons (H6)

| # | Decision | Reason |
|---|---|---|
| L1 | The milestone is named **A1.0 "Architecture for every kind of group"**, in the `architecture` workstream, so it cannot be read as the successor to v4.0. Phase numbers are local to this workstream ("architecture phase N"). | Two roadmaps run side by side; the v4 workstream keeps its own numbering. |
| L2 | Every phase delivers a decision record (`CONTEXT.md` from assumptions-mode discuss, plus `RESEARCH.md`), not code; its success criteria are a paper test against the six groups. **Amended 11-24 evening (chief, under H37):** after discuss each phase is also planned with GSD; the lane still writes no product code. | Brief ("discuss and research only"); H34 (GSD in full: discuss before plan). |
| L3 | GSD's domain research runs, but writes into `.planning/workstreams/architecture/research/`, not the shared `.planning/research/`. | The shared folder already holds a `SUMMARY.md` the synthesizer would overwrite; the lane writes only in its folder. |
| L4 | GSD's step that tags pending todos with phases is replaced by a mapping note in this folder (`TODO-MAP.md`) for the chief. | `.planning/todos/pending/` is shared; the lane does not hand-edit shared files. |
| L5 | `PROJECT.md` is not changed (GSD skips its milestone section when a workstream is active; its Evolution section already exists). No `config.json` in this workstream. | Shared file; `mode: interactive` must not change. |
| L6 | The two paused money cards go into architecture phase 3. Ruled already: the voted-fund-refusal branch must default the small-payment allowance to **off ($0 limit)**, per F24 as amended 11-20 (its own RESEARCH.md line 95 says so: "OWED (owner 2026-11-20): the small-payment allowance must default to OFF ($0 limit) per group"). With the allowance off, F21's "refuse every direct payment on a voted fund" and F24 agree: every payment needs a passed decision or vote. The approver-asset-choice branch (group_treasury `0b6951f`, practice dollars on the approver path) follows F12 and is not blocked by architecture; whether the approver path survives at all is the "one way to spend" question. | F24 amended; F12; the brief. |
| L7 | NEST-01 is not edited; proposed new text is in `V4-NOTES.md` here for the chief. | Lane writes only in its folder; F32 changes NEST-01. |
| L8 | Owner questions are written only where the decision is his (H4 list, or already listed as his). The four architecture questions are carried as assumptions now; two (group kinds; one way to spend) get question files because the options and consequences are already on file; roles and per-group features follow from the kinds answer and his stated direction, so they are designed in phases 2 and 3 and asked only if the design forks. | H6, H36; advisor check against `LHM/architecture-for-all-group-kinds.md`. |
| L9 | Per-template wording ("This house only" versus "This group only") is look and flow; it is asked with a mockup at architecture phase 1, not now. | H6, H13 (visual preview before building); the 11-20 open question in `LH/RULINGS-CONFLICTS-1120.md`. |
| L10 | Directory entry states, the garden's name and garden-first are already on his list (register line 296); the lane does not re-ask them now and brings the entry states to him with phase 7's design. | Keep the question list short; avoid re-asking. |

---

| L11 | The Community Safe is the fund of the site's everyone-group (on a single-house site, the house's own fund). | Reuses the group fund relation, voting and fund screens; one fund per group already holds (`GroupTreasuryService.php:91`). Undo: move it to its own record later; owners are read from chain. |
| L12 | Consensus signatures sit behind an interface: EIP-712 if spike S1 shows the sign-in wallet's typed-data signature recovers server-side, otherwise the existing purpose-bound signed message. | S1 is unverified (research/STACK.md); either scheme carries the same fields. Undo: swap the implementation; the stored record names its scheme. |
| L13 | The fingerprint is anchored behind an interface, plain calldata from the fee wallet by default, EAS where officially deployed; one fingerprint per closed decision; salted for private groups. | EAS is not in the official deployments on every candidate network; D18's words are per decision. Undo: add a batch anchor if he chooses it (O4). |
| L14 | Paying twice is prevented by a spent total per decision against its "up to" amount, not by single use. | D17 states an amount; instalments must stay possible (PITFALLS SP2). |
| L15 | Nesting attachment point: a group-to-group relation on the one type; no `parent` field on the set-up record. | One source of truth for the tree (phase 1 D-13). |
| L16 | A group moving to another site is authorised by its own decision under its rule-change rule; the site organiser is notified and cannot block. | X5's intent and D3 (phase 1 D-15). **Chief 11-24 late:** a power question that is the owner's; filed as `LH/questions/ARCH-07-group-leaves-site-who-decides.md`; L16 stays the working assumption (§4a). |
| L17 | Interim market unit noun "vendor" (code); "Stall" offered in the wording mockup. | Matches code and `market.yml` (phase 1 D-09). |
| L18 | The set-up record stays in its own module, separate from consensus (**chief's ruling 11-24 late** on the lane's D-02; p253-templates told). One owner per live value: decision rules in p253's per-group decision-rules record (`localnodes_consensus`, R-04), the allowance in the fund-state module's allowance record; the set-up record seeds them, keeps the applied snapshot and links to them (phase 1 D-02a). | Two live copies of a rule drift (PITFALLS K5); p253 already builds the decision-rules record. |
| L19 | D19 gets its own requirement, **FEAT-06** (phase 3), on the chief's ruling 11-24 late. | Phase 3's success criteria name the feed; a criterion with no requirement row is not traced. |

## 4a. Working assumptions for the owner's open questions (H37, 2026-11-24 evening)

The chief relayed H37 (owner, 11-24): keep work going and make sure velocity does not slow down overnight, with less time spent on minor debates and going in circles. Nobody waits on him overnight. For each question file the lane's own recommendation is taken as a **working assumption, not a ruling**; the laptop lead puts the direction-changing ones to him in the morning. If he answers differently, the affected phase records are revised; `BUILD-GUIDANCE-1124.md` lists what keeps tonight's builds cheap to undo.

| Question file (`LH/questions/`) | Working assumption | Phase | If he answers otherwise |
|---|---|---|---|
| ARCH-01 organisation record | Own directory record, optionally linked to a Group or to the organisation's own site (C) | 7 | Entries become Groups; directory phase redone, nothing built depends on it. |
| ARCH-02 where rounds run | Our own pages, own QF maths, pool in the Community Safe, payout as one money decision (A; outside tally later) | 6 | Phase 6 redesigned around the chosen platform. |
| ARCH-03 who pays Community Safe creation on real money | Address fixed at set-up, created on first use, fee from the community's own fee account (C, pending a technical check in phase 4) | 4 | Organiser or host pays at set-up; only the real-network path changes. |
| ARCH-04 how a hub reads other sites | Both routes, the public feed and hub pull first (C) | 8 | Feed stays useful either way. |
| ARCH-05 group kinds | One group type, each group carries a set-up record (kind, roles shown, features, wording); a separate type only with a written reason (K3) | 1 | Type per kind: the set-up record is still needed; cost is added types and patches, plus the private-group guard rebuilt per type. |
| ARCH-06 one way to spend | **Closed by the owner 11-24: ruled, no longer an assumption** (see §1 Money). One door; before voting, approvers pay with a linked decision; after voting is on, the vote machinery pays and direct payments are refused unless the allowance is on. | 3 | n/a |
| ARCH-07 group leaves a site: who decides (filed 11-24 late, chief's ruling on L16) | The leaving group decides under its rule-change rule; the organiser is told and cannot block (A) | 1 (and 9) | B: a waiting period before the private part is handed over; C: the organiser's yes is needed too. Only the move design changes. |
| ARCH-08 private-group votes on the public record (filed 11-24 late at the chief's and laptop lead's request) | B, on paper only: if he picks B, members-only and secret groups decide with the site decision record and pay through approvers. Until he answers, while ARCH-08 is not yet answered nothing is blocked or hidden: every group can still start a published vote and the vote form states in plain words what goes on the public record; B is on paper only, for the design if he picks it (chief clarification msg_1c2e9ac486a9, 11-24); nobody builds a block, hidden link or private voting path | 3 (and 5) | A: keep today's notice and publish; C: a private voting path later, B until then |

Also from main `2e6c2c5c` (read with `git show`, not merged): D19 new, D18 corrected (built in from the start), F20 narrowed by W21, F21 note, roadmap phase 43 (proposals in the feed). Applied in §1 and BUILD-GUIDANCE §3 and §6.

### Questions sorted 2026-11-24 (fourth lead; chief msg_4b32f6ef8ed0, from the laptop lead)

Every open question file was sorted into `~/Code/localnodes/lead-handoff/questions/INDEX.md`. From now on a new question file is written only for a (c): it changes direction, architecture or look, or it is spending, a public promise, legal, or contact with someone outside. The working assumptions in the table above stand unchanged; only where each file sits changed.

| Question | Sort | Status in this lane |
|---|---|---|
| ARCH-01, ARCH-02, ARCH-04, ARCH-05, ARCH-07 | (b) working assumption; file in `questions/closed/` | The recommendation in the table above is what the lane designs and the lanes build. Records that say "not yet answered" for these read as "closed as a working assumption, 11-24". G13 and "how a hub reads other sites" stay listed as his in the register: he can raise them at any time. |
| ARCH-09 (per-kind wording; written by phase 1's plans) | (b) | Written straight into `questions/closed/` (01-03 amended 11-24); interim wording built; he sees it in the mockup. |
| Pool ceiling while a fund has one approver (phase 6) | (b), no file | No ceiling designed; F11's nudge, never a block (06-CONTEXT D-05 as amended). |
| ARCH-03 | (a) answered by F2 (11-11) and F1 (11-03) | The community's own fee wallet pays to create its Community Safe (phase 4 lead decision 7). |
| ARCH-13 (round gift fee) | (a) decided by the laptop lead under F1, F2 | Option A: a gift waits until its fee can be covered (06-CONTEXT D-16). |
| ARCH-08, ARCH-10, ARCH-11, ARCH-12 | (c) open, his | Working positions: ARCH-08 B on paper only, nothing blocked or hidden; ARCH-10 counts only; ARCH-11 the full draft as working wording; ARCH-12 no real-money round before counsel's read. |

## 5. Deferred, not this milestone
- Building anything (plan-for-build and execute belong to later lanes).
- Nested groups (G7, parked) beyond stating where they would attach.
- Reputation-weighted votes beyond storing the strategy as data (D15).
- Anonymous fellowships (W19) beyond a stress case on paper.
- Pricing for a many-group site (U3, his).

## 6. Register changes on main since this branch was cut (checked 2026-11-24 evening, main `c88051f8`)

Read with `git diff 52ea0d90 c88051f8 -- .planning`; not merged here. New: **H37** (keep work moving overnight, with less time spent on minor debates and going in circles), the basis for §4a; **W21** (home page fund wording version A; the register now says decided by him, 11-24; removes two lines that broke F20), no effect on this milestone's designs beyond F20 wording; **H26 amended** (both cross-model reviewers at once, one merged fix round), which applies to build lanes' reviews. `.planning/config.json` on main is `mode: yolo`; this checkout reached `yolo` too when the branch was fast-forwarded to main on 11-24 late (the lane did not edit it).
