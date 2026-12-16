---
phase: 23-self-serve-onboarding
plan: 02
subsystem: auth
tags: [invites, magic-link, hmac, redis, launch-gate, resend, nuxt, tdd]

requires:
  - phase: 22.1-localnodes-brand-design-system
    provides: 22.1-08 token file and nuxt.config.ts edits, committed on lane/phase-23 before this plan (ruling P-2)
provides:
  - invite list in Redis keyed by HMAC-SHA256 of the lower-cased address (server/utils/invites.ts)
  - one-time sign-in token (32 random bytes, SHA-256 stored, 15 minutes, GETDEL once) and a 2-hour server-side invited session behind the HttpOnly ln_invite cookie
  - POST /api/invite/request (uniform reply, floor, per-IP limit, honeypot) and POST /api/invite/verify
  - gateDecision(path, open, invited = false) and a server gate that reads only the session cookie
  - the Phase 23 GATED_API list (8 routes; the provisioning callback is no longer gated)
  - mail-copy.ts and sendInviteMail (Resend POST /emails)
  - the 13 server-only Phase 23 runtime config keys in nuxt.config.ts and .env.example
  - tests/unit/helpers/fake-redis.ts, an in-memory Upstash double for every later Nuxt plan
affects: [23-04, 23-07, 23-11, 23-15, 23-17, 23-18, 23-19, 23-24, 23-30]

actuals:
  tokens: 16255
  tasks: 3
  commits: 7
plan_head_before: 254d760e377c361953530ff8576d1ac251d6a89b
plan_head_after: e0e5e8c8a29b31c6f0a4e0f1539b5f26b8b4b26e

tech-stack:
  added: []
  patterns:
    - "Pure util with Redis, mailer and fetcher injected; thin route wires useRuntimeConfig, useRedis and Resend"
    - "Every valid sign-in request returns one status and body after a response-time floor; work runs in the background through keepAlive"
    - "Gate asks Redis only when a path is gated and the ln_invite cookie is present; a Redis error fails closed (404)"
    - "Tests write gate lists out in full so a route added or dropped has to change a test"

key-files:
  created:
    - server/utils/invites.ts
    - server/utils/mail-copy.ts
    - server/api/invite/request.post.ts
    - server/api/invite/verify.post.ts
    - tests/unit/helpers/fake-redis.ts
    - tests/unit/invites.test.ts
  modified:
    - shared/launch.ts
    - server/middleware/launch-gate.ts
    - nuxt.config.ts
    - .env.example
    - tests/unit/launch-gate.test.ts

key-decisions:
  - "The rate-limited, honeypot and limiter-down cases all return the same 200 and body as an accepted request, after the same floor; only a malformed address gets 400"
  - "The rate limit fails closed: if Redis cannot count, no mail is sent, because a mail costs money and a missed link only costs a retry"
  - "Sign-in mail is plain text for now; the button and the 22.1-07 template look wait for 23-19"
  - "capacityMaxSites defaults to 0, which sells no site until Tom sets a cap (the plan gave no number; this fails safe, in line with 'a missing metric means full')"
  - "geminiModel is empty in nuxt.config.ts and gemini-2.5-flash in .env.example, so a model has to be chosen on purpose"
  - "mail-copy.ts and the List-Unsubscribe header carry Resend's {{{RESEND_UNSUBSCRIBE_URL}}} placeholder, which is NOT confirmed to work on POST /emails (see Known Stubs)"

patterns-established:
  - "FakeRedis (set nx/ex/px, get, getdel, del, hash and sorted-set commands, ttl/expire, a fake clock, eval via onEval) is the shared Redis double"
  - "Phase 23 tests use fakes for Upstash, Resend and Stripe and never touch the network"

requirements-completed: [ONB-01, ONB-04]

duration: about 20 min (this executor); the first executor's time is unknown
completed: 2026-11-08
status: complete
---

# Phase 23 Plan 02: Invited sign-up through the closed gate Summary

**An invited person can now request a one-time sign-in link, open it, and reach the sign-up routes while NUXT_LAUNCH_OPEN is closed, and the request reply and timing reveal nothing about who is on the list.**

## Execution note

Two executors ran this plan. The first finished Task 1 (the tracer, commits 3a8bc7b and 3ff9bd0) and then stopped on an API authentication error. This executor verified those two commits (branch `lane/phase-23`, clean tree, 49 tests in the three tracer verify files passing), which served as the tracer feedback gate: the proven slice held end to end before anything was built on it. It then did Tasks 2 and 3 and this summary.

All code is in the onboarding repo (`~/Code/localnodes/localnodes-onboarding`) on local branch `lane/phase-23`, not the plan's `feat/23-02-invites` (ruling P-2; nothing was pushed). This summary lives in the fresh3 lane clone. The onboarding repo has no git identity set in `.git/config`, so commits there used the author and committer already on its history (Tommy Cox), passed as environment variables for each commit; no config was changed.

## Performance

- **Duration:** about 20 min for Tasks 2 and 3 and the summary; the first executor's time is unknown
- **Completed:** 2026-11-08
- **Tasks:** 3 (Task 1 by the first executor)
- **Files:** 6 created, 5 modified, all in the onboarding repo

## Accomplishments

- **Invite flow (Task 1).** `addInvite` writes `invite:e:{HMAC}`. `handleInviteRequest` issues a token stored as `invite:t:{sha256}` (15 minutes). `handleInviteVerify` takes it with one GETDEL, re-checks the invite is still open, and creates `invite:s:{sha256(sid)}` (2 hours) behind the `ln_invite` cookie (HttpOnly, Secure, SameSite=Lax, Path=/, Max-Age 7200). The sign-in link keeps the token in the URL fragment, so it never reaches server logs, and only a POST consumes it, so a mail scanner opening the link cannot use it up.
- **Gate (Task 1).** `gateDecision(path, open, invited = false)` keeps its old two-argument behaviour. The server middleware asks Redis only for a gated path that carries the cookie, and sets `event.context.invited` from the session it finds. The client never decides.
- **Request hardening (Task 2).** Invited, unknown and used addresses, a filled honeypot, an IP over its limit (5 per 15 minutes on the early-access limiter with an `invite:` prefix; the key is `rl:early-access:invite:{ipHash}`) and a limiter that is down all get the same 200 and body, each held to the 1-second floor. The list lookup and the mail run after the reply is decided, so a slow send does not show in the timing. A forged, reused, expired or malformed token gets one refusal.
- **Mail (Task 2).** `sendInviteMail` posts to Resend with the configured sender, an `Idempotency-Key` of `invite-{inviteId}-{minute}` and a `List-Unsubscribe` header. Subject "Your sign-in link for LocalNodes"; the body has the link, the 15-minute note, a pilot-code line when the invite has a code, and the ignore line. All strings are in `mail-copy.ts`. Failures log only `invite: sign-in link not sent (status N)`.
- **Config (Task 2).** Thirteen server-only keys are in `runtimeConfig` and documented in `.env.example`; `launchOpen` is still the only public key.
- **Gate list (Task 3).** `GATED_API` is now create-checkout, check-subdomain, provision-status, check-code, capacity, suggest-topic-types, ai-key and retry-provisioning. `/api/provision-callback` is out of the list, so runs started before the gate closed can still report back.

## Task Commits

All in `~/Code/localnodes/localnodes-onboarding`, branch `lane/phase-23`, on top of 254d760 (22.1-08):

1. **Task 1 (tracer), RED** - `3a8bc7b` test(23-02): invited sign-up through the closed gate, with a fake Redis for the Phase 23 tests
2. **Task 1 (tracer), GREEN** - `3ff9bd0` feat(23-02): invited people pass the closed sign-up gate through a one-time sign-in link
3. **Task 2, RED** - `60ccfe5` test(23-02): request hardening, one refusal for every bad link, the sign-in mail, and every Phase 23 config key
4. **Task 2, GREEN** - `297841e` feat(23-02): the sign-in link request reveals nothing about the invite list, and every Phase 23 config key exists
5. **Task 3, RED** - `78f99f5` test(23-02): the Phase 23 gate list, with provisioning callbacks reachable while closed
6. **Task 3, GREEN** - `319b016` feat(23-02): every Phase 23 sign-up API route is gated, and provisioning callbacks reach the app while closed
7. **Comment fix** - `e0e5e8c` docs(23-02): say plainly that the sign-in mail's unsubscribe URL is still open

Each task shows a failing test commit before its code commit. For Task 2 the failing run was shown with a stub for the missing module (23 of 46 tests failing on behaviour); for Task 3, 9 of 55 failed.

## Verification

- `npm test` in the onboarding repo: 18 files, 429 tests, all pass.
- `npm run build`: complete, postbuild landing-claims check PASS.
- Plan commands: the Task 1, 2 and 3 verify commands pass. `grep -c "'/api/provision-callback'" shared/launch.ts` prints 0 (baseline 1). The public block of `runtimeConfig` holds only `launchOpen`.
- Every pre-existing test case in `launch-gate.test.ts` and `stripe-webhook-closed.test.ts` passes unedited (the old `it.each(GATED_API)` cases now cover the larger list).
- No `console.*` calls in `invites.ts` or `mail-copy.ts`; a test feeds a failing send whose error text contains the address and checks no log line or console call contains it.

## Deviations from Plan

### Auto-fixed Issues

None. The plan ran as written, apart from the points below.

### Choices and notes (none are bug fixes)

- **Branch name.** `lane/phase-23` instead of `feat/23-02-invites`, by ruling P-2.
- **Test setup.** The shared `setup()` helper in `invites.test.ts` gained `floorMs: 0` so the older tests do not each wait a second; the floor itself is tested with a short real floor (80 ms).
- **Plain-text mail.** The plan asked for the sign-in mail strings; UI-SPEC section 12 also describes a button and the 22.1-07 template look. Only text is sent for now; 23-19 reconciles copy and template. The mail strings are the UI-SPEC section 12 words; Tom has not approved the copy yet.
- **`capacityMaxSites: 0`** and **`geminiModel: ''`** are my choices (see key-decisions); the plan fixed numbers only for the other three capacity keys.
- **`NUXT_RESEND_API_KEY`** is reused as the mail API key (the early-access list already uses it); the plan names only `NUXT_MAIL_FROM` as new.

## Known Stubs

| File | Item | Reason |
|------|------|--------|
| `server/utils/mail-copy.ts` (`UNSUBSCRIBE_URL`, used in the `List-Unsubscribe` header and the `Unsubscribe:` body line) | `{{{RESEND_UNSUBSCRIBE_URL}}}` placeholder | Resend's docs (read through Context7 on 2026-11-08) say this variable is filled in for Broadcasts and Automations only. For `POST /emails` they say to supply your own URL in the header. So the placeholder would reach the reader as literal text. I did not invent a URL. The plan fixed the number of new config keys at 13, so a new key for it needs a decision. |

**Decision for the orchestrator:** pick the real unsubscribe target for the sign-in mail (a `/unsubscribe` route on the sign-up site that removes the address from the early-access segment, or a `mailto:`), and whether it needs a 14th config key. Until then no invite mail should go to a real person. Nothing sends while the invite list is empty, and the 23-22 dry run should check the sent mail.

## Threat Flags

None beyond the plan's threat model. T-23-03 to T-23-08 are covered: hash-only single-use token, uniform reply and timing, server-side session only, no address in logs or keys, token in the fragment and consumed by POST, rate limit that fails closed. No new npm package (T-23-SC): `node:crypto` only; `package-lock.json` is unchanged.

## Flagged assumptions carried forward

- ONB-04: a pilot's promo code is assumed to be bound to one invite and delivered in the sign-in mail. The mail carries it; 23-15 checks the binding. Verify in the 23-22 dry run.

## Next Phase Readiness

- 23-04 can follow (ruling P-3). Later Nuxt plans reuse `FakeRedis`, the config keys and `GATED_API`.
- 23-24 adds the client mirror of the invited decision and the two invite scripts (moved out of this plan).
- Open item: the unsubscribe URL decision above.
- `.planning/workstreams/v4/STATE.md`, `ROADMAP.md`, `REQUIREMENTS.md` and `.planning/config.json` were not touched; `requirements mark-complete` for ONB-01 and ONB-04 was not run, so the orchestrator should do it.

## Self-Check: PASSED

All six created files exist in the onboarding repo and all seven commits (3a8bc7b, 3ff9bd0, 60ccfe5, 297841e, 78f99f5, 319b016, e0e5e8c) are ancestors of `lane/phase-23` HEAD. One ledger entry (WINDOWS.md #39) records the open unsubscribe-URL stub.
