---
phase: 23-self-serve-onboarding
plan: 11
subsystem: payments
tags: [provisioning, github-dispatch, hmac, redis, valibot, nuxt, tdd]

requires:
  - phase: 23-03
    provides: provision contract v1 (dispatch inputs, per-provision token, callback body, reason codes)
  - phase: 23-07
    provides: the provision_id in Stripe session metadata and the signup:{provisionId} record
  - phase: 23-08
    provides: the container's PROVISION_ID, PROVISION_ATTEMPT and PROVISION_CALLBACK_TOKEN (the callback sender)
  - phase: 23-12
    provides: entrypoint callbacks with source "site", the four entrypoint reason codes, status complete
provides:
  - shared/provisioning.ts with PROVISION_STATUSES, REASON_CODES (14), ProvisioningState, PROVISION_ID_PATTERN, isReasonCode and callbackToken(secret, provisionId)
  - triggerProvisioning keyed by the opaque provision id, with provision:by-id:{id} -> session id written before the dispatch
  - dispatchWorkflow(params, { config, fetch }) in server/utils/github.ts, and dispatchProvisioningWorkflow as its thin wrapper
  - handleProvisionCallback authenticated by Bearer hex HMAC-SHA256(secret, provision_id), and the exported helper hasValidProvisionToken(authHeader, provisionId, secret)
  - handleProvisionStatus as a six-key allow-list
affects: [23-14, 23-20, 23-22, 23-25]

actuals:
  tokens: 14143
  tasks: 2
  commits: 4
plan_head_before: 83b3cf17a77c9d63ce9ea8fd9484ba182a7805de
plan_head_after: 9d0e85ac4371ac9b357825dd5388fdc547ff9975

tech-stack:
  added: []
  patterns:
    - "Dispatch is a pure function with config and fetch injected (dispatchWorkflow); the Nitro wrapper only reads runtimeConfig"
    - "The callback token is checked from the body's own provision id before any Redis read, in constant time, and an empty secret fails closed"
    - "Status replies are built from an allow-list of keys, never by spreading the hash"
    - "Mutation checks on every auth and ordering line, each shown to turn a named test red"

key-files:
  created:
    - shared/provisioning.ts
    - tests/unit/provision-callback-auth.test.ts
  modified:
    - server/utils/provisioning.ts
    - server/utils/github.ts
    - server/utils/provision-handlers.ts
    - server/utils/redis.ts
    - server/api/stripe-webhook.post.ts
    - tests/unit/provision-trigger.test.ts
    - tests/unit/provision-status.test.ts
    - tests/unit/idempotency.test.ts

key-decisions:
  - "REASON_CODES holds 14 codes: the ten of the 23-03 interfaces block (including unknown) and the four the entrypoint adds. The plan text says '14 plus 4', which is a miscount; 23-12 calls it 'the closed 14-code reason table'"
  - "attempt is a string in the dispatch inputs and a JSON number in callback bodies (23-03, 23-12); the DispatchFn takes a number and github.ts stringifies it, the callback schema takes only a number from 1 to 2"
  - "A reason that is not one of the fixed codes is stored as 'unknown' instead of rejecting the whole callback, so a failure is never lost to a code the table does not know"
  - "A site_url must start with https:// on the way in (callback) and on the way out (status), so no other scheme can reach the success page's link"
  - "A valid token for an id the app never issued gets 404; a callback for a state hash that has expired changes nothing and answers {updated:false}; a callback from an older attempt answers {updated:false}"
  - "A session with no valid provision id is refused loudly before the lock, any write or any dispatch (the open-flag path has no signup record yet); the webhook route does not invent an id"
  - "canRetry and refunded are read as stored (true only when the hash says true); 23-14 sets them"
  - "An empty callback secret fails closed: a token made from an empty key is computable by anyone, so nothing passes"

patterns-established:
  - "Callback body keys not in the schema (login_url, error, source) are dropped by v.object, never stored"

requirements-completed: [ONB-01, ONB-02]

duration: about 40 min
completed: 2026-11-08
status: complete
---

# Phase 23 Plan 11: Provisioning on the opaque id, per-site tokens, status without a sign-in link Summary

**A paid or invited session now provisions through an opaque 22-character id: the app dispatches the workflow with only the site address, that id and the attempt, each new site can report only on itself with its own HMAC token, and the status reply is a six-key allow-list that cannot carry a sign-in link.**

## Precondition check

Read-only, from the onboarding checkout (`~/Code/localnodes/localnodes-onboarding`, branch `lane/phase-23`) at `83b3cf1`: `git merge-base --is-ancestor be22ff3 HEAD` exited 0 (printed BASE_OK); `git log --oneline | grep -c 'feat(23-07)'` printed 2 (read, per ruling P-2, as "committed on lane/phase-23"); `git status --short` was clean.

## Accomplishments

- **Shared vocabulary (Task 1).** `shared/provisioning.ts` holds the seven statuses, the 14 reason codes, `ProvisioningState`, the provision-id pattern and `callbackToken(secret, id)` as hex HMAC-SHA256 from `node:crypto`. `redis.ts` re-exports the state type and no longer has its own union; `provision-handlers.ts` imports the lists. The state type has no email, site name, Stripe session id or sign-in link field. The composable's own `RawStatus` copy is untouched (23-20).
- **Trigger (Task 1).** `triggerProvisioning(session, deps)` reads `provision_id` from the session metadata and refuses (throws, before the lock and any write) when it is missing or not 22 characters of `[A-Za-z0-9_-]`. It takes the `SET NX` lock as before, then writes `provision:by-id:{id}` -> session id with a 24-hour life, then the state hash (`status triggered, subdomain, provisionId, attempt 1, failedAttempts 0, startedAt`), then dispatches `{subdomain, provisionId, attempt: 1}`, then records `provisioning` with the run id and URL. The map is written before the dispatch so a callback that arrives at once finds its state (a test reads the map from inside the dispatch).
- **Dispatch (Task 1).** `github.ts` sends exactly `subdomain, provision_id, attempt (as a string), demo_module "none", gemini_key_tier "paid", callback_url https://localnodes.xyz`, plus `image_tag` only when `provisionImageTag` is set. GitHub rejects inputs a workflow does not declare, so the key is left out rather than sent empty. A failed dispatch throws `GitHub dispatch failed (<status>)` and nothing of GitHub's body. The request body is asserted to hold no `@`, no Stripe session id, no `localnodes_demo`, no `site_name`, `stripe_session_id` or `email` key (T-23-37).
- **Callback (Tasks 1 and 2).** The handler keeps its signature `(authHeader, body, config, redis)`, so the callback route needed no change. It reads only `provision_id` from the body, checks `Authorization: Bearer <hex token>` against `callbackToken(secret, provision_id)` with `timingSafeEqual` (a length mismatch answers 401 first, so no `RangeError`), and does this before any Redis read (a test with a spying Redis proves zero reads). Then valibot parses the body (`v.object`, unknown keys dropped), the session id comes from `provision:by-id`, and a callback whose attempt is below the stored attempt returns `{updated:false}` and writes nothing. Otherwise `status`, `siteUrl`, `reason` and `appUuid` are written and both keys' 24-hour lives refreshed.
- **Status (Tasks 1 and 2).** The reply is `{status, siteUrl, reason, canRetry, refunded, startedAt}` and nothing else, built key by key from the hash. A poisoned hash holding `loginUrl`, `login_url`, an `error` text, an email, a site name, the provision id, the app uuid and the run URL returns exactly those six keys. A stored reason that is not a fixed code and a stored address that is not `https://` come back as `null`. A missing hash still returns `{status:'unknown'}`.
- **Webhook route.** `stripe-webhook.post.ts` passes `{ id, metadata: { subdomain, provision_id } }` and no longer passes the email. This fixes known gap 1 from 23-07 (the route called `triggerProvisioning` in its old shape).

## Task Commits

All in `~/Code/localnodes/localnodes-onboarding`, branch `lane/phase-23`, on top of `83b3cf1`; nothing pushed:

1. **Task 1 (tracer), RED** - `bdc0a4d` test(23-11): a paid session dispatches with the opaque id only, each site reports with its own token, and status never carries a sign-in link
2. **Task 1 (tracer), GREEN** - `1fc9f1d` feat(23-11): provisioning runs on the opaque id: dispatch with contract inputs only, per-site callback token, status without a sign-in link
3. **Task 2, RED** - `8533587` test(23-11): a token of any length gets 401, a callback from an older attempt changes nothing, and a sign-in link field is stored nowhere
4. **Task 2, GREEN** - `9d0e85a` feat(23-11): a token of any length gets a plain 401, and a callback from an older attempt changes nothing

## Tracer gate

Task 1 carries no `gate` attribute, its `<verify>` is automated-only and `workflow.human_verify_mode` is the default `end-of-phase`, so the gate is a re-run. After the Task 1 code was in, the three-file verify ran again (3 files, 45 tests, all passing): "Tracer verified end-to-end - expanding".

## Red evidence

- **Task 1:** before any source change, all three test files failed (20 failed, 7 passed on the first run: `shared/provisioning.ts` and `dispatchWorkflow` did not exist, and the old trigger ignored `provision_id`).
- **Task 2:** to get a real red, Task 1's GREEN was committed without the length guard and without the attempt-ordering check (the plan assigns both to Task 2). Six cases then failed on behaviour: four token-length cases (an unequal-length buffer made `timingSafeEqual` throw instead of answering 401), the lower-attempt case (a replay overwrote newer state), and the stale-callback case. The other Task 2 cases (shared secret alone, another site's token, a sign-in field stored nowhere, the six-key status) were already true of the Task 1 code and are characterization tests; their guards were mutation-checked instead.

## Mutation checks

Each line was changed in `provision-handlers.ts`, the callback and status tests run, and the file restored. Every change turned at least one named test red:

| Mutation | Tests that failed |
|----------|-------------------|
| Expected token is the shared secret itself | "answers the shared secret alone with 401" and seven accept-path cases |
| Expected token computed from a fixed id, not the body's | "answers another provision's token on this body with 401" and the accept cases |
| Drop the empty-secret guard | "fails closed when no callback secret is configured" |
| Drop the `Bearer ` prefix check | "answers a header without Bearer with 401" |
| Drop the length guard | the four token-length cases |
| Attempt check `<` becomes `<=` | "accepts a callback for the stored attempt" and four more |
| Drop the attempt check | "ignores a callback whose attempt is lower" and "a stale callback with a sign-in field changes nothing" |
| Read Redis before the auth check | "refuses a wrong token before it reads anything from Redis" |
| Status reply spreads a `loginUrl` from the hash | "never returns a sign-in link ... from a poisoned hash" |

## Verification

- `npm test` in the onboarding repo: 22 files, 594 tests, all pass.
- `npm run build`: complete, postbuild landing-claims check `RESULT: PASS`.
- Plan commands: the Task 1 verify (3 files, 45 tests) and the Task 2 verify (callback and status files, 38 tests, plus the full suite) pass.
- Acceptance greps: `grep -cE "'localnodes_demo'|stripe_session_id|email:" server/utils/github.ts` prints 0; `grep -c timingSafeEqual server/utils/provision-handlers.ts` prints 2 (import and use; baseline 0); `grep -rn 'loginUrl\|login_url' server shared` prints nothing (baseline: present in `provision-handlers.ts` and `redis.ts`).
- `package-lock.json` and `package.json` unchanged; no new package (T-23-SC).

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 3 - Blocking] `tests/unit/idempotency.test.ts` used the old session shape**
- **Found during:** Task 1, deciding what a session without `provision_id` does
- **Issue:** the file calls the real `triggerProvisioning` with sessions that have no `provision_id`; it is not in the plan's file list and would fail once the trigger refuses such a session.
- **Fix:** its `makeSession` fixture now carries a `provision_id`. No assertion changed.
- **Files modified:** `tests/unit/idempotency.test.ts`
- **Commit:** `bdc0a4d`

**2. [Rule 2 - Missing critical] Fail closed on an empty callback secret**
- **Found during:** Task 1
- **Issue:** the plan does not say what happens when `NUXT_PROVISION_CALLBACK_SECRET` is unset. An HMAC keyed by an empty string is computable by anyone, so the compare alone would let a forged token through.
- **Fix:** `hasValidProvisionToken` returns false when the secret is empty; a test posts a token made from an empty key.
- **Files modified:** `server/utils/provision-handlers.ts`
- **Commit:** `1fc9f1d`

**3. [Rule 2 - Missing critical] `site_url` must be https on the way in and out**
- **Found during:** Task 1
- **Issue:** the callback's address is shown as a link on the success page. A `javascript:` or other scheme from a hash or a callback would be a link to nowhere good.
- **Fix:** the callback schema accepts only `https://` addresses up to 200 characters, and the status reply returns `null` for anything else in the hash.
- **Files modified:** `server/utils/provision-handlers.ts`
- **Commit:** `1fc9f1d`

**4. [Rule 2 - Missing critical] An unknown reason is recorded as "unknown", not rejected**
- **Found during:** Task 1
- **Issue:** a picklist on the reason would reject the whole callback, and the failure with it, if an image sent a code the table does not hold.
- **Fix:** the reason is transformed: a fixed code stays, anything else becomes `unknown`. The text is never stored.
- **Files modified:** `server/utils/provision-handlers.ts`
- **Commit:** `1fc9f1d`

### Choices and notes (none are bug fixes)

- **Branch name.** `lane/phase-23` instead of the plan's `feat/23-11-provisioning`, by ruling P-2.
- **The seven inputs.** The plan's behaviour bullet says the dispatch function receives the seven contract inputs; its action says it receives `{subdomain, provisionId, attempt}` and `github.ts` adds the rest. The action is what is built. To test the seven inputs without Nitro, `github.ts` exports `dispatchWorkflow(params, { config, fetch })` and the old export is a thin wrapper that reads runtimeConfig. With an image tag the request carries seven inputs; without one, six.
- **No signup-record read in the trigger.** Gap 1 in the hand-off also mentioned a `signup:{id}` read. The plan says the webhook passes the session through "except for reading provision_id", and the manifest (23-25) is the reader of that record, so the trigger does not read it. The subdomain comes from the signed Stripe metadata.
- **Callback status codes the plan did not name.** A body with no usable id or a wrong token is 401; a body that fails the schema after a good token is 400 (the old code let the valibot error surface as 500); a good token for an unissued id is 404.
- **`source` is dropped.** The callback body carries `source: "workflow" | "site"` (23-03, 23-12). The schema is `v.object`, not `v.strictObject`, so real callbacks are accepted and the field is not stored. 23-14 needs it for the 10-minute provisional window on a site's `failed`; it must add it to the schema.
- **Open-flag path.** A session with no `provision_id` (the open-flag checkout, which has no signup record) now throws `Cannot provision: the checkout session has no valid provision id` before any write. Stripe will retry that event and the failure shows in the function log. This keeps a paid person from being dispatched into a manifest that does not exist. The open path needs a signup record in create-checkout before the public flag opens (23-07's note stands).
- **`node:crypto` in `shared/`.** `callbackToken` lives in `shared/provisioning.ts` as the plan says. A browser file that imports the lists is fine in practice, but importing `callbackToken` into client code would pull `node:crypto` into the bundle; the file's header says to keep the token on the server. The 23-20 composable should import only the two lists. `npm run build` is clean with the file as it is.
- **Onboarding CLAUDE.md** still says the status enum is duplicated in three places and that callbacks use the shared secret. I did not edit it (not in the plan's files); it needs a line when 23-20 removes the composable's copy.

## Authentication Gates

None. No real GitHub, Stripe, Upstash, Resend or Coolify call was made; every secret in the tests is a test string, and dispatch ran against a mock fetch.

## Known Stubs

None.

## Threat Flags

None beyond the plan's register. T-23-34 (status leak): six-key allow-list, tested with a poisoned hash and mutation-checked. T-23-35 (spoofed callback): per-provision HMAC, `timingSafeEqual`, token checked before any read, attempt ordering. T-23-37 (dispatch inputs): contract inputs only, asserted. T-23-SC: no new package.

## Open items for the orchestrator and later plans

These are the three gaps recorded by 23-07 and what this plan did with each.

1. **Webhook route in the old shape: fixed here.** The route passes the session with `provision_id`; `provision:by-id` is written. The `signup:{id}` record is read later, by 23-25's manifest.
2. **Redis down at the moment an invited, paid checkout completes: still open.** The re-check fails closed, the webhook answers 200, Stripe does not retry, and the payer is not provisioned. Nothing in this plan changes that. It needs a reconciliation path (for example, a periodic look for sessions that completed with an invite claim but no `provision:{sid}` state), or the webhook answering 5xx on a Redis outage so Stripe redelivers while the invite is still unclaimed. Suggested home: 23-14 or a small new plan; the 23-22 dry run should exercise it.
3. **Invite claimed before provisioning, dispatch can fail: still open, with a specific note for 23-14.** If `dispatchProvisioningWorkflow` throws, the state hash stays `triggered` with `failedAttempts 0`, the session lock stays held for an hour, and a Stripe redelivery does nothing (the invite claim blocks it). 23-14's `retryProvisioning` takes the same lock with `SET NX`, so it would answer "Setup is already running" for up to an hour. 23-14 should free the lock and set `failed` with a reason (`unknown` is in the table) when the dispatch itself throws, and decide whether that counts as a failed attempt; note too that `HINCRBY attempt` on a retry after a dispatch that never reached GitHub would start the real run at attempt 2.
4. **For 23-14:** `canRetry` and `refunded` are read as stored, so a `failed` status shows `canRetry false` until 23-14 sets it. `handleProvisionCallback` returns `{updated: boolean}` (false for an older attempt or an expired state); 23-14's failed branch goes after the attempt check and needs `source` added to the schema.
5. **For 23-25:** import `hasValidProvisionToken(authHeader, provisionId, secret)` from `server/utils/provision-handlers.ts`; it is exported for the manifest and ack handlers.
6. **For 23-20:** the composable's `loginUrl` ref, `success.vue` and `ProvisioningComplete.vue` still read `loginUrl`; the status route no longer returns it, so they show nothing, and their tests (which mock `$fetch`) still pass.
7. **Not run:** `requirements mark-complete` for ONB-01 and ONB-02 (the lane rules forbid it); the orchestrator should do it, remembering both are shared with other plans.
8. `.planning/workstreams/v4/STATE.md`, `ROADMAP.md`, `REQUIREMENTS.md` and `.planning/config.json` were not touched.

## Self-Check: PASSED

`shared/provisioning.ts` and `tests/unit/provision-callback-auth.test.ts` exist in the onboarding repo, and the four commits (`bdc0a4d`, `1fc9f1d`, `8533587`, `9d0e85a`) are ancestors of `lane/phase-23` HEAD. The onboarding tree is clean and `git rev-list --count 83b3cf1..HEAD` prints 4.
