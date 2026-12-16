# Feature Research: kinds of group, roles and per-group features

**Domain:** community sites for any group that holds something in common (LocalNodes, Drupal / Open Social), with opt-in web3 funds and votes
**Milestone:** A1.0 "Architecture for every kind of group" (architecture workstream). Discuss and research only; no product code.
**Researched:** 2026-11-24
**Confidence:** MEDIUM overall. In-repo constraints (rulings, code facts) are HIGH because they are quoted from the register and the 11-24 sweep. Comparable-product claims are MEDIUM: pages I fetched this session are marked VERIFIED, but the GSD confidence seam rates a single web fetch LOW and a web search MEDIUM only when cross-checked, so nothing here claims HIGH from the open web. Search-summary-only claims are marked UNVERIFIED.

**Scope note.** The task said "read-only except your output file", so this is the only file written. SUMMARY, STACK, ARCHITECTURE and PITFALLS were not written, and nothing was put in the research store or committed. The template's "MVP" and "priority" sections are kept as headings but filled as dependency order and a web3-off floor, because this milestone has no cut list and no build (see "Dependency order").

---

## 0. How to read this file

**Status tags on every claim that matters**
- **RULED (id)**: the owner's ruling in section 1 of `MILESTONE-ASSUMPTIONS.md`, by register id. Never treated as open.
- **HIS TO RULE**: the owner has said it is his, or the register lists it as his. Designed here, not decided.
- **LANE REC**: this research's recommendation. It binds nobody.
- **VERIFIED**: a page I fetched this session; the URL is in Sources. **UNVERIFIED**: from a search summary, or from memory, or from a page that returned an error.
- **Earlier work**: a note already in the repo (`DONATION-COMMUNITIES-1120.md`, `qf-round-options.md`, `directory-skeleton.md`, `MEETUP-DEFAULTS-1120.md`). Its URLs are in those notes and were not re-fetched here.
- **Sweep**: a code fact from `SOURCES-SWEEP-1124.md`, "per the 11-24 sweep, not re-checked".

**Matrix vocabulary (no cell says "no", per G8: shapes are offered, never excluded)**
- **ON**: starts on in that group's template.
- **SWITCH**: off by default, one switch turns it on (U8). Also the default for anything a group may never want.
- **NEEDS x**: works only once x exists (a fund, a site role, a network).
- **LINK**: the group points at an outside tool instead of us holding it.
- Level tags: **[site]** = the community (U2, G6: the unit is one site); **[group]** = one group inside it. Chapters, studios, vendors and houses sit side by side as groups; no nesting is assumed (G7 parked; where the owner said he feels a subgroup fits if the case calls for it, that stays his).

**As-built tags** (per the sweep): BUILT, DESIGNED (written, not built), NOTHING ON FILE.
**Web3 tags:** OFF-OK works with web3 off; NEEDS-WEB3; SPLIT (part works, part needs it). Basis: A9 (every kind must work with web3 off), `CLAUDE.md` (`WEB3_ENABLED` default off).

---

## 1. Headline findings

1. **Every comparable that works for many different purposes uses one container type plus switchable features, not a type per purpose.** Open Collective has one Collective with optional Projects and Events; Loomio has one Group with subgroups; Circle and Mighty Networks have one Space with a type that decides which feature it carries. Kind lives in the label, the template and the defaults. (VERIFIED, see section 2.) This is evidence for the kinds question, which stays HIS TO RULE.
2. **Roles are almost always few, scoped to the container, and renamed per container.** Mighty lets hosts rename roles per space; Open Collective splits "can approve" from "can only read the books" (Accountant); Meetup has graded organiser roles per chapter (UNVERIFIED). Token-role systems (Hats, Colony) give richer trees, but RaidGuild's own handbook lists about a dozen roles and says its tree is under review for simplification (VERIFIED); the figure of 98 hats is the owner's, not confirmed by anything fetched.
3. **Decisions without money are table stakes everywhere except in our own build.** Loomio runs consensus, consent, advice and sense-check proposals plus choose, score, allocate, rank, time and STV polls on a plain group with no fund (VERIFIED). Ours needs a fund today (A3) and consensus is designed, not built (A4). That is the largest gap between what the six groups need and what exists.
4. **Money should have one door.** Open Collective has one path: someone submits an expense, an admin approves, the host pays (VERIFIED). Our two paths (approver form, voted payment) are the owner's own question (whether one is not just a better version of the other). LANE REC: one payment object, an amount and a purpose (D17), authorised by an agreed decision or, where the group switched it on, by the small-payment allowance (F24). HIS TO RULE.
5. **"Project in a round" and "runs a round" are different features with different weight.** Being a project means a public page, a way to receive, and regular updates (Giveth wants one at least every 90 days; Karma GAP records milestones and progress; earlier work, VERIFIED for GAP). Running a round needs a matching pool, eligibility and a real-money network that is not chosen (F28, A16). Split them in every plan.
6. **Shop and bounty board are real needs for two of the six groups and nothing on file for us.** No register row mentions a shop; "a work and bounty layer could come in a later phase" is the only line (`25-RULINGS-1108.md:77`). The owner's own view is that a Shop tab on every group is wrong (his note, 11-21 to 11-23), so both are per-group switches, off unless the template needs them.
7. **The six groups need very different roles, and almost no new role types.** Group manager, member, signer and "reads only" cover most; the new needs are term-limited service roles (fellowship), a tool certification (maker space), a vendor-versus-market-manager boundary, and a claimable role (guild). See section 5.
8. **One open conflict inside the end state:** the public consensus record (D18) is defined with wallets and a chain fingerprint, yet decisions must work with web3 off (A9). Flagged in section 7, not resolved here.

---

## 2. How comparable products model kinds, roles and per-group features

| Product | Unit and kinds | Roles | Per-unit features | Lesson for LocalNodes | Evidence |
|---|---|---|---|---|---|
| **Open Collective** | Entities: Individual, Organization, Collective, Fund, Fiscal Host (a type of Organization). Collectives can hold Projects and Events (budget segregation, ticket revenue). A Fund is "a streamlined, single-payer process" for supporters who do not want group-organising features. | Collective Admin, Core Contributor, Accountant (read-only books, cannot approve or pay), Financial Contributor, Expense submitter, Host Admin (approves new collectives, pays approved expenses). | Same toolset for every collective regardless of purpose; host decides which collectives it accepts and takes 3% to 10%. | (a) Kind is shallow; features are common. (b) The money steward (host) is a separate role from the group. (c) "Expense submitter" and "Accountant" are cheap, useful roles: reimbursement without signing power, and transparency without power. (d) Whether a collective may leave its host is not stated on the page read. | VERIFIED: terminology, how-it-works, fiscal-hosts pages |
| **Loomio** | One Group; subgroups. Privacy for a subgroup: Open, Closed, Visible to parent group, Secret. Membership is separate: one can belong to a board subgroup without belonging to the parent. By default only group admins create subgroups. Nesting depth not stated on the page read. | Admin and member per group; parent members may read a subgroup's private threads without joining and gain no vote; parent admins can join a non-secret subgroup. | Decision types as a menu on any group: proposals (Sense check, Advice, Consent, Consensus) and polls (Choose, Score, Allocate, Rank, Time poll, STV election). No money. | (a) Decisions need no fund. (b) "Parent can read, cannot vote" is a clean model if nesting is ever un-parked (G7). (c) A decision-type menu is table stakes; ours is consensus first, "a share of those who respond" second, the rest later (TA:35, per the sweep). | VERIFIED: subgroups, proposal_types (type names only; descriptions not on the page) |
| **Discourse** | Categories and subcategories; access by group per category; trust levels TL0-TL4 are cumulative. A subcategory needs the parent on its list. | Staff (moderators, admins), group membership, trust level. | Per-category See / Reply / Create by group. | Audience belongs to the container (G3: each topic has its own audience). Trust levels = earned privileges; ours is D15 (reputation per group first). | VERIFIED (a community help thread, not official docs): category-security-permissions |
| **Circle** | Space groups hold spaces. Access: Public, Private, Secret. Space types: Basic, Chat, Event, Course, Members, Image. | Owner, Admin, Moderator, Member (the role list is from a third-party page: UNVERIFIED). | The space type decides which feature the space carries. | Per-group feature switches map to "space types". A group with Events on and Fund off is normal, not special. | VERIFIED for spaces and access; roles UNVERIFIED |
| **Mighty Networks** | Network with Spaces. | Network Host and Moderator, plus per-Space Host and Moderator; host rights stop at the space; role names can be customised per space and per network. | Space-level host controls settings, privacy and features; moderators cannot change those. | Per-kind wording of roles ("steward", "lead", "keyholder") is a label on a permission bundle. Supports the "one gentle screen" (U8). | VERIFIED: space host and moderator permissions |
| **Meetup Pro** | A Pro network links many groups (chapters). | Network Administrator; Organizer; Co-organizer (everything except finance and subscription); Assistant organizer; Event organizer (calendar and attendance only). | Network analytics and messaging across chapters. | Chapters side by side with graded organiser roles per chapter. Our "chapter's own Group Manager" (MD:29, earlier work) matches; the graded roles below manager are the extra idea. | UNVERIFIED (search summaries, one third-party table) |
| **Hats Protocol** | Roles are non-transferable ERC-1155-style tokens in a tree; a hat's admin controls who wears it; eligibility and toggle modules can switch a wearer or a hat off automatically; any address (even a multisig) can wear one. | The roles themselves. | Integrations for Discord, GitHub and sub-DAO membership. | Roles-as-tokens is a mirror of roles a group already has. Hats Zodiac and Snapshot strategies are the existing links (PROJECT.md). The tree is a per-organisation design, not a fixed template. | Token model VERIFIED (docs overview); tree, admin, eligibility, toggle UNVERIFIED (search) |
| **RaidGuild (Hats + DAOhaus)** | A guild whose roles run on Hats. | A Member hat claimable with at least 100 DAO voting shares; stacked roles (Member plus a function hat); some roles appointed by a higher role through off-chain consensus and then claimed; an Auto Admin helper hat lets people claim what they are eligible for; the DAO holds the root hat. About a dozen roles listed; the tree "is under review for simplification". | Escrow releasers ("Ganggang") hold Safe signing authority; stewards for brand, handbook and sync. | (a) Claimable, eligibility-based roles are the guild's way; assigned roles are the house's way. (b) Treat the owner's 98 hats as his figure for the full tree. (c) Roles carry Safe authority: one more reason roles and fund signers must not drift apart. | VERIFIED: raidguild handbook roles page |
| **Hats + Baal shamans (DAOhaus)** | Membership follows the member hat. | Onboarding shaman: stop wearing the hat and shares drop to loot (non-voting); kicking burns them; staking shaman: stake shares to become eligible for a role; a judge role can slash. | | Shows what "membership as a token" costs: voting weight, forfeit and slashing rules are guild-specific. D15 stores strategy as data for exactly this. Do not make them defaults. | VERIFIED: hats-baal-shamans repo page |
| **Colony** | Domains (departments); skills; permissions held in a domain flow down to child domains and never up. | Root, Administration, Funding, Architecture (only in child domains), Arbitration (a placeholder). | Reputation per domain and its parents (UNVERIFIED), decaying (UNVERIFIED). | Permission flows down only: a safe rule if nesting returns. Reputation per domain matches D15 and the 11-08 note "earned and counted per group first". | Roles VERIFIED (permissions page); reputation UNVERIFIED |
| **Aragon OSx** | A DAO with a permission manager; permissions granted per (where, who, permission id), with conditions; plugins install their permissions. | Permission-per-action, not named roles. | | A powerful model, wrong altitude for ordinary members. Useful only as the thing a connected DAO already brings (PROJECT.md: connect existing DAOs). | UNVERIFIED (search only; the docs URLs returned 404) |
| **DAOhaus / Moloch** | Shares (vote and economic stake), loot (economic only), ragequit (leave with a proportional share). | | | Ragequit echoes X5 ("a group that leaves keeps its fund"). Shares-for-money membership is an anti-feature for us now (section 4). | UNVERIFIED (search); the shares-to-loot rule is VERIFIED via the shaman repo |
| **Giveth, Gitcoin, Octant** | Projects on a platform; rounds with matching pools; projects verified; recurring giving. | Project owner, verifier, donor; Octant: capital provider and round creator. | Project page, updates (Giveth: at least every 90 days for eligibility), matching rounds run by others; Gitcoin shut its own round software in May 2025 and now uses partners; Octant round creation is role-gated. | A giving project is a thin public page plus updates plus a way to receive. We sit beside the platform, not in place of it. Running our own round is a separate, heavier feature on a network not yet chosen. | Earlier work (11-20, 11-24): URLs in `DONATION-COMMUNITIES-1120.md` and `qf-round-options.md` |
| **Karma GAP** | Grant, project, milestones, progress updates, recorded as attestations; project member profiles. | Grant teams post the grant; grantees self-report. The page names no verifier role. | | Milestones and updates as a page type that a funder can read. Do not adopt the protocol; keep the page type. | VERIFIED: docs.gap.karmahq.xyz (integrations with Giveth, Pokt and Livepeer are UNVERIFIED search items) |
| **Regen Coordination map** | Four vocabularies; 19 entity types, 9 classification layers; the upstream map draws a tree. | Council roles; person records (we drop them, directory constraint 5). | | Our directory keeps 9 plain kinds and 8 relationships; kind in the directory is not the kind of group inside a site. The directory never nests. | Earlier work: `directory-skeleton.md` (11-24) |

**What the comparison supports.** (LANE REC, not ruled.) One group type with a kind per group, a short fixed role set renamed per kind, features as switches that read from the template, decisions available without a fund. Two things comparables do that we should note and not copy: Open Collective's host is a legal and financial steward (our host never holds money, F13), and DAO tools tie voting weight to money (our votes are one member, one voice by default, D15 keeps weighting as data).

---

## 3. The six groups, and the three spot checks, in the feature-complete end state

Each entry says what the group needs, what is different about it, and which comparables it resembles. Rulings cited are the ones that bind it.

### 3.1 A housing co-op house
- **Shape:** one group in a co-op site with several houses, or the only house of a single-house site (G6). A house can also be a community on its own. Community templates exist on main: `housing_coop`, `single_house` (per the sweep).
- **Needs:** private by default (G1, G3: every member reads, only the roster responds, each decision and document has its own audience). Library: house rules, minutes, repairs history, move-in notes. Events: house meetings, work days. Decisions: the house rule is two-thirds respond, someone agrees, nobody blocks, with a reason for any block (D4, D6, D7); rule changes are decisions too (D3). Fund: shared costs and a repairs reserve; every payment states an amount and follows an agreed decision (D1, D17); small-payment allowance off ($0), a template may ship it on (F24).
- **Different:** its audience is the people who live there; it has the strictest privacy needs of the six (the 11-12 ladder note, `COMMUNITY-LADDER-1112.md`, shows site managers can still read private records today, narrowing is being built).
- **Roles:** member (responds), organiser (Group Manager), signer(s), secretary or note-taker (a label, not a power), house delegate to the umbrella. Treasurer and signer can be different people.
- **Resembles:** Loomio's co-op use (consent process), Open Collective's collective with a private budget.

### 3.2 A market vendor inside a market
- **Shape:** market = site; each vendor = one group (td 11-12, per the founder's framing; the template `market` exists on main, "Add a vendor").
- **Needs:** a public storefront-style page (what I sell, when I am at the market, how to find me), a small library (certificates, price notes, recipes), events (market days, tastings), optional listing of goods. A vendor rarely needs consensus or a fund; the market as a whole does (a market council at site level; stall fees; a market currency, but "anything a member can redeem for dollars" waits for the lawyer, practice tokens only, td 11-12).
- **Different:** the vendor group is small, often one person, and public-facing rather than private. The market manager must see what the market needs without reading a vendor's private notes (G1).
- **Roles:** vendor owner (Group Manager), vendor helper (can post, cannot change settings), market manager [site], market council member (market-level decision roster). A market-wide "all vendors" group is the natural shared group (the `market` template marks one "everyone" group).
- **Resembles:** market management tools handle applications, booth fees, documents and manager approval (Marketspread, ConventionForce: UNVERIFIED search); Open Collective's host-and-collective split for the market currency question.
- **Open for him:** whether a shop exists at all and whether it takes payment (real money, spending: HIS TO RULE per H4).

### 3.3 A maker space (rooms and studios as groups)
- **Shape:** the space = site; BLDG 61 and STUDIO 24 = two like groups (his example, TA:135, G6); the woodshop could be a subgroup "if it called for it" (TA:157; G7 parked, so it is placed beside, not nested).
- **Needs:** library (machine manuals, safety rules, project notes), events (classes, open nights), decisions (studio rules; space-wide purchases), a fund per studio and one for the space, payment votes for equipment, a small-payment allowance for consumables (the natural place for it), a bounty board for maintenance and clean-up jobs, optional shop (selling members' work, class sign-ups), and a role that says "certified on the table saw".
- **Different:** a role that is a certification, not an office; access and booking are physical (door, machine) and are the job of vendors like Nexudus, Spacebring and Zipper (UNVERIFIED search; Zipper alone mentions certification-gated equipment). Door hardware and booking are an anti-feature for us (section 4).
- **Roles:** member, studio lead (Group Manager), keyholder or steward, certified-for-X (a badge on a member in a group), treasurer and signers.
- **Resembles:** Open Collective collective with projects; Mighty Networks spaces with host and moderator.

### 3.4 A local meetup network with chapters
- **Shape:** the site is the network; chapters and an everyone-group are ordinary groups side by side (MD:24, earlier work; no nesting needed). Defaults for meetup and network are HIS review (`MEETUP-DEFAULTS-1120.md:59`).
- **Needs:** events first (one calendar across chapters plus each chapter's own; works on main per MD), a library with a few sections (first evening, notes, what we paid for), a small fund per chapter and a shared one ("Evening costs", "Shared costs": proposals), light decisions among organisers, public pages for the events, a directory entry for the network and each chapter.
- **Different:** chapter organisers rotate; many members are casual; names should show to chapter members only, count to visitors (MD:31, called a ruling, no ruler named).
- **Roles:** member, chapter organiser (the chapter's Group Manager, MD:29), event helper, network steward [site]. Meetup Pro's assistant and event-organiser roles (UNVERIFIED) are the shape of a middle rung.
- **Resembles:** Meetup Pro networks; ReFi DAO local nodes that ran chapter rounds on Gitcoin (earlier work); Techne Beacon's events (earlier work).

### 3.5 An online guild (DAO-like, RaidGuild)
- **Shape:** the guild = site; working groups ("cohorts", practice groups) = groups. May bring its own Safe, Hats tree, Snapshot or Moloch (PROJECT.md: connect existing DAOs, no redeploy).
- **Needs:** the richest decision and role needs of the six. Roles claimed by eligibility (member by dues or shares, function hats stacked), stewards appointed by consensus then claimed, escrow signers. A bounty board and a client-work shop ("services") are core, not optional. Votes with strategy as data (D15), payments by decision (D1), a funding round as a project and perhaps as a runner. Public handbook and portfolio pages.
- **Different:** web3 is usually on from the start; membership may be tied to money; roles carry Safe authority. Also the most likely to want chain words in labels, which W1 forbids for visitors (F14 conflict stays unpicked).
- **Roles:** member, steward, function role (design, content, operations), escrow signer, appointer. Tree owned by the guild; template offers a starter, not a fixed tree (his own point: a fixed member-plus-proposer tree is "somewhat opinionated").
- **Resembles:** RaidGuild (VERIFIED handbook), Colony domains, DAOhaus shares and loot.

### 3.6 A giving project (on a giving platform)
- **Shape:** the circle behind a Giveth-type project, a local chapter's project team (earlier work: we sit beside the platform, not in place of it).
- **Needs:** a public project page and regular updates (to keep a platform's eligibility and to tell donors), library of impact notes and receipts, events, private team space, decisions on spending what was raised, a fund the team controls, payment votes, a small-payment allowance for petty costs, a link to the platform page, and a way to apply to rounds run elsewhere.
- **Different:** donors are outside the roster; the group takes no public donations (earlier work: no donate button, no tax receipts, no rounds, no verification) and that is a boundary to state, not a promise to keep forever.
- **Roles:** lead (Group Manager), member, signer, follower or supporter (reads public updates; not a member, not a voter). Open Collective's Financial Contributor is the nearest idea; whether we have such a role is HIS TO RULE.
- **Resembles:** Giveth project pages with updates; Karma GAP milestones (VERIFIED docs); Open Collective updates and expenses.

### 3.7 Spot check: a community gathering or conference (E2: a community kind, RULED)
- **Different from all six:** it ends. Needs a start, a programme, a call for sessions, speakers, volunteers, attendees, a budget, and an archive afterwards.
- **Needs:** events with sessions on one schedule, volunteer roles scoped to this gathering, decisions among an organising team, a fund for the budget, public pages (programme, speakers), and a "closed, kept as record" state.
- **Roles:** organiser team, speaker, volunteer lead, attendee. Teams scoped to a set of events is how pretix does it, and pretalx has proposal reviewers with anonymised speakers (UNVERIFIED search).
- **Stress it puts on the model:** a group lifecycle (open, running, closed, archived). Ticketing and payments are an anti-feature for us (link out).

### 3.8 Spot check: a tool library
- **Different:** its core is an inventory of things lent out with returns and reservations; our "library" is documents. Same word, different feature. The comparables (myTurn, Lend Engine) are hosted lending systems (UNVERIFIED search; fees, deposits and volunteer features not confirmed).
- **Needs from us:** an events calendar (open hours, repair nights), a document library (care guides, safety), a small fund and allowance, volunteer roles (shift lead, keyholder), public pages (hours, catalogue link), a directory entry. The item catalogue is LINK.
- **Stress it puts on the model:** the word "library". Per-kind wording must be able to say "Guides" for documents and leave "Library" for lending. The wording is per template (L9, look and flow, asked with a mockup).

### 3.9 Spot check: an anonymous recovery fellowship (W19: exploration, deferred beyond a paper stress test)
- **What the fellowship's own text says (VERIFIED, aa.org):** Tradition 4, each group "autonomous except in matters affecting other groups or A.A. as a whole"; Tradition 7, "fully self-supporting, declining outside contributions"; Tradition 9, "ought never be organized" though groups may set up service boards or committees; Tradition 11, attraction rather than promotion, members unidentified in media; Tradition 12, anonymity as the spiritual foundation.
- **What the 11-06 note adds (`2026-11-06-explore-anonymous-fellowships.md`):** no real names; membership is sensitive health information; public ledgers conflict; no endorsement; the assistant is never a sponsor; no outside contributions.
- **Needs:** a private group with a public meeting list only, group-conscience decisions (consensus fits), a small basket fund that takes no outside money, rotating service roles with terms (secretary, treasurer, representative), and no member identity beyond what the member chooses.
- **Stress it puts on the model:** (a) D18's signed responses and on-chain fingerprint, and S9's wallet from the first session, against anonymity; (b) funding-round participation and public donations, which Tradition 7 rules out for them (this is their rule, not ours: the shape is not excluded, G8); (c) term-limited roles. Stays on paper; nothing here promises it can be served.

---

## 4. Features by area: table stakes, differentiators, anti-features

Complexity: LOW (config or wording), MED (new module or screens on existing parts), HIGH (new subsystem, or needs a chain choice).
Dependencies point at features already on file.

### 4.1 Group kinds and templates (HIS TO RULE: one type with kinds vs a Drupal type per kind)

| | Item | Why | Complexity | Notes |
|---|---|---|---|---|
| Table stakes | A kind picks the starting groups, wording and feature switches; every setting editable after | Every comparable has templates or defaults; U8 (RULED) | MED | A community template is "a thin recipe" over group templates (TA:87, A7: not clearly ruled). Community templates on main: `housing_coop`, `market`, `neighbourhood_association`, `single_house` (sweep) |
| Table stakes | A form that lists what people call themselves, each label mapping to one of a few shapes underneath (TA:131, proposed) | The label-to-shape idea; G8 says offer, never exclude | LOW | Shapes below are input to it, not a ruling |
| Table stakes | A gentle screen with an advanced path | U8 (RULED) | LOW | Not a questionnaire that rejects a group (G8) |
| Differentiator | Per-kind wording (house, vendor, studio, chapter, cohort, project) | Mighty renames roles per space; MD adds a per-kind tour and fund names | MED | Fund title is fixed "Group Fund" in group_treasury alpha8 (MD:45, earlier work) |
| Differentiator | "Add another of the same" shortcut (add a house, vendor, chapter) | Recorded today but not rendered (MD:32) | MED | |
| Anti-feature | A fixed list of group kinds that a group must match | Contradicts G8 | | Use shapes and helper questions |
| Anti-feature | A per-kind code fork | Not ruled; the kinds question is his | | Leave open until the phase 1 comparison |

**Feature bundles seen across the six (LANE REC, input to phase 1, not a list of allowed groups):**
- Private home: library + events + decisions + fund (house, studio, project team).
- Open circle: events + library + light decisions + small fund (meetup chapter, tool library, gathering).
- Storefront: public page + listing + events (vendor).
- Work guild: roles by claim + bounty board + decisions + fund (online guild, maker space jobs).
- Public project: public updates + round participation + fund (giving project).
- Any bundle may take any switch; none is closed to a group.

### 4.2 Roles (source of truth is HIS TO RULE; the lane works from A8)

| | Item | Why | Complexity | Notes |
|---|---|---|---|---|
| Table stakes | Few roles per group, scoped to the group: member, organiser, signer, reads-only | All comparables | LOW | `flexible_group-group_manager` exists; setup makes the signer-up the manager (sweep) |
| Table stakes | Roles carry no more privacy than the person expects | G1 (RULED): narrow site roles | MED | Today site managers can read private group records; narrowing "is being built" (ladder note) |
| Table stakes | A role is named in the group's own words | Mighty custom role names | LOW | |
| Differentiator | A reads-only role for the books (Open Collective Accountant) | Transparency without power | LOW | Candidate for the treasurer-without-signing case |
| Differentiator | Term-limited roles (rotating service positions) | Fellowship, co-op, tenant union | MED | The Hats eligibility and toggle modules do this on chain (UNVERIFIED); needs a site-side equivalent for web3 off |
| Differentiator | Claimable, eligibility-based roles (guild) | RaidGuild Auto Admin pattern (VERIFIED) | HIGH | Needs a group rule for eligibility. Assigned roles stay the default for houses |
| Differentiator | Certification badge on a member (maker space) | Zipper (UNVERIFIED) | LOW-MED | A label plus who may grant it; no door hardware |
| Differentiator | Role tokens mirror group roles, never the reverse | His wish: Hats match site and Group roles; A8 | HIGH | A5: the member hat is queued on joining and minted only when voting is ready |
| Anti-feature | One fixed hat tree for every kind | His own words ("somewhat opinionated") | | Template brings a tree that fits its kind; none of the six needs the same one |
| Anti-feature | Roles that imply enforcement we do not have | F20, A11: site refusal is not on-chain enforcement | | Say "agreed" and "waiting to be applied", as the ladder note does |
| Anti-feature | Shares-for-membership as a default | DAOhaus pattern; real money; lawyer hold (td) | | A guild that wants it brings its own, or the template offers it as a switch after review |

Web3 off: group roles OFF-OK; Hats mirror NEEDS-WEB3. With web3 off the Group role is the only truth; with it on, A8's mirror applies.

### 4.3 Library (documents and answers)

| | Item | Why | Complexity | Notes |
|---|---|---|---|---|
| Table stakes | Page types and sections, per-group audience, answers cited from the group's own documents | Core value (PROJECT.md); G3 | LOW (BUILT) | Per-kind suggested sections need setup wiring (MD:42) |
| Table stakes | Per-document audience set when created | G3 (RULED) | MED | |
| Differentiator | Cited answers over a group's own notes | No counterpart on the platforms read (earlier work, 11-20) | BUILT, not public | |
| Differentiator | A "kept as record" state for a closed gathering or ended project | Conference spot check | LOW | |
| Anti-feature | Hosting copyrighted fellowship literature | AAWS marks (11-06 note) | | Library holds the group's own records |
| Anti-feature | An item-lending catalogue under the name "Library" | Tool library | | LINK to a lending system; use "Guides" for documents |

Web3 off: OFF-OK.

### 4.4 Events

| | Item | Why | Complexity | Notes |
|---|---|---|---|---|
| Table stakes | Create, RSVP, one calendar across groups plus each group's own | Meetup, Circle event space | BUILT (MD) | Guest sign-up is a stock submodule that must be enabled |
| Table stakes | Attendee names to members of the event's group, count to visitors | MD:31 (no ruler named) | MED | Needs an access and display change; stock hide switch is all-or-nothing |
| Differentiator | Events published outward (events first, "also publish ours to the wider network") | Lead's view, not ruled; Beacon pulls calendars into AT Protocol | HIGH | Public pages only (A18) |
| Differentiator | Sessions and speakers for a gathering | Conference spot check | HIGH | pretalx-style proposals are UNVERIFIED; recommend LINK for ticketing |
| Anti-feature | Ticketing and payments engine | Real money, spending (H4) | | LINK out |
| Anti-feature | Recurring-event engine in the first pass | Stock 13.1.0 has none; not needed (MD:57) | | Copy last month's event |

Web3 off: OFF-OK.

### 4.5 Decisions (consensus and vote) and the public record

| | Item | Why | Complexity | Notes |
|---|---|---|---|---|
| Table stakes | Consensus decisions that record only, no fund needed | Loomio on any group; D1; C253:13 | MED, DESIGNED not BUILT | `localnodes_consensus` absent from main (A4) |
| Table stakes | A block needs a written reason; responses change while open; early close only if all agree | D4, D5 (RULED) | MED | |
| Table stakes | Who must respond and for how long come from the group's own rules; changing them is a decision | D3, D6, D7 (RULED) | MED | Everyday, money and rule-change rules separable on the advanced path |
| Table stakes | Per-decision audience | G3 (RULED) | MED | |
| Differentiator | Decision-type menu: consensus first, "a share of those who respond" second; ranked, score and allocate later | TA:35; Loomio's menu | MED then HIGH | Weighted and quadratic need a spike (D15, sweep #18) |
| Differentiator | Public record: signed responses, one fingerprint per closed decision, private groups tamper-evident | D18 (RULED) | HIGH | Wallet and fee-wallet dependent; see section 7 |
| Differentiator | Conditional close ("close early when it cannot flip") | His idea, TA:46: does not apply to consensus because a block differs from a no | MED | An idea, not a rule |
| Anti-feature | Building every poll type before consensus works | Loomio lists ten types; consensus is the one all six need first | | Stage the menu |
| Anti-feature | Weighted votes by default | D15: strategy as data; one voice by default | | |

Web3 off: decisions OFF-OK (A9). Signed public record NEEDS-WEB3.

### 4.6 Fund, payments, one way to spend, small-payment allowance

| | Item | Why | Complexity | Notes |
|---|---|---|---|---|
| Table stakes | A fund the group controls; members never pay fees; no wallet words | F1, F2, F13 (RULED) | BUILT (alpha8), web3 on | One per group; `flexible_group` only today (sweep) |
| Table stakes | Every payment states an amount and links to a decision | D17, D1, F9 (RULED) | MED | The approver form saves no decision reference (A10) |
| Table stakes | Spending needs a prior agreed decision; signers cannot move money without one | F9 (RULED) | HIGH | On-chain enforcement is the launch gate (F24, A11) |
| Table stakes | Small-payment allowance off by default, $0 limit, a group rule; fund and form show no small-payment parts while off; changing it is a decision | F24 amended (RULED) | MED | A template may ship it on; 50/200/30 suggested when switched on |
| Differentiator | One way to spend: a payment is a decision (or the allowance) plus carrying out | His question; Open Collective's single path | MED | HIS TO RULE; phase 3 |
| Differentiator | Expense submitter without signing power (reimbursement) | Open Collective (VERIFIED) | MED | Maps to "who proposes" in the one-way design |
| Differentiator | Read-only books role | Open Collective Accountant | LOW | |
| Differentiator | Easy top-up of the community fund | F32: "it should be easy to add funds" | MED | |
| Anti-feature | Two payment paths side by side | His question; confusion | | LANE REC: one path |
| Anti-feature | A fund tab shown with no fund | Tabs show by permission today (his note) | | Show only what the group has switched on |
| Anti-feature | Anything redeemable for dollars before the lawyer | td 11-12 (lead) | | Practice tokens only |

Web3 off: fund and payments NEEDS-WEB3 by definition; the group still decides and the money moves outside (D1). On web3-on sites, S9: the sign-in service is the only member sign-in.

### 4.7 Shop or market

| | Item | Why | Complexity | Notes |
|---|---|---|---|---|
| Table stakes (vendor, guild, maker) | A public listing of what a group offers | Market tools list vendor details and documents (UNVERIFIED) | MED | NOTHING ON FILE; no ruling |
| Differentiator | Taking payment on the listing | | HIGH | Real money and spending: his (H4) |
| Differentiator | A market currency with one issuer and a closed set of sellers | td 11-12 | HIGH | UNVERIFIED for any one market; practice tokens only until the lawyer |
| Anti-feature | A Shop tab on every group | His own words | | A switch, off unless the template needs it |
| Anti-feature | A general marketplace between sites | Scope | | Public pages and directory cover discovery |

Web3 off: the listing OFF-OK; payment needs a rail we have not chosen.

### 4.8 Bounty board

| | Item | Why | Complexity | Notes |
|---|---|---|---|---|
| Table stakes (guild, maker space) | A list of small jobs with a person, status and a defined acceptance | Allo "Bounty: define acceptance" (in-repo wiki, `allo-mechanisms-for-twenty.md`) | MED | NOTHING ON FILE beyond "a work and bounty layer could come in a later phase" |
| Differentiator | Payout through the one way to spend | D1, D17 | MED | A job is an amount and a purpose |
| Differentiator | Accepted work as a record that can later count toward reputation per group | D15, 11-08 note | HIGH | Reputation is a later option |
| Anti-feature | Gamification and a cross-site score | PROJECT.md out of scope; 11-08 | | Per group first |

Web3 off: the board OFF-OK as tasks; payouts NEEDS-WEB3.

### 4.9 Funding rounds (real money, F28)

Split into two features.

| | Item | Why | Complexity | Notes |
|---|---|---|---|---|
| Table stakes (be in a round) | A public project page, a regular update, a link to the outside round | Giveth: updates at least every 90 days (earlier work); Karma GAP | LOW-MED | Needs the library and public pages |
| Table stakes (be in a round) | Funds received to the group's own fund | | HIGH | Real money; network unchosen (A16) |
| Differentiator (run a round) | A matching pool (Community Safe or a group fund), eligible members, a published match table, one batch payout | F28; the 11-24 research: compute our own match, pay from a Safe | HIGH | Rounds on our own pages is the lead's recommendation, not ruled. A pool released by a normal passed decision (td 11-08) |
| Differentiator (run a round) | Eligibility by member status; sybil control comes from known members | `qf-round-options.md` | MED | Collusion limits as a later addition |
| Anti-feature | Practice-money rounds | Owner 11-24: meant as real money, not practice money | | |
| Anti-feature | Depending on an outside round tool for members | WaaP wallets do not work on most; round tools are partner-run, dormant or role-gated (earlier work) | | |
| Anti-feature | A public donate button and tax receipts in this milestone | Not on file; we have neither (earlier work) | | LANE REC: state the boundary |

Web3 off: "be in a round" is a page and OFF-OK; receiving and running NEED-WEB3 and a chosen network (F6, F16).

### 4.10 Directory and organisation record (N1 to N4 RULED; G13 HIS TO RULE)

| | Item | Why | Complexity | Notes |
|---|---|---|---|---|
| Table stakes | An entry has a kind, an owner-written description, one link at least, a "last checked" date | `directory-skeleton.md` | MED | Nine plain kinds; a thing gets its own entry if it is a group of people, used by several organisations, openly licensed, or has no parent (approved 11-24) |
| Table stakes | Claim by a link back or a domain email; "their team", never a person | N3 (RULED) | LOW | |
| Table stakes | Authors and hosts credited exactly as printed | N4 (RULED) | LOW | |
| Differentiator | Funder as a filter plus a "Fund" kind only for a named pot someone else runs | N2 (RULED) | LOW | |
| Differentiator | Entry shrinks to a signpost once the group runs its own site | Skeleton, entry states: his | LOW | States are HIS |
| Anti-feature | A group inside a site listed automatically | Privacy; G1 | | LANE REC: opt-in per group; the site's entry carries "Part of" / "Has groups" |
| Anti-feature | Entries for people | Directory constraint 5 (authority not recorded in the sweep) | | |
| Anti-feature | Nesting entries | Directory constraint 4 (authority not recorded) | | Links only |

Open, his: organisation as its own record or a Group (G13), the entry states, garden first, the garden's name. Web3 off: OFF-OK.

### 4.11 Public pages shared between sites

| | Item | Why | Complexity | Notes |
|---|---|---|---|---|
| Table stakes | A site lists the pages a signed-out visitor can read, nothing else | A18; FED-01 | MED | |
| Table stakes | Citing another site names that site | FED-01 | HIGH | A hub cannot cite another site's vectors without new work (`federation-and-hubs.md`) |
| Differentiator | Events published outward | Lead's view | HIGH | |
| Differentiator | Hub pull and a shared public pair, both feeding one hub | Lead's recommendation, not ruled | HIGH | Hub owners and hosting offers are riffs, not rules |
| Anti-feature | Private pages crossing a site boundary, ever | A18 | | |
| Anti-feature | A central registry | Lead's view: sites name hubs, hubs name sites | | |

Web3 off: OFF-OK.

---

## 5. THE MATRIX: six groups against the columns

Level: **[site]** or **[group]** tagged in the cell where it matters. Read every cell as that group's template default in the end state. A group may switch anything on or off (U8).

### 5.1 What the group does

| Group | Library | Events | Decisions (consensus / vote) | Fund | Payment votes | Small-payment allowance |
|---|---|---|---|---|---|---|
| **Co-op house** [group] | ON (rules, minutes, repairs) | ON (meetings, work days) | ON consensus (D6 house default); vote SWITCH | ON, NEEDS web3 (shared costs, repairs reserve) | ON with the fund: every payment needs an agreed decision and an amount (D17) | SWITCH (off, $0); template may ship on for groceries or supplies (his to review) |
| **Market vendor** [group] inside market [site] | ON (small: certificates, notes) | ON (market days) | SWITCH at vendor level; ON at market council [site] | SWITCH (rare for a vendor); ON at the market [site] | SWITCH, NEEDS fund | SWITCH |
| **Maker space studio** [group] in space [site] | ON (manuals, safety, notes) | ON (classes, open nights) | ON consensus per studio; space-wide decisions [site] | ON per studio and for the space | ON | SWITCH (off); natural to ship on for consumables (his to review) |
| **Meetup chapter** [group] in network [site] | ON (first evening, notes, what we paid for) | ON, central (one calendar plus each chapter's own) | ON light, organisers only | ON small ("Evening costs" and "Shared costs"); NEEDS web3 | ON with the fund | SWITCH (off); natural to ship on for room and refreshments (his review, `MEETUP-DEFAULTS-1120.md:59`) |
| **Online guild** [site], working groups [group] | ON (handbook, playbooks) | ON | ON consensus and votes; strategy stored as data (D15) | ON; may connect an existing Safe | ON | SWITCH (off) |
| **Giving project** [group] | ON (impact notes, receipts) | ON | ON consensus | ON (money the team controls) | ON | SWITCH (off) |

### 5.2 What it offers, who it is, who sees it

| Group | Shop / market | Bounty board | Funding round: is a project in one | Funding round: runs one | Directory entry | Public pages shared | Roles needed |
|---|---|---|---|---|---|---|---|
| **Co-op house** | SWITCH (rarely) | SWITCH (chores, repairs) | SWITCH (the co-op, not the house, if at all) | SWITCH [site level, for the umbrella] | Not listed by default; the co-op as an organisation can opt in | Few: a join page; everything else group-only (G3) | member, organiser (Group Manager), signer, secretary label, delegate to umbrella |
| **Market vendor** | ON (listing; payment is his) | SWITCH | SWITCH | SWITCH at market [site] (a market micro-grant) | Optional; the market entry carries "Has groups" | ON, the main point: vendor page, market days | vendor owner, vendor helper, market manager [site], council member [site] |
| **Maker space studio** | SWITCH (selling work, classes) | ON (maintenance, clean-up) | SWITCH (equipment campaign) | SWITCH [site] | The space is listed; studios opt in | ON: class list, events, open-night info | member, studio lead, steward or keyholder, certified-for-X, treasurer, signers |
| **Meetup chapter** | SWITCH (rarely) | SWITCH ("help wanted") | SWITCH (chapter as a project, as ReFi local nodes did) | SWITCH [site] | ON: network as Network entry, each chapter as Local group (own entry because it is a group of people) | ON: events across chapters; the network's public pages | member, chapter organiser, event helper, network steward [site] |
| **Online guild** | ON (services, escrow), real money: his | ON (the core) | ON (the guild as a project) | SWITCH [site] | ON: Working group or Organisation; "How it is set up" optional | ON: handbook, portfolio | member, steward, function role, escrow signer, appointer; guild's own tree |
| **Giving project** | SWITCH | SWITCH (volunteer tasks) | ON (the point) | SWITCH [site] | ON: Local group or Organisation, "Funded by" | ON: project page, updates | lead, member, signer, supporter who reads public updates |

### 5.3 Spot checks in the same columns

| Group | Library | Events | Decisions | Fund | Shop | Bounty | Round | Directory | Public pages | Roles |
|---|---|---|---|---|---|---|---|---|---|---|
| **Gathering** | ON (kept as record after) | ON with sessions | ON, organisers | ON (budget) | LINK (tickets) | SWITCH (volunteer tasks) | SWITCH | ON while running | ON (programme, speakers) | organiser team, speaker, volunteer lead, attendee; group lifecycle (closes) |
| **Tool library** | ON ("Guides", not "Library") | ON (open hours, repair nights) | ON light | SWITCH, small | LINK (catalogue) | ON (repairs) | SWITCH | ON | ON (hours, catalogue link) | member, shift lead, keyholder |
| **Anonymous fellowship** | ON (group's own records) | ON (meeting list) | ON consensus ("group conscience") | SWITCH, private and no outside money | off by choice | off by choice | off by choice (Tradition 7) | public meeting list only | meeting list only | secretary, treasurer, representative with terms; no identity beyond what the member chooses |

"Off by choice" means the fellowship's own text asks for it; the shape stays open (G8).

### 5.4 Each column: end state, as built, web3 off

| Column | End state (one line) | As built (sweep) | Web3 off | Rule status |
|---|---|---|---|---|
| Library | Per-group audience; sections from the template; cited answers | BUILT; per-kind suggestions need wiring | OFF-OK | G3 RULED |
| Events | One calendar plus group calendars; attendee audience rule | BUILT; audience rule needs a change | OFF-OK | MD:31 no ruler named |
| Decisions | Consensus record without a fund; later vote menu | DESIGNED; vote needs a fund (A3) | consensus OFF-OK; vote NEEDS-WEB3 | D1, D3-D7 RULED |
| Public record | Signed responses, one fingerprint | NOTHING ON FILE | NEEDS-WEB3 (see section 7) | D18 RULED |
| Fund | One per group, easy top-up | BUILT (alpha8), `flexible_group` only | NEEDS-WEB3 | F1, F2, F13 RULED |
| Payment votes | One door, amount and purpose | two paths BUILT, neither linked (A10) | NEEDS-WEB3 | D17, F9 RULED; one way HIS |
| Small-payment allowance | Group rule, off at $0 | DESIGNED; refusal branch paused | NEEDS-WEB3 | F24 RULED |
| Shop / market | Switch, per group | NOTHING ON FILE | listing OFF-OK | his: no tab on every group |
| Bounty board | Switch, tasks with acceptance | NOTHING ON FILE | tasks OFF-OK; payout NEEDS-WEB3 | no ruling |
| Round (project) | Public page and updates, link out | NOTHING ON FILE | OFF-OK page | F28 amended |
| Round (runs) | Pool, eligibility, batch payout | DESIGN ONLY | NEEDS-WEB3 and a chosen network | F28; rounds on our pages not ruled |
| Directory | Opt-in entries, states, claims | DESIGN ONLY (skeleton 11-24) | OFF-OK | N1 to N4 RULED; G13 and states HIS |
| Public pages shared | List of readable pages; hub pull or shared pair | spec only (FED-01) | OFF-OK | G6 RULED; hubs are riffs |
| Roles | Short set, renamed per kind; tokens mirror | Group roles BUILT; member hat queue BUILT (A5) | group roles OFF-OK; hats NEEDS-WEB3 | G1 RULED; source of truth HIS |

---

## 6. Feature dependencies

```
Group kind and template (HIS: one type or many)
    ├──requires──> feature switches per group (U8)
    │                  ├──> Shop (switch)      ──requires──> public pages + one way to spend (for payment)
    │                  ├──> Bounty board        ──requires──> roles + one way to spend (for payout)
    │                  └──> Fund tab            ──requires──> web3 on + fund
    └──requires──> per-kind wording (L9: mockup first)

Consensus decision (no fund)
    ├──requires──> roster + group rules (D3, D6)
    └──enhances──> Public record (D18) ──requires──> wallet sign-in + fee wallet + chain  [conflict with web3 off]

One way to spend ──requires──> amount on every payment (D17) ──requires──> decision link (A10)
    ├──requires──> signers/approvers (F8)
    ├──enhances──> Small-payment allowance (off, F24)
    └──enhances──> Bounty payout, Round payout, Expense reimbursement

Roles (group)
    └──mirrored by──> Hats (web3 on) ──requires──> member hat queue (A5) ──requires──> voting ready (A3)

Community Safe at set-up (F32) ──requires──> a chosen network (A12, F6)
    └──enables──> Funding round that we run (F28) ──also requires──> eligible members + pool

Public pages (A18) ──enables──> Directory "Has its own site" state ──enables──> Hubs and cross-site citing (FED-01)
Round participation (project) ──requires──> public page + updates (library)

Group audience (G3) ──conflicts──> Auto-listing a group in the directory
Fixed hat tree ──conflicts──> per-kind role structure (his note)
```

**Dependency notes**
- **Decisions require roster and rules, not a fund.** That is why consensus is the first thing every kind needs, and the only one that is table stakes for all six at once.
- **One way to spend sits under three features** (bounty payout, round payout, expense reimbursement). Settling it first saves rework in all three.
- **The public record is the only feature that pulls web3 into the consensus path.** Everything else about decisions works on a site with web3 off.
- **Directory and public pages share one dependency**: what a group makes public is its own choice (G3), and an entry only points at it.

---

## 7. Gaps and conflicts flagged, not resolved

1. **D18 versus web3 off.** The public record is defined with members signing "with their sign-in wallet" and a fingerprint paid by the fee wallet. A site with web3 off has no wallet sign-in (S9 says the sign-in service is the only sign-in only where funds and decisions are on) and no chain. A house, a market vendor or a fellowship on such a site still needs decisions. Whether the record is then plain and untamper-evident, or tamper-evident by another route, or simply a web3-on feature, is not decided here. The phase on the public record has to name which. (The fee wallet exists for every site today, A14, but nothing signs without a member wallet.)
2. **Anonymity versus D18 and S9.** A fellowship's text asks for anonymity; wallet sign-in from the first session and public signer history do not fit. G8 says never exclude, so the question is what shape would fit, not whether it is allowed.
3. **Who may see a vendor's records.** G1 asks for narrowed site roles; a market manager needs enough to run the market. The role that does this is not defined.
4. **"Supporter" role for a giving project.** Not on file; adding one is a roles decision.
5. **Group lifecycle** (a gathering closes): no design on file.
6. **Per-group switches and the Open Social group type.** The hooks exist (A2) but nothing of ours implements them; whether switches are config or a type is the kinds question, his.
7. **F14 and W1** stay unpicked here (wallet words in a guild's labels).

---

## 8. Dependency order and the web3-off floor (replaces "MVP"; no cut list)

This milestone writes decisions, not code, and the owner asked for the end state, not stepping stones. Read this as the order decisions must be made in, not what to ship first.

**Floor that must hold on a site with web3 off (A9):** kinds and templates, group roles, library, events, consensus decisions, public pages, directory entries, shop listing as a page, bounty board as tasks, round participation as a page. Every group kind has a coherent site at that floor. Funds, payment votes, the allowance, the public chain record, round receipts, round running and role tokens sit above it.

**Decision order (LANE REC):**
1. Group kinds and templates, with per-group switches (everything else is a switch on it).
2. Roles: the short set, per-kind wording, the term-limited and claimable variants, and where tokens mirror.
3. One way to spend with D17 and the allowance (it sits under bounty, rounds, reimbursement).
4. Decisions without a fund, and the public record question from section 7.
5. Community Safe at set-up and the handover ladder (F32).
6. Funding rounds: project participation first (a page), running a round after the network choice.
7. Directory and organisation record.
8. Sharing public pages.
9. Paper test against the six and the three spot checks.

### Feature prioritisation matrix (dependency tiers, not cuts)

| Feature | User value | Cost | Tier |
|---|---|---|---|
| Kinds, templates, switches | HIGH | MED | P1: everything depends on it |
| Consensus without a fund | HIGH | MED | P1: all six need it |
| Group roles, per-kind wording | HIGH | LOW-MED | P1 |
| One way to spend, amount on every payment | HIGH | MED | P1 for money |
| Small-payment allowance (off) | MED | MED | P2 |
| Public record (D18) | HIGH | HIGH | P2: blocked by the web3-off question |
| Round participation as a page | MED | LOW | P2 |
| Directory entries | MED | MED | P2 |
| Public pages shared | MED | HIGH | P3: after directory |
| Bounty board | MED (guild, maker) | MED | P3: switch |
| Shop | MED (vendor, guild) | HIGH (payment) | P3: his call on payment |
| Running a round | MED | HIGH | P3: network and pool |
| Role tokens mirror | MED | HIGH | P3 |
| Group lifecycle (gathering) | LOW-MED | MED | P3 |

---

## 9. Competitor feature analysis

| Feature | Open Collective | Loomio | Circle / Mighty / Discourse | Hats / RaidGuild / Colony | Giveth / Octant / Gitcoin | Our approach (LANE REC) |
|---|---|---|---|---|---|---|
| Kind of group | One Collective plus Project and Event; hosts | One Group plus subgroups | One space type that sets the feature | Tree per organisation | Project | One group, kind from template, switches |
| Roles | Admin, Core, Accountant, Contributor, Submitter | Admin, member | Per-space host and moderator, renamable | Tokens in a tree; claimable | Owner, verifier, donor | Short set, renamed per kind, tokens mirror |
| Decisions | Expense approval only | Rich menu, no money | Polls (Circle, Discourse) | Votes on chain | Forum plus Snapshot | Consensus first, no fund needed |
| Fund | Host-held | None | None | Safe and Moloch | Platform-held | Group-held, host never holds (F13) |
| Payment | Submit, approve, host pays | None | None | Vote then execute | Platform donation | One path with amount and purpose |
| Rounds | None | None | None | Hats-gated rounds possible | Core feature | Project page now; running one later, real money |
| Directory | Hosts list collectives | None | Space directory | Tools list | Project directory | Own directory, opt-in, plain kinds |
| Privacy | Public budgets | Four levels per subgroup | Public, Private, Secret | Public chain | Public by design | Private by default for houses (G1, G3) |

---

## 10. Sources

**VERIFIED (page fetched this session; the seam rates a single web fetch LOW, so treat as primary but unreplicated)**
- Open Collective terminology: https://docs.opencollective.com/help/about/terminology
- Open Collective how it works: https://opencollective.com/how-it-works
- Open Collective fiscal hosts: https://docs.opencollective.com/help/fiscal-hosts/fiscal-hosts.md
- Loomio subgroups: https://www.loomio.com/docs/en/user_manual/groups/subgroups
- Loomio proposal and poll types (names only): https://www.loomio.com/docs/en/user_manual/polls/proposal_types
- Hats Protocol overview: https://docs.hatsprotocol.xyz/for-developers/hats-protocol-overview
- RaidGuild handbook, DAO roles: https://handbook.raidguild.org/docs/dao-operations/dao-roles
- Hats Baal shamans: https://github.com/Hats-Protocol/hats-baal-shamans
- Colony permissions: https://docs.colony.io/colonynetwork/tldr/permissions
- Circle spaces and space groups: https://api.circle.so/get-started/concepts/spaces-and-space-groups
- Mighty Networks space host and moderator permissions: https://docs.mightynetworks.com/for-hosts/admin-and-moderation/what-permissions-do-space-hosts-and-space-moderators-have
- Discourse category security permissions (community help thread): https://meta.discourse.org/t/category-security-permissions/371929
- Karma GAP docs: https://docs.gap.karmahq.xyz/
- A.A. Twelve Traditions (short form): https://www.aa.org/the-twelve-traditions

**UNVERIFIED (search summaries only, or a fetch that failed)**
- Meetup Pro roles: https://help.meetup.com/hc/en-us/articles/39428380107789 (search result, not opened); GDG guide on Meetup roles (third party)
- pretix teams: https://docs.pretix.eu/en/latest/user/organizers/teams.html; pretalx organisers: https://docs.pretalx.org/user/organisers/
- Aragon OSx permissions: https://docs.aragon.org/osx-contracts/1.x/core/permissions/ (fetch returned 404; search summary only)
- Hats trees, admin, eligibility and toggle modules (search summaries of docs.hatsprotocol.xyz and hats.mirror.xyz); DAOhaus and Moloch shares, loot, ragequit (search summaries)
- Nexudus, Spacebring, Zipper (makerspace); myTurn, Lend Engine (tool libraries); Marketspread, ConventionForce (market management): vendor marketing pages via search
- Colony reputation per domain and decay (search); Karma GAP integrations with Giveth, Pokt and Livepeer (search)
- Loomio nesting depth: not stated on the page read; a forum thread asks the question and was not opened

**Earlier work in this repo (read this session; their own URLs were not re-fetched)**
- `.planning/workstreams/architecture/MILESTONE-BRIEF.md`, `MILESTONE-ASSUMPTIONS.md` (section 1 rulings), `SOURCES-SWEEP-1124.md`
- `.planning/gtm/package/COMMUNITY-LADDER-1112.md`
- `.planning/research/regen-1124/directory-skeleton.md`, `qf-round-options.md` (11-24), `federation-and-hubs.md`
- `~/Code/localnodes/lead-handoff/MEETUP-DEFAULTS-1120.md`, `DONATION-COMMUNITIES-1120.md` (11-20), `laptop-memory-1124/architecture-for-all-group-kinds.md`
- `.planning/todos/pending/2026-11-12-umbrella-community-and-market.md`, `2026-11-06-explore-anonymous-fellowships.md`; `.planning/workstreams/v4/phases/25-group-governance-snapshot-zodiac-hats/25-RULINGS-1108.md:77`
- RULINGS-REGISTER rows W19, W20 (grep only)

**Not checked:** the RaidGuild live Hats tree (the owner's figure of 98 hats); whether Open Collective lets a collective leave its host; Loomio nesting depth; any code, since the lane may not run any.

---
*Feature research for: kinds of group, roles and per-group features (architecture workstream, A1.0)*
*Researched: 2026-11-24*
