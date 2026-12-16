---
phase: 23-self-serve-onboarding
plan: 25
subsystem: payments
tags: [provisioning, manifest, hmac, redis, nuxt, nitro, tdd]

requires:
  - phase: 23-03
    provides: provision contract v1, Manifest and Ack rows (the workflow's fetch and ack requests and what it checks in the reply)
  - phase: 23-07
    provides: the signup:{provisionId} record (communityName, subdomain, email, topicTypes, aiProvider, aiKeySource)
  - phase: 23-08
    provides: the workflow's ack after the env read-back, with the per-provision bearer and body {provision_id}
  - phase: 23-11
    provides: hasValidProvisionToken, callbackToken and PROVISION_ID_PATTERN
provides:
  - handleManifest(query, authHeader, { config, redis }) returning { status, headers, body }, with a seven-field allow-listed body
  - handleManifestAck(body, authHeader, { config, redis }) deleting byok:{provisionId}
  - GET /api/provision-manifest and POST /api/provision-manifest/ack, both outside GATED_API
affects: [23-18, 23-22]

actuals:
  tokens: 5983
  tasks: 2
  commits: 4
plan_head_before: 08243e24bcec83cca94b382c070ad2d126fb49e8
plan_head_after: 8434a63fde22a1c9484a65b1444c022a71b4f43b

tech-stack:
  added: []
  patterns:
    - "A handler that answers with { status, headers, body } instead of throwing, so a 401 and a 404 carry the same no-store header as the 200 (same shape as handleCreateCheckout)"
    - "The reply body is written field by field, never copied from the stored record, so a field added to the record later cannot reach the public runner by accident"
    - "The id shape and the bearer token are checked before the first Redis call, proven by a spy that records every command"

key-files:
  created:
    - server/utils/provision-manifest.ts
    - server/api/provision-manifest.get.ts
    - server/api/provision-manifest/ack.post.ts
    - tests/unit/provision-manifest.test.ts
  modified: []

key-decisions:
  - "Any request the token check cannot pass gets 401: no id, an id of the wrong shape, a repeated id, no header, the shared secret alone, another site's token, an empty server secret. A valid token for an id nobody holds gets 404. So 404 is never reachable without the secret"
  - "A refusal is the same short body ({message}) whatever the cause, and carries no-store like the 200"
  - "The seven fields are provision_id, subdomain, site_name, organizer_email, topic_types_b64, ai_provider, ai_key_source. The plan text lists six and leaves out provision_id, which the 23-03 contract and the workflow's match check require"
  - "topic_types_b64 is always base64url (no padding) of the JSON list, cleaned again with cleanTopicTypes; an empty or unreadable list is sent as the encoding of [], which localnodes:topic-types accepts as nothing to add"
  - "A record with no aiProvider or aiKeySource gets gemini and platform; a record with a value outside the two lists each gets 404, so a site is never set up on a guess. ai_key is not in the reply until 23-18 adds organizer keys"
  - "A record missing subdomain, community name or address, or with a space or control character in the address, gets 404 (the workflow would refuse it anyway, and a line break would reach GITHUB_ENV)"
  - "Upstash reads a stored '2024' back as a number, so name and subdomain are turned back into text; the site name is collapsed to one line because the workflow refuses a multi-line value"
  - "The ack answers 200 {acked:true} for any valid token, including an id with no slot or no signup record, and the body is the same either way, so it never says whether the site brought a key"

patterns-established:
  - "The ack deletes only byok:{id} for the id the token was made for; any other field in the body is ignored"

requirements-completed: [ONB-01, ONB-02, ONB-07]

coverage:
  - id: D1
    description: "GET /api/provision-manifest returns the seven fields (page types as base64url JSON, no key for a platform key) for the right bearer token"
    requirement: ONB-01
    verification:
      - kind: unit
        ref: "tests/unit/provision-manifest.test.ts#provision-manifest: the fields"
        status: pass
    human_judgment: false
  - id: D2
    description: "A wrong, missing or other-site token gets 401 with no Redis read; an unknown id gets 404; every reply carries Cache-Control no-store"
    requirement: ONB-02
    verification:
      - kind: unit
        ref: "tests/unit/provision-manifest.test.ts#provision-manifest: who may read it"
        status: pass
      - kind: unit
        ref: "tests/unit/provision-manifest.test.ts#provision-manifest: caching and the launch gate"
        status: pass
    human_judgment: false
  - id: D3
    description: "POST /api/provision-manifest/ack deletes byok:{provisionId} for the token's own id, answers 200 whether or not a slot existed, and deletes nothing on a refusal"
    requirement: ONB-07
    verification:
      - kind: unit
        ref: "tests/unit/provision-manifest.test.ts#provision-manifest ack: the sealed key slot"
        status: pass
    human_judgment: false
  - id: D4
    description: "The two routes work together with the real workflow over HTTP with a real Upstash"
    verification: []
    human_judgment: true
    rationale: "No real service was called in this lane (fakes only); the first live manifest fetch happens in the Phase 23 Stripe test-mode dry run"

duration: about 15 min
completed: 2026-11-08
status: complete
---

# Phase 23 Plan 25: Manifest and ack endpoints for the provisioning workflow Summary

**The provisioning workflow can now read a new site's organizer address, community name, page types and AI choice from a private page that opens only with that site's own token, and tell the app to delete the sealed key once it has copied everything.**

## Precondition check

Read-only, from the onboarding checkout (`~/Code/localnodes/localnodes-onboarding`, branch `lane/phase-23`) at `08243e2`: `git merge-base --is-ancestor be22ff3 HEAD` exited 0; `git log --oneline | grep 'feat(23-11)'` printed two commits (`1fc9f1d`, `9d0e85a`; read, per ruling P-2, as "committed on lane/phase-23", not "merged on main"); `git status --short` was clean.

## Performance

- **Duration:** about 15 min
- **Tasks:** 2 (a tracer and an auto task), each as a test commit and a feature commit
- **Files created:** 4 (all in the onboarding repo); no fresh3 code file touched

## Accomplishments

- `GET /api/provision-manifest?provision_id=...` returns exactly `provision_id`, `subdomain`, `site_name`, `organizer_email`, `topic_types_b64`, `ai_provider`, `ai_key_source`, built field by field. The values match the shape the workflow checks (the 23-03 step and its `fake-curl.py` fixture): same ids and subdomain as the dispatch, single-line name and address, base64url page types, provider in gemini or openrouter, key source in platform or organizer.
- A wrong token never reaches Redis: the id shape and the HMAC check (the constant-time `hasValidProvisionToken` from 23-11) run first, and a spy that records every command shows an empty call list for seven kinds of bad header, an empty server secret and five kinds of bad id.
- `POST /api/provision-manifest/ack` deletes `byok:{provisionId}` for the id the token was made for and answers `200 {acked: true}` whether or not a slot was there. A bad token or a malformed body gets 401 and deletes nothing.
- Every reply, 200, 401 and 404, carries `Cache-Control: no-store`. Neither route is in `GATED_API`; a test asserts `gateDecision` passes both paths while the flag is closed.

## Task Commits

All in `~/Code/localnodes/localnodes-onboarding` on `lane/phase-23`, by explicit path. Nothing pushed.

1. **Task 1 (tracer): manifest** - `42161b5` (test), `3969752` (feat)
2. **Task 2: ack** - `1ec9020` (test), `8434a63` (feat)

**Plan metadata:** the docs commit in `fresh3-p23` that holds this SUMMARY (hash in the orchestrator's report).

## Files Created/Modified

- `server/utils/provision-manifest.ts` - `handleManifest` and `handleManifestAck`, injected Redis and secret
- `server/api/provision-manifest.get.ts` - thin GET route (sets status and no-store, returns the body)
- `server/api/provision-manifest/ack.post.ts` - thin POST route
- `tests/unit/provision-manifest.test.ts` - 54 cases

## Decisions Made

See `key-decisions`. The two that later plans depend on: **23-18** must store the sealed key at `byok:{provisionId}` (the ack deletes that exact key) and add `ai_key` to the manifest body itself, with its own test, because the body is an allow-list that would drop it; and the open-flag (public) checkout path writes no `signup:{id}` record, so it has no manifest and would answer 404 (23-11 already refuses that path before any dispatch, so the workflow is never started for it).

## Verification

- Red first, seen: before the util existed the test file could not load (`Failed to load url ../../server/utils/provision-manifest`); with Task 1 in place, the 20 ack cases failed (`handleManifestAck` missing) until Task 2.
- `npx vitest run tests/unit/provision-manifest.test.ts`: 54 passed. `npm test`: 24 files, 678 passed. `npm run build`: complete, with the landing-claims check PASS; the build output holds `provision-manifest.get.mjs` and `provision-manifest/ack.post.mjs`.
- Acceptance: `grep -c 'no-store' server/utils/provision-manifest.ts` prints 3 (baseline: file absent). Each behaviour bullet of both tasks is a named test case.
- Mutation checks, each shown to turn named cases red and then reverted: dropping the token check on the manifest (9 red); reading Redis before the token check (8 red); spreading the stored record into the body (2 red, the field allow-list); sending no `no-store` (1 red); dropping the token check on the ack (7 red); deleting extra keys named in the body (1 red); skipping the delete (3 red); making the ack body say whether a key existed (1 red). The final file passes 54 of 54.

## Deviations from Plan

### Lane overrides (not deviations from the rules)

- The plan says to branch `feat/23-25-manifest`; the lane rules (ruling P-2) say commit on `lane/phase-23` and never push or branch to main, so all four commits are there.

### Auto-fixed Issues

**1. [Rule 2 - Missing critical] Handlers answer with { status, headers, body } instead of throwing**
- **Found during:** Task 1
- **Issue:** The plan requires every manifest and ack reply to carry no-store. A thrown 401 or 404 cannot carry a header from a pure function, so only the 200 could have.
- **Fix:** Both handlers return `{ status, headers, body }` (the shape `handleCreateCheckout` already uses); the routes call `setResponseStatus` and `setResponseHeaders`.
- **Files modified:** `server/utils/provision-manifest.ts`, both routes
- **Verification:** the no-store tests for 200, 401 and 404 on both handlers; mutation 4
- **Committed in:** `3969752`, `8434a63`

**2. [Rule 2 - Missing critical] Guards on what the record may hold**
- **Found during:** Task 1
- **Issue:** The stored values come from sign-up input and Upstash's read-back. A community name of digits arrives as a number; the community name rule allows a line break, which the workflow refuses and which would otherwise reach `GITHUB_ENV`; an address with a line break could do the same; a record with an unknown provider or key source would be set up on a guess.
- **Fix:** name and subdomain turned back into text; site name collapsed to one line; an address with whitespace or a control character, a missing field, or an unrecognised provider or key source gets 404 rather than a manifest.
- **Files modified:** `server/utils/provision-manifest.ts`
- **Verification:** the number-looking, multi-line, control-character, missing-field and unrecognised-value cases
- **Committed in:** `3969752`

**3. [Rule 1 - Plan text] The "seven fields" omit provision_id in the plan's truth**
- **Found during:** Task 1
- **Issue:** The plan truth lists six names and calls them seven; the 23-03 contract and the workflow's own match check (`.provision_id == $id`) need `provision_id` as the seventh.
- **Fix:** `provision_id` is in the reply. No change on the workflow side.
- **Committed in:** `3969752`

---

**Total deviations:** 3 auto-fixed (2 missing critical, 1 plan wording). **Impact on plan:** none on scope; the workflow contract is unchanged and no mismatch with 23-03 or 23-08 was found, so no checkpoint was needed.

## Issues Encountered

None.

## User Setup Required

None - no external service configuration required. `NUXT_PROVISION_CALLBACK_SECRET` (already the callback's secret) is the only value the routes read.

## Threat Flags

None. T-23-36 (token before any read, no-store, ungated for server-to-server use) and T-23-73 (ack deletes the sealed slot) are mitigated and covered by tests. A valid token for an unknown id yields 404, which only a holder of the secret can see.

## Known Stubs

None.

## Next Phase Readiness

- The workflow's manifest fetch and ack now have endpoints that match the contract used by 23-03 and 23-08. 23-18 adds the sealed key (`byok:{provisionId}`, with its own deletion on complete and refund) and `ai_key` in the manifest.
- No real service was called, so the first live fetch and ack are for the Stripe test-mode dry run (D4 above).

## Self-Check: PASSED

- Files: `provision-manifest.ts`, `provision-manifest.get.ts`, `provision-manifest/ack.post.ts`, `provision-manifest.test.ts` all present in the onboarding repo.
- Commits: `42161b5`, `3969752`, `1ec9020`, `8434a63` all ancestors of `lane/phase-23` HEAD; `git rev-list --count 08243e2..HEAD` is 4.
- `npm test` 678 passed, `npm run build` complete. STATE.md, ROADMAP.md, REQUIREMENTS.md and `.planning/config.json` untouched; nothing pushed.

---
*Phase: 23-self-serve-onboarding*
*Completed: 2026-11-08*
