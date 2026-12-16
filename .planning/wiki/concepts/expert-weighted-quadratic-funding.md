---
title: Expert-Weighted Quadratic Funding
created: 2026-07-26
updated: 2026-09-12
type: concept
tags: [funding, governance, product-implication]
sources: [raw/transcripts/2026-07-15-experiment-with-expert-weighted-and-tunable-quadratic-funding.md]
confidence: medium
---

# Expert-Weighted Quadratic Funding

## Definition

Expert-weighted quadratic funding is a tunable allocation model that adds credentialed domain expertise to the crowd signals used by quadratic funding. In the proposed [[dao-security-fund|DAO Security Fund]] round, roughly 200 vetted security experts would receive special voting credentials, a small allocation, anonymous ETH to distribute, and a stated 4:1 matching multiplier on their donations.

## Intended benefits and trade-offs

The mechanism tries to combine broad participatory allocation with informed judgment in a technically specialized and adversarial field. Anonymous allocation may reduce interpersonal pressure, while enhanced matching gives expert signals greater influence.

That tuning also creates governance risks. Vetting can become a centralized gate, credentials can be captured or traded, and expert multipliers can overwhelm community preference. The design therefore needs transparent eligibility rules, auditable parameters, conflict disclosures, and evaluation across repeated rounds. These concerns connect it to [[commons-self-governance]] and [[emergency-multisig-governance]].

## Possible product implications (inferred by the wiki — NOT a LocalNodes decision)

- Represent allocation weights and matching parameters explicitly rather than hiding them in code.
- Support multiple credential classes with clear issuers, expiry, and revocation rules.
- Allow private ballots while preserving aggregate auditability.
- Publish simulations showing how expert multipliers change outcomes.
- Compare tunable rounds against unweighted baselines and document who benefits.

## Open questions

- How are experts selected without reproducing incumbent networks?
- What multiplier preserves useful expertise without converting QF into technocratic grantmaking?
- How should sybil resistance and project whitelisting be governed?
- Which outcome measures can reveal whether expert weighting improved security impact?
