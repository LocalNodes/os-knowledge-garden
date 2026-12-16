---
title: DAO Governance Patterns (the zodiac.wiki pattern library, archived)
created: 2026-09-12
updated: 2026-09-12
type: concept
tags: [dao, governance, onboarding, commons]
sources: [raw/archived/zw-patterns.md, raw/archived/zw-treasury-patterns.md, raw/archived/zw-decision-making-patterns.md, raw/archived/zw-community-patterns.md, raw/archived/zw-organizational-patterns.md, raw/archived/zw-craft-patterns.md]
confidence: medium
---

# DAO Governance Patterns (the zodiac.wiki pattern library, archived)

**The site this comes from is gone.** zodiac.wiki redirects to the 2026 www.zodiac.eco product page,
which carries no pattern library. This page reconstructs the library from the wiki's own source repo,
`gnosisguild/zodiac-wiki` @ `224ff20` (2026-02-17), filed here as immutable `raw/archived/zw-*`
files. **30 leaf patterns in 5 categories**, every one named. Wording is the wiki's; where a line is
quoted it is verbatim from the pattern page.

For the *method* — what a pattern language is, the Christopher Alexander lineage, the wiki-as-medium
argument — see [[governance-pattern-language]]. This page is the contents.

## What the source says about the library itself

- "The patterns on Zodiac Wiki describe common problems and offers practical responses for
  organizations. By co-developing and co-organizing a pattern language together, deeper insights will
  be revealed." ^[raw/archived/zw-patterns.md]
- Patterns are "events, methods, or ways of being that recur. They reciprocate their environment.
  They are something that a world shapes and that shapes a world in turn, like intervals of sloping
  sand dunes formed from wind currents."
- **There is no template and the taxonomy is provisional.** The contributing note is explicit:
  "how you write the pattern is ultimately your choice. There is no standard template. Additionally,
  pattern categories are intended to be fluid and emergent." The shape of the library varies
  accordingly — some patterns are strict Problem / Solution / Example; others are essays.
- Most patterns are authored by [[gnosis-guild]]. Named outside authors: **Kernel** (3, co-authored),
  **DAOHaus** (2), **Metalabel** (2), **Pedro Parrachia** (3), **Andy Tudhope** (1), **DarkFi** (1).
- Two patterns are credited as "originally born in a pattern workshop with the Kernel 7 block" —
  Measurable Support and Temporal Scoping — i.e. the library records live facilitation output, not
  only writing.

## Treasury patterns (4)

- **Cobudgeting** — problem: "it is unclear how to utilize the DAOs funds or set a budget, and many
  DAOs just wait for a leader or boss to set one." Solution: let members propose projects, weight
  input by who is actually contributing plus leadership, discuss in group; "Start small. 10k or less,
  and scale up as you learn."
- **Fluid Movement** — problem: "transacting with native token on mainnet is cost-prohibitive."
  Solution: "reduce operational costs by doing an initial bridging test to a layer-2 or sidechain."
- **Holding in Common** — problem: "a DAO has to trust an exceedingly busy and distant core team to
  execute multisig proposals." Solution: "expand the multisig to a treasury accessible by the
  community." Tools named: the Reality Module and oSnap (see [[zodiac-standard]]).
- **Trustless Delegation with Scoped Permissions** — problem: voter apathy, fatigue and lack of quorum
  stall treasury decisions, and exposing strategy invites frontrunning; owners may lack treasury
  expertise and not want a second multisig. Solution: delegate to named addresses scoped to
  whitelisted contracts so external managers work "non-custodial, trust-minimized"; "treasury experts
  — who can be revoked from their roles at any point". Solution providers named: Avantgarde DeFi and
  Karpatkey, the latter using the Zodiac Roles Modifier and Pilot.

## Decision-making patterns (7)

- **Common Area** — problem: "discussion on governance proposals is fragmented across platforms."
  Solution: "establish a canonical discussion space." Example: Cosmos.
- **Decision Authorities** — problem: "not clear who makes decisions, therefore teams run into
  stumbling blocks during execution and can't deliver." Solution: the **RAID** model — Recommend
  ("authority to recommend/propose"), Align/Approve ("authority to effectively veto"), Input, Decide
  ("authority to authorize the decision") — introduced per working group and "trial it for 2 months
  and re-evaluate."
- **Delegation** — problem: operatives "seek out a steward for every little decision." Solution: scope
  decision-making to working groups and teach one question — "are you asking for an opinion or for
  permission?" Within scope, "if it is permission, there's no need to ask."
- **Multi-Decision-Making** — problem: one decision framework is "ill-suited for an organization's
  diverse needs. Some proposals call for nuanced discussion, while others impact only a small segment
  of members." Solution: run several decision patterns in parallel, by stakeholder and attention
  level. Tool named: the Governor Module.
- **Nomination** — problem: "it is unclear who is a steward, how to become one, and why you would need
  one." Solution: define a steward election process with working-group input on candidates and scope,
  and "make this the top priority of the DAO until completed." Example: ENS.
- **Private Voting with Identity Proofs** — problem: contributors face regulatory scrutiny, and
  wallet-linked voting "can reveal transnational activity, reducing privacy." Solution: one-time
  identity attestation at entry, then 1-human-1-vote private voting; read the activity trail for
  reputation "but not reveal identities."
- **Reduce Voter Apathy with Shielded Voting** — problem: whales voting early or late make others
  conclude their vote is pointless either way. Solution: threshold-encrypted shielded voting that
  "hide[s] how the vote is progressing until the proposal reaches its end. The vote will be
  transparent afterward." Example: Snapshot Labs.

## Community patterns (6)

- **Contributor Tracks** — named entry paths so newcomers can "identify how they would like to
  contribute"; each track gets "a descriptive name that identifies the 'persona'", plus its own
  channels, docs and mentors. DAOHaus's four: Scholar, Supporter, Contributor, Summoner.
- **Ease of Entrance** — "entering a decentralized organization can be overwhelming"; crowdfunds and
  airdrops create instant entrances but "don't often account for one's actual journey into and
  through the community." Onboarding should match the org's growth speed and openness, and a 24/7
  cross-jurisdictional membership. Its six listed moves: build a context for engagement; fix locations
  for rules and guidelines; create question channels in and outside community spaces; offer async and
  non-async options (group sessions, 1:1, buddy systems); separate evergreen from non-evergreen
  information; create clear pathways to contributing.
- **Ease of Exit** — "the ways in which members can leave decentralized organizations should be as
  clear as ways in which they can join", with treasury claims "in proportion to their contributions";
  called out as especially important for time-bounded "speedrun DAOs bidding on an auction." Tools:
  [[moloch-dao]] Ragequit and the Zodiac Exit pattern.
- **Narrative/Study** — a reading curriculum rather than a procedure, authored by DarkFi: Mumford
  (philosophy of technology), Öcalan (political philosophy), Werner (economic philosophy), studied in
  two phases with notes, critique and a shared report, defining terms including civilization,
  democracy, state, capitalism, liberalism, nationalism, modernity, nation, capitalist modernity,
  democratic modernity, democratic nation.
- **Praise** — "recognizing and celebrating the achievements of community members is essential… DAOs
  are powered by collective intelligence." Names peer-recognition platforms, performance reviews,
  awards and shoutouts as instruments; example tool, Praise.
- **Relative Positions** — problem: "a new member expresses being overwhelmed and confused."
  Solution: "establish an orientation process that includes evergreen information and wayfinding."

## Organizational patterns (7)

- **Hospitable Organisation** (Andy Tudhope, from Kernel) — the library's longest and most
  essayistic pattern. Premise: "we do not think decentralisation is an end in itself. Our mission is
  not efficient production, it is to learn together." Reframes leadership as hosting: the host is
  "responsible for the space", "a response-able steward", and "whoever hosts the space (be it irl or
  url) is the leader. It's that simple", which lets the role rotate fluidly. Method: "create
  invitations to functional spaces" where participants "leave lasting traces" allowing "indirect
  coordination across times and roles (known formally as 'stigmergy')." Cites Graeber and Wengrow,
  Networked Improvement Communities, Swarmwise, Holacracy, Sociocracy, Spiral Dynamics, Integral
  Theory, Bogdanov's tektology. **Note: the archived page is truncated mid-sentence in the source
  repo** — the method list ends "As people spend more time in functional spaces leaving marks, they".
- **Manifesto** — "a manifesto attempts to capture the spirit, philosophy, and principles of the
  movement… light on prescriptive processes & rules and heavy on principles & philosophy." Its use is
  conflict-time: grounding a decision in the manifesto "can grant weight or authority to what might
  otherwise be 'just another opinion.'"
- **Metalabels** — "release clubs where groups of people who share the same interests collaborate to
  drop and support work together"; "an organizational container wherein individuals join under a
  common identity to release distinct public works." Called "creativity in multiplayer mode."
- **Multi-Organizational** — problem: "new areas of interest evolve that can't be channelled through
  the core team." Solution: "facilitate a working group model." Example: ENS DAO.
- **Organizational Co-Design** — problem: "not clear who owns what… initiatives drag on with no clear
  delivery date or ownership." Solution: instead of handing down an org chart, "co-design reporting
  lines with stewards, working group leads, and iterate on them multiple times per year. Make sure
  that reporting don't entail authority, but ownership."
- **Pods, Guilds, and Squads** — smaller member groups with "a level of autonomy and even their own
  budget to move projects forward without being hindered by process or hierarchy", creating "both
  expectations for accountability and a dynamic ownership of tasks", and modular enough "to decouple
  from larger member structures."
- **Working Group Lifespans** — working groups "emerged organically in the DAO ecosystem since 2017,
  but grew substantially… during DAO Summer 2021", because "too many governance proposals were created
  on too many minor issues, creating roadblocks to action." The pattern is the question "how long
  should a working group exist?" with four contrasted answers: **Metagov** (organism-like groups
  designed "to split, fuse, and mutate", pegged to milestones or time), **Yearn** ("constrained
  delegation" via ad-hoc yTeams around signers, joined by contributing), **ENS** (highly formalised —
  eligibility, nomination, formation, dissolution, five stewards on six-month terms), and **Ocean
  Protocol** (six "evergreen" working groups, each with a stated success measure).

## Craft patterns (6)

- **Digital Garden** — "an online space where digital gardeners share seeds of thoughts to be
  cultivated in public", offered as "an ideal metaphor for DAOs to document their processes and
  decision-making in a collaborative, participatory way", feeding sensemaking. Connects the library
  back to [[knowledge-commons]].
- **Digital Hygiene** — "the practice of using digital tools and processes to help people keep their
  digital life 'healthy'": backups, password security, encrypted personal data and communications,
  caution when sharing. Framed as a governance concern, not an IT one — it builds "trust of their
  community members" and awareness "about their data trails and digital footprints."
- **Exit Standards** — problem: standards of behaviour for stewards "are not captured anywhere, and
  it's hard to kick people out… Making these up as you go is a recipe for disaster." Solution: write
  the guidelines, make it easy for anyone to call a steward vote, define when it can be invoked, and
  "consider signaling proposals before actually invoking expulsion." Listed as a **counter**-example:
  MakerDAO.
- **Measurable Support** — autonomous pods "risk unintentional misalignments across teams and
  contextual incoherence"; metrics can mitigate that, but "the goal of measuring systems is not to
  fragment labor into discrete units for efficient production, but to create jumping-off points for
  contextual discussions." Carries its own **Risks** section naming over-quantification and Goodhart's
  Law.
- **Metablogging** — "an informal internal blog of an organization written by its members" where
  people "detail what they're working on and thinking about", with commenting treated as a critical
  part of the practice. Benefits claimed: transparency, "a chronological record of past thinking",
  fewer meetings; "regular rhythms and thoughts-in-progress are generally valued over polished works."
- **Temporal Scoping** — "there are times to build and times to reap." Three questions: how long will
  the project take (temporal expectations), how much time is needed to determine what success is (time
  evaluations), and when and how often should benefits be reaped (harvest rhythms).

## Open questions and debates

- **The library never says how a pattern is validated or retired.** Anyone may PR one in, there is no
  template, and the categories are declared "fluid and emergent" — so the collection records what was
  contributed, not what was tested. No pattern carries a failure case or an "in what contexts this
  does not work" section.
- **Two patterns point opposite ways on measurement and the wiki does not arbitrate.** Measurable
  Support argues for KPIs across autonomous pods; Hospitable Organisation states outright that "our
  mission is not efficient production, it is to learn together."
- **The source is incomplete in at least one place.** Hospitable Organisation's method list is cut off
  mid-sentence in the archived repo; whatever followed is not recoverable from these sources.
- **Coverage is uneven.** Treasury and decision-making get problem/solution rigour; community and
  craft patterns are mostly descriptive essays. Several patterns cite a single example and one cites
  a link that does not match its claim (Private Voting with Identity Proofs points at a Greaterthan
  article about money as a tool for agency).
- **It does not connect to the older commons literature.** Nothing in the library cites Ostrom-style
  design principles, despite patterns on boundaries, exit, monitoring and graduated sanctions that
  visibly rhyme with them — the same gap noted on [[governance-pattern-language]].

## Related

- [[governance-pattern-language]] — the method and lineage behind this library
- [[zodiac-standard]] — the tools several patterns name (Reality, Roles, Exit, Governor, Pilot)
- [[gnosis-guild]] — author of most patterns and initiator of the wiki
- [[dao-failure-stories]] — the sibling section; the wiki says story lessons "may later be shaped into
  patterns"
- [[moloch-dao]] — Ragequit, named as the tool for Ease of Exit
- [[knowledge-commons]] — what the Digital Garden pattern and the wiki medium are aiming at

## Source

`raw/archived/zw-patterns.md` · `raw/archived/zw-treasury-patterns.md` ·
`raw/archived/zw-decision-making-patterns.md` · `raw/archived/zw-community-patterns.md` ·
`raw/archived/zw-organizational-patterns.md` · `raw/archived/zw-craft-patterns.md`

All from `https://github.com/gnosisguild/zodiac-wiki` @ `224ff2067317d4a849fd14ce7aa4921d3fae3f2e`
(2026-02-17), the source repo of the now-redirected `https://zodiac.wiki/` · ingested 2026-09-12.
