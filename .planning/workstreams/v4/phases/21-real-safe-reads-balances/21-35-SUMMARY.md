---
phase: 21-real-safe-reads-balances
plan: 35
subsystem: safe_smart_accounts
status: complete
tags: [tm-39, d-22, json-errors, information-disclosure, chain-01, tdd, phpunit-kernel]

requires:
  - phase: 21-real-safe-reads-balances
    provides: "21-01: SafeKernelTestBase (createAccountUser, createSafeAccount, createSafeConfiguration, jsonRequest); 21-13: ReceiptStatusUpdater in updateDeployment/execute/status and the first fixed 500 bodies; 21-34: SignatureVerifier in sign with its 400/403/503 mappings; 21-37: NonceUnavailableException (form-only, see Notes)"
provides:
  - "Controller\\JsonErrorTrait::serverError(\\Throwable $e, string $operation): JsonResponse. It logs '@operation failed: @class: @message' at error level through the host's injected $this->logger (the safe_smart_accounts channel) and returns 500 {\"error\": \"Something went wrong on our side.\"}"
  - "All seven JSON routes (getConfiguration, updateDeployment, signer autocomplete, getTransactionData, signTransaction, executeTransaction, getTransactionStatus) wrap their whole bodies. HttpExceptionInterface is rethrown unchanged, and any other \\Throwable (\\Error included) goes to serverError()"
  - "SafeSignerAutocompleteController takes a second constructor argument, the safe_smart_accounts logger"
  - "Kernel JsonErrorBodyTest: 7 data sets (one per route) plus testHttpExceptionsPassThrough"
affects: [21-16, 21-18, 21-19, 21-20, 21-24, 21-25, 21-26, 21-32]

actuals:
  tokens: 12816      # chars/4 over git diff 3e635c9..20fcf0e in repos/safe_smart_accounts (51263 chars)
  tasks: 2
  commits: 4         # MEASURED: git -C repos/safe_smart_accounts rev-list --count 3e635c9..HEAD = 4; plus the fresh3 docs commit
plan_head_before: "repos/safe_smart_accounts 3e635c9ab681490c4f71bd7d45eb7fc3cd26beab"
plan_head_after: "repos/safe_smart_accounts 20fcf0eeeed7bb0fca974d439a4c98363c24e166"

tech-stack:
  added: []
  patterns:
    - "Each JSON route has one try around its whole body. The route's own specific catches come first (sign keeps SignatureRejectedException -> 400/403/503 and RpcException|NotASafeException -> 503). Then `catch (HttpExceptionInterface $e) { throw $e; }`, then `catch (\\Throwable $e) { return $this->serverError($e, '<operation>'); }`"
    - "A failure path that isn't an exception (addSignature() returning FALSE) throws a RuntimeException inside the try, so it reaches the same helper"
    - "TM-39 test sentinels are \\TypeError where the old catch was \\Exception, so a catch narrower than \\Throwable fails the test"

key-files:
  created:
    - repos/safe_smart_accounts/src/Controller/JsonErrorTrait.php
    - repos/safe_smart_accounts/tests/src/Kernel/JsonErrorBodyTest.php
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/tdd-red/21-35-task{1,2}-red.{json,xml} + -console.txt, 21-35-mutation-console.txt
  modified:
    - repos/safe_smart_accounts/src/Controller/SafeTransactionController.php
    - repos/safe_smart_accounts/src/Controller/SafeDeploymentController.php
    - repos/safe_smart_accounts/src/Controller/SafeSignerAutocompleteController.php

key-decisions:
  - "The trait logs through the host's injected $this->logger, not ControllerBase::getLogger(). The module's CLAUDE.md says to always inject and never call \\Drupal::service() in classes, so the autocomplete controller now has the logger injected"
  - "updateDeployment records a failed deployment attempt only for failures after validation, as before. A $deploying flag marks that point. The record call is wrapped in its own try, so a failing rate-limit store can't let the original exception escape"
  - "sign's 'Failed to add signature' 500 (addSignature() returning FALSE) now gives the fixed body too. No test or JS pins the old string: the JS shows result.error, which is now the fixed sentence"
  - "getTransactionData's MathException path no longer has its own catch. BigInteger::of() throws inside the route's try, and the fixed body is unchanged"

patterns-established:
  - "A later plan that adds a JSON route uses JsonErrorTrait and adds a data set to JsonErrorBodyTest"

requirements-completed: []

coverage:
  - id: D1
    description: "TM-39: each of the seven JSON routes, with an exception carrying a sentinel forced inside it, returns 500 with exactly {\"error\": \"Something went wrong on our side.\"}. Neither the sentinel nor the exception class is in the body. The safe_smart_accounts channel logged a line naming both"
    requirement: CHAIN-01
    verification:
      - kind: integration
        ref: "repos/safe_smart_accounts/tests/src/Kernel/JsonErrorBodyTest.php#testNoExceptionTextInJsonErrors (7 data sets, --testdox lists all seven)"
        status: pass
      - kind: other
        ref: "mutation check: serverError() also sending the message ('detail' => $e->getMessage()) made all 7 data sets fail (FAILURES! Tests: 8, Assertions: 147, Failures: 7.); trait restored with git checkout -- before any commit (tdd-red/21-35-mutation-console.txt)"
        status: pass
    human_judgment: false
  - id: D2
    description: "Symfony HTTP exceptions pass through: an empty POST body is still BadRequestHttpException 'Request body is empty' on sign, execute and update-deployment. No access is still AccessDeniedHttpException on configuration and update-deployment. A service's own HTTP exception comes out as the same object. HappyPathEndpointsTest's 400/403/503 cases are unchanged"
    requirement: CHAIN-01
    verification:
      - kind: integration
        ref: "JsonErrorBodyTest#testHttpExceptionsPassThrough"
        status: pass
      - kind: integration
        ref: "bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests/src/Kernel/HappyPathEndpointsTest.php -> OK (31 tests, 711 assertions)"
        status: pass
    human_judgment: false
  - id: D3
    description: "One helper: grep -c 'serverError(' SafeTransactionController.php = 4; 'use JsonErrorTrait' is in all three JSON controllers; 'Something went wrong on our side.' appears only in JsonErrorTrait.php; the getMessage() gate prints nothing"
    requirement: CHAIN-01
    verification:
      - kind: other
        ref: "! grep -nE 'getMessage\\(\\)' <3 JSON controllers> | grep -v '@message' -> no lines; grep -rn 'Something went wrong' src -> JsonErrorTrait.php only"
        status: pass
    human_judgment: false
  - id: D4
    description: "Full module suite green; dev site 200 after ddev drush cr; the live container builds the autocomplete controller with its new argument; kept JS flows green"
    requirement: CHAIN-01
    verification:
      - kind: integration
        ref: "bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests -> OK (456 tests, 5217 assertions); 448 before this plan + JsonErrorBodyTest's 8"
        status: pass
      - kind: other
        ref: "ddev drush cr; curl https://fresh3.ddev.site/user/login -> 200; drush php:eval SafeSignerAutocompleteController::create(container) -> builds; npx vitest run tests/web3 -> 6 passed"
        status: pass
    human_judgment: false

duration: 20min
completed: 2026-11-06
---

# Phase 21 Plan 35: One fixed 500 body for every JSON route (TM-39) Summary

**All seven safe_smart_accounts JSON routes now answer an unexpected failure with one fixed sentence, "Something went wrong on our side.". The sentence comes from a single helper, `JsonErrorTrait::serverError()`. The exception's class and message go only to the safe_smart_accounts log. The routes' own 400, 403, 429 and 503 answers are unchanged, and one data-provided Kernel test proves this for each route.**

## Performance

- **Duration:** about 20 min (first commit 14:24Z, last code commit 14:30Z, then verification)
- **Completed:** 2026-11-06
- **Tasks:** 2 of 2
- **Files:** safe_smart_accounts 5 (2 created, 3 modified); fresh3: 7 tdd-red files and this SUMMARY

## Accomplishments

- **JsonErrorTrait:** `serverError(\Throwable $e, string $operation)` logs `@operation failed: @class: @message` at error level and returns the 500 response with the fixed body. The trait is the only place in `src/` that contains that body.
- **SafeTransactionController** (Task 1): each of data, sign, execute and status has one try around its whole body.
  - Sign's SignatureRejectedException mapping (400 not deployed, 503 network unknown, 403 otherwise) stays first, followed by the RpcException|NotASafeException 503.
  - Then HttpExceptionInterface is rethrown, so the empty-body and bad-JSON 400s keep working, and any other `\Throwable` goes to `serverError()`.
  - Three hand-built 500s were removed: sign's and execute's fixed literals, the data route's MathException 500, and sign's `'Failed to add signature'`.
- **SafeDeploymentController** (Task 2): getConfiguration and updateDeployment are wrapped the same way. Both access-check 403s, the 429 rate limit, all the 400s and the active-record guard ("Safe account is already deployed") are unchanged.
- **SafeSignerAutocompleteController** (Task 2): autocomplete is wrapped the same way, with the logger injected. Search behaviour is unchanged, because TM-38 scoping belongs to 21-18.

## Task Commits

All in `repos/safe_smart_accounts`, branch `21-real-reads`, not pushed:

1. **Task 1 RED:** `a3e5c48` test: JSON errors carry no exception text (TM-39, 21-35)
2. **Task 1 GREEN:** `917a0d0` fix: one fixed 500 body for transaction JSON routes (D-22, TM-39, 21-35)
3. **Task 2 RED:** `4e8c837` test: every JSON route hides exception text (TM-39, 21-35)
4. **Task 2 GREEN:** `20fcf0e` fix: every JSON route returns the fixed 500 body (D-22, TM-39, 21-35)

fresh3 (main): the docs commit for this SUMMARY and the tdd-red files.

## TDD Gate Compliance

| Task | RED (copied from the runner) | Why it failed | GREEN |
|------|-----|---------------|-------|
| 1 (`a3e5c48`) | `ERRORS! Tests: 1, Assertions: 14, Errors: 1.` | getTransactionStatus had no catch, so `RuntimeException: tm39-sentinel-status` escaped the route | `OK (1 test, 21 assertions)`; HappyPath `OK (31 tests, 711 assertions)` |
| 2 (`4e8c837`) | `ERRORS! Tests: 8, Assertions: 154, Errors: 3.` | configuration and autocomplete had no catch. updateDeployment caught only `\Exception`, so `TypeError: tm39-sentinel-deploy` escaped. The four transaction data sets and the pass-through case passed on Task 1's GREEN, as the plan expects ("fix any data set that still fails") | `OK (8 tests, 175 assertions)`, all 7 data sets ticked in `--testdox`; HappyPath `OK (31 tests, 711 assertions)` |

- Both RED records gave `RED_EVIDENCE_OK` (`target_test_failed`) from `gsd_run check tdd-red-evidence`: `tdd-red/21-35-task1-red.json` and `tdd-red/21-35-task2-red.json`.
- **Tracer gate (Task 1):** the task has no `gate` attribute, auto mode is off and the verify is automated only. Task 1's verify was re-run on the committed tree after `917a0d0` (`OK (1 test, 21 assertions)`, `serverError(` count 4) before Task 2 began.

## Verification (copied from the runner)

- `JsonErrorBodyTest.php`: `OK (8 tests, 175 assertions)` (7 data sets plus testHttpExceptionsPassThrough)
- `HappyPathEndpointsTest.php`: `OK (31 tests, 711 assertions)`
- Full `repos/safe_smart_accounts/tests`: `OK (456 tests, 5217 assertions)` (448 after the 21-34 follow-up, plus JsonErrorBodyTest's 8)
- getMessage gate: no lines printed. `grep -c "use JsonErrorTrait"`: 1 in each of the three controllers.
- `ddev drush cr`, then `/user/login` returned 200. `npx vitest run tests/web3`: `Tests  6 passed (6)`.
- phpcs (Drupal, DrupalPractice) on the five touched files: two findings remain, and both were there before this plan (SafeTransactionController's unused `AccessDeniedHttpException` import and the missing newline at the end of the file). Out of scope, so not changed.

## Deviations from Plan

1. **[Plan vs code] Two data sets are forced through the SafeConfiguration storage.**
   - The plan says api_safe_configuration fails through `tempstore.private`, but getConfiguration never calls tempstore (only updateDeployment's rate limit does). Stubbing tempstore would have produced a 200.
   - getTransactionData never calls `transaction_service`.
   - Both routes first call `entityTypeManager()->getStorage('safe_configuration')`, so the test sets a delegating EntityTypeManagerInterface mock on the controller. For the data route, the plan's own alternative ("or the SafeConfiguration storage") names this.
   - Each data set asserts that the logged line names both the sentinel and the thrown class. A 500 caused by anything else can't pass.
2. **[Strengthening] The sign, execute and update-deployment sentinels are `\TypeError`, not `\RuntimeException`.** These three already returned the fixed body for `\Exception`. An `\Error` sentinel proves the widening to `\Throwable` and gave update-deployment a real RED.
3. **[Small addition] testHttpExceptionsPassThrough.** The plan's third behaviour ("HTTP exceptions pass through") had no test of its own here. HappyPath's 400 cases are JSON returns, not exceptions, so they don't exercise the rethrow.
4. **[CLAUDE.md, Rule 2] The autocomplete controller gets its logger injected.** The trait uses `$this->logger` rather than `\Drupal::service()` through `getLogger()`, per the module's CLAUDE.md ("Never use `\Drupal::service()` in classes"). This adds a second constructor argument. Nothing else constructs this controller (grep across safe_smart_accounts and group_treasury).
5. **[Plan wording] The 'Failed to add signature' 500 body is now the fixed sentence.** The must_have requires that "no route builds its own 500 body". No test or JS string pins the old text.

No must_have was weakened.

## Steps skipped under the orchestrator's rule 3

- `state.advance-plan`, `state.update-progress`, `state.record-metric`, `state.add-decision` (four decisions), `state.record-session`: not run, and STATE.md not edited.
- `requirements.mark-complete CHAIN-01`: not run.
- `roadmap.update-plan-progress 21` was run, because ROADMAP had no other uncommitted hunk. It ticked 21-35 and set Phase 21 to 19/46. The change is in the docs commit.

## Notes for later plans

- **NonceUnavailableException (21-37)** needs nothing here. `getNextNonce()` is called only from `SafeTransactionForm`, not from any JSON route.
- **21-18 (TM-38 autocomplete scoping)** edits `SafeSignerAutocompleteController::autocomplete()`. It keeps the try/serverError wrapper and the injected logger, and `JsonErrorBodyTest`'s `signer_autocomplete` data set (a mocked `searchUsers()`) stays green whatever the new scoping does.
- Any later JSON route adds one data set to `JsonErrorBodyTest::routeProvider()`.

## Threat Flags

None. No new endpoint, auth path or schema. T-21-87 is mitigated as planned.

## Self-Check: PASSED

- FOUND: repos/safe_smart_accounts/src/Controller/JsonErrorTrait.php, tests/src/Kernel/JsonErrorBodyTest.php, tdd-red/21-35-task1-red.json, tdd-red/21-35-task2-red.json
- FOUND (ancestors of repos/safe_smart_accounts HEAD): a3e5c48, 917a0d0, 4e8c837, 20fcf0e
- safe_smart_accounts working tree clean; origin/1.0.x still 9cb8e81 (nothing pushed)
