---
created: 2026-11-08
source: Tom (orchestrator session, Phase 25 canvas review follow-up)
area: funding / governance
---

# Quadratic funding rounds for communities and groups

**Idea (Tom, 2026-11-08):** let a community, or a group, run a quadratic funding (QF) round as one of its funding funnels. In a round, a matching pool is split across projects according to how many people back each one, not how much money each backer gives. Tom worked on these projects, which are close to his heart:
- **MACI** (Minimal Anti-Collusion Infrastructure; PSE), public-goods use case: https://maci.pse.dev/docs/v2.x/use-cases/public-goods. MACI uses zero-knowledge proofs to make QF votes private and resistant to bribery and collusion.
- **clr.fund** (https://clr.fund/#/): a QF app built on MACI. It has recipient registries, a matching pool, contribution rounds and a tally.
- **Updraft** (https://github.com/UpdraftFund): repos updraft-contracts, updraft-subgraph, updraft-schemas, updraft-frontend-lit-ts and updraft-guide. Tom sees it as related to this idea.

**How it might fit LocalNodes (unscoped, for the phase that takes it):**
- **Matching pool:** the community fund (Phase 28) or a group fund. Releasing the pool is a normal passed vote (the Snapshot → Reality path), so the host never moves money (Ostrom 7).
- **Eligible contributors:** members who hold the member hat. Sybil resistance is the core problem of QF, and it ties into the reputation and trustgraph ideas in `2026-11-08-reputation-weighted-votes.md`.
- **Projects:** group proposals or community projects that already exist as Drupal content.
- **Counting:** QF is one more pluggable way to count, next to one-person-one-vote, reputation and trustgraph weighting (Phase 25 D-39 stores the counting strategy as data).
- **North star:** members never pay gas (no-user-gas). MACI's operator and the tally proofs need a clear owner that isn't the host, or a host-run operator whose power is limited and auditable.
- **Cross-node:** Phase 36 already specs cross-node proposal funding. A QF round across federated nodes is a natural later extension.

**Open questions:**
1. Is MACI v2/v3 deployable on our test network, and what does the coordinator need to run?
2. Can clr.fund's contracts be reused, or should we only follow their pattern?
3. Should the pool be in stablecoins only, or in community currencies too (NORTH-STAR: "community currencies later")?
4. Which phase or milestone takes it? It probably comes after Rung 2 (Phase 35), as part of the funding-funnel work.

Related: `2026-11-08-reputation-weighted-votes.md`, `2026-11-08-group-fee-sustainability.md` (both being filed by the Phase 25 lane), `.planning/gtm/NORTH-STAR.md`.
