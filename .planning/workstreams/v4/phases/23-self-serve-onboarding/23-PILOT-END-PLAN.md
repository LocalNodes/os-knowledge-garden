# Plan: a free pilot ends unless its organizer says yes (2026-11-11)

**The rule (orchestrator, 2026-11-11):** "a free pilot is never charged unless its organizer says yes after the free months. No yes means no charge." The site is not deleted silently. The organizer can still export. The paid path stays behind its flag and unchanged.

**Todo:** `.planning/todos/pending/2026-11-11-pilot-subscription-renews-at-full-price.md`.
**Repo:** `localnodes-onboarding`, branch `lane/phase-23` (HEAD `6995ce2`). Stripe API `2026-02-25.clover`, stripe-node 20.4.

## The mechanism

Stripe ends the subscription by itself. A pilot's subscription gets an end date (`cancel_at`) in the same `subscriptions.create` call that starts it. So if every later step of ours fails, the subscription still ends, and the card is never charged. Saying yes removes the end date. Nothing of ours has to run for "no" to hold. Our code has to run only for "yes" and for the mails.

### 1. Checkout freezes the pilot facts (`promo.ts`, `checkout.ts`)

- `PromoLike` and `CheckCodeResult` gain the expanded coupon's `duration` and `duration_in_months`. The coupon is already expanded (`data.promotion.coupon`).
- A sign-up is a **pilot** when its code is 100% off (`fullDiscount`). Wave invites carry no code (`import-wave.mjs`), so with the paid switch off every sign-up that reaches checkout is a pilot.
- For a pilot, checkout writes `pilotMonths` (repeating gives `duration_in_months`; once gives 1) and `pilotEndsAt` to `signup:{provisionId}`.
  - `pilotEndsAt` = checkout time plus `pilotMonths` calendar months, in UTC, **with the day clamped to the month's last day** (Nov 30 + 3 gives Feb 28, not Mar 2). The value is unix seconds.
  - A 100%-off coupon with duration `forever` writes `pilot=forever`. No end date is needed, because it never charges.
  - A 100%-off code whose duration is missing or unknown is **refused at checkout** with the existing code-refused reply. The hold is released first.
- **Why checkout time is safe.** The subscription is created later, at ready, so Stripe's period ends sit at or after the same calendar day. Stripe clamps the anchor day the same way. So `pilotEndsAt` falls before, or on the day of, the end of the last discounted period, never after it. The organizer loses at most the hours between checkout and ready. The value is frozen, so a retried create under the same idempotency key sends identical params.

### 2. B-1 creates the subscription with the end date (`billing.ts`)

- `subscriptionParams()` takes an optional `cancelAt`. When it is given, it adds `cancel_at: cancelAt` and `proration_behavior: 'none'`, plus the metadata `pilot: 'ends'` and `pilot_ends_at`.
  - With no `cancelAt`, the params are byte-identical to today's. That covers the paid path, and a `forever` pilot gets only `pilot: 'forever'` metadata.
- At ready, a sign-up with `pilotMonths` and a `pilotEndsAt` that is a finite number more than one day in the future gets `cancelAt = pilotEndsAt`.
  - A pilot sign-up whose `pilotEndsAt` is missing, unreadable or too close is **not subscribed**: `markRejected(run, 'no_pilot_end')`. This follows the existing `no_price` rule and fails closed, so it goes to review and a person decides.
- An adopted subscription (`adoptOne`) is accepted as it is. It was made under the same frozen params.

### 3. The notice before the end (new `pilot-end.ts`, plus a cron step)

- Redis does not reach month three: `signup:` lives 2 days and `provision:` lives 1 day. So the notice step reads Stripe, not Redis.
- The new cron step `pilotNotice` runs at most once every 6 hours (`SET pilot-notice:run NX EX 21600`). It lists active subscriptions with `expand: ['data.customer']` and keeps those where:
  - `metadata.pilot === 'ends'`;
  - `cancel_at` is set and falls within 14 days;
  - `metadata.pilot_notice_sent` is unset.
- For each one, it:
  1. sets a Redis marker `pilot-notice:{subId}` NX for 30 days;
  2. sends the notice mail through Resend with the idempotency key `pilot-notice-{subId}`;
  3. writes `pilot_notice_sent=<unix>` to the subscription's metadata, which is the durable record.
- If the Resend send fails, it deletes the Redis marker and tries again on the next run. A crash between the send and the metadata write means one duplicate mail, after the 30-day marker lapses. We accept that; a missing mail would be worse.
- The mail gives the end date, the price after the free months (read from the subscription item's price), a link to the continue page, and what happens on "no".
- A short pilot whose end is under 14 days away at creation gets the notice on the first run.
- The address is the Stripe customer's email. Checkout sets it with `customer_creation: 'always'` and `customer_email`.

### 4. The continue page (new route and page)

- Link: `https://<onboarding host>/pilot/continue?t=<token>`.
  - The token is HMAC-sealed like `unsubscribe.ts`, but with its own purpose prefix `pilot-continue:v1:`, so an unsubscribe token can never pass.
  - It seals the subscription id and the `cancel_at` it was minted for.
- `GET /api/pilot-continue?t=` shows only the end date, the price and the state (`ends`, `continued`, `ended`, `invalid`). It changes nothing, because mail scanners follow links.
- `POST /api/pilot-continue` with `{ t }` reads the subscription and checks:
  - `metadata.pilot === 'ends'`;
  - status `active`;
  - `cancel_at` equal to the sealed value and still in the future.

  Then it updates the subscription with `cancel_at: ''`, metadata `pilot_continued_at=<unix>` (the record of the yes) and `pilot: 'continued'`. A repeat POST answers `continued` and calls nothing.
- **Continuing creates a charge even while the paid switch is off.** That is the point of the yes. From the end date on, Stripe bills the full price on the saved card. The page says so in plain words before the button.

### 5. At the end (`stripe-webhook.ts`, reconcile)

- `customer.subscription.deleted` is routed above the `!deps.open` gate, like the invoice events. When `metadata.pilot === 'ends'` and `cancel_at` is set, it sends the "your free months have ended" mail once (Redis NX marker, plus Resend key `pilot-ended-{subId}`). It answers 503 on a mail failure, so Stripe redelivers.
- The site is **not** torn down. `stopProvision` and `TEARDOWN_REASONS` are for failed builds and payments, and they delete the site. A healthy site has no removal route yet (todo `2026-11-11-healthy-site-removal-route.md`). So the ended mail says the site stays open for export and that we will write before anything is removed. A person removes it later.
- `scripts/reconcile-signups.mjs` adds two rows from Stripe:
  - **pilot without end**: an active subscription with a 100%-off discount and no `cancel_at`, that is not `pilot: 'continued'` or `pilot: 'forever'`;
  - **pilot ended, site up**: a subscription that ended with `pilot: 'ends'`, listed for a person to decide on removal.
- **Ops step for the orchestrator:** the Stripe webhook endpoint must subscribe to `customer.subscription.deleted`. The lane cannot change the Stripe dashboard.

## Tests first (vitest, injected fakes as in the existing suites)

1. The day-clamp month arithmetic. Starts on Jan 31, Aug 31, Nov 29, Nov 30 and Feb 29 of a leap year, each against Stripe's period-end rule. Plus a property check that the result is never later than the same-day-clamped anchor at N months for any start in a year.
2. Checkout writes `pilotMonths` and `pilotEndsAt` for repeating and once coupons, `pilot=forever` for a forever coupon, and refuses a 100%-off code with no duration (and releases the hold). A paid code writes none of these.
3. `subscriptionParams`: identical to today's output when there is no `cancelAt`; `cancel_at`, `proration_behavior` and the metadata when there is one. The create sends the frozen value on a retry. A pilot with no valid `pilotEndsAt` is rejected and not subscribed.
4. The notice step selects the right subscriptions, mails once, writes metadata, rolls back the marker on a mail failure, and honours the 6-hour gate.
5. The continue route: GET changes nothing; POST clears `cancel_at` only for a valid, matching, future, `ends` subscription; a repeat is idempotent; a wrong-purpose, tampered or stale token is refused.
6. The webhook: a deleted pilot subscription mails once, a non-pilot deletion does nothing, and both are handled while the launch is closed.
7. Reconcile: the two new rows.

## Not verifiable here: a test-clock pass

A mocked Stripe cannot confirm four things:
- that `cancel_at` is accepted together with `default_incomplete` on create;
- what Stripe bills for the shortened last period with `proration_behavior: 'none'`, which should be $0 under the 100% coupon;
- that `cancel_at: ''` clears the end;
- the date of the first charge after a yes.

The lane has no Stripe test key. So this becomes a named **23-22 dry-run row**, run on a Stripe test clock: one pilot with no yes (expect no invoice above $0 and a `customer.subscription.deleted` at the end), and one with a yes (expect one full-price invoice on the stated date). Until that row passes, the report says "the rule holds by design, not yet shown on Stripe".

## The words for Tom

The notice mail, the ended mail and the continue page text go in one file, `23-PILOT-END-WORDING.md`, marked **FOR TOM**. The mail-copy builders use the reviewed wording. Until Tom answers, the text ships as the draft. The "nothing will be charged" line in the Phase 24 packet stays on hold until this merges.

## Out of scope

- B-2 for paid sign-ups.
- Removing a healthy site (its own todo).
- Any change to a paid sign-up's subscription.
- `HOST_REPORT_EMAIL`, which comes after this in separate commits and needs both repos.

## Revision after the Codex plan review (2026-11-11, `PLAN REVISE`)

The review is saved as `23-PILOT-END-PLAN-REVIEW.md`. This section overrides the plan above wherever the two differ.

1. **The end date's time of day (PILOT).** Codex's counterexample: checkout Jan 30 23:00, ready Jan 31 00:00. Stripe's period ends Feb 28 00:00, but the plan's date would be Feb 28 23:00. Clamping keeps the time of day, so a date taken at checkout can land up to 24 hours after Stripe's period end.
   - Fix: `pilotEndsAt` = checkout plus N clamped months, **minus 2 days**. The clamped date is never later than Stripe's, and on the same date it is less than 24 hours later, so 2 days is always early.
   - The organizer loses at most about three days out of three months, and the mail states the exact date.
   - The tests include different checkout and ready times on month-end days.
2. **Coupons that cannot be classified (PILOT).** Checkout refuses a code whose coupon is not an expanded object, whatever the paid switch says. A 100%-off coupon must be `repeating` or `once` with a known month count. `forever` is refused too, which drops the `forever` exemption.
3. **A "100% off" coupon that does not discount this price (PILOT).** Example: a coupon limited to other products. B-1 **never pays a pilot's first invoice**: a pilot whose first invoice is not already paid at creation is rejected (`pilot_not_free`) and not paid. Stripe then expires the incomplete subscription after 23 hours, and nothing is charged. This also covers any other reason the first invoice is above zero.
4. **Adoption (PILOT).** Both adopt sites (the retried create and the `reconcile` of a foreign subscribe intent) check that a pilot's adopted subscription has `cancel_at === pilotEndsAt`. If it does not, the run is rejected with `no_pilot_end` and nothing is paid. The reconcile script lists that subscription for a person ("pilot without end"); our code never cancels a subscription. No pilot subscription exists outside Stripe test mode, so there is nothing to audit on live.
5. **When the yes is given.** Codex reads the rule as consent *after* the free months. The orchestrator's own example is "a subscription set to end with the free period, plus a continue link that removes that end", so the yes is given **before** the end, from the notice mail. After the end, the ended subscription stays ended, and a person handles a late yes, which needs a new subscription. The continue page states that the first charge falls **on or about** the end date. The test-clock row gives the exact date.
6. **Smaller scope.**
   - The "ended" mail and the `customer.subscription.deleted` webhook are **dropped**, so no Stripe dashboard change is needed.
   - The notice mail already says what happens at the end: nothing is charged, the site stays open for export, and we write before anything is removed. The reconcile row "pilot ended" puts each ended pilot in front of a person.
   - The notice step and the continue page stay. The orchestrator asked for the notice and continue wording, and without them no organizer could say yes.
7. **Notice ordering (LAUNCH, fixed now because it is cheap).**
   - There is no Redis marker taken before the send. The step sends with the Resend idempotency key `pilot-notice-{subId}`, which Resend keeps for 24 hours, then writes `pilot_notice_sent` to the subscription. The 6-hour gate means a crash between the two is retried inside Resend's window.
   - Scans paginate.
   - Pilot identity is the subscription's `metadata.pilot`, not its discount.
8. **Continue hardening (LAUNCH, cheap).**
   - The Stripe idempotency key is `pilot-continue-{subId}-{cancelAt}`.
   - The answers carry `Cache-Control: no-store` and `Referrer-Policy: no-referrer`.
   - The token is sealed with AES-256-GCM, using a key derived from `inviteHashSecret` by HKDF with its own label `localnodes-pilot-continue-v1`. This is the `unsubscribe.ts` pattern, and it needs no new config.
9. **The test-clock pass is a prerequisite** for inviting the first pilot. It is a 23-22 dry-run row that covers `once` and `repeating` coupons, and a ready time late on a month-end day.
