---
created: 2026-11-08
title: Optional name for a payment recipient who has no account on the site
area: governance
source: Phase 25 25-ORCH-INBOX answer on D-29 (orchestrator, 2026-11-08), option (b)
files:
  - .planning/workstreams/v4/phases/25-group-governance-snapshot-zodiac-hats/25-UI-SPEC.md
  - .planning/workstreams/v4/phases/25-group-governance-snapshot-zodiac-hats/25-ORCH-INBOX.md
---

## Problem

D-29 (Tom, 2026-11-08) says payment rows read "Amount / Paid from / Pay to", with names and never addresses. When a proposal pays an account ID pasted into the payment form, the recipient has no account on the site. Phase 25 shows "Pay to: An account outside the group", linked to a small recipient page with the account ID, Copy ID and the public record link.

## Idea (later add, names-not-addresses north star)

- The payment form could ask for an optional "Recipient's name" when an account ID is pasted.
- The proposal page would then show that name, still linked to the same recipient page.
- Decide whether the name is free text from the proposer, and how members can tell it isn't a verified identity.
