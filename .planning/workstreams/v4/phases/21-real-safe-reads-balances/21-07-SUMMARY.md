---
phase: 21-real-safe-reads-balances
plan: 07
subsystem: localnodes_web3
tags: [network-registry, config-install, settings-php, ci-gate, tdd, phpunit-kernel]

requires:
  - phase: 21-real-safe-reads-balances
    provides: "21-05: safe_network config entity with preSave validation, NetworkRegistry, safe_smart_accounts.eth_rpc_client; 21-01: SafeKernelTestBase (empty MockHandler http_client)"
provides:
  - "localnodes_web3 config/install: safe_smart_accounts.network.ethereum_sepolia (chain 11155111, weight 0) and safe_smart_accounts.network.base_sepolia (chain 84532, weight 1)"
  - "safe_proxy_factory slot filled on both entries with the Safe v1.4.1 SafeProxyFactory 0x4e1DCf7AD4e460CfD30791CCC4F9c8a4f820ec67 (for 21-13's deploy check, D-23 TM-36)"
  - "localnodes_web3_install() writes no Safe network data; helper renamed _localnodes_web3_configure_siwe_rpc_default()"
  - "settings.php env overrides SAFE_RPC_URL_ETHEREUM_SEPOLIA, SAFE_RPC_URL_BASE_SEPOLIA; DDEV-only extension_discovery_scan_tests (D-18)"
  - "scripts/ci/check-web3-gates.sh and .github/workflows/web3-gates.yml (local commit only, not pushed)"
  - "Kernel DefaultNetworksTest (9 tests)"
affects: [21-08, 21-09, 21-13, 21-26, 21-27, 21-28, 21-31]

actuals:
  tokens: 6750       # chars/4 over git diff f23ed41^..4e76844 for this plan's code, config, script and proof files (27011 chars); RED evidence files excluded
  tasks: 3
  commits: 5         # MEASURED: git rev-list --count f2d305c..HEAD before the SUMMARY commit
plan_head_before: f2d305c0682aa95651818a37ec79c02ab4fd597d
plan_head_after: 4e768447e75ea118f22db5513cf17d261db3171e

tech-stack:
  added: []
  patterns:
    - "A distribution's default registry entries are safe_smart_accounts.network.<id>.yml files in the distribution module's config/install, with dependencies.module [safe_smart_accounts]; the config installer's save runs SafeNetwork::preSave"
    - "A Kernel test for a module the harness can't boot parses its config/install YAML and saves it with Entity::create()->save(), and loads its .install file with require_once"
    - "Per-network RPC overrides: $config['safe_smart_accounts.network.<id>']['rpc_urls'] = [getenv(...)] in settings.php"
    - "CI literal gate: find -print0 into one perl pass per file, one regex per class, exact-value and exact-line allowlists"

key-files:
  created:
    - html/modules/custom/localnodes_platform/modules/localnodes_web3/config/install/safe_smart_accounts.network.ethereum_sepolia.yml
    - html/modules/custom/localnodes_platform/modules/localnodes_web3/config/install/safe_smart_accounts.network.base_sepolia.yml
    - html/modules/custom/localnodes_platform/modules/localnodes_web3/tests/src/Kernel/DefaultNetworksTest.php
    - scripts/ci/check-web3-gates.sh
    - .github/workflows/web3-gates.yml
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/gates/fresh3-gate-proof.txt
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/tdd-red/21-07-task{1,2}-red.{json,xml} + -console.txt
  modified:
    - html/modules/custom/localnodes_platform/modules/localnodes_web3/localnodes_web3.install
    - html/sites/default/settings.php

key-decisions:
  - "safe_proxy_factory for both chains is the canonical Safe v1.4.1 SafeProxyFactory 0x4e1DCf7AD4e460CfD30791CCC4F9c8a4f820ec67: safe-deployments src/assets/v1.4.1/safe_proxy_factory.json lists 'canonical' for 11155111 and 84532; live eth_getCode on both Pocket endpoints returned 3054 bytes of code (not 0x)"
  - "'The hook writes no network key' is tested as safe_smart_accounts.settings raw data identical before and after localnodes_web3_install(): that config still ships its legacy network mapping from safe_smart_accounts config/install (21-11 changes it), so key absence would be the wrong assertion"
  - "The gate allowlist is keyed on file basename plus the exact full line (indentation included), so a copy of the siwe line with one changed character is reported (proven: line 41 in the proof)"
  - "Gate output paths are relative to the scan root as given; with no argument the script cds to the repo root (resolved from its own location) and scans html/modules/custom, so it runs from any cwd and in CI"
  - "All nine contract slots are written explicitly in the YAML ('' for the eight unused), matching the fixed shape preSave stores"

patterns-established:
  - "New chain data in fresh3 custom code goes in a safe_smart_accounts.network.*.yml entry; anything else fails Web3 gates CI"

requirements-completed: [CHAIN-04]

coverage:
  - id: D1
    description: "Two default testnet entries (ethereum_sepolia 11155111, base_sepolia 84532), is_testnet, Ether/ETH/18, one USDC token each, no mainnet chain id; saved through SafeNetwork preSave"
    requirement: CHAIN-04
    verification:
      - kind: integration
        ref: "html/modules/custom/localnodes_platform/modules/localnodes_web3/tests/src/Kernel/DefaultNetworksTest.php#testShipsExactlyTwoTestnetEntries"
        status: pass
      - kind: integration
        ref: "html/modules/custom/localnodes_platform/modules/localnodes_web3/tests/src/Kernel/DefaultNetworksTest.php#testChainIdsTestnetAndNativeCurrency"
        status: pass
      - kind: integration
        ref: "html/modules/custom/localnodes_platform/modules/localnodes_web3/tests/src/Kernel/DefaultNetworksTest.php#testOneUsdcTokenAndNoMainnet"
        status: pass
    human_judgment: false
  - id: D2
    description: "safe_proxy_factory filled with a checksummed address on both entries; the other eight slots empty"
    requirement: CHAIN-04
    verification:
      - kind: integration
        ref: "html/modules/custom/localnodes_platform/modules/localnodes_web3/tests/src/Kernel/DefaultNetworksTest.php#testProxyFactorySlotFilledOthersEmpty"
        status: pass
      - kind: other
        ref: "live eth_getCode 0x4e1DCf7AD4e460CfD30791CCC4F9c8a4f820ec67 on eth-sepolia-testnet and base-sepolia-testnet Pocket endpoints -> non-empty (6110 hex chars each)"
        status: pass
    human_judgment: false
  - id: D3
    description: "Reads route to each entry's own RPC host (SC6 routing half)"
    requirement: CHAIN-04
    verification:
      - kind: integration
        ref: "html/modules/custom/localnodes_platform/modules/localnodes_web3/tests/src/Kernel/DefaultNetworksTest.php#testReadsRouteToOwnNetwork"
        status: pass
    human_judgment: false
  - id: D4
    description: "localnodes_web3_install() writes no Safe network data; siwe_login RPC default set only when empty or placeholder, operator value kept"
    requirement: CHAIN-04
    verification:
      - kind: integration
        ref: "html/modules/custom/localnodes_platform/modules/localnodes_web3/tests/src/Kernel/DefaultNetworksTest.php (testInstallHookWritesNoSafeNetworkData, testInstallHookSetsSiweRpcDefaultWhenUnset x2, testInstallHookKeepsOperatorSiweRpc)"
        status: pass
      - kind: other
        ref: "grep -c safe_smart_accounts.settings localnodes_web3.install -> 0"
        status: pass
    human_judgment: false
  - id: D5
    description: "settings.php: per-network RPC env overrides; extension_discovery_scan_tests only under IS_DDEV_PROJECT (D-18); additions only"
    requirement: CHAIN-04
    verification:
      - kind: other
        ref: "D-18 docker check (settings.php evaluated without and with IS_DDEV_PROJECT=true) -> exit 0"
        status: pass
      - kind: other
        ref: "git diff 18b38a9^ 18b38a9 -- html/sites/default/settings.php | grep -E '^-[^-]' -> no lines"
        status: pass
    human_judgment: false
  - id: D6
    description: "fresh3 web3 gate: fails on each of 12 planted classes, ignores the 3 controls, passes on the real tree; CI workflow runs it"
    verification:
      - kind: other
        ref: "bash scripts/ci/check-web3-gates.sh -> exit 0; gates/fresh3-gate-proof.txt (planted copy exit 1, 12 of 12 lines, 0 controls)"
        status: pass
    human_judgment: false

duration: 7min
completed: 2026-11-05
status: complete
---

# Phase 21 Plan 07: LocalNodes default networks, RPC overrides and the fresh3 web3 gate Summary

**localnodes_web3 now ships two testnet registry entries, Ethereum Sepolia (11155111) and Base Sepolia (84532), as config/install YAML. Each has Pocket-first RPC URLs, Blockscout links, Ether plus test USDC, and the Safe v1.4.1 proxy factory. Its install hook no longer writes any Safe network data. settings.php gains per-network RPC env overrides and a DDEV-only test-module switch. A new CI gate fails on any mock or literal chain data in fresh3 custom code outside those two YAMLs and tests/.**

## Performance

- **Duration:** about 7 min
- **Started:** 2026-11-05T14:30:21Z
- **Completed:** 2026-11-05T14:36:50Z
- **Tasks:** 3 of 3 (Task 1 tracer + TDD, Task 2 auto + TDD, Task 3 auto)
- **Files:** 6 created, 2 modified (plus 6 RED evidence files)

## Accomplishments

- **Two registry entries** in `localnodes_web3/config/install`. The values are the ones in 21-RESEARCH § Verified chain facts:
  - `ethereum_sepolia`, "Ethereum Sepolia", weight 0. RPC: the Pocket endpoint, then publicnode. Blockscout eth-sepolia. USDC `0x1c7D4B196Cb0C7B01d743Fbc6116a902379C7238`.
  - `base_sepolia`, "Base Sepolia", weight 1. RPC: Pocket, publicnode, then sepolia.base.org. Blockscout base-sepolia. USDC `0x036CbD53842c5426634e7929541eC2318f3dCF7e`.
  - Both have `is_testnet: true`, native Ether/ETH/18, `dependencies.module: [safe_smart_accounts]` and no uuid.
  - `contracts.safe_proxy_factory` is `0x4e1DCf7AD4e460CfD30791CCC4F9c8a4f820ec67`. The other eight slots are `''`.
- **Proxy factory source.** The address comes from https://github.com/safe-global/safe-deployments/blob/main/src/assets/v1.4.1/safe_proxy_factory.json. Its `networkAddresses` maps both `11155111` and `84532` to `canonical`, and the canonical address is the one above (codeHash `0x50c3…3317`).
  - Live `eth_getCode(…, "latest")` on `eth-sepolia-testnet.api.pocket.network` (which answered `eth_chainId` `0xaa36a7`): 6110 hex characters of code, starting `0x608060405234801561`.
  - The same call on `base-sepolia-testnet.api.pocket.network` (`0x14a34`) returned the same length and prefix.
  - Only read-only calls were made, with no key.
- **Install hook.**
  - `localnodes_web3_install()` now calls `_localnodes_web3_configure_siwe_rpc_default()` only. The `safe_smart_accounts.settings` block is gone.
  - The siwe code lines are byte-identical to before, checked with a diff of the code lines.
  - The comments and docblocks name no network, RPC host or legacy default. The gate scans comments too.
- **settings.php** got additions only:
  - A banner block "Safe network registry RPC overrides (optional, localnodes_web3)" below the ETHEREUM_PROVIDER_URL block. `SAFE_RPC_URL_ETHEREUM_SEPOLIA` and `SAFE_RPC_URL_BASE_SEPOLIA` each set `$config['safe_smart_accounts.network.<id>']['rpc_urls'] = [$value]`. Evaluated with `SAFE_RPC_URL_BASE_SEPOLIA=https://x.invalid`, the result was `['rpc_urls' => ['https://x.invalid']]` for base_sepolia and nothing for ethereum_sepolia.
  - A single line directly above the settings.ddev.php include: `if (getenv('IS_DDEV_PROJECT') == 'true') { $settings['extension_discovery_scan_tests'] = TRUE; }`. Its comment doesn't name the key.
- **Gate** `scripts/ci/check-web3-gates.sh`:
  - Five perl classes, copied from the plan (mock, address, chain id with the optional BigInt `n`, host, network name).
  - Skips tests/, node_modules/, vendor/, libraries/, `*.map`, `*.md` and the registry YAMLs.
  - The address allowlist holds exactly two values. The exact-line allowlist holds the siwe `ethereum_provider_url` line, with the comment "Phase 19 boundary; revisit after 19 closes".
  - Output is `file:line: class: match`. Exits 0 when clean, 1 on a violation, 2 on a usage error.
  - Per-file line numbers are correct: it opens one file at a time, rather than relying on `$.` across files.
- **Workflow** `.github/workflows/web3-gates.yml`, "Web3 gates": runs on push to main and on pull_request, with `contents: read`, checkout@v4 and then the script. It is committed locally only; it runs once 21-31 takes it to origin.

## Task Commits

All in fresh3 `main`, local only (not pushed).

1. **Task 1 RED:** `f23ed41` test(21-07): default testnet networks (D-06, 21-07)
2. **Task 1 GREEN:** `67872b0` feat(21-07): Ethereum Sepolia and Base Sepolia default networks (D-05, D-06, 21-07)
3. **Task 2 RED:** `56e7c71` test(21-07): install hook writes no Safe network data; siwe RPC default kept (D-05, 21-07)
4. **Task 2 GREEN:** `18b38a9` feat(21-07): registry defaults via config/install only; per-network RPC env overrides (D-05, 21-07)
5. **Task 3:** `4e76844` ci(21-07): web3 literal and mock gate for fresh3 custom code (D-07, D-14, 21-07)

No REFACTOR commit. phpcs (Drupal, DrupalPractice) on localnodes_web3 was clean before the Task 2 GREEN commit.

## TDD Gate Compliance

Each RED was recorded from the real run with `--log-junit`. Each record returned `RED_EVIDENCE_OK` (`target_test_failed`) from `gsd-tools check tdd-red-evidence` before any production edit for that task. The files are in `tdd-red/21-07-task{1,2}-red.*`.

| Task | RED target | What failed | Semantic assessment |
|------|-----------|-------------|---------------------|
| 1 | `DefaultNetworksTest#testShipsExactlyTwoTestnetEntries` | 5 of 5, all failures (0 errors). The target failed with "actual size 0 matches expected size 2". Three cases failed with "null is an instance of SafeNetworkInterface", and one with "array is not empty" | setUp, including the cross-module base class, ran. Each case failed on an assertion that names the missing YAML. `network()` asserts the entry exists before using it, so there were no TypeErrors |
| 2 | `DefaultNetworksTest#testInstallHookWritesNoSafeNetworkData` | 1 of 9: "two arrays are identical". The diff showed `network.sepolia.rpc_url` rewritten by the old hook | The diff is exactly the write the task removes. The 3 siwe cases passed at RED on purpose: they pin behaviour that must not change |

**Tracer gate (Task 1):** the task has no `gate` attribute, auto mode is off and human_verify_mode is end-of-phase. The verify is automated only. It ran green after GREEN (OK, 5 tests, 67 assertions), so execution went on without a checkpoint.

## Verification

| Check | Result |
|-------|--------|
| `bash scripts/run-phpunit.sh …/localnodes_web3/tests/src/Kernel/DefaultNetworksTest.php` (Task 1 verify) | OK (5 tests, 67 assertions) |
| `bash scripts/run-phpunit.sh html/modules/custom/localnodes_platform/modules/localnodes_web3/tests` (Task 2 verify, final) | OK (10 tests, 96 assertions): 9 DefaultNetworksTest + SmokeTest |
| `grep -c "chain_id: 84532"` base_sepolia.yml | 1 |
| `grep -cE "safe_proxy_factory: '?0x[0-9a-fA-F]{40}"` both YAMLs | 1 and 1 |
| `grep -c "is_testnet: true"` both YAMLs | 1 and 1 |
| settings.php no-removed-lines check, pinned to `18b38a9` | exit 0, no removed lines |
| D-18 docker check (without IS_DDEV_PROJECT, the key is absent; with `IS_DDEV_PROJECT=true` it is TRUE) | exit 0 |
| `grep -c "SAFE_RPC_URL_BASE_SEPOLIA" settings.php` | 1 |
| `grep -v '^ *//' settings.php \| grep -c extension_discovery_scan_tests` | 1 |
| `… \| grep -c "^if (getenv('IS_DDEV_PROJECT') == 'true') {"` | 1 |
| `grep -c "safe_smart_accounts.settings" localnodes_web3.install` | 0 |
| `php8.3 -l settings.php` (webserver image) | no syntax errors |
| `bash scripts/ci/check-web3-gates.sh` (real tree, from the repo root and from /tmp) | exit 0 |
| Proof check: ≥ 12 class hits, `11155111n` present, CSS-class control absent | exit 0 (14 hits) |
| `grep -c "check-web3-gates.sh" .github/workflows/web3-gates.yml` | 1 |
| `git status --short html/modules/custom` after the proof | empty |

macOS grep: none of the plan's checks needed changing. The `grep -E` / `grep -cE` checks behave the same under BSD grep. The gate itself uses perl, not grep. It was also run under GNU findutils 4.9.0 / perl 5.36 in the Debian webserver image: the real tree was clean, and the planted output was identical to the macOS run after sorting.

The slot check ran in the same shell call as every PHPUnit run, with one path per call.

## Decisions Made

See key-decisions in the frontmatter. In short:
- The proxy factory address is the canonical v1.4.1 one for both chains, confirmed by source and by eth_getCode.
- "The hook writes no network key" is tested as config unchanged, because the legacy key still ships with safe_smart_accounts.
- The allowlist matches the exact line, and a one-character mutation is reported.

D-15 is noted for later plans: the network labels "Ethereum Sepolia" and "Base Sepolia" may appear only on organizer set-up screens and organizer-only wallet messages, never on a member screen. This plan only supplies the labels. The enforcement tests are 21-26 and 21-27.

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 3 - Blocking] Task 2 split into RED and GREEN commits**
- **Found during:** Task 2
- **Issue:** The plan lists one commit for Task 2, but the task is `tdd="true"` and the orchestrator requires RED before GREEN.
- **Fix:** `56e7c71` (test + RED evidence) came first, then `18b38a9` (install hook + settings.php + the phpcs docblock fixes in the test). The GREEN subject is the plan's wording.
- **Commit:** 56e7c71, 18b38a9

**2. [Convention] Commit subjects use `type(21-07):`**
- The plan's subjects ("test: …", "feat: …", "ci: …") were kept as text after fresh3's `type(21-07):` prefix, so the TDD gate grep `^test\(21-07\):` matches.

**3. [Rule 1 - Lint] phpcs docblock fixes in DefaultNetworksTest**
- Two long descriptions started with a lowercase module or config name, and two lines then went past 80 characters. They were reworded before the GREEN commit. No behaviour changed.
- **Commit:** 18b38a9

**4. [Rule 2 - Proof strength] Extra proof checks**
- The proof adds three checks the plan doesn't list. A copy of the allowlisted line with one trailing space must be reported, and it was (install line 41), while the original line 38 was not. The registry YAMLs and tests/ in the copy, both full of literals, produced 0 reports. And a Linux run proves CI portability.
- The proof file describes the CSS-class control without spelling it, so the `! grep -q` check tests the gate output and not my own prose.

---

**Total deviations:** 4 (1 commit split, 1 naming convention, 1 lint fix, 1 stronger proof). **Impact on plan:** none on scope.

## Issues Encountered

- My first Task 2 commit attempt failed before committing anything: zsh doesn't word-split an unquoted `$F` pathspec list. I re-ran it with explicit pathspecs. The settings.php no-removed-lines check was then re-run against the real commit `18b38a9`. The first run had been pinned to an older settings.php commit, so it proved nothing.

## Known Stubs

None. The eight empty contract slots are intentional: later phases fill them (D-07). preSave stores them as `''`.

## Orchestrator Rules Followed

- STATE.md was not edited, and no `state.*` verb was run (the workflow's state_updates step was skipped on purpose).
- `requirements.mark-complete` was not run, and REQUIREMENTS.md is untouched. CHAIN-04 is shared with plans that haven't finished yet, so the shared-ID gate would hold it anyway.
- ROADMAP.md was updated with `roadmap.update-plan-progress 21 21-07 complete`. Only the Phase 21 hunk was committed.
- Nothing was pushed, and there is no PR. Nothing under repos/ changed (this plan commits only in fresh3), including repos/siwe_login.
- settings.php was clean (`git diff --quiet`) right before editing, and it changed only by additions.
- The shared DDEV site was not touched: no `drush`, no module install. PHPUnit, php -l and phpcs ran in sidecar containers.
- Live RPC: read-only `eth_chainId` and `eth_getCode` on the two public Pocket testnet endpoints, with no key.

## Threat Surface

No new surface beyond the plan's threat model.
- **T-21-17:** only testnet entries ship. DefaultNetworksTest refuses the mainnet chain-id list, and the YAML goes through preSave.
- **T-21-18:** the setting appears only inside the IS_DDEV_PROJECT guard, proven by evaluating settings.php both ways.
- **T-21-19:** the planted proof covers every class, including the BigInt literal and the CSS-class false positive.
- The env overrides are operator-only (host env). They still pass through EthRpcClient and its chain-id check per URL.

## Next Phase Readiness

- 21-08 can turn on test-only module discovery on DDEV. The settings line is there. Enabling the fixture module on the shared site still needs the D-19 stop-and-report first.
- 21-13 can read `contracts.safe_proxy_factory` from either entry.
- 21-26 and 21-27 must copy the five class regexes from `scripts/ci/check-web3-gates.sh` verbatim, as its header says.
- The shared DDEV site doesn't have these two entries yet, because localnodes_web3 was installed before they existed. Getting them onto the site needs `installDefaultConfig` (D-19), which is the orchestrator's call.

---
*Phase: 21-real-safe-reads-balances*
*Completed: 2026-11-05*

## Self-Check: PASSED

- Files: both network YAMLs, DefaultNetworksTest.php, check-web3-gates.sh, web3-gates.yml, gates/fresh3-gate-proof.txt and the 6 tdd-red files exist
- Commits: f23ed41, 67872b0, 56e7c71, 18b38a9, 4e76844 and the SUMMARY commit eaf8c31 are ancestors of HEAD
- Acceptance criteria and plan verification re-run: all pass (see Verification)
