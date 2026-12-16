---
phase: 23-self-serve-onboarding
plan: 07
subsystem: payments
tags: [stripe, checkout, webhook, invites, redis, valibot, nuxt, tdd]

requires:
  - phase: 23-02
    provides: invite utils, the ln_invite invited session, FakeRedis, the config keys (inviteHashSecret) and the gate list
provides:
  - handleCreateCheckout(raw, deps) in server/utils/checkout.ts and a thin POST /api/create-checkout wrapper
  - the signup:{provisionId} Redis hash (subdomain, community name, invited email, invite id, confirmed page types, aiProvider gemini, aiKeySource platform; two-day life)
  - claimInvitedCheckout(redis, secret, session) and the optional isInvitedCheckout dep on the webhook
  - shared/signup.ts with signupBodySchema, topicTypeLabelSchema, cleanTopicTypes and DEFAULT_TOPIC_TYPES
  - inviteKey exported from server/utils/invites.ts
affects: [23-11, 23-15, 23-17, 23-19, 23-30]

actuals:
  tokens: 11066
  tasks: 2
  commits: 4
plan_head_before: e0e5e8c8a29b31c6f0a4e0f1539b5f26b8b4b26e
plan_head_after: f423c0613ec73799dcf3c8fc52ba92529c0da52d

tech-stack:
  added: []
  patterns:
    - "Checkout and webhook decisions are pure functions with Stripe, Redis and the invited session injected; the route files only wire them up"
    - "The server writes the invited flag into Stripe metadata, and the webhook never trusts it alone: it re-reads the invite and claims it with SET NX"
    - "Mutation checks on every guard line, each shown to turn a named test red"

key-files:
  created:
    - shared/signup.ts
    - server/utils/checkout.ts
    - tests/unit/checkout.test.ts
    - tests/unit/stripe-webhook-invited.test.ts
  modified:
    - server/api/create-checkout.post.ts
    - server/utils/stripe-webhook.ts
    - server/api/stripe-webhook.post.ts
    - server/utils/invites.ts
    - tests/unit/create-checkout.test.ts

key-decisions:
  - "The paying email for an invited checkout is the one on the invited session record. The checkout body schema has no email field for the invited path; a form email is read only when the public flag is open and there is no session"
  - "A closed-flag webhook acts only on checkout.session.completed with metadata.invited 'true', and only when claimInvitedCheckout returns true. Any error inside the re-check, Redis being down included, counts as false (the plan's rule: fail closed)"
  - "The payer's email is read from customer_details first, then customer_email, and hashed with the same HMAC as the invite list"
  - "The invite claim is SET invite:u:{inviteId} {sessionId} NX with no expiry; the invite hash is then marked used, and a failure of that second write does not stop provisioning, because the claim already blocks a second site"
  - "Checkout refuses a gone or mismatched invite with 404 and a used or already-claimed invite with 409 and the plan's message; the route turns the message into statusText so the existing form toast shows it"
  - "The open-flag path with no invited session is left exactly as it was: email from the form, email in metadata, no provision_id, no signup record"

patterns-established:
  - "Webhook logs stay type-only; tests assert that no email, invite id or provision id appears in any captured log"

requirements-completed: [ONB-01, ONB-06]

duration: about 35 min
completed: 2026-11-08
status: complete
---

# Phase 23 Plan 07: Checkout and webhook for invited people Summary

**An invited person's checkout now uses the email on their server-side session, carries the confirmed page types in a signup record, and the Stripe webhook provisions it while the sign-up flag is closed only after the invite is re-read, matched to the paying email and claimed once with SET NX.**

## Precondition check

All read-only, from the onboarding checkout at `e0e5e8c` on `lane/phase-23`: `git merge-base --is-ancestor be22ff3 HEAD` exited 0 (the lane is based on be22ff3), the log holds three `feat(23-02)` commits (read, per ruling P-2, as "committed on lane/phase-23"), and `git status --short` was clean.

## Performance

- **Duration:** about 35 min
- **Completed:** 2026-11-08
- **Tasks:** 2
- **Files:** 4 created, 5 modified, all in the onboarding repo (`~/Code/localnodes/localnodes-onboarding`, branch `lane/phase-23`, nothing pushed)

## Accomplishments

- **Create-checkout (Task 1).** While `NUXT_LAUNCH_OPEN` is closed, a request without a live invited session gets 404 before anything else happens: Stripe is not called and nothing is written. With a session, `customer_email` is the session record's email. The body schema (`signupBodySchema`) has no email field, so an email in the body is stripped before the handler sees it; a test posts a different address and checks it appears nowhere in the Stripe call. Metadata and `subscription_data.metadata` hold exactly `invited: 'true'`, `invite_id`, `provision_id` (22 characters of base64url), `subdomain` and `communityName`. No email goes into metadata.
- **Sign-up record (Task 1).** Before Stripe is called, `signup:{provisionId}` is written as a hash with the subdomain, community name, invited email, invite id, the cleaned page types, `aiProvider: gemini` and `aiKeySource: platform`, with a 172800-second expiry. The page types are the organizer's confirmed list after `cleanTopicTypes`: trimmed, spaces collapsed, invalid labels dropped, case-insensitive duplicates dropped, and the defaults Blog, Content, Dialog, News and Reference dropped. A list of only defaults is stored as an empty list, so no page type the organizer did not confirm is ever created. `provision:by-id` is 23-11's.
- **Webhook (Task 1).** `WebhookDeps` gains an optional `isInvitedCheckout`. Inside the closed branch, only `checkout.session.completed` with `metadata.invited === 'true'` calls it, and `onCheckoutCompleted` runs only when it returns true; every other path keeps the old 200 and the type-only log line. `claimInvitedCheckout` reads `invite:e:{HMAC(payer email)}`, requires status `open` and an `inviteId` equal to `metadata.invite_id`, takes `SET invite:u:{inviteId} {sessionId} NX` (no expiry), then marks the invite `used`. The payment status is never read: a test runs `no_payment_required`, `paid` and `unpaid` sessions and all three provision (Pitfall 9).
- **Refusals and replays (Task 2).** Checkout now re-reads the invite for an invited session. A gone invite or one with another id gets 404. An invite with status `used`, or one already claimed in `invite:u`, gets 409 with "This invite has already been used to set up a site." and no Stripe call. The same signed event delivered twice provisions once, even if the second delivery carries a different session id. A forged signature still gets 400 and does not reach the re-check. With the flag open the re-check is never consulted and the old behaviour holds.
- **Open-flag checkout unchanged.** With the flag open and no invited session, the Stripe call is exactly what the old route sent (email from the form, email in metadata, cancel URL `/cancel`), and a test asserts the full parameter object. The old test file asserted a `/onboarding` cancel URL on a pasted copy of the logic; the real route has always sent `/cancel`, so that is what is kept.

## Task Commits

All in `~/Code/localnodes/localnodes-onboarding`, branch `lane/phase-23`, on top of `e0e5e8c` (23-02):

1. **Task 1 (tracer), RED** - `8399849` test(23-07): invited checkout takes the session email and carries the confirmed page types, and the closed webhook acts only after the invite re-check
2. **Task 1 (tracer), GREEN** - `57b6628` feat(23-07): an invited person's checkout provisions while the sign-up flag is closed, and nothing else does
3. **Task 2, RED** - `75b071c` test(23-07): a used invite, an expired session and a mismatched invite never reach checkout or provisioning, and the open-flag paths stay as they were
4. **Task 2, GREEN** - `f423c06` feat(23-07): checkout refuses a used, missing or mismatched invite, and the page-type cleaner builds under Nitro

## Tracer gate

Task 1 carries no `gate` attribute, its `<verify>` is automated-only, and `workflow.human_verify_mode` is the default `end-of-phase`, so the gate is a re-run, not a checkpoint. After the Task 1 commit the verify command ran again (4 files, 96 tests, all passing) and `grep -c 'body.email' server/utils/checkout.ts` printed 0: "Tracer verified end-to-end - expanding".

## Red evidence

- **Task 1:** before the code existed, the three new test files failed (9 failed, 6 passed on the run before any source file was written; two files failed to load because `shared/signup.ts` and `server/utils/checkout.ts` did not exist).
- **Task 2:** to get a real red, the first handler was committed without the invite re-read. Four cases then failed on behaviour: used invite (409 and message), already-claimed invite, gone or mismatched invite (404), and the refusal-log case. The other Task 2 cases (expired session, forged signature, invite_id mismatch, open-flag unchanged) were already true of the Task 1 code, so they are characterization tests; each guard behind them was mutation-checked instead (below).

## Mutation checks

Each line was changed in the source, the invited and closed test files run, and the line restored. Every change turned at least one named test red:

| Mutation | Tests that failed |
|----------|-------------------|
| Webhook: drop the `metadata.invited === 'true'` condition | "metadata that does not say invited is ignored, even if the re-check would pass" |
| Webhook: SET without NX | "two deliveries at the same moment: exactly one wins" and "a claim already held by another session blocks" |
| Webhook: drop the `invite_id` equality | "an event whose invite_id names another invite does nothing" |
| Webhook: drop the `status === 'open'` check | "an invite that is not open (used) blocks" |
| Webhook: read `customer_email` before `customer_details` | "prefers the email Stripe recorded for the payer" |
| Webhook: hash a fixed email, not the payer's | three cases, including "an email whose hash is not the invite's does nothing" |
| Checkout: take the form email for an invited session | "Stripe gets the invited email" and "the session email wins over the form, even while open" |
| Checkout: drop the used-status check | "refused with the used message" and the refusal-log case |
| Checkout: drop the already-claimed check | "refused even if its status still reads open" |
| Checkout: drop the closed-and-no-session 404 | four cases |

## Verification

- `npm test` in the onboarding repo: 20 files, 493 tests, all pass.
- `npm run build`: complete, postbuild landing-claims check `RESULT: PASS`.
- Plan commands: the Task 1 verify (4 files) and the Task 2 verify (checkout, stripe-webhook-invited, stripe-webhook, plus the full suite) pass.
- `git diff --stat e0e5e8c HEAD` shows no change to `stripe-webhook-closed.test.ts`, `launch-gate.test.ts` or `stripe-webhook.test.ts`.
- `grep -c 'body.email' server/utils/checkout.ts` prints 0. No `console.*` call in `checkout.ts`, `shared/signup.ts` or `stripe-webhook.ts`.
- Every case that captures logs asserts they hold no test email, no invite id and no provision id.

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 1 - Bug] The first `cleanTopicTypes` broke `npm run build`**
- **Found during:** Task 2, running the full build
- **Issue:** with a `for ... of` loop and `continue` in `cleanTopicTypes`, the Nitro prerender step failed: `shared/signup.ts:1:13: ERROR: Expected "as" but found "}"` (esbuild called directly on the file is fine, and the vitest run passed). I bisected by chopping the function: the cause is somewhere in that loop version of the function body; removing any single line did not help, and a one-line stub built. I did not find which tool misreads the file.
- **Fix:** rewrote `cleanTopicTypes` as filters and maps with the same behaviour. Its tests passed unchanged and the build is clean.
- **Files modified:** `shared/signup.ts`
- **Commit:** `f423c06`

**2. [Rule 2 - Missing critical] DNS-label rule on the subdomain at checkout**
- **Found during:** Task 1
- **Issue:** the plan names only the 3 to 63 length for the subdomain. The onboarding CLAUDE.md fixes the rule as 3 to 63 characters and the DNS-label regex `^[a-z0-9]([a-z0-9-]*[a-z0-9])?$`, and the subdomain ends up in an FQDN. The old route never applied the regex at checkout.
- **Fix:** `signupBodySchema.subdomain` includes the regex; tests reject `Not_A-Label` and `-cascadia`.
- **Files modified:** `shared/signup.ts`
- **Commit:** `57b6628`

**3. [Rule 3 - Blocking] `inviteKey` had to be exported**
- **Found during:** Task 1
- **Issue:** the webhook claim and the checkout re-read both need the `invite:e:{HMAC}` key, and `invites.ts` kept the helper private. `invites.ts` is not in the plan's file list.
- **Fix:** added `export` to `inviteKey`, with a one-line comment. No other change to that file.
- **Files modified:** `server/utils/invites.ts`
- **Commit:** `57b6628`

### Choices and notes (none are bug fixes)

- **Branch name.** `lane/phase-23` instead of the plan's `feat/23-07-checkout`, by ruling P-2.
- **Where the claim lives.** The plan put the `isInvitedCheckout` implementation in `stripe-webhook.post.ts`. It is an exported function, `claimInvitedCheckout`, in `server/utils/stripe-webhook.ts`, so tests run it against FakeRedis; the route passes a one-line wrapper that supplies `useRedis()` and `config.inviteHashSecret`.
- **Open-flag form email.** The plan's acceptance grep (`body.email` count 0) and its "open-flag behaviour is unchanged" rule pull in two directions. The checkout schema reads a form email as an `unknown` field and validates it only on the open, uninvited path; the invited path never reads it.
- **Redis is optional in the deps.** An uninvited checkout while open never touches Redis, as before; the route passes `useRedis()` only when there is a session.
- **Page-type label rule.** Letters and digits are matched with `\p{L}` and `\p{N}`, so accented letters pass ("Café Notes").
- **OnboardingForm.vue** still posts an email. It is ignored for an invited session and used on the open path. The client changes belong to 23-19 and later.
- **Onboarding CLAUDE.md** still says checkout stashes the email in metadata; that is now true only of the open path. I did not edit it (not in the plan's files).

## Authentication Gates

None. No real Stripe, Upstash or Resend call was made; Stripe signing in tests is offline and the secrets are test strings.

## Known Stubs

None.

## Threat Flags

None beyond the plan's threat model. T-23-22 (spoofed email): session email only, body email stripped, tested and mutation-checked. T-23-23 (webhook while closed): invited metadata plus re-check plus SET NX, one site per invite. T-23-26 (logs): type-only and status-only lines, asserted in tests. T-23-SC: no new package, `package-lock.json` unchanged.

## Open items for the orchestrator and later plans

- **23-11 (provision by id).** The webhook route's `onCheckoutCompleted` still calls `triggerProvisioning` with the old `{ subdomain, communityName, email }` shape. For an invited session it works because Stripe keeps `customer_email` on the session, but the `provision_id` in the metadata and the `signup:{provisionId}` record are not read yet. 23-11 should read both, and write `provision:by-id`. The open-flag path has no `provision_id` and no signup record; if the public flag opens before 23-11 reworks it, that path will need the same treatment.
- **Fail closed during a Redis outage.** If Redis is down when an invited, paid checkout completes, the re-check returns false, the webhook answers 200 and Stripe does not retry, so a paying person is not provisioned and nothing is queued. This follows the plan ("any failure returns false"). A reconciliation or retry path should cover it; the 23-11 retry and refund work is the natural home, and the 23-22 dry run should look at it.
- **Claim held before provisioning.** The invite claim is taken before `onCheckoutCompleted` runs. If `triggerProvisioning` then throws (a failed GitHub dispatch), Stripe retries the event, the claim is already held, and the retry does nothing. Today `triggerProvisioning`'s own one-hour lock behaves the same way. The retry flow in 23-11 has to start provisioning from its own state, not from a webhook redelivery.
- **Not run:** `requirements mark-complete` for ONB-01 and ONB-06 (the lane rules forbid it); the orchestrator should do it, remembering ONB-01 is shared with other plans.
- `.planning/workstreams/v4/STATE.md`, `ROADMAP.md`, `REQUIREMENTS.md` and `.planning/config.json` were not touched.

## Self-Check: PASSED

All four created files exist in the onboarding repo (`shared/signup.ts`, `server/utils/checkout.ts`, `tests/unit/checkout.test.ts`, `tests/unit/stripe-webhook-invited.test.ts`), and the four commits (8399849, 57b6628, 75b071c, f423c06) are ancestors of `lane/phase-23` HEAD. The onboarding tree is clean and `rev-list --count e0e5e8c..HEAD` prints 4.
