---
created: 2026-11-11
title: Sweep fairness across all five sweeps before NUXT_CAPACITY_MAX_SITES is set to 50 or more
area: onboarding
gate: launch
source: orchestrator waiver on 23-43 (23-ORCH-INBOX.md, answer to the R3-2 escalation, and the correction of 2026-11-11); Codex confirming passes 3 and 4 (23-43-CODE-REVIEW.md)
---

## Problem

Do this before `NUXT_CAPACITY_MAX_SITES` is set to 50 or more. The cap is 6 today (set on 2026-11-11; nothing sold), so the orchestrator's waiver on 23-43 holds only while Tom's number stays under 50.

Each QStash sweep step reads the 50 oldest due members of its index (`REFUND_SWEEP_LIMIT`, `BILLING_SWEEP_LIMIT`, `HELD_SWEEP_LIMIT`, `SWEEP_LIMIT`). A member that a run cannot finish, and that keeps its score, is read again first on the next run. Fifty such members at once keep a 51st from ever getting a pass. For a sign-up that carries a Stripe subscription, that breaks the 23-43 rule: "A sign-up never leaves every sweep while its Stripe subscription can still renew." Its record can expire after 72 h with the subscription still live.

What is known (localnodes-onboarding at 229df3f):
- **`sweep:refund`:** fixed for members whose pass runs (23-43 R3-2: `refundTick` re-scores a served member). Still open for a member whose lifecycle lease is busy, or whose pass fails before the tick applies: it keeps its score.
- **`sweep:held`:** open. Pinned by the test "KNOWN GAP, sweep:held" in `tests/unit/refund.test.ts`.
- **`sweep:teardown`:** open. Pinned by "KNOWN GAP, sweep:teardown" in the same file. A sign-up left in `tearing_down` after a refused or failed delete also stays a member for good.
- **`sweep:billing`:** reaches the 51st in the tested case (a failing activation), because each try writes a later due time. Not proven for every path.
- **`sweep:stops`:** not tested. It carries no subscription, but the same starvation would delay stops.

Codex's text, pass 4 (2026-11-11):

> Full fairness still fails if 50 oldest members repeatedly fail before their tick applies or remain busy: selection stays at offset zero (refund.ts:531), and a busy lease returns before ticking (lifecycle.ts:2029). Their unchanged scores can still starve the 51st. Equal scores alone cause only temporary delay with advancing run times. [...] Attach the refund pre-tick/busy starvation above and the meaningful held/teardown KNOWN GAP tests (refund.test.ts:1414, refund.test.ts:1428) to "sweep fairness across all five sweeps before capacity is raised above 50." Use paging that advances past unsuccessful members.

Codex's text, pass 3 (2026-11-11):

> Starvation at refund.ts:516 can abandon an uncancelled subscription after refund, allowing further charges for an undelivered site. Ensure bounded, fair service before TTL expiry through pagination or rotation; add a 51-record regression.

## Steps

1. Give all five sweeps one shared read that is fair by construction: page through every due member within a run's time budget, or keep a cursor that moves past members a run could not finish (busy, or an error before any write).
2. Turn the two KNOWN GAP tests into fairness tests, and add the busy-lease and fails-before-the-tick cases for `sweep:refund`, and 51-member tests for `sweep:billing` paths and `sweep:stops`.
3. Give every sweep step a `waiting` count like the refunds step's.
4. Run it through a Codex review with the rule quoted, since it is a money path.
