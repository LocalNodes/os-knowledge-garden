---
created: 2026-11-08
title: Phase 26 settings by proposal — group settings Phase 25 freezes at setup
area: governance
resolves_phase: Phase 26 (Settings Under Proposal Control, GOV-06)
files:
  - .planning/workstreams/v4/phases/25-group-governance-snapshot-zodiac-hats/25-CONTEXT.md
  - .planning/workstreams/v4/phases/25-group-governance-snapshot-zodiac-hats/25-RULINGS-1108.md
  - .planning/workstreams/v4/ROADMAP.md
---

## Why

Phase 25 sets several per-Group settings once, at voting setup. After setup only a passed vote may change them, and that path is Phase 26 (Ostrom 3). Phase 26's planner should treat each item below as a setting that must be changeable by proposal, or say why not.

## Settings Phase 25 freezes at setup

1. **Safety check length (D-32, Tom, 2026-11-08).** The organizer sets the Reality timeout at voting setup (empty field, "1 hour" hint, at least 1 hour for every real Group; only test groups go shorter). After setup it changes **only through a passed vote**. On chain this is the Reality module's `setQuestionTimeout`, callable only by its owner, the Group Safe, so the change is a Safe transaction executed through the Group's own Reality module after a passed proposal. The Drupal record (`safe_governance`, 25-11) refuses to change `reality_timeout` once setup is ready, so Phase 26 needs the proposal-driven path that updates both the module and the record.
2. **Quorum, voting period and proposer rule (D-06, D-15, D-28).** Stored in the Snapshot space settings; Phase 26's core work.
3. **"Add new members to the approval list automatically" (D-33, relabelled 2026-11-08).** A Drupal-side setting on the same record. Decide whether a passed vote is needed to change it, or whether organizers may change it directly.
4. **Voting strategy (D-39).** Stored as data (a strategy name plus params) on the record so a later phase can change vote weighting without a migration. A change reaches the space through the settings path above. See `2026-11-08-reputation-weighted-votes.md`.

## Inputs

- 25-CONTEXT.md D-28 to D-39; 25-11 (the record and its constraint), 25-16 (the setup batch that sets the timeout), 25-UI-SPEC V6 and V7.
