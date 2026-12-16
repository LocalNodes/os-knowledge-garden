# 23-45 plan review, Codex round 2 (codex-laptop, 2026-11-11): REVISE, three P2 wording fixes applied after

Reviewed against `daba086`, honoring the words-only split. No files changed.

| Round 1 finding | Status | Why |
|---|---|---|
| 10 | RESOLVED | Reads `promoCodeId` from the authoritative invite hash, preserves existing sessions, and tests that format. |
| 11 | RESOLVED | Classification follows the normalized current code; edits and stale replies are handled; checkout waits until the offer has been shown. |
| 12 | RESOLVED | Initial and failed reads use neutral wording; classification comes through the actual response builder and updates both stage labels. |
| 13 | RESOLVED | Removes the promised later consent and explicitly requires choosing before the end. P02 remains held under the ruling. |
| 14, wording half | NOT RESOLVED | Removes “today,” fixed monthly wording, and the captured-amount implication, but retains a misleading billing-start date. See finding 1. |
| 16 | RESOLVED | “Your free pilot has already ended” covers early cancellation without claiming that 30 days elapsed. |
| 17 | RESOLVED | Removes “subscription” from paid acceptance copy and adds applied-discount coverage. The replacement introduces a separate issue below. |

1. **P2 — Step 1, `continued`: the pilot end is still presented as the billing start.**  
   “From about `{date}` it costs `{price}`, charged to the card you saved” uses the token’s cancellation date, returned by [pilot-end.ts](/home/dev/Code/localnodes/localnodes-onboarding/server/utils/pilot-end.ts:237). Continuing clears cancellation; it does not establish that date as the first charge. Today, the first charge is the first renewal after the coupon period. With a supported yearly Price and a three-month coupon, that can be substantially later than the pilot end. [Stripe’s coupon-duration documentation](https://docs.stripe.com/billing/subscriptions/coupons#coupon-duration) confirms that coupon duration and billing interval differ.  
   **Fix:** remove the implied charge-start date. Describe charging at the first renewal after the free coupon period, using `{price}` as the rate. This needs only a wording change.

2. **P2 — Step 2, “On submit”: the new guard sends empty codes to an endpoint that rejects them.**  
   The plan says to classify the current code through `check-code` before submitting. That endpoint requires a nonempty code and an invited session ([check-code.ts](/home/dev/Code/localnodes/localnodes-onboarding/server/utils/check-code.ts:43)). Following that instruction literally blocks the preserved no-code paid path, including public signup when enabled.  
   **Fix:** explicitly skip `check-code` when the normalized code is empty and use the paid classification locally. Add a no-code submission check that reaches checkout.

3. **P2 — Step 2, paid `code.accepted`: “Your discount starts with your first payment” is false for supported discounts.**  
   A one-time $49-off coupon on a $49 monthly Price is classified as non-pilot by [pilotMonthsOf](/home/dev/Code/localnodes/localnodes-onboarding/server/utils/pilot-end.ts:82). It can cover the first invoice completely; billing accepts that zero invoice without collecting money ([billing.ts](/home/dev/Code/localnodes/localnodes-onboarding/server/utils/billing.ts:1012)). The coupon is then consumed, so the first actual card payment can be an undiscounted renewal. [Stripe documents consumption on first-invoice finalization](https://docs.stripe.com/billing/subscriptions/coupons#coupon-duration).  
   **Fix:** say “Code applied. Your discount starts with your site’s first bill.” Cover a non-pilot discount that makes that bill zero.

REVISE
