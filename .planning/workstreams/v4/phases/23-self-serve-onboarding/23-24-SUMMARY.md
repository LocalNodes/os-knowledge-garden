---
phase: 23-self-serve-onboarding
plan: 24
subsystem: onboarding-gate
tags: [nuxt, ssr, route-middleware, invites, redis, stripe, cli, tdd]

requires:
  - phase: 23-02
    provides: invite utils (addInvite, emailKey, inviteKey), the ln_invite session, event.context.invited, gateDecision's third argument, FakeRedis
provides:
  - app/plugins/invited-state.server.ts, a Nuxt server plugin that copies event.context.invited into useState('ln-invited') during SSR
  - the client launch gate passes that state as the third argument of gateDecision, for a path the gate would refuse
  - scripts/invites/import-wave.mjs (parseArgs, importWave, main), the wave import from the Resend early-access segment
  - scripts/invites/add-pilot.mjs (parseArgs, addPilot, main), one pilot invite with an optional single-use promotion code and an optional test marker
affects: [23-22, 23-23, 23-28]

actuals:
  tokens: 15331
  tasks: 2
  commits: 4
plan_head_before: f423c0613ec73799dcf3c8fc52ba92529c0da52d
plan_head_after: 83b3cf17a77c9d63ce9ea8fd9484ba182a7805de

tech-stack:
  added: []
  patterns:
    - "A server decision is copied into page state for navigation only; the server re-checks the httpOnly session on every gated request"
    - "Operator CLIs export their core as functions with fetch, Redis, Stripe and the invite functions injected, so tests run offline; only the default dependency builder at the bottom reaches real services"
    - "CLIs load the TypeScript invite module through jiti, so the script and the app share one Redis layout instead of a copy"
    - "Errors from Resend, Stripe and Redis are reported by status code or error class only, because their messages can carry an address"

key-files:
  created:
    - app/plugins/invited-state.server.ts
    - scripts/invites/import-wave.mjs
    - scripts/invites/add-pilot.mjs
    - tests/unit/invite-scripts.test.ts
  modified:
    - app/middleware/launch-gate.global.ts
    - tests/unit/launch-gate.test.ts

key-decisions:
  - "The SSR hydration is a Nuxt plugin at app/plugins/invited-state.server.ts, not a Nitro plugin at server/plugins/invited-state.ts: page state lives in the Nuxt app, which a Nitro plugin cannot reach"
  - "The client gate reads the state inside a try/catch and treats any trouble as not invited, so the existing client-gate tests pass unchanged and a missing state keeps the old behaviour"
  - "Only the boolean true counts, both when the plugin copies the server value and when the client gate reads the state"
  - "add-pilot marks a test pilot with a field test=true on the invite hash, written after addInvite; invites.ts is not changed"
  - "add-pilot replaces an open invite for the same address (new invite id, so an older link stops working) and refuses an address whose invite is used"
  - "The CLIs load invites.ts through jiti, which is already in node_modules as a dependency of nuxt; package.json and package-lock.json are unchanged"

requirements-completed: [ONB-01, ONB-04]

duration: about 25 min
completed: 2026-11-07
status: complete
---

# Phase 23 Plan 24: Invited state for client navigation, and the two invite scripts Summary

**An invited person's browser now follows the server's answer: the closed-gate decision is copied into the page state `ln-invited` during server rendering and the client gate uses it, while the server still ignores anything the browser says. Two offline-tested CLI scripts fill the invite list, one by wave from the Resend segment and one by pilot with an optional single-use promotion code, and neither prints an address.**

## Precondition check

Read-only checks on the onboarding checkout (`~/Code/localnodes/localnodes-onboarding`, branch `lane/phase-23`) before any edit: `git merge-base --is-ancestor be22ff3 HEAD` exited 0; the log holds three `feat(23-02)` commits (read, per ruling P-2, as "committed on lane/phase-23"); `git status --porcelain` was empty. HEAD was `f423c06` (23-07).

## Performance

- **Duration:** about 25 min
- **Completed:** 2026-11-07
- **Tasks:** 2 (Task 1 is the tracer)
- **Files:** 4 created, 2 modified, all in the onboarding repo on `lane/phase-23`, nothing pushed

## Accomplishments

- **SSR state (Task 1).** `app/plugins/invited-state.server.ts` runs only during server rendering. It sets `useState('ln-invited')` to true only when `useRequestEvent()?.context.invited === true`, and to false for false, missing, a non-boolean value or no request event. Nuxt serialises page state into the page payload, so the browser starts with the same answer.
- **Client gate (Task 1).** `app/middleware/launch-gate.global.ts` computes the old decision first. Only when that decision is not `pass` does it read the state and call `gateDecision(path, open, invited)`, the same shape as the server middleware. Every other rule is untouched. A state that is not the boolean true counts as not invited.
- **Server still wins (Task 1).** A test sets `ln-invited` true by hand, runs the real server middleware, and posts to every route in `GATED_API`: all return 404. A forged `ln_invite` cookie of the right length with an `x-ln-invited` header gets 404 as well, and no gated handler is reached.
- **Wave import (Task 2).** `import-wave.mjs --wave 1 --kinds "Co-op,Online guild or DAO,Land trust" [--dry-run]` pages `GET /contacts?segment_id=...&limit=100&after=...`, asks `GET /contacts/{id}` only when the list response carries no `properties`, keeps contacts whose `group_kind` matches (case and spaces ignored), leaves out anyone who unsubscribed, skips an address that already has an invite, and writes the rest through the app's own `addInvite` with kind `wave`. It waits between requests (600 ms by default, Resend allows two a second) and honours `Retry-After` on a 429. It prints counts only.
- **Pilot add (Task 2).** `add-pilot.mjs --email ... [--coupon COUPON_ID] [--test] [--wave LABEL] [--dry-run]` writes a kind `pilot` invite. With `--coupon` it calls `stripe.promotionCodes.create({ promotion: { type: 'coupon', coupon }, max_redemptions: 1, metadata: { invite_id } }, { idempotencyKey })`, then stores `promoCodeId` and `promoCode` on the invite and prints the code. With `--test` the invite hash gets `test: true`. An open invite for the same address is replaced; a used one is refused with nothing changed.
- **No address anywhere (Task 2).** Every test that runs a `main` asserts that the captured output holds no `@`, no `example.invalid` and no key or secret, including refusals, Stripe errors, Resend errors, failed writes and bad arguments. Error messages built from Resend, Stripe or Redis never include their message text.

## Task Commits

All in `~/Code/localnodes/localnodes-onboarding`, branch `lane/phase-23`, on top of `f423c06` (23-07):

1. **Task 1 (tracer), RED** - `b8207be` test(23-24): the server's invited decision reaches client navigation, and the browser's claim never reaches the server
2. **Task 1 (tracer), GREEN** - `63fbcf8` feat(23-24): an invited person's browser follows the server's answer, and nobody else's navigation changes
3. **Task 2, RED** - `4926909` test(23-24): the wave import and the pilot add fill the invite list offline and print no address
4. **Task 2, GREEN** - `83b3cf1` feat(23-24): the wave import and the pilot add fill the invite list and print counts, never an address

The Task 2 GREEN commit also carries edits to `tests/unit/invite-scripts.test.ts` made after the RED commit (two expectations corrected, four cases added, see below).

## Tracer gate

Task 1 carries no `gate` attribute and its `<verify>` is automated-only, so under `end-of-phase` the gate is a re-run, not a checkpoint. After the Task 1 commit, `npx vitest run tests/unit/launch-gate.test.ts tests/unit/invites.test.ts` ran again: 2 files, 124 tests, all passing. Then `npm run build` completed with the postbuild claims check `RESULT: PASS`. "Tracer verified end-to-end - expanding".

Beyond the plan's verify, the built server was started on 127.0.0.1 with a throwaway local stand-in for the Upstash REST API (a script in the session scratch directory, never committed, no network beyond loopback): a request to `/onboarding` with no cookie got `302 /#early-access`; the same request with a well-formed `ln_invite` cookie that the stand-in answered as a live session got `200` and its page payload held `"$sln-invited": true`; a POST to `/api/create-checkout` without a cookie got 404. This is a manual check, not a test in the suite.

## Red evidence

- **Task 1:** before the plugin existed, 9 of the 78 tests in `launch-gate.test.ts` failed (the cases that load the plugin or need its state) and the other 69 passed, including every pre-existing case. The cases that already held (hand-set state still 404 on the server; no state still redirects) were true of the 23-02 code and are characterisation of the "never trust the client" rule.
- **Task 2:** before the scripts existed, `invite-scripts.test.ts` failed to load (`Failed to load url ../../scripts/invites/import-wave.mjs`), no test ran.

## Mutation checks

Each line was changed in the source, the test file run, and the line restored (the tree was clean afterwards and the suites green).

| Mutation | Tests that failed |
|----------|-------------------|
| Client gate: pass `false` instead of the state | "flag closed, live invited session: the SSR render keeps the person on /onboarding" and "client navigation to /onboarding passes while closed once the state is true" |
| Client gate: accept any truthy state | "a state that is not the boolean true does not pass the client gate" |
| Plugin: copy anything that is not `undefined` | "keeps the state false when the server decision is false", "only the boolean true counts", "an uninvited SSR decision leaves the state false" |
| Plugin: always true | five cases (false, missing, no event, non-boolean, uninvited) |
| add-pilot: print the address | "prints the created code and counts, never the address or a key" and "prints no address without a coupon either" |
| import-wave: put the Resend response body in the error | "a Resend error stops the run with a status code and nothing else" and "a Resend failure exits non-zero with a status and no address or key" |

## Verification

- `npx vitest run tests/unit/launch-gate.test.ts tests/unit/invites.test.ts`: 124 tests pass (Task 1 verify).
- `npx vitest run tests/unit/invite-scripts.test.ts && npm test`: the new file has 46 tests, the whole onboarding suite is 21 files and 554 tests, all pass (Task 2 verify).
- `npm run build`: complete, postbuild landing-claims check `RESULT: PASS` (run after Task 1 and again after Task 2).
- Acceptance greps: `grep -c ln-invited` is 3 in the plugin and 2 in the client gate; every pre-existing launch-gate test passes unchanged; `package.json` and `package-lock.json` have no diff against `f423c06`.
- Real CLI path, offline: with `node --import` preloading a canned `api.resend.com` response and a loopback Upstash stand-in, `import-wave.mjs --dry-run` and `add-pilot.mjs --dry-run` ran under plain Node (jiti loading `server/utils/invites.ts`) and printed counts only. Nothing reached Resend, Upstash or Stripe.

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 1 - Bug] The SSR plugin is a Nuxt plugin at a different path**
- **Found during:** Task 1
- **Issue:** the plan lists `server/plugins/invited-state.ts` and says a server plugin copies the value into `useState`. `server/plugins/*` are Nitro plugins; `useState` and the payload belong to the Nuxt app, which a Nitro plugin cannot reach (the Nitro hooks, `render:html` and `render:response`, run after the payload is built).
- **Fix:** the file is `app/plugins/invited-state.server.ts` (a Nuxt plugin that runs only during SSR). Its job is the plan's job. The research note (Q1) allowed "a server plugin or in app.vue setup".
- **Files modified:** `app/plugins/invited-state.server.ts`
- **Commit:** `63fbcf8`
- **Consequence for the orchestrator:** the plan's `files_modified`, `artifacts[0].path` and the acceptance grep name `server/plugins/invited-state.ts`, which does not exist. The content check (`ln-invited` at least once) holds for the new path.

**2. [Rule 3 - Blocking] The client gate reads the state inside a try/catch**
- **Found during:** Task 1
- **Issue:** the pre-existing client-gate tests define only `defineNuxtRouteMiddleware`, `useRuntimeConfig` and `navigateTo`, and the plan forbids editing them. A bare `useState` call throws a ReferenceError there.
- **Fix:** `invitedByServer()` wraps the read in try/catch and returns false on any error, and the state is read only for a path the gate would refuse, as the server does. In the real app `useState` is always present, so this changes nothing there except that an unexpected failure means "not invited", which is the old behaviour.
- **Files modified:** `app/middleware/launch-gate.global.ts`
- **Commit:** `63fbcf8`

**3. [Rule 2 - Missing critical] `add-pilot` refuses a used invite and replaces an open one**
- **Found during:** Task 2
- **Issue:** `addInvite` is a plain `HSET`: run on an address whose invite was already used, it would set the status back to `open` and give a second site for one invite.
- **Fix:** `addPilot` reads the invite first, refuses any status other than `open` (nothing changed, no Stripe call), and for an open one writes a fresh invite id (an older sign-in link then fails the id match in `handleInviteVerify`).
- **Files modified:** `scripts/invites/add-pilot.mjs`
- **Commit:** `83b3cf1`

**4. [Rule 2 - Missing critical] Failures are reported by error class and status**
- **Found during:** Task 2, running the real CLI against a loopback stand-in
- **Issue:** the first version counted a failed write and said nothing more. A malformed stand-in reply made every write fail and the operator could not tell why. The stand-in was at fault, but silent failure is hostile to the person running a one-off import.
- **Fix:** the import prints `N failed (...): <error class and status>`, never a message. Tests cover it.
- **Files modified:** `scripts/invites/import-wave.mjs`, `tests/unit/invite-scripts.test.ts`
- **Commit:** `83b3cf1`

**Total deviations:** 4 auto-fixed (1 bug, 1 blocking, 2 missing-critical).

### Choices and notes (none are bug fixes)

- **Branch name.** `lane/phase-23` instead of the plan's `feat/23-24-invite-client`, by ruling P-2.
- **How the test pilot is marked.** `InviteInput` has no test field, and `invites.ts` is outside this plan's files, so `add-pilot --test` writes `test: true` into the invite hash after `addInvite`. Nothing reads it yet. 23-22 uses `add-pilot --test --coupon`, and 23-23's "before the first non-test pilot" gate can read it.
- **How the CLIs reach the TypeScript invite module.** Plain Node cannot import `server/utils/invites.ts` (its own imports have no file extensions). The CLI entry loads it through `jiti`, which `nuxt` already pulls into `node_modules` (2.6.1, a non-dev entry in the lockfile). It is not in `package.json`, so no dependency was added. If a later Nuxt upgrade drops `jiti`, the scripts fail to start with a module-not-found error and `jiti` would then have to be added on purpose.
- **Environment variable names.** The scripts use the plan's names (`RESEND_API_KEY`, `RESEND_SEGMENT_ID`, `UPSTASH_REDIS_REST_URL`, `UPSTASH_REDIS_REST_TOKEN`, `INVITE_HASH_SECRET`, `STRIPE_SECRET_KEY`), not the app's `NUXT_*` names. `--dry-run` on `import-wave` still needs Resend and Redis (it reads the segment and the invite list); it writes nothing. `--dry-run` on `add-pilot` needs only the Redis and secret variables.
- **The wave label reads back as a number.** Redis (and Upstash) parse a stored `"1"` back as the number 1. The tests compare it as text. Anything that reads `wave` later should wrap it in `String()`.
- **The Resend list response and `properties`.** Research marked "does the list response carry `properties`" as assumed. The script handles both cases and only calls `GET /contacts/{id}` when `properties` is absent. The first real run will show which case Resend is in (the count of contacts read versus the request count does not appear in the output, so a slow first run is the sign).
- **The address is on the command line.** `add-pilot --email` takes the address as an argument, so it sits in the operator's shell history. The scripts never print it, but they cannot hide what was typed.
- **Landing-claims check.** The check scans the built landing page and the sign-up pages, not `scripts/`; the buyer words in `--kinds` therefore never reach it, and D-22 is respected because they are operator input only.

## Authentication Gates

None. No real Stripe, Upstash, Resend, GitHub, Vercel or Coolify call was made. The only network use was loopback during the manual built-server check described above.

## Known Stubs

None.

## Threat Flags

None beyond the plan's threat model. T-23-70 (client state as elevation): the state is a copy of a server decision, only the boolean true counts on either side, and a test sets it by hand and still gets 404 from every gated API route. T-23-71 (script output): asserted in tests, mutation-checked, secrets never printed. T-23-72 (promotion code tampering): `max_redemptions: 1` and `metadata.invite_id` are set at creation and asserted. T-23-SC: no new package; `package.json` and `package-lock.json` are unchanged.

## Open items for the orchestrator and later plans

- **23-28 (invite pages) must start a fresh page load after sign-in.** The state is set only while the server renders a page. After `POST /api/invite/verify` sets the cookie, a client-side `navigateTo('/onboarding')` from the verify page still sees `ln-invited` false and bounces to the early-access form. The verify page should go to `/onboarding` with `navigateTo('/onboarding', { external: true })` (a full load) or set the state itself after a successful verify. Either is safe, because the server decides.
- **Stale state after the 2-hour session ends.** The state stays true in an open tab until the next full load. The server then refuses the gated API calls (404), so nothing is exposed; the page just shows its error path. The 23-19 and later form code should treat a 404 from a gated route as "sign in again".
- **Plan path mismatch.** The plan and the validation docs name `server/plugins/invited-state.ts`; the file is `app/plugins/invited-state.server.ts`. Plans that cite the old path (a grep, a files list) need the new one.
- **Not run:** `requirements mark-complete` for ONB-01 and ONB-04 (the lane rules forbid it); ONB-01 is shared with other plans, and ONB-04 also depends on 23-15's check-before-checkout.
- **The scripts have never run against the real services.** Their first run is Tom's or the orchestrator's: start with `--dry-run` on each.
- `.planning/workstreams/v4/STATE.md`, `ROADMAP.md`, `REQUIREMENTS.md` and `.planning/config.json` were not touched.

## Self-Check: PASSED

All six files exist in the onboarding repo (`app/plugins/invited-state.server.ts`, `app/middleware/launch-gate.global.ts`, `tests/unit/launch-gate.test.ts`, `scripts/invites/import-wave.mjs`, `scripts/invites/add-pilot.mjs`, `tests/unit/invite-scripts.test.ts`), the four commits (b8207be, 63fbcf8, 4926909, 83b3cf1) are ancestors of `lane/phase-23` HEAD, the onboarding tree is clean, and `rev-list --count f423c06..HEAD` prints 4.
