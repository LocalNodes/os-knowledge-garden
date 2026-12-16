---
created: 2026-11-06
title: Explore an Open Collective-style funding funnel for communities and allied groups
area: product
resolves_phase: after 21.1 (placement to be decided)
files:
  - .planning/workstreams/v4/ROADMAP.md
  - .planning/gtm/POSITIONING.md
---

## Idea

Tom (2026-11-06), on the landing-page question "What projects near me need funding right now?": he asked how to make an Open Collective-style funding funnel for these communities and groups, and how to make this question viable so groups can coordinate and distribute resources accordingly.

The roadmap already has:
- each Group's treasury and balances (Phase 21);
- a treasury-aware assistant that helps draft proposals (Phase 21.1);
- proposals and votes (Phases 25 onwards);
- a spec for communities funding each other (Phase 36).

It doesn't have the public-facing part:
- a group states its needs and shows its budget and progress in the open;
- it takes contributions and reports how the money was spent;
- allied groups find each other's needs and decide together how to divide resources.

## Questions to explore (before placing it on the roadmap)

1. **Model.** What Open Collective does: public budgets, expenses and fiscal hosts. Which parts fit a group with a Safe, and which need a fiscal host for fiat?
2. **What a group shows publicly.** Goals, budget, balance, spending. Members choose what's public; members-only stays the default.
3. **Discovery across groups.** How "needs near me" or "needs in my network" works before federation (Phase 36): a public needs page per site, plus an index or feed that allied sites can read.
4. **Dividing resources.** Pooled funds shared out by vote, or quadratic or retroactive funding rounds (Gitcoin and Allo fit pan.archi's history). Keep the AI advisory only: it can suggest and summarize, but members decide (pan-archi lineage).
5. **Money and legal.** Fiat versus on-chain, who is the fiscal host, tax receipts, and no member gas (GAS-01). Spending, legal and production-risk calls go to Tom.
6. **The landing-page question.** The hero shows "What projects need funding?" with a "Coming" chip until this exists.

## When

After Phases 21 and 21.1 have shown what the treasury really does, so the design builds on real balances and proposals. Next step: a /gsd-explore session, then a roadmap placement.
