---
phase: 21-real-safe-reads-balances
plan: 01
subsystem: testing
tags: [drupal, phpunit, kernel-test, guzzle-mockhandler, safe, csrf, contract-test]

requires:
  - phase: 19-siwe-hardening-waap-login-threat-model
    provides: siwe_login checkout that safe_smart_accounts depends on (loaded read-only by the Kernel tests)
provides:
  - "Local branch 21-real-reads in repos/safe_smart_accounts (from 9cb8e81) and repos/group_treasury (from 57f1b62), not pushed"
  - "SafeKernelTestBase: empty-by-default MockHandler http_client with history, entity schema, field_ethereum_address, helpers queueRpc/queueRaw/rpcMethods/createAccountUser/createSafeAccount/createSafeConfiguration/jsonRequest"
  - "HappyPathEndpointsTest: 17-case contract pin of the six /safe-accounts/* JSON endpoints the kept JS flow calls (D-01a automated half)"
affects: [21-33, 21-04, 21-05, 21-06, every later safe_smart_accounts plan that changes these endpoints]

actuals:
  tokens: 8300        # chars/4 over the two test files (31455 chars) + deferred-items.md
  tasks: 2
  commits: 2          # measured in repos/safe_smart_accounts: git rev-list --count 9cb8e81..HEAD
plan_head_before: 9cb8e8128668c6ace74afc6790ba39c997e25775   # repos/safe_smart_accounts (the code repo); fresh3 gets only the docs commit
plan_head_after: d27aec907e34e9ad0468d15dae82777cfcb0cfe3    # repos/safe_smart_accounts 21-real-reads

tech-stack:
  added: []
  patterns:
    - "Kernel harness swaps http_client for Guzzle on an empty MockHandler plus Middleware::history; assertPostConditions() asserts rpcMethods() === [] after every case"
    - "Controllers built with ::create($this->container) and called directly with JSON Requests; assertSame on status code and array_keys(json body)"
    - "Route contract read from the module's routing.yml with Symfony Yaml::parseFile"

key-files:
  created:
    - repos/safe_smart_accounts/tests/src/Kernel/SafeKernelTestBase.php
    - repos/safe_smart_accounts/tests/src/Kernel/HappyPathEndpointsTest.php
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/deferred-items.md
  modified: []

key-decisions:
  - "SC5 recorded: Safe packages re-checked in 21-RESEARCH (protocol-kit 8.0.11 on npm, flagged SUS as too new); the bundled ^5.0.4 client keeps working; no bump and no install in Phase 21"
  - "SafeConfiguration has no config schema on 1.0.x, so the base class excludes exactly safe_smart_accounts.safe_configuration.safe_1..safe_50 from strict schema checking instead of turning strict checking off; module settings stay strictly checked"
  - "uid 1 is burned in setUp so permission-based access is really exercised (uid 1 passes every hasPermission)"
  - "Each updateDeployment case is its own test method, because checkRateLimit returns 429 on the third call per user+Safe within 60 s"
  - "safeDeploymentAccess is called with an explicit operation: with NULL it reads the route name, which is NULL in a Kernel test and would hit strpos(null) under strict_types"

patterns-established:
  - "Later safe_smart_accounts Kernel tests extend SafeKernelTestBase and queue every JSON-RPC response; an unqueued request throws OutOfBoundsException (fails closed, D-09)"
  - "Changing a kept endpoint means editing HappyPathEndpointsTest on purpose"

requirements-completed: [CHAIN-02]

coverage:
  - id: D1
    description: "Branches 21-real-reads exist in both nested clones from 1.0.x; nothing pushed, origin/1.0.x still 9cb8e81"
    requirement: CHAIN-02
    verification:
      - kind: other
        ref: "test $(git -C repos/safe_smart_accounts branch --show-current) = 21-real-reads && test $(git -C repos/group_treasury branch --show-current) = 21-real-reads && git -C repos/safe_smart_accounts rev-parse origin/1.0.x"
        status: pass
    human_judgment: false
  - id: D2
    description: "Kernel harness with an empty-by-default MockHandler on http_client: unqueued requests throw, sent requests are recorded"
    requirement: CHAIN-02
    verification:
      - kind: integration
        ref: "repos/safe_smart_accounts/tests/src/Kernel/HappyPathEndpointsTest.php#testHarnessFailsClosedAndRecords"
        status: pass
    human_judgment: false
  - id: D3
    description: "Status codes and exact JSON key lists of getConfiguration, updateDeployment, getTransactionData, signTransaction, executeTransaction and getTransactionStatus pinned on unchanged 1.0.x code, with zero JSON-RPC requests per case"
    requirement: CHAIN-02
    verification:
      - kind: integration
        ref: "bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests (OK, 17 tests, 356 assertions)"
        status: pass
    human_judgment: false
  - id: D4
    description: "Route contract: POST + _csrf_request_header_token on update-deployment/sign/execute; _custom_access and _format json on all six API routes; access callbacks refuse a user without Safe permissions"
    requirement: CHAIN-02
    verification:
      - kind: integration
        ref: "repos/safe_smart_accounts/tests/src/Kernel/HappyPathEndpointsTest.php#testApiRouteRequirements"
        status: pass
      - kind: integration
        ref: "repos/safe_smart_accounts/tests/src/Kernel/HappyPathEndpointsTest.php#testAccessCallbacks"
        status: pass
      - kind: other
        ref: "mutation check: dropping _csrf_request_header_token from api_transaction_sign makes testApiRouteRequirements fail (Failed asserting that null is identical to 'TRUE'); routing.yml restored"
        status: pass
    human_judgment: false

duration: 15min
completed: 2026-11-05
status: complete
---

# Phase 21 Plan 01: Happy-path endpoint contract pin Summary

**A 17-case Kernel test now pins the six /safe-accounts/* JSON endpoints that the browser's Safe protocol-kit flow calls (status codes, exact key lists, POST + CSRF + custom access), on unchanged 1.0.x code. It runs on a fail-closed Guzzle MockHandler harness that every later Phase 21 test reuses.**

## Performance

- **Duration:** 15 min
- **Started:** 2026-11-05T13:02:01Z
- **Completed:** 2026-11-05T13:17:06Z
- **Tasks:** 2 of 2
- **Files created:** 3 (2 test files in repos/safe_smart_accounts, deferred-items.md in fresh3)

## Accomplishments

- Created branch `21-real-reads` in `repos/safe_smart_accounts` (from 9cb8e81) and `repos/group_treasury` (from 57f1b62). Local only, no push, no tag (D-10).
- `SafeKernelTestBase`: real entities and services, and `http_client` replaced (before any consumer is built) by Guzzle on an empty `MockHandler` with `Middleware::history`. It has helpers `queueRpc`, `queueRaw`, `rpcMethods`, `createAccountUser`, `createSafeAccount`, `createSafeConfiguration` (production id `safe_<id>`) and `jsonRequest`.
- `HappyPathEndpointsTest` pins the following, and `assertPostConditions()` asserts `rpcMethods() === []` after every case:
  - getConfiguration: both key lists (with and without a SafeConfiguration).
  - updateDeployment: missing field (400 `[error]`), 39-hex address and 63-hex hash (400 `[success, error]`), valid deployment (200, status `active`), and the repeat (400 "Safe account is already deployed").
  - getTransactionData: the 14-key list.
  - signTransaction: missing fields, bad signer and bad signature (400), valid (200, 8 keys), plus the stored signature entry shape `[signer, signature, signed_at]` that the execute JS reads.
  - executeTransaction: below threshold (400 "(1 of 2)"), bad hash (400), valid (200, status `executed`).
  - getTransactionStatus: the 9-key list.
  - Routes: POST and `_csrf_request_header_token: 'TRUE'` on the 3 write routes, `_custom_access` (exact callback) and `_format: json` on all 6.
  - Access: a user without Safe permissions is refused, the owner is allowed, a configured co-signer reaches the transaction API, and a transaction from another Safe is refused.
- SC5: the Safe package versions were re-checked in 21-RESEARCH. There is no bump and nothing was installed.

## Task Commits

All in `repos/safe_smart_accounts`, branch `21-real-reads`:

1. **Task 1: Branches, Kernel base, getConfiguration tracer** - `afce069` (test)
2. **Task 2: Remaining kept endpoints, route requirements, access** - `d27aec9` (test)

**Plan metadata:** the fresh3 docs commit for this SUMMARY and deferred-items.md.

## Files Created/Modified

- `repos/safe_smart_accounts/tests/src/Kernel/SafeKernelTestBase.php`: the abstract Kernel base (harness and helpers).
- `repos/safe_smart_accounts/tests/src/Kernel/HappyPathEndpointsTest.php`: the endpoint, route and access contract pin (17 tests).
- `.planning/workstreams/v4/phases/21-real-safe-reads-balances/deferred-items.md`: the missing SafeConfiguration config schema (see below).

## Decisions Made

See key-decisions in the frontmatter. The main one: the missing SafeConfiguration schema is handled with a narrow exclusion list rather than by turning off `$strictConfigSchema`.

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 3 - Blocking] SafeConfiguration config entity has no config schema**
- **Found during:** Task 1 (base design, before the first run)
- **Issue:** On 1.0.x, `config/schema/safe_smart_accounts.schema.yml` defines only `safe_smart_accounts.settings`. KernelTestBase's strict schema check rejects every SafeConfiguration save. The plan forbids changing `config/`.
- **Fix:** `SafeKernelTestBase::getConfigSchemaExclusions()` adds exactly `safe_smart_accounts.safe_configuration.safe_1` to `.safe_50`, and the helper asserts the Safe id stays within that range. The real fix was logged to deferred-items.md; 21-05 is the natural owner because it edits that schema file.
- **Files modified:** SafeKernelTestBase.php
- **Commit:** afce069

**2. [Rule 2 - Missing critical] Additions to the base that the plan didn't list**
- Created `field_ethereum_address`, since Kernel tests don't run `siwe_login_install()` and both entities' `postSave()` query that field. Added `installSchema('user', ['users_data'])`. Burned uid 1 so permission checks are real.
- **Commit:** afce069

**3. [Scope addition] Extra pins beyond the plan's list**
- A harness self-test (`testHarnessFailsClosedAndRecords`) proves the no-RPC post-condition can fire.
- Also added: the signature-format 400, the signature entry shape, the co-signer and cross-Safe access cases, and "the read routes have no `_method`".
- Each one pins existing behaviour; none changes runtime code.
- **Commit:** d27aec9

**Total deviations:** 2 auto-fixed (1 Rule 3, 1 Rule 2) plus 1 scope addition. **Impact:** test-only. Runtime files (`src js config routing services`) are byte-identical to origin/1.0.x.

## Issues Encountered

- `repos/siwe_login` is on branch `beta8` (004eeb9), not the `waap-connector` branch the plan named. It booted fine for the Kernel tests and was read only. During this run, uncommitted changes appeared there (`src/Service/EthereumUserManager.php` and three Kernel tests). Its status was empty when this plan started, so the Phase 19 pane is editing it. This plan did not touch it.
- The 17 tests passed on the first full run. The full directory run (plan verification) is green: 17 tests, 356 assertions.

## Orchestrator rules honoured

- STATE.md untouched, and no `state.*` verb was run (skipped the advance-plan, record-metric, add-decision and record-session steps, as the orchestrator rules require).
- No push, no tag. `origin/1.0.x` is still 9cb8e81 in safe_smart_accounts. group_treasury has the branch only, with no commit.
- Each PHPUnit run checked the slot count first (it was always 1, so under the cap of 2).

## User Setup Required

None.

## Next Phase Readiness

21-33 (next in the safe_smart_accounts order) can extend `SafeKernelTestBase` on `21-real-reads`. Any plan that changes one of these six endpoints must update HappyPathEndpointsTest on purpose. The D-01a human half is 21-02.

## Self-Check: PASSED

- FOUND: repos/safe_smart_accounts/tests/src/Kernel/SafeKernelTestBase.php
- FOUND: repos/safe_smart_accounts/tests/src/Kernel/HappyPathEndpointsTest.php
- FOUND: .planning/workstreams/v4/phases/21-real-safe-reads-balances/deferred-items.md
- FOUND: afce069 and d27aec9 are ancestors of repos/safe_smart_accounts HEAD (21-real-reads)
- Acceptance: MockHandler count 4 (>=1); `assertSame([` count >=2; `_csrf_request_header_token` count 1 (>=1); 17 `function test` (>=12); the branch log lists only tests/ paths; runtime diff against origin/1.0.x is empty
