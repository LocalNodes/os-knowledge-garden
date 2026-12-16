# Phase 19: SIWE Hardening, WaaP Login & Threat Model - Pattern Map

**Mapped:** 2026-11-03
**Files analyzed:** 31 new/modified
**Analogs found:** 27 / 31

## Read-only reference locations (NEVER edit targets)

| Label | Path | Notes |
|-------|------|-------|
| `REF-1.0.x` | `/Users/proofoftom/Code/os-decoupled/fresh2/web/modules/contrib/siwe_login` (HEAD `39d0642`) | **Preferred analog** (D-18: beta5 is built from 1.0.x). Composer-owned checkout, read-only |
| `REF-beta4` | `html/modules/contrib/siwe_login` (gitignored) | Current fresh3 install; only for the "what beta4 does" contrast |
| `REF-core` | `html/core/...` (gitignored) | Drupal 10.6.3 core test/API analogs |
| `REF-web3` | `html/modules/custom/localnodes_platform/modules/localnodes_web3/...` (tracked) | Phase 18 smoke test + install hook |

Line numbers below are from `REF-1.0.x` unless stated. All `repos/siwe_login/...` targets live in the drupal.org clone (created by `composer drupal-contrib:switch-clone siwe_login`; gitignored in fresh3 via new `/repos/` entry). **Supersedes RESEARCH's hotfix-off-beta4 recommendation:** per D-18, the clone branch is `1.0.x`, not `beta5-hotfix`.

### 1.0.x vs beta4 differences that matter (17 files, +1223/-122)

| File | 1.0.x difference | Consequence for Phase 19 |
|------|------------------|--------------------------|
| `src/Service/SiweMessageValidator.php` | Constructor takes 5th arg `EnsResolver $ens_resolver` (lines 68-80); `validateMessage()` calls `validateENS()` when `enable_ens_validation` (lines 148-158); config default `enable_ens_validation: true` | Validator instantiation pulls `EnsResolver` → eager `new Web3()` → class-not-found in fresh3 (web3p `replace`d). Must fix before the red test (D-18) |
| `src/Service/EnsResolver.php` | `__construct()` calls `$this->initializeWeb3()` at line 171; `initializeWeb3()` does `new Web3(...)` at line 181; `use Web3\Web3;` line 8 | Make lazy: move `initializeWeb3()` out of ctor into `executeWithFailover()` first use, guarded by `class_exists(Web3::class)`; return NULL / skip ENS when absent |
| `src/Service/RpcProviderManager.php` | New in 1.0.x (97 lines); `DEFAULT_ENDPOINTS` llamarpc/publicnode/ankr/cloudflare | Reuse `getProviderUrls()` for SIWE-03 `eth_getCode` RPC URL selection; threat-model the hardcoded public fallbacks |
| `src/Service/SiweAuthService.php` | `authenticate(array $data): array` returns `['user'=>…, 'ens_warning'=>…]` (line 112); re-validates at line 120; ctor gains `EnsResolver` | Pitfall 1 (double validation) is at line 120 here, not line 98 as in beta4 |
| `src/Controller/SiweAuthController.php` | Reads `$auth_result['user']` / `ens_warning` (≈lines 221-243); ENS reverse lookup via `getEnsResolver()->resolveAddress($data['address'])` | `$data['address']` is client-supplied: replace with verified address |
| `siwe_login.services.yml` | Adds `siwe_login.rpc_provider_manager`, `siwe_login.ens_resolver`; validator + auth_service args include `@siwe_login.ens_resolver` | New services (nonce store, parser, detector) append here |
| `config/install/siwe_login.settings.yml`, `config/schema/siwe_login.schema.yml` | Adds `ethereum_fallback_urls`, `ens_cache_ttl`, `enable_ens_validation: true` | New keys `expected_uri`, `chain_id`, `chain_rpc_url` go in both |

---

## File Classification

| New/Modified File | Role | Data Flow | Closest Analog | Match Quality |
|-------------------|------|-----------|----------------|---------------|
| `repos/siwe_login/src/Service/EnsResolver.php` (modify: lazy) | service | request-response (RPC) | itself (`REF-1.0.x` lines 161-224) | exact |
| `repos/siwe_login/src/Service/SiweMessageValidator.php` (rewrite orchestration) | service | transform/validate | itself (`REF-1.0.x` 68-170, 184-300) | exact |
| `repos/siwe_login/src/Siwe/SiweMessage.php` (new value object) | model | transform | none in module | no analog |
| `repos/siwe_login/src/Siwe/SiweMessageParser.php` (new strict parser) | utility | transform | `SiweMessageValidator::parseSiweMessage()` line 341 (behaviour to replace) | role-match (anti-pattern reference) |
| `repos/siwe_login/src/Siwe/SiweMessageSerializer.php` (new) | utility | transform | `js/siwe-login.js` lines 52-96 (message built client-side) | partial |
| `repos/siwe_login/src/Siwe/SignatureVerifier.php` (extract) | utility | transform | `SiweMessageValidator::verifySignature()` 184-232 | exact (move + v normalisation) |
| `repos/siwe_login/src/Service/SiweNonceStore.php` (new) | service | CRUD (tempstore) | `EmailVerificationForm::generateVerificationUrl()` 362-376 + `SiweAuthController` ctor tempstore injection 47-69 | role-match |
| `repos/siwe_login/src/Service/ContractWalletDetector.php` (new) | service | request-response (JSON-RPC) | `EnsResolver::executeWithFailover()` 222-252 + `RpcProviderManager` | role-match |
| `repos/siwe_login/src/Controller/SiweAuthController.php` (modify `getNonce`/`verify`) | controller | request-response | itself 74-140, 221-270 | exact |
| `repos/siwe_login/src/Service/SiweAuthService.php` (take verified object) | service | request-response | itself 112-160 | exact |
| `repos/siwe_login/src/Form/EmailVerificationForm.php` (D-12 link flow) | form | request-response | itself 206-222, 362-376 | exact |
| `repos/siwe_login/src/Controller/EmailVerificationController.php` (confirm link) | controller | request-response | itself 127-224, 298-306 | exact |
| `repos/siwe_login/siwe_login.services.yml` | config | — | itself | exact |
| `repos/siwe_login/siwe_login.routing.yml` (`no_cache` on nonce) | route | — | itself | exact |
| `repos/siwe_login/config/install/siwe_login.settings.yml` + `config/schema/siwe_login.schema.yml` | config | — | itself | exact |
| `repos/siwe_login/siwe_login.libraries.yml` (pin ethers + SRI) | config | — | itself lines 1-10 | exact |
| `repos/siwe_login/js/siwe-login.js` (send only message+signature; server-provided domain/uri/chainId) | component (JS) | request-response | itself lines 52-96 | exact |
| `repos/siwe_login/src/Form/SiweSettingsForm.php` (expose new keys) | form | CRUD config | itself | exact |
| `repos/siwe_login/tests/src/Kernel/ReplayTest.php` (D-06 red) | test | request-response | `REF-core` `AnonymousPrivateTempStoreTest.php` + `REF-web3` `SmokeTest.php` | role-match |
| `repos/siwe_login/tests/src/Kernel/{NonceStoreTest,MessagePolicyTest}.php` | test | CRUD | `REF-core` `AnonymousPrivateTempStoreTest.php` | role-match |
| `repos/siwe_login/tests/src/Kernel/ContractWalletTest.php` | test | request-response | `REF-core` `modules/update/tests/src/Kernel/DevReleaseTest.php` 11-12, 69-73 (MockHandler) | exact |
| `repos/siwe_login/tests/src/Unit/{SpruceidParsingTest,SpruceidVerificationTest}.php` | test | batch (dataProvider) | `REF-web3` `tests/src/Unit/SmokeTest.php` | role-match |
| `repos/siwe_login/tests/src/Functional/{BareAddressLoginTest,EmailClashLinkTest}.php` | test | request-response | none in module/web3 | no analog (use core `BrowserTestBase`) |
| `repos/siwe_login/tests/fixtures/spruceid/*.json` + `README.md` | fixture | file-I/O | none | no analog (copy upstream @ `911f6f2c…`) |
| `repos/siwe_login/modules/siwe_login_waap/siwe_login_waap.info.yml` | config | — | `REF-web3` `localnodes_web3.info.yml` | exact |
| `repos/siwe_login/modules/siwe_login_waap/siwe_login_waap.module` (`hook_page_attachments` importmap) | hook | event-driven | `REF-core` `modules/big_pipe/big_pipe.module` 53-75 | exact |
| `repos/siwe_login/modules/siwe_login_waap/siwe_login_waap.libraries.yml` | config | — | `siwe_login.libraries.yml` `siwe_login_web3onboard` (`type: module`) | exact |
| `repos/siwe_login/modules/siwe_login_waap/config/{install,schema}/siwe_login_waap.*.yml` | config | — | `siwe_login` settings + schema | exact |
| `repos/siwe_login/modules/siwe_login_waap/js/siwe-login-waap.js` | component (JS) | request-response | `js/siwe-login.js` 52-96 | role-match |
| `repos/siwe_login/README.md` (Security section; also `repos/safe_smart_accounts/README.md`, `repos/group_treasury/README.md`) | docs | — | `REF-1.0.x` README | exact |
| `.planning/THREAT-MODEL.md` | docs | — | none | no analog (RESEARCH §Threat Model Inputs) |
| `.gitignore` (add `/repos/`) | config | — | fresh3 `.gitignore` lines 1-8 | exact |
| `html/sites/default/settings.php` (new SIWE/WaaP getenv overrides) | config | — | itself lines 76-92 | exact |
| `html/modules/custom/localnodes_platform/modules/localnodes_web3/localnodes_web3.info.yml` + `.install` | config/hook | — | themselves | exact |
| `composer.json` / `composer.lock` (beta5 pin) | config | — | Phase 18 scoped-lock graft (18-RESEARCH) | process analog |

---

## Pattern Assignments

### `repos/siwe_login/src/Service/EnsResolver.php` (service, lazy RPC) — FIRST TASK per D-18

**Analog:** itself, `REF-1.0.x` lines 161-182 (eager construction to remove):
```php
  public function __construct(
    RpcProviderManager $provider_manager,
    CacheBackendInterface $cache,
    LoggerChannelFactoryInterface $logger_factory,
    int $cache_ttl = 3600
  ) {
    $this->providerUrls = $provider_manager->getProviderUrls();
    $this->cache = $cache;
    $this->logger = $logger_factory->get('siwe_login');
    $this->cacheTtl = $cache_ttl;
    $this->initializeWeb3();          // <-- line 171: remove from ctor
  }

  protected function initializeWeb3(): void {
    if (empty($this->providerUrls[$this->currentProviderIndex])) {
      throw new \RuntimeException('No RPC provider available');
    }
    $this->web3 = new Web3($this->providerUrls[$this->currentProviderIndex]);   // line 181
  }
```
Failover wrapper to hook the lazy init into (lines 222-252): `executeWithFailover(callable $operation)` with `do { try { $result = $operation(); … } catch (\Exception $e) { … } } while ($this->tryNextProvider());`. Add `if (!class_exists(Web3::class)) { return NULL; }` guard in `resolveName()`/`resolveAddress()` (cache-first, lines 258+, 319+) and init `$this->web3` lazily on first use. `tryNextProvider()`/`resetProviderIndex()` (190-208) also call `initializeWeb3()` — keep them lazy-safe.

---

### `repos/siwe_login/src/Service/SiweMessageValidator.php` (service, validate orchestration)

**Imports + DI pattern** (lines 1-12, 68-98) — keep style, swap `cache.default` for nonce store:
```php
namespace Drupal\siwe_login\Service;

use Symfony\Component\DependencyInjection\ContainerInterface;
use Drupal\Core\Cache\CacheBackendInterface;
use Elliptic\EC;
use kornrunner\Keccak;
use Drupal\Core\Config\ConfigFactoryInterface;
use Drupal\Core\Logger\LoggerChannelFactoryInterface;
use Drupal\Component\Datetime\TimeInterface;
use Drupal\siwe_login\Exception\InvalidSiweMessageException;
...
  public function __construct(
    LoggerChannelFactoryInterface $logger_factory,
    TimeInterface $time,
    ConfigFactoryInterface $config_factory,
    CacheBackendInterface $cache,
    EnsResolver $ens_resolver,
  ) {
    $this->logger = $logger_factory->get('siwe_login');
    $this->time = $time;
    $this->config = $config_factory->get('siwe_login.settings');
```

**Current (broken) order to replace** (lines 117-145):
```php
      $parsed_message = $this->parseSiweMessage($message_data['message']);
      // Merge parsed message data with provided data.
      $message_data = array_merge($parsed_message, $message_data);   // F2: delete
      $this->validateMessageStructure($message_data);
      $this->verifySignature($message_data['message'], $message_data['signature'], $message_data['address']); // F3: move last
      $this->validateTimestamps($message_data);
      $this->validateNonce($message_data['nonce']);                     // F1: replace with SiweNonceStore::consume
      $this->validateDomain($message_data);
```
New order: parse → policy on parsed fields (domain/uri/chainId/version/time) → `nonceStore->consume($parsed->nonce, $parsed->address)` → `SignatureVerifier` → on mismatch `ContractWalletDetector` → ENS (only if enabled AND resolver available) → return `VerifiedSiweLogin`/`SiweMessage` (not `bool`).

**Error wrapping** (lines 161-169) — keep logging, but narrow user-facing text:
```php
    catch (\Exception $e) {
      $this->logger->error('SIWE message validation failed: @message', ['@message' => $e->getMessage()]);
      throw new InvalidSiweMessageException($e->getMessage());
    }
```

**Timestamp anti-pattern** (lines 235-268): `strtotime()` + hardcoded `300` at the "too old" check → replace with strict RFC 3339 + `checkdate`, `message_ttl` from config. **Domain check to keep/extend** (lines 286+): `array_filter(array_map('trim', explode(',', $expected_domain)))` — copy the same comma-list idiom for `expected_uri`.

---

### `repos/siwe_login/src/Siwe/SignatureVerifier.php` (utility, extract)

**Analog:** `SiweMessageValidator::verifySignature()` lines 184-232 — move verbatim (CONTEXT: "keep it, don't rewrite"), change only recid:
```php
    $message_prefix = "\x19Ethereum Signed Message:\n" . strlen($message);
    $message_hash = Keccak::hash($message_prefix . $message, 256);
    ...
    $v = hexdec(substr($signature, 128, 2));
    $ec = new EC('secp256k1');
    $sign = ['r' => $r, 's' => $s, 'v' => $v];
    $recid = $v - 27;                                  // F5: normalise v 0/1 -> 27/28 first
    if ($recid < 0 || $recid > 3) { throw new InvalidSiweMessageException('Invalid recovery ID: ' . $v); }
    $pubKey = $ec->recoverPubKey($message_hash, $sign, $recid);
    $pubKeyWithoutPrefix = substr(hex2bin($pubKey->encode('hex')), 1);
    $recovered_address = '0x' . substr(Keccak::hash($pubKeyWithoutPrefix, 256), 24);
    if (strtolower($recovered_address) !== strtolower($address)) {
      throw new InvalidSiweMessageException('Signature verification failed');
    }
```

---

### `repos/siwe_login/src/Service/SiweNonceStore.php` (service, CRUD on tempstore)

**Analog A — tempstore injection** (`SiweAuthController.php` lines 8, 47-69):
```php
use Drupal\Core\TempStore\PrivateTempStoreFactory;
...
      $container->get('tempstore.private')
...
          $tempstore = $this->tempstorePrivate->get('siwe_login');
          $tempstore->set('pending_siwe_data', $data);
```
**Analog B — set/delete by key** (`EmailVerificationController.php` 140-141, 214): `$tempstore->get('verification_' . $hash)` … `$tempstore->delete('verification_' . $hash);`
**Core facts:** `PrivateTempStore` factory TTL is fixed 604800 (`html/core/lib/Drupal/Core/TempStore/PrivateTempStore.php:87`) → store own `expires`; anonymous owner via session (`:122-127, 219-227`). Use RESEARCH §Code Examples "Strict nonce consume" sketch with `@lock` + `@datetime.time`. Register in `siwe_login.services.yml` following the existing argument-list style.

---

### `repos/siwe_login/src/Service/ContractWalletDetector.php` (service, JSON-RPC)

**Analog:** `RpcProviderManager` (URL source; ctor takes `@config.factory`) + `EnsResolver::executeWithFailover()` (222-252) logging style:
```php
        $this->logger->warning('RPC call failed on @url: @message', [
          '@url' => $this->providerUrls[$this->currentProviderIndex],
          '@message' => $e->getMessage(),
        ]);
```
Use core `@http_client` (Guzzle) POST `{"jsonrpc":"2.0","method":"eth_getCode","params":[addr,"latest"],"id":1}` with 2-3 s timeout; any exception → fail closed. Do NOT use `Web3\Web3`.

---

### `repos/siwe_login/src/Controller/SiweAuthController.php` (controller, request-response)

**getNonce to rewrite** (lines 74-97):
```php
  public function getNonce(Request $request): JsonResponse {
    try {
      $nonce = $this->siweAuthService->generateNonce();     // bin2hex(random_bytes(16)) — keep
      $ttl = $this->configFactory->get('siwe_login.settings')->get('nonce_ttl');
      $this->cache->set('siwe_nonce_lookup:' . $nonce, TRUE, time() + $ttl);   // F1: replace with nonceStore->issue($nonce, $address)
      return new JsonResponse(['nonce' => $nonce, 'issued_at' => date('c')]);
    }
    catch (\Exception $e) {
      return new JsonResponse(['error' => 'Failed to generate nonce'], 500);
    }
  }
```
Return also `domain`, `uri`, `chainId`, `expirationTime`; keep plain `JsonResponse` (never `CacheableJsonResponse`), add `Cache-Control: no-store`.

**verify to rewrite** (lines 102-111): `json_decode($request->getContent(), TRUE)` → add `Content-Type: application/json` check; read only `message`+`signature`; validate once. All `$data['address']` reads (lines 126, ~190, ~197) → verified address. Tempstore hand-off `pending_siwe_data` (lines 131-132, 147-148, 205-206) stores the verified object, not `$data`.
**Error response** (lines 252-270) currently echoes `'error' => $e->getMessage()` → fixed user strings (info-disclosure threat); keep logger call shape `$this->getLogger('siwe_login')->error('SIWE verification failed: @message', [...])`.
**Success path** (≈221-243): keep `user_login_finalize($user)` and `$this->moduleHandler()->invokeAll('siwe_login_response_alter', [&$response_data, $user]);`.

---

### `repos/siwe_login/src/Service/SiweAuthService.php`

`authenticate(array $data): array` (line 112) re-validates at line 120 `$is_valid = $this->messageValidator->validateMessage($data);` → change signature to accept the verified object (Pitfall 1). Keep `generateNonce()` (96-98) and getters `isEmailVerificationRequired()` (247), `getMessageValidator()` (295).

---

### `repos/siwe_login/src/Form/EmailVerificationForm.php` + `src/Controller/EmailVerificationController.php` (D-12)

**Clash check to convert into link flow** (form lines 206-222):
```php
    $existing_users = $user_storage->loadByProperties(['mail' => $email]);
    if ($this->currentUser->isAuthenticated()) { unset($existing_users[$this->currentUser->id()]); }
    if (!empty($existing_users)) {
      $form_state->setErrorByName('email', $this->t('This email address is already in use.'));
    }
```
**HMAC scheme to reuse** (form 362-374; controller verify at 298-306):
```php
    $data = $timestamp . ':' . $user->id() . ':' . $user->getEmail();
    if (isset($siwe_data['address'])) { $data .= ':' . $siwe_data['address']; }
    $hash = Crypt::hmacBase64($data, $this->privateKey->get() . $user->getPassword());
    $tempstore->set('verification_' . $hash, $siwe_data);
```
Confirm route already exists: `/siwe/email-verification/{uid}/{timestamp}/{hash}` (`siwe_login.routing.yml`). Same-session requirement falls out of PrivateTempStore owner binding.

---

### Config files (`siwe_login.settings.yml`, schema, routing, libraries, services)

- **settings.yml** (`REF-1.0.x`): add `expected_uri: ""`, `chain_id: 1`, `chain_rpc_url: ""` beside `nonce_ttl: 300` / `message_ttl: 600`. `expected_domain` is set in `siwe_login.install` line 20: `$config->set('expected_domain', \Drupal::request()->getHost())->save();` — mirror for `expected_uri` default if desired.
- **schema**: copy mapping entry style `nonce_ttl: { type: integer, label: "Nonce TTL" }`.
- **routing** nonce route: add `no_cache: TRUE` under existing `options: { _admin_route: FALSE }`.
- **libraries.yml** lines 3-5 floating CDN to pin:
```yaml
siwe_login_js:
  version: 1.x
  js:
    https://cdn.jsdelivr.net/npm/ethers@6/dist/ethers.umd.min.js:
      { type: external }
```
→ `ethers@6.16.0/dist/ethers.umd.min.js: { type: external, attributes: { integrity: "sha384-…", crossorigin: anonymous } }` (hash in RESEARCH; recompute).

---

### `repos/siwe_login/js/siwe-login.js`

Lines 52-96: `fetch("/siwe/nonce")` → `{ nonce }`; chainId from `eth_chainId`; `domain: window.location.host`; POST body `JSON.stringify({ message, signature, address, nonce })`. Change to: `fetch('/siwe/nonce?address=' + checksummed)`, use server-returned `domain/uri/chainId/expirationTime`, POST `{message, signature}` only with `Content-Type: application/json`.

---

### Tests (`repos/siwe_login/tests/...`)

**Unit base** — `REF-web3` `tests/src/Unit/SmokeTest.php` lines 1-26:
```php
declare(strict_types=1);
namespace Drupal\Tests\localnodes_web3\Unit;
use PHPUnit\Framework\TestCase;
/** @group localnodes_web3 */
final class SmokeTest extends TestCase {
```
→ namespace `Drupal\Tests\siwe_login\Unit`, `@group siwe_login`, fixtures via `__DIR__ . '/../../fixtures/spruceid/…json'` + `@dataProvider`.

**Kernel base** — `REF-core` `core/tests/Drupal/KernelTests/Core/TempStore/AnonymousPrivateTempStoreTest.php`:
```php
class AnonymousPrivateTempStoreTest extends KernelTestBase {
  protected static $modules = ['system'];
  protected function setUp(): void {
    parent::setUp();
    $this->tempStore = $this->container->get('tempstore.private')->get('anonymous_private_temp_store');
  }
```
→ modules `['system','user','field','siwe_login']`; create `field_ethereum_address` in setUp (Pitfall 2); signing helper per RESEARCH §"Signing in tests with elliptic-php".

**HTTP mock** — `REF-core` `core/modules/update/tests/src/Kernel/DevReleaseTest.php` lines 11-12, 69-73:
```php
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
    $handler = new MockHandler([$response]);
    $this->client = new Client(['handler' => HandlerStack::create($handler)]);
    $this->container->set('http_client', $this->client);
```

**ReplayTest (D-06):** must run against 1.0.x *after* EnsResolver lazy fix so failure is the replay assertion (call `getNonce()` then `verify()` twice; assert second is not a login).

---

### `repos/siwe_login/modules/siwe_login_waap/*`

- **info.yml** — copy `localnodes_web3.info.yml` shape (lines 1-10): `type: module`, `core_version_requirement: ^10 || ^11` (match siwe_login.info.yml), `dependencies: [siwe_login:siwe_login]`.
- **libraries.yml** — copy `siwe_login_web3onboard` block: `js/siwe-login-waap.js: { attributes: { type: module } }`, deps `core/drupal`, `core/drupalSettings`, `core/once`. No third-party URLs in libraries (they live in the importmap config).
- **.module `hook_page_attachments`** — `REF-core` `big_pipe.module` 67-74:
```php
      $page['#attached']['html_head'][] = [
        [
          '#tag' => 'script',
          '#value' => '…',
        ],
        'big_pipe_detect_js',
      ];
```
→ `'#attributes' => ['type' => 'importmap']`, `'#value' => json_encode(['imports'=>…, 'integrity'=>…], JSON_UNESCAPED_SLASHES)` from `siwe_login_waap.settings`; key `'siwe_login_waap_importmap'`; add config cache tag.
- **JS** — mirror `js/siwe-login.js` fetch flow; core per RESEARCH §"Connector core". No PHP route (D-07). Keep on a local unpushed branch (D-19).

---

### fresh3 tracked files

**`html/sites/default/settings.php`** — analog lines 79-92:
```php
if ($fqdn = getenv('SERVICE_FQDN_OPENSOCIAL')) {
  $config['siwe_login.settings']['expected_domain'] = preg_replace('#^https?://#', '', $fqdn);
}
if ($eth_rpc = getenv('ETHEREUM_PROVIDER_URL')) {
  $config['siwe_login.settings']['ethereum_provider_url'] = $eth_rpc;
}
```
Add in same block style: `expected_uri` (`'https://' . host` from same FQDN), `SIWE_CHAIN_ID` → `chain_id` (int), `WAAP_ENVIRONMENT` → `siwe_login_waap.settings.environment`, `WALLETCONNECT_PROJECT_ID` → `siwe_login.settings.walletconnect_project_id` (D-20, never hardcode).

**`localnodes_web3.info.yml`** — append `- siwe_login:siwe_login_waap` to `dependencies` (lines 6-10) only once released (D-19).
**`localnodes_web3.install`** — `_localnodes_web3_configure_rpc_defaults()` (lines 26-36) idiom: `getEditable('siwe_login.settings')` → check current → `->set(...)->save(TRUE)`; idempotent. Use for any install-time `chain_rpc_url` (Pocket Sepolia `https://eth-sepolia-testnet.api.pocket.network`, line 44).
**`.gitignore`** — add `/repos/` in the top block (lines 1-8 style, leading slash).
**`composer.json`/`.lock`** — keep `"replace": {"web3p/web3.php": "*"}` (composer.json:32-34); scoped update only; no `path` repositories committed.

---

## Shared Patterns

### Logging
**Source:** `SiweMessageValidator.php` ctor `$this->logger = $logger_factory->get('siwe_login');`; controllers use `$this->getLogger('siwe_login')`. Placeholders `@message`. Apply to all new services.

### Config access
**Source:** `$this->config = $config_factory->get('siwe_login.settings');` (validator line 78). Runtime per-instance values via settings.php `$config[...]` overrides; install-time via `hook_install()`; never `config:set`/`hook_update_N`.

### Exceptions
**Source:** `Drupal\siwe_login\Exception\InvalidSiweMessageException` (`src/Exception/`). All validation failures throw it; controller maps to 400 with fixed strings. Contract-wallet case → 403 distinct message.

### Service registration
**Source:** `siwe_login.services.yml` — `class:` + quoted `"@service"` argument list; add `siwe_login.nonce_store` (`@tempstore.private`, `@lock`, `@datetime.time`, `@config.factory`), `siwe_login.contract_wallet_detector` (`@http_client`, `@siwe_login.rpc_provider_manager`, `@logger.factory`).

### Crypto
`Crypt::hmacBase64` + `hash_equals`, `random_bytes(16)`, elliptic-php + Keccak. No `md5`, no `strtotime` for SIWE timestamps.

## No Analog Found

| File | Role | Data Flow | Reason |
|------|------|-----------|--------|
| `repos/siwe_login/src/Siwe/SiweMessage.php` | model | transform | No value objects in module; use RESEARCH Pattern 1 |
| `repos/siwe_login/tests/fixtures/spruceid/*` | fixture | file-I/O | Copy upstream spruceid/siwe @ `911f6f2c73ef24deac73fec2f6b84930721d2fb4` |
| `repos/siwe_login/tests/src/Functional/*` | test | request-response | No Functional tests exist in siwe_login or localnodes_web3; use core `BrowserTestBase` |
| `.planning/THREAT-MODEL.md` | docs | — | First threat model; structure from RESEARCH §Threat Model Inputs, D-14/D-15 |

Note: siwe_login (both beta4 and 1.0.x) has **no `tests/` directory at all**; every test file is net-new.

## Metadata

**Analog search scope:** `REF-1.0.x` siwe_login (src, config, js, yml), `REF-beta4` listing, `html/core/tests/Drupal/KernelTests/Core/TempStore`, `html/core/modules/{big_pipe,update}`, `localnodes_web3`, fresh3 `settings.php`/`.gitignore`
**Files scanned:** ~25
**Pattern extraction date:** 2026-11-03
