---
phase: 23-self-serve-onboarding
plan: 14
subsystem: onboarding-retry-stop
tags: [nuxt, stripe, redis, resend, provisioning, retry, idempotency, tdd]
status: complete

requires:
  - phase: 23-01
    provides: the failure and retry copy, reason-code sentences
  - phase: 23-11
    provides: provision contract v1, per-provision callback token, provision:by-id map, attempt ordering, the six-key status reply
  - phase: 23-31
    provides: setup-mode checkout, setupIntentId and stripeCustomerId on signup:{provisionId}, promoId on the signup record, the hold re-armed for the build
provides:
  - server/utils/retry-stop.ts with recordFailure, retryProvisioning, stopProvision, recordDispatchFailure, settleProvisional, handleRetryRequest
  - POST /api/retry-provisioning (gated, same Stripe session, no checkout)
  - callback schema field source (workflow by default, or site); the failed branch goes through recordFailure
  - a site's own failed is provisional for 10 minutes; settled on the next status read or callback, and a settled second failure starts the stop
  - dispatch failures (first run or retry) counted as a failed attempt with reason unknown, lock freed, logged with the session id only
  - mail-copy REPLY_TO, STOPPED_SENTENCE, STOPPED_MAIL
  - status reply key stopped (was the old refund flag); ProvisioningState gains stopped, countedAttempt, provisionalUntil, subscriptionId
affects: [23-32, 23-17, 23-19, 23-20, 23-22, 23-23]

actuals:
  tokens: 13000
  tasks: 2
  commits: 6
plan_head_before: 59412d53f6841600fba28ddfd8fa8b9b0ee0dbe0
plan_head_after: 242edd326fc6a37f937a0b5c348e5f9958b899f5

tech-stack:
  added: []
  patterns:
    - "A failure counts once per attempt: SET NX provision:{sid}:failed:{attempt} before HINCRBY failedAttempts, so replays and concurrent deliveries count once"
    - "A stop is a list of steps, each with its own done flag on the state hash (stopHold, stopLock, stopCard, stopMail); stopped is set only after all four, so a stop cut short finishes on the next trigger without repeating a step"
    - "Background work after the reply goes through keepAlive (event.waitUntil and @vercel/functions waitUntil); without keepAlive (tests) it is awaited"
    - "Stripe is injected as a getter (stripe: () => useStripe()), so a callback that never stops never needs a Stripe key"

key-files:
  created:
    - ../localnodes-onboarding/server/utils/retry-stop.ts
    - ../localnodes-onboarding/server/api/retry-provisioning.post.ts
    - ../localnodes-onboarding/tests/unit/retry-stop.test.ts
  modified:
    - ../localnodes-onboarding/server/utils/provision-handlers.ts
    - ../localnodes-onboarding/server/api/provision-callback.post.ts
    - ../localnodes-onboarding/server/api/provision-status.get.ts
    - ../localnodes-onboarding/server/utils/provisioning.ts
    - ../localnodes-onboarding/server/utils/mail-copy.ts
    - ../localnodes-onboarding/shared/provisioning.ts
    - ../localnodes-onboarding/tests/unit/provision-status.test.ts

key-decisions:
  - "Failures count once per attempt through a SET NX key per attempt, not by reading the hash, so two deliveries of the same failed at once still count once"
  - "A status read settles an expired provisional site failure (count, free the lock, offer the retry), and at the second failure it starts the stop in the background. A site can fail after the workflow has finished (organizer_failed, platform_enable_failed), so no other callback comes and the read is the only trigger. The status route wires Stripe lazily and Resend for this"
  - "Once an attempt's failure is counted, later callbacks for that attempt are ignored (final means final); during a provisional window only a complete is applied"
  - "triggerProvisioning no longer rethrows a dispatch error, and it never dispatches a session that already has state: a Stripe redelivery would otherwise reset attempt and failedAttempts and start a hidden extra run"
  - "The stop's NX marker provision:{sid}:stop is a start record (value: the start time); the done flags decide what runs, as the plan says, so a stop cut short by a killed function still finishes on the next trigger"
  - "A retry asked for after two failures, before the stop has finished, starts the stop again; a replayed failed for the last attempt does too"
  - "The retry route reads the gate middleware's event.context.invited instead of looking the cookie up again (the lookup adds two typecheck lines, the same pre-existing InviteRedis mismatch as check-code.post.ts)"

requirements-completed: [ONB-02]

duration: 32min
completed: 2026-11-08
---

# Phase 23 Plan 14: Retry and Stop Summary

**A failed build frees the lock and offers one free retry on the same Stripe session. A second failure stops the sign-up exactly once. The stop releases the code hold and the lock, detaches the saved card (SetupIntent's payment method), marks the record stopped and sends one Resend mail ("We couldn't set up your site. You weren't charged, and we've removed your saved card.", reply-to hello@localnodes.xyz, Idempotency-Key stop-mail-{provisionId}). Nothing is refunded, cancelled or charged.**

## Performance

- **Duration:** about 32 min
- **Completed:** 2026-11-08
- **Tasks:** 2 (Task 1 tracer, Task 2 auto), both test-first
- **Files:** 10 in the onboarding repo (3 created, 7 modified)

## Accomplishments

- `server/utils/retry-stop.ts`:
  - `recordFailure` handles a failed callback. A workflow failure counts once per attempt, sets failed with its reason, frees `provision:{sid}:lock` and sets `canRetry` below two failures. At two it starts `stopProvision` through `keepAlive`. A site's own failed sets `provisionalUntil` 10 minutes ahead and does not count yet.
  - `retryProvisioning` runs only when the status is failed with `canRetry`, fewer than two failures are counted and the sign-up wasn't stopped. It takes the lock with SET NX EX 3600, then `HINCRBY attempt`, status triggered, and dispatches with the same provision id. It never creates a checkout.
  - `stopProvision` returns at once when the state has a `subscriptionId`. Otherwise it reads `signup:{provisionId}` and runs four steps, each with a done flag: release the hold, delete the lock, detach the card (an already-detached or unknown card counts as done), send the mail. Then it sets `stopped true, canRetry false` and logs the Coolify app uuid for Tom (D-18). It never deletes an app.
  - `recordDispatchFailure` frees the lock and counts the attempt with reason unknown. A retry's dispatch failure is therefore the second failure, and it stops the sign-up.
  - `settleProvisional` makes an expired site failure final. At the second failure it starts the stop when Stripe and the mailer are wired; the status and callback routes wire both.
  - `handleRetryRequest` refuses with 404 while closed and not invited, and with 400 on a bad body.
- `POST /api/retry-provisioning` is a thin route. It is already on `GATED_API`.
- The callback schema gains `source` (`workflow` by default). The failed branch delegates to `recordFailure`. A stopped sign-up, and any later callback for an attempt whose failure was counted, changes nothing. During a provisional window only a `complete` is applied, and it clears the window and the reason.
- The status reply's six keys are `status, siteUrl, reason, canRetry, stopped, startedAt`. `stopped` is true only when the hash says `'true'`, and a stored old refund field is never returned. An expired provisional failure is settled on read; `GET /api/provision-status` now wires the stop (Stripe getter, Resend, both waitUntil calls).
- `triggerProvisioning`: a dispatch that throws now logs `console.error('dispatch failed', { sessionId })` and records the failure (lock freed, failed, reason unknown, `failedAttempts 1`, `canRetry true`). It does not rethrow. A session that already has state is never dispatched again.

## Task Commits

Onboarding repo, branch `lane/phase-23` (not pushed):

1. **Task 1 RED:** `e68214a` test(23-14): a failed build frees the lock, the retry reuses the session, and a second failure stops once with the card detached and one mail
2. **Task 1 GREEN:** `c04aafe` feat(23-14): a failed build offers one free retry on the same session, and a second failure stops once with nothing charged and the card removed
3. **Task 2 RED:** `cd71958` test(23-14): replays and races count once, a third try is refused, a cut-short stop resumes, site failures wait 10 minutes, dispatch failures count, and the status key is stopped
4. **Task 2 GREEN:** `6dded76` feat(23-14): replays and races stop at one count and one dispatch, dispatch failures count, site failures wait 10 minutes, and the status reply says stopped
5. **Task 2 RED (review fix):** `78557f2` test(23-14): a site-only second failure stops the sign-up on the first status read after its window, and a read without the stop wiring calls nothing
6. **Task 2 GREEN (review fix):** `242edd3` feat(23-14): a site-only second failure stops the sign-up when its window passes, from the status read

The tracer gate passed after Task 1: `npx vitest run tests/unit/retry-stop.test.ts tests/unit/provision-callback-auth.test.ts` gave 2 files and 32 tests passed.

## Behaviour to test map

| Behaviour (plan) | Test (tests/unit/retry-stop.test.ts unless named) |
|---|---|
| T1: failed attempt 1 sets failedAttempts 1, failed, canRetry, deletes the lock | "a failed workflow callback for attempt 1 counts one failure…" |
| T1: retry sets attempt 2 and triggered, dispatches attempt 2 with the same id, no checkout | "retryProvisioning re-dispatches attempt 2…" |
| T1: failed attempt 2 stops once (hold, lock, retrieve then detach, stopped, one mail) | "a failed callback for attempt 2 stops once…", "the stopped mail copy is word for word…" |
| T1: no refund, invoice, invoice-payment, subscription or checkout call | "no refund, invoice, invoice-payment, subscription, checkout or payment-intent method…" |
| T2: same failed twice counts once | "the same failed callback delivered twice counts once", "…twice at once counts once" |
| T2: two retries in one tick dispatch once | "two retryProvisioning calls in the same tick dispatch once" |
| T2: third try is 409 with the stopped sentence | "a third try after two failures is refused…" |
| T2: interrupted stop resumes; second run calls nothing | "a stop cut short after the detach…", "a replayed failed callback for attempt 2 finishes a stop…", "a second full stop run makes no Stripe or Resend call" |
| T2: subscriptionId is never stopped | "a provision with a subscriptionId is never stopped…" |
| T2: site failed then complete within 10 minutes ends complete | "a site failed followed within 10 minutes by complete…", plus "…becomes final on the first status read after 10 minutes", "…then the workflow failed for the same attempt counts once" |
| Must-have: a second failure stops, even when only the site reports it | "a site-only failure on attempt 2 stops the sign-up on the first status read after the window…", "a status read without the stop wiring counts the second failure but calls no Stripe or Resend" |
| T2: dispatch throws (first run and retry) | "a dispatch that throws on the first run…", "a Stripe redelivery after a failed dispatch does not dispatch again…", "a retry whose dispatch throws counts the second failure and stops" |
| T2: six status keys, stored old refund field never returned | provision-status.test.ts: "returns exactly status, siteUrl, reason, canRetry, stopped and startedAt", "never returns a stored refunded field…", "reports stopped true only when the hash says true" |
| T2: logs carry no email | "logs carry type names and codes only, never the email" |
| Extra: detach error handling, gated route | "a card that is already detached counts as done", "a card Stripe no longer knows…", "any other Stripe error leaves the card step undone…", "the retry route is gated…" |

## Verification

- Full suite: **1047 passed in 32 files** (baseline 1018 in 31). 24 new tests in `retry-stop.test.ts`, 2 new and 3 reworded in `provision-status.test.ts`.
- `npm run build`: complete. The postbuild claims check printed `RESULT: PASS`. `npm run check:claims` (the copy check covers `server/utils/mail-copy.ts` as a mailSources file) printed `RESULT: PASS`.
- `npm run typecheck`: **51** `error TS` lines, the same as the baseline (none new; the new files import no `node:*` module).
- Acceptance greps:
  - `paymentMethods.detach` appears 1 time in retry-stop.ts.
  - The money calls (checkout create, refunds, subscription cancel) appear 0 times in retry-stop.ts, comments included.
  - `refunded` appears 0 times in provision-handlers.ts and shared/provisioning.ts, comments included.

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 1 - Bug] A Stripe redelivery after a failed dispatch would have reset the counts**
- **Found during:** Task 2.
- **Issue:** with the lock freed on a dispatch failure, a rethrown error (500) makes Stripe redeliver. The re-entrant invite claim lets it through. `triggerProvisioning` would then take the lock again, overwrite `attempt 1, failedAttempts 0` and dispatch a hidden extra run.
- **Fix:** the dispatch error is recorded and not rethrown, so the webhook answers 200. `triggerProvisioning` also returns `alreadyProcessing` without dispatching when the session already has state, and frees the lock it just took. Only the retry route re-dispatches.
- **Files:** server/utils/provisioning.ts. **Commit:** 6dded76.

**2. [Rule 2 - Correctness] Later callbacks for a counted or stopped attempt are ignored**
- **Found during:** Task 1 and Task 2.
- **Issue:** the plan calls the workflow's failed "final". Before this change the old handler would let a later `installing` or `complete` for the same attempt overwrite it, and a stopped sign-up could flip to `complete`.
- **Fix:** a callback for an attempt whose failure was counted, or for a stopped sign-up, returns `{updated: false}`. During a provisional window only a `complete` is applied.
- **Commit:** c04aafe, 6dded76.

**3. [Rule 2 - Correctness] A status read settles a site failure and, at the second failure, starts the stop**
- **Found during:** final review.
- **Issue:** the plan's "the window passing on the next status read makes it final" needed the status read to write. The first version settled the count but left the stop to the workflow's own failed. That never comes when the site fails after the workflow has finished: the health wait passes at `/user/login` 200, and then the entrypoint fails (`organizer_failed`, `platform_enable_failed`). On attempt 2 the sign-up would never stop: the card stays attached, the hold stays held and no mail goes out.
- **Fix:** `handleProvisionStatus` takes an optional third argument with the clock and the stop wiring, and calls `settleProvisional`. At the second failure, `settleProvisional` starts the stop when Stripe and the mailer are wired. `server/api/provision-status.get.ts` (not in the plan's file list) now wires `() => useStripe()`, Resend and both waitUntil calls.
- **Files:** server/utils/retry-stop.ts, server/utils/provision-handlers.ts, server/api/provision-status.get.ts. **Commits:** 6dded76, 78557f2, 242edd3.

**4. [Typecheck ceiling] The retry route uses `event.context.invited`**
- Calling `getInvitedSession(useRedis(), …)` in the route added two typecheck lines, the same pre-existing InviteRedis mismatch that check-code.post.ts has.
- The gate middleware already looks up the cookie and sets `event.context.invited` whenever it would refuse.
- **Commit:** c04aafe.

**5. [Test wording] The Task 1 RED test asserted `stopped` in the status reply**
- The status-key rename belongs to Task 2, so the Task 1 GREEN commit moved those two assertions to the hash.
- Task 2 then asserts `stopped` in the status reply.
- **Commit:** c04aafe.

**6. [Scope note] The stopped mail is plain text, the same as the invite mail**
- The HTML mail look from 22.1-07 is applied when 23-19 reconciles the mail copy with the template.
- The subject, body sentence, footer, no button, no unsubscribe link and reply-to already match 23-UI-SPEC section 12, row "Stopped (T-3)".

---

**Total deviations:** 3 auto-fixed (Rule 1, Rule 2, Rule 2), 3 notes. No scope creep beyond the dispatch-failure ruling.

## Issues Encountered

None blocking. The `RETRY_NOT_STARTED` reply ("We couldn't start the retry. Try again in a moment.", 503) exists for a retry dispatch failure that leaves a try. Today it cannot be reached, because a retry is always the last try: its dispatch failure is the second failure, which answers 409 with the stopped sentence.

## What the next plans need from this

- **23-32 (the re-planned B-1 declined-charge path, which edits the same callback):**
  - `handleProvisionCallback(authHeader, body, config, redis, deps?)` now takes a fifth argument: `{ stripe: () => StopStripe, mail: { apiKey, from, fetch }, keepAlive, now, log }`. The callback route wires Stripe lazily (`() => useStripe()`) and Resend through `$fetch`.
  - The failed branch returns early through `recordFailure`. The complete branch is the place to hook the charge at ready. Charge only when that branch applies the update (`{updated: true}`). It returns `{updated: false}` in three cases: a stopped sign-up, an attempt whose failure was already counted, or a non-complete callback during a provisional window. In those cases a complete is not applied and must not charge.
  - `stopProvision` returns at once when `provision:{sid}` has a `subscriptionId`. 23-32 must write `subscriptionId` to the provision state hash, not only to `signup:{provisionId}`, or a build failure after the charge could still detach the card.
  - If 23-32's declined path wants to reuse `stopProvision`, note that the subscription exists by then. Either write `subscriptionId` only once the first charge succeeds, or give `stopProvision` an option for the declined teardown. The declined path also needs its own mail and copy. `STOPPED_MAIL` is the build-failure wording.
  - The hold release on a final stop lives in `stopProvision` (step `stopHold`, `releaseHold(promoId, inviteId)` from the signup record). 23-32 owns the release once the subscription exists.
  - Every stop step has a done flag on `provision:{sid}` (`stopHold`, `stopLock`, `stopCard`, `stopMail`). The hash also now holds `countedAttempt`, `provisionalUntil` and `stopped`. Don't reuse these names.
- **23-17 (capacity):** add the capacity release as a fifth step in `stopProvision`, with its own done flag (for example `stopCapacity`), before `stopped` is set.
- **23-19 / 23-20 (success page):**
  - `POST /api/retry-provisioning` takes the body `{ session_id }`. It answers:
    - 200 `{ ok: true }`;
    - 409 `{ message: 'Setup is already running.' }`;
    - 409 `{ message: STOPPED_SENTENCE }`;
    - 404 (closed and not invited, or no such session);
    - 400 (bad body).
  - While a stop is running, or after it was cut short, the status reads `failed, canRetry false, stopped false`. Show the failure without a retry button. `stopped` comes once all steps are done.
  - The success page drives the 10-minute settle by polling. A settled second failure starts the stop in the background, so `stopped` turns true on a later poll.
- **23-22 / 23-23 (dry run, live proof):**
  - Confirm the Stripe error that detaching an already-detached test card gives. The code accepts `resource_missing`, `payment_method_not_attached` and a message that matches "not attached" or "No such PaymentMethod".
  - Confirm that Resend accepts `reply_to` on POST /emails.
  - The stopped mail goes to the organizer's real test inbox.

## Self-Check: PASSED

- FOUND: ../localnodes-onboarding/server/utils/retry-stop.ts
- FOUND: ../localnodes-onboarding/server/api/retry-provisioning.post.ts
- FOUND: ../localnodes-onboarding/tests/unit/retry-stop.test.ts
- FOUND commits on lane/phase-23: e68214a, c04aafe, cd71958, 6dded76, 78557f2, 242edd3 (git rev-list --count 59412d5..HEAD = 6)
