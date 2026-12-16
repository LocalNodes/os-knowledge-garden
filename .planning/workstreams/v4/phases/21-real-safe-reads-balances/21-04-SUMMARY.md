---
phase: 21-real-safe-reads-balances
plan: 04
subsystem: safe_smart_accounts
tags: [json-rpc, guzzle, abi, eip-55, brick-math, kornrunner-keccak, tdd, phpunit-unit]

requires:
  - phase: 21-real-safe-reads-balances
    provides: "21-01: branch 21-real-reads and the Guzzle MockHandler pattern; 21-33: brick/math and kornrunner/keccak declared in the module composer.json"
provides:
  - "Entity\\SafeNetworkInterface: getChainId, getRpcUrls, isTestnet, getExplorer, getNativeCurrency, getTokens, getContracts, getWeight (21-05 implements it)"
  - "Rpc\\EthRpcClientInterface + final Rpc\\EthRpcClient (ALLOWED_METHODS: eth_chainId, eth_call, eth_getBalance, eth_getCode, eth_getTransactionReceipt)"
  - "Rpc\\RpcException (abstract, getHost) with RpcTransportException (getCause), RpcRemoteException (getRpcCode, getRpcMessage), RpcChainMismatchException (getExpected, getActual)"
  - "Abi\\AbiDecoder: words, uint, quantity, address, addressArray, string, uintResult; Abi\\AbiEncoder::call; Abi\\Selectors (8 constants); AbiException, NotAContractException"
  - "Value\\Address: isValidFormat, checksum, hasValidChecksum, equals, short"
  - "19 canned JSON-RPC responses in tests/fixtures/rpc (captured 2026-11-05) with capture.sh and a provenance README"
affects: [21-05, 21-06, 21-08, 21-09, 21-13, 21-34, 21-37, every later plan that reads chain state]

actuals:
  tokens: 21600      # chars/4 over git diff d6add54..98bdb7d in repos/safe_smart_accounts (86461 chars)
  tasks: 2
  commits: 4         # MEASURED in repos/safe_smart_accounts: git rev-list --count d6add54..HEAD
plan_head_before: d6add54d713907e42ba5bd2c825e2b0178649e0b   # repos/safe_smart_accounts (the code repo); fresh3 gets only the docs commit
plan_head_after: 98bdb7d350725f02e03fae474da47bdea50717eb    # repos/safe_smart_accounts 21-real-reads

tech-stack:
  added: []
  patterns:
    - "Every chain read goes EthRpcClient::call(network, method, params): URLs from the network in order, first usable answer wins, failures only as typed RpcException"
    - "Unit tests on a Guzzle MockHandler + Middleware::history client; bodies loaded from tests/fixtures/rpc via dirname(__DIR__, 3); RPC URLs on the .invalid TLD with a fake key in the path, so a leak of the path fails the test"
    - "Hex decoding is strict: BigInteger::fromBase on the hex without 0x, comparisons with isEqualTo/isGreaterThan before any toInt()"

key-files:
  created:
    - repos/safe_smart_accounts/src/Entity/SafeNetworkInterface.php
    - repos/safe_smart_accounts/src/Rpc/EthRpcClientInterface.php
    - repos/safe_smart_accounts/src/Rpc/EthRpcClient.php
    - repos/safe_smart_accounts/src/Rpc/RpcException.php
    - repos/safe_smart_accounts/src/Rpc/RpcTransportException.php
    - repos/safe_smart_accounts/src/Rpc/RpcRemoteException.php
    - repos/safe_smart_accounts/src/Rpc/RpcChainMismatchException.php
    - repos/safe_smart_accounts/src/Abi/AbiDecoder.php
    - repos/safe_smart_accounts/src/Abi/AbiEncoder.php
    - repos/safe_smart_accounts/src/Abi/Selectors.php
    - repos/safe_smart_accounts/src/Abi/AbiException.php
    - repos/safe_smart_accounts/src/Abi/NotAContractException.php
    - repos/safe_smart_accounts/src/Value/Address.php
    - repos/safe_smart_accounts/tests/fixtures/rpc/README.md
    - repos/safe_smart_accounts/tests/fixtures/rpc/capture.sh
    - repos/safe_smart_accounts/tests/fixtures/rpc/*.json (19 files)
    - repos/safe_smart_accounts/tests/src/Unit/Rpc/EthRpcClientTest.php
    - repos/safe_smart_accounts/tests/src/Unit/Abi/AbiDecoderTest.php
    - repos/safe_smart_accounts/tests/src/Unit/Value/AddressTest.php
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/tdd-red/21-04-task1-red.{json,xml} + -console.txt
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/tdd-red/21-04-task2-abi-red.{json,xml} + -console.txt
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/tdd-red/21-04-task2-address-red.{json,xml} + -console.txt
  modified: []

key-decisions:
  - "A chain id mismatch is thrown at once (RpcChainMismatchException), not skipped to the next URL: a wrong-chain URL in the registry is a misconfiguration that must be seen, and no read is ever sent to it"
  - "An eth_chainId answer that isn't a QUANTITY (for example \"0x\") is a malformed body: RpcTransportException, try the next URL"
  - "A result that arrives on a non-2xx status without an error object is not trusted: RpcTransportException, try the next URL. An error object is RpcRemoteException on any status"
  - "The Guzzle exception is not chained as previous (its message carries the full URL); RpcTransportException keeps only its class name (getCause). Exception messages and log context carry the host only (T-21-09)"
  - "Transport failures and chain mismatches log a warning (host, method, exception class, cause class); remote errors are not logged here, the caller decides"
  - "The remote error message is kept as getRpcMessage(), control characters replaced and capped at 200 bytes; it is untrusted text and is not part of getMessage()"
  - "Params must be a list (array_is_list); a map is InvalidArgumentException"
  - "Address::checksum refuses mixed-case input with a wrong checksum (a likely typo) instead of silently re-casing it; AbiEncoder::call refuses it too"
  - "AbiDecoder::string checks offset 32, length <= maxBytes, the exact word count, zero padding, UTF-8 and \\p{Cc}; a zero-length string decodes to '' (callers decide whether that is usable)"
  - "Fixture names the plan left open: safe-{sepolia,base}-{getowners,getthreshold,nonce,version}.json; getcode-safe is the Base Safe; usdc-sepolia-balanceof is balanceOf(Sepolia Safe). All recorded in the fixture README"

patterns-established:
  - "Consumers type-hint EthRpcClientInterface, never the final class, so 21-08's fixture module can decorate it"
  - "A test that needs a chain answer loads it from tests/fixtures/rpc; re-capturing means updating README hashes and the asserting tests together"

requirements-completed: [CHAIN-01]

coverage:
  - id: D1
    description: "EthRpcClient returns the JSON-RPC result or throws a typed RpcException, never a default: chain check then read, remote errors on HTTP 200 and 500 without trying the next URL, ordered fallback after a transport failure, malformed bodies and non-2xx results move on, all-fail throws the last host's RpcTransportException, empty URL list throws with host ''"
    requirement: CHAIN-01
    verification:
      - kind: unit
        ref: "repos/safe_smart_accounts/tests/src/Unit/Rpc/EthRpcClientTest.php#testReadsSafeThresholdThroughChainCheck"
        status: pass
      - kind: unit
        ref: "repos/safe_smart_accounts/tests/src/Unit/Rpc/EthRpcClientTest.php#testRemoteErrorOnHttp200IsThrownWithoutTryingNextUrl"
        status: pass
      - kind: unit
        ref: "repos/safe_smart_accounts/tests/src/Unit/Rpc/EthRpcClientTest.php#testTransportFailureFallsBackToNextUrlInOrder"
        status: pass
      - kind: other
        ref: "bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests/src/Unit/Rpc/EthRpcClientTest.php -> OK (24 tests, 103 assertions)"
        status: pass
    human_judgment: false
  - id: D2
    description: "Chain id checked once per URL against the network's chain_id (memoized per network id + URL); a Base URL on a Sepolia network throws RpcChainMismatchException(11155111, 84532)"
    requirement: CHAIN-01
    verification:
      - kind: unit
        ref: "repos/safe_smart_accounts/tests/src/Unit/Rpc/EthRpcClientTest.php#testChainMismatchIsThrown"
        status: pass
      - kind: unit
        ref: "repos/safe_smart_accounts/tests/src/Unit/Rpc/EthRpcClientTest.php#testChainIdIsCheckedOncePerUrl"
        status: pass
    human_judgment: false
  - id: D3
    description: "Only the five read methods are sent; send, sign and unlisted methods throw InvalidArgumentException before any request (prohibition P2)"
    requirement: CHAIN-01
    verification:
      - kind: unit
        ref: "repos/safe_smart_accounts/tests/src/Unit/Rpc/EthRpcClientTest.php#testSendAndSignMethodsAreRefusedBeforeAnyRequest (7 data sets)"
        status: pass
      - kind: unit
        ref: "repos/safe_smart_accounts/tests/src/Unit/Rpc/EthRpcClientTest.php#testAllowedMethodsAreTheFiveReads"
        status: pass
    human_judgment: false
  - id: D4
    description: "Logs and exception messages carry the host and exception class only, never the URL path where a provider key may sit"
    requirement: CHAIN-01
    verification:
      - kind: unit
        ref: "repos/safe_smart_accounts/tests/src/Unit/Rpc/EthRpcClientTest.php#testWarningLogsHostAndClassOnly"
        status: pass
      - kind: unit
        ref: "repos/safe_smart_accounts/tests/src/Unit/Rpc/EthRpcClientTest.php#testMalformedBodyOnEveryUrlThrowsTransportNamingLastHost"
        status: pass
    human_judgment: false
  - id: D5
    description: "Strict ABI decoding: \"0x\" is NotAContractException (never zero or an empty owner list); misaligned, dirty, oversized, wrong-offset and control-character data throw AbiException; QUANTITY 0x0 is a real zero, bare 0x is malformed, 64 f's is exactly 2^256-1; real Base owners decode to EIP-55; VERSION decodes to 1.4.1"
    requirement: CHAIN-01
    verification:
      - kind: other
        ref: "bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests/src/Unit/Abi -> OK (43 tests, 109 assertions)"
        status: pass
      - kind: other
        ref: "mutation-style reason check: each bad addressArray/string/words/quantity/encoder data set printed the intended AbiException message (one per check), run in the webserver image"
        status: pass
      - kind: other
        ref: "! grep -nE \"hexdec\\(|\\(float\\)|floatval\\(\" repos/safe_smart_accounts/src/Abi repos/safe_smart_accounts/src/Value -r -> no lines"
        status: pass
    human_judgment: false
  - id: D6
    description: "Address gives EIP-55 output (both real Base owners and the 8 EIP-55 spec vectors), refuses a wrong mixed-case checksum, validates format and gives the short form 0x3dd5…b337"
    requirement: CHAIN-01
    verification:
      - kind: other
        ref: "bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests/src/Unit/Value/AddressTest.php -> OK (25 tests, 42 assertions)"
        status: pass
    human_judgment: false
  - id: D7
    description: "Every automated test runs on canned responses: 19 fixtures captured live once (read-only eth_* calls, HTTP 200 each) with source, method, params, date and hash in the README"
    requirement: CHAIN-01
    verification:
      - kind: other
        ref: "ls repos/safe_smart_accounts/tests/fixtures/rpc/*.json | wc -l -> 19 (>= 14); README contains 2026-11-05"
        status: pass
    human_judgment: false

duration: 10min
completed: 2026-11-05
status: complete
---

# Phase 21 Plan 04: EthRpcClient, strict ABI decoding and EIP-55 addresses Summary

**safe_smart_accounts now has one server-side JSON-RPC read path. `EthRpcClient` tries a network's RPC URLs in order and checks each one's `eth_chainId` first. It returns the raw result or throws a typed `RpcException`, never a default. `AbiDecoder` treats an `eth_call` result of `0x` as "no contract", never as zero. `Value\Address` gives EIP-55 checksums with kornrunner/keccak. Every test runs on 19 canned responses captured from the Pocket Sepolia and Base Sepolia endpoints.**

## Performance

- **Duration:** about 10 min
- **Started:** 2026-11-05T13:46:54Z
- **Completed:** 2026-11-05T13:57:03Z
- **Tasks:** 2 of 2 (Task 1 tracer, Task 2 auto; both TDD)
- **Files:** 37 created in repos/safe_smart_accounts (13 src, 3 tests, 21 fixture files); 9 RED evidence files in fresh3

## Accomplishments

- **Fixtures.** `capture.sh` was run once from the host. It made 19 read-only calls, each answered with HTTP 200. Each response body is saved as one `.json` file. The README records the host, method, params, result, capture date and SHA-256 prefix for each file. The captures confirmed the research facts: the EOA's `eth_getCode` is exactly `0x`, and USDC's `getOwners` revert is an error object on HTTP 200.
- **EthRpcClient.**
  - Request options: `http_errors` FALSE, `allow_redirects` FALSE and `Accept: application/json`. The timeout and connect timeout come from `safe_smart_accounts.settings:rpc.*`, falling back to 8 s and 3 s.
  - Errors: only Guzzle `TransferException` is caught. An `error` key is thrown at once as `RpcRemoteException`, on any HTTP status. A body with neither `result` nor `error`, a non-JSON body, or a result on a non-2xx status goes to the next URL. When every URL fails, the last `RpcTransportException` is thrown. A `NULL` result (an unknown receipt) is returned as a real answer.
  - Chain check: before the first read from a URL, its `eth_chainId` is compared with the network's chain id. A match is memoized per network id and URL.
  - Method allowlist: only the five read methods can be sent.
  - Logging: warnings carry the host, method, exception class and cause class, never the URL path.
- **AbiDecoder / AbiEncoder / Selectors.**
  - Decoding is strict: `words`, `uint`, `quantity`, `address` (refuses a dirty top 12 bytes), `addressArray` (offset 32, length 1 to max, exact word count) and `string` (byte cap, zero padding, UTF-8, no control characters).
  - The encoder adds left-padded lowercase address words to the selector.
  - The eight selectors are checked against keccak256 in the test.
- **Address.** Format check, EIP-55 checksum (both real Base owners and the EIP-55 spec vectors), refusal of a wrong mixed-case checksum, `equals` and `short`.
- **Unchanged.** Nothing outside the new files changed. The classes are not wired into `services.yml` yet. `git diff --stat origin/1.0.x -- src/Controller src/Form src/Service js` is empty.

## Task Commits

All in repos/safe_smart_accounts, branch `21-real-reads`. Not pushed, no tag (D-10).

1. **Task 1 RED:** `a50b4ba` test: EthRpcClient cases (21-04) (fixtures + EthRpcClientTest)
2. **Task 1 GREEN:** `93a49a4` feat: EthRpcClient, the one JSON-RPC read path (CHAIN-01, 21-04)
3. **Task 2 RED:** `94e3d44` test: ABI decoder and EIP-55 cases (21-04)
4. **Task 2 GREEN:** `98bdb7d` feat: strict ABI decoding and EIP-55 addresses (21-04)

No REFACTOR commit. The phpcs fixes went into each GREEN commit.

## TDD Gate Compliance

Each RED was recorded from the real run with `--log-junit` and checked with `gsd-tools check tdd-red-evidence`. Every record returned `RED_EVIDENCE_OK` (`target_test_failed`) before any production edit. The records, JUnit XML and console output are in `tdd-red/`.

| Task | RED target | What failed | Semantic assessment |
|------|-----------|-------------|---------------------|
| 1 | `EthRpcClientTest#testReadsSafeThresholdThroughChainCheck` | 24 of 24, all `<error>`: Class `EthRpcClient` not found | Every case died at `new EthRpcClient(...)`, the first line of each test, because the class didn't exist yet. That is the RED the plan names. The fixtures loaded: 35 `assertIsString` checks passed first. There was no syntax, fixture or unrelated failure. |
| 2 (decoder) | `AbiDecoderTest#testAddressArrayDecodesBaseOwners` | 34 of 40: 21 failures (`expectException` got "undefined method"), 13 errors (undefined methods, missing Selectors/AbiEncoder, one data provider failing on the missing Selectors class) | The 6 passing tests cover `quantity()`. Task 1 built it on purpose, because the chain check needs it. Every new case failed only because the planned API was missing. |
| 2 (address) | `AddressTest#testChecksumOfRealOwners` | 25 of 25: 23 errors, 2 failures, all from Class `Address` not found | The planned class was missing. There was no other cause. |

The plan's commit messages (`test: … (21-04)` / `feat: … (21-04)`) follow the module repo's convention, as 21-33's did, so the gate grep for `^test\(21-04\):` will not match. RED came before GREEN in both tasks: `a50b4ba` before `93a49a4`, and `94e3d44` before `98bdb7d`.

**Tracer gate (Task 1):** the task has no `gate` attribute, auto mode is off, `human_verify_mode` is the default end-of-phase, and the verify is automated only. `bash scripts/run-phpunit.sh …/EthRpcClientTest.php` was re-run on the final content (OK, 24 tests), so the plan moved on to Task 2 with no checkpoint.

## Verification

| Check | Result |
|-------|--------|
| `bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests/src/Unit/Rpc/EthRpcClientTest.php` | OK (24 tests, 103 assertions), exit 0 (≥ 9 required) |
| `bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests/src/Unit/Abi` | OK (43 tests, 109 assertions), exit 0 |
| `bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests/src/Unit/Value/AddressTest.php` | OK (25 tests, 42 assertions), exit 0 (Abi + Address: 68 ≥ 14) |
| `bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests` (plan verification: Unit + 21-01 Kernel) | OK (139 tests, 669 assertions), exit 0 |
| `grep -c "'http_errors' => FALSE"` / `"'allow_redirects' => FALSE"` in EthRpcClient.php | 1 / 1 |
| `ls repos/safe_smart_accounts/tests/fixtures/rpc/*.json \| wc -l` | 19 (≥ 14) |
| `grep -c "NotAContractException" src/Abi/AbiDecoder.php` | 6 (≥ 1) |
| `! grep -nE "hexdec\(\|\(float\)\|floatval\(" src/Abi src/Value -r` | no lines. It runs as `grep -E`, so BSD grep reads the alternation as intended and no adjustment was needed |
| `git -C repos/safe_smart_accounts diff --stat origin/1.0.x -- src/Controller src/Form src/Service js` | empty |
| `phpcs --standard=Drupal,DrupalPractice` on every new src and test file (webserver image) | clean, exit 0 |

Every PHPUnit run had the slot check in the same shell call (it counted 0 or 1, under the cap of 2), and each run named one path.

## Decisions Made

See key-decisions in the frontmatter. The main ones:
- A chain mismatch throws at once and is not skipped, so a misconfigured registry URL is visible.
- The Guzzle exception is never chained into ours (its message holds the full URL), so the URL path can't reach a log through `getPrevious()`.

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 3 - Blocking] AbiException and NotAContractException were created in Task 1, not Task 2**
- **Found during:** Task 1 GREEN
- **Issue:** Task 1's chain check calls `AbiDecoder::quantity()`, which must throw `AbiException`. `uintResult()` must throw `NotAContractException` on `0x`. Both files were listed under Task 2.
- **Fix:** both one-screen declarations shipped in the Task 1 GREEN commit. Task 2 used them unchanged.
- **Commit:** 93a49a4

**2. [Rule 1 - Bug] RpcTransportException didn't pass its host to the parent constructor**
- **Found during:** Task 1 GREEN (first run: 7 ArgumentCountError)
- **Fix:** pass `$host` to `RpcException::__construct`. The re-run was green.
- **Commit:** 93a49a4

**3. [Rule 2 - Missing critical] Hardening beyond the plan's list**
- Results on a non-2xx status are not trusted, and params must be a list.
- The remote message is cleaned of control characters and capped.
- The Guzzle cause is kept as a class name only, not chained.
- A huge `eth_chainId` doesn't overflow `toInt()`.
- `addressArray`/`string` compare with `isEqualTo`/`isGreaterThan` before any `toInt()`, so a 2^200 offset or a 2^255 length is an `AbiException`, not brick's `IntegerOverflowException`. The test data sets prove both cases.
- **Commits:** 93a49a4, 98bdb7d

**4. [Scope addition] Extra tests**
- EIP-55 spec vectors, selectors checked against keccak256, a NULL result, an undecodable chain id, timeouts from settings, chain-id memoization, the `eth_chainId` call itself skipping the pre-check, and encoder refusals.
- Each pins behavior and none changes the public contract.

**Total deviations:** 3 auto-fixed (1 Rule 3, 1 Rule 1, 1 Rule 2) plus 1 scope addition. **Impact:** the public contract matches the plan's interfaces block. The only file-list change is moving two exception files from Task 2 to Task 1.

## Issues Encountered

- phpcs flagged a test method name with an "A" single-letter word (`testParamsMustBeAList`, `testEmptyResultIsNotAContract`) as not lowerCamel, plus a doc-comment parameter name and one 81-character line. These were renamed or fixed before each GREEN commit.
- Host `php -l` is unavailable (Homebrew libaspell, as noted in 21-33). Syntax was proven by the PHPUnit and phpcs runs in the webserver image.

## Orchestrator Rules Honored

- STATE.md was not edited and no `state.*` verb was run. The workflow's advance-plan, update-progress, record-metric, add-decision and record-session steps were skipped on purpose.
- `requirements.ready-ids` reports CHAIN-01 as blocked, because sibling plans that declare it have no SUMMARY yet. So `requirements.mark-complete` was not run, and REQUIREMENTS.md was not touched.
- Nothing under repos/siwe_login was modified. ContractWalletDetector was read only. Nothing was pushed or tagged, and DDEV was not touched.
- Live RPC: only read-only `eth_chainId`, `eth_call`, `eth_getCode` and `eth_getBalance` calls, with no key.
- fresh3 files were committed by explicit pathspec only. For ROADMAP.md, only the Phase 21 hunk was committed.

## User Setup Required

None.

## Next Phase Readiness

21-05 (next in the safe_smart_accounts order) implements `SafeNetworkInterface` as the registry config entity. It also registers `EthRpcClient` as a service, and must type-hint `EthRpcClientInterface`. The `rpc:` settings block ships in 21-11; until then the client uses 8 s and 3 s.

---
*Phase: 21-real-safe-reads-balances*
*Completed: 2026-11-05*

## Self-Check: PASSED

- FOUND: all 18 named src, test and fixture-doc files in repos/safe_smart_accounts, plus 19 fixture JSON files
- FOUND: a50b4ba, 93a49a4, 94e3d44 and 98bdb7d are ancestors of repos/safe_smart_accounts HEAD (21-real-reads); origin/1.0.x is still 9cb8e81, and the module working tree is clean
- FOUND: fresh3 docs commits 3b25333 (SUMMARY + RED evidence) and 5267545 (ROADMAP Phase 21 hunk only; the 19-12 hunk was left unstaged)
- Acceptance re-run: `'http_errors' => FALSE` 1, `'allow_redirects' => FALSE` 1, 19 fixtures, EthRpcClientTest 24 passing, Abi + Address 68 passing, NotAContractException count 6, float grep clean, full module suite 139 passing
