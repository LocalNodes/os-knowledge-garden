---
phase: 22-document-importer-cited-group-answers
plan: 15
subsystem: api
tags: [ssrf, symfony-http-client, no-private-network, fetch, bot-challenge, phpunit]

requires:
  - phase: 22-01
    provides: "localnodes_import module skeleton and the PHPUnit runner (scripts/run-phpunit.sh)"
  - phase: 22-03
    provides: "symfony/http-client v6.4.50 + http-foundation v6.4.50, and the explicit-subnets hand-off"
provides:
  - "Drupal\\localnodes_import\\Fetch\\SafeFetcher: get(url, 'html'|'json'): FetchResult; static isAllowedUrl(); static blockedSubnets()"
  - "Drupal\\localnodes_import\\Fetch\\FetchResult: ok()/failed(), reason constants (blocked_address, no_response, too_big, not_a_page, not_found, bot_challenge, unknown)"
  - "SafeFetcherTest: 120 cases, no network (MockHttpClient + stub resolver)"
affects: [22-18, 22-24, "web-page importer", "MediaWiki path", "S3 form validation"]

actuals:
  tokens: 13296
  tasks: 2
  commits: 2

plan_head_before: f36feaf02a736272ad2307d8476f420f15f8ae71
plan_head_after: ef856d2dea67a23cca64232c79158b25e9cd5629

tech-stack:
  added: []
  patterns:
    - "Defence in depth around NoPrivateNetworkHttpClient: our own per-hop isAllowedUrl() (scheme, port, userinfo, literal address) before the client's resolve-pin-recheck"
    - "Own redirect loop with max_redirects 0, so every hop gets the full check and the per-host politeness wait"
    - "Size guard as a flag set inside on_progress, read in the catch, so it survives however the transport wraps the exception"
    - "Bounded gzip inflate in 8 KB slices, stopped at the cap (we send Accept-Encoding ourselves, which turns off Symfony's own decoding)"

key-files:
  created:
    - html/modules/custom/localnodes_import/src/Fetch/SafeFetcher.php
    - html/modules/custom/localnodes_import/src/Fetch/FetchResult.php
    - html/modules/custom/localnodes_import/tests/src/Unit/SafeFetcherTest.php
  modified: []

key-decisions:
  - "EXTRA_BLOCKED holds 8 ranges, not the plan's 4: CGNAT, 192.0.0.0/24, 198.18.0.0/15 plus all five IPv6 transition prefixes (::/96, 2002::/16, 2001::/32, 64:ff9b::/96, 64:ff9b:1::/48), per Tom's 22-03 'both' decision. A test reflects into the guard client to prove it was built with the explicit list"
  - "SafeFetcher sends Accept-Encoding: gzip itself, which turns off Symfony's automatic decoding, so it inflates gzip/deflate itself, in slices, and refuses anything that grows past 5 MB (gzip bomb -> too_big)"
  - "Reasons not fixed by the plan: redirect exhaustion and 5xx -> no_response ('try again later'); plain 403, 401, other 4xx, 3xx without Location and an undecodable body -> unknown"
  - "A host that answered with a bot challenge is remembered for the life of the fetcher: later addresses on it return bot_challenge with no request (no repeat hits on a site that said no)"
  - "Constructor gained an optional 5th argument, ?Closure $resolve (host -> IP), a test seam passed through the client's 'resolve' option so it is pinned and checked exactly like a real lookup. Production leaves it NULL"

patterns-established:
  - "Unit tests that touch HTTP use MockHttpClient plus a stub resolver that fails the test on any unknown host, so no test can reach real DNS"
  - "Mutation-check guards: removing the per-hop check, the NoPrivate wrapper, the challenge memory, the sleep, the progress cap or the explicit subnet list each turns the suite red"

requirements-completed: [KNOW-02]

coverage:
  - id: D1
    description: "Pasted addresses are only fetched over http/https on 80/443 with no userinfo, and never to private, loopback, link-local, CGNAT, ULA, IPv4-mapped, IPv4-compatible, 6to4, Teredo or NAT64 addresses, checked after DNS resolution with the answer pinned"
    requirement: KNOW-02
    verification:
      - kind: unit
        ref: "html/modules/custom/localnodes_import/tests/src/Unit/SafeFetcherTest.php#testBlockedAddresses (59 rows), testPrivateLiteralIsRefusedBeforeAnyRequest, testResolvedAddressIsPinned, testGuardClientUsesTheExplicitBlocklist, testIsAllowedUrl (34 rows)"
        status: pass
    human_judgment: false
  - id: D2
    description: "Redirects are followed by our code, at most 3 hops, every hop re-checked"
    requirement: KNOW-02
    verification:
      - kind: unit
        ref: "SafeFetcherTest#testFourRedirectsFail, testThreeRedirectsAreFollowed, testRedirectToPublicHost, testRelativeRedirects, testPrivateRedirectTargetIsNeverRequested"
        status: pass
    human_judgment: false
  - id: D3
    description: "Over 5 MB (declared, downloaded or decoded), timeouts and wrong content types are refused with their own reason codes; 404/410 are not_found"
    requirement: KNOW-02
    verification:
      - kind: unit
        ref: "SafeFetcherTest#testOversizeBodyIsTooBig, testOversizeContentLengthIsRefusedWithoutReading, testBodyAtTheCapIsAllowed, testGzipIsDecodedWithinTheCap, testTimeoutIsNoResponse, testWrongContentTypeIsRefused, testGoneAndMissingAreNotFound, testOtherStatusCodes"
        status: pass
    human_judgment: false
  - id: D4
    description: "One honest User-Agent, Accept-Encoding gzip and no cookies on every hop; at least 1 s between requests to the same host"
    requirement: KNOW-02
    verification:
      - kind: unit
        ref: "SafeFetcherTest#testHonestHeadersOnEveryHop, testDefaultUserAgentIsHonest, testPolitePerHostInterval, testPoliteIntervalAppliesToRedirectHops"
        status: pass
      - kind: other
        ref: "Task 2 grep gate: PRIVATE_SUBNETS and '64:ff9b::/96' present, no Mozilla|Chrome/|Safari/ in SafeFetcher.php"
        status: pass
    human_judgment: false
  - id: D5
    description: "A 403 with cf-mitigated: challenge (or a challenges.cloudflare.com body) is bot_challenge after exactly one request, and is never retried"
    requirement: KNOW-02
    verification:
      - kind: unit
        ref: "SafeFetcherTest#testBotChallengeIsReportedAndNeverRetried, testBotChallengeByBody, testBotChallengeAfterRedirect"
        status: pass
      - kind: other
        ref: "One-off live smoke in the DDEV web container (not a test): https://p2pfoundation.net/Bioregionalism -> bot_challenge"
        status: pass
    human_judgment: false

duration: 11min
completed: 2026-11-05
status: complete
---

# Phase 22 Plan 15: SafeFetcher Summary

**`SafeFetcher` fetches pasted addresses through Symfony's `NoPrivateNetworkHttpClient`, built with an explicit 25-range blocklist (PRIVATE_SUBNETS plus EXTRA_BLOCKED, de-duplicated). Before each hop our own code checks scheme, port, userinfo and literal addresses, follows redirects itself (3 hops at most), caps bodies at 5 MB (gzip-bomb safe), sends one honest User-Agent at a polite 1 s per host, and reports a Cloudflare challenge as `bot_challenge` without ever retrying it. 120 unit tests, no network.**

## Performance

- **Duration:** about 11 min
- **Started:** 2026-11-05T03:46:05Z
- **Completed:** 2026-11-05T03:57:16Z
- **Tasks:** 2 of 2 (RED, then GREEN)
- **Files created:** 3

## Accomplishments

- `FetchResult` (final readonly): `ok(body, contentType, finalUrl)` and `failed(reason)`. The reason must be one of the seven codes; anything else throws.
- `SafeFetcher::get($url, 'html'|'json')`:
  - Before every hop, `isAllowedUrl()` checks: scheme http/https, port 80/443 (or none), no user or password, no `localhost`/`*.localhost`, no numeric IPv4 forms (`2130706433`, `0x7f000001`, `0177.0.0.1`, `127.1`), no IPv6 zone id, no whitespace or backslash. IP literals are checked against the full blocklist.
  - Then `NoPrivateNetworkHttpClient(..., blockedSubnets())` resolves the host, pins the answer, and re-checks the connected `primary_ip`.
  - The client gets `max_redirects: 0`, `timeout: 10` and `max_duration: 20`. Our loop follows Location headers itself and resolves relative ones against the current URL using RFC 3986 dot-segment removal.
  - A body over 5 MB is refused at three points: the declared Content-Length, on progress while it downloads, and after decoding.
  - The content-type check uses only the media type, so `application/json; charset=utf-8` passes.
  - Requests send headers `User-Agent`, `Accept` and `Accept-Encoding: gzip`, and no cookies. Set-Cookie headers on redirects are not carried to the next hop.
  - At most one request runs at a time. Requests to the same host, redirect hops included, wait out the rest of the 1 s interval.
  - Response bodies are never logged.
- **Live smoke check** (run once in the DDEV web container through the real curl transport; not part of the suite):
  - Wikipedia article: HTML decoded correctly.
  - Wikipedia `api.php`: JSON returned, after a polite wait of about 0.8 s.
  - `http://127.0.0.1/`: `blocked_address`.
  - `localtest.me` (public DNS that resolves to 127.0.0.1): `blocked_address`.
  - `p2pfoundation.net`: `bot_challenge`.
- **Mutation check** (each guard removed by hand, then restored, and the suite run):
  - No per-hop check: 25 red.
  - No NoPrivate wrapper: 5 red.
  - No challenge memory: 1 red.
  - No sleep: 2 red.
  - No progress cap: 1 red.
  - Library-default subnets: 1 red (`testGuardClientUsesTheExplicitBlocklist`, added in GREEN for this).

## Task Commits

1. **Task 1: SSRF test matrix first (red)**: `de49e80` (test). The RED run gave `Tests: 119 … Errors: 118, Failures: 1` with `Class "Drupal\localnodes_import\Fetch\SafeFetcher" not found`. The W-2 gate passed.
2. **Task 2: SafeFetcher and FetchResult (green)**: `ef856d2` (feat). `OK (120 tests, 365 assertions)`, runner exit 0, Task 2 grep gate passes, phpcs (Drupal, DrupalPractice) is clean on all three files.

## TDD Gate Compliance

- RED `de49e80` (`test(22-15)`) comes before GREEN `ef856d2` (`feat(22-15)`). RED evidence is the PHPUnit `Tests:` summary line plus the missing-class message. That is a real PHPUnit run, not a runner or docker failure.
- The GREEN commit also touches the test file in two ways:
  - It adds `testGuardClientUsesTheExplicitBlocklist`. The mutation check showed that nothing else catches a fallback to the library-default subnets, because http-foundation 6.4.50's own list already covers them.
  - It applies phpcs fixes (renamed `testWrongContentTypeIsNotAPage` to `testWrongContentTypeIsRefused`, and split long arrays).
- No REFACTOR commit was needed.

## Files Created/Modified

- `html/modules/custom/localnodes_import/src/Fetch/SafeFetcher.php`: the fetcher, plus `isAllowedUrl()` and `blockedSubnets()`.
- `html/modules/custom/localnodes_import/src/Fetch/FetchResult.php`: the typed result and the reason constants.
- `html/modules/custom/localnodes_import/tests/src/Unit/SafeFetcherTest.php`: the SSRF, caps, challenge and politeness matrix (`@group phase22`, `@group phase22_unit`).

## Decisions Made

See `key-decisions` in the frontmatter. For 22-18: `FetchResult::BOT_CHALLENGE` etc. are constants. The reason strings match the 22-18 list exactly. 22-18 should also cover `unknown`, which already has a UI-SPEC row.

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 2 - Security, orchestrator-directed] Blocklist widened to the five IPv6 transition prefixes**
- **Found during:** Task 1 (hand-off from 22-03)
- **Issue:** The plan's `EXTRA_BLOCKED` listed only 4 ranges. Tom's 22-03 "both" decision requires `::/96`, `2002::/16`, `2001::/32`, `64:ff9b::/96` and `64:ff9b:1::/48` explicitly.
- **Fix:** `EXTRA_BLOCKED` has 8 ranges. The matrix has one row per prefix (`::7f00:1`, `2002:7f00:1::`, `2001:0:4136:e378:8000:63bf:3fff:fdd2`, `64:ff9b::7f00:1`, `64:ff9b:1::a00:1`), and a reflection test proves the explicit list reaches the client.
- **Commit:** de49e80, ef856d2

**2. [Rule 1 - Bug] Gzip bodies would have reached the importer still compressed**
- **Found during:** Task 2
- **Issue:** `CurlResponse`/`NativeResponse` only inflate when the caller did not set `Accept-Encoding`. The plan requires setting it to `gzip`, so a real site's body would come back as raw gzip bytes.
- **Fix:** A bounded `inflate_init`/`inflate_add` decoder (gzip, x-gzip, deflate) in 8 KB slices, with too_big past 5 MB and unknown for a broken stream. Confirmed live against Wikipedia.
- **Commit:** ef856d2

**3. [Rule 3 - Blocking] Optional `?Closure $resolve` constructor argument**
- **Found during:** Task 1
- **Issue:** NoPrivateNetworkHttpClient calls `gethostbynamel()` for any hostname that isn't in the request's `resolve` option. The DNS-answer, redirect and politeness cases need hostnames, and unit tests must not touch the network.
- **Fix:** A 5th optional argument (after the plan's four, so the 22-18 contract is unchanged). When it is set, its answer goes into the `resolve` option, where the client pins and checks it the same way it would a real lookup. The stub fails the test on any host it doesn't know.
- **Commit:** ef856d2

**4. [Rule 2 - Correctness] Hardening beyond the plan**
- **What was added:**
  - `isAllowedUrl()` refuses `localhost` names, numeric IPv4 forms, IPv6 zone ids and whitespace or backslashes.
  - A challenged host is remembered for the life of the fetcher, and later addresses on it get no request.
  - A challenge is detected on any status that carries `cf-mitigated: challenge`, and also on a 503 body naming `challenges.cloudflare.com`.
- **Why:** Each one closes a known SSRF bypass, or stops the fetcher from repeatedly hitting a site that has already said no (D-23).
- **Commit:** ef856d2

**5. [State tracking] KNOW-02 kept Pending in REQUIREMENTS.md**
- **Found during:** state updates
- **Issue:** `requirements.mark-complete KNOW-02` ticked KNOW-02 and set its traceability row to Complete, in `67afbda`. SafeFetcher is only one piece of KNOW-02. The steward-facing web import (22-18, 22-24) isn't built yet, and earlier Phase 22 plans that list KNOW-02 (22-03) left it Pending.
- **Fix:** `ffd1394` puts both lines back to Pending. `requirements-completed: [KNOW-02]` stays in this frontmatter by plan convention: it means "contributes to", not "closes".
- **Commit:** ffd1394

---

**Total deviations:** 5 (1 orchestrator-directed security, 1 bug, 1 blocking, 1 hardening, 1 state-tracking). None change the 22-18/22-24 contract.

## Issues Encountered

- `inflate_add($ctx, '', ZLIB_FINISH)` on a stream that has already ended reports `Z_BUF_ERROR`. The decoder now finishes only streams that haven't ended. This was found by the gzip test.
- phpcs reports errors in other `localnodes_import` files from earlier plans (UploadController, UploadFilesForm, TopicFactory, the Kernel tests). They are out of scope and were not touched.

## Known Stubs

None.

## Threat Flags

None. The only new surface is the outbound fetch, which is T-22-40..43. All four are mitigated and tested here. Service wiring is in 22-18.

## User Setup Required

None.

## Next Phase Readiness

22-18 can wire `SafeFetcher` as a service. Pass the honest UA `LocalNodes-Importer/1.0 (+https://‹site host›; ‹site email›)`. Keep one fetcher per batch run so the per-host interval, the challenge memory and the client's DNS pin cache last across operations. 22-24 can call `SafeFetcher::isAllowedUrl()` in S3 validation.

---
*Phase: 22-document-importer-cited-group-answers*
*Completed: 2026-11-05*

## Self-Check: PASSED

- FOUND: html/modules/custom/localnodes_import/src/Fetch/SafeFetcher.php
- FOUND: html/modules/custom/localnodes_import/src/Fetch/FetchResult.php
- FOUND: html/modules/custom/localnodes_import/tests/src/Unit/SafeFetcherTest.php
- FOUND: commit de49e80 (RED) and ef856d2 (GREEN) are ancestors of HEAD
- `SafeFetcher::blockedSubnets()` returns 25 unique ranges
