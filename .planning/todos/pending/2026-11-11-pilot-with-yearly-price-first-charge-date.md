---
created: 2026-11-11
title: A pilot code on a yearly price — after a yes, the first charge falls at the yearly renewal, not at the pilot end
area: onboarding-billing
gate: launch
source: orchestrator 15:07 entry, the yearly half of the once-coupon guard question
---

**What happens today.**
- With a yearly price and a 100%-off coupon (repeating N months, or `once`), the first yearly invoice is $0.
- Billing sets `cancel_at` at the frozen pilot end with `proration_behavior: 'none'` (`server/utils/billing.ts`, the create params).
- With no yes, the subscription ends at the pilot end and nothing is charged.
- With a yes before the end, `cancel_at` is removed and the subscription runs on to its first renewal, a year after checkout. That renewal is the first charge.

**Why it is not a charge without a yes.** No invoice falls between checkout and the pilot end, and the cancel makes no proration. The organizer gets free months the page never stated. Words that give a first-charge date ("starting {date}") would be wrong.

**Why it waits.** Production's price is monthly. A yearly price needs an operator to change `NUXT_STRIPE_PRICE_ID`.

**Fix (pick one when a yearly price is planned):** refuse a 100%-off code on a price longer than a month, or make continuing put a `trial_end` / billing-cycle anchor at the pilot end. Test it in the Stripe sandbox.

**Before:** any price other than monthly is configured in production.
