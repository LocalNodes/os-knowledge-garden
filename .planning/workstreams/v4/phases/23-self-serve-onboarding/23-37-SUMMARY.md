---
phase: 23-self-serve-onboarding
plan: 37
subsystem: sign-up site (undoing a failed first payment, the 3DS hold, the owner-only confirm button, the held and declined screens)
tags: [stripe, billing, teardown, 3ds, qstash, resend, github-actions, redis, lock, nuxt, a11y, axe, vitest, playwright]
status: complete
requires:
  - 23-32 (statuses held and declined, teardownReason, pendingSubscriptionId, invoiceId, heldUntil, sweep:held, sweep:teardown, onHeld and onDeclined hooks, onFirstInvoicePaid, withBillingLock, signup.timeZone and hostedInvoiceUrl)
  - 23-36 (teardown-instance.yml: the dispatch inputs, the teardown-check go-ahead, the result words)
  - 23-38 (the stop lock, CRON_STEPS, handleCronSweep, STOPS_INDEX)
  - 23-14, 23-17, 23-18 (stopProvision and its six steps), 23-18 (sessionHash at checkout), 23-20 (SUCCESS_COPY, the /success branches), 23-39 (F8 focus rule, the skip link, the recorded-run method)
provides:
  - stopProvision as the one teardown runner for build_failed, declined and held_expired (new steps stopInvoice, stopInvite, stopApp; tornDown)
  - server/utils/teardown.ts (reopenInvite re-export, handleTeardownCheck, handleTeardownResult, sendHeldMail, sweepHeld, sweepTeardowns, handleConfirmPayment)
  - GET /api/teardown-check and POST /api/teardown-result (ungated, per-provision bearer); POST /api/confirm-payment (gated, owner only, 303)
  - github.ts dispatchTeardownWorkflow and dispatchTeardown (teardown-instance.yml)
  - billing-wiring.ts makeStopDeps and teardownHook; onDeclined and onHeld wired
  - CRON_STEPS [stops, held, billing, teardowns]
  - signup.ownerSessionHash; status reply keys heldUntil and canConfirm (held only) and heldExpired (declined only)
  - mails "Your card was declined", "Confirm your payment", "We've removed your site"; shared/billing-time.ts formatHeldUntil and mailTimeZone
  - app components PaymentHeld and PaymentDeclined; SUCCESS_COPY.held and .declined; heldBody
affects: [23-21, 23-22, 23-23]
tech-stack:
  added: []
  patterns:
    - "One teardown runner: a reason field picks the steps, one lock, one done flag per step, the irreversible step last"
    - "A paid invoice found by the void step aborts the teardown and hands back to billing; a Stripe error is read again before it counts as a failure"
    - "Decide under the billing lock, act after it: the paid path and the stop each take their own lock"
    - "An owner-only action is a form POST that answers 303 to the owner and 404 to everyone else, so the target URL is in no HTML"
key-files:
  created:
    - ../localnodes-onboarding/server/utils/teardown.ts
    - ../localnodes-onboarding/server/api/teardown-check.get.ts
    - ../localnodes-onboarding/server/api/teardown-result.post.ts
    - ../localnodes-onboarding/server/api/confirm-payment.post.ts
    - ../localnodes-onboarding/shared/billing-time.ts
    - ../localnodes-onboarding/app/components/PaymentHeld.vue
    - ../localnodes-onboarding/app/components/PaymentDeclined.vue
    - ../localnodes-onboarding/tests/unit/teardown.test.ts
    - ../localnodes-onboarding/tests/unit/confirm-payment.test.ts
    - .planning/workstreams/v4/phases/23-self-serve-onboarding/a11y/axe-success-payment.json
    - .planning/workstreams/v4/phases/23-self-serve-onboarding/a11y/axe-success-held-owner.json
    - .planning/workstreams/v4/phases/23-self-serve-onboarding/a11y/axe-success-held-other.json
    - .planning/workstreams/v4/phases/23-self-serve-onboarding/a11y/axe-success-declined.json
  modified:
    - ../localnodes-onboarding/server/utils/retry-stop.ts, github.ts, mail-copy.ts, billing-wiring.ts, cron-sweep.ts, checkout.ts, provision-handlers.ts, invites.ts
    - ../localnodes-onboarding/server/api/provision-status.get.ts, provision-callback.post.ts, retry-provisioning.post.ts, cron/sweep.post.ts
    - ../localnodes-onboarding/shared/launch.ts
    - ../localnodes-onboarding/app/utils/reason-copy.ts, app/pages/success.vue, app/composables/useProvisioningStatus.ts, app/app.config.ts
    - ../localnodes-onboarding/tests/unit/ (retry-stop, cron-sweep, mail-copy, launch-gate, provision-status, create-checkout, use-provisioning-status, tokens, capacity, byo-key, billing)
    - tests/a11y/onboarding.spec.ts, tests/a11y/helpers/phase23-states.ts, tests/a11y/helpers/onboarding-mocks.ts
decisions:
  - "reopenInvite lives in invites.ts and teardown.ts re-exports it, so retry-stop.ts imports it without an import cycle (retry-stop -> teardown -> provision-handlers -> retry-stop)"
  - "The paid hand-back writes status ready and billing pending and joins sweep:billing as well as calling onPaid, so a busy or unwired paid path is finished by 23-32's billing step"
  - "The held step reads every member of sweep:held (oldest heldUntil first, at most 50), not only due ones, so a failed onHeld mail is retried before the deadline"
  - "The declined status reply gains heldExpired, so the page can tell a declined card from a 3DS hold that ran out (the orchestrator's Q-held-expiry answer needs two screens)"
  - "A held_expired teardown sends the approved 'We've removed your site' mail (Idempotency-Key removed-mail-{provisionId}); unpaid teardowns keep their records 72 hours"
  - "formatHeldUntil takes an optional zone: the page passes none (the browser's), mails pass the zone kept at checkout or UTC"
metrics:
  duration: "about 2 hours of wall time (2026-11-08, evening, MST)"
  completed: 2026-11-08
actuals:
  tokens: 54000    # chars/4 over the onboarding diff 8c010b7..a707e13 (184,540 chars) plus the fresh3 a11y diff and this summary
  tasks: 3
  commits: 10      # MEASURED: onboarding git rev-list --count 8c010b7..a707e13 = 8; fresh3 8aabb93 plus this summary's commit = 2 (other lanes' commits on fresh3 main excluded)
plan_head_before: 8c010b7731a3f37712c73ae23da6405a599c30a0   # onboarding lane/phase-23; fresh3 main was 42a04233aff6c0c6812966cdbd8c4f94f90609b6
plan_head_after: a707e13   # onboarding lane/phase-23
---

# Phase 23 Plan 37: Undo and Explain a Failed First Payment Summary

**A declined first payment is now undone once: the unpaid invoice is voided and the unfinished subscription cancelled first, then the code, the lock, the card, the invite, one mail, the room and the AI key, and last a request to 23-36's tag-guarded workflow to delete the half-made site. A 3DS hold gets one "Confirm your payment" mail, a QStash step that hands the site over if the payment arrives or tears it down when the 23 hours run out, and a confirm button on /success that only the browser that made the sign-up can use. A build that fails twice now asks for its app to be deleted too.**

Everything is built and tested with mocks only (FakeRedis, a Stripe mock that throws the SDK's own error classes, mocked Resend and GitHub calls). No Stripe, Resend, Upstash, QStash, GitHub or Coolify call was made, and teardown-instance.yml was never dispatched. The onboarding repo's push URL is still `no_push`; nothing was pushed.

**One piece is not built and needs an answer: the "Payment not confirmed" page has no approved h1 or browser title (see "Blocker" below).**

## Commits

Onboarding repo, `lane/phase-23` (8 commits, `git rev-list --count 8c010b7..a707e13`):

| Task | Commit | Kind |
|------|--------|------|
| 1 (tracer) | `712b7a8` | test (RED): teardown order, idempotency, paid abort, invite reopen, the check and result routes, the dispatch, the D-18 line |
| 1 (tracer) | `7385c68` | feat (GREEN): stopInvoice, stopInvite, stopApp, tornDown; dispatchTeardownWorkflow; teardown-check and teardown-result; the declined mail; makeStopDeps; onDeclined |
| 2 | `0d13dd6` | test (RED): formatHeldUntil, the held mail, sweepHeld, sweepTeardowns, CRON_STEPS, ownerSessionHash, the status reply keys, confirm-payment |
| 2 | `3643926` | feat (GREEN): the 3DS mail, the held and teardowns steps, the removed mail, the owner binding, POST /api/confirm-payment |
| 3 | `b7e2f2a` | test (RED): held and declined words, composable refs, mounted screens, branch order, the solid secondary button |
| 3 | `1a94cbc` | feat (GREEN): PaymentHeld, PaymentDeclined, success.vue branches, app.config solid secondary |
| 3 (fix) | `144c26b` | test (RED): a sessionless confirm POST answers 404 before any Redis client is built |
| 3 (fix) | `a707e13` | fix (GREEN): the confirm route builds Redis lazily |

fresh3 `main` (by path, not pushed): `8aabb93` test(23-37) a11y for the four new states, plus this SUMMARY's docs commit.

## What was built

**Task 1 (B-1 steps 4 and 7, Tom's answer 2, the D-18 note).**
- **retry-stop.ts is the one teardown runner.** `runStop` reads `teardownReason` and writes `build_failed` when it is unset. The steps, each with a done flag, in this order:
  1. `stopInvoice` (declined and held_expired only): retrieve the invoice; paid stops everything (below); otherwise void it, then cancel `pendingSubscriptionId`. A Stripe error is read again: an invoice already `void`, or a subscription already `canceled` or `incomplete_expired`, counts as done; a fresh read that shows `paid` hands back.
  2. `stopHold`, `stopLock`, `stopCard` (unchanged).
  3. `stopInvite` (declined and held_expired only): `reopenInvite`. Throws when the invite secret is not wired.
  4. `stopMail`, chosen by reason: build_failed the stopped mail (`stop-mail-`), declined the declined mail (`declined-mail-`), held_expired the removed mail (`removed-mail-`).
  5. `stopCapacity`, `stopAiKey` (unchanged).
  6. `stopApp`, last: `deps.teardown({ subdomain, provisionId })`, then `teardownDispatchedAt`. Throws when not wired.
- **The end.** build_failed: `stopped: true`, 24 hours (as before). declined and held_expired: `tornDown: true`, 72 hours (23-32's KEEP_SECONDS); `stopped` stays unset. Both leave `sweep:stops` and `sweep:teardown`.
- **The paid hand-back.** Status `ready`, billing `pending`, teardownReason `''`; leaves `sweep:teardown` and `sweep:held`; joins `sweep:billing`; calls `onPaid(provisionId)` (23-32's `onFirstInvoicePaid`). It returns `{ stopped: false }`.
- **Guards.** A subscriptionId (unchanged) or status `complete` (new) is never stopped. `tornDown` returns `{ stopped: true }` with no call.
- **The D-18 line** is now `retry-stop: stopped (build_failed); teardown requested for Coolify app <uuid|none>`, or `retry-stop: torn down (<reason>); teardown requested for Coolify app <uuid|none>`. It is still the only log line with an id.
- **reopenInvite** (in invites.ts, re-exported by teardown.ts): the invite hash must still carry the sign-up's invite id; `invite:u:{inviteId}` is deleted only while it holds this sign-up's session id; then `status: open`, `usedAt: ''`. A claim held by another session leaves everything alone. A missing invite logs `teardown: invite not found, nothing reopened` and the flag is still set.
- **github.ts** `dispatchTeardownWorkflow`: POST `.../teardown-instance.yml/dispatches` with `{ ref: 'main', return_run_details: true, inputs: { subdomain, provision_id, callback_url: 'https://localnodes.xyz' } }`; a refusal throws `GitHub teardown dispatch failed (<status>)` only. `dispatchTeardown` is the runtimeConfig wrapper.
- **The workflow's routes** (teardown.ts, thin routes, `no-store`, not gated):
  - `GET /api/teardown-check?provision_id`: bearer before any read (401); unknown 404 `{teardown:false}`; 200 `{teardown:true}` only for declined or held_expired with `stopInvoice` done, or `failedAttempts >= 2`; 409 `{teardown:false}` for a subscriptionId, status complete, or anything else.
  - `POST /api/teardown-result`: bearer for the body's id (401); a result outside `deleted|gone|refused|failed` is 400; stores `teardownApp` and `teardownAppAt`; logs `teardown-result: <word>`.
- **billing-wiring.ts.** `makeStopDeps(config, keepAlive?)` (Redis, Stripe, the mailer, the invite secret, `teardown: dispatchTeardown`, `onPaid`). `teardownHook(run, keepAlive?, log)` runs one hook through keepAlive and logs `teardown: not finished, the sweep resumes it` on a throw. `onDeclined` runs `stopProvision`. The status, callback, retry and sweep routes now spread `makeStopDeps`, so a build-failure stop from any trigger asks for the delete.

**Task 2 (B-1 step 5, Tom's answer 3, the afternoon ruling).**
- **shared/billing-time.ts** `formatHeldUntil(ms, timeZone?)`: "November 9, 2026 at 4:15pm UTC" shape (12-hour, lowercase am/pm, short zone name). No zone means the runtime's own (the browser's on the page); an unknown zone means UTC. `mailTimeZone(stored)` gives the kept zone or UTC.
- **Mails** (mail-copy.ts): `buildHeldMail({ until, link })` (section 12 "Confirm your payment", word for word) and `buildRemovedMail()` ("Payment not confirmed (mail)", word for word).
- **sendHeldMail** (onHeld, and the held step): only for a held sign-up without `heldMailSent`; to `signup.email`, button to `signup.hostedInvoiceUrl`, the time in `signup.timeZone` or UTC, `Idempotency-Key: held-mail-{provisionId}`; `heldMailSent` only after Resend took it.
- **sweepHeld** (the held step): one read of `sweep:held`, oldest first, at most 50. Not held: removed. No mail yet: sent. Past heldUntil: under `withBillingLock` the invoice is read; paid: after the lock, `onFirstInvoicePaid`; otherwise status and billing `declined`, `teardownReason: held_expired`, into `sweep:teardown`, out of `sweep:held`, and after the lock `stopProvision`. Counts `{ due, mailed, confirmed, expired, busy, errors }`.
- **sweepTeardowns** (the teardowns step): due members of `sweep:teardown`; owes nothing (gone, torn down, a subscriptionId, complete, not an unpaid reason): cleared; otherwise `stopProvision`. Counts `{ due, tornDown, busy, cleared, errors }`.
- **CRON_STEPS** is `[stops, held, billing, teardowns]`. No vercel.json and no `crons` in nuxt.config.ts.
- **Owner binding.** Checkout writes `ownerSessionHash: deps.sessionHash` on `signup:{provisionId}` when set. The status route hashes the request's `ln_invite` with sha256; the reply for `held` adds `heldUntil` (ISO) and `canConfirm` (constant-time `sameSessionHash`); `declined` adds `heldExpired`. The hosted URL is never read there.
- **POST /api/confirm-payment** (gated): `session_id` from JSON or a form body; the owner of a held sign-up whose stored URL starts with `https://invoice.stripe.com/` gets 303 with `Location`; everyone else 404 `Not Found`. Always `Cache-Control: no-store` and `Referrer-Policy: no-referrer`. Nothing is logged.

**Task 3 (the screens).**
- `SUCCESS_COPY.held` (`Confirm Your Payment`, the body with `{time}`, `Confirm my payment`) and `.declined` (`Your Card Was Declined`, the alert, `Try again`), with `heldBody(time)`.
- **PaymentHeld.vue**: h1 focused on mount; the body in the neutral alert look; only when `canConfirm`, `<form method="post" action="/api/confirm-payment">` with a hidden `session_id` and one primary submit button. No URL, no script needed.
- **PaymentDeclined.vue**: h1 focused on mount; the danger alert with no alert role (F8); one primary `Try again` to `/invite`.
- **success.vue** branch order: no session, declined (a declined card only), held, stopped or failed, complete, waiting. Titles `Confirm Your Payment - LocalNodes` and `Your Card Was Declined - LocalNodes`. The polite region is silent while declined.
- **useProvisioningStatus**: `isHeld`, `isDeclined`, `heldUntil`, `canConfirm`, `heldExpired`; polling continues while held and stops on declined.
- **app.config.ts**: `{ color: 'secondary', variant: 'solid', class: 'text-default' }` beside the primary entries (hand-off from 22.1-05).

## Verification

| Check | Result |
|-------|--------|
| Full vitest (onboarding) | **1907 passed in 44 files** (baseline 1720 in 42; +2 files: teardown, confirm-payment). After Task 1: 1794 in 43; after Task 2: 1881 in 44; after Task 3: 1906; after the fix: 1907 |
| Task verifies | Task 1: 5 files, 254 passed. Task 2: 8 files, 470 passed. Task 3: use-provisioning-status and tokens, 259 passed |
| `npm run build` (NUXT_LAUNCH_OPEN=true) | passes; postbuild claims check `RESULT: PASS`; no circular-import warning |
| `npm run check:claims` | `RESULT: PASS` after every task |
| `npm run typecheck` | **16** error lines, the same 16 as before this plan (sorted `diff` empty after each task); no line in a file this plan touched |
| Playwright `--project onboarding` (built server, `NUXT_LAUNCH_OPEN=true PORT=3000 node .output/server/index.mjs`) | check run: 93 passed, 17 skipped (4.1 min). **Recorded run** (`LN_RECORD=1`, `--output=/home/dev/executor-runs/23-37/onboarding`): **93 passed, 17 skipped, 0 failed** (5.0 min). Log: `/home/dev/executor-runs/23-37/onboarding.log`. The server was stopped afterwards; port 3000 is free |
| axe (23-29 tag set) | `axe-success-payment.json` 0 violations; `axe-success-held-owner.json` 0; `axe-success-held-other.json` 0; `axe-success-declined.json` 0 |
| Keyboard paths (`focus-*.json`) | held (owner): Skip to main content, the header's five links, **Confirm my payment**, the footer's six links; held (other): the same without the button; declined: the same with **Try again**. DOM order and wrap both true; focus starts on the h1 |
| HTML check | `page.content()` holds no `invoice.stripe.com` for the owner or the other session; `grep -rn 'hostedInvoiceUrl\|invoice.stripe.com' app` prints nothing |
| Acceptance greps | `teardown-instance.yml` in github.ts 2; stopInvoice/stopInvite/stopApp in retry-stop.ts 14; `Coolify app to review` 0; `Your card was declined` in mail-copy.ts 2; `name: 'held'` 1; `name: 'teardowns'` 1; `'/api/confirm-payment'` in launch.ts 1; `ownerSessionHash` in checkout.ts 1; `Your Card Was Declined` and `Confirm Your Payment` in reason-copy.ts 1 each |
| Repo | `git remote get-url --push origin` prints `no_push`; no vercel.json |

The fresh3 run regenerated 71 existing a11y artifacts (timestamps only); those were restored to HEAD and only the new-state files were committed.

## Mutation proofs (each run, then the file restored with `git checkout -- <file>`; tree clean after)

| # | Mutation | Failing tests |
|---|----------|---------------|
| (a) | `stopApp` moved before `stopInvoice` | 7 in teardown.test.ts, including "order: the void first, … the dispatch after the mail, last" and "the invoice is paid when the void step reads it: nothing else runs …" (also: the void-fails-paid test, cancel-fails, cut short after the mail, dispatch not wired, the build-failure order) |
| (b) | `invite:u` deleted without comparing the session id | "a claim held by another checkout session is left alone, and the invite stays used" |
| (c) | teardown-check says yes before `stopInvoice` is done | "declined, before the void step is done: 409 {teardown: false}" |
| (d) | `canConfirm` true for any session with a hash | "held, another session: canConfirm false" |
| (e) | `hostedInvoiceUrl` put into the held reply | "held, the owner's session: the seven keys plus heldUntil (ISO) and canConfirm true"; "canary: no reply holds the hosted URL or invoice.stripe.com …" |
| (f) | the held step skips the invoice read | "confirmed at the last minute: … the paid path runs (activated), nothing is torn down"; "an invoice read that throws counts in errors …" |

## Behaviour bullets and their tests

- **Task 1:** teardown.test.ts "teardown (tracer)" (every step, the mail, the order, invite before mail, already void, void error re-read, cancel already canceled or incomplete_expired, cancel still incomplete, paid on read, paid during the void, cut short after the mail, torn down twice, two runs at once, not wired ×2, complete and subscriptionId guards, the log lines); "reopenInvite" (own claim, another session, another invite id, missing invite, missing invite still sets the flag); "a build that failed twice …" (six steps then the dispatch, the D-18 line, none, no "to review"); "dispatchTeardownWorkflow" (inputs, error text); "onDeclined … teardownHook" (keepAlive once, fixed line, the wiring, four routes use makeStopDeps); "GET /api/teardown-check" (401 ×4 before any read, 404, 409 before the void, 200 ×3, 409 ×4, the route); "POST /api/teardown-result" (401, 400 ×6, 200 ×4 with the log line, 404, the route); launch-gate.test.ts (the OPEN list and the "Not gated" comment); mail-copy.test.ts (the declined row); cron-sweep.test.ts (the D-18 line).
- **Task 2:** teardown.test.ts "formatHeldUntil" (UTC, Denver MST, New York EST, 12am/12pm, invalid zone, no zone, no Node import); "the Confirm your payment mail" (the mail, UTC fallback ×2, once, not held, Resend failure, logs, onHeld wiring); "the QStash held step …" (CRON_STEPS, before the deadline, retried mail, not held, confirmed at the last minute, time up, the removed mail, the billing lock busy, a read that throws, the bound, logs, teardowns cut short, cleared, busy, the bound); cron-sweep.test.ts (four-step replies, the factory, no Vercel cron); create-checkout.test.ts (ownerSessionHash stored, not stored); provision-status.test.ts (owner, other, no cookie, no stored owner, the canary, declined ×2, other statuses, the route hash); confirm-payment.test.ts (owner 303, 404 ×3, not held ×4, bad URL ×5, bad session ×5, unknown, form and JSON through the route, other and no session, no Redis without a session, gated, no logging); mail-copy.test.ts (the held and removed rows, both buttons); launch-gate.test.ts (GATED list).
- **Task 3:** use-provisioning-status.test.ts "the held and declined words", "useProvisioningStatus - held and declined" (defaults, held, boolean only, declined stops, cleared after held, the payment step), "mounted: the held screen" (owner form, other session, no invoice.stripe.com, focus target and no alert role, neutral look, focus on mount), "mounted: the declined screen", "the /success page: held and declined" (branch order, titles, props, the polite region, no URL in app/); tokens.test.ts "a solid secondary button has readable text"; fresh3 onboarding.spec.ts (payment step, held owner, held other, declined) and the keyboard and screen-reader states in phase23-states.ts.

## Deviations from Plan

### Orchestrator-directed

**1. Q-held-expiry answered: the removed mail is built, the page is not (see Blocker).** A held_expired teardown sends "We've removed your site" once, keyed `removed-mail-{provisionId}`, with its mail-copy row. The status reply gains `heldExpired` so the page can tell the two declined cases apart.

**2. Q-time answered: 12-hour, lowercase am/pm, with the zone.** The plan's "4:15 PM UTC" default was replaced. The page formats in the browser's zone; the mail uses `signup.timeZone` or UTC. Tested for UTC, America/Denver (MST), America/New_York (EST), an invalid zone, and no zone.

**3. Solid secondary button (hand-off from 22.1-05).** Added to `app/app.config.ts` with a token-based contrast test in `tests/unit/tokens.test.ts`: Nuxt UI's white text on `--ui-secondary` is under 4.5:1; `text-default` is at least 4.5:1 on the fill and on its 75% hover over white. Badge, alert and chip: no solid secondary is used anywhere in `app/` (`grep` of `secondary` in `app/` finds only the logo, the animation fills and an outline in the hero demo), so nothing was added for them.

**4. Mail colours from tokens (hand-off from 22.1 Q6): not applied.** `server/utils/mail-colors.generated.ts` does not exist (22.1-14 has not landed), so `MAIL_COLORS` keeps its hex literals and mail-copy.test.ts still checks them against `ln-tokens.css`.

### Auto-fixed Issues

**5. [Rule 3 - Blocking] Existing stop deps gain a mocked teardown dispatch.** `stopApp` throws when `teardown` is not wired (as the plan says), so the stop deps in retry-stop.test.ts (2 plus 1 status read), cron-sweep.test.ts (1 plus 1 status read), capacity.test.ts (1), byo-key.test.ts (3) and billing.test.ts (1) gained `teardown: vi.fn()`. capacity, byo-key and billing tests are outside the plan's file list.

**6. [Rule 3 - Blocking] reopenInvite lives in invites.ts.** Putting it in teardown.ts would make an import cycle (retry-stop -> teardown -> provision-handlers -> retry-stop). teardown.ts re-exports it, so the plan's export list holds. invites.ts also gained `sameSessionHash` (the constant-time compare, used by the status read and the confirm route).

**7. [Rule 2 - Correctness] The paid hand-back joins sweep:billing.** If `onFirstInvoicePaid` is busy (it takes the billing lock) or not wired, 23-32's billing step reads the paid invoice and finishes the hand-over. It also leaves `sweep:held`.

**8. [Rule 1 - Bug] The confirm route built Redis before checking the session.** Found by curl against the built server: a sessionless POST with no Upstash settings answered 500. The route now builds Redis only when the handler needs it, so a sessionless POST is a plain 404. RED `144c26b`, GREEN `a707e13`.

**9. [Rule 2] The status route sets `Cache-Control: no-store`.** The reply now carries a per-browser `canConfirm`.

**10. Keyboard states in the helper, not the spec.** The held (owner), held (other) and declined keyboard paths are `STATES` entries in `tests/a11y/helpers/phase23-states.ts`, which keyboard-phase23.spec.ts and sr-proxy-phase23.spec.ts both loop over (the 23-29 pattern). keyboard-phase23.spec.ts itself is unchanged. The screen-reader proxy therefore also records the three new states (`sr-success-*.yml`).

## Blocker: the "Payment not confirmed" page has no approved h1 or browser title

The UI-SPEC row "Payment not confirmed (page, /success)" gives the sentence and the "Try again" button only. Every other /success screen has an approved "Browser title and h1" row, and the focus rule moves focus to the h1. Per the brief, no copy was invented, so the screen is not built.

- **Today's behaviour:** a held_expired sign-up's reply is `status: declined, heldExpired: true`. The declined screen is skipped (as the orchestrator ruled), so the page falls through to the waiting view ("Setting Up Your Site" with the steps) and polling stops. In practice the page is reachable then only through a live 2-hour invite session, about 23 hours after the sign-up.
- **Needed:** one approved row, "Browser title and h1" for "Payment not confirmed". Candidates for the orchestrator to choose from or replace: "We've Removed Your Site" (the mail's subject in Title Case) or "Payment Not Confirmed".
- **Then:** a `PaymentNotConfirmed.vue` (h1 focused, the sentence in the danger alert, "Try again" to /invite), a `v-else-if="isDeclined && heldExpired"` branch right after the declined one, its title, unit tests, and a fifth axe state `axe-success-not-confirmed.json`.

## Known Stubs

- The "Payment not confirmed" screen (above): `app/pages/success.vue`, the `showDeclined` computed sends `heldExpired` to the waiting view until the h1 row is approved.

## Threat Flags

None beyond the plan's register (T-23-185 to T-23-192). The new surfaces are the ones it lists: the two workflow routes (bearer before any read, a boolean or the result word only), the confirm route (gated, 303 or 404, nothing logged) and the outbound dispatch.

## Hand-offs

**23-21 (runbook and reconciliation):**
- **The four QStash steps and their count lines** (one line per step per run):
  - `cron-sweep: stops due= settled= stopped= cleared= busy= errors=`
  - `cron-sweep: held due= mailed= confirmed= expired= busy= errors=`
  - `cron-sweep: billing due= charged= held= declined= pending= activated= busy= errors=`
  - `cron-sweep: teardowns due= tornDown= busy= cleared= errors=`
- **Reconciliation rows:**
  - a teardown with no `teardownApp` of `deleted` or `gone` an hour after `teardownDispatchedAt`;
  - `teardownApp` `refused` or `failed`: a person decides (D-18);
  - a `held` sign-up past `heldUntil` (the held step should have settled it within 5 minutes);
  - `tornDown` unset with `teardownReason` declined or held_expired (a teardown that keeps failing; `cron-sweep: teardowns … errors=` counts it);
  - a `declined` sign-up whose invite is still `used` (the invite step did not reopen it, for example a claim held by another session).
- **The script** skips `sweep:*` keys and treats `provision:{sid}:billing` and `provision:{sid}:stopping` as string keys.
- **Log lines to know:** `retry-stop: stopped (build_failed); teardown requested for Coolify app <uuid>` and `retry-stop: torn down (declined|held_expired); teardown requested for Coolify app <uuid>`; `teardown-result: <word>`; `retry-stop: the invoice is paid; teardown stopped, handed to billing`.
- **Token scope:** the GitHub token that dispatches provision-instance.yml also dispatches teardown-instance.yml (`actions: write`; no new secret).

**23-22 (dry run):**
- Check that a sign-up's `ownerSessionHash` is written at checkout and that the held screen shows the button in the sign-up browser only.
- Check the time on the held page (browser zone) and in the 3DS mail (the zone kept at checkout).
- Check that Stripe accepts `invoices.voidInvoice` on an open first invoice and `subscriptions.cancel` on an `incomplete` subscription, and that a `void` invoice answers `incomplete_expired` for the subscription afterwards.
- Q-code-on-decline: read the code's `times_redeemed` before and after a declined coded sign-up (23-32's hand-off still stands).

**23-23 (live failure rows):**
- **Declined card `4000 0000 0000 0341`:** the app is gone with result `deleted`; the invoice is void; the subscription is canceled; no charge; the card is detached; the invite is open again and a new sign-in link works; one "Your card was declined" mail; the page shows "Your Card Was Declined".
- **3DS card `4000 0027 6000 3184`:** the held screen with the button in the sign-up browser and without it in a second browser; one "Confirm your payment" mail; confirming from the mail goes live with the welcome mail. A second 3DS sign-up with `heldUntil` forced into the past is torn down by the next QStash run, with one "We've removed your site" mail.
- **A twice-failed build:** its app is deleted by the workflow (`teardownApp: deleted`), the stopped mail goes out once, and the stopped screen is unchanged.
- Give each automated delete an OPS-DIAGNOSIS ledger row (23-36's hand-off).

**Orchestrator:**
- The missing "Payment not confirmed" h1 and browser title (Blocker above).
- Q-held-expiry and Q-time are built as answered.

## Self-Check: PASSED

- Files exist: teardown.ts, teardown-check.get.ts, teardown-result.post.ts, confirm-payment.post.ts, billing-time.ts, PaymentHeld.vue, PaymentDeclined.vue, teardown.test.ts, confirm-payment.test.ts in the onboarding repo; the four axe JSON files in fresh3.
- Onboarding commits `712b7a8`, `7385c68`, `0d13dd6`, `3643926`, `b7e2f2a`, `1a94cbc`, `144c26b`, `a707e13` are ancestors of `lane/phase-23` HEAD, and the onboarding tree is clean. fresh3 `8aabb93` is an ancestor of `main` HEAD.
- Nothing was pushed and no remote was touched. teardown-instance.yml was never dispatched. STATE.md, ROADMAP.md and REQUIREMENTS.md are untouched and no `state.*` verb was run. No `23-MODEL-GATE*`, `.ddev/` or `23-ORCH-*` file was touched, and DDEV was not used.

## Follow-up, 2026-11-08: the "Payment not confirmed" screen (blocker resolved)

The orchestrator answered the blocker: the browser title and h1 are "We've Removed Your Site" (rule C, matching the mail subject). The UI-SPEC row landed in `fa76ccce`. The screen is now built, test-first.

**What was built (onboarding, `lane/phase-23`):**
- `SUCCESS_COPY.notConfirmed`: title "We've Removed Your Site", alert "We didn't get your payment confirmation in time, so we've removed your site. You weren't charged.", button "Try again".
- `app/components/PaymentNotConfirmed.vue`: the h1 is focused on mount; the approved sentence sits in the danger alert, with no alert role (F8); one primary "Try again" goes to `/invite`.
- `app/pages/success.vue`: a `v-else-if="isDeclined && heldExpired"` branch right after the declined one and before held. Its browser title is "We've Removed Your Site - LocalNodes". The fall-through to the waiting view is gone, and the Known Stub above is resolved.

**Commits:**

| Repo | Commit | Kind |
|------|--------|------|
| onboarding | `35c5788` | test (RED): the words, the mounted screen, its focus target, the branch and the title |
| onboarding | `4b8cc45` | feat (GREEN): PaymentNotConfirmed, the branch, the title |
| fresh3 | `0abbe82c` | test: the axe state, the keyboard state and the screen-reader state |

**Verification:**

| Check | Result |
|-------|--------|
| Full vitest | **1912 passed in 44 files** (was 1907) |
| `npm run build` (NUXT_LAUNCH_OPEN=true) | passes; the postbuild claims check prints `RESULT: PASS` |
| `npm run check:claims` | `RESULT: PASS` |
| `npm run typecheck` | 16 lines, the same as the baseline (the sorted diff is empty) |
| Playwright `--project onboarding`, recorded (`LN_RECORD=1`, `--output=/home/dev/executor-runs/23-37/onboarding-followup`) | **96 passed, 17 skipped, 0 failed** (5.0 min); log at `/home/dev/executor-runs/23-37/onboarding-followup.log`. The server was stopped afterwards and port 3000 is free |
| `axe-success-not-confirmed.json` | 0 violations (21 passes) |
| Keyboard path (`focus-success-not-confirmed.json`) | Skip to main content, the five header links, **Try again**, the six footer links. The tab order matches the DOM, and both Tab and Shift+Tab wrap. Focus starts on the h1 |
| Screen reader | `sr-success-not-confirmed.yml` and `sr-success-not-confirmed-announcements.json` were recorded |

The run regenerated the older a11y files (timestamps only). They were restored to HEAD, and only the four new files were committed.
