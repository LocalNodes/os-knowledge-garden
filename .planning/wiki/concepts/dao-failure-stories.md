---
title: DAO Failure Stories (the zodiac.wiki Stories archive)
created: 2026-09-12
updated: 2026-09-12
type: concept
tags: [dao, governance, public-goods]
sources: [raw/archived/zw-stories-index.md, raw/archived/zw-stories-collection.md]
confidence: medium
---

# DAO Failure Stories (the zodiac.wiki Stories archive)

**The site this comes from is gone.** zodiac.wiki redirects to the 2026 www.zodiac.eco product page,
which carries no Stories section. This page reconstructs all **7 stories** from the wiki's source
repo, `gnosisguild/zodiac-wiki` @ `224ff20` (2026-02-17), filed here as
`raw/archived/zw-stories-*`. **Every lesson below is the wiki's, in its own words — not ours.** The
wiki prints its lessons under a literal `## Lessons` heading in each story, so what is quoted here is
what it chose to draw, not what we would.

Stories are listed in date order of the project, not the wiki's alphabetical order.

## What the source says about the section

- "Crypto moves quickly. Projects come and go. In markets full of volatility and speculation, success
  or failure is not always the clearest indicator of the quality of the underlying ideas. Important
  ideas may appear in a given project alongside the lousy ones that doom it. Lousy ideas, also, may
  seem to flourish because they appeared at an opportune time. Regardless of the quality of an idea,
  it can bear lessons." ^[raw/archived/zw-stories-index.md]
- The stated motive is anti-amnesia: "The culture that dominates in crypto tends to focus on the
  future, as if that is all that matters. Memory is short."
- **Provenance the wiki gives for the section itself:** "The Stories section of zodiac.wiki originated
  with the Crypto Wake project at the University of Colorado Boulder's Media Enterprise Design Lab,
  under the direction of Nathan Schneider."
- Its editorial rules: "employ a tone of celebration mixed with honest assessment. Humor is welcome.
  Highlight lessons for future builders"; projects must be "meaningfully inactive for at least a year
  in terms of development, use, and market value"; "err on the side of using past tense"; and "ignore
  outright scam projects unless they furnish especially interesting lessons."
- The wiki positions stories as pattern feedstock: "the lessons distilled here may later be shaped
  into patterns" — see [[dao-governance-patterns]].

## Bitnation — 2014–2020

- **What it tried.** Founded 2014 by Susanne Tarkowski Tempelhof, Bitnation "sought to provide
  services generally associated with nation-states on blockchain-based infrastructure, proposing to
  create an 'internet of sovereignty'" — a decentralised identity system, a dispute-resolution system
  "to replace courts", "diplomacy, as far as global advocacy goes", and security through "voluntary
  community policing". Its virtual nation was called **Pangea**. It was designed for Ethereum "even
  though Ethereum was not yet operational in 2014".
- **What happened.** A 2018 ICO (after a 2017 premine) raised $1,339,855 in ETH and BTC for the XPAT
  token; XPAT transaction volume is "negligible". The wiki notes, attributing to the site Cryptoswede,
  reported "ties between Bitnation advocates and hate groups" and an accusation that the founder
  transferred ICO funds to her own account. Last tweet 2020-02-13; in 2022 the domain relaunched as a
  crypto news site — "as if that had been the goal all along".
- **The wiki's lesson.** "**Timing is cruel.** Many of Bitnation's ambitions have since matured and
  developed in other projects, such as decentralized identity and cryptoeconomic dispute resolution.
  But Bitnation attempted to implement these when the Ethereum ecosystem was insufficiently
  developed."
- The wiki also records the afterlife: "aspects of the vision of Bitnation live on in the concept of
  'network states' proposed and advanced by crypto investor Balaji Srinivasan" — the lineage this
  wiki tracks at [[network-nations]].

## la'Zooz — October 2014–April 2018

- **What it tried.** Matan Field and Shay Zluf's real-time ridesharing network, "using a blockchain to
  enable 'people with private cars to share their journey with others traveling in the same
  direction.'" Its answer to the cold-start problem was **proof of movement**: before a location hit
  critical mass, users mined "Road Zooz" tokens by running the app and driving, or by contributing to
  the project; the service switched on per-location once critical mass arrived. Decisions used a
  weighted voting mechanism where weight represented "trust and power in the community".
- **What happened.** A pre-sale raised ~$115,000; Vitalik Buterin and Craig Sellar took auditing roles
  in 2015 verifying milestones. The June 2015 raise fell short, the community "didn't grow beyond
  3000 members, missing the critical mass mark", and in April 2018 the site "was hacked and the web
  domain was stolen". Field went on to found Backfeed and DAOStack.
- **The wiki's lessons.** "**Start small.** Building a product that relies on network effects requires
  it to first work on a smaller scale. The product would need to have other incentives to keep the
  users engaged until network effects take place." And "**Reaching beyond the choir is hard.** When an
  infrastructure is still new and hard to use, it is difficult to build a successful project through
  the adoption of people unfamiliar with it."

## Backfeed — February 2015–November 2016

- **What it tried.** "A Social Operating System for Decentralized Organizations" — a protocol meant to
  be the layer over which many DAOs could be formed "as easily as a website is made today using a
  platform like WordPress". Its two primitives were **reputation** ("a score that an individual earns
  by either making a valuable contribution to the DAO or by evaluating someone else's contribution")
  and **proof of value** (a consensus mechanism rewarding contributions on majority agreement, with
  evaluators also rewarded, "analogous to Bitcoin mining rewards").
- **What happened.** The wiki gives founder Matan Field's own reason — "the overall lack of focus as
  the team circled through five different products wanting to create the perfect one" — and a research
  case study's subtler one: "the solution was merely a mathematical model and did not factor in
  external dynamics". It adds a social objection: "the social viability of evaluating others'
  contributions and feelings towards one's contributions being evaluated remained questionable". The
  team pivoted to DAOStack.
- **The wiki's lessons.** "**Timing is cruel.** DAOs were still early for blockchain in 2016." And
  "**Cryptoeconomics has limits.** A mathematical model has limits since it cannot factor in
  externalities. Emotions, care, and climate effects are some of the externalities that cannot be
  represented in a mathematical on-chain governance framework."

## The DAO — April 2016–July 2016

- **What it tried.** Christoph and Simon Jentzsch's "investor-directed venture capital fund": DAO
  tokens allocated to investors, who vote on proposals to disburse funds, with profits returning to
  token holders. The crowdsale drew "more than 11,000 investors and collected more than US$150
  million, accounting for 14% of the circulating supply of Ether then."
- **What happened.** A Cornell computer scientist flagged a "recursive call" bug during the sale — an
  attacker could drain tokens into a "child DAO" endlessly. On June 17 the contract was attacked and a
  third of its Ether drained. A soft fork blacklisting the address was discarded as introducing new
  vulnerabilities; on 2016-07-20 Ethereum hard forked to move the funds. The wiki records the ethical
  split plainly — "while many believed that the hack was not ethically right, it was still legal by
  the rules of the contract", and "the hard fork went against the philosophies of a blockchain being
  censorship-resistant and immutable" — producing Ethereum Classic. It also notes "the vulnerability
  came from the contract code and not the Ethereum chain itself."
- **The wiki's lessons.** "**Start small.** The scale at which the DAO's crowdsale happened was
  unexpected, even by the founders. Starting small and running through the testnet phases is always
  the safer way to launch applications on blockchain." "**Smart contract audits are important.**
  Smart contracts are irreversible and the chain is immutable." And "**Public goods thrive on the
  strength of the community.** While many skeptics believed the hack to be the end of Ethereum, the
  community has evolved since then."

## Civil — November 2016–June 2020

- **What it tried.** "A decentralized network of independent publishers, governed by a shared set of
  ethical standards and an engaged community of news consumers", incubated at ConsenSys. A CVL token
  plus a **token-curated registry** of Newsrooms was meant to solve financing, standards enforcement
  ("by threatening to remove misbehaving Newsrooms from the registry") and censorship-resistance at
  once. Civil funded 14 newsrooms and convened the **Civil Council** of journalism veterans "as a kind
  of supreme court" — a challenger's stake was "a kind of bet that the Civil Council would ultimately
  agree."
- **What happened.** The token sale opened 2018-09-18, after the ICO boom had crashed; "regulatory
  concerns meant that the process of buying tokens was complex and confounding for many in the target
  audience of journalism fans". It raised under $2M of an $8M goal and shut down mid-2020. Several
  newsrooms survived: the *Colorado Sun* on membership, *Popula* seeding the Brick House cooperative.
  ConsenSys founder Joe Lubin called it "the most successful failed token launch in history".
- **The wiki's lessons.** "**Design around humans.** Civil's token-curated registry was not crypto all
  the way down; it was a prediction market ultimately accountable to the Civil Council, a group of
  values-centered humans. It is an example of how to use cryptoeconomic systems to amplify, rather
  than suppress, human values." "**Reaching beyond the choir is hard.**" "**Timing is cruel.**" And
  "**If all else fails, fund public goods.** Civil itself did not succeed long-term, but its
  investments in newsrooms seeded several important projects that have survived."

## ConstitutionDAO — 11–18 November 2021

- **What it tried.** To buy one of 13 surviving original copies of the US Constitution at Sotheby's.
  It "reached over 17,000 people and raised nearly $48 million in just a week", motivated by "owning a
  piece" of the document.
- **What happened.** It lost the auction: "several million dollars were needed in reserve to properly
  care for the document, making a $43.2 million bid beyond what the DAO could afford." The refund was
  the real damage — Ethereum gas fees were high and flat, so against a "$217 median contribution"
  small contributors "stood to lose most (if not all) its value in fees." The wiki's own summary:
  "this story illustrates the risk of projects that lack foresight and risk management. But it also
  demonstrated the willingness of large numbers of people to raise large sums of money for something
  they believe in."
- **The wiki's lessons.** "**Owning even a little of something important has wide appeal.**" "**New
  tech can give an old document new life.**" And "**A lack of contingency plans causes trouble.**
  Perhaps the greater disappointment after losing the auction was that many contributors lost their
  contributions to gas fees."

## SpiceDAO — 22 November 2021–28 July 2022

- **What it tried.** Formerly DuneDAO, it bought a rare copy of Jodorowsky's *Dune* production bible
  for €2.66M (~89× estimate), "with plans to make the book public (to the extent permitted by law) and
  produce an original animated limited series", governed by the SPICE token. Co-founder Soby put down
  the cash himself to avoid ConstitutionDAO's fate — the seller would not take ETH — and a later round
  raised $11.8M in ETH and fiat.
- **What happened.** "The community soon learned that the book is already free online and owning the
  Dune Bible did not automatically confer ownership rights and copyrights on them (just like owning a
  Batman comic doesn't give you the rights to make a film on it)." Reproduction plans hit the Herbert
  Limited Partnership; core members resigned; the DAO failed to implement its three-stage redemption
  and dissolved, paying SPICE holders in ETH.
- **The wiki's lessons.** "**DYOR (Do Your Own Research).** It is important to understand ownership
  logistics when taking up ventures to fund initiatives that buy tangible assets with the aim to
  produce something from them." "**Owning even a little of something important has wide appeal.**" And
  "**Crowdfunding is powerful with robust initiatives.** The SpiceDAO was able to raise $11.8 million
  in ETH but the vision for the collected funds wasn't well planned out."

## The wiki's recurring lesson headings

The wiki reuses identical lesson titles across stories, which is the closest the section comes to a
taxonomy:

- **"Timing is cruel"** — Bitnation, Backfeed, Civil (3 of 7)
- **"Reaching beyond the choir is hard"** — la'Zooz, Civil
- **"Start small"** — la'Zooz, The DAO
- **"Owning even a little of something important has wide appeal"** — ConstitutionDAO, SpiceDAO
- One-offs: "Cryptoeconomics has limits", "Design around humans", "If all else fails, fund public
  goods", "Public goods thrive on the strength of the community", "Smart contract audits are
  important", "A lack of contingency plans causes trouble", "New tech can give an old document new
  life", "DYOR", "Crowdfunding is powerful with robust initiatives".

## Open questions and debates

- **"Timing is cruel" is the most-used lesson and the least actionable.** The wiki never distinguishes
  a project that was early from one that was wrong; by its own framing "lousy ideas… may seem to
  flourish because they appeared at an opportune time", but it applies no test to tell the two apart.
- **Governance failure is under-diagnosed relative to market failure.** Five of seven stories turn on
  a funding event (ICO crash, failed raise, gas fees, auction). Only Backfeed and Civil examine the
  governance mechanism itself; the wiki does not ask whether any of the on-chain governance designs
  would have worked had the money arrived.
- **Selection is partial and the wiki says so.** Contributions come by PR, scams are excluded "unless
  they furnish especially interesting lessons", and the sample is small — so absence of a project is
  not a judgement about it.
- **The bridge to patterns was never built.** The index promises that lessons "may later be shaped
  into patterns"; no pattern in [[dao-governance-patterns]] cites a story, and no story cites a
  pattern.
- **The wiki reports allegations without resolving them.** The Bitnation entry relays Cryptoswede's
  claims about hate-group ties and misappropriated ICO funds with no statement of whether they were
  ever substantiated or answered.

## Related

- [[dao-governance-patterns]] — the sibling section stories were meant to feed
- [[governance-pattern-language]] — the wiki's stated method for turning recurring experience into form
- [[zodiac-standard]] — the documentation layer of the same archived wiki
- [[gnosis-guild]] — the wiki's initiator
- [[network-nations]] — where the wiki says Bitnation's vision continued

## Source

`raw/archived/zw-stories-index.md` · `raw/archived/zw-stories-collection.md` (all 7 story pages
concatenated), from `https://github.com/gnosisguild/zodiac-wiki` @
`224ff2067317d4a849fd14ce7aa4921d3fae3f2e` (2026-02-17), the source repo of the now-redirected
`https://zodiac.wiki/` · ingested 2026-09-12.
