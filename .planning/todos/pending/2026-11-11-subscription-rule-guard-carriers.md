---
created: 2026-11-11
title: Make the subscription rule table's coverage guard use carriers each row would otherwise accept
area: onboarding
source: Codex confirming pass on 23-43 (23-43-CODE-REVIEW.md, "Round 3 confirming pass", disclosure 5)
---

## Problem

`tests/unit/subscription-rule.test.ts` (localnodes-onboarding) ends with a guard: every `TRANSITIONS` row must be walked by the table, or be refused on a sign-up that carries a subscription, or touch no status and no sweep. For the "refused" group the test seeds a generic carrier record. Codex found that a refusal there can come from an unrelated guard. Its example is `retry`: the carrier has no `canRetry`, so the row is refused for that reason and the test says nothing about the subscription.

## Steps

1. For each row in `NO_SUBSCRIPTION`, build a carrier on which the row would apply if the subscription fields were empty, and assert that first.
2. Then add `subscriptionId` (and, separately, `pendingSubscriptionId`) and assert the row is refused.
3. Add a mutation proof: removing `unpaidGuards` from `retry` must fail the test.

Small, test-only, and not a merge gate.
