---
phase: 21-real-safe-reads-balances
plan: 38
subsystem: safe_smart_accounts
status: complete
tags: [json-rpc, refactor, d-30, rpc-endpoint, selectors, isolation-guard, tdd, phpunit-unit, phpunit-kernel]

requires:
  - phase: 21-real-safe-reads-balances
    provides: "21-04: EthRpcClient, AbiDecoder/AbiEncoder, Abi\\Selectors; 21-05: SafeNetwork registry entity and the eth_rpc_client service"
provides:
  - "Rpc\\RpcEndpointInterface (getChainId(): int, getRpcUrls(): array) and the plain final value Rpc\\RpcEndpoint(int $chainId, array $rpcUrls)"
  - "EthRpcClientInterface::call(RpcEndpointInterface $endpoint, string $method, array $params): mixed"
  - "EthRpcClient::__construct(ClientInterface $httpClient, LoggerInterface $logger, int|float $timeout = 8, int|float $connectTimeout = 3)"
  - "Rpc\\EthRpcClientFactory::create(ClientInterface, ConfigFactoryInterface, LoggerInterface): EthRpcClient (DEFAULT_TIMEOUT 8, DEFAULT_CONNECT_TIMEOUT 3)"
  - "Service logger.channel.safe_smart_accounts; safe_smart_accounts.eth_rpc_client built by the factory"
  - "SafeNetworkInterface extends ConfigEntityInterface, RpcEndpointInterface"
  - "Safe\\Selectors (GET_OWNERS, GET_THRESHOLD, NONCE, VERSION) and Abi\\Erc20Selectors (BALANCE_OF, DECIMALS, SYMBOL, NAME); Abi\\Selectors deleted"
  - "Unit RpcLayerIsolationTest: src/Rpc and src/Abi hold no Drupal or Safe references"
affects: [21-06, 21-08, 21-09, 21-13, 21-34, every later reader plan, Phase 31 shared EVM read package]

actuals:
  tokens: 14182      # chars/4 over git diff 15626cb..c76d93a in repos/safe_smart_accounts (56729 chars)
  tasks: 2
  commits: 4         # MEASURED in repos/safe_smart_accounts: git rev-list --count 15626cb..HEAD
plan_head_before: 15626cb163effd0b9afdc1ec0228aa4c29540412   # repos/safe_smart_accounts (the code repo); fresh3 gets only docs commits
plan_head_after: c76d93ac83f026ed7d4f76f19cb67625495a6175    # repos/safe_smart_accounts 21-real-reads

tech-stack:
  added: []
  patterns:
    - "Rpc/ and Abi/ are Safe- and Drupal-agnostic; Drupal wiring for them lives only in Rpc\\EthRpcClientFactory (D-30)"
    - "A reader passes a SafeNetworkInterface straight to EthRpcClientInterface::call(); anything that is not a registry entry passes new RpcEndpoint($chainId, $urls)"
    - "Safe ABI constants go in Safe\\Selectors; chain-generic ones (ERC-20) in Abi\\Erc20Selectors"

key-files:
  created:
    - repos/safe_smart_accounts/src/Rpc/RpcEndpointInterface.php
    - repos/safe_smart_accounts/src/Rpc/RpcEndpoint.php
    - repos/safe_smart_accounts/src/Rpc/EthRpcClientFactory.php
    - repos/safe_smart_accounts/src/Safe/Selectors.php
    - repos/safe_smart_accounts/src/Abi/Erc20Selectors.php
    - repos/safe_smart_accounts/tests/src/Unit/Rpc/RpcLayerIsolationTest.php
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/tdd-red/21-38-task1-red.{json,xml} + -console.txt
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/tdd-red/21-38-task1-kernel-red.{json,xml} + -console.txt
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/tdd-red/21-38-task2-red.{json,xml} + -console.txt
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/tdd-red/21-38-task2-guard-probe-console.txt
  modified:
    - repos/safe_smart_accounts/src/Rpc/EthRpcClient.php
    - repos/safe_smart_accounts/src/Rpc/EthRpcClientInterface.php
    - repos/safe_smart_accounts/src/Entity/SafeNetworkInterface.php
    - repos/safe_smart_accounts/src/Abi/AbiEncoder.php
    - repos/safe_smart_accounts/safe_smart_accounts.services.yml
    - repos/safe_smart_accounts/tests/src/Unit/Rpc/EthRpcClientTest.php
    - repos/safe_smart_accounts/tests/src/Unit/Abi/AbiDecoderTest.php
    - repos/safe_smart_accounts/tests/src/Kernel/NetworkRegistryTest.php
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/21-06-PLAN.md, 21-08-PLAN.md, 21-09-PLAN.md, 21-13-PLAN.md, 21-34-PLAN.md (names only)
  deleted:
    - repos/safe_smart_accounts/src/Abi/Selectors.php (intentional; git records it as a rename to src/Safe/Selectors.php)

key-decisions:
  - "The verified-chain cache key is chain id + \"\\0\" + URL. A URL checked for one chain is checked again for another chain id (and refused on mismatch), pinned by testSameUrlUnderOtherChainIdIsCheckedAgain"
  - "EthRpcClient refuses a timeout that is not a finite number above 0 (Guzzle reads 0 as wait forever). The factory never passes one, so the service's behaviour is unchanged; the guard is for non-Drupal callers"
  - "The factory's seconds() keeps the 21-04 rules exactly (positive int, positive float, positive numeric string, else the fallback) and also drops non-finite values"
  - "SafeNetworkInterface keeps its own getChainId/getRpcUrls declarations and docblocks (identical signatures, PHP accepts them)"
  - "The isolation guard scans the whole file text, comments included, after folding doubled backslashes, and also flags \\Drupal:: calls and group use of Drupal\\safe_smart_accounts\\{...}. Value\\ stays allowed: Abi uses Value\\Address, and Phase 31 lifts it with Abi"
  - "The Unit test keeps a Drupal LoggerChannel around the capturing logger, so testWarningLogsHostAndClassOnly still asserts level 4 (RFC 5424) unchanged"

patterns-established:
  - "New Safe contract constants (PROXY_CREATION_TOPIC, EXECUTION_*_TOPIC, GET_TRANSACTION_HASH in 21-13/21-34) go in Safe\\Selectors"
  - "Nothing under src/Rpc or src/Abi may use Drupal\\Core, Drupal\\Component, \\Drupal:: or this module's Entity/Safe/Network/Service code; RpcLayerIsolationTest fails naming file:line"

requirements-completed: []

coverage:
  - id: D1
    description: "EthRpcClient::call() takes a plain RpcEndpointInterface; a plain RpcEndpoint drives the client, and every 21-04 EthRpcClientTest case keeps its assertions"
    requirement: CHAIN-04
    verification:
      - kind: unit
        ref: "repos/safe_smart_accounts/tests/src/Unit/Rpc/EthRpcClientTest.php -> OK (50 tests, 203 assertions)"
        status: pass
    human_judgment: false
  - id: D2
    description: "A SafeNetworkInterface is an RpcEndpointInterface and is passed to the client with no adapter (Unit mock and Kernel saved entry)"
    requirement: CHAIN-04
    verification:
      - kind: unit
        ref: "repos/safe_smart_accounts/tests/src/Unit/Rpc/EthRpcClientTest.php#testSafeNetworkIsAcceptedAsEndpoint"
        status: pass
      - kind: integration
        ref: "repos/safe_smart_accounts/tests/src/Kernel/NetworkRegistryTest.php#testContainerClientReadsChainIdThroughEntryRpcUrl"
        status: pass
    human_judgment: false
  - id: D3
    description: "The service is built by EthRpcClientFactory from settings rpc.timeout / rpc.connect_timeout (8 and 3 s fallback) and logs to the safe_smart_accounts channel"
    requirement: CHAIN-04
    verification:
      - kind: unit
        ref: "repos/safe_smart_accounts/tests/src/Unit/Rpc/EthRpcClientTest.php#testTimeoutsComeFromSettings (9 data sets)"
        status: pass
      - kind: integration
        ref: "repos/safe_smart_accounts/tests/src/Kernel/NetworkRegistryTest.php#testContainerClientDefaultsAndLogChannel, #testContainerClientTimeoutsComeFromSettings"
        status: pass
    human_judgment: false
  - id: D4
    description: "Verified-chain cache keyed by chain id and URL: equal endpoints share the check; the same URL under another chain id is checked again"
    requirement: CHAIN-04
    verification:
      - kind: unit
        ref: "repos/safe_smart_accounts/tests/src/Unit/Rpc/EthRpcClientTest.php#testEqualEndpointsShareTheChainCheck, #testSameUrlUnderOtherChainIdIsCheckedAgain, #testChainIdIsCheckedOncePerUrl"
        status: pass
    human_judgment: false
  - id: D5
    description: "Selectors split: Safe\\Selectors and Abi\\Erc20Selectors, every constant checked against keccak256 by reflection; Abi\\Selectors gone"
    requirement: CHAIN-04
    verification:
      - kind: unit
        ref: "repos/safe_smart_accounts/tests/src/Unit/Abi/AbiDecoderTest.php#testSelectorsMatchKeccak (2 data sets), #testMixedSelectorsClassIsGone"
        status: pass
    human_judgment: false
  - id: D6
    description: "src/Rpc and src/Abi reference no Drupal or Safe code; the guard fails on a planted use line naming file:line"
    requirement: CHAIN-04
    verification:
      - kind: unit
        ref: "repos/safe_smart_accounts/tests/src/Unit/Rpc/RpcLayerIsolationTest.php -> 16 tests green; probe with a planted use line -> FAILURES naming src/Rpc/EthRpcClient.php:7"
        status: pass
    human_judgment: false
  - id: D7
    description: "No regression: localnodes_web3 DefaultNetworksTest and the whole safe_smart_accounts suite stay green; no kept form, controller or JS file changed"
    requirement: CHAIN-04
    verification:
      - kind: integration
        ref: "html/modules/custom/localnodes_platform/modules/localnodes_web3/tests/src/Kernel/DefaultNetworksTest.php -> OK (9 tests, 95 assertions)"
        status: pass
      - kind: other
        ref: "bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests -> OK (226 tests, 1186 assertions): 166 Unit + 43 NetworkRegistryTest + 17 HappyPathEndpointsTest"
        status: pass
    human_judgment: false

duration: 30min
completed: 2026-11-06
---

# Phase 21 Plan 38: RPC and ABI decoupled from Safe and Drupal config Summary

**EthRpcClient now reads any EVM chain from a plain `RpcEndpointInterface` (chain id plus URLs) with injected timeouts and a PSR logger; the only Drupal wiring is `EthRpcClientFactory`; Safe selectors moved to `Safe\Selectors`, ERC-20 ones to `Abi\Erc20Selectors`; a Unit guard keeps `src/Rpc` and `src/Abi` free of Drupal and Safe code (D-30).**

## Performance

- **Started:** 2026-11-06T08:12:47Z
- **Completed:** 2026-11-06T08:42:51Z (about 30 min, most of it Kernel test wall time)
- **Tasks:** 2 (Task 1 tracer, Task 2 auto; both TDD)
- **Files:** 14 in repos/safe_smart_accounts (6 created, 7 modified, 1 deleted as a rename), 5 plan files in fresh3

## Accomplishments

- `Rpc\RpcEndpointInterface` and the plain `Rpc\RpcEndpoint` value. `SafeNetworkInterface` extends the interface, so every registry entry still goes straight to the client.
- `EthRpcClient` has no `Drupal\Core`, config or entity import. Its constructor takes Guzzle, a PSR logger and the two timeouts as numbers.
- `Rpc\EthRpcClientFactory::create()` reads `rpc.timeout` / `rpc.connect_timeout` from `safe_smart_accounts.settings` with the 21-04 fallback rules (8 and 3 s). `services.yml` declares `logger.channel.safe_smart_accounts` and builds `safe_smart_accounts.eth_rpc_client` through the factory.
- The verified-chain cache is keyed by chain id and URL, not by a config entity id.
- `Safe\Selectors` and `Abi\Erc20Selectors` replace `Abi\Selectors`.
- `RpcLayerIsolationTest` guards the boundary; the planted-line probe shows it fires.
- Downstream plans 21-06, 21-08, 21-09, 21-13 and 21-34 now use the new names.

## Task Commits

repos/safe_smart_accounts (branch 21-real-reads):

1. **Task 1 RED:** `ff9d252` test: client takes a plain RPC endpoint; factory reads timeouts (21-38)
2. **Task 1 GREEN:** `77a1f10` refactor: EthRpcClient takes an RpcEndpoint and injected timeouts and logger (D-30, 21-38)
3. **Task 2 RED:** `3212aaf` test: Rpc/Abi layer isolation guard; selector split (21-38)
4. **Task 2 GREEN:** `c76d93a` refactor: Safe selectors next to the Safe readers, ERC-20 selectors stay generic (D-30, 21-38)

fresh3 (main):

- `e1119d2` docs(21): downstream plans follow the 21-38 names (D-30)
- the docs commit for this SUMMARY and the tdd-red artifacts (see the final report)

## TDD Gate Compliance

- **Task 1 RED** (`ff9d252`): Unit `EthRpcClientTest` -> exit 2, 50 tests, 37 errors and 12 failures, all "Class RpcEndpoint / EthRpcClientFactory not found" or the old constructor's TypeError (`tdd-red/21-38-task1-red-console.txt`). Kernel `--filter testContainer` -> 1 error: `assertInstanceOf()` on the missing `RpcEndpointInterface` (`tdd-red/21-38-task1-kernel-red-console.txt`). The two new Kernel cases (`testContainerClientDefaultsAndLogChannel`, `testContainerClientTimeoutsComeFromSettings`) passed on the old code too: they pin the service's behaviour across the refactor, so they are regression pins, not RED evidence.
- **Task 1 GREEN** (`77a1f10`): Unit OK (50 tests, 203 assertions); Kernel `NetworkRegistryTest` OK (43 tests, 393 assertions); `DefaultNetworksTest` OK (9 tests, 95 assertions). Tracer gate: the Unit `<verify>` was re-run on the committed tree before Task 2 (OK, 50/203). No source changed between the Kernel run and the commit; the Kernel suite was run again on the final tree (see Verification).
- **Task 2 RED** (`3212aaf`): Unit dir -> exit 2, 163 tests, 4 errors and 1 failure, all `Abi\Erc20Selectors` / `Safe\Selectors` not found or the old class still present (`tdd-red/21-38-task2-red-console.txt`). `RpcLayerIsolationTest` was green at birth (Task 1 had already cleaned `Rpc/`), which is why the probe below is the proof that it fires.
- **Task 2 GREEN** (`c76d93a`): Unit dir OK (166 tests, 437 assertions).
- **REFACTOR:** none needed.

## Verification

- `bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests/src/Unit` -> OK (166 tests, 437 assertions), after the probe restore.
- `bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests` -> OK (226 tests, 1186 assertions), on the final tree (166 Unit, 43 NetworkRegistryTest, 17 HappyPathEndpointsTest). This is the Task 2 `<verify>` Kernel half and the plan-level verification.
- Acceptance greps: `grep -c "Drupal\\Core\|SafeNetworkInterface\|configFactory" src/Rpc/EthRpcClient.php` = 0; `grep -c RpcEndpointInterface src/Entity/SafeNetworkInterface.php` = 3; `grep -c EthRpcClientFactory safe_smart_accounts.services.yml` = 1; `src/Abi/Selectors.php` gone; `grep -rn "Abi\\Selectors" src tests` empty; `grep -c "src/Abi/Selectors.php"` in 21-13 and 21-34 = 0 and 0.
- `git -C repos/safe_smart_accounts diff --stat 15626cb -- src/Controller src/Form js` is empty (the plan's `HEAD~4` is the same base: 4 commits).

### Isolation guard probe (rule 7)

After the Task 2 GREEN commit, `src/Rpc/EthRpcClient.php` was copied to the scratchpad, `use Drupal\Core\Config\ConfigFactoryInterface;` was inserted above the first `use`, and only `RpcLayerIsolationTest` was run: **FAILURES (16 tests, 1 failure)**, message `src/Rpc/EthRpcClient.php:7: Drupal\Core`. The file was restored from the copy and `git -C repos/safe_smart_accounts status --short` was empty. Full log: `tdd-red/21-38-task2-guard-probe-console.txt`. The test also carries a matcher self-test (14 planted samples: use, fully qualified, `\Drupal::`, group use, docblock, escaped string; one clean sample) and asserts the scan found `EthRpcClient.php` and `AbiDecoder.php`, so an empty scan can't read as green.

## Decisions Made

See `key-decisions` in the frontmatter. The two that go beyond the plan text: the constructor refuses non-positive or non-finite timeouts, and the guard also catches `\Drupal::` and group `use` statements.

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 2 - Missing guard] EthRpcClient refuses a timeout of 0 or less, NAN or INF**
- **Found during:** Task 1
- **Issue:** with timeouts now injected as numbers, a non-Drupal caller could pass 0, which Guzzle reads as "no timeout". Before, the settings fallback made that impossible.
- **Fix:** `\InvalidArgumentException` in the constructor; `testNonPositiveTimeoutIsRefused` (6 data sets). The factory also drops non-finite values. Service behaviour is unchanged.
- **Commit:** `77a1f10`

**2. [Rule 2 - Stricter guard] RpcLayerIsolationTest also flags `\Drupal::` and `use Drupal\safe_smart_accounts\{...}`**
- **Found during:** Task 2
- **Issue:** the plan's prefix list misses the static service locator and a group `use`, which hides the sub-namespace.
- **Fix:** two extra checks, each with a planted sample in the matcher self-test.
- **Commit:** `3212aaf`

**3. [Scope] Extra test cases beyond the plan's list**
- Task 1 adds `testSameUrlUnderOtherChainIdIsCheckedAgain` (T-21-38b: the new cache key is no weaker), `testSafeNetworkIsAcceptedAsEndpoint` (Unit), `testConstructorTimeoutsAreSent`, `testFactoryClientLogsToGivenLogger`, and two Kernel cases that pin the container service's 8/3 s defaults, settings timeouts and log channel. Task 2 adds `testMixedSelectorsClassIsGone`. They are all in files the plan lists. The RpcEndpoint cases sit in `EthRpcClientTest` (as the plan's behaviour block puts them), not in a separate test file.

**4. [Plan text] testSelectorsMatchKeccak is a data-provider test over the two classes**
- It reads every constant by reflection and requires the signature list to match the class's constants exactly, so a constant added without a signature fails. The old `assertCount(8)` becomes 4 + 4 through that exact-keys assertion.

**5. [Tooling] Slot check**
- The first four `run-phpunit.sh` calls (Task 1 RED Unit and Kernel, Task 1 GREEN Unit and the first Kernel start) used `docker ps --format '{{.Names}}' | grep -c phpunit`, which can't see the sidecar (its container name is random). From then on every call used the 21-VALIDATION.md check (`docker ps --no-trunc --format '{{.Command}}' | grep -c 'vendor/bin/phpunit'`, wait while >= 2); it counted 1 while my own Kernel run was up, so it sees the sidecar. At most two of my runs overlapped at any time.

No must_have was weakened. Every 21-04 and 21-05 assertion is kept; the only test-text changes to old cases are the helper (`network()` became `endpoint()`, and `testChainIdCallSkipsPreCheck` lost its unused `'base_sepolia'` id argument) and `testTimeoutsComeFromSettings`, which now goes through the factory and asserts the same 5/2 plus the fallback cases.

## Issues Encountered

- The machine load average was about 14 during the run; `NetworkRegistryTest` took 19 min 44 s and `DefaultNetworksTest` 7 min 59 s.
- The local Homebrew `php` is broken (missing libaspell), so linting used the DDEV web container and the PHPUnit runs.

## Deferred Items

- None for this plan. Phase 31 extraction note: `src/Abi` uses `Value\Address` (and brick/math, kornrunner/keccak), so the shared package needs `Value\Address` too; the guard deliberately allows `Value\`.

## Orchestrator Rules Followed

- `pin21.sh` ran and exited 0 before every commit, from the repo being committed in.
- Pathspec commits only (`git commit --only`, `git add` only for new files, `git rm` for the deleted selector file). No `git add -A`, stash, `--no-verify`, reset or blanket checkout.
- **Skipped under rule 3:** `state.advance-plan`, `state.update-progress`, `state.record-metric`, `state.add-decision`, `state.record-session`; STATE.md not touched.
- `roadmap update-plan-progress 21` changed only the Phase 21 row of the ROADMAP progress table (ROADMAP had no other uncommitted hunk when checked), committed with this SUMMARY.
- `requirements mark-complete CHAIN-04` was **not** run: CHAIN-04 also requires the CI gate (21-07, 21-26), so checking it off now would be false.
- `repos/siwe_login` and `docs/security/THREAT-MODEL.md` untouched; no push, tag or PR; no module reinstall, `drush en`/`pmu` or new DDEV stack.
- fresh3 commits sit on `main`; `.planning/config.json` has `git.allow_default_branch_commits: true`, and the orchestrator directed pathspec commits there.

## Threat Surface

- T-21-38a (refactor drops the chain check or allow-list): every 21-04 case kept with unchanged assertions; green.
- T-21-38b (cache key without network id): the key is chain id + URL; `testSameUrlUnderOtherChainIdIsCheckedAgain` shows a URL is re-checked under another chain id.
- No new endpoint, auth path or schema change. The new `logger.channel.safe_smart_accounts` service logs the same host-and-class-only warning as before.

## Next Phase Readiness

21-06 can type-hint `EthRpcClientInterface` and pass a `SafeNetworkInterface` (or an `RpcEndpoint`) to `call()`, using `Safe\Selectors` for the Safe reads and `Abi\Erc20Selectors` for token reads (21-09).

## Self-Check: PASSED

- All six created code files and the guard-probe log exist.
- Commits ff9d252, 77a1f10, 3212aaf, c76d93a are ancestors of repos/safe_smart_accounts HEAD; e1119d2 is an ancestor of fresh3 HEAD.
