---
title: Governance Pattern Language
created: 2026-09-12
updated: 2026-09-12
type: concept
tags: [governance, dao, commons]
sources: [raw/articles/gg-zodiac-wiki-begins.md, raw/articles/gg-holding-in-common.md, raw/archived/zw-patterns.md, raw/archived/zw-index.md, raw/archived/zw-treasury-patterns.md, raw/archived/zw-decision-making-patterns.md, raw/archived/zw-community-patterns.md, raw/archived/zw-organizational-patterns.md, raw/archived/zw-craft-patterns.md]
confidence: medium
---

# Governance Pattern Language

**Update 2026-09-12 — the library itself has been recovered.** This page was written from
[[gnosis-guild]]'s blog posts *about* zodiac.wiki, before the wiki's own pages were available. The
site is gone (zodiac.wiki redirects to the [[zodiac]] product), but its **source repo** was
recovered — `gnosisguild/zodiac-wiki` @ `224ff2067317d4a849fd14ce7aa4921d3fae3f2e` (2026-02-17) —
and all 30 leaf patterns across 5 categories are now filed as immutable `raw/archived/zw-*` sources
and written up at **[[dao-governance-patterns]]**. The blog-post account below is now checkable
against the primary text, and mostly holds; where it does not, see "What the recovered library adds".

## What the source says

[[gnosis-guild]]'s post "Zodiac.wiki Begins" (2022-08-11) states the premise directly: "What may
have the most impact on the future isn't decentralized digital technology alone, but the governance
patterns it culturally normalizes. For this reason, at Gnosis Guild we deal in patterns." Its
year-end reflection "Holding in Common" (2021-12-28) repeats the same sentence almost verbatim,
placing it at the end of a chain of long-term reasoning: "even if the specific technical
capabilities don't survive, but the broader network does, the cultural norms could remain
too." ^[raw/articles/gg-holding-in-common.md]

The post defines a pattern loosely and physically: "Patterns could be defined as events, methods, or
ways of being that recur. They reciprocate their environment. They are something that a world shapes
and that shapes a world in turn, like intervals of sloping sand dunes formed from wind currents."

For the lineage, the post credits "a group of architects spearheaded by the late Christopher
Alexander" in the 1970s with the idea of a pattern _language_ — "a series of small descriptions that
could inform how we approach our built environment". Gnosis Guild stresses that the point is
plurality, not a standard: "Rather than suggesting one universal pattern language to govern our
built environment, the idea of a pattern language encourages many shared cultural vernaculars."

The post then makes its medium argument, which is what distinguishes this from an ordinary
governance-documentation practice. It states that software developers adopted pattern languages in
the following two decades, that the Cunninghams published a book on a pattern language for software
development, and that "it failed to catch on, they admitted, until they began to think more about
the _medium_ required for a pattern language to become a shared cultural vernacular. This led them
to become the credited creators of the first-ever wiki, the WikiWikiWeb from 1995, envisioned
initially as a medium to cultivate collaborative pattern languages." Gnosis Guild's conclusion:
"That the idea of a pattern language directly led to the creation of what would become a primary
medium for [[knowledge-commons]], the wiki, should be well-known internet lore."

## Typology / key facts

- **Two pattern forms, per Gnosis Guild.** The post says zodiac.wiki's patterns "come initially in
  two forms". One "borrows from how software developers incorporated pattern languages, mimicking a
  problem-solution, or if this, then that, statement" — it cites the Hackerspace patterns wiki as
  the model. The second "exists more wildly and poetically and more directly alludes to the work of
  Christopher Alexander, who may have been somewhat perplexed by the problem-solution statement
  format. This style can try to describe the feeling of a pattern, rather than typify its solution."
- **Worked example the source gives:** "the Pods, Guilds, and Squads pattern suggests how smaller
  member groups can be assembled to tackle discrete tasks and solve issues by focusing on specific
  workstreams or clusters of duties." Other named problem areas: "decentralizing treasury
  management, creating tempos for meetings, and coordinating between smaller subgroups."
- **Against best-practice guides.** Gnosis Guild argues the form matters because the alternative
  decays: "While helpful for onboarding, best practices guides have the tendency to become outdated
  soon after they are published. Ultimately, we need resources that incorporate outside knowledge to
  produce knowledge commons, as well as custodians stewarding their living development over time."
- **Three layers in one resource.** The post describes zodiac.wiki as holding a pattern language, a
  library ("a small selection of texts related to decentralized governance the team finds rich,
  informative, or historically important"), and technical documentation, with the documentation
  "initially only editable by admins, in order to limit any potential security risks".
- **Stewardship is part of the concept, not an afterthought.** "While initiated by Gnosis Guild,
  zodiac.wiki is grounded in collaboration. DAOs steward the resource, and key contributors from
  these communities take responsibility for its maintenance."
- **The quality it aims at** is Alexander's, quoted by the post as "a quality without a name", a
  feeling arrived at "through responding to a place, rather than imposing on a place, and becoming a
  custodian in turn".

## What the recovered library adds

Checking the blog-post account against the wiki's own pages (2026-09-12):

- **The "two forms" claim holds.** The library really does run both registers side by side: strict
  `## Problem` / `## Solution` / `## Example` patterns (all 4 treasury, all 7 decision-making, 3 of 7
  organizational, 1 craft) and essayistic ones that "describe the feeling of a pattern" (Hospitable
  Organisation, Digital Garden, Praise, Metablogging, Temporal Scoping, Ease of Entrance).
  ^[raw/archived/zw-treasury-patterns.md]
- **The worked example is real.** "Pods, Guilds, and Squads" exists as an organizational pattern with
  the same framing the blog post used, and is cross-referenced by Measurable Support.
  ^[raw/archived/zw-organizational-patterns.md]
- **The wiki states the no-template rule itself**, more strongly than the blog post did: "how you
  write the pattern is ultimately your choice. There is no standard template. Additionally, pattern
  categories are intended to be fluid and emergent." ^[raw/archived/zw-patterns.md]
- **The medium argument resolved differently than the post proposed.** The blog post argued for
  replacing MediaWiki with "a web3-native wiki… a hyperstructure". The archived wiki is neither: it is
  a Nextra/MDX documentation site in a GitHub repo where "to submit a pattern, make a PR on the repo".
  Residual `index.php?title=…` links inside two craft patterns show the migration off MediaWiki
  happened; nothing in these sources shows a hyperstructure was built.
- **Stewardship in practice was narrower than "DAOs steward the resource".** Of 30 patterns, most
  carry "*Authored by Gnosis Guild*"; the outside credits are Kernel (3, co-authored), DAOHaus (2),
  Metalabel (2), Pedro Parrachia (3), Andy Tudhope (1) and DarkFi (1). Two patterns are credited to a
  live "pattern workshop with the Kernel 7 block", so facilitation as well as writing produced entries.
- **The library never reached the older commons literature** — confirming, not refuting, the gap noted
  below: no pattern cites [[elinor-ostrom]], design principles, or [[common-pool-resource]] theory,
  despite patterns on boundaries, exit, monitoring and sanctions.

## Open questions and debates

- **The source does not say how a pattern is validated.** It describes how to contribute and who
  admins the documentation, but nothing about how a proposed governance pattern is judged to
  actually recur, or how a bad pattern is retired.
- **Open editing versus a stewarded canon is left unresolved by the source itself.** The post
  commits to "allow anyone to make an account to contribute patterns" while keeping documentation
  admin-only for security, and appends a disclaimer that "none of the content on the site has
  necessarily been reviewed by people with the expertise required" — two positions it states
  side by side without reconciling.
- **Incentives are attached and then disclaimed.** Gnosis Guild says contributing addresses "may be
  eligible for the Wand NFT mint", then states "governance rights will not transfer with Wand NFTs
  nor should there be any expectation of profit". Whether a contribution incentive that confers
  neither governance nor profit sustains a living resource is not addressed.
- **The medium argument is not carried through.** The post argues a pattern language needs the right
  medium and then proposes replacing MediaWiki with "a web3-native wiki… a hyperstructure: a protocol
  that is unstoppable, free, valuable, expansive, permissionless, positive sum, and credibly
  neutral". No source fetched here says whether that happened; zodiac.wiki now redirects to the
  [[zodiac]] product site.
- The source does not distinguish a governance pattern language from the older, adjacent traditions
  this wiki already records — it makes no reference to [[commons-self-governance]] design principles
  or to [[commons-based-peer-production]], despite the same essay reaching for "knowledge commons".

## Related

- [[dao-governance-patterns]] — the recovered library itself: all 30 patterns, named
- [[dao-failure-stories]] — the sibling section the wiki says would later be "shaped into patterns"
- [[zodiac-standard]] — the documentation layer that shared the same wiki
- [[gnosis-guild]] — the source of this framing, and zodiac.wiki's initiator
- [[knowledge-commons]] — the term the post uses for what a wiki-borne pattern language produces
- [[commons-based-peer-production]] — the production model a stewarded, openly-edited pattern
  library sits inside
- [[commons-self-governance]] — the design-principle tradition the source does not cite but overlaps
- [[zodiac]] — the toolset whose documentation shared the same wiki

## Source

`raw/articles/gg-zodiac-wiki-begins.md` · https://paragraph.com/@gnosis-guild-2/zodiac-wiki-begins ·
fetched 2026-09-12
`raw/articles/gg-holding-in-common.md` · https://paragraph.com/@gnosis-guild-2/holding-in-common ·
fetched 2026-09-12

**Primary sources, added 2026-09-12 (the site is gone; these come from its source repo, not the web):**
`raw/archived/zw-patterns.md` · `raw/archived/zw-index.md` · `raw/archived/zw-treasury-patterns.md` ·
`raw/archived/zw-decision-making-patterns.md` · `raw/archived/zw-community-patterns.md` ·
`raw/archived/zw-organizational-patterns.md` · `raw/archived/zw-craft-patterns.md` — all from
https://github.com/gnosisguild/zodiac-wiki @ `224ff2067317d4a849fd14ce7aa4921d3fae3f2e` (2026-02-17) ·
ingested 2026-09-12.
