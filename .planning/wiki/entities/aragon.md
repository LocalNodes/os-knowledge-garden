---
title: Aragon
created: 2026-09-12
updated: 2026-09-12
type: entity
tags: [dao, governance, policy, self-described]
sources: [raw/articles/aragon.md]
confidence: medium
---

# Aragon

## What the source says

Aragon's own home page (aragon.org, fetched 2026-09-12) describes the project in its page
metadata as "The Home of Onchain Organizations" and states that "Aragon gives organizations the
tools to build, govern, and accrue value effectively onchain."

The site presents three product areas in its own words:

- **Security / access control** — Aragon's site says it provides "Access control and safeguards
  for protocol operations", letting organizations "structure how critical actions are approved and
  executed to reduce risk and remove single points of failure."
- **Governance and ownership** — Aragon's site says it offers "Flexible governance solutions for
  projects at every stage", and that teams "design governance processes to manage protocols and
  assets onchain using modular primitives that balance speed and safeguards."
- **Tokenomics** — Aragon's site states that "Our tokenomics stack gives protocols the tools to
  design, distribute, and accrue value."

Aragon describes its own architecture with three claims: "Modular by design — Upgrade and evolve
without redeployments"; "Proven and secure — Audited, battle-tested, and trusted with $35B+"; and
"Built for scale — Powering thousands of organizations across chains."

Beyond products, Aragon's site says it contributes "standards and coordinated advocacy that make
ownership clearer, policy more grounded, and onchain infrastructure more resilient." It names two
such efforts: the **Ownership Token Framework** (otf.aragon.org), which Aragon describes as a way
to "evaluate tokens on enforceable ownership, value accrual, and verifiable evidence"; and the
**Ethereum Protocol Advocacy Alliance (EPAA)**, which Aragon describes as "Ethereum protocol teams
bringing builder expertise into policy so regulation is grounded in how onchain infrastructure
actually works."

## Key facts and dates

- Self-reported figures on the page: **founded 2017**, **10K projects launched**, **$35B assets
  governed**. These are Aragon's own numbers, not independently verified here.
- Aragon lists as users of its stack: Lido, Polygon, Katana, Boundless, Curve, Yieldbasis and Taiko
  (logo wall, "Trusted by").
- The blog items dated on the page: "Aragon 2025: DAOs 2.0" (Jan 29, 2025), "Introducing Taiko's
  Optimistic Onchain Governance" (Jan 15, 2025), "The Next Generation of Onchain Organizations"
  (Mar 20, 2025), "The Value Accrual Toolkit: Tokenomic Primitives for Network Incentive Alignment"
  (Mar 28, 2025).
- The one product name the page states explicitly is **Aragon OSx**, mentioned in the Geo Genesis
  blog teaser: Aragon describes Geo Genesis as "a global application designed to share and organize
  information into collaborative hubs, governed on Aragon OSx." No version number is stated on the
  page.
- Aragon's "DAOs 2.0" teaser states its current framing of the problem: "There is no use in making
  DAOs unstoppable if they stop organizations from being effective."

## Open questions and debates

- The source raises, but does not resolve, a tension it names itself: unstoppable DAOs versus
  organizational effectiveness ("DAOs 2.0"). The page gives no criteria for where Aragon draws that
  line.
- The home page says nothing about the commons, public-goods funding, or non-profit / community use
  cases. Its stated audience is protocols, treasuries and tokenomics — the example customers are
  L2s and DeFi protocols.
- The page gives no module list, no version numbers, and no license for Aragon OSx; those would
  have to come from Aragon's developer docs, which this scrape did not cover.
- The self-reported "$35B assets governed" and "10K projects launched" figures carry no date or
  methodology on the page.

## LocalNodes position

LocalNodes decided (Tommy, Slack 2026-09-11, `.hermes.md` Purpose): "The lineage is commons
coordination, governance and funding (Commons Stack, TEC, Giveth, Gitcoin, Greenpill, Aragon,
Colony, Moloch, Zodiac), not Web3 for its own sake."

Aragon is therefore recorded here as lineage — a governance-tooling reference point — and not as a
dependency. `.hermes.md` Purpose says nothing about adopting Aragon software; the LocalNodes stack
it names is a maintained fork of [[open-social]] on the Drupal primitives siwe_login,
safe_smart_accounts and group_treasuries.

## Related

- [[localnodes]] — the project whose stated lineage names Aragon
- [[colony]] — another DAO-tooling project named in the same lineage sentence
- [[moloch-dao]] — the minimalist grants-DAO end of that lineage
- [[zodiac]] — Safe-based permissioning, also named in the lineage

## Source

`raw/articles/aragon.md` · https://aragon.org/ (resolved to https://www.aragon.org/) ·
fetched 2026-09-12
