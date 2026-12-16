---
created: 2026-11-08
title: Reputation-weighted votes based on contributions (EAS attestations), in the spirit of Colony
area: governance
source: Tom, via the orchestrator; recorded as D-39 in Phase 25 25-CONTEXT.md
files:
  - .planning/workstreams/v4/phases/25-group-governance-snapshot-zodiac-hats/25-CONTEXT.md
---

## Problem

In Phase 25 a vote is one non-transferable member hat per linked wallet, unweighted (D-36, D-39). Tom wants vote weight to be able to reflect what a member contributes to the group or the community, in the spirit of Colony's reputation.

## Idea

- Measure contribution by the number of EAS attestations a member has received. The network registry's `eas` field already exists.
- Colony weighted reputation by tokens earned for completed work. LocalNodes is less of a work-management tool today, so attestations fit better.
- A work and bounty layer could come in a later phase.

## What Phase 25 already does to make this possible (D-39)

The group's voting strategy is stored as data (a strategy name plus params) in the per-group voting settings record (D-13), not hard-coded. A later phase can therefore switch a group to another Snapshot strategy without a migration, for example an EAS-count strategy alongside the hats one.

## Tom's notes (D-39 addendum, 2026-11-08)

- **Decay:** Tom likes it. Reputation should fade over time unless renewed (Colony-style).
- **Scope:** reputation is earned and counted per group first. At community level (Phase 28: one vote per group, each group's vote decided by its own members), a group's internal weighting decides its single community vote. A community-wide reputation is a later option, not a default.
- **Who may attest:** look at trustgraphs (github.com/JakeHartnell/trustgraphs, AInima-Collective/trustgraphs). It works like this:
  - Members vouch for each other as EAS attestations.
  - A trust-aware PageRank spreads trust out from curated seed accounts, so a ring of fake accounts vouching for each other stays isolated.
  - An SP1 zero-knowledge proof shows the scores were computed correctly, and an on-chain accumulator stops a prover from leaving out or making up attestations.
  - It is described as "highly experimental". A natural seed set is the group's organizers and the fund's signers.
- **Counting is pluggable per group:** one person one vote (today), quadratic, expert-weighted (trustgraph), or merit-weighted (Colony). D-39 already stores the strategy as data, so each group can choose. Any non-default strategy needs its own research spike, plus a check against the "no host power" rule (Ostrom 7).

## Open questions for that phase

- Does reputation decay over time?
- Is it counted per group or per community?
- How are fake attestations resisted, that is, who may attest?
- Which Snapshot strategy options exist or must be written (an EAS-count strategy alongside the hats one)?
- How does it combine with frozen eligibility at proposal start? The Snapshot X spike (25-SX-SPIKE.md) found that Hats keeps no history.
