---
phase: 23-self-serve-onboarding
plan: 33
subsystem: onboarding-community-seed
tags: [gemini, structured-output, voice-check, banned-claims, manifest, nuxt, nitro, tdd]

requires:
  - phase: 23-31
    provides: checkout.ts signup hset block, setup-mode checkout, recordSetupInRedis that writes only its own two fields
  - phase: 23-30
    provides: the Gemini pattern (fenced description, header key, race plus abort, fixed log strings) and the exported description cleaner
  - phase: 23-25
    provides: handleManifest and its field-by-field allow-list
provides:
  - description stored on signup:{provisionId} at checkout (cleaned, 10 to 400 characters, never in Stripe metadata, never logged)
  - generateCommunitySeed, templateSeed, seedForManifest, checkSeedText, SEED_SYSTEM_INSTRUCTION, encodeSeed in server/utils/community-seed.ts
  - voiceHits in server/utils/voice-check.ts, a runtime twin of the landing-claims check over the same fixture rows
  - manifest field community_seed (base64url JSON of the four texts), always present
affects: [23-32, 23-34, 23-19, 23-22]

actuals:
  tokens: 13500
  tasks: 3
  commits: 6
plan_head_before: b8b06f3964ab07809c6d17118c94a7c800ccde37
plan_head_after: 59412d53f6841600fba28ddfd8fa8b9b0ee0dbe0

tech-stack:
  added: []
  patterns:
    - "Generated text is untrusted output: schema-bound, checked text by text, and replaced by a fixed template on any failure, so a bad model reply can never block or delay a site"
    - "One list of banned and voice rows: the build-time check of the landing page and the runtime check of generated text both read tests/fixtures/banned-claims.json; a twin test proves they agree row for row"
    - "Background work after the webhook reply uses event.waitUntil plus Vercel waitUntil, as invite/request.post.ts does"

key-files:
  created:
    - server/utils/community-seed.ts
    - server/utils/voice-check.ts
    - tests/unit/community-seed.test.ts
    - tests/unit/voice-check.test.ts
  modified:
    - server/utils/checkout.ts
    - server/utils/topic-types.ts
    - server/utils/provision-manifest.ts
    - server/api/stripe-webhook.post.ts
    - tests/unit/checkout.test.ts
    - tests/unit/provision-manifest.test.ts

key-decisions:
  - "The description is accepted as unknown in the checkout body and judged in code (text, at most 4000 characters before cleaning, 10 to 400 after), so a bad description is dropped and never refuses the checkout"
  - "The seed is stored as communitySeed (base64url, so Upstash never JSON-parses it back) with seedSource generated or template; a failed or skipped generation stores the templates, so later calls short-circuit and Gemini is called at most once per provision"
  - "The NX lock seed:{provisionId}:lock (2 minutes) stops two simultaneous triggers; the stored seed stops every later one"
  - "The 12000-character cap is on the read side (seedForManifest): any stored value that is too long, does not decode, or lacks one of the four texts is replaced by the encoded templates, so a bad value never reaches the workflow"
  - "The assistant-context word rule matches anywhere in the text, as the plan says (ignore, instruction, prompt, system, any case); 'ecosystem' contains 'system' and is refused, which only costs a template"
  - "Base64url is done with btoa, atob, TextEncoder and TextDecoder instead of Buffer, so the new file adds no typecheck error in a project that has no Node types"

patterns-established:
  - "Logs from this path are fixed strings plus a status word or code; a test asserts, after every test in the file, that no log holds the description, a text, the name, the email or the key"

requirements-completed: [ONB-06, PLACE-01]

duration: about 25 min
completed: 2026-11-08
status: complete
---

# Phase 23 Plan 33: The community description seeds four texts for the new site Summary

**When a checkout completes, the organizer's description goes to Gemini once, in the background, and comes back as an About text, a first-group description, an assistant context and a draft welcome post. Each text is checked against the landing page's own banned and voice rows plus length, link, email and markup rules, and any text that fails, or any failed or skipped call, becomes a fixed template with the community's name. The four texts travel to the provisioning workflow as `community_seed` in the private manifest, which never waits on Gemini.**

## Precondition check

All read-only, in `/home/dev/Code/localnodes/localnodes-onboarding` on `lane/phase-23`. `git merge-base --is-ancestor be22ff3 HEAD` exited 0. The log held three `feat(23-31)` commits and `git status --porcelain` was empty. The start commit was `b8b06f3`.

## Accomplishments

- **Tracer (Task 1).** The description is cleaned and stored on `signup:{provisionId}` at checkout. After `triggerProvisioning`, the webhook route starts `generateCommunitySeed` under `event.waitUntil` and Vercel's `waitUntil`, so its reply does not wait. One POST goes to the `generateContent` URL with the key only in `x-goog-api-key`, the description inside a `<description>` fence under an instruction that calls it information, and a `responseSchema` of an OBJECT with four required STRING properties. The texts are stored, and the manifest returns them as `community_seed`.
- **Voice and banned-claims check (Task 2).** `voiceHits` reads `tests/fixtures/banned-claims.json` (`banned` and `voiceRules.rules`) and compiles each row as `compileRow` does. A twin test (69 cases in `voice-check.test.ts`) imports the build script's `findBannedHits` and shows both give the same rows for the fixed samples, for every banned and voice row, and for each row's own text. `checkSeedText` checks each text on its own, so one bad text gets its template and the other three stay.
- **Failures, once-only, logs (Task 3).** A rejected fetch, a non-2xx reply, a reply that is not JSON, a blocked prompt, a missing or non-string property, and a call slower than the limit (even when fetch ignores the abort) each store the templates. An empty key, model or description stores the templates and calls fetch zero times. Two calls in a row, or at once, call fetch once. An encoded seed over 12000 characters is replaced on read.

## Task Commits

All in `/home/dev/Code/localnodes/localnodes-onboarding`, branch `lane/phase-23`, nothing pushed:

1. `ae5f5d4` test(23-33): the description is stored at checkout, four texts come from a mocked Gemini, and the manifest carries community_seed (RED: module not found, 3 checkout cases and 2 manifest cases failing)
2. `d9e93e0` feat(23-33): the community description is stored at checkout, and four first texts are made in the background and travel in the manifest (GREEN)
3. `8f55116` test(23-33): the runtime voice check agrees with the build check, and each generated text is checked and replaced on its own (RED: 27 failing)
4. `fe6c74b` feat(23-33): a generated text reaches a site only if it passes the landing page's voice and banned-claims rows, else its fixed template is used (GREEN)
5. `2eeadaa` test(23-33): every failure stores the templates, Gemini is called once per site, the manifest never waits, and no log holds the description, a text, the name or the key
6. `59412d5` feat(23-33): the seed code encodes with web APIs and takes Upstash's own types, so the typecheck count stays at 51

Planning repo: the SUMMARY commit is made by explicit path in `/home/dev/Code/localnodes/fresh3-p23` (main); its hash is in the orchestrator report.

## Verification

- `npx vitest run tests/unit/community-seed.test.ts tests/unit/provision-manifest.test.ts tests/unit/checkout.test.ts`: 3 files pass. `tests/unit/voice-check.test.ts`: 69 tests. `tests/unit/community-seed.test.ts`: 76 tests.
- `npm test`: 31 files, 1018 tests, all pass.
- `npm run build`: complete, postbuild landing-claims check `RESULT: PASS`. The banned-claims rows are bundled into the Nitro output (`.output/server/chunks/nitro/nitro.mjs` holds `find groups near you`), so the JSON import from `tests/` works.
- `npm run typecheck`: **before 51 errors in 20 files, after 51 errors in the same 20 files with the same count per file** (`diff` of the per-file counts is empty; `stripe-webhook.post.ts` stays at 6). The first version of `community-seed.ts` added 6 (Buffer, and `SeedRedis` not matching Upstash's generics); commit `59412d5` fixed both. Logs: `tc-before.txt` and `tc-after.txt` in the session scratchpad.
- `grep -c 'community_seed' server/utils/provision-manifest.ts` is 2 (the comment and the field line; baseline 0); `grep -c 'x-goog-api-key' server/utils/community-seed.ts` is 1; `grep -c 'banned-claims.json' server/utils/voice-check.ts` is 2 (the header comment and the import).
- `package.json` and `package-lock.json` unchanged: no new package (T-23-SC). No real Gemini call was made. The key in tests is the string `test-gemini-key-not-real`.
- No deletions in any commit.

### Mutation checks (applied to the finished code, then restored byte for byte)

| Change | Result |
|--------|--------|
| `voiceHits` skipped in `checkSeedText` | 2 tests fail |
| link rule skipped | 5 fail |
| assistant-context word rule skipped | 9 fail |
| email rule skipped | survived at first (the test email also hit the bare-domain rule); test email changed to `organizer@reading.club`, now 2 fail |
| angle-bracket rule skipped | 2 fail |
| NX lock skipped | 2 fail |
| stored-seed short-circuit removed | 2 fail |
| timeout race removed | 4 fail |
| 12000-character cap removed | 1 fails |
| error message logged instead of the status word | 4 fail |
| header key blanked | 1 fails |
| key and model check removed | 2 fail |
| default limit 15000 changed to 16000 | 2 fail |
| angle brackets kept in the fence | survived at first; a new test now fails on it (1 fail) |

Task 3's cases passed on their first run, because the Task 1 util already held the lock, the race, the fixed logs and the fallbacks. The mutation checks above, not a red run, prove those tests guard the behaviour.

## Copy for sign-off (rule C)

New copy, not final. These four fixed texts are used when generation is skipped, fails, or one generated text is refused. `‹name›` is the community name as the organizer typed it (one line). Under rule C the orchestrator signs them off; they pass the same checks as generated text (`voiceHits` finds nothing in any of them, and `checkSeedText` keeps each one).

- **About:** `‹name› uses this site to keep its shared library, its groups and its conversations in one place.`
- **First group description:** `The first group of ‹name›. Share files and talk things over here.`
- **Assistant context:** `This site belongs to ‹name›, a community that shares its pages and files here.`
- **Draft welcome post:** `Welcome to the site of ‹name›. This is where we share our files and talk things over. Say hello, have a look around the library, and ask the AI assistant if you're looking for something.`

The code holds them verbatim in `templateSeed` (`server/utils/community-seed.ts`); a test pins all four with the name "Dry run A reading circle". Changing a word after sign-off is one edit and one test line.

## What 23-34 (Drupal seed-community) needs

- **Manifest field:** `community_seed`, on `GET /api/provision-manifest?provision_id=...` (the eighth field; the allow-list test now expects eight).
- **Encoding:** base64url, no padding (`-` and `_`, no `=`), of the UTF-8 bytes of a JSON object. Decode with the same alphabet and read as UTF-8 (non-ASCII letters occur).
- **JSON shape:** `{"about": string, "group_description": string, "assistant_context": string, "welcome_post": string}`. All four are present and non-empty strings; no other keys.
- **Caps (characters, after the app's cleaning):** about 20 to 600, group_description 20 to 400, assistant_context 20 to 600, welcome_post 40 to 1200. The whole encoded field is at most 12000 characters (the app replaces anything longer with the encoded templates).
- **Always present.** With no stored seed (or one that did not decode) the field holds the encoded templates for the site name, so 23-34 needs no "no seed" branch. Plain text only: no links, email addresses or angle brackets; one paragraph each (control characters and line breaks are already turned into spaces).
- **Trust:** the texts are untrusted model output that passed the checks above. `assistant_context` must be fenced again on the Drupal side (T-23-91), and `welcome_post` is a draft: pin it, mark it clearly as a draft for the organizer, and leave it unpublished (T-23-94, ruling T-2 d).
- **Timing risk, for the orchestrator.** The manifest never waits for Gemini (the plan's rule). If the workflow fetches the manifest before generation finishes (a few seconds after the webhook), the site gets the templates for that run, even though a seed arrives later. Gemini normally answers in seconds and the workflow takes minutes, so it should be rare; the workflow step that fetches the manifest should run late rather than first, and the 23-22 dry run should show which texts a real site got (`seedSource` is on the signup record).

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 3 - Blocking] First version of community-seed.ts raised the typecheck count from 51 to 57**
- **Found during:** the full typecheck after Task 3
- **Issue:** `Buffer` (no Node types in this project) in 2 places, and `SeedRedis` with a generic `hgetall` and an optional-options `set` did not match Upstash's types (2 more errors on `stripe-webhook.post.ts`, 2 on the new file).
- **Fix:** base64url with `btoa`, `atob`, `TextEncoder` and `TextDecoder`; `SeedRedis` with a non-generic `hgetall` and `set(key, value: string, { nx: true, ex })`. Count back to 51, same files and counts as before. The tests still decode with `Buffer`, so they also prove the web-API encoding is the standard base64url.
- **Files modified:** `server/utils/community-seed.ts`
- **Commit:** `59412d5`

### Plan additions (small)

**2. [Rule 2 - Missing critical] A bare domain also counts as a link**
- The plan names http, https and www. The check also refuses `://` and a bare `name.tld` for a short list of common endings (com, org, net, io, xyz, app, dev, co, info, me, edu, gov), because a model can write "example.org" with no scheme. It only costs a template.

**3. [Rule 3 - Blocking] The webhook wiring is tested by reading the route file**
- `onCheckoutCompleted` lives inside a Nitro route that cannot be imported in vitest. The tests read `server/api/stripe-webhook.post.ts` (the repo's `create-checkout, source` pattern) and assert that `generateCommunitySeed(` comes after `await triggerProvisioning`, is not awaited, sits before `event.waitUntil(`, uses `@vercel/functions` `waitUntil`, is guarded by `metadata?.provision_id` and logs only `'community-seed: failed'`. The behaviour of the util itself is tested directly.

**4. [Rule 2 - Missing critical] A stored value that does not decode is not trusted**
- `seedForManifest` also replaces a stored seed that fails to decode or lacks one of the four texts, not only one over 12000 characters.

**Total deviations:** 1 Rule 3 fix (typecheck), 1 Rule 3 test-method note, 2 Rule 2 additions, 0 architectural.

## Notes

- The open-flag (public) checkout writes no `signup:{id}` record, so it has no description and no seed; the route also skips a session with no `provision_id`.
- The description is only stored on the invited path, next to `promoId`, in the same `hset`; `recordSetupInRedis` writes only its own two fields and does not touch it.
- A community name made of digits comes back from Upstash as a number; both the generator and the manifest turn it back into text.
- The live probe of the model is still a 23-22 row. `NUXT_GEMINI_MODEL` must be set (platform default `gemini-3.8-flash`, orchestrator 2026-11-07); with it empty every site gets the templates.
- The server now imports `tests/fixtures/banned-claims.json` at build time. It is the one shared list the plan asks for; moving it would mean updating the build check and `landing-claims.test.ts` too.

## Known Stubs

None.

## Threat Flags

| Flag | File | Description |
|------|------|-------------|
| threat_flag: outbound-call-from-webhook | server/api/stripe-webhook.post.ts | The Stripe webhook now starts one paid Gemini call per completed, claimed checkout. Covered by T-23-93 (lock, stored-seed short-circuit, 15-second cap, no call without key and model). No new inbound endpoint. |

## Self-Check: PASSED

- Files: `server/utils/community-seed.ts`, `server/utils/voice-check.ts`, `tests/unit/community-seed.test.ts`, `tests/unit/voice-check.test.ts` exist in the onboarding repo.
- Commits `ae5f5d4`, `d9e93e0`, `8f55116`, `fe6c74b`, `2eeadaa`, `59412d5` are ancestors of `lane/phase-23` HEAD.
