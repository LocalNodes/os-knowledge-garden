# Phase 21: Real Safe Reads & Balances - Pattern Map

**Mapped:** 2026-11-05
**Files analyzed:** 38 (new + modified, from 21-CONTEXT.md and 21-RESEARCH.md § Recommended Project Structure, § Happy-path map, § UX audit, § Gate design)
**Analogs found:** 33 / 38

## Tracked-source and boundary notes (read first)

- `repos/safe_smart_accounts` and `repos/group_treasury` are nested git repos (branch `1.0.x`). Every analog path below inside them was checked with `git -C repos/<module> ls-files` and is tracked. fresh3 root gitignores `/repos/` and `/html/modules/contrib`, so name paths as `repos/<module>/...`, never `html/modules/contrib/...` (that is the symlinked mirror).
- `repos/siwe_login/**` analogs are **READ ONLY**. siwe_login is on Phase 19's `waap-connector` branch (checked: `git -C repos/siwe_login branch --show-current` = `waap-connector`). Copy the shape into the new modules' own files; never import a siwe_login class (e.g. `ContractWalletDetector`, `SiweMessageParser::toChecksumAddress`), never edit anything under it.
- `SafeConfiguration`'s annotation names a `Drupal\safe_smart_accounts\Form\SafeConfigurationForm` handler that **does not exist** (not in `ls-files src/Form`). Don't copy that handler block blindly into `SafeNetwork`; ship a real `SafeNetworkForm`.
- Neither module has a `tests/` dir yet (Wave 0). Neither has a `.gitlab-ci.yml`.

## File Classification

| New/Modified File | Role | Data Flow | Closest Analog | Match Quality |
|---|---|---|---|---|
| `repos/safe_smart_accounts/src/Rpc/EthRpcClient.php` (new) | service | request-response (JSON-RPC over HTTP) | `repos/siwe_login/src/Service/ContractWalletDetector.php` (read-only) | exact |
| `repos/safe_smart_accounts/src/Rpc/RpcException.php` + `RpcTransportException`, `RpcRemoteException`, `RpcMalformedException`, `RpcChainMismatchException` (new) | utility (exceptions) | — | none in tree | no analog (RESEARCH Pattern 1) |
| `repos/safe_smart_accounts/src/Abi/AbiDecoder.php`, `AbiException`, `NotAContractException` (new) | utility | transform | none | no analog (RESEARCH Pattern 2) |
| `repos/safe_smart_accounts/src/Value/Address.php` (new) | utility (value object) | transform | none in tree (siwe checksum is off-limits) | no analog (RESEARCH; kornrunner/keccak) |
| `repos/safe_smart_accounts/src/Value/TokenAmount.php` (new) | utility (value object) | transform | none | no analog (RESEARCH Pattern 3) |
| `repos/safe_smart_accounts/src/Entity/SafeNetwork.php` + `SafeNetworkInterface.php` (new) | model (config entity) | CRUD | `repos/safe_smart_accounts/src/Entity/SafeConfiguration.php` | exact |
| `repos/safe_smart_accounts/src/SafeNetworkListBuilder.php` (new) | component (list builder) | CRUD | `repos/safe_smart_accounts/src/SafeConfigurationListBuilder.php` | exact |
| `repos/safe_smart_accounts/src/Form/SafeNetworkForm.php` (new) | form (EntityForm) | CRUD | `repos/safe_smart_accounts/src/Form/SafeSettingsForm.php` (admin form) | role-match |
| `repos/safe_smart_accounts/src/Network/NetworkRegistry.php` (new) | service | CRUD (read) | `repos/group_treasury/src/Service/GroupTreasuryService.php` (entity-storage service) | role-match |
| `repos/safe_smart_accounts/src/Service/SafeReader.php` (new) | service | request-response | `ContractWalletDetector::classify()` + `TreasuryAccessibilityChecker` (contract it replaces) | role-match |
| `repos/safe_smart_accounts/src/Service/BalanceReader.php` (new) | service | request-response | same as SafeReader | role-match |
| `repos/safe_smart_accounts/src/Service/ReceiptVerifier.php` (new) | service | request-response | same | role-match |
| `repos/safe_smart_accounts/src/Service/ChainSnapshotStore.php` (new) | service | CRUD (keyvalue) | none in tree (no keyvalue user) | no analog (RESEARCH Pattern 4) |
| `repos/safe_smart_accounts/safe_smart_accounts.services.yml` (modify) | config | — | itself, lines 1-20 | exact |
| `repos/safe_smart_accounts/config/schema/safe_smart_accounts.schema.yml` (modify: add `safe_smart_accounts.network.*`, drop mock/network/api keys) | config | — | itself (`safe_smart_accounts.settings: type: config_object`, :3-6) | exact |
| `repos/safe_smart_accounts/config/install/safe_smart_accounts.settings.yml` (modify: delete `network:`/`api:`, add `rpc:`) | config | — | itself | exact |
| `repos/safe_smart_accounts/safe_smart_accounts.routing.yml` + `.links.*.yml` (modify: network collection/admin routes) | route | — | `entity.safe_configuration.collection` (routing.yml:25-28) | exact |
| `repos/safe_smart_accounts/src/Service/SafeApiService.php`, mock half of `SafeBlockchainService.php` (delete) | service | — | — | n/a (deletion) |
| `repos/safe_smart_accounts/src/Form/SafeSettingsForm.php` (modify: drop mock toggles, per-network fields) | form | CRUD | itself | exact |
| `repos/safe_smart_accounts/src/Entity/SafeAccount.php` (modify: `allowed_values_function`) | model | CRUD | itself :89-99 | exact |
| `repos/safe_smart_accounts/src/Service/SafeTransactionService.php` (modify: nonce = max(chain, local+1); delete dead exec/status) | service | CRUD | itself `getNextNonce()` :405-431 | exact |
| `repos/safe_smart_accounts/src/Controller/SafeDeploymentController.php`, `SafeTransactionController.php` (modify: ReceiptVerifier in updateDeployment/executeTransaction) | controller | request-response | itself `updateDeployment()` :140-200 | exact |
| `repos/safe_smart_accounts/src/Form/SafeAccountCreateForm.php`, `SafeAccountFormTrait.php`, `SafeAccountManageForm.php`, `SafeTransactionForm*.php` (modify: UX U1-U13, U30-U35) | form | CRUD | themselves | exact |
| `repos/safe_smart_accounts/js/*.js` + `repos/group_treasury/js/treasury-deployment.js` (modify: chain from drupalSettings, Drupal.t, inline alerts, textContent) | component (Drupal behaviors) | event-driven | `SafeAccountCreateForm.php:398-406` (SettingsCommand payload) | exact |
| `repos/group_treasury/src/Form/TreasuryLinkForm.php` (new) | form | request-response + CRUD | `repos/group_treasury/src/Form/TreasuryReconnectForm.php` | exact |
| `repos/group_treasury/src/Form/TreasuryUnlinkForm.php` (new) | form (ConfirmFormBase) | CRUD | `TreasuryReconnectForm.php` (DI/route shape) + core ConfirmFormBase | role-match |
| `repos/group_treasury/src/Form/TreasuryRefreshForm.php` (new) | form | request-response | `TreasuryReconnectForm.php` | role-match |
| `repos/group_treasury/src/Service/TreasuryViewBuilder.php` (new, replaces `TreasuryAccessibilityChecker`) | service (lazy builder) | request-response | `repos/group_treasury/src/Service/TreasuryAccessibilityChecker.php` + `GroupTreasuryController::treasuryTab()` | exact (contract) |
| `repos/group_treasury/src/Controller/GroupTreasuryController.php` (modify) | controller | request-response | itself :66-88, :254-257, :317-333 | exact |
| `repos/group_treasury/templates/group-treasury-fund.html.twig` (new) | template | — | `repos/group_treasury/templates/group-treasury-error.html.twig` + `group_treasury_theme()` (group_treasury.module:16-40) | exact |
| `repos/group_treasury/group_treasury.routing.yml`, `.services.yml`, `.links.task.yml`, `.module` (modify) | route/config | — | themselves | exact |
| `repos/safe_smart_accounts/tests/src/Unit/**` and `repos/group_treasury/tests/src/Unit/**` (new) | test (unit) | — | `repos/siwe_login/tests/src/Unit/EnsResolverTest.php` (read-only) | exact |
| `repos/*/tests/src/Kernel/**` (+ a `*KernelTestBase`) (new) | test (kernel) | — | `repos/siwe_login/tests/src/Kernel/SiweKernelTestBase.php`, `ContractWalletTest.php`, `EndpointContractTest.php` (read-only) | exact |
| `repos/*/tests/src/Unit/Guard/NoMockNoLiteralTest.php` (new) | test (guard) | batch (file scan) | `html/modules/custom/social_ai_indexing/tests/src/Kernel/ObservabilityDefaultsTest.php` :40-91 | role-match |
| `repos/safe_smart_accounts/tests/fixtures/rpc/*.json` (new) | test fixture | — | `repos/siwe_login/tests/fixtures/spruceid/*.json` + `README.md` | exact |
| `repos/safe_smart_accounts/tests/modules/safe_smart_accounts_rpc_fixture/` (new, optional, RESEARCH OQ4) | test module | — | `repos/siwe_login/tests/modules/siwe_login_test/` | exact |
| `repos/*/.gitlab-ci.yml` (new) | config (CI) | — | `repos/siwe_login/.gitlab-ci.yml` (read-only) | exact |
| `html/modules/custom/localnodes_platform/modules/localnodes_web3/config/install/safe_smart_accounts.network.{ethereum_sepolia,base_sepolia}.yml` (new) | config | — | `html/modules/custom/localnodes_platform/config/install/key.key.gemini_api_key.yml` | role-match |
| `html/modules/custom/localnodes_platform/modules/localnodes_web3/localnodes_web3.install` (modify) | config (install hook) | — | itself :19-47 | exact |
| `html/modules/custom/localnodes_platform/modules/localnodes_web3/tests/src/Kernel/DefaultNetworksTest.php` (new) | test (kernel) | — | `.../localnodes_web3/tests/src/Unit/SmokeTest.php` (namespace/group) + `ObservabilityDefaultsTest.php` (installConfig assert) | role-match |
| `html/sites/default/settings.php` (modify: per-network RPC env overrides) | config | — | itself :115-133 (SIWE/web3 `getenv()` block) | exact |
| `composer.json` / `composer.lock` (modify: brick/math to `require`) | config | — | root `composer.json` :30-33 | exact |
| `scripts/ci/check-web3-gates.sh` (new) | utility (CI gate) | batch | `scripts/ops/image-identity.sh` (header/exit-code doc) + `scripts/check_token_parity.mjs` (repo-root resolution, exit 1 on mismatch) | role-match |
| `.github/workflows/web3-gates.yml` (new) | config (CI) | event-driven | `.github/workflows/build-image.yml` :1-21 | role-match |
| `tests/a11y/treasury.spec.ts` (new) | test (e2e/a11y) | — | `tests/a11y/upload.spec.ts` | exact |
| `tests/a11y/helpers/axe.ts` (modify: configurable RESULTS_DIR) | utility | file-I/O | itself :18-28 | exact |
| `tests/a11y/playwright.config.ts` (modify: add spec to STEWARD/MEMBER) | config | — | itself :24-26 | exact |
| `tests/a11y/seed-treasury.php` (new) or `seed.php` extension | utility (seed) | CRUD | `tests/a11y/seed.php` | exact |

## Pattern Assignments

### `repos/safe_smart_accounts/src/Rpc/EthRpcClient.php` (service, request-response)

**Analog:** `repos/siwe_login/src/Service/ContractWalletDetector.php` (READ ONLY, Phase 19 branch). Copy the loop shape, not the class.

**Constructor/DI** (line 70):
```php
public function __construct(ClientInterface $http_client, ConfigFactoryInterface $config, RpcProviderManager $providers, LoggerChannelFactoryInterface $logger) {
  $this->httpClient = $http_client;
  $this->configFactory = $config;
  ...
  $this->logger = $logger->get('siwe_login');
}
```

**Core loop: payload, per-URL try, explicit timeouts, log class only** (lines 89-122):
```php
$payload = ['jsonrpc' => '2.0', 'id' => 1, 'method' => 'eth_getCode', 'params' => [strtolower($address), 'latest']];
foreach ($this->rpcUrls() as $url) {
  try {
    $response = $this->httpClient->request('POST', $url, [
      'json' => $payload, 'timeout' => 3, 'connect_timeout' => 2, 'http_errors' => TRUE,
    ]);
    $data = json_decode((string) $response->getBody(), TRUE);
  }
  catch (\Throwable $e) { $this->warn($url, get_class($e)); continue; }
  if (!is_array($data) || isset($data['error'])) { ... continue; }
  $result = $data['result'] ?? NULL;
  if (!is_string($result) || !preg_match('/^0x[0-9a-f]*$/iD', $result)) { ... continue; }
  ...
}
return self::UNKNOWN;
```
**Deltas required by RESEARCH Pattern 1 (do not copy these parts):** `http_errors => FALSE` (Pocket may return errors on 4xx/5xx or 200), `allow_redirects => FALSE`, timeout 8 / connect 3 from `rpc:` settings; a JSON-RPC `error` is **thrown** as `RpcRemoteException` (deterministic, don't try next URL) rather than `continue`; never return a default (throw `$last`). URLs come from `SafeNetworkInterface::getRpcUrls()`, not settings. Add the per-request `eth_chainId` check. Log host only.

Inject `@http_client` (core `GuzzleHttp\Client` service); service id e.g. `safe_smart_accounts.eth_rpc_client`.

---

### `repos/safe_smart_accounts/src/Entity/SafeNetwork.php` (config entity)

**Analog:** `repos/safe_smart_accounts/src/Entity/SafeConfiguration.php` lines 1-72.

**Annotation pattern** (lines 13-56) — copy, retarget to `safe_network`, `config_prefix = "network"`, links under `/admin/config/safe-accounts/networks`, `admin_permission = "administer safe smart accounts"`:
```php
/**
 * @ConfigEntityType(
 *   id = "safe_configuration",
 *   label = @Translation("Safe Configuration"),
 *   label_collection = @Translation("Safe Configurations"),
 *   handlers = {
 *     "list_builder" = "Drupal\safe_smart_accounts\SafeConfigurationListBuilder",
 *     "access" = "Drupal\safe_smart_accounts\SafeConfigurationAccessControlHandler",
 *     "form" = {
 *       "add" = "Drupal\safe_smart_accounts\Form\SafeConfigurationForm",   // <- class missing in repo; SafeNetwork must ship its form
 *       "edit" = "...",
 *       "delete" = "Drupal\Core\Entity\EntityDeleteForm",
 *     },
 *   },
 *   config_prefix = "safe_configuration",
 *   admin_permission = "administer safe smart accounts",
 *   entity_keys = { "id" = "id", "label" = "label", "uuid" = "uuid" },
 *   links = { "collection" = "/admin/config/safe-accounts/configuration", ... },
 *   config_export = { "id", "label", "uuid", "safe_account_id", "signers", ... }
 * )
 */
class SafeConfiguration extends ConfigEntityBase implements SafeConfigurationInterface {
  protected $id;
  protected $label;
```
`config_export` for SafeNetwork = the RESEARCH schema keys (`id, label, chain_id, is_testnet, rpc_urls, explorer, native_currency, tokens, contracts, weight`). The access handler can be omitted (admin_permission suffices) or copied from `src/SafeConfigurationAccessControlHandler.php`. Enforce id ≤ 20 chars (`safe_account.network` is varchar(20)).

**Schema analog:** `config/schema/safe_smart_accounts.schema.yml` :3-6 (`safe_smart_accounts.settings: type: config_object, label, mapping:`); new block is `safe_smart_accounts.network.*: type: config_entity` verbatim from RESEARCH § Network registry design.

---

### `repos/safe_smart_accounts/src/SafeNetworkListBuilder.php`

**Analog:** `repos/safe_smart_accounts/src/SafeConfigurationListBuilder.php` lines 1-60.
```php
declare(strict_types=1);
namespace Drupal\safe_smart_accounts;
use Drupal\Core\Config\Entity\ConfigEntityListBuilder;
use Drupal\Core\Entity\EntityInterface;

class SafeConfigurationListBuilder extends ConfigEntityListBuilder {
  public function buildHeader() {
    $header['label'] = $this->t('Label');
    $header['id'] = $this->t('Machine name');
    ...
    return $header + parent::buildHeader();
  }
  public function buildRow(EntityInterface $entity) {
    $row['label'] = $entity->label();
    $row['id'] = $entity->id();
    ...
```
Columns for networks: Name, Machine name, Chain ID, Test network, RPC host count. Don't copy the `substr($safe_address, 0, 10) . '...'` short-ID logic here; the Short ID component belongs in the treasury template.

**Route analog:** `safe_smart_accounts.routing.yml` :25-28 (`entity.safe_configuration.collection: path: "/admin/config/safe-accounts/configuration" defaults: _entity_list: "safe_configuration"`), and :1-7 for `_permission: "administer safe smart accounts"`.

---

### `repos/safe_smart_accounts/safe_smart_accounts.services.yml` (modify)

**Current** (lines 1-20): `safe_smart_accounts.api_service` (`@http_client, @config.factory, @logger.factory`) and `blockchain_service` are the mock services; `transaction_service` injects both (line 12). Pattern for new entries:
```yaml
  safe_smart_accounts.transaction_service:
    class: Drupal\safe_smart_accounts\Service\SafeTransactionService
    arguments: ['@entity_type.manager', '@safe_smart_accounts.api_service', '@safe_smart_accounts.blockchain_service', '@logger.factory']
```
Replace `api_service`/`blockchain_service` args with `@safe_smart_accounts.safe_reader` (nonce). New services: `eth_rpc_client` (`@http_client`, `@config.factory`, `@logger.factory`), `network_registry` (`@entity_type.manager`), `safe_reader`, `balance_reader`, `receipt_verifier`, `snapshot_store` (`@keyvalue`, `@datetime.time`). Also update `repos/group_treasury/group_treasury.services.yml` :9-11, which wires `group_treasury.accessibility_checker` to `@safe_smart_accounts.api_service` — deleting SafeApiService breaks this until it's replaced.

---

### `repos/safe_smart_accounts/src/Entity/SafeAccount.php` (modify, network field)

**Current** (lines 89-99):
```php
$fields['network'] = BaseFieldDefinition::create('list_string')
  ->setLabel(t('Network'))
  ->setDescription(t('The Ethereum network where this Safe is deployed.'))
  ->setSettings([
    'allowed_values' => [
      'sepolia' => 'Sepolia Testnet',
      'hardhat' => 'Hardhat Local',
    ],
  ])
  ->setRequired(TRUE)
  ->setDefaultValue('sepolia')
```
Change to `'allowed_values_function' => '\Drupal\safe_smart_accounts\Network\NetworkRegistry::allowedValues'` (a static callable; options module schema supports it), drop `setDefaultValue`.

---

### `repos/safe_smart_accounts/src/Service/SafeTransactionService.php` (modify, nonce)

**Analog:** itself, call site :97 `$nonce = $this->getNextNonce($safe_account);` and `protected function getNextNonce(SafeAccount $safe_account): int` at :405 (local DB max only). Keep the signature; compute `max(onchain nonce(), local max + 1)` via SafeReader. On RPC failure: refuse with a typed error (never fall back to 0). Dead `executeTransaction()` (:214-280) and `updateTransactionStatuses()` (:281-330) are deleted.

---

### `repos/safe_smart_accounts/src/Controller/SafeDeploymentController.php` (modify, receipt verification)

**Analog:** itself, `updateDeployment()` lines 140-200 — keep access check, rate-limit, JSON parse and regex validation in this order, then insert `ReceiptVerifier::deployment()` after the "already associated" check:
```php
$access = $this->checkSafeAccountAccess($safe_account, 'edit');
if (!$access->isAllowed()) { throw new AccessDeniedHttpException(); }
$rate_limit_result = $this->checkRateLimit($safe_account);
if ($rate_limit_result !== TRUE) { return new JsonResponse(['error' => $rate_limit_result], 429); }
...
if (!preg_match('/^0x[a-fA-F0-9]{40}$/', $data['safe_address'])) {
  return new JsonResponse(['success' => FALSE, 'error' => 'Invalid Safe address format'], 400);
}
if (!preg_match('/^0x[a-fA-F0-9]{64}$/', $data['deployment_tx_hash'])) { ... 400 }
```
The JSON keys/status codes are the contract the kept JS relies on (D-01a); `HappyPathEndpointsTest` pins them before the change. Same treatment for `SafeTransactionController::executeTransaction()` (:247, `markExecuted($hash)` today). RPC failure → keep hash, stay pending, 200 (RESEARCH Pattern 6).

---

### JS (`repos/safe_smart_accounts/js/*.js`, `repos/group_treasury/js/treasury-deployment.js`) — chain data from drupalSettings

**Analog (server side of the hand-off):** `repos/safe_smart_accounts/src/Form/SafeAccountCreateForm.php` lines 398-406:
```php
// Pass deployment trigger and data to JavaScript via drupalSettings
$response->addCommand(new SettingsCommand([
  'safeSmartAccounts' => [
    'triggerDeployment' => TRUE,
    'safeAccountId' => $safe_account_id,
    'userId' => $user->id(),
  ],
], FALSE));
```
Extend the same `safeSmartAccounts` key with `network` (the Safe's id) and `networks[<id>] = {chainId, label, isTestnet, explorer: {name, txUrl, addressUrl}}`, built by `NetworkRegistry` (one method, reused by every page that attaches `safe_deployment` / `transaction_manager` / `configuration_manager` / `treasury_deployment`; for non-AJAX pages via `$build['#attached']['drupalSettings']`, cf. `GroupTreasuryController.php:555-556` library attaches). Literals to remove are listed in RESEARCH U22/U25. No framework, no build step (D-01c).

---

### `repos/group_treasury/src/Form/TreasuryLinkForm.php` (form, link existing Safe — D-02)

**Analog:** `repos/group_treasury/src/Form/TreasuryReconnectForm.php` (whole file, 132 lines). It is replaced by Link + Unlink.

**Imports + DI** (lines 3-55):
```php
namespace Drupal\group_treasury\Form;

use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\group\Entity\GroupInterface;
use Drupal\group_treasury\Service\GroupTreasuryService;
use Symfony\Component\DependencyInjection\ContainerInterface;

class TreasuryReconnectForm extends FormBase {
  public function __construct(GroupTreasuryService $treasury_service, TreasuryAccessibilityChecker $accessibility_checker) { ... }
  public static function create(ContainerInterface $container) {
    return new static(
      $container->get('group_treasury.treasury_service'),
      $container->get('group_treasury.accessibility_checker')
    );
  }
```
Add `declare(strict_types=1);` (the siwe/new-test convention) and inject `safe_smart_accounts.network_registry`, `safe_smart_accounts.safe_reader`, `entity_type.manager`, snapshot store.

**buildForm with group param + form_state stash** (lines 67-105):
```php
public function buildForm(array $form, FormStateInterface $form_state, ?GroupInterface $group = NULL): array {
  if (!$group) { return ['#markup' => $this->t('Invalid group.')]; }
  ...
  $form_state->set('group', $group);
  $form['network'] = ['#type' => 'select', '#title' => $this->t('Network'),
    '#options' => ['sepolia' => $this->t('Sepolia Testnet'), 'mainnet' => $this->t('Ethereum Mainnet')],   // <- literal list to replace with registry options
    '#default_value' => $treasury->getNetwork()];
  $form['actions'] = ['#type' => 'actions', 'submit' => ['#type' => 'submit', '#value' => $this->t('Verify and Reconnect')]];
```
**Submit + redirect** (lines 110-130): `$form_state->setRedirect('group_treasury.treasury', ['group' => $group->id()]);`. Move verification into `validateForm()` (5 ordered checks from RESEARCH Pattern 5) — the analog validates in submit and shows `messenger()->addError('Unable to reconnect: @error')`, which breaks P3 (error summary, `aria-invalid`).

**Relationship write:** `GroupTreasuryService::addTreasury()` (GroupTreasuryService.php:89-98):
```php
public function addTreasury(GroupInterface $group, SafeAccountInterface $safe_account): void {
  if ($this->hasTreasury($group)) { throw new \RuntimeException('Group already has a treasury'); }
  $group->addRelationship($safe_account, 'group_safe_account:safe_account');
  $this->cacheTagsInvalidator->invalidateTags($group->getCacheTags());
}
```
**Route analog:** `group_treasury.routing.yml` :28-40 (`group_treasury.reconnect`), copy for `/group/{group}/treasury/link` and `/unlink`, keeping `_custom_access: '\Drupal\group_treasury\Access\TreasuryAccessControlHandler::accessManage'`, `group: \d+`, `parameters: group: type: entity:group`. `accessManage()` (TreasuryAccessControlHandler.php:43-45) → `checkTreasuryAccess($group, $account, 'manage')`.

### `repos/group_treasury/src/Form/TreasuryUnlinkForm.php`
Same DI/route shape as above; extend `ConfirmFormBase`; submit calls `GroupTreasuryService::removeTreasury()` (:106-111) — note it does **not** invalidate cache tags today (addTreasury does); invalidate `$group->getCacheTags()` + `safe_snapshot:ID` in the form or fix the service.

### `repos/group_treasury/src/Form/TreasuryRefreshForm.php`
Same DI/route shape; FormBase POST gives the CSRF token. Flood/min-interval have no in-tree analog (core `flood` service, RESEARCH Pattern 4). Note `SafeDeploymentController::checkRateLimit()` exists as a homegrown limiter — do not copy it; use core flood.

---

### `repos/group_treasury/src/Service/TreasuryViewBuilder.php` (lazy builder; replaces TreasuryAccessibilityChecker)

**Analog (the contract being replaced):** `repos/group_treasury/src/Service/TreasuryAccessibilityChecker.php` lines 47-67:
```php
public function checkAccessibility(SafeAccountInterface $safe_account): array {
  try {
    $safe_info = $this->safeApiService->getSafeInfo($safe_account->getSafeAddress());
    return [
      'accessible' => TRUE,
      'safe_info' => $safe_info,
      'balance' => $safe_info['balance'] ?? '0',     // <- the silent-zero bug (anti-pattern)
      'threshold' => $safe_info['threshold'] ?? 1,
      'owners' => $safe_info['owners'] ?? [],
    ];
  }
  catch (\Exception $e) {
    return ['accessible' => FALSE, 'error' => $e->getMessage(), 'error_code' => $e->getCode(), 'recovery_options' => ['reconnect', 'create_new']];
  }
}
```
Keep the try/typed-catch split; drop every `??` default; never surface `$e->getMessage()` to the member (P3). Implement `TrustedCallbackInterface` for `#lazy_builder` (no in-tree analog).

**Caller:** `GroupTreasuryController::treasuryTab()` lines 66-88 (dispatch: no treasury → `buildNoTreasuryView`; `pending` → `buildPendingDeploymentView`; inaccessible → `buildInaccessibleView`; else `buildTreasuryView`). Keep the dispatch; the last two become the lazy-built card. Existing cache pattern (lines 254-257):
```php
$build['#cache'] = [
  'tags' => ['group:' . $group->id(), 'safe_account:' . $treasury->id()],
  'contexts' => ['user.permissions'],
];
```
Add `safe_snapshot:ID`, `max-age` = `rpc.fresh_seconds`, contexts `user.group_permissions`, `route.group`. Delete line 332 `'#markup' => ($accessibility['balance'] ?? '0') . ' ETH'`.

### `repos/group_treasury/templates/group-treasury-fund.html.twig`

**Analog:** `templates/group-treasury-error.html.twig` (docblock of variables :1-12, `{{ '...'|t }}` strings, `<dl>` details) and the theme registration in `group_treasury.module` :16-40:
```php
function group_treasury_theme($existing, $type, $theme, $path) {
  return [
    'group_treasury_tab' => [
      'variables' => ['group' => NULL, 'treasury' => NULL, 'balance' => '0', 'signers' => [], 'threshold' => 1, ...],
      'template' => 'group-treasury-tab',
    ],
```
Register `group_treasury_fund` the same way but with **no numeric defaults** (`'balance' => '0'` is the same silent-zero smell; default to NULL). Copy/strings per 22-UI-SPEC Part 7 / RESEARCH § Treasury screen contents; on-chain `symbol()` printed via autoescape only.

---

### Tests: Unit (`repos/safe_smart_accounts/tests/src/Unit/{Rpc,Abi,Value}/…`, group_treasury Unit)

**Analog:** `repos/siwe_login/tests/src/Unit/EnsResolverTest.php` lines 1-60 (READ ONLY).
```php
<?php

declare(strict_types=1);

namespace Drupal\Tests\siwe_login\Unit;

use PHPUnit\Framework\TestCase;
...
/**
 * Tests EnsResolver construction and failover with and without web3p.
 *
 * @coversDefaultClass \Drupal\siwe_login\Service\EnsResolver
 * @group siwe_login
 */
final class EnsResolverTest extends TestCase {
  /** Two fake RPC provider URLs. */
  private const URLS = ['https://rpc-0.invalid', 'https://rpc-1.invalid'];
```
Namespace `Drupal\Tests\safe_smart_accounts\Unit\Rpc` etc., `@group safe_smart_accounts` (each class carries its own `@group`; PHPUnit 9 doesn't inherit). Use `.invalid` hosts in Unit tests; real Pocket hosts only where the two-network test asserts routing. Pure Unit tests avoid loading siwe_login's in-flight branch (RESEARCH Pitfall 10).

### Tests: Kernel base + tests

**Analog:** `repos/siwe_login/tests/src/Kernel/SiweKernelTestBase.php` lines 1-103 (READ ONLY):
```php
abstract class SiweKernelTestBase extends KernelTestBase {
  protected static $modules = ['system', 'user', 'field', 'siwe_login'];
  protected function setUp(): void {
    parent::setUp();
    $this->installEntitySchema('user');
    $this->installSchema('user', ['users_data']);
    $this->installConfig(['siwe_login']);
    ...
    // No live network: every request needs a response the test queued.
    $this->container->set('http_client', new Client([
      'handler' => HandlerStack::create(new MockHandler()),
    ]));
  }
```
**Queued responses + history** (`repos/siwe_login/tests/src/Kernel/ContractWalletTest.php` :79-82, :217, :229, :267, :399-400):
```php
$this->rpc = new MockHandler();
$stack = HandlerStack::create($this->rpc);   // (line 80)
$stack->push(Middleware::history($this->rpcHistory));
$this->container->set('http_client', new Client(['handler' => $stack]));
...
$this->rpc->append($this->rpcResponse(['jsonrpc' => '2.0', 'id' => 1, 'result' => NULL]));
$this->rpc->append($this->rpcResponse(['jsonrpc' => '2.0', 'id' => 1, 'error' => ['code' => -32000, 'message' => 'header not found']]));
$this->rpc->append($this->connectException(), $this->connectException(), $this->rpcResponse([... 'result' => self::CODE]));
private function rpcResponse(array $payload): Response {
  return new Response(200, ['Content-Type' => 'application/json'], json_encode($payload));
}
```
Also need responses with `error` on HTTP 200 and on 4xx (Pitfall 2). Replace the client **before** first resolving services that captured `http_client` (siwe base resets services for the clock: same concern).

**Endpoint-contract test analog** (for `HappyPathEndpointsTest`): `repos/siwe_login/tests/src/Kernel/EndpointContractTest.php` :1-50 — calls controller methods directly, asserts status code, `Cache-Control`, and `array_keys($body)` exactly:
```php
$body = json_decode($response->getContent(), TRUE);
$this->assertSame(['nonce', 'domain', 'uri', 'chainId', 'statement', 'issuedAt', 'expirationTime'], array_keys($body));
```
Kernel `$modules` for safe_smart_accounts must include `siwe_login` (info.yml dependency), which loads Phase 19's branch — keep Kernel coverage minimal where a Unit test can do it.

### Tests: guard `tests/src/Unit/Guard/NoMockNoLiteralTest.php` (both modules)

**Analog:** `html/modules/custom/social_ai_indexing/tests/src/Kernel/ObservabilityDefaultsTest.php` lines 40-91 (fresh3-tracked):
```php
private function ourFiles(): array {
  ...
  $iterator = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($this->root . '/modules/custom', \FilesystemIterator::SKIP_DOTS));
  foreach ($iterator as $file) {
    $path = $file->getPathname();
    if (str_contains($path, '/tests/') || !preg_match('/\.(php|module|install|inc|yml|sh)$/', $path)) {
      continue;
    }
    $files[] = $path;
  }
  return $files;
}
public function testNothingWeShipTurnsLoggingOn(): void {
  $files = $this->ourFiles();
  $this->assertGreaterThan(20, count($files), 'The scan sees our code.');   // <- sanity floor: copy this
  foreach ($files as $path) {
    $this->assertStringNotContainsString('ai_observability', (string) file_get_contents($path), "$path does not touch ai_observability.");
  }
}
```
Deltas: a plain `TestCase` rooted at `dirname(__DIR__, 4)` (the module dir), extensions add `js|twig`, exclusions `tests/ libraries/ node_modules/ *.map *.md` and `*.network.*.yml`; collect all hits as `file:line: match` then one `assertSame([], $hits)` so the failure names every location. Regexes and exact-value allowlist from RESEARCH § Gate design A / Pitfall 8. Prove with a planted violation (RESEARCH § Gate design C).

### Fixtures and test module

- `tests/fixtures/rpc/*.json` + `README.md`: copy `repos/siwe_login/tests/fixtures/spruceid/` layout (JSON files + a README stating source and capture date).
- Optional `tests/modules/safe_smart_accounts_rpc_fixture/` (RESEARCH OQ4): copy `repos/siwe_login/tests/modules/siwe_login_test/` — info.yml (`package: Testing`, `hidden: true`, dependency on the module) and a `ServiceModifierInterface` that swaps `http_client`'s factory:
```php
class SiweLoginTestServiceProvider implements ServiceModifierInterface {
  public function alter(ContainerBuilder $container): void {
    if ($container->hasDefinition('http_client')) {
      $container->getDefinition('http_client')
        ->setFactory([NoNetworkHttpClientFactory::class, 'create'])
        ->setArguments([]);
    }
  }
}
```
(class name must be `<CamelCaseModule>ServiceProvider` for auto-discovery). Swapping the whole `http_client` site-wide breaks other modules on the live DDEV site; prefer decorating `safe_smart_accounts.eth_rpc_client` instead.

### `.gitlab-ci.yml` (both module repos)
Copy `repos/siwe_login/.gitlab-ci.yml` verbatim (the standard drupal.org template: `include: - project: $_GITLAB_TEMPLATES_REPO ref: $_GITLAB_TEMPLATES_REF file: [include.drupalci.main.yml, .variables.yml, .workflows.yml]`). Only takes effect after Tom's push (D-10).

---

### `localnodes_web3/config/install/safe_smart_accounts.network.*.yml`

**Analog:** `html/modules/custom/localnodes_platform/config/install/key.key.gemini_api_key.yml` (a contrib config entity shipped by a LocalNodes module):
```yaml
langcode: en
status: true
dependencies: {  }
id: gemini_api_key
label: 'Gemini API Key'
...
```
Use `dependencies: { module: [safe_smart_accounts] }` (enforced not needed; localnodes_web3.info.yml already depends on `safe_smart_accounts:safe_smart_accounts`, line 8). No `uuid` key (core assigns one on install). Values from RESEARCH § Verified chain facts. These two files are the gate's allowlist.

### `localnodes_web3/localnodes_web3.install` (modify)

**Current** (lines 26-47): keep the siwe block :32-36 (Phase 19 boundary, allowlisted by the gate), delete the Safe block :38-46:
```php
$safe = $config_factory->getEditable('safe_smart_accounts.settings');
$network = $safe->get('network');
if (is_array($network) && isset($network['sepolia'])) {
  $network['sepolia']['rpc_url'] = 'https://eth-sepolia-testnet.api.pocket.network';
  $safe->set('network', $network)->save(TRUE);
}
```
Update the docblock (:8-18) accordingly.

### `localnodes_web3/tests/src/Kernel/DefaultNetworksTest.php`

**Analog:** `.../localnodes_web3/tests/src/Unit/SmokeTest.php` (namespace `Drupal\Tests\localnodes_web3\…`, `@group localnodes_web3`, `declare(strict_types=1)`, `final class`), plus `ObservabilityDefaultsTest::testPromptLoggingIsOffAfterInstall()` (:65-77) for the `installConfig([...])` → assert shape. Assert both entries load, `chain_id` 11155111/84532 (literals allowed in tests/), `is_testnet` TRUE, and no mainnet entry.

### `html/sites/default/settings.php` (modify)

**Analog:** itself lines 115-133:
```php
if (ctype_digit((string) getenv('SIWE_CHAIN_ID'))) {
  $config['siwe_login.settings']['chain_id'] = (int) getenv('SIWE_CHAIN_ID');
}
if ($siwe_rpc = getenv('SIWE_CHAIN_RPC_URL')) {
  $config['siwe_login.settings']['chain_rpc_url'] = $siwe_rpc;
}
// ---------------------------------------------------------------------------
// Web3 RPC endpoint override (optional, localnodes_web3).
// ---------------------------------------------------------------------------
if ($eth_rpc = getenv('ETHEREUM_PROVIDER_URL')) { ... }
```
Add a banner-commented block below with `if ($u = getenv('SAFE_RPC_URL_ETHEREUM_SEPOLIA')) { $config['safe_smart_accounts.network.ethereum_sepolia']['rpc_urls'] = [$u]; }` and the BASE_SEPOLIA twin. Leave the siwe lines alone. (A1: Kernel-test that `$GLOBALS['config']` overrides reach the entity.)

---

### `scripts/ci/check-web3-gates.sh` (new; `scripts/ci/` does not exist yet)

**Analogs:** `scripts/ops/image-identity.sh` lines 1-30 (header style: usage, what it prints, documented exit statuses, prerequisites) and `scripts/check_token_parity.mjs` lines 1-35 (resolve paths from the script's own location so it runs from any cwd; "the files hold the values; the script only holds the mapping"; exit 1 on violation). Shell skeleton: `#!/usr/bin/env bash`, `set -euo pipefail`, `REPO_ROOT="$(git rev-parse --show-toplevel)"` (as `scripts/run-phpunit.sh` :17), `grep -rnE` per pattern class over `html/modules/custom`, excluding `/tests/` and the two registry YAMLs, exact-line allowlist for the siwe `ethereum_provider_url` line; print `file:line: match` and exit 1 on any hit. Same regexes as the module guards (single source: keep them identical by copy and say so in both headers).

### `.github/workflows/web3-gates.yml` (new)

**Analog:** `.github/workflows/build-image.yml` lines 1-21:
```yaml
name: Build and Push Docker Image
on:
  push:
    branches: [main]
  workflow_dispatch:
jobs:
  build:
    runs-on: ubuntu-latest
    permissions:
      contents: read
    steps:
      - name: Checkout
        uses: actions/checkout@v4
```
Triggers `push` + `pull_request`; `permissions: contents: read` only; one step `bash scripts/ci/check-web3-gates.sh`. It cannot see `repos/` (gitignored) — that's why module gates are PHPUnit.

---

### `tests/a11y/treasury.spec.ts`

**Analog:** `tests/a11y/upload.spec.ts` lines 1-40:
```ts
import { test, expect, type Page } from '@playwright/test';
import { checkA11y } from './helpers/axe';

const SCOPE = { include: ['#block-socialblue-content', 'h1'] };

function uploadPath(): string {
  const gid = process.env.LN_GROUP;
  expect(gid, 'global setup exports LN_GROUP').toMatch(/^\d+$/);
  return `/group/${gid}/import/files`;
}
async function openForm(page: Page) {
  await page.goto(uploadPath());
  await expect(page.getByRole('heading', { level: 1, name: 'Upload files' })).toBeVisible();
```
Path `/group/${gid}/treasury`; one `checkA11y(page, 'treasury', '<state>', SCOPE)` per state (RESEARCH test map SC7). Member states need a separate spec file in `MEMBER_SPECS` (projects are personas).

### `tests/a11y/playwright.config.ts` (modify) — lines 24-26:
```ts
const ANONYMOUS_SPECS = ['smoke.spec.ts'];
const STEWARD_SPECS: string[] = ['upload.spec.ts', 'batch.spec.ts'];
const MEMBER_SPECS: string[] = [];
```
Append the treasury specs.

### `tests/a11y/helpers/axe.ts` (modify) — lines 18-28 hard-code the Phase 22 folder:
```ts
export const RESULTS_DIR = join(HERE, '..', '..', '..', '.planning', 'phases', '22-document-importer-cited-group-answers', 'a11y');
```
Make it `process.env.LN_A11Y_RESULTS_DIR ?? <current default>` so Phase 22 runs are unchanged.

### `tests/a11y/seed-treasury.php` (new)

**Analog:** `tests/a11y/seed.php` lines 1-40 (header: "Run with: ddev drush php:script …", idempotent, never deletes, prints one machine-readable `KEY=value` line; `a11y_seed_user()` load-or-create helper; constants `A11Y_GROUP_LABEL = 'A11y Garden'`). Seed: SafeAccount linked to A11y Garden on `ethereum_sepolia`, a SafeConfiguration, and a keyvalue snapshot (fresh vs 3-hours-old) for the error + last-known state.

## Shared Patterns

### No live network in tests (D-09)
**Source:** `repos/siwe_login/tests/src/Kernel/SiweKernelTestBase.php` :99-102 and `ContractWalletTest.php` :79-82, :399-400 (read-only)
**Apply to:** every Kernel test in both modules and localnodes_web3 — `$this->container->set('http_client', new Client(['handler' => $stack]))` with an empty-by-default `MockHandler` + `Middleware::history`; an unqueued request throws, so a forgotten fixture fails closed.

### Typed failure, never a default
**Source (anti-pattern to remove):** `TreasuryAccessibilityChecker.php:54`, `GroupTreasuryController.php:332`, `group_treasury.module` theme default `'balance' => '0'`
**Apply to:** EthRpcClient, AbiDecoder, readers, view builder, template variables — throw typed exceptions; the view renders the error/last-known state; no `?? '0'`, `hexdec`, `(float)`, `/1e18`, `number_format` on chain values.

### Group-route access
**Source:** `group_treasury.routing.yml` :14-40 + `TreasuryAccessControlHandler::accessManage()` :43-45
**Apply to:** link, unlink, refresh routes (`accessManage` for link/unlink; refresh = `accessView`, the existing route requirement at routing.yml:8).

### Cache invalidation on relationship change
**Source:** `GroupTreasuryService::addTreasury()` :97 `$this->cacheTagsInvalidator->invalidateTags($group->getCacheTags());`
**Apply to:** link, unlink (removeTreasury lacks it), refresh (`safe_snapshot:ID`).

### Admin-only gating
**Source:** `safe_smart_accounts.routing.yml` :1-7 `_permission: "administer safe smart accounts"` (permission is `restrict access: true`)
**Apply to:** network registry routes/forms, and the admin-only salt nonce / advanced fields (U1, U2, U10, U11) via `'#access' => $this->currentUser()->hasPermission('administer safe smart accounts')`.

### Test file conventions
**Source:** siwe_login tests + `localnodes_web3/tests/src/Unit/SmokeTest.php`
**Apply to:** all new tests — `declare(strict_types=1);`, `final class`, namespace `Drupal\Tests\<module>\{Unit,Kernel}\…`, own `@group <module>` on every class, one-line docblock per test method stating the behaviour.

### Running tests (proven commands)
**Source:** `scripts/run-phpunit.sh` (header :1-15; runs `php8.3 vendor/bin/phpunit -c html/core/phpunit.xml(.dist)` in the DDEV webserver image on `ddev-fresh3_default`; needs only the db container) and Phase 19 summaries (`19-04-SUMMARY.md:231`: `run-phpunit.sh repos/siwe_login/tests` → `Tests: 162 … exit 0`; `repos/run-phpunit.sh` is the same shape).
**Apply to:** every task verify step: `bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests/src/Unit/Rpc/EthRpcClientTest.php`, `bash scripts/run-phpunit.sh repos/group_treasury/tests`, `bash scripts/run-phpunit.sh html/modules/custom/localnodes_platform/modules/localnodes_web3/tests`. Host PHP is broken; never run phpunit on the host.

### Commits inside the clones
Work on a local branch in `repos/safe_smart_accounts` / `repos/group_treasury` (`git -C repos/<module> switch -c <branch>`); commits land in the nested repo, not fresh3. No push to `1.0.x` without Tom (D-10). fresh3 commits cover only `html/modules/custom`, `settings.php`, `composer.*`, `scripts/ci`, `.github`, `tests/a11y`, `.planning`.

## No Analog Found

| File | Role | Data Flow | Reason |
|---|---|---|---|
| `src/Rpc/*Exception.php` | utility | — | No typed exception hierarchy in either module; use RESEARCH Pattern 1 |
| `src/Abi/AbiDecoder.php` | utility | transform | No ABI code in tree (web3p replaced); RESEARCH Pattern 2 |
| `src/Value/Address.php`, `TokenAmount.php` | utility | transform | Only siwe_login has checksum code and it's off-limits; use kornrunner/keccak + brick/math per RESEARCH Pattern 3 |
| `src/Service/ChainSnapshotStore.php` | service | keyvalue CRUD | No `keyvalue` consumer in project code; core `KeyValueStoreInterface::get/set` |
| Lazy builder + flood in TreasuryViewBuilder / RefreshForm | service/form | request-response | No `#lazy_builder` or `flood->isAllowed` use in project code; core APIs per RESEARCH Pattern 4 |

## Metadata

**Analog search scope:** `repos/safe_smart_accounts` (tracked files), `repos/group_treasury` (tracked files), `repos/siwe_login/tests` + `src/Service/ContractWalletDetector.php` (read-only), `html/modules/custom/**`, `tests/a11y/`, `scripts/`, `.github/workflows/`, `html/sites/default/settings.php`
**Files scanned:** ~45
**Pattern extraction date:** 2026-11-05
