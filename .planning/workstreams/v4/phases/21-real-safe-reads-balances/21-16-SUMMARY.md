---
phase: 21-real-safe-reads-balances
plan: 16
subsystem: safe_smart_accounts
status: complete
tags: [js, drupalSettings, network-registry, protocol-kit, d-33, wallet-errors, receipt-panel, a11y, vitest, phpunit-kernel, tdd]

requires:
  - phase: 21-real-safe-reads-balances
    provides: "21-05: NetworkRegistry::jsSettings(); 21-10: SafeUi receipt/approval panel markup and safe_smart_accounts/components; 21-13: safe_version on safe_network and Safe\\CanonicalDeployments (D-33); 21-35: base tree"
provides:
  - "hook safe_smart_accounts_js_settings_alter(): drupalSettings.safeSmartAccounts.networks (registry chain, label, explorer templates, plus deployment) for every page whose resolved libraries include safe_smart_accounts/sdk_manager"
  - "NetworkRegistry::deploymentJsSettings(): per network {safeVersion, safeProxyFactory, safeSingleton, fallbackHandler, canonical {safeProxyFactory[], safeSingleton[]}}"
  - "CanonicalDeployments::singletonSlot(int $chain_id): 'safe_singleton' on chain 1, else 'safe_l2_singleton' (protocol-kit's rule)"
  - "Drupal.safeSDK: isCorrectNetwork(provider, networkId), network, networkLabel, explorerTxUrl, explorerAddressUrl, deploymentConfig(networkId), NETWORK_NOT_READY, WRONG_NETWORK; initForDeployment passes safeVersion + contractNetworks"
  - "Drupal.safeSmartAccounts.walletErrors: classify, message, describe, WRONG_NETWORK, NOT_APPROVER, NETWORK_NOT_READY"
  - "Drupal.safeSmartAccounts.flowPanel: mount(container, {kind, heading}) -> {setState(n, {help}), done({text, explorerHref, explorerName, shortId, copyLabel}), waitingForRecord(), error(text), panel}; inFlight(button, text); restore(button)"
  - "Library safe_smart_accounts/flow (js/wallet-errors.js, js/flow-panel.js); dependency of sdk_manager, safe_deployment, transaction_manager, configuration_manager, transaction_form"
  - "Kernel JsSettingsTest (7 tests); fresh3 vitest tests/web3/safe-js.test.ts (27 tests)"
affects: [21-18, 21-19, 21-20, 21-22, 21-24, 21-28, 21-30]

estimate:
  tokens: 85000
actuals:
  tokens: 17017      # chars/4: git diff 20fcf0e..1e19b34 in repos/safe_smart_accounts (12213) + tests/web3 in fresh3 (4804)
  tasks: 3
  commits: 4         # MEASURED in repos/safe_smart_accounts (the code repo): git rev-list --count 20fcf0e..HEAD = 4. fresh3 adds 2 test commits (137d235..f963f07) plus this docs commit
plan_head_before: "repos/safe_smart_accounts 20fcf0eeeed7bb0fca974d439a4c98363c24e166; fresh3 137d23523c677b3afdb5b06bc37f9899d9a7b980"
plan_head_after: "repos/safe_smart_accounts 1e19b3437fe87373b19debb112fa4b16ae2fab17; fresh3 f963f07 (before this docs commit)"

tech-stack:
  added: []
  patterns:
    - "Library-dependent drupalSettings: hook_js_settings_alter resolves $assets->getLibraries() through library.dependency_resolver before deciding"
    - "JS reads registry data from drupalSettings at call time; no chain id, network name or explorer host in any JS file"
    - "D-33 deploy options are built by a pure, wallet-free deploymentConfig(networkId) that throws a coded, plain-language error"
    - "vitest loads the real protocol-kit bundle in a node vm with a fake EIP-1193 wallet to prove which contract a deploy targets"
    - "Flow UI built with createElement/textContent over SafeUi's server markup; one announce per state change"

key-files:
  created:
    - repos/safe_smart_accounts/js/wallet-errors.js
    - repos/safe_smart_accounts/js/flow-panel.js
    - repos/safe_smart_accounts/tests/src/Kernel/JsSettingsTest.php
    - tests/web3/safe-js.test.ts
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/tdd-red/21-16-task1-red.{json,xml} + -console.txt, 21-16-task1-red-vitest.{json,xml} + -console.txt, 21-16-task2-red.{json,xml} + -console.txt
  modified:
    - repos/safe_smart_accounts/js/safe-sdk-manager.js
    - repos/safe_smart_accounts/safe_smart_accounts.module
    - repos/safe_smart_accounts/safe_smart_accounts.libraries.yml
    - repos/safe_smart_accounts/src/Network/NetworkRegistry.php
    - repos/safe_smart_accounts/src/Safe/CanonicalDeployments.php
    - repos/safe_smart_accounts/css/components.css

key-decisions:
  - "D-33 safeVersion goes in predictedSafe.safeDeploymentConfig.safeVersion, not top level: the bundled protocol-kit 5.x reads a predicted Safe's version only there (ContractManager.init and createSafeDeploymentTransaction); Safe.init's top-level options are provider, signer, predictedSafe/safeAddress, isL1SafeSingleton, contractNetworks"
  - "contractNetworks is keyed by the decimal chain id string and carries safeProxyFactoryAddress, safeSingletonAddress and fallbackHandlerAddress; MultiSend and the other helpers keep protocol-kit's own per-version defaults"
  - "L2 vs non-L2 is decided in PHP, CanonicalDeployments::singletonSlot(): chain 1 gets safe_singleton, every other chain safe_l2_singleton, which is protocol-kit 5.x's own rule (safeDeploymentsL1ChainIds = [1n]); isL1SafeSingleton is not passed, so the ABI protocol-kit encodes with matches the address it is given. Both shipped networks therefore deploy SafeL2 1.4.1 (0x29fcB43b…0C762)"
  - "The singleton and fallback handler are the entry's slot when filled, else CanonicalDeployments::addresses(version, slot) from the same address set as the entry's factory (1.3.0's canonical or eip155 set); the factory is never filled in"
  - "The JS refuses a deploy (NETWORK_NOT_READY) for an unknown network, no safe_version, an empty or malformed factory, a factory or singleton not in the version's canonical list, or a malformed fallback handler; the check runs before getSigner() or any wallet/RPC call"
  - "Existing Safes stay version-agnostic: _initializeSafe passes only provider, signer and safeAddress (pinned by a vitest)"
  - "NetworkRegistry::jsSettings() is unchanged (21-05's 'no contract addresses' shape and its test stay); the deploy data is a separate method the hook merges in as networks[id].deployment"
  - "Refusal copy (organizer-only): \"This network isn't ready for new accounts on this site, so nothing was sent. An administrator can check its settings.\" walletErrors maps the code to kind network_not_ready"

requirements-completed: []

coverage:
  - id: D1
    description: "Pages attaching safe_deployment or transaction_manager (sdk_manager only through dependencies) get both registry networks with chain ids 11155111 and 84532 and explorer templates; a page without the SDK manager gets no networks key; the page's own safeSmartAccounts keys survive; no RPC URL reaches the browser"
    requirement: CHAIN-04
    verification:
      - kind: integration
        ref: "JsSettingsTest#testDependentDeployLibraryGetsNetworks, #testDependentTransactionLibraryGetsNetworks, #testPageWithoutSdkManagerGetsNoNetworks, #testExistingKeysArePreserved"
        status: pass
    human_judgment: false
  - id: D2
    description: "D-33 deploy data: safe_version, entry factory, canonical L2 singleton and fallback handler for the shipped shape; non-L2 singleton on chain 1; empty data for an entry without safe_version"
    requirement: CHAIN-04
    verification:
      - kind: integration
        ref: "JsSettingsTest#testDeploymentDataFromEntryAndCanonicalTable, #testMainnetUsesL1Singleton, #testEntryWithoutSafeVersionSendsEmptyDeployment"
        status: pass
    human_judgment: false
  - id: D3
    description: "isCorrectNetwork(provider, id) true only for the entry's chain id, false for another entry, an unknown id, undefined or a prototype key; explorer links substitute only well-formed hashes/addresses; network/networkLabel read the registry; no chain literal in safe-sdk-manager.js"
    requirement: CHAIN-04
    verification:
      - kind: unit
        ref: "tests/web3/safe-js.test.ts 'safe-sdk-manager.js: networks from the registry' (5 tests)"
        status: pass
      - kind: other
        ref: "! grep -nE \"11155111|aa36a7|[Ss]epolia|etherscan\" repos/safe_smart_accounts/js/safe-sdk-manager.js -> no lines"
        status: pass
    human_judgment: false
  - id: D4
    description: "D-33 on the real protocol-kit bundle: the deployment transaction's to is the entry's safe_proxy_factory with getContractVersion() 1.4.1; a test-only factory is followed (contractNetworks reaches the kit); deploymentConfig shape; five refusal cases (no version, empty factory, non-canonical factory, non-canonical singleton, no deployment data) refused with the plain message and zero wallet calls; unknown network refused; existing Safe init passes no safeVersion/contractNetworks"
    requirement: CHAIN-01
    verification:
      - kind: unit
        ref: "tests/web3/safe-js.test.ts 'safe-sdk-manager.js: the registry drives new deploys (D-33)' (10 tests)"
        status: pass
      - kind: other
        ref: "Mutation: contractNetworks removed -> the custom-factory test fails; safeVersion removed -> both bundle tests fail; restored -> 15/15"
        status: pass
    human_judgment: false
  - id: D5
    description: "walletErrors.classify/message/describe per 21-UI-SPEC copy (refused, no wallet, wrong network with registry label, fee with native symbol, not an approver, network not ready, unknown with and without a send ID, approve); raw error to console.error only"
    requirement: CHAIN-04
    verification:
      - kind: unit
        ref: "tests/web3/safe-js.test.ts 'wallet-errors.js' (12 tests)"
        status: pass
    human_judgment: false
  - id: D6
    description: "flowPanel over SafeUi markup: step marking, one announce per change, done alert with link, icon, visually hidden text and Short ID/Copy ID, waitingForRecord, single focused role=alert error, inFlight/restore for button and input; flow library wired as a dependency of the five libraries"
    verification:
      - kind: other
        ref: "node --check on the three JS files; ! grep innerHTML|alert(|eval( -> no lines; grep -c safe_smart_accounts/flow libraries.yml = 5; transaction_form block count = 1"
        status: pass
      - kind: manual
        ref: "One-off headless Chrome smoke (scratchpad, not committed): built panel, server-rendered panel continued, announcements, focus, restore. DOM behaviour proper is 21-28's Playwright run"
        status: pass
    human_judgment: false

duration: 75min
completed: 2026-11-06
---

# Phase 21 Plan 16: Registry chain data in JS, wallet errors and the flow panel Summary

**Every page that loads the Safe SDK manager now gets the registry networks in drupalSettings, resolved through library dependencies. The SDK manager checks the wallet against the Safe's own registry chain, with no default network and no chain constant. New deploys are driven by the registry (D-33): protocol-kit gets the entry's `safe_version` and `contractNetworks` built from the entry's factory plus the canonical singleton and fallback handler, and a vitest on the real protocol-kit bundle proves the deployment transaction targets the entry's factory. A network that can't deploy is refused before the wallet is asked anything. Wallet errors map to the 21-UI-SPEC copy, and a flow-panel controller drives SafeUi's receipt and approval panels accessibly.**

## Performance

- **Started:** 2026-11-06T15:19Z (base: safe_smart_accounts 20fcf0e, fresh3 137d235)
- **Duration:** about 75 min, including the full-suite run
- **Tasks:** 3 (Task 1 tracer, TDD; Task 2 auto, TDD; Task 3 auto)
- **Files:** safe_smart_accounts 9 (3 created, 6 modified); fresh3: tests/web3/safe-js.test.ts, 9 tdd-red files and this summary

## How contractNetworks and safeVersion are built

1. **PHP, `NetworkRegistry::deploymentJsSettings()`** (called from `safe_smart_accounts_js_settings_alter()`), per registry entry:
   - `safeVersion` = the entry's `safe_version` ('' when unset);
   - `safeProxyFactory` = the entry's `safe_proxy_factory` slot, never filled in;
   - `safeSingleton` = the entry's slot named by `CanonicalDeployments::singletonSlot(chain_id)`, else `CanonicalDeployments::addresses(version, that slot)` from the factory's address set;
   - `fallbackHandler` = the entry's `fallback_handler`, else the canonical one from the same set;
   - `canonical` = the version's canonical factory and singleton lists, for the JS check.
2. **L2 vs non-L2 is decided in `CanonicalDeployments::singletonSlot()`**: chain 1 → `safe_singleton`, anything else → `safe_l2_singleton`. That is protocol-kit 5.x's own rule (its bundle has `safeDeploymentsL1ChainIds=[1n]`, and the SafeContract constructor picks `safeSingletonVersion` only for those chains). So the address passed and the ABI protocol-kit encodes with agree, and `isL1SafeSingleton` isn't passed. On the dev site both entries resolve to SafeL2 1.4.1 `0x29fcB43b46531BcA003ddC8FCB67FFE91900C762`, factory `0x4e1DCf7A…0ec67`, handler `0xfd0732Dc…9Ec99` (read-only `php:eval` through the asset resolver).
3. **JS, `Drupal.safeSDK.deploymentConfig(networkId)`** (pure, no wallet): validates as listed in key-decisions, then returns `{safeVersion, contractNetworks: {"<chainId>": {safeProxyFactoryAddress, safeSingletonAddress, fallbackHandlerAddress}}}`.
4. **`initForDeployment(config, provider)`** calls it first with `config.network` (getConfiguration already returns `network`), then `Safe.init({provider, signer, predictedSafe: {safeAccountConfig, safeDeploymentConfig: {saltNonce, safeVersion}}, contractNetworks})`. The `Safe.init` option shape was read from the bundled `libraries/safe-sdk/protocol-kit.bundle.js` (its DEFAULT_SAFE_VERSION is "1.3.0", which is why the old deploy used the 1.3.0 factory).
5. **Existing Safes** (`init` / `_initializeSafe`, used for sign and execute) are unchanged and pass no `safeVersion` and no `contractNetworks`.

## Task Commits

repos/safe_smart_accounts (branch 21-real-reads), not pushed:
1. **Task 1 RED:** `d9d6fd7` test: registry chain data in JS (21-16)
2. **Task 1 GREEN:** `cc6af3f` feat: chain id and explorer from the registry in JS (CHAIN-04, U22, U25, 21-16)
3. **Task 2 GREEN:** `538526b` feat: plain-language wallet errors (U21, U26, 21-16)
4. **Task 3:** `1e19b34` feat: receipt and approval panel controller (U19, U24, U28, U29, 21-16)

fresh3 (main):
1. **Task 1 RED:** `83a1f58` test: registry chain data in JS (21-16) (tests/web3/safe-js.test.ts + Task 1 RED evidence)
2. **Task 2 RED:** `f963f07` test: plain-language wallet error cases (21-16) (+ Task 2 RED evidence)
3. The docs commit for this summary.

Task 2's RED lives only in fresh3 (the test file is fresh3's); its GREEN only in safe_smart_accounts.

## TDD Gate Compliance

| Task | RED (copied from the runner) | Why it failed | GREEN |
|------|-----|---------------|-------|
| 1 PHPUnit (`d9d6fd7`) | `ERRORS! Tests: 7, Assertions: 49, Errors: 4, Failures: 2.` | No hook_js_settings_alter, so no `networks` and no deploy data on pages attaching safe_deployment/transaction_manager. The one pass is the page without the SDK manager (must get none) | `OK (7 tests, 66 assertions)` |
| 1 vitest (`83a1f58`) | `Tests  13 failed \| 2 passed (15)` | isCorrectNetwork used the constant; the new methods didn't exist; initForDeployment passed no version or contracts, so the real bundle fell back to 1.3.0 and failed on the fake wallet (whose deployed set is the 1.4.1 contracts); no refusal. The two passes pin unchanged behaviour (another network is false; existing Safe init shape) | `Tests  15 passed (15)` |
| 2 vitest (`f963f07`) | `Tests  12 failed \| 15 passed (27)` | js/wallet-errors.js didn't exist (ENOENT) for all 12 new cases | `Tests  27 passed (27)` |

- `gsd-tools check tdd-red-evidence` → `RED_EVIDENCE_OK` (`target_test_failed`) for `tdd-red/21-16-task1-red.json`, `21-16-task1-red-vitest.json` and `21-16-task2-red.json`.
- **Mutation check (D-33 test proves it fires):** with `contractNetworks: undefined` the custom-factory test fails (1 failed); with `safeVersion: undefined` both bundle tests fail (2 failed); restored, 15/15.
- **Tracer gate (Task 1):** no `gate` attribute, auto mode off, human_verify_mode end-of-phase, automated-only verify. Re-run on the committed tree after `cc6af3f`: `OK (7 tests, 66 assertions)`, `Tests  15 passed (15)`, chain-literal grep empty. Then Task 2.
- Task 3 is `type="auto"` without `tdd`; its checks are the plan's node --check and grep gates.
- Commit messages follow the module repo's convention (`test: … (21-16)` / `feat: …`), as 21-05 to 21-35 did.

## Verification (copied from the runners)

| Check | Result |
|-------|--------|
| `bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests/src/Kernel/JsSettingsTest.php` | OK (7 tests, 66 assertions) |
| `bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests/src/Kernel/NetworkRegistryTest.php` (registry touched) | OK (61 tests, 573 assertions) |
| `PHPUNIT_IGNORE_CONTRIB_DEPRECATIONS=1 bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests` (full module suite, final tree 1e19b34) | OK (463 tests, 5283 assertions), exit 0, 07:26 (21-35's 456 + JsSettingsTest's 7; includes HappyPathEndpointsTest, NetworkRegistryTest, SafeUiRenderTest, RpcLayerIsolationTest) |
| `npx vitest run tests/web3` | `Test Files  2 passed (2)`, `Tests  33 passed (33)`: safe-deploy-flows 6 (unchanged, untouched), safe-js 27 |
| `npx vitest run tests/web3/safe-js.test.ts` | 27 passed (≥ 4 after Task 1, ≥ 12 after Task 2) |
| `! grep -nE "11155111\|aa36a7\|[Ss]epolia\|etherscan" js/safe-sdk-manager.js` | no lines |
| `node --check` flow-panel.js, wallet-errors.js, safe-sdk-manager.js | exit 0 |
| `! grep -nE "innerHTML\|alert\(\|eval\(" ` the three JS files | no lines |
| `grep -c "function safe_smart_accounts_js_settings_alter"` / `getLibrariesWithDependencies` in the .module | 1 / 1 |
| `grep -c "Drupal.t(" js/wallet-errors.js` | 13 |
| `grep -c "safe_smart_accounts/flow" safe_smart_accounts.libraries.yml` | 5; transaction_form block: 1 |
| `grep -c "Drupal.announce" js/flow-panel.js` | 2 |
| phpcs (Drupal, DrupalPractice) on NetworkRegistry.php, CanonicalDeployments.php, JsSettingsTest.php | clean. The .module's remaining findings are older lines (trailing whitespace, inline comment punctuation in the 1.0.x hooks); the new hook is clean. The Drupal standard's JS sniffs are PHP rules (uppercase NULL) and don't apply |
| `ddev drush cr`, then `curl /user/login` | `[success] Cache rebuild complete.`, 200 |

Every PHPUnit call ran after the 21-VALIDATION slot check, one path per call. repos/group_treasury wasn't touched, so its suite wasn't run.

## Dev site (read-only)

- `ddev drush cr` only. One read-only `php:eval`: `library.discovery` lists the flow library's two files, and the asset resolver gives a safe_deployment page both registry networks with the deploy data in "How contractNetworks and safeVersion are built". Nothing was enabled, saved or configured.

## Interim effect on the kept flows (for the orchestrator)

- `isCorrectNetwork(provider, networkId)` has no default network, as the plan requires (U22). The kept callers still call it with one argument until their plans move them: safe-deployment.js and group_treasury's treasury-deployment.js (21-18, 21-22), transaction-manager.js (21-20) and safe-configuration-manager.js (21-24). Until then they get `false` and show their old "switch network" message, so **deploy, sign and execute on the dev site refuse in the browser between now and those plans**. D-33's interim line already covers deploy ("nobody deploys before then"); sign/execute were working before this plan and are now down on the dev site until 21-20.
- The view-page "Deploy Safe" button path (`deploySafeWithSDK`) builds its own config without `network`, so `initForDeployment` would refuse it too. It never gets there today, because the network check refuses first. 21-18 owns that file.
- **For 21-18 / 21-22:** call `Drupal.safeSDK.deploymentConfig(config.network)` right after getConfiguration and before `eth_requestAccounts`, so the D-33 refusal really comes before the connect prompt. `initForDeployment` already refuses before `getSigner()`; the kept callers connect the wallet earlier than that.
- `tests/web3/safe-deploy-flows.test.ts` stubs `Drupal.safeSDK` at the seam and doesn't load safe-sdk-manager.js, so it needed no change: 6/6 green, every assertion kept.

## Deviations from Plan

1. **[D-33, plan vs files] Two src files beyond files_modified.** `NetworkRegistry::deploymentJsSettings()` and `CanonicalDeployments::singletonSlot()` hold the D-33 deploy data and the L2 rule, so the .module hook stays thin and the chain-1 rule isn't in JS (the truth forbids chain ids in JS). `jsSettings()` is unchanged, so 21-05's exact-shape test still holds (61/61). Commit `cc6af3f`.
2. **[D-33] Refusal kind and markers.** classify() gains the kind `network_not_ready` (the D-33 refusal), and walletErrors and Drupal.safeSDK expose matching code constants (`SSA_NETWORK_NOT_READY`, `SSA_WRONG_NETWORK`, plus `SSA_NOT_APPROVER`), so the flows and walletErrors recognise the same markers. `describe(error, context)` was added to keep the raw error in console.error only (truth 4). Commits `cc6af3f`, `538526b`.
3. **[Small additions to the interfaces]** `setState(n, {help})` lets the send flow show "Your wallet is sending the payment." on step 2 (21-10's note). `mount()` takes `heading` for a panel it builds (fallback "Progress"). `done()` takes `copyLabel`. `shortId` is the full ID; the JS checksums it with `ethers.getAddress` when ethers is loaded. Without a network label or native symbol, the wrong-network and fee messages fall back to the unknown copy rather than print an empty name.
4. **[Spinner] `css/components.css`** gets a structural `.safe-spinner` rotation with a `prefers-reduced-motion` guard. Socialbase's `.spinner` atom is a 70px block and can't sit in a button, so the in-flight spinner is the decorative `icon-in_progress` sprite. Commit `1e19b34`.
5. **[Test file] The D-33 cases are in `tests/web3/safe-js.test.ts`** rather than safe-deploy-flows.test.ts, because they need the real safe-sdk-manager.js and bundle. safe-deploy-flows.test.ts is unchanged.
6. **[phpcs] Comment wording in JsSettingsTest** was adjusted in the Task 1 GREEN commit (capitalised doc/inline comments). No assertion changed.
7. **[Kernel harness]** "Rendering a page element" is done through the core asset resolver (`AttachedAssets::createFromRenderArray()` + `asset.resolver->getJsAssets()`), the same path a page's attachments take, so the alter hook runs exactly as on a page.

No must_have was weakened.

## Notes

- `hook_js_settings_alter` runs at attachment processing for every response, after render and dynamic page caching, so a registry edit reaches the next authenticated page view. Only the anonymous page cache could hold an old copy, and the flow pages need a signed-in user.
- `NetworkRegistry::jsSettings()`'s docblock still says contract addresses aren't sent. That stays true of that method, but the hook now adds the deploy contracts from `deploymentJsSettings()` under `networks[id].deployment` (D-33). Worth a one-line pointer in that docblock next time the file is touched.
- `deploymentJsSettings()` sends public contract addresses only; RPC URLs still never reach the browser (asserted in JsSettingsTest).

## Steps skipped under the orchestrator's rule 3

- `state.advance-plan`, `state.update-progress`, `state.record-metric`, `state.add-decision` (8 key-decisions), `state.record-session`: not run; STATE.md not edited.
- `requirements.mark-complete CHAIN-04 CHAIN-01`: not run.
- `roadmap.update-plan-progress 21` **was run**, because ROADMAP had no other uncommitted hunk (checked right before). It ticked 21-16 and set Phase 21 to 21/46. The change is in the docs commit.

## Known Stubs

None. The flow library is wired as a dependency but no kept flow calls flowPanel/walletErrors yet; that is 21-18, 21-20, 21-22 and 21-24 by design.

## Threat Flags

None. No new endpoint, route or permission. The new browser-visible data is public contract addresses (T-21-41's registry chain data, plus D-33's deploy contracts).

## Self-Check: PASSED

- FOUND: js/wallet-errors.js, js/flow-panel.js, tests/src/Kernel/JsSettingsTest.php (repos/safe_smart_accounts); tests/web3/safe-js.test.ts; the 9 tdd-red files (21-16-task1-red.{json,xml,-console.txt}, 21-16-task1-red-vitest.{json,xml,-console.txt}, 21-16-task2-red.{json,xml,-console.txt})
- FOUND (ancestors of repos/safe_smart_accounts HEAD): d9d6fd7, cc6af3f, 538526b, 1e19b34
- FOUND (ancestors of fresh3 HEAD): 83a1f58, f963f07
- safe_smart_accounts working tree clean; origin/1.0.x still 9cb8e81 (nothing pushed)
