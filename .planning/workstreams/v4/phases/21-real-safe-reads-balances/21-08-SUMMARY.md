---
phase: 21-real-safe-reads-balances
plan: 08
subsystem: safe_smart_accounts
status: complete
tags: [json-rpc, test-fixture, decorator, d-14, d-18, a11y, tdd, phpunit-kernel]

requires:
  - phase: 21-real-safe-reads-balances
    provides: "21-04: captured responses in tests/fixtures/rpc and the Rpc exceptions; 21-05: the eth_rpc_client service; 21-38: EthRpcClientInterface::call(RpcEndpointInterface, string, array), Safe\\Selectors, Abi\\Erc20Selectors, EthRpcClientFactory; 21-07: the DDEV-only extension_discovery_scan_tests guard (D-18)"
provides:
  - "Hidden test module safe_smart_accounts_rpc_fixture (tests/modules/), service safe_smart_accounts_rpc_fixture.eth_rpc_client decorating safe_smart_accounts.eth_rpc_client"
  - "Drupal\\safe_smart_accounts_rpc_fixture\\FixtureRpcClient implements EthRpcClientInterface: __construct(EthRpcClientInterface $inner, StateInterface $state); call(RpcEndpointInterface, string, array): mixed; fixtureDir(): string; scenario(): string"
  - "Constants SCENARIO_KEY = 'safe_smart_accounts_rpc_fixture.scenario', SCENARIO_OK / _FAIL / _MISMATCH / _TOKEN_FAIL"
  - "Kernel RpcFixtureModuleTest (8 tests)"
affects: [21-28, 21-29, 21-30]

actuals:
  tokens: 6619       # chars/4 over git diff c76d93a..846eb79 in repos/safe_smart_accounts (26476 chars)
  tasks: 2
  commits: 4         # MEASURED in repos/safe_smart_accounts: git rev-list --count c76d93a..HEAD
plan_head_before: c76d93ac83f026ed7d4f76f19cb67625495a6175   # repos/safe_smart_accounts (the code repo); fresh3 gets only the docs commit
plan_head_after: 846eb79841bb95eb9c9a3f6afc0464983b1f342f    # repos/safe_smart_accounts 21-real-reads

tech-stack:
  added: []
  patterns:
    - "Test doubles for chain reads decorate safe_smart_accounts.eth_rpc_client (never http_client), so the shared dev site's other HTTP is untouched"
    - "The fixture keeps the real client's input contract (EthRpcClient::ALLOWED_METHODS, list params) in every scenario"
    - "The scenario is read from State on every call, so drush state:set takes effect on the next read"

key-files:
  created:
    - repos/safe_smart_accounts/tests/modules/safe_smart_accounts_rpc_fixture/safe_smart_accounts_rpc_fixture.info.yml
    - repos/safe_smart_accounts/tests/modules/safe_smart_accounts_rpc_fixture/safe_smart_accounts_rpc_fixture.services.yml
    - repos/safe_smart_accounts/tests/modules/safe_smart_accounts_rpc_fixture/src/FixtureRpcClient.php
    - repos/safe_smart_accounts/tests/modules/safe_smart_accounts_rpc_fixture/README.md
    - repos/safe_smart_accounts/tests/src/Kernel/RpcFixtureModuleTest.php
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/tdd-red/21-08-task1-red.{json,xml} + -console.txt
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/tdd-red/21-08-task2-red.{json,xml} + -console.txt
  modified: []

key-decisions:
  - "Every Safe reads as the Base Sepolia test Safe (2 owners, threshold 2, nonce 3, 1.4.1) whatever the address; ERC-20 balanceOf answers the Sepolia USDC 0, decimals and symbol the Base USDC 6 / USDC. Answers are the fixture files' result members, unedited"
  - "An eth_call selector with no fixture answers the captured revert (RpcRemoteException code 3 from revert-getowners-usdc.json), never a default (the interface's 'never a default')"
  - "Scenario values match exactly; 'FAIL' or any other unknown value is ok. fail and mismatch apply to every method, eth_chainId included, as the plan's behaviour says"
  - "Exceptions carry only the host of the endpoint's first URL (parse_url), never the path, matching T-21-09"
  - "The decorated inner client is injected (to complete the decoration) but never called: no request leaves the site while the module is on"

patterns-established:
  - "A11y and UI state runs switch read states with ddev drush state:set safe_smart_accounts_rpc_fixture.scenario <fail|mismatch|token_fail>, and state:delete for ok"

requirements-completed: []

coverage:
  - id: D1
    description: "With the module enabled the container's eth_rpc_client is a FixtureRpcClient; fixtureDir() (dirname(__DIR__, 3) . '/fixtures/rpc') is the module's tests/fixtures/rpc with README.md and chainid-ethereum-sepolia.json"
    requirement: CHAIN-01
    verification:
      - kind: integration
        ref: "repos/safe_smart_accounts/tests/src/Kernel/RpcFixtureModuleTest.php#testServiceIsFixtureClient (21-VALIDATION row 21-08-01, 21-08-02)"
        status: pass
    human_judgment: false
  - id: D2
    description: "Scenario unset: eth_chainId is the endpoint's chain id in hex (0x14a34, 0xaa36a7); getThreshold, getOwners, nonce, VERSION, decimals, symbol, balanceOf, getCode and getBalance return the fixture results (threshold 2); the MockHandler history stays empty"
    requirement: CHAIN-01
    verification:
      - kind: integration
        ref: "RpcFixtureModuleTest#testUnsetScenarioAnswersFromFixtures"
        status: pass
    human_judgment: false
  - id: D3
    description: "fail: every allowed method throws RpcTransportException (host only, no key); switching the scenario on a built client takes effect at once and back"
    requirement: CHAIN-01
    verification:
      - kind: integration
        ref: "RpcFixtureModuleTest#testFailScenarioThrowsTransportException"
        status: pass
    human_judgment: false
  - id: D4
    description: "mismatch: every method throws RpcChainMismatchException with the entry's chain id expected and 1 actual, for Base Sepolia and Ethereum Sepolia"
    requirement: CHAIN-01
    verification:
      - kind: integration
        ref: "RpcFixtureModuleTest#testMismatchScenarioThrowsChainMismatch"
        status: pass
    human_judgment: false
  - id: D5
    description: "token_fail: balanceOf, decimals and symbol throw RpcRemoteException code 3; chain id, threshold, owners, nonce, code and balance still answer"
    requirement: CHAIN-01
    verification:
      - kind: integration
        ref: "RpcFixtureModuleTest#testTokenFailScenarioRevertsOnlyTokenCalls"
        status: pass
    human_judgment: false
  - id: D6
    description: "'nonsense', '', 'ok' and 'FAIL' behave as ok; eth_getTransactionReceipt is NULL in ok; non-read method and non-list params throw InvalidArgumentException in every scenario"
    requirement: CHAIN-01
    verification:
      - kind: integration
        ref: "RpcFixtureModuleTest#testUnknownScenarioBehavesAsOk, #testReceiptIsNullInOkScenario, #testInputContractMatchesRealClient"
        status: pass
    human_judgment: false
  - id: D7
    description: "Production can't discover the module: settings.php without IS_DDEV_PROJECT leaves extension_discovery_scan_tests unset (D-18 production half)"
    requirement: CHAIN-01
    verification:
      - kind: other
        ref: "Task 2 acceptance docker command (env -u IS_DDEV_PROJECT php8.3 -r ... include settings.php) -> exit 0"
        status: pass
    human_judgment: false

duration: 8min
completed: 2026-11-06
---

# Phase 21 Plan 08: Test-only RPC fixture module Summary

**A hidden test module, `safe_smart_accounts_rpc_fixture`, decorates `safe_smart_accounts.eth_rpc_client` and answers every chain read from the captured responses in `tests/fixtures/rpc`; a State key switches it to read failure, wrong network or one-token-failed, so the a11y runs (21-28, 21-29) can show every T2 state on purpose without touching the network (D-14).**

## Performance

- **Started:** 2026-11-06T08:52:11Z
- **Completed:** 2026-11-06T09:00:18Z (about 8 min)
- **Tasks:** 2 (Task 1 tracer, Task 2 auto; both TDD, RED then GREEN)
- **Files:** 5 created in repos/safe_smart_accounts (all under `tests/`), 6 tdd-red files in fresh3

## Accomplishments

- `safe_smart_accounts_rpc_fixture.info.yml`: "Safe Smart Accounts RPC fixture (tests only)", package Testing, `hidden: true`, `^10 || ^11`, depends on `safe_smart_accounts:safe_smart_accounts`.
- `services.yml`: `safe_smart_accounts_rpc_fixture.eth_rpc_client`, `decorates: safe_smart_accounts.eth_rpc_client`, arguments `['@.inner', '@state']`. No `app.root`: the fixture directory has one mechanism, `FixtureRpcClient::fixtureDir()` = `dirname(__DIR__, 3) . '/fixtures/rpc'`.
- `FixtureRpcClient` dispatches on the method, and for `eth_call` on the lowercase 4-byte selector of `params[0].data`, returning the fixture's `result` member. `eth_chainId` answers the endpoint's own chain id, so the real reader stack's chain checks pass for any registry entry.
- Scenarios from State key `safe_smart_accounts_rpc_fixture.scenario`: `fail`, `mismatch`, `token_fail`; anything else (unset, empty, unknown) is `ok`. In `ok`, `eth_getTransactionReceipt` is `NULL`.
- README: why it exists, that only local DDEV can enable it (D-18 guard), when it is on (21-28 through 21-29, uninstalled at the end of 21-29), the scenarios mapped to the UI-SPEC T2 states, what each call answers, and the `ddev drush en / state:set / state:delete / pmu / pml` commands. The commands were documented, not run (orchestrator rule 5).

## Task Commits

repos/safe_smart_accounts (branch 21-real-reads):

1. **Task 1 RED:** `dbb5146` test: RPC fixture module (D-14, 21-08)
2. **Task 1 GREEN:** `79fe662` feat: test-only RPC fixture module (D-14, 21-08)
3. **Task 2 RED:** `ab0c9c2` test: fixture failure scenarios (D-14, 21-08)
4. **Task 2 GREEN:** `846eb79` feat: fixture failure scenarios (D-14, 21-08)

fresh3 (main): the docs commit for this SUMMARY and the six tdd-red files (hash in the final report).

## TDD Gate Compliance

Each RED was recorded from the real run with `--log-junit`, then checked with `gsd-tools check tdd-red-evidence` before any production file was written.

- **Task 1 RED** (`dbb5146`): exit 2, 2 tests, 2 errors, both `Unavailable module: 'safe_smart_accounts_rpc_fixture'` in setUp (`tdd-red/21-08-task1-red-console.txt`). Classifier: `RED_EVIDENCE_OK` (`target_test_failed`, matched `RpcFixtureModuleTest#testServiceIsFixtureClient`). Semantic assessment: the module under test did not exist yet, which is the feature itself; no unrelated fault.
- **Task 1 GREEN** (`79fe662`): `OK (2 tests, 58 assertions)`. Tracer gate: no file changed between that run and the commit, so the `<verify>` result stands for the committed tree; expanded to Task 2.
- **Task 2 RED** (`ab0c9c2`): exit 2, `Tests: 8, Assertions: 141, Errors: 1, Failures: 3.` The four new behaviour tests failed in their bodies for the intended reason: fail, mismatch and token_fail returned canned answers ("Expected an exception, got '0x14a34'" / the zero balance), and the receipt threw "the fixture has no answer for eth_getTransactionReceipt" instead of returning NULL. Classifier: `RED_EVIDENCE_OK` (`target_test_failed`, 4 pass, 4 fail). `testUnknownScenarioBehavesAsOk` and `testInputContractMatchesRealClient` passed at RED: they pin behaviour Task 1 already had, so they are regression pins, not RED evidence.
- **Task 2 GREEN** (`846eb79`): `OK (8 tests, 246 assertions)`.
- **REFACTOR:** none needed.

## Verification

- `bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests/src/Kernel/RpcFixtureModuleTest.php` -> `OK (8 tests, 246 assertions)` (>= 6 tests).
- `bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests` -> `OK (234 tests, 1432 assertions)` in 02:04, on the final tree (846eb79): 21-38's 226 plus the 8 new ones. RpcLayerIsolationTest, NetworkRegistryTest and HappyPathEndpointsTest stay green.
- Acceptance greps: `decorates: safe_smart_accounts.eth_rpc_client` in services.yml = 1; `dirname(__DIR__, 3)` in FixtureRpcClient.php = 1; `app.root` in services.yml: absent; `hidden: true` in info.yml = 1; `implements EthRpcClientInterface` = 1.
- README names `ok`, `fail`, `mismatch` and `token_fail`, and says the module can be enabled only on local DDEV, where settings.php turns on test-module discovery inside the `IS_DDEV_PROJECT` guard (D-18).
- D-18 production half: `docker run ... ddev/ddev-webserver:v1.24.6-fresh3-built env -u IS_DDEV_PROJECT php8.3 -r '... include "html/sites/default/settings.php"; exit(array_key_exists("extension_discovery_scan_tests", $settings) ? 1 : 0);'` -> exit 0.
- Every module file is under `tests/`; `git diff --stat c76d93a -- src` in the clone is empty, so `src/Rpc` and `src/Abi` are untouched and `RpcLayerIsolationTest` has nothing new to scan (it ran green in the full suite).

## Decisions Made

See `key-decisions` in the frontmatter.

## Deviations from Plan

**1. [Interface name, per orchestrator] `call()` takes `RpcEndpointInterface`**, as 21-38 made it. The plan already says so; noted only because older phase text says SafeNetworkInterface. Not a deviation.

**2. [Rule 2 - Correctness] The fixture keeps the real client's input contract.** A method outside `EthRpcClient::ALLOWED_METHODS`, or non-list params, throws `\InvalidArgumentException` in every scenario, checked before the scenario. Otherwise the fixture would be laxer than production during the a11y runs and hide caller bugs. Pinned by `testInputContractMatchesRealClient`. Commit `79fe662`.

**3. [Rule 2 - Correctness] An unmapped `eth_call` selector answers the captured revert,** not a default value (the interface says "Never a default"). All seven selectors with fixtures are mapped (Safe getOwners, getThreshold, nonce, VERSION; ERC-20 balanceOf, decimals, symbol). Commit `79fe662`.

**4. [Scope] Extra test cases.** The plan asks for >= 6; there are 8. Beyond the listed behaviours: scenario switching on an already-built client (inside the fail test), the input contract test, and `FAIL`/`ok`/`''` alongside `nonsense`. All in the planned test file.

**5. [Tooling] RED evidence record format.** The installed `check tdd-red-evidence` requires a `targetTest` field; the 21-05/21-38 records (`command`, `exitCode`, `output` only) now read as `invalid_record` under it. The 21-08 records add `targetTest` (`Drupal.Tests.safe_smart_accounts.Kernel.RpcFixtureModuleTest`, the JUnit class identity), `targetFile` and `semanticAssessment`. Earlier plans' records were not touched.

**6. [Commit split] Task 2's single planned commit became RED + GREEN,** as the orchestrator directed (a RED commit, then a GREEN commit, per task). The GREEN keeps the plan's message.

No must_have was weakened.

## Issues Encountered

- None blocking. Each Kernel run took 8 s to about 1 min; the machine was less loaded than during 21-38.
- The local Homebrew `php` is still broken, so syntax checks used `php -l` inside the running DDEV web container (read-only; nothing on the site changed).

## Known Stubs

None. `FixtureRpcClient`'s canned answers are an intentional test double for 21-28/21-29, not a stub: the module is hidden, lives under `tests/`, and production can't discover it (D-18).

## Threat Surface

- T-21-20 (fixture answers mistaken for real reads): hidden test module under `tests/`; the README states it is on only from 21-28 through 21-29, is uninstalled at the end of 21-29 (checked with `pml`), and 21-30 confirms it is off. D-18 production half verified (exit 0).
- T-21-21 (site-wide http_client replacement): it decorates only `safe_smart_accounts.eth_rpc_client`; every test asserts the MockHandler history is empty.
- No new endpoint, route, permission or schema.

## Orchestrator Rules Followed

- `pin21.sh` ran and exited 0 before every commit, from the repo being committed in.
- Pathspec commits only (`git add` for new files, `git commit --only <paths>`). No `git add -A`, stash, `--no-verify`, reset or blanket checkout.
- **Skipped under rule 3:** `state.advance-plan`, `state.update-progress`, `state.record-metric`, `state.add-decision`, `state.record-session`; STATE.md not touched. `requirements mark-complete CHAIN-01` not run.
- ROADMAP: `roadmap update-plan-progress 21` changed only the 21-08 checkbox and the Phase 21 progress row (7/38 -> 8/38); ROADMAP had no other uncommitted hunk when checked. Committed with this SUMMARY.
- No drush, no `en`/`pmu`, no `state:set`, no config change, no module reinstall, no new DDEV stack on the live dev site. PHPUnit ran only in throwaway Kernel databases; the slot check from 21-VALIDATION.md ran before each call and never saw 2 runs.
- `repos/siwe_login` (read only, for the analog) and `docs/security/THREAT-MODEL.md` untouched; no push, tag or PR.

## Next Phase Readiness

21-28 can enable the module on local DDEV (`ddev drush en safe_smart_accounts_rpc_fixture -y`) and drive every T2 state with the State key. 21-06 and later readers type-hint `EthRpcClientInterface`, so they run on the fixture unchanged.

## Self-Check: PASSED

- All five created code files exist in repos/safe_smart_accounts, and the six tdd-red files exist in fresh3.
- Commits dbb5146, 79fe662, ab0c9c2, 846eb79 are ancestors of repos/safe_smart_accounts HEAD (branch 21-real-reads).
