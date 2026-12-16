---
phase: 23-self-serve-onboarding
plan: 43
subsystem: sign-up site (the lifecycle lock and its Lua transitions, Stripe duplicate protection, the automatic full refund, the refund screens), plus fresh3 workflow and activation hardening
tags: [stripe, billing, refund, teardown, redis, lua, lock, lease, idempotency, qstash, github-actions, drupal, nuxt, a11y, vitest, mutation-check, codex-review]
status: complete
completed: 2026-11-11
requires:
  - 23-32, 23-35, 23-36, 23-37 (billing at ready, the 3DS hold, the teardown workflow and runner)
  - 23-38 (the QStash sweep and CRON_STEPS)
provides:
  - "server/utils/lifecycle.ts: one lifecycle lock per sign-up (withLifecycleLock, fenced lease with a local deadline), TRANSITIONS (every status change is one validated Lua step with its JS twin), INDEX_RULES and CLEAR_INDEX_SCRIPT, intents before each remote mutation, the 30-day dedupe marker"
  - "server/utils/refund.ts: the automatic full refund (refundAndTearDown, resumeRefund, sweepRefunds); CRON_STEPS is stops, held, billing, refunds, teardowns"
  - "server/utils/stripe-deadline.ts: Stripe calls that really abort at the lease deadline"
  - "Statuses refunding and refunded; record fields refundDone, refundCancelled, refundProblem, refundSettledAt, refundZero, lateActivation, siteAnsweredAt, siteNeverAnswered and the cbSeen fields"
  - "reconcile:flags kinds: site_never_answered, multiple_subscriptions, stripe_unclear, idempotency_mismatch, refund_problem (plain, :pending, :cancel), refund_started, late_activation (and :kept), paid_in_review, paid_after_void, teardown_refused_or_failed, held_until_bad"
  - "The rule, with its table test (tests/unit/subscription-rule.test.ts): a sign-up never leaves every sweep while its Stripe subscription can still renew"
  - "The refunds step's waiting count; app component PaymentRefunded and the removing, refunding and refunded screens"
  - "fresh3: provision-instance.yml callback pinned to the sign-up origin, one welcome mail under overlapping activate calls, bounded teardown curls, teardown-check asked again before the delete"
affects: [23-21, 23-22, 23-23]

requirements-completed: []   # ONB-01 and ONB-02 are this plan's; the phase verifier marks them, as for 23-02 (requirements.mark-complete fails under Node 24 in the lane)

actuals:
  tokens: 200600     # chars/4 over the onboarding diff bf746dd..229df3f (802,294 chars). The fresh3 code commits are not counted. The plan's estimate was 480,000
  tasks: 7           # plus four code-review fix rounds
  commits: 66        # MEASURED: git log --oneline bf746dd..229df3f | wc -l (onboarding). fresh3: 13 commits that touch code, 774dd1dc..3e14538b, and the docs commits
plan_head_before: bf746dd   # onboarding lane/phase-23
plan_head_after: 229df3f    # onboarding lane/phase-23, not pushed (the orchestrator merges it)

key-files:
  created:
    - ../localnodes-onboarding/server/utils/lifecycle.ts
    - ../localnodes-onboarding/server/utils/refund.ts
    - ../localnodes-onboarding/server/utils/stripe-deadline.ts
    - ../localnodes-onboarding/app/components/PaymentRefunded.vue
    - ../localnodes-onboarding/tests/unit/lifecycle.test.ts
    - ../localnodes-onboarding/tests/unit/lifecycle-lua.test.ts
    - ../localnodes-onboarding/tests/unit/refund.test.ts
    - ../localnodes-onboarding/tests/unit/stripe-deadline.test.ts
    - ../localnodes-onboarding/tests/unit/subscription-rule.test.ts
  modified:
    - ../localnodes-onboarding/server/utils/billing.ts
    - ../localnodes-onboarding/server/utils/retry-stop.ts
    - ../localnodes-onboarding/server/utils/teardown.ts
    - ../localnodes-onboarding/server/utils/cron-sweep.ts
    - "36 onboarding files modified in all; the task sections name them"

key-decisions:
  - "23-43: the rule for every sweep and state: a sign-up never leaves every sweep while its Stripe subscription can still renew (orchestrator, 2026-11-11)"
  - "23-43: a cancel failure never blocks the refund; a refund problem stays in sweep:refund until its cancel is recorded done (refundProblemSettled)"
  - "23-43: a zero-charge sign-up whose late activation lands before the delete is dispatched keeps its site (orchestrator ruling (a), 2026-11-09)"
  - "23-43: merged under a fixed exit: a review finding holds only if it can lose money or charge twice with fewer than 50 sign-ups; sweep fairness at 50 or more is a launch-gate todo, and NUXT_CAPACITY_MAX_SITES stays under 50 until it is done"

metrics:
  duration: 3 days (2026-11-09 to 2026-11-11, with a pause for the weekly usage limit)
  tasks: 7
  files: 45          # onboarding, bf746dd..229df3f: 9 added, 36 modified; +11,147 / -984
  review_rounds: "2 plan-review rounds, then 5 Codex code-review passes (HOLD, HOLD, HOLD, HOLD, MERGE)"
---

# Phase 23 Plan 43: Sign-up Lifecycle Hardening Summary

A sign-up's billing, refund and teardown now run under one lock, and every change of its status is one checked step in Redis, so two runners can no longer charge, refund or delete the same sign-up at once. A card is charged only after the new site answers. A paid site that still can't be handed over after 24 hours is refunded in full, its subscription cancelled and the site removed, with one mail and a flag for Tom. Organizers see new "removing", "refunding" and "refunded" screens; nothing else changes for them.

Merged on onboarding `lane/phase-23` at `229df3f` after the fifth Codex pass (MERGE). The sections below were written as each task and each review round finished, in order.

**Known limits, each tracked:**
- Sweep fairness at 50 or more stuck sign-ups: launch-gate todo `2026-11-11-sweep-fairness-before-capacity-50.md`. `NUXT_CAPACITY_MAX_SITES` stays under 50 until then.
- C7 (a kept free site may need its subscription restored), C8 (the welcome SMTP send has no total bound), the `stripe_unclear` step and the never-succeeding cancel: runbook steps in 23-21.
- The rule table's coverage guard is weak for the `retry` row: todo `2026-11-11-subscription-rule-guard-carriers.md`.

## Task 1 (tracer): one lifecycle lock, H1 deadlines, op ids, validate-then-write transitions

**Status:** done (2026-11-09). Onboarding `lane/phase-23`, bf746dd..e60b9b7, 14 commits, nothing pushed (push URL `no_push`; no `vercel.json`).

**Baselines and end counts** (onboarding):

| Check | Start (bf746dd) | End (e60b9b7) |
|-------|-----------------|---------------|
| `npx vitest run` | 48 files, 1989 passed | 49 files passed + 1 skipped (`lifecycle-lua.test.ts`, skipped without `LN_LUA_REDIS_CLI`); 2049 passed, 36 skipped |
| The plan's 7-file run (lifecycle, billing, provision-callback-auth, retry-stop, teardown, cron-sweep, stripe-webhook-invoice) | not run | 7 files, 350 passed |
| `npm run typecheck` | 16 `error TS` lines | 16 lines, the same set (sorted diff empty) |
| `npm run build` | passes | passes (`RESULT: PASS`) |
| `npm run check:claims` | passes | `RESULT: PASS` |
| Lua parity (`LN_LUA_REDIS_CLI` set) | not present | 36 vectors, 36 passed, 0 skipped |

**Commits** (onboarding, RED before GREEN):

| Step | Commit | What |
|------|--------|------|
| RED | `5640ca8` | H1: slow connect, trickling body, Stripe options and race, the D1 relation |
| GREEN | `4676be9` | H1: `withDeadline` (abort plus race), `stripeCall`, `activateSite` reads its body inside the deadline |
| RED | `4f2afd9` | Replay guard on `pending` / `billingTries` |
| GREEN | `773892f` | `TRANSITION_SCRIPT` + twin with `lastOpId`; `transition()` retries a lost reply once with the same op id; FakeRedis atomic view |
| test | `452e0ed` | Lua parity harness; FakeRedis deletes an empty sorted set, as Redis does |
| RED | `e6f2fea` | Lease, intents, transition semantics, COUNT_FAILURE, CLEAR_INDEX |
| GREEN | `274cb84` | Lease, intents, `COUNT_FAILURE_SCRIPT`, `CLEAR_INDEX_SCRIPT`, their twins and parity vectors |
| RED | `ba04d7f` | The wiring: HIGH 6 and HIGH 7 reproductions, shared lock, hooks and onPaid after release, intents in billing, Codex 6 |
| GREEN | `f771a51` | billing, callbacks, retry-stop, teardown, cron-sweep, billing-wiring, shared/provisioning on the lease and the transitions |
| test | `6cb6b61` | Tighter guard tests so m1, m3 and m36 bite (see mutation proofs) |
| test | `4b1aad5` | A failure count on a ready, uncharged sign-up is refused by the status alone |
| docs | `92a813c` | lifecycle.ts header comment |
| test | `fb81ae1` | A step that cannot apply is logged with its reason |
| fix | `e60b9b7` | `lifecycle: <step> could not apply (<why>)` logged before an invalid step is raised; lastOpId's one-slot limit named in the header |

(The H1 and op-id openers, `5640ca8` to `773892f`, came first, as the orchestrator's answer after review round 2 asked.)

### What was built

- **`server/utils/lifecycle.ts` (new).** The constants (`LIFECYCLE_LOCK_MS` 60000, `LIFECYCLE_RENEW_MS` 15000, `LEASE_MARGIN_MS` 20000, `STRIPE_TIMEOUT_MS` 15000, `PROBE_TIMEOUT_MS` 10000, `DISPATCH_TIMEOUT_MS` 15000, `MAIL_TIMEOUT_MS` 15000); `withDeadline` and `stripeCall` (H1); `LIFECYCLE_STATES`, `BUILDING_STATES`, the index names, `KEEP_SECONDS`, `PROVISION_TTL`; `withLifecycleLock` with its `Lease` (`beforeRemote`, `assertHeld`, `remote`, `stripe`); `RENEW_SCRIPT`, `RELEASE_SCRIPT`, `TRANSITION_SCRIPT`, `COUNT_FAILURE_SCRIPT`, `CLEAR_INDEX_SCRIPT` and their JS twins; `TRANSITIONS`; `transition`, `countFailureAtomic`, `clearIndex`, `INDEX_RULES`; `writeIntent`, `applyResult`, `foreignIntent`; `LIFECYCLE_TWINS`.
- **H1.** Every remote call under the lease has one total deadline. `withDeadline` hands an `AbortController` signal to the transport and races the call against the same timer, so a connect that never completes and a body that trickles in both end at the timeout. Stripe's `RequestOptions` has no signal: every Stripe call carries `{ timeout: 15000, maxNetworkRetries: 0 }` and is raced. A timed-out call has an unknown outcome at Stripe or the site, never a cancelled one: the intent left behind sends the next holder to read Stripe first. The activation POST reads its JSON inside its deadline. Resend gets the lease's abort signal; the GitHub dispatch is raced only (`deps.teardown` takes no signal; `github.ts` is not in Task 1's files).
- **Monotonic lease clock.** The lease's deadline is on `performance.now` (injectable `tick`), never `Date.now`. Persisted timestamps stay wall-clock.
- **Op ids (replay MEDIUM).** Every transition carries an op id, stored as `lastOpId` in the same step. A re-run with the same op id answers `replayed` and writes nothing, even for `pending`, which keeps its status and counts `billingTries`. `transition()` retries a thrown EVAL once with the same op id. `COUNT_FAILURE_SCRIPT` does the same and answers the stored count.
- **billing.ts.** The billing lock, its key and its 120 s constant are gone. `chargeAtReady`, `resumeBilling` and `onFirstInvoicePaid` run under `withLifecycleLock`, reconcile a foreign intent first (subscribe: list and adopt by `metadata.provision_id`; pay: read the invoice; activate: one try), write an intent before each create, pay and activation POST, check the margin right before each call, and apply each result only under the lease token. Every write is a named transition (`charging`, `pendingSubscription`, `pending`, `rejected`, `held`, `declined`, `paid`, `complete`, `activationTry`, `activationGaveUp`, `parkBilling`, `clearIntent`). `held` writes the status, the hosted link on `signup:`, the `sweep:held` member and the removal from `sweep:billing`, with 72 h on all three keys, in one step (HIGH 7). `paid` stores `invoiceId`, `amountPaid` and `currency` (Codex 3). `onDeclined` and `onHeld` run after the lease is released. `routeInvoiceEvent` still raises `BillingBusyError` on busy, and now also on a lease lost mid-step.
- **retry-stop.ts.** `stopProvision` takes the same lifecycle lock (the `stopping` key is gone). The failure count is `COUNT_FAILURE_SCRIPT` (HIGH 6): status a building one or failed, no money moved, not stopped, then the claim, the count, the build lock freed, and `sweep:stops` joined at the second failure (left below it). The site's provisional failure, the retry and its dispatch are transitions. Stripe calls, the mail and the dispatch run under the lease's margin and deadline. A paid invoice found by the void step hands back, and `onPaid` runs after the lease; a `busy`, `lost` or `skipped` outcome is logged as a fixed, id-free line.
- **provision-handlers.ts.** `progress`, `ready` and `readyAfterProvisional` are guarded transitions with the attempt guards. `ready` writes `readyAt` once, joins `sweep:billing` and raises all three keys to 72 h. The two `expire(by-id, 24 h)` calls that could lower a 72 h key are gone.
- **teardown.ts, cron-sweep.ts.** `sweepHeld` takes `withLifecycleLock` (mechanical; Task 2 rebuilds it). Every sweep clean-up (`sweepBilling`, `sweepHeld`, `sweepTeardowns`, `sweepStops`) is `CLEAR_INDEX_SCRIPT`.
- **billing-wiring.ts.** `onPaid` returns `onFirstInvoicePaid`'s outcome to `stopProvision` instead of swallowing it.
- **shared/provisioning.ts.** `CALLBACK_STATUSES` is an explicit list: the five building statuses, `ready`, `failed`.
- **FakeRedis.** A synchronous `atomic()` view over raw strings (what Lua sees), `pttl`, `pexpire`, `type`, every lifecycle twin registered by the constructor, `loseReplies` (apply, then throw) and `failEvals` (throw before applying), and an empty sorted set deleted as Redis does.

**Acceptance greps** (comment lines excluded): `withBillingLock` in billing.ts 4 → 0, in teardown.ts 2 → 0; `stoppingKey` in retry-stop.ts 3 → 0; `=== token` in billing.ts and retry-stop.ts 1 and 1 → 0 and 0; `filter` after `export const CALLBACK_STATUSES` 1 → 0; the five script names in lifecycle.ts 29 (at least 5), `LEASE_MARGIN_MS` 3 (at least 2); `zrem(BILLING_INDEX` in billing.ts 8 → 0.

### Behaviour bullets and their tests (all in `tests/unit/lifecycle.test.ts` unless named)

| Behaviour | Test |
|-----------|------|
| busy taker, work never called | "the key is provision:{sid}:lifecycle, SET NX PX 60000 …; a second taker gets busy" |
| local deadline, serialized renewals, moved only on 1 | "a renewal moves the deadline only when it answers 1 …"; "renewals are serialized …" |
| beforeRemote and the blocked event loop | "a blocked event loop makes no remote call …"; "beforeRemote throws when fewer than LEASE_MARGIN_MS remain …" |
| the D1 relation | "the D1 relation: LEASE_MARGIN_MS is larger than every remote call timeout …" |
| Stripe options on every call; abort timeouts | "every Stripe call under the lease carries timeout STRIPE_TIMEOUT_MS and maxNetworkRetries 0"; the H1 describe; "a declined payment's teardown starts at once" (Resend signal) |
| 150 s with renewal | "a 150 s charge keeps its lease …" |
| compare-and-delete release | "release never deletes another runner's lock …" |
| intents and stale results | "writeIntent writes …"; "a result after the lease was lost is dropped …"; "a result whose intent was replaced …"; "an intent is written before each remote mutation …"; "a create that answers after the lease was lost …" |
| the next holder reconciles | "the next holder reconciles a foreign subscribe / pay / activate intent …" |
| validate then write | "a wrong-type index leaves the record unchanged …"; "a counter that is not an integer, or a score that is not a number …"; the Lua vectors |
| lost EVAL reply | the replay-guard describe |
| refuse, never recreate | "refuses a status outside the from-set …"; "refuses when the record is gone …" |
| fields, ifEmpty, signup, counter, indexes, floor | "applies record fields, fields-if-empty (readyAt once) …" |
| compare-and-remove (Codex 6) | the CLEAR_INDEX describe; "Codex 6, the stale sweep …" |
| COUNT_FAILURE joins sweep:stops at 2 | "the second failure joins sweep:stops …" |
| HIGH 6 | "HIGH 6, Codex's reproduction …" (workflow, site, settle, dispatch failure and a stale progress callback) |
| HIGH 7 | the three "HIGH 7" tests |
| every billing write a named transition | "billing writes the record and the indexes only through transitions …" |
| ready raises the keys, readyAt once; provisional then ready | "a ready callback raises all three keys to 72 h …"; "a ready callback over the site's own provisional failed …" |
| nothing after ready; a repeated ready nudges | existing provision-callback-auth tests (unchanged, passing) |
| billing and teardown share the lock; invoice.paid 503 | "billing and teardown never run at once" (both ways); stripe-webhook-invoice.test.ts busy tests (now on the lifecycle key) |
| hooks after release | "a declined payment's teardown starts at once …"; billing.test.ts "a hook that throws is logged …" |
| onPaid after release, logged | "teardown's paid hand-back runs onPaid after the stop's lease is released …" |
| retry: one step, one dispatch | retry-stop.test.ts "two retryProvisioning calls in the same tick dispatch once"; Lua vectors for `retry` |
| CALLBACK_STATUSES | "CALLBACK_STATUSES is the explicit list …" |
| paid stores invoice id, amount, currency; keeps 72 h | "invoice.paid stores the invoice id, the amount paid and the currency …" |

### Lua parity (mandatory, Q-lua)

The official `redis:7-alpine` image (Redis 7.4.12) ran as a throwaway container `ln-lua-parity`, bound to `127.0.0.1:6390` only, with no Upstash credentials anywhere near it. It was removed afterwards with `docker rm -f` (the image stays). Command: `LN_LUA_REDIS_CLI="docker exec ln-lua-parity redis-cli -n 9" npx vitest run tests/unit/lifecycle-lua.test.ts --reporter=verbose`. Each vector seeds real Redis and FakeRedis the same way, runs the Lua script and its twin, and compares the reply and every key afterwards: type, value, and lifetime to within 2 s. For a refused, invalid, lost, taken, kept, replayed or `0` reply, it also checks that real Redis wrote nothing. Output:

```
 ✓ pending applies: counter, index, op id
 ✓ pending replayed with the same op id writes nothing
 ✓ held applies: record, signup link, sweep:held at heldUntil, out of sweep:billing, 72 h on all three keys
 ✓ held with a wrong-type sweep:held (a string) is invalid and writes nothing
 ✓ a counter that is not an integer is invalid and writes nothing
 ✓ a score that is not a number is invalid and writes nothing
 ✓ a status outside the from-set is refused and writes nothing
 ✓ a missing record is refused and never created
 ✓ a fence whose lock holds another token is lost
 ✓ a fence that holds applies
 ✓ a failing guard is refused (paid is not paid twice)
 ✓ a lifetime is raised, never lowered: a 5-day key keeps 5 days
 ✓ ready writes readyAt once: an existing readyAt stays
 ✓ a late progress step on a complete, paid record is refused (HIGH 6)
 ✓ the retry step makes triggered, attempt plus one, in one step
 ✓ a second retry of the same attempt is refused
 ✓ a record without a provision id never touches a placeholder key
 ✓ count failure: first failure counted, claim taken, lock freed, canRetry true
 ✓ count failure: the second joins sweep:stops at now
 ✓ count failure: a claim already taken answers taken and counts nothing
 ✓ count failure: refused on a complete, paid sign-up (HIGH 6)
 ✓ count failure: refused on a ready sign-up whose charge has not started (the status alone decides)
 ✓ count failure: a failedAttempts that is not an integer is invalid
 ✓ count failure: a wrong-type sweep:stops is invalid
 ✓ count failure: a replayed op id answers its count and writes nothing
 ✓ clear index: a ready record keeps its sweep:billing member
 ✓ clear index: a complete record leaves sweep:billing
 ✓ clear index: a gone record leaves sweep:held
 ✓ clear index: a failed record with a window open stays in sweep:stops
 ✓ clear index: a stopped record leaves sweep:stops
 ✓ clear index: a provisionalUntil that is not a number is invalid
 ✓ clear index: a wrong-type record is invalid and removes nothing
 ✓ renew: the holder's token renews
 ✓ renew: another token is not renewed
 ✓ release: the holder's token deletes
 ✓ release: never deletes another runner's lock
 Test Files  1 passed (1)
      Tests  36 passed (36)
```

### Mutation proofs

Each mutant was applied by a script, run, and restored with `git checkout -- <file>`; the tree was clean after every one (`git status --porcelain` empty for the mutated files). "Lua run" means the parity file with `LN_LUA_REDIS_CLI` set.

| Id | Mutant | Result | Failing tests |
|----|--------|--------|---------------|
| m1 | Release by a plain read then a delete, with the key expiring and taken between the two | 1 failed | "release never deletes another runner's lock: the key expired and was taken between the read and the delete" |
| m2 | No renewal | 3 failed | "a 150 s charge keeps its lease …"; "a renewal moves the deadline only when it answers 1 …"; "renewals are serialized …" |
| m3 | TRANSITION_SCRIPT and twin without the from-set check | 2 failed; Lua run 35/35 (twin mutated in step) | "HIGH 6, Codex's reproduction …"; "refuses a status outside the from-set …" |
| m3L | The Lua script alone without the from-set check (drift) | Lua run 2 failed | "a status outside the from-set is refused and writes nothing"; "a late progress step on a complete, paid record is refused (HIGH 6)" |
| m4 | markHeld as raw writes (status, then the index), the index write failing | 3 failed | the three "HIGH 7" tests |
| m5 | stopProvision on a lock key of its own | 2 failed | "billing and teardown never run at once …" (both directions) |
| m6 | onDeclined and onHeld called inside the lease | 1 failed | "a declined payment's teardown starts at once: onDeclined runs after the lease is released, so the real stopProvision is not busy" |
| m34 | beforeRemote reading only the lost flag, not the deadline | 3 failed | "a blocked event loop makes no remote call …"; "beforeRemote throws when fewer than LEASE_MARGIN_MS remain …"; "the lease clock is monotonic …" |
| m35 | applyResult without the intentToken guard | 1 failed | "a result whose intent was replaced by another holder is dropped, even while this token still holds the lock" (the fence alone catches the lost-lease case, so this guard is proved by the replaced-intent case) |
| m36 | The transition script and twin writing before they validate | 6 failed; Lua run 10 failed | "a wrong-type index leaves the record unchanged …" plus five other no-write tests; on real Redis: "held with a wrong-type sweep:held (a string) is invalid and writes nothing" and nine other no-write vectors |
| m37 | A bare ZREM in sweepBilling's clean-up | 1 failed | "Codex 6, the stale sweep …" |
| m38 | LEASE_MARGIN_MS set to 10000 | 3 failed | "the D1 relation …"; "beforeRemote throws when fewer than LEASE_MARGIN_MS remain …"; "the lease clock is monotonic …" |
| mH1a | withDeadline without the race (abort signal only) | 3 failed | "withDeadline also bounds work that ignores the signal …"; "stripeCall … races the SDK call …"; "activateSite with a body that trickles in …" |
| mH1b | withDeadline that races but never aborts the transport | 3 failed | "withDeadline aborts the signal …"; "activateSite on a slow connect …"; "activateSite with a body that trickles in …" |
| mH1c | activateSite reading the body after its deadline ended | 1 failed | "activateSite with a body that trickles in …" |
| mClock | The lease clock on Date.now | 1 failed | "the lease clock is monotonic (performance.now), not the wall clock …" |
| mOp1 | TRANSITION script and twin without the op id check | 2 failed; Lua run 35/35 (twin mutated in step) | "the same op id run twice counts billingTries once …"; "a lost EVAL reply on pending …" |
| mOp1L | The Lua script alone without the op id check (drift) | Lua run 1 failed | "pending replayed with the same op id writes nothing" |
| mOp2 | transition() re-running a lost reply with a new op id | 1 failed | "a lost EVAL reply on pending …" |
| mCF | The Lua COUNT_FAILURE_SCRIPT alone without its status check (drift) | Lua run 1 failed | "count failure: refused on a ready sign-up whose charge has not started (the status alone decides)" |

### Deviations (Task 1)

1. **[Rule 3] FakeRedis registers the lifecycle twins in its constructor** (`new FakeRedis({ lifecycle: false })` opts out), instead of a helper each test calls. Every existing test that builds a FakeRedis now runs billing and the stop through the twins with no per-file wiring.
2. **[Rule 1] FakeRedis deletes a sorted set left empty**, as Redis does. The first parity run found the difference.
3. **More transition rows than the plan lists:** `readyAfterProvisional` (ready over this attempt's provisional failed), `clearIntent`, `activationTry`, `activationGaveUp` and `parkBilling`. Without the last three, `activateOnce` would keep a bare `zrem(BILLING_INDEX` and miss the acceptance grep.
4. **CLEAR_INDEX rules hold field guards, not only states.** `sweep:stops` and `sweep:teardown` membership depends on fields too. Each rule has `states`, `drop` guards (remove if any holds: `stopped` or `tornDown` true, a `subscriptionId` set) and `any` guards (for stops, keep only at a second failure or with a window open). `COUNT_FAILURE_SCRIPT` also leaves `sweep:stops` when the count stays below 2, since nothing is owed.
5. **COUNT_FAILURE checks the claim before the countedAttempt guard**, so a replayed failed for an attempt already counted answers `taken` and can finish a stop cut short (23-38's "a replayed failed callback for attempt 2 finishes a stop that was cut short" keeps passing). The status and no-money guards still come first.
6. **applyResult raises on `invalid`** instead of dropping it: an invalid step is not a stale one. The HIGH 7 reproduction needs that.
7. **`withLifecycleLock` answers `lost`** on a LeaseLostError from the work; `BillingOutcome` gains `lost`; `sweepBilling` counts it as busy; `routeInvoiceEvent` answers 503 for it (the paid step's guard makes the redelivery safe).
8. **The retry route** checks the build lock with a read, applies the `retry` transition (the real guard: two retries give one dispatch), then sets the lock with `EX` (no `NX`).
9. **runStop's own state writes** (done flags, the final writes, `handBackPaid`) are still plain HSETs, each behind `lease.assertHeld()`. Task 2 makes them transitions, as the plan splits it.
10. **Stripe calls use the SDK's 3-argument form** (`retrieve(id, {}, opts)`), and the `BillingStripe` and `StopStripe` interfaces changed to match. Existing billing, retry-stop, teardown and cron-sweep tests now expect the options on every call.
11. **Test seeds carry real lifetimes.** Lifetimes are only raised, never set where none was, so seeds without a TTL no longer show 72 h. The callback key-list test gains `lastOpId` and `readyAt`. The cron-sweep "a ready inside the window clears it" test now sees `sweep:stops` already left by the ready step.
12. **Two guard tests tightened** (`6cb6b61`, `4b1aad5`) so that m1, m3 and the Lua-only drift mutant of COUNT_FAILURE fail. As first written, these tests did not catch those mutants.

No CLAUDE.md rule needed a change. No package was added. No live Stripe, Resend, Upstash, QStash or GitHub call was made.

### Decisions (Task 1)

- One generic `TRANSITION_SCRIPT` interprets a flat ARGV encoding (from-set, guards, set, set-if-empty, signup set, counter, index adds and removes, floor). The `TRANSITIONS` table in JS builds that encoding per row. So there is one Lua script to verify on Upstash, not one per row.
- Number formats are strict and the same on both sides (`^-?\d+$` and `^-?\d+\.?\d*$`), so `tonumber` and `Number` can never disagree on what is valid.
- A record with no provision id passes `lifecycle:none` placeholder keys, which no script touches.

### Hand-off to Task 2

- **Add rows to `TRANSITIONS`** (`tearingDown` per reason, `tornDown`, `handBack`). A row is `{ from, build(p, now, sid) => spec }`; call it with `transition(redis, sid, name, params, lease)`. Use `applyResult` for the result of a remote call written behind `writeIntent`. `IntentOp` already names void, cancel, detach, dispatch, mail and refund, but `foreignIntent` reconciliation exists only in billing.ts, for subscribe, pay and activate.
- **runStop** still writes the done flags, `teardownReason`, the final `stopped` / `tornDown` and `handBackPaid` as plain HSETs behind `lease.assertHeld()`. `handBackPaid` returns `{ handedBack: provisionId }`, and `stopProvision` calls `onPaid` after the lease. The stopped branch still ends with `expire(key, PROVISION_TTL)`, which can lower a lifetime: Task 2's lifetime rule.
- **sweepHeld** has the lock swapped only. The held_expired write (`hset` declined, `zadd sweep:teardown`, `zrem sweep:held`) is still raw.
- **INDEX_RULES.teardown** drops a record with `subscriptionId` set. Task 2 must change that for `activation_failed` records in `tearing_down` that carry one (Codex 3), and add `tearing_down` to its states. `INDEX_RULES.stops` drops `subscriptionId` too.
- **The GitHub teardown dispatch** is raced under `DISPATCH_TIMEOUT_MS` but gets no abort signal: `deps.teardown(p)` has no signal parameter. `github.ts dispatchTeardownWorkflow` could take one.
- **`recordSetupInRedis`**' signup lifetime is still set unconditionally (Task 2, m41).
- **Bare index removals left for Task 2** (must-have 2 allows removals only inside a step or by compare-and-remove): `runStop`'s end (`zrem STOPS_INDEX`, `zrem TEARDOWN_INDEX`), `handBackPaid` (`zrem TEARDOWN_INDEX`, `zrem HELD_INDEX`) in retry-stop.ts, and `sweepHeld`'s held_expired path (`zrem HELD_INDEX`) in teardown.ts. These five are the target set for a "no bare ZREM on a sweep index" grep.
- **`lastOpId` is one slot.** It makes the immediate re-run of the same step after a lost reply a no-op (`transition()` and `countFailureAtomic` retry once with the same op id). It is not a history: replaying an older op after a newer one has applied is not recognised. Task 3's CREATE_SCRIPT and the stored-500 sequence must not assume more.
- **An invalid step** is logged as `lifecycle: <step> could not apply (<why>)` (why: type, keys, argv, number, guard, field, counter, slot, score, member) and raised. One wrong-type `sweep:*` key makes every transition invalid for every sign-up, since all 11 keys are type-checked.
- **Test helpers in `lifecycle.test.ts`:** `leaseEnv(redis)` (manual monotonic clock and renew timer, linked to FakeRedis's clock; `advance(ms, { blocked })`), `world()` and `seedWorld()` (billing and stop deps sharing one lease env). FakeRedis has `failEvals(script, n, when)` and `loseReplies(script, n)`.
- `BillingDeps` and `RetryStopDeps` take optional `tick` and `timers`. The routes don't pass them (the defaults are `performance.now` and the global timers).
- **Parity:** add Task 2's rows as vectors in `lifecycle-lua.test.ts` (`tv(...)`). Vectors whose reply is refused, invalid, lost, taken, kept or replayed are also checked for no write on real Redis.

### Threat flags

None new. No endpoint, auth path or file access was added. Log lines stay fixed words; the new lines name an op or a step and a reason (`lifecycle: stale result dropped (<op>)`, `lifecycle: <step> could not apply (<why>)`, `retry-stop: paid hand-back not finished (<outcome>) …`) and carry no id.

Note: `tests/unit/lifecycle-lua.test.ts` is skipped without `LN_LUA_REDIS_CLI`, so a plain `npm test` never runs the Lua. The next time the scripts run for real is 23-22's Upstash dry run.

## Task 2: terminal states that exclude each other, the paid hand-back, the held step under one lease, lifetimes only raised

**Status:** done (2026-11-09). Onboarding `lane/phase-23`, e60b9b7..99847f9, 9 commits, nothing pushed (push URL `no_push`).

**Baselines and end counts** (onboarding):

| Check | Start (e60b9b7) | End (99847f9) |
|-------|-----------------|---------------|
| `npx vitest run` | 49 files passed + 1 skipped; 2049 passed, 36 skipped | 49 files passed + 1 skipped; 2151 passed, 59 skipped |
| The plan's 9-file run (lifecycle, teardown, retry-stop, billing, cron-sweep, provision-status, stripe-webhook-invoice, stripe-webhook, confirm-payment) | not run | 9 files, 476 passed |
| `npm run typecheck` | 16 `error TS` lines | 16 lines, the same set (sorted diff empty) |
| `npm run build` | passes | passes (`RESULT: PASS`) |
| `npm run check:claims` | passes | `RESULT: PASS` |
| Lua parity (`LN_LUA_REDIS_CLI` set) | 36 vectors | 59 vectors, 59 passed, 0 skipped |

The skipped count rose from 36 to 59 because the 23 new parity vectors are skipped too when `LN_LUA_REDIS_CLI` is unset. Nothing else is skipped.

**Commits** (onboarding, RED before GREEN):

| Step | Commit | What |
|------|--------|------|
| RED | `96c31a3` | The new rows as guarded transitions, the table tests, the lifetime test (m11), 22 parity vectors |
| GREEN | `ed8ad59` | `tearingDownBuildFailed`, `tearingDownDeclined`, `tearingDownHeldExpired`, `tornDown`, `handBack` and the helper rows; `INDEX_RULES.teardown` rebuilt |
| RED | `483d5cd` | The runner on `tearing_down`: intents, the hand-back as one step, a failed mail never blocks the delete, the dispatch's abort signal |
| RED | `f1e96e1` | The held step under one lease: no confirm mail past the deadline, a bad `heldUntil` flagged, a last-second payment handed back |
| GREEN | `0508071` | retry-stop.ts runner, `expireHold`, github.ts signal, the held step, `sweepTeardowns`, the status projection |
| RED | `b253611` | teardown-check, teardown-result, the removed mail, `onFirstInvoicePaid` hand-back and flags, `sweepStops`, `recordSetupInRedis`, HIGH 3 reproduction |
| GREEN | `174014f` | teardown.ts, billing.ts, cron-sweep.ts, stripe-webhook.ts |
| docs | `7b8e8fa` | Header comments in retry-stop.ts, teardown.ts, lifecycle.ts and billing-wiring.ts |
| test | `99847f9` | A parity vector for `teardownResult`, so every Task 2 row has one |

### What was built

- **lifecycle.ts rows.**
  - `tearingDownBuildFailed` runs from `failed` only. It needs two failures, no billing, invoice, pending subscription or subscription, and not stopped. It leaves `sweep:stops` and joins `sweep:teardown`.
  - `tearingDownDeclined` runs from `declined` only. It needs `teardownReason` declined, `stopInvoice` true, no subscription and no `paidAt`.
  - `tearingDownHeldExpired` runs from `held` only, after the void. It writes `billing` declined and `teardownReason` held_expired, and moves the sign-up from `sweep:held` to `sweep:teardown`.
  - `tornDown` runs from `tearing_down` only. It writes `torn_down` and joins `sweep:teardown`.
  - `handBack` runs from `held` or `declined`. It needs `stopInvoice` not true and no subscription. It writes ready, billing paid, the subscription, invoice, amount and currency, `paidAt`, and clears `teardownReason`. It moves the sign-up out of `sweep:teardown` and `sweep:held` and into `sweep:billing`.
  - Every one of these rows keeps all three keys at 72 h or more.
  - The helper rows are `teardownStep` (one done flag; a whitelist of the nine `STOP_FLAGS`), `stopFinished`, `teardownProblem`, `teardownResult`, `flag`, `heldUntilBad` and `removedMailSent`.
  - `FLAG_KINDS`, `flagMember(kind, sid)` (`{kind}:{sid}`), `TEARDOWN_REASONS` and `STOP_FLAGS` are exported.
- **`INDEX_RULES.teardown`.** States `declined`, `tearing_down`, `torn_down`. No `subscriptionId` drop (Codex 3). A member is kept while any of these holds: status declined, `tornDown` not true, `removedMailDue` true.
- **retry-stop.ts.**
  - `runStop` makes its first write the move to `tearing_down`. A build that failed twice moves at the start. A declined payment moves right after the void is done; a paid invoice hands back instead. A ready, held, building, complete or refunding sign-up is refused with nothing written (HIGH 3).
  - An intent is written before the void, the cancel, the detach, the mail and the dispatch. Each result is applied with `applyResult` under the lease token. A foreign intent is cleared first (`reconcileStop`). A foreign cancel intent makes the cancel step read the subscription before it cancels again. The other ops are made safe by their steps: the void step reads first, an already-detached card counts as done, and the dispatch and the mail run again.
  - Every done flag and the final write are transitions. The final write is `stopFinished`, which sets `tornDown` (and `stopped` for a build failure). The record then leaves `sweep:teardown` by `CLEAR_INDEX_SCRIPT`. No `expire()` and no bare ZREM remain.
  - A record with no address to delete goes straight to `torn_down`.
  - The mail step catches its own failure, logs a fixed line and keeps the flag unset. The capacity, AI key and app delete steps still run. The run then raises `retry-stop: mail not sent`, so the teardowns step retries the mail. The final flags wait until the mail is sent.
  - `stopMailFor` sends no mail for held_expired (it waits for the delete) or activation_failed (Task 6's).
  - `handBackPaid` is the `handBack` transition, then the code hold release, with the same try/catch as markPaid. `afterHandBack` runs `onPaid` after the lease.
  - `expireHold` is the held step's expiry: void first, then hand back or `tearingDownHeldExpired`, then `runStop`, all in the same lease.
  - `resumeStop` is exported for the callback handler.
- **github.ts.** `dispatchTeardownWorkflow(params, deps, signal?)` puts the signal in the fetch init, and `dispatchTeardown` forwards it. `RetryStopDeps.teardown` takes `(p, signal?)`. `runStop` passes the lease's signal, which aborts at `DISPATCH_TIMEOUT_MS`.
- **teardown.ts.**
  - `teardownApproved` reads the status first. The yes is for `tearing_down` only, with the conditions of its reason:
    - build_failed: two failures and no invoice, pending subscription or subscription;
    - declined or held_expired: `stopInvoice` true and no subscription;
    - activation_failed: `refundSucceededAt` set or `refundZero` true, and `activatedAt` empty.
  - `handleTeardownResult`: deleted or gone on `tearing_down` runs `tornDown`. On a held_expired sign-up whose mail has not gone, it also sets `removedMailDue`. Refused or failed on `tearing_down` runs `teardownProblem`, which flags it. On any other status it runs `teardownResult`, which stores the word only. `TeardownRouteRedis` gains `eval`.
  - `sweepHeld`, per member:
    - `heldUntil` is checked first; a bad one is flagged (`heldUntilBad`, errors plus one, a fixed log line, and the member stays);
    - before the deadline, only the confirm mail goes, in its own try/catch;
    - at or after the deadline, under one lease, the invoice is read: paid goes to the paid path; anything else goes to `expireHold`.
  - `sweepTeardowns` runs the runner for every member with steps left, whatever its reason. A `torn_down` member owed the removed mail gets it through `sendRemovedMail`: under the lease, an intent first, `removed-mail-{provisionId}`, then `removedMailSent`. `TeardownCounts` gains `mailed`.
- **billing.ts `onFirstInvoicePaid`.**
  - `tearing_down` or `torn_down`: one `paid_after_void` flag, written with op id `''`, so the record is untouched.
  - Ready and paid but not activated: one activation try.
  - Held or declined: `handBack`. The subscription is the pending one, else the webhook's. The code hold is released.
  - Held or declined with `stopInvoice` done: flagged, not handed back.
  - Ready and owed: the paid path, as before.
  - New helpers: `releaseCodeHold`, `flagPaidAfterVoid`.
- **provision-handlers.ts.**
  - `projectStatus` drives the status reply: `tearing_down` or `torn_down` with declined or held_expired shows `declined`, with `heldExpired` set from the reason. With build_failed it shows `failed`, with `stopped` as stored. Everything else internal shows `ready`. The billing nudge still reads the raw status.
  - A replayed failed callback on a build_failed sign-up that is `tearing_down` resumes the stop.
- **cron-sweep.ts.** `sweepStops` clears every member whose status is not `failed`, through `CLEAR_INDEX_SCRIPT`, before any count or stop.
- **stripe-webhook.ts.** `recordSetupInRedis` reads `pttl` and raises the lifetime only when it is below `SIGNUP_TTL_SECONDS`. A key with no lifetime (-1) is left alone. `SetupRedis` gains `pttl`.

**Acceptance greps** (comment lines excluded), from the baseline to now:
- `Number(state.failedAttempts ?? 0) >= MAX_FAILURES` in teardown.ts: 1 → 0.
- `Number(state.heldUntil ?? 0)` in teardown.ts: 1 → 0.
- `status: 'ready', billing: 'pending'` in retry-stop.ts: 1 → 0.
- `buildRemovedMail` in retry-stop.ts: 2 → 0.
- `tearing_down` in teardown.ts: 0 → 3.
- A bare `zrem(` on any sweep index in `server/utils/*.ts`: 0. The five Task 1 left are gone.

### Behaviour bullets and their tests

| Behaviour | Test (file) |
|-----------|-------------|
| The new rows and their from-sets | "Task 2 rows …" describe (lifecycle); parity vectors |
| The hand-back releases the promo hold | "the invoice is paid when the void step reads it …"; "the hand-back stores the paid invoice's amount and currency, and a failed code hold release is logged …" (teardown); "invoice.paid on a declined sign-up hands it back …" (billing) |
| Nothing leaves `tearing_down` but to `torn_down`; no charge row names a terminal state | "nothing leaves tearing_down except to torn_down …"; "no charge row names a terminal state …" (lifecycle) |
| The walk over the four terminal states (charge, resume, invoice.paid, nudge, billing step) | "%s is never charged: …" (billing) |
| invoice.paid on `tearing_down` or `torn_down` flags and writes nothing else | "invoice.paid on %s adds one paid_after_void entry …" (billing); "invoice.paid for a sign-up %s (its invoice was voided) …" (stripe-webhook-invoice) |
| HIGH 3 reproduction | "HIGH 3, Codex's reproduction …" (teardown); "the stop moves the record to tearing_down before its first Stripe call, and a ready sign-up with two failures is refused …" (teardown) |
| teardown-check rules, asked again, Argon's fallthrough, every other state | the teardown-check describe (teardown): the per-reason, "Argon's fallthrough …", "activation_failed in tearing_down with %s", "torn_down: 409", "every status but tearing_down answers 409 …" |
| teardown-result | "%s on a tearing_down sign-up makes it torn_down …"; "%s on a tearing_down sign-up stores the word, stays tearing_down and is flagged …"; "deleted on a sign-up not tearing_down (declined) only stores the word"; the existing four-word test |
| HIGH 8 and Argon 1 | "a completed webhook payment is never overwritten" (teardown); "HIGH 8: when invoice.paid won the lease first …" (billing); "a 3DS payment confirmed during the void hands back …" (teardown) |
| Held step: mail before the deadline only, paid, void then handBack or `tearing_down` | "before heldUntil …"; "no confirm mail to an expired hold"; "confirmed at the last minute …"; "time up and unpaid: under one lease …"; "a payment confirmed at the last second never shows as expired"; "a confirm mail that fails on one member counts in errors …" (teardown) |
| A bad `heldUntil` | "heldUntil %s: errors plus one, …" (missing, empty, zero, not a number) (teardown) |
| confirm-payment 404 for `tearing_down` and `torn_down` | "a sign-up %s (23-43 Task 2): 404 …" (confirm-payment) |
| Lifetimes: no row and no webhook path lowers one; held, declined, `tearing_down` and paid-not-activated keep 72 h | "no Task 2 row lowers a lifetime …" (lifecycle); "held and declined keep all three keys 72 hours …" (billing); "a build-failure stop never lowers a lifetime …" (teardown); "a redelivery never lowers the signup lifetime …" (stripe-webhook) |
| A failing mail never blocks the dispatch | "a failed mail still dispatches the delete" (teardown); "a stop whose mail throws still runs the steps after it …" (retry-stop) |
| The removed mail only after a confirmed delete | "the removed mail goes out once …"; "a refused or failed result sends no removed mail …"; "a removed mail that fails stays owed …"; "held_expired sends no … mail before the workflow confirms the delete" (teardown) |
| The status projection | the "the status reply projects the server-only states" describe (provision-status) |
| Build-failure paths: never counted past the build; `sweepTeardowns` runs `activation_failed` with a subscription | "a %s sign-up in sweep:stops is never counted as a failure …" (cron-sweep, eight statuses); "an activation_failed teardown that carries a subscription is run …" (teardown) |
| Intents before each Stripe mutation, the mail and the dispatch; reconcile | "every Stripe mutation, the mail and the dispatch are written as an intent first …"; "the next holder reconciles a foreign dispatch / cancel / mail intent …" (teardown) |
| The dispatch's abort signal | "the app delete gets the lease's abort signal, aborted at DISPATCH_TIMEOUT_MS (15 s)"; "hands the abort signal to fetch …" (teardown) |

### Lua parity (mandatory, Q-lua)

Run exactly as in Task 1. The container was `redis:7-alpine` (Redis 7.4.12), named `ln-lua-parity` and bound to `127.0.0.1:6390` only. No Upstash credentials were near it; `env | grep -ci upstash` printed 0. The command was `LN_LUA_REDIS_CLI="docker exec ln-lua-parity redis-cli -n 9" npx vitest run tests/unit/lifecycle-lua.test.ts --reporter=verbose`. The container was removed with `docker rm -f`; the image stays.

Result: **59 passed, 0 failed, 0 skipped.** These are Task 1's 36 vectors (unchanged, all pass) plus the 23 new ones. The first run had 58; `teardownResult` had no vector yet, so one was added (`99847f9`) and the file was run again in a fresh container, which was then removed:

```
 ✓ tearingDownBuildFailed: failed twice, no money: tearing_down, out of sweep:stops, into sweep:teardown, 72 h
 ✓ tearingDownBuildFailed is refused on a ready, charging sign-up (HIGH 3)
 ✓ tearingDownDeclined applies after the void
 ✓ tearingDownDeclined is refused before the void
 ✓ tearingDownHeldExpired applies after the void: out of sweep:held, into sweep:teardown
 ✓ tornDown applies from tearing_down and joins sweep:teardown
 ✓ tornDown is refused from declined
 ✓ handBack from held: ready, billing paid, into sweep:billing, out of sweep:held and sweep:teardown, 72 h
 ✓ handBack from declined applies
 ✓ handBack is refused once the void is done (stopInvoice true)
 ✓ handBack is refused on a complete sign-up
 ✓ teardownStep sets one done flag
 ✓ stopFinished with no app goes straight to torn_down
 ✓ teardownProblem stores the word and flags it for a person
 ✓ teardownResult stores the word and its time on a sign-up not tearing_down
 ✓ the flag row with no op id writes only the reconcile:flags entry
 ✓ heldUntilBad marks the record and flags it
 ✓ removedMailSent clears the owed mail
 ✓ clear index: a tearing_down record with steps left stays in sweep:teardown
 ✓ clear index: activation_failed with a subscription stays in sweep:teardown (Codex 3)
 ✓ clear index: a tearing_down record whose steps all ran leaves sweep:teardown
 ✓ clear index: torn_down with the removed mail owed stays
 ✓ clear index: a ready, paid record leaves sweep:teardown
 Test Files  1 passed (1)
      Tests  59 passed (59)
```

### Mutation proofs

Each mutant was applied by a script, run, and restored with `git checkout -- <file>`. After every one, `git status --porcelain` for the mutated file was empty. Every named test the plan asks for fails under its mutant.

| Id | Mutant | Result | Failing tests |
|----|--------|--------|---------------|
| m7 | `teardownApproved` approves any sign-up with two failures, whatever the status | 7 failed | "HIGH 3, Codex's reproduction …"; "a twice-failed build still in failed …: 409"; "build_failed in tearing_down with an invoice / a pending subscription: 409"; "Argon's fallthrough …"; "every status but tearing_down answers 409 …"; "a subscriptionId on a twice-failed build, tearing_down: 409" |
| m8 | handBack as a plain HSET, with no from-check and no fence | 4 failed | "a completed webhook payment is never overwritten"; "the invoice is paid when the void step reads it …"; "the hand-back stores the paid invoice's amount and currency …"; "a 3DS payment confirmed during the void hands back …" |
| m9 | The held step writes `tearing_down` and held_expired before the void | 6 failed | "a payment confirmed at the last second never shows as expired"; "a 3DS payment confirmed during the void hands back …"; "time up and unpaid …"; "no confirm mail to an expired hold"; "the removed mail goes out once …"; "a removed mail that fails stays owed …" |
| m10 | The held step sends the confirm mail before it checks `heldUntil` | 3 failed | "no confirm mail to an expired hold"; "a held mail that failed in onHeld is sent once by the next held step"; "a confirm mail that fails on one member counts in errors …" |
| m11 | The twin's lifetime floor lowers a longer lifetime (`p > 0` instead of `p > 0 && p < floor`) | 3 failed | "no Task 2 row lowers a lifetime: 5-day keys keep 5 days …"; Task 1's "… a lifetime is raised, never lowered"; "invoice.paid stores the invoice id, the amount paid and the currency …" |
| m11L | The Lua script alone lowers a longer lifetime (drift) | Lua run 1 failed | "a lifetime is raised, never lowered: a 5-day key keeps 5 days" |
| m12 | teardown-result writes `torn_down` for every word | 3 failed | "refused on a tearing_down sign-up stores the word, stays tearing_down and is flagged …"; the same for failed; "a refused or failed result sends no removed mail …" |
| m39 | handBack's from-set without held | 3 failed | "a 3DS payment confirmed during the void hands back …"; "a payment confirmed at the last second never shows as expired"; "confirmed at the last minute …" |
| m40 | The mail step's error thrown through | 1 failed | "a failed mail still dispatches the delete" |
| m41 | `recordSetupInRedis` sets the lifetime unconditionally | 1 failed | "a redelivery never lowers the signup lifetime: a 72 h key keeps 72 h" |
| mAbort | `runStop` calls the dispatch without the lease's signal | 3 failed | "the app delete gets the lease's abort signal, aborted at DISPATCH_TIMEOUT_MS (15 s)"; the two tests that check the dispatch arguments |
| mAbortGH | `dispatchTeardownWorkflow` leaves the signal out of the fetch init | 1 failed | "hands the abort signal to fetch …" |

### Deviations (Task 2)

1. **[Rule 3] `tests/unit/capacity.test.ts` is outside Task 2's file list.** Two of its tests called `stopProvision` on a building record. A stop now runs only from `failed` with two failures, from `declined`, or from a teardown under way (HIGH 3). Those two tests now seed `status: 'failed', failedAttempts: 2`. Their assertions are unchanged.
2. **Three RED/GREEN pairs, with one extra RED.** The held-step tests (`f1e96e1`) were committed RED before Pair B's GREEN. Pair B's GREEN (`0508071`) also brought in three pieces:
   - the status projection;
   - the `sweepTeardowns` runner change;
   - `onFirstInvoicePaid`'s activation of a ready, paid sign-up.
   The runner change broke existing tests that needed those pieces (the retry-stop status assertions and two cron-sweep tests), so those tests were their RED. As a result, the projection walk and the Codex 3 sweep test in `b253611` passed on arrival.
3. **More rows than the plan names.** The per-reason rows are named `tearingDownBuildFailed`, `tearingDownDeclined` and `tearingDownHeldExpired`. The added rows are `teardownStep`, `stopFinished`, `teardownProblem`, `teardownResult`, `flag`, `heldUntilBad` and `removedMailSent`. No `tearingDown` row for activation_failed exists yet; that is Task 6's.
4. **A new field, `removedMailDue`.** The CLEAR_INDEX guard grammar has no AND. Without the field, a held_expired sign-up that waits for the workflow could not be told apart from a `torn_down` one that is owed the mail. `tornDown` sets the field when the reason is held_expired and the mail has not gone. `removedMailSent` clears it.
5. **`tornDown` is now set for a build failure too**, together with `stopped`, so that "tornDown means every runner step ran" holds for every reason. The old test that expected it unset for build_failed now expects it set. A build-failure stop also ends `tearing_down`, not `failed`. The status reply still shows failed with `stopped`.
6. **A failed runner mail raises at the end of the run.** It does not return quietly. The steps after it still run, and the final flags wait until the mail is sent. The sweep counts the raise in errors.
7. **`TeardownCounts` gains `mailed`.** The cron-sweep zero constants and the teardown tests changed with it.
8. **A replayed failed callback resumes a build-failure stop.** `AFTER_READY` now covers `tearing_down`, so the callback handler calls `resumeStop` for `tearing_down` + build_failed. This keeps 23-38's "a replayed failed callback for attempt 2 finishes a stop that was cut short" working.
9. **`onFirstInvoicePaid` also makes one activation try for a ready sign-up that is paid and not activated.** `onPaid` after the hand-back depends on it, because handBack writes billing paid. A held or declined sign-up whose void is already done is flagged `paid_after_void` instead of being handed back.
10. **The held step decides under one lease but writes "paid" in a second one.** At the deadline the invoice read happens under the held step's lease. A paid invoice is then applied after that lease by `onFirstInvoicePaid`, which takes the lease again and applies `handBack` from held. The plan says "takes the paid transition". Both steps are guarded, so a webhook that lands between the two leases is harmless. The void-found-paid path (`expireHold`) hands back inside the held step's own lease, as planned.
11. **The `sweepStops` eight-status test** checks that the member left through the compare-and-remove script (an `eval` with the keys record and `sweep:stops`).

No CLAUDE.md rule needed a change. No package was added. No live Stripe, Resend, Upstash, QStash, GitHub or Coolify call was made, and teardown-instance.yml was not dispatched.

### Decisions (Task 2)

- reconcile:flags members are `{kind}:{sid}`, scored by when they were raised. `FLAG_KINDS` lists all ten kinds from the plan's hand-off.
- The `flag` row is run with op id `''` where "writes nothing else" is required. With no op id, the script writes no `lastOpId`, so the record is untouched.
- teardown-result is not fenced by the lifecycle lease. The workflow posts once, and a busy answer would lose the result. `tornDown` is atomic and runs only from `tearing_down`. The runner's late steps accept `torn_down`, so the race between the dispatch returning and the workflow reporting is safe.
- `recordSetupInRedis` leaves a signup key that has no lifetime as it is. Giving it one would lower an infinite lifetime.

### Hand-off to Task 3

- **Charge rows.** None of them names `tearing_down`, `torn_down`, `refunding` or `refunded`, and a table test checks it. Task 3's `CREATE_SCRIPT` and its new rows must keep that true. Add them to `CHARGE_ROWS` in lifecycle.test.ts's Task 2 describe.
- **`onFirstInvoicePaid` now branches on status first:** `tearing_down`/`torn_down`, then ready and paid, then held/declined (handBack), then ready and owed (markPaid). Task 3's adopt-before-retry changes belong in `charge` and `reconcile`; keep these branches.
- **Flags already exist.** `FLAG_KINDS` has `stripe_unclear`, `multiple_subscriptions` and `idempotency_mismatch`. Use `transition(…, 'flag', { kind, opId: '' }, lease)`, or the `step(run, 'flag', …)` helper in billing.ts.
- **`recordSetupInRedis`** now reads `pttl` (`SetupRedis` gained it). Task 3's one-step first writes for `checkout.session.completed` should keep the raise-only rule.
- **`lastOpId` is still one slot** (Task 1's note stands).
- **The provisioning dispatch has no abort signal.** `dispatchWorkflow` was left alone because Task 4's contract test reads its `callback_url:` literal. It is not called under the lifecycle lease.
- **Parity:** 59 vectors, one or more per Task 2 row. Add Task 3's rows as `tv(...)` vectors.
- **For Task 6:**
  - teardown-check's activation_failed row and `INDEX_RULES.teardown` already accept a refund teardown that carries a subscription.
  - `stopProvision` and `runStop` let a `tearing_down` record through whatever its subscription.
  - `runStop` sends no mail for activation_failed and does not reopen the invite.
  - Task 6 adds the `tearingDown` row for activation_failed and the refund mail.
- **For Task 7:** `projectStatus` (provision-handlers.ts) maps refunding, refunded and an activation_failed teardown to `ready`. Task 7 replaces those three mappings with the new screens.
- **For 23-21:**
  - new fields: `tearingDownAt`, `tornDownAt`, `removedMailDue`, `heldUntilBad` and `teardownApp`/`teardownAppAt` on `tearing_down`;
  - the `{kind}:{sid}` member format;
  - a `tearing_down` sign-up with `tornDown` true and no result leaves `sweep:teardown`, so the reconciliation row "tearing_down an hour after teardownDispatchedAt with no result" is the only place it shows.

### Residuals

- `sendHeldMail` still writes `heldMailSent` with a plain HSET. This is not a change of status, but if the record expired between the read and the write, the HSET would recreate it with that one field.
- `stopKey` (`provision:{sid}:stop`), the build lock, the promo hold, the in-flight count and the AI key are still plain writes to their own keys. They are not the record and not a sweep index.

### Threat flags

None new. No endpoint, auth path or file access was added. teardown-result (already bearer-checked) can now change a status, but only `tearing_down` → `torn_down`, through a guarded step. New log lines are fixed words with no id:
- `retry-stop: reconciling an unfinished <op>` (op is one of the fixed IntentOp words, else `step`);
- `retry-stop: mail not sent, the teardowns step retries it`;
- `retry-stop: code hold not released, it runs out on its own`;
- `teardown: held sign-up has no valid deadline; flagged for a person`;
- `teardown: held mail not sent, the next held step retries it`;
- `teardown: removed mail not sent, no address`;
- `billing: a payment on a voided sign-up; flagged for a person`.

## Task 3: Stripe duplicate protection (D3), the billingTries cap, a checkout.session.completed that leaves nothing behind

**Status:** done (2026-11-09). Onboarding `lane/phase-23`, 99847f9..5826b84, 6 commits, nothing pushed (push URL `no_push`).

**Baselines and end counts** (onboarding):

| Check | Start (99847f9) | End (5826b84) |
|-------|-----------------|---------------|
| `npx vitest run` | 49 files passed + 1 skipped; 2151 passed, 59 skipped | 49 files passed + 1 skipped; 2205 passed, 77 skipped |
| The plan's 6-file run (billing, lifecycle, provision-status, provision-trigger, create-checkout, stripe-webhook-invoice) | not run | 6 files, 368 passed |
| `npm run typecheck` | 16 `error TS` lines | 14 lines. The sorted diff against a fresh export of 99847f9 removes only the two `stripe-webhook.post.ts(48,11)` lines (`Type 'Redis' is not assignable to type 'RedisLike'`): provisioning.ts's narrower interface now fits. No new line. |
| `npm run build` | passes | passes (`RESULT: PASS`) |
| `npm run check:claims` | passes | `RESULT: PASS` |
| Lua parity (`LN_LUA_REDIS_CLI` set) | 59 vectors | 77 vectors, 77 passed, 0 skipped |

The skipped count rose from 59 to 77 because the 18 new parity vectors are skipped too when `LN_LUA_REDIS_CLI` is unset. Nothing else is skipped.

**Commits** (onboarding, RED before GREEN, three pairs):

| Step | Commit | What |
|------|--------|------|
| RED | `ef659ab` | Frozen price and coupon at checkout; the marker in the grammar; the `unclear`, `review` and `triesExhausted` rows; `CREATE_SCRIPT`; 18 parity vectors |
| GREEN | `143bc46` | lifecycle.ts grammar, rows and `CREATE_SCRIPT`; checkout.ts writes `priceId` and `couponId`; promo.ts `checkCode` returns `couponId` |
| RED | `3685185` | The idempotent Stripe double; one key per attempt; paged adopt; unclear and review; the cap; the frozen price; the marker adopt; no nudge for rejected or review |
| GREEN | `20a0f8e` | billing.ts `charge`, `reconcile`, `adopt`, `markPending`, `afterStripeError`, `classifyPayError`, the nudge; billing-wiring.ts drops the runtime price; provision-handlers.ts gates the two nudges |
| RED | `c1c48fd` | checkout.session.completed's first writes as one step |
| GREEN | `5826b84` | provisioning.ts on `createProvision` and the `dispatched` transition; idempotency.test.ts moved off the SET NX call |

### What was built

- **Frozen parameters (D3).** Checkout writes `priceId` (the price in force at checkout) and `couponId` (the promotion code's coupon, expanded or not) on `signup:{provisionId}`, beside `promoId`. The create reads only the frozen `priceId`. A sign-up with none is rejected (`billingError` no_price, the fixed line `billing: rejected (no_price)`) before any create. `BillingDeps` no longer has a `price`, and billing-wiring.ts no longer passes one. The create still applies the discount as `promotion_code: promoId`, not as the raw coupon (see Decisions).
- **Keys.** `subscribe:{provisionId}:{subscribeAttempt}` and `pay:{provisionId}:{payAttempt}`. The `charging` row writes both counters as 1, if empty, in the same step. No row and no code path advances either one. Only a person does (Q-attempt-advance, 23-21).
- **The dedupe marker.** `dedupe:{provisionId}` is a hash kept 30 days (`DEDUPE_SECONDS` 2592000). `CREATE_SCRIPT` makes it with `checkoutSession` and `createdAt`. `TRANSITION_SCRIPT` and its twin have a new ARGV section (`nDedupe, (field, value)...`) that writes to the marker only while it exists, and they leave its lifetime alone. So no transition can create a marker with no lifetime. `pendingSubscription` writes `subscriptionId` in the same step as the record. `paid` and `handBack` write `invoiceId`. Task 6 adds `refundId`.
- **Adopt before any retried create** (`adopt` in billing.ts). The run first looks at the subscription the marker names (`subscriptions.retrieve` with `latest_invoice` expanded). On a retried create, or on a foreign `subscribe` intent in `reconcile`, it then reads every page of the customer's subscriptions: `status` all, `limit` 100 (`ADOPT_PAGE_SIZE`), `data.latest_invoice` expanded, `starting_after` the last id, until `has_more` is not true. It keeps the subscriptions whose `metadata.provision_id` is this one:
  - one is adopted through `pendingSubscription`;
  - two or more give `review` with `multiple_subscriptions`. Nothing is created or paid.
  - none sets `run.listedEmpty`. The list is not repeated later in the same run.
- **Transient and unclear.** These are decided by `afterStripeError` and `markPending`.
  - **Transient:** a connection error, a 5xx, a rate limit, a 409 or `idempotency_key_in_use` (`classifyPayError` now checks these first), or a call past its deadline. The result is `pending`: the same key, `billingTries` plus one, and due again in a minute.
  - **Unclear:** a replayed stored error (`headers['idempotent-replayed'] === 'true'`, lowercase as the SDK hands it over, not a 409) in a run whose adopt list was empty. For a pay, the condition is a run that read the invoice open. The result is the `unclear` row: `unclearTries` and `billingTries` plus one, still pending, the same key. The third unclear outcome is the `review` row with `stripe_unclear`: `billing review`, out of `sweep:billing`, one flag, and no further Stripe call.
  - **Invalid:** a `StripeIdempotencyError` with 400 is rejected `invalid` and flagged `idempotency_mismatch` in the same step, with a fixed line. The `rejected` row takes an optional `flag`.
- **The cap.** `pending` and `unclear` are guarded by `billingTries` below 9. The tenth pending or unclear outcome is `triesExhausted`: `billing rejected`, `billingError tries`, out of `sweep:billing`, a `stripe_unclear` flag, and the fixed line `billing: rejected (tries)`. `BILLING_MAX_TRIES` (10) and `UNCLEAR_MAX_TRIES` (3) live in lifecycle.ts and are re-exported and used by billing.ts.
- **Invoice reads.** The read before a retried pay, and the read after an invalid pay, go through `classifyPayError`. A transient error is pending. An invalid request (`resource_missing`) is rejected. A paid invoice still takes the paid path.
- **Billing that waits for a person.** `billingStopped` (lifecycle.ts) covers `rejected` and `review`. `nudgeBilling` reads the record and takes no nudge key. The status read and a repeated ready do not nudge. `resumeBilling` skips before `reconcile`, so not even a foreign intent leads to a Stripe call. `chargeAtReady` skips. `onFirstInvoicePaid` skips. `BillingOutcome` gains `review`.
- **`CREATE_SCRIPT`.** Its KEYS are the record, the by-id map, the marker and the build lock, all declared. It validates the key types and ARGV first. Then:
  - a record whose `createOpId` is this op id answers `replayed` (the re-run after a lost reply);
  - a record, a marker or a build lock already there answers `exists:<which>` and writes nothing;
  - otherwise it writes all four keys, with lifetimes of 24 h, 30 days, 24 h and 1 h, and answers `created`.
  `createProvision` retries a thrown eval once with the same op id. It answers `created` or `exists` and raises on invalid. provisioning.ts calls it in place of the SET NX lock, the existing-state read, the by-id write, the hash write and the `expire`. The write after the dispatch is the `dispatched` transition. A Redis error before the step applies leaves nothing, so the webhook answers 5xx and Stripe's redelivery builds once. A redelivery after the record expired finds the marker and dispatches nothing.

**Acceptance greps** (comment lines excluded):

| Grep | File | Baseline | Now |
|------|------|----------|-----|
| `suffix` | billing.ts | 3 | 0 |
| `BILLING_MAX_TRIES` | billing.ts | 0 | 3 |
| `deps.price` | billing.ts | 1 | 0 |
| `nx: true, ex: 3600` | provisioning.ts | 1 | 0 |
| `CREATE_SCRIPT` | lifecycle.ts | 0 | 11 |
| `dedupe:` | lifecycle.ts | 0 | 7 |

### Behaviour bullets and their tests

| Behaviour | Test (file) |
|-----------|-------------|
| Frozen price and coupon at checkout | "writes priceId … and couponId …"; "an unexpanded coupon id is frozen as it is"; "no code: priceId is frozen …" (create-checkout) |
| The create uses only the frozen price; none fails closed | "a price change after checkout changes nothing …"; "a sign-up with no frozen priceId is rejected (no_price) …" (billing) |
| Keys stored on the hash, from 1 | "charging writes subscribeAttempt 1 and payAttempt 1 once …" (lifecycle); "creates the subscription once … subscribe:{provisionId}:{subscribeAttempt}, attempt 1"; "pays the first invoice once … pay:{provisionId}:{payAttempt}, attempt 1" (billing) |
| Adopt over every page; one adopted; several stop billing; none creates with the same key | "the match on page 2 is adopted …"; "two matches stop billing and flag …"; "two matches found by the next holder's reconcile also stop billing"; "a retried create with nothing to adopt uses the same key …" (billing) |
| The marker: written in the same step, adopted by retrieve, never created by a transition | "pendingSubscription writes the subscription id on the dedupe marker …"; "a transition never creates the marker …"; "paid and handBack write the invoice id on the marker" (lifecycle); "the record's pendingSubscriptionId lost and the marker intact …"; "the marker is filled by the run itself …" (billing) |
| Transient errors, including 409 / idempotency_key_in_use | "a StripeIdempotencyError with statusCode 409 … is transient …"; "classifyPayError: 409 or idempotency_key_in_use is pending …"; the existing outage tests (billing) |
| Unclear, and the flag at 3 | "the stored-500 sequence, tick by tick …"; "a run cut short after the stored 500 …" (billing); "unclear counts unclearTries and billingTries …"; "unclear is refused at the third …"; "review stops billing in one step …" (lifecycle) |
| The stored-500 sequence, tick by tick | "the stored-500 sequence, tick by tick: pending, unclear 1, unclear 2, unclear 3 flagged for a person; one key throughout, never advanced" (billing): tick 1 pending with `billingTries` 1; ticks 2 to 4 unclear 1, 2 and 3; tick 4 review and flag; tick 5 no Stripe call; the key set is only `subscribe:{pid}:1`; `billingTries` is 4 at the stop |
| An idempotency 400 is invalid and flagged | "a StripeIdempotencyError with statusCode 400 … is invalid …" (billing) |
| A run cut short after Stripe made the subscription | "a run cut short after Stripe made the subscription ends with one subscription …" (billing): the list hides it, and the same key's saved result is adopted |
| Pay: the invoice read first; no automatic advance; unclear | "pay: an unclear pay outcome follows the same rule …"; "pay: a paid invoice found by the read …" (billing) |
| An invoices.retrieve error through classifyPayError | "an invoices.retrieve error goes through classifyPayError …" (billing) |
| The cap of 10 | "the tenth unclear error rejects …" (billing); "pending counts until the cap …"; "triesExhausted is refused below the cap" (lifecycle) |
| No nudge, charge or resume for rejected or review | "billing %s: nudgeBilling takes no nudge key …" (billing); "a ready sign-up with billing %s: nudged …" (provision-status); "a repeated ready for a ready sign-up whose billing is %s nudges nothing" (provision-callback-auth); "billing %s: pending, unclear and charging are refused" (lifecycle) |
| checkout.session.completed in one step | "makes its first writes in one CREATE_SCRIPT step …"; "a failed first write leaves nothing, and the redelivery dispatches once"; "a redelivery after the record expired dispatches nothing …"; "two deliveries at once give one dispatch"; "a lost reply on the create step …"; "the provisioning write after the dispatch is the dispatched transition …" (provision-trigger); the CREATE_SCRIPT describe (lifecycle) |
| No charge row names a terminal state | `CHARGE_ROWS` gains `unclear`, `review` and `triesExhausted`; "no charge row names a terminal state …" passes (lifecycle) |

### Lua parity (mandatory, Q-lua)

Run as in Tasks 1 and 2. The container was the official `redis:7-alpine` (Redis 7.4.12), named `ln-lua-parity` and bound to `127.0.0.1:6390` only. No Upstash credentials were near it: `env | grep -ci upstash` printed 0. The command was `LN_LUA_REDIS_CLI="docker exec ln-lua-parity redis-cli -n 9" npx vitest run tests/unit/lifecycle-lua.test.ts --reporter=verbose`. The container was removed afterwards with `docker rm -f`; the image stays.

Result: **77 passed, 0 failed, 0 skipped.** These are the 59 earlier vectors, unchanged and all passing through the grown grammar, plus 18 new ones. The no-write check now also covers an `exists` reply. The new vectors:

```
 ✓ charging writes subscribeAttempt and payAttempt once
 ✓ pendingSubscription writes the subscription id on the dedupe marker in the same step
 ✓ pendingSubscription never creates a missing marker
 ✓ paid writes the invoice id on the marker
 ✓ a marker of the wrong type (a string) is invalid and writes nothing
 ✓ pending is refused at billingTries 9 (the cap)
 ✓ triesExhausted at billingTries 9: rejected, tries, out of sweep:billing, flagged
 ✓ unclear counts both counters and stays pending
 ✓ unclear is refused when unclearTries is not the one read
 ✓ review: billing review, flagged, out of sweep:billing, unclearTries 3
 ✓ review for several matches counts nothing
 ✓ pending is refused on billing review
 ✓ create: by-id, the first hash, the marker and the build lock, with their lifetimes
 ✓ create: a record already there answers exists and writes nothing
 ✓ create: the marker alone (the record expired) answers exists and writes nothing
 ✓ create: a re-run with the same op id answers replayed and writes nothing
 ✓ create: a wrong-type marker is invalid and writes nothing
 ✓ create: a wrong-type by-id is invalid and writes nothing
 Test Files  1 passed (1)
      Tests  77 passed (77)
```

### Mutation proofs

A script applied each mutant, ran the seven Task 3 test files (or the parity file for m46L, with `LN_LUA_REDIS_CLI` set), and restored the file with `git checkout -- <file>`. After every one, `git status --porcelain` for the mutated files was empty. Every named test the plan asks for fails under its mutant.

| Id | Mutant | Result | Failing tests (the plan's named one first) |
|----|--------|--------|-----------------|
| m13 | A new key on every try (a random suffix on the subscribe key) | 8 failed | "a run cut short after Stripe made the subscription ends with one subscription …"; the stored-500 sequence; the 409 test; the cap test; the two key-literal tests; "a run cut short after the stored 500 …"; the intent-order test |
| m14 | No list before a retried create (`adopt` never lists) | 9 failed | "an unclear create error then a retry adopts the subscription …"; the stored-500 sequence; "a run cut short after the stored 500 …"; page 2; both two-match tests; the Stripe-outage tracer; the foreign subscribe intent; "every Stripe call under the lease carries …" |
| m15 | No cap (`markPending`'s cap branch never taken) | 1 failed | "the tenth unclear error rejects …" |
| m16 | The create step split: the build lock taken by its own SET NX before the step, and the step no longer checks or writes it | 7 failed | "a failed first write leaves nothing, and the redelivery dispatches once"; "makes its first writes in one CREATE_SCRIPT step …"; "a redelivery after the record expired …"; four CREATE_SCRIPT describe tests |
| m42 | The attempt advanced after a replayed 500 and an empty list (`subscribeAttempt` plus one on unclear) | 1 failed | "the stored-500 sequence, tick by tick …" |
| m43 | Only the first page listed | 1 failed | "the match on page 2 is adopted …" |
| m44 | The first of two matches adopted | 2 failed | "two matches stop billing and flag …"; "two matches found by the next holder's reconcile also stop billing" |
| m45 | The create using the runtime price (`deps.price` before the frozen one) | 1 failed | "a price change after checkout changes nothing …" |
| m46 | CREATE_SCRIPT and its twin ignoring the marker | 2 failed | "a redelivery after the record expired dispatches nothing …"; "the record expired but the marker is there …" |
| m46L | The Lua CREATE_SCRIPT alone ignoring the marker (drift) | Lua run 1 failed | "create: the marker alone (the record expired) answers exists and writes nothing" |

### Deviations (Task 3)

1. **[Rule 3] promo.ts and promo.test.ts.** These files are outside Task 3's list. `checkCode` returned no coupon id, so it now returns `couponId` (`couponIdOf`: an expanded coupon's id, or the id as given; empty when there is none). Its four `toEqual` expectations gained `couponId`, and one case with an expanded coupon id was added.
2. **[Rule 3] idempotency.test.ts.** This file is outside the list. Its four Phase-15 tests asserted the `set(lock, 'locked', { nx: true, ex: 3600 })` call that the plan removes. They now check the same four properties on FakeRedis: one dispatch per session, nothing written on a second call, separate sessions independent, and a lock of 3600 s.
3. **[Rule 3] Test seeds and deps outside the list.** These are cron-sweep.test.ts, teardown.test.ts, billing-mail.test.ts and provision-callback-auth.test.ts. Every sign-up seed that reaches a create now carries the frozen `priceId`. The fail-closed rule would otherwise reject it with no_price. The `price:` entry is gone from every `BillingDeps` literal. provision-callback-auth.test.ts gained the repeated-ready nudge test, because that call site lives there.
4. **[Rule 1] `resumeBilling` skips rejected or review before `reconcile`.** Tick 5 of the stored-500 test caught this. A sign-up in review that still held its foreign subscribe intent went into `reconcile`, which listed subscriptions again: a Stripe call on a sign-up that waits for a person.
5. **More rows than the plan names.** The plan says "the pending, unclear, review and rejected rows". The rows are `unclear`, `review` (with a `kind` of multiple_subscriptions or stripe_unclear; with `unclearTries` given it counts both counters) and `triesExhausted`. `rejected` gains an optional `flag`. `pending` gains the guards billing not review and `billingTries` below 9. `unclear` and `review` compare-and-set `unclearTries` against the value the caller read (two numeric guards, `ge` and `le`), because the grammar has one counter per step and `billingTries` takes it.
6. **The tries cap is flagged `stripe_unclear`.** No new flag kind was added. The plan's ten kinds have none for the cap, and the runbook step is the same: a person checks Stripe, then adopts or advances. The record tells the two apart (`billingError` tries vs stripe_unclear).
7. **`CREATE_SCRIPT` also answers exists on a build lock already there,** not only on a record or a marker. It also stores `createOpId`, so the one retry after a lost reply answers `replayed` and still dispatches once.
8. **The 409 test's error doubles.** The SDK's `StripeIdempotencyError` is built with `statusCode` 409 and `code` idempotency_key_in_use. The real 409 may arrive as another class, so `classifyPayError` checks the status and code before the class.
9. The date in one RED test was wrong (2026-11-08 for `1794225600000`, which is 2026-11-09T12:00Z). It was fixed in GREEN `143bc46`, not in a separate commit.

No CLAUDE.md rule needed a change. No package was added. No live Stripe, Resend, Upstash, QStash, GitHub or Coolify call was made.

### Decisions (Task 3)

- **The create keeps `discounts: [{ promotion_code: promoId }]`.** Passing the frozen coupon directly would bypass the promotion code's `max_redemptions` and `times_redeemed` accounting and the invite binding that `checkCode` enforces. `couponId` is frozen as a record for 23-21 and 23-22.
- **The marker's lifetime is set only by `CREATE_SCRIPT`.** Transitions write to an existing marker and never touch its lifetime. A marker that is missing, for example on a record made before Task 3, is not created. The record then still has `pendingSubscriptionId`, and the list adopt still runs.
- **A marker that names a subscription Stripe says is missing** (`retrieve` invalid) is billing rejected `invalid`. It is not created again.
- **"Unclear" needs a list or invoice read in the same run that found nothing.** Every real retry has one: a foreign intent's `reconcile`, or a retried create or pay. A replay with no such read stays plain pending.
- **An invoice.paid on a sign-up in billing review is skipped,** as for rejected. With two subscriptions, a payment is exactly what a person must resolve.
- **A missing subdomain in the session metadata makes `CREATE_SCRIPT` invalid,** so the webhook answers 5xx. Before, the hash was written with no subdomain. Checkout always sets it.

### Hand-off to Task 6

- **The marker's `refundId` slot.** `dedupe:{provisionId}` is a hash at `KEYS[11]` of every transition. Put `dedupe: { refundId }` in the refund row's spec. It is written only while the marker exists. The `refund` IntentOp already exists.
- **`billing review` is a new value every charge path respects.** `billingStopped()` in lifecycle.ts covers rejected and review. Task 6's probe, refund and `siteNeverAnswered` gates should use it too, and a sign-up in review must never be refunded or torn down automatically. It waits for a person.
- **Remaining FLAG_KINDS.** `multiple_subscriptions`, `stripe_unclear` and `idempotency_mismatch` are now raised. Task 6 raises `site_never_answered`, `refund_problem`, `refund_started` and `late_activation`.
- **Parity.** 77 vectors. Add Task 6's rows as `tv(...)` vectors. An `exists` reply is in the no-write regex now.
- **`CHARGE_ROWS`** has 14 rows. Task 6's refund rows must not appear in any charge row's from-set, and the table test checks that.
- **`BillingStripe.subscriptions.retrieve` is required** (D3's marker adopt). Any new Stripe double that reaches `charge` needs it.
- **`adopt()` and `afterStripeError()` in billing.ts** are reusable if the refund path needs the same transient / unclear / invalid split (for example `refunds.create` under `refund:{provisionId}`).

### Hand-offs for 23-21 and 23-22 (new from Task 3)

- **23-21:**
  - the fields `subscribeAttempt`, `payAttempt`, `unclearTries`, `createOpId`, and `billingError` values no_price, unclear, tries, multiple_subscriptions and stripe_unclear;
  - `priceId` and `couponId` on `signup:`;
  - `dedupe:{provisionId}` (30 days: checkoutSession, createdAt, subscriptionId, invoiceId);
  - a `billing review` row and a `billing rejected (tries)` row, both flagged in `reconcile:flags` (`stripe_unclear:{sid}` or `multiple_subscriptions:{sid}`; an idempotency 400 is `idempotency_mismatch:{sid}` with billing rejected invalid);
  - the runbook step for stripe_unclear and the tries cap (Q-attempt-advance): check Stripe; adopt the subscription found by writing `pendingSubscriptionId`, or advance `subscribeAttempt` / `payAttempt`; then set `billing` back to pending and re-add the sign-up to `sweep:billing`;
  - the reconciliation row "triggered with no githubRunId after 15 minutes", for a process that died between the create step and the dispatch.
- **23-22:**
  - run `CREATE_SCRIPT` on Upstash first (4 keys across the record, the by-id map, the marker and the build lock);
  - check `subscriptions.list` paging (`starting_after`, `has_more`) and `subscriptions.retrieve` with `expand: ['latest_invoice']` in test mode;
  - confirm the `idempotent-replayed` header on a replayed stored error, and what class and status a concurrent same-key request returns.

### Threat flags

None new. No endpoint, auth path or file access was added. The marker holds Stripe ids only (no email). The new log lines are fixed words with no id:
- `billing: rejected (no_price)`, `billing: rejected (tries)`;
- `billing: Stripe outcome unclear, the same key is tried again`;
- `billing: Stripe outcome unclear, flagged for a person`;
- `billing: several subscriptions carry this provision id, flagged for a person`;
- `billing: the idempotency key was used with other parameters, flagged for a person`;
- `lifecycle: create could not apply (invalid: <why>)`.

## Task 4: provision-instance.yml trusts only the pinned sign-up origin

**Status:** done (2026-11-09). fresh3 `main`, files `.github/workflows/provision-instance.yml` and `scripts/ops/tests/provision-workflow.test.sh`. `fake-curl.py` is unchanged: no new check needed it.

| Step | Commit | Message |
|------|--------|---------|
| RED | `7b0712cd` | test(23-43): provision-instance.yml trusts only the pinned sign-up origin (RED) |
| GREEN | `7ffdbe61` | fix(23-43): provision-instance.yml trusts only the pinned sign-up origin |

**Test counts:**
- `provision-workflow.test.sh`: 206 passed at the start. RED: 211 passed, 38 failed (43 new checks). GREEN: 249 passed, 0 failed.
- `teardown-workflow.test.sh`: 124 passed at the start and 124 passed at the end, unchanged.

**What changed in the workflow:**
- A top-level `env: SIGNUP_ORIGIN: https://localnodes.xyz`, the same literal as `teardown-instance.yml`. The header comment says why it is pinned, in the words of teardown's comment. The `callback_url` input description now says the value must be exactly that origin.
- "Validate inputs" checks the sign-up fields first (provision_id, attempt), then the callback_url. A non-empty callback_url, or any sign-up run, must pass the https check and then equal `SIGNUP_ORIGIN` as a whole string. Otherwise the step writes `FAIL_REASON=invalid_request` and exits 1 before any request. `REPORT_OK=true` is written only after that compare, and only on a sign-up run. The subdomain and image_tag checks come after it. So a sign-up refused for its subdomain is still reported to the sign-up app, as it was before, but a foreign host never is.
- The manifest fetch, the manifest ack, both status notifications and the failure notice all go to `$SIGNUP_ORIGIN`. `CALLBACK_URL_INPUT` is gone from those five steps' `env:` and is now only in "Validate inputs".
- "Configure environment variables" writes `PROVISION_CALLBACK_URL` only when `PROVISION_ID_INPUT` is set, and always as `$SIGNUP_ORIGIN`. The manifest ack depends only on the provision id. A manual run never gets `PROVISION_CALLBACK_URL`.
- "Notify status - failed" checks `REPORT_OK` on the first line of its script. Without it, the step prints one line and exits 0, before any token is derived or masked (review round 1, Argon LOW).

**Acceptance greps** (baseline, then after the fix):
- `grep -c 'SIGNUP_ORIGIN: https://localnodes.xyz'`: 0, then 1.
- `grep -vE '^\s*#' | grep -c 'curl.*\$CALLBACK_URL_INPUT'`: 5, then 0.
- `grep -vE '^\s*#' | grep -c 'update_env "PROVISION_CALLBACK_URL" "\$CALLBACK_URL_INPUT"'`: 1, then 0.

**New checks in `provision-workflow.test.sh`:**
- The harness passes `SIGNUP_ORIGIN=https://cb.test` to every step, so the fake's host stands in for the pin. Teardown's harness does the same.
- Ten refused values go through "Validate inputs": foreign host, suffix (`cb.test.evil.test`), ends-with (`evilcb.test`), subdomain, `:8443`, `:443`, userinfo, trailing dot, upper case and `http`. Each one is refused as invalid_request, with no request, no `REPORT_OK` and no mask line. Its GITHUB_ENV is then fed to "Notify status - failed", with the secret set and no manifest token. That step must send nothing and derive no token.
- The pin itself passes and sets `REPORT_OK`. A sign-up refused for its subdomain still gets `REPORT_OK`. A refused provision_id does not. A manual run naming a foreign callback_url is refused. A manual run with neither field passes as before.
- The manifest fetch, the ack, both status notifications and the failure notice are each run with `CALLBACK_URL_INPUT=https://evil.test` in the environment. Every request still goes to cb.test, and nothing goes to evil.test.
- `PROVISION_CALLBACK_URL` is the pin on a sign-up run. That holds whether the environment carries a foreign callback_url or none. A manual run never gets it.
- The `REPORT_OK` check is the first line of the failure notice's script, before any `openssl` or `add-mask` line.
- Static checks:
  - `SIGNUP_ORIGIN` is a top-level literal, not job-level.
  - No curl line names `$CALLBACK_URL_INPUT`.
  - With continuation lines joined, every sign-up app curl goes through `$SIGNUP_ORIGIN/api/`.
  - No step but "Validate inputs" has `inputs.callback_url` in its `env:`.
  - `PROVISION_CALLBACK_URL` is written from `$SIGNUP_ORIGIN` and never from the input.
- Contract:
  - `SIGNUP_ORIGIN` must equal `teardown-instance.yml`'s.
  - It must also equal the one `callback_url:` literal inside `dispatchWorkflow(` in `${ONBOARDING_DIR:-../localnodes-onboarding}/server/utils/github.ts`. The trailing parenthesis keeps `dispatchTeardownWorkflow` from matching.
  - A missing checkout fails the check; it is never skipped.

**Mutation proofs.** Each mutant is a scratch copy run with `WF=`. The copies sit in a scratch tree with `html` symlinked, so the `INSTALL_PHP` check resolves. The committed workflow was never edited for a mutant. An unmutated control copy in the same tree gave 249 passed, 0 failed.

| Id | Mutant | Result | Failing checks |
|----|--------|--------|----------------|
| m17 | The pin compare removed (`if false`) | 232/17 | "callback_url X is refused as invalid_request before any request, with no REPORT_OK and no mask line" for the 8 values only the pin refuses: foreign host, suffix, ends-with, subdomain, :8443, :443, trailing dot, upper case. The paired "a refused callback_url gets no failure notice" check for each of them. "a manual run naming a foreign callback_url is refused too". Userinfo and `http` stay refused by the https check, as expected. |
| m18 | The manifest curl left on `$CALLBACK_URL_INPUT` (input back in that step's env) | 245/4 | "the manifest is read from the pinned origin even when the environment holds another callback_url"; "no curl line names the callback_url input"; "every request to the sign-up app goes to $SIGNUP_ORIGIN"; "the callback_url input is in no step's env but Validate inputs" |
| m19 | A scratch `github.ts` with `callback_url: 'https://evil.example'`, named by `ONBOARDING_DIR` | 248/1 | "contract: the pinned origin equals the callback_url the onboarding dispatcher sends". Also run with `ONBOARDING_DIR` pointing at a missing directory: 248/1, the same check fails and is not skipped. |
| m20 | The failure notice posting to `$CALLBACK_URL_INPUT` (input back in its env) | 245/4 | "the failure notice posts to the pinned origin even when the environment holds another callback_url"; "no curl line names the callback_url input"; "every request to the sign-up app goes to $SIGNUP_ORIGIN"; "the callback_url input is in no step's env but Validate inputs" |
| m47 | The token derived and masked before the `REPORT_OK` check in the failure notice | 237/12 | "a refused callback_url gets no failure notice: nothing sent anywhere, no token derived (no mask line)" for all 10 refused values; "without REPORT_OK the failure notice derives no token (no mask line) and sends nothing"; "the REPORT_OK check is the first line of its script" |
| m48 | `PROVISION_CALLBACK_URL` written from `$CALLBACK_URL_INPUT` (input back in that step's env) | 245/4 | "a sign-up run writes PROVISION_CALLBACK_URL from the pin, never from the raw callback_url input"; "a sign-up run gets PROVISION_CALLBACK_URL and the ack from the pin even with no callback_url in its environment"; "the callback_url input is in no step's env but Validate inputs"; "PROVISION_CALLBACK_URL is never written from the input" |

**Deviations (Task 4):**
1. **m20's failing check differs from the plan's label.** The plan expected "a refused callback_url gets no failure notice" to fail under m20. It does not. The `REPORT_OK` gate runs first, so a refused run never reaches the post, whatever its target. m20 is caught by the dynamic check "the failure notice posts to the pinned origin even when the environment holds another callback_url" and by three static checks. Those are recorded above.
2. **[Rule 2] A manual run that names a callback_url must also name the pin.** The plan pins "a non-empty callback_url". Before the fix, a manual run (no provision_id) never checked callback_url at all. It is now compared too, so no run can carry a foreign origin.
3. **[Rule 1] The sign-up checks moved ahead of the subdomain and image_tag checks.** `REPORT_OK` is written after the pin compare. If those checks had stayed first, a sign-up refused for its subdomain would have lost its failure notice. Before this task it got one, because the notice derived a token for any failure. The order change keeps that report and gives a foreign host nothing. A check covers it: "a sign-up run refused for its subdomain is still reported".
4. **The `if:` conditions on the three Notify steps still name `inputs.callback_url`.** That is unchanged on purpose. An `if:` expression is not a request, and after the pin compare a sign-up run's callback_url can only be the pin.

## Task 5: fresh3 hardening (one welcome mail under overlapping activate calls, the PROVISION pair, bounded teardown curls, teardown-check asked again)

**Status:** done (2026-11-09). fresh3 `main`. Files: `html/modules/custom/localnodes_platform/src/OrganizerActivation.php`, `localnodes_platform.services.yml`, `src/Controller/ActivationController.php`, `tests/src/Kernel/OrganizerActivationTest.php`, `tests/src/Functional/ActivateRouteTest.php`, `docker/entrypoint.sh`, `scripts/ops/tests/install-resume.test.sh`, `.github/workflows/teardown-instance.yml`, `scripts/ops/tests/teardown-workflow.test.sh`, `scripts/ops/tests/fake-coolify-teardown.py`. No `config/install` file changed (see the mail transport finding).

| Part | Step | Commit | Message |
|------|------|--------|---------|
| entrypoint | RED | `1fb3a22f` | test(23-43): the entrypoint refuses a partial PROVISION_ID / PROVISION_CALLBACK_TOKEN pair (RED) |
| teardown | RED | `97691ef1` | test(23-43): teardown-instance.yml bounds every curl and asks teardown-check again before the DELETE (RED) |
| entrypoint | GREEN | `e641d49c` | fix(23-43): the entrypoint refuses a partial PROVISION_ID / PROVISION_CALLBACK_TOKEN pair |
| teardown | GREEN | `a63b6bfb` | fix(23-43): teardown-instance.yml bounds every curl and asks teardown-check again before the DELETE |
| Drupal | RED | `d9bde62e` | test(23-43): two overlapping activate calls send one welcome mail (RED) |
| Drupal | GREEN | `37f33294` | fix(23-43): two overlapping activate calls send one welcome mail |
| Drupal | test | `07faa62e` | test(23-43): the re-entry test counts the mails before the nested call's answer |

**Test counts** (start, RED, end):
- `install-resume.test.sh`: 170 passed. RED: 184 passed, 17 failed. GREEN: 201 passed, 0 failed. Four old checks went: the 5d and 5m drop loops expected exit 0 with PROVISION_ID or PROVISION_CALLBACK_TOKEN missing. Those cases are now partial pairs in 5n. 35 checks are new.
- `teardown-workflow.test.sh`: 124 passed. RED: 123 passed, 9 failed. GREEN: 132 passed, 0 failed (8 new checks).
- `provision-workflow.test.sh`: 249 passed at the start and the end. `compose-env.test.sh`: 93 passed at the end.
- Kernel `OrganizerActivationTest|OrganizerWelcomeTest`: 19 tests OK at the start. RED: `OrganizerActivationTest` 12 tests, 4 failures. GREEN: 24 tests, 244 assertions, OK.
- Functional `ActivateRouteTest` (`PHPUNIT_MODE=web`): 5 tests, 303 assertions, OK at the start. RED, the new method only: 200 where 409 was expected. GREEN: 6 tests, 352 assertions, OK.
- Full `localnodes_platform/tests`: 207 tests (202 + 5 new kernel tests), 3015 assertions, 0 failures, 77 errors. All 77 errors are outside Task 5, in `CommunitySeedTest`, `OnlineOnlyCommunityTest`, `SolrIndexDirectlyTest` and `TopicTypesCommandTest`. Each fails with `Call to undefined function ai_search_install()` at `social_ai_indexing/tests/src/Kernel/GroupAccessKernelTestBase.php:141`. The lane's installed vendor has `drupal/ai` 1.4.11 and no `drupal/ai_search`, but `composer.lock` asks for `drupal/ai` 1.5.2 plus the standalone `drupal/ai_search` 1.3.0-alpha6. The 22.2 lock changes were never installed in this checkout. Task 5 makes no composer change, so this is reported, not fixed.

**Mail transport finding (the plan's first check).** The site's transport has no timeout of its own, and none can be set in `config/install`. So the lock is renewed right before the send, the plan's fallback.
- The transport is the `smtp` mailer_transport, made by `_localnodes_platform_configure_mailer()` in `localnodes_platform.install`. It is a `dsn` plugin transport (`smtps://…@smtp.resend.com:2465`, its real DSN set from `RESEND_API_KEY` in settings.php).
- symfony/mailer v6.4.49's `EsmtpTransportFactory` reads no timeout option from the DSN. It reads only verify_peer, peer_fingerprint, local_domain, max_per_second, restart_threshold and ping_threshold. So no `config/install` value can bound the send.
- `SocketStream::getTimeout()` falls back to PHP's `default_socket_timeout`: 60 in the DDEV web container. `docker/Dockerfile`'s `drupal.ini` does not override it, so the image keeps PHP's shipped 60. That 60 s bounds each socket step (the connect and each SMTP reply), not the whole send.
- So `OrganizerActivation` renews its lease (`acquire()` again on the held lock, which is the database backend's renewal path) right before the send. The send then gets a full 180 s, three times the per-step bound. A lease lost by then answers `busy` and sends no mail. The class comment says all of this.
- Residuals, named in the class comment: a send slower than the renewed lease, and Codex's SMTP window. In that window, a crash after the send but before the `organizer_mail_sent` write lets a later call send a second mail.

**What changed:**
- `OrganizerActivation`:
  - An instance flag `activating` is set on entry and cleared in `finally`. A call made while it is set answers `busy` at once. This is the same-process guard: the database lock renews for its own backend instead of refusing.
  - After the cheap `isActivated()` read, it takes the Drupal lock `localnodes_organizer_activate` with `LOCK_LEASE` = 180 s. If the lock is not taken, it answers `busy`, writes nothing and sends no mail.
  - Under the lock, `resetCache()` runs (guarded by `method_exists`). Then the activated, install-complete and mail-sent markers are read again, and the old order follows: unblock, mail, activated marker.
  - The lease is renewed before the send.
  - The lock is released in `finally`, after `mail_failed` and after a throw.
  - `busy` is added to the documented results.
- `localnodes_platform.services.yml` passes `@lock`. `ActivationController` maps `busy` to 409 `{"error":"busy"}` with `Cache-Control: no-store, private` and has a doc line for it. Every other reply is unchanged, and the bearer is still compared before the body is read. The functional test proves a wrong token gets 401 while the lock is held.
- `docker/entrypoint.sh` has a new section before "Callbacks to the sign-up app", ahead of install-state detection and every drush call. It stops when exactly one of PROVISION_ID and PROVISION_CALLBACK_TOKEN is non-empty. The run exits 1 and prints one fixed line that names the two variables and no value.
- `teardown-instance.yml`:
  - Every curl carries `--connect-timeout 10 --max-time 30`. The delete polls carry `--max-time 10`.
  - In "Delete the app and its volumes", right after the tag re-read and before the DELETE, the workflow sends GET `$SIGNUP_ORIGIN/api/teardown-check?provision_id=$PROVISION_ID` again with `$TOKEN` from GITHUB_ENV. Anything but HTTP 200 with `teardown == true` goes through `stop refused`.
  - The header's guard list gains item 3.
- `fake-coolify-teardown.py` records `--connect-timeout` and `--max-time` for every request (`flags.log`). It also gains the `check_flips` scenario (yes, then 409).

**New checks:**
- Kernel:
  - `register()` puts the real `DatabaseLockBackend` back in place of the kernel `NullLockBackend`.
  - `testBusyWhileAnotherOwnerHoldsTheLock`: a second backend holds the lock, so the call answers busy. The account stays blocked, with no mail and no marker. After the release, one call sends one mail, and the service has released its lock.
  - `testReentryWhileTheMailIsSendingAnswersBusy`: a mail collector calls `activate()` from inside the send. Exactly one welcome mail goes out, and the nested call answered busy.
  - `testMarkersAreReadAgainAfterTheLock`: a lock double writes ACTIVATED, then MAIL_SENT, then INSTALL_COMPLETE straight into the `state` key-value store while "waiting". The calls see `already`, then `activated` with no mail, then `activated` with one mail.
  - `testLostLeaseBeforeTheSendAnswersBusy`: both acquires use a 180 s lease, and the second one fails. The call answers busy with no mail and no marker.
  - `testWorksWithAStateDouble`.
- Functional: `testBusyWhileAnotherRequestHoldsTheLock`.
- install-resume 5n: partial pairs, missing or empty, on a fresh install, a resume and a redeploy, and with no organizer. Each case gives a non-zero exit, no drush call, no database check, no callback, no mail and the fixed line. The log holds no token, no provision id and no address. On a redeploy the activation state is not read. Both empty and both set behave as before. A static check puts the pair check before `$DRUSH status`.
- teardown:
  - The ok order is confirm, list, re-read, re-check, DELETE, poll, report, and both checks carry the bearer.
  - `check_flips` is refused: no DELETE, nothing deleted, result refused, the requests stop at the re-check, and the message carries the HTTP code only.
  - Every request in every scenario is swept for connect 10 and max 30 (max 10 on the polls).
  - Static checks: 7 curl lines, each with one `--max-time` and `--connect-timeout 10`. `grep -c -- --max-time` equals the non-comment curl lines. The re-check sits between the tag re-read and the DELETE.

**Acceptance greps** (baseline, then after):
- `LockBackendInterface` in OrganizerActivation.php: 0, then 2.
- `method_exists`: 0, then 1.
- `@lock` within 2 lines of the service id: 0, then 1.
- `'busy'` in ActivationController.php: 0, then 1.
- `--max-time`: 0 of 6 curl lines, then 7 of 7.
- Non-comment `api/teardown-check`: 1, then 2.

**Mutation proofs.** The PHP mutants were copied over `OrganizerActivation.php`, run with the kernel filter, and restored with `git checkout`. m23 was edited in place and restored with `git checkout`. m24 and m25 are scratch copies run with `WF=`, with an unmutated control copy giving 132/0. Both trees were clean afterwards.

| Id | Mutant | Result | Failing tests or checks |
|----|--------|--------|-------------------------|
| m21 | No lock and no re-entry flag | 4 failures | `testBusyWhileAnotherOwnerHoldsTheLock` ('activated' where 'busy' was expected: the held lock stopped nothing); `testReentryWhileTheMailIsSendingAnswersBusy` (a second welcome mail: "All emails have been checked", 1 left after reading one); `testMarkersAreReadAgainAfterTheLock`; `testLostLeaseBeforeTheSendAnswersBusy` |
| m22 | The markers read before the lock and not again (no `resetCache()`, no re-read of the activated marker) | 1 failure | `testMarkersAreReadAgainAfterTheLock` ('activated' and a mail where 'already' was expected) |
| m22b (extra) | Only `resetCache()` removed, the re-read kept | 1 failure | `testMarkersAreReadAgainAfterTheLock` (the re-read sees this request's stale cache) |
| m23 | The pair check removed (`if false`) | install-resume 185/16 | All 16 "partial pair, …" checks for the fresh install, empty value, redeploy, resume and no-organizer cases. With PROVISION_ID missing, a fresh install ran `organizer-welcome` and sent the welcome mail: an active organizer on an unpaid site |
| m24 | The second teardown-check removed | teardown 125/7 | the ok order; both checks carry the bearer; `check_flips` refused with no DELETE; its request list; its message; 7 curls with bounds; the re-check sits before the DELETE |
| m25 | `--max-time` dropped from the list curl | teardown 129/3 | "every curl in the file … carries one --max-time"; "grep -c -- --max-time equals the non-comment curl lines"; "every request had --connect-timeout 10 and --max-time 30" (the sweep names the list GET with `max=none` in every scenario) |
| m49 | The re-entry flag removed, the lock kept | 1 failure | `testReentryWhileTheMailIsSendingAnswersBusy`: two welcome mails ("All emails have been checked", 1 left), because the same-backend lock renewed instead of refusing |
| m50 | `resetCache()` called without the `method_exists` guard | 12 tests OK: **not killed** | An equivalent mutant on this core. `StateInterface` declares `resetCache()` on Drupal 10.6.3 (`core/lib/Drupal/Core/State/StateInterface.php:75`), so no `StateInterface` double can lack it, and `method_exists` is always TRUE. The guard stays (acceptance grep), and `testWorksWithAStateDouble` proves a non-core `StateInterface` works. A kill would need a constructor type wider than `StateInterface`, which would weaken the class for no gain. |

**Deviations (Task 5):**
1. **m50 not killed (equivalent mutant).** See the table. Argon's premise, that `StateInterface` lacks `resetCache()`, holds only before Drupal 10.3. This lane runs 10.6.3.
2. **The fallback was used for the mail timeout: the lease is renewed, nothing is set in `config/install`.** symfony/mailer 6.4's DSN takes no timeout option, and `default_socket_timeout` (60 s) bounds each socket step, not the whole send. A lost renewal answers `busy` before the send. `testLostLeaseBeforeTheSendAnswersBusy` covers it. That test is beyond the plan's list.
3. **[Rule 1] A harness fix in the GREEN commit.** In the 5n RED, `$(calls … | sed 's/^$/0/')` printed nothing when no drush call had been logged. The GREEN commit `e641d49c` changed it to `${n:-0}`. It was a test-only fix, and the behaviour under test did not change.
4. **The re-entry test reordered after GREEN (`07faa62e`).** At first, m49 and m21 failed on the nested call's answer before the mail count. The test now counts the mails first, so the proof shows the second welcome mail itself, as the plan describes.
5. **Hand-built services replace the container's service in the kernel tests.** The module's hook that skips core's "account activated" notice asks the container's `localnodes_platform.organizer_activation` whether it is unblocking. A hand-built instance with a double would otherwise let that notice out as a second mail.
6. **No test module for the re-entry.** symfony_mailer seals an email's processors after `initDone()`, so a collector cannot add a post-render callback. The test wraps the real email factory instead, and its `send()` calls `activate()` once before the real send.
7. **m22's killer differs from the plan's label.** The plan expected "the held-lock test" to fail under m22. It cannot: a lock that is simply held gives `busy` whether the markers were read before or after the lock, so `testBusyWhileAnotherOwnerHoldsTheLock` passes under m22. m22 is killed by `testMarkersAreReadAgainAfterTheLock`, whose lock double writes the markers while "waiting", as another process finishing the hand-over would.

**Hand-off:** 23-22's dry run should check the site's 409 `{"error":"busy"}` with two activate calls at once (already in the plan's hand-offs). The lane needs `composer install` before the full `localnodes_platform/tests` suite runs clean (see the test counts).

## Task 6: no charge before the site answers over HTTPS, and Tom's automatic full refund

**Status:** done (2026-11-09). Onboarding `lane/phase-23`, 5826b84..60a152a, 12 commits, nothing pushed (push URL `no_push`; no `vercel.json`). The orchestrator's addition (judgement call 3) came first, as its own RED/GREEN pair.

**Precondition:** met. `BILLING_MAX_TRIES` is in billing.ts (Task 3). `'busy'` is in fresh3's `ActivationController.php` (Task 5). P1 and P5 are approved in 23-UI-SPEC.md.

**Baselines and end counts** (onboarding):

| Check | Start (5826b84) | End (60a152a) |
|-------|-----------------|---------------|
| `npx vitest run` | 49 files passed + 1 skipped; 2205 passed, 77 skipped | 50 files passed + 1 skipped; 2312 passed, 104 skipped |
| The plan's 7-file run (refund, billing, teardown, cron-sweep, mail-copy, lifecycle, provision-status) | not run | 7 files, 580 passed |
| `npm run typecheck` | 14 `error TS` lines | 14 lines. Every one is in a file Task 6 did not touch (check-code, early-access, invite request and verify, the stripe-webhook route's `ClaimRedis` and `SetupRedis`, redis.ts). No new line. |
| `npm run build` | passes | passes (`RESULT: PASS`, no circular-dependency warning) |
| `npm run check:claims` | `RESULT: PASS` | `RESULT: PASS` |
| Lua parity (`LN_LUA_REDIS_CLI` set) | 77 vectors | 104 vectors, 104 passed, 0 skipped |

The skipped count rose from 77 to 104 because the 27 new parity vectors are skipped when `LN_LUA_REDIS_CLI` is unset. Nothing else is skipped.

**Commits** (onboarding, RED before GREEN):

| Step | Commit | What |
|------|--------|------|
| RED | `5477772` | Orchestrator addition: a skipped `invoice.paid` on billing review or rejected is recorded in `reconcile:flags` |
| GREEN | `53ec3c6` | `paymentRecorded` row, the `paid_in_review` kind, `recordPaidInReview`, the event id and time passed from `routeInvoiceEvent` |
| RED | `62af24f` | Task 6 rows and 27 parity vectors |
| GREEN | `f9dc1a4` | lifecycle.ts: the probe gate on `charging`, `siteAnswered`, `probeTry`, `siteNeverAnswered`, `readyAtMs`, `activationDeadline`, the refund rows, `lateActivation`, `INDEX_RULES.refund`; `activationGaveUp` and `parkBilling` retired |
| RED | `62ba486` | The probe, `siteNeverAnswered` on every path, the 24 h window replacing the 30-try cap |
| GREEN | `9608d89` | billing.ts `probeSite`, `probeGate`, `activationWindowPassed`, `noteLateActivation`; `billingWaits` in lifecycle.ts; provision-handlers.ts gates |
| RED | `daa8cb0` | The P1, P1 lateActivation and P5 mail rows, word for word |
| GREEN | `8b5621a` | mail-copy.ts `buildRefundMail` |
| RED | `36722c1` | refund.test.ts: the state table, kill after each step, races (a) to (d), lateActivation |
| GREEN | `d8d33bd` | refund.ts (new), sweepBilling's refund start and counts, the refunds step, runStop's `activation_failed` reason, `onFirstInvoicePaid`'s refund-case skip, teardown-check's `refundProblem` check, the `BillingStripe` refund calls |
| test | `9e2fe80` | teardown-check refuses `activation_failed` with a refund problem or only a pending refund id |
| refactor | `60a152a` | `refundKey(provisionId)` names `refund:${provisionId}` |

### What was built

- **The probe (billing.ts `probeSite`).** It sends a POST to `https://{subdomain}.localnodes.xyz/localnodes/activate`:
  - no Authorization header and an empty body;
  - the activation User-Agent and `redirect: 'manual'`;
  - one total deadline of `PROBE_TIMEOUT_MS`.

  It answers `answering` only for status 401 whose JSON body is exactly `{"error":"unauthorized"}`. Every other reply is `not_yet`: a 404, a 200, a redirect, a 5xx, a 403, a 401 with another body or no JSON, and a network error. Its log line names the HTTP status only.
- **The gate (billing.ts `probeGate`, called in `charge()` before the first Stripe call).** It runs only while `billing` and `siteAnsweredAt` are both empty, so a retried pay never probes.
  - If the site answers, `siteAnswered` writes `siteAnsweredAt` once (fields only) and the charge goes on in the same run.
  - If it does not, `probeTry` adds one to `probeTries`, puts the sign-up back in `sweep:billing` 60 s later, and the run answers `waiting` (a new `BillingOutcome`).
  - After `readyAtMs + PROBE_WINDOW_MS` (24 h), `siteNeverAnswered` runs instead. It writes `siteNeverAnswered`, removes the sign-up from `sweep:billing`, adds a `site_never_answered` flag and raises the lifetimes to 72 h. Nothing is charged or torn down, and the log line is fixed.
- **The Lua is the authority on the gate.** The `charging` row now requires `siteAnsweredAt` set and `siteNeverAnswered` not true. `charge()` stops with no Stripe call when `charging` is refused. Before this change it went on after a refused `charging`.
- **`billingWaits(state)`** (lifecycle.ts) covers billing rejected, billing review and `siteNeverAnswered`. These paths skip such a sign-up: `chargeAtReady`, `resumeBilling` (before its reconcile), `nudgeBilling`, the status read's nudge and a repeated ready.
- **The 24 h activation window.** `ACTIVATE_TRIES`, `activationGaveUp` and `parkBilling` are gone. `paid` and `handBack` write `activationDeadline = now + ACTIVATION_WINDOW_MS`, a number the `refunding` guard can read; `paidAt` is ISO text, which the numeric guards cannot read. `activationTry` has no cap. `activateOnce` answers `window` once the deadline has passed. At that point it makes no POST and no write, and the sign-up stays in `sweep:billing`. A status read past the window answers `skipped`.
- **`activateSite`** also answers `busy` on 409 `{"error":"busy"}` (Task 5's reply).
- **refund.ts (new).** It holds `refundAndTearDown`, `resumeRefund`, `sweepRefunds`, `refundDepsOf`, `refundOwed` and `refundKey`. Both entry points run under `withLifecycleLock`, and the steps follow the plan's behaviour list. The header comment quotes Tom's ruling, the D2 predicate and the state table, and says why only the QStash steps start or resume a refund.
  - **Step 1, the last activation try.** It writes an intent, checks the lease margin, then sends the POST.
    - A 200 `{activated: true}` applies `complete` and nothing is refunded.
    - A 409 busy clears the intent and answers `busy`.
    - Anything else applies `refunding` as the activate result: fenced and token-guarded, with the window, payment and activation guards in the row.
  - **Step 3, `stopRefund`.** `invoices.retrieve` comes first.
    - A record with no `invoiceId` first runs `subscriptions.retrieve(sub, {expand: ['latest_invoice']})`, then `refundInvoice` records the invoice id, the amount and the currency.
    - An `amount_paid` of 0 runs `refundZero` with no payment or refund call.
    - Otherwise `invoicePayments.list({invoice, status: 'paid'})` must give exactly one payment_intent. Then `refunds.retrieve` if a pending refund id is stored, else `refunds.list({payment_intent})`. Two or more refunds are a problem. One refund is judged. None leads to an intent, then `refunds.create({payment_intent, amount: amount_paid, metadata: {provision_id}}, {idempotencyKey: refund:{provisionId}})`.
    - **The D2 judge.** A refund on another payment_intent or in another currency is `mismatch`. An amount different from `amount_paid` is `partial`. Succeeded runs `refundSucceeded` (`refundId` on the record and the marker, plus `refundSucceededAt` and `refundDone`). Pending or requires_action runs `refundPending` (due 60 s later). Anything else is a `refundProblem` named by its status.
  - **Step 4, the cancel.** `subscriptions.cancel(sub, {invoice_now: false, prorate: false})` runs behind a cancel intent. On an error the subscription is read, and canceled or incomplete_expired counts as done. Then `refundCancelled` is set.
  - **Steps 5 and 6.** `refunded` runs, then `runStop` in the same lease.
  - **Resuming.** A foreign intent is cleared, and the steps reconcile by design: the refund step lists before it creates, and the cancel step reads after an error. An activate intent is cleared, and no activation POST is ever sent once the sign-up is refunding.
- **The refund rows (lifecycle.ts).** Each one carries its index ops, so the state table holds in the Lua.
  - `refunding` adds the sign-up to `sweep:refund` and a `refund_started` flag, and removes it from `sweep:billing`.
  - `refundInvoice`, `refundSucceeded`, `refundPending` (re-scored in `sweep:refund`) and `refundZero` keep the sign-up refunding.
  - `refundProblem` adds a `refund_problem` flag and removes the sign-up from `sweep:refund`. It is refused once `refundDone` is set.
  - `refundCancelled` needs `refundDone`.
  - `refunded` needs `refundDone`, `refundCancelled`, no problem and no activation. It keeps the sign-up in `sweep:refund`.
  - `tearingDownActivationFailed` runs from refunded. It removes the sign-up from `sweep:refund` and adds it to `sweep:teardown` in the same step.
  - `lateActivation` runs from refunding, refunded, tearing_down or torn_down, only for `activation_failed`. It writes the field and a `late_activation` flag and nothing else.
  - `INDEX_RULES.refund` keeps refunding and refunded members and drops any with a `refundProblem`.
  - `complete.from` is still `['ready']`.
- **lateActivation in practice.** Suppose a lost-lease run's activation POST returns 200 after the refund began. That run's `complete` is dropped, so `noteLateActivation` writes the `lateActivation` row without a fence (op id `''`). The run then ends as lost.
- **sweepBilling.** A member that is ready, paid, never activated, past its window and not waiting for a person goes to `refundAndTearDown`. Its outcome is counted as `refundStarted` or `refundBusy`; an `activated` outcome counts as `activated`. All other members go to `resumeBilling` as before.
- **`CRON_STEPS`** is now stops, held, billing, refunds, teardowns. The billing step gets `refundDepsOf(deps)`. `sweepRefunds` reads at most 50 due members of `sweep:refund` and counts `due`, `refunded`, `pending`, `problems`, `tornDown`, `busy`, `cleared` and `errors`.
- **retry-stop.ts `runStop` and the `activation_failed` reason.**
  - A refunded status passes the subscription guard. Its gate runs `tearingDownActivationFailed`.
  - The invite is reopened for unpaid reasons and for `activation_failed`. There is no void step: the invoice was paid and refunded.
  - `stopMailFor(reason, state)` reads the record again right before the mail step. For `activation_failed` it picks `buildRefundMail({lateActivation, refundZero})`, keyed `refund-mail-{provisionId}`.
  - retry-stop.ts stays in the sender list (mail-copy.test.ts's reply-to check passes).
- **mail-copy.ts `buildRefundMail`.** It builds P1, P1's lateActivation body (only "We've refunded your payment in full." plus "Try again") and P5 (`STOPPED_MAIL` itself), each word for word from 23-UI-SPEC.md.
- **billing.ts `onFirstInvoicePaid`.** On tearing_down or torn_down with `activation_failed` it answers `skipped`, with no `paid_after_void` flag: a redelivered invoice.paid on a refund case is not a payment on a voided invoice.
- **teardown.ts `teardownApproved`.** The `activation_failed` row also needs `refundProblem` empty. Task 2 had already added the row itself, so the plan's baseline of 0 for that grep was already 1.
- **`BillingStripe`** gains optional `subscriptions.cancel`, `invoicePayments.list`, `refunds.list`, `refunds.create` and `refunds.retrieve`, typed from stripe-node 20.4's `.d.ts` files. refund.ts throws `refund: stripe not wired` when one is missing. billing-wiring.ts needs no new code, because the real SDK has all five and the route's sweep deps already carry both wirings. A header comment there says so.

### Orchestrator addition (judgement call 3, 23-ORCH-INBOX.md answer of 2026-11-09)

An `invoice.paid` that `onFirstInvoicePaid` skips because billing waits for a person is now recorded.
- **What is written.** One `reconcile:flags` entry per event, `paid_in_review:{sid}:{eventId}:{invoiceId}:{amount}`, scored by the event's own `created` time in ms. It uses the `paymentRecorded` row with op id `''`, so the record itself is untouched.
- **Redeliveries.** The same event redelivered writes the same member with the same score, so it adds nothing. The test compares the whole store before and after.
- **Unsafe parts.** Each part is checked (`evt_…`, `in_…`, an integer amount). A part that fails becomes `-`, so a colon can never get into the member.
- **Tests.** `stripe-webhook-invoice.test.ts`, "invoice.paid on billing %s (%s): 200, skipped, and recorded in reconcile:flags with the event id, invoice id, amount and time; a redelivery adds nothing". It runs three cases through the real signed webhook: review with stripe_unclear, review with multiple_subscriptions, and rejected with tries. A parity vector covers `paymentRecorded`.
- **Mutation proof (mAdd).** With the `recordPaidInReview` call removed, 3 tests failed: all three cases above.
- **Judgement call.** The orchestrator asked for billing review. The record also covers billing rejected, through the same `billingStopped()` gate. A rejected sign-up (for example the tries cap, flagged `stripe_unclear`) also waits for a person, and a payment on it was dropped silently too.
- **Format.** The `paid_in_review` member extends the `{kind}:{sid}` format with a payload. 23-21 should parse the first two colon segments as kind and sid and treat the rest as the payload.

### Behaviour bullets and their tests

| Behaviour | Test (file) |
|-----------|-------------|
| The probe's request and its answers | "probeSite POSTs /localnodes/activate with no Authorization header …"; "a 404 from a site with no token is not an answer"; "%s is not an answer" (200, redirect, 503, a 401 with another body, a 401 that is not JSON, 403, a network error); "probeSite refuses a subdomain that is not a DNS label …" (billing) |
| No Stripe call until the site answers; `siteAnsweredAt` once; never again; a retried pay never probes | "nothing is charged before the site answers …"; "the first answer writes siteAnsweredAt …"; "a retried pay never probes" (billing); "charging is refused until the site answered the probe …", "siteAnswered …", "probeTry …" (lifecycle) |
| 24 h without an answer: flag, no charge, no delete; then every path skips; lifetimes 72 h | "no answer within 24 hours of readyAt …"; "after siteNeverAnswered, chargeAtReady, resumeBilling, the status read's nudge and a repeated ready all skip it …" (billing); "a repeated ready for a sign-up whose site never answered the probe …" (provision-callback-auth); "siteNeverAnswered: only 24 h after readyAtMs …", "siteNeverAnswered is refused …", "ready writes readyAtMs once …" (lifecycle) |
| The 30-try cap gone, retried until paidAt + 24 h | "the 30-try cap is gone …"; "23-43 Task 6: activation is tried past 30 tries while the 24 h window is open …" (billing); "activationTry has no try cap …", "the 30-try cap rows are gone …", "paid and handBack write activationDeadline …" (lifecycle) |
| The refund state table and its sweep indexes | the "Task 6 rows" describe (lifecycle): refunding, its refusals, refundSucceeded, refundPending, refundProblem, refundZero, refundInvoice, refunded, tearingDownActivationFailed, "CLEAR_INDEX keeps a refunding or refunded member …"; the parity vectors |
| Only the QStash billing step starts it; a status read never does | "succeeded in full, through the QStash billing step …"; "past the window a status read never starts the refund …"; "inside the 24 h window the billing step only tries to activate …"; "billing in review past the window is never refunded …" (refund) |
| The steps in order, the refund for exactly amount_paid, the cancel params, refunded, the runner | "succeeded in full, through the QStash billing step …" (refund) |
| stopRefund: invoice first, zero, payment intent, list before create, the key | "a zero invoice makes no payment or refund call …"; "a record missing invoiceId recovers it …"; "a refund already there for this payment, succeeded in full, is adopted …"; "a retried refund refunds once …" (refund) |
| D2: each refund state | succeeded in full (above); "a pending refund keeps refunding …"; "a %s refund is a problem for a person" (failed, canceled); "a partial refund is a problem …"; "two refunds for the payment: a problem …"; "a succeeded refund in %s is a problem" (currency, payment) (refund) |
| "In full", asserted against the captured amount | "succeeded in full …" (requested amount 4900 and returned amount 4900, against amount_paid 4900); "a partial refund is a problem: a refund answering 4800 for a 4900 payment …" (refund) |
| Kill after each step, resumed through `handleCronSweep` | "the run stopped right after %s (%s) is finished by the next cron runs": 6 points × throw and lost lease = 12 cases (refund) |
| Exactly one winner (a) to (d) | "(a) the site was activated but the reply was lost …"; "(b) the last try gets %s …" (a 503, a network error); "(c) an activation run holding the lease …"; "(d) many interleavings …" (refund) |
| lateActivation, with its reconcile:flags entry | "lateActivation: a 200 from an activation already in flight …" (refund); "lateActivation: on a refund state only …" (lifecycle) |
| The mail rows word for word | "the P1 Refund mail …", "the P1 Refund mail with lateActivation …", "the P5 Zero-charge pilot (the Stopped mail) …" row tests; "the refund mails (23-43 Task 6)" describe (mail-copy); "the one mail is the approved P1 mail, keyed refund-mail-{provisionId} …" (refund) |
| teardown-check's activation_failed row | "activation_failed in tearing_down with %s: %s" (now 6 cases, teardown) |
| The refunds step in `CRON_STEPS` | "CRON_STEPS is stops, held, billing, refunds, teardowns" (refund, cron-sweep, teardown) |
| The projection keeps refunding and refunded on ready until Task 7 | Task 2's "%s (%s) shows ready until Task 7 adds its screen" (provision-status), unchanged and passing |
| complete never reachable from refunding or later | "complete is never reachable from refunding or after …" (lifecycle); "complete is refused on refunding" (parity) |

Race (d) was checked once by hand with a temporary log line (not committed). Across its 24 rounds, the refund won 20 and the activation won 4. No round had both or neither.

### Lua parity (mandatory, Q-lua)

The setup matched Tasks 1 to 3: the official `redis:7-alpine` image (Redis 7.4.12), in a container named `ln-lua-parity`, bound to `127.0.0.1:6390` only. No Upstash credentials were near it (`env | grep -ci upstash` printed 0). The runs were waited on by PID, and the container was removed with `docker rm -f` after each run. The image stays.

The first two runs used the default forks pool: `LN_LUA_REDIS_CLI="docker exec ln-lua-parity redis-cli -n 9" npx vitest run tests/unit/lifecycle-lua.test.ts --reporter=verbose`. Each ended with 104 passed and 0 failed, but vitest also reported 1 unhandled error, `[vitest-worker]: Timeout calling "onTaskUpdate"`, and exited 1. The harness blocks the worker on synchronous `docker exec` calls, and with 104 vectors the file now runs for more than 60 s. This is a harness timeout, not a vector result.

The recorded run added `--pool=threads`, in a fresh container: **104 passed, 0 failed, 0 skipped, exit 0** (74.7 s). These are the 77 earlier vectors (unchanged, all passing) plus 27 new ones:

```
 ✓ paymentRecorded: one paid_in_review entry scored by the event time, the record untouched
 ✓ charging is refused before the site answered the probe
 ✓ ready writes readyAtMs once
 ✓ siteAnswered: fields only, once
 ✓ probeTry: probeTries plus one, due 60 s later
 ✓ siteNeverAnswered after 24 h: flagged, out of sweep:billing, 72 h
 ✓ siteNeverAnswered is refused before 24 h
 ✓ paid writes activationDeadline
 ✓ activationTry has no cap
 ✓ refunding after the window: activation_failed, refund_started, into sweep:refund, out of sweep:billing
 ✓ refunding is refused inside the window
 ✓ refunding is refused on an activated sign-up
 ✓ complete is refused on refunding
 ✓ refundSucceeded writes refundId on the record and the marker
 ✓ refundPending keeps refunding, due later
 ✓ refundProblem: flagged, out of sweep:refund
 ✓ refundSucceeded is refused after a refund problem
 ✓ refundZero marks the zero invoice done
 ✓ refundInvoice records the recovered invoice
 ✓ refundCancelled needs refundDone
 ✓ refunded needs refundDone and refundCancelled
 ✓ refunded is refused before the cancel
 ✓ tearingDownActivationFailed: out of sweep:refund, into sweep:teardown
 ✓ lateActivation: the flag and the field only
 ✓ lateActivation is refused on ready
 ✓ clear index: a refunding record keeps its sweep:refund member
 ✓ clear index: a refund problem leaves sweep:refund
 Test Files  1 passed (1)
      Tests  104 passed (104)
```

The Task 3 vector "charging writes subscribeAttempt and payAttempt once" now seeds `siteAnsweredAt`, because the row requires it.

### Mutation proofs

A script applied each mutant to the committed tree and ran nine files: refund, billing, teardown, cron-sweep, mail-copy, lifecycle, provision-status, provision-callback-auth and stripe-webhook-invoice. It then restored the mutated files with `git checkout -- <file>`. `git status --porcelain` was empty after every mutant. Each plan-named test fails under its mutant.

| Id | Mutant | Failed | The plan's named test, then the others |
|----|--------|--------|------------------------------------------|
| m26 | `charge()` without the probe gate (the `probeGate` call removed) | 5 | "nothing is charged before the site answers: …"; "the first answer writes siteAnsweredAt …"; "a retried pay never probes"; "no answer within 24 hours …"; "after siteNeverAnswered … all skip it" |
| m26b (extra) | m26 plus the `charging` row's `siteAnsweredAt` and `siteNeverAnswered` guards removed | 6 | the five above, plus "charging is refused until the site answered the probe …" |
| m27 | Any 4xx counts as answering | 5 | "a 404 from a site with no token is not an answer"; "a 403 is not an answer"; "a 401 with another body …"; "a 401 that is not JSON …"; "nothing is charged before the site answers …" |
| m28 | `complete.from` widened to refunding and every later refund state | 5 | "(b) the last try gets a 503 …"; "(b) … a network error …"; "complete is never reachable from refunding or after …"; Task 2's "no charge row names a terminal state …" and "nothing leaves tearing_down except to torn_down …" |
| m28a (extra) | `complete.from` with `refunding` only | 2 | "complete is never reachable from refunding or after …"; "no charge row names a terminal state …". Race (b) does **not** fail here (see deviation 4) |
| m29 | `refundAndTearDown` run outside the lock exclusion (it deletes the lifecycle lock before taking it) | 3 | "two runs at once give one refund: the second answers busy"; "(c) an activation run holding the lease …"; "sweepBilling counts … refundBusy" |
| m30 | teardown-check approves `activation_failed` before `refundSucceededAt` (only `activatedAt` checked) | 3 | "activation_failed in tearing_down with no refund recorded: 409"; "… only a refundId (pending)"; "… a refund recorded and a refund problem" |
| m31 | A refund key that carries a try number (`refund:{pid}:{n}`) | 2 | "a retried refund refunds once …"; "succeeded in full …" (the key literal) |
| m51 | A pending refund taken as succeeded | 1 | "a pending refund keeps refunding …" |
| m52 | The amount check removed | 1 | "a partial refund is a problem: a refund answering 4800 for a 4900 payment …" |
| m53 | `invoicePayments.list` called before `invoices.retrieve` | 1 | "a zero invoice makes no payment or refund call …" |
| m54 | The refunds step left out of `CRON_STEPS` | 24 | "the run stopped right after step 3, the refund (throw)" and "(lost)", plus steps 2, 4 and 5 in both modes, the step-list tests, the pending-poll and retried-refund tests, and the cron-sweep tests that compare the step set |
| m55 | The lateActivation mail uses the default P1 body | 3 | "the 'P1 Refund mail with lateActivation' mail … body, word for word"; "with lateActivation the mail never says the site was not set up"; "lateActivation: a 200 from an activation already in flight …" |
| mAdd | Orchestrator addition: the `recordPaidInReview` call removed | 3 | the three "invoice.paid on billing %s (%s): … recorded in reconcile:flags …" cases |

### Acceptance greps (onboarding)

- `test -f server/utils/refund.ts`: present (baseline absent).
- `grep -c 'refund:${provisionId}' server/utils/refund.ts` prints **0**: GNU grep reads that `$` as an anchor, so the pattern as written cannot match any line. With `grep -cF` (a fixed string) it prints **1**: `refundKey`'s template literal.
- Non-comment `ACTIVATE_TRIES` in billing.ts: 3 → 0.
- `probeSite` in billing.ts: 0 → 2.
- `refundAndTearDown` in billing.ts: 0 → 4.
- `name: 'refunds'` in cron-sweep.ts: 0 → 1.
- Non-comment `activation_failed` in teardown.ts: 1 (Task 2 had already added the row).
- `status === 'succeeded'` in refund.ts: 1.

### Deviations (Task 6)

1. **[Rule 1] `charge()` went on after a refused `charging` step.** It now stops with no Stripe call, so the row's Lua guards decide (m26b proves it).
2. **Numeric twins of two timestamps.** `readyAtMs` (from `ready` and `readyAfterProvisional`) and `activationDeadline` (from `paid` and `handBack`) are new fields. The numeric guards cannot read the ISO `readyAt` and `paidAt`. `activationWindowPassed` falls back to `paidAt + 24 h` when `activationDeadline` is missing.
3. **More rows than the plan names:** `probeTry`, `refundInvoice`, `refundPending`, `refundCancelled`, `refundZero` and `paymentRecorded`, plus the fields `refundDone`, `refundStatus`, `refundingAt` and `refundProblemAt`. The rows `activationGaveUp` and `parkBilling` are gone, so `CHARGE_ROWS` drops them. No refund row is a charge row, and a table test checks that.
4. **m28 is the widened from-set.** With `complete.from` widened to `refunding` alone (m28a), race (b) still passes: by the time (b) checks, the sign-up is `tearing_down`. Two lifecycle tests kill m28a ("complete is never reachable from refunding or after …" and the Task 2 charge-row table). Widening the from-set to refunding, refunded and tearing_down kills (b) as the plan names. Both results are recorded.
5. **[Rule 3] Seeds and count shapes outside Task 6's file list.** Every ready seed that reaches a create now carries `siteAnsweredAt`. These are in billing.test.ts (`seedReady` defaults it, and the probe tests clear it), lifecycle.test.ts (`seedWorld` and the Task 3 `charging` test), cron-sweep.test.ts, teardown.test.ts and the parity file. The callback key-list test in provision-callback-auth.test.ts gains `readyAtMs`, and a repeated-ready test for `siteNeverAnswered` was added there. `BILLING_ZERO` gains `refundStarted` and `refundBusy`, a `REFUNDS_ZERO` constant joins it, and the `CRON_STEPS` lists in cron-sweep.test.ts and teardown.test.ts gain `refunds`. stripe-webhook-invoice.test.ts holds the orchestrator addition's test.
6. **`BillingStripe`'s refund calls are optional,** so that no charge-only Stripe double has to grow them. refund.ts fails closed without them.
7. **`activateSite` takes `Pick<BillingDeps, 'fetch' | 'callbackSecret' | 'log'>`** and answers `busy` on 409 `{"error":"busy"}`. The plan's step 1 needs that distinction.
8. **`onFirstInvoicePaid` skips an `activation_failed` teardown** without the `paid_after_void` flag. Race (b) asserts that only the `refund_started` flag is there.
9. **The refund amount is passed explicitly** (`amount: amount_paid`), so that "requested equals captured" can be asserted. The plan's create parameters did not list it.
10. **Parity was recorded with `--pool=threads`.** The default forks pool hit a vitest RPC timeout on the longer file (see Lua parity). Every vector passed in all three runs.
11. **Race (d)** uses odd rounds that start inside the window, so status nudges and invoice.paid make activation tries too. On the third, sixth, ninth and so on of its rounds, a second activation POST answers 200.

No CLAUDE.md rule needed a change, and no package was added. No live call was made to Stripe, Resend, Upstash, QStash, GitHub or Coolify.

### Decisions (Task 6)

- **The refund asks Stripe for exactly `amount_paid`.** Stripe's default (refund what is left) could refund less after an earlier partial refund. With the amount explicit, D2's "equals captured" holds both on the request and on the reply.
- **A pending refund is polled with `refunds.retrieve`,** as the plan says, not re-listed. A second refund created by hand while one is pending would therefore be seen only by a person. The `refund_started` flag already puts every refund case in front of Tom.
- **`refundProblem` cannot be written once `refundDone` is set,** and `refundSucceeded`, `refunded` and `tearingDownActivationFailed` all need it empty. A problem and a success can never sit on the same record.
- **The busy answer clears the activate intent** (as its result) and writes nothing else. In race (c) the refund never takes the lock at all, so it writes nothing.
- **lateActivation is written unfenced** (op id `''`) by the stale runner that saw the 200. The row's from-set and guard keep it to refund cases, and it changes nothing but the field and the flag.
- **billing.ts and refund.ts import each other on purpose.** billing.ts needs `refundAndTearDown` and `refundOwed`; refund.ts needs `activateSite` and `activationWindowPassed`. The cycle is safe because neither module uses the other's exports while it is being loaded, only inside functions. `npm run build` gave no circular-dependency warning. Moving the activation call into a third module would break the cycle; it was left for review to decide.

### Hand-off to Task 7

- **`projectStatus`** (provision-handlers.ts) still maps three states to `ready`: refunding (including a `refundProblem`), refunded, and tearing_down or torn_down with `activation_failed`. Task 7 replaces those mappings:
  - refunding, and any refund problem: the P6 screen (`refunding`);
  - refunded, and tearing_down or torn_down with `activation_failed` and `refundSucceededAt` set: `refunded`, with `lateActivation` as stored;
  - tearing_down or torn_down with `activation_failed` and `refundZero` true: `failed` with `stopped` true (P5, the Stopped screen).
- **The truth fields.**
  - `refundSucceededAt` is set only by `refundSucceeded`, so only after D2's predicate passed.
  - `refundProblem` holds partial, mismatch, multiple, payment, failed, canceled, no_invoice or no_amount.
  - `lateActivation` is `'true'` or absent. `refundZero` is `'true'` or absent.
- **The P3 `noCapture` check.** A refund case always has `paidAt`, `subscriptionId`, billing paid and `amountPaid` (0 for a zero invoice). A zero invoice is therefore not "no capture" in the P3 sense, because it was paid at 0. It gets P5.
- **The refunding and refunded statuses never come from a site.** `CALLBACK_STATUSES` is unchanged.

### Hand-offs for 23-21, 23-22 and 23-23 (new from Task 6)

- **23-21:**
  - new fields: `readyAtMs`, `probeTries`, `siteAnsweredAt`, `siteNeverAnswered`, `activationDeadline`, `refundingAt`, `refundId`, `refundStatus`, `refundDone`, `refundSucceededAt`, `refundProblem`, `refundProblemAt`, `refundZero`, `refundCancelled`, `refundedAt` and `lateActivation`;
  - `refundId` is also on `dedupe:{provisionId}`;
  - new `reconcile:flags` kinds: `site_never_answered`, `refund_started` (one for every refund case, for Tom), `refund_problem`, `late_activation` and `paid_in_review` (`{kind}:{sid}:{eventId}:{invoiceId}:{amount}`; parse the first two segments);
  - the count lines: `billing … refundStarted refundBusy`, and the new `refunds due refunded pending problems tornDown busy cleared errors`;
  - a refund problem's runbook: check the payment in Stripe, finish the refund by hand, then set `refundDone` and `refundSucceededAt` and clear `refundProblem`, or decide otherwise. The record stays refunding with no sweep until then.
- **23-22 (dry run, in Stripe test mode):**
  - `invoicePayments.list({invoice, status: 'paid'})` returns `payment.payment_intent`;
  - `refunds.create` with an explicit amount and `refund:{provisionId}` answers the same refund on a replay;
  - a fresh refund is succeeded or pending;
  - `subscriptions.cancel` with `invoice_now: false` and `prorate: false` works on a paid subscription;
  - the probe's real 401 body, and the gap between ready and the first 401;
  - `paymentRecorded`'s member on Upstash.
- **23-23 (live rows):** a paid sign-up with `activationDeadline` moved back 24 hours. Expect one refund for the full amount, the subscription canceled, the app deleted, one P1 mail and the `refund_started` flag. Give each automated delete an OPS-DIAGNOSIS ledger row.
- **Orchestrator (open question):** a zero invoice whose site activated late gets the P5 Stopped mail, whose "We couldn't set up your site" is not true then. No approved wording covers zero plus lateActivation. P5 is kept, and the case is flagged twice (`refund_started` and `late_activation`).

### Threat flags

No new flags: no endpoint or auth path was added. The new Stripe calls (refunds, invoice payments, cancel) are the ones T-23-197, T-23-198 and T-23-209 already name. The new log lines are fixed words with no id:
- `billing: probe answered <status>`, `billing: probe not reached`, `billing: probe not attempted, the record is incomplete`;
- `billing: the site never answered the probe in 24 hours; flagged for a person`;
- `billing: the site activated after the refund began; flagged for a person`, `billing: a late activation could not be recorded`;
- `billing: a payment on a sign-up waiting for a person; recorded for the reconciliation`;
- `refund: a paid site was not handed over in 24 hours; refund started and flagged for a person`, `refund: refunded in full`, `refund: pending at Stripe, polled again`, `refund: not finished in full (<kind>); flagged for a person`, `refund: nothing was charged, nothing to refund`, `refund: refunded; the teardown follows`, `refund: the site activated on the last try; nothing refunded`, `refund: reconciling an unfinished <op>`.

A test checks that no session, provision, refund, payment intent, subscription or invoice id, and no email, appears in the logs.

## Task 7: the screens (removing, refunding, refunded), the P3 truth check, and orchestrator ruling (a)

**Status:** done (2026-11-09). Onboarding `lane/phase-23`, 60a152a..a7da5d0, 6 commits, nothing pushed (push URL `no_push`; no `vercel.json`). fresh3: the a11y specs and the twelve new records in one commit (below). Orchestrator ruling (a) on the free pilot that activates late came in mid-task from the coordinator and was built as its own RED/GREEN pair.

**Precondition:** met. `server/utils/refund.ts` is on the lane (Task 6). P1 to P6 are approved in 23-UI-SPEC.md "Billing copy additions for 23-43" (P6 as the orchestrator's rule C row of 2026-11-09). Port 3000 was free.

**Baselines and end counts** (onboarding):

| Check | Start (60a152a) | End (a7da5d0) |
|-------|-----------------|---------------|
| `npx vitest run` | 2312 passed, 104 skipped | 2391 passed, 108 skipped |
| `npm run typecheck` | 14 `error TS` lines | 14 lines, the same lines (diffed): check-code, early-access, invite request and verify, the stripe-webhook route's `ClaimRedis` and `SetupRedis`, redis.ts. No new line. |
| `npm run build` (`NUXT_LAUNCH_OPEN=true`) | passes | passes. 64 "Duplicated imports" warnings, none naming a symbol added here. |
| `npm run check:claims` | `RESULT: PASS` | `RESULT: PASS` |
| Lua parity (`LN_LUA_REDIS_CLI` set) | 104 vectors | 108 vectors, 108 passed, 0 failed, exit 0 |

The skipped count rose from 104 to 108: the four new parity vectors skip when `LN_LUA_REDIS_CLI` is unset. Nothing else is skipped.

**Commits** (onboarding, RED before GREEN):

| Step | Commit | What |
|------|--------|------|
| RED | `dd1a9d5` | provision-status and use-provisioning-status: removing, refunding, refunded, the P3 check with its P6/P2 fallback, P5 for a zero invoice, the words, polling, the mounted screens, branch order and titles |
| GREEN | `d677448` | shared/provisioning.ts, provision-handlers.ts (`projectStatus`, `refundScreen`, `noCapture`, `refundProven`), reason-copy.ts, useProvisioningStatus.ts, PaymentNotConfirmed.vue, PaymentRefunded.vue (new), success.vue |
| RED | `3890a8e` | Ruling (a): `keepLateActivation` row tests, the race both ways, the stale side, four parity vectors |
| GREEN | `df54bd1` | lifecycle.ts (`keepLateActivation`, `KEPT_STEPS`, `lateKeepable`, `keepIfLateZero`, the intent row's `mailAskedAt` and `dispatchAskedAt`), refund.ts, retry-stop.ts and billing.ts wiring |
| test | `c6ca437` | provision-callback-auth's pinned status list now holds twelve statuses (see deviation 2) |
| test | `a7da5d0` | Two ruling (a) tests the mutation proofs needed (see deviation 5) |

fresh3: `e06c7853` `test(23-43): a11y …` (specs, helpers and the twelve records).

### What was built

- **Status reply** (`handleProvisionStatus`, `projectStatus`). The allow-list stays explicit; each new key is only on the replies that need it.
  - A 3DS hold that ran out (`teardownReason` held_expired): `declined` with `heldExpired: true` plus three keys:
    - `removed`: true only in `torn_down`, the state the workflow's deleted or gone writes. `tearing_down` and a legacy `declined` record read as removing.
    - `noCapture`: true only with no `paidAt`, no `subscriptionId`, billing not `paid` and no `amountPaid` above 0. An `amountPaid` that is not a number counts as a capture.
    - `refundProven`: `refundSucceededAt` set and no `refundProblem`.
  - A declined card keeps the seven keys plus `heldExpired` only, as before.
  - A refund case (`refunding` or `refunded`, or `tearing_down`/`torn_down` with `activation_failed`):
    - every refund sub-step, including a pending refund and a refund problem: `refunding` (P6);
    - `refunded`, or its teardown, with `refundProven`: `refunded` (P2). A `refunding` record whose refund already succeeded still shows `refunding` until the refunded step;
    - `refunded` or its teardown without proof and without `refundZero` (guards make it unreachable): `refunding`, the waiting screen, never `refunded`;
    - `refundZero`: `failed` with `stopped: true`, `canRetry: false` (P5, the Stopped screen), once `stopCard` and `stopMail` are set. `stopped` is not stored for this reason (`stopFinished` sets it for a build failure only), so the reply sets it. Before those steps the reply is `ready` (the waiting screen), so a zero invoice never reads "we're refunding your payment" and the Stopped screen's "we've removed your saved card" and "we've emailed you" are true when it shows.
  - `refunding` and `refunded` replies add `lateActivation`.
  - `refunding` and `refunded` are in `PROVISION_STATUSES` and not in `CALLBACK_STATUSES`. The Task 2 test now checks that every projected status is a page status, for every lifecycle state and teardown reason.
- **Words** (reason-copy.ts): `removing` (P3), `refunding` (P6, with `lateAlert`) and `refunded` (P2, with `lateAlert`), word for word from 23-UI-SPEC.md, with a comment naming the rows.
- **PaymentNotConfirmed.vue**: props `removed`, `noCapture` and `refundProven`, all defaulting to the safe side (removing, a capture not ruled out, the refund unproven).
  - The h1 is P3's "Removing Your Site" or the approved "We've Removed Your Site".
  - "You weren't charged" shows only with `noCapture`. Otherwise the alert is P6's sentence while the refund is unproven, and P2's once `refundProven` (the orchestrator's round-2 answer). The h1 stays the screen's own.
  - The h1 takes focus on mount and again when `removed` turns true.
- **PaymentRefunded.vue** (new):
  - refunding (P6): the h1, the neutral alert (the held screen's look), no button;
  - refunded (P2): the h1, the danger alert, one primary "Try again" to /invite;
  - with `lateActivation`, only "We're refunding your payment." or "We've refunded your payment in full.";
  - the h1 takes focus on mount and again when `refunded` turns true. No `role="alert"` anywhere (F8).
- **success.vue**:
  - branch order: no session, declined, removing, removed, refunding, refunded, held, stopped or failed, complete, waiting. Each new branch is its own `v-else-if`, so a switch remounts the screen and its `onMounted` focuses the new h1; the components' watchers cover a prop change on the same instance;
  - the browser titles follow the h1s;
  - the polite region skips `refunding` and `refunded` as it skips `declined`.
- **useProvisioningStatus.ts**:
  - new refs `removed`, `noCapture`, `refundProven` and `lateActivation`, each read as a boolean `true` only, and only on the replies that carry them; `isRefunding` and `isRefunded`;
  - `getStageIndex` is -1 for both refund statuses, so "Card saved." is never announced on them;
  - the countdown pauses on both;
  - `shouldStopPolling` keeps polling while removing, while refunding, and while a removed sign-up with a capture waits for its refund's proof. It stops on refunded.

### Orchestrator ruling (a): a free pilot whose site activates late

The rule (23-ORCH-INBOX.md, answer (a), 2026-11-09): a zero-charge sign-up (`refundZero`) whose late activation lands before the teardown dispatch keeps its site live.

- **One guarded, fenced row, `keepLateActivation`.**
  - From `refunding`, `refunded` or `tearing_down` to `complete`.
  - Guards: `teardownReason` activation_failed, `refundZero` true, `lateActivation` true, no `activatedAt`, no `refundProblem`, no `refundSucceededAt`, and no sign that the delete may have been asked for (`stopApp`, `teardownDispatchedAt`, `dispatchAskedAt`, an open `dispatch` intent).
  - Writes: `activatedAt`, `lateKeptAt` and `lateKeptAfter`. Removes the sign-up from sweep:refund, sweep:teardown, sweep:stops and sweep:billing. Raises all three keys to 72 h.
  - Raises one `reconcile:flags` entry, `late_activation:{sid}:kept:mail_{sent|maybe|none}:{steps|none}`. 23-21's rule of reading the first two segments still holds.
  - `complete` keeps its from-set (`ready` only). This row is the one way from a refund state to complete, and only for a zero invoice.
- **The delete boundary.** The intent row now also writes `dispatchAskedAt` (op `dispatch`) and `mailAskedAt` (op `mail`). Clearing the intent does not clear them. Without this, a runner that reconciles a crashed run's dispatch intent would clear it, and a late activation could then "keep" a site whose delete may already have gone out.
- **Who runs it.** `keepIfLateZero` (lifecycle.ts) reads the record under the lease and applies the row when `lateKeepable` holds. It is called by whichever runner holds the lifecycle lock:
  - the refund runner, before the cancel and before the refunded step;
  - `runStop` (reason activation_failed), at its start and before the card, the invite, the Stopped mail and the delete;
  - the activation run that saw the late 200. After its lease is lost, it records `lateActivation` as before, then takes the lock afresh (`keepLateAfterLoss` in billing.ts). If the lock is busy, the holder's next check keeps the site.
- **Item 2, the Stopped mail.** A Stopped mail that went out (`stopMail`) is recorded as `stoppedMail: 'sent'` and `mail_sent` on the flag. One whose intent was written but not confirmed is recorded as `'maybe'`. The row's guards check the claim against the record.
- **The welcome mail.** Drupal's activation sends it (no sender in the sign-up app). The keep stops the runner before its Stopped mail, so the organizer gets the welcome and no Stopped mail when the keep lands before the mail step.
- **Item 3.** Once the delete may have been asked for, nothing changes: the `late_activation` flag stays and a person reaches out.
- **The page.** A kept site is `complete` and gets the normal welcome screen. No `TODO(23-43 ruling)` mapping was written, because the ruling arrived before that step.

The race, both ways (refund.test.ts, "orchestrator ruling (a): a free site that activates late"):
- **Activation wins before the dispatch.** The late 200 lands during the cancel. The runner keeps the site: `complete`, no Stopped mail, no card detach, no delete, teardown-check 409, flag `…:kept:mail_none:cancel`, status reply `complete`. A later cron run sends nothing.
- **Activation wins during the Stopped mail.** The runner keeps the site at its check before the delete: one Stopped mail, no delete, flag `…:kept:mail_sent:cancel,hold,lock,card,invite,capacity,aikey`.
- **The runner stopped after the mail and before the delete.** The late runner takes the free lock and keeps the site, with the mail recorded on the flag. A later cron run sends no delete.
- **Dispatch wins first.** The late 200 lands while the delete is being sent. No state change: the teardown finishes, `late_activation` is raised, there is no kept flag, and teardown-check answers 200.
- **A paid sign-up's late 200 before the delete** is still refunded and torn down. The keep is for a zero invoice only.

### Behaviour bullets and their tests

| Bullet | Test(s) |
|--------|---------|
| Status reply rows (removing, removed, refunding, refunded, P5; page statuses not callback statuses) | provision-status: "removing until the deletion is confirmed …", "removed once the workflow confirmed it …", "a legacy declined record with held_expired …", "refunding (any sub-step, including a refund problem) …", "the refunded screen only after the refund succeeded: …" (4 cases), "%s with activation_failed but no refundSucceededAt …", "%s with activation_failed and refundZero, once the Stopped mail step ran …", "%s with refundZero before the Stopped mail step …", "refunding and refunded are page statuses and never callback statuses", the key-set tests, and "no internal state name reaches the reply …" |
| The P3 truth check | provision-status: "noCapture is true only with …", "a captured payment never shows You weren't charged: …"; mounted: "a captured payment never shows You weren't charged (removed %s): while the refund is unproven, P6's sentence" and "… P2's sentence only once the refund is proven", "with no props at all the screen is the safe one …", and the page-mounted "a captured payment never shows You weren't charged, mounted through the page …" |
| Branch order | "branch order: no session, declined, removing, removed, refunding, refunded, held, stopped or failed, complete, waiting" |
| Removing (h1, alert, Try again, polling, switch with focus) | "removing, no capture: the P3 h1 …", "removing, then removed: polling goes on …", "the h1 is the focus target in every variant … takes focus again when removed turns true", page-mounted "removing: …" and "removed: …" |
| Refunding (P6, polling, refunded only after success) | "refunding: the P6 h1 and the neutral alert; no button", "refunding keeps polling; refunded stops it …", "the refunded screen only after the refund succeeded: refunding with a succeeded refund still shows refunding …" |
| Refunded (P2, lateActivation, polling stops) | "refunded: the P2 h1 …", "refunded with lateActivation: the alert reads only …", "refunding with lateActivation: only …" |
| Titles, focus, no role alert, the polite region | "the browser titles follow the h1s", both components' focus tests, "the polite region announces step names only: never while declined" (now also refunding and refunded), and the SR checks for the three states |
| axe, keyboard and the screen-reader proxy | onboarding.spec.ts "removing …", "refunding (P6, the waiting screen)", "refunded (P2)"; keyboard-phase23 and sr-proxy-phase23 states `success-removing`, `success-refunding` and `success-refunded` |
| Ruling (a) | lifecycle.test.ts "orchestrator ruling (a): keepLateActivation …" (9 tests) and refund.test.ts "orchestrator ruling (a): a free site that activates late" (5 tests) |

### Lua parity (mandatory, Q-lua)

The setup matched Task 6:
- the official `redis:7-alpine` (Redis 7.4.12), container `ln-lua-parity`, bound to `127.0.0.1:6390` only;
- no Upstash credentials near it (`env | grep -ci upstash` printed 0);
- the container was removed with `docker rm -f` right after the run; the image stays.

Command: `LN_LUA_REDIS_CLI="docker exec ln-lua-parity redis-cli -n 9" npx vitest run tests/unit/lifecycle-lua.test.ts --reporter=verbose --pool=threads`. Result: **108 passed, 0 failed, exit 0** (50.7 s). The full output is in `/home/dev/executor-runs/23-43/task7/lua-parity.txt`. The four new vectors:

```
 ✓ keepLateActivation: a free site that activated late is complete, out of every sweep, flagged kept
 ✓ keepLateActivation is refused once the delete was asked for
 ✓ keepLateActivation is refused without refundZero
 ✓ intent for a dispatch marks dispatchAskedAt
```

### Mutation proofs

A script applied each mutant, ran the named files and restored the source by writing back its saved text. `git status --short` was clean after every mutant. The output is in `/home/dev/executor-runs/23-43/task7/mutations.txt`.

| Id | Mutant | Failed | Tests that failed |
|----|--------|--------|-------------------|
| m32 | `removed` true in `tearing_down` too (before torn_down) | 1 | "removing until the deletion is confirmed: held_expired in tearing_down shows declined, heldExpired true, removed false" |
| m33 | The refunded branch moved after the waiting branch | 1 | "branch order: no session, declined, removing, removed, refunding, refunded, held, stopped or failed, complete, waiting" |
| m56 | Refunding projected as refunded (`refundScreen`'s last line) | 5 | "the refunded screen only after the refund succeeded: refunding with a succeeded refund still shows refunding …", "refunding (any sub-step, including a refund problem) shows refunding …", and the three "%s with activation_failed but no refundSucceededAt and no refundZero shows the waiting screen …" |
| m57 (page) | `noCapture` ignored in PaymentNotConfirmed (always "You weren't charged") | 6 | the four mounted "a captured payment never shows You weren't charged (removed %s): …", "with no props at all the screen is the safe one …", and the page-mounted "a captured payment never shows You weren't charged, mounted through the page …" |
| m57 (server) | `noCapture()` always true | 2 | "noCapture is true only with …", "a captured payment never shows You weren't charged: noCapture false, and refundProven only once …" |
| P3→P6 | The fallback goes straight to P2 (the pre-round-2 wording) | 4 | the two "… while the refund is unproven, P6's sentence", "with no props at all the screen is the safe one …", the page-mounted "… P6's sentence until proven" |
| (a)1 | `keepLateActivation` without its `refundZero` guard | 3 | "a money refund never goes live: refused without refundZero, even with lateActivation (T-23-195, T-23-198)", "complete keeps its from-set …", Task 2's "nothing leaves tearing_down except to torn_down …" |
| (a)2 | Without its `dispatchAskedAt` guard | 3 | "refused when the delete was asked for (dispatchAskedAt, an intent that may have gone out)", "complete keeps its from-set …", "nothing leaves tearing_down …" |
| (a)3 | runStop's check before the delete removed | 1 | "the late 200 lands while the Stopped mail is being sent: the runner keeps the site at its check before the delete …" |
| (a)4 | The late runner's own keep (`keepLateAfterLoss`) removed | 1 | "a Stopped mail already sent is recorded on the flag: the runner stopped after the mail and before the delete; the late 200 then takes the free lock …" |

### Accessibility records (fresh3)

Build: `NUXT_LAUNCH_OPEN=true npm run build`. Server: `node .output/server/index.mjs` on 127.0.0.1:3000 (PID 1617149, stopped by PID afterwards; port 3000 free again). Run from fresh3: `LN_RECORD=1 LN_BROWSER_CHANNEL=chromium LN_ONBOARDING_URL=http://127.0.0.1:3000 npx --no-install playwright test -c tests/a11y/playwright.config.ts --project onboarding --output=/home/dev/executor-runs/23-43/task7/pw`. Result: **106 passed, 17 skipped (the Drupal-persona states of the shared keyboard and screen-reader specs), 0 failed, exit 0** (5.8 min). Log: `/home/dev/executor-runs/23-43/task7/playwright.txt`.

| State | axe (23-29 tag set) | Keyboard (stops, wraps) | Screen-reader proxy |
|-------|--------------------|--------------------------|---------------------|
| success-removing | 0 violations (0 serious, 0 critical); 21 passes, 0 incomplete | 13 of 13 expected: skip link, header (5), Try again, footer; Tab and Shift+Tab wrap; nothing missing or extra | focus to "Removing Your Site" once; the alert is not an added alert; nothing in the polite region |
| success-refunding | 0 violations (0 serious, 0 critical); 21 passes, 0 incomplete | 12 of 12: skip link, header, footer (no button); both directions wrap | focus to "Refunding Your Payment" once; same checks |
| success-refunded | 0 violations (0 serious, 0 critical); 21 passes, 0 incomplete | 13 of 13: skip link, header, Try again, footer; both directions wrap | focus to "We've Refunded Your Payment" once; same checks |

The new records name the host 127.0.0.1. Committed records (new states only): `axe-`, `focus-`, `sr-…yml` and `sr-…-announcements.json` for each of `success-removing`, `success-refunding` and `success-refunded`: twelve files. The run rewrote every older onboarding record too. Each differed only in its timestamp, the host (127.0.0.1 instead of localhost, because of `LN_ONBOARDING_URL`) and pass-node detail, with the same violations (none). Thirty of them also show drift from earlier plans, not from Task 7: the header's focus-ring detail, the five-step list in `sr-success-progress.yml`, the no-session title and the hover records. Copies are in `/home/dev/executor-runs/23-43/task7/older-records-rerun/` for whoever re-records them. All 85 were restored with `git checkout --` by path, including the not-confirmed state, whose mock now carries `removed: true, noCapture: true` and renders the same screen.

### Acceptance greps (onboarding)

- `grep -c` in app/utils/reason-copy.ts: "Removing Your Site" 1, "Refunding Your Payment" 1, "We\'ve Refunded Your Payment" 1 (baseline 0 each).
- The twelve record files exist (baseline absent); each axe file has 0 serious and 0 critical violations.

### Deviations (Task 7)

1. **[Ruling, round 2] A third key, `refundProven`.** The plan's key list (`removed`, `noCapture`, `lateActivation`) predates the orchestrator's round-2 answer. The P3 fallback needs to know whether a capture's refund is proven, so a 3DS hold that ran out also carries `refundProven`. `refunded` could not be the name: an existing test asserts that a stored `refunded` key never reaches the reply (T-3).
2. **[Rule 1] Two older tests named `refunded` as a non-status.** use-provisioning-status's "a status the shared list does not know is read as unknown" used `refunded` as its example; it now uses the server-only `tearing_down`. provision-callback-auth's pinned list of ten statuses now holds twelve (`c6ca437`). The second was missed in the Task 7 GREEN and committed separately after the full run found it.
3. **[Design] P5 needs its card and mail steps.** The hand-off mapped every `activation_failed` teardown with `refundZero` to P5. P5's truth condition says the card is detached, and its line says "we've emailed you". So the reply shows P5 only once `stopCard` and `stopMail` are set, and the waiting screen (`ready`, as before Task 7) until then. `refunding` and `refunded` with `refundZero` follow the same rule rather than P6, whose "we're refunding your payment" would be untrue for a zero invoice.
4. **[Ruling (a)] Two Task 2 and Task 6 invariants now name their exception.** "Nothing leaves tearing_down except to torn_down" lists `keepLateActivation` as its one exception and asserts its guards. "Complete is never reachable from refunding or after" is unchanged (`complete.from` is still `ready` only). A new test pins `keepLateActivation` as the one way to complete, for a zero invoice only. The intent row gained `mailAskedAt` and `dispatchAskedAt` (see above).
5. **Two tests strengthened for the mutation proofs** (`a7da5d0`). The first run of (a)1 survived on the behaviour test: its seed also carried `refundSucceededAt`, which another guard refuses. It now seeds a pending paid refund, so `refundZero` alone refuses it. (a)3 survived because no test reached the check before the delete with the earlier checks passed. A test where the late 200 lands during the Stopped mail now does.
6. **The P3 fallback keeps the screen's own h1 and look.** The approved rows give the fallback sentence, not a fallback heading. "Removing Your Site" or "We've Removed Your Site" stays above P6's or P2's sentence, in the danger look, with "Try again".

### Residuals for the post-build review

- **A kept free site may be partly undone.** Depending on where the late 200 lands, the subscription may already be cancelled, the card detached, the invite reopened, the room released or the AI key forgotten. The site is live, but nothing is put back automatically. The kept flag and `lateKeptAfter` name what ran, for a person. A cancelled 100%-off subscription means no renewal: the 23-21 runbook should say how a person restores it.
- **After the delete was asked for**, a zero invoice with `lateActivation` stays on the Stopped page (P5): "We couldn't set up your site", which is not quite true for a site that came up and is being removed. No approved wording covers it. The flag is raised and a person reaches out (ruling item 3).
- **A crash between a mail intent and its result** records the Stopped mail as `maybe`. A person checks Resend.
- **Mail intents in other flows** (P1, the removed mail) also write `mailAskedAt`. Only the keep reads it, and the keep is for `refundZero` only, so it has no effect elsewhere.
- **The merge gate:** per the orchestrator's answers, Codex reviews this diff (the money merge), with the extra Flash pass. The onboarding diff 60a152a..a7da5d0 is about 98 KB, under the 128 KB argument limit.

### Hand-offs (new from Task 7)

- **23-21:** new record fields `lateKeptAt`, `lateKeptAfter`, `stoppedMail`, `mailAskedAt` and `dispatchAskedAt`, and the new `reconcile:flags` member shape `late_activation:{sid}:kept:mail_{sent|maybe|none}:{steps|none}` (kind `late_activation`). Runbook line: a kept free site may need its subscription, card or invite put back.
- **23-22 (dry run):** the page states over real reads, P3 removing then removed after the workflow's deleted; P6 to P2 on a test-mode refund.
- **23-23 (live rows):** a zero-invoice pilot with `activationDeadline` moved back and a late activation, if it can be staged; otherwise a person runs it in test mode.

### Threat flags

No new endpoint or auth path. The status reply gains four booleans (`removed`, `noCapture`, `refundProven`, `lateActivation`), and the canary tests still find no internal state name in any reply. The new log lines are fixed words with no id: `lifecycle: a free site activated before its delete was asked for; kept live and flagged for a person` and `billing: a late activation could not keep its free site; the next runner checks again`.

## Code review fix round 1 (2026-11-09)

The post-build gate (Codex) said HOLD with three HIGHs (`23-43-CODE-REVIEW.md`). This round fixes C1 to C6 and the provision workflow LOW. C7 and C8 go to 23-21 (one note each in `23-21-PLAN.md`). Every fix is RED then GREEN, mocks only, no new dependency. Nothing pushed (onboarding push URL `no_push`; fresh3 not pushed).

**Fix-diff range for the round-2 re-review:** onboarding `a7da5d0..0a811dd` (13 commits); fresh3 `633c104f`, `96252708`, `2642ab8d` (workflow and its test), plus this docs commit.

### What changed

| Item | RED | GREEN | What |
|------|-----|-------|------|
| C3 (HIGH) | `5e25bc3` | `09d4b31` | A Stripe call's deadline now aborts the request itself. stripe-node 20.4.0 has no per-request signal (`node_modules/stripe/types/lib.d.ts`, `RequestOptions`), and its default Node client has only an inactivity timer (`cjs/net/NodeHttpClient.js:46`, `req.setTimeout`). New leaf module `server/utils/stripe-deadline.ts`: `withStripeSignal` (AsyncLocalStorage) and `deadlineFetch`, which joins the deadline to the client's own signal with `AbortSignal.any`. `useStripe()` builds its client on the built-in `Stripe.createFetchHttpClient` (`cjs/stripe.core.js:115`, `cjs/platform/PlatformFunctions.js:73`; per-request abort at `cjs/net/FetchHttpClient.js:56-80`). `stripeCall` runs the call inside `withStripeSignal`, and the race stays. A call outside any deadline (checkout, the price read, webhooks) gets the request unchanged. One side effect: `RequestOptions.timeout` becomes a total timeout under the fetch client (`FetchHttpClient.js:24-26`). That is stricter than before and still 15 s under the lease. |
| C6 | `e48e930` | `ff1b07a` | `recordSetupInRedis` is one Lua script (`RECORD_SETUP_SCRIPT` with its JS twin). It writes both Stripe ids and raises the signup to 48 h only when the lifetime is lower. A missing record answers `none` and is never made again. **Lua, not `EXPIRE GT`:** GT is raise-only, but it cannot stop the HSET from making an expired record again with no lifetime. |
| C4 | `c83b4d3` | `9f476eb` | When the refund runner's last try gets a 200 and its fenced `complete` is dropped, it calls `noteLateActivation` (lateActivation and the late_activation flag), then ends as lost, as `billing.ts:513` does. |
| C1 (HIGH) | `62cba5f` | `14d6274` | Every refund row (`refundInvoice`, `refundSucceeded`, `refundPending`, `refundProblem`, `refundZero`, `refundCancelled`) raises the three keys to 72 h. The raise is raise-only, and each poll of a pending refund raises them again. `continueRefund` cancels the subscription first, then refunds: the cancel runs when the refund starts. It still writes its intent and still reconciles an already-canceled subscription. `refundCancelled` no longer waits for `refundDone`, while `refunded` still needs both. **Limit: `REFUND_PENDING_LIMIT_MS` = 7 days**, counted from `refundingAtMs` (written by the refunding row). After it, `refundPendingStale` raises `refund_problem:{sid}:pending` once (`refundStaleAt`), and the record stays refunding, in `sweep:refund`, polled and raised. |
| C2 (HIGH) | `b027bba` | `094db8d` | A new guard op, `notboth` (Lua and twin), holds unless the field and the field named by the value are both `'true'`. The dispatch intent guards `lateActivation notboth refundZero`, so it refuses in the same step that would write `dispatchAskedAt`. `runStop` keeps the site on that refusal (`keptLate`, fenced, the same lease). If the keep itself is refused, it logs a fixed line, leaves the delete unsent and returns. A late 200 on a real payment never stops the delete. |
| C5 | `cbcacbd`, `0a811dd` | `fce4e45` | `progress`, `ready` and `readyAfterProvisional` check and write a per-callback key, `cbSeen:{attempt}:{status}`, inside the step. A callback re-run after a lost reply, or redelivered, is refused even after another callback wrote in between. |
| LOW (fresh3) | `633c104f`, `96252708` | `2642ab8d` | The Create and Deploy steps of `provision-instance.yml` write the Coolify reply to a temp file, parse it with jq and remove it. The error line names only the HTTP status and a fixed reason. |

### Counts (final tree)

| Check | Baseline (a7da5d0 / fresh3 c9e3248c) | End |
|-------|------|-----|
| `npx vitest run` | 2391 passed, 108 skipped | 2421 passed, 131 skipped (51 files passed, 1 skipped: the parity file without `LN_LUA_REDIS_CLI`) |
| Lua parity (throwaway `redis:7-alpine` on 127.0.0.1:16399, `redis-cli -n 9`, removed afterwards) | 108 vectors | 131 passed, 0 failed (23 new: C1 6, C2 6, C5 4, C6 7) |
| `npm run typecheck` | 14 `error TS` lines | 12 lines, none new. The two that are gone are `stripe-webhook.post.ts(29,48)` "Redis is not assignable to SetupRedis", which C6 resolved. I checked this by putting back the old `stripe-webhook.ts` and seeing those two lines return. |
| `npm run build` | passes | passes (`RESULT: PASS`) |
| `npm run check:claims` | passes | `RESULT: PASS` |
| fresh3 `provision-workflow.test.sh` | 249 passed | 252 passed, 0 failed |

### Mutation proofs

Each mutant was applied by a script that asserts its anchor occurs exactly once. It runs only the named test file and restores the saved bytes, and `git status` was clean after every batch.

- **C3, 4 of 4 caught:**
  - `stripeCall` drops the signal;
  - `deadlineFetch` ignores the deadline;
  - `deadlineFetch` drops the client's own signal;
  - `useStripe` without the fetch client.
- **C6, 3 of 3 caught:**
  - the twin lowers the lifetime;
  - the twin makes a missing record again;
  - the caller goes back to PTTL then EXPIRE.
- **C4, 1 of 1 caught:** no `noteLateActivation` on a dropped `complete`.
- **C1, 11 of 11 caught:**
  - `refundPending` without its floor;
  - the old order (refund before cancel);
  - no stale step;
  - the stale row without its once guard, and without its time guard;
  - the stale row removes the sweep member (its anchor missed on the first batch because of a shell substitution, and it was caught on the rerun);
  - `refundCancelled` waits for `refundDone` again;
  - `refundCancelled`, `refundZero` and `refundProblem` each without its floor (caught by the floor table test);
  - a limit of 8 days.
- **C2, 6 of 6 caught:**
  - the intent row without the dispatch guard;
  - twin `notboth` always holds;
  - twin `notboth` ignores the second field;
  - a refused intent does not keep the site;
  - a refused intent is ignored and the delete sent;
  - twin validation accepts an empty second field. The unit files did not catch this one. The parity vector "a notboth guard with no second field is invalid" did, when run under `LN_LUA_REDIS_CLI`.
- **C5, 5 of 5 caught:**
  - `progress` without the seen guard;
  - `progress` does not write its key;
  - the key ignores the attempt;
  - `ready` without the guard and `readyAfterProvisional` without the guard. Both are caught by the test added in `0a811dd`.
- **Lua side, under parity, 4 of 4 caught:**
  - Lua `notboth` always holds;
  - Lua validation accepts an empty second field;
  - Lua recordSetup lowers the lifetime;
  - Lua recordSetup makes a missing record again.
- **LOW, checked two ways:**
  - The three new checks fail against the unfixed workflow (`WF=<633c104f's copy>`). A fourth check, on site mail, also fails there, but only because the copy sits outside the repo.
  - A mutant that prints the reply with `cat` is caught by the behaviour check, while the contract check (no `echo … $RESPONSE`) stays green, as expected.

### Deviations

1. **[Behaviour change required by C1] Three existing tests were rewritten, not loosened:**
   - The happy path now expects the cancel before any refund call; before, it expected the cancel after.
   - The partial-refund and pending-refund tests now expect the subscription to be already cancelled; before, they expected no cancel.
   - The kill points in "kill after each step" follow the new order.
2. **[Behaviour change required by C1] A cancelled subscription can now come with a refund problem.** When a refund problem arises after the cancel, the subscription is already cancelled. That is the point of the fix: a person resolves the refund, and nothing can renew.
3. **[Behaviour change required by C2] The intent-row marks test now seeds no late 200.** With lateActivation and refundZero both set, the dispatch intent refuses by design. A new row test pins the refusal and both of its exceptions: a paid late 200, and a zero charge with no late 200.
4. **[Behaviour change required by C5] The sign-in-link test's exact key list gains `cbSeen:1:ready`.** The field holds a time only. Also, a callback re-run refused after its first run applied answers `updated: false`. Every effect of the callback landed in that first step: the status and readyAt, and for ready the sweep:billing member, written in the step. The removeInflight and billing.start that follow a ready are skipped on such a re-run. The QStash billing step and the 45-minute in-flight expiry cover both.
5. **[C2 design] `notboth`, not a `zero` parameter read under the lease.** The orchestrator's fix asks for one guarded transition so that the check and the dispatch cannot be split. `notboth` reads both fields inside the same EVAL, so no value read beforehand is involved.
6. **[Rule 3] Test harness additions:**
   - FakeRedis gains `zscore`.
   - The parity "writes nothing" check now also covers a `none` reply.
   - The fake curl's `create_fail` and `deploy_fail` replies carry a leak marker.
7. **[Test fix, fresh3] The first `$RESPONSE` contract check (`633c104f`) failed for the wrong reason.** Shell expansion ate `$RESPONSE` in its jq regex. `96252708` replaces it with a grep over the run blocks. I then checked that the new version fails against the unfixed workflow and passes against the fixed one.

### Residuals

- **A refund intent while Stripe keeps erroring.** If every Stripe call errors for 72 h straight, no refund row applies, so nothing raises the record's lifetime. The subscription is already cancelled at that point (C1), so the money risk is gone. The record can still expire, and `sweepRefunds` then drops it.
- **A kept free site almost always lists `cancel` in `lateKeptAfter`,** because the cancel now runs first. C7 (23-21) is the restore step.
- **A zero-charge record with `lateActivation` that the keep then refuses** (no current guard does this, but one could) stays in `sweep:teardown`. Its delete is never sent, and each sweep logs `retry-stop: delete held, a late activation was seen; a person decides`. The `late_activation` flag is already raised.

### Hand-offs (round 1)

- **23-21 (reconciliation and runbook):**
  - New record fields: `refundingAtMs` (written by the refunding row), `refundStaleAt` (the 7-day flag was raised), and `cbSeen:{attempt}:{status}` (a time only, one per build callback).
  - New `reconcile:flags` member shape: `refund_problem:{sid}:pending`, scored when raised. It is a third exception to the `{kind}:{sid}` rule in the `FLAG_KINDS` comment, after `paid_in_review` and the kept `late_activation` member.
  - `refundCancelled` can now be true while `refundDone` is false (the cancel runs first). That is consistent, not a broken record.
- **Other workflows:** `grep -n 'echo.*\$RESPONSE' .github/workflows/*.yml` finds nothing after this round, so no sibling workflow prints a raw Coolify reply that way.

## Code review fix round 2 (escalation (a))

The round-2 gate (Codex) said HOLD on R2-1 (HIGH) and R2-2 (MEDIUM), and the orchestrator approved both fixes as stated. Both are **done**: RED `d1ca439`, GREEN `30b4b9c`.

**Range for the confirming Codex pass:** onboarding `0a811dd..30b4b9c` (2 commits); fresh3: this docs commit only. Nothing pushed.

| Item | State | Fix |
|------|-------|-----|
| R2-1 | done | Every refund-runner pass first writes `refundTick`, which raises the three keys to 72 h. It runs in `resumeRefund` before the foreign-intent clean-up, and again at the start of `continueRefund`. The `intent` row carries the same floor. A failed cancel no longer blocks the refund: it is logged, the refund goes on, and the cancel is retried on every later pass. `refunded` still needs both `refundDone` and `refundCancelled`. `refundCancelStale` raises `refund_problem:{sid}:cancel` once (`refundCancelStaleAt`) when the cancel is still not done 7 days after `refundingAtMs`. It also raises the flag at once when the refund itself becomes a problem while the cancel is not done. |
| R2-2 | done | `notboth` decides the first dispatch only. `runStop` reads `dispatchAskedAt`, which only this row writes, under the lease, and which is never cleared, and passes `retry`. On a retry the row guards `dispatchAskedAt set` instead of `notboth`, so the check stays inside the EVAL. The late-activation flag is `late_activation:{sid}`, raised by the `lateActivation` row in the same step as the field. |

**Tests (RED `d1ca439`)**
- R2-1:
  - A cancel failing on every pass: the refund is made, the record is not refunded, the cancel is retried, and the keys stay above 70 h after 5 days.
  - The cancel succeeds on a later pass: refunded, then the teardown. This test passed before the fix too and stays as a guard.
  - The cancel flag is raised after 7 days, once, and the record is still retried and alive.
  - A Stripe outage on every poll of a pending refund still keeps the record alive.
  - A floor table test for `intent`, `refundTick` and `refundCancelStale`.
- R2-2: the stuck sequence. The intent applies, GitHub errors, and a stale activation sets `lateActivation`. The next teardown pass now sends the delete: dispatch is called twice, `stopApp` and `tornDown` are set, `late_activation:{sid}` is raised, there is no kept flag, and teardown-check answers 200.

**Counts**
- vitest: 2429 passed, 142 skipped (baseline 2421 / 131).
- Lua parity: 142 of 142, run on a throwaway `redis:7-alpine` bound to 127.0.0.1:16399 and removed afterwards. 11 new vectors.
- typecheck: 12 `error TS` lines, none new.
- build: PASS. check:claims: PASS.

**Mutation proofs (one per fix, as the pause asked)**
- `R2-1-M1` (a cancel failure blocks the refund again): **caught**.
- `R2-2-M1` (every dispatch treated as a first decision): **caught**.
- An extra `R2-1-M2` (no `refundTick` in `continueRefund`) **survived**. The tick in `resumeRefund` covers every sweep pass, and that is the path the tests use. The `continueRefund` tick only adds cover to the `refundAndTearDown` path, which has just written the floored `refunding` row. Nobody has shown the two outputs are identical, so this stays an open gap: there is no test for that path alone.

**Deviations**
1. **The parity harness now runs `redis-cli` asynchronously.** At 142 vectors, the synchronous `execFileSync` held the vitest worker for more than 60 s. Vitest then reported "Timeout calling onTaskUpdate" as an unhandled error, although all vectors passed.
2. **`redis:7-alpine` was no longer in the local image cache** and was pulled again.

**Residuals**
- A refund problem with the cancel not done leaves `sweep:refund`, as `refundProblem` always has. The cancel is then not retried automatically. It is flagged at once as `refund_problem:{sid}:cancel`, so a person sees both problems, and the record lives 72 h after its last write.
- If a cancel fails and then the refund stays pending, the open intent fields on the record hold the refund intent, not the cancel one. The next pass retries the cancel anyway, and a retry is idempotent: an already-canceled subscription is read back as done.

## Code review fix round 3 (the confirming pass's R3-1, and the rule table)

The confirming Codex pass of 2026-11-11 held R2-1 on one case, and the orchestrator approved the fix plus a rule table. Built: RED `9d08ca4`, GREEN `492bcd3` (onboarding `lane/phase-23`, nothing pushed). **The last Codex pass on this diff said HOLD on a new narrow finding, R3-2 (below), so 23-43 is still not merged or ticked.**

**The rule** (orchestrator, 2026-11-11), also at the top of `tests/unit/subscription-rule.test.ts`:

> A sign-up never leaves every sweep while its Stripe subscription can still renew.

| Item | State | Fix |
|------|-------|-----|
| R3-1 | done | `refundProblem` no longer removes the sign-up from `sweep:refund`. Each refunds pass on a refund problem raises the record (the pass's `refundTick`) and retries the cancel only: no refund call, no mail, no teardown. The new row `refundProblemSettled` is the one way out of the sweep. Its guards need `refundProblem` set and `refundCancelled` true, and it writes `refundSettledAt` once. `INDEX_RULES.refund` and `sweepRefunds` now drop only a record with `refundSettledAt`. A problem whose cancel is already done settles in the same pass, so that case behaves as before. |
| Rule table | done | `tests/unit/subscription-rule.test.ts`: 19 walks through real transitions on FakeRedis. After every step it asserts the sign-up carries no subscription, or the cancel is recorded done (`refundCancelled` or `stopInvoice`), or it is in a sweep that reaches the cancel and that `CLEAR_INDEX_SCRIPT` would keep it there, or the site is delivered (`complete`). A last test requires every `TRANSITIONS` row to be in the table, or refused on a sign-up that carries a subscription, or to touch no status and no sweep. |
| Resume-path test | done | `refundAndTearDown` resuming a pending refund while Stripe is down raises the record before its first Stripe call. This closes the R2-1-M2 gap: that mutation is now caught. |

**What the table found**
- **One state broke the rule: the R3-1 case.** It is fixed in this diff.
- **Five walks are outside the rule by ruling D3, and the table pins them:** a `ready` sign-up whose billing is `rejected` or `review` (an invalid request, an idempotency mismatch, several subscriptions, the third unclear outcome, the tenth try). It is out of `sweep:billing` with a `pendingSubscriptionId` possibly set, and a person decides. The table asserts the rule is not met there, so a change to D3 has to change the table. Codex judged this acceptable: no unflagged money path.
- No other state broke the rule, so the fix did not grow.

**Counts (at 492bcd3)**
- vitest: 2456 passed, 149 skipped, 53 files (was 2429 / 142).
- Lua parity: 149 of 149 on a throwaway `redis:7-alpine` (`ln-lua-parity`, 127.0.0.1:6390, removed afterwards; `env | grep -ci upstash` printed 0). 7 new vectors, 2 changed.
- typecheck: 12 `error TS` lines, the same set. build: `RESULT: PASS` (the claims check runs after the build).

**Mutation proofs** (each applied to the committed fix, run against the three test files, then reverted; all **caught**)

| Mutation | Tests that failed |
|----------|-------------------|
| R3-1-M1: `refundProblem` removes the sweep member again | 5 |
| R3-1-M2: the problem pass does not retry the cancel | 4 |
| R3-1-M3: `refundProblemSettled` without the `refundCancelled` guard | 6 |
| R3-1-M4 (was R2-1-M2, which had survived): no `refundTick` in `continueRefund` | 1, the new resume-path test |
| R3-1-M5: the index rule drops any refund problem | 2 |
| R3-1-M6: `sweepRefunds` clears any refund problem | 3 |
| R3-1-M7: a problem with the cancel not done falls through to the refund | 1 |

**Deviations**
1. **A first mutation run was thrown away.** It reverted each mutation with `git checkout` while the fix was still uncommitted, which removed the fix too. The fix was re-applied from the same edit, the full suite re-run (the same 2456), and committed. The seven proofs above were then run from the clean commit by a script that refuses a dirty tree. Lua parity, typecheck and the build were run again on the commit.
2. **`refundSettledAt` is a new record field.** `INDEX_RULES` drop guards are joined by "or", so "a refund problem and the cancel done" could not be written as two guards without changing the Lua script. One field that only the guarded row writes says the same thing and leaves the script alone.

**Residuals**
- **R3-2 (open, escalated): more than 50 sign-ups stuck in `sweep:refund` starve the rest.** `sweepRefunds` reads the 50 oldest due members, and a sign-up whose cancel keeps failing keeps its old score. A 51st would get no pass and its record would expire with the subscription live. See `23-43-CODE-REVIEW.md`, "Round 3 confirming pass".
- A cancel that can never succeed (for example a subscription Stripe no longer knows) keeps its sign-up in `sweep:refund` for good, with its record kept alive and one cancel call per run. It is flagged `refund_problem:{sid}:cancel`. The runbook (23-21) needs a step for a person to close it.
- The coverage guard's `retry` check is weak (todo `2026-11-11-subscription-rule-guard-carriers.md`).

**Hand-offs for 23-21**
- `refundSettledAt`: the cancel is done on a refund problem; only the refund still waits for a person.
- `refund_problem:{sid}:cancel` on a refund problem now means "still being retried", not "retries stopped".

## Code review fix round 4 (R3-2: a served sign-up moves to the back of sweep:refund)

The orchestrator approved the R3-2 fix with a fixed exit. Built: RED `1e29bf4`, GREEN `229df3f`. **The confirming Codex pass said MERGE** (`23-43-CODE-REVIEW.md`, "Round 4 confirming pass"). 23-43 is merged on `lane/phase-23` at `229df3f`.

| Item | State | Fix |
|------|-------|-----|
| R3-2 | done for the case raised | `refundTick`, the first write of every refunds pass, now takes a due time and re-scores the member in `sweep:refund` (due now). A served sign-up falls behind the ones not yet served, so 50 sign-ups whose cancel keeps failing no longer keep a 51st from a pass. The row is guarded by `refundSettledAt`: a settled refund problem is never put back, and the runner then ticks without a due time. |
| Backlog count | done | The refunds step's counts gain `waiting`: due members a full run (50) did not read. It is 0 on a normal run. `SweepRedis` gains `zcount` for it. |
| Other sweeps, tests only | done, nothing fixed | See below. |

**What the 51-member tests show for the other sweeps** (tests only, as ruled)
- **`sweep:billing`: reaches the 51st.** A failed activation try or a Stripe error writes a later due time, so served members rotate.
- **`sweep:held`: does not.** 51 holds that ran out while Stripe is down: the same 50 are read on both runs. Pinned as a KNOWN GAP test.
- **`sweep:teardown`: does not.** 51 declined sign-ups whose void keeps failing: the same 50 are read on both runs. Pinned as a KNOWN GAP test.
- `sweep:stops` was not tested: it serves failed builds, which carry no subscription.
- All of this needs 50 or more stuck at once. It is tracked in the launch-gate todo `2026-11-11-sweep-fairness-before-capacity-50.md`, with what Codex added: in `sweep:refund`, a member whose lease is busy or whose pass fails before the tick still keeps its place.

**Counts (at 229df3f, run by the pane)**
- vitest: 2463 passed, 152 skipped, 53 files.
- Lua parity: 152 of 152 on a throwaway `redis:7-alpine` (removed afterwards). 3 new vectors.
- typecheck: 12 `error TS` lines, the same set (sorted diff empty). build: `RESULT: PASS`.

**Mutation proofs** (from the clean commit, by the script that refuses a dirty tree; all **caught**)

| Mutation | Tests that failed |
|----------|-------------------|
| R3-2-M1: `refundTick` does not re-score | 2 |
| R3-2-M2: `refundTick` with a due time lacks the settled guard | 1 (the row test) |
| R3-2-M3: the runner ticks without a due time | 1 (the 51-member test) |
| R3-2-M4: no `waiting` count | 1 |
| R3-2-M5: no tick in `continueRefund` | 1 (the resume-path test) |

**Deviations**
1. **The due time is "now", not "a minute from now"** as my escalation said. "Now" still puts a served member behind every member not yet served, and it keeps the retry pace the earlier tests rely on. A minute's delay would have slowed every crash-resume for no gain.
2. **Two older tests pinned the refunds counts object** and now include `waiting: 0` (`cron-sweep.test.ts`, `refund.test.ts`).
3. **The other sweeps' tests sit in `refund.test.ts`**, because they reuse its Stripe double and world helper.

**Hand-offs for 23-21**
- The refunds step's log line has `waiting`. A value above 0 on several runs in a row means a backlog; the runbook says who looks.
- The never-succeeding cancel (a subscription Stripe no longer knows) stays in `sweep:refund`, flagged `refund_problem:{sid}:cancel`: a runbook step for a person to close it (orchestrator, 2026-11-11).
- `NUXT_CAPACITY_MAX_SITES` must stay under 50 until the sweep-fairness todo is done.
