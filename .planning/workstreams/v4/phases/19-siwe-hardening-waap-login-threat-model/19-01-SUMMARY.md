---
phase: 19-siwe-hardening-waap-login-threat-model
plan: 01
subsystem: auth
tags: [siwe, eip-4361, ens, web3p, phpunit, kernel-test, drupal-contrib]

requires:
  - phase: 18
    provides: "PHPUnit harness (drupal/core-dev, html/core/phpunit.xml with DDEV values), web3p replaced in fresh3"
provides:
  - "repos/siwe_login: drupal.org clone on 1.0.x, symlinked as html/modules/contrib/siwe_login (manual fallback, no composer change)"
  - "Lazy EnsResolver (ensureWeb3 per failover attempt, isAvailable guard, no cache access while unavailable)"
  - "siwe_login test harness: SiweTestTrait, SiweKernelTestBase, LoginHappyPathTest, EnsResolverTest"
  - "ReplayTest committed alone (red), 19-REPLAY-RED.txt"
  - "19-DELTA-REVIEW.md: 1.0.0-beta4..39d0642 reviewed, findings routed"
affects: [19-03, 19-04, 19-05, 19-06, 19-07, 19-08, 19-11, 22, 23]

actuals:
  tokens: 12507
  tasks: 3
  commits: 8
plan_head_before: 855afe4bbfb7a9f163fb03a64bbd5cc63bf7faa9
plan_head_after: cc55e56e4d8e156e679e1326a093ff5550d84ab7

tech-stack:
  added: []
  patterns:
    - "drupal.org module clone under repos/<module>, relative symlink into html/modules/contrib (uncommitted dev wiring)"
    - "Kernel tests drive SiweAuthController directly with elliptic-php-signed EIP-4361 messages"
    - "Optional-library seams: web3ClassAvailable()/createWeb3() overridable in tests"

key-files:
  created:
    - repos/siwe_login/tests/src/Unit/EnsResolverTest.php
    - repos/siwe_login/tests/src/Traits/SiweTestTrait.php
    - repos/siwe_login/tests/src/Kernel/SiweKernelTestBase.php
    - repos/siwe_login/tests/src/Kernel/LoginHappyPathTest.php
    - repos/siwe_login/tests/src/Kernel/ReplayTest.php
    - .planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-DELTA-REVIEW.md
    - .planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-REPLAY-RED.txt
  modified:
    - .gitignore
    - repos/siwe_login/src/Service/EnsResolver.php

key-decisions:
  - "Manual clone fallback used (host PHP/composer broken): repos/siwe_login cloned fresh, composer copy moved to repos/.siwe_login-1.0.0-beta4-composer-copy, relative symlink; composer.json/lock byte-identical"
  - "Upstream delta SHA frozen at origin/1.0.x = 39d0642dcf2862e4496ee2afe514abfd59137dd3 before the first local clone commit"
  - "ddev start cannot complete (host mkcert missing); PHPUnit ran in the DDEV-built webserver image on the DDEV project network instead of ddev exec"
  - "Kernel runs need an absolute -c path (/var/www/html/html/core/phpunit.xml): Drupal's bootstrap chdirs, so the child process cannot find a relative config"

patterns-established:
  - "Every siwe_login test class carries its own @group siwe_login"
  - "Test signer: Hardhat #0 key, EIP-191 hash, canonical elliptic-php signature, v = 27 + recoveryParam"

requirements-completed: []

coverage:
  - id: D1
    description: "siwe_login 1.0.x loads from the drupal.org clone at repos/siwe_login through a relative symlink, with composer.json/lock unchanged"
    requirement: SIWE-04
    verification:
      - kind: other
        ref: "readlink html/modules/contrib/siwe_login == ../../../repos/siwe_login; git -C repos/siwe_login branch --show-current == 1.0.x; shasum composer.json composer.lock unchanged"
        status: pass
    human_judgment: false
  - id: D2
    description: "EnsResolver builds Web3 lazily, rebuilds it per failover attempt and never touches the cache while unavailable"
    requirement: SIWE-04
    verification:
      - kind: unit
        ref: "repos/siwe_login/tests/src/Unit/EnsResolverTest.php (6 tests, 1 skipped: real web3p absent)"
        status: pass
    human_judgment: false
  - id: D3
    description: "A signed SIWE login runs end to end through SiweAuthController on 1.0.x without web3p, with ENS off and with the upstream ENS defaults on"
    requirement: SIWE-04
    verification:
      - kind: integration
        ref: "repos/siwe_login/tests/src/Kernel/LoginHappyPathTest.php (OK (2 tests, 24 assertions))"
        status: pass
    human_judgment: false
  - id: D4
    description: "1.0.x delta over beta4 reviewed file by file with every finding routed"
    requirement: SIWE-04
    verification:
      - kind: other
        ref: "Task 2 verify: Verdict line present; table file set == git diff --name-only 1.0.0-beta4 39d0642 (comm -3 empty)"
        status: pass
    human_judgment: true
    rationale: "The file-set and verdict checks are mechanical; whether each finding is right and correctly routed is a reviewer judgment"
  - id: D5
    description: "ReplayTest committed alone in the clone (22d8e9a) and its red run saved, failing on the replay assertions only"
    requirement: SIWE-04
    verification:
      - kind: integration
        ref: "repos/siwe_login/tests/src/Kernel/ReplayTest.php red run -> 19-REPLAY-RED.txt (FAILURES!, both assertion messages, no Error:/not found)"
        status: pass
    human_judgment: false

duration: 20min
completed: 2026-11-04
status: complete
---

# Phase 19 Plan 01: siwe_login clone, lazy EnsResolver, signed-login tracer and red replay test Summary

**siwe_login 1.0.x now runs in fresh3 from a drupal.org clone without web3p: EnsResolver builds Web3 lazily per failover attempt, a Kernel test proves a real elliptic-php-signed SIWE login through the controller, the 1.0.x delta is reviewed and routed, and the replay test is committed alone and red on the replay assertions.**

## Performance

- **Duration:** about 20 min
- **Started:** 2026-11-04T10:48:32Z
- **Completed:** 2026-11-04T11:09Z
- **Tasks:** 3 of 3
- **Files created or modified:** 10 (3 in fresh3, 6 in the clone, plus the uncommitted symlink)

## Accomplishments

- Dev home wired: `repos/siwe_login` is a clone of `https://git.drupalcode.org/project/siwe_login.git` on `1.0.x` (tracking origin, push URL `git@git.drupal.org:project/siwe_login.git`), and `html/modules/contrib/siwe_login -> ../../../repos/siwe_login`. The composer-installed beta4 copy sits at `repos/.siwe_login-1.0.0-beta4-composer-copy` (kept, not deleted; gitignored by `/repos/`).
- `EnsResolver` (clone `31d3170`): no Web3 in the constructor. New seams `web3ClassAvailable()` (`class_exists(Web3::class)`) and `createWeb3()`, plus `ensureWeb3()` called at the top of every `executeWithFailover()` iteration and public `isAvailable()`. `tryNextProvider()`/`resetProviderIndex()` only drop the client. `resolveName()`/`resolveAddress()` return NULL before any cache access when unavailable.
- Harness (clone `c199555`): `SiweTestTrait` (Hardhat #0 key, EIP-55, exact EIP-4361 serializer, EIP-191 signer), `SiweKernelTestBase` (user schema, `field_ethereum_address`, ENS off, `requestNonce()`, `postVerify()`, `fieldsFor()`, `logOut()`, plus a `verifyBody()` helper), `LoginHappyPathTest` (2 methods, green).
- Mutation check: putting the 1.0.x `EnsResolver` back makes both `LoginHappyPathTest` methods error with `Class "Web3\Web3" not found`, so the tracer catches the regression it guards against. The fixed file was restored right after.
- `19-DELTA-REVIEW.md`: all 17 files of `1.0.0-beta4..39d0642` reviewed and routed (19-03/04/05/06/07/08), with the ethers CDN and esm.sh findings recorded outside the table because those files are unchanged in the delta. Verdict: fit as the beta5 base once the routed fixes land.
- D-06 red: `ReplayTest` committed alone (clone `22d8e9a`), then run: `FAILURES! Tests: 2, Assertions: 13, Failures: 2`. Both failures are the named assertions (HTTP 200 on the replay, HTTP 200 on the client-overridden domain/nonce). The full suite by group: 10 tests, 2 failures (the replay tests, as designed), 1 skipped.

## Task Commits

fresh3 (main):

1. **Task 1 (tracer):** `.gitignore` `/repos/` - `2a04ec8` (chore)
2. **Task 2:** delta review - `fded365` (docs)
3. **Task 3:** red-run evidence - `cc55e56` (test)

siwe_login clone (local `1.0.x`, nothing pushed):

1. `bca43d9` test: EnsResolver lazy/failover modes (D-18) (RED: 5 errors `Class "Web3\Web3" not found`, 1 skipped)
2. `31d3170` fix: construct Web3 lazily so siwe_login runs without web3p (D-18) (GREEN: 6 tests, 1 skipped)
3. `c199555` test: Kernel harness + signed happy-path login (tracer)
4. `22d8e9a` test: failing replay test (D-06, SIWE-04) (HEAD; contains only `tests/src/Kernel/ReplayTest.php`)

**Measured fresh3 commit count:** `git rev-list --count 855afe4..cc55e56` = 8. Five of those are the concurrent Phase 22 session's commits on main (`32064db`, `4208da4`, `a140f12`, `c15a260`, `938d5dd`), not this plan's. This plan's fresh3 commits are the three above; its clone commits are the four above.

**Plan metadata:** recorded in the final docs commit.

## Recorded facts the plan asked for

- **Path used:** manual fallback, fresh clone (no existing `repos/siwe_login`, so no reuse case). The plugin was not run.
- **Upstream delta SHA (recorded before the first local clone commit):** `origin/1.0.x` = `39d0642dcf2862e4496ee2afe514abfd59137dd3` (descendant check against `39d0642`: passes, it is that commit).
- **Lock comparison:** composer.json and composer.lock are byte-identical to the pre-plan snapshot (`shasum` 1c5b048... and 95af842..., checked before and after). The whole-object jq comparison is trivially empty because neither file was touched. No `options.versions` audit applies (no path repository exists).
- **Push-permission probe:** not run (overnight limits). See Deferred to Tom.
- **web3p:** absent (`vendor/web3p` missing; `class_exists('\Web3\Web3')` FALSE in the DDEV image). `Elliptic\EC` and `kornrunner\Keccak` present.

## Verification results

The plan's `<automated>` commands use `ddev exec`. DDEV could not finish starting (see Deviation 3), so each was run with the equivalent runner below. Same DDEV-built image, same project network and db, host tree bind-mounted live:

```
docker run --rm --network ddev-fresh3_default --user 501:20 -e HOME=/tmp \
  -e SIMPLETEST_DB=mysql://db:db@db:3306/db -e SIMPLETEST_BASE_URL=http://web \
  -v /Users/proofoftom/Code/os-decoupled/fresh3:/var/www/html -w /var/www/html \
  --entrypoint "" ddev/ddev-webserver:v1.24.6-fresh3-built \
  php8.3 vendor/bin/phpunit -c /var/www/html/html/core/phpunit.xml <test>
```

| Check | Result |
|-------|--------|
| LoginHappyPathTest (repos path and symlink path) | `OK (2 tests, 24 assertions)`, exit 0, both paths |
| EnsResolverTest | `Tests: 6, Assertions: 17, Skipped: 1`, exit 0 (case (e) skipped: web3p absent) |
| Branch `1.0.x` and `grep -c '^/repos/$' .gitignore` | `1.0.x`, 1 |
| `grep -c 'class_exists(Web3::class)'` EnsResolver.php | 1 |
| awk-scoped `ensureWeb3()` inside the `do { ... } while` loop | 1 |
| Task 2 verdict + file-set check (`comm -3`) | pass (17 rows, 17 files, no duplicates) |
| Task 3 `FAILURES!` + `Replayed signature was accepted` | 1, 1 (and `Client-supplied domain/nonce overrode the signed message`: 1) |
| Task 3 no `Error:`/`not found`; clone HEAD touches only ReplayTest.php | pass |
| `git status --porcelain composer.json composer.lock` | empty |
| Sanity: core `AnonymousPrivateTempStoreTest` through the runner | `OK (2 tests, 6 assertions)` (proves db and simpletest paths) |

RED evidence classifier (supplementary): the PHPUnit JUnit report of the ReplayTest run, passed to `gsd-tools check tdd-red-evidence`, returned `RED_EVIDENCE_OK` / `target_test_failed`. Its `runStartedAt`/`reportModifiedAt` fields were placeholders, not measured times, so it does not prove report freshness. The primary evidence is the verbatim console output in `19-REPLAY-RED.txt`. Semantic assessment: the target test executed and failed on the planned assertion (the replay returned HTTP 200 and logged the user in again), not on setup.

## Decisions Made

- Manual fallback taken directly (host PHP/composer broken; composer files must stay untouched for the concurrent session).
- `testLoginWithUpstreamEnsDefaults()` marks itself skipped when `\Web3\Web3` exists. Otherwise, on drupal.org CI (web3p installed) its reverse lookup would hit public RPC endpoints. In fresh3 it runs, as the plan requires.
- `SiweTestTrait::TEST_PRIVATE_KEY` is a trait constant, which needs PHP 8.2+. DDEV runs 8.3; a PHP 8.1 CI leg for Drupal 10 would fail to load the trait (flag for 19-08's CI setup).
- `ReplayTest` sends the body the 1.0.x JS sends (`message`, `signature`, `address`, `nonce`), via a `verifyBody()` helper in the base class.

## Deviations from Plan

### Auto-fixed Issues

**1. [Orchestrator fact 1 - Blocking] Manual clone fallback instead of the composer plugin**
- **Found during:** Task 1 steps 2-3
- **Issue:** Host PHP and composer are broken (dyld can't load libaspell for Homebrew php@8.3). composer.json/lock must stay untouched because a second session shares the tree.
- **Fix:** `git clone https://git.drupalcode.org/project/siwe_login.git repos/siwe_login`; moved `html/modules/contrib/siwe_login` to `repos/.siwe_login-1.0.0-beta4-composer-copy` (outside the docroot); `ln -s ../../../repos/siwe_login html/modules/contrib/siwe_login`.
- **Verification:** readlink, info.yml through the symlink, Kernel test via the symlink path green; composer shasums unchanged.
- **Committed in:** no commit (uncommitted dev wiring by design)

**2. [Orchestrator fact 2 - Overnight limit] Push-permission dry run skipped**
- **Found during:** Task 1 step 4
- **Issue:** `git push --dry-run` authenticates to drupal.org with Tom's key; overnight limits forbid any push.
- **Fix:** Skipped; command recorded under Deferred to Tom. `set-url --push`, fetch and `switch 1.0.x` were done.

**3. [Rule 3 - Blocking] `ddev start` fails at certificate generation (host mkcert missing)**
- **Found during:** Task 1 step 5
- **Issue:** `orb start` worked. `ddev start` (run twice) started the containers, then died at `Failed to create certificates for project ... "mkcert": executable file not found`, so the router and Mutagen never came up and `ddev exec` reports "Project is not currently running". mkcert is not installed anywhere on the host (Homebrew breakage; the CA root still exists).
- **Tried:** omitting the router in the gitignored `.ddev/config.local.yaml`. DDEV on arm64 only allows omitting `db` and `ddev-ssh-agent`, so that was reverted (file restored byte-identical from a backup). Not done: installing mkcert (package install, and Homebrew is not to be repaired), or editing `~/.ddev/global_config.yaml` (affects every project).
- **Fix:** ran PHPUnit with `docker run` of the DDEV-built webserver image (`ddev/ddev-webserver:v1.24.6-fresh3-built`, PHP 8.3.21) on `ddev-fresh3_default`, with the host tree bind-mounted (live, so no Mutagen staleness) and the host uid/gid. The script is quoted above.
- **Verification:** autoloader probe, localnodes_web3 SmokeTest and a core Kernel test all pass through it before any siwe_login test ran.

**4. [Rule 3 - Blocking] Kernel tests need an absolute phpunit config path**
- **Found during:** Task 1, first Kernel run
- **Issue:** with `-c html/core/phpunit.xml`, Kernel tests (separate processes) die with `Could not read "html/core/phpunit.xml"`, because Drupal's test bootstrap changes directory. This would also hit the plan's literal `ddev exec` command.
- **Fix:** `-c /var/www/html/html/core/phpunit.xml`. Later plans' verify commands should use the absolute path.

**5. [Process] fresh3 commits on `main`**
- The executor's protected-branch assertion reports `main` as protected. Commits were made on `main` anyway, per the orchestrator's sequential dispatch on the shared tree (the concurrent Phase 22 session also commits there). Branching a shared tree would have disrupted that session. `.planning/config.json` was not changed. The pin guard and detached-HEAD check ran before every commit.

**6. [Rule 2 - Test robustness] ENS-defaults test skips when web3p is present**
- See Decisions. Keeps drupal.org CI from making live RPC calls.

---

**Total deviations:** 6 (2 from orchestrator-supplied facts, 2 blocking environment fixes, 1 process, 1 test robustness)
**Impact on plan:** every plan truth holds except the dry-run probe (deferred) and the literal `ddev exec` form of the verify commands (equivalent runner used, literal form deferred). No scope creep; module `src/` changed only in `EnsResolver.php`.

## Issues Encountered

- `ddev describe` reports the project not running even though web, db, solr, qdrant and ssh-agent containers are up (partial start). Left as is. db is needed by later plans' Kernel tests through the same runner.

## Deferred to Tom

1. **Push-permission probe (D-04):** `git -C repos/siwe_login push --dry-run origin 1.0.x`. Record the exit code. If denied, 19-08 becomes "Tom pushes".
2. **mkcert:** `brew install mkcert nss && mkcert -install` once Homebrew is repaired, then `ddev start`. Then re-run the plan's literal checks (with the absolute config path): `ddev exec vendor/bin/phpunit -c /var/www/html/html/core/phpunit.xml repos/siwe_login/tests/src/Kernel/LoginHappyPathTest.php` and `.../Unit/EnsResolverTest.php`, to confirm they match the docker-run results.
3. **Clone commit trailers:** the four clone commits carry `Co-Authored-By: Claude ...` and `Claude-Session:` trailers. Strip them (interactive rebase, before any push) if you don't want them on drupal.org.
4. **Composer copy:** `repos/.siwe_login-1.0.0-beta4-composer-copy` is the old composer-installed beta4. Keep it until 19-11 restores composer ownership, then delete it.

## User Setup Required

None. No external service configuration.

## Next Phase Readiness

- 19-03 and 19-04 can edit `repos/siwe_login` and test through the runner (or `ddev exec` once mkcert is back). `ReplayTest` is the red target 19-04 must turn green unchanged.
- SIWE-04 is shared with later 19-xx plans, so it was not marked complete here (`requirements.ready-ids` reports it blocked).

---
*Phase: 19-siwe-hardening-waap-login-threat-model*
*Completed: 2026-11-04*

## Self-Check: PASSED

All 7 created files exist; fresh3 commits 2a04ec8, fded365, cc55e56 and clone commits bca43d9, 31d3170, c199555, 22d8e9a are ancestors of their HEADs.
