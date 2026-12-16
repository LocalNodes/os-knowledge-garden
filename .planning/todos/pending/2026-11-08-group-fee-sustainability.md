---
created: 2026-11-08
title: Groups cover or contribute to their own network fees, with a fee limit that grows with what they contribute
area: governance / treasury
source: Tom, Phase 25 canvas review (board 9), recorded as D-38 in 25-CONTEXT.md
files:
  - repos/gas-sponsor-relayer/src/cap.js
  - .planning/workstreams/v4/phases/25-group-governance-snapshot-zodiac-hats/25-CONTEXT.md
---

## Problem

In Phase 25 the community covers every group's network fees out of one community relayer, under one monthly spend cap (D-01, D-19). Tom wants groups to be able to pay their own way:
- Groups could cover their own network fees.
- Groups could add to the community's fee pot through donations, membership dues or fees.
- A group's fee limit could grow with what it contributes.

Tom ties this to group autonomy and to the system paying for itself.

## Scope

This belongs to the milestone's sustainability or treasury phases, not Phase 25.

Phase 25 constraints (D-38):
- The community-covered monthly limit stands.
- The relayer's spend cap stays per community.
- No Phase 25 design may block a later per-group sub-cap.

## Starting points

- The relayer's cap (`src/cap.js`) already records each spend and reservation, and knows which Safe it was for. A per-group sub-cap could key the same ledger by Safe.
- `GET /status` exposes the cap window (`monthStartsAt`). A per-group view would add each group's spend and limit.
- Contributions would need a way to credit a group, for example a payment into the community's fee account tagged with the group, or dues paid into the group's own Safe that then pays its own fees.
