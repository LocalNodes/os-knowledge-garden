---
phase: 21-real-safe-reads-balances
plan: 11
subsystem: safe_smart_accounts
status: complete
tags: [network-registry, admin-ui, config-entity-forms, settings, config-schema, d-07, chain-04, tdd, phpunit-kernel]

requires:
  - phase: 21-real-safe-reads-balances
    provides: "21-05: SafeNetwork (preSave rules, CONTRACT_SLOTS, MAX_ID_LENGTH), NetworkRegistry::allowedValues; 21-06: mock toggles gone from SafeSettingsForm; 21-09: SafeSnapshotService reads rpc.fresh_seconds / rpc.refresh_min_interval with fallbacks; 21-38: EthRpcClientFactory reads rpc.timeout / rpc.connect_timeout; 21-10: ErrorSummaryTrait"
provides:
  - "Admin routes (AdminHtmlRouteProvider): entity.safe_network.collection /admin/config/safe-accounts/networks, .add_form …/add, .edit_form …/{safe_network}, .delete_form …/{safe_network}/delete; all gated by administer safe smart accounts (restrict access)"
  - "SafeNetworkListBuilder (Name, Network ID, Chain ID, Test network, RPC addresses count)"
  - "Form\\SafeNetworkForm (EntityForm): 21-UI-SPEC admin labels, RPC addresses one per line, tokens one address|label per line, nine contract slots in a collapsed Contract addresses details, weight; ErrorSummaryTrait attached; static idExists() refuses 'add'"
  - "static SafeNetwork::validationErrors(array $values, ?string $self_id, array $chain_ids = []): array<string, string>, keyed by property path (id, label, chain_id, rpc_urls, explorer.name/address_url/tx_url, tokens, contracts.<slot>, native_currency.name/symbol/decimals)"
  - "Menu link 'Networks' (parent system.admin_config_services); local action 'Add network' on the collection"
  - "SafeAccount.network: allowed_values_function NetworkRegistry::allowedValues, no default value; hook_schema safe_account.network default ''"
  - "safe_smart_accounts.settings: rpc.timeout 8, rpc.connect_timeout 3, rpc.fresh_seconds 60, rpc.refresh_min_interval 15 + ui; schema rpc/ui/security only"
  - "SafeSettingsForm: RPC details (bounded number fields), UI, security, Manage networks link"
  - "Kernel SafeNetworkFormTest (10 methods, 16 cases) and SettingsConfigTest (6 methods, 13 cases)"
affects: [21-16, 21-18, 21-22, 21-26, 21-28, 21-31]

actuals:
  tokens: 19921      # chars/4 over git diff 464b36e..ae13bde in repos/safe_smart_accounts (79685 chars)
  tasks: 3
  commits: 6         # MEASURED: git -C repos/safe_smart_accounts rev-list --count 464b36e..HEAD = 6
plan_head_before: "repos/safe_smart_accounts 464b36e2f6587ff3f32920941aeb2b771870fdef"
plan_head_after: "repos/safe_smart_accounts ae13bde963b8fb89570d1eb17c3dfeeaea09312b"

tech-stack:
  added: []
  patterns:
    - "One static rule set (SafeNetwork::validationErrors) serves preSave and the admin form; preSave throws on the first key, the form maps every key to its element"
    - "EntityForm::copyFormValuesToEntity normalizes text lines and strings into the config entity's typed properties once, so validation and save see the same values"
    - "Config forms save only known keys with setData(), never the raw form values"

key-files:
  created:
    - repos/safe_smart_accounts/src/SafeNetworkListBuilder.php
    - repos/safe_smart_accounts/src/Form/SafeNetworkForm.php
    - repos/safe_smart_accounts/safe_smart_accounts.links.menu.yml
    - repos/safe_smart_accounts/safe_smart_accounts.links.action.yml
    - repos/safe_smart_accounts/tests/src/Kernel/SafeNetworkFormTest.php
    - repos/safe_smart_accounts/tests/src/Kernel/SettingsConfigTest.php
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/tdd-red/21-11-task{1,2,3}-red.{json,xml} + -console.txt
  modified:
    - repos/safe_smart_accounts/src/Entity/SafeNetwork.php
    - repos/safe_smart_accounts/src/Entity/SafeAccount.php
    - repos/safe_smart_accounts/safe_smart_accounts.install
    - repos/safe_smart_accounts/src/Form/SafeSettingsForm.php
    - repos/safe_smart_accounts/config/install/safe_smart_accounts.settings.yml
    - repos/safe_smart_accounts/config/schema/safe_smart_accounts.schema.yml

key-decisions:
  - "validationErrors() takes a third parameter, the saved entries' chain IDs (id => chain_id): the duplicate-chain-ID rule needs the other entries, and the module CLAUDE.md forbids \\Drupal::service() in classes. preSave passes them from its storage, the form from its injected entity type manager"
  - "Error keys are property paths; preSave builds its message from the part before the dot, so 21-05's 'safe_network <id>: <field> …' format (and NetworkRegistryTest's regex) is unchanged"
  - "A field core already flagged (required, #maxlength, machine name) keeps core's message; the registry rule is not added twice"
  - "The machine-name exists callback also refuses 'add', which the add form's path takes"
  - "The settings form's submit uses setData() with only rpc, ui and security (plus _core), so a site installed before the registry loses its old network/api/blockchain/monitoring keys on its first save; drupal_flush_all_caches() is gone (the RPC client factory reads config per request)"
  - "The install YAML carries ui defaults (true, true, 20: the form's old fallbacks); security stays schema-only"

patterns-established:
  - "Admin config-entity screens: annotation handlers + AdminHtmlRouteProvider + links.menu/links.action, no routing.yml entries"

requirements-completed: []

coverage:
  - id: D1
    description: "An admin submits the add form (test_net, chain 11155111, two RPC lines, explorer, native currency, one USDC token line) and the entry saves with rpc_urls in typed order and all nine contract slots ''"
    requirement: CHAIN-04
    verification:
      - kind: integration
        ref: "repos/safe_smart_accounts/tests/src/Kernel/SafeNetworkFormTest.php#testAdminAddsNetworkThroughForm"
        status: pass
    human_judgment: false
  - id: D2
    description: "Routes at /admin/config/safe-accounts/networks(/add, /{safe_network}, /{safe_network}/delete); collection requires administer safe smart accounts; an admin reaches all four, a member with the other module permissions none (T-21-27)"
    requirement: CHAIN-04
    verification:
      - kind: integration
        ref: "SafeNetworkFormTest#testRoutes, #testOnlyAdminsReachTheRoutes"
        status: pass
    human_judgment: false
  - id: D3
    description: "21-UI-SPEC admin labels and help text; list row Name/Network ID/Chain ID/Test network/RPC count; Networks menu link under Web services; Add network action"
    requirement: CHAIN-04
    verification:
      - kind: integration
        ref: "SafeNetworkFormTest#testFormLabels, #testListBuilderRow, #testMenuAndActionLinks"
        status: pass
    human_judgment: false
  - id: D4
    description: "Bad entries are field errors, never exceptions, and nothing saves: 21-char id (id), public http RPC (rpc_urls), duplicate chain ID (chain_id), account link without {address} (explorer][address_url), bad token address / missing label (tokens), bad contract slot (contracts][safe_proxy_factory); editing an entry and keeping its chain ID is accepted; validationErrors() keys and order"
    requirement: CHAIN-04
    verification:
      - kind: integration
        ref: "SafeNetworkFormTest#testInvalidEntryGivesFieldError (7 cases), #testEditKeepingOwnChainIdIsAccepted, #testValidationErrorsKeyedByProperty"
        status: pass
      - kind: integration
        ref: "bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests/src/Kernel/NetworkRegistryTest.php -> OK (43 tests, 393 assertions) (preSave refusals unchanged)"
        status: pass
    human_judgment: false
  - id: D5
    description: "SafeAccount.network: allowed_values_function NetworkRegistry::allowedValues, allowed_values [], no default; network 'test_net' (in the registry) validates, 'sepolia' gives a violation on network; hook_schema default ''"
    requirement: CHAIN-04
    verification:
      - kind: integration
        ref: "SafeNetworkFormTest#testSafeAccountNetworkFollowsRegistry"
        status: pass
    human_judgment: false
  - id: D6
    description: "Installed settings are rpc (8, 3, 60, 15) and ui only and pass strict schema; the form refuses each timing value at 0 and above its bound (8 cases), saves valid values as integers, drops legacy keys on save, has no network/api/blockchain/monitoring section and links to the network list; EthRpcClient sends rpc.timeout 5 / connect_timeout 2 from config"
    requirement: CHAIN-04
    verification:
      - kind: integration
        ref: "repos/safe_smart_accounts/tests/src/Kernel/SettingsConfigTest.php -> OK (13 tests, 179 assertions)"
        status: pass
      - kind: other
        ref: "! grep -nE \"chain_id|rpc_url|safe_service_url|0x[0-9a-fA-F]{40}\" config/install/safe_smart_accounts.settings.yml src/Form/SafeSettingsForm.php -> no lines"
        status: pass
    human_judgment: false

duration: 75min
completed: 2026-11-06
---

# Phase 21 Plan 11: Network admin UI and RPC-timing-only settings Summary

**Site admins now manage the network registry at `/admin/config/safe-accounts/networks`: a list, an add/edit form with the 21-UI-SPEC admin labels, and a delete form, all behind `administer safe smart accounts`. The form runs the same rules as `SafeNetwork::preSave()` through the new static `SafeNetwork::validationErrors()` and shows each refusal on its field. `SafeAccount.network` now takes its allowed values from the registry and has no default. `safe_smart_accounts.settings` holds only RPC timing (8 / 3 / 60 / 15) plus UI and security keys, so chain data lives only in the registry (D-07).**

## Performance

- **Started:** 2026-11-06, about 11:40 UTC (base 464b36e)
- **Duration:** about 75 min, including the full-suite run
- **Tasks:** 3 (Task 1 tracer, Tasks 2 and 3 auto; all TDD, a RED commit then a GREEN commit each)
- **Files:** safe_smart_accounts 12 (6 created, 6 modified); fresh3: this summary and 9 tdd-red files

## Accomplishments

- **Admin screens (Task 1).** The `safe_network` annotation gains `list_builder`, `form` (default/add/edit = `SafeNetworkForm`, delete = core `EntityDeleteForm`) and `route_provider html = AdminHtmlRouteProvider`, plus the four link templates. "Networks" sits under Configuration › Web services; "Add network" is the collection's action. The form puts RPC addresses one per line ("RPC addresses (tried in order)"), tokens one `address|label` per line and the nine contract slots in a collapsed "Contract addresses" section, and normalizes all of it into the entity's typed properties in `copyFormValuesToEntity()`.
- **One rule set (Task 2).** `SafeNetwork::validationErrors()` holds every 21-05 rule, keyed by property path in the same check order. `preSave()` throws the first one in the old message format. The form's `validateForm()` maps every key to its element and adds a dedicated "Each token line needs the token contract address, a | and a name" error for a line without `|`.
- **Registry-backed network field (Task 2).** `SafeAccount.network` uses `allowed_values_function` `\Drupal\safe_smart_accounts\Network\NetworkRegistry::allowedValues`, with no hard-coded values and no default. `hook_schema()` defaults the column to `''`. Entity save doesn't validate, so the kept create forms (still offering 'sepolia') keep saving until 21-18 / 21-22 switch them to the registry.
- **Settings (Task 3).** Install YAML and schema carry `rpc` (four integers) and `ui`; the schema keeps `security`. The `network`, `api`, `blockchain` and `monitoring` keys, schema mappings and form sections are gone, including the old Safe service URL field. The rewritten form has an "RPC" details element with bounded number fields (timeout 1-30, connect 1-10, fresh 1-3600, refresh 1-600) and admin help, the UI and security sections, and a "Manage networks" link.

## Task Commits

repos/safe_smart_accounts (branch 21-real-reads), not pushed:

1. **Task 1 RED:** `6702326` test: network admin form (21-11)
2. **Task 1 GREEN:** `fa39843` feat: network registry admin UI (CHAIN-04, 21-11)
3. **Task 2 RED:** `d8251bc` test: network form validation and registry-backed network field (21-11)
4. **Task 2 GREEN:** `a5cbff5` feat: network form validation; SafeAccount.network from the registry (CHAIN-04, 21-11)
5. **Task 3 RED:** `fc9dfd3` test: RPC timing settings (21-11)
6. **Task 3 GREEN:** `ae13bde` refactor: settings hold RPC timing only; chain data lives in the registry (D-07, 21-11)

fresh3 (main): the docs commit for this SUMMARY and the tdd-red files.

## TDD Gate Compliance

Each RED was recorded from the real run with `--log-junit` and checked with `gsd-tools check tdd-red-evidence`: `RED_EVIDENCE_OK` (`target_test_failed`) for all three (`tdd-red/21-11-task{1,2,3}-red.json`, each with its semanticAssessment).

| Task | RED result | Why it failed |
|------|-----------|---------------|
| 1 (`6702326`) | `Tests: 6, Assertions: 88, Errors: 4, Failures: 2` | No "add" form class (2), no list_builder handler, route `entity.safe_network.collection` missing (an error and the admin-access failure), no "Networks" menu link. setUp, users and a network save all ran |
| 2 (`d8251bc`) | `Tests: 16, Assertions: 302, Errors: 7, Failures: 1` | Six bad-entry cases threw `InvalidArgumentException` from preSave out of the form submit; `validationErrors()` undefined; `allowed_values_function` was ''. The 8 passes: Task 1's six, the 21-char id (core's machine_name `#maxlength` already errors on id) and the keep-own-chain-ID edit (preSave already excluded itself) |
| 3 (`fc9dfd3`) | `Tests: 12, Assertions: 114, Errors: 10, Failures: 2` | Installed config had no `rpc`; the form still had its network section; the old form had no RPC fields or bounds, so the 8 out-of-range cases and the valid save reached its `setData($values)` submit, which strict schema refused (form internals `actions`, `form_build_id`, `form_id`, `op`); saving `rpc.timeout` failed "rpc missing schema" |

GREEN: Task 1 `OK (6 tests, 149 assertions)`; Task 2 `OK (16 tests, 322 assertions)` and NetworkRegistryTest `OK (43 tests, 393 assertions)`; Task 3 `OK (13 tests, 179 assertions)`.

**Tracer gate (Task 1):** no `gate` attribute, auto mode off, human_verify_mode end-of-phase, automated-only verify. The verify was re-run on the committed tree after `fa39843` (`OK (6 tests, 149 assertions)`), then expanded to Task 2. No REFACTOR commit was needed.

The commit messages follow the module repo's convention (`test: … (21-11)` / `feat: …` / `refactor: …`), as 21-05 to 21-10 did.

## Verification

| Check | Result |
|-------|--------|
| `bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests/src/Kernel/SafeNetworkFormTest.php` | OK (16 tests, 322 assertions); 10 test methods (16 cases), so the "≥ 7 tests" criterion holds |
| `bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests/src/Kernel/NetworkRegistryTest.php` | OK (43 tests, 393 assertions) |
| `bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests/src/Kernel/SettingsConfigTest.php` | OK (13 tests, 179 assertions) |
| `bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests` (full module suite, final tree ae13bde; includes RpcLayerIsolationTest and HappyPathEndpointsTest) | OK (353 tests, 3454 assertions), exit 0, 05:33 (21-10's 324 + 16 + 13) |
| `grep -c "AdminHtmlRouteProvider" src/Entity/SafeNetwork.php` (measured) | 1 |
| `grep -c "RPC addresses (tried in order)" src/Form/SafeNetworkForm.php` | 1 |
| `grep -c "function validationErrors" src/Entity/SafeNetwork.php` | 1 |
| `grep -c "fresh_seconds: 60" config/install/safe_smart_accounts.settings.yml` | 1 |
| `! grep -nE "chain_id\|rpc_url\|safe_service_url\|0x[0-9a-fA-F]{40}"` over the settings YAML and SafeSettingsForm.php | no lines |
| phpcs (Drupal, DrupalPractice) on every created or modified PHP/YAML file | clean |
| `src/Rpc`, `src/Abi` | untouched (D-30); RpcLayerIsolationTest's subject unchanged |

Every PHPUnit call ran after the 21-VALIDATION slot check, one path per call, at most one from this session at a time. repos/group_treasury was not touched, so its suite was not run.

## Dev site (fresh3.ddev.site), read-only

- `ddev drush cr` succeeded; `curl /user/login` → **200**.
- As uid 1 through a `drush uli` cookie jar, GET only (nothing submitted or saved):
  - `/admin/config/safe-accounts/networks` → 200, title "Networks", rows `Ethereum Sepolia | ethereum_sepolia | 11155111 | Yes | 2` and `Base Sepolia | base_sepolia | 84532 | Yes | 3`, "Add network" action
  - `/admin/config/safe-accounts/networks/add` → 200, "Add network", with "RPC addresses (tried in order)", "Explorer account link", "Explorer payment link", "Native currency decimals", "Contract addresses"
  - `/admin/config/safe-accounts/networks/ethereum_sepolia` → 200, "Edit Ethereum Sepolia", chain ID 11155111 and the Pocket/Blockscout values filled in
  - `/admin/config/safe-accounts/networks/base_sepolia/delete` → 200, the confirmation page (not submitted)
  - `/admin/config/safe-accounts/settings` → 200, the RPC fields showing 8 / 3 / 60 / 15 (the fallbacks: the site's active config still has the old keys, as the plan expects), "Manage networks"
  - `/admin/config/services` → 200, lists "Networks"
- `\Drupal::entityDefinitionUpdateManager()->getChangeSummary()` (read-only `php:eval`) → empty. Swapping `allowed_values` for `allowed_values_function` and dropping the default doesn't change the storage schema, so the status report shows no mismatch. The installed definition and the column default reach the site in 21-28, as planned; no entity update was run here.
- No module was enabled or uninstalled, no config imported or set, no entity saved.

## Decisions Made

See `key-decisions` in the frontmatter.

## Deviations from Plan

1. **[Plan vs code] `validationErrors()` has a third parameter.** The plan's `validationErrors(array $values, ?string $self_id)` can't check duplicate chain IDs without the other entries, and the module CLAUDE.md forbids `\Drupal::service()` in classes. The added optional `array $chain_ids` (id => chain ID) keeps the planned name and first two parameters. Commit `a5cbff5`.
2. **[Rule 1 - test harness] `op => 'Save'` in programmatic submissions.** Without a triggering-element value, a programmed `EntityForm` ran only the form-level `::submitForm`, never the Save button's `::save`, so the Task 1 test could not save. The helper now names the button; the change went into the GREEN commit `fa39843` (test helper only, no assertion changed). Likewise a programmed checkbox is unchecked with `NULL`, not `0`, in SettingsConfigTest (`ae13bde`).
3. **[Rule 1 - bug] Settings submit saved form internals.** The old `submitForm()` called `setData($form_state->getValues())`, writing `form_build_id`, `form_id`, `op` and `actions` into the config, which strict schema rejects (seen in the Task 3 RED). The new submit saves only `rpc`, `ui`, `security` (and `_core`) and drops `drupal_flush_all_caches()`. Commit `ae13bde`.
4. **[Rule 2 - small additions]**
   - Saving the settings form drops legacy keys (new test `testSavingDropsLegacyKeys`), so an existing site's settings match the new schema after one save, with no `hook_update_N` (CLAUDE.md).
   - The machine-name exists callback refuses `add`, whose path the add form takes (an entry with id `add` could never be edited).
   - Extra form cases beyond the plan's five: a token line without a label and a bad contract slot; extra settings cases for each bound (8 cases).
   - The form has a Weight field (the entity has a weight; the plan's label list doesn't name it) and attaches the 21-10 error summary.
   Commits `fa39843`, `a5cbff5`, `ae13bde`.
5. **[Plan wording] Install YAML carries `ui` defaults.** The behavior expects the installed config to have `rpc`, `ui` and `security` keys "only"; the old YAML had no `ui`, so the form's old fallbacks (true, true, 20) were added. `security` stays schema-only, as the behavior allows.

No must_have was weakened.

## Deferred Items

- `repos/safe_smart_accounts/CLAUDE.md` § "Network Configuration" / "Adding New Networks" still tells contributors to edit `safe_smart_accounts.settings.yml` and the network field's `allowed_values`. Both are now wrong (add a registry entry instead). Docs-only, outside this plan's files.
- `html/modules/custom/localnodes_platform/modules/localnodes_web3/tests/src/Kernel/DefaultNetworksTest.php` (`testInstallHookWritesNoSafeNetworkData`) has a docblock saying the settings config "still ships its legacy network mapping". The assertion (settings unchanged by the install hook) still holds; only the comment is stale. fresh3 file, outside this plan.

## Steps skipped under the orchestrator's rule 3

- Every `state.*` verb: `state.advance-plan`, `state.update-progress`, `state.record-metric`, `state.add-decision` (one per key decision) and `state.record-session`. STATE.md was not touched.
- `requirements.mark-complete CHAIN-04` was not run.
- `roadmap update-plan-progress 21` **was** run, because ROADMAP.md had no other uncommitted hunk. It checked 21-11 and moved the Phase 21 row from `12/46` to `13/46`; only that hunk is committed.

## Threat surface

No surface beyond the plan's threat model.
- **T-21-27:** the four routes need `administer safe smart accounts` (restrict access); access tested for an admin and a non-admin on collection, add, edit and delete.
- **T-21-28:** the form and preSave share `validationErrors()`, so https (plain http only to loopback) is enforced on both paths; RPC URLs are still never sent to the browser.
- **T-21-29:** timing fields are bounded in the element and re-checked in `validateForm()`.

## Known Stubs

None.

## Self-Check: PASSED

- FOUND: repos/safe_smart_accounts/src/SafeNetworkListBuilder.php, src/Form/SafeNetworkForm.php, safe_smart_accounts.links.menu.yml, safe_smart_accounts.links.action.yml, tests/src/Kernel/SafeNetworkFormTest.php, tests/src/Kernel/SettingsConfigTest.php
- FOUND: tdd-red/21-11-task{1,2,3}-red.{json,xml} and -console.txt (9 files)
- FOUND in ssa 21-real-reads (merge-base --is-ancestor): 6702326, fa39843, d8251bc, a5cbff5, fc9dfd3, ae13bde; working tree clean
- repos/group_treasury untouched (HEAD 46e6174, clean); repos/siwe_login untouched
