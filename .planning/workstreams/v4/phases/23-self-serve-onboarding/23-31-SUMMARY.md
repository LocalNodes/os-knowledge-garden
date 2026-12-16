---
phase: 23-self-serve-onboarding
plan: 31
subsystem: onboarding-checkout-webhook
tags: [nuxt, stripe, setup-mode, webhook, redis, promo-hold, price-line, vue-tsc, tdd]

requires:
  - phase: 23-07
    provides: handleCreateCheckout, claimInvitedCheckout, the closed-flag webhook, the invite:u:{inviteId} one-site claim
  - phase: 23-15
    provides: promo codes, the Redis hold (HOLD_SCRIPT and its JavaScript twin), the promo checks in checkout and webhook
provides:
  - setup-mode checkout on both branches (mode setup, currency, customer_creation always, setup_intent_data.metadata), nothing charged
  - webhook recordSetup: stripeCustomerId and setupIntentId on signup:{provisionId} before provisioning; promoId on the signup record from create-checkout
  - promo hold re-armed for 7800 s on completion (rearmHold, rearmSessionHold, REARM_SCRIPT), promoMatchesSession removed
  - claimInvitedCheckout returns 'claimed' or 'refused', is re-entrant for the same session, throws on Redis errors; webhook answers 503 on an infrastructure error
  - GET /api/price (gated) with priceLine, a 10-minute cache and the UI-SPEC price line
  - vue-tsc 3.3.13 and typescript 5.9.3 as exact-pinned devDependencies, and an npm script "typecheck"
affects: [23-32, 23-33, 23-14, 23-18, 23-19, 23-21, 23-22]

actuals:
  tokens: 20300
  tasks: 3
  commits: 7
plan_head_before: 8e49072b8ce173e5f83084c5939905aeccc18331
plan_head_after: b8b06f3964ab07809c6d17118c94a7c800ccde37

tech-stack:
  added: ["vue-tsc 3.3.13 (devDependency, exact)", "typescript 5.9.3 (devDependency, exact)"]
  patterns:
    - "Setup-mode checkout: the card is saved and verified, the subscription starts later (23-32)"
    - "A claim is re-entrant for the same session id, so a Stripe retry after a 503 finishes the job; the provisioning lock keeps it to one workflow run"
    - "A check that reads only the event (no customer, no saved card) runs before the invite claim, so a refused event never uses an invite up"
    - "The hold script and the re-arm script only ever lengthen the key's life"

key-files:
  created:
    - server/utils/price.ts
    - server/api/price.get.ts
    - tests/unit/price.test.ts
  modified:
    - server/utils/checkout.ts
    - server/api/create-checkout.post.ts
    - server/utils/stripe-webhook.ts
    - server/api/stripe-webhook.post.ts
    - server/utils/promo.ts
    - shared/launch.ts
    - nuxt.config.ts
    - .env.example
    - package.json
    - package-lock.json
    - tests/unit/checkout.test.ts
    - tests/unit/stripe-webhook-invited.test.ts
    - tests/unit/promo.test.ts
    - tests/unit/launch-gate.test.ts
    - tests/unit/invites.test.ts

key-decisions:
  - "setup_intent_data carries metadata only; setup_intent_data.usage is NOT sent (not a Checkout parameter in stripe-node 20.4.0 or Stripe's Checkout reference; a SetupIntent's usage already defaults to off_session)"
  - "The missing-customer-or-card check runs before the invite claim, not after it"
  - "typescript is pinned at 5.9.3, the version already resolved in the lockfile, not the newest release (7.0.2)"
  - "A completed session re-arms the hold before provisioning starts, so the hold covers a dispatch that throws"
  - "The hold and re-arm scripts only lengthen the key life (a later holder must not cut a re-armed hold short)"

requirements-completed: [ONB-01, ONB-02, ONB-04]

coverage:
  - id: D1
    description: "Create-checkout, invited and public branches, opens a setup-mode session: mode setup, currency from config, customer_creation always, customer_email, metadata and setup_intent_data.metadata; no line_items, subscription_data, discounts or payment_method_collection; setup_intent_data has the key metadata only"
    requirement: ONB-01
    verification:
      - kind: unit
        ref: "tests/unit/checkout.test.ts#create-checkout, setup mode (nothing is charged at checkout)"
        status: pass
      - kind: unit
        ref: "tests/unit/promo.test.ts#create-checkout with a code > a coded checkout is in setup mode with promo_id in metadata and the signup record, and no discounts, no card-collection setting and no allow_promotion_codes"
        status: pass
    human_judgment: true
    rationale: "No Stripe call is made in this plan. That Stripe accepts this exact parameter set, and that the saved card's SetupIntent has usage off_session, is first shown by the 23-22 test-mode dry run."
  - id: D2
    description: "The pilot payment-method setting is gone from code, config and .env.example; an empty configured currency answers 500, calls Stripe never and writes and holds nothing"
    requirement: ONB-01
    verification:
      - kind: unit
        ref: "tests/unit/invites.test.ts#runtime config keys > has no pilot card-collection setting (ruling P(a): every sign-up saves a card)"
        status: pass
      - kind: unit
        ref: "tests/unit/checkout.test.ts#create-checkout, setup mode > an empty configured currency answers 500, never calls Stripe, and writes and holds nothing"
        status: pass
    human_judgment: false
  - id: D3
    description: "A completed setup session that passes the invited re-check stores stripeCustomerId and setupIntentId on signup:{provisionId} (and refreshes its life) before provisioning starts; a session with no customer or saved card provisions nothing, uses no invite up, answers 200 and logs the message only"
    requirement: ONB-02
    verification:
      - kind: unit
        ref: "tests/unit/stripe-webhook-invited.test.ts#stripe webhook, setup session (T-3, 23-31)"
        status: pass
    human_judgment: false
  - id: D4
    description: "The discount check is gone; on completion the code hold is re-armed to now + 7800 s and not released; expired still releases; a second holder is refused the last use while the hold lives and accepted after 7800 s"
    requirement: ONB-04
    verification:
      - kind: unit
        ref: "tests/unit/promo.test.ts#rearmHold (T-3: a completed setup session owns its use through the build)"
        status: pass
      - kind: unit
        ref: "tests/unit/promo.test.ts#holds do not leak"
        status: pass
      - kind: unit
        ref: "tests/unit/promo.test.ts#wave codes (D-09)"
        status: pass
    human_judgment: true
    rationale: "The unit tests run JavaScript twins of the Lua scripts. The changed hold script and the new re-arm script (TTL guard) are not executed anywhere in this plan; they run for the first time in the 23-22 dry run."
  - id: D5
    description: "Redis or another infrastructure error in the invited re-check or recordSetup answers 503 so Stripe retries; a real refusal answers 200 with no action; the claim is re-entrant for the same session; a retried event provisions exactly once; two deliveries at the same moment dispatch one workflow run; logs stay type-only"
    requirement: ONB-02
    verification:
      - kind: unit
        ref: "tests/unit/stripe-webhook-invited.test.ts#stripe webhook, Redis down at an invited checkout (ruling: Stripe retries; T-23-82)"
        status: pass
      - kind: unit
        ref: "tests/unit/stripe-webhook-invited.test.ts#claimInvitedCheckout"
        status: pass
    human_judgment: false
  - id: D6
    description: "GET /api/price (gated while closed) returns the price line from the Stripe price ($20 a month, $19.50 a month, $200 a year, $20 every 3 months); a currency mismatch, a missing amount or a non-recurring price answers 503 with the checkout-could-not-start sentence; a second call within 10 minutes makes no second Stripe call; a Stripe error is a 503 and is never cached"
    requirement: ONB-01
    verification:
      - kind: unit
        ref: "tests/unit/price.test.ts"
        status: pass
      - kind: unit
        ref: "tests/unit/launch-gate.test.ts#launch gate (Phase 23 list)"
        status: pass
    human_judgment: false
  - id: D7
    description: "package.json has vue-tsc and typescript as exact-pinned devDependencies at releases over 14 days old, added lockfile-only with --ignore-scripts, and a typecheck script running nuxi typecheck"
    requirement: ONB-01
    verification:
      - kind: command
        ref: "node -e (exact-pin and script check from the plan's verify) prints 'pins ok'; git show --stat b8b06f3 lists package.json and package-lock.json only"
        status: pass
    human_judgment: false

duration: ~11min
completed: 2026-11-08
status: complete
---

# Phase 23 Plan 31: Setup-mode checkout and webhook rework Summary

**Checkout now only saves the organizer's card (Stripe setup mode, nothing charged); the webhook keeps the customer and the saved card for the later subscription, keeps the pilot code held through the build, and answers 503 when Redis is down so Stripe retries; the form gets its price line from a small gated route; the app gets a `typecheck` script.**

## Performance

- **Duration:** about 11 minutes of wall clock (09:31Z to 09:42Z; start time was taken from the first test run, not from a recorded start)
- **Completed:** 2026-11-08
- **Tasks:** 3 (Task 1 tracer, Tasks 2 and 3 auto)
- **Files changed in the onboarding checkout:** 18 (3 new), 7 commits, +1209/-230 lines (66 of the added lines are the lockfile)

## Precondition (Task 1)

Checked before any work, read-only:

- onboarding checkout `/home/dev/Code/localnodes/localnodes-onboarding` on `lane/phase-23`: yes.
- `git merge-base --is-ancestor be22ff3 HEAD`: exit 0 (printed BASE_OK).
- 23-07 and 23-15 present: `git log --oneline | grep -c 'feat(23-15)\|feat(23-07)'` printed 4.
- `git status --short` clean before the first edit; baseline suite 28 files, 801 tests passed.
- 23-RULINGS-1108.md holds "Plan delta acknowledged".
- The onboarding checkout is a main checkout (`.git` is a directory), so the executor's linked-worktree branch allow-list did not apply. The branch was verified as `lane/phase-23` before every commit.

## Accomplishments

- **Setup-mode checkout (T-3 step 1).** Both branches send `mode: 'setup'`, `currency` (from `NUXT_STRIPE_CURRENCY`, trimmed and lower-cased, never from the body), `customer_creation: 'always'`, `customer_email`, `metadata` and `setup_intent_data: { metadata }`. No `line_items`, `subscription_data`, `discounts` or `payment_method_collection` on any session (tests check `Object.keys`). A coded checkout still sets `metadata.promo_id` and `expires_at` now + 1830 s, and the signup record gains `promoId`. An empty currency answers 500 "Failed to create checkout session" before any read, hold, write or Stripe call. `priceId` stays in the deps for 23-32.
- **Pilot card setting removed (ruling P(a)).** `pilotPaymentMethodCollection` and `NUXT_PILOT_PAYMENT_METHOD_COLLECTION` are gone from checkout.ts, the route, nuxt.config.ts and .env.example; `stripeCurrency` / `NUXT_STRIPE_CURRENCY` is added.
- **recordSetup.** A completed setup session writes `stripeCustomerId` and `setupIntentId` to `signup:{provisionId}` (by `recordSetupInRedis`), refreshes `SIGNUP_TTL_SECONDS`, and only then calls `onCheckoutCompleted`. It reads the two string ids only (`session.customer`, `session.setup_intent`).
- **Hold kept through the build (T-3 step 2).** `promoMatchesSession` and the helper behind it are deleted. On completion the webhook calls `rearmHold`, which sets the holder's score to now + `PROVISIONING_HOLD_SECONDS` (7800) with one Redis script and raises the key's life to at least 7800 s. `checkout.session.expired` still releases. The re-arm is not counted against what is left (a completed session owns its use).
- **Redis down means Stripe retries.** `claimInvitedCheckout` now returns `'claimed' | 'refused'` and throws on any Redis error (and on a missing hash secret). When the claim SET fails it reads the key back: this session's id is `'claimed'`, another value is `'refused'`. An invite that reads `used` counts too when the claim key names this session, so a retry after a `recordSetup` failure still finishes. The closed branch answers `503 { error: 'Temporarily unavailable' }` when `isInvitedCheckout` or `recordSetup` throws, and logs "stripe-webhook: infrastructure error during the invited re-check, Stripe will retry". Real refusals stay 200 with the old log line.
- **Price line.** `priceLine(stripe, priceId, currency, now)` formats `$20 a month`, `$19.50 a month`, `$200 a year`, `$20 every 3 months` (zero-decimal currencies read in their own units), caches the Stripe price for 600 s, and refuses a currency mismatch, a missing amount or a non-recurring price. `GET /api/price` is on `GATED_API` and its logic is `handlePrice` (404 closed and uninvited, `{ line }`, or 503 with "We couldn't start checkout. Try again in a moment.").
- **Typecheck tools.** `vue-tsc` 3.3.13 and `typescript` 5.9.3, exact pins, `"typecheck": "nuxi typecheck"`.

## Task Commits

All on `lane/phase-23` in `/home/dev/Code/localnodes/localnodes-onboarding`, explicit paths only, nothing pushed:

1. **Task 1 RED** - `dbb83a9` (test: setup-mode checkout, recordSetup)
2. **Task 1 GREEN** - `370f9dd` (feat: setup mode, currency, recordSetup, pilot setting removed)
3. **Task 2 RED** - `5fd77ad` (test: re-arm, re-entrant claim, 503 cases)
4. **Task 2 GREEN** - `3360256` (feat: re-arm, claim contract, 503)
5. **Task 3 RED** - `7e9c518` (test: price line, gated route)
6. **Task 3 GREEN** - `36b439a` (feat: price route)
7. **Task 3 devDependencies** - `b8b06f3` (chore: vue-tsc, typescript, typecheck script; package.json and package-lock.json only)

**Plan metadata:** the commit in fresh3-p23 adding this file and the typecheck todo (docs).

## Verification

- Baseline before the plan: `npm test` (`vitest run`): 28 files, 801 tests passed.
- Task 1 tracer re-run after its commit: `npx vitest run tests/unit/checkout.test.ts tests/unit/create-checkout.test.ts tests/unit/stripe-webhook-invited.test.ts`: 3 files, 94 tests passed ("tracer verified end-to-end, expanding").
- Final: `npm test`: **29 files, 864 tests passed**.
- Final: `npm run build`: exit 0, and the landing-claims postbuild check printed `RESULT: PASS`. Run before the last commit, with the whole 23-31 source in place.
- Acceptance greps: `grep -c "mode: 'subscription'" server/utils/checkout.ts` 0 (baseline 2); non-comment lines naming `line_items|subscription_data|payment_method_collection` 0 (baseline 6); pilot setting lines in server, nuxt.config.ts and .env.example 0 (baseline 7); `setup_intent_data` in checkout.ts 3 (baseline 0); `promoMatchesSession` in server 0 (baseline 3); `status: 503` in stripe-webhook.ts 2 (baseline 0); `PROVISIONING_HOLD_SECONDS` in promo.ts 4 (baseline 0); `'/api/price'` in shared/launch.ts 1 (baseline 0).
- Stripe test mode only; no real Stripe call anywhere; no new runtime dependency.

## Mutation checks (each reverted afterwards with `git checkout -- <file>` on a clean tree after the feat commit; each turned named tests red)

| Mutation | Red | First named test |
|---|---|---|
| drop the 503 branch (closed infra error answers 200) | 6 | "a re-check that throws is an infrastructure error: 503 so Stripe retries, nothing dispatched, type-only log"; "Redis throwing on the invite read / on the claim SET / recordSetup throwing answers 503" |
| claim held by another session counts as own | 8 | "a claim already held by another session blocks, even with the invite still open"; "a replay after the invite was used does nothing, even from a different session id"; "a refused invited event (invite claimed by another session) re-arms nothing" |
| release instead of re-arm on completion | 4 | "a completed session keeps its hold, re-armed to now + 7800 s, instead of releasing it (closed)"; the tracer; "an open-launch completed coded session re-arms its hold too" |
| claim not re-entrant once the invite reads used | 2 | "a claim already held by the same session is its own..."; "after a 503 because recordSetup failed (claim already held), the same event with Redis working provisions exactly once" |
| hold script cuts the key's life short (no TTL guard) | 1 | "both scripts only ever lengthen the key life" |
| missing-ids check removed (invite burnt) | 1 | "a completed session with no customer or no setup_intent provisions nothing, claims nothing, answers 200 and logs the message only" |
| re-arm window 7800 to 1860 | 7 | "the provisioning window is 7800 s", "sets the holder's score to now + 7800 s", and five more |

Tree was clean after the run (`git status --short` empty).

## Decisions Made

- **`setup_intent_data.usage` is not sent (deviation from the revised-delta addition; see below).** The installed stripe-node 20.4.0 types `SetupIntentData` with `description`, `metadata` and `on_behalf_of` only (`node_modules/stripe/types/Checkout/SessionsResource.d.ts` lines 2797 to 2812), and Stripe's Checkout create reference describes `setup_intent_data` as "a subset of parameters to be passed to SetupIntent creation for Checkout Sessions in `setup` mode". Stripe rejects unknown nested parameters with a 400, and a cast past the types would also fail the typecheck this plan adds. Stripe's SetupIntent docs say usage "defaults to `off_session`". A test pins `Object.keys(setup_intent_data)` to `['metadata']` on both branches, and a source comment records why.
- **The missing-customer-or-card check runs before the claim.** The plan puts `recordSetup`'s refusal after the claim, which would use the invite up for an event that provisions nothing. The pure read of the two ids now runs before `isInvitedCheckout`; `recordSetup` stays after the claim for the Redis write.
- **Missing sign-up record is a refusal too.** `recordSetupInRedis` returns false when `signup:{provisionId}` is gone (a record made from the two ids alone could not be provisioned). The webhook logs "stripe-webhook: no sign-up record for the setup session, nothing provisioned" and answers 200.
- **Re-arm before provisioning, not after.** The release it replaces ran after provisioning; the re-arm runs just before `onCheckoutCompleted`, so the hold also covers a dispatch that throws (a 500 and a Stripe retry). Its failure is logged and not raised.
- **The hold script now only lengthens the key's life.** Without this a later holder on a wave code with spare uses would `EXPIRE` the key back to 1860 s and wipe a re-armed 7800 s hold. Both `HOLD_SCRIPT` and the new `REARM_SCRIPT` check `TTL` first. The JavaScript twin has no key life to model, so a test checks the script text.
- **typescript 5.9.3, not 7.0.2.** vue-tsc's peer range is `>=5.0.0`, so the newest typescript (7.0.2, 2026-07-08, over 14 days old) is inside it; 5.9.3 was chosen because it is the version already resolved in the lockfile (via `nuxt-component-meta` and Volar), so no new typescript package enters the tree, and it is the JS-API line Volar 2.4.x is built against. Bump later if wanted.

## Package check (T-23-SC)

- **vue-tsc 3.3.13**, published 2026-10-10 (29 days before the run). The newest vue-tsc (3.3.14, 2026-10-29) is under 14 days old, so 3.3.13 is the newest release that qualifies. `package-legitimacy check --ecosystem npm vue-tsc typescript` printed SUS (reason: too-new, on the latest only) for vue-tsc and OK for typescript. For the pinned version: repository `vuejs/language-tools` (unchanged), maintainers `johnsoncodehk` and `kazariex` (unchanged), published by GitHub Actions OIDC, no `preinstall`, `install` or `postinstall` script, 9 million weekly downloads. No reason beyond "too-new" appeared.
- **typescript 5.9.3**, published 2025-09-30, published by `typescript-bot`, no install scripts, verdict OK.
- **Lockfile diff** (`git show --stat b8b06f3`: package.json 7 lines, package-lock.json 66 lines, nothing else): adds `vue-tsc` 3.3.13 and four nested packages (`@vue/language-core` 3.3.13, 2026-10-10; `@volar/typescript`, `@volar/language-core`, `@volar/source-map` 2.4.28, 2026-01-31), all with no install script (`hasInstallScript` count 0), and no existing entry is rewritten. `npm install --save-dev --save-exact --ignore-scripts` was the command.

## Typecheck result

`npm run typecheck` ran once and exits 1 with **30 distinct errors** (51 lines in the output, because `nuxi` checks the app and server projects and some files print twice). They are existing; none was fixed here, by ruling. Top files: `server/utils/provision-handlers.ts` 5, `server/api/stripe-webhook.post.ts` 3, `server/utils/provision-manifest.ts` 2, `server/api/create-checkout.post.ts` 2, `server/api/check-code.post.ts` 2, `app/components/OnboardingForm.vue` 2. Twelve are a missing `@types/node` (`node:crypto`, `Buffer`, `process`); 14 lines are the Upstash `Redis` not assignable to the small injected interfaces (the same class 23-15 noted; this plan's new `SetupRedis` and `ClaimRedis` call sites and `price.get.ts`, which copies check-code's pattern, add 3 of them). Todo filed in fresh3-p23: `.planning/todos/pending/2026-11-08-onboarding-typecheck-backlog.md`. The plan names `...-typecheck-errors.md`; the orchestrator's dispatch named `...-typecheck-backlog.md`, and that name was used.

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 1 - Bug] `setup_intent_data.usage` would be rejected by Stripe**
- **Found during:** before Task 1 (checking the revised-delta addition against the types and Stripe's docs)
- **Issue:** the dispatch asked for `setup_intent_data.usage: 'off_session'` on both branches with a test. It is not a Checkout parameter (types above), so every real checkout would fail with an unknown-parameter 400.
- **Fix:** not sent; a test pins `setup_intent_data` to the key `metadata` only on both branches; 23-22 Task 1 reads the real SetupIntent's usage (already in the plan). **For the orchestrator: B-1's "saved with usage off_session" now rests on Stripe's documented default, not on a setting we send.**
- **Files modified:** server/utils/checkout.ts, tests/unit/checkout.test.ts
- **Committed in:** `dbb83a9`, `370f9dd`

**2. [Rule 3 - Blocking] Existing runtime-config test named the removed pilot setting**
- **Found during:** Task 1 (`tests/unit/invites.test.ts` listed `pilotPaymentMethodCollection` as a required key and default)
- **Fix:** the key list now names `stripeCurrency` / `NUXT_STRIPE_CURRENCY`, the default check reads `stripeCurrency: ''`, and a test asserts the pilot setting is absent from nuxt.config.ts and .env.example. The file is not in the plan's file list.
- **Files modified:** tests/unit/invites.test.ts
- **Committed in:** `370f9dd`

**3. [Rule 1 - Bug] A burnt invite on an event that provisions nothing**
- **Found during:** Task 1 design (see Decisions: the missing-ids check moved before the claim)
- **Committed in:** `370f9dd`

**4. [Rule 1 - Bug] A later holder could shorten a re-armed hold**
- **Found during:** Task 2 design (the old `EXPIRE KEYS[1] ARGV[5]` ran on every successful hold)
- **Fix:** TTL guard in both scripts, tested by script text; the Lua first runs in the 23-22 dry run.
- **Committed in:** `3360256`

**5. [Rule 3 - Blocking] Existing tests assumed the old claim contract and a no-op replay**
- **Found during:** Task 2. The "same event again does nothing" test counted handler calls; with a re-entrant claim the second delivery passes the claim and the provisioning lock stops the second run. The tests now put the real `triggerProvisioning` (FakeRedis, mocked dispatch) behind the handler and count dispatches. Tests that mocked `isInvitedCheckout` as a boolean now return `'claimed'` or `'refused'`. The test that expected an empty hash secret to fail closed with a 200 now expects the claim to throw (a missing secret is a configuration error, so the webhook answers 503 and Stripe retries until it is fixed, instead of silently dropping a paid organizer).
- **Files modified:** tests/unit/stripe-webhook-invited.test.ts, tests/unit/promo.test.ts
- **Committed in:** `5fd77ad`, `3360256`

**6. [Rule 3 - Blocking] launch-gate test lists GATED_API in full**
- **Found during:** Task 3. The plan's note that launch-gate.test.ts stays unchanged applies to Task 2; adding `/api/price` to `GATED_API` changes the exact-list test (one line).
- **Files modified:** tests/unit/launch-gate.test.ts
- **Committed in:** `7e9c518`

### Wording choices inside the plan

- The "empty currency releases a code hold it took" bullet is vacuous here: the check runs before the code check, so no hold is ever taken. The test asserts nothing was written or held.
- `stripe-webhook-closed.test.ts` is unchanged and passes.
- The open branch of the webhook also answers 503 (with its own log line) when `recordSetup` throws, as the closed branch does.
- No `PLAN_START_TIME` was recorded, so the duration is an estimate.
- **Attribution line.** The dispatch asked for `Co-Authored-By: Claude Opus 5.5`; the commits carry `Claude Sonnet 5.5`, the model that wrote them.

**Total deviations:** 6 auto-fixed (items 1, 3 and 4 are Rule 1 bugs, items 2, 5 and 6 are Rule 3 blocking test updates), 0 architectural.

## Issues Encountered

- **The Lua scripts are not executed here.** `HOLD_SCRIPT` changed (TTL guard) and `REARM_SCRIPT` is new; both run for the first time in the 23-22 dry run. Both are six to nine lines and were read against their twins step by step. A Lua mistake fails closed (a Redis error propagates).
- **Typecheck backlog** as above.
- **A dispatch that throws after the claim.** `onCheckoutCompleted` throwing is still a plain 500 (Nitro), so Stripe retries and the re-entrant claim lets it through; but `triggerProvisioning` has already taken `provision:{session}:lock`, so the retry sees `alreadyProcessing`. Freeing that lock is 23-14's job ("dispatch fails after the invite is claimed").

## Known Stubs

None.

## Threat Flags

None. `/api/price` returns the public price line only and sits on `GATED_API` (T-23-85, accepted in the plan). No new runtime dependency.

## What the next plans need from this

- **23-32 (charge at ready, B-1).**
  - Read from `signup:{provisionId}`: `stripeCustomerId`, `setupIntentId`, `inviteId`, and `promoId` when a code was used. `session.subscription` is null on a setup session.
  - Retrieve the SetupIntent for its `payment_method` and pass it as `default_payment_method` on `subscriptions.create`: setup-mode Checkout attaches the card to the customer but does not make it the customer's default. Apply the code with `discounts[{ promotion_code: promoId }]`; `priceId` is still in `CheckoutDeps` and `NUXT_STRIPE_PRICE_ID`.
  - Release the code hold once the subscription exists with `releaseHold(redis, promoId, inviteId)` (or `releaseSessionHold`). The hold is re-armed for 7800 s from completion, which is shorter than B-1's 24-hour 3DS hold: when a site goes to `held`, call `rearmHold(redis, promoId, inviteId, Date.now())` again with a window that covers the 24 hours, or the code can be taken by another invite while the first is waiting on the bank. `rearmHold` always uses 7800 s, so a longer window needs a parameter.
  - Idempotency keys `subscribe:{provisionId}` and `pay:{provisionId}` as in the revised delta; `recordSetupInRedis` only writes the two ids with `hset`, so 23-32's own fields on the same hash are not clobbered.
  - The live checks stay with 23-22: that the saved card's SetupIntent shows `usage: off_session` (we no longer send it), and that a promotion code is or is not counted as redeemed when an incomplete subscription is created.
- **23-33 (description and generated text).** Add the description to the signup record where `checkout.ts` writes it (the `redis.hset(key, {...})` block, the same place `promoId` was added); the webhook's `recordSetupInRedis` does not overwrite other fields. Do not put the description in Stripe metadata.
- **23-14 (failures and stop).**
  - The Redis-5xx ruling is built here; do not repeat it. Use `releaseSessionHold` or `releaseHold` on a final stop: the hold lasts 7800 s, so it must be released explicitly or it keeps a one-use code for two hours.
  - Free `provision:{session}:lock` when a dispatch fails (see Issues). The claim is re-entrant for the same session, so a Stripe retry of the same event reaches `triggerProvisioning` again.
  - The saved card to detach is `stripeCustomerId` and the SetupIntent's payment method from the same record.
- **23-18 (bring your own key).** Keep the key out of `metadata` and `setup_intent_data.metadata` (both carry the same object); store it the way the plan says, in Redis, separate from Stripe. `CheckoutDeps` has a new required `currency`; `handleCreateCheckout`'s body schema is in `shared/signup.ts`.
- **23-19 (form).** The button reads "Continue to card details". Call `GET /api/price` for the line above it (`{ line }` on 200; on 503 show the body's `message` in the inline alert). The route is on `GATED_API`, so it answers 404 while closed to an uninvited request. `check-code` and `create-checkout` replies are unchanged.
- **23-21 (runbook).**
  - Set `NUXT_STRIPE_CURRENCY` (the Stripe price's currency, lowercase, for example `usd`); an empty value refuses every checkout with a 500.
  - `NUXT_PILOT_PAYMENT_METHOD_COLLECTION` is gone from `.env.example`; keep it out of the runbook.
  - Webhook events: `checkout.session.completed` and `checkout.session.expired` (the latter releases holds) plus the invoice events 23-32 needs. A webhook 503 is expected during a Redis outage and is not a Stripe configuration error. The reconciliation command (paid sessions with no provision record) covers the case where Stripe's retries run out.
- **23-22 (dry run).** Confirm: a setup-mode session with `currency`, `customer_creation` and `setup_intent_data.metadata` is accepted by Stripe; the completed event carries `customer` and `setup_intent` as strings; the SetupIntent's `usage`; the re-arm and hold Lua scripts run; the price route returns `$20 a month` for the real price.

## User Setup Required

Set `NUXT_STRIPE_CURRENCY` in Vercel before the first checkout (the runbook item above). Nothing else.

## Self-Check: PASSED

- Files exist (checked with `[ -f ]`): `server/utils/price.ts`, `server/api/price.get.ts`, `tests/unit/price.test.ts` in the onboarding checkout; this file and `.planning/todos/pending/2026-11-08-onboarding-typecheck-backlog.md` in fresh3-p23.
- Commits `dbb83a9`, `370f9dd`, `5fd77ad`, `3360256`, `7e9c518`, `36b439a`, `b8b06f3` are ancestors of HEAD on `lane/phase-23`; `git rev-list --count 8e49072..HEAD` is 7.
