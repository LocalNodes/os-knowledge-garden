# Phase 25: Group Governance (Snapshot + Zodiac + Hats) - Pattern Map

**Mapped:** 2026-11-07
**Files analyzed:** 38 new or modified file groups (3 new repos, the R1-R5 requests, localnodes_web3, provisioning, tests)
**Analogs found:** 31 / 38

## Read first: boundaries and tracked-source notes

- Every analog below is git-tracked source. The SSA and GT paths are read from the working trees of `repos/safe_smart_accounts` and `repos/group_treasury`, both on branch `21-real-reads` (Phase 21, still open). Line numbers are for that branch on 2026-11-07 and can move before Phase 21 closes. Re-check them when the R-wave starts.
- **Phase 25 edits nothing in `repos/safe_smart_accounts`, `repos/group_treasury` or `repos/siwe_login`** (D-11, D-12). R1-R5 (D-22) are listed below as "external request, analog in SSA", and they run as Phase 25's first wave only after Phase 21 closes.
- New code goes in three new local repos (D-20): `repos/safe_governance` (with submodule `modules/safe_governance_group`), `repos/gas_sponsor`, and `repos/gas-sponsor-relayer`. None exists yet. The first two copy SSA/GT's repo shape. The relayer has **no local Node service analog** (see "No Analog Found").
- `../localnodes-onboarding` (the Nitro app) is **not on this machine**. Only `fresh3-work` is under `/home/localnodes/work`. No file in the tracked tree imports `viem` today.
- The Phase 21 e2e files that plans 21-40..46 will create (`tests/e2e/playwright.config.ts`, `helpers/chain.ts`, `helpers/site.ts`, `*.e2e.ts`, `run.sh`, `seed-e2e.php`) **don't exist yet**. Only `tests/e2e/fork/` (21-39) is tracked. Phase 25's Synpress judge specs must copy from those files once they land; until then, the plan names them as a dependency.
- 21-PATTERNS.md already maps the SSA internals (EthRpcClient, SafeNetwork, kernel base, fixtures, guard test, settings.php). This map points to it instead of repeating it.

## File Classification

| New/Modified File | Role | Data Flow | Closest Analog | Match Quality |
|---|---|---|---|---|
| `repos/safe_governance/safe_governance.info.yml`, `composer.json`, `README.md`, `.gitlab-ci.yml` | config | n/a | `repos/safe_smart_accounts/safe_smart_accounts.info.yml`, `composer.json` | exact |
| `repos/safe_governance/safe_governance.services.yml` | config (DI) | n/a | `repos/safe_smart_accounts/safe_smart_accounts.services.yml` | exact |
| `repos/safe_governance/config/schema/safe_governance.schema.yml` (incl. `safe_smart_accounts.network.*.third_party.safe_governance`) | config schema | n/a | `repos/safe_smart_accounts/config/schema/safe_smart_accounts.schema.yml` | role-match |
| `src/Snapshot/HubClient.php` | service | request-response (GraphQL read + sequencer POST) | `repos/safe_smart_accounts/src/Rpc/EthRpcClient.php` (+ interface) | role-match |
| `src/Snapshot/TypedData.php` (EIP-712 Space/Proposal/Vote, SafeMessage digest) | utility | transform | `repos/safe_smart_accounts/src/Service/SignatureVerifier.php` (digest + ecrecover), `src/Abi/AbiEncoder.php` | role-match |
| `src/Reality/ModuleCodec.php`, `src/Hats/HatsCodec.php`, `src/Ens/EnsV2Codec.php`, `src/Safe/MultiSendCodec.php` | utility (codec) | transform | `repos/safe_smart_accounts/src/Abi/AbiEncoder.php` + `src/Safe/Selectors.php` | exact |
| `src/Governance/Contracts.php` (Zodiac/Hats/MultiSend constant table, if kept) | utility | n/a | `repos/safe_smart_accounts/src/Safe/CanonicalDeployments.php` | exact |
| `src/Entity/SafeGovernance.php` (revisionable, one per Safe+network, D-13) | model (content entity) | CRUD | `repos/safe_smart_accounts/src/Entity/SafeTransaction.php` | role-match (not revisionable) |
| `src/Entity/GovernanceProposal.php` (hub mirror) | model (content entity) | CRUD | `repos/safe_smart_accounts/src/Entity/SafeTransaction.php` | role-match |
| `src/Service/PassRule.php` | service (pure) | transform | `repos/safe_smart_accounts/src/Service/PaymentState.php` | role-match |
| `src/Service/ModuleReceiptVerifier.php` (or via R2) | service | request-response | `repos/safe_smart_accounts/src/Service/ReceiptVerifier.php` | exact |
| `src/Service/ExecutionPipeline.php`, `WrongAnswerCheck.php`, `HostPowerCheck.php` | service | batch / event-driven | `ReceiptStatusUpdater.php` (applies verdicts), `SafeReader.php` (reads) | partial |
| `src/Plugin/QueueWorker/*` + `hook_cron()` | worker | batch | none in custom code or owned repos | **no analog** |
| `src/Controller/*` JSON routes (vote, proposal, settings-signature POST) | controller | request-response | `repos/safe_smart_accounts/src/Controller/SafeTransactionController.php::signTransaction()` + `JsonErrorTrait.php` | exact |
| `safe_governance.routing.yml`, `.permissions.yml` | route | request-response | `repos/safe_smart_accounts/safe_smart_accounts.routing.yml` lines 115-128 | exact |
| `js/*.js` (sign vote, sign proposal, sign SafeMessage) | component (Drupal behavior) | request-response | `repos/safe_smart_accounts/js/safe-deployment.js` (CSRF + POST), `js/components.js` (behaviors + once) | role-match |
| `templates/*.html.twig` (proposal row, results bar, setup progress) | component | n/a | `repos/safe_smart_accounts/templates/safe-receipt-panel.html.twig`, `src/Ui/SafeUi.php` | exact |
| `modules/safe_governance_group/*.info.yml`, `.links.task.yml` ("Votes" tab), `.routing.yml`, `.group.permissions.yml` | route/config | request-response | `repos/group_treasury/group_treasury.links.task.yml`, `.routing.yml`, `.group.permissions.yml` | exact |
| `modules/safe_governance_group/*.module` (membership hooks -> approval queue) | hook | event-driven | `repos/group_treasury/group_treasury.module` lines 392-470 | exact |
| `modules/safe_governance_group/src/Access/*` | middleware (access) | request-response | `repos/group_treasury/src/Access/TreasuryAccessControlHandler.php` | exact |
| `modules/safe_governance_group/src/Controller/*` + forms (V1-V8 screens) | controller/form | CRUD | `repos/group_treasury/src/Controller/GroupTreasuryController.php`, `src/Form/TreasuryTransactionProposeForm.php` | exact |
| `repos/gas_sponsor/` info/composer/services | config | n/a | SSA as above | exact |
| `repos/gas_sponsor/src/GasSponsorInterface.php` + `SelfHostedRelayer` backend | service | request-response (HTTP to container) | `repos/safe_smart_accounts/src/Rpc/EthRpcClientInterface.php` + `EthRpcClientFactory` | role-match |
| `repos/gas_sponsor/src/Controller/StewardStatus.php` (V10) | controller | request-response | `GroupTreasuryController::treasuryTab` + `SafeUi` | role-match |
| `repos/gas-sponsor-relayer/**` (Node 24 + viem, `node:http`, `node:sqlite`, `node:test`) | service (standalone) | request-response + background watcher | none | **no analog** |
| `repos/gas-sponsor-relayer/Dockerfile`, compose service | config | n/a | `docker-compose.yaml` qdrant service (lines 83-92) | partial |
| R1 `AbiEncoder` types (external request) | utility | transform | `repos/safe_smart_accounts/src/Abi/AbiEncoder.php` | in-place change, SSA |
| R2 `ReceiptVerifier` event-from-address check (external request) | service | request-response | `ReceiptVerifier::deployment()` | in-place change, SSA |
| R3 `SignatureVerifier` SafeMessage digest (external request) | service | request-response | `SignatureVerifier::verify()` lines 113-160 | in-place change, SSA |
| R4 T5 form values -> `{to,value,data,operation}` (external request) | service | transform | `repos/group_treasury/src/Form/TreasuryTransactionProposeForm.php` | in-place change, GT/SSA |
| R5 sponsored execute + cancelled-nonce filler, behind a setting (external request) | service | request-response | `SafeTransactionController::executeTransaction()` (line 299) | in-place change, SSA |
| `localnodes_web3/config/install/safe_smart_accounts.network.{ethereum,base}_sepolia.yml` (fill `reality`, `hats`; add `third_party_settings.safe_governance`) | config | n/a | same files (lines 25-34) | exact |
| `localnodes_web3/localnodes_web3.info.yml` (+ deps) and `.install` | config | n/a | same files | exact |
| `docker-compose.yaml` (relayer service, `SPONSOR_RELAYER_*` env) | config | n/a | `docker-compose.yaml` qdrant + opensocial env | exact |
| `.github/workflows/provision-instance.yml` (generate key, mask, `update_env`) | config (CI) | n/a | same file, `update_env` lines 148-163, calls 212-214 | exact |
| `.ddev/docker-compose.relayer.yaml` | config | n/a | `.ddev/docker-compose.qdrant.yaml` | exact |
| PHPUnit Unit (codecs, TypedData, PassRule, hat id) | test | n/a | `repos/safe_smart_accounts/tests/src/Unit/Abi/AbiEncoderTest.php` | exact |
| PHPUnit Kernel (entity, routes, approval queue, Group glue) | test | n/a | `SafeKernelTestBase.php`, `repos/group_treasury/tests/src/Kernel/GroupTreasuryKernelTestBase.php` | exact |
| Canned RPC + canned hub fixtures, test decorator module | test | n/a | `tests/modules/safe_smart_accounts_rpc_fixture/src/FixtureRpcClient.php`, `tests/fixtures/rpc/*.json` + `capture.sh` | exact |
| Fork tests (anvil, Zodiac/Hats/Reality vendored artifacts) | test | n/a | `tests/e2e/fork/fork.sh`, `forks.json`, `vendor/safe-1.4.1/*.json`, `vendor/SOURCES.md` | exact |
| Vitest JS behavior tests (`tests/web3/*.test.ts`) | test | n/a | `tests/web3/group-treasury-forms.test.ts` | exact |
| a11y specs (`tests/a11y/governance*.spec.ts`) | test | n/a | `tests/a11y/overview.spec.ts`, `helpers/axe.ts`, `seed*.php` | exact |
| Synpress judge specs (vote job, execute job, zero-ETH account) | test (e2e) | n/a | Phase 21-40..46 files (planned, not yet on disk) | **dependency, no analog yet** |

## Pattern Assignments

### Module shell: `repos/safe_governance/` and `repos/gas_sponsor/` (info, composer, README)

**Analog:** `repos/safe_smart_accounts/safe_smart_accounts.info.yml` and `composer.json` (whole files, 12 and 23 lines).

```yaml
name: Safe Smart Accounts
type: module
core_version_requirement: ^10 || ^11
package: Web3/Blockchain
dependencies:
  - drupal:user
  - siwe_login:siwe_login
php: 8.2
```
```json
{ "name": "drupal/safe_smart_accounts", "type": "drupal-module", "license": "GPL-2.0-or-later",
  "require": { "php": ">=8.2", "drupal/core": "^10 || ^11", "brick/math": "^0.17 || ^1.0", "kornrunner/keccak": "^1.0" },
  "autoload": { "psr-4": { "Drupal\\safe_smart_accounts\\": "src/" } } }
```
Copy this shape. `safe_governance` depends on `safe_smart_accounts:safe_smart_accounts`; `safe_governance_group` adds `group:group` and `group_treasury:group_treasury`. Don't copy SSA's tracked `CLAUDE.md` (D-03: no agent files). For `.gitlab-ci.yml` see 21-PATTERNS § "`.gitlab-ci.yml` (both module repos)".

### `safe_governance.services.yml` and `gas_sponsor.services.yml`

**Analog:** `repos/safe_smart_accounts/safe_smart_accounts.services.yml` lines 25-85. Each service has a comment saying what it reads and which threat-model row it serves; a logger channel is declared once and injected.

```yaml
  logger.channel.safe_smart_accounts:
    parent: logger.channel_base
    arguments: ['safe_smart_accounts']

  safe_smart_accounts.eth_rpc_client:
    class: Drupal\safe_smart_accounts\Rpc\EthRpcClient
    factory: ['Drupal\safe_smart_accounts\Rpc\EthRpcClientFactory', 'create']
    arguments: ['@http_client', '@config.factory', '@logger.channel.safe_smart_accounts']

  safe_smart_accounts.receipt_verifier:
    class: Drupal\safe_smart_accounts\Service\ReceiptVerifier
    arguments: ['@safe_smart_accounts.eth_rpc_client', '@logger.channel.safe_smart_accounts']
```
New services inject `@safe_smart_accounts.eth_rpc_client`, `@safe_smart_accounts.safe_reader`, `@safe_smart_accounts.network_registry`, `@safe_smart_accounts.signature_verifier` and `@safe_smart_accounts.receipt_verifier` by id. Never construct them. `gas_sponsor.relayer` uses the factory form, so URL and token come from settings.php/env.

### `src/Snapshot/HubClient.php` (service, request-response)

**Analog:** `repos/safe_smart_accounts/src/Rpc/EthRpcClientInterface.php` (whole file, 37 lines) and `EthRpcClient.php` (mapped in 21-PATTERNS § EthRpcClient).

Copy: one interface that consumers type-hint, so a test module can decorate it with canned answers; a docblock that lists the exceptions; the result returned "exactly as returned... Never a default."
```php
interface EthRpcClientInterface {
  /**
   * @return mixed
   *   The JSON-RPC "result" exactly as returned (a string, an array or NULL).
   *   Never a default.
   * @throws \InvalidArgumentException
   * @throws \Drupal\safe_smart_accounts\Rpc\RpcException
   */
  public function call(RpcEndpointInterface $endpoint, string $method, array $params): mixed;
}
```
Hub URLs (`snapshot_hub`, `snapshot_sequencer`) come from the network's `third_party_settings.safe_governance`, never literals. Use Guzzle `@http_client` with the same timeout settings as `EthRpcClientFactory`. Retry and back off on HTTP 429 (RESEARCH pitfall 12).

### Codecs: `ModuleCodec`, `HatsCodec`, `EnsV2Codec`, `MultiSendCodec`, `TypedData` (utility, transform)

**Analog:** `repos/safe_smart_accounts/src/Abi/AbiEncoder.php` (final class, static methods `call()` line 37, `callWith()` line 67, `encode()` line 92) and `src/Safe/Selectors.php` (whole file).

Selector constants pattern (`Selectors.php` lines 20-48):
```php
final class Selectors {
  /**
   * Safe getTransactionHash(...) returns (bytes32), the safeTxHash.
   * ... the server never reimplements the hashing (21-34).
   */
  public const GET_TRANSACTION_HASH = '0xd8d11f78';
  public const EXECUTION_SUCCESS_TOPIC = '0x442e715f...';
}
```
Each codec keeps its selectors and topics as constants with the Solidity signature in the docblock. Each gets a unit test asserting `'0x' . substr(Keccak::hash($sig, 256), 0, 8)` (copy `AbiEncoderTest::testGetTransactionHashSelectorMatchesKeccak`, lines 28-33). Use `AbiEncoder::callWith($selector, $types, $values)`. `string`, `bool`, `uint32`, `uint64` and arrays need R1 first. Until R1 lands, the codecs must not ship their own encoder (no duplicate ABI layer). Per RESEARCH "Don't hand-roll", ModuleCodec results are cross-checked against the module's own `getTransactionHash`/`getQuestionId` views over `eth_call`.

### `src/Governance/Contracts.php` (Zodiac, Hats, MultiSend, CreateCall known addresses)

**Analog:** `repos/safe_smart_accounts/src/Safe/CanonicalDeployments.php` lines 25-60, 105-156 (`SLOTS`, private `ADDRESSES` keyed by version then slot, `addresses()`, `isCanonical()`). Use it only to **check** registry values (the "Is this the canonical Zodiac mastercopy?" check). Runtime addresses always come from the registry plus third-party settings (D-10; "no literal addresses" guard, 21-PATTERNS § guard test).

### `src/Entity/SafeGovernance.php`, `GovernanceProposal.php` (content entity, CRUD)

**Analog:** `repos/safe_smart_accounts/src/Entity/SafeTransaction.php` (annotation lines 16-40: `@ContentEntityType`, `id`, `handlers`, `base_table`, `entity_keys`), with its interface, `SafeTransactionAccessControlHandler.php` and `SafeTransactionListBuilder.php`. SafeTransaction isn't revisionable. For SafeGovernance add `revision_table`, `revision_metadata_keys` and `RevisionLogEntityTrait` from Drupal core (no local revisionable analog). Store uint256 hat ids as decimal strings, as SSA stores `value`.

### `src/Service/ModuleReceiptVerifier.php` (or a call into R2)

**Analog:** `repos/safe_smart_accounts/src/Service/ReceiptVerifier.php` lines 1-80. Copy the four-verdict contract and the "never changes an entity" rule:
```php
class ReceiptVerifier {
  public const CONFIRMED = 'confirmed';
  public const PENDING = 'pending';
  public const FAILED = 'failed';
  public const UNVERIFIED = 'unverified';

  public function __construct(
    private readonly EthRpcClientInterface $client,
    private readonly LoggerInterface $logger,
  ) {}

  public function deployment(SafeNetworkInterface $network, string $tx_hash, string $claimed_address): string {
    self::assertHash($tx_hash);
    if (!Address::isValidFormat($claimed_address)) {
      throw new \InvalidArgumentException('The claimed Safe address is malformed.');
    }
    $factory = $network->getContracts()['safe_proxy_factory'] ?? '';
    if ($factory === '') {
      $this->logger->warning('Network @network has no Safe proxy factory set, so ... stays unverified.', [...]);
```
"Carried out" (GOV-04) requires CONFIRMED on an `ExecutionFromModuleSuccess(module)` log emitted by the Safe. The preferred home is R2 inside SSA. A Phase 25-side class is only a stopgap if R2 is refused.

### `PassRule`, `ExecutionPipeline`, `WrongAnswerCheck`, `HostPowerCheck`

**Analogs:** `repos/safe_smart_accounts/src/Service/PaymentState.php` (plain PHP state decision shared by view and API; copy for `PassRule`: a pure function, no I/O, fixture-tested) and `ReceiptStatusUpdater.php` (applies verdicts, keyvalue + time + logger injected; copy its constructor shape for `ExecutionPipeline`). `HostPowerCheck` reads through `SafeReader` (`SafeReaderInterface`) and `EthRpcClientInterface::call('eth_call', ...)`, like `SignatureVerifier::verify()` lines 128-136 (owner loop with `Address::equals`).

### JSON routes: vote, proposal, settings signature, relayer registration signature

**Analog:** `repos/safe_smart_accounts/src/Controller/SafeTransactionController.php::signTransaction()` lines 182-250, route definition `safe_smart_accounts.routing.yml` lines 115-128, and `src/Controller/JsonErrorTrait.php` (whole).

Route requirements to copy:
```yaml
  requirements:
    _custom_access: '\Drupal\...\Controller\...::...Access'
    _method: "POST"
    _format: 'json'
    _csrf_request_header_token: 'TRUE'
  options:
    no_cache: TRUE
```
Body pattern: decode JSON with a `BadRequestHttpException` on empty or invalid input; regex-check address and signature format; then **verify against the chain before storing anything** (`$this->signatureVerifier->verify(...)` line ~238: "Refusals store nothing"). Wrap the whole body: rethrow Symfony HTTP exceptions, answer anything else with `serverError($e, 'Signing a payment')`, which returns the fixed `{"error": "Something went wrong on our side."}` 500. For the vote route, also check that `from` equals the caller's linked address (copy `SignatureVerifier::linkedAddress()`, line 243, and the NOT_CALLER refusal, lines 114-116).

### `js/*.js` (sign vote, proposal, SafeMessage)

**Analogs:** `repos/safe_smart_accounts/js/components.js` lines 41-72 (`Drupal.behaviors.x = { attach(context) { once('key', selector, context).forEach(...) } }`) and `js/safe-deployment.js` lines 271-290 (CSRF fetch then POST):
```js
const tokenResponse = await fetch('/session/token?_=' + Date.now(), { ... });
...
headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': csrfToken }
```
Data (domain, typed message, route URL) comes from `drupalSettings` built server-side, like `NetworkRegistry::jsSettings()` (line 117). No bundler and no snapshot.js (21 D-01c). Wallet error wording goes through `js/wallet-errors.js` and in-flight states through `js/flow-panel.js`; attach to those SSA libraries as dependencies rather than copying them. 21-PATTERNS § JS covers the rest.

### Templates and UI helpers (V1-V10)

**Analog:** `repos/safe_smart_accounts/templates/safe-receipt-panel.html.twig` (header doc and `<section ... aria-labelledby>` with `<ol>` steps, `data-safe-step-status`, `aria-current="step"`) and `src/Ui/SafeUi.php` static render-array builders: `testNetworkBanner()` line 82, `inlineAlert()` line 231, `receiptPanel()` line 279, `organizerNetworkLabel()` line 393. Reuse `SafeUi::testNetworkBanner()` and `receiptPanel()` directly on vote and setup screens (UI-SPEC: banner on every money or vote screen; setup progress V7 = receipt panel). Declare new templates in `hook_theme()` as `group_treasury_theme()` does (`group_treasury.module` line 21).

### `modules/safe_governance_group/` (Group glue: Votes tab, approval queue)

**Tab analog:** `repos/group_treasury/group_treasury.links.task.yml` lines 1-6:
```yaml
group_treasury.treasury_tab:
  route_name: group_treasury.treasury
  base_route: entity.group.canonical
  title: "Group fund"
  weight: 50
```
Use "Votes" with weight 51, and child tasks as at lines 8-32.
**Routes:** `group_treasury.routing.yml` lines 1-40 (`/group/{group}/...`, `_custom_access` to an Access handler, `group: \d+`, `parameters: group: type: entity:group`).
**Group permissions:** `group_treasury.group.permissions.yml` (whole file, checked through `$membership->hasPermission()`). Add `vote`, `propose`, `manage group voting` and `approve new members`.
**Access:** `src/Access/TreasuryAccessControlHandler.php` (`accessView` line 28, `accessManage` line 43, `accessPropose` line 58, shared `checkTreasuryAccess()` line 122).
**Membership hooks -> approval queue:** `group_treasury.module` lines 392-470. Implement both the `group_content_*` (Group 2.x) and `group_relationship_*` (3.x) hook names, and route both into one helper wrapped in `try { } catch (\Throwable $e) { logger->error(...) }` so the membership save always completes:
```php
function group_treasury_group_relationship_insert($entity) {
  _group_treasury_handle_membership_change($entity, 'insert');
}
function _group_treasury_handle_membership_change($relationship, $operation) {
  try {
    _group_treasury_sync_signers($relationship, $operation);
  }
  catch (\Throwable $e) {
    \Drupal::logger('group_treasury')->error('Keeping the group fund approvers in step with membership @id failed: @class.', [...]);
  }
}
```
Safe lookup: `GroupTreasuryService::getTreasury(GroupInterface $group): ?SafeAccountInterface` (line 54) through service `group_treasury.treasury_service` (check the id in `group_treasury.services.yml`).
**Screens:** `GroupTreasuryController::treasuryTab` / `treasuryTitle` and `src/Service/TreasuryViewBuilder.php` (lazy builder, mapped in 21-PATTERNS). The V5 payment proposal reuses `src/Form/TreasuryTransactionProposeForm.php` through R4, not a copy.

### `repos/gas_sponsor/` (client module)

**Interface analog:** `EthRpcClientInterface` + `EthRpcClientFactory` (factory reads config, client reads none; D-30 comment in services.yml lines 25-30). `GasSponsorInterface` is intent-based (RESEARCH Pattern 5 "WAAP-F3 seam"). Ship one implementation, `SelfHostedRelayer`. A plugin manager has **no local analog** (no `DefaultPluginManager` subclass in custom code or owned repos). Ponytail note: a single service behind an interface, swapped by a service alias, covers WAAP-F3 without a plugin manager. Add the manager when a second backend exists.
**Bearer token and URL:** read from `settings.php` `$settings`/`getenv()` like the existing `ETHEREUM_PROVIDER_URL` and `RESEND_API_KEY` overrides (21-PATTERNS § settings.php). Never in config export.
**StewardStatus (V10):** render like `GroupTreasuryController::treasuryTab` with `SafeUi::amount()` (line 160) and `updatedStamp()` (line 184).

### `localnodes_web3` defaults

**Analog:** `html/modules/custom/localnodes_platform/modules/localnodes_web3/config/install/safe_smart_accounts.network.ethereum_sepolia.yml` lines 1-34. Fill `contracts.reality` and `contracts.hats` (lines 30-31), add `safe_governance` under `dependencies.module`, and add a `third_party_settings: safe_governance:` block (MultiSend, CreateCall, Zodiac factory and mastercopy, ENS, hub URLs, `reality_template_id`). Base Sepolia: the same, with no ENS keys. Add `safe_governance`, `safe_governance_group` and `gas_sponsor` to `localnodes_web3.info.yml` dependencies. Any install-time default goes in `localnodes_web3_install()` (`.install` line 21), never `hook_update_N()` (CLAUDE.md). The fork harness reads these same YAMLs (`tests/e2e/fork/forks.json` `registry`), so new addresses show up in fork runs for free.

### Provisioning: `docker-compose.yaml`, `provision-instance.yml`, `.ddev/docker-compose.relayer.yaml`

- **Compose service:** copy `docker-compose.yaml` lines 83-92 (qdrant: pinned image, named volume, TCP healthcheck) for `gas-sponsor-relayer` (image `ghcr.io/localnodes/gas-sponsor-relayer:<pin>`, volume `relayer-data` for sqlite, add it to `volumes:` at line 94). Add `SPONSOR_RELAYER_URL`/`SPONSOR_RELAYER_TOKEN` to `opensocial.environment` in the `${VAR:-}` style of lines 20-23, and `depends_on` like lines 31-34. Don't expose a port: internal network only.
- **Key at provisioning:** `provision-instance.yml` `update_env` (lines 148-163) with the generated-secret pattern at lines 212-214 (`update_env "DB_PASSWORD" "$(openssl rand -hex 16)"`). The new step generates `K=0x$(openssl rand -hex 32)`, runs `echo "::add-mask::$K"` before any use, then `update_env "SPONSOR_RELAYER_PRIVATE_KEY" "$K"`.
- **DDEV:** copy `.ddev/docker-compose.qdrant.yaml` whole (container_name `ddev-${DDEV_SITENAME}-...`, `expose`, healthcheck, `com.ddev.*` labels). The key goes in a gitignored `.ddev/.env.relayer`.

### R1-R5 (external requests to the orchestrator; SSA/GT changes after Phase 21 closes)

| Request | Where it lands | Pattern to follow |
|---|---|---|
| R1 AbiEncoder `string`, `bool`, `uint32`, `uint64`, dynamic arrays | `repos/safe_smart_accounts/src/Abi/AbiEncoder.php` (`staticWord()` line 124, `bytesTail()` line 150, `uintWord()` line 178) | Extend in place; new cases in `tests/src/Unit/Abi/AbiEncoderTest.php` with viem-computed vectors |
| R2 "event X from address Y" | `src/Service/ReceiptVerifier.php` | Same verdict constants; topic constant in `Safe/Selectors.php`; `ReceiptVerifierTest` with a captured fixture |
| R3 SafeMessage digest verification | `src/Service/SignatureVerifier.php` (`verify()` lines 113-160; v 27/28 vs 31/32 branch) | A sibling method that reuses the owner check and ecrecover, with a different digest |
| R4 T5 values -> `{to,value,data,operation}` | `repos/group_treasury/src/Form/TreasuryTransactionProposeForm.php` -> new SSA/GT service | Extract, don't duplicate |
| R5 sponsored execute + cancelled-nonce filler | `src/Controller/SafeTransactionController.php::executeTransaction()` line 299, behind a setting in `config/install/safe_smart_accounts.settings.yml` + schema | Optional dependency on `gas_sponsor` (check `\Drupal::hasService()`, as GT checks for `safe_smart_accounts.safe_reader`, services.yml comment line 31) |

## Shared Patterns

### Fixed JSON 500 and log-only details
**Source:** `repos/safe_smart_accounts/src/Controller/JsonErrorTrait.php` (whole).
**Apply to:** every JSON route in safe_governance and gas_sponsor. Copy the trait into each module (it's 45 lines, and a cross-module trait import would couple the published APIs) or depend on SSA's. The planner picks one.

### Verify against the chain before storing
**Source:** `SafeTransactionController::signTransaction()` lines 236-240 and `SignatureVerifier::verify()`.
**Apply to:** vote and proposal forwarding, settings signatures, mint-batch signatures, relayer registration. "Refusals store nothing."

### Never trust the browser or the relayer for outcomes
**Source:** `ReceiptVerifier` docblock lines 16-29 (verdicts; UNVERIFIED never upgrades a status).
**Apply to:** setup batch, mint batches, execution ("Carried out"), ENS registration.

### Registry, not literals
**Source:** `NetworkRegistry::load()` / `forAccount()` (lines 41, 76) and `$network->getContracts()['slot'] ?? ''` with a logged warning when empty (`ReceiptVerifier` lines 73-80).
**Apply to:** all PHP and JS. Extend the 21 "no literal addresses" guard test to the new repos (21-PATTERNS § guard).

### Logger channel per module
**Source:** `safe_smart_accounts.services.yml` lines 22-24.

### Membership-event safety
**Source:** `group_treasury.module` lines 448-470 (catch `\Throwable`, log the class only).

## Test analogs

| Test kind | Analog | What to copy |
|---|---|---|
| Unit | `repos/safe_smart_accounts/tests/src/Unit/Abi/AbiEncoderTest.php` lines 1-40 | `declare(strict_types=1)`, `final class ... extends TestCase`, `@group <module>`, constants for vectors, selector-equals-keccak test |
| Kernel (SSA-side) | `repos/safe_smart_accounts/tests/src/Kernel/SafeKernelTestBase.php` (282 lines; mapped in 21-PATTERNS § Kernel base) | Module list, entity installs, mocked `http_client` |
| Kernel (Group-side) | `repos/group_treasury/tests/src/Kernel/GroupTreasuryKernelTestBase.php` lines 1-60 | Extends `GroupKernelTestBase`; Guzzle `MockHandler` + history (an unqueued request throws); settable clock; known Safe constants; "subclasses must declare their own @group". Analog for the approval-queue test: `MembershipChangeNonceTest.php` |
| Canned RPC | `tests/modules/safe_smart_accounts_rpc_fixture/src/FixtureRpcClient.php` lines 1-50 + `tests/fixtures/rpc/*.json` + `capture.sh` | A decorator module with a State-key scenario switch. Phase 25 adds its own `safe_governance_hub_fixture` decorating `HubClient`, with captured hub JSON |
| Fork | `tests/e2e/fork/fork.sh` lines 1-60, `forks.json`, `vendor/safe-1.4.1/*.json`, `vendor/SOURCES.md` | Vendor Zodiac mastercopy and factory, Hats, Reality 3.0 and Arbitrator artifacts the same way (SOURCES.md pins the commit); anvil dev keys only. Relayer `node:test` suites run against the same forks |
| Vitest (JS behaviors) | `tests/web3/group-treasury-forms.test.ts` lines 1-30 | Load the module's JS from `repos/...` in `node:vm` with stub Drupal/once; skip when the clone is absent |
| a11y | `tests/a11y/overview.spec.ts` lines 1-30, `helpers/axe.ts` (`checkA11y`), `playwright.config.ts`, `seed*.php`, `fixtures/canned-ai.ts` | Scope axe to the component; route network calls to canned bodies and fail on any unfulfilled live call (copy `ai-guard.ts` as a hub guard); run anonymous and member projects |
| Synpress judge | 21-40..46 planned files (`tests/e2e/playwright.config.ts`, `helpers/chain.ts`, `helpers/site.ts`, `payments.e2e.ts`, `run.sh`) | **Not on disk yet.** Phase 25 waves that add `governance.e2e.ts` depend on 21-45/46 landing |

## No Analog Found

| File | Role | Data Flow | Reason / what to use instead |
|---|---|---|---|
| `repos/gas-sponsor-relayer/**` (server, allowlist, cap, nonce queue, watcher, sqlite state) | standalone service | request-response + background | No Node service or viem code is tracked here, and `../localnodes-onboarding` isn't on this machine. Use RESEARCH Pattern 5 (API table, allowlist selectors, cap, nonce) and Node built-ins (`node:http`, `node:sqlite`, `node:test`). Copy only conventions from here: GPL header, `vendor/SOURCES.md` pinning, fork.sh for test chains, and `npm --before` + lockfile integrity from Phase 21's install gate |
| `src/Plugin/QueueWorker/*` + `hook_cron()` | worker | batch | No QueueWorker or cron hook in custom modules or owned repos. Use Drupal core's `#[QueueWorker]` attribute pattern. Keep workers thin and push logic into services that are kernel-testable |
| gas_sponsor plugin manager | service | n/a | None locally. Ship one service behind the interface (see the note above) |
| Revisionable content entity | model | CRUD | SafeTransaction isn't revisionable. Use core's revisionable entity keys |
| Synpress specs | e2e test | n/a | Depends on Phase 21-40..46 files |
| Relayer Dockerfile | config | n/a | The only Dockerfile is the Drupal multi-stage one. Use a plain `node:24-alpine` with `npm ci --ignore-scripts` |
| Snapshot hub canned fixtures | test data | n/a | Copy the `tests/fixtures/rpc/capture.sh` + README convention for `tests/fixtures/hub/` |

## Metadata

**Analog search scope:** `repos/safe_smart_accounts` (21-real-reads), `repos/group_treasury` (21-real-reads), `html/modules/custom/**`, `tests/{a11y,web3,e2e}`, `docker-compose.yaml`, `.ddev/`, `.github/workflows/provision-instance.yml`, `.planning/workstreams/v4/phases/21-*/21-PATTERNS.md` and 21-39..46 plans. `repos/siwe_login` was not opened (D-11).
**Files scanned:** about 45 read in part.
**Pattern extraction date:** 2026-11-07
