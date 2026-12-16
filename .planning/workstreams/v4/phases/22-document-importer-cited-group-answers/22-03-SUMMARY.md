---
phase: 22-document-importer-cited-group-answers
plan: 03
subsystem: infra
tags: [composer, symfony-http-client, readability, ssrf, lockfile, supply-chain]

requires:
  - phase: 22-02
    provides: "Environment ready (mkcert, private://, wiki fixtures); the Wave 2 entry point"
  - phase: 18
    provides: "Lock discipline: scoped updates only, flag-free install (config.platform.ext-gmp), Locker content-hash graft procedure"
provides:
  - "symfony/http-client v6.4.50 (NoPrivateNetworkHttpClient) + symfony/http-client-contracts v3.8.1 in composer.lock/vendor"
  - "fivefilters/readability.php v3.3.3 in composer.lock/vendor"
  - "symfony/http-foundation v6.4.50 (approved CVE bump): IpUtils::PRIVATE_SUBNETS now covers the IPv6 transition prefixes"
  - "Hand-off contract for 22-15: explicit $subnets list + per-prefix SSRF test rows"
affects: [22-15, 22-18, "SafeFetcher", "web-page importer", "Phase 22 dependency hygiene"]

actuals:
  tokens: 3733
  tasks: 2
  commits: 5  # ledger instrument: git rev-list --count plan_head_before..plan_head_after; 4 of the 5 are concurrent Phase 19/20 session commits, 1 is this plan's task commit (see Issues Encountered)

plan_head_before: f03e31d00332f7ef0656f444a006677b52466a07
plan_head_after: f1fe0f63b25022a9212527042dcfd6cea11f1583

tech-stack:
  added: ["symfony/http-client ^6.4.50", "symfony/http-client-contracts ^3 (transitive)", "fivefilters/readability.php ^3.3"]
  patterns:
    - "Lock graft: run the scoped update in the container with Mutagen paused, then take only the approved entries out of the scoped lock and put them onto HEAD's lock. Keep HEAD's other packages and plugin-api-version, and use the content-hash the scoped run computed (checked with Composer\\Package\\Locker::getContentHash)"

key-files:
  created:
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/deferred-items.md
  modified:
    - composer.json
    - composer.lock

key-decisions:
  - "symfony/http-foundation bumped v6.4.34 -> v6.4.50 alongside the additions (Tom, option 'both'). CVE-2026-48736 (PRIVATE_SUBNETS omits IPv6 transition forms) directly weakens NoPrivateNetworkHttpClient; CVE-2026-108082 is a HeaderUtils::split ReDoS. This deviates from must_have truth #2, with Tom's approval"
  - "symfony/http-client constraint is ^6.4.50, not ^6.4. 6.4.50 is the first release with GHSA-c7hm-wqwp-f9v8 (pin the IP of cached hosts in NoPrivateNetworkHttpClient)"
  - "The scoped update dropped 5 orphan packages, so the lock was rebuilt with the Phase 18 graft. deepseek-php-client, ai_provider_deepseek, ai_provider_ollama, ai_provider_openai and polyfill-php85 stay in the lock"
  - "Defence in depth for 22-15: SafeFetcher passes an explicit $subnets list (PRIVATE_SUBNETS plus 5 IPv6 transition prefixes) rather than relying on the http-foundation version"

patterns-established:
  - "Pause only the project's own Mutagen session (fresh3), not --all. Other DDEV projects' sessions are paused or running on purpose"
  - "Run composer audit against the base lock in a throwaway dir (/tmp/basedir in the web container) to prove which advisories a lock change cleared"

requirements-completed: [KNOW-02]

coverage:
  - id: D1
    description: "symfony/http-client, symfony/http-client-contracts and fivefilters/readability.php are in composer.lock and installed; the lock diff removes no package"
    requirement: KNOW-02
    verification:
      - kind: other
        ref: "plan <verify> #1: git diff f1fe0f6^ f1fe0f6 -- composer.lock removed-name count 0 + both names present + NoPrivateNetworkHttpClient.php exists"
        status: pass
      - kind: other
        ref: "ddev composer validate --no-check-publish --no-check-all (valid, no 'lock file is not up to date')"
        status: pass
      - kind: other
        ref: "ddev exec php: class_exists NoPrivateNetworkHttpClient + fivefilters\\Readability\\Readability both true"
        status: pass
    human_judgment: false
  - id: D2
    description: "symfony/http-foundation at v6.4.50 clears CVE-2026-48736 and CVE-2026-108082 without breaking the site"
    requirement: KNOW-02
    verification:
      - kind: other
        ref: "composer audit --locked: base lock 93 advisories incl. both http-foundation CVEs; new lock 91, http-foundation absent"
        status: pass
      - kind: other
        ref: "ddev drush cr (success) + curl https://fresh3.ddev.site/user/login -> 200, / -> 200"
        status: pass
    human_judgment: false
  - id: D3
    description: "Package legitimacy approved by Tom before any install (Task 1, blocking-human)"
    verification: []
    human_judgment: true
    rationale: "Supply-chain legitimacy is a human sign-off by design (T-22-SC); recorded as Tom's approval string, not a test"

duration: 5min
completed: 2026-11-04
status: complete
---

# Phase 22 Plan 03: Composer Packages for the Web-Page Importer Summary

**Added symfony/http-client v6.4.50 (NoPrivateNetworkHttpClient) and fivefilters/readability.php v3.3.3 with a lock change that removes nothing. Tom also approved bumping symfony/http-foundation from v6.4.34 to v6.4.50, which closes the IPv6 PRIVATE_SUBNETS gap (CVE-2026-48736) that would otherwise have weakened the SSRF guard.**

## Performance

- **Duration:** about 5 min of continuation execution (Task 1 ran in an earlier agent)
- **Started:** 2026-11-04T19:18:57Z
- **Completed:** 2026-11-04T19:24:00Z
- **Tasks:** 2 of 2 (Task 1 was the checkpoint, approved by Tom)
- **Files modified:** 3 (composer.json, composer.lock, deferred-items.md)

## Accomplishments

- `composer.json` now requires `"symfony/http-client": "^6.4.50"` and `"fivefilters/readability.php": "^3.3"`.
- `composer.lock` lock-diff gate passed: **3 added, 0 removed, 1 approved version change.**

  | Package | Change | License |
  |---------|--------|---------|
  | fivefilters/readability.php | added v3.3.3 | Apache-2.0 |
  | symfony/http-client | added v6.4.50 | MIT |
  | symfony/http-client-contracts | added v3.8.1 | MIT |
  | symfony/http-foundation | v6.4.34 → v6.4.50 (approved) | MIT |

  Removed `"name"` lines in the lock diff: **0**. The lock already contained every other dependency: league/uri 7.8.0, masterminds/html5 2.10.0, psr/log 3.0.2, symfony/service-contracts v3.6.1, symfony/polyfill-php83 v1.33.0 and symfony/deprecation-contracts v3.6.0. The `content-hash` changed from `ab9743ff…` to `b2f6c5b0…`, and `Composer\Package\Locker::getContentHash(composer.json)` gives the same value.
- `composer audit --locked`: CVE-2026-48736 and CVE-2026-108082 no longer show up. The advisory count went from 93 to 91, and the new packages carry no advisories.
- `ddev composer install` exits 0 with no `--ignore-platform-req`. `ddev drush cr` succeeds. `/user/login` and `/` both return 200.
- `vendor/symfony/http-client/NoPrivateNetworkHttpClient.php` and `vendor/fivefilters/readability.php/src/Readability.php` exist, and both classes autoload.

## Task Commits

1. **Task 1: Package legitimacy gate** — no commit (checkpoint). Tom approved `symfony/http-client:^6.4.50 fivefilters/readability.php:^3.3 http-foundation:both`.
2. **Task 2: Scoped composer require + lock diff gate** — `f1fe0f6` (chore)

**Plan metadata:** the docs commit that follows this SUMMARY.

## Files Created/Modified

- `composer.json`: two new require entries (plus the trailing newline composer writes)
- `composer.lock`: 3 new package entries, the http-foundation entry replaced, and a new content-hash
- `.planning/workstreams/v4/phases/22-document-importer-cited-group-answers/deferred-items.md`: pre-existing audit advisories and dead composer patches (not fixed)

## Hand-off to 22-15 (REQUIRED, Tom's choice "both" = defence in depth)

Do not rely only on the http-foundation version for SafeFetcher's private-network blocking. 22-15 must:

1. Build `NoPrivateNetworkHttpClient` with an **explicit `$subnets` argument**:
   ```php
   $subnets = array_merge(IpUtils::PRIVATE_SUBNETS, [
     '::/96',          // IPv4-compatible IPv6
     '2002::/16',      // 6to4
     '2001::/32',      // Teredo
     '64:ff9b::/96',   // NAT64 well-known
     '64:ff9b:1::/48', // NAT64 local-use
   ]);
   new NoPrivateNetworkHttpClient($inner, $subnets);
   ```
   v6.4.50's own `PRIVATE_SUBNETS` already lists all five (checked in `vendor/symfony/http-foundation/IpUtils.php` lines 46-52). The explicit list keeps the guard in place if the lock ever drops below 6.4.41.
2. Give the SSRF test matrix **at least one address from each of the five prefixes**, each expected to be blocked. For example: `::7f00:1`, `2002:7f00:1::`, `2001:0:4136:e378:8000:63bf:3fff:fdd2`, `64:ff9b::7f00:1` and `64:ff9b:1::a00:1`. These sit alongside the existing IPv4/loopback/link-local rows.

## Decisions Made

- **http-foundation bump (option "both"):** see the deviation below.
- **`^6.4.50` floor for http-client:** 6.4.50 is the first tag with GHSA-c7hm-wqwp-f9v8, which pins the IP of cached hosts in NoPrivateNetworkHttpClient (DNS-rebinding hardening). That fix is the reason 22-15 uses this client.
- **readability.php `^3.3`:** v4 requires PHP 8.4, and both images run PHP 8.3.

## Deviations from Plan

### Approved deviation (Tom, Task 1 response)

**1. [Approved - Security] symfony/http-foundation v6.4.34 → v6.4.50, against must_have truth #2 ("no existing production package changes version")**
- **Found during:** Task 1 (legitimacy research)
- **Issue:** NoPrivateNetworkHttpClient's default block list is `IpUtils::PRIVATE_SUBNETS` from http-foundation. At v6.4.34, http-foundation is affected by CVE-2026-48736 (GHSA-38cx-cq6f-5755): the list omits `::/96`, `2002::/16`, `2001::/32`, `64:ff9b::/96` and `64:ff9b:1::/48`, so a fetch can reach a private host through an IPv6 transition address. Fixed in 6.4.41. v6.4.34 is also affected by CVE-2026-108082, a HeaderUtils::split ReDoS fixed in 6.4.46.
- **Fix:** Tom chose option "both". http-foundation was added to the scoped update and resolved to v6.4.50. 22-15 also gets the explicit-subnets hand-off above.
- **Files modified:** composer.lock
- **Verification:** `composer audit --locked` no longer lists either CVE. drush cr succeeds and the site returns 200.
- **Committed in:** f1fe0f6

### Auto-fixed Issues

**2. [Rule 1 - Bug] The scoped update removed 5 packages, so the lock was rebuilt with the Phase 18 graft**
- **Found during:** Task 2 (lock-diff gate)
- **Issue:** `composer update symfony/http-client symfony/http-client-contracts fivefilters/readability.php symfony/http-foundation --no-install` reported "5 removals": deepseek-php/deepseek-php-client, drupal/ai_provider_deepseek, drupal/ai_provider_ollama, drupal/ai_provider_openai and symfony/polyfill-php85. Nothing in the solved graph requires them any more, but HEAD's lock keeps them. That would fail the gate.
- **Fix:** Started from HEAD's lock. Swapped in the scoped lock's http-foundation entry, added the 3 new entries, kept the alphabetical order, the 2-space indent and HEAD's `plugin-api-version`, and used the scoped run's content-hash (Locker gives the same value). The gate now shows 3 added, 0 removed, 1 changed.
- **Files modified:** composer.lock
- **Verification:** The plan's `<verify>` passes. `composer validate` is valid. `composer install` reported "Verifying lock file contents can be installed on current platform" and exited 0. Every `require` of the 4 changed or added packages is met by a locked package or the platform.
- **Committed in:** f1fe0f6

**3. [Rule 3 - Blocking, scope adjustment] Paused only the fresh3 Mutagen session, not `--all`**
- **Found during:** Task 2 step 1
- **Issue:** `~/.ddev/bin/mutagen sync list` with the default data dir shows no sessions. DDEV's sessions live in `~/.ddev_mutagen_data_directory`. That data dir holds 17 sessions for other projects, some paused on purpose. `pause --all` followed by `resume --all` would have restarted them, which is the opposite of what Tom wants on this 8 GB machine.
- **Fix:** Ran `MUTAGEN_DATA_DIRECTORY=~/.ddev_mutagen_data_directory mutagen sync flush|pause|resume fresh3`. Afterwards the session shows "Watching for changes" with 0 conflicts, and the host copies of composer.json and composer.lock are byte-identical to the container's.
- **Files modified:** none
- **Committed in:** n/a

---

**Total deviations:** 1 approved (security) + 2 auto-fixed (1 bug, 1 blocking/scope)
**Impact on plan:** The lock change is still additive apart from the one approved security bump. No scope creep.

## Issues Encountered

- **composer-patches reinstalls drupal/redirect and drupal/search_api on every install,** and each time two patches fail with "Could not apply patch". This is pre-existing: the module trees came out byte-identical to the pre-change host copies, apart from the search_api `.git/` internals. Logged in deferred-items.md #2.
- **`composer audit` exits 1 whenever advisories exist,** and `ddev composer` / `ddev exec` treat that as a failure. To capture the JSON, ran it with `docker exec ddev-fresh3-web composer audit ...`.
- **Concurrent commits on main:** another session committed 4 commits between this plan's base (`f03e31d`) and `f1fe0f6`: `e693e6c` and `76aaffd` (Phase 19), `5d347eb` (roadmap: Phase 22.1) and `fbba646` (Phase 20). So the ledger instrument `git rev-list --count f03e31d..f1fe0f6` is 5, and `actuals.commits` records that. Only 1 of the 5 is this plan's own task commit: `git rev-list f03e31d..HEAD --grep='(22-03)'`, excluding the docs commits. Use 1 for estimate calibration.

## Known Stubs

None.

## Threat Flags

None. The new surface (third-party code in vendor/) is T-22-SC/T-22-06, which this plan already mitigates through Tom's gate, the pinned constraints and the lock-diff gate.

## User Setup Required

None.

## Next Phase Readiness

- 22-15 (SafeFetcher) can use `Symfony\Component\HttpClient\NoPrivateNetworkHttpClient`, and must follow the explicit-subnets hand-off above.
- 22-18 can use `fivefilters\Readability\Readability` (with `Configuration`) for non-MediaWiki pages.
- The production image picks up the packages at its next build from the committed lock, with no flag changes.

---
*Phase: 22-document-importer-cited-group-answers*
*Completed: 2026-11-04*

## Self-Check: PASSED

- FOUND: composer.json (contains `fivefilters/readability.php": "^3.3"`)
- FOUND: composer.lock (contains `"name": "symfony/http-client"` and `"name": "fivefilters/readability.php"`)
- FOUND: .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/deferred-items.md
- FOUND: vendor/symfony/http-client/NoPrivateNetworkHttpClient.php, vendor/fivefilters/readability.php/src/Readability.php
- FOUND: commit f1fe0f6 is an ancestor of HEAD
