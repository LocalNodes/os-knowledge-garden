---
phase: 23-self-serve-onboarding
plan: 32
subsystem: sign-up site (first payment at ready, activation hand-over, invoice webhooks, the B-2 gate, renewal card mails)
tags: [stripe, billing, subscriptions, invoices, 3ds, idempotency, redis, lock, qstash, webhook, resend, nuxt, vitest]
status: complete
requires:
  - 23-14 (stopProvision and its subscriptionId guard, settleProvisional)
  - 23-17 (removeInflight), 23-18 (deleteProvisionKey)
  - 23-31 (setup-mode checkout, signup:{provisionId} with stripeCustomerId, setupIntentId, promoId)
  - 23-38 (CRON_STEPS, the stop-lock pattern, the seven-key status reply)
  - 23-35 contract (planned, not executed yet: the ready callback and POST /localnodes/activate)
provides:
  - statuses ready, held, declined (complete is written by the sign-up app only); CALLBACK_STATUSES
  - server/utils/billing.ts (subscriptionParams, chargeAtReady, resumeBilling, nudgeBilling, startBilling, onFirstInvoicePaid, routeInvoiceEvent, activateSite, classifyPayError, sweepBilling, BILLING_INDEX, HELD_INDEX, TEARDOWN_INDEX, HOLD_WINDOW_SECONDS)
  - server/utils/billing-wiring.ts (makeBillingDeps; the place 23-37 adds onHeld and onDeclined)
  - server/utils/billing-mail.ts (sendRenewalMail, formatUsDate)
  - Redis sweep:billing, sweep:held, sweep:teardown, provision:{sid}:billing, billing:nudge:{provisionId}, card-mail:{invoiceId}
  - QStash step billing (second entry of CRON_STEPS)
  - runtimeConfig paidSignupsEnabled (NUXT_PAID_SIGNUPS_ENABLED, default false)
  - signup:{provisionId}.timeZone (the browser's IANA zone) and signup:{provisionId}.hostedInvoiceUrl (3DS only)
affects: [23-21, 23-22, 23-23, 23-35, 23-37]
tech-stack:
  added: []
  patterns:
    - "Money moves only under one per-sign-up lock (SET NX EX 120, random token, freed only by its holder)"
    - "Retries are made safe by state, not by the first idempotency key: list and adopt by metadata before a retried create, read the invoice before a retried pay"
    - "Hooks (onDeclined, onHeld) plus indexes (sweep:teardown, sweep:held) are the seam to the plan that undoes things"
    - "A Stripe error is classified once: authentication, card, API, invalid; anything unknown is pending, never a teardown"
key-files:
  created:
    - ../localnodes-onboarding/server/utils/billing.ts
    - ../localnodes-onboarding/server/utils/billing-wiring.ts
    - ../localnodes-onboarding/server/utils/billing-mail.ts
    - ../localnodes-onboarding/tests/unit/billing.test.ts
    - ../localnodes-onboarding/tests/unit/stripe-webhook-invoice.test.ts
    - ../localnodes-onboarding/tests/unit/billing-mail.test.ts
  modified:
    - ../localnodes-onboarding/shared/provisioning.ts, shared/signup.ts
    - ../localnodes-onboarding/server/utils/provision-handlers.ts, server/api/provision-callback.post.ts, server/api/provision-status.get.ts
    - ../localnodes-onboarding/server/utils/cron-sweep.ts, server/api/cron/sweep.post.ts
    - ../localnodes-onboarding/server/utils/stripe-webhook.ts, server/api/stripe-webhook.post.ts
    - ../localnodes-onboarding/server/utils/promo.ts, server/utils/checkout.ts, server/api/create-checkout.post.ts
    - ../localnodes-onboarding/server/utils/mail-copy.ts
    - ../localnodes-onboarding/nuxt.config.ts, .env.example
    - ../localnodes-onboarding/app/composables/useProvisioningStatus.ts, app/utils/onboarding-flow.ts, app/components/OnboardingForm.vue
    - ../localnodes-onboarding/tests/unit/ (provision-callback-auth, use-provisioning-status, retry-stop, capacity, byo-key, cron-sweep, promo, checkout, create-checkout, mail-copy, invites, onboarding-form)
decisions:
  - "subscriptionId is written only once the first invoice is paid; the unpaid subscription lives in pendingSubscriptionId, so stopProvision's 'never stop a paying customer' guard keeps its meaning"
  - "The 3DS hold is 23 hours (Stripe's incomplete window): heldUntil = subscription.created + 82800 s (Q-23h confirmed by the orchestrator)"
  - "The browser time zone is kept on signup:{provisionId}.timeZone: at checkout no provision:{sid} hash exists yet (the trigger writes it at the webhook)"
  - "The public checkout gate runs before the currency check, and the create-checkout route builds Stripe lazily, so a refusal needs no Stripe settings"
  - "invoice.paid while another runner holds the billing lock answers 200: that runner, or the next status read or sweep, reads the invoice and finishes"
metrics:
  duration: "about 40 minutes (15:15 to 15:54 MST, 2026-11-08)"
  completed: 2026-11-08
actuals:
  tokens: 39338
  tasks: 3
  commits: 6
plan_head_before: 50e548b770348f70fad0a704ec027c61e6d450f7
plan_head_after: 8c010b7731a3f37712c73ae23da6405a599c30a0
---

# Phase 23 Plan 32: Charge at Ready, First-Payment Outcomes and the B-2 Gate Summary

**The sign-up app now starts the subscription when a site reports ready, pays the first invoice off-session with the card saved at checkout, and hands the site over through `POST /localnodes/activate` only once paid. Declines, 3DS holds and Stripe outages each end in one recorded state, never with a double charge. Until B-2 ships, paid sign-ups are refused and only 100%-off pilots get in. A failed renewal sends one "Your card didn't go through" mail.**

The code is on the onboarding repo's `lane/phase-23` branch. Nothing was pushed (the push URL is still `no_push`). The 23-35 site side is not executed yet. Everything here is built against the 23-35 plan's contract and tested with mocks: FakeRedis, a Stripe mock that throws the SDK's own error classes, and mocked fetch for the site and for Resend. The live end-to-end proof is 23-22's.

## Commits (onboarding repo, lane/phase-23)

| Task | Commit | Kind |
|------|--------|------|
| 1 (tracer) | `7d46d7e` | test (RED): ready starts billing, complete answers 400, Taking your first payment |
| 1 (tracer) | `6a53d8f` | feat (GREEN): charge at ready, paid path, activation, billing lock, five steps |
| 2 | `cd63da3` | test (RED): declined, 3DS, API errors, retries, sweep step, invoice.paid |
| 2 | `db9f4bf` | feat (GREEN): classifyPayError, markHeld/markDeclined, adopt and retrieve-before-pay, nudge, sweepBilling, routeInvoiceEvent |
| 3 | `49b8332` | test (RED): the gate off, unset and on; fullDiscount; renewal mails; time zone |
| 3 | `8c010b7` | feat (GREEN): the B-2 gate, lazy Stripe in the checkout route, renewal mails, time zone capture |

## What was built

**Task 1 (B-1 steps 1 to 3).**
- **Statuses.**
  - `PROVISION_STATUSES` gains `ready`, `held` and `declined`.
  - `CALLBACK_STATUSES` leaves out `held`, `declined` and `complete`, so a site that sends `complete` gets 400 `Invalid callback`.
- **The ready callback** (for the current attempt):
  - writes `ready` and the siteUrl;
  - frees the in-flight count and the `byok:` key (both moved here from the old complete branch);
  - joins `sweep:billing`;
  - calls `billing.start(sid)`, which runs through keepAlive.
- **After ready.** Once a sign-up is ready, held, declined or complete, a callback changes nothing. That covers a late `installing` and a workflow `failed` after a teardown. A repeated `ready` only nudges billing.
- **The provisional window** now waits for `ready` ("only a ready wins").
- **`chargeAtReady`** runs under `provision:{sid}:billing` and does five things in order:
  1. Reads `signup:{provisionId}` and checks that the SetupIntent succeeded and has a card. Otherwise billing is `rejected` / `no_card`.
  2. Creates the subscription with exactly the must-have params and the key `subscribe:{provisionId}`.
  3. Writes `pendingSubscriptionId`, `invoiceId` and `subscriptionCreatedAt` before the pay call.
  4. Pays the first invoice with `{off_session: true, payment_method}` and the key `pay:{provisionId}`. A first invoice that is already paid (a 100%-off pilot) is not paid again.
  5. On the paid path, writes `subscriptionId`, `billing: paid` and `paidAt`, and releases the code hold.
- **The activation call.** `activateSite` POSTs `https://{subdomain}.localnodes.xyz/localnodes/activate` with:
  - the bearer `callbackToken(secret, provisionId)`;
  - `Content-Type: application/json` and `User-Agent: LocalNodes-Onboarding/1 (activate)`;
  - the body `{"provision_id"}`;
  - `redirect: 'manual'` and a 15 s abort signal.

  Only a 200 with `{"activated": true}` writes `complete` and `activatedAt`. The first run tries after waits of 0, 5, 10, 20 and 30 s. Status reads and the sweep try after that, up to 30 tries in total.
- **The progress page** has five steps. The fourth is `{ id: 'payment', label: 'Taking your first payment', statuses: ['ready', 'held'] }`. Polling stops on `declined`.

**Task 2 (B-1 steps 4 to 6 and 8).**
- **`classifyPayError`** checks, in order: authentication (`invoice_payment_intent_requires_action`, or `authentication_required` as code or decline_code) gives `held`; `StripeCardError` gives `declined`; connection, API, rate-limit or a 5xx gives `pending`; an invalid request gives `invalid`. Anything else is `pending`.
- **Declined:**
  - writes `status/billing declined`, `teardownReason declined` and `declinedAt`;
  - joins `sweep:teardown` (score now) and leaves `sweep:billing`;
  - keeps all three records for 72 h;
  - calls `onDeclined` once.
- **Held:**
  - reads the invoice for its hosted URL and puts it on `signup:{provisionId}.hostedInvoiceUrl` only;
  - sets `heldUntil = (subscriptionCreatedAt + 82800) × 1000`;
  - re-arms the code hold until `heldUntil + 600 s`;
  - joins `sweep:held` (score `heldUntil`) and leaves `sweep:billing`;
  - keeps the records for 72 h and calls `onHeld` once.
- **API errors** set `billing: pending` and `billingError: api`, count up `billingTries`, keep the status at `ready`, and rescore the sign-up for now + 60 s. There is no teardown and no hook call.
- **Retries:**
  - A retried create first lists the customer's subscriptions (`status: 'all'`, `limit: 20`, `expand: ['data.latest_invoice']`) and adopts the one whose `metadata.provision_id` matches. Otherwise it uses the key `subscribe:{provisionId}:{billingTries}`.
  - A retried pay first reads the invoice. A paid invoice goes to the paid path. A void or uncollectible one is declined (Stripe expired it). An open one is paid with `pay:{provisionId}:{billingTries}`.
  - An invalid request on pay reads the invoice: if it is paid, the paid path runs; if not, billing is `rejected` / `invalid` and the sign-up leaves `sweep:billing`.
- **Status read.** For a sign-up in `ready`, the read calls `nudgeBilling` (`SET billing:nudge:{provisionId} NX EX 10`) through keepAlive. The seven-key reply does not change.
- **QStash.** `CRON_STEPS` is now `[stops, billing]`. `sweepBilling` reads at most 50 due members once and resumes each one in its own try/catch. It returns `{ due, charged, held, declined, pending, activated, busy, errors }`. A member that is gone or no longer ready is removed. A due member with no billing wiring counts as an error; it is never skipped silently.
- **Webhook.** `onInvoice` runs before the closed gate for `invoice.paid`, `invoice.payment_failed` and `invoice.payment_action_required`. A throw answers 503. `routeInvoiceEvent` reads `provision_id` from `parent.subscription_details.metadata`, falling back to `subscription_details.metadata`, and decides:
  - first invoice paid: `onFirstInvoicePaid`;
  - first invoice failed or action required: a no-op, with a log line naming only the event type;
  - a renewal problem: `onRenewalProblem`.
- **`promo.ts`.** `rearmHold(..., seconds?)` keeps 7800 s as the default.

**Task 3 (the Phase 23 part of B-2, plus the time zone).**
- **The gate.** `isPaidSignupsEnabled` is open only for `true` and `'true'`. `CheckoutDeps.paidSignupsEnabled` is required. A refusal answers 409 with `PAID_SIGNUPS_CLOSED_MESSAGE`, "We're not taking paid sign-ups yet. If you have a code, enter it above." It logs the fixed line `create-checkout: refused, paid sign-ups not open`.
  - **Public branch:** refused first thing, before the currency and room checks.
  - **Invited branch, no code:** refused after the invite checks and before the room check.
  - **Invited branch, a code that is not 100% off:** the hold is released first, then the sign-up is refused.
- **`checkCode`** now lists with `expand: ['data.promotion.coupon']` and returns `fullDiscount`. It is true only when the coupon is an object with `percent_off === 100`, so it fails closed.
- **The route** builds Stripe lazily. `paidSignupsEnabled` is `false` in `nuxt.config.ts`, and `.env.example` has `NUXT_PAID_SIGNUPS_ENABLED=false`.
- **Renewal mails.** `mail-copy.ts` has `buildRenewalMail('update' | 'confirm', {date, link})` with the section 12 rows word for word. `billing-mail.ts sendRenewalMail` sends it:
  - to the invoice's `customer_email`, with the button linking to `hosted_invoice_url`;
  - with the date 7 days after the event (UTC, US format), reply-to `hello@localnodes.xyz`, `Idempotency-Key: card-mail-{invoiceId}` and no unsubscribe link;
  - once per invoice (`SET card-mail:{invoiceId} NX EX 2592000`). A Resend failure deletes the marker and throws, so the webhook answers 503.

  `billing-wiring.ts` wires it as `onRenewalProblem`.
- **Time zone (orchestrator answer).** The form sends `browserTimeZone()`. Checkout keeps it as `signup:{provisionId}.timeZone` only when it is an IANA name: it must pass a shape check and `new Intl.DateTimeFormat` must accept it. Anything else is dropped, never refused.

## Verification

- **Full vitest:** 1720 passed in 42 files. The baseline was 1539 in 39 files; the 3 new files are billing, stripe-webhook-invoice and billing-mail.
- **Plan verify runs:**
  - Task 1: 5 files, 332 tests.
  - Task 2: 8 files, 248 tests.
  - Task 3: 8 files, 356 tests (the 7 named files plus onboarding-form).
- **`npm run typecheck`:** 16 errors, the same 16 lines as the baseline (`diff` of the sorted lines is empty). There is no new error line.
- **`npm run build`:** passes. The postbuild claims check prints `RESULT: PASS`.
- **`npm run check:claims`:** `RESULT: PASS`.
- **Acceptance greps:**
  - In `billing.ts`: `payment_behavior: 'default_incomplete'` = 1, `invoices.pay` ≥ 1, `/localnodes/activate` ≥ 1, `'sweep:held'` = 1, `'sweep:teardown'` = 1, `subscriptions.list` = 1.
  - Elsewhere: `'ready'` in shared/provisioning.ts = 1; `Taking your first payment` in the composable = 1; `cb.status === 'complete'` in provision-handlers.ts prints nothing; `name: 'billing'` = 1; `invoice.paid` in stripe-webhook.ts = 3.
  - Task 3: `paidSignupsEnabled` in nuxt.config.ts = 1; `^NUXT_PAID_SIGNUPS_ENABLED=` in .env.example = 1; `data.promotion.coupon` in promo.ts = 1; `Your card didn't go through` in mail-copy.ts ≥ 1.
- **The hosted URL grep:** `grep -rn hostedInvoiceUrl server shared` prints one line, `server/utils/billing.ts:442: if (hosted && provisionId) await redis.hset(signupKey(provisionId), { hostedInvoiceUrl: hosted })`, which writes it to the signup key. A reply canary test and a Redis dump test show the URL only on `signup:{provisionId}`.
- **Repo checks:**
  - `git log --format= --name-only -F --grep='(23-32)' -- server/utils/retry-stop.ts` prints nothing.
  - `git remote get-url --push origin` prints `no_push`.

### Served check of the B-2 gate (built server, localhost only)

`node .output/server/index.mjs` was started under `env -i` with `NUXT_LAUNCH_OPEN=true` and no Stripe or Redis settings. Each run got `POST /api/create-checkout` with `{"communityName":"Repair Collective","subdomain":"repair-collective","email":"buyer@example.com"}`. The server was stopped after each run, and the port is free.

| NUXT_PAID_SIGNUPS_ENABLED | HTTP | Reply / server log |
|---|---|---|
| unset | 409 | "We're not taking paid sign-ups yet. If you have a code, enter it above." / `create-checkout: refused, paid sign-ups not open` |
| `1` | 409 | same message / same line |
| `true` | 500 | "Failed to create checkout session" / `create-checkout: refused, no currency configured`, so it got past the gate |

## Mutation proofs (each run and restored; the file matched its backup afterwards)

| # | Mutation | Failing tests |
|---|----------|---------------|
| (a) | write `subscriptionId` at create time | "writes pendingSubscriptionId, invoiceId and subscriptionCreatedAt before invoices.pay, and not subscriptionId"; "an error while paying leaves billing pending, no subscriptionId, and the sign-up is not yet a paying customer for stopProvision". The second test calls the real `stopProvision` from retry-stop.ts. No test inside `retry-stop.test.ts` itself fails: none of its tests reaches a post-create state. |
| (b) | drop the billing lock (ignore the SET NX result) | "two chargeAtReady calls at once give one create, one pay and one activation: the second finds the lock taken", with `expected "spy" to be called 1 times, but got 2 times` (two creates) |
| (c) | write complete whatever the site answers | "complete is not written before the site answers 200 {activated: true}…"; "five unanswered tries leave the sign-up ready and paid…"; "a 200 whose body is not JSON is not an activation" |
| (d) | skip list-and-adopt before a retried create | "a Stripe outage on create, then success on the next status read, ends with exactly one subscription and one pay", with `expected [...] to have a length of 1 but got 2` (two subscriptions at Stripe) |
| (e) | skip the invoice read before a retried pay | "a paid invoice is not paid twice…" (`expected "spy" to be called 1 times, but got 2 times`); "an open invoice after an error is paid again with the key pay:{provisionId}:{billingTries}"; "a void first invoice on resume … is declined" |
| (f) | classify StripeConnectionError as declined | "no teardown on an API error (StripeConnectionError) on pay…" (`expected 'declined' to be 'pending'`), plus 8 more: the outage, retry-key, paid-not-twice, open-invoice and void tests, classifyPayError, the sweep counts, and the Task 1 pending test |
| extra (g) | gate never closes (`isPaidSignupsEnabled` always true) | 11 tests in create-checkout.test.ts |
| extra (h) | an unexpanded coupon counts as 100% off | "gate off, invited, a code whose coupon is an unexpanded coupon id: 409…"; "fullDiscount for an unexpanded coupon id is coupon_123 … false" |

## Behaviour bullets and their tests

- **Task 1:** each bullet has a named test in `billing.test.ts` ("billing (tracer)" and "startBilling"), in `provision-callback-auth.test.ts` ("ready starts billing; only the sign-up app writes complete") or in `use-provisioning-status.test.ts` (STAGES, getStageIndex, shouldStopPolling). That includes the status list, the 400 on complete, the ready branch, both the wired and unwired ready, the create params and key, ids before pay, the pay call and the paid path, the 100%-off pilot, the activation request and its 200 answer, the seven-key reply, the repeated ready, ready after complete, the race, and the client steps.
- **Task 2:** each bullet has a named test in `billing.test.ts` ("the other outcomes", "nudgeBilling", "the status read nudges billing only for a sign-up in ready", "sweepBilling", "onFirstInvoicePaid"), `stripe-webhook-invoice.test.ts`, `cron-sweep.test.ts` ("CRON_STEPS is [stops, billing]", "the billing step charges and activates…") or `promo.test.ts` ("takes an optional seconds argument").
- **Task 3:** each bullet has a named test in `create-checkout.test.ts` (the gate and the time zone), `promo.test.ts` (fullDiscount and expand), `billing-mail.test.ts`, `mail-copy.test.ts` (the two section 12 rows and the sender list) or `invites.test.ts` (the KEYS entry, default false, the comment).

## Deviations from Plan

### Orchestrator-directed

**1. Task 1 precondition waived (23-35 not executed).** The plan's precondition `grep -q 'provision_callback "ready"' docker/entrypoint.sh` fails because 23-35 has not run. The orchestrator's dispatch said to build against 23-35's planned contract with mocks. The real end-to-end check is in 23-22.

**2. Time zone capture added (orchestrator answer, 2026-11-08).**
- **Where it is stored:** `signup:{provisionId}.timeZone`, not `provision:{sid}`. At checkout only the sign-up record exists; the trigger writes the provision hash later, at the webhook.
- **Files outside the plan's list:** `app/utils/onboarding-flow.ts` (`browserTimeZone`, plus `timeZone` in `checkoutBody`), `app/components/OnboardingForm.vue` and `tests/unit/onboarding-form.test.ts`.

### Auto-fixed issues

**3. [Rule 3 - Blocking] Existing tests that sent a `complete` callback.** These tests would get 400 once `CALLBACK_STATUSES` landed, so they now send `ready`: `capacity.test.ts` (two), `byo-key.test.ts` (one), `retry-stop.test.ts` (two), `cron-sweep.test.ts` (one), and `provision-callback-auth.test.ts` (three, plus the "ten statuses" list). Each keeps its meaning, because the in-flight and AI-key releases moved from complete to ready. Commit `7d46d7e`. The mounted step-list label test in `use-provisioning-status.test.ts` was updated in the GREEN commit `6a53d8f`.

**4. [Rule 3 - Blocking] The cron-sweep replies now carry the billing step.** Every `toEqual` of a sweep reply gains `billing: BILLING_ZERO`, and the zrange-throws test expects `billing: { error: true }` too. The "ready inside the window" test is a special case: its describe wires no billing, so it now records the billing step as `{ due: 1, errors: 1 }`, with the member kept. That is the intended "never skip a missing wiring" behaviour. The SWEEP_LIMIT test counts zrange calls on `sweep:stops` only (commit `db9f4bf`).

**5. [Rule 3 - Blocking] The served check could not reach the gate.** `create-checkout.post.ts` built `useStripe()` eagerly, which threw without `NUXT_STRIPE_SECRET_KEY`. `handleCreateCheckout` also checked the currency before either branch. The route now builds Stripe lazily, and the public gate runs before the currency check (commit `8c010b7`).

**6. [Rule 3] Existing checkout deps gain `paidSignupsEnabled: true`.** Affected: `checkout.test.ts` (1), `promo.test.ts` (5), `capacity.test.ts` (2) and `byo-key.test.ts` (1). The flag is required, as the plan says. With it set, the existing checkout tests pass unchanged. In `promo.test.ts`, the three `checkCode` result asserts gain `fullDiscount: false`, and the list-call assert gains the expand.

**7. Test-shape fixes made while green.**
- The race test's assertion order was changed so mutation (b) fails on the create count rather than on a timeout.
- `billing-mail.test.ts`'s wiring regex was loosened to accept a typed `const onRenewalProblem: … = (invoice, kind, createdSec) => sendRenewalMail(`.

**8. `shared/signup.ts`** now imports `SUBDOMAIN_PATTERN` from `shared/provisioning.ts`. The plan says "reuse the subdomain pattern already used for checkout".

## Known Stubs

- `makeBillingDeps` sets `onHeld: undefined` and `onDeclined: undefined` on purpose. 23-37 wires them. Until then, declined and held sign-ups wait in `sweep:teardown` and `sweep:held`. Nothing is live between the two plans: paid sign-ups are gated off, and the 23-35 site side does not exist yet.
- A `declined` or `held` sign-up shows the plain waiting view on `/success`. The declined screen, the held screen and their copy are 23-37's.

## Threat Flags

None beyond the plan's threat register. The new surfaces are the outbound activation POST, the invoice webhook events and the renewal mail sender. Each is covered by T-23-170 to T-23-179.

## Hand-offs

**23-37 (the teardown and the people-facing B-1 pieces):**
- **Hooks:** `onDeclined(sid)` and `onHeld(sid)` go in `server/utils/billing-wiring.ts` `makeBillingDeps`. Each is called once after its writes. A hook that throws is logged and never undoes the state.
- **Indexes:**
  - `sweep:teardown` has score = declinedAt in ms, and `teardownReason: 'declined'`.
  - `sweep:held` has score = `heldUntil` in ms, which is `(subscriptionCreatedAt + 82800) × 1000`.
  - A void invoice found on a retry also goes to `sweep:teardown`.
- **Fields on `provision:{sid}`:** `pendingSubscriptionId` (cancel it), `invoiceId` (void it), `heldUntil`, `heldAt`, `declinedAt`, `teardownReason`, `subscriptionCreatedAt`, `billing`, `billingError` and `billingTries`.
- **Fields on `signup:{provisionId}`:**
  - `hostedInvoiceUrl` (3DS only; the owner-only button reads it here and nowhere else);
  - `timeZone` (IANA, may be absent; fall back to UTC);
  - `promoId` and `inviteId`.
- **TTLs:** held and declined records live 72 h (259200 s) on all three keys.
- **The code hold** of a held coded sign-up is re-armed until `heldUntil + 600 s`.
- **The paid path:** `onFirstInvoicePaid(provisionId, deps, subscriptionId?)` is the paid path the held sweep and the teardown's void step should call when they find the invoice paid.
- **`stopProvision`** still refuses only a hash with `subscriptionId`, which is written only once paid. A declined or held sign-up is not refused by that guard: the billing test calls `stopProvision` on an unpaid sign-up and gets `{stopped: true}`.
- **The QStash route:** `CRON_STEPS` is `[stops, billing]`; append `held` and `teardowns`. `SweepDeps.billing` is built in the route factory.
- **Statuses on the page:** `declined` stops polling, and `held` stays on "Taking your first payment".
- **Code redemption on a declined coded sign-up:** the subscription was created with the discount, so check in 23-22 whether Stripe counted the redemption.

**23-35 (site side):**
- **The ready callback:** the sign-up app expects `{"provision_id","attempt","status":"ready","site_url","source":"site"}` with the per-provision bearer.
- **`complete`:** the sign-up app answers 400 to it.
- **A repeated `ready`** after billing started is answered `{updated: false}` and only nudges billing, so the redeploy re-send is safe.
- **The activation call:**
  - `POST /localnodes/activate` with `Authorization: Bearer <hex HMAC>`, `Content-Type: application/json`, `User-Agent: LocalNodes-Onboarding/1 (activate)` and the body `{"provision_id":"…"}`, sent with `redirect: 'manual'`.
  - Only a 200 with JSON `{"activated": true}` counts. Everything else is retried: a redirect, 409, 503, 5xx, a network error or a non-JSON body.

**23-21 (runbook):**
- **Webhook events:** add `invoice.paid`, `invoice.payment_failed` and `invoice.payment_action_required` (alongside `checkout.session.completed` and `checkout.session.expired`).
- **Smart Retries:** 7 days, with the end state "mark as unpaid".
- **`NUXT_PAID_SIGNUPS_ENABLED`:** stays false until B-2 (pause and removal) ships. The first 100%-off pilot's free months must not end before then (Q-pilot-renewal: name that first date).
- **Reconciliation rows:**
  - status `ready` or `held` older than 24 h;
  - `billing` `pending` or `rejected`;
  - `billing: paid` with no `activatedAt` (30 activation tries used up; the sign-up left `sweep:billing`).
- **The reconciliation script** skips `sweep:*`, `billing:nudge:*` and `card-mail:*`, and treats `provision:{sid}:billing` as a string key (like `:lock` and `:stopping`).
- **The image:** `NUXT_PROVISION_IMAGE_TAG` must name an image that has 23-35.

**23-22 (dry run):** this is the real end-to-end check of everything above, which is built against mocks only. Check that:
- the subscription is created at ready and not before;
- the first invoice is paid off-session;
- the welcome mail goes out only after payment;
- the 100%-off pilot's $0 first invoice carries the code on the subscription;
- the activation call gets past Cloudflare (record the first try's HTTP code and how many tries it took);
- the gate refuses a paid sign-up with the flag off and lets it through with the flag on;
- on a declined coded sign-up, `times_redeemed` before and after shows whether the code was used up;
- the `subscription_update` renewal mail fires (23-23's forced renewal).

**Orchestrator:**
- Q-B2 and Q-23h are answered and built: the section 3 words, and 23 h.
- Q-pilot-renewal stays open for the runbook.

## Self-Check: PASSED

- Files exist: billing.ts, billing-wiring.ts, billing-mail.ts, billing.test.ts, stripe-webhook-invoice.test.ts and billing-mail.test.ts are all in the onboarding repo.
- Commits are on lane/phase-23: `7d46d7e`, `6a53d8f`, `cd63da3`, `db9f4bf`, `49b8332` and `8c010b7` (`git rev-list --count 50e548b..8c010b7` = 6).

## Review fix (2026-11-09): a busy `invoice.paid` is answered 503

**Finding:** 23-REVIEWS.md, agreed concern 2 (both reviewers, HIGH; Codex reproduced it). When `onFirstInvoicePaid` found the billing lock held, it returned `busy`. The route dropped that value and the webhook answered 200, so Stripe never redelivered the event. The held sweep doesn't re-read the invoice before the deadline (`teardown.ts:213`), so a paid organizer could sit `held` for up to 23 hours. The orchestrator approved the fix on 2026-11-09 (23-ORCH-INBOX.md, Answer to the ESCALATION).

**Fix (onboarding repo):**
- In `server/utils/billing.ts`, `routeInvoiceEvent` now raises a new `BillingBusyError` (an id-free message) when `onFirstInvoicePaid` returns `busy`.
- `handleStripeWebhook` (`server/utils/stripe-webhook.ts`) already answers 503 to any throw from `onInvoice`. It now logs a separate id-free line for this case: "stripe-webhook: a sign-up was busy with an invoice event, Stripe will retry".
- `server/api/stripe-webhook.post.ts` is unchanged. It already awaits `routeInvoiceEvent` and lets the throw through. That is why a throw was chosen over returning the outcome: the decision lives in the tested util, and the route's untested wiring needs no change that a test couldn't see.
- On the busy delivery nothing is written: the record, the held index and the promo hold stay as they were, and no activation call is made. There is no event-id store in the webhook, so "not marked processed" means exactly that.

**Webhook branches that can return busy or skip because of a lock or a once-marker:**

| Branch | What it does | Money state if lost? | Change |
|---|---|---|---|
| `invoice.paid` (first invoice), then `onFirstInvoicePaid`, then `withBillingLock` returns `busy` | answered 200, event lost | **yes**: the payment is real and the sign-up stays held | **fixed: 503** |
| `invoice.paid` (first invoice), `onFirstInvoicePaid` returns `skipped` (no `provision:by-id`, the record is gone, not owed, or no subscription id) | 200 | not a lock. A `declined` record is skipped too, which is 23-REVIEWS item 8. The `by-id` TTL is an Argon MEDIUM. Both go to 23-43. | none here |
| renewal `invoice.payment_failed` / `payment_action_required`, then `sendRenewalMail`, where `SET card-mail:{invoice} NX` is already taken | 200, no second mail | no charge changes. A concurrent holder whose send fails deletes the marker and throws, so its own delivery gets 503 and is redelivered. | none |
| `checkout.session.completed`, then `triggerProvisioning`, where `provision:{session}:lock` NX is taken (or the state already exists) | 200 (`alreadyProcessing`) | no: setup mode saves a card and charges nothing. The lock is the dedupe for repeat deliveries, and answering 503 there would make Stripe retry a finished session for days. Residual risk: a Redis error after the lock is taken leaves the lock for its 1 h TTL, so a retry inside that hour is acknowledged. That's a lost sign-up, not lost money. | none; noted for 23-43 |
| closed-launch invited checkout: the claim belongs to another session, so `refused` | 200 | a real refusal (one claim per invite), not a busy lock. An infrastructure throw there is already 503. | none |
| `recordSetup` returns false (no sign-up record) | 200 | the record is gone, so a retry can't help | none |
| `checkout.session.expired` (release) and the completed-session `rearm` | log and continue | by design ("never raised"): holds expire by themselves | none |
| first-invoice `payment_failed` / `payment_action_required` | 200, ignored | by design: the pay call's own result decides | none |

Teardown's `onPaid` (`billing-wiring.ts:69`) also swallows `busy`. It isn't a Stripe webhook branch, so it belongs to 23-43's single lifecycle lock (items 3 and 8).

**Tests** (`tests/unit/stripe-webhook-invoice.test.ts`, 5 new):
- a held lock gets 503, with nothing written (a byte-equal Redis dump), the record still `held`, the held index unchanged and no activation call, with the launch open and closed;
- after a 503, the redelivery once the lock is free takes the paid path exactly once, and a further duplicate changes nothing;
- `routeInvoiceEvent` rejects with `BillingBusyError`;
- the busy log line carries no id, email or link.

RED: 5 failed (the webhook answered 200).

**Mutations** (each restored from a backup and compared with `cmp`; all killed):

| Mutation | Result |
|---|---|
| the throw removed | 5 fail |
| `BillingBusyError` caught and answered 200 | 4 fail |
| the error-name match broken, so the busy log is lost | 2 fail |
| `busy` turned into `skipped` | 5 fail |

**Gates (onboarding):**
- full vitest: 1989 passed, 0 failed, in 48 files (this baseline includes the parallel `/api/early-access` fixes);
- `npm run build`: ok;
- `npm run check:claims`: PASS;
- typecheck: the same 16 error lines as before, with no new line.

**Commits (onboarding, lane/phase-23):** `2d18233` test (RED), `bf746dd` fix (GREEN).
