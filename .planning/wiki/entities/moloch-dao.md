---
title: Moloch DAO
created: 2026-09-12
updated: 2026-09-12
type: entity
tags: [dao, governance, funding, public-goods, self-described]
sources: [raw/articles/moloch-dao.md]
confidence: medium
---

# Moloch DAO

**Source note:** `https://molochdao.com/` could not be fetched on 2026-09-12 — it returned HTTP 403
to a direct request and every Firecrawl engine failed on it. Per the seeding brief this page is
built from the **official Moloch DAO contracts repository README**,
`https://github.com/MolochVentures/moloch` (the `MolochVentures` GitHub org). Everything below is
that README's self-description of Moloch v2.

## What the source says

The README opens with the banner "STEAL THIS CODE" and the repo's own one-line description: "Moloch
whose mind is pure machinery! Moloch whose blood is running money!" It frames the project with
epigraphs from Allen Ginsberg's *Howl* and Scott Alexander's *Meditations on Moloch* (2014).

The README states that "Moloch v2 is an upgraded version of MolochDAO that allows the DAO to acquire
and spend multiple different tokens, instead of just one." It says v2 adds the **Guild Kick**
proposal type "which allows members to forcibly remove another member (their assets are refunded in
full)", allows "issuing non-voting shares in the form of **Loot**", and "fixes the 'unsafe approval'
issue raised in the original Nomic Labs audit."

On design intent the README is explicit: "In developing Moloch v2, we stuck with our **ruthless
minimalism**, deviating as little as possible from the original while dramatically improving
utility. We skipped many features again and believe our design represents a **Minimally Viable
For-Profit DAO**." It says v2 "is designed to extend MolochDAO's operations from purely single-token
**public goods grants-making** to acquiring and spending (or investing in) an unlimited portfolio of
assets."

The mechanics the README names for itself:

- Proposals specify a **tribute token** and a **payment token**, "which can be any whitelisted
  ERC20". Grant proposals "can now be in both shares and a stablecoin payment token to smooth out
  volatility risk, or even skip shares entirely to pay external contractors without awarding
  membership".
- Members can propose **trades** to "swap tokens OTC with the guild bank".
- Two special proposal types exist — whitelisting a token and Guild Kick — and the README states
  both "follow the same voting mechanics as standard proposals (**no quorum, simple majority
  rules**)".
- **Submit → sponsor flow**: anyone may submit a proposal, but it only enters the queue "when a
  member **sponsors** the proposal". The README says this was adopted because, quoting the Nomic
  Labs audit, "Approving the Moloch DAO to transfer your tokens is, in general, unsafe."
- **Pull pattern**: "all token transfers now follow the 'pull pattern'", updating internal balances
  instead of calling out to ERC20 contracts. The README states that "**As a result, the
  `GuildBank.sol` contract has been removed.**"
- **Guild Kick / jail / ragekick**: a passing kick proposal puts a member "in 'jail' until all
  proposals they have voted YES on have been processed, forcing them to stay in the DAO and be party
  to any consequences of those proposals"; 100% of their shares convert to loot, after which anyone
  may call `ragekick`.
- **Loot** is "requested via proposal, issued to specific members and non-transferrable", redeemable
  via ragequit "on par with shares", but carries no vote and no ability to sponsor proposals.

## Key facts and dates

- Repository state as fetched: `MolochVentures/moloch`, **MIT license**, 675 stars, 262 forks, 635
  commits, last commit **Dec 18, 2020** ("Merge pull request #97 from daoeducation/hardhat").
  Contract work in the tree dates from 2019–2020; `v1_contracts/` is retained.
- Named contract and file identifiers stated by the source: `Moloch.sol`, the removed
  `GuildBank.sol`, `GUILD = address(0xdead)`, `ESCROW = address(0xbeef)`, and the `bool[6] flags`
  proposal array `[sponsored, processed, didPass, cancelled, whitelist, guildkick]`.
- Tooling versions the README states: Hardhat tasks (`moloch-deploy`, `moloch-submit-proposal`,
  `moloch-ragequit`, pool tasks), with `hardhat version 2.0.0` shown in its example output.
- Standards the README names for the MolochLAO security tokens: **ERC-1843** (Claims Token Standard)
  and **ERC-1404** (Simple Restricted Token Standard).
- Organisations the README credits with the v2 standard: "a collaborative effort between
  **MetaCartel**, **ConsenSys's The LAO**, and **Moloch**", with the MetaCartel **Venture DAO**
  "expected to be the first deployment of Moloch v2".
- On legal wrapping the README says LAOs "are DAOs wrapped in a legally compliant entity, such as an
  LLC or C-Corp", that they "can enter legal contracts, custody offchain assets (e.g. SAFTs), and
  distribute dividends", and that "Investors in a LAO must be accredited".

## Open questions and debates

- The README itself raises the security debate it inherited: the Nomic Labs audit's finding that
  approving tokens to Moloch was unsafe, and that submitting a proposal formerly "requires three
  transactions (2 approvals, 1 submitProposal call)". It records the fix but not any follow-up audit
  of v2.
- "No quorum, simple majority rules" is stated without discussion of capture risk; the README offers
  the dilution bound and ragequit as the only checks it names.
- The source is a code repository frozen since **2020**. It does not say what MolochDAO itself
  currently does, nor does it mention later lineage (Moloch v3 / Baal, DAOhaus). The live
  `molochdao.com` was unreachable at fetch time, so this page cannot speak to the DAO's present
  state.
- The README's own framing shifts Moloch from "purely … public goods grants-making" toward
  for-profit portfolios. Whether that shift is a departure from the original public-goods purpose is
  not addressed by the source.

## LocalNodes position

LocalNodes decided (Tommy, Slack 2026-09-11, `.hermes.md` Purpose): "The lineage is commons
coordination, governance and funding (Commons Stack, TEC, Giveth, Gitcoin, Greenpill, Aragon,
Colony, Moloch, Zodiac), not Web3 for its own sake."

Moloch is recorded here as lineage — specifically the minimal-mechanism, grants-for-public-goods end
of it. `.hermes.md` Purpose names no Moloch dependency.

## Related

- [[localnodes]] — the project whose stated lineage names Moloch
- [[aragon]] — the modular-framework contrast to Moloch's "ruthless minimalism"
- [[colony]] — named in the same lineage sentence; also treasury-plus-decision-methods
- [[zodiac]] — Safe-based permissioning, named in the same lineage sentence

## Source

`raw/articles/moloch-dao.md` · https://github.com/MolochVentures/moloch ·
fetched 2026-09-12 (fallback: `https://molochdao.com/` returned HTTP 403 / all scrape engines failed)
