---
created: 2026-11-11
title: late yes after a lapsed pilot — let an organizer keep their site after the free months end, confirmed on a Stripe-hosted page
area: onboarding-billing
grade: PILOT, with one dated part (orchestrator ruling 2026-11-11 12:55, plan 23-45 split)
---

**Target (the orchestrator's 11:26 ruling, not live yet):** a yes is accepted from the first notice until the site is removed (the pilot end plus 30 days). The first charge falls on the later of the pilot end and the yes. Today the "Keep my site" button works only before the free end. After the end the page says "we can't keep the site from this link". The 23-45 words plan keeps that, and nothing it ships says otherwise.

Numbers below are the findings in the Codex plan review of 23-45 round 1 (2026-11-11, codex-laptop, verdict REVISE). The findings are kept in `.planning/workstreams/v4/phases/23-self-serve-onboarding/23-45-CODEX-PLAN-R1.md`.

## Before the first pilot's free months end

These touch the yes before the end, which first pilots will use. Inviting a house does not need them. A house saying yes to paying does.

**Due:** before the first notice mail goes out. That is the first house's checkout plus 3 months, less 2 days (the frozen end), less 14 days (the notice). Set the calendar date here when the first house signs up.

- **Finding 7: the consent time changes on a retry.** The before-the-end POST writes `pilot_continued_at: <now>` under a fixed idempotency key. After a lost response or an overlapping request, the retry sends different parameters, and Stripe answers with an idempotency mismatch instead of replaying. Fix: freeze the whole request per attempt, the consent time included. Test with an advancing clock and with overlapping POSTs.
- **Finding 3, the price half: bind the yes to the offer shown.** The POST carries only the subscription id and the token end. If the price changes between GET and POST, the yes covers an amount the organizer never saw. Fix: the GET returns the offer (price id, amount, currency, interval), and the POST sends it back. The server refuses when it differs or cannot be read, and the page shows the new offer for a fresh yes. Today the 23-45 page hides the button when the price is missing, but the server still accepts the POST.

## The late yes (not pilot work yet: no first-pilot house can lapse for more than three months)

### Design: confirmed on Stripe's hosted page, never charged off-session by our server
- A POST on a lapsed pilot makes a Stripe Checkout session in `subscription` mode for the existing customer, with the pilot's price. Only `provision_id` and `pilot_continued_from` go in the subscription metadata. The page sends the organizer there.
- The organizer sees the real total on Stripe's page, including any customer balance or discount, and confirms it there. The continuation is recorded when the webhook reports the session complete.
- This closes:
  - **1:** a create whose outcome is unknown after a timeout could be repeated once the key expires;
  - **3:** the late half: consent to the offer actually shown;
  - **6:** customer balances or discounts change the amount charged;
  - **7:** for the late path;
  - **15:** a mocked rejection cannot prove Stripe's rollback;
  - **14, the receipt half:** a receipt built from the payment that actually happened, not from the price.
- **Finding 9:** keep `payment_settings.save_default_payment_method: 'on_subscription'` on the new subscription (via `subscription_data`), so a replacement card becomes the default for renewals.

### Open question: is the saved card prefilled?
- Stripe's docs (Checkout Sessions create, `customer`): in subscription mode Checkout uses the customer's default card. It prefills that card only if the card has a valid billing address, billing name and billing email.
- Our pilot checkout is setup mode and may not collect a billing address. If the card is not prefilled, the organizer types it again after a lapse. Then the sign-up sentence "We keep it so you won't need to enter it again if you choose to continue" is only true for a yes before the end, and the late path's words must say so.
- **Settle it with a sandbox test:** a pilot sign-up through today's checkout, then a subscription-mode Checkout session for that customer. Record whether the card shows, and what it shows with `saved_payment_method_options` / `allow_redisplay`.

### Needed whatever the mechanism: a durable continued-or-removed record (findings 2, 4, 5, 8)
- **2:** the duplicate check read one page of `subscriptions.list`. Instead, keep a durable continuation id per old pilot subscription, and fail closed when it cannot be read.
- **4:** nothing stops continuation and removal from both happening.
  - A person can remove the site during the grace period while the link still charges.
  - Reconcile can print removal instructions after a late continuation lands.
  - Fix: one record, written by the continuation and by the removal procedure, and an in-flight lock that both take. A removal never runs while a yes is in flight, and a yes is refused once removal has started. Test removal before the POST, during it, and a continuation during reconcile.
- **5:** once a continuation succeeds, the old pilot's removal schedule is superseded for good. A continuation that later goes `past_due`, `unpaid` or canceled is a billing problem reported on its own. It never brings back the pilot's day-30 removal row.
- **8:** `routeInvoiceEvent` recognises a continuation's first invoice explicitly and skips the onboarding lifecycle, rather than relying on the `provision:by-id` record having expired. Test with the record missing and with it kept, and with the webhook arriving before the create response.
- **Where the record lives:** check whether metadata can still be written on a canceled subscription. If it cannot, use Stripe customer metadata or Redis with no expiry. Decide when the work starts.

### Words that come with it (written in the 23-45 round 1 plan, held back from the words plan)
- **Lapsed:** "Your free period has ended; choose whether to keep this community site for {price}."
- **Card failed:** "We couldn't charge your card, so we haven't kept your site yet and you haven't been charged."
- **Late continued:** a receipt from the actual payment: amount, date and interval. Not "today" or "each month" from the price.
- **The notice mail:** one line saying the button works after the end, until removal.
- **A second mail at the end:** whether to send one is the orchestrator's call.
- **Early cancellation (finding 16):** wording that fits the reason, not "more than 30 days ago".

### Exit
- A Codex plan review before any code, then a code review.
- A Stripe sandbox run covering a declined card, a card that needs authentication, a customer balance, and a discount. Check the subscriptions, invoices, payments and events Stripe records.
