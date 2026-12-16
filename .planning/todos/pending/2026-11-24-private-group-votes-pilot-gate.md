---
title: A private group's votes go to the public voting service; answer needed before a pilot site has one
created: 2026-11-24
area: governance
gate: pilot
---

Filed by the laptop lead on 2026-11-24 from the architecture lane's owner question ARCH-08 (`lead-handoff/questions/ARCH-08-private-group-votes-public-record.md` on the desktop).

## The fact

When a member of any group publishes a vote ("Propose a payment" or "Propose a decision"), the title, full text, choices, the proposer's account ID and, for a payment, who is paid and how much are sent to the public voting service at once. Each vote shows the voter's account ID, choice and reason. The group's privacy setting on the site plays no part (`safe_governance/src/Service/ProposalPublisher.php:178`, `ProposalBuilder.php:163-175`). The only gate today is the notice each member ticks before their first publish.

## What is open

The owner has not yet answered ARCH-08. The lanes carry option B as a working assumption (members-only and secret groups do not use public votes; they decide with the site's own decision record and pay through their approvers), but nobody has built the check, because taking a working door away from a kind of group needs the owner's word.

## The gate

Before any pilot site has a members-only or secret group with voting turned on, one of these is true:

1. ARCH-08 is answered and what it decided is built (for B: the feature switch refuses public votes for members-only and secret groups, and the "Propose a vote" door is not offered to them), or
2. the pilot site has no members-only or secret group with a fund or voting on, checked by hand at set-up and written in the pilot's set-up record.

The demo content has one members-only group (Mendwell Stewards Circle in `localnodes_demo`). No demo site has votes today.

## Why this is a pilot gate and not a launch gate

The owner's earlier statements point one way: that a private group's decisions stay private (2026-11-24), and that users should feel free to communicate without feeling that someone can snoop (2026-11-12). A first pilot with a private group that votes would break both on day one, and what is published cannot be taken back.
