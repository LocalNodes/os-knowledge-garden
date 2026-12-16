---
phase: 22-document-importer-cited-group-answers
plan: 31
subsystem: ai-overview
tags: [drupal, php, phpunit, flood, permissions, robots, composer-scaffold, d-27, know-03]
status: complete

requires:
  - phase: 22-19
    provides: "Locker::getContentHash() one-line lock recompute after an extra change"
  - phase: 22-22
    provides: "AiOverviewController single miss path (buildAndCache), source-set cache key, AiOverviewService::retrieve()/generateFromResults(), OverviewTrait"
provides:
  - "Permission 'use ai overview'; route social_ai_indexing.ai_overview requires it and is _format json"
  - "social_ai_indexing.install: social_ai_indexing_install(bool $is_syncing), _social_ai_indexing_grant_overview_permission()"
  - "AiOverviewBlock::blockAccess(): allowedIfHasPermission('use ai overview')"
  - "Config social_ai_indexing.settings (overview_flood.user_limit 30, ip_limit 120, window 3600; overview_max_query_chars 300) + schema"
  - "AiOverviewController: 413 over the length limit; 429 + Retry-After over the user or IP flood limit; FLOOD_USER_EVENT / FLOOD_IP_EVENT registered once per answer-cache miss; DEFAULT_* fallbacks"
  - "Log record 'overview_rate_limited limit=@limit window=@window'"
  - "robots.txt append (html/modules/custom/social_ai_indexing/scaffold/robots.append.txt) via composer extra.drupal-scaffold.file-mapping"
  - "Tests: Kernel OverviewAccessTest (4), OverviewCostTest (8)"
affects: [22-32, 22-33]

actuals:
  tokens: 7900     # chars/4 over the added lines of this plan's 5 commits (31,541 chars), html/ and composer files
  tasks: 3
  commits: 5       # MEASURED: git rev-list --count d3b59af..HEAD before this docs commit; all 5 are this plan's
plan_head_before: d3b59afe68b6ec8f24e1e6e0bfab722bd8dbcecc
plan_head_after: a2365a07472774d991c06ca65e3bb4ea0f8dd432

tech-stack:
  added: []
  patterns:
    - "Flood check before retrieval, register right after an answer-cache miss: every path that may have paid for an embedding counts, cache hits are free"
    - "Pass the request's client IP to the flood service explicitly instead of relying on the request stack's current request"
    - "Kernel tests that count flood events swap in DatabaseBackend: KernelTestBase registers the memory flood backend"
    - "Config read with class-constant fallbacks, for instances where the module was enabled before its config object shipped"
    - "A JSON-only route (_format json) so a refused request is a JSON 403, not r4032login's redirect"

key-files:
  created:
    - html/modules/custom/social_ai_indexing/social_ai_indexing.permissions.yml
    - html/modules/custom/social_ai_indexing/social_ai_indexing.install
    - html/modules/custom/social_ai_indexing/config/install/social_ai_indexing.settings.yml
    - html/modules/custom/social_ai_indexing/config/schema/social_ai_indexing.schema.yml
    - html/modules/custom/social_ai_indexing/scaffold/robots.append.txt
    - html/modules/custom/social_ai_indexing/tests/src/Kernel/OverviewAccessTest.php
    - html/modules/custom/social_ai_indexing/tests/src/Kernel/OverviewCostTest.php
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/.tdd-evidence/22-31-t1-red.json
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/.tdd-evidence/22-31-t1-red-junit.xml
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/.tdd-evidence/22-31-t2-red.json
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/.tdd-evidence/22-31-t2-red-junit.xml
  modified:
    - html/modules/custom/social_ai_indexing/social_ai_indexing.routing.yml
    - html/modules/custom/social_ai_indexing/src/Plugin/Block/AiOverviewBlock.php
    - html/modules/custom/social_ai_indexing/src/Controller/AiOverviewController.php
    - composer.json
    - composer.lock

key-decisions:
  - "22-31: The overview route is _format json. Without it, Open Social's r4032login turned the anonymous 403 into a 307 redirect to /user/login. Request format defaults to json from the route's single _format, so the JS's /api/ai/overview?q= URL is unchanged."
  - "22-31: The controller falls back to class constants (30, 120, 3600, 300) when social_ai_indexing.settings is missing. Instances that already had the module enabled never get the new config object on redeploy, and a missing limit would otherwise read as 0 and refuse every request."
  - "22-31: Flood identifiers are passed explicitly: 'uid:<uid>' for the user event and $request->getClientIp() for the IP event. Same value as the flood service's default in production; testable with synthetic requests."
  - "22-31: The user limit is checked before the IP limit, and the log names whichever trips first."

requirements-completed: []   # KNOW-03 is shared with sibling plans still open (22-32, 22-33)

coverage:
  - id: D1
    description: "Anonymous: route denied, HTTP 403, no PreGenerateResponseEvent; block hidden"
    requirement: KNOW-03
    verification: "OverviewAccessTest::testAnonymousIsDenied, ::testBlockAccess; DDEV curl 403 (JSON)"
  - id: D2
    description: "hook_install grants 'use ai overview' to authenticated, idempotently, not during sync"
    requirement: KNOW-03
    verification: "OverviewAccessTest::testGrantHelperIsIdempotent, ::testInstallHookSkipsConfigSync; Functional OverviewCacheLeakTest/OverviewSanitiseTest still 200 for members over HTTP"
  - id: D3
    description: "Flood: user and IP limits, 429 + Retry-After, no retrieval or model call, cached answers free, empty and 'no overview' misses count"
    requirement: KNOW-03
    verification: "OverviewCostTest (6 tests)"
  - id: D4
    description: "413 over 300 characters before retrieval, model call or flood event"
    requirement: KNOW-03
    verification: "OverviewCostTest::testLengthLimit"
  - id: D5
    description: "Shipped config values and strict schema"
    requirement: KNOW-03
    verification: "OverviewCostTest::testShippedConfig"
  - id: D6
    description: "robots.txt Disallow: /api/ai/ through the scaffold append"
    requirement: KNOW-03
    verification: "Task 3 grep verify; curl https://fresh3.ddev.site/robots.txt; composer validate"
---

# Phase 22 Plan 31: Members-only, rate-limited AI overview Summary

**The search page's AI overview now answers signed-in members only. Each member gets at most 30 counted overview requests an hour and each client IP 120. A question over 300 characters is refused before any retrieval or paid call. Cached answers stay free. robots.txt keeps crawlers off /api/ai/ on every fresh build.**

## Performance

- **Tasks:** 3 of 3
- **Commits:** 5, all this plan's
- **Started:** 2026-11-05, about 16:30Z; finished about 17:45Z
- **Files:** 11 created (4 of them TDD evidence), 5 modified

## Accomplishments

- **Members only (D-27a).**
  - New permission `use ai overview`, required by `/api/ai/overview`.
  - `social_ai_indexing_install()` grants it to the authenticated role. It's idempotent and skipped during a config sync. It's a hook_install because the role is core config.
  - `AiOverviewBlock::blockAccess()` hides the block from anonymous visitors, so their search pages load no overview script and make no request. Checked on DDEV: an anonymous `/search/all/garden` has no `aiOverview` setting.
- **Length limit (T-22-99).** A question over `overview_max_query_chars` (300), after normalisation, gets 413 with `{"summary_html": null}`. That happens before the flood check, retrieval or any provider call.
- **Flood control (D-27a, D-27e).**
  - Before retrieval, the controller checks `social_ai_indexing.overview_user` (identifier `uid:<uid>`, limit 30) and then `social_ai_indexing.overview_ip` (client IP, limit 120), over a 3600-second window.
  - Over either limit, it returns 429 with `{"summary_html": null}` and `Retry-After: 3600`. It does no retrieval and makes no model call, even for a question that's already cached.
  - Right after an answer-cache miss, both events are registered once. That holds whether the miss ends in an answer, an empty result or 'no overview'. Cache hits register nothing.
  - The log record is `overview_rate_limited limit=@limit window=@window`, with no question text.
- **Config.** `social_ai_indexing.settings` ships in config/install with a schema. Nothing is set from the entrypoint.
- **robots.txt (D-27d).** `scaffold/robots.append.txt` adds `Disallow: /api/ai/` and `Disallow: /index.php/api/ai/`. It's wired through `extra.drupal-scaffold.file-mapping`. In composer.lock only the content-hash line changed.

## Task Commits

1. **Task 1 RED:** `55b210d` test: OverviewAccessTest. 4 of 4 tests fail on assertions, and the classifier returned RED_EVIDENCE_OK.
2. **Task 1 GREEN:** `5c98f7b` feat: permission, route (plus `_format: json`), install hook, block access.
3. **Task 2 RED:** `dc93975` test: OverviewCostTest. 8 of 8 tests fail on assertions, and the classifier returned RED_EVIDENCE_OK.
4. **Task 2 GREEN:** `74c6de2` feat: controller length limit and flood control, config, schema, and the test's DatabaseBackend swap.
5. **Task 3:** `a2365a0` build: robots append file, composer.json file-mapping, lock content-hash.

## TDD Gate Compliance

- **Task 1 RED** (`.tdd-evidence/22-31-t1-red.json`): RED_EVIDENCE_OK, with 4 of 4 tests failing.
  - The access manager allowed anonymous visitors (the route still needed only `access content`).
  - The grant helper and install hook were undefined. These are `function_exists` assertions, so the run had no fatals.
  - The block was visible to anonymous visitors.
- **Task 2 RED** (`.tdd-evidence/22-31-t2-red.json`): RED_EVIDENCE_OK, with 8 of 8 tests failing.
  - Flood counts were 0 where misses must register.
  - Requests got 200 where 429 or 413 was expected.
  - The shipped config file was absent.
  - The answered-question assertions in the same tests passed first, so the fixtures were sound.
- **GREEN:** both classes pass (see below).

## Test Results

- `bash scripts/run-phpunit.sh --filter OverviewAccessTest html/modules/custom/social_ai_indexing` gives `OK (4 tests, 137 assertions)`.
- `bash scripts/run-phpunit.sh --filter OverviewCostTest html/modules/custom/social_ai_indexing` gives `OK (8 tests, 383 assertions)`.
- **Plan verification, the six-class filter** `'OverviewAccessTest|OverviewCostTest|OverviewLeakTest|OverviewRewriteTest|OverviewCacheLeakTest|LogHygieneTest'`: `OK (24 tests, 1329 assertions)`.
  - Counted per class: 4 + 8 + 5 + 5 + 1 + 1.
  - This run includes OverviewLeakTest's D-28 rows: a member of G never sees H, and a member who leaves G stops seeing G.
- **Functional** `'OverviewCacheLeakTest|OverviewSanitiseTest'` after Task 1: `OK (2 tests, 89 assertions)`. Members still get 200 over HTTP through the hook_install grant and the `_format: json` route.
- **DDEV:**
  - An anonymous `curl https://fresh3.ddev.site/api/ai/overview?q=garden` gets 403 `application/json` (`{"message":"The 'use ai overview' permission is required."}`).
  - `https://fresh3.ddev.site/robots.txt` lists `Disallow: /api/ai/` (line 76).
  - `ddev composer validate --no-check-publish --no-check-all` exits 0.
  - `composer install --dry-run` shows no "lock file is not up to date" warning.
- **Dev-site conveniences:**
  - Granted the permission through the install helper (`php:eval`) and created `social_ai_indexing.settings` from the shipped YAML, then ran `drush cr`.
  - Both are non-destructive. There are no entrypoint changes.
- **Contrib check after `drupal:scaffold` and after the dry-run:** `git status --short html/modules/contrib html/core` is empty, `html/modules/contrib` still holds 91 entries, and `search_api` is present.

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 1 - Bug] r4032login turned the anonymous 403 into a 307 redirect**
- **Found during:** Task 1, the DDEV verify step. The Kernel test passed, because r4032login isn't enabled there.
- **Issue:** Open Social enables r4032login. For html-format requests, it turns an anonymous 403 into a 307 to `/user/login?destination=…`. The plan's must-have and verify expect a 403. No Gemini call was made either way.
- **Fix:** the route now requires `_format: 'json'`. Core's RequestFormatRouteFilter then defaults the request format to json, so the URL is unchanged. ExceptionJsonSubscriber returns a JSON 403, and r4032login only handles html.
- **Files:** `social_ai_indexing.routing.yml`
- **Commit:** `5c98f7b`

**2. [Rule 2 - Missing critical] Fallback limits when the config object is missing**
- **Issue:** the Kernel base never installs this module's config, and existing instances won't get `social_ai_indexing.settings` on redeploy. Without a fallback, the limits read as NULL: `isAllowed()` would refuse every request, and the length limit would refuse every question.
- **Fix:** `setting()` reads the config value and falls back to the `DEFAULT_*` class constants (30, 120, 3600, 300).
- **Commit:** `74c6de2`

**3. [Rule 1 - Test bug] Kernel tests use the memory flood backend**
- **Issue:** KernelTestBase registers `Drupal\Core\Flood\MemoryBackend`, so my flood-table counts read 0 in the first GREEN run. The 429 assertions passed.
- **Fix:** OverviewCostTest swaps in the production `DatabaseBackend`. The tests now read the same table a live site uses. The RED run is still valid, because nothing registered at all before GREEN.
- **Commit:** `74c6de2`

**4. [Rule 3 - Testability] Flood identifiers are passed explicitly**
- **Change:** the plan named the flood service's default identifier for the IP event. The controller passes `$request->getClientIp()` explicitly instead.
- **Why:** in production that's the same value. In a Kernel test, the request stack's current request isn't the synthetic one, so the default would make the IP case impossible to tell apart.
- **Commit:** `74c6de2`

**Total deviations:** 1 bug, 1 piece of missing critical functionality, 1 test fix, 1 testability change. **Impact:** every must-have holds as written.

## Threat Flags

| Flag | File | Description |
|------|------|-------------|
| threat_flag: log-content | html/core/lib/Drupal/Core/Logger/LoggerChannel.php (core behaviour) | Every log record on the overview route gets `request_uri` from the logger channel, and that's the full URL with `?q=<question>`. This plan's own message and context hold only the limit and the window, which OverviewCostTest asserts, excluding the keys the channel adds. dblog's location column still holds the question for `overview_rate_limited`, and for 22-22's existing `AI overview failed` record. Logged in deferred-items.md for the orchestrator. |
| threat_flag: ip-spoofing | html/sites/default/settings.php | `reverse_proxy_addresses` trusts 0.0.0.0/0, so the per-IP leg is advisory (T-22-94). The per-user leg is binding. Flagged for Tom. |

## Known Stubs

None.

## Notes for the orchestrator and Tom

- **Deploy note (Tom), already in 22-CONTEXT D-27 and T-22-97:** on an existing instance such as Cascadia, grant `use ai overview` to authenticated users once. Without the grant, members lose the overview after the redeploy, because hook_install doesn't run again. The config object isn't required, thanks to the fallback.
- **The robots.txt append leaves a blank line before the new lines.** drupal-scaffold's AppendOp always adds `"\n"`, and core's robots.txt already ends with one. RFC 9309 allows blank lines inside a group, so Google and Bing read the lines as part of core's `User-agent: *` group. A strict 1994-style parser would treat them as an orphaned record.
- **`composer install --dry-run` lists pre-existing vendor drift:** it would remove deepseek, openai and ollama, and move siwe_login from beta4 to beta5. That's other sessions' lock changes, not yet installed in DDEV's vendor. Nothing was installed.

## Self-Check: PASSED
