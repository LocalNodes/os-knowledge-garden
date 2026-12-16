---
created: 2026-11-06
title: Explore codifying written rules and community/group hierarchies (charter → settings; Subgroup ↔ Hats)
area: product
resolves_phase: before Phase 25 planning (feeds 25, 26, 28, 31, 36)
files:
  - .planning/workstreams/v4/ROADMAP.md
  - .planning/gtm/OSTROM-CHECK.md
---

## Idea

Tom (2026-11-06): he wonders how we can help codify things such as written rules and community/group hierarchies (especially if we implement https://www.drupal.org/project/subgroup).

## 1. Written rules → recorded rules → real settings

- The assistant reads a group's bylaws or charter and drafts a structured summary: quorum, decision thresholds, terms of office, spending limits that need a vote, who can propose. Members review and correct it, and the confirmed version becomes the group's recorded rules (a structured entity, versioned, with each field citing its source passage).
- The recorded rules drive the real settings through Phase 26 ("settings under proposal control"): Safe threshold and signers, Snapshot quorum and strategy, Hats roles and group join settings are proposed to match. Changing a rule means passing a proposal.
- The Phase 31 check (written rules vs. real setup) keeps the two in sync.
- The AI only drafts and flags; members confirm and decide (pan-archi lineage).

## 2. Hierarchies

- In the site: **drupal/subgroup** (groups inside groups, with permissions passed up or down the tree). 3.1.0 and 2.1.0 were released on 2025-01-15 (core ^10.3 or ^11). It's minimally maintained, with 519 reported sites. The project page warns that sites with existing groups have limits and that the tree is set up almost from scratch.
  - To check: our stack runs drupal/group 2.3.1 (Open Social 13.0.2) with flexible_permissions 2.0.1. Is Subgroup 2.x the line for Group 2? Does it work with Open Social's group types, its flexible_group and its stream, and with our group_treasury and social_ai_indexing scoping (Phase 22.3 asks "which group am I in", and a tree makes that "which groups")?
- On the chain: **Hats Protocol** (Phase 25) is a role tree too ("organizer of working group X inside co-op Y").
- The design question: how a Subgroup tree and a Hats tree stay aligned. Which one is the source of truth? What happens to roles when a subgroup moves or closes? How do Safe signers follow?
- Across communities: nesting into larger layers (Phase 36).

## Questions to answer

1. The recorded-rules data model: which fields are universal (quorum, threshold, terms) and which are free text.
2. A Subgroup spike: install it on a throwaway site, check compatibility with Open Social and Group 2.3.1, membership and role inheritance, and what breaks.
3. Subgroup ↔ Hats mapping, and which is authoritative.
4. What members see: a "how this community works" page generated from the recorded rules, with each line cited.
5. Where each piece lands: Phases 25, 26, 28, 31 and 36.

## When

Before Phase 25 is planned. Next step: a /gsd-explore session, then roadmap placement.
