---
created: 2026-11-11
title: The sign-up repair command (parked plan 23-44) before NUXT_PAID_SIGNUPS_ENABLED is ever set
area: onboarding
gate: launch
source: orchestrator answers of 2026-11-11 in 23-ORCH-INBOX.md (option (b) on record repairs; option (c) on the kept free site) and the ruling "pilot grade before launch grade" of the same day
---

## Problem

Do this before `NUXT_PAID_SIGNUPS_ENABLED` is ever set to true. The first pilots are invited, free and few, so no repair can be due before then.

After a flag in `reconcile:flags`, a person may have to change a sign-up record (onboarding `4b4a645`). No script, route or transition does any of these today, and nothing ever removes a flag member. Typing `HSET` or `ZADD` by hand would skip the lifecycle lock and the checked Lua steps that 23-43 enforces, on the money path. Until this is built the runbook (`.planning/gtm/LAUNCH-RUNBOOK.md`) says, for every such case: "stop and tell the orchestrator; do not edit Redis by hand".

## Design (approved by the orchestrator, 2026-11-11; parked, not started)

`scripts/ops/signup-repair.mjs` in the onboarding repo. Named repairs only, five of them. A sixth is a new inbox entry, not an addition in passing.

- **adopt**: after `stripe_unclear`, `multiple_subscriptions` or `paid_in_review`, when Stripe shows exactly one right subscription for the provision: write it as `pendingSubscriptionId`, set `billing` back to pending and put the sign-up back in `sweep:billing`.
- **advance**: after `stripe_unclear` (none found in Stripe), `idempotency_mismatch` or the `billingTries` cap: move `subscribeAttempt` or `payAttempt` on, set `billing` back to pending, back in `sweep:billing`. Today the `pending` row refuses `review` and `rejected`.
- **refund-finished**: after a refund finished by hand in Stripe: set `refundDone` and `refundSucceededAt`, clear `refundProblem`. Today no row clears `refundProblem`, and `refundSucceeded` requires it empty.
- **cancel-closed**: after `refund_problem:{sid}:cancel`, when Stripe shows the subscription canceled or absent: record the cancel as done so the sign-up can leave `sweep:refund`. The rows `refundCancelled` and `refundProblemSettled` exist but only code calls them.
- **flag-done**: mark a dealt-with flag so the reconciliation stops listing it. It must refuse a `late_activation:{sid}:kept:…` flag: those stay as the register of kept, unsubscribed free sites (answer (c)).

Each repair runs under `withLifecycleLock`, goes through a new checked transition with its Lua twin, and is `--dry-run` by default.

**Rule first, as in 23-43.** Every repair gets a row in the rule table before any code, so the rule "A sign-up never leaves every sweep while its Stripe subscription can still renew." is tested for each one before any review.

**Reviews.** One Codex plan review, then one Codex code review with the 23-43 bar: a finding holds the merge only if it can lose or double-charge money with fewer than 50 sign-ups. The two-round breaker applies.

**Order when it is taken up.** Before the live hard paths (todo `2026-11-11-live-hard-paths-before-paid-signups.md`), because that run stages a refund.

## Also for B-2 (same gate)

A kept free site (`late_activation…kept` flag with `cancel` in its steps) has no subscription and is never re-subscribed by hand. B-2 must give every kept, unsubscribed site a billing home before the first full-price renewal.

## When done

Change the runbook's "Record repair" lines to name the repairs, and remove the runbook's hand-kept "dealt with" list in favour of `flag-done`.
