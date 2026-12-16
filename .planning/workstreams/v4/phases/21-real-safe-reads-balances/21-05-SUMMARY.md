---
phase: 21-real-safe-reads-balances
plan: 05
subsystem: safe_smart_accounts
tags: [network-registry, config-entity, drupal, config-schema, settings-override, tdd, phpunit-kernel]

requires:
  - phase: 21-real-safe-reads-balances
    provides: "21-04: SafeNetworkInterface, EthRpcClient, Value\\Address; 21-01: SafeKernelTestBase with the empty-by-default MockHandler http_client"
provides:
  - "Entity\\SafeNetwork: safe_network config entity (config names safe_smart_accounts.network.<id>), CONTRACT_SLOTS (nine slots), MAX_ID_LENGTH 20, preSave() validation"
  - "Config schema safe_smart_accounts.network.*"
  - "Network\\NetworkRegistry (service safe_smart_accounts.network_registry): load, loadAll (weight, label, id), forAccount, static allowedValues, jsSettings, explorerAddressUrl, explorerTxUrl, cacheTags"
  - "Service safe_smart_accounts.eth_rpc_client (EthRpcClient on @http_client, @config.factory, @logger.factory)"
  - "Kernel NetworkRegistryTest (41 tests)"
affects: [21-06, 21-07, 21-08, 21-11, 21-18, 21-22, every later plan that reads a network or chain]

actuals:
  tokens: 10640      # chars/4 over git diff 98bdb7d..dacb3ad in repos/safe_smart_accounts (42547 chars)
  tasks: 3
  commits: 6         # MEASURED in repos/safe_smart_accounts: git rev-list --count 98bdb7d..HEAD
plan_head_before: 98bdb7d350725f02e03fae474da47bdea50717eb   # repos/safe_smart_accounts (the code repo); fresh3 gets only the docs commits
plan_head_after: dacb3ad8bd04de2e465090ff1c02b1b4cbb5a4f2    # repos/safe_smart_accounts 21-real-reads

tech-stack:
  added: []
  patterns:
    - "Registry entries are safe_network config entities; every rule is enforced in SafeNetwork::preSave() because contrib Kernel tests and real saves do not enforce schema constraints"
    - "A refusal is \\InvalidArgumentException('safe_network <id>: <field> <reason>.'); tests match the field with expectExceptionMessageMatches"
    - "Registry-derived output carries NetworkRegistry::cacheTags() (config:safe_network_list)"
    - "NetworkRegistryTest::createNetwork() saves a fully valid default entry with overrides, so each case changes one field"

key-files:
  created:
    - repos/safe_smart_accounts/src/Entity/SafeNetwork.php
    - repos/safe_smart_accounts/src/Network/NetworkRegistry.php
    - repos/safe_smart_accounts/tests/src/Kernel/NetworkRegistryTest.php
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/tdd-red/21-05-task{1,2,3}-red.{json,xml} + -console.txt
  modified:
    - repos/safe_smart_accounts/config/schema/safe_smart_accounts.schema.yml
    - repos/safe_smart_accounts/safe_smart_accounts.services.yml

key-decisions:
  - "A1 confirmed: a settings.php style $GLOBALS['config']['safe_smart_accounts.network.<id>']['rpc_urls'] override reaches an entry loaded through storage, and EthRpcClient then sends to the override host. No code was needed for it; it is core behaviour, now pinned by a test"
  - "Validation also refuses an empty label, a partially filled explorer (a name is required once URLs are set), duplicate token addresses, unknown keys in explorer/native_currency/tokens/contracts and non-string values; https is checked on the explorer templates too (placeholder substituted before parsing)"
  - "Token and contract addresses must pass Address::hasValidChecksum as well as the format check, so a mistyped mixed-case address is refused"
  - "preSave() stores all nine contract slots ('' when unset), so saved config always has the fixed shape"
  - "Loopback hosts for plain http: localhost, 127.0.0.1, [::1] / ::1; 'localhost.evil.invalid' is refused"
  - "NetworkRegistry is not final (no interface was planned, and later Unit tests may need to mock it); EthRpcClient stays final behind its interface"
  - "allowedValues() uses \\Drupal::service(), because an allowed_values_function callback is static; this is the one exception to the module's constructor-injection rule"
  - "jsSettings() sends no RPC URLs and no contract addresses to the browser"
  - "The SafeConfiguration schema item in deferred-items.md stays deferred: it touches SafeKernelTestBase and is outside this plan's tasks"

patterns-established:
  - "Plans that need a network call NetworkRegistry (load/forAccount) and handle NULL; nothing guesses a default network"
  - "A test that needs a network saves one in the test; the module ships none"

requirements-completed: [CHAIN-04]

coverage:
  - id: D1
    description: "safe_network config entity (safe_smart_accounts.network.<id>) with chain_id, is_testnet, rpc_urls, explorer, native_currency, tokens, nine contract slots and weight; a saved entry passes strict config schema and loads through NetworkRegistry::load"
    requirement: CHAIN-04
    verification:
      - kind: integration
        ref: "repos/safe_smart_accounts/tests/src/Kernel/NetworkRegistryTest.php#testSavedEntryLoadsThroughRegistry"
        status: pass
      - kind: integration
        ref: "repos/safe_smart_accounts/tests/src/Kernel/NetworkRegistryTest.php#testSavedEntryMatchesStrictSchema"
        status: pass
    human_judgment: false
  - id: D2
    description: "The module ships zero registry entries; an empty registry gives loadAll() [], load() NULL, allowedValues() [], jsSettings() ['networks' => []]"
    requirement: CHAIN-04
    verification:
      - kind: integration
        ref: "repos/safe_smart_accounts/tests/src/Kernel/NetworkRegistryTest.php#testEmptyRegistryLoadsNothing"
        status: pass
      - kind: other
        ref: "ls repos/safe_smart_accounts/config/install/ | grep -c 'network\\.' -> 0"
        status: pass
    human_judgment: false
  - id: D3
    description: "Container-built safe_smart_accounts.eth_rpc_client reads eth_chainId through an entry's rpc_urls (one request, to rpc-a.invalid)"
    requirement: CHAIN-04
    verification:
      - kind: integration
        ref: "repos/safe_smart_accounts/tests/src/Kernel/NetworkRegistryTest.php#testContainerClientReadsChainIdThroughEntryRpcUrl"
        status: pass
    human_judgment: false
  - id: D4
    description: "Bad entries are refused on save: id over 20 or off ^[a-z0-9_]+$, duplicate or non-positive chain_id, empty or non-https rpc_urls (loopback http allowed), explorer without {address}/{hash} or not https, bad token or contract addresses, unknown slots, native_currency decimals outside 0-77"
    requirement: CHAIN-04
    verification:
      - kind: integration
        ref: "repos/safe_smart_accounts/tests/src/Kernel/NetworkRegistryTest.php (testBadIdIsRefused x3, testDuplicateChainIdIsRefused, testNonPositiveChainIdIsRefused, testBadRpcUrlsAreRefused x5, testBadExplorerIsRefused x4, testBadTokenIsRefused x4, testBadContractIsRefused x2, testBadNativeCurrencyIsRefused x4)"
        status: pass
      - kind: integration
        ref: "repos/safe_smart_accounts/tests/src/Kernel/NetworkRegistryTest.php (testValidIdsSave, testLoopbackHttpRpcUrlsSave, testEmptyExplorerSaves, testValidTokensAndContractsSave, testNativeCurrencyWithEighteenDecimalsSaves)"
        status: pass
    human_judgment: false
  - id: D5
    description: "loadAll() and allowedValues() list by weight, then label, then id, the same on every call"
    requirement: CHAIN-04
    verification:
      - kind: integration
        ref: "repos/safe_smart_accounts/tests/src/Kernel/NetworkRegistryTest.php#testLoadAllOrdersByWeightThenLabelThenId"
        status: pass
      - kind: integration
        ref: "repos/safe_smart_accounts/tests/src/Kernel/NetworkRegistryTest.php#testAllowedValuesFollowRegistryOrder"
        status: pass
    human_judgment: false
  - id: D6
    description: "A settings.php $config override of rpc_urls reaches a freshly loaded entry and the client request (A1); stored config unchanged"
    requirement: CHAIN-04
    verification:
      - kind: integration
        ref: "repos/safe_smart_accounts/tests/src/Kernel/NetworkRegistryTest.php#testSettingsOverrideReachesEntryAndClient"
        status: pass
    human_judgment: false
  - id: D7
    description: "jsSettings() shape, explorer links that substitute only well-formed arguments, forAccount() NULL for an unknown network value, cacheTags() = config:safe_network_list"
    requirement: CHAIN-04
    verification:
      - kind: integration
        ref: "repos/safe_smart_accounts/tests/src/Kernel/NetworkRegistryTest.php (testJsSettings, testExplorerAddressUrl, testExplorerTxUrl, testForAccount, testCacheTags)"
        status: pass
    human_judgment: false
  - id: D8
    description: "No regression: the whole module suite, including the 21-01 HappyPathEndpointsTest, stays green; no kept form, controller or JS changed"
    verification:
      - kind: other
        ref: "bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests -> OK (180 tests, 1036 assertions)"
        status: pass
      - kind: other
        ref: "git -C repos/safe_smart_accounts diff --stat origin/1.0.x -- src/Controller src/Form js -> empty"
        status: pass
    human_judgment: false

duration: 14min
completed: 2026-11-05
status: complete
---

# Phase 21 Plan 05: safe_network registry Summary

**safe_smart_accounts now has a network registry. Each network is a `safe_network` config entity (`safe_smart_accounts.network.<id>`) holding its chain id, RPC URLs, explorer templates, native currency, tokens and nine contract slots. `SafeNetwork::preSave()` refuses a bad entry whichever way it arrives. `NetworkRegistry` loads entries in a stable order and feeds the network field, the JS and the explorer links. The container's `safe_smart_accounts.eth_rpc_client` reads a chain through an entry's URLs. The module ships no entries.**

## Performance

- **Duration:** about 14 min
- **Started:** 2026-11-05T14:06:43Z
- **Completed:** 2026-11-05T14:20:25Z
- **Tasks:** 3 of 3 (Task 1 tracer, Tasks 2 and 3 auto; all TDD)
- **Files:** 3 created and 2 modified in repos/safe_smart_accounts; 9 RED evidence files in fresh3

## Accomplishments

- **SafeNetwork.** Config entity with `config_prefix = "network"`, `admin_permission` "administer safe smart accounts", and entity keys id, label, uuid and weight. Its typed properties default to empty values (0, FALSE, []), with no network data. Getters always return the fixed shapes: three explorer keys, three currency keys and all nine contract slots. `CONTRACT_SLOTS` names the slots: safe_singleton, safe_l2_singleton, safe_proxy_factory, fallback_handler, reality, hats, eas, arbitrator, daostar.
- **Validation in preSave().** The checks run in the plan's order: id, then chain_id (positive, and unique with the entry itself excluded), then rpc_urls, explorer, tokens, contracts and native_currency. A non-empty label check sits between id and chain_id. Each refusal reads `safe_network <id>: <field> …`. The id in the message is made safe for one line, so a bad id with a newline can't split it. RPC URLs must be https, and plain http is allowed only to localhost, 127.0.0.1 and ::1. Explorer templates follow the same rule once their placeholder is filled in.
- **NetworkRegistry.**
  - `load` and `forAccount` return NULL for an unknown id, including the legacy 'sepolia' value.
  - `loadAll` sorts by weight, then label (natural, case-insensitive), then id.
  - `allowedValues` is a static `allowed_values_function` callback. It sets `$cacheable = TRUE`.
  - `jsSettings` gives `{networks: {id: {chainId, label, isTestnet, nativeSymbol, explorer: {name, addressUrl, txUrl}}}}`. Explorer templates stay as templates, and RPC URLs and contract addresses are never sent.
  - The explorer link helpers fill in only a 0x+40 or 0x+64 hex argument.
  - `cacheTags()` returns `config:safe_network_list`.
- **Services.** `safe_smart_accounts.network_registry` (`@entity_type.manager`) and `safe_smart_accounts.eth_rpc_client` (`@http_client`, `@config.factory`, `@logger.factory`).
- **A1 confirmed.** A settings.php override reaches an entry loaded through storage. In the test, a "fresh load" means resetting the entity storage cache and the config factory entry, as a new request would. The client's request then goes to the override host. The stored config is unchanged.

## Task Commits

All in repos/safe_smart_accounts, branch `21-real-reads`. Not pushed, no tag (D-10).

1. **Task 1 RED:** `f4ecfcc` test: registry → client tracer (21-05)
2. **Task 1 GREEN:** `e6bdd1f` feat: safe_network registry and eth_rpc_client service (CHAIN-04, 21-05)
3. **Task 2 RED:** `53f0602` test: registry entry validation and order cases (21-05)
4. **Task 2 GREEN:** `6602c25` feat: registry entry validation and order (CHAIN-04, 21-05)
5. **Task 3 RED:** `5e602ba` test: registry overrides, allowed values and explorer link cases (21-05)
6. **Task 3 GREEN:** `dacb3ad` feat: registry overrides, allowed values and explorer links (CHAIN-04, 21-05)

There was no REFACTOR commit. phpcs (Drupal, DrupalPractice) was clean before each GREEN commit.

## TDD Gate Compliance

Each RED was recorded from the real run with `--log-junit`, then checked with `gsd-tools check tdd-red-evidence`. Every record returned `RED_EVIDENCE_OK` (`target_test_failed`) before any production edit for that task. The records, JUnit XML and console output are in `tdd-red/21-05-task{1,2,3}-red.*`.

| Task | RED target | What failed | Semantic assessment |
|------|-----------|-------------|---------------------|
| 1 | `NetworkRegistryTest#testContainerClientReadsChainIdThroughEntryRpcUrl` | 4 of 4, all `<error>`: three `PluginNotFoundException` ("safe_network" entity type does not exist) and one `ServiceNotFoundException` (network_registry) | Each case died at its first use of a planned artifact. setUp, which is unchanged from SafeKernelTestBase, ran first, so the harness wasn't the cause. |
| 2 | `NetworkRegistryTest#testDuplicateChainIdIsRefused` | 25 of 34. 24 refusal cases failed: 23 because no InvalidArgumentException was thrown, and the unknown-slot case because the test-time strict schema threw SchemaIncompleteException instead. The ordering case failed because storage returned creation order. | The 9 passing cases need no new code: the 4 Task 1 cases and 5 positive cases. The first RED run had one more failure, a test flaw: `testValidIdsSave` assumed `loadMultiple()` returns id order, but storage returns creation order. The test was fixed and RED re-run before any production edit. The recorded run is the second one. |
| 3 | `NetworkRegistryTest#testJsSettings` | 5 of 41: "Call to undefined method" for exactly allowedValues, jsSettings, explorerAddressUrl, explorerTxUrl and cacheTags | `testSettingsOverrideReachesEntryAndClient` passed at RED. That pass is the A1 result itself: core applies `$GLOBALS['config']`, so no code is needed. `testForAccount` passed because Task 1 built `forAccount()`. |

The commit messages follow the module repo's convention (`test: … (21-05)` / `feat: … (21-05)`), as 21-33's and 21-04's did. So the gate grep for `^test\(21-05\):` will not match. RED came before GREEN in every task: f4ecfcc → e6bdd1f, 53f0602 → 6602c25, 5e602ba → dacb3ad.

**Tracer gate (Task 1):** the task has no `gate` attribute, auto mode is off, `human_verify_mode` is the default end-of-phase, and the verify step is automated only. The `<verify>` was re-run after GREEN (OK, 4 tests, 41 assertions), so the plan went on to Task 2 without a checkpoint.

## Verification

| Check | Result |
|-------|--------|
| `bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests/src/Kernel/NetworkRegistryTest.php` (Task 1) | OK (4 tests, 41 assertions) |
| same, Task 2 (≥ 11 tests required) | OK (34 tests, 291 assertions) |
| same, final | OK (41 tests, 367 assertions) |
| `bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests` (Task 3 verify and plan verification; includes 21-01 HappyPathEndpointsTest) | OK (180 tests, 1036 assertions), exit 0 |
| `grep -c 'config_prefix = "network"' src/Entity/SafeNetwork.php` | 1 |
| `grep -c "safe_smart_accounts.eth_rpc_client:" safe_smart_accounts.services.yml` | 1 |
| `ls config/install/ \| grep -c "network\."` | 0 (the module ships no entries) |
| `grep -c "function preSave" src/Entity/SafeNetwork.php` | 1 |
| `grep -cE "function (jsSettings\|explorerAddressUrl\|explorerTxUrl\|allowedValues\|forAccount)" src/Network/NetworkRegistry.php` | 5. It runs as `grep -E`, so BSD grep reads the alternation as intended and no adjustment was needed |
| `git -C repos/safe_smart_accounts diff --stat origin/1.0.x -- src/Controller src/Form js` | empty |
| phpcs `--standard=Drupal,DrupalPractice` on the new src and test files (webserver image) | clean, exit 0 |

The slot check ran in the same shell call as every PHPUnit run (cap of 2), and each run named one path.

## Decisions Made

See key-decisions in the frontmatter. The main ones:
- **A1 confirmed.** settings.php overrides reach entries, so per-instance RPC URLs (21-07's env overrides) need no custom code.
- Validation goes a little beyond the plan's list: empty label, partial explorer, duplicate tokens, unknown keys, checksum on mixed-case addresses. A save from YAML or code skips constraint validation, so each of these would otherwise reach production unchecked.

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 2 - Missing critical] Stricter entry validation than listed**
- **Found during:** Task 2 GREEN
- **Issue:** The planned checks would let some bad entries through:
  - an empty label, which would show as an empty network choice;
  - a half-filled explorer (no name, or only one URL set);
  - duplicate token addresses (a doubled balance row);
  - unknown map keys, which only the test-time strict schema catches and production does not;
  - a mixed-case address with a wrong checksum.
- **Fix:** each is refused in preSave with the same message format. The label check sits between id and chain_id. The rest go inside the field they belong to, so the plan's order is kept.
- **Files modified:** repos/safe_smart_accounts/src/Entity/SafeNetwork.php
- **Verification:** testBadExplorerIsRefused "no name", testBadTokenIsRefused "wrong checksum" / "no label", testBadContractIsRefused "unknown slot"
- **Committed in:** 6602c25

**2. [Rule 1 - Bug] Test assumed id order from loadMultiple()**
- **Found during:** Task 2 RED (first run)
- **Issue:** `testValidIdsSave` compared `loadMultiple()` keys with id order. Storage returns creation order, so this test would have failed even once the code was right.
- **Fix:** it now asserts that both entries load. Ordering is covered by the loadAll ordering test.
- **Committed in:** 53f0602 (the RED commit; fixed before any production edit)

---

**Total deviations:** 2 auto-fixed (1 missing critical, 1 test bug)
**Impact on plan:** None on scope. The validation additions harden T-21-11 and T-21-13.

## Issues Encountered

None.

## Deferred Items

- **SafeConfiguration schema** (deferred-items.md, from 21-01): still open. It was not taken here because the fix also removes the exclusion override in `SafeKernelTestBase`, which is outside this plan's tasks. It can go in any later safe_smart_accounts plan, gated on the full `repos/safe_smart_accounts/tests` run.

## Orchestrator Rules Followed

- STATE.md was not edited, and no `state.*` verb was run (the workflow's state_updates step was skipped on purpose).
- ROADMAP.md was updated with `roadmap.update-plan-progress 21 21-05 complete`, and only the Phase 21 hunk was committed.
- Nothing was pushed or tagged. Nothing under repos/siwe_login changed.
- The shared DDEV site was not touched. The plan doesn't install config there, and the module ships no entries.

## Threat Surface

No new surface beyond the plan's threat model.
- **T-21-11** (RPC URL SSRF): https only, plain http to loopback only, no control characters.
- **T-21-12** (duplicate chain ids): unique chain_id on save.
- **T-21-13** (explorer templates): placeholders required, https checked, arguments format-checked before they are filled in.
- jsSettings sends no RPC URLs, which may carry provider keys.

## Next Phase Readiness

- 21-06 onward can type-hint `NetworkRegistry` and resolve a Safe's network with `forAccount()`. They must handle NULL.
- 21-07 ships the two testnet entries from localnodes_web3 `config/install`. Their values must pass preSave: https RPCs, Blockscout templates with `{address}` / `{hash}`, a USDC token with the checksummed address, and decimals 18.
- 21-11 can point SafeAccount's network field at `NetworkRegistry::allowedValues`.

---
*Phase: 21-real-safe-reads-balances*
*Completed: 2026-11-05*

## Self-Check: PASSED

- Files: SafeNetwork.php, NetworkRegistry.php, NetworkRegistryTest.php and the 9 tdd-red files exist
- Commits f4ecfcc, e6bdd1f, 53f0602, 6602c25, 5e602ba, dacb3ad are ancestors of repos/safe_smart_accounts HEAD (21-real-reads)
