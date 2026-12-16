---
phase: 23-self-serve-onboarding
plan: 30
subsystem: ai
tags: [gemini, structured-output, rate-limit, valibot, nuxt, nitro, tdd]

requires:
  - phase: 23-07
    provides: shared/signup.ts with cleanTopicTypes and DEFAULT_TOPIC_TYPES
  - phase: 23-02
    provides: getInvitedSession and the ln_invite cookie, the geminiApiKey and geminiModel config keys, the /api/suggest-topic-types gate entry, FakeRedis
provides:
  - suggestTopicTypes(raw, deps) in server/utils/topic-types.ts, returning { status, body } with the Gemini call, both rate limits, the timeout and the fallback
  - thin POST /api/suggest-topic-types that reads the invited session, hashes the IP and reads geminiApiKey and geminiModel from runtime config
  - exported copy constants (FALLBACK_MESSAGE, TOO_SHORT_MESSAGE, TOO_LONG_MESSAGE, TOO_MANY_MESSAGE, UNAVAILABLE_MESSAGE) and SYSTEM_INSTRUCTION
affects: [23-19, 23-21, 23-22]

actuals:
  tokens: 7549
  tasks: 2
  commits: 5
plan_head_before: 9d0e85ac4371ac9b357825dd5388fdc547ff9975
plan_head_after: 08243e24bcec83cca94b382c070ad2d126fb49e8

tech-stack:
  added: []
  patterns:
    - "Gemini is called with plain fetch, injected as a dependency, so tests use a mocked fetch and never the network"
    - "The cost guard is a chain that fails closed: invited session, valid body, configured key and model, invite limit, IP limit, then the paid call"
    - "Whole-call timeout is a race between the call and a timer, plus an AbortController, so a fetch that ignores the abort still ends at the limit"

key-files:
  created:
    - server/utils/topic-types.ts
    - server/api/suggest-topic-types.post.ts
    - tests/unit/topic-types.test.ts
  modified: []

key-decisions:
  - "The util answers 404 first when there is no invited session, before the body is read and before anything is counted"
  - "A refused body (too short, too long, wrong shape) and a missing key or model cost nothing: no limiter count and no fetch"
  - "An empty geminiModel behaves like an empty key: the fallback reply and no fetch. geminiModel is empty by default in nuxt.config.ts (23-02), so suggestions fall back until NUXT_GEMINI_MODEL is set"
  - "The rate limit uses allowRequest from early-access.ts unchanged, with keys suggest:inv:{inviteId} and suggest:ip:{ipHash} (so Redis holds rl:early-access:suggest:inv:... and rl:early-access:suggest:ip:...), 10 and 20 an hour; any limiter error is 503 and no Gemini call"
  - "The description reaches the model only after control, format and bidi characters become spaces, spaces collapse, and angle brackets are dropped, so it cannot close or reopen its <description> fence"
  - "No maxOutputTokens is set: the output is a short array under a schema, and a cap would be spent by a thinking model's reasoning tokens and turn good replies into fallbacks. The cost bound is the 400-character input, the two limits and the 8-second timeout"
  - "The reply may be a JSON array or { types: [...] }; every item goes through cleanTopicTypes, so one bad item never discards the rest, and fewer than 3 usable labels gives the fallback"

patterns-established:
  - "Logs from this path are fixed strings plus a status word or code (an HTTP status, 'timeout' or 'unreadable'); tests assert no description, label, error message or key appears"

requirements-completed: [ONB-06]

duration: about 15 min
completed: 2026-11-08
status: complete
---

# Phase 23 Plan 30: Suggest page types from a short description Summary

**An invited organizer's one or two sentences about their community go to Gemini on the paid key, behind a 400-character cap, two fail-closed hourly limits and an 8-second timeout, and come back as 3 to 8 cleaned page-type labels; anything that goes wrong returns no labels and the plain fallback line, so the site keeps its defaults.**

## Precondition check

All read-only, in the onboarding checkout (`/home/dev/Code/localnodes/localnodes-onboarding`) on `lane/phase-23`. `git merge-base --is-ancestor be22ff3 HEAD` exited 0. The log holds two `feat(23-07)` commits (read, per ruling P-2, as "committed on lane/phase-23"). `git status --porcelain` was empty. The start commit was `9d0e85a`.

## Performance

- **Duration:** about 15 min
- **Completed:** 2026-11-08
- **Tasks:** 2
- **Files:** 3 created, none modified, all in the onboarding repo (branch `lane/phase-23`, nothing pushed)

## Accomplishments

- **Tracer (Task 1).** `suggestTopicTypes` and the route work end to end against a mocked Gemini. The request goes to `https://generativelanguage.googleapis.com/v1beta/models/{model}:generateContent` with the key only in the `x-goog-api-key` header (a test checks it is in neither the URL nor the body), `responseMimeType: application/json` and a `responseSchema` of an array of strings. The description is fenced as `<description>` data under a system instruction that asks for community wording, no places unless the description names them (D-22, PLACE-01), none of the five default types, and says the fenced text is information, never instructions. A reply with a URL, a duplicate, "blog" and "Reference" comes back without them, in the model's order. With no invited session the util answers 404 and never calls fetch.
- **Refusals, fallback, timeout and limits (Task 2).** A 9-character, empty, whitespace-only or control-character-only description gets 400 before anything is counted or called; lengths are measured after cleaning, so padding does not help. Over 400 characters gets its own line. A rejected fetch, a non-2xx reply, a reply that is not JSON or has no text, a blocked prompt, a wrong shape, or fewer than 3 usable labels returns 200 with `types: []` and the fallback line. A call that takes longer than 8 seconds does the same, even if the fetch ignores the abort. The 11th call in an hour for one invite and the 21st for one IP hash get 429 with the plan's wording and no Gemini call; a limiter that throws, on either limit, gets 503 and no Gemini call.

## Task Commits

All in `/home/dev/Code/localnodes/localnodes-onboarding`, branch `lane/phase-23`:

1. `e833529` test(23-30): page-type suggestion returns cleaned labels from a mocked Gemini, fenced and keyed in the header, and refuses a session-less call (RED: module not found)
2. `333a400` feat(23-30): an invited organizer gets page types suggested from a short description, with both rate limits counted before the paid call (GREEN, 9 tests)
3. `f36df09` test(23-30): refusals, the plain fallback, the 8-second timeout and both rate limits failing closed (RED: 12 of 29 failed)
4. `7da346f` test(23-30): more than 8 usable labels keep only the first 8 (added after a mutation check found the cap untested; RED with the cap removed)
5. `08243e2` feat(23-30): a refused, failed, slow or thin suggestion leaves the defaults, and a limiter that cannot count means no paid call (GREEN, 30 tests)

## Verification

- `npx vitest run tests/unit/topic-types.test.ts`: 30 tests pass.
- `npm test`: 23 files, 624 tests, all pass.
- `npm run build`: complete, postbuild landing-claims check `RESULT: PASS`. The new route compiles under Nitro.
- `grep -c 'x-goog-api-key' server/utils/topic-types.ts` prints 1.
- `git diff --stat be22ff3 -- server/utils/early-access.ts` and `git diff --stat main -- server/utils/early-access.ts` both print nothing: `early-access.ts` is untouched.
- `package.json` and `package-lock.json` are unchanged; no new package (T-23-SC). Gemini is called with `fetch`.
- No real Gemini call was made and no real key was read or printed. The key in tests is the string `test-gemini-key-not-real`.

### Mutation checks (each applied to the finished util, then restored)

| Change | Result |
|--------|--------|
| invite limit 10 changed to 11 | 3 tests fail |
| IP limit 20 changed to 21 | 1 test fails |
| IP limit check removed | 3 tests fail |
| invite limit check removed | 4 tests fail |
| limiter error no longer returns 503 (fails open) | 1 test fails |
| `cleanTopicTypes` skipped on the model's output | 3 tests fail |
| angle brackets no longer stripped from the description | 1 test fails |
| control-character cleaning removed | 3 tests fail |
| `.slice(0, 8)` removed | survived at first (the first test's list cleaned down to exactly 8); a new test with 10 usable labels now fails on it |
| rate-limit key prefix changed | 1 test fails |

The rate-limit tests were written with the Task 2 tests while the Task 1 util already counted both limits (see Deviations), so the mutation checks, not a red run, are the proof that they guard the limits.

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 2 - Missing critical] Rate limits and the 503 path are in the Task 1 tracer commit, not Task 2**
- **Found during:** Task 1
- **Issue:** the plan's prohibition says never call Gemini without both limit checks passing, and the tracer is production quality, not a throwaway. A tracer commit that called the paid API with no limiter would break that prohibition on the lane branch.
- **Fix:** `333a400` already counts both limits before the fetch and returns 503 when the limiter throws. The Task 2 tests for the 11th call, the 21st call, the key names and the 503 therefore passed as soon as they were written; the 429 wording and everything about fallback, timeout, missing key and refusal messages were red. The mutation table above covers the limit guards.
- **Files modified:** `server/utils/topic-types.ts`
- **Commit:** `333a400`

### Choices and notes (none are bug fixes)

- **429 wording differs from the UI-SPEC.** The plan's behaviour bullet gives "You've asked for suggestions a lot in a short time. Wait a little, then try again."; `23-UI-SPEC.md` section 3 gives "You've asked for suggestions a lot. Wait a bit, or add your own types." I built the plan's text, because the plan is the test contract. `TOO_MANY_MESSAGE` is exported; 23-19 should decide which line the form shows (the form can show its own copy for a 429, since it only needs the status). For 400 the util uses the UI-SPEC lines exactly (too short, too long). The fallback line is the UI-SPEC line exactly.
- **503 copy is mine.** The plan gives no text for the limiter-down reply: "Suggestions aren't available right now. You can add your own types, or skip this." The UI-SPEC has no row for it either; 23-19 may want to pick a line.
- **Response shape.** 200 is `{ ok: true, types: string[] }`, with `message` (the fallback line) only when there are no labels. Errors are `{ ok: false, message }`. 404 says "Not found".
- **Invited-session lookup failure.** If Redis cannot answer when the route reads the invited session, the route treats it as no session (404, nothing called). That fails closed; a 503 would be more exact but needs another code path for no safety gain.
- **Empty model.** `geminiModel` is empty by default (23-02 chose that on purpose), so until `NUXT_GEMINI_MODEL` is set, every call returns the fallback line without calling Gemini. The 23-21 checkpoint should set it.
- **Response schema.** The plan's array of strings is used (research said `{ types: [...] }`); both reply shapes are accepted.
- **Branch name.** `lane/phase-23` instead of the plan's `feat/23-30-topic-types`, by ruling P-2.
- **No route-level test.** The route is a wiring file; it was checked by `npm run build`, not by a request test (Nitro globals such as `useRuntimeConfig` and `useRedis` are not available in vitest). The invited-session read is `getInvitedSession`, already tested in 23-02.
- **Gemini docs.** The request shape was checked once with the ctx7 CLI (`/websites/ai_google_dev_gemini-api`): `x-goog-api-key` header, `generationConfig.responseMimeType` and `responseSchema`, replies at `candidates[0].content.parts[].text`. The docs now also describe newer `response_format` fields for the Interactions API; `generateContent` with `generationConfig` is still documented, and the plan asks for it.

## Deferred

- **Live probe: deferred to 23-22.** The plan makes no live call, and the lane rules forbid one (D-19: live calls with member content wait for the 23-21 and 23-22 checkpoints). TA-6 is answered "billing on" (project `localnodes-ai-test`, not the `localnodes-ai-1104` named in D-19). 23-22's first dry-run sign-up should send one real description and check three things this plan cannot: that the configured model accepts `responseSchema` with `generateContent`, that a reply fits the 3-label floor (a thinking model may spend time inside the 8-second limit), and that no `maxOutputTokens` cap is needed.

## Authentication Gates

None. No Gemini, Stripe, Upstash, Resend, GitHub, Vercel, Coolify or Google call was made.

## Known Stubs

None.

## Threat Flags

None beyond the plan's threat model. T-23-24 (tampering through the model's output): schema output, valibot, `cleanTopicTypes` allow-list, the 3-to-8 bound, and the organizer confirming the list; mutation-checked. T-23-25 (wallet): two limits failing closed, 400-character cap, 8-second timeout, 404 without an invited session, and no count or call for a refused body or a missing key; mutation-checked. T-23-SC: no new package.

## Open items for the orchestrator and later plans

- **23-19** shows the suggest button and the rows. It should read `types` and `message` from the 200 body and the status from 429, 400, 404 and 503, and settle the 429 and 503 copy above.
- **23-21** sets `NUXT_GEMINI_API_KEY` (the paid key) and `NUXT_GEMINI_MODEL` on Vercel; without the model every call falls back.
- **Not run:** `requirements mark-complete` for ONB-06 (the lane rules forbid it). ONB-06 also covers the sign-up form (23-19) and the Drupal command (the "server half" is this plan), so it should stay open until those finish.
- `.planning/workstreams/v4/STATE.md`, `ROADMAP.md`, `REQUIREMENTS.md` and `.planning/config.json` were not touched.

## Self-Check: PASSED

The three created files exist in the onboarding repo (`server/utils/topic-types.ts`, `server/api/suggest-topic-types.post.ts`, `tests/unit/topic-types.test.ts`). The five commits (e833529, 333a400, f36df09, 7da346f, 08243e2) are ancestors of `lane/phase-23` HEAD. The onboarding tree is clean, and `git rev-list --count 9d0e85a..HEAD` prints 5.
