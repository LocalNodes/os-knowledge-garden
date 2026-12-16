---
phase: 23-self-serve-onboarding
plan: 38
subsystem: sign-up site (failure stop, QStash sweep, /success failure screen, Node pin)
tags: [qstash, cron, signature, stripe, resend, redis, sorted-set, lock, nuxt, vitest, axe, node-24]
status: complete
requires:
  - 23-14 (settleProvisional, stopProvision, done flags, provisionalUntil)
  - 23-17 (stopCapacity), 23-18 (stopAiKey)
  - 23-20 (failure screen, shouldStopPolling, reason copy), 23-29 (onboarding.spec.ts, built-server axe runs)
provides:
  - POST /api/cron/sweep (ungated; QStash signature only)
  - server/utils/cron-sweep.ts (handleCronSweep, runCronSteps, CRON_STEPS, sweepStops, SWEEP_LIMIT)
  - Redis sorted set sweep:stops (score = when due) and the stop lock provision:{sid}:stopping
  - runtimeConfig qstashCurrentSigningKey, qstashNextSigningKey, cronSweepUrl
  - status reply key attempt (seventh key)
  - SUCCESS_COPY.failed.nextStep, shown on attempt 2 only
  - package.json engines.node 24.x, @upstash/qstash 2.12.1, @types/node 24.19.2
affects: [23-21, 23-22, 23-29, 23-32, 23-37]
tech-stack:
  added:
    - "@upstash/qstash 2.12.1 (dependency, exact; brings neverthrow 7.2.0)"
    - "@types/node 24.19.2 (devDependency, exact; brings undici-types 7.24.6)"
  patterns:
    - "A signed machine route checks its signature in a pure handler before a deps factory builds any client (as stripe-webhook)"
    - "Background work is found through a sorted set scored by due time, read with one bounded ZRANGE BYSCORE LIMIT, kept outside provision:*"
    - "A per-record lock with a random token, released in finally only while it still holds that token; the record is re-read under the lock"
    - "Tests sign real HS256 tokens with Web Crypto and run the real Receiver; no mock of the verifier"
key-files:
  created:
    - ../localnodes-onboarding/server/utils/cron-sweep.ts
    - ../localnodes-onboarding/server/api/cron/sweep.post.ts
    - ../localnodes-onboarding/tests/unit/cron-sweep.test.ts
    - .planning/workstreams/v4/phases/23-self-serve-onboarding/a11y/axe-success-failed-no-retry-attempt-1.json
  modified:
    - ../localnodes-onboarding/package.json, package-lock.json
    - ../localnodes-onboarding/server/utils/retry-stop.ts
    - ../localnodes-onboarding/server/utils/provision-handlers.ts (attempt key; ruling override, see Deviations)
    - ../localnodes-onboarding/nuxt.config.ts, .env.example, shared/launch.ts
    - ../localnodes-onboarding/app/utils/reason-copy.ts, app/components/ProvisioningFailed.vue, app/composables/useProvisioningStatus.ts, app/pages/success.vue
    - ../localnodes-onboarding/tests/unit/helpers/fake-redis.ts, invites.test.ts, launch-gate.test.ts, provision-status.test.ts, use-provisioning-status.test.ts
    - .planning/workstreams/v4/phases/23-self-serve-onboarding/23-UI-SPEC.md
    - tests/a11y/onboarding.spec.ts, tests/a11y/helpers/onboarding-mocks.ts
    - .planning/workstreams/v4/phases/23-self-serve-onboarding/a11y/axe-success-failed-no-retry.json
decisions:
  - "The sweep runs a stop itself only when its own settle did not just run one; a stop cut short inside the sweep's settle is finished on the next tick"
  - "The sweep's stopped count is a transition (not stopped before, stopped after), so a stop run inside the settle is counted"
  - "stopProvision re-reads the provision hash after taking the stop lock (runStop), so a runner that gets the lock after another finished acts on fresh done flags"
  - "The status reply's attempt is the stored number when it is a whole number of at least 1, else 1"
  - "The next-step line shows when failed, canRetry false, stopped false and attempt 2 (orchestrator ruling point 1 (c), 2026-11-08)"
  - "The QStash signing keys stay NUXT_-prefixed (orchestrator accepted, 2026-11-08)"
metrics:
  duration: "about 30 minutes"
  started: 2026-11-08T18:05:00Z
  completed: 2026-11-08T18:35:00Z
  tasks: 3
  files: 27
estimate:
  tokens: 115000
actuals:
  tokens: 44200
  tasks: 3
  commits: 2
plan_head_before: 2bb424532e58d42b0c0930de6e3af90f7db0e8e5
plan_head_after: 958869ddbfa9c50cb89bb56370be5e837376a776
---

# Phase 23 Plan 38: QStash-triggered sweep, the next-step line on attempt 2, and the Node 24 pins Summary

**A failed sign-up is now stopped even with no page open. Upstash QStash posts to `POST /api/cron/sweep` every 5 minutes. The route runs only on a valid `Upstash-Signature`, which the package's own `Receiver` (devMode false) checks against the raw body and `NUXT_CRON_SWEEP_URL`. The sweep reads due sign-ups from the sorted set `sweep:stops`, at most 50 per run. It settles them with the same `settleProvisional` the status read uses, and finishes the stop exactly once: a token lock in `stopProvision` keeps a status read and a sweep at the same moment to one card detach and one mail. The status reply gains a seventh key, `attempt`. The failure screen says "We're finishing up and will email you about what happens next." only on attempt 2 while the failure is unretried and unstopped. The repo states Node 24, and `@upstash/qstash` 2.12.1 and `@types/node` 24.19.2 are pinned exactly. The lock gained exactly four keys (1240 to 1244), and the typecheck count fell from 35 to 16.**

## What was built

**Task 0: Node 24, the two pins and the lock gate.**
- `package.json`: `"engines": { "node": "24.x" }`, `@upstash/qstash` `2.12.1` (dependency) and `@types/node` `24.19.2` (devDependency), both with no caret or tilde.
- Registry integrity was rechecked before the install, and all four matched the plan:

| Package | Version | Published | Licence | Integrity |
|---|---|---|---|---|
| @upstash/qstash | 2.12.1 | 2026-10-20 (upstash/qstash-js, GitHub Actions through npm OIDC; no install hook) | MIT | sha512-1Sq4k+PN0CsU0loQ/CbIlJfqCnbcyna8OJ0daVVVPzplSHEWS5VK1uTIl2HKZd7ViH3i/nCkhOg95wK2lJ8wdQ== |
| neverthrow | 7.2.0 | 2024-09-07 (supermacro/neverthrow; no dependencies, no install hook) | MIT | sha512-iGBUfFB7yPczHHtA8dksKTJ9E8TESNTAx1UQWW6TzMF280vo9jdPYpLUXrMN1BCkPdHFdNG3fxOt2CUad8KhAw== |
| @types/node | 24.19.2 | 2026-10-09 (DefinitelyTyped/DefinitelyTyped types/node) | MIT | sha512-93d49wCWJkCyN87MxLpNN6KXPCwFw7bVUg79mGUV1OS40JGWwVCr8n61DXCSqz7CV6/VfPkb7xec7uP2M+QHWQ== |
| undici-types | 7.24.6 | 2026-03-25 (nodejs/undici) | MIT | sha512-WRNW+sJgj5OBN4/0JpHFqtqzhpbnV0GuB+OozA9gCL7a993SmU+1JBZCzLNxYsbMfIeDL+lTsphD5jN5N+n0zg== |

- Before the install, the existing `node_modules/jose` (5.10.0) and `node_modules/uncrypto` (0.1.3) entries had no `dev` flag, so adding a runtime dependency that reuses them could not flip a flag. The lock entries for `@types/node` and `undici-types` carry `devOptional: true`.
- **Clean-clone gate** (`git clone --no-hardlinks` at `lane/phase-23` into the scratchpad, then `npm ci --ignore-scripts`; the clone was deleted afterwards):

```
added 1054 packages, and audited 1056 packages in 5s
status: []
2.12.1 24.19.2 7.2.0 7.24.6
keys before 1240 after 1244
added [
  'node_modules/@types/node@24.19.2',
  'node_modules/@upstash/qstash@2.12.1',
  'node_modules/neverthrow@7.2.0',
  'node_modules/undici-types@7.24.6'
]
removed []
changed [ '' ]
root fields differing [ 'dependencies', 'devDependencies', 'engines' ]
```

- **Typecheck:** 35 `error TS` lines before and 16 after. With line and column numbers removed, the after set is a subset of the before set, with no new line. The lines that went are `Cannot find module 'node:crypto'` / `'node:buffer'` (byo-key, checkout, early-access, invites, provision-handlers), `Cannot find name 'Buffer'` (provision-handlers, provision-manifest) and `Cannot find name 'process'` (nuxt.config.ts). Tasks 1 and 2 added no line: 16 after each.

**Task 1 (tracer): the signed sweep.**
- `server/utils/cron-sweep.ts`, a plain module with every dependency injected:
  - `handleCronSweep(req, makeDeps, opts)` checks things in this order:
    1. An empty URL or key gives 401 and the line `cron-sweep: not configured`.
    2. An empty signature gives 401 and `cron-sweep: signature rejected`.
    3. It then calls `new Receiver({ currentSigningKey, nextSigningKey, devMode: false }).verify({ signature, body: body ?? '', url })`. A throw or a false result gives 401 and `cron-sweep: signature rejected`. The Receiver's message is never logged or returned.
    4. Only then does it call `makeDeps()`. If that throws, the answer is 503 `{ ok: false, steps: {} }` with `cron-sweep: setup failed`.
    5. It runs the steps and logs one count-only line per step. The answer is 200 `{ ok: true, steps }`, or 503 if a step reported `error`.
  - `sweepStops` reads due members once, with `zrange('sweep:stops', '-inf', now, { byScore: true, offset: 0, count: 50 })`. For each member, inside its own try/catch:
    1. It clears the member if the hash is gone, already stopped or has a `subscriptionId`.
    2. Otherwise it calls `settleProvisional` with Stripe and the mailer wired and no keepAlive.
    3. If no stop ran just now and the record has 2 failures but is not stopped, it calls `stopProvision`. A lock held by another runner counts as `busy`.
    4. It clears the member once the record is stopped, or once it has fewer than 2 failures and no open window.
  - It returns `{ due, settled, stopped, cleared, busy, errors }`.
  - `CRON_STEPS` is `[{ name: 'stops', run: sweepStops }]`. `runCronSteps` reports a step that throws as `{ error: true }`, and the next step still runs. A comment records that 23-37's 3DS step joins as the second entry.
- `server/api/cron/sweep.post.ts` (POST only) reads:
  - `getHeader(event, 'upstash-signature')`;
  - `(await readRawBody(event)) ?? ''`;
  - the URL and both keys from `useRuntimeConfig(event)` only.

  The deps factory builds Redis, Stripe and the Resend fetch, the same way `provision-status.get.ts` does. The reply sets `Cache-Control: no-store`.
- `server/utils/retry-stop.ts`:
  - It exports `STOPS_INDEX = 'sweep:stops'`.
  - `recordFailure`'s site branch zadds the member with score `provisionalUntil`, and an error there propagates.
  - `scheduleStop` zadds it with score `now` before the stop starts. If that zadd fails, it logs `retry-stop: stop not indexed` and runs the stop anyway.
  - `stopProvision` takes `provision:{sid}:stopping` with SET NX EX 120 and a `crypto.randomUUID()` token. If the lock is taken, it returns `{ stopped: false }` at once.
  - The six steps now live in `runStop`, which re-reads the hash under the lock. In `finally`, the lock is GET and deleted only if it still holds the token.
  - Once a record is stopped, its member is removed from the set.
  - The six done flags, their order and the D-18 line are unchanged.
- `nuxt.config.ts` gains three private keys: `qstashCurrentSigningKey`, `qstashNextSigningKey` and `cronSweepUrl`. `.env.example` gains `NUXT_QSTASH_CURRENT_SIGNING_KEY=`, `NUXT_QSTASH_NEXT_SIGNING_KEY=` and `NUXT_CRON_SWEEP_URL=`, with comments. The comment in `shared/launch.ts` says `/api/cron/sweep` is not gated, and `GATED_API` is unchanged.
- `tests/unit/helpers/fake-redis.ts` gains `zrange`, which reads by rank or by score with offset and count.

**Task 2: the next-step line on attempt 2 (with the orchestrator's ruling, point 1 (c)).**
- `handleProvisionStatus` adds `attempt` to the reply. It is the stored number when that is a whole number of at least 1, and 1 otherwise. The allow-list is now seven keys.
- `useProvisioningStatus` exposes `attempt` (default 1, read from each reply), and `success.vue` passes `:attempt="attempt"` to `ProvisioningFailed`.
- `reason-copy.ts` sets `SUCCESS_COPY.failed.nextStep` to "We're finishing up and will email you about what happens next.", word for word.
- `ProvisioningFailed.vue` renders `<p v-if="!canRetry && attempt === 2" class="mt-4 text-base text-muted">{{ failed.nextStep }}</p>` in the retry line's slot, under the alert. The alert still ends with the reason, and the retry line and this line can never show together. Focus rules, the alert role and the stopped branch are unchanged.
- In fresh3:
  - The UI-SPEC section 5 element row and its UI Considerations state row carry the ruling.
  - The axe spec's failed-no-retry state now uses attempt 2 and asserts the line.
  - A new state, failed-no-retry-attempt-1, shows the alert only.

## Verification

| Check | Result |
|---|---|
| Full vitest (onboarding) | **1474 passed in 38 files** (baseline 1327 in 37). After Task 1: 1371 in 38 (40 cron-sweep tests plus 4 registration rows) |
| Task 1 verify (cron-sweep, retry-stop, provision-status, launch-gate, invites) | 5 files, 213 passed |
| Task 2 verify (use-provisioning-status, provision-status, landing-claims) | 3 files, 359 passed |
| `npm run build` (plain, no launch flag; the last build run) | exit 0; postbuild `RESULT: PASS` |
| `npm run check:claims` | `RESULT: PASS` (reason-copy.ts is in signupSources) |
| `npm run typecheck`, `error TS` lines | **16** (baseline 35); no new line |
| `grep -rl 'finishing up and will email' app` | `app/utils/reason-copy.ts` only |
| `grep -rhoE "from '@upstash/qstash[^']*'" server` | `from '@upstash/qstash'` only |
| `vercel.json` | absent; `grep -c crons nuxt.config.ts` = 0 |
| Onboarding push URL | `no_push`; nothing pushed in either repo |

**RED evidence.**
- Task 1: `cron-sweep.test.ts` failed to load (`Cannot find module '../../server/utils/cron-sweep'`), and the three config-key rows failed.
- Task 2: 23 tests failed, all of them new or changed: 6 provision-status, the words test, the composable test, the attempt-2 mounted case, 12 matrix cases and 2 source checks. The `SUCCESS_COPY.failed` words test was updated in GREEN (Deviation 6).

**Tracer gate.** Task 1 has no `gate` attribute and its verify is automated only, so under `end-of-phase` the gate is a re-run. All five files passed (213), and then the full suite passed (1371 in 38) before Task 2.

**Mutation proofs** (each restored with `git checkout -- <file>`; the tree was clean afterwards, and cron-sweep went back to 40 passed):

| Mutation | Failing tests |
|---|---|
| (a) the stop lock always counts as taken by this run (`if (!taken && false)`) | "race: a status read and the sweep at the same moment give one detach and one mail" and "race: two sweeps at once give one detach and one mail", each `expected "spy" to be called 1 times, but got 2 times` (two detaches); "two stopProvision calls at once: …" |
| (b) the zadd in recordFailure's site branch removed | "tracer: indexed at provisionalUntil, …", "a site failure on attempt 1 past its window is settled …", "a complete inside the window clears it …", "a stop cut short …", "race: two sweeps at once …", "count-only logs …" (6) |
| (c) the Receiver call skipped (every non-empty signature valid) | other key, other host, trailing slash, query, other body, expired, nbf in the future, wrong iss, "a 401 logs one fixed line …", and the QSTASH_DEV test (10) |
| (d) `devMode: false` removed | "QSTASH_DEV=true never switches to the SDK public dev keys …" and the source check "the Receiver is imported from the package root …" |
| (e) the empty-key check dropped | "no SDK fallback: …" (`expected { status: 200, … } to deeply equal { status: 401, … }`: the SDK used the unprefixed environment keys), "an empty current key", "an empty next key" |

Two extra checks for Task 2:
- Dropping `&& attempt === 2` fails 13 tests: the attempt-1 mounted case and the 12 attempt-1 matrix cases.
- Dropping the `attempt` key fails 6 provision-status tests.

**Served checks** (built server, port 3138, stopped after each run; no network beyond localhost):
- Run 1, no environment (launch closed, no keys, no URL):
  - POST with no signature: `HTTP/1.1 401 Unauthorized`, `Cache-Control: no-store`, `{"message":"Unauthorized"}`.
  - POST with `Upstash-Signature: x`: the same 401.
  - GET to the same path: **404**.
  - The server log had `cron-sweep: not configured` twice.
- Run 2, with `NUXT_QSTASH_CURRENT_SIGNING_KEY=sig_served_current`, `NUXT_QSTASH_NEXT_SIGNING_KEY=sig_served_next`, `NUXT_CRON_SWEEP_URL=http://127.0.0.1:3138/api/cron/sweep` and no Upstash settings. A scratch script signed the token for that URL and the body `{}`, and was deleted afterwards.
  - Body `{}`: `HTTP/1.1 503`, `Cache-Control: no-store`, `{"ok":false,"steps":{}}`, log `cron-sweep: setup failed` (the signature was accepted and Redis is absent).
  - The same token with body `{ }`: `HTTP/1.1 401`, log `cron-sweep: signature rejected`. So the real server hands the raw body to the check byte for byte.

**axe** (axe-core via `tests/a11y/onboarding.spec.ts`, `--project onboarding`, `-g 'success page'`):
- How it was run: built server `NUXT_LAUNCH_OPEN=true npm run build`, then `NUXT_LAUNCH_OPEN=true PORT=3000 node .output/server/index.mjs`, as in 23-29. All **12 passed** (44.6 s), and the server was stopped afterwards (port 3000 free).
- `axe-success-failed-no-retry.json` (attempt 2, with the line): **0 violations, 0 incomplete, 21 passes** (21 before). The test also checks:
  - focus is on the alert;
  - the line shows once and sits outside the alert;
  - there is no retry line and no button.
- `axe-success-failed-no-retry-attempt-1.json` (new; the alert only): **0 violations, 0 incomplete, 21 passes**.
- The other ten /success rescans differed only in their timestamp. They were restored, not committed.

## Commits

Onboarding repo, branch `lane/phase-23`, push URL `no_push`, not pushed (`git rev-list --count 9e49070..HEAD` = 5):
1. `8894442` chore(23-38): Node 24 in engines; @upstash/qstash 2.12.1 and @types/node 24.19.2 exact (package.json, package-lock.json only).
2. `adff2b8` test(23-38): the sweep and auth tests, FakeRedis zrange, config and gate rows (RED).
3. `0061114` feat(23-38): the signed route, sweepStops, the stop lock, the index, runtime config (GREEN, tracer).
4. `5726446` test(23-38): the seven-key reply and the attempt-2 next-step line (RED).
5. `3b11214` feat(23-38): attempt in the reply, the composable, the page and the component; nextStep (GREEN).

fresh3 `main` (not pushed; `commits: 2` is `git rev-list --count 2bb4245..958869d`, measured before this summary's own docs commit):
1. `5150661` docs(23-38): the UI-SPEC section 5 rows.
2. `958869d` test(23-38): the axe spec states, the status helper's attempt, and two axe JSON files.
3. The docs commit carrying this summary.

## Deviations from Plan

**1. [Orchestrator ruling overrides the plan] The status reply's seventh key: `server/utils/provision-handlers.ts` was edited.**
- The plan says not to touch `provision-handlers.ts` (23-32 edits it next). Its acceptance criterion says no 23-38 commit touches it.
- The ruling "Orchestrator ruling, 2026-11-08 (23-38 answers)", point 1 (c), asks for the attempt number as a seventh status key, and that reply is built only in `handleProvisionStatus`. So `3b11214` changes that file: the return type, `attempt: wholeAttempt(data.attempt)` and the doc comment. That acceptance criterion is superseded by the ruling.
- `server/api/provision-status.get.ts` is untouched.

**2. [Ruling] Files outside Task 2's list.**
- `tests/unit/provision-status.test.ts` now has the seven-key allow-list and two attempt tests.
- `app/composables/useProvisioningStatus.ts` and `app/pages/success.vue` now carry `attempt`. The ruling says "Update the 23-20 page and its tests to read the new key".

**3. [Ruling and the brief] The fresh3 a11y spec was edited here, not handed to 23-29.**
- The plan assigned the rescan to 23-29. The ruling and the brief ask for it in this plan.
- `onboarding.spec.ts` gains the attempt-2 assertions and one new state. `helpers/onboarding-mocks.ts`'s `statusReply` gains `attempt` (default 1).

**4. [Rule 1, correctness] The sweep runs a second stop only when its own settle did not just run one.**
- The plan's step list would call `stopProvision` straight after a settle whose stop had just thrown, retrying the mail in the same run.
- The behaviour bullet says a stop cut short "leaves stopped unset and the member in the set. The next sweep sends the mail".
- Step 3 now runs only when `settleProvisional` returned false. The `stopped` count is a transition (not stopped before, stopped after), so a stop run inside the settle is still counted.

**5. [Rule 2, correctness] The hash is read again under the stop lock.**
- `stopProvision` read the hash before taking the lock. A runner that got the lock just after another one finished could then act on stale done flags.
- The steps moved into `runStop`, which re-reads the hash and re-checks stopped and subscriptionId.

**6. [Test fix in GREEN] The `SUCCESS_COPY.failed` words test.** It compares the whole object with `toEqual`, so adding `nextStep` broke it. It should have been updated in the RED commit, and was updated in `3b11214` instead.

**7. [Small addition] `handleCronSweep` takes an optional `opts.steps`.** It defaults to `CRON_STEPS`, so 23-37 can test its step through the signed handler.

**8. [Record] The GET answer.** A GET to `/api/cron/sweep` answers 404, because the file is `.post.ts`. The sweep never runs on a GET.

## Authentication Gates

None. No live call was made: QStash, Stripe, Resend and Upstash were mocked or signed locally, and no QStash schedule was created.

## Known Stubs

None.

## Threat Flags

None beyond the plan's threat model. The one new endpoint, `POST /api/cron/sweep`, is T-23-111 to T-23-121, with each `mitigate` row implemented and tested as listed there.

## Hand-offs

**23-21 (runbook):**
- Carry the whole section "QStash schedule (one-time setup)" below.
- The reconciliation script must skip `sweep:*` keys, and must treat `provision:{sid}:stopping` as a string key, like `:lock`.
- QStash calls only the URL in the schedule (production). A preview answers 401 unless it is given its own URL and keys. The end-to-end test is the 23-22 dry run.

**23-22 (dry run):**
- After the schedule exists, the first QStash delivery should answer 200, and Vercel's logs should show one `cron-sweep: stops …` count line per run.
- A forced site-side second failure with the tab closed should be stopped within 5 minutes of its window ending, with one stopped mail.
- An unsigned POST to the route should get 401.
- Also check, on attempt 2 with the tab open, that the failure screen shows "We're finishing up and will email you about what happens next." under the alert until the stop lands.

**23-29 (a11y):** done here. Both failed-no-retry states were rescanned with 0 violations, and the line is in the spec's words. The keyboard and sr-proxy specs have no failed-no-retry state, so nothing changed there.

**23-37 (B-1, proposed): the 3DS 24-hour sweep rides this QStash route (decided here, as the Hobby answer asked).**
- Add the 3DS held-payment step as the second entry of `CRON_STEPS` in `server/utils/cron-sweep.ts`, with its own index (for example `sweep:held` scored by `heldUntil`). Don't add a daily Vercel cron, a second route or a second schedule.
- Why: there is one auth path (the QStash signature check in `handleCronSweep`; a Vercel cron would need a bearer secret this plan doesn't have), one schedule, one runbook entry and one place to monitor (QStash's logs plus the route's count line, one line per step). One delivery runs both steps, so it costs no extra QStash messages.
- The step then runs every 5 minutes, not daily. That is fine because each held step checks `heldUntil` and is idempotent, and a held payment is dealt with within 5 minutes of its 24 hours.
- If the declined teardown reuses `stopProvision`, it gets the stop lock for free. `handleCronSweep(req, makeDeps, { steps })` lets a test run a custom step list through the signed handler.
- If the daily 3DS sweep ever moves to a Vercel cron, use `nitro.vercel.config.crons`, never `vercel.json`, and only one of the two (ruling point 2).

**23-32:**
- `stopProvision` now returns `{ stopped: false }` while another runner holds the stop lock. A caller that needs the outcome reads `stopped` from the state afterwards.
- `server/utils/provision-handlers.ts` changed in `3b11214`: `handleProvisionStatus`'s return type and reply gain `attempt`, and there is a new helper `wholeAttempt`. Rebase onto the seven-key reply.

**Orchestrator:**
- Q1 is answered by ruling point 1 (c), and built: the line shows on attempt 2 only.
- Q2 is answered: the `NUXT_` prefix is accepted, and the runbook below uses the prefixed names.

### QStash schedule (one-time setup)

For the 23-21 runbook. The orchestrator or Tom does this once, after launch prep, when the production deployment with 23-38 is live. Nothing in code, at build or at deploy creates it (orchestrator, Hobby answer, 2026-11-08). Every API call below is from the QStash REST API v2, as documented by Upstash (sources at the end).

**1. Values.** Keep the token in the shell only; it is never a Vercel env var.

```bash
read -rs QSTASH_TOKEN && export QSTASH_TOKEN   # Upstash console → QStash → QSTASH_TOKEN
export SWEEP_URL='https://<production host>/api/cron/sweep'
```

`SWEEP_URL` is the exact string QStash signs (the token's `sub` claim is "the destination URL you published to"). The route compares it byte for byte with `NUXT_CRON_SWEEP_URL`, so use one value for both: https, no trailing slash, no query. If the Upstash console shows a regional QStash URL (`https://qstash-eu-central-1.upstash.io` or `https://qstash-us-east-1.upstash.io`, the regional servers in the API reference), use that host in place of `https://qstash.upstash.io` in every call below.

**2. Read the two signing keys.**

```bash
curl -sS -H "Authorization: Bearer ${QSTASH_TOKEN}" https://qstash.upstash.io/v2/keys
# → {"current":"sig_…","next":"sig_…"}
```

Or: Upstash console → QStash → Signing keys (current and next).

**3. Set the env vars on Vercel (Production), then redeploy production** so the function reads them. From the onboarding repo, linked to the `localnodes-onboarding` project:

```bash
vercel env add NUXT_QSTASH_CURRENT_SIGNING_KEY production   # paste "current"
vercel env add NUXT_QSTASH_NEXT_SIGNING_KEY production      # paste "next"
vercel env add NUXT_CRON_SWEEP_URL production               # paste the SWEEP_URL value
```

Dashboard fallback: Vercel → the project → Settings → Environment Variables. Don't set `QSTASH_TOKEN` or `QSTASH_DEV` on Vercel. Also check Vercel → the project → Settings → Functions: Fluid compute is on (on Hobby a call may then run 300 s). If it is off, turn it on.

**4. Create the schedule.**

```bash
curl -sS -X POST "https://qstash.upstash.io/v2/schedules/${SWEEP_URL}" \
  -H "Authorization: Bearer ${QSTASH_TOKEN}" \
  -H "Upstash-Cron: */5 * * * *" \
  -H "Upstash-Method: POST" \
  -H "Upstash-Retries: 0" \
  -H "Upstash-Schedule-Id: localnodes-sweep" \
  -H "Content-Type: application/json" \
  -d '{}'
# → {"scheduleId":"localnodes-sweep"}
```

- `Upstash-Cron` is required; cron is evaluated in UTC; the finest resolution is 1 minute.
- `Upstash-Method` defaults to POST anyway; it is stated so the route's POST-only file is obvious.
- `Upstash-Retries: 0`: the free plan allows 1,000 messages a day, and every 5 minutes is 288. The default is 3 retries, so during an outage each failing tick would cost 4 deliveries, 1,152 a day, over the cap. The sweep is idempotent and the next tick is the retry.
- `Upstash-Schedule-Id`: with a fixed id, running the same command again updates the schedule instead of adding a second one. Two schedules would call the route twice per tick: harmless, but double the messages.
- The body `{}` is fixed. The route checks the token's body hash against the raw body it receives.
- The free plan allows 10 schedules; this uses one. A 412 reply means the account is at its limit.

**Console fallback** (if the curl can't be used): Upstash console → QStash → Schedules → create a schedule with destination = `SWEEP_URL`, cron `*/5 * * * *`, method POST, body `{}`, content type `application/json`, and retries 0 if the form offers it. The console assigns a random schedule id. Find it with `curl -sS -H "Authorization: Bearer ${QSTASH_TOKEN}" https://qstash.upstash.io/v2/schedules` (the entry whose `destination` is `SWEEP_URL`), and use that id in steps 5 to 7. Create the schedule one way only.

**5. Check the first run.** It can take up to 60 seconds after creation before the schedule first fires.

```bash
curl -sS -H "Authorization: Bearer ${QSTASH_TOKEN}" https://qstash.upstash.io/v2/schedules/localnodes-sweep
# → lastScheduleTime is set (unix ms), lastScheduleStates holds the last message's state,
#   nextScheduleTime is about 5 minutes later
curl -s -o /dev/null -w '%{http_code}\n' -X POST "${SWEEP_URL}"
# → 401: an unsigned call is refused
```

- Upstash console → QStash → Logs: the delivery to `SWEEP_URL` answered 200.
- Vercel → the project → Logs: one line per run, `cron-sweep: stops due=… settled=… stopped=… cleared=… busy=… errors=…`.
- A 401 in QStash's logs means the URL or the keys differ: compare `NUXT_CRON_SWEEP_URL` with the schedule's `destination` byte for byte, and both keys with step 2. Vercel's log then shows `cron-sweep: not configured` (a value is empty) or `cron-sweep: signature rejected`.
- A 503 with `cron-sweep: setup failed` means the Upstash Redis env vars are missing on Vercel.

**6. Key rotation.** Upstash console → QStash → Roll keys: the next key becomes the current key and a new next key is made. The route accepts both, so deliveries keep passing. Then read the keys again (step 2), update both Vercel vars, redeploy production, and check one run (step 5). Don't roll twice before updating Vercel: both old keys would be gone, and every delivery would get 401.

**7. Delete the schedule** (to stop the sweep, or before creating it again a different way):

```bash
curl -sS -X DELETE -H "Authorization: Bearer ${QSTASH_TOKEN}" \
  https://qstash.upstash.io/v2/schedules/localnodes-sweep
curl -sS -H "Authorization: Bearer ${QSTASH_TOKEN}" https://qstash.upstash.io/v2/schedules
# → no entry whose destination is SWEEP_URL
```

Console fallback: Upstash console → QStash → Schedules → delete.

**Sources** (fetched 2026-11-08): `https://upstash.com/docs/qstash/features/schedules.md` (the create curl: `POST https://qstash.upstash.io/v2/schedules/<destination>` with `Authorization: Bearer` and `Upstash-Cron`; the 60-second first-load note); `https://upstash.com/docs/qstash/api-reference/schedules/create-a-schedule.md` (`POST /v2/schedules/{destination}`; `Upstash-Cron` required; `Upstash-Method` default POST; `Upstash-Retries` default 3; `Upstash-Schedule-Id` updates an existing schedule; reply `{ scheduleId }`; 412 at the schedule limit; regional servers); `.../schedules/get-a-schedule.md` (`GET /v2/schedules/{scheduleId}`: lastScheduleTime, nextScheduleTime, lastScheduleStates); `.../schedules/list-schedules.md` (`GET /v2/schedules`); `.../schedules/delete-a-schedule.md` (`DELETE /v2/schedules/{scheduleId}`); `.../signing-keys/get-signing-keys.md` (`GET /v2/keys`: current, next); `https://upstash.com/docs/qstash/howto/signature.md` (claims iss, sub, exp, nbf, body; the raw body); `https://upstash.com/docs/qstash/howto/roll-signing-keys.md`; `https://upstash.com/docs/qstash/overall/pricing` (free plan: 1,000 messages a day, 10 active schedules); `https://vercel.com/docs/functions/configuring-functions/duration` (Hobby with Fluid compute: 300 s).

## Self-Check: PASSED

- `server/utils/cron-sweep.ts`, `server/api/cron/sweep.post.ts` and `tests/unit/cron-sweep.test.ts` exist in the onboarding repo, and `axe-success-failed-no-retry-attempt-1.json` exists in fresh3.
- All five onboarding commits (`8894442`, `adff2b8`, `0061114`, `5726446`, `3b11214`) are ancestors of `lane/phase-23` HEAD, and the onboarding tree is clean.
- `5150661` and `958869d` are ancestors of fresh3 `main` HEAD.
- Nothing was pushed, and no remote was touched. No QStash schedule was created.
- STATE.md, ROADMAP.md and REQUIREMENTS.md are untouched, and no `state.*` verb was run.
