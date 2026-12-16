# How other groups write, adopt and change their own rules

Research notes for the group rules work, 2026-12-16. Each section says what the source does with rules, what we can borrow, and its licence. Pages were read on 2026-12-16 through a fetching tool unless the note says the finding comes from the 2026-11-28 slice-leaders notes (`.planning/wiki/raw/research/slice-leaders-2026-11-28/`). Quoted labels need a check against the live product before they are reused. Nothing here is legal advice, and every licence conclusion is our own reading.

**The short version.** Every source that lets members change their rules does four things: it keeps the rules as a readable text, it versions them, it ties a change to some decision, and it asks members to accept the new version. They differ in how much structure sits under the text. CommunityRule is the only one that builds the text from named parts with settings. Hylo, Karrot and Hats are the clearest on consent and re-consent. Decidim is the clearest on amending one part at a time. Chore Wheel and Raid Guild show rules that are partly enforced by the software itself (points, hearts, shares). We borrow designs from all of them and copy no code or text.

## Licences at a glance

| Source | What we read | Licence as found | What we may borrow |
|---|---|---|---|
| CommunityRule | communityrule.info pages, the 2021 booklet, the GitLab repo | Site content and published Rules: CC BY-SA 4.0 (About page; "Publish a Rule" guide). Code: GPL-3.0-only (GitLab `medlabboulder/communityrule`, now marked inactive; the repo moved to `git.medlab.host/CommunityRule`, not checked) | The structure (sections, parts, settings, templates, fork and publish) as ideas. Its wording only under CC BY-SA with credit, so the starter texts in this folder are written fresh instead |
| Loomio | 2026-11-28 notes | AGPL-3.0 (code) | Design only |
| Hylo | Steward Guide, Features page, 2026-12-16 | Apache-2.0 (code, `Hylozoic/hylo`, from the 11-28 notes) | Design; code reuse would be possible but it is Node/React, not PHP |
| Karrot | Docs "Agreements feature", 2022 design write-up, frontend PRs | Code licence not confirmed (Codeberg is blocked from this session; the 11-28 notes guess AGPL) | Design only until checked |
| Decidim | Docs on participatory texts and amendments | AGPL-3.0 code; content CC BY-SA; data ODbL (11-28 notes) | Design only |
| Aragon | Aragon Agreements (2020) contract and blog; whitepaper | Agreement app contracts GPL-3.0-or-later (`aragon/aragon-apps`); whitepaper CC0-1.0; 1Hive's fork marks the app "complete" | Design only |
| Gardens | 11-28 notes, `1Hive/gardens-v2` README | GPL-3.0 | Design only |
| Hats Protocol | `Hats-Protocol/agreement-eligibility` README and source, Hats docs | Agreement Eligibility module: MIT. Core protocol AGPL-3.0 (11-28 notes) | Design; the MIT module could be called from a web3 site later |
| Chore Wheel | docs.chorewheel.zaratan.world, arXiv 2504.17113 | Code AGPL-3.0 (`zaratanDotWorld/choreWheel`); paper CC BY-SA 4.0 (11-28 notes); README also says "Patent Pending" | Design only. The patent note is a reason not to copy its point mechanism closely without advice |
| Raid Guild | handbook.raidguild.org (membership, shares, DAO operations, Code of Conduct, glossary) | Pages say "Copyright © 2026 RaidGuild"; no licence was found on the handbook repo page | Treat as all rights reserved: design only, no text |
| Greenpill Network | greenpill.network/chapters, Dev Guild `GOVERNANCE.md`, hub posts, Local Regen Guide | Dev Guild repos default to MIT (its `GOVERNANCE.md`); the network site and chapter pages show no licence | Design only; the Dev Guild governance file could be quoted under MIT with credit, but we did not need to |

## CommunityRule (communityrule.info)

A project of the Media Enterprise Design Lab at the University of Colorado Boulder with the Metagovernance Project, written mainly by Nathan Schneider and Drew Hornbein (About page).

**How a Rule is built.**
- A Rule has a name, a short summary, and a set of **modules**. The module library is grouped by question: decisions ("Who can make decisions and how?", e.g. lazy consensus, do-ocracy, ranked choice, sortition, vote), process ("How are policies implemented, and how do they evolve?", e.g. code of conduct, deliberation, exclusion, initiation, modification, petition, policy register, term limits, transparency) and structure ("What kinds of roles and internal entities are there?", e.g. board, committee, council, membership, roles, rights) (Module documentation page). The printed booklet groups a Rule into Values, Membership, Structure and Process.
- Each module, once added, gets the group's own description of it, and **configurations**: + and − fields for details such as the vote threshold for a proposal to pass or the length of a process. Modules can be dragged inside other modules to show how a parent works in more detail ("Create your first rule" guide).
- **Templates** are ready-made module sets: Benevolent Dictator, Circles, Consensus, Do-ocracy, Elected Board, Jury, Petition, Self-Appointed Board. Each is opened with "Fork & Edit". The Benevolent Dictator template is framed as holding power "until the group is ready for a more inclusive structure".
- The guide's advice worth keeping: describe how the group really works now, not the ideal; explain every module in your own words; **separate the Rule from its data** (define roles, don't list who holds them; explain how policies are made, don't list them; say where that data lives); read it through for loopholes; expect it to evolve.
- **Publishing**: a published Rule gets a unique URL and a timestamp and cannot be edited; a change is made by forking it into a new Rule. Published Rules are CC BY-SA. The "Modification" module ("Defines a process for how to change this Rule") is where a group says how its Rule changes; the module page itself is marked a work in progress.

**What it does not do.** CommunityRule writes and publishes the document. It does not run the vote that adopts it, keep a membership list, or record who accepted it. Adoption happens wherever the community meets.

**Borrow:** parts with the group's own wording plus typed settings; templates as pre-filled part sets; fork-and-edit; immutable published versions; the "Rule versus data" split; an honest "the organiser decides, for now" template.

## Loomio (from the 11-28 notes)

Every decision is a template over a few voting methods (sense check, advice, consent, consensus; hidden: majority, gradients). Consent asks "Is this safe to try, or is there a meaningful objection?"; a block needs a reason naming a principle it would break. Social.coop's bylaws say only proposals passed by the full group are binding, with a 6-day default for bylaw-compatible proposals. A group page can link terms of reference and a code of conduct.

**Borrow:** the consent question as the default way to adopt rules; a longer response window for rule changes than for everyday decisions.

## Hylo (Steward Guide and Features page, read 2026-12-16)

- Group Settings → Agreements: "written commitments, norms, and codes of conduct". The guide lists common kinds: community norms, purpose, decision-making protocols, participation expectations, a code of conduct.
- New members are shown the current agreements and consent before participating; on any change, members are prompted to review and re-consent. Agreements show on the About page's Moderation tab.
- A flag on a post must name the agreement it breaks; flagged posts are blurred while under review; other members can agree or disagree with the flag; every moderation action is logged.
- Proposals (with quorum and an outcome record) are a separate feature; the guide does not tie them to changing agreements, so in Hylo stewards edit agreements directly.

**Borrow:** consent before taking part (we already have it); re-consent on change (we already have it); one rule cited per report.

## Karrot (docs and the 2022 design write-up)

- Shipped (2022, PRs #2593 frontend and #1244 backend): editors create and edit agreements; everyone can read them; fields title, content, active from, optional summary, active to (a past date makes it inactive), and a **review date**; history and a diff view of changes. An October 2026 change marks agreements whose review date has passed as "Review due" and adds a filter for them.
- Designed but not shipped: proposals that move an agreement from pending to published by score voting (−2 to +2), at least a week, negative votes needing a reason, at least 5% of members voting. The write-up says "the decision making is not represented in the software" and leaves it to a later design round.
- Earlier finding (11-28 notes): Karrot's graduated sanctions through a mediator since 2025.

**Borrow:** review dates per rule part; a diff of what changed; their unbuilt vote design as evidence that members want adoption in the tool.

## Decidim (docs on participatory texts and amendments)

- **Participatory texts**: a document (Markdown or ODT) is imported and split into ordered sections and articles; each article becomes a proposal people can comment on, support and amend; the set reads back as one text.
- **Amendments**: any participant can edit a proposal's text, which creates an amendment (compared in the docs to a GitHub pull request); the original author accepts or rejects it; a rejected amendment can be promoted to its own proposal; versions are kept.

**Borrow:** amend one part of the rules, not the whole text; show the change as a before-and-after.

## Aragon Agreements (2020)

- An organisation sets an Agreement: a title and a link to human-readable rules. An account must **sign** the latest version before it can submit actions; a change to the Agreement is a new setting that members sign again (`aragon/aragon-apps` `Agreement.sol`).
- Actions can be **challenged** against the Agreement with collateral, settled, or sent to Aragon Court; a lost challenge blocks the action. Changing the Agreement needs a role the organisation can give to a vote.
- 1Hive's fork marks the app complete; current Aragon OSx does not carry it (not checked further).

**Borrow:** "sign the current version to act" (we have this as acceptance); "challenge a proposal because it breaks the rules" as a later link between rules and decisions.

## Gardens (11-28 notes and the v2 README)

A Garden has a **Covenant**, "the social contract that encodes the community's vision and shared values", that members sign. A proposal can be challenged against the Covenant, settled, or sent to Celeste jurors; a 1Hive dispute led the community to change both the Covenant and its voting settings. Gardens v2 pools carry their own "terms of use".

**Borrow:** a rule change can come from a dispute; rules and voting settings change together.

## Hats Protocol, Agreement Eligibility module

- A community hat is claimed by **signing the agreement** (stored as a hash, usually an IPFS address of the text). When the owner hat publishes a new agreement it sets a **grace period**; members who do not sign the new one before the grace period ends stop being eligible. An arbitrator hat can revoke a member (bad standing) and later forgive them.
- An issue closed in late 2024 deals with an owner replacing an agreement by mistake inside a grace period: signers of the previous one stay eligible until their own grace period ends.
- MIT licence.

**Borrow:** a grace period on re-acceptance, after which a member who has not accepted loses some rights (not membership). Later, on web3 sites: publish the hash of each adopted revision so a hat can require it.

## Chore Wheel (docs and the 2025 paper)

- Runs a coliving house through three Slack tools. **Chores**: every resident owes points a month (default 100); chores gain points over time; a big claim needs two upvotes; priorities are set by residents nudging pairs of chores; **edits to the chore list go to the house as proposals and pass by vote** (admins can force changes while starting).
- **Hearts**: everyone starts with five; challenges go to a vote; the challenger needs at least 40% of the house, and 70% if the challenge would leave someone with one heart or none; hearts regrow half a heart a month, "rehabilitation over punishment"; **each community decides what losing all hearts means**.
- **Things**: shared spending; one upvote per $50 of a purchase; special purchases need more.
- The paper frames these as a constitutional layer (the tool's fixed rules) and a political layer (what residents change).

**Borrow:** spending limits that scale with amount; higher thresholds for harsher consequences; consequences that fade; a list of duties changed by proposal.

## Raid Guild (handbook, read 2026-12-16)

- Path to membership: profile and Discord, a monthly cohort, a Demo Day, contribution as an apprentice, a **Champion** (a current member who is not the cohort host) who vouches publicly at Raider Roundtable, then an onchain membership proposal (currently 500 wxDAI for 100 shares, flagged in the handbook as needing a check).
- Proposals on DAOhaus (Moloch v3) include "Update Governance Settings" and "Remove Member" (GuildKick, for serious breaches of the Code of Conduct); a 72-hour vote by simple majority, then a 48-hour grace period in which members who disagree can **ragequit** for their share of the treasury.
- The Code of Conduct has seven principles (respect, transparency, accountability, quality, confidentiality, feedback, reputation).
- DAO shares and paid work are separate: payment also needs registration with the guild's LLC.

**Borrow:** a sponsor who vouches for a new member; a window after a decision in which a member who disagrees may leave cleanly; separating membership rights from being paid.

## Greenpill Network chapters

- greenpill.network/chapters lists 12 active chapters (Brasil, Cape Town, Côte d'Ivoire, Germany, Kenya, Koh Phangan, London Ontario, Nigeria, NYC, Ottawa, Toronto, GreenSofa in Taiwan). Each is led by one to three stewards and runs meetups, cleanups, education or funding rounds.
- No published chapter charter or chapter rules template was found. What exists: an onboarding that covers "requirements and steps to create a Chapter" (2024 hub post, the steps themselves not public in what we read); 2025 onboarding that trained new chapters in Charmverse, Karma GAP and Safe multisigs; a Gardens funding pool for network proposals; and a 2024 hub thread where Greenpill Denver asked for "a charter / code of conduct" that members can vote to change.
- The Greenpill Dev Guild's `GOVERNANCE.md` is the most complete written rule set: decisions at the lowest reasonable scope (a table of who decides what), an RFC process with a 7-day comment window, a stewardship team for code-of-conduct cases and money, roles that are "not permanent", an annual steward rotation, and changes to the document itself through the same RFC process.
- The Local Regen Guide repeats a cohousing lesson: make clear agreements in writing, choose a fair decision process, and get trained in consensus if you choose it.

**Borrow:** for chapter-style meetup groups, a short rule set with a "who decides what" table and a fixed comment window before changes. One LocalNodes site can serve a whole chapter, and none of them has a ready rule set to start from: the site-wide rules in SITE-RULES.md and the membership-organisation template are the nearest fit.
