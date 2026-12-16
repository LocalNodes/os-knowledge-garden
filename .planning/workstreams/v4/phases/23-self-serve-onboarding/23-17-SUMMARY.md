---
phase: 23-self-serve-onboarding
plan: 17
subsystem: onboarding-capacity
tags: [nuxt, redis, resend, coolify, capacity, bash, tdd]
status: complete

requires:
  - phase: 23-14
    provides: stopProvision with per-step done flags (stopHold, stopLock, stopCard, stopMail), the complete branch of handleProvisionCallback, retryProvisioning
  - phase: 23-15
    provides: the expired and completed webhook branches (releaseHold, rearmHold), the code-hold pattern this plan mirrors
  - phase: 23-31
    provides: setup-mode checkout, provision_id in the session metadata, the 5xx-on-infrastructure-error webhook
provides:
  - server/utils/capacity.ts with recordReport, hasRoom, countRunningApps, recordWaitingForRoom, handleCapacityRead, addInflight, removeInflight, releaseSessionCapacity, rearmSessionCapacity, capacityWiring, FULL_MESSAGE, WAITING_PROPERTY
  - POST /api/capacity-report (ungated, bearer) and GET /api/capacity (gated, answers {room} only)
  - create-checkout refuses with 409 FULL_MESSAGE before any hold, record or Stripe call when the server is full or its room is unknown
  - stopProvision step 5, stopCapacity
  - fresh3 scripts/ops/capacity-push.sh and its contract test
affects: [23-18, 23-19, 23-21, 23-22, 23-32, 23-35, 23-36, 23-37]

actuals:
  tokens: 23700
  tasks: 2
  commits: 5
  commits_onboarding: 5
  commits_fresh3: 2
plan_head_before: 242edd326fc6a37f937a0b5c348e5f9958b899f5
plan_head_after: c2b7ab632aba7c0da05fc79b305bf0ca95954ed7
plan_head_before_fresh3: 1fdd40edfa3a523ba503c8bcfd29daaaad3d31a0
plan_head_after_fresh3: 5fe85cfce3a285f48a9d022315aa5642c2a461a0

tech-stack:
  added: []
  patterns:
    - "Fail closed: hasRoom never throws; a missing, stale or unparsable reading, a setting that is not a number, a max of 0, or any Redis or Coolify error is false"
    - "In-flight sign-ups are a sorted set (member provision id, score expiry in ms); zcount from now counts only live members; adding the same id moves its expiry"
    - "A stop step per resource with its own done flag; stopCapacity is the fifth, before stopped"
    - "Bearer compare without node:crypto (TextEncoder and an XOR loop), so the typecheck needs no Node types"
    - "The push script hands curl the bearer on stdin (--config -), so it is not in the process list"

key-files:
  created:
    - ../localnodes-onboarding/server/utils/capacity.ts
    - ../localnodes-onboarding/server/api/capacity.get.ts
    - ../localnodes-onboarding/server/api/capacity-report.post.ts
    - ../localnodes-onboarding/tests/unit/capacity.test.ts
    - ../localnodes-onboarding/tests/unit/helpers/capacity.ts
    - scripts/ops/capacity-push.sh
    - scripts/ops/tests/capacity-push.test.sh
  modified:
    - ../localnodes-onboarding/server/utils/checkout.ts
    - ../localnodes-onboarding/server/api/create-checkout.post.ts
    - ../localnodes-onboarding/server/utils/provision-handlers.ts
    - ../localnodes-onboarding/server/utils/retry-stop.ts
    - ../localnodes-onboarding/server/utils/stripe-webhook.ts
    - ../localnodes-onboarding/server/api/stripe-webhook.post.ts
    - ../localnodes-onboarding/server/utils/early-access.ts
    - ../localnodes-onboarding/server/utils/invites.ts
    - ../localnodes-onboarding/tests/unit/helpers/fake-redis.ts
    - ../localnodes-onboarding/tests/unit/checkout.test.ts
    - ../localnodes-onboarding/tests/unit/promo.test.ts

key-decisions:
  - "The max-sites cap counts running apps plus in-flight sign-ups (running + inflight < max), the fail-closed reading of D-08's 'counting sites still being built'"
  - "Every running resource on the Coolify server counts toward the cap, not only type 'application': an unknown type string would under-count and fail open"
  - "An address that is already a Resend contact gets waiting_for_room through PATCH /contacts/{email}: the create refuses it and addResendContact's retry drops the property"
  - "checkout.session.completed and a retry move the in-flight expiry forward, so a slow setup-mode checkout or a late retry is still counted while it builds"
  - "The public (launch open, not invited) checkout is refused the same way when full; it has no provision id, so it is not counted in flight"

requirements-completed: [ONB-01]

duration: 18min
completed: 2026-11-08
---

# Phase 23 Plan 17: Server capacity gate Summary

**A full or silent server stops sign-ups before payment. The VPS pushes free memory, Docker disk, load and CPU count every 5 minutes with a bearer secret. The sign-up site keeps the reading for 15 minutes and decides room with the D-08 rule, counting sites still being built. When there is no room, or the reading is missing or stale, create-checkout answers 409 "We're full right now. We'll email you when there's room." It keeps the address on the Resend segment with `waiting_for_room` set to the string `"true"`, and creates no Stripe session.**

## Performance

- **Duration:** about 18 min
- **Started:** 2026-11-08T14:14Z
- **Completed:** 2026-11-08T14:33Z
- **Tasks:** 2 of 2
- **Commit count:** `commits` in the frontmatter is the onboarding range (`plan_head_before`..`plan_head_after`), as in 23-14. fresh3 has 2 more, in its own range.
- **Files:** 7 created, 11 modified (onboarding and fresh3)

## What was built

**Onboarding (`lane/phase-23`):**
- `server/utils/capacity.ts`:
  - `recordReport` checks the bearer before it reads the body. The compare runs in constant time, and an empty configured secret lets nothing in. The body is validated with valibot bounds on every number and a UTC `reportedAt`. The reading is stored with the server's arrival time in `capacity:vps` with EX 900.
  - `hasRoom` applies the rule. The reading must be under 15 minutes old by arrival time, a check made as well as the key's TTL. The other conditions are `memAvailableMb - perSite × inflight >= perSite + headroom`, `dockerFreeGb >= min`, `load1 < nproc` and `running + inflight < maxSites`. Every setting goes through `Number()`, because NUXT_ env overrides arrive as strings. Any doubt answers false.
  - `countRunningApps` reads Coolify `GET /servers/{uuid}/resources` and counts statuses that start with `running`. It caches the count in Redis (`capacity:apps`, EX 60). It throws with no server uuid, no token or a reply that isn't a list.
  - `recordWaitingForRoom` creates the contact through `addResendContact` with `{ waiting_for_room: 'true' }`. If the create fails, it PATCHes `/contacts/{email}` with the same property.
  - `handleCapacityRead` answers `{ room }` only. An invited session that finds no room is waitlisted at most once per 6 hours, with a mark keyed by invite id (never the address). The mark is set only after Resend accepted the address.
  - `addInflight` and `removeInflight` keep the `capacity:inflight` sorted set. `releaseSessionCapacity` and `rearmSessionCapacity` do the same for a Stripe session. `capacityWiring` builds the route wiring from the runtime config.
- Routes:
  - `POST /api/capacity-report` is ungated and checks the bearer.
  - `GET /api/capacity` is gated (already in `GATED_API`). It reads the invite cookie itself, and a Redis error answers `{room:false}`.
  - `create-checkout` wires `capacity`.
- `checkout.ts`:
  - `capacity` is now a **required** dep: `hasRoom`, `waitlist` and `addInflight`.
  - The room check runs after the invite checks (exists, open, unclaimed) and before the code check, the hold, the `signup:` record and Stripe. It runs on the invited branch and the public branch.
  - The sign-up is counted in flight only after Stripe returns a URL. A failure to count is logged and never blocks.
- Lifecycle:
  - The complete callback removes the member, but only when the update is applied.
  - `stopProvision` step 5, `stopCapacity`, has its own done flag and runs before `stopped`. A throw leaves the stop resumable.
  - `checkout.session.expired` releases the member next to the code hold (`releaseCapacity`). `checkout.session.completed` re-arms it (`rearmCapacity`).
  - `retryProvisioning` moves the member's expiry forward, so a retry never adds a second member.

**fresh3 (`main`):**
- `scripts/ops/capacity-push.sh` reads MemAvailable (kB to MB), `df -BG --output=avail` on the Docker dir, the first field of `/proc/loadavg` and `nproc`. It builds the JSON with `jq -n` and POSTs it with `curl --fail`.
  - The env file is the first argument. It must be mode 600 or 400 and owned by the runner, and it is read, never sourced.
  - The bearer goes to curl on stdin (`--config -`). The URL must be https; the default is `https://localnodes.xyz/api/capacity-report`.
  - It prints one status line and never prints the secret. Test overrides: `MEMINFO_PATH`, `LOADAVG_PATH`, `DOCKER_DIR`.
- `scripts/ops/tests/capacity-push.test.sh`: 36 checks with the repo's ok/nok/check helpers, using fake `curl`, `df` and `nproc` on PATH. It needs no network.

## Task Commits

**Onboarding:**
1. `f6991d2` test(23-17): Task 1 RED (capacity.test.ts; FakeRedis gains zcount and zremrangebyscore; roomy capacity for the checkout tests)
2. `b5f7ee4` feat(23-17): Task 1 GREEN (capacity.ts, two routes, the checkout gate)
3. `f8e8058` test(23-17): the last two promo checkouts get a roomy capacity (missed in the RED commit, see Deviations)
4. `837359d` test(23-17): Task 2 RED (in-flight lifecycle)
5. `c2b7ab6` feat(23-17): Task 2 GREEN (lifecycle wiring)

**fresh3:**
1. `b61141d` test(23-17): capacity-push contract test (RED: 24 of 36 checks failed with no script)
2. `5fe85cf` feat(23-17): capacity-push.sh (GREEN)

The tracer feedback gate ran after Task 1: `npx vitest run tests/unit/capacity.test.ts tests/unit/checkout.test.ts` passed (2 files, 94 tests), with human_verify_mode end-of-phase.

## Behaviour to test map

| Plan behaviour | Test (tests/unit/capacity.test.ts unless named) |
|---|---|
| T1: valid bearer stores capacity:vps EX 900; wrong bearer 401 | "with the right bearer, stores capacity:vps for 15 minutes (EX 900)", "a wrong bearer gets 401 and stores nothing" |
| T1: no metric, metric over 15 minutes old, 5000 MB with 1 in flight: false | "false with no metric", "false with a metric older than 15 minutes (the key has expired)", "... even if the key outlived it", "false when memAvailableMb 5000 with 1 in-flight sign-up (5000 - 2048 < 3072)" |
| T1: 7231 MB, 0 in flight, 11 GB, 0.9 on 8 CPUs, 3 of 5 apps: true | "true for memAvailableMb 7231, 0 in flight, docker free 11 GB, load 0.9 on 8 CPUs, 3 running apps under a max of 5" |
| T1: full create-checkout: the reply, the string "true", no Stripe or dispatch | "returns 409 with the full reply, word for word", "adds the invited email to the segment with waiting_for_room the string \"true\"", "never calls Stripe or dispatch, holds no code and writes no sign-up record" |
| T1: GET /api/capacity, invited, no room: {room:false}, one add; with room nothing | "an invited session with no room gets {room: false} and its address is added once with waiting_for_room \"true\"", "with room it answers {room: true} and adds nothing" |
| T2: addInflight 45-minute score; hasRoom counts only unexpired | "addInflight adds the provision id with a 45-minute score, and hasRoom counts it", "hasRoom counts only unexpired members: after 45 minutes the sign-up no longer holds room" |
| T2: complete, final stop and expired each remove the member | "a complete callback removes it", "the final stop (stopProvision) removes it as its own step, stopCapacity, before stopped is set", "checkout.session.expired removes the member while closed / open" |
| T2: a retry adds no second member | "a retry does not add a second member; it moves the expiry, so the new build is still counted", "adding the same provision id again keeps one member and moves its expiry" |
| T2: push script: JSON fields, Authorization header, no secret on stdout, no network | capacity-push.test.sh sections 2 to 4 (36 checks) |

Mutation checks: three script mutants were each caught by the contract test: the secret moved into argv, the mode check removed, and the secret added to the status line. Two lifecycle mutants were caught by 3 tests: the complete-branch removal removed, and the stop-step removal removed.

## Verification

- Onboarding full vitest: **1122 passed in 33 files** (baseline 1047 in 32).
- `npm run build`: exit 0, and its postbuild landing-claims check PASS. `npm run check:claims`: PASS.
- `npm run typecheck`: **42** `error TS` lines (baseline 51). The fall comes from narrowing `getInvitedSession` to `Pick<InviteRedis, 'get'>`, which clears the old Redis-to-InviteRedis errors at its call sites. No new error.
- fresh3 `bash scripts/ops/tests/capacity-push.test.sh`: **36 passed, 0 failed**.
- The fresh3 copy check (`scripts/check_copy_rules.mjs`) scans Drupal modules only, so it was not relevant. The one new string is `FULL_MESSAGE`, asserted word for word against the 23-UI-SPEC section 3 row.

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 2 - Correctness] An existing Resend contact gets the property through PATCH**
- **Found during:** Task 1
- **Issue:** most invites come from the early-access list, so the address is usually already a contact. If Resend refuses the create, `addResendContact`'s retry without properties fails too, and `waiting_for_room` would never be set. The full screen's promise would then break without any error.
- **Fix:** `recordWaitingForRoom` falls back to `PATCH https://api.resend.com/contacts/{email}` with `{ properties: { waiting_for_room: 'true' } }`. The endpoint was checked in the Resend docs (update-contact) on 2026-11-08.
- **Commit:** b5f7ee4

**2. [Rule 2 - Correctness] The cap counts in-flight sign-ups, and every running resource counts**
- **Issue:** the plan's truth says "running apps below NUXT_CAPACITY_MAX_SITES". Sites still being built are not yet running, so the cap alone could over-sell. Filtering Coolify resources by an unconfirmed type string could under-count.
- **Fix:** the check is `running + inflight < maxSites`, counting every resource whose status starts with `running`. A max of 0 (the shipped default) sells nothing, and a test covers it.

**3. [Rule 2 - Correctness] Completed checkouts and retries re-arm the in-flight expiry**
- **Issue:** a setup-mode checkout without a code can stay open for up to 24 hours. If it completes after 45 minutes, its build would hold no room. A retry at minute 40 had the same gap.
- **Fix:** `rearmSessionCapacity` runs on `checkout.session.completed` next to `rearmHold`, and `retryProvisioning` calls `addInflight` again. The member stays the same and only its expiry moves.
- **Commit:** c2b7ab6

**4. [Rule 2 - Security] The public checkout branch is gated too**
- The prohibition has no "invited" qualifier, so the public branch (launch open, no invite) is refused the same way and its validated form email is waitlisted. It has no provision id, so it is not counted in flight (see hand-offs).

**5. [Rule 3 - Blocking, typecheck] A web-API bearer compare in place of node:crypto timingSafeEqual**
- **Issue:** the typecheck has no Node types. `node:crypto` and `Buffer` in capacity.ts added 6 `error TS` lines.
- **Fix:** a constant-time XOR loop over `TextEncoder` bytes, as 23-33 did with web APIs. The length is checked first, as in provision-handlers. The threat model's T-23-53 mitigation (a constant-time bearer check) holds.

**6. [Rule 2 - Security] The push script hardens how it reads and sends the secret**
- The env file must be mode 600 or 400 and owned by the runner. It is read with grep and never sourced. The secret's characters are checked, the URL must be https, and the bearer goes to curl through `--config -` on stdin, never as an argument, so `ps` on the VPS can't show it. The contract test covers each of these.

**7. [Process] One test fix-up committed after its GREEN**
- Two inline `CheckoutDeps` literals in promo.test.ts (the wave-of-five and "holds do not leak" tests) were missed in the RED commit. At `b5f7ee4` alone those 2 tests fail. `f8e8058` fixes them, and every later commit is green.

**8. [Scope note] Files outside the plan's list**
- `server/utils/early-access.ts`: `Contact.properties` was added (extra string properties), and the early-access tests are unchanged and green.
- `server/utils/invites.ts`: `getInvitedSession` takes `Pick<InviteRedis, 'get'>`, a type-only change.
- `server/api/create-checkout.post.ts` and the test helpers `fake-redis.ts` and `helpers/capacity.ts`.
- Branch: the plan's `<output>` says `feat/23-17-capacity`. The orchestrator's instruction was `lane/phase-23`, where 23-14 already landed, so the work is there.

## Hand-offs

**23-18** (edits provision-handlers.ts and retry-stop.ts):
- The complete branch in `handleProvisionCallback` now ends with `removeInflight` inside a try/catch. Keep it after the state write.
- `stopProvision` has five steps: `stopHold`, `stopLock`, `stopCard`, `stopMail`, `stopCapacity`. Don't reuse these names.
- `RetryStopRedis` gained `zadd` and `zremrangebyscore`.
- `retryProvisioning` calls `addInflight` after the attempt increment.

**23-19** (the sign-up form):
- `GET /api/capacity` returns exactly `{ room: boolean }` and never errors to the page; anything wrong reads as `{room:false}`.
- Import the alert text from `server/utils/capacity.ts` `FULL_MESSAGE` (or copy it exactly): "We're full right now. We'll email you when there's room." The h1 "Waiting for Room" is the page's.
- create-checkout answers **409** with `statusText` set to that message when full, the same status as "invite used" and the code refusal. Show the server's message as it comes.
- The read already waitlists the invited address. The page needs no extra call.
- The Resend work is awaited inside the request (unlike early-access, which uses keepAlive). For an address that is already a contact, that means three calls in a row (create, create without the property, PATCH) before `/api/capacity` or the 409 returns. The reply doesn't depend on Resend's answer. If the full screen is slow in the dry run, move the waitlist call behind waitUntil.

**23-21** (runbook):
- Install `scripts/ops/capacity-push.sh` as a systemd timer every 5 minutes, only after TA-7.
- The env file is root-owned, mode 600, for example `/etc/localnodes/capacity-push.env`, holding `CAPACITY_REPORT_SECRET=` (equal to Vercel `NUXT_CAPACITY_REPORT_SECRET`, from `openssl rand -hex 32`) and optionally `CAPACITY_REPORT_URL=`.
- Prerequisites on the VPS: `jq`, `curl` and GNU `df`.
- The "no agent" alternative is one manual run of the same script over SSH.
- Set `NUXT_COOLIFY_SERVER_UUID`. Without it every read is full.
- `NUXT_CAPACITY_MAX_SITES` defaults to **0**, so nothing sells until Tom sets a number.
- The other knobs: `NUXT_CAPACITY_PER_SITE_MB` 2048, `NUXT_CAPACITY_HEADROOM_MB` 1024, `NUXT_CAPACITY_MIN_DOCKER_FREE_GB` 10.
- The "room is available" mail has no owner yet. It would go to the segment filtered on `waiting_for_room = "true"`. Whether a plan owns it, or Tom sends it as a broadcast, is a runbook decision.

**23-22** (dry run):
- With `NUXT_CAPACITY_MAX_SITES=0`, `/api/capacity` answers `{room:false}` and create-checkout answers 409.
- Check in the Resend dashboard that the test address has `waiting_for_room` = `true` (a String). For an address that was already a contact, this is the PATCH path's first live run.
- After a push, `capacity:vps` holds `receivedAt`. A stale push (over 15 minutes) reads as full.

**B-1 plans (23-32, 23-35, 23-36, 23-37)**: not built here.
- `removeInflight(redis, provisionId)` is exported from `server/utils/capacity.ts` with a `{ zrem }`-only interface. The declined-card teardown should call it, as its own step with a done flag, the same way `stopProvision` step 5 does.
- `stopProvision` returns early when the state has a `subscriptionId`. If the declined path reuses `stopProvision`, its capacity step is skipped unless that early return is changed for the teardown.
- On "Paid", the complete callback has already removed the member (the site is running and Coolify counts it), so B-1 needs no extra release there. Under the 24-hour 3DS hold the built site is running, so Coolify counts it and the member is already gone, which is correct.

**Known gap (not built):** the public, open-launch checkout has no provision id, so it is gated on room but not counted in flight. That doesn't matter while the launch is closed. Before `NUXT_LAUNCH_OPEN=true` the public branch needs a provision id (a separate plan).

## Known Stubs

None.

## Threat Flags

None beyond the plan's threat model. The new surface is `POST /api/capacity-report` (T-23-53, mitigated) and the read-only Coolify `GET /servers/{uuid}/resources` with the existing token (in the trust-boundary table).

## Self-Check: PASSED

- Files: capacity.ts, capacity.get.ts, capacity-report.post.ts, capacity.test.ts, helpers/capacity.ts, capacity-push.sh and capacity-push.test.sh all exist.
- Commits: f6991d2, b5f7ee4, f8e8058, 837359d and c2b7ab6 are on onboarding HEAD; b61141d and 5fe85cf are on fresh3 HEAD.
