---
created: 2026-11-25
title: The administrators' message list shows who proposed a decision or payment (launch gate)
area: site-wide message list (/admin/content/message); the message entity's author on REST and JSON:API (both off by default)
source: Codex read of phase 43's code at c28d8b51 (P1#3), `.chief-reviews/codex-43-code-c28d8b51-one-list.md` item 12 in the p43-proposals-feed worktree
severity: HIGH (the reviewer's rating; kept)
gate: launch gate. The laptop lead's ruling, 11-25: its own piece of work, one rule for all messages, not a special case for cards.
---

A card's activity message is stored with the proposer as its author. The administrators' message list shows that author to an administrator who is not a member of the group; the two data interfaces would too on a site that turned them on. Registers D29 and D30 say a non-member, site managers included, is not shown who proposed.

Wanted: one rule for the author of any message about a group's members-only matter on site-wide lists and data interfaces, with a test per surface. Phase 43 lists this as not held.
