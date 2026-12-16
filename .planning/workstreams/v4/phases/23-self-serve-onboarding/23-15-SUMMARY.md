---
phase: 23-self-serve-onboarding
plan: 15
subsystem: onboarding-promo-codes
tags: [nuxt, stripe, promotion-codes, redis, lua, webhook, checkout, tdd]

requires:
  - phase: 23-07
    provides: handleCreateCheckout, claimInvitedCheckout, the closed-flag webhook, invite:u:{inviteId} one-site claim
  - phase: 23-11
    provides: provisioning on the opaque provision id (the webhook's onCheckoutCompleted path)
  - phase: 23-24
    provides: add-pilot, which puts promoCodeId and promoCode on the invite and tags the Stripe code with the invite id
provides:
  - server/utils/promo.ts with checkCode, holdCode, releaseHold, promoMatchesSession, releaseSessionHold, HOLD_SCRIPT and its JavaScript twin
  - POST /api/check-code (server/api/check-code.post.ts, logic in server/utils/check-code.ts)
  - create-checkout accepts an optional code, re-checks it, and applies it (discounts, payment_method_collection, promo_id, a 30-minute session life)
  - webhook branches (promo match before the invite claim, hold release on expired and on completed)
affects: [23-16, 23-21, 23-22, 23-23]

actuals:
  tokens: 17052
  tasks: 2
  commits: 6
plan_head_before: 8434a63fde22a1c9484a65b1444c022a71b4f43b
plan_head_after: 9c0abcb8d451059ed0aa440bd2534c64deb212ae

tech-stack:
  added: []
  patterns:
    - "A code hold is one Redis script (drop expired, count the others, add or refresh) so two checkouts cannot both take the last use; FakeRedis runs a JavaScript twin registered against the real script text"
    - "The holder is the invite id, stable across check-code and create-checkout and recoverable from Stripe metadata on expired and completed"
    - "Every code refusal is one message; an outage is a 503 that never says the code is used"
    - "Server utils use array methods, not for-of: Nitro's prerender transform fails on a for-of in a server util"

key-files:
  created:
    - server/utils/promo.ts
    - server/utils/check-code.ts
    - server/api/check-code.post.ts
    - tests/unit/promo.test.ts
  modified:
    - server/utils/checkout.ts
    - server/utils/stripe-webhook.ts
    - server/api/stripe-webhook.post.ts
    - server/api/create-checkout.post.ts

key-decisions:
  - "Hold member is the invite id, not the provision id (the provision id does not exist when check-code runs)"
  - "A completed session releases its hold after provisioning"
  - "A coded checkout sets expires_at to 1830 s so the 1860 s hold outlives the Stripe session"
  - "One refusal message for every failure, following the plan and T-23-48, not the three messages in 23-UI-SPEC"

requirements-completed: [ONB-04]

coverage:
  - id: D1
    description: "A pilot code works once: check, hold, checkout with the discount, completed event with that promo, provisioning; the same code from a second invited person is refused before checkout and before any build"
    requirement: ONB-04
    verification:
      - kind: unit
        ref: "tests/unit/promo.test.ts#the tracer: code check, hold, checkout with the discount, completed event, provisioning; the same code again is refused"
        status: pass
    human_judgment: false
  - id: D2
    description: "Used, expired, inactive, unknown, over-redeemed, held-by-another and bound-to-another-invite codes are refused with the one message; Stripe's session create and the dispatch are never called and nothing is stored"
    requirement: ONB-04
    verification:
      - kind: unit
        ref: "tests/unit/promo.test.ts#a refused code never reaches Stripe checkout or provisioning"
        status: pass
      - kind: unit
        ref: "tests/unit/promo.test.ts#checkCode"
        status: pass
    human_judgment: false
  - id: D3
    description: "Holds count against max_redemptions atomically; one use left and two holders at once means exactly one wins; a hold older than 1860 s stops counting"
    requirement: ONB-04
    verification:
      - kind: unit
        ref: "tests/unit/promo.test.ts#checkCode > two different holders at once for a code with one use left: exactly one wins"
        status: pass
      - kind: unit
        ref: "tests/unit/promo.test.ts#holds do not leak > a hold older than 1860 seconds no longer counts, and one younger still does"
        status: pass
    human_judgment: true
    rationale: "The unit tests run a JavaScript twin of the Lua hold script. The Lua itself is not executed anywhere in this plan (no Lua engine, no Redis server here); it runs for the first time in the 23-22 test-mode dry run."
  - id: D4
    description: "The webhook provisions a discounted session only when the session's discounts carry the recorded promo_id, before the invite is claimed, and never branches on payment_status (no_payment_required provisions)"
    requirement: ONB-04
    verification:
      - kind: unit
        ref: "tests/unit/promo.test.ts#stripe webhook with a promo"
        status: pass
    human_judgment: true
    rationale: "Whether a real checkout.session.completed payload carries session.discounts (or total_details.breakdown.discounts) is unconfirmed (research A6, Stripe docs not checked live). The code fails closed when neither is present, so 23-22 must confirm it with a real test-mode event."
  - id: D5
    description: "checkout.session.expired releases the hold open or closed; a completed session releases it too; a failed release still answers 200; a wave code serves every invite in its wave up to its limit"
    requirement: ONB-04
    verification:
      - kind: unit
        ref: "tests/unit/promo.test.ts#holds do not leak"
        status: pass
      - kind: unit
        ref: "tests/unit/promo.test.ts#wave codes (D-09)"
        status: pass
    human_judgment: false

duration: ~60min
completed: 2026-11-08
status: complete
---

# Phase 23 Plan 15: Single-use pilot codes and wave codes Summary

**A pilot's single-use Stripe promotion code is checked, held in Redis through one atomic script, applied at checkout, and re-verified by the webhook; a used or exhausted code is refused before checkout and before any site is built.**

## Performance

- **Duration:** about 60 minutes (start time was not recorded; estimate from the session)
- **Completed:** 2026-11-08
- **Tasks:** 2 (Task 1 tracer, Task 2 auto)
- **Files modified:** 8 in the onboarding checkout (4 new, 4 changed), 6 commits, +1167/-8 lines

## Precondition (Task 1)

Checked before any work, read-only:

- onboarding checkout `/home/dev/Code/localnodes/localnodes-onboarding` on `lane/phase-23` (ruling P-2): yes.
- `git merge-base --is-ancestor be22ff3 HEAD`: exit 0.
- 23-11 present on the lane: `git log --oneline | grep -c 'feat(23-11)'` printed 2.
- Working tree clean before the first edit.

## Accomplishments

- `server/utils/promo.ts`: `checkCode` asks Stripe for the active code (`promotionCodes.list({ code, active: true, limit: 1 })`) and refuses an unknown, inactive, expired or used-up code (`times_redeemed >= max_redemptions`, including an over-redeemed one), a code bound to another invite (the invite's `promoCodeId`, or the invite id Stripe has on the code from add-pilot), and a code another open checkout holds. Holds live in `promo:holds:{promoId}` (member = holder, score = expiry) and are counted and added by one Redis script, so two checkouts racing for the last use cannot both win.
- `POST /api/check-code` (thin route, logic in `server/utils/check-code.ts`): answers only for a live invited session (404 otherwise); `{ ok: true }` for a good code, 409 with the one message for every refusal, 400 for a bad body, 503 for a Stripe or Redis failure (never "this code is used"). Already on 23-02's gated list.
- `create-checkout`: an optional `code` (invited checkout only; ignored in the public flow) is re-checked and held for the invite, before anything is written or Stripe is called. On success the session gets `discounts: [{ promotion_code }]`, `payment_method_collection` from `pilotPaymentMethodCollection` (default `if_required`, `always` allowed, anything else falls back), `metadata.promo_id`, and `expires_at` 1830 s ahead. It never sets the separate promotion-code field (grep count 0). A Stripe failure or a missing URL releases the hold.
- Webhook: a completed session with `metadata.promo_id` provisions only if `promoMatchesSession` (reads `session.discounts`, string or expanded object, then `total_details.breakdown.discounts`). The match runs before `claimInvitedCheckout`, so a mismatch does not use up the invite. `checkout.session.expired` releases the hold open or closed. Nothing reads `payment_status`: a `no_payment_required` session provisions.
- Wave codes: a code with `max_redemptions` 5 and 3 redeemed takes one more checkout with one live hold, and refuses the next; a code with no limit takes any number. Five invites in one wave each check out and complete in turn, and the sixth is refused by Stripe's counter.

## Task Commits

All on `lane/phase-23` in `/home/dev/Code/localnodes/localnodes-onboarding`, explicit paths only, nothing pushed:

1. **Task 1 RED, tests** - `857c817` (test) and `15a6ab8` (test, check-code route tests)
2. **Task 1 GREEN** - `7f3ac60` (feat: promo util, check-code route, checkout and webhook wiring)
3. **Task 2 RED** - `8f494ff` (test: wave codes, completed and expired release, never-dispatched proof; three of these failed first)
4. **Task 2 GREEN** - `ba9451a` (feat: completed session releases its hold)
5. **Build fix** - `9c0abcb` (fix: promo util builds under Nitro)

**Plan metadata:** the commit that adds this file in fresh3-p23 (docs).

## Verification

- `npx vitest run tests/unit/promo.test.ts tests/unit/checkout.test.ts tests/unit/stripe-webhook-invited.test.ts`: 3 files, 97 tests passed.
- `npm test`: 25 files, 734 tests passed.
- `npm run build`: complete, and the landing-claims postbuild check ran clean.
- `grep -c allow_promotion_codes server/utils/checkout.ts`: 0.
- Task 1 tracer re-run after its commit (the three-file command): passed, so expansion to Task 2 went ahead.

Test-first: both test files-of-work were committed and seen failing first. Task 1 failed on the missing module (and the check-code tests on the missing `check-code` module). Task 2's three release-on-completion tests failed (`invite 3: expected 409 to be 200`, and two holds still present). Most other Task 2 cases (wave arithmetic, no-limit, expiry, never-dispatched) passed immediately because Task 1's util already implements them; they are covered by the mutation checks below instead.

## Mutation checks (each reverted afterwards; each turned at least one test red)

| Mutation | Result |
|---|---|
| hold compare `>=` to `>` (in the twin) | 4 red (second holder, race, held-by-another x2) |
| drop the `times_redeemed` guard | first survived (the script also refuses at 0 left); a negative left would read as "no limit". Added an over-redeemed case and a "refused before any hold is tried" check; now red |
| drop invite binding (`promoCodeId`) | 3 red |
| drop the Stripe-side invite tag check | 1 red |
| drop the expiry check | 2 red |
| drop the defensive `active === false` check | 1 red |
| hold TTL 1860 to 1000 | 3 red |
| left ignores `times_redeemed` | 6 red |
| hold never capped (always -1) | many red, including the race and wave cases |
| non-atomic hold (separate `zcard` then `zadd`) | race test red (together with others, because the mutant bypasses the twin's state) |
| webhook: drop the promo match, closed | 2 red, including "mismatch leaves the invite unclaimed" |
| webhook: drop the promo match, open | 1 red |
| webhook: expired does not release | 1 red |
| webhook: no release on completion (open, closed) | 1 and 2 red |
| checkout: no `discounts` / no `expires_at` / no release on Stripe throw | 2, 1, 1 red |

One slip worth recording: my mutation script restores a file with `git checkout -- <file>`, which discarded an uncommitted edit to `stripe-webhook.ts` (the completion release). I noticed from the diff size, re-applied it, and committed it before running the remaining webhook mutations.

## Decisions Made

- **Holder is the invite id, not the provision id (departure from the plan's wording).** The provision id is minted inside create-checkout, so it does not exist when the form calls check-code. Holding under one id there and re-checking under a fresh one would count the person's own earlier hold against them, and a one-use code would refuse its own owner. The invite id is unique per person, already in the Stripe metadata (`invite_id`), and so recoverable on `expired` and `completed`. The parameter is named `holder`. A repeat check by the same holder refreshes the hold and is not counted against itself.
- **Completed sessions release their hold (addition).** The plan releases only on `expired`. Without this, Stripe's `times_redeemed` has counted a redemption and the stale hold counts the same use again for up to 31 minutes, so a wave code of 5 would refuse its fifth member when invites sign up close together, which breaks the plan's own truth ("works for every invite in its wave up to its own max_redemptions"). One-site-per-invite is still enforced by the 23-07 claim, and the pilot code is bound to its invite and capped by Stripe at 1.
- **A coded checkout sets `expires_at` (now + 1830 s).** The plan's task action does not list it, but research Q2 and truth 2 ("held for the checkout's 30-minute life") need it: Stripe's default session life is 24 hours, and the hold is 1860 s. Stripe's minimum is 30 minutes, so exactly 1800 could land under it by the time the request arrives; 1830 stays above the minimum and under the hold.
- **Public flow ignores a code.** Pilot and wave codes are for invited sign-ups (the invite carries the code and the binding). The open public flow is unchanged, and a test pins that.
- **Extra file `server/utils/check-code.ts`.** The plan lists the route but wants it thin; the route logic needs its own testable module and cannot live in `promo.ts` without an import cycle with `checkout.ts` (it reuses the invite-used message).

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 1 - Bug] Negative "uses left" read as "no limit" in the hold script**
- **Found during:** mutation check of the `times_redeemed` guard
- **Issue:** the script uses -1 for "no limit", so a code with `times_redeemed` above `max_redemptions` would have been held. Only the explicit guard in `checkCode` prevented it, and no test pinned that.
- **Fix:** kept the guard and added the over-redeemed test case, plus an assertion that the four refusal kinds never reach `eval`.
- **Files modified:** tests/unit/promo.test.ts
- **Committed in:** `8f494ff`

**2. [Rule 3 - Blocking] Build failed: "Expected as but found }" at promo.ts:1:13**
- **Found during:** Task 2 verification (`npm run build`)
- **Issue:** Nitro's prerender transform fails on `for...of` loops in a server util (the same failure 23-07 hit in `shared/signup.ts`). Vitest does not run that transform, so the unit tests passed.
- **Fix:** replaced the two `for...of` loops with array methods, with a comment pointing at the reason.
- **Files modified:** server/utils/promo.ts
- **Verification:** `npm run build` completes; `npm test` still 734 passed.
- **Committed in:** `9c0abcb`

**3. [Rule 2 - Missing critical] Release the hold when create-checkout's Stripe call fails or returns no URL**
- **Found during:** Task 1 (threat T-23-49, hold exhaustion)
- **Issue:** no session means no `expired` event ever arrives, so the hold would sit for 31 minutes and block a legitimate retry of a single-use code.
- **Fix:** release in both failure paths, and test both.
- **Files modified:** server/utils/checkout.ts, tests/unit/promo.test.ts
- **Committed in:** `7f3ac60`

---

**Total deviations:** 3 auto-fixed (1 bug, 1 blocking, 1 missing critical), plus the decisions above (invite-id holder, release on completion, `expires_at`, extra file).
**Impact on plan:** no scope creep beyond the decisions listed; all are needed for the plan's own truths.

## Issues Encountered

- **The Lua script is not executed anywhere in this plan.** There is no Lua engine in node_modules and no Redis server on this machine. FakeRedis runs a JavaScript twin (`holdScriptTwin`) registered against the real script text (`HOLD_SCRIPT`), so editing the script without updating the registration fails loudly, but a Lua mistake the twin does not share would not show. The script is eight lines (ZREMRANGEBYSCORE, ZSCORE, ZCARD, compare, ZADD, EXPIRE) and was read against the twin step by step. It first runs for real in the 23-22 test-mode dry run, which is where a bad Lua would surface; it fails closed (a Redis error propagates, no checkout starts).
- **`tsc` against the Nitro tsconfig reports errors** in the existing wiring (Upstash `Redis` not assignable to the injected interfaces, `node:crypto` types). They were there before this plan, in `create-checkout.post.ts` and `stripe-webhook.post.ts` too. None are in `promo.ts` or `check-code.ts`. There is no typecheck script.

## Conflicts and open items for later plans

- **UI-SPEC mismatch (for the form plan).** `23-UI-SPEC.md` rows 184 to 186 list three coupon messages (used, expired, not recognised). This plan's truths and T-23-48 say every failure gets "This code has already been used. Ask whoever gave it to you for a new one.", so the server returns that one message and never says which case it was. The form plan should show the server's message as it comes, not pick one of the three.
- **23-21 runbook:**
  - Subscribe the Stripe webhook endpoint to `checkout.session.expired` (and keep `checkout.session.completed`). Without it, an abandoned checkout's hold lasts its 31 minutes instead of being released.
  - Tom chooses `NUXT_PILOT_PAYMENT_METHOD_COLLECTION` (`if_required`, the default, leaves a 100%-off pilot with no card on file; `always` asks for one now). Research Open Question 10.
  - Creating the real 100%-off coupon and each pilot's promotion code is still add-pilot's job (23-24, `--coupon`). Nothing in this plan called Stripe.
- **23-22 live checks:** (a) the Lua hold script runs for real; (b) a real `checkout.session.completed` payload for a discounted session carries `discounts[].promotion_code` or `total_details.breakdown.discounts`. The webhook fails closed if neither is there, so a pilot would not provision, and that would show immediately in the dry run; (c) record the real `payment_status` of a 100%-off subscription session (research A6); (d) Stripe accepts `expires_at` of now + 1830 s.
- **No rate limit on check-code.** Only an invited session can ask, the refusal reveals nothing, and a Stripe lookup is cheap, so none was added (T-23-48 lists the gate and the single message, not a limiter). Note for the security pass if wanted.

## Known Stubs

None.

## Threat Flags

None. The new route (`/api/check-code`) was already on the plan's and 23-02's gated list, and no new package was added.

## User Setup Required

None. Runbook items are listed above for 23-21.

## Next Phase Readiness

- The server half of ONB-04 is done and unit-tested; the live half is 23-22.
- The sign-up form can call `POST /api/check-code` with `{ code }` and show the returned message on 409 or 503, and send the same `code` to `POST /api/create-checkout`.

## Self-Check: PASSED

- Files exist: `server/utils/promo.ts`, `server/utils/check-code.ts`, `server/api/check-code.post.ts`, `tests/unit/promo.test.ts` (checked with `[ -f ]`).
- Commits `857c817`, `15a6ab8`, `7f3ac60`, `8f494ff`, `ba9451a`, `9c0abcb` are ancestors of HEAD on `lane/phase-23`; `git rev-list --count 8434a63..HEAD` is 6.
- No file deletions in any task commit; `.planning/workstreams/v4/STATE.md`, `ROADMAP.md`, `REQUIREMENTS.md` and `.planning/config.json` untouched; nothing pushed.

---
*Phase: 23-self-serve-onboarding*
*Completed: 2026-11-08*
