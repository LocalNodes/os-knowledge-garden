# Directory skeleton (draft)

Drafted 2026-11-24 from a read-only pull of three public Regen Coordination repos (regen-coordination-os, knowledge-commons, org-os-template, all at HEAD on 2026-11-24), checked against our 94-row `source-list.md`. Nothing was built, published or sent. The Greenpill feed and the daoURI standard (ERC-4824) were used only to compare field names. Nothing was copied from either.

Two words used throughout:
- An **entry** is one record in the directory.
- **Upstream** means the Regen Coordination files this draft starts from.

---

## A. Summary

1. **Upstream is four separate vocabularies, not one.**
   - (a) The **Regen Toolkit ontology** (`data/ontology/*.yaml`): 19 entity types, 26 relationship types and 9 classification layers. It is a schema only, with 0 typed instances.
   - (b) The **ecosystem map and node files**: 5 networks, 6 partners, a 14-box diagram with 13 links, 14 node rows in 3 node files, 4 governing partners plus 7 "implementation nodes" in MEMBERS.md, and 19 nodes in `data/nodes.yaml` across 8 node types.
   - (c) The **Knowledge Commons ontology**, version `0.1.0-draft.2`, marked "unratified". It enables 3 classes (Article, Source, Claim) and has 0 predicates. A separate proposal proposes 11 classes and 12 relation groups (proposal only, not ratified), including Organization, Tool and Place.
   - (d) The **Org-OS federation data**: a 10-value organisation-type list, 6 peer files naming 29 peers, and a demo map of 9 nodes and 10 links in 3 link kinds.
2. **How current it is.**
   - Map, members list and node registry: last changed 2026-03-06. Node files: 2026-02-24 (their own text says 2026-02-20).
   - Toolkit ontology: 2026-04-24. Knowledge Commons ontology code: 2026-09-10. Its status note: 2026-10-30. Federation peer data was fetched 2026-07-19.
   - Several entries disagree with Greenpill's own live list (Asia, Milwaukee, the Bahia hubs), and three of the repos they link to are private.
3. **Licences**, quoted from each repo's LICENSE:
   - regen-coordination-os: "MIT License … Copyright (c) 2026 Organizational OS Contributors"
   - org-os-template: "MIT License … Copyright (c) 2026 Organizational OS Contributors"
   - knowledge-commons: "MIT License … Copyright (c) 2026 jwalkingjew"
4. **Files with a different notice.**
   - `regen-coordination-os/packages/regen-toolkit/` has an MIT LICENSE ("Copyright (c) 2024 Regen Toolkit") but its README says "This work is licensed under … CC BY-SA 4.0". That is two conflicting statements in one folder.
   - Six `skills/*/LICENSE.txt` folders in regen-coordination-os, and five in org-os-template, are Apache-2.0.
   - The rest of the nested licence files and package.json fields say MIT.
   - None of the four ontology YAMLs or the map files carry their own notice, so the repo-wide MIT covers them.
5. **Reusable as is:**
   - the node list, as a seed list of about 20 organisation names with "part of" links;
   - the status words (active, bootstrapping, to-verify, planned);
   - the tagging axes (by domain, by network, by region, by status);
   - three ideas from the Knowledge Commons proposal: a reuse status (unknown, permission-required, permitted), "identity evidence" before merging look-alikes, and an "uncertainties" list.
6. **Not reusable as is:**
   - 14 of the 19 Toolkit types describe knowledge (concept, practice, claim and so on), not organisations.
   - Almost every upstream label is insider jargon.
   - The diagram draws Regen Coordination as the parent of the networks.
   - Upstream rows carry personal names and handles.
   - Roughly a fifth of the upstream terms carry over to a public directory, and all of them need new labels.

---

## B. Upstream types and relationships

"Instances" means records of that type in the upstream repos on 2026-11-24, counted by script. "Schema only" means the type is defined but nothing in the repos is typed as it.

### B1. Regen Toolkit entity types (`regen-toolkit-entities.yaml`, 19 types)

| Upstream name | Their definition (paraphrased) | Instances | Decision | Plain label |
|---|---|---|---|---|
| concept | An idea or term used to describe the world | 0 (schema only) | drop (belongs in the garden's articles) | — |
| person | One human with roles and responsibility | 0 (but MEMBERS.md lists 5 named council members) | drop (constraint 5) | — |
| group | People acting together; subtypes organisation, team, network, community, working group | 0 typed; 19 nodes in nodes.yaml act as groups | keep, split into kinds (see C) | Network / Local group / Working group / Organisation |
| place | A location that matters ecologically, socially or for operations; subtypes bioregion, city, territory, local node, digital space | 0 typed; 14 free-text locations in nodes.yaml | keep as a field, not a kind | Where |
| gathering | A one-off event in time and place | 0 (72-line events.yaml exists) | drop as a kind; fold into "what they offer" | Events |
| practice | Something a group does again and again | 0 | drop | — |
| pattern | A reusable lesson drawn from several practices | 0 | drop | — |
| protocol | A set of rules for coordinating | 0 | merge into Tool where it is software or a standard | Tool |
| playbook | A how-to guide for using a protocol or pattern | 0 | drop as a kind; a playbook collection is a Library | Library |
| mechanism | A system that shapes behaviour, e.g. a funding method | 0 | drop as a kind; use as a theme ("ways to share out money") | Theme |
| tool | A platform or instrument people use | 0 | keep | Tool |
| framework | A mental model | 0 | drop | — |
| case_study | A documented real example | 0 | drop | — |
| story | A narrative of what happened or might | 0 | drop | — |
| question | An open unknown | 0 | drop | — |
| claim | An assertion | 0 | drop | — |
| evidence | Data that supports or challenges a claim | 0 | drop as a kind; keep the idea as "Where we got this" | Where we got this |
| artifact | A made object: article, document, dataset, map, media, codebase | 0 | keep, split into Library and Publication | Library / Book, podcast or newsletter |
| resource | A broad wrapper, "use only when necessary" | 0 | drop | — |

### B2. Regen Toolkit relationship types (`regen-toolkit-relationships.yaml`, 26 types in 5 groups)

| Upstream name (group) | Their definition (paraphrased) | Instances | Decision | Plain label |
|---|---|---|---|---|
| is_a (structural) | X is a type of Y | 0 | drop (the kind field does this) | — |
| part_of (structural) | X is part of Y | 0 typed; 19 `network:` fields in nodes.yaml, 13 links in the diagram | keep | Part of |
| instance_of (structural) | X is an example of type Y | 0 | drop | — |
| related_to (structural) | A generic fallback link | 0 | merge into "Works with", but only when a source names the partnership | Works with |
| broader / narrower (structural, 2 types) | Taxonomy up and down | 0 | drop (used only for themes, hidden) | — |
| practiced_by | Practice done by a group | 0 | drop | — |
| practiced_in | Practice done in a place | 0 | drop | — |
| aggregates_into / suggests (2 types) | Practices to patterns and back | 0 | drop | — |
| implemented_by | A protocol or mechanism carried out by a group or tool | 0 | merge into "Made by" | Made by |
| builds_on | One pattern or framework extends another | 0 | merge into "Built on" for tools only (Gardens builds on Allo) | Built on (shown under Uses) |
| documents | A case study describes a practice | 0 | drop | — |
| about / supports / opposes / informs / generates (discourse, 5 types) | Argument structure | 0 | drop | — |
| uses_tool (operational) | A group uses a tool | 0 | keep | Uses |
| governed_by (operational) | Who decides over X | 0 | merge into "Run by" | Run by |
| funded_by (operational) | Who pays for X | 0 typed; 6 fund-to-node links in funds.yaml | keep | Funded by / Funds |
| depends_on (operational) | X needs Y | 0 | merge into Uses | Uses |
| serves_function (operational) | What job X does | 0 | drop as a link; becomes "what they offer" | What they offer |
| creates_capital / depends_on (capital) / impacts (capital) (3 types) | Links to the "8 forms of capital" | 0 | drop | — |

The same file has 9 classification layers. They are attributes, not types: domain, function, audience, maturity, scale, context, tech surface, stage, and 8 forms of capital. Section F covers them.

### B3. Knowledge Commons classes and relations

Source: `packages/ontology` (code, `0.1.0-draft.2`, "unratified") and `docs/ontology/v1-candidate.md` (the proposal, "proposed, not pinned").

| Upstream name | Their definition (paraphrased) | Instances | Decision | Plain label |
|---|---|---|---|---|
| Article (enabled) | An attributed explanation or synthesis | 2 pilot review objects | drop for the directory; it is the garden's article type, and constraint 2 forbids orgs as articles | — |
| Source (enabled) | A captured copy of an outside page, not an endorsement | 2 pilot objects | keep the idea as "Where we got this" (link and date; we store no copies) | Where we got this |
| Claim (enabled) | A statement with attribution, dates and evidence; planned, reported, observed or disputed | 10 pilot objects | drop as a kind; keep "planned vs reported" as a habit when writing descriptions | — |
| Playbook, Pattern, CaseStudy (proposed) | Guides, abstractions, real interventions | 0 | drop | — |
| Organization (proposed) | Needs a kind, a description and identity evidence; network, chapter, local node, DAO, nonprofit and informal group are subtypes | 0 | keep; it is the core of our entry | Entry (kind varies) |
| Person (proposed) | Public, relevant attribution only | 0 | drop (constraint 5) | — |
| Tool (proposed) | Needs a kind, purpose, address and version; protocol is a subtype | 0 | keep | Tool |
| FundingMechanism (proposed) | A method of sharing out money, kept apart from single awards | 0 | drop as a kind; becomes a theme | Theme |
| Place (proposed) | Bioregion is a subtype; a shape on the map is optional | 0 | keep as a field | Where |
| implements / documents / exemplifies (proposed relations) | An org uses a pattern; an article describes X; a case shows a pattern | 0 | merge "implements a Tool" into Uses; drop the rest | Uses |
| funds (proposed, with mechanism, amount, date) | An org pays an org or a case | 0 | keep, without amounts | Funds |
| uses (proposed) | Uses a tool | 0 | keep | Uses |
| locatedIn (proposed) | An org is in a place | 0 | keep as the Where field | Where |
| cites / supports / contradicts / context (proposed evidence relations) | Evidence to a source | 0 | drop | — |
| derivedFrom / adaptedBy (proposed) | Made from an earlier resource | 0 | keep for forks only (Cookie Jar moved; ReFi sites built from one template) | Built on |
| supersedes (proposed) | Replaces an earlier thing | 0 | keep | Was / Now called |
| downstreamOf (proposed) | Depends on, with a stated kind | 0 | merge into Uses | Uses |
| relatedTo (proposed) | Symmetric association, with an explanation | 0 | keep as "Works with", only when a source states the tie | Works with |
| broaderThan (proposed) | Topic hierarchy | 0 | keep hidden, for themes | — |

The Geo space "Knowledge Commons" has 18 types as of 2026-08-31: Agent, Environment, Resource, Knowledge, Event, Topic, Funding structure, Bioregion, Person, Organization, Claim, Article, Evidence, Pattern, Protocol, Playbook, Network, Tool. Per-type instance counts are not in the repo. Only Organization, Network, Tool and Bioregion matter here, and they map as above. Its Person type still carries a test description about baseball, which shows it is not finished.

### B4. Node types and Org-OS federation terms

| Upstream name | Their definition (paraphrased) | Instances | Decision | Plain label |
|---|---|---|---|---|
| umbrella (nodes.yaml) | A network that holds chapters | 3 (Greenpill, Green Brazil, Bloom) | keep | Network |
| chapter (nodes.yaml) | A local branch of a network | 5 | keep | Local group |
| local-node (nodes.yaml) | A local ReFi or Regen Coordination group | 4 | merge with chapter | Local group |
| hub (nodes.yaml) | A city hub inside Green Brazil | 3 | merge with chapter | Local group |
| regional (nodes.yaml) | Groups several local nodes in a region | 1 (ReFi Mediterranean) | merge into Network (a small network of like groups, per constraint 4) | Network |
| program-node | A funding programme | 1 (Regenerant Catalunya) | merge into Fund | Fund |
| resource-node | A collection of guides | 1 (Local ReFi Toolkit) | merge into Library | Library |
| product-node | A software product built by a co-op | 1 (Coop) | merge into Tool | Tool |
| articulation org / governing partner / invited governing partner (MEMBERS.md roles) | Networks that take part in the council's governance | 4 | keep as a relationship | Member of |
| service provider / MOU / collaboration (map partner table) | Outside groups that help a network | 6 | merge | Works with |
| identity.type (federation schema): DAO, Cooperative, Foundation, Project, LocalNode, PersonalNode, RegionalNode, Hub, Network, Other | The legal or social form of an org | 10 values; 3 used in the demo map | keep as the hidden mapping for "How it is set up" (optional) | How it is set up |
| map node kinds: instance, frontier, source, ecosystem | How far a peer is from the reporting org | 9 demo nodes | drop (each org's own view, not a public fact) | — |
| map edge kinds: downstream, frontier, provenance | Template to fork, known peer, data feed | 10 demo links | drop | — |
| peers (frontier files) | Repos an org says it links to | 29 across 6 files, mostly personal repo addresses | drop as links; use as leads only | — |

---

## C. Entry kinds (9)

**Basis for kind.** Kind says what a thing is. What it does goes into filters: funds others, holds a library, runs events. That is why "funder" is not a kind. Gitcoin is an Organisation that funds others. Octant is a Fund.

**Rule for what gets its own entry.** A thing gets its own entry if any one of these is true:
- (a) it is a group of people;
- (b) more than one listed organisation uses it or shelves it;
- (c) its writing is under an open licence that its parent's writing is not;
- (d) it has no parent organisation in the directory.

Anything else is a line under its parent's "What they offer". Applied to the 94 rows, this gives about 70 entries. The other 24 rows become offers on another entry: Gitcoin's forum, directory and old repo; Greenpill's library page, newsletter and 7 books; Tech & Sun as Greenpill Nigeria's round; and so on.

| Kind (plain label) | Plain definition | Two real examples (source-list row) |
|---|---|---|
| Network | An umbrella of like groups, or a small regional cluster of them, that share a name and a way of working | Greenpill Network (1); ReFi DAO (4) |
| Local group | A group tied to a town, city or country that belongs to a network, or works alone in a place | Greenpill Kenya (20); ReFi Barcelona (37) |
| Working group | A team inside a network organised around a skill rather than a place (they call it a guild) | Greenpill Dev Guild (34); GreenSci (36) |
| Organisation | A stand-alone body: nonprofit, co-op, company, lab or online organisation | Metagov (11); Bread Cooperative (69) |
| Fund | A named pot of money or grant round that someone runs | Localism Fund (75); Octant (73) |
| Tool | Software, an app or a shared standard that groups use | Gardens (60); Hypercerts (61) |
| Library | A collection of guides, notes or articles meant for others to learn from | Local ReFi Toolkit (45); Network Nations Knowledge Garden (55) |
| Book, podcast or newsletter | One published work or series, shown with its format | Plurality (91); The Greenpill Podcast (93) |
| Forum | An online discussion place that several groups share | Regen Coordination Hub (3); Gitcoin governance forum (15). Under rule (b) Gitcoin's forum becomes an offer on Gitcoin, so the Hub is the only clean example. |

---

## D. Entry fields

Where a field's value comes from:
- **Upstream** names the field in their files: nodes.yaml (NY), Knowledge Commons proposal (KC), federation manifest (FM).
- **daoURI** names an ERC-4824 field.
- **Ours** means we create it.

| Field | Plain label | Req? | Where the value comes from | Notes |
|---|---|---|---|---|
| name | Name | required | NY `name`; daoURI `name` | The org's own spelling |
| other_names | Also known as | optional | ours | Renames and short forms (GreenSofa, "Greenpill TO") |
| kind | Kind | required | ours; hidden map to NY `type`, KC `organizationKind`, FM `identity.type` | One of the 9 in C |
| format | Format | required for "Book, podcast or newsletter" | ours | book, podcast, newsletter, video series |
| state | Listing | required | ours | Listed / Claimed / Has its own site |
| about | About | required | ours (Listed); the org's own words once Claimed; daoURI `description` only if they publish one and claim the entry | 1–3 sentences, never copied |
| about_by | Written by | required | ours | "Written by the directory" or "Written by them" |
| where | Where | optional | NY `location` (free text); ours as country, region, city | Also allows "Online" and "Spread out" |
| links | Links | required (at least 1) | NY `website`, `repo`; ours | Main site, socials, code |
| offers | What they offer | optional | ours; daoURI `proposalsURI` becomes "How they decide (records)", `activityLogURI` becomes "Updates", `governanceURI` becomes "Their rules", `contractsRegistryURI` becomes "Onchain accounts", `membersURI` becomes a link only, never copied | Typed lines: Library, Events, Fund, Tools, Forum, Podcast, Newsletter, Grants they give |
| reuse | Can I reuse their writing? | required | ours; hidden map to KC `publicUseBoundary.reuseStatus` | Open licence / Ask first / Mixed (item by item) / Not stated |
| licence_line | What they say | optional | ours (a short quote of their licence line, with the place we saw it) | e.g. "CC BY-SA 4.0", "All rights reserved" |
| activity | Active? | required | NY `status`; ours | Active / Quiet / Inactive / Not known, plus the newest dated item we saw |
| last_checked | Last checked | required | ours; KC `retrievedAt` | One date for the whole entry |
| sources | Where we got this | required for Listed | ours; KC `sourceRefs` | Addresses plus the date read |
| doubts | Not yet confirmed | optional | KC `uncertainties` | Shown plainly on the entry |
| themes | Themes | optional | ours, drawn from F | Up to 3 |
| relationships | Connections | optional | see E | Each with a source |
| contact | How to reach them | optional | only a contact the org itself publishes (form, team address, forum) | No personal names or handles |
| claimed_by | Looked after by | required for Claimed | ours | The org's name and a role ("their team"), not a person |
| claim_proof | How we checked | required for Claimed | ours | e.g. a link back from their site, or an email from their domain |
| claimed_on | Claimed on | required for Claimed | ours | Date |
| own_site | Their own site | required for Has its own site | ours | Link to their community site |
| hidden_map | — (not shown) | optional | upstream ids (NY `id`, Geo entity id, FM `type`) | For syncing later; never displayed |

**What each state requires.**

| State | Required on top of name, kind, state, about, about_by, links, reuse, activity, last_checked |
|---|---|
| Listed (we wrote it from public sources) | sources (at least 1) |
| Claimed (someone from the org has taken it over) | claimed_by, claim_proof, claimed_on. Sources become optional, because they are now the source. |
| Has its own site (they run a community site) | everything in Claimed, plus own_site. The entry shrinks to a signpost: about, where, own_site and connections. |

---

## E. Relationships between entries (8)

Each relationship needs a source, the same as an entry does.

| Relationship (plain label, with the reverse) | Meaning | Upstream equivalent | Real example |
|---|---|---|---|
| Part of / Has groups | A local group or working group belongs to a network | Toolkit `part_of`; NY `network` field; diagram arrows | Greenpill Kenya is part of Greenpill Network |
| Member of / Members | A network or org has joined an alliance or council as an equal member | MEMBERS.md roles "articulation org", "governing partner" | Greenpill Network is a member of Regen Coordination |
| Funds / Funded by | Gave money, as stated by either side | Toolkit `funded_by`; KC `funds`; funds.yaml `node:` | Octant funds Greenpill Dev Guild (per Greenpill's home page) |
| Made by / Makes | Who built a tool, or wrote or produced a work | Toolkit `implemented_by` (loose); Greenpill feed has a project-to-guild field | Green Goods is made by Greenpill Dev Guild |
| Run by / Runs | Who looks after a fund, forum or library | Toolkit `governed_by` (loose) | Localism Fund is run by OpenCivics and Regen Coordination |
| Uses / Used by | An org relies on a tool; a tool builds on another | Toolkit `uses_tool`, `depends_on`, `builds_on`; KC `uses`, `downstreamOf` | Localism Fund uses Karma GAP; Gardens uses Allo Protocol |
| Works with | A partnership that both sides, or one public source, name | Map partner table ("service provider", "MOU"); KC `relatedTo` | Greenpill Network works with ReFi DAO (Greenpill's partner list) |
| Was / Now called | A rename or a replacement | KC `supersedes` | Uncommons was Greenpill CN |

"Chapter of" is shown as "Part of". The directory never nests entries (constraint 4). A network page just lists its "Has groups" links.

---

## F. Filters a visitor would use

| Filter (plain label) | Values a reader sees | Hidden upstream vocabulary it is drawn from |
|---|---|---|
| What kind | the 9 kinds in C | NY `type`; KC `organizationKind` subtypes; FM `identity.type` |
| Where | Country, then city; plus "Online" and "Spread out" | NY `location`; map "by region" tags; Toolkit place subtypes; Toolkit `context` (urban, rural, online, hybrid) |
| Themes | Nature and land, Farming and food, Waste and clean-ups, Community money, Funding public goods, Local decision-making, Learning, Technology | Map "by domain" (regenerative-finance, waste-management, agroforestry, local-governance); Toolkit `domain` (ecological, social, economic, governance, technical, cultural, legal, educational); KC `topics` |
| What they offer | Library, Events, Grants they give, Tools they make, Forum, Podcast, Newsletter | RC OS registries (events, funds, channels, funding-opportunities); Toolkit `function` |
| Network | the Network entries | Map "by network" tags; NY `network` |
| Active? | Active, Quiet, Inactive, Not known | Map "by status" (active, bootstrapping, to-verify, planned); MEMBERS key (Active, Bootstrapping, Inactive >60 days, Observer) |
| Can I reuse their writing? | Open licence, Ask first, Mixed, Not stated | KC `reuseStatus` (permitted, permission-required, unknown) |
| Listing | Listed, Claimed, Has its own site | ours (no upstream term) |

Not used as filters: the Toolkit's audience, maturity, scale, tech surface, stage and 8 forms of capital. Upstream fills none of them for any organisation, and their labels do not translate into plain words without loss.

---

## G. Paper test: 12 entries

The records are compact. "—" means there is no honest value.

**1. A network with chapters: Greenpill Network**
- Kind: Network · Listing: Listed · Where: Spread out (worldwide) · Active? Active (site changed 2026-11-22)
- About: A worldwide network of local groups and working groups that use web tools to fund and organise public-good work.
- Links: greenpill.network · Offers: Library (books), Podcast (own entry), Newsletter, Events (chapter calendars)
- Reuse: Not stated ("© 2026 Greenpill Network") · Last checked: 2026-11-23
- Connections: Has groups: 18 local groups and 3 working groups. Member of Regen Coordination. Works with ReFi DAO, Bloom and others.
- Strain: Upstream lists 6 chapters; Greenpill's own feed lists 18, plus 3 working groups. We should follow the network's own public list and note when the two disagree. Seven books sit inside "Library" as offers but each still needs a link, so "What they offer" must allow sub-items.

**2. A chapter without a page of its own: Greenpill Asia**
- Kind: Local group · Listing: Listed · Where: "Asia", which is a continent and not a place a reader can filter on · Active? Not known (upstream "active" as of 2026-02-20; no Greenpill page)
- About: — (no public page describes it in its own right)
- Links: — (none found) · Offers: — · Reuse: Not stated · Last checked: 2026-11-24
- Sources: regen-coordination-os `data/nodes.yaml` only
- Not yet confirmed: Missing from Greenpill's live list; may be another name for GreenSofa (Taiwan) or a planned group.
- Strain: It fails the required "Links" field. **Rule:** an entry with no link of its own is not published. It stays a draft until a second source appears. Not in our 94 rows; taken from upstream.

**3. A working group without a place: GreenSci**
- Kind: Working group · Where: Online · Listing: Listed · Active? Active per its page (no dates on the page)
- About: Greenpill's open-science team, which helps each local group propose one local science project.
- Links: greensci.pages.dev · Offers: Grants they give (via outside funders) · Reuse: Not stated ("© GreenSci · Greenpill Network")
- Connections: Part of Greenpill Network. Uses Gardens.
- Strain: Greenpill's own site has no page for it and its feed does not list it. "Part of" rests on GreenSci's own footer only. "Active?" has no date to show.

**4. A funder: Octant**
- Kind: Fund · Listing: Listed · Where: Online · Active? Active (code changed 2026-08-17)
- About: Pays public-good projects from the earnings on staked ETH; its users vote on how the money is split.
- Links: octant.build; code on GitHub · Offers: Grants they give · Reuse: Not stated (the site refused automated reading)
- Connections: Funds Greenpill Dev Guild. Run by Golem Foundation, which is not in our list. "Run by" points at a group with no entry.
- Strain: "Fund" or "Organisation"? We chose Fund because someone else runs it. The reuse field cannot be filled because the site blocks reading. "Run by" needs to allow a plain-text name when there is no entry to link.

**5. A tool: Gardens**
- Kind: Tool · Where: Online · Listing: Listed · Active? Active (2026-11-23)
- About: Lets a community pool money and steer it by support that grows the longer members hold it.
- Links: gardens.fund, docs, code · Reuse: Mixed (code GPL-3.0; docs not stated)
- Connections: Made by 1Hive (not in list). Uses Allo Protocol and Safe. Used by ReFi DAO and GreenSci.
- Strain: Reuse must separate code from writing. One value is not enough, so "Mixed" plus the licence line is the minimum.

**6. A library with an open licence: Local ReFi Toolkit**
- Kind: Library · Where: Online · Listing: Listed · Active? Quiet ("Last Updated: October 2025")
- About: How-to guides and case studies for starting and running a local group.
- Links: refidao.github.io/local-refi-toolkit · Reuse: Open licence ("License: CC BY-SA 4.0" on the site; the repo LICENSE is the software's MIT)
- Connections: Run by Regen Coordination. Part of ReFi DAO's work. Credits Ethereum Localism.
- Strain: The repo upstream links to is private, and the public copy sits under ReFi DAO. "Run by" and "Made by" both apply. This is the one case where we could quote text, and the skeleton has no field for "Excerpt we may show". Kept out on purpose; see I.

**7. A library under all rights reserved: Ethereum Localism Knowledge Garden**
- Not an entry under the rule in C: it is an offer on the **Ethereum Localism** entry.
  - Ethereum Localism: Kind Network? or Organisation? · Where: Spread out · Active? Active (2026-04-06)
  - About: A movement and website about using Ethereum tools for neighbourhood money, funding and decisions.
  - Offers: Library (knowledge garden), Book (own entry), Register of local groups
  - Reuse: Ask first ("© 2026 Ethereum Localism. All rights reserved.")
- Strain:
  - The kind is unclear. It is a movement and a website, not a body with members. We chose Organisation with doubt.
  - Its register of local groups is itself a directory we must not copy. Each group in it needs its own Listed entry, written from that group's own pages.
  - Licence is per entry, but an org can hold an open library and closed pages side by side, so "reuse" has to sit on each offer as well as on the entry.

**8. A book: Plurality**
- Kind: Book, podcast or newsletter · Format: Book · Listing: Listed · Active? Active (repo 2026-09-30)
- About: A book on technology that helps different groups govern and work together.
- Links: plurality.net, code repo · Reuse: Open licence ("released into the public domain under CC0")
- Connections: none stated by our sources
- Strain: A book has authors, and constraint 5 bars personal names unless they are an org's published contact. The entry has no honest "Made by", which reads oddly for a book. See I.

**9. A podcast: The Greenpill Podcast**
- Kind: Book, podcast or newsletter · Format: Podcast · Where: Online · Active? Active (latest episode 2026-11-05)
- About: Interviews on using crypto for public goods and repair work; also carries guest series from other groups.
- Links: RSS feed, Apple, YouTube · Reuse: Not stated (feed copyright empty)
- Connections: Made by Greenpill Network. Works with Network Nations Alliance and VDAO (guest series).
- Strain: The guest series are partly other groups' work. "Made by" needs to allow more than one maker. There are no transcripts, so "What they offer" has nothing to say about readable text.

**10. A forum: Regen Coordination Hub**
- Kind: Forum · Where: Online · Active? Quiet (1 new topic in 30 days; latest post 2026-11-19)
- About: A shared public discussion board for several regen networks.
- Links: hub.regencoordination.xyz · Reuse: Not stated (no terms page found)
- Connections: Run by Regen Coordination. Used by Greenpill, ReFi DAO, Regen Commons and Bloom.
- Strain: Posts belong to each author, so "Can I reuse" is never one value for a forum. Add a fixed note for this kind: "posts belong to their authors".

**11. An inactive chapter: Greenpill Denver**
- Kind: Local group · Where: Denver, USA · Listing: Listed · Active? Inactive (last noted activity March 2024)
- About: Greenpill's local group in Denver; no recent public activity found.
- Links: X account only · Reuse: Not stated · Connections: Part of Greenpill Network
- Strain: The only link is an X account, which is not readable as a page, so "Last checked" proves little. The entry has to make clear that a new group could start or claim it without implying the old one is still running.

**12. A group whose identity is in doubt: DeCentral Park**
- Kind: Local group? · Where: Brooklyn, New York (per one event page) · Listing: draft, not published · Active? Not known (event day given without a year)
- About: — (we cannot say what it is with confidence)
- Links: one Luma event page · Reuse: Not stated
- Sources: the Luma page; upstream `funds.yaml` and `initiatives.yaml` name "Decentral Park" as where an NYC local funding pilot's yield would go
- Not yet confirmed: The Brooklyn meetup and the group upstream names may be the same, or two different groups. The KC proposal says a matching name is not enough to merge.
- Strain: The skeleton needs a "draft, not shown" listing state, or a rule that unconfirmed entries are kept out. Constraint 3 has only three public states, so a fourth hidden state is needed.

**Where the skeleton strained, in one list:**
1. Entries with no link of their own (2, 12) need a hidden draft state.
2. Reuse must be settable per offer and must separate code from writing (5, 7, 10).
3. "Made by" and "Run by" must accept a plain-text name for groups with no entry (4, 5) and several makers (9).
4. Authors of books have no honest home (8).
5. A place can be a continent or "Spread out" (1, 2, 7), so Where needs those values.
6. Kind is unclear for movements and programmes (4, 7).
7. Upstream and the network's own list disagree (1, 2); "Part of" sometimes rests on one side only (3).
8. Pages that cannot be read (X, script-built pages, sites that block bots) leave "Active?" and "Reuse" with no honest value (4, 11).

---

## H. Gaps and conflicts

**What a public directory needs that upstream lacks**
1. **Listing state.** Upstream has no Listed, Claimed or Has-its-own-site idea, and no notion of who may edit an entry. MEMBERS.md lets nodes join by pull request, which only fits members.
2. **Descriptions.** nodes.yaml has no description field. Descriptions sit in free-text notes, often with personal names ("Mary", "Swift") and internal status ("Conflict resolution in progress").
3. **Reuse terms per organisation.** Only the KC proposal has a reuse status, and it covers knowledge objects, not organisations.
4. **Dates per entry.** Upstream dates whole files, not rows, so "Last checked" and "Active?" cannot be filled from it.
5. **Links.** Most upstream links are GitHub repos, three of them private and several under personal accounts. The public website is missing for most nodes.
6. **Places** are free text ("Asia", "Mediterranean region", "Global"), with no country codes.
7. **Status words** differ between files: active, to-verify, bootstrapping, observer, planned, in-progress. Greenpill's feed uses only active and inactive.
8. **Identity clashes.** "Green Brazil" (three hubs) versus Greenpill Brasil (one chapter). "ReFi Catalunya" versus Regenerant Catalunya. Milwaukee, Asia and Bahia are absent from Greenpill's own list. Upstream has no "same as" or "not the same as" field.
9. **Coverage.** Upstream covers 3 networks' nodes, 6 partners and no tools, libraries, books or funders as organisations. Our 94 rows reach about 70 entries, and upstream seeds maybe 20 of them.

**Conflicts with the constraints**
- Constraint 1 (independent): The diagram and MEMBERS.md draw Regen Coordination as the hub with the networks under it. Copying that picture would make the directory look like Regen Coordination's own. We show "Member of" as a peer link and never draw a tree.
- Constraint 2 (an organisation is not an article): The only classes Knowledge Commons has switched on are Article, Source and Claim. Mapping orgs onto that today would make them articles. Their proposed Organization class fits our entry, but it does not exist in code yet.
- Constraint 4 (no nesting): The diagram, nodes.yaml (`network:`, `type: hub` under an umbrella) and the federation map are all trees. We keep only the link.
- Constraint 5 (no people): MEMBERS.md has a named council table, the node notes name stewards, the frontier files use personal repo addresses, and the Toolkit and Geo both have a Person type. All of it is left out, along with handles in contact lines.
- Constraint 6 (plain words). Each upstream term with the plain word we show instead:

| Upstream term | Shown as |
|---|---|
| articulation org, governing partner, invited partner | Member of |
| node, local node, LocalNode, hub, chapter | Local group |
| umbrella, regional | Network |
| guild | Working group |
| resource node | Library |
| program node | Fund |
| product node | Tool |
| service provider, MOU | Works with |
| federation, instance, frontier, upstream, downstream, provenance | not shown |
| ReFi, regenerative finance | Community money / Funding repair work |
| mechanism, funding structure | Ways to share out money (theme) |
| protocol | Tool, or Rules |
| bioregion | Where (the region's own name) |
| commons, knowledge commons, knowledge garden | Library |
| DAO, onchain | How it is set up (optional); "onchain accounts" only as a link label |
| maturity (seed … canonical), tech surface, 8 forms of capital | not shown |
| publicUseBoundary, reuseStatus | Can I reuse their writing? |
| claimMode, uncertainties | Not yet confirmed |

  Several entry names contain jargon themselves (ReFi Barcelona, Greenpill Dev Guild). Names are kept as the org spells them. Only our labels have to be plain.

---

## I. Open choices for the owner

1. **When does something get its own entry?** I recommend the four-part test in C (a group of people, used by several orgs, an open writing licence, or no listed parent). It turns the 94 rows into about 70 entries and keeps the rest as "What they offer" lines.
2. **Hidden draft listings.** Should there be a hidden draft state for groups we cannot confirm yet (Greenpill Asia, DeCentral Park)? I recommend yes: nothing is published without its own link and one confirming source.
3. **Funder as a kind or a filter?** I recommend a filter ("Grants they give") plus a "Fund" kind only for named pots that someone else runs.
4. **Proof of a claim.** I recommend a link back from the group's own site, or an email from its own domain. The entry shows the group's name and "their team", never the person.
5. **Book authors and podcast hosts.** Constraint 5 did not foresee books. I recommend allowing the author or publisher credit exactly as printed on the work, and nothing more about them.
6. **Using Regen Coordination's MIT files.** I recommend using them only as a lead list and a hidden term mapping, checking every entry against the group's own public page, and crediting the three repos with their licence lines on the site's "Where this comes from" page.

## Owner's decisions, 2026-11-24

Approved by the owner (thumbs-up on each, as put to him that day):

1. **When something gets its own entry:** the four-part test in choice 1 of section I. The rest become "What they offer" lines on another entry.
2. **Funder:** a filter ("Grants they give"), with a "Fund" kind only for a named pot that someone else runs (choice 3).
3. **Proving a claim:** a link back from the group's own site or an email from its own domain; the entry shows "their team", never a person (choice 4).
4. **Book authors and podcast hosts:** the credit exactly as printed on the work, and nothing more about the person (choice 5).

Not yet decided by him: an organisation as its own kind of record versus a group; the listed, claimed and has-a-site states; the hidden draft state (choice 2); and how the upstream MIT files are credited (choice 6). The first two were working assumptions given to this draft, not his rulings.
