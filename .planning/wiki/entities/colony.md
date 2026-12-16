---
title: Colony
created: 2026-09-12
updated: 2026-09-12
type: entity
tags: [dao, governance, funding, self-described]
sources: [raw/articles/colony.md]
confidence: medium
---

# Colony

## What the source says

Colony's own home page (colony.io, fetched 2026-09-12) leads with "DeFi for Teams — Manage money,
together", and its page metadata describes the product as "Decentralized Finance Tools for Teams":
"Effortlessly manage shared funds with Colony's all-in-one payment suite."

Colony's site describes the suite as covering "from simple transactions to complex financial
operations", and says the tools "adapt to your needs" "whether you're running a small team or a
large DAO". The payment types it names for itself are:

- **Flexible payments** — Colony's site says it handles "a one-off payment or a complex transaction
  using multiple tokens and customizable schedules".
- **Batch payments** — "Upload a CSV file to make batch payments to different recipients using
  multiple tokens."
- **Streaming salaries** — Colony describes "continuous payments at agreed rates without upfront
  funding", for "salaries, retainers, or recurring payments".
- **Smart splits** — dividing a pot of funds "between many recipients", with "equal splits, custom
  percentages, or automatically allocate based on team reputation".
- **Staged payments** — escrow for "multi-phase projects": "Allocate funds upfront and release them
  in stages as milestones are met."
- **Crypto to fiat** — Colony's site states "You send $USDC, they receive $USD or €EUR in their bank
  account", and that "A low 1% off-ramping fee applies."

On structure, Colony's site says organizations are divided "into focused teams, enhancing
accountability and efficiency", assigning "specific responsibilities, resources, and decision
methods to each team while maintaining overall organizational coherence."

Colony's most distinctive self-description is its **decision methods** table, which it presents as a
deliberate trade-off between control, trust, speed and security:

| Method | Colony's stated characterisation |
| --- | --- |
| Individual | "Quick but requires high trust and has lower security"; full power for permitted actions; fast; "single point of failure" |
| Multisig (M of N) | "Balanced approach with shared responsibility"; requires a simple majority; medium speed; "majority must be compromised" |
| Lazy voting | "Most decentralized, highest security, but slowest process"; "action proceeds unless opposed"; "usually takes several days"; "majority of reputation must be compromised" |

Colony's site frames the point of combining these with nested teams as letting organizations
"maintain a decentralized ethos at the core while enabling swift action at the edges, creating a
balance between decentralization and operational efficiency."

## Key facts and dates

- Access state at fetch time: the page's call to action reads "**Early access closed**".
- Chain support, per Colony's own wording: "multichain interoperability … across most
  EVM-compatible blockchains while keeping costs low through **Arbitrum-based governance**".
  Ethereum, Optimism and BASE logos appear under a "Coming soon" label.
- Pricing, in Colony's words: "Colonies are free to create, and there are no upfront or monthly
  subscription fees", "No user caps, team sizes, or transaction limits", onchain "gas costs are
  covered on Arbirtum" [sic], and a "Small percentage on select transactions (clearly indicated)".
- Colony names its own token as **CLNY** (linked as colony.io/clny) and its GitHub organisation as
  `joincolony`. No version numbers or contract/module names are stated on the page.
- Copyright line on the page: "**Metacolony Inc.** All Rights Reserved, **2024**".
- Investors Colony lists for itself: Green Field, Eden Block, The Ready, Anmi Capital, Bixin
  Ventures, Signum Capital, The LAO, Continue Capital, LD Capital.

## Open questions and debates

- **Reputation** is load-bearing in Colony's own security claim for lazy voting ("majority of
  reputation must be compromised") and in smart splits ("automatically allocate based on team
  reputation"), but the home page never defines how reputation is earned, decayed or measured.
- The page does not say whether Colony is still actively developed: "Early access closed", a 2024
  copyright, and "Coming soon" chain labels sit alongside each other without dates.
- Colony presents itself as DeFi/treasury tooling for teams, not as commons governance. The source
  makes no claim about public-goods funding or community ownership.
- The 1% off-ramping fee and "small percentage on select transactions" are the only fee figures
  given; the page does not enumerate which transactions carry them.

## LocalNodes position

LocalNodes decided (Tommy, Slack 2026-09-11, `.hermes.md` Purpose): "The lineage is commons
coordination, governance and funding (Commons Stack, TEC, Giveth, Gitcoin, Greenpill, Aragon,
Colony, Moloch, Zodiac), not Web3 for its own sake."

Colony is recorded here as lineage. `.hermes.md` Purpose does not name Colony as a dependency; the
LocalNodes treasury primitive it does name is the Drupal module `group_treasuries` on the
[[open-social]] fork.

## Related

- [[localnodes]] — the project whose stated lineage names Colony
- [[aragon]] — named in the same lineage sentence, overlapping governance-tooling space
- [[moloch-dao]] — a contrasting, deliberately minimal DAO design
- [[zodiac]] — the permissions/decision-method problem approached from Safe

## Source

`raw/articles/colony.md` · https://colony.io/ (resolved to https://www.colony.io/) ·
fetched 2026-09-12
