# Runbook dry run, Phase 23

The dry run follows `.planning/gtm/LAUNCH-RUNBOOK.md` end to end in Stripe test mode, one step at a time. Fill in a row only when the step has been done. A row stays "open" until it has a date, a result and evidence. Evidence is a log line, a run id, a ledger row or a file name. Never a key, a secret or an email address.

## Runbook steps

| Step | Date | Result | Evidence |
|---|---|---|---|
| 1. Tom confirms launch shape, price, perks and Stripe live mode | open | open | open |
| 2. Launch gate (LANDING.md section 5) | open | open | open |
| 3. Server room | open | open | open |
| 4. Waves | open | open | open |
| 5. Open the public flag | open | open | open |
| Set-up: keys (all 30 NUXT_ keys) | open | open | open |
| Set-up: currency check | open | open | open |
| Set-up: Stripe webhook and retry settings | open | open | open |
| Set-up: QStash schedule and first-run check (five count lines) | open | open | open |
| Set-up: site image | open | open | open |
| Set-up: teardown workflow secrets | open | open | open |
| Set-up: OPS-DIAGNOSIS ledger rows | open | open | open |
| Set-up: pilot coupon and add-pilot | open | open | open |
| Set-up: Resend contact property | open | open | open |
| Set-up: capacity agent | open | open | open |
| Set-up: HOST_REPORT_EMAIL | open | open | open |
| Set-up: OpenRouter key re-check | open | open | open |
| Set-up: reconciliation | open | open | open |
| Set-up: privacy sentence | open | open | open |
| After launch: daily routine | open | open | open |
| After launch: flags and stuck sign-ups | open | open | open |

## Sign-offs the dry run needs

These are the lines Task 3 fills in. They stay "open" here.

| Sign-off | Date | Result | Evidence |
|---|---|---|---|
| D-11 Stripe test mode and webhook events | 2026-11-11 | on record (orchestrator) | `ta5-check.sh` (sha256 matched `c99cc350…16c2`), run by the orchestrator on the laptop, 2026-11-11 11:21 UTC, after the last deploy: `key source: vercel production env` · `account: acct_<redacted>` · `livemode: false` · `endpoint: url=https://localnodes.xyz/api/stripe-webhook status=enabled livemode=false wanted=5 of 5 events=checkout.session.completed,checkout.session.expired,invoice.paid,invoice.payment_failed,invoice.payment_action_required`. **On record (orchestrator, 2026-11-11): livemode false, enabled, 5 of 5 events.** Not shown by the check: the endpoint was moved from the old vercel.app host today (same endpoint, not a new one), so whether `NUXT_STRIPE_WEBHOOK_SECRET` matches it is unproven until an event is delivered; the first dry-run step watches for a 400 on the first webhook. Only one endpoint exists, in test mode. |
| D-19 Gemini | 2026-11-07 | D-19: billing on (TA-6) | 23-TOM-ASKS.md Answers row TA-6 and its note (project `localnodes-ai-test`, Cloud Prepay, daily cap) |
| Capacity agent | 2026-11-08 | Capacity agent: OK (TA-7). Not installed yet: the install is the orchestrator's deploy step before the dry run | 23-TOM-ASKS.md Answers row TA-7 |
| waiting_for_room property | 2026-11-08 | Resend waiting_for_room property: created, String, the app sends "true" (TA-8) | 23-TOM-ASKS.md Answers row TA-8 |
| OpenRouter test key | 2026-11-08 | BYO test key: provided, ZDR on (TA-4) | 23-TOM-ASKS.md Answers row TA-4 |
| Coolify token | 2026-11-08 | Verified by the orchestrator (`read:sensitive`) | 23-TOM-ASKS.md Answers row TA-5 |
| HOST_REPORT_EMAIL (dry run) | open | Test inbox chosen by the orchestrator at the deploy | open |

## Manual-only checks (23-VALIDATION.md)

| Check | Date | Result | Evidence |
|---|---|---|---|
| A pilot with a 1-use 100% code completes; a second use is refused (ONB-04) | open | open | open |
| Forced failure shows failure, retry needs no new checkout, a second failure stops with nothing charged and the card detached (ONB-02) | open | open | open |
| Every test site is listed in OPS-DIAGNOSIS (SC6, D-18) | open | open | open |
| A test site on OpenRouter answers and indexes; no key in the screen or logs; log search for `sk-or-` finds nothing (ONB-07) | open | open | open |
| Lawyer reviewed the terms, before the first non-test pilot (ONB-05, D-25) | open | open | open |
| A tester who is not Tom follows the guide to a cited answer (ONB-03) | open | open | open |
| Keyboard and screen-reader pass on every new screen (SC9) | open | open | open |
| Production uses `sk_test_` keys and a test price (SC4, D-11) | open | open | open |
| Runbook dry run end to end in test mode (D-10) | open | open | open |

## Pilot end: test clock

**How it ran:**
- Plan 23-22 Task 2 step 5a; checklist I12, procedure E steps 1, 3, 4 and 5.
- Stripe test mode only. The orchestrator ran the script on the laptop on 2026-11-12, from 00:16:56Z to 00:18:47Z.
- Script: `evidence/i12-run-clocks.mjs`, sha256 `c90e83ea…8146`, run from the site at `75065d20`. The key was read from the hosting project and never printed.
- Each subscription was built with the site's own `subscriptionParams` and `pilotEndsAt`. Every create had `payment_behavior: default_incomplete` and `proration_behavior: none`, and every create was accepted.
- Price: `price_1UaaZ4…`, 4900 usd a month. Pilot coupon: `9lTPV9oc`, 100% off, repeating, 3 months; the app classes it as a pilot of 3 months.
- Results: `evidence/i12-clocks.json`, sha256 `8e92555c…8e96`. It holds every invoice and every event for each case.
- All 4 clocks were deleted, which also removes their customers and subscriptions. The once coupon was deleted. The used single-use promotion codes stay in test mode, as the orchestrator accepted.

- **Pilot end: test clock (a), pass:**
  - **Dates:** repeating 3-month coupon, no yes. Checkout 2027-01-10 12:00Z, ready 12:10Z. App end 2027-04-08 12:00Z; Stripe `cancel_at` 2027-04-08 12:00Z, the same.
  - **Invoices:** $0 at create (paid), then $0 on 02-10 and $0 on 03-10.
  - **The shortened last period**, 03-10 to 04-08: billed $0.
  - **End:** `customer.subscription.deleted`, ended 2027-04-08 12:00Z. No invoice above $0.
- **Pilot end: test clock (b), pass:**
  - **Dates:** the same coupon and dates. The yes on 2027-03-25 sent the same update as `handlePilotContinue`; `cancel_at` was cleared, and the metadata reads `continued`.
  - **Invoices:** $0 on 01-10, 02-10 and 03-10. The first charge was **$49.00 on 2027-04-10 12:10Z**, at the next billing date after the free months. It had two lines: 04-08 to 04-10 at $0, and 04-10 to 05-10 at $49. Then $49.00 on 05-10. The subscription is active.
  - **Against the continue page and the notice mail:**
    - The amount, $49 a month, agrees.
    - Neither names a charge date.
      - The page: "Your free pilot ends on April 8, 2027" and "choose 'Keep my site' before April 8, 2027"; after the yes, "starting with the first bill after your free months".
      - The mail: "Your free pilot ends on April 8, 2027" and "we charge only if you say yes".
    - Neither names April 8 as the charge date, so this is not a finding.
    - The two days from April 8 to 10 were free to the organizer.
- **Pilot end: test clock (c), pass (the guard only):**
  - **Dates:** a 100%-off once coupon, no yes, with the helper's one-month end, created directly through `subscriptionParams`. App end 2027-02-08 12:00Z; Stripe `cancel_at` 2027-02-08 12:00Z, the same.
  - **Invoices:** none at all. No invoice event, and the create response had no first invoice. This is **unexplained**: Stripe's documented behaviour doesn't account for it.
  - **What may be related, not an explanation:** in cases a and d, the shortened last period under `proration_behavior: none` was also billed $0.
  - **End:** `customer.subscription.deleted` on 2027-02-08 12:00Z, before the 02-10 renewal. No invoice above $0.
  - **What this case covers:** only the direct ending-subscription guard. At `75065d20`, `pilotMonthsOf` classes a once coupon as paid, so the closed invited gate refuses it before any hold. The tests "pilotOnly: a 100% off once…" in `promo.test.ts` and the gate-off once-code refusals in `create-checkout.test.ts` show that. This case is not an offered free pilot, and the gate was not bypassed.
- **Pilot end: test clock (d), pass:**
  - **Dates:** repeating 3-month coupon, no yes. Checkout 2027-01-31 22:00Z, ready 23:00Z. App end 2027-04-28 22:00Z; Stripe `cancel_at` 2027-04-28 22:00Z, the same.
  - **Invoices:** $0 on 01-31, 02-28 and 03-31; Stripe clamps the 31st anchor. The shortened last period, 03-31 23:00Z to 04-28 22:00Z, was billed $0.
  - **End:** deleted on 2027-04-28 22:00Z. No invoice above $0.
- **Pilot end: first invoice of a real invited pilot (procedure E step 2): open.**
  - It waits for the practice run.
  - A subscription made by a helper on a test clock doesn't prove the app's own build path or its first invoice.
  - **I12 stays Partly:** the rule is shown on Stripe for the four dated cases, but the first invoice of a real invited pilot is not shown yet.
