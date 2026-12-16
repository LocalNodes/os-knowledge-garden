---
created: 2026-11-08
title: True automatic member votes through a contract (claims hatter), after a contract review
area: governance
source: Phase 25 25-ORCH-INBOX answer on D-33 (orchestrator, 2026-11-08), option (c)
files:
  - .planning/workstreams/v4/phases/25-group-governance-snapshot-zodiac-hats/25-CONTEXT.md
  - .planning/workstreams/v4/phases/25-group-governance-snapshot-zodiac-hats/25-ORCH-INBOX.md
  - .planning/workstreams/v4/phases/25-group-governance-snapshot-zodiac-hats/25-UI-SPEC.md
---

## Problem

Tom asked that new members be given a vote automatically (D-33). Phase 25 builds the fallback: with the setting, now labelled "Add new members to the approval list automatically", a new member who connects a wallet is pre-selected on Approve new members and organizers get a notice. Organizers still approve the batch with the group fund's threshold, so the member doesn't get a vote by themselves.

## Why Phase 25 couldn't do more

- The Hats tree is fixed by D-17 and D-28: the member hat is `<top>.1`, and its only admin is the top hat, which the Group Safe wears. A Hats claims hatter (or any delegate minter) can only mint hats below a hat it wears, so the member hat would have to move under a hatter hat.
- Group membership is a Drupal fact. A rule that mints on it without an owner's signature trusts a writer the host runs, which gives the host power over who votes (Ostrom 7).
- A claims hatter, eligibility module or Zodiac Roles scope is a new contract integration, and none had a contract review in Phase 25.

## Explore later

1. A Hats claims hatter (for example MultiClaimsHatter) wearing a hatter hat, with the member hat moved beneath it, set up in the owners' own setup batch so the Safe authorizes it.
2. An eligibility rule that needs no host trust: for example, admission signed by a group manager's own wallet, or a Safe-approved allowlist updated in batches.
3. A contract and package review before any community uses it (Tom's call on the reviewer).
4. Phase 26: the setting itself may become a setting that only a passed vote can change (see `2026-11-08-phase-26-settings-by-proposal.md`).
