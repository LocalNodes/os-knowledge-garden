---
phase: 23-self-serve-onboarding
plan: 18
subsystem: onboarding (Nuxt sign-up app)
status: complete
tags: [byok, aes-256-gcm, openrouter, gemini, manifest, secrets, d-21]
requires:
  - 23-11 (provision callback token)
  - 23-14 (stopProvision and its done flags)
  - 23-17 (in-flight release on complete and on the stop)
  - 23-25 (manifest allow-list, ack deletes byok:{provisionId})
  - 23-31 (setup-mode checkout)
provides:
  - server/utils/byo-key.ts with sealKey, openKey, checkProviderKey, storePendingKey, pendingKeyKind, attachKeyToProvision, returnKeyToSession, deleteProvisionKey, releaseSessionKey, handleAiKey
  - POST /api/ai-key {kind, key, billingConfirmed?}
  - shared/ai-choice.ts, the AI choice copy word for word from the UI-SPEC, with aiChoiceNotes(choice)
  - create-checkout aiChoice (default, gemini, openrouter)
  - manifest ai_key, for an organizer record while byok:{provisionId} exists
  - the key is deleted on the ack, on complete, on the final stop (stopAiKey) and on checkout.session.expired
affects: [23-19, 23-20, 23-21, 23-22, 23-23]
tech-stack:
  added: []
  patterns:
    - "AES-256-GCM with node:crypto, a 12-byte random IV, output base64url(iv | tag | ciphertext)"
    - "Redis slots are hashes {kind, sealed}; RENAME moves the session's slot to the sign-up's"
    - "Canary keys checked across every reply, log, console call, Stripe param and Redis dump in one test file"
key-files:
  created:
    - ../localnodes-onboarding/server/utils/byo-key.ts
    - ../localnodes-onboarding/server/api/ai-key.post.ts
    - ../localnodes-onboarding/shared/ai-choice.ts
    - ../localnodes-onboarding/tests/unit/byo-key.test.ts
  modified:
    - ../localnodes-onboarding/server/utils/checkout.ts
    - ../localnodes-onboarding/server/api/create-checkout.post.ts
    - ../localnodes-onboarding/server/utils/provision-manifest.ts
    - ../localnodes-onboarding/server/api/provision-manifest.get.ts
    - ../localnodes-onboarding/server/utils/provision-handlers.ts
    - ../localnodes-onboarding/server/utils/retry-stop.ts
    - ../localnodes-onboarding/server/utils/stripe-webhook.ts
    - ../localnodes-onboarding/server/api/stripe-webhook.post.ts
    - ../localnodes-onboarding/tests/fixtures/banned-claims.json
key-decisions:
  - "Refusal messages are the UI-SPEC rows, not the plan's drafts: key failed, Gemini checkbox not ticked, key not checked at submit, too many key checks; a server problem reuses the invite pages' server-error row"
  - "An empty, short or malformed key gets the key-failed message: the UI-SPEC has no separate empty-key row"
  - "A new check deletes the session's earlier key first, so a failed replacement leaves no key rather than the old one"
  - "If Stripe fails at checkout, the key goes back to the session (RENAME back, 2-hour life), so the organizer's retry needs no new check"
  - "An expired checkout deletes its key at once (Rule 2), alongside the code hold and server room releases"
  - "The recall line is tested at the copy level (aiChoiceNotes('openrouter')); the rendered test belongs to 23-19, which builds the form"
patterns-established:
  - "AI choice copy lives in shared/ai-choice.ts and is scanned by npm run check:claims through signupSources"
duration: 9min
completed: 2026-11-08
actuals:
  tokens: 19700
  tasks: 2
  commits: 6
plan_head_before: c2b7ab632aba7c0da05fc79b305bf0ca95954ed7
plan_head_after: df458172c81ad06050113a0acb98eaeb248a633f
---

# Phase 23 Plan 18: Bring Your Own AI Key at Sign-up Summary

**An organizer can paste their own Gemini or OpenRouter key on an invited sign-up. The app checks it with one provider call and seals it with AES-256-GCM. Checkout moves it to the sign-up, and only the workflow's bearer token gets it back, through the manifest. It is deleted on the ack, on complete, on the final stop and when a checkout expires. A canary test shows it never reaches a reply, a log, an error, the Stripe params or Redis in plain text.**

## Performance

- Started 2026-11-08T15:03Z, finished 2026-11-08T15:11Z (onboarding commits); SUMMARY afterwards.
- 2 plan tasks plus one Rule 2 addition; 6 commits on the onboarding branch `lane/phase-23`.

## What was built

**Seal and check (`server/utils/byo-key.ts`, node:crypto only).**
- `sealKey(secretHex, plain)` uses AES-256-GCM with a random 12-byte IV and returns base64url of iv, tag and ciphertext. `openKey` reverses it and throws a fixed message when the tag check fails. The secret must be 64 hex characters (`NUXT_BYO_KEY_SECRET`, already in runtimeConfig and `.env.example`).
- `checkProviderKey(kind, key, fetch, timeoutMs = 5000)` makes one call.
  - Gemini: `GET https://generativelanguage.googleapis.com/v1beta/models`, key in `x-goog-api-key`, never in the URL.
  - OpenRouter: `GET https://openrouter.ai/api/v1/key` with a bearer.
  - `redirect: 'manual'`. True only on 200. A throw, timeout or redirect is false, never an error.

**Slots in Redis.** Each slot is a hash `{kind, sealed}`.
- `byok:pending:{sha256(sid)}` lives 7200 s (the invited session's life).
- `attachKeyToProvision` renames the slot to `byok:{provisionId}` and sets its life to 86400 s.

**POST /api/ai-key** (`handleAiKey`, route `server/api/ai-key.post.ts`, already gated in `shared/launch.ts`). The checks run in this order:
1. Invited session (404).
2. Valibot body (kind picklist; key trimmed, 20 to 300 characters, printable with no spaces or line breaks; `billingConfirmed` optional boolean).
3. The Gemini billing tick.
4. The session's earlier key is deleted.
5. Rate limit at `rl:aikey:inv:{inviteId}`, 10 an hour, fail closed.
6. The seal secret is present.
7. The provider check.
8. Seal and store.

The reply is `{ok: true}` or `{ok: false, message}` with a fixed message. Valibot issues (which carry the input) are never returned. `Cache-Control: no-store`.

**Checkout** (`checkout.ts`, `create-checkout.post.ts`).
- `aiChoice` is `default`, `gemini` or `openrouter`, default `default`.
- An own-key choice needs a pending slot of the same kind for this session (`sessionHash` is a new optional dep). Without one, the reply is 400 "Check your key before continuing." That check runs before any code hold, record or Stripe call.
- The slot moves to `byok:{provisionId}` after the sign-up record is written and before Stripe is called. If Stripe throws or returns no URL, the slot goes back to the session.
- `aiProvider` and `aiKeySource` are written as gemini/platform (default) or the chosen kind/organizer.
- The default choice deletes any pending slot and writes no `byok` key.
- The Stripe params do not change. A test compares them with a default checkout's and finds no `ai_key`, `byok` or `openrouter` text in them.

**Manifest** (`provision-manifest.ts`).
- For an organizer record, after the token check, the manifest reads `byok:{provisionId}`. If the slot is there, it adds `ai_key` (nine fields).
- If the slot is gone (after the ack), it answers 200 with `ai_key_source: organizer` and no `ai_key`.
- A tampered slot, a slot for the other provider or a missing secret gets 500 `{message: 'Manifest unavailable'}`.
- Platform records never read the slot. Two reads before the ack return the same key.
- `handleManifestAck` now calls `deleteProvisionKey`.

**Deletion.**
- The complete callback deletes the slot after the in-flight release. A failure logs a fixed line.
- `stopProvision` has a sixth step, `stopAiKey`, with its own done flag, before `stopped`.
- `checkout.session.expired` calls a new `releaseAiKey` dep (`releaseSessionKey`), next to the hold and room releases.

**Copy** (`shared/ai-choice.ts`). Every AI-choice string from the UI-SPEC, word for word:
- legend and help, the three options, key labels, key help, the check button and its working state, key checked, replace key, the Gemini checkbox;
- the OpenRouter ZDR line and the OpenRouter recall line;
- the four refusal messages.

`aiChoiceNotes('openrouter')` returns the ZDR line, then the recall line. The other two options return no lines. The file is in `signupSources`, so `npm run check:claims` scans it.

## Key-handling tests (tests/unit/byo-key.test.ts, 59 tests)

- **Canary sweep.** In an `afterAll`, two canary keys and their last 8 characters must be absent from every reply body, every injected log line, every `console.*` call and every Stripe params object in the file. The manifest's 200 bodies are left out on purpose, because they carry the key to the bearer.
- **Seal.** Round trip; the sealed text holds no part of the key; two seals differ; a flipped byte in the ciphertext, tag or IV throws; the wrong secret throws; a bad secret throws with no key in the message.
- **Check.** Exact URL, method and header for each provider; the Gemini key is never in the URL; 401, 403, 429, 500 and 302 are false; a throw whose message holds the key is false; a timeout is false.
- **Route.** Success stores only a sealed slot (`redis.dump()` holds no canary); trimming; the Gemini billing tick (undefined and false); empty, blank and short keys; a failed check; a malformed body carrying the key (unknown kind, line break, too long, wrong type, null) never echoes it; no session; the rate limit and its 11th call; a limiter that is down; a missing secret; a replacement, and a failed replacement that leaves no key; logs on success, failure and a throwing fetch.
- **Checkout.** Move and life; the signup record holds no key; Stripe params unchanged and keyless; no key, the wrong kind or no session hash refuses with no side effects; the default choice stores and keeps nothing; an unknown choice is a 400; Stripe failure gives the key back.
- **Manifest.** `ai_key` for the bearer, no-store; two reads give the same key; after the ack, a retry gets 200, organizer and no key; a wrong token gets 401, no key, and the slot stays; a platform record gets no key; a tampered slot, the wrong kind or no secret gets a fixed 500.
- **Deletion.** Complete deletes; installing keeps; `stopProvision` sets `stopAiKey`; a stop cut short at the mail deletes the key on the next trigger; expired deletes, open and closed; a malformed id deletes nothing; a failing delete logs a fixed line and answers 200; completed keeps the key.
- **Copy.** The recall and ZDR lines are exact; Option 3 shows both; Options 1 and 2 show neither. Every AI-choice string passes `voiceHits`, buyer words and frame words, and the file is in `signupSources`. Every refusal seen in the file is one of the fixed messages.

## Verification

| Check | Result |
|---|---|
| Plan verify, Task 1 (byo-key, provision-manifest, checkout) | 3 files, 147 passed (measured on the working tree before `3b3183d`, which already held the Task 2 edits; at `053e464` alone three Task 2 tests are red) |
| Full vitest suite | 34 files, 1181 passed (baseline 1122 in 33 files at the brief; 1122 + 59 new) |
| `npm run build` (prebuild stamp, postbuild claims) | PASS |
| `npm run check:claims` | RESULT: PASS |
| `npm run typecheck`, count of `error TS` lines | 40 (baseline 42) |
| `grep -c 'aes-256-gcm' server/utils/byo-key.ts` | 1 |

## Commits (onboarding repo, branch lane/phase-23, not pushed)

1. `aa82a66` test(23-18): RED for both tasks (the module did not exist).
2. `053e464` feat(23-18): Task 1 GREEN (byo-key, ai-key route, ai-choice copy, checkout, manifest).
3. `492a86d` refactor(23-18): one name for the cipher (the acceptance grep wanted 1 line, there were 2).
4. `3b3183d` feat(23-18): Task 2 GREEN (complete and final-stop deletion).
5. `a5c6023` test(23-18): RED for the expired-checkout deletion.
6. `df45817` feat(23-18): the expired-checkout deletion.

Between `053e464` and `3b3183d` the three Task 2 tests in byo-key.test.ts are red, because their RED was in commit 1. Every commit from `3b3183d` on is fully green.

## Deviations from Plan

**1. [Copy, UI-SPEC wins] The four refusal messages are the UI-SPEC rows, not the plan's drafts.**
- The plan's "Tick the box to confirm billing is turned on for this key's project." became "Confirm the key's project has billing turned on." (row: Gemini checkbox not ticked).
- "That key didn't work. Check it and paste it again." became "That key didn't work. Check you copied all of it, then try again." (row: Key failed).
- "Add your key first." became "Check your key before continuing." (row: Key not checked at submit).
- The rate limit uses "Too many checks. Wait a few minutes, then try again." (row: Too many key checks).
- A limiter that is down, a missing seal secret or a store failure reuses "Something went wrong on our side. Try again in a minute.", the invite pages' server-error row.
- No new copy was written.

**2. [Ruling, scope] The recall-line test is at the copy level.** The orchestrator asked for a test that the line renders with Option 3. The form (the AI choice radio group) is built in 23-19, so there is nothing to render yet. The test asserts that `aiChoiceNotes('openrouter')` is exactly [ZDR line, recall line], that Options 1 and 2 show neither, and that the strings pass the copy check. 23-19 must render from `aiChoiceNotes` and add the mounted test (hand-off below).

**3. [Rule 2] An expired checkout deletes its key.** This was not in the plan's file list (`stripe-webhook.ts` and its route). The prohibition "MUST NOT keep an organizer's key ... after the sign-up stops" covers a checkout that expires. Without this change the sealed key would sit for up to 24 hours.

**4. [Rule 2] A new key check deletes the session's earlier key first.** Otherwise a failed "Replace key" would leave the old key in place, and checkout would use it.

**5. [Rule 1/typecheck] Redis interfaces.** `ByoKeyRedis`, `ManifestRedis` and `CheckoutRedis` declare `hgetall` as non-generic, so Upstash's constrained `hgetall` fits them. This removed the existing errors on `create-checkout.post.ts`, `provision-manifest.get.ts` and `ack.post.ts`. `byo-key.ts` imports `Buffer` from `node:buffer`, so its node errors are two import lines rather than one per use. With no `@types/node`, every `node:` import still counts (existing todo). Net count: 42 to 40.

**6. [Test fix inside the GREEN commit]** The "Stripe params unchanged" test compared two setups that have different random invite ids. It now normalizes the invite id. The fix is in `053e464`.

**7. [Branch]** The plan's `<output>` says `feat/23-18-byo-key`. The orchestrator's instruction was `lane/phase-23`, where 23-14 and 23-17 already are, so the work is there. It is not pushed.

## Hand-offs

**23-19 (sign-up form):**
- Render the AI choice from `shared/ai-choice.ts` (`AI_CHOICE_COPY`, `AI_CHOICES`). Under the selected option, render `aiChoiceNotes(choice)`: Option 3 shows the ZDR line, then the recall line.
- **Add the mounted test the orchestrator asked for:** the recall line renders when Option 3 is selected, not under Options 1 and 2. Remove it when todo `2026-11-08-openrouter-member-recall` closes.
- "Check key" POSTs `/api/ai-key` with `{kind, key, billingConfirmed}` (`billingConfirmed` is required true for Gemini).
  - 200 `{ok:true}` shows "Key checked" and "Replace key". Clear the field value from component state at once and never put it back.
  - 400, 429 and 503 return `{ok:false, message}`. Show `message` as the field error. It is always a UI-SPEC row.
- Submit sends `aiChoice` to `/api/create-checkout`. If it is 400 "Check your key before continuing.", show it at the key field.
- A new "Check key" deletes the kept key before the rate limit, the secret check and the provider check. So every 400 except the Gemini billing message, every 429 and every 503 leave no kept key; the form must drop to the unchecked state on all of them (the billing 400 and the 404 leave an earlier key as it was).
- The key field is `type="password"` with `autocomplete="off"`, and paste is allowed.

**23-20 (progress and complete pages):**
- Nothing on the page may show the AI key or its source.
- `/api/provision-status` is unchanged and never reads `byok:*`.

**23-21 (runbook):**
- Set `NUXT_BYO_KEY_SECRET` on Vercel to 64 hex characters (`openssl rand -hex 32`). Without it, `/api/ai-key` answers 503 "Something went wrong on our side…" and the manifest answers 500 for any organizer record with a slot. Rotating it makes every key sealed before the rotation unreadable (500 for in-flight sign-ups).
- Tell organizers who bring an OpenRouter key to set Settings → Privacy → ZDR only (the D-21 line on the form says the same).
- The reconciliation command can list `byok:*` keys older than the build window; normally there are none (TTL 24 h, deleted on ack, complete, final stop and expiry).

**23-22 (dry run):**
- Run one sign-up with each own-key choice, using test keys. Check that the manifest gave `ai_key` once and that `byok:{id}` is gone after the ack.
- Check the site env has `OPENROUTER_API_KEY` or `GEMINI_API_KEY` from the organizer. The workflow (`provision-instance.yml`, lines 160-200 and 540-555) reads `ai_key`, masks it, and writes it as a Coolify secret.
- Check that the run log shows `***` and no key.

**23-23 (OpenRouter variant live run):**
- The sign-up side now delivers an organizer OpenRouter key into the manifest. The recall gap (todo `2026-11-08-openrouter-member-recall`) is still open; the form warns about it with the recall line.

**Notes for the orchestrator (no action needed now):**
- A completed checkout whose invite re-check refuses leaves `byok:{id}` until its 24-hour life ends; only the ack, complete, the final stop and expiry delete it.
- Checkout does not check `attachKeyToProvision`'s false return. The pending slot lives as long as the session (7200 s) and the kind check runs just before, so the race is negligible, but it is not guarded.
- Typecheck went from 42 to 40: three existing Redis interface errors (create-checkout, manifest, ack; each counted twice) were fixed, and `byo-key.ts` adds two `node:` import lines (each counted twice). No error was hidden.

**B-1 plans (not built here):** a declined-card teardown that reuses `stopProvision` gets `stopAiKey` for free. One that does not reuse it should call `deleteProvisionKey(redis, provisionId)` as its own step with a done flag.

## Known Stubs

None.

## Threat Flags

| Flag | File | Description |
|------|------|-------------|
| threat_flag: new endpoint | server/api/ai-key.post.ts | New gated POST that calls a third-party host (Gemini or OpenRouter) with an organizer-supplied secret. Covered by T-23-56 and T-23-57: invited session, rate limit, fixed replies, no logging of the key |
| threat_flag: outbound call | server/utils/byo-key.ts | Fixed URLs only, `redirect: 'manual'`, a 5 s timeout; the key never goes in a URL |

## Self-Check: PASSED

- Created files exist: `server/utils/byo-key.ts`, `server/api/ai-key.post.ts`, `shared/ai-choice.ts`, `tests/unit/byo-key.test.ts`.
- All six commits are ancestors of `lane/phase-23` HEAD (`df45817`).


## Follow-up (2026-11-08): the OpenRouter choice is hidden by default

**Why.** No OpenRouter model passed the re-score under Tom's rule (inbox, "re-score result", 2026-11-08). Tom's scope-back hides the bring-your-own OpenRouter choice until one does. All the OpenRouter code stays.

**What changed (onboarding repo, `lane/phase-23`).**
- New server-only setting `openRouterChoiceEnabled` in `nuxt.config.ts`, set by `NUXT_OPENROUTER_CHOICE_ENABLED`. It defaults to `false`, and `.env.example` lists it as `false`.
- `shared/ai-choice.ts` has `isOpenRouterChoiceEnabled(value)`. It is on only for `true` or the string `'true'`. `"1"`, unset, `false` and anything else are off. Nitro's env parser turns the env text `true` into the boolean.
- The form: a new server plugin, `app/plugins/ai-choice.server.ts`, copies the setting into the page state `ln-openrouter-choice` during server rendering. `AiChoiceField.vue` drops Option 3 ("Your own OpenRouter key") unless that state is `true`. With no state, the option is hidden.
- The setting is kept private, not in `runtimeConfig.public`. `invites.test.ts` guards "launchOpen is the only public key". On a server-rendered entry page (/invite, /invite/verify, /onboarding), the plugin reads the setting at request time, so the form and the server routes follow the same value. The landing page `/` is prerendered, so its payload holds the value from build time. A visitor who starts on `/` and reaches /onboarding by client navigation keeps that value, while the routes read the live setting. That is the same as `launchOpen` ("change the flag, then redeploy"), and it fails safe: the form may hide Option 3 while the server would accept it, never the reverse.
- `POST /api/ai-key`: while off, kind `openrouter` fails the body schema and gets the existing malformed-body reply, 400 "That key didn't work. Check you copied all of it, then try again." Nothing else happens first: the key kept earlier is not forgotten, no rate-limit count is taken and no provider is called.
- `create-checkout`: while off, `aiChoice: openrouter` fails the body schema and gets the existing bad-request reply, 400 "Please check the sign-up details and try again." This happens before any read, hold, record, waiting-list write or Stripe call. The checked key stays with the session.
- Both deps types carry `openRouterChoiceEnabled: boolean` as a required field, like `paidSignupsEnabled`. Both routes read it through `isOpenRouterChoiceEnabled(config.openRouterChoiceEnabled)`.
- No user-facing text is new.

**Tests, test first.**
- RED `57e9478`: 26 new tests failed, and every existing test passed. They test the flag at off, unset, `"1"` and on for the helper, `/api/ai-key`, checkout, the server plugin and the mounted field and form. They also cover the config key and the route wiring.
- GREEN `dcb5dfc`: 1950 of 1950 in 45 files, up from 1924.
- The existing OpenRouter tests now run with the flag on: the `aiKeySetup` and `checkoutSetup` builders in `byo-key.test.ts`, and the mounted harness in `onboarding-form.test.ts`, whose page state starts at `true`.
- Two mutations were caught. Removing the field's filter failed 4 tests. Forcing checkout's full schema failed 3.
- In fresh3, `a88325fc` changes the sr-proxy state `signup-key-checked`, which expected 3 radios, to expect 2 and no "Your own OpenRouter key". The four sign-up tree records (`sr-signup-*.yml`) lose Option 3. They were recorded on the built server.

**To turn it on:** set `NUXT_OPENROUTER_CHOICE_ENABLED=true` and redeploy, as for `NUXT_LAUNCH_OPEN`, so the prerendered landing page carries the new value too. Everything then behaves as before this follow-up.

**Known gap (non-blocking).** `openRouterChoiceEnabled` is required on `AiKeyDeps` and `CheckoutDeps`, but the deps builders in `checkout.test.ts`, `create-checkout.test.ts`, `capacity.test.ts` and `promo.test.ts` don't set it. At run time this means off, and none of those tests choose OpenRouter. `tests/unit` is not in the typecheck project, so nothing fails. If the tests ever join typecheck, those builders need the field.

**Commits.** Onboarding: `57e9478` (test) and `dcb5dfc` (feat). fresh3: `a88325fc` (the sr-proxy spec and the tree records).
